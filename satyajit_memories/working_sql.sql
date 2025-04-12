BEGIN

drop table if exists temp_mc_info;
CREATE TEMPORARY TABLE temp_mc_info

select 

t1.*,
t2.course_id,
t2.teacher_id,
t2.routine_header_section_id,
t2.section_id,
t2.id as student_user_id

from
(

 
 
 /*Select exam liist*/
 SELECT
    rlps.routine_lesson_plan_session_id,
    rlps.teacher_lesson_plan_course_session_id,
    elp.examination_lesson_plan_id,
    rlps.routine_id,
    rlps.client_id,
    rlps.created_by,
    rlps.partial_status,
    tlpcs.teacher_lesson_plan_course_id,
    tlpcs.lesson_plan_id,
    elp.examination_id,
    elp.pop_quiz_order_number,
    elp.exam_type,
    elp.validity_type,
    elp.validity as duration, 
    NOW() AS start_time,
    CASE 
        WHEN elp.validity_type = 'd' THEN NOW() + INTERVAL elp.validity DAY
        WHEN elp.validity_type = 'h' THEN NOW() + INTERVAL elp.validity HOUR
        WHEN elp.validity_type = 'm' THEN NOW() + INTERVAL elp.validity MINUTE
        ELSE NOW() + INTERVAL elp.validity SECOND
    END AS end_time

FROM
    `adm_mst_routine_lesson_plan_session` AS rlps
JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
ON
    tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id AND tlpcs.is_active = 'y'
JOIN adm_mst_examination_lesson_plan AS elp
ON
    elp.lesson_plan_id = tlpcs.lesson_plan_id
JOIN adm_tran_examination as e on e.examination_id = elp.examination_id 
JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = e.exam_configuration_id
WHERE
    rlps.is_active = 'y' AND rlps.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id and if(var_exam_type ='q',elp.exam_type = 'q',elp.exam_type = 'a')
    and if(var_exam_id > 0 ,e.examination_id=var_exam_id,1=1)
) as t1

join(



/*Select routine student data*/

SELECT
    rlps.routine_lesson_plan_session_id,
    rlps.teacher_lesson_plan_course_session_id,
    rlps.routine_id,
    rlps.partial_status,
    r.course_id,
    r.user_id as teacher_id,
    rhs.routine_header_section_id,
    rhs.section_id,
   u.id
 
FROM
    `adm_mst_routine_lesson_plan_session` AS rlps
    JOIN adm_tran_routine as r on r.routine_id = rlps.routine_id
    JOIN adm_tran_routine_header as rh on rh.routine_header_id = r.routine_header_id
    JOIN adm_tran_routine_header_section as rhs ON rhs.routine_header_id= rh.routine_header_id
   JOIN adm_tran_course_student as cs on cs.course_id = r.course_id and cs.section_id = rhs.section_id
    JOIN users as u on u.id = cs.user_id and u.status = 1
     and u.is_deleted = 'n'
WHERE
    rlps.is_active = 'y' AND rlps.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id



) as t2 on 1=1;



INSERT INTO `adm_tran_examination_lesson_plan_schedule`
( `examination_lesson_plan_id`,
    `routine_lesson_plan_session_id`,
    `start_time`,
    `duration`,
    `end_time`,
    `created_by`,
    `client_id`)
SELECT
    ti.`examination_lesson_plan_id`,
    ti.`routine_lesson_plan_session_id`,
    ti.`start_time`,
    ti.`duration`,
    ti.`end_time`,
    ti.`created_by`,
    ti.`client_id`
FROM
    temp_mc_info as ti
    left JOIN adm_tran_examination_lesson_plan_schedule as elps
     on ti.examination_lesson_plan_id = elps.examination_lesson_plan_id
     and  elps.routine_lesson_plan_session_id = ti.routine_lesson_plan_session_id 
    where elps.examination_lesson_plan_schedule_id is null
    GROUP BY
    ti.routine_lesson_plan_session_id,ti.examination_lesson_plan_id;


/*student map to exam adm_tran_assign_exam_student*/

INSERT INTO `adm_tran_assign_exam_student`
(examination_id,student_id,routine_lesson_plan_session_id
,client_id,created_by)
select 
    ti.`examination_id`,
    ti.student_user_id as student_id,
    ti.`routine_lesson_plan_session_id`,
    ti.client_id,
    ti.created_by
from temp_mc_info as ti
left JOIN adm_tran_assign_exam_student as aes 
 on ti.examination_id = aes.examination_id
 and ti.student_user_id = aes.student_id
 and ti.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id
 where aes.assign_exam_student_id is null;



 /*Assign exam teacher*/
 INSERT into adm_tran_assign_exam_teacher(
examination_id,
teacher_id,
routine_lesson_plan_session_id,
client_id,
created_by
)
select 
    ti.`examination_id`,
    ti.teacher_id as teacher_id,
    ti.`routine_lesson_plan_session_id`,
    ti.client_id,
    ti.created_by
from temp_mc_info as ti
left JOIN adm_tran_assign_exam_teacher as aet 
 on ti.examination_id = aet.examination_id
 and ti.teacher_id = aet.teacher_id
 and ti.routine_lesson_plan_session_id = aet.routine_lesson_plan_session_id
 where aet.assign_exam_teacher_id is null
 group by ti.routine_lesson_plan_session_id,ti.examination_id,ti.teacher_id;
    

 /*Assign teacher student map*/

INSERT into adm_tran_assign_exam_teacher_student(
    examination_id,
    assign_exam_teacher__id,
    assign_exam_student_id,
    client_id,
    created_by

    )
select 
    ti.`examination_id`,
    aet.assign_exam_teacher_id as teacher_id,
    aes.`assign_exam_student_id` as assign_exam_student_id,
    ti.client_id,
    ti.created_by
from temp_mc_info as ti
join adm_tran_assign_exam_student as aes on aes.examination_id = ti.examination_id and ti.student_user_id = aes.student_id and aes.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id

join adm_tran_assign_exam_teacher as aet on aet.examination_id = ti.examination_id and ti.teacher_id = aet.teacher_id and aet.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id

left JOIN adm_tran_assign_exam_teacher_student as aets 
 on ti.examination_id = aets.examination_id
 and aet.assign_exam_teacher_id = aets.assign_exam_teacher__id
 and aes.assign_exam_student_id = aets.assign_exam_student_id
 where aets.assign_exam_teacher_student_id is null;
 
 
END