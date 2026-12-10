@extends('new-backend.layouts.app')

@section('title', 'Audit Logs — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">บันทึกการตรวจสอบระบบ (Audit Logs)</h1>
      <p class="nb-page-sub">บันทึกเหตุการณ์สำคัญและสิทธิ์การเข้าถึง (เฉพาะ Role 8 · ข้อมูลส่วนบุคคลถูกปกปิดอัตโนมัติ)</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings') }}" class="nb-btn">กลับหน้าตั้งค่า</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('new-backend.audit_logs') }}" class="nb-filter-row">
      <div class="nb-field">
        <label for="action">Action</label>
        <select id="action" name="action">
          <option value="">ทั้งหมด</option>
          @foreach($actions ?? [] as $act)
            <option value="{{ $act }}" {{ (string) ($filters['action'] ?? '') === (string) $act ? 'selected' : '' }}>{{ $act }}</option>
          @endforeach
        </select>
      </div>

      <div class="nb-field">
        <label for="user_type">Role</label>
        <select id="user_type" name="user_type">
          <option value="">ทั้งหมด</option>
          <option value="4" {{ (string) ($filters['user_type'] ?? '') === '4' ? 'selected' : '' }}>Role 4 (Master)</option>
          <option value="8" {{ (string) ($filters['user_type'] ?? '') === '8' ? 'selected' : '' }}>Role 8 (Programmer)</option>
        </select>
      </div>

      <div class="nb-field">
        <label for="date_from">ตั้งแต่วันที่</label>
        <input type="date" id="date_from" name="date_from" value="{{ $filters['date_from'] ?? '' }}">
      </div>

      <div class="nb-field">
        <label for="date_to">ถึงวันที่</label>
        <input type="date" id="date_to" name="date_to" value="{{ $filters['date_to'] ?? '' }}">
      </div>

      <div class="nb-field" style="flex:1;min-width:180px;">
        <label for="search">ค้นหา</label>
        <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Target / ID / IP">
      </div>

      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-forest">กรองข้อมูล</button>
        <a href="{{ route('new-backend.audit_logs') }}" class="nb-btn">ล้างค่า</a>
      </div>
    </form>
  </div>

  <div class="nb-card">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>เวลา</th>
            <th>User ID</th>
            <th>Role</th>
            <th>Action</th>
            <th>Target</th>
            <th>Details</th>
            <th>IP</th>
          </tr>
        </thead>
        <tbody>
          @forelse($logs as $log)
            <tr>
              <td style="white-space:nowrap;">{{ $log->created_at }}</td>
              <td>{{ $log->user_id ?? '-' }}</td>
              <td>
                @if((int) $log->user_type === 8)
                  <span class="nb-badge nb-badge-forest">Role 8</span>
                @elseif((int) $log->user_type === 4)
                  <span class="nb-badge nb-badge-amber">Role 4</span>
                @else
                  {{ $log->user_type ?? '-' }}
                @endif
              </td>
              <td><strong>{{ $log->action }}</strong></td>
              <td>{{ $log->target_type ? $log->target_type . '#' . ($log->target_id ?? '-') : '-' }}</td>
              <td style="max-width:340px;font-size:12px;word-break:break-word;">
                @if(is_array($log->details) && count($log->details) > 0)
                  {{ json_encode($log->details, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}
                @else
                  -
                @endif
              </td>
              <td>{{ $log->ip_address ?? '-' }}</td>
            </tr>
          @empty
            <tr><td colspan="7" style="text-align:center;color:var(--ink-muted);">ยังไม่มีบันทึกเหตุการณ์</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($logs, 'links'))
      <div class="nb-pagination-wrap">
        {{ $logs->links() }}
      </div>
    @endif
  </div>
@endsection
