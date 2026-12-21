{{-- หน้าบริการของเรา (Services) — แสดง 4 บริการหลัก 8 ความสามารถทางวิศวกรรม ความไว้วางใจจากลูกค้า ผลงานเด่น และแถบ CTA (รองรับ Desktop และ Mobile Portrait) --}}
@extends('frontend.layouts.default')
@section('content')
<style>
  .ms-auto {
    margin-left: auto !important;
  }

  .py-7 {
    padding-top: 6rem !important;
    padding-bottom: 6rem !important;
  }

  .bg-gradient-dark {
    background-image: linear-gradient(195deg, #42424a 0%, #191919 100%);
  }

  .position-relative {
    position: relative !important;
  }

  .dr-srv-btn-primary {
    background-color: #0d9444;
    border-color: #0d9444;
    color: #ffffff !important;
    font-weight: 600;
    padding: 0.65rem 1.5rem;
    border-radius: 999px;
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background-color 0.2s ease, transform 0.2s ease, box-shadow 0.2s ease;
  }

  .dr-srv-btn-primary:hover {
    background-color: #0a7a38;
    border-color: #0a7a38;
    transform: translateY(-1px);
    box-shadow: 0 8px 20px rgba(13, 148, 68, 0.24);
  }

  .dr-srv-btn-outline {
    background-color: #ffffff;
    border: 1.5px solid #0d9444;
    color: #0d9444 !important;
    font-weight: 600;
    padding: 0.65rem 1.5rem;
    border-radius: 999px;
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
  }

  .dr-srv-btn-outline:hover {
    background-color: rgba(13, 148, 68, 0.08);
    transform: translateY(-1px);
  }

  .dr-srv-hero-outline {
    background-color: rgba(255, 255, 255, 0.12);
    border: 1.5px solid rgba(255, 255, 255, 0.75);
    color: #ffffff !important;
    font-weight: 600;
    padding: 0.65rem 1.5rem;
    border-radius: 999px;
    min-height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: background-color 0.2s ease, transform 0.2s ease;
  }

  .dr-srv-hero-outline:hover {
    background-color: rgba(255, 255, 255, 0.22);
    transform: translateY(-1px);
  }

  #srv-capabilities .dr-section-title {
    font-weight: 700;
    color: #1a202c;
  }

  #srv-capabilities .dr-section-kicker {
    display: inline-block;
    font-size: 0.8rem;
    font-weight: 600;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: #0d9444;
    background: rgba(13, 148, 68, 0.1);
    padding: 4px 12px;
    border-radius: 999px;
    margin-bottom: 10px;
  }

  #srv-capabilities .dr-capability-card {
    background: #ffffff;
    border: 1px solid #e6ece8;
    border-radius: 12px;
    padding: 24px 20px;
    height: 100%;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }

  #srv-capabilities .dr-capability-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 28px rgba(13, 148, 68, 0.1);
    border-color: #0d9444;
  }

  #srv-capabilities .dr-capability-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: rgba(13, 148, 68, 0.12);
    color: #0d9444;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 1.35rem;
    margin-bottom: 14px;
  }

  #srv-capabilities .dr-tag-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-wrap: wrap;
  }

  #srv-capabilities .dr-tag-item {
    display: inline-flex;
  }

  #srv-capabilities .dr-tag-pill {
    display: inline-block;
    font-size: 0.75rem;
    background: #f4f7f5;
    color: #2d3748;
    border: 1px solid #dce5df;
    border-radius: 6px;
    padding: 2px 8px;
    margin: 2px 4px 2px 0;
  }

  #srv-customer .srv-logo-cell {
    height: 95px;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 12px 16px;
    margin-bottom: 1rem;
  }

  #srv-customer .srv-logo-cell img {
    width: 100%;
    height: 100%;
    max-width: 165px;
    max-height: 68px;
    object-fit: contain;
    padding: 0 !important;
  }

  #srv-product .dr-work-card {
    background: #ffffff;
    border: 1px solid #e6ece8;
    border-radius: 12px;
    padding: 16px;
    height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
  }

  #srv-product .dr-work-card:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
    border-color: #0d9444;
  }

  #srv-product .dr-work-media {
    height: 210px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #f8faf9;
    border-radius: 8px;
    padding: 12px;
    margin-bottom: 12px;
    overflow: hidden;
  }

  #srv-product .dr-work-media img {
    max-height: 100%;
    max-width: 100%;
    width: auto;
    height: auto;
    object-fit: contain;
  }

  .dr-srv-cta-band {
    background: linear-gradient(135deg, #f0fdf4 0%, #f8fafc 100%);
    border: 1px solid #ccebd7;
    border-radius: 16px;
    padding: 2rem 1.75rem;
  }
</style>

{{-- 1. Hero Banner + Primary CTA --}}
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs mb-2">
          <span class="mr-1"><a href="/">{{ __('frontend.nav.home') }}</a></span>
          <span class="mx-1 text-white-50">/</span>
          <span>{{ __('solutions_service.service.breadcrumb') }}</span>
        </p>
        <h1 class="mb-3 bread">{{ __('solutions_service.service.hero_title') }}</h1>
        <p class="text-white mb-4 mx-auto" style="max-width: 640px; opacity: 0.92;">
          {{ __('solutions_service.service.hero_sub') }}
        </p>
        <div class="d-flex flex-wrap justify-content-center" style="gap: 12px;">
          <a href="/request-quote" class="btn dr-srv-btn-primary">
            <i class="fa fa-file-text-o" aria-hidden="true"></i> {{ __('solutions_service.service.hero_cta_quote') }}
          </a>
          <a href="#our-core-services" class="btn dr-srv-hero-outline" data-scroll-target="our-core-services">
            {{ __('solutions_service.service.hero_cta_core') }}
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- 2. 4 Core Service Pillars --}}
<section id="our-core-services" class="py-5" aria-label="{{ __('solutions_service.service.core_title') }}">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-lg-8 text-center">
        <span class="d-inline-block small font-weight-bold text-uppercase mb-2" style="color: #0d9444; letter-spacing: 0.08em;">{{ __('solutions_service.service.core_kicker') }}</span>
        <h2 class="font-weight-bold mb-2" style="color: #1a202c;">{{ __('solutions_service.service.core_title') }}</h2>
        <p class="text-muted mb-0">
          {{ __('solutions_service.service.core_sub') }}
        </p>
      </div>
    </div>

    <div id="srv-automation" class="row align-items-center py-4 mb-4 border-bottom">
      <div class="col-lg-5 mb-3 mb-lg-0 text-center">
        <img class="img-fluid rounded shadow-sm" src="/frontend/img/s1.png" alt="Automation Machine Design and Manufacturing" style="max-height: 280px; object-fit: contain;">
      </div>
      <div class="col-lg-7">
        <h3 class="f2_color h3 font-weight-bold mb-2">{{ __('solutions_service.service.s1_title') }}</h3>
        <p class="font_7 mb-0" style="max-width: 68ch;">{{ __('solutions_service.service.s1_body') }}</p>
      </div>
    </div>

    <div id="srv-control" class="row align-items-center py-4 mb-4 border-bottom bg_section2 rounded px-lg-3">
      <div class="col-lg-5 order-lg-2 mb-3 mb-lg-0 text-center">
        <img class="img-fluid rounded shadow-sm" src="/frontend/img/s2.png" alt="Electrical Control and PLC Programming" style="max-height: 280px; object-fit: contain;">
      </div>
      <div class="col-lg-7 order-lg-1">
        <h3 class="f1_color h3 font-weight-bold mb-2">{{ __('solutions_service.service.s2_title') }}</h3>
        <p class="font_7 mb-0" style="max-width: 68ch;">{{ __('solutions_service.service.s2_body') }}</p>
      </div>
    </div>

    <div id="srv-wiring" class="row align-items-center py-4 mb-4 border-bottom">
      <div class="col-lg-5 mb-3 mb-lg-0 text-center">
        <img class="img-fluid rounded shadow-sm" src="/frontend/img/s3.png" alt="Electrical Wiring and Control Cabinet Installation" style="max-height: 280px; object-fit: contain;">
      </div>
      <div class="col-lg-7">
        <h3 class="f2_color h3 font-weight-bold mb-2">{{ __('solutions_service.service.s3_title') }}</h3>
        <p class="font_7 mb-0" style="max-width: 68ch;">{{ __('solutions_service.service.s3_body') }}</p>
      </div>
    </div>

    <div id="srv-assembly" class="row align-items-center py-4 mb-4 border-bottom bg_section2 rounded px-lg-3">
      <div class="col-lg-5 order-lg-2 mb-3 mb-lg-0 text-center">
        <img class="img-fluid rounded shadow-sm" src="/frontend/img/s4.png" alt="High Precision Machine Assembly" style="max-height: 280px; object-fit: contain;">
      </div>
      <div class="col-lg-7 order-lg-1">
        <h3 class="f1_color h3 font-weight-bold mb-2">{{ __('solutions_service.service.s4_title') }}</h3>
        <p class="font_7 mb-0" style="max-width: 68ch;">{{ __('solutions_service.service.s4_body') }}</p>
      </div>
    </div>

    <div class="text-center pt-2">
      <a href="/request-quote" class="btn dr-srv-btn-primary">
        <i class="fa fa-paper-plane-o" aria-hidden="true"></i> {{ __('solutions_service.service.core_cta_consult') }}
      </a>
    </div>
  </div>
