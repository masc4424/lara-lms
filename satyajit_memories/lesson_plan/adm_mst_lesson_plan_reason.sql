-- Adminer 4.8.1 MySQL 5.5.5-10.6.18-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_mst_lesson_plan_reason`;
CREATE TABLE `adm_mst_lesson_plan_reason` (
  `lesson_plan_reason_id` int(11) NOT NULL AUTO_INCREMENT,
  `routine_lesson_plan_session_id` int(11) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_reason_id`),
  KEY `client_id` (`client_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=39 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2025-03-24 10:03:08
