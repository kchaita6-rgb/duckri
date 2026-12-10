@extends('new-backend.layouts.app')

@section('title', 'เพิ่มสมาชิกใหม่ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">เพิ่มสมาชิกใหม่</h1>
      <p class="nb-page-sub">สร้างบัญชีลูกค้า (user_type = 1) พร้อมกำหนดระดับสมาชิกและรหัสผ่านเริ่มต้น</p>
    </div>
    <div class="nb-head-tools">
      <a href="/new-backend/members" class="nb-btn">กลับหน้ารายการสมาชิก</a>
    </div>
  </div>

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

  <div class="nb-card" style="max-width:860px;">
    <form method="POST" action="/new-backend/members">
      @csrf

      <div class="nb-form-grid">
        <div class="nb-field">
          <label for="prefix">คำนำหน้า</label>
          <select id="prefix" name="prefix">
            <option value="">-- เลือก --</option>
            @foreach(['นาย', 'นาง', 'นางสาว', 'คุณ'] as $opt)
              <option value="{{ $opt }}" {{ old('prefix') === $opt ? 'selected' : '' }}>{{ $opt }}</option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="username">ชื่อผู้ใช้ (Username)</label>
          <input type="text" id="username" name="username" value="{{ old('username') }}" maxlength="255">
        </div>

        <div class="nb-field">
          <label for="firstname">ชื่อ</label>
          <input type="text" id="firstname" name="firstname" value="{{ old('firstname') }}" maxlength="64">
        </div>

        <div class="nb-field">
          <label for="surname">นามสกุล</label>
          <input type="text" id="surname" name="surname" value="{{ old('surname') }}" maxlength="64">
        </div>

        <div class="nb-field">
          <label for="email">อีเมล <span style="color:var(--status-danger);">*</span></label>
          <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="255">
        </div>

        <div class="nb-field">
          <label for="phone">เบอร์โทรศัพท์ (9–10 หลัก) <span style="color:var(--status-danger);">*</span></label>
          <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required maxlength="10" pattern="[0-9]{9,10}">
        </div>

        <div class="nb-field">
          <label for="level">ระดับสมาชิก <span style="color:var(--status-danger);">*</span></label>
          <select id="level" name="level" required>
            <option value="1" {{ (string) old('level', '1') === '1' ? 'selected' : '' }}>Level 1</option>
            <option value="2" {{ (string) old('level') === '2' ? 'selected' : '' }}>Level 2</option>
            <option value="3" {{ (string) old('level') === '3' ? 'selected' : '' }}>Level 3</option>
          </select>
        </div>

        <div class="nb-field">
          <label for="status">สถานะบัญชี <span style="color:var(--status-danger);">*</span></label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', '1') === '1' ? 'selected' : '' }}>ใช้งานปกติ</option>
            <option value="0" {{ (string) old('status') === '0' ? 'selected' : '' }}>ระงับการใช้งาน</option>
          </select>
        </div>

        <div class="nb-field">
          <label for="password">รหัสผ่าน (อย่างน้อย 8 ตัวอักษร) <span style="color:var(--status-danger);">*</span></label>
          <input type="password" id="password" name="password" minlength="8" autocomplete="new-password" required>
        </div>

        <div class="nb-field">
          <label for="password_confirmation">ยืนยันรหัสผ่าน <span style="color:var(--status-danger);">*</span></label>
          <input type="password" id="password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
        </div>
      </div>

      <div style="margin-top:20px;display:flex;justify-content:flex-end;gap:10px;">
        <a href="/new-backend/members" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-primary">บันทึกสมาชิกใหม่</button>
      </div>
    </form>
  </div>
@endsection