</section>

{{-- 3. 8 Core Engineering Capabilities --}}
@if(!empty($capabilityPillars))
<section id="srv-capabilities" class="py-5" style="background: #f8faf9;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-lg-8 text-center">
        <span class="dr-section-kicker">{{ __('solutions_service.service.cap_kicker') }}</span>
        <h2 class="dr-section-title mb-2">{{ __('solutions_service.service.cap_title') }}</h2>
        <p class="text-muted mb-0">
          {{ __('solutions_service.service.cap_sub') }}
        </p>
      </div>
    </div>
    <div class="row">
      @foreach($capabilityPillars as $pillar)
      <div class="col-12 col-sm-6 col-lg-3 mb-4">
        <div class="dr-capability-card">
          <div class="dr-capability-icon">
            <i class="fa {{ $pillar['icon'] }}" aria-hidden="true"></i>
          </div>
          <h3 class="h5 font-weight-bold mb-1" style="color: #1a202c;">{{ $pillar['title'] }}</h3>
          <p class="small font-weight-bold mb-2" style="color: #0d9444;">{{ $pillar['subtitle'] }}</p>
          <p class="text-muted small mb-3">{{ $pillar['description'] }}</p>
          <ul class="dr-tag-list" aria-label="{{ $pillar['title'] }} keywords">
            @foreach($pillar['tags'] as $tag)
              <li class="dr-tag-item"><span class="dr-tag-pill">{{ $tag }}</span></li>
            @endforeach
          </ul>
        </div>
      </div>
      @endforeach
    </div>
  </div>
