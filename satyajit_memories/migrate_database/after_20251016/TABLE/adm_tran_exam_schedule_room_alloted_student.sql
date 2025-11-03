-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 22, 2025 at 09:54 AM
-- Server version: 8.0.33
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `arivoo_pp_8`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_exam_schedule_room_alloted_student`
--

CREATE TABLE `adm_tran_exam_schedule_room_alloted_student` (
  `exam_schedule_room_alloted_student_id` int NOT NULL,
  `exam_schedule_room_allocation_id` int NOT NULL,
  `examination_schedule_application_id` int NOT NULL,
  `registration_no` varchar(60) COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_exam_schedule_room_alloted_student`
--
ALTER TABLE `adm_tran_exam_schedule_room_alloted_student`
  ADD PRIMARY KEY (`exam_schedule_room_alloted_student_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_exam_schedule_room_alloted_student`
--
ALTER TABLE `adm_tran_exam_schedule_room_alloted_student`
  MODIFY `exam_schedule_room_alloted_student_id` int NOT NULL AUTO_INCREMENT;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
