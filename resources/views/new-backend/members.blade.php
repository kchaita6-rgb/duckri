@extends('new-backend.layouts.app')

@section('title', 'จัดการสมาชิก — Duckriders')

@push('styles')
<style>
  .nb-filter-bar {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
  }
  .nb-filter-group {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
  }
  .nb-filter-select {
    height: 40px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-surface);
    font-family: inherit;
    font-size: 13.5px;
    color: var(--ink-primary);
    outline: none;
  }
  .nb-filter-select:focus {
    border-color: var(--brand-forest);
  }
  .nb-pagination-wrap {
    margin-top: 18px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 12px;
  }
  .pagination {
    display: flex;
    flex-wrap: wrap;
    list-style: none;
    margin: 0;
    padding: 0;
    gap: 6px;
  }
  .page-item .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    height: 36px;
    padding: 0 12px;
    border-radius: 999px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-surface);
    color: var(--ink-primary);
    font-size: 13px;
    font-weight: 600;
    transition: background 0.15s ease, border-color 0.15s ease;
  }
  .page-item .page-link:hover {
    background: var(--bg-subtle);
    border-color: var(--border-strong);
  }
  .page-item.active .page-link {
    background: var(--brand-forest);
    border-color: var(--brand-forest);
    color: #fff;
  }
  .page-item.disabled .page-link {
    opacity: 0.45;
    pointer-events: none;
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">รายการสมาชิก</h1>
      <p class="nb-page-sub">ข้อมูลลูกค้าและสมาชิกที่ลงทะเบียนในระบบ ({{ $members->total() }} ราย · แสดงข้อมูลแบบปกป้องความเป็นส่วนตัว PDPA)</p>
    </div>
    <div class="nb-head-tools">
      <a href="/new-backend/members/create" class="nb-btn nb-btn-primary">+ เพิ่มสมาชิกใหม่</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
    </div>
  @endif

  @if(session('fail_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-danger);background:var(--status-danger-bg);color:#B91C1C;padding:14px 18px;">
      <strong>ไม่สามารถดำเนินการได้:</strong> {{ session('fail_status') }}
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

  <div class="nb-card" style="margin-bottom:16px;">
    <div class="nb-filter-bar" style="margin-bottom:0;">
      <div class="nb-filter-group">
        <form method="POST" action="/new-backend/members/filter" class="nb-filter-group">
          @csrf
          <input type="hidden" name="level" value="{{ $filters['level'] ?? '' }}">
          <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
          <div class="nb-search-box" style="min-width:260px;">
            <input type="text" name="q" value="{{ !empty($filters['q_is_masked']) ? '' : ($filters['q'] ?? '') }}" placeholder="ค้นหา ID / ชื่อ / Username / อีเมล / เบอร์โทร">
          </div>
          <button type="submit" class="nb-btn nb-btn-forest">ค้นหา</button>
        </form>

        @if(($filters['q'] ?? '') !== '')
          <span class="nb-badge nb-badge-info">กำลังค้นหา: {{ $filters['q_display'] ?? $filters['q'] }}</span>
          <form method="POST" action="/new-backend/members/filter" style="display:inline;">
            @csrf
            <input type="hidden" name="reset" value="1">
            <button type="submit" class="nb-btn">ล้างคำค้นหา</button>
          </form>
        @endif
      </div>

      <form method="GET" action="/new-backend/members" class="nb-filter-group">
        <select name="level" class="nb-filter-select" aria-label="กรองตามระดับสมาชิก">
          <option value="">ระดับสมาชิกทั้งหมด</option>
          <option value="1" {{ ($filters['level'] ?? '') === '1' ? 'selected' : '' }}>Level 1</option>
          <option value="2" {{ ($filters['level'] ?? '') === '2' ? 'selected' : '' }}>Level 2</option>
          <option value="3" {{ ($filters['level'] ?? '') === '3' ? 'selected' : '' }}>Level 3</option>
        </select>

        <select name="status" class="nb-filter-select" aria-label="กรองตามสถานะ">
          <option value="">สถานะทั้งหมด</option>
          <option value="1" {{ ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>ใช้งานปกติ</option>
          <option value="0" {{ ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>ระงับ</option>
        </select>

        <button type="submit" class="nb-btn">กรองข้อมูล</button>
        <a href="/new-backend/members" class="nb-btn">รีเซ็ตตัวกรอง</a>
      </form>
    </div>
  </div>

  <div class="nb-card">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>รหัสสมาชิก</th>
            <th>ชื่อ-นามสกุล</th>
            <th>ระดับ</th>
            <th>อีเมล (PDPA)</th>
            <th>เบอร์โทร (PDPA)</th>
            <th>ที่อยู่จัดส่ง</th>
            <th>สถานะ</th>
            <th>วันที่สมัคร</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($members as $m)
            @php
              $fullName = trim($m->prefix . ' ' . $m->firstname . ' ' . $m->surname);
              $displayName = $fullName !== '' ? $fullName : ($m->username ?: '-');
              $addrCount = (int) ($addressCounts[$m->id] ?? 0);
            @endphp
            <tr>
              <td><strong>#{{ sprintf('%05d', $m->id) }}</strong></td>
              <td>
                <strong>{{ $displayName }}</strong>
                @if($m->username)
                  <div style="font-size:12px;color:var(--ink-muted);">{{ $m->username }}</div>
                @endif
              </td>
              <td><span class="nb-badge nb-badge-info">Level {{ (int) $m->level }}</span></td>
              <td>{{ \App\Http\Controllers\NewBackend\MemberController::maskEmail($m->email) }}</td>
              <td>{{ \App\Http\Controllers\NewBackend\MemberController::maskPhone($m->phone) }}</td>
              <td><span class="nb-badge nb-badge-neutral">{{ $addrCount }} รายการ</span></td>
              <td>
                <span class="nb-badge {{ (int) $m->status === 1 ? 'nb-badge-ok' : 'nb-badge-danger' }}">
                  {{ (int) $m->status === 1 ? 'ใช้งานปกติ' : 'ระงับ' }}
                </span>
              </td>
              <td style="white-space:nowrap;color:var(--ink-muted);font-size:12.5px;">{{ $m->created_at ? $m->created_at->format('Y-m-d') : '-' }}</td>
              <td>
                <div style="display:flex;align-items:center;gap:6px;flex-wrap:wrap;">
                  <a href="/new-backend/members/{{ $m->id }}" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;">ดูข้อมูล</a>
                  <a href="/new-backend/members/{{ $m->id }}/edit" class="nb-btn nb-btn-forest" style="height:30px;padding:0 12px;font-size:12px;">แก้ไข</a>
                  <form method="POST" action="/new-backend/members/{{ $m->id }}" style="display:inline;" onsubmit="return confirm('ยืนยันการลบข้อมูลสมาชิกนี้?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;color:#B91C1C;border-color:#FECACA;background:#FEF2F2;">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" style="text-align:center;padding:28px;color:var(--ink-muted);">ไม่พบข้อมูลสมาชิกที่ตรงกับเงื่อนไข</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($members->hasPages())
      <div class="nb-pagination-wrap">
        <div style="font-size:13px;color:var(--ink-muted);">
          แสดง {{ $members->firstItem() }}–{{ $members->lastItem() }} จากทั้งหมด {{ $members->total() }} ราย
        </div>
        <div>
          {{ $members->links() }}
        </div>
      </div>
    @endif
  </div>
@endsection
