-- Exam
ALTER TABLE adm_mst_examination_configuration ADD COLUMN is_fileupload ENUM('y','n') NOT NULL DEFAULT 'y' AFTER individual_question_file_upload;

ALTER TABLE `users` CHANGE `created_at` `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE adm_client_settings_value ADD COLUMN is_exam_schedule_date_remove ENUM('y','n') NOT NULL DEFAULT 'n' AFTER is_slot_specific_schedule;