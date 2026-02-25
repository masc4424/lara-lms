ALTER TABLE `adm_tran_routine_header` 
ADD `category_id` INT(11) NOT NULL;


ALTER TABLE `adm_tran_routine_header` CHANGE `category_id` `category_id` INT NULL DEFAULT NULL;


ALTER TABLE `adm_tran_routine` ADD `category_id` INT NULL DEFAULT NULL AFTER `is_conducted`;