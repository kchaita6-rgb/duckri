<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <title>Service Report {{ $report['reportNo'] }}</title>
  <style>
    @page { size: A4 portrait; margin: 11mm; }
    * { box-sizing: border-box; }
    body {
      margin: 0;
      font-family: "Sarabun", "Tahoma", "Noto Sans Thai", Arial, sans-serif;
      background: #e9ecef;
      color: #111;
      font-size: 9.5pt;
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
    .no-print button, .no-print a { font-size: 12px; padding: 6px 12px; border-radius: 6px; border: 0; text-decoration: none; cursor: pointer; }
    .no-print button { background: #059669; color: #fff; font-weight: 700; }
    .no-print a { background: #374151; color: #fff; }
    .page {
      width: 210mm;
      min-height: 275mm;
      background: #fff;
      margin: 14px auto;
      padding: 10mm;
      border: 1px solid #cbd5e1;
    }
    .hdr {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 2px solid #005f2e;
      padding-bottom: 6px;
      margin-bottom: 8px;
    }
    .hdr h1 { margin: 0; font-size: 13pt; color: #005f2e; }
    table { width: 100%; border-collapse: collapse; margin-bottom: 8px; }
    th, td { border: 1px solid #334155; padding: 4px 6px; vertical-align: top; }
    th { background: #ecfdf5; font-weight: 700; }
    .chk {
      display: inline-block;
      margin-right: 14px;
      font-weight: 600;
    }
    .box {
      display: inline-block;
      width: 11px;
      height: 11px;
      border: 1px solid #000;
      text-align: center;
      line-height: 10px;
      font-size: 9px;
      margin-right: 4px;
    }
    .drd-barcode-svg { height: 22px; width: auto; }
    .sigs { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 16px; }
    .sig { border: 1px solid #334155; padding: 10px; text-align: center; }
    .sig-line { border-bottom: 1px dotted #111; margin: 32px 24px 6px; }
    @media print {
      body { background: #fff; }
      .no-print { display: none !important; }
      .page { margin: 0; border: none; width: auto; min-height: auto; padding: 0; }
    }
  </style>
</head>
<body>
  <div class="no-print">
    <strong>Service Report: {{ $report['reportNo'] }}</strong>
    <button type="button" onclick="window.print()">พิมพ์ (Print A4)</button>
    <a href="/backend/dashboard?view=documents">กลับหน้าเอกสาร</a>
  </div>
  <div class="page">
    <div class="hdr">
      <div>
        <h1>DUCK RIDERS DEVELOPMENT CO., LTD. [SERVICE REPORT]</h1>
        <div style="font-size:8.5pt;color:#334155;">{{ str_replace("\n", ' ', $company['addressLines'] ?? '57/2 ม.2 ต.บางแก้ว อ.บางพลี จ.สมุทรปราการ 10540') }} | โทร: {{ $company['phone'] ?? '02-103-4404' }}</div>
      </div>
      <div style="text-align:right;">
        <div><strong>Report No. :</strong> {{ $report['reportNo'] }}</div>
        {!! $barcodeSvg !!}
      </div>
    </div>

    <table>
      <tr>
        <td style="width:60%;"><strong>Customer Name:</strong> {{ $report['customerName'] }}</td>
        <td style="width:40%;"><strong>Requested By:</strong> {{ $report['requestedBy'] ?: '-' }}</td>
      </tr>
      <tr>
        <td><strong>Address:</strong> {{ $report['address'] ?: '-' }}</td>
        <td><strong>Telephone:</strong> {{ $report['telephone'] ?: '-' }}</td>
      </tr>
      <tr>
        <td><strong>Type of Machine:</strong> {{ $report['machineType'] ?: '-' }}</td>
        <td><strong>Machine No.:</strong> {{ $report['machineNo'] ?: '-' }}</td>
      </tr>
      <tr>
        <td colspan="2"><strong>Detail:</strong> {{ $report['machineDetail'] ?: '-' }}</td>
      </tr>
      <tr>
        <td colspan="2">
          <strong>Purpose of Visit:</strong>&nbsp;
          @foreach(['INSTALLATION'=>'Installation','IMPROVE'=>'Improve','REPAIR'=>'Repair','CHECK'=>'Check','MODIFY'=>'Modify','OTHER'=>'Other'] as $pk => $pl)
            <span class="chk"><span class="box">{{ in_array($pk, $purposes, true) ? '✓' : '' }}</span>{{ $pl }}</span>
          @endforeach
        </td>
      </tr>
    </table>

    <table>
      <thead>
        <tr>
          <th style="width:8%;">No.</th>
          <th style="width:46%;">Cause / Working Detail</th>
          <th style="width:14%;">Date</th>
          <th style="width:10%;">Start</th>
          <th style="width:10%;">Finish</th>
          <th style="width:12%;">Status</th>
        </tr>
      </thead>
      <tbody>
        @foreach($logs as $idx => $lg)
          <tr>
            <td style="text-align:center;">{{ $idx + 1 }}</td>
            <td>{{ $lg['description'] }}</td>
            <td style="text-align:center;">{{ $lg['workDate'] ? date('d/m/Y', strtotime($lg['workDate'])) : '-' }}</td>
            <td style="text-align:center;">{{ $lg['startTime'] ?: '-' }}</td>
            <td style="text-align:center;">{{ $lg['finishTime'] ?: '-' }}</td>
            <td style="text-align:center;">{{ !empty($lg['isComplete']) ? 'Complete' : 'Not Complete' }}</td>
          </tr>
        @endforeach
        @for($b = count($logs); $b < 10; $b++)
          <tr style="height:22px;"><td></td><td></td><td></td><td></td><td></td><td></td></tr>
        @endfor
      </tbody>
    </table>

    <table>
      <thead>
        <tr>
          <th style="width:35%;">Part Name</th>
          <th style="width:25%;">Part No.</th>
          <th style="width:12%;">QTY / PC</th>
          <th style="width:28%;">Note</th>
        </tr>
      </thead>
      <tbody>
        @foreach($partsUsed as $pt)
          <tr>
            <td>{{ $pt['partName'] ?? '' }}</td>
            <td>{{ $pt['partNo'] ?? '' }}</td>
            <td style="text-align:center;">{{ $pt['qty'] ?? '' }}</td>
            <td>{{ $pt['note'] ?? '' }}</td>
          </tr>
        @endforeach
        @for($b = count($partsUsed); $b < 6; $b++)
          <tr style="height:20px;"><td></td><td></td><td></td><td></td></tr>
        @endfor
      </tbody>
    </table>

    <table>
      <tr>
        <td style="width:50%;">
          <strong>Part Fee:</strong>&nbsp;
          <span class="chk"><span class="box">{{ $report['partFeeType'] === 'CHARGE' ? '✓' : '' }}</span>Charge</span>
          <span class="chk"><span class="box">{{ $report['partFeeType'] === 'FREE' ? '✓' : '' }}</span>Free of Charge</span>
        </td>
        <td style="width:50%;">
          <strong>Service Fee:</strong>&nbsp;
          <span class="chk"><span class="box">{{ $report['serviceFeeType'] === 'CHARGE' ? '✓' : '' }}</span>Charge</span>
          <span class="chk"><span class="box">{{ $report['serviceFeeType'] === 'FREE' ? '✓' : '' }}</span>Free of Charge</span>
        </td>
      </tr>
    </table>

    <div class="sigs">
      <div class="sig">
        <div class="sig-line"></div>
        <strong>Service Engineer</strong><br>
        {{ $report['serviceEngineerName'] ?: '(................................................)' }}
      </div>
      <div class="sig">
        <div class="sig-line"></div>
        <strong>Check and Accepted By (Authorized Signature)</strong><br>
        {{ $report['acceptedByName'] ?: '(................................................)' }}
      </div>
    </div>
  </div>
</body>
</html>
