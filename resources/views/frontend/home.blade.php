{{-- หน้าแรกของเว็บไซต์ (Home Page) — รวมส่วนแนะนำบริษัท 4 เสาหลัก โซลูชัน เกม FujiMAC สินค้าขายดี บทความ ไฮไลต์ เหตุผลที่ลูกค้าเลือก และโซเชียล (รองรับ Desktop และ Mobile Portrait) --}}
@extends('frontend.layouts.default')
@section('content')

{{-- ส่วนที่ 1: แนะนำบริษัท Duck Riders และ 4 เสาหลักธุรกิจ --}}
<section class="ftco-section ftco-no-pb pt-4">
	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center py-4 py-md-5">
				<h2 class="f1_color" style="font-size: clamp(1.25rem, 2.2vw, 1.85rem); font-weight: 700;">{{ __('home.intro.company') }}</h2>
				<h3 class="h4 font-weight-bold text-dark">{{ __('home.intro.subtitle') }}</h3>
				<div class="dot-1"><i></i></div>
				<p class="font_8 f2_color" style="font-weight: 600;">{{ __('home.intro.tagline') }}</p>
				<p class="font_8" style="max-width: 68ch; margin: 0 auto; line-height: 1.7; color: #334155;">{{ __('home.intro.description') }}</p>
			</div>

			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<picture>
							<source srcset="{{ dr_webp_url('/frontend/p1.png') }}" type="image/webp">
							<img class="p-3" style="width:120px" width="120" height="120" loading="lazy" decoding="async" src="/frontend/p1.png" alt="Professional">
						</picture>
					</div>
					<div class="media-body">
						<h3 class="heading">{{ __('home.pillars.p1_title') }}</h3>
						<p>{{ __('home.pillars.p1_desc') }}</p>
					</div>
				</div>
			</div>
			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<picture>
							<source srcset="{{ dr_webp_url('/frontend/p2.png') }}" type="image/webp">
							<img class="p-3" style="width:120px" width="120" height="120" loading="lazy" decoding="async" src="/frontend/p2.png" alt="Finished On Time">
						</picture>
					</div>
					<div class="media-body">
						<h3 class="heading">{{ __('home.pillars.p2_title') }}</h3>
						<p>{{ __('home.pillars.p2_desc') }}</p>
					</div>
				</div>
			</div>
			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<picture>
							<source srcset="{{ dr_webp_url('/frontend/p3.png') }}" type="image/webp">
							<img class="p-3" style="width:120px" width="120" height="120" loading="lazy" decoding="async" src="/frontend/p3.png" alt="Superior Quality">
						</picture>
					</div>
					<div class="media-body">
						<h3 class="heading">{{ __('home.pillars.p3_title') }}</h3>
						<p>{{ __('home.pillars.p3_desc') }}</p>
					</div>
				</div>
			</div>
			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<picture>
							<source srcset="{{ dr_webp_url('/frontend/p4.jpg') }}" type="image/webp">
							<img class="p-3" style="width:156px" width="156" height="120" loading="lazy" decoding="async" src="/frontend/p4.jpg" alt="Best Service">
						</picture>
					</div>
					<div class="media-body">
						<h3 class="heading">{{ __('home.pillars.p4_title') }}</h3>
						<p>{{ __('home.pillars.p4_desc') }}</p>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>

{{-- ส่วนที่ 2: โซลูชันและบริการวิศวกรรม (Solutions) --}}
<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt my-4 p-3">
	<div class="container pt-5 p-2">
		<div class="col-md-12 heading-section text-center ftco-animate mb-4">
			<h2 class="m-0">{{ __('home.solutions.heading') }}</h2>
			<p class="m-0">{{ __('home.solutions.subheading') }}</p>
			<div class="dot-1"><i></i></div>
		</div>
		@foreach($solutions as $key => $value)
			@if(($key % 2) == 0)
				<div class="mySlides animate-fading">
					<div class="row animate-fading align-items-center">
						<div class="col-md-4 col-lg-3 text-center">
							@php $solImg = '/backend/img/solutions/solution_' . $value->id . '/' . $value->img; @endphp
							<picture>
								<source srcset="{{ dr_webp_url($solImg) }}" type="image/webp">
								<img class="p-3 img-fluid" style="max-height: 250px; object-fit: contain;"
									loading="lazy" decoding="async"
									src="{{ $solImg }}"
									alt="{{ dr_t_field($value, 'name') }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
							</picture>
						</div>
						<div class="col-md-8 col-lg-9">
							<div class="py-3 py-md-4">
								<h2 class="mb-3">{{ dr_t_field($value, 'name') }}</h2>
								<p class="text-secondary" style="line-height: 1.6;">{{ dr_t_field($value, 'about') }}</p>
								<p><a href="/solution/{{ $value->id }}"
										aria-label="{{ __('home.solutions.quote_btn') }} - {{ dr_t_field($value, 'name') }}"
										class="btn btn-dr-primary px-4 py-2 shadow-sm">{{ __('home.solutions.quote_btn') }} <i class="ion-ios-arrow-forward ml-1"></i></a></p>
							</div>
						</div>
					</div>
				</div>
			@else
				<div class="mySlides animate-fading">
					<div class="row align-items-center">
						<div class="col-md-8 col-lg-9 order-2 order-md-1">
							<div class="py-3 py-md-4">
								<h2 class="mb-3">{{ dr_t_field($value, 'name') }}</h2>
								<p class="text-secondary" style="line-height: 1.6;">{{ dr_t_field($value, 'about') }}</p>
								<p><a href="/solution/{{ $value->id }}"
										aria-label="{{ __('home.solutions.quote_btn') }} - {{ dr_t_field($value, 'name') }}"
										class="btn btn-dr-primary px-4 py-2 shadow-sm">{{ __('home.solutions.quote_btn') }} <i class="ion-ios-arrow-forward ml-1"></i></a></p>
							</div>
						</div>
						<div class="col-md-4 col-lg-3 text-center order-1 order-md-2">
							@php $solImg2 = '/backend/img/solutions/solution_' . $value->id . '/' . $value->img; @endphp
							<picture>
								<source srcset="{{ dr_webp_url($solImg2) }}" type="image/webp">
								<img class="p-3 img-fluid" style="max-height: 250px; object-fit: contain;"
									loading="lazy" decoding="async"
									src="{{ $solImg2 }}"
									alt="{{ dr_t_field($value, 'name') }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
							</picture>
						</div>
					</div>
				</div>
			@endif
		@endforeach

		<div class="row mt-4">
			<div class="col-12 text-center">
				<button class="w3-button w3-light-grey" onclick="plusDivs(-1)">{{ __('home.solutions.prev') }}</button>
				<button class="w3-button w3-light-grey" onclick="plusDivs(1)">{{ __('home.solutions.next') }}</button>
			</div>
		</div>
	</div>
</section>


