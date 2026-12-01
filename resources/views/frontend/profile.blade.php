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
                <p class="breadcrumbs"><span class="mr-2">โปรไฟล์</span> </p>
                <h1 class="mb-0 bread">Profile</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section pt-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
                <li class="breadcrumb-item active" aria-current="page">โปรไฟล์</li>
            </ol>
        </nav>


        <div class="row p-3">

            <div class="col-sm-3 text-center profile-btn-active p-2">
                <a href="/profile">
                    <p class="m-0 text-white profile-btn-font">ข้อมูลส่วนตัว</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/security">
                    <p class="m-0 text-white profile-btn-font">ความปลอดภัย</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/purchase_history">
                    <p class="m-0 text-white profile-btn-font">ประวัติการสั่งซื้อ</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/downloads">
                    <p class="m-0 text-white profile-btn-font">ดาวน์โหลด / เอกสาร</p>
                </a>
            </div>
            <div class="col-sm-12 p-3">
                <div class=" card row p-3">
                @if("" != session()->get('error'))
                <div class="alert alert-danger alert-dismissable" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> คำเตือน</h5>
                    <p class="mb-0">{!! session()->get('error') !!}</p>
                </div>
                @enderror  

                @if("" != session()->get('success'))
                <div class="alert alert-success alert-dismissable" role="alert">
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-triangle-exclamation"></i> สำเร็จ</h5>
                    <p class="mb-0">{!! session()->get('success') !!}</p>
                </div>
                @enderror  

                    <form action="save_profile" class="billing-form" method="post">
                        @csrf
                        <h3 class="mb-4 billing-heading">ที่อยู่การจัดส่ง </h3>
                        <div class="row align-items-end">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="firstname">First Name / ชื่อ</label>
                                    <input type="text"  name="first_name" max="64" value="{{ $address['first_name']??'' }}" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lastname">Last Name / นามสกุล</label>
                                    <input type="text"  name="last_name"  max="64" value="{{ $address['last_name']??'' }}" class="form-control" placeholder="" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="streetaddress">Street Address / ที่อยู่</label>
                                    <input type="text" name="address1"  class="form-control" value="{{ $address['address1']??'' }}" placeholder="House number and street name" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="towncity">Town / City / อำเภอ</label>
                                    <input type="text" name="address2"  class="form-control" value="{{ $address['address2']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="postcodezip">Postcode / ZIP / รหัสไปรษณีย์</label>
                                    <input type="text" name="postcode"  class="form-control" value="{{ $address['postcode']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="streetaddress">Country / ประเทศ</label>
                                    <input type="text" name="address3"  class="form-control" value="{{ $address['address3']??'' }}" placeholder="House number and street name" required>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="phone">Phone / เบอร์</label>
                                    <input type="text" name="phone"  class="form-control" max="15" value="{{ $address['phone']??'' }}" placeholder="" required>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="emailaddress">Email Address</label>
                                    <input type="text" name="email" value="{{ $email??'' }}" class="form-control"  placeholder="" disabled>
                                </div>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12 text-rigth">
                                <p class="text-center">
                                    <button type="submit" class="btn btn-primary py-3 px-4">บันทึก</button>
                                </p>

                            </div>

                        </div>
                    </form><!-- END -->
                </div>

            </div>

        </div>
    </div>
</section>

@endsection