-- =====================================================================
-- ประเภทไฟล์: Full Database Dump / Backup ล่าสุดในโฟลเดอร์นี้ (2 ธ.ค. 2026 — 21 ตาราง)
-- วัตถุประสงค์: สำรองฐานข้อมูลชุดใหญ่สุด (รวมตารางใหม่ inventory_stocks, machine_schedules, production_queues)
-- ข้อควรระวัง: ไฟล์ขนาดใหญ่และมีข้อมูลจริง ห้าม import ทับ Production โดยไม่สำรองข้อมูลก่อน และแนะนำรัน php artisan migrate เพิ่มหลัง restore
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 02, 2026 at 04:58 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `duckri_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `address`
--

CREATE TABLE `address` (
  `id` int(11) NOT NULL,
  `first_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `last_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `user_id` int(11) NOT NULL,
  `address1` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `address2` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `address3` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `province` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `country` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `postcode` varchar(16) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `first_name`, `last_name`, `user_id`, `address1`, `address2`, `address3`, `province`, `country`, `postcode`, `phone`, `created_at`, `updated_at`) VALUES
(9, '', '', 4, '57/2', 'ตำบล บางแก้ว อำเภอเมือง', 'สมุทรปราการ', '', '', '10540', '0', '2023-12-09 23:56:39', '2023-12-09 23:56:39'),
(10, '', '', 5, '84/7 หมู่บ้าน สวนสนธิ', 'เขตลาดกระบัง', 'กรุงเทพมหานคร', '', '', '210', '0', '2023-12-10 00:03:26', '2023-12-10 00:03:26'),
(11, '', '', 6, '22/15 ถนนพหลโยธิน', 'ตำบลหลักหก อำเภอปากเกร็ด', 'นนทบุรี', '', '', '1120', '0', '2023-12-10 00:04:33', '2023-12-10 00:04:33'),
(12, 'สุรชัย', 'แสนสุข', 9, '123 หมู่ 45 ตำบลป่าแดด', 'อำเภอซอยน่าน', 'กรุงเทพมหานคร', '', '', '10280', '0874458541', '2024-01-13 06:14:28', '2024-01-13 06:14:28'),
(13, 'ณัฐพงศ์', 'ประมูล', 10, '456 หมู่ 78 ตำบลน้ำใส', 'เขาใหญ่', 'สวนดอก', '', '', '44586', '0844532168', '2024-01-13 06:38:56', '2024-01-13 06:38:56'),
(14, 'ณัฐกานต์', 'อัมพร', 11, '890 หมู่ 12 ตำบลสุขสวัสดิ์', 'สวนดอก', 'หลวง', '', '', '10286', '0812368785', '2024-01-13 06:57:15', '2024-01-13 06:57:15'),
(15, 'สุนทร', 'พรมมี', 12, '123 หมู่ 45 ตำบลน้ำใส', 'ปลายมาศ', 'สุรินทร์', '', '', '44520', '0953456789', '2024-01-13 15:10:01', '2024-01-13 15:10:01'),
(16, 'รัชชานนท์', 'เสริมธนวิศาล', 22, '190/306 พฤกษา28/2', 'แพรกษา', 'Thailand', '', '', '10280', '085802514', '2024-01-14 17:27:55', '2024-01-14 17:27:55'),
(17, 'test', 'tse', 2265, '99/2 หมู่ 2', 'tuyturd', 'eurerueu', '', '', '84190', '0622139172', '2024-03-16 02:43:38', '2024-03-16 02:43:38'),
(18, 'test', 'tse', 2266, '99/2 หมู่ 2', 'tuyturd', 'eurerueu', '', '', '84190', '0622139172', '2024-03-18 08:29:24', '2024-03-18 08:29:24'),
(19, 'Siriphong', 'Kingtong', 2267, 'to7ty7o', 'o7t', 'to7', '', '', '0', 'to', '2024-03-18 08:31:05', '2024-03-18 08:31:05'),
(20, 'นายอนันต์ชัย', 'งามเกตุสุข', 2268, '88/1 ม.6 ต.สระแก้ว', 'bangplee', 'สุพรรณบุรี', '', '', '72230', '+66987256264', '2024-03-18 08:43:55', '2024-03-18 08:43:55'),
(21, 'อนันต์ชัย', 'งามเกตุสุข', 2271, '57/2 หมู่.2 หนามแดง-บางพลี15', 'bangplee', 'สมุทรปราการ', '', '', '10540', '0987256264', '2024-03-23 05:34:07', '2024-03-23 05:34:07'),
(22, 'สมหมาย', 'ภานพ', 2276, '190/306 พฤกษา28/2', 'แพรกษา เมือง', 'สมุทรปราการ', '', '', '10280', '085802514', '2024-04-16 17:33:54', '2024-04-16 17:33:54'),
(23, 'อนันต์ชัย', 'งามเกตุสุข', 2269, '57/2 หมู่.2 หนามแดง-บางพลี15', 'บางแก้ว', 'บางพลี', 'สมุทรปราการ', 'ไทย', '10540', '0987256264', '2024-04-29 07:08:14', '2024-05-13 07:59:47'),
(24, 'Kitti', 'Chaita', 2034, 'Anumanrachathon Rd.', 'Suriyawong', 'Thailand', '', '', '10500', '0947950929', '2026-10-19 06:25:58', '2026-10-19 06:25:58');

-- --------------------------------------------------------

--
-- Table structure for table `blog`
--

CREATE TABLE `blog` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `img` varchar(1024) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(1, 'ELECTRICAL CONTROL & PROGRAMMING', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \"><u><b>Hi We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</b></u></p><p class=\"font_7 \"><img src=\"http://www.duckriders.co.th/frontend/img/p12.png\" style=\"width: 411px;\"><u><b><br></b></u></p>', 1, '2023-12-10 15:40:07', '2024-04-29 07:26:15', '231226_213345_658ae449cb4f7.jpg'),
(2, 'รถลากจูง Electric Towing car ที่ขับเคลื่อนด้วย Battery', 'รถลากจูง Electric Towing car ที่ขับเคลื่อนด้วย Battery บริการออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ บริการออกแบบระบบคอนโทรล ตู้คอนโทรล Wiring บริการประกอบเครื่องจักรตามแบบ บริการออกแบบและผลิตตู้ระบบ iot บริการออกแบบและผลิตตู้คอนโทรล PLC Servo Inverter บริการติดตั้งระบบไฟฟ้าเครื่องจักร ตู้ไฟเครื่องจักร We are machine maker #DuckridersDuckRiders PLCTrainingKit #Automation #Automationmachine #ตู้คอนโทรล #Wiring #ออกแบบเครื่องจักรอัตโนมัติ #ไฟฟ้า #CNC #เนมเพลท #inverter #SI #control #IoTsystem #PLC #omron #siemens #ABB #Mitsubishi #Servo #speedcontroller #Keyency #Rockwell #MachineDesign #Factory #Industrial #Education', '<p><strong>รถลากจูง Electric Towing car ที่ขับเคลื่อนด้วย Battery</strong></p>\r\n<p>\r\n  ขอขอบคุณทุกท่านที่กดไลน์ กดแชร์ ให้แอดมินนะคะ<br>\r\n  แอดขอฝากติดตามเพจของเราในทุกช่องทางไม่ว่าจะเป็น Youtube ,Tiktok ,Line ในอ้อมอกอ้อมใจด้วยนะคะ\r\n</p>\r\n<ul>\r\n  <li>บริการออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ</li>\r\n  <li>บริการออกแบบระบบคอนโทรล ตู้คอนโทรล Wiring</li>\r\n  <li>บริการประกอบเครื่องจักรตามแบบ</li>\r\n  <li>บริการออกแบบและผลิตตู้ระบบ iot</li>\r\n  <li>บริการออกแบบและผลิตตู้คอนโทรล PLC Servo Inverter</li>\r\n  <li>บริการติดตั้งระบบไฟฟ้าเครื่องจักร ตู้ไฟเครื่องจักร</li>\r\n</ul>\r\n<p>We are machine maker <a href=\"https://www.facebook.com/hashtag/duckriders\" target=\"_blank\" rel=\"noopener noreferrer\">#Duckriders</a></p>\r\n<hr>\r\n<p>\r\n  <strong>สนใจติดต่อสอบถามข้อมูลเพิ่มเติมได้ที่</strong><br>\r\n  บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด<br>\r\n  โทร. <a href=\"tel:021034404\">02-103-4404</a><br>\r\n  โทร. <a href=\"tel:0825541269\">082-5541269</a> อภิชัย<br>\r\n  E-mail : <a href=\"mailto:center@duckriders.co.th\">center@duckriders.co.th</a><br>\r\n  Inbox : <a href=\"https://www.facebook.com/DuckRiders\" target=\"_blank\" rel=\"noopener noreferrer\">https://www.facebook.com/DuckRiders</a><br>\r\n  <a href=\"https://www.facebook.com/PLCTrainingKit\" target=\"_blank\" rel=\"noopener noreferrer\">https://www.facebook.com/PLCTrainingKit</a><br>\r\n  Website : <a href=\"http://www.duckriders.co.th\" target=\"_blank\" rel=\"noopener noreferrer\">www.duckriders.co.th</a>\r\n</p>\r\n<p class=\"blog-hashtags\">\r\n  <a href=\"https://www.facebook.com/hashtag/automation\" target=\"_blank\" rel=\"noopener noreferrer\">#Automation</a>\r\n  <a href=\"https://www.facebook.com/hashtag/automationmachine\" target=\"_blank\" rel=\"noopener noreferrer\">#Automationmachine</a>\r\n  <a href=\"https://www.facebook.com/hashtag/%E0%B8%95%E0%B8%B9%E0%B9%89%E0%B8%84%E0%B8%AD%E0%B8%99%E0%B9%82%E0%B8%97%E0%B8%A3%E0%B8%A5\" target=\"_blank\" rel=\"noopener noreferrer\">#ตู้คอนโทรล</a>\r\n  <a href=\"https://www.facebook.com/hashtag/wiring\" target=\"_blank\" rel=\"noopener noreferrer\">#Wiring</a>\r\n  <a href=\"https://www.facebook.com/hashtag/%E0%B8%AD%E0%B8%AD%E0%B8%81%E0%B9%81%E0%B8%9A%E0%B8%9A%E0%B9%80%E0%B8%84%E0%B8%A3%E0%B8%B7%E0%B9%88%E0%B8%AD%E0%B8%87%E0%B8%88%E0%B8%B1%E0%B8%81%E0%B8%A3%E0%B8%AD%E0%B8%B1%E0%B8%95%E0%B9%82%E0%B8%99%E0%B8%A1%E0%B8%B1%E0%B8%95%E0%B8%B4\" target=\"_blank\" rel=\"noopener noreferrer\">#ออกแบบเครื่องจักรอัตโนมัติ</a>\r\n  <a href=\"https://www.facebook.com/hashtag/%E0%B9%84%E0%B8%9F%E0%B8%9F%E0%B9%89%E0%B8%B2\" target=\"_blank\" rel=\"noopener noreferrer\">#ไฟฟ้า</a>\r\n  <a href=\"https://www.facebook.com/hashtag/cnc\" target=\"_blank\" rel=\"noopener noreferrer\">#CNC</a>\r\n  <a href=\"https://www.facebook.com/hashtag/%E0%B9%80%E0%B8%99%E0%B8%A1%E0%B9%80%E0%B8%9E%E0%B8%A5%E0%B8%97\" target=\"_blank\" rel=\"noopener noreferrer\">#เนมเพลท</a>\r\n  <a href=\"https://www.facebook.com/hashtag/inverter\" target=\"_blank\" rel=\"noopener noreferrer\">#inverter</a>\r\n  <a href=\"https://www.facebook.com/hashtag/si\" target=\"_blank\" rel=\"noopener noreferrer\">#SI</a>\r\n  <a href=\"https://www.facebook.com/hashtag/control\" target=\"_blank\" rel=\"noopener noreferrer\">#control</a>\r\n  <a href=\"https://www.facebook.com/hashtag/iotsystem\" target=\"_blank\" rel=\"noopener noreferrer\">#IoTsystem</a>\r\n  <a href=\"https://www.facebook.com/hashtag/plc\" target=\"_blank\" rel=\"noopener noreferrer\">#PLC</a>\r\n</p>', 1, '2023-12-10 15:40:07', '2026-12-02 06:33:13', '240606_235744_6661ea882f360.jpg'),
(9, 'เครื่องเติมอากาศ FUJIMAC (Made in Japan): หลักการทำงาน จุดเด่น และการดูแลตรวจซ่อมเบื้องต้น', 'สรุปองค์ความรู้เกี่ยวกับเครื่องเติมอากาศและปั๊มลมระบบไดอะแฟรมแม่เหล็กไฟฟ้า (Electromagnetic Linear Diaphragm) แบรนด์ FUJIMAC จากประเทศญี่ปุ่น ทั้งหลักการทำงาน จุดเด่นด้านการประหยัดพลังงาน การเลือกใช้งานให้เหมาะกับระบบบำบัดน้ำเสีย งานเพาะเลี้ยงสัตว์น้ำ และอุตสาหกรรม รวมถึงแนวทางการตรวจสอบและดูแลรักษาเบื้องต้นจากทีมวิศวกร DRD', '<div class=\"blog-knowledge-article\">\r\n  <p>\r\n    ในการออกแบบและดูแลระบบบำบัดน้ำเสีย ระบบเพาะเลี้ยงสัตว์น้ำ รวมถึงระบบจ่ายลมในงานอุตสาหกรรม ความเสถียรของ <strong>เครื่องเติมอากาศ (Air Pump / Air Blower)</strong> ถือเป็นหัวใจสำคัญที่ส่งผลโดยตรงต่อคุณภาพน้ำ ประสิทธิภาพกระบวนการผลิต และค่าใช้จ่ายด้านพลังงานในระยะยาว บทความนี้จึงรวบรวมองค์ความรู้จากการฝึกอบรมเชิงปฏิบัติการ <em>FUJIMAC &ndash; Product &amp; Service Training</em> ของทีมงานบริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD) เพื่อถ่ายทอดความเข้าใจตั้งแต่หลักการทำงาน จุดเด่นเชิงวิศวกรรม ไปจนถึงแนวทางการตรวจเช็กและดูแลรักษาเบื้องต้นอย่างถูกต้อง\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">1. FUJIMAC คืออะไร? และหลักการทำงานแบบ Electromagnetic Linear Diaphragm</h3>\r\n  <p>\r\n    <strong>FUJIMAC (ฟูจิแมค)</strong> เป็นเครื่องเติมอากาศและปั๊มลมระบบไดอะแฟรมคุณภาพสูงจากประเทศญี่ปุ่น (Made in Japan) ที่ใช้เทคโนโลยีขับเคลื่อนแบบ <strong>Electromagnetic Linear Diaphragm</strong> แตกต่างจากปั๊มลมแบบลูกสูบหรือโรตารีทั่วไป กล่าวคือ ใช้แรงแม่เหล็กไฟฟ้าขับเคลื่อนแกนแม่เหล็กให้สั่นสะเทือนในแนวตรงเพื่ออัดอากาศผ่านแผ่นไดอะแฟรมคู่\r\n  </p>\r\n  <p>\r\n    ข้อดีของโครงสร้างแบบไม่ใช้เพลาหมุนหรือแปรงถ่านคือ ช่วยลดการเสียดสีทางกล ไม่จำเป็นต้องใช้น้ำมันหล่อลื่น ทำให้ลมที่จ่ายออกมาสะอาด ปราศจากไอน้ำมัน และช่วยลดความร้อนสะสมภายในตัวเครื่องได้อย่างมีประสิทธิภาพ\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">2. จุดเด่นเชิงวิศวกรรมของเครื่องเติมอากาศ FUJIMAC</h3>\r\n  <ul>\r\n    <li><strong>จ่ายลมได้อย่างสม่ำเสมอ:</strong> ออกแบบให้แรงดันและอัตราการไหลของอากาศคงที่ รองรับระบบที่ต้องการออกซิเจนหรือแรงดันลมต่อเนื่อง</li>\r\n    <li><strong>ประหยัดพลังงาน 20&ndash;30%:</strong> ใช้กำลังไฟฟ้าต่ำเมื่อเทียบกับปั๊มลมแบบเดิมในพิกัดอัตราการไหลใกล้เคียงกัน ช่วยลดต้นทุนค่าไฟฟ้าในระยะยาว</li>\r\n    <li><strong>ทำงานเสียงเงียบและลดแรงสั่นสะเทือน:</strong> โครงสร้างการขับเคลื่อนแบบ Linear และระบบลดเสียงภายในช่วยให้ระดับเสียงรบกวนต่ำ เหมาะกับพื้นที่ที่ต้องการความเงียบ</li>\r\n    <li><strong>โครงสร้างอะลูมิเนียมระบายความร้อนได้ดี:</strong> ตัวเรือนผลิตจากอะลูมิเนียมที่แข็งแรง ทนทานต่อสภาพแวดล้อม และช่วยถ่ายเทความร้อนออกจากตัวเครื่อง ทำให้อุปกรณ์ภายในมีอายุการใช้งานยาวนาน</li>\r\n    <li><strong>รองรับการทำงานต่อเนื่อง 24 ชั่วโมง:</strong> สามารถเดินเครื่องต่อเนื่องได้ตลอดวันภายใต้เงื่อนไขการติดตั้ง การระบายอากาศ และแรงดันต้าน (Back Pressure) ที่เหมาะสมตามสเปกของผู้ผลิต</li>\r\n  </ul>\r\n\r\n  <h3 class=\"mt-4 mb-3\">3. การประยุกต์ใช้งานที่เหมาะสมกับ FUJIMAC</h3>\r\n  <p>\r\n    ด้วยคุณสมบัติที่ให้ลมสะอาด เสียงเงียบ และประหยัดไฟ เครื่องเติมอากาศ FUJIMAC จึงถูกนำไปใช้งานอย่างแพร่หลายในหลากหลายกลุ่มงาน ดังนี้\r\n  </p>\r\n  <ul>\r\n    <li><strong>ระบบบำบัดน้ำเสีย (Wastewater Treatment):</strong> เติมออกซิเจนให้จุลินทรีย์ในถังบำบัดน้ำเสียทั้งในอาคาร โรงงาน และระบบชุมชน</li>\r\n    <li><strong>บ่อปลา บ่อกุ้ง และระบบเพาะเลี้ยงสัตว์น้ำ:</strong> เพิ่มปริมาณออกซิเจนละลายน้ำ (DO) อย่างสม่ำเสมอ ลดความเสี่ยงสัตว์น้ำขาดอากาศ</li>\r\n    <li><strong>บ่อปลาคาร์ฟและตู้ปลาสวยงาม:</strong> ทำงานเงียบ ไม่รบกวนพื้นที่พักอาศัย และให้ลมสะอาดปลอดภัยต่อสัตว์น้ำ</li>\r\n    <li><strong>งานเติมอากาศในห้องปฏิบัติการ:</strong> ให้ปริมาณลมแม่นยำและไม่มีการปนเปื้อนของน้ำมัน</li>\r\n    <li><strong>ระบบอุตสาหกรรมที่ต้องการจ่ายลมต่อเนื่อง:</strong> ใช้เป็นแหล่งกำเนิดลมแรงดันต่ำในไลน์การผลิตหรือเครื่องจักรเฉพาะทาง</li>\r\n  </ul>\r\n\r\n  <h3 class=\"mt-4 mb-3\">4. แนวทางการตรวจสอบและดูแลตรวจซ่อมเบื้องต้น</h3>\r\n  <p>\r\n    การเข้าใจวิธีตรวจเช็กและบำรุงรักษาเบื้องต้นไม่เพียงช่วยยืดอายุการใช้งานของเครื่องเติมอากาศ แต่ยังช่วยป้องกันความเสียหายรุนแรงที่อาจทำให้ระบบหยุดชะงักได้ โดยมีหลักการตรวจสอบสำคัญดังนี้\r\n  </p>\r\n  <ul>\r\n    <li><strong>ตรวจสอบอัตราการไหลและท่อส่งลม:</strong> สังเกตปริมาณฟองอากาศหรือแรงดันลมปลายทาง หากลมอ่อนลงควรตรวจเช็กท่อลม ข้อต่อ วาล์ว หรือหัวจ่ายอากาศว่ามีการอุดตันหรือรั่วซึมหรือไม่</li>\r\n    <li><strong>ตรวจเช็กแผ่นกรองอากาศ (Air Filter):</strong> ทำความสะอาดแผ่นกรองอากาศด้านดูดอย่างสม่ำเสมอ เพื่อไม่ให้ฝุ่นละอองเข้าไปสะสมในห้องลมและลดภาระการทำงานของไดอะแฟรม</li>\r\n    <li><strong>สังเกตเสียงและการสั่นสะเทือนผิดปกติ:</strong> หากเครื่องมีเสียงดังขึ้นหรือสั่นผิดปกติ อาจเป็นสัญญาณว่าแผ่นไดอะแฟรมเริ่มเสื่อมสภาพตามอายุการใช้งาน หรือชิ้นส่วนยึดเกาะหลวม ควรหยุดตรวจสอบทันที</li>\r\n    <li><strong>ตรวจสอบสภาพแวดล้อมและการระบายความร้อน:</strong> ควรติดตั้งเครื่องในบริเวณที่อากาศถ่ายเทสะดวก ไม่จมน้ำ และไม่วางในที่อับร้อน เพื่อให้ตัวเรือนอะลูมิเนียมระบายความร้อนได้เต็มประสิทธิภาพ</li>\r\n    <li><strong>ทดสอบการทำงานหลังตรวจซ่อม:</strong> หลังเปลี่ยนอะไหล่หรือทำความสะอาด ควรทดสอบการจ่ายลมจริง (เช่น การต่อท่อทดสอบแรงดันลมและฟองอากาศ) เพื่อยืนยันว่าเครื่องกลับมาทำงานได้เต็มประสิทธิภาพ</li>\r\n  </ul>\r\n\r\n  <h3 class=\"mt-4 mb-3\">5. บทบาทของทีมงาน DRD ในการให้คำปรึกษาและบริการ</h3>\r\n  <p>\r\n    การเรียนรู้และฝึกอบรมเรื่องการตรวจซ่อมจากผู้เชี่ยวชาญช่วยให้ทีมงาน <strong>Duck Riders Development (DRD)</strong> มีความเข้าใจผลิตภัณฑ์ในเชิงลึก มากกว่าการเป็นเพียงผู้จำหน่าย แต่สามารถให้คำแนะนำการเลือกรุ่นที่เหมาะสม การติดตั้งที่ถูกต้อง การตรวจเช็กอาการเบื้องต้น และการดูแลรักษาอย่างถูกวิธี เพื่อดูแลลูกค้าได้อย่างครบวงจร\r\n  </p>\r\n\r\n  <hr class=\"my-4\">\r\n\r\n  <p>\r\n    <strong>สนใจสินค้าเครื่องเติมอากาศ FUJIMAC หรือต้องการขอคำปรึกษาและใบเสนอราคา:</strong><br>\r\n    ดูรายละเอียดสินค้ารุ่นต่างๆ ได้ที่ <a href=\"/products?type=fujimac\">หมวดสินค้า FUJIMAC บนเว็บไซต์ DRD</a>\r\n  </p>\r\n  <p>\r\n    <strong>ช่องทางติดต่อ บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD):</strong><br>\r\n    โทร. 02-103-4404 หรือ 082-554-1269 (คุณอภิชัย)<br>\r\n    E-mail: <a href=\"mailto:center@duckriders.co.th\">center@duckriders.co.th</a><br>\r\n    Facebook: <a href=\"https://www.facebook.com/DuckRiders\" target=\"_blank\" rel=\"noopener noreferrer\">facebook.com/DuckRiders</a>\r\n  </p>\r\n  <p class=\"text-muted\">\r\n    <em>อ้างอิงเนื้อหาจาก: <a href=\"https://web.facebook.com/share/p/1KMbsbt6n7/\" target=\"_blank\" rel=\"noopener noreferrer\">โพสต์กิจกรรม FUJIMAC &ndash; Product &amp; Service Training บนเพจ Automation Machine (DuckRiders)</a></em>\r\n  </p>\r\n</div>', 1, '2026-12-02 10:50:00', '2026-12-02 10:50:00', 'fujimac_40r2_main.png'),
(10, 'BODY MARKING MACHINE – EP.1: ออกแบบเครื่องทำ Dot Matrix Marking พร้อมระบบ Vision Inspection และ Data Logging', 'เจาะลึกโจทย์งาน Automation การออกแบบและสร้างเครื่อง BODY MARKING MACHINE สำหรับทำ Dot Matrix Marking ลงบนชิ้นงานโลหะ ครบ 5 ข้อมูลสำคัญ พร้อมระบบกล้องตรวจสอบ (Vision Inspection) และ Data Logging เพื่อต่อยอดสู่ระบบ Product Traceability โดยทีมวิศวกร DRD', '<div class=\"blog-knowledge-article\">\r\n  <p>\r\n    ในสายการผลิตอุตสาหกรรมยุคใหม่ การระบุข้อมูลประจำชิ้นงานและการตรวจสอบย้อนกลับ (<strong>Product Traceability</strong>) ถือเป็นหัวใจสำคัญของการควบคุมคุณภาพ บทความนี้ขอนำเสนอโจทย์งาน Automation จากหน้างานจริงของทีมงาน <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> กับโปรเจกต์ <strong>BODY MARKING MACHINE &ndash; EP.1</strong>\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">1. โจทย์ความต้องการจากลูกค้า (Customer Requirement)</h3>\r\n  <p>\r\n    ลูกค้าต้องการออกแบบและสร้างเครื่องจักรสำหรับทำ <strong>Dot Matrix Marking</strong> ลงบนชิ้นงานโลหะ เพื่อใช้ระบุข้อมูลประจำชิ้นงานแต่ละชิ้น และใช้เป็นข้อมูลสำหรับตรวจสอบย้อนกลับในกระบวนการผลิตได้อย่างแม่นยำและเป็นระบบ\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">2. ข้อมูลสำคัญ 5 รายการที่เครื่องต้อง Mark ลงบนชิ้นงาน</h3>\r\n  <p>\r\n    ระบบถูกออกแบบให้สามารถสร้างและบันทึกข้อมูลลงบนชิ้นงานโลหะได้ครบทั้ง 5 รายการ ได้แก่\r\n  </p>\r\n  <ul>\r\n    <li><strong>1. Model:</strong> รุ่นของชิ้นงานที่ผลิต</li>\r\n    <li><strong>2. Production Date:</strong> วัน / เดือน / ปี ที่ผลิต</li>\r\n    <li><strong>3. Serial Number:</strong> หมายเลขประจำรุ่นของชิ้นงาน</li>\r\n    <li><strong>4. Production Sequence:</strong> ลำดับชิ้นงานที่ผลิต</li>\r\n    <li><strong>5. Shift Work:</strong> ช่วงเวลาการทำงานของแต่ละกะ โดยบันทึกข้อมูลอย่างต่อเนื่อง</li>\r\n  </ul>\r\n\r\n  <h3 class=\"mt-4 mb-3\">3. ระบบตรวจสอบความถูกต้องด้วยกล้อง (Vision Inspection)</h3>\r\n  <p>\r\n    หลังจากเครื่องทำการ Mark ข้อมูลลงบนชิ้นงานเรียบร้อยแล้ว กระบวนการยังไม่จบเพียงเท่านั้น ลูกค้ายังต้องการให้มี<strong>ระบบกล้องสำหรับตรวจสอบ Dot Matrix (Vision Inspection)</strong> เพื่อยืนยันว่าข้อมูลที่ Mark ลงไปบนชิ้นงานมีความถูกต้อง ชัดเจน และสามารถอ่านได้ตามเงื่อนไขที่กำหนด ก่อนปล่อยชิ้นงานเข้าสู่ขั้นตอนถัดไป\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">4. การจัดเก็บข้อมูลเพื่อต่อยอดระบบ Traceability (Data Logging)</h3>\r\n  <p>\r\n    อีกหนึ่งโจทย์สำคัญของโปรเจกต์นี้คือ <strong>Data Logging</strong> โดยทีมวิศวกรต้องออกแบบระบบให้รองรับการจัดเก็บข้อมูลการผลิตในอนาคต เพื่อให้โรงงานสามารถนำข้อมูลไปต่อยอดเป็นระบบ <strong>Product Traceability</strong> และใช้ตรวจสอบประวัติการผลิตย้อนหลังได้อย่างสมบูรณ์\r\n  </p>\r\n  <p>\r\n    ดังนั้น งานนี้จึงไม่ได้เป็นเพียงการสร้างเครื่อง Marking แต่เป็นการออกแบบโซลูชันที่เชื่อมโยงตั้งแต่การระบุข้อมูล การตรวจสอบคุณภาพอัตโนมัติ ไปจนถึงโครงสร้างการจัดเก็บข้อมูลการผลิตในระยะยาว รอติดตามแนวทางการออกแบบเครื่อง BODY MARKING MACHINE ของทีม DRD ได้ใน EP. ถัดไปครับ\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">5. บริการด้านระบบอัตโนมัติและงานวิศวกรรมของ DRD</h3>\r\n  <ul>\r\n    <li>บริการออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ</li>\r\n    <li>บริการออกแบบระบบคอนโทรล ตู้คอนโทรล และงาน Wiring</li>\r\n    <li>บริการประกอบเครื่องจักรตามแบบ</li>\r\n    <li>บริการออกแบบและผลิตตู้ระบบ SCADA และ IoT</li>\r\n    <li>บริการออกแบบและผลิตตู้คอนโทรล PLC, Servo, Inverter</li>\r\n    <li>บริการติดตั้งระบบไฟฟ้าเครื่องจักรและตู้ไฟเครื่องจักร</li>\r\n  </ul>\r\n\r\n  <hr class=\"my-4\">\r\n\r\n  <p>\r\n    <strong>สนใจปรึกษาการออกแบบเครื่องจักรอัตโนมัติ หรือระบบ Marking &amp; Vision Inspection:</strong><br>\r\n    บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)<br>\r\n    โทร. 02-103-4404 หรือ 082-554-1269 (คุณอภิชัย)<br>\r\n    Line: @duckriders<br>\r\n    E-mail: <a href=\"mailto:center@duckriders.co.th\">center@duckriders.co.th</a><br>\r\n    Website: <a href=\"https://www.duckriders.co.th\" target=\"_blank\" rel=\"noopener noreferrer\">www.duckriders.co.th</a><br>\r\n    Facebook: <a href=\"https://www.facebook.com/DuckRiders\" target=\"_blank\" rel=\"noopener noreferrer\">facebook.com/DuckRiders</a> |\r\n    <a href=\"https://www.facebook.com/PLCTrainingKit\" target=\"_blank\" rel=\"noopener noreferrer\">facebook.com/PLCTrainingKit</a>\r\n  </p>\r\n  <p class=\"text-muted\">\r\n    <em>อ้างอิงเนื้อหาจาก: <a href=\"https://web.facebook.com/share/p/1ZLpQ7XeFf/\" target=\"_blank\" rel=\"noopener noreferrer\">โพสต์ BODY MARKING MACHINE &ndash; EP.1 บนเพจ Automation Machine (DuckRiders)</a></em>\r\n  </p>\r\n</div>', 1, '2026-11-25 01:00:00', '2026-11-25 01:00:00', 'body_marking_machine_ep1.jpg'),
(11, 'ออกแบบชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series รองรับทั้ง Basic, Advanced Analog I/O และ Sink/Source', 'เจาะลึกผลงานการออกแบบและจัดทำชุดฝึกเขียนโปรแกรม PLC รุ่น MELSEC iQ-R Series สำหรับฝ่าย Training ของ MITSUBISHI FA โดยทีมวิศวกร DRD รองรับการฝึกตั้งแต่ระดับ Basic PLC ภาษา Ladder ไปจนถึง Advanced PLC ด้าน Analog Input/Output พร้อมวงจร Digital I/O แบบ Sink & Source', '<div class=\"blog-knowledge-article\">\r\n  <p>\r\n    ในการพัฒนาทักษะบุคลากรด้านระบบอัตโนมัติอุตสาหกรรม ชุดฝึกปฏิบัติการ (<strong>PLC Training Kit</strong>) ที่มีโครงสร้างใกล้เคียงหน้างานจริงถือเป็นเครื่องมือสำคัญที่ช่วยให้ผู้เรียนเข้าใจทั้งการเขียนโปรแกรมและการต่อวงจรควบคุมได้อย่างแม่นยำ บทความนี้ขอนำเสนออีกหนึ่งผลงานจากทีมวิศวกร <strong>บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)</strong> ที่ได้รับความไว้วางใจจากลูกค้า <strong>MITSUBISHI FA ฝ่าย Training</strong> ในการออกแบบและจัดทำชุดฝึกเขียนโปรแกรม <strong>PLC รุ่น MELSEC iQ-R Series</strong> ซึ่งเป็นหนึ่งในแพลตฟอร์ม PLC ที่ได้รับความนิยมในอุตสาหกรรมไทย\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">1. โจทย์ความต้องการจากลูกค้า (MITSUBISHI FA Training)</h3>\r\n  <p>\r\n    ลูกค้าต้องการให้ทีม DRD ออกแบบและจัดทำชุดฝึกสำหรับใช้ในการอบรมเขียนโปรแกรม <strong>PLC รุ่น iQ-R Series</strong> โดยต้องรองรับการเรียนรู้และฝึกปฏิบัติจริงแบ่งออกเป็น 2 ระดับหลัก เพื่อให้ผู้เข้าอบรมสามารถต่อยอดจากพื้นฐานไปสู่การประยุกต์ใช้งานในโรงงานอุตสาหกรรมได้ครบถ้วน\r\n  </p>\r\n\r\n  <h3 class=\"mt-4 mb-3\">2. โครงสร้างหลักสูตรการฝึก 2 ระดับ (Basic &amp; Advanced PLC)</h3>\r\n  <ul>\r\n    <li>\r\n      <strong>BASIC PLC:</strong> ออกแบบมาสำหรับผู้เริ่มต้นเรียนรู้พื้นฐานการเขียนโปรแกรม PLC ด้วย<strong>ภาษา Ladder</strong> การทำความเข้าใจโครงสร้างอินพุต/เอาต์พุต และการควบคุมลอจิกพื้นฐาน\r\n    </li>\r\n    <li>\r\n      <strong>ADVANCED PLC:</strong> ออกแบบมาสำหรับผู้เรียนที่ต้องการฝึกเขียนโปรแกรมและประยุกต์ใช้งานฟังก์ชัน PLC ขั้นสูง โดยเฉพาะการจัดการ<strong>สัญญาณ Analog Input / Output</strong> เพื่อฝึกเขียนโปรแกรมรับและส่งสัญญาณอนาล็อก นำไปประยุกต์ใช้กับอุปกรณ์และกระบวนการจริงในโรงงานอุตสาหกรรม\r\n    </li>\r\n  </ul>\r\n\r\n  <h3 class=\"mt-4 mb-3\">3. จุดเด่นของชุดฝึก: Digital I/O, Analog I/O และ Sink &amp; Source</h3>\r\n  <p>\r\n    ชุดฝึกเขียนโปรแกรม PLC รุ่น iQ-R Series ชุดนี้ไม่ได้จำกัดอยู่แค่การฝึกใช้งาน <strong>Digital Input / Output</strong> ทั่วไปเท่านั้น แต่ยังถูกออกแบบให้รองรับการฝึกใช้งานที่ครอบคลุมยิ่งขึ้น ได้แก่\r\n  </p>\r\n  <ul>\r\n    <li>\r\n      <strong>รองรับการฝึกใช้งานแบบ Sink &amp; Source:</strong> ตัวชุดฝึกรองรับการเชื่อมต่อโมดูล Input / Output ทั้งรูปแบบ <strong>Sink</strong> และ <strong>Source</strong> (มีสวิตช์เลือก Input Sink/Source บนแผงควบคุม) เพื่อให้ผู้เรียนเข้าใจความแตกต่างของการเดินสาย การเชื่อมต่อเซ็นเซอร์ และสามารถประยุกต์ใช้งานวงจรควบคุมได้อย่างหลากหลาย\r\n    </li>\r\n    <li>\r\n      <strong>ชุดจำลองสัญญาณ Analog I/O ในตัว:</strong> แผงควบคุมมาพร้อมภาค <strong>Analog Input</strong> (จอแสดงผลตัวเลข 3 หลัก พร้อมปุ่มปรับค่า 0&ndash;10 V) และ <strong>Analog Output</strong> (จอแสดงผลตัวเลข 3 หลัก พร้อมขั้วต่อ GND / SIGNAL) ช่วยให้การทดสอบโปรแกรม Analog เป็นไปอย่างสะดวกและเห็นผลลัพธ์ชัดเจน\r\n    </li>\r\n    <li>\r\n      <strong>ออกแบบในรูปแบบกระเป๋าพกพามาตรฐาน:</strong> ติดตั้งชุด PLC iQ-R บน Baseplate ร่วมกับแผงควบคุม ไฟแสดงสถานะ (Y77&ndash;Y70) ขั้วต่อไฟเลี้ยง 0V/24V และสวิตช์เปิด-ปิดภายในเคสอะลูมิเนียมที่แข็งแรง พร้อมใช้งานสำหรับการจัดอบรมนอกสถานที่หรือในห้องปฏิบัติการ\r\n    </li>\r\n  </ul>\r\n\r\n  <h3 class=\"mt-4 mb-3\">4. บริการด้านระบบอัตโนมัติและชุดฝึกของ DRD</h3>\r\n  <ul>\r\n    <li>บริการออกแบบและสร้างเครื่องจักรอัตโนมัติให้โรงงานอุตสาหกรรมต่างๆ</li>\r\n    <li>บริการออกแบบระบบคอนโทรล ตู้คอนโทรล และงาน Wiring</li>\r\n    <li>บริการประกอบเครื่องจักรตามแบบ</li>\r\n    <li>บริการออกแบบและผลิตตู้ระบบ SCADA และ IoT</li>\r\n    <li>บริการออกแบบและผลิตตู้คอนโทรล PLC, Servo, Inverter</li>\r\n    <li>บริการติดตั้งระบบไฟฟ้าเครื่องจักรและตู้ไฟเครื่องจักร</li>\r\n  </ul>\r\n\r\n  <hr class=\"my-4\">\r\n\r\n  <p>\r\n    <strong>สนใจสั่งทำชุดฝึก PLC Training Kit หรือปรึกษาการออกแบบเครื่องจักรอัตโนมัติและตู้คอนโทรล:</strong><br>\r\n    บริษัท ดั๊ค ไรเดอร์ส ดีเวลอปเมนท์ จำกัด (DRD)<br>\r\n    โทร. 02-103-4404 หรือ 082-554-1269 (คุณอภิชัย)<br>\r\n    Line: @duckriders<br>\r\n    E-mail: <a href=\"mailto:center@duckriders.co.th\">center@duckriders.co.th</a><br>\r\n    Website: <a href=\"https://www.duckriders.co.th\" target=\"_blank\" rel=\"noopener noreferrer\">www.duckriders.co.th</a><br>\r\n    Facebook: <a href=\"https://www.facebook.com/DuckRiders\" target=\"_blank\" rel=\"noopener noreferrer\">facebook.com/DuckRiders</a> |\r\n    <a href=\"https://www.facebook.com/PLCTrainingKit\" target=\"_blank\" rel=\"noopener noreferrer\">facebook.com/PLCTrainingKit</a>\r\n  </p>\r\n  <p class=\"text-muted\">\r\n    <em>อ้างอิงเนื้อหาจาก: <a href=\"https://web.facebook.com/share/p/1Kko7p3pWM/\" target=\"_blank\" rel=\"noopener noreferrer\">โพสต์ชุดฝึกเขียนโปรแกรม PLC รุ่น iQ-R Series (MITSUBISHI FA Training) บนเพจ Automation Machine (DuckRiders)</a></em>\r\n  </p>\r\n</div>', 1, '2026-11-19 01:00:00', '2026-11-19 01:00:00', 'plc_iq_r_training_kit.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contacts`
--

