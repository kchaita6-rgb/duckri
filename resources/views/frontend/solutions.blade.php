{{-- หน้ารวมโซลูชันและบริการทางวิศวกรรม (Solutions & Our Services) — แท็บ 6 เสาหลักบริการ ผลงานตัวอย่าง เครื่องจักรและกำลังการผลิต พร้อม SEO Meta/Schema (รองรับ Desktop และ Mobile Portrait) --}}
@php
	$allSolutionTags = [];
	if (!empty($capabilityPillars)) {
		foreach ($capabilityPillars as $pillar) {
			foreach ($pillar['tags'] ?? [] as $tag) {
				$allSolutionTags[] = $tag;
			}
		}
	}
	if (!empty($projectShowcases)) {
		foreach ($projectShowcases as $project) {
			foreach ($project['specs'] ?? [] as $spec) {
				$allSolutionTags[] = $spec;
			}
		}
	}
	$allSolutionTags = array_values(array_unique(array_filter($allSolutionTags)));

	$solutionsTitle = __('solutions_service.solutions.seo_title');
	$solutionsDesc = __('solutions_service.solutions.seo_desc');
	$solutionsKeywords = implode(', ', array_merge(
		dr_is_en()
			? ['Solutions', 'Industrial Automation', 'Custom Machine Builder', 'Duck Riders']
			: ['Solutions', 'เครื่องจักรอัตโนมัติ', 'รับออกแบบเครื่องจักรอัตโนมัติ', 'Duck Riders'],
		$allSolutionTags
	));
	$solutionsCanonical = 'https://www.duckriders.co.th/solutions';
	$solutionsOgImg = 'https://www.duckriders.co.th/frontend/img/solutions/cnc-pipe-bender-01.png';

	$offerCatalogItems = [];
	if (!empty($capabilityPillars)) {
		foreach ($capabilityPillars as $pillar) {
			$offerCatalogItems[] = [
				'@type' => 'Offer',
				'itemOffered' => [
					'@type' => 'Service',
					'name' => $pillar['title'] . ' (' . ($pillar['subtitle'] ?? '') . ')',
					'description' => $pillar['description'] ?? '',
					'serviceType' => implode(', ', $pillar['tags'] ?? []),
				],
			];
		}
	}
	if (!empty($projectShowcases)) {
		foreach ($projectShowcases as $project) {
			$offerCatalogItems[] = [
				'@type' => 'Offer',
				'itemOffered' => [
					'@type' => 'Service',
					'name' => $project['title'],
					'category' => $project['category'] ?? 'Industrial Automation',
					'description' => $project['summary'] ?? '',
					'image' => !empty($project['image']) ? 'https://www.duckriders.co.th' . $project['image'] : $solutionsOgImg,
					'serviceType' => implode(', ', $project['specs'] ?? []),
				],
			];
		}
	}

	$solutionsSchema = [
		'@context' => 'https://schema.org',
		'@graph' => [
			[
				'@type' => 'CollectionPage',
				'@id' => $solutionsCanonical . '#webpage',
				'url' => $solutionsCanonical,
				'name' => $solutionsTitle,
				'description' => $solutionsDesc,
				'keywords' => implode(', ', $allSolutionTags),
				'inLanguage' => dr_locale(),
				'isPartOf' => [
					'@type' => 'WebSite',
					'name' => 'Duck Riders Development Co., Ltd.',
					'url' => 'https://www.duckriders.co.th/',
				],
			],
			[
				'@type' => 'Service',
				'@id' => $solutionsCanonical . '#service',
				'name' => 'Industrial Automation & Custom Machine Design & Build',
				'url' => $solutionsCanonical,
				'description' => $solutionsDesc,
				'provider' => [
					'@type' => 'Organization',
					'name' => 'Duck Riders Development Co., Ltd.',
					'url' => 'https://www.duckriders.co.th/',
				],
				'areaServed' => 'TH',
				'serviceType' => $allSolutionTags,
				'hasOfferCatalog' => [
					'@type' => 'OfferCatalog',
					'name' => 'Engineering Capabilities & Custom Machine Solutions',
					'itemListElement' => $offerCatalogItems,
				],
			],
			[
				'@type' => 'BreadcrumbList',
				'itemListElement' => [
					[
						'@type' => 'ListItem',
						'position' => 1,
						'name' => __('frontend.nav.home'),
						'item' => 'https://www.duckriders.co.th/',
					],
					[
						'@type' => 'ListItem',
						'position' => 2,
						'name' => 'Solutions',
						'item' => $solutionsCanonical,
					],
				],
			],
		],
	];
@endphp
{{-- ตั้งค่า SEO Meta Tags และ JSON-LD Schema สำหรับหน้าโซลูชัน --}}
@extends('frontend.layouts.default')
@section('title', $solutionsTitle)
@section('meta_description', $solutionsDesc)
@section('meta_keywords', $solutionsKeywords)
@section('canonical')
	<link rel="canonical" href="{{ $solutionsCanonical }}" />
	<meta property="og:title" content="{{ $solutionsTitle }}" />
	<meta property="og:description" content="{{ $solutionsDesc }}" />
	<meta property="og:url" content="{{ $solutionsCanonical }}" />
	<meta property="og:image" content="{{ $solutionsOgImg }}" />
	<meta property="og:type" content="website" />
	<meta property="og:site_name" content="Duck Riders Development Co., Ltd." />
	<meta name="twitter:card" content="summary_large_image" />
	<meta name="twitter:title" content="{{ $solutionsTitle }}" />
	<meta name="twitter:description" content="{{ $solutionsDesc }}" />
	<meta name="twitter:image" content="{{ $solutionsOgImg }}" />
