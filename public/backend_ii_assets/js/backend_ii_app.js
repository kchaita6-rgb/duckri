/* ==========================================================================
   DRD Backend II — Client SPA Controller (Vanilla ES6+, zero external deps)
   Reuses existing Laravel /backend/api?action=... and Print Center routes.
   ========================================================================== */
(function () {
  'use strict';

  const CFG = window.__DRD_II_CONFIG__ || {};
  const ARC_LEN = Math.PI * 86; // r=86 semicircle length ~ 270.177
  const REDUCED_MOTION = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  let lastGaugePct = 0;

  function animateValue(el, from, to, duration, formatter) {
    if (!el) return;
    if (REDUCED_MOTION || Math.abs(to - from) < 0.001) {
      el.textContent = formatter(to);
      return;
    }
    const start = performance.now();
    const step = (now) => {
      const t = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - t, 4); // silky ease-out quart
      const val = from + (to - from) * eased;
      el.textContent = formatter(val);
      if (t < 1) requestAnimationFrame(step);
    };
    requestAnimationFrame(step);
  }

  function moveNavPill() {
    const pill = $('#navPill');
    const nav = $('#primaryNav');
    if (!pill || !nav) return;
    const allBtns = $$('#sidebarPanel .ii-nav-btn[data-view]');
    allBtns.forEach(b => b.classList.remove('no-pill'));
    const active = $('.ii-nav-btn.is-active', nav);
    if (!active) {
      pill.classList.remove('is-ready');
      const otherActive = $('#sidebarPanel .ii-nav-btn.is-active[data-view]');
      if (otherActive) otherActive.classList.add('no-pill');
      return;
    }
    const y = active.offsetTop;
    const h = active.offsetHeight;
    pill.style.height = h + 'px';
    pill.style.transform = `translateY(${y}px)`;
    pill.classList.add('is-ready');
  }

  const VIEW_META = {
    overview:  { title: 'ภาพรวมแผนงาน', sub: 'สรุปสถานะพอร์ตงานจริงจากฐานข้อมูล แทนชีต Project ทั้งหมด' },
    schedule:  { title: 'ตารางงาน P / M / T (Excel Grid)', sub: 'แก้ไขข้อมูลได้ทันทีในแถว กด Enter เพื่อบันทึกอัตโนมัติ ยอดรวมคำนวณจริงไม่ตกหล่น' },
    gantt:     { title: 'Master Gantt Timeline', sub: 'แทนชีต Project กว่า 550 คอลัมน์ ซูมรายวัน/สัปดาห์/เดือน พร้อมไฮไลต์วันหยุดสีแดง' },
    serials:   { title: 'ทะเบียน Serial เครื่องจักร', sub: 'ออกเลขและจอง Serial Number ล่วงหน้าแบบอัตโนมัติ ป้องกันเลขชน' },
    documents: { title: 'ศูนย์พิมพ์เอกสาร & บาร์โค้ด', sub: 'สติกเกอร์ Code 128B (80×50 mm), ใบส่งของ A4, Service Report และฉลากที่อยู่' },
    customers: { title: 'ลูกค้า & รวมชื่อซ้ำ (Alias)', sub: 'จัดการชื่อลูกค้าที่สะกดต่างกันใน Excel ให้รวมเป็นรายชื่อเดียว' },
    suppliers: { title: 'ซับฯ และร้านค้า (เงินสด / เครดิต)', sub: 'แทนชีต "ร้านที่ยังไม่ได้เครดิต" ค้นหาและจัดหมวดเครดิตได้ทันที' },
    import:    { title: 'นำเข้าไฟล์ Excel (.xlsx)', sub: 'ตรวจสอบความผิดปกติแบบ Dry-run ก่อนยืนยันนำเข้าจริง (Idempotent Upsert)' },
    settings:  { title: 'วันหยุดโรงงาน & ตั้งค่าระบบ', sub: 'วันหยุดที่เพิ่มจะแสดงแถบสีแดงบน Master Gantt อัตโนมัติ' },
    more:      { title: 'เพิ่มเติม & ตั้งค่า', sub: 'เครื่องมือจัดการหลังบ้าน DRD' },
  };

  const SUB_VIEWS = new Set(['serials', 'customers', 'suppliers', 'import', 'settings']);

  const CAT_LABEL = {
    PROJECT: 'Project (P)',
    MACHINE_PART: 'Machine Part (M)',
    TRADING: 'Trading (T)',
  };

  const STATUS_LABEL = {
    PLANNING: 'วางแผน',
    ACTIVE: 'กำลังดำเนินการ',
    WAITING_MATERIAL: 'รอวัสดุ',
    WAITING_APPROVAL: 'รออนุมัติ',
    ON_HOLD: 'พักชั่วคราว',
    COMPLETED: 'เสร็จแล้ว',
    DELIVERED: 'ส่งมอบแล้ว',
    CANCELLED: 'ยกเลิก',
  };

  const TIMING_LABEL = {
    on_time: 'ตรงเวลา',
    in_advance: 'ล่วงหน้า',
    due_soon: 'ใกล้กำหนด',
    delayed: 'เลยกำหนด',
    tbd: 'รอกำหนด',
    cancelled: 'ยกเลิก',
  };

  const state = {
    view: CFG.initialView || 'overview',
    data: null,
    targetMode: CFG.targetMode || 'auto',
    customTargetValue: CFG.customTargetValue ? Number(CFG.customTargetValue) : null,
    ovCat: 'ALL',
    ovTab: 'urgent', // urgent | delayed | due_soon | active | done
    ovPeriod: 'ALL', // ALL | THIS_MONTH | LAST_MONTH | LAST_30D | YYYY-MM
    ovLimit: 15,
    sched: {
      category: 'ALL',
      search: '',
      status: '',
      foreman: '',
      timing: '',
      limit: 120,
    },
    gantt: {
      zoom: 'week', // day | week | month
      offsetMonths: -1,
      spanMonths: 5,
      category: 'ALL',
      timing: 'ALL', // ALL | delayed | due_soon | on_time | done
      foreman: '',
      search: '',
      onlyActive: true,
    },
    docTab: 'barcode', // barcode | delivery | service | address
    supTab: 'ALL', // ALL | CASH_NO_CREDIT | CREDIT
    supSearch: '',
    snStatus: 'ALL',
    snSearch: '',
    custSearch: '',
    excelPreview: null,
    pendingFiles: null,
  };

  // --- Utilities ---
  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));

  function esc(val) {
    return String(val ?? '')
      .replace(/&/g, '&amp;')
      .replace(/</g, '&lt;')
      .replace(/>/g, '&gt;')
      .replace(/"/g, '&quot;')
      .replace(/'/g, '&#39;');
  }

  function fmtMoney(v) {
    const n = Number(v || 0);
    if (!isFinite(n)) return '0';
    return n.toLocaleString('th-TH', { minimumFractionDigits: 0, maximumFractionDigits: 2 });
  }

  function fmtCompactMoney(v) {
    const n = Number(v || 0);
    if (n >= 1e6) return '฿' + (n / 1e6).toFixed(2) + 'M';
    if (n >= 1e3) return '฿' + (n / 1e3).toFixed(1) + 'K';
    return '฿' + fmtMoney(n);
  }

  function todayStr() {
    const d = new Date();
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
  }

  function daysBetween(aStr, bStr) {
    if (!aStr || !bStr) return null;
    const a = new Date(String(aStr).slice(0, 10) + 'T00:00:00');
    const b = new Date(String(bStr).slice(0, 10) + 'T00:00:00');
    if (isNaN(a.getTime()) || isNaN(b.getTime())) return null;
    return Math.round((b - a) / 86400000);
  }

  function computeTiming(p) {
    const st = String(p.status || '').toUpperCase();
    if (st === 'CANCELLED') return 'cancelled';
    const due = p.dueDate ? String(p.dueDate).slice(0, 10) : '';
    const act = p.actualDeliveryDate ? String(p.actualDeliveryDate).slice(0, 10) : '';
    if (st === 'COMPLETED' || st === 'DELIVERED') {
      if (due && act && act < due) return 'in_advance';
      if (due && act && act > due) return 'delayed';
      return 'on_time';
    }
    if (!due) return 'tbd';
    const diff = daysBetween(todayStr(), due);
    if (diff === null) return 'tbd';
    if (diff < 0) return 'delayed';
    if (diff <= 7) return 'due_soon';
    return 'on_time';
  }

  function isDone(p) {
    const st = String(p.status || '').toUpperCase();
    return st === 'COMPLETED' || st === 'DELIVERED';
  }

  function timingTag(timing) {
    const map = {
      on_time: '',
      in_advance: 'is-sky',
      due_soon: 'is-amber',
      delayed: 'is-danger',
      tbd: 'is-muted',
      cancelled: 'is-muted',
    };
    return `<span class="ii-pill-tag ${map[timing] || ''}">${esc(TIMING_LABEL[timing] || timing)}</span>`;
  }

  function codeBadge(p) {
    const cat = String(p.jobCategory || 'PROJECT').toUpperCase();
    const code = p.jobCode || 'ไม่ระบุ';
    const cls = p.jobCode ? 'ii-code-' + cat : 'ii-code-EMPTY';
    return `<span class="ii-code ${cls}">${esc(code)}</span>`;
  }

  function toast(msg, type = 'ok') {
    const root = $('#toastRoot');
    if (!root) return;
    const el = document.createElement('div');
    el.className = 'ii-toast' + (type === 'error' ? ' is-error' : type === 'warn' ? ' is-warn' : '');
    el.textContent = msg;
    root.appendChild(el);
    setTimeout(() => {
      el.style.opacity = '0';
      el.style.transform = 'translateX(14px)';
      el.style.transition = 'opacity .22s, transform .22s';
      setTimeout(() => el.remove(), 250);
    }, 3200);
  }

  async function api(action, payload = {}) {
    const res = await fetch(`${CFG.apiBase}?action=${encodeURIComponent(action)}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': CFG.csrfToken,
      },
      body: JSON.stringify(payload),
    });
    if (res.status === 401) {
      window.location.href = '/backend_II/login';
      throw new Error('Session หมดอายุ');
    }
    const json = await res.json().catch(() => ({}));
    if (!res.ok || json.error) {
      throw new Error(json.error || json.message || `เกิดข้อผิดพลาด (${res.status})`);
    }
    return json;
  }

  function openModal(title, bodyHtml, { narrow = false, onOpen = null } = {}) {
    const root = $('#modalRoot');
    root.innerHTML = `
      <div class="ii-modal-overlay" id="activeModalOverlay" role="dialog" aria-modal="true">
        <div class="ii-modal ${narrow ? 'is-narrow' : ''}">
          <div class="ii-modal-head">
            <h3>${esc(title)}</h3>
            <button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" id="modalCloseBtn" aria-label="ปิด">✕</button>
          </div>
          <div class="ii-modal-body">${bodyHtml}</div>
        </div>
      </div>`;
    const overlay = $('#activeModalOverlay');
    const close = () => { root.innerHTML = ''; };
    $('#modalCloseBtn').addEventListener('click', close);
    overlay.addEventListener('click', (e) => { if (e.target === overlay) close(); });
    if (typeof onOpen === 'function') onOpen(overlay, close);
    return close;
  }

  function closeModal() {
    $('#modalRoot').innerHTML = '';
  }

  function getProjects() {
    return (state.data && Array.isArray(state.data.projects)) ? state.data.projects : [];
  }

  function getForemenList() {
    const set = new Set();
    getProjects().forEach(p => { if (p.foremanName) set.add(p.foremanName); });
    return Array.from(set).sort();
  }

  const TH_MONTH_SHORT = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];

  function monthKeyOffset(deltaMonths = 0) {
    const d = new Date();
    const target = new Date(d.getFullYear(), d.getMonth() + deltaMonths, 1);
    return `${target.getFullYear()}-${String(target.getMonth() + 1).padStart(2, '0')}`;
  }

  function formatMonthLabel(ym) {
    const m = String(ym || '').match(/^(\d{4})-(\d{2})$/);
    if (!m) return ym || '';
    const yr = parseInt(m[1], 10);
    const mo = parseInt(m[2], 10) - 1;
    const beShort = String((yr + 543) % 100).padStart(2, '0');
    return `${TH_MONTH_SHORT[mo] || m[2]} ${beShort}`;
  }

  function periodDisplayLabel(period) {
    if (!period || period === 'ALL') return 'ทุกช่วงเวลา';
    if (period === 'THIS_MONTH') return `เดือนนี้ (${formatMonthLabel(monthKeyOffset(0))})`;
    if (period === 'LAST_MONTH') return `เดือนที่ผ่านมา (${formatMonthLabel(monthKeyOffset(-1))})`;
    if (period === 'LAST_30D') return '30 วันล่าสุด';
    return `เดือน ${formatMonthLabel(period)}`;
  }

  function isRealDueDate(p) {
    return Boolean(p.deliveryDate || (p.dueDate && p.poDate));
  }

  function getJobDateList(p) {
    const dates = [];
    const push = (v) => {
      const s = String(v || '').slice(0, 10);
      if (/^\d{4}-\d{2}-\d{2}$/.test(s)) dates.push(s);
    };
    push(p.poDate);
    push(p.deliveryDate);
    push(p.actualDeliveryDate);
    push(p.startDate);
    if (isRealDueDate(p)) push(p.dueDate);
    return dates;
  }

  function getJobAnchorDate(p, preferDone = false) {
    if (preferDone) {
      return String(p.actualDeliveryDate || p.deliveryDate || (isRealDueDate(p) ? p.dueDate : '') || p.poDate || p.startDate || '').slice(0, 10);
    }
    return String(p.poDate || p.deliveryDate || (isRealDueDate(p) ? p.dueDate : '') || p.startDate || '').slice(0, 10);
  }

  function getJobSortDueDate(p) {
    return String(p.deliveryDate || (isRealDueDate(p) ? p.dueDate : '') || p.poDate || '').slice(0, 10);
  }

  function getJobDisplayDate(p) {
    if (isDone(p)) return p.actualDeliveryDate || p.deliveryDate || (isRealDueDate(p) ? p.dueDate : '') || p.poDate || '';
    return p.deliveryDate || (isRealDueDate(p) ? p.dueDate : '') || p.poDate || '';
  }

  function isImportantJob(p) {
    const val = Number(p.budget || 0) || 0;
    return val >= 100000;
  }

  function isRecentJob(p) {
    const today = todayStr();
    const dates = getJobDateList(p);
    return dates.some(d => {
      const diff = daysBetween(d, today);
      return diff !== null && diff >= -7 && diff <= 30;
    });
  }

  function matchesPeriod(p, period) {
    if (!period || period === 'ALL') return true;
    const dates = getJobDateList(p);
    if (!dates.length) return false;
    if (period === 'THIS_MONTH') {
      const key = monthKeyOffset(0);
      return dates.some(d => d.slice(0, 7) === key);
    }
    if (period === 'LAST_MONTH') {
      const key = monthKeyOffset(-1);
      return dates.some(d => d.slice(0, 7) === key);
    }
    if (period === 'LAST_30D') {
      const today = todayStr();
      return dates.some(d => {
        const diff = daysBetween(d, today);
        return diff !== null && diff >= -31 && diff <= 30;
      });
    }
    return dates.some(d => d.slice(0, 7) === period);
  }

  function getAvailableMonths(projects) {
    const set = new Set();
    projects.forEach(p => {
      getJobDateList(p).forEach(d => set.add(d.slice(0, 7)));
    });
    return Array.from(set).sort((a, b) => b.localeCompare(a));
  }

  function compareJobCodeDesc(a, b) {
    return String(b.jobCode || '').localeCompare(String(a.jobCode || ''));
  }

  function sortDelayedJobs(list) {
    const today = todayStr();
    const tier = (p) => {
      const due = getJobSortDueDate(p);
      const overdueDays = due ? (daysBetween(due, today) ?? 9999) : 9999;
      const val = Number(p.budget || 0) || 0;
      if (overdueDays <= 60) return 0; // ล่าสุดภายใน 60 วัน
      if (val >= 100000) return 1;     // มูลค่าสูงที่ยังค้าง
      return 2;
    };
    return [...list].sort((a, b) => {
      const td = tier(a) - tier(b);
      if (td !== 0) return td;
      const da = getJobSortDueDate(a);
      const db = getJobSortDueDate(b);
      if (da !== db) return db.localeCompare(da); // ล่าสุดก่อน
      const vd = (Number(b.budget || 0) || 0) - (Number(a.budget || 0) || 0);
      if (vd !== 0) return vd; // สำคัญ/มูลค่าสูงก่อน
      return compareJobCodeDesc(a, b);
    });
  }

  function sortDueSoonJobs(list) {
    return [...list].sort((a, b) => {
      const da = getJobSortDueDate(a) || '9999-12-31';
      const db = getJobSortDueDate(b) || '9999-12-31';
      if (da !== db) return da.localeCompare(db); // ใกล้ถึงกำหนดก่อน
      const vd = (Number(b.budget || 0) || 0) - (Number(a.budget || 0) || 0);
      if (vd !== 0) return vd;
      return compareJobCodeDesc(a, b);
    });
  }

  function sortUrgentJobs(delayed, dueSoon) {
    const today = todayStr();
    const tagged = [
      ...dueSoon.map(p => ({ p, tier: 0 })),
      ...delayed.map(p => {
        const due = getJobSortDueDate(p);
        const overdueDays = due ? (daysBetween(due, today) ?? 9999) : 9999;
        const val = Number(p.budget || 0) || 0;
        const tier = overdueDays <= 60 ? 1 : (val >= 100000 ? 2 : 3);
        return { p, tier };
      }),
    ];
    tagged.sort((a, b) => {
      if (a.tier !== b.tier) return a.tier - b.tier;
      if (a.tier === 0) {
        const da = getJobSortDueDate(a.p) || '9999-12-31';
        const db = getJobSortDueDate(b.p) || '9999-12-31';
        if (da !== db) return da.localeCompare(db);
      } else {
        const da = getJobSortDueDate(a.p);
        const db = getJobSortDueDate(b.p);
        if (da !== db) return db.localeCompare(da);
      }
      const vd = (Number(b.p.budget || 0) || 0) - (Number(a.p.budget || 0) || 0);
      if (vd !== 0) return vd;
      return compareJobCodeDesc(a.p, b.p);
    });
    return tagged.map(x => x.p);
  }

  function sortActiveJobs(list) {
    return [...list].sort((a, b) => {
      const da = getJobAnchorDate(a, false);
      const db = getJobAnchorDate(b, false);
      if (da !== db) return db.localeCompare(da); // ล่าสุดก่อน
      const vd = (Number(b.budget || 0) || 0) - (Number(a.budget || 0) || 0);
      if (vd !== 0) return vd;
      return compareJobCodeDesc(a, b);
    });
  }

  function sortDoneJobs(list) {
    return [...list].sort((a, b) => {
      const da = getJobAnchorDate(a, true);
      const db = getJobAnchorDate(b, true);
      if (da !== db) return db.localeCompare(da); // ส่งเสร็จล่าสุดก่อน (ไม่อิง updatedAt ที่ซ้ำจากการนำเข้า)
      const vd = (Number(b.budget || 0) || 0) - (Number(a.budget || 0) || 0);
      if (vd !== 0) return vd;
      return compareJobCodeDesc(a, b);
    });
  }

  function computePortfolioStats(sourceProjects = null) {
    const projects = Array.isArray(sourceProjects)
      ? sourceProjects.filter(p => !p.isArchived)
      : getProjects().filter(p => !p.isArchived);
    const stats = {
      totalCount: projects.length,
      totalValue: 0,
      doneCount: 0,
      doneValue: 0,
      delayedCount: 0,
      dueSoonCount: 0,
      activeCount: 0,
      byCat: {
        PROJECT: { count: 0, value: 0, doneValue: 0 },
        MACHINE_PART: { count: 0, value: 0, doneValue: 0 },
        TRADING: { count: 0, value: 0, doneValue: 0 },
      },
      delayedJobs: [],
      dueSoonJobs: [],
      activeJobs: [],
      recentDoneJobs: [],
    };

    for (const p of projects) {
      const cat = stats.byCat[p.jobCategory] ? p.jobCategory : 'PROJECT';
      const val = Number(p.budget || 0) || 0;
      const done = isDone(p);
      const timing = computeTiming(p);

      stats.totalValue += val;
      stats.byCat[cat].count++;
      stats.byCat[cat].value += val;
      if (done) {
        stats.doneCount++;
        stats.doneValue += val;
        stats.byCat[cat].doneValue += val;
        stats.recentDoneJobs.push(p);
      } else if (String(p.status).toUpperCase() !== 'CANCELLED') {
        stats.activeCount++;
        if (timing === 'delayed') {
          stats.delayedCount++;
          stats.delayedJobs.push(p);
        } else if (timing === 'due_soon') {
          stats.dueSoonCount++;
          stats.dueSoonJobs.push(p);
        } else {
          stats.activeJobs.push(p);
        }
      }
    }

    stats.delayedJobs = sortDelayedJobs(stats.delayedJobs);
    stats.dueSoonJobs = sortDueSoonJobs(stats.dueSoonJobs);
    stats.activeJobs = sortActiveJobs(stats.activeJobs);
    stats.recentDoneJobs = sortDoneJobs(stats.recentDoneJobs);
    return stats;
  }

  // --- Update Sidebar Badges, Next Delivery Card, Target Arc Gauge, Action Queue ---
  function refreshChrome() {
    const s = computePortfolioStats();
    const setBadge = (id, count, hideZero = false) => {
      const el = $(id);
      if (!el) return;
      el.textContent = count;
      if (hideZero) el.hidden = count <= 0;
    };
    setBadge('#badgeDelayed', s.delayedCount, true);
    setBadge('#badgeTotalJobs', s.totalCount, false);
    setBadge('#badgeSerials', (state.data.machineSerials || []).length, false);
    const draftDocs = (state.data.deliveryOrders || []).filter(d => d.status === 'DRAFT').length
      + (state.data.serviceReports || []).filter(d => d.status === 'DRAFT').length;
    setBadge('#badgeDocs', draftDocs, true);
    setBadge('#mobileBellBadge', s.delayedCount + s.dueSoonCount, true);
    setBadge('#morphBadgeDelayed', s.delayedCount, true);
    setBadge('#morphBadgeJobs', s.totalCount, false);
    setBadge('#morphBadgeSerials', (state.data.machineSerials || []).length, false);
    updateMobileChrome();

    // Next delivery card (sidebar bottom)
    const nextJob = s.dueSoonJobs[0] || s.activeJobs[0] || s.delayedJobs[0];
    const ndCard = $('#nextDeliveryCard');
    if (ndCard && nextJob) {
      ndCard.hidden = false;
      const diff = daysBetween(todayStr(), nextJob.dueDate);
      $('#ndCap').textContent = diff !== null && diff < 0
        ? `เลยกำหนด ${Math.abs(diff)} วัน`
        : (diff === 0 ? 'ครบกำหนดวันนี้' : (diff !== null ? `ส่งมอบใน ${diff} วัน` : 'งานถัดไป'));
      $('#ndTitle').textContent = `${nextJob.jobCode ? nextJob.jobCode + ' · ' : ''}${nextJob.name}`;
      $('#ndMeta').textContent = `${nextJob.customerName || '-'} · ${nextJob.dueDate || '-'}`;
      ndCard.onclick = () => openJobModal(nextJob);
    }

    // Target Arc Gauge (Right rail top)
    if (CFG.canViewBudget && $('#gaugeSvg')) {
      const isCustom = state.targetMode === 'custom' && state.customTargetValue > 0;
      const denom = isCustom ? state.customTargetValue : s.totalValue;
      const pct = denom > 0 ? Math.min(100, (s.doneValue / denom) * 100) : 0;
      const ratioP = denom > 0 ? s.byCat.PROJECT.doneValue / denom : 0;
      const ratioM = denom > 0 ? s.byCat.MACHINE_PART.doneValue / denom : 0;
      const ratioT = denom > 0 ? s.byCat.TRADING.doneValue / denom : 0;

      const lenP = Math.min(ARC_LEN, ratioP * ARC_LEN);
      const lenM = Math.min(ARC_LEN - lenP, ratioM * ARC_LEN);
      const lenT = Math.min(ARC_LEN - lenP - lenM, ratioT * ARC_LEN);

      const arcP = $('#arcP');
      const arcM = $('#arcM');
      const arcT = $('#arcT');
      arcP.setAttribute('stroke-dasharray', `${lenP} ${ARC_LEN}`);
      arcP.setAttribute('stroke-dashoffset', '0');
      arcM.setAttribute('stroke-dasharray', `${lenM} ${ARC_LEN}`);
      arcM.setAttribute('stroke-dashoffset', `${-lenP}`);
      arcT.setAttribute('stroke-dasharray', `${lenT} ${ARC_LEN}`);
      arcT.setAttribute('stroke-dashoffset', `${-(lenP + lenM)}`);

      $('#targetModeTag').textContent = isCustom ? 'Custom' : 'Auto';
      $('#targetModeTag').className = 'ii-pill-tag' + (isCustom ? ' is-orange' : '');
      animateValue($('#gaugePercent'), lastGaugePct, pct, 1100, (v) => v.toFixed(1) + '%');
      lastGaugePct = pct;
      $('#gaugeSub').textContent = `${fmtCompactMoney(s.doneValue)} / ${fmtCompactMoney(denom)}`;

      $('#gaugeLegend').innerHTML = [
        { label: 'Project (P)', color: '#00703C', val: s.byCat.PROJECT.value, done: s.byCat.PROJECT.doneValue, cnt: s.byCat.PROJECT.count },
        { label: 'Machine Part (M)', color: '#7C3AED', val: s.byCat.MACHINE_PART.value, done: s.byCat.MACHINE_PART.doneValue, cnt: s.byCat.MACHINE_PART.count },
        { label: 'Trading (T)', color: '#EB651B', val: s.byCat.TRADING.value, done: s.byCat.TRADING.doneValue, cnt: s.byCat.TRADING.count },
      ].map(row => `
        <div class="ii-legend-row">
          <span class="ii-legend-left"><span class="ii-dot" style="background:${row.color}"></span>${esc(row.label)} <span style="color:var(--drd-subtle)">(${row.cnt})</span></span>
          <strong class="tnum">${fmtCompactMoney(row.val)}</strong>
        </div>`).join('') + `
        <div class="ii-legend-row" style="padding-top:6px;border-top:1px solid var(--drd-border)">
          <span class="ii-legend-left">มูลค่าพอร์ตรวม (${s.totalCount} งาน)</span>
          <strong class="tnum" style="color:var(--drd-green-dark)">${fmtCompactMoney(s.totalValue)}</strong>
        </div>`;
    }

    // Action Queue (Right rail bottom)
    const queueItems = [];
    s.delayedJobs.slice(0, 6).forEach(j => queueItems.push({ kind: 'delayed', job: j }));
    s.dueSoonJobs.slice(0, 4).forEach(j => queueItems.push({ kind: 'due_soon', job: j }));
    (state.data.deliveryOrders || []).filter(d => d.status === 'DRAFT').slice(0, 3).forEach(d => queueItems.push({ kind: 'draft_do', doc: d }));
    (state.data.serviceReports || []).filter(r => r.status === 'DRAFT').slice(0, 3).forEach(r => queueItems.push({ kind: 'draft_sr', doc: r }));

    $('#queueCountTag').textContent = `${s.delayedCount + s.dueSoonCount + draftDocs}`;
    const qList = $('#queueList');
    if (!queueItems.length) {
      qList.innerHTML = `<div class="ii-empty" style="padding:20px 12px;font-size:12px">ไม่มีงานค้างเร่งด่วน 🎉</div>`;
    } else {
      qList.innerHTML = queueItems.slice(0, 8).map(item => {
        if (item.job) {
          const j = item.job;
          const isDel = item.kind === 'delayed';
          const diff = daysBetween(todayStr(), j.dueDate);
          const meta = isDel
            ? `เลยกำหนด ${Math.abs(diff || 0)} วัน · ${j.customerName || '-'}`
            : `ครบกำหนดใน ${diff || 0} วัน · ${j.customerName || '-'}`;
          return `
            <div class="ii-queue-item ${isDel ? 'is-delayed' : ''}">
              <div class="ii-queue-top">
                <div class="ii-queue-title">${esc(j.jobCode ? j.jobCode + ' · ' : '')}${esc(j.name)}</div>
                ${timingTag(item.kind)}
              </div>
              <div class="ii-queue-meta">${esc(meta)}</div>
              <div class="ii-queue-actions">
                <button type="button" class="ii-btn ii-btn-sm" data-open-job="${esc(j.id)}">เปิด</button>
                ${CFG.canInlineEdit ? `<button type="button" class="ii-btn ii-btn-green ii-btn-sm" data-quick-done="${esc(j.id)}">ทำเสร็จ</button>` : ''}
                ${CFG.canViewBudget ? `<a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printBarcodeUrl}?projectId=${encodeURIComponent(j.id)}">พิมพ์</a>` : ''}
              </div>
            </div>`;
        }
        if (item.kind === 'draft_do') {
          const d = item.doc;
          return `
            <div class="ii-queue-item">
              <div class="ii-queue-top">
                <div class="ii-queue-title">DO ${esc(d.doNumber)} · ${esc(d.customerName)}</div>
                <span class="ii-pill-tag is-amber">Draft</span>
              </div>
              <div class="ii-queue-actions">
                <a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printDoBase}/${encodeURIComponent(d.id)}">พิมพ์ A4</a>
              </div>
            </div>`;
        }
        const r = item.doc;
        return `
          <div class="ii-queue-item">
            <div class="ii-queue-top">
              <div class="ii-queue-title">SR ${esc(r.reportNo)} · ${esc(r.customerName)}</div>
              <span class="ii-pill-tag is-sky">Draft</span>
            </div>
            <div class="ii-queue-actions">
              <a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printSrBase}/${encodeURIComponent(r.id)}">พิมพ์ A4</a>
            </div>
          </div>`;
      }).join('');

      $$('[data-open-job]', qList).forEach(btn => btn.addEventListener('click', () => {
        const j = getProjects().find(x => x.id === btn.dataset.openJob);
        if (j) openJobModal(j);
      }));
      $$('[data-quick-done]', qList).forEach(btn => btn.addEventListener('click', async () => {
        await quickMarkDone(btn.dataset.quickDone);
      }));
    }
  }

  async function quickMarkDone(id) {
    try {
      const updated = await api('inlineUpdateJob', {
        id,
        status: 'COMPLETED',
        actualDeliveryDate: todayStr(),
      });
      replaceProject(updated);
      toast(`บันทึก "${updated.jobCode || updated.name}" เป็นเสร็จแล้ว ✓`);
      refreshChrome();
      renderCurrentView(false);
    } catch (e) {
      toast(e.message, 'error');
    }
  }

  function replaceProject(updated) {
    const arr = getProjects();
    const idx = arr.findIndex(p => p.id === updated.id);
    if (idx >= 0) arr[idx] = updated;
    else arr.unshift(updated);
  }

  // --- Navigation with slower cinematic blur + scale transition (Video 2) ---
  let swapTimer = null;
  function switchView(view) {
    if (!VIEW_META[view]) view = 'overview';
    if (view === 'import' && !CFG.canImportExcel) view = 'overview';
    state.view = view;

    $$('#sidebarPanel .ii-nav-btn[data-view]').forEach(btn => {
      btn.classList.toggle('is-active', btn.dataset.view === view);
    });
    updateMobileChrome();
    moveNavPill();

    // Remove stale Gantt tooltip when navigating away
    const staleTt = document.getElementById('gtTooltip');
    if (staleTt) staleTt.remove();

    // Update URL query cleanly without reload
    try {
      const u = new URL(window.location.href);
      u.searchParams.set('view', view);
      window.history.replaceState({}, '', u.toString());
    } catch (_) {}

    // Close mobile drawer & morph menu
    $('#sidebarPanel').classList.remove('is-open');
    $('#sidebarBackdrop').classList.remove('is-open');
    closeMorphMenu();

    const host = $('#viewHost');
    clearTimeout(swapTimer);
    host.classList.remove('is-entering');
    host.classList.add('is-swapping');
    swapTimer = setTimeout(() => {
      renderCurrentView(true);
      host.classList.remove('is-swapping');
      void host.offsetWidth;
      host.classList.add('is-entering');
    }, REDUCED_MOTION ? 0 : 240);
  }

  function updateMobileChrome() {
    const view = state.view || 'overview';
    const meta = VIEW_META[view] || VIEW_META.overview;
    const isSub = SUB_VIEWS.has(view);
    const backBtn = $('#mobileBackBtn');
    const brandMark = $('#mobileBrandMark');
    if (backBtn) backBtn.hidden = !isSub;
    if (brandMark) brandMark.hidden = isSub;
    if ($('#mobileViewTitle')) $('#mobileViewTitle').textContent = meta.title;
    if ($('#mobileViewSubtitle')) {
      $('#mobileViewSubtitle').textContent = view === 'overview' ? 'Backend II · Live' : meta.sub;
    }

    const activeBottom = isSub ? 'more' : view;
    $$('#mobileBottomNav .ii-bn-btn[data-view]').forEach(btn => {
      btn.classList.toggle('is-active', btn.dataset.view === activeBottom);
    });
    $$('#morphNav .ii-morph-link[data-view]').forEach(btn => {
      btn.classList.toggle('is-active', btn.dataset.view === view);
    });

    const fab = $('#mobileFab');
    if (fab) {
      const showJobFab = (view === 'overview' || view === 'schedule') && CFG.canInlineEdit;
      const showSupFab = view === 'suppliers';
      if (showJobFab) {
        fab.hidden = false;
        fab.dataset.fabMode = 'job';
        if ($('#mobileFabLabel')) $('#mobileFabLabel').textContent = 'งานใหม่';
      } else if (showSupFab) {
        fab.hidden = false;
        fab.dataset.fabMode = 'supplier';
        if ($('#mobileFabLabel')) $('#mobileFabLabel').textContent = 'เพิ่มร้าน';
      } else {
        fab.hidden = true;
      }
    }
  }

  function renderCurrentView(updateHeader = true) {
    const meta = VIEW_META[state.view] || VIEW_META.overview;
    if (updateHeader) {
      $('#viewTitle').textContent = meta.title;
      $('#viewSubtitle').textContent = meta.sub;
    }
    updateMobileChrome();
    const host = $('#viewHost');
    switch (state.view) {
      case 'overview':  renderOverview(host); break;
      case 'schedule':  renderSchedule(host); break;
      case 'gantt':     renderGantt(host); break;
      case 'serials':   renderSerials(host); break;
      case 'documents': renderDocuments(host); break;
      case 'customers': renderCustomers(host); break;
      case 'suppliers': renderSuppliers(host); break;
      case 'import':    renderImport(host); break;
      case 'settings':  renderSettings(host); break;
      case 'more':      renderMore(host); break;
      default:          renderOverview(host);
    }
  }

  // ==========================================================================
  // VIEW 1: OVERVIEW (Executive Hero + Real Charts + Segmented Action Feed)
  // ==========================================================================
  function greetingText() {
    const h = new Date().getHours();
    if (h < 12) return 'สวัสดีตอนเช้า';
    if (h < 17) return 'สวัสดีตอนบ่าย';
    return 'สวัสดีตอนเย็น';
  }

  function buildSparkSvg(values, color) {
    const max = Math.max(...values, 1);
    const min = Math.min(...values, 0);
    const span = Math.max(max - min, 1);
    const w = 140, h = 26, pad = 3;
    const pts = values.map((v, i) => {
      const x = (i / Math.max(values.length - 1, 1)) * (w - pad * 2) + pad;
      const y = h - pad - ((v - min) / span) * (h - pad * 2);
      return [x, y];
    });
    const line = pts.map((p, i) => (i === 0 ? 'M' : 'L') + p[0].toFixed(1) + ',' + p[1].toFixed(1)).join(' ');
    const area = `${line} L${pts[pts.length - 1][0].toFixed(1)},${h} L${pts[0][0].toFixed(1)},${h} Z`;
    const last = pts[pts.length - 1];
    return `<svg class="ii-kpi-spark" viewBox="0 0 ${w} ${h}" preserveAspectRatio="none" aria-hidden="true">
      <path d="${area}" fill="${color}" fill-opacity="0.11"/>
      <path d="${line}" fill="none" stroke="${color}" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
      <circle cx="${last[0].toFixed(1)}" cy="${last[1].toFixed(1)}" r="2.8" fill="${color}"/>
    </svg>`;
  }

  function computeMonthlySeries(jobs) {
    const mNames = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    const now = new Date();
    const buckets = [];
    for (let i = 5; i >= 0; i--) {
      const d = new Date(now.getFullYear(), now.getMonth() - i, 1);
      const key = `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}`;
      buckets.push({
        key,
        label: `${mNames[d.getMonth()]} ${String(d.getFullYear()).slice(2)}`,
        total: 0,
        count: 0,
        byCat: { PROJECT: 0, MACHINE_PART: 0, TRADING: 0 },
      });
    }
    const map = Object.fromEntries(buckets.map(b => [b.key, b]));
    jobs.forEach(p => {
      const rawDate = String(p.poDate || p.dueDate || p.startDate || '').slice(0, 7);
      const b = map[rawDate];
      if (b) {
        const val = Number(p.budget || 0) || 0;
        b.total += val;
        b.count += 1;
        const cat = b.byCat[p.jobCategory] !== undefined ? p.jobCategory : 'PROJECT';
        b.byCat[cat] += val;
      }
    });
    return buckets;
  }

  function computeForemanLoad(jobs) {
    const map = {};
    jobs.forEach(p => {
      const fm = String(p.foremanName || '').trim();
      if (!fm) return;
      if (!map[fm]) map[fm] = { name: fm, total: 0, done: 0, active: 0, val: 0 };
      map[fm].total++;
      map[fm].val += Number(p.budget || 0) || 0;
      if (isDone(p)) map[fm].done++;
      else if (String(p.status).toUpperCase() !== 'CANCELLED') map[fm].active++;
    });
    return Object.values(map).sort((a, b) => b.total - a.total).slice(0, 5);
  }

  let ovFirstPaint = true;
  function renderOverview(host, animateKpis = false) {
    const allActive = getProjects().filter(p => !p.isArchived);
    const availableMonths = getAvailableMonths(allActive);
    const periodJobs = allActive.filter(p => matchesPeriod(p, state.ovPeriod));
    const filteredJobs = state.ovCat === 'ALL' ? periodJobs : periodJobs.filter(p => p.jobCategory === state.ovCat);
    const chartJobs = state.ovCat === 'ALL' ? allActive : allActive.filter(p => p.jobCategory === state.ovCat);
    const s = computePortfolioStats(periodJobs);
    const canMoney = CFG.canViewBudget;
    const months = computeMonthlySeries(chartJobs);
    const foremen = computeForemanLoad(filteredJobs);
    const maxMonthVal = Math.max(...months.map(m => canMoney ? m.total : m.count), 1);
    const peakKey = months.reduce((best, m) => ((canMoney ? m.total : m.count) >= (canMoney ? best.total : best.count) ? m : best), months[0]).key;
    const activeMonthKey = state.ovPeriod === 'THIS_MONTH'
      ? monthKeyOffset(0)
      : (state.ovPeriod === 'LAST_MONTH' ? monthKeyOffset(-1) : (/^\d{4}-\d{2}$/.test(state.ovPeriod) ? state.ovPeriod : ''));
    const periodLabel = periodDisplayLabel(state.ovPeriod);
    const prevMonthShort = formatMonthLabel(monthKeyOffset(-1));
    const thisMonthShort = formatMonthLabel(monthKeyOffset(0));

    const sparkAll = months.map(m => canMoney ? m.total : m.count);
    const sparkP = months.map(m => canMoney ? m.byCat.PROJECT : m.count);
    const sparkM = months.map(m => canMoney ? m.byCat.MACHINE_PART : m.count);
    const sparkT = months.map(m => canMoney ? m.byCat.TRADING : m.count);

    const kpiCards = [
      {
        label: state.ovPeriod === 'ALL' ? 'พอร์ตงานทั้งหมด' : `พอร์ตงาน (${periodLabel})`,
        val: canMoney ? fmtCompactMoney(s.totalValue) : `${s.totalCount} งาน`,
        meta: `${s.totalCount} งาน · ปิดแล้ว ${s.doneCount}`,
        accent: '#00703C',
        soft: '#E6F4EC',
        icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/></svg>',
        spark: buildSparkSvg(sparkAll, '#00703C'),
        cat: 'ALL',
      },
      {
        label: 'Project (P)',
        val: canMoney ? fmtCompactMoney(s.byCat.PROJECT.value) : `${s.byCat.PROJECT.count} งาน`,
        meta: `${s.byCat.PROJECT.count} โครงการ`,
        accent: '#0F8A4E',
        soft: '#E6F7EE',
        icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"/></svg>',
        spark: buildSparkSvg(sparkP, '#0F8A4E'),
        cat: 'PROJECT',
      },
      {
        label: 'Machine Part (M)',
        val: canMoney ? fmtCompactMoney(s.byCat.MACHINE_PART.value) : `${s.byCat.MACHINE_PART.count} งาน`,
        meta: `${s.byCat.MACHINE_PART.count} ชิ้นงาน`,
        accent: '#7C3AED',
        soft: '#F1EBFF',
        icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1-2.83 2.83l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-4 0v-.09A1.65 1.65 0 0 0 9 19.4"/></svg>',
        spark: buildSparkSvg(sparkM, '#7C3AED'),
        cat: 'MACHINE_PART',
      },
      {
        label: 'Trading (T)',
        val: canMoney ? fmtCompactMoney(s.byCat.TRADING.value) : `${s.byCat.TRADING.count} งาน`,
        meta: `${s.byCat.TRADING.count} รายการ`,
        accent: '#EB651B',
        soft: '#FFF1E7',
        icon: '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>',
        spark: buildSparkSvg(sparkT, '#EB651B'),
        cat: 'TRADING',
      },
    ];

    const scopeMatch = (p) => state.ovCat === 'ALL' || p.jobCategory === state.ovCat;
    const delayed = s.delayedJobs.filter(scopeMatch);
    const dueSoon = s.dueSoonJobs.filter(scopeMatch);
    const active = s.activeJobs.filter(scopeMatch);
    const doneList = s.recentDoneJobs.filter(scopeMatch);
    const urgent = sortUrgentJobs(delayed, dueSoon);

    const tabRows = {
      urgent,
      delayed,
      due_soon: dueSoon,
      active,
      done: doneList,
    }[state.ovTab] || urgent;

    const shownRows = tabRows.slice(0, state.ovLimit);

    const nowDateLabel = new Date().toLocaleDateString('th-TH', {
      weekday: 'long', day: 'numeric', month: 'long', year: 'numeric',
    });
    const overallPctNum = s.totalValue > 0 ? Math.min(100, (s.doneValue / s.totalValue) * 100) : 0;
    const overallPct = overallPctNum.toFixed(1);
    const ringCircumference = 2 * Math.PI * 39; // r=39

    const bloomCls = animateKpis || ovFirstPaint ? 'ii-bloom' : '';
    const isMonthDropdownCustom = /^\d{4}-\d{2}$/.test(state.ovPeriod);

    host.innerHTML = `
      <div class="ii-exec-banner ${bloomCls}" style="--d:40ms">
        <div class="ii-exec-left">
          <div class="ii-exec-pill">
            <span class="ii-live-dot" aria-hidden="true"></span>
            <span>${esc(nowDateLabel)}</span>
          </div>
          <h2>${esc(greetingText())}, ${esc(CFG.displayName)} — แผนผลิตกำลังเดินหน้า</h2>
          <p>ช่วงเวลา: <strong>${esc(periodLabel)}</strong> · งานเปิดอยู่ ${s.activeCount} รายการ · ต้องติดตามด่วน ${s.delayedCount + s.dueSoonCount} รายการ</p>
          <div class="ii-exec-stats">
            <div class="ii-exec-stat"><strong id="execDoneVal">0</strong><span>งานที่ปิดแล้ว</span></div>
            <div class="ii-exec-stat"><strong id="execDelayVal">0</strong><span>เลยกำหนดส่ง</span></div>
            <div class="ii-exec-stat"><strong id="execRateVal">0%</strong><span>อัตราปิดงาน (มูลค่า)</span></div>
          </div>
          <div class="ii-exec-track" aria-hidden="true"><div class="ii-exec-fill" id="execFillBar" data-pct="${overallPct}"></div></div>
          <div class="ii-exec-actions">
            <button type="button" class="ii-exec-btn" data-goto-schedule="1">เปิดตารางงาน P/M/T →</button>
            ${[
              ['ALL', 'ทุกหมวด'],
              ['PROJECT', 'P'],
              ['MACHINE_PART', 'M'],
              ['TRADING', 'T'],
            ].map(([k, l]) => `<button type="button" class="ii-exec-chip ${state.ovCat === k ? 'is-active' : ''}" data-ov-cat="${k}">${esc(l)}</button>`).join('')}
          </div>
          <div class="ii-exec-period-row" role="group" aria-label="กรองตามช่วงเวลา">
            <span class="ii-exec-period-lbl">ช่วงเวลา:</span>
            ${[
              ['ALL', 'ทั้งหมด'],
              ['THIS_MONTH', `เดือนนี้ (${thisMonthShort})`],
              ['LAST_MONTH', `เดือนที่ผ่านมา (${prevMonthShort})`],
              ['LAST_30D', '30 วันล่าสุด'],
            ].map(([k, l]) => `<button type="button" class="ii-exec-chip is-period ${state.ovPeriod === k ? 'is-active' : ''}" data-ov-period="${k}">${esc(l)}</button>`).join('')}
            <select class="ii-exec-select ${isMonthDropdownCustom ? 'is-active' : ''}" id="ovMonthSelect" aria-label="เลือกเดือนที่ผ่านมา">
              <option value="">เลือกเดือนอื่น...</option>
              ${availableMonths.map(ym => `<option value="${ym}" ${state.ovPeriod === ym ? 'selected' : ''}>${esc(formatMonthLabel(ym))}</option>`).join('')}
            </select>
          </div>
        </div>
        <div class="ii-exec-right">
          <div class="ii-exec-ring-wrap" aria-label="ความสำเร็จส่งมอบ ${overallPct}%">
            <svg viewBox="0 0 96 96">
              <circle class="ii-exec-ring-bg" cx="48" cy="48" r="39"/>
              <circle class="ii-exec-ring-fg" id="execRingFg" cx="48" cy="48" r="39" stroke-dasharray="${ringCircumference.toFixed(2)}" stroke-dashoffset="${ringCircumference.toFixed(2)}"/>
            </svg>
            <div class="ii-exec-ring-label">
              <strong id="execRingPct">0%</strong>
              <span>of target</span>
            </div>
          </div>
        </div>
      </div>

      <div class="ii-kpi-grid">
        ${kpiCards.map((k, idx) => `
          <div class="ii-kpi-card ${bloomCls}" style="--kpi-accent:${k.accent};--kpi-soft:${k.soft};--d:${140 + idx * 75}ms" data-kpi-cat="${k.cat}">
            <div class="ii-kpi-head">
              <div class="ii-kpi-label">${esc(k.label)}</div>
              <div class="ii-kpi-icon">${k.icon}</div>
            </div>
            <div class="ii-kpi-val" data-kpi-idx="${idx}">${esc(k.val)}</div>
            <div class="ii-kpi-meta">${esc(k.meta)}</div>
            ${k.spark}
          </div>`).join('')}
      </div>

      <div class="ii-analytics-grid ${bloomCls}" style="--d:420ms">
        <div class="ii-chart-card">
          <div class="ii-chart-head">
            <div>
              <h3>${canMoney ? 'มูลค่างานย้อนหลัง 6 เดือน' : 'ปริมาณงานย้อนหลัง 6 เดือน'}</h3>
              <span>คลิกแท่งเดือนเพื่อกรองดูข้อมูลเดือนนั้น${state.ovCat !== 'ALL' ? ' · หมวด ' + state.ovCat : ''}</span>
            </div>
            <span class="ii-pill-tag is-orange">Peak ${esc(months.find(m => m.key === peakKey)?.label || '')}</span>
          </div>
          <div class="ii-bar-chart">
            ${months.map(m => {
              const raw = canMoney ? m.total : m.count;
              const hPct = raw > 0 ? Math.max(8, (raw / maxMonthVal) * 100) : 0;
              const isPeak = m.key === peakKey && raw > 0;
              const isSelected = m.key === activeMonthKey;
              return `<div class="ii-bar-col ${isPeak ? 'is-peak' : ''} ${isSelected ? 'is-selected' : ''}" data-chart-month="${m.key}" role="button" tabindex="0" title="${esc(m.label)}: ${canMoney ? '฿' + fmtMoney(m.total) + ' (' + m.count + ' งาน)' : m.count + ' งาน'} — คลิกเพื่อกรอง">
                <div class="ii-bar-val">${raw > 0 ? (canMoney ? fmtCompactMoney(raw) : raw) : '–'}</div>
                <div class="ii-bar-track"><div class="ii-bar-fill" data-bar-h="${hPct.toFixed(1)}"></div></div>
                <div class="ii-bar-lbl">${esc(m.label)}</div>
              </div>`;
            }).join('')}
          </div>
        </div>

        <div class="ii-chart-card">
          <div class="ii-chart-head">
            <div>
              <h3>ความคืบหน้า &amp; ทีมโฟร์แมน</h3>
              <span>คลิกชื่อทีมเพื่อกรองในตารางงานทันที</span>
            </div>
            <button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" data-goto-schedule="1">ดูทั้งหมด →</button>
          </div>
          <div class="ii-foreman-list">
            ${foremen.length ? foremen.map(fm => {
              const pct = fm.total > 0 ? Math.round((fm.done / fm.total) * 100) : 0;
              return `<div class="ii-foreman-row" data-fm-jump="${esc(fm.name)}" title="${esc(fm.name)}: เสร็จ ${fm.done}/${fm.total} งาน (ค้าง ${fm.active})">
                <span class="ii-foreman-name">${esc(fm.name)}</span>
                <div class="ii-mini-bar-track"><div class="ii-mini-bar-fill" data-bar-pct="${pct}" style="background:${pct >= 85 ? '#00703C' : pct >= 60 ? '#0F8A4E' : '#EB651B'}"></div></div>
                <span class="ii-foreman-stat">${fm.done}/${fm.total}</span>
              </div>`;
            }).join('') : `<div class="ii-empty" style="padding:18px;font-size:12px">ไม่มีข้อมูลโฟร์แมนในช่วงเวลานี้</div>`}
          </div>
          <div style="margin-top:12px;padding-top:10px;border-top:1px solid #EEF3EF;display:flex;gap:12px;flex-wrap:wrap;font-size:11.5px;color:var(--drd-muted)">
            <span><strong style="color:#00703C">P</strong> ${s.byCat.PROJECT.value > 0 ? Math.round((s.byCat.PROJECT.doneValue / s.byCat.PROJECT.value) * 100) : 0}%</span>
            <span><strong style="color:#7C3AED">M</strong> ${s.byCat.MACHINE_PART.value > 0 ? Math.round((s.byCat.MACHINE_PART.doneValue / s.byCat.MACHINE_PART.value) * 100) : 0}%</span>
            <span><strong style="color:#EB651B">T</strong> ${s.byCat.TRADING.value > 0 ? Math.round((s.byCat.TRADING.doneValue / s.byCat.TRADING.value) * 100) : 0}%</span>
          </div>
        </div>
      </div>

      <div class="ii-group-block ii-stagger" style="--d:380ms">
        <div class="ii-group-head" style="flex-wrap:wrap;gap:10px">
          <div class="ii-seg-tabs" role="tablist">
            ${[
              ['urgent', 'ต้องติดตาม', urgent.length, 'is-danger'],
              ['delayed', 'เลยกำหนด', delayed.length, 'is-danger'],
              ['due_soon', 'ใกล้ส่ง 7 วัน', dueSoon.length, 'is-amber'],
              ['active', 'กำลังทำ', active.length, ''],
              ['done', 'เสร็จล่าสุด', doneList.length, ''],
            ].map(([k, lbl, cnt, cls]) => `
              <button type="button" class="ii-seg-btn ${state.ovTab === k ? 'is-active' : ''}" data-ov-tab="${k}">
                <span>${esc(lbl)}</span><span class="ii-seg-cnt ${cls}">${cnt}</span>
              </button>`).join('')}
          </div>
          <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap">
            <span class="ii-ov-sort-pill" title="เรียงรายการที่ใหม่ล่าสุดและมูลค่า/ความเร่งด่วนสูงก่อนเสมอ">↓ ล่าสุด &amp; สำคัญก่อน</span>
            <button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" data-goto-schedule="1">เปิดตารางเต็ม (Excel Grid) →</button>
          </div>
        </div>

        ${shownRows.length ? `
          <div class="ii-task-list">
            ${shownRows.map(p => {
              const done = isDone(p);
              const timing = computeTiming(p);
              const important = isImportantJob(p);
              const recent = isRecentJob(p);
              const dispDate = getJobDisplayDate(p);
              const dateMeta = [
                p.poDate ? `PO ${String(p.poDate).slice(0, 10)}` : '',
                dispDate && dispDate !== p.poDate ? `${done ? 'ส่ง' : 'กำหนด'} ${String(dispDate).slice(0, 10)}` : '',
              ].filter(Boolean).join(' · ') || 'ไม่ระบุวันที่';
              return `<div class="ii-task-row">
                <button type="button" class="ii-check-circle ${done ? 'is-done' : ''}" data-ov-toggle="${esc(p.id)}" title="${done ? 'เสร็จแล้ว' : 'คลิกเพื่อทำเสร็จ'}" ${CFG.canInlineEdit ? '' : 'disabled'}>
                  ${done ? '<svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3.5"><polyline points="20 6 9 17 4 12"/></svg>' : ''}
                </button>
                <span class="hide-sm">${codeBadge(p)}</span>
                <div style="min-width:0;cursor:pointer" data-ov-open="${esc(p.id)}">
                  <div class="ii-ov-title-row">
                    <span class="ii-ov-title-text">${esc(p.name)}</span>
                    ${recent ? '<span class="ii-flag-new">ล่าสุด</span>' : ''}
                    ${important ? '<span class="ii-flag-high">สำคัญ</span>' : ''}
                  </div>
                  <div style="font-size:11.5px;color:var(--drd-muted)">${esc(p.customerName || '-')}${p.foremanName ? ' · โฟร์แมน ' + esc(p.foremanName) : ''} · ${esc(dateMeta)}</div>
                </div>
                <span class="hide-sm tnum" style="font-size:12px;font-weight:700;color:var(--drd-ink-2)">${canMoney && p.budget ? '฿' + fmtMoney(p.budget) : '—'}</span>
                <span class="hide-sm tnum" style="font-size:11.5px;color:var(--drd-muted)">${esc(dispDate ? String(dispDate).slice(0, 10) : '-')}</span>
                ${timingTag(timing)}
              </div>`;
            }).join('')}
          </div>
          ${tabRows.length > shownRows.length ? `
            <div class="ii-ov-more">
              <span>แสดง ${shownRows.length} จาก ${tabRows.length} รายการ</span>
              <button type="button" class="ii-btn ii-btn-sm" id="ovLoadMore">แสดงเพิ่ม (+20)</button>
            </div>` : ''}` : `<div class="ii-empty" style="padding:26px">ไม่มีรายการใน${esc(periodLabel)} 🎉</div>`}
      </div>`;

    // Animate KPI numbers + Emerald Banner ring/stats on first entry/view swap; keep crisp values on tab/chip filter
    const shouldCountKpi = animateKpis || ovFirstPaint;
    ovFirstPaint = false;
    const execDelay = shouldCountKpi ? 260 : 0;
    const ringFg = $('#execRingFg', host);
    const fillBar = $('#execFillBar', host);
    if (shouldCountKpi) {
      if (canMoney) {
        const moneyTargets = [s.totalValue, s.byCat.PROJECT.value, s.byCat.MACHINE_PART.value, s.byCat.TRADING.value];
        moneyTargets.forEach((t, idx) => {
          const el = $(`[data-kpi-idx="${idx}"]`, host);
          animateValue(el, 0, t, 1100 + idx * 90, fmtCompactMoney);
        });
      }
      setTimeout(() => {
        animateValue($('#execDoneVal', host), 0, s.doneCount, 980, (v) => String(Math.round(v)).padStart(2, '0'));
        animateValue($('#execDelayVal', host), 0, s.delayedCount, 880, (v) => String(Math.round(v)));
        animateValue($('#execRateVal', host), 0, overallPctNum, 1200, (v) => v.toFixed(0) + '%');
        animateValue($('#execRingPct', host), 0, overallPctNum, 1250, (v) => String(Math.round(v)).padStart(2, '0') + '%');
        if (ringFg) ringFg.style.strokeDashoffset = (ringCircumference * (1 - overallPctNum / 100)).toFixed(2);
        if (fillBar) fillBar.style.width = overallPctNum + '%';
      }, execDelay);
    } else {
      const ed = $('#execDoneVal', host); if (ed) ed.textContent = String(s.doneCount).padStart(2, '0');
      const el = $('#execDelayVal', host); if (el) el.textContent = String(s.delayedCount);
      const er = $('#execRateVal', host); if (er) er.textContent = overallPctNum.toFixed(0) + '%';
      const rp = $('#execRingPct', host); if (rp) rp.textContent = String(Math.round(overallPctNum)).padStart(2, '0') + '%';
      if (ringFg) ringFg.style.strokeDashoffset = (ringCircumference * (1 - overallPctNum / 100)).toFixed(2);
      if (fillBar) fillBar.style.width = overallPctNum + '%';
    }
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        $$('.ii-mini-bar-fill[data-bar-pct]', host).forEach(bar => {
          bar.style.width = bar.dataset.barPct + '%';
        });
        $$('.ii-bar-fill[data-bar-h]', host).forEach(bar => {
          bar.style.height = bar.dataset.barH + '%';
        });
      });
    });

    $$('[data-ov-cat]', host).forEach(b => b.addEventListener('click', () => {
      state.ovCat = b.dataset.ovCat;
      state.ovLimit = 15;
      renderOverview(host);
    }));
    $$('[data-ov-period]', host).forEach(b => b.addEventListener('click', () => {
      state.ovPeriod = b.dataset.ovPeriod;
      state.ovLimit = 15;
      renderOverview(host);
    }));
    const ovMonthSel = $('#ovMonthSelect', host);
    if (ovMonthSel) {
      ovMonthSel.addEventListener('change', (e) => {
        state.ovPeriod = e.target.value || 'ALL';
        state.ovLimit = 15;
        renderOverview(host);
      });
    }
    $$('[data-chart-month]', host).forEach(bar => {
      const toggle = () => {
        const key = bar.dataset.chartMonth;
        state.ovPeriod = (activeMonthKey === key && state.ovPeriod !== 'ALL') ? 'ALL' : key;
        state.ovLimit = 15;
        renderOverview(host);
      };
      bar.addEventListener('click', toggle);
      bar.addEventListener('keydown', (e) => {
        if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); }
      });
    });
    $$('[data-ov-tab]', host).forEach(b => b.addEventListener('click', () => {
      state.ovTab = b.dataset.ovTab;
      state.ovLimit = 15;
      renderOverview(host);
    }));
    const ovLoadMoreBtn = $('#ovLoadMore', host);
    if (ovLoadMoreBtn) {
      ovLoadMoreBtn.addEventListener('click', () => {
        state.ovLimit += 20;
        renderOverview(host);
      });
    }
    $$('[data-fm-jump]', host).forEach(el => el.addEventListener('click', () => {
      state.sched.foreman = el.dataset.fmJump;
      state.sched.category = state.ovCat;
      switchView('schedule');
    }));
    $$('[data-kpi-cat]', host).forEach(card => card.addEventListener('click', () => {
      state.sched.category = card.dataset.kpiCat;
      state.sched.foreman = '';
      switchView('schedule');
    }));
    $$('[data-goto-schedule]', host).forEach(btn => btn.addEventListener('click', () => switchView('schedule')));
    $$('[data-ov-open]', host).forEach(el => el.addEventListener('click', () => {
      const p = getProjects().find(x => x.id === el.dataset.ovOpen);
      if (p) openJobModal(p);
    }));
    $$('[data-ov-toggle]', host).forEach(btn => btn.addEventListener('click', async () => {
      const p = getProjects().find(x => x.id === btn.dataset.ovToggle);
      if (!p || !CFG.canInlineEdit) return;
      const nextStatus = isDone(p) ? 'ACTIVE' : 'COMPLETED';
      try {
        const updated = await api('inlineUpdateJob', {
          id: p.id,
          status: nextStatus,
          actualDeliveryDate: nextStatus === 'COMPLETED' ? todayStr() : '',
        });
        replaceProject(updated);
        toast(`อัปเดตสถานะ ${updated.jobCode || updated.name} → ${STATUS_LABEL[nextStatus]}`);
        refreshChrome();
        renderOverview(host);
      } catch (e) {
        toast(e.message, 'error');
      }
    }));
  }

  // ==========================================================================
  // VIEW 2: SCHEDULE GRID (Excel-like Inline Edit — Non-STAFF)
  // ==========================================================================
  function getFilteredScheduleJobs() {
    const q = state.sched.search.trim().toLowerCase();
    return getProjects().filter(p => {
      if (p.isArchived) return false;
      if (state.sched.category !== 'ALL' && p.jobCategory !== state.sched.category) return false;
      if (state.sched.status && p.status !== state.sched.status) return false;
      if (state.sched.foreman && p.foremanName !== state.sched.foreman) return false;
      if (state.sched.timing && computeTiming(p) !== state.sched.timing) return false;
      if (q) {
        const hay = [p.jobCode, p.name, p.customerName, p.poNumber, p.foremanName, p.excelStatusNote].join(' ').toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    }).sort((a, b) => {
      const ac = a.jobCode || '';
      const bc = b.jobCode || '';
      if (ac && bc) return bc.localeCompare(ac);
      if (ac) return -1;
      if (bc) return 1;
      return String(b.dueDate || '').localeCompare(String(a.dueDate || ''));
    });
  }

  function renderSchedule(host) {
    const s = computePortfolioStats();
    const rows = getFilteredScheduleJobs();
    const shown = rows.slice(0, state.sched.limit);
    const totalFilteredVal = rows.reduce((sum, p) => sum + (Number(p.budget || 0) || 0), 0);
    const foremen = getForemenList();
    const canEdit = CFG.canInlineEdit;
    const canMoney = CFG.canViewBudget;

    host.innerHTML = `
      <div class="ii-chip-row" style="margin-bottom:10px">
        ${[
          ['ALL', 'ทั้งหมด', s.totalCount],
          ['PROJECT', 'Project (P)', s.byCat.PROJECT.count],
          ['MACHINE_PART', 'Machine Part (M)', s.byCat.MACHINE_PART.count],
          ['TRADING', 'Trading (T)', s.byCat.TRADING.count],
        ].map(([k, lbl, cnt]) => `
          <button type="button" class="ii-chip ${state.sched.category === k ? 'is-active' : ''}" data-sc-cat="${k}">
            <span>${esc(lbl)}</span><span class="c-num">${cnt}</span>
          </button>`).join('')}
        <span style="margin-left:auto;font-size:11.5px;color:var(--drd-muted);font-weight:600">
          ${canEdit ? '✎ คลิกแก้ไขได้ทุกช่อง · Enter บันทึกทันที' : 'โหมดอ่านอย่างเดียว (สิทธิ์ Staff)'}
        </span>
      </div>

      <div class="ii-filter-bar">
        <input type="text" class="ii-input" id="scSearch" style="min-width:210px;flex:1" placeholder="ค้นหารหัสงาน, ชื่อ, PO, ลูกค้า, โฟร์แมน..." value="${esc(state.sched.search)}">
        <select class="ii-select" id="scStatus">
          <option value="">ทุกสถานะ</option>
          ${Object.entries(STATUS_LABEL).map(([k, lbl]) => `<option value="${k}" ${state.sched.status === k ? 'selected' : ''}>${esc(lbl)}</option>`).join('')}
        </select>
        <select class="ii-select" id="scTiming">
          <option value="">ทุก Timing</option>
          ${Object.entries(TIMING_LABEL).map(([k, lbl]) => `<option value="${k}" ${state.sched.timing === k ? 'selected' : ''}>${esc(lbl)}</option>`).join('')}
        </select>
        <select class="ii-select" id="scForeman">
          <option value="">ทุกโฟร์แมน</option>
          ${foremen.map(f => `<option value="${esc(f)}" ${state.sched.foreman === f ? 'selected' : ''}>${esc(f)}</option>`).join('')}
        </select>
        <button type="button" class="ii-btn ii-btn-sm" id="scReset">ล้างตัวกรอง</button>
        <a class="ii-btn ii-btn-sm" href="${CFG.exportCsvUrl}?category=${state.sched.category === 'ALL' ? '' : encodeURIComponent(state.sched.category)}&status=${encodeURIComponent(state.sched.status)}&q=${encodeURIComponent(state.sched.search)}">Export CSV</a>
      </div>

      <div class="ii-table-wrap ii-desktop-only">
        <table class="ii-sheet">
          <thead>
            <tr>
              <th>รหัส</th>
              <th style="min-width:220px">ชื่องาน / โปรเจกต์</th>
              ${canMoney ? '<th style="text-align:right;min-width:110px">มูลค่า (฿)</th>' : ''}
              <th style="min-width:130px">ลูกค้า</th>
              <th style="min-width:110px">เลข PO</th>
              <th>วัน PO</th>
              <th>กำหนดส่ง</th>
              <th>ส่งจริง</th>
              <th style="min-width:105px">โฟร์แมน</th>
              <th style="min-width:128px">สถานะ</th>
              <th>Timing</th>
              <th>จัดการ</th>
            </tr>
          </thead>
          <tbody id="scTbody">
            ${shown.length ? shown.map(p => {
              const t = computeTiming(p);
              const trCls = isDone(p) ? 'is-done' : (t === 'delayed' ? 'is-delayed' : '');
              const dis = canEdit ? '' : 'disabled';
              return `<tr class="${trCls}" data-job-id="${esc(p.id)}">
                <td style="white-space:nowrap">${codeBadge(p)}</td>
                <td><input class="ii-cell-input" data-field="name" value="${esc(p.name)}" ${dis}></td>
                ${canMoney ? `<td><input class="ii-cell-input is-num" data-field="budget" value="${p.budget !== null && p.budget !== '' ? esc(p.budget) : ''}" placeholder="0" ${dis}></td>` : ''}
                <td style="font-size:12px;color:var(--drd-ink-2);padding:4px 7px;white-space:nowrap">${esc(p.customerName || '-')}</td>
                <td><input class="ii-cell-input" data-field="poNumber" value="${esc(p.poNumber || '')}" placeholder="-" ${dis}></td>
                <td><input type="date" class="ii-cell-input" data-field="poDate" value="${esc((p.poDate || '').slice(0, 10))}" ${dis}></td>
                <td><input type="date" class="ii-cell-input" data-field="dueDate" value="${esc((p.dueDate || '').slice(0, 10))}" ${dis}></td>
                <td><input type="date" class="ii-cell-input" data-field="actualDeliveryDate" value="${esc((p.actualDeliveryDate || '').slice(0, 10))}" ${dis}></td>
                <td><input class="ii-cell-input" data-field="foremanName" value="${esc(p.foremanName || '')}" list="foremanDataList" placeholder="-" ${dis}></td>
                <td>
                  <select class="ii-cell-select" data-field="status" ${dis}>
                    ${Object.entries(STATUS_LABEL).map(([k, lbl]) => `<option value="${k}" ${p.status === k ? 'selected' : ''}>${esc(lbl)}</option>`).join('')}
                  </select>
                </td>
                <td>${timingTag(t)}</td>
                <td style="white-space:nowrap">
                  <button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" data-sc-edit="${esc(p.id)}" title="เปิดรายละเอียด">แก้ไข</button>
                  ${canMoney ? `<a class="ii-btn ii-btn-ghost ii-btn-sm" target="_blank" href="${CFG.printBarcodeUrl}?projectId=${encodeURIComponent(p.id)}" title="พิมพ์บาร์โค้ด 80x50">🖨</a>` : ''}
                </td>
              </tr>`;
            }).join('') : `<tr><td colspan="${canMoney ? 12 : 11}" style="text-align:center;padding:34px;color:var(--drd-muted)">ไม่พบรายการที่ตรงเงื่อนไข</td></tr>`}
          </tbody>
        </table>
      </div>
      <datalist id="foremanDataList">${foremen.map(f => `<option value="${esc(f)}">`).join('')}</datalist>

      <div class="ii-sheet-footer">
        <span>แสดง ${shown.length} จาก ${rows.length} รายการ</span>
        ${canMoney ? `<span class="tnum">ยอดรวมรายการที่กรอง (คำนวณจริง 100%): ฿${fmtMoney(totalFilteredVal)}</span>` : ''}
        ${rows.length > shown.length ? `<button type="button" class="ii-btn ii-btn-sm" id="scLoadMore">โหลดเพิ่ม (+120)</button>` : ''}
      </div>

      <div class="ii-m-job-list" id="scMobileList">
        ${shown.length ? shown.map(p => {
          const t = computeTiming(p);
          const cls = `is-cat-${p.jobCategory || 'PROJECT'}${isDone(p) ? ' is-done' : (t === 'delayed' ? ' is-delayed' : '')}`;
          const dis = canEdit ? '' : 'disabled';
          return `<article class="ii-m-job-card ${cls}" data-job-id="${esc(p.id)}">
            <div class="ii-m-card-top">
              <div class="ii-m-card-badges">${codeBadge(p)} ${timingTag(t)}</div>
              ${canMoney ? `<strong class="ii-m-card-val">฿${fmtMoney(p.budget || 0)}</strong>` : ''}
            </div>
            <div class="ii-m-card-title">${esc(p.name)}</div>
            <div class="ii-m-card-meta">
              <span>ลูกค้า: <strong>${esc(p.customerName || '-')}</strong></span>
              <span>PO: <strong>${esc(p.poNumber || '-')}</strong></span>
              <span class="${t === 'delayed' ? 'is-overdue-txt' : ''}">ส่ง: ${esc((p.dueDate || '-').slice(0, 10))}</span>
              <span>โฟร์แมน: <strong>${esc(p.foremanName || '-')}</strong></span>
            </div>
            <div class="ii-m-card-actions">
              <select class="ii-m-status-select" data-m-status-id="${esc(p.id)}" ${dis}>
                ${Object.entries(STATUS_LABEL).map(([k, lbl]) => `<option value="${k}" ${p.status === k ? 'selected' : ''}>${esc(lbl)}</option>`).join('')}
              </select>
              <div class="ii-m-btn-group">
                <button type="button" class="ii-btn ii-btn-sm" data-sc-edit="${esc(p.id)}">แก้ไข</button>
                ${canMoney ? `<a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printBarcodeUrl}?projectId=${encodeURIComponent(p.id)}" title="พิมพ์บาร์โค้ด 80x50">บาร์โค้ด</a>` : ''}
              </div>
            </div>
          </article>`;
        }).join('') : `<div class="ii-empty" style="padding:28px">ไม่พบรายการที่ตรงเงื่อนไข</div>`}
      </div>`;

    $$('[data-sc-cat]', host).forEach(b => b.addEventListener('click', () => {
      state.sched.category = b.dataset.scCat;
      state.sched.limit = 120;
      renderSchedule(host);
    }));
    let searchTimer;
    $('#scSearch').addEventListener('input', (e) => {
      clearTimeout(searchTimer);
      searchTimer = setTimeout(() => { state.sched.search = e.target.value; renderSchedule(host); }, 180);
    });
    $('#scStatus').addEventListener('change', (e) => { state.sched.status = e.target.value; renderSchedule(host); });
    $('#scTiming').addEventListener('change', (e) => { state.sched.timing = e.target.value; renderSchedule(host); });
    $('#scForeman').addEventListener('change', (e) => { state.sched.foreman = e.target.value; renderSchedule(host); });
    $('#scReset').addEventListener('click', () => {
      state.sched = { category: 'ALL', search: '', status: '', foreman: '', timing: '', limit: 120 };
      renderSchedule(host);
    });
    if ($('#scLoadMore')) $('#scLoadMore').addEventListener('click', () => { state.sched.limit += 120; renderSchedule(host); });

    $$('[data-sc-edit]', host).forEach(btn => btn.addEventListener('click', () => {
      const p = getProjects().find(x => x.id === btn.dataset.scEdit);
      if (p) openJobModal(p);
    }));

    if (canEdit) {
      $$('[data-m-status-id]', host).forEach(sel => {
        sel.dataset.orig = sel.value;
        sel.addEventListener('change', async () => {
          const id = sel.dataset.mStatusId;
          const val = sel.value;
          if (val === sel.dataset.orig) return;
          sel.disabled = true;
          try {
            const updated = await api('inlineUpdateJob', { id, status: val });
            replaceProject(updated);
            refreshChrome();
            toast(`อัปเดตสถานะ ${updated.jobCode || updated.name} เรียบร้อย ✓`);
            renderSchedule(host);
          } catch (err) {
            sel.value = sel.dataset.orig;
            sel.disabled = false;
            toast(err.message, 'error');
          }
        });
      });
    }

    // Bind Excel-like inline edits
    if (canEdit) {
      $$('#scTbody [data-field]', host).forEach(el => {
        el.dataset.orig = el.value;
        el.addEventListener('keydown', (e) => {
          if (e.key === 'Enter') { e.preventDefault(); el.blur(); }
          if (e.key === 'Escape') { el.value = el.dataset.orig; el.blur(); }
        });
        el.addEventListener('change', async () => {
          const tr = el.closest('tr');
          const id = tr.dataset.jobId;
          const field = el.dataset.field;
          const val = el.value;
          if (val === el.dataset.orig) return;
          el.classList.remove('is-saved');
          el.classList.add('is-saving');
          try {
            const payload = { id };
            payload[field] = val;
            const updated = await api('inlineUpdateJob', payload);
            replaceProject(updated);
            el.dataset.orig = val;
            el.classList.remove('is-saving');
            el.classList.add('is-saved');
            tr.classList.remove('is-saved');
            void tr.offsetWidth;
            tr.classList.add('is-saved');
            refreshChrome();
            if (field === 'status' || field === 'dueDate' || field === 'actualDeliveryDate' || field === 'budget') {
              toast(`บันทึก ${updated.jobCode || updated.name} เรียบร้อย ✓`);
              renderSchedule(host);
            } else {
              setTimeout(() => el.classList.remove('is-saved'), 1200);
              toast(`บันทึกแล้ว ✓`);
            }
          } catch (err) {
            el.classList.remove('is-saving');
            el.value = el.dataset.orig;
            toast(err.message, 'error');
          }
        });
      });
    }
  }

  // ==========================================================================
  // VIEW 3: MASTER GANTT V2 (Continuous Rounded Bars + Jump + Hover Tooltip)
  // ==========================================================================
  function renderGantt(host) {
    const holidays = state.data.holidays || [];
    const holidaysSet = new Set(holidays.map(h => String(h.holidayDate || '').slice(0, 10)));
    const holidayTitle = {};
    holidays.forEach(h => { holidayTitle[String(h.holidayDate).slice(0, 10)] = h.title; });

    const mNames = ['ม.ค.', 'ก.พ.', 'มี.ค.', 'เม.ย.', 'พ.ค.', 'มิ.ย.', 'ก.ค.', 'ส.ค.', 'ก.ย.', 'ต.ค.', 'พ.ย.', 'ธ.ค.'];
    const mNamesFull = ['มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน', 'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'];

    // Determine visible window in exact epoch days
    const winStart = new Date();
    winStart.setHours(0, 0, 0, 0);
    winStart.setDate(1);
    winStart.setMonth(winStart.getMonth() + state.gantt.offsetMonths);
    const winEnd = new Date(winStart);
    winEnd.setMonth(winEnd.getMonth() + state.gantt.spanMonths);
    const totalDays = Math.max(1, Math.round((winEnd - winStart) / 86400000));
    const pxPerDay = state.gantt.zoom === 'day' ? 28 : (state.gantt.zoom === 'week' ? 8.8 : 3.2);
    const trackWidth = Math.max(760, Math.round(totalDays * pxPerDay));
    const today = todayStr();
    const todayDate = new Date(today + 'T00:00:00');

    // Build month header spans
    const monthHeaders = [];
    const mCur = new Date(winStart);
    while (mCur < winEnd) {
      const mStart = new Date(mCur);
      const mEnd = new Date(mCur.getFullYear(), mCur.getMonth() + 1, 1);
      const clampEnd = mEnd < winEnd ? mEnd : winEnd;
      const daysInSpan = Math.max(1, Math.round((clampEnd - mStart) / 86400000));
      monthHeaders.push({
        label: `${mNamesFull[mStart.getMonth()]} ${mStart.getFullYear() + 543}`,
        width: (daysInSpan / totalDays) * trackWidth,
      });
      mCur.setMonth(mCur.getMonth() + 1);
    }

    // Build sub-ticks (day / week / month)
    const ticks = [];
    const tCur = new Date(winStart);
    if (state.gantt.zoom === 'day') {
      while (tCur < winEnd) {
        const ds = tCur.toISOString().slice(0, 10);
        const dow = tCur.getDay();
        const isOff = dow === 0 || dow === 6 || holidaysSet.has(ds);
        ticks.push({
          label: String(tCur.getDate()),
          width: trackWidth / totalDays,
          isOff,
          isToday: ds === today,
          title: holidayTitle[ds] || (isOff ? 'วันหยุด' : ds),
        });
        tCur.setDate(tCur.getDate() + 1);
      }
    } else if (state.gantt.zoom === 'week') {
      while (tCur < winEnd) {
        const wStart = new Date(tCur);
        const wEnd = new Date(tCur);
        wEnd.setDate(wEnd.getDate() + 7);
        const clampEnd = wEnd < winEnd ? wEnd : winEnd;
        const dCount = Math.max(1, Math.round((clampEnd - wStart) / 86400000));
        const ws = wStart.toISOString().slice(0, 10);
        const we = new Date(clampEnd.getTime() - 86400000).toISOString().slice(0, 10);
        let hasHol = false;
        for (let dd = new Date(wStart); dd < clampEnd; dd.setDate(dd.getDate() + 1)) {
          if (holidaysSet.has(dd.toISOString().slice(0, 10))) { hasHol = true; break; }
        }
        ticks.push({
          label: `${wStart.getDate()} ${mNames[wStart.getMonth()]}`,
          width: (dCount / totalDays) * trackWidth,
          isOff: hasHol,
          isToday: today >= ws && today <= we,
          title: `สัปดาห์ ${ws} – ${we}`,
        });
        tCur.setDate(tCur.getDate() + 7);
      }
    } else {
      monthHeaders.forEach(mh => {
        ticks.push({
          label: mh.label.split(' ')[0].slice(0, 4),
          width: mh.width,
          isOff: false,
          isToday: false,
          title: mh.label,
        });
      });
    }

    const todayOffsetPx = ((todayDate - winStart) / 86400000) * (trackWidth / totalDays);
    const showTodayLine = todayOffsetPx >= 0 && todayOffsetPx <= trackWidth;

    // Filter jobs + compute quick counts for pills
    const foremen = getForemenList();
    const basePool = getProjects().filter(p => {
      if (p.isArchived) return false;
      if (state.gantt.category !== 'ALL' && p.jobCategory !== state.gantt.category) return false;
      if (state.gantt.foreman && p.foremanName !== state.gantt.foreman) return false;
      if (state.gantt.onlyActive && isDone(p)) return false;
      if (state.gantt.search.trim()) {
        const q = state.gantt.search.trim().toLowerCase();
        const hay = [p.jobCode, p.name, p.customerName, p.foremanName, p.poNumber].join(' ').toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return Boolean(p.dueDate || p.poDate || p.startDate);
    });

    const timingCounts = { ALL: basePool.length, delayed: 0, due_soon: 0, on_time: 0, done: 0 };
    basePool.forEach(p => {
      const k = isDone(p) ? 'done' : computeTiming(p);
      if (timingCounts[k] !== undefined) timingCounts[k]++;
    });

    const jobs = basePool.filter(p => {
      if (state.gantt.timing === 'ALL') return true;
      const k = isDone(p) ? 'done' : computeTiming(p);
      return k === state.gantt.timing;
    }).sort((a, b) => {
      // Show jobs with active urgency closest to today / chronological
      return String(a.dueDate || '9999').localeCompare(String(b.dueDate || '9999'));
    }).slice(0, 100);

    const canMoney = CFG.canViewBudget;
    const windowLabel = `${mNames[winStart.getMonth()]} ${winStart.getFullYear() + 543} – ${mNames[new Date(winEnd.getTime() - 86400000).getMonth()]} ${new Date(winEnd.getTime() - 86400000).getFullYear() + 543}`;

    host.innerHTML = `
      <div class="ii-gt-stats">
        ${[
          ['ALL', 'ทั้งหมด', '#00703C'],
          ['delayed', 'เลยกำหนด', '#DC2626'],
          ['due_soon', 'ใกล้ส่ง 7 วัน', '#D97706'],
          ['on_time', 'ตรงเวลา', '#16A34A'],
          ['done', 'เสร็จแล้ว', '#65A30D'],
        ].map(([k, lbl, dot]) => `
          <button type="button" class="ii-gt-stat-pill ${state.gantt.timing === k ? 'is-active' : ''}" data-gt-timing="${k}">
            <span class="ii-dot" style="background:${dot}"></span>
            <span>${esc(lbl)}</span>
            <span class="ii-gt-num">${timingCounts[k]}</span>
          </button>`).join('')}
      </div>

      <div class="ii-gt-toolbar">
        <div class="ii-gt-toolbar-group">
          <div class="ii-seg-tabs">
            ${[['day', 'รายวัน'], ['week', 'รายสัปดาห์'], ['month', 'รายเดือน']].map(([z, l]) =>
              `<button type="button" class="ii-seg-btn ${state.gantt.zoom === z ? 'is-active' : ''}" data-gz="${z}">${l}</button>`
            ).join('')}
          </div>
          <button type="button" class="ii-btn ii-btn-sm" id="gPrev" title="เลื่อนย้อนหลัง">‹</button>
          <button type="button" class="ii-btn ii-btn-green ii-btn-sm" id="gNow">วันนี้</button>
          <button type="button" class="ii-btn ii-btn-sm" id="gNext" title="เลื่อนไปข้างหน้า">›</button>
          <span class="ii-pill-tag is-muted" style="font-size:11px">${esc(windowLabel)}</span>
        </div>

        <div class="ii-gt-toolbar-group">
          <input type="text" class="ii-input" id="gSearch" style="width:158px;padding:6px 10px" placeholder="ค้นหางาน / ลูกค้า..." value="${esc(state.gantt.search)}">
          <select class="ii-select" id="gCat" style="padding:6px 9px">
            <option value="ALL" ${state.gantt.category === 'ALL' ? 'selected' : ''}>ทุกหมวด (P/M/T)</option>
            <option value="PROJECT" ${state.gantt.category === 'PROJECT' ? 'selected' : ''}>Project (P)</option>
            <option value="MACHINE_PART" ${state.gantt.category === 'MACHINE_PART' ? 'selected' : ''}>Machine Part (M)</option>
            <option value="TRADING" ${state.gantt.category === 'TRADING' ? 'selected' : ''}>Trading (T)</option>
          </select>
          <select class="ii-select" id="gFm" style="padding:6px 9px">
            <option value="">ทุกโฟร์แมน</option>
            ${foremen.map(f => `<option value="${esc(f)}" ${state.gantt.foreman === f ? 'selected' : ''}>${esc(f)}</option>`).join('')}
          </select>
          <label style="display:flex;align-items:center;gap:5px;font-size:11.5px;font-weight:700;cursor:pointer;white-space:nowrap">
            <input type="checkbox" id="gOnlyActive" ${state.gantt.onlyActive ? 'checked' : ''}> เฉพาะงานเปิด
          </label>
        </div>
      </div>

      <div class="ii-gt-shell">
        <div class="ii-gt-scroll" id="gtScroll">
          <div class="ii-gt-canvas" style="width:${286 + trackWidth}px">
            <div class="ii-gt-head">
              <div class="ii-gt-head-left">
                <span>รายการงาน / โฟร์แมน</span>
                <span class="ii-pill-tag is-soft" style="font-size:10px">${jobs.length}</span>
              </div>
              <div style="position:relative;width:${trackWidth}px">
                <div class="ii-gt-months">
                  ${monthHeaders.map(mh => `<div class="ii-gt-month-cell" style="width:${mh.width}px">${esc(mh.label)}</div>`).join('')}
                </div>
                <div class="ii-gt-ticks">
                  ${ticks.map(t => `<div class="ii-gt-tick ${t.isToday ? 'is-today' : (t.isOff ? 'is-off' : '')}" style="width:${t.width}px" title="${esc(t.title)}">${esc(t.label)}</div>`).join('')}
                  ${showTodayLine ? `<div class="ii-gt-today-flag" style="left:${todayOffsetPx}px">วันนี้</div>` : ''}
                </div>
              </div>
            </div>

            <div id="gtRows">
              ${jobs.length ? jobs.map((p, rowIdx) => {
                const pStartStr = String(p.poDate || p.startDate || p.dueDate).slice(0, 10);
                const pEndStr = String(p.actualDeliveryDate || p.dueDate || pStartStr).slice(0, 10);
                const pStartD = new Date(pStartStr + 'T00:00:00');
                const pEndD = new Date((pEndStr < pStartStr ? pStartStr : pEndStr) + 'T00:00:00');
                const durDays = Math.max(1, Math.round((pEndD - pStartD) / 86400000) + 1);
                const barKey = isDone(p) ? 'done' : (computeTiming(p) === 'tbd' || computeTiming(p) === 'cancelled' ? 'tbd' : computeTiming(p));
                const diff = daysBetween(today, p.dueDate);
                let deltaText = '';
                let deltaCls = 'is-on_time';
                if (isDone(p)) { deltaText = 'ส่งแล้ว'; deltaCls = 'is-done'; }
                else if (diff !== null && diff < 0) { deltaText = `เลย ${Math.abs(diff)} ว.`; deltaCls = 'is-delayed'; }
                else if (diff !== null && diff <= 7) { deltaText = diff === 0 ? 'วันนี้' : `อีก ${diff} ว.`; deltaCls = 'is-due_soon'; }
                else if (diff !== null) { deltaText = `อีก ${diff} ว.`; deltaCls = 'is-on_time'; }

                // Calculate bar geometry within visible window
                const rawLeftPx = ((pStartD - winStart) / 86400000) * (trackWidth / totalDays);
                const rawRightPx = ((pEndD - winStart) / 86400000 + 1) * (trackWidth / totalDays);
                const isBefore = rawRightPx < 0;
                const isAfter = rawLeftPx > trackWidth;
                const leftPx = Math.max(0, rawLeftPx);
                const rightPx = Math.min(trackWidth, rawRightPx);
                const widthPx = Math.max(22, rightPx - leftPx);
                const pctProg = isDone(p) ? 100 : (barKey === 'delayed' ? 88 : Math.min(92, Math.max(18, Number(p.progress || 40))));
                const milestoneInside = rawRightPx >= 0 && rawRightPx <= trackWidth;

                const ttData = esc(JSON.stringify({
                  code: p.jobCode || '-',
                  name: p.name,
                  customer: p.customerName || '-',
                  foreman: p.foremanName || '-',
                  start: pStartStr,
                  end: pEndStr,
                  dur: `${durDays} วัน`,
                  val: canMoney && p.budget ? `฿${fmtMoney(p.budget)}` : '',
                  status: STATUS_LABEL[p.status] || p.status,
                }));

                return `<div class="ii-gt-row">
                  <div class="ii-gt-left" data-g-open="${esc(p.id)}">
                    <div class="ii-gt-left-top">
                      ${codeBadge(p)}
                      ${deltaText ? `<span class="ii-gt-delta ${deltaCls}">${esc(deltaText)}</span>` : ''}
                    </div>
                    <div class="ii-gt-title" title="${esc(p.name)}">${esc(p.name)}</div>
                    <div class="ii-gt-sub">
                      ${p.foremanName ? `<span class="ii-gt-fm-dot">${esc(p.foremanName[0].toUpperCase())}</span><span>${esc(p.foremanName)}</span><span>·</span>` : ''}
                      <span style="overflow:hidden;text-overflow:ellipsis">${esc(p.customerName || '-')}</span>
                    </div>
                  </div>
                  <div class="ii-gt-lane" style="width:${trackWidth}px">
                    <div class="ii-gt-grid-bg">
                      ${ticks.map(t => `<div class="ii-gt-grid-cell ${t.isOff ? 'is-off' : ''}" style="width:${t.width}px"></div>`).join('')}
                    </div>
                    ${showTodayLine ? `<div class="ii-gt-today-line" style="left:${todayOffsetPx}px"></div>` : ''}
                    ${isBefore ? `
                      <button type="button" class="ii-gt-jump-btn" style="margin-left:10px" data-g-jump="${esc(pEndStr)}">
                        ← งานอยู่ช่วงก่อนหน้า (${esc(pEndStr)}) · คลิกข้ามไป
                      </button>
                    ` : isAfter ? `
                      <button type="button" class="ii-gt-jump-btn" style="margin-left:auto;margin-right:10px" data-g-jump="${esc(pStartStr)}">
                        งานอยู่ช่วงถัดไป (${esc(pStartStr)}) · คลิกข้ามไป →
                      </button>
                    ` : `
                      <div class="ii-gt-bar ii-gt-bar-${barKey}"
                           style="left:${leftPx}px;width:${widthPx}px;--bd:${Math.min(rowIdx * 18, 420)}ms"
                           data-g-open="${esc(p.id)}"
                           data-gt-tt="${ttData}">
                        <span class="ii-gt-bar-prog" style="width:${pctProg}%"></span>
                        <span class="ii-gt-bar-text">${widthPx >= 95 ? esc((p.jobCode ? p.jobCode + ' · ' : '') + durDays + ' วัน') : (widthPx >= 48 ? `${durDays} ว.` : '')}</span>
                      </div>
                      ${milestoneInside ? `<span class="ii-gt-milestone is-${barKey}" style="left:${rightPx}px"></span>` : ''}
                    `}
                  </div>
                </div>`;
              }).join('') : `<div class="ii-empty" style="margin:24px">ไม่พบงานที่ตรงกับตัวกรองในขณะนี้</div>`}
            </div>
          </div>
        </div>

        <div class="ii-gt-legend">
          <div class="ii-gt-legend-items">
            <span><span class="ii-dot" style="display:inline-block;background:#16A34A;vertical-align:middle"></span> ตรงเวลา</span>
            <span><span class="ii-dot" style="display:inline-block;background:#0EA5E9;vertical-align:middle"></span> ล่วงหน้า</span>
            <span><span class="ii-dot" style="display:inline-block;background:#F59E0B;vertical-align:middle"></span> ใกล้กำหนด</span>
            <span><span class="ii-dot" style="display:inline-block;background:#EF4444;vertical-align:middle"></span> เลยกำหนด</span>
            <span><span class="ii-dot" style="display:inline-block;background:#84CC16;vertical-align:middle"></span> เสร็จแล้ว</span>
            <span>◆ วันกำหนดส่ง</span>
          </div>
          <span style="font-size:11px;font-weight:600">คลิกแท่งงานเพื่อแก้ไข · ชี้เพื่อดูรายละเอียด</span>
        </div>
      </div>`;

    // Mount floating tooltip on document.body so frosted-glass stacking never clips it
    const oldTt = document.getElementById('gtTooltip');
    if (oldTt) oldTt.remove();
    const tt = document.createElement('div');
    tt.className = 'ii-gt-tooltip';
    tt.id = 'gtTooltip';
    document.body.appendChild(tt);

    // Scroll close to "today" marker gently when visible
    const scrollBox = $('#gtScroll', host);
    if (scrollBox && showTodayLine) {
      scrollBox.scrollLeft = Math.max(0, todayOffsetPx - 240);
    }

    // Bind controls
    $$('[data-gt-timing]', host).forEach(b => b.addEventListener('click', () => { state.gantt.timing = b.dataset.gtTiming; renderGantt(host); }));
    $$('[data-gz]', host).forEach(b => b.addEventListener('click', () => { state.gantt.zoom = b.dataset.gz; renderGantt(host); }));
    $('#gPrev').addEventListener('click', () => { state.gantt.offsetMonths -= 2; renderGantt(host); });
    $('#gNext').addEventListener('click', () => { state.gantt.offsetMonths += 2; renderGantt(host); });
    $('#gNow').addEventListener('click', () => { state.gantt.offsetMonths = -1; renderGantt(host); });
    $('#gCat').addEventListener('change', (e) => { state.gantt.category = e.target.value; renderGantt(host); });
    $('#gFm').addEventListener('change', (e) => { state.gantt.foreman = e.target.value; renderGantt(host); });
    $('#gOnlyActive').addEventListener('change', (e) => { state.gantt.onlyActive = e.target.checked; renderGantt(host); });
    let gSearchT;
    $('#gSearch').addEventListener('input', (e) => {
      clearTimeout(gSearchT);
      gSearchT = setTimeout(() => { state.gantt.search = e.target.value; renderGantt(host); }, 180);
    });
    $$('[data-g-jump]', host).forEach(b => b.addEventListener('click', () => {
      const target = new Date(b.dataset.gJump + 'T00:00:00');
      const now = new Date();
      const diffM = (target.getFullYear() - now.getFullYear()) * 12 + (target.getMonth() - now.getMonth());
      state.gantt.offsetMonths = diffM - 1;
      renderGantt(host);
    }));
    $$('[data-g-open]', host).forEach(el => el.addEventListener('click', () => {
      const p = getProjects().find(x => x.id === el.dataset.gOpen);
      if (p) openJobModal(p);
    }));

    // Floating rich tooltip (mounted on body)
    $$('[data-gt-tt]', host).forEach(bar => {
      bar.addEventListener('mouseenter', (e) => {
        try {
          const d = JSON.parse(bar.dataset.gtTt);
          tt.innerHTML = `
            <strong>${esc(d.code !== '-' ? d.code + ' · ' : '')}${esc(d.name)}</strong>
            <div class="tt-row"><span>ลูกค้า</span><b>${esc(d.customer)}</b></div>
            <div class="tt-row"><span>โฟร์แมน</span><b>${esc(d.foreman)}</b></div>
            <div class="tt-row"><span>ช่วงเวลา</span><b>${esc(d.start)} → ${esc(d.end)}</b></div>
            <div class="tt-row"><span>ระยะเวลา</span><b>${esc(d.dur)}</b></div>
            ${d.val ? `<div class="tt-row"><span>มูลค่า</span><b>${esc(d.val)}</b></div>` : ''}
            <div class="tt-row"><span>สถานะ</span><b>${esc(d.status)}</b></div>`;
          tt.style.display = 'block';
        } catch (_) {}
      });
      bar.addEventListener('mousemove', (e) => {
        const x = Math.min(window.innerWidth - 305, e.clientX + 16);
        const y = Math.min(window.innerHeight - 190, e.clientY + 14);
        tt.style.left = x + 'px';
        tt.style.top = y + 'px';
      });
      bar.addEventListener('mouseleave', () => { tt.style.display = 'none'; });
    });
  }

  // ==========================================================================
  // VIEW 4: MACHINE SERIALS
  // ==========================================================================
  function renderSerials(host) {
    const all = state.data.machineSerials || [];
    const snCounts = { ALL: all.length, RESERVED: 0, IN_PRODUCTION: 0, COMPLETED: 0, DELIVERED: 0 };
    all.forEach(sn => { if (snCounts[sn.status] !== undefined) snCounts[sn.status]++; });
    const q = (state.snSearch || '').trim().toLowerCase();
    const list = all.filter(sn => {
      if (state.snStatus !== 'ALL' && sn.status !== state.snStatus) return false;
      if (q) {
        const hay = [sn.serialNo, sn.machineName, sn.machineCode, sn.customerName].join(' ').toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });
    host.innerHTML = `
      <div class="ii-m-action-pair">
        <button type="button" class="ii-btn ii-btn-sm" id="btnReserveSn" style="border-color:rgba(124,58,237,0.35);color:#6D28D9">จองเลขล่วงหน้า (1–20)</button>
        <button type="button" class="ii-btn ii-btn-primary ii-btn-sm" id="btnAddSn">+ เพิ่ม Serial</button>
      </div>
      <div class="ii-chip-row" style="margin-bottom:10px">
        ${[
          ['ALL', 'ทั้งหมด', snCounts.ALL],
          ['RESERVED', 'RESERVED', snCounts.RESERVED],
          ['IN_PRODUCTION', 'IN_PRODUCTION', snCounts.IN_PRODUCTION],
          ['COMPLETED', 'COMPLETED', snCounts.COMPLETED],
          ['DELIVERED', 'DELIVERED', snCounts.DELIVERED],
        ].map(([k, lbl, cnt]) => `<button type="button" class="ii-chip ${state.snStatus === k ? 'is-active' : ''}" data-sn-st="${k}">${esc(lbl)} <span class="c-num">${cnt}</span></button>`).join('')}
      </div>
      <div class="ii-filter-bar" style="margin-bottom:12px">
        <input type="text" class="ii-input" id="snSearchInput" style="flex:1;min-width:200px" placeholder="ค้นหา Serial No., ชื่อเครื่อง, รหัสเครื่อง, ลูกค้า..." value="${esc(state.snSearch || '')}">
      </div>
      <div class="ii-table-wrap ii-desktop-only">
        <table class="ii-sheet">
          <thead><tr><th>Serial No.</th><th>ชื่อเครื่องจักร</th><th>รหัสเครื่อง</th><th>ลูกค้า</th><th>วันที่ PO</th><th>ส่งมอบ</th><th>สถานะ</th><th>จัดการ</th></tr></thead>
          <tbody>
            ${list.length ? list.map(sn => `<tr>
              <td><span class="ii-code ii-code-PROJECT">${esc(sn.serialNo)}</span></td>
              <td style="padding:7px 9px;font-weight:600">${esc(sn.machineName || '-')}</td>
              <td style="padding:7px 9px">${esc(sn.machineCode || '-')}</td>
              <td style="padding:7px 9px">${esc(sn.customerName || '-')}</td>
              <td class="tnum" style="padding:7px 9px">${esc(sn.poDate || '-')}</td>
              <td style="padding:7px 9px">${esc(sn.deliveryLabel || '-')}</td>
              <td><span class="ii-pill-tag ${sn.status === 'DELIVERED' ? '' : sn.status === 'RESERVED' ? 'is-amber' : 'is-sky'}">${esc(sn.status)}</span></td>
              <td>
                <button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" data-sn-edit="${esc(sn.id)}">แก้ไข</button>
                <button type="button" class="ii-btn ii-btn-danger ii-btn-sm" data-sn-del="${esc(sn.id)}">ลบ</button>
              </td>
            </tr>`).join('') : `<tr><td colspan="8" style="text-align:center;padding:30px;color:var(--drd-muted)">ยังไม่มีข้อมูล Serial Number</td></tr>`}
          </tbody>
        </table>
      </div>
      <div class="ii-m-serial-list">
        ${list.length ? list.map(sn => `
          <article class="ii-m-serial-card is-${esc(sn.status || 'RESERVED')}">
            <div class="ii-m-card-top">
              <span class="ii-code ii-code-PROJECT">${esc(sn.serialNo)}</span>
              <span class="ii-pill-tag ${sn.status === 'DELIVERED' ? '' : sn.status === 'RESERVED' ? 'is-amber' : 'is-sky'}">${esc(sn.status)}</span>
            </div>
            <div class="ii-m-card-title">${esc(sn.machineName || 'จองเลข Serial ล่วงหน้า')}</div>
            <div class="ii-m-card-meta-line">${esc(sn.machineCode || '-')} · ${esc(sn.customerName || 'รอระบุลูกค้า')} · PO ${esc(sn.poDate || '-')} · ส่งมอบ ${esc(sn.deliveryLabel || '-')}</div>
            <div class="ii-m-card-actions">
              <button type="button" class="ii-btn ii-btn-sm" data-sn-edit="${esc(sn.id)}">${sn.status === 'RESERVED' ? 'ระบุข้อมูลเครื่อง' : 'แก้ไข'}</button>
              <div class="ii-m-btn-group">
                ${sn.status !== 'RESERVED' ? `<a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printBarcodeUrl}?refNo=${encodeURIComponent(sn.serialNo)}&partName=${encodeURIComponent(sn.machineName || '')}">พิมพ์สติกเกอร์</a>` : ''}
                <button type="button" class="ii-btn ii-btn-danger ii-btn-sm" data-sn-del="${esc(sn.id)}">ลบ</button>
              </div>
            </div>
          </article>`).join('') : `<div class="ii-empty" style="padding:26px">ไม่พบ Serial Number ที่ตรงเงื่อนไข</div>`}
      </div>
      <div class="ii-m-tip-banner ii-mobile-only">รันเลขอัตโนมัติแบบ Atomic Sequence — ป้องกันเลข Serial ชนกัน</div>`;

    $$('[data-sn-st]', host).forEach(b => b.addEventListener('click', () => { state.snStatus = b.dataset.snSt; renderSerials(host); }));
    let snTimer;
    if ($('#snSearchInput', host)) {
      $('#snSearchInput', host).addEventListener('input', (e) => {
        clearTimeout(snTimer);
        snTimer = setTimeout(() => { state.snSearch = e.target.value; renderSerials(host); }, 180);
      });
    }

    $('#btnAddSn').addEventListener('click', () => openSerialModal(null));
    $('#btnReserveSn').addEventListener('click', () => {
      openModal('จองเลข Serial ล่วงหน้า', `
        <form id="rSnForm" class="ii-form-grid">
          <div class="ii-form-group"><label>จำนวนเลขที่ต้องการจอง (1–20)</label><input type="number" name="count" min="1" max="20" value="3" class="ii-input" required></div>
          <div class="ii-form-group"><label>วันที่อ้างอิง</label><input type="date" name="refDate" value="${todayStr()}" class="ii-input"></div>
          <div class="ii-form-group is-full"><label>หมายเหตุ</label><input type="text" name="note" value="จองเลข Serial ล่วงหน้า" class="ii-input"></div>
          <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end;gap:8px;margin-top:6px">
            <button type="submit" class="ii-btn ii-btn-primary">ยืนยันจองเลข</button>
          </div>
        </form>`, {
        narrow: true,
        onOpen: (ov, close) => {
          $('#rSnForm', ov).addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = new FormData(e.target);
            try {
              const r = await api('reserveMachineSerials', Object.fromEntries(fd.entries()));
              state.data.machineSerials = r.machineSerials;
              close();
              toast(`จองสำเร็จ ${(r.created || []).join(', ')}`);
              refreshChrome();
              renderSerials(host);
            } catch (err) { toast(err.message, 'error'); }
          });
        }
      });
    });
    $$('[data-sn-edit]', host).forEach(b => b.addEventListener('click', () => {
      const sn = list.find(x => x.id === b.dataset.snEdit);
      if (sn) openSerialModal(sn);
    }));
    $$('[data-sn-del]', host).forEach(b => b.addEventListener('click', async () => {
      if (!confirm('ยืนยันลบ Serial Number นี้?')) return;
      try {
        const r = await api('deleteMachineSerial', { id: b.dataset.snDel });
        state.data.machineSerials = r.machineSerials;
        toast('ลบ Serial เรียบร้อย');
        refreshChrome();
        renderSerials(host);
      } catch (err) { toast(err.message, 'error'); }
    }));
  }

  function openSerialModal(sn) {
    openModal(sn ? 'แก้ไข Serial Number' : 'เพิ่ม Serial Number ใหม่', `
      <form id="snForm" class="ii-form-grid">
        <input type="hidden" name="id" value="${esc(sn ? sn.id : '')}">
        <div class="ii-form-group"><label>Serial No. (เว้นว่างเพื่อรันอัตโนมัติ)</label><input class="ii-input" name="serialNo" value="${esc(sn ? sn.serialNo : '')}" placeholder="Auto"></div>
        <div class="ii-form-group"><label>สถานะ</label>
          <select class="ii-select" name="status">
            ${['RESERVED','IN_PRODUCTION','COMPLETED','DELIVERED'].map(s => `<option value="${s}" ${sn && sn.status === s ? 'selected' : ''}>${s}</option>`).join('')}
          </select>
        </div>
        <div class="ii-form-group is-full"><label>ชื่อเครื่องจักร</label><input class="ii-input" name="machineName" value="${esc(sn ? sn.machineName : '')}"></div>
        <div class="ii-form-group"><label>รหัสเครื่อง</label><input class="ii-input" name="machineCode" value="${esc(sn ? sn.machineCode : '')}"></div>
        <div class="ii-form-group"><label>ลูกค้า</label><input class="ii-input" name="customerName" value="${esc(sn ? sn.customerName : '')}"></div>
        <div class="ii-form-group"><label>วันที่ PO</label><input type="date" class="ii-input" name="poDate" value="${esc(sn && sn.poDate ? String(sn.poDate).slice(0,10) : '')}"></div>
        <div class="ii-form-group"><label>กำหนดส่ง / Label</label><input class="ii-input" name="deliveryLabel" value="${esc(sn ? sn.deliveryLabel : '')}"></div>
        <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end;gap:8px;margin-top:6px">
          <button type="submit" class="ii-btn ii-btn-primary">บันทึก</button>
        </div>
      </form>`, {
      onOpen: (ov, close) => {
        $('#snForm', ov).addEventListener('submit', async (e) => {
          e.preventDefault();
          const fd = new FormData(e.target);
          try {
            const r = await api('saveMachineSerial', Object.fromEntries(fd.entries()));
            state.data.machineSerials = r.machineSerials;
            close();
            toast('บันทึก Serial เรียบร้อย ✓');
            refreshChrome();
            renderSerials($('#viewHost'));
          } catch (err) { toast(err.message, 'error'); }
        });
      }
    });
  }

  // ==========================================================================
  // VIEW 5: DOCUMENTS & PRINT CENTER
  // ==========================================================================
  function renderDocuments(host) {
    const tabs = [
      ['barcode', 'สติกเกอร์บาร์โค้ด 80×50'],
      ['delivery', `ใบส่งของ A4 (${(state.data.deliveryOrders || []).length})`],
      ['service', `Service Report A4 (${(state.data.serviceReports || []).length})`],
      ['address', `ฉลากที่อยู่ (${(state.data.addressLabels || []).length})`],
    ];
    let body = '';
    const buildPreviewBars = (txt) => {
      const s = String(txt || 'DRD-BARCODE');
      let x = 4;
      const rects = [];
      for (let i = 0; i < 42; i++) {
        const ch = s.charCodeAt(i % s.length);
        const w = ((ch + i * 7) % 3) === 0 ? 3 : (((ch + i) % 2) === 0 ? 2 : 1);
        const gap = ((ch + i * 3) % 2) === 0 ? 2 : 1;
        rects.push(`<rect x="${x}" y="0" width="${w}" height="42" fill="#102018"/>`);
        x += w + gap;
        if (x > 214) break;
      }
      return `<svg viewBox="0 0 ${Math.max(x + 4, 180)} 42" preserveAspectRatio="none" aria-hidden="true">${rects.join('')}</svg>`;
    };
    if (state.docTab === 'barcode') {
      const tpls = state.data.barcodeTemplates || {};
      body = `
        <div class="ii-bc-layout">
          <div class="ii-bc-preview-wrap">
            <div class="ii-bc-preview-head">
              <span>ตัวอย่างก่อนพิมพ์จริง</span>
              <span class="ii-bc-dim-pill">80 × 50 mm</span>
            </div>
            <div class="ii-bc-sticker" id="bcStickerPreview">
              <div class="ii-bc-sticker-top">
                <strong>DUCK RIDERS DEVELOPMENT</strong>
                <span class="ii-bc-tpl-tag" id="bcPvTpl">STANDARD</span>
              </div>
              <div class="ii-bc-sticker-meta">
                <span>PO: <strong id="bcPvRef">35-2505603</strong></span>
                <span>QTY: <strong>1 PCS</strong></span>
                <span>Part: <strong id="bcPvPart">Support Tube</strong></span>
                <span>DWG: <strong id="bcPvDwg">DWG-001</strong></span>
              </div>
              <div class="ii-bc-bars">
                <div id="bcPvBars">${buildPreviewBars('35-2505603')}</div>
                <div class="ii-bc-human" id="bcPvCode">35-2505603</div>
              </div>
            </div>
          </div>
          <form id="bcForm" class="ii-sub-card">
            <h3>ตั้งค่าสติกเกอร์บาร์โค้ด Code 128B</h3>
            <div class="ii-form-grid">
              <div class="ii-form-group is-full"><label>เทมเพลตลูกค้า (7 แบบจาก Excel)</label>
                <select class="ii-select" name="template" id="bcTplSel">
                  ${Object.entries(tpls).map(([k, t]) => `<option value="${esc(k)}">${esc(k)} — ${esc(t.customer || k)}</option>`).join('')}
                </select>
              </div>
              <div class="ii-form-group is-full"><label>เลือกจากงานในระบบ (ถ้ามี)</label>
                <select class="ii-select" name="projectId" id="bcJobSel">
                  <option value="">-- กรอกเอง --</option>
                  ${getProjects().slice(0, 80).map(p => `<option value="${esc(p.id)}" data-po="${esc(p.poNumber || p.jobCode || '')}" data-name="${esc(p.name)}">${esc(p.jobCode || '')} ${esc(p.name.slice(0, 40))}</option>`).join('')}
                </select>
              </div>
              <div class="ii-form-group"><label>เลข PO / Ref</label><input class="ii-input" name="refNo" id="bcRefIn" placeholder="เช่น 35-2505603"></div>
              <div class="ii-form-group"><label>Drawing No.</label><input class="ii-input" name="drawingNo" id="bcDwgIn" placeholder="เช่น DWG-001"></div>
              <div class="ii-form-group is-full"><label>ชื่อชิ้นงาน</label><input class="ii-input" name="partName" id="bcPartIn" placeholder="เช่น Support Tube"></div>
              <div class="ii-form-group is-full"><label>จำนวนดวงที่พิมพ์</label>
                <div class="ii-stepper-row">
                  <div class="ii-stepper">
                    <button type="button" id="bcStepMinus" aria-label="ลดจำนวน">−</button>
                    <input type="number" name="copies" id="bcCopiesIn" value="1" min="1" max="50">
                    <button type="button" id="bcStepPlus" aria-label="เพิ่มจำนวน">+</button>
                  </div>
                  <div class="ii-preset-pills">
                    ${[1, 3, 5, 10].map(n => `<button type="button" class="ii-preset-btn ${n === 1 ? 'is-active' : ''}" data-bc-preset="${n}">${n}</button>`).join('')}
                  </div>
                </div>
              </div>
              <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end;margin-top:4px">
                <button type="submit" class="ii-btn ii-btn-primary" style="min-height:46px;width:100%;justify-content:center">เปิดหน้าพิมพ์สติกเกอร์ 80×50</button>
              </div>
            </div>
          </form>
        </div>`;
    } else if (state.docTab === 'delivery') {
      const orders = state.data.deliveryOrders || [];
      body = `
        <div style="display:flex;justify-content:flex-end;margin-bottom:10px">
          <button type="button" class="ii-btn ii-btn-primary ii-btn-sm" id="btnNewDo">+ สร้างใบส่งของ A4</button>
        </div>
        <div class="ii-table-wrap ii-desktop-only">
          <table class="ii-sheet">
            <thead><tr><th>เลข DO</th><th>วันที่</th><th>ลูกค้า</th><th>PO อ้างอิง</th><th>สถานะ</th><th>พิมพ์</th></tr></thead>
            <tbody>
              ${orders.length ? orders.map(d => `<tr>
                <td><span class="ii-code ii-code-PROJECT">${esc(d.doNumber)}</span></td>
                <td class="tnum" style="padding:7px">${esc(d.issueDate || '-')}</td>
                <td style="padding:7px;font-weight:700">${esc(d.customerName)}</td>
                <td style="padding:7px">${esc(d.refPo || '-')}</td>
                <td><span class="ii-pill-tag">${esc(d.status)}</span></td>
                <td><a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printDoBase}/${encodeURIComponent(d.id)}?copy=BOTH">พิมพ์ต้นฉบับ+สำเนา</a></td>
              </tr>`).join('') : `<tr><td colspan="6" style="text-align:center;padding:28px;color:var(--drd-muted)">ยังไม่มีใบส่งของ กด "+ สร้างใบส่งของ A4" เพื่อเริ่มต้น</td></tr>`}
            </tbody>
          </table>
        </div>
        <div class="ii-m-doc-list">
          ${orders.length ? orders.map(d => `
            <article class="ii-m-doc-card">
              <div class="ii-m-card-top">
                <span class="ii-code ii-code-PROJECT">${esc(d.doNumber)}</span>
                <span class="ii-pill-tag">${esc(d.status)}</span>
              </div>
              <div class="ii-m-card-title">${esc(d.customerName)}</div>
              <div class="ii-m-card-meta-line">วันที่ ${esc(d.issueDate || '-')} · PO ${esc(d.refPo || '-')}</div>
              <div class="ii-m-card-actions">
                <span></span>
                <a class="ii-btn ii-btn-primary ii-btn-sm" target="_blank" href="${CFG.printDoBase}/${encodeURIComponent(d.id)}?copy=BOTH">พิมพ์ต้นฉบับ+สำเนา</a>
              </div>
            </article>`).join('') : `<div class="ii-empty" style="padding:26px">ยังไม่มีใบส่งของ กด "+ สร้างใบส่งของ A4"</div>`}
        </div>`;
    } else if (state.docTab === 'service') {
      const reports = state.data.serviceReports || [];
      body = `
        <div style="display:flex;justify-content:flex-end;margin-bottom:10px">
          <button type="button" class="ii-btn ii-btn-primary ii-btn-sm" id="btnNewSr">+ สร้าง Service Report A4</button>
        </div>
        <div class="ii-table-wrap ii-desktop-only">
          <table class="ii-sheet">
            <thead><tr><th>เลข SR</th><th>ลูกค้า</th><th>เครื่องจักร</th><th>ช่างผู้ให้บริการ</th><th>สถานะ</th><th>พิมพ์</th></tr></thead>
            <tbody>
              ${reports.length ? reports.map(r => `<tr>
                <td><span class="ii-code ii-code-MACHINE_PART">${esc(r.reportNo)}</span></td>
                <td style="padding:7px;font-weight:700">${esc(r.customerName)}</td>
                <td style="padding:7px">${esc(r.machineType || '-')} ${esc(r.machineNo || '')}</td>
                <td style="padding:7px">${esc(r.serviceEngineerName || '-')}</td>
                <td><span class="ii-pill-tag">${esc(r.status)}</span></td>
                <td><a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printSrBase}/${encodeURIComponent(r.id)}">พิมพ์ A4</a></td>
              </tr>`).join('') : `<tr><td colspan="6" style="text-align:center;padding:28px;color:var(--drd-muted)">ยังไม่มี Service Report กด "+ สร้าง Service Report A4" เพื่อเริ่มต้น</td></tr>`}
            </tbody>
          </table>
        </div>
        <div class="ii-m-doc-list">
          ${reports.length ? reports.map(r => `
            <article class="ii-m-doc-card" style="border-left-color:var(--drd-violet)">
              <div class="ii-m-card-top">
                <span class="ii-code ii-code-MACHINE_PART">${esc(r.reportNo)}</span>
                <span class="ii-pill-tag">${esc(r.status)}</span>
              </div>
              <div class="ii-m-card-title">${esc(r.customerName)}</div>
              <div class="ii-m-card-meta-line">${esc(r.machineType || '-')} ${esc(r.machineNo || '')} · ช่าง ${esc(r.serviceEngineerName || '-')}</div>
              <div class="ii-m-card-actions">
                <span></span>
                <a class="ii-btn ii-btn-primary ii-btn-sm" target="_blank" href="${CFG.printSrBase}/${encodeURIComponent(r.id)}">พิมพ์ A4</a>
              </div>
            </article>`).join('') : `<div class="ii-empty" style="padding:26px">ยังไม่มี Service Report กด "+ สร้าง Service Report A4"</div>`}
        </div>`;
    } else {
      const labels = state.data.addressLabels || [];
      body = `
        <div class="ii-cards-2">
          ${labels.map(lbl => `
            <div class="ii-sub-card">
              <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                <span class="ii-pill-tag ${lbl.labelType === 'COMPANY_PROFILE' ? '' : lbl.labelType === 'SENDER' ? 'is-orange' : 'is-sky'}">${esc(lbl.labelType)}</span>
                <a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printAddressBase}/${encodeURIComponent(lbl.id)}">พิมพ์ 80×50</a>
              </div>
              <h3>${esc(lbl.title || lbl.name)}</h3>
              <div style="font-size:12.5px;font-weight:700">${esc(lbl.name)}</div>
              <div style="font-size:12px;color:var(--drd-muted);white-space:pre-line;margin-top:4px">${esc(lbl.addressLines || '')}</div>
              ${lbl.phone ? `<div style="font-size:12px;margin-top:4px">โทร: ${esc(lbl.phone)}</div>` : ''}
            </div>`).join('')}
        </div>`;
    }

    host.innerHTML = `
      <div class="ii-chip-row" style="margin-bottom:14px">
        ${tabs.map(([k, lbl]) => `<button type="button" class="ii-chip ${state.docTab === k ? 'is-active' : ''}" data-dt="${k}">${esc(lbl)}</button>`).join('')}
      </div>
      ${body}`;

    $$('[data-dt]', host).forEach(b => b.addEventListener('click', () => { state.docTab = b.dataset.dt; renderDocuments(host); }));
    const bcForm = $('#bcForm', host);
    if (bcForm) {
      const syncPreview = () => {
        const refVal = ($('#bcRefIn', host)?.value || '').trim() || '35-2505603';
        const dwgVal = ($('#bcDwgIn', host)?.value || '').trim() || 'DWG-001';
        const partVal = ($('#bcPartIn', host)?.value || '').trim() || 'Support Tube';
        const tplVal = ($('#bcTplSel', host)?.value || 'STANDARD').toUpperCase();
        if ($('#bcPvTpl', host)) $('#bcPvTpl', host).textContent = tplVal;
        if ($('#bcPvRef', host)) $('#bcPvRef', host).textContent = refVal;
        if ($('#bcPvDwg', host)) $('#bcPvDwg', host).textContent = dwgVal;
        if ($('#bcPvPart', host)) $('#bcPvPart', host).textContent = partVal;
        if ($('#bcPvCode', host)) $('#bcPvCode', host).textContent = refVal;
        if ($('#bcPvBars', host)) $('#bcPvBars', host).innerHTML = buildPreviewBars(refVal);
      };
      const copiesIn = $('#bcCopiesIn', host);
      const syncPresets = () => {
        const v = Number(copiesIn?.value || 1);
        $$('[data-bc-preset]', host).forEach(p => p.classList.toggle('is-active', Number(p.dataset.bcPreset) === v));
      };
      ['#bcTplSel', '#bcRefIn', '#bcDwgIn', '#bcPartIn'].forEach(sel => {
        const el = $(sel, host);
        if (el) el.addEventListener('input', syncPreview);
      });
      if ($('#bcJobSel', host)) {
        $('#bcJobSel', host).addEventListener('change', (e) => {
          const opt = e.target.selectedOptions[0];
          if (opt && opt.value) {
            if ($('#bcRefIn', host) && opt.dataset.po) $('#bcRefIn', host).value = opt.dataset.po;
            if ($('#bcPartIn', host) && opt.dataset.name) $('#bcPartIn', host).value = opt.dataset.name;
            syncPreview();
          }
        });
      }
      if ($('#bcStepMinus', host)) {
        $('#bcStepMinus', host).addEventListener('click', () => {
          copiesIn.value = Math.max(1, Number(copiesIn.value || 1) - 1);
          syncPresets();
        });
      }
      if ($('#bcStepPlus', host)) {
        $('#bcStepPlus', host).addEventListener('click', () => {
          copiesIn.value = Math.min(50, Number(copiesIn.value || 1) + 1);
          syncPresets();
        });
      }
      $$('[data-bc-preset]', host).forEach(p => p.addEventListener('click', () => {
        copiesIn.value = p.dataset.bcPreset;
        syncPresets();
      }));
      bcForm.addEventListener('submit', (e) => {
        e.preventDefault();
        const params = new URLSearchParams(new FormData(bcForm));
        window.open(`${CFG.printBarcodeUrl}?${params.toString()}`, '_blank');
      });
    }
    if ($('#btnNewDo')) $('#btnNewDo').addEventListener('click', openNewDoModal);
    if ($('#btnNewSr')) $('#btnNewSr').addEventListener('click', openNewSrModal);
  }

  function openNewDoModal() {
    openModal('สร้างใบส่งของ (Delivery Order A4)', `
      <form id="doForm" class="ii-form-grid">
        <div class="ii-form-group"><label>วันที่ออกเอกสาร</label><input type="date" class="ii-input" name="issueDate" value="${todayStr()}"></div>
        <div class="ii-form-group"><label>เลข PO อ้างอิง</label><input class="ii-input" name="refPo" placeholder="เช่น 35-2505603"></div>
        <div class="ii-form-group is-full"><label>ชื่อลูกค้า *</label><input class="ii-input" name="customerName" required></div>
        <div class="ii-form-group is-full"><label>สถานที่ส่งมอบ</label><input class="ii-input" name="placeDelivery"></div>
        <div class="ii-form-group is-full"><label>รายการสินค้า (บรรทัดแรก)</label><input class="ii-input" name="itemDesc" required placeholder="รายละเอียดสินค้า"></div>
        <div class="ii-form-group"><label>จำนวน</label><input type="number" step="0.01" class="ii-input" name="itemQty" value="1"></div>
        <div class="ii-form-group"><label>หน่วย</label><input class="ii-input" name="itemUnit" value="SET"></div>
        <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end;gap:8px">
          <button type="submit" class="ii-btn ii-btn-primary">สร้างและบันทึก DO</button>
        </div>
      </form>`, {
      onOpen: (ov, close) => {
        $('#doForm', ov).addEventListener('submit', async (e) => {
          e.preventDefault();
          const fd = Object.fromEntries(new FormData(e.target).entries());
          try {
            const r = await api('saveDeliveryOrder', {
              issueDate: fd.issueDate,
              refPo: fd.refPo,
              customerName: fd.customerName,
              placeDelivery: fd.placeDelivery,
              status: 'ISSUED',
              copyMode: 'BOTH',
              items: [{ description: fd.itemDesc, qty: Number(fd.itemQty || 1), unit: fd.itemUnit || 'PCS' }],
            });
            state.data.deliveryOrders = r.deliveryOrders;
            close();
            toast(`สร้างใบส่งของ ${r.doNumber} สำเร็จ ✓`);
            refreshChrome();
            renderDocuments($('#viewHost'));
          } catch (err) { toast(err.message, 'error'); }
        });
      }
    });
  }

  function openNewSrModal() {
    openModal('สร้าง Service Report A4', `
      <form id="srForm" class="ii-form-grid">
        <div class="ii-form-group is-full"><label>ชื่อลูกค้า *</label><input class="ii-input" name="customerName" required></div>
        <div class="ii-form-group"><label>ประเภทเครื่องจักร</label><input class="ii-input" name="machineType"></div>
        <div class="ii-form-group"><label>หมายเลขเครื่อง / Serial</label><input class="ii-input" name="machineNo"></div>
        <div class="ii-form-group"><label>ช่างผู้ให้บริการ</label><input class="ii-input" name="serviceEngineerName"></div>
        <div class="ii-form-group"><label>ผู้ติดต่อ</label><input class="ii-input" name="requestedBy"></div>
        <div class="ii-form-group is-full"><label>รายละเอียดการปฏิบัติงาน</label><textarea class="ii-textarea" name="detail" rows="2"></textarea></div>
        <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end;gap:8px">
          <button type="submit" class="ii-btn ii-btn-primary">สร้าง Service Report</button>
        </div>
      </form>`, {
      onOpen: (ov, close) => {
        $('#srForm', ov).addEventListener('submit', async (e) => {
          e.preventDefault();
          const fd = Object.fromEntries(new FormData(e.target).entries());
          try {
            const r = await api('saveServiceReport', {
              customerName: fd.customerName,
              machineType: fd.machineType,
              machineNo: fd.machineNo,
              serviceEngineerName: fd.serviceEngineerName,
              requestedBy: fd.requestedBy,
              machineDetail: fd.detail,
              status: 'DRAFT',
              logs: [{ workDate: todayStr(), description: fd.detail || 'เข้าให้บริการหน้างาน', isComplete: false }],
            });
            state.data.serviceReports = r.serviceReports;
            close();
            toast(`สร้าง Service Report ${r.reportNo} สำเร็จ ✓`);
            refreshChrome();
            renderDocuments($('#viewHost'));
          } catch (err) { toast(err.message, 'error'); }
        });
      }
    });
  }

  // ==========================================================================
  // VIEW 6: CUSTOMERS & ALIAS MERGE
  // ==========================================================================
  function renderCustomers(host) {
    const all = state.data.customers || [];
    const jobCounts = {};
    getProjects().forEach(p => {
      const k = String(p.customerName || '').toUpperCase();
      if (!jobCounts[k]) jobCounts[k] = { cnt: 0, val: 0 };
      jobCounts[k].cnt++;
      jobCounts[k].val += Number(p.budget || 0) || 0;
    });
    const parseAliases = (c) => {
      try {
        return Array.isArray(c.aliases) ? c.aliases : (c.aliasesJson ? JSON.parse(c.aliasesJson || '[]') : []);
      } catch (_) { return []; }
    };
    const q = (state.custSearch || '').trim().toLowerCase();
    const list = all.filter(c => {
      if (!q) return true;
      const aliases = parseAliases(c).join(' ');
      return [c.name, c.shortCode, aliases].join(' ').toLowerCase().includes(q);
    });
    const opts = all.map(c => `<option value="${esc(c.id)}">${esc(c.name)} (${(jobCounts[String(c.name || '').toUpperCase()] || { cnt: 0 }).cnt} งาน)</option>`).join('');

    host.innerHTML = `
      <div class="ii-filter-bar" style="justify-content:space-between">
        <span style="font-weight:700">ทะเบียนลูกค้ามาตรฐาน ${all.length} ราย</span>
        <button type="button" class="ii-btn ii-btn-primary ii-btn-sm" id="btnMergeCust">รวมชื่อลูกค้าซ้ำ (Merge)</button>
      </div>
      <div class="ii-filter-bar" style="margin-bottom:12px">
        <input type="text" class="ii-input" id="custSearchIn" style="flex:1;min-width:200px" placeholder="ค้นหาชื่อลูกค้า, รหัสย่อ หรือ Alias..." value="${esc(state.custSearch || '')}">
      </div>
      ${all.length >= 2 ? `
        <form class="ii-merge-card ii-mobile-only" id="inlineMergeForm">
          <h4><span>รวมชื่อลูกค้าซ้ำเข้าด้วยกัน (Merge)</span><span class="ii-pill-tag is-orange">Alias</span></h4>
          <div class="ii-merge-box is-source">
            <label>ต้นทาง (จะถูกรวมและปิดใช้งาน)</label>
            <select class="ii-select" name="sourceId">${opts}</select>
          </div>
          <div class="ii-merge-arrow">↓ รวมเข้าชื่อมาตรฐาน</div>
          <div class="ii-merge-box is-target">
            <label>ปลายทาง (ชื่อมาตรฐานที่จะคงไว้)</label>
            <select class="ii-select" name="targetId">${opts}</select>
          </div>
          <button type="submit" class="ii-btn ii-btn-primary" style="min-height:44px;width:100%;justify-content:center">ยืนยันรวมชื่อลูกค้า</button>
        </form>` : ''}
      <div class="ii-table-wrap ii-desktop-only">
        <table class="ii-sheet">
          <thead><tr><th>ชื่อลูกค้ามาตรฐาน</th><th>รหัสย่อ</th><th>Alias ที่รวมแล้ว</th><th style="text-align:right">จำนวนงาน</th><th style="text-align:right">มูลค่ารวม</th><th>Template บาร์โค้ด</th></tr></thead>
          <tbody>
            ${list.map(c => {
              const st = jobCounts[String(c.name || '').toUpperCase()] || { cnt: 0, val: 0 };
              const aliases = parseAliases(c);
              return `<tr>
                <td style="padding:7px 9px;font-weight:700">${esc(c.name)}</td>
                <td style="padding:7px">${esc(c.shortCode || '-')}</td>
                <td style="padding:7px;font-size:11.5px;color:var(--drd-muted)">${esc(aliases.join(', ') || '-')}</td>
                <td class="tnum" style="text-align:right;padding:7px">${st.cnt}</td>
                <td class="tnum" style="text-align:right;padding:7px;font-weight:700">฿${fmtMoney(st.val)}</td>
                <td><span class="ii-pill-tag is-muted">${esc(c.labelTemplate || 'STANDARD')}</span></td>
              </tr>`;
            }).join('')}
          </tbody>
        </table>
      </div>
      <div class="ii-m-cust-list">
        ${list.length ? list.map(c => {
          const st = jobCounts[String(c.name || '').toUpperCase()] || { cnt: 0, val: 0 };
          const aliases = parseAliases(c);
          return `<article class="ii-m-cust-card">
            <div class="ii-m-card-top">
              <div class="ii-m-card-badges">
                <strong style="font-size:14px;color:var(--drd-ink)">${esc(c.name)}</strong>
                ${c.shortCode ? `<span class="ii-pill-tag is-muted">${esc(c.shortCode)}</span>` : ''}
              </div>
              <span class="ii-pill-tag">${esc(c.labelTemplate || 'STANDARD')}</span>
            </div>
            <div class="ii-m-card-meta-line tnum"><strong>${st.cnt} งาน</strong> · <strong style="color:var(--drd-green-dark)">฿${fmtMoney(st.val)}</strong></div>
            ${aliases.length ? `<div class="ii-m-alias-row"><span>Alias ที่รวมแล้ว:</span>${aliases.map(a => `<span class="ii-m-alias-chip">${esc(a)}</span>`).join('')}</div>` : ''}
          </article>`;
        }).join('') : `<div class="ii-empty" style="padding:26px">ไม่พบชื่อลูกค้าที่ตรงเงื่อนไข</div>`}
      </div>`;

    let custTimer;
    if ($('#custSearchIn', host)) {
      $('#custSearchIn', host).addEventListener('input', (e) => {
        clearTimeout(custTimer);
        custTimer = setTimeout(() => { state.custSearch = e.target.value; renderCustomers(host); }, 180);
      });
    }
    const inlineMerge = $('#inlineMergeForm', host);
    if (inlineMerge) {
      inlineMerge.addEventListener('submit', async (e) => {
        e.preventDefault();
        const fd = Object.fromEntries(new FormData(inlineMerge).entries());
        if (fd.sourceId === fd.targetId) { toast('กรุณาเลือกลูกค้าต้นทางและปลายทางให้ต่างกัน', 'error'); return; }
        try {
          await api('mergeCustomers', fd);
          state.data = await api('getBootstrapData');
          toast('รวมชื่อลูกค้าสำเร็จ ✓');
          refreshChrome();
          renderCustomers(host);
        } catch (err) { toast(err.message, 'error'); }
      });
    }

    $('#btnMergeCust').addEventListener('click', () => {
      openModal('รวมชื่อลูกค้าซ้ำเข้าด้วยกัน', `
        <form id="mgForm" class="ii-form-grid">
          <div class="ii-form-group is-full"><label>ลูกค้าต้นทาง (ที่จะถูกรวมและปิดใช้งาน)</label><select class="ii-select" name="sourceId">${opts}</select></div>
          <div class="ii-form-group is-full"><label>ลูกค้าปลายทาง (ชื่อมาตรฐานที่จะคงไว้)</label><select class="ii-select" name="targetId">${opts}</select></div>
          <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end">
            <button type="submit" class="ii-btn ii-btn-primary">ยืนยันรวมชื่อลูกค้า</button>
          </div>
        </form>`, {
        narrow: true,
        onOpen: (ov, close) => {
          $('#mgForm', ov).addEventListener('submit', async (e) => {
            e.preventDefault();
            const fd = Object.fromEntries(new FormData(e.target).entries());
            try {
              const r = await api('mergeCustomers', fd);
              state.data.customers = r.customers;
              const fresh = await api('getBootstrapData');
              state.data = fresh;
              close();
              toast('รวมชื่อลูกค้าสำเร็จ ✓');
              refreshChrome();
              renderCustomers(host);
            } catch (err) { toast(err.message, 'error'); }
          });
        }
      });
    });
  }

  // ==========================================================================
  // VIEW 7: SUPPLIERS (CASH / CREDIT)
  // ==========================================================================
  function openSupplierModal(sp) {
    openModal(sp ? 'แก้ไข / ปรับสถานะเครดิตร้านค้า' : 'เพิ่มร้านค้า / ซับคอนแทรกเตอร์', `
      <form id="supForm" class="ii-form-grid">
        ${sp && sp.id ? `<input type="hidden" name="id" value="${esc(sp.id)}">` : ''}
        <div class="ii-form-group is-full"><label>ชื่อร้านค้า *</label><input class="ii-input" name="name" value="${esc(sp ? sp.name : '')}" required></div>
        <div class="ii-form-group is-full"><label>ความเชี่ยวชาญ / ประเภทงาน</label><input class="ii-input" name="specialty" value="${esc(sp ? (sp.specialty || '') : '')}"></div>
        <div class="ii-form-group"><label>เบอร์โทรติดต่อ</label><input class="ii-input" name="phone" value="${esc(sp ? (sp.phone || '') : '')}" placeholder="เช่น 081-xxx-xxxx"></div>
        <div class="ii-form-group"><label>สถานะเครดิต</label>
          <select class="ii-select" name="creditStatus">
            <option value="CASH_NO_CREDIT" ${!sp || sp.creditStatus !== 'CREDIT' ? 'selected' : ''}>เงินสด / ยังไม่ได้เครดิต</option>
            <option value="CREDIT" ${sp && sp.creditStatus === 'CREDIT' ? 'selected' : ''}>มีเครดิต</option>
          </select>
        </div>
        <div class="ii-form-group is-full"><label>จำนวนวันเครดิต</label><input type="number" class="ii-input" name="creditDays" value="${esc(sp ? (sp.creditDays || 0) : 0)}"></div>
        <div class="ii-sheet-actions ii-form-group is-full" style="justify-content:flex-end">
          <button type="submit" class="ii-btn ii-btn-primary">บันทึกข้อมูลร้านค้า</button>
        </div>
      </form>`, {
      narrow: true,
      onOpen: (ov, close) => {
        $('#supForm', ov).addEventListener('submit', async (e) => {
          e.preventDefault();
          try {
            const r = await api('saveSupplier', Object.fromEntries(new FormData(e.target).entries()));
            state.data.suppliers = r.suppliers;
            close();
            toast('บันทึกร้านค้าเรียบร้อย ✓');
            renderSuppliers($('#viewHost'));
          } catch (err) { toast(err.message, 'error'); }
        });
      }
    });
  }

  function renderSuppliers(host) {
    const all = state.data.suppliers || [];
    const cashCount = all.filter(x => x.creditStatus === 'CASH_NO_CREDIT').length;
    const creditCount = all.filter(x => x.creditStatus === 'CREDIT').length;
    const q = (state.supSearch || '').trim().toLowerCase();
    const list = all.filter(s => {
      if (state.supTab !== 'ALL' && s.creditStatus !== state.supTab) return false;
      if (q) {
        const hay = [s.name, s.specialty, s.phone].join(' ').toLowerCase();
        if (!hay.includes(q)) return false;
      }
      return true;
    });
    host.innerHTML = `
      <div class="ii-sup-summary">
        <div class="ii-sup-stat is-cash"><span>เงินสด / ยังไม่เปิดเครดิต</span><strong>${cashCount} ร้าน</strong></div>
        <div class="ii-sup-stat"><span>มีวงเงินเครดิตแล้ว</span><strong>${creditCount} ร้าน</strong></div>
      </div>
      <div class="ii-filter-bar" style="justify-content:space-between">
        <input type="text" class="ii-input" id="supSearchIn" style="flex:1;min-width:200px" placeholder="ค้นหาชื่อร้านค้า, ความเชี่ยวชาญ, เบอร์โทร..." value="${esc(state.supSearch || '')}">
        <button type="button" class="ii-btn ii-btn-primary ii-btn-sm" id="btnAddSup">+ เพิ่มร้านค้า/ซับฯ</button>
      </div>
      <div class="ii-chip-row" style="margin-bottom:12px">
        ${[['ALL', 'ทั้งหมด', all.length], ['CASH_NO_CREDIT', 'เงินสด', cashCount], ['CREDIT', 'มีเครดิต', creditCount]]
          .map(([k, l, c]) => `<button type="button" class="ii-chip ${state.supTab === k ? 'is-active' : ''}" data-st="${k}">${esc(l)} <span class="c-num">${c}</span></button>`).join('')}
      </div>
      <div class="ii-table-wrap ii-desktop-only">
        <table class="ii-sheet">
          <thead><tr><th>ชื่อร้านค้า / ซับคอนแทรกเตอร์</th><th>ความเชี่ยวชาญ / ประเภทงาน</th><th>เครดิต</th><th>เบอร์โทร</th><th>จัดการ</th></tr></thead>
          <tbody>
            ${list.length ? list.map(sp => `<tr>
              <td style="padding:8px 9px;font-weight:700">${esc(sp.name)}</td>
              <td style="padding:8px 9px">${esc(sp.specialty || '-')}</td>
              <td><span class="ii-pill-tag ${sp.creditStatus === 'CREDIT' ? '' : 'is-orange'}">${sp.creditStatus === 'CREDIT' ? `เครดิต ${sp.creditDays || 30} วัน` : 'เงินสด'}</span></td>
              <td style="padding:8px 9px">${esc(sp.phone || '-')}</td>
              <td><button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" data-sup-edit="${esc(sp.id)}">แก้ไข</button></td>
            </tr>`).join('') : `<tr><td colspan="5" style="text-align:center;padding:28px;color:var(--drd-muted)">ไม่มีรายการ</td></tr>`}
          </tbody>
        </table>
      </div>
      <div class="ii-m-sup-list">
        ${list.length ? list.map(sp => {
          const isCredit = sp.creditStatus === 'CREDIT';
          const tel = String(sp.phone || '').replace(/[^\d+]/g, '');
          return `<article class="ii-m-sup-card ${isCredit ? 'is-credit' : 'is-cash'}">
            <div class="ii-m-card-top">
              <strong style="font-size:14px;color:var(--drd-ink)">${esc(sp.name)}</strong>
              <span class="ii-pill-tag ${isCredit ? '' : 'is-orange'}">${isCredit ? `เครดิต ${sp.creditDays || 30} วัน` : 'เงินสด'}</span>
            </div>
            <div class="ii-m-card-meta-line">${esc(sp.specialty || 'ไม่ระบุความเชี่ยวชาญ')}</div>
            <div class="ii-m-card-actions">
              ${tel ? `<a class="ii-m-call-pill" href="tel:${esc(tel)}">📞 ${esc(sp.phone)}</a>` : `<span style="font-size:12px;color:var(--drd-subtle)">ไม่มีเบอร์โทร</span>`}
              <button type="button" class="ii-btn ii-btn-sm" data-sup-edit="${esc(sp.id)}">${isCredit ? 'แก้ไข' : 'แก้ไข / ขอเครดิต'}</button>
            </div>
          </article>`;
        }).join('') : `<div class="ii-empty" style="padding:26px">ไม่พบร้านค้าที่ตรงเงื่อนไข</div>`}
      </div>`;
    let supTimer;
    if ($('#supSearchIn', host)) {
      $('#supSearchIn', host).addEventListener('input', (e) => {
        clearTimeout(supTimer);
        supTimer = setTimeout(() => { state.supSearch = e.target.value; renderSuppliers(host); }, 180);
      });
    }
    $$('[data-st]', host).forEach(b => b.addEventListener('click', () => { state.supTab = b.dataset.st; renderSuppliers(host); }));
    $('#btnAddSup').addEventListener('click', () => openSupplierModal(null));
    $$('[data-sup-edit]', host).forEach(b => b.addEventListener('click', () => {
      const sp = all.find(x => String(x.id) === String(b.dataset.supEdit));
      openSupplierModal(sp || null);
    }));
  }

  // ==========================================================================
  // VIEW 8: EXCEL IMPORTER (Dry-run Preview -> Commit)
  // ==========================================================================
  function renderImport(host) {
    const pv = state.excelPreview;
    const anomalies = pv && Array.isArray(pv.anomalies) ? pv.anomalies : [];
    host.innerHTML = `
      <div class="ii-sub-card" style="margin-bottom:14px">
        <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
          <h3 style="margin:0">1) อัปโหลดไฟล์ Excel (.xlsx) เพื่อวิเคราะห์</h3>
          <span class="ii-pill-tag">ยังไม่เขียน DB</span>
        </div>
        <form id="xlForm" style="display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:10px">
          <input type="file" name="excel_file" accept=".xlsx" class="ii-input" style="flex:1;min-width:200px" required>
          <button type="submit" class="ii-btn ii-btn-primary" style="min-height:44px">วิเคราะห์ไฟล์ (Dry-run)</button>
        </form>
      </div>
      ${pv ? `
        <div class="ii-sub-card">
          <div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap">
            <h3 style="margin:0">2) ผลการวิเคราะห์: ${esc(pv.file || 'Workbook')}</h3>
            <span class="ii-pill-tag is-orange">พบจุดสังเกต ${anomalies.length} รายการ</span>
          </div>
          <div class="ii-imp-kpi-grid">
            <div class="ii-imp-kpi is-green"><span>งานทั้งหมด</span><strong>${pv.summary ? pv.summary.totalJobs : 0}</strong><small>P/M/T รวม</small></div>
            <div class="ii-imp-kpi is-violet"><span>Serial MC.</span><strong>${pv.serialCount || 0}</strong><small>พร้อมอัปเดต</small></div>
            <div class="ii-imp-kpi is-orange"><span>ซับฯ เงินสด</span><strong>${pv.supplierCount || 0}</strong><small>ยังไม่เปิดเครดิต</small></div>
            <div class="ii-imp-kpi is-red"><span>แจ้งเตือน (Anomalies)</span><strong>${anomalies.length}</strong><small>ควรตรวจสอบ</small></div>
          </div>
          ${anomalies.length ? `
            <div class="ii-table-wrap ii-desktop-only" style="max-height:260px;margin-bottom:12px"><table class="ii-sheet"><thead><tr><th>ประเภท</th><th>ชีต</th><th>รหัส</th><th>รายละเอียด</th></tr></thead><tbody>
              ${anomalies.slice(0, 60).map(a => `<tr><td><span class="ii-pill-tag is-amber">${esc(a.type)}</span></td><td>${esc(a.sheet)}</td><td>${esc(a.code || '-')}</td><td>${esc(a.detail)}</td></tr>`).join('')}
            </tbody></table></div>
            <div class="ii-m-anomaly-list" style="margin-bottom:14px">
              ${anomalies.slice(0, 20).map(a => {
                const isErr = String(a.type || '').includes('DUP') || String(a.type || '').includes('ERR');
                return `<article class="ii-m-anomaly-card ${isErr ? 'is-danger' : 'is-warn'}">
                  <div class="ii-m-card-top">
                    <div class="ii-m-card-badges">
                      <span class="ii-pill-tag ${isErr ? 'is-orange' : 'is-amber'}">${esc(a.type)}</span>
                      <span style="font-size:11.5px;color:var(--drd-muted);font-weight:700">${esc(a.sheet || '-')}</span>
                    </div>
                    ${a.code ? `<span class="ii-code ii-code-PROJECT">${esc(a.code)}</span>` : ''}
                  </div>
                  <div class="ii-m-card-meta-line" style="color:var(--drd-ink-2)">${esc(a.detail || '-')}</div>
                </article>`;
              }).join('')}
            </div>` : ''}
          <div style="font-size:11.5px;color:var(--drd-muted);text-align:center;margin-bottom:8px">ข้อมูลจะถูกบันทึกแบบ Idempotent Upsert (ไม่สร้างแถวซ้ำ)</div>
          <button type="button" class="ii-btn ii-btn-green" id="btnCommitXl" style="width:100%;min-height:48px;justify-content:center">✓ ยืนยันนำเข้าข้อมูลลง MySQL จริง</button>
        </div>` : ''}`;

    $('#xlForm', host).addEventListener('submit', async (e) => {
      e.preventDefault();
      const fd = new FormData(e.target);
      fd.append('mode', 'preview');
      try {
        const res = await fetch(CFG.importExcelUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': CFG.csrfToken, 'Accept': 'application/json' }, body: fd });
        const json = await res.json();
        if (!res.ok || json.error) throw new Error(json.error || 'วิเคราะห์ไม่สำเร็จ');
        state.excelPreview = json;
        toast('วิเคราะห์ไฟล์ Excel เรียบร้อย');
        renderImport(host);
      } catch (err) { toast(err.message, 'error'); }
    });

    if ($('#btnCommitXl')) {
      $('#btnCommitXl').addEventListener('click', async () => {
        const fd = new FormData();
        fd.append('mode', 'commit');
        try {
          const res = await fetch(CFG.importExcelUrl, { method: 'POST', headers: { 'X-CSRF-TOKEN': CFG.csrfToken, 'Accept': 'application/json' }, body: fd });
          const json = await res.json();
          if (!res.ok || json.error) throw new Error(json.error || 'นำเข้าไม่สำเร็จ');
          toast('นำเข้าข้อมูลลงฐานข้อมูลสำเร็จ ✓');
          state.excelPreview = null;
          state.data = await api('getBootstrapData');
          refreshChrome();
          renderImport(host);
        } catch (err) { toast(err.message, 'error'); }
      });
    }
  }

  // ==========================================================================
  // VIEW 9: SETTINGS & COMPANY HOLIDAYS
  // ==========================================================================
  function renderSettings(host) {
    const holidays = state.data.holidays || [];
    host.innerHTML = `
      <div class="ii-cards-2">
        <div class="ii-sub-card">
          <h3>วันหยุดบริษัท (ไฮไลต์สีแดงบน Gantt)</h3>
          <form id="holForm" style="display:flex;gap:8px;flex-wrap:wrap;margin:10px 0 12px">
            <input type="date" name="holidayDate" class="ii-input" required>
            <input type="text" name="title" class="ii-input" style="flex:1;min-width:140px" placeholder="ชื่อวันหยุด" required>
            <button type="submit" class="ii-btn ii-btn-primary ii-btn-sm">เพิ่ม</button>
          </form>
          <div style="display:flex;flex-direction:column;gap:6px">
            ${holidays.length ? holidays.map(h => `
              <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:10px;background:var(--drd-surface-soft);border:1px solid var(--drd-border)">
                <span><strong class="tnum">${esc(String(h.holidayDate).slice(0,10))}</strong> · ${esc(h.title)}</span>
                <button type="button" class="ii-btn ii-btn-danger ii-btn-sm" data-h-del="${esc(h.id)}">ลบ</button>
              </div>`).join('') : `<div class="ii-empty" style="padding:18px">ยังไม่มีวันหยุดที่กำหนด</div>`}
          </div>
        </div>
        <div class="ii-sub-card">
          <h3>ข้อมูลบัญชีและการเชื่อมต่อ</h3>
          <div style="display:flex;flex-direction:column;gap:8px;font-size:13px">
            <div><strong>ชื่อแสดงผล:</strong> ${esc(CFG.displayName)}</div>
            <div><strong>อีเมล:</strong> ${esc(CFG.email)}</div>
            <div><strong>บทบาท (Role):</strong> <span class="ii-pill-tag">${esc(CFG.roleLabel)}</span></div>
            <div><strong>สิทธิ์แก้ไข Inline Grid:</strong> ${CFG.canInlineEdit ? 'อนุญาต (ทุก Role ยกเว้น Staff)' : 'อ่านอย่างเดียว'}</div>
          </div>
          <div style="margin-top:16px;display:flex;gap:8px;flex-wrap:wrap">
            <a class="ii-btn" href="${CFG.legacyUrl}">เปิดระบบ /backend เดิม</a>
            <a class="ii-btn" href="${CFG.exportCsvUrl}">สำรองตารางงาน CSV</a>
          </div>
        </div>
      </div>`;

    $('#holForm', host).addEventListener('submit', async (e) => {
      e.preventDefault();
      try {
        const r = await api('saveCompanyHoliday', Object.fromEntries(new FormData(e.target).entries()));
        state.data.holidays = r.holidays;
        toast('เพิ่มวันหยุดบริษัทแล้ว ✓');
        renderSettings(host);
      } catch (err) { toast(err.message, 'error'); }
    });
    $$('[data-h-del]', host).forEach(b => b.addEventListener('click', async () => {
      try {
        const r = await api('deleteCompanyHoliday', { id: b.dataset.hDel });
        state.data.holidays = r.holidays;
        toast('ลบวันหยุดแล้ว');
        renderSettings(host);
      } catch (err) { toast(err.message, 'error'); }
    }));
  }

  // ==========================================================================
  // VIEW 10: MORE HUB (Mobile Profile, Modules, Holidays Preview & Logout)
  // ==========================================================================
  function renderMore(host) {
    const serialCount = (state.data.machineSerials || []).length;
    const custCount = (state.data.customers || []).length;
    const cashSupCount = (state.data.suppliers || []).filter(x => x.creditStatus === 'CASH_NO_CREDIT').length;
    const holidays = (state.data.holidays || []).slice(0, 3);
    const canMoney = CFG.canViewBudget;
    const canSup = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'].includes(CFG.role);
    const canImport = CFG.canImportExcel;

    host.innerHTML = `
      <div class="ii-more-wrap">
        <div class="ii-more-profile">
          <div class="ii-more-profile-top">
            <div class="ii-more-avatar">${esc((CFG.displayName || 'D').slice(0, 1))}</div>
            <div class="ii-more-pmeta">
              <strong>${esc(CFG.displayName || 'ผู้ใช้งาน DRD')}</strong>
              <span>${esc(CFG.email || '-')}</span>
              <span class="ii-more-role-pill">${esc(CFG.roleLabel || CFG.role)} · ${CFG.canInlineEdit ? 'แก้ไขได้ทุกช่อง' : 'อ่านอย่างเดียว'}</span>
            </div>
          </div>
          <a class="ii-more-legacy-btn" href="${CFG.legacyUrl}">
            <span>← กลับไประบบ /backend เดิม</span>
            <span>›</span>
          </a>
        </div>

        ${(canMoney || canImport) ? `
          <div class="ii-more-highlights">
            ${canMoney ? `
              <button type="button" class="ii-more-tile" data-more-go="serials">
                <div class="ii-more-tile-top">
                  <div class="ii-more-tile-ico is-violet">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>
                  </div>
                  <span class="ii-more-tile-stat">${serialCount} เลข</span>
                </div>
                <strong>ทะเบียน Serial เครื่องจักร</strong>
                <span class="ii-more-tile-pill is-violet">จองล่วงหน้า ›</span>
              </button>` : ''}
            ${canImport ? `
              <button type="button" class="ii-more-tile" data-more-go="import">
                <div class="ii-more-tile-top">
                  <div class="ii-more-tile-ico is-orange">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                  </div>
                  <span class="ii-more-tile-stat">Dry-run</span>
                </div>
                <strong>นำเข้า Excel (.xlsx)</strong>
                <span class="ii-more-tile-pill is-orange">อัปโหลด ›</span>
              </button>` : ''}
          </div>` : ''}

        <div class="ii-more-group">
          <div class="ii-more-group-head">โมดูลจัดการข้อมูลหลัก</div>
          ${canMoney ? `
            <button type="button" class="ii-more-row" data-more-go="serials">
              <span class="ii-more-row-ico is-violet">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><line x1="4" y1="9" x2="20" y2="9"/><line x1="4" y1="15" x2="20" y2="15"/><line x1="10" y1="3" x2="8" y2="21"/><line x1="16" y1="3" x2="14" y2="21"/></svg>
              </span>
              <span class="ii-more-row-txt"><strong>ทะเบียน Serial เครื่องจักร</strong><span>ออกเลขและจอง Serial อัตโนมัติ</span></span>
              <span class="ii-pill-tag is-muted">${serialCount}</span>
              <span style="color:var(--drd-subtle)">›</span>
            </button>
            <button type="button" class="ii-more-row" data-more-go="customers">
              <span class="ii-more-row-ico is-green">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
              </span>
              <span class="ii-more-row-txt"><strong>ลูกค้า &amp; รวมชื่อซ้ำ (Alias)</strong><span>รวมชื่อลูกค้าที่สะกดต่างกันใน Excel</span></span>
              <span class="ii-pill-tag is-muted">${custCount}</span>
              <span style="color:var(--drd-subtle)">›</span>
            </button>` : ''}
          ${canSup ? `
            <button type="button" class="ii-more-row" data-more-go="suppliers">
              <span class="ii-more-row-ico is-orange">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>
              </span>
              <span class="ii-more-row-txt"><strong>ซับฯ / ร้านเงินสด</strong><span>จัดการรายชื่อร้านที่ยังไม่ได้เครดิต</span></span>
              <span class="ii-pill-tag is-orange">${cashSupCount} เงินสด</span>
              <span style="color:var(--drd-subtle)">›</span>
            </button>` : ''}
          ${canImport ? `
            <button type="button" class="ii-more-row" data-more-go="import">
              <span class="ii-more-row-ico is-orange">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
              </span>
              <span class="ii-more-row-txt"><strong>นำเข้าไฟล์ Excel (.xlsx)</strong><span>ตรวจสอบ Anomalies แบบ Dry-run ก่อนนำเข้า</span></span>
              <span style="color:var(--drd-subtle)">›</span>
            </button>` : ''}
          <a class="ii-more-row" href="${CFG.exportCsvUrl}">
            <span class="ii-more-row-ico is-green">
              <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
            </span>
            <span class="ii-more-row-txt"><strong>สำรองตารางงาน CSV</strong><span>ส่งออกข้อมูล P/M/T เปิดใน Excel</span></span>
            <span style="color:var(--drd-subtle)">›</span>
          </a>
        </div>

        <div class="ii-sub-card">
          <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
            <h3 style="margin:0;font-size:14px">วันหยุดโรงงานที่ใกล้ถึง</h3>
            <button type="button" class="ii-btn ii-btn-ghost ii-btn-sm" style="color:var(--drd-green);font-weight:800" data-more-go="settings">+ จัดการวันหยุด</button>
          </div>
          <div style="display:flex;flex-direction:column;gap:7px">
            ${holidays.length ? holidays.map(h => `
              <div style="display:flex;justify-content:space-between;align-items:center;padding:9px 12px;border-radius:11px;background:#FFF5F5;border:1px solid #FECACA;font-size:12.5px">
                <span><strong class="tnum" style="color:var(--drd-danger)">${esc(String(h.holidayDate).slice(0,10))}</strong> · ${esc(h.title)}</span>
              </div>`).join('') : `<div class="ii-empty" style="padding:14px;font-size:12px">ยังไม่มีวันหยุดที่กำหนด</div>`}
          </div>
        </div>

        <form method="POST" action="${esc(CFG.logoutUrl || '/backend_II/logout')}" style="margin:0">
          <input type="hidden" name="_token" value="${esc(CFG.csrfToken)}">
          <button type="submit" class="ii-more-logout">ออกจากระบบ</button>
        </form>
      </div>`;

    $$('[data-more-go]', host).forEach(el => {
      el.addEventListener('click', () => switchView(el.dataset.moreGo));
    });
  }

  // ==========================================================================
  // MODALS: CREATE / EDIT JOB, ADJUST TARGET, COMMAND PALETTE (Ctrl+K)
  // ==========================================================================
  function openJobModal(job) {
    const isNew = !job;
    const canEdit = CFG.canInlineEdit;
    const canMoney = CFG.canViewBudget;
    const foremen = getForemenList();

    openModal(isNew ? 'สร้างงานใหม่ (รหัส P/M/T อัตโนมัติ)' : `รายละเอียดงาน ${job.jobCode || ''}`, `
      <form id="jobModalForm" class="ii-form-grid">
        <input type="hidden" name="id" value="${esc(job ? job.id : '')}">
        <div class="ii-form-group"><label>หมวดหมู่งาน</label>
          <select class="ii-select" name="jobCategory" id="jmCat" ${canEdit ? '' : 'disabled'}>
            ${Object.entries(CAT_LABEL).map(([k, l]) => `<option value="${k}" ${(job ? job.jobCategory : 'PROJECT') === k ? 'selected' : ''}>${esc(l)}</option>`).join('')}
          </select>
        </div>
        <div class="ii-form-group"><label>${isNew ? 'รหัสที่จะได้อัตโนมัติ' : 'รหัสงาน'}</label>
          <input class="ii-input" id="jmCode" name="jobCode" value="${esc(job ? (job.jobCode || '') : '')}" placeholder="${isNew ? 'กำลังคำนวณ...' : ''}" ${canEdit ? '' : 'disabled'}>
        </div>
        <div class="ii-form-group is-full"><label>ชื่องาน / โปรเจกต์ *</label>
          <input class="ii-input" name="name" value="${esc(job ? job.name : '')}" required ${canEdit ? '' : 'disabled'}>
        </div>
        <div class="ii-form-group"><label>ลูกค้า *</label>
          <input class="ii-input" name="customerName" value="${esc(job ? job.customerName : '')}" list="custDataList" required ${canEdit ? '' : 'disabled'}>
        </div>
        <div class="ii-form-group"><label>เลข PO</label>
          <input class="ii-input" name="poNumber" value="${esc(job ? (job.poNumber || '') : '')}" ${canEdit ? '' : 'disabled'}>
        </div>
        ${canMoney ? `<div class="ii-form-group"><label>มูลค่างาน (บาท)</label><input class="ii-input tnum" type="number" step="0.01" name="budget" value="${esc(job && job.budget !== null ? job.budget : '')}" ${canEdit ? '' : 'disabled'}></div>` : ''}
        <div class="ii-form-group"><label>โฟร์แมน</label>
          <input class="ii-input" name="foremanName" value="${esc(job ? (job.foremanName || '') : '')}" list="jmForemen" ${canEdit ? '' : 'disabled'}>
        </div>
        <div class="ii-form-group"><label>วันที่ PO</label><input class="ii-input" type="date" name="poDate" value="${esc(job && job.poDate ? String(job.poDate).slice(0,10) : todayStr())}" ${canEdit ? '' : 'disabled'}></div>
        <div class="ii-form-group"><label>กำหนดส่ง *</label><input class="ii-input ${job && computeTiming(job) === 'delayed' ? 'is-overdue-field' : ''}" type="date" name="dueDate" value="${esc(job && job.dueDate ? String(job.dueDate).slice(0,10) : todayStr())}" required ${canEdit ? '' : 'disabled'}></div>
        <div class="ii-form-group"><label>ส่งมอบจริง</label><input class="ii-input" type="date" name="actualDeliveryDate" value="${esc(job && job.actualDeliveryDate ? String(job.actualDeliveryDate).slice(0,10) : '')}" ${canEdit ? '' : 'disabled'}></div>
        <div class="ii-form-group is-full"><label>สถานะงานปัจจุบัน</label>
          <input type="hidden" name="status" id="jmStatusVal" value="${esc(job ? job.status : 'PLANNING')}">
          <div class="ii-status-pills" id="jmStatusPills">
            ${Object.entries(STATUS_LABEL).map(([k, l]) => `<button type="button" class="ii-st-pill ${(job ? job.status : 'PLANNING') === k ? 'is-active' : ''}" data-jm-st="${k}" ${canEdit ? '' : 'disabled'}>${esc(l)}</button>`).join('')}
          </div>
        </div>
        <div class="ii-form-group is-full"><label>หมายเหตุ</label>
          <input class="ii-input" name="excelStatusNote" value="${esc(job ? (job.excelStatusNote || '') : '')}" ${canEdit ? '' : 'disabled'}>
        </div>
        <div class="ii-sheet-actions ii-form-group is-full" style="justify-content:space-between">
          ${!isNew && canMoney ? `<a class="ii-btn ii-btn-sm" target="_blank" href="${CFG.printBarcodeUrl}?projectId=${encodeURIComponent(job.id)}">🖨 บาร์โค้ด 80×50</a>` : '<span></span>'}
          ${canEdit ? `<button type="submit" class="ii-btn ii-btn-primary">${isNew ? 'สร้างงานใหม่' : 'บันทึกการแก้ไข'}</button>` : ''}
        </div>
      </form>
      <datalist id="custDataList">${(state.data.customers || []).map(c => `<option value="${esc(c.name)}">`).join('')}</datalist>
      <datalist id="jmForemen">${foremen.map(f => `<option value="${esc(f)}">`).join('')}</datalist>`, {
      onOpen: (ov, close) => {
        $$('[data-jm-st]', ov).forEach(btn => {
          btn.addEventListener('click', () => {
            if (!canEdit) return;
            $('#jmStatusVal', ov).value = btn.dataset.jmSt;
            $$('[data-jm-st]', ov).forEach(x => x.classList.toggle('is-active', x === btn));
          });
        });
        const updateCodePreview = async () => {
          if (!isNew) return;
          try {
            const cat = $('#jmCat', ov).value;
            const pv = await api('previewNextCode', { kind: cat, refDate: todayStr() });
            if (pv && pv.nextCode) $('#jmCode', ov).value = pv.nextCode;
          } catch (_) {}
        };
        if (isNew) {
          updateCodePreview();
          $('#jmCat', ov).addEventListener('change', updateCodePreview);
        }
        $('#jobModalForm', ov).addEventListener('submit', async (e) => {
          e.preventDefault();
          if (!canEdit) return;
          const fd = Object.fromEntries(new FormData(e.target).entries());
          try {
            let updated;
            if (isNew) {
              updated = await api('createProject', fd);
              toast(`สร้างงาน ${updated.jobCode || updated.name} สำเร็จ ✓`);
            } else {
              updated = await api('inlineUpdateJob', fd);
              toast(`บันทึกการแก้ไข ${updated.jobCode || updated.name} สำเร็จ ✓`);
            }
            replaceProject(updated);
            close();
            refreshChrome();
            renderCurrentView(false);
          } catch (err) { toast(err.message, 'error'); }
        });
      }
    });
  }

  function openAdjustTargetModal() {
    const s = computePortfolioStats();
    openModal('ปรับเป้าหมายส่งมอบ (Target Arc Gauge)', `
      <form id="tgtForm" class="ii-form-grid">
        <div class="ii-form-group is-full">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="radio" name="mode" value="auto" ${state.targetMode === 'auto' ? 'checked' : ''}>
            <span><strong>Auto (แนะนำ):</strong> คำนวณสัดส่วน Completed + Delivered ÷ มูลค่ารวมทั้งหมด (฿${fmtMoney(s.totalValue)})</span>
          </label>
        </div>
        <div class="ii-form-group is-full">
          <label style="display:flex;align-items:center;gap:8px;cursor:pointer">
            <input type="radio" name="mode" value="custom" ${state.targetMode === 'custom' ? 'checked' : ''}>
            <span><strong>กำหนดเป้าหมายเอง (Custom THB):</strong></span>
          </label>
          <input type="number" step="0.01" class="ii-input tnum" id="tgtValInput" name="targetValue" value="${esc(state.customTargetValue || Math.ceil(s.totalValue / 1e6) * 1e6)}" placeholder="เช่น 50000000">
        </div>
        <div class="ii-form-group is-full" style="flex-direction:row;justify-content:flex-end;gap:8px;margin-top:6px">
          <button type="submit" class="ii-btn ii-btn-green">บันทึกเป้าหมาย</button>
        </div>
      </form>`, {
      narrow: true,
      onOpen: (ov, close) => {
        $('#tgtForm', ov).addEventListener('submit', async (e) => {
          e.preventDefault();
          const fd = Object.fromEntries(new FormData(e.target).entries());
          try {
            const res = await fetch(CFG.saveTargetUrl, {
              method: 'POST',
              headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CFG.csrfToken },
              body: JSON.stringify(fd),
            });
            const json = await res.json();
            if (!res.ok || !json.ok) throw new Error(json.message || 'บันทึกเป้าหมายไม่สำเร็จ');
            state.targetMode = json.mode;
            state.customTargetValue = json.targetValue ? Number(json.targetValue) : null;
            close();
            refreshChrome();
            toast(json.mode === 'custom' ? `ตั้งเป้าหมายที่ ${fmtCompactMoney(json.targetValue)} แล้ว ✓` : 'สลับกลับโหมด Auto แล้ว ✓');
          } catch (err) { toast(err.message, 'error'); }
        });
      }
    });
  }

  function openCommandPalette() {
    openModal('ค้นหาด่วน (Ctrl+K)', `
      <input type="text" class="ii-input" id="cmdInput" style="width:100%;font-size:14px;padding:10px 12px" placeholder="พิมพ์รหัสงาน (เช่น P2612001), ชื่อลูกค้า, PO, หรือ Serial...">
      <div class="ii-cmd-list" id="cmdList"></div>`, {
      onOpen: (ov, close) => {
        const input = $('#cmdInput', ov);
        const list = $('#cmdList', ov);
        const render = () => {
          const q = input.value.trim().toLowerCase();
          const matches = getProjects().filter(p => {
            if (!q) return true;
            return [p.jobCode, p.name, p.customerName, p.poNumber, p.foremanName].join(' ').toLowerCase().includes(q);
          }).slice(0, 14);
          list.innerHTML = matches.length ? matches.map(p => `
            <button type="button" class="ii-cmd-item" data-cmd-job="${esc(p.id)}">
              <div style="min-width:0;display:flex;align-items:center;gap:8px">${codeBadge(p)}<span style="font-weight:700;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">${esc(p.name)}</span></div>
              <span style="font-size:11.5px;color:var(--drd-muted);white-space:nowrap">${esc(p.customerName || '-')}</span>
            </button>`).join('') : `<div class="ii-empty" style="padding:18px">ไม่พบผลลัพธ์</div>`;
          $$('[data-cmd-job]', list).forEach(b => b.addEventListener('click', () => {
            const p = getProjects().find(x => x.id === b.dataset.cmdJob);
            close();
            if (p) openJobModal(p);
          }));
        };
        input.addEventListener('input', render);
        render();
        setTimeout(() => input.focus(), 40);
      }
    });
  }

  function openMorphMenu() {
    const menu = $('#mobileMorphMenu');
    const trigger = $('#mobileMenuBtn');
    if (!menu) return;
    if (trigger) {
      const r = trigger.getBoundingClientRect();
      const x = Math.round(r.left + r.width / 2);
      const y = Math.round(r.top + r.height / 2);
      menu.style.setProperty('--hm-x', x + 'px');
      menu.style.setProperty('--hm-y', y + 'px');
      trigger.setAttribute('aria-expanded', 'true');
      const bars = trigger.querySelector('.ii-hamburger');
      if (bars) bars.classList.add('is-open');
    }
    menu.setAttribute('aria-hidden', 'false');
    void menu.offsetWidth;
    menu.classList.add('is-open');
    document.body.classList.add('ii-morph-locked');
  }

  function closeMorphMenu() {
    const menu = $('#mobileMorphMenu');
    const trigger = $('#mobileMenuBtn');
    if (!menu) return;
    menu.classList.remove('is-open');
    menu.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('ii-morph-locked');
    if (trigger) {
      trigger.setAttribute('aria-expanded', 'false');
      const bars = trigger.querySelector('.ii-hamburger');
      if (bars) bars.classList.remove('is-open');
    }
  }

  function playIrisEntrance() {
    const overlay = $('#iiIrisOverlay');
    if (!overlay) return;
    if (REDUCED_MOTION) {
      overlay.classList.add('is-done');
      return;
    }
    document.body.classList.add('is-entering-dash');
    // Hold DRD emblem briefly (~380ms), then open circular iris smoothly toward top-left (~1050ms)
    setTimeout(() => {
      overlay.classList.add('is-opening');
      setTimeout(() => {
        overlay.classList.add('is-done');
        document.body.classList.remove('is-entering-dash');
      }, 1100);
    }, 360);
  }

  // --- Wire global listeners & Bootstrap ---
  async function init() {
    playIrisEntrance();
    $$('#sidebarPanel .ii-nav-btn[data-view]').forEach(btn => {
      btn.addEventListener('click', () => switchView(btn.dataset.view));
    });
    $$('#mobileBottomNav .ii-bn-btn[data-view]').forEach(btn => {
      btn.addEventListener('click', () => switchView(btn.dataset.view));
    });
    if ($('#mobileBackBtn')) $('#mobileBackBtn').addEventListener('click', () => switchView('more'));
    if ($('#mobileBellBtn')) $('#mobileBellBtn').addEventListener('click', () => {
      state.ovTab = 'urgent';
      switchView('overview');
    });
    if ($('#mobileFab')) $('#mobileFab').addEventListener('click', () => {
      if ($('#mobileFab').dataset.fabMode === 'supplier') openSupplierModal(null);
      else openJobModal(null);
    });
    if ($('#btnNewJob')) $('#btnNewJob').addEventListener('click', () => openJobModal(null));
    if ($('#btnAdjustTarget')) $('#btnAdjustTarget').addEventListener('click', openAdjustTargetModal);
    if ($('#cmdSearchBtn')) $('#cmdSearchBtn').addEventListener('click', openCommandPalette);
    if ($('#mobileSearchBtn')) $('#mobileSearchBtn').addEventListener('click', openCommandPalette);
    if ($('#mobileMenuBtn')) {
      $('#mobileMenuBtn').addEventListener('click', () => {
        if (window.matchMedia('(max-width: 980px)').matches) {
          const menu = $('#mobileMorphMenu');
          if (menu && menu.classList.contains('is-open')) closeMorphMenu();
          else openMorphMenu();
        } else {
          $('#sidebarPanel').classList.add('is-open');
          $('#sidebarBackdrop').classList.add('is-open');
        }
      });
    }
    if ($('#morphCloseBtn')) {
      $('#morphCloseBtn').addEventListener('click', closeMorphMenu);
    }
    $$('#morphNav .ii-morph-link[data-view]').forEach(btn => {
      btn.addEventListener('click', () => {
        const target = btn.dataset.view;
        closeMorphMenu();
        switchView(target);
      });
    });
    window.addEventListener('resize', () => {
      if (window.innerWidth > 980) closeMorphMenu();
    });
    if ($('#sidebarBackdrop')) {
      $('#sidebarBackdrop').addEventListener('click', () => {
        $('#sidebarPanel').classList.remove('is-open');
        $('#sidebarBackdrop').classList.remove('is-open');
      });
    }
    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape') closeMorphMenu();
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault();
        openCommandPalette();
      }
    });

    try {
      state.data = await api('getBootstrapData');
      refreshChrome();
      $$('#sidebarPanel .ii-nav-btn[data-view]').forEach(btn => {
        btn.classList.toggle('is-active', btn.dataset.view === state.view);
      });
      moveNavPill();
      window.addEventListener('resize', moveNavPill);
      renderCurrentView(true);
      $('#viewHost').classList.add('is-entering');
    } catch (err) {
      $('#viewHost').innerHTML = `<div class="ii-empty">ไม่สามารถโหลดข้อมูลได้: ${esc(err.message)}<br><br><button class="ii-btn ii-btn-primary" onclick="location.reload()">ลองใหม่</button></div>`;
      toast(err.message, 'error');
    }
  }

  init();
})();
