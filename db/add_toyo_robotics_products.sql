-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มข้อมูลสินค้า (TOYO Robotics)
-- วัตถุประสงค์: เพิ่ม product_type (18), product_brand (61) และรายการสินค้า Electric Actuator ของ TOYO
-- =====================================================================
-- SQL Dump for TOYO Robotics Products in phpMyAdmin
-- Database: `duckri_db`

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- 1. Ensure Product Type (18) and Brand (61)
INSERT INTO `product_type` (`id`, `name`) VALUES
(18, 'TOYO Robotics')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

INSERT INTO `product_brand` (`id`, `name`) VALUES
(61, 'TOYO Robotics')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- 2. Insert / Update Product Categories (99 - 104)
INSERT INTO `product_category` (`id`, `product_type_id`, `name`) VALUES
(99, 18, 'GTH Series'),
(100, 18, 'ETH Series'),
(101, 18, 'Rod Type Actuator'),
(102, 18, 'ETB Series'),
(103, 18, 'CGTH Series'),
(104, 18, 'CHG2 Series')
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `name` = VALUES(`name`);

-- 3. Insert / Update Products (49 - 54)
INSERT INTO `product` (`id`, `product_type_id`, `product_category_id`, `product_brand_id`, `name`, `amount_units`, `model_name`, `original_price`, `sale_price`, `about`, `description`, `status`, `created_at`, `updated_at`) VALUES
(49, 18, 99, 61, 'GTH Series Ball Screw Actuator', 10, 'GTH Series', 0, 0, 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก', '<div class="toyo-product-details gth-details">
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-primary font-weight-bold mb-3"><i class="ion-ios-cube mr-2"></i>ภาพรวม TOYO GTH Series (GTH Series Overview)</h4>
            <p class="lead" style="font-size: 1.05rem; line-height: 1.8;">
                <strong>TOYO GTH Series</strong> คือแอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูระดับอุตสาหกรรม (Industrial-Grade Linear Actuator) ที่ได้รับการออกแบบขึ้นเพื่อเครื่องจักรอัตโนมัติที่ต้องการความแม่นยำสูง รองรับงานหนัก และมีความทนทานเป็นเลิศ ด้วยนวัตกรรมการผสานรางสไลด์เข้ากับตัวเรือนอะลูมิเนียมชิ้นเดียว (Built-in Guideway) ช่วยลดความสูงและขนาดโดยรวม ทำให้กะทัดรัด รับแรงโมเมนต์ดัดได้รอบทิศทาง
            </p>
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-options text-primary mr-2"></i>รุ่นย่อยและโครงสร้างพิเศษ (Variants)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>รุ่น "S" (Bi-Parting Dual Carriage):</strong> ชุดสไลด์ 2 ตัว เคลื่อนที่สวนทางกันอย่างสัมพันธ์กันบนบอลสกรูเพลาเดียว เหมาะสำหรับงานแคลมป์จับยึดหรือจัดกึ่งกลางชิ้นงาน</li>
                            <li><strong>รุ่น "D" (Dual Carriage High-Payload):</strong> ติดตั้งชุดสไลด์ 2 ตัว เคลื่อนที่ไปในทิศทางเดียวกัน ขยายฐานรับแรง เพิ่มความสามารถในการรับน้ำหนักและโมเมนต์ดัดสูงขึ้นอย่างมาก</li>
                            <li><strong>รุ่น "K" (Rigid Steel Body):</strong> บอดี้ทำจากเหล็กกล้าทั้งชิ้น สำหรับงานที่ต้องการความแข็งเกร็งพิเศษ (Extra Rigidity) ต้านทานแรงสั่นสะเทือนสูง</li>
                            <li><strong>รุ่น "M" (Extended Stroke Supports):</strong> ติดตั้งชุดประคองเพลาบอลสกรูเคลื่อนที่แบบสิทธิบัตร ช่วยขยายระยะชักได้ยาวพิเศษโดยไม่เกิดการแกว่งสะบัด</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-checkmark-circle text-success mr-2"></i>จุดเด่นด้านสมรรถนะ (Core Highlights)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>ความแม่นยำการเคลื่อนที่ซ้ำ:</strong> ระดับสูงถึง <strong>±0.005 มม. (±5 µm)</strong></li>
                            <li><strong>ความเร็วสูงสุด:</strong> ได้ถึง <strong>2,000 มม./วินาที</strong></li>
                            <li><strong>แผ่นสแตนเลสกันฝุ่น:</strong> Stainless steel strip ป้องกันฝุ่นและสิ่งแปลกปลอมเข้าสู่รางสไลด์</li>
                            <li><strong>ความยืดหยุ่นของมอเตอร์:</strong> รองรับมอเตอร์ทุกแบรนด์ชั้นนำ (Mitsubishi, Panasonic, Yaskawa, Delta)</li>
                            <li><strong>การบำรุงรักษาง่าย:</strong> มีจุดเติมจาระบีจากภายนอกโดยไม่ต้องถอดชิ้นส่วน</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 border-left border-primary bg-light">
                <h6 class="font-weight-bold text-primary mb-1">การประยุกต์ใช้งานในอุตสาหกรรม (Applications):</h6>
                <p class="mb-0 text-muted">
                    ระบบประกอบชิ้นส่วนอิเล็กทรอนิกส์และเซมิคอนดักเตอร์, เครื่องจักรผลิตแบตเตอรี่ EV, เครื่องตรวจสอบชิ้นงานอัตโนมัติ (AOI System), ระบบหยิบวางชิ้นงานความเร็วสูง (High-Speed Pick & Place), อุตสาหกรรมยาและอุปกรณ์การแพทย์
                </p>
            </div>
        </div>
    </div>
</div>', 1, NOW(), NOW()),
(50, 18, 100, 61, 'ETH Series Ball Screw Actuator', 10, 'ETH Series', 0, 0, 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐาน TOYO ETH Series โครงสร้างทนทาน สำหรับงานประกอบและวางตำแหน่ง', '<div class="toyo-product-details eth-details">
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-primary font-weight-bold mb-3"><i class="ion-ios-cube mr-2"></i>ภาพรวม TOYO ETH Series (ETH Series Overview)</h4>
            <p class="lead" style="font-size: 1.05rem; line-height: 1.8;">
                <strong>TOYO ETH Series</strong> เป็นโมเดลแอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐานระดับสากล ได้รับการยอมรับในความคุ้มค่า ความทนทาน และเสถียรภาพในการทำงานต่อเนื่องในโรงงานอุตสาหกรรม เหมาะอย่างยิ่งสำหรับงานเลื่อนตำแหน่งและงานประกอบชิ้นส่วนทั่วไป
            </p>
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-cog text-primary mr-2"></i>คุณสมบัติเด่น (Key Features)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>ระบบขับเคลื่อนบอลสกรูความแม่นยำสูง:</strong> ให้การเคลื่อนที่ที่นุ่มนวล แม่นยำ และไร้เสียงรบกวน</li>
                            <li><strong>โครงสร้างอะลูมิเนียมชุบอโนไดซ์:</strong> ทนทานต่อการกัดกร่อน น้ำหนักเบาแต่แข็งแกร่ง</li>
                            <li><strong>ความแม่นยำการเคลื่อนที่ซ้ำ:</strong> <strong>±0.01 มม.</strong></li>
                            <li><strong>ระยะชัก (Stroke):</strong> ตั้งแต่ 50 ถึง 1,250 มม.</li>
                            <li><strong>รองรับโหลดสูงสุด:</strong> แนวนอน 120 กก. / แนวตั้ง 35 กก.</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-apps text-primary mr-2"></i>รูปแบบการติดตั้งมอเตอร์</h5>
                        <p style="line-height: 1.7;">
                            รองรับการติดตั้งมอเตอร์หลากหลายรูปแบบตามพื้นที่หน้างานจริง:
                        </p>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>แบบต่อตรง (Direct Inline)</li>
                            <li>แบบพับขนานซ้าย / ขวา (Parallel Left / Right)</li>
                            <li>แบบพับซ่อนด้านล่าง (Bottom Mounted)</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 border-left border-primary bg-light">
                <h6 class="font-weight-bold text-primary mb-1">การประยุกต์ใช้งานในอุตสาหกรรม:</h6>
                <p class="mb-0 text-muted">
                    ระบบประกอบและขันสกรูอัตโนมัติ, เครื่องจ่ายกาวและหยอดน้ำยา (Dispensing), เครื่องตัดและเลเซอร์มาร์คกิ้ง, งานบรรจุภัณฑ์และลำเลียงชิ้นงาน
                </p>
            </div>
        </div>
    </div>
</div>', 1, NOW(), NOW()),
(51, 18, 101, 61, 'Rod Type Actuator (Electric Piston Actuator)', 10, 'Rod Type Actuator', 0, 0, 'กระบอกสูบไฟฟ้าลิเนียร์แอคชูเอเตอร์แบบแท่งลูกสูบ Rod Type Actuator ระยะชัก 50-600 มม. รับน้ำหนักสูงสุด 40 กก.', '<div class="toyo-product-details rod-details">
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-primary font-weight-bold mb-3"><i class="ion-ios-cube mr-2"></i>Rod Type Actuator (Electric Piston Actuator)</h4>
            <div class="alert alert-light border p-3 mb-4" style="font-size: 1.0rem; line-height: 1.7;">
                <p class="mb-2"><strong>A rod type actuator</strong> is a type of linear actuator that converts rotational motion into linear motion. It typically consists of a rod or piston attached to a motor or other rotary actuator, which moves in and out of a cylindrical housing.</p>
                <p class="mb-0">The electric motor is connected to a lead screw drive mechanism. When the motor rotates, it drives the lead screw, converting the rotational motion into linear motion. The lead screw drive is attached to a rod or piston, which moves linearly as the lead screw rotates.</p>
            </div>

            <div class="p-3 bg-light rounded border mb-4">
                <h5 class="font-weight-bold text-dark mb-2">คำอธิบายการทำงาน (ภาษาไทย):</h5>
                <p class="mb-0" style="line-height: 1.8;">
                    <strong>กระบอกสูบไฟฟ้าแบบแท่งลูกสูบ (Rod Type Actuator / Electric Cylinder)</strong> ทำหน้าที่แปลงการเคลื่อนที่แบบหมุนของมอเตอร์เป็นการเคลื่อนที่เชิงเส้นแบบผลัก-ดึงในแนวแกน ผ่านกลไกบอลสกรูหรือลีดสกรูประสิทธิภาพสูง ให้แรงผลักที่คงที่ แม่นยำ และควบคุมตำแหน่งได้อย่างสมบูรณ์แบบ สามารถทดแทนกระบอกสูบลม (Pneumatic Cylinder) แบบเดิมได้อย่างมีประสิทธิภาพ ช่วยประหยัดพลังงาน ไม่ต้องใช้ระบบลมอัด และตั้งตำแหน่งหยุดได้ไม่จำกัด
                </p>
            </div>

            <div class="row">
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 bg-light p-3">
                        <h5 class="font-weight-bold text-primary"><i class="ion-ios-star mr-2"></i>Features (คุณสมบัติเด่น)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>Standard stroke <strong>50 - 600 mm.</strong></li>
                            <li>Maximum Payload upto <strong>40 Kg</strong></li>
                            <li>Motor max speed <strong>1200 rpm.</strong></li>
                            <li>Ensured repeatability of <strong>&plusmn; 0.01 mm.</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 bg-light p-3">
                        <h5 class="font-weight-bold text-success"><i class="ion-ios-construct mr-2"></i>Applications (การใช้งาน)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>Positioning:</strong> การวางและกำหนดตำแหน่งชิ้นงาน</li>
                            <li><strong>Pick and place:</strong> การหยิบและวางชิ้นงานความเร็วสูง</li>
                            <li><strong>Carrying:</strong> การยกและเคลื่อนย้ายอุปกรณ์</li>
                            <li><strong>Press fitting:</strong> งานอัดประกอบชิ้นส่วน (เพรสฟิตติ้ง)</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <div class="card h-100 border-0 bg-light p-3">
                        <h5 class="font-weight-bold text-info"><i class="ion-ios-business mr-2"></i>Industries (กลุ่มอุตสาหกรรม)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>Industrial robot industry (อุตสาหกรรมหุ่นยนต์)</li>
                            <li>TFT display manufacturing (ผลิตจอแสดงผล TFT)</li>
                            <li>Semi-conductor manufacturing (อุตสาหกรรมเซมิคอนดักเตอร์)</li>
                            <li>LED manufacturing (อุตสาหกรรมผลิตหลอด LED)</li>
                            <li>Material handling industry (ระบบลำเลียงและจัดการวัสดุ)</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>', 1, NOW(), NOW()),
(52, 18, 102, 61, 'ETB Series Belt Drive Actuators', 10, 'ETB Series', 0, 0, 'แอคชูเอเตอร์ระบบสายพานความเร็วสูง ระยะชักยาวพิเศษ TOYO ETB Series ความเร็วสูงสุด 5000 มม./วินาที', '<div class="toyo-product-details etb-details">
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-primary font-weight-bold mb-3"><i class="ion-ios-cube mr-2"></i>ภาพรวม TOYO ETB Series (ETB Series Overview)</h4>
            <p class="lead" style="font-size: 1.05rem; line-height: 1.8;">
                <strong>TOYO ETB Series</strong> คือแอคชูเอเตอร์ขับเคลื่อนด้วยสายพานไทม์มิ่งความเร็วสูง (High-Speed Belt Drive Actuator) ออกแบบมาสำหรับการลำเลียงและขนย้ายชิ้นงานในระยะชักยาวพิเศษ (Long-Stroke) ให้ความเร็วและอัตราเร่งสูง เพื่อลดรอบเวลาการผลิต (Cycle Time) สูงสุด
            </p>
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-speedometer text-primary mr-2"></i>สมรรถนะความเร็วและระยะชัก</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>ความเร็วสูงสุด:</strong> สูงถึง <strong>5,000 มม./วินาที (5 m/s)</strong></li>
                            <li><strong>ระยะชักยาวพิเศษ (Stroke):</strong> ขยายได้สูงสุดถึง <strong>5,000 มม. (5 เมตร)</strong></li>
                            <li><strong>ความแม่นยำในการเคลื่อนที่ซ้ำ:</strong> <strong>&plusmn;0.05 มม.</strong></li>
                            <li><strong>สายพานเสริมแรงใยเหล็ก:</strong> Polyurethane พร้อมแกน Steel cord ไร้ปัญหาการยืดตัว ทนแรงดึงสูง</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-cog text-primary mr-2"></i>จุดเด่นโครงสร้าง</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>ตัวเรือนอะลูมิเนียมคอมแพ็ค น้ำหนักเบาแต่ทนแรงบิดได้สูง</li>
                            <li>ลูกปืนและรางเลื่อนเกรดพรีเมียม เสียงเงียบขณะเคลื่อนที่ด้วยความเร็วสูง</li>
                            <li>รองรับโหลดแนวนอนสูงสุด 100 กิโลกรัม</li>
                            <li>สามารถประกอบเป็นระบบหลายแกน (Gantry / Cartesian Multi-axis) ได้สะดวกรวดเร็ว</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 border-left border-primary bg-light">
                <h6 class="font-weight-bold text-primary mb-1">การประยุกต์ใช้งานในอุตสาหกรรม:</h6>
                <p class="mb-0 text-muted">
                    ระบบพาเลทไทยซิ่งและจัดเรียงสินค้า (Palletizing), ระบบคัดแยกพัสดุในศูนย์กระจายสินค้า (Logistics & Sorting), ระบบลำเลียงชิ้นส่วนข้ามสถานีการผลิต (Inter-station transfer), เครื่องตัดและพ่นสีอัตโนมัติ
                </p>
            </div>
        </div>
    </div>
</div>', 1, NOW(), NOW()),
(53, 18, 103, 61, 'CGTH Series Motor Integrated Actuators', 10, 'CGTH Series', 0, 0, 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน', '<div class="toyo-product-details cgth-details">
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-primary font-weight-bold mb-3"><i class="ion-ios-cube mr-2"></i>ภาพรวม TOYO CGTH Series (CGTH Series Overview)</h4>
            <p class="lead" style="font-size: 1.05rem; line-height: 1.8;">
                <strong>TOYO CGTH Series</strong> เป็นลิเนียร์แอคชูเอเตอร์อัจฉริยะแบบ <strong>Motor Integrated</strong> ที่รวมมอเตอร์สเต็ปปิ้งระบบปิดลูป (Closed-Loop Stepper Motor) เอ็นโค้เดอร์ และไดร์ฟเวอร์ควบคุมไว้ในตัวเครื่องเดียว ประหยัดพื้นที่ในตู้ควบคุมไฟฟ้า ไม่ต้องเดินสายสัญญาณมอเตอร์ที่ซับซ้อน และติดตั้งใช้งานได้ทันที
            </p>
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-flash text-primary mr-2"></i>จุดเด่นระบบ Closed-Loop Integrated</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>ควบคุมแบบปิดลูป (Closed-Loop):</strong> ตรวจสอบตำแหน่งตลอดเวลา ไร้ปัญหาก้าวพลาด (No step-out)</li>
                            <li><strong>ประหยัดพื้นที่และสายไฟ:</strong> รวมมอเตอร์+ไดร์ฟเวอร์ในตัว ลดพื้นที่ตู้คอนโทรลได้กว่า 60%</li>
                            <li><strong>ความแม่นยำระดับไมครอน:</strong> การเคลื่อนที่ซ้ำ <strong>&plusmn;0.01 มม.</strong></li>
                            <li><strong>ควบคุมง่าย:</strong> รองรับสัญญาณ Pulse/Direction และการสั่งงานตำแหน่งล่วงหน้าผ่าน I/O หรือ Fieldbus</li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-cube text-primary mr-2"></i>โครงสร้างทางกล Built-in Guideway</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>รางสไลด์ลิเนียร์ไกด์หล่อรวมเป็นชิ้นเดียวกับฐาน ลดความสูงโครงสร้าง</li>
                            <li>แผ่นสแตนเลสครอบกันฝุ่น ป้องกันสิ่งสกปรกและละอองน้ำมัน</li>
                            <li>ความเร็วสูงสุด 1,000 มม./วินาที</li>
                            <li>มีขนาดบอดี้ให้เลือกหลากหลาย: CGTH3, CGTH4, CGTH5, CGTH8</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 border-left border-primary bg-light">
                <h6 class="font-weight-bold text-primary mb-1">การประยุกต์ใช้งานในอุตสาหกรรม:</h6>
                <p class="mb-0 text-muted">
                    เครื่องมือแพทย์และอุปกรณ์ห้องปฏิบัติการ, เครื่องทดสอบชิ้นส่วนอิเล็กทรอนิกส์ขนาดเล็ก, ระบบอัตโนมัติบนโต๊ะทำงาน (Desktop Automation), งานตรวจสอบคุณภาพผลิตภัณฑ์ (Vision Inspection)
                </p>
            </div>
        </div>
    </div>
</div>', 1, NOW(), NOW()),
(54, 18, 104, 61, 'CHG2 Series Electric Gripper', 10, 'CHG2 Series', 0, 0, 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.', '<div class="toyo-product-details chg2-details">
    <div class="card mb-4 border-0 shadow-sm">
        <div class="card-body">
            <h4 class="text-primary font-weight-bold mb-3"><i class="ion-ios-cube mr-2"></i>ภาพรวม TOYO CHG2 Series (CHG2 Series Overview)</h4>
            <div class="alert alert-info py-2 px-3 mb-3" style="font-size: 0.95rem;">
                <i class="ion-ios-information-circle mr-1"></i> สินค้าในกลุ่มกริปเปอร์ไฟฟ้าความเร็วสูง <strong>TOYO CHG2 Series</strong> (เฉพาะรุ่น CHG2)
            </div>
            <p class="lead" style="font-size: 1.05rem; line-height: 1.8;">
                <strong>TOYO CHG2 Series</strong> คือมือจับไฟฟ้าความเร็วสูง (High-Speed Angular Electric Gripper) ที่ได้รับการออกแบบเป็นพิเศษสำหรับงานหยิบจับชิ้นงานในสายการผลิตอัตโนมัติความเร็วสูง สามารถควบคุมแรงหนีบได้อย่างแม่นยำ ป้องกันชิ้นงานแตกหักเสียหาย น้ำหนักเบาเพียง 0.35 กิโลกรัม ช่วยลดภาระโหลดที่ปลายแขนหุ่นยนต์
            </p>
            
            <div class="row mt-4">
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-hand text-primary mr-2"></i>คุณสมบัติเด่นของ CHG2</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li><strong>การควบคุมแรงจับแม่นยำ (Precision Force Control):</strong> ปรับแรงจับได้ <strong>4.5 - 15 N</strong> (ปรับได้ละเอียดตั้งแต่ 30% ถึง 100%)</li>
                            <li><strong>ระยะการเปิด-ปิด (Stroke):</strong> <strong>30 มม.</strong></li>
                            <li><strong>ความแม่นยำการเคลื่อนที่ซ้ำ:</strong> <strong>&plusmn;0.05 มม.</strong></li>
                            <li><strong>ความถี่ในการทำงาน:</strong> สูงสุด 100 รอบต่อนาที (100 c.p.m.)</li>
                            <li><strong>น้ำหนักเบาเป็นพิเศษ:</strong> เพียง <strong>0.35 กก.</strong></li>
                        </ul>
                    </div>
                </div>
                <div class="col-md-6 mb-3">
                    <div class="p-3 bg-light rounded border h-100">
                        <h5 class="font-weight-bold text-dark"><i class="ion-ios-checkmark-circle text-success mr-2"></i>ข้อดีเหนือกว่ามือจับลม (Pneumatic)</h5>
                        <ul class="pl-3 mb-0" style="line-height: 1.8;">
                            <li>ไม่ต้องใช้ระบบปั๊มลมและท่อลม ไม่มีการรั่วซึมของลมหรือน้ำมันหล่อลื่น</li>
                            <li>ตรวจจับการจับชิ้นงานสำเร็จ (Grip Confirmation) ได้ในตัวโดยไม่ต้องติดตั้งเซนเซอร์ภายนอก</li>
                            <li>ปรับตำแหน่งการเปิด-ปิดและแรงจับได้ผ่านโปรแกรมสำหรับชิ้นงานที่หลากหลาย</li>
                            <li>เสียงเงียบขณะทำงาน เหมาะกับงานห้องคลีนรูมและห้องปฏิบัติการ</li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="mt-3 p-3 border-left border-primary bg-light">
                <h6 class="font-weight-bold text-primary mb-1">การประยุกต์ใช้งานในอุตสาหกรรม:</h6>
                <p class="mb-0 text-muted">
                    ติดตั้งที่ปลายแขนหุ่นยนต์อุตสาหกรรมและ Cobot, งานหยิบจับชิ้นส่วนอิเล็กทรอนิกส์และเลนส์ออปติก, การจัดการหลอดทดลองและภาชนะบรรจุภัณฑ์ยา, ระบบประกอบชิ้นส่วนขนาดเล็กที่มีความละเอียดอ่อน
                </p>
            </div>
        </div>
    </div>
</div>', 1, NOW(), NOW())
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `product_category_id` = VALUES(`product_category_id`),
  `product_brand_id` = VALUES(`product_brand_id`),
  `name` = VALUES(`name`),
  `amount_units` = VALUES(`amount_units`),
  `model_name` = VALUES(`model_name`),
  `original_price` = VALUES(`original_price`),
  `sale_price` = VALUES(`sale_price`),
  `about` = VALUES(`about`),
  `description` = VALUES(`description`),
  `status` = VALUES(`status`),
  `updated_at` = VALUES(`updated_at`);

-- 4. Clean and Insert Product Pictures for Products 49 - 54
DELETE FROM `product_picture` WHERE `product_id` IN (49, 50, 51, 52, 53, 54);

INSERT INTO `product_picture` (`product_id`, `type`, `name`) VALUES
(49, 1, 'GTH8@2x.webp'),
(49, 1, 'GTH.webp'),
(49, 1, 'GTH3@2x.webp'),
(49, 1, 'GTH4@2x.webp'),
(49, 1, 'GTH5@2x.webp'),
(49, 1, 'GTH12D@2x.webp'),
(49, 2, 'GTH3-30W.webp'),
(49, 2, 'GTH4-50W.webp'),
(49, 2, 'GTH5-100W.webp'),
(49, 2, 'GTH8-200W.webp'),
(49, 2, 'GTH12-400W.webp'),
(50, 1, 'ETH.webp'),
(50, 1, 'ETH13@2x.webp'),
(50, 1, 'ETH14@2x.webp'),
(50, 1, 'ETH17@2x.webp'),
(50, 1, 'ETH22@2x.webp'),
(50, 2, 'ETH13.webp'),
(50, 2, 'ETH14.webp'),
(50, 2, 'ETH17.webp'),
(50, 2, 'ETH22.webp'),
(51, 1, 'Y-SERIES.png'),
(51, 1, 'Y43.png'),
(51, 1, 'Y50.png'),
(51, 1, 'Y62.png'),
(51, 1, 'Y65.png'),
(51, 2, 'Y43.jpg'),
(51, 2, 'Y43D.jpg'),
(51, 2, 'Y43L.jpg'),
(51, 2, 'Y50.jpg'),
(51, 2, 'Y50D.jpg'),
(51, 2, 'Y50L.jpg'),
(51, 2, 'Y62.jpg'),
(51, 2, 'Y62D.jpg'),
(51, 2, 'Y62L.jpg'),
(51, 2, 'Y65.jpg'),
(51, 2, 'Y65D.jpg'),
(51, 2, 'Y65L.jpg'),
(52, 1, 'ETB14M@2x.webp'),
(52, 1, 'ETB10@2x.webp'),
(52, 1, 'ETB17M@2x.webp'),
(52, 1, 'ETB22M@2x.webp'),
(52, 2, 'ETB14M.webp'),
(52, 2, 'ETB17M.webp'),
(52, 2, 'ETB22M.webp'),
(53, 1, 'CGTH5@2x.webp'),
(53, 1, 'CGTH3@2x.webp'),
(53, 1, 'CGTH4@2x.webp'),
(53, 1, 'CGTH8@2x.webp'),
(53, 2, 'CGTH.webp'),
(53, 2, 'CGTH3.webp'),
(53, 2, 'CGTH4.webp'),
(53, 2, 'CGTH3Curves.webp'),
(53, 2, 'CGTH4Curves.webp'),
(53, 2, 'CGTH5Curves.webp'),
(53, 2, 'CGTH8Curves.webp'),
(54, 1, 'CHG2@2x.webp');

COMMIT;