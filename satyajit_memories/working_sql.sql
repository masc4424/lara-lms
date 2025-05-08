BEGIN
declare var_end_date date;
declare var_term_id int;
declare var_client_id int;
declare var_assign_teacher_id int;

INSERT into adm_tran_course_content(media_type_id,
media_title,
media_content,
created_by)

select
tn.media_type_id,
tn.media_title,
tn.media_content,
tn.created_by

from(
select 
t2.media_type_id,
t1.media_title,
t1.media_content,
t1.created_by
FROM
(
SELECT if(ex.exam_type='q','quiz','assignment') as media_code,
ex.name as media_title,
ex.examination_id as media_content,
var_created_by as created_by
FROM adm_tran_examination as ex WHERE ex.examination_id = var_examination_id
) as t1 
JOIN adm_mst_media_type as t2 ON t2.code = t1.media_code) as tn
left join  adm_tran_course_content as cc on cc.media_content = tn.media_content
where cc.media_content is null; 



set @course_content_id = (select course_content_id from adm_tran_course_content order BY course_content_id DESC limit 1);


insert into adm_tran_course_structure_content_session(
    course_structure_id,
    course_content_id,
    term_id,
    created_by
)
select

tn.course_structure_id,
tn.course_content_id,
tn.term_id,
tn.created_by

from
(
select 
var_lib_id as course_structure_id,
@course_content_id as course_content_id,
c.term_id as term_id,
var_created_by as created_by
from courses as c WHERE c.id = var_course_id) as tn
left join adm_tran_course_structure_content_session as cscs on cscs.course_content_id = tn.course_content_id and tn.course_structure_id = cscs.course_structure_id and tn.term_id = cscs.term_id
where cscs.course_structure_content_session_id is null;


select 
course_structure_content_session_id 
into 
@var_course_structure_content_session_id 
from adm_tran_course_structure_content_session 
where course_structure_id=var_lib_id
    and course_content_id=@course_content_id;








select end_date into var_end_date from courses as c  join adm_trn_term as tt on tt.term_id = c.term_id where c.id= var_course_id limit 1;


update adm_tran_examination
set 
is_publish='on',
is_examination_paper_generate='on',
examination_step_complete = 'on'

  where examination_id = var_examination_id;
  
  

  select u.client_id into var_client_id from users as u   where u.id= var_created_by limit 1;



INSERT into adm_tran_assign_exam_student(examination_id,
student_id,
client_id,
course_structure_content_session_id,
created_by
)

select

tn.examination_id,
tn.student_id,
tn.client_id,
@var_course_structure_content_session_id as course_structure_content_session_id,
tn.created_by

from(
SELECT
var_examination_id as examination_id,
cs.`user_id` as student_id,
var_client_id as client_id,
var_created_by as created_by

FROM
`adm_tran_course_student` AS cs
join adm_tran_course_structure as cst on cs.course_id = cst.course_id and cst.course_structure_id = var_lib_id and if(cst.section_id,cst.section_id = cs.section_id,1=1)
WHERE cs.course_id = var_course_id) as tn 
LEFT JOIN adm_tran_assign_exam_student as aes on aes.student_id =tn.student_id and aes.examination_id = tn.examination_id
where aes.assign_exam_student_id is null;







INSERT into adm_tran_assign_exam_teacher(
examination_id,
teacher_id,
client_id,
course_structure_content_session_id,
created_by
)

select

tn.examination_id,
tn.user_id,
tn.client_id,
@var_course_structure_content_session_id as course_structure_content_session_id,
tn.created_by 

from
(

SELECT
var_examination_id as examination_id,
cu.user_id,
var_client_id as client_id,
var_created_by as created_by 
FROM
`adm_trn_course_user` AS cu
join adm_tran_examination as e on 1=1


WHERE
cu.course_id = var_course_id
and e.exam_type = 'a'
and e.examination_id  = var_examination_id AND cu.user_id IS NOT NULL) as tn 
LEFT JOIN adm_tran_assign_exam_teacher as aet on aet.teacher_id = tn.user_id and aet.examination_id = tn.examination_id
where aet.assign_exam_teacher_id is null
;



select cu.assign_exam_teacher_id into var_assign_teacher_id from adm_tran_assign_exam_teacher as cu   where cu.examination_id = var_examination_id limit 1;


INSERT into adm_tran_assign_exam_teacher_student(
    examination_id,
    assign_exam_teacher__id,
    assign_exam_student_id,
    client_id,
    created_by

    )

select 

    tn.examination_id,
    tn.assign_exam_teacher__id,
    tn.assign_exam_student_id,
    tn.client_id,
    tn.assign_exam_teacher__id as created_by

from(    
SELECT
    var_examination_id as examination_id,
    var_assign_teacher_id as assign_exam_teacher__id,
    aes.assign_exam_student_id,
    var_client_id as client_id

    
FROM
    adm_tran_assign_exam_student AS aes
    JOIN adm_tran_examination as e on aes.examination_id = e.examination_id AND e.exam_type = 'a'
    
WHERE
    aes.examination_id =var_examination_id) as tn

    LEFT JOIN adm_tran_assign_exam_teacher_student as ets on ets.examination_id = tn.examination_id 
     and  ets.assign_exam_student_id = tn.assign_exam_student_id

    where ets.assign_exam_teacher_student_id is null
    ;

/* examination_lesson_plan_schedule insert data */

INSERT INTO `adm_tran_examination_lesson_plan_schedule`(
    `examination_id`,
    `course_structure_content_session_id`,
    `start_time`,
    `duration`,
    `end_time`,
    `created_by`,
    `client_id`
)
select 
e.examination_id,
@var_course_structure_content_session_id as course_structure_content_session_id,
NOW() as start_time,
e.duration,
var_end_date,
var_created_by as created_by,
var_client_id as client_id
from
adm_tran_examination as e
left join adm_tran_examination_lesson_plan_schedule as elps 
on epls.examination_id = e.examination_id
and elps.course_structure_content_session_id = @var_course_structure_content_session_id
 where e.examination_id = var_examination_id and epls.examination_lesson_plan_schedule_id is null;




    

END