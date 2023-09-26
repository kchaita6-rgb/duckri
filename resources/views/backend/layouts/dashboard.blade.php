<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>AdminLTE 3 | Dashboard 3</title>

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
    <div id="page-container" class="sidebar-o sidebar-dark enable-page-overlay side-scroll page-header-fixed ">
        <div class="wrapper">
        @include('backend.layouts._global.navbar')
        @include('backend.layouts._global.sidebar')
        
            <!-- Content Wrapper. Contains page content -->
            <div class="content-wrapper">
            @yield('content')
            </div>
            <!-- /.content-wrapper -->
        
        @include('backend.layouts._global.controlsidebar')
        @include('backend.layouts._global.footer')
        </div>
    </div>
    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js')  }}"></script>
    <!-- AdminLTE -->
    <script src="{{ asset('backend/dist/js/adminlte.js')  }}"></script>
    <!-- OPTIONAL SCRIPTS -->
    <script src="{{ asset('backend/plugins/chart.js/Chart.min.js')  }}"></script>
    <!-- AdminLTE for demo purposes -->
    <script src="{{ asset('backend/dist/js/demo.js')  }}"></script>
    <!-- AdminLTE dashboard demo (This is only for demo purposes) -->
    <script src="{{ asset('backend/dist/js/pages/dashboard3.js')  }}"></script>

</body>
</html>