@endsection
@section('schema')
	<script type="application/ld+json">{!! json_encode($solutionsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection
@section('mp_hybrid', true)
@section('content')

<style>
	.dr-solutions-hero-strip {
		background: linear-gradient(135deg, #0b3d20 0%, #0d9444 100%);
		color: #ffffff;
	}
	.dr-proof-item {
		border-left: 3px solid #fd7e14;
		padding-left: 14px;
	}
	.dr-section-title {
		font-weight: 700;
		color: #1a202c;
	}
	.dr-section-kicker {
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
	.dr-capability-card {
		background: #ffffff;
		border: 1px solid #e6ece8;
		border-radius: 12px;
		padding: 24px 20px;
		height: 100%;
		transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
	}
	.dr-capability-card:hover {
		transform: translateY(-4px);
		box-shadow: 0 12px 28px rgba(13, 148, 68, 0.1);
		border-color: #0d9444;
	}
	.dr-capability-icon {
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
	.dr-tag-list {
		list-style: none;
		padding: 0;
		margin: 0;
		display: flex;
		flex-wrap: wrap;
	}
	.dr-tag-item {
		display: inline-flex;
	}
	.dr-tag-pill {
		display: inline-block;
		font-size: 0.75rem;
		background: #f4f7f5;
		color: #2d3748;
		border: 1px solid #dce5df;
		border-radius: 6px;
		padding: 2px 8px;
		margin: 2px 4px 2px 0;
	}
	.dr-showcase-card {
		background: #ffffff;
		border: 1px solid #e6ece8;
		border-radius: 12px;
		overflow: hidden;
		height: 100%;
		box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
		display: flex;
		flex-direction: column;
		cursor: pointer;
		transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
	}
	.dr-showcase-card:hover {
		transform: translateY(-4px);
		box-shadow: 0 14px 30px rgba(13, 148, 68, 0.12);
		border-color: #0d9444;
	}
	.dr-showcase-img {
		width: 100%;
		height: 280px;
		object-fit: contain;
		background: #f8faf9;
		padding: 12px;
		border-bottom: 1px solid #e6ece8;
		transition: transform 0.28s ease;
	}
	.dr-showcase-card:hover .dr-showcase-img {
		transform: scale(1.03);
	}
	/* Animated Showcase Modal */
	.dr-modal-backdrop {
		position: fixed;
		inset: 0;
		z-index: 1055;
		background: rgba(15, 23, 42, 0.68);
		backdrop-filter: blur(4px);
		display: flex;
		align-items: center;
		justify-content: center;
		padding: 16px;
		opacity: 0;
		visibility: hidden;
		pointer-events: none;
		transition: opacity 0.26s ease, visibility 0.26s ease;
	}
	.dr-modal-backdrop.is-open {
		opacity: 1;
		visibility: visible;
		pointer-events: auto;
	}
	.dr-modal-dialog {
		background: #ffffff;
		border-radius: 16px;
		max-width: 960px;
		width: 100%;
		max-height: 90vh;
		overflow-y: auto;
		position: relative;
		box-shadow: 0 24px 60px rgba(0, 0, 0, 0.28);
		transform: translateY(26px) scale(0.95);
		opacity: 0;
		transition: transform 0.3s cubic-bezier(0.16, 1, 0.3, 1), opacity 0.25s ease;
	}
	.dr-modal-backdrop.is-open .dr-modal-dialog {
		transform: translateY(0) scale(1);
		opacity: 1;
	}
	.dr-modal-close {
		position: absolute;
		top: 14px;
		right: 14px;
		z-index: 10;
		width: 38px;
		height: 38px;
		border-radius: 50%;
		border: 1px solid #e2e8f0;
		background: #ffffff;
		color: #334155;
		font-size: 1.25rem;
		line-height: 1;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		cursor: pointer;
		transition: background-color 0.15s ease, color 0.15s ease;
	}
	.dr-modal-close:hover {
		background: #f1f5f9;
		color: #0f172a;
	}
	.dr-modal-media {
		background: #f8faf9;
		display: flex;
		flex-direction: column;
		align-items: center;
		justify-content: center;
		padding: 24px;
		min-height: 320px;
		height: 100%;
		border-right: 1px solid #e6ece8;
	}
	.dr-modal-media img {
		max-width: 100%;
		max-height: 360px;
		width: auto;
		object-fit: contain;
	}
	.dr-spec-row {
		display: flex;
		flex-direction: column;
		padding: 8px 0;
		border-bottom: 1px dashed #e2e8f0;
		font-size: 0.9rem;
	}
	.dr-spec-row:last-child {
		border-bottom: none;
	}
	@media (max-width: 991.98px) {
		.dr-modal-media {
			border-right: none;
			border-bottom: 1px solid #e6ece8;
			min-height: 240px;
		}
	}
	.dr-cta-banner {
		background: linear-gradient(135deg, #1b262c 0%, #0b3d20 100%);
		color: #ffffff;
		border-radius: 16px;
		padding: 40px 28px;
	}
	a.dr-btn-cta,
	a.dr-btn-cta:visited,
	a.dr-btn-cta.btn,
	.dr-btn-cta,
	.dr-btn-cta.btn {
		background: #fd7e14 !important;
		background-color: #fd7e14 !important;
		border: 1px solid #fd7e14 !important;
		color: #ffffff !important;
		font-weight: 600;
		border-radius: 8px !important;
		box-shadow: 0 4px 12px rgba(253, 126, 20, 0.25) !important;
	}
	a.dr-btn-cta:hover,
	a.dr-btn-cta:focus,
	a.dr-btn-cta:active,
	.dr-btn-cta:hover,
	.dr-btn-cta:focus,
	.dr-btn-cta:active {
		background: #e36a09 !important;
		background-color: #e36a09 !important;
		border-color: #e36a09 !important;
		color: #ffffff !important;
		text-decoration: none;
	}
</style>

{{-- ส่วน Hero Banner และ Breadcrumb --}}
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
	<div class="container">
		<div class="row no-gutters slider-text align-items-center justify-content-center">
			<div class="col-md-9 ftco-animate text-center">
				<p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('frontend.nav.home') }}</a></span> <span>{{ __('frontend.nav.solutions') }}</span></p>
				<h1 class="mb-0 bread">{{ __('frontend.nav.solutions') }}</h1>
			</div>
		</div>
	</div>
</div>

{{-- Proof & Value Proposition Strip --}}
{{-- ส่วนสรุปจุดเด่นและความน่าเชื่อถือ (Proof Strip) --}}
<section id="sol-overview" class="dr-solutions-hero-strip py-4 dr-mp-hide-in-mobile">
	<div class="container">
		<div class="row align-items-center">
			<div class="col-lg-9">
				<div class="row">
					<div class="col-md-4 mb-3 mb-md-0">
						<div class="dr-proof-item">
							<div class="font-weight-bold" style="font-size: 1.05rem;">{{ __('solutions_service.solutions.proof_1_title') }}</div>
							<div style="font-size: 0.88rem; opacity: 0.9;">{{ __('solutions_service.solutions.proof_1_sub') }}</div>
						</div>
					</div>
					<div class="col-md-4 mb-3 mb-md-0">
						<div class="dr-proof-item">
							<div class="font-weight-bold" style="font-size: 1.05rem;">{{ __('solutions_service.solutions.proof_2_title') }}</div>
							<div style="font-size: 0.88rem; opacity: 0.9;">{{ __('solutions_service.solutions.proof_2_sub') }}</div>
						</div>
					</div>
					<div class="col-md-4">
						<div class="dr-proof-item">
							<div class="font-weight-bold" style="font-size: 1.05rem;">{{ __('solutions_service.solutions.proof_3_title') }}</div>
							<div style="font-size: 0.88rem; opacity: 0.9;">{{ __('solutions_service.solutions.proof_3_sub') }}</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-lg-3 text-lg-right mt-3 mt-lg-0">
				<a href="/request-quote" class="btn dr-btn-cta px-4 py-3 w-100 w-lg-auto">
					{{ __('solutions_service.solutions.proof_cta') }}
				</a>
			</div>
		</div>
	</div>
</section>

{{-- ===================== OUR SERVICES (DRD Company Profile 2025) ===================== --}}
{{-- ส่วน Our Services: แท็บ 6 เสาหลักบริการ (DRD Company Profile 2025) --}}
<section id="our-services" class="drd-services-section py-5">
  <style>
    .drd-services-section {
      --drd-green: #0d9444;
      --drd-green-dark: #097133;
      --drd-green-soft: rgba(13, 148, 68, 0.08);
      --drd-orange: #fd7e14;
      --drd-orange-soft: rgba(253, 126, 20, 0.10);
      --drd-ink: #172026;
      --drd-slate: #4f5d66;
      --drd-surface: #f5f7f6;
      --drd-border: #dce4e0;
      background: linear-gradient(180deg, #ffffff 0%, var(--drd-surface) 100%);
      border-top: 1px solid var(--drd-border);
      color: var(--drd-ink);
    }

    .drd-services-section .drd-srv-subtitle {
      color: var(--drd-slate);
      font-size: 1.02rem;
      max-width: 720px;
      margin: 0.5rem auto 0;
      line-height: 1.7;
    }

    .drd-srv-tabs {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 0.75rem;
      margin-bottom: 2rem;
    }

    @media (max-width: 991.98px) {
      .drd-srv-tabs {
        grid-template-columns: repeat(2, 1fr);
      }
    }

    @media (max-width: 575.98px) {
      .drd-srv-tabs {
        grid-template-columns: 1fr;
      }
    }

    .drd-srv-tab {
      display: flex;
      align-items: flex-start;
      gap: 0.75rem;
      text-align: left;
      background: #ffffff;
      border: 1px solid var(--drd-border);
      border-left: 4px solid var(--drd-border);
      border-radius: 6px;
      padding: 0.9rem 1rem;
      cursor: pointer;
      transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
      width: 100%;
    }

    .drd-srv-tab:hover {
      border-color: var(--drd-green);
      border-left-color: var(--drd-orange);
      background: #fcfefd;
    }

    .drd-srv-tab:focus-visible,
    .drd-machine-btn:focus-visible {
      outline: 2px solid var(--drd-orange);
      outline-offset: 2px;
    }

    .drd-srv-tab.is-active {
      border-color: var(--drd-green);
      border-left-color: var(--drd-green);
      background: #ffffff;
      box-shadow: 0 8px 24px rgba(13, 148, 68, 0.10);
    }

    .drd-srv-num {
      font-size: 0.85rem;
      font-weight: 700;
      color: var(--drd-orange);
      background: var(--drd-orange-soft);
      padding: 0.25rem 0.5rem;
      border-radius: 4px;
      line-height: 1.2;
      flex-shrink: 0;
      font-variant-numeric: tabular-nums;
    }

    .drd-srv-tab.is-active .drd-srv-num {
      color: #ffffff;
      background: var(--drd-green);
    }

    .drd-srv-tab-title {
      display: block;
      font-size: 0.95rem;
      font-weight: 600;
      color: var(--drd-ink);
      line-height: 1.35;
    }

    .drd-srv-tab-en {
      display: block;
      font-size: 0.78rem;
      color: var(--drd-slate);
      margin-top: 0.2rem;
    }

    .drd-srv-stage {
      background: #ffffff;
      border: 1px solid var(--drd-border);
      border-radius: 8px;
      padding: 2rem;
      box-shadow: 0 10px 30px rgba(23, 32, 38, 0.05);
    }

    @media (max-width: 767.98px) {
      .drd-srv-stage {
        padding: 1.25rem;
      }
    }

    .drd-srv-panel {
      display: none;
    }

    .drd-srv-panel.is-active {
      display: block;
    }

    .drd-panel-head {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: flex-end;
      gap: 1rem;
      padding-bottom: 1.25rem;
      margin-bottom: 1.5rem;
      border-bottom: 1px solid var(--drd-border);
    }

    .drd-panel-head h2 {
      font-size: 1.5rem;
      font-weight: 700;
      color: var(--drd-ink);
      margin: 0;
    }

    .drd-panel-head h2 span {
      color: var(--drd-orange);
    }

    .drd-panel-head p {
      margin: 0.35rem 0 0;
      color: var(--drd-slate);
      font-size: 0.95rem;
    }

    .drd-industry-tags {
      display: flex;
      flex-wrap: wrap;
      gap: 0.45rem;
      margin-bottom: 1.5rem;
    }

    .drd-industry-tag {
      font-size: 0.82rem;
      color: var(--drd-green-dark);
      background: var(--drd-green-soft);
      border: 1px solid rgba(13, 148, 68, 0.18);
      padding: 0.3rem 0.7rem;
      border-radius: 4px;
    }

    /* Split-pane Machine Explorer */
    .drd-explorer {
      display: grid;
      grid-template-columns: 320px 1fr;
      gap: 1.5rem;
      align-items: start;
    }

    @media (max-width: 991.98px) {
      .drd-explorer {
        grid-template-columns: 1fr;
      }
    }

    .drd-machine-list {
      display: flex;
      flex-direction: column;
      gap: 0.45rem;
      max-height: none;
      overflow-y: visible;
      padding-right: 0.25rem;
    }

    .drd-machine-btn {
      text-align: left;
      background: var(--drd-surface);
      border: 1px solid var(--drd-border);
      border-radius: 5px;
      padding: 0.7rem 0.9rem;
      cursor: pointer;
      transition: background-color 0.18s ease, border-color 0.18s ease;
    }

    .drd-machine-btn:hover {
      border-color: var(--drd-green);
      background: #ffffff;
    }

    .drd-machine-btn.is-active {
      background: var(--drd-green);
      border-color: var(--drd-green);
      color: #ffffff;
    }

    .drd-machine-btn .m-th {
      display: block;
      font-size: 0.9rem;
      font-weight: 600;
      line-height: 1.35;
    }

    .drd-machine-btn .m-en {
      display: block;
      font-size: 0.75rem;
      opacity: 0.8;
      margin-top: 0.15rem;
    }

    .drd-machine-detail {
      display: none;
      background: var(--drd-surface);
      border: 1px solid var(--drd-border);
      border-radius: 6px;
      padding: 1.5rem;
    }

    .drd-machine-detail.is-active {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1.5rem;
      align-items: center;
    }

    @media (max-width: 767.98px) {
      .drd-machine-detail.is-active {
        grid-template-columns: 1fr;
      }
    }

    .drd-machine-photo {
      background: #ffffff;
      border: 1px solid var(--drd-border);
      border-radius: 6px;
      padding: 0.75rem;
      display: flex;
      align-items: center;
      justify-content: center;
      min-height: 280px;
      max-height: 380px;
      overflow: hidden;
    }

    .drd-machine-photo img {
      max-width: 100%;
      max-height: 350px;
      object-fit: contain;
    }

    .drd-machine-info h3 {
      font-size: 1.25rem;
      font-weight: 700;
      color: var(--drd-ink);
      margin: 0 0 0.25rem;
    }

    .drd-machine-info .m-code {
      font-size: 0.85rem;
      font-weight: 600;
      color: var(--drd-orange);
      margin-bottom: 1rem;
      display: block;
    }

    .drd-spec-list {
      list-style: none;
      padding: 0;
      margin: 0;
    }

    .drd-spec-list li {
      position: relative;
      padding-left: 1.25rem;
      margin-bottom: 0.5rem;
      font-size: 0.92rem;
      color: var(--drd-slate);
      line-height: 1.55;
    }

    .drd-spec-list li::before {
      content: "";
      position: absolute;
      left: 0;
      top: 0.52rem;
      width: 7px;
      height: 7px;
      border-radius: 50%;
      background: var(--drd-green);
    }

    .drd-spec-list li strong {
      color: var(--drd-ink);
    }

    .drd-machine-videos {
      grid-column: 1 / -1;
      border-top: 1px solid var(--drd-border);
      padding-top: 1.15rem;
      margin-top: 0.25rem;
    }

    .drd-videos-label {
      font-size: 0.88rem;
      font-weight: 600;
      color: var(--drd-ink);
      margin-bottom: 0.75rem;
      display: flex;
      align-items: center;
      gap: 0.45rem;
    }

    .drd-videos-label::before {
      content: "";
      width: 8px;
      height: 8px;
      border-radius: 2px;
      background: var(--drd-orange);
      display: inline-block;
    }

    .drd-video-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1rem;
    }

    @media (max-width: 767.98px) {
      .drd-video-grid {
        grid-template-columns: 1fr;
      }
    }

    .drd-video-card {
      background: #ffffff;
      border: 1px solid var(--drd-border);
      border-radius: 6px;
      overflow: hidden;
    }

    .drd-video-card video,
    .drd-kit-video video {
      width: 100%;
      display: block;
      background: #111619;
      max-height: 260px;
      object-fit: contain;
    }

    .drd-video-caption {
      padding: 0.5rem 0.75rem;
      font-size: 0.8rem;
      color: var(--drd-slate);
      border-top: 1px solid var(--drd-border);
    }

    .drd-kit-video {
      margin-top: 1rem;
      border: 1px solid var(--drd-border);
      border-radius: 6px;
      overflow: hidden;
      background: #ffffff;
    }

    /* Multi-item Showcase Grid for Services 2, 3, 4, 5, 6 */
    .drd-kit-grid {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 1.5rem;
    }

    @media (max-width: 767.98px) {
      .drd-kit-grid {
        grid-template-columns: 1fr;
      }
    }

    .drd-kit-card {
      background: var(--drd-surface);
      border: 1px solid var(--drd-border);
      border-radius: 6px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
    }

    .drd-kit-img {
      background: #ffffff;
      border-bottom: 1px solid var(--drd-border);
      height: 240px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0.75rem;
    }

    .drd-kit-img img {
      max-width: 100%;
      max-height: 100%;
      object-fit: contain;
    }

    .drd-kit-body {
      padding: 1.25rem;
    }

    .drd-kit-body h3 {
      font-size: 1.1rem;
      font-weight: 700;
      color: var(--drd-ink);
      margin: 0 0 0.2rem;
    }

    .drd-kit-body .m-code {
      font-size: 0.82rem;
      font-weight: 600;
      color: var(--drd-orange);
      margin-bottom: 0.75rem;
      display: block;
    }

    .drd-simple-split {
      display: grid;
      grid-template-columns: 1.15fr 1fr;
      gap: 1.75rem;
      align-items: center;
    }

    @media (max-width: 767.98px) {
      .drd-simple-split {
        grid-template-columns: 1fr;
      }
    }

    .drd-gallery-pair {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 0.75rem;
    }

    .drd-gallery-pair img {
      width: 100%;
      height: 260px;
      object-fit: cover;
      border-radius: 6px;
      border: 1px solid var(--drd-border);
    }

    .drd-srv-cta {
      margin-top: 1.75rem;
      padding: 1.25rem 1.5rem;
      background: #ffffff;
      border: 1px solid var(--drd-border);
      border-left: 4px solid var(--drd-orange);
      border-radius: 6px;
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 1rem;
    }

    .drd-srv-cta p {
      margin: 0;
      color: var(--drd-ink);
      font-size: 0.98rem;
    }

    .drd-srv-cta a {
      background: var(--drd-green);
      color: #ffffff !important;
      padding: 0.6rem 1.4rem;
      border-radius: 4px;
      font-weight: 600;
      font-size: 0.92rem;
      text-decoration: none;
      transition: background-color 0.2s ease, color 0.2s ease;
    }

    .drd-srv-cta a:hover {
      background: var(--drd-green-dark);
    }

    .drd-srv-cta a.drd-srv-cta-secondary {
      background: #ffffff;
      color: #0d9444 !important;
      border: 1.5px solid #0d9444;
    }

    .drd-srv-cta a.drd-srv-cta-secondary:hover {
      background: #ecfdf3;
      color: #097133 !important;
    }
  </style>

  <div class="container">
    @php $sp = __('solutions_panels'); @endphp
    <div class="row">
      <div class="col-12 text-center pb-4">
        <h2 class="f1_color font-weight-bold">AUTOMATION &amp; MACHINE SOLUTIONS</h2>
        <div class="dot-1"><i></i></div>
        <p class="drd-srv-subtitle">
          Duck Riders Development Co., Ltd. — “We Are Machine Maker”<br>
          {{ $sp['subtitle_line2'] }}
        </p>
      </div>
    </div>

    {{-- 6-Pillar Solution Tabs --}}
    <div class="drd-srv-tabs" role="tablist" aria-label="Automation &amp; Machine Solutions">
      @foreach($sp['tabs'] as $tIdx => $tab)
        <button type="button" class="drd-srv-tab {{ $tIdx === 0 ? 'is-active' : '' }}" role="tab" aria-selected="{{ $tIdx === 0 ? 'true' : 'false' }}" data-srv-tab="{{ $tab['id'] }}">
          <span class="drd-srv-num">{{ $tab['num'] }}</span>
          <span>
            <span class="drd-srv-tab-title">{{ $tab['title'] }}</span>
            <span class="drd-srv-tab-en">{{ $tab['en'] }}</span>
          </span>
        </button>
      @endforeach
    </div>

    {{-- Service Panels --}}
    <div class="drd-srv-stage">

      {{-- PANEL 1: Automation Machine --}}
      <div class="drd-srv-panel is-active" id="srv1" role="tabpanel">
        <div class="drd-panel-head">
          <div>
            <h2><span>{{ $sp['p1']['head_span'] }}</span>{{ $sp['p1']['head_rest'] }}</h2>
            <p>{{ $sp['p1']['head_desc'] }}</p>
          </div>
        </div>

        <div class="drd-industry-tags">
          @foreach($sp['p1']['industries'] as $ind)
            <span class="drd-industry-tag">{{ $ind }}</span>
          @endforeach
        </div>

        <div class="drd-explorer">
          <div class="drd-machine-list" role="tablist" aria-label="Automation Machines">
            @foreach($sp['p1']['machines'] as $mKey => $mVal)
              <button type="button" class="drd-machine-btn {{ $mKey === 'm1' ? 'is-active' : '' }}" data-machine="{{ $mKey }}">
                <span class="m-th">{{ $mVal['th'] }}</span>
                <span class="m-en">{{ $mVal['en'] }}</span>
              </button>
            @endforeach
          </div>

          <div>
            @php
              $mImgs = [
                'm1' => ['/frontend/img/services/cnc-pipe-bender.png', 'CNC Pipe Bender Machine', 'CNC PIPE BENDER MACHINE'],
                'm2' => ['/frontend/img/services/auto-gas-brazing.png', 'Auto Gas Brazing Machine', 'AUTO GAS BRAZING MACHINE'],
                'm3' => ['/frontend/img/services/auto-3ch-brazing.png', 'Auto 3-Channel Gas Brazing Machine', 'AUTO 3-CHANNEL GAS BRAZING MACHINE'],
                'm4' => ['/frontend/img/services/auto-l-bending.jpg', 'Auto L-Bending Machine', 'AUTO L-BENDING MACHINE'],
                'm5' => ['/frontend/img/services/auto-carton-forming.jpg', 'Auto Carton Forming Machine', 'AUTO CARTON FORMING MACHINE'],
                'm6' => ['/frontend/img/services/free-flow-conveyor.png', 'Free Flow Conveyor', 'FREE FLOW CONVEYOR'],
                'm7' => ['/frontend/img/services/body-transfer-line.png', 'Body Transfer Line', 'BODY TRANSFER LINE'],
                'm8' => ['/frontend/img/services/pressure-leak-test.png', 'Pressure Leak Test Machine', 'PRESSURE LEAK TEST MACHINE'],
                'm9' => ['/frontend/img/services/auto-tapping.jpg', 'Auto Tapping Machine', 'AUTO TAPPING MACHINE'],
                'm10' => ['/frontend/img/services/auto-pipe-feeder.jpg', 'Auto Pipe Feeder Machine', 'AUTO PIPE FEEDER MACHINE'],
              ];
            @endphp
            @foreach($sp['p1']['machines'] as $mKey => $mVal)
              @php $mMeta = $mImgs[$mKey]; @endphp
              <div class="drd-machine-detail {{ $mKey === 'm1' ? 'is-active' : '' }}" id="{{ $mKey }}">
                <div class="drd-machine-photo">
                  <img src="{{ $mMeta[0] }}" alt="{{ $mMeta[1] }}">
                </div>
                <div class="drd-machine-info">
                  <h3>{{ $mVal['th'] }}</h3>
                  <span class="m-code">{{ $mMeta[2] }}</span>
                  <ul class="drd-spec-list">
                    @foreach($mVal['specs'] as $specLine)
                      <li>{!! $specLine !!}</li>
                    @endforeach
                  </ul>
                  @if($mKey === 'm2')
                    <div class="mt-3">
                      <a href="/solution/1" class="btn btn-sm btn-outline-success font-weight-bold">
                        {{ $mVal['cta'] }} <i class="fa fa-arrow-right ml-1"></i>
                      </a>
                    </div>
                  @elseif($mKey === 'm3')
                    <div class="mt-3">
                      <a href="/solution/5" class="btn btn-sm btn-outline-success font-weight-bold">
                        {{ $mVal['cta'] }} <i class="fa fa-arrow-right ml-1"></i>
                      </a>
                    </div>
                  @endif
                </div>
                @if($mKey === 'm2')
                  <div class="drd-machine-videos">
                    <div class="drd-videos-label">{{ $sp['p1']['op_videos'] }}</div>
                    <div class="drd-video-grid">
                      <div class="drd-video-card">
                        <video controls playsinline preload="none">
                          <source src="/frontend/videos/services/from-slide9.mp4" type="video/mp4">
                        </video>
                        <div class="drd-video-caption">{{ $mVal['v1_cap'] }}</div>
                      </div>
                      <div class="drd-video-card">
                        <video controls playsinline preload="none">
                          <source src="/frontend/videos/services/from-slide11.mp4" type="video/mp4">
                        </video>
                        <div class="drd-video-caption">{{ $mVal['v2_cap'] }}</div>
                      </div>
                    </div>
                  </div>
                @elseif($mKey === 'm7')
                  <div class="drd-machine-videos">
                    <div class="drd-videos-label">{{ $sp['p1']['op_videos'] }}</div>
                    <div class="drd-video-grid">
                      <div class="drd-video-card">
                        <video controls playsinline preload="none">
                          <source src="/frontend/videos/services/from-slide25left.mp4" type="video/mp4">
                        </video>
                        <div class="drd-video-caption">{{ $mVal['v1_cap'] }}</div>
                      </div>
                      <div class="drd-video-card">
                        <video controls playsinline preload="none">
                          <source src="/frontend/videos/services/from-slide25right.mp4" type="video/mp4">
                        </video>
                        <div class="drd-video-caption">{{ $mVal['v2_cap'] }}</div>
                      </div>
                    </div>
                  </div>
                @endif
              </div>
            @endforeach
          </div>
        </div>
      </div>

      {{-- PANEL 2: Training Kits --}}
      <div class="drd-srv-panel" id="srv2" role="tabpanel">
        <div class="drd-panel-head">
          <div>
            <h2><span>{{ $sp['p2']['head_span'] }}</span>{{ $sp['p2']['head_rest'] }}</h2>
            <p>{{ $sp['p2']['head_desc'] }}</p>
          </div>
        </div>

        <div class="drd-kit-grid">
          <div class="drd-kit-card">
            <div class="drd-kit-img">
              <img src="/frontend/img/services/plc-training-kit.jpg" alt="PLC Training Kit">
            </div>
            <div class="drd-kit-body">
              <h3>{{ $sp['p2']['k1_title'] }}</h3>
              <span class="m-code">PLC TRAINING KIT</span>
              <ul class="drd-spec-list">
                @foreach($sp['p2']['k1_specs'] as $sLine)
                  <li>{{ $sLine }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="drd-kit-card">
            <div class="drd-kit-img">
              <img src="/frontend/img/services/servo-axis-kit.jpg" alt="2 Axis and 3 Axis Servo Training Kit">
            </div>
            <div class="drd-kit-body">
              <h3>{{ $sp['p2']['k2_title'] }}</h3>
              <span class="m-code">2 AXIS / 3 AXIS TRAINING KIT</span>
              <ul class="drd-spec-list">
                @foreach($sp['p2']['k2_specs'] as $sLine)
                  <li>{{ $sLine }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="drd-kit-card">
            <div class="drd-kit-img">
              <img src="/frontend/img/services/industrial-warehouse-kit.png" alt="Industrial Production and Warehouse Training Kit">
            </div>
            <div class="drd-kit-body">
              <h3>{{ $sp['p2']['k3_title'] }}</h3>
              <span class="m-code">INDUSTRIAL PRODUCTION &amp; WAREHOUSE TRAINING KIT</span>
              <ul class="drd-spec-list">
                @foreach($sp['p2']['k3_specs'] as $sLine)
                  <li>{{ $sLine }}</li>
                @endforeach
              </ul>
              <div class="drd-kit-video">
                <video controls playsinline preload="none">
                  <source src="/frontend/videos/services/from-slide39.mp4" type="video/mp4">
                </video>
                <div class="drd-video-caption">{{ $sp['p2']['k3_video'] }}</div>
              </div>
            </div>
          </div>

          <div class="drd-kit-card">
            <div class="drd-kit-img">
              <img src="/frontend/img/services/hydroponic-farm.jpg" alt="Automated Hydroponic Farm">
            </div>
            <div class="drd-kit-body">
              <h3>{{ $sp['p2']['k4_title'] }}</h3>
              <span class="m-code">AUTOMATED HYDROPONIC FARM</span>
              <ul class="drd-spec-list">
                @foreach($sp['p2']['k4_specs'] as $sLine)
                  <li>{{ $sLine }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
        <div class="mt-4 p-3 rounded border bg-white d-flex flex-wrap align-items-center justify-content-between" style="gap: 10px;">
          <div class="small text-muted">
            {!! $sp['p2']['kit_banner'] !!}
          </div>
          <div class="d-flex flex-wrap" style="gap: 8px;">
            <a href="/solution/2" class="btn btn-sm btn-outline-success font-weight-bold">Mini Module Training Kit <i class="fa fa-arrow-right ml-1"></i></a>
            <a href="/solution/3" class="btn btn-sm btn-outline-success font-weight-bold">Smart Module Training Kit <i class="fa fa-arrow-right ml-1"></i></a>
          </div>
        </div>
      </div>

      {{-- PANEL 3: Electrical & Control Center --}}
      <div class="drd-srv-panel" id="srv3" role="tabpanel">
        <div class="drd-panel-head">
          <div>
            <h2><span>{{ $sp['p3']['head_span'] }}</span>{{ $sp['p3']['head_rest'] }}</h2>
            <p>{{ $sp['p3']['head_desc'] }}</p>
          </div>
        </div>

        <div class="drd-kit-grid">
          <div class="drd-kit-card">
            <div class="drd-kit-img">
              <img src="/frontend/img/services/mcc-panel.jpg" alt="Motor Control Center">
            </div>
            <div class="drd-kit-body">
              <h3>{{ $sp['p3']['mcc_title'] }}</h3>
              <span class="m-code">MOTOR CONTROL CENTER (MCC)</span>
              <ul class="drd-spec-list">
                @foreach($sp['p3']['mcc_specs'] as $sLine)
                  <li>{{ $sLine }}</li>
                @endforeach
              </ul>
            </div>
          </div>

          <div class="drd-kit-card">
            <div class="drd-kit-img">
              <img src="/frontend/img/services/scada-system.png" alt="SCADA Center System">
            </div>
            <div class="drd-kit-body">
              <h3>{{ $sp['p3']['scada_title'] }}</h3>
              <span class="m-code">SCADA CENTER SYSTEM</span>
              <ul class="drd-spec-list">
                @foreach($sp['p3']['scada_specs'] as $sLine)
                  <li>{{ $sLine }}</li>
                @endforeach
              </ul>
            </div>
          </div>
        </div>
      </div>

      {{-- PANEL 4: Machine Assembly --}}
      <div class="drd-srv-panel" id="srv4" role="tabpanel">
        <div class="drd-panel-head">
          <div>
            <h2><span>{{ $sp['p4']['head_span'] }}</span>{{ $sp['p4']['head_rest'] }}</h2>
            <p>{{ $sp['p4']['head_desc'] }}</p>
          </div>
        </div>

        <div class="drd-simple-split">
          <div>
            <img src="/frontend/img/services/machine-assembly.jpg" alt="Precision Machine Assembly" class="img-fluid rounded border">
          </div>
          <div>
            <h3>{{ $sp['p4']['title'] }}</h3>
            <span class="m-code">PRECISION MACHINE ASSEMBLY</span>
            <ul class="drd-spec-list">
              @foreach($sp['p4']['specs'] as $sLine)
                <li>{{ $sLine }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>

      {{-- PANEL 5: Precision Parts --}}
      <div class="drd-srv-panel" id="srv5" role="tabpanel">
        <div class="drd-panel-head">
          <div>
            <h2><span>{{ $sp['p5']['head_span'] }}</span>{{ $sp['p5']['head_rest'] }}</h2>
            <p>{{ $sp['p5']['head_desc'] }}</p>
          </div>
        </div>

        <div class="drd-simple-split">
          <div class="drd-gallery-pair">
            <img src="/frontend/img/services/precision-parts-1.jpg" alt="Precision Machined Parts Sample 1">
            <img src="/frontend/img/services/precision-parts-2.jpg" alt="Precision Machined Parts Sample 2">
          </div>
          <div>
            <h3>{{ $sp['p5']['title'] }}</h3>
            <span class="m-code">CUSTOM PRECISION PARTS MANUFACTURING</span>
            <ul class="drd-spec-list">
              @foreach($sp['p5']['specs'] as $sLine)
                <li>{{ $sLine }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>

      {{-- PANEL 6: CNC Special Tooling --}}
      <div class="drd-srv-panel" id="srv6" role="tabpanel">
        <div class="drd-panel-head">
          <div>
            <h2><span>{{ $sp['p6']['head_span'] }}</span>{{ $sp['p6']['head_rest'] }}</h2>
            <p>{{ $sp['p6']['head_desc'] }}</p>
          </div>
        </div>

        <div class="drd-simple-split">
          <div>
            <img src="/frontend/img/services/cnc-puller.jpg" alt="DRD Puller CNC Tooling" class="img-fluid rounded border">
          </div>
          <div>
            <h3>{{ $sp['p6']['title'] }}</h3>
            <span class="m-code">DRD PULLER — MADE IN THAILAND</span>
            <ul class="drd-spec-list">
              @foreach($sp['p6']['specs'] as $sLine)
                <li>{{ $sLine }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      </div>

    </div>

    <div class="drd-srv-cta">
      <p>{!! $sp['srv_cta_text'] !!}</p>
      <div class="d-flex flex-wrap" style="gap: 10px;">
        <a href="/request-quote">{{ $sp['srv_cta_btn1'] }}</a>
        <a href="https://web.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" class="drd-srv-cta-secondary">{{ $sp['srv_cta_btn2'] }}</a>
      </div>
    </div>
  </div>
</section>


{{-- Anonymized Project Showcase --}}
@if(!empty($projectShowcases))
{{-- ส่วนตัวอย่างผลงานโปรเจกต์ที่ผ่านมา (พร้อม Modal ดูรายละเอียด) --}}
<section id="sol-showcase" class="py-5" style="background: #f8faf9;">
	<div class="container">
		<div class="row justify-content-center mb-4 dr-mp-hide-in-mobile">
			<div class="col-lg-8 text-center">
				<span class="dr-section-kicker">Custom Machine Showcase</span>
				<h2 class="dr-section-title mb-2">{{ dr_is_en() ? 'Delivered Custom Machine Showcases' : 'ตัวอย่างผลงานออกแบบและสร้างเครื่องจักรจริง' }}</h2>
				<p class="text-muted mb-0">
					{{ dr_is_en() ? 'Purpose-built factory automation machinery engineered and commissioned for industrial plants' : 'ผลงานการพัฒนาเครื่องจักรเฉพาะทางสำหรับโรงงานอุตสาหกรรม (ปรับแต่งสเปกและระบบควบคุมตามหน้างานลูกค้า)' }}
				</p>
			</div>
		</div>
		<div class="row dr-mp-hide-in-mobile">
			@foreach($projectShowcases as $idx => $project)
			<div class="col-12 col-md-6 mb-4">
				<div class="dr-showcase-card">
					<img class="dr-showcase-img" src="{{ $project['image'] }}" alt="{{ $project['title'] }}" style="cursor: pointer;" onclick="drOpenShowcaseModal({{ $idx }})">
					<div class="p-4 d-flex flex-column flex-grow-1">
						<div class="small font-weight-bold mb-1" style="color: #0d9444;">{{ $project['category'] }}</div>
						<h3 class="h5 font-weight-bold mb-2" style="color: #1a202c; cursor: pointer;" onclick="drOpenShowcaseModal({{ $idx }})">{{ $project['title'] }}</h3>
						<p class="text-muted small mb-3 flex-grow-1">{{ $project['summary'] }}</p>
						<ul class="dr-tag-list mb-3" aria-label="{{ $project['title'] }} specifications">
							@foreach($project['specs'] as $spec)
								<li class="dr-tag-item"><span class="dr-tag-pill">{{ $spec }}</span></li>
							@endforeach
						</ul>
						<div class="d-flex align-items-center justify-content-between pt-2 border-top">
							<button type="button" class="btn btn-link p-0 font-weight-bold small text-decoration-none" style="color: #0d9444;" onclick="drOpenShowcaseModal({{ $idx }})">
								<i class="fa fa-search-plus mr-1"></i> {{ dr_is_en() ? 'View Machine Specs' : 'ดูรายละเอียดสเปกเครื่อง' }}
							</button>
							<a href="/request-quote" class="font-weight-bold small" style="color: #fd7e14;">
								{{ __('frontend.common.request_quote') }} <i class="fa fa-angle-right ml-1"></i>
							</a>
						</div>
					</div>
				</div>
			</div>
			@endforeach
		</div>

		{{-- Showcase Detail Pop-up Modal --}}
		<div id="drShowcaseModal" class="dr-modal-backdrop" aria-hidden="true" role="dialog" aria-modal="true" aria-labelledby="drModalTitle">
			<div class="dr-modal-dialog" onclick="event.stopPropagation();">
				<button type="button" class="dr-modal-close" onclick="drCloseShowcaseModal()" aria-label="{{ __('frontend.common.close') }}">&times;</button>
				<div class="row no-gutters">
					<div class="col-lg-5">
						<div class="dr-modal-media">
							<img id="drModalImg" src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///ywAAAAAAQABAAACAUwAOw==" alt="">
							<div id="drModalTags" class="mt-3 text-center"></div>
						</div>
					</div>
					<div class="col-lg-7">
						<div class="p-4 p-md-5">
							<div id="drModalCategory" class="small font-weight-bold mb-1" style="color: #0d9444;"></div>
							<h3 id="drModalTitle" class="h4 font-weight-bold mb-2" style="color: #1a202c;"></h3>
							<p id="drModalOverview" class="text-muted small mb-4"></p>

							<h4 class="h6 font-weight-bold mb-2" style="color: #0f172a;">
								<i class="fa fa-cogs mr-1" style="color: #0d9444;"></i> {{ dr_is_en() ? 'Engineering Specifications' : 'ข้อมูลจำเพาะทางวิศวกรรม' }}
							</h4>
							<div id="drModalSpecs" class="mb-4"></div>

							<h4 class="h6 font-weight-bold mb-2" style="color: #0f172a;">
								<i class="fa fa-check-circle mr-1" style="color: #fd7e14;"></i> {{ dr_is_en() ? 'System Highlights' : 'จุดเด่นของระบบ' }}
							</h4>
							<ul id="drModalHighlights" class="small text-muted pl-3 mb-4"></ul>

							<div class="d-flex flex-wrap" style="gap: 10px;">
								<a href="/request-quote" class="btn dr-btn-cta px-4 py-2">
									{{ __('frontend.common.request_quote') }}
								</a>
								<a href="https://www.facebook.com/DuckRiders/" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success px-4 py-2">
									<i class="fa fa-facebook mr-1"></i> {{ dr_is_en() ? 'Consult Engineers' : 'ปรึกษาทีมวิศวกร' }}
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<script>
			(function () {
				var showcases = @json($projectShowcases ?? []);
				var modal = document.getElementById('drShowcaseModal');
				var modalDialog = modal ? modal.querySelector('.dr-modal-dialog') : null;

				function escapeHtml(str) {
					return String(str || '')
						.replace(/&/g, '&amp;')
						.replace(/</g, '&lt;')
						.replace(/>/g, '&gt;')
						.replace(/"/g, '&quot;');
				}

				window.drOpenShowcaseModal = function (index) {
					var item = showcases[index];
					if (!item || !modal) return;

					var details = item.details || {};
					var imgEl = document.getElementById('drModalImg');
					imgEl.src = item.image || '';
					imgEl.alt = item.title || '';

					document.getElementById('drModalCategory').textContent = item.category || '';
					document.getElementById('drModalTitle').textContent = item.title || '';
					document.getElementById('drModalOverview').textContent = details.overview || item.summary || '';

					var tagsHtml = (item.specs || []).map(function (t) {
						return '<span class="dr-tag-pill">' + escapeHtml(t) + '</span>';
					}).join('');
					document.getElementById('drModalTags').innerHTML = tagsHtml;

					var specsHtml = (details.tech_specs || []).map(function (s) {
						return '<div class="dr-spec-row">' +
							'<span class="font-weight-bold" style="color:#334155;">' + escapeHtml(s.label) + '</span>' +
							'<span class="text-muted">' + escapeHtml(s.value) + '</span>' +
						'</div>';
					}).join('');
					document.getElementById('drModalSpecs').innerHTML = specsHtml;

					var highlightsHtml = (details.highlights || []).map(function (h) {
						return '<li class="mb-1">' + escapeHtml(h) + '</li>';
					}).join('');
					document.getElementById('drModalHighlights').innerHTML = highlightsHtml;

					modal.classList.add('is-open');
					modal.setAttribute('aria-hidden', 'false');
					document.body.style.overflow = 'hidden';
					if (modalDialog) {
						modalDialog.scrollTop = 0;
						window.requestAnimationFrame(function () {
							modalDialog.scrollTop = 0;
						});
					}
				};

				window.drCloseShowcaseModal = function () {
					if (!modal) return;
					modal.classList.remove('is-open');
					modal.setAttribute('aria-hidden', 'true');
					document.body.style.overflow = '';
					if (modalDialog) {
						modalDialog.scrollTop = 0;
					}
				};

				if (modal) {
					modal.addEventListener('click', function () {
						window.drCloseShowcaseModal();
					});
					document.addEventListener('keydown', function (e) {
						if (e.key === 'Escape' && modal.classList.contains('is-open')) {
							window.drCloseShowcaseModal();
						}
					});
				}
			})();
		</script>
	</div>
</section>
@endif

{{-- Bottom Conversion CTA --}}
{{-- OUR MACHINERY & MANUFACTURING CAPACITY --}}
{{-- ส่วนรายการเครื่องจักรและกำลังการผลิตของโรงงาน --}}
<section id="our-machinery" class="py-5" style="background-color: #f8f9fa; border-top: 1px solid #e9ecef;">
  <style>
    #our-machinery .drd-mach-head {
      text-align: center;
      margin-bottom: 2rem;
    }
    #our-machinery .drd-mach-head h2 {
      font-weight: 700;
      margin-bottom: .4rem;
    }
    #our-machinery .drd-mach-filters {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 2rem;
    }
    #our-machinery .drd-mach-filter-btn {
      border: 1px solid #d1d5db;
      background: #fff;
      color: #374151;
      padding: 8px 20px;
      border-radius: 999px;
      font-weight: 600;
      font-size: .92rem;
      cursor: pointer;
      transition: all .2s ease;
    }
    #our-machinery .drd-mach-filter-btn:hover {
      border-color: #00a651;
      color: #00a651;
    }
    #our-machinery .drd-mach-filter-btn.is-active {
      background: #00a651;
      border-color: #00a651;
      color: #fff;
      box-shadow: 0 4px 12px rgba(0, 166, 81, .22);
    }
    #our-machinery .drd-mach-card {
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      overflow: hidden;
      height: 100%;
      display: flex;
      flex-direction: column;
      transition: transform .2s ease, box-shadow .2s ease;
    }
    #our-machinery .drd-mach-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 12px 28px rgba(0, 0, 0, .08);
    }
    #our-machinery .drd-mach-img-wrap {
      position: relative;
      height: 250px;
      background: #1f2937;
      overflow: hidden;
    }
    #our-machinery .drd-mach-img-wrap img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transition: transform .35s ease;
    }
    #our-machinery .drd-mach-card:hover .drd-mach-img-wrap img {
      transform: scale(1.03);
    }
    #our-machinery .drd-mach-badge {
      position: absolute;
      top: 12px;
      left: 12px;
      padding: 4px 12px;
      border-radius: 999px;
      font-size: .78rem;
      font-weight: 700;
      color: #fff;
      letter-spacing: .3px;
    }
    #our-machinery .drd-mach-badge.milling {
      background: #00a651;
    }
    #our-machinery .drd-mach-badge.lathe {
      background: #f7941d;
    }
    #our-machinery .drd-mach-body {
      padding: 1.25rem;
      flex: 1;
      display: flex;
      flex-direction: column;
    }
    #our-machinery .drd-mach-body h3 {
      font-size: 1.12rem;
      font-weight: 700;
      color: #111827;
      margin-bottom: .35rem;
    }
    #our-machinery .drd-mach-sub {
      font-size: .85rem;
      color: #00a651;
      font-weight: 600;
      margin-bottom: .65rem;
    }
    #our-machinery .drd-mach-body p {
      font-size: .92rem;
      color: #4b5563;
      margin-bottom: .75rem;
      line-height: 1.55;
    }
    #our-machinery .drd-mach-specs {
      list-style: none;
      padding: 0;
      margin: auto 0 0 0;
      border-top: 1px dashed #e5e7eb;
      padding-top: .75rem;
      font-size: .84rem;
      color: #374151;
    }
    #our-machinery .drd-mach-specs li {
      margin-bottom: 4px;
    }
    #our-machinery .drd-mach-cta-card {
      background: linear-gradient(135deg, #0b8744 0%, #00a651 100%);
      color: #fff;
      border-radius: 12px;
      padding: 2rem 1.5rem;
      height: 100%;
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      text-align: center;
    }
    #our-machinery .drd-mach-cta-card h3 {
      color: #fff;
      font-weight: 700;
      margin-bottom: .75rem;
    }
    #our-machinery .drd-mach-cta-card p {
      color: rgba(255, 255, 255, .92);
      font-size: .95rem;
      margin-bottom: 1.25rem;
    }
    #our-machinery .drd-mach-cta-btn {
      background: #f7941d;
      color: #fff;
      font-weight: 700;
      padding: 10px 24px;
      border-radius: 999px;
      text-decoration: none;
      transition: background .2s ease;
    }
    #our-machinery .drd-mach-cta-btn:hover {
      background: #e07d0a;
      color: #fff;
    }
  </style>

  <div class="container">
    @php $mach = __('solutions_panels.machinery'); @endphp
    <div class="drd-mach-head">
      <h2 class="f1_color">OUR MACHINERY &amp; MANUFACTURING CAPACITY</h2>
      <p class="text-muted mb-2">{{ $mach['sub'] }}</p>
      <div class="dot-1"><i></i></div>
    </div>

    <div class="drd-mach-filters" role="tablist" aria-label="Machinery Categories">
      <button type="button" class="drd-mach-filter-btn is-active" data-mach-filter="all">{{ $mach['filter_all'] }}</button>
      <button type="button" class="drd-mach-filter-btn" data-mach-filter="milling">CNC Milling (2)</button>
      <button type="button" class="drd-mach-filter-btn" data-mach-filter="lathe">CNC Lathe (3)</button>
    </div>

    <div class="row">
      <div class="col-md-6 col-lg-4 mb-4 drd-mach-item" data-mach-cat="milling">
        <div class="drd-mach-card">
          <div class="drd-mach-img-wrap">
            <img src="/frontend/img/machinery/okuma-howa-millac-852v.jpg" alt="OKUMA &amp; HOWA MILLAC 852V Vertical CNC Machining Center" loading="lazy">
            <span class="drd-mach-badge milling">CNC Milling</span>
          </div>
          <div class="drd-mach-body">
            <h3>OKUMA &amp; HOWA MILLAC 852V</h3>
            <div class="drd-mach-sub">Vertical CNC Machining Center</div>
            <p>{{ $mach['m1_desc'] }}</p>
            <ul class="drd-mach-specs">
              <li>{{ $mach['m1_s1'] }}</li>
              <li>{{ $mach['m1_s2'] }}</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4 drd-mach-item" data-mach-cat="milling">
        <div class="drd-mach-card">
          <div class="drd-mach-img-wrap">
            <img src="/frontend/img/machinery/victor-taichung-vcenter-85-1.jpg" alt="Victor Taichung Vcenter-85 CNC Machining Center" loading="lazy">
            <span class="drd-mach-badge milling">CNC Milling</span>
          </div>
          <div class="drd-mach-body">
            <h3>Victor Taichung Vcenter-85 <span class="badge badge-light border ml-1" style="font-size: 0.72rem; vertical-align: middle;">2 Units</span></h3>
            <div class="drd-mach-sub">Vertical CNC Machining Center</div>
            <p>{{ $mach['m2_desc'] }}</p>
            <ul class="drd-mach-specs">
              <li>{{ $mach['m2_s1'] }}</li>
              <li>{{ $mach['m2_s2'] }}</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4 drd-mach-item" data-mach-cat="lathe">
        <div class="drd-mach-card">
          <div class="drd-mach-img-wrap">
            <img src="/frontend/img/machinery/okuma-lb15.jpg" alt="OKUMA LB15 CNC Lathe" loading="lazy">
            <span class="drd-mach-badge lathe">CNC Lathe</span>
          </div>
          <div class="drd-mach-body">
            <h3>OKUMA LB15</h3>
            <div class="drd-mach-sub">Precision CNC Turning Center</div>
            <p>{{ $mach['m3_desc'] }}</p>
            <ul class="drd-mach-specs">
              <li>{{ $mach['m3_s1'] }}</li>
              <li>{{ $mach['m3_s2'] }}</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4 drd-mach-item" data-mach-cat="lathe">
        <div class="drd-mach-card">
          <div class="drd-mach-img-wrap">
            <img src="/frontend/img/machinery/tecno-wasino-nc-bar.jpg" alt="TECNO WASINO JO-18 NC-BAR CNC Lathe" loading="lazy">
            <span class="drd-mach-badge lathe">CNC Lathe</span>
          </div>
          <div class="drd-mach-body">
            <h3>TECNO WASINO JO-18 (NC-BAR)</h3>
            <div class="drd-mach-sub">Bar-Fed CNC Lathe</div>
            <p>{{ $mach['m4_desc'] }}</p>
            <ul class="drd-mach-specs">
              <li>{{ $mach['m4_s1'] }}</li>
              <li>{{ $mach['m4_s2'] }}</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4 drd-mach-item" data-mach-cat="lathe">
        <div class="drd-mach-card">
          <div class="drd-mach-img-wrap">
            <img src="/frontend/img/machinery/mazak-quick-turn.jpg" alt="Mazak QUICK TURN CNC Lathe" loading="lazy">
            <span class="drd-mach-badge lathe">CNC Lathe</span>
          </div>
          <div class="drd-mach-body">
            <h3>Mazak QUICK TURN</h3>
            <div class="drd-mach-sub">Mazatrol CNC Turning Center</div>
            <p>{{ $mach['m5_desc'] }}</p>
            <ul class="drd-mach-specs">
              <li>{{ $mach['m5_s1'] }}</li>
              <li>{{ $mach['m5_s2'] }}</li>
            </ul>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4 mb-4">
        <div class="drd-mach-cta-card">
          <h3>{{ $mach['cta_title'] }}</h3>
          <p>{{ $mach['cta_desc'] }}</p>
          <a href="/contact" class="drd-mach-cta-btn">{{ $mach['cta_btn'] }}</a>
        </div>
      </div>
    </div>
  </div>
