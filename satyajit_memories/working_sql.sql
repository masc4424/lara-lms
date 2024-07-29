SELECT
    `courses`.*,
    `adm_trn_term`.`term_name`,
    `p`.`name` AS `semester_name`,
    `up`.`name` AS `program_name`,
    GROUP_CONCAT(
        DISTINCT CONCAT(
            u.id,
            '-',
            u.full_name,
            '-',
            IF(u.user_img, u.user_img, 'df.png')
        )
    ) AS instructors,
    `t1`.`total_content` AS `total_content`,
    `t1`.`total_marks` AS `total_percentage`,
    IF(
        t1.get_performance_percentage,
        t1.get_performance_percentage / 100,
        0
    ) AS contain_read_count,
    `t1`.`get_performance_percentage` AS `total_red_performance`,
    `t1`.`overal_percentage` AS `total_red_performance_percentage`
FROM
    `adm_tran_course_student` AS `course_students`
INNER JOIN `users` ON `course_students`.`user_id` = `users`.`id`
INNER JOIN `courses` ON `course_students`.`course_id` = `courses`.`id`
INNER JOIN `adm_trn_term` ON `adm_trn_term`.`term_id` = `courses`.`term_id`
INNER JOIN `adm_mst_university_program_course` AS `upc`
ON
    `upc`.`mst_courses_id` = `courses`.`mst_courses_id`
INNER JOIN `adm_mst_university_program` AS `up`
ON
    `up`.`university_program_id` = `upc`.`university_program_id`
INNER JOIN `adm_tran_program_student` AS `ps`
ON
    `ps`.`user_id` = `course_students`.`user_id` AND `up`.`university_program_id` = `ps`.`university_program_id` AND `courses`.`term_id` = `ps`.`term_id` AND `ps`.`user_id` = 25
LEFT JOIN `adm_mst_program` AS `p`
ON
    `p`.`program_id` = `courses`.`program_id`
LEFT JOIN `adm_trn_course_user` AS `cu`
ON
    `cu`.`course_id` = `courses`.`id` AND `course_students`.`section_id` = `cu`.`section_id`
LEFT JOIN `users` AS `u`
ON
    `cu`.`user_id` = `u`.`id`
LEFT JOIN(
    SELECT t1.*,
        total_content * 100 AS total_marks,
        t2.student_id,
        t2.get_performance_percentage,
        get_performance_percentage * 100 /(total_content * 100) AS overal_percentage
    FROM
        (
        SELECT
            cs.course_id,
            COALESCE(cs.section_id, 0) AS section_id,
            COUNT(
                scs.course_structure_content_session_id
            ) AS total_content
        FROM
            adm_tran_course_structure_content_session AS scs
        JOIN adm_tran_course_content AS cc
        ON
            cc.course_content_id = scs.course_content_id
        JOIN adm_tran_course_structure AS cs
        ON
            cs.course_structure_id = scs.course_structure_id
        WHERE
            scs.is_active = 'y' AND cc.media_type_id NOT IN(6, 7, 8)
        GROUP BY
            cs.course_id,
            cs.section_id
    ) AS t1
JOIN(
    SELECT csp.course_id,
        COALESCE(csp.section_id, 0) AS section_id,
        csp.student_id,
        SUM(csp.performance_percentage) AS get_performance_percentage
    FROM
        adm_tran_course_student_performance AS csp
    JOIN adm_tran_course_structure_content_session AS csc
    ON
        csp.course_structure_content_session_id = csc.course_structure_content_session_id AND csc.is_active = 'y'
    JOIN adm_tran_course_content AS cc
    ON
        cc.course_content_id = csc.course_content_id AND cc.media_type_id NOT IN(6, 7, 8)
    WHERE
        csp.student_id = 25
    GROUP BY
        csp.course_id,
        csp.section_id
) AS t2
ON
    t2.course_id = t1.course_id AND(
        t2.section_id = t1.section_id OR t2.section_id = 0
    )
) AS t1
ON
    `t1`.`student_id` = `course_students`.`user_id` AND `t1`.`course_id` = `course_students`.`course_id`
INNER JOIN(
    SELECT cs.course_id
    FROM
        adm_tran_course_student AS cs
    JOIN adm_tran_course_structure AS stru
    ON
        cs.course_id = stru.course_id
    JOIN adm_tran_course_structure_content_session AS scs
    ON
        scs.course_structure_id = stru.course_structure_id AND scs.is_active = 'y'
    WHERE
        cs.user_id = 25
    GROUP BY
        cs.course_id
) AS t2
ON
    `t2`.`course_id` = `courses`.`id`
WHERE
    `courses`.`is_active` = 'y' AND `course_students`.`user_id` = 25 AND `courses`.`client_id` = 2
GROUP BY
    `course_students`.`course_id`
ORDER BY
    `adm_trn_term`.`is_active`
DESC
    ,
    `p`.`program_id`
DESC
    ,
    `up`.`name` ASC;