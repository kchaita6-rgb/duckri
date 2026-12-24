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
        51 => [101, 'Rod Type Actuator (Electric Piston Actuator)', 'Rod Type Actuator', 'Y-SERIES.png', 'กระบอกสูบไฟฟ้า TOYO Rod Type Actuator (Electric Piston) รุ่น Y43–Y65 ระยะชัก 50–700 มม. รับโหลดแนวราบสูงสุด 110 กก. แม่นยำ ±0.01 มม.', null],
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
    $isShirota = !$isToyo && !$isFujimac && ((isset($product->id) && in_array((int) $product->id, [55, 56, 57, 58, 59], true)) || (isset($product->product_type_id) && (int) $product->product_type_id === 19) || (isset($product->product_brand_id) && (int) $product->product_brand_id === 62) || stripos($rawProductName, 'SHIROTA') !== false);
    $isIchinen = !$isToyo && !$isFujimac && !$isShirota && ((isset($product->id) && in_array((int) $product->id, [60, 61, 62, 63, 64, 65, 66, 67, 68], true)) || (isset($product->product_type_id) && (int) $product->product_type_id === 20) || (isset($product->product_brand_id) && (int) $product->product_brand_id === 63) || stripos($rawProductName, 'ICHINEN') !== false);
    $isNoPrice = $isToyo || $isFujimac || $isShirota || $isIchinen || !isset($product->sale_price) || $product->sale_price <= 0;

    // ICHINEN Chemicals (60-68) SEO & AI-Search structured metadata
    $ichinenSeoMap = [
        60 => [
            'sku' => '000107',
            'jip' => 'JIP107',
            'cat_schema' => 'Water-Displacing Rust Inhibitor Spray',
            'alt_names' => ['ICHINEN 000107', 'JIP107', 'RUST JET', 'สเปรย์ป้องกันสนิม ไล่ความชื้น', 'ラスジェット'],
            'title_th' => 'ICHINEN 000107 RUST JET สเปรย์กันสนิม ไล่ความชื้น 420ml | Duck Riders',
            'title_en' => 'ICHINEN 000107 (JIP107) RUST JET Rust Inhibitor 420ml | Duck Riders',
            'desc_th' => 'สเปรย์ป้องกันสนิมและไล่ความชื้น ICHINEN 000107 (JIP107) RUST JET 420ml ป้องกันสนิมในอาคาร 24 เดือน+ Salt Spray >120 ชม. ปลอดภัยต่อหน้าสัมผัสไฟฟ้า ขอใบเสนอราคาไว',
            'desc_en' => 'ICHINEN 000107 (JIP107) RUST JET 420ml water-displacing anti-rust spray. Indoor protection >24 months, salt spray >120 hrs, safe for electrical contacts. Request quote.',
            'keywords' => 'ICHINEN 000107, JIP107, RUST JET, สเปรย์ป้องกันสนิม, สเปรย์ไล่ความชื้น, Water-Displacing Anti-Rust, สเปรย์กันสนิมงานไฟฟ้า, ラスジェット, Duck Riders',
            'props' => [
                ['Volume', '420 ml / can'],
                ['Carton Packing', '24 cans / carton (6 cans × 4 boxes)'],
                ['Salt Spray Test', '>120 hours'],
                ['Indoor Rust Prevention', '>24 months'],
                ['Film Thickness', '2–3 µm'],
                ['Operating Temperature', '-10 to 120 °C'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000107 (JIP107) RUST JET สเปรย์ป้องกันสนิมและไล่ความชื้น 420 ml กระป๋อง',
            'alt_img_en' => 'ICHINEN 000107 (JIP107) RUST JET water-displacing rust inhibitor spray 420 ml can',
            'related' => [],
        ],
        61 => [
            'sku' => '000115',
            'jip' => 'JIP115',
            'cat_schema' => 'Chlorine-Free Cutting Lubricant Spray',
            'alt_names' => ['ICHINEN 000115', 'JIP115', 'STAINLESS CUT F', 'STAINLESS CUT', 'น้ำมันตัดกลึงไร้คลอรีน', 'ステンカットF'],
            'title_th' => 'ICHINEN 000115 STAINLESS CUT F น้ำมันตัดกลึงไร้คลอรีน 420ml | Duck Riders',
            'title_en' => 'ICHINEN 000115 (JIP115) STAINLESS CUT F Cutting Oil 420ml | Duck Riders',
            'desc_th' => 'น้ำมันตัดกลึงและต๊าปเกลียวสูตรไร้คลอรีน ICHINEN 000115 (JIP115) STAINLESS CUT F 420ml สำหรับเหล็ก สเตนเลส อะลูมิเนียม ไทเทเนียม ลดควัน หัวฉีด 2-Way ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000115 (JIP115) STAINLESS CUT F 420ml chlorine-free cutting & tapping oil spray for stainless steel, aluminum & titanium. Weld load 3,089 N. Request quote.',
            'keywords' => 'ICHINEN 000115, JIP115, STAINLESS CUT, STAINLESS CUT F, น้ำมันตัดกลึง, น้ำมันต๊าปเกลียว สเตนเลส, Chlorine-Free Cutting Oil, ステンカットF, Duck Riders',
            'props' => [
                ['Volume', '420 ml / can'],
                ['Carton Packing', '24 cans / carton (6 cans × 4 boxes)'],
                ['Weld Load', '3,089 N'],
                ['Copper Strip Corrosion', '1a (100 °C × 1 hr)'],
                ['Kinematic Viscosity (40 °C)', '46 mm²/s'],
                ['Operating Temperature', 'Below 100 °C'],
                ['Spray Nozzle', '2-Way (Wide / Pinpoint)'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000115 (JIP115) STAINLESS CUT F สเปรย์น้ำมันตัดกลึงสูตรไร้คลอรีน 420 ml',
            'alt_img_en' => 'ICHINEN 000115 (JIP115) STAINLESS CUT F chlorine-free cutting lubricant spray 420 ml',
            'related' => [],
        ],
        62 => [
            'sku' => '000117',
            'jip' => 'JIP117',
            'cat_schema' => 'Electronic Parts & Contact Cleaner Spray',
            'alt_names' => ['ICHINEN 000117', 'JIP117', 'ELECTRIC PARTS CLEANER', 'Electronic Parts Cleaner', 'สเปรย์ล้างแผงวงจร', 'สเปรย์ล้างหน้าสัมผัสไฟฟ้า', '電子部品洗浄剤'],
            'title_th' => 'ICHINEN 000117 ELECTRIC PARTS CLEANER ล้างแผงวงจร 420ml | Duck Riders',
            'title_en' => 'ICHINEN 000117 (JIP117) Electric Parts Cleaner 420ml | Duck Riders',
            'desc_th' => 'สเปรย์ล้างอุปกรณ์ไฟฟ้าและแผงวงจร ICHINEN 000117 (JIP117) 420ml แห้งเร็ว ผลกระทบต่อพลาสติก/ยางต่ำ หัวฉีด 2-Way พ่นกลับหัวได้ (Bottom-Up OK) ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000117 (JIP117) 420ml fast-drying electric parts & PCB contact cleaner spray. Safe on most resins/rubbers, 2-way nozzle, inverted spray OK. Request quote.',
            'keywords' => 'ICHINEN 000117, JIP117, ELECTRIC PARTS CLEANER, Electronic Parts Cleaner, สเปรย์ล้างแผงวงจร, สเปรย์ล้างคอนแทค, ล้างหน้าสัมผัสไฟฟ้า, 電子部品洗浄剤, Duck Riders',
            'props' => [
                ['Volume', '420 ml / can'],
                ['Carton Packing', '24 cans / carton (12 cans × 2 boxes)'],
                ['Drying Type', 'Quick-drying, low-residue'],
                ['Operating Temperature', 'Normal temperature'],
                ['Nozzle / Orientation', '2-Way Spray / Bottom-Up OK'],
                ['Compliance', 'PRTR & Organic Solvent Reg.: Not Applicable'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER สเปรย์ล้างอุปกรณ์ไฟฟ้าและอิเล็กทรอนิกส์ 420 ml',
            'alt_img_en' => 'ICHINEN 000117 (JIP117) quick-drying electric parts cleaner spray 420 ml',
            'related' => [],
        ],
        63 => [
            'sku' => '000141',
            'jip' => 'JIP141',
            'cat_schema' => 'Dye Penetrant Testing Cleaner (NDT)',
            'alt_names' => ['ICHINEN 000141', 'JIP141', 'MICRO CHECK CLEANER', 'น้ำยาเช็ครอยร้าว', 'น้ำยาล้างผิว NDT PT', 'ミクロチェック 洗浄液'],
            'title_th' => 'ICHINEN 000141 MICRO CHECK CLEANER น้ำยาล้างผิว NDT 420ml | Duck Riders',
            'title_en' => 'ICHINEN 000141 (JIP141) Micro Check Cleaner NDT 420ml | Duck Riders',
            'desc_th' => 'น้ำยาล้างผิวตรวจหารอยร้าว NDT/PT ICHINEN 000141 (JIP141) MICRO CHECK CLEANER 420ml ขั้นตอนที่ 1 และ 3 ของเหลวใสไร้สี ใช้คู่ 000143 & 000145 ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000141 (JIP141) 420ml Micro Check Cleaner for NDT dye penetrant testing (steps 1 & 3). Colorless transparent liquid, 0–60 °C, non-corrosive. Request quote.',
            'keywords' => 'ICHINEN 000141, JIP141, MICRO CHECK CLEANER, น้ำยาเช็ครอยร้าว, NDT, Dye Penetrant Testing, PT, สเปรย์ล้างผิวตรวจรอยร้าว, ミクロチェック 洗浄液, Duck Riders',
            'props' => [
                ['Volume', '420 ml / can'],
                ['Carton Packing', '24 cans / carton (6 cans × 4 boxes)'],
                ['NDT Process Step', 'Step 1 (Pre-clean) & Step 3 (Remove excess)'],
                ['Appearance', 'Colorless transparent liquid'],
                ['Operating Temperature', '0–60 °C'],
                ['System Detectability', '1 µm width × 10 µm depth (10–50 °C)'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000141 (JIP141) MICRO CHECK CLEANER น้ำยาล้างผิวสำหรับตรวจหารอยร้าว NDT 420 ml',
            'alt_img_en' => 'ICHINEN 000141 (JIP141) Micro Check Cleaner NDT dye penetrant spray 420 ml',
            'related' => [64, 65],
        ],
        64 => [
            'sku' => '000143',
            'jip' => 'JIP143',
            'cat_schema' => 'Dye Penetrant Solution (NDT)',
            'alt_names' => ['ICHINEN 000143', 'JIP143', 'MICRO CHECK PENETRATING SOLUTION', 'Micro Check Penetration', 'น้ำยาแทรกซึมสีแดง NDT', 'ミクロチェック 浸透液'],
            'title_th' => 'ICHINEN 000143 MICRO CHECK PENETRATING แทรกซึมสีแดง 420ml | Duck Riders',
            'title_en' => 'ICHINEN 000143 (JIP143) Micro Check Penetrating 420ml | Duck Riders',
            'desc_th' => 'น้ำยาแทรกซึมสีแดง NDT/PT ICHINEN 000143 (JIP143) 420ml ขั้นตอนที่ 2 ตรวจจับรอยร้าวละเอียด 1 µm ลึก 10 µm ทนช่วง 0–80 °C ใช้คู่ 000141 & 000145 ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000143 (JIP143) 420ml red liquid dye penetrant (NDT step 2). Detects flaws down to 1 µm × 10 µm, 0–80 °C range, 5–6 min dwell time. Request quote.',
            'keywords' => 'ICHINEN 000143, JIP143, MICRO CHECK PENETRATING, Micro Check Penetration, น้ำยาแทรกซึมสีแดง, น้ำยาเช็ครอยร้าว, NDT PT, ตรวจรอยร้าวแนวเชื่อม, ミクロチェック 浸透液, Duck Riders',
            'props' => [
                ['Volume', '420 ml / can'],
                ['Carton Packing', '24 cans / carton (6 cans × 4 boxes)'],
                ['NDT Process Step', 'Step 2 (Red Dye Penetration)'],
                ['Appearance', 'Red liquid'],
                ['Dwell Time', '5–6 minutes'],
                ['Operating Temperature', '0–80 °C'],
                ['System Detectability', '1 µm width × 10 µm depth (10–50 °C)'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION น้ำยาแทรกซึมสีแดง NDT 420 ml',
            'alt_img_en' => 'ICHINEN 000143 (JIP143) Micro Check red dye penetrant spray 420 ml',
            'related' => [63, 65],
        ],
        65 => [
            'sku' => '000145',
            'jip' => 'JIP145',
            'cat_schema' => 'Dye Penetrant Developer (NDT)',
            'alt_names' => ['ICHINEN 000145', 'JIP145', 'MICRO CHECK DEVELOPMENT SOLUTION', 'Micro Check Developer', 'น้ำยาแสดงผลสีขาว NDT', 'ミクロチェック 現像液'],
            'title_th' => 'ICHINEN 000145 MICRO CHECK DEVELOPMENT แสดงผลสีขาว 420ml | Duck Riders',
            'title_en' => 'ICHINEN 000145 (JIP145) Micro Check Developer NDT 420ml | Duck Riders',
            'desc_th' => 'น้ำยาแสดงผลผงสีขาว NDT/PT ICHINEN 000145 (JIP145) 420ml ขั้นตอนที่ 4 มาตรฐาน JIS Z 2343-2 Level 2 แสดงรอยร้าวสีแดงชัดเจน ใช้คู่ 000141 & 000143 ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000145 (JIP145) 420ml white powder developer spray (NDT step 4). Conforms to JIS Z 2343-2 Level 2 for sharp red crack contrast. Request quote.',
            'keywords' => 'ICHINEN 000145, JIP145, MICRO CHECK DEVELOPMENT, Micro Check Developer, น้ำยาแสดงผลสีขาว, น้ำยาเช็ครอยร้าว, JIS Z 2343-2, NDT PT, ミクロチェック 現像液, Duck Riders',
            'props' => [
                ['Volume', '420 ml / can'],
                ['Carton Packing', '24 cans / carton (6 cans × 4 boxes)'],
                ['NDT Process Step', 'Step 4 (White Powder Development)'],
                ['Appearance (after dry)', 'White powder coat'],
                ['Sensitivity Standard', 'JIS Z 2343-2 (Level 2)'],
                ['Operating Temperature', '0–50 °C'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION น้ำยาแสดงผลสีขาว NDT 420 ml',
            'alt_img_en' => 'ICHINEN 000145 (JIP145) Micro Check white developer spray 420 ml',
            'related' => [63, 64],
        ],
        66 => [
            'sku' => '000186',
            'jip' => 'JIP186',
            'cat_schema' => 'PTFE Dry Film Lubricant Spray',
            'alt_names' => ['ICHINEN 000186', 'JIP186', 'DRY LUBRICANT', 'สเปรย์หล่อลื่นแห้ง PTFE', 'สเปรย์แก้เสียงสายพาน', '乾性潤滑剤'],
            'title_th' => 'ICHINEN 000186 DRY LUBRICANT หล่อลื่นแห้ง PTFE 65ml | Duck Riders',
            'title_en' => 'ICHINEN 000186 (JIP186) Dry Lubricant PTFE 65ml | Duck Riders',
            'desc_th' => 'สเปรย์หล่อลื่นชนิดฟิล์มแห้ง PTFE ICHINEN 000186 (JIP186) 65ml ไม่เหนียวไม่จับฝุ่น เหมาะกับพลาสติก ยาง และแก้เสียงสายพาน V-belt ทนความร้อน 250 °C ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000186 (JIP186) 65ml PTFE dispersion dry-film lubricant spray. Non-sticky, friction coeff. 0.04–0.07, heat resistant up to 250 °C. Request quote.',
            'keywords' => 'ICHINEN 000186, JIP186, DRY LUBRICANT, สเปรย์หล่อลื่นแห้ง, PTFE Dry Lubricant, แก้เสียงสายพาน V-belt, หล่อลื่นพลาสติก ยาง, 乾性潤滑剤, Duck Riders',
            'props' => [
                ['Volume', '65 ml / can'],
                ['Carton Packing', '48 cans / carton (12 cans × 4 boxes)'],
                ['Lubricant Type', 'PTFE Dispersion Dry Film'],
                ['Heat Resistance', '250 °C'],
                ['Friction Coefficient', '0.04–0.07 (pendulum method)'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000186 (JIP186) DRY LUBRICANT สเปรย์หล่อลื่นชนิดฟิล์มแห้ง PTFE 65 ml',
            'alt_img_en' => 'ICHINEN 000186 (JIP186) PTFE dry film lubricant spray 65 ml',
            'related' => [],
        ],
        67 => [
            'sku' => '000598',
            'jip' => '000598',
            'cat_schema' => 'Parts and Brake Cleaner Spray',
            'alt_names' => ['ICHINEN 000598', 'PARTS & BRAKE CLEANER 840', 'PARTS & BREAK CLEANER 840', 'สเปรย์ล้างเบรก 840ml', 'パーツ＆ブレーキクリーナー 840'],
            'title_th' => 'ICHINEN 000598 PARTS & BRAKE CLEANER 840ml | Duck Riders',
            'title_en' => 'ICHINEN 000598 Parts & Brake Cleaner 840ml Jumbo Can | Duck Riders',
            'desc_th' => 'สเปรย์ล้างชิ้นส่วนและเบรกขนาดจัมโบ้ ICHINEN 000598 840ml (30 กระป๋อง/ลัง) ขจัดคราบน้ำมัน จาระบี รวดเร็ว พ่นกลับหัวได้ ความเป็นพิษต่ำ ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000598 840ml jumbo-can Parts & Brake Cleaner (30 cans/carton). Fast degreasing, low toxicity, non-corrosive to metals, inverted spray OK. Request quote.',
            'keywords' => 'ICHINEN 000598, PARTS & BRAKE CLEANER 840, PARTS & BREAK CLEANER 840, สเปรย์ล้างเบรก, สเปรย์ล้างชิ้นส่วนโลหะ, 840ml Jumbo Can, パーツ＆ブレーキクリーナー, Duck Riders',
            'props' => [
                ['Volume', '840 ml / can (Jumbo Can)'],
                ['Carton Packing', '30 cans / carton'],
                ['Cleaning Power', '★★ (2/3)'],
                ['Drying Speed', '★★ (2/3)'],
                ['Orientation', 'Bottom-Up Spray OK'],
                ['Compliance', 'PRTR & Organic Solvent Reg.: Not Applicable'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000598 PARTS & BRAKE CLEANER 840 สเปรย์ล้างชิ้นส่วนและเบรก กระป๋องจัมโบ้ 840 ml',
            'alt_img_en' => 'ICHINEN 000598 Parts and Brake Cleaner 840 ml jumbo aerosol can',
            'related' => [68],
        ],
        68 => [
            'sku' => '000600',
            'jip' => 'NX600',
            'cat_schema' => 'Heavy-Duty Parts and Brake Cleaner Spray',
            'alt_names' => ['ICHINEN 000600', 'NX600', 'SUPER-MAX', 'Strong Power Parts & Brake Cleaner SUPER-MAX', 'สเปรย์ล้างเบรกพลังแรง 840ml', '強力パーツ＆ブレーキクリーナーSUPER MAX'],
            'title_th' => 'ICHINEN 000600 NX600 SUPER-MAX สเปรย์ล้างเบรกพลังแรง 840ml | Duck Riders',
            'title_en' => 'ICHINEN 000600 NX600 SUPER-MAX Brake Cleaner 840ml | Duck Riders',
            'desc_th' => 'สเปรย์ล้างชิ้นส่วนและเบรกพลังแรงสูงสุด ICHINEN 000600 NX600 SUPER-MAX 840ml (24 กระป๋อง/ลัง) พลังล้าง 3 ดาว ขจัดคราบฝังแน่น พ่นกลับหัวได้ ขอใบเสนอราคา',
            'desc_en' => 'ICHINEN 000600 NX600 SUPER-MAX 840ml strong-power parts & brake cleaner (24 cans/carton). Maximum 3/3 cleaning power, bottom-up spray OK. Request quote.',
            'keywords' => 'ICHINEN 000600, NX600, SUPER-MAX, Strong Power Parts & Brake Cleaner, สเปรย์ล้างเบรกพลังแรง, สเปรย์ล้างคราบไขมันอุตสาหกรรม, 840ml, 強力パーツ＆ブレーキクリーナー, Duck Riders',
            'props' => [
                ['Volume', '840 ml / can (Jumbo Can)'],
                ['Carton Packing', '24 cans / carton (12 cans × 2 boxes)'],
                ['Cleaning Power', '★★★ (3/3 — Strongest)'],
                ['Drying Speed', '★★ (2/3)'],
                ['Orientation', 'Bottom-Up Spray OK'],
                ['Compliance', 'Organic Solvent Reg.: Not Applicable / PRTR: Applicable'],
                ['Pricing Model', 'Request a Quote'],
            ],
            'alt_img_th' => 'ICHINEN 000600 NX600 STRONG POWER PARTS & BRAKE CLEANER SUPER-MAX กระป๋องจัมโบ้ 840 ml',
            'alt_img_en' => 'ICHINEN 000600 NX600 Strong Power Parts and Brake Cleaner SUPER-MAX 840 ml can',
            'related' => [67],
        ],
    ];
    $ichinenSeo = $isIchinen ? ($ichinenSeoMap[(int) ($product->id ?? $reqId)] ?? null) : null;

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
    $isRodType = $isToyo && ((int) ($product->id ?? $reqId) === 51 || stripos($rawProductName, 'Rod Type') !== false || stripos($rawProductName, 'Electric Piston') !== false);
    $seoTitle = $isRodType
        ? (dr_is_en()
            ? 'TOYO Rod Type Actuator (Electric Piston Y43–Y65) | Duck Riders'
            : 'Rod Type Actuator (กระบอกสูบไฟฟ้า) TOYO Y43–Y65 | Duck Riders')
        : ($isToyo
            ? ($prodDisplayName . ' | TOYO Robotics | Duck Riders')
            : ($isFujimac
                ? (dr_is_en()
                    ? ($prodDisplayName . ' Japanese Diaphragm Air Pump | Duck Riders')
                    : ($product->id == 40 ? 'FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII) ปั๊มลมไดอะแฟรม เครื่องเติมอากาศญี่ปุ่น | Duck Riders' : ($prodDisplayName . ' ปั๊มลมไดอะแฟรม เครื่องเติมอากาศญี่ปุ่น | Duck Riders')))
                : ($isShirota
                    ? (dr_is_en()
                        ? ($prodDisplayName . ' (Made in Japan) | Duck Riders')
                        : ($prodDisplayName . ' (ชิโรต้า) ของแท้ Made in Japan | Duck Riders'))
                    : ($ichinenSeo
                        ? (dr_is_en() ? $ichinenSeo['title_en'] : $ichinenSeo['title_th'])
                        : ($prodDisplayName . ' - ' . $prodDisplayBrand . ' | Duck Riders')))));

    $seoDescription = $isRodType
        ? (dr_is_en()
            ? 'TOYO Rod Type Actuator (Electric Piston Cylinder) Y43–Y65 series. 50–700 mm stroke, up to 110 kg load, ±0.01 mm repeatability. Direct pneumatic replacement in Thailand.'
            : 'กระบอกสูบไฟฟ้า TOYO Rod Type Actuator (Electric Piston) รุ่น Y43–Y65 ระยะชัก 50–700 มม. โหลดสูงสุด 110 กก. แม่นยำ ±0.01 มม. แทนกระบอกลม ขอใบเสนอราคาได้ที่ DRD')
        : ($isFujimac
            ? (dr_is_en()
                ? ('Genuine Japanese ' . $prodDisplayName . ' diaphragm air pump & aerator. ' . $prodDisplayAbout . ' In stock, ships in 1–2 business days from Duck Riders.')
                : ($product->id == 40 ? 'จำหน่ายปั๊มลมระบบไดอะแฟรม FujiMAC 40RⅡ (FujiMAC 40R2 / MAC40RII) เครื่องเติมอากาศคุณภาพสูง ผลิตในญี่ปุ่น จ่ายลม 40 L/min แรงดัน 12 kPa เสียงเงียบเพียง 32 dB ประหยัดไฟ 27W เหมาะสำหรับบ่อปลาคาร์ฟและบำบัดน้ำเสีย จัดส่งใน 1-2 วัน' : ('จำหน่ายปั๊มลมระบบไดอะแฟรม ' . $prodDisplayName . ' ' . $prodDisplayAbout . ' จัดส่งใน 1-2 วัน')))
            : ($isShirota
                ? mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($prodDisplayAbout ?: $prodDisplayDesc ?: $prodDisplayName))), 0, 160)
                : ($ichinenSeo
                    ? (dr_is_en() ? $ichinenSeo['desc_en'] : $ichinenSeo['desc_th'])
                    : mb_substr(trim(preg_replace('/\s+/', ' ', strip_tags($prodDisplayAbout ?: $prodDisplayDesc ?: $prodDisplayName))), 0, 160))));

    $seoKeywords = $isRodType
        ? 'Rod Type Actuator, Electric Piston Actuator, Electric Cylinder, กระบอกสูบไฟฟ้า, กระบอกสูบไฟฟ้าแทนกระบอกลม, TOYO Robotics, Y43, Y43D, Y43L, Y50, Y50D, Y50L, Y62, Y62D, Y62L, Y65, Y65D, Y65L, Ball Screw Actuator, Duck Riders'
        : ($isFujimac
            ? ($prodDisplayName . ', ' . $modelName . ', FujiMAC, Diaphragm Air Pump, Koi Pond Aerator, Duck Riders')
            : ($isShirota
                ? ($prodDisplayName . ', ' . $modelName . ', SHIROTA, ชิโรต้า, บล็อกลม, ด้ามฟรีลม, Made in Japan, Twin Hammer, Duck Riders')
                : ($ichinenSeo
                    ? $ichinenSeo['keywords']
                    : ($prodDisplayName . ', ' . $prodDisplayBrand . ', ' . $prodDisplayCategory . ', Duck Riders'))));

    $canonicalUrl = 'https://www.duckriders.co.th/product/' . ($product->id ?? 40);
    $typeFilterUrl = $isToyo
        ? '/products?type=toyo_robotics'
        : ($isFujimac
            ? '/products?type=fujimac'
            : ($isShirota
                ? '/products?type=shirota'
                : ($isIchinen
                    ? '/products?app=chemicals'
                    : (!empty($product->product_type_id) ? '/products?type=' . $product->product_type_id : '/products'))));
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
    @if($isIchinen)
    @php
        // Quote-only B2B products: use ItemPage + Thing (no Product/Offer without a real price)
        // to satisfy Google Search Console Product snippets guidelines without fake price=0.
        $ichinenIdentifiers = [
            ['@type' => 'PropertyValue', 'name' => 'SKU', 'value' => 'ICHINEN-' . $modelName],
            ['@type' => 'PropertyValue', 'name' => 'MPN', 'value' => $ichinenSeo['jip'] ?? $modelName],
        ];
        if (!empty($ichinenSeo['props'])) {
            foreach ($ichinenSeo['props'] as $pair) {
                $ichinenIdentifiers[] = [
                    '@type' => 'PropertyValue',
                    'name' => $pair[0],
                    'value' => $pair[1],
                ];
            }
        }
        $ichinenPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'ItemPage',
            '@id' => $canonicalUrl . '#webpage',
            'url' => $canonicalUrl,
            'name' => $prodDisplayName,
            'description' => $seoDescription,
            'inLanguage' => dr_is_en() ? 'en' : 'th',
            'primaryImageOfPage' => [
                '@type' => 'ImageObject',
                'url' => $primaryImgUrl,
            ],
            'about' => [
                '@type' => 'Thing',
                'name' => $prodDisplayName,
                'alternateName' => $ichinenSeo['alt_names'] ?? [$prodDisplayName, 'ICHINEN ' . $modelName],
                'description' => $seoDescription,
                'image' => $primaryImgUrl,
                'identifier' => $ichinenIdentifiers,
            ],
            'mentions' => [
                [
                    '@type' => 'Brand',
                    'name' => 'ICHINEN Chemicals',
                ],
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => 'Duck Riders Development Co., Ltd.',
                'url' => 'https://www.duckriders.co.th/',
            ],
        ];
    @endphp
    <script type="application/ld+json">{!! json_encode($ichinenPageSchema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
    @else
    <script type="application/ld+json">
    {
      "@context": "https://schema.org/",
      "@type": "Product",
      "name": "{{ $isToyo ? ($prodDisplayName . ' | TOYO Robotics') : ($isFujimac ? ($prodDisplayName . ' Diaphragm Air Pump') : $prodDisplayName) }}",
      @if($isRodType)
          "alternateName": ["Rod Type Actuator", "Electric Piston Actuator", "Electric Cylinder", "กระบอกสูบไฟฟ้า", "TOYO Y43", "TOYO Y50", "TOYO Y62", "TOYO Y65"],
          "sku": "TOYO-51",
          "mpn": "Y43-Y65 Series",
          "additionalProperty": [
            { "@type": "PropertyValue", "name": "Repeatability", "value": "±0.01 mm" },
            { "@type": "PropertyValue", "name": "Stroke Range", "value": "50–700 mm" },
            { "@type": "PropertyValue", "name": "Max Horizontal Payload", "value": "40–110 kg" },
            { "@type": "PropertyValue", "name": "Max Vertical Payload", "value": "12–33 kg" },
            { "@type": "PropertyValue", "name": "Max Rated Thrust", "value": "1,388 N (Y65)" },
            { "@type": "PropertyValue", "name": "AC Servo Motor Output", "value": "100W / 400W" },
            { "@type": "PropertyValue", "name": "Sub-Series Models", "value": "Y43, Y43D, Y43L, Y50, Y50D, Y50L, Y62, Y62D, Y62L, Y65, Y65D, Y65L" }
          ],
      @elseif($isToyo)
          "alternateName": ["{{ $prodDisplayName }}", "TOYO {{ $modelName }}", "TOYO Robotics {{ $prodDisplayName }}"],
          "sku": "TOYO-{{ $product->id ?? $modelName }}",
          "mpn": "{{ $modelName }}",
      @elseif($isFujimac)
          "alternateName": ["{{ $prodDisplayName }}", "FujiMAC {{ $modelName }}", "ปั๊มลม {{ $prodDisplayName }}", "เครื่องเติมอากาศ {{ $modelName }}"],
          "sku": "FUJIMAC-{{ $modelName }}",
          "mpn": "{{ $modelName }}",
      @elseif($isShirota)
          "alternateName": ["{{ $prodDisplayName }}", "SHIROTA {{ $modelName }}", "ชิโรต้า {{ $modelName }}"],
          "sku": "SHIROTA-{{ $modelName }}",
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
        "name": "{{ $isToyo ? 'TOYO Robotics' : ($isShirota ? 'SHIROTA' : ($prodDisplayBrand ?: 'FujiMAC')) }}"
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
    @endif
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
                        'a' => 'Yes. Rod Type electric piston cylinders match compact pneumatic form factors while offering multi-point positioning (±0.01 mm repeatability), programmable speed/force control, and zero compressed-air consumption.'
                    ],
                    [
                        'q' => 'What stroke lengths and payload capacities are supported across Y43–Y65?',
                        'a' => 'Standard strokes range from 50 mm to 700 mm depending on series: Y43 (50–500 mm, 40 kg horizontal, 854 N), Y50 (50–300 mm, 30 kg, 341 N), Y62 (50–700 mm, 100 kg, 1,156 N; Y62L up to 500 mm), and Y65 (50–500 mm, 110 kg, 1,388 N).'
                    ],
                    [
                        'q' => 'What is the difference between Y43, Y50, Y62, Y65 and suffixes D / L?',
                        'a' => 'The number indicates body frame class and motor power (Y43/Y50: 100W; Y62/Y65: 400W heavy duty). Suffixes denote motor layout: no suffix = direct inline, D = bottom parallel folded motor, L = left-side parallel folded motor for tight spaces.'
                    ],
                    [
                        'q' => 'What controllers or PLCs work with Rod Type Actuators?',
                        'a' => 'Compatible with TOYO controllers or standard Servo/Stepping drives connected to PLCs via Pulse/Dir, I/O, or Fieldbus protocols (Modbus, CC-Link, EtherCAT).'
                    ],
                    [
                        'q' => 'How can I request 2D/3D CAD files or engineering sizing from DRD?',
                        'a' => 'Send your payload, horizontal/vertical mounting orientation, stroke, and cycle time via Request Quote (/request-quote?product_id=51) or LINE @duckriders for free sizing support and CAD models.'
                    ],
                ],
                55 => [
                    [
                        'q' => 'What is the max torque and bolt capacity of SHIROTA TSW-416P?',
                        'a' => 'SHIROTA TSW-416P (1/2" square drive) delivers up to 450 Nm max torque, supports M18 bolts, spins at 8,000 rpm CW / 8,500 rpm CCW, and weighs just 1.1 kg with a Twin Hammer mechanism.'
                    ],
                    [
                        'q' => 'What air inlet and air hose size does TSW-416P require?',
                        'a' => 'It uses an NPT 1/4 air inlet and recommends a 3/8" (9.5 mm) air hose for optimal airflow.'
                    ],
                ],
                56 => [
                    [
                        'q' => 'How does SHIROTA TSW-418P compare to TSW-416P?',
                        'a' => 'TSW-418P delivers nearly double the max torque at 850 Nm (supporting up to M20 bolts) while staying lightweight at 1.8 kg with low noise, low kickback, and the same Twin Hammer durability.'
                    ],
                    [
                        'q' => 'What air inlet and hose size should I use with TSW-418P?',
                        'a' => 'It uses an NPT 1/4 air inlet with a 3/8" (9.5 mm) air hose, rated speed CW 8,000 rpm / CCW 8,500 rpm.'
                    ],
                ],
                57 => [
                    [
                        'q' => 'What jobs is SHIROTA TSW-624P (3/4") designed for?',
                        'a' => 'TSW-624P delivers 1,650 Nm heavy-duty torque (up to M24 bolts) at only 3.3 kg—ideal for medium truck tires, heavy engine service, construction, bridges, marine, and industrial machinery.'
                    ],
                    [
                        'q' => 'What air hose size is recommended for TSW-624P?',
                        'a' => 'Use a 1/2" (12.7 mm) air hose with its NPT 1/4 air inlet to ensure full torque output.'
                    ],
                ],
                58 => [
                    [
                        'q' => 'What are the key specs of the SHIROTA TSR-320 3/8" air ratchet?',
                        'a' => 'TSR-320 measures 165 mm long, weighs 0.50 kg, delivers 0–25 Nm torque at 250 rpm, consumes 0.35 m³/min of air, and uses a 1/4 PT air inlet with a 3/8" (9.5 mm) air hose.'
                    ],
                ],
                59 => [
                    [
                        'q' => 'What are the key specs of the SHIROTA TSR-480 1/2" air ratchet?',
                        'a' => 'TSR-480 measures 263 mm long, weighs 1.16 kg, delivers 0–85 Nm torque at 160 rpm, consumes 0.45 m³/min of air, and uses a 1/4 PT air inlet with a 3/8" (9.5 mm) air hose.'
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
                        'a' => 'ได้ครับ Rod Type Actuator (Electric Piston / กระบอกสูบไฟฟ้า) ออกแบบมาให้ใช้แทนกระบอกลมเดิมได้ทันที แต่เหนือกว่าตรงที่ควบคุมตำแหน่งหยุดได้หลายจุด แม่นยำซ้ำ ±0.01 มม. ปรับความเร็วและแรงกดได้ และไม่ต้องใช้ปั๊มลม'
                    ],
                    [
                        'q' => 'Rod Type Actuator รุ่น Y43–Y65 รองรับระยะชักและน้ำหนักสูงสุดเท่าไร?',
                        'a' => 'รองรับระยะชัก 50–700 มม. และโหลดแนวราบสูงสุด 30–110 กก. ตามซีรีส์: Y43 (50–500 มม., 40 กก., 854 N), Y50 (50–300 มม., 30 กก., 341 N), Y62 (50–700 มม., 100 กก., 1,156 N; Y62L สูงสุด 500 มม.), และ Y65 (50–500 มม., 110 กก., 1,388 N)'
                    ],
                    [
                        'q' => 'รุ่น Y43, Y50, Y62, Y65 ต่างกันอย่างไร และรหัสท้าย D / L หมายถึงอะไร?',
                        'a' => 'ตัวเลขแสดงขนาดโครงสร้างและกำลังมอเตอร์ (Y43/Y50 ใช้ 100W; Y62/Y65 ใช้ 400W สำหรับโหลดหนัก) ส่วนรหัสท้ายบอกการจัดวางมอเตอร์: ไม่มีรหัสท้าย = ต่อตรง (Inline), D = พับขนานด้านล่าง, L = พับขนานด้านข้างสำหรับพื้นที่ติดตั้งจำกัด'
                    ],
                    [
                        'q' => 'ต้องใช้อุปกรณ์ควบคุมอะไรร่วมกับ Rod Type Actuator?',
                        'a' => 'สามารถใช้งานร่วมกับคอนโทรลเลอร์ของ TOYO หรือ Servo/Stepping Drive ที่เชื่อมต่อกับ PLC ผ่านสัญญาณ Pulse, I/O หรือ Fieldbus (เช่น Modbus, CC-Link, EtherCAT) ได้อย่างสะดวก'
                    ],
                    [
                        'q' => 'สามารถขอไฟล์ 2D/3D CAD และให้ทีมวิศวกร DRD ช่วยคำนวณเลือกขนาด (Sizing) ได้อย่างไร?',
                        'a' => 'ส่งข้อมูลน้ำหนักชิ้นงาน ทิศทางติดตั้ง (แนวนอน/แนวตั้ง) ระยะชัก และ Cycle Time ผ่านหน้าขอใบเสนอราคา (/request-quote?product_id=51), โทร 02-103-4404 หรือ LINE @duckriders เพื่อให้ทีมวิศวกรช่วยเลือกขนาดและส่งไฟล์ CAD ให้ฟรีครับ'
                    ],
                ],
                55 => [
                    [
                        'q' => 'บล็อกลม 4 หุน SHIROTA TSW-416P มีแรงบิดและขนาดสกรูเท่าไร?',
                        'a' => 'SHIROTA TSW-416P (ขนาดแกน 1/2") ให้แรงบิดสูงสุด 450 Nm รองรับสกรู M18 ความเร็วรอบหมุนขวา 8,000 rpm / หมุนซ้าย 8,500 rpm น้ำหนักเบาเพียง 1.1 kg ด้วยระบบ Twin Hammer'
                    ],
                    [
                        'q' => 'TSW-416P ใช้ช่องลมและสายลมขนาดใด?',
                        'a' => 'ขนาดช่องลม NPT 1/4 และแนะนำให้ใช้สายลมขนาด 3/8" (9.5 mm) เพื่อการจ่ายลมที่เต็มประสิทธิภาพ'
                    ],
                ],
                56 => [
                    [
                        'q' => 'บล็อกลม SHIROTA TSW-418P ต่างจาก TSW-416P อย่างไร?',
                        'a' => 'TSW-418P ให้แรงบิดสูงถึง 850 Nm รองรับสกรู M20 (สูงกว่า TSW-416P ที่ 450 Nm) แต่น้ำหนักยังเบาเพียง 1.8 kg เสียงเงียบ และแรงสะบัดต่ำด้วยระบบ Twin Hammer'
                    ],
                    [
                        'q' => 'TSW-418P ใช้ช่องลมและสายลมขนาดใด?',
                        'a' => 'ขนาดช่องลม NPT 1/4 และใช้สายลมขนาด 3/8" (9.5 mm) ความเร็วรอบหมุนขวา 8,000 rpm / ซ้าย 8,500 rpm'
                    ],
                ],
                57 => [
                    [
                        'q' => 'บล็อกลม 6 หุน SHIROTA TSW-624P เหมาะกับงานประเภทใด?',
                        'a' => 'เหมาะกับงานหนักที่ต้องการแรงบิดสูงถึง 1,650 Nm รองรับสกรู M24 เช่น ยางรถบรรทุก เครื่องยนต์ขนาดใหญ่ งานก่อสร้าง สะพาน เรือ และเครื่องจักรอุตสาหกรรม โดยน้ำหนักเพียง 3.3 kg'
                    ],
                    [
                        'q' => 'TSW-624P ควรใช้สายลมขนาดเท่าไร?',
                        'a' => 'แนะนำสายลมขนาด 1/2" (12.7 mm) ต่อเข้ากับช่องลม NPT 1/4 เพื่อให้ได้แรงบิดเต็มกำลัง'
                    ],
                ],
                58 => [
                    [
                        'q' => 'ด้ามฟรีลม 3/8" SHIROTA TSR-320 มีสเปกสำคัญอะไรบ้าง?',
                        'a' => 'ความยาว 165 mm น้ำหนัก 0.50 kg แรงบิดสูงสุด 0-25 Nm ความเร็วรอบ 250 rpm ช่องลม 1/4 PT สายลม 3/8" (9.5 mm) ปริมาณลม 0.35 m³/min ขนาดกะทัดรัดเข้าพื้นที่แคบง่าย'
                    ],
                ],
                59 => [
                    [
                        'q' => 'ด้ามฟรีลม 1/2" SHIROTA TSR-480 มีสเปกสำคัญอะไรบ้าง?',
                        'a' => 'ความยาว 263 mm น้ำหนัก 1.16 kg แรงบิดสูงสุด 0-85 Nm ความเร็วรอบ 160 rpm ช่องลม 1/4 PT สายลม 3/8" (9.5 mm) ปริมาณลม 0.45 m³/min ทนทานสูง อายุการใช้งานยาวนาน'
                    ],
                ],
            ];
        }
        $ichinenFaqsTh = [
            60 => [
                [
                    'q' => 'ICHINEN 000107 RUST JET ใช้กับอุปกรณ์ไฟฟ้าได้ไหม?',
                    'a' => 'ใช้ได้ครับ ICHINEN 000107 (JIP107) RUST JET ไม่รบกวนการนำไฟฟ้าของหน้าสัมผัส เหมาะสำหรับป้องกันสนิมและไล่ความชื้นบนแบตเตอรี่ มอเตอร์ อุปกรณ์สื่อสาร และชุดสายไฟ โดยสร้างฟิล์มบาง 2–3 µm ที่ล้างออกได้ด้วย Parts Cleaner'
                ],
                [
                    'q' => 'สเปรย์กันสนิม RUST JET 000107 ป้องกันสนิมได้นานเท่าไร?',
                    'a' => 'RUST JET ป้องกันสนิมในอาคารได้นานกว่า 24 เดือน ผ่านการทดสอบพ่นเกลือ (Salt Spray Test) มากกว่า 120 ชั่วโมง และใช้งานได้ที่อุณหภูมิ −10 ถึง 120 °C'
                ],
            ],
            61 => [
                [
                    'q' => 'ICHINEN 000115 STAINLESS CUT F ต่างจากน้ำมันตัดกลึงทั่วไปอย่างไร?',
                    'a' => 'STAINLESS CUT F (000115 / JIP115) เป็นสูตรไร้คลอรีน (Chlorine-Free) ไม่มีกลิ่นฉุนกำมะถัน ลดควันและละอองน้ำมัน ไม่เสี่ยงเกิดไดออกซิน และรองรับเหล็ก สเตนเลส อะลูมิเนียม และไทเทเนียม พร้อมค่าแรงเชื่อมติด (Weld Load) 3,089 N'
                ],
                [
                    'q' => '000115 บรรจุกี่กระป๋องต่อลัง และมีราคาหน้าเว็บไหม?',
                    'a' => 'ขนาด 420 ml บรรจุ 24 กระป๋องต่อลัง (6 กระป๋อง × 4 กล่อง) จำหน่ายแบบขอใบเสนอราคา (Request a Quote) ติดต่อ Duck Riders เพื่อรับราคาพิเศษสำหรับองค์กร'
                ],
            ],
            62 => [
                [
                    'q' => 'ICHINEN 000117 ELECTRIC PARTS CLEANER ฉีดตอนมีไฟเข้าได้ไหม?',
                    'a' => 'ไม่ได้ครับ เนื่องจากเป็นสารตัวทำละลายไวไฟ ต้องปิดสวิตช์และตัดไฟก่อนฉีดล้างแผงวงจรหรือหน้าสัมผัสทุกครั้ง แล้วรอให้น้ำยาระเหยแห้งสนิทก่อนเปิดใช้งาน'
                ],
                [
                    'q' => 'สเปรย์ล้างแผงวงจร 000117 ปลอดภัยต่อพลาสติกและยางหรือไม่?',
                    'a' => 'สูตรแห้งเร็วของ ICHINEN 000117 มีผลกระทบน้อยต่อพลาสติก เรซิน และยางส่วนใหญ่ อีกทั้งหัวฉีดเป็นแบบ 2-Way และพ่นกลับหัวได้ (Bottom-Up Spray OK) แต่ควรทดสอบในจุดลับตาก่อนใช้กับเรซินบางชนิด'
                ],
            ],
            63 => [
                [
                    'q' => 'ICHINEN 000141 MICRO CHECK CLEANER ใช้ในขั้นตอนใดของการตรวจหารอยร้าว NDT?',
                    'a' => 'ใช้ในขั้นตอนที่ 1 (ทำความสะอาดคราบน้ำมันก่อนพ่นน้ำยาแทรกซึม) และขั้นตอนที่ 3 (ชุบผ้าเช็ดน้ำยาสีแดงส่วนเกินออก) โดยต้องใช้คู่กับ 000143 (Penetrating) และ 000145 (Development)'
                ],
                [
                    'q' => 'ชุด Micro Check ตรวจจับรอยร้าวละเอียดได้ขนาดเท่าไร?',
                    'a' => 'ตรวจจับรอยร้าวและตามดที่มองไม่เห็นด้วยตาเปล่าได้ละเอียดถึงความกว้าง 1 µm และความลึก 10 µm ที่อุณหภูมิ 10–50 °C โดยไม่กัดกร่อนอะลูมิเนียมอัลลอยและแมกนีเซียมอัลลอย'
                ],
            ],
            64 => [
                [
                    'q' => 'ICHINEN 000143 MICRO CHECK PENETRATING SOLUTION ต้องทิ้งไว้นานกี่นาที?',
                    'a' => 'หลังฉีดพ่นน้ำยาสีแดง 000143 ลงบนผิวชิ้นงานที่ล้างสะอาดแล้ว ให้ทิ้งไว้ประมาณ 5–6 นาทีเพื่อให้น้ำยาแทรกซึมเข้าสู่รอยร้าว จากนั้นเช็ดส่วนเกินออกด้วย 000141 แล้วพ่น 000145 เพื่อแสดงผล'
                ],
                [
                    'q' => '000143 ใช้ได้กับวัสดุอะไรบ้าง?',
                    'a' => 'ใช้ได้กับโลหะทุกชนิด (เหล็ก สเตนเลส อะลูมิเนียม แมกนีเซียมอัลลอย) รวมถึงแก้วและเซรามิก ที่อุณหภูมิใช้งาน 0–80 °C'
                ],
            ],
            65 => [
                [
                    'q' => 'ICHINEN 000145 MICRO CHECK DEVELOPMENT SOLUTION ผ่านมาตรฐานใด?',
                    'a' => 'ผ่านมาตรฐานการทดสอบความไว JIS Z 2343-2 (Level 2) เมื่อแห้งจะเป็นฟิล์มผงสีขาว ช่วยดูดซับน้ำยาสีแดง (000143) ออกจากรอยร้าวให้เห็นเส้นและจุดสีแดงคมชัดทั้งในและนอกอาคาร'
                ],
                [
                    'q' => 'วิธีเตรียมกระป๋อง 000145 ก่อนฉีดพ่นทำอย่างไร?',
                    'a' => 'เขย่ากระป๋องให้ลูกเหล็กผสมด้านในเคลื่อนที่สม่ำเสมอประมาณ 30 วินาที แล้วฉีดพ่นบางๆ ให้ทั่วพื้นผิวทดสอบที่อุณหภูมิ 0–50 °C'
                ],
            ],
            66 => [
                [
                    'q' => 'ICHINEN 000186 DRY LUBRICANT เหมาะกับงานอะไร?',
                    'a' => 'เหมาะสำหรับหล่อลื่นชิ้นส่วนพลาสติก ยาง รางเลื่อน กลอนประตู บานพับ และลดเสียงดังของสายพาน V-belt โดยสร้างฟิล์มแห้ง PTFE ที่ไม่เหนียวเหนอะหนะและไม่จับฝุ่น ทนความร้อนได้ถึง 250 °C'
                ],
                [
                    'q' => '000186 มีค่าสัมประสิทธิ์แรงเสียดทานและขนาดบรรจุเท่าไร?',
                    'a' => 'มีค่าสัมประสิทธิ์แรงเสียดทาน 0.04–0.07 (Pendulum method) ขนาดกระป๋อง 65 ml บรรจุ 48 กระป๋องต่อลัง (12 กระป๋อง × 4 กล่อง)'
                ],
            ],
            67 => [
                [
                    'q' => 'ICHINEN 000598 PARTS & BRAKE CLEANER 840 ต่างจาก 000600 NX600 อย่างไร?',
                    'a' => 'ทั้งคู่เป็นกระป๋องจัมโบ้ 840 ml พ่นกลับหัวได้ โดย 000598 (30 กระป๋อง/ลัง) เน้นความคุ้มค่างานทั่วไป พลังล้าง 2/3 และ PRTR ไม่เข้าข่าย ส่วน 000600 NX600 (24 กระป๋อง/ลัง) เน้นพลังล้างสูงสุด 3/3 สำหรับคราบน้ำมันฝังแน่น'
                ],
                [
                    'q' => 'สเปรย์ล้างเบรก 000598 ใช้กับชิ้นส่วนใดได้บ้าง?',
                    'a' => 'ใช้ล้างชุดเบรกรถยนต์และโฟล์คลิฟท์ แม่พิมพ์ ตลับลูกปืน ชุดเกียร์ โซ่ อุปกรณ์ไฮดรอลิก และชิ้นส่วนโลหะทั่วไป โดยไม่กัดกร่อนโลหะและมีความเป็นพิษต่ำ'
                ],
            ],
            68 => [
                [
                    'q' => 'ICHINEN 000600 NX600 SUPER-MAX มีพลังทำความสะอาดระดับใด?',
                    'a' => 'NX600 SUPER-MAX (000600) มีพลังทำความสะอาดระดับสูงสุด 3 ดาว (★★★) ในซีรีส์ Parts & Brake Cleaner ของ ICHINEN บรรจุ 840 ml (24 กระป๋อง/ลัง) พ่นกลับหัวได้ และขจัดคราบน้ำมัน/จาระบีฝังแน่นได้รวดเร็ว'
                ],
                [
                    'q' => 'สั่งซื้อ ICHINEN 000600 แบบยกลังหรือขอใบเสนอราคาอย่างไร?',
                    'a' => 'คลิกปุ่มขอใบเสนอราคาบนหน้าสินค้านี้เพื่อไปที่ฟอร์ม /request-quote หรือติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษสำหรับการสั่งซื้อจำนวนมากและยกลัง'
                ],
            ],
        ];
        $ichinenFaqsEn = [
            60 => [
                [
                    'q' => 'Is ICHINEN 000107 RUST JET safe for electrical contacts?',
                    'a' => 'Yes. ICHINEN 000107 (JIP107) RUST JET does not interfere with electrical contacts, making it ideal for batteries, motors, communication gear, and complex wiring. Its 2–3 µm oil film can be removed easily with a parts cleaner.'
                ],
                [
                    'q' => 'How long does RUST JET 000107 protect metal indoors?',
                    'a' => 'It delivers over 24 months of indoor rust prevention, passes >120 hours of salt spray testing, and operates between −10 and 120 °C.'
                ],
            ],
            61 => [
                [
                    'q' => 'What makes ICHINEN 000115 STAINLESS CUT F different from standard cutting oil?',
                    'a' => 'It is a chlorine-free, sulfur-odor-free aerosol cutting lubricant (3,089 N weld load) that significantly reduces oil mist and smoke while protecting tools on steel, stainless steel, aluminum, and titanium.'
                ],
                [
                    'q' => 'What is the carton packing and pricing for 000115?',
                    'a' => 'Each 420 ml can packs 24 cans per carton (6 × 4 boxes). Pricing is Request-a-Quote only—submit the quote form at Duck Riders for B2B volume pricing.'
                ],
            ],
            62 => [
                [
                    'q' => 'Can ICHINEN 000117 Electric Parts Cleaner be sprayed on live circuits?',
                    'a' => 'No. It is a flammable quick-drying solvent—always power off and de-energize equipment first, then allow complete evaporation before restoring power.'
                ],
                [
                    'q' => 'Is 000117 safe on plastics and rubbers?',
                    'a' => 'It is formulated for minimal impact on most resins and rubbers, includes a 2-way nozzle, and supports inverted spraying (Bottom-Up OK). Spot-test sensitive plastics first.'
                ],
            ],
            63 => [
                [
                    'q' => 'Which NDT steps use ICHINEN 000141 Micro Check Cleaner?',
                    'a' => 'It is used in Step 1 (pre-cleaning oil and dirt) and Step 3 (wiping away excess red penetrant) together with 000143 (Penetrating) and 000145 (Development).'
                ],
                [
                    'q' => 'What flaw size can the Micro Check PT system detect?',
                    'a' => 'The full 3-product system detects microscopic cracks and pinholes down to 1 µm wide and 10 µm deep at 10–50 °C without corroding aluminum or magnesium alloys.'
                ],
            ],
            64 => [
                [
                    'q' => 'How long should ICHINEN 000143 red penetrant dwell before wiping?',
                    'a' => 'Allow 5–6 minutes dwell time after spraying on a clean surface so the red dye penetrates micro-cracks, then wipe excess with 000141 and apply 000145 developer.'
                ],
                [
                    'q' => 'Which materials can 000143 inspect?',
                    'a' => 'It works on ferrous, non-ferrous, magnetic, and non-magnetic metals as well as ceramics and glass at 0–80 °C.'
                ],
            ],
            65 => [
                [
                    'q' => 'What standard does ICHINEN 000145 Micro Check Developer meet?',
                    'a' => 'It conforms to JIS Z 2343-2 (Level 2) inspection sensitivity, drying to a white powder coat that draws trapped red penetrant out of flaws via capillary action.'
                ],
                [
                    'q' => 'How should 000145 be prepared before spraying?',
                    'a' => 'Shake the can thoroughly for about 30 seconds until the mixing ball rattles freely, then apply a thin even coat at 0–50 °C.'
                ],
            ],
            66 => [
                [
                    'q' => 'Where is ICHINEN 000186 PTFE Dry Lubricant best used?',
                    'a' => 'It excels on plastic gears, rubber parts, door locks, hinges, oil-seal assembly, and V-belt squeak elimination—leaving a dry, non-sticky PTFE film heat resistant to 250 °C.'
                ],
                [
                    'q' => 'What are its friction coefficient and carton packing?',
                    'a' => 'Friction coefficient is 0.04–0.07 (pendulum method). Packed as 65 ml cans, 48 cans per carton (12 × 4 boxes).'
                ],
            ],
            67 => [
                [
                    'q' => 'How does ICHINEN 000598 compare with 000600 NX600?',
                    'a' => 'Both are 840 ml jumbo cans with inverted spray capability. 000598 (30 cans/carton) is the economical everyday cleaner (2/3 cleaning power, PRTR Not Applicable), whereas 000600 NX600 (24 cans/carton) delivers maximum 3/3 cleaning power for heavy grease.'
                ],
                [
                    'q' => 'What equipment can 000598 clean?',
                    'a' => 'Use it on automotive/forklift brake assemblies, molds, bearings, gearboxes, chains, hydraulic units, and precision metal parts.'
                ],
            ],
            68 => [
                [
                    'q' => 'How strong is ICHINEN 000600 NX600 SUPER-MAX?',
                    'a' => 'It carries ICHINEN’s top 3/3 cleaning power rating in the Parts & Brake Cleaner range, packaged in 840 ml jumbo cans (24 cans/carton) with inverted spray support.'
                ],
                [
                    'q' => 'How can I request a quote for bulk or carton orders of 000600?',
                    'a' => 'Click Request Quote on this page to open /request-quote or contact Duck Riders directly for B2B carton pricing and local stock.'
                ],
            ],
        ];
        $productFaqsMap = $productFaqsMap + (dr_is_en() ? $ichinenFaqsEn : $ichinenFaqsTh);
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
                                alt="{{ $isFujimac ? ($product->name . ' ปั๊มลมไดอะแฟรม เครื่องเติมอากาศ') : ($ichinenSeo ? (dr_is_en() ? $ichinenSeo['alt_img_en'] : $ichinenSeo['alt_img_th']) : ($product->name ?? 'Product Image')) }}">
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
                        @if($isIchinen)
                        <p class="price">
                            <span class="badge p-2"
                                style="font-size: 1.05em; background-color: #fff4eb; color: #c9681e; border: 1px solid #ffd2ad;">
                                <i class="ion-ios-paper mr-1"></i>{{ __('catalog.products.quote_only_label') }}
                            </span>
                        </p>
                        @elseif(!$isToyo)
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
                            @if(!$isToyo && !$isIchinen)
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
                            @elseif($isIchinen)
                                <div class="col-md-12 mt-2">
                                    <div class="p-2 px-3 rounded border" style="background: #fff7ed; border-left: 4px solid #c9681e !important; font-size: 0.9rem;">
                                        <div class="mb-1">
                                            <a href="/products?app=chemicals" style="color: #c9681e; font-weight: 700; text-decoration: underline;">
                                                {{ dr_is_en() ? '← View all 9 ICHINEN Maintenance Chemicals' : '← ดูสินค้าเคมีภัณฑ์ ICHINEN ทั้งหมด (9 รุ่น)' }}
                                            </a>
                                        </div>
                                        @if(!empty($ichinenSeo['related']))
                                            <div class="mt-1 pt-1" style="border-top: 1px dashed #fed7aa;">
                                                <strong class="text-dark">{{ dr_is_en() ? 'Companion products:' : 'สินค้าที่ควรใช้ร่วมกัน / เปรียบเทียบ:' }}</strong>
                                                <div class="d-flex flex-wrap mt-1" style="gap: 8px;">
                                                    @foreach($ichinenSeo['related'] as $relId)
                                                        @if(isset($ichinenSeoMap[$relId]))
                                                            <a href="/product/{{ $relId }}" class="badge badge-light border p-2" style="color: #1e293b; font-weight: 600;">
                                                                {{ $ichinenSeoMap[$relId]['sku'] }} ({{ $ichinenSeoMap[$relId]['jip'] }}) →
                                                            </a>
                                                        @endif
                                                    @endforeach
                                                </div>
                                            </div>
                                        @endif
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
				<span style="padding: 3px 10px; border-radius: 9999px; background: {{ $isIchinen ? '#fff4eb' : '#dae6d8' }}; color: {{ $isIchinen ? '#c9681e' : '#3f493f' }}; font-size: 11px; font-weight: 600;">
					{{ $isIchinen ? __('catalog.products.quote_only_label') : ($isNoPrice ? ($isToyo ? __('catalog.products.mp_thai_stock') : __('catalog.products.mp_ship_short')) : number_format($product->sale_price, 2) . ' ' . __('frontend.common.thb')) }}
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
