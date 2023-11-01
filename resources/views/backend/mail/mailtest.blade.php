
@extends('backend.layouts.dashboard') 
@section('content')
<!-- summernote -->
<link rel="stylesheet" href="{{ asset('backend/plugins/summernote/summernote-bs4.min.css')  }}">

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      <div class="col-sm-6">
        <h1 class="m-0">E-mail <small>(Manual)</small></h1>
      </div><!-- /.col -->
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="dashboard">Home</a></li>          
          <li class="breadcrumb-item active">E-mail</li>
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
        @if("" != session()->get('red_status'))
        
        <div class="alert alert-success">
          <h5><i class="fa-solid fa-circle-check "></i> บันทึก:</h5>
          {!! session()->get('red_status') !!}
        </div>
        @enderror    
        @if("" != session()->get('red_fail'))
        
        <div class="alert alert-danger">
          <h5><i class="fa-solid fa-triangle-exclamation"></i> หมายเหตุ:</h5>
          {!! session()->get('red_fail') !!}
        </div>
        @enderror  
        
        <div class="card">
          <div class="card-header">
            <h3 class="card-title">ผู้ส่ง noreply@duckriders.co.th</h3>
          </div>
          <!-- /.card-header -->
          <div class="card-body">    
            <form action="/backend/sendmail" method="get">
              @csrf        
              <div class="form-group col-9">
                <label for="exampleInputEmail1">Subject</label>
                <input type="text" class="form-control" value="" name="subject" placeholder="เรื่อง">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">ผู้รับ <code>(ใส่ได้ 1 e-mail)</code></label>
                <input type="text" class="form-control" value="" name="tomail" placeholder="example@gmail.com">
              </div>
              <div class="form-group col-9">
                <label for="exampleInputEmail1">หัวเรื่อง <code>Header</code></label>
                <input type="text" class="form-control" value="" name="title" placeholder="Hi Customer">
              </div>
              
              {{-- <div class="row">
                <div class="col-md-12">
                  <div class="card card-outline card-info">
                    <div class="card-header">
                      <h3 class="card-title">
                        บทความ
                      </h3>
                    </div>                
                    <div class="card-body">
                      <textarea id="summernote" name="body">
                        Place <em>some</em> <u>text</u> <strong>here</strong>
                      </textarea>
                    </div>                    
                  </div>
                </div>            
              </div> --}}

              <div class="row">
                <div class="col-sm-6">
                  <!-- textarea -->
                  <div class="form-group">
                    <label>Body</label>
                    <textarea class="form-control" rows="3" placeholder="Enter ..."></textarea>
                  </div>
                </div>              
              </div>

              <div class="row">
                <button type="submit" class="btn btn-primary m-2">
                  <i class="fa-solid fa-magnifying-glass"></i> ส่ง
                </button>                
              </div>  
            </form>
            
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
<!-- /.content -->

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