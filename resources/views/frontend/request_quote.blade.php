{{-- หน้าขอใบเสนอราคา (Request a Quote) — แสดงรายการสินค้า/โซลูชันที่เลือก เพิ่มสินค้าที่ไม่มีราคาเพิ่มได้ พร้อมฟอร์มข้อมูลติดต่อและระบบป้องกันบอท anti_bot_fields --}}
@extends('frontend.layouts.default')
@section('title', __('commerce.quote.seo_title'))
@section('meta_description', __('commerce.quote.seo_description'))

@section('content')
<style>
  .rq-section {
    background-color: #f8fafc;
    padding: 2.5rem 0 4.5rem;
  }
  .rq-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
  }
  .rq-card-header {
    padding: 1.25rem 1.5rem;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }
  .rq-card-title {
    margin: 0;
    font-size: 1.15rem;
    font-weight: 700;
    color: #0f172a;
  }
  .rq-count-pill {
    display: inline-flex;
    align-items: center;
    padding: 4px 12px;
    border-radius: 999px;
    background: #fff7ed;
    color: #c2410c;
    border: 1px solid #fed7aa;
    font-size: 0.85rem;
    font-weight: 600;
    font-variant-numeric: tabular-nums;
  }
  .rq-item-row {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    transition: background-color 0.15s ease;
  }
  .rq-item-row:last-child {
    border-bottom: none;
  }
  .rq-item-row:hover {
    background-color: #fcfcfd;
  }
  .rq-item-thumb {
    width: 72px;
    height: 72px;
    flex-shrink: 0;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #ffffff;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 6px;
    overflow: hidden;
  }
  .rq-item-thumb img {
    max-width: 100%;
    max-height: 100%;
    object-fit: contain;
  }
  .rq-item-info {
    flex: 1;
    min-width: 0;
  }
  .rq-item-name {
    font-size: 1rem;
    font-weight: 600;
    color: #0f172a;
    margin-bottom: 4px;
    line-height: 1.35;
  }
  .rq-item-name a {
    color: inherit;
    text-decoration: none;
  }
  .rq-item-name a:hover {
    color: #ea580c;
  }
  .rq-item-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    font-size: 0.8rem;
    color: #64748b;
  }
  .rq-meta-tag {
    background: #f1f5f9;
    color: #334155;
    padding: 2px 8px;
    border-radius: 4px;
    font-weight: 500;
  }
  .rq-qty-box {
    display: inline-flex;
    align-items: center;
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    overflow: hidden;
    background: #ffffff;
  }
  .rq-qty-btn {
    width: 32px;
    height: 34px;
    border: none;
    background: #f8fafc;
    color: #0f172a;
    font-weight: 700;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: background-color 0.15s ease;
  }
  .rq-qty-btn:hover {
    background: #e2e8f0;
  }
  .rq-qty-input {
    width: 52px;
    height: 34px;
    border: none;
    border-left: 1px solid #cbd5e1;
    border-right: 1px solid #cbd5e1;
    text-align: center;
    font-weight: 600;
    font-size: 0.95rem;
    color: #0f172a;
    font-variant-numeric: tabular-nums;
  }
  .rq-qty-input:focus {
    outline: none;
  }
  .rq-remove-btn {
    background: transparent;
    border: 1px solid transparent;
    color: #94a3b8;
    width: 34px;
    height: 34px;
    border-radius: 6px;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    transition: all 0.15s ease;
  }
  .rq-remove-btn:hover {
    color: #dc2626;
    background: #fef2f2;
    border-color: #fecaca;
  }
  .rq-add-bar {
    padding: 1.25rem 1.5rem;
    background: #f8fafc;
    border-top: 1px solid #e2e8f0;
    border-radius: 0 0 10px 10px;
  }
  .rq-form-sticky {
    position: sticky;
    top: 96px;
  }
  .rq-form-body {
    padding: 1.5rem;
  }
  .rq-label {
    font-size: 0.9rem;
    font-weight: 600;
    color: #1e293b;
    margin-bottom: 6px;
    display: block;
  }
  .rq-input {
    border: 1px solid #cbd5e1;
    border-radius: 6px;
    padding: 10px 12px;
    font-size: 0.95rem;
    color: #0f172a;
    width: 100%;
    transition: border-color 0.15s ease, box-shadow 0.15s ease;
  }
  .rq-input:focus {
    outline: none;
    border-color: #ea580c;
    box-shadow: 0 0 0 3px rgba(234, 88, 12, 0.12);
  }
  .rq-submit-btn {
    width: 100%;
    background: #ea580c;
    color: #ffffff;
    border: none;
    border-radius: 8px;
    padding: 14px 20px;
    font-size: 1.02rem;
    font-weight: 700;
    cursor: pointer;
    box-shadow: 0 4px 12px rgba(234, 88, 12, 0.25);
    transition: background-color 0.15s ease, transform 0.1s ease;
  }
  .rq-submit-btn:hover:not(:disabled) {
    background: #c2410c;
  }
  .rq-submit-btn:disabled {
    opacity: 0.65;
    cursor: not-allowed;
  }
  .rq-success-panel {
    background: #ffffff;
    border: 1px solid #99f6e4;
    border-top: 4px solid #0d9488;
    border-radius: 10px;
    padding: 2.5rem 2rem;
    text-align: center;
    max-width: 680px;
    margin: 0 auto;
    box-shadow: 0 4px 20px rgba(13, 148, 136, 0.08);
  }
  .rq-success-icon {
    width: 64px;
    height: 64px;
    border-radius: 50%;
    background: #f0fdfa;
    color: #0d9488;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 32px;
    margin-bottom: 1rem;
  }
  @media (max-width: 767.98px) {
    .rq-item-row {
      flex-wrap: wrap;
      padding: 1rem;
    }
    .rq-item-actions {
      width: 100%;
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-top: 4px;
      padding-left: 88px;
    }
  }
  @media (max-width: 991.98px) {
    .rq-qty-btn {
      min-width: 44px;
      min-height: 44px;
    }
    .rq-qty-input {
      min-height: 44px;
    }
    #rqQuickAddSelect {
      display: block !important;
      flex: 1 1 0% !important;
      width: auto !important;
      min-width: 0 !important;
      height: 46px !important;
      min-height: 46px !important;
      max-height: 46px !important;
      line-height: 1.4 !important;
      padding: 8px 36px 8px 12px !important;
      -webkit-appearance: none !important;
      -moz-appearance: none !important;
      appearance: none !important;
      background-color: #ffffff !important;
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 12 12'%3E%3Cpath fill='%23334155' d='M2.5 4.5L6 8l3.5-3.5z'/%3E%3C/svg%3E") !important;
      background-repeat: no-repeat !important;
      background-position: right 12px center !important;
      background-size: 14px 14px !important;
    }
    #rqQuickAddBtn {
      min-height: 46px;
      flex-shrink: 0;
    }
  }
  @media (max-width: 767.98px) {
    #rqQuickAddSelect {
      flex: 0 0 auto !important;
      width: 100% !important;
    }
    #rqQuickAddBtn {
      width: 100%;
    }
  }
