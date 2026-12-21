{{--
  ไฟล์: resources/views/backend/system/contacts_create.blade.php
  หน้าที่: หน้าฟอร์มเพิ่มข้อมูลผู้ติดต่อ B2B ใหม่
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่ส่งฟอร์ม: POST route('contacts.store')
--}}
@extends('backend.layouts.dashboard')

@section('title', 'เพิ่มข้อมูลติดต่อ (Contacts) — DuckRiders')

@section('content')
  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">เพิ่มข้อมูลติดต่อ (Create Contact)</h1>
      <p class="dr-page-sub">เพิ่มรายชื่อผู้ติดต่อและข้อมูลสำหรับระบบสื่อสาร B2B</p>
    </div>
    <div class="dr-head-actions">
      <a href="/backend/contacts" class="dr-btn">กลับหน้ารายการ</a>
    </div>
  </div>

  @include('backend.system._tabs')

  @if($errors->any())
    <div class="alert alert-danger" style="border-radius:10px;">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      {{-- ฟอร์มกรอกชื่อ อีเมล และเบอร์โทรผู้ติดต่อใหม่ --}}
      <form action="{{ route('contacts.store') }}" method="POST">
        @csrf
        <div class="row">
          <div class="col-md-6">
            <div class="form-group">
              <label for="name">ชื่อผู้ติดต่อ <span class="text-danger">*</span></label>
              <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="email">E-mail <span class="text-danger">*</span></label>
              <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
          </div>
          <div class="col-md-6">
            <div class="form-group">
              <label for="phone">เบอร์โทร <span class="text-danger">*</span></label>
              <input type="text" id="phone" name="phone" class="form-control" value="{{ old('phone') }}" required>
            </div>
          </div>
        </div>
        <div class="mt-3" style="display:flex;gap:8px;">
          <button type="submit" class="dr-btn dr-btn-primary">บันทึกข้อมูล</button>
          <a href="/backend/contacts" class="dr-btn">ยกเลิก</a>
        </div>
      </form>
    </div>
  </div>
@endsection
