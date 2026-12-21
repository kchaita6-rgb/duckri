{{-- บทความ #14: Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation — การประยุกต์ใช้หมุดล็อกลมเพื่อเคลื่อนย้ายและยึดตำแหน่งฐานหุ่นยนต์ Cobot อย่างแม่นยำ --}}
<style>
  .drd-blog14-page .drd-hero {
    overflow: visible;
    z-index: 3;
  }
  .drd-blog14-page .drd-hero-media {
    background: transparent;
    border: none;
    box-shadow: none;
    padding: 0;
    border-radius: 0;
    max-width: 250px;
    margin: 0 auto;
  }
  .drd-blog14-page .drd-hero-media img {
    border-radius: 0;
    object-fit: contain;
    max-height: none;
    width: 100%;
    height: auto;
  }
  @media (min-width: 992px) {
    .drd-blog14-page .drd-hero .row {
      position: relative;
    }
    .drd-blog14-page .drd-hero .col-lg-5 {
      position: static;
    }
    .drd-blog14-page .drd-hero-media {
      position: absolute;
      top: -1.75rem;
      right: 1.5rem;
      width: 270px;
      max-width: none;
      margin: 0;
      z-index: 5;
    }
    .drd-blog14-page .drd-lead,
    .drd-blog14-page #sec-1,
    .drd-blog14-page #sec-1 + .drd-sec-body {
      max-width: calc(100% - 310px);
    }
  }
</style>

<div class="drd-article-page drd-blog14-page">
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
            <span class="drd-breadcrumb-tag">COBOT &amp; AUTOMATION SOLUTION</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_14.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_14.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_14.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger"
               data-src="/backend/img/blogs/blog_14/01_cobot_mobile_base-rbg.png"
               data-caption="{{ __('blog_14.hero_caption') }}">
            <img src="/backend/img/blogs/blog_14/01_cobot_mobile_base-rbg.png"
                 alt="{{ __('blog_14.hero_alt') }}">
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content (Single Column) -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_14.lead') !!}
      </p>

      <!-- Section 1 -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_14.sec1_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        {!! __('blog_14.sec1_body') !!}
      </div>

      <!-- Section 2: 3 Key Highlights -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_14.sec2_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {!! __('blog_14.sec2_desc') !!}
      </p>

      @php $m14 = __('blog_14.sec2_marks'); @endphp
      <div class="drd-mark-strip cols-3">
        <div class="drd-mark-card">
          <span class="drd-mark-num">1</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="11" width="18" height="6" rx="2"/>
            <circle cx="7.5" cy="19" r="1.5"/>
            <circle cx="16.5" cy="19" r="1.5"/>
            <path d="M12 11V6l3-2"/>
          </svg>
          <div class="drd-mark-title">{{ $m14[0]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m14[0]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">2</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <circle cx="12" cy="12" r="3"/>
            <path d="M12 3v3M12 18v3M3 12h3M18 12h3"/>
          </svg>
          <div class="drd-mark-title">{{ $m14[1]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m14[1]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">3</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="5" y="11" width="14" height="10" rx="2"/>
            <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
            <circle cx="12" cy="16" r="1"/>
          </svg>
          <div class="drd-mark-title">{{ $m14[2]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m14[2]['sub'] }}</div>
        </div>
      </div>

      <!-- Sections 3 & 4 + Visual Showcase -->
      <div class="row align-items-start mb-4">
        <div class="col-md-5">
          <div id="sec-3" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_14.sec3_title') }}</h2>
          </div>
          <div class="drd-sec-body">
            {!! __('blog_14.sec3_body') !!}
          </div>

          <div id="sec-4" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_14.sec4_title') }}</h2>
          </div>
          <div class="drd-sec-body mb-md-0">
            {!! __('blog_14.sec4_body') !!}
          </div>
        </div>

        <div class="col-md-7">
          <div class="row">
            <div class="col-sm-6 mb-3 mb-sm-0">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_14/02_cobot_inspection_table.jpg"
                   data-caption="{{ __('blog_14.vis1_caption') }}">
                <img src="/backend/img/blogs/blog_14/02_cobot_inspection_table.jpg"
                     alt="{{ __('blog_14.vis1_alt') }}">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_14.vis1_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_14/03_qlock_pneumatic_units.jpg"
                   data-caption="{{ __('blog_14.vis2_caption') }}">
                <img src="/backend/img/blogs/blog_14/03_qlock_pneumatic_units.jpg"
                     alt="{{ __('blog_14.vis2_alt') }}">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_14.vis2_bar') }}</span>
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
              <h2>{{ __('blog_14.sec5_title') }}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {{ __('blog_14.sec5_desc') }}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_14.sec5_items') as $sItem)
                <li class="col-md-6">{{ $sItem }}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_14.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-arrows"></i></div>
                <div class="drd-flow-label">MOVE<br>COBOT BASE</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-crosshairs"></i></div>
                <div class="drd-flow-label">Q-LOCK<br>POSITION</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-lock"></i></div>
                <div class="drd-flow-label">LOCK &amp;<br>OPERATE</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Gallery with Six-Slat Top-Down Turn-In -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_14.gallery_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {{ __('blog_14.gallery_desc') }}
        </p>

        @php
          $gallery14 = __('blog_14.gallery');
        @endphp

        <div id="qlockSlatStage" class="drd-slat-stage">
          <!-- Screen A: Overview Grid + Filter Tabs -->
          <div class="drd-slat-screen is-active" data-slat-screen="overview">
            <div class="drd-slat-grid-wrap">
              <div class="drd-gallery-tabs" role="tablist">
                <button type="button" class="drd-tab-btn active" data-filter="all">{{ __('blog_14.tab_all') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="cobot">{{ __('blog_14.tab_cobot') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="qlock">{{ __('blog_14.tab_qlock') }}</button>
              </div>

              <div class="drd-gallery-grid cols-2">
                @foreach($gallery14 as $idx => $item)
                  <div class="drd-gallery-item drd-slat-card"
                       role="button"
                       tabindex="0"
                       aria-label="{{ __('blog_14.slat_aria_prefix') }}{{ $item['title'] }}"
                       data-index="{{ $idx }}"
                       data-category="{{ $item['cat'] }}"
                       data-src="/backend/img/blogs/blog_14/{{ $item['file'] }}"
                       data-badge="{{ $item['badge'] }}"
                       data-title="{{ $item['title'] }}"
                       data-desc="{{ $item['desc'] }}">
                    <div class="drd-gallery-thumb">
                      <img src="/backend/img/blogs/blog_14/{{ $item['file'] }}" alt="{{ $item['cap'] }}" loading="lazy">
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
                        aria-label="{{ __('blog_14.slat_back_aria') }}">
                  <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>
                <img data-slat-field="img"
                     src="/backend/img/blogs/blog_14/01_cobot_mobile_base.jpg"
                     alt="{{ __('blog_14.hero_alt') }}">
              </div>

              <div class="drd-slat-detail-body">
                <div>
                  <span data-slat-field="badge" class="drd-slat-detail-badge">Mobile Base</span>
                  <h3 data-slat-field="title" class="drd-slat-detail-title"></h3>
                  <div class="drd-slat-detail-meta">
                    <i class="fa fa-picture-o" aria-hidden="true"></i>
                    <span data-slat-field="counter">1 / 4</span>
                    <span>•</span>
                    <span>Q-Lock &amp; Mobile Cobot Automation</span>
                  </div>
                  <p data-slat-field="desc" class="drd-slat-detail-desc"></p>
                </div>

                <div class="drd-slat-detail-actions">
                  <div class="drd-slat-nav-group">
                    <button type="button" data-slat-nav="prev" class="drd-slat-nav-btn" aria-label="{{ __('blog_14.slat_prev_aria') }}">
                      <i class="fa fa-arrow-left mr-1" aria-hidden="true"></i>{{ __('blog_14.slat_prev') }}
                    </button>
                    <button type="button" data-slat-nav="next" class="drd-slat-nav-btn" aria-label="{{ __('blog_14.slat_next_aria') }}">
                      {{ __('blog_14.slat_next') }}<i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                    </button>
                  </div>

                  <a href="/contact" class="drd-slat-cta-btn">
                    {{ __('blog_14.slat_cta') }} <i class="fa fa-angle-right" aria-hidden="true"></i>
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      @include('frontend.partials.blog_cta')

      <p class="drd-source-note">
        {{ __('blog_14.source_prefix') }}
        <a href="https://www.facebook.com/share/p/1MzMptHx3W/" target="_blank" rel="noopener noreferrer">
          {{ __('blog_14.source_link_text') }}
        </a>
        {{ __('blog_14.source_extra') }}
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_14.timeline')
])
