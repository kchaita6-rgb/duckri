
{{--
  ไฟล์: resources/views/backend/goods/filedrop_product2.blade.php
  หน้าที่: หน้าอัปโหลดรูปสินค้าและรูป Specification แบบลากวางด้วย DropzoneJS (ใช้ร่วมกันตามตัวแปร $type)
  Layout: backend.layouts.dashboard
  Route ที่อัปโหลด: POST /backend/product_upload_img (แนบ params id, type และ CSRF _token)
  ตัวแปรที่รับเข้ามา: $item, $title, $type
--}}
@extends('backend.layouts.dashboard') 
@section('content')

@include('backend.layouts._global.css_dropzone')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">อัพโหลดรูปสินค้า ({{ $title }})</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item"><a href="/backend/editproduct/{{ $item->id }}">{{ $item->model_name }}</a></li>
          <li class="breadcrumb-item active">อัพโหลดรูปสินค้า</li>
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
            <h3 class="card-title">ID: {{ '#'.sprintf("%04d", $item->id) }}</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
         
          <!-- /.row -->
          <div class="row" >
            <div class="col-md-12">
              <div class="card card-default">
                <div class="card-header">
                  <h3 class="card-title">Dropzone <small><em>อัพโหลดภาพสินค้า</em> โดยระบบจะจัดเรียบลำดับรูปภาพตาม ลำดับก่อนหลังอัพโหลด</small></h3>
                </div>
                <div class="card-body">
                  
                  {{-- แถบปุ่มควบคุม Dropzone และแถบความคืบหน้ารวม --}}
                  <div id="actions" class="row">
                    <div class="col-lg-6">
                      <div class="btn-group w-100">
                        <span class="btn btn-success col fileinput-button">
                          <i class="fas fa-plus"></i>
                          <span>Add files</span>
                        </span>
                        <button type="submit" class="btn btn-primary col start">
                          <i class="fas fa-upload"></i>
                          <span>Start upload</span>
                        </button>
                        <button type="reset" class="btn btn-warning col cancel">
                          <i class="fas fa-times-circle"></i>
                          <span>Cancel upload</span>
                        </button>
                      </div>
                    </div>
                    <div class="col-lg-6 d-flex align-items-center">
                      <div class="fileupload-process w-100">
                        <div id="total-progress" class="progress progress-striped active" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                          <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                        </div>
                      </div>
                    </div>
                  </div>
                  {{-- พื้นที่แสดงรายการตัวอย่างไฟล์ (Preview) ระหว่างอัปโหลด --}}
                  <div class="table table-striped files" id="previews">
                    <div id="template" class="row mt-2">
                      <div class="col-auto">
                          <span class="preview"><img src="data:," alt="" data-dz-thumbnail /></span>
                      </div>
                      <div class="col d-flex align-items-center">
                          <p class="mb-0">
                            <span class="lead" data-dz-name></span>
                            (<span data-dz-size></span>)
                          </p>
                          <strong class="error text-danger" data-dz-errormessage></strong>
                      </div>
                      <div class="col-4 d-flex align-items-center">
                          <div class="progress progress-striped active w-100" role="progressbar" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0">
                            <div class="progress-bar progress-bar-success" style="width:0%;" data-dz-uploadprogress></div>
                          </div>
                      </div>
                      <div class="col-auto d-flex align-items-center">
                        <div class="btn-group">
                          <button class="btn btn-primary start">
                            <i class="fas fa-upload"></i>
                            <span>Start</span>
                          </button>
                          <button data-dz-remove class="btn btn-warning cancel">
                            <i class="fas fa-times-circle"></i>
                            <span>Cancel</span>
                          </button>
                          <button data-dz-remove class="btn btn-danger delete">
                            <i class="fas fa-trash"></i>
                            <span>Delete</span>
                          </button>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>              
              </div>
              <!-- /.card -->
            </div>
          </div>
          <a href="/backend/editproduct/{{ $item->id }}" class="btn btn-success">กลับ</a>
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
@include('backend.layouts._global.js_dropzone')

{{-- สคริปต์ตั้งค่า DropzoneJS ส่งไฟล์และพารามิเตอร์ product_id/type ไปยัง /backend/product_upload_img --}}
<script>

  var product_id = "<?php echo $item->id; ?>";
  
  var type = "<?php echo $type; ?>";
  
  $( document ).ready(function() {
    // DropzoneJS Demo Code Start
    Dropzone.autoDiscover = false

    // Get the template HTML and remove it from the doumenthe template HTML and remove it from the doument
    var previewNode = document.querySelector("#template")
    previewNode.id = ""
    var previewTemplate = previewNode.parentNode.innerHTML
    previewNode.parentNode.removeChild(previewNode)

    var myDropzone = new Dropzone(document.body, { // Make the whole body a dropzone
      url: "/backend/product_upload_img", // Set the url
      params: {'id':product_id,'type':type},
      thumbnailWidth: 80,
      thumbnailHeight: 80,
      parallelUploads: 20,
      previewTemplate: previewTemplate,
      autoQueue: false, // Make sure the files aren't queued until manually added
      previewsContainer: "#previews", // Define the container to display the previews
      clickable: ".fileinput-button" // Define the element that should be used as click trigger to select files.
      
    })

    myDropzone.on("addedfile", function(file) {
      // Hookup the start button
      file.previewElement.querySelector(".start").onclick = function() { myDropzone.enqueueFile(file) }
    })

    // Update the total progress bar
    myDropzone.on("totaluploadprogress", function(progress) {
      document.querySelector("#total-progress .progress-bar").style.width = progress + "%"
    })

    myDropzone.on("sending", function(file,xhr, formData) {

      //$("#form_dropzone").append("filename", "test.jpg");
      // file.myCustomName = file.name;
      // console.log(file.myCustomName);
      formData.append("_token", document.head.querySelector('meta[name="csrf-token"]').content);
      
      // // Show the total progress bar when upload starts
      // document.querySelector("#total-progress").style.opacity = "1"
      // // And disable the start button
      // file.previewElement.querySelector(".start").setAttribute("disabled", "disabled")
    })

    // Hide the total progress bar when nothing's uploading anymore
    myDropzone.on("queuecomplete", function(progress) {
      document.querySelector("#total-progress").style.opacity = "0"
    })

    // Setup the buttons for all transfers
    // The "add files" button doesn't need to be setup because the config
    // `clickable` has already been specified.
    document.querySelector("#actions .start").onclick = function() {
    
      myDropzone.enqueueFiles(myDropzone.getFilesWithStatus(Dropzone.ADDED))
    }
    document.querySelector("#actions .cancel").onclick = function() {
      myDropzone.removeAllFiles(true)
    }
    // DropzoneJS Demo Code End
  });
</script>

@endsection