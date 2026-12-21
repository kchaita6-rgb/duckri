{{--
  ไฟล์: resources/views/backend/system/audit_logs.blade.php
  หน้าที่: หน้าตรวจสอบประวัติการใช้งานระบบและความปลอดภัย (Audit Trail, โซนเวลา Asia/Bangkok) พร้อมตัวกรองค้นหา Action/Role/ช่วงวันที่
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่เกี่ยวข้อง: GET /backend/audit-logs
  ตัวแปรที่รับเข้ามา: $logs (Paginator), $actions, $filters, $auditError
--}}
@extends('backend.layouts.dashboard')

@section('title', 'บันทึกการใช้งานระบบ (Audit Logs) — DuckRiders')

@section('content')
  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">ตั้งค่าระบบ เนื้อหา และการสื่อสาร — บันทึกการใช้งาน (Audit Logs)</h1>
      <p class="dr-page-sub">ตรวจสอบประวัติการเปลี่ยนแปลงข้อมูล ระบบความปลอดภัย และการเข้าถึงในระดับองค์กร</p>
    </div>
    <div class="dr-head-actions">
      <a href="/backend/dashboard?view=admin" class="dr-btn">จัดการสิทธิ์ผู้ปฏิบัติงาน DRD</a>
      <a href="/backend/audit-logs" class="dr-btn dr-btn-primary">
        <span class="material-symbols-outlined" style="font-size:17px;">refresh</span>
        <span>รีเฟรชข้อมูล</span>
      </a>
    </div>
  </div>

  @include('backend.system._tabs')

  @if(!empty($auditError))
    <div class="alert alert-warning" style="border-radius:10px;margin-bottom:16px;">
      {{ $auditError }}
    </div>
  @endif

  <div class="card" style="padding:12px 16px;background:var(--dr-subtle);display:flex;flex-direction:row;align-items:center;gap:10px;margin-bottom:16px;">
    <span class="material-symbols-outlined" style="color:var(--dr-emerald);font-size:20px;">verified_user</span>
    <span style="font-size:13px;font-weight:600;color:var(--dr-ink-sec);">
      Audit Trail (Asia/Bangkok) — บันทึก Action สำคัญ เป้าหมายการแก้ไข รายละเอียด JSON และ IP Address
    </span>
  </div>

  {{-- ฟอร์มกรองประวัติ Audit Logs ตามคำค้นหา, Action, สิทธิ์ (Role 4/8) และช่วงวันที่ --}}
  <div class="card" style="padding:16px 18px;margin-bottom:16px;">
    <form method="GET" action="/backend/audit-logs" class="row align-items-end">
      <div class="col-md-3 mb-2">
        <label style="font-size:12px;font-weight:700;">ค้นหา (Target / Action / IP)</label>
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="เช่น order, 127.0.0.1...">
      </div>
      <div class="col-md-2 mb-2">
        <label style="font-size:12px;font-weight:700;">Action</label>
        <select name="action" class="custom-select">
          <option value="">ทั้งหมด</option>
          @foreach(($actions ?? []) as $act)
            <option value="{{ $act }}" {{ (string) ($filters['action'] ?? '') === (string) $act ? 'selected' : '' }}>{{ $act }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 mb-2">
        <label style="font-size:12px;font-weight:700;">สิทธิ์ (Role)</label>
        <select name="user_type" class="custom-select">
          <option value="">ทั้งหมด</option>
          <option value="4" {{ (string) ($filters['user_type'] ?? '') === '4' ? 'selected' : '' }}>Role 4 (Master)</option>
          <option value="8" {{ (string) ($filters['user_type'] ?? '') === '8' ? 'selected' : '' }}>Role 8 (Programmer)</option>
        </select>
      </div>
      <div class="col-md-2 mb-2">
        <label style="font-size:12px;font-weight:700;">ตั้งแต่วันที่</label>
        <input type="date" name="date_from" value="{{ $filters['date_from'] ?? '' }}" class="form-control">
      </div>
      <div class="col-md-2 mb-2">
        <label style="font-size:12px;font-weight:700;">ถึงวันที่</label>
        <input type="date" name="date_to" value="{{ $filters['date_to'] ?? '' }}" class="form-control">
      </div>
      <div class="col-md-1 mb-2" style="display:flex;gap:6px;flex-wrap:wrap;">
        <button type="submit" class="dr-btn dr-btn-primary">กรอง</button>
        <a href="/backend/audit-logs" class="dr-btn">ล้าง</a>
      </div>
    </form>
  </div>

  {{-- ตารางแสดงรายการ Audit Trail พร้อมจัดสีป้าย Action และแปลงรายละเอียด JSON ให้อ่านง่าย --}}
  <div class="card">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>วัน-เวลา</th>
            <th>User / Role</th>
            <th>หมวด / รหัสอ้างอิง</th>
            <th>Action</th>
            <th>รายละเอียดการเปลี่ยนแปลง</th>
            <th>IP Address</th>
          </tr>
        </thead>
        <tbody>
          @php
            $jsonFlags = JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | (defined('JSON_INVALID_UTF8_SUBSTITUTE') ? JSON_INVALID_UTF8_SUBSTITUTE : 0);
          @endphp
          @forelse(($logs ?? []) as $log)
            @php
              $actionName = (string) ($log->action ?? '-');
              $actLower = strtolower($actionName);
              $pillCls = (strpos($actLower, 'delete') !== false || strpos($actLower, 'fail') !== false || strpos($actLower, 'throttl') !== false)
                ? 'dr-pill-danger'
                : (strpos($actLower, 'adjust') !== false || strpos($actLower, 'block') !== false ? 'dr-pill-warn' : 'dr-pill-success');
              $userTypeInt = (int) ($log->user_type ?? 0);
              $targetType = $log->target_type ?? null;
              $targetId = $log->target_id ?? null;
              $rawDetails = $log->details ?? null;
              if (is_array($rawDetails) && count($rawDetails) > 0) {
                $detailsText = json_encode($rawDetails, $jsonFlags) ?: '-';
              } elseif (is_string($rawDetails) && trim($rawDetails) !== '') {
                $detailsText = $rawDetails;
              } else {
                $detailsText = '-';
              }
            @endphp
            <tr>
              <td class="font-mono-code" style="white-space:nowrap;font-size:12px;">{{ $log->created_at ?? '-' }}</td>
              <td>
                <span class="font-mono-code" style="font-weight:700;">#{{ $log->user_id ?? '-' }}</span>
                @if($userTypeInt === 8)
                  <span class="dr-pill dr-pill-info">Programmer</span>
                @elseif($userTypeInt === 4)
                  <span class="dr-pill dr-pill-success">Master</span>
                @else
                  <span class="dr-pill dr-pill-neutral">Guest/Other</span>
                @endif
              </td>
              <td class="font-mono-code" style="font-size:12px;">
                {{ $targetType ? $targetType . '#' . ($targetId ?? '-') : '-' }}
              </td>
              <td><span class="dr-pill {{ $pillCls }} font-mono-code">{{ $actionName }}</span></td>
              <td class="font-mono-code" style="font-size:11.5px;max-width:340px;word-break:break-word;">
                {{ $detailsText }}
              </td>
              <td class="font-mono-code" style="font-size:12px;white-space:nowrap;">{{ $log->ip_address ?? '-' }}</td>
            </tr>
          @empty
            <tr>
              <td colspan="6" style="text-align:center;padding:28px;color:var(--dr-ink-muted);">ยังไม่มีบันทึกการใช้งานในระบบ</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if(is_object($logs) && method_exists($logs, 'links'))
      <div class="card-footer bg-white">
        {{ $logs->links() }}
      </div>
    @endif
  </div>
@endsection
