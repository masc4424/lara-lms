-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 06, 2025 at 07:08 AM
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
-- Table structure for table `adm_mst_ind_student_custom_marking_scheme_val`
--

CREATE TABLE `adm_mst_ind_student_custom_marking_scheme_val` (
  `ind_student_custom_marking_scheme_val_id` int NOT NULL,
  `tran_gc_marking_scheme_id` int NOT NULL,
  `student_id` int NOT NULL,
  `course_id` int NOT NULL COMMENT 'active course',
  `get_score` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_mst_ind_student_custom_marking_scheme_val`
--
ALTER TABLE `adm_mst_ind_student_custom_marking_scheme_val`
  ADD PRIMARY KEY (`ind_student_custom_marking_scheme_val_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_mst_ind_student_custom_marking_scheme_val`
--
ALTER TABLE `adm_mst_ind_student_custom_marking_scheme_val`
  MODIFY `ind_student_custom_marking_scheme_val_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
