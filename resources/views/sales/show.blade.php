@extends('layouts.dashboard')

@section('title','Chi tiết hóa đơn')
@section('breadcrumb','Quản trị / Hóa đơn')
@section('page_title','Chi tiết hóa đơn')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">{{ $sale->invoice_code }}</h3>
      <p class="card-sub">Khách hàng: {{ $sale->customer?->name ?? 'Khách lẻ' }}</p>
    </div>

    <div style="display:flex; gap:8px;">
      <button class="btn btn-primary" type="button" onclick="window.print()">In hóa đơn</button>
      <a class="btn" href="{{ route('sales.index') }}">Quay lại</a>
    </div>
  </div>

  <div class="card-body">
    @if(session('success'))
      <div style="margin-bottom:14px; color:#166534; font-weight:700;">
        {{ session('success') }}
      </div>
    @endif

    <div id="printArea">
      <p><strong>Mã hóa đơn:</strong> {{ $sale->invoice_code }}</p>
      <p><strong>Ngày bán:</strong> {{ $sale->sale_date }}</p>
      <p><strong>Khách hàng:</strong> {{ $sale->customer?->name ?? 'Khách lẻ' }}</p>
      <p><strong>SĐT:</strong> {{ $sale->customer?->phone ?? '' }}</p>
      <p><strong>Ghi chú:</strong> {{ $sale->notes }}</p>
      <p><strong>Tạm tính:</strong> {{ number_format($sale->subtotal, 0, ',', '.') }}đ</p>
      <p><strong>Điểm dùng:</strong> {{ $sale->points_used }}</p>
      <p><strong>Giảm từ điểm:</strong> {{ number_format($sale->discount_from_points, 0, ',', '.') }}đ</p>
      <p><strong>Thành tiền:</strong> {{ number_format($sale->final_total, 0, ',', '.') }}đ</p>
      <p><strong>Điểm cộng:</strong> {{ $sale->points_earned }}</p>

      <div style="height:14px"></div>

      <div class="table-wrap">
        <table class="table">
          <thead>
            <tr>
              <th>ID</th>
              <th>Sản phẩm</th>
              <th>Số lượng</th>
              <th>Đơn giá</th>
              <th>Thành tiền</th>
            </tr>
          </thead>
          <tbody>
            @foreach($sale->items as $item)
              <tr>
                <td>{{ $item->id }}</td>
                <td>{{ $item->product?->name }}</td>
                <td>{{ $item->quantity }}</td>
                <td>{{ number_format($item->unit_price, 0, ',', '.') }}đ</td>
                <td>{{ number_format($item->subtotal, 0, ',', '.') }}đ</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
@media print {
  .sidebar, .topbar, .btn, .breadcrumb, .h1 {
    display: none !important;
  }

  body {
    background: #fff !important;
  }

  .main, .container, .card, .card-body {
    margin: 0 !important;
    padding: 0 !important;
    box-shadow: none !important;
    border: none !important;
  }
}
</style>
@endsection