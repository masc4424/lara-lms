-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 07:28 AM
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
-- Database: `post_exam_20251216`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_examination_schedule_review`
--

CREATE TABLE `adm_tran_examination_schedule_review` (
  `examination_schedule_review_id` int NOT NULL,
  `examination_schedule_id` int NOT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `application_end_date` datetime DEFAULT NULL,
  `publish_date` datetime DEFAULT NULL,
  `degree_type_id` int DEFAULT NULL,
  `schedule_review_dec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `schedule_review_pdf` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `academic_struct_id` int DEFAULT NULL,
  `is_result_process` enum('y','n','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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
-- Indexes for table `adm_tran_examination_schedule_review`
--
ALTER TABLE `adm_tran_examination_schedule_review`
  ADD PRIMARY KEY (`examination_schedule_review_id`),
  ADD KEY `degree_type_id` (`degree_type_id`),
  ADD KEY `academic_struct_id` (`academic_struct_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_examination_schedule_review`
--
ALTER TABLE `adm_tran_examination_schedule_review`
  MODIFY `examination_schedule_review_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
