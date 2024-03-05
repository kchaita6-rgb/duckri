@extends('frontend.layouts.default') 
@section('content')
<style>
  .about-video .play-btn {
    position: absolute;
    left: 50%;
    top: 50%;
    -webkit-transform: translate(-50%, -50%);
    transform: translate(-50%, -50%);
}
.play-btn {
    height: 70px;
    width: 70px;
    border-radius: 50%;
    color: #fff;
    line-height: 70px;
    font-size: 20px;
    text-align: center;
    background: #7aff91;
    display: inline-block;
    transition: .2s ease;
    box-shadow: 0px 23px 43px 0px rgba(94, 254, 198, 0.3);
}

[class^="ti-"], [class*=" ti-"] {
    font-family: 'themify';
    speak: none;
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    line-height: 1;
    -webkit-font-smoothing: antialiased;
    -moz-osx-font-smoothing: grayscale;
}
.ti-control-play:before {
    content: "\e6ad";
}
.f_big{
font-size: 5em;
}
.f_big2{
font-size: 2em;
}
.f_big3{
font-size: 1.2em;
}

</style>
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
      <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
          <div class="col-md-9 ftco-animate text-center">
          	<p class="breadcrumbs"><span class="mr-2"><a href="/">เกี่ยวกับเรา</a></span></p>
            <h1 class="mb-0 bread">About Us</h1>
          </div>
        </div>
      </div>
    </div>

    <section class="section-lg about pb-0">
  <div class="container">
    <div class="row">
    <div class="col-md-12 text-center py-5">
      <h1 class="f2_color">DUCK RIDERS DEVELOPMENT CO.,LTD.</h1>
      <h1 class="f1_color">บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด</h1>
      <div class="dot-1"><i></i></div>

      <div class="row" style="background-color: #dedede8a;">
        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">D</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">Drame Machine</p>
              <p class="text-left f_big3 m-0">สร้างเครื่องจักรในฝัน (ทุ่นแรง สะดวกสบาย มีคุณภาพ ปลอดภัย ถูกต้องแม่นยำ) </p>
            </div>
          </div>
        </div>

        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">U</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">Unity</p>
              <p class="text-left f_big3 m-0">ความเป็นหนึ่งเดียวกัน </p>
            </div>
          </div>
        </div>

        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">C</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">Customer Care</p>
              <p class="text-left f_big3 m-0">บริการลูกค้าด้วยหัวใจ ยิ้มแย้มแจ่มใส ถูกต้อง รวดเร็ว </p>
            </div>
          </div>
        </div>

        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">K</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">Knowledge Share</p>
              <p class="text-left f_big3 m-0">แลกเปลี่ยนความรู้และประสบการณ์ซึ่งกันและกันอย่างเปิดใจเพื่อให้เกิดความรู้และประสบการณ์ที่หลากหลายนำมาซึ่งสิ่งที่ดีและประสบการณ์ใหม่ๆ</p>
            </div>
          </div>
        </div>



      </div>
      <div class="col-12">
        <p class="f_big3 py-3">
      บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด ตั้งขึ้นเมื่อ 14 มิถุนายน 2554   ซึ่งบริษัทของเรา รับออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ 
          ออกแบบระบบคอนโทรล ตู้คอนโทรล Wiring รับประกอบเครื่องจักรตามแบบ รับผลิตชิ้นส่วนเครื่องจักร 
          ตามแบบ โดยเครื่องจักรที่เราออกแบบก็จะมีลักษณะรูปร่างการทำงานที่แตกต่าง การทำงานที่ต่างกันไป ตามแต่ลูกค้าจะต้องการ</p>
        </div>

        <div class="col-12">
          <div class="img img-2 d-flex justify-content-center align-items-center" style="background-image: url(/frontend/img/pj1.png); height: 35vw !important;  background-color: #eeedeed6;">
            <a href="https://www.youtube.com/watch?v=l-nhK5WdDkI" class="icon popup-vimeo d-flex justify-content-center align-items-center">
              <span class="icon-play"></span>
            </a>
          </div>
			  </div>
 



    </div>




  
      <!-- <div class="col-lg-12 img img-2 d-flex justify-content-center align-items-center" style="background-image: url(/frontend/img/pp1.jpg);">
						<a href="https://www.youtube.com/watch?v=l-nhK5WdDkI" class="icon popup-vimeo d-flex justify-content-center align-items-center">
							<span class="icon-play"></span>
						</a>
					</div> -->

      <!-- <div class="col-lg-12">
        <div class="about-video">
          <img class="img-fluid w-100" src="/frontend/img/video-thumb.jpg" alt="video-thumb">
          <a class="venobox play-btn vbox-item" href="https://www.youtube.com/embed/2yoYxetUrWQ" data-vbtype="iframe"><i class="ti-control-play"></i></a>
        </div>
      </div> -->
    </div>
  </div>
  <!-- <img src="images/background-shape/green-dot.png" alt="background-shape" class="about-bg-1 up-down-animation">
  <img src="images/background-shape/blue-dot.png" alt="background-shape" class="about-bg-2 left-right-animation">
  <img src="images/background-shape/green-half-cycle.png" alt="background-shape" class="about-bg-3 up-down-animation">
  <img src="images/background-shape/seo-ball-1.png" alt="background-shape" class="about-bg-4 left-right-animation">
  <img src="images/background-shape/team-bg-triangle.png" alt="background-shape" class="about-bg-5 up-down-animation">
  <img src="images/background-shape/service-half-cycle.png" alt="background-shape" class="about-bg-6 left-right-animation"> -->

</section>


<!-- <section class="section product" style="background-image: url(images/backgrounds/about-bg.png);">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-12 text-center">
        <h2 class="section-title">Our Product</h2>
        <p class="mb-100">Far far away, behind the word mountains, far from the <br> countries Vokalia and Consonantia.</p>
      </div>
      <div class="col-md-4 col-sm-6 mb-50">
        <a href="#"><img src="images/product/product-1.jpg" alt="product-img" class="rounded w-100 img-fluid"></a>
      </div>
      <div class="col-md-4 col-sm-6 mb-50">
        <a href="#"><img src="images/product/product-2.jpg" alt="product-img" class="rounded w-100 img-fluid"></a>
      </div>
      <div class="col-md-4 col-sm-6 mb-50">
        <a href="#"><img src="images/product/product-3.jpg" alt="product-img" class="rounded w-100 img-fluid"></a>
      </div>
      <div class="col-12 text-center">
        <a href="#" class="btn btn-primary">Explore More Product</a>
      </div>
    </div>
  </div>
  </section> -->

<!-- <section class="section">
  <div class="container">
    <div class="row">
      <div class="col-md-6">
        <h2 class="section-title">Our Vision</h2>
        <p>Far far away, behind the word mountains,
          far from the countries Vokalia and Consonantia,
          there live the blind texts. Separated they
          live in Bookmarksgrove right at the coast of the
          Semantics, a large language ocean.</p>
      </div>
      <div class="col-md-6">
        <img src="images/about/vision.png" alt="vision" class="img-fluid w-100">
      </div>
    </div>
  </div>
</section> -->

<!-- <section class="section">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center">
        <h2 class="section-title">Our Clients</h2>
        <ul class="list-inline text-center">
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-1.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-2.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-3.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-4.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-5.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-6.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-7.png" alt="clients-logo" class="img-fluid"></a></li>
          <li class="list-inline-item mx-5 mb-5"><a href="#"><img src="images/clients-logo/client-8.png" alt="clients-logo" class="img-fluid"></a></li>
        </ul>
      </div>
    </div>
  </div>
</section> -->
<!-- /clients -->


@endsection