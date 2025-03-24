ALTER TABLE `adm_mst_examination_configuration` ADD `is_pop_quiz` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_testgurad`;


ALTER TABLE `adm_tran_examination` ADD `pop_quiz_duration` INT NULL DEFAULT NULL AFTER `duration`;

ALTER TABLE `adm_tran_examination` ADD `pop_quiz_status` ENUM('c','p') NOT NULL DEFAULT 'p' AFTER `pop_quiz_order_number`;

ALTER TABLE `adm_mst_routine_lesson_plan_session` ADD `partial_status` enum('i','p','c') NOT NULL DEFAULT 'i' COMMENT '\'i\'=incomplete, \'p\'=partial, \'c\'=complete' AFTER `routine_id`;

ALTER TABLE `adm_mst_examination_lesson_plan` ADD `exam_type` ENUM('q','a') NOT NULL DEFAULT 'q' COMMENT 'q=quiz,a=assessment' AFTER `pop_quiz_order_number`, ADD `validity_type` ENUM('d','h') NULL DEFAULT NULL COMMENT 'd=day,h=hour' AFTER `exam_type`, ADD `validity` INT NULL DEFAULT NULL AFTER `validity_type`;