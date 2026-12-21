{{-- หน้ารวมสินค้าและแคตตาล็อก (Products Catalog) — มี SEO Meta/Schema กรองหมวดหมู่/แบรนด์ ค้นหาสินค้า การ์ดข้อมูลแบรนด์ FujiMAC และ TOYO Robotics และระบบแบ่งหน้า (รองรับ Desktop และ Mobile Portrait) --}}
@php
	$selectedType = strtolower(request('type') ?? request('category') ?? request('brand') ?? '');
	$isFujiMacSelected = ($selectedType === 'fujimac');
	$isToyoSelected = ($selectedType === 'toyo_robotics');

	if (dr_is_en()) {
		$productsTitle = $isFujiMacSelected
			? 'Genuine FujiMAC Air Pumps (40RⅡ–300RⅡ) In Stock | Duck Riders'
			: ($isToyoSelected
				? 'TOYO Robotics Electric Actuators, Ball Screws & Cylinders | Duck Riders'
				: 'Industrial Automation Products & FujiMAC Air Pumps | Duck Riders');

		$productsDesc = $isFujiMacSelected
			? 'Authorized supplier of Made-in-Japan FujiMAC diaphragm air pumps (40RⅡ–300RⅡ). Ready local stock, fast quotation, genuine spare parts, and engineering support by Duck Riders.'
			: ($isToyoSelected
				? 'TOYO Robotics Electric Actuators (GTH, ETH, ETB, Rod Type, CGTH, CHG2) with micron-level precision. Ready stock and custom integration by Duck Riders.'
				: 'Shop industrial automation components, FujiMAC diaphragm air pumps, TOYO Robotics actuators, sensors, inverters, and machine spare parts from Duck Riders.');
	} else {
		$productsTitle = $isFujiMacSelected
			? 'ปั๊มลม FujiMAC ของแท้ ทุกรุ่น (40RⅡ–300RⅡ) มีสต็อกพร้อมส่ง | Duck Riders'
			: ($isToyoSelected
				? 'TOYO Robotics Electric Actuator บอลสกรู กระบอกสูบไฟฟ้า มีสต็อกพร้อมส่ง | Duck Riders'
				: 'สินค้าและอุปกรณ์อุตสาหกรรม | ปั๊มลมไดอะแฟรม FujiMAC | Duck Riders');

		$productsDesc = $isFujiMacSelected
			? 'จำหน่ายเครื่องเติมอากาศและปั๊มลมไดอะแฟรม FujiMAC (Made in Japan) ทุกรุ่น มีสต็อกพร้อมส่ง ออกใบเสนอราคาไว พร้อมทีมวิศวกรให้คำปรึกษาและบริการอะไหล่แท้โดย Duck Riders'
			: ($isToyoSelected
				? 'ตัวแทนจำหน่าย TOYO Robotics Electric Actuator (GTH, ETH, ETB, Rod Type, CGTH, CHG2) ความแม่นยำสูงระดับไมครอน มีสต็อกพร้อมส่ง ทีมวิศวกรให้คำปรึกษาและออกแบบระบบโดย Duck Riders'
				: 'รวมสินค้าและอุปกรณ์ระบบอัตโนมัติอุตสาหกรรม ปั๊มลมระบบไดอะแฟรม FujiMAC เครื่องเติมอากาศ เซนเซอร์ อินเวอร์เตอร์ และอะไหล่เครื่องจักร โดย Duck Riders');
	}

	$productsCanonical = $isFujiMacSelected
		? 'https://www.duckriders.co.th/products?type=fujimac'
		: ($isToyoSelected
			? 'https://www.duckriders.co.th/products?type=toyo_robotics'
			: 'https://www.duckriders.co.th/products');

	$productsOgImg = $isFujiMacSelected
		? 'https://www.duckriders.co.th/backend/img/products/product_40/product_image_40/fujimac_40r2_thumb.png'
		: ($isToyoSelected
			? 'https://www.duckriders.co.th/backend/img/products/product_49/product_image_49/GTH8@2x.webp'
			: 'https://www.duckriders.co.th/frontend/img/bg_title.webp');

	$productsSchema = [
		'@context' => 'https://schema.org',
		'@graph' => [
			[
				'@type' => 'CollectionPage',
				'name' => $productsTitle,
				'description' => $productsDesc,
				'url' => $productsCanonical,
			],
			[
				'@type' => 'BreadcrumbList',
				'itemListElement' => [
					[
						'@type' => 'ListItem',
						'position' => 1,
						'name' => __('frontend.nav.home'),
						'item' => 'https://www.duckriders.co.th/',
					],
					[
						'@type' => 'ListItem',
						'position' => 2,
						'name' => $isFujiMacSelected ? 'FujiMAC Air Pumps' : ($isToyoSelected ? 'TOYO Robotics' : __('catalog.products.all_products')),
						'item' => $productsCanonical,
					],
				],
			],
		],
	];
@endphp
{{-- ตั้งค่า SEO Meta Tags และ JSON-LD Schema สำหรับหน้าแคตตาล็อกสินค้า --}}
@extends('frontend.layouts.default')
@section('title', $productsTitle)
@section('meta_description', $productsDesc)
@section('canonical')
	<link rel="canonical" href="{{ $productsCanonical }}" />
	<meta property="og:title" content="{{ $productsTitle }}" />
	<meta property="og:description" content="{{ $productsDesc }}" />
	<meta property="og:url" content="{{ $productsCanonical }}" />
	<meta property="og:image" content="{{ $productsOgImg }}" />
	<meta property="og:type" content="website" />
	<meta property="og:site_name" content="Duck Riders Development Co., Ltd." />
