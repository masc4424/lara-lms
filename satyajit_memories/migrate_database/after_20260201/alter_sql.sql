ALTER TABLE `adm_mst_examination_name` ADD `is_custom` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `description`;

ALTER TABLE `adm_tran_schedule_admit_card` CHANGE `admit_card_number` `admit_card_number` VARCHAR(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;

ALTER TABLE `adm_tran_schedule_admit_card` ADD `program_student_id` INT NULL DEFAULT NULL AFTER `admit_card_no`;

ALTER TABLE `adm_client_settings_value`
ADD COLUMN `is_custom_marks_schedule_exam` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `sync_central_domain_enable`;