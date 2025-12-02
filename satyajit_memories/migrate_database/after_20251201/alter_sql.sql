-- Exam
ALTER TABLE adm_mst_examination_configuration ADD COLUMN is_fileupload ENUM('y','n') NOT NULL DEFAULT 'y' AFTER individual_question_file_upload;