@extends('new-backend.layouts.app')

@section('title', 'แก้ไขสินค้า — Duckriders')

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
  .nb-pdf-box {
    width: 100%;
    height: 130px;
    border-radius: 10px;
    background: #fff;
    border: 1px solid var(--border-subtle);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 6px;
    font-size: 12px;
    font-weight: 600;
    color: var(--ink-secondary);
    padding: 8px;
    text-align: center;
    word-break: break-all;
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">แก้ไขสินค้า #{{ $product->id }}: {{ $product->name }}</h1>
      <p class="nb-page-sub">จัดการข้อมูลพื้นฐาน รูปภาพสินค้า และเอกสารสเปคสินค้า</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.products.show', ['id' => $product->id]) }}" class="nb-btn">ดูรายละเอียด</a>
      <a href="{{ route('new-backend.products') }}" class="nb-btn">กลับหน้ารายการ</a>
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

  <div class="nb-card" style="margin-bottom:18px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 14px;">ข้อมูลสินค้า</h2>
    <form method="POST" action="{{ route('new-backend.products.update', ['id' => $product->id]) }}">
      @csrf
      @method('PUT')

      <div class="nb-form-grid">
        <div class="nb-field">
          <label for="name">ชื่อสินค้า *</label>
          <input type="text" id="name" name="name" value="{{ old('name', $product->name) }}" maxlength="256" required>
        </div>

        <div class="nb-field">
          <label for="model_name">รุ่น (Model)</label>
          <input type="text" id="model_name" name="model_name" value="{{ old('model_name', $product->model_name) }}" maxlength="256">
        </div>

        <div class="nb-field">
          <label for="product_type_id">ประเภทสินค้า *</label>
          <select id="product_type_id" name="product_type_id" required>
            @foreach($types as $t)
              <option value="{{ $t->id }}" {{ (string) old('product_type_id', $product->product_type_id) === (string) $t->id ? 'selected' : '' }}>
                {{ $t->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="product_category_id">หมวดหมู่สินค้า *</label>
          <select id="product_category_id" name="product_category_id" required>
            @foreach($categories as $c)
              <option value="{{ $c->id }}" {{ (string) old('product_category_id', $product->product_category_id) === (string) $c->id ? 'selected' : '' }}>
                {{ $c->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="product_brand_id">แบรนด์ *</label>
          <select id="product_brand_id" name="product_brand_id" required>
            @foreach($brands as $b)
              <option value="{{ $b->id }}" {{ (string) old('product_brand_id', $product->product_brand_id) === (string) $b->id ? 'selected' : '' }}>
                {{ $b->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="amount_units">จำนวนสินค้าคงเหลือ *</label>
          <input type="number" id="amount_units" name="amount_units" min="0" value="{{ old('amount_units', $product->amount_units) }}" required>
        </div>

        <div class="nb-field">
          <label for="original_price">ราคาปกติ (บาท) *</label>
          <input type="number" id="original_price" name="original_price" min="0" step="0.01" value="{{ old('original_price', $product->original_price) }}" required>
        </div>

        <div class="nb-field">
          <label for="sale_price">ราคาขาย (บาท) *</label>
          <input type="number" id="sale_price" name="sale_price" min="0" step="0.01" value="{{ old('sale_price', $product->sale_price) }}" required>
        </div>

        <div class="nb-field nb-form-full">
          <label for="status">สถานะการแสดงผล *</label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', $product->status) === '1' ? 'selected' : '' }}>เผยแพร่ (Active)</option>
            <option value="0" {{ (string) old('status', $product->status) === '0' ? 'selected' : '' }}>ซ่อน (Inactive)</option>
          </select>
        </div>

        <div class="nb-field nb-form-full">
          <label for="about">คำอธิบายย่อ (About)</label>
          <input type="text" id="about" name="about" value="{{ old('about', $product->about) }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description">รายละเอียดสินค้า (Description)</label>
          <textarea id="description" name="description" rows="5">{{ old('description', $product->description) }}</textarea>
        </div>

        <div class="nb-field nb-form-full" style="border-top:1px dashed var(--border-subtle);padding-top:14px;margin-top:4px;">
          <label for="name_en">Product Name (English — Optional)</label>
          <input type="text" id="name_en" name="name_en" value="{{ old('name_en', $product->name_en ?? '') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="about_en">Short Summary (English — Optional)</label>
          <input type="text" id="about_en" name="about_en" value="{{ old('about_en', $product->about_en ?? '') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description_en">Description (English — Optional)</label>
          <textarea id="description_en" name="description_en" rows="4">{{ old('description_en', $product->description_en ?? '') }}</textarea>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:16px;">
        <button type="submit" class="nb-btn nb-btn-forest">บันทึกการแก้ไข</button>
      </div>
    </form>

    <div style="margin-top:14px;padding-top:14px;border-top:1px solid var(--border-subtle);display:flex;justify-content:flex-end;">
      <form method="POST" action="{{ route('new-backend.products.destroy', ['id' => $product->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบสินค้า {{ $product->name }} และไฟล์สื่อทั้งหมด?" style="margin:0;">
        @csrf
        @method('DELETE')
        <button type="submit" class="nb-btn" style="color:var(--status-danger);border-color:var(--status-danger);">ลบสินค้านี้</button>
      </form>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:18px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 6px;">รูปภาพสินค้า ({{ $images->count() }})</h2>
    <p class="nb-page-sub" style="margin-bottom:12px;">รองรับ JPG, JPEG, PNG, WEBP ขนาดไม่เกิน 5 MB</p>

    <form method="POST" action="{{ route('new-backend.products.media.upload', ['id' => $product->id]) }}" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
      @csrf
      <input type="hidden" name="media_type" value="product_image">
      <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp" required>
      <button type="submit" class="nb-btn nb-btn-primary">อัปโหลดรูปภาพสินค้า</button>
    </form>

    <div class="nb-media-grid">
      @forelse($images as $img)
        <div class="nb-media-card">
          <img src="/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $img->name }}" alt="{{ $product->name }}">
          <div style="font-size:11.5px;color:var(--ink-muted);word-break:break-all;">{{ $img->name }}</div>
          <form method="POST" action="{{ route('new-backend.products.media.delete', ['id' => $product->id, 'pictureId' => $img->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบรูปภาพนี้?" style="margin:0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="nb-btn" style="width:100%;height:30px;font-size:12px;color:var(--status-danger);">ลบรูปภาพ</button>
          </form>
        </div>
      @empty
        <div style="color:var(--ink-muted);font-size:13px;">ยังไม่มีรูปภาพสินค้า</div>
      @endforelse
    </div>
  </div>

  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 6px;">สเปคสินค้า / Datasheet ({{ $specs->count() }})</h2>
    <p class="nb-page-sub" style="margin-bottom:12px;">รองรับ JPG, JPEG, PNG, WEBP และ PDF ขนาดไม่เกิน 5 MB</p>

    <form method="POST" action="{{ route('new-backend.products.media.upload', ['id' => $product->id]) }}" enctype="multipart/form-data" style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;">
      @csrf
      <input type="hidden" name="media_type" value="product_spec">
      <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.pdf" required>
      <button type="submit" class="nb-btn nb-btn-forest">อัปโหลดสเปคสินค้า</button>
    </form>

    <div class="nb-media-grid">
      @forelse($specs as $spec)
        @php $isPdf = strtolower(pathinfo($spec->name, PATHINFO_EXTENSION)) === 'pdf'; @endphp
        <div class="nb-media-card">
          @if($isPdf)
            <a href="/backend/img/products/product_{{ $product->id }}/product_spec_{{ $product->id }}/{{ $spec->name }}" target="_blank" rel="noopener" class="nb-pdf-box">
              <span class="nb-badge nb-badge-info">PDF</span>
              <span>{{ $spec->name }}</span>
            </a>
          @else
            <img src="/backend/img/products/product_{{ $product->id }}/product_spec_{{ $product->id }}/{{ $spec->name }}" alt="Spec {{ $product->name }}">
          @endif
          <form method="POST" action="{{ route('new-backend.products.media.delete', ['id' => $product->id, 'pictureId' => $spec->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบไฟล์สเปคนี้?" style="margin:0;">
            @csrf
            @method('DELETE')
            <button type="submit" class="nb-btn" style="width:100%;height:30px;font-size:12px;color:var(--status-danger);">ลบไฟล์สเปค</button>
          </form>
        </div>
      @empty
        <div style="color:var(--ink-muted);font-size:13px;">ยังไม่มีไฟล์สเปคสินค้า</div>
      @endforelse
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (function () {
    var typeSelect = document.getElementById('product_type_id');
    var catSelect = document.getElementById('product_category_id');
    if (typeSelect && catSelect) {
      typeSelect.addEventListener('change', function () {
        var typeId = this.value;
        catSelect.innerHTML = '';
        if (!typeId) return;
        fetch('/new-backend/categories/by-type?product_type_id=' + encodeURIComponent(typeId), {
          headers: { 'Accept': 'application/json' }
        })
          .then(function (r) { return r.json(); })
          .then(function (data) {
            if (data && data.ok && Array.isArray(data.categories)) {
              data.categories.forEach(function (c) {
                var opt = document.createElement('option');
                opt.value = c.id;
                opt.textContent = c.name;
                catSelect.appendChild(opt);
              });
            }
          });
      });
    }

    document.querySelectorAll('.js-confirm-delete').forEach(function (form) {
      form.addEventListener('submit', function (e) {
        var msg = this.getAttribute('data-confirm-msg') || 'ยืนยันการลบรายการนี้?';
        if (!confirm(msg)) {
          e.preventDefault();
        }
      });
    });
  })();
</script>
@endpush
