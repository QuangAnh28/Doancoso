@extends('layouts.dashboard')

@section('title','Sửa người dùng')
@section('breadcrumb','Quản trị / Nhân sự')
@section('page_title','Sửa người dùng')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Cập nhật người dùng</h3>
      <p class="card-sub">Chỉnh sửa thông tin tài khoản và phân quyền</p>
    </div>

    <a class="btn" href="{{ route('users.index') }}">Quay lại</a>
  </div>

  <div class="card-body">
    @if($errors->any())
      <div style="
        margin-bottom:16px;
        padding:14px 16px;
        border-radius:14px;
        background:#fef2f2;
        border:1px solid #fecaca;
        color:#b91c1c;
      ">
        <div style="font-weight:800; margin-bottom:6px;">Không thể cập nhật dữ liệu</div>
        <ul style="margin:0; padding-left:18px;">
          @foreach($errors->all() as $error)
            <li style="margin:4px 0;">{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div style="
      margin-bottom:18px;
      padding:14px 16px;
      border-radius:14px;
      background:#f8fafc;
      border:1px solid rgba(15,23,42,.08);
      color:#334155;
    ">
      <div style="font-weight:700; margin-bottom:4px;">Thông tin hiện tại</div>
      <div>Tài khoản: <strong>{{ $user->name }}</strong> - {{ $user->email }}</div>
    </div>

    <form method="POST" action="{{ route('users.update', $user->id) }}">
      @csrf
      @method('PUT')

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Họ và tên
          </label>
          <input
            class="input"
            name="name"
            value="{{ old('name', $user->name) }}"
            placeholder="Nhập họ và tên"
            required
          >
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Có thể cập nhật tên hiển thị của người dùng
          </div>
        </div>

        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Email
          </label>
          <input
            class="input"
            type="email"
            name="email"
            value="{{ old('email', $user->email) }}"
            placeholder="Nhập email"
            required
          >
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Email phải là duy nhất trong hệ thống
          </div>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px;">
        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Mật khẩu mới
          </label>
          <input
            class="input"
            type="password"
            name="password"
            placeholder="Để trống nếu không thay đổi"
          >
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Chỉ nhập khi muốn đổi mật khẩu
          </div>
        </div>

        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Vai trò
          </label>
          <select class="input" name="role" required>
            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="staff" {{ old('role', $user->role) == 'staff' ? 'selected' : '' }}>Staff</option>
          </select>
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Thay đổi vai trò sẽ ảnh hưởng đến quyền truy cập của tài khoản
          </div>
        </div>
      </div>

      <div style="display:flex; gap:10px; justify-content:flex-end;">
        <a class="btn" href="{{ route('users.index') }}">Hủy</a>
        <button class="btn btn-primary" type="submit">Cập nhật người dùng</button>
      </div>
    </form>
  </div>
</div>
@endsection