{{--
  ไฟล์: resources/views/backend/system/ai_assistant.blade.php
  หน้าที่: ศูนย์ผู้ช่วย Typhoon AI & Automation เต็มหน้าจอ สำหรับสรุปสถานการณ์ประจำวัน ร่างข้อความตอบกลับ QT/PO เขียนบทความ 2 ภาษา และแนะนำงานหลังบ้าน (เชื่อมต่อผ่านเซิร์ฟเวอร์พร้อม PDPA Data Minimization)
  Layout: backend.layouts.dashboard
  ตัวแปรที่รับเข้ามา: $isConfigured, $staffName, $models, $defaultModel, $snapshot
--}}
@extends('backend.layouts.dashboard')

@section('title', 'ผู้ช่วย Typhoon AI & Automation — DuckRiders Industrial Console')

@push('styles')
<style>
  .dr-ai-head {
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    padding: 20px 22px;
    margin-bottom: 16px;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
  }

  .dr-ai-head h1 {
    margin: 0 0 6px;
    font-size: 22px;
    font-weight: 800;
    color: var(--dr-ink);
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .dr-ai-head p {
    margin: 0;
    font-size: 13.5px;
    color: var(--dr-ink-sec);
    max-width: 72ch;
    line-height: 1.55;
  }

  .dr-ai-model-box {
    display: flex;
    flex-direction: column;
    gap: 6px;
    min-width: 260px;
  }

  .dr-ai-tabs {
    display: flex;
    gap: 6px;
    flex-wrap: wrap;
    padding: 5px;
    background: var(--dr-subtle);
    border: 1px solid var(--dr-border);
    border-radius: 11px;
    margin-bottom: 16px;
  }

  .dr-ai-tab {
    border: 0;
    background: transparent;
    padding: 8px 14px;
    border-radius: 8px;
    font-family: inherit;
    font-size: 13px;
    font-weight: 700;
    color: var(--dr-ink-muted);
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }

  .dr-ai-tab.is-active {
    background: var(--dr-surface);
    color: var(--dr-emerald);
    border: 1px solid var(--dr-border);
  }

  .dr-ai-panel {
    display: none;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 14px;
    padding: 20px 22px;
  }

  .dr-ai-panel.is-active {
    display: block;
  }

  .dr-ai-grid-2 {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.15fr);
    gap: 18px;
    align-items: start;
  }

  .dr-ai-output {
    background: var(--dr-canvas);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    padding: 16px 18px;
    min-height: 240px;
    max-height: 520px;
    overflow-y: auto;
    white-space: pre-wrap;
    font-size: 13.5px;
    line-height: 1.65;
    color: var(--dr-ink);
  }

  .dr-ai-output.is-md,
  .dr-ai-msg.is-md {
    white-space: normal;
  }

  .dr-md h1,
  .dr-md h2,
  .dr-md h3,
  .dr-md h4 {
    margin: 14px 0 8px;
    font-weight: 800;
    color: var(--dr-ink);
    line-height: 1.35;
  }
  .dr-md h1:first-child,
  .dr-md h2:first-child,
  .dr-md h3:first-child,
  .dr-md h4:first-child { margin-top: 0; }
  .dr-md h1 { font-size: 18px; border-bottom: 1px solid var(--dr-border); padding-bottom: 6px; }
  .dr-md h2 { font-size: 16px; color: var(--dr-emerald); }
  .dr-md h3 { font-size: 14.5px; }
  .dr-md h4 { font-size: 13.5px; }

  .dr-md p {
    margin: 0 0 10px;
    line-height: 1.65;
  }
  .dr-md p:last-child { margin-bottom: 0; }

  .dr-md ul,
  .dr-md ol {
    margin: 6px 0 12px;
    padding-left: 22px;
  }
  .dr-md li {
    margin-bottom: 5px;
    line-height: 1.6;
  }
  .dr-md li:last-child { margin-bottom: 0; }

  .dr-md strong {
    font-weight: 700;
    color: var(--dr-ink);
  }

  .dr-md-code {
    font-family: 'Source Code Pro', ui-monospace, monospace;
    font-size: 12px;
    padding: 2px 6px;
    border-radius: 5px;
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
    font-weight: 600;
  }

  .dr-md-pre {
    margin: 10px 0 12px;
    padding: 12px 14px;
    border-radius: 9px;
    background: #111C15;
    color: #E5F4EA;
    font-family: 'Source Code Pro', ui-monospace, monospace;
    font-size: 12px;
    line-height: 1.55;
    overflow-x: auto;
  }
  .dr-md-pre code {
    color: inherit;
    font-family: inherit;
  }

  .dr-md-quote {
    margin: 10px 0 12px;
    padding: 9px 14px;
    border-left: 3px solid var(--dr-emerald);
    background: var(--dr-subtle);
    border-radius: 0 8px 8px 0;
    color: var(--dr-ink-sec);
  }

  .dr-md-hr {
    border: 0;
    border-top: 1px solid var(--dr-border);
    margin: 12px 0;
  }

  .dr-md-table-wrap {
    overflow-x: auto;
    margin: 10px 0 12px;
    border: 1px solid var(--dr-border);
    border-radius: 9px;
  }
  .dr-md-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 12.5px;
    background: var(--dr-surface);
  }
  .dr-md-table th {
    background: var(--dr-subtle);
    padding: 8px 10px;
    text-align: left;
    font-weight: 700;
    border-bottom: 1px solid var(--dr-border);
  }
  .dr-md-table td {
    padding: 7px 10px;
    border-bottom: 1px solid #E7EDE8;
    vertical-align: top;
  }
  .dr-md-table tr:last-child td { border-bottom: 0; }

  .dr-md a {
    color: var(--dr-emerald);
    font-weight: 600;
    text-decoration: underline;
  }

  .dr-ai-chat-log {
    background: var(--dr-canvas);
    border: 1px solid var(--dr-border);
    border-radius: 10px;
    padding: 14px;
    height: 340px;
    overflow-y: auto;
    display: flex;
    flex-direction: column;
    gap: 10px;
    margin-bottom: 12px;
  }

  .dr-ai-msg {
    max-width: 82%;
    padding: 10px 14px;
    border-radius: 16px;
    font-size: 13.5px;
    line-height: 1.55;
    white-space: pre-wrap;
  }

  .dr-ai-msg-group {
    display: flex;
    flex-direction: column;
    max-width: 82%;
  }

  .dr-ai-msg-group.is-user {
    align-self: flex-end;
    align-items: flex-end;
  }

  .dr-ai-msg-group.is-user .dr-ai-msg.is-user {
    max-width: 100%;
    border-radius: 18px 18px 5px 18px;
    padding: 9px 15px;
  }

  .dr-ai-msg-status {
    margin-top: 3px;
    padding-right: 4px;
    font-size: 11px;
    font-weight: 600;
    color: var(--dr-ink-muted);
    opacity: 0;
    transform: translateY(3px);
    transition: opacity 0.22s ease, transform 0.22s ease;
  }

  .dr-ai-msg-status.is-visible {
    opacity: 1;
    transform: translateY(0);
  }

  .dr-ai-msg.is-user {
    align-self: flex-end;
    background: var(--dr-emerald);
    color: #FFFFFF;
  }

  .dr-ai-msg.is-assistant {
    align-self: flex-start;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
    border-radius: 18px 18px 18px 5px;
    color: var(--dr-ink);
  }

  .dr-ai-msg-enter {
    animation: drAiBubbleEnter 0.26s cubic-bezier(0.22, 1, 0.36, 1) forwards;
  }

  @keyframes drAiBubbleEnter {
    from {
      opacity: 0;
      transform: translateY(10px) scale(0.97);
    }
    to {
      opacity: 1;
      transform: translateY(0) scale(1);
    }
  }

  .dr-ai-rising-pill {
    position: fixed;
    z-index: 2200;
    pointer-events: none;
    background: var(--dr-emerald);
    color: #FFFFFF;
    border-radius: 18px 18px 5px 18px;
    padding: 9px 15px;
    font-family: inherit;
    font-size: 13.5px;
    line-height: 1.55;
    box-shadow: 0 10px 24px rgba(0, 95, 46, 0.26);
    overflow: hidden;
    transition: left 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                top 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                width 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                border-radius 0.32s cubic-bezier(0.22, 1, 0.36, 1);
  }

  .dr-ai-typing {
    align-self: flex-start;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 11px 15px;
    border-radius: 18px 18px 18px 5px;
    background: var(--dr-surface);
    border: 1px solid var(--dr-border);
  }

  .dr-ai-typing span {
    width: 7px;
    height: 7px;
    border-radius: 9999px;
    background: var(--dr-emerald);
    opacity: 0.45;
    animation: drAiDotBounce 1.1s infinite ease-in-out;
  }
  .dr-ai-typing span:nth-child(2) { animation-delay: 0.16s; }
  .dr-ai-typing span:nth-child(3) { animation-delay: 0.32s; }

  @keyframes drAiDotBounce {
    0%, 80%, 100% { transform: translateY(0); opacity: 0.4; }
    40% { transform: translateY(-4px); opacity: 1; }
  }

  .dr-ai-composer-row {
    display: flex;
    align-items: center;
    gap: 8px;
  }

  .dr-ai-composer {
    flex: 1;
    min-width: 220px;
    display: flex;
    align-items: center;
    gap: 6px;
    padding: 5px 6px 5px 16px;
    border-radius: 9999px;
    border: 1px solid var(--dr-border-strong);
    background: var(--dr-surface);
    transition: border-color 0.16s ease, box-shadow 0.16s ease;
  }

  .dr-ai-composer:focus-within {
    border-color: var(--dr-emerald);
    box-shadow: 0 0 0 3px rgba(0, 95, 46, 0.12);
  }

  .dr-ai-composer input {
    flex: 1;
    min-width: 0;
    border: 0;
    background: transparent;
    padding: 6px 4px;
    font-family: inherit;
    font-size: 13.5px;
    color: var(--dr-ink);
  }

  .dr-ai-composer input:focus {
    outline: none;
  }

  .dr-ai-send-circle {
    width: 34px;
    height: 34px;
    border-radius: 9999px;
    border: 0;
    background: var(--dr-border-strong);
    color: #FFFFFF;
    display: grid;
    place-items: center;
    cursor: pointer;
    flex-shrink: 0;
    transition: background-color 0.18s ease, transform 0.14s ease, opacity 0.18s ease;
  }

  .dr-ai-send-circle.is-ready {
    background: var(--dr-emerald);
  }

  .dr-ai-send-circle.is-ready:hover {
    background: var(--dr-emerald-dark);
  }

  .dr-ai-send-circle:active {
    transform: scale(0.91);
  }

  .dr-ai-send-circle:disabled {
    opacity: 0.65;
    cursor: not-allowed;
  }

  @media (prefers-reduced-motion: reduce) {
    .dr-ai-msg-enter,
    .dr-ai-typing span {
      animation: none !important;
    }
    .dr-ai-rising-pill,
    .dr-ai-msg-status,
    .dr-ai-send-circle {
      transition: none !important;
    }
  }

  .dr-ai-prompt-chips {
    display: flex;
    flex-wrap: wrap;
    gap: 6px;
    margin-bottom: 10px;
  }

  .dr-ai-chip {
    padding: 5px 10px;
    border-radius: 8px;
    border: 1px solid var(--dr-border);
    background: var(--dr-subtle);
    color: var(--dr-ink-sec);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
  }

  .dr-ai-chip:hover {
    background: var(--dr-sage-soft);
    color: var(--dr-emerald);
  }

  @media (max-width: 960px) {
    .dr-ai-grid-2 {
      grid-template-columns: 1fr;
    }
  }
