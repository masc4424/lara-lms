ALTER TABLE `adm_mst_courses`
	ADD COLUMN `is_non_reviewable` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_exam_paper`;

ALTER TABLE `adm_tran_examination_schedule_review`
	ADD `ready_for_result_process` enum('y','n') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'n' AFTER `is_result_process`,
	ADD `result_process_status` enum('i','p','f') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'i' COMMENT 'i = initial, p = provisional, f = finalize' AFTER `ready_for_result_process`;