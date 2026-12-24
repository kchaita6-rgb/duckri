{{-- Footer หลักของเว็บไซต์ (Desktop) — แสดงข้อมูลบริษัท ลิงก์ Facebook เมนูหลัก นโยบาย ที่อยู่ ช่องทางติดต่อ ปุ่มกลับขึ้นบนสุด และลิขสิทธิ์ --}}
<style>
  .ftco-footer .dr-fb-channel {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    padding: 10px 14px;
    background-color: #ffffff;
    border: 1px solid rgba(17, 24, 39, 0.12);
    border-radius: 10px;
    color: #111827;
    text-decoration: none;
    max-width: 100%;
    transition: border-color 0.2s ease, box-shadow 0.2s ease, transform 0.2s ease;
  }

  .ftco-footer .dr-fb-channel:hover {
    border-color: #1877f2;
    box-shadow: 0 6px 18px rgba(24, 119, 242, 0.12);
    transform: translateY(-1px);
    color: #111827;
    text-decoration: none;
  }

  .ftco-footer .dr-fb-channel:focus-visible {
    outline: 2px solid #1877f2;
    outline-offset: 2px;
  }

  .ftco-footer .dr-fb-channel__icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 36px;
    height: 36px;
    flex-shrink: 0;
    border-radius: 8px;
    background-color: rgba(24, 119, 242, 0.1);
    color: #1877f2;
  }

  .ftco-footer .dr-fb-channel__body {
    display: flex;
    flex-direction: column;
    line-height: 1.25;
    text-align: left;
  }

  .ftco-footer .dr-fb-channel__title {
    font-size: 14px;
    font-weight: 600;
    color: #111827;
  }

  .ftco-footer .dr-fb-channel__sub {
    font-size: 12px;
    font-weight: 400;
    color: #4b5563;
    margin-top: 2px;
  }

  .ftco-footer .dr-fb-channel__ext {
    display: inline-flex;
    align-items: center;
    color: #6b7280;
    margin-left: 4px;
    flex-shrink: 0;
    transition: color 0.2s ease, transform 0.2s ease;
  }

  .ftco-footer .dr-fb-channel:hover .dr-fb-channel__ext {
    color: #1877f2;
    transform: translate(1px, -1px);
  }

  @media (prefers-reduced-motion: reduce) {
    .ftco-footer .dr-fb-channel,
    .ftco-footer .dr-fb-channel__ext {
      transition: none;
    }
    .ftco-footer .dr-fb-channel:hover,
    .ftco-footer .dr-fb-channel:hover .dr-fb-channel__ext {
      transform: none;
    }
  }

  .ftco-footer .ftco-footer-widget ul li a,
  .ftco-footer .block-23 ul li,
  .ftco-footer .block-23 ul li a,
  .ftco-footer p {
    color: #334155 !important;
  }
  .ftco-footer .ftco-footer-widget ul li a:hover {
    color: #097033 !important;
  }
