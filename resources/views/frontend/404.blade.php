{{-- หน้าแจ้งไม่พบหน้าเว็บ (HTTP 404 Error) พร้อมปุ่มกลับหน้าแรกและไปหน้าสินค้า --}}
@extends('frontend.layouts.default') 
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">{{ __('frontend.common.home') }}</a></span> <span>404</span></p>
                <h1 class="mb-0 bread">{{ __('pages.not_found.hero') }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center text-center py-5">
            <div class="col-md-8">
                <h1 class="display-1 text-primary font-weight-bold">404</h1>
                <h3 class="mb-4 font-weight-bold">{{ __('pages.not_found.title') }}</h3>
                <p class="text-muted mb-5">{{ __('pages.not_found.desc') }}</p>
                <div>
                    <a href="{{ url('/') }}" class="btn btn-primary py-3 px-4 mx-1">{{ __('pages.not_found.home_btn') }}</a>
                    <a href="{{ url('/products') }}" class="btn btn-outline-primary py-3 px-4 mx-1">{{ __('pages.not_found.products_btn') }}</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
