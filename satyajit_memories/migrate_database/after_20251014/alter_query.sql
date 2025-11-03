ALTER TABLE `adm_mst_lesson_plan_reason`
CHANGE `reason` `reason` varchar(255) COLLATE 'utf8mb4_general_ci' NULL AFTER `routine_lesson_plan_session_id`;

ALTER TABLE `adm_tran_examination_schedule`
ADD `is_generate_admit_card` enum('y','n') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'n' AFTER `is_result_process`;

ALTER TABLE `adm_client_settings_value`
ADD COLUMN `routine_start_time` TIME NULL DEFAULT NULL AFTER `attendance_grace_period_for_teacher`,
ADD COLUMN `routine_end_time` TIME NULL DEFAULT NULL AFTER `routine_start_time`;

ALTER TABLE `adm_client_settings_value`
	ADD COLUMN `calendar_display_type` ENUM('m','w','d','l') NOT NULL DEFAULT 'm' COMMENT '\'m\' ->month, \'w\'-> week, \'d\' -> day, \'l\' -> list' AFTER `answersheet_upload_without_attendance`;

ALTER TABLE `adm_tran_examination_schedule_slot` ADD `is_deleted` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `updated_by`;