</section>
@endif

{{-- 4. Our Customer & Verified Trust Metrics --}}
<section id="srv-customer" class="py-5">
  <div class="container">
    <div class="row">
      <div class="col-12 text-center py-3">
        <h2 class="f1_color font-weight-bold">{{ __('solutions_service.service.customer_title') }}</h2>
        <p class="text-muted mb-2">{{ __('solutions_service.service.customer_sub') }}</p>
        <div class="dot-1"><i></i></div>
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v1.png" alt="DAIKIN">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v2.png" alt="Honda Lock">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v3.png" alt="YUASA">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v4.png" alt="DENSO">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v5.png" alt="MITSUBISHI ELECTRIC">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v6.png" alt="USE FLO-LINE">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v7.png" alt="YANMAR">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v8.png" alt="YAZAKI">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v9.png" alt="THACOM">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v10.png" alt="YASKAWA">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v11.png" alt="Maco">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v12.png" alt="TMP">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v13.png" alt="KMUTNB">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v14.png" alt="SANKO SHOJI CO., LTD.">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v15.png" alt="KMUTT">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v16.png" alt="SCI - SIAM COMPRESSOR INDUSTRY CO., LTD.">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v17.png" alt="YAMATO BRAZING CO., LTD.">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v18.png" alt="FUJI">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v19.png" alt="DOCKWEILER">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v20.png" alt="TDS Technology (Thailand) Co., Ltd">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v21.png" alt="Maruka">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v22.png" alt="S.Y.GROUP">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v23.png" alt="JTECH MACHINERY">
      </div>
      <div class="col-4 col-md-3 srv-logo-cell">
        <img src="/frontend/img/logo/v24.png" alt="Industrial Partner Logo">
      </div>

      <div class="col-12 pt-4 pb-2">
        <div class="row justify-content-center text-center bg-light rounded py-4 px-2 mx-0">
          <div class="col-md-4 mb-4 mb-md-0">
            <div class="h2 font-weight-bold text-gradient text-info mb-1">{{ __('solutions_service.service.m1_val') }}</div>
            <h3 class="h5 font-weight-bold mb-2">{{ __('solutions_service.service.m1_title') }}</h3>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 30ch;">{{ __('solutions_service.service.m1_sub') }}</p>
          </div>
          <div class="col-md-4 mb-4 mb-md-0">
            <div class="h2 font-weight-bold text-gradient text-info mb-1">{{ __('solutions_service.service.m2_val') }}</div>
            <h3 class="h5 font-weight-bold mb-2">{{ __('solutions_service.service.m2_title') }}</h3>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 30ch;">{{ __('solutions_service.service.m2_sub') }}</p>
          </div>
          <div class="col-md-4">
            <div class="h2 font-weight-bold text-gradient text-info mb-1">{{ __('solutions_service.service.m3_val') }}</div>
            <h3 class="h5 font-weight-bold mb-2">{{ __('solutions_service.service.m3_title') }}</h3>
            <p class="text-muted small mb-0 mx-auto" style="max-width: 32ch;">{{ __('solutions_service.service.m3_sub') }}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- 5. Featured Works: Pipe End Forming Machine --}}
