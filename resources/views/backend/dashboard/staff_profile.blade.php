{{--
  ไฟล์: resources/views/backend/dashboard/staff_profile.blade.php
  หน้าที่: หน้าโปรไฟล์พนักงานหลังบ้าน ใช้ตรวจสอบระดับสิทธิ์ แก้ไขข้อมูลส่วนตัว/ตำแหน่ง และเปลี่ยนรหัสผ่านของตนเอง
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่ส่งฟอร์ม: POST /backend/staff_profile/update, POST /backend/staff_update_password
  ตัวแปรที่รับเข้ามา: $user, $username, $displayName, $positions, $roleBadge, $roleLabel, $resolvedRole, $roleDescription
--}}
@extends('backend.layouts.dashboard')
@section('content')
{{-- เตรียมตัวแปรรายการตำแหน่งงานและตรวจสอบว่าใช้ตำแหน่งที่กำหนดเอง (__custom__) หรือไม่ --}}
@php
  $u = $user ?? null;
  $currentPos = old('position', $u ? ($u->position ?? '') : '');
  $posList = $positions ?? \App\Support\BackendRole::POSITIONS;
  $isCustomPos = $currentPos !== '' && !in_array($currentPos, $posList, true) && $currentPos !== '__custom__';
  $selectedPos = $isCustomPos ? '__custom__' : ($currentPos ?: 'ช่างเทคนิค');
  $customPosText = old('position_custom', $isCustomPos ? $currentPos : '');
@endphp

<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">โปรไฟล์พนักงาน ({{ $displayName ?? $username }})</h1>
    <p class="dr-page-sub">ตรวจสอบระดับสิทธิ์ในระบบหลังบ้าน แก้ไขข้อมูลส่วนตัว และเปลี่ยนรหัสผ่านของคุณ</p>
  </div>
  <div>
    <span class="dr-pill {{ $roleBadge ?? 'dr-pill-neutral' }}">{{ $roleLabel ?? 'Staff' }}</span>
  </div>
</div>
@include('backend.system._tabs')

