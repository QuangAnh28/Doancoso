@extends('layouts.dashboard')

@section('title','Nhà cung cấp')
@section('breadcrumb','Quản trị / Nhà cung cấp')
@section('page_title','Nhà cung cấp')

@section('content')
@php($role = auth()->user()->role ?? null)

<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Danh sách nhà cung cấp</h3>
      <p class="card-sub">Quản lý thông tin nhà cung cấp</p>
    </div>

    <div style="display:flex; gap:10px; align-items:center; flex-wrap:wrap">
      <form method="GET" action="{{ route('suppliers.index') }}" style="display:flex; gap:8px; flex-wrap:wrap">
        <input class="input" style="width:240px" name="q" value="{{ $q ?? '' }}" placeholder="Tìm theo tên / số điện thoại">
        <button class="btn" type="submit">Tìm</button>
        <a class="btn" href="{{ route('suppliers.index') }}">Reset</a>
      </form>

      @if($role === 'admin')
        <a class="btn btn-primary" href="{{ route('suppliers.create') }}">+ Thêm nhà cung cấp</a>
      @endif
    </div>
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
            <th style="width:80px">ID</th>
            <th>Tên nhà cung cấp</th>
            <th style="width:160px">Số điện thoại</th>
            <th>Email</th>
            <th>Địa chỉ</th>
            <th style="width:220px">Hành động</th>
          </tr>
        </thead>
        <tbody>
          @forelse($suppliers as $s)
            <tr>
              <td>{{ $s->id }}</td>
              <td>{{ $s->name }}</td>
              <td>{{ $s->phone }}</td>
              <td>{{ $s->email }}</td>
              <td>{{ $s->address }}</td>
              <td>
                @if($role === 'admin')
                  <div class="t-actions">
                    <a class="btn btn-warning btn-sm" href="{{ route('suppliers.edit',$s->id) }}">Sửa</a>
                    <form method="POST" action="{{ route('suppliers.destroy',$s->id) }}" onsubmit="return confirm('Xóa nhà cung cấp này?')">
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
              <td colspan="6" style="text-align:center; padding:18px; color:#64748b;">
                Không có nhà cung cấp nào.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div style="margin-top:14px">
      {{ $suppliers->links() }}
    </div>
  </div>
</div>
@endsection