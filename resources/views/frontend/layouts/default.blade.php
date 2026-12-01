<!DOCTYPE html>
<html lang="en">

<head>
  <title>@yield('title', 'Duck-Riders - Design and Solution for machine')</title>
  <meta name="description" content="@yield('meta_description', 'รับออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ ออกแบบระบบคอนโทรล ตู้คอนโทรล Wiring รับประกอบเครื่องจักรตามแบบ รับผลิตชิ้นส่วนเครื่องจักร ตามแบบ โดยเครื่องจักรที่เราออกแบบก็จะมีลักษณะรูปร่างการทำงานที่แตกต่าง การทำงานที่ต่างกันไป ตามแต่ลูกค้าจะต้องการ')" />
  <meta name="keywords" content="@yield('meta_keywords', 'Duck Riders, ออกแบบเครื่องจักรอัตโนมัติ, ตู้คอนโทรล, Automation, FujiMAC, FujiMAC 40RⅡ, FujiMAC 40R2, ปั๊มลมไดอะแฟรม, เครื่องเติมอากาศ')" />
  <meta name="robots" content="@yield('meta_robots', 'index, follow')" />
  @if(!empty($google_meta))
  <meta name="google-site-verification" content="{{ $google_meta }}" />
  @endif

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @yield('canonical')
  @yield('schema')

  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700,800" rel="stylesheet">
  <link rel="stylesheet" href="/frontend/css/open-iconic-bootstrap.min.css">
  <link rel="stylesheet" href="/frontend/css/animate.css">
  <link rel="stylesheet" href="/frontend/css/owl.carousel.min.css">
  <link rel="stylesheet" href="/frontend/css/owl.theme.default.min.css">
  <link rel="stylesheet" href="/frontend/css/magnific-popup.css">
  <link rel="stylesheet" href="/frontend/css/aos.css">
  <link rel="stylesheet" href="/frontend/css/ionicons.min.css">
  <link rel="stylesheet" href="/frontend/css/bootstrap-datepicker.css">
  <link rel="stylesheet" href="/frontend/css/jquery.timepicker.css">
  <link rel="stylesheet" href="/frontend/css/flaticon.css">
  <link rel="stylesheet" href="/frontend/css/icomoon.css">
  <link rel="stylesheet" href="/frontend/css/style.css">
  <link rel="stylesheet" href="/frontend/css/font-awesome-4.7.0/css/font-awesome.min.css">
  <!-- <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css"> -->

  <!-- owlcarousel2 Stylesheets -->
  <!-- <link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
