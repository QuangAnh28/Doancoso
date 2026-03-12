@extends('layouts.dashboard')

@section('title','Phiếu nhập')
@section('breadcrumb','Quản trị / Phiếu nhập')
@section('page_title','Phiếu nhập')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Danh sách phiếu nhập</h3>
      <p class="card-sub">Quản lý các phiếu nhập hàng</p>
    </div>

    <a class="btn btn-primary" href="{{ route('purchases.create') }}">+ Tạo phiếu nhập</a>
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
            <th>Mã phiếu</th>
            <th>Nhà cung cấp</th>
            <th>Ngày nhập</th>
            <th>Tổng tiền</th>
            <th>Hành động</th>
          </tr>
        </thead>
        <tbody>
          @forelse($purchases as $purchase)
            <tr>
              <td>{{ $purchase->id }}</td>
              <td>{{ $purchase->purchase_code }}</td>
              <td>{{ $purchase->supplier?->name }}</td>
              <td>{{ $purchase->purchase_date }}</td>
              <td>{{ number_format($purchase->total_amount, 0, ',', '.') }}đ</td>
              <td>
                <a class="btn btn-sm" href="{{ route('purchases.show', $purchase->id) }}">Chi tiết</a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align:center; padding:18px; color:#64748b;">
                Chưa có phiếu nhập nào.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:14px">
      {{ $purchases->links() }}
    </div>
  </div>
</div>
@endsection