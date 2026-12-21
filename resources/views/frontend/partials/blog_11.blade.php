{{-- บทความ #11: ชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series — กรณีศึกษาชุดฝึก MITSUBISHI FA Training (Basic Ladder, Analog I/O และ Digital I/O Sink/Source) --}}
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
            <span class="drd-breadcrumb-tag">PLC TRAINING KIT / CASE STUDY</span>
          </nav>

          <h1 class="drd-hero-title">{{ __('blog_11.title') }}</h1>
          <p class="drd-hero-subtitle">
            {{ __('blog_11.subtitle') }}
          </p>

          <div class="drd-hero-meta">
            <span class="drd-hero-meta-item">
              <i class="fa fa-calendar-o"></i> {{ __('blog_11.date') }}
            </span>
            <span class="drd-hero-meta-divider">|</span>
            <span class="drd-hero-meta-item">
              <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
            </span>
          </div>
        </div>

        <div class="col-lg-5">
          <div class="drd-hero-media drd-lightbox-trigger"
               data-src="/backend/img/blogs/blog_11/01_iq_r_kit_closeup.jpg"
               data-caption="{{ __('blog_11.hero_caption') }}">
            <img src="/backend/img/blogs/blog_11/01_iq_r_kit_closeup.jpg"
                 alt="{{ __('blog_11.hero_alt') }}">
            <span class="drd-hero-badge"><i class="fa fa-microchip mr-1"></i> MELSEC iQ-R Series</span>
          </div>
        </div>
      </div>
    </div>
  </header>

  <!-- Main Content (Single Column) -->
  <section class="drd-main-section">
    <div class="container">
      <p class="drd-lead">
        {!! __('blog_11.lead') !!}
      </p>

      <!-- Section 1 -->
      <div id="sec-1" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_11.sec1_title') }}</h2>
      </div>
      <div class="drd-sec-body">
        {!! __('blog_11.sec1_body') !!}
      </div>

      <!-- Section 2: 2-Level Curriculum -->
      <div id="sec-2" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_11.sec2_title') }}</h2>
      </div>
      <div class="drd-mark-strip cols-2">
        @foreach(__('blog_11.sec2_cards') as $card)
        <div class="drd-mark-card text-left align-items-start" style="padding: 1.25rem 1.15rem;">
          <span class="drd-mark-num">{{ $card['num'] }}</span>
          <div class="drd-mark-title" style="font-size: 1rem; margin-top: 0.45rem;">{{ $card['title'] }}</div>
          <div class="drd-mark-sub" style="font-size: 0.86rem; text-align: left;">
            {{ $card['sub'] }}
          </div>
        </div>
        @endforeach
      </div>

      <!-- Section 3: 4 Key Hardware Features -->
      <div id="sec-3" class="drd-sec-heading">
        <span class="drd-sec-bar"></span>
        <h2>{{ __('blog_11.sec3_title') }}</h2>
      </div>
      <p class="drd-sec-body mb-3">
        {{ __('blog_11.sec3_desc') }}
      </p>

      @php $m11 = __('blog_11.sec3_marks'); @endphp
      <div class="drd-mark-strip cols-4">
        <div class="drd-mark-card">
          <span class="drd-mark-num">1</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="3" y="3" width="18" height="18" rx="2"/>
            <circle cx="8.5" cy="8.5" r="1.5"/>
            <circle cx="15.5" cy="8.5" r="1.5"/>
            <path d="M8 15h8"/>
          </svg>
          <div class="drd-mark-title">{{ $m11[0]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m11[0]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">2</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M2 12h4l3-7 4 14 3-7h6"/>
          </svg>
          <div class="drd-mark-title">{{ $m11[1]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m11[1]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">3</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M16 3h5v5M4 20L21 3M21 16v5h-5M15 15l6 6M4 4l5 5"/>
          </svg>
          <div class="drd-mark-title">{{ $m11[2]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m11[2]['sub'] }}</div>
        </div>

        <div class="drd-mark-card">
          <span class="drd-mark-num">4</span>
          <svg class="drd-mark-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <rect x="2" y="7" width="20" height="14" rx="2"/>
            <path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/>
          </svg>
          <div class="drd-mark-title">{{ $m11[3]['title'] }}</div>
          <div class="drd-mark-sub">{{ $m11[3]['sub'] }}</div>
        </div>
      </div>

      <!-- Section 4 + Visual Showcase -->
      <div class="row align-items-center mb-4">
        <div class="col-md-6">
          <div id="sec-4" class="drd-sec-heading">
            <span class="drd-sec-bar"></span>
            <h2>{{ __('blog_11.sec4_title') }}</h2>
          </div>
          <div class="drd-sec-body mb-md-0">
            {!! __('blog_11.sec4_body') !!}
          </div>
        </div>

        <div class="col-md-6">
          <div class="drd-visual-card drd-lightbox-trigger"
               data-src="/backend/img/blogs/blog_11/03_iq_r_kits_facing_rows.jpg"
               data-caption="{{ __('blog_11.sec4_caption') }}">
            <img src="/backend/img/blogs/blog_11/03_iq_r_kits_facing_rows.jpg"
                 alt="{{ __('blog_11.sec4_alt') }}">
            <div class="drd-visual-caption">
              <span>{{ __('blog_11.sec4_caption_bar') }}</span>
              <i class="fa fa-search-plus"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Section 5: DRD Services (Full Width) -->
      <div id="sec-5" class="drd-service-card mb-4">
        <div class="row align-items-center">
          <div class="col-lg-7 mb-3 mb-lg-0">
            <div class="drd-sec-heading mb-2">
              <span class="drd-sec-bar"></span>
              <h2>{{ __('blog_11.sec5_title') }}</h2>
            </div>
            <p class="small text-muted mb-3" style="line-height: 1.65;">
              {{ __('blog_11.sec5_desc') }}
            </p>
            <ul class="drd-service-list row">
              @foreach(__('blog_11.sec5_items') as $sItem)
                <li class="col-md-6">{{ $sItem }}</li>
              @endforeach
            </ul>
          </div>
          <div class="col-lg-5">
            <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_11.flow_aria') }}">
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-pencil-square-o"></i></div>
                <div class="drd-flow-label">DESIGN<br>CURRICULUM</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-sliders"></i></div>
                <div class="drd-flow-label">WIRING &amp;<br>PLC RACK</div>
              </div>
              <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
              <div class="drd-flow-step">
                <div class="drd-flow-circle"><i class="fa fa-graduation-cap"></i></div>
                <div class="drd-flow-label">TRAINING<br>READY</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Full-Width Gallery -->
      <div id="sec-gallery" class="drd-gallery-section">
        <div class="drd-sec-heading">
          <span class="drd-sec-bar"></span>
          <h2>{{ __('blog_11.gallery_title') }}</h2>
        </div>
        <p class="drd-sec-body mb-3">
          {{ __('blog_11.gallery_desc') }}
        </p>

        <div class="drd-gallery-grid">
          @php
            $gallery11 = __('blog_11.gallery');
          @endphp

          @foreach($gallery11 as $item)
            <div class="drd-gallery-item drd-lightbox-trigger"
                 data-src="/backend/img/blogs/blog_11/{{ $item['file'] }}"
                 data-caption="{{ $item['cap'] }}">
              <div class="drd-gallery-thumb">
                <img src="/backend/img/blogs/blog_11/{{ $item['file'] }}" alt="{{ $item['cap'] }}" loading="lazy">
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
        {{ __('blog_11.source_prefix') }}
        <a href="https://web.facebook.com/share/p/1EN24HSt5E/" target="_blank" rel="noopener noreferrer">
          {{ __('blog_11.source_link_text') }}
        </a>
      </p>
    </div>
  </section>
</div>

@include('frontend.partials.section_timeline', [
  'sections' => __('blog_11.timeline')
])
