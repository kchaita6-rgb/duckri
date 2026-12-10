@php
  use App\Models\purchase_order;
  use App\Models\quatation;
  use Illuminate\Support\Facades\DB;
  use Illuminate\Support\Facades\Schema;

  $neworder_amount = 0;
  $quatation_amount = 0;
  $lowStockCount = 0;

  try {
      $neworder_amount = (int) purchase_order::where('status', 0)->count();
      $quatation_amount = (int) quatation::where('status', 0)->count();
      if (Schema::hasTable('drd_stock_items')) {
          $lowStockCount = (int) DB::table('drd_stock_items')
              ->where('isActive', 1)
              ->whereColumn('quantityOnHand', '<=', 'minimumStock')
              ->count();
      } elseif (Schema::hasTable('inventory_stocks')) {
          $lowStockCount = (int) DB::table('inventory_stocks')
              ->whereColumn('current_qty', '<=', 'min_qty')
              ->count();
      }
  } catch (\Throwable $e) {
      // Safe fallback in environments before migrations
  }

  $pendingSalesBadge = $neworder_amount + $quatation_amount;
  $reqPath = request()->path();
  $reqView = (string) request()->query('view', '');
  $isDrdPage = request()->is('backend/dashboard');

  $isNavDashboard = $isDrdPage && ($reqView === '' || $reqView === 'dashboard');
  $isNavProjects = $isDrdPage && in_array($reqView, ['projects', 'tasks', 'kpi'], true);
  $isNavStock = $isDrdPage && $reqView === 'stock';
  $isNavOrders = request()->is('backend/list_purchaseorder*', 'backend/purchaseorder_view*', 'backend/list_quotation*', 'backend/view_quatation*', 'backend/tracking-sync*') || ($isDrdPage && $reqView === 'sales');
  $isNavProducts = request()->is('backend/listproduct*', 'backend/newproduct*', 'backend/viewproduct*', 'backend/editproduct*', 'backend/add_img*product*', 'backend/listmachine*', 'backend/newmachine*', 'backend/viewmachine*', 'backend/editmachine*', 'backend/add_img_machine*', 'backend/manage_*', 'backend/edit_*_product*');
  $isNavMembers = request()->is('backend/member*');
  $isNavContent = request()->is('backend/list_article*', 'backend/add_article*', 'backend/edit_article*', 'backend/add_img_article*', 'backend/contacts*', 'backend/link_program*', 'backend/add_link_program*', 'backend/edit_link_program*', 'backend/mail*');
  $isNavSettings = request()->is('backend/audit-logs*', 'backend/staff_profile*') || ($isDrdPage && $reqView === 'admin');
  $isNavManual = request()->is('backend/manual*');
  $isNavSandbox = request()->is('backend/sandbox-guide*');
  $isNavAi = request()->is('backend/ai-assistant*');
@endphp

<div id="drSidebarBackdrop" class="dr-sidebar-backdrop"></div>

<aside id="drSidebar" class="dr-sidebar" aria-label="DuckRiders Navigation">
  <a href="/backend/dashboard" class="dr-brand">
    <div class="dr-brand-mark">DRD</div>
    <div>
      <div class="dr-brand-title">DuckRiders</div>
      <div class="dr-brand-sub">Industrial Console</div>
    </div>
  </a>

  <div class="dr-nav-scroll" id="drSidebarNav">
    <div class="dr-nav-group-label">Operations</div>
    <div class="dr-nav-list">
      <a href="/backend/dashboard" data-drd-view="dashboard" class="dr-nav-link {{ $isNavDashboard ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">dashboard</span>
          <span>ภาพรวม</span>
        </span>
      </a>
      <a href="/backend/dashboard?view=projects" data-drd-view="projects" class="dr-nav-link {{ $isNavProjects ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">engineering</span>
          <span>โปรเจกต์ &amp; งานวิศวกรรม</span>
        </span>
      </a>
      <a href="/backend/dashboard?view=stock" data-drd-view="stock" class="dr-nav-link {{ $isNavStock ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">inventory_2</span>
          <span>สต๊อก &amp; อะไหล่</span>
        </span>
        @if($lowStockCount > 0)
          <span class="dr-nav-badge is-soft" id="drSidebarLowStockBadge">{{ $lowStockCount }}</span>
        @endif
      </a>
    </div>

    <div class="dr-nav-group-label">E-Commerce</div>
    <div class="dr-nav-list">
      <a href="/backend/list_purchaseorder" class="dr-nav-link {{ $isNavOrders ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">receipt_long</span>
          <span>คำสั่งซื้อ &amp; ใบเสนอราคา</span>
        </span>
        @if($pendingSalesBadge > 0)
          <span class="dr-nav-badge" id="drSidebarSalesBadge">{{ $pendingSalesBadge }}</span>
        @endif
      </a>
      <a href="/backend/listproduct" class="dr-nav-link {{ $isNavProducts ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">precision_manufacturing</span>
          <span>สินค้า &amp; เครื่องจักร</span>
        </span>
      </a>
      <a href="/backend/member" class="dr-nav-link {{ $isNavMembers ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">group</span>
          <span>สมาชิก</span>
        </span>
      </a>
    </div>

    <div class="dr-nav-group-label">System</div>
    <div class="dr-nav-list">
      <a href="/backend/list_article" class="dr-nav-link {{ $isNavContent ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">article</span>
          <span>บทความ &amp; คอนแทค</span>
        </span>
      </a>
      <a href="/backend/audit-logs" class="dr-nav-link {{ $isNavSettings ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">settings</span>
          <span>ตั้งค่าระบบ</span>
        </span>
      </a>
      <a href="/backend/manual" class="dr-nav-link {{ $isNavManual ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">menu_book</span>
          <span>คู่มือการใช้งานระบบ</span>
        </span>
      </a>
      <a href="/backend/sandbox-guide" class="dr-nav-link {{ $isNavSandbox ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">school</span>
          <span>จำลองการใช้งาน (Sandbox)</span>
        </span>
      </a>
      <a href="/backend/ai-assistant" class="dr-nav-link {{ $isNavAi ? 'is-active' : '' }}">
        <span class="dr-nav-link-main">
          <span class="material-symbols-outlined">auto_awesome</span>
          <span>ผู้ช่วย Typhoon AI</span>
        </span>
      </a>
    </div>
  </div>

  <div class="dr-sidebar-footer">
    <span class="dr-sync-pill">
      <span class="dr-sync-dot" aria-hidden="true"></span>
      <span>ERP Sync Online</span>
    </span>
    <span class="font-mono-code">v4.2</span>
  </div>
</aside>
