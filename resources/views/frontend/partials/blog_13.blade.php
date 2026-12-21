{{-- บทความ #13: OVERHAUL LEAK TEST MACHINE – EP.1 — ปรับปรุงเครื่องทดสอบการรั่วซึมแรงดันลม 0–35 Bar แบบจุ่มน้ำ พร้อมออกแบบ Jig 6 ชุดสำหรับชิ้นงาน 2 รุ่น --}}
<div class="drd-article-page">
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
            <span class="drd-breadcrumb-tag">OVERHAUL / CASE STUDY</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_13.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_13.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_13.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger"
               data-src="/backend/img/blogs/blog_13/01_leak_test_frame_front.jpg"
               data-caption="{{ __('blog_13.hero_caption') }}">
            <img src="/backend/img/blogs/blog_13/01_leak_test_frame_front.jpg"
                 alt="{{ __('blog_13.hero_alt') }}">
            <span class="drd-hero-badge"><i class="fa fa-wrench mr-1"></i> 0–35 Bar Leak Test</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content (Single Column) -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_13.lead') !!}
      </p>

      <!-- Section 1 -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_13.sec1_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        {!! __('blog_13.sec1_body') !!}
      </div>

      <!-- Section 2: 4 Key Highlights -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_13.sec2_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {{ __('blog_13.sec2_desc') }}
      </p>

      @php $m13 = __('blog_13.sec2_marks'); @endphp
      <div class="drd-mark-strip cols-4">
        <div class="drd-mark-card">
          <span class="drd-mark-num">1</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 2"/>
          </svg>
          <div class="drd-mark-title">{{ $m13[0]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m13[0]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">2</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
          </svg>
          <div class="drd-mark-title">{{ $m13[1]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m13[1]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">3</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="7" height="7" rx="1"/>
            <rect x="14" y="3" width="7" height="7" rx="1"/>
            <rect x="3" y="14" width="7" height="7" rx="1"/>
            <rect x="14" y="14" width="7" height="7" rx="1"/>
          </svg>
          <div class="drd-mark-title">{{ $m13[2]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m13[2]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">4</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="17 1 21 5 17 9"/>
            <path d="M3 11V9a4 4 0 0 1 4-4h14"/>
            <polyline points="7 23 3 19 7 15"/>
            <path d="M21 13v2a4 4 0 0 1-4 4H3"/>
          </svg>
          <div class="drd-mark-title">{{ $m13[3]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m13[3]['sub'] }}</div>
        </div>
      </div>

      <!-- Sections 3 & 4 + Visual Showcase -->
      <div class="row align-items-start mb-4">
        <div class="col-md-5">
          <div id="sec-3" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_13.sec3_title') }}</h2>
          </div>
          <div class="drd-sec-body">
            {!! __('blog_13.sec3_body') !!}
          </div>

          <div id="sec-4" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_13.sec4_title') }}</h2>
          </div>
          <div class="drd-sec-body mb-md-0">
            {!! __('blog_13.sec4_body') !!}
          </div>
        </div>

        <div class="col-md-7">
          <div class="row">
            <div class="col-sm-6 mb-3 mb-sm-0">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_13/02_leak_test_accumulator_side.jpg"
                   data-caption="{{ __('blog_13.vis1_caption') }}">
                <img src="/backend/img/blogs/blog_13/02_leak_test_accumulator_side.jpg"
                     alt="Accumulator Tank and Jig Frame">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_13.vis1_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_13/06_leak_test_plc_cabinet.jpg"
                   data-caption="{{ __('blog_13.vis2_caption') }}">
                <img src="/backend/img/blogs/blog_13/06_leak_test_plc_cabinet.jpg"
                     alt="Leak Test Machine PLC Control Cabinet">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_13.vis2_bar') }}</span>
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
              <h2>{{ __('blog_13.sec5_title') }}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {{ __('blog_13.sec5_desc') }}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_13.sec5_items') as $sItem)
                <li class="col-md-6">{{ $sItem }}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_13.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-cube"></i></div>
                <div class="drd-flow-label">JIG &amp; CAD<br>DESIGN</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-wrench"></i></div>
                <div class="drd-flow-label">MACHINE<br>OVERHAUL</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-bolt"></i></div>
                <div class="drd-flow-label">PLC &amp;<br>WIRING</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Gallery with Six-Slat Top-Down Turn-In -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_13.gallery_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {!! __('blog_13.gallery_desc') !!}
        </p>

        @php
          $gallery13 = __('blog_13.gallery');
        @endphp

        <div id="leakTestSlatStage" class="drd-slat-stage">
          <!-- Screen A: Overview Grid + Filter Tabs -->
          <div class="drd-slat-screen is-active" data-slat-screen="overview">
            <div class="drd-slat-grid-wrap">
              <div class="drd-gallery-tabs" role="tablist">
                <button type="button" class="drd-tab-btn active" data-filter="all">{{ __('blog_13.tab_all') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="jig">{{ __('blog_13.tab_jig') }}</button>
                <button type="button" class="drd-tab-btn" data-filter="plc">{{ __('blog_13.tab_plc') }}</button>
              </div>

              <div class="drd-gallery-grid cols-3">
                @foreach($gallery13 as $idx => $item)
                  <div class="drd-gallery-item drd-slat-card"
                       role="button"
                       tabindex="0"
                       aria-label="{{ __('blog_13.slat_aria_prefix') }}{{ $item['title'] }}"
                       data-index="{{ $idx }}"
                       data-category="{{ $item['cat'] }}"
                       data-src="/backend/img/blogs/blog_13/{{ $item['file'] }}"
                       data-badge="{{ $item['badge'] }}"
                       data-title="{{ $item['title'] }}"
                       data-desc="{{ $item['desc'] }}">
                    <div class="drd-gallery-thumb">
                      <img src="/backend/img/blogs/blog_13/{{ $item['file'] }}" alt="{{ $item['cap'] }}" loading="lazy">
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
                        aria-label="{{ __('blog_13.slat_back_aria') }}">
                  <i class="fa fa-chevron-left" aria-hidden="true"></i>
                </button>
                <img data-slat-field="img"
                     src="/backend/img/blogs/blog_13/01_leak_test_frame_front.jpg"
                     alt="OVERHAUL LEAK TEST MACHINE – EP.1">
              </div>

              <div class="drd-slat-detail-body">
                <div>
                  <span data-slat-field="badge" class="drd-slat-detail-badge">Frame &amp; Jig</span>
                  <h3 data-slat-field="title" class="drd-slat-detail-title"></h3>
                  <div class="drd-slat-detail-meta">
                    <i class="fa fa-picture-o" aria-hidden="true"></i>
                    <span data-slat-field="counter">1 / 6</span>
                    <span>•</span>
                    <span>OVERHAUL LEAK TEST MACHINE – EP.1</span>
                  </div>
                  <p data-slat-field="desc" class="drd-slat-detail-desc"></p>
                </div>

                <div class="drd-slat-detail-actions">
                  <div class="drd-slat-nav-group">
                    <button type="button" data-slat-nav="prev" class="drd-slat-nav-btn" aria-label="{{ __('blog_13.slat_prev_aria') }}">
                      <i class="fa fa-arrow-left mr-1" aria-hidden="true"></i>{{ __('blog_13.slat_prev') }}
                    </button>
                    <button type="button" data-slat-nav="next" class="drd-slat-nav-btn" aria-label="{{ __('blog_13.slat_next_aria') }}">
                      {{ __('blog_13.slat_next') }}<i class="fa fa-arrow-right ml-1" aria-hidden="true"></i>
                    </button>
                  </div>

                  <a href="/contact" class="drd-slat-cta-btn">
                    {{ __('blog_13.slat_cta') }} <i class="fa fa-angle-right" aria-hidden="true"></i>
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
        {{ __('blog_13.source_prefix') }}
        <a href="https://web.facebook.com/share/p/1DmW9PWVwd/" target="_blank" rel="noopener noreferrer">
          {{ __('blog_13.source_link_text') }}
        </a>
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_13.timeline')
])
