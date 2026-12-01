@extends('frontend.layouts.default') 
@section('content')

<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
    <div class="container">
        <div class="row no-gutters slider-text align-items-center justify-content-center">
            <div class="col-md-9 ftco-animate text-center">
                <p class="breadcrumbs"><span class="mr-2"><a href="{{ url('/') }}">Home</a></span> <span>404</span></p>
                <h1 class="mb-0 bread">Page Not Found / 404</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section">
    <div class="container">
        <div class="row justify-content-center text-center py-5">
            <div class="col-md-8">
                <h1 class="display-1 text-primary font-weight-bold">404</h1>
                <h3 class="mb-4 font-weight-bold">ขออภัย ไม่พบหน้าที่ท่านกำลังค้นหา</h3>
                <p class="text-muted mb-5">หน้าเว็บไซต์ที่คุณเรียกใช้อาจถูกย้าย ลบ หรือกรอก URL ไม่ถูกต้อง คุณสามารถกลับไปที่หน้าแรกหรือเลือกชมสินค้าและบริการของเรา</p>
                <div>
                    <a href="{{ url('/') }}" class="btn btn-primary py-3 px-4 mx-1">กลับสู่หน้าแรก</a>
                    <a href="{{ url('/products') }}" class="btn btn-outline-primary py-3 px-4 mx-1">เลือกชมสินค้า</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
