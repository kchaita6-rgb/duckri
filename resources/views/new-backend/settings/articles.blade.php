@extends('new-backend.layouts.app')

@section('title', 'จัดการบทความ — Duckriders')

@section('content')
  <div class="nb-page-head">
    <div>
      <h1 class="nb-page-title">จัดการบทความ & ข่าวสาร</h1>
      <p class="nb-page-sub">สร้าง แก้ไข และจัดการรูปปกบทความ (รองรับ Role 4 และ Role 8)</p>
    </div>
    <div class="nb-head-tools">
      <a href="{{ route('new-backend.settings') }}" class="nb-btn">กลับหน้าตั้งค่า</a>
      <a href="{{ route('new-backend.settings.articles.create') }}" class="nb-btn nb-btn-primary">+ เพิ่มบทความ</a>
    </div>
  </div>

  @include('new-backend.settings._alerts')

  <div class="nb-card" style="margin-bottom:16px;">
    <form method="GET" action="{{ route('new-backend.settings.articles') }}" class="nb-filter-row">
      <div class="nb-field" style="flex:1;min-width:220px;">
        <label for="search">ค้นหา</label>
        <input type="text" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="หัวข้อ หรือคำอธิบายบทความ">
      </div>
      <div class="nb-field">
        <label for="status">สถานะ</label>
        <select id="status" name="status">
          <option value="">ทั้งหมด</option>
          <option value="1" {{ (string) ($filters['status'] ?? '') === '1' ? 'selected' : '' }}>เผยแพร่</option>
          <option value="0" {{ in_array((string) ($filters['status'] ?? ''), ['0', '2'], true) ? 'selected' : '' }}>ซ่อน</option>
        </select>
      </div>
      <div style="display:flex;gap:8px;">
        <button type="submit" class="nb-btn nb-btn-forest">กรองข้อมูล</button>
        <a href="{{ route('new-backend.settings.articles') }}" class="nb-btn">ล้างค่า</a>
      </div>
    </form>
  </div>

  <div class="nb-card">
    <div class="nb-table-wrap">
      <table class="nb-table">
        <thead>
          <tr>
            <th>#</th>
            <th>รูปปก</th>
            <th>หัวข้อบทความ</th>
            <th>คำอธิบายย่อ</th>
            <th>สถานะ</th>
            <th>จัดการ</th>
          </tr>
        </thead>
        <tbody>
          @forelse($articles as $article)
            <tr>
              <td>{{ $article->id }}</td>
              <td>
                @if(!empty($article->img))
                  <img src="/backend/img/blogs/blog_{{ $article->id }}/{{ $article->img }}" alt="{{ $article->title }}" style="width:56px;height:40px;object-fit:cover;border-radius:8px;border:1px solid var(--border-subtle);">
                @else
                  <span class="nb-badge nb-badge-neutral">ไม่มีรูป</span>
                @endif
              </td>
              <td><strong>{{ $article->title }}</strong></td>
              <td style="max-width:300px;">{{ \Illuminate\Support\Str::limit($article->description, 80) }}</td>
              <td>
                <span class="nb-badge {{ $article->status == 1 ? 'nb-badge-ok' : 'nb-badge-neutral' }}">
                  {{ $article->status == 1 ? 'เผยแพร่' : 'ซ่อน' }}
                </span>
              </td>
              <td>
                <div style="display:flex;gap:6px;flex-wrap:wrap;">
                  <a href="{{ route('new-backend.settings.articles.edit', $article->id) }}" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;">แก้ไข</a>
                  <form method="POST" action="{{ route('new-backend.settings.articles.destroy', $article->id) }}" style="margin:0;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="nb-btn" style="height:30px;padding:0 12px;font-size:12px;color:#B91C1C;border-color:var(--status-danger);">ลบ</button>
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--ink-muted);">ยังไม่มีบทความ</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if(method_exists($articles, 'links'))
      <div class="nb-pagination-wrap">
        {{ $articles->links() }}
      </div>
    @endif
  </div>
@endsection
