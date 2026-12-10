@extends('new-backend.layouts.app')

@section('title', 'เพิ่มเครื่องจักรใหม่ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">เพิ่มเครื่องจักรใหม่</h1>
      <p class="nb-page-sub">สร้างข้อมูลเครื่องจักร / โซลูชันใหม่ จากนั้นสามารถอัปโหลดรูปภาพประกอบได้ทันที</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.machines') }}" class="nb-btn">กลับหน้ารายการเครื่องจักร</a>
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

  <div class="nb-card">
    <form method="POST" action="{{ route('new-backend.machines.store') }}">
      @csrf
      <div class="nb-form-grid">
        <div class="nb-field nb-form-full">
          <label for="name">ชื่อเครื่องจักร *</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="256" required>
        </div>

        <div class="nb-field">
          <label for="price">ราคาประมาณการ (บาท) *</label>
          <input type="number" id="price" name="price" min="0" step="0.01" value="{{ old('price', 0) }}" required>
        </div>

        <div class="nb-field">
          <label for="status">สถานะ *</label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', '1') === '1' ? 'selected' : '' }}>เผยแพร่ (Active)</option>
            <option value="0" {{ (string) old('status', '1') === '0' ? 'selected' : '' }}>ซ่อน (Inactive)</option>
          </select>
        </div>

        <div class="nb-field nb-form-full">
          <label for="about">คำอธิบายย่อ (About)</label>
          <input type="text" id="about" name="about" value="{{ old('about') }}" maxlength="1024">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description">รายละเอียดเครื่องจักร (Description)</label>
          <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
        </div>

        <div class="nb-field nb-form-full" style="border-top:1px dashed var(--border-subtle);padding-top:14px;margin-top:4px;">
          <label for="name_en">Machine Name (English — Optional)</label>
          <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="about_en">Short Summary (English — Optional)</label>
          <input type="text" id="about_en" name="about_en" value="{{ old('about_en') }}" maxlength="1024">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description_en">Description (English — Optional)</label>
          <textarea id="description_en" name="description_en" rows="4">{{ old('description_en') }}</textarea>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
        <a href="{{ route('new-backend.machines') }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-forest">บันทึกเครื่องจักร</button>
      </div>
    </form>
  </div>
@endsection
