
{{--
  ไฟล์: resources/views/backend/dashboard/404.blade.php
  หน้าที่: หน้าแจ้งเตือนไม่พบหน้าที่ร้องขอ (HTTP 404) สำหรับระบบหลังบ้าน
  Layout: backend.layouts.error404
--}}
@extends('backend.layouts.error404') 
@section('content')

<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
    <div class="row mb-2">
      </div><!-- /.col -->
    </div><!-- /.row -->
  </div><!-- /.container-fluid -->
</div>
<!-- /.content-header -->
{{-- เนื้อหาหลักแสดงรหัส 404 และลิงก์กลับหน้าแรก --}}
<div class="error-page">
  <h2 class="headline text-warning"> 404</h2>

  <div class="error-content">
    <h3><i class="fas fa-exclamation-triangle text-warning"></i> Oops! Page not found.</h3>

    <p>
      We could not find the page you were looking for.
      Meanwhile, you may <a href="/">return to homepage</a>
    </p>

  </div>
  <!-- /.error-content -->
</div>
<!-- /.error-page -->
</div>
<!-- /.content -->

<!-- jQuery -->
<script src="{{ asset('backend/plugins/jquery/jquery.min.js')  }}"></script>

@endsection