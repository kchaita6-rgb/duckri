{{--
  ไฟล์: resources/views/backend/login/login.blade.php
  หน้าที่: หน้าเข้าสู่ระบบผู้ดูแลหลังบ้าน (/backend) แบบ Split Screen (ซ้าย: แบรนด์และจุดเด่น, ขวา: ฟอร์ม Login พร้อมแอนิเมชัน)
  Layout: backend.layouts.login
  Route ที่ส่งฟอร์ม: POST /backend-login (รองรับ AJAX JSON พร้อมแสดงข้อความผิดพลาด/429 Rate Limit)
  สิทธิ์การเข้าถึง: รองรับเฉพาะเจ้าหน้าที่ระดับ Staff / Master / Programmer
--}}
@extends('backend.layouts.login')

@push('styles')
<style>
  :root {
    --surface-canvas: #F8FAF9;
    --surface-card: #FFFFFF;
    --surface-field: #FFFFFF;
    --surface-subtle: #F1F4F2;
    --border-subtle: #D9E2DA;
    --border-strong: #BFC9BD;
    --ink-primary: #111C15;
    --ink-secondary: #2F3F34;
    --ink-muted: #5B6B60;
    --brand-forest: #005F2E;
    --brand-forest-hover: #004520;
    --brand-amber: #E8611A;
    --brand-navy: #005F2E;
    --signal-red: #BA1A1A;
    --signal-red-bg: #FFDAD6;
    --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
    --ease-snap: cubic-bezier(0.34, 1.56, 0.64, 1);
  }

  body.dr-login-body {
    min-height: 100vh;
    margin: 0;
    padding: 0;
    display: block;
    font-family: 'Plus Jakarta Sans', 'Noto Sans Thai', Tahoma, sans-serif;
    color: var(--ink-primary);
    background-color: var(--surface-canvas);
  }

  .dr-split-shell {
    min-height: 100vh;
    width: 100%;
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
  }

  .dr-brand-panel {
    position: relative;
    background-color: #005F2E;
    background-image:
      linear-gradient(to right, rgba(255, 255, 255, 0.055) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(255, 255, 255, 0.055) 1px, transparent 1px),
      radial-gradient(circle at 80% 15%, rgba(136, 216, 154, 0.14), transparent 45%);
    background-size: 48px 48px, 48px 48px, 100% 100%;
    color: #FFFFFF;
    padding: 36px 48px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }

  .dr-panel-top {
    display: flex;
    align-items: center;
    gap: 14px;
  }

  .dr-logo-badge {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(255, 255, 255, 0.14);
    border: 1px solid rgba(255, 255, 255, 0.22);
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 14px;
    color: #FFFFFF;
    letter-spacing: 0.03em;
  }

  .dr-panel-top-text strong {
    display: block;
    font-size: 18px;
    font-weight: 700;
    letter-spacing: -0.01em;
    color: #FFFFFF;
  }

  .dr-panel-top-text small {
    display: block;
    font-size: 11px;
    font-weight: 600;
    letter-spacing: 0.1em;
    color: #A3F5B4;
    text-transform: uppercase;
  }

  .dr-panel-hero {
    max-width: 460px;
    margin: 36px 0;
  }

  .dr-platform-pill {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 6px 14px;
    border-radius: 9999px;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.2);
    font-size: 12.5px;
    font-weight: 600;
    color: #E7FAEC;
    margin-bottom: 18px;
  }

  .dr-platform-dot {
    width: 7px;
    height: 7px;
    border-radius: 9999px;
    background: #88D89A;
  }

  .dr-panel-hero h2 {
    margin: 0 0 28px;
    font-size: 38px;
    font-weight: 800;
    line-height: 1.15;
    letter-spacing: -0.025em;
    color: #FFFFFF;
  }

  .dr-feature-list {
    display: flex;
    flex-direction: column;
    gap: 14px;
  }

  .dr-feature-row {
    display: flex;
    align-items: center;
    gap: 14px;
    font-size: 15px;
    font-weight: 500;
    color: rgba(255, 255, 255, 0.92);
  }

  .dr-feature-icon {
    width: 34px;
    height: 34px;
    border-radius: 9px;
    background: rgba(255, 255, 255, 0.11);
    border: 1px solid rgba(255, 255, 255, 0.18);
    display: grid;
    place-items: center;
    color: #A3F5B4;
    flex-shrink: 0;
  }

  .dr-feature-icon .material-symbols-outlined {
    font-size: 18px;
  }

  .dr-panel-foot {
    padding-top: 20px;
    border-top: 1px solid rgba(255, 255, 255, 0.16);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    color: rgba(255, 255, 255, 0.72);
  }

  .dr-panel-foot .font-mono {
    font-family: 'Source Code Pro', monospace;
    color: #A3F5B4;
  }

  .dr-form-panel {
    background: var(--surface-canvas);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 36px 24px;
  }

  .dr-login-shell {
    width: 100%;
    max-width: 440px;
  }

  .dr-login-card {
    background: var(--surface-card);
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 36px 34px 32px;
  }

  .dr-mobile-brand {
    display: none;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
  }

  .dr-mobile-badge {
    width: 36px;
    height: 36px;
    border-radius: 10px;
    background: #005F2E;
    color: #FFFFFF;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 12px;
  }

  @media (max-width: 960px) {
    .dr-split-shell {
      grid-template-columns: 1fr;
    }
    .dr-brand-panel {
      display: none;
    }
    .dr-mobile-brand {
      display: flex;
    }
  }

  @media (max-width: 480px) {
    .dr-login-card {
      padding: 26px 20px 24px;
      border-radius: 12px;
    }
  }

  .dr-heading {
    font-size: 22px;
    font-weight: 700;
    letter-spacing: -0.02em;
    color: var(--ink-primary);
    margin: 0 0 6px;
  }

  .dr-subheading {
    font-size: 14px;
    color: var(--ink-muted);
    margin: 0 0 24px;
    line-height: 1.5;
  }

  .dr-input-icon {
    position: absolute;
    left: 13px;
    top: 50%;
    transform: translateY(-50%);
    color: var(--ink-muted);
    font-size: 18px;
    pointer-events: none;
  }

  .dr-remember-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-top: 4px;
    margin-bottom: 4px;
    font-size: 13.5px;
    color: var(--ink-secondary);
  }

  .dr-remember-label {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    cursor: pointer;
    font-weight: 500;
    margin: 0;
  }

  .dr-remember-label input[type="checkbox"] {
    width: 16px;
    height: 16px;
    accent-color: #005F2E;
    border-radius: 4px;
    cursor: pointer;
  }

  .dr-security-box {
    margin-top: 22px;
    padding: 14px 16px;
    border-radius: 10px;
    background: var(--surface-subtle);
    border: 1px solid var(--border-subtle);
    display: flex;
    align-items: flex-start;
    gap: 11px;
    font-size: 12.5px;
    line-height: 1.45;
    color: var(--ink-secondary);
  }

  .dr-security-box .material-symbols-outlined {
    font-size: 18px;
    color: #005F2E;
    margin-top: 1px;
    flex-shrink: 0;
  }

  .dr-security-box strong {
    display: block;
    font-size: 13px;
    color: var(--ink-primary);
    margin-bottom: 2px;
  }

  /* Error Banner */
  .dr-alert {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    padding: 12px 14px;
    border-radius: 12px;
    background: var(--signal-red-bg);
    border: 1px solid rgba(217, 45, 32, 0.22);
    color: #912018;
    font-size: 13.5px;
    line-height: 1.45;
    margin-bottom: 20px;
  }

  .dr-alert[hidden] {
    display: none;
  }

  .dr-alert-icon {
    flex-shrink: 0;
    margin-top: 2px;
    color: var(--signal-red);
  }

  /* Form Fields */
  .dr-field {
    margin-bottom: 18px;
  }

  .dr-label {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13.5px;
    font-weight: 600;
    color: var(--ink-primary);
    margin-bottom: 7px;
  }

  .dr-field-box {
    position: relative;
    display: flex;
    align-items: center;
    height: 48px;
    background: var(--surface-field);
    border: 1.5px solid var(--border-subtle);
    border-radius: 12px;
    transition: border-color 180ms ease, background-color 180ms ease, box-shadow 180ms ease;
  }

  .dr-field-box:focus-within {
    background: #FFFFFF;
    border-color: var(--brand-forest);
    box-shadow: 0 0 0 3.5px rgba(2, 82, 28, 0.11);
  }

  .dr-field-box.is-invalid {
    background: #FFFFFF;
    border-color: var(--signal-red);
  }

  .dr-field-box.is-invalid:focus-within {
    box-shadow: 0 0 0 3.5px rgba(217, 45, 32, 0.12);
  }

  .dr-field-box.is-valid {
    border-color: var(--brand-forest);
  }

  .dr-input {
    width: 100%;
    height: 100%;
    padding: 0 44px 0 40px;
    border: 0;
    outline: none;
    background: transparent;
    font-family: inherit;
    font-size: 15px;
    font-weight: 500;
    color: var(--ink-primary);
    border-radius: 10px;
  }

  .dr-input::placeholder {
    color: #96A399;
    font-weight: 400;
  }

  /* Email Valid Checkmark Badge */
  .dr-field-status {
    position: absolute;
    right: 12px;
    top: 50%;
    transform: translateY(-50%) scale(0.5);
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    background: var(--brand-forest);
    color: #FFFFFF;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    pointer-events: none;
    transition: opacity 200ms ease, transform 280ms var(--ease-snap);
  }

  .dr-field-box.is-valid .dr-field-status {
    opacity: 1;
    transform: translateY(-50%) scale(1);
  }

  .dr-check-svg path {
    stroke-dasharray: 20;
    stroke-dashoffset: 20;
    transition: stroke-dashoffset 260ms var(--ease-spring) 70ms;
  }

  .dr-field-box.is-valid .dr-check-svg path {
    stroke-dashoffset: 0;
  }

  /* Email Red Hint Motion */
  .dr-hint-collapse {
    display: grid;
    grid-template-rows: 0fr;
    opacity: 0;
    transform: translateY(-4px);
    transition: grid-template-rows 220ms var(--ease-spring),
                opacity 180ms ease,
                transform 220ms var(--ease-spring);
  }

  .dr-hint-collapse.is-visible {
    grid-template-rows: 1fr;
    opacity: 1;
    transform: translateY(0);
  }

  .dr-hint-inner {
    overflow: hidden;
  }

  .dr-hint-text {
    display: flex;
    align-items: center;
    gap: 6px;
    padding-top: 6px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--signal-red);
  }

  .dr-hint-dot {
    width: 6px;
    height: 6px;
    border-radius: 9999px;
    background: var(--signal-red);
    flex-shrink: 0;
  }

  /* Password Monospace & Dot-to-Letter Cascade Overlay */
  .dr-password-input {
    font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 15px;
    letter-spacing: 0.04em;
  }

  .dr-password-input.is-animating-mask {
    color: transparent !important;
    caret-color: transparent !important;
  }

  .dr-password-input.is-animating-mask::selection {
    background: transparent;
    color: transparent;
  }

  .dr-pw-track {
    position: absolute;
    left: 40px;
    right: 44px;
    top: 0;
    bottom: 0;
    display: flex;
    align-items: center;
    overflow: hidden;
    white-space: pre;
    pointer-events: none;
    font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
    font-size: 15px;
    font-weight: 500;
    letter-spacing: 0.04em;
    color: var(--ink-primary);
    opacity: 0;
  }

  .dr-pw-track.is-active {
    opacity: 1;
  }

  .dr-pw-char {
    display: inline-block;
    min-width: 0.6ch;
    text-align: center;
    transform-origin: center center;
    transition: transform 110ms var(--ease-spring), opacity 90ms ease, color 110ms ease;
  }

  .dr-pw-char.is-dot {
    color: var(--ink-primary);
  }

  .dr-pw-char.is-flipping {
    opacity: 0.15;
    transform: translateY(-4px) scale(0.72);
  }

  .dr-pw-char.is-popping {
    animation: drCharPop 180ms var(--ease-snap) forwards;
  }

  @keyframes drCharPop {
    0% {
      opacity: 0.2;
      transform: translateY(4px) scale(0.76);
    }
    100% {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  /* Eye Toggle Button */
  .dr-eye-btn {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 36px;
    height: 36px;
    border: 0;
    border-radius: 9px;
    background: transparent;
    color: var(--ink-muted);
    display: inline-flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: background-color 150ms ease, color 150ms ease;
  }

  .dr-eye-btn:hover {
    background: rgba(17, 28, 21, 0.06);
    color: var(--ink-primary);
  }

  .dr-eye-btn:focus-visible {
    outline: 2px solid var(--brand-forest);
    outline-offset: 1px;
  }

  .dr-eye-slash {
    stroke-dasharray: 24;
    stroke-dashoffset: 0;
    transition: stroke-dashoffset 220ms var(--ease-spring);
  }

  .dr-eye-btn.is-revealed .dr-eye-slash {
    stroke-dashoffset: 24;
  }

  /* Submit Pill -> Circle -> Spin 1.1s -> Fill & Check */
  .dr-submit-stage {
    margin-top: 24px;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .dr-pill-btn {
    position: relative;
    width: 100%;
    height: 48px;
    padding: 0 24px;
    border: 0;
    border-radius: 10px;
    background: var(--brand-forest);
    color: #FFFFFF;
    font-family: inherit;
    font-size: 15px;
    font-weight: 600;
    letter-spacing: 0.01em;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    overflow: hidden;
    transition:
      width 340ms var(--ease-spring),
      border-radius 240ms ease,
      background-color 260ms ease,
      transform 240ms var(--ease-snap),
      box-shadow 200ms ease;
    box-shadow: 0 6px 16px -6px rgba(0, 95, 46, 0.35);
  }

  .dr-pill-btn:hover:not(:disabled) {
    background: var(--brand-forest-hover);
    transform: translateY(-1px);
  }

  .dr-pill-btn:active:not(:disabled) {
    transform: translateY(0) scale(0.99);
  }

  .dr-pill-btn:focus-visible {
    outline: 2px solid var(--brand-forest);
    outline-offset: 3px;
  }

  .dr-pill-btn:disabled {
    cursor: default;
  }

  .dr-pill-btn.is-circle {
    width: 48px !important;
    border-radius: 9999px !important;
    padding: 0;
    transform: none;
  }

  .dr-pill-btn.is-success {
    width: 48px !important;
    border-radius: 9999px !important;
    padding: 0;
    background: var(--brand-forest);
    box-shadow: 0 8px 20px -4px rgba(0, 95, 46, 0.45);
    animation: drSuccessPulse 360ms var(--ease-snap) forwards;
  }

  @keyframes drSuccessPulse {
    0% { transform: scale(0.94); }
    55% { transform: scale(1.08); }
    100% { transform: scale(1); }
  }

  .dr-pill-btn.is-shake {
    animation: drBtnShake 380ms cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
  }

  @keyframes drBtnShake {
    10%, 90% { transform: translateX(-2px); }
    20%, 80% { transform: translateX(4px); }
    30%, 50%, 70% { transform: translateX(-6px); }
    40%, 60% { transform: translateX(6px); }
  }

  .dr-btn-label {
    white-space: nowrap;
    transition: opacity 150ms ease, transform 180ms ease;
  }

  .dr-pill-btn.is-circle .dr-btn-label,
  .dr-pill-btn.is-success .dr-btn-label {
    opacity: 0;
    transform: scale(0.85);
    pointer-events: none;
  }

  /* Spinner inside Circle */
  .dr-btn-spinner {
    position: absolute;
    width: 22px;
    height: 22px;
    opacity: 0;
    pointer-events: none;
    transition: opacity 160ms ease;
  }

  .dr-pill-btn.is-spinning .dr-btn-spinner {
    opacity: 1;
    animation: drSpin 720ms linear infinite;
  }

  @keyframes drSpin {
    from { transform: rotate(0deg); }
    to { transform: rotate(360deg); }
  }

  /* Success Checkmark inside Filled Circle */
  .dr-btn-check {
    position: absolute;
    width: 22px;
    height: 22px;
    opacity: 0;
    pointer-events: none;
  }

  .dr-pill-btn.is-success .dr-btn-check {
    opacity: 1;
  }

  .dr-btn-check path {
    stroke-dasharray: 26;
    stroke-dashoffset: 26;
    transition: stroke-dashoffset 300ms var(--ease-spring) 60ms;
  }

  .dr-pill-btn.is-success .dr-btn-check path {
    stroke-dashoffset: 0;
  }

  .dr-status-caption {
    min-height: 20px;
    margin-top: 10px;
    font-size: 12.5px;
    font-weight: 500;
    color: var(--brand-forest);
    opacity: 0;
    transform: translateY(-2px);
    transition: opacity 200ms ease, transform 200ms ease;
  }

  .dr-status-caption.is-visible {
    opacity: 1;
    transform: translateY(0);
  }

  /* Reduced Motion Support */
  @media (prefers-reduced-motion: reduce) {
    *, *::before, *::after {
      animation-duration: 0.01ms !important;
      animation-iteration-count: 1 !important;
      transition-duration: 0.01ms !important;
    }
  }
</style>
@endpush

@section('content')
<div class="dr-split-shell">
  {{-- Left Brand & Platform Overview Panel --}}
  <section class="dr-brand-panel" aria-label="DuckRiders Platform Overview">
    <div class="dr-panel-top">
      <div class="dr-logo-badge">DRD</div>
      <div class="dr-panel-top-text">
        <strong>DuckRiders</strong>
        <small>DRD Industrial Console</small>
      </div>
    </div>

    <div class="dr-panel-hero">
      <div class="dr-platform-pill">
        <span class="dr-platform-dot" aria-hidden="true"></span>
        <span>B2B Operations &amp; Engineering Platform</span>
      </div>
      <h2>DRD Control &amp; E-Commerce Hub</h2>

      <div class="dr-feature-list">
        <div class="dr-feature-row">
          <span class="dr-feature-icon"><span class="material-symbols-outlined">precision_manufacturing</span></span>
          <span>จัดการสินค้าและเครื่องจักร</span>
        </div>
        <div class="dr-feature-row">
          <span class="dr-feature-icon"><span class="material-symbols-outlined">receipt_long</span></span>
          <span>ใบเสนอราคาและคำสั่งซื้อ</span>
        </div>
        <div class="dr-feature-row">
          <span class="dr-feature-icon"><span class="material-symbols-outlined">engineering</span></span>
          <span>ควบคุมโปรเจกต์วิศวกรรม</span>
        </div>
        <div class="dr-feature-row">
          <span class="dr-feature-icon"><span class="material-symbols-outlined">inventory_2</span></span>
          <span>คลังอะไหล่และสมาชิก</span>
        </div>
      </div>
    </div>

    <div class="dr-panel-foot">
      <span>© 2026 Duck Riders Development Co., Ltd.</span>
      <span class="font-mono">v4.2</span>
    </div>
  </section>

  {{-- Right Login Form Panel --}}
  <section class="dr-form-panel">
    <div class="dr-login-shell">
      <div class="dr-login-card">
        <div class="dr-mobile-brand">
          <span class="dr-mobile-badge">DRD</span>
          <div>
            <strong style="display:block;font-size:15px;color:#111C15;">DuckRiders</strong>
            <small style="display:block;font-size:11px;color:#5B6B60;">DRD Industrial Console</small>
          </div>
        </div>

        <h1 class="dr-heading">เข้าสู่ระบบผู้ดูแล (/backend)</h1>
        <p class="dr-subheading">Duck Riders Development Co., Ltd.</p>

        <div id="drAlertBox" class="dr-alert" role="alert" @if(!session('login_err') && !$errors->any()) hidden @endif>
          <svg class="dr-alert-icon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <circle cx="12" cy="12" r="10"></circle>
            <line x1="12" y1="8" x2="12" y2="12"></line>
            <line x1="12" y1="16" x2="12.01" y2="16"></line>
          </svg>
          <div id="drAlertMessage">
            @if(session('login_err'))
              {{ session('login_err') }}
            @elseif($errors->any())
              {{ $errors->first() }}
            @endif
          </div>
        </div>

        {{-- ฟอร์มเข้าสู่ระบบผู้ดูแล (ส่งข้อมูลแบบ AJAX ไปที่ POST /backend-login) --}}
        <form id="drLoginForm" action="/backend-login" method="post" novalidate>
          @csrf

          {{-- Username / Email Field --}}
          <div class="dr-field">
            <label class="dr-label" for="drEmailInput">Username หรือ Email</label>
            <div id="drEmailBox" class="dr-field-box @error('login') is-invalid @enderror @error('email') is-invalid @enderror">
              <span class="material-symbols-outlined dr-input-icon" aria-hidden="true">person</span>
              <input
                type="text"
                id="drEmailInput"
                name="login"
                class="dr-input"
                placeholder="username หรือ admin@duckriders.co.th"
                value="{{ old('login', old('email')) }}"
                autocomplete="username"
                required
                autofocus
                aria-describedby="drEmailHint"
              >
              <span class="dr-field-status" aria-hidden="true">
                <svg class="dr-check-svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                  <path d="M5 13l4 4L19 7"></path>
                </svg>
              </span>
            </div>
            <div id="drEmailHintCollapse" class="dr-hint-collapse" aria-live="polite">
              <div class="dr-hint-inner">
                <div id="drEmailHint" class="dr-hint-text">
                  <span class="dr-hint-dot" aria-hidden="true"></span>
                  <span>กรุณากรอก Username (อย่างน้อย 3 ตัวอักษร) หรือ Email ให้ถูกต้อง</span>
                </div>
              </div>
            </div>
          </div>

          {{-- Password Field --}}
          <div class="dr-field">
            <label class="dr-label" for="drPasswordInput">รหัสผ่าน</label>
            <div id="drPasswordBox" class="dr-field-box @error('password') is-invalid @enderror">
              <span class="material-symbols-outlined dr-input-icon" aria-hidden="true">lock</span>
              <input
                type="password"
                id="drPasswordInput"
                name="password"
                class="dr-input dr-password-input"
                placeholder="••••••••••••"
                autocomplete="current-password"
                required
              >
              <div id="drPasswordTrack" class="dr-pw-track" aria-hidden="true"></div>
              <button
                type="button"
                id="drEyeToggle"
                class="dr-eye-btn"
                aria-label="แสดงรหัสผ่าน"
                aria-pressed="false"
              >
                <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                  <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7-10-7-10-7Z"></path>
                  <circle cx="12" cy="12" r="3"></circle>
                  <line class="dr-eye-slash" x1="3" y1="3" x2="21" y2="21"></line>
                </svg>
              </button>
            </div>
          </div>

          <div class="dr-remember-row">
            <label class="dr-remember-label">
              <input type="checkbox" name="remember" value="1">
              <span>จดจำการเข้าสู่ระบบ</span>
            </label>
          </div>

          {{-- Pill-to-Circle-to-Check Submit Button --}}
          <div class="dr-submit-stage">
            <button type="submit" id="drSubmitBtn" class="dr-pill-btn">
              <span class="dr-btn-label">เข้าสู่ระบบผู้ดูแล <span class="material-symbols-outlined" style="font-size:18px;vertical-align:-4px;">arrow_forward</span></span>
              <svg class="dr-btn-spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                <circle cx="12" cy="12" r="9" stroke="rgba(255,255,255,0.25)" stroke-width="2.5"></circle>
                <path d="M21 12a9 9 0 0 0-9-9" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"></path>
              </svg>
              <svg class="dr-btn-check" viewBox="0 0 24 24" fill="none" stroke="#FFFFFF" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M5 13l4 4L19 7"></path>
              </svg>
            </button>
            <div id="drStatusCaption" class="dr-status-caption" aria-live="polite"></div>
          </div>
        </form>

        <div class="dr-security-box">
          <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
          <div>
            <strong>การเข้าถึงเฉพาะเจ้าหน้าที่ที่ได้รับอนุญาต</strong>
            <span>รองรับสิทธิ์การใช้งานสำหรับระดับ Staff / Master / Programmer เท่านั้น</span>
          </div>
        </div>
      </div>
    </div>
  </section>
</div>
@endsection

{{-- สคริปต์หน้า Login: (1) ตรวจสอบรูปแบบ Username/Email แบบเรียลไทม์ (2) แอนิเมชันเปิด/ปิดรหัสผ่าน (3) ส่งฟอร์ม AJAX พร้อมแอนิเมชันปุ่ม --}}
@push('scripts')
<script>
(function () {
  const form = document.getElementById('drLoginForm');
  const emailInput = document.getElementById('drEmailInput');
  const emailBox = document.getElementById('drEmailBox');
  const emailHintCollapse = document.getElementById('drEmailHintCollapse');

  const passwordInput = document.getElementById('drPasswordInput');
  const passwordBox = document.getElementById('drPasswordBox');
  const passwordTrack = document.getElementById('drPasswordTrack');
  const eyeToggle = document.getElementById('drEyeToggle');

  const submitBtn = document.getElementById('drSubmitBtn');
  const statusCaption = document.getElementById('drStatusCaption');
  const alertBox = document.getElementById('drAlertBox');
  const alertMessage = document.getElementById('drAlertMessage');

  const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
  const USERNAME_RE = /^[a-zA-Z0-9._-]{3,50}$/;
  const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  function showAlert(msg) {
    alertMessage.textContent = msg;
    alertBox.hidden = false;
  }

  function hideAlert() {
    alertBox.hidden = true;
    alertMessage.textContent = '';
  }

  /* ---------------------------------------------------------
   * 1. Username / Email Live Validation Motion
   * --------------------------------------------------------- */
  function evaluateEmail(forceShowEmptyError) {
    const value = emailInput.value.trim();

    if (value.length === 0) {
      emailBox.classList.remove('is-valid');
      if (forceShowEmptyError) {
        emailBox.classList.add('is-invalid');
        emailHintCollapse.classList.add('is-visible');
      } else {
        emailBox.classList.remove('is-invalid');
        emailHintCollapse.classList.remove('is-visible');
      }
      return false;
    }

    const isValidLogin = value.indexOf('@') !== -1 ? EMAIL_RE.test(value) : USERNAME_RE.test(value);
    if (isValidLogin) {
      emailBox.classList.remove('is-invalid');
      emailBox.classList.add('is-valid');
      emailHintCollapse.classList.remove('is-visible');
      return true;
    }

    emailBox.classList.remove('is-valid');
    emailBox.classList.add('is-invalid');
    emailHintCollapse.classList.add('is-visible');
    return false;
  }

  emailInput.addEventListener('input', function () {
    hideAlert();
    evaluateEmail(false);
  });

  if (emailInput.value.trim().length > 0) {
    evaluateEmail(false);
  }

  /* ---------------------------------------------------------
   * 2. Password Eye Toggle Motion
   *    Tap the eye: the dots turn into letters one by one, and back.
   * --------------------------------------------------------- */
  let isPasswordRevealed = false;
  let maskTimers = [];

  function clearMaskAnimation(targetType) {
    if (maskTimers.length) {
      maskTimers.forEach(clearTimeout);
      maskTimers = [];
    }
    passwordInput.type = targetType;
    passwordInput.classList.remove('is-animating-mask');
    passwordTrack.classList.remove('is-active');
    passwordTrack.innerHTML = '';
  }

  function animatePasswordCascade(reveal) {
    const val = passwordInput.value;
    const targetType = reveal ? 'text' : 'password';

    if (!val.length || prefersReducedMotion) {
      clearMaskAnimation(targetType);
      return;
    }

    // Cancel any in-flight cascade cleanly before starting the new direction
    if (maskTimers.length) {
      maskTimers.forEach(clearTimeout);
      maskTimers = [];
    }

    const chars = Array.from(val);
    passwordTrack.innerHTML = '';

    const spans = chars.map(function (ch) {
      const span = document.createElement('span');
      span.className = 'dr-pw-char ' + (reveal ? 'is-dot' : '');
      span.textContent = reveal ? '•' : ch;
      passwordTrack.appendChild(span);
      return span;
    });

    passwordTrack.scrollLeft = passwordInput.scrollLeft;
    passwordInput.classList.add('is-animating-mask');
    passwordTrack.classList.add('is-active');
    passwordInput.type = targetType;

    // Keep total cascade snappy even for long passphrases (~380ms max)
    const stepMs = Math.min(36, Math.max(14, Math.floor(380 / chars.length)));
    const order = reveal
      ? spans.map(function (_, idx) { return idx; })
      : spans.map(function (_, idx) { return spans.length - 1 - idx; });

    order.forEach(function (charIdx, stepIndex) {
      const t1 = setTimeout(function () {
        const span = spans[charIdx];
        if (!span) return;
        span.classList.remove('is-popping');
        span.classList.add('is-flipping');

        const t2 = setTimeout(function () {
          span.textContent = reveal ? chars[charIdx] : '•';
          span.classList.remove('is-flipping');
          span.classList.toggle('is-dot', !reveal);
          span.classList.add('is-popping');
        }, 70);
        maskTimers.push(t2);
      }, stepIndex * stepMs);
      maskTimers.push(t1);
    });

    const totalDuration = (order.length - 1) * stepMs + 250;
    const doneTimer = setTimeout(function () {
      clearMaskAnimation(targetType);
    }, totalDuration);
    maskTimers.push(doneTimer);
  }

  eyeToggle.addEventListener('click', function () {
    isPasswordRevealed = !isPasswordRevealed;
    eyeToggle.classList.toggle('is-revealed', isPasswordRevealed);
    eyeToggle.setAttribute('aria-pressed', String(isPasswordRevealed));
    eyeToggle.setAttribute('aria-label', isPasswordRevealed ? 'ซ่อนรหัสผ่าน' : 'แสดงรหัสผ่าน');
    animatePasswordCascade(isPasswordRevealed);
  });

  passwordInput.addEventListener('input', function () {
    hideAlert();
    passwordBox.classList.remove('is-invalid');
    if (maskTimers.length) {
      clearMaskAnimation(isPasswordRevealed ? 'text' : 'password');
    }
  });

  /* ---------------------------------------------------------
   * 3. Login Submit Motion
   *    Pill button shrinks to a circle, spins 1.1s, then fills and shows a check.
   * --------------------------------------------------------- */
  let isSubmitting = false;

  function wait(ms) {
    return new Promise(function (resolve) {
      setTimeout(resolve, ms);
    });
  }

  function resetButtonWithShake() {
    submitBtn.classList.remove('is-spinning', 'is-circle', 'is-success');
    submitBtn.style.width = '';
    submitBtn.disabled = false;
    statusCaption.classList.remove('is-visible');
    statusCaption.textContent = '';

    submitBtn.classList.remove('is-shake');
    void submitBtn.offsetWidth;
    submitBtn.classList.add('is-shake');
    isSubmitting = false;
  }

  form.addEventListener('submit', async function (e) {
    e.preventDefault();
    if (isSubmitting) return;

    hideAlert();
    const emailOk = evaluateEmail(true);
    const pwVal = passwordInput.value;

    if (!emailOk) {
      emailInput.focus();
      return;
    }

    if (!pwVal) {
      passwordBox.classList.add('is-invalid');
      showAlert('กรุณากรอก Password');
      passwordInput.focus();
      return;
    }

    isSubmitting = true;
    submitBtn.disabled = true;
    submitBtn.classList.remove('is-shake');

    // Lock explicit pixel width first so CSS width transition to 48px is smooth
    const startWidth = submitBtn.offsetWidth;
    submitBtn.style.width = startWidth + 'px';
    void submitBtn.offsetWidth;

    submitBtn.classList.add('is-circle', 'is-spinning');

    const spinDurationMs = prefersReducedMotion ? 100 : 1100;
    const formData = new FormData(form);

    try {
      const [response] = await Promise.all([
        fetch(form.action, {
          method: 'POST',
          headers: {
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: formData,
          credentials: 'same-origin'
        }),
        wait(spinDurationMs)
      ]);

      let data = {};
      try {
        data = await response.json();
      } catch (_) {
        data = {};
      }

      if (response.ok && data.ok) {
        submitBtn.classList.remove('is-spinning');
        submitBtn.classList.add('is-success');
        statusCaption.textContent = 'เข้าสู่ระบบสำเร็จ';
        statusCaption.classList.add('is-visible');

        await wait(prefersReducedMotion ? 150 : 650);
        window.location.assign(data.redirect || '/backend/dashboard');
        return;
      }

      let errorMsg = data.message || 'Username/Email หรือ Password ไม่ถูกต้อง';
      if (response.status === 429) {
        errorMsg = 'ลองเข้าสู่ระบบบ่อยเกินไป กรุณารอสักครู่แล้วลองใหม่';
      } else if (data.errors) {
        const firstKey = Object.keys(data.errors)[0];
        if (firstKey && data.errors[firstKey] && data.errors[firstKey][0]) {
          errorMsg = data.errors[firstKey][0];
        }
      }

      resetButtonWithShake();
      showAlert(errorMsg);
    } catch (_) {
      resetButtonWithShake();
      showAlert('ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้ กรุณาลองใหม่อีกครั้ง');
    }
  });
})();
</script>
@endpush
