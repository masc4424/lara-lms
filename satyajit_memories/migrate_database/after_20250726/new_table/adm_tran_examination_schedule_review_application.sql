-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 30, 2025 at 01:42 PM
-- Server version: 11.7.2-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `pp3`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_examination_schedule_application`
--

CREATE TABLE `adm_tran_examination_schedule_review_application` (
  `examination_schedule_review_application_id` int(11) NOT NULL,
  `examination_schedule_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `registration_no` varchar(50) NOT NULL,
  `rejection_reason` varchar(255) DEFAULT NULL,
  `is_mig_student` enum('y','n') NOT NULL DEFAULT 'n',
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `is_approved` enum('y','n') NOT NULL DEFAULT 'n',
  `application_status` enum('p','sa','wp','pv','c','r') NOT NULL DEFAULT 'p',
  `reviewer_lebel_id` int(11) DEFAULT NULL,
  `reviewer_id` int(11) DEFAULT NULL,
  `approved_by` int(11) DEFAULT NULL,
  `ready_for_exam_enrolement` enum('y','n') NOT NULL DEFAULT 'n',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_tran_examination_schedule_application`
--
--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_examination_schedule_application`
--
ALTER TABLE `adm_tran_examination_schedule_review_application`
  ADD PRIMARY KEY (`examination_schedule_review_application_id`),
  ADD KEY `examination_schedule_id` (`examination_schedule_id`),
  ADD KEY `student_id` (`student_id`),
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
-- AUTO_INCREMENT for table `adm_tran_examination_schedule_application`
--
ALTER TABLE `adm_tran_examination_schedule_review_application`
  MODIFY `examination_schedule_review_application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
