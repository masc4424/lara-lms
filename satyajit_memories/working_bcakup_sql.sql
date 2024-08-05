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

    c.*
FROM
    (
        SELECT
    c.*,sn_t.shedule_nature_id
FROM
    `courses` as c
    JOIN adm_mst_shedule_nature as sn_t on 1=1 
   
WHERE
   case 
    WHEN c.have_theory_marks = 'y' THEN sn_t.shedule_nature_id=1
                    end 
                    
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