<div class="content">
  <div class="container-fluid">
    @if(session('red_status'))
      <div class="alert alert-success alert-dismissable" role="alert" style="border-radius:10px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h5 class="alert-heading font-w300 my-1"><i class="fa-solid fa-circle-check"></i> บันทึกสำเร็จ</h5>
        <p class="mb-0">{{ session('red_status') }}</p>
      </div>
    @elseif(session('fail_status'))
      <div class="alert alert-warning alert-dismissable" role="alert" style="border-radius:10px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h5 class="alert-heading font-w300 my-1"><i class="fa-solid fa-triangle-exclamation"></i> ผิดพลาด</h5>
        <p class="mb-0">{{ session('fail_status') }}</p>
      </div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger alert-dismissable" role="alert" style="border-radius:10px;">
        <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>
        <h5 class="alert-heading font-w300 my-1"><i class="fa-solid fa-triangle-exclamation"></i> กรุณาตรวจสอบข้อมูล</h5>
        <ul class="mb-0 pl-3">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row">
      {{-- คอลัมน์ซ้าย: ฟอร์มแก้ไขข้อมูลผู้ใช้งาน ตำแหน่ง แผนก และเบอร์โทร --}}
      <div class="col-lg-7 mb-3">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title mb-0">ข้อมูลผู้ใช้งาน &amp; ตำแหน่ง</h3>
          </div>
          <form action="/backend/staff_profile/update" method="post">
            @csrf
            <div class="card-body">
              <div class="p-3 mb-3" style="background:var(--dr-subtle);border:1px solid var(--dr-border);border-radius:10px;">
                <div style="font-size:12px;color:var(--dr-ink-muted);font-weight:700;">ระดับสิทธิ์ในระบบหลังบ้านของคุณ</div>
                <div class="mt-1">
                  <span class="dr-pill {{ $roleBadge ?? 'dr-pill-neutral' }}">{{ $roleLabel ?? ($resolvedRole ?? 'STAFF') }}</span>
                </div>
                @if(!empty($roleDescription))
                  <div style="font-size:12.5px;color:var(--dr-ink-sec);margin-top:6px;">{{ $roleDescription }}</div>
                @endif
              </div>

              <div class="row">
                <div class="col-md-6 form-group">
                  <label>Username สำหรับเข้าสู่ระบบ <span class="text-danger">*</span></label>
                  <input type="text" name="username" class="form-control font-mono-code" value="{{ old('username', $u ? $u->username : $username) }}" required pattern="[a-zA-Z0-9._-]{3,50}">
                </div>
                <div class="col-md-6 form-group">
                  <label>อีเมล</label>
                  <input type="email" name="email" class="form-control" value="{{ old('email', $u ? $u->email : '') }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-3 form-group">
                  <label>คำนำหน้า</label>
                  <input type="text" name="prefix" class="form-control" value="{{ old('prefix', $u ? $u->prefix : '') }}">
                </div>
                <div class="col-md-4 form-group">
                  <label>ชื่อจริง <span class="text-danger">*</span></label>
                  <input type="text" name="firstname" class="form-control" value="{{ old('firstname', $u ? $u->firstname : '') }}" required>
                </div>
                <div class="col-md-5 form-group">
                  <label>นามสกุล</label>
                  <input type="text" name="surname" class="form-control" value="{{ old('surname', $u ? $u->surname : '') }}">
                </div>
              </div>

              <div class="row">
                <div class="col-md-6 form-group">
                  <label>ตำแหน่ง <span class="text-danger">*</span></label>
                  <select name="position" id="profilePositionSelect" class="custom-select" required>
                    @foreach($posList as $pos)
                      <option value="{{ $pos }}" {{ $selectedPos === $pos ? 'selected' : '' }}>{{ $pos }}</option>
                    @endforeach
                    <option value="__custom__" {{ $selectedPos === '__custom__' ? 'selected' : '' }}>กำหนดตำแหน่งเอง...</option>
                  </select>
                </div>
                <div class="col-md-6 form-group" id="profileCustomPosWrap" style="{{ $selectedPos === '__custom__' ? '' : 'display:none;' }}">
                  <label>ระบุตำแหน่งเพิ่มเติม</label>
                  <input type="text" name="position_custom" class="form-control" value="{{ $customPosText }}">
                </div>
                <div class="col-md-6 form-group">
                  <label>แผนก</label>
                  <input type="text" name="department_name" class="form-control" value="{{ old('department_name', $u ? ($u->department_name ?? '') : '') }}">
                </div>
                <div class="col-md-6 form-group">
                  <label>เบอร์โทรศัพท์</label>
                  <input type="text" name="phone" id="phone" class="form-control font-mono-code" value="{{ old('phone', $u ? $u->phone : '') }}">
                </div>
              </div>
            </div>
            <div class="card-footer text-right">
              <button type="submit" class="dr-btn dr-btn-primary">
                <span class="material-symbols-outlined" style="font-size:17px;">save</span>
                <span>บันทึกข้อมูลส่วนตัว</span>
              </button>
            </div>
          </form>
        </div>
      </div>

      {{-- คอลัมน์ขวา: ฟอร์มเปลี่ยนรหัสผ่านส่วนตัว พร้อมปุ่มสุ่มรหัสผ่าน 10 ตัวอักษร --}}
      <div class="col-lg-5 mb-3">
        <div class="card card-primary">
          <div class="card-header">
            <h3 class="card-title mb-0">เปลี่ยนรหัสผ่าน</h3>
          </div>
          <form action="/backend/staff_update_password" method="post">
            @csrf
            <div class="card-body">
              <div class="form-group">
                <label>รหัสผ่านใหม่ (อย่างน้อย 8 ตัวอักษร)</label>
                <div class="input-group">
                  <input type="text" name="password" id="password" class="form-control font-mono-code" minlength="8" required>
                  <div class="input-group-append">
                    <button type="button" class="btn btn-primary" onclick="random_text()">Random</button>
                  </div>
                </div>
              </div>
              <div class="form-group mb-0">
                <label>ยืนยันรหัสผ่านใหม่</label>
                <input type="text" name="password_confirmation" id="password_confirmation" class="form-control font-mono-code" minlength="8" required>
              </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
              <a href="/backend/dashboard" class="dr-btn">กลับ Dashboard</a>
              <button type="submit" class="dr-btn dr-btn-primary">
                <span class="material-symbols-outlined" style="font-size:17px;">lock_reset</span>
                <span>อัปเดตรหัสผ่าน</span>
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- สคริปต์สุ่มรหัสผ่าน (ตัดตัวอักษรที่สับสนง่ายออก) และสลับแสดงช่องระบุตำแหน่งเพิ่มเติมเมื่อเลือก __custom__ --}}
<script>
  function makeid(length) {
    var result = '';
    var characters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghijkmnopqrstuvwxyz23456789';
    for (var i = 0; i < length; i++) {
      result += characters.charAt(Math.floor(Math.random() * characters.length));
    }
    return result;
  }

  function random_text() {
    var val = makeid(10);
    document.getElementById('password').value = val;
    var conf = document.getElementById('password_confirmation');
    if (conf) conf.value = val;
  }

  (function () {
    var sel = document.getElementById('profilePositionSelect');
    var wrap = document.getElementById('profileCustomPosWrap');
    if (sel && wrap) {
      sel.addEventListener('change', function () {
        wrap.style.display = sel.value === '__custom__' ? '' : 'none';
      });
    }
  })();
</script>
@endsection
