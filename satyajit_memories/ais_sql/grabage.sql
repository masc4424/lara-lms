UPDATE `adm_tran_assign_exam_student` SET `student_id` = '146' WHERE `adm_tran_assign_exam_student`.`assign_exam_student_id` = 107;

update `adm_tran_student_examination` set `student_id` = 146 WHERE `assign_exam_student_id` = 107;

update `adm_tran_student_examination_option` set `student_id` = 146 WHERE `assign_exam_student_id` = 107
update `adm_tran_result_details` set `student_id` = 146 WHERE `assign_exam_student_id` = 107;



INSERT INTO `adm_tran_student_examination`(`student_examination_id`, `examination_configuration_details_id`, `assign_exam_student_id`, `student_id`, `sequence_number`, `question_id`, `is_student_answered`, `ans1`, `ans2`, `ans3`, `ans4`, `ans5`, `desc_ans1`, `desc_ans2`, `doc_ans1`, `doc_ans2`, `student_remark`, `teacher_remark`, `created_by`, `created_at`, `updated_by`, `updated_at`) SELECT se.* FROM `adm_tran_assign_exam_student` as aes JOIN adm_tran_student_examination_meg as se on aes.assign_exam_student_id = se.assign_exam_student_id WHERE aes.`assign_exam_student_id` IN(23, 24, 25, 26);

TRUNCATE TABLE `adm_tran_student_examination_option`


INSERT INTO `adm_tran_student_examination_option`( `assign_exam_student_id`, `student_id`, `sequence_number`, `question_id`, `question_option_id`, `created_by`) SELECT aes.assign_exam_student_id ,aes.student_id ,qo.option_sequence ,eq.question_id ,qo.question_option_id ,1 FROM `adm_tran_assign_exam_student` AS aes JOIN adm_tran_examination_question as eq on eq.examination_id = aes.examination_id JOIN adm_tran_question_option as qo on qo.question_id = eq.question_id WHERE aes.start_time IS NOT NULL AND aes.end_at IS NOT NULL;