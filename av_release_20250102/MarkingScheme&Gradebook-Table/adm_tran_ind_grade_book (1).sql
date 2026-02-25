-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 29, 2025 at 10:27 AM
-- Server version: 8.0.35
-- PHP Version: 8.1.17

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_arivoo_62`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_ind_grade_book`
--

CREATE TABLE `adm_tran_ind_grade_book` (
  `ind_grade_book_id` int NOT NULL,
  `tran_gc_marking_scheme_id` int DEFAULT NULL,
  `examination_id` int DEFAULT NULL,
  `student_id` int NOT NULL,
  `course_id` int DEFAULT NULL COMMENT 'active course',
  `total_marks` int DEFAULT NULL,
  `get_score` decimal(10,2) NOT NULL,
  `data_origin` enum('s','m') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT '''s''->system genarated;''m''->menual',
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
-- Indexes for table `adm_tran_ind_grade_book`
--
ALTER TABLE `adm_tran_ind_grade_book`
  ADD PRIMARY KEY (`ind_grade_book_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_ind_grade_book`
--
ALTER TABLE `adm_tran_ind_grade_book`
  MODIFY `ind_grade_book_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
