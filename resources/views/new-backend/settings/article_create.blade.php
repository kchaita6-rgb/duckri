@extends('new-backend.layouts.app')

@section('title', 'เพิ่มบทความ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">เพิ่มบทความใหม่</h1>
      <p class="nb-page-sub">กรอกข้อมูลบทความและแนบรูปปก (รองรับ JPG, JPEG, PNG, WEBP ไม่เกิน 5MB)</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn">กลับรายการบทความ</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="max-width:860px;">
    <form method="POST" action="{{ route('new-backend.settings.articles.store') }}" enctype="multipart/form-data">
      @csrf

      <div class="nb-form-grid">
        <div class="nb-field nb-form-full">
          <label for="title">หัวข้อบทความ</label>
          <input type="text" id="title" name="title" value="{{ old('title') }}" maxlength="256" required>
        </div>

        <div class="nb-field nb-form-full">
          <label for="description">คำอธิบายย่อ</label>
          <textarea id="description" name="description" rows="3" maxlength="1024" required>{{ old('description') }}</textarea>
        </div>

        <div class="nb-field nb-form-full">
          <label for="content">เนื้อหาบทความ</label>
          <textarea id="content" name="content" rows="8" required>{{ old('content') }}</textarea>
        </div>

        <div class="nb-field nb-form-full" style="border-top:1px dashed var(--border-subtle);padding-top:14px;margin-top:4px;">
          <label for="title_en">Article Title (English — Optional)</label>
          <input type="text" id="title_en" name="title_en" value="{{ old('title_en') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description_en">Short Description (English — Optional)</label>
          <textarea id="description_en" name="description_en" rows="3" maxlength="1024">{{ old('description_en') }}</textarea>
        </div>

        <div class="nb-field nb-form-full">
          <label for="content_en">Article Content (English — Optional)</label>
          <textarea id="content_en" name="content_en" rows="6">{{ old('content_en') }}</textarea>
        </div>

        <div class="nb-field">
          <label for="status">สถานะ</label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', '1') === '1' ? 'selected' : '' }}>เผยแพร่ (1)</option>
            <option value="0" {{ (string) old('status') === '0' ? 'selected' : '' }}>ซ่อน (0)</option>
          </select>
        </div>

        <div class="nb-field">
          <label for="image">รูปปกบทความ (ไม่บังคับ)</label>
          <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
        </div>
      </div>

      <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px;">
        <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-forest">บันทึกบทความ</button>
      </div>
    </form>
  </div>
@endsection
