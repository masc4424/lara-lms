BEGIN

SELECT
    cs.course_structure_id,
    cs.course_template_id,
    cs.course_id,
    cs.parent_course_structure_id,
    cs.title
FROM
    `adm_tran_course_structure` AS cs
LEFT JOIN adm_tran_course_structure AS cs_to
ON
    cs.course_template_id = cs_to.course_template_id AND cs.title = cs_to.title AND cs_to.course_id = var_to_course_id
WHERE
    cs.course_id = var_from_course_id AND cs_to.course_structure_id IS NULL;



END