{{-- Mobile Portrait Sticky Top Header & Quick Search (Strictly visible only in Mobile Portrait) --}}
@php
  $mpCartCount = (int) ($sizeOfCart ?? 0);
  $mpLoggedIn = !empty($isLogin);
@endphp
<header id="drMpHeader" class="dr-mp-only dr-mp-header">
  <a href="/" class="dr-mp-brand" aria-label="{{ __('frontend.mobile_header.home_aria') }}">
    <img src="/frontend/img/Logo 2-01.png" alt="Duck Riders Development Co., Ltd." style="height: 30px; width: auto; max-width: 148px; object-fit: contain; display: block;">
  </a>

  <div class="dr-mp-header-actions">
    <button id="drMpHeaderSearchBtn" type="button" class="dr-mp-icon-btn" aria-label="{{ __('frontend.mobile_header.search_aria') }}" aria-expanded="false">
      <span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">search</span>
    </button>

    <div class="dr-mp-pill-btn" role="group" aria-label="{{ __('frontend.lang.switch_label') }}" style="padding: 2px; gap: 2px; height: 32px;">
      <a href="{{ route('frontend.lang.switch', ['locale' => 'th']) }}" hreflang="th" lang="th" style="padding: 3px 7px; border-radius: 999px; font-size: 11px; font-weight: 700; text-decoration: none; {{ dr_locale() === 'th' ? 'background:#005f2e;color:#ffffff;' : 'color:#3f493f;' }}">{{ __('frontend.lang.th') }}</a>
      <a href="{{ route('frontend.lang.switch', ['locale' => 'en']) }}" hreflang="en" lang="en" style="padding: 3px 7px; border-radius: 999px; font-size: 11px; font-weight: 700; text-decoration: none; {{ dr_locale() === 'en' ? 'background:#005f2e;color:#ffffff;' : 'color:#3f493f;' }}">{{ __('frontend.lang.en') }}</a>
    </div>

    @if($mpLoggedIn)
      <a href="/profile" class="dr-mp-icon-btn" aria-label="{{ __('frontend.mobile_header.profile_aria') }}" style="width: 34px; height: 34px; color: #005f2e;">
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">account_circle</span>
      </a>
    @else
      <button type="button" class="dr-mp-icon-btn" data-toggle="modal" data-target="#loginModal" aria-label="{{ __('frontend.mobile_header.login') }}" style="width: 34px; height: 34px; color: #3f493f;">
        <span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">person</span>
      </button>
    @endif

    <button id="drMpMenuToggleBtn" type="button" class="dr-mp-menu-btn" aria-label="{{ __('frontend.mobile_header.menu_aria') }}" aria-expanded="false">
      <span class="material-symbols-outlined" style="font-size: 24px;" aria-hidden="true">menu</span>
    </button>
  </div>
</header>

<div id="drMpQuickSearchBar" hidden class="dr-mp-only dr-mp-quick-search">
  <form id="drMpHeaderSearchForm" action="/products" method="get" role="search" class="dr-mp-search-pill">
    <input id="drMpHeaderSearchInput" name="q" type="search" value="{{ request('q') }}" aria-label="{{ __('frontend.mobile_header.search_input_aria') }}" placeholder="{{ __('frontend.mobile_header.search_placeholder') }}">
    <button type="submit" aria-label="{{ __('frontend.mobile_header.search_submit_aria') }}" class="dr-mp-search-submit">
      <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">search</span>
    </button>
  </form>
</div>
