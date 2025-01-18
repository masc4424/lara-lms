-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 15, 2025 at 10:28 AM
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
-- Database: `amit_certification_20250114`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_active_course_student_grade`
--

CREATE TABLE `adm_tran_active_course_student_grade` (
  `active_course_student_grade_id` int NOT NULL,
  `gc_marking_scheme_header_id` int NOT NULL,
  `course_id` int NOT NULL,
  `student_id` int NOT NULL,
  `actual_get_score` decimal(10,2) DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `data_origin` enum('s','m') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT '''s''->system genarated;''m''->menual',
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_tran_active_course_student_grade`
--

INSERT INTO `adm_tran_active_course_student_grade` (`active_course_student_grade_id`, `gc_marking_scheme_header_id`, `course_id`, `student_id`, `actual_get_score`, `name`, `data_origin`, `client_id`, `is_active`, `created_by`, `created_at`, `updated_at`, `updated_by`) VALUES
(3, 2, 51, 5152, 15.00, 'A', 's', 78, 'y', 78, '2025-01-15 09:00:01', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_active_course_student_grade`
--
ALTER TABLE `adm_tran_active_course_student_grade`
  ADD PRIMARY KEY (`active_course_student_grade_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_active_course_student_grade`
--
ALTER TABLE `adm_tran_active_course_student_grade`
  MODIFY `active_course_student_grade_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
