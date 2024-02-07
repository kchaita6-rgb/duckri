
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">แก้ไขหมวดหมู่สินค้า</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item"><a href="/backend/newproduct">สินค้าใหม่</a></li>
          <li class="breadcrumb-item active">หมวดหมู่สินค้า</li>          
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
            <h3 class="card-title">เพิ่ม/แก้ไข หมวดหมู่สินค้า</h3>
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
            <div class="col-8">
              <table id="tablejs_link" class="table table-sm table-striped table-hover table-bordered">
                <thead>
                  <tr>
                    <th style="width: 10px">#</th>                  
                    <th>ประเภท</th>   
                    <th>Type Group</th>                  
                    <th>Action</th>
                  </tr>
                </thead>
                <tbody>                                    
                  @foreach($items as $key=>$item)                      
                  <tr>
                    <td>{{ $key + 1 }}</td>
                    <td>{{ $item->name }}</td> 
                    <td>{{ $item->product_type_name }}</td>                    
                    <td>
                      <a href="/backend/edit_category_product/{{ $item->id }}" class="text-warning">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                      </a>  &nbsp;
                      <a href="/backend/delete_category_product/{{ $item->id }}" class="text-danger">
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
            <form action="/backend/category_update" method="post" enctype="multipart/form-data" >
              @csrf
              <div class="form-group col-6">
                <label>เพิ่ม </label>
                <input type="text" class="form-control" value="" name="name" placeholder="เพิ่มประเภทใหม่">
              </div>
              <div class="form-group col-6">
                <label for="exampleSelectRounded0">ประเภทสินค้า</label>
                <select class="custom-select rounded-0" name="product_type_id">
                  <option value="" selected>กรุณาเลือก</option>
                  @foreach ($product_type as $item)
                  <option value="{{ $item->id }}">{{ $item->name }}</option>
                  @endforeach                  
                </select>
              </div>
          </div>
          <div class="card-footer text-right">
            <a href="/backend/newproduct" class="btn btn-secondary">กลับ</a>
            <button type="submit" class="btn btn-warning"><i class="fa-solid fa-square-plus"></i> เพิ่มหมวดหมู่ใหม่</button>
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