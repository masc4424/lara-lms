1.Interger type question
=========================

select
eq.question_id
,eq.weightage
,q.question_type_id
,q.question_type_label_id
,qo.option_value
 
from adm_tran_examination as ex 
join adm_tran_examination_question as eq on ex.examination_id = eq.examination_id
JOIN adm_tran_question as q on q.question_id = eq.question_id
JOIN adm_tran_question_option as qo on qo.question_id = q.question_id and qo.is_correct = 'on'

where ex.examination_id = 1 and q.question_type_label_id in (124,5)

2.select option value of question
==================================

SELECT *
FROM `adm_tran_question_option`
where question_id = 8575

3.REPLACE option value as Interger
====================================

update
 
 
    `adm_tran_question_option` as qo
    JOIN  adm_tran_question as q ON qo.question_id = q.question_id
    set qo.option_value = REPLACE
    (
    REPLACE
        (qo.option_value, '<p>', ''),
        '</p>',
        ''
)
WHERE
    q.question_type_label_id = 124;


/*re exam*/

UPDATE `adm_tran_assign_exam_student` SET `start_time` = NULL,`end_at`=null WHERE `adm_tran_assign_exam_student`.`assign_exam_student_id` > 15;

DELETE FROM `adm_tran_student_examination` WHERE `assign_exam_student_id` > 15

DELETE FROM `adm_tran_result_details` WHERE `examination_id` >1




INSERT INTO `adm_mst_program` (`program_id`, `name`, `client_id`, `description`, `is_active`, `created_by`, `created_at`, `updated_by`, `updated_at`) VALUES (NULL, 'Exter_program', '29', NULL, 'y', '114', '2023-06-26 15:49:21', '114', '2023-12-19 18:39:44');
UPDATE `adm_mst_program` SET `name` = 'Extra_program' WHERE `adm_mst_program`.`program_id` = 27;
UPDATE `courses` SET `program_id` = '27' WHERE `courses`.`id` = 64;
UPDATE `courses` SET `program_id` = '27' WHERE `courses`.`id` = 59;
UPDATE `courses` SET `program_id` = '2' WHERE `courses`.`id` = 17;
UPDATE `courses` SET `program_id` = '5' WHERE `courses`.`id` = 71;
UPDATE `courses` SET `program_id` = '14' WHERE `courses`.`id` = 140;
UPDATE `courses` SET `program_id` = '8' WHERE `courses`.`id` = 137;
UPDATE `courses` SET `program_id` = '3' WHERE `courses`.`id` = 7;








/*Clean data base*/
=====================

TRUNCATE `adm_tran_assign_exam_student`;
TRUNCATE `adm_tran_assign_exam_teacher`;
TRUNCATE `adm_tran_assign_exam_teacher_student`;
TRUNCATE `adm_tran_assign_exam_teacher_student_feedback`;
TRUNCATE `adm_tran_assign_exam_teacher_student_marks`;

TRUNCATE `adm_tran_examination_result`;
TRUNCATE `adm_tran_student_examination`;
TRUNCATE `adm_tran_student_examination_matching_option`;
TRUNCATE `adm_tran_student_examination_option`;

/*Clear exam*/
=============


TRUNCATE `adm_tran_examination`;
TRUNCATE `adm_tran_examination_question`;    

DELETE FROM `adm_mst_examination_configuration_details` WHERE `examination_configuration_id` != 11











========================================

/*re set exam*/

UPDATE `adm_tran_assign_exam_student`
 SET `start_time` = NULL,`end_at`=null,time_elapsed=null,total_time_elapsed=null 
 WHERE `examination_id` = 8;