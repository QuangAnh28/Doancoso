<!doctype html>
<html lang="vi">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Đăng nhập</title>
  <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="auth">
  <div class="auth-card">
    <div class="auth-head">
      <div class="mark">🛒</div>
      <div>
        <h1 class="auth-title">Quản Lý Bán Hàng</h1>
        <div class="small-muted">Đăng nhập để tiếp tục</div>
      </div>
    </div>

    <form class="form" method="POST" action="{{ route('login') }}">
      @csrf
      <input class="input" type="email" name="email" placeholder="Nhập email" required>
      <input class="input" type="password" name="password" placeholder="Nhập mật khẩu" required>
      <button class="btn btn-primary" type="submit">Đăng nhập</button>
    </form>
  </div>
</body>
</html>