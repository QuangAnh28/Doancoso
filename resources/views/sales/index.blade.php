@extends('layouts.dashboard')

@section('title','Hóa đơn bán hàng')
@section('breadcrumb','Quản trị / Hóa đơn')
@section('page_title','Hóa đơn bán hàng')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Danh sách hóa đơn</h3>
      <p class="card-sub">Quản lý các hóa đơn đã tạo</p>
    </div>

    <a class="btn btn-primary" href="{{ route('sales.create') }}">+ Lập hóa đơn</a>
  </div>

  <div class="card-body">
    @if(session('success'))
      <div style="margin-bottom:14px; color:#166534; font-weight:700;">
        {{ session('success') }}
      </div>
    @endif

    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th>ID</th>
            <th>Mã hóa đơn</th>
            <th>Khách hàng</th>
            <th>Ngày bán</th>
            <th>Tổng tiền</th>
            <th>Điểm dùng</th>
            <th>Điểm cộng</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          @forelse($sales as $sale)
            <tr>
              <td>{{ $sale->id }}</td>
              <td>{{ $sale->invoice_code }}</td>
              <td>{{ $sale->customer?->name ?? 'Khách lẻ' }}</td>
              <td>{{ $sale->sale_date }}</td>
              <td>{{ number_format($sale->final_total, 0, ',', '.') }}đ</td>
              <td>{{ $sale->points_used }}</td>
              <td>{{ $sale->points_earned }}</td>
              <td>
                <a class="btn btn-sm" href="{{ route('sales.show', $sale->id) }}">Chi tiết</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center; padding:18px; color:#64748b;">
                Chưa có hóa đơn nào.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:14px">
      {{ $sales->links() }}
    </div>
  </div>
</div>
@endsection