-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 13, 2026 at 12:22 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `techgrab_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `event_type` varchar(50) DEFAULT NULL,
  `action_details` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `event_type`, `action_details`, `ip_address`, `user_agent`, `created_at`) VALUES
(1, 3, 'item_approved', 'Approved item with hash: 102edac53a2a42d9ad0c1b53d3fd5d3a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 03:33:50'),
(2, 3, 'item_archived', 'Archived item with hash: 102edac53a2a42d9ad0c1b53d3fd5d3a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 06:48:21'),
(3, 3, 'item_archived', 'Archived item with hash: a239825fb087b71f2f3fa2dd55146554', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 06:48:22'),
(4, 3, 'item_restored', 'Restored item with hash: 102edac53a2a42d9ad0c1b53d3fd5d3a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 06:49:04'),
(5, 3, 'item_restored', 'Restored item with hash: a239825fb087b71f2f3fa2dd55146554', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 06:49:05'),
(6, 3, 'user_archived', 'Archived user: reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 07:00:43'),
(7, 3, 'user_restored', 'Restored user: reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:06:26'),
(8, 2, 'item_added', 'Added item: Rtx 5060 (SKU: 12)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:42:43'),
(9, 2, 'item_updated', 'Updated item: Rtx 5060 (SKU: 12345)', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:43:01'),
(10, 3, 'user_updated', 'Updated user: reg to reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:48:20'),
(12, 3, 'user_updated', 'Updated user: reg to reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:54:02'),
(13, 3, 'item_approved', 'Approved item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:54:18'),
(14, 3, 'item_archived', 'Archived item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:54:22'),
(15, 3, 'item_restored', 'Restored item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 08:54:27'),
(16, 2, 'item_deleted', 'Deleted item: Rtx 5070 (SKU: 1234)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:32:15'),
(17, 2, 'item_archived', 'Archived item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:32:30'),
(18, 2, 'item_restored', 'Restored item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:32:57'),
(19, 3, 'item_archived', 'Archived item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:33:50'),
(20, 3, 'item_restored', 'Restored item with hash: f998511ab9e2e8a4235a1c19857da741', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:33:53'),
(21, 3, 'item_added', 'Added item: Rtx 5070 (SKU: 1234)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:34:47'),
(22, 3, 'user_deleted', 'Deleted user: reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:37:08'),
(23, 3, 'item_added', 'Added item: Rtx 5080 (SKU: 123456)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:37:58'),
(24, 3, 'item_archived', 'Archived item with hash: 3fefb829593ca0f9e13dbf2aa4844807', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:05'),
(25, 3, 'item_restored', 'Restored item with hash: 3fefb829593ca0f9e13dbf2aa4844807', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:07'),
(26, 3, 'item_deleted', 'Deleted item: Rtx 5080 (SKU: 123456)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:12'),
(27, 3, 'item_added', 'Added item: Rtx 5080 (SKU: 123456)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:30'),
(28, 3, 'user_added', 'Added new staff: reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:38'),
(29, 3, 'user_archived', 'Archived user: reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:43'),
(30, 3, 'user_restored', 'Restored user: reg', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:38:45'),
(31, 5, 'item_added', 'Added item: gtx 1650 (SKU: 12)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:39:23'),
(32, 2, 'item_archived', 'Archived item with hash: 5a5febeb67909f5adde6710302a717b7', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:43:42'),
(33, 2, 'user_updated', 'Updated user: admin1 to admin1', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:44:06'),
(34, 3, 'item_restored', 'Restored item with hash: 5a5febeb67909f5adde6710302a717b7', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:44:27'),
(35, 3, 'item_approved', 'Approved item with hash: 5a5febeb67909f5adde6710302a717b7', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 09:44:42'),
(36, 5, 'item_added', 'Added item: gtx 1080 ti (SKU: 1)', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 10:17:28'),
(37, 2, 'item_approved', 'Approved item with hash: f030ef21ea4209d23f64238afe7f9d25', NULL, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/148.0.0.0 Safari/537.36 Edg/148.0.0.0', '2026-05-13 10:20:32');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `cat_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `cat_name`) VALUES
(1, 'Electronics'),
(2, 'Hardware'),
(4, 'Office Supplies'),
(3, 'Software');

