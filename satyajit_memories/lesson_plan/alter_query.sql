ALTER TABLE `adm_mst_examination_configuration` ADD `is_pop_quiz` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_testgurad`;

-- ALTER TABLE `adm_tran_examination` ADD `pop_quiz_duration` INT NULL DEFAULT NULL AFTER `duration`;

-- ALTER TABLE `adm_tran_examination` ADD `pop_quiz_status` ENUM('c','p') NOT NULL DEFAULT 'p' AFTER `pop_quiz_order_number`;

ALTER TABLE `adm_mst_examination_lesson_plan` ADD `exam_type` ENUM('q','a') NOT NULL DEFAULT 'q' COMMENT 'q=quiz,a=assessment' AFTER `pop_quiz_order_number`, ADD `validity_type` ENUM('d','h') NULL DEFAULT NULL COMMENT 'd=day,h=hour' AFTER `exam_type`, ADD `validity` INT NULL DEFAULT NULL AFTER `validity_type`;

INSERT INTO `adm_mst_examination_configuration` (`is_template`, `map_template_id`, `examination_name_id`, `examination_schedule_id`, `examination_schedule_details_id`, `rapa_schedule_id`, `rapa_schedule_details_id`, `break_between_pls_gd`, `exam_method`, `is_graded_exam`, `integrated_course_id`, `attachment_allow_for_subjective_exam`, `proctoring_type`, `no_student_per_invigilator`, `no_student_in_gd`, `exam_template_type`, `configuration_name`, `schedule_type`, `description`, `question_navigation`, `shuffle_question`, `shuffle_question_option`, `exam_review_by_student`, `total_marks`, `pass_marks`, `have_grace_time`, `grace_time`, `is_fixed_end_time`, `duration`, `is_end_time_alert`, `endtimealert_duration`, `all_question_one_file_upload`, `individual_question_file_upload`, `client_id`, `is_active`, `is_testgurad`, `is_pop_quiz`, `publish_date`, `end_date`, `submission_type`, `is_nat_exam_format`, `nat_number_of_q_p_set`, `number_of_set`, `number_of_suffle_set`, `number_of_selective_exam_paper`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES ('n', NULL, 1, NULL, NULL, NULL, NULL, NULL, 'on', 'n', NULL, 'n', 'cen', NULL, NULL, 'ns', 'POP QUIZ', 'npt', '<p>POP Quiz</p>', 'y', 'n', 'n', 'n', 100.00, NULL, 'off', NULL, 'off', 60, 'off', 0, 'y', 'n', 1, 'y', 'n', 'y', NULL, NULL, NULL, 'n', NULL, NULL, NULL, NULL, 250, '2025-03-20 15:14:14', NULL, NULL);
INSERT INTO `adm_mst_examination_configuration_details` (`examination_configuration_id`, `group_name`, `course_id`, `pass_marks`, `question_marks`, `negative_marks`, `partial_marks`, `total_marks`, `max_attempt_question`, `total_number_question`, `duration_in_minutes`, `note`, `publish_date`, `end_date`, `no_of_attempt`, `submission_type`, `client_id`, `status`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES (30, NULL, NULL, 20, NULL, NULL, NULL, NULL, 10, 10, 60, NULL, NULL, NULL, NULL, NULL, 1, 'on', 250, '2025-03-20 15:14:15', NULL, NULL);

-- ALTER TABLE `adm_mst_routine_lesson_plan_session` ADD `course_id` INT NOT NULL COMMENT 'this is active course id' AFTER `teacher_lesson_plan_course_session_id`;

-- ALTER TABLE `adm_tran_assign_exam_student` ADD `routine_lesson_plan_session_id` INT NULL DEFAULT NULL AFTER `rapa_schedule_details_exam_time_id`;

-- ALTER TABLE `adm_tran_assign_exam_teacher` ADD `routine_lesson_plan_session_id` INT NULL DEFAULT NULL AFTER `schedule_user_type`;

ALTER TABLE `adm_client_settings_value`
ADD `activity_log_enable` enum('y','n') NOT NULL DEFAULT 'y' AFTER `enable_s3_configuration`,

ADD `activity_log_enable_with_third_party_api_enable` enum('y','n') NOT NULL DEFAULT 'n' AFTER `activity_log_enable`,

ADD `lesson_plan_assesment_quiz_assign_student_manually` enum('y','n') NOT NULL DEFAULT 'n' AFTER `activity_log_enable_with_third_party_api_enable`;

ALTER TABLE `adm_mst_examination_lesson_plan` CHANGE `validity_type` `validity_type` ENUM('d','h','m') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL COMMENT 'd=day,h=hour,m=minute';

ALTER TABLE `adm_tran_examination` ADD `is_lesson_plan` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `has_manual_submit`;

ALTER TABLE adm_tran_examination
DROP COLUMN pop_quiz_duration,
DROP COLUMN pop_quiz_status;

ALTER TABLE `adm_mst_examination_lesson_plan` ADD `status` ENUM('y','n') NOT NULL DEFAULT 'n' COMMENT 'y => create complete, n=> create incomplete' AFTER `validity`;

ALTER TABLE `adm_mst_routine_lesson_plan_session` ADD `partial_status` enum('i','p','c') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'i' COMMENT '\'i\'=incomplete, \'p\'=partial, \'c\'=complete' AFTER `is_active`;

ALTER TABLE `adm_tran_assign_exam_student` ADD `routine_lesson_plan_session_id` int(11) NULL;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` CHANGE `created_by` `created_by` int(11) NOT NULL AFTER `end_time`;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` CHANGE `created_at` `created_at` timestamp NOT NULL AFTER `created_by`;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule`CHANGE `created_at` `created_at` timestamp NOT NULL ON UPDATE CURRENT_TIMESTAMP AFTER `created_by`;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule`CHANGE `created_at` `created_at` timestamp NULL ON UPDATE CURRENT_TIMESTAMP AFTER `created_by`;

ALTER TABLE `adm_tran_assign_exam_teacher` ADD `routine_lesson_plan_session_id` int(11) NULL AFTER `client_id`;

ALTER TABLE `adm_mst_routine_lesson_plan_session` ADD `is_leaderboard_publish` enum('y','n') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'n' AFTER `is_active`;

-- Amit 17/07/2025
ALTER TABLE `adm_tran_examination_lesson_plan_schedule` CHANGE `examination_lesson_plan_id` `examination_lesson_plan_id` INT NULL DEFAULT NULL, CHANGE `routine_lesson_plan_session_id` `routine_lesson_plan_session_id` INT NULL DEFAULT NULL;




INSERT INTO `adm_mst_question_type` (`question_type_id`, `menual_order`, `name`, `description`, `hint_text`, `is_active`, `client_id`, `created_at`, `created_by`, `updated_at`, `updated_by`) VALUES (NULL, '1', 'Survey', 'Survey', 'Survey', 'n', '1', '2022-12-27 00:00:43', '0', '2024-02-12 07:09:15', NULL);

ALTER TABLE `adm_tran_question` ADD `course_survey_question_id` INT NULL DEFAULT NULL AFTER `marge_by_db_question_id`;

ALTER TABLE `adm_mst_examination_configuration` ADD `is_default` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `client_id`;

ALTER TABLE `adm_tran_examination` ADD `course_survey_id` INT NULL DEFAULT NULL AFTER `is_lesson_plan`;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` CHANGE `examination_lesson_plan_id` `examination_lesson_plan_id` INT NULL DEFAULT NULL, CHANGE `routine_lesson_plan_session_id` `routine_lesson_plan_session_id` INT NULL DEFAULT NULL;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `examination_id` INT NULL DEFAULT NULL AFTER `examination_lesson_plan_schedule_id`;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `course_survey_header_id` INT NULL DEFAULT NULL AFTER `routine_lesson_plan_session_id`;

