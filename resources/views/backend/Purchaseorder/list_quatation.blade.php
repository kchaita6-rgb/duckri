
{{--
  ไฟล์: resources/views/backend/purchaseorder/list_quatation.blade.php
  หน้าที่: หน้ารายการคำขอใบเสนอราคา (Quotations) พร้อมตัวกรองสถานะและเมนูลัดไปหน้า Canvas Editor, ดูรายละเอียด, ซิงก์สถานะ และอัปเดตสถานะ
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.purchaseorder._tabs
  Route ที่เกี่ยวข้อง: GET /backend/list_quotation, /backend/quotation-builder/{id},
    /backend/view_quatation/{id}, /backend/tracking-sync, /backend/update_quotation?id=&status=
  ตัวแปรที่รับเข้ามา: $items, $status
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">คำขอใบเสนอราคา (Quotations)</h1>
    <p class="dr-page-sub">ตรวจสอบคำขอใบเสนอราคาจากลูกค้า B2B และซิงก์สถานะกับ /purchase_history</p>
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
        @endif
        @if("" != session()->get('red_fail'))
        
        <div class="callout callout-danger text-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> บันทึก:</h5>
          {!! session()->get('red_fail') !!}
        </div>
        @endif
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการคำร้องขอใบเสนอราคา</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">    
            {{-- ฟอร์มกรองคำขอใบเสนอราคาตามสถานะ (ทั้งหมด/รอดำเนินการ/เสร็จสิ้น/ยกเลิก) --}}
            <form action="/backend/list_quotation" method="get">
              @csrf      
              <div class="row">                                                   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">สถานะ </label>
                  <select class="custom-select rounded-0" name="status">
                    <option value="-1" <?php if($status == -1) { echo "selected";} ?>>ทั้งหมด</option>
                    <option value="0" <?php if($status == 0) { echo "selected";} ?>>รอดำเนินการ</option>
                    <option value="1" <?php if($status == 1) { echo "selected";} ?>>เสร็จสิ้น</option>
                    <option value="2" <?php if($status == 2) { echo "selected";} ?>>ยกเลิก</option>
                  </select>
                </div>            
              </div>
              <div class="row mb-3">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
              </div>  
            </form>
            {{-- ตารางรายการใบเสนอราคา (เรียงเลขที่ QT แบบตัวเลขผ่าน data-order) พร้อมรายการสินค้าจาก items_json --}}
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>                     
                  <th style="width: 150px">#</th>  
                  <th>ชื่อลูกค้า</th>
                  <th>E-mail</th>     
                  <th>เบอร์โทร</th>
                  <th>รายการสินค้า / Solution</th>                                
                  <th style="width: 40px">สถานะ</th>
                  <th>วันที่ขอ</th>
                  <th>อัปเดตสถานะ</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $key=>$item)
                @php
                  $qtCode = $item->quote_number ?: ('QT-' . sprintf('%05d', $item->id));
                  $qtDigits = preg_replace('/\D+/', '', (string) $qtCode);
                  $qtSortOrder = $qtDigits !== '' ? (int) $qtDigits : (int) $item->id;
                @endphp
                <tr>
                  <td data-order="{{ $qtSortOrder }}">
                    <a href="/backend/quotation-builder/{{ $item->id }}" class="font-weight-bold text-success" title="คลิกเพื่อออกใบเสนอราคา (Canvas Editor)">
                      <i class="fa-solid fa-file-pen mr-1"></i>{{ $qtCode }}
                    </a>
                    @if(!empty($item->pdf_path))
                      <div><span class="badge badge-info mt-1" style="font-size:10px;"><i class="fa-solid fa-file-pdf mr-1"></i>ออกใบเสนอราคาแล้ว</span></div>
                    @endif
                  </td>             
                  <td>{{ $item->name }}@if(!empty($item->company))<br><small class="text-muted">{{ $item->company }}</small>@endif</td>
                  <td>{{ $item->email }}</td>
                  <td>{{ $item->phone ?: '-' }}</td>
                  <td class="text-primary">
                    @php
                      $decodedItems = !empty($item->items_json) ? json_decode($item->items_json, true) : [];
                      $qItems = is_array($decodedItems) ? $decodedItems : [];
                    @endphp
                    @if(count($qItems) > 0)
                      @foreach($qItems as $qi)
                        @if(is_array($qi))
                        <div>{{ $qi['name'] ?? '' }} <span class="badge badge-light border">x{{ $qi['amount'] ?? 1 }}</span></div>
                        @endif
                      @endforeach
                    @else
                      {{ $item->solution_name ?: '-' }}
                    @endif
                  </td>
                                   
                  <td>
                    @if($item->status == 0)
                    <span class="badge bg-warning"> รอดำเนินการ </span>
                    @elseif($item->status == 1)
                    <span class="badge bg-success"> ส่งใบเสนอราคาแล้ว </span>
                    @elseif($item->status == 2)
                    <span class="badge bg-danger"> ยกเลิก </span>
                    @endif
                  </td>
                  <td>{{ $item->created_at }}</td>
                  <td>
                    <div class="btn-group">
                      <a href="/backend/view_quatation/{{ $item->id }}" class="btn btn-default" title="ดูรายละเอียด / แก้ไข"><i class="fa-solid fa-pen-to-square"></i></a>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu dropdown-menu-right" role="menu">                                                
                        <a class="dropdown-item" href="/backend/quotation-builder/{{ $item->id }}"><i class="fa-solid fa-object-group text-success"></i> ออกใบเสนอราคา (Canvas)</a>
                        <a class="dropdown-item" href="/backend/view_quatation/{{ $item->id }}"><i class="text-primary fa-brands fa-algolia"></i> ดูรายละเอียด / แก้ไข</a>
                        <a class="dropdown-item" href="/backend/tracking-sync?code={{ urlencode($qtCode) }}"><i class="fa-solid fa-rotate text-success"></i> ซิงก์ /purchase_history</a>
                        <a class="dropdown-item" href="/backend/update_quotation?id={{ $item->id }}&status=1"><i class="fa-solid fa-circle-check text-success"></i> ส่งใบเสนอราคาแล้ว</a>
                        <a class="dropdown-item" href="/backend/update_quotation?id={{ $item->id }}&status=2"><i class="fa-solid fa-circle-xmark text-danger"></i> ยกเลิก</a>
                      </div>
                    </div>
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


{{-- สคริปต์เปิดใช้งาน DateRangePicker และ DataTable พร้อมกำหนด sort คอลัมน์แรกเป็นตัวเลข --}}
<script>

  $(function () {
    
    $('#reservation').daterangepicker()

    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"],
      "order": [[0, "desc"]],
      "columnDefs": [{ "targets": 0, "type": "num" }]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');

   
  });
</script>

@endsection