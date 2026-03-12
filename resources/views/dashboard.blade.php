@extends('layouts.dashboard')

@section('title','Dashboard')
@section('breadcrumb','Trang quản trị')
@section('page_title','Dashboard')

@section('content')

<div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:18px;">
  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng sản phẩm</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalProducts }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng khách hàng</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalCustomers }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng nhà cung cấp</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalSuppliers }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng tồn kho</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalStock }}</div>
    </div>
  </div>
</div>

<div style="display:grid; grid-template-columns:repeat(4, 1fr); gap:16px; margin-bottom:18px;">
  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng hóa đơn</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalSales }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng phiếu nhập</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ $totalPurchases }}</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng doanh thu</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ number_format($totalRevenue, 0, ',', '.') }}đ</div>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="small-muted">Tổng tiền nhập</div>
      <div style="font-size:28px; font-weight:800; margin-top:6px;">{{ number_format($totalImportAmount, 0, ',', '.') }}đ</div>
    </div>
  </div>
</div>

<div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:18px;">
  <div class="card">
    <div class="card-header">
      <div>
        <h3 class="card-title">Sản phẩm sắp hết</h3>
        <p class="card-sub">Những sản phẩm cần nhập thêm</p>
      </div>
    </div>
    <div class="card-body">
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Tên sản phẩm</th>
              <th>Loại</th>
              <th>Tồn / Ngưỡng</th>
            </tr>
          </thead>
          <tbody>
            @forelse($lowStockProducts as $product)
              <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->name }}</td>
                <td>{{ $product->category?->name }}</td>
                <td>{{ $product->stock }} / {{ $product->low_stock }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center; padding:18px; color:#64748b;">
                  Không có sản phẩm sắp hết.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h3 class="card-title">Hóa đơn gần đây</h3>
        <p class="card-sub">5 hóa đơn mới nhất</p>
      </div>
    </div>
    <div class="card-body">
      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Mã hóa đơn</th>
              <th>Khách hàng</th>
              <th>Thành tiền</th>
            </tr>
          </thead>
          <tbody>
            @forelse($recentSales as $sale)
              <tr>
                <td>{{ $sale->id }}</td>
                <td>{{ $sale->invoice_code }}</td>
                <td>{{ $sale->customer?->name ?? 'Khách lẻ' }}</td>
                <td>{{ number_format($sale->final_total, 0, ',', '.') }}đ</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" style="text-align:center; padding:18px; color:#64748b;">
                  Chưa có hóa đơn nào.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Phiếu nhập gần đây</h3>
      <p class="card-sub">5 phiếu nhập mới nhất</p>
    </div>
  </div>
  <div class="card-body">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Mã phiếu nhập</th>
            <th>Nhà cung cấp</th>
            <th>Ngày nhập</th>
            <th>Tổng tiền</th>
          </tr>
        </thead>
        <tbody>
          @forelse($recentPurchases as $purchase)
            <tr>
              <td>{{ $purchase->id }}</td>
              <td>{{ $purchase->purchase_code }}</td>
              <td>{{ $purchase->supplier?->name }}</td>
              <td>{{ $purchase->purchase_date }}</td>
              <td>{{ number_format($purchase->total_amount, 0, ',', '.') }}đ</td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center; padding:18px; color:#64748b;">
                Chưa có phiếu nhập nào.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
</div>

@endsection