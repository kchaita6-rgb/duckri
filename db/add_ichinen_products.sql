-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มข้อมูลสินค้า (ICHINEN Chemicals — 9 รุ่น: 1-7 และ 11-12)
-- วัตถุประสงค์: เพิ่ม product_type (20: ICHINEN), product_brand (63: ICHINEN),
--             product_category (107-110), สินค้า 60-68 และรูปภาพ 283-291
-- หมายเหตุ: ไม่รวมรายการ 8-10 (000258, 000360, 000361)
--           สินค้าทั้งหมดตั้งราคาเป็น 0 (แสดงเป็น 'ขอใบเสนอราคา' บนหน้าเว็บ)
-- ข้อควรระวัง: ต้องมีคอลัมน์ name_en และ sidebar_style จาก migration ก่อนรัน
-- =====================================================================
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

-- 1. Product Type (20: ICHINEN)
INSERT INTO `product_type` (`id`, `name`, `name_en`, `sidebar_style`) VALUES
(20, 'ICHINEN', 'ICHINEN', 'background: linear-gradient(90deg, #eff6ff 0%, #dbeafe 50%, #e0f2fe 100%) !important; color: #1a1a1a;')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`),
  `sidebar_style` = VALUES(`sidebar_style`);

-- 2. Product Brand (63: ICHINEN)
INSERT INTO `product_brand` (`id`, `name`, `name_en`) VALUES
(63, 'ICHINEN', 'ICHINEN')
ON DUPLICATE KEY UPDATE
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`);

-- 3. Product Categories (107 - 110)
INSERT INTO `product_category` (`id`, `product_type_id`, `name`, `name_en`) VALUES
(107, 20, 'สเปรย์ป้องกันสนิมและไล่ความชื้น (Rust Preventive)', 'Rust Preventive & Water Displacement'),
(108, 20, 'น้ำมันตัดกลึงและหล่อลื่น (Cutting & Dry Lubricant)', 'Cutting Fluid & Dry Lubricant'),
(109, 20, 'สเปรย์ล้างทำความสะอาด (Cleaners & Degreasers)', 'Industrial Cleaners & Degreasers'),
(110, 20, 'น้ำยาตรวจหารอยร้าว (Micro Check NDT)', 'Penetrant Testing (Micro Check NDT)')
ON DUPLICATE KEY UPDATE
  `product_type_id` = VALUES(`product_type_id`),
  `name` = VALUES(`name`),
  `name_en` = VALUES(`name_en`);

