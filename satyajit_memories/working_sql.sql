BEGIN

INSERT INTO `adm_tran_examination_schedule_details`(
 
    `examination_schedule_id`,
 
    `mst_courses_id`,
 
    `shedule_nature_id`,
 
    `is_modified_schedule_details`,
 
    `examination_schedule_details_dec`,
 
    `client_id`,
 
    `is_active`,
 
    `created_by`
 
)

SELECT
 
    es.examination_schedule_id AS `examination_schedule_id`,
 
    t1.mst_courses_id AS `mst_courses_id`,
 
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
    ,sn_t.shedule_nature_id
    ,es.examination_schedule_id
 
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
 
    and if(t2.program_id is not null,t2.program_id = upcs.program_id,1=1)

    LEFT JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
 
    and t1.mst_courses_id = esd.mst_courses_id and t1.shedule_nature_id = esd.shedule_nature_id
 
WHERE es.examination_schedule_id = var_examination_schedule_id
 
and esd.examination_schedule_details_id is null  GROUP by t1.id;





/*exam paper for non acadimic course*/




INSERT INTO `adm_tran_examination_schedule_details`(
 
    `examination_schedule_id`,
 
    `mst_courses_id`,
 
    `shedule_nature_id`,
 
    `is_modified_schedule_details`,
 
    `examination_schedule_details_dec`,
 
    `client_id`,
 
    `is_active`,
 
    `created_by`
 
)

SELECT
 
    es.examination_schedule_id AS `examination_schedule_id`,
 
    t1.mst_courses_id AS `mst_courses_id`,
 
    t1.shedule_nature_id,
 
    'n' AS `is_modified_schedule_details`,
 
    null AS `examination_schedule_details_dec`,
 
    t1.client_id AS `client_id`,
 
    'y' AS `is_active`,
 
    t1.client_id  AS created_by
 
FROM
 
(
SELECT
    c.*,
    sn_t.shedule_nature_id,
    es.examination_schedule_id
FROM
	adm_tran_examination_schedule as es
    JOIN adm_trn_term as t on t.term_id = es.term_id
    JOIN adm_mst_program as p on p.semester_type_id = t.semester_type_id
    JOIN adm_mst_university_program_course_semester as upcs on upcs.program_id = p.program_id
    JOIN adm_mst_university_program_course as upc on upc.university_program_course_id = upcs.university_program_course_id
    JOIN adm_mst_courses as c on c.mst_courses_id = upc.mst_courses_id and c.non_academic_exam_paper ='y'

JOIN adm_mst_shedule_nature AS sn_t
ON
    1 = 1
 
WHERE
 
    sn_t.shedule_nature_id=1
 
   ) as t1
 
    JOIN
 
    (
 
    SELECT
 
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
 
    and if(t2.program_id is not null,t2.program_id = upcs.program_id,1=1)

    LEFT JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
 
    and t1.mst_courses_id = esd.mst_courses_id and t1.shedule_nature_id = esd.shedule_nature_id
 
WHERE es.examination_schedule_id = var_examination_schedule_id
 
and esd.examination_schedule_details_id is null  GROUP by t1.mst_courses_id;


end