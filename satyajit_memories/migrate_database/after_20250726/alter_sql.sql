ALTER TABLE `adm_tran_active_course_student_grade` CHANGE `course_id` `mst_course_id` INT NOT NULL;

ALTER TABLE `adm_tran_active_course_student_grade` ADD `is_cencle_result` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `data_origin`;

ALTER TABLE `adm_gc_marking_scheme_course` CHANGE `course_id` `course_id` INT NOT NULL COMMENT 'this is active course id';

ALTER TABLE `adm_gc_marking_scheme_mst_course` CHANGE `gc_marking_scheme_course_id` `gc_marking_scheme_mst_course_id` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `adm_mst_university_program_course_semester` ADD `no_of_section` int(11) NULL AFTER `program_id`;

ALTER TABLE `adm_mst_section` ADD `manual_order` int NOT NULL AFTER `description`;

ALTER TABLE `adm_tran_course_student` ADD `university_program_id` int(11) NULL AFTER `client_id`;

ALTER TABLE `adm_trn_course_user` ADD `university_program_id` int(11) NULL AFTER `user_id`;

ALTER TABLE `users`ADD COLUMN `my_cto` VARCHAR(255) NULL DEFAULT NULL COMMENT 'CTO assigned to this user' AFTER `suppot_user_type`;

ALTER TABLE adm_tran_venue ADD COLUMN is_default_venue ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER name;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `password_format` ENUM('dob','id') NULL DEFAULT NULL COMMENT "'dob'->by date of birth, 'id'->by identification no" 
AFTER `student_assign_course_section`;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `is_section_order` ENUM('section_without_order','section_with_order') NOT NULL DEFAULT 'section_without_order' AFTER `password_format`;

ALTER TABLE `adm_client_settings_value` CHANGE COLUMN `section_create_method` `section_create_method` ENUM('by_program_name','by_account_name','custom','by_program_with_section') NOT NULL DEFAULT 'by_program_name' COLLATE 'utf8mb4_general_ci' AFTER `exam_screen_name`;

ALTER TABLE `adm_client_settings_value` ADD `back_log_routine_enabled` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `enable_survey_feedback`;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `minimise_exam_implementation` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `back_log_routine_enabled`, CHANGE COLUMN `is_section_order` `is_section_order` ENUM('section_without_order','section_with_order') NOT NULL DEFAULT 'section_without_order' COLLATE 'utf8mb4_general_ci' AFTER `password_format`;

