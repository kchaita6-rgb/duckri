@extends('new-backend.layouts.app')

@section('title', 'คำสั่งซื้อ & ใบเสนอราคา — Duckriders')

@push('styles')
<style>
  .nb-kpi-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
    gap: 12px;
    margin-bottom: 18px;
  }
  .nb-kpi-card {
    background: var(--bg-surface);
    border: 1px solid var(--border-subtle);
    border-radius: 18px;
    padding: 14px 16px;
    box-shadow: var(--shadow-card);
  }
  .nb-kpi-label { font-size: 12px; font-weight: 600; color: var(--ink-muted); }
  .nb-kpi-value { font-size: 24px; font-weight: 800; margin-top: 4px; color: var(--ink-primary); }
  .nb-filter-bar {
    display: flex;
    flex-wrap: wrap;
    gap: 10px;
    align-items: flex-end;
    padding: 14px;
    border-radius: 16px;
    background: var(--bg-subtle);
    border: 1px solid var(--border-subtle);
    margin-bottom: 14px;
  }
  .nb-filter-group { display: flex; flex-direction: column; gap: 4px; }
  .nb-filter-group label { font-size: 12px; font-weight: 600; color: var(--ink-secondary); }
  .nb-filter-input, .nb-filter-select {
    height: 36px;
    padding: 0 11px;
    border-radius: 10px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-surface);
    font-family: inherit;
    font-size: 13px;
    color: var(--ink-primary);
  }
  .nb-status-checks { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
  .nb-check-pill {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 10px;
    border-radius: 999px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-surface);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
  }
  .nb-actions-cell { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .nb-btn-sm { height: 30px; padding: 0 11px; font-size: 12px; }
  .nb-btn-danger-outline {
    border-color: #FECACA;
    color: #B91C1C;
    background: #FEF2F2;
  }
  .nb-btn-danger-outline:hover { background: #FEE2E2; }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">คำสั่งซื้อ & ใบเสนอราคา</h1>
      <p class="nb-page-sub">จัดการคำสั่งซื้อสินค้า คำขอใบเสนอราคา พิมพ์เอกสาร และติดตามสถานะแบบครบวงจร</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.quotations') }}" class="nb-btn">หน้ารวมใบเสนอราคา</a>
      <a href="{{ route('new-backend.quotations.create') }}" class="nb-btn nb-btn-forest">+ สร้างใบเสนอราคา</a>
      <a href="{{ route('new-backend.orders.create') }}" class="nb-btn nb-btn-primary">+ สร้างคำสั่งซื้อ</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif

  <div class="nb-kpi-grid nb-stagger">
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ออเดอร์ทั้งหมด</div>
      <div class="nb-kpi-value">{{ $orderCounts['all'] ?? 0 }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ออเดอร์ใหม่ (0)</div>
      <div class="nb-kpi-value" style="color:var(--status-info);">{{ $orderCounts[0] ?? 0 }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ชำระเงินแล้ว (1)</div>
      <div class="nb-kpi-value" style="color:var(--status-warn);">{{ $orderCounts[1] ?? 0 }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">เตรียมสินค้า / จัดส่ง (2-3)</div>
      <div class="nb-kpi-value" style="color:var(--brand-forest);">{{ ($orderCounts[2] ?? 0) + ($orderCounts[3] ?? 0) }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ใบเสนอราคารอดำเนินการ</div>
      <div class="nb-kpi-value" style="color:var(--brand-amber);">{{ $quoteCounts[0] ?? 0 }} <span style="font-size:13px;font-weight:600;color:var(--ink-muted);">/ {{ $quoteCounts['all'] ?? 0 }}</span></div>
    </div>
  </div>

  {{-- Orders Section --}}
  <div class="nb-card" style="margin-bottom:18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
      <h2 style="font-size:17px;font-weight:700;margin:0;">รายการสั่งซื้อสินค้า ({{ $orders->total() }})</h2>
      <a href="{{ route('new-backend.orders.create') }}" class="nb-btn nb-btn-sm nb-btn-primary">+ เพิ่มคำสั่งซื้อ</a>
    </div>

    <form method="GET" action="{{ route('new-backend.orders') }}" class="nb-filter-bar">
      @if(($filters['quote_q'] ?? '') !== '')
        <input type="hidden" name="quote_q" value="{{ $filters['quote_q'] }}">
      @endif
      @if(($filters['quote_status'] ?? '-1') !== '-1')
        <input type="hidden" name="quote_status" value="{{ $filters['quote_status'] }}">
      @endif

      <div class="nb-filter-group" style="flex:1;min-width:210px;">
        <label for="order-search">ค้นหา (เลขที่ออเดอร์ / ชื่อลูกค้า)</label>
        <input id="order-search" type="text" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="#OR-00001 หรือชื่อลูกค้า" class="nb-filter-input">
      </div>
      <div class="nb-filter-group">
        <label for="date-from">ตั้งแต่วันที่</label>
        <input id="date-from" type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="nb-filter-input">
      </div>
      <div class="nb-filter-group">
        <label for="date-to">ถึงวันที่</label>
        <input id="date-to" type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="nb-filter-input">
      </div>
      <div class="nb-filter-group" style="flex-basis:100%;">
        <label>กรองสถานะออเดอร์</label>
        <div class="nb-status-checks">
          @foreach($orderStatusConfig as $idx => $cfg)
            <label class="nb-check-pill">
              <input type="checkbox" name="statuses[]" value="{{ $idx }}" {{ in_array((int)$idx, $filters['statuses'] ?? [], true) ? 'checked' : '' }}>
              <span>{{ $cfg['text'] }}</span>
            </label>
          @endforeach
        </div>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-sm nb-btn-forest">กรองรายการ</button>
        <a href="{{ route('new-backend.orders') }}" class="nb-btn nb-btn-sm">ล้างตัวกรอง</a>
      </div>
    </form>

    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>เลขที่ออเดอร์</th>
            <th>ลูกค้า</th>
            <th>เบอร์โทร / อีเมล</th>
            <th>ยอดรวม</th>
            <th>วันที่</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $o)
            @php
              $displayOrderNo = $o->order_number ?: ('OR-' . str_pad((string)$o->id, 5, '0', STR_PAD_LEFT));
            @endphp
            <tr>
              <td>
                <a href="{{ route('new-backend.orders.show', $o->id) }}" style="color:var(--brand-forest);font-weight:700;">
                  #{{ $displayOrderNo }}
                </a>
              </td>
              <td>{{ trim($o->first_name . ' ' . $o->last_name) ?: '-' }}</td>
              <td>
                <div>{{ $o->phone ?: '-' }}</div>
                <div style="font-size:12px;color:var(--ink-muted);">{{ $o->email ?: '-' }}</div>
              </td>
              <td><strong>฿{{ number_format((float)$o->total_cost, 2) }}</strong></td>
              <td style="font-size:12.5px;color:var(--ink-muted);white-space:nowrap;">
                {{ $o->created_at ? $o->created_at->format('Y-m-d H:i') : '-' }}
              </td>
              <td>
                <select aria-label="สถานะคำสั่งซื้อ" style="padding:5px 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;font-size:12px;font-weight:600;" onchange="updateOrderStatus({{ $o->id }}, this.value)">
                  @foreach($orderStatusConfig as $idx => $cfg)
                    <option value="{{ $idx }}" {{ (int)$o->status === (int)$idx ? 'selected' : '' }}>{{ $cfg['text'] }}</option>
                  @endforeach
                </select>
              </td>
              <td>
                <div class="nb-actions-cell">
                  <a href="{{ route('new-backend.orders.show', $o->id) }}" class="nb-btn nb-btn-sm">ดูรายละเอียด</a>
                  <a href="{{ route('new-backend.orders.edit', $o->id) }}" class="nb-btn nb-btn-sm">แก้ไข</a>
                  <a href="{{ route('new-backend.orders.print', $o->id) }}" target="_blank" class="nb-btn nb-btn-sm">พิมพ์</a>
                  <form method="POST" action="{{ route('new-backend.orders.destroy', $o->id) }}" style="margin:0;" onsubmit="return confirm('ยืนยันการลบคำสั่งซื้อนี้?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn nb-btn-sm nb-btn-danger-outline">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--ink-muted);padding:24px;">ไม่พบรายการคำสั่งซื้อที่ตรงกับเงื่อนไข</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @include('new-backend.orders._pagination', ['paginator' => $orders])
  </div>

  {{-- Quotations Section --}}
  <div class="nb-card">
    <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:12px;">
      <h2 style="font-size:17px;font-weight:700;margin:0;">คำขอใบเสนอราคา ({{ $quotations->total() }})</h2>
      <a href="{{ route('new-backend.quotations.create') }}" class="nb-btn nb-btn-sm nb-btn-forest">+ เพิ่มใบเสนอราคา</a>
    </div>

    <form method="GET" action="{{ route('new-backend.orders') }}" class="nb-filter-bar">
      @if(($filters['q'] ?? '') !== '')
        <input type="hidden" name="q" value="{{ $filters['q'] }}">
      @endif
      @if(($filters['date_from'] ?? '') !== '')
        <input type="hidden" name="date_from" value="{{ $filters['date_from'] }}">
      @endif
      @if(($filters['date_to'] ?? '') !== '')
        <input type="hidden" name="date_to" value="{{ $filters['date_to'] }}">
      @endif
      @foreach(($filters['statuses'] ?? []) as $st)
        <input type="hidden" name="statuses[]" value="{{ $st }}">
      @endforeach

      <div class="nb-filter-group" style="flex:1;min-width:210px;">
        <label for="quote-search">ค้นหาใบเสนอราคา</label>
        <input id="quote-search" type="text" name="quote_q" value="{{ $filters['quote_q'] ?? '' }}" placeholder="ชื่อผู้ขอ บริษัท อีเมล หรือชื่อเครื่องจักร" class="nb-filter-input">
      </div>
      <div class="nb-filter-group">
        <label for="quote-status">สถานะใบเสนอราคา</label>
        <select id="quote-status" name="quote_status" class="nb-filter-select">
          <option value="-1" {{ ($filters['quote_status'] ?? '-1') === '-1' ? 'selected' : '' }}>ทั้งหมด</option>
          <option value="0" {{ ($filters['quote_status'] ?? '-1') === '0' ? 'selected' : '' }}>รอดำเนินการ</option>
          <option value="1" {{ ($filters['quote_status'] ?? '-1') === '1' ? 'selected' : '' }}>ส่งใบเสนอราคาแล้ว</option>
          <option value="2" {{ ($filters['quote_status'] ?? '-1') === '2' ? 'selected' : '' }}>ยกเลิก</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-sm nb-btn-forest">กรองใบเสนอราคา</button>
        <a href="{{ route('new-backend.orders') }}" class="nb-btn nb-btn-sm">ล้างตัวกรอง</a>
      </div>
    </form>

    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>เลขที่</th>
            <th>ชื่อผู้ติดต่อ</th>
            <th>อีเมล / โทร</th>
            <th>สินค้า / เครื่องจักรที่สนใจ</th>
            <th>รายละเอียด</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($quotations as $q)
            @php
              $qItems = !empty($q->items_json) ? (json_decode($q->items_json, true) ?: []) : [];
            @endphp
            <tr>
              <td>
                <a href="{{ route('new-backend.quotations.show', $q->id) }}" style="color:var(--brand-forest);font-weight:700;">
                  #QT-{{ str_pad((string)$q->id, 5, '0', STR_PAD_LEFT) }}
                </a>
              </td>
              <td>
                <strong>{{ $q->name ?: '-' }}</strong>
                @if(!empty($q->company))<div style="font-size:12px;color:var(--ink-muted);">{{ $q->company }}</div>@endif
              </td>
              <td>
                <div>{{ $q->email ?: '-' }}</div>
                @if(!empty($q->phone))<div style="font-size:12px;color:var(--ink-muted);">{{ $q->phone }}</div>@endif
              </td>
              <td>
                @if(count($qItems) > 0)
                  @foreach($qItems as $qi)
                    <div>{{ $qi['name'] ?? '' }} <span style="font-weight:600;">x{{ $qi['amount'] ?? 1 }}</span></div>
                  @endforeach
                @else
                  {{ $q->solution_name ?: '-' }}
                @endif
              </td>
              <td style="max-width:240px;">{{ \Illuminate\Support\Str::limit($q->detail, 70) }}</td>
              <td>
                <select aria-label="สถานะใบเสนอราคา" style="padding:5px 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-subtle);font-family:inherit;font-size:12px;font-weight:600;" onchange="updateQuotationStatus({{ $q->id }}, this.value)">
                  <option value="0" {{ (int)$q->status === 0 ? 'selected' : '' }}>รอดำเนินการ</option>
                  <option value="1" {{ (int)$q->status === 1 ? 'selected' : '' }}>ส่งใบเสนอราคาแล้ว</option>
                  <option value="2" {{ (int)$q->status === 2 ? 'selected' : '' }}>ยกเลิก</option>
                </select>
              </td>
              <td>
                <div class="nb-actions-cell">
                  <a href="{{ route('new-backend.quotations.show', $q->id) }}" class="nb-btn nb-btn-sm">ดูรายละเอียด</a>
                  <a href="{{ route('new-backend.quotations.edit', $q->id) }}" class="nb-btn nb-btn-sm">แก้ไข</a>
                  <a href="{{ route('new-backend.quotations.print', $q->id) }}" target="_blank" class="nb-btn nb-btn-sm">พิมพ์</a>
                  <form method="POST" action="{{ route('new-backend.quotations.destroy', $q->id) }}" style="margin:0;" onsubmit="return confirm('ยืนยันการลบใบเสนอราคานี้?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn nb-btn-sm nb-btn-danger-outline">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--ink-muted);padding:24px;">ไม่พบคำขอใบเสนอราคาที่ตรงกับเงื่อนไข</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @include('new-backend.orders._pagination', ['paginator' => $quotations])
  </div>
@endsection

@push('scripts')
<script>
  function updateOrderStatus(id, status) {
    nbFetch('/new-backend/order/' + id + '/status', 'POST', { status: status }).then(function (r) {
      if (r && r.ok) nbToast('อัปเดตสถานะออเดอร์เรียบร้อย');
    });
  }
  function updateQuotationStatus(id, status) {
    nbFetch('/new-backend/quotation/' + id + '/status', 'POST', { status: status }).then(function (r) {
      if (r && r.ok) nbToast('อัปเดตสถานะใบเสนอราคาเรียบร้อย');
    });
  }
</script>
@endpush
