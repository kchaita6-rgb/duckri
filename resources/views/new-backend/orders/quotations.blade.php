@extends('new-backend.layouts.app')

@section('title', 'จัดการใบเสนอราคา — Duckriders')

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
  .nb-actions-cell { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .nb-btn-sm { height: 30px; padding: 0 11px; font-size: 12px; }
  .nb-btn-danger-outline { border-color: #FECACA; color: #B91C1C; background: #FEF2F2; }
  .nb-btn-danger-outline:hover { background: #FEE2E2; }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">คำขอใบเสนอราคา</h1>
      <p class="nb-page-sub">จัดการคำขอใบเสนอราคาสินค้าและเครื่องจักร พร้อมพิมพ์เอกสาร</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.orders') }}" class="nb-btn">กลับหน้าคำสั่งซื้อทั้งหมด</a>
      <a href="{{ route('new-backend.quotations.create') }}" class="nb-btn nb-btn-forest">+ สร้างใบเสนอราคา</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif

  <div class="nb-kpi-grid nb-stagger">
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ใบเสนอราคาทั้งหมด</div>
      <div class="nb-kpi-value">{{ $quoteCounts['all'] ?? 0 }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">รอดำเนินการ (0)</div>
      <div class="nb-kpi-value" style="color:var(--status-warn);">{{ $quoteCounts[0] ?? 0 }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ส่งใบเสนอราคาแล้ว (1)</div>
      <div class="nb-kpi-value" style="color:var(--status-ok);">{{ $quoteCounts[1] ?? 0 }}</div>
    </div>
    <div class="nb-kpi-card">
      <div class="nb-kpi-label">ยกเลิก (2)</div>
      <div class="nb-kpi-value" style="color:var(--status-danger);">{{ $quoteCounts[2] ?? 0 }}</div>
    </div>
  </div>

  <div class="nb-card">
    <form method="GET" action="{{ route('new-backend.quotations') }}" class="nb-filter-bar">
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
        <button type="submit" class="nb-btn nb-btn-sm nb-btn-forest">กรองรายการ</button>
        <a href="{{ route('new-backend.quotations') }}" class="nb-btn nb-btn-sm">ล้างตัวกรอง</a>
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
              <td colspan="7" style="text-align:center;color:var(--ink-muted);padding:24px;">ไม่พบคำขอใบเสนอราคา</td>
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
  function updateQuotationStatus(id, status) {
    nbFetch('/new-backend/quotation/' + id + '/status', 'POST', { status: status }).then(function (r) {
      if (r && r.ok) nbToast('อัปเดตสถานะใบเสนอราคาเรียบร้อย');
    });
  }
</script>
@endpush
