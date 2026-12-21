-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (OVERHAUL LEAK TEST MACHINE – EP.1)
-- วัตถุประสงค์: เพิ่มบทความตอนที่ 1 ของโปรเจกต์โอเวอร์ฮอลเครื่องทดสอบการรั่วซึมลงตาราง blog
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add Knowledge Blog Article: OVERHAUL LEAK TEST MACHINE – EP.1
-- Reference: https://web.facebook.com/share/p/1DmW9PWVwd/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(
  13,
  'OVERHAUL LEAK TEST MACHINE – EP.1',
  'เจาะลึกโปรเจกต์ Overhaul เครื่องจักรทดสอบการรั่วซึมของชิ้นงานด้วยแรงดันลม 0–35 Bar แบบจุ่มน้ำ พร้อมการออกแบบชุดจับยึดชิ้นงาน (Jig) ใหม่จำนวน 6 ชุด แบบปรับเปลี่ยนได้ รองรับชิ้นงาน 2 รุ่น โดยทีมวิศวกร DRD',
  '<div class="blog-knowledge-article">
  <p>
    ในกระบวนการผลิตชิ้นส่วนอุตสาหกรรมที่ต้องรองรับแรงดัน การตรวจสอบการรั่วซึม (<strong>Leak Test</strong>) ถือเป็นขั้นตอนควบคุมคุณภาพที่สำคัญ บทความนี้นำเสนอผลงานจากทีมงาน <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> กับโปรเจกต์ <strong>OVERHAUL LEAK TEST MACHINE – EP.1</strong>
  </p>

  <h3 class="mt-4 mb-3">1. โจทย์ความต้องการจากลูกค้า (Customer Requirement)</h3>
  <p>
    ลูกค้าต้องการให้ทีมงาน DRD ดำเนินการ <strong>Overhaul เครื่องจักรทดสอบการรั่วซึมของชิ้นงานเดิม</strong> เพื่อเพิ่มประสิทธิภาพการทำงานและปรับปรุงส่วนต่าง ๆ ให้เหมาะสมกับรูปแบบการผลิตและรุ่นชิ้นงานในปัจจุบัน
  </p>

  <h3 class="mt-4 mb-3">2. หลักการทำงานและขอบเขตการปรับปรุงใน EP.1</h3>
  <ul>
    <li><strong>การทดสอบแรงดันสูง 0–35 Bar:</strong> ใช้ลมอัดสร้างแรงดันทดสอบตั้งแต่ 0–35 Bar แล้วนำชิ้นงานลงจุ่มน้ำเพื่อตรวจสอบการรั่วซึม</li>
    <li><strong>ออกแบบชุดจับยึดชิ้นงาน (Jig) จำนวน 6 ชุด:</strong> ออกแบบโครงสร้างสแตนเลสและจุดยึดให้เหมาะสมกับลักษณะการจับยึดและการใช้งานของเครื่องจักร</li>
    <li><strong>Jig แบบปรับเปลี่ยนได้ (Adjustable Jig):</strong> รองรับชิ้นงานทั้งหมด 2 รุ่น โดยสามารถปรับเปลี่ยนชุด Jig ให้เหมาะสมกับชิ้นงานแต่ละรุ่นได้อย่างสะดวก</li>
    <li><strong>ถัง Accumulator และตู้คอนโทรล PLC:</strong> เตรียมความพร้อมด้านเสถียรภาพแรงดันลมและระบบควบคุมอัตโนมัติด้วย Mitsubishi PLC</li>
  </ul>

  <hr class="my-4">
  <p class="text-muted">
    <em>อ้างอิงเนื้อหาจาก: <a href="https://web.facebook.com/share/p/1DmW9PWVwd/" target="_blank" rel="noopener noreferrer">โพสต์ OVERHAUL LEAK TEST MACHINE – EP.1 บนเพจ Automation Machine (DuckRiders)</a></em>
  </p>
</div>',
  1,
  '2026-11-22 08:00:00',
  '2026-11-22 08:00:00',
  '01_leak_test_frame_front.jpg'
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
