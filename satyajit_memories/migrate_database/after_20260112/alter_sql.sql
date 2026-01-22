ALTER TABLE adm_client_settings_value
ADD COLUMN due_date_enable_for_quiz ENUM('y','n') NOT NULL DEFAULT 'n' AFTER student_assign_course_section,
ADD COLUMN due_date_enable_for_assignment ENUM('y','n') NOT NULL DEFAULT 'n' AFTER due_date_enable_for_quiz;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule`
ADD COLUMN `due_date` timestamp NULL DEFAULT NULL AFTER `end_time`;

ALTER TABLE `adm_tran_examination_schedule`
ADD `final_role_of_paper_checker` int NULL AFTER `is_generate_admit_card`;

ALTER TABLE adm_client_settings_value
ADD COLUMN course_certificate_publish_for ENUM('op','a') 
DEFAULT 'a'
COMMENT 'op = only pass, a = all'
AFTER student_academic_structure_method;
 
ALTER TABLE adm_mst_result_formate_marks_divition
ADD COLUMN is_fail ENUM('y','n') DEFAULT 'n' AFTER description;

ALTER TABLE `adm_tran_schedule_admit_card`
CHANGE `admit_card_number` `admit_card_number` varchar(256) NOT NULL AFTER `registration_no`;

ALTER TABLE `adm_client_settings_value`
ADD COLUMN `is_required_exam_manual_submit` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `lesson_plan_assesment_quiz_assign_student_manually`;