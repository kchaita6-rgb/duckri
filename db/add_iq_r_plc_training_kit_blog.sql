-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (ชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series)
-- วัตถุประสงค์: เพิ่มบทความแนะนำชุดฝึก MITSUBISHI FA Training ลงตาราง blog
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add Knowledge Blog Article: ชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series (MITSUBISHI FA Training)
-- Reference: https://web.facebook.com/share/p/1Kko7p3pWM/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(
  11,
  'ออกแบบชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series รองรับทั้ง Basic, Advanced Analog I/O และ Sink/Source',
  'เจาะลึกผลงานการออกแบบและจัดทำชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series สำหรับฝ่าย Training ของ MITSUBISHI FA โดยทีมวิศวกร DRD รองรับการฝึกตั้งแต่ระดับ Basic PLC ภาษา Ladder ไปจนถึง Advanced PLC ด้าน Analog Input/Output พร้อมวงจร Digital I/O แบบ Sink & Source',
  '<div class="blog-knowledge-article">
  <p>
    ในการพัฒนาทักษะบุคลากรด้านระบบอัตโนมัติอุตสาหกรรม ชุดฝึกปฏิบัติการ (<strong>PLC Training Kit</strong>) ที่มีโครงสร้างใกล้เคียงหน้างานจริงถือเป็นเครื่องมือสำคัญที่ช่วยให้ผู้เรียนเข้าใจทั้งการเขียนโปรแกรมและการต่อวงจรควบคุมได้อย่างแม่นยำ บทความนี้ขอนำเสนออีกหนึ่งผลงานจากทีมวิศวกร <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> ที่ได้รับความไว้วางใจจากลูกค้า <strong>MITSUBISHI FA ฝ่าย Training</strong> ในการออกแบบและจัดทำชุดฝึกเขียนโปรแกรม <strong>PLC รุ่น MELSEC iQ-R Series</strong> ซึ่งเป็นหนึ่งในแพลตฟอร์ม PLC ที่ได้รับความนิยมในอุตสาหกรรมไทย
  </p>

  <h3 class="mt-4 mb-3">1. โจทย์ความต้องการจากลูกค้า (MITSUBISHI FA Training)</h3>
  <p>
    ลูกค้าต้องการให้ทีม DRD ออกแบบและจัดทำชุดฝึกสำหรับใช้ในการอบรมเขียนโปรแกรม <strong>PLC รุ่น iQ-R Series</strong> โดยต้องรองรับการเรียนรู้และฝึกปฏิบัติจริงแบ่งออกเป็น 2 ระดับหลัก เพื่อให้ผู้เข้าอบรมสามารถต่อยอดจากพื้นฐานไปสู่การประยุกต์ใช้งานในโรงงานอุตสาหกรรมได้ครบถ้วน
  </p>

  <h3 class="mt-4 mb-3">2. โครงสร้างหลักสูตรการฝึก 2 ระดับ (Basic &amp; Advanced PLC)</h3>
  <ul>
    <li>
      <strong>BASIC PLC:</strong> ออกแบบมาสำหรับผู้เริ่มต้นเรียนรู้พื้นฐานการเขียนโปรแกรม PLC ด้วย<strong>ภาษา Ladder</strong> การทำความเข้าใจโครงสร้างอินพุต/เอาต์พุต และการควบคุมลอจิกพื้นฐาน
    </li>
    <li>
      <strong>ADVANCED PLC:</strong> ออกแบบมาสำหรับผู้เรียนที่ต้องการฝึกเขียนโปรแกรมและประยุกต์ใช้งานฟังก์ชัน PLC ขั้นสูง โดยเฉพาะการจัดการ<strong>สัญญาณ Analog Input / Output</strong> เพื่อฝึกเขียนโปรแกรมรับและส่งสัญญาณอนาล็อก นำไปประยุกต์ใช้กับอุปกรณ์และกระบวนการจริงในโรงงานอุตสาหกรรม
    </li>
  </ul>

  <h3 class="mt-4 mb-3">3. จุดเด่นของชุดฝึก: Digital I/O, Analog I/O และ Sink &amp; Source</h3>
  <p>
    ชุดฝึกเขียนโปรแกรม PLC รุ่น iQ-R Series ชุดนี้ไม่ได้จำกัดอยู่แค่การฝึกใช้งาน <strong>Digital Input / Output</strong> ทั่วไปเท่านั้น แต่ยังถูกออกแบบให้รองรับการฝึกใช้งานที่ครอบคลุมยิ่งขึ้น ได้แก่
  </p>
  <ul>
    <li>
      <strong>รองรับการฝึกใช้งานแบบ Sink &amp; Source:</strong> ตัวชุดฝึกรองรับการเชื่อมต่อโมดูล Input / Output ทั้งรูปแบบ <strong>Sink</strong> และ <strong>Source</strong> (มีสวิตช์เลือก Input Sink/Source บนแผงควบคุม) เพื่อให้ผู้เรียนเข้าใจความแตกต่างของการเดินสาย การเชื่อมต่อเซ็นเซอร์ และสามารถประยุกต์ใช้งานวงจรควบคุมได้อย่างหลากหลาย
    </li>
    <li>
      <strong>ชุดจำลองสัญญาณ Analog I/O ในตัว:</strong> แผงควบคุมมาพร้อมภาค <strong>Analog Input</strong> (จอแสดงผลตัวเลข 3 หลัก พร้อมปุ่มปรับค่า 0&ndash;10 V) และ <strong>Analog Output</strong> (จอแสดงผลตัวเลข 3 หลัก พร้อมขั้วต่อ GND / SIGNAL) ช่วยให้การทดสอบโปรแกรม Analog เป็นไปอย่างสะดวกและเห็นผลลัพธ์ชัดเจน
    </li>
    <li>
      <strong>ออกแบบในรูปแบบกระเป๋าพกพามาตรฐาน:</strong> ติดตั้งชุด PLC iQ-R บน Baseplate ร่วมกับแผงควบคุม ไฟแสดงสถานะ (Y77&ndash;Y70) ขั้วต่อไฟเลี้ยง 0V/24V และสวิตช์เปิด-ปิดภายในเคสอะลูมิเนียมที่แข็งแรง พร้อมใช้งานสำหรับการจัดอบรมนอกสถานที่หรือในห้องปฏิบัติการ
    </li>
  </ul>

  <h3 class="mt-4 mb-3">4. บริการด้านระบบอัตโนมัติและชุดฝึกของ DRD</h3>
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
    <strong>สนใจสั่งทำชุดฝึก PLC Training Kit หรือปรึกษาการออกแบบเครื่องจักรอัตโนมัติและตู้คอนโทรล:</strong><br>
    บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)<br>
    โทร. 02-103-4404 หรือ 082-554-1269 (คุณอภิชัย)<br>
    Line: @duckriders<br>
    E-mail: <a href="mailto:center@duckriders.co.th">center@duckriders.co.th</a><br>
    Website: <a href="https://www.duckriders.co.th" target="_blank" rel="noopener noreferrer">www.duckriders.co.th</a><br>
    Facebook: <a href="https://www.facebook.com/DuckRiders" target="_blank" rel="noopener noreferrer">facebook.com/DuckRiders</a> |
    <a href="https://www.facebook.com/PLCTrainingKit" target="_blank" rel="noopener noreferrer">facebook.com/PLCTrainingKit</a>
  </p>
  <p class="text-muted">
    <em>อ้างอิงเนื้อหาจาก: <a href="https://web.facebook.com/share/p/1Kko7p3pWM/" target="_blank" rel="noopener noreferrer">โพสต์ชุดฝึกเขียนโปรแกรม PLC รุ่น iQ-R Series (MITSUBISHI FA Training) บนเพจ Automation Machine (DuckRiders)</a></em>
  </p>
</div>',
  1,
  '2026-11-19 01:00:00',
  '2026-11-19 01:00:00',
  'plc_iq_r_training_kit.jpg'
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
