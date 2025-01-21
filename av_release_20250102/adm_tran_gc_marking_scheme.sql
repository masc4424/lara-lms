-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2025 at 07:05 AM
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
-- Database: `lms_dev_250103`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_gc_marking_scheme`
--

CREATE TABLE `adm_tran_gc_marking_scheme` (
  `tran_gc_marking_scheme_id` int NOT NULL,
  `gc_marking_scheme_header_id` int NOT NULL,
  `nevigate_type` enum('e','q','a','c') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'c' COMMENT 'e->exam;q->quize;a->assessment;c->custom',
  `examination_name_id` int DEFAULT NULL,
  `custom_name` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `custom_nevigate_id` int DEFAULT NULL,
  `weightage` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_tran_gc_marking_scheme`
--

INSERT INTO `adm_tran_gc_marking_scheme` (`tran_gc_marking_scheme_id`, `gc_marking_scheme_header_id`, `nevigate_type`, `examination_name_id`, `custom_name`, `custom_nevigate_id`, `weightage`, `client_id`, `is_active`, `created_by`, `created_at`, `updated_at`, `updated_by`) VALUES
(1, 1, 'e', 1, NULL, NULL, 50.00, 76, 'y', 76, '2025-01-03 07:42:43', NULL, NULL),
(2, 1, 'q', NULL, NULL, NULL, 10.00, 76, 'y', 76, '2025-01-03 07:42:43', NULL, NULL),
(3, 1, 'a', NULL, NULL, NULL, 20.00, 76, 'y', 76, '2025-01-03 07:42:43', NULL, NULL),
(4, 1, 'c', NULL, 'Attendence', NULL, 10.00, 76, 'y', 76, '2025-01-03 07:42:43', NULL, NULL),
(5, 1, 'c', NULL, 'Curriculum ', NULL, 10.00, 76, 'y', 76, '2025-01-03 07:42:43', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_gc_marking_scheme`
--
ALTER TABLE `adm_tran_gc_marking_scheme`
  ADD PRIMARY KEY (`tran_gc_marking_scheme_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_gc_marking_scheme`
--
ALTER TABLE `adm_tran_gc_marking_scheme`
  MODIFY `tran_gc_marking_scheme_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
