-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 07, 2025 at 09:04 AM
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
-- Table structure for table `adm_mst_availability`
--

CREATE TABLE `adm_mst_availability` (
  `availability_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_mst_availability`
--

INSERT INTO `adm_mst_availability` (`availability_id`, `name`, `is_active`, `created_at`, `updated_at`) VALUES
(1, 'Permanent', 'y', '2025-08-06 20:09:03', '0000-00-00 00:00:00'),
(2, 'Contractual', 'y', '2025-08-06 20:09:33', '0000-00-00 00:00:00'),
(3, 'Remuneration', 'y', '2025-08-06 20:09:49', '0000-00-00 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_mst_availability`
--
ALTER TABLE `adm_mst_availability`
  ADD PRIMARY KEY (`availability_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_mst_availability`
--
ALTER TABLE `adm_mst_availability`
  MODIFY `availability_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
