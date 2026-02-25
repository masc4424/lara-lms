-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 17, 2025 at 07:29 AM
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
-- Table structure for table `adm_tran_examination_schedule_review_applicnt_course`
--

CREATE TABLE `adm_tran_examination_schedule_review_applicnt_course` (
  `examination_schedule_review_applicnt_course_id` int NOT NULL,
  `examination_schedule_review_application_id` int NOT NULL,
  `mst_courses_id` int NOT NULL,
  `university_program_id` int NOT NULL,
  `program_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `reviewer_lebel_id` int DEFAULT NULL,
  `reviewer_id` int DEFAULT NULL,
  `ready_for_exam_enrolement` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_examination_schedule_review_applicnt_course`
--
ALTER TABLE `adm_tran_examination_schedule_review_applicnt_course`
  ADD PRIMARY KEY (`examination_schedule_review_applicnt_course_id`),
  ADD KEY `examination_schedule_review_application_id` (`examination_schedule_review_application_id`),
  ADD KEY `courses_id` (`mst_courses_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `reviewer_lebel_id` (`reviewer_lebel_id`),
  ADD KEY `reviewer_id` (`reviewer_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_examination_schedule_review_applicnt_course`
--
ALTER TABLE `adm_tran_examination_schedule_review_applicnt_course`
  MODIFY `examination_schedule_review_applicnt_course_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
