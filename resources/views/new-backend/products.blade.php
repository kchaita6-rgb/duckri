@extends('new-backend.layouts.app')

@section('title', 'สินค้า & เครื่องจักร — Duckriders')

@push('styles')
<style>
  .nb-filter-bar {
    display: grid;
    grid-template-columns: 1.5fr 1fr 1fr 1fr 0.9fr auto;
    gap: 10px;
    align-items: end;
  }
  .nb-thumb {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    object-fit: cover;
    border: 1px solid var(--border-subtle);
    background: var(--bg-subtle);
    display: block;
  }
  .nb-thumb-empty {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    border: 1px dashed var(--border-strong);
    background: var(--bg-subtle);
    color: var(--ink-muted);
    font-size: 10px;
    display: grid;
    place-items: center;
  }
  .nb-pagination-wrap nav { display: flex; justify-content: flex-end; margin-top: 16px; }
  .nb-pagination-wrap .pagination {
    display: inline-flex;
    list-style: none;
    gap: 6px;
    margin: 0;
    padding: 0;
    flex-wrap: wrap;
  }
  .nb-pagination-wrap .page-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 34px;
    height: 34px;
    padding: 0 11px;
    border-radius: 999px;
    border: 1px solid var(--border-subtle);
    background: var(--bg-surface);
    font-size: 13px;
    font-weight: 600;
    color: var(--ink-secondary);
  }
  .nb-pagination-wrap .page-item.active .page-link {
    background: var(--brand-forest);
    border-color: var(--brand-forest);
    color: #fff;
  }
  .nb-pagination-wrap .page-item.disabled .page-link {
    opacity: 0.45;
    pointer-events: none;
  }
  @media (max-width: 1100px) {
    .nb-filter-bar { grid-template-columns: 1fr 1fr; }
  }