</style>
<footer class="ftco-footer bg-light ftco-section">
      <div class="container">
      	<div class="row">
      		<div class="mouse">
						<a href="#" class="mouse-icon" aria-label="{{ dr_is_en() ? 'Back to top' : 'กลับขึ้นด้านบน' }}">
							<div class="mouse-wheel"><span class="ion-ios-arrow-up" aria-hidden="true"></span></div>
						</a>
					</div>
      	</div>
        <div class="row mb-5">
          <div class="col-12 col-md-6 col-lg">
            <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">Duck Riders</h2>
              <p>{{ __('frontend.footer.tagline') }}</p>
              <div class="mt-4">
                <a href="https://web.facebook.com/DuckRiders"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="dr-fb-channel"
                   aria-label="{{ __('frontend.footer.fb_aria') }}">
                  <span class="dr-fb-channel__icon" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                      <path d="M22.675 0H1.325C.593 0 0 .593 0 1.325v21.351C0 23.407.593 24 1.325 24H12.82v-9.294H9.692v-3.622h3.128V8.413c0-3.1 1.893-4.788 4.659-4.788 1.325 0 2.463.099 2.795.143v3.24l-1.918.001c-1.504 0-1.795.715-1.795 1.763v2.313h3.587l-.467 3.622h-3.12V24h6.116c.73 0 1.323-.593 1.323-1.325V1.325C24 .593 23.407 0 22.675 0z"/>
                    </svg>
                  </span>
                  <span class="dr-fb-channel__body">
                    <span class="dr-fb-channel__title">DuckRiders</span>
                    <span class="dr-fb-channel__sub">{{ __('frontend.footer.fb_sub') }}</span>
                  </span>
                  <span class="dr-fb-channel__ext" aria-hidden="true">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/>
                      <polyline points="15 3 21 3 21 9"/>
                      <line x1="10" y1="14" x2="21" y2="3"/>
                    </svg>
                  </span>
                </a>
              </div>
            </div>
          </div>
          <div class="col-12 col-md-6 col-lg">
            <div class="ftco-footer-widget mb-4 ml-lg-5">
              <h2 class="ftco-heading-2">{{ __('frontend.footer.menu_heading') }}</h2>
              <ul class="list-unstyled">
                <li><a href="/products" class="py-2 d-block">{{ __('frontend.footer.menu_products') }}</a></li>
                <li><a href="/products?type=fujimac" class="py-2 d-block">{{ __('frontend.footer.menu_fujimac') }}</a></li>
                <li><a href="/solutions" class="py-2 d-block">{{ __('frontend.footer.menu_solutions') }}</a></li>
                <li><a href="/service" class="py-2 d-block">{{ __('frontend.footer.menu_service') }}</a></li>
                <li><a href="/about" class="py-2 d-block">{{ __('frontend.footer.menu_about') }}</a></li>
                <li><a href="/contact" class="py-2 d-block">{{ __('frontend.footer.menu_contact') }}</a></li>
              </ul>
            </div>
          </div>
          <div class="col-12 col-md-6 col-lg">
             <div class="ftco-footer-widget mb-4">
              <h2 class="ftco-heading-2">{{ __('frontend.footer.policy_heading') }}</h2>
              <ul class="list-unstyled">
                <li><a href="/terms" class="py-2 d-block">{{ __('frontend.footer.terms') }}</a></li>
                <li><a href="/privacy" class="py-2 d-block">{{ __('frontend.footer.privacy') }}</a></li>
              </ul>
            </div>
          </div>
          <div class="col-12 col-md-6 col-lg">
            <div class="ftco-footer-widget mb-4">
            	<h2 class="ftco-heading-2">{{ __('frontend.footer.questions_heading') }}</h2>
            	<div class="block-23 mb-3">
	              <ul>
	                <li><span class="icon icon-map-marker"></span><span class="text">{{ __('frontend.footer.address') }}</span></li>
	                <li><a href="tel:+6621034404"><span class="icon icon-phone"></span><span class="text">{{ __('frontend.footer.office_display') }}</span></a></li>
	                <li><a href="tel:+66909089678"><span class="icon icon-phone"></span><span class="text">{{ __('frontend.footer.sales_display') }}</span></a></li>
	                <li><a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer"><span class="icon icon-comment"></span><span class="text">LINE: @duckriders (090-908-9678)</span></a></li>
	                <li><a href="mailto:center@duckriders.co.th"><span class="icon icon-envelope"></span><span class="text">center@duckriders.co.th</span></a></li>
                  <!-- <li><a href="#"><span class="icon icon-envelope"></span><span class="text">sales@duckriders.co.th</span></a></li> -->
	              </ul>
	            </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-md-12 text-center">

            <p><!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
						  Copyright &copy;<script>document.write(new Date().getFullYear());</script> {{ __('frontend.footer.copyright') }}
						  <!-- Link back to Colorlib can't be removed. Template is licensed under CC BY 3.0. -->
						</p>
          </div>
        </div>
      </div>
    </footer>