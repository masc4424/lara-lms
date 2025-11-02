ALTER TABLE `adm_tran_examination_schedule_slot` ADD `is_deleted` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `updated_by`;

ALTER TABLE `adm_tran_venue` MODIFY `code` VARCHAR(30) NULL;
 
ALTER TABLE `adm_tran_venue` MODIFY `total_capacity` VARCHAR(50) NULL;

ALTER TABLE `adm_mst_venue_type` ADD `is_room` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `venue_type_id`;
 
ALTER TABLE `adm_tran_venue` ADD `parent_venue_id` INT NULL DEFAULT NULL AFTER `venue_id`;

ALTER TABLE `adm_tran_active_course_student_grade` ADD `term_id` INT NOT NULL AFTER `mst_course_id`;

ALTER TABLE `adm_tran_active_course_student_grade` ADD `process_status` ENUM('p','f') NOT NULL DEFAULT 'p' COMMENT 'p=>\'provisonal result process process\',f=>\'result process finalize\'' AFTER `is_cencle_result`, ADD `is_publish` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `process_status`;

ALTER TABLE `adm_client_settings_value` ADD `over_all_result_process_method` ENUM('d','rcc') NOT NULL DEFAULT 'd' AFTER `routine_end_time`;

ALTER TABLE `adm_mst_gc_marking_scheme_header` ADD `is_rcc_top_concept` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `gc_marking_scheme_header_id`;

ALTER TABLE `adm_mst_courses` ADD `full_marks` INT NULL DEFAULT NULL AFTER `t`;

RENAME TABLE `result_process_20251026`.`adm_tran_active_course_student_grade` TO `result_process_20251026`.`adm_tran_course_student_grade`;
 
ALTER TABLE `adm_tran_course_student_grade` CHANGE `active_course_student_grade_id` `course_student_grade_id` INT NOT NULL AUTO_INCREMENT;

ALTER TABLE `adm_tran_course_student_grade` ADD `credit_score` DECIMAL(10,2) NULL DEFAULT NULL AFTER `name`;

ALTER TABLE `adm_tran_course_student_grade` 
ADD `university_program_id` INT NOT NULL AFTER `mst_course_id`, 
ADD `program_id` INT NOT NULL AFTER `university_program_id`;

ALTER TABLE `adm_tran_course_student_grade` CHANGE `credit_score` `grade_point` DECIMAL(10,2) NULL DEFAULT NULL;

ALTER TABLE `adm_tran_course_student_grade` ADD `course_credits` INT NOT NULL AFTER `grade_point`;

ALTER TABLE `adm_tran_selected_user_result_process` CHANGE `term_id` `term_id` INT NOT NULL COMMENT 'This is result process term';

ALTER TABLE `adm_tran_selected_user_result_process` ADD `university_program_id` INT NOT NULL AFTER `student_id`, ADD `program_id` INT NOT NULL AFTER `university_program_id`;

ALTER TABLE `adm_tran_raw_data_collection_result_process` CHANGE `term_id` `term_id` INT NOT NULL COMMENT 'this is resultprocess term';

ALTER TABLE `adm_tran_raw_data_collection_result_process` ADD `university_program_id` INT NOT NULL AFTER `student_id`, ADD `program_id` INT NOT NULL AFTER `university_program_id`;

ALTER TABLE `adm_tran_final_data_collection_result_process` CHANGE `term_id` `term_id` INT NOT NULL COMMENT 'this is result process term';

ALTER TABLE `adm_tran_final_data_collection_result_process` ADD `university_program_id` INT NOT NULL AFTER `student_id`, ADD `program_id` INT NOT NULL AFTER `university_program_id`;

ALTER TABLE `adm_tran_examination_schedule_application` ADD `university_program_id` INT NOT NULL AFTER `examination_schedule_id`;

ALTER TABLE `adm_tran_selected_user_result_process` ADD `step_1_randnumber` INT NOT NULL AFTER `mst_course_id`;


-- Discussion query 

ALTER TABLE `adm_mst_ind_student_custom_marking_scheme_val` CHANGE `course_id` `mst_courses_id` INT NOT NULL COMMENT 'active course';

ALTER TABLE `adm_mst_ind_student_custom_marking_scheme_val` ADD `term_id` INT NULL DEFAULT NULL AFTER `student_id`;