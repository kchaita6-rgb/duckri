-- =====================================================================
-- ประเภทไฟล์: Partial Dump / สำรองเฉพาะตาราง users (19 ต.ค. 2026 — มีเพียง 1 ตาราง)
-- วัตถุประสงค์: สำรองข้อมูลผู้ใช้งานจากเครื่องเซิร์ฟเวอร์ (ไม่ใช่ Full Dump ทั้งฐานข้อมูล)
-- ข้อควรระวัง: ระวังอย่าสับสนกับไฟล์ Full Dump หาก import จะกระทบตาราง users เท่านั้น
-- =====================================================================
-- phpMyAdmin SQL Dump
-- version 4.9.7
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Oct 19, 2026 at 01:33 PM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 7.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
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
  `email_verify` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `email_verified_at`, `password`, `remember_token`, `prefix`, `firstname`, `surname`, `phone`, `level`, `user_type`, `status`, `email_verify`, `created_at`, `updated_at`) VALUES
(1, 'addiydoeh', 'addiydoeh2@gmail.com', '2023-12-02 15:31:20', '01fcc1c568c8c0fdecf8f67d72659c103ba99e1bf8b86baf20da72d4f9590507', NULL, '', '', '', '', 3, 8, 1, 1, '2023-12-02 15:31:20', '2023-12-02 15:31:20'),
(2, 'gameover', 'sornphet.p555552@gmail.com', '2023-12-02 15:35:35', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', NULL, '', '', '', '', 3, 8, 1, 1, '2023-12-02 15:35:35', '2023-12-02 15:35:35'),
(3, 'dev_test', 'devtest@duckrider.co.th', '2023-12-02 15:50:39', 'b03ddf3ca2e714a6548e7495e2a03f5e824eaac9837cd7f159c67b90fb4b7342', NULL, '', '', '', '', 3, 4, 1, 1, '2023-12-02 15:50:39', '2024-03-05 16:28:52'),
(2032, 'Apichai', 'Apichai@duckriders.co.th', '2024-03-09 15:50:39', 'e9b55cb7699336921597f96d17969eb92e41f70936724c8e45f2ab644427c012', NULL, '', '', '', '', 3, 4, 1, 1, '2024-03-09 15:50:39', '2024-03-18 09:18:10'),
(2033, 'Duckriders_social', 'Duckriders.social@gmail.com', '2024-03-09 15:50:39', 'bc636f31e6c155e1f81b4efcc0b963dd8bdfab20303c3b9e0a9eddec74deafaf', NULL, '', '', '', '', 3, 4, 1, 1, '2024-03-09 15:50:39', '2024-03-18 09:17:35'),
(2034, 'Center', 'Center@duckriders.co.th', '2024-03-09 15:50:39', '74a698f517e48ff1e61b56bb07dc4b6e2201a8a326fd862c19693ded3a56c0c8', NULL, '', 'Kitti', 'Chaita', '0947950929', 3, 4, 1, 1, '2024-03-09 15:50:39', '2026-10-19 06:25:58'),
(2035, 'Admin', 'Admin@duckriders.co.th', '2024-03-09 15:50:39', 'b03ddf3ca2e714a6548e7495e2a03f5e824eaac9837cd7f159c67b90fb4b7342', NULL, '', '', '', '', 3, 4, 1, 1, '2024-03-09 15:50:39', '2024-03-08 17:05:13'),
(2264, '', 'siriphong.ki@mail.wu.ac.th', NULL, '8d9f5cb0d3a876b23f8ea8b5432ed62447263e0a85aed58ebf03e2674a2fd347', 'df8da6da2eb580013181a8199bda5a6e', '', '', '', '0622139172', 1, 1, 0, 1, '2024-03-16 02:34:58', '2024-03-16 02:34:58'),
(2265, '', 'siriphong.kt@hotmail.com', NULL, '6978290c6b99d25b7351771cc14ac56432865f5fdaa1be9b5ae8474c10efbb38', NULL, '', '', '', '0622139172', 1, 1, 1, 1, '2024-03-16 02:43:38', '2024-03-16 02:43:38'),
(2266, '', 'siriphong.kt@gmail.com', NULL, 'a30f4e44e650c7333058d3034f454215a92967be77f778f5227f5f599f2d79e8', NULL, '', 'test', 'tse', '0622139172', 1, 1, 1, 1, '2024-03-18 08:29:24', '2024-03-18 08:29:41'),
(2267, '', 'testdataesp32@gmail.com', NULL, 'a30f4e44e650c7333058d3034f454215a92967be77f778f5227f5f599f2d79e8', NULL, '', '', '', 'to', 1, 1, 1, 1, '2024-03-18 08:31:05', '2024-03-18 08:31:05'),
(2268, '', 'duckriders.ananchai@gmail.com', NULL, '677204422c37326db8d152521eb67a88fe9cdf19ceb36468823645ae5151456e', NULL, '', '', '', '+6698725626', 1, 1, 1, 1, '2024-03-18 08:43:55', '2024-03-18 08:43:55'),
(2269, '', 'treeananchai@gmail.com', '2024-05-13 07:45:10', 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', 'c716b2d9993709ce2b9e3bdf1d325d6b', 'นาย', 'อนันต์ชัย', 'งามเกตุสุข', '0987256264', 3, 1, 1, 1, '2024-03-18 08:46:24', '2024-05-13 08:19:43'),
(2271, '', 'ananchai@duckriders.co.th', NULL, '74a698f517e48ff1e61b56bb07dc4b6e2201a8a326fd862c19693ded3a56c0c8', NULL, 'นาย', '', '', '0987256264', 3, 1, 1, 1, '2024-03-23 05:34:07', '2024-03-23 05:53:38'),
(2272, '', 'qweqweqw@weqwe', NULL, '0d1ea4c256cd50a2a7ccbfd22b3d9959f6fd30bd840b9ff3c7c65ee4e21df06d', '39e1867053c8f0141708d68258519567', '', '', '', '0147852369', 1, 1, 0, 1, '2024-03-23 05:51:24', '2024-03-23 05:51:24'),
(2273, '', 'weerapongsingnoi@gmail.com', NULL, 'd6b57c3ce9bbd150d8cdf87cb81ce9a8424ab689ed9ec2f346bc0fcfeb9f1ec9', 'b12fcc78935932c19cfae04111d806e0', 'นาย', '', '', '0820142294', 1, 1, 1, 1, '2024-03-23 07:51:44', '2024-03-23 08:12:36'),
(2275, '', 'tecondoo96@gmail.com', NULL, '24719821609efe2058d37239e4595a18dd2a3bca8c71cf382d32b4f69c007608', 'd8f6b8a51c7b834c0a683d1f882abb74', 'นาย', '', '', '0820142294', 1, 1, 1, 1, '2024-03-23 07:59:46', '2024-03-23 08:35:23'),
(2276, '', 'addiydoeh@gmail.com', '2024-04-16 17:04:40', '01fcc1c568c8c0fdecf8f67d72659c103ba99e1bf8b86baf20da72d4f9590507', 'feaebe2b15df74e2d7daac96554741ab', 'นาย', 'สมหมาย', 'ภานพ', '0858025147', 1, 1, 1, 0, '2024-04-16 17:03:05', '2024-05-05 17:26:17'),
(2279, '', 'treecms00@gmail.com', NULL, 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', '52ab046aba55e146fd4acf5922e9108e', '', '', '', '0987256264', 1, 1, 0, 0, '2024-05-13 07:28:20', '2024-05-13 07:28:20'),
(2282, '', 'treeananchai@hotmail.co.th', '2024-06-05 10:09:44', 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', '0d63344d2d1053c35d1ec2225be0b5a9', '', '', '', '0987256264', 1, 1, 0, 0, '2024-05-13 07:54:29', '2024-06-05 10:09:44'),
(2283, '', 'treeananchai@hotmail.com', NULL, 'f8b55723d49713ccebde8ee52401c1e94eca8dd74d9004619023b0ba5677d7a8', '584e0824265463574f9650d34b6642ae', '', '', '', '0987256264', 1, 1, 0, 0, '2024-05-13 08:10:26', '2024-05-13 08:10:26'),
(2284, '', 'louratug@mail.ru', NULL, 'a213326128f6d5d9935ebaa2521a6c959467db0094381e7c58cf777ed8033366', 'acbcf9e8b317de072feebb44874bf111', '', '', '', '8529331374', 1, 1, 0, 0, '2025-05-16 11:57:54', '2025-05-16 11:57:54'),
(2285, '', '002xrumer@sitesseo.site', NULL, '2d3ab56c9b58a26d6568688fb862c2d53258fb85cbb3308ee031e11f3ce2896d', 'abdbeefd53d8f9a716ef08f5913fbcd6', '', '', '', '8557935265', 1, 1, 0, 0, '2025-07-05 17:57:20', '2025-07-05 17:57:20'),
(2286, '', 'pancras_3547@nolettersbox.com', NULL, '773039189170dff4f889901fafb31e26f22d5cb399d0fc4197fc2bc2a6d0d681', '9d2801d665f26a8653c739b09e5ed6e3', '', '', '', '8329927884', 1, 1, 0, 0, '2026-08-31 21:13:10', '2026-08-31 21:13:10'),
(2287, '', 'ingebert552253@nolettersbox.com', NULL, '773039189170dff4f889901fafb31e26f22d5cb399d0fc4197fc2bc2a6d0d681', 'ed2878b92495a08b5032c545a5610a07', '', '', '', '8195191998', 1, 1, 0, 0, '2026-10-10 18:33:25', '2026-10-10 18:33:25'),
(2288, '', 'gerzson213989@notboxletters.com', NULL, '773039189170dff4f889901fafb31e26f22d5cb399d0fc4197fc2bc2a6d0d681', 'ceb6457dcf1bde89e00fe0a05744f54a', '', '', '', '8778428934', 1, 1, 0, 0, '2026-10-12 10:07:00', '2026-10-12 10:07:00'),
(2289, '', 'sgtkchayta@gmail.com', NULL, '5820d01702e0da49b1b9ffaf7f30c32144e1e213481bea7fd2ba8aacf1e1a3f1', '30c3f4eeccac7a6f7d5e348a60ccea4f', '', '', '', '0643124573', 1, 1, 1, 1, '2026-10-18 11:07:53', '2026-10-18 11:08:41');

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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2290;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
