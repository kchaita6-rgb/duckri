{{--
  ไฟล์: resources/views/backend/purchaseorder/tracking_sync.blade.php
  หน้าที่: หน้าซิงก์สถานะคำสั่งซื้อ (PO/OR) และใบเสนอราคา (QT) พร้อมจำลองการแสดงผลที่ลูกค้าเห็นบน /purchase_history แบบเรียลไทม์ (สลับโหมดเจ้าของ/ผู้เยี่ยมชม Mask PII ได้)
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.purchaseorder._tabs, frontend.partials.tracking_status_card
  Route ที่เกี่ยวข้อง: GET /backend/tracking-sync, POST /backend/purchaseorder_update, POST /backend/update_quotation
  ตัวแปรที่รับเข้ามา: $code, $previewMode, $recentOrders, $recentQuotes, $activeRecord, $orderStatuses, $quoteStatuses
--}}
@extends('backend.layouts.dashboard')

@section('title', 'ซิงก์สถานะคำสั่งซื้อ & ใบเสนอราคา (/purchase_history) — DuckRiders')

@section('content')
  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">ซิงก์สถานะคำสั่งซื้อ &amp; ใบเสนอราคา (/purchase_history)</h1>
      <p class="dr-page-sub">อัปเดตสถานะ เลขพัสดุ และหมายเหตุจาก /backend พร้อมจำลองผลลัพธ์ที่ลูกค้าเห็นแบบเรียลไทม์</p>
    </div>
    <div class="dr-head-actions">
      <a href="/purchase_history{{ $code ? '?code=' . urlencode($code) : '' }}" target="_blank" class="dr-btn dr-btn-primary">
        <span class="material-symbols-outlined" style="font-size:17px;">open_in_new</span>
        <span>เปิดหน้า /purchase_history จริง</span>
      </a>
    </div>
  </div>

  @include('backend.purchaseorder._tabs')

  @if(session('red_status'))
    <div class="alert alert-success" style="border-radius:10px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif
  @if(session('red_fail'))
    <div class="alert alert-danger" style="border-radius:10px;">
      <strong>ผิดพลาด:</strong> {{ session('red_fail') }}
    </div>
  @endif

  {{-- Lookup Bar --}}
  <div class="card" style="padding:16px 18px;margin-bottom:18px;">
    <form method="GET" action="/backend/tracking-sync" style="display:flex;gap:10px;flex-wrap:wrap;align-items:center;">
      <input type="hidden" name="preview" value="{{ $previewMode }}">
      <div style="flex:1;min-width:260px;position:relative;">
        <span class="material-symbols-outlined" style="position:absolute;left:11px;top:50%;transform:translateY(-50%);font-size:18px;color:var(--dr-ink-muted);">search</span>
        <input
          type="text"
          name="code"
          value="{{ $code }}"
          class="form-control font-mono-code"
          style="padding-left:36px;"
          placeholder="ค้นหาด้วย QT-0000X, PO-0000X, OR-0000X หรือเลขพัสดุ..."
        >
      </div>
      <button type="submit" class="dr-btn dr-btn-primary">ค้นหาสถานะ</button>
    </form>

    @if(($recentOrders && $recentOrders->count()) || ($recentQuotes && $recentQuotes->count()))
      <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;margin-top:12px;">
        <span style="font-size:12px;font-weight:600;color:var(--dr-ink-muted);">รายการล่าสุด:</span>
        @foreach($recentOrders as $ro)
          @php $roCode = \App\Services\OrderTrackingService::formatOrderCode($ro); @endphp
          <a href="/backend/tracking-sync?code={{ urlencode($roCode) }}&preview={{ $previewMode }}"
             class="dr-pill {{ strtoupper($code) === strtoupper($roCode) ? 'dr-pill-success' : 'dr-pill-neutral' }} font-mono-code"
             style="text-decoration:none;">
            {{ $roCode }}
          </a>
        @endforeach
        @foreach($recentQuotes as $rq)
          @php $rqCode = \App\Services\OrderTrackingService::formatQuotationCode($rq); @endphp
          <a href="/backend/tracking-sync?code={{ urlencode($rqCode) }}&preview={{ $previewMode }}"
             class="dr-pill {{ strtoupper($code) === strtoupper($rqCode) ? 'dr-pill-warn' : 'dr-pill-neutral' }} font-mono-code"
             style="text-decoration:none;">
            {{ $rqCode }}
          </a>
        @endforeach
      </div>
    @endif
  </div>

  @if($activeRecord)
    <div class="row">
      {{-- Left Column: Live Backend Update Form --}}
      <div class="col-lg-5 mb-3">
        <div class="card" style="padding:18px 20px;">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;margin-bottom:14px;">
            <div>
              <h2 style="margin:0;font-size:16px;font-weight:800;color:var(--dr-ink);">อัปเดตสถานะจาก /backend</h2>
              <small class="font-mono-code" style="color:var(--dr-emerald);font-weight:700;">{{ $activeRecord['code'] }}</small>
            </div>
            <span class="dr-pill dr-pill-success">LIVE SYNC</span>
          </div>

          {{-- ฟอร์มอัปเดตคำสั่งซื้อหรือใบเสนอราคา (แยกตาม record_type) โดยใช้ Typhoon AI Drawer ช่วยร่าง admin_note ได้ --}}
          @if($activeRecord['record_type'] === 'order')
            <form method="POST" action="/backend/purchaseorder_update">
              @csrf
              <input type="hidden" name="id" value="{{ $activeRecord['id'] }}">
              <input type="hidden" name="redirect_to" value="tracking-sync">

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">รหัสอ้างอิงเอกสาร (PO / OR)</label>
                <input type="text" name="order_number" value="{{ $activeRecord['code'] }}" class="form-control font-mono-code">
              </div>

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">สถานะคำสั่งซื้อ (0–4)</label>
                <select name="status" class="custom-select">
                  @foreach($orderStatuses as $k => $meta)
                    <option value="{{ $k }}" {{ (int) $activeRecord['status'] === (int) $k ? 'selected' : '' }}>
                      {{ $k }}: {{ $meta['label'] }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">เลขพัสดุ (Tracking Number)</label>
                <input type="text" name="tracking_number" value="{{ $activeRecord['tracking_number'] }}" class="form-control font-mono-code" placeholder="เช่น TH-KEX-884120">
              </div>

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">หมายเหตุถึงลูกค้า (แสดงบน /purchase_history)</label>
                <textarea name="admin_note" rows="3" class="form-control" data-ai-record-type="order" data-ai-record-id="{{ $activeRecord['id'] }}" placeholder="ระบุรายละเอียดการจัดส่งหรือคำแนะนำถึงลูกค้า...">{{ $activeRecord['admin_note'] }}</textarea>
              </div>

              <button type="submit" class="dr-btn dr-btn-primary" style="width:100%;">
                <span class="material-symbols-outlined" style="font-size:17px;">sync</span>
                <span>บันทึกและซิงก์สถานะ</span>
              </button>
            </form>
          @else
            <form method="POST" action="/backend/update_quotation">
              @csrf
              <input type="hidden" name="id" value="{{ $activeRecord['id'] }}">
              <input type="hidden" name="redirect_to" value="tracking-sync">

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">รหัสอ้างอิงใบเสนอราคา (QT)</label>
                <input type="text" name="quote_number" value="{{ $activeRecord['code'] }}" class="form-control font-mono-code">
              </div>

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">สถานะใบเสนอราคา (0–2)</label>
                <select name="status" class="custom-select">
                  @foreach($quoteStatuses as $k => $meta)
                    <option value="{{ $k }}" {{ (int) $activeRecord['status'] === (int) $k ? 'selected' : '' }}>
                      {{ $k }}: {{ $meta['label'] }}
                    </option>
                  @endforeach
                </select>
              </div>

              <div class="form-group">
                <label style="font-size:12.5px;font-weight:700;">หมายเหตุถึงลูกค้า (แสดงบน /purchase_history)</label>
                <textarea name="admin_note" rows="3" class="form-control" data-ai-record-type="quotation" data-ai-record-id="{{ $activeRecord['id'] }}" placeholder="เช่น ส่งใบเสนอราคาทางอีเมลเรียบร้อยแล้ว...">{{ $activeRecord['admin_note'] }}</textarea>
              </div>

              <button type="submit" class="dr-btn dr-btn-primary" style="width:100%;">
                <span class="material-symbols-outlined" style="font-size:17px;">sync</span>
                <span>บันทึกและซิงก์สถานะ</span>
              </button>
            </form>
          @endif
        </div>
      </div>

      {{-- Right Column: Live tracking_status_card Preview --}}
      <div class="col-lg-7 mb-3">
        <div class="card" style="padding:18px 20px;">
          <div style="display:flex;align-items:center;justify-content:space-between;gap:10px;flex-wrap:wrap;margin-bottom:14px;">
            <div>
              <h2 style="margin:0;font-size:16px;font-weight:800;color:var(--dr-ink);">ตัวอย่างการแสดงผลบนหน้า /purchase_history</h2>
              <small style="color:var(--dr-ink-muted);">Component จริง: <code>tracking_status_card.blade.php</code></small>
            </div>
            <div class="dr-subtabs" style="margin-bottom:0;">
              <a href="/backend/tracking-sync?code={{ urlencode($code) }}&preview=owner"
                 class="dr-subtab {{ $previewMode === 'owner' ? 'is-active' : '' }}">
                เจ้าของรายการ (ล็อกอิน)
              </a>
              <a href="/backend/tracking-sync?code={{ urlencode($code) }}&preview=guest"
                 class="dr-subtab {{ $previewMode === 'guest' ? 'is-active' : '' }}">
                ผู้เยี่ยมชม (Mask PII)
              </a>
            </div>
          </div>

          <div style="background:var(--dr-canvas);border:1px dashed var(--dr-border-strong);border-radius:12px;padding:16px;">
            @include('frontend.partials.tracking_status_card', ['item' => $activeRecord])
          </div>
        </div>
      </div>
    </div>
  @else
    <div class="card" style="padding:36px;text-align:center;">
      <p style="margin:0;font-weight:700;color:var(--dr-ink);">ไม่พบคำสั่งซื้อหรือใบเสนอราคาที่ตรงกับรหัส "{{ $code }}"</p>
      <p style="margin:6px 0 0;color:var(--dr-ink-muted);font-size:13px;">ลองค้นหาด้วยรหัสเช่น PO-00001, OR-00001, QT-00001 หรือเลือกจากรายการล่าสุดด้านบน</p>
    </div>
  @endif
@endsection
