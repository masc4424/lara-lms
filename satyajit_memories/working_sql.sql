BEGIN

SET @var_gc_marking_scheme_header_id = (
    SELECT gc_marking_scheme_header_id
    FROM adm_gc_marking_scheme_course
    WHERE course_id = var_active_course_id
    LIMIT 1
);
set @course_id_ = var_active_course_id;






drop table if exists temp_mc_info;
CREATE TEMPORARY TABLE temp_mc_info

SELECT
    
    msc.gc_marking_scheme_header_id,
    msc.course_id,
    mc.tran_gc_marking_scheme_id,
    mc.nevigate_type,
    mc.examination_name_id,
    mc.custom_name,
    mc.custom_nevigate_id,
    mc.weightage
    
FROM
    `adm_gc_marking_scheme_course` AS msc
    JOIN adm_tran_gc_marking_scheme as mc on mc.gc_marking_scheme_header_id = msc.gc_marking_scheme_header_id
    
WHERE
    msc.course_id = var_active_course_id

union

select 
    @var_gc_marking_scheme_header_id as gc_marking_scheme_header_id,
   t1. courses_id as course_id,
    -1*id as tran_gc_marking_scheme_id,
    case id 
    WHEN 1 THEN 'stu'
    WHEN 2 THEN 'tot'
    WHEN 3 THEN 'gre'
    END AS nevigate_type,
    null as examination_name_id,
    case id 
    WHEN 1 THEN 'Student'
    WHEN 2 THEN 'Total Marks'
    WHEN 3 THEN 'Grade'
    END AS custom_name,
    null as custom_nevigate_id,
    0 as weightage

    from 


    adm_incr
    join( select var_active_course_id as courses_id) as t1 on  1=1
  

    where adm_incr.id < 4;    

 
    



/*Quize,Assessment list*/

drop table if exists temp_exam_list;
CREATE TEMPORARY TABLE temp_exam_list

SELECT
    c.id,
    cc.media_title as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id

FROM
    `courses` AS c
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c.id
JOIN adm_tran_course_structure_content_session AS cscs
ON
    cscs.course_structure_id = cs.course_structure_id
JOIN adm_tran_course_content AS cc
ON
    cc.course_content_id = cscs.course_content_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = cc.media_content 
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id AND ec.is_graded_exam
WHERE
    c.id = var_active_course_id


/*out side exam create for grading exam*/

union

SELECT
    ec.integrated_course_id as id,
    e.name as exam_name, 
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `adm_tran_examination` as e
    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id =e.exam_configuration_id
 WHERE 
    ec.is_graded_exam = 'y' 
    and ec.integrated_course_id = var_active_course_id

/*Shedule exam*/

union

SELECT
    esd.courses_id AS id,
    en.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `adm_tran_examination` AS e
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = ec.examination_schedule_details_id
JOIN adm_mst_examination_name AS en
ON
    en.examination_name_id = ec.examination_name_id
WHERE
    ec.is_graded_exam = 'y' 
    AND esd.courses_id = var_active_course_id; 

drop table if exists temp_header_info;
CREATE TEMPORARY TABLE temp_header_info
select 
temp_mc_info.tran_gc_marking_scheme_id,
temp_mc_info.gc_marking_scheme_header_id,
temp_mc_info.course_id,
temp_mc_info.nevigate_type, 
temp_mc_info.examination_name_id,
temp_mc_info.custom_nevigate_id,
temp_mc_info.weightage, 
if(temp_mc_info.nevigate_type='c',temp_mc_info.custom_name,temp_exam_list.exam_name) as hader_name,
if(temp_mc_info.nevigate_type='c',temp_mc_info.custom_name,
    CASE temp_mc_info.nevigate_type
    WHEN 'q' THEN 'Quiz'
    WHEN 'a' THEN 'Assessment'
    WHEN 'e' THEN 'Examination'
    WHEN 'stu' THEN 'Student'
    WHEN 'tot' THEN 'Total Marks'
    WHEN 'gre' THEN 'Grade'
    else '' end ) as mc_hader_name,

-- if(temp_mc_info.nevigate_type = 'c',temp_mc_info.custom_name,temp_exam_list.exam_name) as header_name,
temp_exam_list.examination_id,
temp_exam_list.total_marks

from temp_mc_info
left JOIN temp_exam_list on temp_exam_list.exam_type = temp_mc_info.nevigate_type

and
case 

/*WHEN temp_exam_list.exam_type = 'q' THEN 
 temp_mc_info.examination_name_id = temp_exam_list.examination_name_id or temp_mc_info.examination_name_id is null

 WHEN temp_exam_list.exam_type = 'a' THEN 
 temp_mc_info.examination_name_id = temp_exam_list.examination_name_id or temp_mc_info.examination_name_id is null*/

 WHEN temp_exam_list.exam_type = 'e' THEN 
 temp_mc_info.examination_name_id = temp_exam_list.examination_name_id 
 else
  temp_mc_info.examination_name_id is null
  end

ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');

select cs.user_id,igd.total_marks as igd_total_marks,
-- if(temp_header_info.nevigate_type = 'tot',acsg_.actual_get_score,igd.get_score) as actual_get_score,
case temp_header_info.nevigate_type 
when 'gre' then acsg.name
when 'tot' then acsg.actual_get_score
when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
else
igd.get_score

end as igd_get_score,
temp_header_info.* from temp_header_info
JOIN adm_tran_course_student as cs on cs.course_id=var_active_course_id and if(var_student_id =0,1=1,cs.user_id = var_student_id)
JOIN users as u on u.id = cs.user_id
left JOIN adm_tran_ind_grade_book as igd on CASE temp_header_info.nevigate_type
when 'c'  then temp_header_info.tran_gc_marking_scheme_id = igd.tran_gc_marking_scheme_id
else igd.examination_id = temp_header_info.examination_id
end
and igd.course_id = temp_header_info.course_id and igd.student_id = cs.user_id 
left JOIN adm_tran_active_course_student_grade as acsg on 
acsg.gc_marking_scheme_header_id = temp_header_info.gc_marking_scheme_header_id
and acsg.course_id=temp_header_info.course_id
and acsg.student_id=cs.user_id and (temp_header_info.nevigate_type = 'gre' or temp_header_info.nevigate_type = 'tot') 



ORDER BY cs.user_id,FIELD(temp_header_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre')
;





END