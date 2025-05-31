BEGIN



INSERT INTO adm_tran_student_examination(
            assign_exam_student_id,
            student_id,
            sequence_number,
            examination_configuration_details_id,
            question_id,
            created_by
        )
        SELECT
            t1.assign_exam_student_id AS assign_exam_id,
            t1.student_id,
            t1.sequence_number,
            t1.examination_configuration_details_id,
            t1.question_id,
            '1' AS created_by
        FROM
            (
            SELECT
                assign_exam_student_id,
                student_id,
                IF(@st = student_id, @sl := @sl +1, @sl := 1) AS sequence_number,
                examination_configuration_details_id,
                question_id,
                @st := student_id
            FROM
                (
                SELECT
                        t1.assign_exam_student_id,
                        t1.student_id,
                        t3.examination_configuration_details_id,
                        t3.question_id,
                        FLOOR(15 + RAND() *(100 -15)) AS rnd
                FROM
                        `adm_tran_assign_exam_student` AS t1
                JOIN adm_tran_examination AS t2
                ON
                        t1.examination_id = t2.examination_id
                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = t2.exam_configuration_id      
                JOIN adm_tran_examination_question AS t3
                ON
                        t3.examination_id = t2.examination_id
                JOIN(
                SELECT
                        @sl := 0,
                        @st := 0
                ) AS v
            WHERE
                t1.examination_id = var_examination_id
                   
            ORDER BY
                    t1.student_id, t3.examination_configuration_details_id,
                    case when ec.shuffle_question = 'y' then 
                    rnd else t3.examination_question_id end) AS t1
            ) AS t1
        LEFT JOIN adm_tran_student_examination AS t2
        ON
            t1.assign_exam_student_id = t2.assign_exam_student_id AND t1.student_id = t2.student_id
        WHERE
            t2.student_examination_id IS NULL;

    

        /*Reandom option*/
        INSERT INTO adm_tran_student_examination_option(
            assign_exam_student_id,
            student_id,
            sequence_number,
            question_id,
            question_option_id,
            created_by
        )
        SELECT
            r.assign_exam_student_id,
            r.student_id,
            r.sequence_number,
            r.question_id,
            r.question_option_id,
            r.created_by
        FROM
        (
            SELECT
            v.assign_exam_student_id,
            v.student_id,
            /*IF(
                @st = v.question_id,
                @sl := @sl +1,
                @sl := 1
            ) AS sequence_number,*/
            v.rnd as sequence_number,
            v.question_id,
            v.question_option_id,
            1 AS created_by,
            @st := v.question_id
            FROM
            (
                SELECT
                    se.question_id,
                    se.assign_exam_student_id,
                    se.student_id,
                    qp.question_option_id,
                    -- FLOOR(15 + RAND() *(100 -15)) AS rnd
                    qp.option_sequence as rnd
                FROM
                    adm_tran_question_option AS qp
                JOIN adm_tran_student_examination AS se
                ON
                    se.question_id = qp.question_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.assign_exam_student_id = se.assign_exam_student_id
                JOIN adm_tran_examination AS exa 
                    ON exa.examination_id  =  aes.examination_id

                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = exa.exam_configuration_id

                JOIN(
                SELECT
                    @sl := 0,
                    @st := 0
            ) AS t
            WHERE

            aes.examination_id = var_examination_id

            -- ORDER BY
            -- se.question_id,
        
            /*case when ec.shuffle_question_option = 'y' then 
                    rnd else qp.question_option_id end ASC*/
                    
                     -- qp.question_option_id  ASC

                    ) AS v
            LEFT JOIN adm_tran_student_examination_option AS seo
            ON
                seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.question_option_id
            WHERE
                seo.assign_exam_student_id IS NULL
        ) AS r ORDER BY r.question_option_id;


        /*Rander Matching option*/

        INSERT INTO adm_tran_student_examination_matching_option(
            assign_exam_student_id,
            student_id,
            sequence_number,
            question_id,
            question_option_id,
            created_by
        )
        SELECT
            r.assign_exam_student_id,
            r.student_id,
            r.sequence_number,
            r.question_id,
            r.matching_option_id,
            r.created_by
        FROM
        (
            SELECT
            v.assign_exam_student_id,
            v.student_id,
            IF(
                @st = v.question_id,
                @sl := @sl +1,
                @sl := 1
            ) AS sequence_number,
            v.question_id,
            v.matching_option_id,
            1 AS created_by,
            @st := v.question_id
            FROM
            (
                SELECT
                    se.question_id,
                    se.assign_exam_student_id,
                    se.student_id,
                    qp.matching_option_id,
                    FLOOR(15 + RAND() *(100 -15)) AS rnd
                FROM
                    adm_tran_matching_option AS qp
                JOIN adm_tran_student_examination AS se
                ON
                    se.question_id = qp.question_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.assign_exam_student_id = se.assign_exam_student_id
                JOIN adm_tran_examination AS exa
                ON 
                     exa.examination_id  =  aes.examination_id

                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = exa.exam_configuration_id
                            
                JOIN(
                SELECT
                    @sl := 0,
                    @st := 0
            ) AS t
            WHERE
            aes.examination_id = var_examination_id 
             ORDER BY
            se.question_id,
             qp.matching_option_id) AS v
            LEFT JOIN adm_tran_student_examination_matching_option AS seo
            ON
                seo.assign_exam_student_id = v.assign_exam_student_id 
                AND seo.student_id = v.student_id 
                AND seo.question_id = v.question_id 
                AND seo.question_option_id = v.matching_option_id
            WHERE
                seo.assign_exam_student_id IS NULL
        ) AS r;



END