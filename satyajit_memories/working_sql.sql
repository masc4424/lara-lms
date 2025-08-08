BEGIN


/*send course id custom marks convert*/ 
INSERT INTO `adm_tran_ind_grade_book`(`tran_gc_marking_scheme_id`, `student_id`, `course_id`, `total_marks`, `get_score`, `data_origin`,`created_by`, `client_id`)
SELECT
    scms.`tran_gc_marking_scheme_id`,
    scms.`student_id`,
    scms.`course_id`,
    ms.weightage,
    scms.`get_score`,
    's' AS data_origin,
    scms.`client_id` AS created_by,
    scms.`client_id` AS client_id
FROM
    `adm_mst_ind_student_custom_marking_scheme_val` AS scms
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id
LEFT JOIN adm_tran_ind_grade_book as igk on igk.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id 
and igk.course_id = scms.course_id 
and scms.student_id = igk.student_id    
WHERE
    scms.`course_id` = var_course_id and igk.ind_grade_book_id is null;


<<<<<<< HEAD

/*send schedule or sechedule details id for custom marks convert*/

INSERT INTO `adm_tran_ind_grade_book`(
    `tran_gc_marking_scheme_id`,
    `student_id`,
    `course_id`,
    `total_marks`,
    `get_score`,
    `data_origin`,
    `created_by`,
    `client_id`
)
SELECT
    scms.`tran_gc_marking_scheme_id`,
    scms.`student_id`,
    scms.`course_id`,
    ms.weightage,
    scms.`get_score`,
    's' AS data_origin,
    scms.`client_id` AS created_by,
    scms.`client_id` AS client_id
FROM
    adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN courses AS c
ON
    c.mst_courses_id = esd.mst_courses_id AND es.term_id = c.term_id
JOIN `adm_mst_ind_student_custom_marking_scheme_val` AS scms
ON
    c.id = scms.course_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id
LEFT JOIN adm_tran_ind_grade_book AS igk
ON
    igk.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id AND igk.course_id = scms.course_id AND scms.student_id = igk.student_id

WHERE
    igk.ind_grade_book_id IS NULL
    AND (
        (var_schedule_id > 0 AND es.examination_schedule_id = var_schedule_id)
        OR
        (var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id)
      );



/*schedule or schedule details id convert  tab2*/

INSERT INTO `adm_tran_ind_grade_book`(
    `examination_id`,
    `course_id`,
    `student_id`,
    `total_marks`,
    `get_score`,
    `data_origin`,
    `client_id`,
    `created_by`
)
SELECT
    e.examination_id,
    c.id as course_id,
    u.id,
    ec.total_marks,
    t2.marks,
    's' AS data_origin,
    u.client_id AS client_id,
    u.client_id AS created_by
FROM
    `adm_tran_tab2` AS t2
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = t2.examination_schedule_details_id

JOIN  adm_tran_examination_schedule  as es on es.examination_schedule_id = esd.examination_schedule_id    

JOIN courses as  c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id

JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id AND ec.examination_schedule_id = esd.examination_schedule_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN users AS u
ON
    u.identification_number = t2.registration_no
LEFT JOIN adm_tran_ind_grade_book AS igb
ON
    igb.examination_id = e.examination_id AND igb.student_id = u.id
WHERE
    igb.ind_grade_book_id IS NULL
    AND (
        (var_schedule_id > 0 AND esd.examination_schedule_id = var_schedule_id)
        OR
        (var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id)
      );


update
    `adm_tran_examination_schedule` as es
    JOIN adm_tran_examination_schedule_details as esd on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_mst_examination_configuration as ec on ec.examination_schedule_id = es.examination_schedule_id and ec.examination_schedule_details_id = esd.examination_schedule_details_id
    JOIN courses as c on c.mst_courses_id =  esd.mst_courses_id and c.term_id = es.term_id
    JOIN adm_tran_examination as e on e.exam_configuration_id = ec.examination_configuration_id
    JOIN  adm_tran_assign_exam_student as aes on aes.examination_id = e.examination_id
    JOIN adm_tran_foil_registration_question_papper as frqp on frqp.foil_registration_question_papper_id = aes.foil_registration_question_papper_id
    JOIN users as u on u.identification_number =frqp.registration_no
    
    set ec.is_graded_exam=es.is_graded_exam , ec.integrated_course_id =c.id,e.is_examination_paper_generate ='on',aes.student_id=u.id
  
