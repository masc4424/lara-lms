-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 02:12 PM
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
-- Database: `result_process_20251022`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_selected_user_result_process`
--

CREATE TABLE `adm_tran_selected_user_result_process` (
  `selected_user_result_process_id` int NOT NULL,
  `process_type` enum('t','er') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 't' COMMENT 't=>''term waise'';er=>''exam_enrolement''',
  `examination_schedule_id` int DEFAULT NULL,
  `student_id` int NOT NULL,
  `term_id` int NOT NULL,
  `mst_course_id` int NOT NULL,
  `rand_number` int NOT NULL,
  `result_process_type` enum('ac','rv') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'ac' COMMENT 'ac=>''academic process'',rv=>''review result process''',
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_selected_user_result_process`
--
ALTER TABLE `adm_tran_selected_user_result_process`
  ADD PRIMARY KEY (`selected_user_result_process_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_selected_user_result_process`
--
ALTER TABLE `adm_tran_selected_user_result_process`
  MODIFY `selected_user_result_process_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
