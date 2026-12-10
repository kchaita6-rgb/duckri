@extends('new-backend.layouts.app')

@section('title', 'ใบเสนอราคา #QT-' . str_pad((string)$quotation->id, 5, '0', STR_PAD_LEFT) . ' — Duckriders')

@section('content')
  @php
    $qtNumber = 'QT-' . str_pad((string)$quotation->id, 5, '0', STR_PAD_LEFT);
    $statusInt = (int) $quotation->status;
    $statusLabel = $statusInt === 1 ? 'ส่งใบเสนอราคาแล้ว' : ($statusInt === 2 ? 'ยกเลิก' : 'รอดำเนินการ');
    $badgeClass = $statusInt === 1 ? 'nb-badge-ok' : ($statusInt === 2 ? 'nb-badge-danger' : 'nb-badge-warn');
  @endphp

  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">ใบเสนอราคา #{{ $qtNumber }}</h1>
      <p class="nb-page-sub">สร้างเมื่อ {{ $quotation->created_at ? $quotation->created_at->format('Y-m-d H:i') : '-' }} · อัปเดตล่าสุด {{ $quotation->updated_at ? $quotation->updated_at->format('Y-m-d H:i') : '-' }}</p>
    </div>
    <div class="nb-head-tools">
      <span class="nb-badge {{ $badgeClass }}">{{ $statusLabel }}</span>
      <a href="{{ route('new-backend.quotations.print', $quotation->id) }}" target="_blank" class="nb-btn nb-btn-forest">พิมพ์เอกสาร</a>
      <a href="{{ route('new-backend.quotations.edit', $quotation->id) }}" class="nb-btn nb-btn-primary">แก้ไข</a>
      <form method="POST" action="{{ route('new-backend.quotations.destroy', $quotation->id) }}" style="margin:0;" onsubmit="return confirm('ยืนยันการลบใบเสนอราคานี้?');">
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

  <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:16px;">
    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">ข้อมูลผู้ขอใบเสนอราคา</h2>
      <div style="font-size:13.5px;color:var(--ink-secondary);line-height:1.8;">
        <div><strong>ชื่อผู้ขอ:</strong> {{ $quotation->name ?: '-' }}</div>
        <div><strong>บริษัท / หน่วยงาน:</strong> {{ $quotation->company ?: '-' }}</div>
        <div><strong>อีเมล:</strong> {{ $quotation->email ?: '-' }}</div>
        <div><strong>เบอร์โทรศัพท์:</strong> {{ $quotation->phone ?: '-' }}</div>
        <div><strong>รหัสสมาชิก:</strong> {{ (int)$quotation->user_id > 0 ? '#' . str_pad((string)$quotation->user_id, 5, '0', STR_PAD_LEFT) : 'ไม่พบ / Guest' }}</div>
      </div>
    </div>

    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">สถานะ & ประเภทคำขอ</h2>
      <div style="font-size:13.5px;color:var(--ink-secondary);margin-bottom:14px;">
        <div><strong>ประเภท:</strong> {{ ($quotation->quote_type ?? 'solution') === 'product' ? 'รายการสินค้า (Product)' : 'เครื่องจักร / Solution' }}</div>
        <div><strong>สถานะปัจจุบัน:</strong> <span class="nb-badge {{ $badgeClass }}">{{ $statusLabel }}</span></div>
      </div>

      <form method="POST" action="{{ route('new-backend.quotations.status', $quotation->id) }}">
        @csrf
        <div class="nb-field" style="margin-bottom:12px;">
          <label for="quotation_status_select">เปลี่ยนสถานะใบเสนอราคา</label>
          <select id="quotation_status_select" name="status">
            <option value="0" {{ $statusInt === 0 ? 'selected' : '' }}>รอดำเนินการ</option>
            <option value="1" {{ $statusInt === 1 ? 'selected' : '' }}>ส่งใบเสนอราคาแล้ว</option>
            <option value="2" {{ $statusInt === 2 ? 'selected' : '' }}>ยกเลิก</option>
          </select>
        </div>
        <button type="submit" class="nb-btn nb-btn-forest" style="width:100%;">บันทึกสถานะ</button>
      </form>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:16px;">
    @if(!empty($quoteItems) && count($quoteItems) > 0)
      <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">รายการสินค้าที่ขอใบเสนอราคา ({{ count($quoteItems) }} รายการ)</h2>
      <div class="nb-table-wrap">
        <table class="nb-table">
          <thead>
            <tr>
              <th style="width:60px;">#</th>
              <th>ชื่อสินค้า</th>
              <th>แบรนด์ / ประเภท</th>
              <th style="text-align:right;width:120px;">จำนวน</th>
            </tr>
          </thead>
          <tbody>
            @foreach($quoteItems as $idx => $qi)
              <tr>
                <td>{{ $idx + 1 }}</td>
                <td><strong>{{ $qi['name'] ?? '-' }}</strong></td>
                <td>{{ trim(($qi['brand'] ?? '') . (($qi['type'] ?? '') && ($qi['type'] ?? '') !== ($qi['brand'] ?? '') ? ' / ' . $qi['type'] : '')) ?: '-' }}</td>
                <td style="text-align:right;font-weight:700;">{{ (int)($qi['amount'] ?? 1) }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">เครื่องจักร / Solution ที่สนใจ</h2>
      <div style="padding:16px;border-radius:14px;background:var(--bg-subtle);border:1px solid var(--border-subtle);">
        <div style="font-size:16px;font-weight:700;color:var(--brand-forest);">{{ $quotation->solution_name ?: ('Solution #' . $quotation->solution_id) }}</div>
        @if(!empty($quotation->solution_price))
          <div style="font-size:13.5px;color:var(--ink-secondary);margin-top:4px;">ราคาอ้างอิง: ฿{{ number_format((float)$quotation->solution_price, 2) }}</div>
        @endif
        @if(!empty($quotation->solution_about))
          <div style="font-size:13px;color:var(--ink-muted);margin-top:6px;">{{ $quotation->solution_about }}</div>
        @endif
      </div>
    @endif
  </div>

  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 10px;">หมายเหตุ / รายละเอียดจากผู้ขอ</h2>
    <div style="padding:14px;border-radius:12px;background:var(--bg-subtle);color:var(--ink-secondary);font-size:13.5px;white-space:pre-line;">{{ $quotation->detail ?: 'ไม่มีหมายเหตุเพิ่มเติม' }}</div>
  </div>
@endsection