INSERT INTO `contacts` (`id`, `name`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'duckrider', 'duckrider@duckrider.co.th', '031111111', NULL, '2023-09-18 09:01:58'),
(3, 'machine', 'mymatch@duckrider.co.th', '0858025147', '2023-09-18 09:10:40', '2023-09-18 09:10:40');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `inventory_stocks`
--

CREATE TABLE `inventory_stocks` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sku` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `item_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_qty` int(11) NOT NULL DEFAULT 0,
  `min_qty` int(11) NOT NULL DEFAULT 10,
  `unit` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ชิ้น',
  `location` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'คลังหลัก A1',
  `last_restocked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `inventory_stocks`
--

INSERT INTO `inventory_stocks` (`id`, `product_id`, `sku`, `item_name`, `category_name`, `current_qty`, `min_qty`, `unit`, `location`, `last_restocked_at`, `created_at`, `updated_at`) VALUES
(1, 3, 'DR-0003', 'High Power Igniter', 'S7200A200-GHR', 1, 10, 'ชิ้น', 'คลังหลัก A1', '2026-11-30 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(2, 4, 'DR-0004', 'Ultra-Compact digital Radiation Temperature Sensor', 'FTH50K', 1, 10, 'ชิ้น', 'คลังอะไหล่ B2', '2026-11-29 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(3, 5, 'DR-0005', 'CRIMPFOX', 'CRIMPFOX-6', 1, 10, 'ชิ้น', 'โซนเครื่องจักร C1', '2026-11-28 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(4, 6, 'DR-0006', 'TMVB-0.5', 'TMVB-0.5', 1, 10, 'ชิ้น', 'คลังพร้อมส่ง D1', '2026-11-27 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(5, 7, 'DR-0007', 'Arduino WiFi R3 ATmega2560', 'ATmega2560 R3', 1, 10, 'ชิ้น', 'คลังหลัก A1', '2026-11-26 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(6, 8, 'DR-0008', 'Close End Connector', 'Close End Connector', 100, 10, 'ชิ้น', 'คลังอะไหล่ B2', '2026-11-25 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(7, 9, 'DR-0009', 'Un-Insulated Blade Terminal', 'Un-Insulated Blade Terminal', 100, 10, 'ชิ้น', 'โซนเครื่องจักร C1', '2026-11-24 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(8, 11, 'DR-0011', 'Handle for breakers', 'F1SV', 1, 10, 'ชิ้น', 'คลังพร้อมส่ง D1', '2026-11-23 08:36:10', '2026-12-01 08:36:10', '2026-12-01 08:36:10');

-- --------------------------------------------------------

--
-- Table structure for table `link_program`
--

CREATE TABLE `link_program` (
  `id` int(11) NOT NULL,
  `program_name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `link` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `level` tinyint(4) NOT NULL COMMENT '1-3',
  `status` tinyint(4) NOT NULL COMMENT '0=ระงับ,1=ปกติ',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `link_program`
--

INSERT INTO `link_program` (`id`, `program_name`, `link`, `level`, `status`, `created_at`, `updated_at`) VALUES
(1, 'test', 'http://duckriders.co.th/', 3, 1, '2024-03-23 06:17:35', '2024-03-23 06:17:35'),
(2, 'test', 'http://duckriders.co.th/', 3, 1, '2024-04-29 07:22:18', '2024-04-29 07:22:18');

-- --------------------------------------------------------

--
-- Table structure for table `machine_schedules`
--

CREATE TABLE `machine_schedules` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solution_id` bigint(20) UNSIGNED DEFAULT NULL,
  `machine_code` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `machine_name` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `task_title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `task_type` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'production',
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'scheduled',
  `operator_name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scheduled_start` datetime DEFAULT NULL,
  `scheduled_end` datetime DEFAULT NULL,
  `utilization_pct` int(11) NOT NULL DEFAULT 80,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `machine_schedules`
--

INSERT INTO `machine_schedules` (`id`, `solution_id`, `machine_code`, `machine_name`, `task_title`, `task_type`, `status`, `operator_name`, `scheduled_start`, `scheduled_end`, `utilization_pct`, `notes`, `created_at`, `updated_at`) VALUES
(1, 2, 'MC-01', 'MINI MODULE SYSTEM TRAINING KIT', 'กลึงหน้าแปลนสแตนเลส Batch #12', 'production', 'running', 'สมชาย', '2026-12-01 13:36:10', '2026-12-01 19:36:10', 92, NULL, '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(2, 3, 'MC-02', 'SMART MODULE SYSTEM TRAINING KIT', 'เชื่อมโครงฐานเครื่องเติมอากาศ', 'production', 'scheduled', 'นพดล', '2026-12-01 19:36:10', '2026-12-02 00:36:10', 78, NULL, '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(3, 4, 'MC-03', 'ROBOT/COBOT STAND', 'ทดสอบแรงดันและอัตราไหลลม', 'calibration', 'running', 'กิตติ', '2026-12-01 15:36:10', '2026-12-01 19:36:10', 85, NULL, '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(4, 5, 'MC-04', 'AUTO BRAZING 3 WAY', 'ตรวจเช็คระบบไฮดรอลิกประจำเดือน', 'maintenance', 'maintenance', 'ทีมช่าง PM', '2026-12-02 15:36:10', '2026-12-02 19:36:10', 0, NULL, '2026-12-01 08:36:11', '2026-12-01 08:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(4, '2014_10_12_000000_create_users_table', 1),
(5, '2019_08_19_000000_create_failed_jobs_table', 1),
(6, '2023_09_18_150646_create_contacts_table', 1);

-- --------------------------------------------------------

--
-- Table structure for table `payment_order`
--

CREATE TABLE `payment_order` (
  `id` int(11) NOT NULL,
  `purchase_order_id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp() COMMENT 'payment date'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `product`
--

CREATE TABLE `product` (
  `id` int(11) NOT NULL,
  `product_type_id` tinyint(4) NOT NULL,
  `product_category_id` tinyint(4) NOT NULL,
  `product_brand_id` tinyint(4) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `amount_units` int(11) NOT NULL,
  `model_name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `original_price` float NOT NULL,
  `sale_price` float NOT NULL,
  `about` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `product`
--

INSERT INTO `product` (`id`, `product_type_id`, `product_category_id`, `product_brand_id`, `name`, `amount_units`, `model_name`, `original_price`, `sale_price`, `about`, `description`, `status`, `created_at`, `updated_at`) VALUES
(3, 11, 80, 32, 'High Power Igniter', 1, 'S7200A200-GHR', 4000, 3500, 'เครื่องมือและอุปกรณ์ในโรงงาน', 'High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้\r\n\r\nspecification : https://drive.google.com/drive/folders/19xYGRziKAn4-AEHUuFzZiPtXfkKpuXJP?usp=sharing', 1, '2024-04-29 07:25:03', '2024-04-29 07:25:03'),
(4, 11, 30, 8, 'Ultra-Compact digital Radiation Temperature Sensor', 1, 'FTH50K', 30000, 29000, 'เซนเซอร์วัดอุณหภูมิ อินฟราเรดดิจิตอล', 'เซนเซอร์วัดอุณหภูมิอินฟราเรดดิจิตอล FT ซีรี่ส์ ช่วงอุณหภูมิที่สามารถวัดได้\r\n0 ถึง 1350°C เวลาตอบสนองเร็วถึง 15 ms เลเซอร์พอยน์เตอร์ 2 ตัว\r\n\r\nhttps://drive.google.com/drive/folders/1DD4XQ1qwDL3Em0RxTir2KLg8AkgAAkdj?usp=sharing', 1, '2024-01-29 11:44:11', '2024-01-29 11:44:11'),
(5, 16, 84, 15, 'CRIMPFOX', 1, 'CRIMPFOX-6', 28000, 27000, 'คีมย้ำหัวสายไฟ ข้อต่อเฟอร์รูล', 'คีมย้ำหัวสายไฟมาตรฐานนี้สามารถใช้กับ Phoeni× หน้าสัมผัสเฟอร์รูล เพื่อรับประกันการทำงานที่เชื่อถือได้ คีมย้ำหัวสายไฟข้อต่อเฟอร์รูล สายแลนมาตราฐาน Crimpable: 0.25 ถึง 6 mm2, AWG ที่ crimpable: 24 ถึง 10 รูปทรง หางปลา: รูปสี่เหลี่ยมคางหมู', 1, '2024-03-23 06:22:44', '2024-03-23 06:22:44'),
(6, 16, 86, 52, 'TMVB-0.5', 1, 'TMVB-0.5', 750, 600, 'ปลอกหุ้มฉนวน', 'หางปลา ประเภท B พร้อม เรซิ่น ถูกเสียบเข้ากับเทอร์มินอล หมวกฉนวน/วงแหวนนอก ไม่จำเป็นต้องใช้คุณสมบัติการนำตัวป้องกันฉนวนสำหรับปอกหุ้มชนิด B มารวม ใช้สำหรับหุ้มและการเชื่อมต่อสายไฟที่ต่อจากปลายสองข้างของปลอกฉนวนปลอกหุ้มฉนวนที่รวมกับตัวป้องกันฉนวนปลอกหุ้มสายรัด\r\nการประยุกต์ใช้งานเหมาะสมกับใช้รวมสายไฟ (ประเภท B )', 1, '2024-01-29 13:06:45', '2024-01-29 13:06:45'),
(7, 13, 53, 51, 'Arduino WiFi R3 ATmega2560', 1, 'ATmega2560 R3', 750, 720, 'WiFi R3 ATmega2560', 'Mega +WiFi R3 ATmega2560+ESP8266 for Arduino (32Mb memory) mega wifi USB-TTL CH340G. Compatible for Mega NodeMCU WeMos ESP8266 (Arduino-Compatible)', 1, '2024-01-29 12:51:20', '2024-01-29 12:51:20'),
(8, 16, 86, 53, 'Close End Connector', 100, 'Close End Connector', 200, 199, 'Close End Connector', 'Close End Connector\r\nTin-Plated Copper with Polyamide 6.6 Insulation\r\nทองแดงชุบดีบุก หุ้มโพลิเมอร์ 6.6', 1, '2024-01-29 13:15:42', '2024-01-29 13:15:42'),
(9, 16, 86, 53, 'Un-Insulated Blade Terminal', 100, 'Un-Insulated Blade Terminal', 400, 399, 'Un-Insulated Blade Terminal', 'Un-Insulated Blade Terminal\r\nทองแดงชุบดีบุก\r\nTin-Plated Copper', 1, '2024-01-29 13:17:34', '2024-01-29 13:17:34'),
(11, 16, 72, 5, 'Handle for breakers', 1, 'F1SV', 2280, 2275, 'OPERATION HANDLE BREAKERS', 'Operation Handle for breakers', 1, '2024-01-29 08:34:35', '2024-01-29 08:34:35'),
(12, 16, 72, 5, 'TERMINAL COVER', 1, 'BTC‐1SV3', 635, 630, 'Rear terminal cover', 'Small terminal cover for no-fuse breaker and motor circuit breaker.', 1, '2024-01-29 08:50:58', '2024-01-29 08:50:58'),
(13, 16, 72, 5, 'Earth Leakage Circuit Breaker NV125‐CV 3P 75A 30MA', 1, 'NV125‐CV 3P 75A 30MA', 5330, 5325, 'EARTH LEAKAGE CIRCUIT BREAKER', 'Mitsubishi low-voltage circuit breaker contributing to the future creation of electrical equipment.\r\nMitsubishi no-fuse breakers and earth leakage breakers that meet the needs of the market for over half a century.\r\nIncluding WS-V series equipped with the latest breaker technology. Various product ranges are available to meet the needs of the distribution board and machinery market.', 1, '2024-01-29 09:01:45', '2024-01-29 09:01:45'),
(14, 16, 72, 5, 'S‐T10 200‐240VAC CONTACTOR', 1, 'S-T10 AC200V-240V', 410, 405, 'S-T10 200V-MITSUBISHI-Magnetic Contactors  Unelectric-Coil  200-240VAC (50/60Hz)', 'Mitsubishi electromagnetic switch.\r\n[Features]\r\n· Global support.\r\n· Twin contacts used for auxiliary contact.\r\n· Terminal cover is standard equipment.\r\n· Great satisfaction, condensed into a small unit.\r\n[Applications]\r\n· Convenient for motor start/stop and motor burnout protection.', 1, '2024-01-29 09:30:50', '2024-01-29 09:30:50'),
(15, 16, 72, 5, 'S‐T12 220VAC CONTACTOR', 1, 'S-T12 AC200V-240V', 560, 555, 'Magnetic Contactors S-T Series (S-T12 AC200V)', 'Mitsubishi electromagnetic switch.\r\n[Features]\r\n· Global support.\r\n· Twin contacts used for auxiliary contact.\r\n· Terminal cover is standard equipment.\r\n· Great satisfaction, condensed into a small unit.\r\n[Applications]\r\n· Convenient for motor start/stop and motor burnout protection.', 1, '2024-01-29 09:29:09', '2024-01-29 09:29:09'),
(16, 13, 71, 5, 'Inverter FREQROL-E700 Series (FR-E720S-0.2K)', 1, 'FR-E720S-0.2K', 5790, 5785, 'Inverter FREQROL-E700 Series (FR-E720S-0.2K)', 'Inverter with the highest level of driving performance among the small size models.\r\n[Features]\r\n· Enhanced controllability with the M dial and increased expandability\r\n· Compact body to save space.\r\n· Equipped with advanced magnetic flux vector control, capable of starting high-precision general-purpose industrial machinery.\r\n[Applications]\r\n· Can be used for frequency control of motors.', 1, '2024-01-29 09:36:06', '2024-01-29 09:36:06'),
(17, 13, 71, 5, 'Inverter FREQROL-E700 Series (FR-E740-0.4K)', 1, 'FR-E740-0.4K', 13660, 13650, 'Inverter FREQROL-E700 Series (FR-E740-0.4K)', 'Inverter with the highest level of driving performance among the small size models.\r\n[Features]\r\n· Enhanced controllability with the M dial and increased expandability\r\n· Compact body to save space.\r\n· Equipped with advanced magnetic flux vector control, capable of starting high-precision general-purpose industrial machinery.\r\n[Applications]\r\n· Can be used for frequency control of motors.', 1, '2024-01-29 09:42:43', '2024-01-29 09:42:43'),
(18, 16, 85, 47, 'NOISE FILTER RTEN‐5006', 1, 'RTEN‐5006', 4050, 4045, 'RTEN‐5006 NOISE FILTER TDK', 'Multipurpose three-phase noise filter with a wide range of current variations.\r\n[Features]\r\n·A wide range lineup from 6 to 300 A.\r\n·L1 stage with a compact, lightweight and low-profile design. Low-profile shape for limited height.\r\n·The application of SEMS screws improves wiring workability.\r\n·A terminal block cover is equipped for safety.\r\n·There is an option for DIN rail mounting.\r\n[Applications]\r\n·Ideal for data communication, medical equipment, measuring instrument, factory automation equipment, semiconductors, railway-related equipment, LED-related equipment, and energy-related equipment.', 1, '2024-01-29 10:03:46', '2024-01-29 10:03:46'),
(19, 16, 57, 48, 'TOWER LIGHT( LR6‐302PJBW‐RYG)', 1, 'LR6‐302PJBW‐RYG', 4170, 4160, 'Patlite LR6 Series Colored Buzzer Signal Tower, 3 Lights, 24 V dc, Pole Mount', 'Our next generation signal tower line featuring cutting-edge technology, modular segments for field configuration, and a wide-array of options to fit the most challenging applications.\r\n\r\nRe-designed lens and improved module construction delivering bright, even light for visibility from further distances\r\nCompletely enclosed sound module, maintaining substantial water and dust protection while producing loud, omni-directional sound\r\nModular “Twist and Lock” system to easily customize and reconfigure LED and sound modules\r\nA sleek, smooth form factor and an enhanced body construction for performance in harsh environments', 1, '2024-01-29 10:09:27', '2024-01-29 10:09:27'),
(20, 16, 60, 11, 'Switching Power Supply S8VK-G (S8VK-G24024)', 1, 'S8VK-G24024', 7680, 7670, 'Switching Power Supply S8VK-G (S8VK-G24024)', 'Can be used in a wide range of ambient temperatures from -40 to 70°C\r\nSlim design supports minimization of equipment/facility size\r\n\r\n[Features]\r\n· Slim\r\nThe compact body allows facility design to be done freely\r\n· Tough\r\nCan withstand even harsh environments with its tough design\r\n· Global\r\nDesign standards that can be used with confidence around the world\r\n· Wide Variation\r\nAmple line up to meet diverse needs', 1, '2024-01-30 02:12:44', '2024-01-30 02:12:44'),
(21, 16, 61, 11, 'RELAY  MY4N‐GS DC24', 1, 'MY4N‐GS DC24', 210, 207, 'MY4N‐GS DC24 RELAY', 'General Purpose Relay, Coil Voltage 24VDC, 4PDT, Load Voltage 250VAC, Load Current 3AAC', 1, '2024-01-30 02:22:51', '2024-01-30 02:22:51'),
(22, 16, 61, 11, 'Push-In Plus Terminal Block Socket (PYFZ-14-E)', 1, 'PYFZ-14-E', 86, 85, 'Push-In Plus Terminal Block Socket (PYFZ-14-E)', 'A Value Design for Panel product that increases the value of your control panels.\r\nA Push-In Plus terminal block type that reduces labor has been added to the series of sockets for the MY Relay and G2R-S Relay.', 1, '2024-01-30 02:33:41', '2024-01-30 02:33:41'),
(23, 11, 31, 11, 'Standard Type Proximity Sensor (E2E-X7D1-N 2M)', 1, 'E2E-X7D1-N 2M', 2770, 2765, 'Standard Type Proximity Sensor (E2E-X7D1-N 2M)', 'If you are looking for a proximity sensor, the E2E should be your first step.\r\n[Features]\r\n· The standard for detecting the presence of magnetic metals.\r\n· Wide variety of types available.\r\nSelect the most appropriate model for the given conditions.\r\n· For dealing with mutual interference, different frequency type also available.\r\n· Displays excellent environmental resistance.\r\nThe standard cable is made of oil-resistant PVC.\r\nThe sensing surface is made of a material that is strong against machining oil.\r\n· A cord protector to prevent wire breakage is used as standard.', 1, '2024-01-30 02:40:29', '2024-01-30 02:40:29'),
(24, 11, 31, 11, 'Standard Type Proximity Sensor (E2E-X1R5E2 2M)', 1, 'E2E-X1R5E2 2M', 2360, 2355, 'Standard Type Proximity Sensor (E2E-X1R5E2 2M)', 'If you are looking for a proximity sensor, the E2E should be your first step.\r\n[Features]\r\n· The standard for detecting the presence of magnetic metals.\r\n· Wide variety of types available.\r\nSelect the most appropriate model for the given conditions.\r\n· For dealing with mutual interference, different frequency type also available.\r\n· Displays excellent environmental resistance.\r\nThe standard cable is made of oil-resistant PVC.\r\nThe sensing surface is made of a material that is strong against machining oil.\r\n· A cord protector to prevent wire breakage is used as standard.', 1, '2024-01-30 03:09:46', '2024-01-30 03:09:46'),
(25, 11, 31, 11, 'Standard Type Proximity Sensor (E2E‐X1R5E1 2M)', 1, 'E2E‐X1R5E1 2M', 2360, 2355, 'Standard Type Proximity Sensor (E2E‐X1R5E1 2M)', 'f you are looking for a proximity sensor, the E2E should be your first step.\r\n[Features]\r\n· The standard for detecting the presence of magnetic metals.\r\n· Wide variety of types available.\r\nSelect the most appropriate model for the given conditions.\r\n· For dealing with mutual interference, different frequency type also available.\r\n· Displays excellent environmental resistance.\r\nThe standard cable is made of oil-resistant PVC.\r\nThe sensing surface is made of a material that is strong against machining oil.\r\n· A cord protector to prevent wire breakage is used as standard.', 1, '2024-01-30 03:11:56', '2024-01-30 03:11:56'),
(26, 11, 30, 11, 'Smart Fiber Amplifier  (E3X-HD11 2M)', 1, 'E3X-HD11 2M', 5920, 5915, 'Smart Fiber Amplifier [E3X-HD] (E3X-HD11 2M)', 'Easy and optimum settings for all.\r\nSmart fiber amplifier with long-term stable detection.\r\n[Features]\r\n· Equipped with \"smart tuning\" that automatically configures the optimal settings with a single button.\r\n· The high usability design enables anyone to easily configure the settings.\r\n· Detects dirt, vibration and LED deterioration, and automatically corrects received light and projected light.\r\n· Stable detection of low reflection specimens and large size specimens with the top level consuming power (with GIGARAY II).', 1, '2024-01-30 03:18:47', '2024-01-30 03:18:47'),
(27, 11, 30, 11, 'Fiber Optic Unit  (E32-D21 2M)', 1, 'E3X-HD11 2M', 2350, 2340, 'Fiber Optic Unit [E32] (E32-D21 2M)', 'Fiber optic units for use in a variety of applications.\r\n[Features]\r\n· Standard types with a wide variety of shapes for use in different types of installation space.\r\n· Types with environmental-resistance that can be used in a range of different environments.\r\n· Types with improved detection performance that use optical technologies to reinforce the reliability of detections.', 1, '2024-01-30 03:27:56', '2024-01-30 03:27:56'),
(28, 11, 30, 11, 'Photoelectric Sensor With Built-in Small Amplifier  (E3Z-L61 2M)', 1, 'E3Z-L61 2M', 6215, 6210, 'Photoelectric Sensor With Built-in Small Amplifier [E3Z] (E3Z-L61 2M)', 'The standard for photoelectric sensors. Produced in volumes of 1 million units per year.\r\n[Features]\r\n· Long-distances: Thru-beam type / 30 m; Retroreflective type / 4 m; Diffuse reflection type / 1 m.\r\n· Easy to adjust the optical axis: Deviation between the optical axis and machine axis is within ±2.5°.\r\n· High stability: Proprietary algorithm that prevents ambient light from affecting performance.', 1, '2024-01-30 03:40:47', '2024-01-30 03:40:47'),
(29, 11, 30, 11, 'Distance-Setting Model Compact Built-in Amplifier Type Photoelectric Sensor (E3Z-LS61 2M)', 1, 'E3Z-LS61 2M', 3880, 3875, 'Distance-Setting Model Compact Built-in Amplifier Type Photoelectric Sensor [E3Z-LS] (E3Z-LS61 2M)', 'Reflective sensor to suppress workpiece color and background.\r\n[Features]\r\n· Reflection of triangulation is not affected by color.\r\n· Easy positioning settings using clear spot even with LEDs (type E3Z-LS□3/LS□8).\r\n· Even minute level detection is possible.', 1, '2024-01-30 03:46:49', '2024-01-30 03:46:49'),
(30, 16, 57, 35, 'YW Series Key Selector Switch (YW1K-2AE11)', 1, 'YW1K-2AE11', 307, 306, 'YW Series Key Selector Switch (YW1K-2AE11)', '• Space-saving, 10mm thick contact blocks. Removable operator.\r\n• Compact and light-weight.\r\n• Metal bezel, unibody pilot lights, and key selector switches available.\r\n• Separate contact block makes installation and removal easy.\r\n• Pilot lights feature a large lens for a wide viewing angle.\r\n• IP65 (panel front) (IEC 60529).', 1, '2024-01-30 04:18:27', '2024-01-30 04:18:27'),
(31, 16, 57, 35, 'PILOT LIGHT (AL6H‐P4JWC )', 1, 'AL6H‐P4JWC', 205, 202, 'AL6H‐P4JWC PILOT LIGHT', 'A6 series pilot light\r\n\r\n[Features]\r\n· An integrated type with a short copper body of 22 mm, Light Duty Type.\r\n· Uses fine mechanism, a unique high-performance contact mechanism that achieves a fine touch and light operation feel.\r\n· Supports a wide range of applications, from the consumer market to factory automation.\r\n· The LED illumination unit contains a current limiting resistor and a diode for protection against reverse connection inside the LED bulb.\r\n· Complete with IP40 and IP65 protective structures. (IEC60529)\r\n· Gold-clad 1c and 2c contacts.\r\n· UL/CSA certified.\r\n· Compliant with EN (European) standards.\r\n· CCC certified.', 1, '2024-01-30 04:32:26', '2024-01-30 04:32:26'),
(32, 16, 57, 35, 'PILOT LIGHT  (AL6H‐P4GC)', 1, 'AL6H‐P4GC', 235, 230, 'AL6H‐P4GC PILOT LIGHT', 'A6 series pilot light\r\n\r\n[Features]\r\n· An integrated type with a short copper body of 22 mm, Light Duty Type.\r\n· Uses fine mechanism, a unique high-performance contact mechanism that achieves a fine touch and light operation feel.\r\n· Supports a wide range of applications, from the consumer market to factory automation.\r\n· The LED illumination unit contains a current limiting resistor and a diode for protection against reverse connection inside the LED bulb.\r\n· Complete with IP40 and IP65 protective structures. (IEC60529)\r\n· Gold-clad 1c and 2c contacts.\r\n· UL/CSA certified.\r\n· Compliant with EN (European) standards.\r\n· CCC certified.', 1, '2024-01-30 04:38:56', '2024-01-30 04:38:56'),
(33, 16, 57, 35, 'PILOT LIGHT AMBER ( AL6H‐P4AC )', 1, 'AL6H‐P4AC', 205, 202, 'AL6H‐P4AC PILOT LIGHT AMBER', 'A6 series pilot light\r\n\r\n[Features]\r\n· An integrated type with a short copper body of 22 mm, Light Duty Type.\r\n· Uses fine mechanism, a unique high-performance contact mechanism that achieves a fine touch and light operation feel.\r\n· Supports a wide range of applications, from the consumer market to factory automation.\r\n· The LED illumination unit contains a current limiting resistor and a diode for protection against reverse connection inside the LED bulb.\r\n· Complete with IP40 and IP65 protective structures. (IEC60529)\r\n· Gold-clad 1c and 2c contacts.\r\n· UL/CSA certified.\r\n· Compliant with EN (European) standards.\r\n· CCC certified.', 1, '2024-01-30 04:43:37', '2024-01-30 04:43:37'),
(34, 16, 51, 55, 'Wire Ducts (WD2560‐8)', 1, 'WD2560‐8', 275, 273, 'Wire Ducts (WD2560‐8)', 'Material: High impact, warp-proof PVC, self-extinguishing, UL approved 94V-0.\r\nColor: Grey | Maximum service temperature: 85C | UL Test up to 50C\r\nThese devices are for routing of wires within devices in factory installations.\r\nFeatures parallel holes on both sidewalls to facilitate cutting in wire application.', 1, '2024-01-30 04:51:43', '2024-01-30 04:51:43'),
(35, 16, 51, 55, 'Wire Ducts (WD‐4060‐8 )', 1, 'WD‐4060‐8', 380, 377, 'Wire Ducts (WD‐4060‐8 )', 'Material: High impact, warp-proof PVC, self-extinguishing, UL approved 94V-0.\r\nColor: Grey | Maximum service temperature: 85C | UL Test up to 50C\r\nThese devices are for routing of wires within devices in factory installations.\r\nFeatures parallel holes on both sidewalls to facilitate cutting in wire application.', 1, '2024-01-30 04:59:00', '2024-01-30 04:59:00'),
(36, 16, 51, 35, 'Terminal Blocks (BNH15MW)', 1, 'BNH15MW', 25, 25, 'BN-W/BNH-W Series  Terminal Blocks', 'A wide range of UL, CSA, and TÜV certified products are available. Self-up and touch down types are also available.\r\n\r\n[Features]\r\n· The main body and end plate use UL certified resin for high flame retardancy (UL94V-O).\r\n· In addition to 35 mm wide DIN rails, it can also be equipped to 30 mm wide C type rails.\r\n· The 9.5 mm wide mark sheet can be used with all models.\r\n· A 17 mm wide slide type mark sheet is also available (for BN10W to BN30W).\r\n· If adjacent to a terminal block with a different current capacity and/or terminal screw, it can be assembled without an end plate (BN10W to BN150W).\r\n· The large capacity series includes screw tightening and stud types.\r\n· Types that mount directly to panels are also available.\r\n· Adding and removing terminals in single pole units is easy to perform (BN10W to BN30W).\r\n· Complies with JISC2811 \"Terminal Block for Industrial Use\" standards.\r\n· Products comply with UL, CSA, and EN standards (TÜV certified) as standard.\r\n· Includes UL, CSA, and TÜV marking (all models with fuse, except common terminal).\r\n· Features certified UL standard field wiring (FW2) functionality', 1, '2024-01-30 05:58:13', '2024-01-30 05:58:13'),
(37, 16, 51, 35, 'Terminal Blocks (BNDH15W)', 1, 'BNDH15W', 78, 77, 'BN-W/BNH-W Series  Terminal Blocks', 'A wide range of UL, CSA, and TÜV certified products are available. Self-up and touch down types are also available.\r\n\r\n[Features]\r\n· The main body and end plate use UL certified resin for high flame retardancy (UL94V-O).\r\n· In addition to 35 mm wide DIN rails, it can also be equipped to 30 mm wide C type rails.\r\n· The 9.5 mm wide mark sheet can be used with all models.\r\n· A 17 mm wide slide type mark sheet is also available (for BN10W to BN30W).\r\n· If adjacent to a terminal block with a different current capacity and/or terminal screw, it can be assembled without an end plate (BN10W to BN150W).\r\n· The large capacity series includes screw tightening and stud types.\r\n· Types that mount directly to panels are also available.\r\n· Adding and removing terminals in single pole units is easy to perform (BN10W to BN30W).\r\n· Complies with JISC2811 \"Terminal Block for Industrial Use\" standards.\r\n· Products comply with UL, CSA, and EN standards (TÜV certified) as standard.\r\n· Includes UL, CSA, and TÜV marking (all models with fuse, except common terminal).\r\n· Features certified UL standard field wiring (FW2) functionality.', 1, '2024-01-30 06:07:26', '2024-01-30 06:07:26'),
(38, 16, 51, 35, 'Terminal Blocks (BN50W)', 1, 'BN50W', 40, 39, 'BN-W/BNH-W Series  Terminal Blocks', 'A wide range of UL, CSA, and TÜV certified products are available. Self-up and touch down types are also available.\r\n\r\n[Features]\r\n· The main body and end plate use UL certified resin for high flame retardancy (UL94V-O).\r\n· In addition to 35 mm wide DIN rails, it can also be equipped to 30 mm wide C type rails.\r\n· The 9.5 mm wide mark sheet can be used with all models.\r\n· A 17 mm wide slide type mark sheet is also available (for BN10W to BN30W).\r\n· If adjacent to a terminal block with a different current capacity and/or terminal screw, it can be assembled without an end plate (BN10W to BN150W).\r\n· The large capacity series includes screw tightening and stud types.\r\n· Types that mount directly to panels are also available.\r\n· Adding and removing terminals in single pole units is easy to perform (BN10W to BN30W).\r\n· Complies with JISC2811 \"Terminal Block for Industrial Use\" standards.\r\n· Products comply with UL, CSA, and EN standards (TÜV certified) as standard.\r\n· Includes UL, CSA, and TÜV marking (all models with fuse, except common terminal).\r\n· Features certified UL standard field wiring (FW2) functionality.', 1, '2024-01-30 06:10:25', '2024-01-30 06:10:25'),
(39, 16, 51, 35, 'END PLATE (BNE50W)', 1, 'BNE50W', 20, 19, 'END PLATE (BNE50W)', 'END PLATE', 0, '2024-05-05 17:28:00', '2024-05-05 17:28:00'),
(40, 17, 90, 60, 'FujiMAC 40RⅡ', 10, 'MAC40RII', 0, 0, 'เครื่องเติมอากาศไดอะแฟรมประสิทธิภาพสูง Made in Japan ออกแบบสำหรับการใช้งานต่อเนื่อง ทนทาน เสียงรบกวนต่ำเพียง 32 dB ประหยัดพลังงาน 27W อัตราการไหลลม 40 L/min', '<div class=\"fujimac-specification\"><h3>FujiMAC 40RⅡ</h3><p>เครื่องเติมอากาศไดอะแฟรมคุณภาพสูง นำเข้าจากประเทศญี่ปุ่น (Made in Japan) ออกแบบมาสำหรับการใช้งานต่อเนื่อง ทนทานเป็นพิเศษ เสียงรบกวนต่ำเพียง 32 dB ประหยัดพลังงาน 27W อัตราการไหลลม 40 L/min แรงดัน 12 kPa</p><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">Model</th><td>MAC40RII</td></tr><tr><th style=\"background-color: #f8f9fa;\">Rate Voltage</th><td>230~240V (50Hz)</td></tr><tr><th style=\"background-color: #f8f9fa;\">Air Flow</th><td>40 L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">Normal Pressure</th><td>12 kPa</td></tr><tr><th style=\"background-color: #f8f9fa;\">Outlet Pipe</th><td>13 mm (external dia. 18 mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">Weight</th><td>5.0 kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">Power Consumption</th><td>27 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">Noise Level</th><td>32 dB</td></tr><tr><th style=\"background-color: #f8f9fa;\">Country of Origin</th><td>Made in Japan</td></tr></tbody></table></div>', 1, '2026-10-27 02:36:27', '2026-10-18 16:24:23'),
(41, 17, 91, 60, 'FujiMAC 60RⅡ', 10, 'MAC60RII', 0, 0, 'เครื่องเติมอากาศ MAC60RII Production with high quality materials, Made in JAPAN อัตราลม 60L/min แรงดัน 15 Kpa กำลังไฟฟ้า 35 W ระดับเสียง 35 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 60RⅡ</h3><p>Production with high quality materials , Made in JAPAN</p><ul><li>The system stops working automatically in the event of a short circuit to prevent damage to the machine</li><li>Made from aluminum able to dissipate heat well the temperature of the unit increases by only 30°C, resulting in a long service life</li><li>With advances in engineering design makes it more energy efficient</li><li>Quiet sound while loading at sound level 43db</li><li>Durable in all weather conditions</li><li>Light weight, compact size and easy to use</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>60L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>15 Kpa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อขาออก</th><td>13mm (ภายนอก18mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>5.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>35 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>35 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(42, 17, 92, 60, 'FujiMAC 80RⅡ', 10, 'MAC80RII', 0, 0, 'เครื่องเติมอากาศ MAC80RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 80L/min แรงดัน 15 Kpa กำลังไฟฟ้า 49 W ระดับเสียง 36 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 80RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>80L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>15 Kpa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อขาออก</th><td>13mm (ภายนอก18mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>5.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>49 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>36 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(43, 17, 93, 60, 'FujiMAC 100RⅡ', 10, 'MAC100RII', 0, 0, 'เครื่องเติมอากาศ MAC100RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 100L/min แรงดัน 18 Kpa กำลังไฟฟ้า 68 W ระดับเสียง 39 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 100RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>100L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>18 Kpa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อขาออก</th><td>13mm (ภายนอก18mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>5.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>68 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>39 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(44, 17, 94, 60, 'FujiMAC 120RⅡ', 10, 'MAC120RII', 0, 0, 'เครื่องเติมอากาศ MAC120RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 120L/min แรงดัน 18 Kpa กำลังไฟฟ้า 86 W ระดับเสียง 39 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 120RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 Volt</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>120L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>18 Kpa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อขาออก</th><td>20mm (ภายนอก26mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>86 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>39 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(45, 17, 95, 60, 'FujiMAC 150RⅡ', 10, 'MAC150RII', 0, 0, 'เครื่องเติมอากาศ MAC150RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 150L/min แรงดัน 20 kPa กำลังไฟฟ้า 100 W ระดับเสียง 41 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 150RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>150L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>20 kPa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อออก</th><td>20mm (ภายใน 26mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>100 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>41 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(46, 17, 96, 60, 'FujiMAC 200RⅡ', 10, 'MAC200RII', 0, 0, 'เครื่องเติมอากาศ MAC200RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 200L/min แรงดัน 20 kPa กำลังไฟฟ้า 140 W ระดับเสียง 43 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 200RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>200L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>20 kPa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อออก</th><td>20mm (ภายใน 26mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>140 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>43 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(47, 17, 97, 60, 'FujiMAC 250RⅡ', 10, 'MAC250RII', 0, 0, 'เครื่องเติมอากาศ MAC250RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 250L/min แรงดัน 20 kPa กำลังไฟฟ้า 186 W ระดับเสียง 48 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 250RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>250L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>20 kPa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อออก</th><td>20mm (external dia. 26mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>186 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>48 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(48, 17, 98, 60, 'FujiMAC 300RⅡ', 10, 'MAC300RII', 0, 0, 'เครื่องเติมอากาศ MAC300RII ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง อัตราลม 300L/min แรงดัน 20 kPa กำลังไฟฟ้า 250 W ระดับเสียง 50 db', '<div class=\"fujimac-specification\"><h3>เครื่องเติมอากาศ FujiMAC 300RⅡ</h3><p>ผลิตและนำเข้าจากประเทศญี่ปุ่น ด้วยวัสดุคุณภาพสูง</p><ul><li>ระบบหยุดการทำงานโดยอัตโนมัติ กรณีเกิดไฟฟ้าลัดวงจร เพื่อป้องกันความเสียหายที่จะเกิดกับตัวเครื่อง</li><li>ผลิตจากอะลูมิเนียม สามารถระบายความร้อนได้ดี อุณหภูมิของเครื่องจะเพิ่มขึ้นเพียง 30°C ทำให้มีอายุการใช้งานที่ยาวนาน</li><li>ด้วยความก้าวหน้าในการออกแบบทางวิศวกรรม ทำให้ประหยัดพลังงานได้มากขึ้น</li><li>ทำงานเสียงเงียบ ด้วยความดังเพียง 43db</li><li>มีความแข็งแรง ทนทานในทุกสภาพอากาศ</li><li>น้ำหนักเบา ขนาดกระทัดรัด ใช้งานง่าย</li></ul><h5 class=\"mt-3\">ข้อมูลสินค้า</h5><table class=\"table table-bordered table-striped mt-3\" style=\"max-width: 600px;\"><tbody><tr><th style=\"width: 45%; background-color: #f8f9fa;\">แรงดันไฟฟ้า</th><td>220-240 V</td></tr><tr><th style=\"background-color: #f8f9fa;\">อัตราลม</th><td>300L/min</td></tr><tr><th style=\"background-color: #f8f9fa;\">แรงดัน</th><td>20 kPa</td></tr><tr><th style=\"background-color: #f8f9fa;\">ขนาดท่อออก</th><td>20mm (external dia. 26mm)</td></tr><tr><th style=\"background-color: #f8f9fa;\">น้ำหนัก</th><td>9.0 Kg</td></tr><tr><th style=\"background-color: #f8f9fa;\">กำลังไฟฟ้า</th><td>250 W</td></tr><tr><th style=\"background-color: #f8f9fa;\">ระดับเสียง</th><td>50 db</td></tr></tbody></table></div>', 1, '2026-10-26 12:00:00', '2026-10-26 12:00:00'),
(49, 18, 99, 61, 'GTH Series Ball Screw Actuator', 10, 'GTH Series', 0, 0, 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก', '<p>แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูอุตสาหกรรม TOYO GTH Series ความแม่นยำสูง ±0.005 มม. โครงสร้างแข็งแกร่ง รองรับงานหนัก</p>', 1, '2026-11-08 08:33:39', '2026-11-08 08:33:39'),
(50, 18, 100, 61, 'ETH Series Ball Screw Actuator', 10, 'ETH Series', 0, 0, 'แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐาน TOYO ETH Series โครงสร้างทนทาน สำหรับงานประกอบและวางตำแหน่ง', '<p>แอคชูเอเตอร์ขับเคลื่อนด้วยบอลสกรูมาตรฐาน TOYO ETH Series โครงสร้างทนทาน สำหรับงานประกอบและวางตำแหน่ง</p>', 1, '2026-11-08 08:33:39', '2026-11-08 08:33:39'),
(51, 18, 101, 61, 'Rod Type Actuator (Electric Piston Actuator)', 10, 'Rod Type Actuator', 0, 0, 'กระบอกสูบไฟฟ้าลิเนียร์แอคชูเอเตอร์แบบแท่งลูกสูบ Rod Type Actuator ระยะชัก 50-600 มม. รับน้ำหนักสูงสุด 40 กก.', '<p>กระบอกสูบไฟฟ้าลิเนียร์แอคชูเอเตอร์แบบแท่งลูกสูบ Rod Type Actuator ระยะชัก 50-600 มม. รับน้ำหนักสูงสุด 40 กก.</p>', 1, '2026-11-08 08:33:39', '2026-11-08 08:33:39'),
(52, 18, 102, 61, 'ETB Series Belt Drive Actuators', 10, 'ETB Series', 0, 0, 'แอคชูเอเตอร์ระบบสายพานความเร็วสูง ระยะชักยาวพิเศษ TOYO ETB Series ความเร็วสูงสุด 5000 มม./วินาที', '<p>แอคชูเอเตอร์ระบบสายพานความเร็วสูง ระยะชักยาวพิเศษ TOYO ETB Series ความเร็วสูงสุด 5000 มม./วินาที</p>', 1, '2026-11-08 08:33:39', '2026-11-08 08:33:39'),
(53, 18, 103, 61, 'CGTH Series Motor Integrated Actuators', 10, 'CGTH Series', 0, 0, 'แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน', '<p>แอคชูเอเตอร์แบบมีมอเตอร์และไดร์ฟเวอร์ในตัว TOYO CGTH Series กะทัดรัด ประหยัดพื้นที่ ปิดลูปแม่นยำระดับไมครอน</p>', 1, '2026-11-08 08:33:39', '2026-11-08 08:33:39'),
(54, 18, 104, 61, 'CHG2 Series Electric Gripper', 10, 'CHG2 Series', 0, 0, 'มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.', '<p>มือจับไฟฟ้าความเร็วสูง TOYO CHG2 Series ควบคุมแรงจับได้แม่นยำ ขนาดกะทัดรัด น้ำหนักเบา ความแม่นยำ ±0.05 มม.</p>', 1, '2026-11-08 08:33:39', '2026-11-08 08:33:39');

-- --------------------------------------------------------

--
-- Table structure for table `production_queues`
--

CREATE TABLE `production_queues` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue_code` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `completed_qty` int(11) NOT NULL DEFAULT 0,
  `status` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'queued',
  `priority` varchar(24) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'normal',
  `machine_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_to` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_date` date DEFAULT NULL,
  `due_date` date DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `production_queues`
--

INSERT INTO `production_queues` (`id`, `queue_code`, `product_id`, `order_id`, `title`, `customer_name`, `qty`, `completed_qty`, `status`, `priority`, `machine_name`, `assigned_to`, `start_date`, `due_date`, `notes`, `created_at`, `updated_at`) VALUES
(1, 'PQ-2026-001', NULL, NULL, 'ประกอบชุดเครื่องเติมอากาศ FujiMAC 40R2', 'บจก. สยามฟาร์ม อะควา', 12, 9, 'in_progress', 'urgent', 'Line A - CNC Assembly', 'ช่างสมชาย', '2026-11-29', '2026-12-02', 'เร่งด่วนสำหรับลูกค้าโครงการฟาร์มกุ้ง', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(2, 'PQ-2026-002', NULL, NULL, 'ผลิตชุดท่อกระจายลม Fine Bubble Diffuser', 'คุณวิชัย เกษตรรุ่งเรือง', 40, 40, 'qc', 'high', 'Line B - Extrusion & Weld', 'ช่างนพดล', '2026-11-28', '2026-12-01', 'รอทดสอบแรงดันรั่วซึมก่อนจัดส่ง', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(3, 'PQ-2026-003', NULL, NULL, 'ประกอบตู้ควบคุมระบบเติมอากาศอัตโนมัติ', 'เทศบาลตำบลบางปู', 5, 0, 'queued', 'normal', 'Line C - Electrical Panel', 'ช่างเอกพล', '2026-12-02', '2026-12-05', 'รอเบิกอุปกรณ์ PLC จากคลัง', '2026-12-01 08:36:10', '2026-12-01 08:36:10'),
(4, 'PQ-2026-004', NULL, NULL, 'ซ่อมบำรุงและเปลี่ยนไดอะแฟรม Air Pump', 'โรงงานอาหารทะเลมหาชัย', 8, 8, 'completed', 'normal', 'Service Bay 1', 'ช่างกิตติ', '2026-11-26', '2026-11-30', 'ส่งมอบเรียบร้อย', '2026-12-01 08:36:10', '2026-12-01 08:36:10');

-- --------------------------------------------------------

--
-- Table structure for table `product_brand`
--

CREATE TABLE `product_brand` (
  `id` tinyint(4) NOT NULL,
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'ิbrand'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `product_brand`
--

INSERT INTO `product_brand` (`id`, `name`) VALUES
(5, 'Mitsubishi'),
(6, 'Delta'),
(7, 'SMC'),
(8, 'Keyence'),
(9, 'Panasonic'),
(10, 'Festo'),
(11, 'Omron'),
(12, 'CKD'),
(13, 'Allen bradley'),
(14, 'Proface'),
(15, 'Airtac'),
(16, 'Rockwell automation'),
(17, 'Samkoon'),
(18, 'Siemens'),
(19, 'Vertex'),
(20, 'ABB'),
(21, 'KUKA'),
(22, 'Schneider'),
(23, 'DOOSAN'),
(24, 'Mitutoyo'),
(25, 'Fuji'),
(26, 'FANUC'),
(27, 'Insize'),
(28, 'Haco'),
(29, 'Yaskawa'),
(30, 'Nachi'),
(31, 'Kycors'),
(32, 'Azbil'),
(33, 'Sumitomo'),
(34, 'MOXA'),
(35, 'IDEC'),
(36, 'Ewon'),
(37, 'YG turn'),
(38, 'LINK'),
(39, 'Kennametal'),
(40, 'JJLAP'),
(41, 'Helukabel'),
(42, 'YAZAKI'),
(43, 'NYX Cable'),
(44, 'Meanwell'),
(45, 'Leadshine'),
(46, 'RS'),
(47, 'TDK'),
(48, 'Patlite'),
(49, 'PHOENIX CONTACT'),
(50, 'อื่นๆ'),
(51, 'Arduino'),
(52, 'NICHIFU'),
(53, 'LIB'),
(55, 'Bandex'),
(60, 'FujiMAC'),
(61, 'TOYO Robotics');

-- --------------------------------------------------------

--
-- Table structure for table `product_category`
--

CREATE TABLE `product_category` (
  `id` tinyint(4) NOT NULL,
  `product_type_id` tinyint(4) NOT NULL,
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'หมวดหมู่'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `product_category`
--

INSERT INTO `product_category` (`id`, `product_type_id`, `name`) VALUES
(30, 11, 'Photo Sensor'),
(31, 11, 'Proximity'),
(32, 11, 'Limit switch'),
(33, 11, 'Safety Sensor'),
(35, 11, 'Temp sensor'),
(36, 11, 'Flow sensor'),
(50, 13, 'Mobile Robots'),
(51, 16, 'Cable'),
(52, 14, 'นิวเมติกส์ pneumatic'),
(53, 13, 'IIOT'),
(54, 15, 'เครื่องมือเสริม CNC'),
(55, 15, 'เครื่องลับ tools'),
(56, 16, 'อุปกรณ์การวัด'),
(57, 16, 'Switch/Lamp'),
(58, 13, 'Electronice'),
(59, 13, 'Electronice'),
(60, 16, 'Power Supply'),
(61, 16, 'Relay'),
(62, 15, 'ดอกลบคม/ขยายรู'),
(63, 15, 'ดอกนำศูนย์'),
(64, 15, 'รีมเมอร์'),
(65, 15, 'ใบเลื่อย'),
(66, 15, 'ด้ามกลึง'),
(67, 15, 'ดอกกัด'),
(68, 15, 'ดอกต๊าป'),
(69, 13, 'PLC'),
(70, 13, 'Collaborative Robots(CO-BOT)'),
(71, 13, 'Servo / Stepping /Invertor'),
(72, 16, 'Circuit breaker'),
(73, 15, 'หินสำหรับแท่นเจีย'),
(74, 15, 'คัตเตอร์/หัวกัดปาดหน้า'),
(75, 15, 'เซาะร่อง/ตัด/ทำเกลียว'),
(76, 15, 'เม็ดมีด'),
(77, 15, 'ด้ามกัด'),
(78, 13, 'Touch Screen Operation Panel (HMI)'),
(79, 15, 'ดอกสว่าน'),
(80, 11, 'อื่นๆ'),
(81, 13, 'อื่นๆ'),
(82, 14, 'อื่นๆ'),
(83, 15, 'อื่นๆ'),
(84, 16, 'อื่นๆ'),
(85, 16, 'NOISE FILTER'),
(86, 16, 'CONNECTORS'),
(90, 17, 'FujiMAC 40RⅡ'),
(91, 17, 'FujiMAC 60RⅡ'),
(92, 17, 'FujiMAC 80RⅡ'),
(93, 17, 'FujiMAC 100RⅡ'),
(94, 17, 'FujiMAC 120RⅡ'),
(95, 17, 'FujiMAC 150RⅡ'),
(96, 17, 'FujiMAC 200RⅡ'),
(97, 17, 'FujiMAC 250RⅡ'),
(98, 17, 'FujiMAC 300RⅡ'),
(99, 18, 'GTH Series'),
(100, 18, 'ETH Series'),
(101, 18, 'Rod Type Actuator'),
(102, 18, 'ETB Series'),
(103, 18, 'CGTH Series'),
(104, 18, 'CHG2 Series');

-- --------------------------------------------------------

--
-- Table structure for table `product_picture`
--

CREATE TABLE `product_picture` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `type` tinyint(4) NOT NULL COMMENT '1=image, 2=spec',
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `product_picture`
--

INSERT INTO `product_picture` (`id`, `product_id`, `type`, `name`) VALUES
(46, 11, 2, '240129_153829_65b76405e4da6.jpg'),
(47, 11, 1, '240129_154234_65b764fa7e197.png'),
(51, 12, 2, '240129_155533_65b76805b8dc5.png'),
(52, 13, 2, '240129_160210_65b769922f00c.jpg'),
(54, 14, 2, '240129_161702_65b76d0ee6133.jpg'),
(56, 15, 2, '240129_162926_65b76ff658aa5.jpg'),
(61, 17, 2, '240129_164958_65b774c6d3b33.jpg'),
(62, 17, 2, '240129_165000_65b774c87a627.jpg'),
(63, 16, 2, '240129_165109_65b7750dde973.jpg'),
(64, 16, 2, '240129_165125_65b7751d2d223.jpg'),
(65, 18, 2, '240129_170155_65b777938c2a2.jpg'),
(66, 18, 2, '240129_170156_65b77794abfec.jpg'),
(70, 19, 2, '240129_171551_65b77ad7529ab.png'),
(71, 19, 2, '240129_171551_65b77ad7bc532.png'),
(74, 4, 2, '240129_184107_65b78ed3038b3.png'),
(75, 4, 2, '240129_184109_65b78ed584d6c.png'),
(76, 4, 2, '240129_184109_65b78ed585f6d.png'),
(77, 4, 2, '240129_184109_65b78ed58ad05.png'),
(78, 4, 2, '240129_184109_65b78ed58ed55.png'),
(79, 40, 1, 'fujimac_40r2_thumb.png'),
(80, 40, 1, 'fujimac_40r2_main.png'),
(81, 40, 2, 'fujimac_40r2_spec1.png'),
(82, 5, 1, '240129_192933_65b79a2d54378.png'),
(83, 41, 1, 'MAC60RII.png'),
(84, 41, 2, 'Spec_FujiMAC 60R II.png'),
(85, 42, 1, 'MAC80RII.png'),
(86, 42, 2, 'Spec_FujiMAC 80R II.png'),
(87, 43, 1, 'MAC100RII.png'),
(88, 43, 2, 'Spec_FujiMAC 100R II.png'),
(89, 44, 1, 'MAC120RII.png'),
(90, 44, 2, 'Spec_FujiMAC 120R II.png'),
(91, 45, 1, 'MAC150RII.png'),
(92, 45, 2, 'Spec_FujiMAC 150R II.png.png'),
(93, 46, 1, 'MAC200RII.png'),
(94, 46, 2, 'Spec_FujiMAC 200R II.png.png'),
(95, 47, 1, 'MAC250RII.png'),
(96, 47, 2, 'Spec_FujiMAC 250R II.png.png'),
(97, 48, 1, 'MAC300RII.png'),
(98, 48, 2, 'Spec_FujiMAC 300R II.png'),
(99, 21, 2, '240130_092723_65b85e8be0693.png'),
(100, 21, 2, '240130_092724_65b85e8c886a0.png'),
(103, 22, 2, '240130_093609_65b8609990203.jpg'),
(105, 23, 2, '240130_094624_65b8630015a9a.jpg'),
(107, 24, 2, '240130_100726_65b867eec704f.jpg'),
(109, 25, 2, '240130_101300_65b8693cd0eea.jpg'),
(110, 26, 1, '240130_102213_65b86b65ac8bc.png'),
(111, 26, 2, '240130_102243_65b86b83a5a24.jpg'),
(112, 26, 2, '240130_102243_65b86b83e2d1e.webp'),
(114, 26, 2, '240130_102335_65b86bb75f355.jpg'),
(116, 27, 2, '240130_103509_65b86e6de5a64.gif'),
(117, 27, 2, '240130_103510_65b86e6e53b19.png'),
(119, 28, 2, '240130_104327_65b8705f858b4.jpg'),
(120, 28, 2, '240130_104327_65b8705f8815e.jpg'),
(121, 28, 2, '240130_104327_65b8705f89fd2.jpg'),
(123, 29, 2, '240130_104824_65b871880721e.jpg'),
(124, 29, 2, '240130_104824_65b871880bedf.jpg'),
(125, 29, 2, '240130_104824_65b871880e6f6.jpg'),
(127, 30, 2, '240130_112222_65b8797e2bc1a.jpg'),
(129, 31, 2, '240130_113150_65b87bb622970.png'),
(130, 31, 2, '240130_113150_65b87bb629434.png'),
(131, 31, 2, '240130_113150_65b87bb62e95f.png'),
(133, 32, 2, '240130_114043_65b87dcb3ece8.png'),
(134, 32, 2, '240130_114043_65b87dcb45a59.png'),
(135, 32, 2, '240130_114043_65b87dcb73b15.png'),
(137, 33, 2, '240130_114525_65b87ee58ed38.png'),
(138, 33, 2, '240130_114525_65b87ee5952b4.png'),
(139, 33, 2, '240130_114525_65b87ee5a0279.png'),
(148, 36, 2, '240130_130028_65b8907c49fa3.gif'),
(149, 36, 2, '240130_130028_65b8907c4cf45.webp'),
(151, 37, 2, '240130_130856_65b89278a6d56.png'),
(152, 37, 2, '240130_130856_65b89278abb9e.gif'),
(160, 3, 1, '240417_140757_661f754d09b53.png'),
(161, 3, 2, '240417_140805_661f7555efd1e.png'),
(162, 39, 1, '240417_142259_661f78d393d8d.png'),
(163, 38, 1, '240417_142344_661f7900efaae.png'),
(164, 37, 1, '240417_142439_661f7937a5ec7.png'),
(165, 36, 1, '240417_142612_661f79946efc9.png'),
(166, 35, 1, '240417_142635_661f79ab906a2.png'),
(167, 35, 2, '240417_142653_661f79bd65853.jpg'),
(168, 35, 2, '240417_142653_661f79bd6905a.jpg'),
(169, 34, 1, '240417_142729_661f79e114474.png'),
(170, 34, 2, '240417_142746_661f79f2769a4.jpg'),
(171, 34, 2, '240417_142746_661f79f2cfaf8.jpg'),
(172, 33, 1, '240417_142806_661f7a06e731d.png'),
(173, 32, 1, '240417_142828_661f7a1cda52e.png'),
(174, 31, 1, '240417_143055_661f7aaf07e4d.png'),
(175, 30, 1, '240417_143128_661f7ad0e7079.png'),
(176, 29, 1, '240417_143154_661f7aea53ee0.png'),
(177, 28, 1, '240417_143354_661f7b6275200.png'),
(178, 27, 1, '240417_143419_661f7b7bb7bae.png'),
(179, 26, 1, '240417_143443_661f7b930dbfb.png'),
(180, 25, 1, '240417_143548_661f7bd4991cd.png'),
(181, 24, 1, '240417_143601_661f7be102dee.png'),
(182, 23, 1, '240417_143616_661f7bf0af8a6.png'),
(183, 22, 1, '240417_143626_661f7bfa86183.png'),
(184, 21, 1, '240417_143643_661f7c0b7075e.png'),
(185, 20, 1, '240417_143653_661f7c15986da.png'),
(186, 19, 1, '240417_143711_661f7c271446e.png'),
(187, 18, 1, '240417_143719_661f7c2f92d99.png'),
(188, 17, 1, '240417_143738_661f7c42e121d.png'),
(189, 16, 1, '240417_143759_661f7c57a8b86.png'),
(190, 15, 1, '240417_143808_661f7c60c2c74.png'),
(191, 14, 1, '240417_143824_661f7c70e8323.png'),
(192, 13, 1, '240417_143833_661f7c79b4069.png'),
(193, 12, 1, '240417_143850_661f7c8a88939.png'),
(194, 11, 1, '240417_143900_661f7c94adb30.png'),
(195, 4, 1, '240417_144033_661f7cf167d9e.png'),
(200, 49, 1, 'GTH8@2x.webp'),
(201, 49, 1, 'GTH.webp'),
(202, 49, 1, 'GTH3@2x.webp'),
(203, 49, 1, 'GTH4@2x.webp'),
(204, 49, 1, 'GTH5@2x.webp'),
(205, 49, 1, 'GTH12D@2x.webp'),
(206, 49, 2, 'GTH3-30W.webp'),
(207, 49, 2, 'GTH4-50W.webp'),
(208, 49, 2, 'GTH5-100W.webp'),
(209, 49, 2, 'GTH8-200W.webp'),
(210, 49, 2, 'GTH12-400W.webp'),
(211, 50, 1, 'ETH.webp'),
(212, 50, 1, 'ETH13@2x.webp'),
(213, 50, 1, 'ETH14@2x.webp'),
(214, 50, 1, 'ETH17@2x.webp'),
(215, 50, 1, 'ETH22@2x.webp'),
(216, 50, 2, 'ETH13.webp'),
(217, 50, 2, 'ETH14.webp'),
(218, 50, 2, 'ETH17.webp'),
(219, 50, 2, 'ETH22.webp'),
(220, 51, 1, 'Y-SERIES.png'),
(221, 51, 1, 'Y43.png'),
(222, 51, 1, 'Y50.png'),
(223, 51, 1, 'Y62.png'),
(224, 51, 1, 'Y65.png'),
(225, 51, 2, 'Y43.jpg'),
(226, 51, 2, 'Y43D.jpg'),
(227, 51, 2, 'Y43L.jpg'),
(228, 51, 2, 'Y50.jpg'),
(229, 51, 2, 'Y50D.jpg'),
(230, 51, 2, 'Y50L.jpg'),
(231, 51, 2, 'Y62.jpg'),
(232, 51, 2, 'Y62D.jpg'),
(233, 51, 2, 'Y62L.jpg'),
(234, 51, 2, 'Y65.jpg'),
(235, 51, 2, 'Y65D.jpg'),
(236, 51, 2, 'Y65L.jpg'),
(237, 52, 1, 'ETB14M@2x.webp'),
(238, 52, 1, 'ETB10@2x.webp'),
(239, 52, 1, 'ETB17M@2x.webp'),
(240, 52, 1, 'ETB22M@2x.webp'),
(241, 52, 2, 'ETB14M.webp'),
(242, 52, 2, 'ETB17M.webp'),
(243, 52, 2, 'ETB22M.webp'),
(244, 53, 1, 'CGTH5@2x.webp'),
(245, 53, 1, 'CGTH3@2x.webp'),
(246, 53, 1, 'CGTH4@2x.webp'),
(247, 53, 1, 'CGTH8@2x.webp'),
(248, 53, 2, 'CGTH.webp'),
(249, 53, 2, 'CGTH3.webp'),
(250, 53, 2, 'CGTH4.webp'),
(251, 53, 2, 'CGTH3Curves.webp'),
(252, 53, 2, 'CGTH4Curves.webp'),
(253, 53, 2, 'CGTH5Curves.webp'),
(254, 53, 2, 'CGTH8Curves.webp'),
(255, 54, 1, 'CHG2@2x.webp');

-- --------------------------------------------------------

--
-- Table structure for table `product_type`
--

CREATE TABLE `product_type` (
  `id` tinyint(4) NOT NULL,
  `name` varchar(64) COLLATE utf8_unicode_ci NOT NULL COMMENT 'ประเภท'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `product_type`
--

INSERT INTO `product_type` (`id`, `name`) VALUES
(11, 'Sensor & Vision'),
(13, 'Automation system'),
(14, 'Machine system'),
(15, 'Machining tools'),
(16, 'Maintenance tools'),
(17, 'FujiMAC'),
(18, 'TOYO Robotics');

-- --------------------------------------------------------

--
-- Table structure for table `purchase_order`
--

CREATE TABLE `purchase_order` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(16) COLLATE utf8_unicode_ci NOT NULL,
  `first_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `last_name` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `address1` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `address2` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `address3` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `province` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `country` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `postcode` varchar(16) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `sub_total` float NOT NULL,
  `vat` float NOT NULL,
  `total_cost` float NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '(0=ออเดอร์ใหม่,1=ชำระเงินเสร็จสิ้น,2=เตรียมสินค้า,3=จัดส่งแล้ว,4=ยกเลิก)',
  `tracking_number` varchar(128) COLLATE utf8_unicode_ci NOT NULL,
  `staff_id` int(11) NOT NULL,
  `img_pay_slip` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `purchase_order`
--

INSERT INTO `purchase_order` (`id`, `user_id`, `order_number`, `first_name`, `last_name`, `address1`, `address2`, `address3`, `province`, `country`, `postcode`, `phone`, `email`, `sub_total`, `vat`, `total_cost`, `status`, `tracking_number`, `staff_id`, `img_pay_slip`, `created_at`, `updated_at`) VALUES
(1, 2265, '', 'test', 'tse', '99/2 หมู่ 2', 'tuyturd', 'eurerueu', '', '', '127', '0622139172', 'siriphong.kt@hotmail.com', 19, 1.33, 20.33, 0, '', 0, '', '2024-03-23 06:00:15', '2024-03-23 06:00:15'),
(2, 2266, '', 'test', 'tse', '99/2 หมู่ 2', 'tuyturd', 'eurerueu', '', '', '127', '0622139172', 'siriphong.kt@gmail.com', 19, 1.33, 20.33, 0, '', 0, '', '2024-03-18 08:29:25', '2024-03-18 08:29:25'),
(3, 2267, '', 'Siriphong', 'Kingtong', 'to7ty7o', 'o7t', 'to7', '', '', '0', 'to', 'testdataesp32@gmail.com', 19, 1.33, 20.33, 0, '', 0, '3_240318_153756_65f7fd647cd0d.png', '2024-03-23 06:00:57', '2024-03-23 06:00:57'),
(4, 2268, '', 'นายอนันต์ชัย', 'งามเกตุสุข', '88/1 ม.6 ต.สระแก้ว', 'bangplee', 'สุพรรณบุรี', '', '', '127', '+66987256264', 'duckriders.ananchai@gmail.com', 377, 26.39, 403.39, 3, '', 0, '', '2024-03-23 06:16:06', '2024-03-23 06:16:06'),
(5, 2271, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'bangplee', 'สมุทรปราการ', '', '', '127', '0987256264', 'ananchai@duckriders.co.th', 39, 2.73, 41.73, 1, '', 0, '', '2024-03-23 06:15:59', '2024-03-23 06:15:59'),
(6, 2271, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'bangplee', 'สมุทรปราการ', '', '', '127', '0987256264', 'ananchai@duckriders.co.th', 0, 0, 0, 2, '', 0, '', '2024-03-23 06:15:51', '2024-03-23 06:15:51'),
(7, 2275, '', 'วีรพงษ์', 'สิงห์น้อย', 'หนามแดง-บางพลี', 'บางพลี', 'Samut Prakan (จังหวัดสมุทรปราการ)', '', '', '127', '0658415217', 'tecondoo96@gmail.com', 432, 30.24, 462.24, 4, '', 0, '7_240323_151624_65fe8fd841ba3.png', '2024-03-23 08:35:49', '2024-03-23 08:35:49'),
(8, 2269, '', 'นายอนันต์ชัย', 'งามเกตุสุข', '88/1 ม.6 ต.สระแก้ว', 'bangplee', 'สุพรรณบุรี', '', '', '127', '+66987256264', 'treeananchai@gmail.com', 135, 9.45, 144.45, 3, '', 0, '', '2024-03-23 09:38:43', '2024-03-23 09:38:43'),
(9, 2269, '', 'นายอนันต์ชัย', 'งามเกตุสุข', '88/1 ม.6 ต.สระแก้ว', 'bangplee', 'สุพรรณบุรี', '', '', '127', '+66987256264', 'treeananchai@gmail.com', 0, 0, 0, 3, '', 0, '', '2024-03-23 09:38:02', '2024-03-23 09:38:02'),
(10, 2269, '', 'นายอนันต์ชัย', 'งามเกตุสุข', '88/1 ม.6 ต.สระแก้ว', 'bangplee', 'สุพรรณบุรี', '', '', '127', '+66987256264', 'treeananchai@gmail.com', 4844, 339.08, 5183.08, 3, '', 0, '', '2024-03-23 09:36:18', '2024-03-23 09:36:18'),
(11, 2276, '', 'สมหมาย', 'ภานพ', '190/306 พฤกษา28/2', 'แพรกษา อำเภอเมือง', 'สมุทรปราการ', '', '', '127', '085802514', 'addiydoeh@gmail.com', 14591, 1021.37, 15612.4, 4, '', 0, '', '2024-05-06 13:27:56', '2024-05-06 13:27:56'),
(12, 2269, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'bangplee', 'สมุทรปราการ', '', '', '127', '0987256264', 'treeananchai@gmail.com', 19, 1.33, 20.33, 3, '', 0, '', '2024-04-29 07:16:56', '2024-04-29 07:16:56'),
(13, 2269, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'bangplee', 'สมุทรปราการ', '', '', '127', '0987256264', 'treeananchai@gmail.com', 0, 0, 0, 1, '', 0, '', '2024-04-29 07:49:41', '2024-04-29 07:49:41'),
(14, 2276, '', 'สมหมาย', 'ภานพ', '190/306 พฤกษา28/2', 'แพรกษา เมือง', 'สมุทรปราการ', '', '', '127', '085802514', 'addiydoeh@gmail.com', 77, 5.39, 82.39, 0, '', 0, '', '2024-05-01 11:12:34', '2024-05-01 11:12:34'),
(15, 2276, '', 'สมหมาย', 'ภานพ', '190/306 พฤกษา28/2', 'แพรกษา เมือง', 'เมือง', 'สมุทรปราการ', 'ประเทศไทย', '10280', '085802514', 'addiydoeh@gmail.com', 56799, 3975.93, 60774.9, 4, 'EE5456454TH', 0, '15_240506_003034_6637c23a26416.jpg', '2024-05-06 14:00:28', '2024-05-06 14:00:28'),
(16, 2269, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'บางแก้ว', 'บางพลี', 'สมุทรปราการ', 'ไทย', '10540', '0987256264', 'treeananchai@gmail.com', 2689, 188.23, 2877.23, 3, '123456TH', 0, '16_240513_144745_6641c5a113c97.jpg', '2024-05-13 07:51:09', '2024-05-13 07:51:09'),
(17, 2269, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'บางแก้ว', 'บางพลี', 'สมุทรปราการ', 'ไทย', '10540', '0987256264', 'treeananchai@gmail.com', 0, 0, 0, 0, '', 0, '', '2024-05-13 07:59:54', '2024-05-13 07:59:54'),
(18, 2269, '', 'อนันต์ชัย', 'งามเกตุสุข', '57/2 หมู่.2 หนามแดง-บางพลี15', 'บางแก้ว', 'บางพลี', 'สมุทรปราการ', 'ไทย', '10540', '0987256264', 'treeananchai@gmail.com', 0, 0, 0, 0, '', 0, '', '2024-05-13 08:19:53', '2024-05-13 08:19:53'),
(19, 2289, '', 'เทส', '-', '-', '-', '-', '', '', '-', '-', 'sgtkchayta@gmail.com', 19, 1.33, 20.33, 4, '', 0, '', '2026-10-19 06:30:48', '2026-10-19 06:30:48');

-- --------------------------------------------------------

--
-- Table structure for table `quatation`
--

CREATE TABLE `quatation` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `phone` varchar(16) COLLATE utf8_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8_unicode_ci DEFAULT NULL,
  `solution_id` int(11) NOT NULL,
  `quote_type` varchar(32) COLLATE utf8_unicode_ci NOT NULL DEFAULT 'solution',
  `detail` text COLLATE utf8_unicode_ci NOT NULL,
  `items_json` longtext COLLATE utf8_unicode_ci DEFAULT NULL,
  `status` tinyint(4) NOT NULL COMMENT '0 = รอดำเนินการ,1=เสร็จสิ้น,2=ยกเลิก',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `quatation`
--

INSERT INTO `quatation` (`id`, `user_id`, `name`, `email`, `phone`, `company`, `solution_id`, `quote_type`, `detail`, `items_json`, `status`, `created_at`, `updated_at`) VALUES
(1, 2269, 'นายอนันต์ชัย งามเกตุสุข', 'treeananchai@gmail.com', '+66987256264', NULL, 2, 'solution', 'บจรีนรีั่้ะเพดำ', NULL, 1, '2024-03-23 09:36:26', '2024-03-23 09:36:26'),
(2, 0, 'เทสระบบ', 'kchaita6@gmail.com', '064xxxxxxx', NULL, 2, 'solution', 'test', NULL, 2, '2026-12-01 07:30:59', '2026-12-01 07:30:59');

-- --------------------------------------------------------

--
-- Table structure for table `relate_order_product`
--

CREATE TABLE `relate_order_product` (
  `id` int(11) NOT NULL,
  `purchase_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL,
  `price` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `relate_order_product`
--

INSERT INTO `relate_order_product` (`id`, `purchase_order_id`, `product_id`, `amount`, `price`) VALUES
(1, 1, 39, 1, 19),
(2, 2, 39, 1, 19),
(3, 3, 39, 1, 19),
(4, 4, 35, 1, 377),
(5, 5, 38, 1, 39),
(6, 7, 33, 1, 202),
(7, 7, 32, 1, 230),
(8, 8, 39, 1, 19),
(9, 8, 38, 1, 39),
(10, 8, 37, 1, 77),
(11, 10, 39, 1, 19),
(12, 10, 38, 1, 39),
(13, 10, 37, 1, 77),
(14, 10, 36, 1, 25),
(15, 10, 35, 1, 377),
(16, 10, 32, 1, 230),
(17, 10, 31, 1, 202),
(18, 10, 29, 1, 3875),
(19, 11, 30, 1, 306),
(20, 11, 26, 1, 5915),
(21, 11, 25, 1, 2355),
(22, 11, 24, 1, 2355),
(23, 11, 23, 1, 2765),
(24, 11, 22, 1, 85),
(25, 11, 39, 1, 19),
(26, 11, 38, 1, 39),
(27, 11, 37, 1, 77),
(28, 11, 36, 1, 25),
(29, 11, 35, 1, 377),
(30, 11, 34, 1, 273),
(31, 12, 39, 1, 19),
(32, 14, 37, 1, 77),
(33, 15, 28, 9, 6210),
(34, 15, 35, 2, 377),
(35, 15, 37, 1, 77),
(36, 15, 38, 2, 39),
(37, 16, 38, 1, 39),
(38, 16, 37, 2, 77),
(39, 16, 35, 3, 377),
(40, 16, 34, 5, 273),
(41, 19, 39, 1, 19);

-- --------------------------------------------------------

--
-- Table structure for table `solution`
--

CREATE TABLE `solution` (
  `id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `price` varchar(64) COLLATE utf8_unicode_ci NOT NULL,
  `about` varchar(1024) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `solution`
--

INSERT INTO `solution` (`id`, `name`, `price`, `about`, `description`, `status`, `created_at`, `updated_at`) VALUES
(2, 'MINI MODULE SYSTEM TRAINING KIT', '1,xxx,xxx', 'ชุดฝึกจำลองการผลิตอัตโนมัติในอุตสาหกรรม ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer และอื่นๆ', '<p>ชุดฝึกจำลองระบบการผลิตอัตโนมัติในอุตสาหกรรม สำหรับฝึกเขียนโปรแกรม PLC เพื่อควบคุมการทำงานของกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง หลอดสัญญาณ (Lamp) เสียงสัญญาณเตือน (Buzzer) และอุปกรณ์อินพุต/เอาต์พุตต่าง ๆ</p>', 1, '2026-12-01 04:49:39', '2024-06-06 17:15:40'),
(3, 'SMART MODULE SYSTEM TRAINING KIT', '2,xxx,xxx', 'ชุดจำลองการผลิตอัตโนมัติและการควบคุมทางไกล ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer ที่สามารถควบคุมระยะไกล และอื่นๆ', '-', 1, '2026-12-01 04:49:39', '2024-02-08 02:30:16'),
(4, 'ROBOT/COBOT STAND', '2,500,000', 'โรบอทสแตน โคบอทสแตน ใช้งานง่าย ใช้งานได้หลากหลาย ปรับขึ้นลง ขยับได้รอบ หนักมั่นคง ล้อลื่น เคลื่อนย้ายง่าย ครบชุด พร้อมใช้งาน', '<p>                      \r\n                      </p><p><b>Robot Stand&nbsp;</b><br></p><p>Robot Stand Cobot Stand is easy to use, can be used in a variety of ways, can be adjusted up and down, can move around, heavy and stable, smooth wheels, easy to move, complete set, ready to use, good price.&nbsp;                      \r\n                      </p>', 1, '2024-02-08 02:30:45', '2024-02-08 02:30:45'),
(5, 'AUTO BRAZING 3 WAY', '3,xxx,xxx', 'เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจน ผ่านหน้าจอ HMI ที่สามารถเชื่อมพร้อมกัน3ช่องทาง', '<p>เครื่องเชื่อมอัตโนมัติ 3 ช่องทาง (Auto Brazing 3 Way) ออกแบบมาเพื่อเพิ่มประสิทธิภาพและคุณภาพในสายการผลิต สามารถควบคุมอัตราการจ่ายแก๊ส ออกซิเจน และไนโตรเจนผ่านหน้าจอ HMI ได้อย่างแม่นยำ</p>', 1, '2026-12-01 04:49:39', '2024-02-08 02:31:01');

-- --------------------------------------------------------

--
-- Table structure for table `solution_picture`
--

CREATE TABLE `solution_picture` (
  `id` int(11) NOT NULL,
  `solution_id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `solution_picture`
--

INSERT INTO `solution_picture` (`id`, `solution_id`, `name`) VALUES
(12, 1, '231216_152644_657d5f44478a9.png'),
(13, 2, '231216_153600_657d6170943a5.png'),
(14, 3, '231216_153640_657d6198c6a48.png'),
(15, 4, '231216_153926_657d623e75b1e.png'),
(17, 5, '231216_154611_657d63d3e8a69.png'),
(23, 5, '240417_135953_661f7369e32f7.png'),
(24, 2, '240607_001626_6661eeea1eee1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefix` varchar(32) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `firstname` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `surname` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(11) COLLATE utf8mb4_unicode_ci NOT NULL,
  `level` tinyint(4) NOT NULL,
  `user_type` tinyint(4) NOT NULL COMMENT '0 = customer\r\n4 = master\r\n8 = programmer',
  `status` tinyint(4) NOT NULL,
  `email_verify` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `prefix`, `firstname`, `surname`, `phone`, `level`, `user_type`, `status`, `email_verify`, `created_at`, `updated_at`) VALUES
(1, 'addiydoeh', 'addiydoeh2@gmail.com', '2023-12-02 15:31:20', '01fcc1c568c8c0fdecf8f67d72659c103ba99e1bf8b86baf20da72d4f9590507', NULL, '', '', '', '', 3, 8, 1, 1, '2023-12-02 15:31:20', '2023-12-02 15:31:20'),
(2, 'gameover', 'sornphet.p555552@gmail.com', '2023-12-02 15:35:35', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', NULL, '', '', '', '', 3, 8, 1, 1, '2023-12-02 15:35:35', '2023-12-02 15:35:35'),
(3, 'dev_test', 'devtest@duckrider.co.th', '2023-12-02 15:50:39', 'b03ddf3ca2e714a6548e7495e2a03f5e824eaac9837cd7f159c67b90fb4b7342', NULL, '', '', '', '', 3, 4, 1, 1, '2023-12-02 15:50:39', '2024-03-05 16:28:52'),
(2032, 'Apichai', 'Apichai@duckriders.co.th', '2024-03-09 15:50:39', 'e9b55cb7699336921597f96d17969eb92e41f70936724c8e45f2ab644427c012', NULL, '', '', '', '', 3, 4, 1, 1, '2024-03-09 15:50:39', '2024-03-18 09:18:10'),
(2033, 'Duckriders_social', 'Duckriders.social@gmail.com', '2024-03-09 15:50:39', 'bc636f31e6c155e1f81b4efcc0b963dd8bdfab20303c3b9e0a9eddec74deafaf', NULL, '', '', '', '', 3, 4, 1, 1, '2024-03-09 15:50:39', '2024-03-18 09:17:35'),
(2034, 'Center', 'Center@duckriders.co.th', '2024-03-09 15:50:39', '$2y$10$8RH/5xiTAlhOwTVqrQqED.e3O/Z7koj9VRMwA2tV.GVlswVGqvIXm', NULL, '', 'Kitti', 'Chaita', '0947950929', 3, 4, 1, 1, '2024-03-09 15:50:39', '2026-12-01 05:18:49'),
(2035, 'Admin', 'Admin@duckriders.co.th', '2024-03-09 15:50:39', 'b03ddf3ca2e714a6548e7495e2a03f5e824eaac9837cd7f159c67b90fb4b7342', NULL, '', '', '', '', 3, 4, 1, 1, '2024-03-09 15:50:39', '2024-03-08 17:05:13'),
(2264, '', 'siriphong.ki@mail.wu.ac.th', NULL, '8d9f5cb0d3a876b23f8ea8b5432ed62447263e0a85aed58ebf03e2674a2fd347', 'df8da6da2eb580013181a8199bda5a6e', '', '', '', '0622139172', 1, 1, 0, 1, '2024-03-16 02:34:58', '2024-03-16 02:34:58'),
(2265, '', 'siriphong.kt@hotmail.com', NULL, '6978290c6b99d25b7351771cc14ac56432865f5fdaa1be9b5ae8474c10efbb38', NULL, '', '', '', '0622139172', 1, 1, 1, 1, '2024-03-16 02:43:38', '2024-03-16 02:43:38'),
(2266, '', 'siriphong.kt@gmail.com', NULL, 'a30f4e44e650c7333058d3034f454215a92967be77f778f5227f5f599f2d79e8', NULL, '', 'test', 'tse', '0622139172', 1, 1, 1, 1, '2024-03-18 08:29:24', '2024-03-18 08:29:41'),
(2267, '', 'testdataesp32@gmail.com', NULL, 'a30f4e44e650c7333058d3034f454215a92967be77f778f5227f5f599f2d79e8', NULL, '', '', '', 'to', 1, 1, 1, 1, '2024-03-18 08:31:05', '2024-03-18 08:31:05'),
(2268, '', 'duckriders.ananchai@gmail.com', NULL, '677204422c37326db8d152521eb67a88fe9cdf19ceb36468823645ae5151456e', NULL, '', '', '', '+6698725626', 1, 1, 1, 1, '2024-03-18 08:43:55', '2024-03-18 08:43:55'),
(2269, '', 'treeananchai@gmail.com', '2024-05-13 07:45:10', 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', 'c716b2d9993709ce2b9e3bdf1d325d6b', 'นาย', 'อนันต์ชัย', 'งามเกตุสุข', '0987256264', 3, 1, 1, 1, '2024-03-18 08:46:24', '2024-05-13 08:19:43'),
(2271, '', 'ananchai@duckriders.co.th', NULL, '74a698f517e48ff1e61b56bb07dc4b6e2201a8a326fd862c19693ded3a56c0c8', NULL, 'นาย', '', '', '0987256264', 3, 1, 1, 1, '2024-03-23 05:34:07', '2024-03-23 05:53:38'),
(2272, '', 'qweqweqw@weqwe', NULL, '0d1ea4c256cd50a2a7ccbfd22b3d9959f6fd30bd840b9ff3c7c65ee4e21df06d', '39e1867053c8f0141708d68258519567', '', '', '', '0147852369', 1, 1, 0, 1, '2024-03-23 05:51:24', '2024-03-23 05:51:24'),
(2273, '', 'weerapongsingnoi@gmail.com', NULL, 'd6b57c3ce9bbd150d8cdf87cb81ce9a8424ab689ed9ec2f346bc0fcfeb9f1ec9', 'b12fcc78935932c19cfae04111d806e0', 'นาย', '', '', '0820142294', 1, 1, 1, 1, '2024-03-23 07:51:44', '2024-03-23 08:12:36'),
(2275, '', 'tecondoo96@gmail.com', NULL, '24719821609efe2058d37239e4595a18dd2a3bca8c71cf382d32b4f69c007608', 'd8f6b8a51c7b834c0a683d1f882abb74', 'นาย', '', '', '0820142294', 1, 1, 1, 1, '2024-03-23 07:59:46', '2024-03-23 08:35:23'),
(2276, '', 'addiydoeh@gmail.com', '2024-04-16 17:04:40', '01fcc1c568c8c0fdecf8f67d72659c103ba99e1bf8b86baf20da72d4f9590507', 'feaebe2b15df74e2d7daac96554741ab', 'นาย', 'สมหมาย', 'ภานพ', '0858025147', 1, 1, 1, 0, '2024-04-16 17:03:05', '2024-05-05 17:26:17'),
(2279, '', 'treecms00@gmail.com', NULL, 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', '52ab046aba55e146fd4acf5922e9108e', '', '', '', '0987256264', 1, 1, 0, 0, '2024-05-13 07:28:20', '2024-05-13 07:28:20'),
(2282, '', 'treeananchai@hotmail.co.th', '2024-06-05 10:09:44', 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', '0d63344d2d1053c35d1ec2225be0b5a9', '', '', '', '0987256264', 1, 1, 0, 0, '2024-05-13 07:54:29', '2024-06-05 10:09:44'),
(2283, '', 'treeananchai@hotmail.com', NULL, 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', '584e0824265463574f9650d34b6642ae', '', '', '', '0987256264', 1, 1, 0, 0, '2024-05-13 08:10:26', '2024-05-13 08:10:26'),
(2284, '', 'louratug@mail.ru', NULL, 'a213326128f6d5d9935ebaa2521a6c959467db0094381e7c58cf777ed8033366', 'acbcf9e8b317de072feebb44874bf111', '', '', '', '8529331374', 1, 1, 0, 0, '2025-05-16 11:57:54', '2025-05-16 11:57:54'),
(2285, '', '002xrumer@sitesseo.site', NULL, '2d3ab56c9b58a26d6568688fb862c2d53258fb85cbb3308ee031e11f3ce2896d', 'abdbeefd53d8f9a716ef08f5913fbcd6', '', '', '', '8557935265', 1, 1, 0, 0, '2025-07-05 17:57:20', '2025-07-05 17:57:20'),
(2286, '', 'pancras_3547@nolettersbox.com', NULL, '773039189170dff4f889901fafb31e26f22d5cb399d0fc4197fc2bc2a6d0d681', '9d2801d665f26a8653c739b09e5ed6e3', '', '', '', '8329927884', 1, 1, 0, 0, '2026-08-31 21:13:10', '2026-08-31 21:13:10'),
(2287, '', 'ingebert552253@nolettersbox.com', NULL, '773039189170dff4f889901fafb31e26f22d5cb399d0fc4197fc2bc2a6d0d681', 'ed2878b92495a08b5032c545a5610a07', '', '', '', '8195191998', 1, 1, 0, 0, '2026-10-10 18:33:25', '2026-10-10 18:33:25'),
(2288, '', 'gerzson213989@notboxletters.com', NULL, '773039189170dff4f889901fafb31e26f22d5cb399d0fc4197fc2bc2a6d0d681', 'ceb6457dcf1bde89e00fe0a05744f54a', '', '', '', '8778428934', 1, 1, 0, 0, '2026-10-12 10:07:00', '2026-10-12 10:07:00'),
(2289, '', 'sgtkchayta@gmail.com', NULL, '$2y$10$/tiS9DxlbxEcoelA6Ud3MeBOkw/BCkhHEYw0YgqgzwR3BUeYaRzB2', '30c3f4eeccac7a6f7d5e348a60ccea4f', '', '', '', '0643124573', 1, 1, 1, 1, '2026-10-18 11:07:53', '2026-12-01 04:56:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `inventory_stocks_sku_unique` (`sku`);

--
-- Indexes for table `link_program`
--
ALTER TABLE `link_program`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `machine_schedules`
--
ALTER TABLE `machine_schedules`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_order`
--
ALTER TABLE `payment_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product`
--
ALTER TABLE `product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `production_queues`
--
ALTER TABLE `production_queues`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `production_queues_queue_code_unique` (`queue_code`);

--
-- Indexes for table `product_brand`
--
ALTER TABLE `product_brand`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_picture`
--
ALTER TABLE `product_picture`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_type`
--
ALTER TABLE `product_type`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `purchase_order`
--
ALTER TABLE `purchase_order`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quatation`
--
ALTER TABLE `quatation`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `relate_order_product`
--
ALTER TABLE `relate_order_product`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `solution`
--
ALTER TABLE `solution`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `solution_picture`
--
ALTER TABLE `solution_picture`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `inventory_stocks`
--
ALTER TABLE `inventory_stocks`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `link_program`
--
ALTER TABLE `link_program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `machine_schedules`
--
ALTER TABLE `machine_schedules`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `payment_order`
--
ALTER TABLE `payment_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product`
--
ALTER TABLE `product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `production_queues`
--
ALTER TABLE `production_queues`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_brand`
--
ALTER TABLE `product_brand`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `product_category`
--
ALTER TABLE `product_category`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=105;

--
-- AUTO_INCREMENT for table `product_picture`
--
ALTER TABLE `product_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=256;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `purchase_order`
--
ALTER TABLE `purchase_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `quatation`
--
ALTER TABLE `quatation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `relate_order_product`
--
ALTER TABLE `relate_order_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `solution`
--
ALTER TABLE `solution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `solution_picture`
--
ALTER TABLE `solution_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2290;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