{{-- [ชั่วคราว: นำแบนเนอร์แบรนด์ TOYO Robotics และ FujiMAC ออกจากหน้าแรก]
<section class="ftco-section py-4 brand-showcase-section">
	<div class="container">
		<div class="row justify-content-center mb-2">
			<div class="col-md-12 heading-section text-center ftco-animate mb-4">
				<h2 class="m-0">Featured Brands &amp; Products</h2>
				<p class="m-0">แบรนด์สินค้าอุตสาหกรรมชั้นนำที่เราเป็นตัวแทนจำหน่าย</p>
				<div class="dot-1"><i></i></div>
			</div>

			<!-- TOYO Robotics Banner -->
			<div class="col-12 mb-4 ftco-animate">
				<div class="brand-banner-box shadow-sm rounded overflow-hidden">
					<a href="/products?type=toyo_robotics"
						title="TOYO Robotics High Precision Linear Actuators &amp; Automation"
						class="d-block brand-banner-link">
						<picture>
							<source srcset="/frontend/img/banner_toyo_robotics.webp" type="image/webp">
							<img src="/frontend/img/banner_toyo_robotics.jpg"
								alt="TOYO Robotics Linear Actuators - บอลสกรูและกระบอกสูบไฟฟ้าอุตสาหกรรม"
								class="img-fluid w-100 brand-banner-img"
								style="aspect-ratio: 1375 / 617; object-fit: cover; display: block; border-radius: 8px;">
						</picture>
					</a>
				</div>
			</div>

			<!-- FujiMAC Banner -->
			<div class="col-12 mb-4 ftco-animate">
				<div class="brand-banner-box shadow-sm rounded overflow-hidden">
					<a href="/products?type=fujimac" title="FujiMAC Made in Japan Diaphragm Air Pumps"
						class="d-block brand-banner-link">
						<picture>
							<source srcset="/frontend/img/banner_fujimac.webp" type="image/webp">
							<img src="/frontend/img/banner_fujimac.jpg"
								alt="FujiMAC Diaphragm Air Pumps - เครื่องเติมอากาศ ปั๊มลมไดอะแฟรม ผลิตในประเทศญี่ปุ่น"
								class="img-fluid w-100 brand-banner-img"
								style="aspect-ratio: 1375 / 617; object-fit: cover; display: block; border-radius: 8px;">
						</picture>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
--}}

{{-- ส่วนที่ 3: โซนมินิเกม FujiMAC Interactive Challenge --}}
@include('frontend.partials.home_game_showcase')

{{-- ส่วนที่ 4: สินค้าขายดี (Best Seller Products) --}}
<section class="ftco-section bg-light py-4">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-2">
			<div class="col-md-12 heading-section text-center ftco-animate mb-4">
				<h2 class="m-0">{{ __('home.bestseller.heading') }}</h2>
				<p class="m-0">{{ __('home.bestseller.subheading') }}</p>
				<div class="dot-1"><i></i></div>
			</div>
			@foreach($product as $item)
				@php
					$itemId = (int) ($item['id'] ?? 0);
					$itemName = dr_t_field($item, 'name');
					$origPrice = (float) ($item['original_price'] ?? 0);
					$salePrice = (float) ($item['sale_price'] ?? 0);
					$isToyoItem = ($itemId >= 49 && $itemId <= 54) || stripos($itemName, 'TOYO') !== false || stripos($itemName, 'GTH') !== false || stripos($itemName, 'ETH') !== false || stripos($itemName, 'ETB') !== false || stripos($itemName, 'CGTH') !== false || stripos($itemName, 'CHG2') !== false || stripos($itemName, 'Rod Type') !== false;
					$isFujimacItem = !$isToyoItem && (($itemId >= 40 && $itemId <= 48) || stripos($itemName, 'FujiMAC') !== false);
					$isNoPriceItem = $isToyoItem || $isFujimacItem || $salePrice <= 0;
				@endphp
				<div class="col-6 col-md-4 mb-4 d-flex align-items-stretch">
					<div class="product-card-wrap dr-product-card w-100 {{ $isNoPriceItem && $isToyoItem ? 'justify-content-start' : '' }}">
						<a target="_blank" href="/product/{{ $itemId }}" class="product-link-area">
							<div class="product-img-box">
								@php $prodImg = '/backend/img/products/product_' . $itemId . '/product_image_' . $itemId . '/' . $item['img']; @endphp
								<picture>
									<source srcset="{{ dr_webp_url($prodImg) }}" type="image/webp">
									<img class="img-fluid"
										loading="lazy" decoding="async"
										src="{{ $prodImg }}"
										alt="{{ $itemName }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
								</picture>
							</div>
							<div class="text-center mb-1">
								@if($isFujimacItem)
									<span class="dr-product-tag">{{ __('home.bestseller.tag_fujimac') }}</span>
								@elseif($isToyoItem)
									<span class="dr-product-tag">{{ __('home.bestseller.tag_toyo') }}</span>
								@else
									<span class="dr-product-tag">{{ __('home.bestseller.tag_default') }}</span>
								@endif
							</div>
							<p class="product-title-text mb-0 text-center">{{ $itemName }}</p>
						</a>

						@if(!($isNoPriceItem && $isToyoItem))
							<div class="product-price-section text-center">
								@if($isNoPriceItem)
									<span class="badge badge-warning px-3 py-2"
										style="font-size: 0.85rem; background-color: #b45309; color: #fff; border-radius: 20px; font-weight: 500;">{{ __('home.bestseller.ship_badge') }}</span>
								@else
									@if($origPrice != $salePrice)
										<p class="mb-0 text-center"><span class="mr-2 price-dc">{{ $item['original_price'] }} {{ __('frontend.common.thb') }}</span>
										</p>
									@else
										<p class="mb-0 text-center" style="visibility: hidden;"><span
												class="mr-2 price-dc">&nbsp;</span></p>
									@endif
									<p class="mb-0 text-center h5 font-weight-bold" style="color: #222;">{{ $item['sale_price'] }}
										{{ __('frontend.common.thb') }}</p>
								@endif
							</div>
						@endif

						<div class="product-btn-section text-center mt-2">
							@if($isNoPriceItem)
								<a target="_blank" href="/product/{{ $itemId }}"
									class="btn btn-dr-brand btn-sm text-center px-3 py-2 btn-add-cart">
									<i class="ion-ios-information-circle-outline mr-1"></i>
									<b>{{ __('home.bestseller.details_quote_btn') }}</b>
								</a>
							@else
								<button type="button" class="btn btn-dark btn-sm text-center color-main px-3 btn-add-cart"
									onclick="addToCartAjax({{ $itemId }}, this, event)">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor"
										class="bi bi-cart mr-1" viewBox="0 0 16 16">
										<path
											d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2" />
									</svg>
									<b>{{ __('home.bestseller.add_to_cart') }}</b>
								</button>
							@endif
						</div>
					</div>
				</div>
			@endforeach
		</div>
	</div>
</section>

