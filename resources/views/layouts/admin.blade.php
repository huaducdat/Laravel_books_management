<!DOCTYPE html>
<html lang="vi">
<head>
  <meta charset="UTF-8">
  <title>@yield('title', 'Quản lý Sách')</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ route('books.index') }}">📚 Quản lý Sách</a>
    <ul class="navbar-nav ms-auto">
      @auth
      <li class="nav-item text-light me-3">Xin chào, {{ Auth::user()->name }}</li>
      <li class="nav-item">
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="btn btn-outline-light btn-sm">Đăng xuất</button>
        </form>
      </li>
      @endauth
    </ul>
  </div>
</nav>

<div class="container">
  @yield('content')
</div>

</body>
</html>
