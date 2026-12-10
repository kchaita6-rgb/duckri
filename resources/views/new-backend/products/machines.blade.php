@extends('new-backend.layouts.app')

@section('title', 'เครื่องจักร & โซลูชัน — Duckriders')

@push('styles')
<style>
  .nb-filter-bar-mc {
    display: grid;
    grid-template-columns: 2fr 1fr auto;
    gap: 10px;
    align-items: end;
  }
  .nb-thumb {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid var(--border-subtle);
    background: var(--bg-subtle);
    display: block;
  }
  .nb-thumb-empty {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    border: 1px dashed var(--border-strong);
    background: var(--bg-subtle);
    color: var(--ink-muted);
    font-size: 10px;
    display: grid;
    place-items: center;
  }
  .nb-pagination-wrap nav { display: flex; justify-content: flex-end; margin-top: 16px; }
  .nb-pagination-wrap .pagination {
    display: inline-flex;
    list-style: none;
    gap: 6px;
    margin: 0;
    padding: 0;
    flex-wrap: wrap;
  }
  .nb-pagination-wrap .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-surface);
    font-size: 13px;
    font-weight: 600;
    color: var(--ink-secondary);
  }
  .nb-pagination-wrap .page-item.active .page-link {
    background: var(--brand-forest);
    border-color: var(--brand-forest);
    color: #fff;
  }
  .nb-pagination-wrap .page-item.disabled .page-link {
    opacity: 0.45;
    pointer-events: none;
  }
  @media (max-width: 780px) {
    .nb-filter-bar-mc { grid-template-columns: 1fr; }
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">เครื่องจักร &amp; โซลูชัน ({{ $machines->total() }})</h1>
      <p class="nb-page-sub">จัดการข้อมูลเครื่องจักร (Solutions) ราคาประมาณการ สถานะ และรูปภาพประกอบ</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.products') }}" class="nb-btn">กลับหน้าสินค้า &amp; เครื่องจักร</a>
      <a href="{{ route('new-backend.machines.create') }}" class="nb-btn nb-btn-forest">+ เพิ่มเครื่องจักรใหม่</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif

  <div class="nb-card" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('new-backend.machines') }}" class="nb-filter-bar-mc">
      <div class="nb-field">
        <label for="mcQ">ค้นหาเครื่องจักร</label>
        <input type="text" id="mcQ" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="ชื่อเครื่องจักร, คำอธิบายย่อ...">
      </div>
      <div class="nb-field">
        <label for="mcStatus">สถานะ</label>
        <select id="mcStatus" name="status">
          <option value="">ทั้งหมด</option>
          <option value="1" {{ (string) ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>เผยแพร่ (1)</option>
          <option value="0" {{ (string) ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>ซ่อน (0)</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-forest">กรองข้อมูล</button>
        <a href="{{ route('new-backend.machines') }}" class="nb-btn">ล้างค่า</a>
      </div>
    </form>
  </div>

  <div class="nb-card">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>รูป</th>
            <th>ชื่อเครื่องจักร</th>
            <th>คำอธิบายย่อ</th>
            <th>ราคาประมาณ</th>
            <th>รูปภาพ</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($machines as $m)
            @php
              $cover = $machineCovers[$m->id] ?? null;
              $imgCount = $machineImageCounts[$m->id] ?? 0;
            @endphp
            <tr>
              <td>{{ $m->id }}</td>
              <td>
                @if($cover)
                  <img src="/backend/img/solutions/solution_{{ $m->id }}/{{ $cover }}" alt="{{ $m->name }}" class="nb-thumb">
                @else
                  <div class="nb-thumb-empty">ไม่มีรูป</div>
                @endif
              </td>
              <td><strong>{{ $m->name }}</strong></td>
              <td style="max-width:260px;">{{ \Illuminate\Support\Str::limit($m->about ?: '-', 80) }}</td>
              <td><strong>฿{{ number_format((float) $m->price, 0) }}</strong></td>
              <td><span class="nb-badge nb-badge-neutral">{{ $imgCount }} รูป</span></td>
              <td>
                <span class="nb-badge {{ (int) $m->status === 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">
                  {{ (int) $m->status === 1 ? 'เผยแพร่' : 'ซ่อน' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;align-items:center;">
                  <a href="{{ route('new-backend.machines.show', ['id' => $m->id]) }}" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;">ดู</a>
                  <a href="{{ route('new-backend.machines.edit', ['id' => $m->id]) }}" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;">แก้ไข</a>
                  <form method="POST" action="{{ route('new-backend.machines.destroy', ['id' => $m->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบเครื่องจักร {{ $m->name }}?" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;color:var(--status-danger);">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;color:var(--ink-muted);padding:26px;">ไม่พบรายการเครื่องจักร</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="nb-pagination-wrap">
      {{ $machines->links() }}
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.js-confirm-delete').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = this.getAttribute('data-confirm-msg') || 'ยืนยันการลบเครื่องจักรนี้?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });
</script>
@endpush
