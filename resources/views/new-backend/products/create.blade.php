@extends('new-backend.layouts.app')

@section('title', 'เพิ่มสินค้าใหม่ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">เพิ่มสินค้าใหม่</h1>
      <p class="nb-page-sub">กรอกรายละเอียดสินค้า เลือกประเภท/หมวดหมู่/แบรนด์ จากนั้นสามารถอัปโหลดรูปภาพและสเปคสินค้าต่อได้</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.products') }}" class="nb-btn">กลับหน้ารายการสินค้า</a>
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
    <form method="POST" action="{{ route('new-backend.products.store') }}">
      @csrf
      <div class="nb-form-grid">
        <div class="nb-field">
          <label for="name">ชื่อสินค้า *</label>
          <input type="text" id="name" name="name" value="{{ old('name') }}" maxlength="256" required>
        </div>

        <div class="nb-field">
          <label for="model_name">รุ่น (Model)</label>
          <input type="text" id="model_name" name="model_name" value="{{ old('model_name') }}" maxlength="256">
        </div>

        <div class="nb-field">
          <label for="product_type_id">ประเภทสินค้า *</label>
          <select id="product_type_id" name="product_type_id" required>
            <option value="">-- เลือกประเภทสินค้า --</option>
            @foreach($types as $t)
              <option value="{{ $t->id }}" {{ (string) old('product_type_id', $types->isNotEmpty() ? $types->first()->id : '') === (string) $t->id ? 'selected' : '' }}>
                {{ $t->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="product_category_id">หมวดหมู่สินค้า *</label>
          <select id="product_category_id" name="product_category_id" required>
            <option value="">-- เลือกหมวดหมู่สินค้า --</option>
            @foreach($categories as $c)
              <option value="{{ $c->id }}" {{ (string) old('product_category_id') === (string) $c->id ? 'selected' : '' }}>
                {{ $c->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="product_brand_id">แบรนด์ *</label>
          <select id="product_brand_id" name="product_brand_id" required>
            <option value="">-- เลือกแบรนด์ --</option>
            @foreach($brands as $b)
              <option value="{{ $b->id }}" {{ (string) old('product_brand_id') === (string) $b->id ? 'selected' : '' }}>
                {{ $b->name }}
              </option>
            @endforeach
          </select>
        </div>

        <div class="nb-field">
          <label for="amount_units">จำนวนสินค้าคงเหลือ *</label>
          <input type="number" id="amount_units" name="amount_units" min="0" value="{{ old('amount_units', 0) }}" required>
        </div>

        <div class="nb-field">
          <label for="original_price">ราคาปกติ (บาท) *</label>
          <input type="number" id="original_price" name="original_price" min="0" step="0.01" value="{{ old('original_price', 0) }}" required>
        </div>

        <div class="nb-field">
          <label for="sale_price">ราคาขาย (บาท) *</label>
          <input type="number" id="sale_price" name="sale_price" min="0" step="0.01" value="{{ old('sale_price', 0) }}" required>
        </div>

        <div class="nb-field nb-form-full">
          <label for="status">สถานะการแสดงผล *</label>
          <select id="status" name="status" required>
            <option value="1" {{ (string) old('status', '1') === '1' ? 'selected' : '' }}>เผยแพร่ (Active)</option>
            <option value="0" {{ (string) old('status', '1') === '0' ? 'selected' : '' }}>ซ่อน (Inactive)</option>
          </select>
        </div>

        <div class="nb-field nb-form-full">
          <label for="about">คำอธิบายย่อ (About)</label>
          <input type="text" id="about" name="about" value="{{ old('about') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description">รายละเอียดสินค้า (Description)</label>
          <textarea id="description" name="description" rows="5">{{ old('description') }}</textarea>
        </div>

        <div class="nb-field nb-form-full" style="border-top:1px dashed var(--border-subtle);padding-top:14px;margin-top:4px;">
          <label for="name_en">Product Name (English — Optional)</label>
          <input type="text" id="name_en" name="name_en" value="{{ old('name_en') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="about_en">Short Summary (English — Optional)</label>
          <input type="text" id="about_en" name="about_en" value="{{ old('about_en') }}" maxlength="256">
        </div>

        <div class="nb-field nb-form-full">
          <label for="description_en">Description (English — Optional)</label>
          <textarea id="description_en" name="description_en" rows="4">{{ old('description_en') }}</textarea>
        </div>
      </div>

      <div style="display:flex;justify-content:flex-end;gap:10px;margin-top:18px;">
        <a href="{{ route('new-backend.products') }}" class="nb-btn">ยกเลิก</a>
        <button type="submit" class="nb-btn nb-btn-primary">บันทึกสินค้า</button>
      </div>
    </form>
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
        catSelect.innerHTML = '<option value="">-- เลือกหมวดหมู่สินค้า --</option>';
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
  })();
</script>
@endpush
