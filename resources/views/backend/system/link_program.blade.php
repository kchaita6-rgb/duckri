
{{--
  ไฟล์: resources/views/backend/system/link_program.blade.php
  หน้าที่: หน้ารายการลิงก์โปรแกรมและทรัพยากรดาวน์โหลดภายในระบบ พร้อมตัวกรองสถานะ/Level และตาราง DataTable
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่เกี่ยวข้อง: GET /backend/link_program, /backend/add_link_program, /backend/edit_link_program/{id}, /backend/delete_link_program/{id}
  ตัวแปรที่รับเข้ามา: $items, $status, $level
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')
@include('backend.layouts._global.css_form_and_date')

<!-- Content Header (Page header) -->
<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">ตั้งค่าระบบ เนื้อหา และการสื่อสาร — ลิงก์โปรแกรม</h1>
    <p class="dr-page-sub">จัดการลิงก์โปรแกรมและทรัพยากรดาวน์โหลดภายในระบบ</p>
  </div>
  <div class="dr-head-actions">
    <a href="/backend/add_link_program" class="dr-btn dr-btn-primary">
      <span class="material-symbols-outlined" style="font-size:17px;">add</span>
      <span>เพิ่มลิงก์โปรแกรม</span>
    </a>
  </div>
</div>
@include('backend.system._tabs')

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
        @if("" != session()->get('fail_status'))
        
        <div class="alert alert-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> บันทึก:</h5>
          {!! session()->get('fail_status') !!}
        </div>
        @enderror  
       
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">รายการลิ้งโปรแกรมทั้งหมด</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">    
            {{-- ฟอร์มกรองลิงก์โปรแกรมตามสถานะและ Level 1-3 --}}
            <form action="/backend/link_program" method="get">
              @csrf        
              <div class="row">                                                   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">สถานะ </label>
                  <select class="custom-select rounded-0" name="status">
                    <option value="" selected>ทั้งหมด</option>
                    <option value="1" <?php if($status == 1) { echo "selected"; } ?>>ปกติ</option>
                    <option value="2" <?php if($status == 2) { echo "selected"; } ?>>ระงับ</option>
                  </select>
                </div>   
                <div class="form-group col-4">
                  <label for="exampleSelectRounded0">Level </label>
                  <select class="custom-select rounded-0" name="level">
                    <option value="">ทั้งหมด</option>
                    <option value="1" <?php if($level == 1) { echo "selected"; } ?>>1</option>
                    <option value="2" <?php if($level == 2) { echo "selected"; } ?>>2</option>
                    <option value="3" <?php if($level == 3) { echo "selected"; } ?>>3</option>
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
            {{-- ตารางรายการลิงก์โปรแกรม (DataTable #tablejs_link) --}}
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
                @foreach($items as $key => $item)
                <tr>
                  <td>{{ '#'.sprintf("%05d", $item->id) }}</td>          
                  <td>{{ $item->program_name }}</td>
                  <td><a href="{{ $item->link }}" target="bank">{{ $item->link }}</a></td>
                  <td class="text-primary">{{ $item->level }}</td>
                                   
                  <td>
                    @if($item->status == 1)
                      <span class="badge bg-success"> ปกติ </span>
                    @else
                      <span class="badge bg-danger"> ระงับ </span>
                    @endif
                  </td>
                  <td>{{ $item->updated_at }}</td>
                  <td>
                    <div class="btn-group">
                      <button type="button" class="btn btn-default"><i class="fa-solid fa-pen-to-square"></i></button>
                      <button type="button" class="btn btn-default dropdown-toggle dropdown-icon" data-toggle="dropdown">
                        <span class="sr-only">Toggle Dropdown</span>
                      </button>
                      <div class="dropdown-menu" role="menu">                                                
                        <a class="dropdown-item" href="/backend/edit_link_program/{{ $item->id }}"><i class="fa-solid fa-pen-to-square"></i> แก้ไข</a>                        
                        <a class="dropdown-item" href="/backend/delete_link_program/{{ $item->id }}"><i class="fa-solid fa-trash-can"></i> ลบ</a>
                      </div>
                    </div>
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