-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation)
-- วัตถุประสงค์: เพิ่มบทความแนวคิดงาน Automation ร่วมกับหุ่นยนต์ Cobot ลงตาราง blog
-- =====================================================================
-- phpMyAdmin SQL Dump
-- Database: `duckri_db`
-- Add Knowledge Blog Article: Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation
-- Reference: https://www.facebook.com/share/p/1MzMptHx3W/

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(
  14,
  'Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation',
  'แนวคิดการประยุกต์ใช้ Q-Lock Element Pin (Pneumatic Single Action) ร่วมกับฐาน Mobile Cobot Base เพื่อการเคลื่อนย้าย กำหนดตำแหน่งแม่นยำ และยึดล็อกอย่างปลอดภัยในโรงงานอุตสาหกรรม โดย MARUKA MACHINERY (THAILAND) ร่วมกับทีมวิศวกร DRD',
  '<div class="blog-knowledge-article">
  <p>
    การนำ <strong>Cobot (Collaborative Robot)</strong> มาใช้งานในโรงงานอุตสาหกรรมยุคใหม่ ไม่ได้จำกัดอยู่แค่การติดตั้งถาวรในจุดเดียวอีกต่อไป บทความนี้นำเสนอไอเดียโซลูชัน <strong>Q-Lock Element Pin กับ Mobile Cobot Automation</strong> จากโจทย์และแนวคิดของ <strong>บริษัท MARUKA MACHINERY (THAILAND) CO., LTD.</strong> ที่นำมาประยุกต์ใช้งานร่วมกับฐานติดตั้งโคบอทแบบเคลื่อนย้ายได้
  </p>

  <h3 class="mt-4 mb-3">1. Q-Lock Element Pin คืออะไร?</h3>
  <p>
    <strong>Q-Lock Element Pin (Pneumatic Single Action)</strong> เป็นอุปกรณ์ทำงานด้วยลมที่ใช้ร่วมกับ <strong>Q-Lock Element Bush</strong> เพื่อช่วยจัดตำแหน่ง (Positioning) และยึดล็อก (Locking) ชิ้นส่วนให้มีความแม่นยำและมั่นคง เหมาะสำหรับงานที่ต้องการติดตั้ง ถอดเปลี่ยน และกำหนดตำแหน่งซ้ำได้อย่างสม่ำเสมอ
  </p>

  <h3 class="mt-4 mb-3">2. ไอเดีย Solution: Mobile Cobot Base สำหรับโรงงาน</h3>
  <p>
    แนวคิดของลูกค้าคือการนำ <strong>Q-Lock</strong> มาประยุกต์ใช้กับ <strong>Mobile Cobot Base</strong> หรือฐานติดตั้งโคบอทแบบเคลื่อนย้ายได้ เพื่อให้สามารถนำ Cobot ไปใช้งานตามจุดต่าง ๆ ภายในโรงงานได้อย่างยืดหยุ่น:
  </p>
  <ul>
    <li><strong>เคลื่อนย้ายได้สะดวก:</strong> นำ Cobot ไปยังตำแหน่งทำงานที่ต้องการ เช่น โต๊ะตรวจสอบชิ้นงาน (Inspection Table) หรือสถานีประกอบต่าง ๆ</li>
    <li><strong>กำหนดตำแหน่งได้แม่นยำ:</strong> ใช้ Q-Lock Pin และ Bush เป็นส่วนหนึ่งของระบบกำหนดตำแหน่งฐาน ให้เกิดความเที่ยงตรงทุกครั้งที่เข้าประจำจุด</li>
    <li><strong>ยึดล็อกก่อนเริ่มทำงาน:</strong> ช่วยให้ฐานอยู่ในตำแหน่งที่ออกแบบไว้ พร้อมตรวจสอบการล็อกและระบบความปลอดภัยก่อนเริ่มใช้งาน</li>
  </ul>

  <h3 class="mt-4 mb-3">3. ต่อยอดจากสินค้าอุตสาหกรรมสู่ Robot Automation จริง</h3>
  <p>
    จากสินค้าอุตสาหกรรมหนึ่งชิ้น สู่แนวคิด Solution ที่ช่วยเพิ่มความยืดหยุ่นให้กับการประยุกต์ใช้ <strong>Robot Automation</strong> ในโรงงาน โดยมี <strong>MARUKA MACHINERY (THAILAND) CO., LTD.</strong> (โทร. 02-743-0791) เป็นผู้เสนอแนวคิด Solution ในครั้งนี้
  </p>

  <hr class="my-4">
  <p class="text-muted">
    <em>อ้างอิงเนื้อหาจาก: <a href="https://www.facebook.com/share/p/1MzMptHx3W/" target="_blank" rel="noopener noreferrer">โพสต์ Q-Lock Element Pin กับไอเดีย Mobile Cobot Automation บนเพจ Automation Machine (DuckRiders)</a></em>
  </p>
</div>',
  1,
  '2026-10-19 08:50:00',
  '2026-10-19 08:50:00',
  '01_cobot_mobile_base.jpg'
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
