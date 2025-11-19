<<<<<<< HEAD
SELECT 
    ROW_NUMBER() OVER (PARTITION BY uc.course_id ORDER BY u.id) AS sl_no,
    u.id,
    u.email,
    u.fname,
    u.mname,
    u.lname,
    mhr.role_id,
    uc.course_id
FROM users AS u
JOIN model_has_roles AS mhr
    ON u.id = mhr.model_id 
   AND mhr.role_id = 69
JOIN adm_trn_user_course AS uc 
    ON uc.user_id = u.id  
   AND uc.status = 'y'
WHERE u.status = 1
ORDER BY uc.course_id, sl_no;
=======
SELECT
    t4.*,
    t5.issue_certificate,
    t6.total_routine_student,
    t6.num_prasent_student,
   if(t6.num_student, t6.num_prasent_student * 100/t6.num_student,0) as attendence_percentage
    
FROM
    (
    SELECT
        astr.academic_struct_id,
        cu.section_id,
        cu.course_id,
        cu.term_id,
        astr.name AS institude_name,
        astr.code AS institude_code,
        s.name AS section_name,
        COUNT(cs.user_id) AS section_student
    FROM
        `adm_trn_course_user` AS cu
    JOIN adm_mst_section AS s
    ON
        s.section_id = cu.section_id
    JOIN adm_tran_academic_struct AS astr
    ON
        astr.academic_struct_id = s.academic_struct_id AND astr.academic_type_id = 1
    LEFT JOIN adm_tran_course_student AS cs
    ON
        cs.course_id = cu.course_id AND cs.section_id = cu.section_id
    WHERE
        cu.term_id = 1
    GROUP BY
        cu.course_id,
        cu.section_id
) AS t4
LEFT JOIN(
    SELECT
        asur.academic_struct_id,
        cs.section_id,
        COUNT(DISTINCT cs.user_id) AS issue_certificate
    FROM
        `adm_mst_ind_student_certification`
    INNER JOIN `adm_tran_course_student` AS `cs`
    ON
        `cs`.`course_student_id` = `adm_mst_ind_student_certification`.`course_student_id`
    INNER JOIN `courses` AS `c`
    ON
        `c`.`id` = `cs`.`course_id`
    JOIN adm_trn_academic_structure_user_role AS asur
    ON
        asur.user_id = cs.user_id AND cs.course_id = c.id
    WHERE
        `c`.`term_id` = 1 AND `is_publish` = 'y'
    
  
    
    GROUP BY
        asur.academic_struct_id,cs.section_id
) AS t5
ON
    t5.academic_struct_id = t4.academic_struct_id AND t5.section_id=t4.section_id
LEFT JOIN(
SELECT
    asur.academic_struct_id,
    cs.section_id,
    COUNT(sa.student_attendence_id) AS num_student,
    COUNT(
        IF(
            sa.attendence_type = "1",
            1,
            NULL
        )
    ) AS num_prasent_student
FROM
    `adm_trn_student_attendence` AS `sa`
INNER JOIN `adm_tran_routine` AS `r`
ON
    `r`.`routine_id` = `sa`.`routine_id`
INNER JOIN `courses` AS `c`
ON
    `c`.`id` = `r`.`course_id`
 
JOIN adm_trn_academic_structure_user_role AS asur
ON
asur.user_id = sa.student_id
INNER JOIN `adm_tran_course_student` AS `cs`
ON cs.course_id = c.id and asur.user_id=cs.user_id     

WHERE
    `c`.`term_id` = 1 AND `r`.`date` <= CURDATE()
GROUP BY
        asur.academic_struct_id,cs.section_id

) as t6
 on t6.academic_struct_id = t4.academic_struct_id and t6.section_id = t4.section_id;
>>>>>>> ashee_bugfix_20250917
