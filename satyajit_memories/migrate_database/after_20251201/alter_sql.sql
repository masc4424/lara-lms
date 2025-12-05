-- Exam
ALTER TABLE adm_mst_examination_configuration ADD COLUMN is_fileupload ENUM('y','n') NOT NULL DEFAULT 'y' AFTER individual_question_file_upload;

ALTER TABLE `users` CHANGE `created_at` `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE adm_client_settings_value ADD COLUMN is_exam_schedule_date_remove ENUM('y','n') NOT NULL DEFAULT 'n' AFTER is_slot_specific_schedule;

ALTER TABLE `adm_trn_bulk_import_validation`
ADD `created_by` INT(11) NULL AFTER `erp_id`,
ADD `created_at` TIMESTAMP NULL DEFAULT NULL AFTER `created_by`,
ADD `updated_by` INT(11) NULL AFTER `created_at`,
ADD `updated_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_by`;

ALTER TABLE `adm_tran_top_sheet_details` ADD `evaluator_expected_submition_date` TIMESTAMP NULL DEFAULT NULL AFTER `evaluator_recept_date`;
 
ALTER TABLE `adm_tran_top_sheet_details` ADD `scrutinizer_expected_submition_date` TIMESTAMP NULL DEFAULT NULL AFTER `scrutinizer_recept_date`;
 
ALTER TABLE `adm_tran_top_sheet_details` ADD `head_examiner_expected_submition_date` TIMESTAMP NULL DEFAULT NULL AFTER `head_examiner_recept_date`;