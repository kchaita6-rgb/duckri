@extends('frontend.layouts.default')
@section('content')

<section class="ftco-section ftco-no-pb pt-4">
	<div class="container">
		<div class="row">
			<div class="col-md-12 text-center py-5">
				<h1 class="f1_color">DUCK RIDERS DEVELOPMENT CO.,LTD.</h1>
				<h2 class="">บริการออกแบบและสร้างเครื่องจักรอัตโนมัติ</h2>
				<div class="dot-1"><i></i></div>
				<p class="font_8 f2_color">WE ARE THE AUTOMATION MACHINE AND CONTROL SYSTEM MAKER. IT HAD BETTER BE AUTOMATIC.</p>
				<p class="font_8"> รับออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ ออกแบบระบบคอนโทรล ตู้คอนโทรล Wiring รับประกอบเครื่องจักรตามแบบ รับผลิตชิ้นส่วนเครื่องจักร ตามแบบ โดยเครื่องจักรที่เราออกแบบก็จะมีลักษณะรูปร่างการทำงานที่แตกต่าง การทำงานที่ต่างกันไป ตามแต่ลูกค้าจะต้องการ</p>
			</div>

			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:120px" src="/frontend/p1.png" alt="Professional">
					</div>
					<div class="media-body">
						<h3 class="heading">We Are Professional</h3>
						<p>เราเป็นผู้เชี่ยวชาญในการออกแบบและผลิตเครื่องจักรอัตโนมัติ.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:120px" src="/frontend/p2.png" alt="Finished On Time">
					</div>
					<div class="media-body">
						<h3 class="heading">Finished On Time</h3>
						<p>มีส่วนร่วมกับสมาชิกในทีมที่ทำงานเสร็จตรงเวลา.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:120px" src="/frontend/p3.png" alt="Superior Quality">
					</div>
					<div class="media-body">
						<h3 class="heading">Superior Quality</h3>
						<p>ที่ตรงตามมาตรฐานคุณภาพที่ผู้ใช้ของเรากำหนด.</p>
					</div>
				</div>
			</div>
			<div class="col-lg-3 ftco-services text-center">
				<div class="media block-6 services">
					<div class="icon d-flex justify-content-center align-items-center mb-4">
						<img class="p-3" style="width:156px" src="/frontend/p4.jpg" alt="Best Service">
					</div>
					<div class="media-body">
						<h3 class="heading">Best Service</h3>
						<p>บริการด้วยใจ เริ่มต้นบนรอยยิ้มและจบลงด้วยความสุขทั้งลูกค้าและทีมงาน</p>
					</div>
				</div>
			</div>

		</div>
	</div>
</section>

<section class="ftco-section ftco-choose ftco-no-pb ftco-no-pt my-4 p-3">
	<div class="container pt-5 p-2">
		<div class="col-md-12 heading-section text-center ftco-animate mb-4">
			<h2 class="m-0">Solutions</h2>
			<p class="m-0">เครื่องจักร</p>
			<div class="dot-1"><i></i></div>
		</div>
		@foreach($solutions as $key=>$value)
			@if(($key % 2) == 0)
				<div class="mySlides animate-fading">
					<div class="row animate-fading align-items-center">
						<div class="col-md-4 col-lg-3 text-center">
							<img class="p-3 img-fluid" style="max-height: 250px; object-fit: contain;" src="/backend/img/solutions/solution_{{ $value->id }}/{{ $value->img }}" alt="{{ $value->name }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
						</div>
						<div class="col-md-8 col-lg-9">
							<div class="py-3 py-md-4">
								<h2 class="mb-3">{{ $value->name }}</h2>
								<p class="text-secondary" style="line-height: 1.6;">{{ $value->about }}</p>
								<p><a href="/solution/{{ $value->id }}" class="btn btn-white px-4 py-3 shadow-sm">ขอใบเสนอราคา</a></p>
							</div>
						</div>
					</div>
				</div>
			@else
				<div class="mySlides animate-fading">
					<div class="row align-items-center">
						<div class="col-md-8 col-lg-9 order-2 order-md-1">
							<div class="py-3 py-md-4">
								<h2 class="mb-3">{{ $value->name }}</h2>
								<p class="text-secondary" style="line-height: 1.6;">{{ $value->about }}</p>
								<p><a href="/solution/{{ $value->id }}" class="btn btn-white px-4 py-3 shadow-sm">ขอใบเสนอราคา</a></p>
							</div>
						</div>
						<div class="col-md-4 col-lg-3 text-center order-1 order-md-2">
							<img class="p-3 img-fluid" style="max-height: 250px; object-fit: contain;" src="/backend/img/solutions/solution_{{ $value->id }}/{{ $value->img }}" alt="{{ $value->name }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
						</div>
					</div>
				</div>
			@endif
		@endforeach

		<div class="row mt-4">
			<div class="col-12 text-center">
				<button class="w3-button w3-light-grey" onclick="plusDivs(-1)">❮ Prev</button>
				<button class="w3-button w3-light-grey" onclick="plusDivs(1)">Next ❯</button>
			</div>
		</div>
	</div>
