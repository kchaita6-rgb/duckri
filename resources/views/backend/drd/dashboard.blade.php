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
  @include('backend.drd.scripts')
@endpush
