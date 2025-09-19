BEGIN
<<<<<<< HEAD
INSERT INTO `adm_mst_ind_student_custom_marking_scheme_val`(
    `tran_gc_marking_scheme_id`,
    `student_id`,
    `course_id`,
    `get_score`,
    `client_id`,
    `created_by`
)
SELECT
        t1.tran_gc_marking_scheme_id,
        t1.`student_id`,
        t1.`id`,
        t1.points as get_score,
        t1.`client_id`,
        t1.`created_by`
FROM
    (
    SELECT
        ms.tran_gc_marking_scheme_id,
        imscmi.`student_id`,
        c.`id`,
        SUM(mscmsm.points) AS points,
        ms.`client_id`,
        ms.client_id AS `created_by`
    FROM
        `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` AS imscmi
    JOIN adm_tran_gc_marking_scheme_custom_marks_score_mapping AS mscmsm
    ON
        mscmsm.rubric_id = imscmi.rubric_id AND mscmsm.gc_marking_scheme_custom_marks_indicators_id = imscmi.gc_marking_scheme_custom_marks_indicators_id
    JOIN adm_tran_gc_marking_scheme_custom_marks_indicators AS mscmi
    ON
        mscmsm.gc_marking_scheme_custom_marks_indicators_id = mscmi.gc_marking_scheme_custom_marks_indicators_id
    JOIN adm_tran_rubric AS r
    ON
        r.rubric_id = mscmsm.rubric_id
    JOIN adm_tran_gc_marking_scheme_ind_total_custom_marks AS msitcm
    ON
        msitcm.gc_marking_scheme_ind_total_custom_marks_id = r.gc_marking_scheme_ind_total_custom_marks_id AND msitcm.gc_marking_scheme_ind_total_custom_marks_id = mscmi.gc_marking_scheme_ind_total_custom_marks_id
    JOIN adm_tran_gc_marking_scheme AS ms
    ON
        ms.tran_gc_marking_scheme_id = msitcm.tran_gc_marking_scheme_id AND ms.tran_gc_marking_scheme_id = var_marking_scheme_id
    JOIN adm_mst_gc_marking_scheme_header AS msh
    ON
        msh.gc_marking_scheme_header_id = ms.gc_marking_scheme_header_id
    JOIN adm_gc_marking_scheme_mst_course AS msc
    ON
        msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id  AND msh.gc_marking_scheme_header_id = var_gc_header_id

    JOIN courses as c on c.mst_courses_id = msc.mst_courses_id    
        AND msc.course_id = var_course_id

    GROUP BY
        ms.tran_gc_marking_scheme_id,
        imscmi.student_id
) AS t1
LEFT JOIN adm_mst_ind_student_custom_marking_scheme_val AS scmsv
ON
    scmsv.tran_gc_marking_scheme_id = t1.tran_gc_marking_scheme_id AND scmsv.student_id = t1.student_id
WHERE
    scmsv.ind_student_custom_marking_scheme_val_id IS NULL;

END
=======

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
>>>>>>> 9cfbc9cd13d1217f893692697374840a08a34064
