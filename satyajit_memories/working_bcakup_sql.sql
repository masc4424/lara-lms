BEGIN

drop table if exists temp_mc_info;
CREATE TEMPORARY TABLE temp_mc_info

select 

t1.*,
t2.course_id,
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

 
 
END