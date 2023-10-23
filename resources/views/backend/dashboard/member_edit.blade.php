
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
          <li class="breadcrumb-item active">แก้ไขสมาชิก ID: {{ $user_id }}</li>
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
          <form action="/backend/member_update" method="post">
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
              <div class="form-group">
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" value="example@gmail.com" readonly placeholder="Enter email">
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Phone number <code>*(0- 10)</code></label>
                <input type="text" class="form-control" id="phone" value="08987654321" placeholder="Enter phone">
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">คำนำหน้า </label>
                <select class="custom-select rounded-0">
                  <option>นาย</option>
                  <option>นาง</option>
                  <option>นางสาว</option>
                  <option>คุณ</option>
                </select>
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">ชื่อ</label>
                <input type="text" class="form-control" value="สมหมาย" placeholder="กรุณาใส่ชื่อ">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">นามสกุล</label>
                <input type="text" class="form-control" value="มากมี" placeholder="กรุณาใส่นามสกุล">
              </div>   
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Level <code>(*1-3)</code> </label>
                <select class="custom-select rounded-0">
                  <option selected>1</option>
                  <option>2</option>
                  <option>3</option>
                </select>
              </div>  
              <hr>
              <a href="/backend/member_address/1" ><i class="fa-solid fa-plus-minus"></i> เพิ่มที่อยู่ใหม่</a>
              <br><br>
              <table>
                <tr>
                  <td>
                    <div class="pr-3">
                      <div class="callout callout-info highlight">
                        <h5>ที่อยู่ บ้าน</h5>
                        <p>57 2 ตำบล บางแก้ว อำเภอบางพลี สมุทรปราการ 10540</p>
                      </div>
                    </div>  
                  </td>
                  <td>
                    <a href="javascript:void(null)" onclick="confirm('ต้องการจะลบใช่หรือไม่?')" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a> 
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="pr-3">
                      <div class="callout callout-info highlight">
                        <h5>ที่อยู่ ที่ทำงาน</h5>
                        <p>518/1 ถนนสุขุมวิท ตำบลปากน้ำ อ.เมืองสมุทรปราการ 10280</p>
                      </div>
                    </div>  
                  </td>
                  <td>
                    <a href="javascript:void(null)" onclick="confirm('ต้องการจะลบใช่หรือไม่?')" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a> 
                  </td>
                </tr>
              </table>                                      
              <!-- radio -->
              <div class="form-group">
                <label for="exampleInputEmail1">สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" name="customRadio" checked>
                  <label for="customRadio1" class="custom-control-label">ปกติ</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2" name="customRadio">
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
.highlight:hover {
  color: #2c1ac7b7;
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