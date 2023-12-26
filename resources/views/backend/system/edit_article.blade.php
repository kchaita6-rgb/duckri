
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
          <li class="breadcrumb-item active">แก้ไขบทความ</li>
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
          <form action="/backend/update_article" method="post">
            @csrf
            <input type="hidden" value="{{ $item->id }}" name="id">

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
              <div class="form-group col-9">
                <label for="exampleInputEmail1">Title</label>
                <input type="text" class="form-control" value="{{ $item->title }}" name="title" placeholder="กรุณาใส่ชื่อ">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">Description SEO</label>
                <input type="text" class="form-control" value="{{ $item->description }}" name="description" placeholder="บทความสำหรับ SEO">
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
                      <textarea id="summernote" name="content">{{ $item->content }}</textarea>
                    </div>                    
                  </div>
                </div>
                <!-- /.col-->
              </div>
              <!-- radio -->
              <div class="form-group">
                <label for="exampleInputEmail1">สถานะ</label>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input" type="radio" id="customRadio1" 
                  value="1" name="status" checked>
                  <label for="customRadio1" class="custom-control-label">ปกติ</label>
                </div>
                <div class="custom-control custom-radio">
                  <input class="custom-control-input custom-control-input-danger" type="radio" id="customRadio2" 
                  value="0" name="status">
                  <label for="customRadio2" class="custom-control-label">ระงับการใช้</label>
                </div>                
              </div>
              
              <a href="/backend/add_img_article/{{ $item->id }}">อัพโหลดรูปสินค้า</a>
              <hr>
              <!-- img -->
              <div class="form-group">      
                <label>รูปภาพ specification</label>                        
                <div class="">                  
                  <div>
                    <strong>automation.png</strong>
                    <img data-toggle="modal" data-target="#image_model" width="200px" height="150px" 
                    style="border: groove ;"
                    src="/backend/img/blogs/blog_{{ $item->id }}/{{ $item->img }}" alt="Product Image">
                    <a href="/backend/delete_article_img?id={{ $item->id }}" class="btn btn-outline-danger"><i class="fa-regular fa-trash-can"></i></a>           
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