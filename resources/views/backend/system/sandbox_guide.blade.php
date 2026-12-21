{{--
  ไฟล์: resources/views/backend/system/sandbox_guide.blade.php
  หน้าที่: หน้าจำลองการใช้งานระบบหลังบ้านทีละขั้นตอน (Interactive Sandbox) ข้อมูลทั้งหมดทำงานชั่วคราวในเบราว์เซอร์ ไม่กระทบฐานข้อมูลจริง พร้อมโหมด Auto-Demo และความคืบหน้า 5 Tracks / 17 ขั้นตอน
  Layout: backend.layouts.dashboard
  ตัวแปรที่รับเข้ามา: $staffName
--}}
@extends('backend.layouts.dashboard')

@section('title', 'จำลองการใช้งาน (Sandbox) — DuckRiders Industrial Console')

@push('styles')
<style>
  .dr-sb-banner {
    background: var(--dr-orange-soft);
    border: 1px solid #F4B995;
    border-radius: 12px;
    padding: 12px 16px;
    margin-bottom: 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
  }

  .dr-sb-banner-left {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #9A3412;
    font-size: 13.5px;
    line-height: 1.45;
  }

  .dr-sb-banner-left .material-symbols-outlined {
    color: var(--dr-orange);
    font-size: 22px;
    flex-shrink: 0;
  }

  .dr-sb-banner-actions {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }

  .dr-sb-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }

  .dr-sb-head h1 {
    margin: 0 0 4px;
    font-size: 23px;
    font-weight: 800;
    color: var(--dr-ink);
    letter-spacing: -0.02em;
  }

  .dr-sb-head p {
    margin: 0;
    font-size: 13.5px;
    color: var(--dr-ink-muted);
    max-width: 70ch;
  }

  .dr-sb-overall {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    padding: 8px 14px;
    border-radius: 10px;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    font-size: 13px;
    font-weight: 700;
    color: var(--dr-ink);
  }

  .dr-sb-tracks {
    display: grid;
    grid-template-columns: repeat(5, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 18px;
  }

  .dr-sb-track-btn {
    text-align: left;
    padding: 12px 13px;
    border-radius: 12px;
    border: 1px solid var(--dr-border);
    background: var(--dr-surface);
    cursor: pointer;
    font-family: inherit;
    transition: border-color 0.15s ease, background-color 0.15s ease;
    display: flex;
    flex-direction: column;
    gap: 6px;
  }

  .dr-sb-track-btn:hover {
    background: var(--dr-subtle);
  }

  .dr-sb-track-btn.is-active {
    border-color: var(--dr-emerald);
    background: var(--dr-sage-soft);
  }

  .dr-sb-track-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 6px;
    width: 100%;
  }

  .dr-sb-track-num {
    font-family: 'Source Code Pro', monospace;
    font-size: 11px;
    font-weight: 700;
    color: var(--dr-ink-muted);
  }

  .dr-sb-track-btn.is-active .dr-sb-track-num {
    color: var(--dr-emerald);
  }

  .dr-sb-track-title {
    font-size: 13.5px;
    font-weight: 800;
    color: var(--dr-ink);
    line-height: 1.3;
  }

  .dr-sb-track-sub {
    font-size: 11.5px;
    color: var(--dr-ink-muted);
  }

  .dr-sb-studio {
    display: grid;
    grid-template-columns: 340px minmax(0, 1fr);
    gap: 18px;
    align-items: start;
  }

  .dr-sb-coach {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    overflow: hidden;
    position: sticky;
    top: calc(var(--dr-topbar-h) + 14px);
  }

  .dr-sb-coach-head {
    background: var(--dr-info-soft);
    border-bottom: 1px solid #BAE6FD;
    padding: 14px 16px;
  }

  .dr-sb-coach-kicker {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    font-size: 11.5px;
    font-weight: 700;
    color: #0369A1;
    margin-bottom: 4px;
  }

  .dr-sb-coach-title {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: var(--dr-ink);
  }

  .dr-sb-progress-track {
    margin-top: 10px;
    height: 7px;
    border-radius: 9999px;
    background: rgba(2, 132, 199, 0.16);
    overflow: hidden;
  }

  .dr-sb-progress-fill {
    height: 100%;
    background: var(--dr-emerald);
    border-radius: 9999px;
    transition: width 0.25s ease;
  }

  .dr-sb-steps-list {
    padding: 12px;
    display: flex;
    flex-direction: column;
    gap: 8px;
  }

  .dr-sb-step-card {
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    padding: 11px 12px;
    background: var(--dr-canvas);
    cursor: pointer;
    transition: border-color 0.15s ease, background-color 0.15s ease;
  }

  .dr-sb-step-card.is-current {
    border-color: #0284C7;
    background: #F0F9FF;
  }

  .dr-sb-step-card.is-done {
    border-color: #A7F3D0;
    background: #F0FDF4;
  }

  .dr-sb-step-row {
    display: flex;
    align-items: flex-start;
    gap: 10px;
  }

  .dr-sb-step-badge {
    width: 24px;
    height: 24px;
    border-radius: 9999px;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border-strong);
    color: var(--dr-ink-sec);
    font-family: 'Source Code Pro', monospace;
    font-size: 11.5px;
    font-weight: 700;
    display: grid;
    place-items: center;
    flex-shrink: 0;
  }

  .dr-sb-step-card.is-current .dr-sb-step-badge {
    background: #0284C7;
    border-color: #0284C7;
    color: #FFFFFF;
  }

  .dr-sb-step-card.is-done .dr-sb-step-badge {
    background: var(--dr-emerald);
    border-color: var(--dr-emerald);
    color: #FFFFFF;
  }

  .dr-sb-step-title {
    font-size: 13px;
    font-weight: 700;
    color: var(--dr-ink);
    line-height: 1.35;
  }

  .dr-sb-step-desc {
    margin-top: 6px;
    font-size: 12.5px;
    line-height: 1.55;
    color: var(--dr-ink-sec);
  }

  .dr-sb-step-actions {
    margin-top: 10px;
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
  }

  .dr-sb-coach-foot {
    padding: 12px 14px;
    border-top: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    flex-wrap: wrap;
  }

  .dr-sb-workspace {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    overflow: hidden;
    min-width: 0;
  }

  .dr-sb-simbar {
    background: var(--dr-subtle);
    border-bottom: 1px solid var(--dr-border);
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }

  .dr-sb-simurl {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 10px;
    border-radius: 7px;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    font-family: 'Source Code Pro', monospace;
    font-size: 12px;
    color: var(--dr-ink-sec);
  }

  .dr-sb-sim-inner {
    padding: 18px 20px;
  }

  .dr-sb-sim-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 12px;
    flex-wrap: wrap;
    margin-bottom: 16px;
  }

  .dr-sb-sim-head h2 {
    margin: 0 0 3px;
    font-size: 18px;
    font-weight: 800;
    color: var(--dr-ink);
  }

  .dr-sb-sim-head p {
    margin: 0;
    font-size: 13px;
    color: var(--dr-ink-muted);
  }

  .dr-sb-subtabs {
    display: inline-flex;
    gap: 6px;
    padding: 4px;
    border-radius: 10px;
    background: var(--dr-subtle);
    border: 1px solid var(--dr-border);
    margin-bottom: 14px;
    flex-wrap: wrap;
  }

  .dr-sb-subtab {
    border: 0;
    background: transparent;
    padding: 6px 12px;
    border-radius: 7px;
    font-family: inherit;
    font-size: 12.5px;
    font-weight: 600;
    color: var(--dr-ink-muted);
    cursor: pointer;
  }

  .dr-sb-subtab.is-active {
    background: var(--dr-surface);
    color: var(--dr-emerald);
    border: 1px solid var(--dr-border);
  }

  .dr-sb-table-wrap {
    overflow-x: auto;
    border: 1px solid var(--dr-border);
    border-radius: 10px;
  }

  .dr-sb-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  .dr-sb-table th {
    background: var(--dr-subtle);
    padding: 9px 12px;
    text-align: left;
    font-size: 12px;
    font-weight: 700;
    color: var(--dr-ink-sec);
    border-bottom: 1px solid var(--dr-border);
    white-space: nowrap;
  }

  .dr-sb-table td {
    padding: 10px 12px;
    border-bottom: 1px solid #E7EDE8;
    vertical-align: middle;
    color: var(--dr-ink-sec);
  }

  .dr-sb-table tr:last-child td {
    border-bottom: 0;
  }

  .dr-sb-kanban {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 12px;
  }

  .dr-sb-kanban-col {
    background: var(--dr-canvas);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    padding: 10px;
    min-height: 140px;
  }

  .dr-sb-kanban-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--dr-ink);
    margin-bottom: 10px;
  }

  .dr-sb-kanban-card {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 9px;
    padding: 10px;
    margin-bottom: 8px;
  }

  .dr-sb-log-panel {
    margin-top: 18px;
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    background: var(--dr-canvas);
    overflow: hidden;
  }

  .dr-sb-log-head {
    padding: 9px 14px;
    background: var(--dr-subtle);
    border-bottom: 1px solid var(--dr-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 12.5px;
    font-weight: 700;
    color: var(--dr-ink);
  }

  .dr-sb-log-list {
    max-height: 165px;
    overflow-y: auto;
    padding: 8px 14px;
    font-family: 'Source Code Pro', monospace;
    font-size: 11.5px;
    color: var(--dr-ink-sec);
  }

  .dr-sb-log-item {
    padding: 4px 0;
    border-bottom: 1px dashed var(--dr-border);
  }

  .dr-sb-log-item:last-child {
    border-bottom: 0;
  }

  /* Beacon highlight for guided step target */
  .is-sb-beacon {
    outline: 3px solid var(--dr-orange) !important;
    outline-offset: 2px;
    box-shadow: 0 0 0 5px rgba(232, 97, 26, 0.22) !important;
    animation: drSbPulse 1.5s ease-in-out infinite;
  }

  @keyframes drSbPulse {
    0%, 100% { box-shadow: 0 0 0 4px rgba(232, 97, 26, 0.18); }
    50% { box-shadow: 0 0 0 8px rgba(232, 97, 26, 0.34); }
  }

  @media (prefers-reduced-motion: reduce) {
    .is-sb-beacon {
      animation: none;
    }
    .dr-sb-spotlight,
    .dr-sb-spotlight-tip {
      transition: none !important;
    }
  }

  .dr-sb-spotlight {
    position: fixed;
    z-index: 1050;
    pointer-events: none;
    border-radius: 10px;
    border: 2.5px solid var(--dr-orange);
    box-shadow: 0 0 0 9999px rgba(17, 28, 21, 0.34), 0 0 0 6px rgba(232, 97, 26, 0.24);
    opacity: 0;
    transition: top 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                left 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                width 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                height 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.18s ease;
  }

  .dr-sb-spotlight.is-active {
    opacity: 1;
  }

  .dr-sb-spotlight-tip {
    position: fixed;
    z-index: 1051;
    pointer-events: none;
    padding: 5px 10px;
    border-radius: 7px;
    background: var(--dr-ink);
    color: #FFFFFF;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    box-shadow: 0 6px 16px rgba(17, 28, 21, 0.22);
    opacity: 0;
    transition: top 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                left 0.24s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.18s ease;
  }

  .dr-sb-spotlight-tip.is-active {
    opacity: 1;
  }

  .dr-sb-modal-backdrop {
    display: none;
    position: fixed;
    inset: 0;
    z-index: 2050;
    background: rgba(17, 28, 21, 0.56);
    padding: 20px;
    align-items: center;
    justify-content: center;
  }

  .dr-sb-modal-backdrop.is-open {
    display: flex;
  }

  .dr-sb-modal {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    width: 100%;
    max-width: 520px;
    overflow: hidden;
  }

  .dr-sb-modal-head {
    padding: 14px 18px;
    border-bottom: 1px solid var(--dr-border);
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .dr-sb-modal-head h3 {
    margin: 0;
    font-size: 16px;
    font-weight: 800;
    color: var(--dr-ink);
  }

  .dr-sb-modal-body {
    padding: 16px 18px;
  }

  .dr-sb-modal-foot {
    padding: 12px 18px;
    border-top: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    display: flex;
    justify-content: flex-end;
    gap: 8px;
  }

  .dr-sb-toast {
    position: fixed;
    right: 20px;
    bottom: 20px;
    z-index: 2100;
    background: var(--dr-ink);
    color: #FFFFFF;
    padding: 11px 16px;
    border-radius: 10px;
    font-size: 13px;
    font-weight: 600;
    display: none;
    max-width: 360px;
  }

  .dr-sb-toast.is-open {
    display: block;
  }

  .dr-sb-toast.is-success {
    background: var(--dr-emerald);
  }

  @media (max-width: 1140px) {
    .dr-sb-tracks {
      grid-template-columns: repeat(2, minmax(0, 1fr));
    }
    .dr-sb-studio {
      grid-template-columns: 1fr;
    }
    .dr-sb-coach {
      position: static;
    }
    .dr-sb-kanban {
      grid-template-columns: 1fr;
    }
  }

  @media (max-width: 600px) {
    .dr-sb-tracks {
      grid-template-columns: 1fr;
    }
    .dr-sb-sim-inner {
      padding: 14px;
    }
  }
</style>
@endpush

{{-- ส่วนแบนเนอร์แจ้งเตือนโหมดจำลอง, แถบเลือก Track, Coach Guide ฝั่งซ้าย และพื้นที่จำลองระบบหลังบ้านฝั่งขวา --}}
@section('content')
  <div class="dr-sb-banner" role="status">
    <div class="dr-sb-banner-left">
      <span class="material-symbols-outlined">science</span>
      <div>
        <strong>โหมดจำลองการใช้งาน (Sandbox Mode) — ไม่ส่งผลกระทบกับฐานข้อมูลจริง 100%</strong><br>
        <span>ทุกการกดปุ่ม กรอกฟอร์ม และเปลี่ยนสถานะในหน้านี้ทำงานบนข้อมูลจำลองชั่วคราวภายในเบราว์เซอร์เท่านั้น ({{ $staffName }})</span>
      </div>
    </div>
    <div class="dr-sb-banner-actions">
      <a href="/backend/manual" class="dr-btn dr-btn-sm">อ่านคู่มือฉบับเต็ม</a>
      <button type="button" id="sbResetBtn" class="dr-btn dr-btn-orange dr-btn-sm">
        <span class="material-symbols-outlined" style="font-size:16px;">restart_alt</span>
        <span>รีเซ็ตข้อมูลจำลอง</span>
      </button>
    </div>
  </div>

  <div class="dr-sb-head">
    <div>
      <h1>จำลองการใช้งานทีละขั้นตอน (Interactive Step-by-Step Sandbox)</h1>
      <p>เลือกหมวดฟีเจอร์ด้านล่าง แล้วฝึกทำตามคำแนะนำฝั่งซ้าย หรือกด <strong>ทำให้ดูอัตโนมัติ (Auto-Demo)</strong> เพื่อให้ระบบสาธิตให้ดูทีละจังหวะ</p>
    </div>
    <div class="dr-sb-overall">
      <span class="material-symbols-outlined" style="color:var(--dr-emerald);font-size:19px;">task_alt</span>
      <span id="sbOverallProgress">ความคืบหน้ารวม: 0 / 17 ขั้นตอน</span>
    </div>
  </div>

  <div class="dr-sb-tracks" id="sbTrackTabs" role="tablist" aria-label="ประเภทฟีเจอร์ฝึกใช้งาน"></div>

  <div class="dr-sb-studio">
    <aside class="dr-sb-coach" aria-label="แถบแนะนำทีละขั้นตอน">
      <div class="dr-sb-coach-head">
        <div class="dr-sb-coach-kicker">
          <span class="material-symbols-outlined" style="font-size:16px;">assistant</span>
          <span>Coach Guide — แนะนำทีละขั้น</span>
        </div>
        <h2 class="dr-sb-coach-title" id="sbCoachTitle">กำลังโหลด...</h2>
        <div class="dr-sb-progress-track">
          <div class="dr-sb-progress-fill" id="sbTrackProgressBar" style="width:0%"></div>
        </div>
      </div>

      <div class="dr-sb-steps-list" id="sbStepsList"></div>

      <div class="dr-sb-coach-foot">
        <span id="sbTrackCounter" class="font-mono-code" style="font-size:12px;color:var(--dr-ink-sec);font-weight:700;">0 / 0</span>
        <div style="display:flex;gap:6px;">
          <button type="button" id="sbAutoDemoBtn" class="dr-btn dr-btn-primary dr-btn-sm">
            <span class="material-symbols-outlined" style="font-size:16px;">play_circle</span>
            <span>ทำให้ดูอัตโนมัติ (Auto-Demo)</span>
          </button>
        </div>
      </div>
    </aside>

    <section class="dr-sb-workspace" aria-label="พื้นที่จำลองระบบหลังบ้าน">
      <div class="dr-sb-simbar">
        <div class="dr-sb-simurl">
          <span class="material-symbols-outlined" style="font-size:15px;color:var(--dr-emerald);">lock_open</span>
          <span id="sbSimUrlText">SANDBOX://backend/dashboard</span>
        </div>
        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
          <button type="button" id="sbSpotlightToggle" class="dr-btn dr-btn-primary dr-btn-sm" aria-pressed="true">
            <span class="material-symbols-outlined" style="font-size:16px;">center_focus_strong</span>
            <span id="sbSpotlightToggleLabel">โฟกัสจุดคลิก: เปิด</span>
          </button>
          <span class="dr-pill dr-pill-warn font-mono-code">CLIENT-SIDE SIMULATION ONLY</span>
        </div>
      </div>

      <div class="dr-sb-sim-inner">
        <div id="sbWorkspaceBody"></div>

        <div class="dr-sb-log-panel">
          <div class="dr-sb-log-head">
            <span>บันทึกการทดลองในเซสชัน (Sandbox Activity Log)</span>
            <span class="font-mono-code" id="sbLogCount">0 รายการ</span>
          </div>
          <div class="dr-sb-log-list" id="sbLogList"></div>
        </div>
      </div>
    </section>
  </div>

  {{-- Isolated Client-side Sandbox Modal --}}
  <div id="sbModalBackdrop" class="dr-sb-modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="sbModalTitle" hidden>
    <div class="dr-sb-modal">
      <div class="dr-sb-modal-head">
        <h3 id="sbModalTitle">หน้าต่างจำลอง</h3>
        <button type="button" id="sbModalClose" class="dr-btn dr-btn-sm" aria-label="ปิดหน้าต่างจำลอง">×</button>
      </div>
      <div class="dr-sb-modal-body" id="sbModalBody"></div>
    </div>
  </div>

  <div id="sbSpotlight" class="dr-sb-spotlight" aria-hidden="true"></div>
  <div id="sbSpotlightTip" class="dr-sb-spotlight-tip" aria-hidden="true">คลิกจุดนี้</div>
  <div id="sbToast" class="dr-sb-toast" role="status" aria-live="polite"></div>
@endsection

{{-- สคริปต์เครื่องยนต์จำลอง Sandbox (State จำลอง, Track 1-5 Actions, Auto-Demo, Renderers และ Event Handlers) --}}
@push('scripts')
<script>
  (function () {
    var STORAGE_KEY = 'drd_sandbox_state_v1';
    var autoDemoTimers = [];

    function scheduleDemo(fn, ms) {
      var id = setTimeout(fn, ms);
      autoDemoTimers.push(id);
      return id;
    }

    function createInitialState() {
      return {
        activeTrack: 'projects',
        activeStepIndex: 0,
        spotlightEnabled: true,
        completedSteps: {},
        projectViewMode: 'table',
        stockTab: 'ALL',
        salesTab: 'quotations',
        guestPreview: false,
        catalogTab: 'products',
        govTab: 'staff',
        simulatedRole: 'ADMIN',
        staffUsers: [
          {
            id: 'STF-01',
            username: 'admin.master',
            fullName: 'คุณธนกร แอดมิน',
            position: 'ผู้บริหาร / ผู้ดูแลระบบ',
            department: 'Administration',
            role: 'ADMIN',
            status: 1
          },
          {
            id: 'STF-02',
            username: 'somchai.tech',
            fullName: 'คุณสมชาย ใจดี',
            position: 'ช่างเทคนิค',
            department: 'Engineering',
            role: 'STAFF',
            status: 1
          }
        ],
        projects: [
          {
            id: 'PRJ-DEMO-01',
            name: 'PRJ-DEMO-01 · ระบบลำเลียงอัตโนมัติไลน์ B',
            customer: 'บจก. สยามฟู้ดเทค',
            status: 'PLANNING',
            health: 'RED',
            progress: 40,
            dueDate: '2026-12-18'
          }
        ],
        tasks: [
          {
            id: 'TSK-DEMO-01',
            projectId: 'PRJ-DEMO-01',
            title: 'T-201 · เดินสายตู้ควบคุม PLC & เซนเซอร์',
            assignee: 'สมชาย วิศวกร',
            status: 'BLOCKED',
            blocker: 'รอ Servo Motor DRD-SM-400 จากคลัง',
            progress: 40
          }
        ],
        stockItems: [
          {
            id: 'STK-1',
            code: 'DRD-SM-400',
            name: 'Servo Motor 400W (220V AC)',
            onHand: 2,
            reserved: 0,
            minStock: 10,
            unit: 'ชิ้น'
          },
          {
            id: 'STK-2',
            code: 'DRD-PS-M12',
            name: 'Proximity Sensor M12 NPN 24VDC',
            onHand: 18,
            reserved: 0,
            minStock: 8,
            unit: 'ชิ้น'
          }
        ],
        bomFormula: {
          machine: 'TOYO Pick-and-Place Cell #04',
          itemCode: 'DRD-SM-400',
          qtyRequired: 2,
          reservedForProject: false
        },
        sparePartOrders: [],
        quotations: [
          {
            id: 'QT-DEMO-01',
            customer: 'บจก. ไทยออโต้พาร์ท',
            solution: 'AUTO BRAZING SYSTEM',
            status: 0,
            convertedProject: ''
          }
        ],
        orders: [
          {
            id: 'PO-DEMO-01',
            customer: 'คุณสุนทร พรมมี',
            email: 'sunthorn@demo-factory.co.th',
            phone: '081-555-8899',
            total: 4850,
            status: 0,
            tracking: '',
            note: ''
          }
        ],
        products: [
          {
            id: 'PRD-01',
            type: 'Pneumatic & Air Pump',
            category: 'Air Blower',
            brand: 'FujiMAC',
            name: 'FujiMAC 40RII Air Pump',
            price: 4850,
            stock: 12
          }
        ],
        articles: [
          {
            id: 'ART-01',
            title: 'คู่มือติดตั้งเครื่องเติมอากาศ FujiMAC 40RII (TH/EN)',
            lang: 'TH / EN',
            status: 1
          }
        ],
        members: [
          {
            id: 'MEM-01',
            name: 'บจก. อีสเทิร์น วอเตอร์',
            email: 'buyer@eastern-demo.co.th',
            verified: true,
            status: 1
          }
        ],
        logs: [
          {
            time: 'เริ่มต้น',
            action: 'SANDBOX_INIT',
            detail: 'สร้างพื้นที่ฝึกใช้งานจำลองแยกจากฐานข้อมูลจริงเรียบร้อย'
          }
        ]
      };
    }

    function loadState() {
      try {
        var raw = sessionStorage.getItem(STORAGE_KEY);
        if (!raw) return createInitialState();
        var parsed = JSON.parse(raw);
        if (!parsed || !parsed.projects || !parsed.stockItems) return createInitialState();
        if (typeof parsed.spotlightEnabled !== 'boolean') parsed.spotlightEnabled = true;
        return parsed;
      } catch (e) {
        return createInitialState();
      }
    }

    var state = loadState();

    function saveState() {
      try {
        sessionStorage.setItem(STORAGE_KEY, JSON.stringify(state));
      } catch (e) {
        // Ignore storage quota errors
      }
    }

    var TRACKS = [
      {
        id: 'projects',
        num: 'TRACK 01',
        title: 'โปรเจกต์ & งานวิศวกรรม',
        subtitle: 'Operations / Gantt / KPI',
        simUrl: 'SANDBOX://backend/dashboard?view=projects',
        steps: [
          {
            id: 'p1',
            title: 'สร้างโครงการใหม่จำลอง',
            desc: 'กดปุ่ม "+ สร้างโครงการ" ที่มุมขวาบน แล้วกรอกชื่อโครงการเพื่อสร้างรายการฝึกหัด',
            target: '[data-sb-target="open-create-project"]',
            autoDemo: function (done) {
              openCreateProjectModal();
              scheduleDemo(function () {
                var inp = document.getElementById('sbNewProjectName');
                if (inp) inp.value = 'PRJ-DEMO-02 · ตู้ควบคุม PLC Line C';
                var cust = document.getElementById('sbNewProjectCustomer');
                if (cust) cust.value = 'บจก. เดโม อินดัสทรี';
                scheduleDemo(function () {
                  submitCreateProject();
                  done();
                }, 420);
              }, 350);
            }
          },
          {
            id: 'p2',
            title: 'สลับเป็น Kanban และเปิดโครงการ',
            desc: 'กดปุ่ม "Kanban" จากนั้นกดปุ่ม "เริ่มดำเนินการ (ACTIVE)" บนการ์ดโครงการในคอลัมน์วางแผน',
            target: '[data-sb-target="view-kanban"]',
            secondaryTarget: '[data-sb-target="activate-project"]',
            autoDemo: function (done) {
              state.projectViewMode = 'kanban';
              renderAll();
              scheduleDemo(function () {
                activateFirstPlanningProject();
                done();
              }, 450);
            }
          },
          {
            id: 'p3',
            title: 'แก้งานติดปัญหา (BLOCKED → COMPLETED)',
            desc: 'กดปุ่ม "แก้ไขงานติดปัญหา" เพื่อปลดล็อก Task จาก BLOCKED เป็น COMPLETED และสังเกต Health เปลี่ยนเป็นสีเขียว',
            target: '[data-sb-target="fix-blocked-task"]',
            autoDemo: function (done) {
              fixBlockedTask();
              done();
            }
          },
          {
            id: 'p4',
            title: 'ตรวจสอบ KPI และดูงานต้นทาง',
            desc: 'กดปุ่ม "เปิดดู KPI ทีมวิศวกรรม" แล้วกด "ดูต้นทาง" เพื่อดูสูตร 35/25/25/15 และรายการงานจริง',
            target: '[data-sb-target="open-kpi-tab"]',
            secondaryTarget: '[data-sb-target="kpi-drilldown"]',
            autoDemo: function (done) {
              state.projectViewMode = 'kpi';
              renderAll();
              scheduleDemo(function () {
                openKpiDrilldownModal();
                scheduleDemo(function () {
                  closeModal();
                  done();
                }, 700);
              }, 450);
            }
          }
        ]
      },
      {
        id: 'stock',
        num: 'TRACK 02',
        title: 'สต๊อก อะไหล่ & สูตร BOM',
        subtitle: 'Inventory & Procurement',
        simUrl: 'SANDBOX://backend/dashboard?view=stock',
        steps: [
          {
            id: 's1',
            title: 'ตรวจสอบรายการอะไหล่ใกล้หมด',
            desc: 'กดแท็บ "⚠️ ใกล้หมด" เพื่อคัดกรองเฉพาะ SKU ที่ยอดคงเหลือต่ำกว่า Minimum Stock',
            target: '[data-sb-target="stock-tab-low"]',
            autoDemo: function (done) {
              setStockTab('LOW');
              done();
            }
          },
          {
            id: 's2',
            title: 'เปิดสูตร BOM และกดจองอะไหล่',
            desc: 'กดแท็บ "🔧 สูตรอะไหล่ (BOM)" จากนั้นกด "🔒 จองอะไหล่ตาม BOM" เพื่อดูยอด จอง (Reserved) เพิ่มขึ้น',
            target: '[data-sb-target="stock-tab-bom"]',
            secondaryTarget: '[data-sb-target="reserve-bom"]',
            autoDemo: function (done) {
              setStockTab('BOM');
              scheduleDemo(function () {
                reserveBomStock();
                done();
              }, 450);
            }
          },
          {
            id: 's3',
            title: 'สร้างใบขอซื้อเติมสต๊อกอัตโนมัติ',
            desc: 'กดปุ่ม "⚡ สร้าง PO เติมสต๊อกต่ำอัตโนมัติ" เพื่อออกใบขอซื้อจำลองสำหรับ DRD-SM-400',
            target: '[data-sb-target="generate-po"]',
            autoDemo: function (done) {
              generateAutoPo();
              done();
            }
          },
          {
            id: 's4',
            title: 'รับอะไหล่เข้าคลัง (RECEIVE)',
            desc: 'ในแท็บใบขอซื้อ กด "📥 รับเข้า (RECEIVE)" เพื่อเพิ่มยอด On Hand และเปลี่ยนสถานะสต๊อกเป็นปกติ',
            target: '[data-sb-target="receive-po"]',
            autoDemo: function (done) {
              setStockTab('PO');
              scheduleDemo(function () {
                receiveFirstPo();
                done();
              }, 400);
            }
          }
        ]
      },
      {
        id: 'sales',
        num: 'TRACK 03',
        title: 'คำสั่งซื้อ & Tracking Sync',
        subtitle: 'E-Commerce / /purchase_history',
        simUrl: 'SANDBOX://backend/tracking-sync',
        steps: [
          {
            id: 'e0',
            title: 'ออกใบเสนอราคา Canvas & ส่งลูกค้า',
            desc: 'คลิกที่เลข QT-DEMO-01 (หรือปุ่มแก้ไข/Canvas) เพื่อเปิดหน้าจำลอง Canvas ลาก Object ปรับราคา Export .PDF/.DOCX แล้วกด "ส่งให้ลูกค้า"',
            target: '[data-sb-target="open-qt-canvas"]',
            secondaryTarget: '[data-sb-target="send-qt-canvas"]',
            autoDemo: function (done) {
              state.salesTab = 'quotations';
              renderAll();
              scheduleDemo(function () {
                openQuotationCanvasModal();
                scheduleDemo(function () {
                  sendSimulatedQuotation();
                  done();
                }, 420);
              }, 350);
            }
          },
          {
            id: 'e1',
            title: 'แปลงใบเสนอราคาเป็น Project',
            desc: 'กดปุ่ม "→ แปลงเป็น Project" ที่ใบเสนอราคา QT-DEMO-01 เพื่อสร้างโครงการและปิด QT เป็นเสร็จสิ้น',
            target: '[data-sb-target="convert-qt"]',
            autoDemo: function (done) {
              state.salesTab = 'quotations';
              renderAll();
              scheduleDemo(function () {
                convertFirstQuotation();
                done();
              }, 350);
            }
          },
          {
            id: 'e2',
            title: 'อัปเดตออเดอร์เป็นจัดส่งแล้ว',
            desc: 'กดแท็บ "คำสั่งซื้อ (PO)" แล้วกด "อัปเดตเป็นจัดส่งแล้ว + Tracking" เพื่อใส่เลขพัสดุจำลอง',
            target: '[data-sb-target="sales-tab-po"]',
            secondaryTarget: '[data-sb-target="ship-po"]',
            autoDemo: function (done) {
              state.salesTab = 'orders';
              renderAll();
              scheduleDemo(function () {
                shipFirstOrder();
                done();
              }, 420);
            }
          },
          {
            id: 'e3',
            title: 'ทดสอบมุมมอง Guest (Mask PII)',
            desc: 'กดแท็บ "ซิงก์ /purchase_history" แล้วกดปุ่ม "สลับดูโหมด Guest (preview=guest)" เพื่อตรวจการบังอีเมลและเบอร์โทร',
            target: '[data-sb-target="open-tracking-sync"]',
            secondaryTarget: '[data-sb-target="toggle-guest-preview"]',
            autoDemo: function (done) {
              state.salesTab = 'sync';
              renderAll();
              scheduleDemo(function () {
                toggleGuestPreview(true);
                done();
              }, 420);
            }
          }
        ]
      },
      {
        id: 'catalog',
        num: 'TRACK 04',
        title: 'สินค้า หมวดหมู่ & บทความ',
        subtitle: 'Catalog & Content',
        simUrl: 'SANDBOX://backend/listproduct',
        steps: [
          {
            id: 'c1',
            title: 'เพิ่มสินค้าใหม่ตามโครงสร้าง Type → Category',
            desc: 'กดปุ่ม "+ เพิ่มสินค้าจำลอง" เลือกประเภท/หมวดหมู่/แบรนด์ แล้วบันทึกเข้าแค็ตตาล็อกจำลอง',
            target: '[data-sb-target="add-product"]',
            autoDemo: function (done) {
              openAddProductModal();
              scheduleDemo(function () {
                var n = document.getElementById('sbNewProdName');
                if (n) n.value = 'TOYO ETH Linear Actuator';
                scheduleDemo(function () {
                  submitAddProduct();
                  done();
                }, 420);
              }, 350);
            }
          },
          {
            id: 'c2',
            title: 'จัดการสถานะบทความ 2 ภาษา (TH/EN)',
            desc: 'เปิดแท็บ "บทความ & ข่าวสาร" แล้วกดสลับสถานะบทความระหว่าง ปกติ และ ระงับ',
            target: '[data-sb-target="catalog-tab-articles"]',
            secondaryTarget: '[data-sb-target="toggle-article-status"]',
            autoDemo: function (done) {
              state.catalogTab = 'articles';
              renderAll();
              scheduleDemo(function () {
                toggleFirstArticle();
                done();
              }, 420);
            }
          }
        ]
      },
      {
        id: 'governance',
        num: 'TRACK 05',
        title: 'ผู้ใช้งาน สิทธิ์ & Audit Logs',
        subtitle: '/backend/staff & Role Matrix',
        simUrl: 'SANDBOX://backend/staff',
        steps: [
          {
            id: 'g0',
            title: 'เพิ่มผู้ใช้งานหลังบ้าน (User / Password / ตำแหน่ง / สิทธิ์)',
            desc: 'กดปุ่ม "+ เพิ่มผู้ใช้งานหลังบ้าน" ตั้ง Username, Password, ชื่อ-นามสกุล, ตำแหน่ง และระดับสิทธิ์ (เช่น STORE หรือ STAFF) แล้วบันทึกเข้าตารางจำลอง',
            target: '[data-sb-target="open-create-staff"]',
            autoDemo: function (done) {
              state.govTab = 'staff';
              renderAll();
              scheduleDemo(function () {
                openCreateStaffModal();
                scheduleDemo(function () {
                  submitCreateStaff();
                  done();
                }, 450);
              }, 350);
            }
          },
          {
            id: 'g1',
            title: 'สลับสถานะบัญชีพนักงาน / สมาชิก B2B',
            desc: 'กดปุ่ม "เปิด/ปิดใช้งาน" เพื่อทดสอบระงับสิทธิ์การล็อกอินชั่วคราว (หรือสลับแท็บสมาชิก B2B)',
            target: '[data-sb-target="toggle-staff-status"]',
            autoDemo: function (done) {
              state.govTab = 'staff';
              renderAll();
              scheduleDemo(function () {
                toggleFirstStaffStatus();
                done();
              }, 350);
            }
          },
          {
            id: 'g2',
            title: 'จำลองสิทธิ์ 6 บทบาทใน Role Matrix Simulator',
            desc: 'เปิดแท็บ "Role Matrix Simulator" แล้วกดทดสอบสิทธิ์ "STORE" เพื่อดูเมนูที่เปิดให้เข้าถึงและเมนูที่ถูกบล็อกด้วย HTTP 403',
            target: '[data-sb-target="gov-tab-roles"]',
            secondaryTarget: '[data-sb-target="role-sim-store"]',
            autoDemo: function (done) {
              state.govTab = 'roles';
              renderAll();
              scheduleDemo(function () {
                selectSimRole('STORE');
                done();
              }, 420);
            }
          },
          {
            id: 'g3',
            title: 'ตรวจสอบบันทึก Sandbox Audit Logs',
            desc: 'เปิดแท็บ "Audit Logs จำลอง" เพื่อตรวจสอบประวัติ Action (สร้างผู้ใช้, เปลี่ยนสถานะ, จำลองสิทธิ์) ทั้งหมดที่คุณทดลองทำมา',
            target: '[data-sb-target="open-audit-tab"]',
            autoDemo: function (done) {
              openAuditTab();
              done();
            }
          }
        ]
      }
    ];

    function esc(s) {
      return String(s == null ? '' : s).replace(/[&<>'"]/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', "'": '&#39;', '"': '&quot;' }[c];
      });
    }

    function addLog(action, detail) {
      var now = new Date();
      var ts = String(now.getHours()).padStart(2, '0') + ':' +
               String(now.getMinutes()).padStart(2, '0') + ':' +
               String(now.getSeconds()).padStart(2, '0');
      state.logs.unshift({ time: ts, action: action, detail: detail });
      if (state.logs.length > 25) state.logs.length = 25;
    }

    function showToast(msg, isSuccess) {
      var el = document.getElementById('sbToast');
      if (!el) return;
      el.textContent = msg;
      el.className = 'dr-sb-toast is-open' + (isSuccess ? ' is-success' : '');
      clearTimeout(el._timer);
      el._timer = setTimeout(function () {
        el.classList.remove('is-open');
      }, 2800);
    }

    function getActiveTrack() {
      for (var i = 0; i < TRACKS.length; i++) {
        if (TRACKS[i].id === state.activeTrack) return TRACKS[i];
      }
      return TRACKS[0];
    }

    function completeStep(stepId, message) {
      var wasDone = Boolean(state.completedSteps[stepId]);
      state.completedSteps[stepId] = true;
      var track = getActiveTrack();
      if (track.steps[state.activeStepIndex] && track.steps[state.activeStepIndex].id === stepId) {
        if (state.activeStepIndex < track.steps.length - 1) {
          state.activeStepIndex += 1;
        }
      }
      saveState();
      renderAll();
      if (!wasDone || message) {
        showToast(message || 'ผ่านขั้นตอนเรียบร้อย! ไปต่อขั้นถัดไปได้ทันที', true);
      }
    }

    function hideSpotlight() {
      var spot = document.getElementById('sbSpotlight');
      var tip = document.getElementById('sbSpotlightTip');
      if (spot) spot.classList.remove('is-active');
      if (tip) tip.classList.remove('is-active');
    }

    function openModal(title, html) {
      var bd = document.getElementById('sbModalBackdrop');
      var mt = document.getElementById('sbModalTitle');
      var mb = document.getElementById('sbModalBody');
      if (!bd || !mt || !mb) return;
      hideSpotlight();
      mt.textContent = title;
      mb.innerHTML = html;
      bd.hidden = false;
      bd.classList.add('is-open');
      var primaryBtn = mb.querySelector('[data-sb-action^="submit-"], .dr-btn-primary');
      if (primaryBtn) primaryBtn.classList.add('is-sb-beacon');
    }

    function closeModal() {
      var bd = document.getElementById('sbModalBackdrop');
      if (!bd) return;
      bd.classList.remove('is-open');
      bd.hidden = true;
      updateSpotlight(false);
    }

    // ==================== TRACK 1 ACTIONS ====================
    function openCreateProjectModal() {
      openModal('สร้างโครงการใหม่ (Sandbox)', '' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ชื่อโครงการ</label>' +
          '<input id="sbNewProjectName" type="text" class="form-control" value="PRJ-DEMO-02 · ชุดควบคุมอัตโนมัติ">' +
        '</div>' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ชื่อลูกค้า</label>' +
          '<input id="sbNewProjectCustomer" type="text" class="form-control" value="บจก. สยามออโตเมชัน">' +
        '</div>' +
        '<div class="dr-sb-modal-foot">' +
          '<button type="button" class="dr-btn dr-btn-sm" data-sb-close-modal="1">ยกเลิก</button>' +
          '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="submit-create-project">บันทึกโครงการจำลอง</button>' +
        '</div>'
      );
    }

    function submitCreateProject() {
      var nameEl = document.getElementById('sbNewProjectName');
      var custEl = document.getElementById('sbNewProjectCustomer');
      var name = (nameEl ? nameEl.value : '').trim() || 'PRJ-DEMO-02';
      var cust = (custEl ? custEl.value : '').trim() || 'ลูกค้าจำลอง';
      var id = 'PRJ-DEMO-0' + (state.projects.length + 1);
      state.projects.unshift({
        id: id,
        name: name,
        customer: cust,
        status: 'PLANNING',
        health: 'GREEN',
        progress: 15,
        dueDate: '2026-12-28'
      });
      closeModal();
      addLog('CREATE_PROJECT', 'สร้างโครงการจำลอง "' + name + '" (สถานะ PLANNING)');
      completeStep('p1', 'สำเร็จขั้น 1: สร้างโครงการจำลองเรียบร้อย');
    }

    function activateFirstPlanningProject() {
      var target = null;
      for (var i = 0; i < state.projects.length; i++) {
        if (state.projects[i].status === 'PLANNING') {
          target = state.projects[i];
          break;
        }
      }
      if (!target && state.projects.length) target = state.projects[0];
      if (target) {
        target.status = 'ACTIVE';
        addLog('UPDATE_PROJECT', 'ย้าย ' + target.name + ' ไปคอลัมน์ ACTIVE');
      }
      completeStep('p2', 'สำเร็จขั้น 2: ย้ายโครงการเข้าสู่สถานะกำลังดำเนินการแล้ว');
    }

    function fixBlockedTask() {
      var t = state.tasks[0];
      if (t) {
        t.status = 'COMPLETED';
        t.progress = 100;
        t.blocker = '';
      }
      state.projects.forEach(function (p) {
        if (p.id === 'PRJ-DEMO-01') {
          p.health = 'GREEN';
          p.progress = 100;
        }
      });
      addLog('RESOLVE_BLOCKER', 'เปลี่ยนสถานะ TSK-DEMO-01 เป็น COMPLETED → Project Health เป็น GREEN');
      completeStep('p3', 'สำเร็จขั้น 3: แก้ปัญหา Blocker และดัน Health เป็น GREEN แล้ว');
    }

    function openKpiDrilldownModal() {
      openModal('ดูต้นทาง KPI: สมชาย วิศวกร (Sandbox)', '' +
        '<p style="font-size:13px;color:var(--dr-ink-sec);margin-top:0;">สูตรคำนวณ: On-Time 35% + Completion 25% + Quality (No Rework) 25% + Update 15%</p>' +
        '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>งาน</th><th>สถานะ</th><th>คืบหน้า</th></tr></thead><tbody>' +
        state.tasks.map(function (t) {
          return '<tr><td>' + esc(t.title) + '</td><td><span class="dr-pill dr-pill-success">' + esc(t.status) + '</span></td><td>' + esc(t.progress) + '%</td></tr>';
        }).join('') +
        '</tbody></table></div>' +
        '<div class="dr-sb-modal-foot"><button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-close-modal="1">ปิด</button></div>'
      );
      addLog('KPI_DRILLDOWN', 'ตรวจสอบงานต้นทาง KPI ของทีมวิศวกรรมใน Sandbox');
      completeStep('p4', 'สำเร็จ Track 1! ครบทุกขั้นตอนโปรเจกต์ & Gantt');
    }

    // ==================== TRACK 2 ACTIONS ====================
    function setStockTab(tab) {
      state.stockTab = tab;
      if (tab === 'LOW') {
        addLog('STOCK_FILTER', 'กรองรายการอะไหล่ต่ำกว่า Minimum Stock');
        completeStep('s1', 'สำเร็จขั้น 1: พบอะไหล่ DRD-SM-400 ต่ำกว่า Min (2 / 10 ชิ้น)');
        return;
      }
      saveState();
      renderAll();
    }

    function reserveBomStock() {
      var item = state.stockItems[0];
      if (!state.bomFormula.reservedForProject && item) {
        var req = Math.min(item.onHand - item.reserved, state.bomFormula.qtyRequired);
        item.reserved += Math.max(0, req);
        state.bomFormula.reservedForProject = true;
      }
      addLog('BOM_RESERVE', 'จองอะไหล่ตาม BOM สำหรับ ' + state.bomFormula.machine + ' (Reserved = ' + (item ? item.reserved : 0) + ')');
      completeStep('s2', 'สำเร็จขั้น 2: จองอะไหล่ตามสูตร BOM แล้ว ยอดพร้อมใช้ลดลงทันที');
    }

    function generateAutoPo() {
      if (!state.sparePartOrders.length) {
        state.sparePartOrders.push({
          id: 'SPO-DEMO-01',
          itemCode: 'DRD-SM-400',
          itemName: 'Servo Motor 400W (220V AC)',
          orderedQty: 12,
          receivedQty: 0,
          status: 'ORDERED'
        });
      }
      state.stockTab = 'PO';
      addLog('AUTO_PO_CREATE', 'สร้างใบขอซื้ออัตโนมัติ SPO-DEMO-01 จำนวน 12 ชิ้น');
      completeStep('s3', 'สำเร็จขั้น 3: สร้างใบขอซื้อ SPO-DEMO-01 เรียบร้อย');
    }

    function receiveFirstPo() {
      var po = state.sparePartOrders[0];
      if (!po) {
        generateAutoPo();
        po = state.sparePartOrders[0];
      }
      if (po && po.status !== 'RECEIVED') {
        po.receivedQty = po.orderedQty;
        po.status = 'RECEIVED';
        state.stockItems[0].onHand += po.orderedQty;
      }
      state.stockTab = 'ALL';
      addLog('STOCK_RECEIVE', 'รับอะไหล่ตาม ' + po.id + ' เข้าคลัง +' + po.orderedQty + ' ชิ้น (On Hand = ' + state.stockItems[0].onHand + ')');
      completeStep('s4', 'สำเร็จ Track 2! รับอะไหล่เข้าคลังและสถานะกลับมาปกติแล้ว');
    }

    // ==================== TRACK 3 ACTIONS ====================
    function openQuotationCanvasModal() {
      var qt = state.quotations[0];
      openModal('จำลอง Canvas ออกใบเสนอราคา (' + esc(qt ? qt.id : 'QT-DEMO-01') + ')',
        '<div style="font-size:13px;color:var(--dr-ink-sec);margin-bottom:10px;">ลากวาง/ปรับขนาด Object บนกระดาษ A4 จำลอง (หัวเอกสาร, ข้อมูลลูกค้า, ตารางสินค้า + VAT 7%) แล้วกด Export หรือส่งให้ลูกค้า:</div>' +
        '<div style="border:1px solid #cbd5e1;border-radius:10px;padding:14px;background:#f8fafc;display:flex;flex-direction:column;gap:8px;margin-bottom:12px;">' +
          '<div style="display:flex;justify-content:space-between;align-items:center;border-bottom:2px solid #005f2e;padding-bottom:8px;">' +
            '<div><strong style="color:#005f2e;">บริษัท ดั๊กไรเดอร์ส จำกัด</strong><br><small>ใบเสนอราคา ' + esc(qt ? qt.id : 'QT-DEMO-01') + '</small></div>' +
            '<span class="dr-pill dr-pill-info">Draggable Object</span>' +
          '</div>' +
          '<div><strong>ลูกค้า:</strong> ' + esc(qt ? qt.customer : '-') + ' · <strong>รายการ:</strong> ' + esc(qt ? qt.solution : '-') + '</div>' +
          '<div style="background:#ffffff;border:1px dashed #0d9444;border-radius:8px;padding:8px;">ยอดรวมสุทธิ (รวม VAT 7%): <strong style="color:#005f2e;">฿187,250.00</strong></div>' +
        '</div>' +
        '<div style="display:flex;gap:8px;flex-wrap:wrap;justify-content:flex-end;">' +
          '<button type="button" class="dr-btn dr-btn-sm" data-sb-close-modal="1">Export .PDF / .DOCX (จำลอง)</button>' +
          '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="send-qt-canvas" data-sb-target="send-qt-canvas">ส่งให้ลูกค้าทันที (Email + โปรไฟล์ + แจ้งเตือน)</button>' +
        '</div>'
      );
    }

    function sendSimulatedQuotation() {
      var qt = state.quotations[0];
      if (qt) {
        qt.status = 1;
        qt.canvasSent = true;
      }
      closeModal();
      addLog('SEND_QT_CANVAS', 'ส่งใบเสนอราคา ' + (qt ? qt.id : 'QT-DEMO-01') + ' (PDF) ทางอีเมล + หน้าโปรไฟล์ และแจ้งเตือนสมาชิกแล้ว');
      completeStep('e0', 'สำเร็จขั้น 1: ส่งใบเสนอราคา Canvas ให้ลูกค้าและแจ้งเตือนสมาชิกเรียบร้อยแล้ว');
    }

    function convertFirstQuotation() {
      var qt = state.quotations[0];
      if (qt && qt.status === 0) {
        qt.status = 1;
        qt.convertedProject = 'PRJ-QT-01';
        state.projects.unshift({
          id: 'PRJ-QT-01',
          name: 'QT-DEMO-01 (' + qt.customer + ')',
          customer: qt.customer,
          status: 'PLANNING',
          health: 'GREEN',
          progress: 0,
          dueDate: '2026-12-30'
        });
      }
      addLog('CONVERT_QT', 'แปลง QT-DEMO-01 เป็นโครงการ PRJ-QT-01 และอัปเดตสถานะเป็นเสร็จสิ้น (1)');
      completeStep('e1', 'สำเร็จขั้น 1: แปลงใบเสนอราคาเป็นโครงการจำลองแล้ว');
    }

    function shipFirstOrder() {
      var po = state.orders[0];
      if (po) {
        po.status = 3;
        po.tracking = 'TH-KEX-DEMO01';
        po.note = 'จัดส่งเรียบร้อยจากโหมด Sandbox';
      }
      addLog('ORDER_SHIPPED', 'อัปเดต PO-DEMO-01 เป็นสถานะ 3 (จัดส่งแล้ว) เลขพัสดุ TH-KEX-DEMO01');
      completeStep('e2', 'สำเร็จขั้น 2: อัปเดตสถานะจัดส่งและเลขพัสดุแล้ว');
    }

    function toggleGuestPreview(forceGuest) {
      state.guestPreview = typeof forceGuest === 'boolean' ? forceGuest : !state.guestPreview;
      addLog('TRACKING_PREVIEW', 'สลับตัวอย่างหน้า /purchase_history เป็นโหมด ' + (state.guestPreview ? 'Guest (Mask PII)' : 'Owner'));
      completeStep('e3', 'สำเร็จ Track 3! ตรวจสอบการซิงก์สถานะและการ Mask PII เรียบร้อย');
    }

    // ==================== TRACK 4 ACTIONS ====================
    function openAddProductModal() {
      openModal('เพิ่มสินค้าใหม่ (Sandbox)', '' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ประเภทสินค้า (Type) → หมวดหมู่</label>' +
          '<select id="sbNewProdType" class="form-control"><option value="Automation System|Linear Actuator">Automation System → Linear Actuator</option><option value="Pneumatic & Air Pump|Air Blower">Pneumatic & Air Pump → Air Blower</option></select>' +
        '</div>' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ชื่อสินค้า</label>' +
          '<input id="sbNewProdName" type="text" class="form-control" value="TOYO ETH Linear Actuator">' +
        '</div>' +
        '<div class="dr-sb-modal-foot">' +
          '<button type="button" class="dr-btn dr-btn-sm" data-sb-close-modal="1">ยกเลิก</button>' +
          '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="submit-add-product">บันทึกสินค้าจำลอง</button>' +
        '</div>'
      );
    }

    function submitAddProduct() {
      var sel = document.getElementById('sbNewProdType');
      var parts = (sel ? sel.value : 'Automation System|Linear Actuator').split('|');
      var nameEl = document.getElementById('sbNewProdName');
      var name = (nameEl ? nameEl.value : '').trim() || 'TOYO ETH Linear Actuator';
      state.products.unshift({
        id: 'PRD-0' + (state.products.length + 1),
        type: parts[0],
        category: parts[1] || '-',
        brand: 'TOYO',
        name: name,
        price: 18900,
        stock: 5
      });
      closeModal();
      addLog('CREATE_PRODUCT', 'เพิ่มสินค้าจำลอง "' + name + '" ใต้ ' + parts[0]);
      completeStep('c1', 'สำเร็จขั้น 1: เพิ่มสินค้าเข้าแค็ตตาล็อกจำลองแล้ว');
    }

    function toggleFirstArticle() {
      var art = state.articles[0];
      if (art) {
        art.status = art.status === 1 ? 2 : 1;
      }
      addLog('ARTICLE_STATUS', 'สลับสถานะบทความ ART-01 เป็น ' + (art && art.status === 1 ? 'ปกติ' : 'ระงับ'));
      completeStep('c2', 'สำเร็จ Track 4! ทดสอบจัดการสินค้าและบทความครบแล้ว');
    }

    // ==================== TRACK 5 ACTIONS ====================
    function openCreateStaffModal() {
      openModal('เพิ่มผู้ใช้งานระบบหลังบ้าน (Sandbox)', '' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">Username สำหรับล็อกอิน</label>' +
          '<input id="sbNewStaffUsername" type="text" class="form-control font-mono-code" value="wichai.store">' +
        '</div>' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">Password (อย่างน้อย 8 ตัวอักษร)</label>' +
          '<input id="sbNewStaffPassword" type="text" class="form-control font-mono-code" value="Store@2026">' +
        '</div>' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ชื่อ-นามสกุล</label>' +
          '<input id="sbNewStaffName" type="text" class="form-control" value="คุณวิชัย คลังสินค้า">' +
        '</div>' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ตำแหน่งงาน</label>' +
          '<input id="sbNewStaffPosition" type="text" class="form-control" value="เจ้าหน้าที่คลังชิ้นงาน/Product">' +
        '</div>' +
        '<div class="form-group">' +
          '<label style="font-size:12.5px;font-weight:700;">ระดับสิทธิ์ในระบบหลังบ้าน</label>' +
          '<select id="sbNewStaffRole" class="form-control">' +
            '<option value="STORE" selected>STORE (คลังสต๊อก สินค้า คำสั่งซื้อ)</option>' +
            '<option value="STAFF">STAFF (ภาพรวม &amp; งานตนเอง)</option>' +
            '<option value="TEAM_LEADER">TEAM_LEADER (โครงการ งานวิศวกรรม KPI)</option>' +
            '<option value="PROJECT_MANAGER">PROJECT_MANAGER (โครงการ สต๊อก ออเดอร์ KPI AI)</option>' +
            '<option value="PROGRAMMER">PROGRAMMER (สิทธิ์ระบบ &amp; พัฒนาเต็มรูปแบบ)</option>' +
            '<option value="ADMIN">ADMIN (Master Admin สิทธิ์เต็มทุกโมดูล)</option>' +
          '</select>' +
        '</div>' +
        '<div class="dr-sb-modal-foot">' +
          '<button type="button" class="dr-btn dr-btn-sm" data-sb-close-modal="1">ยกเลิก</button>' +
          '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="submit-create-staff">สร้างบัญชีจำลอง</button>' +
        '</div>'
      );
    }

    function submitCreateStaff() {
      var uEl = document.getElementById('sbNewStaffUsername');
      var nEl = document.getElementById('sbNewStaffName');
      var pEl = document.getElementById('sbNewStaffPosition');
      var rEl = document.getElementById('sbNewStaffRole');
      var username = (uEl ? uEl.value : '').trim() || 'wichai.store';
      var fullName = (nEl ? nEl.value : '').trim() || 'คุณวิชัย คลังสินค้า';
      var position = (pEl ? pEl.value : '').trim() || 'เจ้าหน้าที่คลังชิ้นงาน/Product';
      var role = (rEl ? rEl.value : 'STORE') || 'STORE';
      if (!Array.isArray(state.staffUsers)) state.staffUsers = [];
      state.staffUsers.unshift({
        id: 'STF-0' + (state.staffUsers.length + 1),
        username: username,
        fullName: fullName,
        position: position,
        department: 'จำลองระบบ',
        role: role,
        status: 1
      });
      closeModal();
      addLog('STAFF_CREATE', 'สร้างบัญชีพนักงาน "' + username + '" (' + fullName + ' · ' + position + ' · Role: ' + role + ')');
      completeStep('g0', 'สำเร็จขั้น 1: สร้างบัญชีผู้ใช้งานหลังบ้านจำลองและซิงก์ DRD เรียบร้อย');
    }

    function toggleFirstStaffStatus() {
      if (!Array.isArray(state.staffUsers) || !state.staffUsers.length) return;
      var target = state.staffUsers[state.staffUsers.length - 1];
      target.status = target.status === 1 ? 0 : 1;
      addLog('STAFF_STATUS', 'ปรับสถานะบัญชี "' + target.username + '" เป็น ' + (target.status === 1 ? 'ใช้งานปกติ (status=1)' : 'ปิดใช้งาน (status=0)'));
      completeStep('g1', 'สำเร็จขั้น 2: ทดสอบเปิด/ปิดสถานะบัญชีผู้ใช้งานหลังบ้านเรียบร้อย');
    }

    function toggleFirstMember() {
      var m = state.members[0];
      if (m) {
        m.status = m.status === 1 ? 0 : 1;
      }
      addLog('MEMBER_STATUS', 'ปรับสถานะสมาชิก MEM-01 เป็น ' + (m && m.status === 1 ? 'ใช้งานปกติ (Active)' : 'ระงับ (Suspended)'));
      completeStep('g1', 'สำเร็จขั้น 2: ทดสอบสลับสถานะสมาชิก B2B เรียบร้อย');
    }

    function selectSimRole(role) {
      state.simulatedRole = role;
      addLog('ROLE_SIMULATE', 'จำลองมุมมองสิทธิ์บทบาท ' + role);
      completeStep('g2', 'สำเร็จขั้น 2: ตรวจสอบขอบเขตสิทธิ์ของบทบาท ' + role + ' แล้ว');
    }

    function openAuditTab() {
      state.govTab = 'audit';
      addLog('AUDIT_INSPECT', 'เปิดดู Sandbox Audit Trail');
      completeStep('g3', 'สำเร็จครบ Track 5! ยินดีด้วย คุณฝึกใช้งานระบบหลังบ้านครบทุกโมดูลแล้ว');
    }

    function maskEmail(email) {
      var parts = String(email || '').split('@');
      if (parts.length !== 2) return '***';
      return parts[0].slice(0, 2) + '***@' + parts[1];
    }

    function maskPhone(phone) {
      var s = String(phone || '');
      return s.slice(0, 3) + '-xxx-' + s.slice(-4);
    }

    // ==================== RENDERERS ====================
    function renderTrackTabs() {
      var el = document.getElementById('sbTrackTabs');
      if (!el) return;
      var totalSteps = 0;
      var totalDone = 0;

      el.innerHTML = TRACKS.map(function (t) {
        var doneInTrack = t.steps.filter(function (st) { return Boolean(state.completedSteps[st.id]); }).length;
        totalSteps += t.steps.length;
        totalDone += doneInTrack;
        var active = t.id === state.activeTrack;
        var pillCls = doneInTrack === t.steps.length ? 'dr-pill-success' : (doneInTrack > 0 ? 'dr-pill-info' : 'dr-pill-neutral');
        return '<button type="button" role="tab" aria-selected="' + (active ? 'true' : 'false') + '" class="dr-sb-track-btn ' + (active ? 'is-active' : '') + '" data-sb-track="' + t.id + '">' +
          '<div class="dr-sb-track-top"><span class="dr-sb-track-num">' + t.num + '</span><span class="dr-pill ' + pillCls + '">' + doneInTrack + '/' + t.steps.length + '</span></div>' +
          '<div class="dr-sb-track-title">' + esc(t.title) + '</div>' +
          '<div class="dr-sb-track-sub">' + esc(t.subtitle) + '</div>' +
        '</button>';
      }).join('');

      var overallEl = document.getElementById('sbOverallProgress');
      if (overallEl) {
        overallEl.textContent = 'ความคืบหน้ารวม: ' + totalDone + ' / ' + totalSteps + ' ขั้นตอน';
      }
    }

    function renderCoachRail() {
      var track = getActiveTrack();
      var titleEl = document.getElementById('sbCoachTitle');
      var listEl = document.getElementById('sbStepsList');
      var barEl = document.getElementById('sbTrackProgressBar');
      var cntEl = document.getElementById('sbTrackCounter');
      var urlEl = document.getElementById('sbSimUrlText');

      if (titleEl) titleEl.textContent = track.title;
      if (urlEl) urlEl.textContent = track.simUrl;

      var doneCount = track.steps.filter(function (s) { return Boolean(state.completedSteps[s.id]); }).length;
      var pct = track.steps.length ? Math.round((doneCount / track.steps.length) * 100) : 0;
      if (barEl) barEl.style.width = pct + '%';
      if (cntEl) cntEl.textContent = doneCount + ' / ' + track.steps.length + ' ขั้นตอน';

      if (listEl) {
        listEl.innerHTML = track.steps.map(function (st, idx) {
          var isDone = Boolean(state.completedSteps[st.id]);
          var isCurrent = idx === state.activeStepIndex;
          var cls = isCurrent ? 'is-current' : (isDone ? 'is-done' : '');
          return '<div class="dr-sb-step-card ' + cls + '" data-sb-step-index="' + idx + '">' +
            '<div class="dr-sb-step-row">' +
              '<span class="dr-sb-step-badge">' + (isDone ? '✓' : (idx + 1)) + '</span>' +
              '<div style="flex:1;">' +
                '<div class="dr-sb-step-title">' + esc(st.title) + '</div>' +
                (isCurrent ? '<div class="dr-sb-step-desc">' + esc(st.desc) + '</div>' : '') +
              '</div>' +
            '</div>' +
          '</div>';
        }).join('');
      }
    }

    function renderProjectsWorkspace() {
      var mode = state.projectViewMode;
      var switcher = '<div class="dr-sb-subtabs">' +
        '<button type="button" class="dr-sb-subtab ' + (mode === 'table' ? 'is-active' : '') + '" data-sb-action="set-proj-mode" data-mode="table">ตารางโครงการ</button>' +
        '<button type="button" class="dr-sb-subtab ' + (mode === 'kanban' ? 'is-active' : '') + '" data-sb-action="set-proj-mode" data-mode="kanban" data-sb-target="view-kanban">Kanban</button>' +
        '<button type="button" class="dr-sb-subtab ' + (mode === 'kpi' ? 'is-active' : '') + '" data-sb-action="set-proj-mode" data-mode="kpi" data-sb-target="open-kpi-tab">เปิดดู KPI ทีมวิศวกรรม</button>' +
      '</div>';

      var body = '';
      if (mode === 'kanban') {
        var cols = [['PLANNING', 'วางแผน'], ['ACTIVE', 'กำลังดำเนินการ'], ['COMPLETED', 'เสร็จสิ้น']];
        body = '<div class="dr-sb-kanban">' + cols.map(function (col) {
          var items = state.projects.filter(function (p) { return p.status === col[0]; });
          return '<div class="dr-sb-kanban-col"><div class="dr-sb-kanban-head"><span>' + col[1] + '</span><span class="dr-pill dr-pill-neutral">' + items.length + '</span></div>' +
            (items.length ? items.map(function (p) {
              var hCls = p.health === 'RED' ? 'dr-pill-danger' : 'dr-pill-success';
              return '<div class="dr-sb-kanban-card">' +
                '<div style="display:flex;justify-content:space-between;gap:6px;margin-bottom:6px;"><small style="color:var(--dr-ink-muted);">' + esc(p.customer) + '</small><span class="dr-pill ' + hCls + '">' + esc(p.health) + '</span></div>' +
                '<strong style="display:block;font-size:13px;margin-bottom:8px;">' + esc(p.name) + '</strong>' +
                '<div style="font-size:12px;color:var(--dr-ink-muted);margin-bottom:8px;">คืบหน้า ' + p.progress + '% · กำหนด ' + esc(p.dueDate) + '</div>' +
                (p.status === 'PLANNING' ? '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="activate-project" data-sb-target="activate-project">เริ่มดำเนินการ (ACTIVE)</button>' : '') +
              '</div>';
            }).join('') : '<div style="font-size:12px;color:var(--dr-ink-muted);">ไม่มีรายการ</div>') +
          '</div>';
        }).join('') + '</div>';
      } else if (mode === 'kpi') {
        var t = state.tasks[0];
        var score = t && t.status === 'COMPLETED' ? 95 : 48;
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>พนักงาน</th><th>งานที่รับ</th><th>เสร็จ</th><th>On-Time</th><th>Quality</th><th>คะแนน KPI</th><th></th></tr></thead><tbody>' +
          '<tr><td><strong>สมชาย วิศวกร</strong></td><td>1</td><td>' + (t && t.status === 'COMPLETED' ? 1 : 0) + '</td><td>' + (t && t.status === 'COMPLETED' ? '100%' : '0%') + '</td><td>100%</td><td><span class="dr-pill dr-pill-success font-mono-code">' + score + '</span></td><td><button type="button" class="dr-btn dr-btn-sm" data-sb-action="kpi-drilldown" data-sb-target="kpi-drilldown">ดูต้นทาง</button></td></tr>' +
        '</tbody></table></div>';
      } else {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>โครงการ</th><th>ลูกค้า</th><th>สถานะ</th><th>คืบหน้า</th><th>Health</th></tr></thead><tbody>' +
          state.projects.map(function (p) {
            var hCls = p.health === 'RED' ? 'dr-pill-danger' : 'dr-pill-success';
            return '<tr><td><strong>' + esc(p.name) + '</strong></td><td>' + esc(p.customer) + '</td><td><span class="dr-pill dr-pill-neutral">' + esc(p.status) + '</span></td><td>' + p.progress + '%</td><td><span class="dr-pill ' + hCls + '">' + esc(p.health) + '</span></td></tr>';
          }).join('') +
        '</tbody></table></div>';
      }

      var task = state.tasks[0];
      var blockerPanel = '<div style="margin-top:14px;border:1px solid var(--dr-border);border-radius:10px;padding:12px 14px;background:var(--dr-canvas);display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">' +
        '<div><strong>งานหน้างาน: ' + esc(task.title) + '</strong><br><small style="color:var(--dr-ink-muted);">สถานะ: <span class="dr-pill ' + (task.status === 'BLOCKED' ? 'dr-pill-danger' : 'dr-pill-success') + '">' + esc(task.status) + '</span> ' + (task.blocker ? '· สาเหตุ: ' + esc(task.blocker) : '· ดำเนินการแล้ว') + '</small></div>' +
        (task.status === 'BLOCKED' ? '<button type="button" class="dr-btn dr-btn-orange dr-btn-sm" data-sb-action="fix-blocked-task" data-sb-target="fix-blocked-task">แก้ไขงานติดปัญหา (BLOCKED → COMPLETED)</button>' : '<span class="dr-pill dr-pill-success">แก้ไข Blocker เรียบร้อย</span>') +
      '</div>';

      return '<div class="dr-sb-sim-head"><div><h2>ควบคุมโปรเจกต์วิศวกรรม &amp; Gantt (จำลอง)</h2><p>ทดลองสร้างโครงการ ย้ายบอร์ด Kanban แก้ปัญหา Blocker และตรวจสอบ KPI</p></div>' +
        '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="open-create-project" data-sb-target="open-create-project">+ สร้างโครงการ</button></div>' +
        switcher + body + blockerPanel;
    }

    function renderStockWorkspace() {
      var tab = state.stockTab;
      var lowCnt = state.stockItems.filter(function (i) { return i.onHand <= i.minStock; }).length;
      var tabs = '<div class="dr-sb-subtabs">' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'ALL' ? 'is-active' : '') + '" data-sb-action="set-stock-tab" data-tab="ALL">ทั้งหมด (' + state.stockItems.length + ')</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'LOW' ? 'is-active' : '') + '" data-sb-action="set-stock-tab" data-tab="LOW" data-sb-target="stock-tab-low">⚠️ ใกล้หมด (' + lowCnt + ')</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'BOM' ? 'is-active' : '') + '" data-sb-action="set-stock-tab" data-tab="BOM" data-sb-target="stock-tab-bom">🔧 สูตรอะไหล่ (BOM)</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'PO' ? 'is-active' : '') + '" data-sb-action="set-stock-tab" data-tab="PO">🛒 ใบขอซื้อ/เติมอะไหล่ (' + state.sparePartOrders.length + ')</button>' +
      '</div>';

      var body = '';
      if (tab === 'BOM') {
        var sm = state.stockItems[0];
        var avail = Math.max(0, sm.onHand - sm.reserved);
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>เครื่องจักร</th><th>อะไหล่ในสูตร</th><th>ใช้ต่อ 1 ชุด</th><th>จองแล้ว / พร้อมใช้</th><th>จัดการ</th></tr></thead><tbody>' +
          '<tr><td><strong>' + esc(state.bomFormula.machine) + '</strong></td><td><code class="dr-code">' + esc(state.bomFormula.itemCode) + '</code> ' + esc(sm.name) + '</td><td>' + state.bomFormula.qtyRequired + ' ชิ้น</td><td>จอง ' + sm.reserved + ' · พร้อมใช้ ' + avail + '</td><td>' +
          (state.bomFormula.reservedForProject ? '<span class="dr-pill dr-pill-success">จองตาม BOM แล้ว</span>' : '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="reserve-bom" data-sb-target="reserve-bom">🔒 จองอะไหล่ตาม BOM</button>') +
          '</td></tr></tbody></table></div>';
      } else if (tab === 'PO') {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>เลขที่ PO</th><th>รายการ</th><th>รับแล้ว / สั่ง</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody>' +
          (state.sparePartOrders.length ? state.sparePartOrders.map(function (o) {
            return '<tr><td><strong>' + esc(o.id) + '</strong></td><td><code class="dr-code">' + esc(o.itemCode) + '</code> ' + esc(o.itemName) + '</td><td>' + o.receivedQty + ' / ' + o.orderedQty + '</td><td><span class="dr-pill ' + (o.status === 'RECEIVED' ? 'dr-pill-success' : 'dr-pill-warn') + '">' + esc(o.status) + '</span></td><td>' +
              (o.status === 'RECEIVED' ? '<span class="dr-pill dr-pill-success">รับเข้าคลังแล้ว</span>' : '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="receive-po" data-sb-target="receive-po">📥 รับเข้า (RECEIVE)</button>') +
            '</td></tr>';
          }).join('') : '<tr><td colspan="5" style="text-align:center;padding:18px;color:var(--dr-ink-muted);">ยังไม่มีใบขอซื้อ — กด "⚡ สร้าง PO เติมสต๊อกต่ำอัตโนมัติ" ด้านบน</td></tr>') +
        '</tbody></table></div>';
      } else {
        var rows = tab === 'LOW' ? state.stockItems.filter(function (i) { return i.onHand <= i.minStock; }) : state.stockItems;
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>SKU</th><th>ชื่ออะไหล่</th><th>คงเหลือ (On Hand)</th><th>จอง</th><th>พร้อมใช้</th><th>Min</th><th>สถานะ</th></tr></thead><tbody>' +
          rows.map(function (i) {
            var isLow = i.onHand <= i.minStock;
            var avail = Math.max(0, i.onHand - i.reserved);
            return '<tr><td><code class="dr-code">' + esc(i.code) + '</code></td><td><strong>' + esc(i.name) + '</strong></td><td><strong>' + i.onHand + '</strong> ' + esc(i.unit) + '</td><td>' + i.reserved + '</td><td>' + avail + '</td><td>' + i.minStock + '</td><td><span class="dr-pill ' + (isLow ? 'dr-pill-danger' : 'dr-pill-success') + '">' + (isLow ? 'ต่ำกว่าขั้นต่ำ' : 'ปกติ') + '</span></td></tr>';
          }).join('') +
        '</tbody></table></div>';
      }

      return '<div class="dr-sb-sim-head"><div><h2>จัดการสต๊อกอะไหล่ BOM &amp; ใบขอซื้อ (จำลอง)</h2><p>ดูผลลัพธ์ของยอดคงเหลือ ยอดจอง สูตร BOM และการรับของเข้าคลัง</p></div>' +
        '<button type="button" class="dr-btn dr-btn-orange dr-btn-sm" data-sb-action="generate-po" data-sb-target="generate-po">⚡ สร้าง PO เติมสต๊อกต่ำอัตโนมัติ</button></div>' +
        tabs + body;
    }

    function renderSalesWorkspace() {
      var tab = state.salesTab;
      var tabs = '<div class="dr-sb-subtabs">' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'quotations' ? 'is-active' : '') + '" data-sb-action="set-sales-tab" data-tab="quotations">ใบเสนอราคา (QT)</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'orders' ? 'is-active' : '') + '" data-sb-action="set-sales-tab" data-tab="orders" data-sb-target="sales-tab-po">คำสั่งซื้อ (PO)</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'sync' ? 'is-active' : '') + '" data-sb-action="set-sales-tab" data-tab="sync" data-sb-target="open-tracking-sync">ซิงก์ /purchase_history</button>' +
      '</div>';

      var body = '';
      var po = state.orders[0];
      if (tab === 'orders') {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>เลขที่ PO</th><th>ลูกค้า</th><th>ยอดรวม</th><th>เลขพัสดุ</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody>' +
          '<tr><td><strong>' + esc(po.id) + '</strong></td><td>' + esc(po.customer) + '</td><td>฿' + po.total.toLocaleString() + '</td><td><code class="dr-code">' + esc(po.tracking || '-') + '</code></td><td><span class="dr-pill ' + (po.status === 3 ? 'dr-pill-success' : 'dr-pill-warn') + '">' + (po.status === 3 ? '3: จัดส่งแล้ว' : '0: ออเดอร์ใหม่') + '</span></td><td>' +
          (po.status === 3 ? '<span class="dr-pill dr-pill-success">ซิงก์เลขพัสดุแล้ว</span>' : '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="ship-po" data-sb-target="ship-po">อัปเดตเป็นจัดส่งแล้ว + Tracking</button>') +
          '</td></tr></tbody></table></div>';
      } else if (tab === 'sync') {
        var displayEmail = state.guestPreview ? maskEmail(po.email) : po.email;
        var displayPhone = state.guestPreview ? maskPhone(po.phone) : po.phone;
        body = '<div style="border:1px solid var(--dr-border);border-radius:12px;padding:16px;background:var(--dr-canvas);">' +
          '<div style="display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:12px;">' +
            '<strong>ตัวอย่างการ์ดบน /purchase_history (' + esc(po.id) + ')</strong>' +
            '<button type="button" class="dr-btn dr-btn-sm ' + (state.guestPreview ? 'dr-btn-primary' : '') + '" data-sb-action="toggle-guest-preview" data-sb-target="toggle-guest-preview">' + (state.guestPreview ? 'กำลังดูโหมด Guest (Mask PII ✓)' : 'สลับดูโหมด Guest (preview=guest)') + '</button>' +
          '</div>' +
          '<div style="background:var(--dr-surface);border:1px solid var(--dr-border);border-radius:10px;padding:14px;">' +
            '<div style="display:flex;justify-content:space-between;margin-bottom:8px;"><strong>' + esc(po.customer) + '</strong><span class="dr-pill ' + (po.status === 3 ? 'dr-pill-success' : 'dr-pill-warn') + '">' + (po.status === 3 ? 'จัดส่งแล้ว' : 'ออเดอร์ใหม่') + '</span></div>' +
            '<div style="font-size:13px;color:var(--dr-ink-sec);">อีเมล: <code class="dr-code">' + esc(displayEmail) + '</code> · โทร: <code class="dr-code">' + esc(displayPhone) + '</code></div>' +
            '<div style="font-size:13px;color:var(--dr-ink-sec);margin-top:6px;">Tracking: <code class="dr-code">' + esc(po.tracking || 'รอจัดส่ง') + '</code></div>' +
          '</div>' +
        '</div>';
      } else {
        var qt = state.quotations[0];
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>เลขที่ QT</th><th>ลูกค้า</th><th>โซลูชัน</th><th>สถานะ</th><th>จัดการ / แก้ไข</th></tr></thead><tbody>' +
          '<tr><td><button type="button" class="btn btn-link p-0 font-weight-bold text-success" data-sb-action="open-qt-canvas" data-sb-target="open-qt-canvas">' + esc(qt.id) + ' (Canvas)</button></td><td>' + esc(qt.customer) + '</td><td>' + esc(qt.solution) + '</td><td><span class="dr-pill ' + (qt.status === 1 ? 'dr-pill-success' : 'dr-pill-warn') + '">' + (qt.status === 1 ? '1: จัดส่งเรียบร้อย' : '0: รอดำเนินการ') + '</span>' +
          (qt.canvasSent ? ' <span class="dr-pill dr-pill-info">ส่ง PDF + แจ้งเตือนสมาชิกแล้ว</span>' : '') + '</td><td style="display:flex;gap:6px;flex-wrap:wrap;">' +
          '<button type="button" class="dr-btn dr-btn-sm" data-sb-action="open-qt-canvas" title="แก้ไข / ออกใบเสนอราคา Canvas">✏️ แก้ไข / Canvas</button>' +
          (qt.convertedProject ? '<span class="dr-pill dr-pill-success">' + esc(qt.convertedProject) + '</span>' : '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="convert-qt" data-sb-target="convert-qt">→ แปลงเป็น Project</button>') +
          '</td></tr></tbody></table></div>';
      }

      return '<div class="dr-sb-sim-head"><div><h2>คำสั่งซื้อ ใบเสนอราคา &amp; Tracking Sync (จำลอง)</h2><p>ฝึกแปลงใบเสนอราคาเป็นโครงการ อัปเดตเลขพัสดุ และตรวจ PDPA Masking</p></div></div>' + tabs + body;
    }

    function renderCatalogWorkspace() {
      var tab = state.catalogTab;
      var tabs = '<div class="dr-sb-subtabs">' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'products' ? 'is-active' : '') + '" data-sb-action="set-catalog-tab" data-tab="products">สินค้า &amp; หมวดหมู่ (' + state.products.length + ')</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'articles' ? 'is-active' : '') + '" data-sb-action="set-catalog-tab" data-tab="articles" data-sb-target="catalog-tab-articles">บทความ &amp; ข่าวสาร (' + state.articles.length + ')</button>' +
      '</div>';

      var body = '';
      if (tab === 'articles') {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>รหัส</th><th>หัวข้อบทความ</th><th>ภาษา</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody>' +
          state.articles.map(function (a) {
            return '<tr><td><code class="dr-code">' + esc(a.id) + '</code></td><td><strong>' + esc(a.title) + '</strong></td><td>' + esc(a.lang) + '</td><td><span class="dr-pill ' + (a.status === 1 ? 'dr-pill-success' : 'dr-pill-danger') + '">' + (a.status === 1 ? 'ปกติ' : 'ระงับ') + '</span></td><td><button type="button" class="dr-btn dr-btn-sm" data-sb-action="toggle-article-status" data-sb-target="toggle-article-status">สลับสถานะ</button></td></tr>';
          }).join('') +
        '</tbody></table></div>';
      } else {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>ID</th><th>สินค้า</th><th>ประเภท → หมวดหมู่</th><th>แบรนด์</th><th>ราคา (฿)</th><th>สต๊อก</th></tr></thead><tbody>' +
          state.products.map(function (p) {
            return '<tr><td><code class="dr-code">' + esc(p.id) + '</code></td><td><strong>' + esc(p.name) + '</strong></td><td>' + esc(p.type) + ' → ' + esc(p.category) + '</td><td>' + esc(p.brand) + '</td><td>' + p.price.toLocaleString() + '</td><td>' + p.stock + '</td></tr>';
          }).join('') +
        '</tbody></table></div>';
      }

      return '<div class="dr-sb-sim-head"><div><h2>จัดการสินค้า หมวดหมู่ &amp; บทความ (จำลอง)</h2><p>ฝึกสร้างสินค้าตามลำดับ Type → Category → Brand และจัดการสถานะบทความ</p></div>' +
        '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="add-product" data-sb-target="add-product">+ เพิ่มสินค้าจำลอง</button></div>' + tabs + body;
    }

    function renderGovernanceWorkspace() {
      var tab = state.govTab || 'staff';
      var staffList = Array.isArray(state.staffUsers) ? state.staffUsers : createInitialState().staffUsers;
      var tabs = '<div class="dr-sb-subtabs">' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'staff' ? 'is-active' : '') + '" data-sb-action="set-gov-tab" data-tab="staff">ผู้ใช้งานหลังบ้าน (/backend/staff)</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'members' ? 'is-active' : '') + '" data-sb-action="set-gov-tab" data-tab="members">สมาชิก B2B</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'roles' ? 'is-active' : '') + '" data-sb-action="set-gov-tab" data-tab="roles" data-sb-target="gov-tab-roles">Role Matrix Simulator</button>' +
        '<button type="button" class="dr-sb-subtab ' + (tab === 'audit' ? 'is-active' : '') + '" data-sb-action="set-gov-tab" data-tab="audit" data-sb-target="open-audit-tab">Audit Logs จำลอง</button>' +
      '</div>';

      var body = '';
      if (tab === 'staff') {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>Username</th><th>ชื่อ-นามสกุล</th><th>ตำแหน่ง</th><th>ระดับสิทธิ์</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody>' +
          staffList.map(function (st, idx) {
            var isLast = idx === staffList.length - 1;
            return '<tr>' +
              '<td><code class="dr-code">' + esc(st.username) + '</code></td>' +
              '<td><strong>' + esc(st.fullName) + '</strong></td>' +
              '<td>' + esc(st.position) + '</td>' +
              '<td><span class="dr-pill dr-pill-info font-mono-code">' + esc(st.role) + '</span></td>' +
              '<td><span class="dr-pill ' + (st.status === 1 ? 'dr-pill-success' : 'dr-pill-danger') + '">' + (st.status === 1 ? 'ใช้งานปกติ' : 'ปิดใช้งาน') + '</span></td>' +
              '<td><button type="button" class="dr-btn dr-btn-sm" data-sb-action="toggle-staff-status" ' + (isLast ? 'data-sb-target="toggle-staff-status"' : '') + '>' + (st.status === 1 ? 'ปิดใช้งาน' : 'เปิดใช้งาน') + '</button></td>' +
            '</tr>';
          }).join('') +
        '</tbody></table></div>';
      } else if (tab === 'roles') {
        var rolePerms = {
          ADMIN: {
            allow: ['Dashboard', 'โปรเจกต์ & Gantt', 'สต๊อก & BOM', 'คำสั่งซื้อ & QT', 'สินค้า & เครื่องจักร', 'จัดการสมาชิก', 'ผู้ใช้งานหลังบ้าน (/backend/staff)', 'บทความ/Mail', 'Typhoon AI', 'Audit Logs'],
            deny: []
          },
          PROGRAMMER: {
            allow: ['Dashboard', 'โปรเจกต์ & Gantt', 'สต๊อก & BOM', 'คำสั่งซื้อ & QT', 'สินค้า & เครื่องจักร', 'จัดการสมาชิก', 'ผู้ใช้งานหลังบ้าน (/backend/staff)', 'บทความ/Mail', 'Typhoon AI', 'Audit Logs'],
            deny: []
          },
          PROJECT_MANAGER: {
            allow: ['Dashboard', 'โปรเจกต์ & Gantt', 'งาน & KPI ทีม', 'สต๊อก & BOM', 'คำสั่งซื้อ & QT', 'สินค้า & เครื่องจักร', 'Typhoon AI', 'โปรไฟล์ตนเอง'],
            deny: ['ผู้ใช้งานหลังบ้าน (/backend/staff)', 'จัดการสมาชิก B2B', 'บทความ/คอนแทค/Mail', 'Audit Logs']
          },
          TEAM_LEADER: {
            allow: ['Dashboard', 'โปรเจกต์ & Gantt', 'งาน & KPI ทีม', 'คู่มือ & Sandbox', 'โปรไฟล์ตนเอง'],
            deny: ['สต๊อก & BOM', 'คำสั่งซื้อ & QT', 'สินค้า', 'ผู้ใช้งานหลังบ้าน', 'Audit Logs']
          },
          STORE: {
            allow: ['Dashboard', 'สต๊อก & BOM & PO', 'คำสั่งซื้อ & Tracking Sync', 'สินค้า & เครื่องจักร', 'ของแถมเกม FujiMAC', 'โปรไฟล์ตนเอง'],
            deny: ['โปรเจกต์ & KPI', 'จัดการสมาชิก', 'ผู้ใช้งานหลังบ้าน', 'บทความ/Mail', 'Audit Logs']
          },
          STAFF: {
            allow: ['Dashboard', 'งานของฉัน (My Tasks)', 'คู่มือ & Sandbox', 'โปรไฟล์ตนเอง (/backend/staff_profile)'],
            deny: ['โปรเจกต์/KPI', 'สต๊อก & BOM', 'คำสั่งซื้อ & สินค้า', 'ผู้ใช้งานหลังบ้าน', 'Audit Logs']
          }
        };
        var btns = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE', 'STAFF'].map(function (r) {
          return '<button type="button" class="dr-btn dr-btn-sm ' + (state.simulatedRole === r ? 'dr-btn-primary' : '') + '" data-sb-action="select-sim-role" data-role="' + r + '" ' + (r === 'STORE' ? 'data-sb-target="role-sim-store"' : '') + '>' + r + '</button>';
        }).join(' ');
        var roleInfo = rolePerms[state.simulatedRole] || rolePerms.ADMIN;
        var allowHtml = roleInfo.allow.map(function (p) {
          return '<span class="dr-pill dr-pill-success" style="margin:3px;">✓ ' + esc(p) + '</span>';
        }).join('');
        var denyHtml = roleInfo.deny.length
          ? '<div style="margin-top:10px;"><strong>เมนูที่ซ่อนและบล็อกด้วย HTTP 403:</strong><div style="margin-top:6px;">' + roleInfo.deny.map(function (p) {
              return '<span class="dr-pill dr-pill-danger" style="margin:3px;">✕ ' + esc(p) + '</span>';
            }).join('') + '</div></div>'
          : '<div style="margin-top:10px;font-size:12.5px;color:var(--dr-emerald);"><strong>✓ สิทธิ์เต็มรูปแบบ: ไม่มีเมนูที่ถูกจำกัด</strong></div>';
        body = '<div style="border:1px solid var(--dr-border);border-radius:10px;padding:14px;background:var(--dr-canvas);">' +
          '<div style="margin-bottom:12px;display:flex;gap:6px;flex-wrap:wrap;">' + btns + '</div>' +
          '<div><strong>เมนูที่บทบาท <code class="dr-code">' + esc(state.simulatedRole) + '</code> เข้าถึงได้:</strong><div style="margin-top:8px;">' + allowHtml + '</div></div>' +
          denyHtml +
        '</div>';
      } else if (tab === 'audit') {
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>เวลา</th><th>Action</th><th>รายละเอียด (Sandbox)</th></tr></thead><tbody>' +
          state.logs.map(function (l) {
            return '<tr><td class="font-mono-code">' + esc(l.time) + '</td><td><span class="dr-pill dr-pill-info font-mono-code">' + esc(l.action) + '</span></td><td>' + esc(l.detail) + '</td></tr>';
          }).join('') +
        '</tbody></table></div>';
      } else {
        var m = state.members[0];
        body = '<div class="dr-sb-table-wrap"><table class="dr-sb-table"><thead><tr><th>รหัส</th><th>ชื่อสมาชิก / องค์กร</th><th>อีเมล</th><th>สถานะ</th><th>จัดการ</th></tr></thead><tbody>' +
          '<tr><td><code class="dr-code">' + esc(m.id) + '</code></td><td><strong>' + esc(m.name) + '</strong></td><td>' + esc(m.email) + '</td><td><span class="dr-pill ' + (m.status === 1 ? 'dr-pill-success' : 'dr-pill-danger') + '">' + (m.status === 1 ? 'Active' : 'Suspended') + '</span></td><td><button type="button" class="dr-btn dr-btn-sm" data-sb-action="toggle-member-status" data-sb-target="toggle-member-status">สลับ Active / ระงับ</button></td></tr>' +
        '</tbody></table></div>';
      }

      return '<div class="dr-sb-sim-head"><div><h2>ผู้ใช้งานหลังบ้าน สิทธิ์ Role Matrix &amp; Audit Logs (จำลอง)</h2><p>ฝึกสร้างบัญชี Username/Password กำหนดตำแหน่ง-สิทธิ์ ทดลองระงับบัญชี และจำลองการคุมสิทธิ์ 403</p></div>' +
        '<button type="button" class="dr-btn dr-btn-primary dr-btn-sm" data-sb-action="open-create-staff" data-sb-target="open-create-staff">+ เพิ่มผู้ใช้งานหลังบ้าน</button></div>' + tabs + body;
    }

    function renderWorkspace() {
      var el = document.getElementById('sbWorkspaceBody');
      if (!el) return;
      var renderers = {
        projects: renderProjectsWorkspace,
        stock: renderStockWorkspace,
        sales: renderSalesWorkspace,
        catalog: renderCatalogWorkspace,
        governance: renderGovernanceWorkspace
      };
      el.innerHTML = renderers[state.activeTrack] ? renderers[state.activeTrack]() : '';

      // Apply target beacon highlight for the active step
      var track = getActiveTrack();
      var step = track.steps[state.activeStepIndex];
      if (step && !state.completedSteps[step.id]) {
        var targetEl = resolveStepTargetEl(el, step);
        if (targetEl) {
          targetEl.classList.add('is-sb-beacon');
        }
      }
      updateSpotlight(true);
    }

    function resolveStepTargetEl(ws, step) {
      if (!ws || !step) return null;
      if (step.secondaryTarget) {
        var sec = ws.querySelector(step.secondaryTarget);
        if (sec) return sec;
      }
      return ws.querySelector(step.target);
    }

    function getActiveSpotlightTarget() {
      var bd = document.getElementById('sbModalBackdrop');
      if (!state.spotlightEnabled || (bd && bd.classList.contains('is-open'))) {
        return null;
      }
      var track = getActiveTrack();
      var step = track.steps[state.activeStepIndex];
      if (!step || state.completedSteps[step.id]) {
        return null;
      }
      var ws = document.getElementById('sbWorkspaceBody');
      var targetEl = resolveStepTargetEl(ws, step);
      return targetEl ? { el: targetEl, step: step, index: state.activeStepIndex } : null;
    }

    function updateSpotlightToggleUi() {
      var btn = document.getElementById('sbSpotlightToggle');
      var lbl = document.getElementById('sbSpotlightToggleLabel');
      if (!btn || !lbl) return;
      var on = Boolean(state.spotlightEnabled);
      btn.setAttribute('aria-pressed', on ? 'true' : 'false');
      btn.classList.toggle('dr-btn-primary', on);
      lbl.textContent = on ? 'โฟกัสจุดคลิก: เปิด' : 'โฟกัสจุดคลิก: ปิด';
    }

    function updateSpotlight(scrollIntoViewIfNeeded) {
      updateSpotlightToggleUi();
      var spot = document.getElementById('sbSpotlight');
      var tip = document.getElementById('sbSpotlightTip');
      if (!spot || !tip) return;

      var info = getActiveSpotlightTarget();
      if (!info) {
        hideSpotlight();
        return;
      }

      var targetEl = info.el;
      var rect = targetEl.getBoundingClientRect();
      if (rect.width === 0 || rect.height === 0) {
        hideSpotlight();
        return;
      }

      if (scrollIntoViewIfNeeded && (rect.top < 78 || rect.bottom > window.innerHeight - 24)) {
        try {
          targetEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        } catch (err) {
          targetEl.scrollIntoView();
        }
        rect = targetEl.getBoundingClientRect();
      }

      var pad = 5;
      var left = Math.max(4, rect.left - pad);
      var top = Math.max(4, rect.top - pad);
      var width = rect.width + pad * 2;
      var height = rect.height + pad * 2;

      spot.style.left = Math.round(left) + 'px';
      spot.style.top = Math.round(top) + 'px';
      spot.style.width = Math.round(width) + 'px';
      spot.style.height = Math.round(height) + 'px';
      spot.classList.add('is-active');

      tip.textContent = 'ขั้นที่ ' + (info.index + 1) + ': คลิกจุดนี้';
      tip.classList.add('is-active');
      var tipW = tip.offsetWidth || 120;
      var tipH = tip.offsetHeight || 28;
      var tipLeft = Math.max(12, Math.min(window.innerWidth - tipW - 12, left));
      var placeAbove = (top - tipH - 8) >= 72;
      var tipTop = placeAbove ? (top - tipH - 8) : (top + height + 8);
      tip.style.left = Math.round(tipLeft) + 'px';
      tip.style.top = Math.round(tipTop) + 'px';
    }

    var spotlightRaf = null;
    function scheduleSpotlightSync() {
      if (spotlightRaf) return;
      spotlightRaf = requestAnimationFrame(function () {
        spotlightRaf = null;
        updateSpotlight(false);
      });
    }

    function renderLogs() {
      var listEl = document.getElementById('sbLogList');
      var cntEl = document.getElementById('sbLogCount');
      if (cntEl) cntEl.textContent = state.logs.length + ' รายการ';
      if (listEl) {
        listEl.innerHTML = state.logs.map(function (l) {
          return '<div class="dr-sb-log-item">[' + esc(l.time) + '] <strong>' + esc(l.action) + '</strong> — ' + esc(l.detail) + '</div>';
        }).join('');
      }
    }

    function renderAll() {
      renderTrackTabs();
      renderCoachRail();
      renderWorkspace();
      renderLogs();
    }

    function clearAutoDemoTimers() {
      while (autoDemoTimers.length) {
        clearTimeout(autoDemoTimers.pop());
      }
      var btn = document.getElementById('sbAutoDemoBtn');
      if (btn) btn.disabled = false;
    }

    // ==================== EVENT HANDLERS ====================
    document.getElementById('sbTrackTabs').addEventListener('click', function (e) {
      var btn = e.target.closest('[data-sb-track]');
      if (!btn) return;
      clearAutoDemoTimers();
      closeModal();
      state.activeTrack = btn.getAttribute('data-sb-track');
      var track = getActiveTrack();
      var firstIncomplete = 0;
      for (var i = 0; i < track.steps.length; i++) {
        if (!state.completedSteps[track.steps[i].id]) {
          firstIncomplete = i;
          break;
        }
      }
      state.activeStepIndex = firstIncomplete;
      saveState();
      renderAll();
    });

    document.getElementById('sbStepsList').addEventListener('click', function (e) {
      var card = e.target.closest('[data-sb-step-index]');
      if (!card) return;
      state.activeStepIndex = Number(card.getAttribute('data-sb-step-index') || 0);
      saveState();
      renderAll();
    });

    document.getElementById('sbAutoDemoBtn').addEventListener('click', function () {
      clearAutoDemoTimers();
      var track = getActiveTrack();
      var step = track.steps[state.activeStepIndex];
      if (!step || typeof step.autoDemo !== 'function') return;
      var btn = this;
      btn.disabled = true;
      showToast('กำลังสาธิตอัตโนมัติ: ' + step.title);
      step.autoDemo(function () {
        btn.disabled = false;
      });
    });

    document.getElementById('sbResetBtn').addEventListener('click', function () {
      clearAutoDemoTimers();
      closeModal();
      state = createInitialState();
      saveState();
      renderAll();
      showToast('รีเซ็ตข้อมูลจำลองกลับสู่ค่าเริ่มต้นแล้ว', true);
    });

    document.getElementById('sbWorkspaceBody').addEventListener('click', function (e) {
      var el = e.target.closest('[data-sb-action]');
      if (!el) return;
      var act = el.getAttribute('data-sb-action');
      if (act === 'open-create-project') openCreateProjectModal();
      else if (act === 'set-proj-mode') { state.projectViewMode = el.getAttribute('data-mode'); saveState(); renderAll(); }
      else if (act === 'activate-project') activateFirstPlanningProject();
      else if (act === 'fix-blocked-task') fixBlockedTask();
      else if (act === 'kpi-drilldown') openKpiDrilldownModal();
      else if (act === 'set-stock-tab') setStockTab(el.getAttribute('data-tab'));
      else if (act === 'reserve-bom') reserveBomStock();
      else if (act === 'generate-po') generateAutoPo();
      else if (act === 'receive-po') receiveFirstPo();
      else if (act === 'set-sales-tab') { state.salesTab = el.getAttribute('data-tab'); saveState(); renderAll(); }
      else if (act === 'convert-qt') convertFirstQuotation();
      else if (act === 'open-qt-canvas') openQuotationCanvasModal();
      else if (act === 'ship-po') shipFirstOrder();
      else if (act === 'toggle-guest-preview') toggleGuestPreview();
      else if (act === 'set-catalog-tab') { state.catalogTab = el.getAttribute('data-tab'); saveState(); renderAll(); }
      else if (act === 'add-product') openAddProductModal();
      else if (act === 'toggle-article-status') toggleFirstArticle();
      else if (act === 'set-gov-tab') {
        var gTab = el.getAttribute('data-tab');
        if (gTab === 'audit') { openAuditTab(); }
        else { state.govTab = gTab; saveState(); renderAll(); }
      }
      else if (act === 'open-create-staff') openCreateStaffModal();
      else if (act === 'toggle-staff-status') toggleFirstStaffStatus();
      else if (act === 'toggle-member-status') toggleFirstMember();
      else if (act === 'select-sim-role') selectSimRole(el.getAttribute('data-role'));
    });

    document.getElementById('sbModalBody').addEventListener('click', function (e) {
      if (e.target.closest('[data-sb-close-modal]')) { closeModal(); return; }
      var actEl = e.target.closest('[data-sb-action]');
      if (!actEl) return;
      var act = actEl.getAttribute('data-sb-action');
      if (act === 'submit-create-project') submitCreateProject();
      else if (act === 'submit-add-product') submitAddProduct();
      else if (act === 'submit-create-staff') submitCreateStaff();
      else if (act === 'send-qt-canvas') sendSimulatedQuotation();
    });

    document.getElementById('sbSpotlightToggle').addEventListener('click', function () {
      state.spotlightEnabled = !state.spotlightEnabled;
      saveState();
      updateSpotlight(true);
    });

    window.addEventListener('scroll', scheduleSpotlightSync, { passive: true });
    window.addEventListener('resize', scheduleSpotlightSync);

    document.getElementById('sbModalClose').addEventListener('click', closeModal);
    document.getElementById('sbModalBackdrop').addEventListener('click', function (e) {
      if (e.target === this) closeModal();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') closeModal();
    });

    renderAll();
  })();
</script>
@endpush
