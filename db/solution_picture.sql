-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (solution_picture — ข้อมูลวันที่ 16 ธ.ค. 2023)
-- วัตถุประสงค์: โครงสร้างและข้อมูลรูปภาพประกอบโซลูชัน/เครื่องจักร สำหรับอ้างอิงเฉพาะตาราง
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2023 at 09:46 AM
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `solution_picture`
--
ALTER TABLE `solution_picture`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `solution_picture`
--
ALTER TABLE `solution_picture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
