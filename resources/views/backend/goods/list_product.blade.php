
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">รายการสินค้า</h1>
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
        @if("" != session()->get('red_status'))
        <div class="alert alert-success alert-dismissable" role="alert">
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
            <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> บันทึก</h5>
            <p class="mb-0">{!! session()->get('red_status') !!}</p>
        </div>
        @enderror    
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการสินค้าในคลัง</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>                  
                  <th>Name</th>
                  <th>Model No.</th>
                  <th>Brands</th>
                  <th style="width: 40px">Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @for ($i = 1; $i < 16; $i++)  
                @if($i % 2 == 0)                                
                <tr>
                  <td>{{ $i }}</td>
                  <td>High Power Igniter</td>
                  <td>S7200A200-GHR</td>
                  <td>Flame Safeguard system</td>                 
                  <td><span class="badge bg-success"> มีสินค้า </span></td>
                  <td>
                    <a href="/viewproduct"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                    &nbsp;
                    <a href="#/{{ $i }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
                  </td>
                </tr>    
                @else
                <tr>
                  <td>{{ $i }}</td>
                  <td>Temperature Sensor Ultra-Compact digital Radiation</td>
                  <td>FTH50K</td>
                  <td>Keyence</td>                 
                  <td><span class="badge bg-success"> มีสินค้า </span></td>
                  <td>
                    <a href="/viewproduct"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                    &nbsp;
                    <a href="#/{{ $i }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
                  </td>
                </tr> 
                @endif         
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
                
                <dt class="col-sm-4">ที่อยู่</dt>
                <dd class="col-sm-8">57 2 ตำบล บางแก้ว อำเภอบางพลี สมุทรปราการ 10540</dd>
                <dd class="col-sm-8 offset-sm-4">Machine Maker ,CNC ,Automation Machine ,
                  PLC Programing ,IOT ,Smart Factory ,other</dd>
                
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