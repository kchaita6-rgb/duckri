{{-- หน้ารวมบทความทั้งหมด (Blog Listing) — รองรับการค้นหา กรองตามปฏิทินวันที่ และจัดเรียงบทความล่าสุดก่อน (รองรับ Desktop และ Mobile Portrait) --}}
@extends('frontend.layouts.default')
@section('content')
    <style>
        :root {
            --drd-ink: #0f172a;
            --drd-ink-soft: #334155;
            --drd-muted: #64748b;
            --drd-surface: #ffffff;
            --drd-canvas: #f8fafc;
            --drd-border: #e2e8f0;
            --drd-accent: #0284c7;
            --drd-accent-dark: #0369a1;
            --drd-glow: #38bdf8;
        }

        .drd-blogs-section {
            background-color: var(--drd-canvas);
            padding: 2.5rem 0 4rem;
        }

        /* ----------------------------------------------------------
         * Search Bar Motion:
         * "Tap the bar: the title slides away, the bar rises, Cancel slides in."
         * ---------------------------------------------------------- */
        .drd-search-stage {
            position: relative;
            margin-bottom: 1.75rem;
        }

        .drd-search-title-wrap {
            overflow: hidden;
            max-height: 48px;
            margin-bottom: 0.75rem;
            opacity: 1;
            transform: translateY(0);
            transition:
                transform 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.26s ease,
                max-height 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                margin-bottom 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .drd-search-stage.is-active .drd-search-title-wrap {
            transform: translateY(-16px);
            opacity: 0;
            max-height: 0;
            margin-bottom: 0;
            pointer-events: none;
        }

        .drd-search-heading {
            font-size: 1.35rem;
            font-weight: 700;
            color: var(--drd-ink);
            margin: 0;
            letter-spacing: -0.01em;
        }

        .drd-search-row {
            display: flex;
            align-items: center;
            gap: 0;
            transform: translateY(0);
            transition: transform 0.36s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .drd-search-stage.is-active .drd-search-row {
            transform: translateY(-6px);
        }

        .drd-search-bar {
            position: relative;
            flex: 1 1 auto;
            display: flex;
            align-items: center;
            background: var(--drd-surface);
            border: 1.5px solid var(--drd-border);
            border-radius: 12px;
            padding: 0.25rem 0.75rem 0.25rem 1rem;
            box-shadow: 0 2px 6px rgba(15, 23, 42, 0.04);
            transition:
                border-color 0.25s ease,
                box-shadow 0.36s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .drd-search-stage.is-active .drd-search-bar {
            border-color: var(--drd-accent);
            box-shadow: 0 14px 30px -10px rgba(2, 132, 199, 0.22), 0 4px 10px -4px rgba(15, 23, 42, 0.08);
        }

        .drd-search-icon-btn {
            border: 0;
            background: transparent;
            color: var(--drd-muted);
            min-width: 44px;
            min-height: 44px;
            padding: 0.35rem 0.5rem;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: color 0.2s ease;
        }

        .drd-search-stage.is-active .drd-search-icon-btn,
        .drd-search-icon-btn:hover {
            color: var(--drd-accent);
        }

        .drd-search-input {
            width: 100%;
            border: 0 !important;
            outline: none !important;
            box-shadow: none !important;
            background: transparent !important;
            font-size: 0.98rem;
            color: var(--drd-ink);
            height: 42px;
            padding: 0 0.25rem;
        }

        .drd-search-input::placeholder {
            color: var(--drd-muted);
        }

        .drd-search-cancel {
            flex: 0 0 auto;
            max-width: 0;
            opacity: 0;
            overflow: hidden;
            white-space: nowrap;
            border: 0;
            background: transparent;
            color: var(--drd-accent);
            font-weight: 600;
            font-size: 0.95rem;
            padding: 0;
            margin-left: 0;
            cursor: pointer;
            transform: translateX(18px);
            pointer-events: none;
            transition:
                max-width 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.28s ease,
                transform 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                margin-left 0.34s cubic-bezier(0.22, 1, 0.36, 1),
                padding 0.34s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .drd-search-stage.is-active .drd-search-cancel {
            max-width: 96px;
            opacity: 1;
            margin-left: 0.65rem;
            padding: 0.45rem 0.65rem;
            transform: translateX(0);
            pointer-events: auto;
        }

        .drd-search-cancel:hover {
            color: var(--drd-accent-dark);
        }

        /* ----------------------------------------------------------
         * Active Filter Summary Bar
         * ---------------------------------------------------------- */
        .drd-active-filters {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1.25rem;
            font-size: 0.875rem;
            color: var(--drd-ink-soft);
        }

        .drd-filter-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            background: #e0f2fe;
            color: #0369a1;
            border: 1px solid #bae6fd;
            border-radius: 999px;
            padding: 0.25rem 0.75rem;
            font-weight: 600;
            font-size: 0.82rem;
        }

        .drd-filter-chip a {
            color: #0369a1;
            text-decoration: none;
            font-weight: 700;
            line-height: 1;
        }

        .drd-filter-chip a:hover {
            color: var(--drd-ink);
        }

        /* ----------------------------------------------------------
         * Article Cards (Latest First Editorial Feed)
         * ---------------------------------------------------------- */
        .drd-article-card {
            background: var(--drd-surface);
            border: 1px solid var(--drd-border);
            border-radius: 14px;
            padding: 1.25rem;
            margin-bottom: 1.25rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .drd-article-card:hover {
            border-color: #cbd5e1;
            box-shadow: 0 10px 24px -16px rgba(15, 23, 42, 0.2);
        }

        .drd-article-thumb-wrap {
            border-radius: 10px;
            overflow: hidden;
            background: #f1f5f9;
            aspect-ratio: 4 / 3;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .drd-article-thumb {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .drd-article-meta {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.84rem;
            color: var(--drd-muted);
            font-variant-numeric: tabular-nums;
            margin-bottom: 0.45rem;
        }

        .drd-latest-pill {
            background: #e0f2fe;
            color: var(--drd-accent-dark);
            font-size: 0.74rem;
            font-weight: 700;
            padding: 0.15rem 0.55rem;
            border-radius: 999px;
        }

        .drd-article-title {
            font-size: 1.2rem;
            font-weight: 700;
            line-height: 1.45;
            color: var(--drd-ink);
            margin-bottom: 0.55rem;
        }

        .drd-article-title a {
            color: inherit;
            text-decoration: none;
        }

        .drd-article-title a:hover {
            color: var(--drd-accent);
        }

        .drd-article-desc {
            font-size: 0.94rem;
            line-height: 1.7;
            color: var(--drd-ink-soft);
            margin-bottom: 1rem;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .drd-read-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            background: var(--drd-accent);
            color: #ffffff !important;
            border-radius: 8px;
            padding: 0.48rem 1rem;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none !important;
            transition: background-color 0.2s ease;
        }

        .drd-read-btn:hover {
            background: var(--drd-accent-dark);
        }

        /* ----------------------------------------------------------
         * Date Filter Calendar & Motion:
         * "A glowing ring traces around the tapped day, then fills it with color."
         * ---------------------------------------------------------- */
        .drd-calendar-card {
            background: var(--drd-surface);
            border: 1px solid var(--drd-border);
            border-radius: 14px;
            padding: 1.25rem;
            position: sticky;
            top: 96px;
        }

        .drd-calendar-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 0.85rem;
        }

        .drd-calendar-title {
            font-size: 1rem;
            font-weight: 700;
            color: var(--drd-ink);
            margin: 0;
        }

        .drd-calendar-nav {
            display: flex;
            align-items: center;
            gap: 0.35rem;
        }

        .drd-cal-nav-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            border: 1px solid var(--drd-border);
            background: var(--drd-surface);
            color: var(--drd-ink-soft);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: border-color 0.2s ease, color 0.2s ease;
        }

        .drd-cal-nav-btn:hover {
            border-color: var(--drd-accent);
            color: var(--drd-accent);
        }

        .drd-cal-month-label {
            font-size: 0.92rem;
            font-weight: 600;
            color: var(--drd-ink);
            text-align: center;
            margin-bottom: 0.65rem;
        }

        .drd-cal-weekdays,
        .drd-cal-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 4px;
            text-align: center;
        }

        .drd-cal-weekdays span {
            font-size: 0.74rem;
            font-weight: 600;
            color: var(--drd-muted);
            padding-bottom: 0.35rem;
        }

        .drd-cal-day-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            aspect-ratio: 1 / 1;
        }

        .drd-cal-day {
            position: relative;
            width: 38px;
            height: 38px;
            min-width: 38px;
            min-height: 38px;
            border: 0;
            border-radius: 50%;
            background: transparent;
            color: var(--drd-ink-soft);
            font-size: 0.85rem;
            font-weight: 500;
            font-variant-numeric: tabular-nums;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0;
            transition: color 0.22s ease, background-color 0.28s ease;
        }

        .drd-cal-day:hover:not(.is-filled) {
            background: #f1f5f9;
            color: var(--drd-ink);
        }

        .drd-cal-day.has-article {
            font-weight: 700;
            color: var(--drd-ink);
        }

        .drd-cal-day.has-article::after {
            content: "";
            position: absolute;
            bottom: 4px;
            left: 50%;
            transform: translateX(-50%);
            width: 4px;
            height: 4px;
            border-radius: 50%;
            background: var(--drd-accent);
            transition: opacity 0.2s ease;
        }

        .drd-cal-day.is-filled::after,
        .drd-cal-day.is-tracing::after {
            opacity: 0;
        }

        .drd-day-fill {
            position: absolute;
            inset: 3px;
            border-radius: 50%;
            background: var(--drd-accent);
            transform: scale(0.35);
            opacity: 0;
            z-index: 0;
            transition:
                transform 0.28s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.22s ease;
        }

        .drd-day-num {
            position: relative;
            z-index: 2;
        }

        .drd-day-ring {
            position: absolute;
            inset: 0;
            width: 38px;
            height: 38px;
            transform: rotate(-90deg);
            pointer-events: none;
            z-index: 1;
        }

        .drd-day-ring circle {
            fill: none;
            stroke: var(--drd-glow);
            stroke-width: 2.4;
            stroke-linecap: round;
            stroke-dasharray: 106.81;
            stroke-dashoffset: 106.81;
            opacity: 0;
            filter: drop-shadow(0 0 5px rgba(56, 189, 248, 0.85));
        }

        .drd-cal-day.is-tracing .drd-day-ring circle {
            opacity: 1;
            animation: drdRingTrace 0.36s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }

        .drd-cal-day.is-filled {
            color: #ffffff;
            font-weight: 700;
        }

        .drd-cal-day.is-filled .drd-day-fill {
            transform: scale(1);
            opacity: 1;
        }

        .drd-cal-day.is-filled .drd-day-ring circle {
            opacity: 0.75;
            stroke: var(--drd-glow);
            stroke-dashoffset: 0;
        }

        @keyframes drdRingTrace {
            0% {
                stroke-dashoffset: 106.81;
            }

            100% {
                stroke-dashoffset: 0;
            }
        }

        .drd-calendar-footer {
            margin-top: 0.9rem;
            padding-top: 0.85rem;
            border-top: 1px solid var(--drd-border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.8rem;
            color: var(--drd-muted);
        }

        .drd-calendar-legend {
            display: inline-flex;
            align-items: center;
            gap: 0.35rem;
        }

        .drd-legend-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: var(--drd-accent);
            display: inline-block;
        }

        .drd-clear-date-link {
            color: var(--drd-accent);
            font-weight: 600;
            text-decoration: none;
        }

        .drd-clear-date-link:hover {
            text-decoration: underline;
        }

        @media (prefers-reduced-motion: reduce) {

            .drd-search-title-wrap,
            .drd-search-row,
            .drd-search-bar,
            .drd-search-cancel,
            .drd-day-fill,
            .drd-cal-day {
                transition: none !important;
            }

            .drd-cal-day.is-tracing .drd-day-ring circle {
                animation: none !important;
                stroke-dashoffset: 0;
            }
        }
    </style>

    {{-- ส่วน Hero Banner และ Breadcrumb --}}
    <div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('blog_ui.listing.breadcrumb') }}</a></span></p>
                    <h1 class="mb-0 bread">{{ __('blog_ui.listing.hero_title') }}</h1>
                </div>
            </div>
        </div>
    </div>

    @php
        $hasSearch = !empty($search_text);
        $hasDateFilter = !empty($filter_date);
        $availableDatesList = $availableDates ?? [];
        $initialCalDate = $hasDateFilter
            ? $filter_date
            : (!empty($availableDatesList[0]) ? $availableDatesList[0] : date('Y-m-d'));
    @endphp

    {{-- ส่วนหลักหน้ารวมบทความ: ช่องค้นหา รายการบทความ และปฏิทินกรองวันที่ --}}
    <section class="ftco-section ftco-degree-bg drd-blogs-section">
        <div class="container">
            <div class="row">
                {{-- Main Content: Search + Latest-First Articles --}}
                <div class="col-lg-8">
                    <form action="/blogs" method="GET" id="drdBlogFilterForm">
                        <input type="hidden" name="filter_date" id="drdFilterDateInput" value="{{ $filter_date ?? '' }}">

                        <div class="drd-search-stage {{ $hasSearch ? 'is-active' : '' }}" id="drdSearchStage">
                            <div class="drd-search-title-wrap">
                                <h2 class="drd-search-heading">{{ __('blog_ui.listing.search_heading') }}</h2>
                            </div>
                            <div class="drd-search-row">
                                <div class="drd-search-bar">
                                    <button type="submit" class="drd-search-icon-btn" aria-label="{{ __('blog_ui.listing.search_aria') }}">
                                        <span class="icon ion-ios-search" style="font-size: 1.15rem;"></span>
                                    </button>
                                    <input type="text" class="drd-search-input" id="drdSearchInput" name="search_text"
                                        value="{{ $search_text }}"
                                        placeholder="{{ __('blog_ui.listing.search_placeholder') }}" autocomplete="off">
                                </div>
                                <button type="button" class="drd-search-cancel" id="drdSearchCancelBtn">
                                    {{ __('blog_ui.listing.search_cancel') }}
                                </button>
                            </div>
                        </div>
                    </form>

                    @if($hasSearch || $hasDateFilter)
                        <div class="drd-active-filters">
                            <span>{{ __('blog_ui.listing.active_filters') }}</span>
                            @if($hasSearch)
                                <span class="drd-filter-chip">
                                    {{ __('blog_ui.listing.filter_keyword') }} "{{ $search_text }}"
                                    <a href="/blogs{{ $hasDateFilter ? '?filter_date=' . urlencode($filter_date) : '' }}"
                                        title="{{ __('blog_ui.listing.clear_keyword') }}">&times;</a>
                                </span>
                            @endif
                            @if($hasDateFilter)
                                <span class="drd-filter-chip">
                                    {{ __('blog_ui.listing.filter_date') }} {{ $filter_date }}
                                    <a href="/blogs{{ $hasSearch ? '?search_text=' . urlencode($search_text) : '' }}"
                                        title="{{ __('blog_ui.listing.clear_date') }}">&times;</a>
                                </span>
                            @endif
                        </div>
                    @endif

                    @forelse($myContent as $key => $value)
                        @php
                            $bTitle = dr_t_field($value, 'title');
                            $bDesc = dr_t_field($value, 'description');
                        @endphp
                        <article class="drd-article-card ftco-animate">
                            <div class="row align-items-center">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    @php
                                        $blogUrlSlug = ((int)$value->id === 9) ? 'fujimac_drd' : (((int)$value->id === 15) ? 'ElectricActuator' : $value->id);
                                        $blogThumb = !empty($value->img)
                                            ? $value->img
                                            : ((int)$value->id === 15 ? '01_toyo_gth8-rbg.png' : '');
                                        $blogThumbSrc = ((int)$value->id === 16)
                                            ? '/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg'
                                            : '/backend/img/blogs/blog_' . $value->id . '/' . $blogThumb;
                                    @endphp
                                    <a href="/blog/{{ $blogUrlSlug }}" class="drd-article-thumb-wrap">
                                        <img class="drd-article-thumb"
                                            src="{{ $blogThumbSrc }}"
                                            @if((int)$value->id === 15) style="object-fit: contain; padding: 0.5rem;" @endif
                                            alt="{{ $bTitle }}">
                                    </a>
                                </div>
                                <div class="col-md-8">
                                    <div class="drd-article-meta">
                                        <span><i class="fa fa-calendar-o mr-1" aria-hidden="true"></i>
                                            {{ \Carbon\Carbon::parse($value->created_at)->format('d M Y') }}</span>
                                        @if($currentPage == 1 && $key === 0 && !$hasSearch && !$hasDateFilter)
                                            <span class="drd-latest-pill">{{ __('blog_ui.listing.latest') }}</span>
                                        @endif
                                    </div>
                                    <h2 class="drd-article-title">
                                        <a href="/blog/{{ $blogUrlSlug }}">{{ $bTitle }}</a>
                                    </h2>
                                    <p class="drd-article-desc">{{ $bDesc }}</p>
                                    <a href="/blog/{{ $blogUrlSlug }}" class="drd-read-btn">
                                        {{ __('blog_ui.listing.read_more') }} <span aria-hidden="true">&rsaquo;</span>
                                    </a>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="drd-article-card text-center py-5">
                            <p class="mb-2 font-weight-bold text-dark">{{ __('blog_ui.listing.empty_title') }}</p>
                            <p class="text-muted mb-3">
                                @if($hasDateFilter)
                                    {{ __('blog_ui.listing.empty_date', ['date' => $filter_date]) }}
                                @elseif($hasSearch)
                                    {{ __('blog_ui.listing.empty_search', ['query' => $search_text]) }}
                                @endif
                            </p>
                            <a href="/blogs" class="drd-read-btn">{{ __('blog_ui.listing.view_all') }}</a>
                        </div>
                    @endforelse

                    @if($totalPage > 0)
                        @php
                            $extraQuery = '';
                            if ($hasSearch) {
                                $extraQuery .= '&search_text=' . urlencode($search_text);
                            }
                            if ($hasDateFilter) {
                                $extraQuery .= '&filter_date=' . urlencode($filter_date);
                            }
                        @endphp
                        <div class="row mt-4">
                            <div class="col text-center">
                                <div class="block-27">
                                    <ul>
                                        <li><a
                                                href="/blogs?page={{ ($currentPage > 1) ? ($currentPage - 1) : 1 }}{{ $extraQuery }}">&lt;</a>
                                        </li>
                                        @for($i = 1; $i <= $totalPage; $i++)
                                            <li class="{{ ($i == $currentPage) ? 'active' : '' }}"><a
                                                    href="/blogs?page={{ $i }}{{ $extraQuery }}">{{ $i }}</a></li>
                                        @endfor
                                        <li><a
                                                href="/blogs?page={{ ($currentPage < $totalPage) ? ($currentPage + 1) : $totalPage }}{{ $extraQuery }}">&gt;</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                {{-- Sidebar: Interactive Date Filter Calendar --}}
                <div class="col-lg-4 mt-4 mt-lg-0">
                    <aside class="drd-calendar-card" aria-label="{{ __('blog_ui.listing.cal_aria') }}">
                        <div class="drd-calendar-header">
                            <h3 class="drd-calendar-title">{{ __('blog_ui.listing.cal_title') }}</h3>
                            <div class="drd-calendar-nav">
                                <button type="button" class="drd-cal-nav-btn" id="drdCalPrevBtn" aria-label="{{ __('blog_ui.listing.cal_prev') }}">
                                    <i class="fa fa-chevron-left" aria-hidden="true"></i>
                                </button>
                                <button type="button" class="drd-cal-nav-btn" id="drdCalNextBtn" aria-label="{{ __('blog_ui.listing.cal_next') }}">
                                    <i class="fa fa-chevron-right" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>

                        <div class="drd-cal-month-label" id="drdCalMonthLabel"></div>

                        <div class="drd-cal-weekdays">
                            @foreach(__('blog_ui.listing.weekdays') as $wd)
                                <span>{{ $wd }}</span>
                            @endforeach
                        </div>

                        <div class="drd-cal-grid" id="drdCalGrid"></div>

                        <div class="drd-calendar-footer">
                            <span class="drd-calendar-legend">
                                <span class="drd-legend-dot"></span> {{ __('blog_ui.listing.cal_legend') }}
                            </span>
                            @if($hasDateFilter)
                                <a href="/blogs{{ $hasSearch ? '?search_text=' . urlencode($search_text) : '' }}"
                                    class="drd-clear-date-link">
                                    {{ __('blog_ui.listing.cal_show_all') }}
                                </a>
                            @else
                                <span>{{ __('blog_ui.listing.cal_latest_first') }}</span>
                            @endif
                        </div>
                    </aside>
                </div>
            </div>
        </div>
    </section>

    {{-- สคริปต์ปฏิทินกรองบทความตามวันที่และค้นหา --}}
    <script>
        (function () {
            // ----------------------------------------------------------
            // 1. Search Bar Motion
            //    Tap the bar -> title slides away, bar rises, Cancel slides in.
            // ----------------------------------------------------------
            var searchStage = document.getElementById('drdSearchStage');
            var searchInput = document.getElementById('drdSearchInput');
            var cancelBtn = document.getElementById('drdSearchCancelBtn');
            var filterForm = document.getElementById('drdBlogFilterForm');
            var filterDateInput = document.getElementById('drdFilterDateInput');
            var hadInitialSearch = {{ $hasSearch ? 'true' : 'false' }};

            if (searchStage && searchInput && cancelBtn) {
                searchInput.addEventListener('focus', function () {
                    searchStage.classList.add('is-active');
                });

                searchStage.addEventListener('click', function (e) {
                    if (e.target !== cancelBtn) {
                        searchStage.classList.add('is-active');
                        searchInput.focus();
                    }
                });

                searchInput.addEventListener('blur', function () {
                    setTimeout(function () {
                        if (document.activeElement !== cancelBtn && searchInput.value.trim() === '' && !hadInitialSearch) {
                            searchStage.classList.remove('is-active');
                        }
                    }, 120);
                });

                cancelBtn.addEventListener('click', function () {
                    searchInput.value = '';
                    if (hadInitialSearch) {
                        filterForm.submit();
                        return;
                    }
                    searchInput.blur();
                    searchStage.classList.remove('is-active');
                });
            }

            // ----------------------------------------------------------
            // 2. Interactive Calendar Date Filter
            //    Motion: A glowing ring traces around the tapped day, then fills it with color.
            // ----------------------------------------------------------
            var availableDates = @json($availableDatesList);
            var availableSet = {};
            for (var i = 0; i < availableDates.length; i++) {
                availableSet[availableDates[i]] = true;
            }

            var selectedDate = @json($filter_date ?? '');
            var seedParts = @json($initialCalDate).split('-');
            var viewYear = parseInt(seedParts[0], 10) || new Date().getFullYear();
            var viewMonth = (parseInt(seedParts[1], 10) || (new Date().getMonth() + 1)) - 1; // 0-indexed

            var monthNames = @json(__('blog_ui.listing.months'));
            var useBuddhistYear = {{ dr_is_en() ? 'false' : 'true' }};
            var selectDayPrefix = @json(__('blog_ui.listing.cal_select_day'));

            var calGrid = document.getElementById('drdCalGrid');
            var calMonthLabel = document.getElementById('drdCalMonthLabel');
            var prevBtn = document.getElementById('drdCalPrevBtn');
            var nextBtn = document.getElementById('drdCalNextBtn');
            var isAnimatingSelection = false;

            function pad2(n) {
                return n < 10 ? '0' + n : String(n);
            }

            function renderCalendar() {
                if (!calGrid || !calMonthLabel) return;
                calMonthLabel.textContent = monthNames[viewMonth] + ' ' + (useBuddhistYear ? (viewYear + 543) : viewYear);
                calGrid.innerHTML = '';

                var firstDay = new Date(viewYear, viewMonth, 1).getDay();
                var daysInMonth = new Date(viewYear, viewMonth + 1, 0).getDate();

                for (var b = 0; b < firstDay; b++) {
                    var blank = document.createElement('div');
                    blank.className = 'drd-cal-day-wrap';
                    calGrid.appendChild(blank);
                }

                for (var d = 1; d <= daysInMonth; d++) {
                    var isoDate = viewYear + '-' + pad2(viewMonth + 1) + '-' + pad2(d);
                    var wrap = document.createElement('div');
                    wrap.className = 'drd-cal-day-wrap';

                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'drd-cal-day';
                    btn.setAttribute('data-date', isoDate);
                    btn.setAttribute('aria-label', selectDayPrefix + isoDate);

                    if (availableSet[isoDate]) {
                        btn.classList.add('has-article');
                    }
                    if (selectedDate === isoDate) {
                        btn.classList.add('is-filled');
                    }

                    btn.innerHTML =
                        '<span class="drd-day-fill"></span>' +
                        '<svg class="drd-day-ring" viewBox="0 0 38 38" aria-hidden="true">' +
                        '<circle cx="19" cy="19" r="17"></circle>' +
                        '</svg>' +
                        '<span class="drd-day-num">' + d + '</span>';

                    btn.addEventListener('click', handleDayTap);
                    wrap.appendChild(btn);
                    calGrid.appendChild(wrap);
                }
            }

            function handleDayTap(e) {
                if (isAnimatingSelection) return;
                var btn = e.currentTarget;
                var tappedDate = btn.getAttribute('data-date');
                if (!tappedDate) return;

                isAnimatingSelection = true;

                // Clear any previously filled day
                var prevFilled = calGrid.querySelectorAll('.drd-cal-day.is-filled, .drd-cal-day.is-tracing');
                for (var i = 0; i < prevFilled.length; i++) {
                    prevFilled[i].classList.remove('is-filled', 'is-tracing');
                }

                // Phase 1: Glowing ring traces around the tapped day
                void btn.offsetWidth; // trigger reflow for clean animation restart
                btn.classList.add('is-tracing');

                // Phase 2: Then fills it with color
                setTimeout(function () {
                    btn.classList.add('is-filled');
                }, 250);

                // Submit filter after motion completes
                setTimeout(function () {
                    filterDateInput.value = (selectedDate === tappedDate) ? '' : tappedDate;
                    filterForm.submit();
                }, 520);
            }

            if (prevBtn) {
                prevBtn.addEventListener('click', function () {
                    viewMonth--;
                    if (viewMonth < 0) {
                        viewMonth = 11;
                        viewYear--;
                    }
                    renderCalendar();
                });
            }

            if (nextBtn) {
                nextBtn.addEventListener('click', function () {
                    viewMonth++;
                    if (viewMonth > 11) {
                        viewMonth = 0;
                        viewYear++;
                    }
                    renderCalendar();
                });
            }

            renderCalendar();
        })();
    </script>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (รายการบทความ + ค้นหา) --}}
