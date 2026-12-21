
{{--
  ไฟล์: resources/views/backend/dashboard/member_add.blade.php
  หน้าที่: หน้าฟอร์มเพิ่มสมาชิกใหม่ในระบบหลังบ้าน
  Layout: backend.layouts.dashboard
  Route ที่ส่งฟอร์ม: POST /backend/member_create
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">แก้ไขข้อมูลสมาชิก</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/member">รายการสมาชิก</a></li>
          <li class="breadcrumb-item active">เพิ่มสมาชิก</li>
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
            <h3 class="card-title">เพิ่มสมาชิกใหม่</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          {{-- ฟอร์มกรอกข้อมูลสมาชิกใหม่ (อีเมล, เบอร์โทร 10 หลัก, ชื่อ-นามสกุล, Level 1-3, รหัสผ่าน, สถานะ) --}}
          <form action="/backend/member_create" method="post">
            @csrf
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
              @if ($errors->any())
                    <div class=" alert-danger">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif   
              <div class="form-group">
                <label for="exampleInputEmail1">Email address <code>(*)</code></label>
                <input type="email" class="form-control" name="email" value="" placeholder="Enter email" required>
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Phone number <code>*(0- 10)</code></label>
                <input type="text" class="form-control" name="phone" value=""
                 placeholder="Enter phone" maxlength="10" pattern="\d{10}" required>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">คำนำหน้า </label>
                <select class="custom-select rounded-0" name="prefix">
                  <option value="นาย">นาย</option>
                  <option value="นาง">นาง</option>
                  <option value="นางสาว">นางสาว</option>
                  <option value="คุณ">คุณ</option>
                </select>
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">ชื่อ</label>
                <input type="text" class="form-control" name="firstname" value="" placeholder="กรุณาใส่ชื่อ">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">นามสกุล</label>
                <input type="text" class="form-control" name="surname" value="" placeholder="กรุณาใส่นามสกุล">
              </div>   
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Level <code>(*1-3)</code> </label>
                <select class="custom-select rounded-0" name="level">
                  <option value="1" selected>1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                </select>
              </div> 
              <div class="form-group col-9">
                <label for="password">Password <code>(*)</code></label>
                <input type="password" class="form-control" name="password" value="" placeholder="Password" required>
              </div>    
              <div class="form-group col-9">
                <label for="password">Password confirm <code>(*)</code></label>
                <input type="password" class="form-control" name="password_confirm" value="" placeholder="Password" required>
              </div> 
              <hr>
                                                
              <!-- radio -->
              <div class="form-group">
                <label for="exampleInputEmail1">สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" 
                  id="customRadio1" value="1" name="status" checked>
                  <label for="customRadio1" class="custom-control-label" >ปกติ</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" 
                  id="customRadio2" value="0" name="status">
                  <label for="customRadio2" class="custom-control-label" >ระงับการใช้</label>
                </div>                
              </div>

            </div>
            <!-- /.card-body -->

            <div class="card-footer">
              <button type="submit" class="btn btn-primary">บันทึก</button>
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

{{-- สคริปต์กรองค่ากรอกเฉพาะตัวเลขสำหรับฟิลด์ #phone และ #postcode --}}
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