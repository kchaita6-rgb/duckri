
{{--
  ไฟล์: resources/views/backend/dashboard/member_reset_password.blade.php
  หน้าที่: หน้าฟอร์มรีเซ็ตรหัสผ่านสมาชิกจากระบบหลังบ้าน พร้อมปุ่มสุ่มรหัสผ่าน 8 ตัวอักษร
  Layout: backend.layouts.dashboard
  Route ที่ส่งฟอร์ม: POST /backend/member_update_password
  ตัวแปรที่รับเข้ามา: $user_id, $item
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Reset Password</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/member">รายการสมาชิก</a></li>
          <li class="breadcrumb-item active">Reset Password ID: {{ $user_id }}</li>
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
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title">Reset Password</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          {{-- ฟอร์มตั้งรหัสผ่านใหม่พร้อมปุ่ม Random เรียกฟังก์ชัน random_text() --}}
          <form action="/backend/member_update_password" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $item->id }}">
            <div class="card-body">                            
              <div class="input-group mb-3 col-5">
                <div class="input-group-append">
                  <span class="input-group-text"><i class="fa-solid fa-unlock-keyhole"></i></span>                  
                </div>
                <input type="text" name="password" id="password" class="form-control">
                &nbsp;
                <button type="button" class="btn btn-primary" onclick="random_text()">Random</button>
              </div>            
            </div>
            <!-- /.card-body -->

            <div class="card-footer justify-content-between text-right">                            
              <a href="/backend/member_edit/1" class="btn btn-danger"><i class="fa-solid fa-ban"></i> Cancle</a>
              <button type="submit" class="btn btn-primary"><i class="fa-solid fa-circle-check"></i> บันทึก</button>              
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
.highlight:hover {
  color: #2c1ac7b7;
} 
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

{{-- สคริปต์สุ่มรหัสผ่าน 8 ตัวอักษร (makeid/random_text) และ inputFilter --}}
<script>
  
  // Restricts input for the set of matched elements to the given inputFilter function.
  (function($) {
    $.fn.inputFilter = function(callback, errMsg) {
      return this.on("input keydown keyup mousedown mouseup select contextmenu drop focusout", function(e) {
        if (callback(this.value)) {
          // Accepted value
          if (["keydown","mousedown","focusout"].indexOf(e.type) >= 0){
            $(this).removeClass("input-error");
            this.setCustomValidity("");
          }
          this.oldValue = this.value;
          this.oldSelectionStart = this.selectionStart;
          this.oldSelectionEnd = this.selectionEnd;
        } else if (this.hasOwnProperty("oldValue")) {
          // Rejected value - restore the previous one
          $(this).addClass("input-error");
          this.setCustomValidity(errMsg);
          this.reportValidity();
          this.value = this.oldValue;
          this.setSelectionRange(this.oldSelectionStart, this.oldSelectionEnd);
        } else {
          // Rejected value - nothing to restore
          this.value = "";
        }
      });
    };
  }(jQuery));

  function makeid(length) {
    let result = '';
    const characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
    const charactersLength = characters.length;
    let counter = 0;
    while (counter < length) {
      result += characters.charAt(Math.floor(Math.random() * charactersLength));
      counter += 1;
    }
    return result;
}

  function random_text() {
    document.getElementById("password").value = makeid(8);
  }
  $( document ).ready(function() {
    $("#phone").inputFilter(function(value) {
      return /^\d{0,10}$/.test(value);    // Allow digits only, using a RegExp
    },"Only digits allowed");
    $("#postcode").inputFilter(function(value) {
      return /^\d{0,5}$/.test(value);    // Allow digits only, using a RegExp
    },"Only digits allowed");

  });
</script>

@endsection