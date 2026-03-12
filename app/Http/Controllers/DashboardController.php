<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Product;
use App\Models\Purchase;
use App\Models\Sale;
use App\Models\Supplier;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalCustomers = Customer::count();
        $totalSuppliers = Supplier::count();

        $totalStock = Product::sum('stock');

        $totalSales = Sale::count();
        $totalPurchases = Purchase::count();

        $totalRevenue = Sale::sum('final_total');
        $totalImportAmount = Purchase::sum('total_amount');

        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'low_stock')
            ->orderBy('stock', 'asc')
            ->limit(5)
            ->get();

        $recentSales = Sale::with('customer')
            ->orderBy('id', 'asc')
            ->limit(5)
            ->get();

        $recentPurchases = Purchase::with('supplier')
            ->orderBy('id', 'asc')
            ->limit(5)
            ->get();

        return view('dashboard', compact(
            'totalProducts',
            'totalCustomers',
            'totalSuppliers',
            'totalStock',
            'totalSales',
            'totalPurchases',
            'totalRevenue',
            'totalImportAmount',
            'lowStockProducts',
            'recentSales',
            'recentPurchases'
        ));
    }
}