{{-- หน้าโปรไฟล์สมาชิก (Customer Profile) — แสดง/จัดการข้อมูลส่วนตัวของลูกค้าที่เข้าสู่ระบบ (รองรับ Mobile Portrait ผ่าน partial mobile_portrait_portal) --}}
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
                <p class="breadcrumbs"><span class="mr-2">{{ __('commerce.portal.tab_profile') }}</span> </p>
                <h1 class="mb-0 bread">{{ __('commerce.portal.profile_hero') }}</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section pt-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">{{ __('frontend.common.home') }}</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ __('commerce.portal.tab_profile') }}</li>
            </ol>
        </nav>


        <div class="row p-3">

            <div class="col-sm-3 text-center profile-btn-active p-2">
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
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/downloads">
                    <p class="m-0 text-white profile-btn-font">{{ __('commerce.portal.tab_downloads') }}</p>
                </a>
            </div>
            <div class="col-sm-12 p-3">
                <div class=" card row p-3">
                @if("" != session()->get('error'))
                <div class="alert alert-danger alert-dismissable" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('frontend.common.warning') }}</h5>
                    <p class="mb-0">{!! session()->get('error') !!}</p>
                </div>
                @endif

                @if("" != session()->get('success'))
                <div class="alert alert-success alert-dismissable" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> {{ __('frontend.common.success') }}</h5>
                    <p class="mb-0">{!! session()->get('success') !!}</p>
                </div>
                @endif

                    <form action="save_profile" class="billing-form" method="post">
                        @csrf
                        <h3 class="mb-4 billing-heading">{{ __('commerce.portal.profile_heading') }}</h3>
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">{{ __('commerce.checkout.first_name') }}</label>
                                    <input type="text"  name="first_name" max="64" value="{{ $address['first_name']??'' }}" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastname">{{ __('commerce.checkout.last_name') }}</label>
                                    <input type="text"  name="last_name"  max="64" value="{{ $address['last_name']??'' }}" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="streetaddress">{{ __('commerce.checkout.street_address') }}</label>
                                    <input type="text" name="address1"  class="form-control" value="{{ $address['address1']??'' }}" placeholder="{{ __('commerce.checkout.street_placeholder') }}" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="towncity">{{ __('commerce.checkout.town_city') }}</label>
                                    <input type="text" name="address2"  class="form-control" value="{{ $address['address2']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="postcodezip">{{ __('commerce.checkout.postcode') }}</label>
                                    <input type="text" name="postcode"  class="form-control" value="{{ $address['postcode']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="streetaddress">{{ __('commerce.portal.country_province') }}</label>
                                    <input type="text" name="address3"  class="form-control" value="{{ $address['address3']??'' }}" placeholder="{{ __('commerce.checkout.province') }}" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">{{ __('commerce.checkout.phone') }}</label>
                                    <input type="text" name="phone"  class="form-control" max="15" value="{{ $address['phone']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emailaddress">{{ __('commerce.checkout.email') }}</label>
                                    <input type="text" name="email" value="{{ $email??'' }}" class="form-control"  placeholder="" disabled>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12 text-rigth">
                                <p class="text-center">
                                    <button type="submit" class="btn btn-primary py-3 px-4">{{ __('frontend.common.save') }}</button>
                                </p>

                            </div>

                        </div>
                    </form><!-- END -->
                </div>

                @if(!empty($quotation_history_items) && count($quotation_history_items) > 0)
                <div class="card row p-3 mt-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h4 class="mb-0" style="font-weight:700;color:#005f2e;">ใบเสนอราคาที่ได้รับ (Quotations)</h4>
                        <a href="/purchase_history" class="btn btn-sm btn-outline-success">ดูทั้งหมดในประวัติ</a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>เลขที่ใบเสนอราคา</th>
                                    <th>สถานะ</th>
                                    <th>ยอดรวม</th>
                                    <th>วันที่อัปเดต</th>
                                    <th>เอกสาร</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($quotation_history_items as $qtItem)
                                <tr>
                                    <td><strong>{{ $qtItem['code'] }}</strong></td>
                                    <td><span class="badge badge-{{ $qtItem['status_tone'] ?? 'info' }}">{{ $qtItem['status_label'] }}</span></td>
                                    <td>{{ !empty($qtItem['total_cost']) ? '฿' . number_format((float)$qtItem['total_cost'], 2) : '-' }}</td>
                                    <td>{{ $qtItem['updated_at'] }}</td>
                                    <td>
                                        @if(!empty($qtItem['pdf_path']))
                                            <a href="/quotation/download/{{ $qtItem['id'] }}" target="_blank" class="btn btn-danger btn-xs" style="padding:2px 10px;font-size:12px;">
                                                <i class="fa-solid fa-file-pdf mr-1"></i> ดาวน์โหลด PDF
                                            </a>
                                        @else
                                            <span class="text-muted small">กำลังจัดทำ</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif

            </div>

        </div>
    </div>
</section>

@endsection

@section('mp_custom_header')
	@include('frontend.partials.mobile_portrait_portal_header')
@endsection

@section('mobile_portrait_content')
	@include('frontend.partials.mobile_portrait_portal', ['portalMode' => 'profile'])
@endsection