{{--
  ไฟล์: resources/views/backend/system/staff_form.blade.php
  หน้าที่: หน้าฟอร์มเพิ่ม/แก้ไขผู้ใช้งานระบบหลังบ้าน (กำหนดข้อมูลส่วนตัว ตำแหน่ง แผนก Username/Password สถานะ และระดับสิทธิ์ BackendRole)
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่ส่งฟอร์ม: POST /backend/staff (create) หรือ POST /backend/staff/{id} (edit)
  ตัวแปรที่รับเข้ามา: $mode, $staff, $positions, $roles, $resolvedRole
--}}
@extends('backend.layouts.dashboard')

@section('title', ($mode === 'edit' ? 'แก้ไขผู้ใช้งานหลังบ้าน' : 'เพิ่มผู้ใช้งานหลังบ้าน') . ' — DuckRiders')

@section('content')
  @php
    $isEdit = ($mode === 'edit' && !empty($staff));
    $formAction = $isEdit ? '/backend/staff/' . $staff->id : '/backend/staff';
    $currentPos = old('position', $isEdit ? ($staff->position ?? '') : 'ช่างเทคนิค');
    $isCustomPos = $currentPos !== '' && !in_array($currentPos, $positions, true) && $currentPos !== '__custom__';
    $selectedPos = $isCustomPos ? '__custom__' : ($currentPos ?: 'ช่างเทคนิค');
    $customPosText = old('position_custom', $isCustomPos ? $currentPos : '');
    $selectedRole = old('backend_role', $resolvedRole ?? 'STAFF');
    $selectedStatus = (string) old('status', $isEdit ? (int) $staff->status : 1);
  @endphp

  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">{{ $isEdit ? 'แก้ไขผู้ใช้งานหลังบ้าน: ' . ($staff->username ?: $staff->email) : 'เพิ่มผู้ใช้งานระบบหลังบ้านใหม่' }}</h1>
      <p class="dr-page-sub">กำหนด Username / Password ข้อมูลผู้ใช้งาน ตำแหน่ง และระดับสิทธิ์สำหรับการเข้าสู่ระบบ /backend</p>
    </div>
    <div class="dr-head-actions">
      <a href="/backend/staff" class="dr-btn">
        <span class="material-symbols-outlined" style="font-size:17px;">arrow_back</span>
        <span>กลับหน้ารายชื่อ</span>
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

  @if($errors->any())
    <div class="alert alert-danger" style="border-radius:10px;">
      <strong>กรุณาตรวจสอบข้อมูล:</strong>
      <ul class="mb-0 pl-3 mt-1">
        @foreach($errors->all() as $err)
          <li>{{ $err }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form action="{{ $formAction }}" method="POST">
    @csrf
    <div class="row">
      {{-- คอลัมน์ซ้าย: ข้อมูลผู้ใช้งานส่วนตัว ตำแหน่งงาน แผนก อีเมล และเบอร์โทร --}}
      <div class="col-lg-7 mb-3">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title mb-0">1. ข้อมูลผู้ใช้งานคร่าวๆ &amp; ตำแหน่ง</h3>
          </div>
          <div class="card-body">
            <div class="row">
              <div class="col-md-3 form-group">
                <label>คำนำหน้า</label>
                <input type="text" name="prefix" class="form-control" value="{{ old('prefix', $isEdit ? $staff->prefix : 'คุณ') }}" placeholder="คุณ / นาย / นางสาว">
              </div>
              <div class="col-md-4 form-group">
                <label>ชื่อจริง <span class="text-danger">*</span></label>
                <input type="text" name="firstname" class="form-control" value="{{ old('firstname', $isEdit ? $staff->firstname : '') }}" required placeholder="เช่น สมชาย">
              </div>
              <div class="col-md-5 form-group">
                <label>นามสกุล</label>
                <input type="text" name="surname" class="form-control" value="{{ old('surname', $isEdit ? $staff->surname : '') }}" placeholder="เช่น ใจดี">
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 form-group">
                <label>ตำแหน่งงาน <span class="text-danger">*</span></label>
                <select name="position" id="positionSelect" class="custom-select" required>
                  @foreach($positions as $pos)
                    <option value="{{ $pos }}" {{ $selectedPos === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                  @endforeach
                  <option value="__custom__" {{ $selectedPos === '__custom__' ? 'selected' : '' }}>กำหนดตำแหน่งเอง...</option>
                </select>
              </div>
              <div class="col-md-6 form-group" id="customPositionWrap" style="{{ $selectedPos === '__custom__' ? '' : 'display:none;' }}">
                <label>ระบุตำแหน่งเพิ่มเติม</label>
                <input type="text" name="position_custom" id="positionCustomInput" class="form-control" value="{{ $customPosText }}" placeholder="ระบุตำแหน่งงาน">
              </div>
              <div class="col-md-6 form-group">
                <label>แผนก / ฝ่าย</label>
                <input type="text" name="department_name" class="form-control" value="{{ old('department_name', $isEdit ? ($staff->department_name ?? '') : '') }}" placeholder="เช่น วิศวกรรม, คลังสินค้า, บริหาร">
              </div>
            </div>

            <div class="row">
              <div class="col-md-7 form-group">
                <label>อีเมล (ใช้ล็อกอินและรับแจ้งเตือน DRD)</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $isEdit ? $staff->email : '') }}" placeholder="name@duckriders.co.th (เว้นว่างได้ ระบบจะสร้างอีเมลภายในให้)">
              </div>
              <div class="col-md-5 form-group">
                <label>เบอร์โทรศัพท์</label>
                <input type="text" name="phone" class="form-control font-mono-code" value="{{ old('phone', $isEdit ? $staff->phone : '') }}" placeholder="08xxxxxxxx">
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- คอลัมน์ขวา: ข้อมูลบัญชีล็อกอิน Username, ระดับสิทธิ์ (Role), สถานะบัญชี และรหัสผ่าน --}}
      <div class="col-lg-5 mb-3">
        <div class="card">
          <div class="card-header">
            <h3 class="card-title mb-0">2. บัญชีล็อกอิน (/backend-login) &amp; ระดับสิทธิ์</h3>
          </div>
          <div class="card-body">
            <div class="form-group">
              <label>Username สำหรับล็อกอิน <span class="text-danger">*</span></label>
              <input type="text" name="username" class="form-control font-mono-code" value="{{ old('username', $isEdit ? $staff->username : '') }}" required pattern="[a-zA-Z0-9._-]{3,50}" placeholder="เช่น somchai.eng">
              <small class="text-muted">ตัวอักษรภาษาอังกฤษ ตัวเลข จุด (.) ขีดล่าง (_) หรือขีดกลาง (-) ยาว 3-50 ตัวอักษร</small>
            </div>

            <div class="form-group">
              <label>ระดับสิทธิ์ในระบบหลังบ้าน <span class="text-danger">*</span></label>
              <select name="backend_role" id="roleSelect" class="custom-select" required>
                @foreach($roles as $roleKey => $meta)
                  <option value="{{ $roleKey }}" data-desc="{{ $meta['description'] }}" {{ $selectedRole === $roleKey ? 'selected' : '' }}>
                    {{ $meta['label'] }}
                  </option>
                @endforeach
              </select>
              <div id="roleDescriptionBox" class="mt-2 p-2" style="background:var(--dr-subtle);border:1px solid var(--dr-border);border-radius:8px;font-size:12.5px;color:var(--dr-ink-sec);">
                {{ \App\Support\BackendRole::description($selectedRole) }}
              </div>
            </div>

            <div class="form-group">
              <label>สถานะบัญชี</label>
              <select name="status" class="custom-select">
                <option value="1" {{ $selectedStatus === '1' ? 'selected' : '' }}>เปิดใช้งาน (Active)</option>
                <option value="0" {{ $selectedStatus === '0' ? 'selected' : '' }}>ปิดใช้งาน (Suspended)</option>
              </select>
            </div>

            <hr>

            <div class="form-group">
              <label>
                {{ $isEdit ? 'รหัสผ่านใหม่ (เว้นว่างหากไม่ต้องการเปลี่ยน)' : 'Password สำหรับล็อกอิน' }}
                @if(!$isEdit)<span class="text-danger">*</span>@endif
              </label>
              <div class="input-group">
                <input type="text" name="password" id="staffPasswordInput" class="form-control font-mono-code" minlength="8" {{ $isEdit ? '' : 'required' }} placeholder="อย่างน้อย 8 ตัวอักษร">
                <div class="input-group-append">
                  <button type="button" class="btn btn-outline-secondary" onclick="generateStaffPassword()">สุ่มรหัส</button>
                </div>
              </div>
            </div>

            <div class="form-group mb-0">
              <label>ยืนยันรหัสผ่าน @if(!$isEdit)<span class="text-danger">*</span>@endif</label>
              <input type="text" name="password_confirmation" id="staffPasswordConfirmInput" class="form-control font-mono-code" minlength="8" {{ $isEdit ? '' : 'required' }} placeholder="กรอกรหัสผ่านให้ตรงกัน">
            </div>
          </div>
          <div class="card-footer d-flex justify-content-between">
            <a href="/backend/staff" class="dr-btn">ยกเลิก</a>
            <button type="submit" class="dr-btn dr-btn-primary">
              <span class="material-symbols-outlined" style="font-size:17px;">save</span>
              <span>{{ $isEdit ? 'บันทึกการเปลี่ยนแปลง' : 'สร้างบัญชีผู้ใช้งาน' }}</span>
            </button>
          </div>
        </div>
      </div>
    </div>
  </form>

  {{-- สคริปต์สุ่มรหัสผ่าน 10 ตัวอักษร, สลับแสดงช่องกำหนดตำแหน่งเอง (__custom__) และแสดงคำอธิบายตามสิทธิ์ที่เลือก --}}
  <script>
    function generateStaffPassword() {
      var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789!@#$';
      var out = '';
      for (var i = 0; i < 10; i++) {
        out += chars.charAt(Math.floor(Math.random() * chars.length));
      }
      var pw = document.getElementById('staffPasswordInput');
      var pwc = document.getElementById('staffPasswordConfirmInput');
      if (pw) pw.value = out;
      if (pwc) pwc.value = out;
    }

    (function () {
      var posSel = document.getElementById('positionSelect');
      var customWrap = document.getElementById('customPositionWrap');
      if (posSel && customWrap) {
        posSel.addEventListener('change', function () {
          customWrap.style.display = posSel.value === '__custom__' ? '' : 'none';
        });
      }

      var roleSel = document.getElementById('roleSelect');
      var roleBox = document.getElementById('roleDescriptionBox');
      if (roleSel && roleBox) {
        roleSel.addEventListener('change', function () {
          var opt = roleSel.options[roleSel.selectedIndex];
          roleBox.textContent = (opt && opt.getAttribute('data-desc')) || '';
        });
      }
    })();
  </script>
@endsection
