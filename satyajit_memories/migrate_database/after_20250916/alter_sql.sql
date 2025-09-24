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