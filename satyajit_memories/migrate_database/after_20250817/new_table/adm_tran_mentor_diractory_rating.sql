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
-- Table structure for table `adm_tran_mentor_diractory_rating`
--

CREATE TABLE `adm_tran_mentor_diractory_rating` (
  `mentor_diractory_rating_id` int(11) NOT NULL,
  `mentor_diractory_id` int(11) NOT NULL,
  `reason_esc` int(11) DEFAULT NULL,
  `number_of_rating` enum('0','1','2','3','4','5') DEFAULT '0',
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
-- Dumping data for table `adm_tran_mentor_diractory_rating`
--

INSERT INTO `adm_tran_mentor_diractory_rating` (`mentor_diractory_rating_id`, `mentor_diractory_id`, `reason_esc`, `number_of_rating`, `student_id`, `client_id`, `is_active`, `start_date`, `end_date`, `erp_id`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 1, 2, '3', 556, 2, 'y', NULL, NULL, NULL, 556, '2025-09-03 23:06:38', NULL, '2025-09-03 23:06:38'),
(2, 2, 3, '3', 556, 2, 'y', NULL, NULL, NULL, 556, '2025-09-04 11:23:29', NULL, '2025-09-04 11:23:29'),
(3, 3, 2, '5', 556, 2, 'y', NULL, NULL, NULL, 556, '2025-09-04 11:23:47', NULL, '2025-09-04 11:23:47');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_mentor_diractory_rating`
--
ALTER TABLE `adm_tran_mentor_diractory_rating`
  ADD PRIMARY KEY (`mentor_diractory_rating_id`),
  ADD KEY `assign_exam_student_id` (`student_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_mentor_diractory_rating`
--
ALTER TABLE `adm_tran_mentor_diractory_rating`
  MODIFY `mentor_diractory_rating_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
