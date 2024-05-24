1.
ALTER TABLE `adm_mst_client` 
ADD `width_demo_data` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `details`, 
ADD `release_status` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `width_demo_data`, 
ADD `logomark` TEXT NULL DEFAULT NULL AFTER `release_status`, 
ADD `logo_2` TEXT NULL DEFAULT NULL AFTER `logomark`, 
ADD `full_logo` TEXT NULL DEFAULT NULL AFTER `logo_2`, 
ADD `fav_icon` TEXT NULL DEFAULT NULL AFTER `full_logo`, 
ADD `is_schedule_exam_internal` ENUM('y','n') NOT NULL DEFAULT 'y' AFTER `fav_icon`, 
ADD `schedule_exam_in_singale_venue` ENUM('y','n') NULL DEFAULT 'y' AFTER `is_schedule_exam_internal`;

2.
ALTER TABLE `adm_mst_client` ADD `copyright` VARCHAR(255) NULL DEFAULT NULL AFTER `schedule_exam_in_singale_venue`;


3.
ALTER TABLE
    `adm_mst_courses` ADD `name` VARCHAR(255) NULL DEFAULT NULL AFTER `is_elective_course`,
    ADD `course_type_id` INT NULL DEFAULT NULL AFTER `name`,
    ADD `award_id` INT NULL DEFAULT NULL AFTER `course_type_id`,
    ADD `have_theory_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `award_id`,
    ADD `theory_marks` INT NULL DEFAULT NULL AFTER `have_theory_marks`,
    ADD `have_practical_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `theory_marks`,
    ADD `practical_marks` INT NULL DEFAULT NULL AFTER `have_practical_marks`,
    ADD `have_viva_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `practical_marks`,
    ADD `viva_marks` INT NULL DEFAULT NULL AFTER `have_viva_marks`,
    ADD `have_internal_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `viva_marks`,
    ADD `internal_marks` INT NULL DEFAULT NULL AFTER `have_internal_marks`,
    ADD `i` FLOAT(10, 2) NULL DEFAULT NULL AFTER `internal_marks`,
    ADD `p` FLOAT(10, 2) NULL DEFAULT NULL AFTER `i`,
    ADD `t` FLOAT(10, 2) NULL DEFAULT NULL AFTER `p`;


