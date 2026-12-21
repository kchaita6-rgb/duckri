
{{--
  ไฟล์: resources/views/backend/machines/edit_machine.blade.php
  หน้าที่: หน้าแก้ไขข้อมูลเครื่องจักร/โซลูชัน จัดการรูปภาพ และดูภาพขนาดใหญ่ผ่าน Modal
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: POST /backend/machine_update, GET /backend/add_img_machine/{id},
    GET /backend/delete_solution_img?id=&product_id=
  ตัวแปรที่รับเข้ามา: $item, $images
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
        <h1 class="m-0">แก้ไขข้อมูลเครื่องจักร</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listmachine">รายการ solution</a></li>
          <li class="breadcrumb-item active">{{ $item->name }}</li>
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
          {{-- ฟอร์มแก้ไขข้อมูลเครื่องจักร (ชื่อเครื่องจักรเป็น readonly) --}}
          <form action="/backend/machine_update" method="post" enctype="multipart/form-data" >
            @csrf
            <input type="hidden" name="id" value="{{ $item->id }}">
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
            <div class="card-body">
              <div class="form-group">
                <label>ชื่อเครื่องจักร</label>
                <input type="text" class="form-control" name="name" value="{{ $item->name }}" readonly placeholder="กรุณากรอกชื่อสินค้า">
              </div>              
              <div class="form-group col-9">
                <label>ราคา <code>(*บาท)</code></label>
                <input type="text" class="form-control" name="price" value="{{ $item->price }}" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              <div class="form-group col-9">
                <label>เกี่ยวกับสินค้านี้</label>
                <input type="text" class="form-control" name="about" value="{{ $item->about }}" placeholder="กรุณาใส่ช้อมูลเกี่ยวกับสินค้านี้">
              </div>
              <hr>   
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
                  name="status" value="1" <?php  if($item->status == 1) { echo "checked"; } ?>>
                  <label for="customRadio1" class="custom-control-label">มีสินค้า</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" 
                  id="customRadio2" name="status" value="0" <?php  if($item->status == 0) { echo "checked"; } ?>>
                  <label for="customRadio2" class="custom-control-label">สินค้าหมด</label>
                </div>         
              </div>

              {{-- ส่วนแสดงรูปภาพทั้งหมดของเครื่องจักร พร้อมลิงก์ไปหน้าอัปโหลดและปุ่มลบรูป --}}
              <a href="/backend/add_img_machine/{{ $item->id }}">อัพโหลดรูปสินค้า</a>
              <hr>
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพสินค้าทั้งหมด</label>                        
                <div class="">                 
                  @foreach($images as $key => $img)
                 <div>
                    <img data-toggle="modal" data-target="#image_model_{{ $key + 1 }}" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/solutions/solution_{{ $item->id }}/{{ $img->name }}" alt="Product Image">
                    <a href="/backend/delete_solution_img?id={{ $img->id }}&product_id={{ $item->id }}" 
                      class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>                  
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

<!-- /.modal -->
{{-- Modal แสดงรูปภาพเครื่องจักรขนาดใหญ่ตามรายการ $images --}}
@foreach($images as $key => $img)
<div class="modal fade" id="image_model_{{ $key + 1 }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $item->name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/solutions/solution_{{ $item->id }}/{{ $img->name }}" class="product-image" alt="{{ $item->name }}">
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

<script>
  

  $( document ).ready(function() {
    $('#summernote').summernote()
    
  
  });
</script>

@endsection