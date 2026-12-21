{{--
  ไฟล์: resources/views/backend/layouts/_global/industrial_theme.blade.php
  หน้าที่: Partial รวม CSS Design Tokens (--dr-*) และสไตล์ธีม DuckRiders Industrial Console ทั้งหมด (Shell, Sidebar, Topbar, Cards, KPI, Buttons, Forms, Tables, Responsive)
  ถูกเรียกใช้ใน: backend.layouts.dashboard
--}}
<style>
  :root {
    --dr-canvas: #F8FAF9;
    --dr-surface: #FFFFFF;
    --dr-subtle: #F1F4F2;
    --dr-surface-high: #ECEEED;
    --dr-sage-soft: #E5F4EA;
    --dr-border: #D9E2DA;
    --dr-border-strong: #BFC9BD;
    --dr-emerald: #005F2E;
    --dr-emerald-dark: #004520;
    --dr-emerald-tint: #0D7A3E;
    --dr-orange: #E8611A;
    --dr-orange-soft: #FFF1E8;
    --dr-danger: #BA1A1A;
    --dr-danger-soft: #FFDAD6;
    --dr-warn: #D97706;
    --dr-warn-soft: #FEF3C7;
    --dr-info: #0284C7;
    --dr-info-soft: #E0F2FE;
    --dr-ink: #111C15;
    --dr-ink-sec: #2F3F34;
    --dr-ink-muted: #5B6B60;
    --dr-sidebar-w: 248px;
    --dr-topbar-h: 64px;
  }

  * { box-sizing: border-box; }

  html, body {
    margin: 0;
    padding: 0;
    background-color: var(--dr-canvas) !important;
    color: var(--dr-ink);
    font-family: 'Plus Jakarta Sans', 'Noto Sans Thai', -apple-system, BlinkMacSystemFont, sans-serif;
    font-size: 14px;
    -webkit-font-smoothing: antialiased;
    font-variant-numeric: tabular-nums;
  }

  .font-mono-code, code.dr-code {
    font-family: 'Source Code Pro', ui-monospace, SFMono-Regular, Menlo, monospace;
    font-variant-numeric: tabular-nums;
  }

  /* ==================== SHELL LAYOUT ==================== */
  .dr-shell {
    min-height: 100vh;
    display: flex;
    background: var(--dr-canvas);
  }

  .dr-sidebar {
    position: fixed;
    top: 0;
    left: 0;
    bottom: 0;
    width: var(--dr-sidebar-w);
    z-index: 1040;
    background: var(--dr-surface);
    border-right: 1px solid var(--dr-border);
    display: flex;
    flex-direction: column;
    padding: 18px 14px 14px;
    transition: transform 0.22s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .dr-sidebar-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    background: rgba(17, 28, 21, 0.42);
    z-index: 1035;
  }
  .dr-sidebar-backdrop.open { display: block; }

  .dr-brand {
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 4px 8px 18px;
    margin-bottom: 6px;
    border-bottom: 1px solid var(--dr-border);
    text-decoration: none !important;
  }

  .dr-brand-mark {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--dr-emerald);
    color: #FFFFFF;
    display: grid;
    place-items: center;
    font-weight: 800;
    font-size: 13px;
    letter-spacing: 0.03em;
    flex-shrink: 0;
  }

  .dr-brand-title {
    font-size: 16px;
    font-weight: 800;
    color: var(--dr-ink);
    line-height: 1.15;
    letter-spacing: -0.015em;
  }

  .dr-brand-sub {
    font-size: 11px;
    font-weight: 600;
    color: var(--dr-ink-muted);
    line-height: 1.2;
    margin-top: 1px;
  }

  .dr-nav-scroll {
    flex: 1;
    overflow-y: auto;
    padding-top: 8px;
    scrollbar-width: thin;
  }

  .dr-nav-group-label {
    font-size: 10.5px;
    font-weight: 700;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    color: var(--dr-ink-muted);
    padding: 12px 10px 6px;
  }

  .dr-nav-list {
    display: flex;
    flex-direction: column;
    gap: 3px;
  }

  .dr-nav-link {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    width: 100%;
    padding: 9px 11px;
    border-radius: 8px;
    border: 0;
    background: transparent;
    color: var(--dr-ink-sec);
    font-size: 13.5px;
    font-weight: 600;
    text-align: left;
    text-decoration: none !important;
    white-space: nowrap;
    cursor: pointer;
    transition: background-color 0.15s ease, color 0.15s ease;
  }

  .dr-nav-link-main {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
  }

  .dr-nav-link .material-symbols-outlined {
    font-size: 19px;
    flex-shrink: 0;
    color: var(--dr-ink-muted);
  }

  .dr-nav-link:hover {
    background: var(--dr-subtle);
    color: var(--dr-ink);
  }

  .dr-nav-link:hover .material-symbols-outlined {
    color: var(--dr-emerald);
  }

  .dr-nav-link.is-active {
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
    font-weight: 700;
  }

  .dr-nav-link.is-active .material-symbols-outlined {
    color: var(--dr-emerald);
  }

  .dr-nav-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    font-family: 'Source Code Pro', monospace;
    background: var(--dr-orange);
    color: #FFFFFF;
    flex-shrink: 0;
  }

  .dr-nav-badge.is-soft {
    background: var(--dr-danger-soft);
    color: var(--dr-danger);
  }

  .dr-sidebar-footer {
    margin-top: 12px;
    padding: 12px 10px 4px;
    border-top: 1px solid var(--dr-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 11.5px;
    color: var(--dr-ink-muted);
  }

  .dr-sync-pill {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    font-weight: 600;
    color: var(--dr-ink-sec);
  }

  .dr-sync-dot {
    width: 7px;
    height: 7px;
    border-radius: 9999px;
    background: #16A34A;
    box-shadow: 0 0 0 3px rgba(22, 163, 74, 0.16);
  }

  /* ==================== MAIN & STICKY TOPBAR ==================== */
  .dr-main {
    flex: 1;
    min-width: 0;
    margin-left: var(--dr-sidebar-w);
    display: flex;
    flex-direction: column;
    min-height: 100vh;
  }

  .dr-topbar {
    position: sticky;
    top: 0;
    z-index: 1020;
    height: var(--dr-topbar-h);
    background: var(--dr-surface);
    border-bottom: 1px solid var(--dr-border);
    padding: 0 24px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
  }

  .dr-topbar-left {
    display: flex;
    align-items: center;
    gap: 12px;
    flex: 1;
    max-width: 520px;
    min-width: 0;
  }

  .dr-mobile-menu-btn {
    display: none;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    color: var(--dr-ink);
    cursor: pointer;
    flex-shrink: 0;
  }

  .dr-global-search {
    position: relative;
    flex: 1;
    min-width: 0;
  }

  .dr-global-search-icon {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 18px;
    color: var(--dr-ink-muted);
    pointer-events: none;
  }

  .dr-global-search input {
    width: 100%;
    height: 38px;
    padding: 0 58px 0 36px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    font-family: inherit;
    font-size: 13px;
    color: var(--dr-ink);
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }

  .dr-global-search input:focus {
    outline: none;
    background: var(--dr-surface);
    border-color: var(--dr-emerald);
  }

  .dr-kbd-hint {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    padding: 2px 6px;
    border-radius: 5px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    font-family: 'Source Code Pro', monospace;
    font-size: 11px;
    font-weight: 600;
    color: var(--dr-ink-muted);
    pointer-events: none;
  }

  .dr-global-search-results {
    display: none;
    position: absolute;
    left: 0;
    right: 0;
    top: calc(100% + 6px);
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    box-shadow: 0 12px 28px rgba(17, 28, 21, 0.12);
    max-height: 380px;
    overflow-y: auto;
    z-index: 1050;
  }

  .dr-global-search-results.open { display: block; }

  .dr-gs-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    width: 100%;
    padding: 10px 14px;
    border: 0;
    border-bottom: 1px solid #EEF2EF;
    background: transparent;
    text-align: left;
    text-decoration: none !important;
    color: var(--dr-ink);
    cursor: pointer;
  }
  .dr-gs-item:last-child { border-bottom: 0; }
  .dr-gs-item:hover { background: var(--dr-subtle); }
  .dr-gs-item strong { display: block; font-size: 13px; color: var(--dr-ink); }
  .dr-gs-item small { display: block; font-size: 11.5px; color: var(--dr-ink-muted); }
  .dr-gs-type {
    padding: 3px 8px;
    border-radius: 6px;
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
  }

  .dr-topbar-right {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-shrink: 0;
  }

  .dr-icon-btn {
    position: relative;
    width: 38px;
    height: 38px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    color: var(--dr-ink-sec);
    display: grid;
    place-items: center;
    cursor: pointer;
    text-decoration: none !important;
  }
  .dr-icon-btn:hover { background: var(--dr-subtle); color: var(--dr-ink); }

  .dr-bell-dot {
    position: absolute;
    top: 7px;
    right: 8px;
    width: 8px;
    height: 8px;
    border-radius: 9999px;
    background: var(--dr-orange);
    border: 2px solid #FFFFFF;
  }

  .dr-user-chip {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    padding: 4px 12px 4px 5px;
    border-radius: 9999px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    color: var(--dr-ink);
    text-decoration: none !important;
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
  }
  .dr-user-chip:hover { background: var(--dr-surface-high); color: var(--dr-ink); }

  .dr-user-avatar {
    width: 28px;
    height: 28px;
    border-radius: 9999px;
    background: var(--dr-emerald);
    color: #FFFFFF;
    display: grid;
    place-items: center;
    font-size: 11.5px;
    font-weight: 800;
  }

  .dr-logout-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    height: 36px;
    padding: 0 12px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    color: var(--dr-ink-sec);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    white-space: nowrap;
    cursor: pointer;
  }
  .dr-logout-btn:hover { background: var(--dr-danger-soft); border-color: #FCA5A5; color: var(--dr-danger); }

  .dr-content-area {
    flex: 1;
    padding: 22px 24px 36px;
    max-width: 1560px;
    width: 100%;
    margin: 0 auto;
  }

  /* ==================== BOOTSTRAP / LEGACY /BACKEND HARMONIZATION ==================== */
  .dr-main .content-wrapper {
    margin-left: 0 !important;
    background: transparent !important;
    min-height: auto !important;
  }

  .dr-main .content-header {
    padding: 0 0 14px 0 !important;
  }

  .dr-main .content-header h1 {
    font-size: 22px !important;
    font-weight: 700 !important;
    color: var(--dr-ink) !important;
    letter-spacing: -0.015em;
  }

  .dr-main .content-header h1 small {
    font-size: 13px;
    font-weight: 500;
    color: var(--dr-ink-muted);
  }

  .dr-main .breadcrumb {
    background: transparent;
    padding: 0;
    margin: 0;
    font-size: 12.5px;
  }

  .dr-main .content {
    padding: 0 !important;
  }

  .dr-main .card {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border) !important;
    border-radius: 12px !important;
    box-shadow: none !important;
    margin-bottom: 18px;
  }

  .dr-main .card-header {
    background: var(--dr-surface);
    border-bottom: 1px solid var(--dr-border);
    padding: 14px 18px;
    border-top-left-radius: 12px !important;
    border-top-right-radius: 12px !important;
  }

  .dr-main .card-title {
    font-size: 15px;
    font-weight: 700;
    color: var(--dr-ink);
  }

  .dr-main .card-primary:not(.card-outline) > .card-header {
    background: var(--dr-emerald) !important;
    color: #FFFFFF !important;
  }
  .dr-main .card-primary:not(.card-outline) > .card-header .card-title {
    color: #FFFFFF !important;
  }

  .dr-main .btn {
    border-radius: 8px;
    font-weight: 600;
    font-size: 13px;
  }

  .dr-main .btn-primary, .dr-main .btn-success {
    background-color: var(--dr-emerald) !important;
    border-color: var(--dr-emerald) !important;
    color: #FFFFFF !important;
  }
  .dr-main .btn-primary:hover, .dr-main .btn-success:hover {
    background-color: var(--dr-emerald-dark) !important;
    border-color: var(--dr-emerald-dark) !important;
  }

  .dr-main .btn-info {
    background-color: var(--dr-sage-soft) !important;
    border-color: var(--dr-border) !important;
    color: var(--dr-emerald) !important;
  }

  .dr-main .btn-warning {
    background-color: var(--dr-orange) !important;
    border-color: var(--dr-orange) !important;
    color: #FFFFFF !important;
  }

  .dr-main .table {
    color: var(--dr-ink);
    font-size: 13.5px;
  }

  .dr-main .table thead th {
    background: var(--dr-subtle);
    color: var(--dr-ink-sec);
    font-size: 12px;
    font-weight: 700;
    border-bottom: 1px solid var(--dr-border) !important;
    white-space: nowrap;
  }

  .dr-main .table-bordered td, .dr-main .table-bordered th {
    border-color: #E7EDE8 !important;
    vertical-align: middle;
  }

  .dr-main .form-control, .dr-main .custom-select {
    border-radius: 8px !important;
    border-color: var(--dr-border) !important;
    font-size: 13.5px;
  }

  .dr-main select.dr-native-select {
    width: 100%;
    border: 1px solid var(--dr-border);
    border-radius: 8px;
    padding: 8px 10px;
    background: #FFFFFF;
    font-size: 13.5px;
    color: var(--dr-ink);
  }

  .dr-main .form-control:focus, .dr-main .custom-select:focus {
    border-color: var(--dr-emerald) !important;
    box-shadow: 0 0 0 3px rgba(0, 95, 46, 0.12) !important;
  }

  .dr-main .small-box {
    border-radius: 12px;
    border: 1px solid var(--dr-border);
    box-shadow: none;
  }

  /* ==================== REUSABLE INDUSTRIAL COMPONENTS ==================== */
  .dr-page-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }

  .dr-page-title {
    margin: 0;
    font-size: 22px;
    font-weight: 800;
    color: var(--dr-ink);
    letter-spacing: -0.02em;
  }

  .dr-page-sub {
    margin: 3px 0 0;
    font-size: 13.5px;
    color: var(--dr-ink-muted);
  }

  .dr-head-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .dr-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    height: 38px;
    padding: 0 14px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    color: var(--dr-ink-sec);
    font-family: inherit;
    font-size: 13px;
    font-weight: 600;
    white-space: nowrap;
    text-decoration: none !important;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease;
  }
  .dr-btn:hover { background: var(--dr-subtle); color: var(--dr-ink); }
  .dr-btn-primary {
    background: var(--dr-emerald);
    border-color: var(--dr-emerald);
    color: #FFFFFF !important;
  }
  .dr-btn-primary:hover { background: var(--dr-emerald-dark); border-color: var(--dr-emerald-dark); }
  .dr-btn-orange {
    background: var(--dr-orange);
    border-color: var(--dr-orange);
    color: #FFFFFF !important;
  }
  .dr-btn-sm { height: 32px; padding: 0 11px; font-size: 12px; }

  .dr-subtabs {
    display: inline-flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 6px;
    padding: 4px;
    background: var(--dr-subtle);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    margin-bottom: 16px;
  }

  .dr-subtab {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    color: var(--dr-ink-muted);
    text-decoration: none !important;
    white-space: nowrap;
    transition: background-color 0.15s ease, color 0.15s ease;
  }
  .dr-subtab:hover { color: var(--dr-ink); }
  .dr-subtab.is-active {
    background: var(--dr-surface);
    color: var(--dr-emerald);
    border: 1px solid var(--dr-border);
  }
  .dr-subtab-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 20px;
    height: 20px;
    padding: 0 5px;
    border-radius: 9999px;
    font-size: 11px;
    font-weight: 700;
    line-height: 1;
    font-family: 'Source Code Pro', monospace;
    background: #DC2626;
    color: #FFFFFF;
    flex-shrink: 0;
  }

  .dr-kpi-row {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 18px;
  }

  .dr-kpi-card {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 12px;
    padding: 16px 18px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
  }

  .dr-kpi-label {
    font-size: 12.5px;
    font-weight: 600;
    color: var(--dr-ink-muted);
  }

  .dr-kpi-value {
    font-size: 26px;
    font-weight: 800;
    color: var(--dr-ink);
    line-height: 1.15;
    margin-top: 6px;
    font-variant-numeric: tabular-nums;
  }

  .dr-kpi-sub {
    font-size: 11.5px;
    color: var(--dr-ink-muted);
    margin-top: 4px;
  }

  .dr-kpi-icon {
    width: 38px;
    height: 38px;
    border-radius: 10px;
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }

  .dr-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 700;
    white-space: nowrap;
  }
  .dr-pill-success { background: #DCFCE7; color: #0D7A3E; }
  .dr-pill-warn { background: #FEF3C7; color: #B45309; }
  .dr-pill-danger { background: #FFDAD6; color: #BA1A1A; }
  .dr-pill-info { background: #E0F2FE; color: #0369A1; }
  .dr-pill-neutral { background: var(--dr-subtle); color: var(--dr-ink-sec); }

  .dr-footer-bar {
    padding: 14px 24px;
    border-top: 1px solid var(--dr-border);
    background: var(--dr-surface);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12px;
    color: var(--dr-ink-muted);
  }

  @media (max-width: 960px) {
    .dr-sidebar {
      transform: translateX(-100%);
    }
    .dr-sidebar.open {
      transform: translateX(0);
    }
    .dr-main {
      margin-left: 0;
    }
    .dr-mobile-menu-btn {
      display: inline-flex;
    }
    .dr-kpi-row {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .dr-user-chip .dr-user-meta {
      display: none;
    }
  }

  @media (max-width: 600px) {
    .dr-topbar { padding: 0 10px; gap: 6px; }
    .dr-topbar-left { gap: 6px; }
    .dr-topbar-right { gap: 5px; }
    .dr-mobile-menu-btn, .dr-icon-btn, .dr-logout-btn { width: 34px; height: 34px; padding: 0; justify-content: center; }
    .dr-global-search input { height: 34px; padding: 0 8px 0 30px; font-size: 12.5px; }
    .dr-global-search-icon { left: 8px; font-size: 16px; }
    .dr-user-chip { padding: 2px; }
    .dr-logout-btn span:not(.material-symbols-outlined) { display: none; }
    .dr-content-area { padding: 16px 14px 28px; }
    .dr-kpi-row { grid-template-columns: 1fr; }
    .dr-kbd-hint { display: none; }
  }
</style>
