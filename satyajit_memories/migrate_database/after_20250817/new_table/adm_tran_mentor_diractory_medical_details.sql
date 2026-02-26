-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2025 at 11:20 AM
-- Server version: 11.7.2-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pisquare`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_mentor_diractory_medical_details`
--

CREATE TABLE `adm_tran_mentor_diractory_medical_details` (
  `mentor_diractory_medical_details_id` int(11) NOT NULL,
  `mentor_diractory_id` int(11) NOT NULL,
  `medical_incidant_desc` text DEFAULT NULL,
  `incident_date` timestamp NULL DEFAULT NULL,
  `student_id` int(11) DEFAULT NULL COMMENT 'student id come from user table''s id type =''s''',
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `start_date` timestamp NULL DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_tran_mentor_diractory_medical_details`
--

INSERT INTO `adm_tran_mentor_diractory_medical_details` (`mentor_diractory_medical_details_id`, `mentor_diractory_id`, `medical_incidant_desc`, `incident_date`, `student_id`, `client_id`, `is_active`, `start_date`, `end_date`, `erp_id`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(9, 1, 'hiii hello', '2025-09-01 18:30:00', 556, 2, 'y', NULL, NULL, NULL, 148, '2025-09-03 10:49:59', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_mentor_diractory_medical_details`
--
ALTER TABLE `adm_tran_mentor_diractory_medical_details`
  ADD PRIMARY KEY (`mentor_diractory_medical_details_id`),
  ADD KEY `assign_exam_student_id` (`student_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_mentor_diractory_medical_details`
--
ALTER TABLE `adm_tran_mentor_diractory_medical_details`
  MODIFY `mentor_diractory_medical_details_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
