-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (product_brand — ข้อมูลวันที่ 10 ธ.ค. 2023)
-- วัตถุประสงค์: โครงสร้างและข้อมูลแบรนด์สินค้า สำหรับกู้คืนหรืออ้างอิงเฉพาะตาราง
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `product_brand`
--
ALTER TABLE `product_brand`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `product_brand`
--
ALTER TABLE `product_brand`
  MODIFY `id` tinyint(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
