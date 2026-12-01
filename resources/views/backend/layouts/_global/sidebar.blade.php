<?php 
use App\Models\purchase_order;
use App\Models\quatation;

$neworder_amount = purchase_order::where('status',0)->count();
$quatation_amount = quatation::where('status',0)->count();
?>

<!-- Main Sidebar Container -->
<aside class="main-sidebar sidebar-dark-primary elevation-4">
  <!-- Brand Logo -->
  <a href="/backend/dashboard" class="brand-link">
    <img src="/backend/img/logo_circuit.jpg" alt="AdminLTE Logo" class="brand-image img-circle elevation-3" style="opacity: .8">
    <span class="brand-text font-weight-light">Duckriders</span>
  </a>

  <!-- Sidebar -->
  <div class="sidebar">
    <!-- Sidebar user panel (optional) -->
    {{-- <div class="user-panel mt-3 pb-3 mb-3 d-flex">
      <div class="image">
        <img src="/backend/dist/img/user2-160x160.jpg" class="img-circle elevation-2" alt="User Image">
      </div>
      <div class="info">
        <a href="#" class="d-block">สวัสดีคุณ {{ Session::get('backend_username') }} </a>
      </div>
    </div> --}}

    <!-- Sidebar Menu -->
    <nav class="mt-2">
      <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
        <!-- Add icons to the links using the .nav-icon class
              with font-awesome or any other icon font library -->
        <li class="nav-item">
          <a href="/backend/dashboard" class="nav-link 
          <?php if(strpos($_SERVER['REQUEST_URI'], "dashboard")) { echo "active";} ?>">
            <i class="nav-icon fas fa-tachometer-alt"></i>
            <p>
              Dashboard
            </p>
          </a>
        </li>
        <!-- สมาชิก -->
        <li class="nav-item 
            <?php if(strpos($_SERVER['REQUEST_URI'], "member")) 
            { echo "menu-open";} ?>
            ">
          <a href="#" class="nav-link 
          <?php if(strpos($_SERVER['REQUEST_URI'], "member")) { echo "active";} ?>">
            
            <i class="fa-solid fa-user icon-sidebar"></i>
            <p>
              สมาชิก
              <i class="fas fa-angle-left right"></i>
              <span class="badge badge-info right"></span>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="/backend/member" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "member")) { echo "active";} ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>รายการสมาชิก</p>
              </a>
            </li>            
          </ul>          
        </li>  
        <!-- Product -->
        <li class="nav-item 
          <?php if(strpos($_SERVER['REQUEST_URI'], "product")
            || strpos($_SERVER['REQUEST_URI'], "machine")
            ) 
            { echo "menu-open";} ?>
          ">
          <a href="#" class="nav-link 
          <?php if(strpos($_SERVER['REQUEST_URI'], "product")
          || strpos($_SERVER['REQUEST_URI'], "machine")
          || strpos($_SERVER['REQUEST_URI'], "newproduct")
          || strpos($_SERVER['REQUEST_URI'], "newmachine")
          ) 
          { echo "active";} ?>">
            <i class="fa-solid fa-boxes-stacked icon-sidebar"></i>
            <p>
              Product
              <i class="fas fa-angle-left right"></i>              
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="/backend/listproduct" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "listproduct")) { echo "active";} ?>"">                
                <i class="fa-brands fa-shopify nav-icon"></i>
                <p>รายการสินค้าทั้งหมด</p>
              </a>
            </li>  
            <li class="nav-item">
              <a href="/backend/listmachine" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "listmachine")) { echo "active";} ?>"">      
                <i class="fa-solid fa-people-arrows nav-icon"></i>
                <p>รายการเครื่องจักรทั้งหมด</p>
              </a>
            </li>
            <li class="nav-item">
              <a href="/backend/newproduct" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "newproduct")) { echo "active";} ?>"">                
                <i class="fa-solid fa-plus nav-icon"></i>
                <p>เพิ่มสินค้าใหม่</p>
              </a>
            </li>   
            <li class="nav-item">
              <a href="/backend/newmachine" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "newmachine")) { echo "active";} ?>"">
                <i class="fa-solid fa-plus nav-icon"></i>
                <p>เพิ่มเครื่องจักรใหม่</p>
              </a>
            </li>          
          </ul>          
        </li>  
        <!-- ยอดสั่งซื้อ -->
        <li class="nav-item 
          <?php if(strpos($_SERVER['REQUEST_URI'], "list_order")
            || strpos($_SERVER['REQUEST_URI'], "list_quotation")
            ) 
            { echo "menu-open";} ?>">
          <a href="#" class="nav-link 
          <?php if(strpos($_SERVER['REQUEST_URI'], "list_purchaseorder")
          || strpos($_SERVER['REQUEST_URI'], "list_quotation")
          ) 
          { echo "active";} ?>
          ">
            <i class="nav-icon fas fa-copy"></i>
            <p>
              ยอดสั่งซื้อ
              <i class="fas fa-angle-left right"></i>
              @if(($neworder_amount + $quatation_amount) != 0)
              <span class="badge badge-danger right">{{ $neworder_amount + $quatation_amount }}</span>
              @endif
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="/backend/list_purchaseorder" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "list_purchaseorder")) { echo "active";} ?>
              ">
                <i class="far fa-circle nav-icon"></i>
                <p>รายการสั่งซื้อสินค้า</p>
                @if($neworder_amount != 0)
                <span class="badge badge-danger right">{{ $neworder_amount }}</span>
                @endif
              </a>
            </li>     
            <li class="nav-item">
              <a href="/backend/list_quotation" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "list_quotation")) { echo "active";} ?>
              ">
                <i class="far fa-circle nav-icon"></i>
                <p>ขอใบเสนอราคา</p>
                @if($quatation_amount != 0)
                <span class="badge badge-danger right">{{ $quatation_amount }}</span>
                @endif
              </a>
            </li>        
          </ul>          
        </li> 
        <!-- ตั้งค่าระบบ -->
        <li class="nav-item 
          <?php if(strpos($_SERVER['REQUEST_URI'], "link_program")
          || strpos($_SERVER['REQUEST_URI'], "list_article")
          || strpos($_SERVER['REQUEST_URI'], "mail")
          ) 
          { echo "menu-open";} ?>
          ">
          <a href="#" class="nav-link 
          <?php if(strpos($_SERVER['REQUEST_URI'], "link_program")
          || strpos($_SERVER['REQUEST_URI'], "article_manage")
          || strpos($_SERVER['REQUEST_URI'], "mail")
          ) 
          { echo "active";} ?>
          ">
            <i class="fa-solid fa-gear icon-sidebar"></i>
            <p>
              ตั้งค่าระบบ
              <i class="fas fa-angle-left right"></i>
              <span class="badge badge-info right"></span>
            </p>
          </a>
          <ul class="nav nav-treeview">
            <li class="nav-item">
              <a href="/backend/link_program" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "link_program")) { echo "active";} ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>จัดการลิ้งโปรแกรม</p>
              </a>
            </li>     
            <li class="nav-item">
              <a href="/backend/list_article" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "list_article")) { echo "active";} ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>จัดการบทความ</p>
              </a>
            </li>   
            <li class="nav-item">
              <a href="/backend/mail" class="nav-link 
              <?php if(strpos($_SERVER['REQUEST_URI'], "mail")) { echo "active";} ?>">
                <i class="far fa-circle nav-icon"></i>
                <p>E-mail</p>
              </a>
            </li>        
          </ul>          
        </li>                       
      </ul>
    </nav>
    <!-- /.sidebar-menu -->
  </div>
  <!-- /.sidebar -->
</aside>
<style>
  .icon-sidebar {
    margin-left: 0.05rem;
    margin-right: 0.2rem;
    width: 1.6rem;
    text-align: center;
  }
</style>