ALTER TABLE adm_client_settings_value
ADD COLUMN due_date_enable_for_quiz ENUM('y','n') NOT NULL DEFAULT 'n' AFTER student_assign_course_section,
ADD COLUMN due_date_enable_for_assignment ENUM('y','n') NOT NULL DEFAULT 'n' AFTER due_date_enable_for_quiz;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule`
ADD COLUMN `due_date` timestamp NULL DEFAULT NULL AFTER `end_time`;

ALTER TABLE `adm_tran_examination_schedule`
ADD `final_role_of_paper_checker` int NULL AFTER `is_generate_admit_card`;