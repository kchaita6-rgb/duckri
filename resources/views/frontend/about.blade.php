{{-- หน้าเกี่ยวกับบริษัท (About Us) — แสดงข้อมูลบริษัท ค่านิยม D-U-C-K วิสัยทัศน์ ศักยภาพทีมงาน มาตรฐานความปลอดภัย และรายชื่อลูกค้า (รองรับ Desktop และ Mobile Portrait) --}}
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
          	<p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('solutions_service.about.breadcrumb') }}</a></span></p>
            <h1 class="mb-0 bread">{{ __('solutions_service.about.hero_title') }}</h1>
          </div>
        </div>
      </div>
    </div>

    {{-- ส่วนที่ 1: แนะนำบริษัทและค่านิยมองค์กร D-U-C-K --}}
    <section id="about-company" class="section-lg about pb-0">
  <div class="container">
    <div class="row">
    <div class="col-md-12 text-center py-5">
      <h1 class="f2_color">{{ __('solutions_service.about.company_en') }}</h1>
      <h1 class="f1_color">{{ __('solutions_service.about.company_th') }}</h1>
      <div class="dot-1"><i></i></div>

      <div class="row" style="background-color: #dedede8a;">
        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">D</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">{{ __('solutions_service.about.d_title') }}</p>
              <p class="text-left f_big3 m-0">{{ __('solutions_service.about.d_desc') }}</p>
            </div>
          </div>
        </div>

        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">U</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">{{ __('solutions_service.about.u_title') }}</p>
              <p class="text-left f_big3 m-0">{{ __('solutions_service.about.u_desc') }}</p>
            </div>
          </div>
        </div>

        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">C</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">{{ __('solutions_service.about.c_title') }}</p>
              <p class="text-left f_big3 m-0">{{ __('solutions_service.about.c_desc') }}</p>
            </div>
          </div>
        </div>

        <div class="col-10 offset-1 col-md-8 offset-md-2">
          <div class="row">
            <div class="col-md-4">
              <p class="f2_color f_big">K</p>
            </div>
            <div class="col-md-8 p-3">
              <p class="f1_color f_big2 m-0 text-left">{{ __('solutions_service.about.k_title') }}</p>
              <p class="text-left f_big3 m-0">{{ __('solutions_service.about.k_desc') }}</p>
            </div>
          </div>
        </div>



      </div>
      <div class="col-12">
        <p class="f_big3 py-3">{{ __('solutions_service.about.history') }}</p>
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

{{-- ส่วนที่ 2: วิสัยทัศน์องค์กร --}}
<section id="about-vision" class="section py-5">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-md-6">
        <h2 class="section-title f1_color">{{ __('solutions_service.about.vision_title') }}</h2>
        <div class="dot-1 text-left"><i></i></div>
        <p class="f_big3 mt-3">{{ __('solutions_service.about.vision_desc') }}</p>
      </div>
      <div class="col-md-6 text-center">
        <img src="/frontend/img/s1.png" alt="vision" class="img-fluid rounded shadow-sm" style="max-height: 320px;">
      </div>
    </div>
  </div>
</section>

