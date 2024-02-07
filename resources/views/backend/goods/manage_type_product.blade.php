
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
          <li class="breadcrumb-item active">ประเภทสินค้า</li>          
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
            <h3 class="card-title">เพิ่ม/แก้ไข ประเภทสินค้า</h3>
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
              <table class="table table-sm table-striped table-hover table-bordered">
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
                      <a href="/backend/edit_type_product/{{ $item->id }}" class="text-warning">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                      </a>  &nbsp;
                      <a href="/backend/delete_type_product/{{ $item->id }}" class="text-danger">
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
            <form action="/backend/type_update" method="post">
              @csrf
              <div class="form-group col-4">
                <label>เพิ่ม </label>
                <input type="text" class="form-control" value="" name="name" placeholder="เพิ่มประเภทใหม่">
              </div>
          </div>
          <div class="card-footer text-right">
            <a href="/backend/newproduct" class="btn btn-secondary">กลับ</a>
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-square-plus"></i> เพิ่มประเภทใหม่</button>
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