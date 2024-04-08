1.ALTER TABLE `adm_tran_question_tagging` CHANGE `marks` `marks` DECIMAL(10,2) NULL DEFAULT NULL;


============================================
course_question_difficulty_row.blade
course_question_difficulty_create.blade
course_question_difficulty.blade



2.205 exam


UPDATE `adm_tran_question_option` SET `option_value` = '3' WHERE `adm_tran_question_option`.`question_option_id` = 65679;
UPDATE `adm_tran_question_option` SET `option_value` = '2' WHERE `adm_tran_question_option`.`question_option_id` = 65685;

update `adm_tran_question_option` as qo JOIN adm_tran_question as q ON qo.question_id = q.question_id set qo.option_value = REPLACE ( REPLACE (qo.option_value, '<p>', ''), '</p>', '' ) WHERE q.question_type_label_id = 124;


output
================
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