-- --------------------------------------------------------

--
-- Table structure for table `inventory`
--

CREATE TABLE `inventory` (
  `id` int(11) NOT NULL,
  `i_hash` varchar(64) NOT NULL,
  `sku` varchar(20) NOT NULL,
  `item_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `category_id` int(11) DEFAULT NULL,
  `quantity` int(11) DEFAULT 0,
  `min_stock` int(11) DEFAULT 5,
  `added_by` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `is_approved` tinyint(1) DEFAULT 0,
  `is_archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `inventory`
--

INSERT INTO `inventory` (`id`, `i_hash`, `sku`, `item_name`, `description`, `category_id`, `quantity`, `min_stock`, `added_by`, `created_at`, `updated_at`, `is_approved`, `is_archived`) VALUES
(1, 'a239825fb087b71f2f3fa2dd55146554', '123', 'Rtx 5090', 'very fast', 1, 4, 4, 3, '2026-05-13 03:16:36', '2026-05-13 06:49:05', 1, 0),
(5, 'daa88175a44dd045b844467b2047228c', '12345', 'Rtx 5060', 'mid', 1, 4, 1, 2, '2026-05-13 08:42:43', '2026-05-13 08:43:01', 1, 0),
(7, '1a5f45c870ba034a5ae17acecf685dcc', '1234', 'Rtx 5070', 'okay', 1, 4, 2, 3, '2026-05-13 09:34:47', '2026-05-13 09:34:47', 1, 0),
(9, 'a0454348000979a74a5eae057b449482', '123456', 'Rtx 5080', 'great', 1, 4, 2, 3, '2026-05-13 09:38:30', '2026-05-13 09:38:30', 1, 0),
(10, '5a5febeb67909f5adde6710302a717b7', '12', 'gtx 1650', 'bad', 1, 3, 1, 5, '2026-05-13 09:39:23', '2026-05-13 09:44:42', 1, 0),
(11, 'f030ef21ea4209d23f64238afe7f9d25', '1', 'gtx 1080 ti', 'budget beast', 1, 1, 1, 5, '2026-05-13 10:17:28', '2026-05-13 10:20:32', 1, 0);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `u_hash` varchar(64) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('super_admin','admin','staff') NOT NULL,
  `last_login` datetime DEFAULT NULL,
  `status` enum('active','archived') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_archived` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `u_hash`, `username`, `password`, `role`, `last_login`, `status`, `created_at`, `is_archived`) VALUES
(2, '48cf8a9a71ce6ac918169a7d745a3610', 'admin', '$2y$10$2PiwkgtL7uUSjSZCqwPEQuKDNeb9Ay88ssl9JgdJCvPlGapo4raUe', 'super_admin', '2026-05-13 18:17:38', 'active', '2026-05-12 01:18:10', 0),
(3, 'e251306a0e3795dac871a2972e7b3719', 'admin1', '$2y$10$pO86go8jI1zc01rzDz2VjePSieoxK.vMLmukZm/AkhPPCZlLQYGti', 'admin', '2026-05-13 18:09:59', 'active', '2026-05-13 01:36:45', 0),
(5, 'faa74d448762960e7940e762ca550d5a', 'reg', '$2y$10$5swI3gioxUxCDIEaQa0rsO6OhN1BkVk.Ka2Bu.iJRvIq3Ux5SClUm', 'staff', '2026-05-13 18:17:01', 'active', '2026-05-13 09:38:38', 0);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `cat_name` (`cat_name`);

--
-- Indexes for table `inventory`
--
ALTER TABLE `inventory`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `i_hash` (`i_hash`),
  ADD UNIQUE KEY `sku` (`sku`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `added_by` (`added_by`),
  ADD KEY `idx_is_approved` (`is_approved`),
  ADD KEY `idx_is_archived` (`is_archived`),
  ADD KEY `idx_created_at` (`created_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_hash` (`u_hash`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `inventory`
--
ALTER TABLE `inventory`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- Constraints for table `inventory`
--
ALTER TABLE `inventory`
  ADD CONSTRAINT `inventory_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`),
  ADD CONSTRAINT `inventory_ibfk_2` FOREIGN KEY (`added_by`) REFERENCES `users` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
