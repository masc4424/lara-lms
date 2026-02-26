-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 29, 2025 at 10:34 AM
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
-- Database: `lms_arivoo_rcc_1`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_gc_marking_scheme_mst_course`
--

CREATE TABLE `adm_gc_marking_scheme_mst_course` (
  `gc_marking_scheme_course_id` int NOT NULL,
  `gc_marking_scheme_header_id` int NOT NULL,
  `mst_course_id` int NOT NULL COMMENT 'this is active course id',
  `grading_process` enum('i','m','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT 'i=initial,m=manual,s=autumatic',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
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
-- Indexes for table `adm_gc_marking_scheme_mst_course`
--
ALTER TABLE `adm_gc_marking_scheme_mst_course`
  ADD PRIMARY KEY (`gc_marking_scheme_course_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_gc_marking_scheme_mst_course`
--
ALTER TABLE `adm_gc_marking_scheme_mst_course`
  MODIFY `gc_marking_scheme_course_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
