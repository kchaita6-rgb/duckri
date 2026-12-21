{{--
  ไฟล์: resources/views/backend/system/add_article.blade.php
  หน้าที่: หน้าสร้างบทความใหม่ด้วย Canvas Editor (โหมด create) รองรับภาษาไทย/อังกฤษ
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs, backend.system._canvas_editor
  Route ที่ส่งฟอร์ม: POST /backend/store_article
--}}
@extends('backend.layouts.dashboard')
@section('content')

<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">เพิ่มบทความใหม่</h1>
    <p class="dr-page-sub">ออกแบบบทความด้วยระบบ Canvas ลากวางข้อความ รูปภาพ วีดีโอ และตาราง พร้อมตัวเลือกรองรับภาษาอังกฤษ</p>
  </div>
  <div class="dr-head-actions">
    <a href="/backend/list_article" class="dr-btn">
      <span class="material-symbols-outlined" style="font-size:17px;">arrow_back</span>
      <span>กลับรายการบทความ</span>
    </a>
  </div>
</div>

@include('backend.system._tabs')

<div class="content">
  <div class="container-fluid">
    <form action="/backend/store_article" method="post" enctype="multipart/form-data">
      @csrf
      @include('backend.system._canvas_editor', ['mode' => 'create', 'article' => null])
    </form>
  </div>
</div>

@endsection
