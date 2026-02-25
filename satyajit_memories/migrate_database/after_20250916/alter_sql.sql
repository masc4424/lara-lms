ALTER TABLE `adm_tran_foil_registration_question_papper` ADD `examination_schedule_details_id` INT NOT NULL AFTER `registration_no`;

ALTER TABLE `adm_tran_foil_registration_question_papper` ADD `admit_card_number` INT NULL DEFAULT NULL AFTER `updated_at`, ADD `admit_card_no` VARCHAR(60) NULL DEFAULT NULL AFTER `admit_card_number`;


ALTER TABLE adm_tran_top_sheet_details ADD COLUMN evaluation_status ENUM('i','a','r','rb','s') NOT NULL DEFAULT 'i' 
AFTER evaluator_reback_reason;

ALTER TABLE adm_tran_top_sheet_details ADD COLUMN scrutinizer_status ENUM('i','a','r','rb','s') NOT NULL DEFAULT 'i' 
AFTER scrutinizer_reback_reason;

ALTER TABLE adm_tran_top_sheet_details ADD COLUMN head_examiner_status ENUM('i','a','r','rb','s') NOT NULL DEFAULT 'i' 
AFTER head_examiner_reback_reason;

ALTER TABLE `adm_tran_top_sheet_details`
CHANGE `evaluation_status` `evaluation_status` enum('i','a','r','rb','s') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'i' COMMENT 'i=Initial, a=Receipt, r=Accept, rb=Reback, s=Submit' AFTER `evaluator_reback_reason`,
CHANGE `scrutinizer_status` `scrutinizer_status` enum('i','a','r','rb','s') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'i' COMMENT 'i=Initial, a=Receipt, r=Accept, rb=Reback, s=Submit' AFTER `scrutinizer_reback_reason`,
CHANGE `head_examiner_status` `head_examiner_status` enum('i','a','r','rb','s') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'i' COMMENT 'i=Initial, a=Receipt, r=Accept, rb=Reback, s=Submit' AFTER `head_examiner_reback_reason`;

ALTER TABLE `adm_client_settings_value` ADD `answersheet_upload_without_attendance` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_section_order`;

ALTER TABLE `adm_tran_examination_schedule_application`	ADD COLUMN `program_id` INT(11) NOT NULL AFTER `examination_schedule_id`;

ALTER TABLE `adm_mst_courses` ADD `non_academic_exam_paper` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_student_assign_semester_split`;

ALTER TABLE `adm_tran_api_import_header` ADD `action` ENUM('c','u','d') NOT NULL DEFAULT 'c' AFTER `client_id`



DROP TABLE `rcciit_20250916`.`adm_gc_marking_scheme_course` 
ALTER TABLE `adm_tran_gc_marking_scheme_ind_total_custom_marks` CHANGE `gc_marking_scheme_course_id` `gc_marking_scheme_mst_course_id` INT NULL DEFAULT NULL;
ALTER TABLE `adm_tran_marking_scheme_co` CHANGE `gc_marking_scheme_course_id` `gc_marking_scheme_mst_course_id` INT NOT NULL;

ALTER TABLE adm_mst_ind_student_custom_marking_scheme_val
ADD COLUMN is_show_for_student ENUM('y','n') NOT NULL DEFAULT 'n' AFTER is_active;
 
ALTER TABLE adm_tran_examination 
ADD COLUMN pdf_question_paper TEXT NULL AFTER question_paper_uploaded_file;

ALTER TABLE `adm_tran_mentor_change_application`
	CHANGE COLUMN `mentor_assign_id` `mentor_assign_id` INT(11) NULL DEFAULT NULL AFTER `change_application_id`;

ALTER TABLE `adm_tran_mentor_change_application`
	ADD COLUMN `rejection_reason` TEXT NULL DEFAULT NULL AFTER `change_mentor_reason`;

ALTER TABLE `adm_mst_examination_configuration` ADD COLUMN `exam_paper_format` ENUM('mf','ff') NOT NULL DEFAULT 'mf' COMMENT 'ff=Fixed Format, mf= Manual Format' AFTER `exam_template_type`;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `exam_paper_format` ENUM('mf','ff') NOT NULL DEFAULT 'mf' COMMENT 'ff=Fixed Format, mf= Manual Format' AFTER `pre_exam_automation`;

ALTER TABLE `adm_client_settings_value` ADD COLUMN `exam_enrolment_student_method` ENUM('dabs','paba') NOT NULL DEFAULT 'dabs' COMMENT 'dabs=Direct Apply by Student, paba= Pre Approve by Admin'AFTER `exam_paper_format`;

ALTER TABLE adm_tran_rubric
ADD COLUMN clone_by_id INT NULL AFTER rubric_id;

ALTER TABLE adm_mst_ind_student_custom_marking_scheme_val
ADD COLUMN is_show_for_student ENUM('y','n') NOT NULL DEFAULT 'n' AFTER is_active;
 
ALTER TABLE adm_tran_examination 
ADD COLUMN pdf_question_paper TEXT NULL AFTER question_paper_uploaded_file;

