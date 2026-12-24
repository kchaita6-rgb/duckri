{{-- หน้าประวัติการสั่งซื้อและติดตามสถานะใบเสนอราคา/PO (Purchase History & Tracking) — ค้นหาและแสดงสถานะผ่าน partial tracking_status_card --}}
@extends('frontend.layouts.default')
@section('content')
<style>
    .product-image-thumbs {
        -ms-flex-align: stretch;
        align-items: stretch;
        display: -ms-flexbox;
        display: flex;
        margin-top: 2rem;
    }

    .product-image-thumb {
        box-shadow: 0 1px 2px rgba(0, 0, 0, .075);
        border-radius: 0.25rem;
        background-color: #fff;
        border: 1px solid #dee2e6;
        display: -ms-flexbox;
        display: flex;
        margin-right: 1rem;
        max-width: 7rem;
        padding: 0.5rem;
    }

    .profile-btn-active {
        background-color: #FF9500;
    }

    .profile-btn {
        background-color: #999999;
    }

    .profile-btn-font {
        font-size: 13px;
    }
</style>

<!-- CSS Just for demo purpose, don't include it in your project -->
<link href="/assets/css/demo.css" rel="stylesheet" />
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2">{{ __('commerce.portal.tab_history') }}</span> </p>
                <h1 class="mb-0 bread">{{ __('commerce.portal.history_hero') }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section pt-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">{{ __('frontend.common.home') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('commerce.portal.tab_history') }}</li>
            </ol>
        </nav>


        <div class="row p-3">
            <div class="col-sm-3 text-center profile-btn p-2">
                <a href="/profile">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_profile') }}</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/security">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_security') }}</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn-active  p-2">
                <a href="/purchase_history">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_history') }}</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/downloads">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_downloads') }}</p>
                </a>
            </div>
            <div class="col-sm-12 p-3">
                <div class="card row p-4" style="border-radius: 12px;">
                    {{-- QT / PO Status Lookup Box --}}
                    <div class="mb-4 p-3" style="background: #f8faf9; border: 1px solid #d1dbd3; border-radius: 12px;">
                        <h4 class="mb-1" style="font-size: 1.05rem; font-weight: 700; color: #0f172a;">
                            {{ __('commerce.portal.lookup_title') }}
                        </h4>
                        <p class="text-muted mb-3" style="font-size: 0.88rem;">
                            {{ __('commerce.portal.lookup_desc') }}
                        </p>
                        <form method="GET" action="/purchase_history" class="form-row align-items-center">
                            <div class="col-md-8 col-sm-12 mb-2 mb-md-0">
                                <input type="text"
                                       name="code"
                                       value="{{ $searchCode ?? '' }}"
                                       class="form-control"
                                       placeholder="{{ __('commerce.portal.lookup_placeholder') }}"
                                       style="height: 46px; border-radius: 9999px; padding-left: 18px; border-color: #becabc;">
                            </div>
                            <div class="col-md-4 col-sm-12 d-flex" style="gap: 8px;">
                                <button type="submit" class="btn btn-success flex-fill" style="height: 46px; border-radius: 9999px; background: #005f2e; border-color: #005f2e; font-weight: 600;">
                                    {{ __('commerce.portal.lookup_btn') }}
                                </button>
                                @if(!empty($hasSearched))
                                    <a href="/purchase_history" class="btn btn-outline-secondary d-inline-flex align-items-center justify-content-center" style="height: 46px; border-radius: 9999px; padding: 0 16px;">
                                        {{ __('commerce.portal.clear_btn') }}
                                    </a>
                                @endif
                            </div>
                        </form>
                    </div>

                    {{-- Search Results from /backend --}}
                    @if(!empty($hasSearched))
                        <div class="mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap" style="gap: 8px;">
                                <h4 class="m-0" style="font-size: 1.05rem; font-weight: 700; color: #005f2e;">
                                    {{ __('commerce.portal.search_results_title', ['code' => $searchCode]) }}
                                </h4>
                                <span class="badge badge-light border px-3 py-1">{{ __('commerce.portal.search_found', ['count' => count($lookupResults ?? [])]) }}</span>
                            </div>

                            @if(!empty($lookupResults) && count($lookupResults) > 0)
                                <div style="display: flex; flex-direction: column; gap: 14px;">
                                    @foreach($lookupResults as $res)
                                        @include('frontend.partials.tracking_status_card', ['item' => $res])
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-warning mb-0" style="border-radius: 10px;">
                                    <strong>{{ __('commerce.portal.not_found_title', ['code' => $searchCode]) }}</strong> — {{ __('commerce.portal.not_found_desc') }} <a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer">LINE @duckriders (090-908-9678)</a>
                                </div>
                            @endif
                        </div>
                    @endif

                    @php
                        $desktopOrders = isset($purchase_history_items) ? $purchase_history_items : [];
                        $desktopQuotes = isset($quotation_history_items) ? $quotation_history_items : [];
                    @endphp

                    @if(!empty($isLogin))
                        <ul class="nav nav-tabs mb-3" id="phHistoryTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="ph-orders-tab" data-toggle="tab" href="#ph-orders" role="tab" aria-controls="ph-orders" aria-selected="true">
                                    {{ __('commerce.portal.orders_tab') }} <span class="badge badge-secondary ml-1">{{ count($desktopOrders) }}</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" id="ph-quotes-tab" data-toggle="tab" href="#ph-quotes" role="tab" aria-controls="ph-quotes" aria-selected="false">
                                    {{ __('commerce.portal.quotes_tab') }} <span class="badge badge-secondary ml-1">{{ count($desktopQuotes) }}</span>
                                </a>
                            </li>
                        </ul>

                        <div class="tab-content" id="phHistoryTabContent">
                            <div class="tab-pane fade show active" id="ph-orders" role="tabpanel" aria-labelledby="ph-orders-tab">
                                @if(count($desktopOrders) > 0)
                                    <div class="table-responsive-sm">
                                        <table class="table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>{{ __('commerce.portal.col_po') }}</th>
                                                    <th>{{ __('commerce.portal.col_date') }}</th>
                                                    <th>{{ __('commerce.portal.col_total') }}</th>
                                                    <th>{{ __('commerce.portal.col_status') }}</th>
                                                    <th>{{ __('commerce.portal.col_tracking') }}</th>
                                                    <th>{{ __('commerce.portal.col_action') }}</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($desktopOrders as $ord)
                                                    <tr>
                                                        <td>
                                                            <a href="/order_detail/{{ $ord['id'] }}" class="font-weight-bold" style="color: #005f2e;">
                                                                {{ $ord['code'] }}
                                                            </a>
                                                        </td>
                                                        <td>{{ $ord['created_at'] }}</td>
                                                        <td>฿{{ number_format((float)$ord['total_cost'], 2) }}</td>
                                                        <td>
                                                            @if($ord['status'] == 0)
                                                                <span class="badge badge-warning">{{ $ord['status_short'] }}</span>
                                                            @elseif($ord['status'] == 1 || $ord['status'] == 2)
                                                                <span class="badge badge-info">{{ $ord['status_short'] }}</span>
                                                            @elseif($ord['status'] == 3)
                                                                <span class="badge badge-success">{{ $ord['status_short'] }}</span>
                                                            @else
                                                                <span class="badge badge-danger">{{ $ord['status_short'] }}</span>
                                                            @endif
                                                            @if(!empty($ord['admin_note']))
                                                                <div class="small text-muted mt-1">{{ $ord['admin_note'] }}</div>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @if(!empty($ord['tracking_number']))
                                                                <div><small class="text-muted">Tracking:</small> <strong>{{ $ord['tracking_number'] }}</strong></div>
                                                            @endif
                                                            @if(!empty($ord['linked_project']))
                                                                <div class="small text-success">
                                                                    Project: {{ $ord['linked_project']['status_label'] }} ({{ $ord['linked_project']['progress'] }}%)
                                                                </div>
                                                            @endif
                                                            @if(empty($ord['tracking_number']) && empty($ord['linked_project']))
                                                                <span class="text-muted">-</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a class="btn btn-info btn-sm" href="/order_detail/{{ $ord['id'] }}">{{ __('commerce.portal.btn_view') }}</a>
                                                            @if($ord['status'] == 0)
                                                                <a class="btn btn-danger btn-sm" href="/cancel_order/{{ $ord['id'] }}" onclick="return confirm(@json(__('commerce.portal.confirm_cancel')));">{{ __('commerce.portal.btn_cancel') }}</a>
                                                            @endif
                                                        </td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                @else
                                    <p class="text-muted mb-0 py-3 text-center">{{ __('commerce.portal.empty_orders') }}</p>
                                @endif
                            </div>

                            <div class="tab-pane fade" id="ph-quotes" role="tabpanel" aria-labelledby="ph-quotes-tab">
                                @if(count($desktopQuotes) > 0)
                                    <div style="display: flex; flex-direction: column; gap: 12px;">
                                        @foreach($desktopQuotes as $qt)
                                            @include('frontend.partials.tracking_status_card', ['item' => $qt])
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-muted mb-0 py-3 text-center">{{ __('commerce.portal.empty_quotes') }}</p>
                                @endif
                            </div>
                        </div>
                    @elseif(empty($hasSearched))
                        <div class="text-center py-4 px-3" style="background: #f8fafc; border-radius: 10px; border: 1px dashed #cbd5e1;">
                            <p class="mb-2" style="font-weight: 600; color: #334155;">
                                {{ __('commerce.portal.guest_prompt_1') }}
                            </p>
                            <p class="text-muted mb-0" style="font-size: 0.9rem;">
                                {{ __('commerce.portal.guest_prompt_2') }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('mp_custom_header')
	@include('frontend.partials.mobile_portrait_portal_header')
@endsection

@section('mobile_portrait_content')
	@include('frontend.partials.mobile_portrait_portal', ['portalMode' => 'tracking'])
@endsection