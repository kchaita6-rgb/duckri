-- =====================================================================
-- ประเภทไฟล์: Full Database Dump / Backup เก่า (10 ธ.ค. 2023 — 19 ตาราง, ใช้ตาราง article แทน blog)
-- วัตถุประสงค์: เก็บไว้เป็นประวัติ/สำรองย้อนหลังเท่านั้น ไม่แนะนำให้นำไป import ทับ Production ปัจจุบัน
-- ข้อควรระวัง: มีคำสั่ง CREATE TABLE และข้อมูลเดิมครบชุด ตรวจสอบก่อนรันทุกครั้ง
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 10, 2023 at 04:21 PM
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
  `user_id` int(11) NOT NULL,
  `address1` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `address2` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `address3` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `postcode` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `address`
--

INSERT INTO `address` (`id`, `user_id`, `address1`, `address2`, `address3`, `postcode`, `created_at`, `updated_at`) VALUES
(9, 4, '57/2', 'ตำบล บางแก้ว อำเภอเมือง', 'สมุทรปราการ', 10540, '2023-12-09 23:56:39', '2023-12-09 23:56:39'),
(10, 5, '84/7 หมู่บ้าน สวนสนธิ', 'เขตลาดกระบัง', 'กรุงเทพมหานคร', 210, '2023-12-10 00:03:26', '2023-12-10 00:03:26'),
(11, 6, '22/15 ถนนพหลโยธิน', 'ตำบลหลักหก อำเภอปากเกร็ด', 'นนทบุรี', 1120, '2023-12-10 00:04:33', '2023-12-10 00:04:33');

-- --------------------------------------------------------

--
-- Table structure for table `article`
--

CREATE TABLE `article` (
  `id` int(11) NOT NULL,
  `title` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `desp_seo` text COLLATE utf8_unicode_ci NOT NULL COMMENT 'description SEO',
  `content` text COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL COMMENT '0=ระงับ,1=ปกติ',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `article_picture`
--

CREATE TABLE `article_picture` (
  `id` int(11) NOT NULL,
  `article_id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
(3, 11, 32, 6, 'High Power Igniter', 1, 'S7200A200-GHR', 520, 470, 'เครื่องมือและอุปกรณ์ในโรงงาน', 'High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้', 1, '2023-12-10 15:18:11', '2023-12-10 08:18:11'),
(4, 11, 30, 8, 'Temperature Sensor Ultra-Compact digital Radiation', 12, 'FTH50K', 700, 680, 'N/A', 'High Power Igniter คืออุปกรณ์ที่ใช้ในกระบวนการจุดไฟหรือการเริ่มต้นการเผาไหม้ที่ต้องการพลังงานมาก ๆ หรืออุปกรณ์ที่ต้องการการจุดไฟที่มีพลังงานสูง เช่น เติมน้ำมันหล่อเย็น ระบบจ่ายเชื้อเพลิงในอุตสาหกรรม หรือแม้กระทั่งในการทดสอบหรือทดลองกับวัสดุที่ต้องการการทดสอบแรงเผาผลาญที่สูง ๆ แบบไฮเปอร์เรจเทอร์เจน ตัวอุปกรณ์นี้มักจะใช้ไฟฟ้าเพื่อสร้างปลายของพลังงานสูงที่สามารถจุดไฟในสภาวะที่ยากลำบากได้', 1, '2023-12-10 07:27:33', '2023-12-10 07:27:33');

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
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
  `status` tinyint(4) NOT NULL COMMENT '0 = รอดำเนินการ,1=เสร็จสิ้น,2=ยกเลิก',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `relate_order_product`
--

CREATE TABLE `relate_order_product` (
  `id` int(11) NOT NULL,
  `purchase_order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `amount` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solution`
--

CREATE TABLE `solution` (
  `id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `price` float NOT NULL,
  `about` varchar(256) COLLATE utf8_unicode_ci NOT NULL,
  `description` text COLLATE utf8_unicode_ci NOT NULL,
  `status` tinyint(4) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solution_picture`
--

CREATE TABLE `solution_picture` (
  `id` int(11) NOT NULL,
  `solution_id` int(11) NOT NULL,
  `name` varchar(256) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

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
(1, 'addiydoeh', 'addiydoeh@gmail.com', '2023-12-02 15:31:20', '01fcc1c568c8c0fdecf8f67d72659c103ba99e1bf8b86baf20da72d4f9590507', NULL, 'นาย', 'รัชชานนท์', 'เสริมธนวิศาล', '0858025147', 3, 8, 1, '2023-12-02 15:31:20', '2023-12-02 15:31:20'),
(2, 'gameover', 'sornphet.p55555@gmail.com', '2023-12-02 15:35:35', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', NULL, 'นาย', 'ศรเพชร', 'พรมศร', '', 3, 8, 1, '2023-12-02 15:35:35', '2023-12-02 15:35:35'),
(3, 'dev_test', 'devtest@duckrider.co.th', '2023-12-02 15:50:39', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', NULL, '', '', '', '', 3, 4, 1, '2023-12-02 15:50:39', '2023-12-02 15:50:39'),
(4, '', 'customer1@gmail.com', '2023-12-09 07:10:15', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', NULL, 'นางสาว', 'วิภา', 'หัวใจดี', '0800000001', 1, 1, 1, '2023-12-09 07:10:15', '2023-12-09 23:26:20'),
(5, '', 'customer2@gmail.com', '2023-12-09 07:27:43', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', '', 'นาง', 'ชื่นชม', 'วรรณสรรพ', '0800000002', 1, 1, 1, '2023-12-09 07:28:18', '2023-12-09 09:14:46'),
(6, '', 'customer3@gmail.com', NULL, '860cc8c362748bdaec61db58b8346ab151427edae3d442b0959e81c67d67bd8c', NULL, 'นาย', 'สุภาพ', 'สุขสำราญ', '0800000003', 2, 1, 0, '2023-12-09 02:02:09', '2023-12-10 00:04:45');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `article_picture`
--
ALTER TABLE `article_picture`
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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `article`
--
ALTER TABLE `article`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `article_picture`
--
ALTER TABLE `article_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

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
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `product_type`
--
ALTER TABLE `product_type`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `purchase_order`
--
ALTER TABLE `purchase_order`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `quatation`
--
ALTER TABLE `quatation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `relate_order_product`
--
ALTER TABLE `relate_order_product`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `solution`
--
ALTER TABLE `solution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `solution_picture`
--
ALTER TABLE `solution_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
