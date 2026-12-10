@extends('new-backend.layouts.app')

@section('title', 'แก้ไขบทความ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขบทความ #{{ $article->id }}</h1>
      <p class="nb-page-sub">{{ $article->title }}</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn">กลับรายการบทความ</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div style="display:grid;grid-template-columns:2fr 1fr;gap:16px;align-items:start;">
    <div class="nb-card">
      <h2 style="font-size:16px;font-weight:700;margin:0 0 14px;">ข้อมูลบทความ</h2>
      <form method="POST" action="{{ route('new-backend.settings.articles.update', $article->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="nb-form-grid">
          <div class="nb-field nb-form-full">
            <label for="title">หัวข้อบทความ</label>
            <input type="text" id="title" name="title" value="{{ old('title', $article->title) }}" maxlength="256" required>
          </div>

          <div class="nb-field nb-form-full">
            <label for="description">คำอธิบายย่อ</label>
            <textarea id="description" name="description" rows="3" maxlength="1024" required>{{ old('description', $article->description) }}</textarea>
          </div>

          <div class="nb-field nb-form-full">
            <label for="content">เนื้อหาบทความ</label>
            <textarea id="content" name="content" rows="9" required>{{ old('content', $article->content) }}</textarea>
          </div>

          <div class="nb-field nb-form-full" style="border-top:1px dashed var(--border-subtle);padding-top:14px;margin-top:4px;">
            <label for="title_en">Article Title (English — Optional)</label>
            <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $article->title_en ?? '') }}" maxlength="256">
          </div>

          <div class="nb-field nb-form-full">
            <label for="description_en">Short Description (English — Optional)</label>
            <textarea id="description_en" name="description_en" rows="3" maxlength="1024">{{ old('description_en', $article->description_en ?? '') }}</textarea>
          </div>

          <div class="nb-field nb-form-full">
            <label for="content_en">Article Content (English — Optional)</label>
            <textarea id="content_en" name="content_en" rows="7">{{ old('content_en', $article->content_en ?? '') }}</textarea>
          </div>

          <div class="nb-field">
            <label for="status">สถานะ</label>
            <select id="status" name="status" required>
              <option value="1" {{ (string) old('status', $article->status) === '1' ? 'selected' : '' }}>เผยแพร่ (1)</option>
              <option value="0" {{ (string) old('status', $article->status) === '0' ? 'selected' : '' }}>ซ่อน (0)</option>
            </select>
          </div>

          <div class="nb-field">
            <label for="image">เปลี่ยนรูปปกพร้อมบันทึก (ไม่บังคับ)</label>
            <input type="file" id="image" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp">
          </div>
        </div>

        <div style="margin-top:18px;display:flex;justify-content:flex-end;gap:10px;">
          <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn">ยกเลิก</a>
          <button type="submit" class="nb-btn nb-btn-forest">บันทึกการแก้ไข</button>
        </div>
      </form>
    </div>

    <div class="nb-card">
      <h2 style="font-size:16px;font-weight:700;margin:0 0 14px;">รูปปกบทความ</h2>

      @if(!empty($article->img))
        <div style="margin-bottom:14px;">
          <img src="/backend/img/blogs/blog_{{ $article->id }}/{{ $article->img }}" alt="{{ $article->title }}" style="width:100%;max-height:220px;object-fit:cover;border-radius:14px;border:1px solid var(--border-subtle);">
          <p style="font-size:12px;color:var(--ink-muted);margin:8px 0 0;word-break:break-all;">ไฟล์: {{ $article->img }}</p>
        </div>
        <form method="POST" action="{{ route('new-backend.settings.articles.image.destroy', $article->id) }}" style="margin-bottom:16px;">
          @csrf
          @method('DELETE')
          <button type="submit" class="nb-btn" style="width:100%;color:#B91C1C;border-color:var(--status-danger);">ลบรูปปกปัจจุบัน</button>
        </form>
      @else
        <div style="padding:20px;border:1px dashed var(--border-strong);border-radius:14px;text-align:center;color:var(--ink-muted);margin-bottom:14px;">
          ยังไม่มีรูปปกบทความ
        </div>
      @endif

      <form method="POST" action="{{ route('new-backend.settings.articles.image.upload', $article->id) }}" enctype="multipart/form-data">
        @csrf
        <div class="nb-field">
          <label for="cover_image_only">อัปโหลด / เปลี่ยนรูปปก</label>
          <input type="file" id="cover_image_only" name="image" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" required>
        </div>
        <div style="margin-top:12px;">
          <button type="submit" class="nb-btn nb-btn-primary" style="width:100%;">อัปโหลดรูปปก</button>
        </div>
      </form>
    </div>
  </div>
@endsection
