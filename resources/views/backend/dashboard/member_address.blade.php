
{{--
  ไฟล์: resources/views/backend/dashboard/member_address.blade.php
  หน้าที่: หน้าฟอร์มเพิ่มที่อยู่จัดส่งใหม่ให้สมาชิกตาม ID ที่เลือก
  Layout: backend.layouts.dashboard
  Route ที่ส่งฟอร์ม: POST /backend/member_add_address
  ตัวแปรที่รับเข้ามา: $user_id, $item
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">เพิ่มที่อยู่</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/member">รายการสมาชิก</a></li>
          <li class="breadcrumb-item"><a href="/backend/member_edit/{{ $user_id }}">แก้ไขสมาชิก ID: {{ $user_id }}</a></li>
          <li class="breadcrumb-item active">เพิ่มที่อยู่</li>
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
            <h3 class="card-title">ID: {{ $user_id }}</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          {{-- ฟอร์มกรอกที่อยู่จัดส่ง (บ้านเลขที่/ถนน, ตำบล/อำเภอ, จังหวัด, รหัสไปรษณีย์ 5 หลัก) --}}
          <form action="/backend/member_add_address" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $item->id }}">
            @if ($errors->any())
                <div class=" alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif   
            <div class="card-body">              
              <div class="form-group">
                <label for="exampleInputEmail1">ที่อยู่ 1 <code>(บ้านเลขที่/ซอย/ถนน)</code></label>
                <input type="text" class="form-control" name="address1" value="" placeholder="กรุณาใส่ที่อยู่">
              </div>      
              <div class="form-group">
                <label for="exampleInputEmail1">ที่อยู่ 2 <code>(ตำบล/อำเภอ ,แขวง/เขต)</code></label>
                <input type="text" class="form-control" name="address2" value="" placeholder="กรุณาใส่ ตำบล/อำเภอ">
              </div>  
              <div class="form-group">
                <label for="exampleInputEmail1">ที่อยู่ 3 <code>(จังหวัด)</code></label>
                <input type="text" class="form-control" name="address3" value="" placeholder="กรุณาใส่ จังหวัด">
              </div>    
              <div class="form-group">
                <label for="exampleInputEmail1">รหัสไปรษณีย์ <code>*(0-5)</code></label>
                <input type="text" class="form-control" name="postcode" value="" id="postcode" placeholder="กรุณาใส่ รหัสไปรษณีย์ 5 หลัก">
              </div>                   
            </div>
            <!-- /.card-body -->

            <div class="card-footer justify-content-between text-right">                            
              <a href="/backend/member_edit/{{ $user_id }}" class="btn btn-danger"><i class="fa-solid fa-ban"></i> Cancle</a>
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

{{-- สคริปต์กรองค่ากรอกเฉพาะตัวเลขสำหรับรหัสไปรษณีย์ (#postcode) และเบอร์โทร (#phone) --}}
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