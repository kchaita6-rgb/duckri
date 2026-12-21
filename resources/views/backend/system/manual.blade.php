{{--
  ไฟล์: resources/views/backend/system/manual.blade.php
  หน้าที่: หน้าคู่มือการใช้งานระบบหลังบ้านฉบับละเอียด (Operations & Admin Manual) ครบ 11 หมวด พร้อมช่องค้นหา ตัวกรองตามบทบาท ปุ่มดาวน์โหลด PDF V2.0 และปุ่มพิมพ์
  Layout: backend.layouts.dashboard
  ตัวแปรที่รับเข้ามา: $staffName, $staffPosition, $userType, $drdRole, $roleLabel
--}}
@extends('backend.layouts.dashboard')

@section('title', 'คู่มือการใช้งานระบบหลังบ้านโดยละเอียด — DuckRiders Industrial Console')

@push('styles')
<style>
  .dr-manual-hero {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    padding: 22px 24px;
    margin-bottom: 18px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 20px;
    flex-wrap: wrap;
  }

  .dr-manual-hero-copy {
    max-width: 72ch;
  }

  .dr-manual-hero h1 {
    margin: 0 0 6px;
    font-size: 24px;
    font-weight: 800;
    color: var(--dr-ink);
    letter-spacing: -0.02em;
  }

  .dr-manual-hero p {
    margin: 0;
    font-size: 14px;
    line-height: 1.65;
    color: var(--dr-ink-sec);
  }

  .dr-manual-meta-strip {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 12px;
  }

  .dr-manual-toolbar {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 12px;
    padding: 14px 16px;
    margin-bottom: 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
  }

  .dr-manual-search-box {
    position: relative;
    flex: 1 1 280px;
    min-width: 220px;
  }

  .dr-manual-search-box .material-symbols-outlined {
    position: absolute;
    left: 11px;
    top: 50%;
    transform: translateY(-50%);
    font-size: 19px;
    color: var(--dr-ink-muted);
    pointer-events: none;
  }

  .dr-manual-search-box input {
    width: 100%;
    height: 40px;
    padding: 0 36px 0 38px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    font-family: inherit;
    font-size: 13.5px;
    color: var(--dr-ink);
  }

  .dr-manual-search-box input:focus {
    outline: none;
    background: var(--dr-surface);
    border-color: var(--dr-emerald);
    box-shadow: 0 0 0 3px rgba(0, 95, 46, 0.12);
  }

  .dr-manual-search-clear {
    position: absolute;
    right: 8px;
    top: 50%;
    transform: translateY(-50%);
    width: 24px;
    height: 24px;
    border-radius: 6px;
    border: 0;
    background: transparent;
    color: var(--dr-ink-muted);
    cursor: pointer;
    display: none;
    align-items: center;
    justify-content: center;
    font-size: 16px;
  }

  .dr-manual-search-clear.is-visible {
    display: inline-flex;
  }

  .dr-manual-role-chips {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
  }

  .dr-role-chip {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    height: 34px;
    padding: 0 12px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    color: var(--dr-ink-sec);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
  }

  .dr-role-chip:hover {
    background: var(--dr-subtle);
    color: var(--dr-ink);
  }

  .dr-role-chip.is-active {
    background: var(--dr-emerald);
    border-color: var(--dr-emerald);
    color: #FFFFFF;
  }

  .dr-manual-layout {
    display: grid;
    grid-template-columns: 268px minmax(0, 1fr);
    gap: 22px;
    align-items: start;
  }

  .dr-manual-toc {
    position: sticky;
    top: calc(var(--dr-topbar-h) + 16px);
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 12px;
    padding: 14px 12px;
    max-height: calc(100vh - var(--dr-topbar-h) - 32px);
    overflow-y: auto;
  }

  .dr-manual-toc-title {
    font-size: 12px;
    font-weight: 700;
    color: var(--dr-ink-muted);
    padding: 2px 10px 10px;
    border-bottom: 1px solid var(--dr-border);
    margin-bottom: 8px;
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .dr-toc-list {
    list-style: none;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 3px;
  }

  .dr-toc-link {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 8px 10px;
    border-radius: 8px;
    color: var(--dr-ink-sec);
    font-size: 13px;
    font-weight: 600;
    text-decoration: none !important;
    line-height: 1.35;
    transition: background-color 0.15s ease, color 0.15s ease;
  }

  .dr-toc-link:hover {
    background: var(--dr-subtle);
    color: var(--dr-ink);
  }

  .dr-toc-link.is-active {
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
    font-weight: 700;
  }

  .dr-toc-link.is-hidden {
    display: none;
  }

  .dr-toc-num {
    font-family: 'Source Code Pro', monospace;
    font-size: 11px;
    font-weight: 700;
    color: var(--dr-ink-muted);
    min-width: 20px;
  }

  .dr-toc-link.is-active .dr-toc-num {
    color: var(--dr-emerald);
  }

  .dr-manual-body {
    display: flex;
    flex-direction: column;
    gap: 20px;
    min-width: 0;
  }

  .dr-manual-section {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    padding: 24px 26px;
    scroll-margin-top: calc(var(--dr-topbar-h) + 18px);
  }

  .dr-manual-section.is-hidden {
    display: none;
  }

  .dr-sec-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    padding-bottom: 14px;
    border-bottom: 1px solid var(--dr-border);
    margin-bottom: 18px;
  }

  .dr-sec-title-wrap {
    display: flex;
    align-items: flex-start;
    gap: 12px;
  }

  .dr-sec-icon {
    width: 40px;
    height: 40px;
    border-radius: 10px;
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }

  .dr-sec-title-wrap h2 {
    margin: 0;
    font-size: 19px;
    font-weight: 800;
    color: var(--dr-ink);
    letter-spacing: -0.015em;
  }

  .dr-sec-title-wrap p {
    margin: 4px 0 0;
    font-size: 13.5px;
    color: var(--dr-ink-muted);
    max-width: 68ch;
  }

  .dr-manual-prose {
    max-width: 72ch;
    font-size: 14px;
    line-height: 1.7;
    color: var(--dr-ink-sec);
  }

  .dr-manual-prose p {
    margin: 0 0 12px;
  }

  .dr-manual-subhead {
    margin: 22px 0 10px;
    font-size: 15.5px;
    font-weight: 800;
    color: var(--dr-ink);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .dr-manual-subhead:first-child {
    margin-top: 0;
  }

  .dr-manual-steps {
    list-style: none;
    margin: 12px 0 16px;
    padding: 0;
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-width: 72ch;
  }

  .dr-manual-steps li {
    display: grid;
    grid-template-columns: 28px minmax(0, 1fr);
    gap: 12px;
    align-items: start;
    padding: 12px 14px;
    border-radius: 10px;
    background: var(--dr-canvas);
    border: 1px solid var(--dr-border);
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--dr-ink-sec);
  }

  .dr-step-num {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    background: var(--dr-emerald);
    color: #FFFFFF;
    font-family: 'Source Code Pro', monospace;
    font-size: 12.5px;
    font-weight: 700;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }

  .dr-manual-bullets {
    margin: 8px 0 14px;
    padding-left: 20px;
    max-width: 72ch;
    font-size: 13.5px;
    line-height: 1.7;
    color: var(--dr-ink-sec);
  }

  .dr-manual-bullets li {
    margin-bottom: 6px;
  }

  .dr-callout {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    padding: 13px 16px;
    border-radius: 10px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    margin: 14px 0;
    max-width: 72ch;
    font-size: 13.5px;
    line-height: 1.6;
    color: var(--dr-ink-sec);
  }

  .dr-callout.is-tip {
    background: var(--dr-sage-soft);
    border-color: #B7DFC5;
  }

  .dr-callout.is-warn {
    background: var(--dr-orange-soft);
    border-color: #F7C7AB;
  }

  .dr-callout .material-symbols-outlined {
    font-size: 20px;
    flex-shrink: 0;
    margin-top: 2px;
  }

  .dr-callout.is-tip .material-symbols-outlined { color: var(--dr-emerald); }
  .dr-callout.is-warn .material-symbols-outlined { color: var(--dr-orange); }

  .dr-manual-table-wrap {
    overflow-x: auto;
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    margin: 12px 0 16px;
  }

  .dr-manual-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
    background: var(--dr-surface);
  }

  .dr-manual-table th {
    background: var(--dr-subtle);
    color: var(--dr-ink-sec);
    font-size: 12px;
    font-weight: 700;
    text-align: left;
    padding: 10px 12px;
    border-bottom: 1px solid var(--dr-border);
    white-space: nowrap;
  }

  .dr-manual-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #E7EDE8;
    color: var(--dr-ink-sec);
    vertical-align: top;
    line-height: 1.55;
  }

  .dr-manual-table tr:last-child td {
    border-bottom: 0;
  }

  .dr-kbd {
    display: inline-block;
    padding: 1px 6px;
    border-radius: 5px;
    border: 1px solid var(--dr-border-strong);
    background: var(--dr-surface);
    font-family: 'Source Code Pro', monospace;
    font-size: 11.5px;
    font-weight: 600;
    color: var(--dr-ink);
  }

  .dr-flow-diagram {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    margin: 14px 0 18px;
    padding: 14px;
    background: var(--dr-canvas);
    border: 1px solid var(--dr-border);
    border-radius: 12px;
  }

  .dr-flow-node {
    position: relative;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    padding: 12px;
  }

  .dr-flow-node strong {
    display: block;
    font-size: 13px;
    color: var(--dr-ink);
    margin-bottom: 4px;
  }

  .dr-flow-node small {
    display: block;
    font-size: 12px;
    line-height: 1.45;
    color: var(--dr-ink-muted);
  }

  .dr-flow-stage {
    font-family: 'Source Code Pro', monospace;
    font-size: 11px;
    font-weight: 700;
    color: var(--dr-emerald);
    margin-bottom: 4px;
  }

  .dr-ref-tabs {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin: 12px 0;
  }

  .dr-ref-tab-btn {
    padding: 7px 12px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    color: var(--dr-ink-sec);
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    cursor: pointer;
  }

  .dr-ref-tab-btn.is-active {
    background: var(--dr-emerald);
    border-color: var(--dr-emerald);
    color: #FFFFFF;
  }

  .dr-ref-tab-panel {
    display: none;
  }

  .dr-ref-tab-panel.is-active {
    display: block;
  }

  .dr-faq-list {
    display: flex;
    flex-direction: column;
    gap: 10px;
    max-width: 72ch;
  }

  .dr-faq-item {
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    background: var(--dr-canvas);
    overflow: hidden;
  }

  .dr-faq-item summary {
    list-style: none;
    cursor: pointer;
    padding: 13px 16px;
    font-size: 14px;
    font-weight: 700;
    color: var(--dr-ink);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  .dr-faq-item summary::-webkit-details-marker {
    display: none;
  }

  .dr-faq-item[open] summary {
    background: var(--dr-surface);
    border-bottom: 1px solid var(--dr-border);
    color: var(--dr-emerald);
  }

  .dr-faq-answer {
    padding: 13px 16px;
    background: var(--dr-surface);
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--dr-ink-sec);
  }

  .dr-manual-empty {
    display: none;
    background: var(--dr-surface);
    border: 1px dashed var(--dr-border-strong);
    border-radius: 12px;
    padding: 36px 20px;
    text-align: center;
    color: var(--dr-ink-muted);
  }

  .dr-manual-empty.is-visible {
    display: block;
  }

  .dr-kpi-formula {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 10px;
    margin: 12px 0 16px;
  }

  .dr-kpi-weight-box {
    background: var(--dr-canvas);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    padding: 12px;
  }

  .dr-kpi-weight-box strong {
    display: block;
    font-size: 20px;
    font-weight: 800;
    color: var(--dr-emerald);
    font-family: 'Source Code Pro', monospace;
  }

  .dr-kpi-weight-box span {
    display: block;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--dr-ink);
    margin-top: 2px;
  }

  .dr-kpi-weight-box small {
    display: block;
    font-size: 11.5px;
    color: var(--dr-ink-muted);
    margin-top: 4px;
    line-height: 1.4;
  }

  .dr-figure {
    margin: 14px 0 18px;
    max-width: 72ch;
    border: 1px solid var(--dr-border);
    border-radius: 12px;
    background: var(--dr-canvas);
    overflow: hidden;
  }

  .dr-figure-btn {
    display: block;
    width: 100%;
    padding: 0;
    border: 0;
    background: #FFFFFF;
    cursor: zoom-in;
    position: relative;
    text-align: left;
  }

  .dr-figure-btn img {
    display: block;
    width: 100%;
    height: auto;
    border-bottom: 1px solid var(--dr-border);
  }

  .dr-figure-zoom-badge {
    position: absolute;
    right: 10px;
    bottom: 10px;
    display: inline-flex;
    align-items: center;
    gap: 4px;
    padding: 4px 9px;
    border-radius: 7px;
    background: rgba(17, 28, 21, 0.76);
    color: #FFFFFF;
    font-size: 11.5px;
    font-weight: 600;
    pointer-events: none;
  }

  .dr-figure-zoom-badge .material-symbols-outlined {
    font-size: 15px;
  }

  .dr-figure-caption {
    padding: 10px 14px;
    font-size: 12.5px;
    line-height: 1.5;
    color: var(--dr-ink-sec);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
  }

  .dr-figure-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
    margin: 14px 0 18px;
  }

  .dr-figure-grid .dr-figure {
    margin: 0;
    max-width: none;
  }

  .dr-lightbox {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2000;
    background: rgba(17, 28, 21, 0.82);
    padding: 20px;
    align-items: center;
    justify-content: center;
  }

  .dr-lightbox.is-open {
    display: flex;
  }

  .dr-lightbox-dialog {
    background: var(--dr-surface);
    border-radius: 14px;
    border: 1px solid var(--dr-border);
    max-width: min(1240px, 95vw);
    max-height: 92vh;
    display: flex;
    flex-direction: column;
    overflow: hidden;
  }

  .dr-lightbox-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 12px 16px;
    border-bottom: 1px solid var(--dr-border);
    background: var(--dr-surface);
  }

  .dr-lightbox-title {
    margin: 0;
    font-size: 14px;
    font-weight: 700;
    color: var(--dr-ink);
  }

  .dr-lightbox-close {
    width: 34px;
    height: 34px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    color: var(--dr-ink);
    font-size: 18px;
    line-height: 1;
    cursor: pointer;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }

  .dr-lightbox-body {
    overflow: auto;
    background: var(--dr-canvas);
    padding: 12px;
  }

  .dr-lightbox-body img {
    display: block;
    width: 100%;
    height: auto;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
  }

  @media (max-width: 1100px) {
    .dr-figure-grid {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 1100px) {
    .dr-manual-layout {
      grid-template-columns: 1fr;
    }
    .dr-manual-toc {
      position: static;
      max-height: none;
    }
    .dr-toc-list {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 4px;
    }
    .dr-flow-diagram {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .dr-kpi-formula {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
  }

  @media (max-width: 640px) {
    .dr-manual-section {
      padding: 18px 16px;
    }
    .dr-toc-list,
    .dr-flow-diagram,
    .dr-kpi-formula {
      grid-template-columns: 1fr;
    }
  }

  @media print {
    .dr-sidebar,
    .dr-topbar,
    .dr-footer-bar,
    .dr-manual-toolbar,
    .dr-manual-toc,
    .dr-head-actions,
    .dr-sec-head .dr-btn,
    .dr-figure-zoom-badge,
    .dr-lightbox {
      display: none !important;
    }
    .dr-main {
      margin-left: 0 !important;
    }
    .dr-content-area {
      padding: 0 !important;
      max-width: 100% !important;
    }
    .dr-manual-layout {
      display: block !important;
    }
    .dr-manual-section {
      display: block !important;
      break-inside: avoid;
      border-color: #CBD5E1;
      margin-bottom: 14px;
    }
    .dr-ref-tab-panel {
      display: block !important;
      margin-bottom: 10px;
    }
  }
</style>
@endpush

{{-- ส่วนหัวคู่มือ แถบค้นหา ตัวกรองบทบาท (all/admin/pm/store ฯลฯ) และเนื้อหาคู่มือ 11 หมวด --}}
@section('content')
  <div class="dr-manual-hero">
    <div class="dr-manual-hero-copy">
      <h1>คู่มือการใช้งานระบบหลังบ้าน (Operations &amp; Admin Manual)</h1>
      <p>
        คู่มือปฏิบัติงานฉบับละเอียดสำหรับ DuckRiders Industrial Console (<code class="dr-code">/backend</code>)
        ครอบคลุมตั้งแต่การเข้าสู่ระบบ การควบคุมโปรเจกต์วิศวกรรม คลังอะไหล่และสูตร BOM การจัดการคำสั่งซื้อ-ใบเสนอราคา
        ซิงก์สถานะ <code class="dr-code">/purchase_history</code> ไปจนถึง Audit Logs ระบบจำลอง Sandbox ผู้ช่วย Typhoon AI และสิทธิ์ผู้ใช้งาน
      </p>
      <div class="dr-manual-meta-strip">
        <span class="dr-pill dr-pill-success">ผู้ใช้งานปัจจุบัน: {{ $staffName }}@if(!empty($staffPosition)) ({{ $staffPosition }})@endif</span>
        <span class="dr-pill dr-pill-info font-mono-code">
          Laravel Role: {{ $userType === 8 ? '8 (Programmer)' : '4 (Master Admin)' }}
        </span>
        <span class="dr-pill dr-pill-neutral font-mono-code">Unified Role: {{ $drdRole }} ({{ $roleLabel ?? $drdRole }})</span>
        <span class="dr-pill dr-pill-neutral" id="manualVisibleCount">แสดงครบ 11 หมวด</span>
      </div>
    </div>

    <div class="dr-head-actions">
      <a href="/backend/dashboard" class="dr-btn">
        <span class="material-symbols-outlined" style="font-size:17px;">dashboard</span>
        <span>กลับหน้าภาพรวม</span>
      </a>
      <a href="{{ asset('backend/docs/DRD_Backend_Dashboard_User_Manual_V2.0_TH.pdf') }}" download="DRD_Backend_Dashboard_User_Manual_V2.0_TH.pdf" class="dr-btn dr-btn-primary">
        <span class="material-symbols-outlined" style="font-size:17px;">download</span>
        <span>ดาวน์โหลดคู่มือ V2.0 (PDF)</span>
      </a>
      <button type="button" id="manualPrintBtn" class="dr-btn">
        <span class="material-symbols-outlined" style="font-size:17px;">print</span>
        <span>พิมพ์คู่มือ / Save PDF</span>
      </button>
    </div>
  </div>

  <div class="dr-manual-toolbar">
    <div class="dr-manual-search-box">
      <span class="material-symbols-outlined" aria-hidden="true">search</span>
      <input
        type="search"
        id="manualSearchInput"
        placeholder="ค้นหาหัวข้อ ขั้นตอน ชื่อปุ่ม รหัสสถานะ (เช่น BOM, Ctrl+K, QT-0000X, BLOCKED, Audit)..."
        autocomplete="off"
      >
      <button type="button" id="manualSearchClear" class="dr-manual-search-clear" aria-label="ล้างคำค้นหา">×</button>
    </div>

    <div class="dr-manual-role-chips" role="group" aria-label="กรองเนื้อหาตามบทบาท">
      <button type="button" class="dr-role-chip is-active" data-role-filter="all">ทุกบทบาท</button>
      <button type="button" class="dr-role-chip" data-role-filter="admin">Admin / Master</button>
      <button type="button" class="dr-role-chip" data-role-filter="pm">Project Manager / Leader</button>
      <button type="button" class="dr-role-chip" data-role-filter="store">Store / คลังอะไหล่</button>
      <button type="button" class="dr-role-chip" data-role-filter="staff">Staff / Technician</button>
      <button type="button" class="dr-role-chip" data-role-filter="programmer">Programmer</button>
    </div>
  </div>

  <div class="dr-manual-layout">
    <nav class="dr-manual-toc" aria-label="สารบัญคู่มือ">
      <div class="dr-manual-toc-title">
        <span>สารบัญคู่มือ</span>
        <span class="font-mono-code">11 หมวด</span>
      </div>
      <ul class="dr-toc-list" id="manualToc">
        <li><a href="#sec-auth" class="dr-toc-link is-active" data-toc-target="sec-auth"><span class="dr-toc-num">01</span><span>การเริ่มต้น &amp; ความปลอดภัย</span></a></li>
        <li><a href="#sec-dashboard" class="dr-toc-link" data-toc-target="sec-dashboard"><span class="dr-toc-num">02</span><span>ภาพรวมระบบ (Dashboard)</span></a></li>
        <li><a href="#sec-projects" class="dr-toc-link" data-toc-target="sec-projects"><span class="dr-toc-num">03</span><span>โปรเจกต์ งาน Gantt &amp; KPI</span></a></li>
        <li><a href="#sec-stock" class="dr-toc-link" data-toc-target="sec-stock"><span class="dr-toc-num">04</span><span>สต๊อก อะไหล่ BOM &amp; จัดซื้อ</span></a></li>
        <li><a href="#sec-sales" class="dr-toc-link" data-toc-target="sec-sales"><span class="dr-toc-num">05</span><span>คำสั่งซื้อ ใบเสนอราคา &amp; Sync</span></a></li>
        <li><a href="#sec-catalog" class="dr-toc-link" data-toc-target="sec-catalog"><span class="dr-toc-num">06</span><span>สินค้า เครื่องจักร &amp; หมวดหมู่</span></a></li>
        <li><a href="#sec-members" class="dr-toc-link" data-toc-target="sec-members"><span class="dr-toc-num">07</span><span>สมาชิกและลูกค้าองค์กร</span></a></li>
        <li><a href="#sec-system" class="dr-toc-link" data-toc-target="sec-system"><span class="dr-toc-num">08</span><span>ตั้งค่าระบบ สื่อสาร &amp; Audit</span></a></li>
        <li><a href="#sec-sandbox" class="dr-toc-link" data-toc-target="sec-sandbox"><span class="dr-toc-num">09</span><span>จำลองการใช้งาน (Sandbox)</span></a></li>
        <li><a href="#sec-typhoon" class="dr-toc-link" data-toc-target="sec-typhoon"><span class="dr-toc-num">10</span><span>ผู้ช่วย Typhoon AI &amp; Automation</span></a></li>
        <li><a href="#sec-faq" class="dr-toc-link" data-toc-target="sec-faq"><span class="dr-toc-num">11</span><span>แก้ปัญหาเบื้องต้น &amp; FAQ</span></a></li>
      </ul>
    </nav>

    <div class="dr-manual-body" id="manualContent">
      <div id="manualEmptyState" class="dr-manual-empty">
        <span class="material-symbols-outlined" style="font-size:34px;color:var(--dr-ink-muted);margin-bottom:8px;">search_off</span>
        <div style="font-size:15px;font-weight:700;color:var(--dr-ink);margin-bottom:4px;">ไม่พบหัวข้อคู่มือที่ตรงกับเงื่อนไข</div>
        <div style="font-size:13px;margin-bottom:14px;">ลองใช้คำค้นที่สั้นลง เช่น <code class="dr-code">BOM</code>, <code class="dr-code">PO</code>, <code class="dr-code">KPI</code> หรือกดล้างตัวกรอง</div>
        <button type="button" id="manualResetBtn" class="dr-btn dr-btn-primary dr-btn-sm">แสดงทุกหมวดอีกครั้ง</button>
      </div>

      {{-- SECTION 01 --}}
      <section id="sec-auth" class="dr-manual-section" data-roles="all admin pm store staff programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">shield_person</span></div>
            <div>
              <h2>01. การเริ่มต้นใช้งาน ความปลอดภัย และแถบนำทางกลาง</h2>
              <p>วิธีเข้าสู่ระบบหลังบ้านด้วย Username หรือ Email การควบคุมสิทธิ์ทุกหน้า (Role Access) และโปรไฟล์พนักงาน</p>
            </div>
          </div>
          <a href="/backend/staff_profile" class="dr-btn dr-btn-sm">เปิดหน้าโปรไฟล์พนักงาน</a>
        </div>

        <h3 class="dr-manual-subhead">การเข้าสู่ระบบและข้อกำหนดความปลอดภัย</h3>
        <ol class="dr-manual-steps">
          <li><span class="dr-step-num">1</span><div>เปิด URL <code class="dr-code">/backend-login</code> แล้วกรอก <strong>Username หรือ Email</strong> พร้อมรหัสผ่าน ระบบตรวจสอบผ่าน Middleware <code class="dr-code">CheckMaster</code> และ <code class="dr-code">CheckBackendAccess</code> โดยอนุญาตเฉพาะบัญชีที่เปิดใช้งาน (<code class="dr-code">status = 1</code> และไม่ถูกปิดใน <code class="dr-code">drd_users</code>) พร้อมแสดงผลเมนูตามระดับสิทธิ์จริง</div></li>
          <li><span class="dr-step-num">2</span><div>หากกรอกรหัสผ่านผิดติดต่อกัน ระบบจำกัดความถี่ (Rate Limit) ไม่เกิน <strong>5 ครั้งต่อนาที</strong> และบันทึกประวัติการเข้าสู่ระบบลง <strong>Audit Logs</strong> ทั้งกรณีสำเร็จและไม่สำเร็จ</div></li>
          <li><span class="dr-step-num">3</span><div>เมื่อต้องการแก้ไขข้อมูลส่วนตัว (ชื่อ-นามสกุล, ตำแหน่ง, แผนก, เบอร์โทร, Username, อีเมล) หรือเปลี่ยนรหัสผ่านของตนเอง ให้คลิกชื่อผู้ใช้มุมขวาบนเพื่อไปยัง <code class="dr-code">/backend/staff_profile</code> กำหนดรหัสผ่านใหม่ความยาวอย่างน้อย <strong>8 ตัวอักษร</strong> (สามารถกดปุ่ม <strong>Random</strong> เพื่อสุ่มรหัสผ่านที่ปลอดภัยได้)</div></li>
          <li><span class="dr-step-num">4</span><div>ทุกครั้งที่เลิกใช้งานบนเครื่องส่วนกลาง ให้กดปุ่ม <strong>ออกจากระบบ</strong> มุมขวาบน (<code class="dr-code">POST /backend-logout</code>) เพื่อล้าง Session ทันที ทั้งนี้หากเข้าถึง URL ที่นอกเหนือจากระดับสิทธิ์ ระบบจะแสดงหน้าแจ้งเตือน <code class="dr-code">403 Forbidden</code></div></li>
        </ol>

        <h3 class="dr-manual-subhead">การค้นหาด่วนทั้งระบบ (Global Search) และการแจ้งเตือน</h3>
        <div class="dr-manual-prose">
          <p>
            จากแถบ Topbar ด้านบน กดคีย์ลัด <span class="dr-kbd">Ctrl+K</span> (หรือ <span class="dr-kbd">⌘+K</span> บน macOS) เพื่อโฟกัสช่องค้นหาทันที และกด <span class="dr-kbd">Esc</span> เพื่อปิดผลลัพธ์
            ระบบค้นหาข้อมูลข้ามโมดูลได้พร้อมกัน:
          </p>
        </div>
        <ul class="dr-manual-bullets">
          <li><strong>คำสั่งซื้อ:</strong> เลข <code class="dr-code">PO-0000X</code>, เลขพัสดุ (<code class="dr-code">tracking_number</code>) หรือชื่อ-นามสกุลลูกค้า</li>
          <li><strong>ใบเสนอราคา:</strong> เลข <code class="dr-code">QT-0000X</code>, ชื่อผู้ติดต่อ, บริษัท หรืออีเมล</li>
          <li><strong>สินค้า &amp; สมาชิก:</strong> ชื่อสินค้า, รหัส <code class="dr-code">SKU / model_name</code>, ชื่อสมาชิก หรืออีเมล</li>
          <li><strong>โครงการวิศวกรรม (DRD):</strong> ชื่อโครงการ, ชื่อลูกค้า หรือเลข <code class="dr-code">Drawing No.</code></li>
        </ul>

        <div class="dr-callout is-tip">
          <span class="material-symbols-outlined">notifications_active</span>
          <div>
            <strong>ไอคอนลัดบนแถบ Topbar และความหมายของ Badges:</strong><br>
            • <strong>ปุ่มประกาย AI (<code class="dr-code">auto_awesome</code>)</strong> = เปิดหน้าศูนย์ผู้ช่วยอัจฉริยะ <code class="dr-code">/backend/ai-assistant</code> (Typhoon AI)<br>
            • <strong>ปุ่มเครื่องหมายคำถาม (<code class="dr-code">?</code>)</strong> = เปิดหน้าคู่มือการใช้งานระบบ <code class="dr-code">/backend/manual</code> ได้จากทุกหน้า<br>
            • <strong>ป้ายสีส้ม</strong> ที่เมนู <em>คำสั่งซื้อ &amp; ใบเสนอราคา</em> และจุดส้มบนไอคอนกระดิ่ง = จำนวนออเดอร์ใหม่ (<code class="dr-code">status = 0</code>) รวมกับใบเสนอราคารอตอบกลับ (<code class="dr-code">status = 0</code>)<br>
            • <strong>ป้ายสีแดงอ่อน</strong> ที่เมนู <em>สต๊อก &amp; อะไหล่</em> = จำนวน SKU ที่ยอดคงเหลือต่ำกว่าหรือเท่ากับ <code class="dr-code">Minimum Stock</code>
          </div>
        </div>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/01-backend-login.png" data-lightbox-caption="หน้าจอเข้าสู่ระบบผู้ดูแล (/backend-login) แบบ Split Industrial Console">
            <img src="/backend/img/manual/01-backend-login.png" alt="ตัวอย่างหน้าจอเข้าสู่ระบบผู้ดูแล DuckRiders (/backend-login)" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 1:</strong> หน้าจอเข้าสู่ระบบผู้ดูแล (<code class="dr-code">/backend-login</code>) รองรับการล็อกอินด้วย <strong>Username หรือ Email</strong> สำหรับพนักงานและผู้ดูแลทุกบทบาท</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 02 --}}
      <section id="sec-dashboard" class="dr-manual-section" data-roles="all admin pm store staff programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">dashboard</span></div>
            <div>
              <h2>02. ภาพรวมระบบ (Executive &amp; Operations Dashboard)</h2>
              <p>ศูนย์บัญชาการหลักสำหรับผู้บริหารและหัวหน้าทีม ติดตามตัวเลขรายวัน ความคืบหน้าโครงการ และงานเร่งด่วน</p>
            </div>
          </div>
          <a href="/backend/dashboard" class="dr-btn dr-btn-sm">เปิดหน้า Dashboard</a>
        </div>

        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr>
                <th>องค์ประกอบหน้าจอ</th>
                <th>ข้อมูลที่แสดงผล</th>
                <th>การดำเนินการต่อได้ทันที</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>KPI 4 ใบด้านบน</strong></td>
                <td>คำสั่งซื้อรอดำเนินการ (สถานะ 0–2), ใบเสนอราคารอตอบกลับ (สถานะ 0), โปรเจกต์กำลังผลิต, อะไหล่สต๊อกต่ำ</td>
                <td>ใช้ประเมินคอขวดประจำวันและสลับไปยังโมดูลที่เกี่ยวข้อง</td>
              </tr>
              <tr>
                <td><strong>Progress Ring (On Track %)</strong></td>
                <td>ค่าเฉลี่ยความคืบหน้าของโปรเจกต์ที่กำลังวางแผน/ดำเนินการ (หรือจากงานของตนเองตามสิทธิ์)</td>
                <td>ปุ่มลัดไปยัง <strong>Kanban โปรเจกต์</strong>, <strong>Gantt &amp; งานทั้งหมด</strong>, และ <strong>KPI ทีมวิศวกรรม</strong></td>
              </tr>
              <tr>
                <td><strong>การ์ดดำเนินการด่วน (Urgent Card)</strong></td>
                <td>สรุปจำนวนใบเสนอราคาที่ยังไม่ได้ตอบกลับลูกค้า</td>
                <td>กด <strong>ตรวจสอบใบเสนอราคา</strong> เพื่อไปหน้า <code class="dr-code">/backend/list_quotation</code></td>
              </tr>
              <tr>
                <td><strong>Quick Actions แถบขวาบน</strong></td>
                <td>ปุ่มทางลัดตามสิทธิ์ของผู้ใช้ (<code class="dr-code">ADMIN / PROJECT_MANAGER / STORE</code>)</td>
                <td>กด <strong>ซิงก์ /purchase_history</strong>, <strong>⇄ เบิก / รับเข้าอะไหล่</strong>, หรือ <strong>+ สร้างโครงการ</strong></td>
              </tr>
              <tr>
                <td><strong>ภาระงานตามผู้ปฏิบัติงาน (Workload)</strong></td>
                <td>แสดงเฉพาะระดับหัวหน้าทีมขึ้นไป: จำนวน Task ที่ถือ, งานกำลังรัน และผลผลิตสะสม</td>
                <td>กดปุ่ม <strong>อัปเดต</strong> ราย Task เพื่อแก้ไขความคืบหน้าหรือเปลี่ยนผู้รับผิดชอบ</td>
              </tr>
            </tbody>
          </table>
        </div>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/02-dashboard.png" data-lightbox-caption="หน้าภาพรวมระบบ Executive & Operations (/backend/dashboard) แสดง KPI 4 ใบ, Progress Ring และรายการเร่งด่วน">
            <img src="/backend/img/manual/02-dashboard.png" alt="ตัวอย่างหน้าภาพรวมระบบ Executive & Operations (/backend/dashboard)" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 2:</strong> หน้าจอภาพรวมระบบ (<code class="dr-code">/backend/dashboard</code>) พร้อม KPI 4 ใบ วงแหวนความคืบหน้า และการแจ้งเตือนเร่งด่วน</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 03 --}}
      <section id="sec-projects" class="dr-manual-section" data-roles="all admin pm staff programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">engineering</span></div>
            <div>
              <h2>03. โปรเจกต์ งานวิศวกรรม Master Gantt &amp; KPI</h2>
              <p>การวางแผนโครงการ ควบคุมตารางเวลา 10 สถานะงาน การจัดการปัญหาหน้างาน (Blocker) และการประเมินผล KPI</p>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="/backend/dashboard?view=projects" class="dr-btn dr-btn-sm">เปิดหน้าโปรเจกต์</a>
            <a href="/backend/dashboard?view=tasks" class="dr-btn dr-btn-sm">เปิดหน้า Gantt</a>
            <a href="/backend/dashboard?view=kpi" class="dr-btn dr-btn-sm">เปิดหน้า KPI</a>
          </div>
        </div>

        <h3 class="dr-manual-subhead">การควบคุมโปรเจกต์ (Table &amp; Kanban)</h3>
        <ol class="dr-manual-steps">
          <li><span class="dr-step-num">1</span><div><strong>สร้างโครงการใหม่:</strong> กด <strong>+ สร้างโครงการ</strong> (เฉพาะ <code class="dr-code">ADMIN</code> / <code class="dr-code">PROJECT_MANAGER</code>) ระบุชื่อโครงการ ลูกค้า วันกำหนดส่ง และสามารถผูก <em>สูตรอะไหล่ (BOM)</em> จากสินค้าหรือเครื่องจักรได้ตั้งแต่ตอนสร้าง</div></li>
          <li><span class="dr-step-num">2</span><div><strong>สลับมุมมอง Kanban / ตาราง:</strong> บอร์ด Kanban แบ่งเป็น 4 คอลัมน์หลักคือ <em>วางแผน</em> (<code class="dr-code">PLANNING</code>), <em>กำลังดำเนินการ</em> (<code class="dr-code">ACTIVE</code>), <em>พักโครงการ</em> (<code class="dr-code">ON_HOLD</code>), และ <em>เสร็จสิ้น / ส่งมอบ</em> (<code class="dr-code">COMPLETED / DELIVERED</code>)</div></li>
          <li><span class="dr-step-num">3</span><div><strong>ตรวจสอบ Health และกำหนดส่ง:</strong> ระบบคำนวณ Project Health อัตโนมัติเป็น <span class="dr-pill dr-pill-success">GREEN</span> (ปกติ), <span class="dr-pill dr-pill-warn">AMBER</span> (เหลือ ≤ 7 วัน หรือมีงานรอวัสดุ/อนุมัติ), และ <span class="dr-pill dr-pill-danger">RED</span> (เกินกำหนด หรือมีงานติดปัญหา <code class="dr-code">BLOCKED</code>) ส่วนแถบกำหนดส่งใช้เกณฑ์สี: เขียว ≥ 15 วัน, เหลือง 7–14 วัน, แดง ≤ 6 วัน</div></li>
        </ol>

        <h3 class="dr-manual-subhead">ตารางงานวิศวกรรม Master Gantt &amp; สถานะอ้างอิง</h3>
        <div class="dr-manual-prose">
          <p>
            ในแท็บ <strong>งานทั้งหมด &amp; Gantt</strong> แท่งไทม์ไลน์จะเปลี่ยนสีตามสถานะงานทันที: <strong>สีเขียว</strong> = ดำเนินตามแผน, <strong>สีส้ม</strong> = รอวัสดุ / รออนุมัติ / แก้ไขงาน (<code class="dr-code">REWORK</code>), และ <strong>สีแดง</strong> = ติดปัญหา (<code class="dr-code">BLOCKED</code>) พร้อมแยกแผง <em>ปัญหา &amp; Blocker เร่งด่วน</em> ไว้ทางขวาเพื่อให้หัวหน้าทีมเข้าแก้ไขได้ทันที
          </p>
        </div>

        <div class="dr-ref-tabs" data-tab-group="sec3-status">
          <button type="button" class="dr-ref-tab-btn is-active" data-tab-target="tab-task-status">10 สถานะงาน (Task Status)</button>
          <button type="button" class="dr-ref-tab-btn" data-tab-target="tab-project-status">6 สถานะโปรเจกต์ (Project Status)</button>
        </div>

        <div id="tab-task-status" class="dr-ref-tab-panel is-active" data-tab-panel="sec3-status">
          <div class="dr-manual-table-wrap">
            <table class="dr-manual-table">
              <thead>
                <tr><th>รหัสสถานะ</th><th>ชื่อแสดงผล</th><th>ความหมายและการใช้งาน</th></tr>
              </thead>
              <tbody>
                <tr><td><code class="dr-code">NOT_STARTED</code></td><td>ยังไม่เริ่ม</td><td>สร้างและมอบหมายงานแล้ว รอช่าง/วิศวกรเริ่มดำเนินการ</td></tr>
                <tr><td><code class="dr-code">IN_PROGRESS</code></td><td>กำลังดำเนินการ</td><td>อยู่ระหว่างปฏิบัติงานจริง (นับเป็น Running Task ใน Workload)</td></tr>
                <tr><td><code class="dr-code">WAITING_INFORMATION</code></td><td>รอข้อมูล</td><td>รอแบบ Drawing, สเปค หรือข้อมูลเพิ่มเติมจากลูกค้า/ฝ่ายขาย</td></tr>
                <tr><td><code class="dr-code">WAITING_MATERIAL</code></td><td>รอวัสดุ</td><td>ขาดอะไหล่หรือวัตถุดิบ รอคลังเบิก/สั่งซื้อเข้า (ดัน Health เป็น Amber)</td></tr>
                <tr><td><code class="dr-code">WAITING_APPROVAL</code></td><td>รออนุมัติ</td><td>รอการตัดสินใจหรืออนุมัติงบ/แบบจากผู้จัดการโครงการ</td></tr>
                <tr><td><code class="dr-code">BLOCKED</code></td><td>ติดปัญหา</td><td>งานหยุดชะงัก ต้องระบุ <code class="dr-code">blockerSummary</code> (ดัน Project Health เป็น Red)</td></tr>
                <tr><td><code class="dr-code">UNDER_REVIEW</code></td><td>รอตรวจรับ</td><td>ช่างทำเสร็จแล้ว รอหัวหน้าทีม/QC ตรวจสอบผลงาน</td></tr>
                <tr><td><code class="dr-code">REWORK</code></td><td>แก้ไขงาน</td><td>ไม่ผ่านการตรวจรับ ต้องแก้ไขใหม่ (มีผลลดคะแนน Quality KPI)</td></tr>
                <tr><td><code class="dr-code">COMPLETED</code></td><td>เสร็จสิ้น</td><td>ผ่านการตรวจรับเรียบร้อย ระบบบันทึกเวลา <code class="dr-code">completedAt</code></td></tr>
                <tr><td><code class="dr-code">CANCELLED</code></td><td>ยกเลิก</td><td>ยกเลิกรายการงาน ไม่นับรวมในงานค้าง</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div id="tab-project-status" class="dr-ref-tab-panel" data-tab-panel="sec3-status">
          <div class="dr-manual-table-wrap">
            <table class="dr-manual-table">
              <thead>
                <tr><th>รหัสสถานะ</th><th>ชื่อแสดงผล</th><th>เงื่อนไขการใช้งาน</th></tr>
              </thead>
              <tbody>
                <tr><td><code class="dr-code">PLANNING</code></td><td>วางแผน</td><td>โครงการใหม่ที่กำลังเตรียมแบบและจองอะไหล่ (โครงการใหม่ต้องไม่ตั้งเป็น DELIVERED ตั้งแต่แรก)</td></tr>
                <tr><td><code class="dr-code">ACTIVE</code></td><td>กำลังดำเนินการ</td><td>โครงการเปิดสายการผลิตหรือติดตั้งจริง</td></tr>
                <tr><td><code class="dr-code">ON_HOLD</code></td><td>พักโครงการ</td><td>ชะลอโครงการชั่วคราวตามคำขอลูกค้าหรือรอหน้างาน</td></tr>
                <tr><td><code class="dr-code">DELIVERED</code></td><td>ส่งงานให้ลูกค้าแล้ว</td><td>ส่งมอบเครื่องจักร/ระบบถึงหน้างานลูกค้าแล้ว</td></tr>
                <tr><td><code class="dr-code">COMPLETED</code></td><td>เสร็จสิ้น</td><td>ปิดโครงการสมบูรณ์ทั้งงานและเอกสาร</td></tr>
                <tr><td><code class="dr-code">CANCELLED</code></td><td>ยกเลิก</td><td>ยกเลิกโครงการ</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <h3 class="dr-manual-subhead">สูตรคำนวณ KPI ประสิทธิภาพทีมวิศวกรรม</h3>
        <div class="dr-kpi-formula">
          <div class="dr-kpi-weight-box">
            <strong>35%</strong>
            <span>ส่งมอบตรงเวลา (On-Time)</span>
            <small>สัดส่วนงาน <code class="dr-code">COMPLETED</code> ที่ปิดก่อนหรือภายใน <code class="dr-code">dueDate</code></small>
          </div>
          <div class="dr-kpi-weight-box">
            <strong>25%</strong>
            <span>อัตราความสำเร็จ (Completion)</span>
            <small>สัดส่วนงานที่เสร็จเทียบกับงานทั้งหมดที่ได้รับมอบหมาย</small>
          </div>
          <div class="dr-kpi-weight-box">
            <strong>25%</strong>
            <span>คุณภาพงาน (No Rework)</span>
            <small><code class="dr-code">100 - % ของงานสถานะ REWORK</code></small>
          </div>
          <div class="dr-kpi-weight-box">
            <strong>15%</strong>
            <span>วินัยอัปเดตงาน (Update)</span>
            <small>จำนวนครั้งที่บันทึกอัปเดตงานในรอบเดือน × 20 (สูงสุด 100%)</small>
          </div>
        </div>
        <div class="dr-callout is-tip">
          <span class="material-symbols-outlined">troubleshoot</span>
          <div>ในตาราง <strong>DRD Staff Scorecard</strong> สามารถกดปุ่ม <strong>ดูต้นทาง</strong> ท้ายแถวพนักงานแต่ละคนเพื่อเปิดดูรายการ Project/Task จริงที่นำมาคำนวณคะแนนได้ก่อนสรุปผลประเมิน</div>
        </div>

        <div class="dr-figure-grid">
          <figure class="dr-figure">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/03-projects-kanban.png" data-lightbox-caption="บอร์ด Kanban 4 คอลัมน์ในหน้าโปรเจกต์ (?view=projects) พร้อมป้าย Health และสีกำหนดส่ง">
              <img src="/backend/img/manual/03-projects-kanban.png" alt="ตัวอย่างบอร์ด Kanban โปรเจกต์วิศวกรรม" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 3:</strong> มุมมอง Kanban โปรเจกต์ (<code class="dr-code">?view=projects</code>) แยก 4 คอลัมน์และสถานะ Health</span>
            </figcaption>
          </figure>
          <figure class="dr-figure">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/04-tasks-gantt.png" data-lightbox-caption="ตารางงานวิศวกรรม Master Gantt Schedule (?view=tasks) และแผงปัญหา Blocker เร่งด่วน">
              <img src="/backend/img/manual/04-tasks-gantt.png" alt="ตัวอย่างหน้าตารางงาน Master Gantt Schedule" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 4:</strong> Master Gantt Schedule (<code class="dr-code">?view=tasks</code>) และแผงแจ้งเตือนงานติดปัญหา (Blockers)</span>
            </figcaption>
          </figure>
        </div>
      </section>

      {{-- SECTION 04 --}}
      <section id="sec-stock" class="dr-manual-section" data-roles="all admin pm store">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">inventory_2</span></div>
            <div>
              <h2>04. คลังสต๊อก อะไหล่ สูตร BOM และใบขอซื้อจัดซื้อ (PR/PO)</h2>
              <p>การจัดการสต๊อก 4 กลุ่ม การบันทึกธุรกรรมรับ-เบิก การผูกสูตร BOM ต่อเครื่องจักร และการสั่งเติมสต๊อกอัตโนมัติ</p>
            </div>
          </div>
          <a href="/backend/dashboard?view=stock" class="dr-btn dr-btn-sm">เปิดหน้าสต๊อก &amp; อะไหล่</a>
        </div>

        <h3 class="dr-manual-subhead">โครงสร้างสต๊อก 4 กลุ่ม และความหมายยอดคงเหลือ</h3>
        <ul class="dr-manual-bullets">
          <li><strong>4 กลุ่มสต๊อก:</strong> <code class="dr-code">FINISHED_PRODUCT</code> (สินค้าสำเร็จรูป/เครื่องจักร), <code class="dr-code">SPARE_PART</code> (อะไหล่/ชิ้นส่วนโรงงาน), <code class="dr-code">RAW_MATERIAL</code> (วัตถุดิบ/โครงสร้าง), และ <code class="dr-code">CONSUMABLE</code> (วัสดุสิ้นเปลือง/เครื่องมือ)</li>
          <li><strong>การอ่านยอด 3 ค่าในตาราง:</strong> <strong>คงเหลือ (On Hand)</strong> คือจำนวนจริงในคลัง, <strong>จอง (Reserved)</strong> คือจำนวนที่ถูกกันไว้ให้โครงการ, และ <strong>พร้อมใช้ (Available = On Hand − Reserved)</strong> คือยอดที่เบิกเพิ่มได้ทันทีโดยไม่กระทบโครงการอื่น</li>
        </ul>

        <h3 class="dr-manual-subhead">7 ประเภทธุรกรรมสต๊อก (Stock Transactions)</h3>
        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr><th>รหัสธุรกรรม</th><th>ชื่อไทย</th><th>ผลต่อยอดสต๊อก &amp; ตัวอย่างการใช้งาน</th></tr>
            </thead>
            <tbody>
              <tr><td><code class="dr-code">RECEIVE</code></td><td>รับเข้า</td><td>เพิ่มยอดคงเหลือเมื่อรับของจากซัพพลายเออร์หรือเข้าคลังใหม่</td></tr>
              <tr><td><code class="dr-code">ISSUE_PROJECT</code></td><td>เบิกใช้กับโครงการ</td><td>หักสต๊อกเข้าโครงการวิศวกรรม (อ้างอิง <code class="dr-code">projectId</code>)</td></tr>
              <tr><td><code class="dr-code">ISSUE_INTERNAL</code></td><td>เบิกใช้งานภายใน</td><td>เบิกซ่อมบำรุงหรือใช้ภายในโรงงาน</td></tr>
              <tr><td><code class="dr-code">ISSUE_CUSTOMER</code></td><td>ส่งลูกค้า</td><td>เบิกอะไหล่ส่งมอบ/เคลมให้ลูกค้า</td></tr>
              <tr><td><code class="dr-code">SALE</code></td><td>จำหน่าย</td><td>ตัดยอดขายหน้าร้าน/หน้าเว็บ</td></tr>
              <tr><td><code class="dr-code">RETURN</code></td><td>คืนสต็อก</td><td>รับอะไหล่เหลือใช้จากหน้างานกลับเข้าคลัง (+)</td></tr>
              <tr><td><code class="dr-code">ADJUSTMENT</code></td><td>ปรับยอด</td><td>ปรับแก้ยอดให้ตรงกับการตรวจนับจริง (Stock Take)</td></tr>
            </tbody>
          </table>
        </div>

        <h3 class="dr-manual-subhead">ขั้นตอนใช้งานสูตรอะไหล่ (BOM) และใบขอซื้ออัตโนมัติ (Procurement)</h3>
        <ol class="dr-manual-steps">
          <li><span class="dr-step-num">1</span><div><strong>เชื่อมสินค้าหน้าเว็บเข้าคลัง:</strong> ไปที่แท็บ <strong>🌐 สินค้าหน้าเว็บหลัก</strong> แล้วกด <strong>+ เชื่อมเข้า Stock</strong> เพื่อสร้างรายการ SKU ในคลังที่ซิงก์กับสินค้าหรือเครื่องจักรบนเว็บไซต์</div></li>
          <li><span class="dr-step-num">2</span><div><strong>กำหนดสูตรอะไหล่ (BOM):</strong> ไปที่แท็บ <strong>🔧 สูตรอะไหล่ (BOM)</strong> กด <strong>+ กำหนดสูตรอะไหล่ (BOM)</strong> เลือกเครื่องจักร/สินค้า แล้วระบุรหัสอะไหล่และปริมาณที่ใช้ต่อ 1 หน่วยผลิต</div></li>
          <li><span class="dr-step-num">3</span><div><strong>จองหรือเบิกทั้งชุดในโครงการ:</strong> เปิดรายละเอียดโครงการ กด <strong>🔒 จองอะไหล่ตาม BOM</strong> (<code class="dr-code">RESERVE</code>) เพื่อกันสต๊อก หรือกด <strong>📦 ยืนยันเบิกทั้งชุดตาม BOM</strong> (<code class="dr-code">ISSUE</code>) เพื่อตัดยอดจริง หากของไม่พอ ระบบมีตัวเลือกเบิกเท่าที่มี (<em>Partial Issue</em>) และสร้างใบขอซื้อ (<code class="dr-code">PR/PO</code>) ส่วนที่ขาดให้อัตโนมัติ</div></li>
          <li><span class="dr-step-num">4</span><div><strong>เติมสต๊อกต่ำและรับเข้าคลัง:</strong> ในแท็บ <strong>🛒 ใบขอซื้อ/เติมอะไหล่ (PO)</strong> กด <strong>⚡ สร้าง PO เติมสต๊อกต่ำอัตโนมัติ</strong> เพื่อรวบ SKU ที่ต่ำกว่า Min เป็นใบขอซื้อ จากนั้นเมื่อสั่งจริงให้กด <strong>สั่งซื้อแล้ว</strong> (<code class="dr-code">ORDERED</code>) และเมื่อของมาถึงให้กด <strong>📥 รับเข้า (RECEIVE)</strong> ระบบจะเพิ่มยอด On Hand ทันที</div></li>
        </ol>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/05-stock-bom.png" data-lightbox-caption="หน้าจัดการสต๊อกอะไหล่และคลังสินค้า (?view=stock) แสดงยอดคงเหลือ จอง พร้อมใช้ Min และแท็บ BOM / PO">
            <img src="/backend/img/manual/05-stock-bom.png" alt="ตัวอย่างหน้าจัดการสต๊อกอะไหล่และคลังสินค้า (/backend/dashboard?view=stock)" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 5:</strong> หน้าคลังสต๊อกและอะไหล่ (<code class="dr-code">?view=stock</code>) พร้อมปุ่มปรับยอดด่วน แท็บสูตร BOM และใบขอซื้อเติมสต๊อก</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 05 --}}
      <section id="sec-sales" class="dr-manual-section" data-roles="all admin pm store">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">receipt_long</span></div>
            <div>
              <h2>05. คำสั่งซื้อ ใบเสนอราคา &amp; ซิงก์สถานะ /purchase_history</h2>
              <p>จัดการออเดอร์ B2B ตรวจสอบสลิป ตอบใบเสนอราคา แปลงเป็นโครงการวิศวกรรม และซิงก์สถานะหน้าเว็บแบบเรียลไทม์</p>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="/backend/list_purchaseorder" class="dr-btn dr-btn-sm">คำสั่งซื้อ (PO)</a>
            <a href="/backend/list_quotation" class="dr-btn dr-btn-sm">ใบเสนอราคา (QT)</a>
            <a href="/backend/tracking-sync" class="dr-btn dr-btn-primary dr-btn-sm">Tracking Sync</a>
          </div>
        </div>

        <h3 class="dr-manual-subhead">แผนภาพการไหลข้อมูล (Lead → Project → Delivery Sync)</h3>
        <div class="dr-flow-diagram" aria-label="Flow การจัดการคำสั่งซื้อและใบเสนอราคา">
          <div class="dr-flow-node">
            <div class="dr-flow-stage">STEP 01</div>
            <strong>รับรายการหน้าเว็บ</strong>
            <small>ลูกค้าสั่งซื้อ (<code class="dr-code">PO</code>) หรือขอราคา (<code class="dr-code">QT</code>) เข้ามาในระบบ</small>
          </div>
          <div class="dr-flow-node">
            <div class="dr-flow-stage">STEP 02</div>
            <strong>ตรวจสอบเอกสาร/สลิป</strong>
            <small>ตรวจสลิปใน <code class="dr-code">purchaseorder_view</code> หรือสเปคใน <code class="dr-code">view_quatation</code></small>
          </div>
          <div class="dr-flow-node">
            <div class="dr-flow-stage">STEP 03</div>
            <strong>แปลงเป็น Project (DRD)</strong>
            <small>ใน <code class="dr-code">?view=sales</code> กด <strong>→ แปลงเป็น Project</strong> เพื่อผูก BOM &amp; ทีมช่าง</small>
          </div>
          <div class="dr-flow-node">
            <div class="dr-flow-stage">STEP 04</div>
            <strong>อัปเดตสถานะ &amp; Tracking</strong>
            <small>กรอกเลขพัสดุและ <code class="dr-code">admin_note</code> ผ่าน Tracking Sync</small>
          </div>
          <div class="dr-flow-node">
            <div class="dr-flow-stage">STEP 05</div>
            <strong>ซิงก์หน้า /purchase_history</strong>
            <small>ลูกค้าเห็นสถานะล่าสุดและใช้ <code class="dr-code">preview=guest</code> ตรวจการบัง PII</small>
          </div>
        </div>

        <div class="dr-ref-tabs" data-tab-group="sec5-status">
          <button type="button" class="dr-ref-tab-btn is-active" data-tab-target="tab-po-status">สถานะคำสั่งซื้อ (0–4)</button>
          <button type="button" class="dr-ref-tab-btn" data-tab-target="tab-qt-status">สถานะใบเสนอราคา (0–2)</button>
        </div>

        <div id="tab-po-status" class="dr-ref-tab-panel is-active" data-tab-panel="sec5-status">
          <div class="dr-manual-table-wrap">
            <table class="dr-manual-table">
              <thead><tr><th>รหัส</th><th>สถานะ</th><th>แนวทางปฏิบัติของแอดมิน</th></tr></thead>
              <tbody>
                <tr><td><code class="dr-code">0</code></td><td>ออเดอร์ใหม่</td><td>รอตรวจสอบยอดโอน/สลิปจากลูกค้า</td></tr>
                <tr><td><code class="dr-code">1</code></td><td>ชำระเงินแล้ว</td><td>ยืนยันการรับชำระเงินแล้ว ส่งต่อคลังเพื่อเตรียมสินค้า</td></tr>
                <tr><td><code class="dr-code">2</code></td><td>เตรียมสินค้า</td><td>อยู่ระหว่างแพ็คสินค้าหรือประกอบตามออเดอร์</td></tr>
                <tr><td><code class="dr-code">3</code></td><td>จัดส่งแล้ว</td><td>ส่งออกแล้ว — ควรระบุเลขพัสดุ (<code class="dr-code">tracking_number</code>) ให้ครบถ้วน</td></tr>
                <tr><td><code class="dr-code">4</code></td><td>ยกเลิก</td><td>ออเดอร์ถูกยกเลิก (ระบุเหตุผลในหมายเหตุเพื่อการตรวจสอบย้อนหลัง)</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div id="tab-qt-status" class="dr-ref-tab-panel" data-tab-panel="sec5-status">
          <div class="dr-manual-table-wrap">
            <table class="dr-manual-table">
              <thead><tr><th>รหัส</th><th>สถานะ</th><th>แนวทางปฏิบัติของแอดมิน</th></tr></thead>
              <tbody>
                <tr><td><code class="dr-code">0</code></td><td>รอดำเนินการ</td><td>คำขอใหม่จากหน้า <code class="dr-code">/request-quote</code> หรือหน้าโซลูชัน</td></tr>
                <tr><td><code class="dr-code">1</code></td><td>เสร็จสิ้น</td><td>ส่งใบเสนอราคาหรือแปลงเป็นโครงการแล้ว (ระบบเปลี่ยนจาก 0 → 1 อัตโนมัติเมื่อกดแปลงเป็น Project)</td></tr>
                <tr><td><code class="dr-code">2</code></td><td>ยกเลิก</td><td>ลูกค้ายกเลิกคำขอหรือไม่ผ่านเงื่อนไข</td></tr>
              </tbody>
            </table>
          </div>
        </div>

        <div class="dr-callout is-warn">
          <span class="material-symbols-outlined">privacy_tip</span>
          <div>
            <strong>การตรวจสอบโหมด Guest (<code class="dr-code">preview=guest</code>) ใน Tracking Sync:</strong><br>
            ในหน้า <code class="dr-code">/backend/tracking-sync</code> สามารถค้นหาด้วยรหัส <code class="dr-code">PO-0000X</code>, <code class="dr-code">OR-0000X</code>, <code class="dr-code">QT-0000X</code> หรือเลขพัสดุ แล้วสลับดูตัวอย่างมุมมอง Guest เพื่อให้มั่นใจว่าข้อมูลส่วนบุคคล (เช่น อีเมล/เบอร์โทรลูกค้า) ถูก Mask ป้องกันตามมาตรฐาน PDPA ก่อนลูกค้าเปิดดูที่ <code class="dr-code">/purchase_history</code>
          </div>
        </div>

        <h3 class="dr-manual-subhead">การออกใบเสนอราคาแบบ Canvas (Word + Canva) และการส่งให้ลูกค้า</h3>
        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr>
                <th>ขั้นตอน</th>
                <th>การใช้งานในระบบ</th>
                <th>ผลลัพธ์</th>
              </tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>1. เข้าหน้าจัดการใบเสนอราคา</strong></td>
                <td>เปิด <code class="dr-code">/backend/list_quotation</code> กดปุ่มแก้ไข (ไอคอนดินสอ) เพื่อดูรายละเอียด หรือคลิกที่เลข <code class="dr-code">QT-000xx</code> ในตารางโดยตรง</td>
                <td>เข้าสู่หน้า <code class="dr-code">/backend/quotation-builder/{id}</code> ทันที</td>
              </tr>
              <tr>
                <td><strong>2. ออกแบบใบเสนอราคาบน Canvas</strong></td>
                <td>ลากวางและปรับขนาด Object บนกระดาษ A4 (หัวเอกสารบริษัท, ข้อมูลลูกค้า, กล่องข้อความ, รูปภาพ/ตราประทับ/ลายเซ็น, เส้นคั่น, ตารางสินค้าพร้อมคำนวณ VAT 7% อัตโนมัติ)</td>
                <td>สามารถกด <strong>บันทึกร่าง</strong> เพื่อกลับมาแก้ไขต่อได้ตลอดเวลา</td>
              </tr>
              <tr>
                <td><strong>3. Export เอกสาร</strong></td>
                <td>กดปุ่ม <strong>Export .DOCX</strong> หรือ <strong>Export .PDF</strong> บนแถบเครื่องมือด้านบน</td>
                <td>ดาวน์โหลดไฟล์ Word (.docx) หรือ PDF (.pdf) ตามรูปแบบที่จัดไว้บน Canvas</td>
              </tr>
              <tr>
                <td><strong>4. ส่งให้ลูกค้าทันที</strong></td>
                <td>กดปุ่ม <strong>ส่งให้ลูกค้าทันที</strong> เพื่อสร้างไฟล์ PDF และส่งออกอัตโนมัติ</td>
                <td>
                  • ส่งอีเมลแนบไฟล์ PDF ให้ลูกค้า<br>
                  • แสดงปุ่มดาวน์โหลด PDF ในหน้าโปรไฟล์ (<code class="dr-code">/profile</code> และ <code class="dr-code">/purchase_history</code>)<br>
                  • สร้าง<strong>การแจ้งเตือนกระดิ่ง</strong>บนเว็บไซต์หลัก (เฉพาะสมาชิกที่ Sign up / Login แล้วเท่านั้น)
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/06-tracking-sync.png" data-lightbox-caption="หน้าซิงก์สถานะคำสั่งซื้อ & ใบเสนอราคา (/backend/tracking-sync) แสดงฟอร์มอัปเดตซ้ายและการ์ดตัวอย่างลูกค้าขวา">
            <img src="/backend/img/manual/06-tracking-sync.png" alt="ตัวอย่างหน้าซิงก์สถานะ /backend/tracking-sync" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 6:</strong> หน้า <code class="dr-code">/backend/tracking-sync</code> — ด้านซ้ายอัปเดตสถานะและเลขพัสดุ ด้านขวาจำลองการ์ดบน <code class="dr-code">/purchase_history</code> แบบเรียลไทม์</span>
          </figcaption>
        </figure>

        <h3 class="dr-manual-subhead">ภาพประกอบขั้นตอนทดสอบครบวงจร (E2E: สั่งซื้อ PO/QT → จัดการหลังบ้าน → แจ้งเตือน &amp; /purchase_history)</h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:14px;margin-top:10px;">
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/14-e2e-qt-confirmation.png" data-lightbox-caption="1. ยืนยันคำขอใบเสนอราคา (QT-00022) จากหน้า /request-quote">
              <img src="/backend/img/manual/14-e2e-qt-confirmation.png" alt="ยืนยันคำขอใบเสนอราคา QT-00022" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.1:</strong> ยืนยันคำขอใบเสนอราคา (<code class="dr-code">QT-00022</code>) บน <code class="dr-code">/request-quote</code></span>
            </figcaption>
          </figure>
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/16-e2e-po-confirmation.png" data-lightbox-caption="2. ยืนยันคำสั่งซื้อสินค้า (PO-00020) ที่ /order_detail/20">
              <img src="/backend/img/manual/16-e2e-po-confirmation.png" alt="ยืนยันคำสั่งซื้อ PO-00020" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.2:</strong> ยืนยันคำสั่งซื้อ (<code class="dr-code">PO-00020</code>) ที่ <code class="dr-code">/order_detail/20</code></span>
            </figcaption>
          </figure>
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/17-e2e-po-status-update.png" data-lightbox-caption="3. อัปเดตสถานะ PO-00020 เป็น 'ชำระเงินเสร็จสิ้น' ใน /backend/purchaseorder_view/20">
              <img src="/backend/img/manual/17-e2e-po-status-update.png" alt="อัปเดตสถานะ PO-00020" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.3:</strong> อัปเดตสถานะ <code class="dr-code">PO-00020</code> ใน <code class="dr-code">/backend/purchaseorder_view/20</code></span>
            </figcaption>
          </figure>
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/19-e2e-quotation-builder.png" data-lightbox-caption="4. จัดทำใบเสนอราคา QT-00022 บน Canvas (/backend/quotation-builder/22)">
              <img src="/backend/img/manual/19-e2e-quotation-builder.png" alt="Quotation Builder QT-00022" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.4:</strong> จัดทำใบเสนอราคาบน <code class="dr-code">/backend/quotation-builder/22</code></span>
            </figcaption>
          </figure>
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/20-e2e-quotation-sent.png" data-lightbox-caption="5. ยืนยันการส่งใบเสนอราคาให้ลูกค้าทันที (ส่งใบเสนอราคาเรียบร้อย!)">
              <img src="/backend/img/manual/20-e2e-quotation-sent.png" alt="ส่งใบเสนอราคาเรียบร้อย" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.5:</strong> ยืนยันหลังกดปุ่ม <strong>ส่งให้ลูกค้าทันที</strong></span>
            </figcaption>
          </figure>
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/21-e2e-customer-notification.png" data-lightbox-caption="6. แจ้งเตือนกระดิ่งบนเว็บไซต์หลักแสดงข้อความ 'ได้รับใบเสนอราคา QT-00022'">
              <img src="/backend/img/manual/21-e2e-customer-notification.png" alt="แจ้งเตือนลูกค้าหน้าเว็บไซต์หลัก" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.6:</strong> แจ้งเตือนกระดิ่งบนเว็บไซต์หลักเมื่อลูกค้าได้รับใบเสนอราคา</span>
            </figcaption>
          </figure>
          <figure class="dr-figure" style="margin:0;">
            <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/22-e2e-purchase-history-qt-po.png" data-lightbox-caption="7. หน้า /purchase_history?code=QT-00022 แสดงสถานะ QT ครบ 4 ขั้นตอน ปุ่มดาวน์โหลด PDF และสถานะ PO-00020">
              <img src="/backend/img/manual/22-e2e-purchase-history-qt-po.png" alt="หน้า purchase_history แสดง QT และ PO" loading="lazy">
              <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
            </button>
            <figcaption class="dr-figure-caption">
              <span><strong>ภาพที่ 6.7:</strong> หน้า <code class="dr-code">/purchase_history?code=QT-00022</code> แสดงสถานะ QT, PDF และ PO</span>
            </figcaption>
          </figure>
        </div>
      </section>

      {{-- SECTION 06 --}}
      <section id="sec-catalog" class="dr-manual-section" data-roles="all admin">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">precision_manufacturing</span></div>
            <div>
              <h2>06. จัดการสินค้า เครื่องจักร และโครงสร้างหมวดหมู่</h2>
              <p>การเพิ่มสินค้าพร้อมส่ง เครื่องจักร/โซลูชันวิศวกรรม รูปภาพสเปค และโครงสร้าง Type → Category → Brand</p>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="/backend/listproduct" class="dr-btn dr-btn-sm">สินค้าพร้อมส่ง</a>
            <a href="/backend/listmachine" class="dr-btn dr-btn-sm">เครื่องจักร &amp; โซลูชัน</a>
          </div>
        </div>

        <ol class="dr-manual-steps">
          <li><span class="dr-step-num">1</span><div><strong>จัดเตรียมโครงสร้างก่อนเพิ่มสินค้า:</strong> ตรวจสอบความครบถ้วนตามลำดับ <strong>ประเภทสินค้า</strong> (<code class="dr-code">/backend/manage_type_product</code>) → <strong>หมวดหมู่</strong> (<code class="dr-code">/backend/manage_category_product</code>) → <strong>แบรนด์</strong> (<code class="dr-code">/backend/manage_brand_product</code>) เพราะหน้าเพิ่มสินค้าจะดึงหมวดหมู่แบบสัมพันธ์กับประเภทสินค้าที่เลือก</div></li>
          <li><span class="dr-step-num">2</span><div><strong>เพิ่มสินค้าพร้อมส่ง (<code class="dr-code">/backend/newproduct</code>):</strong> กรอกชื่อสินค้า รุ่น (<code class="dr-code">model_name</code>), จำนวนคงเหลือหน้าเว็บ (<code class="dr-code">amount_units</code>), ราคาปกติ/ราคาขาย และสถานะเผยแพร่ จากนั้นเข้าไปเพิ่มแกลเลอรีรูปสินค้า (<code class="dr-code">add_img_product</code>) และรูปตารางสเปค (<code class="dr-code">add_img_spec_product</code>)</div></li>
          <li><span class="dr-step-num">3</span><div><strong>เพิ่มเครื่องจักร &amp; โซลูชัน (<code class="dr-code">/backend/newmachine</code>):</strong> ใช้สำหรับงานระบบอัตโนมัติ/เครื่องจักรสั่งทำที่แสดงบนหน้า <code class="dr-code">/solutions</code> พร้อมจัดการรูปภาพประกอบ (<code class="dr-code">add_img_machine</code>) และสามารถนำมาผูกสูตรอะไหล่ BOM ในระบบ DRD ได้</div></li>
        </ol>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/07-products-catalog.png" data-lightbox-caption="หน้าจัดการสินค้า เครื่องจักร และหมวดหมู่ (/backend/listproduct) พร้อมตัวกรอง Type / Category / Brand">
            <img src="/backend/img/manual/07-products-catalog.png" alt="ตัวอย่างหน้าจัดการสินค้าพร้อมส่ง /backend/listproduct" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 7:</strong> หน้าจัดการสินค้า (<code class="dr-code">/backend/listproduct</code>) แสดงแท็บสินค้าพร้อมส่ง เครื่องจักร/โซลูชัน ประเภท หมวดหมู่ และแบรนด์</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 07 --}}
      <section id="sec-members" class="dr-manual-section" data-roles="all admin">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">group</span></div>
            <div>
              <h2>07. จัดการสมาชิกและลูกค้าองค์กร (/backend/member)</h2>
              <p>บริหารบัญชีลูกค้า B2B และลูกค้าทั่วไป ที่อยู่จัดส่งหลายรายการ สถานะยืนยันอีเมล และการรีเซ็ตรหัสผ่าน</p>
            </div>
          </div>
          <a href="/backend/member" class="dr-btn dr-btn-sm">เปิดหน้าจัดการสมาชิก</a>
        </div>

        <div class="dr-manual-prose">
          <p>
            ด้านบนของหน้าสมาชิกจะแสดง KPI 4 ค่าทันที ได้แก่ <em>สมาชิกในรายการ</em>, <em>ยืนยันอีเมลแล้ว (Email Verified)</em>, <em>ใช้งานปกติ (Active)</em> และ <em>ระงับการใช้งาน (Suspended)</em> โดยผู้ดูแลระบบสามารถทำรายการได้ดังนี้:
          </p>
        </div>
        <ul class="dr-manual-bullets">
          <li><strong>เพิ่มหรือแก้ไขสมาชิก (<code class="dr-code">/backend/member_add</code>, <code class="dr-code">member_edit/{id}</code>):</strong> อัปเดตข้อมูลติดต่อ คำนำหน้า ชื่อ-สกุล เบอร์โทร และปรับสถานะบัญชีเป็นใช้งาน/ระงับ</li>
          <li><strong>จัดการที่อยู่จัดส่ง/ออกใบกำกับภาษี (<code class="dr-code">/backend/member_address/{id}</code>):</strong> เพิ่มหรือลบที่อยู่จัดส่งของลูกค้าองค์กรได้หลายสาขา</li>
          <li><strong>รีเซ็ตรหัสผ่านลูกค้า (<code class="dr-code">/backend/member_reset_password/{id}</code>):</strong> กำหนดรหัสผ่านใหม่ให้ลูกค้า (ขั้นต่ำ 8 ตัวอักษร) ในกรณีลูกค้าเข้าใช้งานไม่ได้</li>
        </ul>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/08-members-list.png" data-lightbox-caption="หน้าจัดการสมาชิกและลูกค้าองค์กร (/backend/member) แสดง KPI สมาชิกและเครื่องมือจัดการบัญชี">
            <img src="/backend/img/manual/08-members-list.png" alt="ตัวอย่างหน้าจัดการสมาชิก /backend/member" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 8:</strong> หน้าจัดการสมาชิกและลูกค้าองค์กร (<code class="dr-code">/backend/member</code>) พร้อมแถบสถานะการยืนยันอีเมลและสถานะบัญชี</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 08 --}}
      <section id="sec-system" class="dr-manual-section" data-roles="all admin programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">settings</span></div>
            <div>
              <h2>08. ตั้งค่าระบบ ผู้ใช้งานหลังบ้าน เนื้อหา การสื่อสาร และ Audit Logs</h2>
              <p>การสร้างบัญชี Username/Password กำหนดตำแหน่งและระดับสิทธิ์ ระบบสื่อสาร Audit Trail และ Role Matrix</p>
            </div>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            <a href="/backend/staff" class="dr-btn dr-btn-sm dr-btn-primary">ผู้ใช้งานหลังบ้าน (/backend/staff)</a>
            <a href="/backend/list_article" class="dr-btn dr-btn-sm">บทความ &amp; คอนแทค</a>
            <a href="/backend/audit-logs" class="dr-btn dr-btn-sm">Audit Logs</a>
            <a href="/backend/dashboard?view=admin" class="dr-btn dr-btn-sm">ผู้ปฏิบัติงาน DRD</a>
          </div>
        </div>

        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr><th>เมนูย่อย</th><th>URL</th><th>รายละเอียดการใช้งานที่สำคัญ</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>ผู้ใช้งานระบบหลังบ้าน (Backend Staff)</strong></td>
                <td><code class="dr-code">/backend/staff</code></td>
                <td>เพิ่ม/แก้ไขบัญชีพนักงานสำหรับล็อกอิน <code class="dr-code">/backend-login</code> กำหนด <strong>Username, Password</strong> (ขั้นต่ำ 8 ตัวอักษร + ปุ่มสุ่ม), ชื่อ-นามสกุล, ตำแหน่ง, แผนก, เบอร์โทร, อีเมล (หากเว้นว่างจะสร้างอีเมลภายในให้อัตโนมัติ), ระดับสิทธิ์ 6 ระดับ และเปิด/ปิดการใช้งานบัญชี พร้อมซิงก์ข้อมูล 2 ทางกับ <code class="dr-code">drd_users</code> อัตโนมัติ</td>
              </tr>
              <tr>
                <td><strong>โปรไฟล์พนักงาน (Self-Profile)</strong></td>
                <td><code class="dr-code">/backend/staff_profile</code></td>
                <td>เข้าได้ทุกบทบาท ใช้ดูระดับสิทธิ์ของตนเอง แก้ไขข้อมูลพื้นฐาน (ชื่อ, ตำแหน่ง, แผนก, เบอร์โทร, Username, อีเมล) และเปลี่ยนรหัสผ่านส่วนตัวโดยไม่สามารถยกระดับสิทธิ์ตนเองได้</td>
              </tr>
              <tr>
                <td><strong>บทความ &amp; ข่าวสาร</strong></td>
                <td><code class="dr-code">/backend/list_article</code></td>
                <td>เขียนบทความด้วย Canvas Editor รองรับ 2 ภาษา (TH/EN) อัปโหลดรูป (<code class="dr-code">jpg/jpeg/png/webp</code> ≤ 5MB) และวิดีโอ (<code class="dr-code">mp4/webm</code> ≤ 50MB) พร้อมตั้งสถานะ ปกติ/ระงับ</td>
              </tr>
              <tr>
                <td><strong>ข้อความติดต่อ (Contacts)</strong></td>
                <td><code class="dr-code">/backend/contacts</code></td>
                <td>ดู แก้ไข เพิ่ม และลบข้อมูลผู้ติดต่อ B2B ที่ส่งเข้ามาหรือบันทึกเพิ่มเติม</td>
              </tr>
              <tr>
                <td><strong>ลิงก์โปรแกรม</strong></td>
                <td><code class="dr-code">/backend/link_program</code></td>
                <td>จัดการลิงก์ดาวน์โหลดโปรแกรม/คู่มือภายนอก กรองตามสถานะและ <code class="dr-code">Level (1–3)</code></td>
              </tr>
              <tr>
                <td><strong>ส่งอีเมล (Mail)</strong></td>
                <td><code class="dr-code">/backend/mail</code></td>
                <td>ส่งอีเมลแจ้งลูกค้าจาก <code class="dr-code">noreply@duckriders.co.th</code> (ระบุ Subject, อีเมลผู้รับ 1 อีเมล, หัวเรื่อง และเนื้อหา)</td>
              </tr>
              <tr>
                <td><strong>บันทึกการใช้งาน (Audit Logs)</strong></td>
                <td><code class="dr-code">/backend/audit-logs</code></td>
                <td>ตรวจสอบย้อนหลังทุก Action สำคัญ (Asia/Bangkok) รวมทั้งการล็อกอินและสร้าง/แก้ไขผู้ใช้งาน กรองตามคำค้น, Action, Role (4/8), ช่วงวันที่ พร้อมดู Target, JSON Details และ IP Address</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h3 class="dr-manual-subhead">ตารางสรุปสิทธิ์ผู้ใช้งาน (Role Matrix)</h3>
        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr><th>ระดับสิทธิ์ / Role</th><th>ระบบที่ควบคุม</th><th>ขอบเขตการเข้าถึงจริง (บังคับทั้ง Sidebar และ Route Middleware)</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>Master Admin (<code class="dr-code">ADMIN</code> · <code class="dr-code">user_type = 4</code>)</strong></td>
                <td>Laravel &amp; DRD (Full)</td>
                <td>สิทธิ์เต็มทุกโมดูล: จัดการผู้ใช้งานหลังบ้าน (<code class="dr-code">/backend/staff</code>), อนุมัติใบเสนอราคา, คำสั่งซื้อ, สินค้า, สมาชิก, เนื้อหา, สต๊อก, โปรเจกต์, KPI, AI และ Audit Logs</td>
              </tr>
              <tr>
                <td><strong>Programmer (<code class="dr-code">PROGRAMMER</code> · <code class="dr-code">user_type = 8</code>)</strong></td>
                <td>Laravel &amp; DRD (Full Dev)</td>
                <td>เข้าถึงเมนู <code class="dr-code">/backend</code> และ DRD Operations ได้ครบทุกโมดูล (รวมบทความ, Link Program, Mail, ผู้ใช้งานหลังบ้าน, AI และ Audit Logs)</td>
              </tr>
              <tr>
                <td><strong><code class="dr-code">PROJECT_MANAGER</code></strong></td>
                <td>Operations, Catalog &amp; Sales</td>
                <td>เข้าถึง Dashboard, โปรเจกต์/Gantt, Task, KPI, สต๊อก/BOM/PO, คำสั่งซื้อ &amp; ใบเสนอราคา, สินค้า/เครื่องจักร และ Typhoon AI <em>(ไม่เห็นและเข้าไม่ได้: จัดการผู้ใช้งานหลังบ้าน, สมาชิก, บทความ/Mail, Audit Logs)</em></td>
              </tr>
              <tr>
                <td><strong><code class="dr-code">TEAM_LEADER</code></strong></td>
                <td>DRD Projects &amp; Tasks</td>
                <td>ดู Dashboard, โปรเจกต์, สร้าง/มอบหมาย/ตรวจรับ Task, ตาราง Gantt, KPI, คู่มือ, Sandbox และโปรไฟล์ตนเอง</td>
              </tr>
              <tr>
                <td><strong><code class="dr-code">STORE</code></strong></td>
                <td>Stock, Products &amp; Sales</td>
                <td>เข้าถึง Dashboard, สต๊อก/BOM/ใบขอซื้อ, สินค้า/เครื่องจักร, คำสั่งซื้อ &amp; ใบเสนอราคา/Tracking Sync, ของแถมเกม FujiMAC, คู่มือ, Sandbox และโปรไฟล์ตนเอง</td>
              </tr>
              <tr>
                <td><strong><code class="dr-code">STAFF</code></strong></td>
                <td>Field / Technician</td>
                <td>เข้าถึง Dashboard, รายการงานที่ตนเองรับผิดชอบ (My Tasks), คู่มือ, Sandbox และโปรไฟล์ตนเอง (<code class="dr-code">/backend/staff_profile</code>) — เมนูอื่นถูกซ่อนจาก Sidebar และบล็อกด้วย HTTP <code class="dr-code">403</code></td>
              </tr>
            </tbody>
          </table>
        </div>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/09-audit-logs.png" data-lightbox-caption="หน้าบันทึกการใช้งานระบบ Audit Logs (/backend/audit-logs) แสดงตัวกรอง Action/Role/วันที่ และรายละเอียด JSON">
            <img src="/backend/img/manual/09-audit-logs.png" alt="ตัวอย่างหน้าบันทึกการใช้งานระบบ /backend/audit-logs" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 9:</strong> หน้าบันทึกการใช้งาน (<code class="dr-code">/backend/audit-logs</code>) สำหรับตรวจสอบย้อนหลังการกระทำในระบบและ IP Address</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 09 --}}
      <section id="sec-sandbox" class="dr-manual-section" data-roles="all admin pm store staff programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">interactive_space</span></div>
            <div>
              <h2>09. ระบบจำลองการใช้งานทีละขั้นตอน (Sandbox Interactive Guide)</h2>
              <p>สนามฝึกปฏิบัติงานสำหรับผู้ใช้งานใหม่ 5 หมวดฟีเจอร์ (17 ขั้นตอน) พร้อมโหมด Auto-Demo และ Spotlight Focus โดยไม่กระทบฐานข้อมูลจริง</p>
            </div>
          </div>
          <a href="/backend/sandbox-guide" class="dr-btn dr-btn-sm">เปิดโหมดจำลอง (Sandbox)</a>
        </div>

        <div class="dr-callout is-tip">
          <span class="material-symbols-outlined">verified_user</span>
          <div>
            <strong>ปลอดภัยต่อข้อมูลจริง 100%:</strong> ทุกการคลิก การย้ายการ์ด Kanban การตัดสต๊อก การสร้างบัญชีผู้ใช้งานจำลอง หรือการเปลี่ยนสถานะ QT/PO ในหน้า
            <code class="dr-code">/backend/sandbox-guide</code> ทำงานบนหน่วยความจำฝั่งเบราว์เซอร์ (<code class="dr-code">sessionStorage</code>) เท่านั้น
            ไม่มีการส่งคำสั่งเขียนหรือลบไปยังฐานข้อมูลจริง และกดปุ่ม <strong>รีเซ็ตข้อมูลจำลอง</strong> เพื่อเริ่มต้นใหม่ได้ตลอดเวลา
          </div>
        </div>

        <h3 class="dr-manual-subhead">โครงสร้างบทเรียนจำลอง 5 ประเภทฟีเจอร์ (17 ขั้นตอน)</h3>
        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr><th>รหัส Track</th><th>หัวข้อที่ฝึกปฏิบัติ</th><th>ตัวอย่างการทำงานจำลอง</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><strong class="font-mono-code">TRACK 01</strong></td>
                <td><strong>โปรเจกต์ &amp; งานวิศวกรรม</strong> (4 ขั้น)</td>
                <td>สร้างโครงการจำลอง สลับบอร์ด Kanban ปลดล็อกงานติดปัญหา (<code class="dr-code">BLOCKED</code>) และเปิดดู KPI ต้นทาง</td>
              </tr>
              <tr>
                <td><strong class="font-mono-code">TRACK 02</strong></td>
                <td><strong>สต๊อก อะไหล่ &amp; สูตร BOM</strong> (4 ขั้น)</td>
                <td>ตรวจรหัส SKU คงเหลือต่ำ จองอะไหล่ตามสูตร BOM สร้างใบขอซื้อ และรับของเข้าคลังจำลอง</td>
              </tr>
              <tr>
                <td><strong class="font-mono-code">TRACK 03</strong></td>
                <td><strong>คำสั่งซื้อ QT/PO &amp; Sync</strong> (4 ขั้น)</td>
                <td>ออกใบเสนอราคา Canvas แปลง QT เป็น Project อัปเดตเลข Tracking และสลับดูโหมด Guest Mask PII</td>
              </tr>
              <tr>
                <td><strong class="font-mono-code">TRACK 04</strong></td>
                <td><strong>สินค้า หมวดหมู่ &amp; บทความ</strong> (2 ขั้น)</td>
                <td>เพิ่มสินค้าตามโครงสร้าง Type → Category → Brand และสลับสถานะบทความ 2 ภาษา</td>
              </tr>
              <tr>
                <td><strong class="font-mono-code">TRACK 05</strong></td>
                <td><strong>ผู้ใช้งาน สิทธิ์ &amp; Audit Logs</strong> (4 ขั้น)</td>
                <td>จำลองสร้างบัญชีพนักงาน (<code class="dr-code">Username / Password / ตำแหน่ง / ระดับสิทธิ์</code>) ทดลองปิด/เปิดสถานะ ทดสอบ <strong>Role Matrix Simulator</strong> ทั้ง 6 บทบาท และตรวจ Audit Logs</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h3 class="dr-manual-subhead">เครื่องมือช่วยเรียนรู้สำหรับมือใหม่</h3>
        <ul class="dr-manual-bullets">
          <li><strong>ทำให้ดูอัตโนมัติ (Auto-Demo):</strong> เมื่อกดปุ่ม <em>ทำให้ดูอัตโนมัติ (Auto-Demo)</em> ในแต่ละขั้นตอน ระบบจะเลื่อนหน้าจอ วางไฮไลต์ และสาธิตการคลิกตามลำดับให้อัตโนมัติพร้อมคำอธิบายบน Coach Rail</li>
          <li><strong>โฟกัสจุดคลิก (Spotlight Focus):</strong> ระบบจะหรี่ฉากหลังรวมถึงแถบ Coach Rail ลงเล็กน้อยและเจาะสว่างเฉพาะปุ่มเป้าหมาย (<code class="dr-code">#sbSpotlight</code>) พร้อมปุ่มสลับ <strong>โฟกัสจุดคลิก: เปิด / ปิด</strong> (ค่าเริ่มต้น = เปิด)</li>
          <li><strong>รีเซ็ตข้อมูลจำลอง:</strong> ล้างสถานะความคืบหน้าและข้อมูลจำลองใน <code class="dr-code">sessionStorage</code> ให้กลับมาเป็นศูนย์ได้ในคลิกเดียว</li>
        </ul>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/11-sandbox-guide.png" data-lightbox-caption="หน้าจอระบบจำลองการใช้งาน (/backend/sandbox-guide) พร้อม Spotlight Focus, Coach Rail และปุ่ม Auto-Demo">
            <img src="/backend/img/manual/11-sandbox-guide.png" alt="ตัวอย่างหน้าจอจำลองการใช้งาน /backend/sandbox-guide" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 10:</strong> หน้าจอระบบจำลองการใช้งาน (<code class="dr-code">/backend/sandbox-guide</code>) แสดงการโฟกัสจุดคลิกแบบ Spotlight และบทเรียน 5 Tracks</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 10 --}}
      <section id="sec-typhoon" class="dr-manual-section" data-roles="all admin pm store programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">auto_awesome</span></div>
            <div>
              <h2>10. ผู้ช่วย Typhoon AI &amp; ระบบ Automation หลังบ้าน</h2>
              <p>ผู้ช่วย AI ภาษาไทยที่ช่วยสรุปสถานการณ์รายวัน ร่างข้อความ QT/PO เขียนคอนเทนต์สินค้า และช่วยกรอกหมายเหตุจากทุกหน้า</p>
            </div>
          </div>
          <a href="/backend/ai-assistant" class="dr-btn dr-btn-sm">เปิดศูนย์ผู้ช่วย Typhoon AI</a>
        </div>

        <h3 class="dr-manual-subhead">4 ฟีเจอร์หลักในศูนย์ผู้ช่วย Typhoon AI (<code class="dr-code">/backend/ai-assistant</code>)</h3>
        <div class="dr-manual-table-wrap">
          <table class="dr-manual-table">
            <thead>
              <tr><th>แท็บ / โหมดใช้งาน</th><th>Endpoint</th><th>สิ่งที่ช่วยงานได้จริง</th></tr>
            </thead>
            <tbody>
              <tr>
                <td><strong>1. Daily Briefing</strong></td>
                <td><code class="dr-code">POST /backend/ai-assistant/briefing</code></td>
                <td>ดึงตัวเลขสรุปคำสั่งซื้อรอทำ ใบเสนอราคารอตอบ งานโปรเจกต์ และ SKU สต๊อกต่ำ มาเรียบเรียงเป็นรายงานประจำวันพร้อมลำดับความสำคัญ</td>
              </tr>
              <tr>
                <td><strong>2. Draft QT / PO Note</strong></td>
                <td><code class="dr-code">POST /backend/ai-assistant/draft-note</code></td>
                <td>ร่างข้อความตอบกลับใบเสนอราคา หมายเหตุคำสั่งซื้อ หรือข้อความแจ้งเลขพัสดุ/เลื่อนกำหนดส่งให้ลูกค้าอย่างสุภาพและครบถ้วน</td>
              </tr>
              <tr>
                <td><strong>3. Copywriter (TH / EN)</strong></td>
                <td><code class="dr-code">POST /backend/ai-assistant/generate-copy</code></td>
                <td>ช่วยเขียนรายละเอียดสินค้า เครื่องจักรอุตสาหกรรม หรือบทความความรู้ทั้งภาษาไทยและภาษาอังกฤษ</td>
              </tr>
              <tr>
                <td><strong>4. Ops Copilot Chat</strong></td>
                <td><code class="dr-code">POST /backend/ai-assistant/chat</code></td>
                <td>ช่องสนทนาถาม-ตอบงานหลังบ้าน ขั้นตอนการทำงาน และสรุปแนวทางแก้ปัญหา รองรับการแสดงผล <strong>Markdown</strong> (หัวข้อ, รายการตัวเลข, โค้ด, ตาราง) พร้อม Bubble Rise motion</td>
              </tr>
            </tbody>
          </table>
        </div>

        <h3 class="dr-manual-subhead">ปุ่ม Automation ทุกหน้า: "⚡ ร่างหมายเหตุด้วย Typhoon AI"</h3>
        <ul class="dr-manual-bullets">
          <li><strong>แทรกอัตโนมัติเหนือช่องข้อความทุกหน้า:</strong> ในหน้าที่มีช่อง <code class="dr-code">&lt;textarea&gt;</code> (เช่น หมายเหตุคำสั่งซื้อ ใบเสนอราคา รายละเอียดสินค้า บทความ) ระบบจะสร้างปุ่ม <strong>⚡ ร่างหมายเหตุด้วย Typhoon AI</strong> ให้อัตโนมัติ</li>
          <li><strong>ปุ่มลัดลอยมุมขวาล่าง &amp; Topbar:</strong> สามารถเปิดลิ้นชัก <strong>Typhoon AI Drawer</strong> จากปุ่มลัดมุมขวาล่าง หรือคลิกไอคอน <code class="dr-code">auto_awesome</code> บนแถบ Topbar เพื่อร่างข้อความแล้วกดแทรกลงช่องกรอกที่กำลังใช้งานได้ทันที</li>
        </ul>

        <div class="dr-callout is-warn">
          <span class="material-symbols-outlined">policy</span>
          <div>
            <strong>ความปลอดภัย คีย์ API และ PDPA:</strong> การเชื่อมต่อโมเดล <code class="dr-code">typhoon-v2.5-30b-a3b-instruct</code> ทำงานผ่านเซิร์ฟเวอร์ Laravel เท่านั้น โดยเก็บ <code class="dr-code">TYPHOON_API_KEY</code> ไว้ในไฟล์ <code class="dr-code">.env</code> (ไม่ส่งออกไปยังเบราว์เซอร์)
            ระบบส่งเฉพาะข้อมูลบริบทเชิงปฏิบัติการที่จำเป็น (Data Minimization) จำกัดอัตราเรียกใช้งานไม่เกิน <strong>30 ครั้งต่อนาที</strong> และบันทึกประวัติทุกครั้งใน <strong>Audit Logs</strong> (<code class="dr-code">typhoon_ai_assist</code>)
          </div>
        </div>

        <figure class="dr-figure">
          <button type="button" class="dr-figure-btn" data-lightbox-src="/backend/img/manual/12-typhoon-ai.png" data-lightbox-caption="หน้าศูนย์ผู้ช่วย Typhoon AI (/backend/ai-assistant) แสดงผลสรุป Daily Briefing แบบ Markdown พร้อมแท็บ Draft, Copywriter และ Ops Chat">
            <img src="/backend/img/manual/12-typhoon-ai.png" alt="ตัวอย่างหน้าศูนย์ผู้ช่วย Typhoon AI /backend/ai-assistant" loading="lazy">
            <span class="dr-figure-zoom-badge"><span class="material-symbols-outlined">zoom_in</span> ขยายภาพ</span>
          </button>
          <figcaption class="dr-figure-caption">
            <span><strong>ภาพที่ 11:</strong> ศูนย์ผู้ช่วย <code class="dr-code">/backend/ai-assistant</code> (Typhoon AI) รองรับ Daily Briefing, ร่างหมายเหตุ QT/PO, Copywriter และ Ops Copilot Chat แบบ Markdown</span>
          </figcaption>
        </figure>
      </section>

      {{-- SECTION 11 --}}
      <section id="sec-faq" class="dr-manual-section" data-roles="all admin pm store staff programmer">
        <div class="dr-sec-head">
          <div class="dr-sec-title-wrap">
            <div class="dr-sec-icon"><span class="material-symbols-outlined">help_center</span></div>
            <div>
              <h2>11. แนวทางแก้ไขปัญหาที่พบบ่อย (Troubleshooting &amp; FAQ)</h2>
              <p>รวมสาเหตุและวิธีแก้ปัญหาเฉพาะหน้าเมื่อพบข้อผิดพลาดระหว่างปฏิบัติงาน</p>
            </div>
          </div>
        </div>

        <div class="dr-faq-list">
          <details class="dr-faq-item" open>
            <summary>
              <span>1. เข้าสู่ระบบ /backend-login ไม่ได้ หรือโดนบล็อกชั่วคราว</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              ตรวจสอบ 3 จุด: (1) บัญชีต้องมี <code class="dr-code">user_type</code> เป็น <strong>4</strong> หรือ <strong>8</strong>, <code class="dr-code">status = 1</code> และไม่ถูกระงับใน <code class="dr-code">drd_users</code> (สามารถกรอกได้ทั้ง <strong>Username</strong> หรือ <strong>Email</strong>), (2) หากกรอกผิดเกิน 5 ครั้งใน 1 นาที ระบบจะติด Rate Limit ให้รอครบ 1 นาทีแล้วลองใหม่, (3) หากลืมรหัสผ่าน ให้แอดมินเข้าไปตั้งรหัสผ่านใหม่ที่เมนู <code class="dr-code">/backend/staff</code>
            </div>
          </details>

          <details class="dr-faq-item">
            <summary>
              <span>2. ล็อกอินได้ แต่เปิดบางหน้าแล้วขึ้น "403 ไม่มีสิทธิ์เข้าถึง" หรือไม่เห็นเมนูใน Sidebar</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              ระบบหลังบ้านจำกัดการมองเห็นเมนูและตรวจสอบ Middleware ตามระดับสิทธิ์ (<code class="dr-code">ADMIN</code>, <code class="dr-code">PROGRAMMER</code>, <code class="dr-code">PROJECT_MANAGER</code>, <code class="dr-code">TEAM_LEADER</code>, <code class="dr-code">STORE</code>, <code class="dr-code">STAFF</code>) หากต้องการสิทธิ์เพิ่ม ให้ผู้ดูแลระดับ Master Admin เข้าไปปรับระดับสิทธิ์ของบัญชีได้ที่ <code class="dr-code">/backend/staff</code> (ข้อมูลจะซิงก์ไปยัง <code class="dr-code">drd_users</code> ให้อัตโนมัติ)
            </div>
          </details>

          <details class="dr-faq-item">
            <summary>
              <span>3. กด "ยืนยันเบิกทั้งชุดตาม BOM" แล้วขึ้นแจ้งเตือนว่าอะไหล่ในคลังไม่พอ</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              ระบบป้องกันการเบิกติดลบไว้ หากต้องการเบิกเฉพาะชิ้นที่มีอยู่จริงไปทำงานก่อน ให้กดยืนยันตัวเลือก <strong>Partial Issue</strong> จากกล่องข้อความยืนยัน ระบบจะตัดเบิกเฉพาะรายการที่พร้อมใช้และสร้างใบขอซื้อ (<code class="dr-code">PR/PO</code>) สำหรับส่วนที่ขาดให้อัตโนมัติในแท็บ <em>ใบขอซื้อ/เติมอะไหล่</em>
            </div>
          </details>

          <details class="dr-faq-item">
            <summary>
              <span>4. อัปเดตสถานะ PO หรือ QT แล้ว อยากเช็กว่าลูกค้าเห็นข้อมูลถูกต้องและไม่หลุดข้อมูลส่วนตัว</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              เปิดหน้า <code class="dr-code">/backend/tracking-sync</code> แล้วค้นหารหัสเอกสาร (เช่น <code class="dr-code">PO-00001</code> หรือ <code class="dr-code">QT-00005</code>) จากนั้นสลับโหมดจำลอง <strong>Guest Preview</strong> (<code class="dr-code">?preview=guest</code>) เพื่อตรวจดูการ์ดสถานะจริงแบบเดียวกับที่แสดงบน <code class="dr-code">/purchase_history</code>
            </div>
          </details>

          <details class="dr-faq-item">
            <summary>
              <span>5. แอดมินคนอื่นเข้าไปแก้ไขคำสั่งซื้อหรือบทความตอนไหน ตรวจสอบย้อนหลังอย่างไร</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              เปิดเมนู <strong>ตั้งค่าระบบ → บันทึกการใช้งาน (<code class="dr-code">/backend/audit-logs</code>)</strong> แล้วกรองตาม <em>Action</em> (เช่น <code class="dr-code">order_status_updated</code>, <code class="dr-code">article_updated</code>) หรือรหัสเอกสาร ระบบบันทึกเวลา Asia/Bangkok, User ID, Role, รายละเอียด JSON และ IP Address ไว้อย่างครบถ้วน
            </div>
          </details>

          <details class="dr-faq-item">
            <summary>
              <span>6. ทดลองกดใน "จำลองการใช้งาน (Sandbox)" แล้วจะกระทบสต๊อกหรือออเดอร์จริงไหม และปิดไฟโฟกัสอย่างไร</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              ไม่กระทบฐานข้อมูลจริง 100% เพราะหน้า <code class="dr-code">/backend/sandbox-guide</code> เก็บสถานะจำลองไว้ใน <code class="dr-code">sessionStorage</code> ของเบราว์เซอร์เท่านั้น หากไม่ต้องการให้หน้าจอมืดรอบจุดคลิก สามารถคลิกปุ่ม <strong>โฟกัสจุดคลิก: เปิด/ปิด</strong> บนแถบควบคุมด้านบนเพื่อสลับปิดได้ทันที
            </div>
          </details>

          <details class="dr-faq-item">
            <summary>
              <span>7. กดเรียกใช้ Typhoon AI หรือปุ่ม "⚡ ร่างหมายเหตุด้วย Typhoon AI" แล้วไม่ตอบสนอง</span>
              <span class="material-symbols-outlined">expand_more</span>
            </summary>
            <div class="dr-faq-answer">
              ตรวจสอบ 3 จุด: (1) ค่า <code class="dr-code">TYPHOON_API_KEY</code> และ <code class="dr-code">TYPHOON_MODEL</code> ในไฟล์ <code class="dr-code">.env</code> บนเซิร์ฟเวอร์ถูกต้อง, (2) ไม่ได้กดเรียกถี่เกิน Rate Limit (จำกัด <strong>30 ครั้งต่อนาที</strong>), และ (3) สามารถดูบันทึก error หรือประวัติการเรียกใช้งานได้ที่ <code class="dr-code">/backend/audit-logs</code> โดยกรอง Action <code class="dr-code">typhoon_ai_assist</code>
            </div>
          </details>
        </div>
      </section>
    </div>
  </div>

  {{-- Lightbox Modal for Manual Screenshots --}}
  <div id="manualLightbox" class="dr-lightbox" role="dialog" aria-modal="true" aria-labelledby="manualLightboxTitle" hidden>
    <div class="dr-lightbox-dialog">
      <div class="dr-lightbox-head">
        <h3 id="manualLightboxTitle" class="dr-lightbox-title">ตัวอย่างหน้าจอ</h3>
        <button type="button" id="manualLightboxClose" class="dr-lightbox-close" aria-label="ปิดภาพขยาย">×</button>
      </div>
      <div class="dr-lightbox-body">
        <img id="manualLightboxImg" src="" alt="">
      </div>
    </div>
  </div>
