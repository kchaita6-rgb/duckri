<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php
    $qtNumber = 'QT-' . str_pad((string)$quotation->id, 5, '0', STR_PAD_LEFT);
    $statusInt = (int) $quotation->status;
    $statusLabel = $statusInt === 1 ? 'ส่งใบเสนอราคาแล้ว' : ($statusInt === 2 ? 'ยกเลิก' : 'รอดำเนินการ');
  @endphp
  <title>ใบเสนอราคา #{{ $qtNumber }} — Duckriders</title>
  <style>
    @page { size: A4; margin: 14mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      padding: 24px;
      font-family: 'Noto Sans Thai', 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
      color: #111C15;
      background: #F2F4F1;
      font-size: 13.5px;
      line-height: 1.5;
    }
    .sheet {
      max-width: 820px;
      margin: 0 auto;
      background: #FFFFFF;
      border: 1px solid #E1E7E0;
      border-radius: 12px;
      padding: 28px 32px;
    }
    .toolbar {
      max-width: 820px;
      margin: 0 auto 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
    }
    .btn {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      padding: 8px 16px;
      border-radius: 999px;
      border: 1px solid #C5D0C5;
      background: #FFFFFF;
      color: #111C15;
      text-decoration: none;
      font-size: 13px;
      font-weight: 600;
      cursor: pointer;
    }
    .btn-primary { background: #02521C; border-color: #02521C; color: #FFFFFF; }
    .header {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 2px solid #02521C;
      padding-bottom: 14px;
      margin-bottom: 18px;
    }
    .brand { font-size: 20px; font-weight: 800; color: #02521C; }
    .doc-title { text-align: right; }
    .doc-title h1 { margin: 0; font-size: 20px; }
    .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px; }
    .box {
      border: 1px solid #E1E7E0;
      border-radius: 8px;
      padding: 12px 14px;
      background: #F7F9F6;
    }
    .box-title { font-size: 11.5px; font-weight: 700; color: #5B6B60; text-transform: uppercase; margin-bottom: 4px; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 18px; }
    th, td { border-bottom: 1px solid #E1E7E0; padding: 9px 10px; text-align: left; }
    th { background: #F7F9F6; font-size: 12px; color: #2F3F34; }
    .num { text-align: right; }
    .note-box { border: 1px solid #E1E7E0; border-radius: 8px; padding: 12px 14px; background: #FFFFFF; margin-bottom: 24px; white-space: pre-line; }
    .sign-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-top: 32px; }
    .sign-box { text-align: center; padding-top: 36px; border-top: 1px solid #C5D0C5; font-size: 12.5px; color: #2F3F34; }
    .footer-note { margin-top: 24px; padding-top: 12px; border-top: 1px dashed #C5D0C5; font-size: 12px; color: #5B6B60; display: flex; justify-content: space-between; }
    @media print {
      body { background: #FFFFFF; padding: 0; }
      .sheet { border: none; border-radius: 0; padding: 0; max-width: 100%; }
      .no-print { display: none !important; }
    }
  </style>
</head>
<body>
  <div class="toolbar no-print">
    <a href="{{ route('new-backend.quotations.show', $quotation->id) }}" class="btn">&lsaquo; กลับหน้ารายละเอียด</a>
    <button type="button" onclick="window.print()" class="btn btn-primary">พิมพ์เอกสาร</button>
  </div>

  <div class="sheet">
    <div class="header">
      <div>
        <div class="brand">Duck Riders development Co.LTD</div>
        <div>57/2 ม.2 ต.บางแก้ว อ.บางพลี จ.สมุทรปราการ 10540</div>
        <div>โทร: (662) 103-4404 · อีเมล: ananchai@duckriders.co.th</div>
      </div>
      <div class="doc-title">
        <h1>ใบเสนอราคา / QUOTATION</h1>
        <div><strong>เลขที่:</strong> #{{ $qtNumber }}</div>
        <div><strong>วันที่:</strong> {{ $quotation->created_at ? $quotation->created_at->format('Y-m-d') : date('Y-m-d') }}</div>
        <div><strong>สถานะ:</strong> {{ $statusLabel }}</div>
      </div>
    </div>

    <div class="grid-2">
      <div class="box">
        <div class="box-title">ข้อมูลผู้ขอใบเสนอราคา</div>
        <strong>{{ $quotation->name ?: '-' }}</strong><br>
        @if(!empty($quotation->company))
          บริษัท/หน่วยงาน: {{ $quotation->company }}<br>
        @endif
        อีเมล: {{ $quotation->email ?: '-' }}<br>
        โทร: {{ $quotation->phone ?: '-' }}
      </div>
      <div class="box">
        <div class="box-title">ข้อมูลอ้างอิงเอกสาร</div>
        <div><strong>ประเภท:</strong> {{ ($quotation->quote_type ?? 'solution') === 'product' ? 'รายการสินค้า (Product)' : 'เครื่องจักร / Solution' }}</div>
        <div><strong>รหัสสมาชิก:</strong> {{ (int)$quotation->user_id > 0 ? '#' . str_pad((string)$quotation->user_id, 5, '0', STR_PAD_LEFT) : 'Guest' }}</div>
        <div><strong>อัปเดตล่าสุด:</strong> {{ $quotation->updated_at ? $quotation->updated_at->format('Y-m-d H:i') : '-' }}</div>
      </div>
    </div>

    @if(!empty($quoteItems) && count($quoteItems) > 0)
      <table>
        <thead>
          <tr>
            <th style="width:48px;">#</th>
            <th>รายการสินค้า</th>
            <th>แบรนด์ / ประเภท</th>
            <th class="num" style="width:100px;">จำนวน</th>
          </tr>
        </thead>
        <tbody>
          @foreach($quoteItems as $idx => $qi)
            <tr>
              <td>{{ $idx + 1 }}</td>
              <td>{{ $qi['name'] ?? '-' }}</td>
              <td>{{ trim(($qi['brand'] ?? '') . (($qi['type'] ?? '') && ($qi['type'] ?? '') !== ($qi['brand'] ?? '') ? ' / ' . $qi['type'] : '')) ?: '-' }}</td>
              <td class="num">{{ (int)($qi['amount'] ?? 1) }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <table>
        <thead>
          <tr>
            <th>เครื่องจักร / Solution</th>
            <th>รายละเอียดเบื้องต้น</th>
            <th class="num" style="width:150px;">ราคาอ้างอิง</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><strong>{{ $quotation->solution_name ?: ('Solution #' . $quotation->solution_id) }}</strong></td>
            <td>{{ $quotation->solution_about ?: '-' }}</td>
            <td class="num">{{ !empty($quotation->solution_price) ? '฿' . number_format((float)$quotation->solution_price, 2) : '-' }}</td>
          </tr>
        </tbody>
      </table>
    @endif

    <div class="box-title">หมายเหตุ / ความต้องการเพิ่มเติม</div>
    <div class="note-box">{{ $quotation->detail ?: 'ไม่มีหมายเหตุเพิ่มเติม' }}</div>

    <div class="sign-grid">
      <div class="sign-box">ผู้จัดทำใบเสนอราคา / Duck Riders development Co.LTD</div>
      <div class="sign-box">ผู้อนุมัติ / ผู้ขอใบเสนอราคา</div>
    </div>

    <div class="footer-note">
      <span>เอกสารออกโดยระบบ Duckriders New Backend</span>
      <span>พิมพ์เมื่อ {{ date('Y-m-d H:i') }}</span>
    </div>
  </div>
</body>
</html>
