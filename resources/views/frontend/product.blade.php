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
            $desc = $fid === 40
                ? '<p>เครื่องเติมอากาศ ปั๊มลมระบบไดอะแฟรม <strong>FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII)</strong> คุณภาพสูง ผลิตในประเทศญี่ปุ่น ออกแบบมาเพื่อประสิทธิภาพการทำงานที่ต่อเนื่อง ประหยัดพลังงาน ระดับเสียงต่ำ ทนทานต่อการใช้งาน เหมาะสำหรับระบบบำบัดน้ำเสีย บ่อเพาะเลี้ยงสัตว์น้ำ บ่อปลาคาร์ฟ และงานอุตสาหกรรมที่ต้องการอากาศบริสุทธิ์ต่อเนื่อง</p><ul><li>อัตราการจ่ายลม: 40 ลิตรต่อนาที (L/min)</li><li>แรงดันมาตรฐาน: 12 kPa</li><li>กำลังไฟฟ้าน้อย ประหยัดพลังงาน: 27 วัตต์ (W)</li><li>ระดับเสียงเงียบมาก: 32 dB</li></ul>'
                : '<div class="fujimac-specification"><h3>เครื่องเติมอากาศ ' . $f[1] . '</h3>' . ($f[13] ? $enIntro : $thIntro) . '<h5 class="mt-3">ข้อมูลสินค้า</h5><table class="table table-bordered table-striped mt-3" style="max-width: 600px;"><tbody><tr><th style="width: 45%; background-color: #f8f9fa;">แรงดันไฟฟ้า</th><td>' . $f[5] . '</td></tr><tr><th style="background-color: #f8f9fa;">อัตราลม</th><td>' . $f[6] . '</td></tr><tr><th style="background-color: #f8f9fa;">แรงดัน</th><td>' . $f[7] . '</td></tr><tr><th style="background-color: #f8f9fa;">' . $f[8] . '</th><td>' . $f[9] . '</td></tr><tr><th style="background-color: #f8f9fa;">น้ำหนัก</th><td>' . $f[10] . '</td></tr><tr><th style="background-color: #f8f9fa;">กำลังไฟฟ้า</th><td>' . $f[11] . '</td></tr><tr><th style="background-color: #f8f9fa;">ระดับเสียง</th><td>' . $f[12] . '</td></tr></tbody></table></div>';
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

    $isToyo = (isset($product->id) && isset($toyoMap[$product->id])) || (isset($toyoMap[$reqId])) || (isset($product->product_type_id) && $product->product_type_id == 18) || (isset($product->product_brand_id) && $product->product_brand_id == 61) || (isset($product->name) && (stripos($product->name, 'TOYO') !== false || stripos($product->name, 'GTH') !== false || stripos($product->name, 'ETH') !== false || stripos($product->name, 'ETB') !== false || stripos($product->name, 'CGTH') !== false || stripos($product->name, 'CHG2') !== false || stripos($product->name, 'Rod Type') !== false));
    $isFujimac = !$isToyo && ((isset($product->id) && isset($fujimacMap[$product->id])) || (isset($product->name) && stripos($product->name, 'FujiMAC') !== false));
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
        ? ($product->name . ' | TOYO Robotics | Duck Riders')
        : ($isFujimac
            ? ($product->id == 40 ? 'FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII) ปั๊มลมไดอะแฟรม เครื่องเติมอากาศญี่ปุ่น | Duck Riders' : ($product->name . ' ปั๊มลมไดอะแฟรม เครื่องเติมอากาศญี่ปุ่น | Duck Riders'))
            : (($product->name ?? 'สินค้า') . ' - ' . ($product->product_brand_name ?? 'Duck Riders') . ' | Duck Riders'));

    $seoDescription = $isFujimac
        ? ($product->id == 40 ? 'จำหน่ายปั๊มลมระบบไดอะแฟรม FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII) เครื่องเติมอากาศคุณภาพสูง ผลิตในญี่ปุ่น จ่ายลม 40 L/min แรงดัน 12 kPa เสียงเงียบเพียง 32 dB ประหยัดไฟ 27W เหมาะสำหรับบ่อปลาคาร์ฟและบำบัดน้ำเสีย จัดส่งใน 1-2 วัน' : ('จำหน่ายปั๊มลมระบบไดอะแฟรม ' . $product->name . ' ' . ($product->about ?? '') . ' จัดส่งใน 1-2 วัน'))
        : mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($product->about ?? $product->description ?? $product->name ?? ''))), 0, 160);

    $seoKeywords = $isFujimac
        ? ($product->name . ', ' . $modelName . ', FujiMAC, ปั๊มลม FujiMAC, เครื่องเติมอากาศ FujiMAC, ปั๊มลมไดอะแฟรม, ปั๊มลมบ่อปลาคาร์ฟ, ปั๊มลมบำบัดน้ำเสีย, Duck Riders')
        : (($product->name ?? '') . ', ' . ($product->product_brand_name ?? '') . ', ' . ($product->product_category_name ?? '') . ', Duck Riders');

    $canonicalUrl = 'http://www.duckriders.co.th/product/' . ($product->id ?? 40);
    $primaryImgUrl = (isset($images) && count($images) > 0)
        ? 'http://www.duckriders.co.th/backend/img/products/product_' . $product->id . '/product_image_' . $product->id . '/' . $images[0]->name
        : 'http://www.duckriders.co.th/backend/img/products/product_40/product_image_40/fujimac_40r2_thumb.png';
