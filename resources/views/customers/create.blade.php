@extends('layouts.dashboard')

@section('title','Thêm khách hàng')
@section('breadcrumb','Quản trị / Khách hàng')
@section('page_title','Thêm khách hàng')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Thêm khách hàng</h3>
      <p class="card-sub">Nhập thông tin khách hàng mới</p>
    </div>
    <a class="btn" href="{{ route('customers.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    <form method="POST" action="{{ route('customers.store') }}" class="form">
      @csrf

      <input class="input" name="name" value="{{ old('name') }}" placeholder="Tên khách hàng" required>
      <input class="input" name="phone" value="{{ old('phone') }}" placeholder="Số điện thoại" required>
      <input class="input" name="email" value="{{ old('email') }}" placeholder="Email">
      <input class="input" name="address" value="{{ old('address') }}" placeholder="Địa chỉ">

      <button class="btn btn-primary" type="submit">Lưu</button>
    </form>
  </div>
</div>
@endsection