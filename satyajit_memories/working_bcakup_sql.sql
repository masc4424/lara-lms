/*adm_mst_examination_configuration*/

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

    35 as `examination_name_id`,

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
 
    
 WHERE es.examination_schedule_id = 2 
  and ec_null.examination_configuration_id is null
 ORDER BY esd.examination_schedule_details_id ASC;



 /*adm_mst_examination_configuration_details*/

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
    es.examination_schedule_id = 2 and ecd_.examination_configuration_id is null
ORDER BY
    esd.examination_schedule_details_id ASC;