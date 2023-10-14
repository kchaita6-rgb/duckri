
@extends('backend.layouts.dashboard') 
@section('content')

<!-- summernote -->
<link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.min.css')  }}">

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">แก้ไขบทความ</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/list_article">Article</a></li>
          <li class="breadcrumb-item active">เพิ่มบทความ</li>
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
            <h3 class="card-title">new Article</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          <form action="/backend/store_article" method="post">
            @csrf
            <div class="card-body">              
              <div class="form-group col-9">
                <label for="exampleInputEmail1">Title</label>
                <input type="text" class="form-control" value="Automation machine" placeholder="กรุณาใส่ชื่อ">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">Description SEO</label>
                <input type="text" class="form-control" value="สร้างเครื่องจักรอัตโนมัติ (Automation Machine) ด้วยโซลูชันที่ดีที่สุด จาก A.I.Technology" placeholder="บทความสำหรับ SEO">
              </div>    
              
              <div class="row">
                <div class="col-md-12">
                  <div class="card card-outline card-info">
                    <div class="card-header">
                      <h3 class="card-title">
                        บทความ
                      </h3>
                    </div>
                    <!-- /.card-header -->
                    <div class="card-body">
                      <textarea id="summernote" name="content">
                      
                      <!-- example content -->
                      <p style="box-sizing: inherit; margin-right: 0px; margin-bottom: 23px; margin-left: 0px; padding: 0px; border: 0px; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-stretch: normal; font-size: 18px; line-height: 25px; font-family: poppins; vertical-align: baseline; color: rgb(0, 0, 0);"><span style="box-sizing: inherit; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-optical-sizing: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; font-weight: 600 !important;">A.I.Technology</span>&nbsp;จึงได้รับความไว้วางใจจากอุตสาหกรรมชั้นนําทั้งในและต่างประเทศ ให้เป็นผู้ออกแบบสร้างระบบการผลิตเครื่องจักรอัตโนมัติ และระบบหุ่นยนต์ (Robot) อาทิ อุตสาหกรรมรถยนต์และชิ้นส่วนยานยนต์ อุตสาหกรรมก่อสร้าง อุตสาหกรรมอาหาร รวมไปถึงสินค้าอุปโภคและบริโภคต่าง ๆ ทําให้เราก้าวขึ้นมาเป็นผู้นําในการออกแบบ และพัฒนาระบบการผลิตของ&nbsp;</p><p style="box-sizing: inherit; margin-right: 0px; margin-bottom: 23px; margin-left: 0px; padding: 0px; border: 0px; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-stretch: normal; font-size: 18px; line-height: 25px; font-family: poppins; vertical-align: baseline; color: rgb(0, 0, 0);"><span style="box-sizing: inherit; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-optical-sizing: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; font-weight: 600 !important;">Factory Automation&nbsp;</span>ในประเทศไทย&nbsp;</p><p style="box-sizing: inherit; margin-right: 0px; margin-bottom: 23px; margin-left: 0px; padding: 0px; border: 0px; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-stretch: normal; font-size: 18px; line-height: 25px; font-family: poppins; vertical-align: baseline; color: rgb(0, 0, 0);"><span style="box-sizing: inherit; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-optical-sizing: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; font-weight: 600 !important;">Turnkey Production Lines สำหรับรถยนต์และชิ้นส่วนยานยนต์</span><br style="box-sizing: inherit;">A.I.Technology มีความเชี่ยวชาญเป็นพิเศษ ในอุตสาหกรรมรถยนต์ และชิ้นส่วนยานยนต์ ด้วยผลงานการสร้างไลน์เครื่องจักรอัตโนมัติต่อเนื่อง (Turnkey Production Lines) เช่น</p>
                      

                      </textarea>
                    </div>
                    <div class="card-footer">
                      Visit <a href="https://github.com/summernote/summernote/">Summernote</a> documentation for more examples and information about the plugin.
                    </div>
                  </div>
                </div>
                <!-- /.col-->
              </div>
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
              
              <a href="/backend/add_img_article/1">อัพโหลดรูปสินค้า</a>
              <hr>
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพ specification</label>                        
                <div class="">                  
                  <div>
                    <strong>automation.png</strong>
                    <img data-toggle="modal" data-target="#image_spec_model_1" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/article/automation.png" alt="Product Image">
                    <a href="#" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>           
                  </div>                  
                </div>                                   
              </div>
              <!-- END img item -->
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

<!-- Summernote -->
<script src="{{ asset('backend/plugins/summernote/summernote-bs4.min.js')  }}"></script>

<script>
  
  $( document ).ready(function() {
    // Summernote
    $('#summernote').summernote()
  });
</script>

@endsection