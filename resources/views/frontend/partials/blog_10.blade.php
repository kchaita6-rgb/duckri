{{-- บทความ #10: BODY MARKING MACHINE – EP.1 — เครื่องพิมพ์รหัส Dot Matrix พร้อม Vision Inspection และระบบ Data Logging เพื่อการตรวจสอบย้อนกลับ --}}
<style>
  .drd-blog10-page .drd-hero {
    overflow: visible;
    z-index: 3;
  }
  .drd-blog10-page .drd-hero-media {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
    border-radius: 0;
    max-width: 250px;
    margin: 0 auto;
  }
  .drd-blog10-page .drd-hero-media img {
    border-radius: 0;
    object-fit: contain;
    max-height: none;
    width: 100%;
    height: auto;
  }
  @media (min-width: 992px) {
    .drd-blog10-page .drd-hero .row {
      position: relative;
    }
    .drd-blog10-page .drd-hero .col-lg-5 {
      position: static;
    }
    .drd-blog10-page .drd-hero-media {
      position: absolute;
      top: -1.75rem;
      right: 1.5rem;
      width: 270px;
      max-width: none;
      margin: 0;
      z-index: 5;
    }
    .drd-blog10-page .drd-lead,
    .drd-blog10-page #sec-1,
    .drd-blog10-page #sec-1 + .drd-sec-body {
      max-width: calc(100% - 310px);
    }
  }
</style>

<div class="drd-article-page drd-blog10-page">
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
            <span class="drd-breadcrumb-tag">AUTOMATION / CASE STUDY</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_10.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_10.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_10.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger"
               data-src="/backend/img/blogs/blog_10/01_cad_isometric_left-rbg.png"
               data-caption="{{ __('blog_10.hero_caption') }}">
            <img src="/backend/img/blogs/blog_10/01_cad_isometric_left-rbg.png"
                 alt="{{ __('blog_10.hero_alt') }}">
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content (Single Column) -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_10.lead') !!}
      </p>

      <!-- Section 1 -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_10.sec1_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        {!! __('blog_10.sec1_body') !!}
      </div>

      <!-- Section 2 -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_10.sec2_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {{ __('blog_10.sec2_desc') }}
      </p>

      @php $m10 = __('blog_10.marks'); @endphp
      <div class="drd-mark-strip">
        <div class="drd-mark-card">
          <span class="drd-mark-num">1</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
            <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
            <line x1="12" y1="22.08" x2="12" y2="12"/>
          </svg>
          <div class="drd-mark-title">{{ $m10[0]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m10[0]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">2</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/>
            <line x1="16" y1="2" x2="16" y2="6"/>
            <line x1="8" y1="2" x2="8" y2="6"/>
            <line x1="3" y1="10" x2="21" y2="10"/>
          </svg>
          <div class="drd-mark-title">{{ $m10[1]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m10[1]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">3</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M3 5v14M7 5v14M11 5v14M15 5v14M19 5v14M21 5v14"/>
          </svg>
          <div class="drd-mark-title">{{ $m10[2]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m10[2]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">4</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polygon points="12 2 2 7 12 12 22 7 12 2"/>
            <polyline points="2 17 12 22 22 17"/>
            <polyline points="2 12 12 17 22 12"/>
          </svg>
          <div class="drd-mark-title">{{ $m10[3]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m10[3]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">5</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <polyline points="12 7 12 12 15.5 14"/>
          </svg>
          <div class="drd-mark-title">{{ $m10[4]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m10[4]['sub'] }}</div>
        </div>
      </div>

      <!-- Sections 3 & 4 + Visual Showcase -->
      <div class="row align-items-start mb-4">
        <div class="col-md-5">
          <div id="sec-3" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_10.sec3_title') }}</h2>
          </div>
          <div class="drd-sec-body">
            {!! __('blog_10.sec3_body') !!}
          </div>

          <div id="sec-4" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_10.sec4_title') }}</h2>
          </div>
          <div class="drd-sec-body mb-md-0">
            {!! __('blog_10.sec4_body') !!}
          </div>
        </div>

        <div class="col-md-7">
          <div class="row">
            <div class="col-sm-6 mb-3 mb-sm-0">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_10/04_cad_side.jpg"
                   data-caption="{{ __('blog_10.vis1_caption') }}">
                <img src="/backend/img/blogs/blog_10/04_cad_side.jpg"
                     alt="3D CAD Side View of Body Marking Machine">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_10.vis1_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_10/12_control_panel_plc.jpg"
                   data-caption="{{ __('blog_10.vis2_caption') }}">
                <img src="/backend/img/blogs/blog_10/12_control_panel_plc.jpg"
                     alt="Mitsubishi PLC Control Panel">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_10.vis2_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 5: DRD Services & Flow Diagram (Full Width) -->
      <div id="sec-5" class="drd-service-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="drd-sec-heading mb-2">
              <span class="drd-sec-bar"></span>
              <h2>{{ __('blog_10.sec5_title') }}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {{ __('blog_10.sec5_desc') }}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_10.sec5_items') as $sItem)
                <li class="col-md-6">{{ $sItem }}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_10.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-crosshairs"></i></div>
                <div class="drd-flow-label">MARKING</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-eye"></i></div>
                <div class="drd-flow-label">VISION<br>INSPECTION</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-database"></i></div>
                <div class="drd-flow-label">DATA<br>LOGGING</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Facebook Post Engineering Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_10.gallery_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {!! __('blog_10.gallery_desc') !!}
        </p>

        @php
          $galleryItems = __('blog_10.gallery');
        @endphp

        <div id="bodyMarkingSlatStage" class="drd-slat-stage">
          <!-- Screen A: Overview Grid + Filter Tabs -->
          <div class="drd-slat-screen is-active" data-slat-screen="overview">
            <div class="drd-slat-grid-wrap">
              <div class="drd-gallery-tabs" role="tablist">
                <button type="button" class="drd-tab-btn active" data-filter="all">{{ __('blog_10.tab_all') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="cad">{{ __('blog_10.tab_cad') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="parts">{{ __('blog_10.tab_parts') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="plc">{{ __('blog_10.tab_plc') }}</button>
              </div>

              <div class="drd-gallery-grid">
                @foreach($galleryItems as $idx => $item)
                  <div class="drd-gallery-item drd-slat-card"
                       role="button"
                       tabindex="0"
                       aria-label="{{ __('blog_10.slat_aria_prefix') }}{{ $item['title'] }}"
                       data-index="{{ $idx }}"
                       data-category="{{ $item['cat'] }}"
                       data-src="/backend/img/blogs/blog_10/{{ $item['file'] }}"
                       data-badge="{{ $item['badge'] }}"
                       data-title="{{ $item['title'] }}"
                       data-desc="{{ $item['desc'] }}">
                    <div class="drd-gallery-thumb">
                      <img src="/backend/img/blogs/blog_10/{{ $item['file'] }}" alt="{{ $item['cap'] }}" loading="lazy">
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
                        aria-label="{{ __('blog_10.slat_back_aria') }}">
                  <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>
                <img data-slat-field="img"
                     src="/backend/img/blogs/blog_10/01_cad_isometric_left.jpg"
                     alt="{{ __('blog_10.slat_img_alt') }}">
              </div>

              <div class="drd-slat-detail-body">
                <div>
                  <span data-slat-field="badge" class="drd-slat-detail-badge">3D CAD</span>
                  <h3 data-slat-field="title" class="drd-slat-detail-title"></h3>
                  <div class="drd-slat-detail-meta">
                    <i class="fa fa-picture-o" aria-hidden="true"></i>
                    <span data-slat-field="counter">1 / 12</span>
                    <span>•</span>
                    <span>BODY MARKING MACHINE – EP.1</span>
                  </div>
                  <p data-slat-field="desc" class="drd-slat-detail-desc"></p>
                </div>

                <div class="drd-slat-detail-actions">
                  <div class="drd-slat-nav-group">
                    <button type="button" data-slat-nav="prev" class="drd-slat-nav-btn" aria-label="{{ __('blog_10.slat_prev_aria') }}">
                      <i class="fa fa-arrow-left mr-1" aria-hidden="true"></i>{{ __('blog_10.slat_prev') }}
                    </button>
                    <button type="button" data-slat-nav="next" class="drd-slat-nav-btn" aria-label="{{ __('blog_10.slat_next_aria') }}">
                      {{ __('blog_10.slat_next') }}<i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                    </button>
                  </div>

                  <a href="/contact" class="drd-slat-cta-btn">
                    {{ __('blog_10.slat_cta') }} <i class="fa fa-angle-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @include('frontend.partials.fujimac_game_banner')

      @include('frontend.partials.blog_cta')

      <p class="drd-source-note">
        {{ __('blog_10.source_prefix') }}
        <a href="https://web.facebook.com/share/p/1Ckkh5tfxR/" target="_blank" rel="noopener noreferrer">
          {{ __('blog_10.source_link_text') }}
        </a>
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_10.timeline')
])
