<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Duckriders — เข้าสู่ระบบหลังบ้าน (New Backend)</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
  <link rel="shortcut icon" href="/favicon.ico?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500&family=Noto+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #F2F4F1;
      --bg-surface: #FFFFFF;
      --bg-field: #F7F9F6;
      --border-subtle: #DCE2DC;
      --border-strong: #B8C4BA;
      --ink-primary: #111C15;
      --ink-muted: #5B6B60;
      --brand-forest: #02521C;
      --brand-forest-hover: #036B25;
      --brand-amber: #EC7A0E;
      --brand-amber-soft: rgba(236, 122, 14, 0.12);
      --signal-red: #D92D20;
      --signal-red-bg: #FEF3F2;
      --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px 16px;
      font-family: 'Plus Jakarta Sans', 'Noto Sans Thai', -apple-system, BlinkMacSystemFont, sans-serif;
      color: var(--ink-primary);
      background-color: var(--bg-canvas);
      background-image:
        radial-gradient(circle at 15% 15%, rgba(2, 82, 28, 0.06) 0%, transparent 45%),
        radial-gradient(circle at 85% 85%, rgba(236, 122, 14, 0.08) 0%, transparent 45%),
        radial-gradient(#CBD5CC 1px, transparent 1px);
      background-size: 100% 100%, 100% 100%, 22px 22px;
    }

    .login-shell {
      width: 100%;
      max-width: 430px;
      animation: cardEnter 0.65s var(--ease-spring) both;
    }

    @keyframes cardEnter {
      from { opacity: 0; transform: translateY(18px) scale(0.98); }
      to   { opacity: 1; transform: translateY(0) scale(1); }
    }

    @keyframes shakeX {
      0%, 100% { transform: translateX(0); }
      20%, 60% { transform: translateX(-6px); }
      40%, 80% { transform: translateX(6px); }
    }

    .login-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 24px;
      padding: 36px 32px 32px;
      box-shadow:
        0 20px 44px -16px rgba(17, 28, 21, 0.10),
        0 4px 12px -2px rgba(17, 28, 21, 0.04);
    }

    .login-card.has-error {
      animation: shakeX 0.42s var(--ease-spring);
    }

    .brand-row {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 26px;
    }

    .brand-logo {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
      color: var(--ink-primary);
      font-weight: 800;
      font-size: 21px;
      letter-spacing: -0.02em;
    }

    .brand-mark {
      width: 36px;
      height: 36px;
      border-radius: 12px;
      background: linear-gradient(135deg, var(--brand-forest) 0%, #05782B 100%);
      color: #fff;
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 16px;
      box-shadow: 0 6px 14px -4px rgba(2, 82, 28, 0.35);
      position: relative;
    }

    .brand-mark::after {
      content: '';
      position: absolute;
      right: -3px;
      top: -3px;
      width: 10px;
      height: 10px;
      border-radius: 999px;
      background: var(--brand-amber);
      border: 2px solid #fff;
    }

    .portal-pill {
      font-size: 12px;
      font-weight: 600;
      color: var(--brand-forest);
      background: rgba(2, 82, 28, 0.08);
      border: 1px solid rgba(2, 82, 28, 0.15);
      padding: 5px 11px;
      border-radius: 999px;
    }

    .heading {
      font-size: 23px;
      font-weight: 700;
      letter-spacing: -0.02em;
      margin: 0 0 6px;
    }

    .subheading {
      font-size: 14px;
      color: var(--ink-muted);
      margin: 0 0 24px;
      line-height: 1.5;
    }

    .alert-error {
      display: flex;
      align-items: center;
      gap: 10px;
      background: var(--signal-red-bg);
      color: var(--signal-red);
      border: 1px solid rgba(217, 45, 32, 0.22);
      border-radius: 14px;
      padding: 11px 14px;
      font-size: 13.5px;
      font-weight: 500;
      margin-bottom: 18px;
    }

    .field-group {
      margin-bottom: 16px;
    }

    .field-label {
      display: block;
      font-size: 13px;
      font-weight: 600;
      color: var(--ink-primary);
      margin-bottom: 7px;
    }

    .input-wrap {
      position: relative;
      display: flex;
      align-items: center;
      border-radius: 14px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-field);
      transition: border-color 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .input-wrap:focus-within {
      background: #fff;
      border-color: var(--brand-forest);
      box-shadow: 0 0 0 4px rgba(2, 82, 28, 0.10);
    }

    .input-wrap.is-invalid {
      background: #fff;
      border-color: var(--signal-red);
    }

    .input-wrap.is-invalid:focus-within {
      box-shadow: 0 0 0 4px rgba(217, 45, 32, 0.12);
    }

    .input-wrap.is-valid {
      border-color: var(--brand-forest);
    }

    .field-input {
      width: 100%;
      height: 46px;
      padding: 0 44px 0 14px;
      border: 0;
      border-radius: 14px;
      background: transparent;
      color: var(--ink-primary);
      font-family: inherit;
      font-size: 14.5px;
      font-weight: 500;
      outline: none;
    }

    .field-input::placeholder {
      color: #96A399;
      font-weight: 400;
    }

    .field-status {
      position: absolute;
      right: 11px;
      top: 50%;
      transform: translateY(-50%) scale(0.5);
      width: 24px;
      height: 24px;
      border-radius: 999px;
      background: var(--brand-forest);
      color: #fff;
      display: flex;
      align-items: center;
      justify-content: center;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.2s ease, transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1);
    }

    .input-wrap.is-valid .field-status {
      opacity: 1;
      transform: translateY(-50%) scale(1);
    }

    .field-check-svg path {
      stroke-dasharray: 20;
      stroke-dashoffset: 20;
      transition: stroke-dashoffset 0.26s var(--ease-spring) 0.07s;
    }

    .input-wrap.is-valid .field-check-svg path {
      stroke-dashoffset: 0;
    }

    .hint-collapse {
      display: grid;
      grid-template-rows: 0fr;
      opacity: 0;
      transform: translateY(-4px);
      transition:
        grid-template-rows 0.22s var(--ease-spring),
        opacity 0.18s ease,
        transform 0.22s var(--ease-spring);
    }

    .hint-collapse.is-visible {
      grid-template-rows: 1fr;
      opacity: 1;
      transform: translateY(0);
    }

    .hint-inner {
      overflow: hidden;
    }

    .hint-text {
      display: flex;
      align-items: center;
      gap: 6px;
      padding-top: 6px;
      font-size: 12.5px;
      font-weight: 500;
      color: var(--signal-red);
    }

    .hint-dot {
      width: 6px;
      height: 6px;
      border-radius: 999px;
      background: var(--signal-red);
      flex-shrink: 0;
    }

    /* Password monospace & dot-to-letter cascade */
    .pw-input {
      font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 14.5px;
      letter-spacing: 0.04em;
    }

    .pw-input.is-animating-mask {
      color: transparent !important;
      caret-color: transparent !important;
    }

    .pw-track {
      position: absolute;
      left: 14px;
      right: 46px;
      top: 0;
      bottom: 0;
      display: flex;
      align-items: center;
      overflow: hidden;
      white-space: pre;
      pointer-events: none;
      font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, Menlo, monospace;
      font-size: 14.5px;
      font-weight: 500;
      letter-spacing: 0.04em;
      color: var(--ink-primary);
      opacity: 0;
    }

    .pw-track.is-active {
      opacity: 1;
    }

    .pw-char {
      display: inline-block;
      min-width: 0.6ch;
      text-align: center;
      transform-origin: center center;
      transition: transform 0.11s var(--ease-spring), opacity 0.09s ease;
    }

    .pw-char.is-flipping {
      opacity: 0.15;
      transform: translateY(-4px) scale(0.72);
    }

    .pw-char.is-popping {
      animation: pwCharPop 0.18s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    @keyframes pwCharPop {
      0%   { opacity: 0.2; transform: translateY(4px) scale(0.76); }
      100% { opacity: 1;   transform: translateY(0) scale(1); }
    }

    .pw-toggle {
      position: absolute;
      right: 7px;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      color: var(--ink-muted);
      cursor: pointer;
      width: 34px;
      height: 34px;
      border-radius: 9px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      transition: background 0.18s ease, color 0.18s ease;
    }

    .pw-toggle:hover {
      background: rgba(17, 28, 21, 0.06);
      color: var(--ink-primary);
    }

    .pw-eye-slash {
      stroke-dasharray: 24;
      stroke-dashoffset: 0;
      transition: stroke-dashoffset 0.22s var(--ease-spring);
    }

    .pw-toggle.is-revealed .pw-eye-slash {
      stroke-dashoffset: 24;
    }

    /* Pill -> Circle -> Spin 1.1s -> Fill & Check */
    .submit-stage {
      display: flex;
      flex-direction: column;
      align-items: center;
      margin-top: 8px;
    }

    .submit-btn {
      position: relative;
      width: 100%;
      height: 48px;
      padding: 0 24px;
      border: none;
      border-radius: 9999px;
      background: var(--ink-primary);
      color: #fff;
      font-family: inherit;
      font-size: 15px;
      font-weight: 600;
      cursor: pointer;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      transition:
        width 0.34s var(--ease-spring),
        background-color 0.26s ease,
        transform 0.24s cubic-bezier(0.34, 1.56, 0.64, 1),
        box-shadow 0.2s ease;
      box-shadow: 0 10px 22px -10px rgba(17, 28, 21, 0.45);
    }

    .submit-btn:hover:not(:disabled) {
      background: var(--brand-forest);
      transform: translateY(-1px);
      box-shadow: 0 14px 26px -10px rgba(2, 82, 28, 0.45);
    }

    .submit-btn:active:not(:disabled) {
      transform: translateY(0) scale(0.99);
    }

    .submit-btn.is-circle {
      width: 48px !important;
      padding: 0;
      transform: none;
    }

    .submit-btn.is-success {
      width: 48px !important;
      padding: 0;
      background: var(--brand-forest);
      box-shadow: 0 8px 20px -4px rgba(2, 82, 28, 0.45);
      animation: btnSuccessPulse 0.36s cubic-bezier(0.34, 1.56, 0.64, 1) forwards;
    }

    @keyframes btnSuccessPulse {
      0%   { transform: scale(0.94); }
      55%  { transform: scale(1.08); }
      100% { transform: scale(1); }
    }

    .submit-btn.is-shake {
      animation: btnShake 0.38s cubic-bezier(0.36, 0.07, 0.19, 0.97) both;
    }

    @keyframes btnShake {
      10%, 90% { transform: translateX(-2px); }
      20%, 80% { transform: translateX(4px); }
      30%, 50%, 70% { transform: translateX(-6px); }
      40%, 60% { transform: translateX(6px); }
    }

    .btn-label {
      white-space: nowrap;
      transition: opacity 0.15s ease, transform 0.18s ease;
    }

    .submit-btn.is-circle .btn-label,
    .submit-btn.is-success .btn-label {
      opacity: 0;
      transform: scale(0.85);
      pointer-events: none;
    }

    .btn-spinner {
      position: absolute;
      width: 22px;
      height: 22px;
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.16s ease;
    }

    .submit-btn.is-spinning .btn-spinner {
      opacity: 1;
      animation: spin 0.72s linear infinite;
    }

    @keyframes spin { to { transform: rotate(360deg); } }

    .btn-check {
      position: absolute;
      width: 22px;
      height: 22px;
      opacity: 0;
      pointer-events: none;
    }

    .submit-btn.is-success .btn-check {
      opacity: 1;
    }

    .btn-check path {
      stroke-dasharray: 26;
      stroke-dashoffset: 26;
      transition: stroke-dashoffset 0.3s var(--ease-spring) 0.06s;
    }

    .submit-btn.is-success .btn-check path {
      stroke-dashoffset: 0;
    }

    .status-caption {
      min-height: 18px;
      margin-top: 8px;
      font-size: 12.5px;
      font-weight: 500;
      color: var(--brand-forest);
      opacity: 0;
      transition: opacity 0.2s ease;
    }

    .status-caption.is-visible {
      opacity: 1;
    }

    .footer-meta {
      margin-top: 18px;
      padding-top: 16px;
      border-top: 1px solid var(--border-subtle);
      display: flex;
      align-items: center;
      justify-content: space-between;
      font-size: 12.5px;
      color: var(--ink-muted);
    }

    .footer-meta a {
      color: var(--brand-forest);
      text-decoration: none;
      font-weight: 600;
    }

    .footer-meta a:hover {
      text-decoration: underline;
    }

    @media (prefers-reduced-motion: reduce) {
      *, *::before, *::after {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body>
  <main class="login-shell">
    <div class="login-card {{ session('login_err') || $errors->any() ? 'has-error' : '' }}" id="loginCard">
      <div class="brand-row">
        <a href="/new-backend-login" class="brand-logo">
          <span class="brand-mark">D</span>
          <span>Duck<span style="color: var(--brand-amber);">riders</span></span>
        </a>
        <span class="portal-pill">Operations 2.0</span>
      </div>

      <h1 class="heading">เข้าสู่ระบบหลังบ้าน</h1>
      <p class="subheading">จัดการคิวงานโรงผลิต สต๊อกสินค้า แผนงานเครื่องจักร และคำสั่งซื้อทั้งหมดในที่เดียว</p>

      @php
        $initialError = session('login_err') ?: ($errors->any() ? $errors->first() : '');
      @endphp
      <div class="alert-error" id="loginAlert" role="alert" @if(!$initialError) hidden @endif>
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="flex-shrink:0;"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
        <span id="loginAlertMsg">{{ $initialError }}</span>
      </div>

      <form method="POST" action="/new-backend-login" id="loginForm" novalidate>
        @csrf
        <div class="field-group">
          <label class="field-label" for="email">อีเมลผู้ดูแลระบบ</label>
          <div class="input-wrap" id="emailWrap">
            <input
              id="email"
              name="email"
              type="email"
              class="field-input"
              value="{{ old('email') }}"
              placeholder="admin@duckriders.com"
              autocomplete="email"
              aria-describedby="emailHintText"
              required
              autofocus
            >
            <span class="field-status" aria-hidden="true">
              <svg class="field-check-svg" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
                <path d="M5 12.5l4.5 4.5 9.5-9.5"/>
              </svg>
            </span>
          </div>
          <div class="hint-collapse" id="emailHintCollapse" aria-live="polite">
            <div class="hint-inner">
              <div class="hint-text" id="emailHintText">
                <span class="hint-dot" aria-hidden="true"></span>
                <span>กรุณากรอกอีเมลให้ถูกต้อง (เช่น admin@duckriders.com)</span>
              </div>
            </div>
          </div>
        </div>

        <div class="field-group">
          <label class="field-label" for="password">รหัสผ่าน</label>
          <div class="input-wrap" id="passwordWrap">
            <input
              id="password"
              name="password"
              type="password"
              class="field-input pw-input"
              placeholder="••••••••"
              autocomplete="current-password"
              required
            >
            <div class="pw-track" id="pwTrack" aria-hidden="true"></div>
            <button type="button" class="pw-toggle" id="pwToggle" aria-label="แสดงรหัสผ่าน" aria-pressed="false">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M2 12s3.5-6.5 10-6.5S22 12 22 12s-3.5 6.5-10 6.5S2 12 2 12z"/>
                <circle cx="12" cy="12" r="3"/>
                <line class="pw-eye-slash" x1="3" y1="3" x2="21" y2="21"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="submit-stage">
          <button type="submit" class="submit-btn" id="submitBtn">
            <span class="btn-label">เข้าสู่ระบบ</span>
            <svg class="btn-spinner" viewBox="0 0 24 24" fill="none" aria-hidden="true">
              <circle cx="12" cy="12" r="9" stroke="rgba(255,255,255,0.28)" stroke-width="2.5"/>
              <path d="M12 3a9 9 0 0 1 9 9" stroke="#FFFFFF" stroke-width="2.5" stroke-linecap="round"/>
            </svg>
            <svg class="btn-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M5 12.5l4.5 4.5 9.5-9.5"/>
            </svg>
          </button>
          <div class="status-caption" id="statusCaption" aria-live="polite"></div>
        </div>
      </form>

      <div class="footer-meta">
        <span>Duckriders Co., Ltd.</span>
        <a href="/backend-login">กลับไปเวอร์ชันเดิม</a>
      </div>
    </div>
  </main>

  <script>
    (function () {
      const form = document.getElementById('loginForm');
      const card = document.getElementById('loginCard');
      if (!form) return;

      const emailInput = document.getElementById('email');
      const emailWrap = document.getElementById('emailWrap');
      const emailHintCollapse = document.getElementById('emailHintCollapse');

      const pwInput = document.getElementById('password');
      const pwWrap = document.getElementById('passwordWrap');
      const pwTrack = document.getElementById('pwTrack');
      const pwToggle = document.getElementById('pwToggle');

      const submitBtn = document.getElementById('submitBtn');
      const statusCaption = document.getElementById('statusCaption');
      const alertBox = document.getElementById('loginAlert');
      const alertMsg = document.getElementById('loginAlertMsg');

      const EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
      const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

      function showAlert(msg) {
        alertMsg.textContent = msg;
        alertBox.hidden = false;
        card.classList.remove('has-error');
        void card.offsetWidth;
        card.classList.add('has-error');
      }

      function hideAlert() {
        alertBox.hidden = true;
        alertMsg.textContent = '';
        card.classList.remove('has-error');
      }

      function evaluateEmail(forceShowEmptyError) {
        const value = emailInput.value.trim();
        if (value.length === 0) {
          emailWrap.classList.remove('is-valid');
          if (forceShowEmptyError) {
            emailWrap.classList.add('is-invalid');
            emailHintCollapse.classList.add('is-visible');
          } else {
            emailWrap.classList.remove('is-invalid');
            emailHintCollapse.classList.remove('is-visible');
          }
          return false;
        }
        if (EMAIL_RE.test(value)) {
          emailWrap.classList.remove('is-invalid');
          emailWrap.classList.add('is-valid');
          emailHintCollapse.classList.remove('is-visible');
          return true;
        }
        emailWrap.classList.remove('is-valid');
        emailWrap.classList.add('is-invalid');
        emailHintCollapse.classList.add('is-visible');
        return false;
      }

      if (emailInput.value.trim().length > 0) {
        evaluateEmail(false);
      }

      emailInput.addEventListener('input', function () {
        hideAlert();
        evaluateEmail(false);
      });

      let isPasswordRevealed = false;
      let maskTimers = [];

      function clearMaskAnimation(targetType) {
        if (maskTimers.length) {
          maskTimers.forEach(clearTimeout);
          maskTimers = [];
        }
        pwInput.type = targetType;
        pwInput.classList.remove('is-animating-mask');
        pwTrack.classList.remove('is-active');
        pwTrack.innerHTML = '';
      }

      function animatePasswordCascade(reveal) {
        const val = pwInput.value;
        const targetType = reveal ? 'text' : 'password';

        if (!val.length || prefersReducedMotion) {
          clearMaskAnimation(targetType);
          return;
        }

        if (maskTimers.length) {
          maskTimers.forEach(clearTimeout);
          maskTimers = [];
        }

        const chars = Array.from(val);
        pwTrack.innerHTML = '';

        const spans = chars.map(function (ch) {
          const span = document.createElement('span');
          span.className = 'pw-char';
          span.textContent = reveal ? '•' : ch;
          pwTrack.appendChild(span);
          return span;
        });

        pwTrack.scrollLeft = pwInput.scrollLeft;
        pwInput.classList.add('is-animating-mask');
        pwTrack.classList.add('is-active');
        pwInput.type = targetType;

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
              span.classList.add('is-popping');
            }, 70);
            maskTimers.push(t2);
          }, stepIndex * stepMs);
          maskTimers.push(t1);
        });

        const totalDuration = (order.length - 1) * stepMs + 250;
        maskTimers.push(setTimeout(function () {
          clearMaskAnimation(targetType);
        }, totalDuration));
      }

      pwToggle.addEventListener('click', function () {
        isPasswordRevealed = !isPasswordRevealed;
        pwToggle.classList.toggle('is-revealed', isPasswordRevealed);
        pwToggle.setAttribute('aria-pressed', String(isPasswordRevealed));
        pwToggle.setAttribute('aria-label', isPasswordRevealed ? 'ซ่อนรหัสผ่าน' : 'แสดงรหัสผ่าน');
        animatePasswordCascade(isPasswordRevealed);
      });

      pwInput.addEventListener('input', function () {
        hideAlert();
        pwWrap.classList.remove('is-invalid');
        if (maskTimers.length) {
          clearMaskAnimation(isPasswordRevealed ? 'text' : 'password');
        }
      });

      let isSubmitting = false;

      function wait(ms) {
        return new Promise(function (resolve) { setTimeout(resolve, ms); });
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
        const pwVal = pwInput.value;

        if (!emailOk) {
          emailInput.focus();
          return;
        }
        if (!pwVal) {
          pwWrap.classList.add('is-invalid');
          showAlert('กรุณากรอก Password');
          pwInput.focus();
          return;
        }

        isSubmitting = true;
        submitBtn.disabled = true;
        submitBtn.classList.remove('is-shake');

        // Lock current pill width, then shrink smoothly to 48px circle and spin 1.1s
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
          try { data = await response.json(); } catch (_) { data = {}; }

          if (response.ok && data.ok) {
            submitBtn.classList.remove('is-spinning');
            submitBtn.classList.add('is-success');
            statusCaption.textContent = 'เข้าสู่ระบบสำเร็จ';
            statusCaption.classList.add('is-visible');

            await wait(prefersReducedMotion ? 150 : 650);
            window.location.assign(data.redirect || '/new-backend/dashboard');
            return;
          }

          let errorMsg = data.message || 'Email หรือ Password ไม่ถูกต้อง';
          if (data.errors && typeof data.errors === 'object') {
            const firstKey = Object.keys(data.errors)[0];
            if (firstKey && Array.isArray(data.errors[firstKey]) && data.errors[firstKey][0]) {
              errorMsg = data.errors[firstKey][0];
            }
          }
          if (response.status === 429) {
            errorMsg = 'ลองเข้าสู่ระบบบ่อยเกินไป กรุณารอสักครู่แล้วลองใหม่';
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
</body>
</html>
