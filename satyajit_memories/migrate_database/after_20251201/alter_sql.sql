-- Exam
ALTER TABLE adm_mst_examination_configuration ADD COLUMN is_fileupload ENUM('y','n') NOT NULL DEFAULT 'y' AFTER individual_question_file_upload;

ALTER TABLE `users` CHANGE `created_at` `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE adm_client_settings_value ADD COLUMN is_exam_schedule_date_remove ENUM('y','n') NOT NULL DEFAULT 'n' AFTER is_slot_specific_schedule;

ALTER TABLE `adm_trn_bulk_import_validation`
ADD `created_by` INT(11) NULL AFTER `erp_id`,
ADD `created_at` TIMESTAMP NULL DEFAULT NULL AFTER `created_by`,
ADD `updated_by` INT(11) NULL AFTER `created_at`,
ADD `updated_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_by`;

ALTER TABLE `adm_tran_assign_exam_student` ADD `upload_answer_sheet_start_time` TIMESTAMP NULL DEFAULT NULL AFTER `instruct_page_remaining_seconds`, ADD `upload_answer_sheet_end_time` TIMESTAMP NULL DEFAULT NULL AFTER `upload_answer_sheet_start_time`;

ALTER TABLE `adm_tran_routine_header`
  DROP `sun_start_time`,
  DROP `sun_duration`,
  DROP `mon_start_time`,
  DROP `mon_duration`,
  DROP `tue_start_time`,
  DROP `tue_duration`,
  DROP `wed_start_time`,
  DROP `wed_duration`,
  DROP `thu_start_time`,
  DROP `thu_duration`,
  DROP `fri_start_time`,
  DROP `fri_duration`,
  DROP `sat_start_time`,
  DROP `sat_duration`,
  DROP `sun_user_id`,
  DROP `mon_user_id`,
  DROP `tue_user_id`,
  DROP `wed_user_id`,
  DROP `thu_user_id`,
  DROP `fri_user_id`,
  DROP `sat_user_id`;

ALTER TABLE `adm_tran_routine_header`
  DROP `sun`,
  DROP `mon`,
  DROP `tue`,
  DROP `wed`,
  DROP `thu`,
  DROP `fri`,
  DROP `sat`;
  
ALTER TABLE `adm_tran_routine_header`
  DROP `start_time`,
  DROP `end_time`;

ALTER TABLE `adm_tran_bulk_import_header` ADD `term_id` INT NULL DEFAULT NULL AFTER `section_id`, ADD `exam_schedule_id` INT NULL DEFAULT NULL AFTER `term_id`, ADD `university_program_id` INT NULL DEFAULT NULL AFTER `exam_schedule_id`, ADD `semester_id` INT NULL DEFAULT NULL AFTER `university_program_id`, ADD `exam_schedule_details_id` INT NULL DEFAULT NULL COMMENT 'Paper' AFTER `semester_id`;

ALTER TABLE `adm_tran_top_sheet_details` ADD `evaluator_expected_submition_date` TIMESTAMP NULL DEFAULT NULL AFTER `evaluator_recept_date`;
 
ALTER TABLE `adm_tran_top_sheet_details` ADD `scrutinizer_expected_submition_date` TIMESTAMP NULL DEFAULT NULL AFTER `scrutinizer_recept_date`;
 
ALTER TABLE `adm_tran_top_sheet_details` ADD `head_examiner_expected_submition_date` TIMESTAMP NULL DEFAULT NULL AFTER `head_examiner_recept_date`;
