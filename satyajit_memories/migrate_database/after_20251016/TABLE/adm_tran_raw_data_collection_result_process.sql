-- Adminer 4.8.1 MySQL 5.5.5-10.6.22-MariaDB-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `adm_tran_raw_data_collection_result_process`;
CREATE TABLE `adm_tran_raw_data_collection_result_process` (
  `raw_data_collection_result_process_id` int(11) NOT NULL AUTO_INCREMENT,
  `process_type` enum('t','er') NOT NULL DEFAULT 't' COMMENT 't=>''term waise'';er=>''exam_enrolement''	',
  `student_id` int(11) NOT NULL,
  `university_program_id` int(11) NOT NULL,
  `program_id` int(11) NOT NULL,
  `term_id` int(11) NOT NULL COMMENT 'this is resultprocess term',
  `mst_course_id` int(11) NOT NULL,
  `result_process_type` enum('ac','rv') NOT NULL DEFAULT 'ac',
  `gc_marking_scheme_header_id` int(11) NOT NULL,
  `tran_gc_marking_scheme_id` int(11) NOT NULL,
  `nevigate_type` enum('c','e','q','a') NOT NULL DEFAULT 'c',
  `examination_name_id` int(11) DEFAULT NULL,
  `custom_name` varchar(250) DEFAULT NULL,
  `weightage` int(11) NOT NULL,
  `examination_id` int(11) DEFAULT NULL,
  `total_marks` int(11) DEFAULT NULL,
  `get_score` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_by` int(11) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) DEFAULT NULL,
  PRIMARY KEY (`raw_data_collection_result_process_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=64 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- 2025-11-02 15:12:31