{{-- TEAM CAPABILITY & CONTINUOUS UPSKILLING --}}
{{-- ส่วนที่ 3: ศักยภาพและการพัฒนาทักษะทีมงาน --}}
<section id="team-capability" class="section py-5 bg-light" style="border-top: 1px solid #e9ecef;">
  <style>
    #team-capability .drd-cap-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
      box-shadow: 0 4px 14px rgba(0, 0, 0, .04);
    }
    #team-capability .drd-cap-gallery {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 4px;
      background: #e5e7eb;
    }
    #team-capability .drd-cap-gallery img {
      width: 100%;
      height: 200px;
      object-fit: cover;
      display: block;
    }
    #team-capability .drd-cap-body {
      padding: 1.35rem;
      flex: 1;
    }
    #team-capability .drd-cap-tag {
      display: inline-block;
      background: rgba(0, 166, 81, .1);
      color: #0b8744;
      font-weight: 700;
      font-size: .78rem;
      padding: 4px 10px;
      border-radius: 999px;
      margin-bottom: .6rem;
    }
    #team-capability .drd-cap-body h3 {
      font-size: 1.15rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: .5rem;
    }
    #team-capability .drd-cap-body p,
    #team-capability .drd-cap-body li {
      font-size: .92rem;
      color: #4b5563;
      line-height: 1.6;
    }
    #team-capability .drd-cap-body ul {
      padding-left: 1.1rem;
      margin-bottom: 0;
    }
    #team-capability .drd-expo-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 14px rgba(0, 0, 0, .04);
    }
    #team-capability .drd-expo-gallery {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr;
      gap: 4px;
      background: #e5e7eb;
    }
    #team-capability .drd-expo-gallery img {
      width: 100%;
      height: 220px;
      object-fit: cover;
      display: block;
    }
    @media (max-width: 767.98px) {
      #team-capability .drd-expo-gallery {
        grid-template-columns: 1fr;
      }
      #team-capability .drd-expo-gallery img {
        height: 180px;
      }
    }
  </style>

  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-4">
        <h2 class="section-title f1_color">{{ __('solutions_service.about.cap_title') }}</h2>
        <div class="dot-1"><i></i></div>
        <p class="text-muted mt-2">{{ __('solutions_service.about.cap_sub') }}</p>
      </div>
    </div>

    <div class="row">
      <div class="col-md-6 mb-4">
        <div class="drd-cap-card">
          <div class="drd-cap-gallery">
            <img src="/frontend/img/about/fanuc-training-group.jpg" alt="FANUC Thai Limited Robot Training Team" loading="lazy">
            <img src="/frontend/img/about/fanuc-lr-mate-200id.jpg" alt="Hands-on FANUC LR Mate 200iD Robot Training" loading="lazy">
          </div>
          <div class="drd-cap-body">
            <span class="drd-cap-tag">{{ __('solutions_service.about.cap1_tag') }}</span>
            <h3>{{ __('solutions_service.about.cap1_title') }}</h3>
            <p>{{ __('solutions_service.about.cap1_desc') }}</p>
            <ul>
              <li>{!! __('solutions_service.about.cap1_li1') !!}</li>
              <li>{!! __('solutions_service.about.cap1_li2') !!}</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-4">
        <div class="drd-cap-card">
          <div class="drd-cap-gallery">
            <img src="/frontend/img/about/mitsubishi-training-group.jpg" alt="Mitsubishi Electric Advanced Robot Training Team" loading="lazy">
            <img src="/frontend/img/about/mitsubishi-melfa-force-1.jpg" alt="Mitsubishi MELFA Force Sensor Training" loading="lazy">
          </div>
          <div class="drd-cap-body">
            <span class="drd-cap-tag">{{ __('solutions_service.about.cap2_tag') }}</span>
            <h3>{{ __('solutions_service.about.cap2_title') }}</h3>
            <p>{!! __('solutions_service.about.cap2_desc') !!}</p>
            <ul>
              <li>{!! __('solutions_service.about.cap2_li1') !!}</li>
              <li>{!! __('solutions_service.about.cap2_li2') !!}</li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <div class="drd-expo-card">
          <div class="row no-gutters align-items-center">
            <div class="col-lg-7">
              <div class="drd-expo-gallery">
                <img src="/frontend/img/about/intelligent-asia-2025-group.jpg" alt="DRD Team at Intelligent Asia 2025 Taipei" loading="lazy">
                <img src="/frontend/img/about/intelligent-asia-2025-hunson.jpg" alt="HUNSON 3D Vision &amp; Laser Inspection Booth" loading="lazy">
                <img src="/frontend/img/about/intelligent-asia-2025-weifong.jpg" alt="WEI FONG PRECISION Linear Motion Booth" loading="lazy">
              </div>
            </div>
            <div class="col-lg-5">
              <div class="drd-cap-body">
                <span class="drd-cap-tag" style="background: rgba(247, 148, 29, .14); color: #c96d06;">{{ __('solutions_service.about.cap3_tag') }}</span>
                <h3>{{ __('solutions_service.about.cap3_title') }}</h3>
                <p>{{ __('solutions_service.about.cap3_desc') }}</p>
                <ul>
                  <li>{!! __('solutions_service.about.cap3_li1') !!}</li>
                  <li>{!! __('solutions_service.about.cap3_li2') !!}</li>
                </ul>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- SAFETY & WORKPLACE STANDARDS --}}
{{-- ส่วนที่ 4: มาตรฐานความปลอดภัยในการทำงาน --}}
<section id="safety-standards" class="section py-5">
  <style>
    #safety-standards .drd-safety-box {
      background: #fff;
      border: 1px solid #d1fae5;
      border-left: 5px solid #00a651;
      border-radius: 12px;
      padding: 1.75rem;
      box-shadow: 0 6px 20px rgba(0, 166, 81, .06);
    }
    #safety-standards .drd-cert-img {
      width: 100%;
      border-radius: 8px;
      border: 1px solid #e5e7eb;
      box-shadow: 0 4px 10px rgba(0, 0, 0, .06);
    }
  </style>

  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-4">
        <h2 class="section-title f1_color">{{ __('solutions_service.about.safety_title') }}</h2>
        <div class="dot-1"><i></i></div>
        <p class="text-muted mt-2">{{ __('solutions_service.about.safety_sub') }}</p>
      </div>
    </div>

    <div class="drd-safety-box">
      <div class="row align-items-center">
        <div class="col-lg-5 mb-4 mb-lg-0">
          <span class="badge badge-success px-3 py-2 mb-3" style="background-color: #00a651; font-size: .82rem;">{{ __('solutions_service.about.safety_badge') }}</span>
          <h3 class="font-weight-bold text-dark mb-3">{{ __('solutions_service.about.safety_heading') }}</h3>
          <p class="text-muted" style="line-height: 1.65;">
            {!! __('solutions_service.about.safety_desc') !!}
          </p>
          <ul class="text-muted pl-3 mb-0" style="line-height: 1.7;">
            <li>{{ __('solutions_service.about.safety_li1') }}</li>
            <li>{{ __('solutions_service.about.safety_li2') }}</li>
          </ul>
        </div>
        <div class="col-lg-7">
          <div class="row">
            <div class="col-sm-6 mb-3 mb-sm-0">
              <img src="/frontend/img/about/safety-cert-1.jpg" alt="{{ dr_is_en() ? 'Safety Supervisor Certificate - Duck Riders' : 'วุฒิบัตร จป. ระดับหัวหน้างาน - ดั๊ค ไรเดอร์ส' }}" class="drd-cert-img" loading="lazy">
            </div>
            <div class="col-sm-6">
              <img src="/frontend/img/about/safety-cert-2.jpg" alt="{{ dr_is_en() ? 'Safety Supervisor Certificate - Duck Riders' : 'วุฒิบัตร จป. ระดับหัวหน้างาน - ดั๊ค ไรเดอร์ส' }}" class="drd-cert-img" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- ส่วนที่ 5: ลูกค้าและองค์กรที่ไว้วางใจ --}}
