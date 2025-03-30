SET GLOBAL group_concat_max_len = 1000000;
INSERT INTO `adm_tran_result_details`(
            `assign_exam_student_id`,
            `examination_id`,
            `exam_configuration_id`,
            `examination_configuration_details_id`,
            `student_id`,
            `question_id`,
            `question_type_id`,
            `created_by`,
            `answer_status`,
            `weightage`,
            `negative_marks`
    )
    SELECT
        pre_result.*
    FROM
        (
    SELECT
        ae.assign_exam_student_id,
        e.examination_id,
        e.exam_configuration_id,
        se.examination_configuration_details_id,
        se.student_id,
        q.question_id,
        q.question_type_id,
        q.created_by,    
        CASE WHEN CONVERT(
            CAST(ans1 AS BINARY) USING utf8mb4
        ) IS NOT NULL THEN CASE WHEN(
            q.question_type_id IN(5, 7) AND FIND_IN_SET(
                CONVERT(
                    CAST(ans1 AS BINARY) USING utf8mb4
                ),
                CONVERT(
                    CAST(correct_option_value AS BINARY) USING utf8mb4
                )
            )
        ) THEN 'c' WHEN(
            q.question_type_id = 2 AND(

                CONVERT(
                CAST(ans1 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR 
                CONVERT(
                CAST(ans2 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans3 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans4 AS BINARY) USING utf8mb4
                ) IS NOT NULL
                OR
                CONVERT(
                CAST(ans5 AS BINARY) USING utf8mb4
                ) IS NOT NULL

             
            )
        ) THEN 'p' 
         WHEN(
            q.question_type_id = 1 AND FIND_IN_SET(
                CONVERT(
                    CAST(ans1 AS BINARY) USING utf8mb4
                ),
                CONVERT(
                    CAST(correct_ans_id AS BINARY) USING utf8mb4
                )
            )
        ) THEN 'c' WHEN(
            q.question_type_id = 3 AND mtch_ans.is_correct = 1
        ) THEN 'c' WHEN(
            q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
        ) THEN 'c' ELSE 'i'
END ELSE NULL
END AS answer_status,
CASE WHEN(
    q.question_type_id IN(5, 7) AND FIND_IN_SET(
        CONVERT(
            CAST(ans1 AS BINARY) USING utf8mb4
        ),
        CONVERT(
            CAST(correct_option_value AS BINARY) USING utf8mb4
        )
    )
) THEN qpq.weightage WHEN(
    q.question_type_id = 2 AND(
        FIND_IN_SET(
            CONVERT(
                CAST(ans1 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(correct_ans_id AS BINARY) USING utf8mb4
            )
        ) OR FIND_IN_SET(
            CONVERT(
                CAST(ans2 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(correct_ans_id AS BINARY) USING utf8mb4
            )
        )
    )
) THEN IF(
    FIND_IN_SET(
        CONVERT(
            CAST(ans1 AS BINARY) USING utf8mb4
        ),
        CONVERT(
            CAST(correct_ans_id AS BINARY) USING utf8mb4
        )
    ) AND FIND_IN_SET(
        CONVERT(
            CAST(ans2 AS BINARY) USING utf8mb4
        ),
        CONVERT(
            CAST(correct_ans_id AS BINARY) USING utf8mb4
        )
    ),
    qpq.weightage,
    IF(
        ecd.partial_marks IS NOT NULL,
        (
            qpq.weightage *(ecd.partial_marks / 100)
        ),
        qpq.weightage
    )
) WHEN(
    q.question_type_id = 1 AND FIND_IN_SET(
        CONVERT(
            CAST(ans1 AS BINARY) USING utf8mb4
        ),
        CONVERT(
            CAST(correct_ans_id AS BINARY) USING utf8mb4
        )
    )
) THEN qpq.weightage WHEN(
    q.question_type_id = 3 AND mtch_ans.is_correct = 1
) THEN qpq.weightage WHEN(
    q.question_type_id = 6 AND aetsm.question_id IS NOT NULL
) THEN aetsm.marks ELSE 0
END AS weightage,
CASE WHEN(
    q.question_type_id IN(5, 7) AND NOT FIND_IN_SET(
        CONVERT(
            CAST(ans1 AS BINARY) USING utf8mb4
        ),
        CONVERT(
            CAST(correct_option_value AS BINARY) USING utf8mb4
        )
    )
) THEN IF(
    ecd.negative_marks IS NOT NULL,
    qpq.weightage *(ecd.negative_marks / 100),
    0
) WHEN(
    q.question_type_id = 2 AND(
        NOT FIND_IN_SET(
            CONVERT(
                CAST(ans1 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(correct_ans_id AS BINARY) USING utf8mb4
            )
        ) AND NOT FIND_IN_SET(
            CONVERT(
                CAST(ans2 AS BINARY) USING utf8mb4
            ),
            CONVERT(
                CAST(correct_ans_id AS BINARY) USING utf8mb4
            )
        )
    )
) THEN IF(
    ecd.negative_marks IS NOT NULL,
    qpq.weightage *(ecd.negative_marks / 100),
    0
) WHEN(
    q.question_type_id = 1 AND NOT FIND_IN_SET(
        CONVERT(
            CAST(ans1 AS BINARY) USING utf8mb4
        ),
        CONVERT(
            CAST(correct_ans_id AS BINARY) USING utf8mb4
        )
    )
) THEN IF(
    ecd.negative_marks IS NOT NULL,
    qpq.weightage *(ecd.negative_marks / 100),
    0
) WHEN(
    q.question_type_id = 3 AND mtch_ans.is_correct = 0
) THEN IF(
    ecd.negative_marks IS NOT NULL,
    qpq.weightage *(ecd.negative_marks / 100),
    0
) WHEN(q.question_type_id = 6) THEN 0 ELSE 0
END AS negative_marks
FROM
    `adm_tran_student_examination` AS se
JOIN adm_tran_question AS q
ON
    q.question_id = se.question_id
LEFT JOIN(
    SELECT
        question_id,
        GROUP_CONCAT(question_option_id) AS correct_ans_id,
        GROUP_CONCAT(option_value) AS correct_option_value
    FROM
        `adm_tran_question_option`
    WHERE
        is_correct = 'on'
    GROUP BY
        question_id
) AS qo
ON
    se.question_id = qo.question_id
JOIN adm_tran_assign_exam_student AS ae
ON
    ae.assign_exam_student_id = se.assign_exam_student_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = ae.examination_id
JOIN adm_tran_examination_question AS qpq
ON
    qpq.examination_id = e.examination_id AND qpq.question_id = se.question_id
LEFT JOIN(
    SELECT
        `question_id`,
        `student_id`,
        `assign_exam_student_id`,
        IF(
            MAX(
                IF(
                    left_ans_option_id != right_ans_option_id,
                    1,
                    0
                )
            ) = 1,
            0,
            1
        ) AS is_correct
    FROM
        `adm_tran_student_examination_matching_option`
    GROUP BY
        `question_id`,
        `student_id`,
        `assign_exam_student_id`
) AS mtch_ans
ON
    mtch_ans.`question_id` = se.question_id AND se.student_id = mtch_ans.student_id AND mtch_ans.assign_exam_student_id = se.assign_exam_student_id
LEFT JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = se.examination_configuration_details_id
LEFT JOIN adm_tran_assign_exam_teacher_student AS aets
ON
    aets.assign_exam_student_id = se.assign_exam_student_id
LEFT JOIN adm_tran_assign_exam_teacher_student_marks AS aetsm
ON
    aetsm.assign_exam_teacher_student_id = aets.assign_exam_teacher_student_id AND aetsm.question_id = se.question_id
WHERE
    ae.examination_id = 495
) AS pre_result
LEFT JOIN adm_tran_result_details AS rd
ON
    rd.examination_id = pre_result.examination_id AND rd.exam_configuration_id = pre_result.exam_configuration_id AND rd.examination_configuration_details_id = pre_result.examination_configuration_details_id AND rd.student_id = pre_result.student_id AND rd.question_id = pre_result.question_id
WHERE
    rd.result_details_id IS NULL;