@php
  $isPo = request()->is('backend/list_purchaseorder*', 'backend/purchaseorder_view*');
  $isQt = request()->is('backend/list_quotation*', 'backend/view_quatation*');
  $isSync = request()->is('backend/tracking-sync*');
@endphp

<div class="dr-subtabs">
  <a href="/backend/list_purchaseorder" class="dr-subtab {{ $isPo ? 'is-active' : '' }}">คำสั่งซื้อสินค้า (Purchase Orders)</a>
  <a href="/backend/list_quotation" class="dr-subtab {{ $isQt ? 'is-active' : '' }}">คำขอใบเสนอราคา (Quotations)</a>
  <a href="/backend/tracking-sync" class="dr-subtab {{ $isSync ? 'is-active' : '' }}">ซิงก์สถานะ /purchase_history</a>
</div>
