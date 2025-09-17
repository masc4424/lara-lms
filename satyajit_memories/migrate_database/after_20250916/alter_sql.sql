ALTER TABLE `adm_tran_foil_registration_question_papper` ADD `examination_schedule_details_id` INT NOT NULL AFTER `registration_no`;

ALTER TABLE `adm_tran_foil_registration_question_papper` ADD `admit_card_number` INT NULL DEFAULT NULL AFTER `updated_at`, ADD `admit_card_no` VARCHAR(60) NULL DEFAULT NULL AFTER `admit_card_number`;