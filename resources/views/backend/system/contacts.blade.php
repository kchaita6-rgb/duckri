{{--
  ไฟล์: resources/views/backend/system/contacts.blade.php
  หน้าที่: หน้ารายการข้อมูลผู้ติดต่อและข้อความติดต่อ B2B พร้อมปุ่มเพิ่ม แก้ไข และลบ
  Layout: backend.layouts.dashboard
  Partial ที่เรียกใช้: backend.system._tabs
  Route ที่เกี่ยวข้อง: /backend/contacts/create, route('contacts.edit'), route('contacts.destroy')
  ตัวแปรที่รับเข้ามา: $data (Paginator)
--}}
@extends('backend.layouts.dashboard')

@section('title', 'ข้อความติดต่อ (Contacts) — DuckRiders')

@section('content')
  <div class="dr-page-head">
    <div>
      <h1 class="dr-page-title">ตั้งค่าระบบ เนื้อหา และการสื่อสาร — ข้อความติดต่อ (Contacts)</h1>
      <p class="dr-page-sub">จัดการข้อมูลผู้ติดต่อและข้อความจากลูกค้า B2B</p>
    </div>
    <div class="dr-head-actions">
      <a href="/backend/contacts/create" class="dr-btn dr-btn-primary">
        <span class="material-symbols-outlined" style="font-size:17px;">add</span>
        <span>เพิ่มข้อมูลติดต่อ</span>
      </a>
    </div>
  </div>

  @include('backend.system._tabs')

  @if(session('success'))
    <div class="alert alert-success" style="border-radius:10px;">
      {{ session('success') }}
    </div>
  @endif

  {{-- ตารางรายชื่อผู้ติดต่อ B2B พร้อมปุ่มแก้ไขและฟอร์มลบ (HTTP DELETE) --}}
  <div class="card">
    <div class="table-responsive">
      <table class="table table-hover mb-0">
        <thead>
          <tr>
            <th>ID</th>
            <th>ชื่อผู้ติดต่อ</th>
            <th>E-mail</th>
            <th>เบอร์โทร</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($data as $row)
            <tr>
              <td class="font-mono-code">#{{ str_pad((string) $row->id, 4, '0', STR_PAD_LEFT) }}</td>
              <td><strong>{{ $row->name }}</strong></td>
              <td>{{ $row->email }}</td>
              <td class="font-mono-code">{{ $row->phone }}</td>
              <td>
                <div style="display:flex;gap:6px;align-items:center;">
                  <a href="{{ route('contacts.edit', $row->id) }}" class="dr-btn dr-btn-sm">แก้ไข</a>
                  <form action="{{ route('contacts.destroy', $row->id) }}" method="post" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" type="submit" onclick="return confirm('ยืนยันการลบรายการนี้?')">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" style="text-align:center;padding:28px;color:var(--dr-ink-muted);">ยังไม่มีข้อความติดต่อ</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    @if(method_exists($data, 'links'))
      <div class="card-footer bg-white">
        {{ $data->links() }}
      </div>
    @endif
  </div>
@endsection
