<?php 
use App\Models\purchase_order;
use App\Models\quatation;

$neworder_amount = purchase_order::where('status',0)->count();
$quatation_amount = quatation::where('status',0)->count();
?>


<!-- Navbar -->
<nav class="main-header navbar navbar-expand navbar-white navbar-light">
  <!-- Left navbar links -->
  <ul class="navbar-nav">
    <li class="nav-item">
      <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="javascript:void(0)" class="nav-link">สวัสดีคุณ {{ Session::get('backend_username') }}</a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
      <a href="/backend/staff_profile" class="nav-link">profile</a>
    </li>
  </ul>

  <!-- Right navbar links -->
  <ul class="navbar-nav ml-auto">
    <!-- Navbar Search -->
    <li class="nav-item">
      {{-- <a class="nav-link" data-widget="navbar-search" href="#" role="button">
        <i class="fas fa-search"></i>
      </a>
      <div class="navbar-search-block">
        <form class="form-inline">
          <div class="input-group input-group-sm">
            <input class="form-control form-control-navbar" type="search" placeholder="Search" aria-label="Search">
            <div class="input-group-append">
              <button class="btn btn-navbar" type="submit">
                <i class="fas fa-search"></i>
              </button>
              <button class="btn btn-navbar" type="button" data-widget="navbar-search">
                <i class="fas fa-times"></i>
              </button>
            </div>
          </div>
        </form>
      </div> --}}
    </li>
    <!-- Notifications Dropdown Menu -->
    <li class="nav-item dropdown">
      <a class="nav-link" data-toggle="dropdown" href="#">
        <i class="far fa-bell"></i>
        @if(($neworder_amount + $quatation_amount) != 0)
        <span class="badge badge-danger navbar-badge">{{ $neworder_amount + $quatation_amount }}</span>
        @endif
      </a>
      <div class="dropdown-menu dropdown-menu-lg dropdown-menu-right">
        <span class="dropdown-item dropdown-header">{{ $neworder_amount + $quatation_amount }} Notifications</span>
        <div class="dropdown-divider"></div>
        @if(($neworder_amount) != 0)
        <a href="/backend/list_purchaseorder" class="dropdown-item">
          <i class="fa-solid fa-bag-shopping"></i> คุณมี {{ $neworder_amount }} ออเดอร์ใหม่
          <span class="float-right text-muted text-sm"></span>
        </a>
        @endif
        @if(($quatation_amount) != 0)
        <a href="/backend/list_quotation" class="dropdown-item">
          <i class="fa-solid fa-scroll"></i> คุณมี {{ $quatation_amount }} คำขอใบเสนอราคา
          <span class="float-right text-muted text-sm"></span>
        </a>
        <div class="dropdown-divider"></div>
        @endif
      </div>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-widget="fullscreen" href="#" role="button">
        <i class="fas fa-expand-arrows-alt"></i>
      </a>
    </li>
    <li class="nav-item">
      <a class="nav-link" data-widget="control-sidebar" data-slide="true" href="#" role="button">
        <i class="fas fa-th-large"></i>
      </a>
    </li>
    <li class="nav-item">
      <form action="{{ route('backend.logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="nav-link btn btn-link" style="color: inherit;">
          Logout
        </button>
      </form>
    </li>
  </ul>
</nav>
<!-- /.navbar -->