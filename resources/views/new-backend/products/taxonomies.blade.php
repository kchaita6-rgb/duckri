@extends('new-backend.layouts.app')

@section('title', 'จัดการประเภท หมวดหมู่ และแบรนด์สินค้า — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">ประเภท / หมวดหมู่ / แบรนด์สินค้า</h1>
      <p class="nb-page-sub">จัดการโครงสร้างแคตตาล็อกสินค้า พร้อมระบบป้องกันการลบรายการที่ถูกใช้งานอยู่</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.products') }}" class="nb-btn">กลับหน้าสินค้า &amp; เครื่องจักร</a>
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

  <!-- PRODUCT TYPES -->
  <div class="nb-card" style="margin-bottom:18px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">ประเภทสินค้า (Product Types · {{ $types->count() }})</h2>
    <form method="POST" action="{{ route('new-backend.types.store') }}" style="display:flex;gap:10px;align-items:center;margin-bottom:14px;flex-wrap:wrap;">
      @csrf
      <div class="nb-field" style="flex:1;min-width:180px;">
        <input type="text" name="name" maxlength="64" placeholder="ชื่อประเภทสินค้าใหม่..." required>
      </div>
      <div class="nb-field" style="flex:1;min-width:180px;">
        <input type="text" name="name_en" maxlength="64" placeholder="English name (optional)">
      </div>
      <button type="submit" class="nb-btn nb-btn-primary">+ เพิ่มประเภทสินค้า</button>
    </form>

    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>ชื่อประเภทสินค้า</th>
            <th>อ้างอิง (หมวดหมู่ / สินค้า)</th>
            <th>ลบ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($types as $t)
            <tr>
              <td>{{ $t->id }}</td>
              <td>
                <form method="POST" action="{{ route('new-backend.types.update', ['id' => $t->id]) }}" style="display:flex;gap:8px;align-items:center;margin:0;">
                  @csrf
                  @method('PUT')
                  <div class="nb-field" style="flex:1;min-width:140px;">
                    <input type="text" name="name" value="{{ $t->name }}" maxlength="64" required>
                  </div>
                  <div class="nb-field" style="flex:1;min-width:140px;">
                    <input type="text" name="name_en" value="{{ $t->name_en ?? '' }}" maxlength="64" placeholder="EN name">
                  </div>
                  <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;">บันทึก</button>
                </form>
              </td>
              <td>
                <span class="nb-badge nb-badge-neutral">{{ $t->categories_count }} หมวดหมู่</span>
                <span class="nb-badge nb-badge-neutral">{{ $t->products_count }} สินค้า</span>
              </td>
              <td>
                <form method="POST" action="{{ route('new-backend.types.destroy', ['id' => $t->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบประเภทสินค้า {{ $t->name }}?" style="margin:0;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;color:var(--status-danger);">ลบ</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align:center;color:var(--ink-muted);">ยังไม่มีประเภทสินค้า</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- PRODUCT CATEGORIES -->
  <div class="nb-card" style="margin-bottom:18px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">หมวดหมู่สินค้า (Product Categories · {{ $categories->count() }})</h2>
    <form method="POST" action="{{ route('new-backend.categories.store') }}" style="display:flex;gap:10px;align-items:center;margin-bottom:14px;flex-wrap:wrap;">
      @csrf
      <div class="nb-field" style="min-width:200px;">
        <select name="product_type_id" required>
          <option value="">-- เลือกประเภทสินค้า --</option>
          @foreach($types as $t)
            <option value="{{ $t->id }}">{{ $t->name }}</option>
          @endforeach
        </select>
      </div>
      <div class="nb-field" style="flex:1;min-width:180px;">
        <input type="text" name="name" maxlength="64" placeholder="ชื่อหมวดหมู่สินค้าใหม่..." required>
      </div>
      <div class="nb-field" style="flex:1;min-width:180px;">
        <input type="text" name="name_en" maxlength="64" placeholder="English name (optional)">
      </div>
      <button type="submit" class="nb-btn nb-btn-forest">+ เพิ่มหมวดหมู่</button>
    </form>

    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>ประเภท &amp; ชื่อหมวดหมู่</th>
            <th>สินค้าที่ใช้งาน</th>
            <th>ลบ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($categories as $c)
            <tr>
              <td>{{ $c->id }}</td>
              <td>
                <form method="POST" action="{{ route('new-backend.categories.update', ['id' => $c->id]) }}" style="display:flex;gap:8px;align-items:center;flex-wrap:wrap;margin:0;">
                  @csrf
                  @method('PUT')
                  <div class="nb-field" style="min-width:160px;">
                    <select name="product_type_id" required>
                      @foreach($types as $t)
                        <option value="{{ $t->id }}" {{ (int) $c->product_type_id === (int) $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                      @endforeach
                    </select>
                  </div>
                  <div class="nb-field" style="flex:1;min-width:140px;">
                    <input type="text" name="name" value="{{ $c->name }}" maxlength="64" required>
                  </div>
                  <div class="nb-field" style="flex:1;min-width:140px;">
                    <input type="text" name="name_en" value="{{ $c->name_en ?? '' }}" maxlength="64" placeholder="EN name">
                  </div>
                  <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;">บันทึก</button>
                </form>
              </td>
              <td><span class="nb-badge nb-badge-neutral">{{ $c->products_count }} สินค้า</span></td>
              <td>
                <form method="POST" action="{{ route('new-backend.categories.destroy', ['id' => $c->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบหมวดหมู่ {{ $c->name }}?" style="margin:0;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;color:var(--status-danger);">ลบ</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align:center;color:var(--ink-muted);">ยังไม่มีหมวดหมู่สินค้า</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <!-- PRODUCT BRANDS -->
  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">แบรนด์สินค้า (Product Brands · {{ $brands->count() }})</h2>
    <form method="POST" action="{{ route('new-backend.brands.store') }}" style="display:flex;gap:10px;align-items:center;margin-bottom:14px;flex-wrap:wrap;">
      @csrf
      <div class="nb-field" style="flex:1;min-width:180px;">
        <input type="text" name="name" maxlength="64" placeholder="ชื่อแบรนด์ใหม่..." required>
      </div>
      <div class="nb-field" style="flex:1;min-width:180px;">
        <input type="text" name="name_en" maxlength="64" placeholder="English name (optional)">
      </div>
      <button type="submit" class="nb-btn nb-btn-primary">+ เพิ่มแบรนด์</button>
    </form>

    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>ชื่อแบรนด์</th>
            <th>สินค้าที่ใช้งาน</th>
            <th>ลบ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($brands as $b)
            <tr>
              <td>{{ $b->id }}</td>
              <td>
                <form method="POST" action="{{ route('new-backend.brands.update', ['id' => $b->id]) }}" style="display:flex;gap:8px;align-items:center;margin:0;">
                  @csrf
                  @method('PUT')
                  <div class="nb-field" style="flex:1;min-width:140px;">
                    <input type="text" name="name" value="{{ $b->name }}" maxlength="64" required>
                  </div>
                  <div class="nb-field" style="flex:1;min-width:140px;">
                    <input type="text" name="name_en" value="{{ $b->name_en ?? '' }}" maxlength="64" placeholder="EN name">
                  </div>
                  <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;">บันทึก</button>
                </form>
              </td>
              <td><span class="nb-badge nb-badge-neutral">{{ $b->products_count }} สินค้า</span></td>
              <td>
                <form method="POST" action="{{ route('new-backend.brands.destroy', ['id' => $b->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบแบรนด์ {{ $b->name }}?" style="margin:0;">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;color:var(--status-danger);">ลบ</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" style="text-align:center;color:var(--ink-muted);">ยังไม่มีแบรนด์สินค้า</td>
            </tr>
          @endforelse
        </tbody>
      </table>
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