4.
ALTER TABLE
    `courses` ADD `name` VARCHAR(255) NULL DEFAULT NULL AFTER `is_elective_course`,
    ADD `course_type_id` INT NULL DEFAULT NULL AFTER `name`,
    ADD `award_id` INT NULL DEFAULT NULL AFTER `course_type_id`,
    ADD `have_theory_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `award_id`,
    ADD `theory_marks` INT NULL DEFAULT NULL AFTER `have_theory_marks`,
    ADD `have_practical_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `theory_marks`,
    ADD `practical_marks` INT NULL DEFAULT NULL AFTER `have_practical_marks`,
    ADD `have_viva_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `practical_marks`,
    ADD `viva_marks` INT NULL DEFAULT NULL AFTER `have_viva_marks`,
    ADD `have_internal_marks` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `viva_marks`,
    ADD `internal_marks` INT NULL DEFAULT NULL AFTER `have_internal_marks`,
    ADD `i` FLOAT(10, 2) NULL DEFAULT NULL AFTER `internal_marks`,
    ADD `p` FLOAT(10, 2) NULL DEFAULT NULL AFTER `i`,
    ADD `t` FLOAT(10, 2) NULL DEFAULT NULL AFTER `p`;

5.
ALTER TABLE `courses` DROP `name`;

6.
ALTER TABLE
    `adm_mst_examination_configuration` ADD `examination_schedule_id` INT NULL DEFAULT NULL AFTER `individual_question_file_upload`,
    ADD `examination_schedule_details_id` INT NULL DEFAULT NULL AFTER `examination_schedule_id`,
    ADD `publish_date` DATETIME NULL DEFAULT NULL AFTER `examination_schedule_details_id`;        

7.
ALTER TABLE
    `adm_mst_examination_configuration` ADD `end_date` DATE NULL DEFAULT NULL AFTER `publish_date`,
    ADD `submission_type` INT NULL DEFAULT NULL AFTER `end_date`,
    ADD `number_of_set` INT NULL DEFAULT NULL AFTER `submission_type`,
    ADD `number_of_suffle_set` INT NULL DEFAULT NULL AFTER `number_of_set`,
    ADD `number_of_selective_exam_paper` INT NULL DEFAULT NULL AFTER `number_of_suffle_set`;

8.
ALTER TABLE
    `adm_mst_program` ADD `semester_type_id` INT NULL DEFAULT NULL AFTER `description`,
    ADD `academic_group_id` INT NULL DEFAULT NULL AFTER `semester_type_id`,
    ADD `academic_struct_id` INT NULL DEFAULT NULL AFTER `academic_group_id`,
    ADD `degree_type_id` INT NULL DEFAULT NULL AFTER `academic_struct_id`,
    ADD `specialization_id_1` INT NULL DEFAULT NULL AFTER `degree_type_id`,
    ADD `specialization_id_2` INT NULL DEFAULT NULL AFTER `specialization_id_1`,
    ADD `specialization_id_3` INT NULL DEFAULT NULL AFTER `specialization_id_2`,
    ADD `specialization_id_4` INT NULL DEFAULT NULL AFTER `specialization_id_3`,
    ADD `specialization_id_5` INT NULL DEFAULT NULL AFTER `specialization_id_4`,
    ADD `specialization_id_6` INT NULL DEFAULT NULL AFTER `specialization_id_5`,
    ADD `specialization_id_7` INT NULL DEFAULT NULL AFTER `specialization_id_6`;



9.

ALTER TABLE
    `adm_tran_assign_exam_student` ADD `examination_schedule_details_id` INT NULL DEFAULT NULL AFTER `is_result_publish`,
    ADD `attendence_status` ENUM('i', 'a', 'p') NULL DEFAULT 'i' AFTER `examination_schedule_details_id`,
    ADD `foil_registration_question_papper_id` INT NULL DEFAULT NULL AFTER `attendence_status`,
    ADD `annoted_file` TEXT NULL DEFAULT NULL AFTER `foil_registration_question_papper_id`,
    ADD `all_question_one_comment` LONGTEXT NULL DEFAULT NULL AFTER `annoted_file`,
    ADD `question_paper_checker_id` INT NULL DEFAULT NULL AFTER `all_question_one_comment`;




10.
ALTER TABLE
    `adm_tran_examination` ADD `require_attendance_in_centre` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `publish_time`,
    ADD `set_name_id` INT NULL DEFAULT NULL AFTER `require_attendance_in_centre`;

11.
ALTER TABLE `adm_tran_program_student` ADD `academic_struct_id` INT NULL DEFAULT NULL AFTER `program_student_id`;

12.

ALTER TABLE `adm_tran_program_student` CHANGE `program_id` `university_program_id` INT NULL DEFAULT NULL;

13.

ALTER TABLE `adm_tran_question` ADD `marge_by_db_question_id` INT NULL DEFAULT NULL AFTER `updated_by`, ADD `bulk_import_details_id` INT NULL DEFAULT NULL AFTER `marge_by_db_question_id`;

14.
ALTER TABLE `adm_trn_term` ADD `semester_type_id` INT NOT NULL AFTER `term_name`;

15.
ALTER TABLE `permissions` ADD `ordering` INT NOT NULL DEFAULT '0' AFTER `is_last_node`;

16.
ALTER TABLE
    `roles` ADD `dependent_role_id` INT NULL DEFAULT NULL AFTER `is_hidden`,
    ADD `show_partial_data` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `dependent_role_id`,
    ADD `is_dafult_student_role` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `show_partial_data`,
    ADD `is_teacher_spacific` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `is_dafult_student_role`;


17.
ALTER TABLE
    `users` ADD `username` VARCHAR(255) NULL DEFAULT NULL AFTER `forcefully_logout`,
    ADD `suppot_user_type` ENUM('c') NOT NULL DEFAULT 'c' AFTER `username`,
    ADD `token` VARCHAR(255) NULL DEFAULT NULL AFTER `suppot_user_type`,
    ADD `academic_struct_id` INT NULL DEFAULT NULL AFTER `token`,
    ADD `last_login_auth_struct` INT NULL DEFAULT NULL AFTER `academic_struct_id`,
    ADD `academic_group_id` INT NULL DEFAULT NULL AFTER `last_login_auth_struct`,
    ADD `access_to_academic_struct_id` VARCHAR(255) NULL DEFAULT NULL AFTER `academic_group_id`,
    ADD `last_login_auth_group` INT NULL DEFAULT NULL AFTER `access_to_academic_struct_id`,
    ADD `bulk_data_transfer_lock` INT NULL DEFAULT NULL AFTER `last_login_auth_group`,
    ADD `availability` INT NULL DEFAULT NULL AFTER `bulk_data_transfer_lock`,
    ADD `messenger_color` VARCHAR(255) NULL DEFAULT NULL AFTER `availability`,
    ADD `active_status` TINYINT NOT NULL DEFAULT '0' AFTER `messenger_color`,
    ADD `is_student_view` ENUM('y', 'n') NOT NULL DEFAULT 'n' AFTER `active_status`,
    ADD `student_view_id` INT NULL DEFAULT NULL AFTER `is_student_view`;                







===========================================

1.update `adm_tran_question_tagging` set courses_id=109,`label-0`=1488 WHERE courses_id =14;


DELETE FROM `adm_tran_course_structure` WHERE `adm_tran_course_structure`.`course_structure_id` = 256;
DELETE FROM `adm_tran_course_structure` WHERE `adm_tran_course_structure`.`course_structure_id` = 565;
DELETE FROM `adm_tran_course_structure` WHERE `adm_tran_course_structure`.`course_structure_id` = 567;

update `adm_tran_course_structure`set course_id=96 WHERE `course_id` = 26
update `adm_tran_question_tagging` set courses_id=96,`label-0`=500 WHERE `courses_id` = 26 and `label-0`=256;
update  `adm_tran_question_tagging` set courses_id=96,`label-0`=502 WHERE `courses_id` = 26 and `label-0`=567;
update `adm_tran_question_tagging` set courses_id=96,`label-0`=501 WHERE `courses_id` = 26 and `label-0`=565;
update `adm_tran_question_tagging` set courses_id=96 WHERE `courses_id` = 26;

    
565->501,567->502,256->500





==========================================
ALTER TABLE `adm_tran_assign_exam_student` ADD `attendence_status_in_centre` ENUM('i','a','p') NOT NULL DEFAULT 'i' AFTER `attendence_status`;