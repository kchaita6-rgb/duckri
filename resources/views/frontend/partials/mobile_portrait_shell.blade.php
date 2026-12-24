{{-- Partial โครง UI ด้านล่างเฉพาะ Mobile Portrait — แถบแท็บล่าง (Bottom Tab Bar), เมนู Drawer แบบเลื่อน, Modal ขอใบเสนอราคาด่วน และ Toast แจ้งเตือน --}}
{{-- Mobile Portrait Bottom Bar, Slide-Over Drawer, Quick Quote Modal & Toast --}}
@php
  $mpActivePage = $detailPage['pageName'] ?? ($pageName ?? 'home');
  $mpCartCount = (int) ($sizeOfCart ?? 0);
  $mpLoggedIn = !empty($isLogin);
@endphp

{{-- Fixed Bottom Tab Bar --}}
<nav id="drMpBottomNav" aria-label="{{ __('frontend.mobile_nav.bottom_aria') }}" class="dr-mp-only dr-mp-bottom-nav">
  <a href="/" class="dr-mp-tab {{ $mpActivePage === 'home' ? 'is-active' : '' }}" @if($mpActivePage === 'home') aria-current="page" @endif>
    <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">home</span>
    <span class="dr-mp-tab-label">{{ __('frontend.mobile_nav.home') }}</span>
  </a>
  <a href="/products" class="dr-mp-tab {{ in_array($mpActivePage, ['products', 'product']) ? 'is-active' : '' }}" @if(in_array($mpActivePage, ['products', 'product'])) aria-current="page" @endif>
    <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">grid_view</span>
    <span class="dr-mp-tab-label">{{ __('frontend.mobile_nav.products') }}</span>
  </a>
  <a href="/blogs" class="dr-mp-tab {{ in_array($mpActivePage, ['blogs', 'blog']) ? 'is-active' : '' }}" @if(in_array($mpActivePage, ['blogs', 'blog'])) aria-current="page" @endif>
    <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">description</span>
    <span class="dr-mp-tab-label">{{ __('frontend.mobile_nav.blogs') }}</span>
  </a>
  <a href="/contact" class="dr-mp-tab {{ $mpActivePage === 'contact' ? 'is-active' : '' }}" @if($mpActivePage === 'contact') aria-current="page" @endif>
    <span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">call</span>
    <span class="dr-mp-tab-label">{{ __('frontend.mobile_nav.contact') }}</span>
  </a>
  <button id="drMpOpenQuoteDockBtn" type="button" class="dr-mp-dock-cta">
    <span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">shopping_cart</span>
    <span>{{ __('frontend.mobile_nav.order_cta') }}</span>
  </button>
</nav>

