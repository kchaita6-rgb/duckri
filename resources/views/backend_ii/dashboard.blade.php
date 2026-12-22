<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>DRD Backend II — แผนผลิตและปฏิบัติการ</title>
  <link rel="icon" type="image/png" href="{{ asset('frontend/img/Logo 2-02.png') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Noto+Sans+Thai:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap">
  <link rel="stylesheet" href="{{ asset('backend_ii_assets/css/backend_ii.css') }}?v=20261222c">
</head>
<body class="ii-app-body">
  <canvas class="ii-dot-grid-canvas" id="iiDotGridCanvas" data-dot-mode="dashboard" aria-hidden="true"></canvas>
  {{-- Cinematic Circular Iris Entrance Curtain (DRD Logo -> radial reveal from top-left) --}}
  <div class="ii-iris-overlay" id="iiIrisOverlay" aria-hidden="true">
    <div class="ii-iris-emblem">
      <img src="{{ asset('frontend/img/Logo 2-02.png') }}" alt="">
      <span class="ii-iris-ring"></span>
    </div>
  </div>
  <header class="ii-mobile-bar" id="mobileTopBar">
    <div class="ii-mb-left">
      <button type="button" class="ii-mb-icon-btn" id="mobileBackBtn" aria-label="ย้อนกลับ" hidden>
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
      </button>
      <div class="ii-mb-brand" id="mobileBrandMark">
        <img src="{{ asset('frontend/img/Logo 2-02.png') }}" alt="DRD">
      </div>
      <div class="ii-mb-titles">
        <strong id="mobileViewTitle">ภาพรวมแผนงาน</strong>
        <span id="mobileViewSubtitle">Backend II · Live</span>
      </div>
    </div>
    <div class="ii-mb-actions">
      <button type="button" class="ii-mb-icon-btn" id="mobileSearchBtn" aria-label="ค้นหา">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
      </button>
      <button type="button" class="ii-mb-icon-btn is-bell" id="mobileBellBtn" aria-label="งานต้องติดตามด่วน">
        <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
        <span class="ii-mb-badge" id="mobileBellBadge" hidden>0</span>
      </button>
      <button type="button" class="ii-mb-icon-btn ii-hamburger-btn" id="mobileMenuBtn" aria-label="เปิดเมนู" aria-expanded="false" aria-controls="mobileMorphMenu">
        <span class="ii-hamburger" aria-hidden="true"><i></i><i></i><i></i></span>
      </button>
    </div>
  </header>
  <div class="ii-backdrop" id="sidebarBackdrop"></div>

  {{-- Mobile Fullscreen Hamburger Morph Overlay (circle expands from ☰ center) --}}
  <div class="ii-morph-menu" id="mobileMorphMenu" role="dialog" aria-modal="true" aria-label="เมนูหลักมือถือ" aria-hidden="true">
    <div class="ii-morph-surface">
      <div class="ii-morph-head">
        <div class="ii-morph-brand">
          <div class="ii-morph-brand-mark">
            <img src="{{ asset('frontend/img/Logo 2-02.png') }}" alt="DRD">
          </div>
          <div>
            <strong>Duck Riders</strong>
            <span>Backend II · Schedule</span>
          </div>
        </div>
        <button type="button" class="ii-morph-close" id="morphCloseBtn" aria-label="ปิดเมนู">
          <span class="ii-hamburger is-open" aria-hidden="true"><i></i><i></i><i></i></span>
        </button>
      </div>

      <nav class="ii-morph-links" id="morphNav" aria-label="รายการหน้าหลัก">
        <button type="button" class="ii-morph-link is-active" data-view="overview" style="--i:0">
          <span class="ml-txt">ภาพรวมแผนงาน</span>
          <span class="ml-badge is-danger" id="morphBadgeDelayed" hidden>0</span>
        </button>
        <button type="button" class="ii-morph-link" data-view="schedule" style="--i:1">
          <span class="ml-txt">ตารางงาน P/M/T</span>
          <span class="ml-badge" id="morphBadgeJobs">0</span>
        </button>
        <button type="button" class="ii-morph-link" data-view="gantt" style="--i:2">
          <span class="ml-txt">Master Gantt</span>
        </button>
        @if($canViewBudget)
        <button type="button" class="ii-morph-link" data-view="serials" style="--i:3">
          <span class="ml-txt">Serial เครื่องจักร</span>
          <span class="ml-badge" id="morphBadgeSerials">0</span>
        </button>
        <button type="button" class="ii-morph-link" data-view="documents" style="--i:4">
          <span class="ml-txt">พิมพ์ / บาร์โค้ด</span>
        </button>
        <button type="button" class="ii-morph-link" data-view="customers" style="--i:5">
          <span class="ml-txt">ลูกค้า &amp; Alias</span>
        </button>
        @endif
        @if(in_array($role, ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true))
        <button type="button" class="ii-morph-link" data-view="suppliers" style="--i:6">
          <span class="ml-txt">ซับฯ / ร้านเงินสด</span>
        </button>
        @endif
        @if($canImportExcel)
        <button type="button" class="ii-morph-link" data-view="import" style="--i:7">
          <span class="ml-txt">นำเข้า Excel</span>
        </button>
        @endif
        <button type="button" class="ii-morph-link" data-view="settings" style="--i:8">
          <span class="ml-txt">วันหยุด / ตั้งค่า</span>
        </button>
      </nav>

      <div class="ii-morph-foot" style="--i:9">
        <div class="ii-morph-user">
          <div class="ii-morph-avatar">{{ mb_substr($displayName, 0, 1) }}</div>
          <div class="ii-morph-umeta">
            <strong>{{ $displayName }}</strong>
            <span>{{ $roleLabel }}</span>
          </div>
        </div>
        <div class="ii-morph-foot-actions">
          <a class="ii-morph-pill" href="{{ url('/backend/dashboard') }}">/backend เดิม</a>
          <form method="POST" action="{{ url('/backend_II/logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="ii-morph-pill is-logout">ออกจากระบบ</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <div class="ii-shell">
    {{-- LEFT FLOATING SIDEBAR --}}
    <aside class="ii-panel ii-sidebar" id="sidebarPanel" aria-label="เมนูหลัก Backend II">
      <div class="ii-brand-block">
        <div class="ii-brand-mark">
          <img src="{{ asset('frontend/img/Logo 2-02.png') }}" alt="DRD">
        </div>
        <div class="ii-brand-text">
          <strong>Duck Riders</strong>
          <span>Backend II · Schedule</span>
        </div>
      </div>

      <nav class="ii-nav-group" id="primaryNav">
        <div class="ii-nav-pill" id="navPill" aria-hidden="true"></div>
        <button type="button" class="ii-nav-btn is-active" data-view="overview">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
          <span class="ii-nav-label">ภาพรวมแผนงาน</span>
          <span class="ii-nav-badge is-danger" id="badgeDelayed" hidden>0</span>
        </button>

        <button type="button" class="ii-nav-btn" data-view="schedule">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="3" x2="9" y2="21"/></svg>
          <span class="ii-nav-label">ตารางงาน P/M/T</span>
          <span class="ii-nav-badge is-soft" id="badgeTotalJobs">0</span>
        </button>

        <button type="button" class="ii-nav-btn" data-view="gantt">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="15" y2="6"/><line x1="7" y1="12" x2="21" y2="12"/><line x1="5" y1="18" x2="17" y2="18"/></svg>
          <span class="ii-nav-label">Master Gantt</span>
        </button>

        @if($canViewBudget)
        <button type="button" class="ii-nav-btn" data-view="serials">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>
          <span class="ii-nav-label">Serial เครื่องจักร</span>
          <span class="ii-nav-badge is-soft" id="badgeSerials">0</span>
        </button>

        <button type="button" class="ii-nav-btn" data-view="documents">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
          <span class="ii-nav-label">พิมพ์ / บาร์โค้ด</span>
          <span class="ii-nav-badge" id="badgeDocs" hidden>0</span>
        </button>

        <button type="button" class="ii-nav-btn" data-view="customers">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
          <span class="ii-nav-label">ลูกค้า & รวม Alias</span>
        </button>
        @endif

        @if(in_array($role, ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'], true))
        <button type="button" class="ii-nav-btn" data-view="suppliers">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
          <span class="ii-nav-label">ซับฯ / ร้านเงินสด</span>
        </button>
        @endif

        @if($canImportExcel)
        <button type="button" class="ii-nav-btn" data-view="import">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
          <span class="ii-nav-label">นำเข้า Excel (.xlsx)</span>
        </button>
        @endif
      </nav>

      <div class="ii-nav-sep"></div>

      <nav class="ii-nav-group">
        <button type="button" class="ii-nav-btn" data-view="settings">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 1 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 1 1-2.83-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1 0-4h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 1 1 2.83-2.83l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 4 0v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 1 1 2.83 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9c.26.604.852.997 1.51 1H21a2 2 0 0 1 0 4h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
          <span class="ii-nav-label">วันหยุด / ตั้งค่า</span>
        </button>

        <a class="ii-nav-btn" href="{{ url('/backend/dashboard') }}">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 18 9 12 15 6"/></svg>
          <span class="ii-nav-label">กลับไป /backend เดิม</span>
        </a>
      </nav>

      <div class="ii-sidebar-footer">
        <div id="nextDeliveryCard" class="ii-next-delivery" hidden>
          <div class="nd-cap">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
            <span id="ndCap">กำหนดส่งถัดไป</span>
          </div>
          <div class="nd-title" id="ndTitle">—</div>
          <div class="nd-meta" id="ndMeta">—</div>
        </div>

        <div class="ii-user-chip">
          <div class="ii-avatar">{{ mb_substr($displayName, 0, 1) }}</div>
          <div class="ii-user-meta">
            <strong>{{ $displayName }}</strong>
            <span>{{ $roleLabel }}</span>
          </div>
          <form method="POST" action="{{ url('/backend_II/logout') }}" style="margin:0">
            @csrf
            <button type="submit" class="ii-btn ii-btn-ghost ii-btn-sm" title="ออกจากระบบ" aria-label="ออกจากระบบ">
              <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
            </button>
          </form>
        </div>
      </div>
    </aside>

    {{-- CENTER FLOATING WORKSPACE PANEL --}}
    <main class="ii-panel ii-workspace">
      <header class="ii-topbar">
        <div class="ii-topbar-title">
          <h1 id="viewTitle">ภาพรวมแผนงาน</h1>
          <p id="viewSubtitle">กำลังโหลดข้อมูลจากฐานข้อมูลจริง...</p>
        </div>
        <div class="ii-topbar-actions">
          <button type="button" class="ii-search-trigger" id="cmdSearchBtn">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <span>ค้นหางาน / PO / ลูกค้า</span>
            <span class="ii-kbd">Ctrl+K</span>
          </button>
          @if($canInlineEdit)
          <button type="button" class="ii-btn ii-btn-primary" id="btnNewJob">
            <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
            สร้างงานใหม่
          </button>
          @endif
        </div>
      </header>

      <section class="ii-view-host" id="viewHost" aria-live="polite">
        <div class="ii-loading-pulse">
          <div class="ii-skel" style="height:84px"></div>
          <div class="ii-skel"></div>
          <div class="ii-skel"></div>
          <div class="ii-skel"></div>
        </div>
      </section>
    </main>

    {{-- RIGHT FLOATING UTILITY RAIL --}}
    <aside class="ii-rail" aria-label="เป้าหมายและรายการเร่งด่วน">
      @if($canViewBudget)
      <section class="ii-rail-card" id="targetGaugeCard">
        <div class="ii-rail-head">
          <h2>เป้าหมายส่งมอบ</h2>
          <span class="ii-pill-tag" id="targetModeTag">Auto</span>
        </div>
        <div class="ii-gauge-wrap">
          <svg class="ii-gauge-svg" viewBox="0 0 220 124" id="gaugeSvg" aria-label="กราฟสัดส่วนเป้าหมายส่งมอบ">
            <path class="ii-gauge-arc" d="M 24 110 A 86 86 0 0 1 196 110" stroke="#EAF1EC"/>
            <path id="arcP" class="ii-gauge-arc" d="M 24 110 A 86 86 0 0 1 196 110" stroke="#00703C" stroke-dasharray="0 999"/>
            <path id="arcM" class="ii-gauge-arc" d="M 24 110 A 86 86 0 0 1 196 110" stroke="#7C3AED" stroke-dasharray="0 999"/>
            <path id="arcT" class="ii-gauge-arc" d="M 24 110 A 86 86 0 0 1 196 110" stroke="#EB651B" stroke-dasharray="0 999"/>
          </svg>
          <div class="ii-gauge-center">
            <div class="g-big" id="gaugePercent">—</div>
            <div class="g-sub" id="gaugeSub">—</div>
          </div>
        </div>
        <div class="ii-legend-list" id="gaugeLegend"></div>
        <div style="display:flex;gap:8px">
          <button type="button" class="ii-btn ii-btn-green ii-btn-block" id="btnAdjustTarget">ปรับเป้าหมาย</button>
          <a class="ii-btn" id="btnExportCsv" href="{{ route('backend.drd.export_jobs_csv') }}" title="ส่งออก CSV เปิดใน Excel">CSV</a>
        </div>
      </section>
      @endif

      <section class="ii-rail-card" id="actionQueueCard">
        <div class="ii-rail-head">
          <h2>ต้องติดตามด่วน</h2>
          <span class="ii-pill-tag is-orange" id="queueCountTag">0</span>
        </div>
        <div class="ii-queue-list" id="queueList">
          <div class="ii-skel" style="height:64px"></div>
        </div>
      </section>
    </aside>
  </div>

  @if($canInlineEdit)
  <button type="button" class="ii-mobile-fab" id="mobileFab" aria-label="สร้างงานใหม่" hidden>
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
    <span id="mobileFabLabel">งานใหม่</span>
  </button>
  @endif

  <nav class="ii-bottom-nav" id="mobileBottomNav" aria-label="เมนูหลักมือถือ">
    <button type="button" class="ii-bn-btn is-active" data-view="overview">
      <span class="ii-bn-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>
      </span>
      <span class="ii-bn-lbl">ภาพรวม</span>
    </button>
    <button type="button" class="ii-bn-btn" data-view="schedule">
      <span class="ii-bn-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="17" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="3" y1="15" x2="21" y2="15"/><line x1="9" y1="4" x2="9" y2="21"/></svg>
      </span>
      <span class="ii-bn-lbl">ตารางงาน</span>
    </button>
    <button type="button" class="ii-bn-btn" data-view="gantt">
      <span class="ii-bn-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><line x1="3" y1="6" x2="15" y2="6"/><line x1="7" y1="12" x2="21" y2="12"/><line x1="5" y1="18" x2="17" y2="18"/></svg>
      </span>
      <span class="ii-bn-lbl">Gantt</span>
    </button>
    @if($canViewBudget)
    <button type="button" class="ii-bn-btn" data-view="documents">
      <span class="ii-bn-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
      </span>
      <span class="ii-bn-lbl">พิมพ์</span>
    </button>
    @endif
    <button type="button" class="ii-bn-btn" data-view="more">
      <span class="ii-bn-ico">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="5" cy="12" r="1.4"/><circle cx="12" cy="12" r="1.4"/><circle cx="19" cy="12" r="1.4"/></svg>
      </span>
      <span class="ii-bn-lbl">เพิ่มเติม</span>
    </button>
  </nav>

  <div id="modalRoot"></div>
  <div id="toastRoot" class="ii-toast-root" aria-live="polite"></div>

  <script>
    window.__DRD_II_CONFIG__ = {
      csrfToken: @json(csrf_token()),
      apiBase: @json(url('/backend/api')),
      exportCsvUrl: @json(route('backend.drd.export_jobs_csv')),
      printBarcodeUrl: @json(route('backend.drd.print_barcode')),
      printAddressBase: @json(url('/backend/drd/print/address-label')),
      printDoBase: @json(url('/backend/drd/print/delivery-order')),
      printSrBase: @json(url('/backend/drd/print/service-report')),
      importExcelUrl: @json(route('backend.drd.import_schedule_excel')),
      saveTargetUrl: @json(route('backend_ii.save_target')),
      legacyUrl: @json(url('/backend/dashboard')),
      logoutUrl: @json(url('/backend_II/logout')),
      role: @json($role),
      roleLabel: @json($roleLabel),
      displayName: @json($displayName),
      email: @json($email),
      canViewBudget: @json((bool) $canViewBudget),
      canInlineEdit: @json((bool) $canInlineEdit),
      canManageTarget: @json((bool) $canManageTarget),
      canImportExcel: @json((bool) $canImportExcel),
      targetMode: @json($targetMode),
      customTargetValue: @json($customTargetValue),
      initialView: @json($initialView),
    };
  </script>
  <script src="{{ asset('backend_ii_assets/js/backend_ii_dots.js') }}?v=20261221q"></script>
  <script src="{{ asset('backend_ii_assets/js/backend_ii_app.js') }}?v=20261222c"></script>
</body>
</html>
