ALTER TABLE adm_tran_lesson_plan_units ADD COLUMN description TEXT NULL AFTER learning_outcome;

ALTER TABLE `adm_tran_course_structure` ADD `estimated_hour` DECIMAL(10,1) NULL DEFAULT NULL AFTER `description`;

ALTER TABLE `adm_client_settings_value`	ADD COLUMN `is_copy_prev_yr_course_structure` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_marking_scheme_publish_by_teacher`;

ALTER TABLE `adm_client_settings_value`	ADD COLUMN `is_blooms_required` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_copy_prev_yr_course_structure`;