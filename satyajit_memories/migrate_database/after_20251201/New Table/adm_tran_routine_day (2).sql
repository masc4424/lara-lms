-- Adminer 4.8.1 MySQL 11.7.2-MariaDB dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_tran_routine_day`;
CREATE TABLE `adm_tran_routine_day` (
  `routine_day_id` int(11) NOT NULL AUTO_INCREMENT,
  `routine_header_id` int(11) NOT NULL,
  `day_name` enum('sun','mon','tue','wed','thu','fri','sat') DEFAULT NULL,
  `start_time` time NOT NULL,
  `duration` int(11) NOT NULL,
  `end_time` time NOT NULL,
  `user_id` int(11) NOT NULL COMMENT 'teacher role id who is taken class',
  `client_id` int(11) NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`routine_day_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 2025-12-11 07:12:11
