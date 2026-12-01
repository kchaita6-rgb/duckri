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
              <p class="f1_color f_big2 m-0 text-left">Dream Machine</p>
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

<section class="section py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 class="section-title f1_color">Our Vision / วิสัยทัศน์ของเรา</h2>
        <div class="dot-1 text-left"><i></i></div>
        <p class="f_big3 mt-3">มุ่งมั่นสู่การเป็นผู้นำด้านการออกแบบและสร้างสรรค์นวัตกรรมเครื่องจักรอัตโนมัติในระดับมาตรฐานสากล เพื่อยกระดับภาคอุตสาหกรรมด้วยเทคโนโลยีที่ทันสมัย มีความแม่นยำ ปลอดภัย และคุ้มค่าสูงสุด พร้อมเคียงข้างการเติบโตอย่างยั่งยืนของพันธมิตรทุกองค์กร</p>
      </div>
      <div class="col-md-6 text-center">
        <img src="/frontend/img/s1.png" alt="vision" class="img-fluid rounded shadow-sm" style="max-height: 320px;">
      </div>
    </div>
  </div>
</section>

<section class="section py-5 bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-4">
        <h2 class="section-title f1_color">Our Clients / ลูกค้าที่ไว้วางใจ</h2>
        <div class="dot-1"><i></i></div>
        <p class="text-muted mt-2">ส่วนหนึ่งของลูกค้าองค์กรและโรงงานอุตสาหกรรมชั้นนำที่ให้ความไว้วางใจในบริการของเรา</p>
      </div>
    </div>
    <div class="row justify-content-center align-items-center text-center">
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-3 img-fluid h100" src="/frontend/img/logo/v1.png" alt="Client 1"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-1 img-fluid h100" src="/frontend/img/logo/v2.png" alt="Client 2"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-3 img-fluid h100" src="/frontend/img/logo/v3.jpg" alt="Client 3"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-4 img-fluid h100" src="/frontend/img/logo/v4.png" alt="Client 4"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-3 img-fluid h100" src="/frontend/img/logo/v5.png" alt="Client 5"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-1 img-fluid h100" src="/frontend/img/logo/v6.png" alt="Client 6"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-1 img-fluid h100" src="/frontend/img/logo/v7.png" alt="Client 7"></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><img class="p-2 img-fluid h100" src="/frontend/img/logo/v8.png" alt="Client 8"></div>
    </div>
  </div>
</section>


@endsection