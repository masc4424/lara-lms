TRUNCATE TABLE migration_course_user_l2;

INSERT INTO `migration_course_user_l2`(
    `user_id`,
    `role_id`,
    `course_id`,
    `count_user_inc_1`
)
SELECT
        u.id,       
        mhr.role_id,
        uc.course_id,
        ROW_NUMBER() OVER (PARTITION BY uc.course_id ORDER BY u.id) AS number_user
    FROM
        users AS u
    JOIN model_has_roles AS mhr
    ON
        u.id = mhr.model_id AND mhr.role_id = 69
    JOIN adm_trn_user_course AS uc
    ON
        uc.user_id = u.id AND uc.status = 'y'
    WHERE
        u.status = 1
        ORDER BY uc.course_id, number_user;




UPDATE 
adm_trn_approval_log AS al_
JOIN (SELECT
     al.approval_log_id, 
    qt.question_id,
    qt.courses_id,
    ROW_NUMBER() OVER (PARTITION BY qt.courses_id ORDER BY al.question_id) AS sl_no
FROM
    `adm_tran_question_tagging` as qt
    JOIN adm_trn_approval_log as al on al.question_id=qt.question_id
WHERE 
al.is_ready_for_release='y'
-- al.forcefully_changed_ready_for_realise = 'y' and al.is_ready_for_release='n'
 
ORDER BY qt.courses_id, sl_no) as t1
  ON t1.approval_log_id = al_.approval_log_id
SET al_.migration_field = t1.sl_no;


<<<<<<< HEAD
/*
SELECT
  t1.approval_log_id,
    t1.question_id,
    t1.courses_id,
    t1.migration_field,
    t1.migration_field_round,
    mcu.user_id,
    mcu.count_user_inc_1
    FROM 
adm_trn_approval_log  as al
JOIN(
SELECT
    al.approval_log_id,
    al.question_id,
    qt.courses_id,
    al.migration_field,
    m1.max_count,
    if(al.migration_field%m1.max_count=0,m1.max_count,al.migration_field%m1.max_count) as migration_field_round
FROM adm_trn_approval_log AS al
JOIN adm_tran_question_tagging AS qt 
       ON qt.question_id = al.question_id
JOIN (
        SELECT 
            mcu.course_id,
            MAX(mcu.count_user_inc_1) AS max_count
        FROM migration_course_user_l2 AS mcu
        GROUP BY mcu.course_id
     ) AS m1 
       ON m1.course_id = qt.courses_id

WHERE qt.courses_id = 1
  AND al.migration_field IS NOT NULL
ORDER BY al.question_id ASC
) as t1 on al.approval_log_id = t1.approval_log_id
JOIN migration_course_user_l2 as mcu on mcu.course_id = t1.courses_id AND t1.migration_field_round = mcu.count_user_inc_1
ORDER BY al.question_id;
*/

UPDATE
adm_trn_approval_log  as al
JOIN(
SELECT
    al.approval_log_id,
    al.question_id,
    qt.courses_id,
    al.migration_field,
    m1.max_count,
    if(al.migration_field%m1.max_count=0,m1.max_count,al.migration_field%m1.max_count) as migration_field_round
FROM adm_trn_approval_log AS al
JOIN adm_tran_question_tagging AS qt 
       ON qt.question_id = al.question_id
JOIN (
        SELECT 
            mcu.course_id,
            MAX(mcu.count_user_inc_1) AS max_count
        FROM migration_course_user_l2 AS mcu
        GROUP BY mcu.course_id
     ) AS m1 
       ON m1.course_id = qt.courses_id

WHERE al.migration_field IS NOT NULL
ORDER BY al.question_id ASC
) as t1 on al.approval_log_id = t1.approval_log_id
JOIN migration_course_user_l2 as mcu on mcu.course_id = t1.courses_id AND t1.migration_field_round = mcu.count_user_inc_1
SET al.second_level_sanity_check_id = mcu.user_id;
=======
) as t6
 on t6.academic_struct_id = t4.academic_struct_id;
>>>>>>> ashee_bugfix_20250917
