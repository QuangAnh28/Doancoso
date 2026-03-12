@extends('layouts.dashboard')

@section('title','Thêm người dùng')
@section('breadcrumb','Quản trị / Nhân sự')
@section('page_title','Thêm người dùng')

@section('content')
<div class="card">
  <div class="card-header">
    <div>
      <h3 class="card-title">Thêm người dùng mới</h3>
      <p class="card-sub">Tạo tài khoản admin hoặc staff cho hệ thống</p>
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
        <div style="font-weight:800; margin-bottom:6px;">Không thể lưu dữ liệu</div>
        <ul style="margin:0; padding-left:18px;">
          @foreach($errors->all() as $error)
            <li style="margin:4px 0;">{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('users.store') }}">
      @csrf

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Họ và tên
          </label>
          <input
            class="input"
            name="name"
            value="{{ old('name') }}"
            placeholder="Nhập họ và tên"
            required
          >
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Ví dụ: Nguyễn Văn A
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
            value="{{ old('email') }}"
            placeholder="Nhập email"
            required
          >
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Email dùng để đăng nhập hệ thống
          </div>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:20px;">
        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Mật khẩu
          </label>
          <input
            class="input"
            type="password"
            name="password"
            placeholder="Nhập mật khẩu"
            required
          >
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Mật khẩu tối thiểu 6 ký tự
          </div>
        </div>

        <div>
          <label style="display:block; font-weight:700; margin-bottom:8px; color:#0f172a;">
            Vai trò
          </label>
          <select class="input" name="role" required>
            <option value="">-- Chọn vai trò --</option>
            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="staff" {{ old('role') == 'staff' ? 'selected' : '' }}>Staff</option>
          </select>
          <div style="margin-top:6px; font-size:13px; color:#64748b;">
            Admin có toàn quyền, Staff chỉ dùng các chức năng được phân quyền
          </div>
        </div>
      </div>

      <div style="display:flex; gap:10px; justify-content:flex-end;">
        <a class="btn" href="{{ route('users.index') }}">Hủy</a>
        <button class="btn btn-primary" type="submit">Lưu người dùng</button>
      </div>
    </form>
  </div>
</div>
@endsection