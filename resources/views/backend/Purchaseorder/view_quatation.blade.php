
{{--
  ไฟล์: resources/views/backend/purchaseorder/view_quatation.blade.php
  หน้าที่: หน้ารายละเอียดคำขอใบเสนอราคา แสดงข้อมูลผู้ขอ รายการสินค้า/Solution หมายเหตุจากลูกค้า ลิงก์ไฟล์ PDF ที่ส่งแล้ว และฟอร์มอัปเดตสถานะ/เลขที่ QT
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: POST /backend/update_quotation, /backend/quotation-builder/{id}, /backend/list_quotation
  ตัวแปรที่รับเข้ามา: $item, $quote_items
  หมายเหตุ: ช่อง admin_note เชื่อมกับ Typhoon AI Drawer (data-ai-record-type="quotation")
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<!-- summernote -->
<link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.min.css')  }}">

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">รายละเอียดใบเสนอราคา</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/list_quotation">Quotation</a></li>
          <li class="breadcrumb-item active">รายละเอียดใบเสนอราคา</li>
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
        <div class="card card-primary">
          <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title">Quotation View</h3>
            <div class="ml-auto d-flex" style="gap: 8px;">
              <a href="/backend/quotation-builder/{{ $item->id }}" class="btn btn-success btn-sm">
                <i class="fa-solid fa-object-group mr-1"></i> เปิดหน้าออกใบเสนอราคา / ส่งอีเมล (Canvas Editor)
              </a>
              @if(!empty($item->pdf_path))
              <a href="{{ asset($item->pdf_path) }}" target="_blank" class="btn btn-outline-primary btn-sm">
                <i class="fa-solid fa-file-pdf mr-1"></i> ดู PDF ที่ส่งแล้ว
              </a>
              @endif
            </div>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          

            <div class="card-body">                     
              <h3 class="my-3">Quotation : {{ $item->quote_number ?: ('QT-' . sprintf('%05d', $item->id)) }} / {{ $item->created_at }}</h3>
              <hr>
              <div class="row">
                <strong class="mr-2">ID ผู้ขอ : </strong>          
                <p class="">             
                  @if($item->user_id != 0)     
                  {{ '#'.sprintf("%05d", $item->user_id) }}
                  @else
                  ไม่พบ
                  @endif
                </p>
              </div>
              <div class="row">
                <strong class="mr-2">ชื่อผู้ขอ : </strong>          
                <p class="">                 
                  {{ $item->name }}
                </p>
              </div>
              @if(!empty($item->company))
              <div class="row">
                <strong class="mr-2">บริษัท / หน่วยงาน : </strong>
                <p>{{ $item->company }}</p>
              </div>
              @endif
              <div class="row">
                <strong class="mr-2">Email : </strong>          
                <p> {{ $item->email }}</p>
              </div>
              <div class="row">
                <strong class="mr-2">เบอร์โทร : </strong>          
                <p> {{ $item->phone ?: '-' }}</p>
              </div>
              <div class="row">
                <strong class="mr-2">สถานะ : </strong>          
                @if($item->status == 0)                
                <span class="badge bg-warning"> รอดำเนินการ </span>
                @elseif($item->status == 1)
                <span class="badge bg-success"> สำเร็จ จัดส่งแล้ว </span>
                @elseif($item->status == 2)
                <span class="badge bg-danger"> ยกเลิก </span>
                @endif
              </div><br>
              {{-- แสดงรายการสินค้าที่ลูกค้าขอ (หากมี $quote_items) มิฉะนั้นแสดง Solution ที่อ้างอิง --}}
              @if(!empty($quote_items) && count($quote_items) > 0)
              <div class="mb-3">
                <strong class="d-block mb-2">รายการสินค้าที่ขอใบเสนอราคา ({{ count($quote_items) }} รายการ) :</strong>
                <table class="table table-bordered table-sm" style="max-width: 720px;">
                  <thead class="thead-light">
                    <tr>
                      <th style="width: 60px;">#</th>
                      <th>ชื่อสินค้า</th>
                      <th>แบรนด์ / ประเภท</th>
                      <th class="text-center" style="width: 100px;">จำนวน</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach($quote_items as $idx => $qi)
                    <tr>
                      <td>{{ $idx + 1 }}</td>
                      <td>
                        <a href="/product/{{ $qi['id'] ?? '' }}" target="_blank">{{ $qi['name'] ?? '-' }}</a>
                      </td>
                      <td>{{ trim(($qi['brand'] ?? '') . ' ' . (($qi['type'] ?? '') && ($qi['type'] ?? '') !== ($qi['brand'] ?? '') ? '/ ' . $qi['type'] : '')) ?: '-' }}</td>
                      <td class="text-center font-weight-bold">{{ $qi['amount'] ?? 1 }}</td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>
              @else
              <div class="row">
                <strong class="mr-2">Solution ที่ขอ : </strong>          
                <p> <a href="/backend/viewmachine/{{ $item->solution_id }}" target="_blank">{{ $item->solution_name }}</a> </p>                
              </div>
              @endif
              <div class="row">
                <strong class="mr-2">อัปเดตล่าสุด : </strong>          
                <p> {{ $item->updated_at }}  </p>
              </div>
              <hr>  
              <div class="row">
                <strong class="mr-2">หมายเหตุจากลูกค้า : </strong>          
                <p> {{ $item->detail }} </p>
                
              </div>
              <hr>
              {{-- ฟอร์มอัปเดตเลขที่ใบเสนอราคา (QT) สถานะ และหมายเหตุถึงลูกค้าบน /purchase_history --}}
              <form action="/backend/update_quotation" method="post" style="max-width: 520px;">
                @csrf
                <input type="hidden" name="id" value="{{ $item->id }}">
                <div class="form-group">
                  <label>เลขที่ใบเสนอราคา (QT)</label>
                  <input type="text" class="form-control" name="quote_number" maxlength="32" value="{{ $item->quote_number ?: ('QT-' . sprintf('%05d', $item->id)) }}">
                </div>
                <div class="form-group">
                  <label>สถานะใบเสนอราคา</label>
                  <select class="custom-select" name="status">
                    <option value="0" {{ (int)$item->status === 0 ? 'selected' : '' }}>รอดำเนินการ</option>
                    <option value="1" {{ (int)$item->status === 1 ? 'selected' : '' }}>เสร็จสิ้น / จัดส่งแล้ว</option>
                    <option value="2" {{ (int)$item->status === 2 ? 'selected' : '' }}>ยกเลิก</option>
                  </select>
                </div>
                <div class="form-group">
                  <label>หมายเหตุถึงลูกค้า (แสดงบน /purchase_history)</label>
                  <textarea class="form-control" name="admin_note" rows="2" data-ai-record-type="quotation" data-ai-record-id="{{ $item->id }}" placeholder="เช่น ส่งใบเสนอราคาทางอีเมลแล้ว">{{ $item->admin_note ?? '' }}</textarea>
                </div>
                <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                  <button type="submit" class="btn btn-success"><i class="fa-solid fa-circle-check"></i> บันทึกสถานะใบเสนอราคา</button>
                  <a href="/backend/quotation-builder/{{ $item->id }}" class="btn btn-primary">
                    <i class="fa-solid fa-paper-plane mr-1"></i> เข้าสู่ Canvas ส่งใบเสนอราคาทางอีเมล
                  </a>
                </div>
              </form>
            </div>
            <!-- /.card-body -->
            
            <div class="card-footer">
              <a href="/backend/list_quotation" class="btn btn-danger">ย้อนกลับ</a>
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


<!-- /.modal -->
@if(isset($item->img))
<div class="modal fade" id="image_model">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $item->title }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/blogs/blog_{{ $item->id }}/{{ $item->img }}" class="product-image" alt="{{ $item->img }}">
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- ./col -->
      </div>
      <div class="modal-footer justify-content-between text-right">        
        <div></div>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
@endif

<style>
.input-error{
  outline: 1px solid red;
}
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

<!-- Summernote -->
<script src="{{ asset('backend/plugins/summernote/summernote-bs4.min.js')  }}"></script>

<script>
  
  $( document ).ready(function() {
    // Summernote
    $('#summernote').summernote()
  });
</script>

@endsection