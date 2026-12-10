@extends('new-backend.layouts.app')

@section('title', 'รายละเอียดสมาชิก — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">สมาชิก #{{ sprintf('%05d', $member->id) }}</h1>
      <p class="nb-page-sub">
        {{ trim($member->prefix . ' ' . $member->firstname . ' ' . $member->surname) ?: ($member->username ?: $member->email) }}
      </p>
    </div>
    <div class="nb-head-tools">
      <span class="nb-badge nb-badge-info">Level {{ (int) $member->level }}</span>
      <span class="nb-badge {{ (int) $member->status === 1 ? 'nb-badge-ok' : 'nb-badge-danger' }}">
        {{ (int) $member->status === 1 ? 'ใช้งานปกติ' : 'ระงับ' }}
      </span>
      <form method="POST" action="/new-backend/members/{{ $member->id }}/status" style="display:inline;">
        @csrf
        @method('PUT')
        <input type="hidden" name="status" value="{{ (int) $member->status === 1 ? 0 : 1 }}">
        <button type="submit" class="nb-btn">
          {{ (int) $member->status === 1 ? 'ระงับบัญชี' : 'เปิดใช้งานบัญชี' }}
        </button>
      </form>
      <a href="/new-backend/members/{{ $member->id }}/edit" class="nb-btn nb-btn-forest">แก้ไขโปรไฟล์</a>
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
      <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลสมาชิก</h2>
      <div class="nb-form-grid">
        <div>
          <div style="font-size:12px;color:var(--ink-muted);">ชื่อ-นามสกุล</div>
          <div style="font-weight:600;margin-top:2px;">{{ trim($member->prefix . ' ' . $member->firstname . ' ' . $member->surname) ?: '-' }}</div>
        </div>
        <div>
          <div style="font-size:12px;color:var(--ink-muted);">Username</div>
          <div style="font-weight:600;margin-top:2px;">{{ $member->username ?: '-' }}</div>
        </div>
        <div>
          <div style="font-size:12px;color:var(--ink-muted);">อีเมล</div>
          <div style="font-weight:600;margin-top:2px;">{{ $member->email }}</div>
        </div>
        <div>
          <div style="font-size:12px;color:var(--ink-muted);">เบอร์โทรศัพท์</div>
          <div style="font-weight:600;margin-top:2px;">{{ $member->phone ?: '-' }}</div>
        </div>
        <div>
          <div style="font-size:12px;color:var(--ink-muted);">สมัครเมื่อ</div>
          <div style="font-weight:600;margin-top:2px;">{{ $member->created_at ?: '-' }}</div>
        </div>
        <div>
          <div style="font-size:12px;color:var(--ink-muted);">อัปเดตล่าสุด</div>
          <div style="font-weight:600;margin-top:2px;">{{ $member->updated_at ?: '-' }}</div>
        </div>
      </div>
    </div>

    <div class="nb-card">
      <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">รีเซ็ตรหัสผ่านสมาชิก</h2>
      <form method="POST" action="/new-backend/members/{{ $member->id }}/password">
        @csrf
        @method('PUT')

        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="reset_password">รหัสผ่านใหม่ (อย่างน้อย 8 ตัวอักษร)</label>
            <input type="password" id="reset_password" name="password" minlength="8" autocomplete="new-password" required>
          </div>
          <div class="nb-field nb-form-full">
            <label for="reset_password_confirmation">ยืนยันรหัสผ่านใหม่</label>
            <input type="password" id="reset_password_confirmation" name="password_confirmation" minlength="8" autocomplete="new-password" required>
          </div>
        </div>

        <div style="margin-top:14px;display:flex;justify-content:flex-end;">
          <button type="submit" class="nb-btn nb-btn-primary">บันทึกรหัสผ่านใหม่</button>
        </div>
      </form>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:16px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ที่อยู่จัดส่ง ({{ $addresses->count() }} รายการ)</h2>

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
            <label for="new_first_name">ชื่อผู้รับ</label>
            <input type="text" id="new_first_name" name="first_name" value="{{ old('first_name', $member->firstname) }}" maxlength="64">
          </div>
          <div class="nb-field">
            <label for="new_last_name">นามสกุลผู้รับ</label>
            <input type="text" id="new_last_name" name="last_name" value="{{ old('last_name', $member->surname) }}" maxlength="64">
          </div>
          <div class="nb-field">
            <label for="new_addr_phone">เบอร์โทรผู้รับ</label>
            <input type="text" id="new_addr_phone" name="phone" value="{{ old('phone', $member->phone) }}" maxlength="10">
          </div>
          <div class="nb-field">
            <label for="new_postcode">รหัสไปรษณีย์ (5 หลัก) <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="new_postcode" name="postcode" value="{{ old('postcode') }}" required maxlength="5" pattern="[0-9]{5}">
          </div>
          <div class="nb-field nb-form-full">
            <label for="new_address1">ที่อยู่ (บ้านเลขที่ / ซอย / ถนน) <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="new_address1" name="address1" value="{{ old('address1') }}" required maxlength="256">
          </div>
          <div class="nb-field">
            <label for="new_address2">แขวง / ตำบล และ เขต / อำเภอ <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="new_address2" name="address2" value="{{ old('address2') }}" required maxlength="256">
          </div>
          <div class="nb-field">
            <label for="new_address3">จังหวัด <span style="color:var(--status-danger);">*</span></label>
            <input type="text" id="new_address3" name="address3" value="{{ old('address3') }}" required maxlength="256">
          </div>
        </div>
        <div style="margin-top:12px;display:flex;justify-content:flex-end;">
          <button type="submit" class="nb-btn nb-btn-primary">เพิ่มที่อยู่จัดส่ง</button>
        </div>
      </form>
    </div>
  </div>

  <div class="nb-card">
    <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;margin-bottom:14px;">
      <div>
        <h2 style="font-size:17px;font-weight:700;margin:0;">สรุปประวัติคำสั่งซื้อ</h2>
        <p style="font-size:13px;color:var(--ink-muted);margin:4px 0 0;">
          คำสั่งซื้อทั้งหมด {{ $orderCount }} รายการ · ยอดสั่งซื้อสำเร็จ {{ number_format($completedTotal, 2) }} บาท
        </p>
      </div>
      <a href="/new-backend/orders" class="nb-btn">ไปหน้าจัดการคำสั่งซื้อ</a>
    </div>

    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>เลขที่คำสั่งซื้อ</th>
            <th>วันที่</th>
            <th>ยอดรวม</th>
            <th>สถานะ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($orders as $ord)
            @php
              $st = $orderStatusConfig[$ord->status] ?? ['text' => 'สถานะ ' . $ord->status, 'color' => 'neutral'];
              $badgeMap = [
                'info' => 'nb-badge-info',
                'warning' => 'nb-badge-warn',
                'primary' => 'nb-badge-forest',
                'success' => 'nb-badge-ok',
                'danger' => 'nb-badge-danger',
              ];
              $badgeClass = $badgeMap[$st['color']] ?? 'nb-badge-neutral';
            @endphp
            <tr>
              <td><strong>{{ $ord->order_number ?: ('#' . $ord->id) }}</strong></td>
              <td>{{ $ord->created_at ? $ord->created_at->format('Y-m-d H:i') : '-' }}</td>
              <td>{{ number_format((float) $ord->total_cost, 2) }} บาท</td>
              <td><span class="nb-badge {{ $badgeClass }}">{{ $st['text'] }}</span></td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align:center;padding:20px;color:var(--ink-muted);">ยังไม่มีประวัติคำสั่งซื้อ</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
