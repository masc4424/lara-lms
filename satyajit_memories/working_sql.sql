BEGIN


INSERT INTO `adm_tran_examination_schedule_details`(
    `examination_schedule_id`,
    `courses_id`,
    `shedule_nature_id`,
    `is_modified_schedule_details`,
    `examination_schedule_details_dec`,
    `client_id`,
    `is_active`,
    `created_by`
)


SELECT
    es.examination_schedule_id AS `examination_schedule_id`,
    t1.id AS `courses_id`,
    t1.shedule_nature_id,
    'n' AS `is_modified_schedule_details`,
    null AS `examination_schedule_details_dec`,
    t1.client_id AS `client_id`,
    'y' AS `is_active`,
    t1.client_id  AS created_by
FROM
(

SELECT

    c.*,sn_t.shedule_nature_id,es.examination_schedule_id
FROM
    `courses` as c
    JOIN adm_mst_shedule_nature as sn_t on 1=1 
    JOIN adm_tran_examination_schedule as es on es.term_id = c.term_id
   
WHERE
    sn_t.shedule_nature_id=1
                   
   ) as t1
    JOIN
    (
    SELECT
<<<<<<< HEAD
    es_.*,esup.examination_schedule_university_program_id,esup.university_program_id
    FROM 

    adm_tran_examination_schedule as es_ 

    LEFT JOIN adm_tran_examination_schedule_university_program  as esup on es_.examination_schedule_id = esup.examination_schedule_id

    where es_.examination_schedule_id = var_examination_schedule_id 
     

    ) as es on es.examination_schedule_id = t1.examination_schedule_id 
    JOIN adm_mst_university_program_course  as upc on upc.mst_courses_id = t1.mst_courses_id 
    and if(es.examination_schedule_university_program_id is not null,es.university_program_id = upc.university_program_id,1=1) 
    
    JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN(

    SELECT
    es_.*,esps.examination_schedule_program_or_semester_id,esps.program_id
    FROM 

    adm_tran_examination_schedule as es_ 

    LEFT JOIN  adm_tran_examination_schedule_program_or_semester  as esps on es_.examination_schedule_id = esps.examination_schedule_id

    where es_.examination_schedule_id = var_examination_schedule_id 
     
    ) as t2 on t2.examination_schedule_id = es.examination_schedule_id
    and if(t2.program_id is not null,t2.upcs = upcs.program_id,1=1) 


    LEFT JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id 
    and t1.id = esd.courses_id and t1.shedule_nature_id = esd.shedule_nature_id
WHERE es.examination_schedule_id = var_examination_schedule_id
and esd.examination_schedule_details_id is null  GROUP by t1.id;


end
=======
        adm_tran_exam_schedule_foil.exam_schedule_foil_id,
        v.name AS venue_name,
        c.title AS course_name,
        adm_tran_exam_schedule_foil.foil_no,
        adm_tran_exam_schedule_foil.foil_number,
        es.schedule_title,
        ess.full_name,
        ess.phone_no,
        ess.registration_no,
        ess.exam_schedule_student_id,
        aes.attendence_status,
        frqp.foil_registration_question_papper_id,
        aes.assign_exam_student_id,
        e.name AS exam_paper,
        qps.name AS paper_set,
        aes.all_question_one_file_upload,
        c.id AS course_id,
       
        esd.examination_schedule_details_id
    FROM
        `adm_tran_exam_schedule_foil`
    JOIN `adm_tran_examination_schedule_details` AS `esd`
    ON
        `esd`.`examination_schedule_details_id` = `adm_tran_exam_schedule_foil`.`examination_schedule_details_id`
    JOIN `adm_tran_examination_schedule` AS `es`
    ON
        `es`.`examination_schedule_id` = `esd`.`examination_schedule_id`
    JOIN `adm_tran_foil_registration_question_papper` AS `frqp`
    ON
        `frqp`.`exam_schedule_foil_id` = `adm_tran_exam_schedule_foil`.`exam_schedule_foil_id`
    JOIN adm_tran_exam_schedule_student AS ess
    ON
        ess.registration_no = frqp.registration_no AND es.examination_schedule_id = ess.examination_schedule_id
    JOIN adm_tran_assign_exam_student AS aes
    ON
        aes.foil_registration_question_papper_id = frqp.foil_registration_question_papper_id AND aes.all_question_one_file_upload IS NOT NULL
    JOIN courses AS c
    ON
        c.id = esd.courses_id
    JOIN adm_tran_venue AS v
    ON
        v.venue_id = adm_tran_exam_schedule_foil.venue_id
    JOIN adm_tran_examination AS e
    ON
        e.examination_id = aes.examination_id
    JOIN adm_mst_question_paper_set AS qps
    ON
        e.set_name_id = qps.question_paper_set_id
    WHERE
        es.client_id = 76 AND frqp.exam_schedule_foil_id = 1 AND aes.attendence_status = "p"
) AS t1
JOIN(
    SELECT examination_schedule_details_id,
        registration_no,
        tab2_id,
        MAX(
            IF(marks_type = "t", marks, NULL)
        ) AS theory_marks,
        
    FROM
        adm_tran_tab2
    GROUP BY
        registration_no,
        examination_schedule_details_id
) AS t2
ON
<<<<<<< HEAD
    cs.course_id = c.id
