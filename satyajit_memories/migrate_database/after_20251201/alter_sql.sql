-- Exam
ALTER TABLE adm_mst_examination_configuration ADD COLUMN is_fileupload ENUM('y','n') NOT NULL DEFAULT 'y' AFTER individual_question_file_upload;

ALTER TABLE `users` CHANGE `created_at` `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP;