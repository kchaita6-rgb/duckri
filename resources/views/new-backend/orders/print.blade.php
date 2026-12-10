<!doctype html>
<html lang="th">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  @php
    $displayOrderNo = $order->order_number ?: ('OR-' . str_pad((string)$order->id, 5, '0', STR_PAD_LEFT));
    $statusCfg = $orderStatusConfig[(int)$order->status] ?? ['text' => 'ไม่ระบุ'];
  @endphp
  <title>ใบสั่งซื้อ / ใบแจ้งหนี้ #{{ $displayOrderNo }} — Duckriders</title>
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
    .totals { width: 300px; margin-left: auto; }
    .totals td { border-bottom: 1px solid #E1E7E0; padding: 6px 8px; }
    .totals tr.grand td { font-size: 16px; font-weight: 800; border-top: 2px solid #111C15; border-bottom: none; color: #02521C; }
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
    <a href="{{ route('new-backend.orders.show', $order->id) }}" class="btn">&lsaquo; กลับหน้ารายละเอียด</a>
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
        <h1>ใบสั่งซื้อ / INVOICE</h1>
        <div><strong>เลขที่:</strong> #{{ $displayOrderNo }}</div>
        <div><strong>วันที่:</strong> {{ $order->created_at ? $order->created_at->format('Y-m-d') : date('Y-m-d') }}</div>
        <div><strong>สถานะ:</strong> {{ $statusCfg['text'] }}</div>
      </div>
    </div>

    <div class="grid-2">
      <div class="box">
        <div class="box-title">ข้อมูลลูกค้า / ที่อยู่จัดส่ง</div>
        <strong>{{ trim($order->first_name . ' ' . $order->last_name) ?: '-' }}</strong><br>
        {{ $order->address1 ?: '-' }}<br>
        @if(!empty($order->address2) || !empty($order->address3))
          {{ trim($order->address2 . ' ' . $order->address3) }}<br>
        @endif
        @if(!empty($order->postcode))
          รหัสไปรษณีย์: {{ $order->postcode }}<br>
        @endif
        โทร: {{ $order->phone ?: '-' }} · อีเมล: {{ $order->email ?: '-' }}
      </div>
      <div class="box">
        <div class="box-title">รายละเอียดการชำระเงิน</div>
        <div><strong>รหัสสมาชิก:</strong> {{ (int)$order->user_id > 0 ? '#' . str_pad((string)$order->user_id, 5, '0', STR_PAD_LEFT) : 'Guest' }}</div>
        <div><strong>บัญชีธนาคาร:</strong> กสิกรไทย XXX-X-X2664-X</div>
        <div><strong>อัปเดตล่าสุด:</strong> {{ $order->updated_at ? $order->updated_at->format('Y-m-d H:i') : '-' }}</div>
        <div><strong>หลักฐานการโอน:</strong> {{ !empty($order->img_pay_slip) ? basename($order->img_pay_slip) : 'ยังไม่ได้แนบสลิป' }}</div>
      </div>
    </div>

    <table>
      <thead>
        <tr>
          <th style="width:48px;">#</th>
          <th>รายการสินค้า</th>
          <th>รุ่น</th>
          <th class="num" style="width:80px;">จำนวน</th>
          <th class="num" style="width:120px;">ราคา/หน่วย</th>
          <th class="num" style="width:130px;">จำนวนเงิน</th>
        </tr>
      </thead>
      <tbody>
        @forelse($items as $idx => $item)
          <tr>
            <td>{{ $idx + 1 }}</td>
            <td>{{ $item->product_name ?: ('สินค้า #' . $item->product_id) }}</td>
            <td>{{ $item->model_name ?: '-' }}</td>
            <td class="num">{{ (int)$item->amount }}</td>
            <td class="num">฿{{ number_format((float)$item->price, 2) }}</td>
            <td class="num">฿{{ number_format((float)$item->price * (int)$item->amount, 2) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="6" style="text-align:center;color:#5B6B60;">ไม่มีรายการสินค้า</td>
          </tr>
        @endforelse
      </tbody>
    </table>

    <table class="totals">
      <tr>
        <td>ราคารวม (Subtotal)</td>
        <td class="num">฿{{ number_format((float)$order->sub_total, 2) }}</td>
      </tr>
      <tr>
        <td>ภาษีมูลค่าเพิ่ม (VAT 7%)</td>
        <td class="num">฿{{ number_format((float)$order->vat, 2) }}</td>
      </tr>
      <tr>
        <td>ค่าจัดส่ง</td>
        <td class="num">฿0.00</td>
      </tr>
      <tr class="grand">
        <td>ยอดรวมสุทธิ</td>
        <td class="num">฿{{ number_format((float)$order->total_cost, 2) }}</td>
      </tr>
    </table>

    <div class="footer-note">
      <span>เอกสารออกโดยระบบ Duckriders New Backend</span>
      <span>พิมพ์เมื่อ {{ date('Y-m-d H:i') }}</span>
    </div>
  </div>
</body>
</html>
