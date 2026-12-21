-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (product_category — ข้อมูลวันที่ 10 ธ.ค. 2023)
-- วัตถุประสงค์: โครงสร้างและข้อมูลหมวดหมู่สินค้า สำหรับกู้คืนหรืออ้างอิงเฉพาะตาราง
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product_category`
--
ALTER TABLE `product_category`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product_category`
--
ALTER TABLE `product_category`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
