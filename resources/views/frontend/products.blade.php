{{-- หน้ารวมสินค้าและแคตตาล็อก (Products Catalog — Application-First 2-Layer Architecture) --}}
{{-- ใช้ Header/Footer และ Hero เดิม ปรับปรุงเฉพาะ section เนื้อหาภายในหน้า /products รองรับทั้ง Desktop และ Mobile Portrait --}}
@php
	$selectedType = strtolower(trim((string) (request('type') ?? request('category') ?? '')));
	$selectedBrandParam = strtolower(trim((string) request('brand', '')));
	$selectedAppParam = strtolower(trim((string) request('app', '')));
	$initialSearchQuery = trim((string) request('q', ''));
	$isFujiMacSelected = ($selectedType === 'fujimac' || $selectedBrandParam === 'fujimac');
	$isToyoSelected = ($selectedType === 'toyo_robotics' || $selectedBrandParam === 'toyo_robotics');
	$isShirotaSelected = ($selectedType === 'shirota' || $selectedType === '19' || $selectedBrandParam === 'shirota');
	$isIchinenSelected = ($selectedType === 'ichinen' || $selectedType === '20' || $selectedBrandParam === 'ichinen' || $selectedAppParam === 'chemicals');

	$shirotaFaqs = dr_is_en()
		? [
			[
				'q' => 'What is the difference between SHIROTA TSW-416P and TSW-418P 1/2" impact wrenches?',
				'a' => 'Both are 1/2" (4-hun) Twin Hammer air impact wrenches with 8,000/8,500 rpm speed and NPT 1/4 air inlet. TSW-416P delivers 450 Nm max torque (up to M18) in an ultra-light 1.1 kg body, while TSW-418P delivers 850 Nm max torque (up to M20) at 1.8 kg for heavier wheel and engine work.',
			],
			[
				'q' => 'When should I choose the SHIROTA TSW-624P 3/4" impact wrench?',
				'a' => 'Choose TSW-624P when you need heavy-duty torque up to 1,650 Nm for bolts up to M24—such as medium truck wheels, heavy engine overhaul, construction, bridges, marine, and industrial machinery—while keeping weight down to only 3.3 kg.',
			],
			[
				'q' => 'What is the difference between SHIROTA TSR-320 (3/8") and TSR-480 (1/2") air ratchets?',
				'a' => 'TSR-320 is a compact 3/8" air ratchet (165 mm, 0.50 kg, 0–25 Nm, 250 rpm, 0.35 m³/min) built for tight spaces. TSR-480 is a heavier-duty 1/2" air ratchet (263 mm, 1.16 kg, 0–85 Nm, 160 rpm, 0.45 m³/min) for higher torque applications.',
			],
			[
				'q' => 'What is the Twin Hammer mechanism in SHIROTA air impact wrenches?',
				'a' => 'Twin Hammer uses two balanced hammers striking the anvil simultaneously on opposite sides, producing higher torque output, smoother high-speed operation, less vibration/kickback, and longer tool life.',
			],
			[
				'q' => 'Are SHIROTA tools genuinely Made in Japan and are spare parts available in Thailand?',
				'a' => 'Yes. SHIROTA air tools supplied by Duck Riders are 100% Made in Japan with official technical support, fast B2B quotations, local stock, and genuine replacement spare parts available for all 5 models.',
			],
		]
		: [
			[
				'q' => 'บล็อกลม 4 หุน (1/2") SHIROTA รุ่น TSW-416P กับ TSW-418P ต่างกันอย่างไร?',
				'a' => 'ทั้งสองรุ่นเป็นบล็อกลม 4 หุน (1/2") ระบบ Twin Hammer ความเร็วรอบหมุนขวา 8,000 rpm / ซ้าย 8,500 rpm และช่องลม NPT 1/4 เท่ากัน โดยรุ่น TSW-416P แรงบิดสูงสุด 450 Nm รองรับน็อต M18 น้ำหนักเบาเพียง 1.1 kg ส่วนรุ่น TSW-418P แรงบิดสูงสุด 850 Nm รองรับน็อต M20 น้ำหนัก 1.8 kg เหมาะกับงานหนักกว่า',
			],
			[
				'q' => 'งานแบบไหนควรเลือกบล็อกลม 6 หุน (3/4") SHIROTA TSW-624P?',
				'a' => 'เหมาะสำหรับงานหนักที่ต้องการแรงบิดสูงถึง 1,650 Nm รองรับสกรูขนาด M24 เช่น งานถอดล้อรถบรรทุกขนาดกลาง งานซ่อมบำรุงเครื่องยนต์ขนาดใหญ่ งานก่อสร้าง สะพาน เรือ และเครื่องจักรอุตสาหกรรม โดยยังมีน้ำหนักเบาเพียง 3.3 kg และสะบัดน้อย',
			],
			[
				'q' => 'ด้ามฟรีลม SHIROTA รุ่น TSR-320 (3/8") กับ TSR-480 (1/2") ต่างกันอย่างไร?',
				'a' => 'TSR-320 เป็นด้ามฟรีลมขนาด 3/8" ยาว 165 mm น้ำหนัก 0.50 kg แรงบิด 0-25 Nm ความเร็ว 250 rpm ใช้ลม 0.35 m³/min เน้นงานในพื้นที่แคบ ส่วน TSR-480 ขนาด 1/2" ยาว 263 mm น้ำหนัก 1.16 kg แรงบิด 0-85 Nm ความเร็ว 160 rpm ใช้ลม 0.45 m³/min เหมาะกับงานที่ต้องการแรงบิดสูงกว่า',
			],
			[
				'q' => 'ระบบ Twin Hammer (ค้อนคู่) ในบล็อกลม SHIROTA มีข้อดีอย่างไร?',
				'a' => 'กลไก Twin Hammer ใช้ค้อนคู่กระแทกพร้อมกันทั้งสองด้านของแกนเพลา ทำให้เกิดแรงบิดสมดุลและสูงกว่าระบบทั่วไป รอบนิ่ง เสียงเงียบ ลดแรงสะบัดต่อข้อมือผู้ใช้งาน และยืดอายุการใช้งานของชิ้นส่วนภายใน',
			],
			[
				'q' => 'สินค้า SHIROTA ที่จำหน่ายโดย Duck Riders เป็นของแท้และมีอะไหล่หรือไม่?',
				'a' => 'เป็นเครื่องมือลม SHIROTA (ชิโรต้า) ของแท้ Made in Japan 100% พร้อมออกใบเสนอราคาไว ทีมวิศวกรให้คำแนะนำการเลือกใช้รุ่นที่เหมาะสม และรองรับอะไหล่แท้สำหรับงานซ่อมบำรุงครบทั้ง 5 รุ่น',
			],
		];

	$shirotaComparisonRows = [
		[
			'id' => 55,
			'model' => 'TSW-416P',
			'category' => dr_is_en() ? '1/2" Impact Wrench' : 'บล็อกลม 4 หุน (1/2")',
			'size' => '1/2"',
			'torque' => '450 Nm',
			'bolt_len' => 'M18',
			'speed' => dr_is_en() ? 'CW 8,000 / CCW 8,500 rpm' : 'ขวา 8,000 / ซ้าย 8,500 rpm',
			'inlet' => 'NPT 1/4',
			'hose' => '3/8" (9.5mm)',
			'weight' => '1.1 kg',
			'extra' => 'Twin Hammer',
		],
		[
			'id' => 56,
			'model' => 'TSW-418P',
			'category' => dr_is_en() ? '1/2" Impact Wrench' : 'บล็อกลม 4 หุน (1/2")',
			'size' => '1/2"',
			'torque' => '850 Nm',
			'bolt_len' => 'M20',
			'speed' => dr_is_en() ? 'CW 8,000 / CCW 8,500 rpm' : 'ขวา 8,000 / ซ้าย 8,500 rpm',
			'inlet' => 'NPT 1/4',
			'hose' => '3/8" (9.5mm)',
			'weight' => '1.8 kg',
			'extra' => 'Twin Hammer',
		],
		[
			'id' => 57,
			'model' => 'TSW-624P',
			'category' => dr_is_en() ? '3/4" Impact Wrench' : 'บล็อกลม 6 หุน (3/4")',
			'size' => '3/4"',
			'torque' => '1,650 Nm',
			'bolt_len' => 'M24',
			'speed' => dr_is_en() ? 'CW 6,000 / CCW 6,500 rpm' : 'ขวา 6,000 / ซ้าย 6,500 rpm',
			'inlet' => 'NPT 1/4',
			'hose' => '1/2" (12.7mm)',
			'weight' => '3.3 kg',
			'extra' => 'Twin Hammer',
		],
		[
			'id' => 58,
			'model' => 'TSR-320',
			'category' => dr_is_en() ? '3/8" Air Ratchet' : 'ด้ามฟรีลม 3/8"',
			'size' => '3/8"',
			'torque' => '0–25 Nm',
			'bolt_len' => '165 mm',
			'speed' => '250 rpm',
			'inlet' => '1/4 PT',
			'hose' => '3/8" (9.5mm)',
			'weight' => '0.50 kg',
			'extra' => '0.35 m³/min',
		],
		[
			'id' => 59,
			'model' => 'TSR-480',
			'category' => dr_is_en() ? '1/2" Air Ratchet' : 'ด้ามฟรีลม 1/2"',
			'size' => '1/2"',
			'torque' => '0–85 Nm',
			'bolt_len' => '263 mm',
			'speed' => '160 rpm',
			'inlet' => '1/4 PT',
			'hose' => '3/8" (9.5mm)',
			'weight' => '1.16 kg',
			'extra' => '0.45 m³/min',
		],
	];

	if (dr_is_en()) {
		$productsTitle = $isFujiMacSelected
			? 'Genuine FujiMAC Air Pumps (40RⅡ–300RⅡ) In Stock | Duck Riders'
			: ($isToyoSelected
				? 'TOYO Robotics Electric Actuators, Ball Screws & Cylinders | Duck Riders'
				: ($isShirotaSelected
					? 'SHIROTA Air Impact Wrenches & Pneumatic Ratchets (Made in Japan) | Duck Riders'
					: ($isIchinenSelected
						? 'ICHINEN Chemicals Maintenance Sprays & NDT Kits (Japan) | Duck Riders'
						: 'Industrial Automation Products & FujiMAC Air Pumps | Duck Riders')));

		$productsDesc = $isFujiMacSelected
			? 'Authorized supplier of Made-in-Japan FujiMAC diaphragm air pumps (40RⅡ–300RⅡ). Ready local stock, fast quotation, genuine spare parts, and engineering support by Duck Riders.'
			: ($isToyoSelected
				? 'TOYO Robotics Electric Actuators (GTH, ETH, ETB, Rod Type, CGTH, CHG2) with micron-level precision. Ready stock and custom integration by Duck Riders.'
				: ($isShirotaSelected
					? '100% Made-in-Japan SHIROTA pneumatic tools: 1/2" & 3/4" Twin Hammer air impact wrenches (TSW-416P, TSW-418P, TSW-624P) and 3/8" & 1/2" air ratchets (TSR-320, TSR-480). Fast quote & genuine parts from Duck Riders.'
					: ($isIchinenSelected
						? 'ICHINEN Chemicals Japan industrial sprays (9 models): RUST JET 000107, STAINLESS CUT F 000115, Electric Parts Cleaner 000117, Micro Check NDT 000141/143/145, Dry Lubricant 000186, and 840ml brake cleaners 000598/000600. Request a quote.'
						: 'Shop industrial automation components, FujiMAC diaphragm air pumps, TOYO Robotics actuators, SHIROTA air tools, sensors, inverters, and machine spare parts from Duck Riders.')));

		$productsKeywords = $isShirotaSelected
			? 'SHIROTA, SHIROTA air impact wrench, SHIROTA pneumatic ratchet, TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480, Twin Hammer, Made in Japan air tools, Duck Riders'
			: ($isFujiMacSelected
				? 'FujiMAC, FujiMAC 40R2, FujiMAC 100R2, diaphragm air pump, Made in Japan aerator, Duck Riders'
				: ($isToyoSelected
					? 'TOYO Robotics, Electric Actuator, GTH, ETH, ETB, Rod Type, CGTH, CHG2, Duck Riders'
					: ($isIchinenSelected
						? 'ICHINEN Chemicals, 000107, 000115, 000117, 000141, 000143, 000145, 000186, 000598, 000600, RUST JET, STAINLESS CUT, Micro Check NDT, NX600 SUPER-MAX, Duck Riders'
						: 'Duck Riders, industrial automation, FujiMAC, TOYO Robotics, SHIROTA, ICHINEN Chemicals, sensors, inverters')));
	} else {
		$productsTitle = $isFujiMacSelected
			? 'ปั๊มลม FujiMAC ของแท้ ทุกรุ่น (40RⅡ–300RⅡ) มีสต็อกพร้อมส่ง | Duck Riders'
			: ($isToyoSelected
				? 'TOYO Robotics Electric Actuator บอลสกรู กระบอกสูบไฟฟ้า มีสต็อกพร้อมส่ง | Duck Riders'
				: ($isShirotaSelected
					? 'บล็อกลมและด้ามฟรีลม SHIROTA (ชิโรต้า) ของแท้ Made in Japan | Duck Riders'
					: ($isIchinenSelected
						? 'เคมีภัณฑ์อุตสาหกรรม ICHINEN Chemicals (9 รุ่น) ขอใบเสนอราคา | Duck Riders'
						: 'สินค้าและอุปกรณ์อุตสาหกรรม | ปั๊มลมไดอะแฟรม FujiMAC | Duck Riders')));

		$productsDesc = $isFujiMacSelected
			? 'จำหน่ายเครื่องเติมอากาศและปั๊มลมไดอะแฟรม FujiMAC (Made in Japan) ทุกรุ่น มีสต็อกพร้อมส่ง ออกใบเสนอราคาไว พร้อมทีมวิศวกรให้คำปรึกษาและบริการอะไหล่แท้โดย Duck Riders'
			: ($isToyoSelected
				? 'ตัวแทนจำหน่าย TOYO Robotics Electric Actuator (GTH, ETH, ETB, Rod Type, CGTH, CHG2) ความแม่นยำสูงระดับไมครอน มีสต็อกพร้อมส่ง ทีมวิศวกรให้คำปรึกษาและออกแบบระบบโดย Duck Riders'
				: ($isShirotaSelected
					? 'จำหน่ายบล็อกลม 4 หุน (1/2") TSW-416P, TSW-418P บล็อกลม 6 หุน (3/4") TSW-624P ระบบ Twin Hammer และด้ามฟรีลม 3/8" TSR-320, 1/2" TSR-480 แบรนด์ SHIROTA (ชิโรต้า) Made in Japan 100% ขอใบเสนอราคาไว พร้อมอะไหล่แท้ โดย Duck Riders'
					: ($isIchinenSelected
						? 'เคมีภัณฑ์บำรุงรักษาอุตสาหกรรม ICHINEN Chemicals (ญี่ปุ่น) ครบ 9 รุ่น: RUST JET 000107, STAINLESS CUT F 000115, ล้างแผงวงจร 000117, Micro Check NDT 000141/143/145, หล่อลื่นแห้ง PTFE 000186 และล้างเบรก 840ml 000598/000600 ขอใบเสนอราคาไว'
						: 'รวมสินค้าและอุปกรณ์ระบบอัตโนมัติอุตสาหกรรม ปั๊มลมระบบไดอะแฟรม FujiMAC เครื่องมือลม SHIROTA เคมีภัณฑ์ ICHINEN เซนเซอร์ อินเวอร์เตอร์ และอะไหล่เครื่องจักร โดย Duck Riders')));

		$productsKeywords = $isShirotaSelected
			? 'บล็อกลม SHIROTA, ชิโรต้า, บล็อกลม 4 หุน, บล็อกลม 6 หุน, ด้ามฟรีลม SHIROTA, TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480, Twin Hammer, เครื่องมือลมญี่ปุ่น, Made in Japan, Duck Riders'
			: ($isFujiMacSelected
				? 'ปั๊มลม FujiMAC, เครื่องเติมอากาศ ฟูจิแมค, MAC40RII, MAC100RII, ปั๊มลมไดอะแฟรม, บ่อปลาคาร์ฟ, บำบัดน้ำเสีย, Duck Riders'
				: ($isToyoSelected
					? 'TOYO Robotics, Electric Actuator, กระบอกสูบไฟฟ้า, บอลสกรู, GTH, ETH, ETB, Rod Type, CGTH, CHG2, Duck Riders'
					: ($isIchinenSelected
						? 'ICHINEN Chemicals, เคมีภัณฑ์โรงงาน, สเปรย์กันสนิม 000107, น้ำมันตัดกลึง 000115, สเปรย์ล้างแผงวงจร 000117, น้ำยาเช็ครอยร้าว NDT Micro Check, 000141, 000143, 000145, สเปรย์หล่อลื่นแห้ง 000186, สเปรย์ล้างเบรก 000598, NX600 000600, Duck Riders'
						: 'Duck Riders, อุปกรณ์อุตสาหกรรม, ปั๊มลม FujiMAC, TOYO Robotics, บล็อกลม SHIROTA, เคมีภัณฑ์ ICHINEN, เซนเซอร์, อินเวอร์เตอร์')));
	}

	$productsCanonical = $isFujiMacSelected
		? 'https://www.duckriders.co.th/products?type=fujimac'
		: ($isToyoSelected
			? 'https://www.duckriders.co.th/products?type=toyo_robotics'
			: ($isShirotaSelected
				? 'https://www.duckriders.co.th/products?type=shirota'
				: ($isIchinenSelected
					? 'https://www.duckriders.co.th/products?app=chemicals'
					: 'https://www.duckriders.co.th/products')));

	$productsOgImg = $isFujiMacSelected
		? 'https://www.duckriders.co.th/backend/img/products/product_40/product_image_40/fujimac_40r2_thumb.png'
		: ($isToyoSelected
			? 'https://www.duckriders.co.th/backend/img/products/product_49/product_image_49/GTH8@2x.webp'
			: ($isShirotaSelected
				? 'https://www.duckriders.co.th/backend/img/products/product_56/product_image_56/TSW-418P.jpg'
				: ($isIchinenSelected
					? 'https://www.duckriders.co.th/backend/img/products/product_60/product_image_60/JIP107_Rust_Jet_420ml.png'
					: 'https://www.duckriders.co.th/frontend/img/bg_title.webp')));

	$ichinenFaqs = dr_is_en()
		? [
			[
				'q' => 'What ICHINEN Chemicals products does Duck Riders supply?',
				'a' => 'Duck Riders supplies 9 industrial maintenance models: 000107 RUST JET (420 ml), 000115 STAINLESS CUT F (420 ml), 000117 Electric Parts Cleaner (420 ml), Micro Check NDT trio 000141/000143/000145 (420 ml each), 000186 PTFE Dry Lubricant (65 ml), 000598 Parts & Brake Cleaner 840 (840 ml), and 000600 NX600 SUPER-MAX (840 ml).',
			],
			[
				'q' => 'Why are prices not shown on ICHINEN chemical products?',
				'a' => 'All 9 ICHINEN Chemicals products are offered on a Request-a-Quote basis for accurate B2B and carton volume pricing. Click Request Quote on any product to send a quotation request.',
			],
			[
				'q' => 'Which Micro Check sprays make a complete dye penetrant (NDT/PT) inspection kit?',
				'a' => 'A complete 4-step inspection uses 000141 Micro Check Cleaner (steps 1 & 3), 000143 Micro Check Penetrating Solution (step 2, red dye, 5–6 min dwell), and 000145 Micro Check Development Solution (step 4, white powder coat, JIS Z 2343-2 Level 2).',
			],
			[
				'q' => 'What is the difference between 000598 and 000600 NX600 brake cleaners?',
				'a' => 'Both are 840 ml jumbo cans with inverted spray capability. 000598 (30 cans/carton) is economical everyday cleaning (2/3 power, PRTR Not Applicable), while 000600 NX600 SUPER-MAX (24 cans/carton) provides maximum 3/3 cleaning power for heavy industrial grease.',
			],
		]
		: [
			[
				'q' => 'Duck Riders จำหน่ายเคมีภัณฑ์ ICHINEN Chemicals รุ่นใดบ้าง?',
				'a' => 'จำหน่ายครบ 9 รุ่น: 000107 RUST JET (420 ml), 000115 STAINLESS CUT F (420 ml), 000117 Electric Parts Cleaner (420 ml), ชุดตรวจรอยร้าว Micro Check NDT 000141/000143/000145 (420 ml), 000186 Dry Lubricant PTFE (65 ml), 000598 Parts & Brake Cleaner 840 (840 ml) และ 000600 NX600 SUPER-MAX (840 ml)',
			],
			[
				'q' => 'ทำไมสินค้า ICHINEN จึงไม่แสดงราคาหน้าเว็บ?',
				'a' => 'เคมีภัณฑ์ ICHINEN ทั้ง 9 รุ่นจำหน่ายในรูปแบบขอใบเสนอราคา (Request a Quote) เพื่อเสนอราคาที่เหมาะกับจำนวนสั่งซื้อปลีกและยกลังของลูกค้าองค์กร สามารถกดปุ่มขอใบเสนอราคาที่สินค้าที่ต้องการได้ทันที',
			],
			[
				'q' => 'ชุดน้ำยาตรวจหารอยร้าว Micro Check NDT ต้องใช้กี่กระป๋องและลำดับอย่างไร?',
				'a' => 'ใช้ครบ 3 รหัสใน 4 ขั้นตอน: 1) 000141 Cleaner ล้างผิว → 2) 000143 Penetrating สีแดงทิ้งไว้ 5–6 นาที → 3) 000141 Cleaner เช็ดส่วนเกิน → 4) 000145 Development สีขาวแสดงรอยร้าวละเอียด 1 µm × 10 µm',
			],
			[
				'q' => 'สเปรย์ล้างเบรก 840 ml รุ่น 000598 กับ 000600 NX600 ต่างกันอย่างไร?',
				'a' => 'ทั้งคู่เป็นกระป๋องจัมโบ้ 840 ml พ่นกลับหัวได้ โดย 000598 (30 กระป๋อง/ลัง) เน้นความคุ้มค่า พลังล้าง 2/3 ส่วน 000600 NX600 SUPER-MAX (24 กระป๋อง/ลัง) ให้พลังล้างสูงสุด 3/3 สำหรับคราบน้ำมันและจาระบีฝังแน่น',
			],
		];

	$productsSchemaGraph = [
		[
			'@type' => 'CollectionPage',
			'name' => $productsTitle,
			'description' => $productsDesc,
			'url' => $productsCanonical,
			'inLanguage' => dr_is_en() ? 'en' : 'th',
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
					'name' => $isFujiMacSelected
						? 'FujiMAC Air Pumps'
						: ($isToyoSelected
							? 'TOYO Robotics'
							: ($isShirotaSelected
								? (dr_is_en() ? 'SHIROTA Air Tools' : 'บล็อกลมและด้ามฟรีลม SHIROTA')
								: __('catalog.products.all_products'))),
					'item' => $productsCanonical,
				],
			],
		],
	];

	// ============================================================
	// รวมข้อมูลสินค้า (คงลำดับ FujiMAC 40..48, TOYO 49..54, SHIROTA 55..59 และรายการอื่นจาก DB)
	// ============================================================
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
	$toyoDefs = [
		49 => [99, 'GTH Series Ball Screw Actuator', 'GTH8@2x.webp', 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก'],
		50 => [100, 'ETH Series Ball Screw Actuator', 'ETH.webp', 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐาน TOYO ETH Series โครงสร้างทนทาน สำหรับงานประกอบและวางตำแหน่ง'],
		51 => [101, 'Rod Type Actuator (Electric Piston Actuator)', 'Y-SERIES.png', 'กระบอกสูบไฟฟ้า TOYO Rod Type Actuator (Electric Piston) รุ่น Y43–Y65 ระยะชัก 50–700 มม. รับโหลดแนวราบสูงสุด 110 กก. แม่นยำ ±0.01 มม.'],
		52 => [102, 'ETB Series Belt Drive Actuators', 'ETB14M@2x.webp', 'แอคชูเอเตอร์ระบบสายพานความเร็วสูง ระยะชักยาวพิเศษ TOYO ETB Series ความเร็วสูงสุด 5000 มม./วินาที'],
		53 => [103, 'CGTH Series Motor Integrated Actuators', 'CGTH5@2x.webp', 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน'],
		54 => [104, 'CHG2 Series Electric Gripper', 'CHG2@2x.webp', 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.'],
	];

	$shirotaDefs = [
		55 => [105, 'SHIROTA TSW-416P บล็อกลม 4 หุน (1/2")', 'SHIROTA TSW-416P 1/2" Air Impact Wrench', 'TSW-416P.jpg', 'บล็อกลม 4 หุน (1/2") SHIROTA TSW-416P Made in Japan 100% ระบบ Twin Hammer (ค้อนคู่) แรงบิดสูงสุด 450 Nm รองรับสกรู M18 ความเร็วรอบ 8,000/8,500 rpm น้ำหนักเบา 1.1 kg เสียงรบกวนต่ำ แรงสะบัดต่ำ', '100% Made-in-Japan SHIROTA TSW-416P 1/2" Twin Hammer air impact wrench. Max torque 450 Nm, bolt capacity M18, 8,000/8,500 rpm, ultra-lightweight 1.1 kg, low noise & low kickback.', 'TSW-416P', 'บล็อกลม (Air Impact Wrench)'],
		56 => [105, 'SHIROTA TSW-418P บล็อกลม 4 หุน (1/2")', 'SHIROTA TSW-418P 1/2" Air Impact Wrench', 'TSW-418P.jpg', 'บล็อกลม 4 หุน (1/2") SHIROTA TSW-418P รุ่นยอดนิยม Made in Japan 100% ระบบ Twin Hammer (ค้อนคู่) แรงบิดสูงสุด 850 Nm รองรับสกรู M20 ความเร็วรอบ 8,000/8,500 rpm น้ำหนัก 1.8 kg เสียงรบกวนต่ำ แรงสะบัดต่ำ', 'Best-selling 100% Made-in-Japan SHIROTA TSW-418P 1/2" Twin Hammer air impact wrench. Max torque 850 Nm, bolt capacity M20, 8,000/8,500 rpm, lightweight 1.8 kg, low noise & low kickback.', 'TSW-418P', 'บล็อกลม (Air Impact Wrench)'],
		57 => [105, 'SHIROTA TSW-624P บล็อกลม 6 หุน (3/4")', 'SHIROTA TSW-624P 3/4" Air Impact Wrench', 'TSW-624P.jpg', 'บล็อกลม 6 หุน (3/4") SHIROTA TSW-624P นวัตกรรมใหม่ Made in Japan 100% ระบบ Twin Hammer แรงบิดสูงสุด 1,650 Nm รองรับสกรู M24 แรงกว่า เงียบกว่า น้ำหนักเบากว่า (3.3 kg) สะบัดน้อยกว่า', 'Heavy-duty 100% Made-in-Japan SHIROTA TSW-624P 3/4" Twin Hammer air impact wrench. Max torque 1,650 Nm, bolt capacity M24, 3.3 kg lightweight — stronger, quieter, lower kickback.', 'TSW-624P', 'บล็อกลม (Air Impact Wrench)'],
		58 => [106, 'SHIROTA TSR-320 ด้ามฟรีลม 3/8"', 'SHIROTA TSR-320 3/8" Air Ratchet Wrench', 'TSR-320.jpg', 'ด้ามฟรีลม 3/8" SHIROTA TSR-320 Made in Japan 100% ขนาดกะทัดรัด ยาว 165 mm น้ำหนักเบา 0.50 kg แรงบิดสูงสุด 0-25 Nm ความเร็วรอบ 250 rpm ปริมาณลม 0.35 m³/min ทนทานสูง อายุการใช้งานยาวนาน', 'Compact 100% Made-in-Japan SHIROTA TSR-320 3/8" air ratchet wrench. Length 165 mm, weight 0.50 kg, max torque 0-25 Nm, 250 rpm, air consumption 0.35 m³/min, high durability.', 'TSR-320', 'ด้ามฟรีลม (Air Ratchet Wrench)'],
		59 => [106, 'SHIROTA TSR-480 ด้ามฟรีลม 1/2"', 'SHIROTA TSR-480 1/2" Air Ratchet Wrench', 'TSR-480.jpg', 'ด้ามฟรีลม 1/2" SHIROTA TSR-480 Made in Japan 100% ขนาดกะทัดรัด ยาว 263 mm น้ำหนัก 1.16 kg แรงบิดสูงสุด 0-85 Nm ความเร็วรอบ 160 rpm ปริมาณลม 0.45 m³/min ทนทานสูง อายุการใช้งานยาวนาน', 'Heavy-duty 100% Made-in-Japan SHIROTA TSR-480 1/2" air ratchet wrench. Length 263 mm, weight 1.16 kg, max torque 0-85 Nm, 160 rpm, air consumption 0.45 m³/min, high durability.', 'TSR-480', 'ด้ามฟรีลม (Air Ratchet Wrench)'],
	];

	// ข้อมูลสำรองสินค้าเคมีภัณฑ์ ICHINEN (เฉพาะ 1-7 และ 11-12; ไม่รวม 8-10)
	$ichinenDefs = [
		60 => [107, 'ICHINEN 000107 (JIP107) RUST JET สเปรย์ป้องกันสนิมและไล่ความชื้น 420 ml', 'ICHINEN 000107 (JIP107) RUST JET Water-Displacing Rust Inhibitor 420 ml', 'JIP107_Rust_Jet_420ml.png', 'สเปรย์ป้องกันสนิมชนิดแทนที่น้ำ/ไล่ความชื้น 420 ml ป้องกันสนิมในอาคาร 24 เดือน+ Salt Spray >120 ชม. ปลอดภัยต่อหน้าสัมผัสไฟฟ้า', 'Water-displacing anti-rust spray (420 ml). Indoor protection >24 months, salt spray >120 hrs, safe for electrical contacts.', '000107', '420 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'สเปรย์ป้องกันสนิมและไล่ความชื้น'],
		61 => [108, 'ICHINEN 000115 (JIP115) STAINLESS CUT F น้ำมันตัดกลึงสูตรไร้คลอรีน 420 ml', 'ICHINEN 000115 (JIP115) STAINLESS CUT F Chlorine-Free Cutting Lubricant 420 ml', 'JIP115_Stainless_Cut_F_420ml.png', 'สเปรย์น้ำมันตัดกลึงสูตรไร้คลอรีน 420 ml สำหรับเหล็ก สเตนเลส อะลูมิเนียม ไทเทเนียม ลดควันและยืดอายุคมตัด หัวฉีด 2-Way', 'Chlorine-free cutting and tapping lubricant spray (420 ml) for steel, stainless steel, aluminum & titanium.', '000115', '420 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'น้ำมันตัดกลึงและหล่อลื่น'],
		62 => [109, 'ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER สเปรย์ล้างอุปกรณ์ไฟฟ้าและอิเล็กทรอนิกส์ 420 ml', 'ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER Quick-Drying 420 ml', 'JIP117_Electronic_Parts_Cleaner_420ml.png', 'สเปรย์ล้างแผงวงจรและหน้าสัมผัสไฟฟ้าแบบแห้งเร็ว 420 ml ผลกระทบต่อพลาสติก/ยางต่ำ พ่นกลับหัวได้ หัวฉีด 2-Way', 'Quick-drying PCB and electrical contact cleaner (420 ml), low impact on resins/rubbers, bottom-up spray OK.', '000117', '420 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'สเปรย์ล้างทำความสะอาด'],
		63 => [110, 'ICHINEN 000141 (JIP141) MICRO CHECK CLEANER น้ำยาล้างทำความสะอาดผิว (NDT ขั้นตอนที่ 1 & 3) 420 ml', 'ICHINEN 000141 (JIP141) MICRO CHECK CLEANER Dye Penetrant Testing 420 ml', 'JIP141_Micro_Check_Cleaner_420ml.png', 'น้ำยาล้างผิวใสไม่มีสีสำหรับชุดตรวจหารอยร้าวแบบไม่ทำลาย (NDT/PT) ใช้ขั้นตอนที่ 1 และ 3 ขนาด 420 ml', 'Colorless cleaner/remover for Micro Check dye penetrant testing (steps 1 & 3), 420 ml.', '000141', '420 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'น้ำยาตรวจหารอยร้าว (NDT)'],
		64 => [110, 'ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION น้ำยาแทรกซึมสีแดง (NDT ขั้นตอนที่ 2) 420 ml', 'ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION Dye Penetrant 420 ml', 'JIP143_Micro_Check_Penetration_420ml.png', 'น้ำยาแทรกซึมสีแดงสำหรับตรวจหารอยร้าวและตามด (NDT/PT) ขั้นตอนที่ 2 ขนาด 420 ml', 'Red liquid dye penetrant for detecting invisible micro-cracks & pinholes (step 2), 420 ml.', '000143', '420 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'น้ำยาตรวจหารอยร้าว (NDT)'],
		65 => [110, 'ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION น้ำยาแสดงผลสีขาว (NDT ขั้นตอนที่ 4) 420 ml', 'ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION Dye Penetrant 420 ml', 'JIP145_Micro_Check_Development_420ml.png', 'น้ำยาแสดงผลผงสีขาวสำหรับชุดตรวจหารอยร้าว Micro Check (NDT/PT) ขั้นตอนที่ 4 มาตรฐาน JIS Z 2343-2 ขนาด 420 ml', 'White powder developer spray for Micro Check PT flaw inspection (step 4), JIS Z 2343-2, 420 ml.', '000145', '420 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'น้ำยาตรวจหารอยร้าว (NDT)'],
		66 => [108, 'ICHINEN 000186 (JIP186) DRY LUBRICANT สเปรย์หล่อลื่นชนิดแห้ง PTFE 65 ml', 'ICHINEN 000186 (JIP186) DRY LUBRICANT PTFE Dispersion Spray 65 ml', 'JIP186_Dry_Lubricant_65ml.png', 'สเปรย์หล่อลื่นฟิล์มแห้ง PTFE 65 ml ไม่เหนียวไม่จับฝุ่น เหมาะกับพลาสติก ยาง แก้เสียงสายพาน V-belt ทนความร้อน 250°C', 'Non-sticky PTFE dry-film lubricant (65 ml) for plastics, rubbers & V-belt squeak elimination. Heat resistant 250°C.', '000186', '65 ml', '48 กระป๋อง / ลัง', '48 cans / carton', 'น้ำมันตัดกลึงและหล่อลื่น'],
		67 => [109, 'ICHINEN 000598 PARTS & BRAKE CLEANER 840 สเปรย์ล้างชิ้นส่วนและเบรก กระป๋องจัมโบ้ 840 ml', 'ICHINEN 000598 PARTS & BRAKE CLEANER 840 Jumbo Can 840 ml', 'JIP598_Parts_Brake_Cleaner_840ml.png', 'สเปรย์ล้างชิ้นส่วนโลหะและระบบเบรกกระป๋องจัมโบ้สุดคุ้ม 840 ml พ่นกลับหัวได้ ความเป็นพิษต่ำ ไม่กัดกร่อนโลหะ', 'Economy 840 ml jumbo-can parts & brake cleaner spray. Bottom-up OK, low toxicity, non-corrosive to metals.', '000598', '840 ml', '30 กระป๋อง / ลัง', '30 cans / carton', 'สเปรย์ล้างทำความสะอาด'],
		68 => [109, 'ICHINEN 000600 NX600 STRONG POWER PARTS & BRAKE CLEANER SUPER-MAX 840 ml', 'ICHINEN 000600 NX600 Strong Power Parts & Brake Cleaner SUPER-MAX 840 ml', 'NX600_Super_Max_Cleaner_840ml.png', 'สเปรย์ล้างชิ้นส่วนและเบรกพลังแรงพิเศษ (NX600 SUPER-MAX) 840 ml พลังล้างระดับสูงสุด 3 ดาว พ่นกลับหัวได้', 'Maximum-strength 840 ml jumbo parts & brake cleaner (NX600 SUPER-MAX). Top 3/3 cleaning power, bottom-up OK.', '000600', '840 ml', '24 กระป๋อง / ลัง', '24 cans / carton', 'สเปรย์ล้างทำความสะอาด'],
	];

	$existingById = [];
	$otherProducts = [];
	if (isset($product)) {
		foreach ($product as $pItem) {
			if (isset($pItem->id) && (isset($fujimacDefs[$pItem->id]) || isset($toyoDefs[$pItem->id]) || isset($shirotaDefs[$pItem->id]) || isset($ichinenDefs[$pItem->id]))) {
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

	$fujiList = [];
	foreach ($fujimacDefs as $fid => $fdef) {
		if (isset($existingById[$fid])) {
			$fujiList[] = $localizeProductItem($existingById[$fid]);
		} else {
			$fujiList[] = (object) [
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
				'description' => '<p>' . $fdef[3] . '</p>',
			];
		}
	}

	$toyoList = [];
	$toyoSeriesMap = [
		49 => 'GTH Series',
		50 => 'ETH Series',
		51 => 'Rod Type Actuator',
		52 => 'ETB Series',
		53 => 'CGTH Series',
		54 => 'CHG2 Series',
	];
	foreach ($toyoDefs as $tid => $tdef) {
		if (isset($existingById[$tid])) {
			$toyoList[] = $localizeProductItem($existingById[$tid]);
		} else {
			$toyoList[] = (object) [
				'id' => $tid,
				'original_price' => 0,
				'sale_price' => 0,
				'name' => $tdef[1],
				'created_at' => date('Y-m-d H:i:s'),
				'product_type_id' => 18,
				'product_type_name' => 'TOYO Robotics',
				'product_category_id' => $tdef[0],
				'product_category_name' => $toyoSeriesMap[$tid] ?? $tdef[1],
				'product_brand_id' => 61,
				'product_brand_name' => 'TOYO Robotics',
				'img' => $tdef[2],
				'about' => $tdef[3],
				'description' => '<p>' . $tdef[3] . '</p>',
			];
		}
	}

	$shirotaProducts = [];
	foreach ($shirotaDefs as $sid => $sdef) {
		if (isset($existingById[$sid])) {
			$shirotaProducts[] = $localizeProductItem($existingById[$sid]);
		} else {
			$shirotaProducts[] = (object) [
				'id' => $sid,
				'original_price' => 0,
				'sale_price' => 0,
				'name' => dr_is_en() ? $sdef[2] : $sdef[1],
				'model_name' => $sdef[6],
				'created_at' => date('Y-m-d H:i:s'),
				'product_type_id' => 19,
				'product_type_name' => 'SHIROTA',
				'product_category_id' => $sdef[0],
				'product_category_name' => dr_is_en() ? ($sdef[0] === 105 ? 'Air Impact Wrench' : 'Air Ratchet Wrench') : $sdef[7],
				'product_brand_id' => 62,
				'product_brand_name' => 'SHIROTA',
				'img' => $sdef[3],
				'about' => dr_is_en() ? $sdef[5] : $sdef[4],
				'description' => '<p>' . (dr_is_en() ? $sdef[5] : $sdef[4]) . '</p>',
			];
		}
	}
	$ichinenProducts = [];
	foreach ($ichinenDefs as $iid => $idef) {
		if (isset($existingById[$iid])) {
			$ichinenProducts[] = $localizeProductItem($existingById[$iid]);
		} else {
			$ichinenProducts[] = (object) [
				'id' => $iid,
				'original_price' => 0,
				'sale_price' => 0,
				'name' => dr_is_en() ? $idef[2] : $idef[1],
				'model_name' => $idef[6],
				'created_at' => date('Y-m-d H:i:s'),
				'product_type_id' => 20,
				'product_type_name' => 'ICHINEN',
				'product_category_id' => $idef[0],
				'product_category_name' => $idef[10],
				'product_brand_id' => 63,
				'product_brand_name' => 'ICHINEN',
				'img' => $idef[3],
				'about' => dr_is_en() ? $idef[5] : $idef[4],
				'description' => '<p>' . (dr_is_en() ? $idef[5] : $idef[4]) . '</p>',
			];
		}
	}
	$otherNonShirota = [];
	foreach ($otherProducts as $otherP) {
		$localizedP = $localizeProductItem($otherP);
		$isShirotaItem = ((int) ($localizedP->product_type_id ?? 0) === 19)
			|| stripos((string) ($localizedP->product_type_name ?? ''), 'shirota') !== false;
		$isIchinenItem = ((int) ($localizedP->product_type_id ?? 0) === 20)
			|| stripos((string) ($localizedP->product_type_name ?? ''), 'ichinen') !== false;
		if ($isShirotaItem) {
			$shirotaProducts[] = $localizedP;
		} elseif ($isIchinenItem) {
			$ichinenProducts[] = $localizedP;
		} else {
			$otherNonShirota[] = $localizedP;
		}
	}
	usort($ichinenProducts, function ($a, $b) {
		return ((int) ($a->id ?? 0)) <=> ((int) ($b->id ?? 0));
	});
	usort($shirotaProducts, function ($a, $b) {
		return ((int) ($a->id ?? 0)) <=> ((int) ($b->id ?? 0));
	});

	if ($isShirotaSelected) {
		$shirotaItemList = [];
		foreach ($shirotaProducts as $idxS => $sp) {
			$spId = (int) ($sp->id ?? 0);
			$spImg = (string) ($sp->img ?? ($shirotaDefs[$spId][3] ?? 'TSW-418P.jpg'));
			$spModel = (string) ($sp->model_name ?? ($shirotaDefs[$spId][6] ?? ''));
			$shirotaItemList[] = [
				'@type' => 'ListItem',
				'position' => $idxS + 1,
				'url' => 'https://www.duckriders.co.th/product/' . $spId,
				'item' => [
					'@type' => 'Product',
					'name' => (string) ($sp->name ?? ''),
					'sku' => 'SHIROTA-' . ($spModel ?: $spId),
					'mpn' => $spModel,
					'image' => 'https://www.duckriders.co.th/backend/img/products/product_' . $spId . '/product_image_' . $spId . '/' . $spImg,
					'description' => trim(strip_tags((string) ($sp->about ?? ''))),
					'brand' => [
						'@type' => 'Brand',
						'name' => 'SHIROTA',
					],
					'offers' => [
						'@type' => 'Offer',
						'url' => 'https://www.duckriders.co.th/product/' . $spId,
						'priceCurrency' => 'THB',
						'price' => '0',
						'availability' => 'https://schema.org/InStock',
						'seller' => [
							'@type' => 'Organization',
							'name' => 'Duck Riders Development Co., Ltd.',
						],
					],
				],
			];
		}
		$productsSchemaGraph[] = [
			'@type' => 'ItemList',
			'name' => dr_is_en() ? 'SHIROTA Air Tools Catalog' : 'รายการบล็อกลมและด้ามฟรีลม SHIROTA',
			'numberOfItems' => count($shirotaItemList),
			'itemListElement' => $shirotaItemList,
		];
		$productsSchemaGraph[] = [
			'@type' => 'FAQPage',
			'mainEntity' => array_map(function ($faq) {
				return [
					'@type' => 'Question',
					'name' => $faq['q'],
					'acceptedAnswer' => [
						'@type' => 'Answer',
						'text' => $faq['a'],
					],
				];
			}, $shirotaFaqs),
		];
	}
	if ($isIchinenSelected) {
		$ichinenItemList = [];
		foreach ($ichinenProducts as $idxI => $ip) {
			$ipId = (int) ($ip->id ?? 0);
			$ipImg = (string) ($ip->img ?? ($ichinenDefs[$ipId][3] ?? 'JIP107_Rust_Jet_420ml.png'));
			$ipModel = (string) ($ip->model_name ?? ($ichinenDefs[$ipId][6] ?? ''));
			$ichinenItemList[] = [
				'@type' => 'ListItem',
				'position' => $idxI + 1,
				'item' => [
					'@type' => 'Product',
					'name' => (string) ($ip->name ?? ''),
					'sku' => 'ICHINEN-' . $ipModel,
					'mpn' => $ipModel,
					'url' => 'https://www.duckriders.co.th/product/' . $ipId,
					'image' => 'https://www.duckriders.co.th/backend/img/products/product_' . $ipId . '/product_image_' . $ipId . '/' . $ipImg,
					'description' => trim(strip_tags((string) ($ip->about ?? ''))),
					'brand' => [
						'@type' => 'Brand',
						'name' => 'ICHINEN Chemicals',
					],
					'offers' => [
						'@type' => 'Offer',
						'url' => 'https://www.duckriders.co.th/product/' . $ipId,
						'priceCurrency' => 'THB',
						'availability' => 'https://schema.org/InStock',
						'itemCondition' => 'https://schema.org/NewCondition',
						'seller' => [
							'@type' => 'Organization',
							'name' => 'Duck Riders Development Co., Ltd.',
						],
					],
				],
			];
		}
		$productsSchemaGraph[] = [
			'@type' => 'ItemList',
			'name' => dr_is_en() ? 'ICHINEN Chemicals Maintenance Catalog' : 'รายการเคมีภัณฑ์บำรุงรักษา ICHINEN Chemicals',
			'numberOfItems' => count($ichinenItemList),
			'itemListElement' => $ichinenItemList,
		];
		$productsSchemaGraph[] = [
			'@type' => 'FAQPage',
			'mainEntity' => array_map(function ($faq) {
				return [
					'@type' => 'Question',
					'name' => $faq['q'],
					'acceptedAnswer' => [
						'@type' => 'Answer',
						'text' => $faq['a'],
					],
				];
			}, $ichinenFaqs),
		];
	}
	$productsSchema = [
		'@context' => 'https://schema.org',
		'@graph' => $productsSchemaGraph,
	];

	$allProducts = array_merge($fujiList, $toyoList, $shirotaProducts, $ichinenProducts, $otherNonShirota);
	$totalCatalogCount = count($allProducts);

	// Helper: ระบุกลุ่มสินค้า (type slug) เพื่อรองรับ URL ?type=fujimac, ?type=toyo_robotics, ?type=shirota (301 จาก type=19), ?type=ichinen
	$resolveTypeKey = function ($pItem) {
		$pid = (int) ($pItem->id ?? 0);
		$tid = (int) ($pItem->product_type_id ?? 0);
		$tname = strtolower((string) ($pItem->product_type_name ?? ''));
		if ($tid === 17 || ($pid >= 40 && $pid <= 48) || strpos($tname, 'fujimac') !== false) {
			return 'fujimac';
		}
		if ($tid === 18 || ($pid >= 49 && $pid <= 54) || strpos($tname, 'toyo') !== false) {
			return 'toyo_robotics';
		}
		if ($tid === 19 || ($pid >= 55 && $pid <= 59) || strpos($tname, 'shirota') !== false) {
			return 'shirota';
		}
		if ($tid === 20 || ($pid >= 60 && $pid <= 68) || strpos($tname, 'ichinen') !== false) {
			return 'ichinen';
		}
		return (string) $tid;
	};

	// ============================================================
	// ชั้นที่ 1: หมวดหมู่ตามลักษณะงาน (Industry / Application — กริด 3×2)
	// ============================================================
	$appTranslations = __('catalog.products.app_categories');
	$circleI18n = __('catalog.products.circle_popup');
	$appDefinitions = [
		'industrial' => [
			'key' => 'industrial',
			'title' => $appTranslations['industrial']['title'] ?? 'อุตสาหกรรมและโรงงาน',
			'desc' => $appTranslations['industrial']['desc'] ?? 'ระบบอัตโนมัติ หุ่นยนต์ และเซ็นเซอร์',
			'img' => '/frontend/img/categories/cat-industrial.jpg',
			'type_keys' => ['toyo_robotics', '11', '13', '14'],
		],
		'construction' => [
			'key' => 'construction',
			'title' => $appTranslations['construction']['title'] ?? 'เครื่องมือช่างและงานก่อสร้าง',
			'desc' => $appTranslations['construction']['desc'] ?? 'เครื่องมือคุณภาพ สำหรับงานมืออาชีพ',
			'img' => '/frontend/img/categories/cat-construction.jpg',
			'type_keys' => ['shirota', '15'],
		],
		'automotive' => [
			'key' => 'automotive',
			'title' => $appTranslations['automotive']['title'] ?? 'ยานยนต์และศูนย์บริการ',
			'desc' => $appTranslations['automotive']['desc'] ?? 'เครื่องมือลมและอุปกรณ์ซ่อมบำรุง',
			'img' => '/frontend/img/categories/cat-automotive.jpg',
			'type_keys' => ['shirota', '16'],
		],
		'wastewater' => [
			'key' => 'wastewater',
			'title' => $appTranslations['wastewater']['title'] ?? 'การบำบัดน้ำเสียและสิ่งแวดล้อม',
			'desc' => $appTranslations['wastewater']['desc'] ?? 'เครื่องเติมอากาศ FujiMAC และระบบจัดการน้ำ',
			'img' => '/frontend/img/categories/cat-wastewater.jpg',
			'type_keys' => ['fujimac'],
		],
		'chemicals' => [
			'key' => 'chemicals',
			'title' => $appTranslations['chemicals']['title'] ?? 'น้ำยาเคมีสำหรับบำรุงรักษาเครื่องจักรและอุปกรณ์',
			'desc' => $appTranslations['chemicals']['desc'] ?? 'สเปรย์หล่อลื่น น้ำยาล้างคราบไขมัน และเคมีภัณฑ์บำรุงรักษา',
			'img' => '/frontend/img/categories/cat-chemicals.jpg',
			'type_keys' => ['ichinen'],
		],
		'others' => [
			'key' => 'others',
			'title' => $appTranslations['others']['title'] ?? 'สินค้าประเภทอื่นๆ',
			'desc' => $appTranslations['others']['desc'] ?? 'รวมหมวดสินค้าเพิ่มเติม เช่น หมวดบ้านและชีวิตประจำวัน',
			'img' => '/frontend/img/categories/cat-others.jpg',
			'type_keys' => [],
			'is_popup_trigger' => true,
		],
	];

	// หมวดหมู่ภายใน Circle Pop-up ของการ์ด "สินค้าประเภทอื่นๆ" (รองรับการขยายเพิ่มได้ในอนาคต)
	$otherAppCategories = [
		'home' => [
			'key' => 'home',
			'title' => $appTranslations['home']['title'] ?? 'บ้านและชีวิตประจำวัน',
			'desc' => $appTranslations['home']['desc'] ?? 'หมวดสำหรับขยายกลุ่มสินค้าอเนกประสงค์ในอนาคต',
			'img' => '/frontend/img/categories/cat-home.jpg',
			'type_keys' => [],
			'coming_soon' => true,
		],
	];
	$otherAppKeys = array_keys($otherAppCategories);
	$otherAppsCount = count($otherAppCategories);

	// รวมทุกหมวดที่ใช้กรองได้จริง (ทั้งบนกริดหลักและภายใน Circle Pop-up)
	$allAppsMap = [];
	foreach ($appDefinitions as $ak => $ad) {
		if (empty($ad['is_popup_trigger'])) {
			$allAppsMap[$ak] = $ad;
		}
	}
	foreach ($otherAppCategories as $ok => $od) {
		$allAppsMap[$ok] = $od;
	}

	// สร้างรายการสเปกย่อสำหรับการ์ดสินค้าแนะนำ + ข้อมูลสินค้า JSON
	$fujiSpecsMap = __('catalog.products.mp_fuji_specs');
	$toyoSpecsMap = __('catalog.products.mp_toyo_specs');
	$shirotaSpecsMap = __('catalog.products.mp_shirota_specs');
	$ichinenSpecsMap = __('catalog.products.mp_ichinen_specs');

	$normalizedProducts = [];
	$typeCounts = [];
	$typeLabels = [
		'fujimac' => 'FujiMAC',
		'toyo_robotics' => 'TOYO Robotics',
		'shirota' => 'SHIROTA',
		'ichinen' => 'ICHINEN',
	];
	$brandStats = [];

	foreach ($allProducts as $idx => $pItem) {
		$pid = (int) ($pItem->id ?? 0);
		$tKey = $resolveTypeKey($pItem);
		$bId = (int) ($pItem->product_brand_id ?? 0);
		$bName = trim((string) ($pItem->product_brand_name ?? ''));
		$tName = trim((string) ($pItem->product_type_name ?? ''));
		if ($tKey === 'fujimac') {
			$tName = 'FujiMAC';
			$bName = $bName ?: 'FujiMAC';
		} elseif ($tKey === 'toyo_robotics') {
			$tName = 'TOYO Robotics';
			$bName = $bName ?: 'TOYO Robotics';
		} elseif ($tKey === 'shirota') {
			$tName = 'SHIROTA';
			$bName = $bName ?: 'SHIROTA';
		} elseif ($tKey === 'ichinen') {
			$tName = 'ICHINEN';
			$bName = $bName ?: 'ICHINEN';
		}
		if (!isset($typeLabels[$tKey]) && $tName !== '') {
			$typeLabels[$tKey] = $tName;
		}
		$typeCounts[$tKey] = ($typeCounts[$tKey] ?? 0) + 1;

		$brandKey = $bName !== '' ? strtolower(preg_replace('/\s+/', '_', $bName)) : ('brand_' . $bId);
		if ($bName !== '') {
			if (!isset($brandStats[$brandKey])) {
				$brandStats[$brandKey] = ['key' => $brandKey, 'id' => $bId, 'name' => $bName, 'count' => 0];
			}
			$brandStats[$brandKey]['count']++;
		}

		// ผูก Application tags (1 สินค้าอยู่ได้หลายกลุ่มงาน — ครอบคลุมทั้งกริดหลักและ Circle Pop-up)
		$appKeys = [];
		foreach ($allAppsMap as $appKey => $appDef) {
			if (in_array($tKey, $appDef['type_keys'], true)) {
				$appKeys[] = $appKey;
			}
		}

		$isToyoProd = ($tKey === 'toyo_robotics');
		$isFujiProd = ($tKey === 'fujimac');
		$isShirotaProd = ($tKey === 'shirota' || stripos($bName, 'shirota') !== false);
		$isIchinenProd = ($tKey === 'ichinen' || stripos($bName, 'ichinen') !== false);
		$specLine = $fujiSpecsMap[$pid] ?? ($toyoSpecsMap[$pid] ?? ($shirotaSpecsMap[$pid] ?? ($ichinenSpecsMap[$pid] ?? ($pItem->product_category_name ?? $tName))));
		$origPrice = $isIchinenProd ? 0.0 : (float) ($pItem->original_price ?? 0);
		$salePrice = $isIchinenProd ? 0.0 : (float) ($pItem->sale_price ?? 0);

		$normalizedProducts[] = [
			'id' => $pid,
			'order' => $idx,
			'name' => (string) ($pItem->name ?? ''),
			'about' => trim(strip_tags((string) ($pItem->about ?? ''))),
			'spec' => (string) $specLine,
			'img' => (string) ($pItem->img ?? ''),
			'original_price' => $origPrice,
			'sale_price' => $salePrice,
			'type_key' => $tKey,
			'type_id' => (int) ($pItem->product_type_id ?? 0),
			'type_name' => $tName,
			'cat_id' => (int) ($pItem->product_category_id ?? 0),
			'cat_name' => (string) ($pItem->product_category_name ?? ''),
			'brand_id' => $bId,
			'brand_key' => $brandKey,
			'brand_name' => $bName,
			'app_keys' => $appKeys,
			'is_fujimac' => $isFujiProd,
			'is_toyo' => $isToyoProd,
			'is_shirota' => $isShirotaProd,
			'is_ichinen' => $isIchinenProd,
		];
	}

	// นับจำนวนสินค้าจริงในแต่ละหมวดหมู่ชั้นที่ 1 (และหมวดใน Circle Pop-up)
	foreach ($allAppsMap as $appKey => &$appDef) {
		$cnt = 0;
		foreach ($normalizedProducts as $np) {
			if (in_array($appKey, $np['app_keys'], true)) {
				$cnt++;
			}
		}
		$appDef['count'] = $cnt;
		if (isset($appDefinitions[$appKey])) {
			$appDefinitions[$appKey]['count'] = $cnt;
		}
		if (isset($otherAppCategories[$appKey])) {
			$otherAppCategories[$appKey]['count'] = $cnt;
		}
	}
	unset($appDef);
	$appDefinitions['others']['count'] = $otherAppsCount;

	// สร้างรายการ Type ชั้นที่ 2 (เรียงตามความสำคัญ: FujiMAC, TOYO Robotics, SHIROTA และกลุ่มอื่นที่มีสินค้า)
	$priorityTypeKeys = ['fujimac', 'toyo_robotics', 'shirota', 'ichinen', '11', '13', '16', '14', '15'];
	$orderedTypeGroups = [];
	foreach ($priorityTypeKeys as $ptk) {
		if (isset($typeCounts[$ptk]) && $typeCounts[$ptk] > 0) {
			$orderedTypeGroups[] = [
				'key' => $ptk,
				'label' => $typeLabels[$ptk] ?? $ptk,
				'count' => $typeCounts[$ptk],
			];
		}
	}
	foreach ($typeCounts as $tk => $tc) {
		$tkStr = (string) $tk;
		if (!in_array($tkStr, $priorityTypeKeys, true) && $tc > 0) {
			$orderedTypeGroups[] = [
				'key' => $tkStr,
				'label' => $typeLabels[$tkStr] ?? $tkStr,
				'count' => $tc,
			];
		}
	}

	// เรียงแบรนด์ชั้นที่ 2 ตามจำนวนสินค้ามากไปน้อย
	$orderedBrandGroups = array_values($brandStats);
	usort($orderedBrandGroups, function ($a, $b) {
		if ($a['count'] === $b['count']) {
			return strcmp($a['name'], $b['name']);
		}
		return $b['count'] <=> $a['count'];
	});

	// สินค้าแนะนำ (Featured Products — สลับแท็บได้ตามแบรนด์หลัก)
	$featuredTabGroups = [
		'all' => ['label' => __('catalog.products.featured_all'), 'ids' => [40, 49, 55]],
		'fujimac' => ['label' => 'FujiMAC', 'ids' => [40, 41, 43]],
		'toyo_robotics' => ['label' => 'TOYO Robotics', 'ids' => [49, 50, 54]],
		'shirota' => ['label' => 'SHIROTA', 'ids' => [55, 56, 58]],
		'13' => ['label' => 'Arduino / IIoT', 'ids' => [7]],
		'16' => ['label' => 'Maintenance Tools', 'ids' => [19, 20, 13]],
	];
	$byIdNorm = [];
	foreach ($normalizedProducts as $np) {
		$byIdNorm[$np['id']] = $np;
	}
	$featuredShortLabels = [
		40 => dr_is_en() ? 'Quiet diaphragm air pump for industry & ponds' : 'ปั๊มเติมอากาศ สำหรับงานอุตสาหกรรมและบ่อปลา',
		41 => dr_is_en() ? '60 L/min low-power Japanese aerator' : 'ปั๊มเติมอากาศ 60 L/min ประหยัดไฟ เสียงเงียบ',
		43 => dr_is_en() ? '100 L/min continuous-duty wastewater pump' : 'ปั๊มเติมอากาศ 100 L/min สำหรับระบบบำบัดน้ำเสีย',
		49 => dr_is_en() ? 'High-precision ball screw linear actuator' : 'แอคชูเอเตอร์คุณภาพสูง ความแม่นยำ ±0.005 มม.',
		50 => dr_is_en() ? 'Standard ball screw actuator for assembly' : 'แอคชูเอเตอร์บอลสกรูมาตรฐาน สำหรับงานประกอบ',
		54 => dr_is_en() ? 'Compact electric parallel gripper' : 'มือจับไฟฟ้าความเร็วสูง ควบคุมแรงจับแม่นยำ',
		55 => dr_is_en() ? 'Twin hammer pneumatic impact wrench (1/2")' : 'บล็อกลมคุณภาพสูง แรงบิด 450 N-m (4 หุน)',
		56 => dr_is_en() ? 'Heavy-duty 1/2" impact wrench (850 N-m)' : 'บล็อกลม 4 หุน งานหนัก แรงบิด 850 N-m',
		58 => dr_is_en() ? 'Compact 3/8" air ratchet wrench' : 'ด้ามฟรีลม 3 หุน น้ำหนักเบา คล่องตัวสูง',
		19 => dr_is_en() ? 'LED signal tower light for machines' : 'ไฟสัญญาณแจ้งเตือนสถานะเครื่องจักร LED',
		20 => dr_is_en() ? 'DIN-rail industrial power supply 24V' : 'แหล่งจ่ายไฟสวิตชิ่งอุตสาหกรรม 24VDC',
		13 => dr_is_en() ? '3-phase earth leakage circuit breaker' : 'เบรกเกอร์กันดูดอุตสาหกรรม 3P 75A',
		7 => dr_is_en() ? 'ATmega2560 + ESP8266 Wi-Fi IoT board (32Mb Flash, CH340G)' : 'บอร์ด IoT ATmega2560 + ESP8266 Wi-Fi (Flash 32Mb, CH340G)',
	];

	// ค่าเริ่มต้นของตัวกรองจาก URL (รองรับทั้งหมวดหลักและหมวดใน Circle Pop-up เช่น ?app=home)
	$initialApp = isset($allAppsMap[$selectedAppParam]) ? $selectedAppParam : '';
	$isInitialOtherApp = in_array($initialApp, $otherAppKeys, true);
	$initialType = '';
	if ($selectedType !== '') {
		if ($selectedType === 'fujimac' || $selectedType === '17') {
			$initialType = 'fujimac';
		} elseif ($selectedType === 'toyo_robotics' || $selectedType === '18') {
			$initialType = 'toyo_robotics';
		} elseif ($selectedType === 'shirota' || $selectedType === '19') {
			$initialType = 'shirota';
		} elseif ($selectedType === 'ichinen' || $selectedType === '20') {
			$initialType = 'ichinen';
		} else {
			foreach ($orderedTypeGroups as $tg) {
				if (strtolower($tg['key']) === $selectedType || strtolower($tg['label']) === $selectedType) {
					$initialType = $tg['key'];
					break;
				}
			}
		}
	}
	$initialBrand = '';
	if ($selectedBrandParam !== '') {
		foreach ($orderedBrandGroups as $bg) {
			if ($bg['key'] === $selectedBrandParam || (string) $bg['id'] === $selectedBrandParam || strtolower($bg['name']) === $selectedBrandParam) {
				$initialBrand = $bg['key'];
				break;
			}
		}
		if ($initialBrand === '' && $initialType === '') {
			if ($selectedBrandParam === 'fujimac') $initialType = 'fujimac';
			if ($selectedBrandParam === 'toyo_robotics') $initialType = 'toyo_robotics';
			if ($selectedBrandParam === 'shirota') $initialType = 'shirota';
			if ($selectedBrandParam === 'ichinen') $initialType = 'ichinen';
		}
	}
@endphp

{{-- ตั้งค่า SEO Meta Tags และ JSON-LD Schema สำหรับหน้าแคตตาล็อกสินค้า --}}
@extends('frontend.layouts.default')
@section('title', $productsTitle)
@section('meta_description', $productsDesc)
@section('meta_keywords', $productsKeywords)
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
		/* =================================================================
		   Duck Riders /products — Application-First 2-Layer Catalog
		   ใช้โทนสีส้มอบอุ่น #ffa45c ตามธีมเว็บไซต์: Primary #ffa45c, Hover #ff9238, Ink #2c1808, Text #c9681e, Soft #fff4eb
		   ================================================================= */
		.dr-catalog-section {
			background: #faf8f6 !important;
			padding: 28px 0 64px !important;
		}
		.dr-catalog-section .breadcrumb {
			background: transparent;
			padding: 0 0 12px;
			margin-bottom: 14px;
			font-size: 0.86rem;
		}
		.dr-catalog-section .breadcrumb-item a {
			color: #c9681e;
			font-weight: 500;
		}
		.dr-catalog-section .breadcrumb-item.active {
			color: #475569;
		}

		/* Top Discovery & Prominent Search Bar */
		.dr-discovery-box {
			background: #ffffff;
			border: 1px solid #e7e2dc;
			border-radius: 16px;
			padding: 22px 24px;
			margin-bottom: 28px;
			box-shadow: 0 4px 18px rgba(15, 23, 42, 0.04);
		}
		.dr-discovery-head {
			display: flex;
			align-items: flex-end;
			justify-content: space-between;
			gap: 16px;
			flex-wrap: wrap;
			margin-bottom: 16px;
		}
		.dr-discovery-title {
			font-size: clamp(1.25rem, 2.2vw, 1.65rem);
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 4px;
			line-height: 1.3;
		}
		.dr-discovery-sub {
			font-size: 0.92rem;
			color: #475569;
			margin: 0;
		}
		.dr-discovery-links {
			display: flex;
			align-items: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dr-link-pill-primary {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #ffa45c;
			color: #2c1808 !important;
			border: 1px solid #ffa45c;
			border-radius: 999px;
			padding: 8px 16px;
			font-size: 0.85rem;
			font-weight: 600;
			cursor: pointer;
			transition: background-color 0.18s ease, transform 0.15s ease;
		}
		.dr-link-pill-primary:hover {
			background: #ff9238;
			border-color: #ff9238;
			color: #2c1808 !important;
			transform: translateY(-1px);
		}
		.dr-link-pill-ghost {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #ffffff;
			color: #0f172a !important;
			border: 1px solid #cbd5e1;
			border-radius: 999px;
			padding: 8px 15px;
			font-size: 0.85rem;
			font-weight: 600;
			cursor: pointer;
			transition: border-color 0.18s ease, color 0.18s ease, background-color 0.18s ease;
		}
		.dr-link-pill-ghost:hover,
		.dr-link-pill-ghost.is-open {
			border-color: #ffa45c;
			color: #b85a12 !important;
			background: #fff4eb;
		}

		.dr-search-wrap {
			position: relative;
			display: flex;
			align-items: center;
		}
		.dr-search-icon {
			position: absolute;
			left: 18px;
			font-size: 1.2rem;
			color: #e08234;
			pointer-events: none;
			line-height: 1;
		}
		.dr-search-input {
			width: 100%;
			height: 52px;
			padding: 10px 128px 10px 48px;
			font-size: 0.96rem;
			color: #0f172a;
			background: #fcfaf8;
			border: 1.5px solid #cbd5e1;
			border-radius: 999px;
			transition: border-color 0.18s ease, box-shadow 0.18s ease, background-color 0.18s ease;
		}
		.dr-search-input:focus {
			outline: none;
			background: #ffffff;
			border-color: #ffa45c;
			box-shadow: 0 0 0 4px rgba(255, 164, 92, 0.22);
		}
		.dr-search-actions {
			position: absolute;
			right: 6px;
			display: inline-flex;
			align-items: center;
			gap: 6px;
		}
		.dr-search-clear {
			display: none;
			background: #e2e8f0;
			color: #334155;
			border: 0;
			width: 30px;
			height: 30px;
			border-radius: 50%;
			font-size: 1rem;
			line-height: 1;
			cursor: pointer;
			align-items: center;
			justify-content: center;
		}
		.dr-search-clear.is-visible {
			display: inline-flex;
		}
		.dr-search-submit {
			height: 40px;
			padding: 0 18px;
			border: 0;
			border-radius: 999px;
			background: #ffa45c;
			color: #2c1808;
			font-size: 0.88rem;
			font-weight: 700;
			cursor: pointer;
			transition: background-color 0.18s ease;
		}
		.dr-search-submit:hover {
			background: #ff9238;
		}

		/* Section Headings with Orange Vertical Accent Bar */
		.dr-section-bar-head {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			margin-bottom: 16px;
		}
		.dr-section-bar-title {
			display: inline-flex;
			align-items: center;
			gap: 10px;
			font-size: 1.32rem;
			font-weight: 700;
			color: #0f172a;
			margin: 0;
			line-height: 1.3;
		}
		.dr-section-bar-title::before {
			content: "";
			display: inline-block;
			width: 4px;
			height: 22px;
			border-radius: 999px;
			background: #ffa45c;
			flex-shrink: 0;
		}

		/* Layer 1: Application Category Cards (6 cards: balanced 3x2 grid on desktop) */
		.dr-app-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 16px;
			margin-bottom: 34px;
		}
		.dr-app-card {
			grid-column: span 1;
			display: grid;
			grid-template-columns: 41% 1fr;
			align-items: stretch;
			width: 100%;
			padding: 8px;
			background: #ffffff;
			border: 1.5px solid #e2e8f0;
			border-radius: 14px;
			text-align: left;
			cursor: pointer;
			box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
			transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.16s ease, background-color 0.18s ease;
		}
		.dr-app-card.is-popup-trigger {
			border-style: dashed;
			border-color: #f3c49b;
			background: linear-gradient(135deg, #ffffff 0%, #fffaf5 100%);
		}
		.dr-app-card.is-popup-trigger:hover {
			border-style: solid;
			border-color: #ffa45c;
		}
		.dr-app-card:hover {
			border-color: #ffa45c;
			box-shadow: 0 8px 22px rgba(255, 164, 92, 0.22);
			transform: translateY(-2px);
		}
		.dr-app-card.is-active {
			border-style: solid;
			border-color: #ffa45c;
			background: #fff4eb;
			box-shadow: 0 0 0 3px rgba(255, 164, 92, 0.25);
		}
		.dr-app-card__orbit-icon {
			position: absolute;
			top: 7px;
			right: 7px;
			width: 28px;
			height: 28px;
			border-radius: 50%;
			background: rgba(255, 255, 255, 0.94);
			color: #c9681e;
			border: 1px solid rgba(255, 164, 92, 0.55);
			display: inline-flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 4px 10px rgba(44, 24, 8, 0.14);
			transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1);
		}
		.dr-app-card.is-popup-trigger:hover .dr-app-card__orbit-icon {
			transform: rotate(90deg) scale(1.08);
		}
		.dr-app-card:focus-visible,
		.dr-pill-btn:focus-visible,
		.dr-brand-tile:focus-visible,
		.dr-link-pill-primary:focus-visible,
		.dr-link-pill-ghost:focus-visible {
			outline: 2px solid #ffa45c;
			outline-offset: 2px;
		}
		.dr-app-card__media {
			position: relative;
			overflow: hidden;
			border-radius: 10px;
			background: #f5f2ee;
			min-height: 118px;
		}
		.dr-app-card__media img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
			transition: transform 0.3s ease;
		}
		.dr-app-card:hover .dr-app-card__media img {
			transform: scale(1.04);
		}
		.dr-app-card__body {
			display: flex;
			flex-direction: column;
			justify-content: center;
			padding: 8px 10px 8px 14px;
			min-width: 0;
		}
		.dr-app-card__title {
			font-size: 0.93rem;
			font-weight: 700;
			color: #0f172a;
			line-height: 1.32;
			margin: 0 0 4px;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		.dr-app-card__desc {
			font-size: 0.78rem;
			color: #475569;
			line-height: 1.42;
			margin: 0 0 8px;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		.dr-app-card__footer {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 6px;
			margin-top: auto;
		}
		.dr-app-card__cta {
			display: inline-flex;
			align-items: center;
			gap: 3px;
			font-size: 0.8rem;
			font-weight: 700;
			color: #c9681e;
		}
		.dr-app-card__count {
			font-size: 0.72rem;
			font-weight: 600;
			color: #475569;
			background: #f1f5f9;
			border-radius: 999px;
			padding: 2px 8px;
			white-space: nowrap;
			font-variant-numeric: tabular-nums;
		}
		.dr-app-card.is-active .dr-app-card__count {
			background: #ffe5cc;
			color: #7c3f0e;
		}
		.dr-app-card__title-row {
			display: flex;
			align-items: center;
			gap: 6px;
			flex-wrap: wrap;
			margin: 0 0 4px;
		}
		.dr-app-card__title-row .dr-app-card__title {
			margin: 0;
		}
		.dr-app-card__circle-tag {
			display: inline-flex;
			align-items: center;
			font-size: 0.65rem;
			font-weight: 700;
			color: #b85a12;
			background: #ffe8d2;
			border: 1px solid #ffd0a6;
			border-radius: 999px;
			padding: 1px 7px;
			line-height: 1.45;
			white-space: nowrap;
		}
		.dr-app-card__count.is-soon {
			background: #fff4eb;
			color: #c9681e;
		}
		.dr-app-card__count.is-orbit {
			background: #ffe5cc;
			color: #7c3f0e;
		}

		/* =================================================================
		   Circle Pop-up UI Motion — Floating Frosted Design
		   (Spring Burst / Spiral Orbit / Ripple Bloom)
		   ลอยตัวบนพื้นหลังเบลอแบบไร้กรอบแข็ง พร้อมปุ่ม Pill ด้านบน-ล่าง
		   ================================================================= */
		.dr-orbit-overlay {
			position: fixed;
			inset: 0;
			z-index: 10550;
			display: none;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			padding: 20px 16px;
			background: rgba(30, 41, 59, 0.56);
			-webkit-backdrop-filter: blur(12px);
			backdrop-filter: blur(12px);
			opacity: 0;
			overflow-y: auto;
			overflow-x: hidden;
			transition: opacity 0.26s ease;
		}
		.dr-orbit-overlay.is-open {
			display: flex;
		}
		.dr-orbit-overlay.is-visible {
			opacity: 1;
		}
		.dr-orbit-dialog {
			position: relative;
			width: 100%;
			max-width: 680px;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 18px;
			padding: 8px 0;
			background: transparent;
			border: 0;
			box-shadow: none;
			overflow: visible;
			transform: scale(0.95) translateY(10px);
			transition: transform 0.34s cubic-bezier(0.34, 1.56, 0.64, 1);
		}
		.dr-orbit-overlay.is-visible .dr-orbit-dialog {
			transform: scale(1) translateY(0);
		}

		/* Floating Top Pills Bar */
		.dr-orbit-topbar {
			width: 100%;
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dr-orbit-title-pill {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			padding: 8px 16px;
			border-radius: 999px;
			background: rgba(30, 41, 59, 0.72);
			border: 1px solid rgba(255, 255, 255, 0.16);
			box-shadow: 0 10px 26px rgba(15, 23, 42, 0.24);
			color: #f8fafc;
			font-size: 0.88rem;
			font-weight: 700;
			margin: 0;
			line-height: 1.2;
		}
		.dr-orbit-title-dot {
			width: 9px;
			height: 9px;
			border-radius: 50%;
			background: #ff8a24;
			box-shadow: 0 0 0 3px rgba(255, 138, 36, 0.32);
			display: inline-block;
			flex-shrink: 0;
		}

		/* Orbital Stage */
		.dr-orbit-stage {
			position: relative;
			width: 500px;
			height: 500px;
			max-width: 100%;
			margin: 0 auto;
			display: flex;
			align-items: center;
			justify-content: center;
			user-select: none;
		}
		.dr-orbit-stage-glow {
			position: absolute;
			inset: 12%;
			border-radius: 50%;
			background: radial-gradient(circle, rgba(255, 164, 92, 0.26) 0%, rgba(255, 255, 255, 0.08) 48%, rgba(255, 255, 255, 0) 74%);
			pointer-events: none;
		}
		.dr-orbit-svg {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			pointer-events: none;
			overflow: visible;
		}
		.dr-orbit-track {
			fill: none;
			stroke: rgba(255, 255, 255, 0.40);
			stroke-width: 1.5;
			stroke-dasharray: 5 6;
		}
		.dr-orbit-track-inner {
			fill: none;
			stroke: rgba(255, 255, 255, 0.20);
			stroke-width: 1;
		}
		.dr-orbit-connector {
			stroke: rgba(255, 255, 255, 0.46);
			stroke-width: 1.8;
			stroke-dasharray: 4 5;
			transition: stroke 0.22s ease, stroke-width 0.22s ease;
		}
		.dr-orbit-connector.is-hot {
			stroke: #ffa45c;
			stroke-width: 2.8;
			stroke-dasharray: none;
		}
		.dr-orbit-sat-group {
			transform-origin: 250px 250px;
		}
		.dr-orbit-burst-ray {
			stroke: #ffb370;
			stroke-width: 2.5;
			stroke-linecap: round;
			opacity: 0;
			transform-origin: 250px 250px;
		}
		.dr-orbit-ripple-ring {
			fill: none;
			stroke: rgba(255, 210, 173, 0.85);
			stroke-width: 2.5;
			opacity: 0;
			transform-origin: 250px 250px;
		}

		/* Center Preview Hub — Pure crisp white floating circle */
		.dr-orbit-hub {
			position: relative;
			z-index: 4;
			width: 204px;
			height: 204px;
			border-radius: 50%;
			background: #ffffff;
			border: 0;
			box-shadow: 0 24px 60px rgba(15, 23, 42, 0.28), 0 0 0 8px rgba(255, 255, 255, 0.22);
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			text-align: center;
			padding: 16px 18px;
			overflow: hidden;
			transition: transform 0.28s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease;
		}
		.dr-orbit-hub.is-previewing {
			box-shadow: 0 28px 66px rgba(255, 138, 36, 0.34), 0 0 0 8px rgba(255, 164, 92, 0.42);
			transform: scale(1.04);
		}
		.dr-orbit-hub-bg {
			position: absolute;
			inset: 0;
			width: 100%;
			height: 100%;
			object-fit: cover;
			opacity: 0;
			transform: scale(1.1);
			transition: opacity 0.28s ease, transform 0.42s ease;
		}
		.dr-orbit-hub.is-previewing .dr-orbit-hub-bg {
			opacity: 0.14;
			transform: scale(1.02);
		}
		.dr-orbit-hub-content {
			position: relative;
			z-index: 2;
			width: 100%;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 5px;
		}
		.dr-orbit-hub-emblem {
			width: 44px;
			height: 44px;
			border-radius: 14px;
			background: #fff3e6;
			color: #ea7514;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			margin-bottom: 2px;
			transition: all 0.24s ease;
		}
		.dr-orbit-hub.is-previewing .dr-orbit-hub-emblem {
			width: 52px;
			height: 52px;
			border-radius: 50%;
			padding: 0;
			overflow: hidden;
			border: 2.5px solid #ff8a24;
			background: #ffffff;
			box-shadow: 0 6px 14px rgba(44, 24, 8, 0.18);
		}
		.dr-orbit-hub-emblem img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.dr-orbit-hub-title {
			font-size: 1rem;
			font-weight: 700;
			color: #0f172a;
			line-height: 1.24;
			margin: 0;
		}
		.dr-orbit-hub-desc {
			font-size: 0.7rem;
			color: #64748b;
			line-height: 1.38;
			margin: 0;
			max-width: 162px;
		}
		.dr-orbit-hub-badge {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			font-size: 0.71rem;
			font-weight: 700;
			padding: 2px 10px;
			border-radius: 999px;
			background: transparent;
			color: #ea7514;
			margin-top: 2px;
			white-space: nowrap;
			max-width: 100%;
		}
		.dr-orbit-hub.is-previewing .dr-orbit-hub-badge {
			background: #ff8a24;
			color: #ffffff;
			padding: 4px 11px;
			font-size: 0.67rem;
			box-shadow: 0 4px 12px rgba(255, 138, 36, 0.35);
		}

		/* Orbiting Nodes — Pure crisp white floating circles containing image + title + status */
		.dr-orbit-nodes {
			position: absolute;
			inset: 0;
			z-index: 6;
			pointer-events: none;
		}
		.dr-orbit-node-slot {
			position: absolute;
			left: 50%;
			top: 50%;
			width: 0;
			height: 0;
			transform: translate(calc(var(--orbit-x, 0) * 1px), calc(var(--orbit-y, -182) * 1px));
			pointer-events: none;
		}
		.dr-orbit-node {
			position: absolute;
			left: 0;
			top: 0;
			transform: translate(-50%, -50%);
			width: 126px;
			height: 126px;
			padding: 10px 8px;
			border-radius: 50%;
			border: 2.5px solid rgba(255, 255, 255, 0.95);
			background: #ffffff;
			box-shadow: 0 18px 40px rgba(15, 23, 42, 0.24), 0 0 0 4px rgba(255, 255, 255, 0.22);
			cursor: pointer;
			pointer-events: auto;
			display: flex;
			flex-direction: column;
			align-items: center;
			justify-content: center;
			gap: 4px;
			text-align: center;
			outline: none;
			transition: transform 0.26s cubic-bezier(0.34, 1.56, 0.64, 1), box-shadow 0.22s ease, border-color 0.22s ease;
		}
		.dr-orbit-node__disc {
			position: relative;
			width: 48px;
			height: 48px;
			border-radius: 50%;
			overflow: hidden;
			background: #fff4eb;
			border: 2px solid #ffb87d;
			flex-shrink: 0;
			transition: transform 0.26s ease, border-color 0.22s ease;
		}
		.dr-orbit-node__disc img {
			width: 100%;
			height: 100%;
			object-fit: cover;
			display: block;
		}
		.dr-orbit-node__label {
			color: #0f172a;
			font-size: 0.7rem;
			font-weight: 700;
			line-height: 1.22;
			max-width: 102px;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		.dr-orbit-node__status {
			color: #c9681e;
			font-size: 0.62rem;
			font-weight: 600;
			line-height: 1.1;
			white-space: nowrap;
		}
		.dr-orbit-node:hover,
		.dr-orbit-node:focus-visible,
		.dr-orbit-node.is-selected {
			transform: translate(-50%, -50%) scale(1.09);
			border-color: #ff8a24;
			box-shadow: 0 22px 46px rgba(255, 138, 36, 0.36), 0 0 0 6px rgba(255, 164, 92, 0.32);
		}
		.dr-orbit-node:hover .dr-orbit-node__disc,
		.dr-orbit-node:focus-visible .dr-orbit-node__disc {
			border-color: #ff8a24;
			transform: scale(1.06);
		}
		.dr-orbit-node:focus-visible {
			outline: 3px solid #ffffff;
			outline-offset: 4px;
		}

		/* Floating Bottom Pills Bar */
		.dr-orbit-bottom-actions {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dr-orbit-pill-white {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			height: 40px;
			padding: 0 20px;
			border-radius: 999px;
			border: 0;
			background: #ffffff;
			color: #0f172a;
			font-size: 0.82rem;
			font-weight: 700;
			cursor: pointer;
			box-shadow: 0 10px 26px rgba(15, 23, 42, 0.24);
			transition: background-color 0.18s ease, color 0.18s ease, transform 0.15s ease;
		}
		.dr-orbit-pill-white:hover {
			background: #fff4eb;
			color: #b85a12;
			transform: translateY(-1px);
		}

		/* Blended Motion: Spiral Orbit × Ripple Bloom */
		@keyframes drSpiralBloomEnter {
			0% {
				opacity: 0;
				filter: blur(6px);
				transform: rotate(-260deg) translate(0px, 0px) scale(0.24);
			}
			58% {
				opacity: 1;
				filter: blur(0px);
				transform: rotate(-42deg) translate(calc(var(--orbit-x, 0) * 0.88px), calc(var(--orbit-y, -182) * 0.88px)) scale(1.04);
			}
			82% {
				transform: rotate(4deg) translate(calc(var(--orbit-x, 0) * 1.03px), calc(var(--orbit-y, -182) * 1.03px)) scale(1.02);
			}
			100% {
				opacity: 1;
				filter: blur(0px);
				transform: rotate(0deg) translate(calc(var(--orbit-x, 0) * 1px), calc(var(--orbit-y, -182) * 1px)) scale(1);
			}
		}
		@keyframes drHubBloom {
			0% { opacity: 0.45; transform: scale(0.8); filter: blur(3px); }
			65% { opacity: 1; transform: scale(1.04); filter: blur(0px); }
			100% { opacity: 1; transform: scale(1); filter: blur(0px); }
		}
		@keyframes drOrbitSpin {
			from { transform: rotate(0deg); }
			to { transform: rotate(360deg); }
		}
		@keyframes drOrbitFloat {
			0%, 100% { transform: translate(-50%, -50%) translateY(0px); }
			50% { transform: translate(-50%, -50%) translateY(-6px); }
		}
		@keyframes drRippleWave {
			0% {
				opacity: 0.82;
				transform: scale(0.42);
				stroke-width: 4;
			}
			100% {
				opacity: 0;
				transform: scale(1.1);
				stroke-width: 0.8;
			}
		}
		@keyframes drRippleGlow {
			0%, 100% { transform: scale(0.94); opacity: 0.65; }
			50% { transform: scale(1.08); opacity: 1; }
		}
		.dr-orbit-stage.is-animating .dr-orbit-node-slot {
			animation: drSpiralBloomEnter 0.96s cubic-bezier(0.16, 1, 0.3, 1) var(--node-delay, 0ms) both;
		}
		.dr-orbit-stage.is-animating .dr-orbit-hub {
			animation: drHubBloom 0.62s cubic-bezier(0.22, 1, 0.36, 1) both;
		}
		.dr-orbit-stage .dr-orbit-sat-group {
			animation: drOrbitSpin 12s linear infinite;
		}
		.dr-orbit-stage .dr-orbit-node {
			animation: drOrbitFloat 3.4s ease-in-out infinite;
		}
		.dr-orbit-stage .dr-orbit-ripple-ring {
			animation: drRippleWave 2.4s cubic-bezier(0.22, 1, 0.36, 1) infinite;
		}
		.dr-orbit-stage .dr-orbit-ripple-ring.r2 {
			animation-delay: 0.8s;
		}
		.dr-orbit-stage .dr-orbit-ripple-ring.r3 {
			animation-delay: 1.6s;
		}
		.dr-orbit-stage .dr-orbit-stage-glow {
			animation: drRippleGlow 2.8s ease-in-out infinite;
		}
		.dr-orbit-stage.is-node-hovered .dr-orbit-sat-group,
		.dr-orbit-stage.is-node-hovered .dr-orbit-node {
			animation-play-state: paused;
		}

		/* Featured Products Band */
		.dr-featured-block {
			margin-bottom: 30px;
		}
		.dr-featured-bar-left {
			display: flex;
			align-items: center;
			gap: 14px;
			flex-wrap: wrap;
		}
		.dr-featured-pills {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
		}
		.dr-pill-btn {
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #334155;
			border-radius: 999px;
			padding: 6px 15px;
			font-size: 0.82rem;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.16s ease;
			white-space: nowrap;
		}
		.dr-pill-btn:hover {
			border-color: #ffa45c;
			color: #b85a12;
		}
		.dr-pill-btn.is-active {
			background: #ffa45c;
			border-color: #ffa45c;
			color: #2c1808;
		}
		.dr-brand-shortcut-link {
			display: inline-flex;
			align-items: center;
			gap: 4px;
			border: 0;
			background: transparent;
			color: #0f172a;
			font-size: 0.86rem;
			font-weight: 700;
			cursor: pointer;
			padding: 6px 8px;
			border-radius: 8px;
			transition: color 0.16s ease, background-color 0.16s ease;
		}
		.dr-brand-shortcut-link:hover {
			color: #b85a12;
			background: #fff4eb;
		}
		.dr-featured-grid {
			display: grid;
			grid-template-columns: repeat(3, minmax(0, 1fr));
			gap: 16px;
		}
		.dr-featured-card {
			display: grid;
			grid-template-columns: 42% 1fr;
			gap: 12px;
			align-items: center;
			background: #ffffff;
			border: 1px solid #e7e2dc;
			border-radius: 14px;
			padding: 16px;
			box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
			transition: border-color 0.18s ease, box-shadow 0.18s ease;
		}
		.dr-featured-card:hover {
			border-color: #ffa45c;
			box-shadow: 0 8px 20px rgba(255, 164, 92, 0.22);
		}
		.dr-featured-card__img {
			display: flex;
			align-items: center;
			justify-content: center;
			height: 142px;
			padding: 6px;
			background: #ffffff;
			border-radius: 10px;
			text-decoration: none;
		}
		.dr-featured-card__img img {
			max-width: 100%;
			max-height: 100%;
			object-fit: contain;
		}
		.dr-featured-card__body {
			display: flex;
			flex-direction: column;
			gap: 6px;
			min-width: 0;
		}
		.dr-featured-card__title {
			font-size: 0.96rem;
			font-weight: 700;
			color: #0f172a;
			margin: 0;
			line-height: 1.3;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		.dr-featured-card__title a {
			color: inherit;
			text-decoration: none;
		}
		.dr-featured-card__title a:hover {
			color: #c9681e;
		}
		.dr-featured-card__desc {
			font-size: 0.78rem;
			color: #475569;
			margin: 0;
			line-height: 1.4;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		.dr-stock-badge {
			display: inline-flex;
			align-items: center;
			gap: 5px;
			width: fit-content;
			font-size: 0.74rem;
			font-weight: 600;
			color: #7c3f0e;
			background: #fff4eb;
			border-radius: 999px;
			padding: 3px 10px;
		}
		.dr-stock-badge::before {
			content: "✓";
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 14px;
			height: 14px;
			border-radius: 50%;
			background: #ffa45c;
			color: #2c1808;
			font-size: 0.65rem;
			font-weight: 700;
		}
		.dr-featured-outline-btn {
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 6px;
			margin-top: 6px;
			padding: 7px 14px;
			border-radius: 999px;
			border: 1.5px solid #ffa45c;
			background: #ffffff;
			color: #b85a12 !important;
			font-size: 0.82rem;
			font-weight: 700;
			text-decoration: none !important;
			transition: background-color 0.16s ease, color 0.16s ease;
		}
		.dr-featured-outline-btn:hover {
			background: #ffa45c;
			color: #2c1808 !important;
		}

		/* Layer 2: Collapsible Brand & Product Type Drawer (secondary filter) */
		.dr-brand-panel {
			display: none;
			background: #ffffff;
			border: 1px solid #cbd5e1;
			border-top: 3px solid #ffa45c;
			border-radius: 14px;
			padding: 20px 22px;
			margin-bottom: 28px;
			box-shadow: 0 6px 20px rgba(15, 23, 42, 0.05);
		}
		.dr-brand-panel.is-open {
			display: block;
		}
		.dr-brand-panel__head {
			display: flex;
			align-items: flex-start;
			justify-content: space-between;
			gap: 12px;
			margin-bottom: 14px;
		}
		.dr-brand-panel__title {
			font-size: 1.02rem;
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 2px;
		}
		.dr-brand-panel__sub {
			font-size: 0.83rem;
			color: #475569;
			margin: 0;
		}
		.dr-brand-group-label {
			font-size: 0.8rem;
			font-weight: 700;
			color: #475569;
			margin: 12px 0 8px;
		}
		.dr-brand-grid {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
		}
		.dr-brand-tile {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			border: 1px solid #e7e2dc;
			background: #fcfaf8;
			color: #1e293b;
			border-radius: 10px;
			padding: 7px 13px;
			font-size: 0.82rem;
			font-weight: 600;
			cursor: pointer;
			transition: all 0.15s ease;
		}
		.dr-brand-tile:hover {
			border-color: #ffa45c;
			background: #fff4eb;
			color: #b85a12;
		}
		.dr-brand-tile.is-active {
			background: #ffa45c;
			border-color: #ffa45c;
			color: #2c1808;
		}
		.dr-brand-tile__cnt {
			font-size: 0.72rem;
			padding: 1px 6px;
			border-radius: 999px;
			background: rgba(15, 23, 42, 0.08);
			font-variant-numeric: tabular-nums;
		}
		.dr-brand-tile.is-active .dr-brand-tile__cnt {
			background: rgba(44, 24, 8, 0.14);
			color: #2c1808;
		}

		/* Results Toolbar (Layer 2 Contextual Chips + Sort + Active Filter Tags) */
		.dr-results-card {
			background: #ffffff;
			border: 1px solid #e7e2dc;
			border-radius: 14px;
			padding: 18px 20px;
			margin-bottom: 20px;
		}
		.dr-results-top {
			display: flex;
			align-items: center;
			justify-content: space-between;
			gap: 14px;
			flex-wrap: wrap;
			margin-bottom: 12px;
		}
		.dr-results-heading-wrap {
			display: flex;
			align-items: baseline;
			gap: 10px;
			flex-wrap: wrap;
		}
		.dr-results-title {
			font-size: 1.24rem;
			font-weight: 700;
			color: #0f172a;
			margin: 0;
		}
		.dr-results-count {
			font-size: 0.85rem;
			color: #475569;
			font-weight: 500;
			font-variant-numeric: tabular-nums;
		}
		.dr-sort-wrap {
			display: inline-flex;
			align-items: center;
			gap: 8px;
			font-size: 0.84rem;
			color: #475569;
		}
		.dr-sort-select {
			border: 1px solid #cbd5e1;
			background: #ffffff;
			color: #0f172a;
			border-radius: 8px;
			padding: 6px 10px;
			font-size: 0.84rem;
			font-weight: 500;
			min-height: 36px;
		}
		.dr-layer2-chips {
			display: flex;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			padding-top: 12px;
			border-top: 1px solid #f1ece6;
		}
		.dr-active-filters {
			display: none;
			align-items: center;
			gap: 8px;
			flex-wrap: wrap;
			margin-top: 12px;
			padding-top: 12px;
			border-top: 1px dashed #cbd5e1;
		}
		.dr-active-filters.has-filters {
			display: flex;
		}
		.dr-active-tag {
			display: inline-flex;
			align-items: center;
			gap: 6px;
			background: #fff4eb;
			color: #7c3f0e;
			border: 1px solid #ffd2ad;
			border-radius: 999px;
			padding: 4px 10px 4px 12px;
			font-size: 0.8rem;
			font-weight: 600;
		}
		.dr-active-tag button {
			border: 0;
			background: transparent;
			color: #7c3f0e;
			font-size: 1rem;
			line-height: 1;
			padding: 0 2px;
			cursor: pointer;
		}
		.dr-reset-link {
			border: 0;
			background: transparent;
			color: #c9681e;
			font-size: 0.82rem;
			font-weight: 700;
			cursor: pointer;
			text-decoration: underline;
			padding: 4px 6px;
		}

		/* Product Grid Cards */
		#main_products {
			row-gap: 0;
		}
		#main_products > [class*="col-"] {
			display: flex;
			margin-bottom: 18px;
		}
		#main_products .product {
			display: flex;
			flex-direction: column;
			width: 100%;
			margin-bottom: 0;
			background: #ffffff;
			border: 1px solid #e7e2dc;
			border-radius: 14px;
			overflow: hidden;
			box-shadow: 0 3px 12px rgba(15, 23, 42, 0.03);
			transition: border-color 0.18s ease, box-shadow 0.18s ease, transform 0.16s ease;
		}
		#main_products .product:hover {
			border-color: #ffa45c;
			box-shadow: 0 10px 24px rgba(255, 164, 92, 0.24);
			transform: translateY(-2px);
		}
		#main_products .product .img-prod {
			position: relative;
			display: flex;
			align-items: center;
			justify-content: center;
			background: #ffffff;
			padding: 18px 16px 12px;
			min-height: 185px;
			border-bottom: 1px solid #f4f1ed;
		}
		#main_products .img-product {
			max-height: 155px;
			min-height: 155px;
			width: 100%;
			object-fit: contain;
			text-align: center;
		}
		#main_products .product .img-prod span.status {
			position: absolute;
			top: 12px;
			left: 12px;
			background: #ffa45c;
			color: #2c1808;
			border-radius: 999px;
			padding: 3px 10px;
			font-size: 0.75rem;
			font-weight: 700;
		}
		#main_products .product .img-prod span.dr-card-badge-brand {
			position: absolute;
			top: 12px;
			right: 12px;
			background: #f1f5f9;
			color: #334155;
			border-radius: 999px;
			padding: 3px 9px;
			font-size: 0.7rem;
			font-weight: 700;
		}
		#main_products .product .text {
			display: flex;
			flex-direction: column;
			flex: 1;
			padding: 14px 16px 16px !important;
			text-align: left !important;
		}
		#main_products .dr-prod-type-meta {
			font-size: 0.72rem;
			font-weight: 700;
			color: #c9681e;
			margin-bottom: 4px;
		}
		#main_products .product .text h3 {
			font-size: 0.94rem;
			font-weight: 700;
			line-height: 1.38;
			margin-bottom: 6px;
			min-height: 2.6em;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		#main_products .product .text h3 a {
			color: #0f172a;
			text-decoration: none;
		}
		#main_products .product .text h3 a:hover {
			color: #c9681e;
		}
		#main_products .dr-prod-spec {
			font-size: 0.79rem;
			color: #64748b;
			margin-bottom: 10px;
			line-height: 1.4;
			display: -webkit-box;
			-webkit-line-clamp: 2;
			-webkit-box-orient: vertical;
			overflow: hidden;
		}
		#main_products .product .text .pricing {
			width: 100% !important;
			margin-top: auto;
			text-align: left !important;
		}
		#main_products .price {
			width: 100% !important;
			margin-bottom: 10px !important;
			font-variant-numeric: tabular-nums;
		}
		#main_products .price-sale {
			color: #c9681e;
			font-weight: 700;
			font-size: 1rem;
		}
		#main_products .price-dc {
			color: #94a3b8;
			font-size: 0.85rem;
			text-decoration: line-through;
		}
		.dr-prod-actions {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
		}
		.dr-prod-actions .btn-add-cart {
			flex: 1 1 auto;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 5px;
			min-height: 38px;
			background: #ffa45c;
			border: 1px solid #ffa45c;
			color: #2c1808 !important;
			border-radius: 999px;
			font-size: 0.82rem;
			font-weight: 700;
			padding: 6px 12px;
			cursor: pointer;
			transition: background-color 0.16s ease, border-color 0.16s ease;
		}
		.dr-prod-actions .btn-add-cart:hover {
			background: #ff9238 !important;
			border-color: #ff9238 !important;
			color: #2c1808 !important;
			transform: none;
		}
		.dr-prod-actions .dr-btn-detail {
			flex: 1 1 auto;
			display: inline-flex;
			align-items: center;
			justify-content: center;
			gap: 4px;
			min-height: 38px;
			background: #ffffff;
			border: 1.5px solid #ffa45c;
			color: #b85a12 !important;
			border-radius: 999px;
			font-size: 0.82rem;
			font-weight: 700;
			padding: 6px 12px;
			text-decoration: none !important;
			transition: background-color 0.16s ease, color 0.16s ease;
		}
		.dr-prod-actions .dr-btn-detail:hover {
			background: #fff4eb;
			color: #7c3f0e !important;
		}
		.product .text .bottom-area,
		.product:hover .text .bottom-area,
		.product .img-prod .overlay,
		.product:hover .img-prod .overlay {
			display: none !important;
			opacity: 0 !important;
		}

		/* Empty state */
		.dr-empty-state {
			background: #ffffff;
			border: 1.5px dashed #cbd5e1;
			border-radius: 16px;
			padding: 40px 24px;
			text-align: center;
			width: 100%;
		}
		.dr-empty-state__title {
			font-size: 1.12rem;
			font-weight: 700;
			color: #0f172a;
			margin: 0 0 8px;
		}
		.dr-empty-state__desc {
			font-size: 0.9rem;
			color: #475569;
			margin: 0 auto 18px;
			max-width: 520px;
			line-height: 1.6;
		}
		.dr-empty-state__actions {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 10px;
			flex-wrap: wrap;
		}

		/* FujiMAC / TOYO SEO Brand Info Card (Clean borderless-left card per feedback) */
		.fujimac-info-box {
			background: #ffffff;
			border: 1px solid #e7e2dc;
			border-radius: 14px;
			padding: 20px 24px;
			margin-bottom: 20px;
			box-shadow: 0 3px 14px rgba(15, 23, 42, 0.03);
		}
		.fujimac-card-title {
			font-size: 1.2rem;
			font-weight: 700;
			color: #0f172a;
			margin-bottom: 10px;
			line-height: 1.38;
		}
		.fujimac-card-desc {
			font-size: 0.92rem;
			line-height: 1.7;
			color: #475569;
			margin-bottom: 8px;
		}
		.fujimac-card-subdesc {
			font-size: 0.9rem;
			line-height: 1.65;
			color: #475569;
			margin-bottom: 10px;
		}
		.fujimac-card-badges {
			display: flex;
			flex-wrap: wrap;
			gap: 8px;
		}
		.fujimac-badge {
			display: inline-flex;
			align-items: center;
			background: #fff4eb;
			color: #7c3f0e;
			border: 1px solid #ffd2ad;
			border-radius: 999px;
			padding: 4px 12px;
			font-size: 0.8rem;
			font-weight: 600;
		}
		.fujimac-mobile-toggle-btn {
			display: none;
		}

		/* SHIROTA Comparison Table & Twin Hammer Layout */
		.shirota-tech-grid {
			display: grid;
			grid-template-columns: 220px 1fr;
			gap: 18px;
			align-items: center;
			background: #fcfaf8;
			border: 1px solid #e7e2dc;
			border-radius: 12px;
			padding: 14px 16px;
			margin: 14px 0 18px;
		}
		.shirota-tech-diagram {
			background: #ffffff;
			border: 1px solid #e7e2dc;
			border-radius: 10px;
			padding: 8px;
			text-align: center;
		}
		.shirota-tech-diagram img {
			max-width: 100%;
			max-height: 170px;
			object-fit: contain;
		}
		.shirota-spec-table-wrap {
			overflow-x: auto;
			margin: 10px 0 16px;
			border: 1px solid #e7e2dc;
			border-radius: 10px;
		}
		.shirota-spec-table {
			width: 100%;
			min-width: 680px;
			border-collapse: collapse;
			font-size: 0.84rem;
			margin: 0;
		}
		.shirota-spec-table thead th {
			background: #fff4eb;
			color: #7c3f0e;
			font-weight: 700;
			padding: 10px 10px;
			border-bottom: 2px solid #ffd2ad;
			text-align: left;
			white-space: nowrap;
		}
		.shirota-spec-table tbody td {
			padding: 9px 10px;
			border-bottom: 1px solid #f1ece6;
			color: #334155;
			vertical-align: middle;
		}
		.shirota-spec-table tbody tr:last-child td {
			border-bottom: 0;
		}
		.shirota-spec-table tbody tr:hover {
			background: #fffaf5;
		}
		.shirota-spec-table a.shirota-model-link {
			color: #c9681e;
			font-weight: 700;
			text-decoration: none;
		}
		.shirota-spec-table a.shirota-model-link:hover {
			text-decoration: underline;
		}
		.shirota-faq-list {
			display: flex;
			flex-direction: column;
			gap: 8px;
			margin-top: 10px;
		}
		.shirota-faq-item {
			background: #fcfaf8;
			border: 1px solid #e7e2dc;
			border-radius: 10px;
			padding: 10px 14px;
		}
		.shirota-faq-item summary {
			font-weight: 700;
			font-size: 0.9rem;
			color: #0f172a;
			cursor: pointer;
			list-style: none;
		}
		.shirota-faq-item summary::-webkit-details-marker {
			display: none;
		}
		.shirota-faq-item summary::before {
			content: "+";
			display: inline-flex;
			align-items: center;
			justify-content: center;
			width: 20px;
			height: 20px;
			margin-right: 8px;
			border-radius: 50%;
			background: #fff4eb;
			color: #c9681e;
			font-weight: 700;
		}
		.shirota-faq-item[open] summary::before {
			content: "−";
			background: #ffa45c;
			color: #2c1808;
		}
		.shirota-faq-item p {
			margin: 8px 0 2px 28px;
			font-size: 0.87rem;
			color: #475569;
			line-height: 1.65;
		}
		@media (max-width: 767.98px) {
			.shirota-tech-grid {
				grid-template-columns: 1fr;
			}
			.shirota-tech-diagram img {
				max-height: 140px;
			}
		}

		/* Pagination tweaks matching #ffa45c theme */
		.block-27 ul li.active a,
		.block-27 ul li.active span {
			background: #ffa45c !important;
			color: #2c1808 !important;
			border-color: #ffa45c !important;
		}
		.block-27 ul li a {
			color: #0f172a;
			border-color: #cbd5e1;
		}

		/* Responsive */
		@media (max-width: 1199.98px) {
			.dr-app-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
			.dr-app-card {
				grid-column: span 1;
				grid-template-columns: 42% 1fr;
			}
			.dr-featured-grid {
				grid-template-columns: repeat(2, minmax(0, 1fr));
			}
		}
		@media (max-width: 767.98px) {
			.dr-catalog-section {
				padding: 18px 0 40px !important;
			}
			.dr-discovery-box {
				padding: 16px;
			}
			.dr-search-input {
				padding: 10px 92px 10px 42px;
				font-size: 0.88rem;
				height: 46px;
			}
			.dr-search-submit {
				height: 36px;
				padding: 0 12px;
				font-size: 0.82rem;
			}
			.dr-app-grid,
			.dr-featured-grid {
				grid-template-columns: 1fr;
			}
			.dr-app-card {
				grid-column: span 1;
				grid-template-columns: 116px 1fr;
			}
			.dr-orbit-overlay {
				padding: 16px 12px;
			}
			.dr-orbit-dialog {
				gap: 14px;
				max-width: 100%;
			}
			.dr-orbit-stage {
				width: 340px;
				height: 340px;
				max-width: calc(100vw - 24px);
				max-height: calc(100vw - 24px);
			}
			.dr-orbit-hub {
				width: 148px;
				height: 148px;
				padding: 10px 12px;
			}
			.dr-orbit-hub-title {
				font-size: 0.82rem;
			}
			.dr-orbit-hub-desc {
				font-size: 0.6rem;
				max-width: 120px;
				line-height: 1.3;
			}
			.dr-orbit-hub-emblem {
				width: 30px;
				height: 30px;
				border-radius: 9px;
			}
			.dr-orbit-hub.is-previewing .dr-orbit-hub-emblem {
				width: 36px;
				height: 36px;
			}
			.dr-orbit-node {
				width: 100px;
				height: 100px;
				padding: 6px 5px;
				gap: 2px;
			}
			.dr-orbit-node__disc {
				width: 34px;
				height: 34px;
			}
			.dr-orbit-node__label {
				font-size: 0.57rem;
				max-width: 86px;
				text-wrap: balance;
			}
			.dr-orbit-node__status {
				font-size: 0.54rem;
			}
			.dr-orbit-title-pill {
				font-size: 0.8rem;
				padding: 7px 13px;
			}
			.dr-orbit-pill-white {
				height: 38px;
				padding: 0 18px;
				font-size: 0.78rem;
			}
			.dr-app-card__media {
				min-height: 98px;
			}
			.dr-featured-card {
				grid-template-columns: 112px 1fr;
				padding: 12px;
			}
			.dr-featured-card__img {
				height: 112px;
			}
			#main_products {
				margin-left: -6px;
				margin-right: -6px;
			}
			#main_products > [class*="col-"] {
				padding-left: 6px;
				padding-right: 6px;
				margin-bottom: 12px;
			}
			#main_products .product .img-prod {
				min-height: 132px;
				padding: 12px 10px 8px;
			}
			#main_products .img-product {
				min-height: 110px;
				max-height: 110px;
			}
			#main_products .product .img-prod span.dr-card-badge-brand {
				display: none;
			}
			#main_products .product .text {
				padding: 10px !important;
			}
			#main_products .product .text h3 {
				font-size: 0.84rem;
			}
			.dr-prod-actions .btn-add-cart,
			.dr-prod-actions .dr-btn-detail {
				width: 100%;
				min-height: 40px;
				font-size: 0.78rem;
			}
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
				min-height: 38px;
				margin-top: 8px;
				padding: 6px 14px;
				font-size: 0.82rem;
				font-weight: 600;
				color: #b85a12;
				background: #fff4eb;
				border: 1px solid #ffd2ad;
				border-radius: 999px;
				cursor: pointer;
			}
		}
		@media (prefers-reduced-motion: reduce) {
			.dr-app-card,
			.dr-app-card__media img,
			.dr-app-card__orbit-icon,
			.dr-featured-card,
			#main_products .product,
			.dr-orbit-overlay,
			.dr-orbit-dialog,
			.dr-orbit-hub,
			.dr-orbit-node__disc,
			.dr-orbit-node__label {
				transition: none !important;
				animation: none !important;
			}
			.dr-orbit-stage .dr-orbit-sat-group,
			.dr-orbit-stage .dr-orbit-node,
			.dr-orbit-stage .dr-orbit-ripple-ring,
			.dr-orbit-stage .dr-orbit-stage-glow,
			.dr-orbit-stage .dr-orbit-burst-ray {
				animation: none !important;
			}
		}
	</style>

	{{-- ส่วน Hero Banner เดิม (คงไว้ตามคำขอ) --}}
	<div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
		<div class="container">
			<div class="row no-gutters slider-text align-items-center justify-content-center">
				<div class="col-md-9 ftco-animate text-center">
					<p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('frontend.nav.home') }}</a></span> <span>{{ $isShirotaSelected ? 'SHIROTA' : ($isFujiMacSelected ? 'FujiMAC' : ($isToyoSelected ? 'TOYO Robotics' : __('catalog.products.breadcrumb_current'))) }}</span></p>
					<h1 class="mb-0 bread">{{ $isShirotaSelected ? (dr_is_en() ? 'SHIROTA Air Impact & Ratchet Wrenches' : 'บล็อกลมและด้ามฟรีลม SHIROTA (ชิโรต้า)') : ($isFujiMacSelected ? (dr_is_en() ? 'FujiMAC Diaphragm Air Pumps' : 'ปั๊มลมไดอะแฟรม FujiMAC') : ($isToyoSelected ? 'TOYO Robotics Electric Actuators' : __('catalog.products.hero_title'))) }}</h1>
				</div>
			</div>
		</div>
	</div>

	{{-- ส่วนเนื้อหาหลักที่ปรับปรุงใหม่ (แทน Sidebar เดิมด้วยระบบ 2 ชั้นภายในหน้า /products) --}}
	<section class="ftco-section dr-catalog-section">
		<div class="container">

			{{-- Breadcrumb --}}
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="/">{{ __('frontend.nav.home') }}</a></li>
					<li class="breadcrumb-item"><a href="/products" id="drBreadcrumbRoot">{{ __('catalog.products.breadcrumb_current') }}</a></li>
					<li class="breadcrumb-item active" id="drBreadcrumbActive" aria-current="page">{{ $isShirotaSelected ? 'SHIROTA' : ($isFujiMacSelected ? 'FujiMAC' : ($isToyoSelected ? 'TOYO Robotics' : __('catalog.products.all_products'))) }}</li>
				</ol>
			</nav>

			{{-- Discovery Question + Prominent Search Bar --}}
			<div class="dr-discovery-box">
				<div class="dr-discovery-head">
					<div>
						<h2 class="dr-discovery-title">{{ __('catalog.products.question_heading') }}</h2>
						<p class="dr-discovery-sub">{{ __('catalog.products.question_subtitle') }}</p>
					</div>
					<div class="dr-discovery-links">
						<button type="button" class="dr-link-pill-primary" onclick="drCatalogResetAll(true)">
							{{ __('catalog.products.browse_all_btn') }} ({{ $totalCatalogCount }}) <span aria-hidden="true">›</span>
						</button>
						<button type="button" class="dr-link-pill-ghost" id="drToggleBrandPanelBtn" aria-expanded="false" aria-controls="drBrandPanel" onclick="drToggleBrandPanel()">
							{{ __('catalog.products.browse_by_brand_btn') }} <span aria-hidden="true">⌄</span>
						</button>
					</div>
				</div>

				<form class="dr-search-wrap" onsubmit="drHandleSearchSubmit(event)" role="search">
					<span class="ion-ios-search dr-search-icon" aria-hidden="true"></span>
					<input
						type="text"
						id="searchP"
						class="dr-search-input"
						value="{{ $initialSearchQuery }}"
						placeholder="{{ __('catalog.products.search_hero_placeholder') }}"
						aria-label="{{ __('catalog.products.search_hero_placeholder') }}"
					>
					<div class="dr-search-actions">
						<button type="button" id="drSearchClearBtn" class="dr-search-clear {{ $initialSearchQuery !== '' ? 'is-visible' : '' }}" aria-label="{{ __('catalog.products.search_clear') }}" onclick="drClearSearch()">×</button>
						<button type="submit" class="dr-search-submit">{{ dr_is_en() ? 'Search' : 'ค้นหา' }}</button>
					</div>
				</form>
			</div>

			{{-- ชั้นที่ 1: เลือกสินค้าตามลักษณะงาน (กริด 3×2 ลงตัว พร้อมการ์ด "สินค้าประเภทอื่นๆ" เปิด Circle Pop-up) --}}
			<div class="dr-section-bar-head">
				<h2 class="dr-section-bar-title">{{ __('catalog.products.app_section_heading') }}</h2>
			</div>
			<div class="dr-app-grid" role="group" aria-label="{{ __('catalog.products.app_section_heading') }}">
				@foreach($appDefinitions as $appDef)
					@php
						$isSoon = !empty($appDef['coming_soon']);
						$isPopupTrigger = !empty($appDef['is_popup_trigger']);
						$isCardActive = $isPopupTrigger ? $isInitialOtherApp : ($initialApp === $appDef['key']);
					@endphp
					@if($isPopupTrigger)
						<button
							type="button"
							class="dr-app-card is-popup-trigger {{ $isCardActive ? 'is-active' : '' }}"
							data-app="others"
							data-popup-trigger="true"
							aria-haspopup="dialog"
							aria-controls="drCirclePopupOverlay"
							aria-expanded="false"
							aria-pressed="{{ $isCardActive ? 'true' : 'false' }}"
							onclick="drOpenCirclePopup(this)"
						>
							<div class="dr-app-card__media">
								<img src="{{ $appDef['img'] }}" alt="{{ $appDef['title'] }}" loading="lazy">
								<span class="dr-app-card__orbit-icon" aria-hidden="true">
									<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
										<path d="M12 5v14M5 12h14"></path>
									</svg>
								</span>
							</div>
							<div class="dr-app-card__body">
								<div class="dr-app-card__title-row">
									<h3 class="dr-app-card__title">{{ $appDef['title'] }}</h3>
									<span class="dr-app-card__circle-tag">{{ $circleI18n['card_badge'] ?? 'Circle Menu' }}</span>
								</div>
								<p class="dr-app-card__desc">{{ $appDef['desc'] }}</p>
								<div class="dr-app-card__footer">
									<span class="dr-app-card__cta">{{ $circleI18n['open_orbit_cta'] ?? 'เลือกหมวด' }} <span aria-hidden="true">›</span></span>
									<span class="dr-app-card__count is-orbit">{{ $otherAppsCount }} {{ $circleI18n['node_count_suffix'] ?? 'หมวดย่อย' }}</span>
								</div>
							</div>
						</button>
					@else
						<button
							type="button"
							class="dr-app-card {{ $isCardActive ? 'is-active' : '' }}"
							data-app="{{ $appDef['key'] }}"
							aria-pressed="{{ $isCardActive ? 'true' : 'false' }}"
							onclick="drSelectApp('{{ $appDef['key'] }}', true)"
						>
							<div class="dr-app-card__media">
								<img src="{{ $appDef['img'] }}" alt="{{ $appDef['title'] }}" loading="lazy">
							</div>
							<div class="dr-app-card__body">
								<h3 class="dr-app-card__title">{{ $appDef['title'] }}</h3>
								<p class="dr-app-card__desc">{{ $appDef['desc'] }}</p>
								<div class="dr-app-card__footer">
									<span class="dr-app-card__cta">{{ __('catalog.products.app_view_products') }} <span aria-hidden="true">›</span></span>
									@if($isSoon)
										<span class="dr-app-card__count is-soon">{{ __('catalog.products.app_coming_soon_short') }}</span>
									@else
										<span class="dr-app-card__count">{{ $appDef['count'] }} {{ __('catalog.products.app_items_unit') }}</span>
									@endif
								</div>
							</div>
						</button>
					@endif
				@endforeach
			</div>

			{{-- สินค้าแนะนำ (Featured Products + Quick Secondary Brand Filter Pills) --}}
			<div class="dr-featured-block">
				<div class="dr-section-bar-head">
					<div class="dr-featured-bar-left">
						<h2 class="dr-section-bar-title">{{ __('catalog.products.featured_heading') }}</h2>
						<div class="dr-featured-pills" role="tablist" aria-label="{{ __('catalog.products.featured_heading') }}">
							@foreach($featuredTabGroups as $tabKey => $tabInfo)
								<button
									type="button"
									class="dr-pill-btn {{ $tabKey === 'all' ? 'is-active' : '' }}"
									data-feat-tab="{{ $tabKey }}"
									role="tab"
									aria-selected="{{ $tabKey === 'all' ? 'true' : 'false' }}"
									onclick="drSwitchFeaturedTab('{{ $tabKey }}')"
								>{{ $tabInfo['label'] }}</button>
							@endforeach
						</div>
					</div>
					<button type="button" class="dr-brand-shortcut-link" onclick="drToggleBrandPanel(true)">
						{{ __('catalog.products.browse_by_brand_btn') }} <span aria-hidden="true">›</span>
					</button>
				</div>

				@foreach($featuredTabGroups as $tabKey => $tabInfo)
					<div class="dr-featured-grid" data-feat-panel="{{ $tabKey }}" @if($tabKey !== 'all') style="display: none;" @endif>
						@foreach($tabInfo['ids'] as $fid)
							@if(isset($byIdNorm[$fid]))
								@php $fp = $byIdNorm[$fid]; @endphp
								<article class="dr-featured-card">
									<a href="/product/{{ $fp['id'] }}" target="_blank" class="dr-featured-card__img">
										<img src="/backend/img/products/product_{{ $fp['id'] }}/product_image_{{ $fp['id'] }}/{{ $fp['img'] }}" alt="{{ $fp['name'] }}" loading="lazy">
									</a>
									<div class="dr-featured-card__body">
										<h3 class="dr-featured-card__title">
											<a href="/product/{{ $fp['id'] }}" target="_blank">{{ $fp['name'] }}</a>
										</h3>
										<p class="dr-featured-card__desc">{{ $featuredShortLabels[$fid] ?? $fp['spec'] }}</p>
										<span class="dr-stock-badge">{{ __('catalog.products.featured_in_stock') }}</span>
										<a href="/product/{{ $fp['id'] }}" target="_blank" class="dr-featured-outline-btn">
											{{ __('catalog.products.featured_details_btn') }} <span aria-hidden="true">›</span>
										</a>
									</div>
								</article>
							@endif
						@endforeach
					</div>
				@endforeach
			</div>

			{{-- ชั้นที่ 2: แผงเลือกตามแบรนด์ / ประเภทสินค้า (ตัวเลือกขั้นรองสำหรับลูกค้าเดิม) --}}
			<div id="drBrandPanel" class="dr-brand-panel" aria-label="{{ __('catalog.products.brand_panel_heading') }}">
				<div class="dr-brand-panel__head">
					<div>
						<h3 class="dr-brand-panel__title">{{ __('catalog.products.brand_panel_heading') }}</h3>
						<p class="dr-brand-panel__sub">{{ __('catalog.products.brand_panel_sub') }}</p>
					</div>
					<button type="button" class="dr-link-pill-ghost" onclick="drToggleBrandPanel(false)">
						{{ __('catalog.products.hide_brand_panel_btn') }} ×
					</button>
				</div>

				<div class="dr-brand-group-label">{{ __('catalog.products.brand_group_types') }}</div>
				<div class="dr-brand-grid" id="drPanelTypes">
					@foreach($orderedTypeGroups as $tg)
						<button
							type="button"
							class="dr-brand-tile {{ $initialType === $tg['key'] ? 'is-active' : '' }}"
							data-type-key="{{ $tg['key'] }}"
							onclick="drSelectType('{{ $tg['key'] }}', true)"
						>
							<span>{{ $tg['label'] }}</span>
							<span class="dr-brand-tile__cnt">{{ $tg['count'] }}</span>
						</button>
					@endforeach
				</div>

				<div class="dr-brand-group-label">{{ __('catalog.products.brand_group_brands') }}</div>
				<div class="dr-brand-grid" id="drPanelBrands">
					@foreach($orderedBrandGroups as $bg)
						<button
							type="button"
							class="dr-brand-tile {{ $initialBrand === $bg['key'] ? 'is-active' : '' }}"
							data-brand-key="{{ $bg['key'] }}"
							onclick="drSelectBrand('{{ $bg['key'] }}', true)"
						>
							<span>{{ $bg['name'] }}</span>
							<span class="dr-brand-tile__cnt">{{ $bg['count'] }}</span>
						</button>
					@endforeach
				</div>
			</div>

			{{-- พื้นที่แสดงผลลัพธ์แคตตาล็อก (กรองแบบ Real-time ในหน้า /products เดิม) --}}
			<div id="drCatalogResults" class="dr-results-card">
				<div class="dr-results-top">
					<div class="dr-results-heading-wrap">
						<h2 id="item_sub" class="dr-results-title">{{ __('catalog.products.catalog_results_heading') }}</h2>
						<span id="drResultsCount" class="dr-results-count"></span>
					</div>
					<div class="dr-sort-wrap">
						<label for="drSortSelect" class="mb-0">{{ __('catalog.products.catalog_sort_label') }}</label>
						<select id="drSortSelect" class="dr-sort-select" onchange="drHandleSortChange(this.value)">
							<option value="featured">{{ __('catalog.products.catalog_sort_featured') }}</option>
							<option value="name">{{ __('catalog.products.catalog_sort_name') }}</option>
							<option value="price_asc">{{ __('catalog.products.catalog_sort_price_asc') }}</option>
							<option value="price_desc">{{ __('catalog.products.catalog_sort_price_desc') }}</option>
						</select>
					</div>
				</div>

				{{-- ชั้นที่ 2 แบบเร็ว (แสดงตามกลุ่มงานที่เลือก หรือแสดงกลุ่มแบรนด์หลักทั้งหมด) --}}
				<div class="dr-layer2-chips" id="drLayer2QuickChips" aria-label="{{ __('catalog.products.brand_group_types') }}"></div>

				{{-- แท็กตัวกรองที่กำลังใช้งาน + ปุ่มล้างทั้งหมด --}}
				<div class="dr-active-filters" id="drActiveFilters"></div>
			</div>

			{{-- การ์ดแนะนำแบรนด์ FujiMAC (แสดงเมื่อกรอง FujiMAC หรือหมวดบำบัดน้ำเสีย) --}}
			<div id="fujimac_brand_card" style="{{ $isFujiMacSelected ? '' : 'display: none;' }}">
				<div class="fujimac-info-box is-collapsed-mobile" id="fujimacInfoBox">
					<h2 class="fujimac-card-title">{{ __('catalog.products.fujimac_card_title') }}</h2>
					<p class="fujimac-card-desc">{!! __('catalog.products.fujimac_card_p1') !!}</p>
					<p class="fujimac-card-subdesc">{!! __('catalog.products.fujimac_card_p2') !!}</p>
					<div class="fujimac-card-badges">
						<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_1') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_2') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_3') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.fujimac_badge_4') }}</span>
					</div>
					<div class="mt-2 pt-2" style="border-top: 1px dashed #cbd5e1; font-size: 0.9rem;">
						<i class="fa fa-book mr-1" style="color: #e08234;" aria-hidden="true"></i>
						<a href="/blog/fujimac_drd" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.fujimac_blog_link') }}</a>
					</div>
					<button type="button" class="fujimac-mobile-toggle-btn" onclick="var box=document.getElementById('fujimacInfoBox'); box.classList.toggle('is-collapsed-mobile'); this.textContent = box.classList.contains('is-collapsed-mobile') ? @json(__('catalog.products.read_more_btn')) : @json(__('catalog.products.collapse_btn'));">{{ __('catalog.products.read_more_btn') }}</button>
				</div>
			</div>

			{{-- การ์ดแนะนำแบรนด์ TOYO Robotics (แสดงเมื่อกรอง TOYO Robotics หรือหมวดอุตสาหกรรมและโรงงาน) --}}
			<div id="toyo_brand_card" style="{{ ($isToyoSelected || ($initialApp === 'industrial' && !$initialType && !$initialBrand)) ? '' : 'display: none;' }}">
				<div class="fujimac-info-box is-collapsed-mobile" id="toyoInfoBox">
					<h2 class="fujimac-card-title">{{ __('catalog.products.toyo_card_title') }}</h2>
					<p class="fujimac-card-desc mb-3">{!! __('catalog.products.toyo_card_p1') !!}</p>
					<h3 class="h6 font-weight-bold text-dark mb-2" style="font-size: 1rem;">{{ __('catalog.products.toyo_card_h3') }}</h3>
					<ul class="mb-3 pl-3 text-muted" style="font-size: 0.9rem; line-height: 1.7; color: #475569 !important;">
						<li class="mb-2">
							<strong>{{ __('catalog.products.toyo_drives_label') }}</strong>
							<ul class="pl-3 mt-1" style="list-style-type: circle;">
								<li>{!! __('catalog.products.toyo_drive_1') !!}</li>
								<li>{!! __('catalog.products.toyo_drive_2') !!}</li>
								<li>{!! __('catalog.products.toyo_drive_3') !!}</li>
								<li>{!! __('catalog.products.toyo_drive_4') !!}</li>
							</ul>
						</li>
						<li class="mb-2">{!! __('catalog.products.toyo_acc_label') !!}</li>
						<li>{!! __('catalog.products.toyo_app_label') !!}</li>
					</ul>
					<div class="fujimac-card-badges">
						<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_1') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_2') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_3') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_4') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.toyo_badge_5') }}</span>
					</div>
					<div class="mt-2 pt-2" style="border-top: 1px dashed #cbd5e1; font-size: 0.9rem;">
						<i class="fa fa-book mr-1" style="color: #e08234;" aria-hidden="true"></i>
						<a href="/blog/ElectricActuator" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.toyo_blog_link') }}</a>
					</div>
					<button type="button" class="fujimac-mobile-toggle-btn" onclick="var box=document.getElementById('toyoInfoBox'); box.classList.toggle('is-collapsed-mobile'); this.textContent = box.classList.contains('is-collapsed-mobile') ? @json(__('catalog.products.read_more_btn')) : @json(__('catalog.products.collapse_btn'));">{{ __('catalog.products.read_more_btn') }}</button>
				</div>
			</div>

			{{-- การ์ดแนะนำแบรนด์ SHIROTA + โครงสร้าง Twin Hammer + ตารางเปรียบเทียบ 5 รุ่น + FAQ (SEO สำหรับ /products?type=shirota) --}}
			@php
				$showShirotaInitially = ($isShirotaSelected || (($initialApp === 'automotive' || $initialApp === 'construction') && !$initialType && !$initialBrand));
			@endphp
			<div id="shirota_brand_card" style="{{ $showShirotaInitially ? '' : 'display: none;' }}">
				<div class="fujimac-info-box is-collapsed-mobile" id="shirotaInfoBox">
					<h2 class="fujimac-card-title">{{ __('catalog.products.shirota_card_title') }}</h2>
					<p class="fujimac-card-desc">{!! __('catalog.products.shirota_card_p1') !!}</p>
					<p class="fujimac-card-subdesc">{!! __('catalog.products.shirota_card_p2') !!}</p>
					<div class="fujimac-card-badges mb-2">
						<span class="fujimac-badge">{{ __('catalog.products.shirota_badge_1') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.shirota_badge_2') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.shirota_badge_3') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.shirota_badge_4') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.shirota_badge_5') }}</span>
					</div>

					<div class="shirota-tech-grid">
						<div class="shirota-tech-diagram">
							<img src="/backend/img/products/shirota_common/twin-hammer-mechanism.webp" alt="{{ __('catalog.products.shirota_twin_hammer_alt') }}" loading="lazy" width="220" height="200">
						</div>
						<div>
							<h3 class="h6 font-weight-bold text-dark mb-1" style="font-size: 1rem;">{{ __('catalog.products.shirota_twin_hammer_title') }}</h3>
							<p class="mb-0" style="font-size: 0.88rem; color: #475569; line-height: 1.65;">{{ __('catalog.products.shirota_twin_hammer_desc') }}</p>
						</div>
					</div>

					<h3 class="h6 font-weight-bold text-dark mb-2" style="font-size: 1rem;">{{ __('catalog.products.shirota_card_h3') }}</h3>
					<div class="shirota-spec-table-wrap">
						<table class="shirota-spec-table">
							<thead>
								<tr>
									<th>{{ dr_is_en() ? 'Model' : 'รุ่น' }}</th>
									<th>{{ dr_is_en() ? 'Type' : 'ประเภท' }}</th>
									<th>{{ dr_is_en() ? 'Max Torque' : 'แรงบิดสูงสุด' }}</th>
									<th>{{ dr_is_en() ? 'Bolt / Length' : 'สกรู / ความยาว' }}</th>
									<th>{{ dr_is_en() ? 'Free Speed' : 'ความเร็วรอบ' }}</th>
									<th>{{ dr_is_en() ? 'Air Inlet' : 'ช่องลม' }}</th>
									<th>{{ dr_is_en() ? 'Air Hose' : 'สายลม' }}</th>
									<th>{{ dr_is_en() ? 'Weight' : 'น้ำหนัก' }}</th>
									<th>{{ dr_is_en() ? 'System / Air' : 'ระบบ / ปริมาณลม' }}</th>
								</tr>
							</thead>
							<tbody>
								@foreach($shirotaComparisonRows as $sRow)
									<tr>
										<td><a class="shirota-model-link" href="/product/{{ $sRow['id'] }}">{{ $sRow['model'] }}</a></td>
										<td>{{ $sRow['category'] }}</td>
										<td><strong>{{ $sRow['torque'] }}</strong></td>
										<td>{{ $sRow['bolt_len'] }}</td>
										<td>{{ $sRow['speed'] }}</td>
										<td>{{ $sRow['inlet'] }}</td>
										<td>{{ $sRow['hose'] }}</td>
										<td>{{ $sRow['weight'] }}</td>
										<td>{{ $sRow['extra'] }}</td>
									</tr>
								@endforeach
							</tbody>
						</table>
					</div>

					<h3 class="h6 font-weight-bold text-dark mb-2" style="font-size: 1rem;">{{ __('catalog.products.shirota_faq_heading') }}</h3>
					<div class="shirota-faq-list">
						@foreach($shirotaFaqs as $sFaq)
							<details class="shirota-faq-item">
								<summary>{{ $sFaq['q'] }}</summary>
								<p>{{ $sFaq['a'] }}</p>
							</details>
						@endforeach
					</div>

					<div class="mt-3 pt-2 d-flex flex-wrap justify-content-between align-items-center" style="border-top: 1px dashed #cbd5e1; font-size: 0.88rem; gap: 8px;">
						<span>
							<i class="fa fa-book mr-1" style="color: #e08234;" aria-hidden="true"></i>
							<a href="/blog/19" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.shirota_blog_link') }}</a>
						</span>
						<span class="text-muted" style="font-size: 0.78rem;">{{ __('catalog.products.shirota_source_note') }}</span>
					</div>
					<button type="button" class="fujimac-mobile-toggle-btn" onclick="var box=document.getElementById('shirotaInfoBox'); box.classList.toggle('is-collapsed-mobile'); this.textContent = box.classList.contains('is-collapsed-mobile') ? @json(__('catalog.products.read_more_btn')) : @json(__('catalog.products.collapse_btn'));">{{ __('catalog.products.read_more_btn') }}</button>
				</div>
			</div>

			{{-- การ์ดแนะนำแบรนด์ ICHINEN Chemicals (แสดงเมื่อกรอง ?app=chemicals หรือ ?type=ichinen) --}}
			@php
				$showIchinenInitially = ($isIchinenSelected || $initialApp === 'chemicals' || $initialType === 'ichinen' || $initialBrand === 'ichinen');
			@endphp
			<div id="ichinen_brand_card" style="{{ $showIchinenInitially ? '' : 'display: none;' }}">
				<div class="fujimac-info-box is-collapsed-mobile" id="ichinenInfoBox">
					<h2 class="fujimac-card-title">{{ __('catalog.products.ichinen_card_title') }}</h2>
					<p class="fujimac-card-desc">{!! __('catalog.products.ichinen_card_p1') !!}</p>
					<p class="fujimac-card-subdesc">{!! __('catalog.products.ichinen_card_p2') !!}</p>
					<div class="fujimac-card-badges mb-2">
						<span class="fujimac-badge">{{ __('catalog.products.ichinen_badge_1') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.ichinen_badge_2') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.ichinen_badge_3') }}</span>
						<span class="fujimac-badge">{{ __('catalog.products.ichinen_badge_4') }}</span>
					</div>
					<div class="mt-2 p-2 px-3 rounded border" style="background:#f8fafc;font-size:0.84rem;color:#475569;">
						{{ __('catalog.products.ichinen_microcheck_note') }}
					</div>
					<div class="mt-3">
						<h3 class="h6 font-weight-bold text-dark mb-2" style="font-size: 0.96rem;">{{ dr_is_en() ? 'Frequently Asked Questions — ICHINEN Chemicals (FAQ)' : 'คำถามที่พบบ่อยเกี่ยวกับเคมีภัณฑ์ ICHINEN Chemicals (FAQ)' }}</h3>
						<div class="shirota-faq-list">
							@foreach($ichinenFaqs as $iFaq)
								<details class="shirota-faq-item">
									<summary>{{ $iFaq['q'] }}</summary>
									<p>{{ $iFaq['a'] }}</p>
								</details>
							@endforeach
						</div>
					</div>
					<button type="button" class="fujimac-mobile-toggle-btn" onclick="var box=document.getElementById('ichinenInfoBox'); box.classList.toggle('is-collapsed-mobile'); this.textContent = box.classList.contains('is-collapsed-mobile') ? @json(__('catalog.products.read_more_btn')) : @json(__('catalog.products.collapse_btn'));">{{ __('catalog.products.read_more_btn') }}</button>
				</div>
			</div>

			{{-- กริดสินค้า (Desktop 3 คอลัมน์ / Mobile 2 คอลัมน์) --}}
			@php
				$ssrProducts = array_values(array_filter($normalizedProducts, function ($np) use ($initialType, $initialBrand, $initialApp) {
					if ($initialApp !== '' && !in_array($initialApp, $np['app_keys'] ?? [], true)) {
						return false;
					}
					if ($initialType !== '' && (string) $np['type_key'] !== (string) $initialType) {
						return false;
					}
					if ($initialBrand !== '' && (string) $np['brand_key'] !== (string) $initialBrand) {
						return false;
					}
					return true;
				}));
				$ssrProducts = array_slice($ssrProducts, 0, ($isShirotaSelected || $isFujiMacSelected || $isToyoSelected || $isIchinenSelected) ? 12 : 6);
			@endphp
			<div class="row" id="main_products">
				{{-- Fallback SSR สำหรับ SEO/no-JS ก่อน JS เรนเดอร์รายการเต็ม (ตรงตาม ?type= ที่เปิดอยู่) --}}
				@foreach($ssrProducts as $ssrP)
					<div class="col-6 col-md-4">
						<article class="product">
							<a href="/product/{{ $ssrP['id'] }}" class="img-prod">
								<img class="img-fluid img-product" src="/backend/img/products/product_{{ $ssrP['id'] }}/product_image_{{ $ssrP['id'] }}/{{ $ssrP['img'] }}" alt="{{ $ssrP['name'] }}" loading="lazy">
							</a>
							<div class="text">
								<div class="dr-prod-type-meta">{{ $ssrP['type_name'] ?: $ssrP['brand_name'] }}</div>
								<h3><a href="/product/{{ $ssrP['id'] }}">{{ $ssrP['name'] }}</a></h3>
								@if(!empty($ssrP['spec']))
									<p class="dr-prod-spec">{{ $ssrP['spec'] }}</p>
								@endif
								@if(!empty($ssrP['is_ichinen']))
									<p class="price"><span class="dr-stock-badge" style="background:#fff4eb;color:#c9681e;border:1px solid #ffd2ad;">{{ __('catalog.products.quote_only_label') }}</span></p>
								@endif
							</div>
						</article>
					</div>
				@endforeach
			</div>

			{{-- Pagination --}}
			<div class="row mt-4">
				<div class="col text-center">
					<div class="block-27">
						<ul id="controlPage"></ul>
					</div>
				</div>
			</div>

		</div>
	</section>

	{{-- Modal Circle Pop-up แบบ Floating Frosted สำหรับกระจายหมวดย่อยภายใน "สินค้าประเภทอื่นๆ" --}}
	<div id="drCirclePopupOverlay" class="dr-orbit-overlay" role="dialog" aria-modal="true" aria-labelledby="drCirclePopupTitle" aria-hidden="true">
		<div class="dr-orbit-dialog" role="document">
			{{-- แถบ Pill ลอยด้านบน --}}
			<div class="dr-orbit-topbar">
				<h2 id="drCirclePopupTitle" class="dr-orbit-title-pill">
					<span class="dr-orbit-title-dot" aria-hidden="true"></span>
					<span>{{ $circleI18n['title'] ?? 'เลือกประเภทสินค้าอื่นๆ' }}</span>
				</h2>
			</div>

			{{-- เวทีวงกลมลอยรอบศูนย์กลาง (Spiral Orbit × Ripple Bloom) --}}
			<div id="drOrbitStage" class="dr-orbit-stage">
				<div class="dr-orbit-stage-glow" aria-hidden="true"></div>
				<svg id="drOrbitSvg" class="dr-orbit-svg" viewBox="0 0 500 500" aria-hidden="true">
					<circle class="dr-orbit-track-inner" cx="250" cy="250" r="134"></circle>
					<circle class="dr-orbit-track" cx="250" cy="250" r="182"></circle>
					<circle class="dr-orbit-ripple-ring r1" cx="250" cy="250" r="206"></circle>
					<circle class="dr-orbit-ripple-ring r2" cx="250" cy="250" r="206"></circle>
					<circle class="dr-orbit-ripple-ring r3" cx="250" cy="250" r="206"></circle>
					<g id="drOrbitConnectorGroup"></g>
					<g id="drOrbitSatGroup" class="dr-orbit-sat-group">
						<circle cx="432" cy="250" r="4.5" fill="#ffa45c" opacity="0.82"></circle>
						<circle cx="159" cy="408" r="3.5" fill="#ffffff" opacity="0.58"></circle>
						<circle cx="68" cy="250" r="4" fill="#ffb87d" opacity="0.72"></circle>
						<circle cx="341" cy="408" r="3.5" fill="#ffa45c" opacity="0.65"></circle>
					</g>
				</svg>

				{{-- พรีวิวตรงกลาง --}}
				<div id="drOrbitHub" class="dr-orbit-hub" aria-live="polite">
					<img id="drOrbitHubBg" class="dr-orbit-hub-bg" src="" alt="" aria-hidden="true">
					<div class="dr-orbit-hub-content">
						<div id="drOrbitHubEmblem" class="dr-orbit-hub-emblem" aria-hidden="true">
							<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
								<rect x="4" y="4" width="6.5" height="6.5" rx="1.5"></rect>
								<rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"></rect>
								<rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"></rect>
								<rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"></rect>
							</svg>
						</div>
						<h3 id="drOrbitHubTitle" class="dr-orbit-hub-title">{{ $circleI18n['hub_default_title'] ?? 'สินค้าประเภทอื่นๆ' }}</h3>
						<p id="drOrbitHubDesc" class="dr-orbit-hub-desc">{{ $circleI18n['hub_default_desc'] ?? '' }}</p>
						<span id="drOrbitHubBadge" class="dr-orbit-hub-badge">{{ str_replace(':count', (string) $otherAppsCount, $circleI18n['hub_count_label'] ?? ':count หมวดย่อย') }}</span>
					</div>
				</div>

				{{-- ปุ่มวงกลมหมวดหมู่ (สร้างจาก DR_OTHER_APPS ด้วย JS) --}}
				<div id="drOrbitNodes" class="dr-orbit-nodes"></div>
			</div>

			{{-- แถบ Pill ลอยด้านล่าง: ปิดหน้าต่าง --}}
			<div class="dr-orbit-bottom-actions">
				<button type="button" class="dr-orbit-pill-white" id="drCirclePopupCloseBtn" aria-label="{{ $circleI18n['close_aria'] ?? 'ปิดหน้าต่างสินค้าประเภทอื่นๆ' }}" onclick="drCloseCirclePopup()">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" aria-hidden="true">
						<path d="M18 6L6 18M6 6l12 12"></path>
					</svg>
					<span>{{ $circleI18n['close_btn'] ?? 'ปิดหน้าต่าง' }}</span>
				</button>
			</div>
		</div>
	</div>

	{{-- สคริปต์จัดการระบบจัดหมวดหมู่ 2 ชั้น (Industry/Application → Brand/Product Type) และ Circle Pop-up --}}
	<script>
		(function () {
			var DR_I18N = @json(__('catalog.products'));
			var DR_CIRCLE_I18N = @json($circleI18n);
			var DR_PRODUCTS = @json($normalizedProducts);
			var DR_APPS = @json($allAppsMap);
			var DR_OTHER_APPS = @json(array_values($otherAppCategories));
			var DR_OTHER_APP_KEYS = @json($otherAppKeys);
			var DR_TYPES = @json($orderedTypeGroups);
			var DR_BRANDS = @json($orderedBrandGroups);

			var DR_STATE = {
				app: @json($initialApp),
				type: @json($initialType),
				brand: @json($initialBrand),
				search: @json($initialSearchQuery).toLowerCase(),
				sort: 'featured',
				offset: 0,
				perPage: 12,
				totalFiltered: 0,
				totalPages: 0
			};

			function escapeHtml(str) {
				return String(str == null ? '' : str)
					.replace(/&/g, '&amp;')
					.replace(/</g, '&lt;')
					.replace(/>/g, '&gt;')
					.replace(/"/g, '&quot;')
					.replace(/'/g, '&#039;');
			}

			function getTypeLabel(typeKey) {
				for (var i = 0; i < DR_TYPES.length; i++) {
					if (String(DR_TYPES[i].key) === String(typeKey)) return DR_TYPES[i].label;
				}
				return typeKey;
			}

			function getBrandLabel(brandKey) {
				for (var i = 0; i < DR_BRANDS.length; i++) {
					if (String(DR_BRANDS[i].key) === String(brandKey)) return DR_BRANDS[i].name;
				}
				return brandKey;
			}

			function scrollToResults() {
				var target = document.getElementById('drCatalogResults');
				if (target) {
					var y = target.getBoundingClientRect().top + window.pageYOffset - 88;
					window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
				}
			}

			function syncUrl() {
				try {
					var params = new URLSearchParams();
					if (DR_STATE.app) params.set('app', DR_STATE.app);
					if (DR_STATE.type) params.set('type', DR_STATE.type);
					if (DR_STATE.brand) params.set('brand', DR_STATE.brand);
					var rawQ = ($("#searchP").val() || '').trim();
					if (rawQ) params.set('q', rawQ);
					var qs = params.toString();
					window.history.replaceState({
						app: DR_STATE.app,
						type: DR_STATE.type,
						brand: DR_STATE.brand,
						q: rawQ
					}, '', '/products' + (qs ? '?' + qs : ''));
				} catch (e) {}
			}

			function getFilteredProducts() {
				var list = DR_PRODUCTS.filter(function (p) {
					if (DR_STATE.app) {
						if (!p.app_keys || p.app_keys.indexOf(DR_STATE.app) === -1) return false;
					}
					if (DR_STATE.type) {
						if (String(p.type_key) !== String(DR_STATE.type)) return false;
					}
					if (DR_STATE.brand) {
						if (String(p.brand_key) !== String(DR_STATE.brand)) return false;
					}
					if (DR_STATE.search) {
						var hay = (p.name + ' ' + p.about + ' ' + p.spec + ' ' + p.type_name + ' ' + p.brand_name + ' ' + p.cat_name).toLowerCase();
						if (hay.indexOf(DR_STATE.search) === -1) return false;
					}
					return true;
				});

				if (DR_STATE.sort === 'name') {
					list.sort(function (a, b) { return a.name.localeCompare(b.name); });
				} else if (DR_STATE.sort === 'price_asc') {
					list.sort(function (a, b) {
						var pa = a.sale_price > 0 ? a.sale_price : Number.MAX_SAFE_INTEGER;
						var pb = b.sale_price > 0 ? b.sale_price : Number.MAX_SAFE_INTEGER;
						return pa - pb;
					});
				} else if (DR_STATE.sort === 'price_desc') {
					list.sort(function (a, b) {
						return (b.sale_price || 0) - (a.sale_price || 0);
					});
				} else {
					list.sort(function (a, b) { return a.order - b.order; });
				}
				return list;
			}

			function renderLayer2QuickChips() {
				var container = document.getElementById('drLayer2QuickChips');
				if (!container) return;

				var candidateTypes = [];
				if (DR_STATE.app && DR_APPS[DR_STATE.app]) {
					var allowedKeys = DR_APPS[DR_STATE.app].type_keys || [];
					candidateTypes = DR_TYPES.filter(function (t) {
						return allowedKeys.indexOf(String(t.key)) !== -1;
					});
				} else {
					candidateTypes = DR_TYPES.slice();
				}

				if ((DR_STATE.app === 'home' || DR_STATE.app === 'chemicals') && candidateTypes.length === 0) {
					container.style.display = 'none';
					container.innerHTML = '';
					return;
				}
				container.style.display = 'flex';

				var html = '<button type="button" class="dr-pill-btn ' + (!DR_STATE.type && !DR_STATE.brand ? 'is-active' : '') + '" onclick="drSelectType(\'\', false)">' +
					escapeHtml(DR_STATE.app ? DR_I18N.layer2_all_in_app : DR_I18N.featured_all) + '</button>';

				candidateTypes.forEach(function (t) {
					var active = (String(DR_STATE.type) === String(t.key));
					html += '<button type="button" class="dr-pill-btn ' + (active ? 'is-active' : '') + '" onclick="drSelectType(\'' + escapeHtml(t.key) + '\', false)">' +
						escapeHtml(t.label) + ' <span style="opacity:0.75;font-weight:500;">(' + t.count + ')</span></button>';
				});

				container.innerHTML = html;
			}

			function renderActiveFilters() {
				var box = document.getElementById('drActiveFilters');
				if (!box) return;

				var tags = [];
				if (DR_STATE.app && DR_APPS[DR_STATE.app]) {
					tags.push('<span class="dr-active-tag">' + escapeHtml(DR_I18N.catalog_filter_label_app) + ' ' + escapeHtml(DR_APPS[DR_STATE.app].title) +
						' <button type="button" aria-label="remove" onclick="drSelectApp(\'\', false)">×</button></span>');
				}
				if (DR_STATE.type) {
					tags.push('<span class="dr-active-tag">' + escapeHtml(DR_I18N.catalog_filter_label_type) + ' ' + escapeHtml(getTypeLabel(DR_STATE.type)) +
						' <button type="button" aria-label="remove" onclick="drSelectType(\'\', false)">×</button></span>');
				}
				if (DR_STATE.brand) {
					tags.push('<span class="dr-active-tag">' + escapeHtml(DR_I18N.catalog_filter_label_brand) + ' ' + escapeHtml(getBrandLabel(DR_STATE.brand)) +
						' <button type="button" aria-label="remove" onclick="drSelectBrand(\'\', false)">×</button></span>');
				}
				var rawQ = ($("#searchP").val() || '').trim();
				if (rawQ) {
					tags.push('<span class="dr-active-tag">' + escapeHtml(DR_I18N.catalog_filter_label_search) + ' "' + escapeHtml(rawQ) + '"' +
						' <button type="button" aria-label="remove" onclick="drClearSearch()">×</button></span>');
				}

				if (tags.length > 0) {
					box.classList.add('has-filters');
					box.innerHTML = tags.join('') + '<button type="button" class="dr-reset-link" onclick="drCatalogResetAll(false)">' + escapeHtml(DR_I18N.catalog_reset_filters) + '</button>';
				} else {
					box.classList.remove('has-filters');
					box.innerHTML = '';
				}
			}

			function buildProductCardHtml(p) {
				var isQuoteOnly = !!p.is_ichinen;
				var isNoPrice = isQuoteOnly || p.is_toyo || p.is_fujimac || !p.sale_price || p.sale_price <= 0;
				var discountPct = (!isNoPrice && p.original_price && p.original_price > p.sale_price)
					? Math.round(((p.original_price - p.sale_price) / p.original_price) * 100)
					: 0;

				var html = '<div class="col-6 col-sm-6 col-md-4 col-lg-4">';
				html += '<article class="product">';
				html += '<a target="_blank" href="/product/' + p.id + '" class="img-prod">';
				html += '<img class="img-fluid img-product" loading="lazy" src="/backend/img/products/product_' + p.id + '/product_image_' + p.id + '/' + encodeURIComponent(p.img) + '" alt="' + escapeHtml(p.name) + '">';
				if (discountPct > 0) {
					html += '<span class="status">-' + discountPct + '%</span>';
				}
				if (p.brand_name) {
					html += '<span class="dr-card-badge-brand">' + escapeHtml(p.brand_name) + '</span>';
				}
				html += '</a>';
				html += '<div class="text">';
				html += '<div class="dr-prod-type-meta">' + escapeHtml(p.type_name || p.brand_name) + '</div>';
				html += '<h3><a target="_blank" href="/product/' + p.id + '">' + escapeHtml(p.name) + '</a></h3>';
				if (p.spec) {
					html += '<p class="dr-prod-spec">' + escapeHtml(p.spec) + '</p>';
				}
				html += '<div class="pricing">';
				if (isQuoteOnly) {
					html += '<p class="price"><span class="dr-stock-badge" style="background:#fff4eb;color:#c9681e;border:1px solid #ffd2ad;">' + escapeHtml(DR_I18N.quote_only_label || 'ขอใบเสนอราคา') + '</span></p>';
				} else if (isNoPrice) {
					html += '<p class="price"><span class="dr-stock-badge">' + escapeHtml(p.is_toyo ? DR_I18N.mp_thai_stock : DR_I18N.js_ship_1_2) + '</span></p>';
				} else {
					html += '<p class="price">';
					if (p.original_price && p.original_price > p.sale_price) {
						html += '<span class="mr-2 price-dc">' + Number(p.original_price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '</span>';
					}
					html += '<span class="price-sale">' + Number(p.sale_price).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' ฿</span>';
					html += '</p>';
				}
				html += '<div class="dr-prod-actions">';
				if (isQuoteOnly) {
					html += '<a href="/request-quote?product_id=' + p.id + '" class="btn-add-cart" style="text-align:center;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;gap:4px;">';
					html += '<i class="ion-ios-paper" aria-hidden="true"></i> ' + escapeHtml(DR_I18N.quote_only_label || 'ขอใบเสนอราคา');
					html += '</a>';
					html += '<a target="_blank" href="/product/' + p.id + '" class="dr-btn-detail">' + escapeHtml(DR_I18N.mp_details_short) + ' ›</a>';
				} else {
					html += '<button type="button" onclick="addToCartAjax(' + p.id + ', this, event)" class="btn-add-cart">';
					html += '<i class="ion-ios-cart" aria-hidden="true"></i> ' + escapeHtml(DR_I18N.js_add_cart_short);
					html += '</button>';
					html += '<a target="_blank" href="/product/' + p.id + '" class="dr-btn-detail">' + escapeHtml(DR_I18N.mp_details_short) + ' ›</a>';
				}
				html += '</div></div></div></article></div>';
				return html;
			}

			function renderPagination() {
				var html = '';
				if (DR_STATE.totalPages > 1) {
					if (DR_STATE.offset > 0) {
						html += '<li><a href="javascript:;" onclick="drSetPage(' + (DR_STATE.offset - 1) + ')">&lt;</a></li>';
					}
					for (var i = 0; i < DR_STATE.totalPages; i++) {
						html += '<li class="' + (i === DR_STATE.offset ? 'active' : '') + '"><a href="javascript:;" onclick="drSetPage(' + i + ')">' + (i + 1) + '</a></li>';
					}
					if (DR_STATE.offset + 1 < DR_STATE.totalPages) {
						html += '<li><a href="javascript:;" onclick="drSetPage(' + (DR_STATE.offset + 1) + ')">&gt;</a></li>';
					}
				}
				$("#controlPage").html(html);
			}

			function renderCatalog() {
				var filtered = getFilteredProducts();
				DR_STATE.totalFiltered = filtered.length;
				DR_STATE.totalPages = Math.ceil(filtered.length / DR_STATE.perPage);
				if (DR_STATE.offset >= DR_STATE.totalPages && DR_STATE.totalPages > 0) {
					DR_STATE.offset = 0;
				}

				// อัปเดต active state บนการ์ดชั้นที่ 1 (ไฮไลต์การ์ด "สินค้าประเภทอื่นๆ" เมื่อเลือกหมวดย่อยภายใน Circle Pop-up)
				var isOtherAppSelected = DR_OTHER_APP_KEYS.indexOf(DR_STATE.app) !== -1;
				var appCards = document.querySelectorAll('.dr-app-card');
				for (var i = 0; i < appCards.length; i++) {
					var cardKey = appCards[i].getAttribute('data-app');
					var isAct = (cardKey === 'others') ? isOtherAppSelected : (cardKey === DR_STATE.app);
					appCards[i].classList.toggle('is-active', isAct);
					appCards[i].setAttribute('aria-pressed', isAct ? 'true' : 'false');
				}

				// อัปเดต active state ในแผง Brand/Type ชั้นที่ 2
				var typeBtns = document.querySelectorAll('#drPanelTypes .dr-brand-tile');
				for (var j = 0; j < typeBtns.length; j++) {
					typeBtns[j].classList.toggle('is-active', typeBtns[j].getAttribute('data-type-key') === String(DR_STATE.type));
				}
				var brandBtns = document.querySelectorAll('#drPanelBrands .dr-brand-tile');
				for (var k = 0; k < brandBtns.length; k++) {
					brandBtns[k].classList.toggle('is-active', brandBtns[k].getAttribute('data-brand-key') === String(DR_STATE.brand));
				}

				// อัปเดตหัวข้อ + Breadcrumb + Count
				var heading = DR_I18N.catalog_results_heading;
				if (DR_STATE.brand) {
					heading = getBrandLabel(DR_STATE.brand);
				} else if (DR_STATE.type) {
					heading = getTypeLabel(DR_STATE.type);
				} else if (DR_STATE.app && DR_APPS[DR_STATE.app]) {
					heading = DR_APPS[DR_STATE.app].title;
				}
				$("#item_sub").text(heading);
				$("#drBreadcrumbActive").text(heading);

				var start = DR_STATE.offset * DR_STATE.perPage;
				var slice = filtered.slice(start, start + DR_STATE.perPage);
				var countText = DR_I18N.catalog_showing_count
					.replace(':shown', slice.length)
					.replace(':total', filtered.length);
				$("#drResultsCount").text(countText);

				// แสดง/ซ่อน Brand Info Card (FujiMAC / TOYO / SHIROTA / ICHINEN)
				var showFuji = (DR_STATE.type === 'fujimac' || DR_STATE.brand === 'fujimac' || DR_STATE.app === 'wastewater');
				var showToyo = (DR_STATE.type === 'toyo_robotics' || DR_STATE.brand === 'toyo_robotics' || (DR_STATE.app === 'industrial' && !DR_STATE.type && !DR_STATE.brand));
				var showShirota = (DR_STATE.type === 'shirota' || DR_STATE.brand === 'shirota' || ((DR_STATE.app === 'automotive' || DR_STATE.app === 'construction') && !DR_STATE.type && !DR_STATE.brand));
				var showIchinen = (DR_STATE.type === 'ichinen' || DR_STATE.brand === 'ichinen' || DR_STATE.app === 'chemicals');
				$("#fujimac_brand_card").toggle(showFuji);
				$("#toyo_brand_card").toggle(showToyo);
				$("#shirota_brand_card").toggle(showShirota);
				$("#ichinen_brand_card").toggle(showIchinen);

				// แสดงรายการสินค้า หรือ Empty State
				if (filtered.length === 0) {
					var isHomeComingSoon = (DR_STATE.app === 'home' && !DR_STATE.search && !DR_STATE.type && !DR_STATE.brand);
					var isChemComingSoon = (DR_STATE.app === 'chemicals' && !DR_STATE.search && !DR_STATE.type && !DR_STATE.brand);
					var eTitle = isHomeComingSoon
						? DR_I18N.empty_home_title
						: (isChemComingSoon ? DR_I18N.empty_chemicals_title : DR_I18N.empty_search_title);
					var eDesc = isHomeComingSoon
						? DR_I18N.empty_home_desc
						: (isChemComingSoon ? DR_I18N.empty_chemicals_desc : DR_I18N.empty_search_desc);
					var emptyHtml = '<div class="col-12"><div class="dr-empty-state">';
					emptyHtml += '<h3 class="dr-empty-state__title">' + escapeHtml(eTitle) + '</h3>';
					emptyHtml += '<p class="dr-empty-state__desc">' + escapeHtml(eDesc) + '</p>';
					emptyHtml += '<div class="dr-empty-state__actions">';
					emptyHtml += '<button type="button" class="dr-link-pill-primary" onclick="drCatalogResetAll(false)">' + escapeHtml(DR_I18N.catalog_reset_filters) + '</button>';
					emptyHtml += '<a href="/contact" class="dr-link-pill-ghost">' + escapeHtml(DR_I18N.contact_team_btn) + '</a>';
					emptyHtml += '</div></div></div>';
					$("#main_products").html(emptyHtml);
				} else {
					$("#main_products").html(slice.map(buildProductCardHtml).join(''));
				}

				renderLayer2QuickChips();
				renderActiveFilters();
				renderPagination();
				$("#drSearchClearBtn").toggleClass('is-visible', ($("#searchP").val() || '').trim().length > 0);
			}

			// Expose handlers
			window.drSelectApp = function (appKey, shouldScroll) {
				DR_STATE.app = (appKey && DR_STATE.app === appKey && shouldScroll) ? '' : (appKey || '');
				DR_STATE.type = '';
				DR_STATE.brand = '';
				DR_STATE.offset = 0;
				syncUrl();
				renderCatalog();
				if (shouldScroll && DR_STATE.app) {
					scrollToResults();
				}
			};

			window.drSelectType = function (typeKey, shouldScroll) {
				DR_STATE.type = typeKey || '';
				DR_STATE.brand = '';
				DR_STATE.offset = 0;
				syncUrl();
				renderCatalog();
				if (shouldScroll) {
					scrollToResults();
				}
			};

			window.drSelectBrand = function (brandKey, shouldScroll) {
				DR_STATE.brand = brandKey || '';
				DR_STATE.type = '';
				DR_STATE.app = '';
				DR_STATE.offset = 0;
				syncUrl();
				renderCatalog();
				if (shouldScroll) {
					scrollToResults();
				}
			};

			window.drCatalogResetAll = function (shouldScroll) {
				DR_STATE.app = '';
				DR_STATE.type = '';
				DR_STATE.brand = '';
				DR_STATE.search = '';
				DR_STATE.offset = 0;
				$("#searchP").val('');
				syncUrl();
				renderCatalog();
				if (shouldScroll) {
					scrollToResults();
				}
			};

			window.drHandleSearchSubmit = function (e) {
				if (e) e.preventDefault();
				DR_STATE.search = ($("#searchP").val() || '').trim().toLowerCase();
				DR_STATE.offset = 0;
				syncUrl();
				renderCatalog();
				scrollToResults();
			};

			window.drClearSearch = function () {
				$("#searchP").val('');
				DR_STATE.search = '';
				DR_STATE.offset = 0;
				syncUrl();
				renderCatalog();
			};

			window.drHandleSortChange = function (val) {
				DR_STATE.sort = val || 'featured';
				DR_STATE.offset = 0;
				renderCatalog();
			};

			window.drSetPage = function (pageIndex) {
				DR_STATE.offset = pageIndex;
				renderCatalog();
				scrollToResults();
			};

			window.drSwitchFeaturedTab = function (tabKey) {
				var tabs = document.querySelectorAll('[data-feat-tab]');
				for (var i = 0; i < tabs.length; i++) {
					var act = tabs[i].getAttribute('data-feat-tab') === tabKey;
					tabs[i].classList.toggle('is-active', act);
					tabs[i].setAttribute('aria-selected', act ? 'true' : 'false');
				}
				var panels = document.querySelectorAll('[data-feat-panel]');
				for (var j = 0; j < panels.length; j++) {
					panels[j].style.display = (panels[j].getAttribute('data-feat-panel') === tabKey) ? 'grid' : 'none';
				}
			};

			window.drToggleBrandPanel = function (forceOpen) {
				var panel = document.getElementById('drBrandPanel');
				var btn = document.getElementById('drToggleBrandPanelBtn');
				if (!panel) return;
				var willOpen = (typeof forceOpen === 'boolean') ? forceOpen : !panel.classList.contains('is-open');
				panel.classList.toggle('is-open', willOpen);
				if (btn) {
					btn.classList.toggle('is-open', willOpen);
					btn.setAttribute('aria-expanded', willOpen ? 'true' : 'false');
				}
				if (willOpen && forceOpen === true) {
					var y = panel.getBoundingClientRect().top + window.pageYOffset - 88;
					window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
				}
			};

			var searchDebounce = null;
			var searchInput = document.getElementById('searchP');
			if (searchInput) {
				searchInput.addEventListener('input', function () {
					var val = (this.value || '').trim().toLowerCase();
					$("#drSearchClearBtn").toggleClass('is-visible', val.length > 0);
					clearTimeout(searchDebounce);
					searchDebounce = setTimeout(function () {
						DR_STATE.search = val;
						DR_STATE.offset = 0;
						syncUrl();
						renderCatalog();
					}, 220);
				});
			}

			// ============================================================
			// Circle Pop-up UI Motion Controller (Spiral Orbit × Ripple Bloom)
			// ============================================================
			var DR_ORBIT_STATE = {
				isOpen: false,
				triggerEl: null,
				closeTimer: null
			};

			var defaultHubSvg = '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">' +
				'<rect x="4" y="4" width="6.5" height="6.5" rx="1.5"></rect>' +
				'<rect x="13.5" y="4" width="6.5" height="6.5" rx="1.5"></rect>' +
				'<rect x="4" y="13.5" width="6.5" height="6.5" rx="1.5"></rect>' +
				'<rect x="13.5" y="13.5" width="6.5" height="6.5" rx="1.5"></rect>' +
				'</svg>';

			function mountOrbitOverlayToBody() {
				var overlay = document.getElementById('drCirclePopupOverlay');
				if (overlay && overlay.parentNode !== document.body) {
					document.body.appendChild(overlay);
				}
				return overlay;
			}

			function getOrbitRadius() {
				var stage = document.getElementById('drOrbitStage');
				var w = stage ? stage.getBoundingClientRect().width : 500;
				if (!w || w < 100) w = window.innerWidth < 768 ? Math.min(340, window.innerWidth - 24) : 500;
				// Mobile gives crisp breathing room between center hub (74px) and outer node (50px)
				if (w < 400) return Math.round(w * (138 / 340));
				return Math.round(w * (182 / 500));
			}

			function resetHubPreview() {
				var hub = document.getElementById('drOrbitHub');
				var bg = document.getElementById('drOrbitHubBg');
				var emblem = document.getElementById('drOrbitHubEmblem');
				var title = document.getElementById('drOrbitHubTitle');
				var desc = document.getElementById('drOrbitHubDesc');
				var badge = document.getElementById('drOrbitHubBadge');
				if (!hub) return;

				hub.classList.remove('is-previewing');
				if (bg) bg.removeAttribute('src');
				if (emblem) emblem.innerHTML = defaultHubSvg;
				if (title) title.textContent = DR_CIRCLE_I18N.hub_default_title || 'สินค้าประเภทอื่นๆ';
				if (desc) desc.textContent = DR_CIRCLE_I18N.hub_default_desc || '';
				if (badge) {
					badge.textContent = String(DR_CIRCLE_I18N.hub_count_label || ':count หมวดย่อย').replace(':count', DR_OTHER_APPS.length);
				}

				var connectors = document.querySelectorAll('#drOrbitConnectorGroup .dr-orbit-connector');
				for (var i = 0; i < connectors.length; i++) {
					connectors[i].classList.remove('is-hot');
				}
				var stage = document.getElementById('drOrbitStage');
				if (stage) stage.classList.remove('is-node-hovered');
			}

			function showHubPreview(item) {
				if (!item) return;
				var hub = document.getElementById('drOrbitHub');
				var bg = document.getElementById('drOrbitHubBg');
				var emblem = document.getElementById('drOrbitHubEmblem');
				var title = document.getElementById('drOrbitHubTitle');
				var desc = document.getElementById('drOrbitHubDesc');
				var badge = document.getElementById('drOrbitHubBadge');
				if (!hub) return;

				hub.classList.add('is-previewing');
				if (bg && item.img) bg.src = item.img;
				if (emblem && item.img) {
					emblem.innerHTML = '<img src="' + escapeHtml(item.img) + '" alt="' + escapeHtml(item.title) + '">';
				}
				if (title) title.textContent = item.title;
				if (desc) desc.textContent = item.desc || '';
				if (badge) {
					badge.textContent = (DR_STATE.app === item.key)
						? (DR_CIRCLE_I18N.selected_badge || 'กำลังแสดงหมวดนี้')
						: (DR_CIRCLE_I18N.click_to_filter || 'คลิกเพื่อกรองสินค้า');
				}

				var conn = document.getElementById('drOrbitConn_' + item.key);
				if (conn) conn.classList.add('is-hot');
				var stage = document.getElementById('drOrbitStage');
				if (stage) stage.classList.add('is-node-hovered');
			}

			function renderOrbitNodes() {
				var container = document.getElementById('drOrbitNodes');
				var connGroup = document.getElementById('drOrbitConnectorGroup');
				if (!container || !connGroup) return;

				var radius = getOrbitRadius();
				var total = DR_OTHER_APPS.length;
				var nodesHtml = '';
				var connHtml = '';

				for (var i = 0; i < total; i++) {
					var item = DR_OTHER_APPS[i];
					// กระจายมุมรอบวงกลมอัตโนมัติ (1 หมวดอยู่ตำแหน่ง 12 นาฬิกา -90°, หลายหมวดกระจายสมมาตร 360°)
					var angleDeg = -90 + (total === 1 ? 0 : (360 / total) * i);
					var rad = angleDeg * Math.PI / 180;
					var ox = Math.round(Math.cos(rad) * radius);
					var oy = Math.round(Math.sin(rad) * radius);
					var svgX = Math.round(250 + Math.cos(rad) * 182);
					var svgY = Math.round(250 + Math.sin(rad) * 182);
					var delayMs = i * 75;
					var statusTxt = item.coming_soon
						? (DR_I18N.app_coming_soon_short || 'เร็วๆ นี้')
						: (item.count + ' ' + (DR_I18N.app_items_unit || 'รายการ'));
					var isSelected = (DR_STATE.app === item.key);

					connHtml += '<line id="drOrbitConn_' + escapeHtml(item.key) + '" class="dr-orbit-connector" x1="250" y1="250" x2="' + svgX + '" y2="' + svgY + '"></line>';

					nodesHtml += '<div class="dr-orbit-node-slot" style="--orbit-x:' + ox + ';--orbit-y:' + oy + ';--orbit-deg:' + angleDeg + 'deg;--node-delay:' + delayMs + 'ms;">';
					nodesHtml += '<button type="button" class="dr-orbit-node' + (isSelected ? ' is-selected' : '') + '" data-orbit-app="' + escapeHtml(item.key) + '" aria-label="' + escapeHtml(item.title + ' — ' + statusTxt) + '">';
					nodesHtml += '<span class="dr-orbit-node__disc">';
					nodesHtml += '<img src="' + escapeHtml(item.img) + '" alt="' + escapeHtml(item.title) + '">';
					nodesHtml += '</span>';
					nodesHtml += '<span class="dr-orbit-node__label">' + escapeHtml(item.title) + '</span>';
					nodesHtml += '<span class="dr-orbit-node__status">' + escapeHtml(statusTxt) + '</span>';
					nodesHtml += '</button></div>';
				}

				connGroup.innerHTML = connHtml;
				container.innerHTML = nodesHtml;

				var btns = container.querySelectorAll('.dr-orbit-node');
				for (var j = 0; j < btns.length; j++) {
					(function (btn) {
						var key = btn.getAttribute('data-orbit-app');
						var item = DR_APPS[key];
						btn.addEventListener('mouseenter', function () { showHubPreview(item); });
						btn.addEventListener('focus', function () { showHubPreview(item); });
						btn.addEventListener('mouseleave', resetHubPreview);
						btn.addEventListener('blur', resetHubPreview);
						btn.addEventListener('click', function () {
							drCloseCirclePopup(true);
							if (typeof window.drMpSelectApp === 'function' && window.matchMedia && window.matchMedia('(max-width: 767.98px) and (orientation: portrait)').matches) {
								window.drMpSelectApp(key);
							} else {
								DR_STATE.app = key;
								DR_STATE.type = '';
								DR_STATE.brand = '';
								DR_STATE.offset = 0;
								syncUrl();
								renderCatalog();
								scrollToResults();
								if (typeof window.drMpSyncApp === 'function') {
									window.drMpSyncApp(key);
								}
							}
						});
					})(btns[j]);
				}
			}

			function triggerOrbitAnimation() {
				var stage = document.getElementById('drOrbitStage');
				if (!stage) return;
				stage.classList.remove('is-animating');
				void stage.offsetWidth; // Force reflow so Spiral × Ripple plays cleanly each open
				stage.classList.add('is-animating');
			}

			window.drOpenCirclePopup = function (triggerEl) {
				var overlay = mountOrbitOverlayToBody();
				if (!overlay) return;
				clearTimeout(DR_ORBIT_STATE.closeTimer);
				DR_ORBIT_STATE.triggerEl = triggerEl || document.activeElement;
				DR_ORBIT_STATE.isOpen = true;

				if (triggerEl && triggerEl.setAttribute) {
					triggerEl.setAttribute('aria-expanded', 'true');
				}
				overlay.classList.add('is-open');
				overlay.setAttribute('aria-hidden', 'false');
				document.body.style.overflow = 'hidden';

				resetHubPreview();
				requestAnimationFrame(function () {
					overlay.classList.add('is-visible');
					renderOrbitNodes();
					triggerOrbitAnimation();
					var closeBtn = document.getElementById('drCirclePopupCloseBtn');
					if (closeBtn) closeBtn.focus();
				});
			};

			window.drCloseCirclePopup = function (skipFocusRestore) {
				var overlay = document.getElementById('drCirclePopupOverlay');
				if (!overlay || !DR_ORBIT_STATE.isOpen) return;
				DR_ORBIT_STATE.isOpen = false;
				overlay.classList.remove('is-visible');
				overlay.setAttribute('aria-hidden', 'true');
				document.body.style.overflow = '';

				if (DR_ORBIT_STATE.triggerEl && DR_ORBIT_STATE.triggerEl.setAttribute) {
					DR_ORBIT_STATE.triggerEl.setAttribute('aria-expanded', 'false');
				}
				if (!skipFocusRestore && DR_ORBIT_STATE.triggerEl && typeof DR_ORBIT_STATE.triggerEl.focus === 'function') {
					DR_ORBIT_STATE.triggerEl.focus();
				}
				clearTimeout(DR_ORBIT_STATE.closeTimer);
				DR_ORBIT_STATE.closeTimer = setTimeout(function () {
					if (!DR_ORBIT_STATE.isOpen) {
						overlay.classList.remove('is-open');
					}
				}, 260);
			};

			// Init overlay on load (backdrop click, Escape key, resize radius update)
			var orbitOverlayInit = mountOrbitOverlayToBody();
			if (orbitOverlayInit) {
				orbitOverlayInit.addEventListener('click', function (ev) {
					if (ev.target === orbitOverlayInit) {
						drCloseCirclePopup();
					}
				});
			}
			document.addEventListener('keydown', function (ev) {
				if (ev.key === 'Escape' && DR_ORBIT_STATE.isOpen) {
					drCloseCirclePopup();
				}
			});
			var orbitResizeTimer = null;
			window.addEventListener('resize', function () {
				if (!DR_ORBIT_STATE.isOpen) return;
				clearTimeout(orbitResizeTimer);
				orbitResizeTimer = setTimeout(renderOrbitNodes, 120);
			});

			$(document).ready(function () {
				mountOrbitOverlayToBody();
				renderCatalog();
				if (DR_STATE.app || DR_STATE.type || DR_STATE.brand || DR_STATE.search) {
					// คงตำแหน่งด้านบนหากผู้ใช้เปิดหน้าแรก หรือเลื่อนเมื่อกดมาจากลิงก์กรองเฉพาะทาง
				}
			});

			window.addEventListener('popstate', function () {
				var urlParams = new URLSearchParams(window.location.search);
				DR_STATE.app = (urlParams.get('app') || '').toLowerCase();
				var pType = (urlParams.get('type') || '').toLowerCase();
				DR_STATE.type = (pType === '19') ? 'shirota' : pType;
				DR_STATE.brand = (urlParams.get('brand') || '').toLowerCase();
				var q = (urlParams.get('q') || '').trim();
				$("#searchP").val(q);
				DR_STATE.search = q.toLowerCase();
				DR_STATE.offset = 0;
				renderCatalog();
			});
		})();
	</script>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (รองรับระบบจัดหมวดหมู่ 2 ชั้นแบบกะทัดรัด) --}}
@section('mobile_portrait_content')
	<style>
		.dr-mp-app-grid {
			display: grid;
			grid-template-columns: repeat(2, minmax(0, 1fr));
			gap: 8px;
		}
		.dr-mp-app-tile {
			display: flex;
			flex-direction: column;
			background: #ffffff;
			border: 1.5px solid #e7e2dc;
			border-radius: 12px;
			overflow: hidden;
			padding: 0;
			text-align: left;
			cursor: pointer;
		}
		.dr-mp-app-tile.is-active {
			border-color: #ffa45c;
			background: #fff4eb;
			box-shadow: 0 0 0 2px rgba(255, 164, 92, 0.28);
		}
		.dr-mp-app-tile img {
			width: 100%;
			height: 68px;
			object-fit: cover;
			display: block;
		}
		.dr-mp-app-tile__txt {
			padding: 7px 8px;
			display: flex;
			flex-direction: column;
			gap: 2px;
		}
		.dr-mp-app-tile__title {
			font-size: 12px;
			font-weight: 700;
			color: #0f172a;
			line-height: 1.25;
		}
		.dr-mp-app-tile__cnt {
			font-size: 10.5px;
			font-weight: 600;
			color: #c9681e;
		}
		.dr-mp-catalog-orange .dr-mp-chip.is-active {
			background: #ffa45c !important;
			border-color: #ffa45c !important;
			color: #2c1808 !important;
		}
		.dr-mp-catalog-orange .dr-mp-btn-add {
			background: #ffa45c !important;
			border-color: #ffa45c !important;
			color: #2c1808 !important;
		}
		.dr-mp-catalog-orange .dr-mp-btn-emerald {
			background: #ffa45c !important;
			border-color: #ffa45c !important;
			color: #2c1808 !important;
		}
	</style>

	<div class="dr-mp-catalog-orange" style="display: flex; flex-direction: column; gap: 12px;">
	{{-- Header + Prominent Search Card --}}
	<section class="dr-mp-navy-card" style="display: flex; flex-direction: column; gap: 10px;">
		<div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
			<span class="dr-mp-badge-emerald" style="background: rgba(255, 164, 92, 0.24); color: #ffe5cc; border-color: rgba(255, 164, 92, 0.55);">{{ __('catalog.products.mp_ready_badge') }}</span>
			<span id="drMpCatalogCount" class="dr-mp-tabular" style="font-size: 11.5px; font-weight: 600; color: #ffc28e;">{{ $totalCatalogCount }}{{ __('catalog.products.mp_count_suffix') }}</span>
		</div>
		<h1 id="drMpCatalogHeading" style="margin: 0; font-size: 18px; font-weight: 700; color: #ffffff; line-height: 1.3;">{{ __('catalog.products.question_heading') }}</h1>
		<form id="drMpCatalogSearchForm" role="search" style="display: flex; align-items: center; width: 100%; border-radius: 9999px; background: #ffffff; padding: 4px 6px 4px 12px; gap: 6px;">
			<input id="drMpCatalogSearchInput" type="search" value="{{ $initialSearchQuery }}" aria-label="{{ __('frontend.mobile_header.search_input_aria') }}" placeholder="{{ __('catalog.products.mp_search_placeholder') }}" style="flex: 1; min-width: 0; border: 0; outline: none; background: transparent; font-size: 13px; color: #191c1c; padding: 5px 0;">
			<button type="submit" aria-label="{{ __('frontend.mobile_header.search_submit_aria') }}" style="width: 32px; height: 32px; border-radius: 9999px; border: 0; background: #ffa45c; color: #2c1808; display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0; cursor: pointer;">
				<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">search</span>
			</button>
		</form>
	</section>

	{{-- Layer 1: Application Cards (2-col compact mobile grid) --}}
	<section aria-label="{{ __('catalog.products.app_section_heading') }}">
		<div style="display: flex; align-items: center; justify-content: space-between; margin: 2px 0 8px;">
			<h2 style="margin: 0; font-size: 14px; font-weight: 700; color: #0f172a; border-left: 3px solid #ffa45c; padding-left: 8px;">{{ __('catalog.products.app_section_heading') }}</h2>
			<button type="button" id="drMpAllResetTop" style="border: 0; background: transparent; color: #c9681e; font-size: 12px; font-weight: 700; cursor: pointer;">{{ __('catalog.products.featured_all') }} ({{ $totalCatalogCount }})</button>
		</div>
		<div class="dr-mp-app-grid">
			@foreach($appDefinitions as $appDef)
				@php
					$isMpPopupTrigger = !empty($appDef['is_popup_trigger']);
					$isMpTileActive = $isMpPopupTrigger ? $isInitialOtherApp : ($initialApp === $appDef['key']);
				@endphp
				@if($isMpPopupTrigger)
					<button type="button" class="dr-mp-app-tile {{ $isMpTileActive ? 'is-active' : '' }}" data-mp-app="others" data-mp-popup-trigger="true" style="border-style: dashed; border-color: #f3c49b; background: linear-gradient(135deg, #fff 0%, #fffaf5 100%);" onclick="drOpenCirclePopup(this)">
						<img src="{{ $appDef['img'] }}" alt="{{ $appDef['title'] }}" loading="lazy">
						<div class="dr-mp-app-tile__txt">
							<span class="dr-mp-app-tile__title">{{ $appDef['title'] }}</span>
							<span class="dr-mp-app-tile__cnt">{{ $otherAppsCount }} {{ $circleI18n['node_count_suffix'] ?? 'หมวด' }} • ◯</span>
						</div>
					</button>
				@else
					<button type="button" class="dr-mp-app-tile {{ $isMpTileActive ? 'is-active' : '' }}" data-mp-app="{{ $appDef['key'] }}">
						<img src="{{ $appDef['img'] }}" alt="{{ $appDef['title'] }}" loading="lazy">
						<div class="dr-mp-app-tile__txt">
							<span class="dr-mp-app-tile__title">{{ $appDef['title'] }}</span>
							<span class="dr-mp-app-tile__cnt">{{ !empty($appDef['coming_soon']) ? __('catalog.products.app_coming_soon_short') : ($appDef['count'] . ' ' . __('catalog.products.app_items_unit')) }}</span>
						</div>
					</button>
				@endif
			@endforeach
		</div>
	</section>

	{{-- Layer 2: Secondary Brand / Type Filter Chips --}}
	<div class="dr-mp-chips-row" role="group" aria-label="{{ __('catalog.products.brand_group_types') }}">
		<button type="button" data-cat="all" class="dr-mp-chip {{ ($initialType === '' && $initialApp === '') ? 'is-active' : '' }}">{{ __('catalog.products.mp_all_chip', ['count' => $totalCatalogCount]) }}</button>
		@foreach($orderedTypeGroups as $tg)
			<button type="button" data-cat="{{ $tg['key'] }}" class="dr-mp-chip {{ $initialType === $tg['key'] ? 'is-active' : '' }}">{{ $tg['label'] }}</button>
		@endforeach
	</div>

	{{-- Brand Info Cards (clean card without thick left color bar) --}}
	<section id="drMpFujimacInfoCard" @if($initialType !== 'fujimac' && $initialApp !== 'wastewater') hidden @endif class="dr-mp-card">
		<details>
			<summary style="font-size: 14px; font-weight: 700; color: #191c1c; cursor: pointer;">{{ __('catalog.products.fujimac_card_title') }}</summary>
			<div style="margin-top: 8px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: #3f493f; line-height: 1.55;">
				<p style="margin: 0;">{!! __('catalog.products.fujimac_card_p1') !!}</p>
				<p style="margin: 0;">{!! __('catalog.products.fujimac_card_p2') !!}</p>
				<div style="margin-top: 4px; padding-top: 6px; border-top: 1px dashed #ffd2ad;">
					<a href="/blog/fujimac_drd" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.fujimac_blog_link') }}</a>
				</div>
			</div>
		</details>
	</section>

	<section id="drMpToyoInfoCard" @if($initialType !== 'toyo_robotics' && $initialApp !== 'industrial') hidden @endif class="dr-mp-card">
		<details>
			<summary style="font-size: 14px; font-weight: 700; color: #191c1c; cursor: pointer;">{{ __('catalog.products.toyo_card_title') }}</summary>
			<div style="margin-top: 8px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: #3f493f; line-height: 1.55;">
				<p style="margin: 0;">{!! __('catalog.products.toyo_card_p1') !!}</p>
				<ul style="margin: 0; padding-left: 16px;">
					<li>{!! __('catalog.products.toyo_drive_1') !!}</li>
					<li>{!! __('catalog.products.toyo_drive_2') !!}</li>
					<li>{!! __('catalog.products.toyo_drive_3') !!}</li>
				</ul>
				<div style="margin-top: 4px; padding-top: 6px; border-top: 1px dashed #ffd2ad;">
					<a href="/blog/ElectricActuator" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.toyo_blog_link') }}</a>
				</div>
			</div>
		</details>
	</section>

	<section id="drMpShirotaInfoCard" @if($initialType !== 'shirota' && !in_array($initialApp, ['automotive', 'construction'], true)) hidden @endif class="dr-mp-card">
		<details>
			<summary style="font-size: 14px; font-weight: 700; color: #191c1c; cursor: pointer;">{{ __('catalog.products.shirota_card_title') }}</summary>
			<div style="margin-top: 8px; display: flex; flex-direction: column; gap: 6px; font-size: 12px; color: #3f493f; line-height: 1.55;">
				<p style="margin: 0;">{!! __('catalog.products.shirota_card_p1') !!}</p>
				<p style="margin: 0;">{!! __('catalog.products.shirota_card_p2') !!}</p>
				<div style="text-align: center; background: #fff; border: 1px solid #e7e2dc; border-radius: 8px; padding: 6px;">
					<img src="/backend/img/products/shirota_common/twin-hammer-mechanism.webp" alt="{{ __('catalog.products.shirota_twin_hammer_alt') }}" style="max-height: 120px; width: auto;" loading="lazy">
				</div>
				<div style="margin-top: 4px; padding-top: 6px; border-top: 1px dashed #ffd2ad;">
					<a href="/blog/19" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.shirota_blog_link') }}</a>
				</div>
			</div>
		</details>
	</section>

	{{-- 2-Column Mobile Product Grid --}}
	<section aria-label="{{ __('catalog.products.hero_title') }}" id="drMpCatalogGrid" class="dr-mp-grid-2">
		@foreach($normalizedProducts as $mpP)
			@php
				$pDiscountPct = (!$mpP['is_toyo'] && !$mpP['is_fujimac'] && $mpP['original_price'] > $mpP['sale_price'] && $mpP['sale_price'] > 0)
					? round((($mpP['original_price'] - $mpP['sale_price']) / $mpP['original_price']) * 100)
					: 0;
			@endphp
			<article data-cat="{{ $mpP['type_key'] }}" data-apps="{{ implode(',', $mpP['app_keys']) }}" class="dr-mp-product-card dr-mp-catalog-card">
				<a href="/product/{{ $mpP['id'] }}" style="text-decoration: none; display: flex; flex-direction: column; gap: 5px;">
					<div class="dr-mp-product-media">
						<img src="/backend/img/products/product_{{ $mpP['id'] }}/product_image_{{ $mpP['id'] }}/{{ $mpP['img'] }}" alt="{{ $mpP['name'] }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';">
						@if($pDiscountPct > 0)
							<span class="dr-mp-ship-badge" style="background: #ffa45c; color: #2c1808;">-{{ $pDiscountPct }}%</span>
						@elseif(!empty($mpP['is_ichinen']))
							<span class="dr-mp-ship-badge" style="background: #fff4eb; color: #c9681e; border: 1px solid #ffd2ad;">{{ __('catalog.products.quote_only_label') }}</span>
						@else
							<span class="dr-mp-ship-badge">{{ $mpP['is_toyo'] ? __('catalog.products.mp_thai_stock') : ($mpP['is_fujimac'] ? __('catalog.products.mp_ship_short') : ($mpP['sale_price'] > 0 ? __('catalog.products.mp_in_stock') : __('catalog.products.mp_quote_badge'))) }}</span>
						@endif
					</div>
					<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #c9681e;">
						{{ $mpP['is_fujimac'] ? 'FUJIMAC • JAPAN' : ($mpP['is_toyo'] ? 'TOYO ROBOTICS' : ($mpP['is_shirota'] ? 'SHIROTA • JAPAN' : (!empty($mpP['is_ichinen']) ? 'ICHINEN • JAPAN' : strtoupper($mpP['brand_name'] ?: $mpP['type_name'])))) }}
					</span>
					<h2 class="dr-mp-product-title">{{ $mpP['name'] }}</h2>
					@if(empty($mpP['is_ichinen']) && !$mpP['is_toyo'] && !$mpP['is_fujimac'] && $mpP['sale_price'] > 0)
						<div style="display: flex; align-items: baseline; gap: 6px;">
							@if($mpP['original_price'] > $mpP['sale_price'])
								<span class="dr-mp-tabular" style="font-size: 11px; color: #6f7a6f; text-decoration: line-through;">{{ number_format($mpP['original_price'], 0) }}</span>
							@endif
							<span class="dr-mp-tabular" style="font-size: 13px; font-weight: 700; color: #c9681e;">{{ number_format($mpP['sale_price'], 0) }} {{ __('frontend.common.thb') }}</span>
						</div>
					@else
						<p class="dr-mp-product-spec dr-mp-tabular">{{ $mpP['spec'] }}</p>
					@endif
				</a>
				<div class="dr-mp-card-actions">
					@if(!empty($mpP['is_ichinen']))
						<a href="/request-quote?product_id={{ $mpP['id'] }}" class="dr-mp-btn-add" style="text-align:center;text-decoration:none;display:inline-flex;align-items:center;justify-content:center;">{{ __('catalog.products.quote_only_label') }}</a>
						<a href="/product/{{ $mpP['id'] }}" class="dr-mp-btn-quote-sm">{{ __('catalog.products.mp_details_short') }}</a>
					@else
						<button type="button" class="dr-mp-btn-add" onclick="drMpAddToCart({{ $mpP['id'] }}, {{ json_encode($mpP['name']) }}, 1, this)">{{ __('catalog.products.js_add_cart_short') }}</button>
						<a href="{{ ($mpP['is_toyo'] || $mpP['is_fujimac'] || $mpP['sale_price'] <= 0) ? '/product/' . $mpP['id'] : '/request-quote?product_id=' . $mpP['id'] }}" class="dr-mp-btn-quote-sm">{{ ($mpP['is_toyo'] || $mpP['is_fujimac'] || $mpP['sale_price'] <= 0) ? __('catalog.products.mp_details_short') : __('catalog.products.mp_quote_badge') }}</a>
					@endif
				</div>
			</article>
		@endforeach
	</section>

	<div id="drMpCatalogEmpty" hidden class="dr-mp-card" style="text-align: center; padding: 24px;">
		<p id="drMpEmptyTitle" style="margin: 0 0 8px; font-size: 14px; font-weight: 700; color: #0f172a;">{{ __('catalog.products.mp_empty') }}</p>
		<p id="drMpEmptyDesc" style="margin: 0 0 12px; font-size: 12px; color: #475569;"></p>
		<button type="button" id="drMpCatalogResetBtn" class="dr-mp-btn-emerald">{{ __('catalog.products.mp_reset') }}</button>
	</div>
	</div>

	<script>
		(function () {
			var mpI18n = @json(__('catalog.products'));
			var appTiles = document.querySelectorAll('[data-mp-app]');
			var chips = document.querySelectorAll('.dr-mp-chips-row .dr-mp-chip');
			var cards = document.querySelectorAll('.dr-mp-catalog-card');
			var searchInput = document.getElementById('drMpCatalogSearchInput');
			var searchForm = document.getElementById('drMpCatalogSearchForm');
			var countEl = document.getElementById('drMpCatalogCount');
			var fujiCard = document.getElementById('drMpFujimacInfoCard');
			var toyoCard = document.getElementById('drMpToyoInfoCard');
			var shirotaCard = document.getElementById('drMpShirotaInfoCard');
			var emptyEl = document.getElementById('drMpCatalogEmpty');
			var emptyTitle = document.getElementById('drMpEmptyTitle');
			var emptyDesc = document.getElementById('drMpEmptyDesc');
			var resetBtn = document.getElementById('drMpCatalogResetBtn');
			var resetTopBtn = document.getElementById('drMpAllResetTop');

			var activeApp = @json($initialApp);
			var activeCat = @json($initialType ?: 'all');

			function applyFilter() {
				var q = (searchInput ? searchInput.value : '').trim().toLowerCase();
				var visible = 0;
				cards.forEach(function (card) {
					var cat = card.getAttribute('data-cat') || '';
					var apps = (card.getAttribute('data-apps') || '').split(',').filter(Boolean);
					var txt = (card.textContent || '').toLowerCase();
					var appOk = !activeApp || apps.indexOf(activeApp) !== -1;
					var catOk = activeCat === 'all' || cat === activeCat;
					var qOk = !q || txt.indexOf(q) !== -1;
					var show = appOk && catOk && qOk;
					card.hidden = !show;
					if (show) visible++;
				});
				if (fujiCard) fujiCard.hidden = !(activeCat === 'fujimac' || activeApp === 'wastewater');
				if (toyoCard) toyoCard.hidden = !(activeCat === 'toyo_robotics' || (activeApp === 'industrial' && activeCat === 'all'));
				if (shirotaCard) shirotaCard.hidden = !(activeCat === 'shirota' || ((activeApp === 'automotive' || activeApp === 'construction') && activeCat === 'all'));
				if (countEl) countEl.textContent = visible + mpI18n.mp_count_suffix;
				if (emptyEl) {
					emptyEl.hidden = visible > 0;
					if (activeApp === 'home' && !q) {
						emptyTitle.textContent = mpI18n.empty_home_title;
						emptyDesc.textContent = mpI18n.empty_home_desc;
					} else if (activeApp === 'chemicals' && !q) {
						emptyTitle.textContent = mpI18n.empty_chemicals_title;
						emptyDesc.textContent = mpI18n.empty_chemicals_desc;
					} else {
						emptyTitle.textContent = mpI18n.mp_empty;
						emptyDesc.textContent = mpI18n.empty_search_desc;
					}
				}
				var mpOtherKeys = @json($otherAppKeys);
				var mpOtherSelected = mpOtherKeys.indexOf(activeApp) !== -1;
				appTiles.forEach(function (t) {
					var mk = t.getAttribute('data-mp-app');
					t.classList.toggle('is-active', mk === 'others' ? mpOtherSelected : (mk === activeApp));
				});
				chips.forEach(function (c) { c.classList.toggle('is-active', c.getAttribute('data-cat') === activeCat && (!activeApp || activeCat !== 'all')); });
			}

			appTiles.forEach(function (tile) {
				if (tile.getAttribute('data-mp-popup-trigger') === 'true') return;
				tile.addEventListener('click', function () {
					var k = tile.getAttribute('data-mp-app') || '';
					activeApp = (activeApp === k) ? '' : k;
					activeCat = 'all';
					applyFilter();
				});
			});

			window.drMpSyncApp = function (appKey) {
				activeApp = appKey || '';
				activeCat = 'all';
				applyFilter();
			};
			window.drMpSelectApp = function (appKey) {
				activeApp = appKey || '';
				activeCat = 'all';
				applyFilter();
				var target = document.getElementById('drMpCatalogGrid') || document.getElementById('drMpCatalogEmpty');
				if (target) {
					var y = target.getBoundingClientRect().top + window.pageYOffset - 80;
					window.scrollTo({ top: Math.max(0, y), behavior: 'smooth' });
				}
			};

			chips.forEach(function (chip) {
				chip.addEventListener('click', function () {
					activeCat = chip.getAttribute('data-cat') || 'all';
					if (activeCat !== 'all') activeApp = '';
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
			function resetAll() {
				activeApp = '';
				activeCat = 'all';
				if (searchInput) searchInput.value = '';
				applyFilter();
			}
			if (resetBtn) resetBtn.addEventListener('click', resetAll);
			if (resetTopBtn) resetTopBtn.addEventListener('click', resetAll);

			applyFilter();
		})();
	</script>
@endsection
