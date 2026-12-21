{{--
  ไฟล์: resources/views/backend/drd/styles.blade.php
  หน้าที่: Partial รวม CSS ทั้งหมดของระบบ DRD SPA (Grid, Panels, Metrics, Kanban, Gantt Chart, Stock Table, Sales, KPI, Modals และ Toast)
  ถูกเรียกใช้ใน: backend/drd/dashboard.blade.php ผ่าน @push('styles')
--}}
<style>
  :root {
    --navy: #111C15;
    --blue: #005F2E;
    --green: #005F2E;
    --bronze: #E8611A;
    --ink: #111C15;
    --muted: #5B6B60;
    --line: #D9E2DA;
    --surface: #F8FAF9;
    --white: #FFFFFF;
    --red: #BA1A1A;
    --amber: #D97706;
  }

  .drd-content { padding: 0; }
  .loading { padding: 60px; color: var(--muted); text-align: center; font-weight: 600; }

  .page-actions {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    align-items: flex-start;
    flex-wrap: wrap;
    margin-bottom: 18px;
  }
  .page-actions h2 { margin: 0; color: var(--ink); font-size: 22px; font-weight: 800; letter-spacing: -0.02em; }
  .page-actions p { margin: 4px 0 0; color: var(--muted); font-size: 13.5px; }

  .grid { display: grid; gap: 16px; }
  .metrics { grid-template-columns: repeat(4, minmax(0, 1fr)); }
  .two-column { grid-template-columns: minmax(0, 1.35fr) minmax(300px, .65fr); align-items: start; }

  .panel {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    overflow: hidden;
  }
  .panel-header {
    padding: 15px 18px;
    border-bottom: 1px solid var(--line);
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    flex-wrap: wrap;
  }
  .panel-header h3 { margin: 0; color: var(--ink); font-size: 15px; font-weight: 700; }
  .panel-header small { color: var(--muted); font-size: 12px; }
  .panel-body { padding: 10px 18px 16px; }

  .list-row {
    padding: 11px 0;
    border-bottom: 1px solid #EEF2EF;
    display: flex;
    gap: 10px;
    align-items: flex-start;
    justify-content: space-between;
  }
  .list-row:last-child { border: 0; }
  .list-row strong { display: block; color: var(--ink); font-size: 13.5px; }
  .list-row p { margin: 2px 0 0; color: var(--muted); font-size: 12px; }
  .list-badge { width: 9px; height: 9px; border-radius: 50%; margin-top: 6px; flex: 0 0 auto; }
  .badge-green { background: var(--green); }
  .badge-red { background: var(--red); }
  .badge-amber { background: var(--bronze); }
  .empty { padding: 22px 6px; color: var(--muted); text-align: center; font-size: 13px; }

  .button {
    border: 1px solid transparent;
    border-radius: 8px;
    padding: 8px 14px;
    font-weight: 600;
    font-size: 13px;
    background: var(--green);
    color: #fff;
    white-space: nowrap;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none !important;
  }
  .button:hover { background: #004520; color: #fff; }
  .button.secondary { background: var(--white); border-color: var(--line); color: var(--ink); }
  .button.secondary:hover { background: #F1F4F2; color: var(--ink); }
  .button.orange { background: var(--bronze); border-color: var(--bronze); color: #fff; }
  .button.orange:hover { background: #C84F12; color: #fff; }
  .button.danger { background: var(--red); color: #fff; }
  .button.outline { background: #fff; color: var(--ink); border: 1px solid var(--line); }
  .button.outline:hover { background: #F1F4F2; }
  .button.small { padding: 5px 10px; font-size: 12px; border-radius: 6px; }
  .button:disabled { opacity: .55; cursor: not-allowed; }

  .task-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin: 0 0 12px; flex-wrap: wrap; }
  .task-toolbar input {
    width: min(440px, 100%);
    border: 1px solid var(--line);
    border-radius: 8px;
    padding: 9px 12px;
    background: #fff;
    font-size: 13px;
  }
  .task-toolbar input:focus { outline: none; border-color: var(--green); }
  .task-toolbar span { font-size: 12px; color: var(--muted); white-space: nowrap; }

  .due-legend { display: flex; flex-wrap: wrap; gap: 8px; margin: 0 0 12px; }
  .due-legend span { border-radius: 99px; padding: 4px 10px; font-size: 11px; font-weight: 700; }
  .due-green { background: #DCFCE7 !important; color: #0D7A3E !important; }
  .due-amber { background: #FEF3C7 !important; color: #B45309 !important; }
  .due-red { background: #FFDAD6 !important; color: #BA1A1A !important; }
  .data-table td.due-green, .data-table td.due-amber, .data-table td.due-red { font-weight: normal; }
  .data-table td.due-green small, .data-table td.due-amber small, .data-table td.due-red small { font-weight: 700; }
  .load-more { padding: 14px; text-align: center; border-top: 1px solid var(--line); }

  .table-wrap { overflow-x: auto; }
  .data-table { width: 100%; border-collapse: collapse; min-width: 680px; }
  .two-column .data-table { min-width: 0; table-layout: auto; }
  .two-column .data-table th, .two-column .data-table td {
    padding: 10px 8px;
    font-size: 12.5px;
    white-space: normal;
    word-break: break-word;
  }
  .two-column .data-table th:nth-child(5),
  .two-column .data-table td:nth-child(5),
  .two-column .data-table th:last-child,
  .two-column .data-table td:last-child { white-space: nowrap; }
  .data-table th {
    background: #F1F4F2;
    color: #2F3F34;
    padding: 10px 14px;
    font-size: 12px;
    font-weight: 700;
    text-align: left;
    white-space: nowrap;
    border-bottom: 1px solid var(--line);
  }
  .data-table td { padding: 11px 14px; border-bottom: 1px solid #EEF2EF; vertical-align: middle; font-size: 13.5px; }
  .data-table tr:hover td { background: #F8FAF9; }

  .progress { height: 7px; background: #E6EAE7; border-radius: 99px; overflow: hidden; min-width: 80px; }
  .progress > span { display: block; height: 100%; background: var(--green); border-radius: inherit; }

  .status {
    white-space: nowrap;
    display: inline-block;
    padding: 3px 9px;
    border-radius: 6px;
    font-size: 11.5px;
    font-weight: 700;
    background: #F1F4F2;
    color: #2F3F34;
  }
  .status.completed, .status.delivered, .status.issued, .status.received, .health-green { background: #DCFCE7; color: #0D7A3E; }
  .status.blocked, .status.rework, .status.cancelled, .status.pending, .health-red { background: #FFDAD6; color: #BA1A1A; }
  .status.waiting_material, .status.waiting_approval, .status.waiting_information, .status.on_hold, .status.partial, .status.partial_reserved, .status.partial_issued, .status.partial_received, .status.requested, .health-amber { background: #FEF3C7; color: #B45309; }
  .status.in_progress, .status.active, .status.under_review, .status.reserved, .status.ordered, .status.supplier_po { background: #E0F2FE; color: #0369A1; }
  .muted { color: var(--muted); }

  /* Executive Bento + Urgent Orange Hero */
  .drd-bento-top {
    display: grid;
    grid-template-columns: 1.5fr 1fr;
    gap: 16px;
    margin-bottom: 16px;
  }
  .drd-urgent-card {
    background: linear-gradient(135deg, #E8611A 0%, #D95312 100%);
    color: #FFFFFF;
    border-radius: 12px;
    padding: 20px 22px;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
    gap: 14px;
    position: relative;
    overflow: hidden;
  }
  .drd-urgent-card::after {
    content: "";
    position: absolute;
    right: -30px;
    top: -30px;
    width: 120px;
    height: 120px;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.14);
    pointer-events: none;
  }
  .drd-urgent-tag {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    background: rgba(255, 255, 255, 0.2);
    border-radius: 999px;
    padding: 4px 10px;
    font-size: 11.5px;
    font-weight: 700;
    width: fit-content;
  }
  .drd-urgent-btn {
    background: #FFFFFF;
    color: #BA3F00;
    border: 0;
    border-radius: 8px;
    padding: 9px 14px;
    font-weight: 700;
    font-size: 13px;
    width: fit-content;
    cursor: pointer;
    display: inline-flex;
    align-items: center;
    gap: 6px;
  }
  .drd-urgent-btn:hover { background: #FFF7F2; }

  .drd-ring-card {
    background: var(--white);
    border: 1px solid var(--line);
    border-radius: 12px;
    padding: 18px 20px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
  }
  .ring-wrap { position: relative; width: 112px; height: 112px; display: grid; place-items: center; flex-shrink: 0; }
  .ring-svg { width: 112px; height: 112px; transform: rotate(-90deg); }
  .ring-track { fill: none; stroke: #E7EDE8; stroke-width: 10; }
  .ring-fill { fill: none; stroke: #005F2E; stroke-width: 10; stroke-linecap: round; transition: stroke-dashoffset 0.8s cubic-bezier(0.22, 1, 0.36, 1); }
  .ring-center { position: absolute; text-align: center; line-height: 1.15; }
  .ring-center strong { display: block; font-size: 22px; font-weight: 800; color: var(--ink); }
  .ring-center small { font-size: 10.5px; color: var(--muted); font-weight: 600; }

  /* Gantt Schedule */
  .gantt-wrap { overflow-x: auto; }
  .gantt-grid { min-width: 780px; }
  .gantt-row {
    display: grid;
    grid-template-columns: 270px 70px 1fr;
    align-items: center;
    border-bottom: 1px solid #EEF2EF;
    min-height: 40px;
  }
  .gantt-row.is-head {
    background: #F1F4F2;
    font-size: 11.5px;
    font-weight: 700;
    color: #2F3F34;
    border-bottom: 1px solid var(--line);
  }
  .gantt-row.is-project { background: #F8FAF9; font-weight: 700; }
  .gantt-cell-title { padding: 8px 14px; font-size: 13px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
  .gantt-cell-pct { padding: 8px 8px; text-align: center; font-size: 12px; font-weight: 700; font-family: 'Source Code Pro', monospace; }
  .gantt-track {
    position: relative;
    height: 28px;
    margin: 4px 12px;
    background: repeating-linear-gradient(to right, transparent, transparent calc(14.28% - 1px), #EEF2EF calc(14.28% - 1px), #EEF2EF 14.28%);
    border-radius: 6px;
  }
  .gantt-bar {
    position: absolute;
    top: 4px;
    height: 20px;
    border-radius: 5px;
    padding: 0 8px;
    font-size: 11px;
    font-weight: 700;
    color: #fff;
    display: flex;
    align-items: center;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
  }

  /* Quick Actions & Tabs */
  .quick-bar { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
  .tab-bar { display: flex; flex-wrap: wrap; gap: 6px; margin-bottom: 14px; }
  .tab-btn {
    border: 1px solid var(--line);
    background: #fff;
    color: var(--ink);
    border-radius: 8px;
    padding: 7px 13px;
    font-size: 12.5px;
    font-weight: 600;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    cursor: pointer;
    white-space: nowrap;
  }
  .tab-btn:hover { border-color: var(--green); color: var(--green); }
  .tab-btn.active { background: var(--green); color: #fff; border-color: var(--green); }
  .tab-pill { font-size: 11px; padding: 1px 6px; border-radius: 99px; background: rgba(0, 95, 46, 0.1); color: var(--green); font-family: 'Source Code Pro', monospace; }
  .tab-btn.active .tab-pill { background: rgba(255, 255, 255, .22); color: #fff; }

  .view-switch { display: inline-flex; border: 1px solid var(--line); border-radius: 8px; overflow: hidden; background: #fff; }
  .view-switch button { border: 0; background: transparent; padding: 7px 12px; font-size: 12.5px; font-weight: 600; color: var(--muted); cursor: pointer; }
  .view-switch button.active { background: var(--green); color: #fff; }

  .kanban-grid { display: grid; grid-template-columns: repeat(4, minmax(230px, 1fr)); gap: 14px; overflow-x: auto; padding-bottom: 6px; }
  .kanban-col { background: #F1F4F2; border: 1px solid var(--line); border-radius: 12px; padding: 12px; min-height: 260px; display: flex; flex-direction: column; gap: 10px; }
  .kanban-head { display: flex; justify-content: space-between; align-items: center; font-weight: 700; color: var(--ink); font-size: 13px; padding: 2px 4px; }
  .kanban-card { background: #fff; border: 1px solid var(--line); border-radius: 10px; padding: 12px; display: grid; gap: 8px; cursor: pointer; transition: border-color .15s; }
  .kanban-card:hover { border-color: var(--green); }
  .kanban-card h4 { margin: 0; font-size: 13.5px; font-weight: 700; color: var(--ink); line-height: 1.35; }
  .kanban-meta { display: flex; justify-content: space-between; align-items: center; gap: 6px; font-size: 11.5px; color: var(--muted); }

  .stock-summary-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 12px; margin-bottom: 14px; }
  .stock-group-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 14px 16px; cursor: pointer; text-align: left; }
  .stock-group-card:hover { border-color: var(--green); }
  .stock-group-card small { display: block; color: var(--muted); font-size: 12px; font-weight: 600; }
  .stock-group-card strong { display: block; font-size: 22px; color: var(--ink); margin: 4px 0 2px; }
  .stock-group-card span { font-size: 11.5px; color: var(--muted); }

  .kpi-6-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 14px; margin-bottom: 16px; }
  .kpi-score { font-size: 15px; color: var(--green); font-weight: 800; font-family: 'Source Code Pro', monospace; }
  .risk-line { border-left: 4px solid var(--bronze); padding: 11px 14px; background: #FFF7F2; border-radius: 0 8px 8px 0; color: #7D2D00; margin-bottom: 16px; font-size: 13px; }
  .stock-in { color: #0D7A3E; font-weight: 700; }
  .stock-out { color: #BA1A1A; font-weight: 700; }

  .row-actions { display: inline-flex; gap: 5px; flex-wrap: nowrap; }
  .link-btn { appearance: none; border: 0; background: transparent; color: var(--green); font-weight: 700; padding: 0; text-align: left; cursor: pointer; }
  .link-btn:hover { text-decoration: underline; }
  .nowrap { white-space: nowrap; }

  /* Modal & Toast */
  .modal-backdrop { position: fixed; inset: 0; background: rgba(17, 28, 21, .54); backdrop-filter: blur(2px); display: grid; place-items: center; padding: 20px; z-index: 1060; }
  .modal { background: #fff; border: 1px solid var(--line); border-radius: 14px; width: min(860px, 100%); height: auto !important; max-height: 92vh; overflow-x: hidden; overflow-y: auto; box-shadow: 0 24px 70px rgba(0,0,0,.22); display: block !important; position: static !important; }
  .modal-header { position: sticky; top: 0; z-index: 4; background: #fff; display: flex; justify-content: space-between; align-items: center; padding: 15px 20px; border-bottom: 1px solid var(--line); }
  .modal-header h2 { margin: 0; font-size: 17px; font-weight: 800; color: var(--ink); letter-spacing: -0.01em; }
  .close-button { border: 0; background: #F1F4F2; width: 32px; height: 32px; border-radius: 8px; font-size: 20px; color: var(--muted); cursor: pointer; line-height: 1; display: grid; place-items: center; }
  .close-button:hover { background: #E2E8E3; color: var(--ink); }
  .form-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; padding: 18px 20px; }
  .form-group { display: grid; gap: 5px; margin-bottom: 0; }
  .form-group.full { grid-column: 1 / -1; }
  .form-group label { font-weight: 600; font-size: 12.5px; color: #2F3F34; }
  .form-group input, .form-group select, .form-group textarea { width: 100%; border: 1px solid var(--line); border-radius: 8px; padding: 8px 10px; background: #fff; font-size: 13.5px; }
  .form-group input:focus, .form-group select:focus, .form-group textarea:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px rgba(0, 95, 46, .09); }
  .form-group textarea { resize: vertical; min-height: 76px; }
  .modal-footer { position: sticky; bottom: 0; z-index: 4; display: flex; justify-content: flex-end; gap: 8px; padding: 13px 20px; border-top: 1px solid var(--line); background: #F8FAF9; }
  .delivery-section { grid-column: 1 / -1; border: 1px solid #BBF7D0; background: #F0FDF4; border-radius: 10px; padding: 14px; display: grid; gap: 10px; }
  .delivery-section h3 { margin: 0; color: var(--green); font-size: 14.5px; }
  .delivery-section p { margin: 0; color: var(--muted); font-size: 12px; }
  .toast-root { position: fixed; right: 20px; bottom: 20px; display: grid; gap: 8px; z-index: 1070; }
  .toast { background: #111C15; color: #fff; padding: 11px 15px; border-radius: 8px; box-shadow: 0 8px 24px rgba(0,0,0,.18); max-width: 390px; font-size: 13px; font-weight: 600; }
  .toast.error { background: #BA1A1A; }
  .toast.success { background: #005F2E; }

  /* Project Detail Workspace & Typhoon AI Copilot */
  .pd-body { padding: 18px 20px 22px; background: #F8FAF9; display: grid; gap: 14px; }
  .pd-hero { background: #fff; border: 1px solid var(--line); border-radius: 12px; padding: 16px 18px; display: grid; gap: 12px; }
  .pd-badges { display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
  .pd-meta-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 10px; }
  .pd-meta-item { background: #F8FAF9; border: 1px solid #E6ECE7; border-radius: 9px; padding: 8px 11px; }
  .pd-meta-item small { display: block; font-size: 11px; color: var(--muted); font-weight: 600; }
  .pd-meta-item strong { display: block; font-size: 13px; color: var(--ink); margin-top: 2px; word-break: break-word; }
  .pd-desc-box { background: #F8FAF9; border: 1px dashed var(--line); border-radius: 9px; padding: 10px 12px; font-size: 12.5px; color: #2F3F34; white-space: pre-wrap; line-height: 1.5; }
  .pd-progress-head { display: flex; justify-content: space-between; align-items: baseline; gap: 10px; margin-bottom: 6px; }
  .pd-progress-head strong { font-size: 13px; color: var(--ink); }
  .pd-progress-pct { font-size: 20px; font-weight: 800; color: var(--green); font-family: 'Source Code Pro', monospace; }

  .pd-card { background: #fff; border: 1px solid var(--line); border-radius: 12px; overflow: hidden; }
  .pd-card-head { padding: 12px 16px; border-bottom: 1px solid var(--line); display: flex; justify-content: space-between; align-items: center; gap: 10px; flex-wrap: wrap; background: #fff; }
  .pd-card-head h3 { margin: 0; font-size: 14.5px; font-weight: 700; color: var(--ink); display: flex; align-items: center; gap: 6px; }
  .pd-card-body { padding: 14px 16px; }

  .pd-quick-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
  .pd-range-wrap { display: flex; align-items: center; gap: 10px; }
  .pd-range { flex: 1; accent-color: var(--green); cursor: pointer; }
  .pd-pct-chips { display: flex; flex-wrap: wrap; gap: 5px; margin-top: 6px; }
  .pd-pct-chip { border: 1px solid var(--line); background: #F8FAF9; color: var(--ink); border-radius: 99px; padding: 3px 9px; font-size: 11px; font-weight: 700; cursor: pointer; }
  .pd-pct-chip:hover { border-color: var(--green); color: var(--green); background: #E5F4EA; }

  .pd-ai-box { background: linear-gradient(135deg, #EFFDF5 0%, #EEF2FF 100%); border: 1px solid #A7F3D0; border-radius: 12px; padding: 14px 16px; display: grid; gap: 10px; }
  .pd-ai-head { display: flex; justify-content: space-between; align-items: center; gap: 8px; flex-wrap: wrap; }
  .pd-ai-title { display: flex; align-items: center; gap: 7px; font-size: 13.5px; font-weight: 800; color: #064E3B; }
  .pd-ai-input-row { display: flex; gap: 8px; flex-wrap: wrap; }
  .pd-ai-input-row input { flex: 1; min-width: 220px; border: 1px solid #A7F3D0; border-radius: 8px; padding: 8px 11px; font-size: 13px; background: #fff; }
  .pd-ai-input-row input:focus { outline: none; border-color: var(--green); box-shadow: 0 0 0 3px rgba(0, 95, 46, .1); }
  .pd-ai-chips { display: flex; flex-wrap: wrap; gap: 6px; }
  .pd-ai-chip { border: 1px solid #A7F3D0; background: #fff; color: #065F46; border-radius: 99px; padding: 4px 10px; font-size: 11.5px; font-weight: 700; cursor: pointer; }
  .pd-ai-chip:hover { background: #DCFCE7; border-color: var(--green); }
  .pd-ai-preview { background: #fff; border: 1px solid #A7F3D0; border-radius: 10px; padding: 12px 14px; display: grid; gap: 10px; }
  .pd-ai-diff-list { display: grid; gap: 6px; font-size: 12.5px; }
  .pd-ai-diff-item { display: flex; gap: 8px; align-items: baseline; flex-wrap: wrap; padding: 5px 8px; background: #F8FAF9; border-radius: 7px; }
  .pd-ai-diff-item strong { color: var(--ink); min-width: 110px; }

  .pd-inline-form { background: #F8FAF9; border: 1px solid var(--line); border-radius: 10px; padding: 12px 14px; margin-bottom: 12px; display: grid; gap: 10px; }
  .pd-task-inline-ctrl { display: flex; align-items: center; gap: 6px; flex-wrap: wrap; }
  .pd-task-inline-ctrl select, .pd-task-inline-ctrl input { border: 1px solid var(--line); border-radius: 6px; padding: 4px 6px; font-size: 12px; background: #fff; }
  .pd-timeline-list { display: grid; gap: 8px; }
  .pd-timeline-item { display: flex; justify-content: space-between; gap: 10px; align-items: flex-start; padding: 8px 10px; border-radius: 8px; background: #F8FAF9; border: 1px solid #EEF2EF; font-size: 12.5px; }
  .pd-timeline-item small { color: var(--muted); white-space: nowrap; }
  .pd-handover-box { background: #FFFBEB; border: 1px solid #FDE68A; border-radius: 10px; padding: 12px 14px; display: grid; gap: 10px; }
  .pd-handover-banner { display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 8px; background: #FFFBEB; border: 1px solid #FCD34D; border-radius: 9px; padding: 9px 12px; font-size: 12.5px; color: #78350F; }
  .pd-handover-pill { display: inline-flex; align-items: center; gap: 4px; background: #FEF3C7; color: #92400E; border: 1px solid #FCD34D; border-radius: 6px; padding: 2px 7px; font-size: 11px; font-weight: 700; }

  @media (max-width: 1080px) {
    .drd-bento-top, .two-column { grid-template-columns: 1fr; }
    .kpi-6-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    .pd-meta-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); }
  }
  @media (max-width: 720px) {
    .metrics, .stock-summary-grid, .kpi-6-grid, .form-grid, .pd-quick-grid, .pd-meta-grid { grid-template-columns: 1fr; }
    .form-group.full { grid-column: auto; }
  }
</style>
