
{{--
  ไฟล์: resources/views/backend/dashboard/member_edit.blade.php
  หน้าที่: หน้าแก้ไขข้อมูลสมาชิก จัดการที่อยู่จัดส่ง และเปิด/ระงับสถานะบัญชี
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: POST /backend/member_update, GET /backend/member_address/{user_id},
    GET /backend/member_address_delete/{address_id}
  ตัวแปรที่รับเข้ามา: $user_id, $item, $address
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
          {{-- ฟอร์มแก้ไขข้อมูลสมาชิก (อีเมลเป็น readonly ไม่ให้แก้) --}}
          <form action="/backend/member_update" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $item->id }}">
            <div class="card-body">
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
                <label for="exampleInputEmail1">Email address</label>
                <input type="email" class="form-control" name="email" value="{{ $item->email }}" readonly placeholder="Enter email">
              </div>
              <div class="form-group">
                <label for="exampleInputEmail1">Phone number <code>*(0- 10)</code></label>
                <input type="text" class="form-control" name="phone" value="{{ $item->phone }}"
                 placeholder="Enter phone" maxlength="10" pattern="\d{10}" required>
              </div>
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">คำนำหน้า </label>
                <select class="custom-select rounded-0" name="prefix">
                  <option value="นาย" <?php if($item->prefix == "นาย") { echo "selected"; } ?>>นาย</option>
                  <option value="นาง" <?php if($item->prefix == "นาง") { echo "selected"; } ?>>นาง</option>
                  <option value="นางสาว" <?php if($item->prefix == "นางสาว") { echo "selected"; } ?>>นางสาว</option>
                  <option value="คุณ" <?php if($item->prefix == "คุณ") { echo "selected"; } ?>>คุณ</option>
                </select>
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">ชื่อ</label>
                <input type="text" class="form-control" name="firstname" value="{{ $item->firstname }}" placeholder="กรุณาใส่ชื่อ">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">นามสกุล</label>
                <input type="text" class="form-control" name="surname" value="{{ $item->surname }}" placeholder="กรุณาใส่นามสกุล">
              </div>   
              <div class="form-group col-4">
                <label for="exampleSelectRounded0">Level <code>(*1-3)</code> </label>
                <select class="custom-select rounded-0" name="level">
                  <option value="1" <?php if($item->level == "1") { echo "selected"; } ?>>1</option>
                  <option value="2" <?php if($item->level == "2") { echo "selected"; } ?>>2</option>
                  <option value="3" <?php if($item->level == "3") { echo "selected"; } ?>>3</option>
                </select>
              </div>  
              <hr>
              {{-- ส่วนแสดงและจัดการที่อยู่จัดส่งของสมาชิก พร้อมปุ่มเพิ่มและลบที่อยู่ --}}
              <a href="/backend/member_address/{{ $user_id }}" ><i class="fa-solid fa-plus-minus"></i> เพิ่มที่อยู่ใหม่</a>
              <br><br>
              <table>
                @if(isset($address))
                <tr>
                  <td>
                    <div class="pr-3">
                      <div class="callout callout-info highlight">
                        <h5>ที่อยู่</h5>
                        <p>{{ $address->address1 }} {{ $address->address2 }} {{ $address->address3 }} {{ $address->postcode }}</p>
                      </div>
                    </div>  
                  </td>
                  <td>
                    <a href="/backend/member_address_delete/{{ $address->id }}"  onclick="return confirm('คุณต้องการลบใช่หรือไม่?')" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a> 
                  </td>
                </tr>
                @endif
              </table>                                      
              <!-- radio -->
              <div class="form-group">
                <label for="exampleInputEmail1">สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" 
                  id="customRadio1" value="1" name="status" <?php if($item->status == "1") { echo "checked"; } ?>>
                  <label for="customRadio1" class="custom-control-label">ปกติ</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" 
                  id="customRadio2" value="0" name="status" <?php if($item->status == "0") { echo "checked"; } ?>>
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

{{-- สคริปต์กรองค่ากรอกเฉพาะตัวเลขสำหรับเบอร์โทรและรหัสไปรษณีย์ --}}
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