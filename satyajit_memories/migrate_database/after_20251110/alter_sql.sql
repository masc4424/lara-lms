ALTER TABLE adm_mst_courses
ADD COLUMN created_by INT(11) AFTER updated_at,
ADD COLUMN updated_by INT(11) NULL AFTER created_by;

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_add_option`, `has_edit_option`, `has_delete_option`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES
(29,	'master_setup_authority',	'Authority',	'Authority',	' ',	' ',	'general',	'AuthorityModel',	'n',	'n',	'n',	'n',	23,	'y',	'2025-11-11 23:16:03',	NULL);

ALTER TABLE `adm_client_settings_value` ADD `organization_code` VARCHAR(60) NULL DEFAULT NULL AFTER `over_all_result_process_method`;

ALTER TABLE `users` ADD `identification_number_of` VARCHAR(255) NULL DEFAULT NULL AFTER `identification_number`;

ALTER TABLE `adm_tran_schedule_admit_card` CHANGE `examination_schedule_application_id` `exam_schedule_student_id` INT NOT NULL;

ALTER TABLE `adm_tran_schedule_admit_card` ADD `asst_controller_examinations` INT NULL DEFAULT NULL AFTER `admit_card_no`, ADD `controller_examination` INT NULL DEFAULT NULL AFTER `asst_controller_examinations`;

ALTER TABLE `adm_tran_exam_schedule_student` ADD `identification_number_of` VARCHAR(60) NULL DEFAULT NULL AFTER `registration_no`;

ALTER TABLE `adm_client_settings_value` ADD `admit_card_number_generate_methode` ENUM('d','rcc') NOT NULL DEFAULT 'd' AFTER `over_all_result_process_method`;

ALTER TABLE `adm_tran_exam_schedule_student` ADD `is_reguler` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `program_id`;

ALTER TABLE `adm_tran_exam_schedule_student` ADD `client_id` INT NULL AFTER `is_active`;

ALTER TABLE `adm_mst_program` ADD `naick_name` VARCHAR(60) NULL DEFAULT NULL AFTER `name`;

ALTER TABLE `adm_tran_schedule_admit_card` CHANGE `admit_card_number` `admit_card_number` BIGINT NOT NULL;

ALTER TABLE `users` ADD `signature_img` VARCHAR(255) NULL DEFAULT NULL AFTER `user_img`;

ALTER TABLE `adm_mst_courses` CHANGE `course_code` `course_code` VARCHAR(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;
 
ALTER TABLE `adm_trn_term` ADD `academic_year` VARCHAR(16) NOT NULL AFTER `end_date`;

ALTER TABLE `adm_tran_exam_schedule_room_allocation` DROP `from_roll_number`;

ALTER TABLE
    `adm_tran_routine_header` ADD `sun_start_time` TIME NULL DEFAULT NULL AFTER `end_time`,
    ADD `sun_duration` INT NULL DEFAULT NULL AFTER `sun_start_time`,
    ADD `mon_start_time` TIME NULL DEFAULT NULL AFTER `sun_duration`,
    ADD `mon_duration` INT NULL DEFAULT NULL AFTER `mon_start_time`,
    ADD `tue_start_time` TIME NULL DEFAULT NULL AFTER `mon_duration`,
    ADD `tue_duration` INT NULL DEFAULT NULL AFTER `tue_start_time`,
    ADD `wed_start_time` TIME NULL DEFAULT NULL AFTER `tue_duration`,
    ADD `wed_duration` INT NULL DEFAULT NULL AFTER `wed_start_time`,
    ADD `thu_start_time` TIME NULL DEFAULT NULL AFTER `wed_duration`,
    ADD `thu_duration` INT NULL DEFAULT NULL AFTER `thu_start_time`,
    ADD `fri_start_time` TIME NULL DEFAULT NULL AFTER `thu_duration`,
    ADD `fri_duration` INT NULL DEFAULT NULL AFTER `fri_start_time`,
    ADD `sat_start_time` TIME NULL DEFAULT NULL AFTER `fri_duration`,
    ADD `sat_duration` INT NULL DEFAULT NULL AFTER `sat_start_time`;
ALTER TABLE adm_tran_venue MODIFY total_capacity VARCHAR(50) NULL;

ALTER TABLE adm_tran_venue MODIFY code VARCHAR(30) NULL;

ALTER TABLE `adm_tran_exam_schedule_room_alloted_student` CHANGE `admit_card_number` `admit_card_number` BIGINT NOT NULL;

ALTER TABLE `adm_mst_courses` CHANGE `non_academic_exam_paper` `is_academic_course` ENUM('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y';

ALTER TABLE `adm_mst_courses` ADD `is_exam_paper` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `is_academic_course`;

ALTER TABLE `adm_tran_examination_schedule` ADD `result_nature` ENUM('r','c') NOT NULL DEFAULT 'r' COMMENT 'r=Regular,c=Custom' AFTER `is_graded_exam`;

ALTER TABLE
    `adm_tran_routine_header` ADD `sun_start_time` TIME NULL DEFAULT NULL AFTER `end_time`,
    ADD `sun_duration` INT NULL DEFAULT NULL AFTER `sun_start_time`,
    ADD `mon_start_time` TIME NULL DEFAULT NULL AFTER `sun_duration`,
    ADD `mon_duration` INT NULL DEFAULT NULL AFTER `mon_start_time`,
    ADD `tue_start_time` TIME NULL DEFAULT NULL AFTER `mon_duration`,
    ADD `tue_duration` INT NULL DEFAULT NULL AFTER `tue_start_time`,
    ADD `wed_start_time` TIME NULL DEFAULT NULL AFTER `tue_duration`,
    ADD `wed_duration` INT NULL DEFAULT NULL AFTER `wed_start_time`,
    ADD `thu_start_time` TIME NULL DEFAULT NULL AFTER `wed_duration`,
    ADD `thu_duration` INT NULL DEFAULT NULL AFTER `thu_start_time`,
    ADD `fri_start_time` TIME NULL DEFAULT NULL AFTER `thu_duration`,
    ADD `fri_duration` INT NULL DEFAULT NULL AFTER `fri_start_time`,
    ADD `sat_start_time` TIME NULL DEFAULT NULL AFTER `fri_duration`,
    ADD `sat_duration` INT NULL DEFAULT NULL AFTER `sat_start_time`;

ALTER TABLE `adm_tran_examination_schedule` ADD `result_nature` ENUM('r','c') NOT NULL DEFAULT 'r' COMMENT 'r=Regular,c=Custom' AFTER `is_graded_exam`;

ALTER TABLE `adm_client_settings_value` ADD `student_academic_structure_method` ENUM('up','sos') NOT NULL DEFAULT 'up' COMMENT '\'up\'->univercity program acadimic structure,\'sos\'->\'student onbording academic struture\'' AFTER `over_all_result_process_method`;

ALTER TABLE `adm_tran_routine_header` ADD `sun_user_id` INT NULL DEFAULT NULL AFTER `sat_duration`, ADD `mon_user_id` INT NULL DEFAULT NULL AFTER `sun_user_id`, ADD `tue_user_id` INT NULL DEFAULT NULL AFTER `mon_user_id`, ADD `wed_user_id` INT NULL DEFAULT NULL AFTER `tue_user_id`, ADD `thu_user_id` INT NULL DEFAULT NULL AFTER `wed_user_id`, ADD `fri_user_id` INT NULL DEFAULT NULL AFTER `thu_user_id`, ADD `sat_user_id` INT NULL DEFAULT NULL AFTER `fri_user_id`;

-- +++++++ only for piqure ++++
UPDATE `adm_client_settings_value` SET `student_academic_structure_method` = 'sos' WHERE `adm_client_settings_value`.`settings_value_id` = 1;
