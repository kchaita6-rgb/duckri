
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
            @elseif("" != session()->get('fail_status'))
            <div class="alert alert-warning alert-dismissable" role="alert">
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
                <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> ผิดพลาด</h5>
                <p class="mb-0">{!! session()->get('fail_status') !!}</p>
            </div>
            @enderror 
            <form action="/backend/member" method="get">
              @csrf
              <div class="row">
                
                <div class="form-group">
                  <label for="exampleInputEmail1">เบอร์โทร</label>
                  <input type="text" class="form-control" id="phone" name="phone" value="{{ $phone ?? '' }}" placeholder="ค้นหาด้วยเบอร์โทร">
                </div> 
                <div class="form-group col-2">
                  <label for="exampleSelectRounded0">Level</label>
                  <select class="custom-select rounded-0" name="level">
                    <option value="" selected>ทั้งหมด</option>                    
                    <option value="1" <?php if($level == "1") { echo "selected"; } ?>>1</option>
                    <option value="2" <?php if($level == "2") { echo "selected"; } ?>>2</option>
                    <option value="3" <?php if($level == "3") { echo "selected"; } ?>>3</option>
                  </select>
                </div> 
                <div class="form-group col-2">
                  <label for="exampleSelectRounded0">สถานะ</label>
                  <select class="custom-select rounded-0" name="status">
                    <option value="1" <?php if($status == "1") { echo "selected"; } ?>>ปกติ</option>
                    <option value="0" <?php if($status == "0") { echo "selected"; } ?>>ระงับการใช้</option>
                  </select>
                </div> 
                            
              </div>
              <div class="row mb-3">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
                &nbsp;
                <a href="/backend/member_add" class="btn btn-info">
                  <i class="fa-solid fa-user-plus"></i> เพิ่ม
                </a>
              </div>
            </form>
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 50px">USER ID#</th>
                  <th>E-mail</th>
                  <th>Name</th>
                  <th>Surname</th>
                  <th>Phone</th>
                  <th style="width: 40px">Status</th>
                  <th>วันที่สมัคร</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach($users as $key => $item)                           
                <tr>
                  <td>{{ '#'.sprintf("%05d", $item->id) }}</td>
                  <td>{{ $item->email }}</td>
                  <td>{{ $item->firstname ?? "N/A" }}</td>
                  <td>{{ $item->surname ?? "N/A" }}</td>
                  <td>
                    {{ $item->phone ?? "ผิดพลาด" }}
                  </td>
                  <td>
                    @if($item->status == 1)
                      <span class="badge bg-success"> ปกติ </span>
                    @else
                      <span class="badge bg-danger"> ระงับ </span>
                    @endif
                  </td>
                  <td>{{ $item->created_at }}</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        {{-- <a class="dropdown-item" href="#" data-toggle="modal" data-target="#modal-xl"><i class="fa-solid fa-magnifying-glass"></i> view</a> --}}
                        <a class="dropdown-item" 
                          onclick="modal_toggle('{{ $item->email }}','{{ $item->firstname.' '.$item->surname }}','{{ $item->phone }}','{{ $item->status }}','{{ $item->address1.' '.$item->address2 }}','{{ $item->address3.' '.$item->postcode }}')">
                          <i class="fa-solid fa-magnifying-glass"></i> view
                        </a>
                        <a class="dropdown-item" href="/backend/member_edit/{{ $item->id }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>
                        <a class="dropdown-item" href="/backend/member_reset_password/{{ $item->id }}"><i class="fa-solid fa-unlock-keyhole"></i> Reset Password</a>
                        <a class="dropdown-item text-danger" href="/backend/member_delete/{{ $item->id }}" onclick="return confirm('คุณต้องการลบใช่หรือไม่?')"><i class="fa-solid fa-trash-can"></i> Delete</a>
                      </div>
                    </div>
                    
                    &nbsp;
                    
                  </td>
                </tr>             
                @endforeach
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
              <dl class="row" id="modal_content">
                <dt class="col-sm-4">E-mail</dt>
                <dd class="col-sm-8">example@gmail.com</dd>
                
                <dt class="col-sm-4">ชื่อ-นามสกุล</dt>
                <dd class="col-sm-8">นายสมหมาย มากมี</dd>
                
                <dt class="col-sm-4">ที่อยู่</dt>
                <dd class="col-sm-8">57/2 ตำบล บางแก้ว อำเภอบางพลี สมุทรปราการ 10540</dd>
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
  function modal_toggle(email, name, phone, status, address1, address2) {
    var content = "<dt class='col-sm-4'>E-mail</dt>"
               + "<dd class='col-sm-8'>"+ email +"</dd>"
               + "<dt class='col-sm-4'>ชื่อ-นามสกุล</dt>"
               + "<dd class='col-sm-8'>" + name + "</dd>"
               + "<dt class='col-sm-4'>ที่อยู่</dt>"
               + "<dd class='col-sm-8'>" + address1 + "</dd>"
               + "<dd class='col-sm-8 offset-sm-4'>" + address2 + "</dd>"
               + "<dt class='col-sm-4'>เบอร์โทร</dt>"
               + "<dd class='col-sm-8'>" + phone +"</dd>"
               + "<dt class='col-sm-4'>สถานะ</dt>";
    if(status == 1) {
      content += "<dd class='col-sm-8'><span class='badge bg-success'> ปกติ </span></dd>";
    }else{
      content += "<dd class='col-sm-8'><span class='badge bg-danger'> ระงับการใช้งาน </span></dd>";
    }
               
               

    $("#modal_content").html(content);
    $("#modal-xl").modal();
  }
  $( document ).ready(function() {
    
    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"]
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  });
</script>

@endsection