</section>

{{-- แถบ CTA ชวนติดต่อปรึกษาวิศวกรท้ายหน้า --}}
<section id="sol-cta" class="py-5 dr-mp-hide-in-mobile">
	<div class="container">
		<div class="dr-cta-banner">
			<div class="row align-items-center">
				<div class="col-lg-8 mb-3 mb-lg-0">
					<h2 class="h3 font-weight-bold text-white mb-2">{{ __('solutions_service.solutions.bottom_cta_title') }}</h2>
					<p class="mb-0" style="opacity: 0.9;">
						{{ __('solutions_service.solutions.bottom_cta_desc') }}
					</p>
				</div>
				<div class="col-lg-4 text-lg-right">
					<a href="/request-quote" class="btn dr-btn-cta px-4 py-3 mr-2 mb-2 mb-sm-0">
						{{ __('solutions_service.solutions.bottom_cta_quote') }}
					</a>
					<a href="/contact" class="btn btn-outline-light px-4 py-3">
						{{ __('solutions_service.solutions.bottom_cta_contact') }}
					</a>
				</div>
			</div>
		</div>
	</div>
</section>

<script>
  (function () {
    var machSection = document.getElementById('our-machinery');
    if (machSection) {
      var filterBtns = machSection.querySelectorAll('[data-mach-filter]');
      var machItems = machSection.querySelectorAll('.drd-mach-item');
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var cat = btn.getAttribute('data-mach-filter');
          filterBtns.forEach(function (b) { b.classList.remove('is-active'); });
          btn.classList.add('is-active');
          machItems.forEach(function (item) {
            if (cat === 'all' || item.getAttribute('data-mach-cat') === cat) {
              item.style.display = '';
            } else {
              item.style.display = 'none';
            }
          });
        });
      });
    }

    var root = document.getElementById('our-services');
    if (!root) return;

    function pauseAllVideos() {
      root.querySelectorAll('video').forEach(function (v) {
        if (!v.paused) v.pause();
      });
    }

    var tabs = root.querySelectorAll('[data-srv-tab]');
    var panels = root.querySelectorAll('.drd-srv-panel');
    tabs.forEach(function (tab) {
      tab.addEventListener('click', function () {
        pauseAllVideos();
        var targetId = tab.getAttribute('data-srv-tab');
        tabs.forEach(function (t) {
          t.classList.remove('is-active');
          t.setAttribute('aria-selected', 'false');
        });
        panels.forEach(function (p) {
          p.classList.remove('is-active');
        });
        tab.classList.add('is-active');
        tab.setAttribute('aria-selected', 'true');
        var target = document.getElementById(targetId);
        if (target) target.classList.add('is-active');
      });
    });

    var machineBtns = root.querySelectorAll('[data-machine]');
    var machineDetails = root.querySelectorAll('.drd-machine-detail');
    machineBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        pauseAllVideos();
        var targetId = btn.getAttribute('data-machine');
        machineBtns.forEach(function (b) {
          b.classList.remove('is-active');
        });
        machineDetails.forEach(function (d) {
          d.classList.remove('is-active');
        });
        btn.classList.add('is-active');
        var target = document.getElementById(targetId);
        if (target) target.classList.add('is-active');
      });
    });
  })();
