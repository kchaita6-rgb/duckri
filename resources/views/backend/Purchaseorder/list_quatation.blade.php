
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">ขอใบเสนอราคา <small>(Quatation)</small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">Quatation</li>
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
        
        <div class="callout callout-success text-success">
          <h5><i class="fa-solid fa-circle-check "></i> บันทึก:</h5>
          {!! session()->get('red_status') !!}
        </div>
        @enderror    
        @if("" != session()->get('red_fail'))
        
        <div class="callout callout-danger text-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> บันทึก:</h5>
          {!! session()->get('red_fail') !!}
        </div>
        @enderror  
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการคำรองขอใบสั่งซื้อ</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">    
            <form action="/backend/list_quotation" method="get">
              @csrf      
              <div class="row">                                                   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">สถานะ </label>
                  <select class="custom-select rounded-0">
                    <option>ทั้งหมด</option>
                    <option>รอดำเนินการ</option>
                    <option>เสร็จสิ้น</option>
                    <option>ยกเลิก</option>
                  </select>
                </div>            
              </div>
              <div class="row mb-3">
                <button type="submit" class="btn btn-primary">
                  <i class="fa-solid fa-magnifying-glass"></i> ค้นหา
                </button>
              </div>  
            </form>
            <table id="tablejs_link" class="table table-bordered">
              <thead>
                <tr>                     
                  <th style="width: 150px">#</th>  
                  <th>ชื่อลูกค้า</th>
                  <th>E-mail</th>     
                  <th>solution</th>                                
                  <th style="width: 40px">สถานะ</th>
                  <th>วันที่ขอ</th>
                  <th>อัพเดตสถานะ</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>#1</td>             
                  <td>นายเขมินทร์ จอมขวัญ</td>
                  <td>Jomkwan@example.com</td>
                  <td class="text-primary">Auto Brazing</td>
                                   
                  <td><span class="badge bg-warning"> รอดำเนินการ </span></td>
                  <td>2023-10-08 17:30</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        <a class="dropdown-item" href="/backend/update_quotation?id=1&status=1"><i class="fa-solid fa-circle-check text-success"></i> จัดส่งเรียบร้อย</a>                        
                        <a class="dropdown-item" href="/backend/update_quotation?id=1&status=0"><i class="fa-solid fa-circle-xmark text-danger"></i> ยกเลิก</a>
                      </div>
                    </div>
                  </td>
                </tr> 
                <tr>
               
                  <td>#2</td>        
                  <td>นายชนกันต์ ชนิตพล</td>
                  <td>Chankan@example.com</td>
                  <td class="text-primary">Robot/cobot stand</td>        
                  <td><span class="badge bg-success"> เสร็จสิ้น </span></td>
                  <td>2023-10-08 17:30</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">
                        <a class="dropdown-item" href="/backend/update_quotation?id=1&status=0"><i class="fa-solid fa-clock text-warning"></i> รอดำเนินการ</a>                        
                        <a class="dropdown-item" href="/backend/update_quotation?id=1&status=0"><i class="fa-solid fa-circle-xmark text-danger"></i> ยกเลิก</a>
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