-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 05, 2025 at 11:18 AM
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
-- Table structure for table `adm_tran_mentor_assign`
--

CREATE TABLE `adm_tran_mentor_assign` (
  `mentor_assign_id` int(11) NOT NULL,
  `teacher__id` int(11) NOT NULL COMMENT 'teacher id come from user table''s id type=''s''',
  `student_id` int(11) DEFAULT NULL COMMENT 'student id come from user table''s id type =''s''',
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `start_date` timestamp NULL DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `change_mentor_request` enum('i','a','c','r') NOT NULL DEFAULT 'i',
  `change_mentor_reason` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_tran_mentor_assign`
--

INSERT INTO `adm_tran_mentor_assign` (`mentor_assign_id`, `teacher__id`, `student_id`, `client_id`, `is_active`, `start_date`, `end_date`, `erp_id`, `created_by`, `created_at`, `updated_by`, `updated_at`, `change_mentor_request`, `change_mentor_reason`) VALUES
(1, 148, 793, 2, 'n', '2025-08-29 08:01:19', '2025-08-29 11:10:31', NULL, 2, '2025-08-28 13:21:03', 2, '2025-08-29 11:10:31', 'c', NULL),
(2, 147, 793, 2, 'n', '2025-08-29 11:10:31', NULL, NULL, 2, '2025-08-28 13:21:03', 2, '2025-08-29 11:10:31', 'i', NULL),
(3, 123, 792, 2, 'n', '2025-08-29 11:13:17', NULL, NULL, 2, '2025-08-28 21:25:01', 2, '2025-08-29 11:13:17', 'i', NULL),
(4, 148, 792, 2, 'n', '2025-08-29 08:01:19', '2025-08-29 11:13:17', NULL, 2, '2025-08-29 08:01:19', 2, '2025-08-29 11:13:17', 'c', NULL),
(5, 148, 788, 2, 'n', '2025-08-29 08:04:18', '2025-08-29 11:21:24', NULL, 2, '2025-08-29 08:04:18', 2, '2025-08-29 11:21:24', 'c', NULL),
(6, 148, 555, 2, 'n', '2025-08-29 08:04:18', '2025-08-29 11:30:22', NULL, 2, '2025-08-29 08:04:18', 2, '2025-08-29 11:30:22', 'c', NULL),
(7, 123, 788, 2, 'n', '2025-08-29 11:21:24', NULL, NULL, 2, '2025-08-29 11:21:24', NULL, NULL, 'i', NULL),
(8, 123, 555, 2, 'n', '2025-08-29 11:30:22', NULL, NULL, 2, '2025-08-29 11:30:22', NULL, NULL, 'i', NULL),
(9, 148, 556, 2, 'n', '2025-08-29 11:31:20', '2025-09-03 21:23:19', NULL, 2, '2025-08-29 11:31:20', 2, '2025-09-03 21:23:19', 'c', 'sd cmdwnckjdw'),
(10, 148, 554, 2, 'y', '2025-08-29 11:31:20', NULL, NULL, 2, '2025-08-29 11:31:20', NULL, NULL, 'i', NULL),
(11, 148, 553, 2, 'y', '2025-08-29 11:31:20', NULL, NULL, 2, '2025-08-29 11:31:20', NULL, NULL, 'i', NULL),
(12, 148, 552, 2, 'n', '2025-08-29 11:31:20', '2025-09-04 11:34:40', NULL, 2, '2025-08-29 11:31:20', 2, '2025-09-04 11:34:40', 'c', NULL),
(13, 148, 547, 2, 'n', '2025-08-29 11:31:20', '2025-08-29 11:32:28', NULL, 2, '2025-08-29 11:31:20', 2, '2025-08-29 11:32:28', 'c', NULL),
(14, 123, 547, 2, 'n', '2025-08-29 11:32:28', NULL, NULL, 2, '2025-08-29 11:32:28', NULL, NULL, 'i', NULL),
(15, 60, NULL, 2, 'n', NULL, NULL, NULL, 2, '2025-08-29 12:22:43', NULL, NULL, 'i', NULL),
(16, 59, NULL, 2, 'n', NULL, NULL, NULL, 2, '2025-08-29 12:22:43', NULL, NULL, 'i', NULL),
(17, 147, 556, 2, 'n', '2025-09-03 21:00:24', '2025-09-04 11:01:05', NULL, 2, '2025-09-03 21:00:24', 2, '2025-09-04 11:01:05', 'c', 'sd cmdwnckjdw'),
(18, 123, 556, 2, 'n', '2025-09-03 21:23:19', '2025-09-04 11:24:14', NULL, 2, '2025-09-03 21:23:19', 556, '2025-09-04 11:24:14', 'a', 'please change'),
(19, 148, 556, 2, 'n', '2025-09-04 11:01:05', '2025-09-04 12:54:47', NULL, 2, '2025-09-04 11:01:05', 2, '2025-09-04 12:54:47', 'c', 'chngepls'),
(20, 123, 552, 2, 'n', '2025-09-04 11:34:40', '2025-09-04 11:36:41', NULL, 2, '2025-09-04 11:34:40', 2, '2025-09-04 11:36:41', 'c', NULL),
(21, 148, 552, 2, 'n', '2025-09-04 11:36:41', '2025-09-04 11:37:47', NULL, 2, '2025-09-04 11:36:41', 2, '2025-09-04 11:37:47', 'c', NULL),
(22, 147, 552, 2, 'n', '2025-09-04 11:37:47', NULL, NULL, 2, '2025-09-04 11:37:47', NULL, NULL, 'i', NULL),
(23, 60, 556, 2, 'n', '2025-09-04 12:54:47', '2025-09-04 13:41:38', NULL, 2, '2025-09-04 12:18:20', 2, '2025-09-04 13:41:38', 'c', 'gs/?fdgj\'\r\nd'),
(24, 54, NULL, 2, 'n', NULL, NULL, NULL, 2, '2025-09-04 12:18:20', NULL, NULL, 'i', NULL),
(25, 148, 793, 2, 'y', '2025-09-04 12:29:51', NULL, NULL, 2, '2025-09-04 12:29:51', NULL, NULL, 'i', NULL),
(26, 148, 792, 2, 'y', '2025-09-04 12:29:51', NULL, NULL, 2, '2025-09-04 12:29:51', NULL, NULL, 'i', NULL),
(27, 148, 556, 2, 'n', '2025-09-04 13:41:38', '2025-09-04 13:59:35', NULL, 2, '2025-09-04 13:41:38', 2, '2025-09-04 13:59:35', 'c', 'res'),
(28, 147, 556, 2, 'n', '2025-09-04 13:59:35', '2025-09-04 14:23:50', NULL, 2, '2025-09-04 13:57:20', 2, '2025-09-04 14:23:50', 'c', 'tryfhgvhjbj'),
(29, 146, 556, 2, 'y', '2025-09-04 14:23:50', '2025-09-04 14:25:03', NULL, 2, '2025-09-04 13:57:20', 2, '2025-09-04 14:25:41', 'r', 'b nm ,m'),
(30, 123, NULL, 2, 'y', NULL, NULL, NULL, 2, '2025-09-04 13:57:20', NULL, NULL, 'i', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_mentor_assign`
--
ALTER TABLE `adm_tran_mentor_assign`
  ADD PRIMARY KEY (`mentor_assign_id`),
  ADD KEY `assign_exam_teacher__id` (`teacher__id`),
  ADD KEY `assign_exam_student_id` (`student_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `created_by` (`created_by`),
  ADD KEY `updated_by` (`updated_by`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_mentor_assign`
--
ALTER TABLE `adm_tran_mentor_assign`
  MODIFY `mentor_assign_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