@section('mobile_portrait_content')
	{{-- Dark Navy Blog Header Card with Search & Date Filter (Matches Desktop) --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<span class="dr-mp-badge-emerald">ENGINEERING BLOG</span>
			<span class="dr-mp-tabular" style="font-size: 11.5px; color: #7bda93; font-weight: 600;">{{ __('blog_ui.listing.mp_count', ['count' => isset($myContent) ? count($myContent) : 0]) }}</span>
		</div>
		<h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff;">{{ __('blog_ui.listing.mp_heading') }}</h1>
		<form action="/blogs" method="get" role="search" style="display: flex; flex-direction: column; gap: 8px;">
			<div style="display: flex; align-items: center; width: 100%; border-radius: 9999px; background: #ffffff; padding: 4px 6px 4px 12px; gap: 6px;">
				<input name="search_text" type="search" value="{{ $search_text ?? '' }}" aria-label="{{ __('blog_ui.listing.search_aria') }}" placeholder="{{ __('blog_ui.listing.mp_search_placeholder') }}" style="flex: 1; min-width: 0; border: 0; outline: none; background: transparent; font-size: 13px; color: #191c1c; padding: 5px 0;">
				<button type="submit" aria-label="{{ __('blog_ui.listing.search_aria') }}" style="width: 32px; height: 32px; border-radius: 9999px; border: 0; background: #005f2e; color: #ffffff; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; cursor: pointer;">
					<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">search</span>
				</button>
			</div>

			@if(!empty($availableDates) && count($availableDates) > 0)
				<div style="display: flex; align-items: center; gap: 6px;">
					<label for="drMpBlogDateFilter" style="position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0,0,0,0);">{{ __('blog_ui.listing.cal_title') }}</label>
					<select id="drMpBlogDateFilter" name="filter_date" onchange="this.form.submit()" style="flex: 1; min-width: 0; border-radius: 10px; border: 1px solid rgba(190, 202, 188, 0.35); background: rgba(255, 255, 255, 0.12); color: #ffffff; padding: 7px 10px; font-size: 12px; font-weight: 600;">
						<option value="" style="color: #191c1c;">{{ __('blog_ui.listing.mp_all_dates', ['count' => count($availableDates)]) }}</option>
						@foreach($availableDates as $d)
							<option value="{{ $d }}" {{ ($filter_date ?? '') === $d ? 'selected' : '' }} style="color: #191c1c;">{{ __('blog_ui.listing.mp_date_prefix') }}{{ date('d/m/Y', strtotime($d)) }}</option>
						@endforeach
					</select>
					@if(!empty($filter_date) || !empty($search_text))
						<a href="/blogs" style="flex-shrink: 0; padding: 7px 12px; border-radius: 10px; background: #a43d00; color: #ffffff; font-size: 12px; font-weight: 600; text-decoration: none;">{{ __('blog_ui.listing.mp_clear_filter') }}</a>
					@endif
				</div>
			@endif
		</form>
	</section>

	{{-- Article List --}}
	<section aria-label="{{ __('blog_ui.listing.mp_list_aria') }}" style="display: flex; flex-direction: column; gap: 10px;">
		@if(!empty($myContent) && count($myContent) > 0)
			@foreach($myContent as $blogItem)
				@php
					$mpBlogUrlSlug = ((int)$blogItem->id === 9) ? 'fujimac_drd' : (((int)$blogItem->id === 15) ? 'ElectricActuator' : $blogItem->id);
					$mpBlogThumb = !empty($blogItem->img)
						? $blogItem->img
						: ((int)$blogItem->id === 15 ? '01_toyo_gth8-rbg.webp' : '');
					$mpBlogThumbSrc = ((int)$blogItem->id === 16)
						? '/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg'
						: '/backend/img/blogs/blog_' . $blogItem->id . '/' . $mpBlogThumb;
					$mpBTitle = dr_t_field($blogItem, 'title');
					$mpBDesc = dr_t_field($blogItem, 'description');
				@endphp
				<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
					@if(!empty($mpBlogThumb) || (int)$blogItem->id === 16)
						<a href="/blog/{{ $mpBlogUrlSlug }}" style="display: block; border-radius: 10px; overflow: hidden; background: #f2f4f3; aspect-ratio: 16 / 9;">
							<img src="{{ $mpBlogThumbSrc }}" alt="{{ $mpBTitle }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 100%; height: 100%; object-fit: contain; padding: 6px;">
						</a>
					@endif
					<span class="dr-mp-mono" style="font-size: 11px; font-weight: 600; color: #005f2e;">{{ date('Y-m-d', strtotime($blogItem->created_at)) }} • DRD BLOG</span>
					<h2 style="margin: 0; font-size: 15.5px; font-weight: 700; color: #191c1c; line-height: 1.35;">
						<a href="/blog/{{ $mpBlogUrlSlug }}" style="color: inherit; text-decoration: none;">{{ $mpBTitle }}</a>
					</h2>
					<p style="margin: 0; font-size: 12.5px; color: #3f493f; line-height: 1.55; display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;">
						{{ $mpBDesc }}
					</p>
					<div style="display: flex; justify-content: flex-end; padding-top: 2px;">
						<a href="/blog/{{ $mpBlogUrlSlug }}" class="dr-mp-btn-emerald" style="padding: 6px 14px; font-size: 12px;">
							<span>{{ __('blog_ui.listing.mp_read_btn') }}</span>
							<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">arrow_forward</span>
						</a>
					</div>
				</article>
			@endforeach

			@if(!empty($totalPage) && $totalPage > 1)
				<div style="display: flex; align-items: center; justify-content: center; gap: 6px; padding-top: 4px;">
					@for($p = 1; $p <= $totalPage; $p++)
						<a href="/blogs?page={{ $p }}{{ !empty($search_text) ? '&search_text=' . urlencode($search_text) : '' }}{{ !empty($filter_date) ? '&filter_date=' . urlencode($filter_date) : '' }}" class="dr-mp-chip {{ ($currentPage ?? 1) == $p ? 'is-active' : '' }}" style="text-decoration: none;">{{ $p }}</a>
					@endfor
				</div>
			@endif
		@else
			<div class="dr-mp-card" style="text-align: center; padding: 24px;">
				<p style="margin: 0 0 10px; font-size: 14px; color: #3f493f;">{{ __('blog_ui.listing.mp_empty') }}</p>
				<a href="/blogs" class="dr-mp-btn-emerald">{{ __('blog_ui.listing.view_all') }}</a>
			</div>
		@endif
	</section>
@endsection