ALTER TABLE `adm_tran_assign_exam_student` ADD `course_survey_header_id` INT NULL DEFAULT NULL AFTER `routine_lesson_plan_session_id`;

ALTER TABLE `adm_mst_examination_configuration` ADD `course_survey_id` INT NULL DEFAULT NULL AFTER `examination_schedule_details_id`;


ALTER TABLE `adm_tran_question_option` ADD `course_survey_answer_id` INT NULL DEFAULT NULL AFTER `question_id`;







ALTER TABLE oauth_clients
ADD COLUMN reciver_secret VARCHAR(255) NULL DEFAULT NULL AFTER secret,
ADD COLUMN reciever ENUM('central','others') DEFAULT NULL COMMENT 'Domain Type' AFTER reciver_secret,
ADD COLUMN receiver_code VARCHAR(255) NULL DEFAULT NULL AFTER reciever,
ADD COLUMN type ENUM('d', 's', 'r') NOT NULL DEFAULT 'd' COMMENT 'd = default, s = sender, r = receiver' AFTER revoked,
ADD COLUMN user_type ENUM('s','t','e','a','d') NOT NULL DEFAULT 'd' COMMENT 's=student, t=teacher, e=employee, a=admin, d=default' AFTER type,
ADD COLUMN app_type ENUM('sso','rest_api') DEFAULT NULL COMMENT 'Type of application' AFTER user_type,
ADD COLUMN lms_client_id INT NULL DEFAULT NULL AFTER ios_force_logout,
ADD COLUMN lms_client_code VARCHAR(255) NULL DEFAULT NULL AFTER lms_client_id;

