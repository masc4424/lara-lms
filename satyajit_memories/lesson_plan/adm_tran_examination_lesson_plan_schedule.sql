-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 06, 2025 at 01:12 PM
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
-- Database: `mousami_20250404`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_examination_lesson_plan_schedule`
--

CREATE TABLE `adm_tran_examination_lesson_plan_schedule` (
  `examination_lesson_plan_schedule_id` int NOT NULL,
  `examination_lesson_plan_id` int NOT NULL,
  `routine_lesson_plan_session_id` int NOT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `created_by` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_examination_lesson_plan_schedule`
--
ALTER TABLE `adm_tran_examination_lesson_plan_schedule`
  ADD PRIMARY KEY (`examination_lesson_plan_schedule_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_examination_lesson_plan_schedule`
--
ALTER TABLE `adm_tran_examination_lesson_plan_schedule`
  MODIFY `examination_lesson_plan_schedule_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
