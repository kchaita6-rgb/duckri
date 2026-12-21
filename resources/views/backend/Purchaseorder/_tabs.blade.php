{{--
  ไฟล์: resources/views/backend/purchaseorder/_tabs.blade.php
  หน้าที่: Partial แถบแท็บย่อยของหมวดคำสั่งซื้อ ใบเสนอราคา และซิงก์สถานะ /purchase_history พร้อม Badge นับรายการค้าง
  การคำนวณ Badge: นับจากตาราง purchase_order (status=0 และรายการรอเลขพัสดุ status 1,2) และ quatation (status=0)
--}}
@php
  use App\Models\purchase_order;
  use App\Models\quatation;
  use Illuminate\Support\Facades\Schema;

  $isPo = request()->is('backend/list_purchaseorder*', 'backend/purchaseorder_view*');
  $isQt = request()->is('backend/list_quotation*', 'backend/view_quatation*');
  $isSync = request()->is('backend/tracking-sync*');

  $newPoCount = 0;
  $newQtCount = 0;
  $newSyncCount = 0;

  try {
      if (Schema::hasTable('purchase_order')) {
          $newPoCount = (int) purchase_order::where('status', 0)->count();
          if (Schema::hasColumn('purchase_order', 'tracking_number')) {
              $newSyncCount = (int) purchase_order::whereIn('status', [1, 2])
                  ->where(function ($q) {
                      $q->whereNull('tracking_number')->orWhere('tracking_number', '');
                  })
                  ->count();
          }
      }
      if (Schema::hasTable('quatation')) {
          $newQtCount = (int) quatation::where('status', 0)->count();
      }
  } catch (\Throwable $e) {
      // Safe fallback in environments before migrations
  }
@endphp

<div class="dr-subtabs">
  <a href="/backend/list_purchaseorder" class="dr-subtab {{ $isPo ? 'is-active' : '' }}">
    <span>คำสั่งซื้อสินค้า (Purchase Orders)</span>
    @if($newPoCount > 0)
      <span class="dr-subtab-badge" id="drSubtabPoBadge" aria-label="รายการใหม่ {{ $newPoCount }}">{{ $newPoCount }}</span>
    @endif
  </a>
  <a href="/backend/list_quotation" class="dr-subtab {{ $isQt ? 'is-active' : '' }}">
    <span>คำขอใบเสนอราคา (Quotations)</span>
    @if($newQtCount > 0)
      <span class="dr-subtab-badge" id="drSubtabQtBadge" aria-label="รายการใหม่ {{ $newQtCount }}">{{ $newQtCount }}</span>
    @endif
  </a>
  <a href="/backend/tracking-sync" class="dr-subtab {{ $isSync ? 'is-active' : '' }}">
    <span>ซิงก์สถานะ /purchase_history</span>
    @if($newSyncCount > 0)
      <span class="dr-subtab-badge" id="drSubtabSyncBadge" aria-label="รายการรอซิงก์ {{ $newSyncCount }}">{{ $newSyncCount }}</span>
    @endif
  </a>
</div>
