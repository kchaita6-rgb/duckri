<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Duck Riders | Backend Login</title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome Icons -->  
  <link rel="stylesheet" href="{{ asset('backend/plugins/fontawesome-free/css/all.min.css')  }}">
  <!-- Theme style -->  
  <link rel="stylesheet" href="{{ asset('backend/dist/css/adminlte.min.css')  }}">

  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/fontawesome.css')  }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/brands.css')  }}">
  <link rel="stylesheet" href="{{ asset('backend/frontawesome/css/solid.css')  }}">
</head>
<body class="hold-transition login-page">
    @yield('content')

    <!-- REQUIRED SCRIPTS -->
    <!-- jQuery -->
    <script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>
    <!-- Bootstrap -->
    <script src="{{ asset('backend/plugins/bootstrap/js/bootstrap.bundle.min.js')  }}"></script>
    <!-- AdminLTE -->
    <script src="{{ asset('backend/dist/js/adminlte.js')  }}"></script>
</body>
</html>