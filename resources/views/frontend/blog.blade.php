{{-- หน้ารายละเอียดบทความ (Blog Detail) — รองรับทั้งบทความออกแบบพิเศษ (blog_9–blog_19 ที่ include จาก partials/) และบทความทั่วไปจากฐานข้อมูล พร้อม SEO Meta และ JSON-LD Schema --}}
@php
  $blogId = isset($myContent['id']) ? (int)$myContent['id'] : 0;
  $blogTitleLoc = $myContent['title'] ?? __('blog_ui.article.default_title');
  $blogDescLoc = $myContent['description'] ?? '';
  $blogSeoTitle = $blogTitleLoc . ' | Duck Riders';
  $blogSeoDesc = !empty($blogDescLoc)
    ? \Illuminate\Support\Str::limit(trim(strip_tags($blogDescLoc)), 160)
    : __('blog_ui.article.default_desc');
  $blogSlug = ($blogId === 9) ? 'fujimac_drd' : (($blogId === 15) ? 'ElectricActuator' : $blogId);
  $blogCanonical = 'https://www.duckriders.co.th/blog/' . $blogSlug;
  $blogOgImage = 'https://www.duckriders.co.th/frontend/img/bg_title.webp';

  if ($blogId === 9) {
    $blogSeoTitle = __('blog_ui.article.blog9_seo_title');
    $blogSeoDesc = __('blog_ui.article.blog9_seo_desc');
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_9/01_fujimac_pumps_boxes-rbg.webp';
  } elseif ($blogId === 15) {
    $blogSeoTitle = __('blog_ui.article.blog15_seo_title');
    $blogSeoDesc = __('blog_ui.article.blog15_seo_desc');
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_15/01_toyo_gth8-rbg.png';
  } elseif ($blogId === 16) {
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg';
  } elseif ($blogId === 17) {
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_17/04_fixture_front_3d.jpg';
  } elseif ($blogId === 18) {
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_18/01_traceability_hero_monitoring.jpg';
  } elseif ($blogId === 19) {
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_19/01_shirota_cover.jpg';
  } elseif (!empty($myContent['img'])) {
    $blogOgImage = 'https://www.duckriders.co.th/backend/img/blogs/blog_' . $blogId . '/' . $myContent['img'];
  }

  $blogKeywords = $blogId === 9
    ? 'FujiMAC, Diaphragm Air Pump, Air Blower, FujiMAC 40RII, FujiMAC 80RII, ปั๊มลม FujiMAC, Duck Riders'
    : ($blogId === 15
      ? 'Electric Actuator, กระบอกสูบไฟฟ้า, ลิเนียร์แอคชูเอเตอร์, TOYO Robotics, TOYO Actuator, GTH Series, ETH Series, ETB Series, Rod Type Actuator, CGTH Series, CHG2 Electric Gripper, Ball Screw Actuator, Belt Drive Actuator, แทนกระบอกลม, ระบบอัตโนมัติโรงงาน, Duck Riders'
      : ($blogId === 18
        ? 'DRD Traceability System, Production Line Monitoring, Production Dashboard, OEE, SCADA, IoT, Data Logging, Duck Riders'
        : ($blogId === 19
          ? 'SHIROTA, บล็อกลม, ด้ามฟรีลม, TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480, Made in Japan, Twin Hammer, อะไหล่บล็อกลม, Duck Riders'
          : 'Duck Riders, Industrial Automation, Custom Machine Builder, Engineering Blog')));

  $blogSchema = [
    '@context' => 'https://schema.org',
    '@graph' => [
      [
        '@type' => 'BlogPosting',
        'mainEntityOfPage' => [
          '@type' => 'WebPage',
          '@id' => $blogCanonical,
        ],
        'headline' => $blogSeoTitle,
        'description' => $blogSeoDesc,
        'image' => [$blogOgImage],
        'datePublished' => !empty($myContent['created_at']) ? date('c', strtotime($myContent['created_at'])) : '2026-12-02T00:00:00+07:00',
        'dateModified' => $blogId === 9 ? '2026-12-08T14:00:00+07:00' : ($blogId === 15 ? '2026-12-22T13:30:00+07:00' : (!empty($myContent['updated_at']) ? date('c', strtotime($myContent['updated_at'])) : '2026-12-04T00:00:00+07:00')),
        'inLanguage' => dr_locale() === 'en' ? 'en' : 'th',
        'keywords' => $blogKeywords,
        'articleSection' => $blogId === 15 ? 'Electric Actuator Guide' : ($blogId === 9 ? 'FujiMAC Air Pump Guide' : 'Engineering Blog'),
        'author' => [
          '@type' => 'Organization',
          'name' => 'Duck Riders Development Co., Ltd. (DRD)',
          'url' => 'https://www.duckriders.co.th',
        ],
        'publisher' => [
          '@type' => 'Organization',
          'name' => 'Duck Riders Development Co., Ltd.',
          'logo' => [
            '@type' => 'ImageObject',
            'url' => 'https://www.duckriders.co.th/frontend/img/logo.png',
          ],
        ],
      ],
      [
        '@type' => 'BreadcrumbList',
        'itemListElement' => [
          [
            '@type' => 'ListItem',
            'position' => 1,
            'name' => __('blog_ui.article.breadcrumb_home'),
            'item' => 'https://www.duckriders.co.th/',
          ],
          [
            '@type' => 'ListItem',
            'position' => 2,
            'name' => __('blog_ui.article.breadcrumb_blog'),
            'item' => 'https://www.duckriders.co.th/blogs',
          ],
          [
            '@type' => 'ListItem',
            'position' => 3,
            'name' => $blogTitleLoc,
            'item' => $blogCanonical,
          ],
        ],
      ],
    ],
  ];
