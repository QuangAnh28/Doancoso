@extends('layouts.dashboard')

@section('title','Sửa khách hàng')
@section('breadcrumb','Quản trị / Khách hàng')
@section('page_title','Sửa khách hàng')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Sửa khách hàng</h3>
      <p class="card-sub">Cập nhật thông tin khách hàng</p>
    </div>
    <a class="btn" href="{{ route('customers.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    <form method="POST" action="{{ route('customers.update', $customer->id) }}" class="form">
      @csrf
      @method('PUT')

      <input class="input" name="name" value="{{ old('name', $customer->name) }}" placeholder="Tên khách hàng" required>
      <input class="input" name="phone" value="{{ old('phone', $customer->phone) }}" placeholder="Số điện thoại" required>
      <input class="input" name="email" value="{{ old('email', $customer->email) }}" placeholder="Email">
      <input class="input" name="address" value="{{ old('address', $customer->address) }}" placeholder="Địa chỉ">

      <button class="btn btn-primary" type="submit">Cập nhật</button>
    </form>
  </div>
</div>
@endsection