{{--
  ไฟล์: resources/views/backend/system/game_gifts.blade.php
  หน้าที่: หน้าจัดการแคมเปญเกม FujiMAC และสิทธิ์ของแถม (รหัส DRD-GIFT-XXXXXX) ควบคุมสต๊อกของแถม และผูกเลขอ้างอิง QT/PO
  Layout: backend.layouts.dashboard
  Route ที่เกี่ยวข้อง: route('backend.game_gifts'), route('backend.game_gifts.stock'), route('backend.game_gifts.claim_status')
  ตัวแปรที่รับเข้ามา: $tablesReady, $gifts, $claims, $filters
--}}
@extends('backend.layouts.dashboard')

@section('title', 'จัดการของแถมเกม FujiMAC — DuckRiders')

@section('content')
  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">แคมเปญเกม FujiMAC &amp; สิทธิ์ของแถม</h1>
      <p class="dr-page-sub">ตรวจสอบรหัสรับของแถม (DRD-GIFT-XXXXXX), ตัดสต๊อก และผูกเลขอ้างอิงคำสั่งซื้อ/ใบเสนอราคา</p>
    </div>
    <div class="dr-head-actions">
      <a href="{{ url('/games/fujimac-air-flow') }}" target="_blank" class="dr-btn">เปิดเกม Air Flow ↗</a>
      <a href="{{ url('/games/fujimac-match-pull') }}" target="_blank" class="dr-btn">เปิดเกม Match &amp; Pull ↗</a>
    </div>
  </div>

  @if(session('success'))
    <div class="alert alert-success" style="border-radius:10px;margin-bottom:16px;">
      {{ session('success') }}
    </div>
  @endif
  @if($errors->any())
    <div class="alert alert-danger" style="border-radius:10px;margin-bottom:16px;">
      <ul style="margin:0;padding-left:18px;">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  {{-- ตรวจสอบว่าสร้างตาราง game_gifts และ game_gift_claims แล้วหรือยัง --}}
  @if(!$tablesReady)
    <div class="card" style="padding:18px;border-left:4px solid #e8611a;">
      <strong>ยังไม่ได้รัน Migration ตารางของแถมเกม</strong>
      <p style="margin:6px 0 0;">กรุณารันคำสั่ง <code>php artisan migrate</code> เพื่อสร้างตาราง <code>game_gifts</code> และ <code>game_gift_claims</code></p>
    </div>
  @else
    {{-- ส่วนควบคุมสต๊อกของแถมและเปิด/ปิดการแจกแยกตาม SKU --}}
    <div class="card" style="padding:18px;margin-bottom:16px;">
      <h2 style="font-size:1.05rem; margin:0 0 12px;">สต๊อกของแถม (Gift Stock Control)</h2>
      <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(280px, 1fr)); gap:12px;">
        @foreach($gifts as $gift)
          <form method="POST" action="{{ route('backend.game_gifts.stock', $gift->id) }}" style="border:1px solid #d9e2da; border-radius:10px; padding:12px; background:#f8faf9;">
            @csrf
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
              <div>
                <strong>{{ $gift->name_th }}</strong>
                <div style="font-size:0.78rem; color:#64748b;">SKU: {{ $gift->sku }}</div>
              </div>
              <span style="font-size:0.78rem; font-weight:700; padding:2px 8px; border-radius:999px; background:{{ $gift->stock_remaining <= 10 ? '#ffdad6' : '#dcfce7' }}; color:{{ $gift->stock_remaining <= 10 ? '#93000a' : '#005f2e' }};">
                คงเหลือ {{ $gift->stock_remaining }}
              </span>
            </div>
            <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
              <input type="number" name="stock_remaining" value="{{ $gift->stock_remaining }}" min="0" class="form-control" style="width:90px; display:inline-block;">
              <label style="font-size:0.82rem; display:inline-flex; align-items:center; gap:4px; cursor:pointer; margin:0;">
                <input type="checkbox" name="is_active" value="1" {{ $gift->is_active ? 'checked' : '' }}> เปิดแจก
              </label>
              <button type="submit" class="dr-btn dr-btn-primary" style="margin-left:auto;">บันทึกสต๊อก</button>
            </div>
          </form>
        @endforeach
      </div>
    </div>

    {{-- ฟอร์มกรองรายการรับของแถมตามรหัส/อีเมล/เบอร์โทร/QT/PO และสถานะ --}}
    <div class="card" style="padding:18px;margin-bottom:16px;">
      <form method="GET" action="{{ route('backend.game_gifts') }}" class="row align-items-end">
        <div class="col-md-5 mb-2">
          <label for="search" style="font-size:12px;font-weight:700;">ค้นหา</label>
          <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="รหัส DRD-GIFT-..., อีเมล/เบอร์โทร, QT/PO">
        </div>
        <div class="col-md-3 mb-2">
          <label for="status" style="font-size:12px;font-weight:700;">สถานะ</label>
          <select id="status" name="status" class="form-control">
            <option value="">ทั้งหมด</option>
            <option value="issued" {{ ($filters['status'] ?? '') === 'issued' ? 'selected' : '' }}>ออกรหัสแล้ว (Issued)</option>
            <option value="attached_to_order" {{ ($filters['status'] ?? '') === 'attached_to_order' ? 'selected' : '' }}>แนบกับออเดอร์แล้ว</option>
            <option value="fulfilled" {{ ($filters['status'] ?? '') === 'fulfilled' ? 'selected' : '' }}>จัดส่งของแถมแล้ว</option>
            <option value="expired" {{ ($filters['status'] ?? '') === 'expired' ? 'selected' : '' }}>หมดอายุ</option>
          </select>
        </div>
        <div class="col-md-4 mb-2" style="display:flex; gap:8px;">
          <button type="submit" class="dr-btn dr-btn-primary">กรองข้อมูล</button>
          <a href="{{ route('backend.game_gifts') }}" class="dr-btn">ล้างค่า</a>
        </div>
      </form>
    </div>

    {{-- ตารางรายการผู้ได้รับสิทธิ์ของแถม พร้อมฟอร์มผูกเลขอ้างอิง QT/PO และอัปเดตสถานะจัดส่ง --}}
    <div class="card" style="padding:18px;overflow-x:auto;">
      <table class="table table-sm" style="width:100%; font-size:0.88rem; margin-bottom:0;">
        <thead>
          <tr style="border-bottom:1px solid #d9e2da; text-align:left; color:#475569;">
            <th style="padding:10px 8px;">รหัสของแถม</th>
            <th style="padding:10px 8px;">เกม</th>
            <th style="padding:10px 8px;">ของแถม</th>
            <th style="padding:10px 8px;">ผู้ติดต่อ</th>
            <th style="padding:10px 8px;">เลขอ้างอิง (QT/PO) &amp; สถานะ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($claims as $c)
            <tr style="border-bottom:1px solid #f1f4f2;">
              <td style="padding:10px 8px; font-family:monospace; font-weight:700; color:#005f2e;">{{ $c->claim_code }}</td>
              <td style="padding:10px 8px;">{{ $c->game_slug }}</td>
              <td style="padding:10px 8px;">{{ $c->gift ? $c->gift->name_th : '-' }}</td>
              <td style="padding:10px 8px;">{{ $c->contact_value }}</td>
              <td style="padding:10px 8px;">
                <form method="POST" action="{{ route('backend.game_gifts.claim_status', $c->id) }}" style="display:flex; gap:6px; align-items:center; flex-wrap:wrap;">
                  @csrf
                  <input type="text" name="order_ref" value="{{ $c->order_ref }}" placeholder="QT-0000X / PO-0000X" class="form-control form-control-sm" style="width:150px;">
                  <select name="status" class="form-control form-control-sm" style="width:auto;">
                    <option value="issued" {{ $c->status === 'issued' ? 'selected' : '' }}>Issued</option>
                    <option value="attached_to_order" {{ $c->status === 'attached_to_order' ? 'selected' : '' }}>Attached</option>
                    <option value="fulfilled" {{ $c->status === 'fulfilled' ? 'selected' : '' }}>Fulfilled</option>
                    <option value="expired" {{ $c->status === 'expired' ? 'selected' : '' }}>Expired</option>
                  </select>
                  <button type="submit" class="dr-btn dr-btn-primary" style="padding:4px 10px; font-size:0.8rem;">อัปเดต</button>
                </form>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="padding:20px; text-align:center; color:#64748b;">ยังไม่มีรายการรับของแถม</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      @if(method_exists($claims, 'links'))
        <div style="margin-top:12px;">{{ $claims->links() }}</div>
      @endif
    </div>
  @endif
@endsection
