{{--
  ไฟล์: resources/views/backend/drd/scripts.blade.php
  หน้าที่: สคริปต์ SPA หลักของระบบปฏิบัติการ DRD (/backend/dashboard) ครอบคลุมมุมมอง dashboard, projects (Kanban), tasks (Gantt/List), stock, sales, kpi และ admin
  API Endpoint: POST /backend/api?action=<ชื่อaction> (แนบ X-CSRF-TOKEN จาก meta csrf-token)
  การทำงานหลัก: initializeApp() -> loadApplication() ('getBootstrapData') -> renderNavigation() / renderView() พร้อมจัดการ Modal, Toast และ Global Search
  ถูกเรียกใช้ใน: backend/drd/dashboard.blade.php ผ่าน @push('scripts')
--}}
<script>
  const initialParams = new URLSearchParams(window.location.search);
  const initialView = initialParams.get('view');
  let pendingAutoOpenProject = initialParams.get('open_project') === '1';
  let pendingProjectFromQtId = initialParams.get('from_qt') || '';
  const state = {
    data: null,
    view: ['dashboard','projects','tasks','stock','sales','kpi','admin'].includes(initialView) ? initialView : 'dashboard',
    taskSearch: '',
    taskViewMode: 'gantt',
    projectSearch: '',
    projectViewMode: 'kanban',
    stockSearch: '',
    stockTab: 'ALL',
    stockCategoryFilter: '',
    salesTab: 'quotations',
    salesSearch: '',
    taskListLimit: 30,
    kpiReport: null,
    activeProjectDetailId: null,
    projectAiDraft: null
  };

  document.addEventListener('DOMContentLoaded', initializeApp);

  function initializeApp() {
    var sidebarNav = document.getElementById('drSidebarNav');
    if (sidebarNav) {
      sidebarNav.addEventListener('click', onNavigation);
    }
    document.getElementById('content').addEventListener('click', onContentClick);
    document.getElementById('content').addEventListener('input', onContentInput);
    document.getElementById('content').addEventListener('change', onContentChange);
    document.getElementById('modalRoot').addEventListener('click', onModalClick);
    document.getElementById('modalRoot').addEventListener('input', onModalInput);
    document.getElementById('modalRoot').addEventListener('change', onModalChange);
    initGlobalSearch();
    loadApplication();
  }

  function loadApplication() {
    server('getBootstrapData').then(function(data) {
      state.data = data;
      var uName = document.getElementById('userName');
      var uRole = document.getElementById('userRole');
      var uInit = document.getElementById('userInitial');
      if (uName) uName.textContent = data.user.fullName || data.user.email;
      if (uRole) uRole.textContent = roleLabel(data.user.role);
      if (uInit) uInit.textContent = (data.user.fullName || data.user.email || 'D').charAt(0).toUpperCase();
      renderNavigation(); renderView();
      if (pendingAutoOpenProject && state.view === 'projects' && ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'].includes(data.user.role)) {
        const fromQtId = pendingProjectFromQtId;
        pendingAutoOpenProject = false;
        pendingProjectFromQtId = '';
        if (window.history && window.history.replaceState) {
          window.history.replaceState({}, document.title, '/backend/dashboard?view=projects');
        }
        openProjectModal({ fromQtId: fromQtId });
      } else if (state.activeProjectDetailId) {
        const stillExists = (data.projects || []).some(function(p) { return p.id === state.activeProjectDetailId; });
        if (stillExists) {
          openProjectDetailModal(state.activeProjectDetailId);
        } else {
          state.activeProjectDetailId = null;
        }
      }
    }).catch(showFatalError);
  }

  function server(name, payload) {
    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var csrfToken = csrfMeta ? csrfMeta.getAttribute('content') : '';
    return fetch('/backend/api?action=' + encodeURIComponent(name), {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfToken
      },
      body: payload === undefined ? '{}' : JSON.stringify(payload)
    }).then(function(response) {
      if (response.status === 401 || response.status === 419) {
        window.location.href = '/backend-login';
        throw new Error('เซสชันหมดอายุ กรุณาเข้าสู่ระบบใหม่');
      }
      return response.text().then(function(text) {
        let parsed;
        try {
          parsed = text ? JSON.parse(text) : {};
        } catch (err) {
          throw new Error('เซิร์ฟเวอร์ตอบกลับไม่ใช่ JSON (ตรวจสอบ /backend/api และ error log)');
        }
        if (!response.ok || (parsed && parsed.error)) {
          throw new Error((parsed && parsed.error) || ('HTTP ' + response.status));
        }
        return parsed;
      });
    });
  }

  function allowedViewsForRole(role) {
    const map = {
      ADMIN: ['dashboard', 'projects', 'schedule', 'serials', 'tasks', 'stock', 'documents', 'sales', 'kpi', 'admin'],
      PROGRAMMER: ['dashboard', 'projects', 'schedule', 'serials', 'tasks', 'stock', 'documents', 'sales', 'kpi', 'admin'],
      PROJECT_MANAGER: ['dashboard', 'projects', 'schedule', 'serials', 'tasks', 'stock', 'documents', 'sales', 'kpi'],
      TEAM_LEADER: ['dashboard', 'projects', 'schedule', 'serials', 'tasks', 'documents', 'kpi'],
      STORE: ['dashboard', 'stock', 'serials', 'documents', 'sales'],
      STAFF: ['dashboard', 'tasks']
    };
    return map[role] || ['dashboard', 'tasks'];
  }

  function renderNavigation() {
    const user = state.data.user;
    const allowed = allowedViewsForRole(user.role);
    if (allowed.indexOf(state.view) === -1) state.view = 'dashboard';
    const summary = (state.data.dashboard && state.data.dashboard.summary) || {};
    const salesPending = Number(summary.pendingQuotations || 0) + Number(summary.pendingOrders || 0);
    const lowStock = Number(summary.lowStock || 0);
    var sbLow = document.getElementById('drSidebarLowStockBadge');
    if (sbLow) { sbLow.textContent = lowStock; sbLow.style.display = lowStock > 0 ? '' : 'none'; }
    var sbSales = document.getElementById('drSidebarSalesBadge');
    if (sbSales) { sbSales.textContent = salesPending; sbSales.style.display = salesPending > 0 ? '' : 'none'; }

    const activeNavKey = ['projects', 'schedule', 'serials', 'tasks', 'kpi'].indexOf(state.view) > -1 ? 'projects' : state.view;
    document.querySelectorAll('#drSidebarNav a[data-drd-view]').forEach(function(link) {
      link.classList.toggle('is-active', link.dataset.drdView === activeNavKey);
    });
  }

  function onNavigation(event) {
    const link = event.target.closest('a[data-drd-view]');
    if (!link) return;
    event.preventDefault();
    state.view = link.dataset.drdView;
    if (window.history && window.history.replaceState) {
      var targetUrl = state.view === 'dashboard' ? '/backend/dashboard' : ('/backend/dashboard?view=' + encodeURIComponent(state.view));
      window.history.replaceState({}, '', targetUrl);
    }
    renderNavigation(); renderView();
    var sidebar = document.getElementById('drSidebar');
    var backdrop = document.getElementById('drSidebarBackdrop');
    if (sidebar && backdrop) {
      sidebar.classList.remove('open');
      backdrop.classList.remove('open');
    }
  }

  function renderDrdSubTabs(active) {
    const role = state.data.user.role;
    const allowed = allowedViewsForRole(role);
    const blockedCount = (state.data.dashboard && state.data.dashboard.summary && state.data.dashboard.summary.blockedTasks) || 0;
    const tabs = [
      ['projects', 'ภาพรวมโปรเจกต์'],
      ['schedule', 'ตารางงาน Excel (P/M/T)'],
      ['serials', 'Serial No. เครื่องจักร'],
      ['tasks', 'งานทั้งหมด & Gantt' + (blockedCount ? ' (' + blockedCount + ' ปัญหา)' : '')],
      ['kpi', 'KPI ประสิทธิภาพ']
    ].filter(function(t) { return allowed.indexOf(t[0]) > -1; });
    if (tabs.length <= 1) return '';
    return '<div class="dr-subtabs">' + tabs.map(function(t) {
      return '<button type="button" class="dr-subtab ' + (active === t[0] ? 'is-active' : '') + '" data-action="goto-view" data-target="' + t[0] + '" style="border:0;background:' + (active === t[0] ? '#fff' : 'transparent') + ';cursor:pointer;">' + t[1] + '</button>';
    }).join('') + '</div>';
  }

  function renderView() {
    window.__DRD_CTX__ = {
      state: state,
      server: server,
      toast: toast,
      renderView: renderView,
      renderDrdSubTabs: renderDrdSubTabs,
      openModal: openModal,
      closeModal: closeModal,
      refreshAll: function(silent) {
        return server('getBootstrapData', {}).then(function(data) {
          state.data = data;
          renderNavigation();
          renderView();
        }).catch(function(err) { if (!silent) toast(err.message, 'error'); });
      }
    };
    const titles = {
      dashboard:'ภาพรวมระบบ (Executive & Operations)',
      projects:'ควบคุมโปรเจกต์วิศวกรรม & คลังอะไหล่',
      schedule:'ทะเบียนงานหลัก & Master Schedule (P / M / T)',
      serials:'ทะเบียน Serial Number เครื่องจักร',
      tasks:'ตารางงานวิศวกรรม & Master Gantt Schedule',
      stock:'จัดการสต๊อกอะไหล่และคลังสินค้า',
      documents:'ศูนย์เอกสาร & ป้ายพิมพ์ (Print Center)',
      sales:'ใบเสนอราคา & ออเดอร์หน้าเว็บ',
      kpi:'KPI & การประเมินประสิทธิภาพทีมวิศวกรรม',
      admin:'จัดการผู้ปฏิบัติงาน & สิทธิ์การใช้งาน'
    };
    var pt = document.getElementById('pageTitle');
    if (pt) pt.textContent = titles[state.view] || 'Dashboard';
    const content = document.getElementById('content');
    const renderers = {
      dashboard: renderDashboard,
      projects: renderProjects,
      schedule: function() { return window.DrdScheduleModule ? window.DrdScheduleModule.renderScheduleView() : ''; },
      serials: function() { return window.DrdScheduleModule ? window.DrdScheduleModule.renderSerialsView() : ''; },
      documents: function() { return window.DrdScheduleModule ? window.DrdScheduleModule.renderDocumentsView() : ''; },
      tasks: renderTasks,
      stock: renderStock,
      sales: renderSales,
      kpi: renderKpi,
      admin: renderAdmin
    };
    content.innerHTML = renderers[state.view] ? renderers[state.view]() : '';
    if (state.view === 'dashboard') {
      animateDashboardInfographics();
    } else if (state.view === 'kpi') {
      loadKpi();
    }
  }

  {{-- ส่วนแสดงผลหน้า Dashboard ภาพรวม --}}
  function renderDashboard() {
    const dashboard = state.data.dashboard;
    const s = dashboard.summary;
    const role = state.data.user.role;
    const canCreateProject = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'].includes(role);
    const isLeader = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);
    const canSeeStock = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'].includes(role);
    const canSeeSales = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'].includes(role);
    const projects = state.data.projects || [];
    const tasks = state.data.myTasks || [];
    const quotations = state.data.quotations || [];
    const orders = state.data.purchaseOrders || [];
    const pendingQuotes = quotations.filter(function(q) { return Number(q.status) === 0; });
    const pendingOrders = orders.filter(function(o) { return [0, 1, 2].indexOf(Number(o.status)) > -1; });

    const activeProjects = projects.filter(function(p) { return p.status === 'ACTIVE' || p.status === 'PLANNING'; });
    const ringSource = isLeader && activeProjects.length ? activeProjects : tasks;
    const avgProgress = ringSource.length
      ? Math.round(ringSource.reduce(function(sum, item) { return sum + Number(item.progress || 0); }, 0) / ringSource.length)
      : 0;
    const ringRadius = 46;
    const ringCircumference = 2 * Math.PI * ringRadius;
    const ringOffset = ringCircumference - (avgProgress / 100) * ringCircumference;

    const quickActions = '<div class="quick-bar">' +
      '<a class="button secondary" href="/backend/tracking-sync">ซิงก์ /purchase_history</a>' +
      (canSeeStock ? '<button class="button secondary" data-action="open-stock-transaction">⇄ เบิก / รับเข้าอะไหล่</button>' : '') +
      (canCreateProject ? '<button class="button" data-action="open-project">+ สร้างโครงการ</button>' : '') +
      '</div>';

    const kpiCards = '<div class="dr-kpi-row">' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">คำสั่งซื้อรอดำเนินการ</div><div class="dr-kpi-value" data-count="' + pendingOrders.length + '">0</div><div class="dr-kpi-sub">จากทั้งหมด ' + number(orders.length) + ' รายการ</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">shopping_bag</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">ใบเสนอราคารอตอบกลับ</div><div class="dr-kpi-value" style="color:var(--bronze);" data-count="' + pendingQuotes.length + '">0</div><div class="dr-kpi-sub">รอดำเนินการ / วิศวกรตรวจสอบ</div></div><div class="dr-kpi-icon" style="background:#FFF1E8;color:var(--bronze);"><span class="material-symbols-outlined">request_quote</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">โปรเจกต์วิศวกรรมกำลังผลิต</div><div class="dr-kpi-value" data-count="' + Number(s.projectsActive || 0) + '">0</div><div class="dr-kpi-sub">จากทั้งหมด ' + number(s.projectsTotal) + ' โครงการ</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">precision_manufacturing</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">อะไหล่สต๊อกต่ำกว่าเกณฑ์</div><div class="dr-kpi-value" style="color:' + (s.lowStock ? 'var(--red)' : 'var(--green)') + ';" data-count="' + Number(s.lowStock || 0) + '">0</div><div class="dr-kpi-sub">' + (s.lowStock ? ('ต้องสั่งซื้อเติมด่วน · ใบขอซื้อค้าง ' + number(s.openSparePartOrders || 0) + ' ใบ') : 'สต๊อกอยู่ในเกณฑ์ปกติ') + '</div></div><div class="dr-kpi-icon" style="background:#FFDAD6;color:var(--red);"><span class="material-symbols-outlined">inventory_2</span></div></div>' +
    '</div>';

    const bentoTop = '<div class="drd-bento-top">' +
      '<div class="drd-ring-card">' +
        '<div>' +
          '<h3 style="margin:0 0 6px;font-size:16px;font-weight:800;color:var(--ink);">ความคืบหน้าโปรเจกต์วิศวกรรม</h3>' +
          '<p style="margin:0 0 14px;font-size:13px;color:var(--muted);">' + number(activeProjects.length) + ' โปรเจกต์กำลังดำเนินการ · ' + number(s.myTasksOpen) + ' งานเปิดอยู่ · ' + number(s.overdueTasks) + ' งานเกินกำหนด</p>' +
          '<div class="quick-bar">' +
            '<button type="button" class="button secondary small" data-action="goto-view" data-target="projects">Kanban โปรเจกต์</button>' +
            '<button type="button" class="button secondary small" data-action="goto-view" data-target="tasks">Gantt &amp; งานทั้งหมด</button>' +
            '<button type="button" class="button secondary small" data-action="goto-view" data-target="kpi">KPI ทีมวิศวกรรม</button>' +
          '</div>' +
        '</div>' +
        '<div class="ring-wrap">' +
          '<svg class="ring-svg" viewBox="0 0 112 112" aria-hidden="true">' +
            '<circle class="ring-track" cx="56" cy="56" r="' + ringRadius + '"></circle>' +
            '<circle class="ring-fill" cx="56" cy="56" r="' + ringRadius + '" stroke-dasharray="' + ringCircumference + '" stroke-dashoffset="' + ringCircumference + '" data-dashoffset="' + ringOffset + '"></circle>' +
          '</svg>' +
          '<div class="ring-center"><strong><span data-count="' + avgProgress + '">0</span>%</strong><small>On Track</small></div>' +
        '</div>' +
      '</div>' +
      '<div class="drd-urgent-card">' +
        '<div class="drd-urgent-tag"><span class="material-symbols-outlined" style="font-size:15px;">bolt</span> ต้องดำเนินการด่วน</div>' +
        '<div>' +
          '<div style="font-size:21px;font-weight:800;line-height:1.25;">' + number(pendingQuotes.length) + ' ใบเสนอราคารอการอนุมัติ</div>' +
          '<div style="font-size:12.5px;opacity:.9;margin-top:4px;">ซิงก์สถานะกับ /purchase_history แบบเรียลไทม์</div>' +
        '</div>' +
        '<div style="display:flex;gap:8px;flex-wrap:wrap;">' +
          '<a href="/backend/list_quotation" class="drd-urgent-btn" style="text-decoration:none;">ตรวจสอบใบเสนอราคา <span class="material-symbols-outlined" style="font-size:16px;">arrow_forward</span></a>' +
        '</div>' +
      '</div>' +
    '</div>';

    const salesPanel = canSeeSales
      ? panel('คำสั่งซื้อ &amp; ใบเสนอราคาล่าสุด', renderDashboardSales(dashboard.recentQuotations || [], dashboard.recentOrders || []), '<a href="/backend/list_purchaseorder" class="link-btn">ดูทั้งหมด →</a>')
      : '';

    return '<div class="dash-enter">' +
      '<div class="page-actions"><div><h2>ภาพรวมระบบ (Executive &amp; Operations)</h2><p>สรุปสถานะคำสั่งซื้อ B2B งานวิศวกรรมระบบอัตโนมัติ และคลังอะไหล่ประจำวัน</p></div>' + quickActions + '</div>' +
      kpiCards +
      bentoTop +
      '<div class="grid two-column">' +
        (salesPanel || panel('งานที่เปิดอยู่ / กำลังดำเนินการ', listTasks(isLeader ? (dashboard.openTasks || dashboard.activeTasks) : dashboard.assignedTasks, 'ยังไม่มีงานที่ได้รับมอบหมาย', true), '<span class="status">' + s.myTasksOpen + ' งานเปิด</span>')) +
        (canSeeStock ? panel('อะไหล่สต๊อกต่ำกว่าเกณฑ์', listStock(dashboard.lowStock, 'ไม่มีรายการต่ำกว่า Minimum Stock'), '<button type="button" class="link-btn" data-action="goto-view" data-target="stock">จัดการสต๊อก →</button>') : '') +
        panel(isLeader ? 'งานที่เปิดอยู่ / กำลังดำเนินการ' : 'งานของฉัน', listTasks(isLeader ? (dashboard.openTasks || dashboard.activeTasks) : dashboard.assignedTasks, 'ยังไม่มีงานที่ได้รับมอบหมาย', true), '<span class="status">' + s.myTasksOpen + ' งานเปิด</span>') +
        panel(isLeader ? 'โครงการที่ต้องติดตาม' : 'งานเกินกำหนด', isLeader ? listProjectAssignments(dashboard.projectAssignments) : listTasks(dashboard.overdueTasks, 'ไม่มีงานเกินกำหนด', true), isLeader ? '<button type="button" class="link-btn" data-action="goto-view" data-target="projects">ดูทั้งหมด →</button>' : '<span class="status blocked">' + s.overdueTasks + ' รายการ</span>') +
      '</div>' + renderWorkload(dashboard.workload) +
    '</div>';
  }

  function animateDashboardInfographics() {
    const reduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const counters = document.querySelectorAll('#content [data-count]');
    const rings = document.querySelectorAll('#content [data-dashoffset]');

    if (reduced) {
      counters.forEach(function(el) { el.textContent = number(el.dataset.count); });
      rings.forEach(function(el) { el.style.strokeDashoffset = el.dataset.dashoffset; });
      return;
    }

    const duration = 650;
    const start = performance.now();
    function tick(now) {
      const t = Math.min(1, (now - start) / duration);
      const eased = 1 - Math.pow(1 - t, 3);
      counters.forEach(function(el) {
        const target = Number(el.dataset.count || 0);
        el.textContent = number(Math.round(target * eased));
      });
      if (t < 1) requestAnimationFrame(tick);
    }
    requestAnimationFrame(tick);

    requestAnimationFrame(function() {
      requestAnimationFrame(function() {
        rings.forEach(function(el) { el.style.strokeDashoffset = el.dataset.dashoffset; });
      });
    });
  }

  let activeKpiButton = null;

  function buildKpiPopoverContent(kpiKey) {
    const dashboard = state.data.dashboard;
    const projects = state.data.projects || [];
    const tasks = state.data.myTasks || [];
    const allowed = allowedViewsForRole(state.data.user.role);

    if (kpiKey === 'projects') {
      const list = projects.filter(function(p) { return p.status === 'ACTIVE'; });
      const rows = list.slice(0, 6).map(function(p) {
        return '<div class="kpi-popover-item"><div><div class="kpi-popover-item-title">' + esc(p.name) + '</div><div class="kpi-popover-item-sub">' + esc(p.customerName || '-') + ' · กำหนด ' + formatDate(p.dueDate) + '</div></div><span class="kpi-popover-badge green">' + number(p.progress) + '%</span></div>';
      }).join('') || '<div class="kpi-popover-empty">ไม่มีโครงการที่กำลังดำเนินการ</div>';
      const foot = allowed.indexOf('projects') > -1 ? '<button type="button" class="kpi-popover-link" data-goto="projects">ดูโครงการทั้งหมด →</button>' : '';
      return { title: 'โครงการกำลังดำเนินการ', count: list.length + ' โครงการ', rows: rows, foot: foot };
    }

    if (kpiKey === 'openTasks') {
      const list = tasks.filter(function(t) { return !isFinished(t); });
      const taskLabels = state.data.labels.TASK_STATUS || {};
      const rows = list.slice(0, 6).map(function(t) {
        const badgeCls = t.status === 'BLOCKED' ? 'red' : (t.status === 'WAITING_MATERIAL' || t.status === 'WAITING_APPROVAL' ? 'amber' : '');
        return '<div class="kpi-popover-item"><div><div class="kpi-popover-item-title">' + esc(t.title) + '</div><div class="kpi-popover-item-sub">' + esc(t.projectName || '-') + ' · กำหนด ' + formatDate(t.dueDate) + '</div></div><span class="kpi-popover-badge ' + badgeCls + '">' + esc(taskLabels[t.status] || t.status) + '</span></div>';
      }).join('') || '<div class="kpi-popover-empty">ไม่มีงานค้างในระบบ</div>';
      const foot = allowed.indexOf('tasks') > -1 ? '<button type="button" class="kpi-popover-link" data-goto="tasks">ดูงานทั้งหมด →</button>' : '';
      return { title: 'งานที่ยังไม่เสร็จ', count: list.length + ' งาน', rows: rows, foot: foot };
    }

    if (kpiKey === 'overdue') {
      const list = dashboard.overdueTasks || [];
      const rows = list.slice(0, 6).map(function(t) {
        const d = daysUntilDue(t.dueDate);
        const lateText = d !== null && d < 0 ? 'เกิน ' + Math.abs(d) + ' วัน' : formatDate(t.dueDate);
        return '<div class="kpi-popover-item"><div><div class="kpi-popover-item-title">' + esc(t.title) + '</div><div class="kpi-popover-item-sub">' + esc(t.assigneeName || '-') + ' · ' + esc(t.projectName || '-') + '</div></div><span class="kpi-popover-badge red">' + lateText + '</span></div>';
      }).join('') || '<div class="kpi-popover-empty">ไม่มีงานเกินกำหนด</div>';
      const foot = allowed.indexOf('tasks') > -1 ? '<button type="button" class="kpi-popover-link" data-goto="tasks">จัดการงานทั้งหมด →</button>' : '';
      return { title: 'งานเกินกำหนด', count: (dashboard.summary.overdueTasks || 0) + ' รายการ', rows: rows, foot: foot };
    }

    if (kpiKey === 'lowStock') {
      const list = dashboard.lowStock || [];
      const rows = list.slice(0, 6).map(function(i) {
        return '<div class="kpi-popover-item"><div><div class="kpi-popover-item-title">' + esc(i.name) + '</div><div class="kpi-popover-item-sub">' + esc(i.itemCode || '-') + ' · ขั้นต่ำ ' + number(i.minimumStock) + ' ' + esc(i.unit) + '</div></div><span class="kpi-popover-badge amber">' + number(i.quantityOnHand) + ' ' + esc(i.unit) + '</span></div>';
      }).join('') || '<div class="kpi-popover-empty">ไม่มีรายการต่ำกว่า Minimum Stock</div>';
      const foot = allowed.indexOf('stock') > -1 ? '<button type="button" class="kpi-popover-link" data-goto="stock">ไปหน้า Stock →</button>' : '';
      return { title: 'สต็อกต่ำสุด (ต้องสั่งเพิ่ม)', count: (dashboard.summary.lowStock || 0) + ' รายการ', rows: rows, foot: foot };
    }

    const list = dashboard.blockedTasks || [];
    const rows = list.slice(0, 6).map(function(t) {
      return '<div class="kpi-popover-item"><div><div class="kpi-popover-item-title">' + esc(t.title) + '</div><div class="kpi-popover-item-sub">' + esc(t.blockerSummary || t.projectName || '-') + '</div></div><span class="kpi-popover-badge red">ติดปัญหา</span></div>';
    }).join('') || '<div class="kpi-popover-empty">ไม่มีงานติดปัญหา</div>';
    const foot = allowed.indexOf('tasks') > -1 ? '<button type="button" class="kpi-popover-link" data-goto="tasks">ดูงานทั้งหมด →</button>' : '';
    return { title: 'งานติดปัญหา', count: (dashboard.summary.blockedTasks || 0) + ' รายการ', rows: rows, foot: foot };
  }

  function closeKpiPopover() {
    const pop = document.getElementById('kpiPopover');
    if (pop) {
      pop.classList.remove('is-visible');
    }
    if (activeKpiButton) {
      activeKpiButton.classList.remove('is-open');
      activeKpiButton.setAttribute('aria-expanded', 'false');
      activeKpiButton = null;
    }
  }

  function toggleKpiPopover(buttonEl) {
    if (activeKpiButton === buttonEl) {
      closeKpiPopover();
      return;
    }
    closeKpiPopover();

    let pop = document.getElementById('kpiPopover');
    if (!pop) {
      pop = document.createElement('div');
      pop.id = 'kpiPopover';
      pop.className = 'kpi-popover';
      pop.setAttribute('role', 'dialog');
      document.body.appendChild(pop);
    }

    const data = buildKpiPopoverContent(buttonEl.dataset.kpi);
    pop.innerHTML =
      '<div class="kpi-popover-head"><strong>' + esc(data.title) + '</strong><span>' + esc(data.count) + '</span></div>' +
      '<div class="kpi-popover-list">' + data.rows + '</div>' +
      (data.foot ? '<div class="kpi-popover-foot"><span class="muted">คลิกด้านนอกเพื่อปิด</span>' + data.foot + '</div>' : '') +
      '<div class="kpi-popover-arrow"></div>';

    const gotoBtn = pop.querySelector('[data-goto]');
    if (gotoBtn) {
      gotoBtn.addEventListener('click', function() {
        const targetView = gotoBtn.dataset.goto;
        closeKpiPopover();
        state.view = targetView;
        renderNavigation();
        renderView();
      });
    }

    // Measure and position near the clicked card
    pop.style.left = '0px';
    pop.style.top = '0px';
    const rect = buttonEl.getBoundingClientRect();
    const popWidth = pop.offsetWidth || 340;
    const popHeight = pop.offsetHeight || 220;
    const gap = 12;
    const placeTop = rect.top > popHeight + gap + 16;
    const placement = placeTop ? 'top' : 'bottom';
    pop.setAttribute('data-placement', placement);

    const cardCenterX = rect.left + rect.width / 2;
    const left = Math.max(12, Math.min(window.innerWidth - popWidth - 12, cardCenterX - popWidth / 2));
    const top = placeTop ? (rect.top - popHeight - gap) : (rect.bottom + gap);
    pop.style.left = Math.round(left) + 'px';
    pop.style.top = Math.round(top) + 'px';

    const arrow = pop.querySelector('.kpi-popover-arrow');
    if (arrow) {
      const arrowLeft = Math.max(18, Math.min(popWidth - 30, cardCenterX - left - 6));
      arrow.style.left = Math.round(arrowLeft) + 'px';
    }

    activeKpiButton = buttonEl;
    buttonEl.classList.add('is-open');
    buttonEl.setAttribute('aria-expanded', 'true');

    requestAnimationFrame(function() {
      pop.classList.add('is-visible');
    });
  }

  document.addEventListener('click', function(event) {
    if (!activeKpiButton) return;
    if (event.target.closest('.kpi-popover') || event.target.closest('[data-action="toggle-kpi-popover"]')) return;
    closeKpiPopover();
  });
  document.addEventListener('keydown', function(event) {
    if (event.key === 'Escape' && activeKpiButton) closeKpiPopover();
  });
  window.addEventListener('resize', function() {
    if (activeKpiButton) closeKpiPopover();
  });

  {{-- ส่วนแสดงผลหน้า Projects (Kanban / รายการโปรเจกต์) --}}
  function renderProjects() {
    const role = state.data.user.role;
    const canCreate = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'].includes(role);
    const canAddTask = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);
    const projects = filterProjects(state.data.projects, state.projectSearch);
    const mode = state.projectViewMode || 'table';

    const switcher = '<div class="view-switch">' +
      '<button type="button" class="' + (mode === 'table' ? 'active' : '') + '" data-action="set-project-view" data-mode="table">ตาราง</button>' +
      '<button type="button" class="' + (mode === 'kanban' ? 'active' : '') + '" data-action="set-project-view" data-mode="kanban">Kanban</button>' +
      '</div>';

    let bodyHtml = '';
    if (mode === 'kanban') {
      const cols = [
        ['PLANNING', 'วางแผน'],
        ['ACTIVE', 'กำลังดำเนินการ'],
        ['ON_HOLD', 'พักโครงการ'],
        ['COMPLETED', 'เสร็จสิ้น / ส่งมอบ']
      ];
      bodyHtml = '<div class="kanban-grid">' + cols.map(function(col) {
        const colProjects = projects.filter(function(p) {
          return col[0] === 'COMPLETED' ? (p.status === 'COMPLETED' || p.status === 'DELIVERED') : p.status === col[0];
        });
        return '<div class="kanban-col"><div class="kanban-head"><span>' + col[1] + '</span><span class="tab-pill">' + colProjects.length + '</span></div>' +
          (colProjects.length ? colProjects.map(function(p) {
            return '<div class="kanban-card" data-action="project-detail" data-id="' + esc(p.id) + '">' +
              '<div class="kanban-meta"><span>' + esc(p.customerName || '-') + '</span>' + healthPill(p.health) + '</div>' +
              '<h4>' + esc(p.name) + '</h4>' +
              progressBar(p.progress) +
              (p.isHandedOver && p.handoverToName ? '<div class="pd-handover-pill">🔁 ส่งต่อ: ' + esc(p.handoverToName) + ' (KPI ' + number(p.handoverKpiSplit ?? 70) + '%)</div>' : '') +
              '<div class="kanban-meta"><span>' + esc(p.assigneeUserName || p.projectManagerName || '-') + '</span><span class="' + dueClass(p) + '">' + formatDate(p.dueDate) + '</span></div>' +
            '</div>';
          }).join('') : '<div class="empty">ไม่มีโครงการ</div>') +
        '</div>';
      }).join('') + '</div>';
    } else {
      bodyHtml = '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>โครงการ</th><th>ลูกค้า</th><th>ผู้ดูแล / ผู้รับ / ส่งต่อ</th><th>เริ่ม</th><th>กำหนดส่ง</th><th>วันที่ส่งให้ลูกค้า</th><th>สถานะ</th><th>ความคืบหน้า</th><th>Health</th><th></th></tr></thead><tbody>' +
        (projects.length ? projects.map(function(p) {
          const ownerInfo = '<div><strong>' + esc(p.projectManagerName || '-') + '</strong>' +
            (p.assigneeUserName && p.assigneeUserName !== p.projectManagerName ? '<br><small class="muted">ผู้รับ: ' + esc(p.assigneeUserName) + '</small>' : '') +
            (p.isHandedOver && p.handoverToName ? '<br><span class="pd-handover-pill" style="margin-top:3px;">🔁 ส่งต่อ: ' + esc(p.handoverToName) + '</span>' : '') +
            '</div>';
          return '<tr><td><button type="button" class="link-btn" data-action="project-detail" data-id="' + esc(p.id) + '">' + esc(p.name) + '</button><br><small class="muted">' + esc(p.drawingNo || p.source || '-') + '</small></td><td>' + esc(p.customerName) + '</td><td>' + ownerInfo + '</td><td>' + formatDate(p.startDate) + '</td><td class="' + dueClass(p) + '">' + dueDisplay(p) + '</td><td>' + formatDate(p.deliveryDate) + '</td><td>' + statusPill(p.status) + '</td><td>' + progressBar(p.progress) + '</td><td>' + healthPill(p.health) + '</td><td><div class="row-actions"><button class="button secondary small" data-action="project-detail" data-id="' + esc(p.id) + '">รายละเอียด</button>' + (canCreate ? '<button class="button small" data-action="update-project" data-id="' + esc(p.id) + '">อัปเดต</button>' : '') + '</div></td></tr>';
        }).join('') : emptyRow(10, state.projectSearch ? 'ไม่พบโครงการตามคำค้นหา' : 'ยังไม่มีโครงการ')) +
        '</tbody></table></div></div>';
    }

    return '<div class="page-actions"><div><h2>ควบคุมโปรเจกต์วิศวกรรม &amp; คลังอะไหล่</h2><p>ติดตามสถานะ กำหนดส่ง ความคืบหน้า และอะไหล่ที่เบิกใช้ในแต่ละโครงการ</p></div><div class="quick-bar">' + switcher + (canAddTask ? '<button class="button secondary" data-action="open-task">+ เพิ่ม Task</button>' : '') + (canCreate ? '<button class="button" data-action="open-project">+ สร้างโครงการ</button>' : '') + '</div></div>' +
      renderDrdSubTabs('projects') +
      '<div class="task-toolbar"><input type="search" data-action="search-projects" placeholder="ค้นหาชื่อโครงการ ลูกค้า Drawing หรือผู้ดูแล" value="' + esc(state.projectSearch) + '"><span>พบ ' + number(projects.length) + ' โครงการ</span></div><div class="due-legend"><span class="due-green">เหลือ 15 วันขึ้นไป</span><span class="due-amber">เหลือ 7–14 วัน</span><span class="due-red">เหลือ 1–6 วัน หรือเกินกำหนด</span></div>' + bodyHtml;
  }

  function renderGanttSection(tasks) {
    const active = tasks.filter(function(t) { return !isFinished(t); }).slice(0, 14);
    if (!active.length) {
      return '<div class="panel" style="margin-bottom:16px;"><div class="panel-header"><h3>Master Gantt &amp; Schedule</h3></div><div class="empty">ยังไม่มีงานที่กำลังดำเนินการสำหรับแสดง Gantt</div></div>';
    }
    const dated = active.filter(function(t) { return t.startDate || t.dueDate; });
    const dates = [];
    dated.forEach(function(t) {
      if (t.startDate) dates.push(new Date(String(t.startDate).slice(0,10) + 'T00:00:00').getTime());
      if (t.dueDate) dates.push(new Date(String(t.dueDate).slice(0,10) + 'T00:00:00').getTime());
    });
    const nowMs = Date.now();
    const minMs = dates.length ? Math.min.apply(null, dates) : nowMs;
    const maxMs = dates.length ? Math.max.apply(null, dates) : (nowMs + 14 * 86400000);
    const spanMs = Math.max(7 * 86400000, maxMs - minMs);

    const rowsHtml = active.map(function(t) {
      const sMs = t.startDate ? new Date(String(t.startDate).slice(0,10) + 'T00:00:00').getTime() : minMs;
      const eMs = t.dueDate ? new Date(String(t.dueDate).slice(0,10) + 'T00:00:00').getTime() : (sMs + 5 * 86400000);
      const leftPct = Math.max(0, Math.min(88, ((sMs - minMs) / spanMs) * 100));
      const widthPct = Math.max(10, Math.min(100 - leftPct, ((Math.max(eMs - sMs, 2 * 86400000)) / spanMs) * 100));
      const barColor = t.status === 'BLOCKED' ? '#BA1A1A' : (['WAITING_MATERIAL', 'WAITING_APPROVAL', 'REWORK'].indexOf(t.status) > -1 ? '#E8611A' : '#005F2E');
      return '<div class="gantt-row">' +
        '<div class="gantt-cell-title"><strong>' + esc(t.title) + '</strong> <small class="muted">· ' + esc(t.projectName || '') + '</small></div>' +
        '<div class="gantt-cell-pct">' + number(t.progress) + '%</div>' +
        '<div class="gantt-track"><div class="gantt-bar" style="left:' + leftPct.toFixed(1) + '%;width:' + widthPct.toFixed(1) + '%;background:' + barColor + ';">' + esc((state.data.labels.TASK_STATUS && state.data.labels.TASK_STATUS[t.status]) || t.status) + '</div></div>' +
      '</div>';
    }).join('');

    return '<div class="panel" style="margin-bottom:16px;">' +
      '<div class="panel-header"><h3>Master Gantt &amp; Schedule</h3><small>เขียว: ตามแผน · ส้ม: รอวัสดุ/อนุมัติ · แดง: ติดปัญหา (Blocked)</small></div>' +
      '<div class="gantt-wrap"><div class="gantt-grid">' +
        '<div class="gantt-row is-head"><div class="gantt-cell-title">งาน / โครงการ</div><div class="gantt-cell-pct">คืบหน้า</div><div style="padding:8px 14px;">ไทม์ไลน์ตามแผน (' + formatDate(new Date(minMs).toISOString()) + ' – ' + formatDate(new Date(minMs + spanMs).toISOString()) + ')</div></div>' +
        rowsHtml +
      '</div></div></div>';
  }

  {{-- ส่วนแสดงผลหน้า Tasks (Gantt Chart / รายการงาน) --}}
  function renderTasks() {
    const filteredTasks = filterTasks(state.data.myTasks, state.taskSearch);
    const visibleTasks = filteredTasks.slice(0, state.taskListLimit);
    const hasMore = visibleTasks.length < filteredTasks.length;
    const blockers = (state.data.dashboard && state.data.dashboard.blockedTasks) || [];
    const role = state.data.user.role;
    const canAddTask = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);

    const blockerPanel = '<div class="panel"><div class="panel-header"><h3>ปัญหา &amp; Blocker เร่งด่วน</h3><span class="dr-pill dr-pill-danger">' + blockers.length + ' รายการ</span></div><div class="panel-body">' +
      (blockers.length ? blockers.map(function(b) {
        return '<div class="list-row"><span class="list-badge badge-red"></span><div style="flex:1;"><strong>' + esc(b.title) + '</strong><p>' + esc(b.projectName || '-') + ' · ' + esc(b.blockerSummary || 'รอระบุสาเหตุ') + '</p></div><button class="button small" data-action="update-task" data-id="' + esc(b.id) + '">แก้ไข</button></div>';
      }).join('') : '<div class="empty">ไม่มีงานติดปัญหาในขณะนี้</div>') +
      '</div></div>';

    return '<div class="page-actions"><div><h2>ตารางงานวิศวกรรม &amp; Master Gantt Schedule</h2><p>ติดตามความคืบหน้า 10 สถานะงาน ลำดับงาน และปัญหาหน้างาน (Blockers)</p></div><div class="quick-bar">' + (canAddTask ? '<button class="button" data-action="open-task">+ มอบหมายงานใหม่</button>' : '') + '<button class="button secondary" data-action="refresh">↻ รีเฟรช</button></div></div>' +
      renderDrdSubTabs('tasks') +
      '<div class="task-toolbar"><input type="search" data-action="search-tasks" placeholder="ค้นหาชื่องาน โครงการ ผู้รับผิดชอบ หรือ Phase" value="' + esc(state.taskSearch) + '"><span>พบ ' + number(filteredTasks.length) + ' งาน · แสดง ' + number(visibleTasks.length) + ' งาน</span></div>' +
      renderGanttSection(filteredTasks) +
      '<div class="grid two-column">' +
        '<div class="panel"><div class="panel-header"><h3>รายการงานทั้งหมด (Tasks &amp; Subtasks)</h3><small>เรียงตามกำหนดส่ง</small></div><div class="table-wrap"><table class="data-table"><thead><tr><th>งาน</th><th>โครงการ</th><th>ผู้รับผิดชอบ</th><th>กำหนดส่ง</th><th>สถานะ</th><th>คืบหน้า</th><th></th></tr></thead><tbody>' +
        (visibleTasks.length ? visibleTasks.map(function(task) { return '<tr><td><strong>' + esc(task.title) + '</strong><br><small class="muted">' + esc(task.phase || '-') + '</small></td><td>' + esc(task.projectName) + '</td><td>' + esc(task.assigneeName || '-') + '</td><td class="' + dueClass(task) + '">' + dueDisplay(task) + '</td><td>' + statusPill(task.status) + '</td><td>' + progressBar(task.progress) + '</td><td><button class="button small" data-action="update-task" data-id="' + esc(task.id) + '">อัปเดต</button></td></tr>'; }).join('') : emptyRow(7, state.taskSearch ? 'ไม่พบงานตามคำค้นหา' : 'ยังไม่มีงานที่ได้รับมอบหมาย')) +
        '</tbody></table></div>' + (hasMore ? '<div class="load-more"><button class="button secondary" data-action="load-more-tasks">โหลดเพิ่มอีก 30 งาน</button></div>' : '') + '</div>' +
        blockerPanel +
      '</div>';
  }

  {{-- ส่วนแสดงผลหน้าคลังสต๊อก อะไหล่ สูตร BOM และใบสั่งซื้ออะไหล่ --}}
  function renderStock() {
    const canManage = ['ADMIN','PROGRAMMER','STORE','PROJECT_MANAGER'].includes(state.data.user.role);
    const allItems = state.data.stockItems || [];
    const bomItems = state.data.bomItems || [];
    const spoList = state.data.sparePartOrders || [];
    const openSpoCount = spoList.filter(function(o) { return ['RECEIVED', 'CANCELLED'].indexOf(o.status) === -1; }).length;
    const tab = state.stockTab || 'ALL';
    const webProducts = state.data.webProducts || [];
    const webSolutions = state.data.webSolutions || [];

    const countByGroup = function(grp) { return allItems.filter(function(i) { return (i.itemGroup || 'SPARE_PART') === grp; }).length; };
    const lowCount = allItems.filter(function(i) { return Number(i.quantityOnHand) <= Number(i.minimumStock); }).length;

    const tabs = [
      ['ALL', 'ทั้งหมด', allItems.length],
      ['FINISHED_PRODUCT', 'สินค้าสำเร็จรูป / เครื่องจักร', countByGroup('FINISHED_PRODUCT')],
      ['SPARE_PART', 'อะไหล่ / ชิ้นส่วนโรงงาน', countByGroup('SPARE_PART')],
      ['RAW_MATERIAL', 'วัตถุดิบ', countByGroup('RAW_MATERIAL')],
      ['CONSUMABLE', 'วัสดุสิ้นเปลือง', countByGroup('CONSUMABLE')],
      ['LOW', '⚠️ ใกล้หมด', lowCount],
      ['BOM', '🔧 สูตรอะไหล่ (BOM)', bomItems.length],
      ['PROCUREMENT', '🛒 ใบขอซื้อ/เติมอะไหล่ (PO)', openSpoCount],
      ['SUPPLIERS', '🏪 ซับฯ & ร้านค้า (เครดิต/เงินสด)', (state.data.suppliers || []).length],
      ['WEB_CATALOG', '🌐 สินค้าหน้าเว็บหลัก', webProducts.length + webSolutions.length]
    ];

    const tabBar = '<div class="tab-bar">' + tabs.map(function(t) {
      return '<button type="button" class="tab-btn ' + (tab === t[0] ? 'active' : '') + '" data-action="set-stock-tab" data-tab="' + t[0] + '">' + t[1] + '<span class="tab-pill">' + number(t[2]) + '</span></button>';
    }).join('') + '</div>';

    if (tab === 'SUPPLIERS' && window.DrdScheduleModule) {
      return window.DrdScheduleModule.renderSuppliersTab(canManage, tabBar);
    }

    if (tab === 'BOM') {
      return renderStockBomTab(canManage, tabBar, bomItems, webSolutions, webProducts);
    }
    if (tab === 'PROCUREMENT') {
      return renderStockProcurementTab(canManage, tabBar, spoList, lowCount);
    }

    if (tab === 'WEB_CATALOG') {
      const q = String(state.stockSearch || '').trim().toLocaleLowerCase();
      const linkedProdIds = {};
      const linkedSolIds = {};
      allItems.forEach(function(i) {
        if (i.webProductId) linkedProdIds[i.webProductId] = i;
        if (i.webSolutionId) linkedSolIds[i.webSolutionId] = i;
      });
      const fProds = webProducts.filter(function(p) { return !q || [p.name, p.model_name, p.categoryName, p.brandName].join(' ').toLocaleLowerCase().indexOf(q) > -1; });
      const fSols = webSolutions.filter(function(s) { return !q || [s.name, s.about].join(' ').toLocaleLowerCase().indexOf(q) > -1; });

      return '<div class="page-actions"><div><h2>Stock สินค้า &amp; อะไหล่ (แยกหมวดหมู่)</h2><p>ดูรายการสินค้าและเครื่องจักรจากหน้าเว็บหลัก เชื่อมเข้าคลัง และกำหนดสูตรอะไหล่ BOM</p></div><div class="quick-bar">' + (canManage ? '<button class="button secondary" data-action="open-stock-transaction">⇄ เบิก/รับเข้า</button><button class="button" data-action="open-stock-item">+ เพิ่มอะไหล่/สินค้า</button>' : '') + '</div></div>' +
        tabBar +
        '<div class="task-toolbar"><input type="search" data-action="search-stock" placeholder="ค้นหาชื่อสินค้า รุ่น แบรนด์ หรือเครื่องจักรหน้าเว็บ" value="' + esc(state.stockSearch) + '"><span>สินค้า ' + number(fProds.length) + ' รายการ · เครื่องจักร/โซลูชัน ' + number(fSols.length) + ' รายการ</span></div>' +
        '<div class="panel" style="margin-bottom:16px"><div class="panel-header"><h3>สินค้าพร้อมขายจากหน้าเว็บหลัก (Products)</h3><a href="/products" target="_blank" class="link-btn">เปิดดูหน้าเว็บ ↗</a></div><div class="table-wrap"><table class="data-table"><thead><tr><th>ID</th><th>สินค้า / รุ่น</th><th>หมวดหมู่ / แบรนด์</th><th>ราคาขาย (฿)</th><th>สต็อกหน้าเว็บ</th><th>สถานะเชื่อม ERP / BOM</th></tr></thead><tbody>' +
        (fProds.length ? fProds.map(function(p) {
          const linked = linkedProdIds[p.id];
          return '<tr><td>#' + p.id + '</td><td><strong>' + esc(p.name) + '</strong><br><small class="muted">' + esc(p.model_name || '-') + '</small></td><td>' + esc(p.categoryName || '-') + '<br><small class="muted">' + esc(p.brandName || '-') + '</small></td><td>' + number(p.sale_price) + '</td><td>' + number(p.amount_units) + ' ชิ้น</td><td><div class="row-actions">' +
            (linked ? '<span class="status completed">เชื่อมแล้ว (' + esc(linked.itemCode) + ')</span>' : (canManage ? '<button class="button small" data-action="sync-web-stock" data-type="PRODUCT" data-id="' + p.id + '">+ เชื่อมเข้า Stock</button>' : '<span class="muted">ยังไม่เชื่อม</span>')) +
            (canManage ? '<button class="button secondary small" data-action="open-bom-item" data-target="PRODUCT:' + p.id + '">🔧 BOM</button>' : '') +
          '</div></td></tr>';
        }).join('') : emptyRow(6, 'ไม่พบสินค้าหน้าเว็บ')) +
        '</tbody></table></div></div>' +
        '<div class="panel"><div class="panel-header"><h3>เครื่องจักร &amp; โซลูชันหน้าเว็บหลัก (Solutions)</h3><a href="/solutions" target="_blank" class="link-btn">เปิดดูหน้าเว็บ ↗</a></div><div class="table-wrap"><table class="data-table"><thead><tr><th>ID</th><th>ชื่อเครื่องจักร / โซลูชัน</th><th>ราคาอ้างอิง</th><th>สถานะเชื่อม ERP / BOM</th></tr></thead><tbody>' +
        (fSols.length ? fSols.map(function(s) {
          const linked = linkedSolIds[s.id];
          return '<tr><td>#' + s.id + '</td><td><strong>' + esc(s.name) + '</strong><br><small class="muted">' + esc(s.about || '-') + '</small></td><td>' + esc(s.price || '-') + '</td><td><div class="row-actions">' +
            (linked ? '<span class="status completed">เชื่อมแล้ว (' + esc(linked.itemCode) + ')</span>' : (canManage ? '<button class="button small" data-action="sync-web-stock" data-type="SOLUTION" data-id="' + s.id + '">+ เชื่อมเข้า Stock</button>' : '<span class="muted">ยังไม่เชื่อม</span>')) +
            (canManage ? '<button class="button secondary small" data-action="open-bom-item" data-target="SOLUTION:' + s.id + '">🔧 BOM</button>' : '') +
          '</div></td></tr>';
        }).join('') : emptyRow(4, 'ไม่พบเครื่องจักรหน้าเว็บ')) +
        '</tbody></table></div></div>';
    }

    let items = filterStockItems(allItems, state.stockSearch);
    if (tab === 'LOW') {
      items = items.filter(function(i) { return Number(i.quantityOnHand) <= Number(i.minimumStock); });
    } else if (tab !== 'ALL') {
      items = items.filter(function(i) { return (i.itemGroup || 'SPARE_PART') === tab; });
    }
    const categories = Array.from(new Set(items.map(function(i) { return i.category; }).filter(Boolean))).sort();
    if (state.stockCategoryFilter && categories.indexOf(state.stockCategoryFilter) === -1) {
      state.stockCategoryFilter = '';
    }
    if (state.stockCategoryFilter) {
      items = items.filter(function(i) { return i.category === state.stockCategoryFilter; });
    }
    const catSelect = '<select data-action="filter-stock-category" style="border:1px solid #cbd9df;border-radius:7px;padding:9px 12px;background:#fff"><option value="">-- ทุกหมวดหมู่ย่อย --</option>' +
      categories.map(function(c) { return '<option value="' + esc(c) + '" ' + (state.stockCategoryFilter === c ? 'selected' : '') + '>' + esc(c) + '</option>'; }).join('') + '</select>';

    const lowItemsCount = allItems.filter(function(i) { return Number(i.quantityOnHand) <= Number(i.minimumStock); }).length;
    const nearItemsCount = allItems.filter(function(i) { return Number(i.quantityOnHand) > Number(i.minimumStock) && Number(i.quantityOnHand) <= Number(i.minimumStock) * 1.5; }).length;
    const txCount = (state.data.stockTransactions || []).length;
    const stockKpiStrip = '<div class="dr-kpi-row">' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">รายการอะไหล่ทั้งหมด</div><div class="dr-kpi-value">' + number(allItems.length) + ' SKU</div><div class="dr-kpi-sub">คลังอะไหล่ &amp; สินค้าโรงงาน</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">inventory_2</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">ต่ำกว่าขั้นต่ำ (วิกฤต)</div><div class="dr-kpi-value" style="color:var(--red);">' + number(lowItemsCount) + ' รายการ</div><div class="dr-kpi-sub">ต้องสั่งซื้อด่วน</div></div><div class="dr-kpi-icon" style="background:#FFDAD6;color:var(--red);"><span class="material-symbols-outlined">warning</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">ใบขอซื้ออะไหล่ค้างรับ</div><div class="dr-kpi-value" style="color:var(--bronze);">' + number(openSpoCount) + ' ใบ</div><div class="dr-kpi-sub">รอสั่งซื้อ / รอรับเข้าคลัง</div></div><div class="dr-kpi-icon" style="background:#FFF1E8;color:var(--bronze);"><span class="material-symbols-outlined">shopping_cart</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">ประวัติรับเข้า-เบิกออก</div><div class="dr-kpi-value">' + number(txCount) + ' รายการ</div><div class="dr-kpi-sub">ใกล้จุดสั่งซื้อ ' + number(nearItemsCount) + ' SKU</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">swap_horiz</span></div></div>' +
    '</div>';

    return '<div class="page-actions"><div><h2>จัดการสต๊อกอะไหล่และคลังสินค้า</h2><p>ติดตามยอดคงเหลือ ยอดจองโครงการ จุดสั่งซื้อขั้นต่ำ และใบขอสั่งซื้ออะไหล่เติมคลัง</p></div><div class="quick-bar">' +
      (canManage ? '<button class="button orange" data-action="generate-low-stock-po">⚡ สร้าง PO เติมสต๊อกต่ำ</button> <button class="button secondary" data-action="open-stock-transaction">⇄ บันทึกรับเข้า / เบิกออก</button> <button class="button" data-action="open-stock-item">+ เพิ่มรายการอะไหล่ใหม่</button>' : '') +
      '</div></div>' +
      stockKpiStrip +
      tabBar +
      '<div class="task-toolbar"><div style="display:flex;gap:8px;flex-wrap:wrap;flex:1"><input type="search" data-action="search-stock" placeholder="ค้นหารหัส SKU, ชื่ออะไหล่, หมวดหมู่ หรือตำแหน่งจัดเก็บ..." value="' + esc(state.stockSearch) + '">' + catSelect + '</div><span>พบ ' + number(items.length) + ' รายการ</span></div>' +
      '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>รหัส SKU</th><th>กลุ่ม / หมวดหมู่</th><th>ชื่ออะไหล่ &amp; Spec</th><th>ตำแหน่ง / ซัพพลายเออร์</th><th>คงเหลือ / จอง / Min</th><th>สถานะ</th>' + (canManage ? '<th>ปรับยอดด่วน</th>' : '') + '</tr></thead><tbody>' +
      (items.length ? items.map(function(item) {
        const qty = Number(item.quantityOnHand);
        const reserved = Number(item.reservedQuantity || 0);
        const avail = Math.max(0, qty - reserved);
        const min = Math.max(1, Number(item.minimumStock));
        const low = qty <= Number(item.minimumStock);
        const pct = Math.min(100, Math.round((qty / Math.max(min * 2, qty, 1)) * 100));
        const grpLabel = (state.data.labels.STOCK_GROUPS && state.data.labels.STOCK_GROUPS[item.itemGroup]) || item.itemGroup || 'อะไหล่';
        return '<tr><td><code class="dr-code" style="font-weight:700;color:var(--green);">' + esc(item.itemCode) + '</code></td><td><span class="status">' + esc(grpLabel) + '</span><br><small class="muted">' + esc(item.category || '-') + '</small></td><td><strong>' + esc(item.name) + '</strong><br><small class="muted">' + esc([item.brand, item.model].filter(Boolean).join(' · ') || '-') + '</small></td><td><span class="font-mono-code">' + esc(item.location || '-') + '</span><br><small class="muted">' + esc(item.defaultSupplier || 'ยังไม่ระบุซัพพลายเออร์') + '</small></td><td><strong>' + number(qty) + '</strong> ' + esc(item.unit) + ' <small class="muted">(จอง ' + number(reserved) + ' · พร้อมใช้ ' + number(avail) + ' · Min ' + number(item.minimumStock) + ')</small><div class="progress" style="margin-top:4px;"><span style="width:' + pct + '%;background:' + (low ? 'var(--red)' : 'var(--green)') + ';"></span></div></td><td>' + (low ? '<span class="status blocked">ต่ำกว่าขั้นต่ำ</span>' : '<span class="status completed">ปกติ</span>') + '</td>' +
          (canManage ? '<td><div class="row-actions"><button class="button small" data-action="quick-stock-tx" data-type="RECEIVE" data-id="' + esc(item.id) + '">+ รับ</button><button class="button secondary small" data-action="quick-stock-tx" data-type="ISSUE_PROJECT" data-id="' + esc(item.id) + '">- เบิก</button><button class="button outline small" data-action="edit-stock-item" data-id="' + esc(item.id) + '">แก้ไข</button></div></td>' : '') + '</tr>';
      }).join('') : emptyRow(canManage ? 7 : 6, state.stockSearch ? 'ไม่พบรายการตามคำค้นหา' : 'ยังไม่มีรายการในหมวดหมู่นี้')) +
      '</tbody></table></div></div>' + renderStockHistory();
  }

  function bomTargetLabel(targetType, targetId) {
    const tType = String(targetType || '').toUpperCase();
    const tId = Number(targetId || 0);
    if (tType === 'SOLUTION') {
      const s = (state.data.webSolutions || []).find(function(x) { return Number(x.id) === tId; });
      return 'เครื่องจักร/โซลูชัน: ' + (s ? s.name : ('#' + tId));
    }
    if (tType === 'PRODUCT') {
      const p = (state.data.webProducts || []).find(function(x) { return Number(x.id) === tId; });
      return 'สินค้า: ' + (p ? p.name : ('#' + tId));
    }
    return '-';
  }

  function renderStockBomTab(canManage, tabBar, bomItems, webSolutions, webProducts) {
    const q = String(state.stockSearch || '').trim().toLocaleLowerCase();
    const filtered = bomItems.filter(function(b) {
      const targetName = bomTargetLabel(b.targetType, b.targetId);
      return !q || [targetName, b.itemCode, b.stockItemName, b.note].join(' ').toLocaleLowerCase().indexOf(q) > -1;
    });
    return '<div class="page-actions"><div><h2>สูตรการใช้อะไหล่ต่อเครื่องจักร / สินค้า (BOM)</h2><p>กำหนดรายการอะไหล่ต่อ 1 หน่วยผลิต เพื่อใช้จองและหักสต๊อกอัตโนมัติเมื่อสร้างหรือเปิดโครงการผลิต</p></div><div class="quick-bar">' +
      (canManage ? '<button class="button" data-action="open-bom-item">+ กำหนดสูตรอะไหล่ (BOM)</button>' : '') +
      '</div></div>' +
      tabBar +
      '<div class="task-toolbar"><input type="search" data-action="search-stock" placeholder="ค้นหาชื่อเครื่องจักร สินค้า หรือรหัสอะไหล่ใน BOM..." value="' + esc(state.stockSearch) + '"><span>พบ ' + number(filtered.length) + ' รายการสูตร BOM</span></div>' +
      '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>เครื่องจักร / สินค้าที่ผลิต</th><th>อะไหล่ในสูตร</th><th>ใช้ต่อ 1 หน่วย</th><th>สต๊อกพร้อมใช้ / คงเหลือ</th><th>หมายเหตุ</th>' + (canManage ? '<th>จัดการ</th>' : '') + '</tr></thead><tbody>' +
      (filtered.length ? filtered.map(function(b) {
        const avail = Math.max(0, Number(b.quantityOnHand || 0) - Number(b.reservedQuantity || 0));
        return '<tr><td><strong>' + esc(bomTargetLabel(b.targetType, b.targetId)) + '</strong></td><td><code class="dr-code">' + esc(b.itemCode || '-') + '</code> <strong>' + esc(b.stockItemName || '-') + '</strong></td><td><strong>' + number(b.qtyPerUnit) + '</strong> ' + esc(b.stockUnit || 'ชิ้น') + '</td><td>' + number(avail) + ' / ' + number(b.quantityOnHand || 0) + ' ' + esc(b.stockUnit || 'ชิ้น') + '</td><td>' + esc(b.note || '-') + '</td>' +
          (canManage ? '<td><div class="row-actions"><button class="button secondary small" data-action="open-bom-item" data-target="' + esc(b.targetType + ':' + b.targetId) + '" data-stock-id="' + esc(b.stockItemId) + '" data-qty="' + esc(b.qtyPerUnit) + '" data-note="' + esc(b.note || '') + '">แก้ไข</button><button class="button danger small" data-action="delete-bom-item" data-id="' + esc(b.id) + '">ลบ</button></div></td>' : '') + '</tr>';
      }).join('') : emptyRow(canManage ? 6 : 5, 'ยังไม่มีสูตร BOM — กดปุ่ม "+ กำหนดสูตรอะไหล่ (BOM)" เพื่อเริ่มต้น')) +
      '</tbody></table></div></div>';
  }

  function renderStockProcurementTab(canManage, tabBar, spoList, lowCount) {
    const q = String(state.stockSearch || '').trim().toLocaleLowerCase();
    const filtered = spoList.filter(function(o) {
      const itemTxt = (o.items || []).map(function(it) { return it.itemCode + ' ' + it.itemName; }).join(' ');
      return !q || [o.poNumber, o.supplierName, o.projectName, o.note, itemTxt].join(' ').toLocaleLowerCase().indexOf(q) > -1;
    });
    const statusLabels = (state.data.labels && state.data.labels.SPARE_PART_ORDER_STATUS) || {};
    const typeLabels = (state.data.labels && state.data.labels.SPARE_PART_ORDER_TYPES) || {};
    const requestedCnt = spoList.filter(function(o) { return o.status === 'DRAFT' || o.status === 'REQUESTED'; }).length;
    const orderedCnt = spoList.filter(function(o) { return o.status === 'ORDERED' || o.status === 'PARTIAL_RECEIVED'; }).length;
    const receivedCnt = spoList.filter(function(o) { return o.status === 'RECEIVED'; }).length;

    const kpi = '<div class="dr-kpi-row">' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">รายการสต๊อกต่ำกว่า Min</div><div class="dr-kpi-value" style="color:' + (lowCount ? 'var(--red)' : 'var(--green)') + ';">' + number(lowCount) + ' SKU</div><div class="dr-kpi-sub">พร้อมสร้างใบสั่งเติมอัตโนมัติ</div></div><div class="dr-kpi-icon" style="background:#FFDAD6;color:var(--red);"><span class="material-symbols-outlined">warning</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">รออนุมัติ / ขอสั่งซื้อ</div><div class="dr-kpi-value" style="color:var(--bronze);">' + number(requestedCnt) + ' ใบ</div><div class="dr-kpi-sub">DRAFT / REQUESTED</div></div><div class="dr-kpi-icon" style="background:#FFF1E8;color:var(--bronze);"><span class="material-symbols-outlined">pending_actions</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">สั่งซื้อแล้ว / รอรับเข้า</div><div class="dr-kpi-value">' + number(orderedCnt) + ' ใบ</div><div class="dr-kpi-sub">ORDERED / PARTIAL</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">local_shipping</span></div></div>' +
      '<div class="dr-kpi-card"><div><div class="dr-kpi-label">รับเข้าคลังครบแล้ว</div><div class="dr-kpi-value" style="color:var(--green);">' + number(receivedCnt) + ' ใบ</div><div class="dr-kpi-sub">อัปเดตยอดคงเหลือแล้ว</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">inventory</span></div></div>' +
    '</div>';

    return '<div class="page-actions"><div><h2>ใบขอเบิก-สั่งซื้ออะไหล่เติมคลัง (PR / Supplier PO)</h2><p>สร้างใบขอสั่งซื้ออัตโนมัติเมื่อสต๊อกต่ำกว่าขั้นต่ำ และกดรับเข้าคลัง (RECEIVE) เพื่ออัปเดตยอดคงเหลือทันที</p></div><div class="quick-bar">' +
      (canManage ? '<button class="button orange" data-action="generate-low-stock-po">⚡ สร้าง PO เติมสต๊อกต่ำอัตโนมัติ</button> <button class="button" data-action="open-spare-part-order">+ สร้างใบขอซื้อ / PO ใหม่</button>' : '') +
      '</div></div>' +
      kpi +
      tabBar +
      '<div class="task-toolbar"><input type="search" data-action="search-stock" placeholder="ค้นหาเลขที่ใบสั่งซื้อ ซัพพลายเออร์ โครงการ หรือชื่ออะไหล่..." value="' + esc(state.stockSearch) + '"><span>พบ ' + number(filtered.length) + ' ใบ</span></div>' +
      '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>เลขที่ใบสั่งซื้อ</th><th>ประเภท / แหล่งที่มา</th><th>ซัพพลายเออร์ / โครงการ</th><th>รายการอะไหล่ (รับแล้ว/สั่ง)</th><th>มูลค่ารวม (฿)</th><th>สถานะ</th>' + (canManage ? '<th>จัดการ</th>' : '') + '</tr></thead><tbody>' +
      (filtered.length ? filtered.map(function(o) {
        const itemsSummary = (o.items || []).map(function(it) {
          return '<div><code class="dr-code">' + esc(it.itemCode) + '</code> ' + esc(it.itemName) + ' · <strong>' + number(it.receivedQty) + '/' + number(it.orderedQty) + '</strong> ' + esc(it.unit) + '</div>';
        }).join('') || '-';
        const canReceive = ['DRAFT', 'REQUESTED', 'ORDERED', 'PARTIAL_RECEIVED'].indexOf(o.status) > -1;
        const canMarkOrdered = ['DRAFT', 'REQUESTED'].indexOf(o.status) > -1;
        return '<tr><td><strong>' + esc(o.poNumber) + '</strong><br><small class="muted">กำหนดรับ ' + formatDate(o.expectedDate) + '</small></td><td><span class="status ' + esc(String(o.orderType).toLowerCase()) + '">' + esc(typeLabels[o.orderType] || o.orderType) + '</span><br><small class="muted">' + esc(o.triggerSource || 'MANUAL') + '</small></td><td><strong>' + esc(o.supplierName || 'ยังไม่ระบุซัพพลายเออร์') + '</strong>' + (o.projectName ? '<br><small class="muted">โครงการ: ' + esc(o.projectName) + '</small>' : '') + '</td><td>' + itemsSummary + (o.note ? '<small class="muted">' + esc(o.note) + '</small>' : '') + '</td><td><strong>' + number(o.totalAmount) + '</strong></td><td><span class="status ' + esc(String(o.status).toLowerCase()) + '">' + esc(statusLabels[o.status] || o.status) + '</span></td>' +
          (canManage ? '<td><div class="row-actions">' +
            (canReceive ? '<button class="button small" data-action="open-receive-spo" data-id="' + esc(o.id) + '">📥 รับเข้า (RECEIVE)</button>' : '') +
            (canMarkOrdered ? '<button class="button secondary small" data-action="mark-spo-ordered" data-id="' + esc(o.id) + '">สั่งซื้อแล้ว</button>' : '') +
            (canReceive ? '<button class="button outline small" data-action="cancel-spo" data-id="' + esc(o.id) + '">ยกเลิก</button>' : '') +
          '</div></td>' : '') + '</tr>';
      }).join('') : emptyRow(canManage ? 7 : 6, 'ยังไม่มีใบขอเบิก-สั่งซื้ออะไหล่')) +
      '</tbody></table></div></div>';
  }

  {{-- ส่วนแสดงผลหน้ายอดขาย (ใบเสนอราคา & คำสั่งซื้อ) --}}
  function renderSales() {
    const tab = state.salesTab || 'quotations';
    const quotations = state.data.quotations || [];
    const orders = state.data.purchaseOrders || [];
    const qStatusLabels = (state.data.labels && state.data.labels.QUOTATION_STATUS) || {0:'รอดำเนินการ',1:'เสร็จสิ้น',2:'ยกเลิก'};
    const oStatusLabels = (state.data.labels && state.data.labels.ORDER_STATUS) || {0:'ออเดอร์ใหม่',1:'ชำระเงินแล้ว',2:'เตรียมสินค้า',3:'จัดส่งแล้ว',4:'ยกเลิก'};
    const canConvert = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'].includes(state.data.user.role);
    const q = String(state.salesSearch || '').trim().toLocaleLowerCase();

    const tabBar = '<div class="tab-bar">' +
      '<button type="button" class="tab-btn ' + (tab === 'quotations' ? 'active' : '') + '" data-action="set-sales-tab" data-tab="quotations">ใบเสนอราคา (Quotation)<span class="tab-pill">' + number(quotations.length) + '</span></button>' +
      '<button type="button" class="tab-btn ' + (tab === 'orders' ? 'active' : '') + '" data-action="set-sales-tab" data-tab="orders">ใบสั่งซื้อสินค้า (Purchase Order)<span class="tab-pill">' + number(orders.length) + '</span></button>' +
      '</div>';

    let tableHtml = '';
    if (tab === 'quotations') {
      const list = quotations.filter(function(item) {
        const qtCode = item.quote_number || ('QT-' + String(item.id).padStart(5, '0'));
        return !q || [item.id, qtCode, item.name, item.company, item.email, item.phone, item.solutionName, item.detail, item.admin_note].join(' ').toLocaleLowerCase().indexOf(q) > -1;
      });
      tableHtml = '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>เลขที่ (QT)</th><th>วันที่</th><th>ลูกค้า / บริษัท</th><th>ประเภท / โซลูชัน</th><th>รายละเอียด</th><th>สถานะ</th><th>โครงการที่เชื่อม</th><th>จัดการ</th></tr></thead><tbody>' +
        (list.length ? list.map(function(row) {
          const qtCode = row.quote_number || ('QT-' + String(row.id).padStart(5, '0'));
          const stClass = row.status === 1 ? 'completed' : (row.status === 2 ? 'blocked' : 'waiting_approval');
          const projCell = row.linkedProjectId
            ? '<button type="button" class="link-btn" data-action="project-detail" data-id="' + esc(row.linkedProjectId) + '">' + esc(row.linkedProjectName) + '</button>'
            : (canConvert ? '<button class="button small" data-action="convert-to-project" data-source="QUOTATION" data-id="' + row.id + '">→ แปลงเป็น Project</button>' : '<span class="muted">ยังไม่สร้าง</span>');
          return '<tr><td><strong>' + esc(qtCode) + '</strong><br><small class="muted">#' + row.id + '</small></td><td>' + formatDate(row.created_at) + '</td><td><strong>' + esc(row.company || row.name) + '</strong><br><small class="muted">' + esc(row.name) + ' · ' + esc(row.phone || row.email) + '</small></td><td><span class="status">' + esc(row.quote_type || 'solution') + '</span><br><small class="muted">' + esc(row.solutionName || '-') + '</small></td><td style="max-width:260px">' + esc(String(row.detail || '-').slice(0, 90)) + (row.admin_note ? '<br><small class="muted">หมายเหตุแอดมิน: ' + esc(row.admin_note) + '</small>' : '') + '</td><td><span class="status ' + stClass + '">' + esc(qStatusLabels[row.status] || row.status) + '</span></td><td>' + projCell + '</td><td><div style="display:flex;gap:6px;flex-wrap:wrap;"><a href="/backend/view_quatation/' + row.id + '" class="button outline small">ดูรายละเอียด</a><a href="/backend/quotation-builder/' + row.id + '" class="button small">Canvas ส่งอีเมล</a><button class="button outline small" data-action="edit-quotation-status" data-id="' + row.id + '">อัปเดตสถานะ</button></div></td></tr>';
        }).join('') : emptyRow(8, 'ไม่พบใบเสนอราคา')) +
        '</tbody></table></div></div>';
    } else {
      const list = orders.filter(function(item) {
        const poCode = item.order_number || ('PO-' + String(item.id).padStart(5, '0'));
        return !q || [item.id, poCode, item.order_number, item.first_name, item.last_name, item.phone, item.email, item.tracking_number, item.admin_note].join(' ').toLocaleLowerCase().indexOf(q) > -1;
      });
      tableHtml = '<div class="panel"><div class="table-wrap"><table class="data-table"><thead><tr><th>เลขที่ออเดอร์ (PO)</th><th>วันที่</th><th>ลูกค้า</th><th>รายการสินค้า</th><th>ยอดรวม (฿)</th><th>สถานะ</th><th>โครงการที่เชื่อม</th><th>จัดการ</th></tr></thead><tbody>' +
        (list.length ? list.map(function(row) {
          const poCode = row.order_number || ('PO-' + String(row.id).padStart(5, '0'));
          const stClass = row.status === 3 ? 'completed' : (row.status === 4 ? 'blocked' : (row.status === 0 ? 'waiting_approval' : ''));
          const itemSummary = (row.items || []).map(function(it) { return esc(it.productName) + ' x' + it.amount; }).join('<br>') || '-';
          const projCell = row.linkedProjectId
            ? '<button type="button" class="link-btn" data-action="project-detail" data-id="' + esc(row.linkedProjectId) + '">' + esc(row.linkedProjectName) + '</button>'
            : (canConvert ? '<button class="button small" data-action="convert-to-project" data-source="PURCHASE_ORDER" data-id="' + row.id + '">→ แปลงเป็น Project</button>' : '<span class="muted">ยังไม่สร้าง</span>');
          return '<tr><td><strong>' + esc(poCode) + '</strong><br><small class="muted">' + esc(row.tracking_number ? ('Track: ' + row.tracking_number) : ('#' + row.id)) + '</small></td><td>' + formatDate(row.created_at) + '</td><td><strong>' + esc(row.first_name + ' ' + row.last_name) + '</strong><br><small class="muted">' + esc(row.phone || row.email) + '</small></td><td>' + itemSummary + (row.admin_note ? '<br><small class="muted">หมายเหตุ: ' + esc(row.admin_note) + '</small>' : '') + '</td><td><strong>' + number(row.total_cost) + '</strong></td><td><span class="status ' + stClass + '">' + esc(oStatusLabels[row.status] || row.status) + '</span></td><td>' + projCell + '</td><td><div style="display:flex;gap:6px;flex-wrap:wrap;"><a href="/backend/purchaseorder_view/' + row.id + '" class="button outline small">ดูออเดอร์</a><a href="/backend/purchaseorder/' + row.id + '/quotation-builder" class="button small">Canvas ส่งอีเมล</a><button class="button outline small" data-action="edit-order-status" data-id="' + row.id + '">อัปเดตออเดอร์</button></div></td></tr>';
        }).join('') : emptyRow(8, 'ไม่พบใบสั่งซื้อ')) +
        '</tbody></table></div></div>';
    }

    return '<div class="page-actions"><div><h2>ใบเสนอราคา & ใบสั่งซื้อหน้าเว็บ</h2><p>ติดตามคำขอใบเสนอราคาและออเดอร์จากหน้าเว็บหลัก พร้อมแปลงเป็น Project ได้ทันที</p></div><button class="button secondary" data-action="refresh">↻ รีเฟรช</button></div>' +
      tabBar +
      '<div class="task-toolbar"><input type="search" data-action="search-sales" placeholder="ค้นหาเลขที่ออเดอร์ ชื่อลูกค้า บริษัท หรือเบอร์โทร" value="' + esc(state.salesSearch) + '"><span>' + (tab === 'quotations' ? 'ใบเสนอราคา' : 'ใบสั่งซื้อ') + '</span></div>' +
      tableHtml;
  }

  {{-- ส่วนแสดงผลหน้ารายงาน KPI --}}
  function renderKpi() {
    return '<div class="page-actions"><div><h2>KPI &amp; การประเมินประสิทธิภาพทีมวิศวกรรม</h2><p>ติดตามตัวชี้วัดรายบุคคล น้ำหนักการประเมินตามบทบาท และ Drill-down กลับไปยังงานต้นทาง</p></div><button class="button" data-action="load-kpi">↻ คำนวณ KPI ล่าสุด</button></div>' +
      renderDrdSubTabs('kpi') +
      '<div class="risk-line">KPI คำนวณจากงานที่ได้รับมอบหมาย การส่งงานตรงเวลา คุณภาพ (Rework) และวินัยการอัปเดต — กด "ดูต้นทาง" เพื่อตรวจสอบ Project/Task จริงก่อนสรุปผลประเมิน</div>' +
      '<div id="kpiArea"><div class="panel"><div class="loading">กำลังคำนวณ KPI รอบปัจจุบัน...</div></div></div>';
  }

  {{-- ส่วนแสดงผลหน้าจัดการสิทธิ์และตั้งค่าผู้ปฏิบัติงาน DRD (Admin) --}}
  function renderAdmin() {
    const users = state.data.users;
    return '<div class="page-actions"><div><h2>ตั้งค่าระบบและรายชื่อผู้ปฏิบัติงาน</h2><p>จัดการผู้ปฏิบัติงาน สิทธิ์การเข้าถึง DRD Project Control และ Audit Trail</p></div><div class="quick-bar"><a href="/backend/staff" class="button secondary">จัดการบัญชีล็อกอิน (/backend/staff)</a><a href="/backend/audit-logs" class="button secondary">ดูบันทึก Audit Logs</a><button class="button" data-action="open-user">+ เพิ่มผู้ปฏิบัติงาน</button></div></div>' +
      '<div class="grid two-column">' +
        '<div class="panel"><div class="panel-header"><h3>รายชื่อผู้ปฏิบัติงานและสิทธิ์เข้าถึง</h3></div><div class="table-wrap"><table class="data-table"><thead><tr><th>ชื่อ / Username</th><th>อีเมล</th><th>ตำแหน่ง</th><th>สิทธิ์</th><th>สถานะ</th><th></th></tr></thead><tbody>' +
        (users.length ? users.map(function(user) { return '<tr><td><strong>' + esc(user.fullName) + '</strong>' + (user.username ? '<br><small class="muted">@' + esc(user.username) + '</small>' : '') + '</td><td>' + esc(user.email || '-') + '</td><td>' + esc(user.position || '-') + '</td><td><span class="status">' + esc(roleLabel(user.role)) + '</span></td><td>' + (user.isActive === false ? '<span class="status blocked">ปิดใช้งาน</span>' : '<span class="status completed">ใช้งาน</span>') + '</td><td><button class="button small" data-action="edit-user" data-id="' + esc(user.id) + '">แก้ไข</button></td></tr>'; }).join('') : emptyRow(6, 'ยังไม่มีผู้ปฏิบัติงาน')) +
        '</tbody></table></div></div>' +
        '<div class="panel"><div class="panel-header"><h3>สรุปสิทธิ์ผู้ดูแลระบบ (Role Matrix)</h3></div><div class="panel-body">' +
          '<div class="list-row"><div><strong>Master / Admin (Role 4 / ADMIN)</strong><p>เข้าถึงทุกโมดูล อนุมัติใบเสนอราคา จัดการพนักงาน และปิดรอบ KPI</p></div><span class="dr-pill dr-pill-success">Full</span></div>' +
          '<div class="list-row"><div><strong>Programmer (Role 8)</strong><p>จัดการบทความ Link Program, API, Mail และ Audit Logs</p></div><span class="dr-pill dr-pill-info">Dev</span></div>' +
          '<div class="list-row"><div><strong>Project Manager &amp; Team Leader</strong><p>วางแผนโครงการ มอบหมายงาน Gantt และตรวจรับงาน</p></div><span class="dr-pill dr-pill-neutral">DRD Ops</span></div>' +
          '<div class="list-row"><div><strong>Staff / Technician &amp; Store</strong><p>อัปเดตงานที่รับผิดชอบ บันทึกปัญหา และรับเข้า-เบิกออกสต๊อก</p></div><span class="dr-pill dr-pill-neutral">Field</span></div>' +
        '</div></div>' +
      '</div>';
  }

  function onContentClick(event) {
    const button = event.target.closest('[data-action]'); if (!button) return;
    const action = button.dataset.action;
    if (action === 'toggle-kpi-popover') { toggleKpiPopover(button); return; }
    if (action === 'goto-view') { state.view = button.dataset.target; renderNavigation(); renderView(); return; }
    if (action === 'set-project-view') { state.projectViewMode = button.dataset.mode; renderView(); return; }
    if (action === 'set-stock-tab') { state.stockTab = button.dataset.tab; state.stockCategoryFilter = ''; renderView(); return; }
    if (action === 'goto-stock-group') { state.stockTab = button.dataset.group; state.stockCategoryFilter = ''; state.view = 'stock'; renderNavigation(); renderView(); return; }
    if (action === 'set-sales-tab') { state.salesTab = button.dataset.tab; renderView(); return; }
    if (action === 'project-detail') { openProjectDetailModal(button.dataset.id); return; }
    if (action === 'open-project') openProjectModal();
    if (action === 'update-project') openProjectUpdateModal(button.dataset.id);
    if (action === 'open-task') openTaskModal();
    if (action === 'open-stock-item') openStockItemModal();
    if (action === 'edit-stock-item') openStockItemModal(button.dataset.id);
    if (action === 'open-bom-item') openBomItemModal(button.dataset.target || '', button.dataset.stockId || '', button.dataset.qty || '', button.dataset.note || '');
    if (action === 'delete-bom-item') {
      if (!confirm('ยืนยันลบรายการนี้ออกจากสูตร BOM?')) return;
      server('deleteBomItem', { id: button.dataset.id })
        .then(function(){ toast('ลบสูตร BOM เรียบร้อย', 'success'); return refreshData(); })
        .catch(function(err){ toast(err.message, 'error'); });
      return;
    }
    if (action === 'generate-low-stock-po') {
      button.disabled = true; button.textContent = 'กำลังสร้าง...';
      server('generateLowStockPurchaseOrders', {})
        .then(function(res){
          const cnt = Number(res.createdCount || 0);
          toast(cnt > 0 ? ('สร้างใบขอซื้อเติมสต๊อก ' + cnt + ' ใบเรียบร้อย') : 'ไม่มีรายการสต๊อกต่ำที่ต้องสร้างใบสั่งซื้อเพิ่ม', cnt > 0 ? 'success' : '');
          state.stockTab = 'PROCUREMENT';
          return refreshData();
        })
        .catch(function(err){ button.disabled = false; button.textContent = '⚡ สร้าง PO เติมสต๊อกต่ำ'; toast(err.message, 'error'); });
      return;
    }
    if (action === 'open-spare-part-order') openSparePartOrderModal();
    if (action === 'open-receive-spo') openReceiveSparePartOrderModal(button.dataset.id);
    if (action === 'mark-spo-ordered') {
      button.disabled = true;
      server('updateSparePartOrderStatus', { id: button.dataset.id, status: 'ORDERED' })
        .then(function(){ toast('เปลี่ยนสถานะเป็นสั่งซื้อแล้ว', 'success'); return refreshData(); })
        .catch(function(err){ button.disabled = false; toast(err.message, 'error'); });
      return;
    }
    if (action === 'cancel-spo') {
      if (!confirm('ยืนยันยกเลิกใบขอซื้ออะไหล่นี้?')) return;
      server('updateSparePartOrderStatus', { id: button.dataset.id, status: 'CANCELLED' })
        .then(function(){ toast('ยกเลิกใบขอซื้อแล้ว', 'success'); return refreshData(); })
        .catch(function(err){ toast(err.message, 'error'); });
      return;
    }
    if (action === 'open-stock-transaction') openStockTransactionModal();
    if (action === 'quick-stock-tx') openStockTransactionModal(button.dataset.id, button.dataset.type);
    if (action === 'stock-transaction-detail') openStockTransactionDetailModal(button.dataset.id);
    if (action === 'sync-web-stock') {
      button.disabled = true; button.textContent = 'กำลังเชื่อม...';
      server('syncWebCatalogToStock', { catalogType: button.dataset.type, webId: Number(button.dataset.id) })
        .then(function(){ toast('เชื่อมสินค้าเข้า Stock เรียบร้อย', 'success'); return refreshData(); })
        .catch(function(err){ button.disabled = false; button.textContent = '+ เชื่อมเข้า Stock'; toast(err.message, 'error'); });
      return;
    }
    if (action === 'convert-to-project') {
      button.disabled = true; button.textContent = 'กำลังสร้าง...';
      server('convertToProject', { sourceType: button.dataset.source, sourceRefId: Number(button.dataset.id) })
        .then(function(){ toast('สร้างโครงการจากรายการเรียบร้อย', 'success'); return refreshData(); })
        .catch(function(err){ button.disabled = false; button.textContent = '→ แปลงเป็น Project'; toast(err.message, 'error'); });
      return;
    }
    if (action === 'edit-quotation-status') { openQuotationUpdateModal(Number(button.dataset.id)); return; }
    if (action === 'edit-order-status') { openOrderUpdateModal(Number(button.dataset.id)); return; }
    if (action === 'update-task') openTaskUpdateModal(button.dataset.id);
    if (action === 'open-user') openUserModal();
    if (action === 'edit-user') openUserModal(button.dataset.id);
    if (action === 'refresh') refreshData();
    if (action === 'load-more-tasks') { state.taskListLimit += 30; renderView(); }
    if (action === 'load-kpi') loadKpi();
    if (action === 'kpi-drilldown') openKpiDrilldownModal(button.dataset.email, button.dataset.name, button.dataset.userId);
  }

  function onContentChange(event) {
    if (event.target.dataset.action === 'filter-stock-category') {
      state.stockCategoryFilter = event.target.value;
      renderView();
    }
  }

  function onContentInput(event) {
    const action = event.target.dataset.action;
    if (action === 'search-tasks') {
      state.taskSearch = event.target.value;
      state.taskListLimit = 30;
    } else if (action === 'search-projects') {
      state.projectSearch = event.target.value;
    } else if (action === 'search-stock') {
      state.stockSearch = event.target.value;
    } else if (action === 'search-sales') {
      state.salesSearch = event.target.value;
    } else return;
    renderView();
    const search = document.querySelector('[data-action="' + action + '"]');
    if (search) { search.focus(); search.setSelectionRange(search.value.length, search.value.length); }
  }

  function onModalChange(event) {
    const target = event.target;
    if (!target) return;
    if (target.name === 'isHandedOver') {
      const form = target.closest('form');
      const wrap = form ? form.querySelector('#handoverFieldsWrap') : document.getElementById('handoverFieldsWrap');
      if (wrap) {
        wrap.hidden = target.value !== '1';
      }
    }
  }

  function onModalInput(event) {
    const target = event.target;
    if (!target) return;
    if (target.id === 'pdProgressRange') {
      const num = document.getElementById('pdProgressNum');
      const livePct = document.getElementById('pdLivePctLabel');
      if (num) num.value = target.value;
      if (livePct) livePct.textContent = target.value + '%';
    } else if (target.id === 'pdProgressNum') {
      const clamped = Math.max(0, Math.min(100, Number(target.value || 0)));
      const rng = document.getElementById('pdProgressRange');
      const livePct = document.getElementById('pdLivePctLabel');
      if (rng) rng.value = clamped;
      if (livePct) livePct.textContent = clamped + '%';
    }
  }

  function onModalClick(event) {
    if (event.target.closest('[data-action="close-modal"]')) { closeModal(true); return; }
    const actBtn = event.target.closest('#modalRoot [data-action]');
    if (!actBtn) return;
    const modalAction = actBtn.dataset.action;

    if (modalAction === 'update-task') { closeModal(false); openTaskUpdateModal(actBtn.dataset.id); return; }
    if (modalAction === 'update-task-from-project') {
      state.activeProjectDetailId = actBtn.dataset.projectId || state.activeProjectDetailId;
      closeModal(false);
      openTaskUpdateModal(actBtn.dataset.id);
      return;
    }
    if (modalAction === 'open-task-for-project') {
      state.activeProjectDetailId = actBtn.dataset.projectId || state.activeProjectDetailId;
      closeModal(false);
      openTaskModal(actBtn.dataset.projectId);
      return;
    }
    if (modalAction === 'update-project') {
      const keepPid = actBtn.dataset.keepReturn === '1' ? actBtn.dataset.id : null;
      if (keepPid) state.activeProjectDetailId = keepPid;
      closeModal(false);
      openProjectUpdateModal(actBtn.dataset.id);
      return;
    }
    if (modalAction === 'pd-set-progress') {
      const pct = Math.max(0, Math.min(100, Number(actBtn.dataset.pct || 0)));
      const rng = document.getElementById('pdProgressRange');
      const num = document.getElementById('pdProgressNum');
      const livePct = document.getElementById('pdLivePctLabel');
      const form = document.querySelector('#modalRoot form[data-form="quickProjectProgress"]');
      if (rng) rng.value = pct;
      if (num) num.value = pct;
      if (livePct) livePct.textContent = pct + '%';
      if (form && form.elements.status) {
        if (pct === 100 && ['PLANNING', 'ACTIVE', 'ON_HOLD'].includes(form.elements.status.value)) {
          form.elements.status.value = 'COMPLETED';
        } else if (pct > 0 && pct < 100 && form.elements.status.value === 'PLANNING') {
          form.elements.status.value = 'ACTIVE';
        }
      }
      return;
    }
    if (modalAction === 'pd-toggle-inline-task') {
      const wrap = document.getElementById('pdInlineTaskWrap');
      if (wrap) {
        wrap.hidden = !wrap.hidden;
        if (!wrap.hidden) {
          const inp = wrap.querySelector('input[name="title"]');
          if (inp) inp.focus();
        }
      }
      return;
    }
    if (modalAction === 'pd-quick-save-task') {
      const taskId = actBtn.dataset.id;
      const projectId = actBtn.dataset.projectId;
      const row = actBtn.closest('tr');
      if (!row || !taskId) return;
      const statusEl = row.querySelector('[data-inline-task-status]');
      const progressEl = row.querySelector('[data-inline-task-progress]');
      const qtyAddEl = row.querySelector('[data-inline-task-qty-add]');
      const task = (state.data.myTasks || []).find(function(t) { return t.id === taskId; });
      if (!task) return;
      const payload = {
        id: taskId,
        status: statusEl ? statusEl.value : task.status,
        reportedByUserId: task.assigneeId || (state.data.user && state.data.user.id) || '',
        actualHoursAdded: 0,
        note: 'อัปเดตด่วนจากหน้าต่างรายละเอียดโครงการ'
      };
      if (qtyAddEl) {
        payload.quantityCompletedAdded = Math.max(0, Number(qtyAddEl.value || 0));
      } else if (progressEl) {
        payload.progress = Math.max(0, minMax100(progressEl.value));
      }
      actBtn.disabled = true;
      actBtn.textContent = 'กำลังบันทึก...';
      state.activeProjectDetailId = projectId || state.activeProjectDetailId;
      server('updateTaskByAdmin', payload)
        .then(function() {
          toast('อัปเดตความคืบหน้า Task เรียบร้อย', 'success');
          return refreshData();
        })
        .catch(function(err) {
          actBtn.disabled = false;
          actBtn.textContent = 'บันทึก';
          toast(err.message, 'error');
        });
      return;
    }
    if (modalAction === 'pd-ai-run') {
      const projectId = actBtn.dataset.projectId;
      const mode = actBtn.dataset.mode || 'project_adjust';
      const preset = actBtn.dataset.preset || '';
      const inputEl = document.getElementById('pdAiInstruction');
      if (preset && inputEl && !inputEl.value.trim()) {
        inputEl.value = preset;
      }
      const instruction = (inputEl ? inputEl.value.trim() : '') || preset;
      runProjectDetailAiAssist(projectId, mode, instruction, actBtn);
      return;
    }
    if (modalAction === 'pd-ai-apply-adjust') {
      applyProjectAiAdjustToForm();
      return;
    }
    if (modalAction === 'pd-ai-create-tasks') {
      createSuggestedTasksFromAi(actBtn.dataset.projectId, actBtn);
      return;
    }
    if (modalAction === 'pd-ai-dismiss') {
      state.projectAiDraft = null;
      const prev = document.getElementById('pdAiPreview');
      if (prev) { prev.innerHTML = ''; prev.hidden = true; }
      return;
    }
    if (modalAction === 'ai-assist-project-update') {
      runModalAiAssist('project_adjust', '#modalRoot form[data-form="projectUpdate"]', actBtn);
      return;
    }
    if (modalAction === 'ai-assist-task-create') {
      runModalAiAssist('task_create_assist', '#modalRoot form[data-form="task"]', actBtn);
      return;
    }
    if (modalAction === 'ai-assist-task-update') {
      runModalAiAssist('task_update_assist', '#modalRoot form[data-form="taskUpdate"]', actBtn);
      return;
    }
    if (modalAction === 'quick-stock-tx-project') {
      const projId = actBtn.dataset.projectId;
      closeModal(false);
      openStockTransactionModal('', 'ISSUE_PROJECT', projId);
      return;
    }
    if (modalAction === 'reserve-project-bom') {
      const projId = actBtn.dataset.projectId;
      actBtn.disabled = true; actBtn.textContent = 'กำลังจอง...';
      server('reserveProjectBom', { projectId: projId })
        .then(function(res){
          const st = (res.allocation && res.allocation.bomStatus) || '';
          toast('จองอะไหล่ตาม BOM แล้ว (' + st + ')', 'success');
          state.activeProjectDetailId = projId;
          return refreshData();
        })
        .catch(function(err){ actBtn.disabled = false; actBtn.textContent = '🔒 จองอะไหล่ตาม BOM'; toast(err.message, 'error'); });
      return;
    }
    if (modalAction === 'issue-project-bom') {
      const projId = actBtn.dataset.projectId;
      const allowPartial = actBtn.dataset.partial === '1';
      actBtn.disabled = true; actBtn.textContent = 'กำลังเบิก...';
      server('issueProjectBom', { projectId: projId, allowPartial: allowPartial })
        .then(function(res){
          const alloc = res.allocation || {};
          const msg = 'เบิกหักสต๊อกตาม BOM เรียบร้อย (' + (alloc.issuedCount || 0) + ' รายการ)' + ((alloc.autoOrdersCreated && alloc.autoOrdersCreated.length) ? ' · สร้างใบขอซื้อส่วนที่ขาดอัตโนมัติ' : '');
          toast(msg, 'success');
          state.activeProjectDetailId = projId;
          return refreshData();
        })
        .catch(function(err){
          actBtn.disabled = false; actBtn.textContent = '📦 ยืนยันเบิกทั้งชุดตาม BOM';
          toast(err.message, 'error');
          if (!allowPartial && String(err.message || '').indexOf('อะไหล่ในคลังไม่พอเบิกทั้งชุด') > -1) {
            if (confirm(err.message + '\n\nต้องการเบิกเฉพาะรายการที่มีอยู่และสร้างใบขอซื้อส่วนที่ขาดอัตโนมัติหรือไม่?')) {
              server('issueProjectBom', { projectId: projId, allowPartial: true })
                .then(function(){ toast('เบิกเท่าที่มีและสร้างใบขอซื้อส่วนที่ขาดแล้ว', 'success'); state.activeProjectDetailId = projId; return refreshData(); })
                .catch(function(e2){ toast(e2.message, 'error'); });
            }
          }
        });
      return;
    }
    if (modalAction === 'goto-procurement-tab') {
      closeModal(true);
      state.view = 'stock';
      state.stockTab = 'PROCUREMENT';
      renderNavigation();
      renderView();
      return;
    }
    if (actBtn && actBtn.dataset.action === 'ai-autofill-project') {
      const form = document.querySelector('#modalRoot form[data-form="project"]');
      if (!form) return;
      const statusEl = document.getElementById('aiAutofillStatus');
      const qtId = form.querySelector('[name="from_qt_id"]') ? form.querySelector('[name="from_qt_id"]').value : '';
      const hintParts = [];
      if (form.name && form.name.value.trim()) hintParts.push(form.name.value.trim());
      if (form.description && form.description.value.trim()) hintParts.push(form.description.value.trim());

      const bomTargets = [];
      (state.data.webSolutions || []).forEach(function(s) {
        bomTargets.push({ value: 'SOLUTION:' + s.id, label: 'เครื่องจักร/โซลูชัน: ' + s.name });
      });
      (state.data.webProducts || []).forEach(function(p) {
        bomTargets.push({ value: 'PRODUCT:' + p.id, label: 'สินค้า: ' + p.name });
      });
      const employees = (state.data.users || []).map(function(u) {
        return { id: u.id, name: employeeLabel(u), role: u.role };
      });

      actBtn.disabled = true;
      const originalLabel = actBtn.innerHTML;
      actBtn.textContent = 'กำลังให้ AI วิเคราะห์...';
      if (statusEl) statusEl.textContent = 'Typhoon AI กำลังวิเคราะห์ข้อมูลและกรอกทุกช่อง...';

      const csrfMeta = document.querySelector('meta[name="csrf-token"]');
      fetch('/backend/ai-assistant/autofill-project', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
        },
        body: JSON.stringify({
          quotation_id: qtId ? Number(qtId) : null,
          hint: hintParts.join(' | '),
          bom_targets: bomTargets,
          employees: employees
        })
      })
      .then(function(res) { return res.json(); })
      .then(function(data) {
        if (!data.ok || !data.fields) {
          throw new Error(data.message || 'AI ไม่สามารถกรอกข้อมูลได้');
        }
        const f = data.fields;
        Object.keys(f).forEach(function(key) {
          const el = form.elements[key];
          if (!el || f[key] === null || f[key] === undefined) return;
          el.value = String(f[key]);
        });
        if (statusEl) {
          statusEl.textContent = data.fallback
            ? 'กรอกข้อมูลอัตโนมัติจากใบเสนอราคาเรียบร้อย (โหมดสำรอง)'
            : '✨ กรอกข้อมูลครบทุกช่องด้วย Typhoon AI เรียบร้อยแล้ว กรุณาตรวจสอบก่อนบันทึก';
        }
        toast('AI กรอกข้อมูลโครงการครบทุกช่องแล้ว', 'success');
      })
      .catch(function(err) {
        if (statusEl) statusEl.textContent = 'เกิดข้อผิดพลาด: ' + err.message;
        toast(err.message, 'error');
      })
      .finally(function() {
        actBtn.disabled = false;
        actBtn.innerHTML = originalLabel;
      });
      return;
    }
    if (actBtn && actBtn.dataset.action === 'add-spo-line') {
      const container = document.getElementById('spoLinesContainer');
      if (container) {
        container.insertAdjacentHTML('beforeend', buildSpoLineRowHtml());
      }
    }
    if (actBtn && actBtn.dataset.action === 'remove-spo-line') {
      const row = actBtn.closest('.spo-line-row');
      if (row && document.querySelectorAll('.spo-line-row').length > 1) {
        row.remove();
      }
    }
  }
  document.addEventListener('submit', function(event) { const form = event.target.closest('form[data-form]'); if (!form) return; event.preventDefault(); submitForm(form, event.submitter); });

  function submitForm(form, submitter) {
    const action = form.dataset.form;
    const payload = Object.fromEntries(new FormData(form).entries());
    if (submitter && submitter.name) payload[submitter.name] = submitter.value;
    const handlers = {
      project: function(){ return server('createProject', payload); },
      projectUpdate: function(){ return server('updateProject', payload); },
      quickProjectProgress: function(){
        if (payload.id) state.activeProjectDetailId = payload.id;
        return server('quickUpdateProjectProgress', payload);
      },
      task: function(){ return server('createTask', payload); },
      inlineTaskCreate: function(){
        if (payload.projectId) state.activeProjectDetailId = payload.projectId;
        return server('createTask', payload);
      },
      stockItem: function(){ return server('createStockItem', payload); },
      stockItemUpdate: function(){ return server('updateStockItem', payload); },
      stockTransaction: function(){ return server('recordStockTransaction', payload); },
      bomItem: function(){ return server('saveBomItem', payload); },
      sparePartOrder: function(){
        const rows = Array.from(form.querySelectorAll('.spo-line-row')).map(function(row) {
          return {
            stockItemId: row.querySelector('[name="line_stockItemId"]').value,
            orderedQty: Number(row.querySelector('[name="line_orderedQty"]').value || 0),
            unitCost: row.querySelector('[name="line_unitCost"]').value
          };
        }).filter(function(r) { return r.stockItemId && r.orderedQty > 0; });
        payload.items = rows;
        return server('saveSparePartOrder', payload);
      },
      receiveSparePartOrder: function(){
        const rows = Array.from(form.querySelectorAll('.recv-line-row')).map(function(row) {
          return {
            id: row.dataset.itemId,
            receiveQty: Number(row.querySelector('[name="recv_qty"]').value || 0)
          };
        });
        payload.items = rows;
        return server('receiveSparePartOrder', payload);
      },
      taskUpdate: function(){ return server('updateTaskByAdmin', payload); },
      quotationStatus: function(){ return server('updateQuotationStatus', payload); },
      orderStatus: function(){ return server('updatePurchaseOrderStatus', payload); },
      user: function(){ return server('saveUser', payload); }
    };
    if (!handlers[action]) return;
    const submit = submitter || form.querySelector('[type="submit"]');
    const origText = submit ? submit.textContent : 'บันทึก';
    if (submit) { submit.disabled = true; submit.textContent = 'กำลังบันทึก...'; }
    handlers[action]().then(function(){
      closeModal(false);
      toast('บันทึกข้อมูลเรียบร้อย', 'success');
      return refreshData();
    }).catch(function(error){
      if (submit) { submit.disabled = false; submit.textContent = origText; }
      toast(error.message, 'error');
    });
  }

  function refreshData() { document.getElementById('content').classList.add('is-loading'); loadApplication(); }

  function bomTargetOptionsHtml(selectedValue, includeEmpty) {
    const sols = (state.data.webSolutions || []).map(function(s) {
      const val = 'SOLUTION:' + s.id;
      return '<option value="' + val + '" ' + (selectedValue === val ? 'selected' : '') + '>เครื่องจักร/โซลูชัน: ' + esc(s.name) + '</option>';
    }).join('');
    const prods = (state.data.webProducts || []).map(function(p) {
      const val = 'PRODUCT:' + p.id;
      return '<option value="' + val + '" ' + (selectedValue === val ? 'selected' : '') + '>สินค้า: ' + esc(p.name) + '</option>';
    }).join('');
    return (includeEmpty ? '<option value="">-- ไม่ผูกสูตร BOM --</option>' : '') +
      (sols ? '<optgroup label="เครื่องจักร / โซลูชัน">' + sols + '</optgroup>' : '') +
      (prods ? '<optgroup label="สินค้า / อุปกรณ์">' + prods + '</optgroup>' : '');
  }

  function projectHandoverFieldsHtml(project, isFormGrid) {
    const p = project || {};
    const users = state.data.users || [];
    const pmId = p.projectManagerId || (users[0] ? users[0].id : '');
    const receiverId = p.assigneeUserId || pmId;
    const isHo = Boolean(p.isHandedOver) ? '1' : '0';
    const succId = p.handoverToUserId || '';
    const splitVal = String(p.handoverKpiSplit !== undefined && p.handoverKpiSplit !== null ? p.handoverKpiSplit : 70);
    const pmOpts = optionList(users, 'id', employeeLabel, pmId);
    const recOpts = optionList(users, 'id', employeeLabel, receiverId);
    const succOpts = '<option value="">-- เลือกผู้รับช่วงต่อโครงการ --</option>' + optionList(users, 'id', employeeLabel, succId);
    const hoOpts = '<option value="0" ' + (isHo === '0' ? 'selected' : '') + '>ไม่ส่งต่อ (ผู้ดูแล/ผู้รับโครงการดูแลเอง)</option><option value="1" ' + (isHo === '1' ? 'selected' : '') + '>ส่งต่อโครงการ (ระบุผู้รับช่วงต่อ + แบ่ง KPI)</option>';
    const splitOpts = [
      ['100', '100% — โอน KPI ทั้งหมดให้ผู้รับช่วงต่อ'],
      ['70', '70% — ผู้รับช่วงต่อ 70% / ผู้ดูแลเดิม 30%'],
      ['50', '50% — แบ่งครึ่ง 50% / 50%'],
      ['30', '30% — ผู้รับช่วงต่อช่วยเสริม 30% / ผู้ดูแลเดิม 70%']
    ].map(function(opt) {
      return '<option value="' + opt[0] + '" ' + (splitVal === opt[0] ? 'selected' : '') + '>' + esc(opt[1]) + '</option>';
    }).join('');

    const inner =
      '<div class="pd-quick-grid">' +
        '<div class="form-group"><label>ผู้ดูแลโครงการ (PM)</label><select name="projectManagerId" required>' + pmOpts + '</select></div>' +
        '<div class="form-group"><label>ผู้รับโครงการหลัก</label><select name="assigneeUserId">' + recOpts + '</select></div>' +
        '<div class="form-group"><label>ส่งต่อโครงการให้ผู้อื่นหรือไม่</label><select name="isHandedOver">' + hoOpts + '</select></div>' +
      '</div>' +
      '<div id="handoverFieldsWrap" class="pd-handover-box" style="margin-top:10px;" ' + (isHo === '1' ? '' : 'hidden') + '>' +
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">' +
          '<strong style="font-size:12.5px;color:#92400E;">🔁 ข้อมูลการส่งต่อ / ผู้รับช่วงต่อโครงการ (มีผลต่อ KPI)</strong>' +
          '<small class="muted">คะแนนโครงการจะแบ่งตามสัดส่วนที่กำหนดไปยัง Scorecard ของผู้รับช่วงต่อ</small>' +
        '</div>' +
        '<div class="pd-quick-grid">' +
          '<div class="form-group"><label>ผู้รับช่วงต่อโครงการ *</label><select name="handoverToUserId">' + succOpts + '</select></div>' +
          '<div class="form-group"><label>สัดส่วน KPI ให้ผู้รับช่วงต่อ</label><select name="handoverKpiSplit">' + splitOpts + '</select></div>' +
          '<div class="form-group"><label>หมายเหตุการส่งต่อ</label><input name="handoverNote" type="text" value="' + esc(p.handoverNote || '') + '" placeholder="เช่น ส่งต่อทีมหน้างานติดตั้ง/ทดสอบ"></div>' +
        '</div>' +
      '</div>';

    return isFormGrid ? ('<div class="form-group full">' + inner + '</div>') : inner;
  }

  function openProjectModal(options) {
    const opts = options || {};
    const fromQtId = opts.fromQtId ? String(opts.fromQtId) : '';
    const initialStatuses = state.data.projectStatus.filter(function(status) { return status !== 'DELIVERED'; });
    const bomModeOpts = '<option value="">อัตโนมัติตามสถานะ (วางแผน=จอง / กำลังดำเนินการ=หักสต๊อก)</option><option value="RESERVE">จองอะไหล่ตาม BOM ทันที</option><option value="ISSUE">เบิกหักอะไหล่ในคลังทันที</option><option value="NONE">ยังไม่จัดการอะไหล่อัตโนมัติ</option>';
    const aiBar = '<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:10px;padding:10px 12px;margin-bottom:14px;border-radius:10px;background:linear-gradient(135deg,#eff6ff,#f5f3ff);border:1px solid #bfdbfe;">' +
      '<div style="font-size:13px;color:#1e3a8a;">' +
        '<strong>' + (fromQtId ? ('สร้างโครงการจากใบเสนอราคา #' + esc(fromQtId)) : 'ผู้ช่วยสร้างโครงการอัจฉริยะ') + '</strong><br>' +
        '<span id="aiAutofillStatus" style="font-size:12px;color:#475569;">กดปุ่มด้านขวาเพื่อให้ Typhoon AI วิเคราะห์และกรอกข้อมูลครบทุกช่อง</span>' +
      '</div>' +
      '<button type="button" class="button" data-action="ai-autofill-project" style="background:linear-gradient(135deg,#2563eb,#7c3aed);border-color:#2563eb;white-space:nowrap;">✨ AI กรอกอัตโนมัติทุกช่อง</button>' +
    '</div>';
    const qtHidden = fromQtId
      ? '<input type="hidden" name="from_qt_id" value="' + esc(fromQtId) + '"><input type="hidden" name="sourceType" value="QUOTATION"><input type="hidden" name="sourceRefId" value="' + esc(fromQtId) + '">'
      : '<input type="hidden" name="from_qt_id" value="">';
    const jobCatOpts = '<option value="PROJECT">Project (P)</option><option value="MACHINE_PART">Machine Part (M)</option><option value="TRADING">Trading (T)</option>';
    openModal('สร้างโครงการ / งานใหม่', '<form data-form="project">' + qtHidden + aiBar + '<div class="form-grid">' + selectField('jobCategory','หมวดงาน (P/M/T)', jobCatOpts, true) + field('jobCode','รหัสงาน (เว้นว่าง = Auto รีเซ็ตทุกเดือน)', 'text') + field('name','ชื่อโครงการ / ชิ้นงาน', 'text', '', true) + field('drawingNo','Drawing No.', 'text') + field('customerName','ลูกค้า', 'text', '', true) + field('poNumber','PO No. ลูกค้า', 'text') + field('poDate','PO Date', 'date') + field('foremanName','Foreman (ผู้คุมงาน)', 'text') + field('projectType','ประเภทงานย่อย', 'text') + selectField('status','สถานะ', enumOptions(initialStatuses, state.data.labels.PROJECT_STATUS, 'PLANNING'), true) + selectField('priority','ความสำคัญ', enumOptions(state.data.priorities, {LOW:'ต่ำ',MEDIUM:'ปานกลาง',HIGH:'สูง',CRITICAL:'เร่งด่วน'}, 'MEDIUM')) + projectHandoverFieldsHtml(null, true) + field('source','แหล่งที่มาของงาน', 'text') + selectField('bomTarget','เครื่องจักร / สินค้าที่ผลิต (BOM)', bomTargetOptionsHtml('', true)) + selectField('bomMode','การจัดการอะไหล่ตาม BOM', bomModeOpts) + field('startDate','วันเริ่ม', 'date') + field('dueDate','กำหนดส่ง', 'date', '', true) + field('actualDeliveryDate','วันส่งจริง', 'date') + field('quantity','จำนวนผลิต', 'number', '1') + field('unit','หน่วย', 'text', 'ชิ้น') + field('budget','มูลค่างาน / งบประมาณ (บาท)', 'number') + field('estimatedHours','ชั่วโมงประมาณการ', 'number') + textarea('description','รายละเอียดงาน', true, 'full') + '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function modalAiAssistBarHtml(actionName, title, placeholder) {
    return '<div class="pd-ai-box" style="margin:14px 20px 0;">' +
      '<div class="pd-ai-head">' +
        '<div class="pd-ai-title"><span>✨</span><span>' + esc(title) + '</span></div>' +
        '<small id="modalAiStatus" class="muted">พิมพ์คำสั่งสั้นๆ แล้วให้ Typhoon AI ช่วยเขียนหรือปรับค่าในฟอร์ม</small>' +
      '</div>' +
      '<div class="pd-ai-input-row">' +
        '<input type="text" id="modalAiInstruction" placeholder="' + esc(placeholder) + '">' +
        '<button type="button" class="button" data-action="' + esc(actionName) + '">✨ AI ช่วยเขียน/ปรับค่า</button>' +
      '</div>' +
    '</div>';
  }

  function openProjectUpdateModal(projectId) {
    const project = state.data.projects.find(function(item) { return item.id === projectId; });
    if (!project) return;
    const projTasks = (state.data.myTasks || []).filter(function(t) { return t.projectId === projectId; });
    const standardStatuses = state.data.projectStatus.filter(function(status) { return status !== 'DELIVERED'; });
    const isDelivered = project.status === 'DELIVERED';
    const statusField = isDelivered
      ? '<input type="hidden" name="status" value="DELIVERED"><div class="form-group"><label>สถานะโครงการ</label><input value="ส่งงานให้ลูกค้าแล้ว" disabled></div>'
      : selectField('status','สถานะโครงการ', enumOptions(standardStatuses, state.data.labels.PROJECT_STATUS, project.status), true);
    const curBomTarget = (project.bomTargetType && project.bomTargetId) ? (project.bomTargetType + ':' + project.bomTargetId) : '';
    const autoDeductOpts = '<option value="1" ' + (Number(project.bomAutoDeduct ?? 1) === 1 ? 'selected' : '') + '>เปิดใช้งาน (หักสต๊อกอัตโนมัติเมื่อสถานะเป็น กำลังดำเนินการ)</option><option value="0" ' + (Number(project.bomAutoDeduct ?? 1) === 0 ? 'selected' : '') + '>ปิด (กดเบิกเองภายหลัง)</option>';
    const canDeliver = Number(project.progress || 0) >= 100;
    const progressField = projTasks.length
      ? '<div class="form-group"><label>ความคืบหน้าโครงการ (%)</label><input value="' + number(project.progress) + '% (คำนวณจาก Task)" disabled></div>'
      : '<div class="form-group"><label>ความคืบหน้าโครงการ (%)</label><input name="progress" type="number" min="0" max="100" value="' + number(project.progress || 0) + '"></div>';
    const deliverySection = isDelivered
      ? '<div class="delivery-section full"><h3>ส่งงานให้ลูกค้า</h3><p>ส่งงานให้ลูกค้าแล้วเมื่อ ' + formatDate(project.deliveryDate) + '</p>' + field('deliveryDate','วันที่ส่งให้ลูกค้า', 'date', project.deliveryDate) + '</div>'
      : '<div class="delivery-section full"><h3>ส่งงานให้ลูกค้า</h3><p>ความคืบหน้าปัจจุบัน: <strong>' + number(project.progress) + '%</strong> ต้องครบ 100% จึงส่งงานได้</p>' + field('deliveryDate','วันที่ส่งให้ลูกค้า', 'date', project.deliveryDate) + (canDeliver ? '<button type="submit" name="markDelivered" value="true" class="button">บันทึกและส่งงานให้ลูกค้า</button>' : '<button type="button" class="button" disabled>ส่งงานให้ลูกค้าได้เมื่อครบ 100%</button>') + '</div>';
    const aiBar = modalAiAssistBarHtml('ai-assist-project-update', 'Typhoon AI ช่วยปรับค่า & เขียนรายละเอียดโครงการ', 'เช่น คืบหน้า 60% หรือ ส่งต่อโครงการให้ช่างสมชายรับช่วงต่อ KPI 70%');
    openModal('อัปเดตโครงการ: ' + esc(project.name), '<form data-form="projectUpdate"><input type="hidden" name="id" value="' + esc(project.id) + '">' + aiBar + '<div class="form-grid">' +
      field('name','ชื่อโครงการ', 'text', project.name, true) + field('drawingNo','Drawing No.', 'text', project.drawingNo) + field('customerName','ลูกค้า', 'text', project.customerName, true) + field('projectType','ประเภทงาน', 'text', project.projectType) +
      statusField + selectField('priority','ความสำคัญ', enumOptions(state.data.priorities, {LOW:'ต่ำ',MEDIUM:'ปานกลาง',HIGH:'สูง',CRITICAL:'เร่งด่วน'}, project.priority), true) + progressField + field('source','แหล่งที่มาของงาน', 'text', project.source) +
      projectHandoverFieldsHtml(project, true) +
      selectField('bomTarget','เครื่องจักร / สินค้าที่ผลิต (BOM)', bomTargetOptionsHtml(curBomTarget, true)) + selectField('bomAutoDeduct','หักอะไหล่อัตโนมัติเมื่อ ACTIVE', autoDeductOpts) +
      field('startDate','วันเริ่ม', 'date', project.startDate) + field('dueDate','กำหนดส่ง', 'date', project.dueDate, true) + field('quantity','จำนวนผลิต', 'number', project.quantity) + field('unit','หน่วย', 'text', project.unit || 'ชิ้น') + field('budget','งบประมาณ (ไม่บังคับ)', 'number', project.budget) + field('currency','สกุลเงิน', 'text', project.currency || 'THB') +
      field('estimatedHours','ชั่วโมงประมาณการ', 'number', project.estimatedHours) + field('driveFolderUrl','ลิงก์ Google Drive', 'url', project.driveFolderUrl) + textareaValue('description','รายละเอียดงาน', project.description, false, 'full') + deliverySection +
      '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึกการแก้ไข</button></div></form>');
  }

  function openTaskUpdateModal(taskId) {
    const task = state.data.myTasks.find(function(item){ return item.id === taskId; }); if (!task) return;
    const hasTarget = Number(task.targetQuantity || 0) > 0;
    const productionFields = hasTarget
      ? '<div class="form-group"><label>เป้าหมาย</label><input value="' + number(task.targetQuantity) + ' ' + esc(task.unit || 'ชิ้น') + '" disabled></div><div class="form-group"><label>ทำแล้วสะสม</label><input value="' + number(task.completedQuantity) + ' / ' + number(task.targetQuantity) + ' ' + esc(task.unit || 'ชิ้น') + ' (' + number(task.progress) + '%)" disabled></div>' + field('quantityCompletedAdded','จำนวนที่ทำเพิ่มวันนี้', 'number', '0', false) + field('actualHoursAdded','เพิ่มชั่วโมงทำงาน', 'number', '0')
      : field('progress','ความคืบหน้า (%)', 'number', task.progress, true) + field('actualHoursAdded','เพิ่มชั่วโมงทำงาน', 'number', '0');
    const reporterOptions = optionList(state.data.users, 'id', employeeLabel, task.assigneeId);
    const aiBar = modalAiAssistBarHtml('ai-assist-task-update', 'Typhoon AI ช่วยเขียนบันทึก & ปรับค่าความคืบหน้า Task', 'เช่น ทำได้ 60% ใช้เวลาไป 3 ชม. หรือ ติดปัญหาสายไฟไม่พอต้องรอเบิก');
    openModal('บันทึกความคืบหน้า: ' + esc(task.title), '<form data-form="taskUpdate"><input type="hidden" name="id" value="' + esc(task.id) + '">' + aiBar + '<div class="form-grid">' + selectField('reportedByUserId','ผู้ปฏิบัติงานที่แจ้งความคืบหน้า', reporterOptions, true) + selectField('status','สถานะ', enumOptions(state.data.taskStatus, state.data.labels.TASK_STATUS, task.status), true) + productionFields + '<div class="form-group full"><small class="muted">Admin เป็นผู้บันทึกข้อมูลตามที่ผู้ปฏิบัติงานแจ้ง หากงานมีเป้าหมายเป็นจำนวนชิ้น ระบบจะคำนวณ % จากจำนวนที่ทำสะสมให้อัตโนมัติ</small></div>' + textarea('note','รายละเอียดที่ผู้ปฏิบัติงานแจ้ง', false, 'full') + textarea('blockerSummary','หากติดปัญหา โปรดระบุสาเหตุ', false, 'full') + '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function openTaskModal(defaultProjectId) {
    const projectOptions = optionList(state.data.projects, 'id', function(project){ return project.name + ' - ' + project.customerName; }, defaultProjectId || '');
    const employeeOptions = optionList(state.data.users, 'id', employeeLabel);
    const targetProj = defaultProjectId ? (state.data.projects || []).find(function(p){ return p.id === defaultProjectId; }) : null;
    const aiBar = modalAiAssistBarHtml('ai-assist-task-create', 'Typhoon AI ช่วยออกแบบ & กรอกข้อมูล Task', 'เช่น งานเดินสายไฟตู้คอนโทรลและทดสอบระบบ 2 วัน');
    openModal('เพิ่ม Task', '<form data-form="task">' + aiBar + '<div class="form-grid">' + selectField('projectId','โครงการ', projectOptions, true) + field('title','ชื่องาน', 'text', '', true) + field('phase','Phase', 'text') + selectField('assigneeId','ผู้รับผิดชอบ', employeeOptions, true) + field('startDate','วันเริ่ม', 'date', targetProj ? targetProj.startDate : '') + field('dueDate','กำหนดส่ง', 'date', targetProj ? targetProj.dueDate : '', true) + selectField('priority','ความสำคัญ', enumOptions(state.data.priorities, {LOW:'ต่ำ',MEDIUM:'ปานกลาง',HIGH:'สูง',CRITICAL:'เร่งด่วน'}, 'MEDIUM')) + field('estimatedHours','ชั่วโมงประมาณการ', 'number') + field('targetQuantity','เป้าหมายจำนวนผลิต', 'number', '0') + field('unit','หน่วย', 'text', targetProj && targetProj.unit ? targetProj.unit : 'ชิ้น') + textarea('description','รายละเอียดงาน', false, 'full') + '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function openStockItemModal(itemId) {
    const existing = itemId ? (state.data.stockItems || []).find(function(i) { return i.id === itemId; }) : null;
    const isEdit = Boolean(existing);
    const groups = state.data.stockGroups || ['FINISHED_PRODUCT', 'SPARE_PART', 'RAW_MATERIAL', 'CONSUMABLE'];
    const groupLabels = (state.data.labels && state.data.labels.STOCK_GROUPS) || {};
    const defaultGroup = existing ? (existing.itemGroup || 'SPARE_PART') : (['FINISHED_PRODUCT','SPARE_PART','RAW_MATERIAL','CONSUMABLE'].indexOf(state.stockTab) > -1 ? state.stockTab : 'SPARE_PART');
    const allCats = [];
    const catMap = state.data.stockCategories || {};
    Object.keys(catMap).forEach(function(k) { (catMap[k] || []).forEach(function(c) { if (allCats.indexOf(c) === -1) allCats.push(c); }); });
    const datalist = '<datalist id="stockCatSuggestions">' + allCats.map(function(c) { return '<option value="' + esc(c) + '">'; }).join('') + '</datalist>';

    openModal(isEdit ? 'แก้ไขรายการคลัง: ' + esc(existing.itemCode) : 'เพิ่มรายการสินค้า / อะไหล่',
      '<form data-form="' + (isEdit ? 'stockItemUpdate' : 'stockItem') + '">' +
      (isEdit ? '<input type="hidden" name="id" value="' + esc(existing.id) + '">' : '') +
      '<div class="form-grid">' +
      (isEdit ? '<div class="form-group"><label>รหัสสินค้า / อะไหล่</label><input value="' + esc(existing.itemCode) + '" disabled></div>' : field('itemCode','รหัสสินค้า / อะไหล่', 'text', '', true)) +
      selectField('itemGroup', 'กลุ่มหลัก', enumOptions(groups, groupLabels, defaultGroup), true) +
      field('name','ชื่อสินค้า / อะไหล่', 'text', existing ? existing.name : '', true) +
      '<div class="form-group"><label>หมวดหมู่ย่อย</label><input name="category" list="stockCatSuggestions" value="' + esc(existing ? existing.category : '') + '">' + datalist + '</div>' +
      field('brand','ยี่ห้อ', 'text', existing ? existing.brand : '') +
      field('model','รุ่น', 'text', existing ? existing.model : '') +
      field('specification','Specification', 'text', existing ? existing.specification : '') +
      field('unit','หน่วยนับ', 'text', existing ? existing.unit : 'ชิ้น', true) +
      field('location','ตำแหน่งเก็บ', 'text', existing ? existing.location : '') +
      field('defaultSupplier','ซัพพลายเออร์เริ่มต้น', 'text', existing ? existing.defaultSupplier : '') +
      field('unitCost','ราคาทุนต่อหน่วย (฿)', 'number', existing ? existing.unitCost : '0') +
      (isEdit ? '' : field('openingQuantity','ยอดตั้งต้น', 'number', '0')) +
      field('minimumStock','Minimum Stock', 'number', existing ? existing.minimumStock : '0') +
      field('reorderQty','จำนวนสั่งเติมอัตโนมัติ (Reorder Qty)', 'number', existing ? existing.reorderQty : '0') +
      textareaValue('note','หมายเหตุ', existing ? existing.note : '', false, 'full') +
      '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function openBomItemModal(preTarget, preStockId, preQty, preNote) {
    const itemOptions = optionList(state.data.stockItems || [], 'id', function(item){ return item.itemCode + ' - ' + item.name + ' (' + item.unit + ')'; }, preStockId || '');
    openModal('กำหนดสูตรอะไหล่ต่อเครื่องจักร / สินค้า (BOM)',
      '<form data-form="bomItem"><div class="form-grid">' +
      '<div class="form-group full"><label>เครื่องจักร / สินค้าที่ผลิต</label><select name="bomTarget" required onchange="var p=this.value.split(\':\');this.form.targetType.value=p[0]||\'\';this.form.targetId.value=p[1]||\'\';">' + bomTargetOptionsHtml(preTarget || '', false) + '</select>' +
      '<input type="hidden" name="targetType" value="' + esc((preTarget || '').split(':')[0] || '') + '"><input type="hidden" name="targetId" value="' + esc((preTarget || '').split(':')[1] || '') + '"></div>' +
      selectField('stockItemId', 'อะไหล่ / วัตถุดิบที่ใช้', itemOptions, true) +
      field('qtyPerUnit', 'จำนวนที่ใช้ต่อ 1 เครื่อง/ชิ้น', 'number', preQty || '1', true) +
      field('note', 'หมายเหตุ (เช่น ตำแหน่งประกอบ)', 'text', preNote || '', false, 'full') +
      '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึกสูตร BOM</button></div></form>');
    const form = document.querySelector('#modalRoot form[data-form="bomItem"]');
    if (form) {
      const sel = form.querySelector('[name="bomTarget"]');
      if (sel && sel.value) {
        const parts = sel.value.split(':');
        form.targetType.value = parts[0] || '';
        form.targetId.value = parts[1] || '';
      }
    }
  }

  function buildSpoLineRowHtml() {
    const itemOptions = optionList(state.data.stockItems || [], 'id', function(item){ return item.itemCode + ' - ' + item.name + ' (เหลือ ' + number(item.quantityOnHand) + ' ' + item.unit + ')'; });
    return '<div class="spo-line-row" style="display:grid;grid-template-columns:2fr 1fr 1fr auto;gap:8px;align-items:end;margin-bottom:8px;">' +
      '<div class="form-group"><label>อะไหล่</label><select name="line_stockItemId" required>' + itemOptions + '</select></div>' +
      '<div class="form-group"><label>จำนวนสั่ง</label><input type="number" name="line_orderedQty" min="1" value="10" required></div>' +
      '<div class="form-group"><label>ราคา/หน่วย (฿)</label><input type="number" name="line_unitCost" min="0" step="0.01" value="0"></div>' +
      '<button type="button" class="button danger small" data-action="remove-spo-line">×</button>' +
    '</div>';
  }

  function openSparePartOrderModal() {
    const typeLabels = (state.data.labels && state.data.labels.SPARE_PART_ORDER_TYPES) || { REQUISITION: 'ใบขอเบิก / ขอซื้อ (PR)', SUPPLIER_PO: 'ใบสั่งซื้อซัพพลายเออร์ (PO)' };
    const projectOptions = '<option value="">-- เติมสต๊อกกลาง (ไม่ระบุโครงการ) --</option>' + optionList(state.data.projects || [], 'id', function(p){ return p.name; });
    openModal('สร้างใบขอเบิก-สั่งซื้ออะไหล่ (PR / Supplier PO)',
      '<form data-form="sparePartOrder"><div class="form-grid">' +
      selectField('orderType', 'ประเภทเอกสาร', enumOptions(['REQUISITION', 'SUPPLIER_PO'], typeLabels, 'SUPPLIER_PO'), true) +
      selectField('status', 'สถานะเริ่มต้น', '<option value="REQUESTED">รออนุมัติ / ขอสั่งซื้อ</option><option value="ORDERED">สั่งซื้อแล้ว (รอรับของ)</option><option value="DRAFT">ร่าง</option>', true) +
      field('supplierName', 'ซัพพลายเออร์ / ร้านค้า', 'text', '') +
      field('expectedDate', 'กำหนดรับของ', 'date', '') +
      selectField('projectId', 'อ้างอิงโครงการ (ถ้ามี)', projectOptions) +
      field('note', 'หมายเหตุ', 'text', '') +
      '<div class="form-group full"><div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;"><label style="margin:0;">รายการอะไหล่ที่สั่งซื้อ</label><button type="button" class="button secondary small" data-action="add-spo-line">+ เพิ่มรายการ</button></div><div id="spoLinesContainer">' + buildSpoLineRowHtml() + '</div></div>' +
      '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึกใบสั่งซื้อ</button></div></form>');
  }

  function openReceiveSparePartOrderModal(orderId) {
    const order = (state.data.sparePartOrders || []).find(function(o) { return o.id === orderId; });
    if (!order) return;
    const rowsHtml = (order.items || []).map(function(it) {
      const remaining = Math.max(0, Number(it.orderedQty) - Number(it.receivedQty));
      return '<tr class="recv-line-row" data-item-id="' + esc(it.id) + '">' +
        '<td><code class="dr-code">' + esc(it.itemCode) + '</code> <strong>' + esc(it.itemName) + '</strong></td>' +
        '<td>' + number(it.orderedQty) + ' ' + esc(it.unit) + '</td>' +
        '<td>' + number(it.receivedQty) + ' ' + esc(it.unit) + '</td>' +
        '<td><input type="number" name="recv_qty" min="0" max="' + remaining + '" step="1" value="' + remaining + '" style="width:100px;border:1px solid var(--line);border-radius:6px;padding:6px 8px;"> ' + esc(it.unit) + '</td>' +
      '</tr>';
    }).join('');

    openModal('รับอะไหล่เข้าคลัง (RECEIVE): ' + esc(order.poNumber),
      '<form data-form="receiveSparePartOrder"><input type="hidden" name="id" value="' + esc(order.id) + '">' +
      '<div class="panel-body" style="padding:16px 20px;">' +
      '<p class="muted" style="margin:0 0 12px;">ซัพพลายเออร์: <strong>' + esc(order.supplierName || '-') + '</strong> · ระบบจะสร้างรายการรับเข้า (RECEIVE) และอัปเดตยอดสต๊อกคงเหลือทันที</p>' +
      '<div class="table-wrap"><table class="data-table"><thead><tr><th>รายการอะไหล่</th><th>สั่งซื้อ</th><th>รับแล้ว</th><th>จำนวนรับเข้าครั้งนี้</th></tr></thead><tbody>' + rowsHtml + '</tbody></table></div>' +
      '<div class="form-group" style="margin-top:12px;"><label>หมายเหตุการตรวจรับ</label><input name="note" type="text" placeholder="เช่น ตรวจรับครบถ้วน สภาพปกติ"></div>' +
      '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">📥 ยืนยันรับเข้าคลัง (RECEIVE)</button></div></form>');
  }

  function openStockTransactionModal(preselectedItemId, preselectedType, preselectedProjectId) {
    const itemOptions = optionList(state.data.stockItems, 'id', function(item){ return item.itemCode + ' - ' + item.name + ' (เหลือ ' + number(item.quantityOnHand) + ')'; }, preselectedItemId || '');
    const projectOptions = '<option value="">-- ไม่ระบุโครงการ --</option>' + optionList(state.data.projects, 'id', function(p){ return p.name; }, preselectedProjectId || '');
    const employeeOptions = '<option value="">-- ไม่ระบุผู้เบิก/ผู้รับ --</option>' + optionList(state.data.users, 'id', employeeLabel);
    openModal('รับเข้า / เบิกสินค้า & อะไหล่', '<form data-form="stockTransaction"><div class="form-grid">' + selectField('stockItemId','รายการสินค้า / อะไหล่', itemOptions, true) + selectField('transactionType','ประเภทรายการ', enumOptions(state.data.stockTransactionTypes, state.data.labels.STOCK_TRANSACTION_TYPES, preselectedType || 'ISSUE_PROJECT'), true) + field('quantity','จำนวน', 'number', '', true) + selectField('projectId','โครงการปลายทาง', projectOptions) + selectField('requestedByUserId','ผู้เบิก/ผู้รับ', employeeOptions) + field('purpose','วัตถุประสงค์', 'text') + textarea('note','หมายเหตุ', false, 'full') + '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function openStockTransactionDetailModal(transactionId) {
    const row = (state.data.stockTransactions || []).find(function(item) { return item.id === transactionId; });
    if (!row) return;
    const outbound = ['ISSUE_PROJECT','ISSUE_INTERNAL','ISSUE_CUSTOMER','SALE'].includes(row.transactionType);
    const details = [
      ['วันเวลา', formatDateTime(row.createdAt)],
      ['ประเภทรายการ', statusPill(row.transactionType)],
      ['ชิ้นงาน/Product', '<strong>' + esc(row.itemName) + '</strong><br><small class="muted">' + esc(row.itemCode) + '</small>'],
      ['จำนวน', '<span class="' + (outbound ? 'stock-out' : 'stock-in') + '">' + (outbound ? '-' : '+') + number(row.quantity) + ' ' + esc(row.unit) + '</span>'],
      ['โครงการปลายทาง', esc(row.projectName || '-')],
      ['วัตถุประสงค์การเบิก/รับเข้า', esc(row.purpose || '-')],
      ['ผู้เบิก / ผู้รับ', esc(row.requestedByName || '-')],
      ['ผู้ทำรายการ', esc(row.issuedByName || row.issuedByEmail || '-')],
      ['หมายเหตุ', esc(row.note || '-')]
    ];
    openModal('รายละเอียดรายการชิ้นงาน/Product', '<div class="panel-body"><table class="data-table"><tbody>' + details.map(function(detail) { return '<tr><th style="width:38%">' + detail[0] + '</th><td>' + detail[1] + '</td></tr>'; }).join('') + '</tbody></table></div><div class="modal-footer"><button type="button" class="button" data-action="close-modal">ปิด</button></div>');
  }

  function roleAccessLabels() {
    return {
      ADMIN: 'Master Admin (สิทธิ์เต็มทุกเมนู)',
      PROGRAMMER: 'Programmer (สิทธิ์ระบบ & พัฒนาเต็มรูปแบบ)',
      PROJECT_MANAGER: 'Project Manager (โครงการ, งาน, Stock, KPI)',
      TEAM_LEADER: 'Team Leader (โครงการ, งาน, KPI)',
      STORE: 'Store Responsible (Dashboard, Stock, ออเดอร์)',
      STAFF: 'Staff / Technician (Dashboard และงานตนเอง)'
    };
  }

  function openUserModal(userId) {
    const existing = userId ? (state.data.users || []).find(function(u) { return u.id === userId; }) : null;
    const isEdit = Boolean(existing);
    const title = isEdit ? 'แก้ไขผู้ปฏิบัติงานและสิทธิ์เข้าถึง' : 'เพิ่มผู้ปฏิบัติงาน';
    const roles = state.data.roles || ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER', 'STORE', 'STAFF'];
    const roleOptions = enumOptions(roles, roleAccessLabels(), existing ? existing.role : 'STAFF');
    const posOptions = enumOptions(state.data.positions || [], {}, existing ? existing.position : 'ช่างเทคนิค');
    const activeOptions = '<option value="1" ' + (!existing || existing.isActive !== false ? 'selected' : '') + '>ใช้งาน</option><option value="0" ' + (existing && existing.isActive === false ? 'selected' : '') + '>ปิดใช้งาน</option>';
    const passwordField = '<div class="form-group"><label>' + (isEdit ? 'รหัสผ่านใหม่ (เว้นว่างหากไม่เปลี่ยน)' : 'รหัสผ่านสำหรับเข้าสู่ระบบ (อย่างน้อย 8 ตัวอักษร)') + '</label><input name="password" type="password" minlength="8" placeholder="' + (isEdit ? 'เว้นว่างหากใช้รหัสผ่านเดิม' : 'อย่างน้อย 8 ตัวอักษร') + '" ' + (isEdit ? '' : 'required') + '></div>';
    openModal(title, '<form data-form="user">' + (isEdit ? '<input type="hidden" name="id" value="' + esc(existing.id) + '">' : '') + '<div class="form-grid">' +
      field('fullName', 'ชื่อ-นามสกุล', 'text', existing ? existing.fullName : '', true) +
      field('username', 'Username สำหรับล็อกอิน (เว้นว่างได้)', 'text', existing ? (existing.username || '') : '', false) +
      selectField('position', 'ตำแหน่ง', posOptions, true) +
      selectField('role', 'สิทธิ์เข้าถึงระบบ', roleOptions, true) +
      field('departmentName', 'แผนก', 'text', existing ? existing.departmentName : '') +
      field('email', 'อีเมลสำหรับเข้าสู่ระบบ', 'email', existing ? existing.email : '', true) +
      passwordField +
      (isEdit ? selectField('isActive', 'สถานะบัญชี', activeOptions, true) : '<input type="hidden" name="isActive" value="1">') +
      '<div class="form-group full"><small class="muted">บัญชีที่สร้างจะสามารถเข้าสู่ระบบที่ /backend-login ด้วย Username หรือ Email และเข้าถึงเมนูตามสิทธิ์ที่กำหนด</small></div>' +
      '</div><div class="modal-footer"><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function openModal(title, body) { document.getElementById('modalRoot').innerHTML = '<div class="modal-backdrop"><div class="modal"><div class="modal-header"><h2>' + title + '</h2><button class="close-button" data-action="close-modal">×</button></div>' + body + '</div></div>'; }
  function closeModal(clearProjectCtx) {
    document.getElementById('modalRoot').innerHTML = '';
    if (clearProjectCtx !== false) {
      state.activeProjectDetailId = null;
      state.projectAiDraft = null;
    }
  }
  function minMax100(val) { const n = Number(val); return Number.isNaN(n) ? 0 : Math.max(0, Math.min(100, Math.round(n))); }

  function openKpiDrilldownModal(email, name, userId) {
    const tasks = (state.data.myTasks || []).filter(function(t) {
      return String(t.assigneeEmail || '').toLowerCase() === String(email || '').toLowerCase();
    });
    const kpiRow = (state.kpiReport && state.kpiReport.rows || []).find(function(r) {
      return (userId && r.user && r.user.id === userId) || (r.user && String(r.user.email || '').toLowerCase() === String(email || '').toLowerCase());
    });
    const projItems = (kpiRow && kpiRow.projectItems) || [];

    const projTable = projItems.length
      ? '<h3 style="margin:0 0 8px;font-size:14px;color:var(--navy);">โครงการที่รับผิดชอบ / รับช่วงต่อ (' + projItems.length + ')</h3>' +
        '<table class="data-table" style="margin-bottom:16px;"><thead><tr><th>โครงการ</th><th>บทบาท / การส่งต่อ</th><th>น้ำหนัก KPI</th><th>กำหนดส่ง</th><th>สถานะ</th><th>%</th></tr></thead><tbody>' +
        projItems.map(function(p) {
          return '<tr><td><strong>' + esc(p.name) + '</strong></td><td>' + esc(p.roleLabel || '-') + '</td><td><strong>' + number(p.kpiWeightPct || 0) + '%</strong></td><td>' + formatDate(p.dueDate) + '</td><td>' + statusPill(p.status) + '</td><td>' + number(p.progress) + '%</td></tr>';
        }).join('') + '</tbody></table>'
      : '';

    const taskTable = tasks.length
      ? '<h3 style="margin:0 0 8px;font-size:14px;color:var(--navy);">รายการงาน (Tasks · ' + tasks.length + ')</h3>' +
        '<table class="data-table"><thead><tr><th>งาน</th><th>โครงการ</th><th>กำหนดส่ง</th><th>สถานะ</th><th>คืบหน้า</th></tr></thead><tbody>' +
        tasks.map(function(t) {
          return '<tr><td><strong>' + esc(t.title) + '</strong></td><td>' + esc(t.projectName || '-') + '</td><td>' + formatDate(t.dueDate) + '</td><td>' + statusPill(t.status) + '</td><td>' + number(t.progress) + '%</td></tr>';
        }).join('') + '</tbody></table>'
      : '<div class="empty">ไม่พบงาน (Task) ที่ผูกกับผู้ปฏิบัติงานนี้</div>';

    openModal('งานและโครงการต้นทาง KPI: ' + esc(name || email),
      '<div class="panel-body" style="padding:16px 20px;">' + projTable + taskTable + '</div>' +
      '<div class="modal-footer"><button type="button" class="button" data-action="close-modal">ปิด</button></div>');
  }

  function loadKpi() {
    const area = document.getElementById('kpiArea');
    if (!area) return;
    area.innerHTML = '<div class="panel"><div class="loading">กำลังคำนวณ KPI...</div></div>';
    server('getKpiReport').then(function(report) {
      state.kpiReport = report;
      const rows = report.rows || [];
      const avg = function(key) {
        if (!rows.length) return 0;
        return Math.round(rows.reduce(function(s, r) { return s + Number(r[key] || 0); }, 0) / rows.length);
      };
      const totalAssigned = rows.reduce(function(s, r) { return s + Number(r.assignedTasks || 0); }, 0);
      const totalDone = rows.reduce(function(s, r) { return s + Number(r.completedTasks || 0); }, 0);
      const totalProj = rows.reduce(function(s, r) { return s + Number(r.managedProjects || 0); }, 0);
      const totalHandover = rows.reduce(function(s, r) { return s + Number(r.handoverInCount || 0); }, 0);
      const avgScore = avg('score');
      const avgOnTime = avg('onTimeRate');
      const avgQual = avg('qualityRate');
      const avgUpdate = avg('updateScore');

      const summaryGrid = '<div class="kpi-6-grid">' +
        '<div class="dr-kpi-card"><div><div class="dr-kpi-label">ส่งมอบตรงเวลา (On-Time)</div><div class="dr-kpi-value">' + avgOnTime + '%</div><div class="dr-kpi-sub">จากงานที่ปิดแล้ว ' + number(totalDone) + ' งาน</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">schedule</span></div></div>' +
        '<div class="dr-kpi-card"><div><div class="dr-kpi-label">อัตราความสำเร็จ (Completion)</div><div class="dr-kpi-value">' + (totalAssigned ? Math.round((totalDone / totalAssigned) * 100) : 0) + '%</div><div class="dr-kpi-sub">' + number(totalDone) + ' / ' + number(totalAssigned) + ' งาน · ' + number(totalProj) + ' โครงการ</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">task_alt</span></div></div>' +
        '<div class="dr-kpi-card"><div><div class="dr-kpi-label">คุณภาพงาน (First-pass / No Rework)</div><div class="dr-kpi-value">' + avgQual + '%</div><div class="dr-kpi-sub">อ้างอิงสถานะ Rework</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">verified</span></div></div>' +
        '<div class="dr-kpi-card"><div><div class="dr-kpi-label">วินัยอัปเดตข้อมูลงาน/โครงการ</div><div class="dr-kpi-value">' + avgUpdate + '%</div><div class="dr-kpi-sub">รับช่วงต่อโครงการ ' + number(totalHandover) + ' รายการ</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">edit_note</span></div></div>' +
        '<div class="dr-kpi-card"><div><div class="dr-kpi-label">คะแนนรวม KPI เฉลี่ย</div><div class="dr-kpi-value" style="color:var(--green);">' + avgScore + '</div><div class="dr-kpi-sub">คำนวณรวม Task + โครงการ/ส่งต่อ</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">leaderboard</span></div></div>' +
        '<div class="dr-kpi-card"><div><div class="dr-kpi-label">สถานะรอบประเมิน</div><div class="dr-kpi-value" style="font-size:18px;color:var(--green);">เปิดรอบประเมิน</div><div class="dr-kpi-sub">พร้อมตรวจสอบงานและโครงการต้นทาง</div></div><div class="dr-kpi-icon"><span class="material-symbols-outlined">lock_open</span></div></div>' +
      '</div>';

      const tableCard = '<div class="panel"><div class="panel-header"><h3>ตารางคะแนน KPI รายบุคคล (DRD Staff Scorecard)</h3><small>รวมผล Task + ความรับผิดชอบโครงการและสัดส่วนการส่งต่อ · ทั้งหมด ' + rows.length + ' รายการ</small></div><div class="table-wrap"><table class="data-table"><thead><tr><th>พนักงาน</th><th>โครงการ (รับ/ส่งต่อ)</th><th>งานที่รับ / เสร็จ</th><th>ตรงเวลา</th><th>คุณภาพ</th><th>วินัยอัปเดต</th><th>คะแนนโครงการ</th><th>คะแนนรวม</th><th></th></tr></thead><tbody>' +
        (rows.map(function(row) {
          const u = row.user || {};
          const projSummary = (row.managedProjects || 0) + ' โครงการ' +
            ((row.handoverInCount || 0) > 0 ? (' <span class="pd-handover-pill">รับต่อ ' + row.handoverInCount + '</span>') : '') +
            ((row.handoverOutCount || 0) > 0 ? (' <span class="muted">(ส่งต่อ ' + row.handoverOutCount + ')</span>') : '');
          return '<tr><td><strong>' + esc(u.fullName || u.email) + '</strong><br><small class="muted">' + esc(roleLabel(u.role)) + '</small></td><td>' + projSummary + '</td><td>' + row.assignedTasks + ' / ' + row.completedTasks + '</td><td>' + row.onTimeRate + '%</td><td>' + row.qualityRate + '%</td><td>' + row.updateScore + '%</td><td>' + (row.managedProjects > 0 ? (row.projectScore + '') : '<span class="muted">-</span>') + '</td><td><span class="kpi-score">' + row.score + '</span></td><td><button type="button" class="button secondary small" data-action="kpi-drilldown" data-user-id="' + esc(u.id || '') + '" data-email="' + esc(u.email || '') + '" data-name="' + esc(u.fullName || u.email || '') + '">ดูต้นทาง</button></td></tr>';
        }).join('') || emptyRow(9, 'ยังไม่มีข้อมูล KPI')) +
        '</tbody></table></div></div>';

      area.innerHTML = summaryGrid + tableCard;
    }).catch(function(error) {
      area.innerHTML = '<div class="panel"><div class="empty">' + esc(error.message) + '</div></div>';
    });
  }

  function metric(label, value, note, tone){return '<div class="metric-card '+tone+'"><div class="metric-label">'+label+'</div><div class="metric-value">'+number(value)+'</div><div class="metric-note">'+note+'</div></div>';}
  function panel(title, body, meta){return '<section class="panel"><div class="panel-header"><h3>'+title+'</h3>'+meta+'</div><div class="panel-body">'+body+'</div></section>';}
  function listTasks(tasks, emptyText, canUpdate){return tasks.length?tasks.map(function(t){return '<div class="list-row"><span class="list-badge '+(t.status==='BLOCKED'?'badge-red':'badge-amber')+'"></span><div><strong>'+esc(t.title)+'</strong><p>'+esc(t.assigneeName || '')+(t.assigneeName ? ' · ' : '')+esc(t.projectName || '')+' · กำหนด '+formatDate(t.dueDate)+'</p></div>'+(canUpdate?'<button class="button small" data-action="update-task" data-id="'+esc(t.id)+'">อัปเดต</button>':'')+'</div>';}).join(''):'<div class="empty">'+emptyText+'</div>';}
  function renderWorkload(rows){
    if (!['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(state.data.user.role)) return '';
    const body = rows && rows.length ? rows.map(function(row){
      const tasks = (row.tasks || []).map(function(task){ return '<div class="list-row"><div><strong>'+esc(task.title)+'</strong><p>'+esc(task.projectName || '-')+' · '+statusPill(task.status)+' · '+quantitySummary(task)+'</p></div><button class="button small" data-action="update-task" data-id="'+esc(task.id)+'">อัปเดต</button></div>'; }).join('');
      return '<tr><td><strong>'+esc(row.fullName)+'</strong><br><small class="muted">'+esc(row.position || '-')+'</small></td><td>'+number(row.activeTasks)+'</td><td>'+number(row.runningTasks)+'</td><td>'+number(row.completedQuantity)+' / '+number(row.targetQuantity)+' ชิ้น</td><td><div class="workload-tasks">'+tasks+'</div></td></tr>';
    }).join('') : emptyRow(5, 'ยังไม่มีผู้ปฏิบัติงานที่ถือ Task อยู่');
    return '<section class="panel" style="margin-top:16px"><div class="panel-header"><h3>ภาระงานตามผู้ปฏิบัติงาน</h3><small>เฉพาะ Task ที่ยังไม่ปิด</small></div><div class="table-wrap"><table class="data-table"><thead><tr><th>ผู้ปฏิบัติงาน</th><th>งานที่ถือ</th><th>กำลังรัน</th><th>ผลผลิตสะสม</th><th>รายการงานและการอัปเดต</th></tr></thead><tbody>'+body+'</tbody></table></div></section>';
  }
  function listStock(items, emptyText){return items.length?items.map(function(i){return '<div class="list-row"><span class="list-badge badge-amber"></span><div><strong>'+esc(i.name)+'</strong><p>คงเหลือ '+number(i.quantityOnHand)+' / ขั้นต่ำ '+number(i.minimumStock)+' '+esc(i.unit)+'</p></div></div>';}).join(''):'<div class="empty">'+emptyText+'</div>';}
  function listProjectAssignments(projects){return projects && projects.length?projects.map(function(project){return '<div class="list-row"><span class="list-badge '+priorityBadge(project.priority)+'"></span><div><strong>ผู้ดูแล: '+esc(project.projectManagerName || 'ยังไม่ระบุ')+'</strong><p>งาน: <button type="button" class="link-btn" data-action="project-detail" data-id="'+esc(project.id)+'">'+esc(project.name)+'</button></p><p>เริ่ม '+formatDate(project.startDate)+' · สิ้นสุด '+formatDate(project.dueDate)+' · <span class="nowrap">ความสำคัญ '+priorityLabel(project.priority)+'</span></p></div></div>';}).join(''):'<div class="empty">ไม่มีโครงการที่อยู่ระหว่างดำเนินการ</div>';}

  function stockGroupCardHtml(groupKey, title, stats, subtitle) {
    const st = stats || { total: 0, low: 0 };
    return '<button type="button" class="stock-group-card" data-action="goto-stock-group" data-group="' + groupKey + '">' +
      '<small>' + title + '</small>' +
      '<strong class="tabular-nums">' + number(st.total || 0) + ' <span style="font-size:12px;font-weight:normal">รายการ</span></strong>' +
      '<span>' + (st.low > 0 ? ('<span style="color:var(--amber);font-weight:bold">⚠️ ใกล้หมด ' + st.low + '</span>') : subtitle) + '</span>' +
    '</button>';
  }

  function renderDashboardSales(quotations, orders) {
    const rows = [];
    (quotations || []).forEach(function(q) {
      const qtCode = q.quote_number || ('QT-' + String(q.id).padStart(5, '0'));
      rows.push('<div class="list-row"><div style="display:flex;gap:10px;"><span class="list-badge badge-amber"></span><div><strong><code class="dr-code">' + esc(qtCode) + '</code> · ' + esc(q.company || q.name) + '</strong><p>' + esc(q.solutionName || q.quote_type || 'คำขอใบเสนอราคา') + ' · ' + formatDate(q.created_at) + '</p></div></div><div style="display:flex;gap:6px;flex-wrap:wrap;"><a href="/backend/quotation-builder/' + q.id + '" class="button small">Canvas ส่งอีเมล</a><a href="/backend/view_quatation/' + q.id + '" class="button secondary small">ตรวจสอบ</a></div></div>');
    });
    (orders || []).forEach(function(o) {
      const poCode = o.order_number || ('PO-' + String(o.id).padStart(5, '0'));
      rows.push('<div class="list-row"><div style="display:flex;gap:10px;"><span class="list-badge badge-green"></span><div><strong><code class="dr-code">' + esc(poCode) + '</code> · ' + esc(o.first_name + ' ' + o.last_name) + '</strong><p>ยอด ฿' + number(o.total_cost) + ' · ' + formatDate(o.created_at) + '</p></div></div><div style="display:flex;gap:6px;flex-wrap:wrap;"><a href="/backend/purchaseorder/' + o.id + '/quotation-builder" class="button small">Canvas ส่งอีเมล</a><a href="/backend/purchaseorder_view/' + o.id + '" class="button secondary small">ดูออเดอร์</a></div></div>');
    });
    return rows.length ? rows.slice(0, 5).join('') : '<div class="empty">ไม่มีใบเสนอราคาหรือออเดอร์รอดำเนินการ</div>';
  }

  function openProjectDetailModal(projectId) {
    const project = (state.data.projects || []).find(function(p) { return p.id === projectId; });
    if (!project) return;
    state.activeProjectDetailId = projectId;
    state.projectAiDraft = null;

    const tasks = (state.data.myTasks || []).filter(function(t) { return t.projectId === projectId; });
    const reservations = (state.data.projectReservations || []).filter(function(r) { return r.projectId === projectId && r.status !== 'CANCELLED'; });
    const bomTx = (state.data.stockTransactions || []).filter(function(tx) { return tx.projectId === projectId; });
    const role = state.data.user.role;
    const canEdit = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER'].includes(role);
    const canQuickUpdate = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);
    const canAddTask = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'TEAM_LEADER'].includes(role);
    const canStock = ['ADMIN', 'PROGRAMMER', 'PROJECT_MANAGER', 'STORE'].includes(role);
    const bomLabels = (state.data.labels && state.data.labels.BOM_STATUS) || {};
    const resLabels = (state.data.labels && state.data.labels.RESERVATION_STATUS) || {};
    const projStatuses = state.data.projectStatus || ['PLANNING', 'ACTIVE', 'ON_HOLD', 'DELIVERED', 'COMPLETED', 'CANCELLED'];
    const projEditableStatuses = projStatuses.filter(function(s) { return s !== 'DELIVERED' || project.status === 'DELIVERED'; });
    const pct = minMax100(project.progress);
    const employeeOptions = optionList(state.data.users || [], 'id', employeeLabel, project.projectManagerId);

    const quickUpdateCard = canQuickUpdate
      ? '<div class="pd-card">' +
          '<div class="pd-card-head">' +
            '<h3><span>⚡</span><span>อัปเดตความคืบหน้าโครงการจากตรงนี้</span></h3>' +
            '<small class="muted">' + (tasks.length ? 'โครงการนี้มี ' + tasks.length + ' Task (ค่า % คำนวณจากค่าเฉลี่ย Task อัตโนมัติ)' : 'ยังไม่มี Task สามารถปรับ % ความคืบหน้าโครงการได้โดยตรง') + '</small>' +
          '</div>' +
          '<div class="pd-card-body">' +
            '<form data-form="quickProjectProgress">' +
              '<input type="hidden" name="id" value="' + esc(project.id) + '">' +
              '<div class="pd-quick-grid">' +
                '<div class="form-group"><label>สถานะโครงการ</label><select name="status">' + enumOptions(projEditableStatuses, state.data.labels.PROJECT_STATUS, project.status) + '</select></div>' +
                '<div class="form-group"><label>ความสำคัญ</label><select name="priority">' + enumOptions(state.data.priorities, {LOW:'ต่ำ',MEDIUM:'ปานกลาง',HIGH:'สูง',CRITICAL:'เร่งด่วน'}, project.priority) + '</select></div>' +
                '<div class="form-group"><label>กำหนดส่ง</label><input name="dueDate" type="date" value="' + esc(formatDate(project.dueDate) === '-' ? '' : formatDate(project.dueDate)) + '" required></div>' +
              '</div>' +
              '<div style="margin-top:12px;">' + projectHandoverFieldsHtml(project, false) + '</div>' +
              '<div class="form-group" style="margin-top:12px;">' +
                '<div style="display:flex;justify-content:space-between;align-items:center;"><label style="margin:0;">ความคืบหน้าโครงการ (%)</label><strong id="pdLivePctLabel" style="color:var(--green);font-size:15px;">' + pct + '%</strong></div>' +
                (tasks.length
                  ? '<input type="hidden" name="progress" value="' + pct + '"><div class="muted" style="font-size:12px;padding:6px 10px;background:#F8FAF9;border:1px solid var(--line);border-radius:8px;">คำนวณอัตโนมัติจากค่าเฉลี่ยของ Task ด้านล่าง (' + pct + '%) — สามารถปรับ % ของแต่ละ Task ในตารางด้านล่างได้ทันที</div>'
                  : '<div class="pd-range-wrap"><input id="pdProgressRange" type="range" class="pd-range" min="0" max="100" step="5" value="' + pct + '"><input id="pdProgressNum" name="progress" type="number" min="0" max="100" value="' + pct + '" style="width:80px;"></div>' +
                    '<div class="pd-pct-chips">' +
                      [0, 25, 50, 75, 100].map(function(step) {
                        return '<button type="button" class="pd-pct-chip" data-action="pd-set-progress" data-pct="' + step + '">' + step + '%</button>';
                      }).join('') +
                    '</div>') +
              '</div>' +
              '<div class="form-group" style="margin-top:10px;"><label>บันทึกความคืบหน้าล่าสุด / หมายเหตุรอบนี้</label><input name="progressNote" type="text" placeholder="เช่น ประกอบโครงสร้างเสร็จ 50%, รออะไหล่เซนเซอร์เข้าพรุ่งนี้"></div>' +
              '<div class="form-group" style="margin-top:10px;"><label>รายละเอียดขอบเขตงาน</label><textarea name="description" rows="2">' + esc(project.description || '') + '</textarea></div>' +
              '<div style="display:flex;justify-content:flex-end;gap:8px;margin-top:12px;flex-wrap:wrap;">' +
                (pct >= 100 && project.status !== 'DELIVERED' ? '<button type="submit" name="status" value="DELIVERED" class="button secondary">📦 บันทึกและส่งมอบลูกค้า</button>' : '') +
                '<button type="submit" class="button">💾 บันทึกความคืบหน้า</button>' +
              '</div>' +
            '</form>' +
          '</div>' +
        '</div>'
      : '';

    const aiCopilotBox = canQuickUpdate
      ? '<div class="pd-ai-box">' +
          '<div class="pd-ai-head">' +
            '<div class="pd-ai-title"><span>✨</span><span>Typhoon AI ช่วยเขียน ปรับค่า และวางแผนงาน</span></div>' +
            '<small id="pdAiStatus" class="muted">พิมพ์สิ่งที่เกิดขึ้นหรือต้องการปรับ แล้วให้ AI ช่วยจัดการ</small>' +
          '</div>' +
          '<div class="pd-ai-input-row">' +
            '<input type="text" id="pdAiInstruction" placeholder="เช่น คืบหน้า 60% กำลังเดินสายไฟ, หรือ แตก Task งานติดตั้งระบบปั๊มลม 4 ขั้นตอน">' +
            '<button type="button" class="button" data-action="pd-ai-run" data-mode="project_adjust" data-project-id="' + esc(project.id) + '">✨ AI ช่วยปรับค่า &amp; เขียนสรุป</button>' +
          '</div>' +
          '<div class="pd-ai-chips">' +
            '<button type="button" class="pd-ai-chip" data-action="pd-ai-run" data-mode="generate_tasks" data-project-id="' + esc(project.id) + '" data-preset="แตก Task งานวิศวกรรมและส่งมอบให้เหมาะสมกับโครงการนี้">📋 AI แตก Task งานอัตโนมัติ</button>' +
            '<button type="button" class="pd-ai-chip" data-action="pd-ai-run" data-mode="project_adjust" data-project-id="' + esc(project.id) + '" data-preset="เรียบเรียงรายละเอียดขอบเขตงานภาษาไทยให้อ่านง่าย กระชับ เป็นระบบ">✍️ AI เรียบเรียงรายละเอียดงาน</button>' +
            '<button type="button" class="pd-ai-chip" data-action="pd-ai-run" data-mode="project_adjust" data-project-id="' + esc(project.id) + '" data-preset="วิเคราะห์สถานะ ความสำคัญ และแนะนำบันทึกความคืบหน้าล่าสุด">🎛️ AI แนะนำการปรับสถานะ/ความสำคัญ</button>' +
          '</div>' +
          '<div id="pdAiPreview" class="pd-ai-preview" hidden></div>' +
        '</div>'
      : '';

    const inlineTaskFormHtml = canAddTask
      ? '<div id="pdInlineTaskWrap" class="pd-inline-form" hidden>' +
          '<form data-form="inlineTaskCreate">' +
            '<input type="hidden" name="projectId" value="' + esc(project.id) + '">' +
            '<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;"><strong>+ เพิ่ม Task ใหม่ในโครงการนี้</strong><button type="button" class="button secondary small" data-action="pd-toggle-inline-task">ซ่อน</button></div>' +
            '<div class="pd-quick-grid">' +
              '<div class="form-group"><label>ชื่องาน (Task) *</label><input name="title" type="text" required placeholder="เช่น ประกอบชุดโครงสร้างหลัก"></div>' +
              '<div class="form-group"><label>Phase</label><input name="phase" type="text" placeholder="Phase 1: เตรียมการ"></div>' +
              '<div class="form-group"><label>ผู้รับผิดชอบ *</label><select name="assigneeId" required>' + employeeOptions + '</select></div>' +
              '<div class="form-group"><label>กำหนดส่ง *</label><input name="dueDate" type="date" value="' + esc(formatDate(project.dueDate) === '-' ? '' : formatDate(project.dueDate)) + '" required></div>' +
              '<div class="form-group"><label>ความสำคัญ</label><select name="priority">' + enumOptions(state.data.priorities, {LOW:'ต่ำ',MEDIUM:'ปานกลาง',HIGH:'สูง',CRITICAL:'เร่งด่วน'}, 'MEDIUM') + '</select></div>' +
              '<div class="form-group"><label>ชั่วโมงประมาณการ</label><input name="estimatedHours" type="number" min="0" step="0.5" value="8"></div>' +
            '</div>' +
            '<div style="display:flex;justify-content:flex-end;gap:8px;margin-top:10px;"><button type="submit" class="button small">บันทึก Task</button></div>' +
          '</form>' +
        '</div>'
      : '';

    const taskHtml = tasks.length
      ? '<table class="data-table"><thead><tr><th>Task</th><th>ผู้รับผิดชอบ</th><th>สถานะ</th><th>ความคืบหน้า</th><th>จัดการ</th></tr></thead><tbody>' +
        tasks.map(function(t) {
          const hasTarget = Number(t.targetQuantity || 0) > 0;
          const progressCtrl = hasTarget
            ? '<div class="pd-task-inline-ctrl"><span>' + number(t.completedQuantity) + '/' + number(t.targetQuantity) + ' ' + esc(t.unit || 'ชิ้น') + ' (' + number(t.progress) + '%)</span><input type="number" data-inline-task-qty-add min="0" step="1" value="0" title="จำนวนทำเพิ่ม" style="width:62px;"></div>'
            : '<div class="pd-task-inline-ctrl"><input type="number" data-inline-task-progress min="0" max="100" value="' + number(t.progress) + '" style="width:66px;"><span>%</span></div>';
          return '<tr>' +
            '<td><strong>' + esc(t.title) + '</strong><br><small class="muted">' + esc(t.phase || '-') + ' · กำหนด ' + formatDate(t.dueDate) + '</small></td>' +
            '<td>' + esc(t.assigneeName || '-') + '</td>' +
            '<td><select data-inline-task-status style="border:1px solid var(--line);border-radius:6px;padding:4px 6px;font-size:12px;">' + enumOptions(state.data.taskStatus, state.data.labels.TASK_STATUS, t.status) + '</select></td>' +
            '<td>' + progressCtrl + '</td>' +
            '<td><div class="row-actions">' +
              '<button type="button" class="button small" data-action="pd-quick-save-task" data-id="' + esc(t.id) + '" data-project-id="' + esc(project.id) + '">บันทึก</button>' +
              '<button type="button" class="button secondary small" data-action="update-task-from-project" data-id="' + esc(t.id) + '" data-project-id="' + esc(project.id) + '">รายละเอียด</button>' +
            '</div></td>' +
          '</tr>';
        }).join('') + '</tbody></table>'
      : '<div class="empty">ยังไม่มี Task ในโครงการนี้ — กด "+ เพิ่ม Task" หรือให้ "✨ AI แตก Task งานอัตโนมัติ" ด้านบน</div>';

    const bomResHtml = reservations.length
      ? '<table class="data-table"><thead><tr><th>อะไหล่ (BOM)</th><th>ต้องใช้</th><th>จองแล้ว</th><th>เบิกแล้ว</th><th>พร้อมใช้ในคลัง</th><th>สถานะ</th></tr></thead><tbody>' +
        reservations.map(function(r) {
          const stCls = String(r.status || 'PENDING').toLowerCase();
          return '<tr><td><code class="dr-code">' + esc(r.itemCode || '-') + '</code> <strong>' + esc(r.stockItemName || '-') + '</strong></td><td><strong>' + number(r.requiredQty) + '</strong> ' + esc(r.stockUnit || 'ชิ้น') + '</td><td>' + number(r.reservedQty) + '</td><td>' + number(r.issuedQty) + '</td><td>' + number(r.availableQuantity) + '</td><td><span class="status ' + stCls + '">' + esc(resLabels[r.status] || r.status) + '</span></td></tr>';
        }).join('') + '</tbody></table>'
      : '<div class="empty">โครงการนี้ยังไม่ได้ผูกสูตร BOM หรือยังไม่มีรายการจองอะไหล่</div>';

    const bomHtml = bomTx.length
      ? '<table class="data-table"><thead><tr><th>วันเวลา</th><th>รายการ</th><th>ประเภท</th><th>จำนวน</th><th>ผู้เบิก</th></tr></thead><tbody>' +
        bomTx.map(function(tx) {
          return '<tr><td>' + formatDateTime(tx.createdAt) + '</td><td><strong>' + esc(tx.itemName) + '</strong><br><small class="muted">' + esc(tx.itemCode) + '</small></td><td>' + statusPill(tx.transactionType) + '</td><td>' + number(tx.quantity) + ' ' + esc(tx.unit) + '</td><td>' + esc(tx.requestedByName || '-') + '</td></tr>';
        }).join('') + '</tbody></table>'
      : '<div class="empty">ยังไม่มีการเบิกอะไหล่/ชิ้นงานเข้าโครงการนี้</div>';

    const hasBomTarget = Boolean(project.bomTargetType && project.bomTargetId) || reservations.length > 0;
    const bomStatusText = bomLabels[project.bomStatus || 'NONE'] || (project.bomStatus || 'NONE');

    openModal('โครงการ: ' + esc(project.name),
      '<div class="pd-body">' +
        '<div class="pd-hero">' +
          '<div class="pd-badges">' +
            statusPill(project.status) + ' ' + healthPill(project.health) +
            '<span class="status ' + esc(String(project.bomStatus || 'NONE').toLowerCase()) + '">BOM: ' + esc(bomStatusText) + '</span>' +
            '<span class="status">ความสำคัญ: ' + esc(priorityLabel(project.priority)) + '</span>' +
            (project.drawingNo ? '<span class="status">Drawing: ' + esc(project.drawingNo) + '</span>' : '') +
          '</div>' +
          '<div class="pd-meta-grid">' +
            '<div class="pd-meta-item"><small>ลูกค้า</small><strong>' + esc(project.customerName || '-') + '</strong></div>' +
            '<div class="pd-meta-item"><small>ผู้ดูแล / ผู้รับโครงการ</small><strong>' + esc(project.projectManagerName || '-') + (project.assigneeUserName && project.assigneeUserName !== project.projectManagerName ? (' · รับ: ' + esc(project.assigneeUserName)) : '') + '</strong></div>' +
            '<div class="pd-meta-item"><small>กำหนดส่ง</small><div class="' + dueClass(project) + '" style="display:inline-block;padding:1px 6px;border-radius:6px;margin-top:2px;">' + dueDisplay(project) + '</div></div>' +
            '<div class="pd-meta-item"><small>จำนวนผลิต / ชม.</small><strong>' + number(project.quantity || 0) + ' ' + esc(project.unit || 'ชิ้น') + ' · ' + number(project.estimatedHours || 0) + ' ชม.</strong></div>' +
          '</div>' +
          (project.isHandedOver && project.handoverToName
            ? '<div class="pd-handover-banner"><div><strong>🔁 ส่งต่อโครงการให้: ' + esc(project.handoverToName) + '</strong>' + (project.handoverNote ? (' · ' + esc(project.handoverNote)) : '') + '</div><span>สัดส่วน KPI: <strong>' + number(project.handoverKpiSplit ?? 70) + '%</strong></span></div>'
            : '') +
          '<div>' +
            '<div class="pd-progress-head"><strong>ความคืบหน้าโดยรวมของโครงการ</strong><span class="pd-progress-pct">' + pct + '%</span></div>' +
            '<div class="progress" style="height:10px;"><span style="width:' + pct + '%"></span></div>' +
          '</div>' +
          (project.description ? '<div class="pd-desc-box">' + esc(project.description) + '</div>' : '') +
        '</div>' +
        aiCopilotBox +
        quickUpdateCard +
        '<div class="pd-card">' +
          '<div class="pd-card-head">' +
            '<h3><span>📋</span><span>รายการงาน (Tasks · ' + tasks.length + ')</span></h3>' +
            (canAddTask ? '<div class="row-actions"><button type="button" class="button small" data-action="pd-toggle-inline-task">+ เพิ่ม Task ด่วน</button><button type="button" class="button secondary small" data-action="open-task-for-project" data-project-id="' + esc(project.id) + '">+ ฟอร์ม Task เต็ม</button></div>' : '') +
          '</div>' +
          '<div class="pd-card-body">' +
            inlineTaskFormHtml +
            '<div class="table-wrap">' + taskHtml + '</div>' +
          '</div>' +
        '</div>' +
        '<div class="pd-card">' +
          '<div class="pd-card-head">' +
            '<h3><span>🔩</span><span>รายการอะไหล่ตามสูตร BOM &amp; การจอง</span></h3>' +
            (canStock ? '<div class="row-actions">' +
              (hasBomTarget ? '<button type="button" class="button secondary small" data-action="reserve-project-bom" data-project-id="' + esc(project.id) + '">🔒 จองอะไหล่ตาม BOM</button><button type="button" class="button small" data-action="issue-project-bom" data-project-id="' + esc(project.id) + '">📦 ยืนยันเบิกทั้งชุดตาม BOM</button>' : '') +
              '<button type="button" class="button outline small" data-action="goto-procurement-tab">🛒 ใบขอซื้ออะไหล่</button>' +
            '</div>' : '') +
          '</div>' +
          '<div class="pd-card-body"><div class="table-wrap">' + bomResHtml + '</div></div>' +
        '</div>' +
        '<div class="pd-card">' +
          '<div class="pd-card-head">' +
            '<h3><span>📦</span><span>ประวัติการเบิกอะไหล่/ชิ้นงานจริง</span></h3>' +
            (canStock ? '<button type="button" class="button secondary small" data-action="quick-stock-tx-project" data-project-id="' + esc(project.id) + '">+ เบิกอะไหล่เพิ่ม</button>' : '') +
          '</div>' +
          '<div class="pd-card-body"><div class="table-wrap">' + bomHtml + '</div></div>' +
        '</div>' +
        '<div class="pd-card">' +
          '<div class="pd-card-head"><h3><span>🕒</span><span>ประวัติการอัปเดตความคืบหน้าล่าสุด</span></h3></div>' +
          '<div class="pd-card-body" id="pdTimelineArea"><div class="muted" style="font-size:12.5px;">กำลังโหลดประวัติการอัปเดต...</div></div>' +
        '</div>' +
      '</div>' +
      '<div class="modal-footer">' +
        (canEdit ? '<button type="button" class="button secondary" data-action="update-project" data-keep-return="1" data-id="' + esc(project.id) + '">แก้ไขข้อมูลโครงการแบบเต็ม</button>' : '') +
        '<button type="button" class="button" data-action="close-modal">ปิด</button>' +
      '</div>');

    loadProjectTimeline(project.id);
  }

  function loadProjectTimeline(projectId) {
    const area = document.getElementById('pdTimelineArea');
    if (!area) return;
    server('getProjectUpdates', { projectId: projectId }).then(function(res) {
      const logs = res.logs || [];
      const tUpdates = res.taskUpdates || [];
      if (!logs.length && !tUpdates.length) {
        area.innerHTML = '<div class="empty" style="padding:12px;">ยังไม่มีประวัติการอัปเดตความคืบหน้า</div>';
        return;
      }
      const items = [];
      logs.forEach(function(l) {
        items.push({ ts: l.createdAt || '', title: l.summary || l.action, who: l.actorEmail || '-' });
      });
      tUpdates.forEach(function(u) {
        const msg = 'Task "' + (u.taskTitle || '-') + '" → ' + number(u.progress) + '%' + (u.note ? (' · ' + u.note) : '');
        items.push({ ts: u.createdAt || '', title: msg, who: u.reportedByName || u.authorEmail || '-' });
      });
      items.sort(function(a, b) { return String(b.ts).localeCompare(String(a.ts)); });
      area.innerHTML = '<div class="pd-timeline-list">' + items.slice(0, 10).map(function(it) {
        return '<div class="pd-timeline-item"><div><strong>' + esc(it.title) + '</strong><br><span class="muted">โดย ' + esc(it.who) + '</span></div><small>' + formatDateTime(it.ts) + '</small></div>';
      }).join('') + '</div>';
    }).catch(function() {
      if (area) area.innerHTML = '<div class="muted" style="font-size:12px;">ไม่สามารถโหลดประวัติการอัปเดตได้</div>';
    });
  }

  function postProjectAssist(payload) {
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    return fetch('/backend/ai-assistant/project-assist', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrfMeta ? csrfMeta.getAttribute('content') : ''
      },
      body: JSON.stringify(payload)
    }).then(function(res) {
      return res.json().then(function(data) {
        if (!res.ok || !data.ok) {
          throw new Error((data && data.message) || 'AI ไม่สามารถประมวลผลได้');
        }
        return data;
      });
    });
  }

  function runProjectDetailAiAssist(projectId, mode, instruction, btn) {
    const project = (state.data.projects || []).find(function(p) { return p.id === projectId; });
    if (!project) return;
    const tasks = (state.data.myTasks || []).filter(function(t) { return t.projectId === projectId; });
    const employees = (state.data.users || []).map(function(u) {
      return { id: u.id, name: employeeLabel(u), role: u.role };
    });
    const statusEl = document.getElementById('pdAiStatus');
    const previewEl = document.getElementById('pdAiPreview');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) { btn.disabled = true; btn.textContent = 'AI กำลังวิเคราะห์...'; }
    if (statusEl) statusEl.textContent = 'Typhoon AI กำลังวิเคราะห์ข้อมูลโครงการ...';

    postProjectAssist({
      mode: mode,
      instruction: instruction || '',
      project: project,
      tasks: tasks,
      employees: employees
    }).then(function(resp) {
      state.projectAiDraft = { mode: mode, projectId: projectId, data: resp.data || {}, fallback: Boolean(resp.fallback) };
      renderProjectAiPreview();
      if (statusEl) {
        statusEl.textContent = resp.fallback
          ? 'วิเคราะห์ข้อมูลเบื้องต้นเรียบร้อย (โหมดสำรอง) — ตรวจสอบก่อนกดนำไปใช้'
          : '✨ Typhoon AI วิเคราะห์และร่างค่าให้แล้ว — ตรวจสอบก่อนกดนำไปใช้';
      }
      if (previewEl) previewEl.hidden = false;
    }).catch(function(err) {
      if (statusEl) statusEl.textContent = 'เกิดข้อผิดพลาด: ' + err.message;
      toast(err.message, 'error');
    }).finally(function() {
      if (btn) { btn.disabled = false; btn.innerHTML = origHtml; }
    });
  }

  function renderProjectAiPreview() {
    const previewEl = document.getElementById('pdAiPreview');
    if (!previewEl || !state.projectAiDraft) return;
    const draft = state.projectAiDraft;
    const data = draft.data || {};
    const projLabels = (state.data.labels && state.data.labels.PROJECT_STATUS) || {};

    if (draft.mode === 'generate_tasks') {
      const tasks = data.tasks || [];
      previewEl.innerHTML =
        '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">' +
          '<strong>📋 แผนงานที่ AI แนะนำ (' + tasks.length + ' Task)</strong>' +
          '<button type="button" class="button secondary small" data-action="pd-ai-dismiss">ปิด</button>' +
        '</div>' +
        '<div class="muted" style="font-size:12.5px;">' + esc(data.summary || '') + '</div>' +
        '<div style="display:grid;gap:6px;">' +
          tasks.map(function(t, idx) {
            return '<label style="display:flex;gap:8px;align-items:flex-start;padding:8px 10px;background:#F8FAF9;border:1px solid var(--line);border-radius:8px;cursor:pointer;font-size:12.5px;">' +
              '<input type="checkbox" class="pd-ai-task-chk" data-idx="' + idx + '" checked style="margin-top:3px;width:auto;">' +
              '<div><strong>' + esc(t.title) + '</strong> <span class="muted">(' + esc(t.phase || '-') + ' · ' + number(t.estimatedHours || 0) + ' ชม. · กำหนด ' + formatDate(t.dueDate) + ')</span>' +
              (t.description ? '<br><span class="muted">' + esc(t.description) + '</span>' : '') +
              '</div></label>';
          }).join('') +
        '</div>' +
        '<div style="display:flex;justify-content:flex-end;gap:8px;"><button type="button" class="button small" data-action="pd-ai-create-tasks" data-project-id="' + esc(draft.projectId) + '">✅ สร้าง Task ที่เลือกเข้าโครงการทันที</button></div>';
      previewEl.hidden = false;
      return;
    }

    const u = data.updates || {};
    const empMap = {};
    (state.data.users || []).forEach(function(emp) { empMap[emp.id] = employeeLabel(emp); });
    const diffs = [];
    if (u.status) diffs.push(['สถานะ', projLabels[u.status] || u.status]);
    if (u.progress !== undefined && u.progress !== null) diffs.push(['ความคืบหน้า', number(u.progress) + '%']);
    if (u.priority) diffs.push(['ความสำคัญ', priorityLabel(u.priority)]);
    if (u.dueDate) diffs.push(['กำหนดส่ง', formatDate(u.dueDate)]);
    if (u.projectManagerId) diffs.push(['ผู้ดูแลโครงการ', empMap[u.projectManagerId] || u.projectManagerId]);
    if (u.assigneeUserId) diffs.push(['ผู้รับโครงการ', empMap[u.assigneeUserId] || u.assigneeUserId]);
    if (u.isHandedOver !== undefined) diffs.push(['ส่งต่อโครงการ', String(u.isHandedOver) === '1' ? 'ส่งต่อให้ผู้รับช่วงต่อ' : 'ไม่ส่งต่อ']);
    if (u.handoverToUserId) diffs.push(['ผู้รับช่วงต่อ', empMap[u.handoverToUserId] || u.handoverToUserId]);
    if (u.handoverKpiSplit !== undefined && u.handoverKpiSplit !== null) diffs.push(['สัดส่วน KPI ส่งต่อ', number(u.handoverKpiSplit) + '%']);
    if (u.handoverNote) diffs.push(['หมายเหตุส่งต่อ', u.handoverNote]);
    if (u.progressNote) diffs.push(['บันทึกความคืบหน้า', u.progressNote]);
    if (u.description) diffs.push(['รายละเอียดงาน', u.description]);

    previewEl.innerHTML =
      '<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">' +
        '<strong>✨ ข้อเสนอแนะจาก Typhoon AI</strong>' +
        '<button type="button" class="button secondary small" data-action="pd-ai-dismiss">ปิด</button>' +
      '</div>' +
      '<div class="muted" style="font-size:12.5px;">' + esc(data.summary || '') + '</div>' +
      '<div class="pd-ai-diff-list">' +
        (diffs.length ? diffs.map(function(d) {
          return '<div class="pd-ai-diff-item"><strong>' + esc(d[0]) + '</strong><span>' + esc(d[1]) + '</span></div>';
        }).join('') : '<div class="muted">ไม่มีค่าที่ต้องเปลี่ยนแปลง</div>') +
      '</div>' +
      '<div style="display:flex;justify-content:flex-end;gap:8px;flex-wrap:wrap;">' +
        '<button type="button" class="button small" data-action="pd-ai-apply-adjust">✨ นำค่าไปใส่ในฟอร์มอัปเดตด้านล่าง</button>' +
      '</div>';
    previewEl.hidden = false;
  }

  function applyProjectAiAdjustToForm() {
    if (!state.projectAiDraft || !state.projectAiDraft.data) return;
    const u = state.projectAiDraft.data.updates || {};
    const form = document.querySelector('#modalRoot form[data-form="quickProjectProgress"]');
    if (!form) return;
    if (u.status && form.elements.status) form.elements.status.value = u.status;
    if (u.priority && form.elements.priority) form.elements.priority.value = u.priority;
    if (u.dueDate && form.elements.dueDate) form.elements.dueDate.value = u.dueDate;
    if (u.projectManagerId && form.elements.projectManagerId) form.elements.projectManagerId.value = u.projectManagerId;
    if (u.assigneeUserId && form.elements.assigneeUserId) form.elements.assigneeUserId.value = u.assigneeUserId;
    if (u.isHandedOver !== undefined && form.elements.isHandedOver) {
      form.elements.isHandedOver.value = String(u.isHandedOver) === '1' ? '1' : '0';
      form.elements.isHandedOver.dispatchEvent(new Event('change', { bubbles: true }));
    }
    if (u.handoverToUserId && form.elements.handoverToUserId) form.elements.handoverToUserId.value = u.handoverToUserId;
    if (u.handoverKpiSplit !== undefined && u.handoverKpiSplit !== null && form.elements.handoverKpiSplit) {
      form.elements.handoverKpiSplit.value = String(u.handoverKpiSplit);
    }
    if (u.handoverNote && form.elements.handoverNote) form.elements.handoverNote.value = u.handoverNote;
    if (u.progress !== undefined && u.progress !== null && form.elements.progress) {
      const pct = minMax100(u.progress);
      form.elements.progress.value = pct;
      const rng = document.getElementById('pdProgressRange');
      const livePct = document.getElementById('pdLivePctLabel');
      if (rng) rng.value = pct;
      if (livePct) livePct.textContent = pct + '%';
    }
    if (u.progressNote && form.elements.progressNote) form.elements.progressNote.value = u.progressNote;
    if (u.description && form.elements.description) form.elements.description.value = u.description;
    toast('นำค่าจาก AI ไปใส่ในฟอร์มแล้ว ตรวจสอบและกด "บันทึกความคืบหน้า"', 'success');
  }

  function createSuggestedTasksFromAi(projectId, btn) {
    if (!state.projectAiDraft || !state.projectAiDraft.data) return;
    const allTasks = state.projectAiDraft.data.tasks || [];
    const selected = [];
    document.querySelectorAll('#pdAiPreview .pd-ai-task-chk:checked').forEach(function(chk) {
      const item = allTasks[Number(chk.dataset.idx)];
      if (item) selected.push(item);
    });
    if (!selected.length) {
      toast('กรุณาเลือก Task อย่างน้อย 1 รายการ', 'error');
      return;
    }
    if (btn) { btn.disabled = true; btn.textContent = 'กำลังสร้าง Task...'; }
    state.activeProjectDetailId = projectId;
    server('batchCreateTasks', { projectId: projectId, tasks: selected })
      .then(function(res) {
        const cnt = (res.tasks && res.tasks.length) || selected.length;
        toast('สร้าง ' + cnt + ' Task เข้าโครงการเรียบร้อย', 'success');
        return refreshData();
      })
      .catch(function(err) {
        if (btn) { btn.disabled = false; btn.textContent = '✅ สร้าง Task ที่เลือกเข้าโครงการทันที'; }
        toast(err.message, 'error');
      });
  }

  function runModalAiAssist(mode, formSelector, btn) {
    const form = document.querySelector(formSelector);
    if (!form) return;
    const instrEl = document.getElementById('modalAiInstruction');
    const statusEl = document.getElementById('modalAiStatus');
    const instruction = instrEl ? instrEl.value.trim() : '';
    const employees = (state.data.users || []).map(function(u) {
      return { id: u.id, name: employeeLabel(u), role: u.role };
    });

    const idVal = form.elements.id ? form.elements.id.value : '';
    const projIdVal = form.elements.projectId ? form.elements.projectId.value : idVal;
    const project = (state.data.projects || []).find(function(p) { return p.id === projIdVal; }) || {};
    const task = mode === 'task_update_assist'
      ? ((state.data.myTasks || []).find(function(t) { return t.id === idVal; }) || {})
      : {};
    const projTasks = project.id ? (state.data.myTasks || []).filter(function(t) { return t.projectId === project.id; }) : [];

    const origText = btn ? btn.textContent : '';
    if (btn) { btn.disabled = true; btn.textContent = 'AI กำลังคิด...'; }
    if (statusEl) statusEl.textContent = 'Typhoon AI กำลังวิเคราะห์และกรอกค่าให้...';

    postProjectAssist({
      mode: mode,
      instruction: instruction,
      project: project,
      task: task,
      tasks: projTasks,
      employees: employees
    }).then(function(resp) {
      const updates = (resp.data && resp.data.updates) || {};
      Object.keys(updates).forEach(function(k) {
        const el = form.elements[k];
        if (!el || updates[k] === null || updates[k] === undefined) return;
        if (el.disabled) return;
        el.value = String(updates[k]);
        if (k === 'isHandedOver') {
          el.dispatchEvent(new Event('change', { bubbles: true }));
        }
      });
      if (statusEl) {
        statusEl.textContent = (resp.data && resp.data.summary) || '✨ ปรับค่าและร่างข้อความด้วย AI เรียบร้อย';
      }
      toast('AI ช่วยกรอกและปรับค่าให้เรียบร้อย ตรวจสอบก่อนบันทึก', 'success');
    }).catch(function(err) {
      if (statusEl) statusEl.textContent = 'เกิดข้อผิดพลาด: ' + err.message;
      toast(err.message, 'error');
    }).finally(function() {
      if (btn) { btn.disabled = false; btn.textContent = origText; }
    });
  }

  function openQuotationUpdateModal(id) {
    const row = (state.data.quotations || []).find(function(q) { return q.id === id; });
    if (!row) return;
    const qtCode = row.quote_number || ('QT-' + String(id).padStart(5, '0'));
    const labels = (state.data.labels && state.data.labels.QUOTATION_STATUS) || {0:'รอดำเนินการ',1:'เสร็จสิ้น',2:'ยกเลิก'};
    openModal('อัปเดตสถานะใบเสนอราคา ' + esc(qtCode),
      '<form data-form="quotationStatus"><input type="hidden" name="id" value="' + id + '"><div class="form-grid">' +
      '<div class="form-group full"><label>ลูกค้า</label><input value="' + esc(row.company || row.name) + '" disabled></div>' +
      field('quote_number', 'เลขที่ใบเสนอราคา (QT)', 'text', qtCode, false) +
      selectField('status', 'สถานะ', enumOptions(['0','1','2'], labels, String(row.status)), true) +
      textareaValue('admin_note', 'หมายเหตุถึงลูกค้า (แสดงบน /purchase_history)', row.admin_note || '', false, 'full') +
      '</div><div class="modal-footer"><a href="/backend/quotation-builder/' + id + '" class="button secondary">เปิด Canvas ส่งใบเสนอราคาทางอีเมล</a><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function openOrderUpdateModal(id) {
    const row = (state.data.purchaseOrders || []).find(function(o) { return o.id === id; });
    if (!row) return;
    const poCode = row.order_number || ('PO-' + String(id).padStart(5, '0'));
    const labels = (state.data.labels && state.data.labels.ORDER_STATUS) || {0:'ออเดอร์ใหม่',1:'ชำระเงินแล้ว',2:'เตรียมสินค้า',3:'จัดส่งแล้ว',4:'ยกเลิก'};
    openModal('อัปเดตคำสั่งซื้อ ' + esc(poCode),
      '<form data-form="orderStatus"><input type="hidden" name="id" value="' + id + '"><div class="form-grid">' +
      '<div class="form-group full"><label>ลูกค้า</label><input value="' + esc(row.first_name + ' ' + row.last_name) + '" disabled></div>' +
      field('order_number', 'เลขที่สั่งซื้อ (PO)', 'text', poCode, false) +
      selectField('status', 'สถานะคำสั่งซื้อ', enumOptions(['0','1','2','3','4'], labels, String(row.status)), true) +
      field('tracking_number', 'เลขพัสดุ (Tracking Number)', 'text', row.tracking_number || '') +
      textareaValue('admin_note', 'หมายเหตุถึงลูกค้า (แสดงบน /purchase_history)', row.admin_note || '', false, 'full') +
      '</div><div class="modal-footer"><a href="/backend/purchaseorder/' + id + '/quotation-builder" class="button secondary">เปิด Canvas ส่งใบเสนอราคาทางอีเมล</a><button type="button" class="button secondary" data-action="close-modal">ยกเลิก</button><button type="submit" class="button">บันทึก</button></div></form>');
  }

  function initGlobalSearch() {
    const input = document.getElementById('globalSearchInput');
    const resultsEl = document.getElementById('globalSearchResults');
    if (!input || !resultsEl) return;

    document.addEventListener('keydown', function(e) {
      if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
        e.preventDefault(); input.focus(); input.select();
      }
      if (e.key === 'Escape') resultsEl.classList.remove('open');
    });
    document.addEventListener('click', function(e) {
      if (!e.target.closest('.global-search-wrap')) resultsEl.classList.remove('open');
    });

    input.addEventListener('input', function() {
      if (!state.data) return;
      const q = input.value.trim().toLocaleLowerCase();
      if (!q) { resultsEl.classList.remove('open'); return; }
      const hits = [];
      (state.data.projects || []).forEach(function(p) {
        if ([p.name, p.customerName, p.drawingNo].join(' ').toLocaleLowerCase().indexOf(q) > -1) {
          hits.push({ type: 'โครงการ', title: p.name, sub: p.customerName || '-', go: 'projects', id: p.id, kind: 'project' });
        }
      });
      (state.data.stockItems || []).forEach(function(s) {
        if ([s.itemCode, s.name, s.category, s.model].join(' ').toLocaleLowerCase().indexOf(q) > -1) {
          hits.push({ type: 'Stock', title: s.itemCode + ' · ' + s.name, sub: 'คงเหลือ ' + number(s.quantityOnHand) + ' ' + s.unit, go: 'stock', query: s.itemCode });
        }
      });
      (state.data.myTasks || []).forEach(function(t) {
        if ([t.title, t.projectName, t.assigneeName].join(' ').toLocaleLowerCase().indexOf(q) > -1) {
          hits.push({ type: 'งาน', title: t.title, sub: t.projectName || '-', go: 'tasks', query: t.title });
        }
      });
      (state.data.quotations || []).forEach(function(qt) {
        const qtCode = qt.quote_number || ('QT-' + String(qt.id).padStart(5, '0'));
        if ([qtCode, qt.name, qt.company, qt.phone, qt.email].join(' ').toLocaleLowerCase().indexOf(q) > -1) {
          hits.push({ type: 'ใบเสนอราคา', title: qtCode, sub: qt.company || qt.name, go: 'sales', tab: 'quotations' });
        }
      });
      (state.data.purchaseOrders || []).forEach(function(o) {
        const poCode = o.order_number || ('PO-' + String(o.id).padStart(5, '0'));
        if ([poCode, o.order_number, o.first_name, o.last_name, o.phone, o.tracking_number].join(' ').toLocaleLowerCase().indexOf(q) > -1) {
          hits.push({ type: 'ออเดอร์', title: poCode, sub: o.first_name + ' ' + o.last_name, go: 'sales', tab: 'orders' });
        }
      });

      resultsEl.innerHTML = hits.slice(0, 8).map(function(h, idx) {
        return '<button type="button" class="dr-gs-item" data-gs-idx="' + idx + '"><div><strong>' + esc(h.title) + '</strong><small>' + esc(h.sub) + '</small></div><span class="dr-gs-type">' + esc(h.type) + '</span></button>';
      }).join('') || '<div class="empty" style="padding:14px">ไม่พบข้อมูลที่ค้นหา</div>';
      resultsEl._hits = hits.slice(0, 8);
      resultsEl.classList.add('open');
    });

    resultsEl.addEventListener('click', function(e) {
      const btn = e.target.closest('[data-gs-idx]');
      if (!btn || !resultsEl._hits) return;
      const hit = resultsEl._hits[Number(btn.dataset.gsIdx)];
      resultsEl.classList.remove('open');
      if (!hit) return;
      if (hit.kind === 'project') { openProjectDetailModal(hit.id); return; }
      if (hit.go === 'stock') state.stockSearch = hit.query || '';
      if (hit.go === 'tasks') state.taskSearch = hit.query || '';
      if (hit.go === 'sales' && hit.tab) state.salesTab = hit.tab;
      state.view = hit.go; renderNavigation(); renderView();
    });
  }
  function renderStockHistory(){const rows=state.data.stockTransactions||[];return '<section class="panel" style="margin-top:16px"><div class="panel-header"><h3>ประวัติรับเข้า - เบิกออกชิ้นงาน/Product</h3><small>100 รายการล่าสุด</small></div><div class="table-wrap"><table class="data-table"><thead><tr><th>วันเวลา</th><th>ประเภทรายการ</th><th>ชิ้นงาน/Product</th><th>จำนวน</th><th>โครงการ/วัตถุประสงค์</th><th>ผู้เบิก</th><th>ผู้ทำรายการ</th><th></th></tr></thead><tbody>'+ (rows.length?rows.map(function(row){const outbound=['ISSUE_PROJECT','ISSUE_INTERNAL','ISSUE_CUSTOMER','SALE'].includes(row.transactionType);return '<tr><td>'+formatDateTime(row.createdAt)+'</td><td>'+statusPill(row.transactionType)+'</td><td><strong>'+esc(row.itemName)+'</strong><br><small class="muted">'+esc(row.itemCode)+'</small></td><td class="'+(outbound?'stock-out':'stock-in')+'">'+(outbound?'-':'+')+number(row.quantity)+' '+esc(row.unit)+'</td><td>'+esc(row.projectName||row.purpose||'-')+'</td><td>'+esc(row.requestedByName||'-')+'</td><td>'+esc(row.issuedByName||row.issuedByEmail||'-')+'</td><td><button class="button small" data-action="stock-transaction-detail" data-id="'+esc(row.id)+'">รายละเอียด</button></td></tr>';}).join(''):emptyRow(8,'ยังไม่มีประวัติการเคลื่อนไหวชิ้นงาน/Product'))+'</tbody></table></div></section>';}
  function field(name,label,type,value,required,extra){return '<div class="form-group '+(extra||'')+'"><label>'+label+'</label><input name="'+name+'" type="'+type+'" value="'+esc(value||'')+'" '+(required?'required':'')+'></div>';}
  function textarea(name,label,required,extra){return '<div class="form-group '+(extra||'')+'"><label>'+label+'</label><textarea name="'+name+'" '+(required?'required':'')+'></textarea></div>';}
  function textareaValue(name,label,value,required,extra){return '<div class="form-group '+(extra||'')+'"><label>'+label+'</label><textarea name="'+name+'" '+(required?'required':'')+'>'+esc(value||'')+'</textarea></div>';}
  function selectField(name,label,options,required){return '<div class="form-group"><label>'+label+'</label><select name="'+name+'" '+(required?'required':'')+'>'+options+'</select></div>';}
  function employeeLabel(user){return (user.fullName || '-') + (user.position ? ' (' + user.position + ')' : '');}
  function optionList(list,valueKey,labelFn,selected){return list.map(function(item){const value=item[valueKey];return '<option value="'+esc(value)+'" '+(value===selected?'selected':'')+'>'+esc(labelFn(item))+'</option>';}).join('');}
  function enumOptions(values,labels,selected){return values.map(function(value){return '<option value="'+value+'" '+(value===selected?'selected':'')+'>'+esc(labels[value]||value)+'</option>';}).join('');}
  function statusPill(status){const labels=state.data.labels.PROJECT_STATUS[status]||state.data.labels.TASK_STATUS[status]||state.data.labels.STOCK_TRANSACTION_TYPES[status]||status;return '<span class="status '+String(status).toLowerCase()+'">'+esc(labels)+'</span>';}
  function priorityLabel(priority){return {LOW:'ต่ำ',MEDIUM:'ปานกลาง',HIGH:'สูง',CRITICAL:'เร่งด่วน'}[priority]||'-';}
  function priorityBadge(priority){return {LOW:'badge-green',MEDIUM:'badge-amber',HIGH:'badge-amber',CRITICAL:'badge-red'}[priority]||'badge-amber';}
  function healthPill(health){const labels={GREEN:'ปกติ',AMBER:'เสี่ยง',RED:'ล่าช้า'};return '<span class="status health-'+String(health).toLowerCase()+'">'+labels[health]+'</span>';}
  function progressBar(value){const n=Math.max(0,Math.min(100,Number(value||0)));return '<div class="progress"><span style="width:'+n+'%"></span></div><small class="muted">'+n+'%</small>';}
  function emptyRow(cols,text){return '<tr><td colspan="'+cols+'" class="empty">'+text+'</td></tr>';}
  function filterTasks(tasks, keyword){const query=String(keyword||'').trim().toLocaleLowerCase();if(!query)return tasks;return tasks.filter(function(task){return [task.title,task.phase,task.projectName,task.assigneeName,task.status].join(' ').toLocaleLowerCase().indexOf(query)>-1;});}
  function filterProjects(projects, keyword){const query=String(keyword||'').trim().toLocaleLowerCase();if(!query)return projects;return projects.filter(function(project){return [project.name,project.drawingNo,project.customerName,project.projectManagerName,project.projectType,project.source,project.status].join(' ').toLocaleLowerCase().indexOf(query)>-1;});}
  function filterStockItems(items, keyword){const query=String(keyword||'').trim().toLocaleLowerCase();if(!query)return items;return items.filter(function(item){return [item.itemCode,item.name,item.category,item.brand,item.model,item.specification,item.location].join(' ').toLocaleLowerCase().indexOf(query)>-1;});}
  function daysUntilDue(value){if(!value)return null;const due=new Date(String(value).slice(0,10)+'T00:00:00');if(Number.isNaN(due.getTime()))return null;const today=new Date();today.setHours(0,0,0,0);return Math.round((due.getTime()-today.getTime())/86400000);}
  function isFinished(item){return ['COMPLETED','CANCELLED','DELIVERED'].indexOf(item.status)>-1;}
  function dueClass(item){if(isFinished(item)||!item.dueDate)return '';const days=daysUntilDue(item.dueDate);if(days===null)return '';return days>=15?'due-green':days>=7?'due-amber':'due-red';}
  function dueDisplay(item){if(!item.dueDate)return '<span class="muted">-</span>';const date=formatDate(item.dueDate);if(isFinished(item))return '<strong>'+date+'</strong>';const days=daysUntilDue(item.dueDate);if(days===null)return date;const note=days<0?'เกินกำหนด '+Math.abs(days)+' วัน':days===0?'ครบกำหนดวันนี้':'เหลือ '+days+' วัน';return '<strong>'+date+'</strong><br><small>'+note+'</small>';}
  function formatDate(value){if(!value)return '-';return String(value).slice(0,10);}
  function formatDateTime(value){if(!value)return '-';return String(value).replace('T',' ').slice(0,16);}
  function quantitySummary(task){const target=Number(task.targetQuantity||0);return target?'<strong>'+number(task.completedQuantity)+' / '+number(target)+' '+esc(task.unit||'ชิ้น')+'</strong>':'<span class="muted">ไม่กำหนดเป้าหมายจำนวน</span>';}
  function number(value){return new Intl.NumberFormat('th-TH').format(Number(value||0));}
  function roleLabel(role){return {ADMIN:'Master Admin',PROGRAMMER:'Programmer',PROJECT_MANAGER:'Project Manager',TEAM_LEADER:'Team Leader / Foreman',STAFF:'Staff / Technician',STORE:'Store Responsible'}[role]||role;}
  function esc(value){return String(value===undefined||value===null?'':value).replace(/[&<>'"]/g,function(c){return {'&':'&amp;','<':'&lt;','>':'&gt;',"'":'&#39;','"':'&quot;'}[c];});}
  function toast(message,type){const root=document.getElementById('toastRoot');const item=document.createElement('div');item.className='toast '+(type||'');item.textContent=message;root.appendChild(item);setTimeout(function(){item.remove();},4500);}
  function showFatalError(error){document.getElementById('content').innerHTML='<div class="panel"><div class="panel-body"><h2>ยังไม่สามารถเปิดระบบได้</h2><p>'+esc(error.message||String(error))+'</p><p class="muted">กรุณาตรวจสอบว่าได้นำเข้า <code>schema.sql</code> ลงในฐานข้อมูล <code>duckri_db</code> ผ่าน phpMyAdmin และตั้งค่า <code>config.php</code> ถูกต้องแล้ว</p></div></div>';}
</script>