<section id="about-clients" class="section py-5 bg-light">
  <style>
    .client-logo-box {
      height: 95px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 10px 14px;
    }
    .client-logo-box img {
      max-width: 170px;
      max-height: 70px;
      width: auto;
      height: auto;
      object-fit: contain;
    }
  </style>
  <div class="container">
    <div class="row">
      <div class="col-lg-12 text-center mb-4">
        <h2 class="section-title f1_color">{{ __('solutions_service.about.clients_title') }}</h2>
        <div class="dot-1"><i></i></div>
        <p class="text-muted mt-2">{{ __('solutions_service.about.clients_sub') }}</p>
      </div>
    </div>
    <div class="row justify-content-center align-items-center text-center">
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v1.png" alt="DAIKIN"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v2.png" alt="Honda Lock"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v3.png" alt="YUASA"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v4.png" alt="DENSO"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v5.png" alt="MITSUBISHI ELECTRIC"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v6.png" alt="USE FLO-LINE"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v7.png" alt="YANMAR"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v8.png" alt="YAZAKI"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v9.png" alt="THACOM"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v10.png" alt="YASKAWA"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v11.png" alt="Maco"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v12.png" alt="TMP"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v13.png" alt="KMUTNB"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v14.png" alt="SANKO SHOJI CO., LTD."></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v15.png" alt="KMUTT"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v16.png" alt="SCI - SIAM COMPRESSOR INDUSTRY CO., LTD."></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v17.png" alt="YAMATO BRAZING CO., LTD."></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v18.png" alt="FUJI"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v19.png" alt="DOCKWEILER"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v20.png" alt="TDS Technology (Thailand) Co., Ltd"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v21.png" alt="Maruka"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v22.png" alt="S.Y.GROUP"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v23.png" alt="JTECH MACHINERY"></div></div>
      <div class="col-6 col-sm-4 col-md-3 mb-4"><div class="client-logo-box"><img src="/frontend/img/logo/v24.png" alt="Customer Logo"></div></div>
    </div>
  </div>
