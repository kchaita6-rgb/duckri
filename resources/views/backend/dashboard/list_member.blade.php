
{{--
  ไฟล์: resources/views/backend/dashboard/list_member.blade.php
  หน้าที่: หน้ารายการจัดการสมาชิกและลูกค้าองค์กร (user_type = 1) พร้อมตัวกรองค้นหา การ์ด KPI และ Modal ดูรายละเอียด
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: GET /backend/member (ค้นหา), /backend/member_add, /backend/member_edit/{id},
    /backend/member_reset_password/{id}, /backend/member_delete/{id}
  ตัวแปรที่รับเข้ามา: $users, $phone, $level, $status
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_table')

{{-- คำนวณสถิติ KPI ของสมาชิกประเภทลูกค้า (user_type = 1) จากฐานข้อมูลโดยตรง --}}
@php
  $memberStatsQuery = \App\Models\users::where('user_type', 1);
  $totalMembers = (clone $memberStatsQuery)->count();
  $activeMembers = (clone $memberStatsQuery)->where('status', 1)->count();
  $verifiedMembers = (clone $memberStatsQuery)->where('email_verify', 1)->count();
  $suspendedMembers = (clone $memberStatsQuery)->where('status', 0)->count();
@endphp

<!-- Content Header (Page header) -->
<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">จัดการสมาชิกและลูกค้าองค์กร</h1>
    <p class="dr-page-sub">บริหารจัดการบัญชีลูกค้า B2B ลูกค้าทั่วไป ที่อยู่จัดส่ง และสถานะบัญชี</p>
  </div>
  <div class="dr-head-actions">
    <a href="/backend/member_add" class="dr-btn dr-btn-primary">
      <span class="material-symbols-outlined" style="font-size:17px;">add</span>
      <span>เพิ่มสมาชิกใหม่</span>
    </a>
  </div>
</div>

{{-- การ์ดสรุป KPI สถานะบัญชีสมาชิก: ทั้งหมด, ยืนยันอีเมลแล้ว, ใช้งานปกติ, ระงับการใช้งาน --}}
<div class="dr-kpi-row">
  <div class="dr-kpi-card">
    <div>
      <div class="dr-kpi-label">สมาชิกในรายการ</div>
      <div class="dr-kpi-value">{{ $totalMembers }} บัญชี</div>
      <div class="dr-kpi-sub">ตามตัวกรองปัจจุบัน</div>
    </div>
    <div class="dr-kpi-icon"><span class="material-symbols-outlined">group</span></div>
  </div>
  <div class="dr-kpi-card">
    <div>
      <div class="dr-kpi-label">ยืนยันอีเมลแล้ว</div>
      <div class="dr-kpi-value" style="color:var(--dr-emerald);">{{ $verifiedMembers }} ราย</div>
      <div class="dr-kpi-sub">Email Verified</div>
    </div>
    <div class="dr-kpi-icon"><span class="material-symbols-outlined">verified</span></div>
  </div>
  <div class="dr-kpi-card">
    <div>
      <div class="dr-kpi-label">ใช้งานปกติ</div>
      <div class="dr-kpi-value">{{ $activeMembers }} บัญชี</div>
      <div class="dr-kpi-sub">สถานะ Active</div>
    </div>
    <div class="dr-kpi-icon"><span class="material-symbols-outlined">person_check</span></div>
  </div>
  <div class="dr-kpi-card">
    <div>
      <div class="dr-kpi-label">ระงับการใช้งาน</div>
      <div class="dr-kpi-value" style="color:var(--dr-danger);">{{ $suspendedMembers }} บัญชี</div>
      <div class="dr-kpi-sub">Suspended</div>
    </div>
    <div class="dr-kpi-icon" style="background:#FFDAD6;color:var(--dr-danger);"><span class="material-symbols-outlined">person_off</span></div>
  </div>
</div>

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
            {{-- แจ้งเตือนผลลัพธ์การทำงานจาก Session (สำเร็จ/ผิดพลาด) --}}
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
            {{-- ฟอร์มค้นหา/กรองสมาชิกตามเบอร์โทร Level และสถานะบัญชี --}}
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
            {{-- ตารางรายชื่อสมาชิกทั้งหมด (DataTable #tablejs_link) พร้อมเมนู Action: ดู/แก้ไข/รีเซ็ตรหัสผ่าน/ลบ --}}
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
{{-- Modal แสดงรายละเอียดสมาชิกแบบย่อ (เติมเนื้อหาผ่านฟังก์ชัน JS modal_toggle) --}}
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

{{-- สคริปต์เปิด Modal แสดงข้อมูลสมาชิกและตั้งค่า DataTable พร้อมปุ่มส่งออก --}}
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