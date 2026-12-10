@extends('new-backend.layouts.app')

@section('title', 'ตั้งค่าระบบ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">ตั้งค่าระบบ & เนื้อหา</h1>
      <p class="nb-page-sub">จัดการลิ้งโปรแกรม บทความข่าวสาร ข้อมูลติดต่อ และโปรไฟล์ผู้ดูแลระบบ</p>
    </div>
    <div class="nb-head-tools">
      <a href="/new-backend/staff-profile" class="nb-btn">โปรไฟล์ผู้ดูแล</a>
      <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn">บทความ</a>
      <a href="{{ route('new-backend.settings.contacts') }}" class="nb-btn">ผู้ติดต่อ</a>
      @if((int) ($adminUser['type'] ?? 4) === 8)
        <a href="{{ route('new-backend.settings.links') }}" class="nb-btn">ลิ้งโปรแกรม</a>
        <a href="{{ route('new-backend.settings.mail') }}" class="nb-btn nb-btn-forest">ระบบ E-mail</a>
        <a href="{{ route('new-backend.audit_logs') }}" class="nb-btn">Audit Logs</a>
      @endif
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div style="display:grid;grid-template-columns:{{ (int) ($adminUser['type'] ?? 4) === 8 ? '1fr 1fr' : '1fr' }};gap:16px;margin-bottom:18px;">
    @if((int) ($adminUser['type'] ?? 4) === 8)
      <div class="nb-card">
        <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;gap:8px;flex-wrap:wrap;">
          <h2 style="font-size:16px;font-weight:700;margin:0;">จัดการลิ้งโปรแกรม ({{ $links->count() }})</h2>
          <div style="display:flex;gap:8px;">
            <a href="{{ route('new-backend.settings.links.create') }}" class="nb-btn nb-btn-primary" style="height:32px;padding:0 12px;font-size:12px;">+ เพิ่มลิ้ง</a>
            <a href="{{ route('new-backend.settings.links') }}" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;">จัดการทั้งหมด</a>
          </div>
        </div>
        <div class="nb-table-wrap">
          <table class="nb-table">
            <thead><tr><th>ชื่อโปรแกรม</th><th>ระดับ</th><th>สถานะ</th><th>จัดการ</th></tr></thead>
            <tbody>
              @forelse($links->take(8) as $l)
                <tr>
                  <td><strong>{{ $l->program_name }}</strong></td>
                  <td>Level {{ $l->level }}</td>
                  <td><span class="nb-badge {{ $l->status == 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">{{ $l->status == 1 ? 'เปิดใช้งาน' : 'ปิด' }}</span></td>
                  <td><a href="{{ route('new-backend.settings.links.edit', $l->id) }}" class="nb-btn" style="height:28px;padding:0 10px;font-size:12px;">แก้ไข</a></td>
                </tr>
              @empty
                <tr><td colspan="4" style="text-align:center;color:var(--ink-muted);">ยังไม่มีข้อมูลลิ้งโปรแกรม</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    @endif

    <div class="nb-card">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;gap:8px;flex-wrap:wrap;">
        <h2 style="font-size:16px;font-weight:700;margin:0;">รายชื่อผู้ติดต่อ (Contacts: {{ $contacts->count() }})</h2>
        <div style="display:flex;gap:8px;">
          <a href="{{ route('new-backend.settings.contacts.create') }}" class="nb-btn nb-btn-primary" style="height:32px;padding:0 12px;font-size:12px;">+ เพิ่มผู้ติดต่อ</a>
          <a href="{{ route('new-backend.settings.contacts') }}" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;">ดูทั้งหมด</a>
        </div>
      </div>
      <div class="nb-table-wrap">
        <table class="nb-table">
          <thead><tr><th>ชื่อผู้ติดต่อ</th><th>อีเมล</th><th>เบอร์โทร</th><th>จัดการ</th></tr></thead>
          <tbody>
            @forelse($contacts->take(8) as $c)
              <tr>
                <td><strong>{{ $c->name }}</strong></td>
                <td>{{ $c->email }}</td>
                <td>{{ $c->phone }}</td>
                <td><a href="{{ route('new-backend.settings.contacts.edit', $c->id) }}" class="nb-btn" style="height:28px;padding:0 10px;font-size:12px;">แก้ไข</a></td>
              </tr>
            @empty
              <tr><td colspan="4" style="text-align:center;color:var(--ink-muted);">ยังไม่มีข้อมูลผู้ติดต่อ</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="nb-card">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px;gap:8px;flex-wrap:wrap;">
      <h2 style="font-size:16px;font-weight:700;margin:0;">จัดการบทความ ({{ $articles->count() }})</h2>
      <div style="display:flex;gap:8px;">
        <a href="{{ route('new-backend.settings.articles.create') }}" class="nb-btn nb-btn-primary" style="height:32px;padding:0 12px;font-size:12px;">+ เพิ่มบทความ</a>
        <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn" style="height:32px;padding:0 12px;font-size:12px;">จัดการทั้งหมด</a>
      </div>
    </div>
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead><tr><th>#</th><th>หัวข้อบทความ</th><th>สถานะ</th><th>จัดการ</th></tr></thead>
        <tbody>
          @forelse($articles->take(10) as $a)
            <tr>
              <td>{{ $a->id }}</td>
              <td><strong>{{ $a->title }}</strong></td>
              <td><span class="nb-badge {{ $a->status == 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">{{ $a->status == 1 ? 'เผยแพร่' : 'ซ่อน' }}</span></td>
              <td><a href="{{ route('new-backend.settings.articles.edit', $a->id) }}" class="nb-btn" style="height:28px;padding:0 10px;font-size:12px;">แก้ไข</a></td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--ink-muted);">ยังไม่มีบทความ</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
