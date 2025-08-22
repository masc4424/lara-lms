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