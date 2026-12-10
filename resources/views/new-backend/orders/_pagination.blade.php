@if ($paginator->hasPages())
  <nav class="nb-pagination-wrap" aria-label="Pagination" style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-top:16px;padding-top:14px;border-top:1px solid var(--border-subtle);">
    <div style="font-size:12.5px;color:var(--ink-muted);">
      แสดง {{ $paginator->firstItem() ?? 0 }}–{{ $paginator->lastItem() ?? 0 }} จาก {{ $paginator->total() }} รายการ
    </div>
    <ul class="nb-pagination" style="display:flex;align-items:center;gap:6px;list-style:none;margin:0;padding:0;flex-wrap:wrap;">
      @if ($paginator->onFirstPage())
        <li aria-disabled="true">
          <span class="nb-page-link is-disabled" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);color:var(--ink-muted);opacity:0.5;font-size:12.5px;">&lsaquo; ก่อนหน้า</span>
        </li>
      @else
        <li>
          <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="nb-page-link" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-surface);color:var(--ink-primary);font-size:12.5px;font-weight:600;">&lsaquo; ก่อนหน้า</a>
        </li>
      @endif

      @php
        $currentPage = $paginator->currentPage();
        $lastPage = $paginator->lastPage();
        $startPage = max(1, $currentPage - 2);
        $endPage = min($lastPage, $currentPage + 2);
      @endphp

      @if ($startPage > 1)
        <li>
          <a href="{{ $paginator->url(1) }}" class="nb-page-link" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-surface);color:var(--ink-primary);font-size:12.5px;font-weight:600;">1</a>
        </li>
        @if ($startPage > 2)
          <li><span style="padding:0 4px;color:var(--ink-muted);">…</span></li>
        @endif
      @endif

      @for ($page = $startPage; $page <= $endPage; $page++)
        @if ($page === $currentPage)
          <li aria-current="page">
            <span class="nb-page-link is-active" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--brand-forest);background:var(--brand-forest);color:#fff;font-size:12.5px;font-weight:700;">{{ $page }}</span>
          </li>
        @else
          <li>
            <a href="{{ $paginator->url($page) }}" class="nb-page-link" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-surface);color:var(--ink-primary);font-size:12.5px;font-weight:600;">{{ $page }}</a>
          </li>
        @endif
      @endfor

      @if ($endPage < $lastPage)
        @if ($endPage < $lastPage - 1)
          <li><span style="padding:0 4px;color:var(--ink-muted);">…</span></li>
        @endif
        <li>
          <a href="{{ $paginator->url($lastPage) }}" class="nb-page-link" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-surface);color:var(--ink-primary);font-size:12.5px;font-weight:600;">{{ $lastPage }}</a>
        </li>
      @endif

      @if ($paginator->hasMorePages())
        <li>
          <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="nb-page-link" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);background:var(--bg-surface);color:var(--ink-primary);font-size:12.5px;font-weight:600;">ถัดไป &rsaquo;</a>
        </li>
      @else
        <li aria-disabled="true">
          <span class="nb-page-link is-disabled" style="display:inline-flex;align-items:center;justify-content:center;min-width:34px;height:34px;padding:0 10px;border-radius:999px;border:1px solid var(--border-subtle);color:var(--ink-muted);opacity:0.5;font-size:12.5px;">ถัดไป &rsaquo;</span>
        </li>
      @endif
    </ul>
  </nav>
@endif
