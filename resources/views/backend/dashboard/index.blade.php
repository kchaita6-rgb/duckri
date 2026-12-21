
{{--
  ไฟล์: resources/views/backend/dashboard/index.blade.php
  หน้าที่: หน้าหลัก Dashboard หลังบ้าน แสดงภาพรวมรายได้ ยอดออเดอร์ จำนวนสมาชิก กราฟสถิติ สินค้าขายดี และออเดอร์ล่าสุด
  Layout: backend.layouts.dashboard
  ตัวแปรหลักที่รับจาก Controller: $totalIncome, $totalOrder, $amountUserPurcharge, $amount_user,
    $percentage_growth, $monthName, $hot_product, $lastOrder, $order_status_text,
    ข้อมูลกราฟ: $order_this_month, $order_last_month, $lastSevenDays, $max_order,
    $arrayQuarterThisYear, $arrayQuarterLastYear, $last4Months
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">หน้าหลัก <small>(Home) <?php echo "http://" . $_SERVER['SERVER_NAME']; ?></small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item">Home</li>          
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->
<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <!-- บล็อก -->
    {{-- บล็อกการ์ดสรุปตัวเลขภาพรวม (KPI Cards): รายได้รวม, ออเดอร์สำเร็จ, สมาชิกที่สั่งซื้อ, ยอดสมัครทั้งหมด --}}
    <div class="row">
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon bg-info elevation-1">
            <i class="fa-solid fa-money-bill-trend-up"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">รายได้รวมทั้งหมด</span>
            <span class="info-box-number">
              {{ number_format($totalIncome,2) }} บาท              
            </span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
            <!-- fix for small devices only -->
      <div class="clearfix hidden-md-up"></div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-success elevation-1"><i class="fas fa-shopping-cart"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">รายการสั่งซื้อสำเร็จ</span>
            <span class="info-box-number">{{ $totalOrder }} ออเดอร์</span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>

      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-danger elevation-1">
            <i class="fa-solid fa-address-book"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">สมาชิกที่สั่งซื้อ</span>
            <span class="info-box-number">{{ $amountUserPurcharge }} <small>คน</small></span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->

      <!-- /.col -->
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box mb-3">
          <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-users"></i></span>

          <div class="info-box-content">
            <span class="info-box-text">ยอดสมัครทั้งหมด</span>
            <span class="info-box-number">{{ $amount_user }} <small>คน</small></span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
    </div>


    {{-- แถวหลักแบ่ง 2 คอลัมน์: ซ้าย=กราฟยอดออเดอร์/สินค้าขายดี, ขวา=กราฟรายได้รวม/ออเดอร์ล่าสุด --}}
    <div class="row">
      <div class="col-lg-6">
        {{-- กราฟเส้นแสดงจำนวนยอดออเดอร์ 7 วันย้อนหลัง เปรียบเทียบเดือนนี้กับเดือนที่แล้ว --}}
        <!-- กราฟจำนวนยอดออเดอร์-->
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">กราฟจำนวนยอดออเดอร์ (7 วันย้อนหลัง)</h3>
              {{-- <a href="javascript:void(0);">View Report</a> --}}
            </div>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <p class="d-flex flex-column">
                {{-- <span class="text-bold text-lg">820</span> --}}
                <span>จำนวนออเดอร์ (ชิ้น)</span>
              </p>
              <p class="ml-auto d-flex flex-column text-right">
                <span class="text-success">
                  <i class="fas fa-arrow-up"></i> {{ number_format($percentage_growth, 1) }}%
                </span>
                <span class="text-muted">{{ $monthName }}</span>
              </p>
            </div>
            <!-- /.d-flex -->

            <div class="position-relative mb-4">
              <canvas id="visitors-chart" height="200"></canvas>
            </div>

            <div class="d-flex flex-row justify-content-end">
              <span class="mr-2">
                <i class="fas fa-square text-primary"></i> เดือนนี้
              </span>

              <span>
                <i class="fas fa-square text-gray"></i> เดือนที่แล้ว
              </span>
            </div>
          </div>
        </div>
        <!-- /.card -->
        {{-- ตารางสินค้าขายดี (ใช้งาน DataTable #tablejs_link เรียงจากยอดขายมากไปน้อย) --}}
        <!-- รายการ product ที่มียอดขายสูงสุด -->
        <div class="card">
          <div class="card-header border-0">
            <h3 class="card-title">สินค้าขายดี</h3>
            <div class="card-tools">
              <a href="#" class="btn btn-tool btn-sm">
                <i class="fas fa-download"></i>
              </a>
              <a href="#" class="btn btn-tool btn-sm">
                <i class="fas fa-bars"></i>
              </a>
            </div>
          </div>
          <div class="card-body table-responsive p-2">
            <table class="table table-striped table-valign-middle" id="tablejs_link">
              <thead>
              <tr>
                <th>สินค้า</th>
                <th>รหัส</th>
                <th>ราคา/บาท</th>
                <th>ยอดขาย (ชิ้น)</th>
                <th>ประเภท</th>
                <th>เพิ่มเติม</th>
              </tr>
              </thead>
              <tbody>
                @if(isset($hot_product))
                  @foreach($hot_product as $item)
                  <tr>
                    <td>                  
                      {{ $item->name }}
                    </td>
                    <td>{{ $item->model_name }}</td>
                    <td>{{ $item->sale_price }}</td>
                    <td>                  
                      {{ $item->amount }}
                    </td>
                    <td>                  
                      {{ $item->type_name }}
                    </td>
                    <td>
                      <a href="/backend/viewproduct/{{ $item->id }}" class="text-muted">
                        <i class="fas fa-search"></i>
                      </a>
                    </td>
                  </tr>
                  @endforeach 
                @else
                  <tr>
                    <td colspan="10" class="text-center">ไม่พบข้อมูล</td>
                  </tr>
                @endif               
              </tbody>
            </table>
          </div>
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col-md-6 -->
      <div class="col-lg-6">
        {{-- กราฟแท่งแสดงรายได้รวม 4 เดือนล่าสุด เปรียบเทียบปีนี้กับปีที่แล้ว --}}
        <!-- รายการยอดขายต่อเดือน -->
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">รายได้รวม</h3>
              {{-- <a href="javascript:void(0);">View Report</a> --}}
            </div>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <p class="d-flex flex-column">
                {{-- <span class="text-bold text-lg">{{ number_format(230000, 2) }} บาท</span> --}}
                <span>ยอดขาย (บาท)</span>
              </p>
              <p class="ml-auto d-flex flex-column text-right">
                {{-- <span class="text-success">
                  <i class="fas fa-arrow-up"></i> 33.1%
                </span> --}}
                <span class="text-muted">จากยอดเดือนก่อน</span>
              </p>
            </div>
            <!-- /.d-flex -->

            <div class="position-relative mb-4">
              <canvas id="sales-chart" height="200"></canvas>
            </div>

            <div class="d-flex flex-row justify-content-end">
              <span class="mr-2">
                <i class="fas fa-square text-primary"></i> ปีนี้
              </span>

              <span>
                <i class="fas fa-square text-gray"></i> ปีที่แล้ว
              </span>
            </div>
          </div>
        </div>
        <!-- /.card -->
        {{-- ตารางออเดอร์ล่าสุด พร้อมป้ายสถานะจาก $order_status_text และลิงก์ไปหน้ารายละเอียดคำสั่งซื้อ --}}
        <!-- รายการขายล่าสุด -->
        <div class="card">
          <div class="card-header border-transparent">
            <h3 class="card-title">ออเดอร์ล่าสุด</h3>

            <div class="card-tools">
              <button type="button" class="btn btn-tool" data-card-widget="collapse">
                <i class="fas fa-minus"></i>
              </button>
              {{-- <button type="button" class="btn btn-tool" data-card-widget="remove">
                <i class="fas fa-times"></i>
              </button> --}}
            </div>
          </div>
          <!-- /.card-header -->
          <div class="card-body p-0">
            <div class="table-responsive">
              <table class="table m-0">
                <thead>
                <tr>
                  <th>Order ID</th>
                  <th>ลูกค้า</th>
                  <th>สถานะ</th>
                  <th>เพิ่มเติม</th>
                </tr>
                </thead>
                <tbody>
                  @if(isset($lastOrder))
                    @foreach($lastOrder as $item)
                    <tr>
                      <td><a href="pages/examples/invoice.html">#OR-{{ sprintf("%05d", $item->id) }}</a></td>
                      <td>{{ $item->first_name." ".$item->last_name }}</td>
                      <td>
                        <span class="badge bg-{{ $order_status_text[$item->status]["color"] }}"> {{ $order_status_text[$item->status]["text"] }} </span>
                      </td>
                      <td>
                        <div class="sparkbar" data-color="#00a65a" data-height="20">
                          <a href="/backend/purchaseorder_view/{{ $item->id }}"><i class="fa-solid fa-cart-plus"></i></a>
                        </div>
                      </td>
                    </tr>
                    @endforeach   
                  @else
                    <tr>
                      <td colspan="10" class="text-center">ไม่พบข้อมูล</td>
                    </tr>
                  @endif             
                </tbody>
              </table>
            </div>
            <!-- /.table-responsive -->
          </div>
          <!-- /.card-body -->
          <div class="card-footer clearfix">
            
            <a href="/backend/list_purchaseorder" class="btn btn-sm btn-secondary float-right">View All Orders</a>
          </div>
          <!-- /.card-footer -->
        </div>
      </div>
      <!-- /.col-md-6 -->
    </div>
    <!-- /.row -->
  </div>
  <!-- /.container-fluid -->
</div>
<!-- /.content -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>
@include('backend.layouts._global.js_table')

{{-- สคริปต์สร้างกราฟ Chart.js (sales-chart, visitors-chart) และเปิดใช้งาน DataTable ตารางสินค้าขายดี --}}
<script>

$(function () {
  // chart 1
  var js_order_month = <?php echo $order_this_month; ?>;
  var js_order_last_month = <?php echo $order_last_month; ?>;
  var js_last_seven_days = <?php echo $lastSevenDays; ?>;
  var js_max_order = <?php echo $max_order ?>;
  // chart 2
  var js_arrayQuarterThisYear = <?php echo $arrayQuarterThisYear ?>;
  var js_arrayQuarterLastYear = <?php echo $arrayQuarterLastYear ?>;
  var js_last4Months = <?php echo $last4Months ?>;
  

  var ticksStyle = {
    fontColor: '#495057',
    fontStyle: 'bold'
  }

  var mode = 'index'
  var intersect = true

  var $salesChart = $('#sales-chart')
  // eslint-disable-next-line no-unused-vars
  var salesChart = new Chart($salesChart, {
    type: 'bar',
    data: {
      labels: js_last4Months,
      datasets: [
        {
          backgroundColor: '#007bff',
          borderColor: '#007bff',
          data: js_arrayQuarterThisYear
        },
        {
          backgroundColor: '#ced4da',
          borderColor: '#ced4da',
          data: js_arrayQuarterLastYear
        }
      ]
    },
    options: {
      maintainAspectRatio: false,
      tooltips: {
        mode: mode,
        intersect: intersect
      },
      hover: {
        mode: mode,
        intersect: intersect
      },
      legend: {
        display: false
      },
      scales: {
        yAxes: [{
          // display: false,
          gridLines: {
            display: true,
            lineWidth: '4px',
            color: 'rgba(0, 0, 0, .2)',
            zeroLineColor: 'transparent'
          },
          ticks: $.extend({
            beginAtZero: true,

            // Include a dollar sign in the ticks
            callback: function (value) {
              if (value >= 1000) {
                value /= 1000
                value += 'k'
              }

              return '$' + value
            }
          }, ticksStyle)
        }],
        xAxes: [{
          display: true,
          gridLines: {
            display: false
          },
          ticks: ticksStyle
        }]
      }
    }
  })

  var $visitorsChart = $('#visitors-chart')
  // eslint-disable-next-line no-unused-vars
  var visitorsChart = new Chart($visitorsChart, {
    data: {
      labels: js_last_seven_days,
      datasets: [{
        type: 'line',
        data: js_order_month,
        backgroundColor: 'transparent',
        borderColor: '#007bff',
        pointBorderColor: '#007bff',
        pointBackgroundColor: '#007bff',
        fill: false
        // pointHoverBackgroundColor: '#007bff',
        // pointHoverBorderColor    : '#007bff'
      },
      {
        type: 'line',
        data: js_order_last_month,
        backgroundColor: 'tansparent',
        borderColor: '#ced4da',
        pointBorderColor: '#ced4da',
        pointBackgroundColor: '#ced4da',
        fill: false
        // pointHoverBackgroundColor: '#ced4da',
        // pointHoverBorderColor    : '#ced4da'
      }]
    },
    options: {
      maintainAspectRatio: false,
      tooltips: {
        mode: mode,
        intersect: intersect
      },
      hover: {
        mode: mode,
        intersect: intersect
      },
      legend: {
        display: false
      },
      scales: {
        yAxes: [{
          // display: false,
          gridLines: {
            display: true,
            lineWidth: '4px',
            color: 'rgba(0, 0, 0, .2)',
            zeroLineColor: 'transparent'
          },
          ticks: $.extend({
            beginAtZero: true,
            suggestedMax: js_max_order
          }, ticksStyle)
        }],
        xAxes: [{
          display: true,
          gridLines: {
            display: false
          },
          ticks: ticksStyle
        }]
      }
    }
  })

  $("#tablejs_link").DataTable({
    "responsive": true, "lengthChange": false, "autoWidth": false,
    "buttons": ["copy", "excel", "colvis"],
    order: [[3, 'desc']]
  }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  
})
</script>

@endsection