<section id="srv-product" class="py-5" style="background: #f8faf9;">
  <div class="container">
    <div class="row justify-content-center mb-4">
      <div class="col-12 text-center">
        <span class="d-inline-block small font-weight-bold text-uppercase mb-2" style="color: #0d9444; letter-spacing: 0.08em;">{{ __('solutions_service.service.works_kicker') }}</span>
        <h2 class="f1_color font-weight-bold mb-1">{{ __('solutions_service.service.works_title') }}</h2>
        <p class="text-muted mb-2">{{ __('solutions_service.service.works_sub') }}</p>
        <div class="dot-1"><i></i></div>
      </div>
    </div>

    <div class="row">
      <div class="col-6 col-md-4 mb-4">
        <div class="dr-work-card text-center">
          <div class="dr-work-media">
            <img src="/frontend/img/product/pd1.png" alt="Pipe End Forming Machine Type 01">
          </div>
          <p class="small font-weight-bold text-dark mb-0">Pipe End Forming — Type 01</p>
        </div>
      </div>

      <div class="col-6 col-md-4 mb-4">
        <div class="dr-work-card text-center">
          <div class="dr-work-media">
            <img src="/frontend/img/product/pd2.png" alt="Pipe End Forming Machine Type 02">
          </div>
          <p class="small font-weight-bold text-dark mb-0">Pipe End Forming — Type 02</p>
        </div>
      </div>

      <div class="col-6 col-md-4 mb-4">
        <div class="dr-work-card text-center">
          <div class="dr-work-media">
            <img src="/frontend/img/product/pd3.png" alt="Pipe End Forming Machine Type 03">
          </div>
          <p class="small font-weight-bold text-dark mb-0">Pipe End Forming — Type 03</p>
        </div>
      </div>

      <div class="col-6 col-md-4 mb-4">
        <div class="dr-work-card text-center">
          <div class="dr-work-media">
            <img src="/frontend/img/product/pd4.png" alt="Pipe End Forming Machine Type 04">
          </div>
          <p class="small font-weight-bold text-dark mb-0">Pipe End Forming — Type 04</p>
        </div>
      </div>

      <div class="col-6 col-md-4 mb-4">
        <div class="dr-work-card text-center">
          <div class="dr-work-media">
            <img src="/frontend/img/product/pd5.png" alt="Pipe End Forming Machine Type 05">
          </div>
          <p class="small font-weight-bold text-dark mb-0">Pipe End Forming — Type 05</p>
        </div>
      </div>

      <div class="col-6 col-md-4 mb-4">
        <div class="dr-work-card text-center">
          <div class="dr-work-media">
            <img src="/frontend/img/product/pd6.png" alt="Pipe End Forming Machine Type 06">
          </div>
          <p class="small font-weight-bold text-dark mb-0">Pipe End Forming — Type 06</p>
        </div>
      </div>
    </div>

    <div class="d-flex flex-wrap justify-content-center pt-2" style="gap: 12px;">
      <a href="/request-quote" class="btn dr-srv-btn-primary">
        <i class="fa fa-file-text-o" aria-hidden="true"></i> {{ __('solutions_service.service.works_cta_quote') }}
      </a>
      <a href="/solutions" class="btn dr-srv-btn-outline">
        <i class="fa fa-cogs" aria-hidden="true"></i> {{ __('solutions_service.service.works_cta_solutions') }}
      </a>
    </div>
  </div>
