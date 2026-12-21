{{--
  ไฟล์: resources/views/backend/system/edit_article.blade.php
  หน้าที่: หน้าแก้ไขบทความด้วย Canvas Editor (โหมด edit) พร้อมปุ่มเปิดดูบทความจริง (/blog/{id})
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs, backend.system._canvas_editor
  Route ที่ส่งฟอร์ม: POST /backend/update_article
  ตัวแปรที่รับเข้ามา: $item
--}}
@extends('backend.layouts.dashboard')
@section('content')

<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">แก้ไขบทความ #{{ $item->id }}</h1>
    <p class="dr-page-sub">{{ $item->title }}</p>
  </div>
  <div class="dr-head-actions">
    <a href="/blog/{{ $item->id }}" target="_blank" rel="noopener noreferrer" class="dr-btn">
      <span class="material-symbols-outlined" style="font-size:17px;">open_in_new</span>
      <span>ดูหน้าบทความจริง</span>
    </a>
    <a href="/backend/list_article" class="dr-btn">
      <span class="material-symbols-outlined" style="font-size:17px;">arrow_back</span>
      <span>กลับรายการบทความ</span>
    </a>
  </div>
</div>

@include('backend.system._tabs')

<div class="content">
  <div class="container-fluid">
    <form action="/backend/update_article" method="post" enctype="multipart/form-data">
      @csrf
      <input type="hidden" name="id" value="{{ $item->id }}">
      @include('backend.system._canvas_editor', ['mode' => 'edit', 'article' => $item])
    </form>
  </div>
</div>

@endsection