where 
(var_schedule_id > 0 AND esd.examination_schedule_id = var_schedule_id)
        OR
        (var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id)

    ; 


/* list course list */


drop table if exists process_course_list;
CREATE TEMPORARY TABLE process_course_list

SELECT
    es.`examination_schedule_id`,
    esd.examination_schedule_details_id,
    c.id
FROM
    `adm_tran_examination_schedule` AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    es.examination_schedule_id = esd.examination_schedule_id
JOIN courses AS c
ON
    c.mst_courses_id = esd.mst_courses_id AND c.term_id = es.term_id
WHERE
    (
        var_schedule_id > 0 AND es.examination_schedule_id = var_schedule_id
    ) OR(
        var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id
    ) OR(var_course_id > 0 AND c.id = var_course_id);       





    /*result process*/

    WHILE EXISTS (SELECT 1 FROM process_course_list) DO

        SELECT 
            id
        INTO 
            var_course_id
        FROM process_course_list
        LIMIT 1;

        
        DELETE FROM process_course_list WHERE id = var_course_id;

          
        /*pocess one by one course result*/


        SET @var_gc_marking_scheme_header_id = (
            SELECT gc_marking_scheme_header_id
            FROM adm_gc_marking_scheme_course
            WHERE course_id = var_course_id
            LIMIT 1
        );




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
            msc.course_id = var_course_id;    

         
            





        drop table if exists temp_exam_list;
        CREATE TEMPORARY TABLE temp_exam_list

        SELECT
            c.id,
            cc.media_title as exam_name,
            ec.total_marks,
            e.exam_type,
            e.examination_id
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
            e.examination_id = cc.media_content AND (e.result_process_status = 'c' or e.exam_type='q')
        JOIN adm_mst_examination_configuration AS ec
        ON
            ec.examination_configuration_id = e.exam_configuration_id AND ec.is_graded_exam ='y'
        WHERE
            c.id = var_course_id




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
            ec.is_graded_exam = 'y'  and ec.examination_schedule_id is null and ec.examination_schedule_details_id is null
            and ec.integrated_course_id = var_course_id



        union

        SELECT
            c.id AS id,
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

        JOIN adm_tran_examination_schedule as es ON es.examination_schedule_id = esd.examination_schedule_id    

        JOIN courses as c on c.mst_courses_id = esd.mst_courses_id AND es.term_id = c.term_id

        JOIN adm_mst_examination_name AS en
        ON
            en.examination_name_id = ec.examination_name_id
        WHERE
            ec.is_graded_exam = 'y' 
            AND c.id = var_course_id;


          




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


        temp_exam_list.examination_id,
        temp_exam_list.total_marks

        from temp_mc_info
        left JOIN temp_exam_list on temp_exam_list.exam_type = temp_mc_info.nevigate_type
        ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');
=======
SET @var_gc_marking_scheme_header_id = (
    SELECT gc_marking_scheme_header_id
    FROM adm_gc_marking_scheme_course
    WHERE course_id = var_active_course_id
    LIMIT 1
);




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
    msc.course_id = var_active_course_id;    

 
    
>>>>>>> e9f07e6d9e376ec26ce0575ca4bb94a032a42c70





