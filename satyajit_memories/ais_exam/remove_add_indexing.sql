ALTER TABLE `adm_tran_assign_exam_student` 
ADD INDEX `examination_id` (`examination_id` ASC) INVISIBLE,
ADD INDEX `student_id` (`student_id` ASC) INVISIBLE;


ALTER TABLE `adm_tran_examination_question` 
ADD INDEX `examination_configuration_details_id` (`examination_configuration_details_id` ASC) INVISIBLE,
ADD INDEX `examination_id` (`examination_id` ASC) INVISIBLE,
ADD INDEX `question_id` (`question_id` ASC) INVISIBLE;


ALTER TABLE `ais_20241128_1`.`adm_tran_student_examination` 
ADD INDEX `examination_configuration_details_id` (`examination_configuration_details_id` ASC) INVISIBLE,
ADD INDEX `assign_exam_student_id` (`assign_exam_student_id` ASC) INVISIBLE,
ADD INDEX `question_id` (`question_id` ASC) INVISIBLE;

ALTER TABLE `ais_20241128_1`.`adm_tran_student_examination_option` 
ADD INDEX `assign_exam_student_id` (`assign_exam_student_id` ASC) INVISIBLE,
ADD INDEX `question_id` (`question_id` ASC) INVISIBLE,
ADD INDEX `question_option_id` (`question_option_id` ASC) INVISIBLE;

