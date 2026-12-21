
{{--
  ไฟล์: resources/views/backend/goods/view_product.blade.php
  หน้าที่: หน้ารายละเอียดสินค้า แสดงแกลเลอรีรูปภาพ แบรนด์ ประเภท หมวดหมู่ ราคา(ก่อน/หลังลดและรวม VAT 7%) Description และ Specification
  Layout: backend.layouts.dashboard
  ตัวแปรที่รับเข้ามา: $item, $images, $specs
--}}
@extends('backend.layouts.dashboard') 
@section('content')
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">สินค้า <strong>รหัส : {{ $item->model_name }}</strong></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/listproduct">รายการสินค้า</a></li>
          <li class="breadcrumb-item active">{{ $item->model_name }}</li>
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
      {{-- ส่วนบน: แกลเลอรีรูปสินค้า (คลิกเปิด Modal) และรายละเอียดหลัก/ราคา --}}
      <div class="row">
        <div class="col-12 col-sm-6">
          <h3 class="d-inline-block d-sm-none">{{ $item->name }}</h3>
          <div class="col-12">
            <img data-toggle="modal" data-target="#image_model_1" 
            src="/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $images[0]->name }}" 
            class="product-image" alt="{{ $item->model_name }}">
          </div>
          <div class="col-12 product-image-thumbs">            
            @foreach($images as $key => $img)
            <div class="product-image-thumb active">
              <img data-toggle="modal" data-target="#image_model_{{ $key + 1 }}" 
              src="/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $img->name }}" alt="Product Image"></div>    
            @endforeach
            
          </div>
        </div>
        <div class="col-12 col-sm-6">
          <h3 class="my-3">{{ $item->name }}</h3>
          

          <hr>
          <div class="row">
            <strong class="mr-2">Brands : </strong>          
            <p class="">                 
              {{ $item->brand_name }}
            </p>
          </div>
          <div class="row">
            <strong class="mr-2">จำนวนต่อหน่วย : </strong>          
            <p> {{ $item->amount_units }}</p>
          </div>
          <div class="row">
            <strong class="mr-2">ประเภท : </strong>          
            <p> {{ $item->type_name }}  </p>
          </div>
          <div class="row">
            <strong class="mr-2">หมวดหมู่ : </strong>          
            <p> {{ $item->category_name }} </p>
            
          </div>
          <div class="row">
            <strong class="mr-2">สถานะ : </strong>    
            @if($item->status == 1)      
            <span class="badge bg-success"> มีสินค้า </span>
            @else
            <span class="badge bg-danger"> สินค้าหมด </span>
            @endif
          </div>
          <hr>
          <div class="row">
            <strong class="mr-2">เกี่ยวกับสินค้านี้ : </strong>          
            <p> {{ $item->about }}  </p>
          </div>
          <div class="bg-gray py-2 px-3 mt-4">
            <h2 class="mb-0">
              <s class=""><small>{{ $item->original_price }}</small></s> <span class="">{{ $item->sale_price }}</span>
            </h2>
            <h4 class="mt-0">
              <small>รวม Tax: {{ $item->sale_price * 1.07 }} </small>
            </h4>
          </div>

        </div>
      </div>
      {{-- ส่วนล่าง: แท็บรายละเอียดสินค้า (HTML จาก Summernote) และแท็บรูป Specification --}}
      <div class="row mt-4">
        <nav class="w-100">
          <div class="nav nav-tabs" id="product-tab" role="tablist">
            <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab" aria-controls="product-desc" aria-selected="true">Description</a>
            <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab" href="#product-comments" role="tab" aria-controls="product-comments" aria-selected="false">Specification</a>            
          </div>
        </nav>
        <div class="tab-content p-3" id="nav-tabContent">
          <div class="tab-pane fade show active" id="product-desc" role="tabpanel" aria-labelledby="product-desc-tab">
            <?php echo $item->description; ?>
          </div>
          <div class="tab-pane fade" id="product-comments" role="tabpanel" aria-labelledby="product-comments-tab"> 
            @foreach($specs as $key => $img)
            <img data-toggle="modal" data-target="#image_spec_model_{{ $key + 1 }}"  
            src="/backend/img/products/product_{{ $item->id }}/product_spec_{{ $item->id }}/{{ $img->name }}" 
            class="img-fluid" alt="Product Image">            
            @endforeach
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

{{-- Modal แสดงรูปภาพสินค้าขนาดใหญ่ --}}
@foreach($images as $key => $img)
<div class="modal fade" id="image_model_{{ $key + 1 }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $item->model_name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/products/product_{{ $item->id }}/product_image_{{ $item->id }}/{{ $img->name }}" 
              class="product-image" alt="{{ $item->model_name }}">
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
@endforeach
{{-- Modal แสดงรูปภาพ Specification ขนาดใหญ่ --}}
@foreach($specs as $key => $img)
<div class="modal fade" id="image_spec_model_{{ $key + 1 }}">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $item->model_name }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/products/product_{{ $item->id }}/product_spec_{{ $item->id }}/{{ $img->name }}" 
              class="product-image" alt="{{ $item->model_name }}">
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
@endforeach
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