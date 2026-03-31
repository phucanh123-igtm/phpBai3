<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Hệ Thống Đăng Ký Môn Học')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; }
        .sidebar { background: linear-gradient(180deg, #2c3e50 0%, #34495e 100%); min-height: 100vh; padding: 20px 0; position: fixed; width: 250px; left: 0; top: 0; z-index: 100; }
        .sidebar-brand { color: white; font-weight: 700; font-size: 20px; padding: 20px; text-align: center; margin-bottom: 30px; border-bottom: 2px solid rgba(255,255,255,0.1); }
        .sidebar .nav-link { color: rgba(255,255,255,0.8); padding: 12px 20px; border-left: 3px solid transparent; transition: all 0.3s; margin: 5px 0; display: flex; align-items: center; gap: 12px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: white; background: rgba(255,255,255,0.1); border-left-color: #3498db; padding-left: 25px; }
        .main-content { margin-left: 250px; padding: 30px; }
        .page-header { background: white; padding: 20px; border-radius: 10px; margin-bottom: 30px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .page-header h1 { margin: 0; color: #2c3e50; font-weight: 700; font-size: 28px; }
        .btn-primary { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); border: none; }
        .btn-primary:hover { background: linear-gradient(135deg, #2980b9 0%, #1f618d 100%); color: white; }
        .card { border: none; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .card-header { background: linear-gradient(135deg, #3498db 0%, #2980b9 100%); color: white; border-radius: 10px 10px 0 0; border: none; }
        .table { background: white; border-radius: 10px; overflow: hidden; }
        .table thead { background: #34495e; color: white; }
        .alert { border-radius: 10px; border: none; }
        @media (max-width: 768px) { .sidebar { width: 100%; position: static; } .main-content { margin-left: 0; } }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-brand"><i class="fas fa-graduation-cap"></i> DK Môn Học</div>
        <nav class="nav flex-column">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="fas fa-home"></i> Trang Chủ</a>
            <a href="{{ route('students.index') }}" class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}"><i class="fas fa-users"></i> Sinh Viên</a>
            <a href="{{ route('courses.index') }}" class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}"><i class="fas fa-book"></i> Môn Học</a>
            <a href="{{ route('enrollments.index') }}" class="nav-link {{ request()->routeIs('enrollments.*') ? 'active' : '' }}"><i class="fas fa-clipboard-list"></i> Đăng Ký Môn</a>
        </nav>
    </div>
    
    <div class="main-content">
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show"><strong>Lỗi!</strong><ul class="mb-0 mt-2">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle"></i> {{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show"><i class="fas fa-exclamation-circle"></i> {{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @yield('content')
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
