{{-- หน้ารายละเอียดสินค้า (Product Detail) — สร้าง SEO Meta & JSON-LD (Product/Breadcrumb/FAQ) แสดงแกลเลอรีรูป ปุ่มเพิ่มลงตะกร้า/ขอใบเสนอราคา ดาวน์โหลดสเปก PDF และแท็บข้อมูลเฉพาะรุ่น TOYO Robotics --}}
@php
    $reqId = (int) (request()->route('id') ?? ($product->id ?? 40));
    $thIntro = '<p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul>';
    $enIntro = '<p>Production with high quality materials , Made in JAPAN</p><ul><li>The system stops working automatically in the event of a short circuit to prevent damage to the machine</li><li>Made from aluminum able to dissipate heat well the temperature of the unit increases by only 30°C, resulting in a long service life</li><li>With advances in engineering design makes it more energy efficient</li><li>Quiet sound while loading at sound level 43db</li><li>Durable in all weather conditions</li><li>Light weight, compact size and easy to use</li></ul>';
    // [cat_id, name, model, img, about, volt, flow, press, pipe_label, pipe, weight, watt, db, is_en]
    $fujimacMap = [
        40 => [90, 'FujiMAC 40RⅡ', 'MAC40RII', 'fujimac_40r2_thumb.png', 'เครื่องเติมอากาศ ปั๊มลมระบบไดอะแฟรม FujiMAC 40RⅡ คุณภาพสูง ผลิตในประเทศญี่ปุ่น มาตรฐานสากล ประหยัดพลังงาน ทนทาน ระดับเสียงต่ำเป็นพิเศษ', '230~240V (50Hz)', '40 L/min', '12 kPa', 'ขนาดท่อขาออก', '13 mm (external dia. 18 mm)', '5.0 kg', '27 W', '32 dB', false],
        41 => [91, 'FujiMAC 60RⅡ', 'MAC60RII', 'MAC60RII.png', 'เครื่องเติมอากาศ MAC60RII Production with high quality materials, Made in JAPAN อัตราลม 60L/min แรงดัน 15 Kpa กำลังไฟฟ้า 35 W ระดับเสียง 35 db', '220-240 Volt', '60L/min', '15 Kpa', 'ขนาดท่อขาออก', '13mm (ภายนอก18mm)', '5.0 Kg', '35 W', '35 db', true],
        42 => [92, 'FujiMAC 80RⅡ', 'MAC80RII', 'MAC80RII.png', 'เครื่องเติมอากาศ MAC80RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 80L/min แรงดัน 15 Kpa กำลังไฟฟ้า 49 W ระดับเสียง 36 db', '220-240 Volt', '80L/min', '15 Kpa', 'ขนาดท่อขาออก', '13mm (ภายนอก18mm)', '5.0 Kg', '49 W', '36 db', false],
        43 => [93, 'FujiMAC 100RⅡ', 'MAC100RII', 'MAC100RII.png', 'เครื่องเติมอากาศ MAC100RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 100L/min แรงดัน 18 Kpa กำลังไฟฟ้า 68 W ระดับเสียง 39 db', '220-240 Volt', '100L/min', '18 Kpa', 'ขนาดท่อขาออก', '13mm (ภายนอก18mm)', '5.0 Kg', '68 W', '39 db', false],
        44 => [94, 'FujiMAC 120RⅡ', 'MAC120RII', 'MAC120RII.png', 'เครื่องเติมอากาศ MAC120RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 120L/min แรงดัน 18 Kpa กำลังไฟฟ้า 86 W ระดับเสียง 39 db', '220-240 Volt', '120L/min', '18 Kpa', 'ขนาดท่อขาออก', '20mm (ภายนอก26mm)', '9.0 Kg', '86 W', '39 db', false],
        45 => [95, 'FujiMAC 150RⅡ', 'MAC150RII', 'MAC150RII.png', 'เครื่องเติมอากาศ MAC150RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 150L/min แรงดัน 20 kPa กำลังไฟฟ้า 100 W ระดับเสียง 41 db', '220-240 V', '150L/min', '20 kPa', 'ขนาดท่อออก', '20mm (ภายใน 26mm)', '9.0 Kg', '100 W', '41 db', false],
        46 => [96, 'FujiMAC 200RⅡ', 'MAC200RII', 'MAC200RII.png', 'เครื่องเติมอากาศ MAC200RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 200L/min แรงดัน 20 kPa กำลังไฟฟ้า 140 W ระดับเสียง 43 db', '220-240 V', '200L/min', '20 kPa', 'ขนาดท่อออก', '20mm (ภายใน 26mm)', '9.0 Kg', '140 W', '43 db', false],
        47 => [97, 'FujiMAC 250RⅡ', 'MAC250RII', 'MAC250RII.png', 'เครื่องเติมอากาศ MAC250RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 250L/min แรงดัน 20 kPa กำลังไฟฟ้า 186 W ระดับเสียง 48 db', '220-240 V', '250L/min', '20 kPa', 'ขนาดท่อออก', '20mm (external dia. 26mm)', '9.0 Kg', '186 W', '48 db', false],
        48 => [98, 'FujiMAC 300RⅡ', 'MAC300RII', 'MAC300RII.png', 'เครื่องเติมอากาศ MAC300RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 300L/min แรงดัน 20 kPa กำลังไฟฟ้า 250 W ระดับเสียง 50 db', '220-240 V', '300L/min', '20 kPa', 'ขนาดท่อออก', '20mm (external dia. 26mm)', '9.0 Kg', '250 W', '50 db', false],
    ];

    // [cat_id, name, model, img, about, catalog_url]
    $toyoMap = [
        49 => [99, 'GTH Series Ball Screw Actuator', 'GTH Series', 'GTH8@2x.webp', 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก', '/assets/catalogs/GTH_Series_TOYO.pdf'],
        50 => [100, 'ETH Series Ball Screw Actuator', 'ETH Series', 'ETH.webp', 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐาน TOYO ETH Series โครงสร้างทนทาน สำหรับงานประกอบและวางตำแหน่ง', '/assets/catalogs/ETH_Series_TOYO.pdf'],
        51 => [101, 'Rod Type Actuator (Electric Piston Actuator)', 'Rod Type Actuator', 'Y-SERIES.png', 'กระบอกสูบไฟฟ้าลิเนียร์แอคชูเอเตอร์แบบแท่งลูกสูบ Rod Type Actuator ระยะชัก 50-600 มม. รับน้ำหนักสูงสุด 40 กก.', null],
        52 => [102, 'ETB Series Belt Drive Actuators', 'ETB Series', 'ETB14M@2x.webp', 'แอคชูเอเตอร์ระบบสายพานความเร็วสูง ระยะชักยาวพิเศษ TOYO ETB Series ความเร็วสูงสุด 5000 มม./วินาที', '/assets/catalogs/ETB_Series_TOYO.pdf'],
        53 => [103, 'CGTH Series Motor Integrated Actuators', 'CGTH Series', 'CGTH5@2x.webp', 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน', '/assets/catalogs/CGTH_Series_TOYO.pdf'],
        54 => [104, 'CHG2 Series Electric Gripper', 'CHG2 Series', 'CHG2@2x.webp', 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.', '/assets/catalogs/CHY2CHG2_Series_TOYO.pdf'],
    ];

    $toyoFallbackImages = [
        49 => ['GTH8@2x.webp', 'GTH.webp', 'GTH3@2x.webp', 'GTH4@2x.webp', 'GTH5@2x.webp', 'GTH12D@2x.webp'],
        50 => ['ETH.webp', 'ETH13@2x.webp', 'ETH14@2x.webp', 'ETH17@2x.webp', 'ETH22@2x.webp'],
        51 => ['Y-SERIES.png', 'Y43.png', 'Y50.png', 'Y62.png', 'Y65.png'],
        52 => ['ETB14M@2x.webp', 'ETB10@2x.webp', 'ETB17M@2x.webp', 'ETB22M@2x.webp'],
        53 => ['CGTH5@2x.webp', 'CGTH3@2x.webp', 'CGTH4@2x.webp', 'CGTH8@2x.webp'],
        54 => ['CHG2@2x.webp'],
    ];

    if (empty($product)) {
        if (isset($toyoMap[$reqId])) {
            $t = $toyoMap[$reqId];
            $product = (object) [
                'id' => $reqId,
                'name' => $t[1],
                'model_name' => $t[2],
                'product_type_id' => 18,
                'product_type_name' => 'TOYO Robotics',
                'product_category_id' => $t[0],
                'product_category_name' => $t[1],
                'product_brand_id' => 61,
                'product_brand_name' => 'TOYO Robotics',
                'original_price' => 0,
                'sale_price' => 0,
                'about' => $t[4],
                'description' => '<p>' . $t[4] . '</p>',
            ];
        } else {
            $f = $fujimacMap[$reqId] ?? $fujimacMap[40];
            $fid = isset($fujimacMap[$reqId]) ? $reqId : 40;
            $ftTbl = __('catalog.product_detail.fujimac_table');
            $desc = ($fid === 40 && !dr_is_en())
                ? '<p>เครื่องเติมอากาศ ปั๊มลมระบบไดอะแฟรม <strong>FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII)</strong> คุณภาพสูง ผลิตในประเทศญี่ปุ่น ออกแบบมาเพื่อประสิทธิภาพการทำงานที่ต่อเนื่อง ประหยัดพลังงาน ระดับเสียงต่ำ ทนทานต่อการใช้งาน เหมาะสำหรับระบบบำบัดน้ำเสีย บ่อเพาะเลี้ยงสัตว์น้ำ บ่อปลาคาร์ฟ และงานอุตสาหกรรมที่ต้องการอากาศบริสุทธิ์ต่อเนื่อง</p><ul><li>อัตราการจ่ายลม: 40 ลิตรต่อนาที (L/min)</li><li>แรงดันมาตรฐาน: 12 kPa</li><li>กำลังไฟฟ้าน้อย ประหยัดพลังงาน: 27 วัตต์ (W)</li><li>ระดับเสียงเงียบมาก: 32 dB</li></ul>'
                : '<div class="fujimac-specification"><h3>' . str_replace(':name', $f[1], $ftTbl['heading']) . '</h3>' . ((dr_is_en() || $f[13]) ? $enIntro : $thIntro) . '<h5 class="mt-3">' . $ftTbl['info_heading'] . '</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">' . $ftTbl['voltage'] . '</th><td>' . $f[5] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $ftTbl['airflow'] . '</th><td>' . $f[6] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $ftTbl['pressure'] . '</th><td>' . $f[7] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $ftTbl['pipe_out'] . '</th><td>' . $f[9] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $ftTbl['weight'] . '</th><td>' . $f[10] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $ftTbl['power'] . '</th><td>' . $f[11] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $ftTbl['noise'] . '</th><td>' . $f[12] . '</td></tr></tbody></table></div>';
            $product = (object) [
                'id' => $fid,
                'name' => $f[1],
                'model_name' => $f[2],
                'product_type_id' => 17,
                'product_type_name' => 'FujiMAC',
                'product_category_id' => $f[0],
                'product_category_name' => $f[1],
                'product_brand_id' => 60,
                'product_brand_name' => 'FujiMAC',
                'original_price' => 0,
                'sale_price' => 0,
                'about' => $f[4],
                'description' => $desc,
            ];
        }
    }

    $rawProductName = $product->name ?? '';
    $prodDisplayName = dr_t_field($product, 'name', $product->product_category_name ?? 'Product');
    $prodDisplayAbout = dr_t_field($product, 'about');
    $prodDisplayDesc = dr_t_field($product, 'description');
    $prodDisplayType = dr_t_field($product, 'product_type_name', 'Products');
    $prodDisplayCategory = dr_t_field($product, 'product_category_name', $prodDisplayName);
    $prodDisplayBrand = dr_t_field($product, 'product_brand_name', 'Duck Riders');

    $isToyo = (isset($product->id) && isset($toyoMap[$product->id])) || (isset($toyoMap[$reqId])) || (isset($product->product_type_id) && $product->product_type_id == 18) || (isset($product->product_brand_id) && $product->product_brand_id == 61) || (stripos($rawProductName, 'TOYO') !== false || stripos($rawProductName, 'GTH') !== false || stripos($rawProductName, 'ETH') !== false || stripos($rawProductName, 'ETB') !== false || stripos($rawProductName, 'CGTH') !== false || stripos($rawProductName, 'CHG2') !== false || stripos($rawProductName, 'Rod Type') !== false);
    $isFujimac = !$isToyo && ((isset($product->id) && isset($fujimacMap[$product->id])) || stripos($rawProductName, 'FujiMAC') !== false);
    $isNoPrice = $isToyo || $isFujimac || !isset($product->sale_price) || $product->sale_price <= 0;

    $toyoCatalogUrl = null;
    if ($isToyo) {
        $tId = $product->id ?? $reqId;
        if (empty($images) || count($images) == 0) {
            $fImgs = $toyoFallbackImages[$tId] ?? ['GTH8@2x.webp'];
            $images = array_map(function($n) { return (object) ['name' => $n]; }, $fImgs);
        }
        $toyoCatalogUrl = $toyoMap[$tId][5] ?? null;
    }

    if ($isFujimac) {
        $f = $fujimacMap[$product->id] ?? $fujimacMap[40];
        if (empty($images) || count($images) == 0) {
            $images = $product->id == 40
                ? [(object) ['name' => 'fujimac_40r2_thumb.png'], (object) ['name' => 'fujimac_40r2_main.png']]
                : [(object) ['name' => $f[3]]];
        }
        if (empty($specs) || count($specs) == 0) {
            $fujimacSpecFallback = [
                40 => ['fujimac_40r2_spec1.png'],
                41 => ['Spec_FujiMAC 60R II.png'],
                42 => ['Spec_FujiMAC 80R II.png'],
                43 => ['Spec_FujiMAC 100R II.png'],
                44 => ['Spec_FujiMAC 120R II.png'],
                45 => ['Spec_FujiMAC 150R II.png.png'],
                46 => ['Spec_FujiMAC 200R II.png.png'],
                47 => ['Spec_FujiMAC 250R II.png.png'],
                48 => ['Spec_FujiMAC 300R II.png'],
            ];
            if (isset($fujimacSpecFallback[$product->id])) {
                $specs = array_map(function($n) { return (object) ['name' => $n]; }, $fujimacSpecFallback[$product->id]);
            } else {
                $specs = [];
            }
        }
    }

    // Deduplicate images and specs by unique filename to prevent duplicate thumbnails
    if (isset($images) && count($images) > 0) {
        $images = collect($images)->unique('name')->values();
    }
    if (isset($specs) && count($specs) > 0) {
        $specs = collect($specs)->unique('name')->values();
    }

    $modelName = $product->model_name ?? ($fujimacMap[$product->id][2] ?? 'MAC40RII');

    $fujimacPdfMap = [
        40 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_40R2.pdf',
        41 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_60R2.pdf',
        42 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_80R2.pdf',
        43 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_100R2.pdf',
        44 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_120R2.pdf',
        45 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_150R2.pdf',
        46 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_200R2.pdf',
        47 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_250R2.pdf',
        48 => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_300R2.pdf',
    ];
    $fujimacPdfByModel = [
        'MAC40RII'  => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_40R2.pdf',
        'MAC60RII'  => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_60R2.pdf',
        'MAC80RII'  => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_80R2.pdf',
        'MAC100RII' => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_100R2.pdf',
        'MAC120RII' => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_120R2.pdf',
        'MAC150RII' => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_150R2.pdf',
        'MAC200RII' => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_200R2.pdf',
        'MAC250RII' => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_250R2.pdf',
        'MAC300RII' => 'https://fujimacjapan.com/pdf/230-240V/230-240V_FujiMAC_300R2.pdf',
    ];
    $fujimacPdfUrl = $fujimacPdfMap[$product->id] ?? ($fujimacPdfByModel[$modelName] ?? null);
    $seoTitle = $isToyo
        ? ($prodDisplayName . ' | TOYO Robotics | Duck Riders')
        : ($isFujimac
            ? (dr_is_en()
                ? ($prodDisplayName . ' Japanese Diaphragm Air Pump | Duck Riders')
                : ($product->id == 40 ? 'FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII) ปั๊มลมไดอะแฟรม เครื่องเติมอากาศญี่ปุ่น | Duck Riders' : ($prodDisplayName . ' ปั๊มลมไดอะแฟรม เครื่องเติมอากาศญี่ปุ่น | Duck Riders')))
            : ($prodDisplayName . ' - ' . $prodDisplayBrand . ' | Duck Riders'));

    $seoDescription = $isFujimac
        ? (dr_is_en()
            ? ('Genuine Japanese ' . $prodDisplayName . ' diaphragm air pump & aerator. ' . $prodDisplayAbout . ' In stock, ships in 1–2 business days from Duck Riders.')
            : ($product->id == 40 ? 'จำหน่ายปั๊มลมระบบไดอะแฟรม FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII) เครื่องเติมอากาศคุณภาพสูง ผลิตในญี่ปุ่น จ่ายลม 40 L/min แรงดัน 12 kPa เสียงเงียบเพียง 32 dB ประหยัดไฟ 27W เหมาะสำหรับบ่อปลาคาร์ฟและบำบัดน้ำเสีย จัดส่งใน 1-2 วัน' : ('จำหน่ายปั๊มลมระบบไดอะแฟรม ' . $prodDisplayName . ' ' . $prodDisplayAbout . ' จัดส่งใน 1-2 วัน')))
        : mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($prodDisplayAbout ?: $prodDisplayDesc ?: $prodDisplayName))), 0, 160);

    $seoKeywords = $isFujimac
        ? ($prodDisplayName . ', ' . $modelName . ', FujiMAC, Diaphragm Air Pump, Koi Pond Aerator, Duck Riders')
        : ($prodDisplayName . ', ' . $prodDisplayBrand . ', ' . $prodDisplayCategory . ', Duck Riders');

    $canonicalUrl = 'https://www.duckriders.co.th/product/' . ($product->id ?? 40);
    $typeFilterUrl = $isToyo
        ? '/products?type=toyo_robotics'
        : ($isFujimac
            ? '/products?type=fujimac'
            : (!empty($product->product_type_id) ? '/products?type=' . $product->product_type_id : '/products'));
    $primaryImgUrl = (isset($images) && count($images) > 0)
        ? 'https://www.duckriders.co.th/backend/img/products/product_' . $product->id . '/product_image_' . $product->id . '/' . $images[0]->name
        : 'https://www.duckriders.co.th/backend/img/products/product_40/product_image_40/fujimac_40r2_thumb.png';
@endphp
{{-- ตั้งค่า SEO Meta Tags และ JSON-LD Schema (Product, Breadcrumb, FAQ) --}}
@extends('frontend.layouts.default')
@section('title', $seoTitle)
@section('meta_description', $seoDescription)
@section('meta_keywords', $seoKeywords)
@section('canonical')
    <link rel="canonical" href="{{ $canonicalUrl }}" />
    <meta property="og:title" content="{{ $seoTitle }}" />
    <meta property="og:description" content="{{ $seoDescription }}" />
    <meta property="og:url" content="{{ $canonicalUrl }}" />
    <meta property="og:image" content="{{ $primaryImgUrl }}" />
    <meta property="og:type" content="product" />
    <meta property="og:site_name" content="Duck Riders Development Co., Ltd." />
@endsection
@section('schema')
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "{{ $isToyo ? ($prodDisplayName . ' | TOYO Robotics') : ($isFujimac ? ($prodDisplayName . ' Diaphragm Air Pump') : $prodDisplayName) }}",
      @if($isToyo)
          "alternateName": ["{{ $prodDisplayName }}", "TOYO {{ $modelName }}", "TOYO Robotics {{ $prodDisplayName }}"],
          "sku": "TOYO-{{ $product->id ?? $modelName }}",
          "mpn": "{{ $modelName }}",
      @elseif($isFujimac)
          "alternateName": ["{{ $prodDisplayName }}", "FujiMAC {{ $modelName }}", "ปั๊มลม {{ $prodDisplayName }}", "เครื่องเติมอากาศ {{ $modelName }}"],
          "sku": "FUJIMAC-{{ $modelName }}",
          "mpn": "{{ $modelName }}",
      @else
          "sku": "DR-PROD-{{ $product->id ?? '' }}",
          @if(!empty($modelName))
          "mpn": "{{ $modelName }}",
          @endif
      @endif
      "category": "{{ $isToyo ? 'Linear Actuator / Robotics' : ($prodDisplayCategory ?? 'Industrial Equipment') }}",
      "image": [
        "{{ $primaryImgUrl }}"
      ],
      "description": "{{ $seoDescription }}",
      "brand": {
        "@type": "Brand",
        "name": "{{ $isToyo ? 'TOYO Robotics' : ($prodDisplayBrand ?: 'FujiMAC') }}"
      },
      "offers": {
        "@type": "Offer",
        "url": "{{ $canonicalUrl }}",
        "priceCurrency": "THB",
        "price": "{{ $isNoPrice ? '0' : ($product->sale_price ?? '0') }}",
        "priceValidUntil": "2027-12-31",
        "itemCondition": "https://schema.org/NewCondition",
        "availability": "https://schema.org/InStock",
        "seller": {
          "@type": "Organization",
          "name": "Duck Riders Development Co., Ltd."
        }
      }
    }
    </script>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "BreadcrumbList",
      "itemListElement": [
        {
          "@type": "ListItem",
          "position": 1,
          "name": "{{ __('frontend.nav.home') }}",
          "item": "https://www.duckriders.co.th/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "{{ $prodDisplayType }}",
          "item": "{{ 'https://www.duckriders.co.th' . $typeFilterUrl }}"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "{{ $prodDisplayName }}",
          "item": "{{ $canonicalUrl }}"
        }
      ]
    }
    </script>
    @php
        $pid = (int)($product->id ?? $reqId ?? 0);
        if (dr_is_en()) {
            $productFaqsMap = [
                40 => [
                    [
                        'q' => 'What pond or wastewater tank size is FujiMAC 40RⅡ (40R2) suited for?',
                        'a' => 'FujiMAC 40RⅡ delivers 40 L/min airflow at 12 kPa rated pressure, ideal for small-to-medium koi ponds (approx. 2–5 tons) and residential/light commercial aerobic wastewater treatment tanks.'
                    ],
                    [
                        'q' => 'How much power does FujiMAC 40RⅡ consume and how quiet is it?',
                        'a' => 'It draws just 27 W—typically 20–30% more energy-efficient than piston pumps—and operates at only 32 dB, quiet enough for installation near outdoor living spaces.'
                    ],
                    [
                        'q' => 'Can it run 24/7 continuously, and are spare diaphragms available?',
                        'a' => 'Yes. Its die-cast aluminum body dissipates heat efficiently for 24/7 continuous operation. Duck Riders stocks genuine replacement diaphragms, air valves, and air filters.'
                    ],
                    [
                        'q' => 'What models should I choose if I need higher airflow above 40 L/min?',
                        'a' => 'Consider FujiMAC 60RⅡ (60 L/min), 80RⅡ (80 L/min), or 100RⅡ–300RⅡ depending on water depth and diffuser count. Contact DRD engineers for free sizing support.'
                    ],
                ],
                49 => [
                    [
                        'q' => 'How accurate is the TOYO GTH Series ball-screw actuator?',
                        'a' => 'TOYO GTH Series delivers high repeatability of ±0.005 mm, ideal for precision assembly, inspection, and heavy-duty automated machinery.'
                    ],
                    [
                        'q' => 'How does GTH Series differ from ETH Series?',
                        'a' => 'GTH Series features an integrated aluminum rigid body engineered for heavier loads, higher moment rigidity, and ±0.005 mm repeatability, whereas ETH Series offers cost-effective ±0.01 mm precision for standard transfer and Pick & Place tasks.'
                    ],
                    [
                        'q' => 'Which servo motors are compatible with TOYO GTH Series?',
                        'a' => 'Supports standard industrial servo/stepping motors including Mitsubishi, Yaskawa, Panasonic, Delta, and Omron. Specify your motor model when requesting a quote so DRD can prepare the matching mounting flange.'
                    ],
                ],
                50 => [
                    [
                        'q' => 'What applications is the TOYO ETH Series best suited for?',
                        'a' => 'ETH Series is a popular standard ball-screw actuator ideal for Pick & Place, part transfer, assembly, and multi-point positioning requiring durable industrial reliability.'
                    ],
                    [
                        'q' => 'How do I select stroke length and ball-screw lead for ETH Series?',
                        'a' => 'Selection depends on payload mass, motor RPM, and required cycle time: wider leads provide higher linear speed while finer leads deliver higher thrust. DRD engineers provide free sizing calculations.'
                    ],
                    [
                        'q' => 'Are PDF catalogs and CAD files available?',
                        'a' => 'Yes—download the ETH Series PDF catalog directly on this page, or request 2D/3D CAD files from our engineering team via Request Quote.'
                    ],
                ],
                51 => [
                    [
                        'q' => 'Can TOYO Rod Type Actuators directly replace pneumatic cylinders?',
                        'a' => 'Yes. Rod Type electric cylinders match standard pneumatic form factors while offering multi-point positioning, programmable speed/force control, and zero compressed-air consumption.'
                    ],
                    [
                        'q' => 'What stroke lengths and payload capacities are supported?',
                        'a' => 'Available strokes range from 50 mm to 600 mm with pushing/payload capacity up to 40 kg for pressing, pushing, sorting, and feeding automation.'
                    ],
                    [
                        'q' => 'What controllers or PLCs work with Rod Type Actuators?',
                        'a' => 'Compatible with TOYO controllers or standard Servo/Stepping drives connected to PLCs via Pulse/Dir, I/O, or Fieldbus protocols (Modbus, CC-Link, EtherCAT).'
                    ],
                ],
            ];
        } else {
            $productFaqsMap = [
                40 => [
                    [
                        'q' => 'FujiMAC 40RⅡ (40R2) เหมาะกับบ่อปลาหรือถังบำบัดน้ำเสียขนาดไหน?',
                        'a' => 'FujiMAC 40RⅡ มีอัตราการจ่ายลม 40 ลิตร/นาที (L/min) ที่แรงดันมาตรฐาน 12 kPa เหมาะสำหรับบ่อปลาคาร์ฟขนาดเล็ก-กลาง (ประมาณ 2–5 ตัน) หรือถังบำบัดน้ำเสียขนาดเล็กในบ้านพักอาศัยและอาคารขนาดเล็ก'
                    ],
                    [
                        'q' => 'FujiMAC 40RⅡ กินไฟกี่วัตต์ และเสียงดังแค่ไหน?',
                        'a' => 'ใช้กำลังไฟฟ้าเพียง 27 วัตต์ (W) ประหยัดไฟกว่าปั๊มลมลูกสูบทั่วไป 20–30% และมีระดับเสียงเพียง 32 dB จึงเงียบมาก สามารถวางใกล้พื้นที่พักอาศัยหรือบ่อปลาในบ้านได้โดยไม่รบกวน'
                    ],
                    [
                        'q' => 'สามารถเดินเครื่องต่อเนื่อง 24 ชั่วโมงได้หรือไม่ และมีอะไหล่ไดอะแฟรมไหม?',
                        'a' => 'ตัวเครื่องผลิตจากอะลูมิเนียมระบายความร้อนได้ดี รองรับการทำงานต่อเนื่อง 24 ชั่วโมง และ DRD มีอะไหล่แท้ (เช่น แผ่นไดอะแฟรม วาล์วลม แผ่นกรองอากาศ) พร้อมบริการตรวจเช็กและซ่อมบำรุงครบวงจร'
                    ],
                    [
                        'q' => 'หากต้องการรุ่นที่แรงลมสูงกว่า 40 L/min ควรเลือกรุ่นใด?',
                        'a' => 'สามารถขยับไปใช้ FujiMAC 60RⅡ (60 L/min), FujiMAC 80RⅡ (80 L/min) หรือรุ่น 100RⅡ–300RⅡ ตามความลึกน้ำและจำนวนหัวจ่ายอากาศ สามารถปรึกษาทีมวิศวกร DRD เพื่อคำนวณขนาดให้ฟรี'
                    ],
                ],
                49 => [
                    [
                        'q' => 'TOYO GTH Series มีความแม่นยำในการเคลื่อนที่เท่าไร?',
                        'a' => 'TOYO GTH Series ใช้ระบบขับเคลื่อน Ball Screw ความแม่นยำสูง ให้ค่าความแม่นยำซ้ำ (Repeatability) สูงถึง ±0.005 มม. เหมาะกับงานประกอบความละเอียดสูงและงานอุตสาหกรรมหนัก'
                    ],
                    [
                        'q' => 'GTH Series ต่างจาก ETH Series อย่างไร?',
                        'a' => 'GTH Series มีโครงสร้างอะลูมิเนียมแบบบูรณาการที่แข็งแกร่งกว่า รองรับโหลดหนัก แรงโมเมนต์สูง และความแม่นยำ ±0.005 มม. ส่วน ETH Series เป็นรุ่นมาตรฐานที่คุ้มค่าสำหรับงาน Pick & Place หรืองานลำเลียงทั่วไป (±0.01 มม.)'
                    ],
                    [
                        'q' => 'TOYO GTH Series รองรับ Servo Motor ยี่ห้อใดบ้าง?',
                        'a' => 'รองรับการติดตั้ง Servo Motor และ Stepping Motor มาตรฐานอุตสาหกรรมหลายแบรนด์ เช่น Mitsubishi, Yaskawa, Panasonic, Delta และ Omron โดยสามารถระบุรุ่นมอเตอร์ตอนขอใบเสนอราคาเพื่อให้ DRD จัดเตรียมหน้าแปลน (Flange) ให้ตรงรุ่น'
                    ],
                ],
                50 => [
                    [
                        'q' => 'TOYO ETH Series เหมาะกับงานลักษณะใด?',
                        'a' => 'ETH Series เป็น Ball Screw Actuator รุ่นมาตรฐานยอดนิยม เหมาะกับงานประกอบชิ้นส่วน งานวางตำแหน่ง (Positioning) งานย้ายชิ้นงาน Pick & Place และเครื่องจักรอัตโนมัติที่ต้องการความทนทานในงบประมาณที่คุ้มค่า'
                    ],
                    [
                        'q' => 'จะเลือกระยะชัก (Stroke) และ Lead ของ Ball Screw รุ่น ETH อย่างไร?',
                        'a' => 'ขึ้นอยู่กับน้ำหนักชิ้นงาน (Payload) ความเร็วรอบมอเตอร์ และ Cycle Time ที่ต้องการ หากต้องการความเร็วสูงให้เลือก Lead กว้าง แต่หากต้องการแรงดันสูงหรือความละเอียดมากให้เลือก Lead แคบ ทีมวิศวกร DRD ช่วยคำนวณ Sizing ให้ได้ฟรี'
                    ],
                    [
                        'q' => 'มีเอกสาร Catalog และไฟล์ CAD สำหรับออกแบบเครื่องจักรหรือไม่?',
                        'a' => 'มีครับ สามารถดาวน์โหลด Catalog PDF ของ ETH Series ได้จากหน้าสินค้านี้ หรือแจ้งขอไฟล์ 2D/3D CAD จากทีมวิศวกร DRD ผ่านหน้าขอใบเสนอราคา'
                    ],
                ],
                51 => [
                    [
                        'q' => 'TOYO Rod Type Actuator ใช้แทนกระบอกลม (Pneumatic Cylinder) ได้เลยหรือไม่?',
                        'a' => 'ได้ครับ Rod Type Actuator ออกแบบมาให้มีรูปทรงคล้ายกระบอกสูบไฟฟ้า ใช้แทนกระบอกลมเดิมได้ทันที แต่เหนือกว่าตรงที่ควบคุมตำแหน่งหยุดได้หลายจุด ปรับความเร็วและแรงกดได้แม่นยำ และไม่ต้องใช้ปั๊มลม'
                    ],
                    [
                        'q' => 'Rod Type Actuator รองรับระยะชักและน้ำหนักสูงสุดเท่าไร?',
                        'a' => 'รองรับระยะชัก (Stroke) ตั้งแต่ 50 ถึง 600 มม. และรับน้ำหนัก/แรงดันสูงสุดถึง 40 กิโลกรัม เหมาะกับงานดัน งานกดอัด งานคัดแยก และงานป้อนชิ้นงาน'
                    ],
                    [
                        'q' => 'ต้องใช้อุปกรณ์ควบคุมอะไรร่วมกับ Rod Type Actuator?',
                        'a' => 'สามารถใช้งานร่วมกับคอนโทรลเลอร์ของ TOYO หรือ Servo/Stepping Drive ที่เชื่อมต่อกับ PLC ผ่านสัญญาณ Pulse, I/O หรือ Fieldbus (เช่น Modbus, CC-Link, EtherCAT) ได้อย่างสะดวก'
                    ],
                ],
            ];
        }
        $productFaqs = $productFaqsMap[$pid] ?? [];
    @endphp
    @if(!empty($productFaqs))
        @php
            $faqSchema = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => array_map(function ($item) {
                    return [
                        '@type' => 'Question',
                        'name' => $item['q'],
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => $item['a'],
                        ],
                    ];
                }, $productFaqs),
            ];
        @endphp
        <script type="application/ld+json">{!! json_encode($faqSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
    @endif
@endsection

@section('content')
    <style>
        .product-image-thumbs {
            -ms-flex-align: stretch;
            align-items: stretch;
            display: -ms-flexbox;
            display: flex;
            margin-top: 2rem;
        }

        .product-image-thumb {
            box-shadow: 0 1px 2px rgba(0, 0, 0, .075);
            border-radius: 0.25rem;
            background-color: #fff;
            border: 1px solid #dee2e6;
            display: -ms-flexbox;
            display: flex;
            margin-right: 1rem;
            max-width: 7rem;
            padding: 0.5rem;
        }

        .custom-toyo-nav .nav-link {
            font-weight: 600;
            color: #495057;
            padding: 0.8rem 1.2rem;
            border-radius: 6px 6px 0 0;
            transition: all 0.2s ease;
        }
        .custom-toyo-nav .nav-link.active {
            color: #ff7a18 !important;
            background-color: #fff !important;
            border-color: #dee2e6 #dee2e6 #fff !important;
            border-top: 3px solid #ff7a18 !important;
        }
        .custom-rod-pills .nav-link {
            border-radius: 20px;
            margin: 4px;
            padding: 6px 16px;
            font-size: 0.9rem;
            background-color: #f1f3f5;
            color: #495057;
        }
        .custom-rod-pills .nav-link.active {
            background-color: #ff7a18 !important;
            color: #fff !important;
        }
        .product-details button.btn-add-quote-cart {
            background-color: #1e293b !important;
            border: 1px solid #1e293b !important;
            color: #ffffff !important;
            height: auto !important;
            padding: 1rem 1.5rem !important;
            border-radius: 4px !important;
            font-size: 1.02em !important;
            font-weight: 600 !important;
            line-height: 1.5 !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 10px rgba(30, 41, 59, 0.2);
            transition: background-color 0.2s ease, transform 0.1s ease;
        }
        .product-details button.btn-add-quote-cart:hover,
        .product-details button.btn-add-quote-cart:focus {
            background-color: #0f172a !important;
            border-color: #0f172a !important;
            color: #ffffff !important;
        }
        .product-details button.btn-add-quote-cart i {
            color: #ffffff !important;
        }
    </style>
    {{-- ส่วน Hero Banner และ Breadcrumb --}}
    <div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <p class="breadcrumbs"><span class="mr-2"><a href="/">{{ __('frontend.nav.home') }}</a></span> <span class="mr-2"><a
                                href="{{ $typeFilterUrl }}">{{ $isFujimac ? 'FujiMAC' : ($isToyo ? 'TOYO Robotics' : ($prodDisplayType ?: __('catalog.products.breadcrumb_current'))) }}</a></span> <span>{{ $prodDisplayName }}</span></p>
                    <h1 class="mb-0 bread">{{ $prodDisplayName }}</h1>
                </div>
            </div>
        </div>
    </div>

    {{-- ส่วนแสดงรายละเอียดสินค้าหลัก: รูปภาพ ราคา ปุ่มสั่งซื้อ/ขอใบเสนอราคา และดาวน์โหลดสเปก PDF --}}
    <section class="ftco-section pt-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">{{ __('frontend.nav.home') }}</a></li>
                    <li class="breadcrumb-item"><a href="/products">{{ $prodDisplayType }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $prodDisplayCategory }}</li>
                </ol>
            </nav>


            <div class="row">
                <div class="col-lg-6 mb-5 ftco-animate">
                    <div class="col-lg-12 text-center">
                        @if(isset($images) && count($images) > 0)
                            <img id="main_product_img" data-toggle="modal" data-target="#image_model_1"
                                onclick="setModel(this.src)" class="img-fluid"
                                src="/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $images[0]->name }}"
                                style="max-height: 400px; cursor: pointer; object-fit: contain;" class="img-fluid product-image"
                                alt="{{ $isFujimac ? ($product->name . ' ปั๊มลมไดอะแฟรม เครื่องเติมอากาศ') : ($product->name ?? 'Product Image') }}">
                        @endif
                    </div>
                    <div class="col-lg-12 text-center">
                        <div class="col-12 product-image-thumbs justify-content-center">

                            @if(isset($images))
                                @foreach($images as $item)
                                    <div class="product-image-thumb active" style="cursor: pointer;"
                                        onclick="document.getElementById('main_product_img').src='/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $item->name }}'">
                                        <img data-toggle="modal" data-target="#image_model_1" onclick="setModel(this.src)"
                                            class="img-fluid"
                                            src="/backend/img/products/product_{{ $product->id }}/product_image_{{ $product->id }}/{{ $item->name }}"
                                            alt="{{ $isFujimac ? ('รูปสินค้า ปั๊มลมไดอะแฟรม ' . $product->name) : ($product->name ?? 'Product Image') }}">
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>

                </div>
                <div class="col-lg-6 product-details pl-md-5 ftco-animate">
                    <h3>{{ $prodDisplayName }}</h3>

                    @if($isNoPrice)
                        @if(!$isToyo)
                        <p class="price">
                            <span class="badge badge-warning p-2"
                                style="font-size: 1.1em; background-color: #ffa45c; color: #fff;">{{ __('catalog.product_detail.ship_badge') }}</span>
                        </p>
                        @endif
                    @else
                        <p class="price"><span>{{ number_format($product->sale_price, 2) }} {{ __('frontend.common.thb') }}</span></p>
                    @endif

                    <p class="m-0"><strong>{{ __('catalog.product_detail.brands_label') }}</strong> {{ $prodDisplayBrand }} </p>
                    <p class="m-0"><strong>{{ __('catalog.product_detail.type_label') }}</strong> <a href="{{ $typeFilterUrl }}">{{ $prodDisplayType }}</a> </p>
                    <p><strong>{{ __('catalog.product_detail.category_label') }}</strong> {{ $prodDisplayCategory }} </p>

                    @if($isNoPrice)
                        <div class="row mt-4">
                            <div class="col-md-12 mb-3">
                                <p>{{ $prodDisplayAbout }}</p>
                            </div>
                            @if(!$isToyo)
                            <div class="col-md-12 mb-3">
                                <p class="text-success font-weight-bold" style="font-size: 1.05em;">
                                    <i class="ion-ios-checkmark-circle mr-1"></i> {{ __('catalog.product_detail.ready_stock_note') }}
                                </p>
                            </div>
                            @endif
                            <div class="col-md-12 mb-3">
                                <label class="small text-muted font-weight-bold mb-1 d-block">{{ __('catalog.product_detail.quantity_label') }}</label>
                                <div class="input-group" style="max-width: 190px;">
                                    <span class="input-group-btn mr-2">
                                        <button type="button" onclick="removeItem()" class="quantity-left-minus btn" data-type="minus">
                                            <i class="ion-ios-remove"></i>
                                        </button>
                                    </span>
                                    <input type="number" id="quantity" name="quantity" class="form-control input-number text-center" value="1" min="1" max="999">
                                    <span class="input-group-btn ml-2">
                                        <button type="button" onclick="addItem()" class="quantity-right-plus btn" data-type="plus">
                                            <i class="ion-ios-add"></i>
                                        </button>
                                    </span>
                                </div>
                            </div>
                            <div class="col-md-12 d-flex flex-wrap align-items-center" style="gap: 10px;">
                                <button type="button" onclick="addNoPriceToCart({{ $product->id }}, this)"
                                    class="btn btn-add-quote-cart mb-2">
                                    <i class="ion-ios-cart mr-2"></i>{{ __('catalog.product_detail.add_to_cart_quote') }}
                                </button>
                                <a href="/request-quote?product_id={{ $product->id }}" onclick="this.href='/request-quote?product_id={{ $product->id }}&amount=' + (parseInt($('#quantity').val(), 10) || 1);"
                                    class="btn py-3 px-4 mb-2"
                                    style="background-color: #ffa45c; color: #fff; font-size: 1.02em; font-weight: 600; border-radius: 4px; display: inline-block; box-shadow: 0 4px 10px rgba(255, 164, 92, 0.3);">
                                    <i class="ion-ios-paper mr-2"></i>{{ __('catalog.product_detail.request_quote') }}
                                </a>
                                @if(!empty($fujimacPdfUrl))
                                    <a href="{{ $fujimacPdfUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="btn btn-outline-danger py-3 px-4 mb-2"
                                        style="font-size: 1.0em; font-weight: 600; border-radius: 4px; display: inline-block;">
                                        <i class="fa fa-file-pdf-o mr-2"></i>{{ __('catalog.product_detail.download_spec_pdf') }}
                                    </a>
                                @elseif(!empty($toyoCatalogUrl))
                                    <a href="{{ $toyoCatalogUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="btn btn-outline-danger py-3 px-4 mb-2"
                                        style="font-size: 1.0em; font-weight: 600; border-radius: 4px; display: inline-block;">
                                        <i class="fa fa-file-pdf-o mr-2"></i>{{ __('catalog.product_detail.download_catalog_pdf') }}
                                    </a>
                                @endif
                            </div>
                            @if($isFujimac)
                                <div class="col-md-12 mt-2">
                                    <div class="p-2 px-3 rounded border" style="background: #f4f7fa; border-left: 4px solid #0d9444 !important; font-size: 0.92rem;">
                                        <i class="fa fa-book text-success mr-1" aria-hidden="true"></i>
                                        <a href="/blog/fujimac_drd" style="color: #0d9444; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.fujimac_blog_link') }}</a>
                                    </div>
                                </div>
                            @elseif($isToyo)
                                <div class="col-md-12 mt-2">
                                    <div class="p-2 px-3 rounded border" style="background: #fff7ed; border-left: 4px solid #c9681e !important; font-size: 0.92rem;">
                                        <i class="fa fa-book mr-1" style="color: #c9681e;" aria-hidden="true"></i>
                                        <a href="/blog/ElectricActuator" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.toyo_blog_link') }}</a>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @else
                        <div class="row mt-4">
                            <p>{{ $prodDisplayAbout }} </p>
                            <div class="w-100"></div>
                            <div class="input-group col-md-6 d-flex mb-3">
                                <span class="input-group-btn mr-2">
                                    <button type="button" onclick="removeItem()" class="quantity-left-minus btn"
                                        data-type="minus" data-field="">
                                        <i class="ion-ios-remove"></i>
                                    </button>
                                </span>
                                <input type="text" id="quantity" name="quantity" class="form-control input-number" value="1"
                                    min="1" max="100">
                                <span class="input-group-btn ml-2">
                                    <button type="button" onclick="addItem()" class="quantity-right-plus btn" data-type="plus"
                                        data-field="">
                                        <i class="ion-ios-add"></i>
                                    </button>
                                </span>
                            </div>
                            <div class="w-100"></div>
                            <div class="col-md-12">
                                <p style="color: #000;">{{ __('catalog.product_detail.available') }}</p>
                            </div>
                        </div>
                        @if(session('cart_success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ion-ios-checkmark-circle mr-1"></i> {{ session('cart_success') }}
                                <a href="/cart" class="ml-2 font-weight-bold"
                                    style="text-decoration: underline; color: #155724;">{{ __('catalog.product_detail.view_cart') }}</a>
                                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                        @endif
                        <form action="/addToCart" method="post" id="addToCart">
                            @csrf
                            <input type="hidden" name="amount" value="1" id="amount">
                            <input type="hidden" name="id" value="{{ $product->id }}">
                            <p><a href="javascript:;" type="submit" onclick="addItemToCart()"
                                    class="btn btn-black py-3 px-5">{{ __('catalog.products.js_add_cart') }}</a></p>
                        </form>
                    @endif
                </div>

                <div class="col-lg-12 product-details pl-md-5 ftco-animate">
                    @if($isToyo)
                        @if($product->id == 53 || stripos($rawProductName, 'CGTH') !== false)
                            {{-- รวมแท็บข้อมูลทางเทคนิคเฉพาะซีรีส์ TOYO Robotics --}}
                            @include('frontend.partials.toyo_cgth_tabs')
                        @elseif($product->id == 50 || stripos($rawProductName, 'ETH') !== false)
                            @include('frontend.partials.toyo_eth_tabs')
                        @elseif($product->id == 51 || stripos($rawProductName, 'Rod Type') !== false)
                            @include('frontend.partials.toyo_rod_tabs')
                        @elseif($product->id == 52 || stripos($rawProductName, 'ETB') !== false)
                            @include('frontend.partials.toyo_etb_tabs')
                        @elseif($product->id == 49 || stripos($rawProductName, 'GTH') !== false)
                            @include('frontend.partials.toyo_gth_tabs')
                        @elseif($product->id == 54 || stripos($rawProductName, 'CHG2') !== false)
                            @include('frontend.partials.toyo_chg2_tabs')
                        @endif
                    @else
                        <div class="row mt-4">
                            <nav class="w-100">
                                {{-- แท็บคำอธิบายสินค้าและสเปกทั่วไป --}}
                                <div class="nav nav-tabs" id="product-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab"
                                        href="#product-desc" role="tab" aria-controls="product-desc"
                                        aria-selected="true">{{ __('catalog.product_detail.tab_desc') }}</a>
                                    <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab"
                                        href="#product-comments" role="tab" aria-controls="product-comments"
                                        aria-selected="false">{{ __('catalog.product_detail.tab_spec') }}</a>
                                </div>
                            </nav>
                            <div class="tab-content p-3" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="product-desc" role="tabpanel"
                                    aria-labelledby="product-desc-tab">
                                    <?php echo $prodDisplayDesc; ?>
                                </div>
                                <script>
                                    $(function () {
                                        $('#product-desc table').each(function () {
                                            if (!$(this).parent().hasClass('table-responsive')) {
                                                $(this).wrap('<div class="table-responsive"></div>');
                                            }
                                        });
                                    });
                                </script>
                                <div class="tab-pane fade" id="product-comments" role="tabpanel"
                                    aria-labelledby="product-comments-tab">
                                    @if(!empty($fujimacPdfUrl))
                                        <div class="text-center mb-4 p-3 bg-light rounded border">
                                            <h5 class="mb-2" style="font-weight: 600; color: #333;">
                                                <i class="fa fa-file-pdf-o text-danger mr-2"></i>{{ __('catalog.product_detail.spec_pdf_title') }}
                                            </h5>
                                            <p class="text-muted mb-3" style="font-size: 0.95rem;">
                                                {{ __('catalog.product_detail.spec_pdf_desc', ['name' => $prodDisplayName]) }}
                                            </p>
                                            <a href="{{ $fujimacPdfUrl }}" target="_blank" rel="noopener noreferrer"
                                                class="btn btn-danger px-4 py-2"
                                                style="font-weight: 600; border-radius: 30px; box-shadow: 0 4px 12px rgba(220,53,69,0.25);">
                                                <i class="fa fa-download mr-2"></i>{{ __('catalog.product_detail.spec_pdf_btn', ['model' => $modelName ?? 'FujiMAC']) }}
                                            </a>
                                        </div>
                                    @endif
                                    @if(isset($specs) && count($specs) > 0)
                                        @foreach($specs as $item)
                                            <div class="mb-4 text-center">
                                                <img data-toggle="modal" data-target="#image_model_1" onclick="setModel(this.src)"
                                                    src="/backend/img/products/product_{{ $product->id }}/product_spec_{{ $product->id }}/{{ $item->name }}"
                                                    class="img-fluid shadow-sm rounded"
                                                    style="max-width: 100%; cursor: pointer; border: 1px solid #dee2e6;"
                                                    onerror="if(this.src.indexOf('.png.png')!==-1){this.src=this.src.replace('.png.png','.png');}else if(this.src.slice(-4)==='.png'){this.src=this.src.replace(/\.png$/,'.png.png');}"
                                                    alt="Specification {{ $prodDisplayName }}">
                                            </div>
                                        @endforeach
                                    @elseif($product->id == 40)
                                        <div class="mb-4 text-center">
                                            <img data-toggle="modal" data-target="#image_model_1" onclick="setModel(this.src)"
                                                src="/backend/img/products/product_40/product_spec_40/fujimac_40r2_spec1.png"
                                                class="img-fluid shadow-sm rounded"
                                                style="max-width: 100%; cursor: pointer; border: 1px solid #dee2e6;"
                                                alt="Specification FujiMAC 40RⅡ">
                                        </div>
                                    @endif
                                </div>
                                <div class="text-right mt-3">
                                    <a href="#" onclick="topFunction()" class="text-muted"><i
                                            class="ion-ios-arrow-up mr-1"></i>{{ __('catalog.product_detail.go_to_top') }}</a>
                                </div>
                            </div>
                        </div>
                    @endif

                    @if(!empty($productFaqs))
                        <div class="mt-4 pt-3 border-top" id="product-faq">
                            <h4 class="mb-3" style="font-weight: 700; color: #222; font-size: 1.2rem;">
                                <i class="fa fa-question-circle text-success mr-2"></i>{{ __('catalog.product_detail.faq_heading', ['name' => $prodDisplayName]) }}
                            </h4>
                            <div class="accordion" id="productFaqAccordion">
                                @foreach($productFaqs as $fIdx => $faq)
                                    <div class="card mb-2 border rounded">
                                        <div class="card-header bg-light p-0" id="faqHeading{{ $fIdx }}">
                                            <h5 class="mb-0">
                                                <button class="btn btn-link btn-block text-left text-dark font-weight-bold py-2 px-3 {{ $fIdx > 0 ? 'collapsed' : '' }}"
                                                    type="button"
                                                    data-toggle="collapse"
                                                    data-target="#faqCollapse{{ $fIdx }}"
                                                    aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}"
                                                    aria-controls="faqCollapse{{ $fIdx }}"
                                                    style="text-decoration: none; font-size: 0.96rem;">
                                                    {{ $faq['q'] }}
                                                </button>
                                            </h5>
                                        </div>
                                        <div id="faqCollapse{{ $fIdx }}"
                                            class="collapse {{ $fIdx === 0 ? 'show' : '' }}"
                                            aria-labelledby="faqHeading{{ $fIdx }}"
                                            data-parent="#productFaqAccordion">
                                            <div class="card-body py-2 px-3 text-muted" style="font-size: 0.94rem; line-height: 1.65;">
                                                {{ $faq['a'] }}
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>
    {{-- Modal แสดงรูปภาพสินค้าแบบขยายใหญ่ --}}
    <div class="modal fade" id="image_model_1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $prodDisplayName }}</h4>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    <div class="col-md-12">
                        <div class="card">
                            <div class="card-body text-center">
                                <img id="modal_img"
                                    src="{{ (isset($images) && count($images) > 0) ? '/backend/img/products/product_' . $product->id . '/product_image_' . $product->id . '/' . $images[0]->name : '/frontend/img/pj4.png' }}"
                                    class="img-fluid product-image" alt="{{ $product->name ?? 'Product Image' }}">
                            </div>
                            <!-- /.card-body -->
                        </div>
                        <!-- /.card -->
                    </div>
                    <!-- ./col -->
                </div>
                <div class="modal-footer justify-content-between text-right">
                    <div></div>
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">{{ __('frontend.common.close') }}</button>
                </div>
            </div>
            <!-- /.modal-content -->
        </div>
        <!-- /.modal-dialog -->
    </div>
    <script>
        function setModel(img) {
            $("#modal_img").attr("src", img);
        }

        function addItem() {
            $("#quantity").val(Number($("#quantity").val()) + 1);
        }

        function addItemToCart() {
            $("#amount").val(Number($("#quantity").val()));
            $("#addToCart").submit();
        }

        function removeItem() {
            if (Number($("#quantity").val()) == 1 || Number($("#quantity").val()) < 1) {
                $("#quantity").val(1);
            } else {
                $("#quantity").val(Number($("#quantity").val()) - 1);
            }
        }

        function addNoPriceToCart(productId, btn) {
            var qty = parseInt($("#quantity").val(), 10) || 1;
            if (qty < 1) qty = 1;
            var $btn = $(btn);
            var origHtml = $btn.html();
            $btn.prop('disabled', true).html('<i class="fa fa-spinner fa-spin mr-1"></i> ' + @json(__('catalog.product_detail.js_adding')));
            $.ajax({
                url: '/addToCart',
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                data: { id: productId, amount: qty },
                success: function(res) {
                    if (res && res.cartCount !== undefined) {
                        $('.cart-count-num').text(res.cartCount);
                        $('.nav-item.cta.cta-colored').addClass('pulse-cart');
                        setTimeout(function() { $('.nav-item.cta.cta-colored').removeClass('pulse-cart'); }, 600);
                    }
                    if (typeof showCartToast === 'function') {
                        showCartToast(@json(__('catalog.product_detail.js_added_qty')).replace(':qty', qty));
                    }
                    $btn.html('<i class="ion-ios-checkmark-circle mr-1"></i> ' + @json(__('catalog.product_detail.js_added')));
                    setTimeout(function() {
                        $btn.prop('disabled', false).html(origHtml);
                    }, 1400);
                },
                error: function() {
                    $btn.prop('disabled', false).html(origHtml);
                    alert(@json(__('catalog.product_detail.js_add_error')));
                }
            });
        }

    </script>
@endsection

{{-- เลย์เอาต์เฉพาะมุมมอง Mobile Portrait (รายละเอียดสินค้า + แถบปุ่มสั่งซื้อ/ขอราคา) --}}
@section('mobile_portrait_content')
	@php
		$mpProdId = (int) ($product->id ?? $reqId ?? 40);
		$mpProdName = $prodDisplayName;
		$mpBackHref = $typeFilterUrl;
		$mpBrandMono = $isFujimac ? 'FUJIMAC • JAPAN' : ($isToyo ? 'TOYO ROBOTICS' : strtoupper($prodDisplayBrand ?: 'DUCK RIDERS'));
		$mpMainImg = (isset($images) && count($images) > 0)
			? '/backend/img/products/product_' . $mpProdId . '/product_image_' . $mpProdId . '/' . $images[0]->name
			: '/frontend/img/p12.png';
		$mpFujiInfo = $isFujimac ? ($fujimacMap[$mpProdId] ?? $fujimacMap[40]) : null;
	@endphp

	{{-- Contextual Sub-Bar --}}
	<div class="dr-mp-subbar">
		<div style="display: flex; align-items: center; gap: 8px; min-width: 0;">
			<a href="{{ $mpBackHref }}" class="dr-mp-icon-btn" aria-label="{{ __('catalog.product_detail.mp_back_aria') }}">
				<span class="material-symbols-outlined" style="font-size: 20px;" aria-hidden="true">arrow_back</span>
			</a>
			<div style="display: flex; flex-direction: column; min-width: 0;">
				<span class="dr-mp-mono" style="font-size: 10.5px; font-weight: 600; color: #005f2e;">{{ $mpBrandMono }}</span>
				<span style="font-size: 14px; font-weight: 700; color: #191c1c; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">{{ $mpProdName }}</span>
			</div>
		</div>
		<a href="/cart" class="dr-mp-btn-quote-sm" style="gap: 4px; flex-shrink: 0;">
			<span class="material-symbols-outlined" style="font-size: 16px;" aria-hidden="true">shopping_cart</span>
			<span class="cart-count-num dr-mp-tabular">{{ $sizeOfCart ?? 0 }}</span>
		</a>
	</div>

	{{-- Product Media & Actions Card --}}
	<section class="dr-mp-card" style="padding: 0; overflow: hidden;">
		<div style="position: relative; background: #f2f4f3; aspect-ratio: 16 / 10; display: flex; align-items: center; justify-content: center;">
			<img id="drMpMainProdImg" src="{{ $mpMainImg }}" alt="{{ $mpProdName }}" onerror="this.onerror=null; this.src='/frontend/img/p12.png';" style="width: 100%; height: 100%; object-fit: contain; padding: 14px;">
			<div style="position: absolute; top: 10px; left: 10px; display: flex; gap: 4px; flex-wrap: wrap;">
				<span class="dr-mp-badge-emerald">{{ $isFujimac ? 'MADE IN JAPAN' : ($isToyo ? 'TOYO ROBOTICS' : ($prodDisplayBrand ?: 'READY STOCK')) }}</span>
				<span style="padding: 3px 10px; border-radius: 9999px; background: #dae6d8; color: #3f493f; font-size: 11px; font-weight: 600;">
					{{ $isNoPrice ? ($isToyo ? __('catalog.products.mp_thai_stock') : __('catalog.products.mp_ship_short')) : number_format($product->sale_price, 2) . ' ' . __('frontend.common.thb') }}
				</span>
			</div>
		</div>

		@if(isset($images) && count($images) > 1)
			<div style="display: flex; gap: 6px; padding: 8px 12px 0; overflow-x: auto;">
				@foreach($images as $imgObj)
					@php $thumbSrc = '/backend/img/products/product_' . $mpProdId . '/product_image_' . $mpProdId . '/' . $imgObj->name; @endphp
					<button type="button" onclick="document.getElementById('drMpMainProdImg').src='{{ $thumbSrc }}'" style="width: 56px; height: 48px; border-radius: 8px; border: 1px solid #becabc; background: #ffffff; padding: 3px; flex-shrink: 0; cursor: pointer;">
						<img src="{{ $thumbSrc }}" alt="{{ $mpProdName }}" style="width: 100%; height: 100%; object-fit: contain;">
					</button>
				@endforeach
			</div>
		@endif

		<div style="padding: 14px; display: flex; flex-direction: column; gap: 10px;">
			<div style="display: flex; flex-direction: column; gap: 4px;">
				<h1 style="margin: 0; font-size: 20px; font-weight: 700; color: #191c1c; line-height: 1.28;">{{ $mpProdName }}</h1>
				<p style="margin: 0; font-size: 13px; color: #3f493f; line-height: 1.55;">{{ $prodDisplayAbout }}</p>
			</div>

			@if($mpFujiInfo)
				<div class="dr-mp-spec-grid">
					<div class="dr-mp-spec-box">
						<span style="font-size: 11px; color: #3f493f;">{{ __('catalog.product_detail.mp_airflow') }}</span>
						<span class="dr-mp-display dr-mp-tabular" style="font-size: 15px; font-weight: 700; color: #005f2e;">{{ $mpFujiInfo[6] }}</span>
					</div>
					<div class="dr-mp-spec-box">
						<span style="font-size: 11px; color: #3f493f;">{{ __('catalog.product_detail.mp_power') }}</span>
						<span class="dr-mp-display dr-mp-tabular" style="font-size: 15px; font-weight: 700; color: #005f2e;">{{ $mpFujiInfo[11] }}</span>
					</div>
					<div class="dr-mp-spec-box">
						<span style="font-size: 11px; color: #3f493f;">{{ __('catalog.product_detail.mp_pressure') }}</span>
						<span class="dr-mp-display dr-mp-tabular" style="font-size: 15px; font-weight: 700; color: #005f2e;">{{ $mpFujiInfo[7] }}</span>
					</div>
					<div class="dr-mp-spec-box">
						<span style="font-size: 11px; color: #3f493f;">{{ __('catalog.product_detail.mp_noise') }}</span>
						<span class="dr-mp-display dr-mp-tabular" style="font-size: 15px; font-weight: 700; color: #005f2e;">{{ $mpFujiInfo[12] }}</span>
					</div>
				</div>
			@else
				<div class="dr-mp-spec-grid">
					<div class="dr-mp-spec-box">
						<span style="font-size: 11px; color: #3f493f;">{{ __('catalog.product_detail.mp_brand') }}</span>
						<span class="dr-mp-display" style="font-size: 14px; font-weight: 700; color: #005f2e;">{{ $prodDisplayBrand ?: '-' }}</span>
					</div>
					<div class="dr-mp-spec-box">
						<span style="font-size: 11px; color: #3f493f;">{{ __('catalog.product_detail.mp_model') }}</span>
						<span class="dr-mp-mono" style="font-size: 13.5px; font-weight: 700; color: #005f2e;">{{ $modelName ?? $mpProdName }}</span>
					</div>
				</div>
			@endif

			{{-- Quantity Stepper --}}
			<div style="display: flex; align-items: center; justify-content: space-between; padding-top: 2px;">
				<span style="font-size: 12.5px; font-weight: 600; color: #191c1c;">{{ __('catalog.product_detail.mp_qty') }}</span>
				<div class="dr-mp-qty-stepper">
					<button type="button" class="dr-mp-qty-btn" aria-label="-" onclick="var el=document.getElementById('drMpProdQty'); el.textContent = Math.max(1, (parseInt(el.textContent,10)||1)-1);">-</button>
					<span id="drMpProdQty" class="dr-mp-tabular" style="min-width: 26px; text-align: center; font-size: 14px; font-weight: 700;">1</span>
					<button type="button" class="dr-mp-qty-btn" aria-label="+" onclick="var el=document.getElementById('drMpProdQty'); el.textContent = (parseInt(el.textContent,10)||1)+1;">+</button>
				</div>
			</div>

			{{-- Primary Actions --}}
			<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 8px;">
				<button type="button" class="dr-mp-btn-emerald" style="width: 100%; padding: 10px;" onclick="drMpAddToCart({{ $mpProdId }}, {{ json_encode($mpProdName) }}, document.getElementById('drMpProdQty').textContent, this)">
					<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">add_shopping_cart</span>
					<span>{{ __('catalog.products.js_add_cart_short') }}</span>
				</button>
				@if($isNoPrice)
					<a href="/request-quote?product_id={{ $mpProdId }}" onclick="this.href='/request-quote?product_id={{ $mpProdId }}&amount=' + (parseInt(document.getElementById('drMpProdQty').textContent,10)||1);" class="dr-mp-btn-orange" style="width: 100%; padding: 10px;">
						<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">request_quote</span>
						<span>{{ __('catalog.product_detail.request_quote') }}</span>
					</a>
				@else
					<a href="/cart" class="dr-mp-btn-orange" style="width: 100%; padding: 10px;">
						<span class="material-symbols-outlined" style="font-size: 18px;" aria-hidden="true">shopping_bag</span>
						<span>{{ __('catalog.product_detail.mp_go_cart') }}</span>
					</a>
				@endif
			</div>

			@if(!empty($fujimacPdfUrl))
				<a href="{{ $fujimacPdfUrl }}" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="width: 100%; padding: 9px;">
					<span class="material-symbols-outlined" style="font-size: 17px;" aria-hidden="true">picture_as_pdf</span>
					<span>{{ __('catalog.product_detail.download_spec_pdf') }}</span>
				</a>
			@elseif(!empty($toyoCatalogUrl))
				<a href="{{ $toyoCatalogUrl }}" target="_blank" rel="noopener noreferrer" class="dr-mp-btn-outline-emerald" style="width: 100%; padding: 9px;">
					<span class="material-symbols-outlined" style="font-size: 17px;" aria-hidden="true">picture_as_pdf</span>
					<span>{{ __('catalog.product_detail.download_catalog_pdf') }}</span>
				</a>
			@endif
		</div>
	</section>

	{{-- Technical Specs & Full Desktop Details --}}
	@if($isToyo)
		@php
			$mpToyoPartial = null;
			if ($product->id == 53 || stripos($rawProductName, 'CGTH') !== false) {
				$mpToyoPartial = 'frontend.partials.toyo_cgth_tabs';
			} elseif ($product->id == 50 || stripos($rawProductName, 'ETH') !== false) {
				$mpToyoPartial = 'frontend.partials.toyo_eth_tabs';
			} elseif ($product->id == 51 || stripos($rawProductName, 'Rod Type') !== false) {
				$mpToyoPartial = 'frontend.partials.toyo_rod_tabs';
			} elseif ($product->id == 52 || stripos($rawProductName, 'ETB') !== false) {
				$mpToyoPartial = 'frontend.partials.toyo_etb_tabs';
			} elseif ($product->id == 49 || stripos($rawProductName, 'GTH') !== false) {
				$mpToyoPartial = 'frontend.partials.toyo_gth_tabs';
			} elseif ($product->id == 54 || stripos($rawProductName, 'CHG2') !== false) {
				$mpToyoPartial = 'frontend.partials.toyo_chg2_tabs';
			}
			$mpToyoHtml = '';
			if ($mpToyoPartial) {
				$rawToyoHtml = view($mpToyoPartial)->render();
				$mpToyoHtml = preg_replace('/\b(id|aria-labelledby|aria-controls)=("|\')([^"\']+)\2/i', '$1=$2mp-$3$2', $rawToyoHtml);
				$mpToyoHtml = preg_replace('/\b(href|data-target)=("|\')#([^"\']+)\2/i', '$1=$2#mp-$3$2', $mpToyoHtml);
			}
		@endphp
		@if(!empty($mpToyoHtml))
			<section aria-label="TOYO Robotics" class="dr-mp-card dr-mp-toyo-wrap dr-mp-article-body">
				{!! $mpToyoHtml !!}
				<div style="border-top: 1px dashed #ffd2ad; padding-top: 8px; margin-top: 8px; font-size: 12.5px;">
					<a href="/blog/ElectricActuator" style="color: #c9681e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.toyo_blog_link') }}</a>
				</div>
			</section>
		@endif
	@elseif($mpFujiInfo)
		<section aria-label="{{ __('catalog.product_detail.mp_tech_specs') }}" class="dr-mp-card" style="display: flex; flex-direction: column; gap: 8px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('catalog.product_detail.mp_tech_specs') }}</h2>
			<div class="dr-mp-kv-list">
				<div>
					<span style="color: #3f493f;">{{ __('catalog.product_detail.mp_model') }}</span>
					<span class="dr-mp-mono" style="font-weight: 600; color: #191c1c;">{{ $mpFujiInfo[2] }}</span>
				</div>
				<div>
					<span style="color: #3f493f;">{{ __('catalog.product_detail.fujimac_table.voltage') }}</span>
					<span class="dr-mp-mono" style="font-weight: 600; color: #191c1c;">{{ $mpFujiInfo[5] }}</span>
				</div>
				<div>
					<span style="color: #3f493f;">{{ __('catalog.product_detail.fujimac_table.pipe_out') }}</span>
					<span class="dr-mp-mono" style="font-weight: 600; color: #191c1c;">{{ $mpFujiInfo[9] }}</span>
				</div>
				<div>
					<span style="color: #3f493f;">{{ __('catalog.product_detail.fujimac_table.weight') }}</span>
					<span class="dr-mp-mono" style="font-weight: 600; color: #191c1c;">{{ $mpFujiInfo[10] }}</span>
				</div>
				<div>
					<span style="color: #3f493f;">{{ __('catalog.product_detail.mp_origin') }}</span>
					<span style="font-weight: 600; color: #005f2e;">{{ __('catalog.product_detail.mp_origin_val') }}</span>
				</div>
			</div>
			@if(!empty($prodDisplayDesc))
				<div class="dr-mp-article-body" style="border-top: 1px solid #eceeed; padding-top: 8px;">
					{!! $prodDisplayDesc !!}
				</div>
			@endif
			<div style="border-top: 1px dashed #becabc; padding-top: 8px; font-size: 12.5px;">
				<a href="/blog/fujimac_drd" style="color: #005f2e; font-weight: 700; text-decoration: underline;">{{ __('catalog.products.fujimac_blog_link') }}</a>
			</div>
		</section>
	@elseif(!empty($prodDisplayDesc))
		<section aria-label="{{ __('catalog.product_detail.mp_details_heading') }}" class="dr-mp-card dr-mp-article-body" style="display: flex; flex-direction: column; gap: 6px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('catalog.product_detail.mp_details_heading') }}</h2>
			<div>{!! $prodDisplayDesc !!}</div>
		</section>
	@endif

	{{-- Specs Images --}}
	@if(isset($specs) && count($specs) > 0)
		<section class="dr-mp-card" style="display: flex; flex-direction: column; gap: 8px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('catalog.product_detail.mp_dimensions_heading') }}</h2>
			@foreach($specs as $specImg)
				<img src="/backend/img/products/product_{{ $mpProdId }}/product_spec_{{ $mpProdId }}/{{ $specImg->name }}" alt="Spec {{ $mpProdName }}" style="width: 100%; height: auto; border-radius: 8px; border: 1px solid #eceeed;">
			@endforeach
		</section>
	@endif

	{{-- Product FAQs --}}
	@if(!empty($productFaqs))
		<section class="dr-mp-card" style="display: flex; flex-direction: column; gap: 8px;">
			<h2 style="margin: 0; font-size: 16px; font-weight: 700; color: #191c1c;">{{ __('catalog.product_detail.mp_faq_heading') }}</h2>
			<div style="display: flex; flex-direction: column; gap: 6px;">
				@foreach($productFaqs as $fIdx => $faq)
					<details @if($fIdx === 0) open @endif style="border: 1px solid #becabc; border-radius: 10px; padding: 10px 12px; background: #f8faf9;">
						<summary style="font-size: 13px; font-weight: 700; color: #191c1c; cursor: pointer;">{{ $faq['q'] }}</summary>
						<p style="margin: 6px 0 0; font-size: 12.5px; color: #3f493f; line-height: 1.55;">{{ $faq['a'] }}</p>
					</details>
				@endforeach
			</div>
		</section>
	@endif
@endsection