{{-- Slide-Over Navigation Drawer --}}
<div id="drMpNavDrawer" hidden class="dr-mp-drawer">
  <nav aria-label="{{ __('frontend.mobile_nav.drawer_aria') }}" class="dr-mp-drawer-panel">
    <div style="display: flex; flex-direction: column; gap: 12px;">
      <div style="display: flex; align-items: center; justify-content: space-between; padding-bottom: 10px; border-bottom: 1px solid #becabc;">
        <span class="dr-mp-display" style="font-size: 16px; font-weight: 700; color: #005f2e;">DUCK RIDERS</span>
        <button id="drMpCloseDrawerBtn" type="button" aria-label="{{ __('frontend.mobile_nav.close_aria') }}" style="padding: 6px; border: 0; border-radius: 6px; background: transparent; color: #3f493f; cursor: pointer;">
          <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">close</span>
        </button>
      </div>

      <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px; padding: 6px 10px; background: #f2f4f3; border-radius: 10px;" role="group" aria-label="{{ __('frontend.lang.switch_label') }}">
        <span style="font-size: 12px; font-weight: 600; color: #3f493f;">Language / ภาษา</span>
        <div style="display: inline-flex; gap: 4px;">
          <a href="{{ route('frontend.lang.switch', ['locale' => 'th']) }}" hreflang="th" lang="th" style="padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; {{ dr_locale() === 'th' ? 'background:#005f2e;color:#ffffff;' : 'background:#ffffff;color:#3f493f;border:1px solid #cbd5e1;' }}">{{ __('frontend.lang.th') }}</a>
          <a href="{{ route('frontend.lang.switch', ['locale' => 'en']) }}" hreflang="en" lang="en" style="padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 700; text-decoration: none; {{ dr_locale() === 'en' ? 'background:#005f2e;color:#ffffff;' : 'background:#ffffff;color:#3f493f;border:1px solid #cbd5e1;' }}">{{ __('frontend.lang.en') }}</a>
        </div>
      </div>

      <ul class="dr-mp-drawer-list">
        <li>
          <a href="/" class="dr-mp-drawer-link {{ $mpActivePage === 'home' ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">home</span>{{ __('frontend.nav.home') }}
          </a>
        </li>
        <li>
          <a href="/products" class="dr-mp-drawer-link {{ in_array($mpActivePage, ['products', 'product']) ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">inventory_2</span>{{ __('frontend.nav.products') }}
          </a>
        </li>
        <li>
          <a href="/solutions" class="dr-mp-drawer-link {{ in_array($mpActivePage, ['solutions', 'solution']) ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">precision_manufacturing</span>{{ __('frontend.nav.solutions') }}
          </a>
        </li>
        <li>
          <a href="/service" class="dr-mp-drawer-link {{ $mpActivePage === 'service' ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">engineering</span>{{ __('frontend.nav.service') }}
          </a>
        </li>
        <li>
          <a href="/about" class="dr-mp-drawer-link {{ $mpActivePage === 'about' ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">info</span>{{ __('frontend.nav.about') }}
          </a>
        </li>
        <li>
          <a href="/blogs" class="dr-mp-drawer-link {{ in_array($mpActivePage, ['blogs', 'blog']) ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">article</span>{{ __('frontend.nav.blogs') }}
          </a>
        </li>
        <li>
          <a href="/contact" class="dr-mp-drawer-link {{ $mpActivePage === 'contact' ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">contact_phone</span>{{ __('frontend.nav.contact') }}
          </a>
        </li>
      </ul>

      <div style="padding-top: 10px; border-top: 1px solid #becabc; display: flex; flex-direction: column; gap: 4px;">
        <a href="/cart" class="dr-mp-drawer-link">
          <span class="material-symbols-outlined" style="font-size: 20px; color: #005f2e;" aria-hidden="true">shopping_cart</span>
          <span>{{ __('frontend.mobile_nav.cart') }} (<span class="cart-count-num">{{ $mpCartCount }}</span>)</span>
        </a>
        <a href="/request-quote" class="dr-mp-drawer-link" style="color: #a43d00 !important;">
          <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">request_quote</span>{{ __('frontend.mobile_nav.request_quote') }}
        </a>
        <a href="/purchase_history" class="dr-mp-drawer-link {{ in_array($mpActivePage, ['purchase_history', 'order_detail']) ? 'is-active' : '' }}">
          <span class="material-symbols-outlined" style="font-size: 20px; color: #005f2e;" aria-hidden="true">track_changes</span>{{ __('frontend.mobile_nav.tracking_portal') }}
        </a>
        @if($mpLoggedIn)
          <a href="/profile" class="dr-mp-drawer-link">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">person</span>{{ __('frontend.mobile_nav.profile_orders') }}
          </a>
          <a href="/logout" class="dr-mp-drawer-link" style="color: #ba1a1a !important;">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">logout</span>{{ __('frontend.mobile_nav.logout') }}
          </a>
        @else
          <a href="/profile" class="dr-mp-drawer-link {{ $mpActivePage === 'profile' ? 'is-active' : '' }}">
            <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">person</span>{{ __('frontend.mobile_nav.member_login') }}
          </a>
        @endif
      </div>
    </div>

    <div style="padding-top: 12px; border-top: 1px solid #becabc; display: flex; flex-direction: column; gap: 4px; font-size: 12px; color: #3f493f;">
      <span style="font-weight: 700; color: #191c1c;">{{ __('frontend.mobile_nav.follow_title') }}</span>
      <span>Facebook • LINE • YouTube • TikTok</span>
      <a href="tel:+6621034404" style="color: #005f2e; font-weight: 600; text-decoration: none;">Office: 02-103-4404</a>
      <a href="tel:+66909089678" style="color: #005f2e; font-weight: 600; text-decoration: none;">Sales: 090-908-9678</a>
      <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" style="color: #005f2e; font-weight: 600; text-decoration: none;">LINE: @duckriders (090-908-9678)</a>
    </div>
  </nav>
