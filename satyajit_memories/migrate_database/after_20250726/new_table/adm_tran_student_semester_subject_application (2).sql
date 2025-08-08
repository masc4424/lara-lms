-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_tran_student_semester_subject_application`;
CREATE TABLE `adm_tran_student_semester_subject_application` (
  `student_semester_subject_application_id` int(11) NOT NULL AUTO_INCREMENT,
  `course_id` int(11) NOT NULL,
  `section_id` int(11) DEFAULT NULL,
  `user_id` int(11) NOT NULL COMMENT 'The user who is belong to 2 role',
  `term_id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `university_program_id` int(11) DEFAULT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `status` enum('a','r','ap') NOT NULL DEFAULT 'a' COMMENT 'a = Apply, r = Reject, ap = Approved',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_semester_subject_application_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `user_id` (`user_id`),
  KEY `term_id` (`term_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- 2025-08-01 05:34:56
