<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>ใบส่งสินค้า (DO) {{ $order['doNumber'] }}</title>
  <style>
    @page { size: A4 portrait; margin: 12mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Sarabun", "Tahoma", "Noto Sans Thai", Arial, sans-serif;
      background: #e9ecef;
      color: #111;
      font-size: 10pt;
    }
    .no-print {
      background: #111827;
      color: #fff;
      padding: 10px 18px;
      display: flex;
      gap: 10px;
      align-items: center;
      font-size: 13px;
    }
    .no-print button, .no-print a {
      font-size: 12px; padding: 6px 12px; border-radius: 6px; border: 0; text-decoration: none; cursor: pointer;
    }
    .no-print button { background: #059669; color: #fff; font-weight: 700; }
    .no-print a { background: #374151; color: #fff; }
    .page {
      width: 210mm;
      min-height: 273mm;
      background: #fff;
      margin: 14px auto;
      padding: 12mm;
      border: 1px solid #cbd5e1;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      page-break-after: always;
    }
    .page:last-child { page-break-after: auto; }
    .top {
      display: flex;
      justify-content: space-between;
      align-items: flex-start;
      border-bottom: 2px solid #005f2e;
      padding-bottom: 8px;
      margin-bottom: 10px;
    }
    .company-name { font-size: 14pt; font-weight: 800; color: #005f2e; }
    .company-sub { font-size: 8.8pt; color: #334155; line-height: 1.35; }
    .copy-badge {
      border: 1.5px solid #005f2e;
      color: #005f2e;
      font-weight: 800;
      padding: 3px 12px;
      font-size: 9pt;
      letter-spacing: 0.05em;
      text-align: center;
    }
    .doc-title {
      text-align: center;
      font-size: 14pt;
      font-weight: 800;
      margin: 8px 0 10px;
      letter-spacing: 0.03em;
    }
    .info-grid {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 10px;
      border: 1px solid #334155;
    }
    .info-grid td {
      padding: 5px 8px;
      vertical-align: top;
      border: 1px solid #cbd5e1;
      font-size: 9.5pt;
    }
    .items {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 14px;
    }
    .items th, .items td {
      border: 1px solid #334155;
      padding: 6px 8px;
      font-size: 9.5pt;
    }
    .items th { background: #ecfdf5; font-weight: 800; text-align: center; }
    .items td.num { text-align: center; width: 12mm; }
    .items td.qty { text-align: right; width: 20mm; }
    .items td.unit { text-align: center; width: 20mm; }
    .items tr.blank td { height: 22px; }
    .sigs {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 24px;
      margin-top: 28px;
    }
    .sig-box {
      border: 1px solid #cbd5e1;
      border-radius: 6px;
      padding: 16px 14px 12px;
      text-align: center;
      font-size: 9.2pt;
    }
    .sig-line { border-bottom: 1px dotted #111; margin: 34px 16px 6px; }
    .drd-barcode-svg { height: 24px; width: auto; margin-top: 4px; }
    @media print {
      body { background: #fff; }
      .no-print { display: none !important; }
      .page { margin: 0; border: none; width: auto; min-height: 270mm; padding: 0; }
    }
  </style>
</head>
<body>
  <div class="no-print">
    <strong>ใบส่งสินค้า (Delivery Order): {{ $order['doNumber'] }}</strong>
    <a href="{{ route('backend.drd.print_delivery_order', ['id' => $order['id'], 'copy' => 'ORIGINAL']) }}">ต้นฉบับ</a>
    <a href="{{ route('backend.drd.print_delivery_order', ['id' => $order['id'], 'copy' => 'CUSTOMER']) }}">สำเนาลูกค้า</a>
    <a href="{{ route('backend.drd.print_delivery_order', ['id' => $order['id'], 'copy' => 'BOTH']) }}">พิมพ์ทั้ง 2 ใบ</a>
    <button type="button" onclick="window.print()">พิมพ์ (Print A4)</button>
    <a href="/backend/dashboard?view=documents">กลับหน้าเอกสาร</a>
  </div>

  @foreach($pages as $copyType)
    <div class="page">
      <div>
        <div class="top">
          <div>
            <div class="company-name">{{ $company['name'] ?? 'บริษัท ดั๊ค ไรเดอร์ส ดีเวลลอปเมนท์ จำกัด' }}</div>
            <div class="company-sub">
              DUCK RIDERS DEVELOPMENT CO., LTD. (สำนักงานใหญ่)<br>
              {{ str_replace("\n", ' ', $company['addressLines'] ?? '57/2 ม.2 ต.บางแก้ว อ.บางพลี จ.สมุทรปราการ 10540') }}<br>
              โทร: {{ $company['phone'] ?? '02-103-4404' }} &nbsp;|&nbsp; เลขผู้เสียภาษี: {{ $company['taxId'] ?? '0115554009122' }}
            </div>
          </div>
          <div style="text-align:right;">
            <div class="copy-badge">{{ $copyType === 'CUSTOMER' ? 'CUSTOMER COPY / สำเนาลูกค้า' : 'ORIGINAL / ต้นฉบับ' }}</div>
            {!! $barcodeSvg !!}
          </div>
        </div>

        <div class="doc-title">DELIVERY ORDER / ใบส่งสินค้า</div>

        <table class="info-grid">
          <tr>
            <td style="width:65%;">
              <strong>CUSTOMER :</strong> {{ $order['customerName'] }}<br>
              <strong>ADDRESS :</strong> {{ $order['customerAddress'] ?: '-' }}<br>
              <strong>TEL :</strong> {{ $order['customerTel'] ?: '-' }} &nbsp;&nbsp;
              <strong>FAX :</strong> {{ $order['customerFax'] ?: '-' }}<br>
              <strong>PLACE DELIVERY :</strong> {{ $order['placeDelivery'] ?: '-' }}
            </td>
            <td style="width:35%;">
              <strong>DO. NO :</strong> {{ $order['doNumber'] }}<br>
              <strong>DATE :</strong> {{ $order['issueDate'] ? date('d/m/Y', strtotime($order['issueDate'])) : '-' }}<br>
              <strong>Ref. PO :</strong> {{ $order['refPo'] ?: '-' }}<br>
              <strong>STATUS :</strong> {{ $order['status'] }}
            </td>
          </tr>
        </table>

        <table class="items">
          <thead>
            <tr>
              <th>ITEM</th>
              <th>DESCRIPTION</th>
              <th>QTY</th>
              <th>UNIT</th>
              <th>REMARK</th>
            </tr>
          </thead>
          <tbody>
            @foreach($items as $idx => $it)
              <tr>
                <td class="num">{{ $idx + 1 }}</td>
                <td>{{ $it['description'] }}</td>
                <td class="qty">{{ rtrim(rtrim(number_format((float)$it['qty'], 2), '0'), '.') }}</td>
                <td class="unit">{{ $it['unit'] }}</td>
                <td>{{ $it['remark'] }}</td>
              </tr>
            @endforeach
            @for($b = count($items); $b < 14; $b++)
              <tr class="blank"><td></td><td></td><td></td><td></td><td></td></tr>
            @endfor
          </tbody>
        </table>

        @if(!empty($order['note']))
          <div style="font-size:9pt;margin-bottom:8px;"><strong>หมายเหตุ:</strong> {{ $order['note'] }}</div>
        @endif
      </div>

      <div class="sigs">
        <div class="sig-box">
          <div class="sig-line"></div>
          <strong>RECEIVED BY / ผู้รับสินค้า</strong><br>
          Date ........../........../..........
        </div>
        <div class="sig-box">
          <div class="sig-line"></div>
          <strong>DELIVER BY / ผู้ส่งสินค้า</strong><br>
          Date ........../........../..........
        </div>
      </div>
    </div>
  @endforeach
</body>
</html>