</style>
@endpush

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">สินค้า &amp; เครื่องจักร</h1>
      <p class="nb-page-sub">
        รายการสินค้าทั้งหมด ({{ $products->total() }}) และเครื่องจักร/โซลูชัน ({{ $machines->count() }})
      </p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.taxonomies') }}" class="nb-btn">ประเภท / หมวดหมู่ / แบรนด์</a>
      <a href="{{ route('new-backend.machines') }}" class="nb-btn">จัดการเครื่องจักรทั้งหมด</a>
      <a href="{{ route('new-backend.products.create') }}" class="nb-btn nb-btn-primary">+ เพิ่มสินค้าใหม่</a>
      <a href="{{ route('new-backend.machines.create') }}" class="nb-btn nb-btn-forest">+ เพิ่มเครื่องจักรใหม่</a>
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

  <div class="nb-card" style="margin-bottom:18px;">
    <form method="GET" action="{{ route('new-backend.products') }}" class="nb-filter-bar" id="productFilterForm">
      <div class="nb-field">
        <label for="filterQ">ค้นหาสินค้า</label>
        <input type="text" id="filterQ" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="ชื่อสินค้า, รุ่น, คำอธิบายย่อ...">
      </div>
      <div class="nb-field">
        <label for="filterType">ประเภท</label>
        <select id="filterType" name="product_type_id">
          <option value="">ทุกประเภท</option>
          @foreach($types as $t)
            <option value="{{ $t->id }}" {{ (string) ($filters['product_type_id'] ?? '') === (string) $t->id ? 'selected' : '' }}>
              {{ $t->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="nb-field">
        <label for="filterCategory">หมวดหมู่</label>
        <select id="filterCategory" name="product_category_id">
          <option value="">ทุกหมวดหมู่</option>
          @foreach($categories as $c)
            <option value="{{ $c->id }}" {{ (string) ($filters['product_category_id'] ?? '') === (string) $c->id ? 'selected' : '' }}>
              {{ $c->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="nb-field">
        <label for="filterBrand">แบรนด์</label>
        <select id="filterBrand" name="product_brand_id">
          <option value="">ทุกแบรนด์</option>
          @foreach($brands as $b)
            <option value="{{ $b->id }}" {{ (string) ($filters['product_brand_id'] ?? '') === (string) $b->id ? 'selected' : '' }}>
              {{ $b->name }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="nb-field">
        <label for="filterStatus">สถานะ</label>
        <select id="filterStatus" name="status">
          <option value="">ทั้งหมด</option>
          <option value="1" {{ (string) ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>เผยแพร่ (1)</option>
          <option value="0" {{ (string) ($filters['status'] ?? '') === '0' ? 'selected' : '' }}>ซ่อน (0)</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-forest">กรองข้อมูล</button>
        <a href="{{ route('new-backend.products') }}" class="nb-btn">ล้างค่า</a>
      </div>
    </form>
  </div>

  <div class="nb-card" style="margin-bottom:18px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h2 style="font-size:17px;font-weight:700;margin:0;">รายการสินค้า ({{ $products->total() }})</h2>
      <a href="{{ route('new-backend.taxonomies') }}" class="nb-badge nb-badge-neutral">ตั้งค่าประเภท/หมวดหมู่/แบรนด์</a>
    </div>
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>รูป</th>
            <th>ชื่อสินค้า / รุ่น</th>
            <th>ประเภท / หมวดหมู่</th>
            <th>แบรนด์</th>
            <th>ราคาขาย</th>
            <th>คงเหลือ</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($products as $p)
            @php $cover = $productCovers[$p->id] ?? null; @endphp
            <tr>
              <td>{{ $p->id }}</td>
              <td>
                @if($cover)
                  <img src="/backend/img/products/product_{{ $p->id }}/product_image_{{ $p->id }}/{{ $cover }}" alt="{{ $p->name }}" class="nb-thumb">
                @else
                  <div class="nb-thumb-empty">ไม่มีรูป</div>
                @endif
              </td>
              <td>
                <div style="font-weight:600;">{{ $p->name }}</div>
                <div style="font-size:12px;color:var(--ink-muted);">{{ $p->model_name ?: '-' }}</div>
              </td>
              <td>{{ $p->type_name ?: '-' }} / {{ $p->category_name ?: '-' }}</td>
              <td>{{ $p->brand_name ?: '-' }}</td>
              <td><strong>฿{{ number_format((float) $p->sale_price, 0) }}</strong></td>
              <td>
                <span class="nb-badge {{ ((int) $p->amount_units <= 5) ? 'nb-badge-warn' : 'nb-badge-ok' }}">
                  {{ (int) $p->amount_units }}
                </span>
              </td>
              <td>
                <span class="nb-badge {{ (int) $p->status === 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">
                  {{ (int) $p->status === 1 ? 'เผยแพร่' : 'ซ่อน' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;align-items:center;">
                  <a href="{{ route('new-backend.products.show', ['id' => $p->id]) }}" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;">ดู</a>
                  <a href="{{ route('new-backend.products.edit', ['id' => $p->id]) }}" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;">แก้ไข</a>
                  <form method="POST" action="{{ route('new-backend.products.destroy', ['id' => $p->id]) }}" class="js-confirm-delete" data-confirm-msg="ยืนยันลบสินค้า {{ $p->name }}?" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;color:var(--status-danger);">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="9" style="text-align:center;color:var(--ink-muted);padding:26px;">ไม่พบรายการสินค้าตามเงื่อนไขที่เลือก</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="nb-pagination-wrap">
      {{ $products->links() }}
    </div>
  </div>

  <div class="nb-card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px;">
      <h2 style="font-size:17px;font-weight:700;margin:0;">รายการเครื่องจักร (Solutions)</h2>
      <a href="{{ route('new-backend.machines') }}" class="nb-badge nb-badge-neutral">จัดการเครื่องจักรแบบเต็ม</a>
    </div>
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>รูป</th>
            <th>ชื่อเครื่องจักร</th>
            <th>ราคาประมาณ</th>
            <th>จำนวนรูป</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($machines as $m)
            @php
              $mCover = $machineCovers[$m->id] ?? null;
              $mImgCount = $machineImageCounts[$m->id] ?? 0;
            @endphp
            <tr>
              <td>{{ $m->id }}</td>
              <td>
                @if($mCover)
                  <img src="/backend/img/solutions/solution_{{ $m->id }}/{{ $mCover }}" alt="{{ $m->name }}" class="nb-thumb">
                @else
                  <div class="nb-thumb-empty">ไม่มีรูป</div>
                @endif
              </td>
              <td><strong>{{ $m->name }}</strong></td>
              <td>{{ $m->price ? '฿' . number_format((float) $m->price, 0) : '-' }}</td>
              <td><span class="nb-badge nb-badge-neutral">{{ $mImgCount }} รูป</span></td>
              <td>
                <span class="nb-badge {{ (int) $m->status === 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">
                  {{ (int) $m->status === 1 ? 'เผยแพร่' : 'ซ่อน' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;align-items:center;">
                  <a href="{{ route('new-backend.machines.show', ['id' => $m->id]) }}" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;">ดู</a>
                  <a href="{{ route('new-backend.machines.edit', ['id' => $m->id]) }}" class="nb-btn" style="height:30px;padding:0 10px;font-size:12px;">แก้ไข</a>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" style="text-align:center;color:var(--ink-muted);padding:20px;">ยังไม่มีรายการเครื่องจักร</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection

@push('scripts')
<script>
  (function () {
    var typeSelect = document.getElementById('filterType');
    var catSelect = document.getElementById('filterCategory');
    if (typeSelect && catSelect) {
      typeSelect.addEventListener('change', function () {
        var typeId = this.value;
        catSelect.innerHTML = '<option value="">ทุกหมวดหมู่</option>';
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
