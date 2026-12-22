{{--
  ไฟล์: resources/views/backend/layouts/_global/sidebar.blade.php
  หน้าที่: Partial เมนูด้านซ้าย (Sidebar) ของระบบหลังบ้าน แบ่งเป็น 3 กลุ่ม: Operations, E-Commerce, System
  สิทธิ์การเข้าถึง: ตรวจสอบทุกเมนูผ่าน BackendRole::canAccess() ตามบทบาทใน Session
  ตัวเลขแจ้งเตือน (Badge): นับสต๊อกต่ำจาก drd_stock_items/inventory_stocks และคำสั่งซื้อ+ใบเสนอราคารอตรวจสอบ
--}}
@php
  use App\Models\purchase_order;
  use App\Models\quatation;
  use App\Support\BackendRole;
  use Illuminate\Support\Facades\DB;
  use Illuminate\Support\Facades\Schema;

  $currentRole = BackendRole::currentFromSession();
  $canDashboard = BackendRole::canAccess($currentRole, 'dashboard');
  $canProjects = BackendRole::canAccess($currentRole, 'projects');
  $canTasks = BackendRole::canAccess($currentRole, 'tasks');
  $canDocuments = BackendRole::canAccess($currentRole, 'documents');
  $canStock = BackendRole::canAccess($currentRole, 'stock');
  $canOrders = BackendRole::canAccess($currentRole, 'orders');
  $canProducts = BackendRole::canAccess($currentRole, 'products');
  $canMembers = BackendRole::canAccess($currentRole, 'members');
  $canGifts = BackendRole::canAccess($currentRole, 'gifts');
  $canContent = BackendRole::canAccess($currentRole, 'content');
  $canStaff = BackendRole::canAccess($currentRole, 'staff');
  $canAudit = BackendRole::canAccess($currentRole, 'audit');
  $canManual = BackendRole::canAccess($currentRole, 'manual');
  $canSandbox = BackendRole::canAccess($currentRole, 'sandbox');
  $canAi = BackendRole::canAccess($currentRole, 'ai');
  $canProfile = BackendRole::canAccess($currentRole, 'profile');

  $neworder_amount = 0;
  $quatation_amount = 0;
  $lowStockCount = 0;

  try {
      if ($canOrders) {
          $neworder_amount = (int) purchase_order::where('status', 0)->count();
          $quatation_amount = (int) quatation::where('status', 0)->count();
      }
      if ($canStock) {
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
      }
  } catch (\Throwable $e) {
      // Safe fallback in environments before migrations
  }

  $pendingSalesBadge = $neworder_amount + $quatation_amount;
  $reqView = (string) request()->query('view', '');
  $isDrdPage = request()->is('backend/dashboard');

  $isNavDashboard = $isDrdPage && ($reqView === '' || $reqView === 'dashboard');
  $isNavProjects = $isDrdPage && in_array($reqView, ['projects', 'schedule', 'serials', 'tasks', 'kpi'], true);
  $isNavDocuments = $isDrdPage && $reqView === 'documents';
  $isNavStock = $isDrdPage && $reqView === 'stock';
  $isNavOrders = request()->is('backend/list_purchaseorder*', 'backend/purchaseorder_view*', 'backend/list_quotation*', 'backend/view_quatation*', 'backend/tracking-sync*') || ($isDrdPage && $reqView === 'sales');
  $isNavProducts = request()->is('backend/listproduct*', 'backend/newproduct*', 'backend/viewproduct*', 'backend/editproduct*', 'backend/add_img*product*', 'backend/listmachine*', 'backend/newmachine*', 'backend/viewmachine*', 'backend/editmachine*', 'backend/add_img_machine*', 'backend/manage_*', 'backend/edit_*_product*');
  $isNavMembers = request()->is('backend/member*');
  $isNavGameGifts = request()->is('backend/game-gifts*');
  $isNavContent = request()->is('backend/list_article*', 'backend/add_article*', 'backend/edit_article*', 'backend/add_img_article*', 'backend/contacts*', 'backend/link_program*', 'backend/add_link_program*', 'backend/edit_link_program*', 'backend/mail*');
  $isNavStaff = request()->is('backend/staff') || request()->is('backend/staff/*');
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
    {{-- กลุ่มเมนู Operations: ภาพรวม, โปรเจกต์/งานวิศวกรรม และสต๊อกอะไหล่ --}}
    <div class="dr-nav-group-label">Operations</div>
    <div class="dr-nav-list">
      @if($canDashboard)
        <a href="/backend/dashboard" data-drd-view="dashboard" class="dr-nav-link {{ $isNavDashboard ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">dashboard</span>
            <span>ภาพรวม</span>
          </span>
        </a>
      @endif
      @if($canProjects)
        <a href="/backend/dashboard?view=projects" data-drd-view="projects" class="dr-nav-link {{ $isNavProjects ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">engineering</span>
            <span>โปรเจกต์ &amp; งานวิศวกรรม</span>
          </span>
        </a>
      @elseif($canTasks)
        <a href="/backend/dashboard?view=tasks" data-drd-view="tasks" class="dr-nav-link {{ $isNavProjects ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">task_alt</span>
            <span>งานที่รับผิดชอบ</span>
          </span>
        </a>
      @endif
      @if($canStock)
        <a href="/backend/dashboard?view=stock" data-drd-view="stock" class="dr-nav-link {{ $isNavStock ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">inventory_2</span>
            <span>สต๊อก &amp; อะไหล่</span>
          </span>
          @if($lowStockCount > 0)
            <span class="dr-nav-badge is-soft" id="drSidebarLowStockBadge">{{ $lowStockCount }}</span>
          @endif
        </a>
      @endif
      @if($canDocuments)
        <a href="/backend/dashboard?view=documents" data-drd-view="documents" class="dr-nav-link {{ $isNavDocuments ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">print</span>
            <span>เอกสาร &amp; ป้ายพิมพ์</span>
          </span>
        </a>
      @endif
    </div>

    {{-- กลุ่มเมนู E-Commerce: คำสั่งซื้อ/ใบเสนอราคา, สินค้า/เครื่องจักร, สมาชิก และของแถมเกม FujiMAC --}}
    @if($canOrders || $canProducts || $canMembers || $canGifts)
      <div class="dr-nav-group-label">E-Commerce</div>
      <div class="dr-nav-list">
        @if($canOrders)
          <a href="/backend/list_purchaseorder" class="dr-nav-link {{ $isNavOrders ? 'is-active' : '' }}">
            <span class="dr-nav-link-main">
              <span class="material-symbols-outlined">receipt_long</span>
              <span>คำสั่งซื้อ &amp; ใบเสนอราคา</span>
            </span>
            @if($pendingSalesBadge > 0)
              <span class="dr-nav-badge" id="drSidebarSalesBadge">{{ $pendingSalesBadge }}</span>
            @endif
          </a>
        @endif
        @if($canProducts)
          <a href="/backend/listproduct" class="dr-nav-link {{ $isNavProducts ? 'is-active' : '' }}">
            <span class="dr-nav-link-main">
              <span class="material-symbols-outlined">precision_manufacturing</span>
              <span>สินค้า &amp; เครื่องจักร</span>
            </span>
          </a>
        @endif
        @if($canMembers)
          <a href="/backend/member" class="dr-nav-link {{ $isNavMembers ? 'is-active' : '' }}">
            <span class="dr-nav-link-main">
              <span class="material-symbols-outlined">group</span>
              <span>สมาชิก</span>
            </span>
          </a>
        @endif
        @if($canGifts)
          <a href="/backend/game-gifts" class="dr-nav-link {{ $isNavGameGifts ? 'is-active' : '' }}">
            <span class="dr-nav-link-main">
              <span class="material-symbols-outlined">redeem</span>
              <span>ของแถมเกม FujiMAC</span>
            </span>
          </a>
        @endif
      </div>
    @endif

    {{-- กลุ่มเมนู System: บทความ/คอนแทค, ผู้ใช้งานหลังบ้าน, ตั้งค่า/โปรไฟล์, คู่มือ, Sandbox และ Typhoon AI --}}
    <div class="dr-nav-group-label">System</div>
    <div class="dr-nav-list">
      @if($canContent)
        <a href="/backend/list_article" class="dr-nav-link {{ $isNavContent ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">article</span>
            <span>บทความ &amp; คอนแทค</span>
          </span>
        </a>
      @endif
      @if($canStaff)
        <a href="/backend/staff" class="dr-nav-link {{ $isNavStaff ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">manage_accounts</span>
            <span>ผู้ใช้งานหลังบ้าน</span>
          </span>
        </a>
      @endif
      @if($canAudit)
        <a href="/backend/audit-logs" class="dr-nav-link {{ $isNavSettings ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">settings</span>
            <span>ตั้งค่าระบบ</span>
          </span>
        </a>
      @elseif($canProfile)
        <a href="/backend/staff_profile" class="dr-nav-link {{ request()->is('backend/staff_profile*') ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">account_circle</span>
            <span>โปรไฟล์ &amp; รหัสผ่าน</span>
          </span>
        </a>
      @endif
      @if($canManual)
        <a href="/backend/manual" class="dr-nav-link {{ $isNavManual ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">menu_book</span>
            <span>คู่มือการใช้งานระบบ</span>
          </span>
        </a>
      @endif
      @if($canSandbox)
        <a href="/backend/sandbox-guide" class="dr-nav-link {{ $isNavSandbox ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">school</span>
            <span>จำลองการใช้งาน (Sandbox)</span>
          </span>
        </a>
      @endif
      @if($canAi)
        <a href="/backend/ai-assistant" class="dr-nav-link {{ $isNavAi ? 'is-active' : '' }}">
          <span class="dr-nav-link-main">
            <span class="material-symbols-outlined">auto_awesome</span>
            <span>ผู้ช่วย Typhoon AI</span>
          </span>
        </a>
      @endif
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
