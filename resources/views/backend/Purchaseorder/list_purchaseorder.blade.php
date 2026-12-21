
{{--
  ไฟล์: resources/views/backend/purchaseorder/list_purchaseorder.blade.php
  หน้าที่: หน้ารายการคำสั่งซื้อสินค้า (Purchase Orders) พร้อมการ์ด KPI สถานะ 0-3 ฟอร์มกรองช่วงวันที่/สถานะ/เลขออเดอร์ และตาราง DataTable
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.purchaseorder._tabs
  Route ที่เกี่ยวข้อง: POST /backend/list_purchaseorder (ค้นหา), /backend/purchaseorder_view/{id},
    /backend/purchaseorder/{id}/quotation-builder, /backend/tracking-sync
  ตัวแปรที่รับเข้ามา: $items, $order_status_text, $status_neworder, $status_paymentsuccess,
    $status_preparesuccess, $status_ordersuccess, $daterange, $check0..$check4, $order_number
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">คำสั่งซื้อ &amp; ขอใบเสนอราคา</h1>
    <p class="dr-page-sub">จัดการคำสั่งซื้อ B2B ตรวจสอบสลิปโอนเงิน และอัปเดตสถานะซิงก์ไปหน้า /purchase_history</p>
  </div>
  <div class="dr-head-actions">
    <a href="/backend/tracking-sync" class="dr-btn dr-btn-primary">
      <span class="material-symbols-outlined" style="font-size:17px;">sync</span>
      <span>ซิงก์สถานะ /purchase_history</span>
    </a>
  </div>
</div>
@include('backend.purchaseorder._tabs')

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
        {{-- การ์ดสรุป KPI จำนวนคำสั่งซื้อแยกตามสถานะ 0-3 --}}
        <div class="dr-kpi-row">
          <div class="dr-kpi-card">
            <div>
              <div class="dr-kpi-label">ออเดอร์ใหม่ (0)</div>
              <div class="dr-kpi-value">{{ $status_neworder }}</div>
              <div class="dr-kpi-sub">รอตรวจสอบการชำระเงิน</div>
            </div>
            <div class="dr-kpi-icon" style="background:#E0F2FE;color:#0284C7;">
              <span class="material-symbols-outlined">shopping_bag</span>
            </div>
          </div>
          <div class="dr-kpi-card">
            <div>
              <div class="dr-kpi-label">ชำระเงินเสร็จสิ้น (1)</div>
              <div class="dr-kpi-value" style="color:var(--dr-orange);">{{ $status_paymentsuccess }}</div>
              <div class="dr-kpi-sub">กำลังเตรียมสินค้า</div>
            </div>
            <div class="dr-kpi-icon" style="background:#FFF1E8;color:var(--dr-orange);">
              <span class="material-symbols-outlined">payments</span>
            </div>
          </div>
          <div class="dr-kpi-card">
            <div>
              <div class="dr-kpi-label">เตรียมสินค้าเสร็จสิ้น (2)</div>
              <div class="dr-kpi-value">{{ $status_preparesuccess }}</div>
              <div class="dr-kpi-sub">กำลังเตรียมจัดส่ง</div>
            </div>
            <div class="dr-kpi-icon">
              <span class="material-symbols-outlined">inventory_2</span>
            </div>
          </div>
          <div class="dr-kpi-card">
            <div>
              <div class="dr-kpi-label">เสร็จสิ้น / จัดส่งแล้ว (3)</div>
              <div class="dr-kpi-value" style="color:var(--dr-emerald);">{{ $status_ordersuccess }}</div>
              <div class="dr-kpi-sub">ออเดอร์สมบูรณ์</div>
            </div>
            <div class="dr-kpi-icon">
              <span class="material-symbols-outlined">local_shipping</span>
            </div>
          </div>
        </div>
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการออเดอร์ที่คงค้าง</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">   
            {{-- ฟอร์มกรองคำสั่งซื้อตามช่วงวันที่ (DateRangePicker), สถานะ 0-4 และหมายเลขออเดอร์ --}}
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
            {{-- ตารางรายการคำสั่งซื้อ (DataTable #tablejs_link เรียงจากหมายเลขออเดอร์ล่าสุด) พร้อมปุ่มดู/เปิด Canvas ส่งเมล/ซิงก์ --}}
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
                  <td>{{ $item->order_number ?: ('PO-' . sprintf('%05d', $item->id)) }}</td>          
                  <td>{{ $item->first_name." ".$item->last_name }}</td>
                  <td class="text-primary">{{ number_format($item->total_cost, 2) }}</td>
                                  
                  <td>
                    <span class="badge bg-{{ $order_status_text[$item->status]["color"] }}"> {{ $order_status_text[$item->status]["text"] }} </span>
                  </td>
                  <td>{{ $item->updated_at }}</td>
                  <td>
                    @php $poCode = $item->order_number ?: ('PO-' . sprintf('%05d', $item->id)); @endphp
                    <a href="/backend/purchaseorder_view/{{ $item->id }}" class="dr-btn dr-btn-sm">ดู / อัปเดต</a>
                    <a href="/backend/purchaseorder/{{ $item->id }}/quotation-builder" class="dr-btn dr-btn-sm dr-btn-primary" title="เปิด Canvas ส่งใบเสนอราคาทางอีเมล"><i class="fa-solid fa-object-group mr-1"></i> Canvas ส่งอีเมล</a>
                    <a href="/backend/tracking-sync?code={{ urlencode($poCode) }}" class="dr-btn dr-btn-sm">ซิงก์</a>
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


{{-- สคริปต์เปิดใช้งาน DateRangePicker (#reservation) และ DataTable พร้อมปุ่ม copy, excel, print, colvis --}}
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