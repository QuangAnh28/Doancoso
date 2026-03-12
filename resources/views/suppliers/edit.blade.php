@extends('layouts.dashboard')

@section('title','Sửa nhà cung cấp')
@section('breadcrumb','Quản trị / Nhà cung cấp')
@section('page_title','Sửa nhà cung cấp')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Sửa nhà cung cấp</h3>
      <p class="card-sub">Cập nhật thông tin nhà cung cấp</p>
    </div>
    <a class="btn" href="{{ route('suppliers.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    <form method="POST" action="{{ route('suppliers.update', $supplier->id) }}" class="form">
      @csrf
      @method('PUT')
      <input class="input" name="name" value="{{ old('name', $supplier->name) }}" placeholder="Tên nhà cung cấp" required>
      <input class="input" name="phone" value="{{ old('phone', $supplier->phone) }}" placeholder="Số điện thoại">
      <input class="input" name="email" value="{{ old('email', $supplier->email) }}" placeholder="Email">
      <input class="input" name="address" value="{{ old('address', $supplier->address) }}" placeholder="Địa chỉ">
      <button class="btn btn-primary" type="submit">Cập nhật</button>
    </form>
  </div>
</div>
@endsection