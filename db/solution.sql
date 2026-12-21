-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (solution — ข้อมูลวันที่ 16 ธ.ค. 2023)
-- วัตถุประสงค์: โครงสร้างและข้อมูลโซลูชัน/เครื่องจักรเดิม (หมายเหตุ: ข้อมูล 1-5 ฉบับปรับปรุงดูที่ fix_solutions_1_to_5.sql)
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2023 at 09:47 AM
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `solution`
--
ALTER TABLE `solution`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `solution`
--
ALTER TABLE `solution`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
