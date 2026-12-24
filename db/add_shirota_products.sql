-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มข้อมูลสินค้า (SHIROTA Air Impact & Ratchet Wrenches)
-- วัตถุประสงค์: เพิ่ม product_type (19: SHIROTA พร้อม sidebar_style) และสินค้าบล็อกลม/ด้ามฟรีลม 5 รุ่น
-- ข้อควรระวัง: ต้องมีคอลัมน์ name_en และ sidebar_style จาก migration ก่อนรันสคริปต์นี้
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add SHIROTA Air Impact Wrench & Pneumatic Ratchet Wrench Products (TSW-416P, TSW-418P, TSW-624P, TSR-320, TSR-480)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

-- 1. Product Type (19: SHIROTA)
INSERT INTO `product_type` (`id`, `name`, `name_en`, `sidebar_style`) VALUES
(19, 'SHIROTA', 'SHIROTA', 'background: linear-gradient(90deg, #dbeafe 0%, #e0e7ff 50%, #fee2e2 100%) !important; color: #1a1a1a;')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`),
  `sidebar_style` = VALUES(`sidebar_style`);

-- 2. Product Brand (62: SHIROTA)
INSERT INTO `product_brand` (`id`, `name`, `name_en`) VALUES
(62, 'SHIROTA', 'SHIROTA')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`);