@endphp
{{-- ตั้งค่า SEO Meta Tags, Canonical และ JSON-LD Article Schema --}}
@extends('frontend.layouts.default')
@section('title', $blogSeoTitle)
@section('meta_description', $blogSeoDesc)
@section('meta_keywords', $blogKeywords)
@section('canonical')
  <link rel="canonical" href="{{ $blogCanonical }}" />
  @if($blogId === 9)
    <link rel="preload" as="image" href="/backend/img/blogs/blog_9/01_fujimac_pumps_boxes-rbg.webp" fetchpriority="high" />
  @elseif($blogId === 15)
    <link rel="preload" as="image" href="/backend/img/blogs/blog_15/01_toyo_gth8-rbg.webp" type="image/webp" fetchpriority="high" />
  @endif
  <meta property="og:title" content="{{ $blogSeoTitle }}" />
  <meta property="og:description" content="{{ $blogSeoDesc }}" />
  <meta property="og:url" content="{{ $blogCanonical }}" />
  <meta property="og:image" content="{{ $blogOgImage }}" />
  <meta property="og:type" content="article" />
  <meta property="og:locale" content="{{ dr_locale() === 'en' ? 'en_US' : 'th_TH' }}" />
  <meta property="og:site_name" content="Duck Riders Development Co., Ltd." />
  <meta property="article:published_time" content="{{ $blogSchema['@graph'][0]['datePublished'] }}" />
  <meta property="article:modified_time" content="{{ $blogSchema['@graph'][0]['dateModified'] }}" />
  <meta name="twitter:card" content="summary_large_image" />
  <meta name="twitter:title" content="{{ $blogSeoTitle }}" />
  <meta name="twitter:description" content="{{ $blogSeoDesc }}" />
  <meta name="twitter:image" content="{{ $blogOgImage }}" />
