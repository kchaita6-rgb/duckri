-- =====================================================================
-- ประเภทไฟล์: Dump แยกตาราง (users — ข้อมูลวันที่ 2 ธ.ค. 2023)
-- วัตถุประสงค์: โครงสร้างและข้อมูลผู้ใช้เดิม (ก่อนเพิ่มฟิลด์ backend_role, position, department_name)
-- ข้อควรระวัง: มีข้อมูลบัญชีผู้ใช้ ห้าม import ทับ Production โดยไม่ตรวจสอบก่อน
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 5.1.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 02, 2023 at 05:11 PM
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
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefix` varchar(32) COLLATE utf8mb4_unicode_ci NOT NULL,
  `firstname` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `surname` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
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
(3, 'dev_test', 'devtest@duckrider.co.th', '2023-12-02 15:50:39', '03ac674216f3e15c761ee1a5e255f067953623c8b388b4459e13f978d7c846f4', NULL, '', '', '', '', 3, 4, 1, '2023-12-02 15:50:39', '2023-12-02 15:50:39');

--
-- Indexes for dumped tables
--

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
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
