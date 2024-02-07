
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">รายการ solution <small>(Machine)</small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">รายการ solution</li>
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
            <h3 class="card-title">รายการเครื่องจักรทั้งหมด</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">            
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>
                  <th style="width: 10px">#</th>                  
                  <th>Name</th>
                  <th>เกี่ยวกับ</th>    
                  <th>ราคา</th>                        
                  <th>รูป</th>  
                  <th style="width: 40px">Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($items as $key=>$item)                          
                <tr>
                  <td>{{ '#'.sprintf("%05d", $item->id) }}</td>
                  <td>{{ $item->name }}</td>
                  <td>{{ $item->about }}</td>
                  <td>{{ $item->price  }}</td>
                  <td>
                    @if(isset($item->img))
                    <img src="/backend/img/solutions/solution_{{ $item->id }}/{{ $item->img }}" style="width:150px;height:150px;">
                    
                    @else
                    <img src="/backend/img/solutions/150x100.png" style="width:100px;height:150px;">
                    @endif
                  </td>
                  <td>
                    @if($item->status)
                    <span class="badge bg-success"> มีสินค้า </span>
                    @else
                    <span class="badge bg-danger"> สินค้าหมด </span>
                    @endif
                  </td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default" data-toggle="dropdown"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                                        
                        <a class="dropdown-item" href="/backend/viewmachine/{{ $item->id }}"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                        <a class="dropdown-item" href="/backend/editmachine/{{ $item->id }}"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                        
                        <a class="dropdown-item text-danger" href="/backend/machine_delete/{{ $item->id }}" onclick="return confirm('คุณต้องการลบใช่หรือไม่?')"><i class="fa-solid fa-trash-can"></i> Delete</a>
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

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

@include('backend.layouts._global.js_table')

<script>
  $( document ).ready(function() {
    
    $("#tablejs_link").DataTable({
      "responsive": true, "lengthChange": false, "autoWidth": false,
      "buttons": ["copy", "excel", "print", "colvis"],
      "ordering": true,
    }).buttons().container().appendTo('#tablejs_link_wrapper .col-md-6:eq(0)');
  });
</script>

@endsection