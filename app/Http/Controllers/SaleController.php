<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Customer;
use App\Models\PointTransaction;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SaleItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $sales = Sale::with(['customer', 'user'])
            ->orderBy('id', 'asc')
            ->paginate(10);

        return view('sales.index', compact('sales'));
    }

    public function create(Request $request)
    {
        $q = $request->query('q');
        $categoryId = $request->query('category');

        $products = Product::with('category')
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->when($q, function ($query) use ($q) {
                $query->where(function ($sub) use ($q) {
                    $sub->where('name', 'like', "%{$q}%")
                        ->orWhere('sku', 'like', "%{$q}%");
                });
            })
            ->when($categoryId, function ($query) use ($categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->orderBy('name', 'asc')
            ->get();

        $categories = Category::orderBy('name', 'asc')->get();

        return view('sales.create', compact('products', 'categories', 'q', 'categoryId'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'exists:customers,id'],
            'notes' => ['nullable', 'string'],
            'points_used' => ['nullable', 'integer', 'min:0'],
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        DB::beginTransaction();

        try {
            $customer = null;

            if (!empty($data['customer_id'])) {
                $customer = Customer::find($data['customer_id']);
            }

            $subtotal = 0;
            $items = [];

            foreach ($data['products'] as $row) {
                $product = Product::findOrFail($row['product_id']);
                $quantity = (int) $row['quantity'];

                if ($quantity > $product->stock) {
                    throw new \Exception("Sản phẩm {$product->name} không đủ tồn kho.");
                }

                $lineSubtotal = $quantity * $product->price_sell;
                $subtotal += $lineSubtotal;

                $items[] = [
                    'product' => $product,
                    'quantity' => $quantity,
                    'unit_price' => $product->price_sell,
                    'subtotal' => $lineSubtotal,
                ];
            }

            $pointsUsed = (int) ($data['points_used'] ?? 0);

            if ($customer) {
                if ($pointsUsed > $customer->points) {
                    throw new \Exception('Số điểm sử dụng vượt quá điểm hiện có của khách hàng.');
                }
            } else {
                $pointsUsed = 0;
            }

            $discountFromPoints = $pointsUsed * 1000;

            if ($discountFromPoints > $subtotal) {
                $discountFromPoints = $subtotal;
                $pointsUsed = (int) floor($subtotal / 1000);
            }

            $finalTotal = $subtotal - $discountFromPoints;
            $pointsEarned = (int) floor($finalTotal / 10000);

            $sale = Sale::create([
                'customer_id' => $customer?->id,
                'user_id' => auth()->id(),
                'invoice_code' => 'HD' . now()->format('YmdHis'),
                'sale_date' => now(),
                'subtotal' => $subtotal,
                'points_used' => $pointsUsed,
                'discount_from_points' => $discountFromPoints,
                'final_total' => $finalTotal,
                'points_earned' => $pointsEarned,
                'notes' => $data['notes'] ?? null,
            ]);

            foreach ($items as $item) {
                SaleItem::create([
                    'sale_id' => $sale->id,
                    'product_id' => $item['product']->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->update([
                    'stock' => $item['product']->stock - $item['quantity'],
                ]);
            }

            if ($customer) {
                if ($pointsUsed > 0) {
                    PointTransaction::create([
                        'customer_id' => $customer->id,
                        'sale_id' => $sale->id,
                        'points_change' => -$pointsUsed,
                        'type' => 'redeem',
                        'note' => 'Dùng điểm cho hóa đơn ' . $sale->invoice_code,
                    ]);
                }

                if ($pointsEarned > 0) {
                    PointTransaction::create([
                        'customer_id' => $customer->id,
                        'sale_id' => $sale->id,
                        'points_change' => $pointsEarned,
                        'type' => 'earn',
                        'note' => 'Cộng điểm từ hóa đơn ' . $sale->invoice_code,
                    ]);
                }

                $customer->update([
                    'points' => $customer->points - $pointsUsed + $pointsEarned,
                ]);
            }

            DB::commit();

            return redirect()->route('sales.show', $sale->id)
                ->with('success', 'Tạo hóa đơn thành công');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function show(Sale $sale)
    {
        $sale->load(['customer', 'user', 'items.product']);

        return view('sales.show', compact('sale'));
    }

    public function findCustomer(Request $request)
    {
        $phone = $request->query('phone');

        $customer = Customer::where('phone', $phone)->first();

        if (!$customer) {
            return response()->json([
                'found' => false,
            ]);
        }

        return response()->json([
            'found' => true,
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'points' => $customer->points,
            ],
        ]);
    }

    public function quickStoreCustomer(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'unique:customers,phone'],
        ]);

        $customer = Customer::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'points' => 0,
        ]);

        return response()->json([
            'success' => true,
            'customer' => [
                'id' => $customer->id,
                'name' => $customer->name,
                'phone' => $customer->phone,
                'points' => $customer->points,
            ],
        ]);
    }
}