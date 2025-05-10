BEGIN
 
 

/*create question*/

DELETE q.*
    
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    join adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
     
WHERE
   csh.course_survey_header_id = var_course_survey_header_id;



INSERT INTO `adm_tran_question`(
    `question_type_id`,
    `question_type_label_id`,
    `question_txt`,
    `client_id`,
    `created_by`,
    `course_survey_question_id`
)
SELECT
    13 as question_type_id
    ,0 as question_type_label_id
    ,csq.question
    ,cs.client_id
    ,cs.created_by
    ,csq.course_survey_question_id
    
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    left join adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
     
WHERE
    q.question_id is null and csh.course_survey_header_id = var_course_survey_header_id;



/*create question option*/

delete qo.*

FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    JOIN adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
    JOIN adm_tran_course_survey_answer as csa on csa.course_survey_id = csq.course_survey_id
    JOIN adm_tran_question_option qo on qo.question_id = q.question_id and qo.course_survey_answer_id = csa.course_survey_answer_id
     
WHERE
    csh.course_survey_header_id = var_course_survey_header_id;



INSERT INTO `adm_tran_question_option`(
    `option_sequence`,
    `question_id`,
    `course_survey_answer_id`,
    `option_value`,
    `is_correct`,
    `created_by`
)

SELECT
    csa.ordering as option_sequence 
    ,q.question_id
    ,csa.course_survey_answer_id
    ,csa.answer as option_value
    ,'on' as is_correct
    ,cs.created_by     
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    JOIN adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
    JOIN adm_tran_course_survey_answer as csa on csa.course_survey_id = csq.course_survey_id
    left JOIN adm_tran_question_option qo on qo.question_id = q.question_id and qo.course_survey_answer_id = csa.course_survey_answer_id
     
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and qo.question_option_id is null ORDER BY q.question_id,csa.ordering ASC;    




/*Intert tagging table data*/
delete qt.*
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_course_survey_question AS csq
ON
    csq.course_survey_id = cs.course_survey_id
JOIN adm_tran_question AS q
ON
    q.course_survey_question_id = csq.course_survey_question_id
JOIN adm_tran_question_tagging as qt on qt.question_id = q.question_id    
WHERE
    csh.course_survey_header_id = var_course_survey_header_id
     ;



INSERT INTO `adm_tran_question_tagging`(
    `courses_id`,
    `question_difficulty_id`,
    `question_id`,
    `created_by`
)
SELECT
    csh.course_id,
    1 AS question_difficulty_id,
    q.question_id,
    cs.created_by
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_course_survey_question AS csq
ON
    csq.course_survey_id = cs.course_survey_id
JOIN adm_tran_question AS q
ON
    q.course_survey_question_id = csq.course_survey_question_id
LEFT JOIN adm_tran_question_tagging as qt on qt.question_id = q.question_id    
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and qt.question_tagging_id is null;




/*create exam*/

 INSERT INTO `adm_tran_examination`(
    `examination_name_id`,
    `exam_configuration_id`,
    `exam_type`,
    `exam_method`,
    `set_name_id`,
    `name`,
    `course_survey_id`,
    `client_id`,
    `created_by`
)

select t1.* FROM(
SELECT
    1 as examination_name_id,
    ec.examination_configuration_id as exam_configuration_id,
    'q' as 'exam_type',
    'on' as exam_method,
    0 as set_name_id,
    CONCAT(
        'survey-',
        (COUNT(cs.`course_survey_id`) +1)
    ) AS exam_name,
    cs.course_survey_id,
     cs.client_id,
     cs.created_by
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_mst_examination_configuration as ec on 1=1 and ec.is_default = 'y' AND ec.client_id = 1
WHERE
    csh.course_survey_header_id = var_course_survey_header_id
having cs.`course_survey_id` is not null
    ) as t1
     LEFT JOIN adm_tran_examination as e on e.course_survey_id = t1.course_survey_id
     WHERE e.course_survey_id is null; 


/*create exam question*/
delete eq.*
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_examination AS e
ON
    e.course_survey_id = cs.course_survey_id
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id

JOIN adm_tran_examination_question as eq on eq.examination_id= e.examination_id 
    and csh.course_survey_header_id = var_course_survey_header_id 
    ; 


INSERT INTO `adm_tran_examination_question`(
    `examination_configuration_details_id`,
    `examination_id`,
    `question_id`,
    weightage,
    `client_id`,
    `created_by`
)
SELECT
    ecd.examination_configuration_details_id
    ,e.examination_id
    ,q.question_id
    ,0 as weightage
    ,e.client_id
    ,e.created_by
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_examination AS e
ON
    e.course_survey_id = cs.course_survey_id
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
JOIN adm_tran_question as q on q.course_survey_question_id= csq.course_survey_question_id

LEFT JOIN adm_tran_examination_question as eq on eq.examination_id= e.examination_id and eq.question_id=q.question_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id 
    and eq.examination_question_id is null;     


/*map exam survey*/

INSERT INTO `adm_mst_survey_exam`(
    `examination_id`,
    `course_survey_id`,
    `client_id`,
    `created_by`
)
SELECT
    e.examination_id,
    cs.course_survey_id,
    cs.client_id,
    cs.created_by
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_examination AS e
ON
    cs.course_survey_id = e.course_survey_id
LEFT JOIN adm_mst_survey_exam AS se
ON
    se.course_survey_id = cs.course_survey_id AND se.examination_id = e.examination_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id AND se.survey_exam_id IS NULL;

/*shedule create*/


INSERT INTO `adm_tran_examination_lesson_plan_schedule`(
    `course_survey_header_id`,
    `start_time`,
    `end_time`,
    `created_by`,
    `client_id`
)

SELECT
    csh.course_survey_header_id
    ,css.start_time
    ,css.end_time
    ,csh.created_by
    ,csh.client_id
    
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_tran_course_survey_settings as css on csh.course_survey_header_id = css.course_survey_header_id
    LEFT JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.course_survey_header_id =csh.course_survey_header_id
   where csh.course_survey_header_id = var_course_survey_header_id and elps.examination_lesson_plan_schedule_id is null;

/*assign exam to student*/

delete aes.*
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_mst_survey_exam as se on se.course_survey_id =csh.course_survey_id
    JOIN adm_tran_course_student as cs on cs.course_id = csh.course_id
    JOIN adm_tran_assign_exam_student as aes on aes.course_survey_header_id = csh.course_survey_header_id and aes.student_id = cs.user_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id;


INSERT INTO `adm_tran_assign_exam_student`(
  
    `examination_id`,
    `student_id`,
    `client_id`,
    `created_by`,
    `course_survey_header_id`
)

SELECT
    se.examination_id
    ,cs.user_id
    ,csh.client_id
    ,csh.created_by
    ,csh.course_survey_header_id
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_mst_survey_exam as se on se.course_survey_id =csh.course_survey_id
    JOIN adm_tran_course_student as cs on cs.course_id = csh.course_id
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.course_survey_header_id = csh.course_survey_header_id and aes.student_id = cs.user_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and aes.assign_exam_student_id is null;


END