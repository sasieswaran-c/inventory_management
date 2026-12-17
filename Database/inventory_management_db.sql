-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 16, 2026 at 04:04 PM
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
-- Database: `inventory_management_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `customer_details`
--

CREATE TABLE `customer_details` (
  `customer_id` int(10) NOT NULL,
  `customer_name` varchar(50) NOT NULL,
  `customer_number` varchar(10) NOT NULL,
  `address` varchar(255) NOT NULL,
  `pincode` varchar(8) NOT NULL,
  `availability_type` varchar(20) NOT NULL DEFAULT 'Message',
  `site_code` varchar(25) DEFAULT NULL,
  `customer_created` varchar(40) NOT NULL,
  `customer_deleted` varchar(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_details`
--

INSERT INTO `customer_details` (`customer_id`, `customer_name`, `customer_number`, `address`, `pincode`, `availability_type`, `site_code`, `customer_created`, `customer_deleted`) VALUES
(1, 'Sasi', '9952680441', 'Erode', '638009', 'Message', 'SC001', '2026-12-14 22:04:07', 'Not_Deleted'),
(2, 'Kavitha', '9976891500', 'Erode', '638001', 'Message', 'SC002', '2026-12-15 21:57:21', 'Not_Deleted'),
(3, 'Sasi', '9942542441', 'Erode', '638008', 'Message', 'SC001', '2026-12-15 22:47:11', 'Not_Deleted'),
(4, 'Sakthi', '9973542964', 'Erode', '638009', 'Message', 'SC002', 'Updated 16-12-2026 01:46:59', 'Not_Deleted');

-- --------------------------------------------------------

--
-- Table structure for table `gst_details`
--

CREATE TABLE `gst_details` (
  `gst_id` int(5) NOT NULL,
  `gst` varchar(5) NOT NULL,
  `gst_available` varchar(20) NOT NULL DEFAULT 'Available',
  `gst_created` varchar(50) NOT NULL,
  `gst_deleted` varchar(20) NOT NULL DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `gst_details`
--

INSERT INTO `gst_details` (`gst_id`, `gst`, `gst_available`, `gst_created`, `gst_deleted`) VALUES
(1, '5', 'Available', 'Updated 16-12-2026 05:55:39', 'Not_Deleted'),
(2, '10', 'Available', 'Inserted 16-12-2026 06:24:16', 'Not_Deleted');

-- --------------------------------------------------------

--
-- Table structure for table `site_code_details`
--

CREATE TABLE `site_code_details` (
  `site_code_id` int(10) NOT NULL,
  `site_code` varchar(25) NOT NULL,
  `site_code_roll` varchar(25) NOT NULL,
  `site_code_available` varchar(25) DEFAULT 'Available',
  `sitecode_created` varchar(40) NOT NULL,
  `site_code_deleted` varchar(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `site_code_details`
--

INSERT INTO `site_code_details` (`site_code_id`, `site_code`, `site_code_roll`, `site_code_available`, `sitecode_created`, `site_code_deleted`) VALUES
(1, 'SC001', 'Superadmin', 'Available', '2026-12-14 21:26:11', 'Not_Deleted'),
(2, 'SC002', 'Admin', 'Available', '2026-12-14 21:26:11', 'Not_Deleted'),
(3, 'SC003', 'Admin', 'Not_Available', '2026-12-14 21:26:11', 'Not_Deleted');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) NOT NULL,
  `user_name` varchar(255) NOT NULL,
  `user_password` varchar(255) NOT NULL,
  `user_Passcoard` varchar(255) NOT NULL,
  `site_code` varchar(25) DEFAULT NULL,
  `site_code_roll` varchar(25) DEFAULT NULL,
  `user_created` varchar(40) NOT NULL,
  `user_deleted` varchar(30) DEFAULT 'Not_Deleted'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `user_name`, `user_password`, `user_Passcoard`, `site_code`, `site_code_roll`, `user_created`, `user_deleted`) VALUES
(1, 'superadmin', 'Superadmin@123', '$2y$10$RAg8xllREtGgjTjKO9elRezgSAD70zTFkm428k9jB96V118WfHtEK', 'SC001', 'Superadmin', '2026-12-15 14:32:37', 'Not_Deleted'),
(2, 'admin', 'Admin@123', '$2y$10$Kl6Q9w1olu/08nQlgMa0D.mePRr7TFV6UiHWKL3dzwJTKZop4QyCS', 'SC002', 'Admin', '2026-12-15 14:33:13', 'Not_Deleted');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `customer_details`
--
ALTER TABLE `customer_details`
  ADD PRIMARY KEY (`customer_id`);

--
-- Indexes for table `gst_details`
--
ALTER TABLE `gst_details`
  ADD PRIMARY KEY (`gst_id`),
  ADD UNIQUE KEY `uq_gst_active` (`gst`,`gst_deleted`);

--
-- Indexes for table `site_code_details`
--
ALTER TABLE `site_code_details`
  ADD PRIMARY KEY (`site_code_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `customer_details`
--
ALTER TABLE `customer_details`
  MODIFY `customer_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `gst_details`
--
ALTER TABLE `gst_details`
  MODIFY `gst_id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `site_code_details`
--
ALTER TABLE `site_code_details`
  MODIFY `site_code_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
