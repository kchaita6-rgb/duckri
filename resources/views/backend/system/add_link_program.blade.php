
{{--
  ไฟล์: resources/views/backend/system/add_link_program.blade.php
  หน้าที่: หน้าฟอร์มเพิ่มลิงก์โปรแกรม/ทรัพยากรดาวน์โหลด (กำหนดชื่อ, URL, Level 1-3 และสถานะ)
  Layout: backend.layouts.dashboard
  Route ที่ส่งฟอร์ม: POST /backend/store_link_program
--}}
@extends('backend.layouts.dashboard') 
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">เพิ่ม Link program</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/link_program">Link Program</a></li>
          <li class="breadcrumb-item active">Add</li>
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
            <h3 class="card-title">LabVIEW</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          {{-- ฟอร์มเพิ่มข้อมูลลิงก์โปรแกรมใหม่ --}}
          <form action="/backend/store_link_program" method="post">
            @csrf
            <div class="card-body">   
              @if("" != session()->get('fail_status'))
              <div class="alert alert-warning alert-dismissable" role="alert">
                  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                      <span aria-hidden="true">&times;</span>
                  </button>
                  <h5 class="alert-heading font-w300 my-2"><i class="fa-solid fa-download"></i> ผิดพลาด</h5>
                  <p class="mb-0">{!! session()->get('fail_status') !!}</p>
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
              <div class="form-group col-9">
                <label for="exampleInputEmail1">ชื่อ</label>
                <input type="text" class="form-control" value="{{ old('program_name') }}" name="program_name" placeholder="กรุณาใส่ชื่อ">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">Link</label>
                <input type="text" class="form-control" value="{{ old('link') }}" name="link" placeholder="">
              </div>    
              
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Level <code>(*1-3)</code> </label>
                <select class="custom-select rounded-0" name="level">
                  <option value="">กรูณาเลือก</option>
                  <option value="1">1</option>
                  <option value="2">2</option>
                  <option value="3">3</option>
                </select>
              </div> 
              <!-- radio -->
              <div class="form-group">
                <label for="exampleInputEmail1">สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" value="1" name="status" checked>
                  <label for="customRadio1" class="custom-control-label">ปกติ</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2"
                  value="0" name="status">
                  <label for="customRadio2" class="custom-control-label">ระงับการใช้</label>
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
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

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