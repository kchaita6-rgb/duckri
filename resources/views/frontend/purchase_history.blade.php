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
                <p class="breadcrumbs"><span class="mr-2">ประวัติการสั่งซื้อ</span> </p>
                <h1 class="mb-0 bread">Purchase History</h1>
            </div>
        </div>
    </div>
</div>

<section class="ftco-section pt-5">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
                <li class="breadcrumb-item active" aria-current="page">ประวัติการสั่งซื้อ</li>
            </ol>
        </nav>


        <div class="row p-3">
            <div class="col-sm-3 text-center profile-btn p-2">
                <a href="/profile">
                    <p class="m-0 text-white profile-btn-font">ข้อมูลส่วนตัว</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn  p-2">
                <a href="/security">
                    <p class="m-0 text-white profile-btn-font">ความปลอดภัย</p>
                </a>
            </div>
            <div class="col-sm-3 text-center profile-btn-active  p-2">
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
                    <div>
                        <div class="tab-content" id="tabContent">
                            <!-- Tab -->
                            <div class="tab-pane fade active show" id="all-orders" role="tabpanel" aria-labelledby="all-orders-tab">
                                <div class="" style="    position: relative;
    padding: 1rem;
    margin: 1rem -15px 0;
    border: solid #f8f9fa;
    border-width: 0.2rem 0 0;
">
                                    <div class="table-responsive-sm">
                                        <table class="table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th>Order</th>
                                                    <th>Date</th>
                                                    <th>Total</th>
                                                    <th>Order Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($purchase_history as $item)
                                                <tr>
                                                    <td>
                                                        <a href="#" class="fw-semibold">
                                                            #{{ $item->id }}
                                                        </a>
                                                    </td>
                                                    <td>
                                                        {{ $item->created_at }}
                                                    </td>
                                                    <td>
                                                        {{ $item->total_cost }}
                                                    </td>
                                                    <td>
                                                        @if($item->status == 0)
                                                        <span class="badge text-warning bg-light-warning">รอการชำระเงิน</span>
                                                        @elseif($item->status == 1)
                                                        <span class="badge text-info bg-light-info">ชำระเงินเสร็จ</span>
                                                        @elseif($item->status == 2)
                                                        <span class="badge text-info bg-light-info">เตรียมสินค้า</span>
                                                        @elseif($item->status == 3)
                                                        <span class="badge text-info bg-light-info">จัดส่งแล้ว</span>
                                                        @elseif($item->status == 4)
                                                        <span class="badge text-danger bg-light-danger">ยกเลิก</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        <a data-placement="top" class="btn btn-info btn-xs glyphicon glyphicon-ok" href="/order_detail/{{ $item->id }}" title="View">ดู</a>
                                                        @if($item->status == 0)
                                                        <a data-placement="top" class="btn btn-danger btn-xs glyphicon glyphicon-trash" href="/cancel_order/{{ $item->id }}" title="Danger">ยกเลิก</a>
                                                        @endif
                                                        <!-- <a data-placement="top" class="btn btn-info btn-xs glyphicon glyphicon-ok" href="/order_detail/{{ $item->id }}" title="View">ดู</a> -->
                                                        <!-- <a data-placement="top" class="btn btn-success btn-xs glyphicon glyphicon-ok" href="#" title="View">ยืนยัน</a>
                                                             <a data-placement="top" class="btn btn-danger btn-xs glyphicon glyphicon-trash" href="#" title="Danger">ยกเลิก</a> -->
                                                    </td>
                                                </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection