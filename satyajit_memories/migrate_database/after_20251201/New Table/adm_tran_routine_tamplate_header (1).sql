-- Adminer 4.8.1 MySQL 11.7.2-MariaDB dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_tran_routine_tamplate_header`;
CREATE TABLE `adm_tran_routine_tamplate_header` (
  `routine_tamplate_header_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `client_id` int(11) NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `sun` enum('y','n') NOT NULL DEFAULT 'n',
  `mon` enum('y','n') NOT NULL DEFAULT 'n',
  `tue` enum('y','n') NOT NULL DEFAULT 'n',
  `wed` enum('y','n') NOT NULL DEFAULT 'n',
  `thu` enum('y','n') NOT NULL DEFAULT 'n',
  `fri` enum('y','n') NOT NULL DEFAULT 'n',
  `sat` enum('y','n') NOT NULL DEFAULT 'n',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`routine_tamplate_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 2025-12-11 07:13:11
