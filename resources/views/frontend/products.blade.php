@php
	$selectedType = strtolower(request('type') ?? request('category') ?? request('brand') ?? '');
	$isFujiMacSelected = ($selectedType === 'fujimac');
	$isToyoSelected = ($selectedType === 'toyo_robotics');
@endphp
@extends('frontend.layouts.default')
@section('title', $isFujiMacSelected ? 'ปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค (FujiMAC) เครื่องเติมอากาศ ปั๊มลมไดอะแฟรม ทุกรุ่น | Duck Riders' : ($isToyoSelected ? 'Electric Actuators ยี่ห้อ Toyo robotics บอลสกรู กระบอกสูบไฟฟ้า | Duck Riders' : 'สินค้าและอุปกรณ์อุตสาหกรรม | ปั๊มลมไดอะแฟรม FujiMAC | Duck Riders'))
@section('meta_description', $isFujiMacSelected ? 'จำหน่ายปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค (FujiMAC) ทุกรุ่น (40RⅡ - 300RⅡ) เครื่องเติมอากาศและปั๊มลมระบบไดอะแฟรมคุณภาพสูง ผลิตในประเทศญี่ปุ่น ประหยัดพลังงาน ทนทาน เสียงเงียบ จัดส่งรวดเร็ว โดย Duck Riders' : ($isToyoSelected ? 'จำหน่าย Electric Actuators ยี่ห้อ Toyo robotics อุปกรณ์ขับเคลื่อนเชิงเส้นด้วยระบบไฟฟ้า Ball Screw, Belt Drive, Rod Type ความแม่นยำสูงระดับไมครอน โดย Duck Riders' : 'รวมสินค้าและอุปกรณ์ระบบอัตโนมัติอุตสาหกรรม ปั๊มลมระบบไดอะแฟรม FujiMAC เครื่องเติมอากาศ เซนเซอร์ อินเวอร์เตอร์ และอะไหล่เครื่องจักร โดย Duck Riders'))
@section('canonical')
	<link rel="canonical"
		href="{{ $isFujiMacSelected ? 'http://www.duckriders.co.th/products?type=fujimac' : ($isToyoSelected ? 'http://www.duckriders.co.th/products?type=toyo_robotics' : 'http://www.duckriders.co.th/products') }}" />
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
	$data = [];
	$product_list = [];

	//Menu
	//Index 0
	$typeNmae[] = "สินค้าทั้งหมด (All product)";
	$typeId[] = 'All';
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
	$typeNmae[] = "FujiMAC - ปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค";
	$typeId[] = 'fujimac';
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
	$typeNmae[] = "TOYO Robotics - Electric Actuators ยี่ห้อ Toyo robotics";
	$typeId[] = 'toyo_robotics';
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
	foreach ($fujimacDefs as $fid => $fdef) {
		$itemObj = $existingById[$fid] ?? (object) [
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
		$product_list[$fujimac_index][] = $itemObj;
	}

	foreach ($toyoDefs as $tid => $tdef) {
		$itemObj = $existingById[$tid] ?? (object) [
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
		$product_list[$toyo_index][] = $itemObj;
	}

	$product = array_merge($product_list[$fujimac_index], $product_list[$toyo_index], $otherProducts);

	$brands = [];
	//Other types
	if (isset($product_type)) {
		foreach ($product_type as $item) {
			if (strtolower($item->name) == 'fujimac' || stripos($item->name, 'toyo') !== false) {
				continue;
			}
			$typeNmae[] = $item->name;
			$typeId[] = $item->id;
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
	<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
		<div class="container">
			<div class="row no-gutters slider-text align-items-center justify-content-center">
				<div class="col-md-9 ftco-animate text-center">
					<p class="breadcrumbs"><span class="mr-2"><a href="/">Home</a></span> <span>Products</span></p>
					<h1 class="mb-0 bread">Collection Products</h1>
				</div>
			</div>
		</div>
	</div>

	<section class="ftco-section bg-light pt-4">
		<div class="container">

			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
					<li class="breadcrumb-item"><a href="#"
							id='header_type'>{{ $initialIndex > 0 ? $typeNmae[$initialIndex] : '' }}</a></li>
					<li id='header_sub' class="breadcrumb-item active" aria-current="page"></li>
				</ol>
			</nav>

			<div class="row">
				<div class="col-md-4 col-lg-3 sidebar">

					@for($i = 0; $i < sizeof($typeNmae); $i++)
						@php
							$isFujimac = ($typeId[$i] === 'fujimac');
							$isToyo = ($typeId[$i] === 'toyo_robotics');
						@endphp
						<div class="sidebar-box-2">
							<h4 id="type_{{ $i }}"
								class="heading mb-4 {{ $isFujimac ? 'heading-fujimac' : '' }} {{ $isToyo ? 'heading-toyo' : '' }}"
								@if($isFujimac)
									style="background: linear-gradient(90deg, #d8ccff 0%, #d0e4ff 50%, #c4f0fb 100%) !important; color: #1a1a1a;"
								@elseif($isToyo)
									style="background: linear-gradient(90deg, #ffe0cc 0%, #ffd0b0 50%, #ffc499 100%) !important; color: #1a1a1a; cursor: pointer;"
								@endif>
								<div class="d-flex align-items-center justify-content-between w-100" onclick="type_active({{ $i }})" style="cursor: pointer;">
									<div class="pr-2" style="min-width: 0; flex: 1; @if($isFujimac || $isToyo) color: #1a1a1a; @endif">
										@if($isFujimac)
											<div class="font-weight-bold" style="font-size: 0.95rem; letter-spacing: 0.5px;">FUJIMAC
											</div>
											<div
												style="font-size: 0.72rem; color: #333; line-height: 1.25; margin-top: 2px; font-weight: 500;">
												ปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค</div>
										@elseif($isToyo)
											<div class="font-weight-bold" style="font-size: 0.95rem; letter-spacing: 0.5px;">TOYO ROBOTICS
											</div>
											<div
												style="font-size: 0.72rem; color: #333; line-height: 1.25; margin-top: 2px; font-weight: 500;">
												Electric Actuators ยี่ห้อ Toyo robotics</div>
										@else
											{{ $typeNmae[$i] }}
										@endif
									</div>
									<div class="text-right head_menu">
										<span id="status_{{ $i }}" class="f_2em span_deactive">แสดง</span>
									</div>
								</div>
							</h4>
							<ul id="sub_{{ $i }}" class="hide">
								@if(isset($data[$i]) && count($data[$i]) > 0)
									@foreach($data[$i] as $cat)
										<li><a onclick="setNameSub('{{ $typeNmae[$i] }}','{{ $cat['name'] }}','{{ $i }}','{{ $cat['id']  }}','{{ ($i == $index_brand) ? $cat['id'] : ''  }}')"
												href="javascript:;">{{ $cat['name'] }}</a></li>
									@endforeach
								@endif

							</ul>
						</div>
					@endfor

				</div>

				<div class="col-md-8 col-lg-9">


					<div class="row">
						<div class="col-md-12">
							<div class="search-form">
								<div class="form-group">
									<span class="icon ion-ios-search p-3" style="cursor: pointer;"
										onclick="searchP()"></span>
									<input style="text-transform: none;" type="text" id="searchP" class="form-control"
										placeholder="Type a keyword and hit enter">
								</div>
							</div>
						</div>
						<div class="col-sm-12 col-md-12 col-lg-12">
							<div class="shop-control-bar">
								<h1 id="item_sub" class="page-title">{{ $initialIndex > 0 ? $typeNmae[$initialIndex] : '' }}
								</h1>
							</div>
						</div>

						<!-- FujiMAC Brand Information Card -->
						<div id="fujimac_brand_card" class="col-12"
							style="{{ $isFujiMacSelected ? '' : 'display: none;' }}">
							<div class="fujimac-info-box shadow-sm">
								<h2 class="fujimac-card-title">เครื่องเติมอากาศ Fujimac (ปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค)</h2>
								<p class="fujimac-card-desc">
									<strong>ปั๊มเติมอากาศ ยี่ห้อ ฟูจิแมค (FujiMAC)</strong>
									เครื่องเติมอากาศและปั๊มลมระบบไดอะแฟรมคุณภาพสูง
									มาตรฐานระดับพรีเมียมนำเข้าจากประเทศญี่ปุ่น (Made in Japan) ขับเคลื่อนด้วยเทคโนโลยี
									Electromagnetic Linear Diaphragm อันล้ำสมัย ช่วยให้อัตราการจ่ายลม (Air Flow Rate)
									สม่ำเสมอและทรงพลังต่อเนื่องยาวนาน โดดเด่นด้านการประหยัดพลังงาน กินไฟต่ำ ทำงานเงียบสนิท
									ไร้เสียงรบกวน พร้อมระบบลดแรงสั่นสะเทือน
									โครงสร้างตัวเรือนอะลูมิเนียมคุณภาพสูงระบายความร้อนได้รวดเร็ว แข็งแรงทนทาน
									ทนต่อทุกสภาพแวดล้อมและความชื้นสูง รองรับการทำงานต่อเนื่อง 24 ชั่วโมงได้อย่างมีเสถียรภาพ
								</p>
								<p class="fujimac-card-subdesc">
									เหมาะอย่างยิ่งสำหรับ <strong>ระบบบำบัดน้ำเสีย</strong> ทุกประเภท,
									<strong>การเพาะเลี้ยงสัตว์น้ำ</strong> (เช่น บ่อปลาคาร์ฟ บ่อกุ้ง บ่อปลา
									และตู้ปลาสวยงาม), งานเติมอากาศทางการแพทย์และห้องปฏิบัติการ
									ตลอดจนระบบอุตสาหกรรมที่ต้องการความน่าเชื่อถือระดับสากล
								</p>
								<div class="fujimac-card-badges">
									<span class="fujimac-badge">✓ มาตรฐาน Made in Japan</span>
									<span class="fujimac-badge">✓ ทำงานเงียบสนิท ประหยัดไฟ</span>
									<span class="fujimac-badge">✓ บ่อปลาคาร์ฟและบำบัดน้ำเสีย</span>
									<span class="fujimac-badge">✓ ทนทาน ใช้งานต่อเนื่อง 24 ชม.</span>
								</div>
							</div>
						</div>

						<!-- TOYO Robotics Brand Information Card -->
						<div id="toyo_brand_card" class="col-12"
							style="{{ $isToyoSelected ? '' : 'display: none;' }}">
							<div class="fujimac-info-box shadow-sm">
								<h2 class="fujimac-card-title">Electric Actuators ยี่ห้อ Toyo robotics</h2>
								<p class="fujimac-card-desc mb-3">
									<strong>Electric Actuator จากแบรนด์ TOYO Robotics</strong> คือ อุปกรณ์ขับเคลื่อนเชิงเส้นด้วยระบบไฟฟ้า (Electric Linear Actuator / Single-axis / Rod Type / Belt Drive) ที่ใช้สำหรับงานระบบอัตโนมัติในโรงงานอุตสาหกรรม (Industrial Automation) ทำหน้าที่เปลี่ยนพลังงานไฟฟ้าให้เป็นการเคลื่อนที่เชิงกลในแนวตรงด้วยความแม่นยำสูง
								</p>

								<h3 class="h6 font-weight-bold text-dark mb-2" style="font-size: 1.05rem;">จุดเด่นและประเภทของ TOYO Electric Actuator</h3>
								<ul class="mb-3 pl-3 text-muted" style="font-size: 0.91rem; line-height: 1.75; color: #475569 !important;">
									<li class="mb-2">
										<strong>ประเภทการขับเคลื่อน (Driving Mechanisms):</strong>
										<ul class="pl-3 mt-1" style="list-style-type: circle;">
											<li><strong>Ball Screw Actuator:</strong> เน้นความแม่นยำสูงในการกำหนดตำแหน่ง และรับแรงผลัก/น้ำหนักได้ดี</li>
											<li><strong>Belt Drive Actuator:</strong> เน้นการเคลื่อนที่ด้วยความเร็วสูงและระยะชัก (Stroke) ที่ยาว</li>
											<li><strong>Rod Type Actuator (กระบอกสูบไฟฟ้า):</strong> ออกแบบมาทดแทนกระบอกลม (Air Cylinder) ควบคุมตำแหน่งและความเร็วได้ยืดหยุ่นกว่า</li>
											<li><strong>Linear Motor Series / Cleanroom / Dust-proof:</strong> รุ่นพิเศษสำหรับงานความเร็วสูงพิเศษ หรือห้องคลีนรูม/ป้องกันฝุ่น</li>
										</ul>
									</li>
									<li class="mb-2">
										<strong>ความแม่นยำสูง:</strong> มีค่าความทำซ้ำ (Repeatability) ละเอียดระดับไมครอน เช่น ซีรีส์ GLTH
									</li>
									<li>
										<strong>การประยุกต์ใช้งาน:</strong> ใช้ในงานหยิบ-วาง (Pick & Place), งานประกอบอัตโนมัติ, งานจ่ายกาวหรือซีลแลนต์ (Dispensing) และงานในสายการผลิตที่ต้องการทำงานต่อเนื่อง
									</li>
								</ul>

								<div class="fujimac-card-badges">
									<span class="fujimac-badge">✓ Ball Screw & Belt Drive</span>
									<span class="fujimac-badge">✓ Rod Type (กระบอกสูบไฟฟ้า)</span>
									<span class="fujimac-badge">✓ Repeatability ระดับไมครอน</span>
									<span class="fujimac-badge">✓ Pick & Place / Automation</span>
									<span class="fujimac-badge">✓ Cleanroom & Dust-proof</span>
								</div>
							</div>
						</div>
						<div class="col-md-12">
							<div class="row" id="main_products">
								<div class="col-sm-6 col-md-6 col-lg-4">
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
	<script>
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

		function type_active(id_, updateUrl) {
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
		}

		function setLeftMenu(id_, mode) {
			if (mode == 0) {
				$("#status_" + id_).text('แสดง');
				$("#sub_" + id_).addClass('hide');
				$("#type_" + id_).removeClass('active');

			} else if (mode == 1) {
				$("#status_" + id_).text('ซ่อน');
				$("#sub_" + id_).removeClass('hide');
				$("#type_" + id_).addClass('active');
				setNameSub(typeNmae[id_], '', id_, '', '');
			} else {
				var data = $("#status_" + id_).text();
				if (data == 'แสดง') {
					$("#status_" + id_).text('ซ่อน');
					$("#sub_" + id_).removeClass('hide');
					$("#type_" + id_).addClass('active');
				} else {
					$("#status_" + id_).text('แสดง');
					$("#sub_" + id_).addClass('hide');
					$("#type_" + id_).removeClass('active');
				}
			}
		}

		function setNameSub(name_type, name_sub, typeId, catId, brandId) {
			var displaySub = (name_sub && name_sub !== '') ? name_sub : name_type;
			$("#item_sub").text(displaySub);
			$("#header_sub").text(name_sub);
			$("#header_type").text(name_type);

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
			str += '<div class="col-sm-6 col-md-6 col-lg-4 ">'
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
				str += '<p class="price my-2">'
				if (!isToyoProd) {
					str += '<span class="badge badge-warning px-3 py-2" style="font-size: 0.95em; background-color: #ffa45c; color: #fff; border-radius: 20px; font-weight: 500;">จัดส่งสินค้าใน 1 - 2 วัน</span>'
				}
				str += '</p>'
				str += '<a target="_blank" href="/product/' + id + '" type="button" class="btn btn-dark btn-sm text-center color-main px-3">';
				str += '<i class="ion-ios-information-circle-outline mr-1"></i>';
				str += '<b> ดูรายละเอียด </b>';
				str += '</a>';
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
				str += '<b> Add to Cart </b>';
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