@endphp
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
      "name": "{{ $isToyo ? ($product->name . ' | TOYO Robotics') : ($isFujimac ? ($product->name . ' ปั๊มลมระบบไดอะแฟรม เครื่องเติมอากาศ') : ($product->name ?? '')) }}",
      @if($isToyo)
          "alternateName": ["{{ $product->name }}", "TOYO {{ $modelName }}", "TOYO Robotics {{ $product->name }}"],
          "sku": "TOYO-{{ $product->id ?? $modelName }}",
          "mpn": "{{ $modelName }}",
      @elseif($isFujimac)
          "alternateName": ["{{ $product->name }}", "FujiMAC {{ $modelName }}", "ปั๊มลม {{ $product->name }}", "เครื่องเติมอากาศ {{ $modelName }}"],
          "sku": "FUJIMAC-{{ $modelName }}",
          "mpn": "{{ $modelName }}",
      @else
          "sku": "DR-PROD-{{ $product->id ?? '' }}",
      @endif
      "category": "{{ $isToyo ? 'Linear Actuator / Robotics' : ($product->product_category_name ?? 'Industrial Equipment') }}",
      "image": [
        "{{ $primaryImgUrl }}"
      ],
      "description": "{{ $seoDescription }}",
      "brand": {
        "@type": "Brand",
        "name": "{{ $isToyo ? 'TOYO Robotics' : ($product->product_brand_name ?? 'FujiMAC') }}"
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
          "name": "หน้าแรก",
          "item": "http://www.duckriders.co.th/"
        },
        {
          "@type": "ListItem",
          "position": 2,
          "name": "{{ $product->product_type_name ?? 'Products' }}",
          "item": "{{ $isToyo ? 'http://www.duckriders.co.th/products?type=toyo_robotics' : ($isFujimac ? 'http://www.duckriders.co.th/products?type=fujimac' : 'http://www.duckriders.co.th/products') }}"
        },
        {
          "@type": "ListItem",
          "position": 3,
          "name": "{{ $product->name ?? 'FujiMAC 40RⅡ' }}",
          "item": "{{ $canonicalUrl }}"
        }
      ]
    }
    </script>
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
    </style>
    <div class="hero-wrap hero-bread" style="background-image: url('/frontend/img/bg_title.webp');">
        <div class="container">
            <div class="row no-gutters slider-text align-items-center justify-content-center">
                <div class="col-md-9 ftco-animate text-center">
                    <p class="breadcrumbs"><span class="mr-2"><a href="/">Home</a></span> <span class="mr-2"><a
                                href="{{ $isToyo ? '/products?type=toyo_robotics' : ($isFujimac ? '/products?type=fujimac' : '/products') }}">{{ $isFujimac ? 'FujiMAC' : 'Product' }}</a></span> <span>{{ $product->name }}</span></p>
                    <h1 class="mb-0 bread">{{ $product->name }}</h1>
                </div>
            </div>
        </div>
    </div>

    <section class="ftco-section pt-5">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="/">หน้าแรก</a></li>
                    <li class="breadcrumb-item"><a href="/products">{{ $product->product_type_name ?? 'Products' }}</a></li>
                    <li class="breadcrumb-item active" aria-current="page">
                        {{ $product->product_category_name ?? $product->name ?? 'รายละเอียดสินค้า' }}</li>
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
                    <h3>{{ $product->name ?? $product->product_category_name }}</h3>

                    @if($isNoPrice)
                        @if(!$isToyo)
                        <p class="price">
                            <span class="badge badge-warning p-2"
                                style="font-size: 1.1em; background-color: #ffa45c; color: #fff;">จัดส่งสินค้าใน 1 - 2
                                วัน</span>
                        </p>
                        @endif
                    @else
                        <p class="price"><span>{{ number_format($product->sale_price, 2) }} ฿</span></p>
                    @endif

                    <p class="m-0"><strong>Brands :</strong> {{ $product->product_brand_name }} </p>
                    <p class="m-0"><strong>ประเภท :</strong> <a href="{{ $isToyo ? '/products?type=toyo_robotics' : ($isFujimac ? '/products?type=fujimac' : '/products') }}">{{ $product->product_type_name }}</a> </p>
                    <p><strong>หมวดหมู่ :</strong> {{ $product->product_category_name }} </p>

                    @if($isNoPrice)
                        <div class="row mt-4">
                            <div class="col-md-12 mb-3">
                                <p>{{ $product->about }}</p>
                            </div>
                            @if(!$isToyo)
                            <div class="col-md-12 mb-3">
                                <p class="text-success font-weight-bold" style="font-size: 1.05em;">
                                    <i class="ion-ios-checkmark-circle mr-1"></i> สินค้าพร้อมจัดส่ง (ระยะเวลาจัดส่ง 1 - 2
                                    วันทำการ)
                                </p>
                            </div>
                            @endif
                            <div class="col-md-12 d-flex flex-wrap align-items-center">
                                <a href="/contact" class="btn py-3 px-5 mr-3 mb-2"
                                    style="background-color: #ffa45c; color: #fff; font-size: 1.05em; font-weight: 600; border-radius: 4px; display: inline-block; box-shadow: 0 4px 10px rgba(255, 164, 92, 0.3);">
                                    <i class="ion-ios-mail mr-2"></i>ติดต่อสอบถาม / ขอใบเสนอราคา
                                </a>
                                @if(!empty($fujimacPdfUrl))
                                    <a href="{{ $fujimacPdfUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="btn btn-outline-danger py-3 px-4 mb-2"
                                        style="font-size: 1.0em; font-weight: 600; border-radius: 4px; display: inline-block;">
                                        <i class="fa fa-file-pdf-o mr-2"></i>ดาวน์โหลดสเปก (PDF)
                                    </a>
                                @elseif(!empty($toyoCatalogUrl))
                                    <a href="{{ $toyoCatalogUrl }}" target="_blank" rel="noopener noreferrer"
                                        class="btn btn-outline-danger py-3 px-4 mb-2"
                                        style="font-size: 1.0em; font-weight: 600; border-radius: 4px; display: inline-block;">
                                        <i class="fa fa-file-pdf-o mr-2"></i>ดาวน์โหลดแคตตาล็อก (PDF)
                                    </a>
                                @endif
                            </div>
                        </div>
                    @else
                        <div class="row mt-4">
                            <p>{{ $product->about }} </p>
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
                                <p style="color: #000;">Available</p>
                            </div>
                        </div>
                        @if(session('cart_success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <i class="ion-ios-checkmark-circle mr-1"></i> {{ session('cart_success') }}
                                <a href="/cart" class="ml-2 font-weight-bold"
                                    style="text-decoration: underline; color: #155724;">ดูตะกร้าสินค้า &raquo;</a>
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
                                    class="btn btn-black py-3 px-5">Add to Cart</a></p>
                        </form>
                    @endif
                </div>

                <div class="col-lg-12 product-details pl-md-5 ftco-animate">
                    @if($isToyo)
                        @if($product->id == 53 || stripos($product->name, 'CGTH') !== false)
                            @include('frontend.partials.toyo_cgth_tabs')
                        @elseif($product->id == 50 || stripos($product->name, 'ETH') !== false)
                            @include('frontend.partials.toyo_eth_tabs')
                        @elseif($product->id == 51 || stripos($product->name, 'Rod Type') !== false)
                            @include('frontend.partials.toyo_rod_tabs')
                        @elseif($product->id == 52 || stripos($product->name, 'ETB') !== false)
                            @include('frontend.partials.toyo_etb_tabs')
                        @elseif($product->id == 49 || stripos($product->name, 'GTH') !== false)
                            @include('frontend.partials.toyo_gth_tabs')
                        @elseif($product->id == 54 || stripos($product->name, 'CHG2') !== false)
                            @include('frontend.partials.toyo_chg2_tabs')
                        @endif
                    @else
                        <div class="row mt-4">
                            <nav class="w-100">
                                <div class="nav nav-tabs" id="product-tab" role="tablist">
                                    <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab"
                                        href="#product-desc" role="tab" aria-controls="product-desc"
                                        aria-selected="true">Description</a>
                                    <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab"
                                        href="#product-comments" role="tab" aria-controls="product-comments"
                                        aria-selected="false">Specification</a>
                                </div>
                            </nav>
                            <div class="tab-content p-3" id="nav-tabContent">
                                <div class="tab-pane fade show active" id="product-desc" role="tabpanel"
                                    aria-labelledby="product-desc-tab">
                                    <?php echo $product->description; ?>
                                </div>
                                <div class="tab-pane fade" id="product-comments" role="tabpanel"
                                    aria-labelledby="product-comments-tab">
                                    @if(!empty($fujimacPdfUrl))
                                        <div class="text-center mb-4 p-3 bg-light rounded border">
                                            <h5 class="mb-2" style="font-weight: 600; color: #333;">
                                                <i class="fa fa-file-pdf-o text-danger mr-2"></i>เอกสารข้อมูลทางเทคนิค (Specification / Catalog PDF)
                                            </h5>
                                            <p class="text-muted mb-3" style="font-size: 0.95rem;">
                                                สามารถเปิดดูหรือดาวน์โหลดเอกสารทางการ Specification (PDF) ของ {{ $product->name }} ได้ที่นี่
                                            </p>
                                            <a href="{{ $fujimacPdfUrl }}" target="_blank" rel="noopener noreferrer"
                                                class="btn btn-danger px-4 py-2"
                                                style="font-weight: 600; border-radius: 30px; box-shadow: 0 4px 12px rgba(220,53,69,0.25);">
                                                <i class="fa fa-download mr-2"></i>ดาวน์โหลดไฟล์ .PDF Specification ({{ $modelName ?? 'FujiMAC' }})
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
                                                    alt="{{ $isFujimac ? ('ตารางสเปก Specification ปั๊มลมไดอะแฟรม ' . $product->name) : 'Specification ' . ($product->name ?? '') }}">
                                            </div>
                                        @endforeach
                                    @elseif($product->id == 40)
                                        <div class="mb-4 text-center">
                                            <img data-toggle="modal" data-target="#image_model_1" onclick="setModel(this.src)"
                                                src="/backend/img/products/product_40/product_spec_40/fujimac_40r2_spec1.png"
                                                class="img-fluid shadow-sm rounded"
                                                style="max-width: 100%; cursor: pointer; border: 1px solid #dee2e6;"
                                                alt="ตารางสเปก Specification 1 ปั๊มลมไดอะแฟรม FujiMAC 40RⅡ (FujiMAC 40R2)">
                                        </div>
                                    @endif
                                </div>
                                <div class="text-right mt-3">
                                    <a href="#" onclick="topFunction()" class="text-muted"><i
                                            class="ion-ios-arrow-up mr-1"></i>Go to Top</a>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </section>
    <div class="modal fade" id="image_model_1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">{{ $product->name ?? $product->product_category_name ?? 'รูปภาพสินค้า' }}</h4>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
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

    </script>
@endsection
