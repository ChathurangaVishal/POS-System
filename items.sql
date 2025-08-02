-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 19, 2025 at 10:47 AM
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
-- Database: `pos_system_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `items`
--

CREATE TABLE `items` (
  `item_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `discount` decimal(5,2) DEFAULT 0.00,
  `stock_no` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `minimum_quantity` int(11) DEFAULT NULL,
  `brand` varchar(255) DEFAULT NULL,
  `sales_price` decimal(10,2) DEFAULT NULL,
  `buy_price` decimal(10,2) DEFAULT NULL,
  `status` int(11) DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `update_by` int(11) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `supplier_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `items`
--

INSERT INTO `items` (`item_id`, `name`, `image`, `discount`, `stock_no`, `description`, `quantity`, `minimum_quantity`, `brand`, `sales_price`, `buy_price`, `status`, `created_by`, `update_by`, `category_id`, `supplier_id`, `created_at`, `updated_at`) VALUES
(1, 'plant 11', '1750230289.jpg', 1.00, '1', NULL, 100, 150, 'Arpico', 100.00, 80.00, 1, 1, 1, 1, 1, '2025-06-18 01:34:49', '2025-06-18 23:39:21'),
(2, 'plant 2', '1750230364.jpg', 2.00, '2', NULL, 250, 50, 'Arpico', 700.00, 600.00, 1, 1, NULL, 1, 1, '2025-06-18 01:36:04', '2025-06-18 01:36:04'),
(3, 'plant 3', '1750230425.jpg', 1.00, '3', NULL, 500, 50, 'Arpico', 350.00, 300.00, 1, 1, NULL, 1, 1, '2025-06-18 01:37:05', '2025-06-18 01:37:05'),
(4, 'plant 4', '1750230495.jpg', NULL, '4', NULL, 150, 50, 'Anchor', 500.00, 400.00, 1, 1, 1, 1, 2, '2025-06-18 01:38:15', '2025-06-18 23:31:34'),
(5, 'plant 5', '1750230544.jpg', 10.00, '5', NULL, 100, 50, 'Anchor', 100.00, 80.00, 1, 1, NULL, 1, 2, '2025-06-18 01:39:04', '2025-06-18 01:39:04'),
(6, 'pot 1', '1750230629.jpg', 1.00, '6', NULL, 100, 50, 'Arpico', 1000.00, 800.00, 1, 1, NULL, 2, 1, '2025-06-18 01:40:29', '2025-06-18 01:40:29'),
(7, 'pot 2', '1750230691.jpg', 5.00, '7', NULL, 100, 50, 'Anchor', 800.00, 500.00, 1, 1, NULL, 2, 2, '2025-06-18 01:41:31', '2025-06-18 01:41:31'),
(8, 'pot 3', '1750230779.jpg', NULL, '8', NULL, 100, 50, 'Arpico', 100.00, 80.00, 1, 1, NULL, 2, 1, '2025-06-18 01:42:59', '2025-06-18 01:42:59'),
(9, 'pot 4', '1750230897.jpg', 1.00, '9', NULL, 10, 50, 'Anchor', 350.00, 300.00, 1, 1, NULL, 2, 2, '2025-06-18 01:44:57', '2025-06-18 01:44:57'),
(10, 'fertilizer 1', '1750230979.jpg', 2.00, '10', NULL, 100, 50, 'helys', 1000.00, 850.00, 1, 1, NULL, 3, 3, '2025-06-18 01:46:19', '2025-06-18 01:46:19'),
(11, 'fertilizer 2', '1750231068.jpg', NULL, '11', NULL, 500, 50, 'helys', 100.00, 90.00, 1, 1, NULL, 3, 3, '2025-06-18 01:47:48', '2025-06-18 01:47:48'),
(12, 'fertilizer 3', '1750231120.jpg', 2.00, '12', NULL, 500, 50, 'helys', 700.00, 600.00, 1, 1, NULL, 3, 3, '2025-06-18 01:48:40', '2025-06-18 01:48:40'),
(13, 'plant 6', '1750294362.jpg', 20.00, '1750294362', NULL, 10, 50, 'Anchor', 500.00, 90.00, 1, 1, NULL, 1, NULL, '2025-06-18 19:22:42', '2025-06-18 19:22:42'),
(14, 'Item 5', '1750295090.jpg', 1.00, '1750295090', NULL, 10, 50, 'Arpico', 100.00, 90.00, 1, 1, NULL, 2, 1, '2025-06-18 19:34:50', '2025-06-18 19:34:50');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `items`
--
ALTER TABLE `items`
  ADD PRIMARY KEY (`item_id`),
  ADD UNIQUE KEY `items_stock_no_unique` (`stock_no`),
  ADD KEY `items_category_id_foreign` (`category_id`),
  ADD KEY `items_supplier_id_foreign` (`supplier_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `items`
--
ALTER TABLE `items`
  MODIFY `item_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `items`
--
ALTER TABLE `items`
  ADD CONSTRAINT `items_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`category_id`),
  ADD CONSTRAINT `items_supplier_id_foreign` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`supplier_id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
