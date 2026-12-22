<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>ฉลากที่อยู่ 80x50mm — {{ $label['title'] ?: $label['name'] }}</title>
  <style>
    @page { size: 80mm 50mm; margin: 0; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 0;
      font-family: "Sarabun", "Tahoma", "Noto Sans Thai", Arial, sans-serif;
      background: #e9ecef;
      color: #000;
    }
    .no-print {
      background: #111827;
      color: #fff;
      padding: 10px 16px;
      display: flex;
      gap: 10px;
      align-items: center;
      font-size: 13px;
    }
    .no-print button, .no-print a {
      font-size: 12px;
      padding: 6px 12px;
      border-radius: 6px;
      border: 0;
      text-decoration: none;
      cursor: pointer;
    }
    .no-print button { background: #059669; color: #fff; font-weight: 700; }
    .no-print a { background: #374151; color: #fff; }
    .sheet-wrap { display: flex; flex-direction: column; align-items: center; gap: 14px; padding: 18px; }
    .sticker {
      width: 80mm;
      height: 50mm;
      background: #fff;
      border: 1px solid #111;
      padding: 3.5mm 4mm;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      page-break-after: always;
    }
    .sticker:last-child { page-break-after: auto; }
    .tag {
      font-size: 8.5pt;
      font-weight: 800;
      text-align: center;
      border-bottom: 1pt solid #000;
      padding-bottom: 1mm;
      margin-bottom: 1.5mm;
    }
    .name { font-size: 10.5pt; font-weight: 800; line-height: 1.25; margin-bottom: 1.2mm; }
    .addr { font-size: 9pt; line-height: 1.32; white-space: pre-line; }
    .meta {
      font-size: 8.5pt;
      font-weight: 700;
      border-top: 0.6pt dashed #666;
      padding-top: 1.2mm;
      display: flex;
      justify-content: space-between;
      gap: 6px;
    }
    @media print {
      body { background: #fff; }
      .no-print { display: none !important; }
      .sheet-wrap { display: block; padding: 0; }
      .sticker { border: none; }
    }
  </style>
</head>
<body>
  <div class="no-print">
    <strong>ฉลากที่อยู่ 80×50 mm: {{ $label['title'] ?: $label['name'] }}</strong>
    <button type="button" onclick="window.print()">พิมพ์ (Print 80×50)</button>
    <a href="/backend/dashboard?view=documents">กลับหน้าเอกสาร</a>
  </div>
  <div class="sheet-wrap">
    @for($i = 0; $i < $copies; $i++)
      <div class="sticker">
        <div>
          <div class="tag">
            @if($label['labelType'] === 'COMPANY_PROFILE')
              สำนักงานใหญ่ / COMPANY ADDRESS
            @elseif($label['labelType'] === 'SENDER')
              ที่อยู่ผู้ส่ง / SENDER
            @else
              ที่อยู่ผู้รับ / RECIPIENT
            @endif
          </div>
          <div class="name">{{ $label['name'] }}</div>
          <div class="addr">{{ $label['addressLines'] }}</div>
        </div>
        <div class="meta">
          <span>@if(!empty($label['phone']))โทร: {{ $label['phone'] }}@endif</span>
          <span>@if(!empty($label['taxId']))TAX ID: {{ $label['taxId'] }}@endif</span>
        </div>
      </div>
    @endfor
  </div>
</body>
</html>