INSERT INTO `adm_mst_examination_configuration` (`is_template`, `map_template_id`, `examination_name_id`, `examination_schedule_id`, `examination_schedule_details_id`, `course_survey_id`, `rapa_schedule_id`, `rapa_schedule_details_id`, `break_between_pls_gd`, `exam_method`, `is_graded_exam`, `is_live_streaming_required`, `is_photo_verification_required`, `question_type`, `answer_sheet`, `integrated_course_id`, `attachment_allow_for_subjective_exam`, `proctoring_type`, `no_student_per_invigilator`, `no_student_in_gd`, `exam_template_type`, `configuration_name`, `schedule_type`, `description`, `question_navigation`, `shuffle_question`, `shuffle_question_option`, `exam_review_by_student`, `total_marks`, `pass_marks`, `have_grace_time`, `grace_time`, `is_fixed_end_time`, `duration`, `is_end_time_alert`, `endtimealert_duration`, `all_question_one_file_upload`, `individual_question_file_upload`, `client_id`, `erp_id`, `is_default`, `is_active`, `is_testgurad`, `is_pop_quiz`, `publish_date`, `end_date`, `submission_type`, `is_nat_exam_format`, `nat_number_of_q_p_set`, `number_of_set`, `number_of_suffle_set`, `number_of_selective_exam_paper`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
( 'n', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'on', 'n', 'y', 'y', 'at', 'onf', NULL, 'n', 'cen', NULL, NULL, 'ns', 'POP QUIZ', 'npt', '<p>POP Quiz</p>', 'y', 'n', 'n', 'y', 100.00, NULL, 'off', NULL, 'off', 60, 'off', 0, 'y', 'n', 1, NULL, 'y', 'y', 'n', 'y', NULL, NULL, NULL, 'n', NULL, NULL, NULL, NULL, 250, '2025-03-20 15:14:14', NULL, NULL);

INSERT INTO `adm_mst_examination_configuration_details` (`examination_configuration_id`, `group_name`, `course_id`, `pass_marks`, `question_marks`, `negative_marks`, `partial_marks`, `total_marks`, `max_attempt_question`, `total_number_question`, `duration_in_minutes`, `note`, `publish_date`, `end_date`, `no_of_attempt`, `submission_type`, `client_id`, `erp_id`, `status`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, NULL, NULL, 20, NULL, NULL, NULL, NULL, 10, 10, 60, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'on', 250, '2025-03-20 15:14:15', NULL, NULL);

ALTER TABLE `adm_trn_course_user`
ADD COLUMN `is_marking_scheme_final_submit` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `university_program_id`;

ALTER TABLE `adm_trn_course_user`
ADD COLUMN `is_marking_scheme_approve_by_admin` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_marking_scheme_final_submit`;

ALTER TABLE `adm_client_settings_value`
 ADD COLUMN `is_marking_scheme_publish_by_teacher` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `minimise_exam_implementation`;
 

ALTER TABLE `adm_trn_course_user`
ADD COLUMN `is_marking_scheme_approve_by_admin` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_marking_scheme_final_submit`;

ALTER TABLE `adm_tran_examination_schedule_details`
ADD COLUMN `is_result_process` ENUM('y','n','p') NOT NULL DEFAULT 'n' AFTER `examination_schedule_details_pdf`;

ALTER TABLE `adm_tran_examination_schedule`
ADD COLUMN `is_result_process` ENUM('y','n','p') NOT NULL DEFAULT 'n' AFTER `academic_struct_id`;

ALTER TABLE `adm_tran_routine_header_section` ADD `university_program_id` INT NULL DEFAULT NULL AFTER `section_id`;

ALTER TABLE `adm_tran_examination_schedule` ADD `is_graded_exam` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `examination_name_id`;

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (22, 'master_setup_highest_education_values', 'Highest Education Values', 'Highest Education Values', ' ', ' ', 'general', 'HighestEducationValuesModel', 'n', 18, 'y', '2025-07-13 15:30:03', NULL);

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (23, 'master_setup_profession', 'Profession', 'Profession', ' ', ' ', 'general', 'ProfessionModel', 'n', 19, 'y', '2025-07-13 15:30:03', NULL);

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (24, 'master_setup_file_format', 'Consider File Format', 'Define a tag for File Format', ' ', ' ', 'general', 'FileFormat', 'n', 17, 'y', '2025-04-08 10:51:10', '2025-04-08 10:51:40');

ALTER TABLE `adm_mst_examination_configuration` ADD `is_course_specific_question` ENUM('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y' AFTER `question_navigation`;

ALTER TABLE `courses` ADD `course_category_id` INT NULL DEFAULT NULL AFTER `course_type_id`;

ALTER TABLE `adm_mst_courses` ADD `course_category_id` INT NULL DEFAULT NULL AFTER `course_type_id`;

ALTER TABLE `adm_mst_course_type` ADD `slag` VARCHAR(255) NULL DEFAULT NULL AFTER `name`;

ALTER TABLE `adm_mst_courses` ADD `batch_year` VARCHAR(255) NULL DEFAULT NULL AFTER `erp_id`;


ALTER TABLE `adm_gc_marking_scheme_course` CHANGE `course_id` `course_id` INT NOT NULL COMMENT 'this is active course id';


ALTER TABLE `adm_client_settings_value` CHANGE COLUMN `section_create_method` `section_create_method` ENUM('by_program_name','by_account_name','custom','by_program_with_section') NOT NULL DEFAULT 'by_program_name' COLLATE 'utf8mb4_general_ci' AFTER `exam_screen_name`;

ALTER TABLE `adm_client_settings_value` ADD `back_log_routine_enabled` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `enable_survey_feedback`;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `minimise_exam_implementation` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `back_log_routine_enabled`, CHANGE COLUMN `is_section_order` `is_section_order` ENUM('section_without_order','section_with_order') NOT NULL DEFAULT 'section_without_order' COLLATE 'utf8mb4_general_ci' AFTER `password_format`;

INSERT INTO `adm_mst_examination_configuration` (`is_template`, `map_template_id`, `examination_name_id`, `examination_schedule_id`, `examination_schedule_details_id`, `course_survey_id`, `rapa_schedule_id`, `rapa_schedule_details_id`, `break_between_pls_gd`, `exam_method`, `is_graded_exam`, `is_live_streaming_required`, `is_photo_verification_required`, `question_type`, `answer_sheet`, `integrated_course_id`, `attachment_allow_for_subjective_exam`, `proctoring_type`, `no_student_per_invigilator`, `no_student_in_gd`, `exam_template_type`, `configuration_name`, `schedule_type`, `description`, `question_navigation`, `shuffle_question`, `shuffle_question_option`, `exam_review_by_student`, `total_marks`, `pass_marks`, `have_grace_time`, `grace_time`, `is_fixed_end_time`, `duration`, `is_end_time_alert`, `endtimealert_duration`, `all_question_one_file_upload`, `individual_question_file_upload`, `client_id`, `erp_id`, `is_default`, `is_active`, `is_testgurad`, `is_pop_quiz`, `publish_date`, `end_date`, `submission_type`, `is_nat_exam_format`, `nat_number_of_q_p_set`, `number_of_set`, `number_of_suffle_set`, `number_of_selective_exam_paper`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
( 'n', NULL, 1, NULL, NULL, NULL, NULL, NULL, NULL, 'on', 'n', 'y', 'y', 'at', 'onf', NULL, 'n', 'cen', NULL, NULL, 'ns', 'POP QUIZ', 'npt', '<p>POP Quiz</p>', 'y', 'n', 'n', 'y', 100.00, NULL, 'off', NULL, 'off', 60, 'off', 0, 'y', 'n', 1, NULL, 'y', 'y', 'n', 'y', NULL, NULL, NULL, 'n', NULL, NULL, NULL, NULL, 250, '2025-03-20 15:14:14', NULL, NULL);



INSERT INTO `adm_mst_examination_configuration_details` (`examination_configuration_id`, `group_name`, `course_id`, `pass_marks`, `question_marks`, `negative_marks`, `partial_marks`, `total_marks`, `max_attempt_question`, `total_number_question`, `duration_in_minutes`, `note`, `publish_date`, `end_date`, `no_of_attempt`, `submission_type`, `client_id`, `erp_id`, `status`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES
(1, NULL, NULL, 20, NULL, NULL, NULL, NULL, 10, 10, 60, NULL, NULL, NULL, NULL, NULL, 1, NULL, 'on', 250, '2025-03-20 15:14:15', NULL, NULL);


ALTER TABLE `adm_client_settings_value`
 ADD COLUMN `is_marking_scheme_publish_by_teacher` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `minimise_exam_implementation`;
 
ALTER TABLE `adm_tran_examination_schedule` ADD `is_graded_exam` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `examination_name_id`;
 
INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (22, 'master_setup_highest_education_values', 'Highest Education Values', 'Highest Education Values', ' ', ' ', 'general', 'HighestEducationValuesModel', 'n', 18, 'y', '2025-07-13 15:30:03', NULL);

INSERT INTO `master_setup_header` (`id`, `code`, `name`, `empty_title`, `empty_subtitle`, `empty_image`, `master_setup_group_code`, `model_name`, `has_details`, `ordering`, `is_active`, `created_at`, `updated_at`) VALUES (23, 'master_setup_profession', 'Profession', 'Profession', ' ', ' ', 'general', 'ProfessionModel', 'n', 19, 'y', '2025-07-13 15:30:03', NULL);


ALTER TABLE `adm_mst_university_program` CHANGE `award_id` `award_id` INT NULL DEFAULT NULL;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `examination_max_time` INT(11) NOT NULL DEFAULT 50 AFTER `is_marking_scheme_publish_by_teacher`;

ALTER TABLE adm_gc_marking_scheme_course MODIFY course_id INT(11) COMMENT 'this is active course id';

ALTER TABLE `adm_tran_course_survey_question`
ADD COLUMN `is_option` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `ordering`,
ADD COLUMN `is_comment` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_option`;


ALTER TABLE `adm_tran_examination_schedule`
ADD COLUMN `is_rejected_application_completion_allow` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_result_process`,
ADD COLUMN `is_enrollment_finalise` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_rejected_application_completion_allow`,
ADD COLUMN `application_end_date` DATETIME NULL AFTER `is_enrollment_finalise`;


ALTER TABLE `adm_tran_examination_schedule_application` ADD COLUMN `rejection_reason` VARCHAR(255) NULL;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `examination_max_time` INT(11) NOT NULL DEFAULT '50' AFTER `max_sync_users_onetime`;

ALTER TABLE  adm_trn_term ADD COLUMN is_department_specific ENUM('y','n') DEFAULT 'n' AFTER is_admission;

ALTER TABLE `adm_tran_student_semester_subject_application` ADD `program_student_id` int(11) NOT NULL AFTER `student_semester_subject_application_id`;

ALTER TABLE adm_tran_api_import_details MODIFY COLUMN c2 LONGTEXT;

ALTER TABLE `adm_tran_course_structure_content_session` ADD `is_first_content` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_recent`; 