@endsection

{{-- สคริปต์ค้นหาหัวข้อในคู่มือ กรองตามบทบาทผู้ใช้ สลับสารบัญ และปุ่มพิมพ์คู่มือ --}}
@push('scripts')
<script>
  (function () {
    var searchInput = document.getElementById('manualSearchInput');
    var clearBtn = document.getElementById('manualSearchClear');
    var resetBtn = document.getElementById('manualResetBtn');
    var printBtn = document.getElementById('manualPrintBtn');
    var roleBtns = Array.prototype.slice.call(document.querySelectorAll('[data-role-filter]'));
    var sections = Array.prototype.slice.call(document.querySelectorAll('.dr-manual-section'));
    var tocLinks = Array.prototype.slice.call(document.querySelectorAll('.dr-toc-link'));
    var countEl = document.getElementById('manualVisibleCount');
    var emptyEl = document.getElementById('manualEmptyState');

    var activeRole = 'all';

    function applyFilters() {
      var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
      if (clearBtn) {
        clearBtn.classList.toggle('is-visible', q.length > 0);
      }

      var visibleCount = 0;
      sections.forEach(function (sec) {
        var roles = (sec.getAttribute('data-roles') || 'all').split(/\s+/);
        var roleMatch = activeRole === 'all' || roles.indexOf(activeRole) > -1;
        var textMatch = !q || sec.textContent.toLowerCase().indexOf(q) > -1;
        var show = roleMatch && textMatch;

        sec.classList.toggle('is-hidden', !show);
        if (show) {
          visibleCount += 1;
        }

        var toc = document.querySelector('.dr-toc-link[data-toc-target="' + sec.id + '"]');
        if (toc) {
          toc.classList.toggle('is-hidden', !show);
        }
      });

      if (countEl) {
        countEl.textContent = visibleCount === sections.length
          ? 'แสดงครบ ' + sections.length + ' หมวด'
          : 'แสดง ' + visibleCount + ' / ' + sections.length + ' หมวด';
      }
      if (emptyEl) {
        emptyEl.classList.toggle('is-visible', visibleCount === 0);
      }
    }

    if (searchInput) {
      searchInput.addEventListener('input', applyFilters);
    }

    if (clearBtn && searchInput) {
      clearBtn.addEventListener('click', function () {
        searchInput.value = '';
        applyFilters();
        searchInput.focus();
      });
    }

    if (resetBtn && searchInput) {
      resetBtn.addEventListener('click', function () {
        searchInput.value = '';
        activeRole = 'all';
        roleBtns.forEach(function (b) {
          b.classList.toggle('is-active', b.getAttribute('data-role-filter') === 'all');
        });
        applyFilters();
      });
    }

    roleBtns.forEach(function (btn) {
      btn.addEventListener('click', function () {
        activeRole = btn.getAttribute('data-role-filter') || 'all';
        roleBtns.forEach(function (b) {
          b.classList.toggle('is-active', b === btn);
        });
        applyFilters();
      });
    });

    // Reference Tabs inside manual sections
    document.querySelectorAll('[data-tab-group]').forEach(function (groupEl) {
      var groupName = groupEl.getAttribute('data-tab-group');
      var buttons = groupEl.querySelectorAll('[data-tab-target]');
      var panels = document.querySelectorAll('[data-tab-panel="' + groupName + '"]');

      buttons.forEach(function (btn) {
        btn.addEventListener('click', function () {
          var targetId = btn.getAttribute('data-tab-target');
          buttons.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
          panels.forEach(function (p) { p.classList.toggle('is-active', p.id === targetId); });
        });
      });
    });

    // Print button
    if (printBtn) {
      printBtn.addEventListener('click', function () {
        window.print();
      });
    }

    // Sticky TOC Scroll-Spy
    if ('IntersectionObserver' in window && sections.length && tocLinks.length) {
      var observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            var id = entry.target.id;
            tocLinks.forEach(function (link) {
              link.classList.toggle('is-active', link.getAttribute('data-toc-target') === id);
            });
          }
        });
      }, {
        rootMargin: '-20% 0px -65% 0px',
        threshold: 0.01
      });

      sections.forEach(function (sec) {
        observer.observe(sec);
      });
    }

    // Lightbox Zoom Modal for Manual Screenshots
    var lightbox = document.getElementById('manualLightbox');
    var lightboxImg = document.getElementById('manualLightboxImg');
    var lightboxTitle = document.getElementById('manualLightboxTitle');
    var lightboxClose = document.getElementById('manualLightboxClose');
    var lastTrigger = null;

    function openLightbox(src, caption, triggerEl) {
      if (!lightbox || !lightboxImg) return;
      lastTrigger = triggerEl || null;
      lightboxImg.src = src;
      lightboxImg.alt = caption || 'ภาพประกอบคู่มือ';
      if (lightboxTitle) {
        lightboxTitle.textContent = caption || 'ตัวอย่างหน้าจอ';
      }
      lightbox.hidden = false;
      lightbox.classList.add('is-open');
      if (lightboxClose) lightboxClose.focus();
    }

    function closeLightbox() {
      if (!lightbox) return;
      lightbox.classList.remove('is-open');
      lightbox.hidden = true;
      if (lightboxImg) lightboxImg.src = '';
      if (lastTrigger && typeof lastTrigger.focus === 'function') {
        lastTrigger.focus();
      }
    }

    document.querySelectorAll('[data-lightbox-src]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        openLightbox(
          btn.getAttribute('data-lightbox-src') || '',
          btn.getAttribute('data-lightbox-caption') || '',
          btn
        );
      });
    });

    if (lightboxClose) {
      lightboxClose.addEventListener('click', closeLightbox);
    }

    if (lightbox) {
      lightbox.addEventListener('click', function (e) {
        if (e.target === lightbox) {
          closeLightbox();
        }
      });
    }

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && lightbox && lightbox.classList.contains('is-open')) {
        closeLightbox();
      }
    });
  })();
</script>
@endpush
