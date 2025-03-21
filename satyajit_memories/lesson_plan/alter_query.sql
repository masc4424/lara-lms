ALTER TABLE `adm_mst_examination_configuration` ADD `is_pop_quiz` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_testgurad`;


ALTER TABLE `adm_tran_examination` ADD `pop_quiz_duration` INT NULL DEFAULT NULL AFTER `duration`;

ALTER TABLE `adm_tran_examination` ADD `pop_quiz_status` ENUM('c','p') NOT NULL DEFAULT 'p' AFTER `pop_quiz_order_number`;

ALTER TABLE `adm_mst_routine_lesson_plan_session` ADD `partial_status` enum('i','p','c') NOT NULL DEFAULT 'i' COMMENT '\'i\'=incomplete, \'p\'=partial, \'c\'=complete' AFTER `routine_id`;