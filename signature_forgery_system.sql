-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2026 at 01:50 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `signature_forgery_system`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `staff_id` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `email`, `staff_id`) VALUES
(1, 'Rameen', 'R@meen!123', 'rameensaqib21@gmail.com', 'ARA-BNK-001'),
(2, 'Anum', 'A#num@456', 'fatimaanum048@gmail.com', 'ARA-BNK-002'),
(3, 'Arooba', 'Ar00b@CS789', 'aroobahanifcs.22@gmail.com', 'ARA-BNK-003');

-- --------------------------------------------------------

--
-- Table structure for table `reference_signatures`
--

CREATE TABLE `reference_signatures` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `signature_image` varchar(255) NOT NULL,
  `uploaded_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reference_signatures`
--

INSERT INTO `reference_signatures` (`id`, `user_id`, `signature_image`, `uploaded_at`) VALUES
(6, 15, 'uploads/reference_signatures/1752847557_u15_ref_0.png', '2025-07-18 19:05:57'),
(7, 15, 'uploads/reference_signatures/1752847557_u15_ref_1.png', '2025-07-18 19:05:57'),
(8, 15, 'uploads/reference_signatures/1752847557_u15_ref_2.png', '2025-07-18 19:05:57'),
(9, 15, 'uploads/reference_signatures/1752847557_u15_ref_3.png', '2025-07-18 19:05:57'),
(10, 15, 'uploads/reference_signatures/1752847573_u15_ref_0.png', '2025-07-18 19:06:13'),
(11, 15, 'uploads/reference_signatures/1752847573_u15_ref_1.png', '2025-07-18 19:06:13'),
(12, 15, 'uploads/reference_signatures/1752847573_u15_ref_2.png', '2025-07-18 19:06:13'),
(13, 15, 'uploads/reference_signatures/1752847573_u15_ref_3.png', '2025-07-18 19:06:13'),
(14, 15, 'uploads/reference_signatures/1752847573_u15_ref_4.png', '2025-07-18 19:06:13');

-- --------------------------------------------------------

--
-- Table structure for table `signature_records`
--

CREATE TABLE `signature_records` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `signature_image` varchar(255) DEFAULT NULL,
  `verification_result` varchar(50) DEFAULT NULL,
  `uploaded_at` datetime DEFAULT NULL,
  `verified_by` int(11) DEFAULT NULL,
  `verified_at` datetime DEFAULT NULL,
  `doc_type` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `signature_records`
--

