@extends('new-backend.layouts.app')

@section('title', 'รายละเอียดเครื่องจักร — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">{{ $machine->name }}</h1>
      <p class="nb-page-sub">รหัสเครื่องจักร #{{ $machine->id }}</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.machines.edit', ['id' => $machine->id]) }}" class="nb-btn nb-btn-primary">แก้ไขเครื่องจักร</a>
      <a href="{{ route('new-backend.machines') }}" class="nb-btn">กลับหน้ารายการเครื่องจักร</a>
    </div>
  </div>

  <div class="nb-card" style="margin-bottom:18px;">
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:16px;">
      <div>
        <div style="font-size:12px;color:var(--ink-muted);">ราคาประมาณการ</div>
        <div style="font-weight:700;font-size:18px;color:var(--brand-forest);margin-top:4px;">฿{{ number_format((float) $machine->price, 2) }}</div>
      </div>
      <div>
        <div style="font-size:12px;color:var(--ink-muted);">สถานะ</div>
        <div style="margin-top:4px;">
          <span class="nb-badge {{ (int) $machine->status === 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">
            {{ (int) $machine->status === 1 ? 'เผยแพร่' : 'ซ่อน' }}
          </span>
        </div>
      </div>
    </div>

    <div style="margin-top:18px;padding-top:14px;border-top:1px solid var(--border-subtle);">
      <div style="font-size:12.5px;font-weight:700;color:var(--ink-muted);margin-bottom:6px;">คำอธิบายย่อ</div>
      <div>{{ $machine->about !== '' ? $machine->about : '-' }}</div>
    </div>

    <div style="margin-top:14px;">
      <div style="font-size:12.5px;font-weight:700;color:var(--ink-muted);margin-bottom:6px;">รายละเอียด</div>
      <div style="line-height:1.6;">{!! $machine->description !== '' ? nl2br(e($machine->description)) : '-' !!}</div>
    </div>
  </div>

  <div class="nb-card">
    <h2 style="font-size:17px;font-weight:700;margin:0 0 12px;">รูปภาพเครื่องจักร ({{ $images->count() }})</h2>
    @if($images->isEmpty())
      <p class="nb-page-sub">ยังไม่มีรูปภาพเครื่องจักร</p>
    @else
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:14px;">
        @foreach($images as $img)
          <div style="border:1px solid var(--border-subtle);border-radius:12px;padding:8px;background:var(--bg-subtle);">
            <img src="/backend/img/solutions/solution_{{ $machine->id }}/{{ $img->name }}" alt="{{ $machine->name }}" style="width:100%;height:150px;object-fit:cover;border-radius:8px;">
          </div>
        @endforeach
      </div>
    @endif
  </div>
@endsection
