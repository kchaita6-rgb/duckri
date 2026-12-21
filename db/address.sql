-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (address — ข้อมูลวันที่ 13 ม.ค. 2024)
-- วัตถุประสงค์: โครงสร้างและข้อมูลที่อยู่จัดส่งของสมาชิกลูกค้า สำหรับกู้คืนหรืออ้างอิงเฉพาะตาราง
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2024 at 07:02 AM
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
(11, '', '', 6, '22/15 ถนนพหลโยธิน', 'ตำบลหลักหก อำเภอปากเกร็ด', 'นนทบุรี', 1120, '0', '2023-12-10 00:04:33', '2023-12-10 00:04:33');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `address`
--
ALTER TABLE `address`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `address`
--
ALTER TABLE `address`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