</style>

{{-- ส่วน Hero Banner และ Breadcrumb --}}
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
  <div class="container">
    <div class="row no-gutters slider-text align-items-center justify-content-center">
      <div class="col-md-9 ftco-animate text-center">
        <p class="breadcrumbs">
          <span class="mr-2"><a href="/">{{ __('frontend.nav.home') }}</a></span>
          <span class="mr-2"><a href="/products">{{ __('commerce.quote.breadcrumb_products') }}</a></span>
          <span>{{ __('commerce.quote.breadcrumb_current') }}</span>
        </p>
        <h1 class="mb-0 bread">{{ __('commerce.quote.hero_title') }}</h1>
      </div>
    </div>
  </div>
</div>

{{-- ส่วนหลักขอใบเสนอราคา: คอลัมน์ซ้ายรายการสินค้า/โซลูชัน + คอลัมน์ขวาฟอร์มติดต่อ --}}
<section class="rq-section">
  <div class="container">
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb bg-white border mb-0">
        <li class="breadcrumb-item"><a href="/">{{ __('frontend.nav.home') }}</a></li>
        <li class="breadcrumb-item"><a href="/products">{{ __('commerce.quote.breadcrumb_products') }}</a></li>
        <li class="breadcrumb-item active" aria-current="page">{{ __('commerce.quote.breadcrumb_current') }}</li>
      </ol>
    </nav>

    @if(session('quote_success'))
      @php $qs = session('quote_success'); @endphp
      <div class="rq-success-panel">
        <div class="rq-success-icon">
          <i class="ion-ios-checkmark-circle"></i>
        </div>
        <h2 style="font-size: 1.5rem; font-weight: 700; color: #0f172a; margin-bottom: 0.5rem;">
          {{ __('commerce.quote.success_title') }}
        </h2>
        <p style="color: #475569; margin-bottom: 1.25rem;">
          {{ __('commerce.quote.success_desc') }}
          <strong>{{ $qs['email'] ?? '' }}</strong> {{ __('commerce.quote.success_soon') }}
        </p>
        <div class="d-inline-block px-4 py-2 mb-4" style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px;">
          <span class="text-muted small d-block">{{ __('commerce.quote.ref_label') }}</span>
          <strong style="font-size: 1.2rem; color: #0d9488; letter-spacing: 0.5px;">{{ $qs['ref'] ?? '' }}</strong>
          <span class="text-muted small d-block mt-1">{{ __('commerce.quote.count_label', ['count' => $qs['count'] ?? 1]) }}</span>
        </div>
        <div class="d-flex flex-wrap justify-content-center" style="gap: 10px;">
          <a href="/purchase_history?code={{ urlencode($qs['ref'] ?? '') }}" class="btn px-4 py-2" style="background: #005f2e; color: #fff; font-weight: 600;">{{ __('commerce.quote.track_btn') }}</a>
          <a href="/products?type=fujimac" class="btn btn-outline-dark px-4 py-2">{{ __('commerce.quote.fujimac_btn') }}</a>
          <a href="/products?type=toyo_robotics" class="btn btn-outline-dark px-4 py-2">{{ __('commerce.quote.toyo_btn') }}</a>
          <a href="/products" class="btn px-4 py-2" style="background: #ea580c; color: #fff; font-weight: 600;">{{ __('commerce.quote.back_products') }}</a>
        </div>
      </div>
      <script>
        (function () {
          function fireQuoteLead() {
            if (window.__drdQuoteLeadFired) return;
            if (typeof window.drdTrackEvent !== 'function') return;
            window.__drdQuoteLeadFired = true;
            window.drdTrackEvent('generate_lead', {
              lead_type: 'quote_request',
              quote_ref: @json($qs['ref'] ?? ''),
              item_count: @json((int) ($qs['count'] ?? 1))
            });
          }
          if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', fireQuoteLead);
          } else {
            fireQuoteLead();
          }
        })();
      </script>
    @else
      @if($errors->any())
        <div class="alert alert-danger mb-4">
          <strong>{{ __('commerce.quote.check_errors') }}</strong>
          <ul class="mb-0 mt-1 pl-3">
            @foreach($errors->all() as $error)
              <li>{{ $error }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      <form action="/request-quote" method="POST" id="requestQuoteForm">
        @csrf
        <div class="row">
          <!-- Left Column: Product Manifest -->
          <div class="col-lg-7 mb-4">
            <div class="rq-card">
              <div class="rq-card-header">
                <h2 class="rq-card-title">{{ __('commerce.quote.items_card_title') }}</h2>
                <span class="rq-count-pill" id="rqItemCountBadge">0{{ __('commerce.quote.items_count_suffix') }}</span>
              </div>

              <div id="rqItemsContainer">
                <!-- Rendered by JS from initial $quoteItems -->
              </div>

              <div id="rqEmptyState" class="text-center py-5 px-4" style="display: none;">
                <i class="ion-ios-list-box-outline" style="font-size: 48px; color: #cbd5e1;"></i>
                <h4 class="mt-3 mb-1" style="font-size: 1.05rem; font-weight: 600; color: #334155;">
                  {{ __('commerce.quote.empty_title') }}
                </h4>
                <p class="text-muted mb-0" style="font-size: 0.9rem;">
                  {{ __('commerce.quote.empty_desc') }}
                </p>
              </div>

              <!-- Quick Add No-Price Product Bar -->
              <div class="rq-add-bar">
                <label for="rqQuickAddSelect" class="rq-label mb-2">
                  <i class="ion-ios-add-circle-outline mr-1 text-warning"></i>
                  {{ __('commerce.quote.add_label') }}
                </label>
                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center" style="gap: 8px;">
                  <select id="rqQuickAddSelect" class="form-control" style="flex: 1 1 auto; min-width: 0; height: 46px; line-height: 1.4; padding: 8px 12px; border-radius: 6px;">
                    <option value="">{{ __('commerce.quote.add_placeholder') }}</option>
                    @php
                      $grouped = $noPriceProducts->groupBy(function($p) {
                          return dr_t_field($p, 'product_brand_name') ?: (dr_t_field($p, 'product_type_name') ?: __('commerce.quote.other_products'));
                      });
                    @endphp
                    @foreach($grouped as $groupName => $items)
                      <optgroup label="{{ $groupName }}">
                        @foreach($items as $np)
                          <option value="product:{{ $np->id }}">{{ dr_t_field($np, 'name') }}</option>
                        @endforeach
                      </optgroup>
                    @endforeach
                    @if(isset($solutionsCatalog) && $solutionsCatalog->count() > 0)
                      <optgroup label="{{ __('commerce.quote.solutions_group') }}">
                        @foreach($solutionsCatalog as $sol)
                          <option value="solution:{{ $sol->id }}">{{ dr_t_field($sol, 'name') }}</option>
                        @endforeach
                      </optgroup>
                    @endif
                  </select>
                  <button type="button" id="rqQuickAddBtn" class="btn btn-dark px-4" style="height: 46px; font-weight: 600; border-radius: 6px; white-space: nowrap; flex-shrink: 0; display: inline-flex; align-items: center; justify-content: center;">
                    {{ __('commerce.quote.add_btn') }}
                  </button>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Customer Contact Form -->
          <div class="col-lg-5">
            <div class="rq-card rq-form-sticky">
              <div class="rq-card-header">
                <h2 class="rq-card-title">{{ __('commerce.quote.contact_title') }}</h2>
              </div>
              <div class="rq-form-body">
                <div class="form-group mb-3">
                  <label for="rq_name" class="rq-label">{{ __('commerce.quote.name_label') }} <span class="text-danger">*</span></label>
                  <input type="text" id="rq_name" name="name" class="rq-input" value="{{ old('name', $customerName) }}" placeholder="{{ __('commerce.quote.name_placeholder') }}" required>
                </div>

                <div class="form-group mb-3">
                  <label for="rq_company" class="rq-label">{{ __('commerce.quote.company_label') }}</label>
                  <input type="text" id="rq_company" name="company" class="rq-input" value="{{ old('company') }}" placeholder="{{ __('commerce.quote.company_placeholder') }}">
                </div>

                <div class="form-group mb-3">
                  <label for="rq_email" class="rq-label">{{ __('commerce.quote.email_label') }} <span class="text-danger">*</span></label>
                  <input type="email" id="rq_email" name="email" class="rq-input" value="{{ old('email', $customerEmail) }}" placeholder="name@company.com" required>
                </div>

                <div class="form-group mb-3">
                  <label for="rq_phone" class="rq-label">{{ __('commerce.quote.phone_label') }} <span class="text-danger">*</span></label>
                  <input type="text" id="rq_phone" name="phone" class="rq-input" value="{{ old('phone', $customerPhone) }}" placeholder="08X-XXX-XXXX" required>
                </div>

                <div class="form-group mb-4">
                  <label for="rq_detail" class="rq-label">{{ __('commerce.quote.detail_label') }}</label>
                  <textarea id="rq_detail" name="detail" rows="4" class="rq-input" placeholder="{{ __('commerce.quote.detail_placeholder') }}">{{ old('detail') }}</textarea>
                </div>

                <div id="rqHiddenInputs"></div>
                @include('frontend.partials.anti_bot_fields')

                <button type="submit" id="rqSubmitBtn" class="rq-submit-btn">
                  {{ __('commerce.quote.submit_btn') }}
                </button>
                <p class="text-muted text-center mt-3 mb-0" style="font-size: 0.82rem;">
                  {{ __('commerce.quote.submit_note') }}
                </p>
              </div>
            </div>
          </div>
        </div>
      </form>
    @endif
  </div>
</section>

{{-- สคริปต์จัดการเพิ่ม/ลบ/ปรับจำนวนรายการสินค้าที่จะขอใบเสนอราคา (Desktop) --}}
<script>
  (function () {
    var rqI18n = @json(__('commerce.quote'));
    var rqCartBadge = @json(__('commerce.cart.quote_price_badge'));
    var rqIsEn = @json(dr_is_en());
    var catalog = @json($noPriceProducts ?? []);
    var solutionsCatalog = @json($solutionsCatalog ?? []);
    var initialItems = @json($quoteItems ?? []);

    var catalogMap = {};
    catalog.forEach(function (p) {
      var pName = rqIsEn && p.name_en ? p.name_en : (p.name || ('Product #' + p.id));
      var pBrand = rqIsEn && p.product_brand_name_en ? p.product_brand_name_en : (p.product_brand_name || '');
      var pType = rqIsEn && p.product_type_name_en ? p.product_type_name_en : (p.product_type_name || '');
      catalogMap['product:' + p.id] = {
        id: Number(p.id),
        item_type: 'product',
        name: pName,
        img: p.img || '',
        brand: pBrand,
        type: pType,
        about: rqIsEn && p.about_en ? p.about_en : (p.about || '')
      };
    });
    solutionsCatalog.forEach(function (s) {
      var sName = rqIsEn && s.name_en ? s.name_en : (s.name || ('Solution #' + s.id));
      catalogMap['solution:' + s.id] = {
        id: Number(s.id),
        item_type: 'solution',
        name: sName,
        img: s.img || '',
        brand: 'Duck Riders Solutions',
        type: rqI18n.solutions_group,
        about: rqIsEn && s.about_en ? s.about_en : (s.about || '')
      };
    });

    var quoteItems = (initialItems || []).map(function (it) {
      return {
        id: Number(it.id),
        item_type: it.item_type || 'product',
        name: it.name || '',
        img: it.img || '',
        brand: it.brand || '',
        type: it.type || '',
        amount: Math.max(1, parseInt(it.amount, 10) || 1)
      };
    });

    function escapeHtml(str) {
      return String(str || '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
    }

    function renderQuoteItems() {
      var container = document.getElementById('rqItemsContainer');
      var emptyState = document.getElementById('rqEmptyState');
      var hiddenBox = document.getElementById('rqHiddenInputs');
      var badge = document.getElementById('rqItemCountBadge');
      var submitBtn = document.getElementById('rqSubmitBtn');

      if (!container) return;

      badge.textContent = quoteItems.length + rqI18n.items_count_suffix;

      if (quoteItems.length === 0) {
        container.innerHTML = '';
        hiddenBox.innerHTML = '';
        emptyState.style.display = 'block';
        submitBtn.disabled = true;
        return;
      }

      emptyState.style.display = 'none';
      submitBtn.disabled = false;

      var html = '';
      var hiddenHtml = '';
      quoteItems.forEach(function (item, idx) {
        var itype = item.item_type === 'solution' ? 'solution' : 'product';
        var imgSrc = '/frontend/img/pj4.png';
        if (item.img) {
          imgSrc = itype === 'solution'
            ? '/backend/img/solutions/solution_' + item.id + '/' + encodeURIComponent(item.img)
            : '/backend/img/products/product_' + item.id + '/product_image_' + item.id + '/' + encodeURIComponent(item.img);
        }
        var detailHref = itype === 'solution' ? '/solution/' + item.id : '/product/' + item.id;

        html += '<div class="rq-item-row" data-idx="' + idx + '">';
        html += '  <div class="rq-item-thumb"><img src="' + imgSrc + '" alt="' + escapeHtml(item.name) + '"></div>';
        html += '  <div class="rq-item-info">';
        html += '    <div class="rq-item-name"><a href="' + detailHref + '" target="_blank">' + escapeHtml(item.name) + '</a></div>';
        html += '    <div class="rq-item-meta">';
        if (item.brand) html += '<span class="rq-meta-tag">' + escapeHtml(item.brand) + '</span>';
        if (item.type && item.type !== item.brand) html += '<span class="rq-meta-tag">' + escapeHtml(item.type) + '</span>';
        html += '      <span class="rq-meta-tag" style="background:#fff7ed; color:#c2410c;">' + escapeHtml(rqCartBadge) + '</span>';
        html += '    </div>';
        html += '  </div>';
        html += '  <div class="rq-item-actions d-flex align-items-center" style="gap: 10px;">';
        html += '    <div class="rq-qty-box">';
        html += '      <button type="button" class="rq-qty-btn" onclick="rqStepQty(' + idx + ', -1)" aria-label="-">-</button>';
        html += '      <input type="number" class="rq-qty-input" value="' + item.amount + '" min="1" max="9999" onchange="rqSetQty(' + idx + ', this.value)">';
        html += '      <button type="button" class="rq-qty-btn" onclick="rqStepQty(' + idx + ', 1)" aria-label="+">+</button>';
        html += '    </div>';
        html += '    <button type="button" class="rq-remove-btn" onclick="rqRemoveItem(' + idx + ')" title="' + escapeHtml(rqI18n.js_remove) + '"><i class="ion-ios-trash" style="font-size:18px;"></i></button>';
        html += '  </div>';
        html += '</div>';

        hiddenHtml += '<input type="hidden" name="items[' + idx + '][id]" value="' + item.id + '">';
        hiddenHtml += '<input type="hidden" name="items[' + idx + '][item_type]" value="' + itype + '">';
        hiddenHtml += '<input type="hidden" name="items[' + idx + '][amount]" value="' + item.amount + '">';
      });

      container.innerHTML = html;
      hiddenBox.innerHTML = hiddenHtml;
    }

    window.rqStepQty = function (idx, delta) {
      if (!quoteItems[idx]) return;
      var next = (parseInt(quoteItems[idx].amount, 10) || 1) + delta;
      quoteItems[idx].amount = Math.max(1, next);
      renderQuoteItems();
    };

    window.rqSetQty = function (idx, val) {
      if (!quoteItems[idx]) return;
      var parsed = parseInt(val, 10);
      quoteItems[idx].amount = isNaN(parsed) || parsed < 1 ? 1 : parsed;
      renderQuoteItems();
    };

    window.rqRemoveItem = function (idx) {
      quoteItems.splice(idx, 1);
      renderQuoteItems();
    };

    var quickAddBtn = document.getElementById('rqQuickAddBtn');
    var quickAddSelect = document.getElementById('rqQuickAddSelect');
    if (quickAddBtn && quickAddSelect) {
      quickAddBtn.addEventListener('click', function () {
        var key = quickAddSelect.value;
        if (!key) return;
        var entry = catalogMap[key];
        if (!entry) return;
        var existing = quoteItems.find(function (it) {
          return (it.item_type || 'product') + ':' + it.id === key;
        });
        if (existing) {
          existing.amount += 1;
        } else {
          quoteItems.push({
            id: entry.id,
            item_type: entry.item_type,
            name: entry.name,
            img: entry.img,
            brand: entry.brand,
            type: entry.type,
            amount: 1
          });
        }
        quickAddSelect.value = '';
        renderQuoteItems();
      });
    }

    var form = document.getElementById('requestQuoteForm');
    if (form) {
      form.addEventListener('submit', function (e) {
        if (quoteItems.length === 0) {
          e.preventDefault();
          alert(rqI18n.js_min_one);
          return;
        }
        var btn = document.getElementById('rqSubmitBtn');
        if (btn) {
          btn.disabled = true;
          btn.textContent = rqI18n.js_submitting;
        }
      });
    }

    renderQuoteItems();
  })();
</script>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (หน้าขอใบเสนอราคา) --}}
@section('mobile_portrait_content')
	{{-- Dark Navy Header Card --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 6px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<span class="dr-mp-badge-emerald">CART &amp; REQUEST QUOTE</span>
			<span id="drMpRqCountBadge" class="dr-mp-tabular" style="font-size: 11.5px; color: #7bda93; font-weight: 600;">{{ count($quoteItems ?? []) }}{{ __('commerce.quote.items_count_suffix') }}</span>
		</div>
		<h1 style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff;">{{ __('commerce.quote.mp_title') }}</h1>
		<p style="margin: 0; font-size: 12px; color: #eff1f0;">{{ __('commerce.quote.mp_sub') }}</p>
	</section>

	@if(session('quote_success'))
		@php $qs = session('quote_success'); @endphp
		<section class="dr-mp-card" style="text-align: center; padding: 24px 16px; display: flex; flex-direction: column; align-items: center; gap: 10px;">
			<div class="dr-mp-mint-circle" style="width: 56px; height: 56px;">
				<span class="material-symbols-outlined" style="font-size: 30px;" aria-hidden="true">check_circle</span>
			</div>
			<h2 style="margin: 0; font-size: 18px; font-weight: 700; color: #191c1c;">{{ __('commerce.quote.success_title') }}</h2>
			<p style="margin: 0; font-size: 12.5px; color: #3f493f;">{{ __('commerce.quote.success_desc') }} <strong>{{ $qs['email'] ?? '' }}</strong> {{ __('commerce.quote.success_soon') }}</p>
			<div class="dr-mp-card-low" style="padding: 10px 16px; border-radius: 10px;">
				<span style="display: block; font-size: 11px; color: #3f493f;">{{ __('commerce.quote.ref_label') }}</span>
				<strong class="dr-mp-mono" style="font-size: 16px; color: #005f2e;">{{ $qs['ref'] ?? '' }}</strong>
			</div>
			<a href="/products" class="dr-mp-btn-orange" style="width: 100%; padding: 10px;">{{ __('commerce.quote.back_products') }}</a>
		</section>
	@else
		@if($errors->any())
			<div style="background: #ffdad6; border: 1px solid #ba1a1a; color: #93000a; border-radius: 12px; padding: 12px; font-size: 12.5px;">
				<strong>{{ __('commerce.quote.check_errors') }}</strong>
				<ul style="margin: 4px 0 0; padding-left: 18px;">
					@foreach($errors->all() as $error)
						<li>{{ $error }}</li>
					@endforeach
				</ul>
			</div>
		@endif

		<form action="/request-quote" method="POST" id="drMpRequestQuoteForm" style="display: flex; flex-direction: column; gap: 14px;">
			@csrf
			<section aria-label="{{ __('commerce.quote.mp_selected_title') }}" style="display: flex; flex-direction: column; gap: 8px;">
				<div class="dr-mp-section-head">
					<h2 class="dr-mp-section-title">{{ __('commerce.quote.mp_selected_title') }}</h2>
					<a href="/products" class="dr-mp-section-link">{{ __('commerce.quote.mp_add_more') }}</a>
				</div>

				<div id="drMpRqItemsList" style="display: flex; flex-direction: column; gap: 8px;"></div>

				<div id="drMpRqEmptyState" hidden class="dr-mp-card" style="text-align: center; padding: 18px;">
					<p style="margin: 0; font-size: 13px; color: #3f493f;">{{ __('commerce.quote.mp_empty') }}</p>
				</div>

				{{-- Quick Add Dropdown --}}
				<div class="dr-mp-card-low" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
					<label for="drMpRqAddSelect" style="margin: 0; font-size: 12px; font-weight: 700; color: #191c1c;">{{ __('commerce.quote.mp_add_label') }}</label>
					<div style="display: flex; align-items: center; gap: 6px;">
						<select id="drMpRqAddSelect" class="dr-mp-input" style="flex: 1; min-width: 0; border-radius: 9999px; background: #ffffff; font-size: 12.5px;">
							<option value="">{{ __('commerce.quote.add_placeholder') }}</option>
							@if(isset($noPriceProducts))
								@foreach($noPriceProducts as $np)
									<option value="product:{{ $np->id }}">{{ dr_t_field($np, 'name') }}</option>
								@endforeach
							@endif
							@if(isset($solutionsCatalog))
								@foreach($solutionsCatalog as $sol)
									<option value="solution:{{ $sol->id }}">{{ dr_t_field($sol, 'name') }}</option>
								@endforeach
							@endif
						</select>
						<button type="button" id="drMpRqAddBtn" class="dr-mp-btn-emerald" style="flex-shrink: 0; padding: 9px 14px;">{{ __('commerce.quote.mp_add_short') }}</button>
					</div>
				</div>
			</section>

			{{-- Official Contact Form --}}
			<section class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
				<div>
					<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('commerce.quote.contact_title') }}</h2>
					<p style="margin: 2px 0 0; font-size: 12px; color: #3f493f;">{{ __('commerce.quote.contact_sub') }}</p>
				</div>

				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label for="drMpRqName" style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.quote.name_label') }} *</label>
					<input id="drMpRqName" name="name" type="text" required value="{{ old('name', $customerName ?? '') }}" placeholder="{{ __('commerce.quote.name_placeholder') }}" class="dr-mp-input">
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label for="drMpRqCompany" style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.quote.company_label') }}</label>
					<input id="drMpRqCompany" name="company" type="text" value="{{ old('company') }}" placeholder="{{ __('commerce.quote.company_placeholder') }}" class="dr-mp-input">
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label for="drMpRqEmail" style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.quote.email_label') }} *</label>
					<input id="drMpRqEmail" name="email" type="email" required value="{{ old('email', $customerEmail ?? '') }}" placeholder="name@company.com" class="dr-mp-input">
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label for="drMpRqPhone" style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.quote.phone_label') }} *</label>
					<input id="drMpRqPhone" name="phone" type="tel" required value="{{ old('phone', $customerPhone ?? '') }}" placeholder="08X-XXX-XXXX" class="dr-mp-input">
				</div>
				<div style="display: flex; flex-direction: column; gap: 4px;">
					<label for="drMpRqDetail" style="margin: 0; font-size: 12px; font-weight: 600;">{{ __('commerce.quote.detail_label') }}</label>
					<textarea id="drMpRqDetail" name="detail" rows="3" placeholder="{{ __('commerce.quote.detail_placeholder') }}" class="dr-mp-input">{{ old('detail') }}</textarea>
				</div>

				<div id="drMpRqHiddenInputs"></div>
				@include('frontend.partials.anti_bot_fields')

				<button type="submit" id="drMpRqSubmitBtn" class="dr-mp-btn-orange" style="width: 100%; padding: 11px; font-size: 14px;">
					{{ __('commerce.quote.submit_btn') }}
				</button>
				<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-emerald" style="width: 100%; padding: 10px;">
					<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">chat</span>
					<span>{{ __('commerce.quote.mp_line_btn') }}</span>
				</a>
			</section>
		</form>

		<script>
			(function () {
				var mpRqI18n = @json(__('commerce.quote'));
				var mpIsEn = @json(dr_is_en());
				var catalog = @json($noPriceProducts ?? []);
				var solutionsCatalog = @json($solutionsCatalog ?? []);
				var items = (@json($quoteItems ?? []) || []).map(function (it) {
					return {
						id: Number(it.id),
						item_type: it.item_type || 'product',
						name: it.name || '',
						img: it.img || '',
						brand: it.brand || '',
						amount: Math.max(1, parseInt(it.amount, 10) || 1)
					};
				});
				var map = {};
				catalog.forEach(function (p) {
					map['product:' + p.id] = {
						id: Number(p.id),
						item_type: 'product',
						name: (mpIsEn && p.name_en ? p.name_en : p.name) || '',
						img: p.img || '',
						brand: (mpIsEn && p.product_brand_name_en ? p.product_brand_name_en : p.product_brand_name) || p.product_type_name || ''
					};
				});
				solutionsCatalog.forEach(function (s) {
					map['solution:' + s.id] = {
						id: Number(s.id),
						item_type: 'solution',
						name: (mpIsEn && s.name_en ? s.name_en : s.name) || '',
						img: s.img || '',
						brand: 'Duck Riders Solutions'
					};
				});

				function esc(s) {
					return String(s || '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
				}

				function render() {
					var listEl = document.getElementById('drMpRqItemsList');
					var emptyEl = document.getElementById('drMpRqEmptyState');
					var hiddenEl = document.getElementById('drMpRqHiddenInputs');
					var badgeEl = document.getElementById('drMpRqCountBadge');
					var submitBtn = document.getElementById('drMpRqSubmitBtn');
					if (!listEl) return;

					if (badgeEl) badgeEl.textContent = items.length + mpRqI18n.items_count_suffix;
					emptyEl.hidden = items.length > 0;
					submitBtn.disabled = items.length === 0;

					var html = '';
					var hid = '';
					items.forEach(function (it, idx) {
						var itype = it.item_type === 'solution' ? 'solution' : 'product';
						var imgSrc = '/frontend/img/p12.png';
						if (it.img) {
							imgSrc = itype === 'solution'
								? '/backend/img/solutions/solution_' + it.id + '/' + encodeURIComponent(it.img)
								: '/backend/img/products/product_' + it.id + '/product_image_' + it.id + '/' + encodeURIComponent(it.img);
						}
						html += '<article class="dr-mp-card" style="padding: 10px 12px; display: flex; align-items: center; justify-content: space-between; gap: 8px;">';
						html += '  <div style="display: flex; align-items: center; gap: 8px; min-width: 0; flex: 1;">';
						html += '    <img src="' + imgSrc + '" onerror="this.onerror=null;this.src=\'/frontend/img/p12.png\';" alt="' + esc(it.name) + '" style="width: 52px; height: 44px; border-radius: 8px; object-fit: contain; background: #f2f4f3; padding: 3px; flex-shrink: 0;">';
						html += '    <div style="min-width: 0;">';
						html += '      <span class="dr-mp-mono" style="font-size: 10px; font-weight: 600; color: #005f2e;">' + esc(it.brand || 'REQUEST QUOTE') + '</span>';
						html += '      <h3 style="margin: 0; font-size: 13.5px; font-weight: 700; color: #191c1c; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">' + esc(it.name) + '</h3>';
						html += '    </div>';
						html += '  </div>';
						html += '  <div class="dr-mp-qty-stepper" style="flex-shrink: 0;">';
						html += '    <button type="button" class="dr-mp-qty-btn" onclick="window.drMpRqStep(' + idx + ', -1)">-</button>';
						html += '    <span class="dr-mp-tabular" style="min-width: 22px; text-align: center; font-size: 13.5px; font-weight: 700;">' + it.amount + '</span>';
						html += '    <button type="button" class="dr-mp-qty-btn" onclick="window.drMpRqStep(' + idx + ', 1)">+</button>';
						html += '    <button type="button" onclick="window.drMpRqRem(' + idx + ')" aria-label="' + esc(mpRqI18n.js_remove) + '" style="border: 0; background: transparent; color: #ba1a1a; padding: 4px; cursor: pointer;"><span class="material-symbols-outlined" style="font-size: 17px;">delete</span></button>';
						html += '  </div>';
						html += '</article>';

						hid += '<input type="hidden" name="items[' + idx + '][id]" value="' + it.id + '">';
						hid += '<input type="hidden" name="items[' + idx + '][item_type]" value="' + itype + '">';
						hid += '<input type="hidden" name="items[' + idx + '][amount]" value="' + it.amount + '">';
					});
					listEl.innerHTML = html;
					hiddenEl.innerHTML = hid;
				}

				window.drMpRqStep = function (idx, d) {
					if (!items[idx]) return;
					items[idx].amount = Math.max(1, items[idx].amount + d);
					render();
				};
				window.drMpRqRem = function (idx) {
					items.splice(idx, 1);
					render();
				};

				var addBtn = document.getElementById('drMpRqAddBtn');
				var addSel = document.getElementById('drMpRqAddSelect');
				if (addBtn && addSel) {
					addBtn.addEventListener('click', function () {
						var k = addSel.value;
						if (!k || !map[k]) return;
						var ex = items.find(function (x) { return x.item_type + ':' + x.id === k; });
						if (ex) { ex.amount += 1; } else { items.push(Object.assign({ amount: 1 }, map[k])); }
						addSel.value = '';
						render();
						if (typeof window.drMpShowToast === 'function') window.drMpShowToast(mpRqI18n.js_added_toast);
					});
				}
				render();
			})();
		</script>
	@endif
@endsection
