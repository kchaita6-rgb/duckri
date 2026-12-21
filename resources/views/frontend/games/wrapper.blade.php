{{-- หน้าครอบ (Wrapper) สำหรับแสดงมินิเกม FujiMAC ในเลย์เอาต์หลักของเว็บไซต์ พร้อม Breadcrumb ปุ่มสลับเกม และ iframe --}}
@extends('frontend.layouts.default')
@section('title', $seoTitle ?? 'FujiMAC Interactive Games | Duck Riders')
@section('meta_description', $seoDesc ?? 'ทดลองเล่นเกมจำลองระบบเติมอากาศ FujiMAC 2D Puzzle บนเว็บไซต์ Duck Riders')
@section('mp_hybrid', true)

@section('content')
{{-- สไตล์กรอบหน้าเว็บสำหรับครอบ iframe เกม --}}
<style>
  .drd-game-page-wrap {
    background: #F8FAF9;
    padding: 1.5rem 0 2.5rem;
    border-top: 1px solid #E2E8E4;
  }
  .drd-game-topbar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
    margin-bottom: 1rem;
  }
  .drd-game-breadcrumb {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.45rem;
    font-size: 0.86rem;
    color: #475569;
  }
  .drd-game-breadcrumb a {
    color: #005F2E;
    font-weight: 600;
    text-decoration: none;
  }
  .drd-game-breadcrumb a:hover {
    text-decoration: underline;
  }
  .drd-game-switch {
    display: flex;
    flex-wrap: wrap;
    gap: 0.5rem;
  }
  .drd-game-switch-btn {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    padding: 0.42rem 0.9rem;
    border-radius: 999px;
    font-size: 0.84rem;
    font-weight: 600;
    border: 1px solid #D9E2DA;
    background: #FFFFFF;
    color: #191C1C !important;
    text-decoration: none !important;
  }
  .drd-game-switch-btn.is-active {
    background: #005F2E;
    border-color: #005F2E;
    color: #FFFFFF !important;
  }
  .drd-game-frame-box {
    width: 100%;
    max-width: {{ $maxWidth ?? '960px' }};
    margin: 0 auto;
    border-radius: 16px;
    overflow: hidden;
    border: 1px solid #D9E2DA;
    box-shadow: 0 10px 28px rgba(15, 23, 42, 0.08);
    background: {{ $frameBg ?? '#eef3f8' }};
  }
  .drd-game-iframe {
    width: 100%;
    height: min(760px, 82dvh);
    min-height: 580px;
    border: 0;
    display: block;
  }
  @media (max-width: 575.98px) {
    .drd-game-page-wrap {
      padding: 0.85rem 0 1.5rem;
    }
    .drd-game-iframe {
      height: 78dvh;
      min-height: 520px;
    }
  }
</style>

{{-- แถบ Breadcrumb ปุ่มสลับเกม และ iframe แสดงตัวเกมจริง --}}
<section class="drd-game-page-wrap">
  <div class="container">
    <div class="drd-game-topbar">
      <nav class="drd-game-breadcrumb" aria-label="breadcrumb">
        <a href="{{ url('/') }}"><i class="fa fa-home mr-1"></i>หน้าแรก</a>
        <span>&gt;</span>
        <a href="{{ url('/blog/fujimac_drd') }}">บทความ FujiMAC</a>
        <span>&gt;</span>
        <span>{{ $gameTitle ?? 'FujiMAC Game' }}</span>
      </nav>

      <div class="drd-game-switch">
        <a href="{{ url('/games/fujimac-air-flow') }}"
           class="drd-game-switch-btn {{ ($gameSlug ?? '') === 'fujimac-air-flow' ? 'is-active' : '' }}">
          <i class="fa fa-gamepad"></i> FujiMAC Air Flow
        </a>
        <a href="{{ url('/games/fujimac-match-pull') }}"
           class="drd-game-switch-btn {{ ($gameSlug ?? '') === 'fujimac-match-pull' ? 'is-active' : '' }}">
          <i class="fa fa-diamond"></i> FujiMAC Match &amp; Pull
        </a>
      </div>
    </div>

    <div class="drd-game-frame-box">
      <iframe src="{{ $embedUrl }}"
              title="{{ $gameTitle ?? 'FujiMAC Interactive Game' }}"
              class="drd-game-iframe"
              loading="eager"
              allow="autoplay"></iframe>
    </div>
  </div>
</section>
@endsection
