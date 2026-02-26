-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 20, 2025 at 08:04 AM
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
-- Database: `arivoo`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_tran_examination_schedule_application`
--

CREATE TABLE `adm_tran_examination_schedule_application` (
  `examination_schedule_application_id` int(11) NOT NULL,
  `examination_schedule_id` int(11) NOT NULL,
  `student_id` int(11) DEFAULT NULL,
  `registration_no` varchar(50) NOT NULL,
  `is_mig_student` enum('y','n') NOT NULL DEFAULT 'n',
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `is_approved` enum('y','n') NOT NULL DEFAULT 'n',
  `application_status` enum('p','sa','wp','pv','c') NOT NULL DEFAULT 'p',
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

INSERT INTO `adm_tran_examination_schedule_application` (`examination_schedule_application_id`, `examination_schedule_id`, `student_id`, `registration_no`, `is_mig_student`, `client_id`, `is_active`, `is_approved`, `application_status`, `reviewer_lebel_id`, `reviewer_id`, `approved_by`, `ready_for_exam_enrolement`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, 1, NULL, 'STU-up-00000805', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(2, 1, NULL, 'STU-up-00001593', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(3, 1, NULL, 'STU-up-00001594', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(4, 1, NULL, 'STU-up-00001595', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(5, 1, NULL, 'STU-up-00001596', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(6, 1, NULL, 'STU-up-00001597', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(7, 1, NULL, 'STU-up-00002227', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(8, 1, NULL, 'STU-up-00002228', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(9, 1, NULL, 'STU-up-00002229', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(10, 1, NULL, 'STU-up-00002230', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(11, 1, NULL, 'STU-up-00002231', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(12, 1, NULL, 'STU-up-00002232', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(13, 1, NULL, 'STU-up-00002807', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(14, 1, NULL, 'STU-up-00002808', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(15, 1, NULL, 'STU-up-00002809', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(16, 1, NULL, 'STU-up-00002810', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(17, 1, NULL, 'STU-up-00002811', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(18, 1, NULL, 'STU-up-00002812', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(19, 1, NULL, 'STU-up-00002813', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(20, 1, NULL, 'STU-up-00002814', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(21, 1, NULL, 'STU-up-00002815', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(22, 1, NULL, 'STU-up-00002816', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(23, 1, NULL, 'STU-up-00002817', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(24, 1, NULL, 'STU-up-00002818', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(25, 1, NULL, 'STU-up-00002819', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(26, 1, NULL, 'STU-up-00002820', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(27, 1, NULL, 'STU-up-00002821', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(28, 1, NULL, 'STU-up-00002822', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(29, 1, NULL, 'STU-up-00002823', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(30, 1, NULL, 'STU-up-00002824', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(31, 1, NULL, 'STU-up-00002825', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(32, 1, NULL, 'STU-up-00002826', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(33, 1, NULL, 'STU-up-00002827', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(34, 1, NULL, 'STU-up-00002828', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(35, 1, NULL, 'STU-up-00002829', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(36, 1, NULL, 'STU-up-00002830', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(37, 1, NULL, 'STU-up-00002831', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(38, 1, NULL, 'STU-up-00002832', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(39, 1, NULL, 'STU-up-00002833', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(40, 1, NULL, 'STU-up-00002834', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(41, 1, NULL, 'STU-up-00002835', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(42, 1, NULL, 'STU-up-00002836', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(43, 1, NULL, 'STU-up-00002837', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(44, 1, NULL, 'STU-up-00002838', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(45, 1, NULL, 'STU-up-00002839', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(46, 1, NULL, 'STU-up-00002840', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(47, 1, NULL, 'STU-up-00002841', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(48, 1, NULL, 'STU-up-00003642', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(49, 1, NULL, 'STU-up-00003643', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(50, 1, NULL, 'STU-up-00003644', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(51, 1, NULL, 'STU-up-00003645', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(52, 1, NULL, 'STU-up-00003646', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(53, 1, NULL, 'STU-up-00003647', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(54, 1, NULL, 'STU-up-00003648', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(55, 1, NULL, 'STU-up-00003649', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(56, 1, NULL, 'STU-up-00003650', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(57, 1, NULL, 'STU-up-00003651', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(58, 1, NULL, 'STU-up-00003652', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(59, 1, NULL, 'STU-up-00003653', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(60, 1, NULL, 'STU-up-00003654', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(61, 1, NULL, 'STU-up-00003655', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(62, 1, NULL, 'STU-up-00003656', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(63, 1, NULL, 'STU-up-00004015', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(64, 1, NULL, 'STU-up-00004016', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(65, 1, NULL, 'STU-up-00004017', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(66, 1, NULL, 'STU-up-00004018', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(67, 1, NULL, 'STU-up-00004019', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(68, 1, NULL, 'STU-4425', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(69, 1, NULL, 'STU-4634', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(70, 1, NULL, 'STU-4636', 'y', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'y', 76, '2025-05-10 07:59:13', NULL, NULL),
(129, 1, 2810, 'AU/2022/0008677', 'n', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'n', 2810, '2025-05-12 10:24:17', NULL, NULL),
(130, 5, 2810, 'AU/2022/0008677', 'n', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'n', 2810, '2025-05-13 07:28:20', NULL, NULL),
(132, 6, 1597, 'AU/2023/0009378', 'n', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'n', 1597, '2025-05-16 06:48:59', NULL, '2025-05-19 12:05:28'),
(133, 5, 2228, 'AU/2023/0009873', 'n', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'n', 2228, '2025-05-16 07:01:53', NULL, NULL),
(134, 6, 1593, 'AU/2023/0010342', 'n', 76, 'y', 'n', 'p', NULL, NULL, NULL, 'n', 1593, '2025-05-16 07:05:43', NULL, '2025-05-19 11:25:52'),
(138, 6, 2232, 'AU/2023/0009201', 'n', 76, 'y', 'n', 'sa', NULL, NULL, NULL, 'n', 2232, '2025-05-16 12:13:46', NULL, '2025-05-16 12:20:41'),
(139, 5, 2232, 'AU/2023/0009201', 'n', 76, 'y', 'n', 'sa', NULL, NULL, NULL, 'n', 2232, '2025-05-16 12:43:17', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_examination_schedule_application`
--
ALTER TABLE `adm_tran_examination_schedule_application`
  ADD PRIMARY KEY (`examination_schedule_application_id`),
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
ALTER TABLE `adm_tran_examination_schedule_application`
  MODIFY `examination_schedule_application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=140;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
