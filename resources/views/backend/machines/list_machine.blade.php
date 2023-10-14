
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
                  <th>Description</th>    
                  <th>ราคา</th>                        
                  <th>รูป</th>  
                  <th style="width: 40px">Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                @for ($i = 1; $i < 3; $i++)  
                @if($i % 2 == 0)                                
                <tr>
                  <td>{{ $i }}</td>
                  <td>Auto Brazing</td>
                  <td>เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR ละยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้</td>
                  <td>{{ number_format( 24000, 2)  }}</td>
                  <td><img src="/backend/img/solutions/solution1.jpg" style="width:100px;height:150px;"></td>                 
                  <td><span class="badge bg-success"> มีสินค้า </span></td>
                  <td>
                    <a href="/backend/viewmachine/1"><i class="fa-solid fa-magnifying-glass" ></i> view</a>
                    &nbsp;
                    <a href="/backend/editmachine/1"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
                  </td>
                </tr>    
                @else
                <tr>
                  <td>{{ $i }}</td>
                  <td>Robot/cobot stand</td>
                  <td> Robot Stand Cobot Stand is easy to use, can be used in a variety of ways, can be adjusted up and down, can move around, heavy and stable, smooth wheels, easy to move, complete set, ready to use, good price. โรบอทสแตน โคบอทสแตน ใช้งานง่าย ใช้งานได้หลากหลาย ปรับขึ้นลง ขยับได้รอบ หนักมั่นคง ล้อลื่น เคลื่อนย้ายง่าย ครบชุด พร้อมใช้งาน</td>
                  <td>{{ number_format( 68000, 2)  }}</td>
                  <td><img src="/backend/img/solutions/solution2.jpg" style="width:100px;height:150px;"></td>                 
                  <td><span class="badge bg-success"> มีสินค้า </span></td>
                  <td>
                    <a href="/backend/viewmachine/1"><i class="fa-solid fa-magnifying-glass"></i> view</a>
                    &nbsp;
                    <a href="/backend/editmachine/1"><i class="fa-solid fa-pen-to-square"></i> Edit</a>                    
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