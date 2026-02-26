===========================stable_arivoo_pp_20241024===========


1. ALTER TABLE `adm_mst_examination_configuration` 
 ADD `rapa_schedule_id` INT NULL DEFAULT NULL AFTER `examination_schedule_details_id`, ADD `rapa_schedule_details_id` INT NULL DEFAULT NULL AFTER `rapa_schedule_id`;

2. ALTER TABLE `adm_mst_examination_configuration` 
 ADD `proctoring_type` ENUM('auo','cen') NOT NULL DEFAULT 'cen' COMMENT '\'auo\'->auoto proctor,\'cen\'->center proctor' AFTER `ra_pa_schedule_details_id`, 
 ADD `no_student_per_invigilator` INT NULL DEFAULT NULL AFTER `proctoring_type`;

3.ALTER TABLE `adm_tran_rapa_schedule_details` ADD `rpa_ra_type` ENUM('rpa','ra') NOT NULL DEFAULT 'rpa' AFTER `rapa_exam_type_id`; 

4.ALTER TABLE `adm_mst_examination_configuration` ADD `break_between_pls` INT NULL DEFAULT NULL AFTER `rapa_schedule_details_id`;

5. ALTER TABLE `adm_mst_examination_configuration` CHANGE `break_between_pls` `break_between_pls_gd` INT NULL DEFAULT NULL;

6.ALTER TABLE `adm_mst_examination_configuration` ADD `no_student_in_gd` INT NULL DEFAULT NULL AFTER `no_student_per_invigilator`;