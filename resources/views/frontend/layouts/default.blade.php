{{-- Layout หลักของฝั่งหน้าบ้าน (Master Layout) — คุมโครงสร้าง <head>, tracking_head, แถบนำทาง Desktop/Mobile Portrait, แบนเนอร์หน้าแรก, Modal สมาชิก (Login/Register/ลืมรหัสผ่าน), สคริปต์ และ footer --}}
<!DOCTYPE html>
<html lang="{{ dr_locale() }}">

<head>
  {{-- โหลดสคริปต์ Tracking (GTM / GA4 / Google Ads / Meta Pixel) --}}
  @include('frontend.partials.tracking_head')
  <title>@yield('title', __('frontend.seo.title'))</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
  <link rel="shortcut icon" href="/favicon.ico?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
  <meta name="description" content="@yield('meta_description', __('frontend.seo.description'))" />
  <meta name="keywords" content="@yield('meta_keywords', __('frontend.seo.keywords'))" />
  <meta name="robots" content="@yield('meta_robots', 'index, follow')" />
  <link rel="alternate" hreflang="th" href="{{ dr_hreflang_url('th') }}" />
  <link rel="alternate" hreflang="en" href="{{ dr_hreflang_url('en') }}" />
  <link rel="alternate" hreflang="x-default" href="{{ dr_hreflang_url('th') }}" />
  @if(!empty($google_meta))
  <meta name="google-site-verification" content="{{ $google_meta }}" />
  @endif

  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  @yield('canonical')
  @yield('schema')

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  @if(($pageName ?? '') === 'home')
  <link rel="preload" as="image" href="/frontend/img/banner_fujimac.webp?v=2" media="(max-width: 767.98px) and (orientation: portrait)" fetchpriority="high">
  <link rel="preload" as="image" href="/frontend/img/banner_main2.webp" media="(min-width: 768px), (orientation: landscape)" fetchpriority="high">
  @endif

  <link rel="stylesheet" href="/frontend/css/open-iconic-bootstrap.min.css">
  <link rel="stylesheet" href="/frontend/css/animate.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/owl.carousel.min.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/owl.theme.default.min.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/magnific-popup.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/aos.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/ionicons.min.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/bootstrap-datepicker.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/jquery.timepicker.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/flaticon.css" media="print" onload="this.media='all'">
  <link rel="stylesheet" href="/frontend/css/icomoon.css">
  <link rel="stylesheet" href="/frontend/css/style.css">
  <link rel="stylesheet" href="/frontend/css/responsive-overrides.css?v=1">
  <link rel="stylesheet" href="/frontend/css/mobile-portrait-stitch.css?v=6">
  <link rel="stylesheet" href="/frontend/css/font-awesome-4.7.0/css/font-awesome.min.css" media="print" onload="this.media='all'">
  <link href="https://fonts.googleapis.com/css2?family=Archivo:wght@600;700&family=Noto+Sans+Thai:wght@400;500;600;700&family=Prompt:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
  <noscript>
    <link rel="stylesheet" href="/frontend/css/animate.css">
    <link rel="stylesheet" href="/frontend/css/owl.carousel.min.css">
    <link rel="stylesheet" href="/frontend/css/ionicons.min.css">
    <link rel="stylesheet" href="/frontend/css/font-awesome-4.7.0/css/font-awesome.min.css">
  </noscript>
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
    span:not(.oi):not(.fa):not(.icon):not(.material-symbols-outlined):not([class*="icon-"]):not([class*="ion-"]):not([class*="flaticon-"]) {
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

  <!-- Load jQuery in head so inline scripts in content never throw "$ is not defined" (deferred on blog pages) -->
  @if(($pageName ?? '') === 'blog')
  <script defer src="/frontend/js/jquery.min.js"></script>
  <script defer src="/frontend/js/jquery-migrate-3.0.1.min.js"></script>
  @else
  <script src="/frontend/js/jquery.min.js"></script>
  <script src="/frontend/js/jquery-migrate-3.0.1.min.js"></script>
  @endif

  <style>
    :root {
      --dr-primary: #0d9444;
      --dr-primary-dark: #097033;
      --dr-accent: #c2410c;
      --dr-accent-hover: #9a3412;
      --dr-ink: #0f172a;
      --dr-muted: #475569;
      --dr-surface: #ffffff;
      --dr-surface-alt: #f8fafc;
      --dr-border: #e2e8f0;
    }

    .btn-dr-primary {
      background-color: var(--dr-accent) !important;
      border-color: var(--dr-accent) !important;
      color: #ffffff !important;
      font-weight: 600;
      border-radius: 999px;
      transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
      box-shadow: 0 4px 14px rgba(249, 115, 22, 0.28);
    }
    .btn-dr-primary:hover,
    .btn-dr-primary:focus {
      background-color: var(--dr-accent-hover) !important;
      border-color: var(--dr-accent-hover) !important;
      color: #ffffff !important;
      transform: translateY(-1px);
      box-shadow: 0 6px 18px rgba(234, 88, 12, 0.35);
    }

    .btn-dr-brand {
      background-color: var(--dr-primary) !important;
      border-color: var(--dr-primary) !important;
      color: #ffffff !important;
      font-weight: 600;
      border-radius: 999px;
      transition: background-color 0.2s ease, transform 0.15s ease, box-shadow 0.2s ease;
    }
    .btn-dr-brand:hover,
    .btn-dr-brand:focus {
      background-color: var(--dr-primary-dark) !important;
      border-color: var(--dr-primary-dark) !important;
      color: #ffffff !important;
      transform: translateY(-1px);
    }

    .btn-dr-outline-light {
      background-color: rgba(15, 23, 42, 0.45) !important;
      border: 1.5px solid rgba(255, 255, 255, 0.85) !important;
      color: #ffffff !important;
      font-weight: 600;
      border-radius: 999px;
      backdrop-filter: blur(4px);
      transition: background-color 0.2s ease, color 0.2s ease, transform 0.15s ease;
    }
    .btn-dr-outline-light:hover,
    .btn-dr-outline-light:focus {
      background-color: #ffffff !important;
      color: var(--dr-ink) !important;
      transform: translateY(-1px);
    }

    .f1_color {
      color: var(--dr-primary) !important;
    }

    .f2_color {
      color: var(--dr-accent) !important;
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
    /* P0.1: Enforce high-contrast white typography & dark scrim on all hero-bread banners */
    .hero-wrap.hero-bread .slider-text {
      background: rgba(15, 23, 42, 0.72) !important;
      backdrop-filter: blur(6px);
      -webkit-backdrop-filter: blur(6px);
      border: 1px solid rgba(255, 255, 255, 0.14);
      box-shadow: 0 12px 32px rgba(0, 0, 0, 0.28);
    }
    .hero-wrap.hero-bread .slider-text h1,
    .hero-wrap.hero-bread .slider-text .bread,
    .hero-wrap.hero-bread .slider-text p,
    .hero-wrap.hero-bread .slider-text .breadcrumbs,
    .hero-wrap.hero-bread .slider-text .breadcrumbs span,
    .hero-wrap.hero-bread .slider-text .breadcrumbs span a {
      color: #ffffff !important;
      text-shadow: 0 2px 8px rgba(0, 0, 0, 0.45);
    }
    .hero-wrap.hero-bread .slider-text .breadcrumbs span a:hover {
      color: #fd7e14 !important;
    }

    /* P0.2: Prevent .ftco-animate elements from staying hidden (opacity: 0) on desktop */
    .ftco-animate {
      opacity: 1 !important;
      visibility: visible !important;
    }
  </style>
</head>

<body class="goto-here @hasSection('mobile_portrait_content') dr-has-mp-page @endif @hasSection('mp_hybrid') dr-mp-hybrid @endif @hasSection('mp_custom_header') dr-mp-has-ctx-header @endif">
@php $gtmNoScriptId = trim((string) config('services.tracking.gtm_id', '')); @endphp
@if($gtmNoScriptId !== '')
  <noscript><iframe src="https://www.googletagmanager.com/ns.html?id={{ urlencode($gtmNoScriptId) }}"
  height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
@endif


{{-- ส่วนหัวเว็บ: แถบ Top Bar + Navbar หลัก (Desktop) และ Header เฉพาะ Mobile Portrait --}}
@include('frontend.layouts._global.navbar_top')
  @include('frontend.layouts._global.navbar')

  @hasSection('mp_custom_header')
    @yield('mp_custom_header')
  @else
    @include('frontend.partials.mobile_portrait_header')
  @endif

  <!-- END nav -->
  @if(!empty($detailPage['activeBanner']) && ($pageName ?? '') === 'home')
  {{-- แบนเนอร์สไลด์หน้าแรก (แสดงเฉพาะหน้า home เมื่อเปิดใช้งาน activeBanner) --}}
  @include('frontend.layouts._global.banner')
  @endif

  {{-- ส่วนเนื้อหาหลักของหน้าเว็บ (รองรับทั้งโหมด mp_hybrid และแยก Desktop / Mobile Portrait) --}}
  @hasSection('mp_hybrid')
    @hasSection('mobile_portrait_content')
      <div class="dr-mp-page dr-mp-page--top">
        @yield('mobile_portrait_content')
      </div>
    @endif
    <div class="dr-desktop-content">
      @yield('content')
    </div>
    <div class="dr-mp-page dr-mp-page--bottom">
      @yield('mobile_portrait_after')
      @include('frontend.partials.mobile_portrait_footer')
    </div>
  @else
    <main id="drDesktopMain" class="dr-desktop-content">
      @yield('content')
    </main>

    @hasSection('mobile_portrait_content')
      <main id="drMpMain" class="dr-mp-page">
        @yield('mobile_portrait_content')
        @include('frontend.partials.mobile_portrait_footer')
      </main>
    @endif
  @endif

  @if(!View::hasSection('fb_ad_inline'))
    @include('frontend.partials.facebook_ribbon_ad')
  @endif
  {{-- ส่วนท้ายเว็บ: แบนเนอร์ Facebook, Footer หลัก และ Mobile Portrait Shell --}}
  @include('frontend.layouts._global.footer')
  @include('frontend.partials.mobile_portrait_shell')
  @if(($pageName ?? '') !== 'blog')
  <!-- loader -->
  <div id="ftco-loader" class="fullscreen"><svg class="circular" width="48px" height="48px">
      <circle class="path-bg" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke="#eeeeee" />
      <circle class="path" cx="24" cy="24" r="22" fill="none" stroke-width="4" stroke-miterlimit="10" stroke="#F96D00" />
    </svg></div>
  @endif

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
  <style>
    @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&display=swap');

    #loginModal .modal-dialog {
      max-width: 420px;
    }

    #loginModal .modal-content {
      background: rgba(255, 255, 255, 0.96) !important;
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border: 1px solid rgba(220, 226, 220, 0.9);
      border-radius: 20px;
      box-shadow: 0 24px 60px -12px rgba(17, 28, 21, 0.35), 0 4px 12px -2px rgba(17, 28, 21, 0.08);
      overflow: hidden;
      color: #111C15;
    }

    #loginModal .dr-fe-header {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 24px 28px 0;
    }

    #loginModal .dr-fe-brand {
      display: inline-flex;
      align-items: baseline;
      gap: 4px;
      font-size: 20px;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: #02521C;
    }

    #loginModal .dr-fe-brand span:first-child {
      color: #EC7A0E;
    }

    #loginModal .dr-fe-close {
      width: 34px;
      height: 34px;
      border: 0;
      border-radius: 9999px;
      background: #F2F4F1;
      color: #5B6B60;
      font-size: 20px;
      line-height: 1;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background-color 150ms ease, color 150ms ease, transform 150ms ease;
    }

    #loginModal .dr-fe-close:hover {
      background: #E4EAE4;
      color: #111C15;
    }

    #loginModal .modal-body {
      padding: 18px 28px 24px;
      text-align: left;
    }

    #loginModal .dr-fe-title {
      font-size: 22px;
      font-weight: 700;
      letter-spacing: -0.02em;
      color: #111C15;
      margin: 0 0 4px;
    }

    #loginModal .dr-fe-subtitle {
      font-size: 13.5px;
      color: #5B6B60;
      margin: 0 0 22px;
    }

    #loginModal .dr-fe-alert {
      display: flex;
      align-items: flex-start;
      gap: 10px;
      padding: 11px 14px;
      border-radius: 12px;
      background: #FEF3F2;
      border: 1px solid rgba(217, 45, 32, 0.22);
      color: #912018;
      font-size: 13px;
      line-height: 1.45;
      margin-bottom: 18px;
    }

    #loginModal .dr-fe-alert[hidden] {
      display: none;
    }

    #loginModal .dr-fe-field {
      margin-bottom: 16px;
    }

    #loginModal .dr-fe-label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: #111C15;
      margin-bottom: 6px;
    }

    #loginModal .dr-fe-box {
      position: relative;
      display: flex;
      align-items: center;
      height: 46px;
      background: #F8FAF7;
      border: 1.5px solid #DCE2DC;
      border-radius: 12px;
      transition: border-color 180ms ease, background-color 180ms ease, box-shadow 180ms ease;
    }

    #loginModal .dr-fe-box:focus-within {
      background: #FFFFFF;
      border-color: #02521C;
      box-shadow: 0 0 0 3.5px rgba(2, 82, 28, 0.11);
    }

    #loginModal .dr-fe-box.is-invalid {
      background: #FFFFFF;
      border-color: #D92D20;
    }

    #loginModal .dr-fe-box.is-invalid:focus-within {
      box-shadow: 0 0 0 3.5px rgba(217, 45, 32, 0.12);
    }

    #loginModal .dr-fe-box.is-valid {
      border-color: #02521C;
    }

    #loginModal .dr-fe-input {
      width: 100%;
      height: 100%;
      padding: 0 44px 0 14px;
      border: 0;
      outline: none;
      background: transparent;
      font-size: 14.5px;
      font-weight: 500;
      color: #111C15;
      border-radius: 12px;
    }

    #loginModal .dr-fe-input::placeholder {
      color: #96A399;
      font-weight: 400;
    }

    #loginModal .dr-fe-status {
      position: absolute;
      right: 11px;
      top: 50%;
      transform: translateY(-50%) scale(0.5);
      width: 24px;
      height: 24px;
      border-radius: 9999px;
      background: #02521C;
      color: #FFFFFF;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 200ms ease, transform 280ms cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    #loginModal .dr-fe-box.is-valid .dr-fe-status {
      opacity: 1;
      transform: translateY(-50%) scale(1);
    }

    #loginModal .dr-fe-check-svg path {
      stroke-dasharray: 20;
      stroke-dashoffset: 20;
      transition: stroke-dashoffset 260ms cubic-bezier(0.22, 1, 0.36, 1) 70ms;
    }

    #loginModal .dr-fe-box.is-valid .dr-fe-check-svg path {
      stroke-dashoffset: 0;
    }

    #loginModal .dr-fe-hint-collapse {
      display: grid;
      grid-template-rows: 0fr;
      opacity: 0;
      transform: translateY(-4px);
      transition: grid-template-rows 220ms cubic-bezier(0.22, 1, 0.36, 1),
                  opacity 180ms ease,
                  transform 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    #loginModal .dr-fe-hint-collapse.is-visible {
      grid-template-rows: 1fr;
      opacity: 1;
      transform: translateY(0);
    }

    #loginModal .dr-fe-hint-inner {
      overflow: hidden;
    }

    #loginModal .dr-fe-hint-text {
      display: flex;
      align-items: center;
      gap: 6px;
      padding-top: 6px;
      font-size: 12.5px;
      font-weight: 500;
      color: #D92D20;
    }

    #loginModal .dr-fe-hint-dot {
      width: 6px;
      height: 6px;
      border-radius: 9999px;
      background: #D92D20;
      flex-shrink: 0;
    }

    /* Password Monospace & Dot-to-Letter Cascade */
    #loginModal .dr-fe-pw-input {
      font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 14.5px;
      letter-spacing: 0.04em;
    }

    #loginModal .dr-fe-pw-input.is-animating-mask {
      color: transparent !important;
      caret-color: transparent !important;
    }

    #loginModal .dr-fe-pw-track {
      position: absolute;
      left: 14px;
      right: 44px;
      top: 0;
      bottom: 0;
      display: flex;
      align-items: center;
      overflow: hidden;
      white-space: pre;
      pointer-events: none;
      font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 14.5px;
      font-weight: 500;
      letter-spacing: 0.04em;
      color: #111C15;
      opacity: 0;
    }

    #loginModal .dr-fe-pw-track.is-active {
      opacity: 1;
    }

    #loginModal .dr-fe-pw-char {
      display: inline-block;
      min-width: 0.6ch;
      text-align: center;
      transform-origin: center center;
      transition: transform 110ms cubic-bezier(0.22, 1, 0.36, 1), opacity 90ms ease;
    }

    #loginModal .dr-fe-pw-char.is-flipping {
      opacity: 0.15;
      transform: translateY(-4px) scale(0.72);
    }

    #loginModal .dr-fe-pw-char.is-popping {
      animation: drFeCharPop 180ms cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    @keyframes drFeCharPop {
      0% { opacity: 0.2; transform: translateY(4px) scale(0.76); }
      100% { opacity: 1; transform: translateY(0) scale(1); }
    }

    #loginModal .dr-fe-eye-btn {
      position: absolute;
      right: 6px;
      top: 50%;
      transform: translateY(-50%);
      width: 34px;
      height: 34px;
      border: 0;
      border-radius: 9px;
      background: transparent;
      color: #5B6B60;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: background-color 150ms ease, color 150ms ease;
    }

    #loginModal .dr-fe-eye-btn:hover {
      background: rgba(17, 28, 21, 0.06);
      color: #111C15;
    }

    #loginModal .dr-fe-eye-slash {
      stroke-dasharray: 24;
      stroke-dashoffset: 0;
      transition: stroke-dashoffset 220ms cubic-bezier(0.22, 1, 0.36, 1);
    }

    #loginModal .dr-fe-eye-btn.is-revealed .dr-fe-eye-slash {
      stroke-dashoffset: 24;
    }

    #loginModal .dr-fe-forgot-row {
      display: flex;
      justify-content: flex-end;
      margin: -4px 0 20px;
    }

    #loginModal .dr-fe-forgot-link {
      font-size: 13px;
      font-weight: 500;
      color: #5B6B60;
      text-decoration: none;
      transition: color 150ms ease;
    }

    #loginModal .dr-fe-forgot-link:hover {
      color: #02521C;
      text-decoration: underline;
    }

    /* Pill -> Circle -> Spin 1.1s -> Fill & Check */
    #loginModal .dr-fe-submit-stage {
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    #loginModal .dr-fe-pill-btn {
      position: relative;
      width: 100%;
      height: 48px;
      padding: 0 24px;
      border: 0;
      border-radius: 9999px;
      background: #111C15;
      color: #FFFFFF;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      transition:
        width 340ms cubic-bezier(0.22, 1, 0.36, 1),
        background-color 260ms ease,
        transform 240ms cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 200ms ease;
      box-shadow: 0 6px 16px -6px rgba(17, 28, 21, 0.35);
    }

    #loginModal .dr-fe-pill-btn:hover:not(:disabled) {
      background: #1B2D22;
      transform: translateY(-1px);
    }

    #loginModal .dr-fe-pill-btn.is-circle {
      width: 48px !important;
      padding: 0;
      transform: none;
    }

    #loginModal .dr-fe-pill-btn.is-success {
      width: 48px !important;
      padding: 0;
      background: #02521C;
      box-shadow: 0 8px 20px -4px rgba(2, 82, 28, 0.45);
      animation: drFeSuccessPulse 360ms cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    @keyframes drFeSuccessPulse {
      0% { transform: scale(0.94); }
      55% { transform: scale(1.08); }
      100% { transform: scale(1); }
    }

    #loginModal .dr-fe-pill-btn.is-shake {
      animation: drFeBtnShake 380ms cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
    }

    @keyframes drFeBtnShake {
      10%, 90% { transform: translateX(-2px); }
      20%, 80% { transform: translateX(4px); }
      30%, 50%, 70% { transform: translateX(-6px); }
      40%, 60% { transform: translateX(6px); }
    }

    #loginModal .dr-fe-btn-label {
      white-space: nowrap;
      transition: opacity 150ms ease, transform 180ms ease;
    }

    #loginModal .dr-fe-pill-btn.is-circle .dr-fe-btn-label,
    #loginModal .dr-fe-pill-btn.is-success .dr-fe-btn-label {
      opacity: 0;
      transform: scale(0.85);
      pointer-events: none;
    }

    #loginModal .dr-fe-btn-spinner {
      position: absolute;
      width: 22px;
      height: 22px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 160ms ease;
    }

    #loginModal .dr-fe-pill-btn.is-spinning .dr-fe-btn-spinner {
      opacity: 1;
      animation: drFeSpin 720ms linear infinite;
    }

    @keyframes drFeSpin {
      from { transform: rotate(0deg); }
      to { transform: rotate(360deg); }
    }

    #loginModal .dr-fe-btn-check {
      position: absolute;
      width: 22px;
      height: 22px;
      opacity: 0;
      pointer-events: none;
    }

    #loginModal .dr-fe-pill-btn.is-success .dr-fe-btn-check {
      opacity: 1;
    }

    #loginModal .dr-fe-btn-check path {
      stroke-dasharray: 26;
      stroke-dashoffset: 26;
      transition: stroke-dashoffset 300ms cubic-bezier(0.22, 1, 0.36, 1) 60ms;
    }

    #loginModal .dr-fe-pill-btn.is-success .dr-fe-btn-check path {
      stroke-dashoffset: 0;
    }

    #loginModal .dr-fe-status-caption {
      min-height: 18px;
      margin-top: 8px;
      font-size: 12.5px;
      font-weight: 500;
      color: #02521C;
      opacity: 0;
      transition: opacity 200ms ease;
    }

    #loginModal .dr-fe-status-caption.is-visible {
      opacity: 1;
    }

    #loginModal .modal-footer {
      background: #F8FAF7;
      border-top: 1px solid #E6ECE6;
      padding: 14px 28px;
      font-size: 13.5px;
      color: #5B6B60;
    }

    #loginModal .dr-fe-signup-link {
      color: #02521C;
      font-weight: 600;
      text-decoration: none;
    }

    #loginModal .dr-fe-signup-link:hover {
      color: #EC7A0E;
      text-decoration: underline;
    }

    @media (prefers-reduced-motion: reduce) {
      #loginModal *, #loginModal *::before, #loginModal *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
  {{-- Modal เข้าสู่ระบบสมาชิก --}}
  <div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="feLoginModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
      <div class="modal-content">
        <div class="dr-fe-header">
          <div class="dr-fe-brand">
            <span>Duck</span><span>Rider</span>
          </div>
          <button type="button" class="dr-fe-close" data-dismiss="modal" aria-label="{{ __('frontend.auth.close_aria') }}">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <h4 id="feLoginModalTitle" class="dr-fe-title">{{ __('frontend.auth.login_title') }}</h4>
          <p class="dr-fe-subtitle">{{ __('frontend.auth.login_subtitle') }}</p>

          <form id="feLoginForm" action="/login" method="post" novalidate>
            @csrf
            <div id="feLoginAlert" class="dr-fe-alert" role="alert" @if("" == session()->get('login_err')) hidden @endif>
              <svg style="flex-shrink:0;margin-top:2px;color:#D92D20;" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="12" cy="12" r="10"></circle>
                <line x1="12" y1="8" x2="12" y2="12"></line>
                <line x1="12" y1="16" x2="12.01" y2="16"></line>
              </svg>
              <div id="feLoginAlertMsg">{{ session()->get('login_err') }}</div>
            </div>

            <div class="dr-fe-field">
              <label class="dr-fe-label" for="email">{{ __('frontend.auth.email_label') }}</label>
              <div id="feEmailBox" class="dr-fe-box">
                <input type="email" class="dr-fe-input" name="email" id="loginEmail" placeholder="{{ __('frontend.auth.email_placeholder') }}" autocomplete="email" required aria-describedby="feEmailHint">
                <span class="dr-fe-status" aria-hidden="true">
                  <svg class="dr-fe-check-svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M5 13l4 4L19 7"></path>
                  </svg>
                </span>
              </div>
              <div id="feEmailHintCollapse" class="dr-fe-hint-collapse" aria-live="polite">
                <div class="dr-fe-hint-inner">
                  <div id="feEmailHint" class="dr-fe-hint-text">
                    <span class="dr-fe-hint-dot" aria-hidden="true"></span>
                    <span>{{ __('frontend.auth.email_hint') }}</span>
                  </div>
                </div>
              </div>
            </div>

            <div class="dr-fe-field">
              <label class="dr-fe-label" for="loginPassword">{{ __('frontend.auth.password_label') }}</label>
              <div id="fePasswordBox" class="dr-fe-box">
                <input type="password" class="dr-fe-input dr-fe-pw-input" name="password" id="loginPassword" placeholder="{{ __('frontend.auth.password_placeholder') }}" autocomplete="current-password" required>
                <div id="fePasswordTrack" class="dr-fe-pw-track" aria-hidden="true"></div>
                <button type="button" id="feEyeToggle" class="dr-fe-eye-btn" aria-label="{{ __('frontend.auth.toggle_pw_show') }}" aria-pressed="false">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                    <line class="dr-fe-eye-slash" x1="3" y1="3" x2="21" y2="21"></line>
                  </svg>
                </button>
              </div>
            </div>

            <div class="dr-fe-forgot-row">
              <a href="#" onclick="$('#loginModal').modal('hide');" data-toggle="modal" data-target="#forgetPasswordModal" class="dr-fe-forgot-link">{{ __('frontend.auth.forgot_link') }}</a>
            </div>

            <div class="dr-fe-submit-stage">
              <button type="submit" id="feLoginSubmitBtn" class="dr-fe-pill-btn">
                <span class="dr-fe-btn-label">{{ __('frontend.auth.login_submit') }}</span>
                <svg class="dr-fe-btn-spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                  <circle cx="12" cy="12" r="9" stroke="rgba(255,255,255,0.25)" stroke-width="2.5"></circle>
                  <path d="M21 12a9 9 0 0 0-9-9" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"></path>
                </svg>
                <svg class="dr-fe-btn-check" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M5 13l4 4L19 7"></path>
                </svg>
              </button>
              <div id="feLoginStatusCaption" class="dr-fe-status-caption" aria-live="polite"></div>
            </div>
          </form>
        </div>
        <div class="modal-footer d-flex justify-content-center">
          <div>{{ dr_is_en() ? 'Need an account?' : 'ยังไม่มีบัญชี?' }} <a href="#" onclick="$('#loginModal').modal('hide');" data-toggle="modal" data-target="#registerModal" class="dr-fe-signup-link">{{ __('frontend.auth.register_link') }}</a></div>
        </div>
      </div>
    </div>
  </div>
  {{-- Modal สมัครสมาชิกใหม่ --}}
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
            <h4 class="text-black py-3">{{ __('frontend.auth.register_title') }}</h4>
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
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-exclamation-triangle"></i> {{ __('frontend.common.warning') }}</h5>
                  <p class="mb-0">{{ session()->get('register_err') }}</p>
              </div>
              @endif  
              @if("" != session()->get('register_success'))
              <div class="alert alert-success alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-check-circle"></i> {{ __('frontend.common.success') }}</h5>
                  <p class="mb-0">{{ session()->get('register_success') }}</p>
              </div>
              @endif  

              <div class="form-group text-left mb-3">
                <label for="registerEmail" class="font-weight-bold small mb-1 d-block">{{ __('frontend.auth.email_label') }}:</label>
                <input type="email" class="form-control" id="registerEmail" name="email" placeholder="{{ __('frontend.auth.email_placeholder') }}" required style="min-height: 44px;">
              </div>
              <div class="form-group text-left mb-3">
                <label for="phone" class="font-weight-bold small mb-1 d-block">{{ __('frontend.auth.register_phone') }}:</label>
                <input type="text" class="form-control justNum" maxlength="10" id="phone" name="phone" placeholder="08X-XXX-XXXX" required style="min-height: 44px;">
              </div>
              <div class="form-group text-left mb-3">
                <label for="registerPassword" class="font-weight-bold small mb-1 d-block">{{ __('frontend.auth.password_label') }}:</label>
                <input type="password" class="form-control" minlength="8" id="registerPassword" name="password" placeholder="{{ __('frontend.auth.password_placeholder') }}" required style="min-height: 44px;">
              </div>
              <div class="form-group text-left mb-4">
                <label for="confirm_password" class="font-weight-bold small mb-1 d-block">{{ __('frontend.auth.register_confirm_pw') }}:</label>
                <input type="password" class="form-control" minlength="8" id="confirm_password" name="confirm_password" placeholder="{{ __('frontend.auth.password_placeholder') }}" required style="min-height: 44px;">
              </div>
              <button type="submit" class="btn btn-main btn-block btn-round text-black" style="min-height: 46px;">{{ __('frontend.auth.register_submit') }}</button>
            </form>

          </div>
        </div>
        <div class="modal-footer d-flex justify-content-center">
          <div class="signup-section text-black">{{ dr_is_en() ? 'Already have an account?' : 'มี Account ?' }} <a href="#" onclick="$('#registerModal').modal('hide');" data-toggle="modal" data-target="#loginModal" class="text-info"> {{ __('frontend.auth.login_submit') }}</a>.</div>
        </div>
      </div>
    </div>
  </div>

  {{-- Modal ลืมรหัสผ่าน / ขอกู้คืนรหัสผ่าน --}}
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
            <h4 class="text-black py-3">{{ __('frontend.auth.forgot_title') }}</h4>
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
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-exclamation-triangle"></i> {{ __('frontend.common.warning') }}</h5>
                  <p class="mb-0">{{ session()->get('forget_err') }}</p>
              </div>
              @endif  
              @if("" != session()->get('forget_success'))
              <div class="alert alert-success alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa fa-check-circle"></i> {{ __('frontend.common.success') }}</h5>
                  <p class="mb-0">{{ session()->get('forget_success') }}</p>
              </div>
              @endif  

              <div class="form-group text-left m-0 mb-4">
                <label for="forgotEmail" class="font-weight-bold small mb-1 d-block">{{ __('frontend.auth.email_label') }}:</label>
                <input type="email" class="form-control" id="forgotEmail" name="email" placeholder="{{ __('frontend.auth.email_placeholder') }}">
              </div>
              <button type="submit" class="btn btn-main btn-block btn-round text-black">{{ __('frontend.auth.forgot_submit') }}</button>
            </form>

          </div>
        </div>
      </div>
    </div>
  </div>
 
  {{-- ชุดสคริปต์ JS หลักของธีม (โหลดแบบ defer) --}}
  <script defer src="/frontend/js/popper.min.js"></script>
  <script defer src="/frontend/js/bootstrap.min.js"></script>
  <script defer src="/frontend/js/jquery.easing.1.3.js"></script>
  <script defer src="/frontend/js/jquery.waypoints.min.js"></script>
  <script defer src="/frontend/js/jquery.stellar.min.js"></script>
  <script defer src="/frontend/js/owl.carousel.min.js"></script>
  <script defer src="/frontend/js/jquery.magnific-popup.min.js"></script>
  <script defer src="/frontend/js/aos.js"></script>
  <script defer src="/frontend/js/jquery.animateNumber.min.js"></script>
  <script defer src="/frontend/js/bootstrap-datepicker.js"></script>
  <script defer src="/frontend/js/scrollax.min.js"></script>
  <script defer src="/frontend/js/main.js"></script>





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

  <script>
    window.DR_I18N = {
      locale: @json(dr_locale()),
      toast: @json(__('frontend.toast')),
      auth: @json(__('frontend.auth')),
      common: @json(__('frontend.common'))
    };
  </script>

  <div id="cartToast" style="display: none; position: fixed; bottom: 30px; right: 30px; z-index: 99999; background: #28a745; color: #fff; padding: 12px 20px; border-radius: 8px; box-shadow: 0 5px 20px rgba(0,0,0,0.25); font-size: 15px; align-items: center;">
    <span class="ion-ios-checkmark-circle mr-2" style="font-size: 22px;"></span>
    <span id="cartToastMsg">{{ __('frontend.toast.added_to_cart') }}</span>
    <a href="/cart" class="btn btn-sm btn-light ml-3 text-dark font-weight-bold" style="border-radius: 4px;">{{ __('frontend.toast.view_cart') }}</a>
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
      $btn.html('<span class="spinner-border spinner-border-sm mr-1" role="status" aria-hidden="true" style="width: 14px; height: 14px; border-width: 2px;"></span> ' + @json(__('frontend.toast.adding')));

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
            $btn.html('<i class="ion-ios-checkmark mr-1"></i> ' + @json(__('frontend.toast.added_short')));
            showCartToast(@json(__('frontend.toast.added_to_cart')) + ' (+1)');
            setTimeout(function() {
              $btn.removeClass('btn-success').addClass('btn-dark');
              $btn.html(originalHtml);
            }, 1200);
          } else {
            $btn.html(originalHtml);
            alert((response && response.message) ? response.message : @json(__('frontend.toast.add_failed')));
          }
        },
        error: function(xhr) {
          $btn.data('loading', false);
          $btn.html(originalHtml);
          alert(@json(__('frontend.toast.add_failed')));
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
  <script>
    (function () {
      const modal = document.getElementById('loginModal');
      const form = document.getElementById('feLoginForm');
      if (!modal || !form) return;

      const emailInput = document.getElementById('email');
      const emailBox = document.getElementById('feEmailBox');
      const emailHintCollapse = document.getElementById('feEmailHintCollapse');

      const passwordInput = document.getElementById('password');
      const passwordBox = document.getElementById('fePasswordBox');
      const passwordTrack = document.getElementById('fePasswordTrack');
      const eyeToggle = document.getElementById('feEyeToggle');

      const submitBtn = document.getElementById('feLoginSubmitBtn');
      const statusCaption = document.getElementById('feLoginStatusCaption');
      const alertBox = document.getElementById('feLoginAlert');
      const alertMsg = document.getElementById('feLoginAlertMsg');

      const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      function showAlert(msg) {
        alertMsg.textContent = msg;
        alertBox.hidden = false;
      }

      function hideAlert() {
        alertBox.hidden = true;
        alertMsg.textContent = '';
      }

      function evaluateEmail(forceShowEmptyError) {
        const value = emailInput.value.trim();
        if (value.length === 0) {
          emailBox.classList.remove('is-valid');
          if (forceShowEmptyError) {
            emailBox.classList.add('is-invalid');
            emailHintCollapse.classList.add('is-visible');
          } else {
            emailBox.classList.remove('is-invalid');
            emailHintCollapse.classList.remove('is-visible');
          }
          return false;
        }
        if (EMAIL_RE.test(value)) {
          emailBox.classList.remove('is-invalid');
          emailBox.classList.add('is-valid');
          emailHintCollapse.classList.remove('is-visible');
          return true;
        }
        emailBox.classList.remove('is-valid');
        emailBox.classList.add('is-invalid');
        emailHintCollapse.classList.add('is-visible');
        return false;
      }

      emailInput.addEventListener('input', function () {
        hideAlert();
        evaluateEmail(false);
      });

      let isPasswordRevealed = false;
      let maskTimers = [];

      function clearMaskAnimation(targetType) {
        if (maskTimers.length) {
          maskTimers.forEach(clearTimeout);
          maskTimers = [];
        }
        passwordInput.type = targetType;
        passwordInput.classList.remove('is-animating-mask');
        passwordTrack.classList.remove('is-active');
        passwordTrack.innerHTML = '';
      }

      function animatePasswordCascade(reveal) {
        const val = passwordInput.value;
        const targetType = reveal ? 'text' : 'password';

        if (!val.length || prefersReducedMotion) {
          clearMaskAnimation(targetType);
          return;
        }

        if (maskTimers.length) {
          maskTimers.forEach(clearTimeout);
          maskTimers = [];
        }

        const chars = Array.from(val);
        passwordTrack.innerHTML = '';

        const spans = chars.map(function (ch) {
          const span = document.createElement('span');
          span.className = 'dr-fe-pw-char';
          span.textContent = reveal ? '•' : ch;
          passwordTrack.appendChild(span);
          return span;
        });

        passwordTrack.scrollLeft = passwordInput.scrollLeft;
        passwordInput.classList.add('is-animating-mask');
        passwordTrack.classList.add('is-active');
        passwordInput.type = targetType;

        const stepMs = Math.min(36, Math.max(14, Math.floor(380 / chars.length)));
        const order = reveal
          ? spans.map(function (_, idx) { return idx; })
          : spans.map(function (_, idx) { return spans.length - 1 - idx; });

        order.forEach(function (charIdx, stepIndex) {
          const t1 = setTimeout(function () {
            const span = spans[charIdx];
            if (!span) return;
            span.classList.remove('is-popping');
            span.classList.add('is-flipping');

            const t2 = setTimeout(function () {
              span.textContent = reveal ? chars[charIdx] : '•';
              span.classList.remove('is-flipping');
              span.classList.add('is-popping');
            }, 70);
            maskTimers.push(t2);
          }, stepIndex * stepMs);
          maskTimers.push(t1);
        });

        const totalDuration = (order.length - 1) * stepMs + 250;
        maskTimers.push(setTimeout(function () {
          clearMaskAnimation(targetType);
        }, totalDuration));
      }

      eyeToggle.addEventListener('click', function () {
        isPasswordRevealed = !isPasswordRevealed;
        eyeToggle.classList.toggle('is-revealed', isPasswordRevealed);
        eyeToggle.setAttribute('aria-pressed', String(isPasswordRevealed));
        eyeToggle.setAttribute('aria-label', isPasswordRevealed ? @json(__('frontend.auth.toggle_pw_hide')) : @json(__('frontend.auth.toggle_pw_show')));
        animatePasswordCascade(isPasswordRevealed);
      });

      passwordInput.addEventListener('input', function () {
        hideAlert();
        passwordBox.classList.remove('is-invalid');
        if (maskTimers.length) {
          clearMaskAnimation(isPasswordRevealed ? 'text' : 'password');
        }
      });

      let isSubmitting = false;

      function wait(ms) {
        return new Promise(function (resolve) { setTimeout(resolve, ms); });
      }

      function resetButtonWithShake() {
        submitBtn.classList.remove('is-spinning', 'is-circle', 'is-success');
        submitBtn.style.width = '';
        submitBtn.disabled = false;
        statusCaption.classList.remove('is-visible');
        statusCaption.textContent = '';

        submitBtn.classList.remove('is-shake');
        void submitBtn.offsetWidth;
        submitBtn.classList.add('is-shake');
        isSubmitting = false;
      }

      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        if (isSubmitting) return;

        hideAlert();
        const emailOk = evaluateEmail(true);
        const pwVal = passwordInput.value;

        if (!emailOk) {
          emailInput.focus();
          return;
        }
        if (!pwVal) {
          passwordBox.classList.add('is-invalid');
          showAlert(@json(__('frontend.auth.js_enter_password')));
          passwordInput.focus();
          return;
        }

        isSubmitting = true;
        submitBtn.disabled = true;
        submitBtn.classList.remove('is-shake');

        const startWidth = submitBtn.offsetWidth;
        submitBtn.style.width = startWidth + 'px';
        void submitBtn.offsetWidth;

        submitBtn.classList.add('is-circle', 'is-spinning');

        const spinDurationMs = prefersReducedMotion ? 100 : 1100;
        const formData = new FormData(form);

        try {
          const [response] = await Promise.all([
            fetch(form.action, {
              method: 'POST',
              headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
              },
              body: formData,
              credentials: 'same-origin'
            }),
            wait(spinDurationMs)
          ]);

          let data = {};
          try { data = await response.json(); } catch (_) { data = {}; }

          if (response.ok && data.ok) {
            submitBtn.classList.remove('is-spinning');
            submitBtn.classList.add('is-success');
            statusCaption.textContent = @json(__('frontend.auth.js_login_success'));
            statusCaption.classList.add('is-visible');

            await wait(prefersReducedMotion ? 150 : 650);
            window.location.reload();
            return;
          }

          let errorMsg = data.message || @json(__('frontend.auth.js_login_failed'));
          if (response.status === 429) {
            errorMsg = @json(__('frontend.auth.js_too_many'));
          }
          resetButtonWithShake();
          showAlert(errorMsg);
        } catch (_) {
          resetButtonWithShake();
          showAlert(@json(__('frontend.auth.js_network_error')));
        }
      });

      if (window.jQuery) {
        window.jQuery(modal).on('shown.bs.modal', function () {
          emailInput.focus();
        });
      }
    })();
  </script>
  <!-- Mobile Sticky Bottom Action Bar (< 768px) -->
  <div class="dr-mobile-sticky-bar d-md-none" role="region" aria-label="{{ __('frontend.sticky_bar.aria') }}">
    <a href="tel:021034404" class="dr-sticky-call"><i class="fa fa-phone"></i> {{ __('frontend.sticky_bar.call') }}</a>
    <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-sticky-line"><i class="fa fa-comment"></i> {{ __('frontend.sticky_bar.line') }}</a>
    <a href="/request-quote" class="dr-sticky-quote"><i class="fa fa-file-text-o"></i> {{ __('frontend.sticky_bar.quote') }}</a>
  </div>
  {{-- โหลดสคริปต์ติดตาม Conversion และ UTM Attribution ท้ายหน้า --}}
  @include('frontend.partials.tracking_scripts')
</body>

</html>