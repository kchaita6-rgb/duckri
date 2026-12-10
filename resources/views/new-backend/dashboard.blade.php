@extends('new-backend.layouts.app')

@section('title', 'ภาพรวมระบบหลังบ้าน — Duckriders')

@push('styles')
<style>
  .dash-kpi-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 16px;
    margin-bottom: 18px;
  }

  .kpi-card {
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
  }

  .kpi-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
  }

  .kpi-icon {
    width: 38px;
    height: 38px;
    border-radius: 12px;
    display: grid;
    place-items: center;
  }

  .kpi-val {
    font-size: 28px;
    font-weight: 800;
    letter-spacing: -0.03em;
    line-height: 1.1;
  }

  .kpi-label {
    font-size: 13px;
    color: var(--ink-muted);
    margin-top: 4px;
  }

  /* 3-col Bento */
  .dash-bento-3 {
    display: grid;
    grid-template-columns: 1.1fr 0.85fr 1.15fr;
    gap: 16px;
    margin-bottom: 18px;
  }

  .card-head {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 10px;
    margin-bottom: 14px;
  }
  .card-title { font-size: 16px; font-weight: 700; margin: 0; }
  .card-sub { font-size: 12.5px; color: var(--ink-muted); margin: 2px 0 0; }

  /* Concentric Rings */
  .ring-wrap {
    display: flex;
    align-items: center;
    gap: 18px;
  }
  .ring-legend {
    flex: 1;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  .ring-legend-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    font-size: 13px;
  }
  .ring-dot {
    width: 9px;
    height: 9px;
    border-radius: 999px;
    display: inline-block;
    margin-right: 7px;
  }
  .ring-anim {
    transition: stroke-dashoffset 1s var(--ease-spring);
  }

  /* Signature Duckrider Amber Card (inspired by video's orange highlight card) */
  .amber-hero-card {
    background: linear-gradient(145deg, #EC7A0E 0%, #D96504 100%);
    color: #fff;
    border: none;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    position: relative;
    overflow: hidden;
  }
  .amber-hero-card::before {
    content: '';
    position: absolute;
    right: -36px;
    top: -36px;
    width: 140px;
    height: 140px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
  }
  .amber-hero-num {
    font-size: 46px;
    font-weight: 800;
    letter-spacing: -0.04em;
    line-height: 1;
  }
  .amber-cta {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #fff;
    color: var(--ink-primary);
    padding: 9px 16px;
    border-radius: 999px;
    font-size: 13px;
    font-weight: 700;
    width: fit-content;
    box-shadow: 0 8px 20px -6px rgba(0, 0, 0, 0.25);
    transition: transform 0.2s var(--ease-spring);
  }
  .amber-cta:hover { transform: translateY(-2px); }

  /* Bar Chart */
  .bar-chart {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    gap: 12px;
    height: 165px;
    padding-top: 22px;
  }
  .bar-col {
    flex: 1;
    display: flex;
    flex-direction: column;
    align-items: center;
    height: 100%;
    justify-content: flex-end;
    gap: 8px;
  }
  .bar-pill-val {
    font-size: 11px;
    font-weight: 700;
    color: var(--ink-secondary);
    background: var(--bg-subtle);
    padding: 2px 7px;
    border-radius: 999px;
  }
  .bar-fill {
    width: 100%;
    max-width: 38px;
    border-radius: 10px 10px 6px 6px;
    background: var(--brand-forest);
    transform-origin: bottom;
    animation: barGrow 0.85s var(--ease-spring) both;
    transition: filter 0.2s ease, transform 0.2s var(--ease-spring);
  }
  .bar-col:nth-child(2n) .bar-fill { background: var(--brand-amber); }
  .bar-fill:hover { filter: brightness(1.08); transform: scaleY(1.03); }
  @keyframes barGrow {
    from { transform: scaleY(0); opacity: 0.4; }
    to   { transform: scaleY(1); opacity: 1; }
  }
  .bar-name {
    font-size: 11.5px;
    color: var(--ink-muted);
    text-align: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    max-width: 72px;
  }

  /* Bottom 2-col */
  .dash-bottom-2 {
    display: grid;
    grid-template-columns: 1fr 1.25fr;
    gap: 16px;
  }

  /* Weekly Day Strip */
  .day-strip {
    display: grid;
    grid-template-columns: repeat(7, 1fr);
    gap: 6px;
    margin-bottom: 14px;
  }
  .day-pill {
    text-align: center;
    padding: 8px 4px;
    border-radius: 14px;
    background: var(--bg-subtle);
    font-size: 12px;
    font-weight: 600;
    color: var(--ink-muted);
    cursor: pointer;
    transition: all 0.2s var(--ease-spring);
  }
  .day-pill.is-today {
    background: var(--ink-primary);
    color: #fff;
  }

  .machine-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 11px 12px;
    border-radius: 14px;
    background: var(--bg-subtle);
    margin-bottom: 8px;
  }

  /* Dark Floating Active Machine Card (video-inspired) */
  .dark-float-card {
    margin-top: 12px;
    background: var(--ink-primary);
    color: #fff;
    border-radius: 18px;
    padding: 14px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
  }

  @media (max-width: 1120px) {
    .dash-kpi-grid { grid-template-columns: repeat(2, 1fr); }
    .dash-bento-3 { grid-template-columns: 1fr; }
    .dash-bottom-2 { grid-template-columns: 1fr; }
  }
  @media (max-width: 560px) {
    .dash-kpi-grid { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">ภาพรวมระบบหลังบ้าน</h1>
      <p class="nb-page-sub">ติดตามยอดขาย คิวงานโรงผลิต สถานะสต๊อก และแผนงานเครื่องจักรแบบเรียลไทม์</p>
    </div>
    <div class="nb-head-tools">
      <div class="nb-search-box">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
        <input type="text" id="dashQuickFilter" placeholder="ค้นหาคิวงาน, สต๊อก, ออเดอร์...">
      </div>
      <a href="/new-backend/production" class="nb-btn nb-btn-primary">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>จัดการคิวผลิต & สต๊อก</span>
      </a>
    </div>
  </div>

  <!-- 4 KPI Cards -->
  <section class="dash-kpi-grid nb-stagger">
    <div class="nb-card nb-card-hover kpi-card">
      <div class="kpi-top">
        <div class="kpi-icon" style="background:var(--brand-forest-soft);color:var(--brand-forest);">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <span class="nb-badge nb-badge-forest">สำเร็จแล้ว</span>
      </div>
      <div>
        <div class="kpi-val">฿<span data-count="{{ (int) $totalIncome }}">{{ number_format($totalIncome, 0) }}</span></div>
        <div class="kpi-label">รายได้รวมทั้งหมด (ออเดอร์ปิดจบ)</div>
      </div>
    </div>

    <div class="nb-card nb-card-hover kpi-card">
      <div class="kpi-top">
        <div class="kpi-icon" style="background:var(--brand-amber-soft);color:var(--brand-amber);">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/><line x1="3" y1="6" x2="21" y2="6"/></svg>
        </div>
        <span class="nb-badge nb-badge-amber">ทั้งหมด {{ $allOrdersCount }} รายการ</span>
      </div>
      <div>
        <div class="kpi-val"><span data-count="{{ $totalOrder }}">{{ $totalOrder }}</span></div>
        <div class="kpi-label">ยอดคำสั่งซื้อที่จัดส่งสำเร็จ</div>
      </div>
    </div>

    <div class="nb-card nb-card-hover kpi-card">
      <div class="kpi-top">
        <div class="kpi-icon" style="background:var(--status-info-bg);color:var(--status-info);">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>
        </div>
        <span class="nb-badge nb-badge-info">เครื่องจักรทำงาน {{ $avgUtilization }}%</span>
      </div>
      <div>
        <div class="kpi-val"><span data-count="{{ $queueCounts['in_progress'] + $queueCounts['queued'] + $queueCounts['qc'] }}">{{ $queueCounts['in_progress'] + $queueCounts['queued'] + $queueCounts['qc'] }}</span> งาน</div>
        <div class="kpi-label">คิวงานโรงผลิตที่กำลังดำเนินการ</div>
      </div>
    </div>

    <div class="nb-card nb-card-hover kpi-card">
      <div class="kpi-top">
        <div class="kpi-icon" style="background:{{ $lowStocks->count() > 0 ? 'var(--status-danger-bg)' : 'var(--status-ok-bg)' }};color:{{ $lowStocks->count() > 0 ? 'var(--status-danger)' : 'var(--status-ok)' }};">
          <svg width="19" height="19" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
        </div>
        @if($lowStocks->count() > 0)
          <span class="nb-badge nb-badge-danger">ใกล้หมด {{ $lowStocks->count() }} รายการ</span>
        @else
          <span class="nb-badge nb-badge-ok">สต๊อกปกติ</span>
        @endif
      </div>
      <div>
        <div class="kpi-val"><span data-count="{{ $totalStockUnits }}">{{ number_format($totalStockUnits) }}</span> ชิ้น</div>
        <div class="kpi-label">สต๊อกคงเหลือ ({{ $totalStockItems }} SKU · สมาชิก {{ $amountUser }} คน)</div>
      </div>
    </div>
  </section>

  <!-- 3-Column Visual Bento -->
  @php
    $qTotal = max(1, array_sum($queueCounts));
    $pProg = round(($queueCounts['in_progress'] / $qTotal) * 100);
    $pQueue = round(($queueCounts['queued'] / $qTotal) * 100);
    $pDone = round((($queueCounts['completed'] + $queueCounts['qc']) / $qTotal) * 100);
    $pendingOps = ($navBadges['orders'] ?? 0) + ($navBadges['queues'] ?? 0);
  @endphp
  <section class="dash-bento-3 nb-stagger">
    <!-- Concentric Radial Ring Chart -->
    <div class="nb-card nb-card-hover">
      <div class="card-head">
        <div>
          <h2 class="card-title">สถานะคิวงานโรงผลิต</h2>
          <p class="card-sub">สัดส่วนงานในสายการผลิตปัจจุบัน</p>
        </div>
        <a href="/new-backend/production" class="nb-badge nb-badge-neutral">ดูทั้งหมด</a>
      </div>
      <div class="ring-wrap">
        <svg width="132" height="132" viewBox="0 0 140 140">
          <!-- Outer Ring: Completed + QC -->
          <circle cx="70" cy="70" r="56" fill="none" stroke="#EDF1EC" stroke-width="10"/>
          <circle class="ring-anim" cx="70" cy="70" r="56" fill="none" stroke="#02521C" stroke-width="10" stroke-linecap="round"
                  stroke-dasharray="351.8" stroke-dashoffset="{{ 351.8 - (351.8 * $pDone / 100) }}" transform="rotate(-90 70 70)"/>
          <!-- Middle Ring: In Progress -->
          <circle cx="70" cy="70" r="41" fill="none" stroke="#EDF1EC" stroke-width="10"/>
          <circle class="ring-anim" cx="70" cy="70" r="41" fill="none" stroke="#EC7A0E" stroke-width="10" stroke-linecap="round"
                  stroke-dasharray="257.6" stroke-dashoffset="{{ 257.6 - (257.6 * $pProg / 100) }}" transform="rotate(-90 70 70)"/>
          <!-- Inner Ring: Queued -->
          <circle cx="70" cy="70" r="26" fill="none" stroke="#EDF1EC" stroke-width="10"/>
          <circle class="ring-anim" cx="70" cy="70" r="26" fill="none" stroke="#0284C7" stroke-width="10" stroke-linecap="round"
                  stroke-dasharray="163.3" stroke-dashoffset="{{ 163.3 - (163.3 * $pQueue / 100) }}" transform="rotate(-90 70 70)"/>
          <text x="70" y="74" text-anchor="middle" font-size="16" font-weight="800" fill="#111C15">{{ $queues->count() }}</text>
        </svg>
        <div class="ring-legend">
          <div class="ring-legend-row">
            <span><i class="ring-dot" style="background:#02521C;"></i>QC / เสร็จสิ้น</span>
            <strong>{{ $queueCounts['completed'] + $queueCounts['qc'] }} งาน</strong>
          </div>
          <div class="ring-legend-row">
            <span><i class="ring-dot" style="background:#EC7A0E;"></i>กำลังผลิต</span>
            <strong>{{ $queueCounts['in_progress'] }} งาน</strong>
          </div>
          <div class="ring-legend-row">
            <span><i class="ring-dot" style="background:#0284C7;"></i>รอคิวผลิต</span>
            <strong>{{ $queueCounts['queued'] }} งาน</strong>
          </div>
        </div>
      </div>
    </div>

    <!-- Vibrant Duckrider Amber Highlight Card -->
    <div class="nb-card nb-card-hover amber-hero-card">
      <div>
        <div style="font-size:15px;font-weight:700;opacity:0.95;">งานรอดำเนินการทั้งหมด</div>
        <div style="font-size:12.5px;opacity:0.85;margin-top:3px;">คิวผลิต + ออเดอร์ใหม่ + ใบเสนอราคา</div>
      </div>
      <div style="margin: 18px 0;">
        <div class="amber-hero-num" data-count="{{ $pendingOps }}">{{ $pendingOps }}</div>
      </div>
      <a href="/new-backend/production" class="amber-cta">
        <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        <span>อัปเดตคิวงานเลย</span>
      </a>
    </div>

    <!-- Vertical Rounded Bar Chart: Products by Type -->
    <div class="nb-card nb-card-hover">
      <div class="card-head">
        <div>
          <h2 class="card-title">หมวดหมู่สินค้าในระบบ</h2>
          <p class="card-sub">จำนวนสินค้าแยกตามประเภทหลัก</p>
        </div>
        <a href="/new-backend/products" class="nb-badge nb-badge-neutral">สินค้า {{ $categoryBars->sum('cnt') }}</a>
      </div>
      @php
        $maxBar = max(1, (int) ($categoryBars->max('cnt') ?? 1));
      @endphp
      <div class="bar-chart">
        @foreach($categoryBars as $bar)
          @php $h = max(18, round(($bar->cnt / $maxBar) * 105)); @endphp
          <div class="bar-col">
            <span class="bar-pill-val">{{ $bar->cnt }}</span>
            <div class="bar-fill" style="height: {{ $h }}px;"></div>
            <span class="bar-name" title="{{ $bar->name }}">{{ $bar->name }}</span>
          </div>
        @endforeach
      </div>
    </div>
  </section>

  <!-- Bottom 2-Column Operations & Machine Schedule -->
  <section class="dash-bottom-2 nb-stagger">
    <!-- Left: Low Stock & Recent Orders -->
    <div class="nb-card">
      <div class="card-head">
        <div>
          <h2 class="card-title">แจ้งเตือนสต๊อก & ออเดอร์ล่าสุด</h2>
          <p class="card-sub">ปรับสต๊อกด่วนหรือตรวจสอบคำสั่งซื้อใหม่</p>
        </div>
        <a href="/new-backend/production#stock" class="nb-badge nb-badge-amber">คลังสินค้า</a>
      </div>

      @if($lowStocks->count() > 0)
        <div style="margin-bottom:14px;">
          <div style="font-size:12px;font-weight:700;color:var(--status-danger);margin-bottom:8px;">สต๊อกต่ำกว่าเกณฑ์ขั้นต่ำ</div>
          @foreach($lowStocks as $ls)
            <div class="machine-row filterable-row">
              <div>
                <div style="font-weight:600;font-size:13.5px;">{{ $ls->item_name }}</div>
                <div style="font-size:12px;color:var(--ink-muted);">{{ $ls->sku }} · {{ $ls->location }}</div>
              </div>
              <div style="display:flex;align-items:center;gap:8px;">
                <span class="nb-badge nb-badge-danger" id="dash-stock-{{ $ls->id }}">{{ $ls->current_qty }} / {{ $ls->min_qty }} {{ $ls->unit }}</span>
                <button type="button" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;" onclick="quickRestock({{ $ls->id }}, 10)">+10</button>
              </div>
            </div>
          @endforeach
        </div>
      @endif

      <div style="font-size:12px;font-weight:700;color:var(--ink-muted);margin-bottom:8px;">คำสั่งซื้อล่าสุด</div>
      <div class="nb-table-wrap">
        <table class="nb-table">
          <thead>
            <tr>
              <th>เลขที่</th>
              <th>ลูกค้า</th>
              <th>ยอดรวม</th>
              <th>สถานะ</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentOrders as $ord)
              @php
                $st = $orderStatusConfig[$ord->status] ?? ['text' => 'รอดำเนินการ', 'color' => 'info'];
                $badgeCls = $ord->status == 3 ? 'nb-badge-ok' : ($ord->status == 4 ? 'nb-badge-danger' : ($ord->status == 0 ? 'nb-badge-amber' : 'nb-badge-info'));
              @endphp
              <tr class="filterable-row">
                <td><strong>#{{ $ord->order_number ?: $ord->id }}</strong></td>
                <td>{{ trim($ord->first_name . ' ' . $ord->last_name) ?: '-' }}</td>
                <td>฿{{ number_format((float)$ord->total_cost, 0) }}</td>
                <td><span class="nb-badge {{ $badgeCls }}">{{ $st['text'] }}</span></td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>

    <!-- Right: Machine Plan & Weekly Strip -->
    <div class="nb-card" style="display:flex;flex-direction:column;justify-content:space-between;">
      <div>
        <div class="card-head">
          <div>
            <h2 class="card-title">แผนงานเครื่องจักร & ตารางผลิต</h2>
            <p class="card-sub">สถานะเครื่องจักรและการมอบหมายงานประจำสัปดาห์</p>
          </div>
          <a href="/new-backend/production#machines" class="nb-badge nb-badge-forest">จัดการแผนเครื่องจักร</a>
        </div>

        <div class="day-strip">
          @for($d = -2; $d <= 4; $d++)
            @php $dt = \Carbon\Carbon::today()->addDays($d); @endphp
            <div class="day-pill {{ $d === 0 ? 'is-today' : '' }}">
              <div style="font-size:10.5px;opacity:0.75;">{{ $dt->format('D') }}</div>
              <div style="font-size:14px;margin-top:2px;">{{ $dt->format('d') }}</div>
            </div>
          @endfor
        </div>

        @foreach($machineSchedules->take(4) as $mc)
          @php
            $mcBadge = $mc->status === 'running' ? 'nb-badge-ok' : ($mc->status === 'maintenance' ? 'nb-badge-danger' : ($mc->status === 'scheduled' ? 'nb-badge-info' : 'nb-badge-neutral'));
            $mcLabel = $mc->status === 'running' ? 'กำลังทำงาน' : ($mc->status === 'maintenance' ? 'ซ่อมบำรุง' : ($mc->status === 'scheduled' ? 'ตามแผน' : $mc->status));
          @endphp
          <div class="machine-row filterable-row">
            <div>
              <div style="font-weight:700;font-size:13.5px;">{{ $mc->machine_code }} · {{ $mc->machine_name }}</div>
              <div style="font-size:12px;color:var(--ink-muted);">{{ $mc->task_title }} · ผู้ดูแล: {{ $mc->operator_name ?: '-' }}</div>
            </div>
            <div style="display:flex;align-items:center;gap:8px;">
              <span style="font-size:12px;font-weight:700;color:var(--ink-secondary);">{{ $mc->utilization_pct }}%</span>
              <span class="nb-badge {{ $mcBadge }}">{{ $mcLabel }}</span>
            </div>
          </div>
        @endforeach
      </div>

      @php $activeMc = $machineSchedules->where('status', 'running')->first() ?? $machineSchedules->first(); @endphp
      @if($activeMc)
        <div class="dark-float-card">
          <div>
            <div style="font-size:11px;text-transform:uppercase;letter-spacing:0.04em;color:#FBBF24;font-weight:700;">เครื่องจักรที่กำลังเดินเครื่อง</div>
            <div style="font-size:14.5px;font-weight:700;margin-top:2px;">{{ $activeMc->machine_name }} — {{ $activeMc->task_title }}</div>
          </div>
          <a href="/new-backend/production#machines" class="nb-btn" style="height:34px;background:var(--brand-amber);border-color:var(--brand-amber);color:#fff;">ดูคิวงาน</a>
        </div>
      @endif
    </div>
  </section>
@endsection

@push('scripts')
<script>
  (function () {
    // Count-up animation on KPI numbers
    document.querySelectorAll('[data-count]').forEach(function (el) {
      var target = parseInt(el.getAttribute('data-count'), 10) || 0;
      if (target <= 0) return;
      var start = 0;
      var dur = 650;
      var t0 = performance.now();
      function step(now) {
        var p = Math.min(1, (now - t0) / dur);
        var eased = 1 - Math.pow(1 - p, 3);
        el.textContent = Math.round(start + (target - start) * eased).toLocaleString('th-TH');
        if (p < 1) requestAnimationFrame(step);
      }
      requestAnimationFrame(step);
    });

    // Quick search filter
    var filterInput = document.getElementById('dashQuickFilter');
    if (filterInput) {
      filterInput.addEventListener('input', function () {
        var q = this.value.trim().toLowerCase();
        document.querySelectorAll('.filterable-row').forEach(function (row) {
          row.style.display = row.textContent.toLowerCase().indexOf(q) !== -1 ? '' : 'none';
        });
      });
    }
  })();

  function quickRestock(id, delta) {
    nbFetch('/new-backend/stock/' + id + '/adjust', 'POST', { delta: delta }).then(function (res) {
      if (res.ok && res.stock) {
        var el = document.getElementById('dash-stock-' + id);
        if (el) el.textContent = res.stock.current_qty + ' / ' + res.stock.min_qty + ' ' + res.stock.unit;
        nbToast('เติมสต๊อก +' + delta + ' เรียบร้อย (คงเหลือ ' + res.stock.current_qty + ')');
      }
    });
  }
</script>
@endpush