</section>


{{-- [ชั่วคราว: นำแบนเนอร์แบรนด์ TOYO Robotics และ FujiMAC ออกจากหน้าแรกตามคำขอ]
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
					<a href="/products?type=toyo_robotics" title="TOYO Robotics High Precision Linear Actuators &amp; Automation" class="d-block brand-banner-link">
						<picture>
							<source srcset="/frontend/img/banner_toyo_robotics.webp" type="image/webp">
							<img src="/frontend/img/banner_toyo_robotics.jpg" alt="TOYO Robotics Linear Actuators - บอลสกรูและกระบอกสูบไฟฟ้าอุตสาหกรรม" class="img-fluid w-100 brand-banner-img" style="aspect-ratio: 1375 / 617; object-fit: cover; display: block; border-radius: 8px;">
						</picture>
					</a>
				</div>
			</div>

			<!-- FujiMAC Banner -->
			<div class="col-12 mb-4 ftco-animate">
				<div class="brand-banner-box shadow-sm rounded overflow-hidden">
					<a href="/products?type=fujimac" title="FujiMAC Made in Japan Diaphragm Air Pumps" class="d-block brand-banner-link">
						<picture>
							<source srcset="/frontend/img/banner_fujimac.webp" type="image/webp">
							<img src="/frontend/img/banner_fujimac.jpg" alt="FujiMAC Diaphragm Air Pumps - เครื่องเติมอากาศ ปั๊มลมไดอะแฟรม ผลิตในประเทศญี่ปุ่น" class="img-fluid w-100 brand-banner-img" style="aspect-ratio: 1375 / 617; object-fit: cover; display: block; border-radius: 8px;">
						</picture>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
--}}