@endsection
@section('schema')
	<script type="application/ld+json">{!! json_encode($productsSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
@endsection

@section('content')
	<style>
		.page-title {
			font-size: 1.5em;
			color: #444444;
			margin: 0px;
		}

		.shop-control-bar {
			display: flex;
			/* justify-content: flex-end; */
			align-items: center;
			font-size: 0.938em;
			border-bottom: 1px solid #ebebeb;
			padding-bottom: 0.2em;
			margin-bottom: 10px;
			flex-wrap: wrap;
		}

		.f_2em {
			font-size: 1em;
		}

		.sidebar-box-2 .heading {
			padding: 8px 12px !important;
			overflow: hidden;
		}

		.head_menu {
			padding: 0;
			flex-shrink: 0;
			margin-left: 8px;
		}

		.head_menu span {
			display: inline-block;
			border-radius: 6px;
			background: #f5f5f5;
			color: #222;
			padding: 4px 10px;
			font-size: 0.8rem;
			line-height: 1.4;
			white-space: nowrap;
			box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
		}

		.sidebar-box-2 .span_deactive {
			/* background-color: #ffa65fbd; */
		}

		.sidebar-box-2 .active .span_deactive {
			/* background-color: #f5f5f5; */
		}

		.heading-fujimac,
		.heading-fujimac.active,
		.heading-fujimac:hover {
			background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important;
			color: #1a1a1a !important;
		}

		.heading-toyo,
		.heading-toyo.active,
		.heading-toyo:hover {
			background: linear-gradient(90deg, #ffe0cc 0%, #ffd0b0 50%, #ffc499 100%) !important;
			color: #1a1a1a !important;
			cursor: pointer !important;
		}

		.search {
			position: relative;
			box-shadow: 0 0 40px rgba(51, 51, 51, .1);

		}

		.search input {

			height: 60px;
			text-indent: 25px;
			border: 2px solid #d6d4d4;


		}


		.search input:focus {

			box-shadow: none;
			border: 2px solid #d5d5d5;


		}

		.search .fa-search {

			position: absolute;
			top: 20px;
			left: 16px;

		}

		.search button {

			position: absolute;
			top: 5px;
			right: 5px;
			height: 50px;
			width: 110px;
			background: blue;

		}

		.hide {
			display: none;
		}

		/* Mobile Collapsible Sidebar & Motion */
		.mobile-sidebar-toggle-bar {
			display: none;
		}

		.sidebar-box-2 ul li a.active-sub {
			color: #e67e22 !important;
			font-weight: 600;
		}

		@keyframes subListReveal {
			from {
				opacity: 0;
				transform: translateY(-4px);
			}
			to {
				opacity: 1;
				transform: translateY(0);
			}
		}

		.sidebar-box-2 ul:not(.hide) {
			animation: subListReveal 0.24s cubic-bezier(0.22, 1, 0.36, 1) forwards;
		}

		@media (max-width: 767.98px) {
			.mobile-sidebar-toggle-bar {
				display: flex;
				align-items: center;
				justify-content: space-between;
				width: 100%;
				background: #ffffff;
				border: 1px solid #e2e8f0;
				border-left: 4px solid #ffa45c;
				border-radius: 10px;
				padding: 10px 14px;
				margin-bottom: 12px;
				box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
				cursor: pointer;
				text-align: left;
				transition: border-color 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease;
			}

			.mobile-sidebar-toggle-bar:active {
				transform: scale(0.99);
			}

			.mobile-sidebar-toggle-bar.is-open {
				border-color: #ffa45c;
				box-shadow: 0 4px 14px rgba(255, 164, 92, 0.18);
			}

			.mobile-toggle-info {
				display: flex;
				flex-direction: column;
				min-width: 0;
				flex: 1;
				padding-right: 10px;
			}

			.mobile-toggle-kicker {
				font-size: 0.72rem;
				color: #64748b;
				line-height: 1.2;
				margin-bottom: 2px;
			}

			.mobile-toggle-current {
				font-size: 0.88rem;
				font-weight: 600;
				color: #1e293b;
				display: -webkit-box;
				-webkit-line-clamp: 2;
				-webkit-box-orient: vertical;
				overflow: hidden;
				line-height: 1.3;
			}

			.toggle-action-pill {
				display: inline-flex;
				align-items: center;
				gap: 6px;
				flex-shrink: 0;
				background: #fff7ed;
				color: #c2410c;
				border: 1px solid #fed7aa;
				border-radius: 999px;
				padding: 5px 12px;
				font-size: 0.78rem;
				font-weight: 600;
				transition: background-color 0.2s ease, color 0.2s ease;
			}

			.mobile-sidebar-toggle-bar.is-open .toggle-action-pill {
				background: #c2410c;
				color: #ffffff;
				border-color: #c2410c;
			}

			.toggle-chevron {
				display: inline-block;
				transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1);
				font-size: 0.9rem;
				line-height: 1;
			}

			.mobile-sidebar-toggle-bar.is-open .toggle-chevron {
				transform: rotate(180deg);
			}

			.mobile-sidebar-drawer {
				display: grid;
				grid-template-rows: 0fr;
				opacity: 0;
				transform: translateY(-6px);
				margin-bottom: 0;
				pointer-events: none;
				transition:
					grid-template-rows 0.36s cubic-bezier(0.22, 1, 0.36, 1),
					opacity 0.26s ease,
					transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
					margin-bottom 0.36s cubic-bezier(0.22, 1, 0.36, 1);
			}

			.mobile-sidebar-drawer.is-open {
				grid-template-rows: 1fr;
				opacity: 1;
				transform: translateY(0);
				margin-bottom: 14px;
				pointer-events: auto;
			}

			.mobile-sidebar-drawer-inner {
				overflow: hidden;
			}

			.sidebar-box-2 {
				margin-bottom: 10px;
			}

			.sidebar-box-2 .heading {
				margin-bottom: 6px !important;
			}

			.sidebar-box-2 ul li {
				padding: 8px 10px;
			}

			/* Mobile Page Layout & 2-Column Product Grid */
			.ftco-section {
				padding-top: 14px !important;
				padding-bottom: 28px !important;
			}

			.breadcrumb {
				padding: 8px 12px;
				margin-bottom: 10px;
				font-size: 0.8rem;
				border-radius: 8px;
			}

			.search-form .form-group {
				margin-bottom: 10px;
			}

			.search-form .form-group input {
				height: 44px;
				font-size: 0.85rem;
				border-radius: 10px;
				border-color: #cbd5e1;
				padding-left: 14px;
				padding-right: 42px;
			}

			.search-form .icon {
				right: 6px;
				padding: 10px !important;
			}

			.shop-control-bar {
				margin-bottom: 12px;
				padding-bottom: 6px;
			}

			.page-title {
				font-size: 1.15rem;
				font-weight: 600;
				line-height: 1.35;
			}

			.fujimac-info-box {
				padding: 14px 16px;
				margin-bottom: 14px;
				border-radius: 10px;
			}

			.fujimac-card-title {
				font-size: 1.05rem;
				margin-bottom: 8px;
			}

			.fujimac-card-desc,
			.fujimac-card-subdesc {
				font-size: 0.84rem;
				line-height: 1.6;
				text-align: left;
			}

			#main_products {
				margin-left: -6px;
				margin-right: -6px;
			}

			#main_products > [class*="col-"] {
				padding-left: 6px;
				padding-right: 6px;
				display: flex;
			}

			#main_products .product {
				display: flex;
				flex-direction: column;
				width: 100%;
				margin-bottom: 12px;
				border-radius: 10px;
				border: 1px solid #e2e8f0;
				background: #ffffff;
				overflow: hidden;
				box-shadow: 0 2px 8px rgba(0, 0, 0, 0.04);
			}

			#main_products .product .img-prod {
				padding: 8px;
				background: #ffffff;
			}

			#main_products .img-product {
				min-height: 115px;
				max-height: 115px;
				width: 100%;
				object-fit: contain;
			}

			#main_products .product .img-prod span.status {
				top: 6px;
				left: 0;
				padding: 2px 8px;
				font-size: 0.72rem;
				border-radius: 0 4px 4px 0;
			}

			#main_products .product .text {
				padding: 10px 8px 12px !important;
				display: flex;
				flex-direction: column;
				flex: 1;
				justify-content: space-between;
			}

			#main_products .product .text h3 {
				font-size: 0.82rem;
				line-height: 1.35;
				letter-spacing: 0.2px;
				margin-bottom: 6px;
				display: -webkit-box;
				-webkit-line-clamp: 2;
				-webkit-box-orient: vertical;
				overflow: hidden;
			}

			#main_products .product .text p.price {
				font-size: 0.84rem;
				margin-bottom: 6px !important;
			}

			#main_products .product .text .badge {
				font-size: 0.7rem !important;
				padding: 4px 8px !important;
				white-space: normal;
				line-height: 1.25;
			}

			#main_products .product .text .btn-sm {
				width: 100%;
				font-size: 0.76rem;
				padding: 6px 8px;
				border-radius: 6px;
				display: inline-flex;
				align-items: center;
				justify-content: center;
				gap: 4px;
			}
		}

		@media (prefers-reduced-motion: reduce) {
			.mobile-sidebar-drawer,
			.toggle-chevron,
			.sidebar-box-2 ul:not(.hide) {
				transition: none !important;
				animation: none !important;
			}
		}

		/* FujiMAC Brand Card Styles */
		.fujimac-info-box {
			background: #ffffff;
			border: 1px solid #e2e8f0;
			border-radius: 12px;
			padding: 22px 24px;
			margin-bottom: 25px;
			box-shadow: 0 4px 20px rgba(0, 0, 0, 0.04);
		}

		.fujimac-card-title {
			font-size: 1.3rem;
			font-weight: 700;
			color: #1e293b;
			margin-bottom: 12px;
			line-height: 1.4;
		}

		.fujimac-card-desc {
			font-size: 0.94rem;
			line-height: 1.75;
			color: #475569;
			margin-bottom: 10px;
			text-align: justify;
		}

		@media (max-width: 991.98px) {
			.fujimac-card-desc {
				text-align: left;
			}
			#main_products .btn-add-cart,
			#main_products .btn {
				min-height: 44px;
				display: inline-flex;
				align-items: center;
				justify-content: center;
			}
		}

		@media (max-width: 767.98px) {
			.fujimac-info-box.is-collapsed-mobile .fujimac-card-desc,
			.fujimac-info-box.is-collapsed-mobile .fujimac-card-subdesc,
			.fujimac-info-box.is-collapsed-mobile ul,
			.fujimac-info-box.is-collapsed-mobile h3 {
				display: none;
			}
			.fujimac-mobile-toggle-btn {
				display: inline-flex !important;
				align-items: center;
				justify-content: center;
				min-height: 40px;
				margin-top: 8px;
				padding: 6px 14px;
				font-size: 0.85rem;
				font-weight: 600;
				color: #c2410c;
				background: #fff7ed;
				border: 1px solid #fed7aa;
				border-radius: 999px;
				cursor: pointer;
			}
		}

		.fujimac-mobile-toggle-btn {
			display: none;
		}

		.fujimac-card-subdesc {
			font-size: 0.92rem;
			line-height: 1.7;
			color: #64748b;
			margin-bottom: 12px;
		}

		.fujimac-card-badges {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
		}

		.fujimac-badge {
			display: inline-flex;
			align-items: center;
			background: #f8fafc;
			color: #334155;
			border: 1px solid #e2e8f0;
			border-radius: 20px;
			padding: 4px 12px;
			font-size: 0.82rem;
			font-weight: 500;
		}
	</style>

	<?php
	$index_brand = -1;

	$index = 0;
	//Define
	$typeNmae = [];
	$typeId = [];
	$typeStyle = [];
	$data = [];
	$product_list = [];

	// Resolve optional DB custom sidebar styles for FujiMAC & TOYO
	$fujimacDbStyle = '';
	$toyoDbStyle = '';
	if (isset($product_type)) {
		foreach ($product_type as $ptRow) {
			$ptRawLower = strtolower(trim((string) ($ptRow->raw_name ?? $ptRow->name ?? '')));
			$ptCleanStyle = \App\Models\product_type::sanitizeSidebarStyle($ptRow->sidebar_style ?? '');
			if ($ptRawLower === 'fujimac' && $ptCleanStyle !== '') {
				$fujimacDbStyle = $ptCleanStyle;
			} elseif (strpos($ptRawLower, 'toyo') !== false && $ptCleanStyle !== '') {
				$toyoDbStyle = $ptCleanStyle;
			}
		}
	}

	//Menu
	//Index 0
	$typeNmae[] = __('catalog.products.all_products');
	$typeId[] = 'All';
	$typeStyle[] = '';
	$data[$index] = [];
	$product_list[$index] = [];
	$index++;

	//Index 1
	// $typeNmae[] = "สินค้าใหม่ (New product)"; 
	// $typeId[] = 'New'; 
	// $data[$index] = [];
	// $product_list[$index] = [];
	// $index++;

	/*
	//Preserved old Brands code (Hidden as requested)
	$index_brand = 1;
	$typeNmae[] = "แบรนด์ (Brands)"; 
	$typeId[] = 'Brands'; //2
	$data[$index] = [];
	$product_list[$index] = [];
	// foreach($product_brand as $item){
	// 	$data[$index][] = $item->name;
	// }
	$index++;
	*/

	// Category 'FujiMAC'
	$fujimac_index = $index;
	$typeNmae[] = 'FujiMAC - ' . __('catalog.products.fujimac_sidebar_sub');
	$typeId[] = 'fujimac';
	$typeStyle[] = $fujimacDbStyle;
	$fujimacDefs = [
		40 => [90, 'FujiMAC 40RⅡ', 'fujimac_40r2_thumb.png', 'เครื่องเติมอากาศ ปั๊มลมระบบไดอะแฟรม FujiMAC 40RⅡ คุณภาพสูง ประหยัดพลังงาน ทนทาน และเสียงเงียบ ผลิตในประเทศญี่ปุ่น'],
		41 => [91, 'FujiMAC 60RⅡ', 'MAC60RII.png', 'เครื่องเติมอากาศ MAC60RII Production with high quality materials, Made in JAPAN อัตราลม 60L/min แรงดัน 15 Kpa กำลังไฟฟ้า 35 W ระดับเสียง 35 db'],
		42 => [92, 'FujiMAC 80RⅡ', 'MAC80RII.png', 'เครื่องเติมอากาศ MAC80RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 80L/min แรงดัน 15 Kpa กำลังไฟฟ้า 49 W ระดับเสียง 36 db'],
		43 => [93, 'FujiMAC 100RⅡ', 'MAC100RII.png', 'เครื่องเติมอากาศ MAC100RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 100L/min แรงดัน 18 Kpa กำลังไฟฟ้า 68 W ระดับเสียง 39 db'],
		44 => [94, 'FujiMAC 120RⅡ', 'MAC120RII.png', 'เครื่องเติมอากาศ MAC120RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 120L/min แรงดัน 18 Kpa กำลังไฟฟ้า 86 W ระดับเสียง 39 db'],
		45 => [95, 'FujiMAC 150RⅡ', 'MAC150RII.png', 'เครื่องเติมอากาศ MAC150RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 150L/min แรงดัน 20 kPa กำลังไฟฟ้า 100 W ระดับเสียง 41 db'],
		46 => [96, 'FujiMAC 200RⅡ', 'MAC200RII.png', 'เครื่องเติมอากาศ MAC200RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 200L/min แรงดัน 20 kPa กำลังไฟฟ้า 140 W ระดับเสียง 43 db'],
		47 => [97, 'FujiMAC 250RⅡ', 'MAC250RII.png', 'เครื่องเติมอากาศ MAC250RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 250L/min แรงดัน 20 kPa กำลังไฟฟ้า 186 W ระดับเสียง 48 db'],
		48 => [98, 'FujiMAC 300RⅡ', 'MAC300RII.png', 'เครื่องเติมอากาศ MAC300RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 300L/min แรงดัน 20 kPa กำลังไฟฟ้า 250 W ระดับเสียง 50 db'],
	];
	$data[$index] = []; // Subcategories: None (แสดงเฉพาะหมวดหมู่หลัก FujiMAC)
	$product_list[$index] = [];
	$index++;

	// Category 'TOYO Robotics' right below FujiMAC
	$toyo_index = $index;
	$typeNmae[] = 'TOYO Robotics - ' . __('catalog.products.toyo_sidebar_sub');
	$typeId[] = 'toyo_robotics';
	$typeStyle[] = $toyoDbStyle;
	$toyoDefs = [
		49 => [99, 'GTH Series Ball Screw Actuator', 'GTH8@2x.webp', 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก'],
		50 => [100, 'ETH Series Ball Screw Actuator', 'ETH.webp', 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐาน TOYO ETH Series โครงสร้างทนทาน สำหรับงานประกอบและวางตำแหน่ง'],
		51 => [101, 'Rod Type Actuator (Electric Piston Actuator)', 'Y-SERIES.png', 'กระบอกสูบไฟฟ้าลิเนียร์แอคชูเอเตอร์แบบแท่งลูกสูบ Rod Type Actuator ระยะชัก 50-600 มม. รับน้ำหนักสูงสุด 40 กก.'],
		52 => [102, 'ETB Series Belt Drive Actuators', 'ETB14M@2x.webp', 'แอคชูเอเตอร์ระบบสายพานความเร็วสูง ระยะชักยาวพิเศษ TOYO ETB Series ความเร็วสูงสุด 5000 มม./วินาที'],
		53 => [103, 'CGTH Series Motor Integrated Actuators', 'CGTH5@2x.webp', 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน'],
		54 => [104, 'CHG2 Series Electric Gripper', 'CHG2@2x.webp', 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.'],
	];
	$data[$index] = [
		99 => ['id' => 99, 'name' => 'GTH Series'],
		100 => ['id' => 100, 'name' => 'ETH Series'],
		101 => ['id' => 101, 'name' => 'Rod Type Actuator'],
		102 => ['id' => 102, 'name' => 'ETB Series'],
		103 => ['id' => 103, 'name' => 'CGTH Series'],
		104 => ['id' => 104, 'name' => 'CHG2 Series'],
	];
	$product_list[$index] = [];
	$index++;

	// Map existing DB products and build FujiMAC 40..48 and TOYO 49..54 in order
	$existingById = [];
	$otherProducts = [];
	if (isset($product)) {
		foreach ($product as $pItem) {
			if (isset($pItem->id) && (isset($fujimacDefs[$pItem->id]) || isset($toyoDefs[$pItem->id]))) {
				$existingById[$pItem->id] = $pItem;
			} else {
				$otherProducts[] = $pItem;
			}
		}
	}
	$localizeProductItem = function ($itemP) {
		if (!is_object($itemP)) {
			return $itemP;
		}
		$clone = clone $itemP;
		$clone->name_th = $itemP->name ?? '';
		$clone->name = dr_t_field($itemP, 'name');
		$clone->about = dr_t_field($itemP, 'about');
		if (isset($itemP->product_type_name)) {
			$clone->product_type_name = dr_t_field($itemP, 'product_type_name');
		}
		if (isset($itemP->product_category_name)) {
			$clone->product_category_name = dr_t_field($itemP, 'product_category_name');
		}
		if (isset($itemP->product_brand_name)) {
			$clone->product_brand_name = dr_t_field($itemP, 'product_brand_name');
		}
		return $clone;
	};

	foreach ($fujimacDefs as $fid => $fdef) {
		if (isset($existingById[$fid])) {
			$itemObj = $localizeProductItem($existingById[$fid]);
		} else {
			$itemObj = (object) [
				'id' => $fid,
				'original_price' => 0,
				'sale_price' => 0,
				'name' => $fdef[1],
				'created_at' => date('Y-m-d H:i:s'),
				'product_type_id' => 17,
				'product_type_name' => 'FujiMAC',
				'product_category_id' => $fdef[0],
				'product_category_name' => $fdef[1],
				'product_brand_id' => 60,
				'product_brand_name' => 'FujiMAC',
				'img' => $fdef[2],
				'about' => $fdef[3],
				'description' => '<p>' . $fdef[3] . '</p>'
			];
		}
		$product_list[$fujimac_index][] = $itemObj;
	}

	foreach ($toyoDefs as $tid => $tdef) {
		if (isset($existingById[$tid])) {
			$itemObj = $localizeProductItem($existingById[$tid]);
		} else {
			$itemObj = (object) [
				'id' => $tid,
				'original_price' => 0,
				'sale_price' => 0,
				'name' => $tdef[1],
				'created_at' => date('Y-m-d H:i:s'),
				'product_type_id' => 18,
				'product_type_name' => 'TOYO Robotics',
				'product_category_id' => $tdef[0],
				'product_category_name' => $data[$toyo_index][$tdef[0]]['name'],
				'product_brand_id' => 61,
				'product_brand_name' => 'TOYO Robotics',
				'img' => $tdef[2],
				'about' => $tdef[3],
				'description' => '<p>' . $tdef[3] . '</p>'
			];
		}
		$product_list[$toyo_index][] = $itemObj;
	}

	$shirotaProducts = [];
	$otherNonShirota = [];
	foreach ($otherProducts as $otherP) {
		$localizedP = $localizeProductItem($otherP);
		$isShirotaItem = ((int) ($localizedP->product_type_id ?? 0) === 19)
			|| stripos((string) ($localizedP->product_type_name ?? ''), 'shirota') !== false;
		if ($isShirotaItem) {
			$shirotaProducts[] = $localizedP;
		} else {
			$otherNonShirota[] = $localizedP;
		}
	}
	usort($shirotaProducts, function ($a, $b) {
		return ((int) ($a->id ?? 0)) <=> ((int) ($b->id ?? 0));
	});
	$product = array_merge($product_list[$fujimac_index], $product_list[$toyo_index], $shirotaProducts, $otherNonShirota);

	$brands = [];
	//Other types (place SHIROTA immediately after TOYO Robotics at position #3)
	if (isset($product_type)) {
		$shirotaTypes = [];
		$remainingTypes = [];
		foreach ($product_type as $item) {
			$rawPtName = (string) ($item->raw_name ?? $item->name ?? '');
			if (strtolower($rawPtName) == 'fujimac' || stripos($rawPtName, 'toyo') !== false) {
				continue;
			}
			if ((int) ($item->id ?? 0) === 19 || stripos($rawPtName, 'shirota') !== false) {
				$shirotaTypes[] = $item;
			} else {
				$remainingTypes[] = $item;
			}
		}
		foreach (array_merge($shirotaTypes, $remainingTypes) as $item) {
			$typeNmae[] = dr_t_field($item, 'name');
			$typeId[] = $item->id;
			$typeStyle[] = \App\Models\product_type::sanitizeSidebarStyle($item->sidebar_style ?? '');
			$product_list[$index] = [];

			$data[$index] = [];
			//For each type
			if (isset($product)) {
				foreach ($product as $itemP) {
					if (isset($itemP->product_type_id) && $item->id == $itemP->product_type_id) {
						$data[$index][$itemP->product_category_id] = array('id' => $itemP->product_category_id, 'name' => $itemP->product_category_name);
						$product_list[$index][] = $itemP;
					}
					if ($index_brand >= 0 && isset($itemP->product_brand_id)) {
						$data[$index_brand][$itemP->product_brand_id] = array('id' => $itemP->product_brand_id, 'name' => $itemP->product_brand_name);
					}
				}
			}
			$index++;
		}
	}

	$initialIndex = 0;
	if (!empty($selectedType)) {
		foreach ($typeId as $k => $tid) {
			if (strtolower($tid) === $selectedType || (isset($typeNmae[$k]) && strtolower($typeNmae[$k]) === $selectedType)) {
				$initialIndex = $k;
				break;
			}
		}
	}

		?>
	{{-- ส่วน Hero Banner และ Breadcrumb --}}
	<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
		<div class="container">
			<div class="row no-gutters slider-text align-items-center justify-content-center">
				<div class="col-md-9 ftco-animate text-center">
					<p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('frontend.nav.home') }}</a></span> <span>{{ __('catalog.products.breadcrumb_current') }}</span></p>
					<h1 class="mb-0 bread">{{ __('catalog.products.hero_title') }}</h1>
				</div>
			</div>
		</div>
	</div>

	{{-- ส่วนหลักแคตตาล็อก: Sidebar หมวดหมู่ + ค้นหา + การ์ดแบรนด์ + กริดสินค้า + แบ่งหน้า --}}
	<section class="ftco-section bg-light pt-4">
		<div class="container">

			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="/">{{ __('frontend.nav.home') }}</a></li>
					<li class="breadcrumb-item"><a href="#"
							id='header_type'>{{ $initialIndex > 0 ? $typeNmae[$initialIndex] : '' }}</a></li>
					<li id='header_sub' class="breadcrumb-item active" aria-current="page"></li>
				</ol>
			</nav>

			<div class="row">
				<div class="col-md-4 col-lg-3 sidebar">
					<button type="button" id="mobileSidebarToggle" class="mobile-sidebar-toggle-bar"
						aria-expanded="false" aria-controls="mobileSidebarDrawer" onclick="toggleMobileSidebar()">
						<div class="mobile-toggle-info">
							<span class="mobile-toggle-kicker"><i class="ion-ios-options mr-1"></i>{{ __('catalog.products.mobile_cat_kicker') }}</span>
							<span id="mobileActiveCategoryLabel" class="mobile-toggle-current">
								{{ $initialIndex > 0 ? $typeNmae[$initialIndex] : $typeNmae[0] }}
							</span>
						</div>
						<span class="toggle-action-pill">
							<span class="toggle-text">{{ __('catalog.products.mobile_choose_cat') }}</span>
							<i class="ion-ios-arrow-down toggle-chevron"></i>
						</span>
					</button>

					<div id="mobileSidebarDrawer" class="mobile-sidebar-drawer">
						<div class="mobile-sidebar-drawer-inner">
					@for($i = 0; $i < sizeof($typeNmae); $i++)
						@php
							$rawTypeName = trim($typeNmae[$i] ?? '');
							if ($rawTypeName === '' || $rawTypeName === 'ชื่อประเภทสินค้า') {
								continue;
							}
							$isFujimac = ($typeId[$i] === 'fujimac');
							$isToyo = ($typeId[$i] === 'toyo_robotics');
							$customStyle = trim((string) ($typeStyle[$i] ?? ''));
						@endphp
						<div class="sidebar-box-2">
							<h4 id="type_{{ $i }}"
								class="heading mb-4 {{ ($isFujimac && $customStyle === '') ? 'heading-fujimac' : '' }} {{ ($isToyo && $customStyle === '') ? 'heading-toyo' : '' }}"
								@if($customStyle !== '')
									style="{{ $customStyle }}"
								@elseif($isFujimac)
									style="background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;"
								@elseif($isToyo)
									style="background: linear-gradient(90deg, #ffe0cc 0%, #ffd0b0 50%, #ffc499 100%) !important; color: #1a1a1a; cursor: pointer;"
								@endif>
								<div class="d-flex align-items-center justify-content-between w-100" onclick="type_active({{ $i }}, true, true)" style="cursor: pointer;">
									<div class="pr-2" style="min-width: 0; flex: 1; @if(($isFujimac || $isToyo) && $customStyle === '') color: #1a1a1a; @elseif($customStyle !== '') color: inherit; @endif">
										@if($isFujimac)
											<div class="font-weight-bold" style="font-size: 0.95rem; letter-spacing: 0.5px;">FUJIMAC
											</div>
											<div
												style="font-size: 0.72rem; line-height: 1.25; margin-top: 2px; font-weight: 500; @if($customStyle !== '') color: inherit; opacity: 0.85; @else color: #333; @endif">
												{{ __('catalog.products.fujimac_sidebar_sub') }}</div>
										@elseif($isToyo)
											<div class="font-weight-bold" style="font-size: 0.95rem; letter-spacing: 0.5px;">TOYO ROBOTICS
											</div>
											<div
												style="font-size: 0.72rem; line-height: 1.25; margin-top: 2px; font-weight: 500; @if($customStyle !== '') color: inherit; opacity: 0.85; @else color: #333; @endif">
												{{ __('catalog.products.toyo_sidebar_sub') }}</div>
										@else
											{{ $typeNmae[$i] }}
										@endif
									</div>
									<div class="text-right head_menu">
										<span id="status_{{ $i }}" class="f_2em span_deactive">{{ __('catalog.products.show') }}</span>
									</div>
								</div>
							</h4>
							<ul id="sub_{{ $i }}" class="hide">
								@if(isset($data[$i]) && count($data[$i]) > 0)
									@foreach($data[$i] as $cat)
										<li><a onclick="setNameSub('{{ $typeNmae[$i] }}','{{ $cat['name'] }}','{{ $i }}','{{ $cat['id']  }}','{{ ($i == $index_brand) ? $cat['id'] : ''  }}', true, this)"
												href="javascript:;">{{ $cat['name'] }}</a></li>
									@endforeach
								@endif

							</ul>
						</div>
					@endfor
						</div>
					</div>

				</div>

				<div class="col-md-8 col-lg-9">


					<div class="row">
						<div class="col-md-12">
							<div class="search-form">
								<div class="form-group">
									<span class="icon ion-ios-search p-3" style="cursor: pointer;"
										onclick="searchP()"></span>
									<input style="text-transform: none;" type="text" id="searchP" class="form-control"
										placeholder="{{ __('catalog.products.search_placeholder') }}">
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-12 col-lg-12">
							<div class="shop-control-bar">
								<h1 id="item_sub" class="page-title">{{ $initialIndex > 0 ? $typeNmae[$initialIndex] : '' }}
								</h1>
							</div>
						</div>

						{{-- การ์ดแนะนำแบรนด์ FujiMAC (แสดงเมื่อเลือกหมวด fujimac) --}}
						<!-- FujiMAC Brand Information Card -->
						<div id="fujimac_brand_card" class="col-12"
							style="{{ $isFujiMacSelected ? '' : 'display: none;' }}">
							<div class="fujimac-info-box shadow-sm is-collapsed-mobile" id="fujimacInfoBox">
								<h2 class="fujimac-card-title">{{ __('catalog.products.fujimac_card_title') }}</h2>
								<p class="fujimac-card-desc">
									{!! __('catalog.products.fujimac_card_p1') !!}
								</p>
								<p class="fujimac-card-subdesc">
									{!! __('catalog.products.fujimac_card_p2') !!}
								</p>
								<div class="fujimac-card-badges">
									<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_1') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_2') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_3') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_4') }}</span>
								</div>
								<div class="mt-2 pt-2" style="border-top: 1px dashed #cbd5e1; font-size: 0.9rem;">
									<i class="fa fa-book text-success mr-1" aria-hidden="true"></i>
									<a href="/blog/fujimac_drd" style="color: #0d9444; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.fujimac_blog_link') }}</a>
								</div>
								<button type="button" class="fujimac-mobile-toggle-btn" onclick="var box=document.getElementById('fujimacInfoBox'); box.classList.toggle('is-collapsed-mobile'); this.textContent = box.classList.contains('is-collapsed-mobile') ? @json(__('catalog.products.read_more_btn')) : @json(__('catalog.products.collapse_btn'));">{{ __('catalog.products.read_more_btn') }}</button>
							</div>
						</div>

						{{-- การ์ดแนะนำแบรนด์ TOYO Robotics (แสดงเมื่อเลือกหมวด toyo_robotics) --}}
						<!-- TOYO Robotics Brand Information Card -->
						<div id="toyo_brand_card" class="col-12"
							style="{{ $isToyoSelected ? '' : 'display: none;' }}">
							<div class="fujimac-info-box shadow-sm is-collapsed-mobile" id="toyoInfoBox">
								<h2 class="fujimac-card-title">{{ __('catalog.products.toyo_card_title') }}</h2>
								<p class="fujimac-card-desc mb-3">
									{!! __('catalog.products.toyo_card_p1') !!}
								</p>

								<h3 class="h6 font-weight-bold text-dark mb-2" style="font-size: 1.05rem;">{{ __('catalog.products.toyo_card_h3') }}</h3>
								<ul class="mb-3 pl-3 text-muted" style="font-size: 0.91rem; line-height: 1.75; color: #475569 !important;">
									<li class="mb-2">
										<strong>{{ __('catalog.products.toyo_drives_label') }}</strong>
										<ul class="pl-3 mt-1" style="list-style-type: circle;">
											<li>{!! __('catalog.products.toyo_drive_1') !!}</li>
											<li>{!! __('catalog.products.toyo_drive_2') !!}</li>
											<li>{!! __('catalog.products.toyo_drive_3') !!}</li>
											<li>{!! __('catalog.products.toyo_drive_4') !!}</li>
										</ul>
									</li>
									<li class="mb-2">
										{!! __('catalog.products.toyo_acc_label') !!}
									</li>
									<li>
										{!! __('catalog.products.toyo_app_label') !!}
									</li>
								</ul>

								<div class="fujimac-card-badges">
									<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_1') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_2') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_3') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_4') }}</span>
									<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_5') }}</span>
								</div>
								<button type="button" class="fujimac-mobile-toggle-btn" onclick="var box=document.getElementById('toyoInfoBox'); box.classList.toggle('is-collapsed-mobile'); this.textContent = box.classList.contains('is-collapsed-mobile') ? @json(__('catalog.products.read_more_btn')) : @json(__('catalog.products.collapse_btn'));">{{ __('catalog.products.read_more_btn') }}</button>
							</div>
						</div>
						<div class="col-md-12">
							{{-- พื้นที่แสดงรายการสินค้า (อัปเดตผ่าน JS / AJAX ตามตัวกรอง) --}}
							<div class="row" id="main_products">
								<div class="col-6 col-sm-6 col-md-6 col-lg-4">
									<div class="product">
										<a href="/product/40" class="img-prod">
											<img class="img-fluid"
												src="/backend/img/products/product_40/product_image_40/fujimac_40r2_thumb.png"
												alt="FujiMAC 40RⅡ (FujiMAC 40R2) ปั๊มลมไดอะแฟรม เครื่องเติมอากาศ">
										</a>
										<div class="text py-3 px-3">
											<h3><a href="/product/40">FujiMAC 40RⅡ ปั๊มลมไดอะแฟรม
													เครื่องเติมอากาศ</a></h3>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
					<div class="row mt-5">
						<div class="col text-center">
							<div class="block-27">
								<ul id="controlPage">
								</ul>
							</div>
						</div>
					</div>
				</div>


			</div>
		</div>
	</section>
	{{-- สคริปต์จัดการตัวกรองหมวดหมู่ ค้นหา และแบ่งหน้าสินค้า (Desktop) --}}
	<script>
		var DR_PROD_I18N = @json(__('catalog.products'));
		var typeId = [<?php echo json_encode($typeId); ?>][0];
		var typeNmae = [<?php echo json_encode($typeNmae); ?>][0];
		var size_data = 7;
		var products = [<?php echo json_encode($product_list); ?>][0];
		var products_all = [<?php echo json_encode($product); ?>][0];
		var buffer_search = [];
		var currect_p = {
			typeId: '',
			catId: '',
			brandId: '',
			searchP: '',
			offset: 0,
			totalPage: 0,
			totalProduct: 0,
			perPage: 15,
		}

		console.log(products, products_all);

		function searchP() {
			setTimeout(function () {
				setProductList(currect_p.typeId, currect_p.catId, currect_p.brandId, $("#searchP").val().toLowerCase());
				currect_p.searchP = $("#searchP").val().toLowerCase();
			}, 10);
		}

		document.getElementById("searchP")
			.addEventListener("keyup", function (event) {
				event.preventDefault();
				if (event.keyCode === 13) {
					setTimeout(function () {
						setProductList(currect_p.typeId, currect_p.catId, currect_p.brandId, $("#searchP").val().toLowerCase());
						currect_p.searchP = $("#searchP").val().toLowerCase();
					}, 10);
				}
			});

		function isMobileViewport() {
			return window.matchMedia && window.matchMedia('(max-width: 767.98px)').matches;
		}

		function toggleMobileSidebar(forceOpen) {
			var $drawer = $("#mobileSidebarDrawer");
			var $toggle = $("#mobileSidebarToggle");
			if (!$drawer.length) return;

			var shouldOpen = (typeof forceOpen === 'boolean') ? forceOpen : !$drawer.hasClass('is-open');
			$drawer.toggleClass('is-open', shouldOpen);
			$toggle.toggleClass('is-open', shouldOpen);
			$toggle.attr('aria-expanded', shouldOpen ? 'true' : 'false');
			$toggle.find('.toggle-text').text(shouldOpen ? DR_PROD_I18N.hide : DR_PROD_I18N.mobile_choose_cat);
		}

		function type_active(id_, updateUrl, isUserAction) {
			for (let i = 0; i < typeId.length; i++) {
				setLeftMenu(i, 0);
			}
			setLeftMenu(id_, 1);
			currect_p.offset = 0;

			if (updateUrl !== false) {
				try {
					var newUrl = '/products';
					if (id_ !== 0 && typeId[id_]) {
						newUrl += '?type=' + encodeURIComponent(typeId[id_]);
					}
					window.history.replaceState({ typeId: id_ }, '', newUrl);
				} catch (e) { }
			}

			// On mobile: if user clicked a heading without sub-items, auto-hide sidebar immediately to show products
			if (isUserAction && isMobileViewport()) {
				var hasSubItems = $("#sub_" + id_ + " li").length > 0;
				if (!hasSubItems) {
					toggleMobileSidebar(false);
				}
			}
		}

		function setLeftMenu(id_, mode) {
			if (mode == 0) {
				$("#status_" + id_).text(DR_PROD_I18N.show);
				$("#sub_" + id_).addClass('hide');
				$("#type_" + id_).removeClass('active');

			} else if (mode == 1) {
				$("#status_" + id_).text(DR_PROD_I18N.hide);
				$("#sub_" + id_).removeClass('hide');
				$("#type_" + id_).addClass('active');
				setNameSub(typeNmae[id_], '', id_, '', '');
			} else {
				var data = $("#status_" + id_).text();
				if (data == DR_PROD_I18N.show) {
					$("#status_" + id_).text(DR_PROD_I18N.hide);
					$("#sub_" + id_).removeClass('hide');
					$("#type_" + id_).addClass('active');
				} else {
					$("#status_" + id_).text(DR_PROD_I18N.show);
					$("#sub_" + id_).addClass('hide');
					$("#type_" + id_).removeClass('active');
				}
			}
		}

		function setNameSub(name_type, name_sub, typeId, catId, brandId, fromSubClick, linkEl) {
			var displaySub = (name_sub && name_sub !== '') ? name_sub : name_type;
			$("#item_sub").text(displaySub);
			$("#header_sub").text(name_sub);
			$("#header_type").text(name_type);
			$("#mobileActiveCategoryLabel").text(displaySub);

			// Highlight active subcategory link
			$(".sidebar-box-2 ul li a").removeClass('active-sub');
			if (linkEl) {
				$(linkEl).addClass('active-sub');
			}

			// Toggle Brand Cards
			var curTypeStr = '';
			if (window.typeId && window.typeId[typeId] !== undefined) {
				curTypeStr = String(window.typeId[typeId]).toLowerCase();
			} else if (typeof typeId === 'string') {
				curTypeStr = typeId.toLowerCase();
			}

			if (curTypeStr === 'fujimac') {
				$("#fujimac_brand_card").show();
				$("#toyo_brand_card").hide();
			} else if (curTypeStr === 'toyo_robotics') {
				$("#fujimac_brand_card").hide();
				$("#toyo_brand_card").show();
			} else {
				$("#fujimac_brand_card").hide();
				$("#toyo_brand_card").hide();
			}

			currect_p.offset = 0;
			setProductList(typeId, catId, brandId, '');
			currect_p.typeId = typeId;
			currect_p.catId = catId;
			currect_p.brandId = brandId;
			currect_p.searchP = '';
			currect_p.offset = 0;

			// On mobile: auto-hide sidebar immediately when a subcategory (li) is selected
			if (fromSubClick && isMobileViewport()) {
				toggleMobileSidebar(false);
			}
		}

		function setProductList(typeId, catId, brandId, search) {
			var str = '';
			console.log('setProductList', "A" + typeId, "B" + catId, "C" + brandId);

			currect_p.totalProduct = 0;
			if (typeId == 0) {
				for (var i = 0; i < products_all.length; i++) {
					var itemP = products_all[i];
					var searchTarget = (itemP.name + ' ' + (itemP.about || '') + ' ' + (itemP.product_type_name || '') + ' ' + (itemP.product_brand_name || '')).toLowerCase();
					if (search == '' || searchTarget.indexOf(search) > -1) {
						if (((currect_p.offset * currect_p.perPage) <= currect_p.totalProduct) && (((currect_p.offset + 1) * currect_p.perPage) > currect_p.totalProduct)) {
							str += getHtmlProduct(itemP.id, itemP.name, itemP.img, itemP.original_price, itemP.sale_price);
						}
						currect_p.totalProduct++;
					}
				}

			} else {
				if (products && products[typeId] && products[typeId].length > 0) {
					for (var i = 0; i < products[typeId].length; i++) {
						var item = products[typeId][i];
						var matchCat = (catId == '' || catId == item.product_category_id || catId == item.id);
						var searchTarget = (item.name + ' ' + (item.about || '') + ' ' + (item.product_type_name || '') + ' ' + (item.product_brand_name || '')).toLowerCase();
						var matchSearch = (search == '' || searchTarget.indexOf(search) > -1);
						if (matchCat && matchSearch) {
							if (((currect_p.offset * currect_p.perPage) <= currect_p.totalProduct) && (((currect_p.offset + 1) * currect_p.perPage) > currect_p.totalProduct)) {
								str += getHtmlProduct(item.id, item.name, item.img, item.original_price, item.sale_price);
							}
							currect_p.totalProduct++;
						}
					}
				}
			}
			currect_p.totalPage = parseInt(currect_p.totalProduct / currect_p.perPage);
			if ((currect_p.totalProduct % currect_p.perPage) > 0) {
				currect_p.totalPage++;
			}

			$("#main_products").html(str);
			setcontrolPage();
		}

		function setcontrolPage() {
			var str = ''
			if (currect_p.totalPage > 0 && currect_p.offset > 0) {
				str += '<li><a  onclick="setOffset(' + (currect_p.offset - 1) + ')" href="javascript:;">&lt;</a></li>'
			}
			for (let i = 0; i < currect_p.totalPage; i++) {
				if (i == currect_p.offset) {
					str += '<li class="active"><a  onclick="setOffset(' + (i) + ')" href="javascript:;">' + (i + 1) + '</a></li>'
				} else {
					str += '<li class=""><a  onclick="setOffset(' + (i) + ')" href="javascript:;">' + (i + 1) + '</a></li>'
				}
			}
			if ((currect_p.offset + 1) < currect_p.totalPage) {
				str += '<li><a onclick="setOffset(' + (currect_p.offset + 1) + ')" href="javascript:;">&gt;</a></li>'
			}

			$("#controlPage").html(str);
		}

		function setOffset(offset) {
			currect_p.offset = offset;
			setProductList(currect_p.typeId, currect_p.catId, currect_p.brandId, $("#searchP").val().toLowerCase());
		}

		function getHtmlProduct(id, name, img, original_price, sale_price) {
			var str = '';
			var isToyoProd = (id >= 49 && id <= 54) || (name && (name.indexOf('GTH') !== -1 || name.indexOf('ETH') !== -1 || name.indexOf('ETB') !== -1 || name.indexOf('CGTH') !== -1 || name.indexOf('CHG2') !== -1 || name.indexOf('Rod Type') !== -1 || name.indexOf('TOYO') !== -1));
			var isNoPrice = isToyoProd || (id == 40 || (name && name.indexOf('FujiMAC') !== -1) || !sale_price || sale_price <= 0);
			str += '<div class="col-6 col-sm-6 col-md-6 col-lg-4 ">'
			str += '<div class="product">'
			str += '<a target="_blank" href="/product/' + id + '" class="img-prod text-center bg-white"><img class="img-fluid img-product" src="/backend/img/products/product_' + id + '/product_image_' + id + '/' + img + '" alt="' + name + '">'
			if (!isNoPrice && original_price && sale_price && original_price > sale_price) {
				str += '<span class="status">' + Number(((original_price - sale_price) / original_price) * 100).toFixed(0) + '%</span>'
			}
			str += '</a>'
			str += '<div class="text py-3 px-3 text-center">'
			str += '<h3><a target="_blank" href="/product/' + id + '">' + name + '</a></h3>'
			str += '<div class="d-flex text-center">'
			str += '<div class="pricing">'
			if (isNoPrice) {
				if (!isToyoProd) {
					str += '<p class="price my-2">'
					str += '<span class="badge badge-warning px-3 py-2" style="font-size: 0.9em; background-color: #ffa45c; color: #fff; border-radius: 20px; font-weight: 500;">' + DR_PROD_I18N.js_ship_1_2 + '</span>'
					str += '</p>'
				}
				str += '<div class="d-flex flex-wrap justify-content-center mt-2" style="gap: 6px;">'
				str += '<button type="button" onclick="addToCartAjax(' + id + ', this, event)" class="btn btn-dark btn-sm text-center color-main px-2 btn-add-cart">';
				str += '<i class="ion-ios-cart mr-1"></i>';
				str += '<b> ' + DR_PROD_I18N.js_add_cart_short + ' </b>';
				str += '</button>';
				str += '<a target="_blank" href="/product/' + id + '" class="btn btn-sm text-center px-2" style="background-color: #ffa45c; color: #fff; font-weight: 600;">';
				str += '<i class="ion-ios-information-circle-outline mr-1"></i> ' + DR_PROD_I18N.js_view_details;
				str += '</a>';
				str += '</div>';
			} else {
				str += '<p class="price">'
				if (original_price != sale_price) {
					str += '<span class="mr-2 price-dc">' + Number(original_price).toFixed(2) + '</span>'
					str += '<span class="price-sale price">' + Number(sale_price).toFixed(2) + '</span>'
				} else {
					str += '<span class="price-sale price">' + Number(sale_price).toFixed(2) + '</span>'
				}
				str += '</p>'

				str += '<button type="button" onclick="addToCartAjax(' + id + ', this, event)" class="btn btn-dark btn-sm text-center color-main px-3 btn-add-cart">';
				str += '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-cart" viewBox="0 0 16 16">';
				str += '<path d="M0 1.5A.5.5 0 0 1 .5 1H2a.5.5 0 0 1 .485.379L2.89 3H14.5a.5.5 0 0 1 .491.592l-1.5 8A.5.5 0 0 1 13 12H4a.5.5 0 0 1-.491-.408L2.01 3.607 1.61 2H.5a.5.5 0 0 1-.5-.5M3.102 4l1.313 7h8.17l1.313-7zM5 12a2 2 0 1 0 0 4 2 2 0 0 0 0-4m7 0a2 2 0 1 0 0 4 2 2 0 0 0 0-4m-7 1a1 1 0 1 1 0 2 1 1 0 0 1 0-2m7 0a1 1 0 1 1 0 2 1 1 0 0 1 0-2"/>';
				str += '</svg> ';
				str += '<b> ' + DR_PROD_I18N.js_add_cart + ' </b>';
				str += '</button>';
			}

			str += '</div>'
			str += '</div>'
			str += '</div>'
			str += '</div>'
			str += '</div>'
			return str;
		}

		function getTargetTypeIndex() {
			try {
				var urlParams = new URLSearchParams(window.location.search);
				var targetType = urlParams.get('type') || urlParams.get('category') || urlParams.get('brand') || window.location.hash.replace('#', '');
				if (targetType) {
					targetType = targetType.toLowerCase();
					for (var i = 0; i < typeId.length; i++) {
						if (String(typeId[i]).toLowerCase() === targetType || String(typeNmae[i]).toLowerCase() === targetType) {
							return i;
						}
					}
				}
			} catch (e) { }
			return {{ $initialIndex }};
		}

		$(document).ready(function () {
			type_active(getTargetTypeIndex(), false);
		});

		window.addEventListener('popstate', function () {
			type_active(getTargetTypeIndex(), false);
		});

	</script>
	<style>
		.img-product {
			max-height: 150px;
			min-height: 150px;
			text-align: center;
			object-fit: contain;
		}

		.product .text .pricing,
		.product .text .rating {
			width: 100% !important;
		}

		.price {
			width: 100% !important;
		}

		.color-main {
			color: #ffa45c;
		}

		.product .text .bottom-area,
		.product:hover .text .bottom-area {
			display: none !important;
		}

		.product .img-prod .overlay,
		.product:hover .img-prod .overlay {
			display: none !important;
			opacity: 0 !important;
		}

		.product .img-prod {
			cursor: pointer;
		}

		.btn-add-cart {
			cursor: pointer;
			border: 1px solid #343a40;
			border-radius: 4px;
			transition: all 0.2s ease-in-out;
		}

		.btn-add-cart:hover {
			background-color: #23272b !important;
			border-color: #1d2124 !important;
			color: #ff9238 !important;
			transform: translateY(-1px);
		}
	</style>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (แคตตาล็อก 2 คอลัมน์ + ชิปกรอง) --}}
