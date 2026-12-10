@extends('new-backend.layouts.app')

@section('title', 'จัดการลิ้งโปรแกรม — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">จัดการลิ้งโปรแกรม (Role 8)</h1>
      <p class="nb-page-sub">เฉพาะผู้ดูแลระบบระดับ Programmer (Role 8)</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings') }}" class="nb-btn">กลับหน้าตั้งค่า</a>
      <a href="{{ route('new-backend.settings.links.create') }}" class="nb-btn nb-btn-primary">+ เพิ่มลิ้งโปรแกรม</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('new-backend.settings.links') }}" class="nb-filter-row">
      <div class="nb-field" style="flex:1;min-width:220px;">
        <label for="search">ค้นหา</label>
        <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="ชื่อโปรแกรม หรือ URL">
      </div>
      <div class="nb-field">
        <label for="level">ระดับ</label>
        <select id="level" name="level">
          <option value="">ทั้งหมด</option>
          @foreach([1, 2, 3] as $lvl)
            <option value="{{ $lvl }}" {{ (string) ($filters['level'] ?? '') === (string) $lvl ? 'selected' : '' }}>Level {{ $lvl }}</option>
          @endforeach
        </select>
      </div>
      <div class="nb-field">
        <label for="status">สถานะ</label>
        <select id="status" name="status">
          <option value="">ทั้งหมด</option>
          <option value="1" {{ (string) ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>เปิดใช้งาน</option>
          <option value="0" {{ in_array((string) ($filters['status'] ?? ''), ['0', '2'], true) ? 'selected' : '' }}>ปิดใช้งาน</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-forest">กรองข้อมูล</button>
        <a href="{{ route('new-backend.settings.links') }}" class="nb-btn">ล้างค่า</a>
      </div>
    </form>
  </div>

  <div class="nb-card">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>ชื่อโปรแกรม</th>
            <th>ลิ้งก์</th>
            <th>ระดับ</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($links as $link)
            <tr>
              <td>{{ $link->id }}</td>
              <td><strong>{{ $link->program_name }}</strong></td>
              <td style="max-width:340px;word-break:break-all;">{{ $link->link }}</td>
              <td><span class="nb-badge nb-badge-info">Level {{ $link->level }}</span></td>
              <td>
                <span class="nb-badge {{ $link->status == 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">
                  {{ $link->status == 1 ? 'เปิดใช้งาน' : 'ปิด' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <a href="{{ route('new-backend.settings.links.edit', $link->id) }}" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;">แก้ไข</a>
                  <form method="POST" action="{{ route('new-backend.settings.links.destroy', $link->id) }}" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;color:#B91C1C;border-color:var(--status-danger);">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--ink-muted);">ยังไม่มีข้อมูลลิ้งโปรแกรม</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($links, 'links'))
      <div class="nb-pagination-wrap">
        {{ $links->links() }}
      </div>
    @endif
  </div>
@endsection
