
@extends('backend.layouts.dashboard') 
@section('content')

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/min/dropzone.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.4.0/dropzone.js"></script>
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
          <form action="/backend/machine_insert" method="post" enctype="multipart/form-data" >
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label>ชื่อเครื่องจักร</label>
                <input type="text" class="form-control" value="" placeholder="กรุณากรอกชื่อสินค้า">
              </div>                                          
              <div class="form-group col-9">
                <label>ราคา <code>(*บาท)</code></label>
                <input type="text" class="form-control" value="" placeholder="กรุณาใส่ราคาสินค้านี้">
              </div>
              <div class="form-group col-9">
                <label>เกี่ยวกับสินค้านี้</label>
                <input type="text" class="form-control" value="" placeholder="กรุณาใส่ช้อมูลเกี่ยวกับสินค้านี้">
              </div>
              <hr>              
              <div class="row">
                <div class="col-sm-6">
                  <!-- textarea -->
                  <div class="form-group">
                    <label>Description</label>
                    <textarea class="form-control" rows="3" placeholder="Enter ..."></textarea>
                  </div>
                </div>              
              </div>
              
              <!-- radio -->
              <div class="form-group">
                <label>สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" name="customRadio" checked>
                  <label for="customRadio1" class="custom-control-label">มีสินค้า</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2" name="customRadio">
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

<script>
  

  $( document ).ready(function() {
    
    
  
  });
</script>

@endsection