<link href="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/assets/owl.theme.default.min.css" rel="stylesheet">
<script src="https://owlcarousel2.github.io/OwlCarousel2/assets/vendors/jquery.min.js">
</script>
 <script src="https://owlcarousel2.github.io/OwlCarousel2/assets/owlcarousel/owl.carousel.js">
   </script> -->


   <!-- <link href="/frontend/owl-carousel/owl.carousel.css" rel="stylesheet">
    <link href="/frontend/owl-carousel/owl.theme.css" rel="stylesheet"> -->


  
    <!-- Owl Stylesheets -->
    <!-- <link rel="stylesheet" href="/frontend/assets/owlcarousel/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="/frontend/assets/owlcarousel/assets/owl.theme.default.min.css"> -->

  <style>
    @import url('https://fonts.googleapis.com/css2?family=Prompt&display=swap');
  </style>
  <style>
    html {
      scroll-padding-top: 90px;
      overflow-x: hidden;
      max-width: 100%;
    }

    body {
      overflow-x: hidden;
      max-width: 100%;
    }

    body,
    td,
    th,
    tr,
    table,
    a,
    p,
    h1,
    h2,
    h3,
    h4,
    h5,
    div,
    span:not(.oi):not(.fa):not(.icon):not([class*="icon-"]):not([class*="ion-"]):not([class*="flaticon-"]) {
      font-family: 'Prompt', sans-serif !important;
    }

    .oi {
      font-family: 'Icons' !important;
    }

    .icon,
    [class^="icon-"],
    [class*=" icon-"] {
      font-family: 'icomoon' !important;
    }

    [class^="ion-"],
    [class*=" ion-"] {
      font-family: 'Ionicons' !important;
    }

    .fa,
    [class^="fa-"],
    [class*=" fa-"] {
      font-family: 'FontAwesome' !important;
    }
  </style>

  <!-- Load jQuery in head so inline scripts in content never throw "$ is not defined" -->
  <script src="/frontend/js/jquery.min.js"></script>
  <script src="/frontend/js/jquery-migrate-3.0.1.min.js"></script>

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

    .dot-1 i,
    .dot-1:before {
      display: inline-block;
      height: 7.21px;
      width: 6px;
      transform: skewX(-20deg);
    }

    .dot-1:after,
    .dot-2:before {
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

    .bg_section2 {
      backdrop-filter: blur(10px);
      background: #afafaf17;
    }

    .img_center {
      display: flex;
      justify-content: center;
    }

    .img_center .h100 {
      max-height: 100px;
    }

    .img_center .h200 {
      max-height: 300px;
    }

    .b_shadow {
      box-shadow: rgba(0, 0, 0, 0.35) 0px 5px 15px;
      background: #ffa45c !important;
      color: #000 !important;
      border: 2px solid #ebe8e8 !important;
      /* animation: pulse 3s infinite; */
    }
    .form-control:disabled, .form-control[readonly] {
        background-color: #e9ecef !important;
    }
    .hero-wrap .slider-text .bread,
    .hero-wrap .slider-text .breadcrumbs span,
    .hero-wrap .slider-text .breadcrumbs span a {
        color: #ffffff !important;
    }
  </style>
</head>

<body class="goto-here">


@include('frontend.layouts._global.navbar_top')
  @include('frontend.layouts._global.navbar')

  <!-- END nav -->
  @if($detailPage['activeBanner'])
  @include('frontend.layouts._global.banner')
  @endif

  @yield('content')
  @include('frontend.layouts._global.footer')
  <!-- loader -->
  <div id="ftco-loader" class="show fullscreen"><svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
    </svg></div>

  <style>
    .modal-content {
      backdrop-filter: blur(10px);
      background-color: #f7f7f7b0 !important;
    }

    .form-group .form-control {
      border-radius: 9px !important;
    }

    .btn-main {
      font-size: 1.3em;

      color: #fff;
      background-color: #ffa45c !important;
      box-shadow: rgba(0, 0, 0, 0.24) 0px 3px 8px;
    }

    .text-black {
      color: #575757;
    }

    /* .form-control {
    display: block;
    width: 100%;
    font-size: 1rem;
    font-weight: 400;
    line-height: 1.5;
    border-color: #00ac96 !important;
    border-style: solid !important;
    border-width: 0 0 1px 0 !important;
    padding: 0px !important;
    color: #495057;
    height: auto;
    border-radius: 0;
    background-color: #fff;
    background-clip: padding-box;
} */
  </style>
  <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header border-bottom-0">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-title text-center">
            <h4 class="text-black py-3">Login</h4>
            <!-- <img style="width:45%;" class="mb-3" src="/frontend/img/p12.png"> -->
          </div>
          <div class="d-flex flex-column text-center">
            <form action="/login" method="post">
              @csrf
              @if("" != session()->get('login_err'))
              <div class="alert alert-danger alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-exclamation-triangle"></i> คำเตือน</h5>
                  <p class="mb-0">{{ session()->get('login_err') }}</p>
              </div>
              @endif  
              
              <div class="form-group">
                <input type="email" class="form-control" name="email" id="email" placeholder="Your email address..." required>
              </div>
              <div class="form-group mb-1">
                <input type="password" class="form-control" name="password"  id="password" placeholder="Your password..." required>
              </div>
              <div class="text-right text-muted delimiter pb-3"><a href="#" onclick="$('#loginModal').modal('hide');" data-toggle="modal" data-target="#forgetPasswordModal" class="text-black">Forgot password?</a> </div>
              <button  type="submit" class="btn btn-main btn-block btn-round text-black">Login</button>
            </form>

          </div>
        </div>
        <div class="modal-footer d-flex justify-content-center">
          <div class="signup-section text-black">ยังไม่มี Account ? <a href="#" onclick="$('#loginModal').modal('hide');" data-toggle="modal" data-target="#registerModal" class="text-info"> Sign Up</a>.</div>
        </div>
      </div>
    </div>
  </div>
  <div class="modal fade" id="registerModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header border-bottom-0">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-title text-center">
            <h4 class="text-black py-3">Register</h4>
            <!-- <img style="width:45%;" class="mb-3" src="/frontend/img/p12.png"> -->
          </div>
          <div class="d-flex flex-column text-center">
          <form action="/register" method="post">
              @csrf
              @if("" != session()->get('register_err'))
              <div class="alert alert-danger alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-exclamation-triangle"></i> คำเตือน</h5>
                  <p class="mb-0">{{ session()->get('register_err') }}</p>
              </div>
              @endif  
              @if("" != session()->get('register_success'))
              <div class="alert alert-success alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-check-circle"></i> สำเร็จ</h5>
                  <p class="mb-0">{{ session()->get('register_success') }}</p>
              </div>
              @endif  

              <div class="form-group text-left m-0">
                Email:
                <input type="email" class="form-control" id="email" name="email" placeholder="Your email address..." required>
              </div>
              <div class="form-group text-left m-0">
                Phone:
                <input type="text" class="form-control justNum" maxlength="10" id="phone" name="phone" placeholder="Your phone number..." required>
              </div>
              <div class="form-group text-left m-0 ">
                Password:
                <input type="password" class="form-control" minlength="8" id="password" name="password" placeholder="Your password..." required>
              </div>
              <div class="form-group text-left m-0 mb-4 ">
                Confirm Password:
                <input type="password" class="form-control" minlength="8" id="confirm_password"  name="confirm_password" placeholder="Your password..." required>
              </div>
              <button  type="submit"  class="btn btn-main btn-block btn-round text-black">สมัครสมาชิก</button>
            </form>

          </div>
        </div>
        <div class="modal-footer d-flex justify-content-center">
          <div class="signup-section text-black">มี Account ? <a href="#" onclick="$('#registerModal').modal('hide');" data-toggle="modal" data-target="#loginModal" class="text-info"> Sign In</a>.</div>
        </div>
      </div>
    </div>
  </div>

  <div class="modal fade" id="forgetPasswordModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="modal-header border-bottom-0">
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-title text-center">
            <h4 class="text-black py-3">Forget password </h4>
            <!-- <img style="width:45%;" class="mb-3" src="/frontend/img/p12.png"> -->
          </div>
          <div class="d-flex flex-column text-center">
            <form action="forget_password" class="billing-form" method="post">
              @csrf
              @if("" != session()->get('forget_err'))
              <div class="alert alert-danger alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-exclamation-triangle"></i> คำเตือน</h5>
                  <p class="mb-0">{{ session()->get('forget_err') }}</p>
              </div>
              @endif  
              @if("" != session()->get('forget_success'))
              <div class="alert alert-success alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-check-circle"></i> สำเร็จ</h5>
                  <p class="mb-0">{{ session()->get('forget_success') }}</p>
              </div>
              @endif  

              <div class="form-group text-left m-0 mb-4">
                Email:
                <input type="email" class="form-control" id="email" name="email" placeholder="Your email address...">
              </div>
              <button type="submit" class="btn btn-main btn-block btn-round text-black">ยืนยันตัวตน</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
 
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
  <!-- <script src="/frontend/js/google-map.js"></script> -->
  <script src="/frontend/js/main.js"></script>





  <script>
     @if("" != session()->get('login_err'))
     $('#loginModal').modal('show');
     @endif

     @if("" != session()->get('register_err'))
     $('#registerModal').modal('show');
     @endif

     @if("" != session()->get('register_success'))
     $('#registerModal').modal('show');
     @endif
     
     @if("" != session()->get('forget_err'))
     $('#forgetPasswordModal').modal('show');
     @endif

     @if("" != session()->get('forget_success'))
     $('#forgetPasswordModal').modal('show');
     @endif

     $('.justNum').keydown(function(event){
        var kc, num, rt = false;
        kc = event.keyCode;
        console.log(kc)
        if(kc == 8 || ((kc > 47 && kc < 58) || (kc > 95 && kc < 106))) rt = true;
        return rt;
    });
    
    // $('#forgetPasswordModal').modal('show');
  </script>

  <div id="cartToast" style="display: none; position: fixed; bottom: 30px; right: 30px; z-index: 99999; background: #28a745; color: #fff; padding: 12px 20px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.25); font-size: 15px; align-items: center;">
    <span class="ion-ios-checkmark-circle mr-2" style="font-size: 22px;"></span>
    <span id="cartToastMsg">เพิ่มสินค้าลงในตะกร้าเรียบร้อยแล้ว</span>
    <a href="/cart" class="btn btn-sm btn-light ml-3 text-dark font-weight-bold" style="border-radius: 4px;">ดูตะกร้า</a>
  </div>

  <style>
    @keyframes cartPulse {
      0% { transform: scale(1); }
      50% { transform: scale(1.25); color: #ffa45c; }
      100% { transform: scale(1); }
    }
    .pulse-cart {
      animation: cartPulse 0.5s ease-in-out;
    }
  </style>

  <script>
    function addToCartAjax(id, btn, e) {
      if (e) {
        e.preventDefault();
        e.stopPropagation();
      }
      var $btn = $(btn);
      if ($btn.data('loading')) return false;
      $btn.data('loading', true);

      var originalHtml = $btn.html();
      $btn.html('<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true" style="width: 14px; height: 14px; border-width: 2px;"></span> เพิ่ม...');

      var token = $('meta[name="csrf-token"]').attr('content');

      $.ajax({
        url: '/addToCart',
        type: 'POST',
        data: {
          id: id,
          amount: 1,
          _token: token
        },
        headers: {
          'X-CSRF-TOKEN': token
        },
        dataType: 'json',
        success: function(response) {
          $btn.data('loading', false);
          if (response && response.status === 'success') {
            if (response.cartCount !== undefined) {
              $('.cart-count-num').text(response.cartCount);
              $('.nav-item.cta.cta-colored').addClass('pulse-cart');
              setTimeout(function(){ $('.nav-item.cta.cta-colored').removeClass('pulse-cart'); }, 600);
            }
            $btn.removeClass('btn-dark').addClass('btn-success');
            $btn.html('<i class="ion-ios-checkmark mr-1"></i> เพิ่มแล้ว');
            showCartToast('เพิ่มสินค้าลงในตะกร้าเรียบร้อยแล้ว (+1)');
            setTimeout(function() {
              $btn.removeClass('btn-success').addClass('btn-dark');
              $btn.html(originalHtml);
            }, 1200);
          } else {
            $btn.html(originalHtml);
            alert((response && response.message) ? response.message : 'เกิดข้อผิดพลาดในการเพิ่มสินค้า');
          }
        },
        error: function(xhr) {
          $btn.data('loading', false);
          $btn.html(originalHtml);
          alert('ไม่สามารถเพิ่มสินค้าลงในตะกร้าได้ กรุณาลองใหม่อีกครั้ง');
        }
      });
      return false;
    }

    function showCartToast(msg) {
      if (msg) $('#cartToastMsg').text(msg);
      $('#cartToast').stop(true, true).css({display: 'flex', opacity: 0}).animate({opacity: 1}, 200);
      clearTimeout(window.cartToastTimeout);
      window.cartToastTimeout = setTimeout(function() {
        $('#cartToast').animate({opacity: 0}, 300, function(){ $(this).hide(); });
      }, 3000);
    }
  </script>
</body>

</html>