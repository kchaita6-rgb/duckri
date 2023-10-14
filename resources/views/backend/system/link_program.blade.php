
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">จัดการลิ้งโปรแกรม <small>(Link Program)</small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">Link Program</li>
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
        @if("" != session()->get('red_status'))
        
        <div class="alert alert-success">
          <h5><i class="fa-solid fa-circle-check "></i> บันทึก:</h5>
          {!! session()->get('red_status') !!}
        </div>
        @enderror    
        @if("" != session()->get('red_fail'))
        
        <div class="alert alert-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> บันทึก:</h5>
          {!! session()->get('red_fail') !!}
        </div>
        @enderror  
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการลิ้งโปรแกรมทั้งหมด</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">    
            <form action="/backend/link_program" method="get">
              @csrf        
              <div class="row">                                                   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">สถานะ </label>
                  <select class="custom-select rounded-0">
                    <option>ทั้งหมด</option>
                    <option>ปกติ</option>
                    <option>ระงับ</option>
                  </select>
                </div>   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">Level </label>
                  <select class="custom-select rounded-0">
                    <option>ทั้งหมด</option>
                    <option>1</option>
                    <option>2</option>
                    <option>3</option>
                  </select>
                </div>         
              </div>
              <div class="row">
                <button type="submit" class="btn btn-primary m-2">
                  <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
                <a href="/backend/add_link_program" class="btn btn-info m-2"><i class="fa-solid fa-folder-plus"></i> เพิ่ม</a>
              </div>  
            </form>
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>                     
                  <th style="width: 150px">#</th>  
                  <th>Program name</th>
                  <th>Link</th>     
                  <th>Level</th>                                
                  <th style="width: 40px">สถานะ</th>
                  <th>วันที่สร้าง</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>#1</td>             
                  <td>Ladder simulator (PLC)</td>
                  <td><a href="https://play.google.com/store/apps/details?id=com.casdata.plcladdersimulator">https://play.google.com/store/apps/details?id=com.casdata.plcladdersimulator</a></td>
                  <td class="text-primary">1</td>
                                   
                  <td><span class="badge bg-success"> ปกติ </span></td>
                  <td>2023-10-08 17:30</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        <a class="dropdown-item" href="/backend/edit_link_program/1"><i class="fa-solid fa-pen-to-square"></i> แก้ไข</a>                        
                        <a class="dropdown-item" href="/backend/delete_link_program/1"><i class="fa-solid fa-trash-can"></i> ลบ</a>
                      </div>
                    </div>
                  </td>
                </tr>        
                <tr>
                  <td>#2</td>             
                  <td>LabVIEW</td>
                  <td><a href="https://en.wikipedia.org/wiki/LabVIEW">https://en.wikipedia.org/wiki/LabVIEW</a></td>
                  <td class="text-primary">1</td>
                                   
                  <td><span class="badge bg-success"> ปกติ </span></td>
                  <td>2023-10-08 17:30</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        <a class="dropdown-item" href="/backend/edit_link_program/1"><i class="fa-solid fa-pen-to-square"></i> แก้ไข</a>                        
                        <a class="dropdown-item" href="/backend/delete_link_program/1"><i class="fa-solid fa-trash-can"></i> ลบ</a>
                      </div>
                    </div>
                  </td>
                </tr>                                                                  
              </tbody>
            </table>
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
<!-- /.content -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

@include('backend.layouts._global.js_table')
@include('backend.layouts._global.js_form_and_date')


<script>

  $(function () {
    
    $('#reservation').daterangepicker()

    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');

   
  });
</script>

@endsection