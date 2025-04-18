-- Exam Modification:
-- Note: Exam old need to be migrated.

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `examination_id` INT NULL DEFAULT NULL AFTER `routine_lesson_plan_session_id`;

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `result_process_status` ENUM('p', 'c', 'i') NOT NULL DEFAULT 'i' AFTER `end_time`;