-- 4. Products (60 - 68: 9 items, price=0 -> Request a Quote)
INSERT INTO `product` (
  `id`, `product_type_id`, `product_category_id`, `product_brand_id`,
  `name`, `name_en`, `amount_units`, `model_name`, `original_price`, `sale_price`,
  `about`, `about_en`, `description`, `description_en`,
  `status`, `created_at`, `updated_at`
) VALUES
(
  60, 20, 107, 63,
  'ICHINEN 000107 (JIP107) RUST JET สเปรย์ป้องกันสนิมและไล่ความชื้น 420 ml',
  'ICHINEN 000107 (JIP107) RUST JET Water-Displacing Rust Inhibitor 420 ml',
  10, '000107', 0, 0,
  'สเปรย์ป้องกันสนิมชนิดแทนที่น้ำ/ไล่ความชื้น (Water-Displacing Anti-Rust Agent) แบรนด์ ICHINEN Chemicals ประเทศญี่ปุ่น ขนาด 420 ml ป้องกันสนิมในอาคารได้นานกว่า 24 เดือน ผ่านการทดสอบ Salt Spray มากกว่า 120 ชม. ปลอดภัยต่อหน้าสัมผัสทางไฟฟ้า',
  'Japanese-made ICHINEN Chemicals water-displacing anti-rust spray (420 ml). Indoor rust protection over 24 months, salt spray test >120 hrs, safe for electrical contacts and precision metal parts.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000107 (JIP107) RUST JET สเปรย์ป้องกันสนิมและไล่ความชื้น 420 ml</h3>
    <p><strong>RUST JET (รหัส 000107 / JIP107)</strong> จาก <strong>ICHINEN Chemicals (ประเทศญี่ปุ่น)</strong> เป็นสเปรย์ป้องกันสนิมชนิดแทนที่น้ำ (Water Displacement) ที่สามารถแทรกซึมและไล่หยดน้ำหรือความชื้นออกจากผิวโลหะได้ทันที พร้อมสร้างฟิล์มน้ำมันบางเพียง 2–3 µm ป้องกันสนิมและการกัดกร่อนได้อย่างมีประสิทธิภาพ</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>คุณสมบัติไล่ความชื้นและแทนที่น้ำยอดเยี่ยม ใช้ป้องกันสนิมได้กับโลหะทุกชนิดโดยไม่กัดกร่อนหรือเปลี่ยนสีผิวโลหะ</li>
      <li>ไม่รบกวนการนำไฟฟ้าของหน้าสัมผัส (Non-interfering with electrical contacts) เหมาะอย่างยิ่งสำหรับอุปกรณ์ไฟฟ้า</li>
      <li>ป้องกันคราบเกลือ การกัดกร่อนจากไอทะเล และสนิมที่เกิดจากรอยนิ้วมือ</li>
      <li>ฟิล์มเคลือบบาง 2–3 µm สามารถล้างออกได้ง่ายด้วยน้ำยาล้างชิ้นส่วน (Parts Cleaner)</li>
      <li>ผ่านมาตรฐาน PRTR และไม่เข้าข่ายสารตัวทำละลายอินทรีย์ควบคุมเข้มงวด (Organic Solvent Reg. Not Applicable)</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ป้องกันสนิมชิ้นส่วนโลหะ เครื่องจักรความแม่นยำสูง จิ๊ก/อุปกรณ์จับยึด (Jigs &amp; Tools) และแท่นระดับ (Surface Plates)</li>
      <li>ปกป้องอุปกรณ์ไฟฟ้า แบตเตอรี่ อุปกรณ์สื่อสาร มอเตอร์ และชุดสายไฟที่ซับซ้อน</li>
      <li>ป้องกันสนิมสำหรับแม่พิมพ์อุตสาหกรรม (Molds &amp; Dies)</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000107 (JIP107)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>420 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (6 กระป๋อง × 4 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ประเภทน้ำยา</th><td>สเปรย์ป้องกันสนิมชนิดแทนที่น้ำ (Water-Displacing Anti-Rust)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การทดสอบพ่นเกลือ (Salt Spray Test)</th><td>มากกว่า 120 ชั่วโมง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ระยะเวลาป้องกันสนิมในอาคาร</th><td>มากกว่า 24 เดือน</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การใช้งานกลางแจ้ง</th><td>ไม่แนะนำ (Outdoor Not Applicable)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ความหนาฟิล์มเคลือบ</th><td>2–3 µm</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>−10 ถึง 120 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>เป็นสารไวไฟ ห้ามฉีดพ่นใกล้เปลวไฟ ประกายไฟ หรือขณะอุปกรณ์กำลังร้อนจัด</li>
        <li>เก็บในที่อากาศถ่ายเทสะดวกและอุณหภูมิต่ำกว่า 40 °C</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000107 (JIP107) RUST JET Water-Displacing Rust Inhibitor 420 ml</h3>
    <p><strong>RUST JET (Item No. 000107 / JIP107)</strong> by <strong>ICHINEN Chemicals (Japan)</strong> is a water-displacing anti-rust spray that displaces moisture on metal surfaces and forms a protective 2–3 µm oil film for long-term indoor corrosion protection.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Excellent water-displacement action; protects all metals without corroding or discoloring the surface.</li>
      <li>Safe for electrical contacts—does not interfere with electrical conductivity.</li>
      <li>Prevents salt adhesion, marine/seawater corrosion, and rust caused by fingerprints.</li>
      <li>Thin protective film (2–3 µm) can be easily removed with a standard parts cleaner.</li>
      <li>PRTR Not Applicable and Organic Solvent Poisoning Ordinance Not Applicable (Low toxicity).</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Rust prevention for metal parts, precision machinery, jigs, tools, and surface plates.</li>
      <li>Protection for electrical equipment, batteries, communication devices, motors, and complex wiring.</li>
      <li>Corrosion protection for industrial molds and dies.</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000107 (JIP107)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>420 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (6 cans × 4 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Type</th><td>Water-Displacing Rust Inhibitor Spray</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Salt Spray Test</th><td>Over 120 hours</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Indoor Rust Prevention</th><td>Over 24 months</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Outdoor Rust Prevention</th><td>Not recommended</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Film Thickness</th><td>2–3 µm</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>−10 to 120 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Flammable aerosol—keep away from open flames, sparks, and heat sources.</li>
        <li>Store in a cool, well-ventilated place below 40 °C.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  61, 20, 108, 63,
  'ICHINEN 000115 (JIP115) STAINLESS CUT F น้ำมันตัดกลึงสูตรไร้คลอรีน 420 ml',
  'ICHINEN 000115 (JIP115) STAINLESS CUT F Chlorine-Free Cutting Lubricant 420 ml',
  10, '000115', 0, 0,
  'สเปรย์น้ำมันตัดกลึงและต๊าปเกลียวประสิทธิภาพสูงสูตรไร้คลอรีน (Chlorine-Free) แบรนด์ ICHINEN Chemicals ขนาด 420 ml เหมาะสำหรับเหล็ก สเตนเลส อะลูมิเนียม และไทเทเนียม ช่วยยืดอายุคมตัด ไร้กลิ่นฉุนกำมะถัน หัวฉีดแบบ 2-Way',
  'High-performance chlorine-free cutting and tapping lubricant spray (420 ml) by ICHINEN Chemicals. Designed for steel, stainless steel, aluminum, and titanium. Extends tool life with low mist and 2-way spray nozzle.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000115 (JIP115) STAINLESS CUT F น้ำมันตัดกลึงสูตรไร้คลอรีน 420 ml</h3>
    <p><strong>STAINLESS CUT F (รหัส 000115 / JIP115)</strong> จาก <strong>ICHINEN Chemicals (ประเทศญี่ปุ่น)</strong> เป็นสเปรย์น้ำมันหล่อลื่นสำหรับการตัด กลึง เจาะ และต๊าปเกลียวสูตร <strong>Chlorine-Free (ปราศจากคลอรีนพาราฟิน)</strong> รองรับทั้งเหล็กทั่วไปและวัสดุตัดยาก เช่น สเตนเลส อะลูมิเนียม และไทเทเนียม ช่วยลดควันและละอองน้ำมัน พร้อมหัวฉีดแบบ 2-Way (พ่นกว้างและต่อท่อพ่นเฉพาะจุด)</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>ปราศจากสารคลอรีนพาราฟิน (Chlorine-Free) ไม่ก่อให้เกิดไดออกซินและสะดวกต่อการกำจัดของเสีย</li>
      <li>ไม่มีกลิ่นฉุนจากสารเติมแต่งกำมะถัน (Sulfur-free odor) เพิ่มความสบายในการทำงาน</li>
      <li>ลดละอองน้ำมัน (Oil Mist) และควันน้ำมันอย่างเห็นได้ชัด ช่วยปรับปรุงสภาพแวดล้อมในโรงงาน</li>
      <li>ป้องกันการเกาะติดของเศษโลหะที่คมตัด (Anti-built-up edge) ยืดอายุการใช้งานดอกสว่านและดอกต๊าป</li>
      <li>หัวฉีดแบบ 2-Way เลือกพ่นแบบมุมกว้างหรือพ่นเฉพาะจุดด้วยหลอดสเปรย์ได้</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>งานตัด กลึง เจาะ ต๊าปเกลียว (Tapping) ทำเกลียว รีมเมอร์ และเจียรโลหะ</li>
      <li>รองรับเหล็ก สเตนเลส (Stainless Steel) อะลูมิเนียม อะลูมิเนียมอัลลอย และไทเทเนียม</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000115 (JIP115)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>420 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (6 กระป๋อง × 4 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ประเภทน้ำยา</th><td>น้ำมันหล่อลื่นสำหรับงานตัดกลึง สูตรไร้คลอรีน (Chlorine-Free)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ค่าแรงเชื่อมติด (Weld Load)</th><td>3,089 N</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การทดสอบการกัดกร่อนแผ่นทองแดง</th><td>1a (100 °C × 1 hr)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ความหนืดจลน์ (40 °C)</th><td>46 mm²/s (ค่าอ้างอิง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>ต่ำกว่า 100 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รูปแบบหัวฉีด</th><td>2-Way Spray (พ่นกว้าง / พ่นเฉพาะจุด)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>เก็บให้พ้นมือเด็ก แสงแดดโดยตรง และแหล่งความร้อนสูงกว่า 40 °C</li>
        <li>เป็นของเหลวติดไฟได้ โปรดใช้งานในบริเวณที่มีอากาศถ่ายเทสะดวก</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000115 (JIP115) STAINLESS CUT F Chlorine-Free Cutting Lubricant 420 ml</h3>
    <p><strong>STAINLESS CUT F (Item No. 000115 / JIP115)</strong> by <strong>ICHINEN Chemicals (Japan)</strong> is an eco-friendly, <strong>chlorine-free</strong> cutting and machining lubricant spray engineered for steel and hard-to-cut metals including stainless steel, aluminum, and titanium.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Chlorine-paraffin free—no dioxin risk during disposal and easier waste separation.</li>
      <li>Free of unpleasant sulfur-based additive odors for a better workshop environment.</li>
      <li>Significantly reduces oil mist and smoke during heavy machining operations.</li>
      <li>Prevents built-up edge (BUE), welding, and seizure—extending drill, tap, and cutter life.</li>
      <li>Equipped with a convenient 2-Way spray head (wide fan or pinpoint extension nozzle).</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Cutting, drilling, tapping, threading, reaming, and grinding operations.</li>
      <li>Suitable for carbon steel, stainless steel, aluminum, aluminum alloys, and titanium.</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000115 (JIP115)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>420 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (6 cans × 4 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Type</th><td>Chlorine-Free Cutting & Tapping Lubricant Spray</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Weld Load</th><td>3,089 N</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Copper Strip Corrosion Test</th><td>1a (100 °C × 1 hr)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Kinematic Viscosity (40 °C)</th><td>46 mm²/s (reference)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>Below 100 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Spray Nozzle</th><td>2-Way (Wide / Pinpoint straw)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Combustible liquid—use in well-ventilated areas away from open flames.</li>
        <li>Store away from direct sunlight and temperatures exceeding 40 °C.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  62, 20, 109, 63,
  'ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER สเปรย์ล้างอุปกรณ์ไฟฟ้าและอิเล็กทรอนิกส์ 420 ml',
  'ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER Quick-Drying 420 ml',
  10, '000117', 0, 0,
  'สเปรย์ล้างทำความสะอาดแผงวงจร หน้าสัมผัสไฟฟ้า และชิ้นส่วนอิเล็กทรอนิกส์ แห้งเร็ว ผลกระทบต่อพลาสติกและยางต่ำ พ่นกลับหัวได้ (Bottom-Up OK) หัวฉีด 2-Way ขนาด 420 ml',
  'Fast-drying electronic and electrical parts cleaner spray (420 ml) by ICHINEN Chemicals. Low impact on resins and rubbers, 2-way nozzle, inverted spray capable (Bottom-Up OK), restores contact conductivity.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER สเปรย์ล้างอุปกรณ์ไฟฟ้าและอิเล็กทรอนิกส์ 420 ml</h3>
    <p><strong>ELECTRIC PARTS CLEANER (รหัส 000117 / JIP117)</strong> จาก <strong>ICHINEN Chemicals (ประเทศญี่ปุ่น)</strong> เป็นสเปรย์ล้างทำความสะอาดและขจัดคราบไขมันแบบแห้งเร็ว สำหรับแผงวงจรอิเล็กทรอนิกส์ หน้าสัมผัสรีเลย์ ขั้วต่อ และชิ้นส่วนไฟฟ้า ช่วยคืนประสิทธิภาพการนำไฟฟ้าโดยมีผลกระทบน้อยต่อพลาสติกและยาง</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>ทำความสะอาดแผงวงจรอิเล็กทรอนิกส์ (PCB) และชิ้นส่วนไฟฟ้าได้สะอาดหมดจด</li>
      <li>ขจัดคราบคาร์บอน ฝุ่นผง และคราบน้ำมันบริเวณหน้าสัมผัสไฟฟ้า ช่วยลดปัญหาหน้าสัมผัสไม่นำไฟ</li>
      <li>สูตรแห้งเร็ว (Quick-drying) ลดผลกระทบต่อเรซิน พลาสติก และยางหลายประเภท</li>
      <li>ความเป็นพิษต่ำ ไม่เข้าข่ายข้อบังคับสารตัวทำละลายอินทรีย์ (Organic Solvent Reg. Not Applicable)</li>
      <li>หัวฉีดแบบ 2-Way และรองรับการพ่นกลับหัว (Bottom-Up Spray OK)</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ล้างแผงวงจรไฟฟ้าและอิเล็กทรอนิกส์ (Wiring Boards / PCB) ในเครื่องจักรและอุปกรณ์ต่างๆ</li>
      <li>ล้างหน้าสัมผัสรีเลย์ (Relay Contacts) เพื่อฟื้นฟูการเชื่อมต่อทางไฟฟ้า</li>
      <li>ล้างแจ็ค (Pin Jacks) วอลลุ่ม สวิตช์ และคอนเนคเตอร์ (Connectors)</li>
      <li>ล้างคราบไขมันบนชิ้นส่วนโลหะขนาดเล็ก</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000117 (JIP117)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>420 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (12 กระป๋อง × 2 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ประเภทน้ำยา</th><td>สเปรย์ล้างอุปกรณ์ไฟฟ้าและหน้าสัมผัสแบบแห้งเร็ว</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>อุณหภูมิห้อง (Normal Temperature)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">คุณสมบัติหัวฉีด</th><td>2-Way Spray / พ่นกลับหัวได้ (Bottom-Up Spray OK)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>เป็นสารไวไฟ ห้ามฉีดพ่นขณะมีกระแสไฟฟ้าจ่ายเข้าอุปกรณ์ (ปิดไฟและรอให้แห้งสนิทก่อนเปิดใช้งาน)</li>
        <li>ควรทดสอบกับพลาสติกหรือวัสดุยางบางชนิดในจุดที่ไม่เห็นชัดก่อนใช้งานจริง</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000117 (JIP117) ELECTRIC PARTS CLEANER Quick-Drying 420 ml</h3>
    <p><strong>ELECTRIC PARTS CLEANER (Item No. 000117 / JIP117)</strong> by <strong>ICHINEN Chemicals (Japan)</strong> is a quick-drying degreaser formulated for electronic wiring boards, relay contacts, connectors, and electrical parts—restoring conductivity while remaining gentle on most resins and rubbers.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Safely cleans electronic PCBs and wiring boards without leaving conductive residue.</li>
      <li>Removes carbon, grease, oil, and grime from electrical contacts to restore reliable conductivity.</li>
      <li>Quick-drying low-toxicity formula with minimal effect on various plastics and rubbers.</li>
      <li>PRTR Not Applicable and Organic Solvent Poisoning Ordinance Not Applicable.</li>
      <li>2-Way spray head (wide fan or pinpoint tube) and supports inverted spraying (Bottom-Up OK).</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Cleaning electronic wiring boards and printed circuit boards (PCBs).</li>
      <li>Cleaning relay contacts and restoring contact functionality.</li>
      <li>Degreasing pin jacks, volume controls, switches, couplers, and connectors.</li>
      <li>Degreasing precision metal parts.</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000117 (JIP117)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>420 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (12 cans × 2 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Type</th><td>Quick-Drying Electronic & Contact Cleaner</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>Normal temperature</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Nozzle / Orientation</th><td>2-Way Spray / Bottom-Up Spray OK</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Flammable—never spray while equipment is energized; allow solvent to evaporate completely before restoring power.</li>
        <li>Test on an inconspicuous area before applying heavily to sensitive plastics or coated surfaces.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  63, 20, 110, 63,
  'ICHINEN 000141 (JIP141) MICRO CHECK CLEANER น้ำยาล้างทำความสะอาดผิว (NDT ขั้นตอนที่ 1 & 3) 420 ml',
  'ICHINEN 000141 (JIP141) MICRO CHECK CLEANER Dye Penetrant Testing 420 ml',
  10, '000141', 0, 0,
  'น้ำยาล้างทำความสะอาดผิวชิ้นงานสำหรับงานตรวจสอบรอยร้าวแบบไม่ทำลาย (NDT / Dye Penetrant Testing) ใช้คู่กับน้ำยาแทรกซึม 000143 และน้ำยาแสดงผล 000145 ของเหลวใสไม่มีสี ขนาด 420 ml',
  'Non-destructive dye penetrant testing (PT) cleaner spray (420 ml) by ICHINEN Chemicals. Colorless transparent liquid used in steps 1 & 3 with Penetrating Solution (000143) and Development Solution (000145).',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000141 (JIP141) MICRO CHECK CLEANER น้ำยาล้างทำความสะอาดผิว 420 ml</h3>
    <p><strong>MICRO CHECK CLEANER (รหัส 000141 / JIP141)</strong> เป็นน้ำยาล้างทำความสะอาดผิวแบบใสไม่มีสี ในชุดตรวจหารอยร้าวแบบไม่ทำลาย <strong>Micro Check (Dye Penetrant Testing / PT)</strong> จาก ICHINEN Chemicals ใช้สำหรับขจัดคราบน้ำมัน/สนิมก่อนตรวจ และเช็ดน้ำยาแทรกซึมส่วนเกินออกก่อนพ่นน้ำยาแสดงผล ตรวจจับรอยร้าวละเอียดได้ถึงความกว้าง 1 µm ลึก 10 µm</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>ใช้งานง่ายในรูปแบบกระป๋องสเปรย์ ไม่ต้องใช้เครื่องมือพิเศษใดๆ</li>
      <li>ใช้ได้กับวัสดุทุกประเภท ทั้งโลหะเหล็ก/อโลหะ แม่เหล็ก/ไม่เป็นแม่เหล็ก รวมถึงเซรามิก แก้ว และพลาสติกที่ผ่านการทดสอบ</li>
      <li>สูตรไม่กัดกร่อนผิวโลหะ ปลอดภัยต่ออลูมิเนียมอัลลอยและแมกนีเซียมอัลลอย</li>
      <li>ความละเอียดในการตรวจจับสูง: ความกว้าง 1 µm และความลึก 10 µm (ที่ 10–50 °C)</li>
      <li>ผ่านมาตรฐาน PRTR (Not Applicable) และความเป็นพิษต่ำ</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ตรวจสอบชิ้นงานหล่อ (Casting) — ตามด รอยย่น รอยร้าวจากการหดตัว</li>
      <li>ตรวจสอบชิ้นงานตีขึ้นรูป (Forging) และแนวเชื่อม (Welding) — รอยแตกร้าว รูพรุน การเชื่อมไม่สมบูรณ์</li>
      <li>ตรวจความล้าของโลหะ — รอยร้าวจากการเจียร ชุบแข็ง หรือเครื่องมือตัด</li>
      <li>ทดสอบการรั่วซึมของถัง บอยเลอร์ ท่อ และทดสอบรอยซีลบรรจุภัณฑ์ (Heat Seal Package)</li>
    </ul>
    <h5 class="mt-3">ขั้นตอนการตรวจสอบรอยร้าว 4 ขั้นตอน (PT Inspection)</h5>
    <ol>
      <li><strong>Pre-Treatment (ทำความสะอาด):</strong> ฉีดพ่น <em>Micro Check Cleaner (000141)</em> เพื่อขจัดคราบน้ำมันและสิ่งสกปรกออกจากผิวชิ้นงาน</li>
      <li><strong>Penetration (แทรกซึม):</strong> ฉีดพ่น <em>Micro Check Penetrating Solution (000143)</em> สีแดง แล้วทิ้งไว้ประมาณ 5–6 นาที</li>
      <li><strong>Cleaning (เช็ดออก):</strong> ใช้ผ้าชุบ <em>Micro Check Cleaner (000141)</em> เช็ดน้ำยาสีแดงส่วนเกินบนผิวหน้าออกให้สะอาด</li>
      <li><strong>Development (แสดงผล):</strong> ฉีดพ่น <em>Micro Check Development Solution (000145)</em> สีขาวลงบนผิวหน้า รอยร้าวหรือตามดจะปรากฏเป็นเส้น/จุดสีแดงชัดเจน</li>
    </ol>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000141 (JIP141)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>420 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (6 กระป๋อง × 4 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ลักษณะของเหลว</th><td>ของเหลวใสไม่มีสี (Colorless Transparent Liquid)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>0–60 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ความไวการตรวจจับของชุดระบบ</th><td>กว้าง 1 µm × ลึก 10 µm (ที่ 10–50 °C)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">สินค้าใช้ร่วมกันในชุด</th><td>000143 (浸透液 / Penetrating) และ 000145 (現像液 / Development)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>ใช้ร่วมกับ 000143 และ 000145 เพื่อผลการตรวจสอบที่แม่นยำตามขั้นตอน PT</li>
        <li>เป็นสารไวไฟ ควรใช้งานในที่อากาศถ่ายเทสะดวกและหลีกเลี่ยงเปลวไฟ</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000141 (JIP141) MICRO CHECK CLEANER Dye Penetrant Testing 420 ml</h3>
    <p><strong>MICRO CHECK CLEANER (Item No. 000141 / JIP141)</strong> is the colorless transparent cleaner/remover in the <strong>ICHINEN Chemicals Micro Check</strong> dye penetrant testing (PT) system. It prepares test surfaces prior to inspection and removes excess red penetrant without requiring special equipment.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Convenient one-touch aerosol spray requiring no special inspection equipment.</li>
      <li>Works on ferrous, non-ferrous, magnetic, non-magnetic metals, ceramics, and glass.</li>
      <li>Non-corrosive formulation—safe for aluminum alloys and magnesium alloys.</li>
      <li>System detectability: flaws down to 1 µm width and 10 µm depth (at 10–50 °C).</li>
      <li>PRTR Not Applicable and low toxicity.</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Cast parts—pinholes, cold shuts, shrinkage cracks.</li>
      <li>Forged parts and weld joints—cracks, cavities, defective fusion.</li>
      <li>Metal fatigue—grinding cracks, quench cracks, cutting tool cracks.</li>
      <li>Leak testing for tanks, boilers, and pipes; seal testing for heat-seal packages.</li>
    </ul>
    <h5 class="mt-3">4-Step Dye Penetrant Testing (PT) Procedure</h5>
    <ol>
      <li><strong>Pre-Treatment:</strong> Clean oil, grease, and rust from the test surface using <em>Micro Check Cleaner (000141)</em>.</li>
      <li><strong>Penetration:</strong> Spray red <em>Micro Check Penetrating Solution (000143)</em> and allow 5–6 minutes dwell time.</li>
      <li><strong>Cleaning:</strong> Wipe away excess red penetrant from the surface using a cloth moistened with <em>Micro Check Cleaner (000141)</em>.</li>
      <li><strong>Development:</strong> Spray white <em>Micro Check Development Solution (000145)</em>; flaws and micro-cracks appear clearly in red against the white coating.</li>
    </ol>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000141 (JIP141)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>420 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (6 cans × 4 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Appearance</th><td>Colorless transparent liquid</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>0–60 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">System Detectability</th><td>Width 1 µm × Depth 10 µm (10–50 °C)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Companion Products</th><td>000143 (Penetrating Solution) & 000145 (Development Solution)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Use together with 000143 and 000145 for complete 4-step PT flaw detection.</li>
        <li>Flammable aerosol—operate in well-ventilated areas away from ignition sources.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  64, 20, 110, 63,
  'ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION น้ำยาแทรกซึมสีแดง (NDT ขั้นตอนที่ 2) 420 ml',
  'ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION Dye Penetrant 420 ml',
  10, '000143', 0, 0,
  'น้ำยาแทรกซึมสีแดงสำหรับตรวจหารอยร้าวแบบไม่ทำลาย (NDT / Dye Penetrant Testing) ซึมเข้าสู่รอยร้าวหรือตามดขนาดเล็กมากที่มองไม่เห็นด้วยตาเปล่า ใช้ร่วมกับ 000141 และ 000145 ขนาด 420 ml',
  'Red dye penetrant spray (420 ml) in the ICHINEN Micro Check NDT system. Penetrates invisible micro-cracks and pinholes across metals, welds, ceramics, and glass. Use with 000141 and 000145.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION น้ำยาแทรกซึมสีแดง 420 ml</h3>
    <p><strong>MICRO CHECK PENETRATING SOLUTION (รหัส 000143 / JIP143)</strong> เป็นน้ำยาแทรกซึมสีแดง (Red Liquid) สำหรับการตรวจสอบรอยร้าวแบบไม่ทำลาย (PT / Dye Penetrant Testing) ออกแบบให้แทรกซึมเข้าสู่รอยร้าว ตามด และช่องว่างขนาดจิ๋วที่มองด้วยตาเปล่าไม่เห็นได้อย่างรวดเร็วและแม่นยำ</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>ของเหลวสีแดงความสามารถในการแทรกซึมสูง มองเห็นรอยตำหนิได้คมชัดเมื่อดึงขึ้นด้วยน้ำยาแสดงผล</li>
      <li>ใช้ได้กับโลหะทุกชนิด (เหล็ก อะลูมิเนียม สเตนเลส แมกนีเซียมอัลลอย) รวมถึงแก้วและเซรามิก</li>
      <li>ไม่กัดกร่อนผิวชิ้นงาน ใช้งานง่ายแบบสเปรย์กระป๋องเดียว ไม่ต้องใช้ไฟ UV หรือเครื่องมือพิเศษ</li>
      <li>ตรวจจับข้อบกพร่องได้ที่ช่วงอุณหภูมิ 0–80 °C</li>
      <li>ความไวการตรวจจับของชุดระบบ: กว้าง 1 µm × ลึก 10 µm (ที่ 10–50 °C)</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ตรวจรอยร้าวและตามดในชิ้นงานหล่อ (Casting) และชิ้นงานตีขึ้นรูป (Forging)</li>
      <li>ตรวจรอยร้าวแนวเชื่อม (Welded Points) รูพรุน และข้อต่อที่บกพร่อง</li>
      <li>ตรวจรอยร้าวจากความล้า การเจียร และเครื่องมือตัด</li>
      <li>ตรวจหารอยรั่วในถัง บอยเลอร์ ท่อ และทดสอบรอยซีลบรรจุภัณฑ์</li>
    </ul>
    <h5 class="mt-3">ขั้นตอนการตรวจสอบรอยร้าว 4 ขั้นตอน (PT Inspection)</h5>
    <ol>
      <li><strong>Pre-Treatment (ทำความสะอาด):</strong> ฉีดพ่น <em>Micro Check Cleaner (000141)</em> เพื่อขจัดคราบน้ำมันและสิ่งสกปรกออกจากผิวชิ้นงาน</li>
      <li><strong>Penetration (แทรกซึม):</strong> ฉีดพ่น <em>Micro Check Penetrating Solution (000143)</em> สีแดง แล้วทิ้งไว้ประมาณ 5–6 นาที</li>
      <li><strong>Cleaning (เช็ดออก):</strong> ใช้ผ้าชุบ <em>Micro Check Cleaner (000141)</em> เช็ดน้ำยาสีแดงส่วนเกินบนผิวหน้าออกให้สะอาด</li>
      <li><strong>Development (แสดงผล):</strong> ฉีดพ่น <em>Micro Check Development Solution (000145)</em> สีขาวลงบนผิวหน้า รอยร้าวหรือตามดจะปรากฏเป็นเส้น/จุดสีแดงชัดเจน</li>
    </ol>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000143 (JIP143)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>420 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (6 กระป๋อง × 4 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ลักษณะของเหลว</th><td>ของเหลวสีแดง (Red Liquid)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>0–80 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ระยะเวลาทิ้งให้แทรกซึม</th><td>ประมาณ 5–6 นาที</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">สินค้าใช้ร่วมกันในชุด</th><td>000141 (Cleaner) และ 000145 (Development Solution)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">หมายเหตุด้านสารเคมี</th><td>PRTR: Applicable (โปรดตรวจสอบข้อกำหนดการใช้งานและการระบายอากาศ)</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>ระวังการเปื้อนเสื้อผ้าหรือพื้นผิวที่ไม่ต้องการ เนื่องจากเป็นสีย้อมสีแดงเข้มข้น</li>
        <li>เป็นสารไวไฟ ควรใช้งานในบริเวณอากาศถ่ายเทดีและเก็บห่างจากเปลวไฟ</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000143 (JIP143) MICRO CHECK PENETRATING SOLUTION Dye Penetrant 420 ml</h3>
    <p><strong>MICRO CHECK PENETRATING SOLUTION (Item No. 000143 / JIP143)</strong> is the red liquid penetrant used in the <strong>ICHINEN Chemicals Micro Check</strong> dye penetrant testing (PT) system. It rapidly draws into microscopic cracks, pinholes, and defects invisible to the naked eye.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>High-visibility red penetrant liquid providing sharp contrast against the white developer.</li>
      <li>Safe, non-corrosive formulation compatible with ferrous, non-ferrous metals, aluminum/magnesium alloys, ceramics, and glass.</li>
      <li>One-touch aerosol requires no UV lamp or specialized inspection equipment.</li>
      <li>Usable across 0–80 °C surface temperatures; typical dwell time 5–6 minutes.</li>
      <li>System detectability down to 1 µm width and 10 µm depth (at 10–50 °C).</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Castings (pinholes, hot tears, shrinkage cracks) and forgings (forging cracks).</li>
      <li>Welded joints (cracks, cavities, lack of fusion).</li>
      <li>Metal fatigue cracks from grinding, heat treatment, or cutting tools.</li>
      <li>Leak detection in tanks, boilers, pipes, and heat-seal packaging checks.</li>
    </ul>
    <h5 class="mt-3">4-Step Dye Penetrant Testing (PT) Procedure</h5>
    <ol>
      <li><strong>Pre-Treatment:</strong> Clean oil, grease, and rust from the test surface using <em>Micro Check Cleaner (000141)</em>.</li>
      <li><strong>Penetration:</strong> Spray red <em>Micro Check Penetrating Solution (000143)</em> and allow 5–6 minutes dwell time.</li>
      <li><strong>Cleaning:</strong> Wipe away excess red penetrant from the surface using a cloth moistened with <em>Micro Check Cleaner (000141)</em>.</li>
      <li><strong>Development:</strong> Spray white <em>Micro Check Development Solution (000145)</em>; flaws and micro-cracks appear clearly in red against the white coating.</li>
    </ol>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000143 (JIP143)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>420 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (6 cans × 4 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Appearance</th><td>Red liquid</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>0–80 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Recommended Dwell Time</th><td>5–6 minutes</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Companion Products</th><td>000141 (Cleaner) & 000145 (Development Solution)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance Note</th><td>PRTR: Applicable — follow local ventilation & chemical handling rules</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Intense red dye—protect clothing and surrounding surfaces from overspray.</li>
        <li>Flammable aerosol—use in well-ventilated spaces away from heat or flames.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  65, 20, 110, 63,
  'ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION น้ำยาแสดงผลสีขาว (NDT ขั้นตอนที่ 4) 420 ml',
  'ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION Dye Penetrant 420 ml',
  10, '000145', 0, 0,
  'น้ำยาแสดงผลชนิดผงสีขาวสำหรับชุดตรวจหารอยร้าว Micro Check (NDT / PT) ดึงน้ำยาแทรกซึมสีแดงออกจากรอยร้าวด้วยปรากฏการณ์ Capillary Action เพื่อให้เห็นตำหนิชัดเจน ขนาด 420 ml',
  'White powder developer spray (420 ml) for ICHINEN Micro Check dye penetrant testing (PT). Draws trapped red penetrant (000143) out of cracks via capillary action for clear visual inspection.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION น้ำยาแสดงผลสีขาว 420 ml</h3>
    <p><strong>MICRO CHECK DEVELOPMENT SOLUTION (รหัส 000145 / JIP145)</strong> เป็นน้ำยาแสดงผล (Developer) ชนิดผงสีขาวเมื่อแห้ง ในชุดตรวจสอบรอยร้าวแบบไม่ทำลาย <strong>Micro Check</strong> จาก ICHINEN Chemicals ทำหน้าที่ดูดซับน้ำยาแทรกซึมสีแดง (000143) ออกจากรอยร้าวด้วยหลัก Capillary Action ทำให้รอยร้าวขนาดจิ๋วปรากฏชัดเจนบนพื้นหลังสีขาว</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>เมื่อแห้งจะเคลือบเป็นฟิล์มผงสีขาวสม่ำเสมอ ช่วยตัดสีกับรอยแทรกซึมสีแดงได้อย่างชัดเจน</li>
      <li>ความไวการตรวจจับตามมาตรฐาน JIS Z 2343-2 (Level 2) ตรวจจับรอยร้าวกว้าง 1 µm ลึก 10 µm ได้</li>
      <li>ไม่กัดกร่อนผิวโลหะ ปลอดภัยต่ออลูมิเนียมอัลลอยและแมกนีเซียมอัลลอย</li>
      <li>ใช้งานง่ายทั้งในอาคารและกลางแจ้ง ไม่ต้องใช้เครื่องมือพิเศษ</li>
      <li>ผ่านมาตรฐาน PRTR (Not Applicable) และความเป็นพิษต่ำ</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ขั้นตอนสุดท้ายของการตรวจหารอยร้าวบนชิ้นงานหล่อ งานตีขึ้นรูป และแนวเชื่อม</li>
      <li>ตรวจสอบความล้าของโลหะ รอยแตกจากการเจียร/ชุบแข็ง และเครื่องมือตัด</li>
      <li>ตรวจสอบการรั่วซึมของถัง บอยเลอร์ ท่อ และซีลบรรจุภัณฑ์</li>
    </ul>
    <h5 class="mt-3">ขั้นตอนการตรวจสอบรอยร้าว 4 ขั้นตอน (PT Inspection)</h5>
    <ol>
      <li><strong>Pre-Treatment (ทำความสะอาด):</strong> ฉีดพ่น <em>Micro Check Cleaner (000141)</em> เพื่อขจัดคราบน้ำมันและสิ่งสกปรกออกจากผิวชิ้นงาน</li>
      <li><strong>Penetration (แทรกซึม):</strong> ฉีดพ่น <em>Micro Check Penetrating Solution (000143)</em> สีแดง แล้วทิ้งไว้ประมาณ 5–6 นาที</li>
      <li><strong>Cleaning (เช็ดออก):</strong> ใช้ผ้าชุบ <em>Micro Check Cleaner (000141)</em> เช็ดน้ำยาสีแดงส่วนเกินบนผิวหน้าออกให้สะอาด</li>
      <li><strong>Development (แสดงผล):</strong> ฉีดพ่น <em>Micro Check Development Solution (000145)</em> สีขาวลงบนผิวหน้า รอยร้าวหรือตามดจะปรากฏเป็นเส้น/จุดสีแดงชัดเจน</li>
    </ol>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000145 (JIP145)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>420 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (6 กระป๋อง × 4 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ลักษณะเมื่อแห้ง</th><td>ฟิล์มผงสีขาว (White Powder Coat)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>0–50 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานความไวอ้างอิง</th><td>JIS Z 2343-2 (Level 2)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">สินค้าใช้ร่วมกันในชุด</th><td>000141 (Cleaner) และ 000143 (Penetrating Solution)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>เขย่ากระป๋องให้ลูกเหล็กด้านในเคลื่อนที่สม่ำเสมออย่างน้อย 30 วินาทีก่อนฉีดพ่น</li>
        <li>ฉีดพ่นบางๆ ให้ทั่วพื้นผิวและหลีกเลี่ยงเปลวไฟหรือประกายไฟ</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000145 (JIP145) MICRO CHECK DEVELOPMENT SOLUTION Dye Penetrant 420 ml</h3>
    <p><strong>MICRO CHECK DEVELOPMENT SOLUTION (Item No. 000145 / JIP145)</strong> is the white-powder developer spray in the <strong>ICHINEN Chemicals Micro Check</strong> PT inspection kit. It pulls trapped red penetrant (000143) back to the surface via capillary action so microscopic flaws stand out sharply against a crisp white background.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Forms an even white powder coat after drying for high-contrast red defect indication.</li>
      <li>High inspection sensitivity conforming to JIS Z 2343-2 (Level 2).</li>
      <li>Non-corrosive and safe for aluminum alloys, magnesium alloys, steel, ceramics, and glass.</li>
      <li>Suitable for both indoor and outdoor inspection without specialized equipment.</li>
      <li>PRTR Not Applicable and low toxicity.</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Final developer stage for PT testing of castings, forgings, and weld seams.</li>
      <li>Detecting fatigue cracks, grinding cracks, quench cracks, and tool fractures.</li>
      <li>Leak detection on tanks, boilers, pipelines, and heat-seal packaging checks.</li>
    </ul>
    <h5 class="mt-3">4-Step Dye Penetrant Testing (PT) Procedure</h5>
    <ol>
      <li><strong>Pre-Treatment:</strong> Clean oil, grease, and rust from the test surface using <em>Micro Check Cleaner (000141)</em>.</li>
      <li><strong>Penetration:</strong> Spray red <em>Micro Check Penetrating Solution (000143)</em> and allow 5–6 minutes dwell time.</li>
      <li><strong>Cleaning:</strong> Wipe away excess red penetrant from the surface using a cloth moistened with <em>Micro Check Cleaner (000141)</em>.</li>
      <li><strong>Development:</strong> Spray white <em>Micro Check Development Solution (000145)</em>; flaws and micro-cracks appear clearly in red against the white coating.</li>
    </ol>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000145 (JIP145)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>420 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (6 cans × 4 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Appearance (after dry)</th><td>White powder coat</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>0–50 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Sensitivity Standard</th><td>JIS Z 2343-2 (Level 2)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Companion Products</th><td>000141 (Cleaner) & 000143 (Penetrating Solution)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Shake can thoroughly until mixing ball rattles freely before spraying a thin, even coat.</li>
        <li>Flammable aerosol—keep away from sparks and open flames.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  66, 20, 108, 63,
  'ICHINEN 000186 (JIP186) DRY LUBRICANT สเปรย์หล่อลื่นชนิดแห้ง PTFE 65 ml',
  'ICHINEN 000186 (JIP186) DRY LUBRICANT PTFE Dispersion Spray 65 ml',
  10, '000186', 0, 0,
  'สเปรย์หล่อลื่นชนิดฟิล์มแห้ง PTFE (PTFE Dispersion Type) ขนาด 65 ml จาก ICHINEN Chemicals ไม่เหนียวเหนอะหนะ ไม่จับฝุ่น เหมาะกับชิ้นส่วนพลาสติก ยาง และแก้เสียงดังจากสายพาน V-belt ทนความร้อนได้สูงถึง 250 °C',
  'Dry film PTFE dispersion lubricant spray (65 ml) by ICHINEN Chemicals. Non-sticky, dust-repellent film ideal for plastic/rubber parts, V-belt squeak elimination, and precision slides. Heat resistant up to 250 °C.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000186 (JIP186) DRY LUBRICANT สเปรย์หล่อลื่นชนิดแห้ง PTFE 65 ml</h3>
    <p><strong>DRY LUBRICANT (รหัส 000186 / JIP186)</strong> จาก <strong>ICHINEN Chemicals (ประเทศญี่ปุ่น)</strong> เป็นสเปรย์หล่อลื่นชนิดฟิล์มแห้งกระจายตัวด้วยผง <strong>PTFE</strong> ไม่เหนียวเหนอะหนะและไม่ดักจับฝุ่นละออง เหมาะอย่างยิ่งสำหรับหล่อลื่นชิ้นส่วนพลาสติก ยาง รางเลื่อน และลดเสียงดังของสายพาน V-belt</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>ฟิล์มแห้งจากผง PTFE ไม่เหนียวเหนอะหนะ ไม่จับฝุ่นหรือเศษสิ่งสกปรก</li>
      <li>เหมาะอย่างยิ่งสำหรับการหล่อลื่นชิ้นส่วนพลาสติก เรซิน และยางโดยไม่ทำลายเนื้อวัสดุ</li>
      <li>ช่วยลดและระงับเสียงเอี๊ยดจากสายพาน V-belt ได้อย่างมีประสิทธิภาพ</li>
      <li>ค่าสัมประสิทธิ์แรงเสียดทานต่ำมากเพียง 0.04–0.07 (Pendulum Friction Coefficient)</li>
      <li>ทนความร้อนได้สูงถึง 250 °C</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ฉีดพ่นที่พูลเลย์และสายพาน V-belt เพื่อลดเสียงดัง</li>
      <li>หล่อลื่นกลอนประตู บานพับ โซ่ และจุดหมุนที่ต้องการความสะอาด</li>
      <li>ช่วยหล่อลื่นขณะประกอบซีลน้ำมัน (Oil Seals) และท่อยาง (Rubber Hoses)</li>
      <li>หล่อลื่นผิวเลื่อนของชิ้นส่วนพลาสติกและเกียร์เรซิน</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000186 (JIP186)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>65 ml / กระป๋อง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>48 กระป๋อง / ลัง (12 กระป๋อง × 4 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ประเภทน้ำยา</th><td>สเปรย์หล่อลื่นชนิดฟิล์มแห้ง (PTFE Dispersion Type)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การทนความร้อน (Heat Resistance)</th><td>250 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ค่าสัมประสิทธิ์แรงเสียดทาน</th><td>0.04–0.07 (Pendulum method)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>250 °C ลงมา</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Applicable (ใช้งานในที่อากาศถ่ายเทดี)</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>ผลิตภัณฑ์เข้าข่ายข้อบังคับสารตัวทำละลายอินทรีย์ (Organic Solvent Reg.: Applicable) ควรใช้งานกลางแจ้งหรือในบริเวณที่มีระบบระบายอากาศดี</li>
        <li>เขย่ากระป๋องก่อนใช้งานทุกครั้ง และหลีกเลี่ยงเปลวไฟ</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000186 (JIP186) DRY LUBRICANT PTFE Dispersion Spray 65 ml</h3>
    <p><strong>DRY LUBRICANT (Item No. 000186 / JIP186)</strong> by <strong>ICHINEN Chemicals (Japan)</strong> is a compact <strong>PTFE powder dispersion</strong> dry-film lubricant spray. It leaves a clean, non-sticky coating that resists dust buildup and excels on plastics, rubbers, and V-belt squeaks.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>PTFE dry film is completely non-sticky and does not attract dust, lint, or grime.</li>
      <li>Ideal, safe lubrication for plastic, resin, and rubber sliding components.</li>
      <li>Effectively eliminates squeaking noise from V-belts and pulleys.</li>
      <li>Ultra-low friction coefficient: 0.04–0.07 (pendulum method).</li>
      <li>Excellent heat resistance up to 250 °C.</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>V-belt pulleys and belts to stop belt squeal.</li>
      <li>Door locks, hinges, chains, and clean-environment mechanisms.</li>
      <li>Assembly aid for fitting oil seals and rubber hoses.</li>
      <li>Sliding contact points of plastic gears and resin components.</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000186 (JIP186)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>65 ml / can</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>48 cans / carton (12 cans × 4 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Type</th><td>Dry Film Lubricant (PTFE Dispersion Type)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Heat Resistance</th><td>250 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Friction Coefficient</th><td>0.04–0.07 (pendulum)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>Up to 250 °C</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Applicable (use with good ventilation)</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Subject to Organic Solvent Poisoning Prevention Ordinance—use outdoors or in well-ventilated spaces.</li>
        <li>Shake well before use and keep away from open flames.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  67, 20, 109, 63,
  'ICHINEN 000598 PARTS & BRAKE CLEANER 840 สเปรย์ล้างชิ้นส่วนและเบรก กระป๋องจัมโบ้ 840 ml',
  'ICHINEN 000598 PARTS & BRAKE CLEANER 840 Jumbo Can 840 ml',
  10, '000598', 0, 0,
  'สเปรย์ล้างทำความสะอาดชิ้นส่วนโลหะและระบบเบรก ขนาดจัมโบ้สุดคุ้ม 840 ml แบรนด์ ICHINEN Chemicals ขจัดคราบน้ำมัน จาระบี และน้ำมันตัดกลึงได้รวดเร็ว พ่นกลับหัวได้ (Bottom-Up OK) ความเป็นพิษต่ำ ไม่กัดกร่อนโลหะ',
  'Economy jumbo-can (840 ml) Parts & Brake Cleaner spray by ICHINEN Chemicals. Rapidly removes oil, grease, and cutting fluids from metal parts and brake assemblies. Low toxicity, non-corrosive to metals, inverted spray OK.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000598 PARTS & BRAKE CLEANER 840 สเปรย์ล้างชิ้นส่วนและเบรก 840 ml</h3>
    <p><strong>PARTS &amp; BRAKE CLEANER 840 (รหัส 000598)</strong> จาก <strong>ICHINEN Chemicals (ประเทศญี่ปุ่น)</strong> เป็นสเปรย์ล้างชิ้นส่วนโลหะ แม่พิมพ์ และระบบเบรก ขนาดจัมโบ้สุดคุ้ม <strong>840 ml</strong> สำหรับงานซ่อมบำรุงยานยนต์ รถโฟล์คลิฟท์ และโรงงานอุตสาหกรรม ขจัดคราบน้ำมันและจาระบีได้อย่างรวดเร็ว</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>กระป๋องจัมโบ้ 840 ml ประหยัดและคุ้มค่าสำหรับงานปริมาณมาก</li>
      <li>ความเป็นพิษต่ำ ไม่เข้าข่ายข้อบังคับสารตัวทำละลายอินทรีย์ (Organic Solvent Reg. Not Applicable)</li>
      <li>ขจัดคราบน้ำมัน จาระบี น้ำมันตัดกลึง และน้ำมันกันสนิมบนชิ้นส่วนโลหะ แม่พิมพ์ และเครื่องมือได้รวดเร็ว</li>
      <li>ตัวน้ำยาไม่กัดกร่อนโลหะ และมีผลกระทบน้อยต่อพลาสติกและยางหลากหลายชนิด</li>
      <li>รองรับการพ่นกลับหัว (Bottom-Up Spray OK) เข้าถึงซอกมุมได้ง่าย</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ล้างชุดเบรกและช่วงล่างของรถยนต์ รถโฟล์คลิฟท์ และเครื่องจักร</li>
      <li>ล้างน้ำมันกันสนิมและน้ำมันตัดกลึงบนชิ้นส่วนโลหะ แม่พิมพ์ (Molds) และเครื่องมือ</li>
      <li>ขจัดคราบจาระบีในชุดเกียร์ (Gearboxes) และตลับลูกปืน (Bearings)</li>
      <li>ล้างคราบน้ำมันบนอุปกรณ์ไฮดรอลิก กระบอกสูบ โซ่ และเครื่องจักรความแม่นยำสูง</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000598</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>840 ml / กระป๋อง (Jumbo Can)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>30 กระป๋อง / ลัง</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ประเภทน้ำยา</th><td>สเปรย์ล้างชิ้นส่วนโลหะและเบรก (Parts &amp; Brake Cleaner)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">พลังการทำความสะอาด</th><td>ปานกลาง–สูง (★★ / 3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ความเร็วในการแห้ง</th><td>ปานกลาง–เร็ว (★★ / 3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>อุณหภูมิห้อง (Normal Temperature)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">คุณสมบัติพิเศษ</th><td>พ่นกลับหัวได้ (Bottom-Up Spray OK)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">มาตรฐานสิ่งแวดล้อม</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>เป็นสารไวไฟ ห้ามใช้งานขณะมีกระแสไฟฟ้าจ่ายเข้าอุปกรณ์</li>
        <li>หลีกเลี่ยงการฉีดพ่นในปริมาณมากเกินไปบนยาง พลาสติก หรือพื้นผิวพ่นสี และควรทดสอบในจุดลับตาก่อน</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000598 PARTS & BRAKE CLEANER 840 Jumbo Can 840 ml</h3>
    <p><strong>PARTS &amp; BRAKE CLEANER 840 (Item No. 000598)</strong> by <strong>ICHINEN Chemicals (Japan)</strong> is an economy-sized <strong>840 ml jumbo can</strong> degreaser engineered for fast removal of oil, grease, and industrial soils from brake systems, molds, bearings, and machinery.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Economy 840 ml jumbo can ideal for high-volume workshop and factory maintenance.</li>
      <li>Low-toxicity formula exempt from Japan’s Organic Solvent Poisoning Ordinance.</li>
      <li>Quickly dissolves stubborn oil, grease, cutting oil, and rust-preventive coatings.</li>
      <li>Non-corrosive to metals with minimal impact on most resins and rubbers.</li>
      <li>Supports inverted spraying (Bottom-Up Spray OK) for hard-to-reach areas.</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Brake system cleaning for automobiles and forklifts.</li>
      <li>Removing rust-preventive and cutting oils from metal parts, molds, and tools.</li>
      <li>Degreasing gearboxes, bearings, chains, hydraulic units, and cylinders.</li>
      <li>Precision machinery and component cleaning.</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000598</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>840 ml / can (Jumbo Can)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>30 cans / carton</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Type</th><td>Parts & Brake Cleaner Spray</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Cleaning Power</th><td>★★ (2/3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Drying Speed</th><td>★★ (2/3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>Normal temperature</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Orientation</th><td>Bottom-Up Spray OK</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance</th><td>PRTR: Not Applicable / Organic Solvent Reg.: Not Applicable / Low Toxicity</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Flammable—do not spray onto energized electrical equipment or hot surfaces.</li>
        <li>Do not overspray on rubber, plastic, or painted surfaces; spot-test sensitive resins first.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
    </div>
  </div>',
  1, NOW(), NOW()
),
(
  68, 20, 109, 63,
  'ICHINEN 000600 NX600 STRONG POWER PARTS & BRAKE CLEANER SUPER-MAX 840 ml',
  'ICHINEN 000600 NX600 Strong Power Parts & Brake Cleaner SUPER-MAX 840 ml',
  10, '000600', 0, 0,
  'สเปรย์ล้างชิ้นส่วนและเบรกสูตรพลังแรงสูงพิเศษ (SUPER-MAX / NX600) กระป๋องจัมโบ้ 840 ml จาก ICHINEN Chemicals พลังล้างระดับสูงสุด (3 ดาว) ขจัดคราบน้ำมันฝังแน่นได้ทันใจ พ่นกลับหัวได้ (Bottom-Up OK) ไม่กัดกร่อนโลหะ',
  'Maximum-strength Strong Power Parts & Brake Cleaner SUPER-MAX (NX600, 840 ml jumbo can) by ICHINEN Chemicals. Top-rated 3/3 cleaning power for stubborn grease & industrial oils, inverted spray OK, low toxicity.',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000600 NX600 STRONG POWER PARTS & BRAKE CLEANER SUPER-MAX 840 ml</h3>
    <p><strong>NX600 SUPER-MAX (รหัส 000600)</strong> จาก <strong>ICHINEN Chemicals (ประเทศญี่ปุ่น)</strong> เป็นสเปรย์ล้างชิ้นส่วนและเบรกรุ่น<strong>พลังล้างแรงพิเศษ (Strong Power)</strong> ในกระป๋องจัมโบ้ <strong>840 ml</strong> สำหรับขจัดคราบน้ำมัน จาระบี และสิ่งสกปรกฝังแน่นในงานยานยนต์และงานอุตสาหกรรมหนัก</p>
    <h5 class="mt-3">จุดเด่นผลิตภัณฑ์ (Key Features)</h5>
    <ul>
      <li>พลังการทำความสะอาดระดับสูงสุด (★★★ 3/3) ในซีรีส์ Parts &amp; Brake Cleaner ของ ICHINEN</li>
      <li>กระป๋องจัมโบ้ 840 ml แรงดันฉีดพ่นสูง ช่วยชะล้างคราบสกปรกฝังแน่นได้รวดเร็ว</li>
      <li>ไม่เข้าข่ายข้อบังคับสารตัวทำละลายอินทรีย์ (Organic Solvent Reg. Not Applicable)</li>
      <li>ขจัดคราบน้ำมัน จาระบี น้ำมันตัดกลึง และน้ำมันกันสนิม โดยไม่กัดกร่อนโลหะ</li>
      <li>รองรับการพ่นกลับหัว (Bottom-Up Spray OK) ใช้งานคล่องตัวแม้ในซอกแคบ</li>
    </ul>
    <h5 class="mt-3">การใช้งาน (Applications)</h5>
    <ul>
      <li>ล้างชุดเบรกของรถยนต์ รถบรรทุก และรถโฟล์คลิฟท์</li>
      <li>ล้างคราบน้ำมันกันสนิม น้ำมันตัดกลึง และคราบเหนียวบนชิ้นส่วนโลหะ แม่พิมพ์ (Molds) และเครื่องมือ</li>
      <li>ขจัดคราบจาระบีฝังแน่นในชุดเกียร์ ตลับลูกปืน โซ่ อุปกรณ์ไฮดรอลิก และกระบอกสูบ</li>
      <li>ทำความสะอาดเครื่องจักรและอุปกรณ์ความแม่นยำสูงในโรงงานอุตสาหกรรม</li>
    </ul>
    <h5 class="mt-3">ข้อมูลจำเพาะ (Specifications)</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">รหัสสินค้า (Item Code)</th><td>000600 (NX600)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">แบรนด์ / ผู้ผลิต</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ปริมาณสุทธิ</th><td>840 ml / กระป๋อง (Jumbo Can)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">การบรรจุ</th><td>24 กระป๋อง / ลัง (12 กระป๋อง × 2 กล่อง)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ประเภทน้ำยา</th><td>สเปรย์ล้างชิ้นส่วนและเบรกพลังแรงพิเศษ (Strong Power Cleaner)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">พลังการทำความสะอาด</th><td>สูงสุด (★★★ / 3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ความเร็วในการแห้ง</th><td>ปานกลาง–เร็ว (★★ / 3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">ช่วงอุณหภูมิใช้งาน</th><td>อุณหภูมิห้อง (Normal Temperature)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">คุณสมบัติพิเศษ</th><td>พ่นกลับหัวได้ (Bottom-Up Spray OK)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">หมายเหตุด้านสารเคมี</th><td>Organic Solvent Reg.: Not Applicable / PRTR: Applicable (โปรดตรวจสอบตามข้อกำหนดไซต์งาน)</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">ข้อควรระวังและการเก็บรักษา</h6>
      <ul class="mb-0 pl-3">
        <li>เป็นสารไวไฟ ห้ามใช้งานขณะมีกระแสไฟฟ้าจ่ายเข้าอุปกรณ์</li>
        <li>พลังการละลายสูงกว่าสูตรทั่วไป ควรทดสอบกับพลาสติก ยาง หรือพื้นผิวพ่นสีก่อนใช้งานจริง</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>ราคาสินค้า:</strong> สินค้านี้จำหน่ายแบบ <strong>ขอใบเสนอราคา (Request a Quote)</strong> กรุณาติดต่อทีมงาน Duck Riders เพื่อรับราคาพิเศษและตรวจสอบสต็อกพร้อมจัดส่ง
    </div>
  </div>',
  '<div class="ichinen-specification">
    <h3>ICHINEN 000600 NX600 Strong Power Parts & Brake Cleaner SUPER-MAX 840 ml</h3>
    <p><strong>NX600 SUPER-MAX (Item No. 000600)</strong> by <strong>ICHINEN Chemicals (Japan)</strong> is a heavy-duty, maximum-strength <strong>840 ml jumbo can</strong> parts and brake cleaner formulated to blast away stubborn oil, grease, cutting fluids, and industrial contaminants.</p>
    <h5 class="mt-3">Key Features</h5>
    <ul>
      <li>Strongest cleaning power rating (★★★ 3/3) in ICHINEN’s Parts & Brake Cleaner lineup.</li>
      <li>High-pressure 840 ml jumbo aerosol quickly flushes away heavy grime and baked-on grease.</li>
      <li>Exempt from Japan’s Organic Solvent Poisoning Ordinance (low-toxicity formulation).</li>
      <li>Non-corrosive to metals; fast evaporation without oily residue.</li>
      <li>Supports inverted spraying (Bottom-Up Spray OK) for confined spaces.</li>
    </ul>
    <h5 class="mt-3">Applications</h5>
    <ul>
      <li>Heavy-duty cleaning of automotive, truck, and forklift brake assemblies.</li>
      <li>Removing rust-preventive oils, cutting oils, and sludge from metal parts, molds, and tools.</li>
      <li>Degreasing gearboxes, bearings, chains, hydraulic systems, and cylinders.</li>
      <li>Maintenance cleaning for precision industrial machinery.</li>
    </ul>
    <h5 class="mt-3">Technical Specifications</h5>
    <table class="table table-bordered table-striped mt-2" style="max-width: 680px;">
      <tbody>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Item Code</th><td>000600 (NX600)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Brand / Manufacturer</th><td>ICHINEN Chemicals (Japan)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Volume</th><td>840 ml / can (Jumbo Can)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Carton Packing</th><td>24 cans / carton (12 cans × 2 boxes)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Type</th><td>Strong Power Parts & Brake Cleaner</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Cleaning Power</th><td>★★★ (3/3 — Strongest)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Drying Speed</th><td>★★ (2/3)</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Operating Temperature</th><td>Normal temperature</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Orientation</th><td>Bottom-Up Spray OK</td></tr>
        <tr><th style="width: 42%; background-color: #f8f9fa;">Compliance Note</th><td>Organic Solvent Reg.: Not Applicable / PRTR: Applicable</td></tr>
      </tbody>
    </table>
    <div class="mt-3 p-3 bg-light rounded border">
      <h6 class="font-weight-bold mb-2">Precautions &amp; Handling</h6>
      <ul class="mb-0 pl-3">
        <li>Flammable aerosol—never apply to energized electrical circuits or hot surfaces.</li>
        <li>High solvency power—spot-test on plastics, rubbers, and painted surfaces before heavy application.</li>
      </ul>
    </div>
    <div class="mt-3 p-3 rounded border" style="background: #fff7ed; border-color: #fed7aa !important;">
      <strong>Pricing:</strong> Available upon <strong>Request a Quote</strong>. Please contact Duck Riders for volume pricing and current stock availability.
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

-- 5. Product Pictures (283 - 291: type=1 main product image)
INSERT INTO `product_picture` (`id`, `product_id`, `type`, `name`) VALUES
(283, 60, 1, 'JIP107_Rust_Jet_420ml.png'),
(284, 61, 1, 'JIP115_Stainless_Cut_F_420ml.png'),
(285, 62, 1, 'JIP117_Electronic_Parts_Cleaner_420ml.png'),
(286, 63, 1, 'JIP141_Micro_Check_Cleaner_420ml.png'),
(287, 64, 1, 'JIP143_Micro_Check_Penetration_420ml.png'),
(288, 65, 1, 'JIP145_Micro_Check_Development_420ml.png'),
(289, 66, 1, 'JIP186_Dry_Lubricant_65ml.png'),
(290, 67, 1, 'JIP598_Parts_Brake_Cleaner_840ml.png'),
(291, 68, 1, 'NX600_Super_Max_Cleaner_840ml.png')
ON DUPLICATE KEY UPDATE
  `product_id` = VALUES(`product_id`),
  `type` = VALUES(`type`),
  `name` = VALUES(`name`);

COMMIT;
