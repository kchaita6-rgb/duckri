<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Duckriders — New Backend')</title>
  <link rel="icon" type="image/x-icon" href="/favicon.ico?v=2">
  <link rel="shortcut icon" href="/favicon.ico?v=2">
  <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
  <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
  <link rel="apple-touch-icon" sizes="180x180" href="/apple-touch-icon.png?v=2">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #F2F4F1;
      --bg-surface: #FFFFFF;
      --bg-subtle: #F7F9F6;
      --border-subtle: #E1E7E0;
      --border-strong: #C5D0C5;
      --ink-primary: #111C15;
      --ink-secondary: #2F3F34;
      --ink-muted: #5B6B60;
      --brand-forest: #02521C;
      --brand-forest-hover: #036B25;
      --brand-forest-soft: rgba(2, 82, 28, 0.09);
      --brand-amber: #EC7A0E;
      --brand-amber-hover: #D66A06;
      --brand-amber-soft: rgba(236, 122, 14, 0.12);
      --status-ok: #16A34A;
      --status-ok-bg: #DCFCE7;
      --status-warn: #D97706;
      --status-warn-bg: #FEF3C7;
      --status-danger: #DC2626;
      --status-danger-bg: #FEE2E2;
      --status-info: #0284C7;
      --status-info-bg: #E0F2FE;
      --ease-spring: cubic-bezier(0.22, 1, 0.36, 1);
      --shadow-card: 0 2px 10px -2px rgba(17, 28, 21, 0.04), 0 1px 3px rgba(17, 28, 21, 0.03);
      --shadow-float: 0 18px 40px -12px rgba(17, 28, 21, 0.16), 0 4px 12px -2px rgba(17, 28, 21, 0.06);
    }

    * { box-sizing: border-box; }

    body {
      margin: 0;
      font-family: 'Plus Jakarta Sans', 'Noto Sans Thai', -apple-system, BlinkMacSystemFont, sans-serif;
      background-color: var(--bg-canvas);
      color: var(--ink-primary);
      -webkit-font-smoothing: antialiased;
      font-variant-numeric: tabular-nums;
      min-height: 100vh;
    }

    a { color: inherit; text-decoration: none; }

    /* ================= TOP FLOATING NAVBAR ================= */
    .nb-header-wrap {
      position: sticky;
      top: 0;
      z-index: 40;
      padding: 14px 24px 8px;
      background: linear-gradient(to bottom, rgba(242, 244, 241, 0.96) 65%, rgba(242, 244, 241, 0));
      backdrop-filter: blur(8px);
    }

    .nb-navbar {
      max-width: 1440px;
      margin: 0 auto;
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 999px;
      padding: 7px 10px 7px 18px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      box-shadow: var(--shadow-card);
    }

    .nb-brand {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-weight: 800;
      font-size: 17px;
      letter-spacing: -0.02em;
      white-space: nowrap;
    }

    .nb-brand-mark {
      width: 32px;
      height: 32px;
      border-radius: 10px;
      background: linear-gradient(135deg, var(--brand-forest), #057A2C);
      color: #fff;
      display: grid;
      place-items: center;
      font-size: 14px;
      font-weight: 800;
      position: relative;
    }

    .nb-brand-mark::after {
      content: '';
      position: absolute;
      right: -2px;
      top: -2px;
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: var(--brand-amber);
      border: 2px solid #fff;
    }

    /* Sliding Pill Nav */
    .nb-nav-track {
      position: relative;
      display: flex;
      align-items: center;
      gap: 4px;
      background: var(--bg-subtle);
      padding: 4px;
      border-radius: 999px;
      overflow-x: auto;
      scrollbar-width: none;
    }
    .nb-nav-track::-webkit-scrollbar { display: none; }

    .nb-nav-pill {
      position: absolute;
      top: 4px;
      left: 0;
      height: calc(100% - 8px);
      background: var(--ink-primary);
      border-radius: 999px;
      transition: transform 0.42s var(--ease-spring), width 0.42s var(--ease-spring), opacity 0.2s ease;
      z-index: 1;
      pointer-events: none;
    }

    .nb-nav-item {
      position: relative;
      z-index: 2;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      padding: 8px 15px;
      border-radius: 999px;
      font-size: 13.5px;
      font-weight: 600;
      color: var(--ink-muted);
      white-space: nowrap;
      transition: color 0.25s ease;
    }

    .nb-nav-item:hover {
      color: var(--ink-primary);
    }

    .nb-nav-item.is-active {
      color: #FFFFFF;
    }

    .nb-nav-track.is-hovering .nb-nav-item.is-active:not(.is-pill-target) {
      color: var(--ink-muted);
    }

    .nb-nav-item.is-pill-target,
    .nb-nav-item.is-pill-target:hover {
      color: #FFFFFF;
    }

    .nb-nav-badge {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 19px;
      height: 19px;
      padding: 0 5px;
      border-radius: 999px;
      font-size: 11px;
      font-weight: 700;
      background: var(--brand-amber);
      color: #fff;
    }

    .nb-nav-item.is-active .nb-nav-badge {
      background: var(--brand-amber);
      color: #fff;
    }

    /* Right Controls */
    .nb-actions {
      display: flex;
      align-items: center;
      gap: 8px;
      position: relative;
    }

    .nb-icon-btn {
      width: 38px;
      height: 38px;
      border-radius: 999px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      color: var(--ink-secondary);
      display: grid;
      place-items: center;
      cursor: pointer;
      position: relative;
      transition: background 0.2s ease, transform 0.2s var(--ease-spring), border-color 0.2s ease;
    }

    .nb-icon-btn:hover {
      background: var(--bg-subtle);
      border-color: var(--border-strong);
      transform: translateY(-1px);
    }

    .nb-dot-alert {
      position: absolute;
      top: 7px;
      right: 8px;
      width: 8px;
      height: 8px;
      border-radius: 999px;
      background: var(--brand-amber);
      border: 2px solid #fff;
    }

    .nb-user-pill {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      padding: 4px 12px 4px 5px;
      border-radius: 999px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-subtle);
      cursor: pointer;
      font-size: 13px;
      font-weight: 600;
      transition: border-color 0.2s ease, background 0.2s ease;
    }

    .nb-user-pill:hover {
      background: #fff;
      border-color: var(--border-strong);
    }

    .nb-avatar {
      width: 30px;
      height: 30px;
      border-radius: 999px;
      background: var(--brand-amber-soft);
      color: var(--brand-amber);
      display: grid;
      place-items: center;
      font-weight: 800;
      font-size: 13px;
    }

    /* Dropdown Popover */
    .nb-popover {
      position: absolute;
      top: calc(100% + 10px);
      right: 0;
      width: 280px;
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 18px;
      box-shadow: var(--shadow-float);
      padding: 12px;
      display: none;
      z-index: 60;
      transform-origin: top right;
      animation: popIn 0.22s var(--ease-spring);
    }
    .nb-popover.open { display: block; }

    @keyframes popIn {
      from { opacity: 0; transform: scale(0.95) translateY(-6px); }
      to   { opacity: 1; transform: scale(1) translateY(0); }
    }

    .nb-pop-item {
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 9px 11px;
      border-radius: 11px;
      font-size: 13px;
      font-weight: 500;
      color: var(--ink-primary);
      transition: background 0.15s ease;
      cursor: pointer;
      border: none;
      background: transparent;
      width: 100%;
      text-align: left;
      font-family: inherit;
    }
    .nb-pop-item:hover { background: var(--bg-subtle); }

    /* ================= MAIN CONTAINER & MOTION ================= */
    .nb-main {
      max-width: 1440px;
      margin: 0 auto;
      padding: 16px 24px 48px;
      animation: pageFade 0.45s var(--ease-spring) both;
    }

    @keyframes pageFade {
      from { opacity: 0; transform: translateY(10px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .nb-page-head {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 22px;
    }

    .nb-page-title {
      font-size: 26px;
      font-weight: 800;
      letter-spacing: -0.025em;
      margin: 0;
    }

    .nb-page-sub {
      font-size: 13.5px;
      color: var(--ink-muted);
      margin: 4px 0 0;
    }

    .nb-head-tools {
      display: flex;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
    }

    .nb-search-box {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 999px;
      padding: 0 14px;
      height: 40px;
      min-width: 230px;
    }

    .nb-search-box input {
      border: none;
      outline: none;
      background: transparent;
      font-family: inherit;
      font-size: 13.5px;
      color: var(--ink-primary);
      width: 100%;
    }

    .nb-btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 7px;
      height: 40px;
      padding: 0 18px;
      border-radius: 999px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      color: var(--ink-primary);
      font-family: inherit;
      font-size: 13.5px;
      font-weight: 600;
      cursor: pointer;
      transition: transform 0.2s var(--ease-spring), background 0.2s ease, box-shadow 0.2s ease;
    }
    .nb-btn:hover { transform: translateY(-1px); background: var(--bg-subtle); }

    .nb-btn-primary {
      background: var(--brand-amber);
      border-color: var(--brand-amber);
      color: #fff;
      box-shadow: 0 8px 20px -8px rgba(236, 122, 14, 0.55);
    }
    .nb-btn-primary:hover {
      background: var(--brand-amber-hover);
      border-color: var(--brand-amber-hover);
    }

    .nb-btn-forest {
      background: var(--brand-forest);
      border-color: var(--brand-forest);
      color: #fff;
      box-shadow: 0 8px 20px -8px rgba(2, 82, 28, 0.45);
    }
    .nb-btn-forest:hover {
      background: var(--brand-forest-hover);
      border-color: var(--brand-forest-hover);
    }

    /* Cards & Stagger */
    .nb-card {
      background: var(--bg-surface);
      border: 1px solid var(--border-subtle);
      border-radius: 22px;
      padding: 20px 22px;
      box-shadow: var(--shadow-card);
      transition: transform 0.28s var(--ease-spring), box-shadow 0.28s var(--ease-spring);
    }

    .nb-card-hover:hover {
      transform: translateY(-2px);
      box-shadow: 0 12px 28px -12px rgba(17, 28, 21, 0.12);
    }

    .nb-stagger > * {
      opacity: 0;
      animation: staggerUp 0.5s var(--ease-spring) forwards;
    }
    .nb-stagger > *:nth-child(1) { animation-delay: 0.04s; }
    .nb-stagger > *:nth-child(2) { animation-delay: 0.09s; }
    .nb-stagger > *:nth-child(3) { animation-delay: 0.14s; }
    .nb-stagger > *:nth-child(4) { animation-delay: 0.19s; }

    @keyframes staggerUp {
      from { opacity: 0; transform: translateY(14px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    /* Badges */
    .nb-badge {
      display: inline-flex;
      align-items: center;
      gap: 5px;
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 12px;
      font-weight: 600;
      white-space: nowrap;
    }
    .nb-badge-ok { background: var(--status-ok-bg); color: #15803D; }
    .nb-badge-warn { background: var(--status-warn-bg); color: #B45309; }
    .nb-badge-danger { background: var(--status-danger-bg); color: #B91C1C; }
    .nb-badge-info { background: var(--status-info-bg); color: #0369A1; }
    .nb-badge-neutral { background: var(--bg-subtle); color: var(--ink-muted); border: 1px solid var(--border-subtle); }
    .nb-badge-forest { background: var(--brand-forest-soft); color: var(--brand-forest); }
    .nb-badge-amber { background: var(--brand-amber-soft); color: var(--brand-amber-hover); }

    /* Tables */
    .nb-table-wrap { overflow-x: auto; }
    .nb-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 13.5px;
    }
    .nb-table th {
      text-align: left;
      font-size: 12px;
      font-weight: 600;
      color: var(--ink-muted);
      padding: 11px 12px;
      border-bottom: 1px solid var(--border-subtle);
      white-space: nowrap;
    }
    .nb-table td {
      padding: 13px 12px;
      border-bottom: 1px solid var(--bg-subtle);
      vertical-align: middle;
    }
    .nb-table tr:last-child td { border-bottom: none; }
    .nb-table tbody tr { transition: background 0.15s ease; }
    .nb-table tbody tr:hover { background: var(--bg-subtle); }

    /* Modal */
    .nb-modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(17, 28, 21, 0.42);
      backdrop-filter: blur(4px);
      z-index: 100;
      display: none;
      align-items: center;
      justify-content: center;
      padding: 16px;
    }
    .nb-modal-backdrop.open { display: flex; }
    .nb-modal {
      width: 100%;
      max-width: 520px;
      background: var(--bg-surface);
      border-radius: 24px;
      padding: 24px;
      box-shadow: var(--shadow-float);
      animation: popIn 0.28s var(--ease-spring);
      max-height: 90vh;
      overflow-y: auto;
    }
    .nb-modal-head {
      display: flex;
      align-items: center;
      justify-content: space-between;
      margin-bottom: 18px;
    }
    .nb-modal-title { font-size: 18px; font-weight: 700; margin: 0; }
    .nb-form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
    .nb-form-full { grid-column: 1 / -1; }
    .nb-field label { display: block; font-size: 12.5px; font-weight: 600; margin-bottom: 5px; color: var(--ink-secondary); }
    .nb-field input, .nb-field select, .nb-field textarea {
      width: 100%;
      padding: 9px 12px;
      border-radius: 12px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-subtle);
      font-family: inherit;
      font-size: 13.5px;
      color: var(--ink-primary);
      outline: none;
    }
    .nb-field input:focus, .nb-field select:focus, .nb-field textarea:focus {
      background: #fff;
      border-color: var(--brand-forest);
    }

    /* Toast */
    .nb-toast {
      position: fixed;
      bottom: 24px;
      left: 50%;
      transform: translateX(-50%) translateY(20px);
      background: var(--ink-primary);
      color: #fff;
      padding: 11px 20px;
      border-radius: 999px;
      font-size: 13.5px;
      font-weight: 600;
      box-shadow: var(--shadow-float);
      opacity: 0;
      pointer-events: none;
      transition: opacity 0.25s ease, transform 0.3s var(--ease-spring);
      z-index: 200;
    }
    .nb-toast.show {
      opacity: 1;
      transform: translateX(-50%) translateY(0);
    }

    @media (max-width: 960px) {
      .nb-header-wrap { padding: 10px 12px; }
      .nb-navbar { border-radius: 20px; flex-wrap: wrap; padding: 10px 12px; }
      .nb-nav-track { order: 3; width: 100%; }
      .nb-main { padding: 12px 14px 36px; }
      .nb-form-grid { grid-template-columns: 1fr; }
    }

    @media (prefers-reduced-motion: reduce) {
      .nb-main, .nb-stagger > *, .nb-nav-pill { animation: none !important; transition: none !important; opacity: 1 !important; }
    }
  </style>
  @stack('styles')
</head>
<body>
  <header class="nb-header-wrap">
    <nav class="nb-navbar" aria-label="Main Navigation">
      <a href="/new-backend/dashboard" class="nb-brand">
        <span class="nb-brand-mark">D</span>
        <span>Duck<span style="color: var(--brand-amber);">riders</span></span>
      </a>

      <div class="nb-nav-track" id="nbNavTrack">
        <div class="nb-nav-pill" id="nbNavPill"></div>

        <a href="/new-backend/dashboard" class="nb-nav-item {{ request()->is('new-backend/dashboard') ? 'is-active' : '' }}">
          <span>ภาพรวม</span>
        </a>
        <a href="/new-backend/production" class="nb-nav-item {{ request()->is('new-backend/production*') ? 'is-active' : '' }}">
          <span>โรงผลิต & สต๊อก</span>
          @if(($navBadges['queues'] ?? 0) > 0)
            <span class="nb-nav-badge">{{ $navBadges['queues'] }}</span>
          @endif
        </a>
        <a href="/new-backend/products" class="nb-nav-item {{ request()->is('new-backend/products*') ? 'is-active' : '' }}">
          <span>สินค้า & เครื่องจักร</span>
        </a>
        <a href="/new-backend/orders" class="nb-nav-item {{ request()->is('new-backend/orders*') ? 'is-active' : '' }}">
          <span>คำสั่งซื้อ & ใบเสนอราคา</span>
          @if(($navBadges['orders'] ?? 0) > 0)
            <span class="nb-nav-badge">{{ $navBadges['orders'] }}</span>
          @endif
        </a>
        <a href="/new-backend/members" class="nb-nav-item {{ request()->is('new-backend/members*') ? 'is-active' : '' }}">
          <span>สมาชิก</span>
        </a>
        <a href="/new-backend/settings" class="nb-nav-item {{ request()->is('new-backend/settings*') ? 'is-active' : '' }}">
          <span>ตั้งค่าระบบ</span>
        </a>
      </div>

      <div class="nb-actions">
        <button type="button" class="nb-icon-btn" id="nbBellBtn" aria-label="การแจ้งเตือน">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
          @if(($navBadges['total_alerts'] ?? 0) > 0)
            <span class="nb-dot-alert"></span>
          @endif
        </button>

        <div class="nb-user-pill" id="nbUserBtn">
          <span class="nb-avatar">{{ strtoupper(substr($adminUser['name'] ?? 'A', 0, 1)) }}</span>
          <span>{{ $adminUser['name'] ?? 'Admin' }}</span>
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 12 15 18 9"/></svg>
        </div>

        <!-- Notification Popover -->
        <div class="nb-popover" id="nbBellPop">
          <div style="font-size:12.5px;font-weight:700;color:var(--ink-muted);padding:4px 8px 8px;">สรุปแจ้งเตือนระบบ</div>
          <a href="/new-backend/production" class="nb-pop-item">
            <span>คิวงานโรงผลิตกำลังดำเนินการ</span>
            <span class="nb-badge nb-badge-amber">{{ $navBadges['queues'] ?? 0 }}</span>
          </a>
          <a href="/new-backend/production#stock" class="nb-pop-item">
            <span>สินค้าสต๊อกต่ำกว่าเกณฑ์</span>
            <span class="nb-badge nb-badge-danger">{{ $navBadges['low_stock'] ?? 0 }}</span>
          </a>
          <a href="/new-backend/orders" class="nb-pop-item">
            <span>ออเดอร์ใหม่ / ขอใบเสนอราคา</span>
            <span class="nb-badge nb-badge-info">{{ $navBadges['orders'] ?? 0 }}</span>
          </a>
        </div>

        <!-- User Popover -->
        <div class="nb-popover" id="nbUserPop" style="width:250px;">
          <div style="padding:6px 10px 10px;border-bottom:1px solid var(--border-subtle);margin-bottom:6px;">
            <div style="display:flex;align-items:center;justify-content:space-between;gap:6px;">
              <div style="font-weight:700;font-size:13.5px;">{{ $adminUser['name'] ?? 'Admin' }}</div>
              @if((int) ($adminUser['type'] ?? 4) === 8)
                <span class="nb-badge nb-badge-forest" style="font-size:10.5px;padding:2px 7px;">Programmer (8)</span>
              @else
                <span class="nb-badge nb-badge-amber" style="font-size:10.5px;padding:2px 7px;">Master (4)</span>
              @endif
            </div>
            <div style="font-size:12px;color:var(--ink-muted);margin-top:2px;">{{ $adminUser['email'] ?? '' }}</div>
          </div>
          <a href="/new-backend/staff-profile" class="nb-pop-item">
            <span>โปรไฟล์ & เปลี่ยนรหัสผ่าน</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
          </a>
          @if((int) ($adminUser['type'] ?? 4) === 8)
          <a href="/new-backend/audit-logs" class="nb-pop-item">
            <span>Audit Logs</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
          </a>
          @endif
          <a href="/backend/dashboard" class="nb-pop-item">
            <span>สลับไประบบหลังบ้านเดิม</span>
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
          </a>
          <form method="POST" action="/new-backend-logout" style="margin:0;">
            @csrf
            <button type="submit" class="nb-pop-item" style="color:var(--status-danger);">
              <span>ออกจากระบบ</span>
              <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </button>
          </form>
        </div>
      </div>
    </nav>
  </header>

  <main class="nb-main">
    @yield('content')
  </main>

  <div class="nb-toast" id="nbToast"></div>

  <script>
    (function () {
      // Sliding active pill indicator (video-inspired motion)
      var track = document.getElementById('nbNavTrack');
      var pill = document.getElementById('nbNavPill');
      function positionPill(el) {
        if (!track || !pill || !el) return;
        track.querySelectorAll('.nb-nav-item').forEach(function (n) {
          n.classList.remove('is-pill-target');
        });
        el.classList.add('is-pill-target');
        var trackRect = track.getBoundingClientRect();
        var elRect = el.getBoundingClientRect();
        var left = (elRect.left - trackRect.left) + track.scrollLeft;
        pill.style.width = elRect.width + 'px';
        pill.style.transform = 'translateX(' + left + 'px)';
        pill.style.opacity = '1';
      }
      var activeItem = track ? track.querySelector('.nb-nav-item.is-active') : null;
      if (activeItem) {
        requestAnimationFrame(function () { positionPill(activeItem); });
        if (document.fonts && document.fonts.ready) {
          document.fonts.ready.then(function () { positionPill(activeItem); });
        }
        window.addEventListener('resize', function () { positionPill(activeItem); });
      } else if (pill) {
        pill.style.opacity = '0';
      }

      // Hover preview glide on desktop
      if (track) {
        track.querySelectorAll('.nb-nav-item').forEach(function (item) {
          item.addEventListener('mouseenter', function () {
            track.classList.add('is-hovering');
            positionPill(item);
          });
        });
        track.addEventListener('mouseleave', function () {
          track.classList.remove('is-hovering');
          if (activeItem) positionPill(activeItem);
        });
      }

      // Popovers
      var bellBtn = document.getElementById('nbBellBtn');
      var bellPop = document.getElementById('nbBellPop');
      var userBtn = document.getElementById('nbUserBtn');
      var userPop = document.getElementById('nbUserPop');

      function closeAll() {
        if (bellPop) bellPop.classList.remove('open');
        if (userPop) userPop.classList.remove('open');
      }

      if (bellBtn && bellPop) {
        bellBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          var wasOpen = bellPop.classList.contains('open');
          closeAll();
          if (!wasOpen) bellPop.classList.add('open');
        });
      }
      if (userBtn && userPop) {
        userBtn.addEventListener('click', function (e) {
          e.stopPropagation();
          var wasOpen = userPop.classList.contains('open');
          closeAll();
          if (!wasOpen) userPop.classList.add('open');
        });
      }
      document.addEventListener('click', closeAll);

      // Global Toast helper
      window.nbToast = function (msg) {
        var t = document.getElementById('nbToast');
        if (!t) return;
        t.textContent = msg;
        t.classList.add('show');
        clearTimeout(window._nbToastTimer);
        window._nbToastTimer = setTimeout(function () { t.classList.remove('show'); }, 2600);
      };

      // Global CSRF fetch helper
      window.nbFetch = function (url, method, body) {
        var token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
        return fetch(url, {
          method: method || 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token
          },
          body: body ? JSON.stringify(body) : null
        }).then(function (r) { return r.json(); });
      };
    })();
  </script>
  @stack('scripts')
</body>
</html>
