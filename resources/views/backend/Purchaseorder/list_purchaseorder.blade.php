
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">รายการสั่งซื้อ <small>(Purchase Order)</small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">Purchase Order</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        @if("" != session()->get('red_status'))
        
        <div class="callout callout-success text-success">
          <h5><i class="fa-solid fa-circle-check "></i> บันทึก:</h5>
          {!! session()->get('red_status') !!}
        </div>
        @enderror    
        @if("" != session()->get('red_fail'))
        
        <div class="callout callout-danger text-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> บันทึก:</h5>
          {!! session()->get('red_fail') !!}
        </div>
        @enderror  
        <!-- Small boxes (Stat box) -->       
        <div class="row">
        
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3>{{ $status_neworder }}</h3>

                <p>ออเดอร์ใหม่</p>
              </div>
              <div class="icon">
                {{-- <i class="ion ion-bag"></i> --}}
                <i class="fa-brands fa-shopify"></i>
              </div>              
              <a href="javascript: void(0)" class="small-box-footer">รอตรวจสอบการชำระเงิน</a>
            </div>
            
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3>{{ $status_paymentsuccess }}</h3>

                <p>ชำระเงินเสร็จสิ้น</p>
              </div>
              <div class="icon">
                {{-- <i class="ion ion-person"></i> --}}
                <i class="fa-solid fa-money-check-dollar"></i>
              </div>
              <a href="javascript: void(0)" class="small-box-footer">กำลังเตรียมสินค้า</a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3>{{ $status_preparesuccess }}</h3>

                <p>เตรียมสินค้าเสร็จสิ้น</p>
              </div>
              <div class="icon">
                {{-- <i class="ion ion-person"></i> --}}
                <i class="fa-solid fa-dolly"></i>
              </div>
              <a href="javascript: void(0)" class="small-box-footer">กำลังเตรียมจัดส่ง</a>
            </div>
          </div>
          <!-- ./col -->
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3>{{ $status_ordersuccess }}</h3>

                <p>เสร็จสิ้น/จัดส่งแล้ว</p>
              </div>
              <div class="icon">
                {{-- <i class="ion ion-stats-bars"></i> --}}
                <i class="fa-solid fa-truck-fast"></i>
              </div>
              <a href="javascript: void(0)" class="small-box-footer">ออเดอร์สมบูรณ์</a>
            </div>
          </div>
          <!-- ./col -->                    
        
        </div>
        <!-- /.row -->
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการออเดอร์ที่คงค้าง</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">   
            <form action="/backend/list_purchaseorder" method="post">  
              @csrf                    
              <div class="row">                        
                      
                <!-- Date range -->
                <div class="form-group mr-5">
                  <label>Date range:</label>

                  <div class="input-group">
                    <div class="input-group-prepend">
                      <span class="input-group-text">
                        <i class="far fa-calendar-alt"></i>
                      </span>
                    </div>
                    @if(isset($daterange)) 
                    <input type="text" value="{{ $daterange }}" name="daterange" class="form-control float-right" id="reservation">
                    @else
                    <input type="text" name="daterange" class="form-control float-right" id="reservation">
                    @endif
                  </div>
                  <!-- /.input group -->
                </div>
                <div class="form-group mr-5">
                  <label for="exampleInputEmail1">สถานะออเดอร์</label>
                  <!-- checkbox -->
                  <div class="form-group">
                    <div class="form-check">
                      <input class="form-check-input" name="check0" type="checkbox" <?php if($check0) { echo "checked"; } ?>>
                      <label class="form-check-label">ออเดอร์ใหม่</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" name="check1" type="checkbox" <?php if($check1) { echo "checked"; } ?>> 
                      <label class="form-check-label">ชำระเงินเสร็จสิ้น</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" name="check2" type="checkbox" <?php if($check2) { echo "checked"; } ?>> 
                      <label class="form-check-label">เตรียมสินค้าเสร็จสิ้น</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" name="check3" type="checkbox" <?php if($check3) { echo "checked"; } ?>>
                      <label class="form-check-label">เสร็จสิ้น/จัดส่งแล้ว</label>
                    </div>
                    <div class="form-check">
                      <input class="form-check-input" name="check4" type="checkbox" <?php if($check4) { echo "checked"; } ?>>
                      <label class="form-check-label">ยกเลิก</label>
                    </div>
                  </div>
                </div> 
                <div class="form-group">
                  <label for="">หมายเลขออเดอร์ </label>
                  <input type="text" class="form-control" value="{{ $order_number }}" name="order_number" id="order_number" placeholder="ค้นหาด้วยหมายเลขออเดอร์">
                </div>    
              </div>
              <div class="row mb-3">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
              </div>  
            </form>
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>                     
                  <th style="width: 150px">หมายเลขออเดอร์</th>  
                  <th>ชื่อลูกค้า</th>     
                  <th>ยอดรวม</th>                                
                  <th style="width: 40px">สถานะ</th>
                  <th>วันที่สั่งซื้อ</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $item)
                <tr>
                  <td>#OR-{{ sprintf("%05d", $item->id) }}</td>          
                  <td>{{ $item->first_name." ".$item->last_name }}</td>
                  <td class="text-primary">{{ number_format($item->total_cost, 2) }}</td>
                                  
                  <td>
                    <span class="badge bg-{{ $order_status_text[$item->status]["color"] }}"> {{ $order_status_text[$item->status]["text"] }} </span>
                  </td>
                  <td>{{ $item->updated_at }}</td>
                  <td>
                    <a href="/backend/purchaseorder_view/{{ $item->id }}"><i class="fa-solid fa-magnifying-glass" ></i> view</a>                                     
                  </td>
                </tr>
                @endforeach                                                       
              </tbody>
            </table>
          </div>      
        </div>
        <!-- /.card -->      
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    
  </div>
  <!-- /.container-fluid -->
</div>
<!-- /.content -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

@include('backend.layouts._global.js_table')
@include('backend.layouts._global.js_form_and_date')


<script>

  $(function () {
    
    $('#reservation').daterangepicker()

    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"],
      order: [[0, 'desc']]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');

   
  });
</script>

@endsection