ALTER TABLE adm_tran_lesson_plan_units ADD COLUMN description TEXT NULL AFTER learning_outcome;

ALTER TABLE `adm_tran_course_structure` ADD `estimated_hour` DECIMAL(10,1) NULL DEFAULT NULL AFTER `description`;

ALTER TABLE `adm_client_settings_value`	ADD COLUMN `is_copy_prev_yr_course_structure` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_marking_scheme_publish_by_teacher`;

ALTER TABLE `adm_client_settings_value`	ADD COLUMN `is_blooms_required` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_copy_prev_yr_course_structure`;

ALTER TABLE `adm_mst_course_type` ADD `slag` VARCHAR(255) NULL DEFAULT NULL AFTER `name`;

ALTER TABLE `adm_mst_examination_configuration` ADD `is_course_specific_question` ENUM('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y' AFTER `question_navigation`;

ALTER TABLE adm_tran_api_import_details MODIFY COLUMN c2 LONGTEXT;

ALTER TABLE `adm_tran_student_semester_subject_application` ADD `program_student_id` int(11) NOT NULL AFTER `student_semester_subject_application_id`;

ALTER TABLE  adm_trn_term ADD COLUMN is_department_specific ENUM('y','n') DEFAULT 'n' AFTER is_admission;

ALTER TABLE `courses` CHANGE `course_code` `course_code` VARCHAR(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;

ALTER TABLE `adm_trn_term` ADD `referral_term_id` INT NULL DEFAULT NULL AFTER `term_name`;

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (25, 'master_setup_groups', 'Group', 'Group', ' ', ' ', 'routine', 'GroupModel', 'n', 20, 'y', '2025-08-18 16:46:03', NULL);

ALTER TABLE `adm_tran_course_student` ADD `group_id` INT NULL DEFAULT NULL AFTER `section_id`;

INSERT INTO `permissions` (`id`, `name`, `label_name`, `description`, `guard_name`, `module_id`, `parents_id`, `spacial_case`, `is_last_node`, `ordering`, `created_at`, `updated_at`) VALUES (771, 'master_setup_groups', 'Group', 'Permission to view/add Group.', 'web', 1, 76, 'n', 'y', 16, '2028-07-13 15:54:00', NULL);

ALTER TABLE languages ADD COLUMN client_id VARCHAR(255) AFTER `def`;

ALTER TABLE adm_mst_result_formate_marks_divition MODIFY COLUMN marks_from DECIMAL(10,2) NULL;

ALTER TABLE adm_mst_result_formate_marks_divition MODIFY COLUMN marks_from DECIMAL(10,2) NULL;

ALTER TABLE adm_mst_result_formate_marks_divition MODIFY COLUMN name VARCHAR(100) NULL;

ALTER TABLE adm_mst_result_formate_marks_divition MODIFY COLUMN description VARCHAR(100) NULL;

ALTER TABLE `adm_mst_gc_marking_scheme_header` ADD `course_category_id` int(11) NOT NULL AFTER `client_id`;

ALTER TABLE `adm_client_settings_value` ADD `marking_scheme_value` enum('with_flat_value','with_percentage_value') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'with_percentage_value' AFTER `section_create_method`;

ALTER TABLE `adm_tran_venue` ADD `venue_type_id` int NOT NULL AFTER `account_struct_id`;

ALTER TABLE `adm_tran_gc_marking_scheme` ADD `category_calender_activity_id` int(11) NOT NULL AFTER `custom_name`;

ALTER TABLE `adm_tran_venue` ADD `is_exam_venue` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_default_venue`;

ALTER TABLE `adm_client_settings_value` ADD `pre_exam_automation` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_blooms_required`;

ALTER TABLE `adm_tran_examination_schedule` ADD `pre_exam_automation_status` ENUM('p','c','f') NOT NULL DEFAULT 'p' COMMENT 'p=pending,c=completed,f=failure' AFTER `academic_struct_id`;

ALTER TABLE `adm_tran_examination_schedule` ADD `pre_exam_automation_failure_reason` VARCHAR(255) NULL DEFAULT NULL AFTER `pre_exam_automation_status`;

ALTER TABLE `adm_tran_examination_schedule` ADD `admit_card_generate_status` ENUM('p','c','f') NOT NULL DEFAULT 'p' COMMENT 'p=pending,c=completed,f=failure' AFTER `pre_exam_automation_failure_reason`;

ALTER TABLE `adm_mst_gc_marking_scheme_header`
CHANGE `course_category_id` `course_category_id` int(11) NULL AFTER `client_id`;

ALTER TABLE `adm_tran_gc_marking_scheme`
CHANGE `category_calender_activity_id` `category_calender_activity_id` int(11) NULL AFTER `custom_name`;

ALTER TABLE `adm_tran_routine_header`
	CHANGE COLUMN `routine_categories` `routine_categories` ENUM('Classes','Exams','Mentor Session') NOT NULL DEFAULT 'Classes' COLLATE 'latin1_swedish_ci' AFTER `online_platform`,
	CHANGE COLUMN `course_id` `course_id` INT(11) NULL DEFAULT NULL AFTER `program_id`;

ALTER TABLE `adm_tran_routine`
	CHANGE COLUMN `routine_categories` `routine_categories` ENUM('Classes','Exams','Mentor Session') NOT NULL DEFAULT 'Classes' COLLATE 'latin1_swedish_ci' AFTER `online_platform`;

DELETE cs.* FROM `adm_tran_course_student` as cs  LEFT JOIN users as u on u.id = cs.user_id where u.id is null;

delete cs.* FROM `adm_trn_course_user` as cs LEFT JOIN users as u on u.id = cs.user_id where u.id is null;

ALTER TABLE `adm_tran_api_import_details` ADD `process_loc_rand_number` INT NULL DEFAULT NULL AFTER `record_status`;

ALTER TABLE `master_setup_header` ADD `has_add_option` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `model_name`;
 
UPDATE `master_setup_header` SET `has_add_option` = 'n' WHERE `master_setup_header`.`id` = 11;

ALTER TABLE adm_tran_program_student ADD COLUMN is_delete ENUM('y','n') NOT NULL DEFAULT 'n' AFTER is_active;

ALTER TABLE `adm_client_settings_value` ADD `attendance_grace_period_for_teacher` INT NULL DEFAULT '2' AFTER `is_section_order`;

ALTER TABLE `adm_tran_matching_option` CHANGE `left_option` `left_option` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL, CHANGE `right_option` `right_option` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL;