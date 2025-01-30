-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2025 at 10:21 AM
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
-- Table structure for table `adm_mst_result_formate_header`
--

CREATE TABLE `adm_mst_result_formate_header` (
  `result_formate_header_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_mst_result_formate_header`
--

INSERT INTO `adm_mst_result_formate_header` (`result_formate_header_id`, `name`, `client_id`, `is_active`, `description`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 'End Term Examination Result Format', 76, 'y', NULL, 5023, '2024-09-30 11:16:30', NULL, '2024-09-30 11:16:30'),
(3, '10 Points Grading Scheme', 78, 'y', NULL, 5149, '2025-01-14 07:35:48', NULL, '2025-01-14 07:35:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_mst_result_formate_header`
--
ALTER TABLE `adm_mst_result_formate_header`
  ADD PRIMARY KEY (`result_formate_header_id`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_mst_result_formate_header`
--
ALTER TABLE `adm_mst_result_formate_header`
  MODIFY `result_formate_header_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
