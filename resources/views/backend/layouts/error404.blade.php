{{--
  ไฟล์: resources/views/backend/layouts/error404.blade.php
  หน้าที่: Layout สำหรับหน้าข้อผิดพลาด 404 ของระบบหลังบ้าน (ใช้ร่วมกับ dashboard/404.blade.php)
  Section ที่รองรับ: @yield('content')
--}}
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Duckriders</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
  <link rel="shortcut icon" href="/favicon.ico?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->  
  <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css')  }}">
  <!-- IonIcons -->
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">
  <!-- Theme style -->  
  <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css')  }}">

  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/fontawesome.css')  }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/brands.css')  }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/solid.css')  }}">




</head>
<body>
    <div id="page-container" class="enable-page-overlay side-scroll page-header-fixed ">
        <div class="wrapper">
            <!-- Content Wrapper. Contains page content -->
            <div class="">
            @yield('content')
            </div>
            <!-- /.content-wrapper -->
        
        </div>
    </div>
    <!-- REQUIRED SCRIPTS -->
    <!-- Bootstrap -->
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js')  }}"></script>
    <!-- AdminLTE -->
    <script src="{{ asset('backend/dist/js/adminlte.js')  }}"></script>
    <!-- OPTIONAL SCRIPTS -->
    <script src="{{ asset('backend/plugins/chart.js/Chart.min.js')  }}"></script>

</body>
</html>