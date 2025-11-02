-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_tran_selected_user_result_process`;
CREATE TABLE `adm_tran_selected_user_result_process` (
  `selected_user_result_process_id` int(11) NOT NULL AUTO_INCREMENT,
  `process_type` enum('t','er') NOT NULL DEFAULT 't' COMMENT 't=>''term waise'';er=>''exam_enrolement''',
  `examination_schedule_id` int(11) DEFAULT NULL,
  `student_id` int(11) NOT NULL,
  `university_program_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL COMMENT 'This is result process term',
  `mst_course_id` int(11) NOT NULL,
  `step_1_randnumber` int(11) NOT NULL,
  `rand_number` int(11) DEFAULT NULL,
  `result_process_type` enum('ac','rv') NOT NULL DEFAULT 'ac' COMMENT 'ac=>''academic process'',rv=>''review result process''',
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`selected_user_result_process_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2025-11-02 16:02:17
