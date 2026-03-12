@extends('layouts.dashboard')

@section('title','Thêm nhà cung cấp')
@section('breadcrumb','Quản trị / Nhà cung cấp')
@section('page_title','Thêm nhà cung cấp')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Thêm nhà cung cấp</h3>
      <p class="card-sub">Nhập thông tin nhà cung cấp mới</p>
    </div>
    <a class="btn" href="{{ route('suppliers.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    <form method="POST" action="{{ route('suppliers.store') }}" class="form">
      @csrf
      <input class="input" name="name" value="{{ old('name') }}" placeholder="Tên nhà cung cấp" required>
      <input class="input" name="phone" value="{{ old('phone') }}" placeholder="Số điện thoại">
      <input class="input" name="email" value="{{ old('email') }}" placeholder="Email">
      <input class="input" name="address" value="{{ old('address') }}" placeholder="Địa chỉ">
      <button class="btn btn-primary" type="submit">Lưu</button>
    </form>
  </div>
</div>
@endsection