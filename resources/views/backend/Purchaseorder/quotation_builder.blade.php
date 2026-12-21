{{--
  ไฟล์: resources/views/backend/purchaseorder/quotation_builder.blade.php
  หน้าที่: หน้าเครื่องมือออกแบบและออกใบเสนอราคาแบบ Canvas A4 (Drag & Drop Objects, ตารางสินค้า & VAT 7%, Undo/Redo, บันทึกร่าง, Export .PDF/.DOCX และส่งอีเมลพร้อมไฟล์แนบให้ลูกค้าทันที)
  Layout: backend.layouts.dashboard
  ไลบรารีที่ใช้ (CDN): html2canvas, jsPDF, docx.js และ SweetAlert2 (local)
  ตัวแปรที่รับเข้ามา: $item, $linkedOrderId, $initialPayload (เตรียมในส่วนเริ่มต้นด้านล่าง)
  หมายเหตุ: อีเมลที่ส่งจะใช้เทมเพลต backend/mail_template/quotation_sent.blade.php
--}}
@extends('backend.layouts.dashboard')
@section('content')

<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600;700&family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">

{{-- สไตล์ CSS สำหรับพื้นที่ทำงาน Quotation Builder 3 คอลัมน์ และกระดาษ A4 Canvas --}}
<style>
  .qb-shell {
    display: flex;
    flex-direction: column;
    gap: 12px;
    padding-bottom: 24px;
  }
  .qb-topbar {
    background: #ffffff;
    border: 1px solid #d1dbd3;
    border-radius: 12px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 10px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .qb-topbar-left, .qb-topbar-right {
    display: flex;
    align-items: center;
    gap: 8px;
    flex-wrap: wrap;
  }
  .qb-qt-badge {
    font-family: 'Source Code Pro', monospace;
    font-weight: 700;
    font-size: 14px;
    background: #eaf4ee;
    color: #005f2e;
    padding: 5px 12px;
    border-radius: 8px;
    border: 1px solid #bbf7d0;
  }
  .qb-workspace {
    display: grid;
    grid-template-columns: 230px minmax(0, 1fr) 290px;
    gap: 14px;
    align-items: start;
  }
  @media (max-width: 1280px) {
    .qb-workspace {
      grid-template-columns: 200px minmax(0, 1fr) 260px;
    }
  }
  @media (max-width: 992px) {
    .qb-workspace {
      grid-template-columns: 1fr;
    }
  }
  .qb-panel {
    background: #ffffff;
    border: 1px solid #d1dbd3;
    border-radius: 12px;
    padding: 14px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
  }
  .qb-panel-title {
    font-size: 13px;
    font-weight: 700;
    color: #0f172a;
    text-transform: uppercase;
    letter-spacing: 0.04em;
    margin-bottom: 10px;
    padding-bottom: 8px;
    border-bottom: 1px solid #e2e8f0;
  }
  .qb-tool-btn {
    width: 100%;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 9px 11px;
    margin-bottom: 7px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #1e293b;
    cursor: pointer;
    text-align: left;
    transition: all 0.15s ease;
  }
  .qb-tool-btn:hover {
    background: #eaf4ee;
    border-color: #0d9444;
    color: #005f2e;
  }
  .qb-canvas-viewport {
    background: #e2e8f0;
    border: 1px solid #cbd5e1;
    border-radius: 12px;
    padding: 24px;
    overflow: auto;
    min-height: 760px;
    display: flex;
    justify-content: center;
    align-items: flex-start;
  }
  .qb-page-wrap {
    transform-origin: top center;
    transition: transform 0.15s ease;
  }
  .qb-a4-canvas {
    position: relative;
    width: 794px;
    height: 1123px;
    background: #ffffff;
    box-shadow: 0 12px 32px rgba(15, 23, 42, 0.18);
    overflow: hidden;
    font-family: 'Sarabun', 'Prompt', sans-serif;
    user-select: none;
  }
  .qb-a4-canvas.show-grid {
    background-image:
      linear-gradient(to right, rgba(148, 163, 184, 0.15) 1px, transparent 1px),
      linear-gradient(to bottom, rgba(148, 163, 184, 0.15) 1px, transparent 1px);
    background-size: 20px 20px;
  }
  .qb-obj {
    position: absolute;
    box-sizing: border-box;
    cursor: move;
    border: 1px dashed transparent;
    transition: border-color 0.1s ease;
  }
  .qb-obj:hover {
    border-color: rgba(13, 148, 68, 0.55);
  }
  .qb-obj.is-selected {
    border: 1.5px solid #0d9444 !important;
    outline: 2px solid rgba(13, 148, 68, 0.18);
  }
  .qb-obj.is-editing {
    cursor: text;
    user-select: text;
  }
  .qb-obj-inner {
    width: 100%;
    height: 100%;
    overflow: hidden;
    word-break: break-word;
  }
  .qb-resize-handle {
    display: none;
    position: absolute;
    width: 10px;
    height: 10px;
    background: #ffffff;
    border: 2px solid #0d9444;
    border-radius: 2px;
    z-index: 9999;
  }
  .qb-obj.is-selected > .qb-resize-handle {
    display: block;
  }
  .qb-rh-nw { top: -5px; left: -5px; cursor: nwse-resize; }
  .qb-rh-ne { top: -5px; right: -5px; cursor: nesw-resize; }
  .qb-rh-sw { bottom: -5px; left: -5px; cursor: nesw-resize; }
  .qb-rh-se { bottom: -5px; right: -5px; cursor: nwse-resize; }
  .qb-rh-e  { top: 50%; right: -5px; transform: translateY(-50%); cursor: ew-resize; }
  .qb-rh-s  { bottom: -5px; left: 50%; transform: translateX(-50%); cursor: ns-resize; }

  .qb-exporting .qb-obj,
  .qb-exporting .qb-obj.is-selected {
    border-color: transparent !important;
    outline: none !important;
  }
  .qb-exporting .qb-resize-handle,
  .qb-exporting .qb-table-edit-controls {
    display: none !important;
  }
  .qb-a4-canvas.qb-exporting {
    background-image: none !important;
    box-shadow: none !important;
  }

  .qb-prop-group {
    margin-bottom: 12px;
  }
  .qb-prop-label {
    font-size: 11.5px;
    font-weight: 700;
    color: #475569;
    margin-bottom: 4px;
    display: block;
  }
  .qb-prop-grid-2 {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 6px;
  }
  .qb-qtable {
    width: 100%;
    border-collapse: collapse;
    font-size: 12px;
  }
  .qb-qtable th {
    background: #005f2e;
    color: #ffffff;
    padding: 6px 8px;
    text-align: left;
    font-weight: 600;
    border: 1px solid #004d25;
  }
  .qb-qtable td {
    padding: 5px 7px;
    border: 1px solid #cbd5e1;
    vertical-align: top;
  }
  .qb-qtable-input {
    width: 100%;
    border: none;
    background: transparent;
    font-family: inherit;
    font-size: inherit;
    color: inherit;
    padding: 0;
    outline: none;
  }
  .qb-qtable-input:focus {
    background: #f0fdf4;
  }
  .qb-discount-wrap {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 3px;
  }
  .qb-discount-wrap .qb-qtable-input {
    min-width: 0;
    flex: 1 1 auto;
  }
  .qb-discount-unit {
    flex: 0 0 auto;
    border: 1px solid #cbd5e1;
    background: #f1f5f9;
    color: #0f172a;
    border-radius: 4px;
    font-size: 10.5px;
    font-weight: 700;
    line-height: 1.1;
    padding: 2px 5px;
    cursor: pointer;
    user-select: none;
  }
  .qb-discount-unit:hover {
    background: #eaf4ee;
    border-color: #0d9444;
    color: #005f2e;
  }
  .qb-discount-unit.is-percent {
    background: #ecfdf5;
    border-color: #86efac;
    color: #047857;
  }
  .qb-exporting .qb-discount-unit {
    border-color: transparent !important;
    background: transparent !important;
    color: #475569 !important;
    padding: 0 0 0 2px !important;
  }
</style>

@php
  $safeItems = [];
  if (!empty($quote_items)) {
      foreach ($quote_items as $idx => $qi) {
          if (is_array($qi)) {
              $safeItems[] = [
                  'name' => $qi['name'] ?? ('สินค้า #' . ($idx + 1)),
                  'detail' => trim(($qi['brand'] ?? '') . (!empty($qi['type']) ? ' / ' . $qi['type'] : '')),
                  'qty' => (int) ($qi['amount'] ?? 1),
                  'unit_price' => (float) ($qi['price'] ?? 0),
                  'discount' => 0,
                  'discount_type' => 'amount',
              ];
          }
      }
  } elseif (!empty($item->solution_name)) {
      $safeItems[] = [
          'name' => $item->solution_name,
          'detail' => 'Engineering Solution',
          'qty' => 1,
          'unit_price' => 0,
          'discount' => 0,
          'discount_type' => 'amount',
      ];
  } else {
      $safeItems[] = [
          'name' => 'รายการสินค้า / บริการ',
          'detail' => '',
          'qty' => 1,
          'unit_price' => 0,
          'discount' => 0,
          'discount_type' => 'amount',
      ];
  }

  $initialPayload = [
      'id' => $item->id,
      'qtCode' => $qtCode,
      'customerName' => $item->name ?? '',
      'company' => $item->company ?? '',
      'email' => $item->email ?? '',
      'phone' => $item->phone ?? '',
      'detail' => $item->detail ?? '',
      'adminNote' => $item->admin_note ?? '',
      'createdAt' => (string) $item->created_at,
      'items' => $safeItems,
      'savedCanvasJson' => $item->canvas_json ?? '',
      'pdfPath' => $item->pdf_path ?? '',
      'isRegisteredMember' => ((int) $item->user_id > 0),
  ];
@endphp

{{-- โครงสร้างหลักของ Quotation Builder: Top Action Bar + Workspace 3 คอลัมน์ (Palette / A4 Canvas / Properties) --}}
<div class="qb-shell">
  <!-- Top Action Bar -->
  <div class="qb-topbar">
    <div class="qb-topbar-left">
      <a href="/backend/list_quotation" class="btn btn-outline-secondary btn-sm">
        <i class="fa-solid fa-arrow-left mr-1"></i> กลับหน้ารายการ
      </a>
      <a href="/backend/view_quatation/{{ $item->id }}" class="btn btn-outline-primary btn-sm">
        <i class="fa-solid fa-circle-info mr-1"></i> ดูรายละเอียด
      </a>
      @if(!empty($linkedOrderId))
      <a href="/backend/purchaseorder_view/{{ $linkedOrderId }}" class="btn btn-outline-info btn-sm">
        <i class="fa-solid fa-receipt mr-1"></i> ดูใบออเดอร์
      </a>
      @endif
      <span class="qb-qt-badge">{{ $qtCode }}</span>
      <span class="text-muted small">ลูกค้า: <strong>{{ $item->name }}</strong> ({{ $item->email }})</span>
    </div>

    <div class="qb-topbar-right">
      <button type="button" class="btn btn-light btn-sm border" id="qbUndoBtn" title="ย้อนกลับ (Undo)">
        <i class="fa-solid fa-rotate-left"></i>
      </button>
      <button type="button" class="btn btn-light btn-sm border" id="qbRedoBtn" title="ทำซ้ำ (Redo)">
        <i class="fa-solid fa-rotate-right"></i>
      </button>
      <select id="qbZoomSelect" class="form-control form-control-sm" style="width: 88px;">
        <option value="0.65">65%</option>
        <option value="0.8" selected>80%</option>
        <option value="1">100%</option>
        <option value="1.15">115%</option>
      </select>
      <button type="button" class="btn btn-light btn-sm border active" id="qbGridBtn" title="เปิด/ปิด เส้นกริด">
        <i class="fa-solid fa-border-all mr-1"></i> Grid
      </button>
      <button type="button" class="btn btn-secondary btn-sm" id="qbSaveDraftBtn">
        <i class="fa-solid fa-floppy-disk mr-1"></i> บันทึกร่าง
      </button>
      <button type="button" class="btn btn-info btn-sm" id="qbExportDocxBtn">
        <i class="fa-solid fa-file-word mr-1"></i> Export .DOCX
      </button>
      <button type="button" class="btn btn-danger btn-sm" id="qbExportPdfBtn">
        <i class="fa-solid fa-file-pdf mr-1"></i> Export .PDF
      </button>
      <button type="button" class="btn btn-success btn-sm font-weight-bold" id="qbSendCustomerBtn">
        <i class="fa-solid fa-paper-plane mr-1"></i> ส่งให้ลูกค้าทันที
      </button>
    </div>
  </div>

  <!-- 3-Column Canvas Workspace -->
  <div class="qb-workspace">
    <!-- Left Palette -->
    <div class="qb-panel">
      <div class="qb-panel-title"><i class="fa-solid fa-shapes mr-1 text-success"></i> เพิ่ม Object ลง Canvas</div>
      <button type="button" class="qb-tool-btn" data-add-obj="heading">
        <i class="fa-solid fa-heading text-primary"></i> หัวข้อ / Title
      </button>
      <button type="button" class="qb-tool-btn" data-add-obj="text">
        <i class="fa-solid fa-font text-dark"></i> กล่องข้อความ (Text Box)
      </button>
      <button type="button" class="qb-tool-btn" data-add-obj="table">
        <i class="fa-solid fa-table text-success"></i> ตารางรายการสินค้า &amp; VAT
      </button>
      <button type="button" class="qb-tool-btn" data-add-obj="customer">
        <i class="fa-solid fa-address-card text-info"></i> ข้อมูลลูกค้า
      </button>
      <button type="button" class="qb-tool-btn" data-add-obj="header">
        <i class="fa-solid fa-building text-success"></i> หัวเอกสารบริษัท (DuckRiders)
      </button>
      <button type="button" class="qb-tool-btn" id="qbAddImageBtn">
        <i class="fa-solid fa-image text-warning"></i> รูปภาพ / ตราประทับ / ลายเซ็น
      </button>
      <input type="file" id="qbImageFileInput" accept="image/*" style="display:none;">
      <button type="button" class="qb-tool-btn" data-add-obj="line">
        <i class="fa-solid fa-minus text-secondary"></i> เส้นคั่น (Divider)
      </button>
      <button type="button" class="qb-tool-btn" data-add-obj="box">
        <i class="fa-regular fa-square text-secondary"></i> กล่องสี่เหลี่ยม (Shape)
      </button>

      <hr>
      <div class="qb-prop-group">
        <label class="qb-prop-label">หมายเหตุถึงลูกค้า (ส่งพร้อมอีเมล)</label>
        <textarea id="qbAdminNote" class="form-control form-control-sm" rows="2" placeholder="เช่น ยืนยันราคาภายใน 15 วัน">{{ $item->admin_note ?? '' }}</textarea>
      </div>
      <button type="button" class="btn btn-outline-danger btn-sm btn-block" id="qbResetTemplateBtn">
        <i class="fa-solid fa-arrows-rotate mr-1"></i> รีเซ็ตเป็นเทมเพลตเริ่มต้น
      </button>
    </div>

    <!-- Center A4 Canvas -->
    <div class="qb-canvas-viewport" id="qbCanvasViewport">
      <div class="qb-page-wrap" id="qbPageWrap" style="transform: scale(0.8);">
        <div class="qb-a4-canvas show-grid" id="qbCanvas"></div>
      </div>
    </div>

    <!-- Right Properties Inspector -->
    <div class="qb-panel" id="qbInspectorPanel">
      <div class="qb-panel-title"><i class="fa-solid fa-sliders mr-1 text-success"></i> คุณสมบัติ Object</div>
      <div id="qbNoSelection" class="text-muted small py-3 text-center">
        คลิกเลือก Object บนกระดาษ A4 เพื่อปรับขนาด ตำแหน่ง สี และฟอนต์<br><br>
        <span class="badge badge-light border">ดับเบิลคลิกที่ข้อความเพื่อแก้ไขได้ทันที</span>
      </div>

      <div id="qbSelectionProps" style="display:none;">
        <div class="qb-prop-group qb-prop-grid-2">
          <div>
            <label class="qb-prop-label">X (px)</label>
            <input type="number" class="form-control form-control-sm" id="propX">
          </div>
          <div>
            <label class="qb-prop-label">Y (px)</label>
            <input type="number" class="form-control form-control-sm" id="propY">
          </div>
          <div>
            <label class="qb-prop-label">กว้าง (W)</label>
            <input type="number" class="form-control form-control-sm" id="propW">
          </div>
          <div>
            <label class="qb-prop-label">สูง (H)</label>
            <input type="number" class="form-control form-control-sm" id="propH">
          </div>
        </div>

        <div id="qbTextProps">
          <div class="qb-prop-group">
            <label class="qb-prop-label">ฟอนต์ (Font)</label>
            <select class="form-control form-control-sm" id="propFont">
              <option value="'Sarabun', sans-serif">Sarabun (เอกสารราชการ/ธุรกิจ)</option>
              <option value="'Prompt', sans-serif">Prompt (โมเดิร์น)</option>
              <option value="Tahoma, sans-serif">Tahoma</option>
              <option value="Arial, sans-serif">Arial</option>
            </select>
          </div>

          <div class="qb-prop-group qb-prop-grid-2">
            <div>
              <label class="qb-prop-label">ขนาดตัวอักษร</label>
              <input type="number" class="form-control form-control-sm" id="propFontSize" min="8" max="72">
            </div>
            <div>
              <label class="qb-prop-label">สีข้อความ</label>
              <input type="color" class="form-control form-control-sm" id="propColor" style="padding:2px;">
            </div>
          </div>

          <div class="qb-prop-group d-flex" style="gap:4px;">
            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" id="propBoldBtn" title="ตัวหนา"><b>B</b></button>
            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" id="propItalicBtn" title="ตัวเอียง"><i>I</i></button>
            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-align="left" title="ชิดซ้าย"><i class="fa-solid fa-align-left"></i></button>
            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-align="center" title="กึ่งกลาง"><i class="fa-solid fa-align-center"></i></button>
            <button type="button" class="btn btn-outline-secondary btn-sm flex-fill" data-align="right" title="ชิดขวา"><i class="fa-solid fa-align-right"></i></button>
          </div>
        </div>

        <div class="qb-prop-group qb-prop-grid-2">
          <div>
            <label class="qb-prop-label">สีพื้นหลัง</label>
            <input type="color" class="form-control form-control-sm" id="propBg" style="padding:2px;">
          </div>
          <div>
            <label class="qb-prop-label">สีเส้นขอบ</label>
            <input type="color" class="form-control form-control-sm" id="propBorderColor" style="padding:2px;">
          </div>
        </div>

        <div class="qb-prop-group">
          <div class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" id="propTransparentBg">
            <label class="custom-control-label small" for="propTransparentBg">พื้นหลังโปร่งใส (Transparent)</label>
          </div>
          <div class="custom-control custom-checkbox mt-1">
            <input type="checkbox" class="custom-control-input" id="propShowBorder">
            <label class="custom-control-label small" for="propShowBorder">แสดงเส้นขอบ</label>
          </div>
        </div>

        <div id="qbTableProps" style="display:none;">
          <hr>
          <label class="qb-prop-label">ตั้งค่าตารางใบเสนอราคา</label>
          <div class="custom-control custom-checkbox mb-2">
            <input type="checkbox" class="custom-control-input" id="propIncludeVat" checked>
            <label class="custom-control-label small" for="propIncludeVat">คิดภาษีมูลค่าเพิ่ม VAT 7%</label>
          </div>
          <button type="button" class="btn btn-outline-success btn-sm btn-block" id="qbAddTableRowBtn">
            <i class="fa-solid fa-plus mr-1"></i> เพิ่มแถวสินค้า
          </button>
        </div>

        <hr>
        <div class="qb-prop-group qb-prop-grid-2">
          <button type="button" class="btn btn-outline-secondary btn-sm" id="propLayerUpBtn">
            <i class="fa-solid fa-arrow-up mr-1"></i> มาข้างหน้า
          </button>
          <button type="button" class="btn btn-outline-secondary btn-sm" id="propLayerDownBtn">
            <i class="fa-solid fa-arrow-down mr-1"></i> ไปข้างหลัง
          </button>
          <button type="button" class="btn btn-outline-primary btn-sm" id="propDuplicateBtn">
            <i class="fa-solid fa-copy mr-1"></i> ทำซ้ำ
          </button>
          <button type="button" class="btn btn-outline-danger btn-sm" id="propDeleteBtn">
            <i class="fa-solid fa-trash mr-1"></i> ลบ
          </button>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- CDN Libraries for PDF & DOCX Export -->
<script src="https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.1/dist/jspdf.umd.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/docx@8.5.0/build/index.umd.js"></script>
<script src="{{ asset('backend/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>

{{-- สคริปต์จัดการ Canvas Objects, Undo/Redo, คำนวณ VAT 7%, Export PDF/DOCX และส่งอีเมลให้ลูกค้า --}}
<script>
(function () {
  var DATA = @json($initialPayload);
  var CSRF = '{{ csrf_token() }}';
  var canvasEl = document.getElementById('qbCanvas');
  var pageWrap = document.getElementById('qbPageWrap');
  var selectedId = null;
  var zoom = 0.8;
  var snapGrid = true;
  var undoStack = [];
  var redoStack = [];
  var objects = [];

  function uid() {
    return 'obj_' + Math.random().toString(36).substr(2, 9);
  }

  function formatMoney(num) {
    return (Number(num) || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
  }

  function escapeHtml(str) {
    return String(str == null ? '' : str)
      .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
  }

  function buildDefaultObjects() {
    var today = new Date().toISOString().slice(0, 10);
    return [
      {
        id: uid(), type: 'header', x: 40, y: 36, w: 430, h: 115, z: 1,
        font: "'Prompt', sans-serif", fontSize: 13, color: '#1e293b', bold: false, italic: false, align: 'left',
        bg: '#ffffff', transparentBg: true, showBorder: false, borderColor: '#cbd5e1',
        html: '<div style="font-size:18px;font-weight:700;color:#005f2e;">บริษัท ดั๊กไรเดอร์ส จำกัด (DuckRiders Co., Ltd.)</div>' +
              '<div style="font-size:12px;color:#475569;margin-top:4px;line-height:1.5;">ผู้นำด้านระบบอัตโนมัติในโรงงานอุตสาหกรรม (Industrial Automation &amp; Machinery)<br>โทร: 02-xxx-xxxx | อีเมล: sales@duckriders.co.th | www.duckriders.co.th<br>เลขประจำตัวผู้เสียภาษี: 01055XXXXXXXX</div>'
      },
      {
        id: uid(), type: 'title', x: 500, y: 36, w: 254, h: 115, z: 2,
        font: "'Prompt', sans-serif", fontSize: 13, color: '#0f172a', bold: false, italic: false, align: 'right',
        bg: '#eaf4ee', transparentBg: false, showBorder: true, borderColor: '#0d9444',
        html: '<div style="padding:10px 14px;">' +
              '<div style="font-size:20px;font-weight:700;color:#005f2e;">ใบเสนอราคา</div>' +
              '<div style="font-size:12px;font-weight:600;color:#0d9444;">QUOTATION</div>' +
              '<div style="font-size:13px;margin-top:6px;">เลขที่: <strong>' + escapeHtml(DATA.qtCode) + '</strong></div>' +
              '<div style="font-size:12px;color:#475569;">วันที่: ' + today + '</div>' +
              '</div>'
      },
      {
        id: uid(), type: 'line', x: 40, y: 165, w: 714, h: 4, z: 3,
        bg: '#005f2e', transparentBg: false, showBorder: false, borderColor: '#005f2e'
      },
      {
        id: uid(), type: 'customer', x: 40, y: 185, w: 460, h: 120, z: 4,
        font: "'Sarabun', sans-serif", fontSize: 13, color: '#1e293b', bold: false, italic: false, align: 'left',
        bg: '#f8fafc', transparentBg: false, showBorder: true, borderColor: '#cbd5e1',
        html: '<div style="padding:10px 14px;line-height:1.55;">' +
              '<div style="font-weight:700;color:#005f2e;margin-bottom:4px;">ข้อมูลลูกค้า (Customer Information)</div>' +
              '<div><strong>ชื่อผู้ติดต่อ:</strong> ' + escapeHtml(DATA.customerName || '-') + '</div>' +
              '<div><strong>บริษัท / หน่วยงาน:</strong> ' + escapeHtml(DATA.company || '-') + '</div>' +
              '<div><strong>อีเมล:</strong> ' + escapeHtml(DATA.email || '-') + ' &nbsp;|&nbsp; <strong>โทร:</strong> ' + escapeHtml(DATA.phone || '-') + '</div>' +
              '</div>'
      },
      {
        id: uid(), type: 'text', x: 515, y: 185, w: 239, h: 120, z: 5,
        font: "'Sarabun', sans-serif", fontSize: 13, color: '#1e293b', bold: false, italic: false, align: 'left',
        bg: '#f8fafc', transparentBg: false, showBorder: true, borderColor: '#cbd5e1',
        html: '<div style="padding:10px 14px;line-height:1.55;">' +
              '<div style="font-weight:700;color:#005f2e;margin-bottom:4px;">เงื่อนไขการเสนอราคา</div>' +
              '<div><strong>ยืนยันราคา:</strong> 15 วัน</div>' +
              '<div><strong>กำหนดส่งมอบ:</strong> 7-14 วันทำการ</div>' +
              '<div><strong>การชำระเงิน:</strong> โอนเงิน / วางบิล</div>' +
              '</div>'
      },
      {
        id: uid(), type: 'table', x: 40, y: 325, w: 714, h: 420, z: 6,
        font: "'Sarabun', sans-serif", fontSize: 13, color: '#1e293b', bold: false, italic: false, align: 'left',
        bg: '#ffffff', transparentBg: true, showBorder: false, borderColor: '#cbd5e1',
        includeVat: true,
        rows: JSON.parse(JSON.stringify(DATA.items))
      },
      {
        id: uid(), type: 'text', x: 40, y: 765, w: 420, h: 120, z: 7,
        font: "'Sarabun', sans-serif", fontSize: 12.5, color: '#334155', bold: false, italic: false, align: 'left',
        bg: '#ffffff', transparentBg: true, showBorder: false, borderColor: '#cbd5e1',
        html: '<div style="line-height:1.6;"><strong>หมายเหตุ / รายละเอียดเพิ่มเติม:</strong><br>' +
              escapeHtml(DATA.detail || 'ราคาดังกล่าวรวมค่าบริการให้คำปรึกษาทางเทคนิคเบื้องต้นแล้ว') +
              '</div>'
      },
      {
        id: uid(), type: 'text', x: 480, y: 920, w: 274, h: 130, z: 8,
        font: "'Sarabun', sans-serif", fontSize: 13, color: '#1e293b', bold: false, italic: false, align: 'center',
        bg: '#ffffff', transparentBg: true, showBorder: false, borderColor: '#cbd5e1',
        html: '<div style="line-height:1.7;">ขอแสดงความนับถือ<br><br>___________________________<br><strong>ฝ่ายขายและวิศวกรรม</strong><br>บริษัท ดั๊กไรเดอร์ส จำกัด</div>'
      }
    ];
  }

  function pushUndo() {
    undoStack.push(JSON.stringify(objects));
    if (undoStack.length > 40) undoStack.shift();
    redoStack = [];
  }

  function roundMoney(num) {
    var n = Number(num) || 0;
    return Math.round((n * 100) + (n >= 0 ? 1e-9 : -1e-9)) / 100;
  }

  function normalizeDiscountType(type) {
    return type === 'percent' ? 'percent' : 'amount';
  }

  function normalizeRow(r) {
    var rawQty = (r && r.qty !== undefined && r.qty !== null && r.qty !== '') ? Number(r.qty) : 1;
    var qty = Math.max(0, isNaN(rawQty) ? 0 : rawQty);
    var rawPrice = r ? Number(r.unit_price) : 0;
    var unitPrice = Math.max(0, isNaN(rawPrice) ? 0 : rawPrice);
    var discountType = normalizeDiscountType(r && r.discount_type);
    var rawDiscount = r ? Number(r.discount) : 0;
    var discount = Math.max(0, isNaN(rawDiscount) ? 0 : rawDiscount);
    if (discountType === 'percent') {
      discount = Math.min(100, discount);
    }
    return {
      qty: qty,
      unit_price: unitPrice,
      discount: discount,
      discount_type: discountType
    };
  }

  function computeRowAmounts(r) {
    var row = normalizeRow(r);
    var gross = roundMoney(row.qty * row.unit_price);
    var discountAmount = row.discount_type === 'percent'
      ? roundMoney(gross * (row.discount / 100))
      : roundMoney(Math.min(gross, row.discount));
    var lineTotal = roundMoney(Math.max(0, gross - discountAmount));
    return {
      row: row,
      gross: gross,
      discountAmount: discountAmount,
      lineTotal: lineTotal
    };
  }

  function formatDiscountText(r) {
    var row = normalizeRow(r);
    if (row.discount_type === 'percent') {
      var pct = Number(row.discount.toFixed(2));
      return pct + '%';
    }
    return formatMoney(row.discount) + ' ฿';
  }

  function computeTableTotals(obj) {
    var subtotal = 0;
    (obj.rows || []).forEach(function (r) {
      subtotal += computeRowAmounts(r).lineTotal;
    });
    subtotal = roundMoney(subtotal);
    var vat = obj.includeVat ? roundMoney(subtotal * 0.07) : 0;
    var grandTotal = roundMoney(subtotal + vat);
    return { subtotal: subtotal, vat: vat, grandTotal: grandTotal };
  }

  function getOverallTotalAmount() {
    var total = 0;
    objects.forEach(function (o) {
      if (o.type === 'table') {
        total += computeTableTotals(o).grandTotal;
      }
    });
    return roundMoney(total);
  }

  function renderTableHtml(obj) {
    var totals = computeTableTotals(obj);
    var rowsHtml = (obj.rows || []).map(function (r, idx) {
      var calc = computeRowAmounts(r);
      var row = calc.row;
      var isPercent = row.discount_type === 'percent';
      var unitLabel = isPercent ? '%' : '฿';
      var maxAttr = isPercent ? ' max="100"' : '';
      return '<tr>' +
        '<td style="text-align:center;width:36px;">' + (idx + 1) + '</td>' +
        '<td><input class="qb-qtable-input font-weight-bold" data-row="' + idx + '" data-field="name" value="' + escapeHtml(r.name) + '">' +
        '<input class="qb-qtable-input text-muted" style="font-size:11px;" data-row="' + idx + '" data-field="detail" placeholder="รายละเอียดเพิ่มเติม..." value="' + escapeHtml(r.detail || '') + '"></td>' +
        '<td style="width:60px;"><input type="number" class="qb-qtable-input text-center" data-row="' + idx + '" data-field="qty" min="0" step="1" value="' + row.qty + '"></td>' +
        '<td style="width:100px;"><input type="number" class="qb-qtable-input text-right" data-row="' + idx + '" data-field="unit_price" min="0" step="0.01" value="' + row.unit_price + '"></td>' +
        '<td style="width:105px;"><div class="qb-discount-wrap">' +
          '<input type="number" class="qb-qtable-input text-right" data-row="' + idx + '" data-field="discount" min="0"' + maxAttr + ' step="0.01" value="' + row.discount + '">' +
          '<button type="button" class="qb-discount-unit' + (isPercent ? ' is-percent' : '') + '" data-toggle-discount-type="' + idx + '" title="คลิกเพื่อสลับหน่วยส่วนลด (บาท / %)">' + unitLabel + '</button>' +
        '</div></td>' +
        '<td style="width:110px;text-align:right;font-weight:600;">' + formatMoney(calc.lineTotal) +
        ' <button type="button" class="btn btn-xs text-danger p-0 ml-1 qb-table-edit-controls" data-del-row="' + idx + '" title="ลบแถว" style="font-size:11px;">&times;</button></td>' +
      '</tr>';
    }).join('');

    return '<table class="qb-qtable">' +
      '<thead><tr>' +
        '<th style="text-align:center;">#</th>' +
        '<th>รายการสินค้า / บริการ</th>' +
        '<th style="text-align:center;">จำนวน</th>' +
        '<th style="text-align:right;">ราคา/หน่วย</th>' +
        '<th style="text-align:right;">ส่วนลด (บาท / %)</th>' +
        '<th style="text-align:right;">รวม (บาท)</th>' +
      '</tr></thead>' +
      '<tbody>' + rowsHtml + '</tbody>' +
      '<tfoot>' +
        '<tr><td colspan="4" rowspan="3" style="vertical-align:middle;background:#f8fafc;">' +
          '<button type="button" class="btn btn-outline-success btn-xs qb-table-edit-controls" data-add-row="1" style="font-size:11px;padding:2px 8px;">+ เพิ่มรายการ</button>' +
        '</td><td style="text-align:right;font-weight:600;">รวมเป็นเงิน</td><td style="text-align:right;font-weight:600;">' + formatMoney(totals.subtotal) + '</td></tr>' +
        '<tr><td style="text-align:right;">ภาษีมูลค่าเพิ่ม 7%</td><td style="text-align:right;">' + (obj.includeVat ? formatMoney(totals.vat) : '0.00') + '</td></tr>' +
        '<tr style="background:#eaf4ee;color:#005f2e;"><td style="text-align:right;font-weight:700;">ยอดรวมสุทธิ (THB)</td><td style="text-align:right;font-weight:700;font-size:14px;">' + formatMoney(totals.grandTotal) + '</td></tr>' +
      '</tfoot>' +
    '</table>';
  }

  function renderCanvas() {
    canvasEl.innerHTML = '';
    var sorted = objects.slice().sort(function (a, b) { return (a.z || 1) - (b.z || 1); });

    sorted.forEach(function (obj) {
      var el = document.createElement('div');
      el.className = 'qb-obj' + (obj.id === selectedId ? ' is-selected' : '');
      el.setAttribute('data-obj-id', obj.id);
      el.style.left = obj.x + 'px';
      el.style.top = obj.y + 'px';
      el.style.width = obj.w + 'px';
      el.style.height = obj.h + 'px';
      el.style.zIndex = obj.z || 1;
      el.style.fontFamily = obj.font || "'Sarabun', sans-serif";
      el.style.fontSize = (obj.fontSize || 13) + 'px';
      el.style.color = obj.color || '#1e293b';
      el.style.fontWeight = obj.bold ? '700' : '400';
      el.style.fontStyle = obj.italic ? 'italic' : 'normal';
      el.style.textAlign = obj.align || 'left';
      el.style.backgroundColor = obj.transparentBg ? 'transparent' : (obj.bg || '#ffffff');
      if (obj.showBorder) {
        el.style.border = '1px solid ' + (obj.borderColor || '#cbd5e1');
      }

      var inner = document.createElement('div');
      inner.className = 'qb-obj-inner';
      if (obj.type === 'table') {
        inner.innerHTML = renderTableHtml(obj);
      } else if (obj.type === 'image') {
        inner.innerHTML = '<img src="' + obj.src + '" style="width:100%;height:100%;object-fit:contain;pointer-events:none;" alt="uploaded">';
      } else if (obj.type === 'line') {
        inner.innerHTML = '';
      } else {
        inner.innerHTML = obj.html || '';
      }
      el.appendChild(inner);

      ['nw', 'ne', 'sw', 'se', 'e', 's'].forEach(function (dir) {
        var h = document.createElement('div');
        h.className = 'qb-resize-handle qb-rh-' + dir;
        h.setAttribute('data-resize', dir);
        el.appendChild(h);
      });

      canvasEl.appendChild(el);
    });

    updateInspector();
  }

  function findObj(id) {
    for (var i = 0; i < objects.length; i++) {
      if (objects[i].id === id) return objects[i];
    }
    return null;
  }

  function updateInspector() {
    var obj = findObj(selectedId);
    var noSel = document.getElementById('qbNoSelection');
    var props = document.getElementById('qbSelectionProps');
    if (!obj) {
      noSel.style.display = 'block';
      props.style.display = 'none';
      return;
    }
    noSel.style.display = 'none';
    props.style.display = 'block';

    document.getElementById('propX').value = Math.round(obj.x);
    document.getElementById('propY').value = Math.round(obj.y);
    document.getElementById('propW').value = Math.round(obj.w);
    document.getElementById('propH').value = Math.round(obj.h);
    document.getElementById('propFont').value = obj.font || "'Sarabun', sans-serif";
    document.getElementById('propFontSize').value = obj.fontSize || 13;
    document.getElementById('propColor').value = obj.color || '#1e293b';
    document.getElementById('propBg').value = obj.bg || '#ffffff';
    document.getElementById('propBorderColor').value = obj.borderColor || '#cbd5e1';
    document.getElementById('propTransparentBg').checked = Boolean(obj.transparentBg);
    document.getElementById('propShowBorder').checked = Boolean(obj.showBorder);

    var isText = (obj.type !== 'image' && obj.type !== 'line');
    document.getElementById('qbTextProps').style.display = isText ? 'block' : 'none';
    document.getElementById('qbTableProps').style.display = (obj.type === 'table') ? 'block' : 'none';
    if (obj.type === 'table') {
      document.getElementById('propIncludeVat').checked = Boolean(obj.includeVat);
    }
  }

  // Drag & Resize handling
  var dragState = null;
  canvasEl.addEventListener('mousedown', function (e) {
    if (e.target.closest('input, button, [contenteditable="true"]')) {
      var parentObj = e.target.closest('.qb-obj');
      if (parentObj) {
        selectedId = parentObj.getAttribute('data-obj-id');
        updateInspector();
      }
      return;
    }

    var handle = e.target.closest('.qb-resize-handle');
    var objEl = e.target.closest('.qb-obj');
    if (!objEl) {
      selectedId = null;
      renderCanvas();
      return;
    }

    var id = objEl.getAttribute('data-obj-id');
    var obj = findObj(id);
    if (!obj) return;
    selectedId = id;

    document.querySelectorAll('.qb-obj').forEach(function (el) { el.classList.remove('is-selected'); });
    objEl.classList.add('is-selected');
    updateInspector();

    pushUndo();
    dragState = {
      mode: handle ? 'resize' : 'move',
      dir: handle ? handle.getAttribute('data-resize') : null,
      obj: obj,
      el: objEl,
      startX: e.clientX,
      startY: e.clientY,
      origX: obj.x,
      origY: obj.y,
      origW: obj.w,
      origH: obj.h
    };
  });

  window.addEventListener('mousemove', function (e) {
    if (!dragState) return;
    var dx = (e.clientX - dragState.startX) / zoom;
    var dy = (e.clientY - dragState.startY) / zoom;
    var snap = function (v) { return snapGrid ? Math.round(v / 5) * 5 : Math.round(v); };

    if (dragState.mode === 'move') {
      dragState.obj.x = Math.max(0, Math.min(794 - dragState.obj.w, snap(dragState.origX + dx)));
      dragState.obj.y = Math.max(0, Math.min(1123 - dragState.obj.h, snap(dragState.origY + dy)));
      dragState.el.style.left = dragState.obj.x + 'px';
      dragState.el.style.top = dragState.obj.y + 'px';
    } else {
      var d = dragState.dir;
      if (d.indexOf('e') !== -1) dragState.obj.w = Math.max(30, snap(dragState.origW + dx));
      if (d.indexOf('s') !== -1) dragState.obj.h = Math.max(4, snap(dragState.origH + dy));
      if (d.indexOf('w') !== -1) {
        var nw = Math.max(30, snap(dragState.origW - dx));
        dragState.obj.x = snap(dragState.origX + (dragState.origW - nw));
        dragState.obj.w = nw;
      }
      if (d.indexOf('n') !== -1) {
        var nh = Math.max(10, snap(dragState.origH - dy));
        dragState.obj.y = snap(dragState.origY + (dragState.origH - nh));
        dragState.obj.h = nh;
      }
      dragState.el.style.left = dragState.obj.x + 'px';
      dragState.el.style.top = dragState.obj.y + 'px';
      dragState.el.style.width = dragState.obj.w + 'px';
      dragState.el.style.height = dragState.obj.h + 'px';
    }
    updateInspector();
  });

  window.addEventListener('mouseup', function () {
    dragState = null;
  });

  // Double-click inline text editing
  canvasEl.addEventListener('dblclick', function (e) {
    var objEl = e.target.closest('.qb-obj');
    if (!objEl) return;
    var obj = findObj(objEl.getAttribute('data-obj-id'));
    if (!obj || obj.type === 'table' || obj.type === 'image' || obj.type === 'line') return;

    var inner = objEl.querySelector('.qb-obj-inner');
    inner.setAttribute('contenteditable', 'true');
    objEl.classList.add('is-editing');
    inner.focus();

    function finishEdit() {
      inner.removeAttribute('contenteditable');
      objEl.classList.remove('is-editing');
      pushUndo();
      obj.html = inner.innerHTML;
      inner.removeEventListener('blur', finishEdit);
    }
    inner.addEventListener('blur', finishEdit);
  });

  // Table cell input & row add/remove
  canvasEl.addEventListener('input', function (e) {
    if (!e.target.classList.contains('qb-qtable-input')) return;
    var objEl = e.target.closest('.qb-obj');
    var obj = objEl ? findObj(objEl.getAttribute('data-obj-id')) : null;
    if (!obj || obj.type !== 'table') return;
    var rowIdx = parseInt(e.target.getAttribute('data-row'), 10);
    var field = e.target.getAttribute('data-field');
    if (!obj.rows[rowIdx]) return;
    if (field === 'name' || field === 'detail') {
      obj.rows[rowIdx][field] = e.target.value;
    } else {
      var parsed = parseFloat(e.target.value);
      var clean = isNaN(parsed) ? 0 : Math.max(0, parsed);
      if (field === 'discount' && normalizeDiscountType(obj.rows[rowIdx].discount_type) === 'percent' && clean > 100) {
        clean = 100;
        e.target.value = '100';
      } else if (!isNaN(parsed) && parsed < 0) {
        e.target.value = '0';
      }
      obj.rows[rowIdx][field] = clean;
    }

    // Update totals without losing focus
    var tfoot = objEl.querySelector('tfoot');
    var tr = e.target.closest('tr');
    if (tr) {
      var lineTotal = computeRowAmounts(obj.rows[rowIdx]).lineTotal;
      var lastTd = tr.querySelector('td:last-child');
      if (lastTd) {
        lastTd.innerHTML = formatMoney(lineTotal) + ' <button type="button" class="btn btn-xs text-danger p-0 ml-1 qb-table-edit-controls" data-del-row="' + rowIdx + '" title="ลบแถว" style="font-size:11px;">&times;</button>';
      }
    }
    if (tfoot) {
      var totals = computeTableTotals(obj);
      var cells = tfoot.querySelectorAll('tr');
      if (cells[0]) cells[0].querySelector('td:last-child').textContent = formatMoney(totals.subtotal);
      if (cells[1]) cells[1].querySelector('td:last-child').textContent = obj.includeVat ? formatMoney(totals.vat) : '0.00';
      if (cells[2]) cells[2].querySelector('td:last-child').textContent = formatMoney(totals.grandTotal);
    }
  });

  canvasEl.addEventListener('click', function (e) {
    var addBtn = e.target.closest('[data-add-row]');
    var delBtn = e.target.closest('[data-del-row]');
    var toggleUnitBtn = e.target.closest('[data-toggle-discount-type]');
    if (!addBtn && !delBtn && !toggleUnitBtn) return;
    var objEl = e.target.closest('.qb-obj');
    var obj = objEl ? findObj(objEl.getAttribute('data-obj-id')) : null;
    if (!obj || obj.type !== 'table') return;
    pushUndo();
    if (addBtn) {
      obj.rows.push({ name: 'รายการสินค้าใหม่', detail: '', qty: 1, unit_price: 0, discount: 0, discount_type: 'amount' });
    } else if (delBtn) {
      var idx = parseInt(delBtn.getAttribute('data-del-row'), 10);
      if (obj.rows.length > 1) obj.rows.splice(idx, 1);
    } else if (toggleUnitBtn) {
      var tIdx = parseInt(toggleUnitBtn.getAttribute('data-toggle-discount-type'), 10);
      var targetRow = obj.rows[tIdx];
      if (targetRow) {
        var nextType = normalizeDiscountType(targetRow.discount_type) === 'percent' ? 'amount' : 'percent';
        targetRow.discount_type = nextType;
        if (nextType === 'percent') {
          targetRow.discount = Math.min(100, Math.max(0, Number(targetRow.discount) || 0));
        }
      }
    }
    renderCanvas();
  });

  // Add objects from Left Palette
  document.querySelectorAll('[data-add-obj]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var type = btn.getAttribute('data-add-obj');
      pushUndo();
      var maxZ = objects.reduce(function (m, o) { return Math.max(m, o.z || 1); }, 1) + 1;
      var newObj = {
        id: uid(), type: type, x: 60, y: 120, w: 300, h: 70, z: maxZ,
        font: "'Sarabun', sans-serif", fontSize: 13, color: '#1e293b', bold: false, italic: false, align: 'left',
        bg: '#ffffff', transparentBg: true, showBorder: false, borderColor: '#cbd5e1'
      };
      if (type === 'heading') {
        newObj.h = 54; newObj.fontSize = 20; newObj.bold = true; newObj.color = '#005f2e';
        newObj.html = '<div>หัวข้อเอกสาร (ดับเบิลคลิกเพื่อแก้ไข)</div>';
      } else if (type === 'text') {
        newObj.h = 90; newObj.html = '<div style="padding:6px;">ข้อความรายละเอียด (ดับเบิลคลิกเพื่อแก้ไข)</div>';
      } else if (type === 'customer') {
        newObj.w = 420; newObj.h = 110; newObj.transparentBg = false; newObj.bg = '#f8fafc'; newObj.showBorder = true;
        newObj.html = '<div style="padding:10px;"><strong>ลูกค้า:</strong> ' + escapeHtml(DATA.customerName) + '<br><strong>อีเมล:</strong> ' + escapeHtml(DATA.email) + '</div>';
      } else if (type === 'header') {
        newObj.w = 430; newObj.h = 100;
        newObj.html = '<div style="font-size:17px;font-weight:700;color:#005f2e;">บริษัท ดั๊กไรเดอร์ส จำกัด (DuckRiders)</div><div style="font-size:12px;color:#475569;">www.duckriders.co.th | sales@duckriders.co.th</div>';
      } else if (type === 'table') {
        newObj.w = 714; newObj.h = 300; newObj.includeVat = true;
        newObj.rows = [{ name: 'สินค้า / บริการ', detail: '', qty: 1, unit_price: 0, discount: 0, discount_type: 'amount' }];
      } else if (type === 'line') {
        newObj.w = 680; newObj.h = 4; newObj.transparentBg = false; newObj.bg = '#005f2e';
      } else if (type === 'box') {
        newObj.w = 240; newObj.h = 100; newObj.transparentBg = false; newObj.bg = '#f8fafc'; newObj.showBorder = true;
        newObj.html = '<div style="padding:8px;">กล่องข้อความ</div>';
      }
      objects.push(newObj);
      selectedId = newObj.id;
      renderCanvas();
    });
  });

  // Upload image/stamp
  document.getElementById('qbAddImageBtn').addEventListener('click', function () {
    document.getElementById('qbImageFileInput').click();
  });
  document.getElementById('qbImageFileInput').addEventListener('change', function (e) {
    var file = e.target.files && e.target.files[0];
    if (!file) return;
    var reader = new FileReader();
    reader.onload = function (ev) {
      pushUndo();
      var maxZ = objects.reduce(function (m, o) { return Math.max(m, o.z || 1); }, 1) + 1;
      var newObj = {
        id: uid(), type: 'image', x: 80, y: 860, w: 160, h: 120, z: maxZ,
        src: ev.target.result, transparentBg: true, showBorder: false, bg: '#ffffff', borderColor: '#cbd5e1'
      };
      objects.push(newObj);
      selectedId = newObj.id;
      renderCanvas();
    };
    reader.readAsDataURL(file);
    e.target.value = '';
  });

  // Inspector bindings
  function bindProp(elId, prop, isNum) {
    document.getElementById(elId).addEventListener('input', function (e) {
      var obj = findObj(selectedId);
      if (!obj) return;
      obj[prop] = isNum ? (parseFloat(e.target.value) || 0) : e.target.value;
      renderCanvas();
    });
  }
  bindProp('propX', 'x', true);
  bindProp('propY', 'y', true);
  bindProp('propW', 'w', true);
  bindProp('propH', 'h', true);
  bindProp('propFont', 'font', false);
  bindProp('propFontSize', 'fontSize', true);
  bindProp('propColor', 'color', false);
  bindProp('propBg', 'bg', false);
  bindProp('propBorderColor', 'borderColor', false);

  document.getElementById('propTransparentBg').addEventListener('change', function (e) {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo(); obj.transparentBg = e.target.checked; renderCanvas();
  });
  document.getElementById('propShowBorder').addEventListener('change', function (e) {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo(); obj.showBorder = e.target.checked; renderCanvas();
  });
  document.getElementById('propIncludeVat').addEventListener('change', function (e) {
    var obj = findObj(selectedId); if (!obj || obj.type !== 'table') return;
    pushUndo(); obj.includeVat = e.target.checked; renderCanvas();
  });
  document.getElementById('qbAddTableRowBtn').addEventListener('click', function () {
    var obj = findObj(selectedId); if (!obj || obj.type !== 'table') return;
    pushUndo(); obj.rows.push({ name: 'รายการสินค้าใหม่', detail: '', qty: 1, unit_price: 0, discount: 0, discount_type: 'amount' }); renderCanvas();
  });

  document.getElementById('propBoldBtn').addEventListener('click', function () {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo(); obj.bold = !obj.bold; renderCanvas();
  });
  document.getElementById('propItalicBtn').addEventListener('click', function () {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo(); obj.italic = !obj.italic; renderCanvas();
  });
  document.querySelectorAll('[data-align]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var obj = findObj(selectedId); if (!obj) return;
      pushUndo(); obj.align = btn.getAttribute('data-align'); renderCanvas();
    });
  });

  document.getElementById('propLayerUpBtn').addEventListener('click', function () {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo(); obj.z = (obj.z || 1) + 1; renderCanvas();
  });
  document.getElementById('propLayerDownBtn').addEventListener('click', function () {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo(); obj.z = Math.max(1, (obj.z || 1) - 1); renderCanvas();
  });
  document.getElementById('propDuplicateBtn').addEventListener('click', function () {
    var obj = findObj(selectedId); if (!obj) return;
    pushUndo();
    var copy = JSON.parse(JSON.stringify(obj));
    copy.id = uid(); copy.x += 20; copy.y += 20; copy.z = (obj.z || 1) + 1;
    objects.push(copy); selectedId = copy.id; renderCanvas();
  });
  document.getElementById('propDeleteBtn').addEventListener('click', function () {
    if (!selectedId) return;
    pushUndo();
    objects = objects.filter(function (o) { return o.id !== selectedId; });
    selectedId = null; renderCanvas();
  });

  // Toolbar controls
  document.getElementById('qbUndoBtn').addEventListener('click', function () {
    if (!undoStack.length) return;
    redoStack.push(JSON.stringify(objects));
    objects = JSON.parse(undoStack.pop());
    selectedId = null; renderCanvas();
  });
  document.getElementById('qbRedoBtn').addEventListener('click', function () {
    if (!redoStack.length) return;
    undoStack.push(JSON.stringify(objects));
    objects = JSON.parse(redoStack.pop());
    selectedId = null; renderCanvas();
  });
  document.getElementById('qbZoomSelect').addEventListener('change', function (e) {
    zoom = parseFloat(e.target.value) || 0.8;
    pageWrap.style.transform = 'scale(' + zoom + ')';
  });
  document.getElementById('qbGridBtn').addEventListener('click', function (e) {
    snapGrid = !snapGrid;
    canvasEl.classList.toggle('show-grid', snapGrid);
    e.currentTarget.classList.toggle('active', snapGrid);
  });
  document.getElementById('qbResetTemplateBtn').addEventListener('click', function () {
    pushUndo();
    objects = buildDefaultObjects();
    selectedId = null;
    renderCanvas();
  });

  // Generate PDF Blob using html2canvas + jsPDF
  async function generatePdfBlob() {
    var prevZoom = zoom;
    pageWrap.style.transform = 'scale(1)';
    canvasEl.classList.add('qb-exporting');
    await new Promise(function (r) { setTimeout(r, 80); });

    var rendered = await window.html2canvas(canvasEl, {
      scale: 2,
      useCORS: true,
      backgroundColor: '#ffffff',
      width: 794,
      height: 1123
    });

    canvasEl.classList.remove('qb-exporting');
    pageWrap.style.transform = 'scale(' + prevZoom + ')';

    var imgData = rendered.toDataURL('image/jpeg', 0.95);
    var jsPDF = window.jspdf.jsPDF;
    var pdf = new jsPDF({ orientation: 'portrait', unit: 'mm', format: 'a4' });
    pdf.addImage(imgData, 'JPEG', 0, 0, 210, 297);
    return pdf.output('blob');
  }

  document.getElementById('qbExportPdfBtn').addEventListener('click', async function () {
    try {
      var blob = await generatePdfBlob();
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = DATA.qtCode + '.pdf';
      a.click();
      URL.revokeObjectURL(url);
    } catch (err) {
      Swal.fire('ผิดพลาด', 'ไม่สามารถสร้างไฟล์ PDF ได้: ' + err.message, 'error');
    }
  });

  // Export .DOCX using docx.js
  document.getElementById('qbExportDocxBtn').addEventListener('click', async function () {
    try {
      var D = window.docx;
      var children = [];
      var sorted = objects.slice().sort(function (a, b) { return (a.y - b.y) || (a.x - b.x); });

      sorted.forEach(function (obj) {
        if (obj.type === 'table') {
          var totals = computeTableTotals(obj);
          var tRows = [
            new D.TableRow({
              children: ['#', 'รายการสินค้า / บริการ', 'จำนวน', 'ราคา/หน่วย', 'ส่วนลด (บาท / %)', 'รวม (บาท)'].map(function (h) {
                return new D.TableCell({
                  shading: { fill: '005F2E' },
                  children: [new D.Paragraph({ children: [new D.TextRun({ text: h, bold: true, color: 'FFFFFF', size: 20 })] })]
                });
              })
            })
          ];
          (obj.rows || []).forEach(function (r, i) {
            var calc = computeRowAmounts(r);
            var vals = [
              String(i + 1),
              r.name + (r.detail ? ' (' + r.detail + ')' : ''),
              String(calc.row.qty),
              formatMoney(calc.row.unit_price),
              formatDiscountText(r),
              formatMoney(calc.lineTotal)
            ];
            tRows.push(new D.TableRow({
              children: vals.map(function (v) {
                return new D.TableCell({
                  children: [new D.Paragraph({ children: [new D.TextRun({ text: v, size: 20 })] })]
                });
              })
            }));
          });
          [
            ['รวมเป็นเงิน', formatMoney(totals.subtotal)],
            ['ภาษีมูลค่าเพิ่ม 7%', obj.includeVat ? formatMoney(totals.vat) : '0.00'],
            ['ยอดรวมสุทธิ (THB)', formatMoney(totals.grandTotal)]
          ].forEach(function (sumRow) {
            tRows.push(new D.TableRow({
              children: [
                new D.TableCell({ columnSpan: 5, children: [new D.Paragraph({ alignment: D.AlignmentType.RIGHT, children: [new D.TextRun({ text: sumRow[0], bold: true, size: 20 })] })] }),
                new D.TableCell({ children: [new D.Paragraph({ alignment: D.AlignmentType.RIGHT, children: [new D.TextRun({ text: sumRow[1], bold: true, size: 20 })] })] })
              ]
            }));
          });
          children.push(new D.Table({ width: { size: 100, type: D.WidthType.PERCENTAGE }, rows: tRows }));
          children.push(new D.Paragraph({ text: '' }));
        } else if (obj.type !== 'line' && obj.type !== 'image') {
          var tmp = document.createElement('div');
          tmp.innerHTML = obj.html || '';
          var lines = (tmp.innerText || tmp.textContent || '').split('\n').filter(Boolean);
          lines.forEach(function (ln) {
            children.push(new D.Paragraph({
              spacing: { after: 80 },
              children: [new D.TextRun({ text: ln.trim(), bold: Boolean(obj.bold), size: 22 })]
            }));
          });
        }
      });

      var doc = new D.Document({ sections: [{ children: children }] });
      var blob = await D.Packer.toBlob(doc);
      var url = URL.createObjectURL(blob);
      var a = document.createElement('a');
      a.href = url;
      a.download = DATA.qtCode + '.docx';
      a.click();
      URL.revokeObjectURL(url);
    } catch (err) {
      Swal.fire('ผิดพลาด', 'ไม่สามารถสร้างไฟล์ .DOCX ได้: ' + err.message, 'error');
    }
  });

  // Save Draft
  document.getElementById('qbSaveDraftBtn').addEventListener('click', async function () {
    var btn = this;
    btn.disabled = true;
    try {
      var res = await fetch('/backend/quotation-builder/' + DATA.id + '/save', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: JSON.stringify({
          canvas_json: JSON.stringify(objects),
          total_amount: getOverallTotalAmount(),
          admin_note: document.getElementById('qbAdminNote').value
        })
      });
      var data = await res.json();
      if (data.ok) {
        Swal.fire({ icon: 'success', title: 'บันทึกร่างแล้ว', text: data.message, timer: 1600, showConfirmButton: false });
      } else {
        Swal.fire('ผิดพลาด', data.message || 'บันทึกไม่สำเร็จ', 'error');
      }
    } catch (err) {
      Swal.fire('ผิดพลาด', err.message, 'error');
    } finally {
      btn.disabled = false;
    }
  });

  // Send to Customer (Email + Profile + Signed-up User Notification)
  document.getElementById('qbSendCustomerBtn').addEventListener('click', async function () {
    var confirmRes = await Swal.fire({
      title: 'ส่งใบเสนอราคา ' + DATA.qtCode + ' ให้ลูกค้า?',
      html: 'ระบบจะส่งไฟล์ <strong>.PDF</strong> ไปยังอีเมล <strong>' + escapeHtml(DATA.email) + '</strong>' +
            (DATA.isRegisteredMember ? ' และส่งเข้าหน้าโปรไฟล์พร้อมแจ้งเตือนสมาชิก' : ' (ลูกค้ายังไม่ได้สมัครสมาชิก จะส่งเฉพาะทางอีเมล)'),
      icon: 'question',
      showCancelButton: true,
      confirmButtonColor: '#0d9444',
      confirmButtonText: 'ยืนยันส่งทันที',
      cancelButtonText: 'ยกเลิก'
    });
    if (!confirmRes.isConfirmed) return;

    Swal.fire({ title: 'กำลังสร้าง PDF และส่งให้ลูกค้า...', allowOutsideClick: false, didOpen: function () { Swal.showLoading(); } });

    try {
      var pdfBlob = await generatePdfBlob();
      var formData = new FormData();
      formData.append('pdf_file', pdfBlob, DATA.qtCode + '.pdf');
      formData.append('canvas_json', JSON.stringify(objects));
      formData.append('total_amount', String(getOverallTotalAmount()));
      formData.append('admin_note', document.getElementById('qbAdminNote').value);
      formData.append('quote_number', DATA.qtCode);

      var res = await fetch('/backend/quotation-builder/' + DATA.id + '/send', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
        body: formData
      });
      var data = await res.json();
      if (data.ok) {
        var nextStep = await Swal.fire({
          icon: 'success',
          title: 'ส่งใบเสนอราคาเรียบร้อย!',
          html: '<p style="margin-bottom:6px;">' + (data.message || '') + '</p>' +
                '<p style="font-size:13px;color:#475569;margin-bottom:0;">ต้องการนำใบเสนอราคา <strong>' + DATA.qtCode + '</strong> ไปสร้างโครงการใหม่เลยหรือไม่?</p>',
          showCancelButton: true,
          confirmButtonColor: '#2563eb',
          cancelButtonColor: '#64748b',
          confirmButtonText: '<i class="fa-solid fa-diagram-project mr-1"></i> สร้างโครงการใหม่',
          cancelButtonText: 'ภายหลัง',
          allowOutsideClick: false
        });
        if (nextStep.isConfirmed) {
          window.location.href = '/backend/dashboard?view=projects&open_project=1&from_qt=' + encodeURIComponent(DATA.id);
        }
      } else {
        Swal.fire('ผิดพลาด', data.message || 'ส่งไม่สำเร็จ', 'error');
      }
    } catch (err) {
      Swal.fire('ผิดพลาด', err.message, 'error');
    }
  });

  // Initialize objects
  try {
    if (DATA.savedCanvasJson) {
      var parsed = JSON.parse(DATA.savedCanvasJson);
      if (Array.isArray(parsed) && parsed.length > 0) objects = parsed;
    }
  } catch (e) {}
  if (!objects.length) objects = buildDefaultObjects();
  renderCanvas();
})();
</script>

@endsection
