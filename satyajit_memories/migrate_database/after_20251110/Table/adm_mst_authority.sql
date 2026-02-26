-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_mst_authority`;
CREATE TABLE `adm_mst_authority` (
  `authority_id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `signature` text DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `is_elective` enum('y','n') NOT NULL DEFAULT 'n',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`authority_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `adm_mst_authority` (`authority_id`, `name`, `code`, `signature`, `client_id`, `start_date`, `end_date`, `erp_id`, `description`, `is_active`, `is_elective`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1,	'Asst. Controller of Examinations',	'ACE',	NULL,	2,	'2025-11-11',	NULL,	NULL,	NULL,	'y',	'n',	2,	'2025-01-01 17:54:52',	2,	'2025-11-11 19:38:30'),
(2,	'Controller of Examinations',	'CE',	NULL,	2,	'2025-11-11',	NULL,	NULL,	NULL,	'y',	'n',	2,	'2025-01-01 17:54:52',	2,	'2025-11-11 19:33:13');

-- 2025-11-11 19:39:17
