<!DOCTYPE html>
<html lang="en">
  <head>
    <title>Duck-Riders - Design and Solution for machine</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
    <link rel="stylesheet" href="/frontend/css/open-iconic-bootstrap.min.css">
    <link rel="stylesheet" href="/frontend/css/animate.css">
    <link rel="stylesheet" href="/frontend/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/frontend/css/owl.theme.default.min.css">
    <link rel="stylesheet" href="/frontend/css/magnific-popup.css">
    <link rel="stylesheet" href="/frontend/css/aos.css">
    <link rel="stylesheet" href="/frontend/css/ionicons.min.css">
    <link rel="stylesheet" href="/frontend/css/bootstrap-datepicker.css">
    <link rel="stylesheet" href="css/jquery.timepicker.css">
    <link rel="stylesheet" href="/frontend/css/flaticon.css">
    <link rel="stylesheet" href="/frontend/css/icomoon.css">
    <link rel="stylesheet" href="/frontend/css/style.css">
    <style>
	.f1_color {
		color: #0d9444 !important;
	}
	.f2_color {
		color: #fd7e14 !important;
	}
  .font_7 {
		font-size: 1rem;
	}
	.font_8 {
		font-size: 1.2rem;
	}

  .dot-1 {
    text-align: center;
}
.dot-1 i {
    background-color: #b1b1b1;
}
.dot-1:before {
    content: "";
    margin-right: 6px;
    background-color: #28a745;
}
.dot-1 i, .dot-1:before {
    display: inline-block;
    height: 7.21px;
    width: 6px;
    transform: skewX(-20deg);
}
.dot-1:after, .dot-2:before {
    content: "";
    display: inline-block;
    height: 7.21px;
    width: 6px;
    transform: skewX(-20deg);
}
.dot-1:after {
    margin-left: 6px;
    background-color: #dc3545;
}
.bg_section2{
  backdrop-filter: blur(10px);
    background: #afafaf17;
}
.img_center{
  display: flex;
    justify-content: center;
}

.img_center .h100{
  max-height: 100px;
}

.img_center .h200{
  max-height: 300px;
}
.b_shadow{
  box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
  background: #ffa45c !important;
  color: #000 !important;
  border: 2px solid #ebe8e8 !important;
  /* animation: pulse 3s infinite; */
}

</style>
  </head>
  
  <body class="goto-here">
  @include('frontend.layouts._global.navbar')

    <!-- END nav -->
    @if($detailPage['activeBanner'])
    @include('frontend.layouts._global.banner')
    @endif

    @yield('content')
    @include('frontend.layouts._global.footer')
  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px"><circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee"/><circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00"/></svg></div>


  <script src="/frontend/js/jquery.min.js"></script>
  <script src="/frontend/js/jquery-migrate-3.0.1.min.js"></script>
  <script src="/frontend/js/popper.min.js"></script>
  <script src="/frontend/js/bootstrap.min.js"></script>
  <script src="/frontend/js/jquery.easing.1.3.js"></script>
  <script src="/frontend/js/jquery.waypoints.min.js"></script>
  <script src="/frontend/js/jquery.stellar.min.js"></script>
  <script src="/frontend/js/owl.carousel.min.js"></script>
  <script src="/frontend/js/jquery.magnific-popup.min.js"></script>
  <script src="/frontend/js/aos.js"></script>
  <script src="/frontend/js/jquery.animateNumber.min.js"></script>
  <script src="/frontend/js/bootstrap-datepicker.js"></script>
  <script src="/frontend/js/scrollax.min.js"></script>
  <!-- <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBVWaKrjvy3MaE7SQ74_uJiULgl1JY0H2s&sensor=false"></script> -->
  <script src="/frontend/js/google-map.js"></script>
  <script src="/frontend/js/main.js"></script>
    
  </body>
</html>