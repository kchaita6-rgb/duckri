{{--
  ไฟล์: resources/views/backend/layouts/login.blade.php
  หน้าที่: Layout สำหรับหน้าเข้าสู่ระบบผู้ดูแลหลังบ้าน (ไม่มี Sidebar/Navbar)
  Section/Stack ที่รองรับ: @yield('content'), @stack('styles'), @stack('scripts')
--}}
<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>เข้าสู่ระบบผู้ดูแล (/backend) — DuckRiders</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
  <link rel="shortcut icon" href="/favicon.ico?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">

  <!-- Google Fonts: Plus Jakarta Sans, Noto Sans Thai, Source Code Pro, Material Symbols -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Source+Code+Pro:wght@400;500;600&display=swap">
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap">
  <!-- Font Awesome Icons -->  
  <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css')  }}">
  <!-- Theme style -->  
  <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css')  }}">

  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/fontawesome.css')  }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/brands.css')  }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/solid.css')  }}">
  @stack('styles')
</head>
<body class="hold-transition login-page dr-login-body">
    @yield('content')

    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js')  }}"></script>
    <!-- AdminLTE -->
    <script src="{{ asset('backend/dist/js/adminlte.js')  }}"></script>
    @stack('scripts')
</body>
</html>