{{-- ส่วนที่ 5: แบนเนอร์ริบบิ้นชวนติดตาม Facebook --}}
@section('fb_ad_inline', true)
	@include('frontend.partials.facebook_ribbon_ad')

	{{-- ส่วนที่ 6: บทความและข่าวสารล่าสุด (Blogs) --}}
	<section class="ftco-section bg-light py-4">
		<div class="container">
			<div class="row justify-content-center mb-3 pb-3">
				<div class="col-md-12 heading-section text-center ftco-animate mb-4 pb-3">
					<h2 class="m-0">{{ __('home.blogs.heading') }}</h2>
					<p class="m-0">{{ __('home.blogs.subheading') }}</p>
					<div class="dot-1"><i></i></div>
				</div>

				<div class="col-lg-12 ftco-animate">
					<div class="row">
						@foreach($blogs as $key => $value)
							@php $blogUrlSlug = ((int)$value->id === 9) ? 'fujimac_drd' : (((int)$value->id === 15) ? 'ElectricActuator' : $value->id); @endphp
							<div class="col-md-12 blog-item-row mb-4 pb-4">
								<div class="row align-items-center w-100 mx-0">
									<div class="col-md-4 col-lg-3 text-center mb-3 mb-md-0">
										<a href="/blog/{{ $blogUrlSlug }}" class="d-inline-block blog-img-wrap">
											@if(!empty($value->img))
												@php $blogImg = ((int)$value->id === 16) ? '/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg' : ('/backend/img/blogs/blog_' . $value->id . '/' . $value->img); @endphp
												<picture>
													<source srcset="{{ dr_webp_url($blogImg) }}" type="image/webp">
													<img src="{{ $blogImg }}"
														loading="lazy" decoding="async"
														alt="{{ dr_t_field($value, 'title') }}" class="img-fluid blog-thumb"
														onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
												</picture>
											@else
												<img src="/frontend/img/p12.png" width="411" height="148" loading="lazy" decoding="async" alt="{{ dr_t_field($value, 'title') }}"
													class="img-fluid blog-thumb">
											@endif
										</a>
									</div>
									<div class="col-md-8 col-lg-9">
										<div class="text d-block pl-md-4">
											<div class="meta mb-2">
												<span class="f_stylt1" style="color: #475569; font-size: 0.9rem;">{{ __('home.blogs.date_prefix') }}
													{{ $value->created_at }}</span>
											</div>
											<h2 class="heading f_stylt2 blog-title mb-2">
												<a href="/blog/{{ $blogUrlSlug }}"
													style="color: #212529; text-decoration: none;">{{ dr_t_field($value, 'title') }}</a>
											</h2>
											<p class="blog-desc mb-3"
												style="color: #555; line-height: 1.65; font-size: 0.95rem;">
												{{ dr_t_field($value, 'description') }}</p>
											<p class="mb-0"><a href="/blog/{{ $blogUrlSlug }}"
													class="btn btn-primary py-2 px-3 btn-readmore">{{ __('home.blogs.read_more') }}</a></p>
										</div>
									</div>
								</div>
							</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</section>

	{{-- ส่วนที่ 7: ไฮไลต์อุตสาหกรรมและการใช้งาน (Highlight Products) --}}
	<section class="ftco-section py-5">
		<div class="container">
			<div class="row justify-content-center mb-3 pb-3">
				<div class="col-md-12 heading-section text-center ftco-animate pb-3">
					<h2 class="mb-4">{{ __('home.highlight.heading') }}</h2>
					<div class="dot-1"><i></i></div>
					<p style="max-width: 900px; margin: 0 auto; line-height: 1.75; color: #475569;">
						{{ __('home.highlight.description') }}
					</p>
				</div>

				<div class="col-md-6 heading-section text-center ftco-animate mb-4">
					<div class="highlight-img-container mb-3">
						<picture>
							<source srcset="{{ dr_webp_url('/frontend/img/hl1.png') }}" type="image/webp">
							<img class="img-fluid" loading="lazy" decoding="async" src="/frontend/img/hl1.png" alt="{{ __('home.highlight.industries_title') }}">
						</picture>
					</div>
					<h3 class="mb-2" style="font-size: 1.3rem; font-weight: 600;">{{ __('home.highlight.industries_title') }}</h3>
					<p class="text-muted">{{ __('home.highlight.industries_desc') }}</p>
				</div>

				<div class="col-md-6 heading-section text-center ftco-animate mb-4">
					<div class="highlight-img-container mb-3">
						<picture>
							<source srcset="{{ dr_webp_url('/frontend/img/hl2.png') }}" type="image/webp">
							<img class="img-fluid" loading="lazy" decoding="async" src="/frontend/img/hl2.png" alt="{{ __('home.highlight.apps_title') }}">
						</picture>
					</div>
					<h3 class="mb-2" style="font-size: 1.3rem; font-weight: 600;">{{ __('home.highlight.apps_title') }}</h3>
					<p class="text-muted">{{ __('home.highlight.apps_desc') }}</p>
				</div>
			</div>
		</div>
	</section>

	{{-- ส่วนที่ 8: เหตุผลที่โรงงานเลือก Duck Riders และตัวเลขความเชื่อมั่น --}}
	<section class="ftco-section bg-light py-5" id="section-counter">
		<div class="container">
			<div class="row justify-content-center mb-4">
				<div class="col-md-10 text-center">
					<h2 class="mb-2" style="color: var(--dr-ink); font-weight: 700;">{{ __('home.why.heading') }}</h2>
					<p class="text-muted mb-2">{{ __('home.why.subheading') }}</p>
					<div class="dot-1"><i></i></div>
				</div>
			</div>
			<div class="row">
				<div class="col-6 col-lg-3 mb-3 mb-lg-0 d-flex align-items-stretch">
					<div class="dr-trust-card w-100">
						<div class="dr-trust-value">{{ __('home.why.c1_val') }}</div>
						<div class="dr-trust-title">{{ __('home.why.c1_title') }}</div>
						<p class="dr-trust-desc">{{ __('home.why.c1_desc') }}</p>
					</div>
				</div>
				<div class="col-6 col-lg-3 mb-3 mb-lg-0 d-flex align-items-stretch">
					<div class="dr-trust-card w-100">
						<div class="dr-trust-value">{{ __('home.why.c2_val') }}</div>
						<div class="dr-trust-title">{{ __('home.why.c2_title') }}</div>
						<p class="dr-trust-desc">{{ __('home.why.c2_desc') }}</p>
					</div>
				</div>
				<div class="col-6 col-lg-3 d-flex align-items-stretch">
					<div class="dr-trust-card w-100">
						<div class="dr-trust-value">{{ __('home.why.c3_val') }}</div>
						<div class="dr-trust-title">{{ __('home.why.c3_title') }}</div>
						<p class="dr-trust-desc">{{ __('home.why.c3_desc') }}</p>
					</div>
				</div>
				<div class="col-6 col-lg-3 d-flex align-items-stretch">
					<div class="dr-trust-card w-100">
						<div class="dr-trust-value">{{ __('home.why.c4_val') }}</div>
						<div class="dr-trust-title">{{ __('home.why.c4_title') }}</div>
						<p class="dr-trust-desc">{{ __('home.why.c4_desc') }}</p>
					</div>
				</div>
			</div>
			<div class="row mt-4">
				<div class="col-12 text-center d-flex flex-wrap justify-content-center" style="gap: 12px;">
					<a href="/request-quote" class="btn btn-dr-primary px-4 py-2">{{ __('home.why.cta_quote') }}</a>
					<a href="/contact" class="btn btn-outline-success px-4 py-2" style="border-radius: 999px; font-weight: 600;">{{ __('home.why.cta_contact') }}</a>
				</div>
			</div>
		</div>
	</section>

	{{-- ส่วนที่ 9: แถบชวนติดตามโซเชียลมีเดีย --}}
	<section class="ftco-section-parallax">
		<div class="parallax-img d-flex align-items-center">
			<div class="container">
				<div class="row d-flex justify-content-center py-5">
					<div class="col-md-7 text-center heading-section ftco-animate">
						<h2>{{ __('home.follow.heading') }}</h2>
						<div class="row d-flex justify-content-center mt-4">
							<div class="col-md-8 text-center">
								<a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer"
									class="btn btn-primary py-3 px-4 shadow-sm"
									style="border-radius: 30px; font-size: 1.1rem; display: inline-flex; align-items: center; justify-content: center;">
									<i class="fa fa-facebook-square mr-2" style="font-size: 1.5rem;"></i>
									facebook.com/DuckRiders
								</a>
								<div class="mt-3">
									<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer"
										class="btn btn-outline-success py-2 px-3 mx-1" style="border-radius: 20px;">
										<i class="fa fa-comment mr-1"></i> Line: @duckriders (090-908-9678)
									</a>
									<a href="https://www.youtube.com/@DUCKRIDERSOFFICIAL" target="_blank"
										rel="noopener noreferrer" class="btn btn-outline-danger py-2 px-3 mx-1"
										style="border-radius: 20px;">
										<i class="fa fa-youtube-play mr-1"></i> YouTube
									</a>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>

	{{-- สไตล์ CSS เฉพาะหน้าแรก --}}
	<style>
		.color-main {
			color: #ffa45c;
		}

		.btn-dark {
			--bs-btn-color: #fff;
			--bs-btn-bg: #212529;
			--bs-btn-border-color: #212529;
			--bs-btn-hover-color: #fff;
			--bs-btn-hover-bg: #424649;
			--bs-btn-hover-border-color: #373b3e;
			--bs-btn-focus-shadow-rgb: 66, 70, 73;
			--bs-btn-active-color: #fff;
			--bs-btn-active-bg: #4d5154;
			--bs-btn-active-border-color: #373b3e;
			--bs-btn-active-shadow: inset 0 3px 5px rgba(0, 0, 0, 0.125);
			--bs-btn-disabled-color: #fff;
			--bs-btn-disabled-bg: #212529;
			--bs-btn-disabled-border-color: #212529;
		}

		span.price-dc {
			text-decoration: line-through;
			color: #b3b3b3;
		}


		/* Featured Brand Banners */
		.brand-banner-box {
			transition: transform 0.3s ease, box-shadow 0.3s ease;
			border-radius: 8px;
			background: #fff;
		}

		.brand-banner-box:hover {
			transform: translateY(-5px);
			box-shadow: 0 12px 30px rgba(0, 0, 0, 0.15) !important;
		}

		.brand-banner-link {
			text-decoration: none !important;
			display: block;
		}

		.brand-banner-img {
			transition: opacity 0.3s ease;
			width: 100%;
			height: auto;
			aspect-ratio: 1375 / 617;
		}

		.brand-banner-box:hover .brand-banner-img {
			opacity: 0.95;
		}

		/* Best Seller Card Styling */
		.dr-product-card {
			background: #ffffff;
			border: 1px solid var(--dr-border, #e2e8f0);
			border-radius: 12px;
			box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
		}
		.dr-product-tag {
			display: inline-block;
			font-size: 0.72rem;
			font-weight: 600;
			color: #005f2e;
			background: rgba(13, 148, 68, 0.1);
			padding: 2px 10px;
			border-radius: 999px;
		}
		.dr-trust-card {
			background: #ffffff;
			border: 1px solid var(--dr-border, #e2e8f0);
			border-radius: 12px;
			padding: 22px 18px;
			text-align: center;
			box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
		}
		.dr-trust-value {
			font-size: clamp(1.35rem, 2.2vw, 1.85rem);
			font-weight: 700;
			color: var(--dr-primary, #0d9444);
			line-height: 1.2;
			margin-bottom: 6px;
		}
		.dr-trust-title {
			font-size: 0.98rem;
			font-weight: 600;
			color: var(--dr-ink, #0f172a);
			margin-bottom: 6px;
		}
		.dr-trust-desc {
			font-size: 0.84rem;
			color: var(--dr-muted, #475569);
			line-height: 1.5;
			margin-bottom: 0;
		}

		.product-card-wrap {
			display: flex;
			flex-direction: column;
			justify-content: space-between;
			height: 100%;
			padding: 14px;
			transition: transform 0.25s ease, box-shadow 0.25s ease;
		}

		.product-card-wrap:hover {
			transform: translateY(-4px);
			box-shadow: 0 10px 24px rgba(15, 23, 42, 0.08);
		}
		@media (max-width: 575.98px) {
			.dr-product-card {
				padding: 10px 8px;
			}
			.dr-product-card .badge-warning,
			.dr-product-card .btn-add-cart {
				font-size: 0.72rem !important;
				padding: 6px 10px !important;
				white-space: normal;
				max-width: 100%;
			}
		}

		.product-link-area {
			text-decoration: none !important;
			display: block;
		}

		.product-img-box {
			height: 220px;
			display: flex;
			align-items: center;
			justify-content: center;
			margin-bottom: 10px;
			padding: 12px;
			background-color: #fff;
			border-radius: 8px;
			overflow: hidden;
		}

		.product-img-box img {
			max-height: 200px;
			max-width: 100%;
			object-fit: contain;
			transition: transform 0.3s ease;
		}

		.product-card-wrap:hover .product-img-box img {
			transform: scale(1.05);
		}

		.product-title-text {
			color: var(--dr-ink, #0f172a) !important;
			font-size: 0.95rem;
			font-weight: 600;
			line-height: 1.35;
			min-height: 42px;
			max-height: 42px;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
			transition: color 0.2s ease;
		}

		.product-card-wrap:hover .product-title-text {
			color: #ff8a3d !important;
		}

		.product-price-section {
			min-height: 48px;
			display: flex;
			flex-direction: column;
			justify-content: center;
			align-items: center;
		}

		.btn-add-cart {
			border-radius: 20px !important;
			font-size: 0.85rem;
			padding: 6px 18px;
			background: #212529 !important;
			color: #ffa45c !important;
			border: 1px solid #212529 !important;
			transition: all 0.2s ease;
		}

		.btn-add-cart:hover {
			background: #000 !important;
			border-color: #000 !important;
			box-shadow: 0 4px 10px rgba(0, 0, 0, 0.25);
			transform: scale(1.02);
		}

		@media (max-width: 991.98px) {
			.product-card-wrap {
				padding: 8px;
				background: #ffffff;
				border: 1px solid #f1f5f9;
				border-radius: 10px;
			}
			.product-img-box {
				height: 150px;
				padding: 8px;
			}
			.product-img-box img {
				max-height: 134px;
			}
			.product-btn-section .btn-add-cart {
				min-height: 44px;
				width: 100%;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				padding: 8px 10px;
				font-size: 0.84rem;
			}
		}

		/* Blogs Styling */
		.blog-item-row {
			transition: transform 0.2s ease;
		}

		.blog-img-wrap {
			height: 240px;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
		}

		.blog-thumb {
			max-height: 240px;
			max-width: 100%;
			width: auto;
			object-fit: contain;
			transition: transform 0.3s ease;
		}

		.blog-item-row:hover .blog-thumb {
			transform: scale(1.03);
		}

		.blog-title a {
			color: #212529 !important;
			transition: color 0.2s ease;
		}

		.blog-title a:hover {
			color: #ffa45c !important;
		}

		.btn-readmore {
			border-radius: 20px !important;
			background: #ffa45c !important;
			border: 1px solid #ffa45c !important;
			color: #fff !important;
			font-weight: 500;
			font-size: 0.95rem;
			padding: 6px 20px !important;
			transition: all 0.2s ease;
		}

		.btn-readmore:hover {
			background: #ff8a3d !important;
			border-color: #ff8a3d !important;
			box-shadow: 0 4px 12px rgba(255, 164, 92, 0.35);
		}

		/* Highlight Products Styling */
		.highlight-img-container {
			height: 280px;
			display: flex;
			align-items: center;
			justify-content: center;
			overflow: hidden;
		}

		.highlight-img-container img {
			max-height: 280px;
			max-width: 100%;
			object-fit: contain;
			transition: transform 0.3s ease;
		}

		.highlight-img-container:hover img {
			transform: scale(1.03);
		}

		/* Solutions W3 Button Styling */
		.w3-button:hover {
			color: #222 !important;
			background-color: #ffa45c !important;
		}

		.w3-button {
			color: #222 !important;
			background-color: #f1f1f1 !important;
			border: none;
			display: inline-block;
			padding: 8px 16px;
			vertical-align: middle;
			overflow: hidden;
			text-decoration: none;
			text-align: center;
			cursor: pointer;
			white-space: nowrap;
			border-radius: 4px;
			margin: 0 4px;
		}

		@keyframes fading {
			0% {
				opacity: 0
			}

			100% {
				opacity: 1
			}
		}

		.animate-fading {
			animation: fading 3s;
		}

		.br10 {
			border-radius: 10px;
		}
	</style>

	{{-- สคริปต์ควบคุมสไลเดอร์ในหน้าแรก --}}
	<script>
		var slideIndex = 1;
		showDivs(slideIndex);

		function plusDivs(n) {
			showDivs(slideIndex += n);
		}

		function currentDiv(n) {
			showDivs(slideIndex = n);
		}

		setInterval(function () {
			plusDivs(1)
		}, 10000);

		function showDivs(n) {
			var i;
			var x = document.getElementsByClassName("mySlides");
			if (n > x.length) {
				slideIndex = 1
			}
			if (n < 1) {
				slideIndex = x.length
			}
			for (i = 0; i < x.length; i++) {
				x[i].style.display = "none";
			}
			if (x[slideIndex - 1]) {
				x[slideIndex - 1].style.display = "block";
			}
		}
	</script>

@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (หน้าแรก) --}}
@section('mobile_portrait_content')
	{{-- 1. Dark Navy Industrial Hero Banner Carousel --}}
	@php
		$trMpSlides = __('home.mp.slides');
		$mpHeroSlides = [
			[
				'badge' => $trMpSlides[0]['badge'],
				'title' => $trMpSlides[0]['title'],
				'alt' => $trMpSlides[0]['alt'],
				'desc' => $trMpSlides[0]['desc'],
				'img' => '/frontend/img/banner_fujimac.webp?v=2',
				'fallback' => '/frontend/img/banner_fujimac.jpg?v=2',
				'pos' => '86% 92%',
				'cta_label' => $trMpSlides[0]['cta_label'],
				'cta_url' => '/products?type=fujimac',
				'cta2_label' => $trMpSlides[0]['cta2_label'],
				'cta2_url' => '/request-quote',
				'target' => '_self',
			],
			[
				'badge' => $trMpSlides[1]['badge'],
				'title' => $trMpSlides[1]['title'],
				'alt' => $trMpSlides[1]['alt'],
				'desc' => $trMpSlides[1]['desc'],
				'img' => '/frontend/img/banner_main2.webp',
				'fallback' => '/frontend/img/banner_main2.png',
				'pos' => 'center center',
				'cta_label' => $trMpSlides[1]['cta_label'],
				'cta_url' => '/request-quote',
				'cta2_label' => $trMpSlides[1]['cta2_label'],
				'cta2_url' => '/products',
				'target' => '_self',
			],
			[
				'badge' => $trMpSlides[2]['badge'],
				'title' => $trMpSlides[2]['title'],
				'alt' => $trMpSlides[2]['alt'],
				'desc' => $trMpSlides[2]['desc'],
				'img' => '/frontend/img/banner_toyo_robotics.webp?v=4',
				'fallback' => '/frontend/img/banner_toyo_robotics.jpg?v=4',
				'pos' => '75% center',
				'cta_label' => $trMpSlides[2]['cta_label'],
				'cta_url' => '/products?type=toyo_robotics',
				'cta2_label' => $trMpSlides[2]['cta2_label'],
				'cta2_url' => '/request-quote',
				'target' => '_self',
			],
			[
				'badge' => $trMpSlides[3]['badge'],
				'title' => $trMpSlides[3]['title'],
				'alt' => $trMpSlides[3]['alt'],
				'desc' => $trMpSlides[3]['desc'],
				'img' => '/frontend/img/banner_facebook_promo.webp?v=2',
				'fallback' => '/frontend/img/banner_facebook_promo.jpg?v=2',
				'pos' => 'center center',
				'cta_label' => $trMpSlides[3]['cta_label'],
				'cta_url' => 'https://web.facebook.com/DuckRiders',
				'cta2_label' => $trMpSlides[3]['cta2_label'],
				'cta2_url' => '/request-quote',
				'target' => '_blank',
			],
		];
	@endphp
	<section aria-label="{{ __('home.mp.hero_aria') }}" class="dr-mp-hero" id="drMpHomeHero">
		@foreach($mpHeroSlides as $sIdx => $slide)
			<div id="drMpHeroSlide{{ $sIdx }}" class="dr-mp-hero-slide {{ $sIdx === 0 ? 'is-active' : '' }}" data-slide-index="{{ $sIdx }}">
				<picture>
					<source srcset="{{ $slide['img'] }}" type="image/webp">
					<img src="{{ $slide['fallback'] }}" onerror="this.onerror=null; this.src='{{ $slide['fallback'] }}';" alt="{{ $slide['alt'] }}" class="dr-mp-hero-bg" {{ $sIdx === 0 ? 'fetchpriority="high" loading="eager"' : 'loading="lazy"' }} decoding="async" style="object-position: {{ $slide['pos'] }};">
				</picture>
				<div class="dr-mp-hero-scrim"></div>
				<div class="dr-mp-hero-content">
					<span class="dr-mp-badge-emerald">{{ $slide['badge'] }}</span>
					<h1 class="dr-mp-hero-title">{!! $slide['title'] !!}</h1>
					<p class="dr-mp-hero-desc">{!! $slide['desc'] !!}</p>
					<div class="dr-mp-hero-actions">
						<a href="{{ $slide['cta_url'] }}" @if($slide['target'] === '_blank') target="_blank" rel="noopener noreferrer" @endif class="dr-mp-btn-orange">
							<span>{{ $slide['cta_label'] }}</span>
							<span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">arrow_forward</span>
						</a>
						<a href="{{ $slide['cta2_url'] }}" class="dr-mp-btn-outline-light">
							{{ $slide['cta2_label'] }}
						</a>
					</div>
				</div>
			</div>
		@endforeach
		<div class="dr-mp-hero-dots" role="tablist" aria-label="{{ __('home.mp.dots_aria') }}">
			@foreach($mpHeroSlides as $sIdx => $slide)
				<button type="button" role="tab" aria-selected="{{ $sIdx === 0 ? 'true' : 'false' }}" aria-controls="drMpHeroSlide{{ $sIdx }}" class="dr-mp-hero-dot {{ $sIdx === 0 ? 'is-active' : '' }}" data-dot-index="{{ $sIdx }}" aria-label="{{ __('home.mp.slide_label', ['num' => $sIdx + 1]) }}"></button>
			@endforeach
		</div>
	</section>

	{{-- 2. White Value Proposition Card with 4 Circular Icon Columns --}}
	<section aria-label="{{ __('home.intro.subtitle') }}" class="dr-mp-card" style="padding: 14px 10px 16px; display: flex; flex-direction: column; align-items: center; text-align: center; gap: 8px;">
		<div style="display: flex; flex-direction: column; align-items: center; gap: 3px;">
			<span class="dr-mp-display" style="font-size: 13.5px; font-weight: 700; color: #005f2e; letter-spacing: 0.02em;">{{ __('home.intro.company') }}</span>
			<h2 style="margin: 0; font-size: 16.5px; font-weight: 700; color: #191c1c; line-height: 1.3;">{{ __('home.intro.subtitle') }}</h2>
			<div class="dr-mp-divider-3" aria-hidden="true">
				<span style="background-color: #005f2e;"></span>
				<span style="background-color: #becabc;"></span>
				<span style="background-color: #d9483b;"></span>
			</div>
		</div>

		<div class="dr-mp-icon-grid-4">
			<div class="dr-mp-icon-grid-item">
				<div class="dr-mp-mint-circle">
					<span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">diamond</span>
				</div>
				<span class="dr-mp-caption">{!! __('home.mp.vp_1') !!}</span>
			</div>
			<div class="dr-mp-icon-grid-item">
				<div class="dr-mp-mint-circle">
					<span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">support_agent</span>
				</div>
				<span class="dr-mp-caption">{!! __('home.mp.vp_2') !!}</span>
			</div>
			<div class="dr-mp-icon-grid-item">
				<div class="dr-mp-mint-circle">
					<span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">settings</span>
				</div>
				<span class="dr-mp-caption">{!! __('home.mp.vp_3') !!}</span>
			</div>
			<div class="dr-mp-icon-grid-item">
				<div class="dr-mp-mint-circle">
					<span class="material-symbols-outlined" style="font-size: 22px;" aria-hidden="true">handshake</span>
				</div>
				<span class="dr-mp-caption">{!! __('home.mp.vp_4') !!}</span>
			</div>
		</div>
	</section>

	{{-- 3. Emerald Newsletter & Promo Banner --}}
	<section aria-label="{{ __('home.mp.promo_title') }}" class="dr-mp-promo-row" style="padding: 12px; gap: 8px; flex-wrap: nowrap;">
		<div style="display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0;">
			<div class="dr-mp-promo-icon-box" style="flex-shrink: 0;">
				<span class="material-symbols-outlined" style="font-size: 21px; color: #054924;" aria-hidden="true">mail</span>
				<span class="dr-mp-promo-badge">1</span>
			</div>
			<div style="display: flex; flex-direction: column; min-width: 0;">
				<span style="font-size: 12.5px; font-weight: 700; color: #ffffff; line-height: 1.25;">{{ __('home.mp.promo_title') }}</span>
				<span style="font-size: 11px; color: #c7f2d3; line-height: 1.3;">{{ __('home.mp.promo_sub') }}</span>
			</div>
		</div>
		<a href="#drMpFollowUs" class="dr-mp-btn-outline-light" style="flex-shrink: 0; padding: 6px 10px; font-size: 11px;">
			<span>{{ __('home.mp.promo_cta') }}</span>
			<span class="material-symbols-outlined" style="font-size: 14px;" aria-hidden="true">arrow_forward</span>
		</a>
	</section>

	{{-- 4. Full Desktop Intro Paragraph & 4 Core Pillars --}}
	<section aria-label="{{ __('home.intro.subtitle') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="text-align: center;">
			<p style="margin: 0; font-size: 11px; font-weight: 700; color: #c2410c; line-height: 1.4;">
				{{ __('home.intro.tagline') }}
			</p>
			<p style="margin: 6px 0 0; font-size: 12px; color: #3f493f; line-height: 1.55; text-align: left;">
				{{ __('home.intro.description') }}
			</p>
		</div>

		<div class="dr-mp-grid-2" style="width: 100%; gap: 8px; text-align: center;">
			<div class="dr-mp-card-low" style="padding: 10px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; gap: 4px;">
				<div class="dr-mp-mint-circle" style="width: 38px; height: 38px;">
					<span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">engineering</span>
				</div>
				<h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #191c1c;">{{ __('home.pillars.p1_title') }}</h3>
				<p style="margin: 0; font-size: 11px; color: #3f493f; line-height: 1.4;">{{ __('home.pillars.p1_desc') }}</p>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; gap: 4px;">
				<div class="dr-mp-mint-circle" style="width: 38px; height: 38px;">
					<span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">schedule</span>
				</div>
				<h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #191c1c;">{{ __('home.pillars.p2_title') }}</h3>
				<p style="margin: 0; font-size: 11px; color: #3f493f; line-height: 1.4;">{{ __('home.pillars.p2_desc') }}</p>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; gap: 4px;">
				<div class="dr-mp-mint-circle" style="width: 38px; height: 38px;">
					<span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">verified</span>
				</div>
				<h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #191c1c;">{{ __('home.pillars.p3_title') }}</h3>
				<p style="margin: 0; font-size: 11px; color: #3f493f; line-height: 1.4;">{{ __('home.pillars.p3_desc') }}</p>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px; border-radius: 12px; display: flex; flex-direction: column; align-items: center; gap: 4px;">
				<div class="dr-mp-mint-circle" style="width: 38px; height: 38px;">
					<span class="material-symbols-outlined" style="font-size: 19px;" aria-hidden="true">support_agent</span>
				</div>
				<h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #191c1c;">{{ __('home.pillars.p4_title') }}</h3>
				<p style="margin: 0; font-size: 11px; color: #3f493f; line-height: 1.4;">{{ __('home.pillars.p4_desc') }}</p>
			</div>
		</div>
	</section>

	{{-- 3. Solutions --}}
	@if(!empty($solutions) && count($solutions) > 0)
		<section aria-label="{{ __('home.mp.solutions_head') }}" style="display: flex; flex-direction: column; gap: 8px;">
			<div class="dr-mp-section-head">
				<h2 class="dr-mp-section-title">{{ __('home.mp.solutions_head') }}</h2>
				<a href="/solutions" class="dr-mp-section-link">{{ __('home.mp.view_all') }}</a>
			</div>
			<div style="display: flex; flex-direction: column; gap: 8px;">
				@foreach($solutions as $sol)
					<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
						<div style="display: flex; align-items: center; gap: 10px;">
							@php $mpSolImg = '/backend/img/solutions/solution_' . $sol->id . '/' . $sol->img; @endphp
							<picture>
								<source srcset="{{ dr_webp_url($mpSolImg) }}" type="image/webp">
								<img src="{{ $mpSolImg }}" alt="{{ dr_t_field($sol, 'name') }}" loading="lazy" decoding="async" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 78px; height: 64px; border-radius: 8px; object-fit: contain; background: #f2f4f3; flex-shrink: 0; padding: 4px;">
							</picture>
							<div style="display: flex; flex-direction: column; gap: 2px; min-width: 0; flex: 1;">
								<span class="dr-mp-mono" style="font-size: 10px; font-weight: 600; color: #005f2e;">CUSTOM AUTOMATION</span>
								<h3 style="margin: 0; font-size: 14.5px; font-weight: 700; color: #191c1c; line-height: 1.3;">{{ dr_t_field($sol, 'name') }}</h3>
							</div>
						</div>
						@if(!empty($sol->about))
							<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ dr_t_field($sol, 'about') }}</p>
						@endif
						<div style="display: flex; justify-content: flex-end;">
							<a href="/solution/{{ $sol->id }}" aria-label="{{ __('home.solutions.quote_btn') }} - {{ dr_t_field($sol, 'name') }}" class="dr-mp-btn-orange" style="padding: 7px 14px; font-size: 12px;">
								<span>{{ __('home.solutions.quote_btn') }}</span>
								<span class="material-symbols-outlined" style="font-size: 15px;" aria-hidden="true">arrow_forward</span>
							</a>
						</div>
					</article>
				@endforeach
			</div>
		</section>
	@endif

	{{-- 4. Best Seller Products Strip --}}
	<section aria-label="{{ __('home.mp.bestseller_head') }}" style="display: flex; flex-direction: column; gap: 8px;">
		<div class="dr-mp-section-head">
			<h2 class="dr-mp-section-title">{{ __('home.mp.bestseller_head') }}</h2>
			<a href="/products" class="dr-mp-section-link">{{ __('home.mp.view_all') }}</a>
		</div>

		<div class="dr-mp-grid-2">
			@foreach($product as $item)
				@php
					$mpItemId = (int) ($item['id'] ?? 0);
					$mpItemName = dr_t_field($item, 'name');
					$mpOrigPrice = (float) ($item['original_price'] ?? 0);
					$mpSalePrice = (float) ($item['sale_price'] ?? 0);
					$mpIsToyo = ($mpItemId >= 49 && $mpItemId <= 54) || stripos($mpItemName, 'TOYO') !== false || stripos($mpItemName, 'GTH') !== false || stripos($mpItemName, 'ETH') !== false || stripos($mpItemName, 'ETB') !== false || stripos($mpItemName, 'CGTH') !== false || stripos($mpItemName, 'CHG2') !== false || stripos($mpItemName, 'Rod Type') !== false;
					$mpIsFujimac = !$mpIsToyo && (($mpItemId >= 40 && $mpItemId <= 48) || stripos($mpItemName, 'FujiMAC') !== false);
					$mpIsNoPrice = $mpIsToyo || $mpIsFujimac || $mpSalePrice <= 0;
				@endphp
				<article class="dr-mp-product-card">
					<a href="/product/{{ $mpItemId }}" style="text-decoration: none; display: flex; flex-direction: column; gap: 5px;">
						<div class="dr-mp-product-media">
							@php $mpProdImg = '/backend/img/products/product_' . $mpItemId . '/product_image_' . $mpItemId . '/' . ($item['img'] ?? ''); @endphp
							<picture>
								<source srcset="{{ dr_webp_url($mpProdImg) }}" type="image/webp">
								<img src="{{ $mpProdImg }}" alt="{{ $mpItemName }}" loading="lazy" decoding="async" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
							</picture>
							<span class="dr-mp-ship-badge">{{ $mpIsToyo ? 'Actuator' : ($mpIsFujimac ? __('home.mp.ship_1_2') : __('home.mp.in_stock')) }}</span>
						</div>
						<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">
							{{ $mpIsFujimac ? 'FUJIMAC • JAPAN' : ($mpIsToyo ? 'TOYO ROBOTICS' : 'INDUSTRIAL EQUIPMENT') }}
						</span>
						<h3 class="dr-mp-product-title">{{ $mpItemName }}</h3>
						@if(!$mpIsNoPrice)
							<div style="display: flex; align-items: baseline; gap: 6px;">
								@if($mpOrigPrice > $mpSalePrice)
									<span class="dr-mp-tabular" style="font-size: 11px; color: #6f7a6f; text-decoration: line-through;">{{ number_format($mpOrigPrice, 0) }}</span>
								@endif
								<span class="dr-mp-tabular" style="font-size: 13px; font-weight: 700; color: #a43d00;">{{ number_format($mpSalePrice, 0) }} {{ __('frontend.common.thb') }}</span>
							</div>
						@elseif($mpIsFujimac)
							<span style="font-size: 11px; font-weight: 600; color: #3f493f;">{{ __('home.bestseller.ship_badge') }}</span>
						@endif
					</a>
					<div class="dr-mp-card-actions">
						<button type="button" class="dr-mp-btn-add" onclick="drMpAddToCart({{ $mpItemId }}, {{ json_encode($mpItemName) }}, 1, this)">{{ __('home.mp.add_cart_btn') }}</button>
						<a href="{{ $mpIsNoPrice ? '/product/' . $mpItemId : '/request-quote?product_id=' . $mpItemId }}" class="dr-mp-btn-quote-sm">{{ $mpIsNoPrice ? __('home.mp.details_btn') : __('home.mp.quote_sm_btn') }}</a>
					</div>
				</article>
			@endforeach
		</div>
	</section>

	{{-- 5. Facebook Ribbon / Engineering Updates Card --}}
	<section aria-label="{{ __('home.mp.fb_card_title') }}" class="dr-mp-card" style="padding: 12px 14px; display: flex; align-items: center; justify-content: space-between; gap: 10px; border-color: #d0e1fd; background: linear-gradient(135deg, #f5f8ff 0%, #ffffff 100%);">
		<div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
			<img src="/frontend/facebook.png" alt="Facebook Duck Riders" style="width: 34px; height: 34px; object-fit: contain; flex-shrink: 0;">
			<div style="display: flex; flex-direction: column; min-width: 0;">
				<span style="font-size: 13.5px; font-weight: 700; color: #191c1c; line-height: 1.25;">{{ __('home.mp.fb_card_title') }}</span>
				<span style="font-size: 11px; color: #3f493f; line-height: 1.3;">{{ __('home.mp.fb_card_sub') }}</span>
			</div>
		</div>
		<a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" style="flex-shrink: 0; padding: 7px 12px; border-radius: 9999px; background: #1558b0; color: #ffffff; font-size: 11.5px; font-weight: 600; text-decoration: none; white-space: nowrap;">{{ __('home.mp.fb_card_btn') }}</a>
	</section>

	{{-- 6. Blogs --}}
	@if(!empty($blogs) && count($blogs) > 0)
		<section aria-label="{{ __('home.mp.blogs_head') }}" style="display: flex; flex-direction: column; gap: 8px;">
			<div class="dr-mp-section-head">
				<h2 class="dr-mp-section-title">{{ __('home.mp.blogs_head') }}</h2>
				<a href="/blogs" class="dr-mp-section-link">{{ __('home.mp.read_all') }}</a>
			</div>
			<div style="display: flex; flex-direction: column; gap: 8px;">
				@foreach($blogs as $b)
					@php $mpBlogUrlSlug = ((int)$b->id === 9) ? 'fujimac_drd' : (((int)$b->id === 15) ? 'ElectricActuator' : $b->id); @endphp
					<article class="dr-mp-card" style="padding: 12px; display: flex; flex-direction: column; gap: 8px;">
						<div style="display: flex; gap: 10px; align-items: flex-start;">
							<a href="/blog/{{ $mpBlogUrlSlug }}" style="flex-shrink: 0;">
								@if(!empty($b->img))
									@php $mpBlogImg = ((int)$b->id === 16) ? '/backend/img/blogs/blog_10/body_marking_machine_ep1.jpg' : ('/backend/img/blogs/blog_' . $b->id . '/' . $b->img); @endphp
									<picture>
										<source srcset="{{ dr_webp_url($mpBlogImg) }}" type="image/webp">
										<img src="{{ $mpBlogImg }}" alt="{{ dr_t_field($b, 'title') }}" loading="lazy" decoding="async" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 72px; height: 72px; border-radius: 8px; object-fit: contain; background: #f2f4f3; padding: 4px;">
									</picture>
								@else
									<img src="/frontend/img/p12.png" alt="{{ dr_t_field($b, 'title') }}" loading="lazy" decoding="async" style="width: 72px; height: 72px; border-radius: 8px; object-fit: contain; background: #f2f4f3; padding: 4px;">
								@endif
							</a>
							<div style="flex: 1; min-width: 0; display: flex; flex-direction: column; gap: 3px;">
								<span class="dr-mp-mono" style="font-size: 10.5px; color: #005f2e;">{{ $b->created_at }}</span>
								<h3 style="margin: 0; font-size: 14px; font-weight: 700; color: #191c1c; line-height: 1.35;">
									<a href="/blog/{{ $mpBlogUrlSlug }}" style="color: inherit; text-decoration: none;">{{ dr_t_field($b, 'title') }}</a>
								</h3>
							</div>
						</div>
						<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.5;">{{ dr_t_field($b, 'description') }}</p>
						<div style="display: flex; justify-content: flex-end;">
							<a href="/blog/{{ $mpBlogUrlSlug }}" class="dr-mp-btn-orange" style="padding: 6px 14px; font-size: 12px;">{{ __('home.blogs.read_more') }}</a>
						</div>
					</article>
				@endforeach
			</div>
		</section>
	@endif

	{{-- 7. Highlight Products --}}
	<section aria-label="{{ __('home.highlight.heading') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; flex-direction: column; gap: 4px; text-align: center;">
			<h2 style="margin: 0; font-size: 17px; font-weight: 700; color: #191c1c;">{{ __('home.highlight.heading') }}</h2>
			<div class="dr-mp-divider-3" aria-hidden="true">
				<span style="background-color: #005f2e;"></span>
				<span style="background-color: #becabc;"></span>
				<span style="background-color: #a43d00;"></span>
			</div>
			<p style="margin: 0; font-size: 12px; color: #3f493f; line-height: 1.55; text-align: left;">
				{{ __('home.highlight.description') }}
			</p>
		</div>

		<div class="dr-mp-grid-2">
			<div class="dr-mp-card-low" style="padding: 10px; border-radius: 12px; text-align: center; display: flex; flex-direction: column; gap: 6px;">
				<picture>
					<source srcset="{{ dr_webp_url('/frontend/img/hl1.png') }}" type="image/webp">
					<img src="/frontend/img/hl1.png" alt="{{ __('home.highlight.industries_title') }}" loading="lazy" decoding="async" style="width: 100%; height: 110px; object-fit: contain;">
				</picture>
				<h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #191c1c;">{{ __('home.highlight.industries_title') }}</h3>
				<p style="margin: 0; font-size: 11.5px; color: #3f493f;">{{ __('home.highlight.industries_desc') }}</p>
			</div>
			<div class="dr-mp-card-low" style="padding: 10px; border-radius: 12px; text-align: center; display: flex; flex-direction: column; gap: 6px;">
				<picture>
					<source srcset="{{ dr_webp_url('/frontend/img/hl2.png') }}" type="image/webp">
					<img src="/frontend/img/hl2.png" alt="{{ __('home.highlight.apps_title') }}" loading="lazy" decoding="async" style="width: 100%; height: 110px; object-fit: contain;">
				</picture>
				<h3 style="margin: 0; font-size: 13px; font-weight: 700; color: #191c1c;">{{ __('home.highlight.apps_title') }}</h3>
				<p style="margin: 0; font-size: 11.5px; color: #3f493f;">{{ __('home.highlight.apps_desc') }}</p>
			</div>
		</div>
	</section>

	{{-- 8. Why Industrial Plants Choose Duck Riders --}}
	<section aria-label="{{ __('home.why.heading') }}" style="display: flex; flex-direction: column; gap: 8px;">
		<div style="text-align: center;">
			<h2 class="dr-mp-section-title">{{ __('home.why.heading') }}</h2>
			<p style="margin: 2px 0 0; font-size: 12px; color: #3f493f;">{{ __('home.why.subheading') }}</p>
		</div>
		<div class="dr-mp-grid-2">
			<div class="dr-mp-card" style="padding: 12px;">
				<div class="dr-mp-display dr-mp-tabular" style="font-size: 20px; font-weight: 700; color: #005f2e;">{{ __('home.why.c1_val') }}</div>
				<div style="font-size: 12.5px; font-weight: 700; color: #191c1c;">{{ __('home.why.c1_title') }}</div>
				<div style="font-size: 11px; color: #3f493f; margin-top: 2px; line-height: 1.4;">{{ __('home.why.c1_desc') }}</div>
			</div>
			<div class="dr-mp-card" style="padding: 12px;">
				<div class="dr-mp-display dr-mp-tabular" style="font-size: 20px; font-weight: 700; color: #005f2e;">{{ __('home.why.c2_val') }}</div>
				<div style="font-size: 12.5px; font-weight: 700; color: #191c1c;">{{ __('home.why.c2_title') }}</div>
				<div style="font-size: 11px; color: #3f493f; margin-top: 2px; line-height: 1.4;">{{ __('home.why.c2_desc') }}</div>
			</div>
			<div class="dr-mp-card" style="padding: 12px;">
				<div class="dr-mp-display dr-mp-tabular" style="font-size: 20px; font-weight: 700; color: #005f2e;">{{ __('home.why.c3_val') }}</div>
				<div style="font-size: 12.5px; font-weight: 700; color: #191c1c;">{{ __('home.why.c3_title') }}</div>
				<div style="font-size: 11px; color: #3f493f; margin-top: 2px; line-height: 1.4;">{{ __('home.why.c3_desc') }}</div>
			</div>
			<div class="dr-mp-card" style="padding: 12px;">
				<div class="dr-mp-display" style="font-size: 18px; font-weight: 700; color: #005f2e;">{{ __('home.why.c4_val') }}</div>
				<div style="font-size: 12.5px; font-weight: 700; color: #191c1c;">{{ __('home.why.c4_title') }}</div>
				<div style="font-size: 11px; color: #3f493f; margin-top: 2px; line-height: 1.4;">{{ __('home.why.c4_desc') }}</div>
			</div>
		</div>
		<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
			<a href="/request-quote" class="dr-mp-btn-orange" style="width: 100%; padding: 9px;">{{ __('home.why.cta_quote') }}</a>
			<a href="/contact" class="dr-mp-btn-outline-emerald" style="width: 100%; padding: 9px;">{{ __('home.why.cta_contact') }}</a>
		</div>
	</section>

	{{-- 9. Follow us on --}}
	<section id="drMpFollowUs" class="dr-mp-card" style="text-align: center; display: flex; flex-direction: column; gap: 10px;">
		<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('home.follow.heading') }}</h2>
		<a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-emerald" style="width: 100%; padding: 10px; background: #1558b0;">
			<span>facebook.com/DuckRiders</span>
		</a>
		<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
			<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="width: 100%; font-size: 11.5px;">Line: @duckriders (090-908-9678)</a>
			<a href="https://www.youtube.com/@DUCKRIDERSOFFICIAL" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="width: 100%; border-color: #ba1a1a; color: #ba1a1a !important;">YouTube</a>
		</div>
	</section>

	<script>
		(function () {
			var hero = document.getElementById('drMpHomeHero');
			if (!hero) return;
			var slides = hero.querySelectorAll('.dr-mp-hero-slide');
			var dots = hero.querySelectorAll('.dr-mp-hero-dot');
			var current = 0;
			var timer = null;

			function showSlide(idx) {
				current = (idx + slides.length) % slides.length;
				slides.forEach(function (s, i) { s.classList.toggle('is-active', i === current); });
				dots.forEach(function (d, i) {
					var active = i === current;
					d.classList.toggle('is-active', active);
					d.setAttribute('aria-selected', active ? 'true' : 'false');
				});
			}

			function resetTimer() {
				if (timer) clearInterval(timer);
				timer = setInterval(function () {
					if (window.matchMedia('(max-width: 767.98px) and (orientation: portrait)').matches) {
						showSlide(current + 1);
					}
				}, 5000);
			}

			dots.forEach(function (dot) {
				dot.addEventListener('click', function () {
					showSlide(parseInt(dot.getAttribute('data-dot-index'), 10) || 0);
					resetTimer();
				});
			});

			resetTimer();
		})();
	</script>
@endsection