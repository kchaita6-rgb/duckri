
{{--
  ไฟล์: resources/views/backend/machines/add_machine.blade.php
  หน้าที่: หน้าฟอร์มเพิ่มข้อมูลเครื่องจักร/โซลูชันใหม่ พร้อมตัวแก้ไขรายละเอียด Summernote
  Layout: backend.layouts.dashboard
  Route ที่ส่งฟอร์ม: POST /backend/machine_insert
  หมายเหตุ: ต้องสร้างรายการเครื่องจักรให้ได้ ID ก่อน จึงจะอัปโหลดรูปภาพในขั้นตอนถัดไปได้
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
        <h1 class="m-0">เพิ่มเครื่องจักรใหม่</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listmachine">รายการ solution</a></li>
          <li class="breadcrumb-item active">เพิ่มเครื่องจักรใหม่</li>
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
          {{-- ฟอร์มเพิ่มข้อมูลเครื่องจักร (ชื่อ, ราคา, เกี่ยวกับสินค้า, รายละเอียด Summernote, สถานะ) --}}
          <form action="/backend/machine_insert" method="post">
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
                <label>ชื่อเครื่องจักร</label>
                <input type="text" class="form-control" name="name" value="{{ old('name') }}" placeholder="กรุณากรอกชื่อสินค้า">
              </div>                                          
              <div class="form-group col-9">
                <label>ราคา <code>(*บาท)</code></label>
                <input type="text" class="form-control" name="price" value="{{ old('price') }}" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              <div class="form-group col-9">
                <label>เกี่ยวกับสินค้านี้</label>
                <input type="text" class="form-control" name="about" value="{{ old('about') }}" placeholder="กรุณาใส่ช้อมูลเกี่ยวกับสินค้านี้">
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
                      <textarea id="summernote" name="description">{{ old('description') }}</textarea>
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
                  name="status" value="1" <?php  if(old('status') == 1) { echo "checked"; } ?>>
                  <label for="customRadio1" class="custom-control-label">มีสินค้า</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" 
                  id="customRadio2" name="status" value="0" <?php  if(old('status') == 0) { echo "checked"; } ?>>
                  <label for="customRadio2" class="custom-control-label">สินค้าหมด</label>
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
<!-- Summernote -->
<script src="{{ asset('backend/plugins/summernote/summernote-bs4.min.js')  }}"></script>

{{-- สคริปต์เปิดใช้งาน Summernote สำหรับช่องรายละเอียดเครื่องจักร --}}
<script>
  

  $( document ).ready(function() {
    $('#summernote').summernote()
    
  
  });
</script>

@endsection