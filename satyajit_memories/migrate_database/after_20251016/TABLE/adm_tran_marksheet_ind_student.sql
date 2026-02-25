-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_tran_marksheet_ind_student`;
CREATE TABLE `adm_tran_marksheet_ind_student` (
  `marksheet_ind_student_id` int(11) NOT NULL AUTO_INCREMENT,
  `marksheet_header_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `university_program_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL,
  `mst_courses_id` int(11) DEFAULT NULL,
  `client_id` int(11) NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`marksheet_ind_student_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2025-11-02 15:16:41
