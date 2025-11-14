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





INSERT INTO `adm_mst_examination_configuration`(
    `map_template_id`,
    
    `examination_name_id`,
    
    `examination_schedule_id`,
    
    `examination_schedule_details_id`,
    
    `course_survey_id`,
    
    `rapa_schedule_id`,
    
    `rapa_schedule_details_id`,
    
    `break_between_pls_gd`,
    
    `exam_method`,
    
    `is_graded_exam`,
    
    `is_live_streaming_required`,
    
    `is_photo_verification_required`,
    
    `question_type`,
    
    `answer_sheet`,
    
    `integrated_course_id`,
    
    `attachment_allow_for_subjective_exam`,
    
    `proctoring_type`,
    
    `no_student_per_invigilator`,
    
    `no_student_in_gd`,
    
    `exam_template_type`,
    
    `exam_paper_format`,
    
    `configuration_name`,
    
    `schedule_type`,
    
    `description`,
    
    `question_navigation`,
    
    `is_course_specific_question`,
    
    `shuffle_question`,
    
    `shuffle_question_option`,
    
    `exam_review_by_student`,
    
    `total_marks`,
    
    `pass_marks`,
    
    `have_grace_time`,
    
    `grace_time`,
    
    `is_fixed_end_time`,
    
    `duration`,
    
    `is_end_time_alert`,
    
    `endtimealert_duration`,
    
    `all_question_one_file_upload`,
    
    `individual_question_file_upload`,
    
    `client_id`,
    
    `erp_id`,
    
    `is_default`,
    
    `is_active`,
    
    `is_testgurad`,
    
    `is_pop_quiz`,
    
    `publish_date`,
    
    `end_date`,
    
    `submission_type`,
    
    `is_nat_exam_format`,
    
    `nat_number_of_q_p_set`,
    
    `number_of_set`,
    
    `number_of_suffle_set`,
    
    `number_of_selective_exam_paper`,
    
    `created_by`
)

SELECT
    
    ec.`map_template_id`,

    es.examination_name_id as `examination_name_id`,

    es.`examination_schedule_id`,

    esd.`examination_schedule_details_id`,

    ec.`course_survey_id`,

    ec.`rapa_schedule_id`,

    ec.`rapa_schedule_details_id`,

    ec.`break_between_pls_gd`,

    ec.`exam_method`,

    ec.`is_graded_exam`,

    ec.`is_live_streaming_required`,

    ec.`is_photo_verification_required`,

    ec.`question_type`,

    ec.`answer_sheet`,

    ec.`integrated_course_id`,

    ec.`attachment_allow_for_subjective_exam`,

    ec.`proctoring_type`,

    ec.`no_student_per_invigilator`,

    ec.`no_student_in_gd`,

    ec.`exam_template_type`,

    ec.`exam_paper_format`,

    mc.course_code as `configuration_name`,

    ec.`schedule_type`,

    ec.`description`,

    ec.`question_navigation`,

    ec.`is_course_specific_question`,

    ec.`shuffle_question`,

    ec.`shuffle_question_option`,

    ec.`exam_review_by_student`,

    ec.`total_marks`,

    ec.`pass_marks`,

    ec.`have_grace_time`,

    ec.`grace_time`,

    ec.`is_fixed_end_time`,

    ec.`duration`,

    ec.`is_end_time_alert`,

    ec.`endtimealert_duration`,

    ec.`all_question_one_file_upload`,

    ec.`individual_question_file_upload`,

    ec.`client_id`,

    ec.`erp_id`,

    ec.`is_default`,

    ec.`is_active`,

    ec.`is_testgurad`,

    ec.`is_pop_quiz`,

    ec.`publish_date`,

    ec.`end_date`,

    ec.`submission_type`,

    ec.`is_nat_exam_format`,

    ec.`nat_number_of_q_p_set`,

    ec.`number_of_set`,

    ec.`number_of_suffle_set`,

    ec.`number_of_selective_exam_paper`,

    ec.`created_by`

FROM
    `adm_tran_examination_schedule` as es
    JOIN adm_mst_examination_configuration as ec 
    on ec.examination_configuration_id = es.examination_configuration_id 
    and ec.exam_paper_format='ff' AND ec.is_template ='y'

    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
    JOIN adm_mst_courses as mc on mc.mst_courses_id = esd.mst_courses_id
  LEFT JOIN adm_mst_examination_configuration as ec_null on ec_null.examination_schedule_id=esd.examination_schedule_id and ec_null.examination_schedule_details_id=esd.examination_schedule_details_id
 
    
 WHERE es.examination_schedule_id = var_examination_schedule_id 
  and ec_null.examination_configuration_id is null
 ORDER BY esd.examination_schedule_details_id ASC;



 

 INSERT INTO `adm_mst_examination_configuration_details`(
    `examination_configuration_id`,
    `group_name`,
    `course_id`,
    `pass_marks`,
    `question_marks`,
    `negative_marks`,
    `partial_marks`,
    `total_marks`,
    `max_attempt_question`,
    `total_number_question`,
    `duration_in_minutes`,
    `note`,
    `publish_date`,
    `end_date`,
    `no_of_attempt`,
    `submission_type`,
    `client_id`,
    `erp_id`,
    `status`,
    `created_by`
)
SELECT
    ec.examination_configuration_id,
    ecd.`group_name`,

ecd.`course_id`,

ecd.`pass_marks`,

ecd.`question_marks`,

ecd.`negative_marks`,

ecd.`partial_marks`,

ecd.`total_marks`,

ecd.`max_attempt_question`,

ecd.`total_number_question`,

