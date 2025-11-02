ALTER TABLE `adm_client_settings_value` ADD `max_no_of_routine_notification` int(11) NULL AFTER `remainder_notification_max_user`;

ALTER TABLE `adm_trn_notification_headers` CHANGE `notification_type` `notification_type` enum('c','r','rn') NOT NULL DEFAULT 'c' COMMENT 'c=>Custom, r=>Remainder, rn=>Routine Notification' AFTER `platform`;

ALTER TABLE `adm_tran_examination_schedule_slot` ADD `is_deleted` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `updated_by`;

ALTER TABLE `adm_tran_venue` MODIFY `code` VARCHAR(30) NULL;
 
ALTER TABLE `adm_tran_venue` MODIFY `total_capacity` VARCHAR(50) NULL;

ALTER TABLE `adm_tran_examination_schedule_application` ADD `university_program_id` INT NOT NULL AFTER `examination_schedule_id`;

ALTER TABLE `adm_mst_ind_student_custom_marking_scheme_val` CHANGE `course_id` `mst_courses_id` INT NOT NULL COMMENT 'active course';

ALTER TABLE `adm_mst_ind_student_custom_marking_scheme_val` ADD `term_id` INT NULL DEFAULT NULL AFTER `student_id`;

ALTER TABLE adm_tran_rubric CHANGE COLUMN course_id mst_course_id INT(11) NULL;