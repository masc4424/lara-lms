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
SELECT client_id into @var_client_id  FROM `adm_tran_examination_schedule` WHERE examination_schedule_id =var_schedule_id;
  
  drop table if exists temp_foil_raw_data ;

    create temporary table if not exists temp_foil_raw_data 

    as
SELECT t3.examination_schedule_id,t3.examination_schedule_details_id,t3.exam_schedule_venue_id,t3.registration_no,t3.sequence_number as gen_tem_foil_no,pre_foil.pre_foil_number,pre_foil_.pre_foil_no
FROM
(
SELECT t2.* 
, IF(@st = t2.exam_schedule_venue_id,IF(@foil < var_number_of_student ,@sl,@sl := @sl +1),@sl:=1) AS sequence_number

, IF(@st = t2.exam_schedule_venue_id,IF(@foil < var_number_of_student ,@foil := @foil +1,@foil :=1),@foil :=1) AS sequence_number_

,@st := t2.exam_schedule_venue_id
FROM
(
SELECT
    es.examination_schedule_id
    ,esd.examination_schedule_details_id
    ,esv.exam_schedule_venue_id

    ,vs.registration_no
    ,t1.foil_no
FROM
    `adm_tran_examination_schedule` as es
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
    JOIN adm_tran_exam_schedule_venue as esv on esv.examination_schedule_details_id = esd.examination_schedule_details_id
    JOIN adm_mst_venue_selection as vs on vs.examination_schedule_details_id = esv.examination_schedule_details_id and vs.venue_id = esv.venue_id
    LEFT JOIN  
    (
        select esf.exam_schedule_foil_id,esf.examination_schedule_details_id
        ,esf.venue_id,esf.foil_no,frqp.registration_no
        from adm_tran_exam_schedule_foil as esf
        JOIN adm_tran_foil_registration_question_papper as frqp on frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
        ) as t1 on t1.examination_schedule_details_id =vs.examination_schedule_details_id 
         and t1.venue_id = esv.venue_id and t1.registration_no =vs.registration_no 
        
WHERE
    es.examination_schedule_id =var_schedule_id and t1.exam_schedule_foil_id is null
    ) as t2
    JOIN(
                SELECT
                        @sl := 0,
                        @st := 0,
                        @foil := 0
                ) AS v
    order by   t2.exam_schedule_venue_id
    ) as t3
    LEFT JOIN(
        
        SELECT
<<<<<<< HEAD
    c.*,sn_t.shedule_nature_id
FROM
    `courses` as c
    JOIN adm_mst_shedule_nature as sn_t on 1=1 
   
WHERE
<<<<<<< HEAD
    sn_t.shedule_nature_id=1
                   
=======
<<<<<<< HEAD
    msc.course_id = var_active_course_id;    

 
  


=======
    esv.exam_schedule_venue_id
    ,max(esf.`foil_number`) as pre_foil_number
>>>>>>> av_prost_release_20250129
    
FROM
    `adm_tran_exam_schedule_foil` AS esf
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = esf.examination_schedule_details_id
    JOIN adm_tran_examination_schedule as es on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_tran_exam_schedule_venue as esv on esv.examination_schedule_details_id = esf.examination_schedule_details_id and esv.venue_id = esf.venue_id
    where es.client_id = @var_client_id
        
        ) as pre_foil on pre_foil.exam_schedule_venue_id = t3.exam_schedule_venue_id
    
    
    LEFT JOIN(
         SELECT
    esv.exam_schedule_venue_id
    ,max(esf.foil_no) as pre_foil_no
    
FROM
    `adm_tran_exam_schedule_foil` AS esf
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = esf.examination_schedule_details_id
    JOIN adm_tran_examination_schedule as es on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_tran_exam_schedule_venue as esv on esv.examination_schedule_details_id = esf.examination_schedule_details_id and esv.venue_id = esf.venue_id
    where es.examination_schedule_id = var_schedule_id
    GROUP by esv.exam_schedule_venue_id
        ) AS pre_foil_ on pre_foil_.exam_schedule_venue_id = t3.exam_schedule_venue_id;




















drop table if exists temp_foil_final_data ;

create temporary table if not exists temp_foil_final_data 

as

select

t1.examination_schedule_id,t1.examination_schedule_details_id,t1.exam_schedule_venue_id,t1.registration_no,t1.gen_tem_foil_no,t1.final_foil_number,t1.final_foil_no

from
(   
        
select
t1.*
,(t1.pre_foilnumber+@fn_sl) as final_foil_number
,@fn_sl:=@fn_sl+1
,(t1.gen_tem_foil_no+pre_foil_no) as final_foil_no
from
(   
SELECT examination_schedule_id,examination_schedule_details_id,exam_schedule_venue_id,registration_no,gen_tem_foil_no,coalesce(tus.pre_foil_number,0) as pre_foilnumber,coalesce(tus.pre_foil_no,0) as pre_foil_no from temp_foil_raw_data as tus group by tus.exam_schedule_venue_id,tus.gen_tem_foil_no) as t1 
JOIN(
SELECT
    @fn_sl := 1
        
) AS v) as t1;






INSERT INTO `adm_tran_exam_schedule_foil`(`examination_schedule_details_id`, `venue_id`, `foil_number`, `foil_no`, `foil_code`, `created_by`)

select ffd.`examination_schedule_details_id` 
,esv.`venue_id`
,ffd.`final_foil_number`
,ffd.`final_foil_no`
,'xxx' as `foil_code`
,@var_client_id as `created_by` 
from temp_foil_final_data as ffd 
join adm_tran_exam_schedule_venue as esv on esv.exam_schedule_venue_id = ffd.exam_schedule_venue_id;






INSERT INTO `adm_tran_foil_registration_question_papper`(`exam_schedule_foil_id`, `registration_no`, `created_by`) 

select esf.exam_schedule_foil_id,tfrd.registration_no ,@var_client_id as created_by from adm_tran_exam_schedule_foil as esf
join temp_foil_final_data as ffd on ffd.final_foil_number = esf.foil_number
join  temp_foil_raw_data as tfrd on tfrd.gen_tem_foil_no = ffd.gen_tem_foil_no and tfrd.exam_schedule_venue_id=ffd.exam_schedule_venue_id;


<<<<<<< HEAD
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


END
=======
   case 
    WHEN c.have_theory_marks = 'y' THEN sn_t.shedule_nature_id=1
                    end 
>>>>>>> av_prost_release_20250129
                    
    ) AS c
    JOIN adm_mst_program as p on c.program_id = p.program_id 
   ) as t1
    JOIN adm_tran_examination_schedule as es on es.term_id = t1.term_id 
   and case WHEN es.program_id is not null then es.program_id= t1.program_id  else 1=1 end
    JOIN adm_mst_university_program_course  as upc on upc.mst_courses_id = t1.mst_courses_id AND case
    WHEN es.university_program_id is not null then upc.university_program_id = es.university_program_id  else 1=1
    end
   AND
    CASE 
     WHEN es.award_id is not null THEN t1.award_id = es.award_id
     else 1=1
     
     end
    LEFT JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id 
    and t1.id = esd.courses_id and t1.shedule_nature_id = esd.shedule_nature_id
WHERE es.examination_schedule_id = var_examination_schedule_id
and esd.examination_schedule_details_id is null  GROUP by t1.id;


end
=======
END
>>>>>>> av_prost_release_20250129
