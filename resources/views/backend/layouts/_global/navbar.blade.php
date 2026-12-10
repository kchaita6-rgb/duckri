@php
  use App\Models\purchase_order;
  use App\Models\quatation;

  $neworder_amount = 0;
  $quatation_amount = 0;
  try {
      $neworder_amount = (int) purchase_order::where('status', 0)->count();
      $quatation_amount = (int) quatation::where('status', 0)->count();
  } catch (\Throwable $e) {
      // Safe fallback
  }

  $totalAlert = $neworder_amount + $quatation_amount;
  $staffName = Session::get('backend_username') ?: 'Admin';
  $staffType = (int) Session::get('backend_user_type');
  $staffRole = $staffType === 8 ? 'Programmer' : 'Master Admin';
  $staffInitial = mb_strtoupper(mb_substr((string) $staffName, 0, 2, 'UTF-8'), 'UTF-8');
@endphp

<header class="dr-topbar">
  <div class="dr-topbar-left">
    <button type="button" id="drMobileMenuBtn" class="dr-mobile-menu-btn" aria-label="เปิดเมนู">
      <span class="material-symbols-outlined">menu</span>
    </button>

    <div class="dr-global-search global-search-wrap">
      <span class="material-symbols-outlined dr-global-search-icon" aria-hidden="true">search</span>
      <input
        type="search"
        id="globalSearchInput"
        placeholder="ค้นหาโปรเจกต์, QT/PO, SKU, Tracking..."
        autocomplete="off"
      >
      <span class="dr-kbd-hint">Ctrl+K</span>
      <div id="globalSearchResults" class="dr-global-search-results global-search-results"></div>
    </div>
  </div>

  <div class="dr-topbar-right">
    <a href="/backend/ai-assistant" class="dr-icon-btn" title="ผู้ช่วย Typhoon AI &amp; Automation" aria-label="ผู้ช่วย Typhoon AI">
      <span class="material-symbols-outlined" style="color:var(--dr-emerald);">auto_awesome</span>
    </a>

    <a href="/backend/manual" class="dr-icon-btn" title="คู่มือการใช้งานระบบหลังบ้าน" aria-label="คู่มือการใช้งานระบบหลังบ้าน">
      <span class="material-symbols-outlined">help</span>
    </a>

    <div class="dropdown">
      <button type="button" class="dr-icon-btn" data-toggle="dropdown" aria-label="การแจ้งเตือน">
        <span class="material-symbols-outlined">notifications</span>
        @if($totalAlert > 0)
          <span class="dr-bell-dot"></span>
        @endif
      </button>
      <div class="dropdown-menu dropdown-menu-right" style="min-width:270px;border-radius:10px;border:1px solid var(--dr-border);padding:6px 0;">
        <div class="dropdown-header" style="font-weight:700;color:var(--dr-ink);font-size:12.5px;">
          การแจ้งเตือนระบบ ({{ $totalAlert }})
        </div>
        <div class="dropdown-divider"></div>
        @if($neworder_amount > 0)
          <a href="/backend/list_purchaseorder" class="dropdown-item" style="font-size:13px;">
            <span style="color:var(--dr-emerald);font-weight:700;">{{ $neworder_amount }}</span> คำสั่งซื้อใหม่รอตรวจสอบ
          </a>
        @endif
        @if($quatation_amount > 0)
          <a href="/backend/list_quotation" class="dropdown-item" style="font-size:13px;">
            <span style="color:var(--dr-orange);font-weight:700;">{{ $quatation_amount }}</span> คำขอใบเสนอราคารอตอบกลับ
          </a>
        @endif
        @if($totalAlert === 0)
          <span class="dropdown-item text-muted" style="font-size:12.5px;">ไม่มีรายการรอดำเนินการ</span>
        @endif
        <div class="dropdown-divider"></div>
        <a href="/backend/tracking-sync" class="dropdown-item" style="font-size:12.5px;color:var(--dr-emerald);font-weight:600;">
          ซิงก์สถานะ /purchase_history →
        </a>
      </div>
    </div>

    <a href="/backend/staff_profile" class="dr-user-chip" title="โปรไฟล์พนักงาน">
      <span class="dr-user-avatar" id="userInitial">{{ $staffInitial }}</span>
      <span class="dr-user-meta">
        <span id="userName">{{ $staffName }}</span>
        <span style="color:var(--dr-ink-muted);margin:0 3px;">•</span>
        <span id="userRole" style="color:var(--dr-emerald);">{{ $staffRole }}</span>
      </span>
    </a>

    <form action="{{ route('backend.logout', [], false) }}" method="POST" style="margin:0;">
      @csrf
      <button type="submit" class="dr-logout-btn">
        <span class="material-symbols-outlined" style="font-size:17px;">logout</span>
        <span>ออกจากระบบ</span>
      </button>
    </form>
  </div>
</header>
