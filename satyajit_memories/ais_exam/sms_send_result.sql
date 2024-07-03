
1. Exam result
==================

SELECT u.full_name,u.email,s.name as group_name,t1.*  FROM
(
SELECT
    rd.`assign_exam_student_id`,
    ec.configuration_name as exam_name,
    ecd.group_name as exam_subject,
    
    
     IF(
        ecd.question_marks,
        ecd.question_marks * ecd.max_attempt_question,
        SUM(COALESCE(eq.weightage))
    ) AS full_mask,
    
    SUM(COALESCE(rd.weightage)) - SUM(COALESCE(rd.negative_marks)) AS score,
    
    SUM(COALESCE(rd.weightage)) AS get_marks_gross,
    SUM(COALESCE(rd.negative_marks)) AS negative_marks,
    
   
    SUM(IF(rd.answer_status = 'c', 1, 0)) AS get_correct,
    ecd.max_attempt_question - SUM(
        IF(rd.answer_status IN('c', 'p', 'i'),
        1,
        0)
    ) AS not_attempted,
    ecd.max_attempt_question AS total_question,
    SUM(IF(rd.answer_status = 'i', 1, 0)) AS get_incorrect

    
FROM
    `adm_tran_result_details` AS rd
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
JOIN adm_mst_examination_configuration ec ON
    ec.examination_configuration_id = ecd.examination_configuration_id
JOIN adm_tran_examination_question AS eq
ON
    eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
JOIN adm_tran_student_examination AS se
ON
    se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
WHERE
    rd.examination_id = 233 
    GROUP BY rd.examination_configuration_details_id,rd.assign_exam_student_id ORDER by  rd.`assign_exam_student_id`) as t1
    JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = t1.assign_exam_student_id
    JOIN users as u on u.id = aes.student_id
    JOIN adm_tran_program_student as ps on ps.user_id = u.id
    JOIN adm_mst_section as s on s.section_id = ps.section_id;