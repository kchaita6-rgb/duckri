-- =====================================================================
-- ประเภทไฟล์: Full Database Dump / Backup (14 ม.ค. 2024 — 18 ตาราง)
-- วัตถุประสงค์: สำรองฐานข้อมูลช่วงกลางเดือน ม.ค. 2024 สำหรับอ้างอิงหรือกู้คืนย้อนหลัง
-- ข้อควรระวัง: ข้อมูลเก่ากว่า dump ปี 2026 ห้าม import ทับฐานข้อมูล Production
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 14, 2024 at 04:45 PM
-- Server version: 10.4.19-MariaDB
-- PHP Version: 7.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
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
  `postcode` int(11) NOT NULL,
  `phone` varchar(15) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `first_name`, `last_name`, `user_id`, `address1`, `address2`, `address3`, `postcode`, `phone`, `created_at`, `updated_at`) VALUES
(9, '', '', 4, '57/2', 'ตำบล บางแก้ว อำเภอเมือง', 'สมุทรปราการ', 10540, '0', '2023-12-09 23:56:39', '2023-12-09 23:56:39'),
(10, '', '', 5, '84/7 หมู่บ้าน สวนสนธิ', 'เขตลาดกระบัง', 'กรุงเทพมหานคร', 210, '0', '2023-12-10 00:03:26', '2023-12-10 00:03:26'),
(11, '', '', 6, '22/15 ถนนพหลโยธิน', 'ตำบลหลักหก อำเภอปากเกร็ด', 'นนทบุรี', 1120, '0', '2023-12-10 00:04:33', '2023-12-10 00:04:33'),
(12, 'สุรชัย', 'แสนสุข', 9, '123 หมู่ 45 ตำบลป่าแดด', 'อำเภอซอยน่าน', 'กรุงเทพมหานคร', 10280, '0874458541', '2024-01-13 06:14:28', '2024-01-13 06:14:28'),
(13, 'ณัฐพงศ์', 'ประมูล', 10, '456 หมู่ 78 ตำบลน้ำใส', 'เขาใหญ่', 'สวนดอก', 44586, '0844532168', '2024-01-13 06:38:56', '2024-01-13 06:38:56'),
(14, 'ณัฐกานต์', 'อัมพร', 11, '890 หมู่ 12 ตำบลสุขสวัสดิ์', 'สวนดอก', 'หลวง', 10286, '0812368785', '2024-01-13 06:57:15', '2024-01-13 06:57:15'),
(15, 'สุนทร', 'พรมมี', 12, '123 หมู่ 45 ตำบลน้ำใส', 'ปลายมาศ', 'สุรินทร์', 44520, '0953456789', '2024-01-13 15:10:01', '2024-01-13 15:10:01');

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
(1, 'ELECTRICAL CONTROL & PROGRAMMING', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \"><u><b>We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</b></u></p>', 1, '2023-12-10 15:40:07', '2023-12-26 14:33:45', '231226_213345_658ae449cb4f7.jpg'),
(2, 'AUTOMATION MACHINE', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp2.jpg'),
(3, 'AUTOMATION MACHINE', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(4, 'AUTOMATION MACHINEx1', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(5, 'AUTOMATION MACHINEx2', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(6, 'AUTOMATION MACHINEx3', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(8, 'test', 'test2', '<p><b><u>test3</u></b></p>', 1, '2023-12-26 14:08:11', '2023-12-26 14:08:11', '');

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
(2, 'Ladder simulator (PLC) 2', 'https://play.google.com/store/apps/details?id=com.casdata.plcladdersimulator', 3, 1, '2024-01-13 07:04:04', '2024-01-13 07:04:04'),
(3, 'LabVIEW', 'https://en.wikipedia.org/wiki/LabVIEW', 1, 1, '2024-01-13 07:03:07', '2024-01-13 07:03:07'),
(5, 'Modbus Poll', 'https://www.modbustools.com/modbus_poll.html', 2, 1, '2024-01-13 18:07:50', '2024-01-13 18:07:50');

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
(3, 11, 32, 6, 'High Power Igniter', 1, 'S7200A200-GHR', 520, 480, 'เครื่องมือและอุปกรณ์ในโรงงาน', 'High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้', 1, '2023-12-11 17:37:21', '2023-12-11 10:37:21'),
(4, 11, 30, 8, 'Temperature Sensor Ultra-Compact digital Radiation', 12, 'FTH50K', 700, 690, 'N/A', 'High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้', 1, '2023-12-11 17:38:06', '2023-12-11 10:38:06');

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
(46, 'RS');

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
(12, 8, 'HMI'),
(13, 8, 'PLC'),
(14, 8, 'Collaborative Robots'),
(15, 8, 'IOT'),
(16, 8, 'Servo / Stepping /Invertor'),
(17, 8, 'Mobile Robots'),
(18, 8, 'Cable'),
(19, 9, 'นิวเมติกส์ pneumatic'),
(20, 9, 'เครื่องมือเสริม CNC'),
(21, 9, 'เครื่องลับ tools'),
(22, 9, 'อุปกรณ์การวัด'),
(23, 9, 'เครื่องมือเครื่องจักร machining tools'),
(24, 10, 'Circuit breaker'),
(25, 10, 'Switch/Lamp'),
(26, 10, 'Electronice'),
(27, 10, 'Power Supply'),
(28, 10, 'Relay'),
(29, 10, 'อื่นๆ'),
(30, 11, 'Photo Sensor'),
(31, 11, 'Proximity'),
(32, 11, 'Limit switch'),
(33, 11, 'Safety Sensor'),
(34, 11, 'Noise filter'),
(35, 11, 'Temp sensor'),
(36, 11, 'Flow sensor'),
(37, 12, 'ดอกสว่าน'),
(38, 12, 'ด้ามกลึง'),
(39, 12, 'เม็ดมีด'),
(40, 12, 'ด้ามกัด'),
(41, 12, 'ดอกกัด'),
(42, 12, 'ดอกต๊าป'),
(43, 12, 'คัตเตอร์/หัวกัดปาดหน้า'),
(44, 12, 'เซาะร่อง/ตัด/ทำเกลียว'),
(45, 12, 'รีมเมอร์'),
(46, 12, 'ดอกลบคม/ขยายรู'),
(47, 12, 'ดอกนำศูนย์'),
(48, 12, 'ใบเลื่อย'),
(49, 12, 'หินสำหรับแท่นเจีย');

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
(12, 3, 2, '231211_163608_65773a7861e9a.png'),
(14, 3, 2, '231211_163608_65773a78a7b10.png'),
(17, 3, 1, '231211_173654_657748b633fd4.png'),
(18, 3, 1, '231211_173655_657748b761e96.png'),
(19, 3, 2, '231211_173704_657748c039080.png'),
(20, 4, 1, '231211_173748_657748ec2309c.png'),
(21, 4, 1, '231211_173748_657748ec4ad03.png'),
(22, 4, 1, '231211_173748_657748ec6b4d2.png'),
(23, 4, 1, '231211_173748_657748ec8e5e7.png'),
(24, 4, 1, '231211_173748_657748ecb089e.png'),
(25, 4, 2, '231211_173758_657748f6aa74d.png'),
(26, 4, 2, '231211_173758_657748f6d0005.png');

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
(8, 'ระบบอัตโนมัติ'),
(9, 'ระบบเครื่องจักร'),
(10, 'เครื่องมือและอุปกรณ์ในโรงงาน'),
(11, 'Sensor & Vision'),
(12, 'เครื่องมือเครื่องจักร machining tools');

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
  `postcode` tinyint(5) NOT NULL,
  `phone` varchar(12) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `sub_total` float NOT NULL,
  `vat` float NOT NULL,
  `total_cost` float NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '(0=ออเดอร์ใหม่,1=ชำระเงินเสร็จสิ้น,2=เตรียมสินค้า,3=จัดส่งแล้ว,4=ยกเลิก)',
  `staff_id` int(11) NOT NULL,
  `img_pay_slip` varchar(512) COLLATE utf8_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `purchase_order`
--

INSERT INTO `purchase_order` (`id`, `user_id`, `order_number`, `first_name`, `last_name`, `address1`, `address2`, `address3`, `postcode`, `phone`, `email`, `sub_total`, `vat`, `total_cost`, `status`, `staff_id`, `img_pay_slip`, `created_at`, `updated_at`) VALUES
(1, 9, '', 'สุรชัย', 'แสนสุข', '123 หมู่ 45 ตำบลป่าแดด', 'อำเภอซอยน่าน', 'นนทบุรี', 127, '0874458541', 'customer4@gmail.com', 1650, 115.5, 1765.5, 3, 0, '', '2023-12-12 16:26:19', '2024-01-13 15:14:44'),
(2, 10, '', 'ณัฐพงศ์', 'ประมูล', '456 หมู่ 78 ตำบลน้ำใส', 'เขาใหญ่', 'สวนดอก', 127, '0844532168', 'customer5@gmail.com', 690, 48.3, 738.3, 1, 0, '', '2024-01-12 10:50:26', '2024-01-13 10:50:26'),
(3, 11, '', 'ณัฐกานต์', 'อัมพร', '890 หมู่ 12 ตำบลสุขสวัสดิ์', 'สวนดอก', 'หลวง', 127, '0812368785', 'customer6@gmail.com', 1650, 115.5, 1765.5, 3, 0, '', '2024-01-13 15:17:45', '2024-01-13 15:17:45'),
(4, 12, '', 'สุนทร', 'พรมมี', '123 หมู่ 45 ตำบลน้ำใส', 'ปลายมาศ', 'สุรินทร์', 127, '0953456789', 'customer7@gmail.com', 3360, 235.2, 3595.2, 2, 0, '4_240114_010549_65a2d0fd47026.png', '2024-01-13 18:08:27', '2024-01-13 18:08:27'),
(5, 12, '', 'สุนทร', 'พรมมี', '123 หมู่ 45 ตำบลน้ำใส', 'ปลายมาศ', 'สุรินทร์', 127, '0953456789', 'customer7@gmail.com', 3450, 241.5, 3691.5, 3, 0, '', '2024-01-13 15:30:43', '2024-01-13 15:30:43');

-- --------------------------------------------------------

--
-- Table structure for table `quatation`
--

CREATE TABLE `quatation` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `email` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `solution_id` int(11) NOT NULL,
  `detail` text COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '0 = รอดำเนินการ,1=เสร็จสิ้น,2=ยกเลิก',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `quatation`
--

INSERT INTO `quatation` (`id`, `user_id`, `name`, `email`, `solution_id`, `detail`, `status`, `created_at`, `updated_at`) VALUES
(1, 0, 'พระราม ทวีสุข', 'customer6@gmail.com', 4, '', 1, '2024-01-13 11:06:27', '2024-01-13 11:06:27'),
(2, 0, 'สุรพงษ์ ดีใจ', 'customer3@gmail.com', 5, '', 1, '2024-01-13 11:07:59', '2024-01-13 11:07:59'),
(3, 0, 'สุนทร พรมมี', 'customer7@gmail.com', 1, 'test', 0, '2024-01-13 18:10:58', '2024-01-13 18:10:58');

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
(1, 1, 3, 2, 690),
(2, 1, 4, 1, 480),
(3, 2, 4, 1, 690),
(4, 3, 4, 1, 690),
(5, 3, 3, 2, 480),
(6, 4, 3, 7, 480),
(7, 5, 4, 5, 690);

-- --------------------------------------------------------

--
-- Table structure for table `solution`
--

CREATE TABLE `solution` (
  `id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `price` float NOT NULL,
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
(1, 'AUTO BRAZING', 120000, 'เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI และควบคุมตำแหน่งด้วย SERVO MOTOR ละยังสามารถตรวจวัดอุณหภูมิเพื่อป้อนลวดได้ในเวลาที่เหมาะสมได้', '<p style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 23px; margin-left: 0px; padding: 0px; border: 0px; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-stretch: normal; font-size: 18px; line-height: 25px; font-family: poppins; vertical-align: baseline; color: rgb(0, 0, 0);\"><span style=\"box-sizing: inherit; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-optical-sizing: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; font-weight: 600 !important;\">A.I.Technology</span>&nbsp;จึงได้รับความไว้วางใจจากอุตสาหกรรมชั้นนําทั้งในและต่างประเทศ ให้เป็นผู้ออกแบบสร้างระบบการผลิตเครื่องจักรอัตโนมัติ และระบบหุ่นยนต์ (Robot) อาทิ อุตสาหกรรมรถยนต์และชิ้นส่วนยานยนต์ อุตสาหกรรมก่อสร้าง อุตสาหกรรมอาหาร รวมไปถึงสินค้าอุปโภคและบริโภคต่าง ๆ ทําให้เราก้าวขึ้นมาเป็นผู้นําในการออกแบบ และพัฒนาระบบการผลิตของ&nbsp;</p><p style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 23px; margin-left: 0px; padding: 0px; border: 0px; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-stretch: normal; font-size: 18px; line-height: 25px; font-family: poppins; vertical-align: baseline;\"><span style=\"box-sizing: inherit; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-optical-sizing: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; font-weight: 600 !important; background-color: rgb(255, 255, 255);\"><font color=\"#0000ff\" style=\"\">Factory Automation&nbsp;</font></span><font color=\"#ff0000\"><u>ในประเทศไทย&nbsp;</u></font></p><p style=\"box-sizing: inherit; margin-right: 0px; margin-bottom: 23px; margin-left: 0px; padding: 0px; border: 0px; font-variant-numeric: normal; font-variant-east-asian: normal; font-variant-alternates: normal; font-kerning: auto; font-optical-sizing: auto; font-feature-settings: normal; font-variation-settings: normal; font-variant-position: normal; font-stretch: normal; font-size: 18px; line-height: 25px; font-family: poppins; vertical-align: baseline; color: rgb(0, 0, 0);\"><span style=\"box-sizing: inherit; margin: 0px; padding: 0px; border: 0px; font-style: inherit; font-variant: inherit; font-stretch: inherit; font-size: inherit; line-height: inherit; font-optical-sizing: inherit; font-kerning: inherit; font-feature-settings: inherit; font-variation-settings: inherit; vertical-align: baseline; font-weight: 600 !important;\">Turnkey Production Lines สำหรับรถยนต์และชิ้นส่วนยานยนต์</span><br style=\"box-sizing: inherit;\">A.I.Technology มีความเชี่ยวชาญเป็นพิเศษ ในอุตสาหกรรมรถยนต์ และชิ้นส่วนยานยนต์ ด้วยผลงานการสร้างไลน์เครื่องจักรอัตโนมัติต่อเนื่อง (Turnkey Production Lines) เช่น</p>', 1, '2023-12-16 08:44:58', '2023-12-16 08:44:12'),
(2, 'MINI MODULE SYSTEM TRAINING KIT', 0, 'ชุดฝึกจำลองการผลิตอัตโนมัติในอุตสาหกรรม ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer และอื่นๆ', '<p class=\"\">&lt;img src=\"https://i.ibb.co/w4dyxy7/S-6225979-0.jpg\" alt=\"S-6225979-0\" border=\"0\" /&gt;</p>', 1, '2023-12-16 07:53:39', '2023-12-16 07:53:39'),
(3, 'SMART MODULE SYSTEM TRAINING KIT', 0, 'ชุดจำลองการผลิตอัตโนมัติและการควบคุมทางไกล ที่สามารถฝึกการเขียน PLC เพื่อสั่งงานกระบอกสูบ มอเตอร์ไฟฟ้ากระแสตรง lamp buzzer ที่สามรถควบคุมระยะไกล และอื่นๆ', '-', 1, '2023-12-16 06:23:50', '2023-12-10 01:44:19'),
(4, 'ROBOT/COBOT STAND', 0, 'Robot Stand Cobot Stand is easy to use, can be used in a variety of ways, can be adjusted up and down, can move around, heavy and stable, smooth wheels, easy to move, complete set, ready to use, good price. โรบอทสแตน โคบอทสแตน ใช้งานง่าย ใช้งานได้หลากหลาย ปรับขึ้นลง ขยับได้รอบ หนักมั่นคง ล้อลื่น เคลื่อนย้ายง่าย ครบชุด พร้อมใช้งาน', '-', 1, '2023-12-16 06:23:52', '2023-12-10 01:46:13'),
(5, 'AUTO BRAZZING 3 WAY', 0, 'เครื่องเชื่อมอัตโนมัติ ที่มีความแม่นยำในการปรับค่า แก๊ส ออกซิเจน ไนโตรเจร ผ่านหน้าจอ HMI ที่สามารถเชื่อมพร้อมกัน3ช่องทาง', '-', 1, '2023-12-16 08:04:11', '2023-12-16 08:04:11');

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
(17, 5, '231216_154611_657d63d3e8a69.png');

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
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `prefix`, `firstname`, `surname`, `phone`, `level`, `user_type`, `status`, `created_at`, `updated_at`) VALUES
(1, 'addiydoeh', 'addiydoeh2@gmail.com', '2023-12-02 15:31:20', '01fcc1c568c8c0fdecf8f67d72659c103ba99e1bf8b86baf20da72d4f9590507', NULL, 'นาย', 'รัชชานนท์', 'เสริมธนวิศาล', '0858025147', 3, 8, 1, '2023-12-02 15:31:20', '2023-12-02 15:31:20'),
(2, 'gameover', 'sornphet.p55555@gmail.com', '2023-12-02 15:35:35', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', NULL, 'นาย', 'ศรเพชร', 'พรมศร', '', 3, 8, 1, '2023-12-02 15:35:35', '2023-12-02 15:35:35'),
(3, 'dev_test', 'devtest@duckrider.co.th', '2023-12-02 15:50:39', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', NULL, '', '', '', '', 3, 4, 1, '2023-12-02 15:50:39', '2023-12-02 15:50:39'),
(4, '', 'customer1@gmail.com', '2023-12-09 07:10:15', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', NULL, 'นางสาว', 'วิภา', 'หัวใจดี', '0800000001', 1, 1, 1, '2023-12-09 07:10:15', '2023-12-09 23:26:20'),
(5, '', 'customer2@gmail.com', '2023-12-09 07:27:43', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', '', 'นาง', 'ชื่นชม', 'วรรณสรรพ', '0800000002', 1, 1, 1, '2023-12-09 07:28:18', '2023-12-09 09:14:46'),
(6, '', 'customer3@gmail.com', NULL, '860cc8c362748bdaec61db58b8346ab151427edae3d442b0959e81c67d67bd8c', NULL, 'นาย', 'สุภาพ', 'สุขสำราญ', '0800000003', 2, 1, 0, '2023-12-09 02:02:09', '2023-12-10 00:04:45'),
(9, '', 'customer4@gmail.com', NULL, 'dcb1a7f806efd763a3cb60469da4a20721ad31ce5003686f3cf685d7fb23eea9', NULL, '', '', '', '0874458541', 1, 1, 1, '2024-01-13 06:14:28', '2024-01-13 06:14:28'),
(10, '', 'customer5@gmail.com', NULL, 'dcb1a7f806efd763a3cb60469da4a20721ad31ce5003686f3cf685d7fb23eea9', NULL, 'นาย', '', '', '0844532168', 3, 1, 1, '2024-01-13 06:38:56', '2024-01-13 07:03:33'),
(11, '', 'customer6@gmail.com', NULL, 'dcb1a7f806efd763a3cb60469da4a20721ad31ce5003686f3cf685d7fb23eea9', NULL, '', '', '', '0844578663', 1, 1, 1, '2024-01-13 06:46:23', '2024-01-13 06:46:23'),
(12, '', 'customer7@gmail.com', NULL, 'dcb1a7f806efd763a3cb60469da4a20721ad31ce5003686f3cf685d7fb23eea9', NULL, 'นาย', 'สุนทร', 'พรมมี', '0953456789', 3, 1, 1, '2024-01-13 15:10:01', '2024-01-13 18:07:05'),
(13, '', 'customer8@gmail.com', NULL, 'dcb1a7f806efd763a3cb60469da4a20721ad31ce5003686f3cf685d7fb23eea9', NULL, '', '', '', '0800000004', 1, 0, 1, '2024-01-14 14:58:56', '2024-01-14 14:58:56'),
(14, '', 'addiydoeh@gmail.com', NULL, 'dcb1a7f806efd763a3cb60469da4a20721ad31ce5003686f3cf685d7fb23eea9', NULL, '', '', '', '0800000003', 1, 0, 1, '2024-01-14 15:37:00', '2024-01-14 15:37:00');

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
-- Indexes for table `link_program`
--
ALTER TABLE `link_program`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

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
-- AUTO_INCREMENT for table `link_program`
--
ALTER TABLE `link_program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `product_brand`
--
ALTER TABLE `product_brand`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `product_category`
--
ALTER TABLE `product_category`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `product_picture`
--
ALTER TABLE `product_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `purchase_order`
--
ALTER TABLE `purchase_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `quatation`
--
ALTER TABLE `quatation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `relate_order_product`
--
ALTER TABLE `relate_order_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `solution`
--
ALTER TABLE `solution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `solution_picture`
--
ALTER TABLE `solution_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
