@extends('new-backend.layouts.app')

@section('title', 'รายละเอียดสินค้า — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">{{ $product->name }}</h1>
      <p class="nb-page-sub">
        รหัสสินค้า #{{ $product->id }} · รุ่น {{ $product->model_name ?: '-' }}
      </p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.products.edit', ['id' => $product->id]) }}" class="nb-btn nb-btn-primary">แก้ไขสินค้า</a>
      <a href="{{ route('new-backend.products') }}" class="nb-btn">กลับหน้ารายการ</a>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:18px;">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
      <div>
        <div style="font-size:12px;color:var(--ink-muted);">ประเภท / หมวดหมู่</div>
        <div style="font-weight:700;margin-top:4px;">{{ $product->type_name ?: '-' }} / {{ $product->category_name ?: '-' }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--ink-muted);">แบรนด์</div>
        <div style="font-weight:700;margin-top:4px;">{{ $product->brand_name ?: '-' }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--ink-muted);">ราคาปกติ / ราคาขาย</div>
        <div style="font-weight:700;margin-top:4px;">
          ฿{{ number_format((float) $product->original_price, 2) }} /
          <span style="color:var(--brand-forest);">฿{{ number_format((float) $product->sale_price, 2) }}</span>
        </div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--ink-muted);">สต๊อก / สถานะ</div>
        <div style="margin-top:4px;display:flex;gap:8px;align-items:center;">
          <span class="nb-badge {{ ((int) $product->amount_units <= 5) ? 'nb-badge-warn' : 'nb-badge-ok' }}">คงเหลือ {{ (int) $product->amount_units }}</span>
          <span class="nb-badge {{ (int) $product->status === 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">{{ (int) $product->status === 1 ? 'เผยแพร่' : 'ซ่อน' }}</span>
        </div>
      </div>
    </div>

    <div style="margin-top:18px;padding-top:14px;border-top:1px solid var(--border-subtle);">
      <div style="font-size:12.5px;font-weight:700;color:var(--ink-muted);margin-bottom:6px;">คำอธิบายย่อ</div>
      <div>{{ $product->about !== '' ? $product->about : '-' }}</div>
    </div>

    <div style="margin-top:14px;">
      <div style="font-size:12.5px;font-weight:700;color:var(--ink-muted);margin-bottom:6px;">รายละเอียดสินค้า</div>
      <div style="line-height:1.6;">{!! $product->description !== '' ? nl2br(e($product->description)) : '-' !!}</div>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:18px;">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">รูปภาพสินค้า ({{ $images->count() }})</h2>
    @if($images->isEmpty())
      <p class="nb-page-sub">ยังไม่มีรูปภาพสินค้า</p>
    @else
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;">
        @foreach($images as $img)
          <div style="border:1px solid var(--border-subtle);border-radius:12px;padding:8px;background:var(--bg-subtle);">
            <img src="/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $img->name }}" alt="{{ $product->name }}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;">
          </div>
        @endforeach
      </div>
    @endif
  </div>

  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">สเปคสินค้า ({{ $specs->count() }})</h2>
    @if($specs->isEmpty())
      <p class="nb-page-sub">ยังไม่มีไฟล์สเปคสินค้า</p>
    @else
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;">
        @foreach($specs as $spec)
          @php $isPdf = strtolower(pathinfo($spec->name, PATHINFO_EXTENSION)) === 'pdf'; @endphp
          <div style="border:1px solid var(--border-subtle);border-radius:12px;padding:10px;background:var(--bg-subtle);">
            @if($isPdf)
              <a href="/backend/img/products/product_{{ $product->id }}/product_spec_{{ $product->id }}/{{ $spec->name }}" target="_blank" rel="noopener" class="nb-btn" style="width:100%;">
                เปิดไฟล์ PDF ({{ $spec->name }})
              </a>
            @else
              <img src="/backend/img/products/product_{{ $product->id }}/product_spec_{{ $product->id }}/{{ $spec->name }}" alt="Spec {{ $product->name }}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;">
            @endif
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection
