{{-- หน้านโยบายความเป็นส่วนตัว (Privacy Policy / PDPA) --}}
@extends('frontend.layouts.default') 
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">{{ __('frontend.common.home') }}</a></span> <span>{{ __('pages.privacy.breadcrumb') }}</span></p>
                <h1 class="mb-0 bread">{{ __('pages.privacy.hero') }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10 bg-white p-4 p-md-5 rounded shadow-sm">
                <h2 class="mb-4 f1_color">{{ __('pages.privacy.heading') }}</h2>
                <p class="text-muted">{{ __('pages.privacy.updated') }}</p>
                <hr>
                
                <h4 class="mt-4 font-weight-bold">{{ __('pages.privacy.s1_title') }}</h4>
                <p>{{ __('pages.privacy.s1_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.privacy.s2_title') }}</h4>
                <p>{{ __('pages.privacy.s2_intro') }}</p>
                <ul>
                    @foreach(__('pages.privacy.s2_items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.privacy.s3_title') }}</h4>
                <p>{{ __('pages.privacy.s3_intro') }}</p>
                <ul>
                    @foreach(__('pages.privacy.s3_items') as $item)
                        <li>{{ $item }}</li>
                    @endforeach
                </ul>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.privacy.s4_title') }}</h4>
                <p>{{ __('pages.privacy.s4_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.privacy.s5_title') }}</h4>
                <p>{{ __('pages.privacy.s5_body') }}</p>

                <h4 class="mt-4 font-weight-bold">{{ __('pages.privacy.s6_title') }}</h4>
                <p><strong>{{ __('pages.terms.contact_company') }}</strong><br>
                {{ __('pages.terms.contact_addr') }}<br>
                {{ __('pages.terms.contact_line') }}</p>
            </div>
        </div>
    </div>
</section>

@endsection
