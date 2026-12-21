
{{--
  ไฟล์: resources/views/backend/goods/edit_product.blade.php
  หน้าที่: หน้าแก้ไขข้อมูลสินค้า รายละเอียดบทความ (Summernote) จัดการรูปสินค้าและรูป Specification
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: POST /backend/product_update, AJAX POST /backend/get_category,
    GET /backend/add_img_product/{id}, GET /backend/add_img_spec_product/{id},
    GET /backend/delete_product_img?id=&product_id=
  ตัวแปรที่รับเข้ามา: $item, $product_type, $product_category, $product_brand, $images, $specs
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/dropzone.js"></script>
<!-- summernote -->
<link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.min.css')  }}">

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">แก้ไขข้อมูลสินค้า</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item active">{{ $item->model_name ?? '' }}</li>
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
            <h3 class="card-title">ID: #{{ $item->id }}</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          {{-- ฟอร์มแก้ไขข้อมูลสินค้าหลัก --}}
          <form action="/backend/product_update" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $item->id }}">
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
              <div class="form-group">
                <label>ชื่อสินค้า</label>
                <input type="text" class="form-control" value="{{ $item->name }}" name="name" placeholder="กรุณากรอกชื่อสินค้า">
              </div>
              <div class="form-group">
                <label>จำนวนต่อหน่วย <code>(*number only)</code></label>
                <input type="text" class="form-control" value="{{ $item->amount_units }}" name="amount_units" placeholder="กรุณากรอกจำนวนต่อหน่วย">
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">ประเภทสินค้า</label>
                <select class="custom-select rounded-0" name="product_type_id" onchange="type_change(this)">                  
                  @foreach ($product_type as $sel_item)
                  <option value="{{ $sel_item->id }}" <?php if($item->product_type_id == $sel_item->id) { echo "selected";} ?>>{{ $sel_item->name }}</option>
                  @endforeach                  
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">หมวดหมู่ </label>
                <select class="custom-select rounded-0" id="product_category_id" name="product_category_id">                  
                  @foreach ($product_category as $sel_item)
                  <option value="{{ $sel_item->id }}" <?php if($item->product_category_id == $sel_item->id) { echo "selected";} ?>>{{ $sel_item->name }}</option>
                  @endforeach    
                </select>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Brand </label>
                <select class="custom-select rounded-0" name="product_brand_id">                  
                  @foreach ($product_brand as $sel_item)
                  <option value="{{ $sel_item->id }}" <?php if($item->product_brand_id == $sel_item->id) { echo "selected";} ?>>{{ $sel_item->name }}</option>
                  @endforeach    		
                </select>
              </div>
              <div class="form-group col-9">
                <label>Model</label>
                <input type="text" class="form-control" value="{{ $item->model_name }}" name="model_name" placeholder="กรุณาใส่ชื่อ model">
              </div>
              <div class="form-group col-9">
                <label>ราคาก่อนลด <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="{{ $item->original_price }}" name="original_price" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              <div class="form-group col-9">
                <label>ราคาหลังลด <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="{{ $item->sale_price }}" name="sale_price" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              
              <div class="form-group col-9">
                <label>เกี่ยวกับสินค้านี้</label>
                <input type="text" class="form-control" value="{{ $item->about }}" name="about" placeholder="กรุณาใส่ช้อมูลเกี่ยวกับสินค้านี้">
              </div>
              <hr>              
              {{-- <div class="row">
                <div class="col-sm-6">
                  <!-- textarea -->
                  <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" rows="3" name="description" placeholder="Enter ...">{{ $item->description }}</textarea>
                  </div>
                </div>              
              </div> --}}
              <div class="row">
                <div class="col-md-12">
                  <div class="card card-outline card-info">
                    <div class="card-header">
                      <h3 class="card-title">
                        บทความ
                      </h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                      <textarea id="summernote" name="description">                      
                      {{ $item->description }}                      
                      </textarea>
                    </div>                    
                  </div>
                </div>
                <!-- /.col-->
              </div>      
              <!-- radio -->
              <div class="form-group">
                <label>สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" 
                  value="1" name="status" <?php if($item->status == 1) {echo "checked";}?>>
                  <label for="customRadio1" class="custom-control-label">มีสินค้า</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2" 
                  value="0" name="status" <?php if($item->status == 0) {echo "checked";}?>>
                  <label for="customRadio2" class="custom-control-label">สินค้าหมด</label>
                </div>         
              </div>

              {{-- ลิงก์ไปหน้าอัปโหลดรูปสินค้า/รูป Specification และรายการภาพปัจจุบันพร้อมปุ่มลบ --}}
              <a href="/backend/add_img_product/{{ $item->id }}">อัพโหลดรูปสินค้า</a> , 
              <a href="/backend/add_img_spec_product/{{ $item->id }}">อัพโหลดรูป specification</a>
              <hr>
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพสินค้าทั้งหมด</label>                        
                <div class="">
                  @foreach($images as $key => $img)
                  
                  <div>
                    <strong>{{ $img->name }}</strong>
                    <img data-toggle="modal" data-target="#image_model_{{ $key + 1 }}" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $img->name }}" alt="Product Image">
                    <a href="/backend/delete_product_img?id={{ $img->id }}&product_id={{ $item->id }}" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>           
                  </div>
                  
                  @endforeach   
                  
                </div>                                   
              </div>
              <!-- END img item -->
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพ specification</label>                        
                <div class="">
                  @foreach($specs as $key => $img)
                  
                  <div>
                    <strong>{{ $img->name }}</strong>
                    <img data-toggle="modal" data-target="#spec_model_{{ $key + 1 }}" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/products/product_{{ $item->id }}/product_spec_{{ $item->id }}/{{ $img->name }}" alt="Product Image">
                    <a href="/backend/delete_product_img?id={{ $img->id }}&product_id={{ $item->id }}" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>           
                  </div>
                  
                  @endforeach   
                  
                </div>                                   
              </div>
              <!-- END img item -->
            </div>
            <!-- /.card-body -->

            
            
            <div class="card-footer">
              <button type="submit" class="btn btn-primary">บันทึก</button>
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

{{-- Modal แสดงรูปภาพสินค้าขนาดใหญ่ --}}
@foreach($images as $key => $img)
<div class="modal fade" id="image_model_{{ $key + 1 }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $img->name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $img->name }}" 
              class="product-image" alt="{{ $item->model_name }}">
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
@endforeach

{{-- Modal แสดงรูปภาพ Specification ขนาดใหญ่ --}}
@foreach($specs as $key => $img)
<div class="modal fade" id="spec_model_{{ $key + 1 }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $img->name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/products/product_{{ $item->id }}/product_spec_{{ $item->id }}/{{ $img->name }}" 
              class="product-image" alt="{{ $item->model_name }}">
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
@endforeach

<style>
.input-error{
  outline: 1px solid red;
}
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>
<!-- Summernote -->
<script src="{{ asset('backend/plugins/summernote/summernote-bs4.min.js')  }}"></script>
{{-- สคริปต์ AJAX เปลี่ยนหมวดหมู่ตามประเภทสินค้า (/backend/get_category) และเปิดใช้งาน Summernote --}}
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
          
        $.each( response, function( key, value ) {
          //console.log( key + ": " + value );
          var option = $('<option></option>').attr("value", value['id']).text(value['name']);
          $("#product_category_id").append(option);
        });
        
      }
    });
  }
  $( document ).ready(function() {
    $('#summernote').summernote()
    
  
  });
</script>

@endsection