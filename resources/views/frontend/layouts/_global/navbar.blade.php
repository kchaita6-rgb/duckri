{{-- แถบเมนูนำทางหลัก (Main Navbar) — โลโก้ เมนูหน้าเว็บ ตะกร้าสินค้า และปุ่มลัดบนมือถือ (ขอใบเสนอราคา / ตะกร้า / เปิดเมนู) --}}
<style>
		.navbar-nav .active a{
			background-image: linear-gradient(25deg, var(--teal) 0%, var(--dr-primary, #0d9444) 95%);
    		box-shadow: 0 3px 8px 0 rgba(13, 148, 68, 0.22), 0 2px 4px -1px rgba(13, 148, 68, 0.16);
    		color: #fff !important;
		}

		.btn-primary, .btn.bg-gradient-primary {
    box-shadow: 0 3px 8px 0 rgba(13, 148, 68, 0.22), 0 2px 4px -1px rgba(13, 148, 68, 0.16);
}

.bg-gradient-primary {
	background-image: linear-gradient(195deg, var(--dr-primary, #0d9444) 0%, var(--success) 100%);
}
.btn-primary, .btn.bg-gradient-primary {
    color: #fff;
}
.dr-mobile-nav-actions {
    display: inline-flex;
    align-items: center;
    gap: 8px;
}
.dr-mobile-cart-pill {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    background-color: var(--dr-accent, #f97316);
    color: #fff !important;
    padding: 8px 12px;
    border-radius: 999px;
    font-size: 0.85rem;
    font-weight: 600;
    min-height: 40px;
    text-decoration: none !important;
}
.dr-mobile-quote-pill {
    display: inline-flex;
    align-items: center;
    background-color: var(--dr-primary, #0d9444);
    color: #fff !important;
    padding: 8px 12px;
    border-radius: 999px;
    font-size: 0.82rem;
    font-weight: 600;
    min-height: 40px;
    text-decoration: none !important;
    white-space: nowrap;
}
	</style>
	
<nav class="navbar navbar-expand-lg navbar-dark ftco_navbar bg-dark ftco-navbar-light" id="ftco-navbar">
	    <div class="container">
	      <a class="navbar-brand" href="/"><img height="40" src="/frontend/img/p12.png" alt="Duck Riders"></a>
	      <div class="dr-mobile-nav-actions d-lg-none ml-auto">
	        <a href="/request-quote" class="dr-mobile-quote-pill">{{ __('frontend.nav.quote_pill') }}</a>
	        <a href="/cart" class="dr-mobile-cart-pill" aria-label="{{ __('frontend.nav.cart_aria') }}"><span class="icon-shopping_cart"></span>[<span class="cart-count-num">{{ $sizeOfCart }}</span>]</a>
	        <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#ftco-nav" aria-controls="ftco-nav" aria-expanded="false" aria-label="{{ __('frontend.nav.toggle_aria') }}">
	          <span class="oi oi-menu"></span> {{ __('frontend.nav.menu') }}
	        </button>
	      </div>

	      <div class="collapse navbar-collapse" id="ftco-nav">
	        <ul class="navbar-nav ml-auto">
	          <li class="nav-item {{ ($detailPage['pageName'] == 'home') ? 'active' : '' }}"><a href="/" class="nav-link py-3">{{ __('frontend.nav.home') }}</a></li>
			  <li class="nav-item {{ ($detailPage['pageName'] == 'products') ? 'active' : '' }}"><a href="/products" class="nav-link py-3">{{ __('frontend.nav.products') }}</a></li>
			  <li class="nav-item {{ ($detailPage['pageName'] == 'solutions') ? 'active' : '' }}"><a href="/solutions" class="nav-link py-3">{{ __('frontend.nav.solutions') }}</a></li>
	          <li class="nav-item {{ ($detailPage['pageName'] == 'service') ? 'active' : '' }}"><a href="/service" class="nav-link py-3">{{ __('frontend.nav.service') }}</a></li>
			  <li class="nav-item {{ ($detailPage['pageName'] == 'about') ? 'active' : '' }}"><a href="/about" class="nav-link py-3">{{ __('frontend.nav.about') }}</a></li>
	          <li class="nav-item {{ ($detailPage['pageName'] == 'blogs' || $detailPage['pageName'] == 'blog') ? 'active' : '' }}"><a href="/blogs" class="nav-link py-3">{{ __('frontend.nav.blogs') }}</a></li>
	          <li class="nav-item {{ ($detailPage['pageName'] == 'contact') ? 'active' : '' }}"><a href="/contact" class="nav-link py-3">{{ __('frontend.nav.contact') }}</a></li>
	          <li class="nav-item cta cta-colored"><a href="/cart" class="nav-link py-3" aria-label="{{ __('frontend.nav.cart_aria') }}"><span class="icon-shopping_cart"></span>[<span class="cart-count-num">{{ $sizeOfCart }}</span>]</a></li>
		
			  @if(false == $isLogin)
			  @else
			  <li class="nav-item" style="background: #fee3cd;"><a href="/profile" class="nav-link py-3"><span class="icon icon-user mr-1"></span>{{ __('frontend.nav.profile') }}</a></li>
			  @endif
	        </ul>
	      </div>
	    </div>
	  </nav>

	  