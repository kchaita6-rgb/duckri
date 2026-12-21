
{{--
  ไฟล์: resources/views/backend/goods/add_product.blade.php
  หน้าที่: หน้าฟอร์มเพิ่มสินค้าใหม่ (ชื่อ, จำนวนต่อหน่วย, ประเภท/หมวดหมู่/แบรนด์, รุ่น, ราคา, รายละเอียด, สถานะ)
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: POST /backend/product_insert, AJAX POST /backend/get_category (ดึงหมวดหมู่ตามประเภทสินค้า)
  หมายเหตุ: ต้องสร้างสินค้าให้ได้ ID ก่อนจึงจะอัปโหลดรูปสินค้าและสเปคได้
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/dropzone.js"></script>

<meta name="csrf-token" content="{{ csrf_token() }}" />
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">เพิ่มสินค้าใหม่</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item active">สินค้าใหม่</li>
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
          <div class="card-header">
            <h3 class="card-title">ID: ####</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          {{-- ฟอร์มเพิ่มสินค้าใหม่ พร้อมลิงก์ทางลัดไปจัดการประเภท/หมวดหมู่/แบรนด์ --}}
          <form action="/backend/product_insert" method="post" enctype="multipart/form-data" >
            @csrf
            
            <div class="card-body">
              @if ($errors->any())
                  <div class=" alert-danger">
                      <ul>
                          @foreach ($errors->all() as $error)
                              <li>{{ $error }}</li>
                          @endforeach
                      </ul>
                  </div>
              @endif 
              <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" class="form-control" value="{{ old('name') }}" name="name" placeholder="กรุณากรอกชื่อสินค้า" required>
              </div>
              <div class="form-group">
                <label>จำนวนต่อหน่วย <code>(*number only)</code></label>
                <input type="text" class="form-control" value="{{ old('amount_units') }}" name="amount_units" placeholder="กรุณากรอกจำนวนต่อหน่วย" required>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">ประเภทสินค้า 
                  <a href="/backend/manage_type_product"><i class="fa-solid fa-screwdriver-wrench"></i> แก้ไข</a> 
                </label>
                <select class="custom-select rounded-0" name="product_type_id" onchange="type_change(this)">
                  <option value="" selected>กรุณาเลือก</option>
                  @foreach ($product_type as $item)
                  <option value="{{ $item->id }}">{{ $item->name }}</option>
                  @endforeach                  
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">หมวดหมู่ 
                  <a href="/backend/manage_category_product" class="text-warning"><i class="fa-solid fa-screwdriver-wrench"></i> แก้ไข</a> 
                </label>
                <select class="custom-select rounded-0" id="product_category_id" name="product_category_id">
                  <option value="" selected>กรุณาเลือก</option>
                  @foreach ($product_category as $item)
                  <option value="{{ $item->id }}">{{ $item->name }}</option>
                  @endforeach    
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Brand 
                  <a href="/backend/manage_brand_product" class="text-danger"><i class="fa-solid fa-screwdriver-wrench"></i> แก้ไข</a> 
                </label>
                <select class="custom-select rounded-0" name="product_brand_id">
                  <option value="" selected>กรุณาเลือก</option>
                  @foreach ($product_brand as $item)
                  <option value="{{ $item->id }}">{{ $item->name }}</option>
                  @endforeach    		
                </select>
              </div>
              <div class="form-group col-9">
                <label>Model</label>
                <input type="text" class="form-control" value="{{ old('model_name') }}" name="model_name" placeholder="กรุณาใส่ชื่อ model" required>
              </div>
              <div class="form-group col-9">
                <label>ราคาก่อนลด <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="{{ old('original_price') }}" name="original_price" placeholder="กรุณาใส่ราคาสินค้านี้" required>
              </div>
              <div class="form-group col-9">
                <label>ราคาหลังลด <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="{{ old('sale_price') }}" name="sale_price" placeholder="กรุณาใส่ราคาสินค้านี้" required>
              </div>
              <div class="form-group col-9">
                <label>เกี่ยวกับสินค้านี้</label>
                <input type="text" class="form-control" value="{{ old('about') }}" name="about" placeholder="กรุณาใส่ช้อมูลเกี่ยวกับสินค้านี้">
              </div>
              <hr>              
              <div class="row">
                <div class="col-sm-6">
                  <!-- textarea -->
                  <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" rows="3" name="description"  placeholder="Enter ...">{{ old('description') }}</textarea>
                  </div>
                </div>              
              </div>
              
              <!-- radio -->
              <div class="form-group">
                <label>สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" name="status" value="1" checked>
                  <label for="customRadio1" class="custom-control-label" >มีสินค้า</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2" name="status" value="0">
                  <label for="customRadio2" class="custom-control-label" >สินค้าหมด</label>
                </div>         
              </div>
            
              <hr>
              <code>**รูปสินค้าจะเพิ่มต่อเมื่อสร้าง ID สินค้าก่อน</code>
            </div>
            <!-- /.card-body -->

            
            
            <div class="card-footer">
              <button type="submit" class="btn btn-primary">เพิ่มสินค้าใหม่</button>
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

{{-- สคริปต์ AJAX type_change() โหลดรายการหมวดหมู่ตามประเภทสินค้าที่เลือกผ่าน /backend/get_category --}}
<script>
  
  function type_change(id) {
    $.ajax({  
      type: 'post', 
      dataType: 'json',
      url: "/backend/get_category",
      async: false,
      data:{
        _token: "{{ csrf_token() }}",
        id:id.value
      },
      success:function(response){
        //console.log(response[0]['name']);        
        $("#product_category_id").empty();
    
        var option = $('<option></option>').attr("value", "").text("ทั้งหมด");
        $("#product_category_id").append(option);
        
        $.each( response, function( key, value ) {
          //console.log( key + ": " + value );
          var option = $('<option></option>').attr("value", value['id']).text(value['name']);
          $("#product_category_id").append(option);
        });
        
      }
    });
  }
  $( document ).ready(function() {
    
    
  
  });
</script>

@endsection