-- 3. Product Categories (105: Air Impact Wrench, 106: Air Ratchet Wrench)
INSERT INTO `product_category` (`id`, `product_type_id`, `name`, `name_en`) VALUES
(105, 19, 'บล็อกลม (Air Impact Wrench)', 'Air Impact Wrench'),
(106, 19, 'ด้ามฟรีลม (Air Ratchet Wrench)', 'Air Ratchet Wrench')
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`);

-- 4. Products (55 - 59)
INSERT INTO `product` (
  `id`, `product_type_id`, `product_category_id`, `product_brand_id`,
  `name`, `name_en`, `amount_units`, `model_name`, `original_price`, `sale_price`,
  `about`, `about_en`, `description`, `description_en`,
  `status`, `created_at`, `updated_at`
) VALUES
(
  55, 19, 105, 62,
  'SHIROTA TSW-416P บล็อกลม 4 หุน (1/2")',
  'SHIROTA TSW-416P 1/2" Air Impact Wrench',
  10, 'TSW-416P', 0, 0,
  'บล็อกลม 4 หุน (1/2") SHIROTA TSW-416P Made in Japan 100% ระบบ Twin Hammer (ค้อนคู่) แรงบิดสูงสุด 450 N-m รองรับน็อต M18 น้ำหนักเบาเพียง 1.1 kg เสียงเงียบ แรงสะบัดต่ำ',
  'Made-in-Japan 100% SHIROTA TSW-416P 1/2" Twin Hammer air impact wrench. Max torque 450 N-m, bolt capacity M18, ultra-lightweight 1.1 kg, low noise & low kickback.',
  '<div class="shirota-specification">
    <h3>SHIROTA TSW-416P บล็อกลม 4 หุน (1/2&quot;)</h3>
    <p>บล็อกลมคุณภาพสูงนำเข้าจากประเทศญี่ปุ่น (<strong>Made in Japan 100%</strong>) ขับเคลื่อนด้วยระบบ <strong>Twin Hammer (ค้อนคู่)</strong> ให้รอบการทำงานสูง แรงบิดสมดุลตลอดการใช้งาน น้ำหนักเบาพิเศษเพียง 1.1 kg ช่วยลดความเมื่อยล้าและลดแรงสะบัดต่อผู้ใช้งาน</p>
    <h5 class="mt-3">จุดเด่นและการใช้งาน</h5>
    <ul>
      <li>น้ำหนักเบาเป็นพิเศษ (1.1 kg) คล่องตัวสูง ใช้งานสะดวก</li>
      <li>แรงบิดสูงสุด 450 N-m รองรับขนาดน็อต M18</li>
      <li>เสียงรบกวนต่ำ แรงสะบัดผู้ใช้งานต่ำ</li>
      <li>เหมาะสำหรับงานติดตั้งล้อขนาดกลางและเล็ก รวมถึงงานประกอบหรือถอดแยกชิ้นส่วนเครื่องยนต์</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รุ่น (Model)</th><td>TSW-416P</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดแกนเพลา (Square Drive)</th><td>1/2&quot; (4 หุน)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ระบบกลไก (Mechanism)</th><td>Twin Hammer (ค้อนคู่)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดน็อตที่รองรับ (Bolt Size)</th><td>M18</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงบิดสูงสุด (Max Torque)</th><td>450 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความเร็วรอบ (Free Speed)</th><td>หมุนขวา 8,000 rpm / หมุนซ้าย 8,500 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดช่องลม (Air Inlet)</th><td>NPT 1/4</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดสายลม (Air Hose)</th><td>3/8 นิ้ว (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงดันลมมาตรฐาน</th><td>90 PSI</td></tr>
        <tr><th style="background-color: #f8f9fa;">น้ำหนัก (Weight)</th><td>1.1 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">แหล่งผลิต (Origin)</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">วิธีดูแลรักษาบล็อกลม SHIROTA</h6>
      <ul class="mb-0 pl-3">
        <li>หยอดน้ำมันไฮดรอลิก เบอร์ 10 หรือ เบอร์ 32 ครั้งละ 2–3 หยด วันละ 2 ครั้ง (เช้า/เย็น)</li>
        <li>เดรนทิ้งน้ำในชุดดักน้ำปั๊มลมอย่างน้อยวันละ 1–2 ครั้ง และไม่ควรใช้แรงดันลมเกินมาตรฐาน 90 PSI</li>
        <li>แกะกล่องเริ่มใช้งานควรตั้งระดับเบอร์ 1–2, ไม่ควรยิงแช่เกิน 10 วินาที และไม่ใช้ลูกบล็อกหลวม</li>
      </ul>
    </div>
  </div>',
  '<div class="shirota-specification">
    <h3>SHIROTA TSW-416P 1/2&quot; Air Impact Wrench</h3>
    <p>High-precision pneumatic impact wrench <strong>100% Made in Japan</strong> equipped with a <strong>Twin Hammer</strong> mechanism for balanced high-speed fastening, ultra-lightweight handling (1.1 kg), low noise, and minimal operator kickback.</p>
    <h5 class="mt-3">Key Highlights &amp; Applications</h5>
    <ul>
      <li>Ultra-lightweight 1.1 kg ergonomic body for effortless operation and maintenance</li>
      <li>450 N-m max torque supporting up to M18 bolts</li>
      <li>Low noise level and low vibration/kickback</li>
      <li>Ideal for small-to-medium wheel service and engine assembly/disassembly</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Model</th><td>TSW-416P</td></tr>
        <tr><th style="background-color: #f8f9fa;">Square Drive</th><td>1/2&quot;</td></tr>
        <tr><th style="background-color: #f8f9fa;">Mechanism</th><td>Twin Hammer</td></tr>
        <tr><th style="background-color: #f8f9fa;">Bolt Capacity</th><td>M18</td></tr>
        <tr><th style="background-color: #f8f9fa;">Max Torque</th><td>450 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">Free Speed</th><td>CW 8,000 rpm / CCW 8,500 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Inlet</th><td>NPT 1/4</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Hose Size</th><td>3/8&quot; (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">Recommended Air Pressure</th><td>90 PSI</td></tr>
        <tr><th style="background-color: #f8f9fa;">Weight</th><td>1.1 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">Country of Origin</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Maintenance Guidelines</h6>
      <ul class="mb-0 pl-3">
        <li>Apply 2–3 drops of ISO VG 10 or VG 32 hydraulic oil into the air inlet twice daily (morning &amp; evening).</li>
        <li>Drain moisture traps at the compressor 1–2 times daily and do not exceed 90 PSI for 1/2&quot; tools.</li>
        <li>Start new tools at power setting 1–2, avoid continuous hammering over 10 seconds, and use snug-fitting impact sockets.</li>
      </ul>
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  56, 19, 105, 62,
  'SHIROTA TSW-418P บล็อกลม 4 หุน (1/2")',
  'SHIROTA TSW-418P 1/2" Air Impact Wrench',
  10, 'TSW-418P', 0, 0,
  'บล็อกลม 4 หุน (1/2") SHIROTA TSW-418P รุ่น Best Seller Made in Japan 100% ระบบ Twin Hammer แรงบิดสูงสุด 850 N-m รองรับน็อต M20 น้ำหนัก 1.8 kg กินลมน้อย เสียงเบา สะบัดต่ำ',
  'Best-selling Made-in-Japan 100% SHIROTA TSW-418P 1/2" Twin Hammer air impact wrench. High 850 N-m max torque, M20 bolt capacity, 1.8 kg lightweight, low air consumption.',
  '<div class="shirota-specification">
    <h3>SHIROTA TSW-418P บล็อกลม 4 หุน (1/2&quot;) <span class="badge badge-danger ml-1">Best Seller</span></h3>
    <p>บล็อกลม 4 หุนรุ่นยอดนิยม (<strong>Best Seller</strong>) นำเข้าจากประเทศญี่ปุ่น (<strong>Made in Japan 100%</strong>) ใช้ระบบ <strong>Twin Hammer (ค้อนคู่)</strong> ให้แรงบิดสูงถึง <strong>850 N-m</strong> แต่ยังคงน้ำหนักเบาเพียง 1.8 kg กินลมน้อย เสียงเบา และแรงสะบัดต่ำ</p>
    <h5 class="mt-3">จุดเด่นและการใช้งาน</h5>
    <ul>
      <li>น้ำหนักเบา (1.8 kg) แต่ให้แรงบิดสูงมากถึง 850 N-m</li>
      <li>กินลมน้อย ช่วยประหยัดกำลังปั๊มลม เสียงรบกวนต่ำ แรงสะบัดผู้ใช้ต่ำ</li>
      <li>รองรับน็อตขนาดสูงสุด M20</li>
      <li>เหมาะสำหรับงานติดตั้งล้อรถยนต์/ล้อขนาดกลาง และงานประกอบหรือถอดแยกชิ้นส่วนเครื่องยนต์</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รุ่น (Model)</th><td>TSW-418P</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดแกนเพลา (Square Drive)</th><td>1/2&quot; (4 หุน)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ระบบกลไก (Mechanism)</th><td>Twin Hammer (ค้อนคู่)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดน็อตที่รองรับ (Bolt Size)</th><td>M20</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงบิดสูงสุด (Max Torque)</th><td>850 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความเร็วรอบ (Free Speed)</th><td>หมุนขวา 8,000 rpm / หมุนซ้าย 8,500 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดช่องลม (Air Inlet)</th><td>NPT 1/4</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดสายลม (Air Hose)</th><td>3/8 นิ้ว (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงดันลมมาตรฐาน</th><td>90 PSI</td></tr>
        <tr><th style="background-color: #f8f9fa;">น้ำหนัก (Weight)</th><td>1.8 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">แหล่งผลิต (Origin)</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">วิธีดูแลรักษาบล็อกลม SHIROTA</h6>
      <ul class="mb-0 pl-3">
        <li>หยอดน้ำมันไฮดรอลิก เบอร์ 10 หรือ เบอร์ 32 ครั้งละ 2–3 หยด วันละ 2 ครั้ง (เช้า/เย็น)</li>
        <li>เดรนทิ้งน้ำในชุดดักน้ำปั๊มลมอย่างน้อยวันละ 1–2 ครั้ง และไม่ควรใช้แรงดันลมเกินมาตรฐาน 90 PSI</li>
        <li>แกะกล่องเริ่มใช้งานควรตั้งระดับเบอร์ 1–2, ไม่ควรยิงแช่เกิน 10 วินาที และไม่ใช้ลูกบล็อกหลวม</li>
      </ul>
    </div>
  </div>',
  '<div class="shirota-specification">
    <h3>SHIROTA TSW-418P 1/2&quot; Air Impact Wrench <span class="badge badge-danger ml-1">Best Seller</span></h3>
    <p>SHIROTA&rsquo;s <strong>Best-Selling</strong> 1/2&quot; air impact wrench (<strong>100% Made in Japan</strong>). Built with a <strong>Twin Hammer</strong> mechanism delivering an impressive <strong>850 N-m</strong> max torque in a compact 1.8 kg frame with low air consumption, low noise, and low kickback.</p>
    <h5 class="mt-3">Key Highlights &amp; Applications</h5>
    <ul>
      <li>High 850 N-m torque output in a lightweight 1.8 kg composite-accent housing</li>
      <li>Low air consumption, quiet operation, and reduced operator kickback</li>
      <li>Handles bolts up to M20</li>
      <li>Ideal for automotive/medium wheel service and engine assembly/disassembly</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Model</th><td>TSW-418P</td></tr>
        <tr><th style="background-color: #f8f9fa;">Square Drive</th><td>1/2&quot;</td></tr>
        <tr><th style="background-color: #f8f9fa;">Mechanism</th><td>Twin Hammer</td></tr>
        <tr><th style="background-color: #f8f9fa;">Bolt Capacity</th><td>M20</td></tr>
        <tr><th style="background-color: #f8f9fa;">Max Torque</th><td>850 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">Free Speed</th><td>CW 8,000 rpm / CCW 8,500 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Inlet</th><td>NPT 1/4</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Hose Size</th><td>3/8&quot; (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">Recommended Air Pressure</th><td>90 PSI</td></tr>
        <tr><th style="background-color: #f8f9fa;">Weight</th><td>1.8 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">Country of Origin</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Maintenance Guidelines</h6>
      <ul class="mb-0 pl-3">
        <li>Apply 2–3 drops of ISO VG 10 or VG 32 hydraulic oil into the air inlet twice daily (morning &amp; evening).</li>
        <li>Drain moisture traps at the compressor 1–2 times daily and do not exceed 90 PSI for 1/2&quot; tools.</li>
        <li>Start new tools at power setting 1–2, avoid continuous hammering over 10 seconds, and use snug-fitting impact sockets.</li>
      </ul>
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  57, 19, 105, 62,
  'SHIROTA TSW-624P บล็อกลม 6 หุน (3/4")',
  'SHIROTA TSW-624P 3/4" Air Impact Wrench',
  10, 'TSW-624P', 0, 0,
  'บล็อกลม 6 หุน (3/4") SHIROTA TSW-624P รุ่น Best Seller Made in Japan 100% ระบบ Twin Hammer แรงบิดสูงสุด 1,650 N-m รองรับน็อต M24 น้ำหนักเบาเพียง 3.3 kg เหมาะกับงานหนัก',
  'Best-selling Made-in-Japan 100% SHIROTA TSW-624P 3/4" Twin Hammer heavy-duty air impact wrench. Max torque 1,650 N-m, M24 bolt capacity, lightweight 3.3 kg, low vibration.',
  '<div class="shirota-specification">
    <h3>SHIROTA TSW-624P บล็อกลม 6 หุน (3/4&quot;) <span class="badge badge-danger ml-1">Best Seller</span></h3>
    <p>บล็อกลม 6 หุน (3/4&quot;) นวัตกรรมใหม่จากญี่ปุ่น (<strong>Made in Japan 100%</strong>) รุ่น <strong>Best Seller</strong> ที่ออกแบบให้<strong>แรงกว่า เงียบกว่า น้ำหนักเบากว่า และสะบัดน้อยกว่า</strong> ด้วยระบบ <strong>Twin Hammer</strong> ให้แรงบิดสูงสุดถึง <strong>1,650 N-m</strong> กับน้ำหนักเพียง 3.3 kg</p>
    <h5 class="mt-3">จุดเด่นและการใช้งาน</h5>
    <ul>
      <li>นวัตกรรมใหม่: แรงกว่า เงียบกว่า น้ำหนักเบากว่า (เพียง 3.3 kg) และสะบัดน้อยกว่า</li>
      <li>ค่าแรงบิดสูงถึง 1,650 N-m เหมาะสำหรับงานหนัก รองรับน็อต M24</li>
      <li>ใช้ปริมาณลมน้อย เสียงรบกวนต่ำ</li>
      <li>เหมาะสำหรับงานติดตั้งยางรถบรรทุกขนาดกลาง งานประกอบ/ถอดแยกและบำรุงรักษาเครื่องยนต์รถบรรทุกขนาดใหญ่ รวมถึงงานก่อสร้างอาคาร สะพาน เรือ และเครื่องจักรต่างๆ</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รุ่น (Model)</th><td>TSW-624P</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดแกนเพลา (Square Drive)</th><td>3/4&quot; (6 หุน)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ระบบกลไก (Mechanism)</th><td>Twin Hammer (ค้อนคู่)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดน็อตที่รองรับ (Bolt Size)</th><td>M24</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงบิดสูงสุด (Max Torque)</th><td>1,650 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความเร็วรอบ (Free Speed)</th><td>หมุนขวา 6,000 rpm / หมุนซ้าย 6,500 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดช่องลม (Air Inlet)</th><td>NPT 1/4</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดสายลม (Air Hose)</th><td>1/2 นิ้ว (12.7 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงดันลมมาตรฐาน</th><td>100 PSI</td></tr>
        <tr><th style="background-color: #f8f9fa;">น้ำหนัก (Weight)</th><td>3.3 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">แหล่งผลิต (Origin)</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">วิธีดูแลรักษาบล็อกลม SHIROTA</h6>
      <ul class="mb-0 pl-3">
        <li>หยอดน้ำมันไฮดรอลิก เบอร์ 10 หรือ เบอร์ 32 ครั้งละ 2–3 หยด วันละ 2 ครั้ง (เช้า/เย็น)</li>
        <li>เดรนทิ้งน้ำในชุดดักน้ำปั๊มลมอย่างน้อยวันละ 1–2 ครั้ง และไม่ควรใช้แรงดันลมเกินมาตรฐาน 100 PSI (สำหรับขนาด 6 หุน)</li>
        <li>แกะกล่องเริ่มใช้งานควรตั้งระดับเบอร์ 1–2, ไม่ควรยิงแช่เกิน 10 วินาที และไม่ใช้ลูกบล็อกหลวม</li>
      </ul>
    </div>
  </div>',
  '<div class="shirota-specification">
    <h3>SHIROTA TSW-624P 3/4&quot; Air Impact Wrench <span class="badge badge-danger ml-1">Best Seller</span></h3>
    <p>Next-generation 3/4&quot; heavy-duty air impact wrench (<strong>100% Made in Japan</strong>). Engineered to be <strong>stronger, quieter, lighter (only 3.3 kg), and lower-kickback</strong>, delivering <strong>1,650 N-m</strong> max torque via a precision <strong>Twin Hammer</strong> mechanism.</p>
    <h5 class="mt-3">Key Highlights &amp; Applications</h5>
    <ul>
      <li>Stronger, quieter, lighter (3.3 kg), with significantly reduced operator kickback</li>
      <li>1,650 N-m max torque for heavy-duty M24 fastening with low air consumption</li>
      <li>Ideal for medium truck tire service, heavy-duty truck engine maintenance, construction, bridges, marine, and industrial machinery</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Model</th><td>TSW-624P</td></tr>
        <tr><th style="background-color: #f8f9fa;">Square Drive</th><td>3/4&quot;</td></tr>
        <tr><th style="background-color: #f8f9fa;">Mechanism</th><td>Twin Hammer</td></tr>
        <tr><th style="background-color: #f8f9fa;">Bolt Capacity</th><td>M24</td></tr>
        <tr><th style="background-color: #f8f9fa;">Max Torque</th><td>1,650 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">Free Speed</th><td>CW 6,000 rpm / CCW 6,500 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Inlet</th><td>NPT 1/4</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Hose Size</th><td>1/2&quot; (12.7 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">Recommended Air Pressure</th><td>100 PSI</td></tr>
        <tr><th style="background-color: #f8f9fa;">Weight</th><td>3.3 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">Country of Origin</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Maintenance Guidelines</h6>
      <ul class="mb-0 pl-3">
        <li>Apply 2–3 drops of ISO VG 10 or VG 32 hydraulic oil into the air inlet twice daily (morning &amp; evening).</li>
        <li>Drain moisture traps at the compressor 1–2 times daily and do not exceed 100 PSI for 3/4&quot; tools.</li>
        <li>Start new tools at power setting 1–2, avoid continuous hammering over 10 seconds, and use snug-fitting impact sockets.</li>
      </ul>
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  58, 19, 106, 62,
  'SHIROTA TSR-320 ด้ามฟรีลม 3 หุน (3/8")',
  'SHIROTA TSR-320 3/8" Air Ratchet Wrench',
  10, 'TSR-320', 0, 0,
  'ด้ามฟรีลม 3 หุน (3/8") SHIROTA TSR-320 Made in Japan 100% ขนาดกะทัดรัด ยาว 165 mm น้ำหนักเบาเพียง 0.50 kg แรงบิดสูงสุด 0–25 N-m ความเร็วรอบ 250 rpm ทนทานสูง อายุการใช้งานยาวนาน',
  'Made-in-Japan 100% SHIROTA TSR-320 3/8" pneumatic ratchet wrench. Compact 165 mm length, ultra-light 0.50 kg, 0–25 N-m torque, 250 rpm speed, high durability for tight spaces.',
  '<div class="shirota-specification">
    <h3>SHIROTA TSR-320 ด้ามฟรีลม 3 หุน (3/8&quot;)</h3>
    <p>ด้ามฟรีลม (Pneumatic Ratchet Wrench) ขนาด 3 หุน (3/8&quot;) คุณภาพสูงจากประเทศญี่ปุ่น (<strong>Made in Japan 100%</strong>) ตัวเครื่องกะทัดรัดความยาวเพียง 165 mm น้ำหนักเบาแค่ 0.50 kg ออกแบบเพื่อความคล่องตัวในพื้นที่แคบและความทนทานระดับอุตสาหกรรม</p>
    <h5 class="mt-3">จุดเด่น</h5>
    <ul>
      <li>ขนาดกะทัดรัด (ความยาว 165 mm) เข้าถึงจุดขันในพื้นที่จำกัดได้ง่าย</li>
      <li>น้ำหนักเบาเพียง 0.50 kg ลดอาการเมื่อยล้าในการทำงานต่อเนื่อง</li>
      <li>โครงสร้างแข็งแรง ทนทานสูง อายุการใช้งานยาวนาน</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รุ่น (Model)</th><td>TSR-320</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดแกนเพลา (Square Drive)</th><td>3/8&quot; (3 หุน)</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงบิดสูงสุด (Max Torque)</th><td>0–25 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความยาวตัวเครื่อง (Length)</th><td>165 mm</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความเร็วรอบ (Free Speed)</th><td>250 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดช่องลม (Air Inlet)</th><td>1/4 PT</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดสายลม (Air Hose)</th><td>3/8 นิ้ว (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ปริมาณลม (Air Consumption)</th><td>0.35 m&sup3;/min</td></tr>
        <tr><th style="background-color: #f8f9fa;">น้ำหนัก (Weight)</th><td>0.50 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">แหล่งผลิต (Origin)</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">การบำรุงรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>หยอดน้ำมันไฮดรอลิก เบอร์ 10 หรือ เบอร์ 32 ทางรูเติมลมวันละ 2 ครั้ง (ครั้งละ 2–3 หยด) เพื่อยืดอายุการใช้งานเฟืองและมอเตอร์ลม</li>
        <li>หมั่นเดรนน้ำออกจากชุดกรองลม/ปั๊มลมอย่างสม่ำเสมอ</li>
      </ul>
    </div>
  </div>',
  '<div class="shirota-specification">
    <h3>SHIROTA TSR-320 3/8&quot; Pneumatic Ratchet Wrench</h3>
    <p>Compact 3/8&quot; pneumatic ratchet wrench (<strong>100% Made in Japan</strong>) measuring just 165 mm in length and weighing only 0.50 kg—engineered for confined assembly spaces, reliable torque delivery, and long industrial service life.</p>
    <h5 class="mt-3">Key Highlights</h5>
    <ul>
      <li>Compact 165 mm profile for tight and hard-to-reach fastening locations</li>
      <li>Ultra-lightweight 0.50 kg construction</li>
      <li>High durability and long operational lifespan</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Model</th><td>TSR-320</td></tr>
        <tr><th style="background-color: #f8f9fa;">Square Drive</th><td>3/8&quot;</td></tr>
        <tr><th style="background-color: #f8f9fa;">Max Torque</th><td>0–25 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">Overall Length</th><td>165 mm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Free Speed</th><td>250 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Inlet</th><td>1/4 PT</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Hose Size</th><td>3/8&quot; (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Consumption</th><td>0.35 m&sup3;/min</td></tr>
        <tr><th style="background-color: #f8f9fa;">Weight</th><td>0.50 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">Country of Origin</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Maintenance Guidelines</h6>
      <ul class="mb-0 pl-3">
        <li>Apply 2–3 drops of ISO VG 10 or VG 32 hydraulic oil into the air inlet twice daily to protect internal gears and vanes.</li>
        <li>Regularly drain moisture traps on your compressed air line.</li>
      </ul>
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  59, 19, 106, 62,
  'SHIROTA TSR-480 ด้ามฟรีลม 4 หุน (1/2")',
  'SHIROTA TSR-480 1/2" Air Ratchet Wrench',
  10, 'TSR-480', 0, 0,
  'ด้ามฟรีลม 4 หุน (1/2") SHIROTA TSR-480 Made in Japan 100% ขนาดกะทัดรัด ยาว 263 mm น้ำหนัก 1.16 kg แรงบิดสูงสุด 0-85 N-m ความเร็วรอบ 160 rpm ทนทานสูง อายุการใช้งานยาวนาน',
  'Made-in-Japan 100% SHIROTA TSR-480 1/2" pneumatic ratchet wrench. Compact 263 mm length, 1.16 kg weight, 0–85 N-m torque, 160 rpm speed, engineered for heavy durability.',
  '<div class="shirota-specification">
    <h3>SHIROTA TSR-480 ด้ามฟรีลม 4 หุน (1/2&quot;)</h3>
    <p>ด้ามฟรีลม (Pneumatic Ratchet Wrench) ขนาด 4 หุน (1/2&quot;) คุณภาพสูงจากประเทศญี่ปุ่น (<strong>Made in Japan 100%</strong>) ให้แรงบิดสูงถึง <strong>0–85 N-m</strong> ในตัวเครื่องขนาดกะทัดรัด ยาว 263 mm น้ำหนัก 1.16 kg ทนทานเป็นพิเศษสำหรับงานซ่อมบำรุงและสายการผลิต</p>
    <h5 class="mt-3">จุดเด่น</h5>
    <ul>
      <li>ขนาดกะทัดรัด (ความยาว 263 mm) น้ำหนักเบาเพียง 1.16 kg</li>
      <li>แรงบิดสูง 0–85 N-m รองรับลูกบล็อกขนาด 1/2&quot; (4 หุน)</li>
      <li>ความทนทานสูง อายุการใช้งานยาวนาน</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รุ่น (Model)</th><td>TSR-480</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดแกนเพลา (Square Drive)</th><td>1/2&quot; (4 หุน)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความยาวตัวเครื่อง (Length)</th><td>263 mm</td></tr>
        <tr><th style="background-color: #f8f9fa;">แรงบิด / ทอร์ค (Torque)</th><td>0–85 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">ความเร็วรอบ (Free Speed)</th><td>160 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดช่องลม (Air Inlet)</th><td>1/4 PT</td></tr>
        <tr><th style="background-color: #f8f9fa;">ขนาดสายลม (Air Hose)</th><td>3/8 นิ้ว (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">ปริมาณลม (Air Consumption)</th><td>0.45 m&sup3;/min</td></tr>
        <tr><th style="background-color: #f8f9fa;">น้ำหนัก (Weight)</th><td>1.16 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">แหล่งผลิต (Origin)</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">การบำรุงรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>หยอดน้ำมันไฮดรอลิก เบอร์ 10 หรือ เบอร์ 32 ทางรูเติมลมวันละ 2 ครั้ง (ครั้งละ 2–3 หยด) เพื่อยืดอายุการใช้งานเฟืองและมอเตอร์ลม</li>
        <li>หมั่นเดรนน้ำออกจากชุดกรองลม/ปั๊มลมอย่างสม่ำเสมอ</li>
      </ul>
    </div>
  </div>',
  '<div class="shirota-specification">
    <h3>SHIROTA TSR-480 1/2&quot; Pneumatic Ratchet Wrench</h3>
    <p>Heavy-duty 1/2&quot; pneumatic ratchet wrench (<strong>100% Made in Japan</strong>) delivering up to <strong>0–85 N-m</strong> torque in a compact 263 mm, 1.16 kg body—built for exceptional durability and long service life in automotive and industrial maintenance.</p>
    <h5 class="mt-3">Key Highlights</h5>
    <ul>
      <li>Compact 263 mm body and lightweight 1.16 kg handling</li>
      <li>High 0–85 N-m torque range with 1/2&quot; square drive</li>
      <li>Heavy-duty Japanese build for long operational lifespan</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 640px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Model</th><td>TSR-480</td></tr>
        <tr><th style="background-color: #f8f9fa;">Square Drive</th><td>1/2&quot;</td></tr>
        <tr><th style="background-color: #f8f9fa;">Overall Length</th><td>263 mm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Torque Range</th><td>0–85 N-m</td></tr>
        <tr><th style="background-color: #f8f9fa;">Free Speed</th><td>160 rpm</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Inlet</th><td>1/4 PT</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Hose Size</th><td>3/8&quot; (9.5 mm)</td></tr>
        <tr><th style="background-color: #f8f9fa;">Air Consumption</th><td>0.45 m&sup3;/min</td></tr>
        <tr><th style="background-color: #f8f9fa;">Weight</th><td>1.16 kg</td></tr>
        <tr><th style="background-color: #f8f9fa;">Country of Origin</th><td>Made in Japan 100%</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Maintenance Guidelines</h6>
      <ul class="mb-0 pl-3">
        <li>Apply 2–3 drops of ISO VG 10 or VG 32 hydraulic oil into the air inlet twice daily to protect internal gears and vanes.</li>
        <li>Regularly drain moisture traps on your compressed air line.</li>
      </ul>
    </div>
  </div>',
  1, NOW(), NOW()
)
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `product_category_id` = VALUES(`product_category_id`),
  `product_brand_id` = VALUES(`product_brand_id`),
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`),
  `amount_units` = VALUES(`amount_units`),
  `model_name` = VALUES(`model_name`),
  `original_price` = VALUES(`original_price`),
  `sale_price` = VALUES(`sale_price`),
  `about` = VALUES(`about`),
  `about_en` = VALUES(`about_en`),
  `description` = VALUES(`description`),
  `description_en` = VALUES(`description_en`),
  `status` = VALUES(`status`),
  `updated_at` = VALUES(`updated_at`);

-- 5. Product Pictures (270 - 282: type=1 product image, type=2 catalog spec sheet & Twin Hammer mechanism diagram)
INSERT INTO `product_picture` (`id`, `product_id`, `type`, `name`) VALUES
(270, 55, 1, 'TSW-416P.jpg'),
(271, 55, 2, 'shirota_catalog_sheet.jpg'),
(272, 56, 1, 'TSW-418P.jpg'),
(273, 56, 2, 'shirota_catalog_sheet.jpg'),
(274, 57, 1, 'TSW-624P.jpg'),
(275, 57, 2, 'shirota_catalog_sheet.jpg'),
(276, 58, 1, 'TSR-320.jpg'),
(277, 58, 2, 'shirota_catalog_sheet.jpg'),
(278, 59, 1, 'TSR-480.jpg'),
(279, 59, 2, 'shirota_catalog_sheet.jpg'),
(280, 55, 2, 'twin_hammer_mechanism.png'),
(281, 56, 2, 'twin_hammer_mechanism.png'),
(282, 57, 2, 'twin_hammer_mechanism.png')
ON DUPLICATE KEY UPDATE
  `product_id` = VALUES(`product_id`),
  `type` = VALUES(`type`),
  `name` = VALUES(`name`);

COMMIT;
