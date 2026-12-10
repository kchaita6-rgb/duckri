@push('styles')
  <style>
    .nb-pagination-wrap {
      margin-top: 16px;
      display: flex;
      justify-content: flex-end;
    }
    .nb-pagination-wrap nav {
      display: flex;
    }
    .nb-pagination-wrap .pagination {
      display: flex;
      flex-wrap: wrap;
      list-style: none;
      gap: 6px;
      margin: 0;
      padding: 0;
    }
    .nb-pagination-wrap .page-item .page-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      min-width: 34px;
      height: 34px;
      padding: 0 11px;
      border-radius: 999px;
      border: 1px solid var(--border-subtle);
      background: var(--bg-surface);
      color: var(--ink-primary);
      font-size: 13px;
      font-weight: 600;
      text-decoration: none;
    }
    .nb-pagination-wrap .page-item .page-link:hover {
      background: var(--bg-subtle);
    }
    .nb-pagination-wrap .page-item.active .page-link {
      background: var(--brand-forest);
      border-color: var(--brand-forest);
      color: #FFFFFF;
    }
    .nb-pagination-wrap .page-item.disabled .page-link {
      opacity: 0.45;
      pointer-events: none;
    }
    .nb-filter-row {
      display: flex;
      flex-wrap: wrap;
      align-items: flex-end;
      gap: 10px;
      margin-bottom: 16px;
    }
    .nb-filter-row .nb-field {
      min-width: 160px;
    }
  </style>
@endpush

@if(session('red_status'))
  <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
    <strong>สำเร็จ:</strong> {{ session('red_status') }}
  </div>
@endif

@if(session('fail_status'))
  <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-danger);background:var(--status-danger-bg);color:#B91C1C;padding:14px 18px;">
    <strong>ผิดพลาด:</strong> {{ session('fail_status') }}
  </div>
@endif

@if($errors->any())
  <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-danger);background:var(--status-danger-bg);color:#B91C1C;padding:14px 18px;">
    <strong>กรุณาตรวจสอบข้อมูล:</strong>
    <ul style="margin:6px 0 0;padding-left:18px;">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif
