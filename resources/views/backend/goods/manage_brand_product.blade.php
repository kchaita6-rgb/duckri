
{{--
  ไฟล์: resources/views/backend/goods/manage_brand_product.blade.php
  หน้าที่: หน้าจัดการรายการแบรนด์สินค้า (แสดงตารางแบรนด์ทั้งหมด ลบ/แก้ไข และฟอร์มเพิ่มแบรนด์ใหม่)
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.goods._tabs
  Route ที่เกี่ยวข้อง: POST /backend/brand_update, /backend/edit_brand_product/{id}, /backend/delete_brand_product/{id}
  ตัวแปรที่รับเข้ามา: $items
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

@include('backend.goods._tabs')

<!-- Main content -->
<div class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-12">
        <div class="card card-danger">
          <div class="card-header">
            <h3 class="card-title">เพิ่ม/แก้ไข แบรนด์สินค้า</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">

            @if("" != session()->get('red_status'))
            <div class="alert alert-success alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> บันทึก</h5>
                <p class="mb-0">{!! session()->get('red_status') !!}</p>
            </div>
            @elseif("" != session()->get('fail_status'))
            <div class="alert alert-warning alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> ผิดพลาด</h5>
                <p class="mb-0">{!! session()->get('fail_status') !!}</p>
            </div>
            @enderror 
            
            @if ($errors->any())
                <div class=" alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="col-6">
              {{-- ตารางรายการแบรนด์สินค้า (DataTable #tablejs_link) --}}
              <table id="tablejs_link" class="table table-sm table-striped table-hover table-bordered">
                <thead>
                  <tr>
                    <th style="width: 10px">#</th>                  
                    <th>ประเภท</th>                    
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>                                    
                  @foreach($items as $key=>$item)                      
                  <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->name }}</td>                    
                    <td>
                      <a href="/backend/edit_brand_product/{{ $item->id }}" class="text-warning">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                      </a>  &nbsp;
                      <a href="/backend/delete_brand_product/{{ $item->id }}" class="text-danger">
                        <i class="fa-solid fa-trash-can"></i> Delete
                      </a>                      
                    </td>
                  </tr>
                  @endforeach
                </tbody>
              </table>
            </div>            
            <!-- /.card-body -->
            <!-- form start -->
            {{-- ฟอร์มเพิ่มแบรนด์สินค้าใหม่ --}}
            <form action="/backend/brand_update" method="post" enctype="multipart/form-data" >
              @csrf
              <div class="form-group col-4">
                <label>เพิ่ม </label>
                <input type="text" class="form-control" value="" name="name" placeholder="เพิ่มประเภทใหม่">
              </div>
          </div>
          <div class="card-footer text-right">
            <a href="/backend/newproduct" class="btn btn-secondary">กลับ</a>
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-square-plus"></i> เพิ่มแบรนด์ใหม่</button>
          </div>
            </form>
        </div>
        <!-- /.card --> 
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    
  </div>
  <!-- /.container-fluid -->
</div>


<style>
.input-error{
  outline: 1px solid red;
}
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>
@include('backend.layouts._global.js_table')
<script>
  $( document ).ready(function() {
    
    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,      
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  
  });
</script>

@endsection