ecd.`duration_in_minutes`,

ecd.`note`,

ecd.`publish_date`,

ecd.`end_date`,

ecd.`no_of_attempt`,

ecd.`submission_type`,

ecd.`client_id`,

ecd.`erp_id`,

ecd.`status`,

ecd.`created_by`
FROM
    `adm_tran_examination_schedule` AS es

JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_mst_examination_configuration AS ec
ON
   ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration as ec_ 
    on ec_.examination_configuration_id = es.examination_configuration_id 
    and ec_.exam_paper_format='ff' AND ec_.is_template ='y'
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec_.examination_configuration_id    
    
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = esd.mst_courses_id
LEFT JOIN adm_mst_examination_configuration_details as ecd_ on ecd_.examination_configuration_id=ec.examination_configuration_id   
WHERE
    es.examination_schedule_id = var_examination_schedule_id and ecd_.examination_configuration_id is null
ORDER BY
    ec.examination_configuration_id,esd.examination_schedule_details_id ASC,ecd.examination_configuration_details_id ASC;




INSERT INTO `adm_tran_examination`(
     `examination_name_id`,
    `exam_configuration_id`,
    `exam_method`,
    `name`,
    `set_name_id`,
    `duration`,
    `client_id`,
    `created_by`
)
SELECT
     35 as `examination_name_id`,
    ec.examination_configuration_id,
     'off' as `exam_method`,
     mc.name,
     1 as `set_name_id`,
     ec.duration,
     es.client_id,
     ec.created_by
FROM
    `adm_tran_examination_schedule` AS es
    
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_mst_examination_configuration AS ec
ON
   ec.examination_schedule_details_id = esd.examination_schedule_details_id
       
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = esd.mst_courses_id
LEFT JOIN adm_tran_examination as e on e.exam_configuration_id=ec.examination_configuration_id   
  
WHERE
    es.examination_schedule_id = var_examination_schedule_id and e.examination_id is null 
ORDER BY
    esd.examination_schedule_details_id ASC;





INSERT INTO `adm_off_line_question_sl`(
    `examination_id`,
    `examination_configuration_details_id`,
    `created_by`
)
SELECT
    e.examination_id,
    ecd.examination_configuration_details_id,
    e.created_by
FROM adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
    ON esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
    ON ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
    ON ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination as e on e.exam_configuration_id=ec.examination_configuration_id
LEFT JOIN adm_off_line_question_sl as olq_sl on olq_sl.examination_id=e.examination_id and olq_sl.examination_configuration_details_id=ecd.examination_configuration_details_id
WHERE es.examination_schedule_id = var_examination_schedule_id 
and olq_sl.off_line_question_sl_id is null
ORDER BY esd.examination_schedule_details_id ASC;



INSERT INTO `adm_off_line_question_lebel`(
    `off_line_question_sl_id`,
    `created_by`
)
SELECT
    olq_sl.off_line_question_sl_id,
    e.created_by
FROM
    adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN adm_off_line_question_sl AS olq_sl
ON
    olq_sl.examination_id = e.examination_id AND olq_sl.examination_configuration_details_id = ecd.examination_configuration_details_id
LEFT JOIN adm_off_line_question_lebel AS olql
ON
    olql.off_line_question_sl_id = olq_sl.off_line_question_sl_id
WHERE
    es.examination_schedule_id = var_examination_schedule_id AND olql.off_line_question_lebel_id IS NULL
ORDER BY
    esd.examination_schedule_details_id ASC;





INSERT INTO `adm_tran_examination_question`(
    `examination_configuration_details_id`,
    `examination_id`,
    `off_line_question_lebel_id`,
    `off_line_question_sl`,
    `question_id`,
    `weightage`,
    `client_id`,
    `created_by`
)
SELECT
    t1.`examination_configuration_details_id`,
    t1.`examination_id`,
    t1.`off_line_question_lebel_id`,
    t1.`off_line_question_sl`,
    t1.`question_id`,
    t1.`weightage`,
    t1.`client_id`,
    t1.`created_by`
FROM
    (
    SELECT
        ecd.examination_configuration_details_id,
        e.examination_id,
        olql.off_line_question_lebel_id,
    ROW_NUMBER() OVER(
        PARTITION BY e.examination_id
        ORDER BY 
        esd.examination_schedule_details_id ASC,
        ecd.examination_configuration_details_id ASC,
        olq_sl.off_line_question_sl_id ASC,
        olql.off_line_question_lebel_id ASC,
        ic.id ASC
    ) AS off_line_question_sl,
    1 AS question_id,
    ecd.question_marks AS weightage,
    e.client_id,
    e.created_by
FROM
    adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN adm_off_line_question_sl AS olq_sl
ON
    olq_sl.examination_id = e.examination_id AND olq_sl.examination_configuration_details_id = ecd.examination_configuration_details_id
JOIN adm_off_line_question_lebel AS olql
ON
    olql.off_line_question_sl_id = olq_sl.off_line_question_sl_id
JOIN adm_incr AS ic
ON
    ic.id <= ecd.total_number_question
WHERE
    es.examination_schedule_id = var_examination_schedule_id
ORDER BY
    esd.examination_schedule_details_id ASC) AS t1
    LEFT JOIN adm_tran_examination_question AS eq
    ON
        eq.examination_configuration_details_id = t1.examination_configuration_details_id AND eq.examination_id = t1.examination_id AND eq.off_line_question_lebel_id = t1.off_line_question_lebel_id AND eq.off_line_question_sl = t1.off_line_question_sl
    WHERE
        eq.examination_question_id IS NULL;
        

end