@section('mobile_portrait_content')
	@php
		$mpAllProducts = $product ?? [];
		$mpInitialQ = trim((string) request('q', ''));
		$mpExtraTypes = [];
		foreach ($mpAllProducts as $mpP) {
			$tid = strtolower((string) ($mpP->product_type_id ?? ''));
			$tname = (string) ($mpP->product_type_name ?? '');
			if ($tid !== '' && $tid !== '17' && $tid !== '18' && stripos($tname, 'fujimac') === false && stripos($tname, 'toyo') === false) {
				$mpExtraTypes['type_' . $tid] = $tname ?: ($tid);
			}
		}
		$mpInitialCat = 'all';
		if ($selectedType === 'fujimac') {
			$mpInitialCat = 'fujimac';
		} elseif ($selectedType === 'toyo_robotics') {
			$mpInitialCat = 'toyo_robotics';
		} elseif (!empty($selectedType)) {
			if (isset($mpExtraTypes['type_' . $selectedType])) {
				$mpInitialCat = 'type_' . $selectedType;
			} else {
				foreach ($mpExtraTypes as $extraKey => $extraLabel) {
					if (strtolower((string) $extraLabel) === $selectedType) {
						$mpInitialCat = $extraKey;
						break;
					}
				}
				if ($mpInitialCat === 'all') {
					$mpInitialCat = $selectedType;
				}
			}
		}
		$mpFujiSpecs = __('catalog.products.mp_fuji_specs');
		$mpToyoSpecs = __('catalog.products.mp_toyo_specs');
		$mpShirotaSpecs = __('catalog.products.mp_shirota_specs');
	@endphp

	{{-- Dark Navy Catalog Header Card --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<span class="dr-mp-badge-emerald">{{ __('catalog.products.mp_ready_badge') }}</span>
			<span id="drMpCatalogCount" class="dr-mp-tabular" style="font-size: 11.5px; font-weight: 600; color: #7bda93;">{{ count($mpAllProducts) }}{{ __('catalog.products.mp_count_suffix') }}</span>
		</div>
		<h1 id="drMpCatalogHeading" style="margin: 0; font-size: 21px; font-weight: 700; color: #ffffff;">{{ __('catalog.products.mp_heading_all') }}</h1>
		<form id="drMpCatalogSearchForm" role="search" style="display: flex; align-items: center; width: 100%; border-radius: 9999px; background: #ffffff; padding: 4px 6px 4px 12px; gap: 6px;">
			<input id="drMpCatalogSearchInput" type="search" value="{{ $mpInitialQ }}" aria-label="{{ __('frontend.mobile_header.search_input_aria') }}" placeholder="{{ __('catalog.products.mp_search_placeholder') }}" style="flex: 1; min-width: 0; border: 0; outline: none; background: transparent; font-size: 13px; color: #191c1c; padding: 5px 0;">
			<button type="submit" aria-label="{{ __('frontend.mobile_header.search_submit_aria') }}" style="width: 32px; height: 32px; border-radius: 9999px; border: 0; background: #e8611a; color: #ffffff; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; cursor: pointer;">
				<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">search</span>
			</button>
		</form>
	</section>

	{{-- Collection Filter Chips --}}
	<div class="dr-mp-chips-row" role="group" aria-label="{{ __('catalog.products.mobile_cat_kicker') }}">
		<button type="button" data-cat="all" class="dr-mp-chip {{ $mpInitialCat === 'all' ? 'is-active' : '' }}">{{ __('catalog.products.mp_all_chip', ['count' => count($mpAllProducts)]) }}</button>
		<button type="button" data-cat="fujimac" class="dr-mp-chip {{ $mpInitialCat === 'fujimac' ? 'is-active' : '' }}">FujiMAC (Japan)</button>
		<button type="button" data-cat="toyo_robotics" class="dr-mp-chip {{ $mpInitialCat === 'toyo_robotics' ? 'is-active' : '' }}">TOYO Robotics</button>
		@foreach($mpExtraTypes as $extraKey => $extraLabel)
			<button type="button" data-cat="{{ $extraKey }}" class="dr-mp-chip {{ $mpInitialCat === $extraKey ? 'is-active' : '' }}">{{ $extraLabel }}</button>
		@endforeach
	</div>

	{{-- Brand Info Cards --}}
	<section id="drMpFujimacInfoCard" @if($mpInitialCat !== 'fujimac') hidden @endif class="dr-mp-card" style="border-left: 4px solid #005f2e;">
		<details>
			<summary style="font-size: 14px; font-weight: 700; color: #191c1c; cursor: pointer;">
				{{ __('catalog.products.fujimac_card_title') }}
			</summary>
			<div style="margin-top: 8px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: #3f493f; line-height: 1.55;">
				<p style="margin: 0;">
					{!! __('catalog.products.fujimac_card_p1') !!}
				</p>
				<p style="margin: 0;">
					{!! __('catalog.products.fujimac_card_p2') !!}
				</p>
				<div style="display: flex; flex-wrap: wrap; gap: 4px;">
					<span class="dr-mp-chip" style="font-size: 11px; padding: 3px 8px;">{{ __('catalog.products.fujimac_badge_1') }}</span>
					<span class="dr-mp-chip" style="font-size: 11px; padding: 3px 8px;">{{ __('catalog.products.fujimac_badge_2') }}</span>
					<span class="dr-mp-chip" style="font-size: 11px; padding: 3px 8px;">{{ __('catalog.products.fujimac_badge_4') }}</span>
				</div>
				<div style="margin-top: 4px; padding-top: 6px; border-top: 1px dashed #becabc;">
					<a href="/blog/fujimac_drd" style="color: #005f2e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.fujimac_blog_link') }}</a>
				</div>
			</div>
		</details>
	</section>

	<section id="drMpToyoInfoCard" @if($mpInitialCat !== 'toyo_robotics') hidden @endif class="dr-mp-card" style="border-left: 4px solid #e8611a;">
		<details>
			<summary style="font-size: 14px; font-weight: 700; color: #191c1c; cursor: pointer;">
				{{ __('catalog.products.toyo_card_title') }}
			</summary>
			<div style="margin-top: 8px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: #3f493f; line-height: 1.55;">
				<p style="margin: 0;">
					{!! __('catalog.products.toyo_card_p1') !!}
				</p>
				<ul style="margin: 0; padding-left: 16px;">
					<li>{!! __('catalog.products.toyo_drive_1') !!}</li>
					<li>{!! __('catalog.products.toyo_drive_2') !!}</li>
					<li>{!! __('catalog.products.toyo_drive_3') !!}</li>
				</ul>
				<div style="display: flex; flex-wrap: wrap; gap: 4px;">
					<span class="dr-mp-chip" style="font-size: 11px; padding: 3px 8px;">{{ __('catalog.products.toyo_badge_1') }}</span>
					<span class="dr-mp-chip" style="font-size: 11px; padding: 3px 8px;">{{ __('catalog.products.toyo_badge_2') }}</span>
					<span class="dr-mp-chip" style="font-size: 11px; padding: 3px 8px;">{{ __('catalog.products.toyo_badge_3') }}</span>
				</div>
			</div>
		</details>
	</section>

	{{-- 2-Column Mobile Product Grid --}}
	<section aria-label="{{ __('catalog.products.hero_title') }}" id="drMpCatalogGrid" class="dr-mp-grid-2">
		@foreach($mpAllProducts as $pItem)
			@php
				$pId = (int) ($pItem->id ?? 0);
				$pName = (string) ($pItem->name ?? '');
				$pTypeName = (string) ($pItem->product_type_name ?? '');
				$pBrandName = (string) ($pItem->product_brand_name ?? '');
				$pOrig = (float) ($pItem->original_price ?? 0);
				$pSale = (float) ($pItem->sale_price ?? 0);
				$pIsToyo = ($pId >= 49 && $pId <= 54) || stripos($pName, 'TOYO') !== false || stripos($pTypeName, 'toyo') !== false || stripos($pName, 'GTH') !== false || stripos($pName, 'ETH') !== false || stripos($pName, 'ETB') !== false || stripos($pName, 'CGTH') !== false || stripos($pName, 'CHG2') !== false || stripos($pName, 'Rod Type') !== false;
				$pIsFujimac = !$pIsToyo && (($pId >= 40 && $pId <= 48) || stripos($pName, 'FujiMAC') !== false || stripos($pTypeName, 'fujimac') !== false);
				$pIsShirota = !$pIsToyo && !$pIsFujimac && (($pId >= 55 && $pId <= 59) || stripos($pBrandName, 'shirota') !== false || stripos($pTypeName, 'shirota') !== false);
				$pCatKey = $pIsFujimac ? 'fujimac' : ($pIsToyo ? 'toyo_robotics' : ('type_' . ($pItem->product_type_id ?? 'other')));
				$pImg = (string) ($pItem->img ?? '');
				$pSpecLine = $mpFujiSpecs[$pId] ?? ($mpToyoSpecs[$pId] ?? ($mpShirotaSpecs[$pId] ?? ($pItem->product_category_name ?? $pTypeName)));
				$pDiscountPct = (!$pIsToyo && !$pIsFujimac && $pOrig > $pSale && $pSale > 0) ? round((($pOrig - $pSale) / $pOrig) * 100) : 0;
			@endphp
			<article data-cat="{{ $pCatKey }}" class="dr-mp-product-card dr-mp-catalog-card">
				<a href="/product/{{ $pId }}" style="text-decoration: none; display: flex; flex-direction: column; gap: 5px;">
					<div class="dr-mp-product-media">
						<img src="/backend/img/products/product_{{ $pId }}/product_image_{{ $pId }}/{{ $pImg }}" alt="{{ $pName }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
						@if($pDiscountPct > 0)
							<span class="dr-mp-ship-badge" style="background: #e8611a; color: #ffffff;">-{{ $pDiscountPct }}%</span>
						@else
							<span class="dr-mp-ship-badge">{{ $pIsToyo ? __('catalog.products.mp_thai_stock') : ($pIsFujimac ? __('catalog.products.mp_ship_short') : ($pSale > 0 ? __('catalog.products.mp_in_stock') : __('catalog.products.mp_quote_badge'))) }}</span>
						@endif
					</div>
					<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">
						{{ $pIsFujimac ? 'FUJIMAC • JAPAN' : ($pIsToyo ? 'TOYO ROBOTICS' : ($pIsShirota ? 'SHIROTA • JAPAN' : strtoupper($pBrandName ?: $pTypeName ?: 'INDUSTRIAL'))) }}
					</span>
					<h2 class="dr-mp-product-title">{{ $pName }}</h2>
					@if(!$pIsToyo && !$pIsFujimac && $pSale > 0)
						<div style="display: flex; align-items: baseline; gap: 6px;">
							@if($pOrig > $pSale)
								<span class="dr-mp-tabular" style="font-size: 11px; color: #6f7a6f; text-decoration: line-through;">{{ number_format($pOrig, 0) }}</span>
							@endif
							<span class="dr-mp-tabular" style="font-size: 13px; font-weight: 700; color: #a43d00;">{{ number_format($pSale, 0) }} {{ __('frontend.common.thb') }}</span>
						</div>
					@else
						<p class="dr-mp-product-spec dr-mp-tabular">{{ $pSpecLine }}</p>
					@endif
				</a>
				<div class="dr-mp-card-actions">
					<button type="button" class="dr-mp-btn-add" onclick="drMpAddToCart({{ $pId }}, {{ json_encode($pName) }}, 1, this)">{{ __('catalog.products.js_add_cart_short') }}</button>
					<a href="{{ ($pIsToyo || $pIsFujimac || $pSale <= 0) ? '/product/' . $pId : '/request-quote?product_id=' . $pId }}" class="dr-mp-btn-quote-sm">{{ ($pIsToyo || $pIsFujimac || $pSale <= 0) ? __('catalog.products.mp_details_short') : __('catalog.products.mp_quote_badge') }}</a>
				</div>
			</article>
		@endforeach
	</section>

	<div id="drMpCatalogEmpty" hidden class="dr-mp-card" style="text-align: center; padding: 24px;">
		<p style="margin: 0 0 8px; font-size: 14px; font-weight: 600; color: #191c1c;">{{ __('catalog.products.mp_empty') }}</p>
		<button type="button" id="drMpCatalogResetBtn" class="dr-mp-btn-emerald">{{ __('catalog.products.mp_reset') }}</button>
	</div>

	<script>
		(function () {
			var mpI18n = @json(__('catalog.products'));
			var chips = document.querySelectorAll('.dr-mp-chips-row .dr-mp-chip');
			var cards = document.querySelectorAll('.dr-mp-catalog-card');
			var searchInput = document.getElementById('drMpCatalogSearchInput');
			var searchForm = document.getElementById('drMpCatalogSearchForm');
			var countEl = document.getElementById('drMpCatalogCount');
			var headingEl = document.getElementById('drMpCatalogHeading');
			var fujiCard = document.getElementById('drMpFujimacInfoCard');
			var toyoCard = document.getElementById('drMpToyoInfoCard');
			var emptyEl = document.getElementById('drMpCatalogEmpty');
			var resetBtn = document.getElementById('drMpCatalogResetBtn');
			var activeCat = @json($mpInitialCat);

			function applyFilter() {
				var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
				var visible = 0;
				cards.forEach(function (card) {
					var cat = card.getAttribute('data-cat');
					var txt = (card.textContent || '').toLowerCase();
					var catOk = activeCat === 'all' || cat === activeCat;
					var qOk = !q || txt.indexOf(q) !== -1;
					var show = catOk && qOk;
					card.hidden = !show;
					if (show) visible++;
				});
				if (fujiCard) fujiCard.hidden = (activeCat !== 'fujimac');
				if (toyoCard) toyoCard.hidden = (activeCat !== 'toyo_robotics');
				if (headingEl) {
					if (activeCat === 'fujimac') headingEl.textContent = mpI18n.mp_heading_fujimac;
					else if (activeCat === 'toyo_robotics') headingEl.textContent = mpI18n.mp_heading_toyo;
					else headingEl.textContent = mpI18n.mp_heading_all;
				}
				if (countEl) countEl.textContent = visible + mpI18n.mp_count_suffix;
				if (emptyEl) emptyEl.hidden = visible > 0;
			}

			chips.forEach(function (chip) {
				chip.addEventListener('click', function () {
					activeCat = chip.getAttribute('data-cat') || 'all';
					chips.forEach(function (c) { c.classList.remove('is-active'); });
					chip.classList.add('is-active');
					applyFilter();
				});
			});

			if (searchInput) searchInput.addEventListener('input', applyFilter);
			if (searchForm) {
				searchForm.addEventListener('submit', function (e) {
					e.preventDefault();
					applyFilter();
				});
			}
			if (resetBtn) {
				resetBtn.addEventListener('click', function () {
					activeCat = 'all';
					if (searchInput) searchInput.value = '';
					chips.forEach(function (c) {
						c.classList.toggle('is-active', c.getAttribute('data-cat') === 'all');
					});
					applyFilter();
				});
			}

			applyFilter();
		})();
	</script>
@endsection