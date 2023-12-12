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
<link href="assets/css/demo.css" rel="stylesheet" />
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
                    <p class="m-0 text-white profile-btn-font">ข้อมูส่วนตัว</p>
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
                    <p class="m-0 text-white profile-btn-font">ดาว์โหลด / เอกสาร</p>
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
                                <div class="table-responsive">
                                    <!-- Table -->
                                    <table class="table mb-0 text-nowrap table-hover table-centered table-with-checkbox ">
                                        <!-- Table Head -->
                                        <thead class="table-light">
                                            <tr>
                                                <th>ORDER</th>
                                                <th>Customer</th>
                                                <th>Date</th>
                                                <th>Items</th>
                                                <!-- <th>payment</th> -->
                                                <th>Total</th>
                                                <th>Order Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- Table body -->
                                            <tr>
                                                <td>
                                                    <a href="#" class="fw-semibold">
                                                        #GK00017
                                                    </a>
                                                </td>
                                                <td>
                                                    Harold Gonzalez
                                                </td>
                                                <td>
                                                    3 Oct, 2022 10:02 PM

                                                </td>
                                                <td>
                                                    1 Items

                                                </td>
                                                <!-- <td>
                                                    <span class="badge text-success bg-light-success">Paid</span>
                                                </td> -->
                                                <td>
                                                    120.00
                                                </td>

                                                <td>
                                                    <span class="badge text-info bg-light-info">Shipped</span>
                                                </td>
                                                <td>
                                                    <a data-placement="top" class="btn btn-info btn-xs glyphicon glyphicon-ok" href="/order_detail" title="View">ดู</a>
                                                    <!-- <a data-placement="top" class="btn btn-success btn-xs glyphicon glyphicon-ok" href="#" title="View">ยืนยัน</a>
                                                    <a data-placement="top" class="btn btn-danger btn-xs glyphicon glyphicon-trash" href="#" title="Danger">ยกเลิก</a> -->
                                              
                                                </td>
                                            </tr>


                                            <tr>
                                                <td>
                                                    <a href="#" class="fw-semibold">
                                                        #GK00015
                                                    </a>
                                                </td>
                                                <td>
                                                    Gary Faulkner

                                                </td>
                                                <td>
                                                    8 August, 2022 8:13 AM

                                                </td>
                                                <td>
                                                    4 Items

                                                </td>
                                                <!-- <td>
                                                    <span class="badge text-danger bg-light-danger">Failed</span>
                                                </td> -->
                                                <td>
                                                    $113.42
                                                </td>

                                                <td>
                                                    <span class="badge text-danger bg-light-danger">Cancelled</span>
                                                </td>
                                                <td>
                                                <a data-placement="top" class="btn btn-info btn-xs glyphicon glyphicon-ok" href="/order_detail" title="View">ดู</a>
                                                    <!-- <a data-placement="top" class="btn btn-success btn-xs glyphicon glyphicon-ok" href="#" title="View">ยืนยัน</a>
                                                    <a data-placement="top" class="btn btn-danger btn-xs glyphicon glyphicon-trash" href="#" title="Danger">ยกเลิก</a> -->
                                              
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <a href="#" class="fw-semibold">
                                                        #GK00014
                                                    </a>
                                                </td>
                                                <td>
                                                    Steve Nelson</td>
                                                <td>
                                                    26 July, 2022 10:19 AM
                                                </td>
                                                <td>
                                                    1 Items

                                                </td>
                                                <!-- <td>
                                                    <span class="badge text-warning bg-light-warning">Pending</span>
                                                </td> -->
                                                <td>
                                                    $425.31
                                                </td>

                                                <td>
                                                    <span class="badge text-warning bg-light-warning">Processing</span>
                                                </td>
                                                <td>
                                                    <a data-placement="top" class="btn btn-info btn-xs glyphicon glyphicon-ok" href="/order_detail" title="View">ดู</a>
                                                    <!-- <a data-placement="top" class="btn btn-success btn-xs glyphicon glyphicon-ok" href="#" title="View">ยืนยัน</a> -->
                                                    <!-- <a data-placement="top" class="btn btn-danger btn-xs glyphicon glyphicon-trash" href="#" title="Danger">ยกเลิก</a> -->
                                              
                                                </td>
                                            </tr>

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