INSERT INTO `signature_records` (`id`, `user_id`, `signature_image`, `verification_result`, `uploaded_at`, `verified_by`, `verified_at`, `doc_type`) VALUES
(12, 1, 'signatures/1769684348_ref_1_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(13, 1, 'signatures/1769684348_ref_1_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(14, 1, 'signatures/1769684348_ref_1_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(15, 1, 'signatures/1769684348_ref_1_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(16, 1, 'signatures/1769684348_ref_1_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(17, 1, 'signatures/1769684348_ref_1_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(18, 1, 'uploads/1769684366_check_1.png', 'Genuine', NULL, 1, '2026-01-29 12:03:26', 'test'),
(19, 1, 'uploads/1769684637_check_1.png', 'Forged', NULL, 1, '2026-01-29 12:04:28', 'test'),
(20, 2, 'signatures/1769686440_ref_2_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(21, 2, 'signatures/1769686440_ref_2_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(22, 2, 'signatures/1769686440_ref_2_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(23, 2, 'signatures/1769686440_ref_2_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(24, 2, 'signatures/1769686440_ref_2_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(25, 2, 'signatures/1769686440_ref_2_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(26, 2, 'signatures/1769686440_ref_2_6.png', 'Pending', NULL, NULL, NULL, 'reference'),
(27, 2, 'signatures/1769686440_ref_2_7.png', 'Pending', NULL, NULL, NULL, 'reference'),
(28, 2, 'signatures/1769686440_ref_2_8.png', 'Pending', NULL, NULL, NULL, 'reference'),
(29, 2, 'signatures/1769686440_ref_2_9.png', 'Pending', NULL, NULL, NULL, 'reference'),
(30, 2, 'signatures/1769686440_ref_2_10.png', 'Pending', NULL, NULL, NULL, 'reference'),
(31, 2, 'signatures/1769686440_ref_2_11.png', 'Pending', NULL, NULL, NULL, 'reference'),
(32, 2, 'signatures/1769686440_ref_2_12.png', 'Pending', NULL, NULL, NULL, 'reference'),
(33, 2, 'signatures/1769686440_ref_2_13.png', 'Pending', NULL, NULL, NULL, 'reference'),
(34, 2, 'signatures/1769686440_ref_2_14.png', 'Pending', NULL, NULL, NULL, 'reference'),
(35, 2, 'signatures/1769686440_ref_2_15.png', 'Pending', NULL, NULL, NULL, 'reference'),
(36, 2, 'signatures/1769686440_ref_2_16.png', 'Pending', NULL, NULL, NULL, 'reference'),
(37, 2, 'signatures/1769686440_ref_2_17.png', 'Pending', NULL, NULL, NULL, 'reference'),
(38, 2, 'signatures/1769686440_ref_2_18.png', 'Pending', NULL, NULL, NULL, 'reference'),
(39, 2, 'signatures/1769686440_ref_2_19.png', 'Pending', NULL, NULL, NULL, 'reference'),
(40, 2, 'uploads/1769686449_check_2.png', 'Genuine', NULL, 1, '2026-01-29 12:34:50', 'test'),
(41, 2, 'uploads/1769686510_check_2.png', 'Forged', NULL, 1, '2026-01-29 12:35:43', 'test'),
(43, 3, 'signatures/1769687208_ref_3_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(44, 3, 'signatures/1769687208_ref_3_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(45, 3, 'signatures/1769687208_ref_3_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(46, 3, 'signatures/1769687208_ref_3_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(47, 3, 'signatures/1769687208_ref_3_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(48, 3, 'signatures/1769687208_ref_3_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(50, 3, 'uploads/1769687238_check_3.png', 'Forged', NULL, 1, '2026-01-29 12:49:31', 'test'),
(53, 3, 'signatures/1769687572_ref_3_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(54, 3, 'signatures/1769687572_ref_3_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(55, 3, 'signatures/1769687573_ref_3_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(56, 3, 'signatures/1769687573_ref_3_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(57, 3, 'signatures/1769687573_ref_3_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(58, 3, 'signatures/1769687573_ref_3_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(59, 3, 'signatures/1769687573_ref_3_6.png', 'Pending', NULL, NULL, NULL, 'reference'),
(60, 3, 'signatures/1769687573_ref_3_7.png', 'Pending', NULL, NULL, NULL, 'reference'),
(61, 3, 'signatures/1769687573_ref_3_8.png', 'Pending', NULL, NULL, NULL, 'reference'),
(62, 3, 'signatures/1769687573_ref_3_9.png', 'Pending', NULL, NULL, NULL, 'reference'),
(63, 3, 'signatures/1769687573_ref_3_10.png', 'Pending', NULL, NULL, NULL, 'reference'),
(64, 3, 'signatures/1769687573_ref_3_11.png', 'Pending', NULL, NULL, NULL, 'reference'),
(65, 3, 'signatures/1769687573_ref_3_12.png', 'Pending', NULL, NULL, NULL, 'reference'),
(66, 3, 'signatures/1769687573_ref_3_13.png', 'Pending', NULL, NULL, NULL, 'reference'),
(67, 3, 'signatures/1769687573_ref_3_14.png', 'Pending', NULL, NULL, NULL, 'reference'),
(68, 3, 'uploads/1769687594_check_3.png', 'Genuine', NULL, 1, '2026-01-29 12:53:51', 'test'),
(69, 4, 'signatures/1769687876_ref_4_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(70, 4, 'signatures/1769687876_ref_4_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(71, 4, 'signatures/1769687876_ref_4_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(72, 4, 'signatures/1769687876_ref_4_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(73, 4, 'signatures/1769687876_ref_4_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(74, 4, 'signatures/1769687876_ref_4_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(75, 4, 'signatures/1769687876_ref_4_6.png', 'Pending', NULL, NULL, NULL, 'reference'),
(76, 4, 'signatures/1769687876_ref_4_7.png', 'Pending', NULL, NULL, NULL, 'reference'),
(77, 4, 'signatures/1769687876_ref_4_8.png', 'Pending', NULL, NULL, NULL, 'reference'),
(78, 4, 'signatures/1769687876_ref_4_9.png', 'Pending', NULL, NULL, NULL, 'reference'),
(79, 4, 'signatures/1769687876_ref_4_10.png', 'Pending', NULL, NULL, NULL, 'reference'),
(80, 4, 'signatures/1769687876_ref_4_11.png', 'Pending', NULL, NULL, NULL, 'reference'),
(82, 4, 'uploads/1769687925_check_4.png', 'Forged', NULL, 1, '2026-01-29 13:00:05', 'test'),
(83, 4, 'uploads/1769688043_check_4.png', 'Genuine', NULL, 1, '2026-01-29 13:01:23', 'test'),
(84, 4, 'signatures/1769688119_ref_4_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(85, 4, 'signatures/1769688119_ref_4_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(86, 4, 'signatures/1769688119_ref_4_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(87, 4, 'signatures/1769688119_ref_4_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(88, 4, 'signatures/1769688119_ref_4_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(89, 4, 'signatures/1769688119_ref_4_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(90, 4, 'signatures/1769688119_ref_4_6.png', 'Pending', NULL, NULL, NULL, 'reference'),
(91, 4, 'signatures/1769688119_ref_4_7.png', 'Pending', NULL, NULL, NULL, 'reference'),
(92, 4, 'signatures/1769688119_ref_4_8.png', 'Pending', NULL, NULL, NULL, 'reference'),
(93, 4, 'uploads/1769688143_check_4.png', 'Genuine', NULL, 1, '2026-01-29 13:03:03', 'test'),
(94, 5, 'signatures/1769688277_ref_5_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(95, 5, 'signatures/1769688277_ref_5_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(96, 5, 'signatures/1769688277_ref_5_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(97, 5, 'signatures/1769688277_ref_5_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(98, 5, 'signatures/1769688277_ref_5_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(99, 5, 'signatures/1769688277_ref_5_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(100, 5, 'signatures/1769688277_ref_5_6.png', 'Pending', NULL, NULL, NULL, 'reference'),
(101, 5, 'signatures/1769688277_ref_5_7.png', 'Pending', NULL, NULL, NULL, 'reference'),
(102, 5, 'uploads/1769688302_check_5.png', 'Genuine', NULL, 1, '2026-01-29 13:05:51', 'test'),
(103, 5, 'uploads/1769688314_check_5.png', 'Forged', NULL, 1, '2026-01-29 13:06:24', 'test'),
(113, 7, 'signatures/1769689830_ref_7_0.jpg', 'Pending', NULL, NULL, NULL, 'reference'),
(114, 7, 'signatures/1769689830_ref_7_1.jpg', 'Pending', NULL, NULL, NULL, 'reference'),
(115, 7, 'signatures/1769689830_ref_7_2.jpg', 'Pending', NULL, NULL, NULL, 'reference'),
(116, 7, 'signatures/1769689830_ref_7_3.jpg', 'Pending', NULL, NULL, NULL, 'reference'),
(117, 7, 'uploads/1769689842_check_7.jpg', 'Genuine', NULL, 1, '2026-01-29 13:31:27', 'test'),
(118, 7, 'uploads/1769689853_check_7.jpg', 'Forged', NULL, 1, '2026-01-29 13:32:03', 'test'),
(121, 2, 'signatures/1769690933_ref_2_0.png', 'Pending', NULL, NULL, NULL, 'reference'),
(122, 2, 'signatures/1769690933_ref_2_1.png', 'Pending', NULL, NULL, NULL, 'reference'),
(123, 2, 'signatures/1769690933_ref_2_2.png', 'Pending', NULL, NULL, NULL, 'reference'),
(124, 2, 'signatures/1769690933_ref_2_3.png', 'Pending', NULL, NULL, NULL, 'reference'),
(125, 2, 'signatures/1769690933_ref_2_4.png', 'Pending', NULL, NULL, NULL, 'reference'),
(126, 2, 'signatures/1769690933_ref_2_5.png', 'Pending', NULL, NULL, NULL, 'reference'),
(127, 2, 'uploads/1769690945_check_2.png', 'Genuine', NULL, 1, '2026-01-29 13:49:45', 'test');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `cnic` varchar(15) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `profile_picture` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `reset_token` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `cnic`, `phone`, `full_name`, `profile_picture`, `password`, `reset_token`) VALUES
(1, 'komal', 'komal.zahid@gmail.com', '61101-1234567-1', '03001234567', 'Komal Zahid', 'download.jfif', 'Kom@l789', NULL),
(2, 'nashit', 'nashit.malik@outlook.com', '61101-2345678-2', '03002345678', 'Nashit Malik', 'default.jfif', 'N@sh1t!22', NULL),
(3, 'fareeha', 'fareeha.naz@yahoo.com', '61101-3456789-3', '03003456789', 'Fareeha Nazeer', 'default.jfif', 'Far33ha@98', NULL),
(4, 'zayan', 'zayan.bukhari@gmail.com', '61101-4567890-4', '03004567890', 'Zayan Bukhari', 'default.jfif', 'Z@yan_512', NULL),
(5, 'noor', 'noor.kamran@hotmail.com', '61101-5678901-5', '03005678901', 'Noor Kamran', 'default.jfif', 'No0r@321', NULL),
(6, 'bilal', 'bilal.sheikh@gmail.com', '61101-6789012-6', '03006789012', 'Bilal Sheikh', 'default.jfif', 'B!lal456', NULL),
(7, 'mehak', 'mehak.iftikhar@gmail.com', '61101-7890123-7', '03007890123', 'Mehak Iftikhar', 'default.jfif', 'M3hak!888', NULL),
(8, 'osama', 'osama.tariq@yahoo.com', '61101-8901234-8', '03008901234', 'Osama Tariq', 'default.jfif', 'Os@ma345', NULL),
(9, 'laiba', 'laiba.shah@gmail.com', '61101-9012345-9', '03009012345', 'Laiba Shah', 'default.jfif', 'L@iba@010', NULL),
(10, 'danish', 'danish.abbasi@hotmail.com', '61102-0123456-1', '03010123456', 'Danish Abbasi', 'default.jfif', 'Dan!sh963', NULL),
(15, 'Sara', 'shadehousepk@gmail.com', '61102-1234567-2', '03325876453', 'Sara Hadeed', 'default.jfif', 'S@ra!123', NULL),
(17, 'waniya', 'waniya123@gmail.com', '61102-2345678-3', '03350549064', 'Waniya Saqib', 'default.jfif', 'W@aniya123', NULL),
(18, 'Eshaal', 'rameensaqib09@gmail.com', '61102-3456789-4', '03013456789', 'Eshaal Saqib', 'default.jfif', 'Esh@al123', NULL),
(19, 'Osama', 'osama.tariq@yahoo.com', '61102-4567890-5', '03014567890', 'Osama Tariq', 'default.jfif', 'Os@ma345', NULL),
(20, 'Danish', 'danish.abbasi@hotmail.com', '61102-5678901-6', '03015678901', 'Danish Abbasi', 'default.jfif', 'Dan!sh963', NULL),
(21, 'kinza', 'malikanum148@gmail.com', '61102-6789012-7', '03349264053', 'Kinza Malik', 'default.jfif', 'M@lik1234', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reference_signatures`
--
ALTER TABLE `reference_signatures`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `signature_records`
--
ALTER TABLE `signature_records`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `verified_by` (`verified_by`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `reference_signatures`
--
ALTER TABLE `reference_signatures`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `signature_records`
--
ALTER TABLE `signature_records`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=128;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `reference_signatures`
--
ALTER TABLE `reference_signatures`
  ADD CONSTRAINT `reference_signatures_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `signature_records`
--
ALTER TABLE `signature_records`
  ADD CONSTRAINT `signature_records_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  ADD CONSTRAINT `signature_records_ibfk_2` FOREIGN KEY (`verified_by`) REFERENCES `admins` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
