BEGIN

    /* chooses the student where term-wise process and result process is academic */

    IF var_result_process_type = 'ac' THEN

        IF var_process_type = 't' THEN

            /*fully intregrated student student*/

            INSERT INTO `adm_tran_selected_user_result_process`(
                `process_type`,
                `student_id`,
                `university_program_id`,
                `program_id`,
                `term_id`,
                `mst_course_id`,
                `result_process_type`,
                `client_id`,
                `is_active`,
                `created_by`,
                `step_1_randnumber`
            )
            SELECT
                var_process_type AS process_type,
                ps.user_id AS student_id,
                upc.university_program_id,
                p.program_id,
                t.term_id,
                upc.mst_courses_id,
                var_result_process_type AS result_process_type,
                t.client_id,
                'y' AS is_active,
                t.client_id AS created_by,
                var_step1_rand_number as step_1_randnumber
            FROM `adm_trn_term` AS t
            JOIN adm_mst_program AS p
                ON p.semester_type_id = t.semester_type_id
                AND t.client_id = p.client_id
            JOIN adm_mst_university_program_course_semester AS upcs
                ON upcs.program_id = p.program_id
                AND p.client_id = upcs.client_id
            JOIN adm_mst_university_program_course AS upc
                ON upc.university_program_course_id = upcs.university_program_course_id
            JOIN adm_tran_program_student AS ps
                ON ps.university_program_id = upc.university_program_id
                AND p.program_id = ps.program_id
                AND ps.is_delete = 'n'
            JOIN adm_tran_course_student AS cs
                ON cs.user_id = ps.user_id
                AND cs.term_id = ps.term_id
            JOIN courses AS c
                ON c.id = cs.course_id
                AND c.mst_courses_id = upc.mst_courses_id
            LEFT JOIN adm_tran_course_student_grade AS acsg
                ON acsg.student_id = cs.user_id
                AND acsg.mst_course_id = c.mst_courses_id
                AND acsg.is_active = 'y'
                AND acsg.is_cencle_result = 'n'
                AND acsg.name != 'F'
            LEFT JOIN adm_tran_selected_user_result_process AS surp
                ON surp.student_id = ps.user_id
                AND surp.term_id = t.term_id
                AND surp.mst_course_id = upc.mst_courses_id
                AND surp.result_process_type = 'ac'
                AND surp.is_active = 'y'
            WHERE
                t.term_id = var_term_id
                AND acsg.course_student_grade_id IS NULL
                AND surp.selected_user_result_process_id IS NULL
            ORDER BY
                cs.user_id,
                upc.mst_courses_id;

        ELSEIF var_process_type = 'er' THEN
            /* working */
            SELECT 'Process type ER - working' AS message;
        END IF;


    ELSEIF var_result_process_type = 'rv' THEN

        IF var_process_type = 't' THEN
            /* working */
            SELECT 'Result process RV-T - working' AS message;

        ELSEIF var_process_type = 'er' THEN
            /* working */
            SELECT 'Result process RV-ER - working' AS message;
        END IF;

    END IF;

END