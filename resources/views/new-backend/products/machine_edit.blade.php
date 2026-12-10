@extends('new-backend.layouts.app')

@section('title', 'แก้ไขเครื่องจักร — Duckriders')

@push('styles')
<style>
  .nb-media-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(170px, 1fr));
    gap: 14px;
    margin-top: 14px;
  }
  .nb-media-card {
    border: 1px solid var(--border-subtle);
    border-radius: 14px;
    padding: 10px;
    background: var(--bg-subtle);
    display: flex;
    flex-direction: column;
    gap: 8px;
  }
  .nb-media-card img {
    width: 100%;
    height: 130px;
    object-fit: cover;
    border-radius: 10px;
    background: #fff;
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขเครื่องจักร #{{ $machine->id }}: {{ $machine->name }}</h1>
      <p class="nb-page-sub">อัปเดตข้อมูลเครื่องจักรและจัดการรูปภาพประกอบ</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.machines.show', ['id' => $machine->id]) }}" class="nb-btn">ดูรายละเอียด</a>
      <a href="{{ route('new-backend.machines') }}" class="nb-btn">กลับหน้ารายการเครื่องจักร</a>
    </div>
  </div>

  @if(session('red_status'))
    <div class="nb-card" style="margin-bottom:16px;border-color:var(--status-ok);background:var(--status-ok-bg);color:#15803D;padding:14px 18px;">
      <strong>สำเร็จ:</strong> {{ session('red_status') }}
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

  <div class="nb-card" style="margin-bottom:18px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลเครื่องจักร</h2>
    <form method="POST" action="{{ route('new-backend.machines.update', ['id' => $machine->id]) }}">
      @csrf
      @method('PUT')

      <div class="nb-form-grid">
        <div class="nb-field nb-form-full">
          <label for="name">ชื่อเครื่องจักร *</label>
          <input type="text" id="name" name="name" value="{{ old('name', $machine->name) }}" maxlength="256" required>
        </div>

        <div class="nb-field">
          <label for="price">ราคาประมาณการ (บาท) *</label>
          <input type="number" id="price" name="price" min="0" step="0.01" value="{{ old('price', $machine->price) }}" required>
        </div>

        <div class="nb-field">
          <label for="status">สถานะ *</label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', $machine->status) === '1' ? 'selected' : '' }}>เผยแพร่ (Active)</option>
            <option value="0" {{ (string) old('status', $machine->status) === '0' ? 'selected' : '' }}>ซ่อน (Inactive)</option>
          </select>
        </div>

        <div class="nb-field nb-form-full">
          <label for="about">คำอธิบายย่อ (About)</label>
          <input type="text" id="about" name="about" value="{{ old('about', $machine->about) }}" maxlength="1024">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description">รายละเอียดเครื่องจักร (Description)</label>
          <textarea id="description" name="description" rows="5">{{ old('description', $machine->description) }}</textarea>
        </div>

        <div class="nb-field nb-form-full" style="border-top:1px dashed var(--border-subtle);padding-top:14px;margin-top:4px;">
          <label for="name_en">Machine Name (English — Optional)</label>
          <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $machine->name_en ?? '') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="about_en">Short Summary (English — Optional)</label>
          <input type="text" id="about_en" name="about_en" value="{{ old('about_en', $machine->about_en ?? '') }}" maxlength="1024">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description_en">Description (English — Optional)</label>
          <textarea id="description_en" name="description_en" rows="4">{{ old('description_en', $machine->description_en ?? '') }}</textarea>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
        <button type="submit" class="nb-btn nb-btn-forest">บันทึกการแก้ไข</button>
      </div>
    </form>

    <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border-subtle);display:flex;justify-content:flex-end;">
      <form method="POST" action="{{ route('new-backend.machines.destroy', ['id' => $machine->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบเครื่องจักร {{ $machine->name }} และรูปภาพทั้งหมด?" style="margin:0;">
        @csrf
        @method('DELETE')
        <button type="submit" class="nb-btn" style="color:var(--status-danger);border-color:var(--status-danger);">ลบเครื่องจักรนี้</button>
      </form>
    </div>
  </div>

  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 6px;">รูปภาพเครื่องจักร ({{ $images->count() }})</h2>
    <p class="nb-page-sub" style="margin-bottom:12px;">รองรับ JPG, JPEG, PNG, WEBP ขนาดไม่เกิน 5 MB</p>

    <form method="POST" action="{{ route('new-backend.machines.images.store', ['id' => $machine->id]) }}" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
      @csrf
      <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp" required>
      <button type="submit" class="nb-btn nb-btn-primary">อัปโหลดรูปภาพ</button>
    </form>

    <div class="nb-media-grid">
      @forelse($images as $img)
        <div class="nb-media-card">
          <img src="/backend/img/solutions/solution_{{ $machine->id }}/{{ $img->name }}" alt="{{ $machine->name }}">
          <div style="font-size:11.5px;color:var(--ink-muted);word-break:break-all;">{{ $img->name }}</div>
          <form method="POST" action="{{ route('new-backend.machines.images.destroy', ['id' => $machine->id, 'imageId' => $img->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบรูปภาพนี้?" style="margin:0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="nb-btn" style="width:100%;height:30px;font-size:12px;color:var(--status-danger);">ลบรูปภาพ</button>
          </form>
        </div>
      @empty
        <div style="color:var(--ink-muted);font-size:13px;">ยังไม่มีรูปภาพเครื่องจักร</div>
      @endforelse
    </div>
  </div>
@endsection

@push('scripts')
<script>
  document.querySelectorAll('.js-confirm-delete').forEach(function (form) {
    form.addEventListener('submit', function (e) {
      var msg = this.getAttribute('data-confirm-msg') || 'ยืนยันการลบรายการนี้?';
      if (!confirm(msg)) {
        e.preventDefault();
      }
    });
  });
</script>
@endpush
