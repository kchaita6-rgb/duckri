-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (blog — ข้อมูลวันที่ 12 ธ.ค. 2023)
-- วัตถุประสงค์: โครงสร้างและข้อมูลบทความเดิมของเว็บไซต์ สำหรับกู้คืนหรืออ้างอิงเฉพาะตาราง
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Dec 12, 2023 at 04:11 PM
-- Server version: 5.7.39
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `duck2`
--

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
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `img` varchar(1024) COLLATE utf8_unicode_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Dumping data for table `blog`
--

INSERT INTO `blog` (`id`, `title`, `description`, `content`, `status`, `created_at`, `updated_at`, `img`) VALUES
(1, 'ELECTRICAL CONTROL & PROGRAMMING', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp1.jpg'),
(2, 'AUTOMATION MACHINE', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp2.jpg'),
(3, 'AUTOMATION MACHINE', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(4, 'AUTOMATION MACHINEx1', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(5, 'AUTOMATION MACHINEx2', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(6, 'AUTOMATION MACHINEx3', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg'),
(7, 'AUTOMATION MACHINEx4', 'เราคือผู้เชี่ยวชาญที่สามารถให้บริการในหลากหลายด้านของการออกแบบและควบคุมระบบเครื่องจักรต่างๆ อย่างมืออาชีพ ไม่ว่าจะเป็น PLC, SERVO MOTOR, MICROCONTROLLER, COMPUTER CONTROL, HMI หรือระบบหุ่นยนต์ และแม้กระทั้งวงจรแบบ Hard Wire อาทิเช่น วงจรรีเลย์ เรามีความเชี่ยวชาญในทุกรายละเอียด', '<p class=\"font_7 \">We are professional experts in designing and manufacturing custom automated machinery tailored to\r\n      the specific needs of clients across various industrial sectors. Our cutting-edge technology aims to enhance productivity, reduce error rates,\r\n      streamline processes, and elevate the overall efficiency of your industrial facility. When you consult with us, rest assured that your questions\r\n      and concerns will be addressed with utmost care and expertise..</p>', 0, '2023-12-10 15:40:07', '2023-12-10 15:39:06', 'pp3.jpg');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blog`
--
ALTER TABLE `blog`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blog`
--
ALTER TABLE `blog`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
