
@extends('backend.layouts.dashboard') 
@section('content')

<!-- summernote -->
<link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.min.css')  }}">

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">ลายละเอียดใบเสนอราคา</h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="/backend/dashboard">Home</a></li>          
          <li class="breadcrumb-item"><a href="/backend/list_quotation">Quatation</a></li>
          <li class="breadcrumb-item active">ลายละเอียดใบเสนอราคา</li>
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
            <h3 class="card-title">Quatation View</h3>
          </div>
          <!-- /.card-header -->
          <!-- form start -->
          

            <div class="card-body">                     
              <h3 class="my-3">Quatation ID : {{ $item->id }} / {{ $item->created_at }}</h3>
              <hr>
              <div class="row">
                <strong class="mr-2">ID ผู้ขอ : </strong>          
                <p class="">             
                  @if($item->user_id != 0)     
                  {{ '#'.sprintf("%05d", $item->user_id) }}
                  @else
                  ไม่พบ
                  @endif
                </p>
              </div>
              <div class="row">
                <strong class="mr-2">ชื่อผู้ขอ : </strong>          
                <p class="">                 
                  {{ $item->name }}
                </p>
              </div>
              <div class="row">
                <strong class="mr-2">Email : </strong>          
                <p> {{ $item->email }}</p>
              </div>
              <div class="row">
                <strong class="mr-2">เบอร์โทร : </strong>          
                <p> {{ $item->phone }}</p>
              </div>
              <div class="row">
                <strong class="mr-2">สถานะ : </strong>          
                @if($item->status == 0)                
                <span class="badge bg-warning"> รอดำเนินการ </span>
                @elseif($item->status == 1)
                <span class="badge bg-success"> สำเร็จ จัดส่งแล้ว </span>
                @elseif($item->status == 2)
                <span class="badge bg-danger"> ยกเลิก </span>
                @endif
              </div><br>
              <div class="row">
                <strong class="mr-2">solution ที่ขอ : </strong>          
                <p> <a href="/backend/viewmachine/{{ $item->solution_id }}" target="bank">{{ $item->solution_name }}</a> </p>                
              </div>
              <div class="row">
                <strong class="mr-2">อีพเดตล่าสุด : </strong>          
                <p> {{ $item->updated_at }}  </p>
              </div>
              <hr>  
              <div class="row">
                <strong class="mr-2">หมายเหตุจาก ลูกค้า : </strong>          
                <p> {{ $item->detail }} </p>
                
              </div>                  
            </div>
            <!-- /.card-body -->
            
            <div class="card-footer">
              <a href="/backend/list_quotation" class="btn btn-danger">ย้อนกลับ</a>
            </div>
          
        </div>
        <!-- /.card --> 
      </div>
      <!-- /.col -->
    </div>
    <!-- /.row -->
    
  </div>
  <!-- /.container-fluid -->
</div>


<!-- /.modal -->
@if(isset($item->img))
<div class="modal fade" id="image_model">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h4 class="modal-title">{{ $item->title }} </h4>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="col-md-12">
          <div class="card">
            <div class="card-body">
              <img src="/backend/img/blogs/blog_{{ $item->id }}/{{ $item->img }}" class="product-image" alt="{{ $item->img }}">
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
@endif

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