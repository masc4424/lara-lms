-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2025 at 10:24 AM
-- Server version: 8.0.35
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_arivoo_62`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_mst_result_formate_marks_divition`
--

CREATE TABLE `adm_mst_result_formate_marks_divition` (
  `result_formate_marks_divition_id` int NOT NULL,
  `result_formate_header_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL COMMENT 'this is an active course',
  `marks_from` decimal(10,2) NOT NULL,
  `marks_to` decimal(10,2) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `credit` decimal(10,2) DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_mst_result_formate_marks_divition`
--

INSERT INTO `adm_mst_result_formate_marks_divition` (`result_formate_marks_divition_id`, `result_formate_header_id`, `course_id`, `marks_from`, `marks_to`, `name`, `credit`, `description`, `client_id`, `is_active`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES
(1, 1, NULL, 0.00, 14.00, 'F', 3.00, 'Fail', 78, 'y', '2025-01-06 06:43:41', NULL, '2025-01-09 11:46:40', 250),
(2, 1, NULL, 15.00, 24.00, 'P', 4.00, 'Pass', 78, 'y', '2025-01-06 07:07:30', NULL, '2025-01-09 11:46:40', 250),
(3, 1, NULL, 25.00, 39.00, 'C', 5.00, 'Average', 78, 'y', '2025-01-06 07:09:25', NULL, '2025-01-09 11:46:40', 250),
(4, 1, NULL, 40.00, 49.00, 'B', 6.00, 'Above Average', 78, 'y', '2025-01-06 07:10:19', NULL, '2025-01-09 11:46:40', 250),
(5, 1, NULL, 50.00, 59.00, 'B+', 7.00, 'Good', 78, 'y', '2025-01-06 07:11:33', NULL, '2025-01-09 11:46:40', 250),
(6, 1, NULL, 60.00, 69.00, 'A', 8.00, 'Very Good', 78, 'y', '2025-01-06 07:13:05', NULL, '2025-01-09 11:46:40', 250),
(7, 1, NULL, 70.00, 84.00, 'A+', 9.00, 'Excellent', 78, 'y', '2025-01-06 07:14:07', NULL, '2025-01-13 07:39:17', 250),
(8, 1, NULL, 85.00, 100.00, 'O', 10.00, 'Outstanding', 78, 'y', '2025-01-06 07:15:59', NULL, '2025-01-09 11:46:40', 250),
(9, 3, NULL, 0.00, 19.00, 'F', 1.00, 'Fail', 78, 'y', '2025-01-06 09:02:29', NULL, '2025-01-07 13:21:36', 250),
(10, 3, NULL, 20.00, 39.00, 'C', 2.00, 'Pass', 78, 'y', '2025-01-06 09:03:09', NULL, '2025-01-07 13:21:36', 250),
(11, 3, NULL, 40.00, 59.00, 'B', 2.00, 'Good', 78, 'y', '2025-01-06 09:03:40', NULL, '2025-01-07 13:21:36', 250),
(12, 3, NULL, 60.00, 79.00, 'A', 4.00, 'Very Good', 78, 'y', '2025-01-06 09:04:07', NULL, '2025-01-07 13:21:36', 250),
(13, 3, NULL, 80.00, 100.00, 'O', 5.00, 'Excellent', 78, 'y', '2025-01-06 09:04:30', NULL, '2025-01-07 13:21:36', 250);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_mst_result_formate_marks_divition`
--
ALTER TABLE `adm_mst_result_formate_marks_divition`
  ADD PRIMARY KEY (`result_formate_marks_divition_id`),
  ADD KEY `result_formate_header_id` (`result_formate_header_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_mst_result_formate_marks_divition`
--
ALTER TABLE `adm_mst_result_formate_marks_divition`
  MODIFY `result_formate_marks_divition_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=209;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
