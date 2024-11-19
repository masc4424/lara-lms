/*SELECT
    `u`.`full_name`,
    `u`.`email`,
    `ps`.`program_student_id`,
    `ps`.`user_id`,
    `ps`.`term_id`,
    `ps`.`program_id`,
    `cs`.`course_id`,
    `t1`.`number_of_core_course`,
    `t1`.`number_of_elective_course`,
    `t1`.`get_course`,
    `t1`.`get_number_of_electriv`,
    `t1`.`get_number_of_core`
FROM
    `adm_tran_program_student` AS `ps`
INNER JOIN `users` AS `u`
ON
    `u`.`id` = `ps`.`user_id`
INNER JOIN `adm_tran_course_student` AS `cs`
ON
    `cs`.`user_id` = `ps`.`user_id` AND `cs`.`term_id` = `ps`.`term_id`
INNER JOIN(*/
    SELECT
        `ps`.`program_student_id`,
        `cc`.`number_of_core_course`,
        `cc`.`number_of_elective_course`,
        COUNT(cs.course_student_id) AS get_course,
        SUM(
            IF(c.is_elective_course = "y", 1, 0)
        ) AS get_number_of_electriv,
        SUM(
            IF(c.is_elective_course = "n", 1, 0)
        ) AS get_number_of_core
    FROM
        `adm_tran_program_student` AS `ps`
    INNER JOIN `users` AS `u`
    ON
        `u`.`id` = `ps`.`user_id`
    INNER JOIN `adm_tran_course_criteria` AS `cc`
    ON
        `cc`.`program_id` = `ps`.`program_id` AND `cc`.`university_program_id` = `ps`.`university_program_id`
    INNER JOIN `adm_tran_course_student` AS `cs`
    ON
        `cs`.`user_id` = `ps`.`user_id` AND `cs`.`term_id` = `ps`.`term_id`
    INNER JOIN `courses` AS `c`
    ON
        `c`.`id` = `cs`.`course_id`
    WHERE
        `ps`.`university_program_id` = 156 AND `ps`.`term_id` = 7
    GROUP BY
        `ps`.`program_student_id`
/*) AS `t1`
ON
    `t1`.`program_student_id` = `ps`.`program_student_id`*/;