<section class="ftco-section bg-light py-4">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-2">
			<div class="col-md-12 heading-section text-center ftco-animate mb-4">
				<h2 class="m-0">Best seller</h2>
				<p class="m-0">สินค้าขายดี</p>
				<div class="dot-1"><i></i></div>
			</div>
			@foreach($product as $item)
				@php
					$itemId = (int) ($item['id'] ?? 0);
					$itemName = $item['name'] ?? '';
					$origPrice = (float) ($item['original_price'] ?? 0);
					$salePrice = (float) ($item['sale_price'] ?? 0);
					$isToyoItem = ($itemId >= 49 && $itemId <= 54) || stripos($itemName, 'TOYO') !== false || stripos($itemName, 'GTH') !== false || stripos($itemName, 'ETH') !== false || stripos($itemName, 'ETB') !== false || stripos($itemName, 'CGTH') !== false || stripos($itemName, 'CHG2') !== false || stripos($itemName, 'Rod Type') !== false;
					$isFujimacItem = !$isToyoItem && (($itemId >= 40 && $itemId <= 48) || stripos($itemName, 'FujiMAC') !== false);
					$isNoPriceItem = $isToyoItem || $isFujimacItem || $salePrice <= 0;
				@endphp
				<div class="col-6 col-md-4 mb-4 d-flex align-items-stretch">
					<div class="product-card-wrap w-100">
						<a target="_blank" href="/product/{{ $itemId }}" class="product-link-area">
							<div class="product-img-box">
								<img class="img-fluid" src="/backend/img/products/product_{{ $itemId }}/product_image_{{ $itemId }}/{{ $item['img'] }}" alt="{{ $itemName }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
							</div>
							<p class="product-title-text mb-0 text-center">{{ $itemName }}</p>
						</a>
						
						<div class="product-price-section text-center">
							@if($isNoPriceItem)
								@if(!$isToyoItem)
									<span class="badge badge-warning px-3 py-2" style="font-size: 0.85rem; background-color: #ffa45c; color: #fff; border-radius: 20px; font-weight: 500;">จัดส่งสินค้าใน 1 - 2 วัน</span>
								@else
									<p class="mb-0 text-muted" style="font-size: 0.85rem;">ติดต่อสอบถามราคา</p>
								@endif
							@else
								@if($origPrice != $salePrice)
									<p class="mb-0 text-center"><span class="mr-2 price-dc">{{ $item['original_price'] }} THB</span></p>
								@else
									<p class="mb-0 text-center" style="visibility: hidden;"><span class="mr-2 price-dc">&nbsp;</span></p>
								@endif
								<p class="mb-0 text-center h5 font-weight-bold" style="color: #222;">{{ $item['sale_price'] }} THB</p>
							@endif
						</div>

						<div class="product-btn-section text-center mt-2">
							@if($isNoPriceItem)
								<a target="_blank" href="/product/{{ $itemId }}" class="btn btn-dark btn-sm text-center color-main px-3 btn-add-cart">
									<i class="ion-ios-information-circle-outline mr-1"></i>
									<b>ดูรายละเอียด</b>
								</a>
							@else
								<button type="button" class="btn btn-dark btn-sm text-center color-main px-3 btn-add-cart" onclick="addToCartAjax({{ $itemId }}, this, event)">
									<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart mr-1" viewBox="0 0 16 16">
										<path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>
									</svg>
									<b>Add to Cart</b>
								</button>
							@endif
						</div>
					</div>
				</div>
			@endforeach
		</div>
	</div>
</section>

<section class="ftco-section bg-light py-4">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-3">
			<div class="col-md-12 heading-section text-center ftco-animate mb-4 pb-3">
				<h2 class="m-0">Blogs</h2>
				<p class="m-0">บทความ</p>
				<div class="dot-1"><i></i></div>
			</div>

			<div class="col-lg-12 ftco-animate">
				<div class="row">
					@foreach($blogs as $key=>$value)
					<div class="col-md-12 blog-item-row mb-4 pb-4">
						<div class="row align-items-center w-100 mx-0">
							<div class="col-md-4 col-lg-3 text-center mb-3 mb-md-0">
								<a href="/blog/{{ $value->id }}" class="d-inline-block blog-img-wrap">
									@if(!empty($value->img))
										<img src="/backend/img/blogs/blog_{{ $value->id }}/{{ $value->img }}" alt="{{ $value->title }}" class="img-fluid blog-thumb" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
									@else
										<img src="/frontend/img/p12.png" alt="{{ $value->title }}" class="img-fluid blog-thumb">
									@endif
								</a>
							</div>
							<div class="col-md-8 col-lg-9">
								<div class="text d-block pl-md-4">
									<div class="meta mb-2">
										<span class="f_stylt1" style="color: #888; font-size: 0.9rem;">Date : {{ $value->created_at }}</span>
									</div>
									<h2 class="heading f_stylt2 blog-title mb-2">
										<a href="/blog/{{ $value->id }}" style="color: #212529; text-decoration: none;">{{ $value->title }}</a>
									</h2>
									<p class="blog-desc mb-3" style="color: #555; line-height: 1.65; font-size: 0.95rem;">{{ $value->description }}</p>
									<p class="mb-0"><a href="/blog/{{ $value->id }}" class="btn btn-primary py-2 px-3 btn-readmore">อ่านต่อ...</a></p>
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

