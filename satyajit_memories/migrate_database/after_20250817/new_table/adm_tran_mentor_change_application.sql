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
-- Table structure for table `adm_tran_mentor_change_application`
--

CREATE TABLE `adm_tran_mentor_change_application` (
  `change_application_id` int(11) NOT NULL,
  `mentor_assign_id` int(11) NOT NULL,
  `change_mentor_request` enum('i','a','c','r') NOT NULL DEFAULT 'i',
  `change_mentor_reason` text DEFAULT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  `is_active` enum('y','n') NOT NULL DEFAULT 'y'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `adm_tran_mentor_change_application`
--

INSERT INTO `adm_tran_mentor_change_application` (`change_application_id`, `mentor_assign_id`, `change_mentor_request`, `change_mentor_reason`, `created_by`, `created_at`, `updated_by`, `updated_at`, `is_active`) VALUES
(26, 27, 'c', ',m ,.m.,m.,', 556, '2025-09-04 13:53:46', 2, '2025-09-04 13:59:35', 'n'),
(27, 27, 'c', 'res', 556, '2025-09-04 13:55:56', 2, '2025-09-04 13:59:35', 'n'),
(28, 28, 'c', 'tryfhgvhjbj', 556, '2025-09-04 14:22:42', 2, '2025-09-04 14:23:50', 'n'),
(29, 29, 'r', 'b nm ,m', 556, '2025-09-04 14:25:03', 2, '2025-09-04 14:25:41', 'n');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_tran_mentor_change_application`
--
ALTER TABLE `adm_tran_mentor_change_application`
  ADD PRIMARY KEY (`change_application_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_tran_mentor_change_application`
--
ALTER TABLE `adm_tran_mentor_change_application`
  MODIFY `change_application_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
