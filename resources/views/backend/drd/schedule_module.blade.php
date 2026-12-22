{{--
  ไฟล์: resources/views/backend/drd/schedule_module.blade.php
  หน้าที่: โมดูล UI สำหรับระบบที่ย้ายมาจาก Excel "SCHEDULE PLAN-DUCK RIDERS PROJECT" (20 ชีต)
  ประกอบด้วย:
    - schedule  : ทะเบียนงาน P/M/T (Spreadsheet Quick-Edit) + Infinite Master Gantt (วันหยุดสีแดง) + ยอดสรุปจริง
    - serials   : ทะเบียน Serial Number MC. (ออกเลข/จองรหัสล่วงหน้า)
    - documents : Print Center (สติกเกอร์บาร์โค้ด 80×50 SVG Code 128, ฉลากที่อยู่, DO A4, Service Report A4,
                  รวมชื่อลูกค้าซ้ำ, วันหยุดโรงงาน, ส่งออก CSV และนำเข้า Excel Dry-run/Commit)
    - suppliers : แท็บ "ซับฯ & ร้านค้า (เครดิต/เงินสด)" แทรกในหน้า Stock
--}}
<style>
  .drd-rollup-grid {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-bottom: 14px;
  }
  @media (max-width: 1100px) { .drd-rollup-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
  @media (max-width: 640px) { .drd-rollup-grid { grid-template-columns: 1fr; } }
  .drd-rollup-card {
    background: #fff;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    padding: 12px 14px;
    cursor: pointer;
    transition: border-color .15s, box-shadow .15s;
  }
  .drd-rollup-card:hover, .drd-rollup-card.is-active {
    border-color: #005F2E;
    box-shadow: 0 2px 10px rgba(0, 95, 46, 0.12);
  }
  .drd-rollup-card .label { font-size: 12px; color: #64748b; font-weight: 600; }
  .drd-rollup-card .value { font-size: 20px; font-weight: 800; color: #0f172a; margin-top: 2px; font-variant-numeric: tabular-nums; }
  .drd-rollup-card .meta { font-size: 11.5px; color: #475569; margin-top: 4px; display: flex; gap: 8px; flex-wrap: wrap; }

  .drd-sheet-table { width: 100%; border-collapse: collapse; font-size: 12.5px; }
  .drd-sheet-table th {
    position: sticky; top: 0; z-index: 2;
    background: #f1f5f9; color: #1e293b; font-weight: 700;
    padding: 8px 6px; border: 1px solid #cbd5e1; white-space: nowrap; text-align: left;
  }
  .drd-sheet-table td {
    padding: 4px 5px; border: 1px solid #e2e8f0; vertical-align: middle; background: #fff;
  }
  .drd-sheet-table tr:hover td { background: #f8fafc; }
  .drd-sheet-table tr.is-delayed td { background: #fef2f2; }
  .drd-sheet-table tr.is-done td { background: #f0fdf4; }
  .drd-sheet-input, .drd-sheet-select {
    width: 100%; min-width: 82px; padding: 4px 5px;
    border: 1px solid transparent; border-radius: 4px;
    background: transparent; font-size: 12px; color: #0f172a;
  }
  .drd-sheet-input:focus, .drd-sheet-select:focus {
    outline: none; border-color: #005F2E; background: #fff;
    box-shadow: 0 0 0 2px rgba(0,95,46,0.14);
  }
  .drd-timing-pill {
    display: inline-block; padding: 2px 7px; border-radius: 999px;
    font-size: 11px; font-weight: 700; white-space: nowrap;
  }
  .drd-timing-on_time { background: #dcfce7; color: #166534; }
  .drd-timing-in_advance { background: #e0f2fe; color: #075985; }
  .drd-timing-due_soon { background: #fef3c7; color: #92400e; }
  .drd-timing-delayed { background: #fee2e2; color: #991b1b; }
  .drd-timing-tbd { background: #e2e8f0; color: #475569; }
  .drd-timing-cancelled { background: #f1f5f9; color: #94a3b8; }

  .drd-master-gantt-wrap {
    overflow: auto; max-height: 620px;
    border: 1px solid #cbd5e1; border-radius: 10px; background: #fff;
  }
  .drd-mg-table { border-collapse: separate; border-spacing: 0; font-size: 11.5px; }
  .drd-mg-table th, .drd-mg-table td { border-right: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0; }
  .drd-mg-sticky {
    position: sticky; left: 0; z-index: 3; background: #fff;
    min-width: 240px; max-width: 240px; padding: 5px 8px;
    box-shadow: 2px 0 6px rgba(0,0,0,0.05);
  }
  .drd-mg-table thead th { position: sticky; top: 0; z-index: 4; background: #f1f5f9; padding: 4px 2px; text-align: center; }
  .drd-mg-table thead th.drd-mg-sticky { z-index: 5; text-align: left; }
  .drd-mg-day-off { background: #fee2e2 !important; color: #991b1b; }
  .drd-mg-today { background: #fef9c3 !important; }
  .drd-mg-cell { width: 22px; min-width: 22px; height: 24px; padding: 0; position: relative; }
  .drd-mg-cell.is-week { width: 44px; min-width: 44px; }
  .drd-mg-cell.is-month { width: 72px; min-width: 72px; }
  .drd-mg-fill-on_time { background: #00B050 !important; }
  .drd-mg-fill-in_advance { background: #00B0F0 !important; }
  .drd-mg-fill-due_soon { background: #f59e0b !important; }
  .drd-mg-fill-delayed { background: #dc2626 !important; }
  .drd-mg-fill-done { background: #92D050 !important; }

  .drd-doc-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 14px;
  }
  @media (max-width: 960px) { .drd-doc-grid { grid-template-columns: 1fr; } }
  .drd-badge-cat { font-family: monospace; font-weight: 800; padding: 2px 6px; border-radius: 5px; font-size: 11px; }
  .drd-cat-PROJECT { background: #dbeafe; color: #1e40af; }
  .drd-cat-MACHINE_PART { background: #ede9fe; color: #5b21b6; }
  .drd-cat-TRADING { background: #ffedd5; color: #9a3412; }
  .drd-modal-wide { max-width: 760px; }
</style>

<script>
(function() {
  const schedState = {
    category: 'ALL',
    mode: 'sheet', // sheet | gantt
    statusFilter: '',
    foremanFilter: '',
    customerFilter: '',
    timingFilter: '',
    search: '',
    ganttZoom: 'week', // day | week | month
    ganttStartOffsetMonths: -1,
    ganttSpanMonths: 6,
    docTab: 'barcode', // barcode | delivery | service | address | customers | holidays | import
    supplierTab: 'ALL', // ALL | CASH_NO_CREDIT | CREDIT
    excelPreview: null,
  };

  function getCtx() {
    return window.__DRD_CTX__ || {};
  }
  function esc(v) {
    return String(v === undefined || v === null ? '' : v).replace(/[&<>'"]/g, function(c) {
      return {'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c];
    });
  }
  function fmtNum(v) {
    return new Intl.NumberFormat('th-TH', { maximumFractionDigits: 2 }).format(Number(v || 0));
  }
  function fmtMoney(v) {
    if (v === '' || v === null || v === undefined) return '-';
    return new Intl.NumberFormat('th-TH', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(Number(v));
  }
  function catShort(cat) {
    return { PROJECT: 'P', MACHINE_PART: 'M', TRADING: 'T' }[cat] || 'P';
  }
  function catLabel(cat) {
    return { PROJECT: 'Project (P)', MACHINE_PART: 'Machine Part (M)', TRADING: 'Trading (T)' }[cat] || cat;
  }
  function timingLabel(t) {
    return {
      IN_ADVANCE: 'ส่งก่อนกำหนด',
      ON_TIME: 'ตรงเวลา',
      DUE_SOON: 'ใกล้ครบกำหนด',
      DELAYED: 'ล่าช้า',
      TBD: 'รอกำหนดวัน',
      CANCELLED: 'ยกเลิก'
    }[t] || t;
  }
  function statusLabel(s) {
    return {
      PLANNING: 'วางแผน',
      ACTIVE: 'กำลังดำเนินการ',
      ON_HOLD: 'พักโครงการ',
      DELIVERED: 'ส่งมอบแล้ว',
      COMPLETED: 'เสร็จสิ้น',
      CANCELLED: 'ยกเลิก'
    }[s] || s;
  }
  function csrfToken() {
    const m = document.querySelector('meta[name="csrf-token"]');
    return m ? m.getAttribute('content') : '';
  }

  function filteredJobs(projects) {
    const q = schedState.search.trim().toLocaleLowerCase();
    return (projects || []).filter(function(p) {
      if (schedState.category !== 'ALL' && (p.jobCategory || 'PROJECT') !== schedState.category) return false;
      if (schedState.statusFilter && p.status !== schedState.statusFilter) return false;
      if (schedState.foremanFilter && (p.foremanName || '') !== schedState.foremanFilter) return false;
      if (schedState.customerFilter && (p.customerName || '') !== schedState.customerFilter) return false;
      if (schedState.timingFilter && (p.timingStatus || '') !== schedState.timingFilter) return false;
      if (q) {
        const hay = [p.jobCode, p.name, p.customerName, p.poNumber, p.foremanName, p.drawingNo, p.excelStatusNote].join(' ').toLocaleLowerCase();
        if (hay.indexOf(q) === -1) return false;
      }
      return true;
    });
  }

  function uniqueValues(projects, key) {
    const map = {};
    (projects || []).forEach(function(p) {
      const v = String(p[key] || '').trim();
      if (v) map[v] = true;
    });
    return Object.keys(map).sort();
  }

  function renderMasterGantt(jobs, holidays) {
    const holidayMap = {};
    (holidays || []).forEach(function(h) { holidayMap[String(h.holidayDate).slice(0, 10)] = h.title; });

    const today = new Date();
    today.setHours(0, 0, 0, 0);
    const todayIso = today.toISOString().slice(0, 10);

    const start = new Date(today.getFullYear(), today.getMonth() + schedState.ganttStartOffsetMonths, 1);
    const end = new Date(today.getFullYear(), today.getMonth() + schedState.ganttStartOffsetMonths + schedState.ganttSpanMonths, 0);

    const buckets = [];
    if (schedState.ganttZoom === 'day') {
      const d = new Date(start);
      while (d <= end && buckets.length < 185) {
        const iso = d.toISOString().slice(0, 10);
        const dow = d.getDay();
        const isHoliday = !!holidayMap[iso];
        buckets.push({
          start: iso,
          end: iso,
          label: d.getDate() + '/' + (d.getMonth() + 1),
          sub: ['อา','จ','อ','พ','พฤ','ศ','ส'][dow],
          isOff: dow === 0 || dow === 6 || isHoliday,
          isToday: iso === todayIso,
          title: holidayMap[iso] || iso
        });
        d.setDate(d.getDate() + 1);
      }
    } else if (schedState.ganttZoom === 'week') {
      const d = new Date(start);
      while (d <= end && buckets.length < 60) {
        const wStart = new Date(d);
        const wEnd = new Date(d);
        wEnd.setDate(wEnd.getDate() + 6);
        const sIso = wStart.toISOString().slice(0, 10);
        const eIso = wEnd.toISOString().slice(0, 10);
        let hasHoliday = false;
        Object.keys(holidayMap).forEach(function(hd) { if (hd >= sIso && hd <= eIso) hasHoliday = true; });
        buckets.push({
          start: sIso,
          end: eIso,
          label: wStart.getDate() + '/' + (wStart.getMonth() + 1),
          sub: 'W' + (buckets.length + 1),
          isOff: hasHoliday,
          isToday: todayIso >= sIso && todayIso <= eIso,
          title: sIso + ' – ' + eIso + (hasHoliday ? ' (มีวันหยุด)' : '')
        });
        d.setDate(d.getDate() + 7);
      }
    } else {
      for (let m = 0; m < schedState.ganttSpanMonths; m++) {
        const mStart = new Date(start.getFullYear(), start.getMonth() + m, 1);
        const mEnd = new Date(start.getFullYear(), start.getMonth() + m + 1, 0);
        const sIso = mStart.toISOString().slice(0, 10);
        const eIso = mEnd.toISOString().slice(0, 10);
        buckets.push({
          start: sIso,
          end: eIso,
          label: mStart.toLocaleDateString('th-TH', { month: 'short', year: '2-digit' }),
          sub: '',
          isOff: false,
          isToday: todayIso >= sIso && todayIso <= eIso,
          title: sIso + ' – ' + eIso
        });
      }
    }

    const ths = buckets.map(function(b) {
      const cls = (b.isOff ? ' drd-mg-day-off' : '') + (b.isToday ? ' drd-mg-today' : '');
      return '<th class="' + cls + '" title="' + esc(b.title) + '">' + esc(b.label) + (b.sub ? '<br><small>' + esc(b.sub) + '</small>' : '') + '</th>';
    }).join('');

    const rowsHtml = jobs.slice(0, 200).map(function(p) {
      const sDate = (p.poDate || p.startDate || '').slice(0, 10);
      const eDate = (p.actualDeliveryDate || p.dueDate || p.deliveryDate || '').slice(0, 10);
      const isDone = p.status === 'COMPLETED' || p.status === 'DELIVERED';
      const fillCls = isDone ? 'drd-mg-fill-done' : ('drd-mg-fill-' + String(p.timingStatus || 'on_time').toLowerCase());
      const cells = buckets.map(function(b) {
        const overlap = sDate && eDate && b.start <= eDate && b.end >= sDate;
        const baseCls = 'drd-mg-cell is-' + schedState.ganttZoom + (b.isOff ? ' drd-mg-day-off' : '') + (b.isToday ? ' drd-mg-today' : '');
        const cls = overlap ? (baseCls + ' ' + fillCls) : baseCls;
        return '<td class="' + cls + '" title="' + esc((p.jobCode || '') + ' ' + p.name + ' (' + sDate + ' → ' + eDate + ')') + '"></td>';
      }).join('');
      return '<tr><td class="drd-mg-sticky">' +
        '<button type="button" class="link-btn" data-action="project-detail" data-id="' + esc(p.id) + '" style="text-align:left;font-size:12px;">' +
        '<span class="drd-badge-cat drd-cat-' + esc(p.jobCategory || 'PROJECT') + '">' + esc(p.jobCode || catShort(p.jobCategory)) + '</span> ' +
        esc(p.name).slice(0, 28) + '</button><br><small class="muted">' + esc(p.customerName || '-') + (p.foremanName ? ' · ' + esc(p.foremanName) : '') + '</small></td>' + cells + '</tr>';
    }).join('');

    return '<div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;justify-content:space-between;margin-bottom:10px;">' +
      '<div style="display:flex;gap:6px;align-items:center;flex-wrap:wrap;">' +
        '<button type="button" class="button secondary small" data-sched="gantt-shift" data-delta="-3">◀ ก่อนหน้า</button>' +
        '<button type="button" class="button secondary small" data-sched="gantt-today">วันนี้</button>' +
        '<button type="button" class="button secondary small" data-sched="gantt-shift" data-delta="3">ถัดไป ▶</button>' +
        '<span class="view-switch">' +
          '<button type="button" class="' + (schedState.ganttZoom === 'day' ? 'active' : '') + '" data-sched="gantt-zoom" data-zoom="day">วัน</button>' +
          '<button type="button" class="' + (schedState.ganttZoom === 'week' ? 'active' : '') + '" data-sched="gantt-zoom" data-zoom="week">สัปดาห์</button>' +
          '<button type="button" class="' + (schedState.ganttZoom === 'month' ? 'active' : '') + '" data-sched="gantt-zoom" data-zoom="month">เดือน</button>' +
        '</span>' +
      '</div>' +
      '<div style="font-size:11.5px;display:flex;gap:10px;flex-wrap:wrap;align-items:center;">' +
        '<span><i style="display:inline-block;width:11px;height:11px;background:#00B050;border-radius:2px;"></i> On Time</span>' +
        '<span><i style="display:inline-block;width:11px;height:11px;background:#00B0F0;border-radius:2px;"></i> In Advance</span>' +
        '<span><i style="display:inline-block;width:11px;height:11px;background:#92D050;border-radius:2px;"></i> Finish/Delivered</span>' +
        '<span><i style="display:inline-block;width:11px;height:11px;background:#f59e0b;border-radius:2px;"></i> Due Soon</span>' +
        '<span><i style="display:inline-block;width:11px;height:11px;background:#dc2626;border-radius:2px;"></i> Delayed</span>' +
        '<span><i style="display:inline-block;width:11px;height:11px;background:#fee2e2;border:1px solid #fca5a5;border-radius:2px;"></i> วันหยุด/เสาร์-อาทิตย์</span>' +
      '</div>' +
    '</div>' +
    '<div class="drd-master-gantt-wrap"><table class="drd-mg-table"><thead><tr><th class="drd-mg-sticky">รหัส / โครงการ / ลูกค้า</th>' + ths + '</tr></thead><tbody>' +
    (rowsHtml || '<tr><td colspan="' + (buckets.length + 1) + '" class="empty">ไม่มีรายการตามตัวกรอง</td></tr>') +
    '</tbody></table></div>' +
    (jobs.length > 200 ? '<small class="muted">แสดง 200 รายการแรกจากทั้งหมด ' + fmtNum(jobs.length) + ' รายการ (กรุณาใช้ตัวกรอง)</small>' : '');
  }

  function renderScheduleView() {
    const ctx = getCtx();
    const state = ctx.state;
    const role = state.data.user.role;
    const canEdit = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);
    const canCreate = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'].includes(role);
    const canViewBudget = state.data.canViewBudget !== false && role !== 'STAFF';
    const projects = state.data.projects || [];
    const rollup = state.data.jobRollups || { byCategory: { ALL:{}, PROJECT:{}, MACHINE_PART:{}, TRADING:{} } };
    const filtered = filteredJobs(projects);
    const foremen = uniqueValues(projects, 'foremanName');
    const customers = uniqueValues(projects, 'customerName');

    const cards = [
      ['ALL', 'รวมทุกหมวด (ยอดจริง SQL)'],
      ['PROJECT', 'Project (P)'],
      ['MACHINE_PART', 'Machine Part (M)'],
      ['TRADING', 'Trading (T)'],
    ].map(function(c) {
      const stat = (rollup.byCategory && rollup.byCategory[c[0]]) || { count:0, activeCount:0, completedCount:0, delayedCount:0, totalValue:0 };
      const valHtml = canViewBudget ? '<div class="value">฿' + fmtMoney(stat.totalValue || 0) + '</div>' : '<div class="value">' + fmtNum(stat.count) + ' งาน</div>';
      return '<div class="drd-rollup-card ' + (schedState.category === c[0] ? 'is-active' : '') + '" data-sched="set-cat" data-cat="' + c[0] + '">' +
        '<div class="label">' + c[1] + '</div>' +
        valHtml +
        '<div class="meta"><span>' + fmtNum(stat.count) + ' รายการ</span><span>· ค้าง ' + fmtNum(stat.activeCount) + '</span><span>· เสร็จ ' + fmtNum(stat.completedCount) + '</span>' + (stat.delayedCount ? '<span style="color:#b91c1c;font-weight:700;">· ล่าช้า ' + fmtNum(stat.delayedCount) + '</span>' : '') + '</div>' +
      '</div>';
    }).join('');

    const exportUrl = '/backend/drd/export/jobs.csv?category=' + encodeURIComponent(schedState.category === 'ALL' ? '' : schedState.category) +
      '&status=' + encodeURIComponent(schedState.statusFilter) + '&q=' + encodeURIComponent(schedState.search);

    const toolbar = '<div class="panel" style="margin-bottom:12px;"><div class="panel-body" style="padding:10px 12px;display:flex;gap:8px;flex-wrap:wrap;align-items:center;">' +
      '<input type="search" data-sched="search" placeholder="ค้นหารหัส P/M/T, ชื่อ, PO, ลูกค้า, Foreman" value="' + esc(schedState.search) + '" style="flex:1;min-width:210px;padding:7px 10px;border:1px solid #cbd5e1;border-radius:8px;">' +
      '<select data-sched="filter-status" style="padding:7px 8px;border:1px solid #cbd5e1;border-radius:8px;"><option value="">สถานะทั้งหมด</option>' +
        ['PLANNING','ACTIVE','ON_HOLD','COMPLETED','DELIVERED','CANCELLED'].map(function(s) { return '<option value="' + s + '" ' + (schedState.statusFilter===s?'selected':'') + '>' + statusLabel(s) + '</option>'; }).join('') +
      '</select>' +
      '<select data-sched="filter-foreman" style="padding:7px 8px;border:1px solid #cbd5e1;border-radius:8px;"><option value="">Foreman ทั้งหมด</option>' +
        foremen.map(function(f) { return '<option value="' + esc(f) + '" ' + (schedState.foremanFilter===f?'selected':'') + '>' + esc(f) + '</option>'; }).join('') +
      '</select>' +
      '<select data-sched="filter-customer" style="padding:7px 8px;border:1px solid #cbd5e1;border-radius:8px;max-width:190px;"><option value="">ลูกค้าทั้งหมด</option>' +
        customers.map(function(c) { return '<option value="' + esc(c) + '" ' + (schedState.customerFilter===c?'selected':'') + '>' + esc(c) + '</option>'; }).join('') +
      '</select>' +
      '<select data-sched="filter-timing" style="padding:7px 8px;border:1px solid #cbd5e1;border-radius:8px;"><option value="">เวลาส่งมอบทั้งหมด</option>' +
        ['DELAYED','DUE_SOON','ON_TIME','IN_ADVANCE','TBD'].map(function(t) { return '<option value="' + t + '" ' + (schedState.timingFilter===t?'selected':'') + '>' + timingLabel(t) + '</option>'; }).join('') +
      '</select>' +
      '<span style="font-size:12px;color:#475569;font-weight:700;">พบ ' + fmtNum(filtered.length) + ' งาน</span>' +
    '</div></div>';

    let body = '';
    if (schedState.mode === 'gantt') {
      body = renderMasterGantt(filtered, state.data.holidays || []);
    } else {
      const budgetHead = canViewBudget ? '<th style="width:110px;">มูลค่า (บาท)</th>' : '';
      const rowsHtml = filtered.map(function(p) {
        const isDone = p.status === 'COMPLETED' || p.status === 'DELIVERED';
        const rowCls = isDone ? 'is-done' : (p.timingStatus === 'DELAYED' ? 'is-delayed' : '');
        const timingCls = 'drd-timing-' + String(p.timingStatus || 'tbd').toLowerCase();
        const cat = p.jobCategory || 'PROJECT';
        const budgetCell = canViewBudget
          ? ('<td>' + (canEdit ? '<input type="number" step="0.01" class="drd-sheet-input" style="text-align:right;" data-inline-id="' + esc(p.id) + '" data-inline-field="budget" value="' + esc(p.budget === '' ? '' : p.budget) + '">' : ('<span style="display:block;text-align:right;">' + fmtMoney(p.budget) + '</span>')) + '</td>')
          : '';
        return '<tr class="' + rowCls + '">' +
          '<td style="white-space:nowrap;"><span class="drd-badge-cat drd-cat-' + esc(cat) + '">' + esc(p.jobCode || catShort(cat)) + '</span></td>' +
          '<td style="min-width:210px;"><button type="button" class="link-btn" style="text-align:left;" data-action="project-detail" data-id="' + esc(p.id) + '">' + esc(p.name) + '</button>' + (p.excelStatusNote ? '<br><small class="muted">' + esc(p.excelStatusNote) + '</small>' : '') + '</td>' +
          budgetCell +
          '<td>' + esc(p.customerName || '-') + '</td>' +
          '<td>' + (canEdit ? '<input type="text" class="drd-sheet-input" data-inline-id="' + esc(p.id) + '" data-inline-field="poNumber" value="' + esc(p.poNumber || '') + '" placeholder="-">' : esc(p.poNumber || '-')) + '</td>' +
          '<td>' + (canEdit ? '<input type="date" class="drd-sheet-input" data-inline-id="' + esc(p.id) + '" data-inline-field="poDate" value="' + esc((p.poDate || '').slice(0,10)) + '">' : esc((p.poDate || '').slice(0,10) || '-')) + '</td>' +
          '<td>' + (canEdit ? '<input type="date" class="drd-sheet-input" data-inline-id="' + esc(p.id) + '" data-inline-field="dueDate" value="' + esc((p.dueDate || '').slice(0,10)) + '">' : esc((p.dueDate || '').slice(0,10) || '-')) + '</td>' +
          '<td>' + (canEdit ? '<input type="date" class="drd-sheet-input" data-inline-id="' + esc(p.id) + '" data-inline-field="actualDeliveryDate" value="' + esc((p.actualDeliveryDate || '').slice(0,10)) + '">' : esc((p.actualDeliveryDate || '').slice(0,10) || '-')) + '</td>' +
          '<td>' + (canEdit ? '<input type="text" class="drd-sheet-input" list="drdForemanList" data-inline-id="' + esc(p.id) + '" data-inline-field="foremanName" value="' + esc(p.foremanName || '') + '" placeholder="-">' : esc(p.foremanName || '-')) + '</td>' +
          '<td>' + (canEdit ? '<select class="drd-sheet-select" data-inline-id="' + esc(p.id) + '" data-inline-field="status">' + ['PLANNING','ACTIVE','ON_HOLD','COMPLETED','DELIVERED','CANCELLED'].map(function(s){ return '<option value="' + s + '" ' + (p.status===s?'selected':'') + '>' + statusLabel(s) + '</option>'; }).join('') + '</select>' : statusLabel(p.status)) + '</td>' +
          '<td><span class="drd-timing-pill ' + timingCls + '">' + timingLabel(p.timingStatus) + '</span></td>' +
          '<td style="white-space:nowrap;">' +
            '<a class="button secondary small" target="_blank" href="/backend/drd/print/barcode?projectId=' + encodeURIComponent(p.id) + '" title="พิมพ์สติกเกอร์บาร์โค้ด 80x50">BC</a> ' +
            '<button type="button" class="button secondary small" data-sched="quick-do" data-id="' + esc(p.id) + '" title="สร้างใบส่งของ (DO)">DO</button>' +
          '</td>' +
        '</tr>';
      }).join('');

      const dlOpts = foremen.map(function(f) { return '<option value="' + esc(f) + '">'; }).join('');
      body = '<datalist id="drdForemanList">' + dlOpts + '</datalist>' +
        '<div class="panel"><div style="overflow:auto;max-height:640px;"><table class="drd-sheet-table"><thead><tr>' +
        '<th>รหัส</th><th>ชื่อโครงการ / ชิ้นงาน</th>' + budgetHead + '<th>ลูกค้า</th><th>PO No.</th><th>PO Date</th><th>กำหนดส่ง</th><th>ส่งจริง</th><th>Foreman</th><th>สถานะ</th><th>เวลา</th><th>พิมพ์</th>' +
        '</tr></thead><tbody>' + (rowsHtml || '<tr><td colspan="12" class="empty">ไม่พบรายการ</td></tr>') + '</tbody></table></div></div>' +
        '<small class="muted" style="display:block;margin-top:6px;">💡 คลิกแก้ช่อง PO, วันที่, มูลค่า, Foreman หรือสถานะแล้วกด Enter / ออกจากช่องเพื่อบันทึกทันที (เหมือน Excel แต่ไม่หลุดสูตร)</small>';
    }

    const modeSwitch = '<div class="view-switch">' +
      '<button type="button" class="' + (schedState.mode === 'sheet' ? 'active' : '') + '" data-sched="set-mode" data-mode="sheet">ตารางแบบ Excel</button>' +
      '<button type="button" class="' + (schedState.mode === 'gantt' ? 'active' : '') + '" data-sched="set-mode" data-mode="gantt">Master Gantt</button>' +
    '</div>';

    return '<div class="page-actions"><div><h2>ทะเบียนงานหลัก &amp; Master Schedule (P / M / T)</h2><p>แทนที่ชีต Project, Project No., Machine Part และ TRADING พร้อมแก้ด่วนในตารางและคำนวณยอดรวมอัตโนมัติ</p></div>' +
      '<div class="quick-bar">' + modeSwitch +
      '<a class="button secondary" href="' + exportUrl + '">⬇ Export CSV</a>' +
      (canCreate ? '<button class="button" data-action="open-project">+ สร้างงานใหม่ (Auto Code)</button>' : '') +
      '</div></div>' +
      ctx.renderDrdSubTabs('schedule') +
      '<div class="drd-rollup-grid">' + cards + '</div>' +
      toolbar + body;
  }

  function renderSerialsView() {
    const ctx = getCtx();
    const serials = ctx.state.data.machineSerials || [];
    const role = ctx.state.data.user.role;
    const canManage = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE'].includes(role);
    const canReserve = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);

    const rowsHtml = serials.map(function(sn, idx) {
      return '<tr>' +
        '<td>' + (idx + 1) + '</td>' +
        '<td style="font-family:monospace;font-weight:800;">' + esc(sn.serialNo) + '</td>' +
        '<td>' + esc(sn.machineName || '(จองเลขไว้)') + '</td>' +
        '<td style="font-family:monospace;">' + esc(sn.machineCode || '-') + '</td>' +
        '<td>' + esc(sn.customerName || '-') + '</td>' +
        '<td>' + esc((sn.poDate || '').slice(0,10) || '-') + '</td>' +
        '<td>' + esc(sn.deliveryLabel || '-') + '</td>' +
        '<td><span class="status ' + esc(String(sn.status).toLowerCase()) + '">' + esc(sn.status) + '</span></td>' +
        '<td>' + (canManage ? '<button class="button secondary small" data-sched="edit-serial" data-id="' + esc(sn.id) + '">แก้ไข</button>' : '') + '</td>' +
      '</tr>';
    }).join('');

    return '<div class="page-actions"><div><h2>ทะเบียน Serial Number เครื่องจักร</h2><p>แทนที่ชีต Serial Number MC. (รูปแบบ NNNYYMM) พร้อมจองเลขล่วงหน้าได้</p></div>' +
      '<div class="quick-bar">' +
        (canReserve ? '<button class="button secondary" data-sched="reserve-serials">+ จองเลขล่วงหน้า</button>' : '') +
        (canManage ? '<button class="button" data-sched="new-serial">+ บันทึก Serial ใหม่</button>' : '') +
      '</div></div>' +
      ctx.renderDrdSubTabs('serials') +
      '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>#</th><th>Serial No.</th><th>ชื่อเครื่องจักร</th><th>Project Code</th><th>ลูกค้า</th><th>PO Date</th><th>กำหนดส่ง</th><th>สถานะ</th><th></th></tr></thead><tbody>' +
      (rowsHtml || '<tr><td colspan="9" class="empty">ยังไม่มีข้อมูล Serial Number</td></tr>') + '</tbody></table></div></div>';
  }

  function renderSuppliersTab(canManage, tabBar) {
    const ctx = getCtx();
    const all = ctx.state.data.suppliers || [];
    const list = all.filter(function(s) {
      return schedState.supplierTab === 'ALL' || s.creditStatus === schedState.supplierTab;
    });
    const cashCnt = all.filter(function(s) { return s.creditStatus === 'CASH_NO_CREDIT'; }).length;
    const creditCnt = all.filter(function(s) { return s.creditStatus === 'CREDIT'; }).length;

    const rowsHtml = list.map(function(s, i) {
      const badge = s.creditStatus === 'CREDIT'
        ? '<span class="drd-timing-pill drd-timing-on_time">เครดิต ' + (s.creditDays || 30) + ' วัน</span>'
        : '<span class="drd-timing-pill drd-timing-due_soon">เงินสด / ยังไม่ได้เครดิต</span>';
      return '<tr><td>' + (i + 1) + '</td><td><strong>' + esc(s.name) + '</strong></td><td>' + esc(s.specialty || '-') + '</td><td>' + badge + '</td><td>' + esc(s.contactName || '-') + (s.phone ? '<br><small class="muted">' + esc(s.phone) + '</small>' : '') + '</td><td>' + (s.isActive ? 'ใช้งาน' : 'ปิดใช้งาน') + '</td><td>' + (canManage ? '<button class="button secondary small" data-sched="edit-supplier" data-id="' + esc(s.id) + '">แก้ไข</button>' : '') + '</td></tr>';
    }).join('');

    return '<div class="page-actions"><div><h2>Stock สินค้า &amp; ซับคอนแทรคเตอร์ / ร้านค้า</h2><p>รวมทะเบียน "ร้านที่ยังไม่ได้เครดิต" จาก Excel พร้อมประเภทงาน (ทำชิ้นงาน, เจียร์, ชุบแข็ง, วายคัต, เหล็ก ฯลฯ)</p></div>' +
      '<div class="quick-bar">' + (canManage ? '<button class="button" data-sched="new-supplier">+ เพิ่มร้านค้า/ซับฯ</button>' : '') + '</div></div>' +
      tabBar +
      '<div style="display:flex;gap:8px;margin-bottom:10px;">' +
        '<button class="button small ' + (schedState.supplierTab==='ALL'?'':'secondary') + '" data-sched="sup-filter" data-val="ALL">ทั้งหมด (' + all.length + ')</button>' +
        '<button class="button small ' + (schedState.supplierTab==='CASH_NO_CREDIT'?'':'secondary') + '" data-sched="sup-filter" data-val="CASH_NO_CREDIT">เงินสด / ยังไม่ได้เครดิต (' + cashCnt + ')</button>' +
        '<button class="button small ' + (schedState.supplierTab==='CREDIT'?'':'secondary') + '" data-sched="sup-filter" data-val="CREDIT">เครดิต (' + creditCnt + ')</button>' +
      '</div>' +
      '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>#</th><th>ชื่อร้าน / ซับคอนแทรคเตอร์</th><th>ประเภทงาน / สินค้า</th><th>เงื่อนไขชำระเงิน</th><th>ผู้ติดต่อ / โทร</th><th>สถานะ</th><th></th></tr></thead><tbody>' +
      (rowsHtml || '<tr><td colspan="7" class="empty">ยังไม่มีข้อมูลร้านค้า</td></tr>') + '</tbody></table></div></div>';
  }

  function renderDocumentsView() {
    const ctx = getCtx();
    const d = ctx.state.data;
    const role = d.user.role;
    const isAdmin = role === 'ADMIN' || role === 'PROGRAMMER';
    const tab = schedState.docTab;
    const templates = d.barcodeTemplates || {};
    const dos = d.deliveryOrders || [];
    const srs = d.serviceReports || [];
    const labels = d.addressLabels || [];
    const customers = d.customers || [];
    const holidays = d.holidays || [];
    const projects = d.projects || [];

    const tabs = [
      ['barcode', '🏷 บาร์โค้ด 80×50'],
      ['delivery', '📄 ใบส่งของ DO (' + dos.length + ')'],
      ['service', '🛠 Service Report (' + srs.length + ')'],
      ['address', '📮 ฉลากที่อยู่ (' + labels.length + ')'],
      ['customers', '🏢 ลูกค้า & รวมชื่อซ้ำ (' + customers.length + ')'],
      ['holidays', '📅 วันหยุด Gantt (' + holidays.length + ')'],
    ];
    if (isAdmin) tabs.push(['import', '⬆ นำเข้า Excel']);

    const tabBar = '<div class="tab-bar">' + tabs.map(function(t) {
      return '<button type="button" class="tab-btn ' + (tab === t[0] ? 'active' : '') + '" data-sched="doc-tab" data-tab="' + t[0] + '">' + t[1] + '</button>';
    }).join('') + '</div>';

    let body = '';
    if (tab === 'barcode') {
      const tplOpts = Object.keys(templates).map(function(k) {
        return '<option value="' + esc(k) + '">' + esc(templates[k].label) + ' (' + esc(templates[k].refLabel) + ')</option>';
      }).join('');
      const projOpts = '<option value="">-- กรอกเอง / ไม่ผูกงาน --</option>' + projects.slice(0, 300).map(function(p) {
        return '<option value="' + esc(p.id) + '">' + esc((p.jobCode ? '[' + p.jobCode + '] ' : '') + p.name + ' — ' + p.customerName) + '</option>';
      }).join('');
      body = '<div class="panel"><div class="panel-header"><h3>พิมพ์สติกเกอร์บาร์โค้ด 80×50 mm (SVG Code 128 จริง)</h3><small>แทนที่ชีต Bar code ทั้ง 7 ลูกค้า (Sanko, THS, SCI, DOCKWEILER, SIGMA, N2M, RAISE)</small></div><div class="panel-body">' +
        '<form method="get" action="/backend/drd/print/barcode" target="_blank" class="form-grid">' +
          '<div class="form-group"><label>เลือกจากงานในระบบ (Auto-fill)</label><select name="projectId">' + projOpts + '</select></div>' +
          '<div class="form-group"><label>แม่แบบลูกค้า</label><select name="template">' + tplOpts + '</select></div>' +
          '<div class="form-group"><label>บาร์โค้ดสร้างจาก</label><select name="barcodeBy"><option value="AUTO">อัตโนมัติ (PO / Ref / Drawing)</option><option value="DRAWING">Drawing No.</option><option value="JOBCODE">Job Code (P/M/T)</option></select></div>' +
          '<div class="form-group"><label>จำนวนดวง (Copies)</label><input type="number" name="copies" min="1" max="50" value="1"></div>' +
          '<div class="form-group"><label>Customer (กรณีกรอกเอง)</label><input type="text" name="customer"></div>' +
          '<div class="form-group"><label>Ref No. / PO No.</label><input type="text" name="refNo"></div>' +
          '<div class="form-group"><label>Part Name</label><input type="text" name="partName"></div>' +
          '<div class="form-group"><label>Drawing No.</label><input type="text" name="drawingNo"></div>' +
          '<div class="form-group"><label>Qty</label><input type="text" name="qty" value="1"></div>' +
          '<div class="form-group"><label>Delivery Date (DD/MM/YYYY)</label><input type="text" name="deliveryDate"></div>' +
          '<div class="form-group full" style="display:flex;justify-content:flex-end;"><button type="submit" class="button">🖨 เปิดหน้าพิมพ์สติกเกอร์ 80×50 mm</button></div>' +
        '</form></div></div>';
    } else if (tab === 'delivery') {
      const rows = dos.map(function(o) {
        return '<tr><td style="font-family:monospace;font-weight:700;">' + esc(o.doNumber) + '</td><td>' + esc((o.issueDate||'').slice(0,10)) + '</td><td>' + esc(o.customerName) + '</td><td>' + esc(o.placeDelivery || '-') + '</td><td>' + esc(o.refPo || '-') + '</td><td>' + (o.items ? o.items.length : 0) + ' รายการ</td><td>' + esc(o.status) + '</td><td style="white-space:nowrap;"><a class="button small" target="_blank" href="/backend/drd/print/delivery-order/' + encodeURIComponent(o.id) + '?copy=BOTH">🖨 พิมพ์ A4</a> <button class="button secondary small" data-sched="edit-do" data-id="' + esc(o.id) + '">แก้ไข</button></td></tr>';
      }).join('');
      body = '<div class="panel"><div class="panel-header"><h3>ใบส่งสินค้า / Delivery Order (A4)</h3><button class="button small" data-sched="new-do">+ สร้างใบส่งของ (DO)</button></div><div class="table-wrap"><table class="data-table"><thead><tr><th>DO No.</th><th>วันที่</th><th>ลูกค้า</th><th>สถานที่ส่ง</th><th>Ref.PO</th><th>รายการ</th><th>สถานะ</th><th></th></tr></thead><tbody>' + (rows || '<tr><td colspan="8" class="empty">ยังไม่มีใบส่งของ</td></tr>') + '</tbody></table></div></div>';
    } else if (tab === 'service') {
      const rows = srs.map(function(r) {
        return '<tr><td style="font-family:monospace;font-weight:700;">' + esc(r.reportNo) + '</td><td>' + esc(r.customerName) + '</td><td>' + esc(r.machineType || '-') + ' ' + esc(r.machineNo || '') + '</td><td>' + esc((r.purposes||[]).join(', ') || '-') + '</td><td>' + esc(r.status) + '</td><td style="white-space:nowrap;"><a class="button small" target="_blank" href="/backend/drd/print/service-report/' + encodeURIComponent(r.id) + '">🖨 พิมพ์ A4</a> <button class="button secondary small" data-sched="edit-sr" data-id="' + esc(r.id) + '">แก้ไข</button></td></tr>';
      }).join('');
      body = '<div class="panel"><div class="panel-header"><h3>รายงานบริการภาคสนาม / Service Report (A4)</h3><button class="button small" data-sched="new-sr">+ สร้าง Service Report</button></div><div class="table-wrap"><table class="data-table"><thead><tr><th>Report No.</th><th>ลูกค้า</th><th>เครื่องจักร</th><th>วัตถุประสงค์</th><th>สถานะ</th><th></th></tr></thead><tbody>' + (rows || '<tr><td colspan="6" class="empty">ยังไม่มี Service Report</td></tr>') + '</tbody></table></div></div>';
    } else if (tab === 'address') {
      const rows = labels.map(function(l) {
        return '<tr><td>' + esc(l.labelType) + '</td><td><strong>' + esc(l.title || l.name) + '</strong><br><small class="muted">' + esc(l.name) + '</small></td><td style="white-space:pre-line;font-size:12px;">' + esc(l.addressLines || '-') + '</td><td>' + esc(l.phone || '-') + (l.taxId ? '<br><small>TAX: ' + esc(l.taxId) + '</small>' : '') + '</td><td style="white-space:nowrap;"><a class="button small" target="_blank" href="/backend/drd/print/address-label/' + encodeURIComponent(l.id) + '">🖨 80×50</a> <button class="button secondary small" data-sched="edit-label" data-id="' + esc(l.id) + '">แก้ไข</button></td></tr>';
      }).join('');
      body = '<div class="panel"><div class="panel-header"><h3>ฉลากที่อยู่ DRD / ผู้ส่ง / ผู้รับไปรษณีย์ (80×50 mm)</h3><button class="button small" data-sched="new-label">+ เพิ่มฉลากที่อยู่</button></div><div class="table-wrap"><table class="data-table"><thead><tr><th>ประเภท</th><th>ชื่อ / หัวข้อ</th><th>ที่อยู่</th><th>โทร / Tax ID</th><th></th></tr></thead><tbody>' + (rows || '<tr><td colspan="5" class="empty">ยังไม่มีฉลากที่อยู่</td></tr>') + '</tbody></table></div></div>';
    } else if (tab === 'customers') {
      const rows = customers.map(function(c) {
        return '<tr><td><strong>' + esc(c.name) + '</strong></td><td>' + esc(c.shortCode || '-') + '</td><td>' + esc(c.labelTemplate || 'STANDARD') + '</td><td><small>' + esc((c.aliases || []).join(', ') || '-') + '</small></td><td><button class="button secondary small" data-sched="edit-customer" data-id="' + esc(c.id) + '">แก้ไข</button></td></tr>';
      }).join('');
      const opts = customers.map(function(c) { return '<option value="' + esc(c.id) + '">' + esc(c.name) + '</option>'; }).join('');
      body = '<div class="panel" style="margin-bottom:14px;"><div class="panel-header"><h3>รวมชื่อลูกค้าที่สะกดซ้ำ (Merge Duplicate Customers)</h3></div><div class="panel-body">' +
        '<form data-sched-form="merge-customer" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">' +
          '<div class="form-group"><label>ลูกค้าเดิม (จะถูกปิด)</label><select name="sourceId" required>' + opts + '</select></div>' +
          '<div class="form-group"><label>รวมเข้ากับลูกค้าหลัก</label><select name="targetId" required>' + opts + '</select></div>' +
          '<button type="submit" class="button">รวมชื่อลูกค้า</button>' +
        '</form></div></div>' +
        '<div class="panel"><div class="panel-header"><h3>รายชื่อลูกค้าทั้งหมด</h3><button class="button small" data-sched="new-customer">+ เพิ่มลูกค้า</button></div><div class="table-wrap"><table class="data-table"><thead><tr><th>ชื่อลูกค้า</th><th>รหัสย่อ</th><th>แม่แบบบาร์โค้ด</th><th>ชื่อเดิม (Aliases)</th><th></th></tr></thead><tbody>' + (rows || '<tr><td colspan="5" class="empty">ยังไม่มีข้อมูลลูกค้า</td></tr>') + '</tbody></table></div></div>';
    } else if (tab === 'holidays') {
      const rows = holidays.map(function(h) {
        return '<tr><td>' + esc((h.holidayDate||'').slice(0,10)) + '</td><td>' + esc(h.title) + '</td><td><button class="button secondary small" data-sched="del-holiday" data-id="' + esc(h.id) + '">ลบ</button></td></tr>';
      }).join('');
      body = '<div class="panel" style="margin-bottom:14px;"><div class="panel-header"><h3>เพิ่มวันหยุดบริษัท / นักขัตฤกษ์ (แสดงแถบสีแดงบน Master Gantt)</h3></div><div class="panel-body">' +
        '<form data-sched-form="holiday" style="display:flex;gap:10px;flex-wrap:wrap;align-items:flex-end;">' +
          '<div class="form-group"><label>วันที่</label><input type="date" name="holidayDate" required></div>' +
          '<div class="form-group" style="flex:1;min-width:220px;"><label>ชื่อวันหยุด</label><input type="text" name="title" required placeholder="เช่น วันสงกรานต์ / หยุดโรงงาน"></div>' +
          '<button type="submit" class="button">+ เพิ่มวันหยุด</button>' +
        '</form></div></div>' +
        '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>วันที่</th><th>ชื่อวันหยุด</th><th></th></tr></thead><tbody>' + (rows || '<tr><td colspan="3" class="empty">ยังไม่มีวันหยุด (เสาร์-อาทิตย์ไฮไลต์สีแดงให้อัตโนมัติอยู่แล้ว)</td></tr>') + '</tbody></table></div></div>';
    } else if (tab === 'import' && isAdmin) {
      let previewHtml = '';
      const pv = schedState.excelPreview;
      if (pv) {
        const fmRows = (pv.foremen || []).map(function(fn) {
          const sug = (pv.foremanSuggestions && pv.foremanSuggestions[fn]) || {};
          const uOpts = '<option value="">-- เก็บเฉพาะชื่อเดิม (' + esc(fn) + ') --</option>' + (pv.users || []).map(function(u) {
            return '<option value="' + esc(u.id) + '" ' + (sug.userId === u.id ? 'selected' : '') + '>' + esc(u.fullName) + ' (' + esc(u.role) + ')</option>';
          }).join('');
          return '<tr><td><strong>' + esc(fn) + '</strong></td><td><select class="drd-sheet-select" data-fm-map="' + esc(fn) + '">' + uOpts + '</select></td></tr>';
        }).join('');
        const anRows = (pv.anomalies || []).slice(0, 40).map(function(a) {
          return '<tr><td><code>' + esc(a.type) + '</code></td><td>' + esc(a.sheet) + (a.row ? '!R' + a.row : '') + '</td><td>' + esc(a.code || '-') + '</td><td>' + esc(a.detail) + '</td></tr>';
        }).join('');
        previewHtml = '<div class="panel" style="margin-top:14px;"><div class="panel-header"><h3>ผล Dry-Run Preview: ' + esc(pv.file) + '</h3><button class="button" data-sched="commit-excel">✅ ยืนยันนำเข้าลงฐานข้อมูล</button></div><div class="panel-body">' +
          '<div class="drd-rollup-grid">' +
            '<div class="drd-rollup-card"><div class="label">PROJECT (P)</div><div class="value">฿' + fmtMoney(pv.summary.byCategory.PROJECT.value) + '</div><div class="meta">' + pv.summary.byCategory.PROJECT.count + ' งาน</div></div>' +
            '<div class="drd-rollup-card"><div class="label">MACHINE PART (M)</div><div class="value">฿' + fmtMoney(pv.summary.byCategory.MACHINE_PART.value) + '</div><div class="meta">' + pv.summary.byCategory.MACHINE_PART.count + ' งาน</div></div>' +
            '<div class="drd-rollup-card"><div class="label">TRADING (T)</div><div class="value">฿' + fmtMoney(pv.summary.byCategory.TRADING.value) + '</div><div class="meta">' + pv.summary.byCategory.TRADING.count + ' งาน</div></div>' +
            '<div class="drd-rollup-card"><div class="label">Serial / ร้านค้า / ฉลาก</div><div class="value">' + pv.serialCount + ' / ' + pv.supplierCount + ' / ' + pv.labelCount + '</div><div class="meta">พบข้อสังเกต ' + pv.summary.anomalyCount + ' รายการ</div></div>' +
          '</div>' +
          '<h4>จับคู่ชื่อ Foreman กับบัญชีในระบบ (drd_users)</h4>' +
          '<table class="data-table" style="margin-bottom:14px;"><thead><tr><th>ชื่อใน Excel</th><th>ผูกบัญชีผู้ใช้ (เว้นว่างเพื่อเก็บเฉพาะชื่อเดิมได้)</th></tr></thead><tbody>' + fmRows + '</tbody></table>' +
          '<h4>Anomaly Report (ข้อสังเกตที่ระบบตรวจพบอัตโนมัติ)</h4>' +
          '<div style="max-height:280px;overflow:auto;"><table class="data-table"><thead><tr><th>ประเภท</th><th>ชีต/แถว</th><th>รหัส</th><th>รายละเอียด</th></tr></thead><tbody>' + (anRows || '<tr><td colspan="4" class="empty">ไม่พบความผิดปกติ</td></tr>') + '</tbody></table></div>' +
        '</div></div>';
      }
      body = '<div class="panel"><div class="panel-header"><h3>นำเข้าไฟล์ Excel Schedule Plan (.xlsx)</h3><small>รองรับ Dry-run Preview ก่อนเขียนจริง และนำเข้าซ้ำได้โดยไม่เกิดข้อมูลเบิ้ล</small></div><div class="panel-body">' +
        '<form id="drdExcelUploadForm" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;">' +
          '<input type="file" name="excel_file" accept=".xlsx" required>' +
          '<button type="submit" class="button">🔍 วิเคราะห์ &amp; Preview (Dry-Run)</button>' +
        '</form>' +
        '<p class="muted" style="margin-top:8px;font-size:12px;">หรือรันผ่าน CLI: <code>C:\\php74\\php.exe artisan drd:import-schedule-excel "path/to/file.xlsx" --dry-run</code></p>' +
      '</div></div>' + previewHtml;
    }

    return '<div class="page-actions"><div><h2>ศูนย์เอกสาร &amp; ป้ายพิมพ์ (Print Center)</h2><p>รวมสติกเกอร์บาร์โค้ด 80×50 mm (7 ลูกค้า), ฉลากไปรษณีย์, ใบส่งของ (DO), Service Report และนำเข้า/ส่งออก Excel</p></div>' +
      '<div class="quick-bar"><a class="button secondary" href="/backend/drd/export/jobs.csv">⬇ Export Jobs CSV</a></div></div>' +
      tabBar + body;
  }

  function openSerialModal(sn) {
    const ctx = getCtx();
    const isEdit = !!sn;
    const item = sn || {};
    ctx.openModal(isEdit ? 'แก้ไข Serial No. ' + item.serialNo : 'บันทึก Serial Number ใหม่',
      '<form data-sched-form="serial">' +
        '<input type="hidden" name="id" value="' + esc(item.id || '') + '">' +
        '<div class="form-grid">' +
          '<div class="form-group"><label>Serial No. (เว้นว่างให้ออกอัตโนมัติ)</label><input name="serialNo" value="' + esc(item.serialNo || '') + '" placeholder="เช่น 0222612"></div>' +
          '<div class="form-group"><label>Project Code</label><input name="machineCode" value="' + esc(item.machineCode || '') + '" placeholder="เช่น BTM-2201"></div>' +
          '<div class="form-group full"><label>ชื่อเครื่องจักร</label><input name="machineName" value="' + esc(item.machineName || '') + '"></div>' +
          '<div class="form-group"><label>ลูกค้า</label><input name="customerName" value="' + esc(item.customerName || '') + '"></div>' +
          '<div class="form-group"><label>PO Date</label><input type="date" name="poDate" value="' + esc((item.poDate||'').slice(0,10)) + '"></div>' +
          '<div class="form-group"><label>กำหนดส่ง / หมายเหตุเดือน</label><input name="deliveryLabel" value="' + esc(item.deliveryLabel || '') + '" placeholder="เช่น 2026-03"></div>' +
          '<div class="form-group"><label>สถานะ</label><select name="status">' + ['RESERVED','IN_PRODUCTION','COMPLETED','DELIVERED'].map(function(s){ return '<option value="'+s+'" '+(item.status===s?'selected':'')+'>'+s+'</option>'; }).join('') + '</select></div>' +
        '</div>' +
        '<div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div>' +
      '</form>');
  }

  function openSupplierModal(sup) {
    const ctx = getCtx();
    const item = sup || {};
    ctx.openModal(sup ? 'แก้ไขร้านค้า / ซับฯ' : 'เพิ่มร้านค้า / ซับฯ',
      '<form data-sched-form="supplier">' +
        '<input type="hidden" name="id" value="' + esc(item.id || '') + '">' +
        '<div class="form-grid">' +
          '<div class="form-group"><label>ชื่อร้าน / บริษัท *</label><input name="name" required value="' + esc(item.name || '') + '"></div>' +
          '<div class="form-group"><label>ประเภทงาน / สินค้า</label><input name="specialty" value="' + esc(item.specialty || '') + '" placeholder="เช่น เจียร์งาน, ชุบแข็ง, วายคัต"></div>' +
          '<div class="form-group"><label>เงื่อนไขชำระเงิน</label><select name="creditStatus"><option value="CASH_NO_CREDIT" '+(item.creditStatus!=='CREDIT'?'selected':'')+'>เงินสด / ยังไม่ได้เครดิต</option><option value="CREDIT" '+(item.creditStatus==='CREDIT'?'selected':'')+'>เครดิต</option></select></div>' +
          '<div class="form-group"><label>จำนวนวันเครดิต</label><input type="number" name="creditDays" value="' + esc(item.creditDays || 0) + '"></div>' +
          '<div class="form-group"><label>ผู้ติดต่อ</label><input name="contactName" value="' + esc(item.contactName || '') + '"></div>' +
          '<div class="form-group"><label>เบอร์โทร</label><input name="phone" value="' + esc(item.phone || '') + '"></div>' +
          '<div class="form-group full"><label>หมายเหตุ</label><textarea name="note">' + esc(item.note || '') + '</textarea></div>' +
        '</div>' +
        '<div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div>' +
      '</form>');
  }

  function openDoModal(existing, fromProject) {
    const ctx = getCtx();
    const o = existing || {};
    const items = (o.items && o.items.length) ? o.items : (fromProject ? [{ description: fromProject.name, qty: fromProject.quantity || 1, unit: fromProject.unit || 'SET', remark: '' }] : [{ description: '', qty: 1, unit: 'JOB', remark: '' }]);
    const itemLines = items.map(function(it) {
      return (it.description || '') + ' | ' + (it.qty || 1) + ' | ' + (it.unit || 'PCS') + ' | ' + (it.remark || '');
    }).join('\n');
    ctx.openModal(existing ? 'แก้ไขใบส่งของ ' + o.doNumber : 'สร้างใบส่งของ (Delivery Order)',
      '<form data-sched-form="do">' +
        '<input type="hidden" name="id" value="' + esc(o.id || '') + '">' +
        '<input type="hidden" name="projectId" value="' + esc(o.projectId || (fromProject ? fromProject.id : '')) + '">' +
        '<div class="form-grid">' +
          '<div class="form-group"><label>วันที่ออกเอกสาร</label><input type="date" name="issueDate" value="' + esc((o.issueDate || new Date().toISOString().slice(0,10)).slice(0,10)) + '"></div>' +
          '<div class="form-group"><label>Ref. PO</label><input name="refPo" value="' + esc(o.refPo || (fromProject ? (fromProject.poNumber || '') : '')) + '"></div>' +
          '<div class="form-group full"><label>ชื่อลูกค้า *</label><input name="customerName" required value="' + esc(o.customerName || (fromProject ? (fromProject.customerName || '') : '')) + '"></div>' +
          '<div class="form-group full"><label>ที่อยู่ลูกค้า</label><textarea name="customerAddress">' + esc(o.customerAddress || '') + '</textarea></div>' +
          '<div class="form-group"><label>โทร</label><input name="customerTel" value="' + esc(o.customerTel || '') + '"></div>' +
          '<div class="form-group"><label>FAX</label><input name="customerFax" value="' + esc(o.customerFax || '') + '"></div>' +
          '<div class="form-group"><label>Place Delivery</label><input name="placeDelivery" value="' + esc(o.placeDelivery || '') + '" placeholder="เช่น MCCT / THACOM"></div>' +
          '<div class="form-group"><label>โหมดพิมพ์</label><select name="copyMode"><option value="BOTH" '+(o.copyMode==='BOTH'?'selected':'')+'>ต้นฉบับ + สำเนาลูกค้า</option><option value="ORIGINAL" '+(o.copyMode==='ORIGINAL'?'selected':'')+'>ต้นฉบับอย่างเดียว</option><option value="CUSTOMER" '+(o.copyMode==='CUSTOMER'?'selected':'')+'>สำเนาลูกค้า</option></select></div>' +
          '<div class="form-group full"><label>รายการสินค้า (1 บรรทัด = 1 รายการ, รูปแบบ: รายละเอียด | จำนวน | หน่วย | หมายเหตุ)</label><textarea name="itemsText" rows="5" placeholder="TRANSPORTATION FEE | 1 | JOB | ">' + esc(itemLines) + '</textarea></div>' +
        '</div>' +
        '<div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึกใบส่งของ</button></div>' +
      '</form>');
  }

  function openSrModal(existing) {
    const ctx = getCtx();
    const r = existing || {};
    const purposes = r.purposes || [];
    const logsText = (r.logs || []).map(function(l) {
      return [l.workDate||'', l.startTime||'', l.finishTime||'', l.description||'', l.isComplete?'1':'0'].join(' | ');
    }).join('\n');
    const partsText = (r.partsUsed || []).map(function(p) {
      return [p.partName||'', p.partNo||'', p.qty||'', p.note||''].join(' | ');
    }).join('\n');
    ctx.openModal(existing ? 'แก้ไข Service Report ' + r.reportNo : 'สร้าง Service Report',
      '<form data-sched-form="sr">' +
        '<input type="hidden" name="id" value="' + esc(r.id || '') + '">' +
        '<div class="form-grid">' +
          '<div class="form-group"><label>ชื่อลูกค้า *</label><input name="customerName" required value="' + esc(r.customerName || '') + '"></div>' +
          '<div class="form-group"><label>ผู้แจ้ง / Requested</label><input name="requestedBy" value="' + esc(r.requestedBy || '') + '"></div>' +
          '<div class="form-group"><label>ประเภทเครื่องจักร</label><input name="machineType" value="' + esc(r.machineType || '') + '"></div>' +
          '<div class="form-group"><label>Machine No.</label><input name="machineNo" value="' + esc(r.machineNo || '') + '"></div>' +
          '<div class="form-group full"><label>วัตถุประสงค์</label><div style="display:flex;gap:10px;flex-wrap:wrap;">' +
            ['INSTALLATION','IMPROVE','REPAIR','CHECK','MODIFY','OTHER'].map(function(p) {
              return '<label style="font-weight:500;"><input type="checkbox" name="purposes[]" value="'+p+'" '+(purposes.indexOf(p)>-1?'checked':'')+'> '+p+'</label>';
            }).join('') +
          '</div></div>' +
          '<div class="form-group full"><label>บันทึกเวลาทำงาน (บรรทัดละ 1 วัน: YYYY-MM-DD | 08:00 | 17:00 | รายละเอียด | 1=เสร็จ)</label><textarea name="logsText" rows="4">' + esc(logsText) + '</textarea></div>' +
          '<div class="form-group full"><label>รายการอะไหล่ที่ใช้ (Part Name | Part No. | QTY | Note)</label><textarea name="partsText" rows="3">' + esc(partsText) + '</textarea></div>' +
          '<div class="form-group"><label>ค่าอะไหล่ (Part Fee)</label><select name="partFeeType"><option value="NONE">ไม่ระบุ</option><option value="CHARGE" '+(r.partFeeType==='CHARGE'?'selected':'')+'>Charge</option><option value="FREE" '+(r.partFeeType==='FREE'?'selected':'')+'>Free of Charge</option></select></div>' +
          '<div class="form-group"><label>ค่าบริการ (Service Fee)</label><select name="serviceFeeType"><option value="NONE">ไม่ระบุ</option><option value="CHARGE" '+(r.serviceFeeType==='CHARGE'?'selected':'')+'>Charge</option><option value="FREE" '+(r.serviceFeeType==='FREE'?'selected':'')+'>Free of Charge</option></select></div>' +
          '<div class="form-group"><label>Service Engineer</label><input name="serviceEngineerName" value="' + esc(r.serviceEngineerName || '') + '"></div>' +
          '<div class="form-group"><label>ผู้ตรวจรับ (Customer)</label><input name="acceptedByName" value="' + esc(r.acceptedByName || '') + '"></div>' +
        '</div>' +
        '<div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก Service Report</button></div>' +
      '</form>');
  }

  function openLabelModal(existing) {
    const ctx = getCtx();
    const l = existing || {};
    ctx.openModal(existing ? 'แก้ไขฉลากที่อยู่' : 'เพิ่มฉลากที่อยู่ 80×50 mm',
      '<form data-sched-form="label">' +
        '<input type="hidden" name="id" value="' + esc(l.id || '') + '">' +
        '<div class="form-grid">' +
          '<div class="form-group"><label>ประเภท</label><select name="labelType"><option value="RECIPIENT" '+(l.labelType==='RECIPIENT'?'selected':'')+'>ผู้รับ (Recipient)</option><option value="SENDER" '+(l.labelType==='SENDER'?'selected':'')+'>ผู้ส่ง (Sender)</option><option value="COMPANY_PROFILE" '+(l.labelType==='COMPANY_PROFILE'?'selected':'')+'>ข้อมูลบริษัท (DRD)</option></select></div>' +
          '<div class="form-group"><label>ชื่อเรียกย่อ (Title)</label><input name="title" value="' + esc(l.title || '') + '"></div>' +
          '<div class="form-group full"><label>ชื่อบริษัท / ผู้รับ *</label><input name="name" required value="' + esc(l.name || '') + '"></div>' +
          '<div class="form-group"><label>เบอร์โทร</label><input name="phone" value="' + esc(l.phone || '') + '"></div>' +
          '<div class="form-group"><label>เลขผู้เสียภาษี</label><input name="taxId" value="' + esc(l.taxId || '') + '"></div>' +
          '<div class="form-group full"><label>ที่อยู่ (แยกบรรทัดตามต้องการ)</label><textarea name="addressLines" rows="4">' + esc(l.addressLines || '') + '</textarea></div>' +
        '</div>' +
        '<div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div>' +
      '</form>');
  }

  function openCustomerModal(existing) {
    const ctx = getCtx();
    const c = existing || {};
    const tpls = (ctx.state.data && ctx.state.data.barcodeTemplates) || { STANDARD: { label: 'Standard' } };
    ctx.openModal(existing ? 'แก้ไขลูกค้า' : 'เพิ่มลูกค้า',
      '<form data-sched-form="customer">' +
        '<input type="hidden" name="id" value="' + esc(c.id || '') + '">' +
        '<div class="form-grid">' +
          '<div class="form-group"><label>ชื่อลูกค้าหลัก *</label><input name="name" required value="' + esc(c.name || '') + '"></div>' +
          '<div class="form-group"><label>รหัสย่อ</label><input name="shortCode" value="' + esc(c.shortCode || '') + '"></div>' +
          '<div class="form-group"><label>แม่แบบบาร์โค้ด</label><select name="labelTemplate">' + Object.keys(tpls).map(function(k){ return '<option value="'+k+'" '+(c.labelTemplate===k?'selected':'')+'>'+esc(tpls[k].label)+'</option>'; }).join('') + '</select></div>' +
          '<div class="form-group"><label>โทรศัพท์</label><input name="phone" value="' + esc(c.phone || '') + '"></div>' +
          '<div class="form-group full"><label>ชื่อเดิม/Aliases (คั่นด้วยจุลภาค ,)</label><input name="aliasesText" value="' + esc((c.aliases||[]).join(', ')) + '"></div>' +
          '<div class="form-group full"><label>ที่อยู่</label><textarea name="address">' + esc(c.address || '') + '</textarea></div>' +
        '</div>' +
        '<div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div>' +
      '</form>');
  }

  function bindEvents() {
    document.addEventListener('click', function(ev) {
      const btn = ev.target.closest('[data-sched]');
      if (!btn) return;
      const act = btn.dataset.sched;
      const ctx = getCtx();
      if (!ctx.state) return;

      if (act === 'set-cat') { schedState.category = btn.dataset.cat; ctx.renderView(); }
      else if (act === 'set-mode') { schedState.mode = btn.dataset.mode; ctx.renderView(); }
      else if (act === 'gantt-zoom') { schedState.ganttZoom = btn.dataset.zoom; ctx.renderView(); }
      else if (act === 'gantt-shift') { schedState.ganttStartOffsetMonths += Number(btn.dataset.delta || 0); ctx.renderView(); }
      else if (act === 'gantt-today') { schedState.ganttStartOffsetMonths = -1; ctx.renderView(); }
      else if (act === 'doc-tab') { schedState.docTab = btn.dataset.tab; ctx.renderView(); }
      else if (act === 'sup-filter') { schedState.supplierTab = btn.dataset.val; ctx.renderView(); }
      else if (act === 'new-serial') openSerialModal(null);
      else if (act === 'edit-serial') openSerialModal((ctx.state.data.machineSerials||[]).find(function(x){return x.id===btn.dataset.id;}));
      else if (act === 'reserve-serials') {
        const cnt = Number(prompt('ต้องการจองเลข Serial ล่วงหน้ากี่เลข? (1-20)', '3') || '0');
        if (cnt > 0) {
          ctx.server('reserveMachineSerials', { count: cnt }).then(function(res) {
            ctx.state.data.machineSerials = res.machineSerials;
            ctx.toast('จองเลขแล้ว: ' + res.created.join(', '));
            ctx.renderView();
          }).catch(function(e){ ctx.toast(e.message, 'error'); });
        }
      }
      else if (act === 'new-supplier') openSupplierModal(null);
      else if (act === 'edit-supplier') openSupplierModal((ctx.state.data.suppliers||[]).find(function(x){return x.id===btn.dataset.id;}));
      else if (act === 'new-do') openDoModal(null, null);
      else if (act === 'edit-do') openDoModal((ctx.state.data.deliveryOrders||[]).find(function(x){return x.id===btn.dataset.id;}), null);
      else if (act === 'quick-do') openDoModal(null, (ctx.state.data.projects||[]).find(function(x){return x.id===btn.dataset.id;}));
      else if (act === 'new-sr') openSrModal(null);
      else if (act === 'edit-sr') openSrModal((ctx.state.data.serviceReports||[]).find(function(x){return x.id===btn.dataset.id;}));
      else if (act === 'new-label') openLabelModal(null);
      else if (act === 'edit-label') openLabelModal((ctx.state.data.addressLabels||[]).find(function(x){return x.id===btn.dataset.id;}));
      else if (act === 'new-customer') openCustomerModal(null);
      else if (act === 'edit-customer') openCustomerModal((ctx.state.data.customers||[]).find(function(x){return x.id===btn.dataset.id;}));
      else if (act === 'del-holiday') {
        ctx.server('deleteCompanyHoliday', { id: btn.dataset.id }).then(function(res) {
          ctx.state.data.holidays = res.holidays; ctx.toast('ลบวันหยุดแล้ว'); ctx.renderView();
        }).catch(function(e){ ctx.toast(e.message, 'error'); });
      }
      else if (act === 'commit-excel') {
        if (!confirm('ยืนยันนำเข้าข้อมูลจากไฟล์ Excel ลงฐานข้อมูล? (นำเข้าแบบ Upsert ไม่เกิดแถวซ้ำ)')) return;
        const fmMap = {};
        document.querySelectorAll('[data-fm-map]').forEach(function(sel) {
          if (sel.value) fmMap[sel.dataset.fmMap] = sel.value;
        });
        const fd = new FormData();
        fd.append('mode', 'commit');
        fd.append('foremanMap', JSON.stringify(fmMap));
        fetch('/backend/drd/import-schedule-excel', {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' },
          body: fd
        }).then(function(r){ return r.json().then(function(j){ if(!r.ok) throw new Error(j.error||'Import failed'); return j; }); })
          .then(function(res) {
            schedState.excelPreview = null;
            ctx.toast('นำเข้าสำเร็จ! สร้างงานใหม่ ' + res.stats.jobsCreated + ' / อัปเดต ' + res.stats.jobsUpdated);
            ctx.refreshAll();
          }).catch(function(e){ ctx.toast(e.message, 'error'); });
      }
    });

    // Inline Excel-style Quick-Edit
    document.addEventListener('change', function(ev) {
      const el = ev.target;
      const ctx = getCtx();
      if (el.dataset && el.dataset.inlineId && el.dataset.inlineField) {
        const body = { id: el.dataset.inlineId };
        body[el.dataset.inlineField] = el.value;
        ctx.server('inlineUpdateJob', body).then(function(updated) {
          const arr = ctx.state.data.projects || [];
          const i = arr.findIndex(function(p) { return p.id === updated.id; });
          if (i > -1) arr[i] = updated;
          ctx.toast('บันทึก ' + (updated.jobCode || updated.name) + ' แล้ว');
          ctx.refreshAll(true);
        }).catch(function(e) { ctx.toast(e.message, 'error'); });
        return;
      }
      if (!el.dataset || !el.dataset.sched) return;
      if (el.dataset.sched === 'filter-status') { schedState.statusFilter = el.value; ctx.renderView(); }
      else if (el.dataset.sched === 'filter-foreman') { schedState.foremanFilter = el.value; ctx.renderView(); }
      else if (el.dataset.sched === 'filter-customer') { schedState.customerFilter = el.value; ctx.renderView(); }
      else if (el.dataset.sched === 'filter-timing') { schedState.timingFilter = el.value; ctx.renderView(); }
    });

    document.addEventListener('input', function(ev) {
      const el = ev.target;
      if (el.dataset && el.dataset.sched === 'search') {
        schedState.search = el.value;
        clearTimeout(window.__drdSchedSearchTimer);
        window.__drdSchedSearchTimer = setTimeout(function() { getCtx().renderView(); }, 180);
      }
    });

    document.addEventListener('submit', function(ev) {
      const form = ev.target;
      const ctx = getCtx();
      if (form.id === 'drdExcelUploadForm') {
        ev.preventDefault();
        const fd = new FormData(form);
        fd.append('mode', 'preview');
        fetch('/backend/drd/import-schedule-excel', {
          method: 'POST',
          headers: { 'X-CSRF-TOKEN': csrfToken(), 'Accept': 'application/json' },
          body: fd
        }).then(function(r){ return r.json().then(function(j){ if(!r.ok) throw new Error(j.error||'Preview failed'); return j; }); })
          .then(function(res) {
            schedState.excelPreview = res;
            ctx.toast('วิเคราะห์ไฟล์สำเร็จ พบ ' + res.summary.totalJobs + ' งาน');
            ctx.renderView();
          }).catch(function(e){ ctx.toast(e.message, 'error'); });
        return;
      }
      const type = form.dataset ? form.dataset.schedForm : '';
      if (!type) return;
      ev.preventDefault();
      const fd = new FormData(form);
      const obj = {};
      fd.forEach(function(v, k) {
        if (k === 'purposes[]') {
          obj.purposes = obj.purposes || [];
          obj.purposes.push(v);
        } else {
          obj[k] = v;
        }
      });

      let action = '';
      if (type === 'serial') action = 'saveMachineSerial';
      else if (type === 'supplier') action = 'saveSupplier';
      else if (type === 'holiday') action = 'saveCompanyHoliday';
      else if (type === 'label') action = 'saveAddressLabel';
      else if (type === 'merge-customer') action = 'mergeCustomers';
      else if (type === 'customer') {
        action = 'saveCustomer';
        obj.aliases = String(obj.aliasesText || '').split(',').map(function(s){return s.trim();}).filter(Boolean);
      } else if (type === 'do') {
        action = 'saveDeliveryOrder';
        obj.items = String(obj.itemsText || '').split('\n').map(function(line){
          const parts = line.split('|').map(function(s){return s.trim();});
          return parts[0] ? { description: parts[0], qty: Number(parts[1] || 1), unit: parts[2] || 'PCS', remark: parts[3] || '' } : null;
        }).filter(Boolean);
      } else if (type === 'sr') {
        action = 'saveServiceReport';
        obj.logs = String(obj.logsText || '').split('\n').map(function(line){
          const p = line.split('|').map(function(s){return s.trim();});
          return (p[0] || p[3]) ? { workDate: p[0], startTime: p[1], finishTime: p[2], description: p[3], isComplete: p[4] === '1' } : null;
        }).filter(Boolean);
        obj.partsUsed = String(obj.partsText || '').split('\n').map(function(line){
          const p = line.split('|').map(function(s){return s.trim();});
          return p[0] ? { partName: p[0], partNo: p[1], qty: p[2], note: p[3] } : null;
        }).filter(Boolean);
      }

      if (!action) return;
      ctx.server(action, obj).then(function(res) {
        if (res.machineSerials) ctx.state.data.machineSerials = res.machineSerials;
        if (res.suppliers) ctx.state.data.suppliers = res.suppliers;
        if (res.holidays) ctx.state.data.holidays = res.holidays;
        if (res.addressLabels) ctx.state.data.addressLabels = res.addressLabels;
        if (res.customers) ctx.state.data.customers = res.customers;
        if (res.deliveryOrders) ctx.state.data.deliveryOrders = res.deliveryOrders;
        if (res.serviceReports) ctx.state.data.serviceReports = res.serviceReports;
        if (ctx.closeModal) ctx.closeModal();
        ctx.toast('บันทึกเรียบร้อยแล้ว');
        if (type === 'merge-customer') ctx.refreshAll(true); else ctx.renderView();
      }).catch(function(e){ ctx.toast(e.message, 'error'); });
    });
  }

  bindEvents();

  window.DrdScheduleModule = {
    renderScheduleView: renderScheduleView,
    renderSerialsView: renderSerialsView,
    renderDocumentsView: renderDocumentsView,
    renderSuppliersTab: renderSuppliersTab,
    state: schedState
  };
})();
</script>
