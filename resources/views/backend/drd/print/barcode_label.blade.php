<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Barcode Label 80x50mm — {{ $tpl['label'] }}</title>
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
      position: sticky;
      top: 0;
      z-index: 10;
      background: #111827;
      color: #fff;
      padding: 10px 16px;
      display: flex;
      gap: 10px;
      align-items: center;
      flex-wrap: wrap;
      font-size: 13px;
    }
    .no-print button, .no-print a, .no-print select, .no-print input {
      font-size: 12px;
      padding: 6px 10px;
      border-radius: 6px;
      border: 1px solid #4b5563;
    }
    .no-print button {
      background: #059669;
      color: #fff;
      border-color: #059669;
      font-weight: 700;
      cursor: pointer;
    }
    .no-print a {
      background: #374151;
      color: #fff;
      text-decoration: none;
    }
    .sheet-wrap {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      padding: 18px;
    }
    .sticker {
      width: 80mm;
      height: 50mm;
      background: #fff;
      padding: 2.6mm 3mm;
      border: 1px solid #111;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      overflow: hidden;
      page-break-after: always;
    }
    .sticker:last-child { page-break-after: auto; }
    .hdr {
      text-align: center;
      font-size: 9.2pt;
      font-weight: 800;
      border-bottom: 0.9pt solid #000;
      padding-bottom: 1mm;
      margin-bottom: 1mm;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }
    .rows {
      width: 100%;
      border-collapse: collapse;
      font-size: 7.4pt;
      line-height: 1.22;
    }
    .rows td {
      padding: 0.4mm 0.6mm;
      vertical-align: top;
    }
    .rows td.lbl {
      width: 21mm;
      font-weight: 700;
      white-space: nowrap;
    }
    .rows td.sep { width: 2mm; }
    .rows td.val {
      font-weight: 600;
      word-break: break-word;
    }
    .barcode-box {
      text-align: center;
      margin-top: 0.8mm;
      padding-top: 0.6mm;
      border-top: 0.5pt dashed #888;
    }
    .drd-barcode-svg {
      width: 100%;
      max-width: 72mm;
      height: 12.5mm;
      display: block;
      margin: 0 auto;
    }
    @media print {
      body { background: #fff; }
      .no-print { display: none !important; }
      .sheet-wrap { padding: 0; gap: 0; display: block; }
      .sticker { border: none; margin: 0; }
    }
  </style>
</head>
<body>
  <div class="no-print">
    <strong>ป้ายสติกเกอร์บาร์โค้ด 80×50 mm (Code 128)</strong>
    <form method="get" action="{{ route('backend.drd.print_barcode') }}" style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">
      <select name="template" onchange="this.form.submit()">
        @foreach($templates as $key => $t)
          <option value="{{ $key }}" {{ $key === $tplKey ? 'selected' : '' }}>{{ $t['label'] }}</option>
        @endforeach
      </select>
      <input type="text" name="customer" value="{{ $customer }}" placeholder="Customer" style="width:140px;">
      <input type="text" name="refNo" value="{{ $refNo }}" placeholder="{{ $tpl['refLabel'] }}" style="width:110px;">
      <input type="text" name="partName" value="{{ $partName }}" placeholder="Part Name" style="width:140px;">
      <input type="text" name="drawingNo" value="{{ $drawingNo }}" placeholder="Drawing No." style="width:110px;">
      <input type="text" name="qty" value="{{ $qty }}" placeholder="Qty" style="width:48px;">
      <input type="text" name="unit" value="{{ $unit }}" placeholder="Unit" style="width:48px;">
      <input type="text" name="deliveryDate" value="{{ $deliveryDate }}" placeholder="DD/MM/YYYY" style="width:90px;">
      <select name="barcodeBy">
        <option value="AUTO" {{ strtoupper(request('barcodeBy','AUTO')) === 'AUTO' ? 'selected' : '' }}>BC: Auto (PO/Drawing)</option>
        <option value="DRAWING" {{ strtoupper(request('barcodeBy','')) === 'DRAWING' ? 'selected' : '' }}>BC: Drawing No.</option>
        <option value="JOBCODE" {{ strtoupper(request('barcodeBy','')) === 'JOBCODE' ? 'selected' : '' }}>BC: Job Code</option>
      </select>
      <input type="number" name="copies" min="1" max="50" value="{{ $copies }}" style="width:52px;" title="จำนวนดวง">
      <button type="submit" style="background:#2563eb;border-color:#2563eb;">อัปเดต</button>
    </form>
    <button type="button" onclick="window.print()">พิมพ์ (Print 80×50)</button>
    <a href="/backend/dashboard?view=documents">กลับหน้าเอกสาร</a>
  </div>

  <div class="sheet-wrap">
    @for($i = 0; $i < $copies; $i++)
      <div class="sticker">
        <div>
          <div class="hdr">{{ $tpl['header'] }}</div>
          <table class="rows">
            <tr>
              <td class="lbl">Customer</td><td class="sep">:</td>
              <td class="val">{{ $customer ?: '-' }}</td>
            </tr>
            <tr>
              <td class="lbl">{{ $tpl['refLabel'] }}</td><td class="sep">:</td>
              <td class="val">{{ $refNo ?: '-' }}</td>
            </tr>
            <tr>
              <td class="lbl">Part Name</td><td class="sep">:</td>
              <td class="val">{{ \Illuminate\Support\Str::limit($partName ?: '-', 62) }}</td>
            </tr>
            <tr>
              <td class="lbl">Drawing No.</td><td class="sep">:</td>
              <td class="val">{{ $drawingNo ?: '-' }}</td>
            </tr>
            <tr>
              <td class="lbl">Qty / Date</td><td class="sep">:</td>
              <td class="val">{{ $qty }} {{ $unit }} &nbsp;|&nbsp; {{ $deliveryDate ?: '-' }}</td>
            </tr>
          </table>
        </div>
        <div class="barcode-box">
          {!! $barcodeSvg !!}
        </div>
      </div>
    @endfor
  </div>
</body>
</html>
