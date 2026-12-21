-- =====================================================================
-- ประเภทไฟล์: Script เพิ่มบทความ (blog id=15: คู่มือเลือก Electric Actuator TOYO Robotics)
-- วัตถุประสงค์: เพิ่มบทความเปรียบเทียบซีรีส์ GTH, ETH, Rod Type และ ETB ลงตาราง blog
-- =====================================================================
-- Database: `duckri_db`
-- Add Knowledge Blog Article: TOYO Robotics Electric Actuator Selection Guide

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
/*!40101 SET NAMES utf8mb4 */;

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(
  15,
  'คู่มือเลือก Electric Actuator แบรนด์ TOYO Robotics: GTH vs ETH vs Rod Type vs ETB',
  'เปรียบเทียบและวิธีเลือกใช้ Electric Actuator แบรนด์ TOYO Robotics รุ่น GTH, ETH, ETB, Rod Type, CGTH และ CHG2 Electric Gripper พร้อมสเปกและคำแนะนำจากวิศวกร DRD',
  '<p>คู่มือเลือกใช้ Electric Actuator แบรนด์ TOYO Robotics สำหรับงานระบบอัตโนมัติในโรงงานอุตสาหกรรม</p>',
  1,
  '2026-12-04 10:00:00',
  '2026-12-04 10:00:00',
  ''
)
ON DUPLICATE KEY UPDATE
  `title` = VALUES(`title`),
  `description` = VALUES(`description`),
  `status` = 1,
  `updated_at` = VALUES(`updated_at`);

COMMIT;
