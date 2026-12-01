<style>
		.navbar-nav .active a{
			/* background-image: linear-gradient(195deg, var(--green) 0%, var(--green) 100%); */
			background-image: linear-gradient(25deg, var(--teal) 0%, var(--green) 95%);
    		box-shadow: 0 3px 3px 0 rgba(233, 30, 99, 0.15), 0 3px 1px -2px rgba(233, 30, 99, 0.2), 0 1px 5px 0 rgba(233, 30, 99, 0.15);
    		color: #fff !important;
		}

		.btn-primary, .btn.bg-gradient-primary {
    box-shadow: 0 3px 3px 0 rgba(233, 30, 99, 0.15), 0 3px 1px -2px rgba(233, 30, 99, 0.2), 0 1px 5px 0 rgba(233, 30, 99, 0.15);
}

.bg-gradient-primary {
	background-image: linear-gradient(195deg, var(--green) 0%, var(--success) 100%);
    /* background-image: linear-gradient(195deg, #EC407A 0%, #D81B60 100%); */
}
.btn-primary, .btn.bg-gradient-primary {
    color: #fff;
}
	</style>
	
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="/home"><img height="40px" src="/frontend/img/p12.png"></img></a>
	      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="Toggle navigation">
	        <span class="oi oi-menu"></span> Menu
	      </button>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item {{ ($detailPage['pageName'] == 'home') ? 'active' : '' }}"><a href="/home" class="nav-link">หน้าแรก</br>Home</a></li>
			  <li class="nav-item {{ ($detailPage['pageName'] == 'products') ? 'active' : '' }}"><a href="/products" class="nav-link">สินค้า</br>Products</a></li>
	          <!-- <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="dropdown04" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">สินค้า</br>Products</a>
              <div class="dropdown-menu" aria-labelledby="dropdown04">
              	<a class="dropdown-item" href="/products">ระบบอัตโนมัติ</br>Automation system</a>
                <a class="dropdown-item" href="/project">ระบบเครื่องจักร</br>Machine system</a>
                <a class="dropdown-item" href="/cart">เครื่องมือและอุปกรณ์ในโรงงาน</br>Maintenance tools</a>
                <a class="dropdown-item" href="/checkout">Sensor & Vision</a>
              </div>
            </li> -->
			  <li class="nav-item {{ ($detailPage['pageName'] == 'solutions') ? 'active' : '' }}"><a href="/solutions" class="nav-link">เครื่องจักร</br>Solutions</a></li>
	          <li class="nav-item {{ ($detailPage['pageName'] == 'service') ? 'active' : '' }}"><a href="/service" class="nav-link">บริการ</br>Service</a></li>
			  <li class="nav-item {{ ($detailPage['pageName'] == 'about') ? 'active' : '' }}"><a href="/about" class="nav-link">เกี่ยวกับเรา</br>About</a></li>
	          <li class="nav-item {{ ($detailPage['pageName'] == 'blogs' || $detailPage['pageName'] == 'blog') ? 'active' : '' }}"><a href="/blogs" class="nav-link">บทความ</br>Blog</a></li>
	          <li class="nav-item {{ ($detailPage['pageName'] == 'contact') ? 'active' : '' }}"><a href="/contact" class="nav-link">ติดต่อเรา</br>Contact</a></li>
	          <li class="nav-item cta cta-colored"><a href="/cart" class="nav-link py-3"><span class="icon-shopping_cart"></span>[<span class="cart-count-num">{{ $sizeOfCart }}</span>]</a></li>
		
			  @if(false == $isLogin)
			  <!-- <li class="nav-item my-auto ms-3 ms-lg-0 ml-2 ">
                  <a href="#" class="btn btn-sm  bg-gradient-primary  mb-0 me-1 mt-2 mt-md-0" data-toggle="modal" data-target="#loginModal">Sign In</a>
              </li> -->
			  @else
			  <li class="nav-item" style="    background: #fee3cd;"><a href="/profile" class="nav-link"><span class="icon icon-user"></span></br>Profile</a></li>
			  <!-- <li class="nav-item my-auto ms-3 ms-lg-0 ml-2">
                  <a href="/logout" class="btn btn-sm text-white bg-danger  mb-0 me-1 mt-2 mt-md-0" >Logout</a>
              </li> -->
			  @endif
	        </ul>
	      </div>
	    </div>
	  </nav>

	  