ALTER TABLE `adm_client_settings_value` ADD `answersheet_upload_without_attendance` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_section_order`;

ALTER TABLE `adm_tran_examination_schedule` ADD `examination_configuration_id` INT NULL DEFAULT NULL AFTER `examination_name_id`;

ALTER TABLE `adm_mst_examination_name` ADD `is_end_seem_exam` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `examination_name_id`;

UPDATE `adm_mst_examination_name` SET `is_end_seem_exam` = 'y' WHERE `adm_mst_examination_name`.`examination_name_id` = 35;

ALTER TABLE `adm_tran_result_details_tab_entry` ADD `examination_question_id` INT NULL DEFAULT NULL AFTER `question_id`;

ALTER TABLE `adm_tran_exam_schedule_student` ADD `examination_schedule_application_id` INT NOT NULL AFTER `exam_schedule_student_id`; 

ALTER TABLE `adm_tran_examination_schedule_application` ADD COLUMN `program_id` INT(11) NOT NULL AFTER `examination_schedule_id`;

ALTER TABLE `adm_tran_schedule_admit_card` ADD `examination_schedule_application_id` INT NOT NULL AFTER `schedule_admit_card_id`;

ALTER TABLE `adm_tran_exam_schedule_student` CHANGE `sub_1` `sub_1` INT NULL DEFAULT NULL, CHANGE `sub_2` `sub_2` INT NULL DEFAULT NULL, CHANGE `sub_3` `sub_3` INT NULL DEFAULT NULL, CHANGE `sub_4` `sub_4` INT NULL DEFAULT NULL, CHANGE `sub_5` `sub_5` INT NULL DEFAULT NULL, CHANGE `sub_6` `sub_6` INT NULL DEFAULT NULL, CHANGE `sub_7` `sub_7` INT NULL DEFAULT NULL, CHANGE `sub_8` `sub_8` INT NULL DEFAULT NULL, CHANGE `sub_9` `sub_9` INT NULL DEFAULT NULL, CHANGE `sub_10` `sub_10` INT NULL DEFAULT NULL;

ALTER TABLE `adm_tran_exam_schedule_foil` ADD `range_from` INT NOT NULL AFTER `foil_no`, ADD `range_to` INT NOT NULL AFTER `range_from`;

ALTER TABLE `adm_tran_assign_exam_teacher` ADD `exam_schedule_foil_id` INT NULL DEFAULT NULL AFTER `examination_id`;

DROP TABLE adm_gc_marking_scheme_course;

ALTER TABLE adm_tran_rubric
ADD COLUMN clone_by_id INT NULL AFTER rubric_id;

ALTER TABLE `adm_tran_venue` ADD `bilding_name` VARCHAR(255) NULL DEFAULT NULL AFTER `venue_id`, ADD `bilding_erp_id` VARCHAR(255) NULL DEFAULT NULL AFTER `bilding_name`;

ALTER TABLE `adm_trn_notification_headers`
	ADD COLUMN `action_date` DATE NULL DEFAULT NULL AFTER `send_date_time`;
 
ALTER TABLE `adm_trn_notification_headers`
	CHANGE COLUMN `platform` `platform` ENUM('e','s','w') NOT NULL DEFAULT 's' COMMENT 'e=>Email,s=>Inside Application (System), w=>Whatsapp alert' COLLATE 'utf8mb4_general_ci' AFTER `time_zone`;

ALTER TABLE `adm_client_settings_value`
	ADD COLUMN `at_a_time_no_of_whatsapp_msg` INT(11) NULL DEFAULT NULL AFTER `examination_max_time`;

ALTER TABLE `adm_mst_client` ADD `help_email` varchar(255) NULL;

ALTER TABLE `adm_client_settings_value`
ADD `remainder_notification_max_user` int(11) NULL DEFAULT NULL AFTER `examination_max_time`;
 
ALTER TABLE adm_trn_notification_headers
ADD COLUMN notification_type ENUM('c','r') NOT NULL DEFAULT 'c' COMMENT 'c=>Custom, r=>Remainder' AFTER platform;

ALTER TABLE `adm_tran_gc_marking_scheme_ind_total_custom_marks`
CHANGE `gc_marking_scheme_course_id` `gc_marking_scheme_mst_course_id` int(11) NULL AFTER `tran_gc_marking_scheme_id`;

ALTER TABLE users
ADD COLUMN father_email VARCHAR(191) NULL AFTER password,
ADD COLUMN father_mobile VARCHAR(191) NULL AFTER father_email,
ADD COLUMN mother_email VARCHAR(191) NULL AFTER father_mobile,
ADD COLUMN mother_mobile VARCHAR(191) NULL AFTER mother_email;

ALTER TABLE adm_tran_gc_indi_marking_scheme_custom_marks_indicator
ADD COLUMN mst_courses_id INT NOT NULL AFTER gc_marking_scheme_custom_marks_indicators_id;

ALTER TABLE `adm_tran_routine`
	CHANGE COLUMN `routine_categories` `routine_categories` ENUM('Classes','Exams','Mentorship') NOT NULL DEFAULT 'Classes' COLLATE 'latin1_swedish_ci' AFTER `online_platform`;
 
ALTER TABLE `adm_tran_routine_header`
	CHANGE COLUMN `routine_categories` `routine_categories` ENUM('Classes','Exams','Mentorship') NOT NULL DEFAULT 'Classes' COLLATE 'latin1_swedish_ci' AFTER `online_platform`;

ALTER TABLE `permissions`
	ADD COLUMN `is_released_by_developer` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `is_last_node`;

ALTER TABLE `adm_mst_routine_lesson_plan_session`
	ADD `lesson_plan_units_id` int(11) NULL AFTER `teacher_lesson_plan_course_session_id`,
	ADD `is_complete` enum('i','p','c') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'i' AFTER `partial_status`;

ALTER TABLE `master_setup_header` ADD `has_edit_option` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `has_add_option`;
ALTER TABLE `master_setup_header` ADD `has_delete_option` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `has_edit_option`;