ALTER TABLE `adm_tran_examination`
ADD COLUMN `pop_quiz_duration` INT(11) NULL AFTER `duration`;

ALTER TABLE `settings`
ADD `microsoft_login` INT NULL DEFAULT NULL COMMENT '1=enable' AFTER `google_login_enable`;

ALTER TABLE `users`
ADD COLUMN `sync_to_parent` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `user_img_sync_with_ai`,
ADD COLUMN `lms_sso_authkey` VARCHAR(255) NULL AFTER `secret_key`,
ADD COLUMN `lms_sso_authkey_created` DATETIME NULL AFTER `lms_sso_authkey`;



ALTER TABLE `adm_mst_gender` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;
ALTER TABLE `adm_mst_university_program` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;

ALTER TABLE `adm_trn_term` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER 

`updated_at`;ALTER TABLE `adm_mst_program` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;

ALTER TABLE `adm_mst_courses` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `is_deleted`;


ALTER TABLE `adm_mst_routine_categories` ADD `erp_id` VARCHAR(60) NULL DEFAULT NULL AFTER `updated_at`;



==========================  ERP-id data set ==============================


UPDATE `adm_mst_gender` SET `erp_id`=`gender_id`+1 WHERE `client_id` =89;

UPDATE `adm_mst_university_program` SET `erp_id`=`university_program_id`+1 WHERE `client_id` =89;

UPDATE `adm_trn_term` SET `erp_id`=`term_id`+1 WHERE `client_id` =89;

UPDATE `adm_mst_program` SET `erp_id`=`program_id`+1 WHERE `client_id` =89;

UPDATE `adm_mst_courses` SET `erp_id`=`mst_courses_id`+1 WHERE `client_id` =89;

UPDATE `adm_mst_routine_categories` SET `erp_id`=`category_id`+1 WHERE `client_id` =89;







========================== Replace Table =================


DROP TABLE `master_setup_header` ;
DROP TABLE `master_setup_header_group`;
DROP TABLE `permissions` ;

DROP TABLE `adm_mst_bulk_import_validation_rule` ;
DROP TABLE `adm_tran_bulk_import_details` ;
DROP TABLE `adm_tran_bulk_import_header` ;
DROP TABLE `adm_trn_bulk_import_validation` ;
DROP TABLE `adm_trn_bulk_import_validation_ind_status`;