</style>
@endpush

{{-- ส่วนหัวหน้า Typhoon AI: แสดงสถานะการเชื่อมต่อ TYPHOON_API_KEY, PDPA และตัวเลือกโมเดล --}}
@section('content')
  <div class="dr-ai-head">
    <div>
      <h1>
        <span class="material-symbols-outlined" style="color:var(--dr-emerald);">auto_awesome</span>
        <span>ผู้ช่วย Typhoon AI &amp; ระบบ Automation หลังบ้าน</span>
      </h1>
      <p>
        ผู้ช่วยอัจฉริยะสำหรับสรุปสถานการณ์ประจำวัน ร่างข้อความตอบกลับใบเสนอราคา/คำสั่งซื้อ เขียนบทความ 2 ภาษา
        และให้คำแนะนำการปฏิบัติงานใน <code class="dr-code">/backend</code> โดยเชื่อมต่ออย่างปลอดภัยผ่านเซิร์ฟเวอร์ (ไม่ส่งอีเมล/เบอร์โทรลูกค้าออกภายนอก)
      </p>
      <div style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;">
        @if($isConfigured)
          <span class="dr-pill dr-pill-success">Typhoon API Connected</span>
        @else
          <span class="dr-pill dr-pill-danger">ยังไม่ได้ตั้งค่า TYPHOON_API_KEY</span>
        @endif
        <span class="dr-pill dr-pill-info">PDPA Data Minimization Active</span>
        <span class="dr-pill dr-pill-neutral">ผู้ใช้งาน: {{ $staffName }}</span>
      </div>
    </div>

    <div class="dr-ai-model-box">
      <label for="aiGlobalModel" style="font-size:12px;font-weight:700;color:var(--dr-ink-sec);margin:0;">เลือกโมเดล Typhoon ที่ใช้งาน</label>
      <select id="aiGlobalModel" class="custom-select">
        @foreach($models as $modelId => $modelLabel)
          <option value="{{ $modelId }}" {{ $defaultModel === $modelId ? 'selected' : '' }}>{{ $modelLabel }}</option>
        @endforeach
      </select>
    </div>
  </div>

  <div class="dr-kpi-row">
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">คำสั่งซื้อค้างดำเนินการ</div>
        <div class="dr-kpi-value">{{ $snapshot['pending_orders_count'] }}</div>
        <div class="dr-kpi-sub">สถานะ 0–2</div>
      </div>
      <div class="dr-kpi-icon"><span class="material-symbols-outlined">shopping_bag</span></div>
    </div>
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">ใบเสนอราคารอตอบกลับ</div>
        <div class="dr-kpi-value" style="color:var(--dr-orange);">{{ $snapshot['pending_quotations_count'] }}</div>
        <div class="dr-kpi-sub">สถานะ 0 (รอดำเนินการ)</div>
      </div>
      <div class="dr-kpi-icon" style="background:var(--dr-orange-soft);color:var(--dr-orange);"><span class="material-symbols-outlined">request_quote</span></div>
    </div>
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">อะไหล่สต๊อกต่ำกว่า Min</div>
        <div class="dr-kpi-value" style="color:{{ count($snapshot['low_stock_items']) ? 'var(--dr-danger)' : 'var(--dr-emerald)' }};">{{ count($snapshot['low_stock_items']) }}</div>
        <div class="dr-kpi-sub">รายการต้องสั่งเติม</div>
      </div>
      <div class="dr-kpi-icon" style="background:var(--dr-danger-soft);color:var(--dr-danger);"><span class="material-symbols-outlined">inventory_2</span></div>
    </div>
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">งานวิศวกรรมติดปัญหา (Blocked)</div>
        <div class="dr-kpi-value">{{ count($snapshot['blocked_tasks']) }}</div>
        <div class="dr-kpi-sub">จาก {{ $snapshot['active_projects_count'] }} โปรเจกต์ที่เปิดอยู่</div>
      </div>
      <div class="dr-kpi-icon"><span class="material-symbols-outlined">engineering</span></div>
    </div>
  </div>

  <div class="dr-ai-tabs" role="tablist">
    <button type="button" class="dr-ai-tab is-active" data-ai-tab="tab-briefing">สรุปงานด่วนวันนี้ (Daily Briefing)</button>
    <button type="button" class="dr-ai-tab" data-ai-tab="tab-draft">ร่างตอบกลับ QT / PO (Automation)</button>
    <button type="button" class="dr-ai-tab" data-ai-tab="tab-copy">เขียนบทความ &amp; สเปค (TH/EN)</button>
    <button type="button" class="dr-ai-tab" data-ai-tab="tab-chat">แชทผู้ช่วยหลังบ้าน (Ops Copilot)</button>
  </div>

  {{-- TAB 1: DAILY BRIEFING --}}
  <section id="tab-briefing" class="dr-ai-panel is-active">
    <div class="dr-ai-grid-2">
      <div>
        <h2 style="margin:0 0 8px;font-size:17px;font-weight:800;">วิเคราะห์สถานการณ์และจัดลำดับความสำคัญวันนี้</h2>
        <p style="font-size:13.5px;color:var(--dr-ink-sec);margin:0 0 14px;">
          Typhoon จะอ่านตัวเลขภาพรวมจริงจากคำสั่งซื้อ ใบเสนอราคา อะไหล่ใกล้หมด และงานที่ติด Blocker แล้วสรุปเป็นแผนปฏิบัติการประจำวันให้ทันที
        </p>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">เน้นหัวข้อพิเศษ (ไม่บังคับ)</label>
          <input type="text" id="aiBriefingFocus" class="form-control" placeholder="เช่น เน้นเรื่องเตรียมอะไหล่ BOM หรือจัดลำดับส่งของวันนี้">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" id="aiRunBriefingBtn" class="dr-btn dr-btn-primary">
            <span class="material-symbols-outlined" style="font-size:17px;">bolt</span>
            <span>ให้ Typhoon วิเคราะห์สถานการณ์วันนี้</span>
          </button>
          <a href="/backend/dashboard" class="dr-btn">เปิด Dashboard</a>
        </div>
      </div>
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
          <strong style="font-size:13px;">ผลวิเคราะห์จาก Typhoon AI</strong>
          <button type="button" class="dr-btn dr-btn-sm" data-ai-copy="#aiBriefingOutput">คัดลอก</button>
        </div>
        <div id="aiBriefingOutput" class="dr-ai-output">กดปุ่ม "ให้ Typhoon วิเคราะห์สถานการณ์วันนี้" เพื่อเริ่มสรุปรายงาน...</div>
      </div>
    </div>
  </section>

  {{-- TAB 2: DRAFT QT / PO --}}
  <section id="tab-draft" class="dr-ai-panel">
    <div class="dr-ai-grid-2">
      <div>
        <h2 style="margin:0 0 8px;font-size:17px;font-weight:800;">ร่างข้อความตอบกลับใบเสนอราคา / คำสั่งซื้อ</h2>
        <p style="font-size:13.5px;color:var(--dr-ink-sec);margin:0 0 14px;">
          เลือกรายการที่ต้องการ แล้วให้ Typhoon ช่วยร่างหมายเหตุสำหรับแสดงบน <code class="dr-code">/purchase_history</code> หรือข้อความตอบกลับลูกค้า B2B
        </p>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">ประเภทเอกสาร</label>
          <select id="aiDraftRecordType" class="custom-select">
            <option value="quotation">ใบเสนอราคา (Quotation)</option>
            <option value="order">คำสั่งซื้อสินค้า (Purchase Order)</option>
          </select>
        </div>
        <div class="form-group" id="aiQuoteSelectGroup">
          <label style="font-size:12.5px;font-weight:700;">เลือกใบเสนอราคา</label>
          <select id="aiQuoteSelect" class="custom-select">
            <option value="">-- เลือกใบเสนอราคา --</option>
            @foreach($quotations as $q)
              <option value="{{ $q['id'] }}">{{ $q['label'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group" id="aiOrderSelectGroup" style="display:none;">
          <label style="font-size:12.5px;font-weight:700;">เลือกคำสั่งซื้อ</label>
          <select id="aiOrderSelect" class="custom-select">
            <option value="">-- เลือกคำสั่งซื้อ --</option>
            @foreach($orders as $o)
              <option value="{{ $o['id'] }}">{{ $o['label'] }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">โทนภาษา</label>
          <select id="aiDraftTone" class="custom-select">
            <option value="formal_b2b">ทางการ B2B</option>
            <option value="concise">สั้น กระชับ</option>
            <option value="follow_up">ติดตาม/แจ้งความคืบหน้า</option>
          </select>
        </div>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">รายละเอียดเพิ่มเติม</label>
          <input type="text" id="aiDraftInstruction" class="form-control" placeholder="เช่น แจ้งวันจัดส่งวันพรุ่งนี้เช้า หรือขอสเปคไฟ 380V เพิ่ม">
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" id="aiRunDraftBtn" class="dr-btn dr-btn-primary">
            <span class="material-symbols-outlined" style="font-size:17px;">bolt</span>
            <span>⚡ ร่างหมายเหตุด้วย Typhoon AI</span>
          </button>
          <a href="/backend/tracking-sync" class="dr-btn">เปิด Tracking Sync</a>
        </div>
      </div>
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
          <strong style="font-size:13px;">ข้อความที่ร่างแล้ว (พร้อมนำไปวางใน admin_note / อีเมล)</strong>
          <button type="button" class="dr-btn dr-btn-sm" data-ai-copy="#aiDraftOutput">คัดลอก</button>
        </div>
        <div id="aiDraftOutput" class="dr-ai-output">เลือกรายการหรือพิมพ์คำสั่ง แล้วกดปุ่ม "⚡ ร่างหมายเหตุด้วย Typhoon AI"...</div>
      </div>
    </div>
  </section>

  {{-- TAB 3: ARTICLE & PRODUCT COPYWRITER --}}
  <section id="tab-copy" class="dr-ai-panel">
    <div class="dr-ai-grid-2">
      <div>
        <h2 style="margin:0 0 8px;font-size:17px;font-weight:800;">ผู้ช่วยเขียนบทความเทคนิค &amp; สเปคสินค้า (TH / EN)</h2>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">รูปแบบงานเขียน</label>
          <select id="aiCopyMode" class="custom-select">
            <option value="bilingual_article">ร่างบทความเทคนิค 2 ภาษา (TH + EN)</option>
            <option value="product_spec">เรียบเรียงสเปคสินค้า B2B</option>
            <option value="translate_en">แปลและเรียบเรียงเป็นภาษาอังกฤษ</option>
          </select>
        </div>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">ดึงข้อมูลจากสินค้าในระบบ (ไม่บังคับ)</label>
          <select id="aiCopyProduct" class="custom-select">
            <option value="">-- ไม่เลือกสินค้า --</option>
            @foreach($products as $p)
              <option value="{{ $p['id'] }}">{{ $p['name'] }} {{ $p['model_name'] ? '(' . $p['model_name'] . ')' : '' }}</option>
            @endforeach
          </select>
        </div>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">หัวข้อ / คีย์เวิร์ด</label>
          <input type="text" id="aiCopyTopic" class="form-control" placeholder="เช่น วิธีเลือกปั๊มลม FujiMAC ให้เหมาะกับระบบบำบัดน้ำเสีย">
        </div>
        <div class="form-group">
          <label style="font-size:12.5px;font-weight:700;">ข้อความต้นทาง (สำหรับแปลหรือเรียบเรียงใหม่)</label>
          <textarea id="aiCopySource" class="form-control dr-no-ai" rows="3" placeholder="วางรายละเอียดสเปคหรือเนื้อหาดิบที่นี่..."></textarea>
        </div>
        <div style="display:flex;gap:8px;flex-wrap:wrap;">
          <button type="button" id="aiRunCopyBtn" class="dr-btn dr-btn-primary">
            <span class="material-symbols-outlined" style="font-size:17px;">edit_note</span>
            <span>สร้างเนื้อหาด้วย Typhoon AI</span>
          </button>
          <a href="/backend/add_article" class="dr-btn">ไปหน้าเพิ่มบทความ</a>
        </div>
      </div>
      <div>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
          <strong style="font-size:13px;">ผลลัพธ์จาก Typhoon AI</strong>
          <button type="button" class="dr-btn dr-btn-sm" data-ai-copy="#aiCopyOutput">คัดลอก</button>
        </div>
        <div id="aiCopyOutput" class="dr-ai-output">ระบุหัวข้อหรือเลือกสินค้า แล้วกด "สร้างเนื้อหาด้วย Typhoon AI"...</div>
      </div>
    </div>
  </section>

  {{-- TAB 4: OPS COPILOT CHAT --}}
  <section id="tab-chat" class="dr-ai-panel">
    <h2 style="margin:0 0 8px;font-size:17px;font-weight:800;">แชทผู้ช่วยปฏิบัติการหลังบ้าน (Typhoon Ops Copilot)</h2>
    <div class="dr-ai-prompt-chips">
      <button type="button" class="dr-ai-chip" data-ai-chat-preset="สรุปขั้นตอนแปลงใบเสนอราคา QT เป็น Project และจองอะไหล่ BOM">วิธีแปลง QT → Project &amp; จอง BOM</button>
      <button type="button" class="dr-ai-chip" data-ai-chat-preset="ความหมายของสถานะคำสั่งซื้อ 0-4 และวิธีตรวจ Mask PII บน Tracking Sync">สถานะ PO 0–4 &amp; Mask PII</button>
      <button type="button" class="dr-ai-chip" data-ai-chat-preset="สูตรคำนวณ KPI ทีมวิศวกรรมในหน้า DRD คิดยังไง">สูตรคำนวณ KPI ทีมวิศวกรรม</button>
    </div>
    <div id="aiChatLog" class="dr-ai-chat-log">
      <div class="dr-ai-msg is-assistant">สวัสดีครับ ผมคือ Typhoon Ops Copilot ประจำระบบหลังบ้าน DuckRiders ถามขั้นตอนการใช้งาน รหัสสถานะ หรือขอให้ช่วยร่างเอกสารได้เลยครับ</div>
    </div>
    <div class="dr-ai-composer-row">
      <div class="dr-ai-composer">
        <input type="text" id="aiChatInput" placeholder="พิมพ์คำถามเกี่ยวกับระบบหลังบ้าน..." autocomplete="off">
        <button type="button" id="aiChatSendBtn" class="dr-ai-send-circle" data-keep-icon="1" aria-label="ส่งข้อความ" title="ส่งข้อความ">
          <span class="material-symbols-outlined" style="font-size:19px;">arrow_upward</span>
        </button>
      </div>
      <button type="button" id="aiChatClearBtn" class="dr-btn" style="border-radius:9999px;height:44px;">ล้างแชท</button>
    </div>
  </section>
@endsection

{{-- สคริปต์ควบคุมแท็บเครื่องมือ Typhoon AI และเรียก API หลังบ้านด้วยโมเดลที่เลือก --}}
@push('scripts')
<script>
  (function () {
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    var globalModel = document.getElementById('aiGlobalModel');
    var chatHistory = [];

    function escHtml(s) {
      return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
      });
    }

    function formatInlineMarkdown(escapedLine) {
      var codeSlots = [];
      var text = escapedLine.replace(/`([^`\n]+)`/g, function (_, code) {
        var idx = codeSlots.length;
        codeSlots.push('<code class="dr-md-code">' + code + '</code>');
        return '\x00INL' + idx + '\x00';
      });

      text = text.replace(/\[([^\]]+)\]\(([^)\s]+)\)/g, function (_, label, url) {
        var safe = /^(https?:\/\/|\/backend\/)/i.test(url);
        if (!safe) return label;
        var isInternal = url.indexOf('/backend/') === 0;
        return '<a href="' + url + '"' + (isInternal ? '' : ' target="_blank" rel="noopener noreferrer"') + '>' + label + '</a>';
      });

      text = text.replace(/\*\*([^*\n]+)\*\*/g, '<strong>$1</strong>');
      text = text.replace(/__([^_\n]+)__/g, '<strong>$1</strong>');
      text = text.replace(/(^|[\s(])\*([^*\n]+)\*(?=[\s).,!?:;]|$)/g, '$1<em>$2</em>');

      return text.replace(/\x00INL(\d+)\x00/g, function (_, idx) {
        return codeSlots[Number(idx)] || '';
      });
    }

    function isTableSeparator(line) {
      return /^\s*\|?(\s*:?-+:?\s*\|)+\s*:?-+:?\s*\|?\s*$/.test(line);
    }

    function parseTableRow(line) {
      var trimmed = line.trim().replace(/^\|/, '').replace(/\|$/, '');
      return trimmed.split('|').map(function (c) { return c.trim(); });
    }

    function renderSafeMarkdown(rawText) {
      var normalized = String(rawText == null ? '' : rawText).replace(/\r\n?/g, '\n');
      var escaped = escHtml(normalized);

      var preSlots = [];
      escaped = escaped.replace(/```([a-zA-Z0-9_-]*)\n([\s\S]*?)```/g, function (_, lang, code) {
        var idx = preSlots.length;
        var cls = lang ? ' class="language-' + lang + '"' : '';
        preSlots.push('<pre class="dr-md-pre"><code' + cls + '>' + code.replace(/\n$/, '') + '</code></pre>');
        return '\n\x00PRE' + idx + '\x00\n';
      });

      var lines = escaped.split('\n');
      var out = [];
      var i = 0;

      while (i < lines.length) {
        var line = lines[i];
        var trimmed = line.trim();

        if (trimmed === '') {
          i += 1;
          continue;
        }

        var preMatch = /^\x00PRE(\d+)\x00$/.exec(trimmed);
        if (preMatch) {
          out.push(preSlots[Number(preMatch[1])] || '');
          i += 1;
          continue;
        }

        if (/^(-{3,}|\*{3,}|_{3,})$/.test(trimmed)) {
          out.push('<hr class="dr-md-hr">');
          i += 1;
          continue;
        }

        var headMatch = /^(#{1,4})\s+(.+)$/.exec(trimmed);
        if (headMatch) {
          var lvl = headMatch[1].length;
          out.push('<h' + lvl + '>' + formatInlineMarkdown(headMatch[2]) + '</h' + lvl + '>');
          i += 1;
          continue;
        }

        if (line.indexOf('|') > -1 && i + 1 < lines.length && isTableSeparator(lines[i + 1])) {
          var headers = parseTableRow(line);
          i += 2;
          var bodyRows = [];
          while (i < lines.length && lines[i].trim() !== '' && lines[i].indexOf('|') > -1) {
            bodyRows.push(parseTableRow(lines[i]));
            i += 1;
          }
          var tbl = '<div class="dr-md-table-wrap"><table class="dr-md-table"><thead><tr>' +
            headers.map(function (h) { return '<th>' + formatInlineMarkdown(h) + '</th>'; }).join('') +
            '</tr></thead><tbody>' +
            bodyRows.map(function (r) {
              return '<tr>' + headers.map(function (_, ci) {
                return '<td>' + formatInlineMarkdown(r[ci] || '') + '</td>';
              }).join('') + '</tr>';
            }).join('') +
            '</tbody></table></div>';
          out.push(tbl);
          continue;
        }

        if (/^&gt;\s?/.test(trimmed)) {
          var qLines = [];
          while (i < lines.length && /^&gt;\s?/.test(lines[i].trim())) {
            qLines.push(formatInlineMarkdown(lines[i].trim().replace(/^&gt;\s?/, '')));
            i += 1;
          }
          out.push('<blockquote class="dr-md-quote">' + qLines.join('<br>') + '</blockquote>');
          continue;
        }

        if (/^\s*[-*•]\s+/.test(line)) {
          var ulItems = [];
          while (i < lines.length && /^\s*[-*•]\s+/.test(lines[i])) {
            ulItems.push('<li>' + formatInlineMarkdown(lines[i].replace(/^\s*[-*•]\s+/, '')) + '</li>');
            i += 1;
          }
          out.push('<ul>' + ulItems.join('') + '</ul>');
          continue;
        }

        if (/^\s*\d+[.)]\s+/.test(line)) {
          var firstOlMatch = /^\s*(\d+)[.)]\s+/.exec(line);
          var startNum = firstOlMatch ? Number(firstOlMatch[1]) : 1;
          var olItems = [];
          while (i < lines.length && /^\s*\d+[.)]\s+/.test(lines[i])) {
            var liHtml = formatInlineMarkdown(lines[i].replace(/^\s*\d+[.)]\s+/, ''));
            i += 1;
            if (i < lines.length && /^\s+[-*•]\s+/.test(lines[i])) {
              var subItems = [];
              while (i < lines.length && /^\s+[-*•]\s+/.test(lines[i])) {
                subItems.push('<li>' + formatInlineMarkdown(lines[i].replace(/^\s+[-*•]\s+/, '')) + '</li>');
                i += 1;
              }
              liHtml += '<ul>' + subItems.join('') + '</ul>';
            }
            olItems.push('<li>' + liHtml + '</li>');
          }
          out.push('<ol' + (startNum > 1 ? (' start="' + startNum + '"') : '') + '>' + olItems.join('') + '</ol>');
          continue;
        }

        var pLines = [];
        while (
          i < lines.length &&
          lines[i].trim() !== '' &&
          !/^\x00PRE\d+\x00$/.test(lines[i].trim()) &&
          !/^(#{1,4})\s+/.test(lines[i].trim()) &&
          !/^(-{3,}|\*{3,}|_{3,})$/.test(lines[i].trim()) &&
          !/^&gt;\s?/.test(lines[i].trim()) &&
          !/^\s*[-*•]\s+/.test(lines[i]) &&
          !/^\s*\d+[.)]\s+/.test(lines[i])
        ) {
          pLines.push(formatInlineMarkdown(lines[i].trim()));
          i += 1;
        }
        if (pLines.length) {
          out.push('<p>' + pLines.join('<br>') + '</p>');
        }
      }

      return '<div class="dr-md">' + out.join('') + '</div>';
    }

    function setMarkdownOutput(el, markdownText) {
      if (!el) return;
      el.dataset.rawMarkdown = markdownText;
      el.classList.add('is-md');
      el.innerHTML = renderSafeMarkdown(markdownText);
    }

    function setPlainOutput(el, text) {
      if (!el) return;
      delete el.dataset.rawMarkdown;
      el.classList.remove('is-md');
      el.textContent = text;
    }

    function postTyphoon(endpoint, payload, buttonEl, loadingLabel) {
      var origHtml = buttonEl ? buttonEl.innerHTML : '';
      if (buttonEl) {
        buttonEl.disabled = true;
        if (!buttonEl.dataset.keepIcon) {
          buttonEl.textContent = loadingLabel || 'กำลังประมวลผล...';
        }
      }
      payload.model = globalModel ? globalModel.value : 'typhoon-v2.5-30b-a3b-instruct';

      return fetch(endpoint, {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfToken
        },
        body: JSON.stringify(payload)
      })
        .then(function (r) { return r.json().then(function (d) { return { ok: r.ok, data: d }; }); })
        .then(function (resp) {
          if (!resp.ok || !resp.data || !resp.data.ok) {
            throw new Error((resp.data && resp.data.message) || 'เรียกใช้งาน Typhoon AI ไม่สำเร็จ');
          }
          return resp.data;
        })
        .finally(function () {
          if (buttonEl) {
            buttonEl.disabled = false;
            buttonEl.innerHTML = origHtml;
          }
        });
    }

    // Tab switcher
    document.querySelectorAll('[data-ai-tab]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = btn.getAttribute('data-ai-tab');
        document.querySelectorAll('[data-ai-tab]').forEach(function (b) { b.classList.toggle('is-active', b === btn); });
        document.querySelectorAll('.dr-ai-panel').forEach(function (p) { p.classList.toggle('is-active', p.id === target); });
      });
    });

    // Copy buttons
    document.querySelectorAll('[data-ai-copy]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var target = document.querySelector(btn.getAttribute('data-ai-copy'));
        if (!target) return;
        var txt = target.dataset.rawMarkdown || target.textContent || '';
        if (navigator.clipboard && navigator.clipboard.writeText) {
          navigator.clipboard.writeText(txt);
        }
        var old = btn.textContent;
        btn.textContent = 'คัดลอกแล้ว ✓';
        setTimeout(function () { btn.textContent = old; }, 1400);
      });
    });

    // Tab 1: Daily Briefing
    document.getElementById('aiRunBriefingBtn').addEventListener('click', function () {
      var out = document.getElementById('aiBriefingOutput');
      var focus = document.getElementById('aiBriefingFocus').value;
      setPlainOutput(out, 'กำลังวิเคราะห์ข้อมูลระบบหลังบ้านด้วย Typhoon AI...');
      postTyphoon('/backend/ai-assistant/briefing', { focus: focus }, this, 'กำลังวิเคราะห์...')
        .then(function (res) { setMarkdownOutput(out, res.content); })
        .catch(function (err) { setPlainOutput(out, 'ผิดพลาด: ' + err.message); });
    });

    // Tab 2: Draft QT/PO
    var recTypeSel = document.getElementById('aiDraftRecordType');
    recTypeSel.addEventListener('change', function () {
      var isQuote = recTypeSel.value === 'quotation';
      document.getElementById('aiQuoteSelectGroup').style.display = isQuote ? '' : 'none';
      document.getElementById('aiOrderSelectGroup').style.display = isQuote ? 'none' : '';
    });

    document.getElementById('aiRunDraftBtn').addEventListener('click', function () {
      var out = document.getElementById('aiDraftOutput');
      var recType = recTypeSel.value;
      var recId = recType === 'quotation'
        ? document.getElementById('aiQuoteSelect').value
        : document.getElementById('aiOrderSelect').value;

      setPlainOutput(out, 'กำลังร่างข้อความด้วย Typhoon AI...');
      postTyphoon('/backend/ai-assistant/draft-note', {
        record_type: recType,
        record_id: recId ? Number(recId) : null,
        tone: document.getElementById('aiDraftTone').value,
        instruction: document.getElementById('aiDraftInstruction').value
      }, this, 'กำลังร่างข้อความ...')
        .then(function (res) { setMarkdownOutput(out, res.content); })
        .catch(function (err) { setPlainOutput(out, 'ผิดพลาด: ' + err.message); });
    });

    // Tab 3: Copywriter
    document.getElementById('aiRunCopyBtn').addEventListener('click', function () {
      var out = document.getElementById('aiCopyOutput');
      var pid = document.getElementById('aiCopyProduct').value;
      setPlainOutput(out, 'กำลังสร้างเนื้อหาด้วย Typhoon AI...');
      postTyphoon('/backend/ai-assistant/generate-copy', {
        copy_mode: document.getElementById('aiCopyMode').value,
        product_id: pid ? Number(pid) : null,
        topic: document.getElementById('aiCopyTopic').value,
        source_text: document.getElementById('aiCopySource').value
      }, this, 'กำลังสร้างเนื้อหา...')
        .then(function (res) { setMarkdownOutput(out, res.content); })
        .catch(function (err) { setPlainOutput(out, 'ผิดพลาด: ' + err.message); });
    });

    // Tab 4: Chat with Bubble Rise Motion
    var chatLog = document.getElementById('aiChatLog');
    var chatInput = document.getElementById('aiChatInput');
    var chatSendBtn = document.getElementById('aiChatSendBtn');
    var reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function syncSendButtonState() {
      if (!chatSendBtn || !chatInput) return;
      chatSendBtn.classList.toggle('is-ready', (chatInput.value || '').trim().length > 0);
    }

    function showTypingIndicator() {
      removeTypingIndicator();
      var el = document.createElement('div');
      el.id = 'aiChatTyping';
      el.className = 'dr-ai-typing dr-ai-msg-enter';
      el.setAttribute('aria-label', 'Typhoon กำลังพิมพ์คำตอบ');
      el.innerHTML = '<span></span><span></span><span></span>';
      chatLog.appendChild(el);
      chatLog.scrollTop = chatLog.scrollHeight;
    }

    function removeTypingIndicator() {
      var existing = document.getElementById('aiChatTyping');
      if (existing && existing.parentNode) {
        existing.parentNode.removeChild(existing);
      }
    }

    function appendUserBubbleWithRise(text, fromRect) {
      var group = document.createElement('div');
      group.className = 'dr-ai-msg-group is-user';

      var bubble = document.createElement('div');
      bubble.className = 'dr-ai-msg is-user';
      bubble.textContent = text;

      var statusEl = document.createElement('span');
      statusEl.className = 'dr-ai-msg-status';
      statusEl.textContent = 'กำลังส่ง...';

      group.appendChild(bubble);
      group.appendChild(statusEl);

      var canAnimate = Boolean(!reducedMotion && fromRect && fromRect.width > 0);
      if (canAnimate) {
        bubble.style.opacity = '0';
      }

      chatLog.appendChild(group);
      chatLog.scrollTop = chatLog.scrollHeight;

      if (!canAnimate) {
        statusEl.classList.add('is-visible');
        return statusEl;
      }

      var toRect = bubble.getBoundingClientRect();
      var fly = document.createElement('div');
      fly.className = 'dr-ai-rising-pill';
      fly.textContent = text;
      fly.style.left = Math.round(fromRect.left + 12) + 'px';
      fly.style.top = Math.round(fromRect.top) + 'px';
      fly.style.width = Math.round(Math.min(fromRect.width - 24, Math.max(toRect.width, 80))) + 'px';
      document.body.appendChild(fly);

      fly.getBoundingClientRect();

      requestAnimationFrame(function () {
        fly.style.left = Math.round(toRect.left) + 'px';
        fly.style.top = Math.round(toRect.top) + 'px';
        fly.style.width = Math.round(toRect.width) + 'px';
      });

      setTimeout(function () {
        if (fly.parentNode) fly.parentNode.removeChild(fly);
        bubble.style.opacity = '1';
        statusEl.classList.add('is-visible');
      }, 330);

      return statusEl;
    }

    function appendAssistantBubble(text) {
      removeTypingIndicator();
      var div = document.createElement('div');
      div.className = 'dr-ai-msg is-assistant is-md dr-ai-msg-enter';
      div.innerHTML = renderSafeMarkdown(text);
      chatLog.appendChild(div);
      chatLog.scrollTop = chatLog.scrollHeight;
    }

    function sendChatMessage() {
      var msg = (chatInput.value || '').trim();
      if (!msg) return;
      var fromRect = chatInput.getBoundingClientRect();
      var statusEl = appendUserBubbleWithRise(msg, fromRect);
      chatInput.value = '';
      syncSendButtonState();

      setTimeout(function () {
        showTypingIndicator();
      }, reducedMotion ? 0 : 220);

      postTyphoon('/backend/ai-assistant/chat', {
        message: msg,
        history: chatHistory.slice(-10)
      }, chatSendBtn)
        .then(function (res) {
          if (statusEl) statusEl.textContent = 'ส่งแล้ว';
          chatHistory.push({ role: 'user', content: msg });
          chatHistory.push({ role: 'assistant', content: res.content });
          if (chatHistory.length > 10) chatHistory = chatHistory.slice(-10);
          appendAssistantBubble(res.content);
        })
        .catch(function (err) {
          if (statusEl) statusEl.textContent = 'ส่งไม่สำเร็จ';
          appendAssistantBubble('ผิดพลาด: ' + err.message);
        });
    }

    chatInput.addEventListener('input', syncSendButtonState);
    chatSendBtn.addEventListener('click', sendChatMessage);
    chatInput.addEventListener('keydown', function (e) {
      if (e.key === 'Enter') {
        e.preventDefault();
        sendChatMessage();
      }
    });
    document.getElementById('aiChatClearBtn').addEventListener('click', function () {
      chatHistory = [];
      removeTypingIndicator();
      chatLog.innerHTML = '<div class="dr-ai-msg is-assistant dr-ai-msg-enter">เริ่มบทสนทนาใหม่แล้วครับ สอบถามเรื่องระบบหลังบ้านได้เลย</div>';
    });
    document.querySelectorAll('[data-ai-chat-preset]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        chatInput.value = btn.getAttribute('data-ai-chat-preset') || '';
        syncSendButtonState();
        sendChatMessage();
      });
    });
    syncSendButtonState();
  })();
</script>
@endpush
