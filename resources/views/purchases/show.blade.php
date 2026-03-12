@extends('layouts.dashboard')

@section('title','Chi tiết phiếu nhập')
@section('breadcrumb','Quản trị / Phiếu nhập')
@section('page_title','Chi tiết phiếu nhập')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">{{ $purchase->purchase_code }}</h3>
      <p class="card-sub">Nhà cung cấp: {{ $purchase->supplier?->name }}</p>
    </div>
    <a class="btn" href="{{ route('purchases.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    @if(session('success'))
      <div style="margin-bottom:14px; color:#166534; font-weight:700;">
        {{ session('success') }}
      </div>
    @endif

    <p><strong>Ngày nhập:</strong> {{ $purchase->purchase_date }}</p>
    <p><strong>Nhà cung cấp:</strong> {{ $purchase->supplier?->name }}</p>
    <p><strong>SĐT:</strong> {{ $purchase->supplier?->phone }}</p>
    <p><strong>Ghi chú:</strong> {{ $purchase->notes }}</p>
    <p><strong>Tổng tiền:</strong> {{ number_format($purchase->total_amount, 0, ',', '.') }}đ</p>

    <div style="height:14px"></div>

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Sản phẩm</th>
            <th>Số lượng</th>
            <th>Giá nhập</th>
            <th>Thành tiền</th>
          </tr>
        </thead>
        <tbody>
          @foreach($purchase->items as $item)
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
@endsection