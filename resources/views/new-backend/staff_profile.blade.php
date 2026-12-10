@extends('new-backend.layouts.app')

@section('title', 'โปรไฟล์ผู้ดูแลระบบ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">โปรไฟล์ & ความปลอดภัยบัญชี</h1>
      <p class="nb-page-sub">จัดการข้อมูลส่วนตัวผู้ดูแลระบบและเปลี่ยนรหัสผ่านด้วยรหัสผ่านปัจจุบัน</p>
    </div>
    <div class="nb-head-tools">
      @if((int) $staff->user_type === 8)
        <span class="nb-badge nb-badge-forest">Role 8 · Programmer</span>
      @else
        <span class="nb-badge nb-badge-amber">Role 4 · Master</span>
      @endif
      <a href="/new-backend/dashboard" class="nb-btn">กลับหน้าภาพรวม</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>บันทึกสำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif

  @if($errors->any())
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-danger);background:var(--status-danger-bg);color:#B91C1C;padding:14px 18px;">
      <strong>กรุณาตรวจสอบข้อมูล:</strong>
      <ul style="margin:6px 0 0;padding-left:18px;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลโปรไฟล์ผู้ดูแลระบบ</h2>
      <form method="POST" action="/new-backend/staff-profile">
        @csrf
        @method('PUT')

        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="email">อีเมล (ไม่สามารถแก้ไขได้)</label>
            <input type="email" id="email" value="{{ $staff->email }}" disabled>
          </div>

          <div class="nb-field nb-form-full">
            <label for="username">ชื่อผู้ใช้ (Username)</label>
            <input type="text" id="username" name="username" value="{{ old('username', $staff->username) }}" required>
          </div>

          <div class="nb-field">
            <label for="prefix">คำนำหน้า</label>
            <input type="text" id="prefix" name="prefix" value="{{ old('prefix', $staff->prefix) }}">
          </div>

          <div class="nb-field">
            <label for="phone">เบอร์โทรศัพท์</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $staff->phone) }}">
          </div>

          <div class="nb-field">
            <label for="firstname">ชื่อ</label>
            <input type="text" id="firstname" name="firstname" value="{{ old('firstname', $staff->firstname) }}">
          </div>

          <div class="nb-field">
            <label for="surname">นามสกุล</label>
            <input type="text" id="surname" name="surname" value="{{ old('surname', $staff->surname) }}">
          </div>
        </div>

        <div style="margin-top:16px;display:flex;justify-content:flex-end;">
          <button type="submit" class="nb-btn nb-btn-forest">บันทึกข้อมูลโปรไฟล์</button>
        </div>
      </form>
    </div>

    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">เปลี่ยนรหัสผ่าน</h2>
      <form method="POST" action="/new-backend/staff-profile/password">
        @csrf
        @method('PUT')

        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="current_password">รหัสผ่านปัจจุบัน</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password" required>
          </div>

          <div class="nb-field nb-form-full">
            <label for="password">รหัสผ่านใหม่ (อย่างน้อย 8 ตัวอักษร)</label>
            <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
          </div>

          <div class="nb-field nb-form-full">
            <label for="password_confirmation">ยืนยันรหัสผ่านใหม่</label>
            <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
          </div>
        </div>

        <div style="margin-top:16px;display:flex;justify-content:flex-end;">
          <button type="submit" class="nb-btn nb-btn-primary">เปลี่ยนรหัสผ่าน</button>
        </div>
      </form>
    </div>
  </div>
@endsection
