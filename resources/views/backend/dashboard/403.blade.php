{{--
  ไฟล์: resources/views/backend/dashboard/403.blade.php
  หน้าที่: หน้าแจ้งเตือนไม่มีสิทธิ์เข้าถึงเมนูหรือหน้านี้ (HTTP 403) ในระบบหลังบ้าน
  Layout: backend.layouts.dashboard
  ตัวแปรที่รับเข้ามา: $roleLabel, $role (ระดับสิทธิ์ของผู้ใช้งานปัจจุบัน)
  ปุ่มนำทางกลับ: /backend/dashboard, /backend/staff_profile
--}}
@extends('backend.layouts.dashboard')

@section('title', 'ไม่มีสิทธิ์เข้าถึง (403) — DuckRiders')

@section('content')
  {{-- กล่องแสดงข้อความแจ้งเตือนไม่มีสิทธิ์และปุ่มนำทางกลับ --}}
  <div class="card" style="max-width:640px;margin:48px auto;padding:32px;text-align:center;">
    <div style="width:64px;height:64px;border-radius:16px;background:#FFDAD6;color:#BA1A1A;display:inline-flex;align-items:center;justify-content:center;margin:0 auto 18px;">
      <span class="material-symbols-outlined" style="font-size:34px;">gpp_maybe</span>
    </div>
    <h1 style="font-size:22px;font-weight:800;margin-bottom:8px;color:var(--dr-ink);">ไม่มีสิทธิ์เข้าถึงเมนูหรือหน้านี้ (403)</h1>
    <p style="color:var(--dr-ink-muted);margin-bottom:20px;">
      บัญชีของคุณมีระดับสิทธิ์ <span class="dr-pill dr-pill-neutral">{{ $roleLabel ?? ($role ?? 'STAFF') }}</span>
      ซึ่งไม่ได้รับอนุญาตให้เข้าถึงส่วนนี้ หากต้องการสิทธิ์เพิ่มเติมกรุณาติดต่อผู้ดูแลระบบ (Master Admin)
    </p>
    <div style="display:flex;gap:10px;justify-content:center;flex-wrap:wrap;">
      <a href="/backend/dashboard" class="dr-btn dr-btn-primary">กลับหน้าหลัก Dashboard</a>
      <a href="/backend/staff_profile" class="dr-btn">ดูโปรไฟล์และสิทธิ์ของฉัน</a>
    </div>
  </div>
@endsection