</section>

{{-- 6. Conversion CTA Band --}}
<section class="py-4">
  <div class="container">
    <div class="dr-srv-cta-band d-flex flex-column flex-lg-row align-items-lg-center justify-content-between mb-3" style="gap: 16px;">
      <div>
        <h2 class="h4 font-weight-bold mb-1" style="color: #1a202c;">{{ __('solutions_service.service.cta_title') }}</h2>
        <p class="text-muted mb-0">{{ __('solutions_service.service.cta_sub') }}</p>
      </div>
      <div class="d-flex flex-wrap flex-shrink-0" style="gap: 10px;">
        <a href="/request-quote" class="btn dr-srv-btn-primary">
          <i class="fa fa-file-text-o" aria-hidden="true"></i> {{ __('solutions_service.service.cta_quote') }}
        </a>
        <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="btn dr-srv-btn-outline">
          <i class="fa fa-comment" aria-hidden="true"></i> {{ __('solutions_service.service.cta_line') }}
        </a>
      </div>
    </div>
  </div>
  @section('fb_ad_inline', true)
  @include('frontend.partials.facebook_ribbon_ad')
</section>

@include('frontend.partials.section_timeline', [
  'sections' => [
    ['id' => 'srv-automation', 'label' => 'Automation'],
    ['id' => 'srv-control', 'label' => 'Control & PLC'],
    ['id' => 'srv-wiring', 'label' => 'Wiring'],
    ['id' => 'srv-assembly', 'label' => 'Assembly'],
    ['id' => 'srv-capabilities', 'label' => 'Capabilities'],
    ['id' => 'srv-customer', 'label' => 'Our Customer'],
    ['id' => 'srv-product', 'label' => 'Featured Works'],
  ]
])
<script>
  (function () {
    document.querySelectorAll('[data-scroll-target]').forEach(function (trigger) {
      trigger.addEventListener('click', function (e) {
        var targetId = trigger.getAttribute('data-scroll-target');
        var targetEl = document.getElementById(targetId);
        if (!targetEl) return;
        e.preventDefault();
        var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var top = targetEl.getBoundingClientRect().top + (window.pageYOffset || document.documentElement.scrollTop) - 85;
        window.scrollTo({
          top: Math.max(0, top),
          behavior: reduceMotion ? 'auto' : 'smooth'
        });
      });
    });
  })();
