@extends('new-backend.layouts.app')

@section('title', 'จัดการผู้ติดต่อ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">รายชื่อผู้ติดต่อ (Contacts)</h1>
      <p class="nb-page-sub">จัดการข้อมูลผู้ติดต่อ (รองรับ Role 4 และ Role 8)</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings') }}" class="nb-btn">กลับหน้าตั้งค่า</a>
      <a href="{{ route('new-backend.settings.contacts.create') }}" class="nb-btn nb-btn-primary">+ เพิ่มผู้ติดต่อ</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('new-backend.settings.contacts') }}" class="nb-filter-row">
      <div class="nb-field" style="flex:1;min-width:240px;">
        <label for="search">ค้นหา</label>
        <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="ชื่อ อีเมล หรือเบอร์โทรศัพท์">
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-forest">ค้นหา</button>
        <a href="{{ route('new-backend.settings.contacts') }}" class="nb-btn">ล้างค่า</a>
      </div>
    </form>
  </div>

  <div class="nb-card">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>ชื่อผู้ติดต่อ</th>
            <th>อีเมล</th>
            <th>เบอร์โทรศัพท์</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($contacts as $contact)
            <tr>
              <td>{{ $contact->id }}</td>
              <td><strong>{{ $contact->name }}</strong></td>
              <td>{{ $contact->email }}</td>
              <td>{{ $contact->phone }}</td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <a href="{{ route('new-backend.settings.contacts.edit', $contact->id) }}" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;">แก้ไข</a>
                  <form method="POST" action="{{ route('new-backend.settings.contacts.destroy', $contact->id) }}" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;color:#B91C1C;border-color:var(--status-danger);">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--ink-muted);">ยังไม่มีข้อมูลผู้ติดต่อ</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($contacts, 'links'))
      <div class="nb-pagination-wrap">
        {{ $contacts->links() }}
      </div>
    @endif
  </div>
@endsection
