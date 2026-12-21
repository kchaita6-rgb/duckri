{{-- หน้าข้อกำหนดและเงื่อนไขการใช้งานเว็บไซต์ (Terms & Conditions) --}}
@extends('frontend.layouts.default') 
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">{{ __('frontend.common.home') }}</a></span> <span>{{ __('pages.terms.breadcrumb') }}</span></p>
                <h1 class="mb-0 bread">{{ __('pages.terms.hero') }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 bg-white p-4 p-md-5 rounded shadow-sm">
                <h2 class="mb-4 f1_color">{{ __('pages.terms.heading') }}</h2>
                <p class="text-muted">{{ __('pages.terms.updated') }}</p>
                <hr>
                
                <h4 class="mt-4 font-weight-bold">{{ __('pages.terms.s1_title') }}</h4>
                <p>{{ __('pages.terms.s1_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.terms.s2_title') }}</h4>
                <p>{{ __('pages.terms.s2_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.terms.s3_title') }}</h4>
                <p>{{ __('pages.terms.s3_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.terms.s4_title') }}</h4>
                <p>{{ __('pages.terms.s4_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.terms.s5_title') }}</h4>
                <p>{{ __('pages.terms.s5_body') }}<br>
                <strong>{{ __('pages.terms.contact_company') }}</strong><br>
                {{ __('pages.terms.contact_addr') }}<br>
                {{ __('pages.terms.contact_line') }}</p>
            </div>
        </div>
    </div>
</section>

@endsection