</section>


@include('frontend.partials.section_timeline', [
  'sections' => [
    ['id' => 'about-company', 'label' => __('solutions_service.about.tl_about')],
    ['id' => 'about-vision', 'label' => __('solutions_service.about.tl_vision')],
    ['id' => 'team-capability', 'label' => __('solutions_service.about.tl_team')],
    ['id' => 'safety-standards', 'label' => __('solutions_service.about.tl_safety')],
    ['id' => 'about-clients', 'label' => __('solutions_service.about.tl_clients')],
  ]
])
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (หน้าเกี่ยวกับบริษัท) --}}
@section('mobile_portrait_content')
	@php
		$mpAboutLogos = [
			['img' => 'v1.png', 'name' => 'DAIKIN'],
			['img' => 'v2.png', 'name' => 'Honda Lock'],
			['img' => 'v3.png', 'name' => 'YUASA'],
			['img' => 'v4.png', 'name' => 'DENSO'],
			['img' => 'v5.png', 'name' => 'MITSUBISHI ELECTRIC'],
			['img' => 'v6.png', 'name' => 'USE FLO-LINE'],
			['img' => 'v7.png', 'name' => 'YANMAR'],
			['img' => 'v8.png', 'name' => 'YAZAKI'],
			['img' => 'v9.png', 'name' => 'THACOM'],
			['img' => 'v10.png', 'name' => 'YASKAWA'],
			['img' => 'v11.png', 'name' => 'Maco'],
			['img' => 'v12.png', 'name' => 'TMP'],
			['img' => 'v13.png', 'name' => 'KMUTNB'],
			['img' => 'v14.png', 'name' => 'SANKO SHOJI CO., LTD.'],
			['img' => 'v15.png', 'name' => 'KMUTT'],
			['img' => 'v16.png', 'name' => 'SCI'],
			['img' => 'v17.png', 'name' => 'YAMATO BRAZING'],
			['img' => 'v18.png', 'name' => 'FUJI'],
			['img' => 'v19.png', 'name' => 'DOCKWEILER'],
			['img' => 'v20.png', 'name' => 'TDS Technology'],
			['img' => 'v21.png', 'name' => 'Maruka'],
			['img' => 'v22.png', 'name' => 'S.Y.GROUP'],
			['img' => 'v23.png', 'name' => 'JTECH MACHINERY'],
			['img' => 'v24.png', 'name' => 'Industrial Partner Logo'],
		];
	@endphp

	{{-- Dark Navy About Header Card --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 8px;">
		<span class="dr-mp-badge-emerald" style="align-self: flex-start;">{{ __('solutions_service.about.mp_est_badge') }}</span>
		<h1 style="margin: 0; font-size: 20.5px; font-weight: 700; color: #ffffff; line-height: 1.28;">{{ __('solutions_service.about.company_th') }}</h1>
		<p style="margin: 0; font-size: 12.5px; color: #eff1f0; line-height: 1.55;">
			{{ __('solutions_service.about.mp_hero_desc') }}
		</p>
	</section>

	{{-- Company Intro Video Card --}}
	<section class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 10px;">
		<a href="https://www.youtube.com/watch?v=l-nhK5WdDkI" target="_blank" rel="noopener noreferrer" style="position: relative; display: block; border-radius: 10px; overflow: hidden; background: #162231;">
			<img src="/frontend/img/pj1.png" alt="{{ __('solutions_service.about.mp_video_sub') }}" style="width: 100%; height: 175px; object-fit: cover; opacity: 0.85; display: block;">
			<div style="position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; background: rgba(9, 17, 28, 0.25);">
				<span style="width: 48px; height: 48px; border-radius: 9999px; background: rgba(232, 97, 26, 0.94); color: #ffffff; display: inline-flex; align-items: center; justify-content: center;">
					<span class="material-symbols-outlined" style="font-size: 28px;" aria-hidden="true">play_arrow</span>
				</span>
			</div>
		</a>
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<div>
				<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">COMPANY PROFILE VIDEO</span>
				<p style="margin: 2px 0 0; font-size: 12.5px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_video_sub') }}</p>
			</div>
			<a href="https://www.youtube.com/watch?v=l-nhK5WdDkI" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="flex-shrink: 0; padding: 6px 10px; font-size: 11.5px;">YouTube</a>
		</div>
	</section>

	{{-- D-U-C-K Core Values --}}
	<section aria-label="{{ __('solutions_service.about.mp_duck_title') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 4px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.about.mp_duck_title') }}</h2>
			<div class="dr-mp-divider-3" aria-hidden="true">
				<span style="background-color: #005f2e;"></span>
				<span style="background-color: #becabc;"></span>
				<span style="background-color: #a43d00;"></span>
			</div>
		</div>

		<div style="display: flex; flex-direction: column; gap: 8px;">
			<div class="dr-mp-card-low" style="padding: 10px 12px; border-radius: 10px; display: flex; gap: 10px; align-items: flex-start;">
				<span class="dr-mp-display" style="width: 32px; height: 32px; flex-shrink: 0; border-radius: 9999px; background: #005f2e; color: #ffffff; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">D</span>
				<div>
					<h3 style="margin: 0 0 2px; font-size: 14px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_d_title') }}</h3>
					<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ __('solutions_service.about.mp_d_desc') }}</p>
				</div>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px 12px; border-radius: 10px; display: flex; gap: 10px; align-items: flex-start;">
				<span class="dr-mp-display" style="width: 32px; height: 32px; flex-shrink: 0; border-radius: 9999px; background: #005f2e; color: #ffffff; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">U</span>
				<div>
					<h3 style="margin: 0 0 2px; font-size: 14px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_u_title') }}</h3>
					<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ __('solutions_service.about.mp_u_desc') }}</p>
				</div>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px 12px; border-radius: 10px; display: flex; gap: 10px; align-items: flex-start;">
				<span class="dr-mp-display" style="width: 32px; height: 32px; flex-shrink: 0; border-radius: 9999px; background: #005f2e; color: #ffffff; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">C</span>
				<div>
					<h3 style="margin: 0 0 2px; font-size: 14px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_c_title') }}</h3>
					<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ __('solutions_service.about.mp_c_desc') }}</p>
				</div>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px 12px; border-radius: 10px; display: flex; gap: 10px; align-items: flex-start;">
				<span class="dr-mp-display" style="width: 32px; height: 32px; flex-shrink: 0; border-radius: 9999px; background: #005f2e; color: #ffffff; font-size: 14px; font-weight: 700; display: inline-flex; align-items: center; justify-content: center;">K</span>
				<div>
					<h3 style="margin: 0 0 2px; font-size: 14px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_k_title') }}</h3>
					<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ __('solutions_service.about.mp_k_desc') }}</p>
				</div>
			</div>
		</div>
	</section>

	{{-- Our Vision Section --}}
	<section aria-label="{{ __('solutions_service.about.vision_title') }}" class="dr-mp-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
		<img src="/frontend/img/s1.png" alt="Our Vision Duck Riders" style="width: 100%; height: 150px; object-fit: cover; display: block;">
		<div style="padding: 12px; display: flex; flex-direction: column; gap: 6px;">
			<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.about.mp_vision_kicker') }}</span>
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_vision_title') }}</h2>
			<p style="margin: 0; font-size: 12.5px; color: #3f493f; line-height: 1.6;">
				{{ __('solutions_service.about.mp_vision_desc') }}
			</p>
		</div>
	</section>

	{{-- Team Capability & Continuous Upskilling --}}
	<section aria-label="{{ __('solutions_service.about.mp_cap_title') }}" style="display: flex; flex-direction: column; gap: 10px;">
		<div class="dr-mp-section-head">
			<h2 class="dr-mp-section-title">{{ __('solutions_service.about.mp_cap_title') }}</h2>
			<span class="dr-mp-tabular" style="font-size: 11.5px; color: #005f2e; font-weight: 600;">{{ __('solutions_service.about.mp_cap_count') }}</span>
		</div>

		{{-- Card 1: FANUC --}}
		<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
			<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">01 • ROBOTICS UPSKILLING</span>
			<h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.cap1_title') }}</h3>
			<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.55;">
				{{ __('solutions_service.about.cap1_desc') }}
			</p>
			<div class="dr-mp-grid-2">
				<img src="/frontend/img/about/fanuc-training-group.jpg" alt="FANUC Robot Training Group" loading="lazy" style="width: 100%; height: 105px; object-fit: cover; border-radius: 8px;">
				<img src="/frontend/img/about/fanuc-lr-mate-200id.jpg" alt="FANUC LR Mate 200iD" loading="lazy" style="width: 100%; height: 105px; object-fit: cover; border-radius: 8px;">
			</div>
		</article>

		{{-- Card 2: Mitsubishi Advanced Robot Training --}}
		<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
			<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">02 • OCT 2025 CERTIFICATION</span>
			<h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.cap2_title') }}</h3>
			<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.55;">
				{!! __('solutions_service.about.cap2_desc') !!}
			</p>
			<div class="dr-mp-grid-2">
				<img src="/frontend/img/about/mitsubishi-training-group.jpg" alt="Mitsubishi Robot Training Group" loading="lazy" style="width: 100%; height: 105px; object-fit: cover; border-radius: 8px;">
				<img src="/frontend/img/about/mitsubishi-melfa-force-1.jpg" alt="Mitsubishi MELFA Force Control" loading="lazy" style="width: 100%; height: 105px; object-fit: cover; border-radius: 8px;">
			</div>
		</article>

		{{-- Card 3: Intelligent Asia 2025 Taipei --}}
		<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
			<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">03 • GLOBAL PARTNER VISIT</span>
			<h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.cap3_title') }}</h3>
			<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.55;">
				{{ __('solutions_service.about.cap3_desc') }}
			</p>
			<div class="dr-mp-grid-2">
				<img src="/frontend/img/about/intelligent-asia-2025-group.jpg" alt="Intelligent Asia 2025 Team" loading="lazy" style="width: 100%; height: 95px; object-fit: cover; border-radius: 8px;">
				<img src="/frontend/img/about/intelligent-asia-2025-hunson.jpg" alt="Intelligent Asia Partner Hunson" loading="lazy" style="width: 100%; height: 95px; object-fit: cover; border-radius: 8px;">
			</div>
			<img src="/frontend/img/about/intelligent-asia-2025-weifong.jpg" alt="Intelligent Asia Partner Weifong" loading="lazy" style="width: 100%; height: 120px; object-fit: cover; border-radius: 8px;">
		</article>
	</section>

	{{-- Safety & Workplace Standards --}}
	<section aria-label="{{ __('solutions_service.about.safety_title') }}" class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
		<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">SAFETY &amp; WORKPLACE STANDARDS</span>
		<h2 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_safety_title') }}</h2>
		<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.55;">
			{{ __('solutions_service.about.mp_safety_desc') }}
		</p>
		<div class="dr-mp-grid-2">
			<img src="/frontend/img/about/safety-cert-1.jpg" alt="Safety Training Certificate 1" loading="lazy" style="width: 100%; height: 115px; object-fit: cover; border-radius: 8px; border: 1px solid #eceeed;">
			<img src="/frontend/img/about/safety-cert-2.jpg" alt="Safety Training Certificate 2" loading="lazy" style="width: 100%; height: 115px; object-fit: cover; border-radius: 8px; border: 1px solid #eceeed;">
		</div>
	</section>

	{{-- Our Clients: 24 Logos --}}
	<section aria-label="{{ __('solutions_service.about.clients_title') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<h2 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.about.mp_clients_title') }}</h2>
			<span class="dr-mp-tabular" style="font-size: 11.5px; color: #005f2e; font-weight: 600;">{{ __('solutions_service.about.mp_clients_count') }}</span>
		</div>
		<div class="dr-mp-logo-grid">
			@foreach($mpAboutLogos as $logo)
				<div class="dr-mp-logo-cell">
					<img src="/frontend/img/logo/{{ $logo['img'] }}" alt="{{ $logo['name'] }}" loading="lazy">
				</div>
			@endforeach
		</div>
	</section>

	{{-- Link to Engineering Blog & Services --}}
	<section class="dr-mp-promo-row">
		<div style="display: flex; flex-direction: column; gap: 2px;">
			<span style="font-size: 14px; font-weight: 700; color: #ffffff;">{{ __('solutions_service.about.mp_blog_promo_title') }}</span>
			<span style="font-size: 11.5px; color: #a5ffb8;">{{ __('solutions_service.about.mp_blog_promo_sub') }}</span>
		</div>
		<a href="/blogs" class="dr-mp-btn-outline-light" style="flex-shrink: 0; padding: 8px 12px; font-size: 12px;">
			<span>{{ __('solutions_service.about.mp_blog_promo_btn') }}</span>
			<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">arrow_forward</span>
		</a>
	</section>
@endsection