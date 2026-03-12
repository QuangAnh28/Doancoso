@extends('layouts.dashboard')

@section('title','Khách hàng')
@section('breadcrumb','Quản trị / Khách hàng')
@section('page_title','Khách hàng')

@section('content')
@php($role = auth()->user()->role ?? null)

<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Danh sách khách hàng</h3>
      <p class="card-sub">Quản lý khách hàng tích điểm</p>
    </div>

    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
      <form method="GET" action="{{ route('customers.index') }}" style="display:flex; gap:8px; flex-wrap:wrap; align-items:center">
        <input class="input" style="width:240px" name="q" value="{{ $q ?? '' }}" placeholder="Tìm theo tên / số điện thoại">
        <button class="btn" type="submit">Tìm</button>
        <a class="btn" href="{{ route('customers.index') }}">Reset</a>
      </form>

      @if($role === 'admin')
        <a class="btn btn-primary" href="{{ route('customers.create') }}">+ Thêm khách hàng</a>
      @endif
    </div>
  </div>

  <div class="card-body">
    <div class="table-wrap">
      <table class="table">
        <thead>
          <tr>
            <th style="width:80px">ID</th>
            <th>Tên khách hàng</th>
            <th style="width:160px">Số điện thoại</th>
            <th>Email</th>
            <th>Địa chỉ</th>
            <th style="width:120px">Điểm</th>
            <th style="width:220px">Hành động</th>
          </tr>
        </thead>
        <tbody>
          @forelse($customers as $c)
            <tr>
              <td>{{ $c->id }}</td>
              <td>{{ $c->name }}</td>
              <td>{{ $c->phone }}</td>
              <td>{{ $c->email }}</td>
              <td>{{ $c->address }}</td>
              <td><strong>{{ $c->points }}</strong></td>
              <td>
                @if($role === 'admin')
                  <div class="t-actions">
                    <a class="btn btn-warning btn-sm" href="{{ route('customers.edit', $c->id) }}">Sửa</a>
                    <form method="POST" action="{{ route('customers.destroy', $c->id) }}" onsubmit="return confirm('Xóa khách hàng này?')">
                      @csrf
                      @method('DELETE')
                      <button class="btn btn-danger btn-sm" type="submit">Xóa</button>
                    </form>
                  </div>
                @else
                  <span style="color:#64748b">—</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center; padding:18px; color:#64748b;">
                Không có khách hàng nào.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:14px">
      {{ $customers->links() }}
    </div>
  </div>
</div>
@endsection