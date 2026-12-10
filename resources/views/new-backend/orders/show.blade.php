@extends('new-backend.layouts.app')

@section('title', 'รายละเอียดคำสั่งซื้อ #' . ($order->order_number ?: ('OR-' . str_pad((string)$order->id, 5, '0', STR_PAD_LEFT))) . ' — Duckriders')

@section('content')
  @php
    $displayOrderNo = $order->order_number ?: ('OR-' . str_pad((string)$order->id, 5, '0', STR_PAD_LEFT));
    $statusIdx = (int) $order->status;
    $statusCfg = $orderStatusConfig[$statusIdx] ?? ['text' => 'ไม่ระบุ', 'color' => 'info'];
    $badgeClassMap = [
      0 => 'nb-badge-info',
      1 => 'nb-badge-warn',
      2 => 'nb-badge-forest',
      3 => 'nb-badge-ok',
      4 => 'nb-badge-danger',
    ];
    $badgeClass = $badgeClassMap[$statusIdx] ?? 'nb-badge-neutral';
  @endphp

  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">คำสั่งซื้อ #{{ $displayOrderNo }}</h1>
      <p class="nb-page-sub">สร้างเมื่อ {{ $order->created_at ? $order->created_at->format('Y-m-d H:i') : '-' }} · อัปเดตล่าสุด {{ $order->updated_at ? $order->updated_at->format('Y-m-d H:i') : '-' }}</p>
    </div>
    <div class="nb-head-tools">
      <span class="nb-badge {{ $badgeClass }}">{{ $statusCfg['text'] }}</span>
      <a href="{{ route('new-backend.orders.print', $order->id) }}" target="_blank" class="nb-btn nb-btn-forest">พิมพ์เอกสาร</a>
      <a href="{{ route('new-backend.orders.edit', $order->id) }}" class="nb-btn nb-btn-primary">แก้ไข</a>
      <form method="POST" action="{{ route('new-backend.orders.destroy', $order->id) }}" style="margin:0;" onsubmit="return confirm('ยืนยันการลบคำสั่งซื้อนี้?');">
        @csrf
        @method('DELETE')
        <button type="submit" class="nb-btn" style="border-color:#FECACA;color:#B91C1C;background:#FEF2F2;">ลบ</button>
      </form>
      <a href="{{ route('new-backend.orders') }}" class="nb-btn">กลับหน้ารายการ</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif

  <div style="display:grid;grid-template-columns:repeat(auto-fit, minmax(260px, 1fr));gap:16px;margin-bottom:16px;">
    <div class="nb-card">
      <div style="font-size:12px;font-weight:700;color:var(--ink-muted);margin-bottom:8px;">ผู้ขาย (FROM)</div>
      <div style="font-weight:700;font-size:15px;margin-bottom:4px;">Duck Riders development Co.LTD</div>
      <div style="font-size:13.5px;color:var(--ink-secondary);line-height:1.6;">
        57/2 ม.2 ต.บางแก้ว อ.บางพลี จ.สมุทรปราการ 10540<br>
        โทร: (662) 103-4404<br>
        อีเมล: ananchai@duckriders.co.th
      </div>
    </div>

    <div class="nb-card">
      <div style="font-size:12px;font-weight:700;color:var(--ink-muted);margin-bottom:8px;">ผู้รับสินค้า / ที่อยู่จัดส่ง (TO)</div>
      <div style="font-weight:700;font-size:15px;margin-bottom:4px;">{{ trim($order->first_name . ' ' . $order->last_name) ?: '-' }}</div>
      <div style="font-size:13.5px;color:var(--ink-secondary);line-height:1.6;">
        {{ $order->address1 ?: '-' }}<br>
        @if(!empty($order->address2) || !empty($order->address3))
          {{ trim($order->address2 . ' ' . $order->address3) }}<br>
        @endif
        @if(!empty($order->postcode))
          รหัสไปรษณีย์: {{ $order->postcode }}<br>
        @endif
        โทร: {{ $order->phone ?: '-' }}<br>
        อีเมล: {{ $order->email ?: '-' }}
      </div>
    </div>

    <div class="nb-card">
      <div style="font-size:12px;font-weight:700;color:var(--ink-muted);margin-bottom:8px;">ข้อมูลอ้างอิง</div>
      <div style="font-size:13.5px;color:var(--ink-secondary);line-height:1.7;">
        <div><strong>Order ID:</strong> #{{ $displayOrderNo }}</div>
        <div><strong>รหัสสมาชิก:</strong> {{ (int)$order->user_id > 0 ? '#' . str_pad((string)$order->user_id, 5, '0', STR_PAD_LEFT) : 'Guest / ไม่ระบุ' }}</div>
        <div><strong>Staff ID:</strong> {{ (int)$order->staff_id > 0 ? '#' . $order->staff_id : '-' }}</div>
        <div><strong>วันที่สั่งซื้อ:</strong> {{ $order->created_at ? $order->created_at->format('Y-m-d') : '-' }}</div>
        <div><strong>บัญชีรับโอน:</strong> กสิกรไทย XXX-X-X2664-X</div>
      </div>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:16px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">รายการสินค้าในคำสั่งซื้อ ({{ $items->count() }} รายการ)</h2>
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>ชื่อสินค้า</th>
            <th>รุ่น (Model)</th>
            <th>แบรนด์ / ประเภท</th>
            <th style="text-align:right;">จำนวน</th>
            <th style="text-align:right;">ราคาต่อหน่วย</th>
            <th style="text-align:right;">ราคารวม</th>
          </tr>
        </thead>
        <tbody>
          @forelse($items as $idx => $item)
            <tr>
              <td>{{ $idx + 1 }}</td>
              <td><strong>{{ $item->product_name ?: ('สินค้า #' . $item->product_id) }}</strong></td>
              <td>{{ $item->model_name ?: '-' }}</td>
              <td>{{ trim(($item->brand_name ?? '') . (($item->type_name ?? '') ? ' / ' . $item->type_name : '')) ?: '-' }}</td>
              <td style="text-align:right;">{{ (int)$item->amount }}</td>
              <td style="text-align:right;">฿{{ number_format((float)$item->price, 2) }}</td>
              <td style="text-align:right;"><strong>฿{{ number_format((float)$item->price * (int)$item->amount, 2) }}</strong></td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--ink-muted);padding:20px;">ไม่มีรายการสินค้าในคำสั่งซื้อนี้</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">หลักฐานการชำระเงิน</h2>
      @if(!empty($order->img_pay_slip))
        <img src="/imgs/pay_slip/{{ basename($order->img_pay_slip) }}" alt="หลักฐานการโอนเงิน" style="max-width:100%;max-height:320px;border-radius:12px;border:1px solid var(--border-subtle);">
        <div style="font-size:12px;color:var(--ink-muted);margin-top:8px;">ไฟล์: {{ basename($order->img_pay_slip) }}</div>
      @else
        <div style="padding:24px;border-radius:14px;background:var(--bg-subtle);border:1px dashed var(--border-strong);text-align:center;color:var(--ink-muted);font-size:13.5px;">
          ยังไม่มีสลิปแนบการโอนเงิน
        </div>
      @endif
    </div>

    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">สรุปยอด & อัปเดตสถานะ</h2>
      <div style="background:var(--bg-subtle);border-radius:14px;padding:14px 16px;margin-bottom:16px;">
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:14px;">
          <span style="color:var(--ink-muted);">ยอดรวมสินค้า</span>
          <strong>฿{{ number_format((float)$order->sub_total, 2) }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:14px;">
          <span style="color:var(--ink-muted);">ภาษีมูลค่าเพิ่ม (7%)</span>
          <strong>฿{{ number_format((float)$order->vat, 2) }}</strong>
        </div>
        <div style="display:flex;justify-content:space-between;margin-bottom:6px;font-size:14px;">
          <span style="color:var(--ink-muted);">ค่าจัดส่ง</span>
          <strong>฿0.00</strong>
        </div>
        <div style="display:flex;justify-content:space-between;padding-top:10px;border-top:1px solid var(--border-subtle);font-size:18px;">
          <span>รวมทั้งสิ้น</span>
          <strong style="color:var(--brand-forest);">฿{{ number_format((float)$order->total_cost, 2) }}</strong>
        </div>
      </div>

      <form method="POST" action="{{ route('new-backend.orders.status', $order->id) }}">
        @csrf
        <div class="nb-field" style="margin-bottom:12px;">
          <label for="order_status_select">เปลี่ยนสถานะคำสั่งซื้อ</label>
          <select id="order_status_select" name="status">
            @foreach($orderStatusConfig as $idx => $cfg)
              <option value="{{ $idx }}" {{ (int)$order->status === (int)$idx ? 'selected' : '' }}>{{ $cfg['text'] }}</option>
            @endforeach
          </select>
        </div>
        <button type="submit" class="nb-btn nb-btn-forest" style="width:100%;">บันทึกสถานะคำสั่งซื้อ</button>
      </form>
    </div>
  </div>
@endsection
