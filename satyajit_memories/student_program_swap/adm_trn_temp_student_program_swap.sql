-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 14, 2025 at 12:35 PM
-- Server version: 8.0.40
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_arivoo_au_3`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_trn_temp_student_program_swap`
--

CREATE TABLE `adm_trn_temp_student_program_swap` (
  `temp_student_program_swap_id` int NOT NULL,
  `term_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `program_student_id` int DEFAULT NULL,
  `client_id` int DEFAULT NULL,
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
-- Indexes for table `adm_trn_temp_student_program_swap`
--
ALTER TABLE `adm_trn_temp_student_program_swap`
  ADD PRIMARY KEY (`temp_student_program_swap_id`),
  ADD KEY `term_id` (`temp_student_program_swap_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_trn_temp_student_program_swap`
--
ALTER TABLE `adm_trn_temp_student_program_swap`
  MODIFY `temp_student_program_swap_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
