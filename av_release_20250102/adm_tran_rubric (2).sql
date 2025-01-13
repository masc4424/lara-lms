-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2025 at 07:06 AM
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
-- Table structure for table `adm_tran_rubric`
--

CREATE TABLE `adm_tran_rubric` (
  `rubric_id` int NOT NULL,
  `client_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `term_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `tran_gc_marking_scheme_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `points` int DEFAULT NULL,
  `description` longtext,
  `announcement_file` varchar(255) DEFAULT NULL,
  `is_rapa` enum('y','n') NOT NULL DEFAULT 'n',
  `rapa_schedule_details_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `adm_tran_rubric`
--

INSERT INTO `adm_tran_rubric` (`rubric_id`, `client_id`, `program_id`, `term_id`, `university_program_id`, `academic_group_id`, `academic_struct_id`, `course_id`, `section_id`, `tran_gc_marking_scheme_id`, `name`, `points`, `description`, `announcement_file`, `is_rapa`, `rapa_schedule_details_id`, `created_at`, `created_by`, `is_active`, `updated_at`, `updated_by`) VALUES
(1, 76, NULL, NULL, NULL, NULL, NULL, 806, NULL, 4, 'Mc-attendence', 4, 'test contain', NULL, 'n', NULL, '2025-01-03 10:11:06', 76, 'y', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_rubric`
--
ALTER TABLE `adm_tran_rubric`
  ADD PRIMARY KEY (`rubric_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `program_id` (`program_id`),
  ADD KEY `term_id` (`term_id`),
  ADD KEY `university_program_id` (`university_program_id`),
  ADD KEY `academic_group_id` (`academic_group_id`),
  ADD KEY `academic_struct_id` (`academic_struct_id`),
  ADD KEY `course_id` (`course_id`),
  ADD KEY `section_id` (`section_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_rubric`
--
ALTER TABLE `adm_tran_rubric`
  MODIFY `rubric_id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
