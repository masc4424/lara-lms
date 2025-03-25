
ALTER TABLE `adm_mst_examination_configuration` ADD `is_pop_quiz` ENUM('y','n') NOT NULL DEFAULT 'n' AFTER `is_testgurad`;


ALTER TABLE `adm_tran_examination` ADD `pop_quiz_duration` INT NULL DEFAULT NULL AFTER `duration`;

ALTER TABLE `adm_tran_examination` ADD `pop_quiz_status` ENUM('c','p') NOT NULL DEFAULT 'p' AFTER `pop_quiz_order_number`;
