@extends('new-backend.layouts.app')

@section('title', 'เพิ่มลิ้งโปรแกรม — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">เพิ่มลิ้งโปรแกรมใหม่</h1>
      <p class="nb-page-sub">ระบุชื่อโปรแกรม URL ปลายทาง และระดับสิทธิ์การดาวน์โหลด</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings.links') }}" class="nb-btn">กลับรายการลิ้งโปรแกรม</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="max-width:760px;">
    <form method="POST" action="{{ route('new-backend.settings.links.store') }}">
      @csrf

      <div class="nb-form-grid">
        <div class="nb-field nb-form-full">
          <label for="program_name">ชื่อโปรแกรม</label>
          <input type="text" id="program_name" name="program_name" value="{{ old('program_name') }}" maxlength="256" required>
        </div>

        <div class="nb-field nb-form-full">
          <label for="program_name_en">Program Name (English — Optional)</label>
          <input type="text" id="program_name_en" name="program_name_en" value="{{ old('program_name_en') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="link">ลิงก์ดาวน์โหลด (http/https หรือ path ภายใน เช่น /downloads/tool.zip)</label>
          <input type="text" id="link" name="link" value="{{ old('link') }}" maxlength="512" required>
        </div>

        <div class="nb-field">
          <label for="level">ระดับสิทธิ์ (Level)</label>
          <select id="level" name="level" required>
            <option value="1" {{ (string) old('level', '1') === '1' ? 'selected' : '' }}>Level 1</option>
            <option value="2" {{ (string) old('level') === '2' ? 'selected' : '' }}>Level 2</option>
            <option value="3" {{ (string) old('level') === '3' ? 'selected' : '' }}>Level 3</option>
          </select>
        </div>

        <div class="nb-field">
          <label for="status">สถานะ</label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', '1') === '1' ? 'selected' : '' }}>เปิดใช้งาน (1)</option>
            <option value="0" {{ (string) old('status') === '0' ? 'selected' : '' }}>ปิดใช้งาน (0)</option>
          </select>
        </div>
      </div>

      <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('new-backend.settings.links') }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-forest">บันทึกข้อมูล</button>
      </div>
    </form>
  </div>
@endsection
