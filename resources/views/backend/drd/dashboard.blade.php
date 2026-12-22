{{--
  ไฟล์: resources/views/backend/drd/dashboard.blade.php
  หน้าที่: หน้าโฮสต์สำหรับระบบ SPA ปฏิบัติการ DuckRiders (DRD Executive & Operations) เช่น ภาพรวม โปรเจกต์ งาน สต๊อก ยอดขาย KPI และ Admin
  Layout: backend.layouts.dashboard
  Partial ที่โหลด: backend.drd.styles (CSS) และ backend.drd.scripts (JS SPA ทั้งหมด)
  หมายเหตุ: ตั้งค่า window.__DRD_SPA_SEARCH__ = true เพื่อปิด handler Ctrl+K ซ้ำซ้อนจาก layout หลัก
--}}
@extends('backend.layouts.dashboard')

@section('title', 'ภาพรวมระบบ (Executive & Operations) — DuckRiders')

@push('styles')
  @include('backend.drd.styles')
@endpush

@section('content')
  <script>window.__DRD_SPA_SEARCH__ = true;</script>
  <h1 id="pageTitle" class="sr-only">ภาพรวมระบบ (Executive &amp; Operations)</h1>
  <section id="content" class="drd-content" aria-live="polite">
    <div class="loading">กำลังโหลดข้อมูลระบบปฏิบัติการ...</div>
  </section>
  <div id="modalRoot"></div>
  <div id="toastRoot" class="toast-root"></div>
@endsection

@push('scripts')
  @include('backend.drd.schedule_module')
  @include('backend.drd.scripts')
@endpush
