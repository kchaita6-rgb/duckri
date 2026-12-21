-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นเครื่อง CNC)
-- วัตถุประสงค์: เพิ่มบทความระบบ Return Tank สำหรับเครื่อง CNC ลงตาราง blog
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add Knowledge Blog Article: RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นสำหรับเครื่อง CNC
-- Reference: https://web.facebook.com/share/p/1JbdaVABdv/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(
  12,
  'RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นสำหรับเครื่อง CNC พร้อมตู้คอนโทรล PLC',
  'เจาะลึกผลงานการประกอบเครื่องจักร เดินสายไฟฟ้า (Electrical Wiring) และเขียนโปรแกรมควบคุม PLC สำหรับระบบปั๊มหมุนเวียนน้ำหล่อเย็น RETURN TANK ขนาดมอเตอร์ 750W จำนวน 2 ตัว สลับการทำงานอัตโนมัติพร้อม Level Sensor สำหรับเครื่อง CNC ขนาดใหญ่ โดยทีมวิศวกร DRD',
  '<div class="blog-knowledge-article">
  <p>
    ในการทำงานของเครื่องจักร CNC ขนาดใหญ่ ระบบจ่ายและหมุนเวียนน้ำหล่อเย็น (<strong>Coolant Return System</strong>) ถือเป็นหัวใจสำคัญที่ช่วยรักษาอุณหภูมิและประสิทธิภาพการตัดเฉือน บทความนี้นำเสนออีกหนึ่งผลงานจากทีมงาน <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> กับโปรเจกต์ <strong>RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นสำหรับเครื่อง CNC</strong>
  </p>

  <h3 class="mt-4 mb-3">1. โจทย์ความต้องการจากลูกค้า (Customer Requirement)</h3>
  <p>
    ลูกค้าต้องการให้ทีมงาน DRD ดำเนินการประกอบเครื่องจักร เดินสายไฟฟ้า (<strong>Electrical Wiring</strong>) และเขียนโปรแกรมควบคุมการทำงาน เพื่อสร้างระบบปั๊มหมุนเวียนน้ำหล่อเย็นเพิ่มเติมสำหรับเครื่อง CNC ขนาดใหญ่ให้ทำงานร่วมกับกระบวนการผลิตได้อย่างอัตโนมัติ
  </p>

  <h3 class="mt-4 mb-3">2. องค์ประกอบและหลักการทำงานของ RETURN TANK</h3>
  <ul>
    <li><strong>ชุดปั๊มน้ำหล่อเย็น (Dual 750W Pumps):</strong> ใช้มอเตอร์ปั๊มขนาด 750 วัตต์ จำนวน 2 ตัว สำหรับปั๊มและหมุนเวียนน้ำหล่อเย็นกลับเข้าสู่ระบบ</li>
    <li><strong>ระบบสลับการทำงานของปั๊ม (Auto Alternation):</strong> ออกแบบให้ปั๊มทั้ง 2 ตัวสลับกันทำงาน เพื่อกระจายชั่วโมงการใช้งานของมอเตอร์แต่ละตัวและยืดอายุการใช้งาน</li>
    <li><strong>ระบบตรวจจับระดับน้ำหล่อเย็น (Level Sensor):</strong> ติดตั้ง Level Sensor ตรวจสอบระดับน้ำภายในถังสแตนเลส และส่งสัญญาณควบคุมการเริ่ม/หยุดทำงานของปั๊มตามระดับที่กำหนด</li>
    <li><strong>ระบบควบคุมไฟฟ้าและโปรแกรม PLC:</strong> ประกอบตู้คอนโทรล เดินสายไฟฟ้า และเขียนโปรแกรม Mitsubishi PLC (FX3G-24M) ให้ทุกอุปกรณ์ทำงานสัมพันธ์กันอัตโนมัติ</li>
  </ul>

  <hr class="my-4">
  <p class="text-muted">
    <em>อ้างอิงเนื้อหาจาก: <a href="https://web.facebook.com/share/p/1JbdaVABdv/" target="_blank" rel="noopener noreferrer">โพสต์ RETURN TANK – ระบบหมุนเวียนน้ำหล่อเย็นสำหรับเครื่อง CNC บนเพจ Automation Machine (DuckRiders)</a></em>
  </p>
</div>',
  1,
  '2026-12-03 08:00:00',
  '2026-12-03 08:00:00',
  '01_return_tank_front.jpg'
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
