{{-- บทความ #9: ปั๊มลม FUJIMAC (Made in Japan) — หลักการทำงาน Electromagnetic Linear Diaphragm จุดเด่นเชิงวิศวกรรม วิธีดูแล/เปลี่ยนไดอะแฟรม 10 ขั้นตอน ตารางเทียบสเปก อะไหล่ แกลเลอรี และ FAQ --}}
<style>
  .drd-blog9-page {
    overflow-x: clip;
  }
  .drd-blog9-page .drd-hero {
    overflow: visible;
    z-index: 3;
  }
  .drd-blog9-page .drd-hero-media {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
    border-radius: 0;
    cursor: default;
  }
  .drd-blog9-page .drd-hero-media img {
    border-radius: 0;
    object-fit: contain;
    max-height: none;
    width: 100%;
    height: auto;
  }
  @media (min-width: 992px) {
    .drd-blog9-page .drd-hero .row {
      position: relative;
    }
    .drd-blog9-page .drd-hero .col-lg-5 {
      position: static;
    }
    .drd-blog9-page .drd-hero-media {
      position: absolute;
      top: -3.75rem;
      right: -2rem;
      width: 450px;
      margin: 0;
      z-index: 5;
    }
  }
  @media (min-width: 1200px) {
    .drd-blog9-page .drd-hero-media {
      top: -5rem;
      right: -3.5rem;
      width: 540px;
    }
  }

  /* Scoped Blog 9 Technical Enhancements */
  .drd-blog9-page .drd-b9-pill-row {
    display: flex;
    flex-wrap: wrap;
    gap: 0.45rem;
    margin-top: 0.9rem;
  }
  .drd-blog9-page .drd-b9-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
    background: #F0FDF4;
    border: 1px solid #BBF7D0;
    color: #065F2C;
    font-size: 0.8rem;
    font-weight: 600;
    padding: 0.28rem 0.68rem;
    border-radius: 999px;
  }

  .drd-blog9-page .drd-b9-card {
    background: #FFFFFF;
    border: 1px solid var(--drd-border);
    border-radius: 12px;
    padding: 1.25rem;
    box-shadow: 0 4px 14px rgba(13, 34, 64, 0.05);
  }
  .drd-blog9-page .drd-b9-card-title {
    font-size: 1.02rem;
    font-weight: 700;
    color: var(--drd-navy);
    margin-bottom: 0.35rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }
  .drd-blog9-page .drd-b9-card-sub {
    font-size: 0.84rem;
    color: var(--drd-muted);
    margin-bottom: 1rem;
    line-height: 1.5;
  }

  /* Energy Comparison Bar Chart */
  .drd-blog9-page .drd-b9-chart-row {
    margin-bottom: 0.95rem;
  }
  .drd-blog9-page .drd-b9-chart-row:last-of-type {
    margin-bottom: 0;
  }
  .drd-blog9-page .drd-b9-chart-head {
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 0.85rem;
    font-weight: 700;
    color: var(--drd-navy);
    margin-bottom: 0.32rem;
  }
  .drd-blog9-page .drd-b9-save-tag {
    background: #DCFCE7;
    color: #15803D;
    font-size: 0.74rem;
    font-weight: 700;
    padding: 0.12rem 0.5rem;
    border-radius: 999px;
  }
  .drd-blog9-page .drd-b9-bar-pair {
    display: flex;
    flex-direction: column;
    gap: 0.28rem;
  }
  .drd-blog9-page .drd-b9-bar-line {
    display: flex;
    align-items: center;
    gap: 0.55rem;
  }
  .drd-blog9-page .drd-b9-bar-label {
    width: 112px;
    flex-shrink: 0;
    font-size: 0.76rem;
    color: #475569;
  }
  .drd-blog9-page .drd-b9-bar-track {
    flex: 1;
    background: #F1F5F9;
    border-radius: 6px;
    height: 22px;
    overflow: hidden;
    position: relative;
  }
  .drd-blog9-page .drd-b9-bar-fill {
    height: 100%;
    border-radius: 6px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    padding-right: 0.45rem;
    font-size: 0.75rem;
    font-weight: 700;
    white-space: nowrap;
  }
  .drd-blog9-page .drd-b9-bar-fill.is-fujimac {
    background: linear-gradient(90deg, #0D9444 0%, #22C55E 100%);
    color: #FFFFFF;
  }
  .drd-blog9-page .drd-b9-bar-fill.is-competitor {
    background: #CBD5E1;
    color: #1E293B;
  }

  /* Noise Standard Box */
  .drd-blog9-page .drd-b9-noise-box {
    background: var(--drd-surface);
    border: 1px solid var(--drd-border);
    border-radius: 10px;
    padding: 0.95rem 1rem;
    margin-top: 0.9rem;
  }
  .drd-blog9-page .drd-b9-noise-meter {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 0.55rem;
    margin-top: 0.65rem;
  }
  .drd-blog9-page .drd-b9-noise-item {
    background: #FFFFFF;
    border: 1px solid var(--drd-border);
    border-radius: 8px;
    padding: 0.55rem 0.45rem;
    text-align: center;
  }
  .drd-blog9-page .drd-b9-noise-item.is-limit {
    background: #FFFBEB;
    border-color: #FDE68A;
  }
  .drd-blog9-page .drd-b9-noise-val {
    font-size: 1.05rem;
    font-weight: 800;
    color: var(--drd-navy);
    line-height: 1.2;
  }
  .drd-blog9-page .drd-b9-noise-item.is-limit .drd-b9-noise-val {
    color: #B45309;
  }
  .drd-blog9-page .drd-b9-noise-lbl {
    font-size: 0.72rem;
    color: var(--drd-muted);
    margin-top: 0.15rem;
  }

  /* Responsive 16:9 Video Wrapper */
  .drd-blog9-page .drd-b9-video-card {
    background: #FFFFFF;
    border: 1px solid var(--drd-border);
    border-radius: 12px;
    overflow: hidden;
    box-shadow: 0 6px 18px rgba(13, 34, 64, 0.06);
  }
  .drd-blog9-page .drd-b9-video-frame {
    position: relative;
    width: 100%;
    padding-bottom: 56.25%;
    height: 0;
    overflow: hidden;
    background: #0F172A;
  }
  .drd-blog9-page .drd-b9-video-frame iframe {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    border: 0;
  }
  .drd-blog9-page .drd-yt-facade {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    padding: 0;
    border: 0;
    background: #0F172A;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
  }
  .drd-blog9-page .drd-yt-facade img {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    object-fit: cover;
    opacity: 0.9;
    transition: opacity 0.2s ease;
  }
  .drd-blog9-page .drd-yt-facade:hover img,
  .drd-blog9-page .drd-yt-facade:focus-visible img {
    opacity: 1;
  }
  .drd-blog9-page .drd-yt-play {
    position: relative;
    z-index: 2;
    width: 68px;
    height: 48px;
    transition: transform 0.18s ease;
  }
  .drd-blog9-page .drd-yt-facade:hover .drd-yt-play,
  .drd-blog9-page .drd-yt-facade:focus-visible .drd-yt-play {
    transform: scale(1.08);
  }
  .drd-blog9-page .drd-b9-video-body {
    padding: 1rem 1.15rem;
  }

  /* Maintenance Checklist & Steps */
  .drd-blog9-page .drd-b9-maint-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 0.85rem;
    margin-bottom: 1.35rem;
  }
  .drd-blog9-page .drd-b9-maint-item {
    background: var(--drd-surface);
    border: 1px solid var(--drd-border);
    border-left: 4px solid var(--drd-green);
    border-radius: 8px;
    padding: 0.85rem 1rem;
  }
  .drd-blog9-page .drd-b9-maint-item.is-warn {
    background: #FFFBEB;
    border-color: #FDE68A;
    border-left: 4px solid #D97706;
  }
  .drd-blog9-page .drd-b9-maint-item h3 {
    font-size: 0.92rem;
    font-weight: 700;
    color: var(--drd-navy);
    margin: 0 0 0.3rem;
  }
  .drd-blog9-page .drd-b9-maint-item p {
    font-size: 0.85rem;
    color: #334155;
    margin: 0;
    line-height: 1.55;
  }

  .drd-blog9-page .drd-b9-step-list {
    list-style: none;
    padding: 0;
    margin: 0;
    counter-reset: b9step;
  }
  .drd-blog9-page .drd-b9-step-list li {
    counter-increment: b9step;
    position: relative;
    padding-left: 2rem;
    margin-bottom: 0.55rem;
    font-size: 0.86rem;
    line-height: 1.55;
    color: #334155;
  }
  .drd-blog9-page .drd-b9-step-list li::before {
    content: counter(b9step);
    position: absolute;
    left: 0;
    top: 0.1rem;
    width: 1.38rem;
    height: 1.38rem;
    border-radius: 50%;
    background: var(--drd-navy);
    color: #FFFFFF;
    font-size: 0.72rem;
    font-weight: 700;
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .drd-blog9-page .drd-b9-alert-box {
    background: #FEF2F2;
    border: 1px solid #FECACA;
    border-left: 4px solid #DC2626;
    border-radius: 8px;
    padding: 0.75rem 0.95rem;
    font-size: 0.83rem;
    color: #7F1D1D;
    line-height: 1.55;
    margin-top: 0.85rem;
  }

  .drd-blog9-page .drd-b9-credit {
    font-size: 0.78rem;
    color: var(--drd-muted);
    margin-top: 0.55rem;
    line-height: 1.45;
  }
  .drd-blog9-page .drd-b9-credit a {
    color: var(--drd-green-dark);
    font-weight: 600;
  }

  .drd-blog9-page .drd-b9-lineup-banner {
    background: linear-gradient(135deg, #EEF3F8 0%, #F7FAFC 60%, #F1F5F9 100%);
    border: 1px solid var(--drd-border);
    border-radius: 14px;
    padding: 1.05rem 1.25rem;
    margin: 1rem 0;
    display: flex;
    align-items: center;
    gap: 1.25rem;
    flex-wrap: wrap;
    position: relative;
    z-index: 4;
    overflow: visible;
  }
  .drd-blog9-page .drd-b9-lineup-banner img {
    max-width: 340px;
    width: 100%;
    height: auto;
    display: block;
    background: transparent;
    border: none;
    border-radius: 0;
    padding: 0;
    filter: drop-shadow(0 10px 14px rgba(13, 34, 64, 0.14));
  }
  .drd-blog9-page .drd-b9-specs-table-wrap {
    position: relative;
    z-index: 1;
  }
  @media (min-width: 768px) {
    .drd-blog9-page .drd-b9-lineup-banner {
      flex-wrap: nowrap;
      margin-top: 2.15rem;
      margin-bottom: 0.75rem;
      padding: 1.15rem 1.5rem;
      gap: 1.75rem;
    }
    .drd-blog9-page .drd-b9-lineup-banner img {
      max-width: none;
      width: 385px;
      flex-shrink: 0;
      margin-top: -42px;
      margin-bottom: -44px;
      position: relative;
      z-index: 6;
    }
    .drd-blog9-page .drd-b9-specs-table-wrap thead th {
      padding-top: 1.35rem;
      padding-bottom: 0.85rem;
      vertical-align: middle;
    }
  }

  @media (max-width: 767.98px) {
    .drd-blog9-page .drd-b9-maint-grid {
      grid-template-columns: 1fr;
    }
    .drd-blog9-page .drd-b9-bar-label {
      width: 92px;
      font-size: 0.72rem;
    }
  }
</style>

{{-- โครงสร้างบทความ #9: Hero Banner, หลักการทำงาน, จุดเด่น, การใช้งาน, วิธีดูแลรักษา, สเปก, บริการ DRD, แกลเลอรี และ FAQ --}}
<div class="drd-article-page drd-blog9-page">
  <!-- Hero Banner -->
  <header class="drd-hero">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-7 mb-4 mb-lg-0">
          <nav class="drd-breadcrumb" aria-label="breadcrumb">
            <a href="/"><i class="fa fa-home mr-1"></i>{{ __('blog_ui.article.breadcrumb_home') }}</a>
            <span>&gt;</span>
            <a href="/blogs">{{ __('blog_ui.article.breadcrumb_blog') }}</a>
            <span>&gt;</span>
            <span class="drd-breadcrumb-tag">PRODUCT &amp; SERVICE TRAINING</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_9.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_9.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_9.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <a href="{{ url('/games/fujimac-air-flow') }}"
               class="drd-hero-meta-item"
               style="color: #E8611A; font-weight: 700; text-decoration: none;"
               data-drd-track="game_cta"
               data-drd-track-channel="fujimac_hero_link"
               data-drd-track-location="blog9_hero_game">
              <i class="fa fa-gamepad"></i> เกม Air Flow
            </a>
            <span class="drd-hero-meta-divider">|</span>
            <a href="{{ url('/games/fujimac-match-pull') }}"
               class="drd-hero-meta-item"
               style="color: #005F2E; font-weight: 700; text-decoration: none;"
               data-drd-track="game_cta"
               data-drd-track-channel="fujimac_match_pull_hero"
               data-drd-track-location="blog9_hero_game">
              <i class="fa fa-diamond"></i> เกม Match &amp; Pull
            </a>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media">
            <img src="/backend/img/blogs/blog_9/01_fujimac_pumps_boxes-rbg.webp"
                 width="1195"
                 height="896"
                 fetchpriority="high"
                 decoding="async"
                 alt="{{ __('blog_9.hero_alt') }}">
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_9.lead') !!}
      </p>

      <!-- Section 1: Principle, Made in Japan 100%, Cutaway Structure & Intro Video -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_9.sec1_title') }}</h2>
      </div>

      <div class="row align-items-center mb-4">
        <div class="col-lg-7 mb-3 mb-lg-0">
          <div class="drd-sec-body mb-0">
            <p class="mb-2">
              {!! __('blog_9.sec1_p1') !!}
            </p>
            <p class="mb-2">
              {!! __('blog_9.sec1_p2') !!}
            </p>
            @php
              $b9Pills = __('blog_9.pills');
              $b9PillIcons = ['fa-compress', 'fa-tint', 'fa-wrench', 'fa-exchange', 'fa-plug'];
            @endphp
            <div class="drd-b9-pill-row" aria-label="{{ __('blog_9.pills_aria') }}">
              @foreach($b9Pills as $pIdx => $pText)
                <span class="drd-b9-pill"><i class="fa {{ $b9PillIcons[$pIdx] ?? 'fa-check' }}"></i> {{ $pText }}</span>
              @endforeach
            </div>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-visual-card drd-lightbox-trigger mb-0"
               data-src="/backend/img/blogs/blog_9/fujimac_internal_structure.webp"
               data-caption="{{ __('blog_9.cutaway_cap') }}">
            <img src="/backend/img/blogs/blog_9/fujimac_internal_structure.webp"
                 width="532"
                 height="424"
                 alt="{{ __('blog_9.cutaway_alt') }}"
                 style="object-fit: contain; background: #FFFFFF; padding: 0.75rem;"
                 loading="lazy"
                 decoding="async">
            <div class="drd-visual-caption">
              <span>{{ __('blog_9.cutaway_bar') }}</span>
              <i class="fa fa-search-plus"></i>
            </div>
          </div>
          <div class="drd-b9-credit text-right">
            {{ __('blog_9.cutaway_credit') }} <a href="https://fujimacjapan.com/" target="_blank" rel="noopener noreferrer">fujimacjapan.com</a>
          </div>
        </div>
      </div>

      <!-- Video 1: Introducing FujiMAC Air Pumps -->
      <div class="drd-b9-video-card mb-4">
        <div class="row no-gutters align-items-center">
          <div class="col-lg-7">
            <div class="drd-b9-video-frame">
              <button type="button"
                      class="drd-yt-facade"
                      data-yt-id="o4YPLivaDEg"
                      data-yt-params="rel=0"
                      data-yt-title="Introducing FujiMAC Air Pumps - Samurai"
                      aria-label="Play video: Introducing FujiMAC Air Pumps - Samurai">
                <img src="https://i.ytimg.com/vi/o4YPLivaDEg/hqdefault.jpg"
                     alt="Introducing FujiMAC Air Pumps - Samurai"
                     width="480"
                     height="360"
                     loading="lazy"
                     decoding="async">
                <svg class="drd-yt-play" viewBox="0 0 68 48" aria-hidden="true">
                  <path d="M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.13 34 0 34 0S12.21.13 6.9 1.55c-2.93.78-4.63 3.26-5.42 6.19C.06 13.05 0 24 0 24s.06 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.87 34 48 34 48s21.79-.13 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C67.94 34.95 68 24 68 24s-.06-10.95-1.48-16.26z" fill="#FF0000"/>
                  <path d="M45 24L27 14v20" fill="#FFFFFF"/>
                </svg>
              </button>
            </div>
          </div>
          <div class="col-lg-5">
            <div class="drd-b9-video-body">
              <div class="drd-b9-card-title">
                <i class="fa fa-youtube-play text-danger"></i>
                <span>{{ __('blog_9.vid1_title') }}</span>
              </div>
              <p class="small text-muted mb-2">
                {!! __('blog_9.vid1_sub') !!}
              </p>
              <ul class="drd-service-list mb-2">
                @foreach(__('blog_9.vid1_bullets') as $vBullet)
                  <li>{!! $vBullet !!}</li>
                @endforeach
              </ul>
              <div class="drd-b9-credit">
                {{ __('blog_9.vid1_credit') }} <a href="https://fujimacjapan.com/" target="_blank" rel="noopener noreferrer">fujimacjapan.com</a>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 2: 5 Engineering Highlights + Energy/Noise/Endurance Data -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_9.sec2_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {!! __('blog_9.sec2_desc') !!}
      </p>

      @php $m9 = __('blog_9.sec2_marks'); @endphp
      <div class="drd-mark-strip">
        <div class="drd-mark-card">
          <span class="drd-mark-num">1</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M9.59 4.59A2 2 0 1 1 11 8H2m10.59 11.41A2 2 0 1 0 14 16H2m15.73-8.27A2.5 2.5 0 1 1 19.5 12H2"/>
          </svg>
          <div class="drd-mark-title">{{ $m9[0]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m9[0]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">2</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/>
          </svg>
          <div class="drd-mark-title">{{ $m9[1]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m9[1]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">3</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="11 5 6 9 2 9 2 15 6 15 11 19 11 5"/>
            <path d="M15.54 8.46a5 5 0 0 1 0 7.07"/>
          </svg>
          <div class="drd-mark-title">{{ $m9[2]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m9[2]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">4</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
          </svg>
          <div class="drd-mark-title">{{ $m9[3]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m9[3]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">5</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <polyline points="12 7 12 12 15 14"/>
          </svg>
          <div class="drd-mark-title">{{ $m9[4]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m9[4]['sub'] }}</div>
        </div>
      </div>

      <!-- Energy Chart + Endurance & Noise Proof -->
      @php
        $energyBenchmarks = __('blog_9.energy_benchmarks');
      @endphp

      <div class="row align-items-stretch mb-4">
        <div class="col-lg-7 mb-3 mb-lg-0">
          <div class="drd-b9-card h-100">
            <div class="drd-b9-card-title">
              <i class="fa fa-bolt text-success"></i>
              <span>{{ __('blog_9.chart_title') }}</span>
            </div>
            <p class="drd-b9-card-sub">
              {{ __('blog_9.chart_sub') }}
            </p>

            @foreach($energyBenchmarks as $eb)
              @php
                $fujiPct = round(($eb['fuji'] / 220) * 100, 1);
                $compPct = round(($eb['comp'] / 220) * 100, 1);
              @endphp
              <div class="drd-b9-chart-row">
                <div class="drd-b9-chart-head">
                  <span>{{ __('blog_9.chart_flow_prefix') }}{{ $eb['flow'] }}</span>
                  <span class="drd-b9-save-tag">{{ $eb['save'] }}</span>
                </div>
                <div class="drd-b9-bar-pair">
                  <div class="drd-b9-bar-line">
                    <span class="drd-b9-bar-label">FUJIMAC RⅡ</span>
                    <div class="drd-b9-bar-track">
                      <div class="drd-b9-bar-fill is-fujimac" style="width: {{ $fujiPct }}%;">{{ $eb['fuji'] }} W</div>
                    </div>
                  </div>
                  <div class="drd-b9-bar-line">
                    <span class="drd-b9-bar-label">{{ __('blog_9.chart_comp_label') }}</span>
                    <div class="drd-b9-bar-track">
                      <div class="drd-b9-bar-fill is-competitor" style="width: {{ $compPct }}%;">{{ $eb['comp'] }} W</div>
                    </div>
                  </div>
                </div>
              </div>
            @endforeach

            <div class="drd-b9-credit mt-3">
              {{ __('blog_9.chart_credit') }}
              <a href="https://fujimacjapan.com/#energy" target="_blank" rel="noopener noreferrer">fujimacjapan.com</a>
            </div>
          </div>
        </div>

        <div class="col-lg-5 d-flex flex-column">
          <div class="drd-visual-card drd-lightbox-trigger mb-0"
               data-src="/backend/img/blogs/blog_9/fujimac_endurance_crosscut.webp"
               data-caption="{{ __('blog_9.endurance_cap') }}">
            <img src="/backend/img/blogs/blog_9/fujimac_endurance_crosscut.webp"
                 width="470"
                 height="156"
                 alt="{{ __('blog_9.endurance_alt') }}"
                 style="height: 185px; object-fit: cover;"
                 loading="lazy"
                 decoding="async">
            <div class="drd-visual-caption">
              <span>{{ __('blog_9.endurance_bar') }}</span>
              <i class="fa fa-search-plus"></i>
            </div>
          </div>

          <div class="drd-b9-noise-box flex-grow-1">
            <div class="drd-b9-card-title mb-1" style="font-size: 0.94rem;">
              <i class="fa fa-volume-down text-success"></i>
              <span>{{ __('blog_9.noise_title') }}</span>
            </div>
            <p class="small text-muted mb-0" style="line-height: 1.5;">
              {!! __('blog_9.noise_desc') !!}
            </p>
            <div class="drd-b9-noise-meter">
              <div class="drd-b9-noise-item">
                <div class="drd-b9-noise-val">36 dB</div>
                <div class="drd-b9-noise-lbl">FujiMAC 80RⅡ</div>
              </div>
              <div class="drd-b9-noise-item">
                <div class="drd-b9-noise-val">39 dB</div>
                <div class="drd-b9-noise-lbl">FujiMAC 120RⅡ</div>
              </div>
              <div class="drd-b9-noise-item is-limit">
                <div class="drd-b9-noise-val">≤ 40 dB</div>
                <div class="drd-b9-noise-lbl">{{ __('blog_9.noise_limit_label') }}</div>
              </div>
            </div>
            <div class="drd-b9-credit">
              {{ __('blog_9.noise_credit') }} <a href="https://fujimacjapan.com/#noise" target="_blank" rel="noopener noreferrer">fujimacjapan.com</a>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 3: Applications + DRD Training Photos -->
      <div class="row align-items-center mb-4">
        <div class="col-md-5 mb-3 mb-md-0">
          <div id="sec-3" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_9.sec3_title') }}</h2>
          </div>
          <div class="drd-sec-body mb-0">
            {!! __('blog_9.sec3_body') !!}
          </div>
        </div>

        <div class="col-md-7">
          <div class="row">
            <div class="col-sm-6 mb-3 mb-sm-0">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_9/02_fujimac_training_bench.webp"
                   data-caption="{{ __('blog_9.train1_cap') }}">
                <img src="/backend/img/blogs/blog_9/02_fujimac_training_bench.webp"
                     width="1108"
                     height="1477"
                     alt="FUJIMAC Product & Service Training"
                     loading="lazy"
                     decoding="async">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_9.train1_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_9/04_fujimac_aeration_test.webp"
                   data-caption="{{ __('blog_9.train2_cap') }}">
                <img src="/backend/img/blogs/blog_9/04_fujimac_aeration_test.webp"
                     width="1108"
                     height="1477"
                     alt="FUJIMAC Aeration Test"
                     loading="lazy"
                     decoding="async">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_9.train2_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 4: Comprehensive Maintenance Guide + Video 2 + Spare Parts -->
      <div id="sec-4" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_9.sec4_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {{ __('blog_9.sec4_desc') }}
      </p>

      <!-- 4.1 4 Maintenance & Safety Rules -->
      <div class="drd-b9-maint-grid">
        @foreach(__('blog_9.rules') as $rule)
          <div class="drd-b9-maint-item {{ !empty($rule['warn']) ? 'is-warn' : '' }}">
            <h3><i class="fa {{ $rule['icon'] }} mr-1"></i> {{ $rule['title'] }}</h3>
            <p>{!! $rule['body'] !!}</p>
          </div>
        @endforeach
      </div>

      <!-- 4.2 Video 2 + 10-Step Diaphragm Replacement -->
      <div class="drd-b9-video-card mb-4">
        <div class="row no-gutters align-items-stretch">
          <div class="col-lg-6 d-flex flex-column justify-content-between" style="background: #F8FAFC;">
            <div class="drd-b9-video-frame">
              <button type="button"
                      class="drd-yt-facade"
                      data-yt-id="N1mzNlOaNsQ"
                      data-yt-params="rel=0"
                      data-yt-title="FujiMAC Maintenance Replacement of Diaphragm"
                      aria-label="Play video: FujiMAC Maintenance Replacement of Diaphragm">
                <img src="https://i.ytimg.com/vi/N1mzNlOaNsQ/hqdefault.jpg"
                     alt="FujiMAC Maintenance Replacement of Diaphragm"
                     width="480"
                     height="360"
                     loading="lazy"
                     decoding="async">
                <svg class="drd-yt-play" viewBox="0 0 68 48" aria-hidden="true">
                  <path d="M66.52 7.74c-.78-2.93-2.49-5.41-5.42-6.19C55.79.13 34 0 34 0S12.21.13 6.9 1.55c-2.93.78-4.63 3.26-5.42 6.19C.06 13.05 0 24 0 24s.06 10.95 1.48 16.26c.78 2.93 2.49 5.41 5.42 6.19C12.21 47.87 34 48 34 48s21.79-.13 27.1-1.55c2.93-.78 4.64-3.26 5.42-6.19C67.94 34.95 68 24 68 24s-.06-10.95-1.48-16.26z" fill="#FF0000"/>
                  <path d="M45 24L27 14v20" fill="#FFFFFF"/>
                </svg>
              </button>
            </div>
            <div class="p-3">
              <div class="drd-b9-card-title mb-1" style="font-size: 0.95rem;">
                <i class="fa fa-youtube-play text-danger"></i>
                <span>{{ __('blog_9.vid2_title') }}</span>
              </div>
              <p class="small text-muted mb-1">
                {{ __('blog_9.vid2_sub') }}
              </p>
              <div class="drd-b9-credit mt-1">
                {{ __('blog_9.vid2_pdf_label') }}
                <a href="https://fujimacjapan.com/pdf/maintenance/btn02.pdf" target="_blank" rel="noopener noreferrer">{{ __('blog_9.vid2_pdf_1') }}</a> •
                <a href="https://fujimacjapan.com/pdf/maintenance/btn03.pdf" target="_blank" rel="noopener noreferrer">{{ __('blog_9.vid2_pdf_2') }}</a>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="drd-b9-video-body">
              <div class="drd-b9-card-title mb-2">
                <i class="fa fa-list-ol text-success"></i>
                <span>{{ __('blog_9.steps_title') }}</span>
              </div>
              <ol class="drd-b9-step-list">
                @foreach(__('blog_9.steps') as $stepText)
                  <li>{!! $stepText !!}</li>
                @endforeach
              </ol>

              <div class="drd-b9-alert-box">
                {!! __('blog_9.alert_box') !!}
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- 4.3 Spare Parts Table -->
      @php
        $fujimacParts = __('blog_9.parts');
        $partsCols = __('blog_9.parts_cols');
      @endphp

      <div class="drd-b9-card mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center mb-2" style="gap: 0.5rem;">
          <div class="drd-b9-card-title mb-0">
            <i class="fa fa-cogs text-success"></i>
            <span>{{ __('blog_9.parts_title') }}</span>
          </div>
          <a href="https://fujimacjapan.com/pdf/maintenance/btn01.pdf" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-secondary">
            <i class="fa fa-file-pdf-o text-danger mr-1"></i> {{ __('blog_9.parts_pdf_btn') }}
          </a>
        </div>
        <div class="table-responsive">
          <table class="table table-sm table-bordered table-hover mb-0" style="font-size: 0.86rem;">
            <thead class="thead-light">
              <tr>
                @foreach($partsCols as $pCol)
                  <th>{{ $pCol }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($fujimacParts as $pt)
                <tr>
                  <td><strong>{{ $pt['part'] }}</strong></td>
                  <td>{{ $pt['name'] }}</td>
                  <td>{{ $pt['r1'] }}</td>
                  <td>{{ $pt['r2'] }}</td>
                  <td>{{ $pt['qty'] }}</td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <!-- Section 5: Spec Comparison & Official PDF Datasheets -->
      <div id="sec-specs" class="mb-4">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_9.sec5_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {!! __('blog_9.sec5_desc') !!}
        </p>

        <div class="drd-b9-lineup-banner">
          <img src="/backend/img/blogs/blog_9/fujimac_single_double_chambers.webp"
               width="351"
               height="160"
               alt="{{ __('blog_9.lineup_alt') }}"
               loading="lazy"
               decoding="async">
          <div style="flex: 1; min-width: 220px;">
            <div class="font-weight-bold mb-1" style="color: var(--drd-navy); font-size: 0.95rem;">
              {{ __('blog_9.lineup_title') }}
            </div>
            <p class="small text-muted mb-0" style="line-height: 1.55;">
              {!! __('blog_9.lineup_body') !!}
            </p>
          </div>
        </div>

        @php
          $fujimacSpecs9 = __('blog_9.specs');
          $specsCols = __('blog_9.specs_cols');
        @endphp

        <div class="table-responsive shadow-sm rounded border bg-white drd-b9-specs-table-wrap">
          <table class="table table-hover table-bordered mb-0" style="font-size: 0.9rem;">
            <thead class="thead-light">
              <tr>
                @foreach($specsCols as $sIdx => $sCol)
                  <th class="{{ $sIdx === count($specsCols) - 1 ? 'text-center' : '' }}">{{ $sCol }}</th>
                @endforeach
              </tr>
            </thead>
            <tbody>
              @foreach($fujimacSpecs9 as $row)
                <tr>
                  <td>
                    <a href="/product/{{ $row['id'] }}" style="font-weight: 600; color: #065F2C; text-decoration: underline;">
                      {{ $row['model'] }}
                    </a>
                  </td>
                  <td>{{ $row['flow'] }}</td>
                  <td>{{ $row['press'] }}</td>
                  <td>{{ $row['watt'] }}</td>
                  <td>{{ $row['db'] }}</td>
                  <td>{{ $row['weight'] }}</td>
                  <td>{{ $row['pipe'] }}</td>
                  <td>{{ $row['use'] }}</td>
                  <td class="text-center" style="white-space: nowrap;">
                    <a href="/product/{{ $row['id'] }}"
                       class="btn btn-sm btn-outline-success"
                       style="color: #065F2C; border-color: #065F2C;"
                       aria-label="{{ __('blog_9.spec_detail_btn') }} {{ $row['model'] }}">{{ __('blog_9.spec_detail_btn') }}</a>
                    <a href="https://fujimacjapan.com/pdf/230-240V/{{ $row['pdf'] }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="btn btn-sm btn-outline-secondary ml-1"
                       title="{{ __('blog_9.spec_pdf_title') }}">
                      <i class="fa fa-file-pdf-o text-danger"></i> PDF
                    </a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        <div class="drd-b9-credit">
          {{ __('blog_9.specs_credit') }}
          <a href="https://fujimacjapan.com/#sp" target="_blank" rel="noopener noreferrer">fujimacjapan.com</a>
        </div>
      </div>

      <!-- Mid-Page Conversion CTA (below Spec Table) -->
      <div id="blog9-mid-cta" class="card border-0 shadow-sm mb-4" style="background: linear-gradient(135deg, #0d2b45 0%, #0f4c3a 100%); color: #ffffff; border-radius: 12px;">
        <div class="card-body p-4">
          <div class="row align-items-center">
            <div class="col-lg-7 mb-3 mb-lg-0">
              <h3 class="h5 font-weight-bold text-white mb-2">{{ __('blog_9.mid_cta_title') }}</h3>
              <p class="mb-0 small" style="color: rgba(255,255,255,0.88); line-height: 1.6;">
                {{ __('blog_9.mid_cta_sub') }}
              </p>
            </div>
            <div class="col-lg-5 d-flex flex-wrap justify-content-lg-end" style="gap: 8px;">
              <a href="https://lin.ee/K5zaQxBb"
                 target="_blank"
                 rel="noopener noreferrer"
                 class="btn btn-success btn-sm font-weight-bold px-3 py-2"
                 style="background-color: #007A33; border-color: #007A33; color: #FFFFFF;"
                 data-drd-track="contact_click"
                 data-drd-track-channel="line"
                 data-drd-track-location="blog9_mid_cta">
                <i class="fa fa-commenting mr-1"></i> {{ __('blog_9.mid_cta_line') }}
              </a>
              <a href="/products?type=fujimac"
                 class="btn btn-light btn-sm font-weight-bold px-3 py-2 text-dark"
                 data-drd-track="internal_cta"
                 data-drd-track-channel="fujimac_products_btn"
                 data-drd-track-location="blog9_mid_cta">
                <i class="fa fa-shopping-bag mr-1"></i> {{ __('blog_9.mid_cta_quote') }}
              </a>
              <a href="tel:0909089678"
                 class="btn btn-outline-light btn-sm font-weight-bold px-3 py-2"
                 data-drd-track="contact_click"
                 data-drd-track-channel="phone"
                 data-drd-track-location="blog9_mid_cta">
                <i class="fa fa-phone mr-1"></i> {{ __('blog_9.mid_cta_call') }}
              </a>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 6: DRD Advisory & Service (Full Width) -->
      <div id="sec-5" class="drd-service-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="drd-sec-heading mb-2">
              <span class="drd-sec-bar"></span>
              <h2>{{ __('blog_9.sec6_title') }}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {{ __('blog_9.sec6_desc') }}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_9.sec6_items') as $s6Item)
                <li class="col-md-6">{{ $s6Item }}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_9.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-comments-o"></i></div>
                <div class="drd-flow-label">CONSULT<br>&amp; SELECT</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-cogs"></i></div>
                <div class="drd-flow-label">INSTALL<br>&amp; TEST</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-wrench"></i></div>
                <div class="drd-flow-label">SERVICE<br>&amp; PARTS</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_9.gallery_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {{ __('blog_9.gallery_desc') }}
        </p>

        @php
          $gallery9 = __('blog_9.gallery');
        @endphp

        <div id="fujimacSlatStage" class="drd-slat-stage">
          <!-- Screen A: Overview Grid -->
          <div class="drd-slat-screen is-active" data-slat-screen="overview">
            <div class="drd-slat-grid-wrap">
              <div class="drd-gallery-grid cols-3">
                @foreach($gallery9 as $idx => $item)
                  <div class="drd-gallery-item drd-slat-card"
                       role="button"
                       tabindex="0"
                       aria-label="{{ __('blog_9.slat_aria_prefix') }}{{ $item['title'] }}"
                       data-index="{{ $idx }}"
                       data-src="/backend/img/blogs/blog_9/{{ $item['file'] }}"
                       data-badge="{{ $item['badge'] }}"
                       data-title="{{ $item['title'] }}"
                       data-desc="{{ $item['desc'] }}">
                    <div class="drd-gallery-thumb">
                      <img src="/backend/img/blogs/blog_9/{{ $item['file'] }}" alt="{{ $item['cap'] }}" loading="lazy">
                      <span class="drd-gallery-cat">{{ $item['badge'] }}</span>
                    </div>
                    <div class="drd-gallery-cap">{{ $item['cap'] }}</div>
                  </div>
                @endforeach
              </div>
            </div>
          </div>

          <!-- Screen B: Detail View -->
          <div class="drd-slat-screen is-hidden" data-slat-screen="detail" aria-hidden="true">
            <div class="drd-slat-detail">
              <div class="drd-slat-detail-media">
                <button type="button"
                        class="drd-slat-back"
                        aria-label="{{ __('blog_9.slat_back_aria') }}">
                  <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>
                <img data-slat-field="img"
                     src="/backend/img/blogs/blog_9/fujimac_40r2_main.webp"
                     width="799"
                     height="1024"
                     loading="lazy"
                     decoding="async"
                     alt="{{ __('blog_9.slat_alt') }}">
              </div>

              <div class="drd-slat-detail-body">
                <div>
                  <span data-slat-field="badge" class="drd-slat-detail-badge">Product</span>
                  <h3 data-slat-field="title" class="drd-slat-detail-title"></h3>
                  <div class="drd-slat-detail-meta">
                    <i class="fa fa-picture-o" aria-hidden="true"></i>
                    <span data-slat-field="counter">1 / 5</span>
                    <span>•</span>
                    <span>FUJIMAC – Product &amp; Service Training</span>
                  </div>
                  <p data-slat-field="desc" class="drd-slat-detail-desc"></p>
                </div>

                <div class="drd-slat-detail-actions">
                  <div class="drd-slat-nav-group">
                    <button type="button" data-slat-nav="prev" class="drd-slat-nav-btn" aria-label="{{ __('blog_9.slat_prev_aria') }}">
                      <i class="fa fa-arrow-left mr-1" aria-hidden="true"></i>{{ __('blog_9.slat_prev') }}
                    </button>
                    <button type="button" data-slat-nav="next" class="drd-slat-nav-btn" aria-label="{{ __('blog_9.slat_next_aria') }}">
                      {{ __('blog_9.slat_next') }}<i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                    </button>
                  </div>

                  <a href="/products?type=fujimac" class="drd-slat-cta-btn">
                    {{ __('blog_9.slat_cta') }} <i class="fa fa-angle-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 8: FAQ + FAQPage JSON-LD -->
      @php
        $fujimacFaqs9 = __('blog_9.faqs');
        $fujimacFaqSchema9 = [
          '@context' => 'https://schema.org',
          '@type' => 'FAQPage',
          'mainEntity' => array_map(function ($item) {
            return [
              '@type' => 'Question',
              'name' => $item['q'],
              'acceptedAnswer' => [
                '@type' => 'Answer',
                'text' => $item['a'],
              ],
            ];
          }, $fujimacFaqs9),
        ];
      @endphp

      <div id="sec-faq" class="mt-4 pt-3 border-top">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_9.faq_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {!! __('blog_9.faq_sub') !!}
        </p>

        <div class="accordion mb-4" id="blog9FaqAccordion">
          @foreach($fujimacFaqs9 as $fIdx => $faq)
            <div class="card mb-2 border rounded">
              <div class="card-header bg-light p-0" id="blog9FaqHead{{ $fIdx }}">
                <h3 class="mb-0" style="font-size: 0.96rem;">
                  <button class="btn btn-link btn-block text-left text-dark font-weight-bold py-2 px-3 {{ $fIdx > 0 ? 'collapsed' : '' }}"
                          type="button"
                          data-toggle="collapse"
                          data-target="#blog9FaqCollapse{{ $fIdx }}"
                          aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}"
                          aria-controls="blog9FaqCollapse{{ $fIdx }}"
                          style="text-decoration: none; font-size: 0.95rem; white-space: normal;">
                    <i class="fa fa-question-circle text-success mr-2" aria-hidden="true"></i>{{ $faq['q'] }}
                  </button>
                </h3>
              </div>
              <div id="blog9FaqCollapse{{ $fIdx }}"
                   class="collapse {{ $fIdx === 0 ? 'show' : '' }}"
                   aria-labelledby="blog9FaqHead{{ $fIdx }}"
                   data-parent="#blog9FaqAccordion">
                <div class="card-body py-2 px-3 text-muted" style="font-size: 0.9rem; line-height: 1.65;">
                  {{ $faq['a'] }}
                </div>
              </div>
            </div>
          @endforeach
        </div>
      </div>

      <script type="application/ld+json">{!! json_encode($fujimacFaqSchema9, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>

      @include('frontend.partials.fujimac_game_banner')

      @include('frontend.partials.blog_cta', ['ctaUrl' => '/products?type=fujimac', 'ctaLabel' => __('blog_9.cta_label')])

      <div class="drd-source-note">
        <div>
          <strong>{{ __('blog_9.src1_label') }}</strong>
          {{ __('blog_9.src1_text') }}
          <a href="https://fujimacjapan.com/" target="_blank" rel="noopener noreferrer">
            FujiMAC Air Pumps Japan (https://fujimacjapan.com/)
          </a>
        </div>
        <div>
          <strong>{{ __('blog_9.src2_label') }}</strong>
          <a href="https://web.facebook.com/share/p/1ABFaSuFHd/" target="_blank" rel="noopener noreferrer">
            {{ __('blog_9.src2_text') }}
          </a>
        </div>
      </div>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_9.timeline')
])

<script>
  (function() {
    document.querySelectorAll('.drd-yt-facade').forEach(function(btn) {
      btn.addEventListener('click', function() {
        var vid = btn.getAttribute('data-yt-id');
        var params = btn.getAttribute('data-yt-params') || 'rel=0';
        var title = btn.getAttribute('data-yt-title') || 'YouTube Video';
        if (!vid) return;
        var iframe = document.createElement('iframe');
        iframe.src = 'https://www.youtube-nocookie.com/embed/' + encodeURIComponent(vid) + '?autoplay=1&' + params;
        iframe.title = title;
        iframe.allow = 'accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share';
        iframe.referrerPolicy = 'strict-origin-when-cross-origin';
        iframe.allowFullscreen = true;
        btn.parentNode.replaceChild(iframe, btn);
      });
    });

    function fireBlog9View() {
      if (typeof window.drdTrackEvent === 'function') {
        window.drdTrackEvent('view_content', {
          content_type: 'blog',
          content_id: 'fujimac_drd',
          content_name: 'FUJIMAC Air Pump (Made in Japan)'
        });
      }
    }
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', fireBlog9View);
    } else {
      fireBlog9View();
    }

    var fired50 = false;
    var fired75 = false;
    window.addEventListener('scroll', function() {
      var docHeight = Math.max(document.documentElement.scrollHeight - window.innerHeight, 1);
      var pct = Math.round((window.scrollY / docHeight) * 100);
      if (!fired50 && pct >= 50) {
        fired50 = true;
        if (typeof window.drdTrackEvent === 'function') {
          window.drdTrackEvent('scroll_depth', { percent_scrolled: 50, content_id: 'blog_9' });
        }
      }
      if (!fired75 && pct >= 75) {
        fired75 = true;
        if (typeof window.drdTrackEvent === 'function') {
          window.drdTrackEvent('scroll_depth', { percent_scrolled: 75, content_id: 'blog_9' });
        }
      }
    }, { passive: true });
  })();
</script>
