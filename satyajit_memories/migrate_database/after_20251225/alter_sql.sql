ALTER TABLE `adm_mst_courses`
	ADD COLUMN `is_non_reviewable` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_exam_paper`;