</div>

{{-- Quick Request Quote / Cart Bottom Sheet Modal --}}
<div id="drMpQuoteModal" hidden class="dr-mp-modal">
  <div role="dialog" aria-modal="true" aria-labelledby="drMpQuoteModalTitle" class="dr-mp-modal-sheet">
    <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
      <div>
        <h2 id="drMpQuoteModalTitle" style="margin: 0; font-size: 18px; font-weight: 700; color: #191c1c;">{{ __('frontend.quick_quote.title') }}</h2>
        <p style="margin: 2px 0 0; font-size: 12px; color: #3f493f;">{{ __('frontend.quick_quote.subtitle') }}</p>
      </div>
      <button id="drMpCloseQuoteBtn" type="button" aria-label="{{ __('frontend.quick_quote.close_aria') }}" style="padding: 6px; border: 0; border-radius: 6px; background: #f2f4f3; color: #3f493f; cursor: pointer;">
        <span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">close</span>
      </button>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
      <a href="/cart" class="dr-mp-btn-outline-emerald" style="width: 100%; justify-content: center;">
        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">shopping_cart</span>
        <span>{{ __('frontend.quick_quote.cart_btn') }} (<span class="cart-count-num">{{ $mpCartCount }}</span>)</span>
      </a>
      <a id="drMpFullQuoteLink" href="/request-quote" class="dr-mp-btn-emerald" style="width: 100%; justify-content: center;">
        <span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">request_quote</span>
        <span>{{ __('frontend.quick_quote.multi_quote_btn') }}</span>
      </a>
    </div>

    <form id="drMpQuickQuoteForm" action="/request_solution" method="post" style="display: flex; flex-direction: column; gap: 10px; border-top: 1px solid #eceeed; padding-top: 10px;">
      @csrf
      <input type="hidden" name="id" id="drMpQuoteModelId" value="0">
      <div style="display: flex; flex-direction: column; gap: 4px;">
        <label for="drMpQuoteItemInput" style="font-size: 12px; font-weight: 600; color: #191c1c; margin: 0;">{{ __('frontend.quick_quote.item_label') }}</label>
        <input id="drMpQuoteItemInput" name="solution_name" type="text" class="dr-mp-input" value="{{ __('frontend.quick_quote.default_item') }}" required>
      </div>
      <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
        <div style="display: flex; flex-direction: column; gap: 4px;">
          <label for="drMpQuoteNameInput" style="font-size: 12px; font-weight: 600; color: #191c1c; margin: 0;">{{ __('frontend.quick_quote.name_label') }}</label>
          <input id="drMpQuoteNameInput" name="name" type="text" class="dr-mp-input" required placeholder="{{ __('frontend.quick_quote.name_placeholder') }}" value="{{ trim((string) session()->get('first_name', '') . ' ' . (string) session()->get('last_name', '')) }}">
        </div>
        <div style="display: flex; flex-direction: column; gap: 4px;">
          <label for="drMpQuotePhoneInput" style="font-size: 12px; font-weight: 600; color: #191c1c; margin: 0;">{{ __('frontend.quick_quote.phone_label') }}</label>
          <input id="drMpQuotePhoneInput" name="phone" type="tel" class="dr-mp-input" required placeholder="{{ __('frontend.quick_quote.phone_placeholder') }}" value="{{ session()->get('phone', '') }}">
        </div>
      </div>
      <div style="display: flex; flex-direction: column; gap: 4px;">
        <label for="drMpQuoteEmailInput" style="font-size: 12px; font-weight: 600; color: #191c1c; margin: 0;">{{ __('frontend.quick_quote.email_label') }}</label>
        <input id="drMpQuoteEmailInput" name="email" type="email" class="dr-mp-input" required placeholder="{{ __('frontend.quick_quote.email_placeholder') }}" value="{{ session()->get('email', '') }}">
      </div>
      <input type="hidden" name="detail" id="drMpQuoteDetailHidden" value="">
      @include('frontend.partials.anti_bot_fields')
      <button type="submit" class="dr-mp-btn-orange" style="width: 100%; padding: 11px 16px; font-size: 14px;">
        {{ __('frontend.quick_quote.submit_btn') }}
      </button>
    </form>
  </div>
