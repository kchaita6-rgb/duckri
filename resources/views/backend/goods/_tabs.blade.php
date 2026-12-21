{{--
  ไฟล์: resources/views/backend/goods/_tabs.blade.php
  หน้าที่: Partial หัวข้อหน้าและแถบแท็บย่อยของหมวดจัดการสินค้า เครื่องจักร ประเภท หมวดหมู่ และแบรนด์
  ปุ่มลัดด้านขวา: เพิ่มเครื่องจักร/โซลูชัน (/backend/newmachine), เพิ่มสินค้าใหม่ (/backend/newproduct)
--}}
@php
  $isProd = request()->is('backend/listproduct*', 'backend/newproduct*', 'backend/editproduct*', 'backend/viewproduct*', 'backend/add_img*product*');
  $isMach = request()->is('backend/listmachine*', 'backend/newmachine*', 'backend/editmachine*', 'backend/viewmachine*', 'backend/add_img_machine*');
  $isType = request()->is('backend/manage_type_product*', 'backend/edit_type_product*');
  $isCat = request()->is('backend/manage_category_product*', 'backend/edit_category_product*');
  $isBrand = request()->is('backend/manage_brand_product*', 'backend/edit_brand_product*');
@endphp

<div class="dr-page-head">
  <div>
    <h1 class="dr-page-title">จัดการสินค้า เครื่องจักร และหมวดหมู่</h1>
    <p class="dr-page-sub">บริหารรายการสินค้าอุตสาหกรรม เครื่องจักร/โซลูชัน และโครงสร้างหมวดหมู่หน้าเว็บไซต์</p>
  </div>
  <div class="dr-head-actions">
    <a href="/backend/newmachine" class="dr-btn">
      <span class="material-symbols-outlined" style="font-size:17px;">add</span>
      <span>เพิ่มเครื่องจักร/โซลูชัน</span>
    </a>
    <a href="/backend/newproduct" class="dr-btn dr-btn-primary">
      <span class="material-symbols-outlined" style="font-size:17px;">add</span>
      <span>เพิ่มสินค้าใหม่</span>
    </a>
  </div>
</div>

<div class="dr-subtabs">
  <a href="/backend/listproduct" class="dr-subtab {{ $isProd ? 'is-active' : '' }}">สินค้าพร้อมส่ง</a>
  <a href="/backend/listmachine" class="dr-subtab {{ $isMach ? 'is-active' : '' }}">เครื่องจักร &amp; โซลูชัน</a>
  <a href="/backend/manage_type_product" class="dr-subtab {{ $isType ? 'is-active' : '' }}">ประเภทสินค้า</a>
  <a href="/backend/manage_category_product" class="dr-subtab {{ $isCat ? 'is-active' : '' }}">หมวดหมู่</a>
  <a href="/backend/manage_brand_product" class="dr-subtab {{ $isBrand ? 'is-active' : '' }}">แบรนด์</a>
</div>
