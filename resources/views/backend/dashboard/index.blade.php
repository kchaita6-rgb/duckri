
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">หน้าหลัก <small>(Home)</small></h1>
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
    <div class="row">
      <div class="col-12 col-sm-6 col-md-3">
        <div class="info-box">
          <span class="info-box-icon bg-info elevation-1">
            <i class="fa-solid fa-money-bill-trend-up"></i>
          </span>
          <div class="info-box-content">
            <span class="info-box-text">รายได้รวมทั้งหมด</span>
            <span class="info-box-number">
              {{ number_format(360000,0) }} บาท              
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
            <span class="info-box-text">ยอดขายทั้งหมด</span>
            <span class="info-box-number">{{ number_format(760,0) }} ออเดอร์</span>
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
            <span class="info-box-number">{{ number_format(1310,0) }} <small>คน</small></span>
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
            <span class="info-box-number">{{ number_format(2000,0) }} <small>คน</small></span>
          </div>
          <!-- /.info-box-content -->
        </div>
        <!-- /.info-box -->
      </div>
      <!-- /.col -->
    </div>


    <div class="row">
      <div class="col-lg-6">
        <!-- กราฟจำนวนยอดออเดอร์-->
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">กราฟจำนวนยอดออเดอร์</h3>
              <a href="javascript:void(0);">View Report</a>
            </div>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <p class="d-flex flex-column">
                <span class="text-bold text-lg">820</span>
                <span>จำนวนออเดอร์ (ชิ้น)</span>
              </p>
              <p class="ml-auto d-flex flex-column text-right">
                <span class="text-success">
                  <i class="fas fa-arrow-up"></i> 12.5%
                </span>
                <span class="text-muted">เดือนตุลาคม</span>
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
                <th>ยอดขาย</th>
                <th>ประเภท</th>
                <th>เพิ่มเติม</th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td>                  
                  High Power Igniter
                </td>
                <td>S7200A200-GHR</td>
                <td>180</td>
                <td>                  
                  560 ชิ้น
                </td>
                <td>                  
                  เครื่องมือและอุปกรณ์ในโรงงาน
                </td>
                <td>
                  <a href="/backend/viewproduct/1" class="text-muted">
                    <i class="fas fa-search"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td>                  
                  Terminal Relay
                </td>
                <td>G6D-F4B/G3DZ-F4B</td>
                <td>550</td>
                <td>                  
                  230 ชิ้น
                </td>
                <td>                  
                  เครื่องมือและอุปกรณ์ในโรงงาน 
                </td>
                <td>
                  <a href="/backend/viewproduct/2" class="text-muted">
                    <i class="fas fa-search"></i>
                  </a>
                </td>
              </tr>
              <tr>
                <td>                  
                  Temperature Sensor Ultra-Compact digital Radiation
                </td>
                <td>FTH50K</td>
                <td>540</td>
                <td>                 
                  120 ชิ้น
                </td>
                <td>                  
                  ระบบเครื่องจักร 
                </td>
                <td>
                  <a href="/backend/viewproduct/2" class="text-muted">
                    <i class="fas fa-search"></i>
                  </a>
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
        <!-- /.card -->
      </div>
      <!-- /.col-md-6 -->
      <div class="col-lg-6">
        <!-- รายการยอดขายต่อเดือน -->
        <div class="card">
          <div class="card-header border-0">
            <div class="d-flex justify-content-between">
              <h3 class="card-title">รายได้รวม</h3>
              <a href="javascript:void(0);">View Report</a>
            </div>
          </div>
          <div class="card-body">
            <div class="d-flex">
              <p class="d-flex flex-column">
                <span class="text-bold text-lg">{{ number_format(230000, 2) }} บาท</span>
                <span>ยอดขาย (บาท)</span>
              </p>
              <p class="ml-auto d-flex flex-column text-right">
                <span class="text-success">
                  <i class="fas fa-arrow-up"></i> 33.1%
                </span>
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
                <tr>
                  <td><a href="pages/examples/invoice.html">#OR-00126</a></td>
                  <td>นางสาวญาณิดา ณัชชนม์</td>
                  <td><span class="badge badge-info">ออเดอร์ใหม่</span></td>
                  <td>
                    <div class="sparkbar" data-color="#00a65a" data-height="20">
                      <a href="/backend/purchaseorder_view/1"><i class="fa-solid fa-cart-plus"></i></a>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td><a href="pages/examples/invoice.html">#OR-00125</a></td>
                  <td>นายชนกันต์ ชนิตพล</td>
                  <td><span class="badge badge-warning">ตรวจสอบการเงิน</span></td>
                  <td>
                    <div class="sparkbar" data-color="#00a65a" data-height="20">
                      <a href="/backend/purchaseorder_view/1"><i class="fa-solid fa-cart-plus"></i></a>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td><a href="pages/examples/invoice.html">#OR-00124</a></td>
                  <td>	นายเขมินทร์ จอมขวัญ</td>
                  <td><span class="badge badge-success">เสร็จสิ้น</span></td>
                  <td>
                    <div class="sparkbar" data-color="#00a65a" data-height="20">
                      <a href="/backend/purchaseorder_view/1"><i class="fa-solid fa-cart-plus"></i></a>
                    </div>
                  </td>
                </tr>
                <tr>
                  <td><a href="pages/examples/invoice.html">#OR-00123</a></td>
                  <td>นายเมธพนธ์ รจิตพิชญ์</td>
                  <td><span class="badge badge-success">เสร็จสิ้น</span></td>
                  <td>
                    <div class="sparkbar" data-color="#00a65a" data-height="20">
                      <a href="/backend/purchaseorder_view/1"><i class="fa-solid fa-cart-plus"></i></a>
                    </div>
                  </td>
                </tr>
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

<script>
$(function () {
  'use strict'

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
      labels: ['JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'],
      datasets: [
        {
          backgroundColor: '#007bff',
          borderColor: '#007bff',
          data: [1000, 2000, 3000, 2500, 2700, 2500, 3000]
        },
        {
          backgroundColor: '#ced4da',
          borderColor: '#ced4da',
          data: [700, 1700, 2700, 2000, 1800, 1500, 2000]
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
      labels: ['18th', '20th', '22nd', '24th', '26th', '28th', '30th'],
      datasets: [{
        type: 'line',
        data: [100, 120, 170, 167, 180, 177, 160],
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
        data: [60, 80, 70, 67, 80, 77, 100],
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
            suggestedMax: 200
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
    "buttons": ["copy", "excel", "colvis"]
  }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  
})
</script>

@endsection