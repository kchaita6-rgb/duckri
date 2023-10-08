
@extends('backend.layouts.dashboard') 
@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">Solution <strong>เครื่องจักร : {{ $name }}</strong></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listmachine">รายการ solution</a></li>
          <li class="breadcrumb-item active">{{ $name }}</li>
        </ol>
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->

<!-- Main content -->
<section class="content">

  <!-- Default box -->
  <div class="card card-solid">
    <div class="card-body">
      <div class="row">
        <div class="col-12 col-sm-6">
          <h3 class="d-inline-block d-sm-none">{{ $name }}</h3>
          <div class="col-12">
            <img data-toggle="modal" data-target="#image_model_1" src="/backend/img/solutions/solution1.jpg" 
            class="product-image" alt="{{ $name }}">
          </div>
          <div class="col-12 product-image-thumbs">
            
            <div class="product-image-thumb active">
              <img data-toggle="modal" data-target="#image_model_3" 
              src="/backend/img/solutions/solution3.jpg" alt="Product Image"></div>                
          </div>
        </div>
        <div class="col-12 col-sm-6">
          <h3 class="my-3">{{ $name }}</h3>
          

          <hr>                    
          <div class="row">
            <strong class="mr-2">สถานะ : </strong>                  
            <span class="badge bg-success"> มีสินค้า </span>            
          </div>
          <hr>
          <div class="row">
            <strong class="mr-2">เกี่ยวกับสินค้านี้ : </strong>          
            <p> N/A  </p>
          </div>
          <div class="bg-gray py-2 px-3 mt-4">
            <h2 class="mb-0">
             {{ number_format(25000,2) }} บาท
            </h2>
            <h4 class="mt-0">
              <small>รวม Tax: {{ number_format(25000 * 1.07, 2) }} </small>
            </h4>
          </div>

        </div>
      </div>
      <div class="row mt-4">
        <nav class="w-100">
          <div class="nav nav-tabs" id="product-tab" role="tablist">
            <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="true">Description</a>            
          </div>
        </nav>
        <div class="tab-content p-3" id="nav-tabContent">
          <div class="tab-pane fade show active" id="product-desc" role="tabpanel" aria-labelledby="product-desc-tab"> 
            High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง 
            เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ 
            แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้
          </div>          
          <a href="#" onclick="topFunction()">Go to Top</a>
        </div>
      </div>
    </div>
    <!-- /.card-body -->
  </div>
  <!-- /.card -->

</section>
<!-- /.content -->


<div class="modal fade" id="image_model_1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/solutions/solution1.jpg" class="product-image" alt="{{ $name }}">
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- ./col -->
      </div>
      <div class="modal-footer justify-content-between text-right">        
        <div></div>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->
<div class="modal fade" id="image_model_3">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/solutions/solution3.jpg" class="product-image" alt="{{ $name }}">
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
        <!-- ./col -->
      </div>
      <div class="modal-footer justify-content-between text-right">        
        <div></div>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
      </div>
    </div>
    <!-- /.modal-content -->
  </div>
  <!-- /.modal-dialog -->
</div>
<!-- /.modal -->


<style>
  img{
      max-width:500px;
      max-height:550px;
  }
</style>
<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

<script>
  function topFunction() {
    document.body.scrollTop = 0;
    document.documentElement.scrollTop = 0;
  }
  $( document ).ready(function() {

  });
</script>

@endsection