</script>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (หน้าบริการ) --}}
@section('mobile_portrait_content')
	@php
		$mpCoreServices = [
			[
				'img' => '/frontend/img/s1.png',
				'code' => '01 • AUTOMATION',
				'title' => __('solutions_service.service.s1_title'),
				'body' => __('solutions_service.service.s1_body'),
			],
			[
				'img' => '/frontend/img/s2.png',
				'code' => '02 • CONTROL & PLC',
				'title' => __('solutions_service.service.s2_title'),
				'body' => __('solutions_service.service.s2_body'),
			],
			[
				'img' => '/frontend/img/s3.png',
				'code' => '03 • WIRING',
				'title' => __('solutions_service.service.s3_title'),
				'body' => __('solutions_service.service.s3_body'),
			],
			[
				'img' => '/frontend/img/s4.png',
				'code' => '04 • ASSEMBLY',
				'title' => __('solutions_service.service.s4_title'),
				'body' => __('solutions_service.service.s4_body'),
			],
		];
		$mpCustomerLogos = [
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

	{{-- Dark Navy Hero Banner Card --}}
	<section class="dr-mp-navy-card" style="padding: 0; overflow: hidden;">
		<img src="/frontend/img/s1.png" onerror="this.onerror=null; this.src='/frontend/img/banner_main2.png';" alt="{{ __('solutions_service.service.mp_hero_title') }}" style="width: 100%; height: 184px; object-fit: cover; opacity: 0.32; display: block;">
		<div style="position: absolute; inset: 0; background: linear-gradient(15deg, rgba(9, 17, 28, 0.94) 0%, rgba(9, 17, 28, 0.68) 60%, rgba(0, 95, 46, 0.45) 100%); padding: 16px; display: flex; flex-direction: column; justify-content: flex-end; gap: 6px;">
			<span class="dr-mp-badge-emerald" style="align-self: flex-start;">{{ __('solutions_service.service.mp_hero_badge') }}</span>
			<h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff; line-height: 1.25;">{{ __('solutions_service.service.mp_hero_title') }}</h1>
			<p style="margin: 0; font-size: 12px; color: #eff1f0; line-height: 1.45;">{{ __('solutions_service.service.mp_hero_desc') }}</p>
		</div>
	</section>

	{{-- 4 Core Services Detailed Cards --}}
	<section aria-label="{{ __('solutions_service.service.mp_core_title') }}" style="display: flex; flex-direction: column; gap: 10px;">
		<div class="dr-mp-section-head">
			<h2 class="dr-mp-section-title">{{ __('solutions_service.service.mp_core_title') }}</h2>
			<span class="dr-mp-tabular" style="font-size: 11.5px; color: #005f2e; font-weight: 600;">4 Pillars</span>
		</div>

		<div style="display: flex; flex-direction: column; gap: 10px;">
			@foreach($mpCoreServices as $svc)
				<article class="dr-mp-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
					<div style="background: #f2f4f3; border-bottom: 1px solid #eceeed;">
						<img src="{{ $svc['img'] }}" alt="{{ $svc['title'] }}" loading="lazy" style="width: 100%; height: 170px; object-fit: cover; display: block;">
					</div>
					<div style="padding: 12px; display: flex; flex-direction: column; gap: 5px;">
						<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">{{ $svc['code'] }}</span>
						<h3 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #191c1c;">{{ $svc['title'] }}</h3>
						<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ $svc['body'] }}</p>
					</div>
				</article>
			@endforeach
		</div>
	</section>

	{{-- 8 Core Engineering Capabilities --}}
	@if(!empty($capabilityPillars))
		<section aria-label="{{ __('solutions_service.service.mp_cap_title') }}" style="display: flex; flex-direction: column; gap: 8px;">
			<div class="dr-mp-section-head">
				<h2 class="dr-mp-section-title">{{ __('solutions_service.service.mp_cap_title') }}</h2>
				<span class="dr-mp-tabular" style="font-size: 11.5px; color: #3f493f;">{{ count($capabilityPillars) }} Capabilities</span>
			</div>

			<div style="display: flex; flex-direction: column; gap: 8px;">
				@foreach($capabilityPillars as $capIdx => $pillar)
					<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 6px;">
						<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
							<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">PILLAR {{ str_pad($capIdx + 1, 2, '0', STR_PAD_LEFT) }}</span>
						</div>
						<h3 style="margin: 0; font-size: 15px; font-weight: 700; color: #191c1c; line-height: 1.3;">{{ $pillar['title'] }}</h3>
						@if(!empty($pillar['subtitle']))
							<div style="font-size: 12px; font-weight: 600; color: #005f2e;">{{ $pillar['subtitle'] }}</div>
						@endif
						@if(!empty($pillar['description']))
							<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.55;">{{ $pillar['description'] }}</p>
						@endif
						@if(!empty($pillar['tags']))
							<div style="display: flex; flex-wrap: wrap; gap: 5px; padding-top: 4px;">
								@foreach($pillar['tags'] as $tag)
									<span style="padding: 3px 8px; border-radius: 9999px; background: #f2f4f3; border: 1px solid #becabc; font-size: 10.5px; font-weight: 600; color: #191c1c;">{{ $tag }}</span>
								@endforeach
							</div>
						@endif
					</article>
				@endforeach
			</div>
		</section>
	@endif

	{{-- OUR CUSTOMER: Trust Metrics + 24 Client Logos --}}
	<section aria-label="{{ __('solutions_service.service.mp_customer_title') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 12px;">
		<div style="display: flex; flex-direction: column; align-items: center; text-align: center; gap: 4px;">
			<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.service.customer_title') }}</span>
			<h2 style="margin: 0; font-size: 17px; font-weight: 700; color: #191c1c;">{{ __('solutions_service.service.mp_customer_title') }}</h2>
			<div class="dr-mp-divider-3" aria-hidden="true">
				<span style="background-color: #005f2e;"></span>
				<span style="background-color: #becabc;"></span>
				<span style="background-color: #a43d00;"></span>
			</div>
		</div>

		<div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 6px; text-align: center;">
			<div class="dr-mp-card-low" style="padding: 8px 4px; border-radius: 10px;">
				<div class="dr-mp-tabular" style="font-size: 15px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.service.m1_val') }}</div>
				<div style="font-size: 10.5px; color: #3f493f;">{{ __('solutions_service.service.m1_title') }}</div>
			</div>
			<div class="dr-mp-card-low" style="padding: 8px 4px; border-radius: 10px;">
				<div class="dr-mp-tabular" style="font-size: 15px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.service.m2_val') }}</div>
				<div style="font-size: 10.5px; color: #3f493f;">{{ __('solutions_service.service.m2_title') }}</div>
			</div>
			<div class="dr-mp-card-low" style="padding: 8px 4px; border-radius: 10px;">
				<div class="dr-mp-tabular" style="font-size: 14px; font-weight: 700; color: #005f2e;">{{ __('solutions_service.service.m3_val') }}</div>
				<div style="font-size: 10.5px; color: #3f493f;">{{ __('solutions_service.service.m3_title') }}</div>
			</div>
		</div>

		<div class="dr-mp-logo-grid">
			@foreach($mpCustomerLogos as $logo)
				<div class="dr-mp-logo-cell">
					<img src="/frontend/img/logo/{{ $logo['img'] }}" alt="{{ $logo['name'] }}" loading="lazy">
				</div>
			@endforeach
		</div>
	</section>

	{{-- Featured Works --}}
	<section aria-label="{{ __('solutions_service.service.mp_works_title') }}" style="display: flex; flex-direction: column; gap: 8px;">
		<div class="dr-mp-section-head">
			<h2 class="dr-mp-section-title">{{ __('solutions_service.service.mp_works_title') }}</h2>
			<span class="dr-mp-tabular" style="font-size: 11.5px; color: #3f493f;">6 Models</span>
		</div>
		<div class="dr-mp-grid-2">
			@for($pd = 1; $pd <= 6; $pd++)
				<a href="/solutions" class="dr-mp-card" style="padding: 8px; text-decoration: none; display: flex; flex-direction: column; gap: 6px;">
					<div style="background: #f2f4f3; border-radius: 8px; aspect-ratio: 4 / 3; overflow: hidden; display: flex; align-items: center; justify-content: center;">
						<img src="/frontend/img/product/pd{{ $pd }}.png" alt="Pipe End Forming — Type 0{{ $pd }}" loading="lazy" style="width: 100%; height: 100%; object-fit: contain; padding: 6px;">
					</div>
					<span style="font-size: 12px; font-weight: 700; color: #191c1c; text-align: center;">Pipe End Forming — Type 0{{ $pd }}</span>
				</a>
			@endfor
		</div>
	</section>

	{{-- Dark Emerald Engineer Consultation Banner + Social CTA --}}
	<section class="dr-mp-emerald-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div>
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #ffffff;">{{ __('solutions_service.service.mp_cta_title') }}</h2>
			<p style="margin: 2px 0 0; font-size: 12px; color: #a5ffb8;">{{ __('solutions_service.service.mp_cta_desc') }}</p>
		</div>
		<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
			<a href="/request-quote" class="dr-mp-btn-orange" style="padding: 9px 10px;">{{ __('solutions_service.service.mp_cta_quote') }}</a>
			<a href="/solutions" class="dr-mp-btn-outline-light" style="padding: 9px 10px;">{{ __('solutions_service.service.mp_cta_solutions') }}</a>
		</div>
		<a href="https://web.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-light" style="width: 100%; padding: 8px 12px; justify-content: center;">
			<span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">thumb_up</span>
			<span>{{ __('solutions_service.service.mp_cta_fb') }}</span>
		</a>
	</section>
@endsection
