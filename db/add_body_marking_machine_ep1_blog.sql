-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (blog id=10: BODY MARKING MACHINE – EP.1)
-- วัตถุประสงค์: เพิ่มบทความความรู้การออกแบบเครื่อง Dot Matrix Marking พร้อม Vision Inspection
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add Knowledge Blog Article: BODY MARKING MACHINE – EP.1
-- Reference: https://web.facebook.com/share/p/1ZLpQ7XeFf/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(
  10,
  'BODY MARKING MACHINE – EP.1: ออกแบบเครื่องทำ Dot Matrix Marking พร้อมระบบ Vision Inspection และ Data Logging',
  'เจาะลึกโจทย์งาน Automation การออกแบบและสร้างเครื่อง BODY MARKING MACHINE สำหรับทำ Dot Matrix Marking ลงบนชิ้นงานโลหะ ครบ 5 ข้อมูลสำคัญ พร้อมระบบกล้องตรวจสอบ (Vision Inspection) และ Data Logging เพื่อต่อยอดสู่ระบบ Product Traceability โดยทีมวิศวกร DRD',
  '<div class="blog-knowledge-article">
  <p>
    ในสายการผลิตอุตสาหกรรมยุคใหม่ การระบุข้อมูลประจำชิ้นงานและการตรวจสอบย้อนกลับ (<strong>Product Traceability</strong>) ถือเป็นหัวใจสำคัญของการควบคุมคุณภาพ บทความนี้ขอนำเสนอโจทย์งาน Automation จากหน้างานจริงของทีมงาน <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> กับโปรเจกต์ <strong>BODY MARKING MACHINE &ndash; EP.1</strong>
  </p>

  <h3 class="mt-4 mb-3">1. โจทย์ความต้องการจากลูกค้า (Customer Requirement)</h3>
  <p>
    ลูกค้าต้องการออกแบบและสร้างเครื่องจักรสำหรับทำ <strong>Dot Matrix Marking</strong> ลงบนชิ้นงานโลหะ เพื่อใช้ระบุข้อมูลประจำชิ้นงานแต่ละชิ้น และใช้เป็นข้อมูลสำหรับตรวจสอบย้อนกลับในกระบวนการผลิตได้อย่างแม่นยำและเป็นระบบ
  </p>

  <h3 class="mt-4 mb-3">2. ข้อมูลสำคัญ 5 รายการที่เครื่องต้อง Mark ลงบนชิ้นงาน</h3>
  <p>
    ระบบถูกออกแบบให้สามารถสร้างและบันทึกข้อมูลลงบนชิ้นงานโลหะได้ครบทั้ง 5 รายการ ได้แก่
  </p>
  <ul>
    <li><strong>1. Model:</strong> รุ่นของชิ้นงานที่ผลิต</li>
    <li><strong>2. Production Date:</strong> วัน / เดือน / ปี ที่ผลิต</li>
    <li><strong>3. Serial Number:</strong> หมายเลขประจำรุ่นของชิ้นงาน</li>
    <li><strong>4. Production Sequence:</strong> ลำดับชิ้นงานที่ผลิต</li>
    <li><strong>5. Shift Work:</strong> ช่วงเวลาการทำงานของแต่ละกะ โดยบันทึกข้อมูลอย่างต่อเนื่อง</li>
  </ul>

  <h3 class="mt-4 mb-3">3. ระบบตรวจสอบความถูกต้องด้วยกล้อง (Vision Inspection)</h3>
  <p>
    หลังจากเครื่องทำการ Mark ข้อมูลลงบนชิ้นงานเรียบร้อยแล้ว กระบวนการยังไม่จบเพียงเท่านั้น ลูกค้ายังต้องการให้มี<strong>ระบบกล้องสำหรับตรวจสอบ Dot Matrix (Vision Inspection)</strong> เพื่อยืนยันว่าข้อมูลที่ Mark ลงไปบนชิ้นงานมีความถูกต้อง ชัดเจน และสามารถอ่านได้ตามเงื่อนไขที่กำหนด ก่อนปล่อยชิ้นงานเข้าสู่ขั้นตอนถัดไป
  </p>

  <h3 class="mt-4 mb-3">4. การจัดเก็บข้อมูลเพื่อต่อยอดระบบ Traceability (Data Logging)</h3>
  <p>
    อีกหนึ่งโจทย์สำคัญของโปรเจกต์นี้คือ <strong>Data Logging</strong> โดยทีมวิศวกรต้องออกแบบระบบให้รองรับการจัดเก็บข้อมูลการผลิตในอนาคต เพื่อให้โรงงานสามารถนำข้อมูลไปต่อยอดเป็นระบบ <strong>Product Traceability</strong> และใช้ตรวจสอบประวัติการผลิตย้อนหลังได้อย่างสมบูรณ์
  </p>
  <p>
    ดังนั้น งานนี้จึงไม่ได้เป็นเพียงการสร้างเครื่อง Marking แต่เป็นการออกแบบโซลูชันที่เชื่อมโยงตั้งแต่การระบุข้อมูล การตรวจสอบคุณภาพอัตโนมัติ ไปจนถึงโครงสร้างการจัดเก็บข้อมูลการผลิตในระยะยาว รอติดตามแนวทางการออกแบบเครื่อง BODY MARKING MACHINE ของทีม DRD ได้ใน EP. ถัดไปครับ
  </p>

  <h3 class="mt-4 mb-3">5. บริการด้านระบบอัตโนมัติและงานวิศวกรรมของ DRD</h3>
  <ul>
    <li>บริการออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ</li>
    <li>บริการออกแบบระบบคอนโทรล ตู้คอนโทรล และงาน Wiring</li>
    <li>บริการประกอบเครื่องจักรตามแบบ</li>
    <li>บริการออกแบบและผลิตตู้ระบบ SCADA และ IoT</li>
    <li>บริการออกแบบและผลิตตู้คอนโทรล PLC, Servo, Inverter</li>
    <li>บริการติดตั้งระบบไฟฟ้าเครื่องจักรและตู้ไฟเครื่องจักร</li>
  </ul>

  <hr class="my-4">

  <p>
    <strong>สนใจปรึกษาการออกแบบเครื่องจักรอัตโนมัติ หรือระบบ Marking &amp; Vision Inspection:</strong><br>
    บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)<br>
    โทร. 02-103-4404 หรือ 082-554-1269 (คุณอภิชัย)<br>
    Line: @duckriders<br>
    E-mail: <a href="mailto:center@duckriders.co.th">center@duckriders.co.th</a><br>
    Website: <a href="https://www.duckriders.co.th" target="_blank" rel="noopener noreferrer">www.duckriders.co.th</a><br>
    Facebook: <a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer">facebook.com/DuckRiders</a> |
    <a href="https://www.facebook.com/PLCTrainingKit" target="_blank" rel="noopener noreferrer">facebook.com/PLCTrainingKit</a>
  </p>
  <p class="text-muted">
    <em>อ้างอิงเนื้อหาจาก: <a href="https://web.facebook.com/share/p/1ZLpQ7XeFf/" target="_blank" rel="noopener noreferrer">โพสต์ BODY MARKING MACHINE &ndash; EP.1 บนเพจ Automation Machine (DuckRiders)</a></em>
  </p>
</div>',
  1,
  '2026-11-25 01:00:00',
  '2026-11-25 01:00:00',
  'body_marking_machine_ep1.jpg'
)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `description` = VALUES(`description`),
  `content` = VALUES(`content`),
  `status` = VALUES(`status`),
  `created_at` = VALUES(`created_at`),
  `updated_at` = VALUES(`updated_at`),
  `img` = VALUES(`img`);

COMMIT;
