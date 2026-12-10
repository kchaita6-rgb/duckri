@extends('new-backend.layouts.app')

@section('title', 'ระบบส่งอีเมล — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">ระบบส่งอีเมล (Role 8)</h1>
      <p class="nb-page-sub">เฉพาะผู้ดูแลระบบระดับ Programmer (Role 8) · ส่งผ่าน Mail Driver ที่กำหนดในระบบ</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings') }}" class="nb-btn">กลับหน้าตั้งค่า</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="max-width:820px;">
    <form method="POST" action="{{ route('new-backend.settings.mail.send') }}">
      @csrf

      <div class="nb-form-grid">
        <div class="nb-field">
          <label for="tomail">อีเมลผู้รับ (To Email)</label>
          <input type="email" id="tomail" name="tomail" value="{{ old('tomail', old('email')) }}" maxlength="255" placeholder="recipient@example.com" required>
        </div>

        <div class="nb-field">
          <label for="subject">หัวข้ออีเมล (Subject)</label>
          <input type="text" id="subject" name="subject" value="{{ old('subject') }}" maxlength="255" placeholder="หัวข้อข้อความอีเมล" required>
        </div>

        <div class="nb-field nb-form-full">
          <label for="title">หัวเรื่องภายในอีเมล (Title — ไม่บังคับ หากเว้นว่างจะใช้ Subject)</label>
          <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="255" placeholder="หัวเรื่องในเทมเพลตอีเมล">
        </div>

        <div class="nb-field nb-form-full">
          <label for="body">เนื้อหาอีเมล (Body)</label>
          <textarea id="body" name="body" rows="8" maxlength="10000" required>{{ old('body') }}</textarea>
        </div>
      </div>

      <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('new-backend.settings') }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-forest">ส่งอีเมล</button>
      </div>
    </form>
  </div>
@endsection