</script>

@php
	$timelineSections = [
		['id' => 'sol-overview', 'label' => __('solutions_service.solutions.tl_overview')],
		['id' => 'our-services', 'label' => __('solutions_service.solutions.tl_services')],
	];
	if (!empty($projectShowcases)) {
		$timelineSections[] = ['id' => 'sol-showcase', 'label' => __('solutions_service.solutions.tl_showcase')];
	}
	$timelineSections[] = ['id' => 'our-machinery', 'label' => __('solutions_service.solutions.tl_machinery')];
	$timelineSections[] = ['id' => 'sol-cta', 'label' => __('solutions_service.solutions.tl_cta')];
@endphp

@include('frontend.partials.section_timeline', [
	'sections' => $timelineSections
])
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (หน้าโซลูชัน) --}}
@section('mobile_portrait_content')
	{{-- 1. Dark Navy Hero Summary Card --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 6px;">
		<span class="dr-mp-badge-emerald" style="align-self: flex-start;">{{ __('solutions_service.solutions.mp_hero_badge') }}</span>
		<h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff; line-height: 1.25;">{{ __('solutions_service.solutions.mp_hero_title') }}</h1>
		<p style="margin: 0; font-size: 12px; color: #eff1f0; line-height: 1.5;">
			{{ __('solutions_service.solutions.mp_hero_desc') }}
		</p>
	</section>

	{{-- 2. Filter Chips + Delivered Case Study Cards --}}
	@if(!empty($projectShowcases))
		<section aria-label="{{ __('solutions_service.solutions.mp_hero_title') }}" style="display: flex; flex-direction: column; gap: 10px;">
			<div class="dr-mp-chips-row" role="tablist" aria-label="{{ __('solutions_service.solutions.tl_showcase') }}">
				<button type="button" data-filter="all" class="dr-mp-chip dr-mp-proj-chip is-active">{{ __('solutions_service.solutions.mp_filter_all', ['count' => count($projectShowcases)]) }}</button>
				<button type="button" data-filter="Motion & Machine Build" class="dr-mp-chip dr-mp-proj-chip">Motion &amp; Machine</button>
				<button type="button" data-filter="Process & Gas Control" class="dr-mp-chip dr-mp-proj-chip">Process &amp; Gas</button>
				<button type="button" data-filter="Conveyor & Automation" class="dr-mp-chip dr-mp-proj-chip">Conveyor</button>
				<button type="button" data-filter="Custom Machine Design" class="dr-mp-chip dr-mp-proj-chip">Custom Design</button>
			</div>

			<div style="display: flex; flex-direction: column; gap: 12px;">
				@foreach($projectShowcases as $sIdx => $proj)
					<article data-category="{{ $proj['category'] ?? '' }}" class="dr-mp-card dr-mp-proj-card" style="padding: 12px; display: flex; flex-direction: column; gap: 10px;">
						<div onclick="if(typeof drOpenShowcaseModal === 'function'){ drOpenShowcaseModal({{ $sIdx }}); }" style="position: relative; border-radius: 10px; background: #f2f4f3; overflow: hidden; aspect-ratio: 16 / 10; cursor: pointer;">
							<img src="{{ $proj['image'] ?? '/frontend/img/p12.png' }}" alt="{{ $proj['title'] }}" style="width: 100%; height: 100%; object-fit: cover; display: block;">
							<span class="dr-mp-badge-emerald" style="position: absolute; top: 8px; left: 8px;">{{ strtoupper($proj['category'] ?? 'AUTOMATION') }}</span>
						</div>
						<div style="display: flex; flex-direction: column; gap: 4px;">
							<h2 onclick="if(typeof drOpenShowcaseModal === 'function'){ drOpenShowcaseModal({{ $sIdx }}); }" style="margin: 0; font-size: 15.5px; font-weight: 700; color: #191c1c; line-height: 1.3; cursor: pointer;">{{ $proj['title'] }}</h2>
							<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ $proj['summary'] ?? '' }}</p>
						</div>
						<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; padding-top: 8px; border-top: 1px solid #becabc;">
							<span class="dr-mp-mono dr-mp-tabular" style="font-size: 11px; color: #005f2e; font-weight: 600;">{{ $proj['specs'][0] ?? 'TURNKEY' }}</span>
							<a href="/request-quote" class="dr-mp-btn-orange" style="padding: 6px 12px; font-size: 11.5px;">{{ __('solutions_service.solutions.mp_quote_similar') }}</a>
						</div>
					</article>
				@endforeach
			</div>
		</section>

		<script>
			(function () {
				var chips = document.querySelectorAll('.dr-mp-proj-chip');
				var cards = document.querySelectorAll('.dr-mp-proj-card');
				chips.forEach(function (chip) {
					chip.addEventListener('click', function () {
						var f = chip.getAttribute('data-filter');
						chips.forEach(function (c) { c.classList.remove('is-active'); });
						chip.classList.add('is-active');
						cards.forEach(function (card) {
							card.hidden = f !== 'all' && card.getAttribute('data-category') !== f;
						});
					});
				});
			})();
		</script>
	@endif

	{{-- 3. Proof Items + Quick Consultation --}}
	<section aria-label="{{ __('solutions_service.solutions.tl_overview') }}" style="display: flex; flex-direction: column; gap: 8px;">
		<div class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 10px; background: linear-gradient(135deg, #0b3d20 0%, #162231 100%); color: #ffffff; border-color: #0b3d20;">
			<div style="display: flex; flex-direction: column; gap: 8px;">
				<div style="border-left: 3px solid #a5ffb8; padding-left: 10px;">
					<div style="font-size: 14px; font-weight: 700; color: #ffffff;">{{ __('solutions_service.solutions.proof_1_title') }}</div>
					<div style="font-size: 11.5px; color: #dce8e0;">{{ __('solutions_service.solutions.proof_1_sub') }}</div>
				</div>
				<div style="border-left: 3px solid #a5ffb8; padding-left: 10px;">
					<div style="font-size: 14px; font-weight: 700; color: #ffffff;">{{ __('solutions_service.solutions.mp_proof_2_title') }}</div>
					<div style="font-size: 11.5px; color: #dce8e0;">{{ __('solutions_service.solutions.mp_proof_2_sub') }}</div>
				</div>
				<div style="border-left: 3px solid #a5ffb8; padding-left: 10px;">
					<div style="font-size: 14px; font-weight: 700; color: #ffffff;">{{ __('solutions_service.solutions.mp_proof_3_title') }}</div>
					<div style="font-size: 11.5px; color: #dce8e0;">{{ __('solutions_service.solutions.mp_proof_3_sub') }}</div>
				</div>
			</div>
			<a href="/request-quote" class="dr-mp-btn-orange" style="width: 100%; padding: 9px 14px;">
				<span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">request_quote</span>
				<span>{{ __('solutions_service.solutions.mp_send_brief') }}</span>
			</a>
		</div>
	</section>

	{{-- 4. Solutions Catalog from DB (if populated) --}}
	@if(!empty($myContent) && count($myContent) > 0)
		<section aria-label="{{ __('solutions_service.solutions.mp_catalog_title') }}" style="display: flex; flex-direction: column; gap: 8px;">
			<div class="dr-mp-section-head">
				<h2 class="dr-mp-section-title">{{ __('solutions_service.solutions.mp_catalog_title') }}</h2>
				<span class="dr-mp-tabular" style="font-size: 11.5px; color: #3f493f;">{{ __('solutions_service.solutions.mp_catalog_count', ['count' => count($myContent)]) }}</span>
			</div>
			<div style="display: flex; flex-direction: column; gap: 8px;">
				@foreach($myContent as $sol)
					<article class="dr-mp-card" style="padding: 0; overflow: hidden; display: flex; flex-direction: column;">
						<a href="/solution/{{ $sol->id }}" style="text-decoration: none; display: block; background: #f2f4f3; padding: 10px; text-align: center;">
							<img src="/backend/img/solutions/solution_{{ $sol->id }}/{{ $sol->img }}" alt="{{ dr_t_field($sol, 'name') }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 100%; height: 150px; object-fit: contain;">
						</a>
						<div style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
							<div>
								<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">SOLUTIONS • MADE TO ORDER</span>
								<h3 style="margin: 2px 0 4px; font-size: 15.5px; font-weight: 700; color: #191c1c;">{{ dr_t_field($sol, 'name') }}</h3>
								<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">{{ dr_t_field($sol, 'about') }}</p>
							</div>
							<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
								<a href="/solution/{{ $sol->id }}" class="dr-mp-btn-outline-emerald" style="width: 100%; padding: 8px;">{{ __('solutions_service.solutions.mp_details') }}</a>
								<a href="/request-quote?solution_id={{ $sol->id }}" class="dr-mp-btn-orange" style="width: 100%; padding: 8px;">{{ __('solutions_service.solutions.mp_request_quote') }}</a>
							</div>
						</div>
					</article>
				@endforeach
			</div>
		</section>
	@endif
@endsection

@section('mobile_portrait_after')
	{{-- Dark Emerald Engineer Consultation Banner --}}
	<section class="dr-mp-promo-row">
		<div style="display: flex; flex-direction: column; gap: 2px;">
			<span style="font-size: 14.5px; font-weight: 700; color: #ffffff;">{{ __('solutions_service.solutions.mp_bottom_title') }}</span>
			<span style="font-size: 11.5px; color: #a5ffb8;">{{ __('solutions_service.solutions.mp_bottom_sub') }}</span>
		</div>
		<a href="/request-quote" class="dr-mp-btn-outline-light" style="flex-shrink: 0; padding: 8px 14px; font-size: 12px;">
			<span>{{ __('solutions_service.solutions.mp_send_file') }}</span>
			<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">arrow_forward</span>
		</a>
	</section>
@endsection