<<<<<<< HEAD
        drop table if exists temp_basic_cal_data;
        CREATE TEMPORARY TABLE temp_basic_cal_data
        select cs.user_id,if(temp_header_info.nevigate_type = 'c',temp_header_info.weightage,temp_header_info.total_marks) as igd_total_marks,

        case temp_header_info.nevigate_type 
        when 'gre' then acsg.name
        when 'tot' then acsg.actual_get_score
        when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
        else
        igd.get_score

        end as igd_get_score,
        temp_header_info.* from temp_header_info

        JOIN courses as c ON c.id = temp_header_info.course_id


        JOIN adm_tran_course_student as cs on cs.course_id=var_course_id and 1=1
        JOIN users as u on u.id = cs.user_id
        left JOIN adm_tran_ind_grade_book as igd on CASE temp_header_info.nevigate_type
        when 'c'  then temp_header_info.tran_gc_marking_scheme_id = igd.tran_gc_marking_scheme_id
        else igd.examination_id = temp_header_info.examination_id
        end
        and igd.course_id = temp_header_info.course_id and igd.student_id = cs.user_id 

        left JOIN adm_tran_active_course_student_grade as acsg on 
        acsg.gc_marking_scheme_header_id = temp_header_info.gc_marking_scheme_header_id


        -- and acsg.course_id=temp_header_info.course_id
        and acsg.mst_course_id = c.mst_courses_id AND acsg.is_active = 'y'



        and acsg.student_id=cs.user_id and (temp_header_info.nevigate_type = 'gre' or temp_header_info.nevigate_type = 'tot') 

        ORDER BY cs.user_id,FIELD(temp_header_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre')
        ;






=======
drop table if exists temp_exam_list;
CREATE TEMPORARY TABLE temp_exam_list

SELECT
    c.id,
    cc.media_title as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id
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
    e.examination_id = cc.media_content AND (e.result_process_status = 'c' or e.exam_type='q')
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id AND ec.is_graded_exam ='y'
WHERE
    c.id = var_active_course_id
>>>>>>> e9f07e6d9e376ec26ce0575ca4bb94a032a42c70


        delete acsg.* from

        courses as c

        join(    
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
        ) as t2 on t2.course_id = c.id


        JOIN adm_tran_active_course_student_grade as acsg


        on c.mst_courses_id = acsg.mst_course_id 
        and t2.user_id = acsg.student_id 
        and acsg.is_active = 'y' and c.id = var_course_id;

        -- select * from temp_basic_cal_data;


        INSERT INTO `adm_tran_active_course_student_grade`(
            `gc_marking_scheme_header_id`,
            `mst_course_id`,
            `student_id`,
            `actual_get_score`,
            `name`,
            `client_id`,
            `created_by`
        )
        select t1.gc_marking_scheme_header_id
        ,t1.mst_courses_id
        ,t1.user_id
        ,t1.actual_get_score
        ,fmd.name,fmd.client_id,fmd.client_id as created_by  from( 
        select gc_marking_scheme_header_id
        ,mst_courses_id
        ,course_id
        ,user_id
        ,sum(coalesce(mc_actual_get_score,0)) as actual_get_score
        from(
        select temp_basic_cal_data.user_id
        ,sum(temp_basic_cal_data.igd_total_marks) as total_marks
        ,sum(temp_basic_cal_data.igd_get_score) as get_score
        ,temp_basic_cal_data.tran_gc_marking_scheme_id
        ,temp_basic_cal_data.gc_marking_scheme_header_id
        ,c.mst_courses_id
        ,temp_basic_cal_data.course_id
        ,temp_basic_cal_data.weightage
        , sum(temp_basic_cal_data.igd_get_score)/sum(temp_basic_cal_data.igd_total_marks)*temp_basic_cal_data.weightage as mc_actual_get_score
        from temp_basic_cal_data 
        JOIN courses as c on c.id = temp_basic_cal_data.course_id
        GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
        ) as t1 
        JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
        and t1.actual_get_score between fmd.marks_from and fmd.marks_to;



<<<<<<< HEAD
    END WHILE;
=======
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
    ec.is_graded_exam = 'y'  and ec.examination_schedule_id is null and ec.examination_schedule_details_id is null
    and ec.integrated_course_id = var_active_course_id



union

SELECT
    c.id AS id,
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

JOIN adm_tran_examination_schedule as es ON es.examination_schedule_id = esd.examination_schedule_id    

JOIN courses as c on c.mst_courses_id = esd.mst_courses_id AND es.term_id = c.term_id

JOIN adm_mst_examination_name AS en
ON
    en.examination_name_id = ec.examination_name_id
WHERE
    ec.is_graded_exam = 'y' 
    AND c.id = var_active_course_id;


  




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


temp_exam_list.examination_id,
temp_exam_list.total_marks

from temp_mc_info
left JOIN temp_exam_list on temp_exam_list.exam_type = temp_mc_info.nevigate_type
ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');





drop table if exists temp_basic_cal_data;
CREATE TEMPORARY TABLE temp_basic_cal_data
select cs.user_id,if(temp_header_info.nevigate_type = 'c',temp_header_info.weightage,temp_header_info.total_marks) as igd_total_marks,

case temp_header_info.nevigate_type 
when 'gre' then acsg.name
when 'tot' then acsg.actual_get_score
when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
else
igd.get_score

end as igd_get_score,
temp_header_info.* from temp_header_info

JOIN courses as c ON c.id = temp_header_info.course_id


JOIN adm_tran_course_student as cs on cs.course_id=var_active_course_id and 1=1
JOIN users as u on u.id = cs.user_id
left JOIN adm_tran_ind_grade_book as igd on CASE temp_header_info.nevigate_type
when 'c'  then temp_header_info.tran_gc_marking_scheme_id = igd.tran_gc_marking_scheme_id
else igd.examination_id = temp_header_info.examination_id
end
and igd.course_id = temp_header_info.course_id and igd.student_id = cs.user_id 

left JOIN adm_tran_active_course_student_grade as acsg on 
acsg.gc_marking_scheme_header_id = temp_header_info.gc_marking_scheme_header_id


-- and acsg.course_id=temp_header_info.course_id
and acsg.mst_course_id = c.mst_courses_id AND acsg.is_active = 'y'



and acsg.student_id=cs.user_id and (temp_header_info.nevigate_type = 'gre' or temp_header_info.nevigate_type = 'tot') 

ORDER BY cs.user_id,FIELD(temp_header_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre')
;








delete acsg.* from

courses as c

join(    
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
) as t2 on t2.course_id = c.id


JOIN adm_tran_active_course_student_grade as acsg


on c.mst_courses_id = acsg.mst_course_id 
and t2.user_id = acsg.student_id 
and acsg.is_active = 'y' and c.id = var_active_course_id;

-- select * from temp_basic_cal_data;


INSERT INTO `adm_tran_active_course_student_grade`(
    `gc_marking_scheme_header_id`,
    `mst_course_id`,
    `student_id`,
    `actual_get_score`,
    `name`,
    `client_id`,
    `created_by`
)
select t1.gc_marking_scheme_header_id
,t1.mst_courses_id
,t1.user_id
,t1.actual_get_score
,fmd.name,fmd.client_id,fmd.client_id as created_by  




from( 
select gc_marking_scheme_header_id
,mst_courses_id
,course_id
,user_id
,sum(coalesce(mc_actual_get_score,0)) as actual_get_score
from(
select temp_basic_cal_data.user_id
,sum(temp_basic_cal_data.igd_total_marks) as total_marks
,sum(temp_basic_cal_data.igd_get_score) as get_score
,temp_basic_cal_data.tran_gc_marking_scheme_id
,temp_basic_cal_data.gc_marking_scheme_header_id
,c.mst_courses_id
,temp_basic_cal_data.course_id

,temp_basic_cal_data.weightage
, sum(temp_basic_cal_data.igd_get_score)/sum(temp_basic_cal_data.igd_total_marks)*temp_basic_cal_data.weightage as mc_actual_get_score
from temp_basic_cal_data 
JOIN courses as c on c.id = temp_basic_cal_data.course_id
GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
) as t1 

 

JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
and t1.actual_get_score between fmd.marks_from and fmd.marks_to;

>>>>>>> e9f07e6d9e376ec26ce0575ca4bb94a032a42c70


END