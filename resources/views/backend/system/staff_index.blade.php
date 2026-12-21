{{--
  ไฟล์: resources/views/backend/system/staff_index.blade.php
  หน้าที่: หน้ารายชื่อผู้ใช้งานและจัดการสิทธิ์ระบบหลังบ้าน พร้อมการ์ด KPI ตัวกรอง ตารางเปิด/ปิดบัญชี และตารางสรุประดับสิทธิ์ (Role Matrix)
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่เกี่ยวข้อง: GET /backend/staff, /backend/staff/create, /backend/staff/{id}/edit, POST /backend/staff/{id}/toggle-status
  ตัวแปรที่รับเข้ามา: $stats, $filters, $roles, $staffList, $currentUserId
--}}
@extends('backend.layouts.dashboard')

@section('title', 'จัดการผู้ใช้งานระบบหลังบ้าน — DuckRiders')

@section('content')
  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">ตั้งค่าระบบ — ผู้ใช้งานและสิทธิ์ระบบหลังบ้าน</h1>
      <p class="dr-page-sub">ตั้งค่า Username / Password ข้อมูลพนักงาน ตำแหน่ง และระดับสิทธิ์สำหรับล็อกอินระบบ /backend</p>
    </div>
    <div class="dr-head-actions">
      <a href="/backend/dashboard?view=admin" class="dr-btn">ซิงก์สิทธิ์ DRD</a>
      <a href="/backend/staff/create" class="dr-btn dr-btn-primary">
        <span class="material-symbols-outlined" style="font-size:17px;">person_add</span>
        <span>เพิ่มผู้ใช้งานหลังบ้าน</span>
      </a>
    </div>
  </div>

  @include('backend.system._tabs')

  @if(session('red_status'))
    <div class="alert alert-success alert-dismissible fade show" role="alert" style="border-radius:10px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
  @elseif(session('fail_status'))
    <div class="alert alert-warning alert-dismissible fade show" role="alert" style="border-radius:10px;">
      <strong>แจ้งเตือน:</strong> {{ session('fail_status') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
    </div>
  @endif

  {{-- การ์ดสรุป KPI สถานะบัญชีผู้ใช้งานหลังบ้าน --}}
  <div class="dr-kpi-row">
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">บัญชีหลังบ้านทั้งหมด</div>
        <div class="dr-kpi-value">{{ $stats['total'] ?? 0 }} บัญชี</div>
        <div class="dr-kpi-sub">พนักงานและผู้ดูแลระบบ</div>
      </div>
      <div class="dr-kpi-icon"><span class="material-symbols-outlined">badge</span></div>
    </div>
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">เปิดใช้งานปกติ</div>
        <div class="dr-kpi-value" style="color:var(--dr-emerald);">{{ $stats['active'] ?? 0 }} บัญชี</div>
        <div class="dr-kpi-sub">สามารถล็อกอิน /backend ได้</div>
      </div>
      <div class="dr-kpi-icon"><span class="material-symbols-outlined">verified_user</span></div>
    </div>
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">ผู้ดูแลระดับสูง (Admin / Dev)</div>
        <div class="dr-kpi-value">{{ $stats['admins'] ?? 0 }} บัญชี</div>
        <div class="dr-kpi-sub">Master Admin &amp; Programmer</div>
      </div>
      <div class="dr-kpi-icon"><span class="material-symbols-outlined">admin_panel_settings</span></div>
    </div>
    <div class="dr-kpi-card">
      <div>
        <div class="dr-kpi-label">ระงับการใช้งาน</div>
        <div class="dr-kpi-value" style="color:var(--dr-danger);">{{ $stats['inactive'] ?? 0 }} บัญชี</div>
        <div class="dr-kpi-sub">ถูกปิดสิทธิ์ชั่วคราว</div>
      </div>
      <div class="dr-kpi-icon" style="background:#FFDAD6;color:var(--dr-danger);"><span class="material-symbols-outlined">person_off</span></div>
    </div>
  </div>

  {{-- ฟอร์มกรองบัญชีผู้ใช้งานตามคำค้นหา ระดับสิทธิ์ และสถานะ --}}
  <div class="card" style="padding:16px 18px;margin-bottom:16px;">
    <form method="GET" action="/backend/staff" class="row align-items-end">
      <div class="col-md-4 mb-2">
        <label style="font-size:12px;font-weight:700;">ค้นหา (ชื่อ / Username / Email / ตำแหน่ง)</label>
        <input type="text" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="พิมพ์คำค้นหา...">
      </div>
      <div class="col-md-3 mb-2">
        <label style="font-size:12px;font-weight:700;">ระดับสิทธิ์ (Role)</label>
        <select name="role" class="custom-select">
          <option value="">ทั้งหมด</option>
          @foreach($roles as $roleKey => $meta)
            <option value="{{ $roleKey }}" {{ ($filters['role'] ?? '') === $roleKey ? 'selected' : '' }}>
              {{ $meta['short_label'] }} ({{ $roleKey }})
            </option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2 mb-2">
        <label style="font-size:12px;font-weight:700;">สถานะบัญชี</label>
        <select name="status" class="custom-select">
          <option value="">ทั้งหมด</option>
          <option value="1" {{ ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>ใช้งานปกติ</option>
          <option value="0" {{ ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>ปิดใช้งาน</option>
        </select>
      </div>
      <div class="col-md-3 mb-2" style="display:flex;gap:8px;">
        <button type="submit" class="dr-btn dr-btn-primary">กรองข้อมูล</button>
        <a href="/backend/staff" class="dr-btn">ล้างตัวกรอง</a>
      </div>
    </form>
  </div>

  {{-- ตารางรายชื่อผู้ใช้งานหลังบ้าน (ป้องกันไม่ให้กดระงับบัญชีตัวเองผ่าน $isSelf) --}}
  <div class="card mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h3 class="card-title mb-0">รายชื่อผู้ใช้งานหลังบ้าน ({{ $staffList->count() }} รายการ)</h3>
    </div>
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>รหัส</th>
            <th>ผู้ใช้งาน / Username</th>
            <th>ชื่อ-นามสกุล</th>
            <th>ตำแหน่ง &amp; แผนก</th>
            <th>อีเมล &amp; เบอร์โทร</th>
            <th>ระดับสิทธิ์</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($staffList as $item)
            @php
              $roleKey = $item->resolved_role ?? 'ADMIN';
              $badgeCls = \App\Support\BackendRole::badgeClass($roleKey);
              $roleShort = \App\Support\BackendRole::shortLabel($roleKey);
              $isSelf = (int) $item->id === (int) ($currentUserId ?? 0);
            @endphp
            <tr>
              <td class="font-mono-code">#{{ str_pad((string) $item->id, 4, '0', STR_PAD_LEFT) }}</td>
              <td>
                <strong class="font-mono-code" style="color:var(--dr-emerald);">
                  {{ $item->username ?: '— (ยังไม่ตั้ง Username)' }}
                </strong>
                @if($isSelf)
                  <span class="dr-pill dr-pill-info" style="margin-left:4px;">คุณ</span>
                @endif
              </td>
              <td>
                <strong>{{ trim(($item->prefix ?? '') . ' ' . ($item->display_name ?? '')) }}</strong>
              </td>
              <td>
                <div>{{ $item->position ?: '-' }}</div>
                @if(!empty($item->department_name))
                  <small class="text-muted">แผนก: {{ $item->department_name }}</small>
                @endif
              </td>
              <td>
                <div style="font-size:12.5px;">{{ $item->email }}</div>
                @if(!empty($item->phone))
                  <small class="font-mono-code text-muted">{{ $item->phone }}</small>
                @endif
              </td>
              <td>
                <span class="dr-pill {{ $badgeCls }}">{{ $roleShort }}</span>
                <div class="font-mono-code" style="font-size:11px;color:var(--dr-ink-muted);margin-top:2px;">
                  {{ $roleKey }} (type {{ (int) $item->user_type }})
                </div>
              </td>
              <td>
                @if((int) $item->status === 1)
                  <span class="dr-pill dr-pill-success">ใช้งานปกติ</span>
                @else
                  <span class="dr-pill dr-pill-danger">ปิดใช้งาน</span>
                @endif
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <a href="/backend/staff/{{ $item->id }}/edit" class="dr-btn dr-btn-sm">แก้ไข / ตั้งรหัสผ่าน</a>
                  @if(!$isSelf)
                    <form action="/backend/staff/{{ $item->id }}/toggle-status" method="POST" style="margin:0;">
                      @csrf
                      @if((int) $item->status === 1)
                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('ยืนยันระงับการใช้งานบัญชี {{ $item->username ?: $item->email }}?')">ปิดใช้งาน</button>
                      @else
                        <button type="submit" class="btn btn-sm btn-outline-success">เปิดใช้งาน</button>
                      @endif
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" style="text-align:center;padding:28px;color:var(--dr-ink-muted);">ไม่พบบัญชีผู้ใช้งานตามเงื่อนไขที่ค้นหา</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  {{-- ตารางอ้างอิงขอบเขตสิทธิ์ของแต่ละ Role (Role Matrix) --}}
  <div class="card">
    <div class="card-header">
      <h3 class="card-title mb-0">ตารางสรุประดับสิทธิ์ในระบบหลังบ้าน (Role Matrix)</h3>
    </div>
    <div class="table-responsive">
      <table class="table mb-0">
        <thead>
          <tr>
            <th>ระดับสิทธิ์ (Role)</th>
            <th>รหัสสิทธิ์</th>
            <th>ขอบเขตการเข้าถึงในระบบ /backend</th>
          </tr>
        </thead>
        <tbody>
          @foreach($roles as $roleKey => $meta)
            <tr>
              <td><span class="dr-pill {{ $meta['badge_class'] }}">{{ $meta['short_label'] }}</span></td>
              <td class="font-mono-code">{{ $roleKey }} (user_type={{ $meta['user_type'] }})</td>
              <td style="font-size:13px;color:var(--dr-ink-sec);">{{ $meta['description'] }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
@endsection
