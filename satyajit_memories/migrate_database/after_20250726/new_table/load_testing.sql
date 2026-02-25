-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `load_testing`;
CREATE TABLE `load_testing` (
  `load_testing_id` int(11) NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_by` int(11) DEFAULT 1,
  PRIMARY KEY (`load_testing_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

INSERT INTO `load_testing` (`load_testing_id`, `created_at`, `created_by`) VALUES
(1,	'2025-03-19 11:54:36',	505);

-- 2025-08-08 01:56:56
