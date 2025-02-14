SELECT
    t1.*,
    t2.*
FROM
    (
    SELECT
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
    t1.examination_schedule_details_id = t2.examination_schedule_details_id AND t1.registration_no = t2.registration_no