</div>

<div id="drMpToast" hidden role="status" class="dr-mp-toast">{{ __('frontend.toast.added_to_cart') }}</div>

<script>
  (function () {
    var searchBtn = document.getElementById('drMpHeaderSearchBtn');
    var searchBar = document.getElementById('drMpQuickSearchBar');
    var searchInput = document.getElementById('drMpHeaderSearchInput');
    if (searchBtn && searchBar) {
      searchBtn.addEventListener('click', function () {
        var catalogInput = document.getElementById('drMpCatalogSearchInput');
        if (catalogInput && window.matchMedia('(max-width: 767.98px) and (orientation: portrait)').matches) {
          catalogInput.focus();
          catalogInput.scrollIntoView({ behavior: 'smooth', block: 'center' });
          return;
        }
        searchBar.hidden = !searchBar.hidden;
        searchBtn.setAttribute('aria-expanded', searchBar.hidden ? 'false' : 'true');
        if (!searchBar.hidden && searchInput) {
          searchInput.focus();
        }
      });
    }

    var drawer = document.getElementById('drMpNavDrawer');
    var menuBtn = document.getElementById('drMpMenuToggleBtn');
    var closeDrawerBtn = document.getElementById('drMpCloseDrawerBtn');
    if (drawer && menuBtn) {
      menuBtn.addEventListener('click', function () {
        drawer.hidden = false;
        menuBtn.setAttribute('aria-expanded', 'true');
      });
    }
    if (drawer && closeDrawerBtn) {
      closeDrawerBtn.addEventListener('click', function () {
        drawer.hidden = true;
        if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
      });
    }
    if (drawer) {
      drawer.addEventListener('click', function (e) {
        if (e.target === drawer) {
          drawer.hidden = true;
          if (menuBtn) menuBtn.setAttribute('aria-expanded', 'false');
        }
      });
    }

    var drawerLoginBtn = document.getElementById('drMpDrawerLoginBtn');
    if (drawerLoginBtn) {
      drawerLoginBtn.addEventListener('click', function () {
        if (drawer) drawer.hidden = true;
        if (window.jQuery) {
          window.jQuery('#loginModal').modal('show');
        }
      });
    }

    var toastEl = document.getElementById('drMpToast');
    var toastTimer = null;
    window.drMpShowToast = function (msg) {
      if (!toastEl) return;
      toastEl.textContent = msg || @json(__('frontend.toast.done'));
      toastEl.hidden = false;
      clearTimeout(toastTimer);
      toastTimer = setTimeout(function () {
        toastEl.hidden = true;
      }, 2400);
    };

    var quoteModal = document.getElementById('drMpQuoteModal');
    var quoteItemInput = document.getElementById('drMpQuoteItemInput');
    var quoteModelIdInput = document.getElementById('drMpQuoteModelId');
    var fullQuoteLink = document.getElementById('drMpFullQuoteLink');

    window.drMpOpenQuote = function (modelName, productId) {
      if (!quoteModal) return;
      if (quoteItemInput && modelName) quoteItemInput.value = modelName;
      if (quoteModelIdInput) quoteModelIdInput.value = productId ? String(productId) : '0';
      if (fullQuoteLink) {
        fullQuoteLink.href = productId ? ('/request-quote?product_id=' + encodeURIComponent(productId)) : '/request-quote';
      }
      quoteModal.hidden = false;
    };

    var dockBtn = document.getElementById('drMpOpenQuoteDockBtn');
    if (dockBtn) {
      dockBtn.addEventListener('click', function () {
        window.drMpOpenQuote(@json(__('frontend.quick_quote.default_item')), 0);
      });
    }

    var closeQuoteBtn = document.getElementById('drMpCloseQuoteBtn');
    if (closeQuoteBtn && quoteModal) {
      closeQuoteBtn.addEventListener('click', function () {
        quoteModal.hidden = true;
      });
      quoteModal.addEventListener('click', function (e) {
        if (e.target === quoteModal) quoteModal.hidden = true;
      });
    }

    var quickQuoteForm = document.getElementById('drMpQuickQuoteForm');
    if (quickQuoteForm) {
      quickQuoteForm.addEventListener('submit', function () {
        var detailHidden = document.getElementById('drMpQuoteDetailHidden');
        if (detailHidden && quoteItemInput) {
          detailHidden.value = @json(__('frontend.quick_quote.detail_prefix')) + quoteItemInput.value;
        }
      });
    }

    document.addEventListener('click', function (e) {
      var qBtn = e.target.closest('.dr-mp-quote-trigger');
      if (qBtn) {
        e.preventDefault();
        window.drMpOpenQuote(
          qBtn.getAttribute('data-quote-model') || '',
          qBtn.getAttribute('data-product-id') || 0
        );
      }
    });

    window.drMpAddToCart = function (productId, productName, amount, btn) {
      var tokenMeta = document.querySelector('meta[name="csrf-token"]');
      var token = tokenMeta ? tokenMeta.getAttribute('content') : '';
      var qty = parseInt(amount || 1, 10) || 1;
      if (btn) btn.disabled = true;

      fetch('/addToCart', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8',
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest',
          'Accept': 'application/json'
        },
        body: 'id=' + encodeURIComponent(productId) + '&amount=' + encodeURIComponent(qty) + '&_token=' + encodeURIComponent(token),
        credentials: 'same-origin'
      })
      .then(function (res) { return res.json(); })
      .then(function (data) {
        if (btn) btn.disabled = false;
        if (data && data.status === 'success') {
          if (data.cartCount !== undefined) {
            document.querySelectorAll('.cart-count-num').forEach(function (el) {
              el.textContent = data.cartCount;
              if (el.id === 'drMpHeaderCartCount') {
                el.style.display = Number(data.cartCount) > 0 ? 'inline-flex' : 'none';
              }
            });
          }
          window.drMpShowToast((@json(dr_is_en() ? 'Added: ' : 'เพิ่ม ')) + (productName || @json(__('frontend.toast.added_to_cart'))));
        } else {
          window.drMpShowToast((data && data.message) ? data.message : @json(__('frontend.toast.add_failed')));
        }
      })
      .catch(function () {
        if (btn) btn.disabled = false;
        window.drMpShowToast(@json(__('frontend.toast.server_error')));
      });
    };

    @if(session('success'))
      if (window.matchMedia('(max-width: 767.98px) and (orientation: portrait)').matches) {
        window.drMpShowToast(@json(session('success')));
      }
    @endif
  })();
</script>
