{{-- บทความ #12: RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นสำหรับเครื่อง CNC — งานประกอบ เดินสายไฟ และเขียนโปรแกรม PLC ควบคุมปั๊มคู่ 750W --}}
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
            <span class="drd-breadcrumb-tag">AUTOMATION / CASE STUDY</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_12.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_12.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_12.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger"
               data-src="/backend/img/blogs/blog_12/01_return_tank_front.jpg"
               data-caption="{{ __('blog_12.hero_caption') }}">
            <img src="/backend/img/blogs/blog_12/01_return_tank_front.jpg"
                 alt="{{ __('blog_12.hero_alt') }}">
            <span class="drd-hero-badge"><i class="fa fa-tint mr-1"></i> CNC Coolant System</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content (Single Column) -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_12.lead') !!}
      </p>

      <!-- Section 1 -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_12.sec1_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        {!! __('blog_12.sec1_body') !!}
      </div>

      <!-- Section 2: 4 Core System Components -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_12.sec2_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {{ __('blog_12.sec2_desc') }}
      </p>

      @php $m12 = __('blog_12.sec2_marks'); @endphp
      <div class="drd-mark-strip cols-4">
        <div class="drd-mark-card">
          <span class="drd-mark-num">1</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M12 7v5l3 3"/>
          </svg>
          <div class="drd-mark-title">{{ $m12[0]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m12[0]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">2</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="17 1 21 5 17 9"/>
            <path d="M3 11V9a4 4 0 0 1 4-4h14"/>
            <polyline points="7 23 3 19 7 15"/>
            <path d="M21 13v2a4 4 0 0 1-4 4H3"/>
          </svg>
          <div class="drd-mark-title">{{ $m12[1]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m12[1]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">3</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2.69l5.66 5.66a8 8 0 1 1-11.31 0z"/>
          </svg>
          <div class="drd-mark-title">{{ $m12[2]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m12[2]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">4</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="4" y="4" width="16" height="16" rx="2"/>
            <rect x="9" y="9" width="6" height="6"/>
            <line x1="9" y1="1" x2="9" y2="4"/>
            <line x1="15" y1="1" x2="15" y2="4"/>
            <line x1="9" y1="20" x2="9" y2="23"/>
            <line x1="15" y1="20" x2="15" y2="23"/>
          </svg>
          <div class="drd-mark-title">{{ $m12[3]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m12[3]['sub'] }}</div>
        </div>
      </div>

      <!-- Sections 3 & 4 + Visual Showcase -->
      <div class="row align-items-start mb-4">
        <div class="col-md-5">
          <div id="sec-3" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_12.sec3_title') }}</h2>
          </div>
          <div class="drd-sec-body">
            {!! __('blog_12.sec3_body') !!}
          </div>

          <div id="sec-4" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_12.sec4_title') }}</h2>
          </div>
          <div class="drd-sec-body mb-md-0">
            {!! __('blog_12.sec4_body') !!}
          </div>
        </div>

        <div class="col-md-7">
          <div class="row">
            <div class="col-sm-6 mb-3 mb-sm-0">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_12/03_return_tank_level_sensor.jpg"
                   data-caption="{{ __('blog_12.vis1_caption') }}">
                <img src="/backend/img/blogs/blog_12/03_return_tank_level_sensor.jpg"
                     alt="Return Tank Pumps and Level Sensor">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_12.vis1_bar') }}</span>
                  <i class="fa fa-search-plus"></i>
                </div>
              </div>
            </div>
            <div class="col-sm-6">
              <div class="drd-visual-card drd-lightbox-trigger h-100"
                   data-src="/backend/img/blogs/blog_12/07_control_box_wired_inside.jpg"
                   data-caption="{{ __('blog_12.vis2_caption') }}">
                <img src="/backend/img/blogs/blog_12/07_control_box_wired_inside.jpg"
                     alt="Return Tank Control Box Wiring">
                <div class="drd-visual-caption">
                  <span>{{ __('blog_12.vis2_bar') }}</span>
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
              <h2>{{ __('blog_12.sec5_title') }}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {{ __('blog_12.sec5_desc') }}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_12.sec5_items') as $sItem)
                <li class="col-md-6">{{ $sItem }}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_12.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-wrench"></i></div>
                <div class="drd-flow-label">MACHINE<br>ASSEMBLY</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-bolt"></i></div>
                <div class="drd-flow-label">ELECTRICAL<br>WIRING</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-code"></i></div>
                <div class="drd-flow-label">PLC<br>PROGRAMMING</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_12.gallery_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {{ __('blog_12.gallery_desc') }}
        </p>

        <div class="drd-gallery-tabs" role="tablist">
          <button type="button" class="drd-tab-btn active" data-filter="all">{{ __('blog_12.tab_all') }}</button>
          <button type="button" class="drd-tab-btn" data-filter="tank">{{ __('blog_12.tab_tank') }}</button>
          <button type="button" class="drd-tab-btn" data-filter="control">{{ __('blog_12.tab_control') }}</button>
        </div>

        <div class="drd-gallery-grid cols-3">
          @php
            $gallery12 = __('blog_12.gallery');
          @endphp

          @foreach($gallery12 as $item)
            <div class="drd-gallery-item drd-lightbox-trigger"
                 data-category="{{ $item['cat'] }}"
                 data-src="/backend/img/blogs/blog_12/{{ $item['file'] }}"
                 data-caption="{{ $item['cap'] }}">
              <div class="drd-gallery-thumb">
                <img src="/backend/img/blogs/blog_12/{{ $item['file'] }}" alt="{{ $item['cap'] }}" loading="lazy">
                <span class="drd-gallery-cat">{{ $item['badge'] }}</span>
              </div>
              <div class="drd-gallery-cap">{{ $item['cap'] }}</div>
            </div>
          @endforeach
        </div>
      </div>

      @include('frontend.partials.fujimac_game_banner')

      @include('frontend.partials.blog_cta')

      <p class="drd-source-note">
        {{ __('blog_12.source_prefix') }}
        <a href="https://web.facebook.com/share/p/1JbdaVABdv/" target="_blank" rel="noopener noreferrer">
          {{ __('blog_12.source_link_text') }}
        </a>
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_12.timeline')
])
