@extends('new-backend.layouts.app')

@section('title', 'แก้ไขสมาชิก — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขข้อมูลสมาชิก #{{ sprintf('%05d', $member->id) }}</h1>
      <p class="nb-page-sub">อัปเดตข้อมูลโปรไฟล์ รหัสผ่าน และที่อยู่จัดส่งของสมาชิก</p>
    </div>
    <div class="nb-head-tools">
      <a href="/new-backend/members/{{ $member->id }}" class="nb-btn">ดูรายละเอียดสมาชิก</a>
      <a href="/new-backend/members" class="nb-btn">กลับรายการสมาชิก</a>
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

  <div style="display:grid;grid-template-columns:1.2fr 1fr;gap:16px;margin-bottom:16px;">
    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลโปรไฟล์สมาชิก</h2>
      <form method="POST" action="/new-backend/members/{{ $member->id }}">
        @csrf
        @method('PUT')

        <div class="nb-form-grid">
          <div class="nb-field">
            <label for="prefix">คำนำหน้า</label>
            <select id="prefix" name="prefix">
              <option value="">-- เลือก --</option>
              @foreach(['นาย', 'นาง', 'นางสาว', 'คุณ'] as $opt)
                <option value="{{ $opt }}" {{ old('prefix', $member->prefix) === $opt ? 'selected' : '' }}>{{ $opt }}</option>
              @endforeach
            </select>
          </div>

          <div class="nb-field">
            <label for="username">ชื่อผู้ใช้ (Username)</label>
            <input type="text" id="username" name="username" value="{{ old('username', $member->username) }}" maxlength="255">
          </div>

          <div class="nb-field">
            <label for="firstname">ชื่อ</label>
            <input type="text" id="firstname" name="firstname" value="{{ old('firstname', $member->firstname) }}" maxlength="64">
          </div>

          <div class="nb-field">
            <label for="surname">นามสกุล</label>
            <input type="text" id="surname" name="surname" value="{{ old('surname', $member->surname) }}" maxlength="64">
          </div>

          <div class="nb-field">
            <label for="email">อีเมล <span style="color:var(--status-danger);">*</span></label>
            <input type="email" id="email" name="email" value="{{ old('email', $member->email) }}" required maxlength="255">
          </div>

          <div class="nb-field">
            <label for="phone">เบอร์โทรศัพท์ (9–10 หลัก) <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="phone" name="phone" value="{{ old('phone', $member->phone) }}" required maxlength="10" pattern="[0-9]{9,10}">
          </div>

          <div class="nb-field">
            <label for="level">ระดับสมาชิก <span style="color:var(--status-danger);">*</span></label>
            <select id="level" name="level" required>
              <option value="1" {{ (string) old('level', $member->level) === '1' ? 'selected' : '' }}>Level 1</option>
              <option value="2" {{ (string) old('level', $member->level) === '2' ? 'selected' : '' }}>Level 2</option>
              <option value="3" {{ (string) old('level', $member->level) === '3' ? 'selected' : '' }}>Level 3</option>
            </select>
          </div>

          <div class="nb-field">
            <label for="status">สถานะบัญชี <span style="color:var(--status-danger);">*</span></label>
            <select id="status" name="status" required>
              <option value="1" {{ (string) old('status', $member->status) === '1' ? 'selected' : '' }}>ใช้งานปกติ</option>
              <option value="0" {{ (string) old('status', $member->status) === '0' ? 'selected' : '' }}>ระงับการใช้งาน</option>
            </select>
          </div>
        </div>

        <div style="margin-top:16px;display:flex;justify-content:flex-end;">
          <button type="submit" class="nb-btn nb-btn-forest">บันทึกการแก้ไขข้อมูล</button>
        </div>
      </form>
    </div>

    <div style="display:flex;flex-direction:column;gap:16px;">
      <div class="nb-card">
        <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">รีเซ็ตรหัสผ่าน</h2>
        <form method="POST" action="/new-backend/members/{{ $member->id }}/password">
          @csrf
          @method('PUT')

          <div class="nb-form-grid">
            <div class="nb-field nb-form-full">
              <label for="edit_password">รหัสผ่านใหม่ (อย่างน้อย 8 ตัวอักษร)</label>
              <input type="password" id="edit_password" name="password" minlength="8" autocomplete="new-password" required>
            </div>
            <div class="nb-field nb-form-full">
              <label for="edit_password_confirmation">ยืนยันรหัสผ่านใหม่</label>
              <input type="password" id="edit_password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
            </div>
          </div>

          <div style="margin-top:14px;display:flex;justify-content:flex-end;">
            <button type="submit" class="nb-btn nb-btn-primary">อัปเดตรหัสผ่าน</button>
          </div>
        </form>
      </div>

      <div class="nb-card" style="border-color:#FECACA;background:#FEF2F2;">
        <h2 style="font-size:17px;font-weight:700;margin:0 0 8px;color:#B91C1C;">ลบข้อมูลสมาชิก</h2>
        <p style="font-size:13px;color:#7F1D1D;margin:0 0 14px;">
          หากสมาชิกมีประวัติคำสั่งซื้อหรือใบเสนอราคา ระบบจะไม่อนุญาตให้ลบถาวรเพื่อรักษาความถูกต้องของข้อมูลทางบัญชี (สามารถเปลี่ยนสถานะเป็นระงับการใช้งานได้แทน)
        </p>
        <form method="POST" action="/new-backend/members/{{ $member->id }}" onsubmit="return confirm('ยืนยันการลบข้อมูลสมาชิกนี้ถาวร?');">
          @csrf
          @method('DELETE')
          <button type="submit" class="nb-btn" style="color:#fff;background:#DC2626;border-color:#DC2626;">ลบสมาชิกถาวร</button>
        </form>
      </div>
    </div>
  </div>

  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">จัดการที่อยู่จัดส่ง ({{ $addresses->count() }} รายการ)</h2>

    @forelse($addresses as $addr)
      <div style="border:1px solid var(--border-subtle);border-radius:16px;padding:16px;margin-bottom:12px;background:var(--bg-subtle);">
        <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
          <strong>ที่อยู่ #{{ $addr->id }}</strong>
          <form method="POST" action="/new-backend/members/{{ $member->id }}/addresses/{{ $addr->id }}" onsubmit="return confirm('ยืนยันการลบที่อยู่จัดส่งนี้?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;color:#B91C1C;border-color:#FECACA;background:#FEF2F2;">ลบที่อยู่</button>
          </form>
        </div>

        <form method="POST" action="/new-backend/members/{{ $member->id }}/addresses/{{ $addr->id }}">
          @csrf
          @method('PUT')
          <div class="nb-form-grid">
            <div class="nb-field">
              <label>ชื่อผู้รับ</label>
              <input type="text" name="first_name" value="{{ $addr->first_name }}" maxlength="64">
            </div>
            <div class="nb-field">
              <label>นามสกุลผู้รับ</label>
              <input type="text" name="last_name" value="{{ $addr->last_name }}" maxlength="64">
            </div>
            <div class="nb-field">
              <label>เบอร์โทรผู้รับ</label>
              <input type="text" name="phone" value="{{ $addr->phone }}" maxlength="10">
            </div>
            <div class="nb-field">
              <label>รหัสไปรษณีย์ <span style="color:var(--status-danger);">*</span></label>
              <input type="text" name="postcode" value="{{ $addr->postcode }}" required maxlength="5" pattern="[0-9]{5}">
            </div>
            <div class="nb-field nb-form-full">
              <label>ที่อยู่ (บ้านเลขที่ / ซอย / ถนน) <span style="color:var(--status-danger);">*</span></label>
              <input type="text" name="address1" value="{{ $addr->address1 }}" required maxlength="256">
            </div>
            <div class="nb-field">
              <label>แขวง / ตำบล และ เขต / อำเภอ <span style="color:var(--status-danger);">*</span></label>
              <input type="text" name="address2" value="{{ $addr->address2 }}" required maxlength="256">
            </div>
            <div class="nb-field">
              <label>จังหวัด <span style="color:var(--status-danger);">*</span></label>
              <input type="text" name="address3" value="{{ $addr->address3 }}" required maxlength="256">
            </div>
          </div>
          <div style="margin-top:12px;display:flex;justify-content:flex-end;">
            <button type="submit" class="nb-btn nb-btn-forest" style="height:34px;font-size:12.5px;">บันทึกการแก้ไขที่อยู่</button>
          </div>
        </form>
      </div>
    @empty
      <p style="color:var(--ink-muted);margin:0 0 14px;">ยังไม่มีข้อมูลที่อยู่จัดส่งสำหรับสมาชิกนี้</p>
    @endforelse

    <div style="border-top:1px solid var(--border-subtle);padding-top:16px;margin-top:16px;">
      <h3 style="font-size:15px;font-weight:700;margin:0 0 12px;">+ เพิ่มที่อยู่จัดส่งใหม่</h3>
      <form method="POST" action="/new-backend/members/{{ $member->id }}/addresses">
        @csrf
        <div class="nb-form-grid">
          <div class="nb-field">
            <label for="edit_new_first_name">ชื่อผู้รับ</label>
            <input type="text" id="edit_new_first_name" name="first_name" value="{{ old('first_name', $member->firstname) }}" maxlength="64">
          </div>
          <div class="nb-field">
            <label for="edit_new_last_name">นามสกุลผู้รับ</label>
            <input type="text" id="edit_new_last_name" name="last_name" value="{{ old('last_name', $member->surname) }}" maxlength="64">
          </div>
          <div class="nb-field">
            <label for="edit_new_phone">เบอร์โทรผู้รับ</label>
            <input type="text" id="edit_new_phone" name="phone" value="{{ old('phone', $member->phone) }}" maxlength="10">
          </div>
          <div class="nb-field">
            <label for="edit_new_postcode">รหัสไปรษณีย์ (5 หลัก) <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="edit_new_postcode" name="postcode" value="{{ old('postcode') }}" required maxlength="5" pattern="[0-9]{5}">
          </div>
          <div class="nb-field nb-form-full">
            <label for="edit_new_address1">ที่อยู่ (บ้านเลขที่ / ซอย / ถนน) <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="edit_new_address1" name="address1" value="{{ old('address1') }}" required maxlength="256">
          </div>
          <div class="nb-field">
            <label for="edit_new_address2">แขวง / ตำบล และ เขต / อำเภอ <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="edit_new_address2" name="address2" value="{{ old('address2') }}" required maxlength="256">
          </div>
          <div class="nb-field">
            <label for="edit_new_address3">จังหวัด <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="edit_new_address3" name="address3" value="{{ old('address3') }}" required maxlength="256">
          </div>
        </div>
        <div style="margin-top:12px;display:flex;justify-content:flex-end;">
          <button type="submit" class="nb-btn nb-btn-primary">เพิ่มที่อยู่จัดส่ง</button>
        </div>
      </form>
    </div>
  </div>
@endsection
