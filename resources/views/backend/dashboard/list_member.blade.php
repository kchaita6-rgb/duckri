
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">รายการสมาชิก</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">รายการสมาชิก</li>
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
          
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายชื่อลูกค้าทั้งหมด</h3>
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
            @enderror 
            <div class="row">
              <div class="form-group">
                <label for="exampleInputEmail1">เบอร์โทร</label>
                <input type="text" class="form-control" id="phone" value="" placeholder="ค้นหาด้วยเบอร์โทร">
              </div> 
              <div class="form-group col-2">
                <label for="exampleSelectRounded0">Level</label>
                <select class="custom-select rounded-0">
                  <option selected>ทั้งหมด</option>
                  <option>0</option>
                  <option>1</option>
                  <option>2</option>
                  <option>3</option>
                </select>
              </div> 
              <div class="form-group col-2">
                <label for="exampleSelectRounded0">สถานะ</label>
                <select class="custom-select rounded-0">
                  <option>ปกติ</option>
                  <option>ระงับการใช้</option>
                </select>
              </div> 
                           
            </div>
            <div class="row mb-3">
              <a href="/backend/member" class="btn btn-primary">
                <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
              </a>
            </div>
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>
                  <th>E-mail</th>
                  <th>Name</th>
                  <th>Surname</th>
                  <th>Phone</th>
                  <th style="width: 40px">Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @for ($i = 1; $i < 16; $i++)                                  
                <tr>
                  <td>{{ $i }}</td>
                  <td>example@gmail.com</td>
                  <td>นายสมหมาย</td>
                  <td>มากมี</td>
                  <td>
                    089-999-9999
                  </td>
                  <td><span class="badge bg-success"> ปกติ </span></td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-xl"><i class="fa-solid fa-magnifying-glass"></i> view</a>                                                
                        <a class="dropdown-item" href="/backend/member_edit/{{ $i }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                        <a class="dropdown-item" href="/backend/member_reset_password/{{ $i }}"><i class="fa-solid fa-unlock-keyhole"></i> Reset Password</a>
                      </div>
                    </div>
                    
                    &nbsp;
                    
                  </td>
                </tr>             
                @endfor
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
<div class="modal fade" id="modal-xl">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">View <small>สมาชิก</small></h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-header">
              <h3 class="card-title">
                <i class="fa-solid fa-address-book"></i>
                Description
              </h3>
            </div>
            <!-- /.card-header -->
            <div class="card-body">
              <dl class="row">
                <dt class="col-sm-4">E-mail</dt>
                <dd class="col-sm-8">example@gmail.com</dd>
                
                <dt class="col-sm-4">ชื่อ-นามสกุล</dt>
                <dd class="col-sm-8">นายสมหมาย มากมี</dd>
                
                <dt class="col-sm-4">ที่อยู่ 1 ที่บ้าน</dt>
                <dd class="col-sm-8">57 2 ตำบล บางแก้ว อำเภอบางพลี สมุทรปราการ 10540</dd>
                <dd class="col-sm-8 offset-sm-4">Machine Maker ,CNC ,Automation Machine ,
                  PLC Programing ,IOT ,Smart Factory ,other</dd>

                <dt class="col-sm-4">ที่อยู่ 2 ที่ทำงาน</dt>
                <dd class="col-sm-8">518/1 ถนนสุขุมวิท ตำบลปากน้ำ อ.เมืองสมุทรปราการ 10280</dd>                
                
                <dt class="col-sm-4">เบอร์โทร</dt>
                <dd class="col-sm-8">02 103 4404</dd>

                <dt class="col-sm-4">สถานะ</dt>
                <dd class="col-sm-8"><span class="badge bg-success"> ปกติ </span></dd>
                
              </dl>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- ./col -->
      </div>
      <div class="modal-footer justify-content-between">        
        <button type="button" class="btn btn-primary" data-dismiss="modal">Close</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

@include('backend.layouts._global.js_table')

<script>
  $( document ).ready(function() {
    
    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  });
</script>

@endsection