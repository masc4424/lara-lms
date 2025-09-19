BEGIN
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