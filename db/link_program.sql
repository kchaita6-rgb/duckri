-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (link_program — ข้อมูลวันที่ 13 ม.ค. 2024)
-- วัตถุประสงค์: โครงสร้างและข้อมูลลิงก์ดาวน์โหลดโปรแกรมหน้าเว็บ สำหรับกู้คืนหรืออ้างอิงเฉพาะตาราง
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 13, 2024 at 07:03 AM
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
(2, 'Ladder simulator (PLC) 2', 'https://play.google.com/store/apps/details?id=com.casdata.plcladdersimulator', 3, 0, '2023-12-26 13:40:46', '2023-12-26 13:40:46'),
(3, 'LabVIEW', 'https://en.wikipedia.org/wiki/LabVIEW', 2, 1, '2023-12-26 13:17:55', '2023-12-26 13:17:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `link_program`
--
ALTER TABLE `link_program`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `link_program`
--
ALTER TABLE `link_program`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