JOIN adm_tran_course_structure_content_session AS cscs
ON
    cscs.course_structure_id = cs.course_structure_id
JOIN adm_tran_course_content AS cc
ON
    cc.course_content_id = cscs.course_content_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = cc.media_content AND (e.result_process_status = 'c' or e.exam_type='q')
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
    e.examination_id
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
    e.examination_id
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
ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');


-- select * from temp_header_info;




drop table if exists temp_basic_cal_data;
CREATE TEMPORARY TABLE temp_basic_cal_data
select cs.user_id,if(temp_header_info.nevigate_type = 'c',temp_header_info.weightage,temp_header_info.total_marks) as igd_total_marks,
-- if(temp_header_info.nevigate_type = 'tot',acsg_.actual_get_score,igd.get_score) as actual_get_score,
case temp_header_info.nevigate_type 
when 'gre' then acsg.name
when 'tot' then acsg.actual_get_score
when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
else
igd.get_score

end as igd_get_score,
temp_header_info.* from temp_header_info
JOIN adm_tran_course_student as cs on cs.course_id=var_active_course_id and 1=1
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

select * from temp_basic_cal_data;



delete acsg.* from adm_tran_active_course_student_grade as acsg
JOIN(    
select t1.*,fmd.name,fmd.client_id from( 
select gc_marking_scheme_header_id,course_id,user_id,
sum(coalesce(mc_actual_get_score,0)) as actual_get_score
from(
select user_id,sum(igd_total_marks) as total_marks,
sum(igd_get_score) as get_score,tran_gc_marking_scheme_id,gc_marking_scheme_header_id,course_id,
weightage, sum(igd_get_score)/sum(igd_total_marks)*weightage as mc_actual_get_score
from temp_basic_cal_data 
GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
) as t1 
JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
and t1.actual_get_score between fmd.marks_from and fmd.marks_to
) as t2 on t2.course_id = acsg.course_id and t2.user_id = acsg.student_id;


/*

INSERT INTO `adm_tran_active_course_student_grade`(
    `gc_marking_scheme_header_id`,
    `course_id`,
    `student_id`,
    `actual_get_score`,
    `name`,
    `client_id`,
    `created_by`
)
select t1.*,fmd.name,fmd.client_id,fmd.client_id as created_by  from( 
select gc_marking_scheme_header_id,course_id,user_id,sum(coalesce(mc_actual_get_score,0)) as actual_get_score
from(
select user_id,sum(igd_total_marks) as total_marks,
sum(igd_get_score) as get_score,tran_gc_marking_scheme_id,gc_marking_scheme_header_id,course_id,
weightage, sum(igd_get_score)/sum(igd_total_marks)*weightage as mc_actual_get_score
from temp_basic_cal_data 
GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
) as t1 
JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
and t1.actual_get_score between fmd.marks_from and fmd.marks_to;
*/

END
=======
    t1.examination_schedule_details_id = t2.examination_schedule_details_id AND t1.registration_no = t2.registration_no
>>>>>>> av_shedule_exam_mr_scheme_eff_20250213
>>>>>>> av_prost_release_20250129