<section class="ftco-section py-5">
	<div class="container">
		<div class="row justify-content-center mb-3 pb-3">
			<div class="col-md-12 heading-section text-center ftco-animate pb-3">
				<h2 class="mb-4">Highlight products</h2>
				<div class="dot-1"><i></i></div>
				<p style="max-width: 900px; margin: 0 auto; line-height: 1.7; color: #666;">
					We are specialist in Automation Machine, CNC Pipe Bender Machine, Auto Brazing Machine, Pallet Free Flow
					Conveyor and Pallet Return Lifter
					We are OEM Education Training Kit for PLC, HMI, Servo Motor, DC Motor, Inverter, Pneumatic, Conveyor, Camera
					and etc.
				</p>
			</div>

			<div class="col-md-6 heading-section text-center ftco-animate mb-4">
				<div class="highlight-img-container mb-3">
					<img class="img-fluid" src="/frontend/img/hl1.png" alt="The focused industries">
				</div>
				<h3 class="mb-2" style="font-size: 1.3rem; font-weight: 600;">The focused industries</h3>
				<p class="text-muted">Air Condition, Air Compressor and Automotive</p>
			</div>

			<div class="col-md-6 heading-section text-center ftco-animate mb-4">
				<div class="highlight-img-container mb-3">
					<img class="img-fluid" src="/frontend/img/hl2.png" alt="Applications">
				</div>
				<h3 class="mb-2" style="font-size: 1.3rem; font-weight: 600;">Applications</h3>
				<p class="text-muted">Auto Brazing Machine and Made to Order Special Machine</p>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section ftco-counter bg-light img" id="section-counter" style="background-image: url(/frontend/images/bg_4.jpg);">
	<div class="container">
		<div class="row justify-content-center py-5">
			<div class="col-md-10">
				<div class="row">
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="10000">0</strong>
								<span>Happy Customers</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="100">0</strong>
								<span>Branches</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="1000">0</strong>
								<span>Partner</span>
							</div>
						</div>
					</div>
					<div class="col-md-3 d-flex justify-content-center counter-wrap ftco-animate">
						<div class="block-18 text-center">
							<div class="text">
								<strong class="number" data-number="100">0</strong>
								<span>Awards</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="ftco-section-parallax">
	<div class="parallax-img d-flex align-items-center">
		<div class="container">
			<div class="row d-flex justify-content-center py-5">
				<div class="col-md-7 text-center heading-section ftco-animate">
					<h2>Follow us on / ติดตามเราได้ที่</h2>
					<div class="row d-flex justify-content-center mt-4">
						<div class="col-md-8 text-center">
							<a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer" class="btn btn-primary py-3 px-4 shadow-sm" style="border-radius: 30px; font-size: 1.1rem; display: inline-flex; align-items: center; justify-content: center;">
								<i class="fa fa-facebook-square mr-2" style="font-size: 1.5rem;"></i> facebook.com/DuckRiders
							</a>
							<div class="mt-3">
								<a href="https://lin.ee/K5zaQxBb" target="_blank" rel="noopener noreferrer" class="btn btn-outline-success py-2 px-3 mx-1" style="border-radius: 20px;">
									<i class="fa fa-comment mr-1"></i> Line: @duckriders
								</a>
								<a href="https://www.youtube.com/@DUCKRIDERSOFFICIAL" target="_blank" rel="noopener noreferrer" class="btn btn-outline-danger py-2 px-3 mx-1" style="border-radius: 20px;">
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
	.product-card-wrap {
		display: flex;
		flex-direction: column;
		justify-content: space-between;
		height: 100%;
		padding: 10px;
		transition: transform 0.25s ease;
	}
	.product-card-wrap:hover {
		transform: translateY(-4px);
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
		color: #ffa45c !important;
		font-size: 0.95rem;
		font-weight: 500;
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

<script>
	var slideIndex = 1;
	showDivs(slideIndex);

	function plusDivs(n) {
		showDivs(slideIndex += n);
	}

	function currentDiv(n) {
		showDivs(slideIndex = n);
	}

	setInterval(function() {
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