@endsection
@section('schema')
  <script type="application/ld+json">{!! json_encode($blogSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection
@section('mp_hybrid', true)
@section('mp_custom_header')
	@php
		$mpHeaderBlogId = isset($myContent['id']) ? (int) $myContent['id'] : 0;
		$mpHeaderGuide = $mpHeaderBlogId === 15
			? 'ACTUATOR GUIDE'
			: (in_array($mpHeaderBlogId, [9, 10, 11, 12, 13], true)
				? 'FUJIMAC GUIDE'
				: ($mpHeaderBlogId === 14 ? 'AUTOMATION CASE' : ($mpHeaderBlogId === 18 ? 'SCADA & TRACEABILITY' : ($mpHeaderBlogId === 19 ? 'SHIROTA GUIDE' : 'ENGINEERING GUIDE'))));
	@endphp
	<header class="dr-mp-only dr-mp-ctx-header">
		<div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
			<a href="/blogs" class="dr-mp-icon-btn" aria-label="{{ __('blog_ui.article.header_back_aria') }}" style="width: 36px; height: 36px; flex-shrink: 0;">
				<span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">arrow_back</span>
			</a>
			<div style="display: flex; flex-direction: column; min-width: 0;">
				<span class="dr-mp-mono" style="font-size: 11px; font-weight: 500; color: #005f2e; line-height: 1.2;">{{ $mpHeaderGuide }}</span>
				<span style="font-size: 15.5px; font-weight: 600; color: #191c1c; line-height: 1.25; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ __('blog_ui.article.header_sub') }}</span>
			</div>
		</div>
		<button type="button" id="drMpShareBlogBtn" class="dr-mp-pill-btn" aria-label="{{ __('blog_ui.article.share_aria') }}" style="height: 36px; flex-shrink: 0;">
			<span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">share</span>
			<span>{{ __('blog_ui.article.share_btn') }}</span>
		</button>
	</header>
@endsection
@section('content')
{{-- โหลดสไตล์ CSS กลางของหน้าบทความ และเลือก include บทความออกแบบพิเศษตาม blogId --}}
@include('frontend.partials.blog_styles')

@if($blogId === 9)
  @include('frontend.partials.blog_9')
@elseif($blogId === 10)
  @include('frontend.partials.blog_10')
@elseif($blogId === 11)
  @include('frontend.partials.blog_11')
@elseif($blogId === 12)
  @include('frontend.partials.blog_12')
@elseif($blogId === 13)
  @include('frontend.partials.blog_13')
@elseif($blogId === 15)
  @include('frontend.partials.blog_15')
@elseif($blogId === 14)
  @include('frontend.partials.blog_14')
@elseif($blogId === 17)
  @include('frontend.partials.blog_17')
@elseif($blogId === 18)
  @include('frontend.partials.blog_18')
@elseif($blogId === 19)
  @include('frontend.partials.blog_19')
@else
  @php
    $blogDir = public_path('backend/img/blogs/blog_' . $blogId);
    $extraImages = [];
    if ($blogId !== 16 && is_dir($blogDir)) {
      foreach (scandir($blogDir) as $file) {
        if (preg_match('/\.(jpe?g|png|webp)$/i', $file)) {
          $extraImages[] = $file;
        }
      }
    }
    $heroImage = ($blogId === 16)
      ? '/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg'
      : (!empty($myContent['img'])
        ? '/backend/img/blogs/blog_' . $blogId . '/' . $myContent['img']
        : (!empty($extraImages) ? '/backend/img/blogs/blog_' . $blogId . '/' . $extraImages[0] : '/frontend/img/bg_title.webp'));

    $autoSections = [];
    $secCounter = 0;
    $processedContent = preg_replace_callback(
      '/<h([23])([^>]*)>(.*?)<\/h\1>/is',
      function ($m) use (&$autoSections, &$secCounter) {
        $secCounter++;
        $id = 'sec-auto-' . $secCounter;
        $label = trim(strip_tags($m[3]));
        $shortLabel = mb_strlen($label, 'UTF-8') > 24 ? mb_substr($label, 0, 22, 'UTF-8') . '…' : $label;
        $autoSections[] = ['id' => $id, 'label' => $shortLabel];
        $attrs = preg_replace('/\sid\s*=\s*(["\']).*?\1/i', '', $m[2]);
        return '<h' . $m[1] . ' id="' . $id . '"' . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
      },
      $myContent['content'] ?? ''
    );
    $autoSections[] = ['id' => 'sec-services', 'label' => __('blog_ui.article.sec_services')];
    if (count($extraImages) > 1) {
      $autoSections[] = ['id' => 'sec-gallery', 'label' => __('blog_ui.article.sec_gallery')];
    }
  @endphp

  <div class="drd-article-page">
    {{-- Fallback สำหรับบทความทั่วไปที่ดึงเนื้อหาจากฐานข้อมูล: ส่วน Hero Banner --}}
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
              <span class="drd-breadcrumb-tag">AUTOMATION &amp; ENGINEERING</span>
            </nav>

            <h1 class="drd-hero-title">{{ $myContent['title'] }}</h1>
            @if(!empty($myContent['description']))
              <p class="drd-hero-subtitle">{{ $myContent['description'] }}</p>
            @endif

            <div class="drd-hero-meta">
              <span class="drd-hero-meta-item">
                <i class="fa fa-calendar-o"></i> {{ $myContent['created_at'] }}
              </span>
              <span class="drd-hero-meta-divider">|</span>
              <span class="drd-hero-meta-item">
                <i class="fa fa-user-circle-o"></i> {{ __('blog_ui.article.by_team') }}
              </span>
            </div>
          </div>

          <div class="col-lg-5">
            <div class="drd-hero-media drd-lightbox-trigger"
                 data-src="{{ $heroImage }}"
                 data-caption="{{ $myContent['title'] }}">
              <img src="{{ $heroImage }}" alt="{{ $myContent['title'] }}">
              <span class="drd-hero-badge"><i class="fa fa-cogs mr-1"></i> DRD Automation</span>
            </div>
          </div>
        </div>
      </div>
    </header>

    {{-- ส่วนเนื้อหาหลักของบทความทั่วไป + บริการ DRD + CTA ท้ายบทความ --}}
    <!-- Main Content (Single Column) -->
    <section class="drd-main-section">
      <div class="container">
        <div id="sec-article-body" class="drd-article-rich mb-4">
          {!! $processedContent !!}
        </div>

        <!-- DRD Services (Full Width) -->
        <div id="sec-services" class="drd-service-card mb-4">
          <div class="row align-items-center">
            <div class="col-lg-7 mb-3 mb-lg-0">
              <div class="drd-sec-heading mb-2">
                <span class="drd-sec-bar"></span>
                <h2>{{ __('blog_ui.article.drd_services_title') }}</h2>
              </div>
              <p class="small text-muted mb-3" style="line-height: 1.65;">
                {{ __('blog_ui.article.drd_services_sub') }}
              </p>
              <ul class="drd-service-list row">
                @foreach(__('blog_ui.article.drd_services_list') as $svcLi)
                  <li class="col-md-6">{{ $svcLi }}</li>
                @endforeach
              </ul>
            </div>
            <div class="col-lg-5">
              <div class="drd-flow-diagram my-0" aria-label="{{ __('blog_ui.article.flow_aria') }}">
                <div class="drd-flow-step">
                  <div class="drd-flow-circle"><i class="fa fa-lightbulb-o"></i></div>
                  <div class="drd-flow-label">DESIGN &amp;<br>CONTROL</div>
                </div>
                <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
                <div class="drd-flow-step">
                  <div class="drd-flow-circle"><i class="fa fa-cogs"></i></div>
                  <div class="drd-flow-label">BUILD &amp;<br>AUTOMATE</div>
                </div>
                <span class="drd-flow-arrow"><i class="fa fa-arrow-right"></i></span>
                <div class="drd-flow-step">
                  <div class="drd-flow-circle"><i class="fa fa-wrench"></i></div>
                  <div class="drd-flow-label">INSTALL &amp;<br>SUPPORT</div>
                </div>
              </div>
            </div>
          </div>
        </div>

        @if(count($extraImages) > 1)
          <div id="sec-gallery" class="drd-gallery-section">
            <div class="drd-sec-heading">
              <span class="drd-sec-bar"></span>
              <h2>{{ __('blog_ui.article.gallery_title') }}</h2>
            </div>
            <div class="drd-gallery-grid cols-3">
              @foreach($extraImages as $idx => $imgFile)
                <div class="drd-gallery-item drd-lightbox-trigger"
                     data-src="/backend/img/blogs/blog_{{ $blogId }}/{{ $imgFile }}"
                     data-caption="{{ $myContent['title'] }} ({{ __('blog_ui.article.photo_label', ['num' => $idx + 1]) }})">
                  <div class="drd-gallery-thumb">
                    <img src="/backend/img/blogs/blog_{{ $blogId }}/{{ $imgFile }}" alt="{{ $myContent['title'] }}" loading="lazy">
                    <span class="drd-gallery-cat">{{ __('blog_ui.article.photo_label', ['num' => $idx + 1]) }}</span>
                  </div>
                </div>
              @endforeach
            </div>
          </div>
        @endif

        @include('frontend.partials.blog_cta')
      </div>
    </section>
  </div>

  @include('frontend.partials.section_timeline', ['sections' => $autoSections])
@endif

{{-- โหลดสคริปต์และ Modal Lightbox สำหรับขยายรูปภาพ --}}
@include('frontend.partials.blog_scripts')
@endsection

{{-- ส่วนหัวบทความเฉพาะมุมมอง Mobile Portrait (ใช้โหมด mp_hybrid) --}}
@section('mobile_portrait_content')
	@php
		$mpBlogId = isset($myContent['id']) ? (int) $myContent['id'] : 0;
		$mpBlogTitle = $myContent['title'] ?? __('blog_ui.article.header_sub');
		$mpBlogDesc = $myContent['description'] ?? '';
		$mpBlogDir = public_path('backend/img/blogs/blog_' . $mpBlogId);
		$mpScannedImg = null;
		if ($mpBlogId > 0 && is_dir($mpBlogDir)) {
			foreach (scandir($mpBlogDir) as $fItem) {
				if (preg_match('/\.(jpe?g|png|webp)$/i', $fItem)) {
					$mpScannedImg = '/backend/img/blogs/blog_' . $mpBlogId . '/' . $fItem;
					break;
				}
			}
		}
		$mpBlogImg = ($mpBlogId === 16)
			? '/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg'
			: (!empty($myContent['img'])
				? '/backend/img/blogs/blog_' . $mpBlogId . '/' . $myContent['img']
				: ($mpScannedImg ?: '/frontend/img/bg_title.webp'));
		$mpBlogDate = !empty($myContent['created_at']) ? date('d/m/Y', strtotime($myContent['created_at'])) : __('blog_ui.article.mp_date_fallback');
		$mpBlogTag = $mpBlogId === 15
			? 'TOYO ROBOTICS'
			: (in_array($mpBlogId, [9, 10, 11, 12, 13], true)
				? 'FUJIMAC'
				: ($mpBlogId === 14 ? 'DRD SOLUTIONS' : ($mpBlogId === 18 ? 'DRD TRACEABILITY' : ($mpBlogId === 19 ? 'SHIROTA JAPAN' : 'DRD ENGINEERING'))));
	@endphp

	{{-- Stitch Article Hero Card (Full Desktop Engineering Body follows right below via .dr-desktop-content) --}}
	<article class="dr-mp-card" style="padding: 16px; display: flex; flex-direction: column; gap: 12px;">
		<div style="display: flex; flex-wrap: wrap; align-items: center; gap: 6px;">
			<span style="padding: 2px 10px; border-radius: 9999px; background: #dae6d8; color: #005f2e; font-size: 11px; font-weight: 600;">{{ $mpBlogTag }}</span>
			<span class="dr-mp-mono" style="font-size: 11.5px; color: #3f493f;">{{ $mpBlogDate }} • DRD Team</span>
		</div>

		<h1 style="margin: 0; font-size: 22px; font-weight: 700; color: #191c1c; line-height: 1.32;">{{ $mpBlogTitle }}</h1>

		<div style="border-radius: 8px; background: #f2f4f3; border: 1px solid #becabc; overflow: hidden;">
			<img src="{{ $mpBlogImg }}" alt="{{ $mpBlogTitle }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 100%; max-height: 220px; object-fit: contain; padding: 8px; display: block;">
		</div>

		@if(!empty($mpBlogDesc))
			<p style="margin: 0; font-size: 14px; color: #191c1c; line-height: 1.55;">{{ $mpBlogDesc }}</p>
		@endif
	</article>
@endsection

@section('mobile_portrait_after')
	<section aria-label="{{ __('blog_ui.article.mp_cta_aria') }}" class="dr-mp-emerald-card" style="display: flex; flex-direction: column; gap: 12px;">
		<div style="display: flex; flex-direction: column; gap: 2px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 600; color: #ffffff;">
				{{ $mpBlogId === 15 ? __('blog_ui.article.mp_cta_15_title') : __('blog_ui.article.mp_cta_default_title') }}
			</h2>
			<p style="margin: 0; font-size: 12px; color: #7bda93; line-height: 1.45;">
				{{ $mpBlogId === 15 ? __('blog_ui.article.mp_cta_15_desc') : __('blog_ui.article.mp_cta_default_desc') }}
			</p>
		</div>
		<a href="/request-quote" class="dr-mp-btn-orange" style="align-self: flex-start; padding: 8px 16px; font-size: 13.5px;">
			<span>{{ __('blog_ui.article.mp_cta_btn') }}</span>
			<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">arrow_forward</span>
		</a>
	</section>

	<script>
		(function () {
			var shareBtn = document.getElementById('drMpShareBlogBtn');
			if (!shareBtn) return;
			shareBtn.addEventListener('click', function () {
				if (navigator.clipboard && navigator.clipboard.writeText) {
					navigator.clipboard.writeText(window.location.href).catch(function () {});
				}
				if (typeof window.drMpShowToast === 'function') {
					window.drMpShowToast(@json(__('blog_ui.article.share_copied')));
				}
			});
		})();
	</script>
@endsection
