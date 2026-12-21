{{-- หน้าศูนย์ดาวน์โหลดเอกสารของสมาชิก (Downloads Portal) — แสดงไฟล์เอกสาร/คู่มือที่ดาวน์โหลดได้ (รองรับ Desktop และ Mobile Portrait ผ่าน partial mobile_portrait_portal) --}}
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
    .table-sm td, .table-sm th {
    padding: 0.3rem !important;
}

</style>

<!-- CSS Just for demo purpose, don't include it in your project -->
<link href="/assets/css/demo.css" rel="stylesheet" />
<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('frontend.common.home') }}</a></span> <span>{{ __('commerce.portal.downloads_breadcrumb') }}</span></p>
                <h1 class="mb-0 bread">{{ __('commerce.portal.downloads_hero') }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section pt-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">{{ __('frontend.common.home') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('commerce.portal.downloads_breadcrumb') }}</li>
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
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/purchase_history">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_history') }}</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn-active  p-2">
                <a href="/downloads">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_downloads') }}</p>
                </a>
            </div>
            <div class="col-sm-12 p-3">
                <div class=" card row p-3">
                    <table class="table table-sm">
                        <thead  class="thead-dark">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">{{ __('commerce.portal.downloads_col_item') }}</th>
                                <th scope="col">{{ __('commerce.portal.downloads_col_link') }}</th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($link_program as $key => $item)
                            <tr>
                                <th scope="row">{{ $key + 1 }}</th>
                                <td>{{ dr_t_field($item, 'program_name') }}</td>
                                <td><a href="{{ $item->link }}" target="_blank" rel="noopener noreferrer">{{ __('commerce.portal.downloads_btn') }}</a></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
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
	@include('frontend.partials.mobile_portrait_portal', ['portalMode' => 'downloads'])
@endsection