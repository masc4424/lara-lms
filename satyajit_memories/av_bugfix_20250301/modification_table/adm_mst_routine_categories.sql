-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Mar 03, 2025 at 07:18 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `lms_arivoo_pp_1`
--

-- --------------------------------------------------------

--
-- Table structure for table `adm_mst_routine_categories`
--

CREATE TABLE `adm_mst_routine_categories` (
  `category_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `client_id` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `adm_mst_routine_categories`
--

INSERT INTO `adm_mst_routine_categories` (`category_id`, `name`, `client_id`, `description`, `is_active`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(116, 'Category 1', 76, NULL, 'y', 0, '2025-03-02 09:03:40', NULL, '2025-03-02 09:03:40'),
(117, 'Category 2', 76, NULL, 'y', 0, '2025-03-02 09:03:53', NULL, '2025-03-02 09:03:53');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `adm_mst_routine_categories`
--
ALTER TABLE `adm_mst_routine_categories`
  ADD PRIMARY KEY (`category_id`),
  ADD KEY `client_id` (`client_id`),
  ADD KEY `is_active` (`is_active`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `adm_mst_routine_categories`
--
ALTER TABLE `adm_mst_routine_categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=118;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
