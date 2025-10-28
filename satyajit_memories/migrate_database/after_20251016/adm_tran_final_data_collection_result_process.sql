-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2025 at 07:03 AM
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
-- Database: `result_process_20251026`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_final_data_collection_result_process`
--

CREATE TABLE `adm_tran_final_data_collection_result_process` (
  `final_data_collection_result_process_id` int NOT NULL,
  `process_type` enum('t','er') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 't' COMMENT 't=>''term waise'';er=>''exam_enrolement''	',
  `student_id` int NOT NULL,
  `term_id` int NOT NULL,
  `mst_course_id` int NOT NULL,
  `result_process_type` enum('ac','rv') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'ac',
  `gc_marking_scheme_header_id` int NOT NULL,
  `examination_schedule_id` int DEFAULT NULL,
  `full_marks` int NOT NULL,
  `get_score` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_tran_final_data_collection_result_process`
--

INSERT INTO `adm_tran_final_data_collection_result_process` (`final_data_collection_result_process_id`, `process_type`, `student_id`, `term_id`, `mst_course_id`, `result_process_type`, `gc_marking_scheme_header_id`, `examination_schedule_id`, `full_marks`, `get_score`, `client_id`, `is_active`, `created_by`, `created_at`, `updated_by`, `updated_at`, `erp_id`) VALUES
(1, 't', 5847, 5, 76, 'ac', 7, NULL, 100, 55.83, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(2, 't', 5849, 5, 76, 'ac', 7, NULL, 100, 60.83, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(3, 't', 5850, 5, 76, 'ac', 7, NULL, 100, 50.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(4, 't', 5899, 5, 76, 'ac', 7, NULL, 100, 64.17, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(5, 't', 5846, 5, 76, 'ac', 7, NULL, 100, 54.17, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(6, 't', 5848, 5, 76, 'ac', 7, NULL, 100, 63.33, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(7, 't', 5900, 5, 76, 'ac', 7, NULL, 100, 59.17, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(8, 't', 5847, 5, 78, 'ac', 8, NULL, 100, 23.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(9, 't', 5849, 5, 78, 'ac', 8, NULL, 100, 51.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(10, 't', 5850, 5, 78, 'ac', 8, NULL, 100, 90.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(11, 't', 5846, 5, 78, 'ac', 8, NULL, 100, 56.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(12, 't', 5848, 5, 78, 'ac', 8, NULL, 100, 75.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(13, 't', 5900, 5, 77, 'ac', 7, NULL, 100, 76.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(14, 't', 5847, 5, 77, 'ac', 7, NULL, 100, 54.17, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(15, 't', 5849, 5, 77, 'ac', 7, NULL, 100, 66.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(16, 't', 5850, 5, 77, 'ac', 7, NULL, 100, 67.50, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(17, 't', 5846, 5, 77, 'ac', 7, NULL, 100, 48.33, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(18, 't', 5848, 5, 77, 'ac', 7, NULL, 100, 70.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(19, 't', 5899, 5, 77, 'ac', 7, NULL, 100, 71.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(20, 't', 5847, 5, 75, 'ac', 7, NULL, 100, 70.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(21, 't', 5849, 5, 75, 'ac', 7, NULL, 100, 80.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(22, 't', 5850, 5, 75, 'ac', 7, NULL, 100, 77.50, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(23, 't', 5846, 5, 75, 'ac', 7, NULL, 100, 63.33, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(24, 't', 5848, 5, 75, 'ac', 7, NULL, 100, 56.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(25, 't', 5847, 5, 82, 'ac', 7, NULL, 100, 65.83, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(26, 't', 5849, 5, 82, 'ac', 7, NULL, 100, 80.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(27, 't', 5850, 5, 82, 'ac', 7, NULL, 100, 60.83, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(28, 't', 5900, 5, 81, 'ac', 7, NULL, 100, 72.92, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(29, 't', 5847, 5, 79, 'ac', 8, NULL, 100, 47.33, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(30, 't', 5849, 5, 79, 'ac', 8, NULL, 100, 77.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(31, 't', 5850, 5, 79, 'ac', 8, NULL, 100, 67.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(32, 't', 5846, 5, 79, 'ac', 8, NULL, 100, 52.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(33, 't', 5848, 5, 79, 'ac', 8, NULL, 100, 85.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(34, 't', 5847, 5, 80, 'ac', 8, NULL, 100, 59.33, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(35, 't', 5849, 5, 80, 'ac', 8, NULL, 100, 69.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(36, 't', 5850, 5, 80, 'ac', 8, NULL, 100, 92.67, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(37, 't', 5846, 5, 80, 'ac', 8, NULL, 100, 57.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(38, 't', 5848, 5, 80, 'ac', 8, NULL, 100, 61.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(39, 't', 5846, 5, 81, 'ac', 7, NULL, 100, 46.25, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(40, 't', 5848, 5, 81, 'ac', 7, NULL, 100, 50.83, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL),
(41, 't', 5899, 5, 95, 'ac', 8, NULL, 100, 71.00, 88, 'y', 88, '2025-10-28 06:02:23', NULL, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_final_data_collection_result_process`
--
ALTER TABLE `adm_tran_final_data_collection_result_process`
  ADD PRIMARY KEY (`final_data_collection_result_process_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_final_data_collection_result_process`
--
ALTER TABLE `adm_tran_final_data_collection_result_process`
  MODIFY `final_data_collection_result_process_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=64;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
