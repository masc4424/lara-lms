-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 17, 2025 at 09:01 AM
-- Server version: 8.0.35
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rcciit_20250916`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_top_sheet_details`
--

CREATE TABLE `adm_tran_top_sheet_details` (
  `top_sheet_details_id` int NOT NULL,
  `exam_schedule_foil_id` int NOT NULL,
  `number_of_student` int NOT NULL,
  `absent_student` int NOT NULL,
  `foil_packet_date` timestamp NULL DEFAULT NULL,
  `evaluator` int DEFAULT NULL COMMENT 'accadimic_person_user_id',
  `evaluator_recept_date` timestamp NULL DEFAULT NULL,
  `evaluator_submition_date` timestamp NULL DEFAULT NULL,
  `evaluator_reback_date` timestamp NULL DEFAULT NULL,
  `evaluator_reback_reason` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `scrutinizer` int DEFAULT NULL COMMENT 'accadimic_person_user_id',
  `scrutinizer_recept_date` timestamp NULL DEFAULT NULL,
  `scrutinizer_submition_date` timestamp NULL DEFAULT NULL,
  `scrutinizer_reback_date` timestamp NULL DEFAULT NULL,
  `scrutinizer_reback_reason` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `head_examiner` int DEFAULT NULL,
  `head_examiner_recept_date` timestamp NULL DEFAULT NULL,
  `head_examiner_submition_date` timestamp NULL DEFAULT NULL,
  `head_examiner_reback_date` timestamp NULL DEFAULT NULL,
  `head_examiner_reback_reason` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_top_sheet_details`
--
ALTER TABLE `adm_tran_top_sheet_details`
  ADD PRIMARY KEY (`top_sheet_details_id`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_top_sheet_details`
--
ALTER TABLE `adm_tran_top_sheet_details`
  MODIFY `top_sheet_details_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
