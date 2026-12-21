
{{--
  ไฟล์: resources/views/backend/goods/edit_category_product.blade.php
  หน้าที่: หน้าแก้ไขชื่อหมวดหมู่สินค้าและกลุ่มประเภทสินค้าที่สังกัด
  Layout: backend.layouts.dashboard
  Route ที่ส่งฟอร์ม: POST /backend/category_update_name
  ตัวแปรที่รับเข้ามา: $item, $product_type
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/dropzone.js"></script>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">แก้ไขประเภทสินค้า</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item"><a href="/backend/newproduct">สินค้าใหม่</a></li>
          <li class="breadcrumb-item active"><a href="/backend/manage_category_product">หมวดหมู่สินค้า</a></li>      
          <li class="breadcrumb-item active">แก้ไขชื่อ</li>          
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
        <div class="card card-warning">
          <div class="card-header">
            <h3 class="card-title">{{ $item->name }}</h3>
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
              
            </div>            
            <!-- /.card-body -->
            <!-- form start -->
            {{-- ฟอร์มแก้ไขชื่อหมวดหมู่และเลือกประเภทสินค้าแม่ --}}
            <form action="/backend/category_update_name" method="post">
              @csrf
              <input type="hidden" value="{{ $item->id }}" name="id">
              <div class="form-group col-4">
                <label>แก้ไขชื่อใหม่ </label>
                <input type="text" class="form-control" value="{{ $item->name ?? ''}}" name="name" placeholder="เพิ่มประเภทใหม่">
              </div>
              <div class="form-group col-6">
                <label for="exampleSelectRounded0">ประเภทสินค้า</label>
                <select class="custom-select rounded-0" name="product_type_id">
                  <option value="" selected>กรุณาเลือก</option>
                  @foreach ($product_type as $data)
                  <option value="{{ $data->id }}" <?php if($item->product_type_id == $data->id) { echo "selected";} ?> >{{ $data->name }}</option>
                  @endforeach                  
                </select>
              </div>
          </div>
          <div class="card-footer text-right">
            <a href="/backend/manage_category_product" class="btn btn-secondary">กลับ</a>
            <button type="submit" class="btn btn-warning"><i class="fa-solid fa-pen-to-square"></i> บันทึก</button>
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

<script>
  

  $( document ).ready(function() {
    
    
  
  });
</script>

@endsection