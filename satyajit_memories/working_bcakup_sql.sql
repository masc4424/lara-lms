BEGIN

    DECLARE var_client_id INT;
    DECLARE var_default_venue INT;
    DECLARE var_number_of_student INT DEFAULT 100;

    SELECT client_id into var_client_id FROM `adm_tran_examination_schedule` WHERE examination_schedule_id = var_examination_schedule_id;
    
    -- Step 1: Check if applications exist
    IF EXISTS (
        SELECT
            1
        FROM
            adm_tran_examination_schedule_application
        WHERE
            examination_schedule_id = var_examination_schedule_id AND client_id = var_client_id AND application_status IN('sa', 'wp')
    ) THEN
        UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'f', pre_exam_automation_failure_reason = 'Application Status Pending' WHERE examination_schedule_id = var_examination_schedule_id;
    ELSE
            IF EXISTS (
        SELECT
                    1
                FROM
                    adm_tran_examination_schedule_application
                WHERE
                    examination_schedule_id = var_examination_schedule_id AND client_id = var_client_id AND application_status = 'c'
                ) THEN
        -- Step 2: Check if a default venue exists
                    IF EXISTS (
                        SELECT
                            COUNT(v.venue_id) AS number_venue
                        FROM
                            adm_tran_venue as v
                        JOIN adm_client_settings_value as csv ON csv.client_id = v.client_id
                        WHERE
                            v.is_default_venue = 'y' AND v.is_exam_venue = 'y' AND csv.pre_exam_automation = 'y'
                        HAVING
                            number_venue = 1
                    ) THEN
                            SELECT
                                v.venue_id
                            INTO var_default_venue
                            FROM
                                adm_tran_venue as v
                            JOIN adm_client_settings_value as csv ON csv.client_id = v.client_id
                            WHERE
                                v.is_default_venue = 'y' AND v.is_exam_venue = 'y' AND csv.pre_exam_automation = 'y';

                            -- Step 3: Insert adm_tran_exam_schedule_venue table
                            INSERT INTO `adm_tran_exam_schedule_venue`(
                                `examination_schedule_details_id`,
                                `venue_id`,
                                `created_by`
                            )
                            SELECT
                                esd.examination_schedule_details_id,
                                var_default_venue as venue_id,
                                es.created_by
                            FROM
                                `adm_tran_examination_schedule_details` as esd
                            JOIN `adm_tran_examination_schedule` as es ON es.examination_schedule_id = esd.examination_schedule_id
                            LEFT JOIN `adm_tran_exam_schedule_venue` as esv ON esv.examination_schedule_details_id = esd.examination_schedule_details_id
                            WHERE
                                es.examination_schedule_id = var_examination_schedule_id AND esv.examination_schedule_details_id IS NULL;
                
                            -- Step 4: Insert adm_mst_venue_selection table
                            INSERT INTO `adm_mst_venue_selection`(
                                `examination_schedule_id`,
                                `examination_schedule_details_id`,
                                `venue_id`,
                                `registration_no`,
                                `client_id`, 
                                `created_by`
                            )
                            SELECT
                                es.examination_schedule_id,
                                esd.examination_schedule_details_id,
                                var_default_venue as venue_id,
                                esa.registration_no,
                                var_client_id as client_id,
                                es.created_by
                            FROM
                                adm_tran_examination_schedule AS es
                            JOIN adm_tran_examination_schedule_details AS esd
                            ON
                                esd.examination_schedule_id = es.examination_schedule_id
                            JOIN adm_tran_exam_schedule_student AS esa
                            ON
                                esa.examination_schedule_id = es.examination_schedule_id
                                and (
                                    esa.sub_1 = esd.mst_courses_id
                                    or esa.sub_2 = esd.mst_courses_id
                                    or esa.sub_3 = esd.mst_courses_id
                                    or esa.sub_4 = esd.mst_courses_id
                                    or esa.sub_5 = esd.mst_courses_id
                                    or esa.sub_6 = esd.mst_courses_id
                                    or esa.sub_7 = esd.mst_courses_id
                                    or esa.sub_8 = esd.mst_courses_id
                                    or esa.sub_9 = esd.mst_courses_id
                                    or esa.sub_10 = esd.mst_courses_id
                                    or esa.sub_11 = esd.mst_courses_id
                                    or esa.sub_12 = esd.mst_courses_id
                                    or esa.sub_13 = esd.mst_courses_id
                                    or esa.sub_14 = esd.mst_courses_id
                                    or esa.sub_15 = esd.mst_courses_id
                                    or esa.sub_16 = esd.mst_courses_id
                                    or esa.sub_17 = esd.mst_courses_id
                                    or esa.sub_18 = esd.mst_courses_id
                                    or esa.sub_19 = esd.mst_courses_id
                                    or esa.sub_20 = esd.mst_courses_id)


                            LEFT JOIN adm_mst_venue_selection as vs
                            ON 
                                vs.examination_schedule_details_id = esd.examination_schedule_details_id
                            WHERE es.examination_schedule_id = var_examination_schedule_id AND esa.is_active = 'y' AND vs.examination_schedule_details_id IS NULL
                            ORDER BY
                                esd.examination_schedule_details_id ASC;
                    
                            -- Step 5: Generate Venue Foil as written by Satyajit
                            DROP TABLE IF EXISTS temp_foil_raw_data;
                            CREATE TEMPORARY TABLE IF NOT EXISTS temp_foil_raw_data AS 
                            SELECT 
                                t3.examination_schedule_id, 
                                t3.examination_schedule_details_id, 
                                t3.exam_schedule_venue_id, 
                                t3.registration_no, 
                                t3.sequence_number AS gen_tem_foil_no, 
                                pre_foil.pre_foil_number, 
                                pre_foil_.pre_foil_no 
                            FROM (
                                    SELECT 
                                        t2.*, 
                                        IF(
                                            @st = t2.exam_schedule_venue_id, 
                                            IF(@foil < var_number_of_student, @sl, @sl := @sl + 1), 
                                            @sl := 1
                                        ) AS sequence_number, 
                                        IF(
                                            @st = t2.exam_schedule_venue_id, 
                                            IF(@foil < var_number_of_student, @foil := @foil + 1, @foil := 1), 
                                            @foil := 1
                                        ) AS sequence_number_, 
                                        @st := t2.exam_schedule_venue_id 
                                    FROM (
                                            SELECT 
                                                es.examination_schedule_id, 
                                                esd.examination_schedule_details_id, 
                                                esv.exam_schedule_venue_id, 
                                                vs.registration_no, 
                                                t1.foil_no 
                                            FROM adm_tran_examination_schedule AS es 
                                            JOIN adm_tran_examination_schedule_details AS esd 
                                                ON esd.examination_schedule_id = es.examination_schedule_id 
                                            JOIN adm_tran_exam_schedule_venue AS esv 
                                                ON esv.examination_schedule_details_id = esd.examination_schedule_details_id 
                                            JOIN adm_mst_venue_selection AS vs 
                                                ON vs.examination_schedule_details_id = esv.examination_schedule_details_id 
                                            AND vs.venue_id = esv.venue_id 
                                            LEFT JOIN (
                                                    SELECT 
                                                        esf.exam_schedule_foil_id, 
                                                        esf.examination_schedule_details_id, 
                                                        esf.venue_id, 
                                                        esf.foil_no, 
                                                        frqp.registration_no 
                                                    FROM adm_tran_exam_schedule_foil AS esf 
                                                    JOIN adm_tran_foil_registration_question_papper AS frqp 
                                                        ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
                                            ) AS t1 
                                                ON t1.examination_schedule_details_id = vs.examination_schedule_details_id 
                                            AND t1.venue_id = esv.venue_id 
                                            AND t1.registration_no = vs.registration_no 
                                            WHERE es.examination_schedule_id = var_examination_schedule_id 
                                                AND t1.exam_schedule_foil_id IS NULL
                                    ) AS t2 
                                    JOIN (
                                            SELECT 
                                                @sl := 0, 
                                                @st := 0, 
                                                @foil := 0
                                    ) AS v 
                                    ORDER BY t2.exam_schedule_venue_id
                            ) AS t3 
                            LEFT JOIN (
                                    SELECT 
                                        esv.exam_schedule_venue_id, 
                                        MAX(esf.foil_number) AS pre_foil_number 
                                    FROM adm_tran_exam_schedule_foil AS esf 
                                    JOIN adm_tran_examination_schedule_details AS esd 
                                        ON esd.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    JOIN adm_tran_examination_schedule AS es 
                                        ON es.examination_schedule_id = esd.examination_schedule_id 
                                    JOIN adm_tran_exam_schedule_venue AS esv 
                                        ON esv.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    AND esv.venue_id = esf.venue_id 
                                    WHERE es.client_id = var_client_id
                            ) AS pre_foil 
                                ON pre_foil.exam_schedule_venue_id = t3.exam_schedule_venue_id 
                            LEFT JOIN (
                                    SELECT 
                                        esv.exam_schedule_venue_id, 
                                        MAX(esf.foil_no) AS pre_foil_no 
                                    FROM adm_tran_exam_schedule_foil AS esf 
                                    JOIN adm_tran_examination_schedule_details AS esd 
                                        ON esd.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    JOIN adm_tran_examination_schedule AS es 
                                        ON es.examination_schedule_id = esd.examination_schedule_id 
                                    JOIN adm_tran_exam_schedule_venue AS esv 
                                        ON esv.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    AND esv.venue_id = esf.venue_id 
                                    WHERE es.examination_schedule_id = var_examination_schedule_id 
                                    GROUP BY esv.exam_schedule_venue_id
                            ) AS pre_foil_ 
                                ON pre_foil_.exam_schedule_venue_id = t3.exam_schedule_venue_id;

                            DROP TABLE IF EXISTS temp_foil_final_data;
                            CREATE TEMPORARY TABLE IF NOT EXISTS temp_foil_final_data AS 
                            SELECT 
                                t1.examination_schedule_id, 
                                t1.examination_schedule_details_id, 
                                t1.exam_schedule_venue_id, 
                                t1.registration_no, 
                                t1.gen_tem_foil_no, 
                                t1.final_foil_number, 
                                t1.final_foil_no 
                            FROM (
                                    SELECT 
                                        t1.*, 
                                        (t1.pre_foilnumber + @fn_sl) AS final_foil_number, 
                                        @fn_sl := @fn_sl + 1, 
                                        (t1.gen_tem_foil_no + pre_foil_no) AS final_foil_no 
                                    FROM (
                                            SELECT 
                                                examination_schedule_id, 
                                                examination_schedule_details_id, 
                                                exam_schedule_venue_id, 
                                                registration_no, 
                                                gen_tem_foil_no, 
                                                COALESCE(tus.pre_foil_number, 0) AS pre_foilnumber, 
                                                COALESCE(tus.pre_foil_no, 0) AS pre_foil_no 
                                            FROM temp_foil_raw_data AS tus 
                                            GROUP BY tus.exam_schedule_venue_id, tus.gen_tem_foil_no
                                    ) AS t1 
                                    JOIN (
                                            SELECT @fn_sl := 1
                                    ) AS v
                            ) AS t1;

                            INSERT INTO adm_tran_exam_schedule_foil (
                                examination_schedule_details_id, 
                                venue_id, 
                                foil_number, 
                                foil_no,
                                range_from, 
                                range_to,
                                foil_code, 
                                created_by
                            ) 
                            SELECT 
                                ffd.examination_schedule_details_id, 
                                esv.venue_id, 
                                ffd.final_foil_number, 
                                ffd.final_foil_no,
                                1000 * (ffd.final_foil_no-1) +1 as range_from,
                                1000 * ffd.final_foil_no as range_to,
                                'xxx' AS foil_code, 
                                var_client_id AS created_by 
                            FROM temp_foil_final_data AS ffd 
                            JOIN adm_tran_exam_schedule_venue AS esv 
                                ON esv.exam_schedule_venue_id = ffd.exam_schedule_venue_id;


                            INSERT INTO adm_tran_foil_registration_question_papper(
                            examination_schedule_details_id,
                            exam_schedule_foil_id,
                            registration_no,
                            created_by
                            )
                            SELECT
                            t1.examination_schedule_details_id,
                            esf.exam_schedule_foil_id,
                            t1.registration_no,
                            t1.created_by
                            FROM
                            (
                            SELECT
                            esd.examination_schedule_details_id,
                            esa.registration_no,
                            vs.venue_id,
                            esd.created_by,
                            ROW_NUMBER() OVER(
                            PARTITION BY esd.examination_schedule_details_id,
                            esd.examination_schedule_details_id
                            ORDER BY
                            esd.examination_schedule_details_id
                            ) AS sl_no
                            FROM
                            adm_tran_examination_schedule_details AS esd
                            JOIN adm_tran_exam_schedule_student AS esa
                            ON
                            esa.examination_schedule_id = esd.examination_schedule_id AND(
                            esa.sub_1 = esd.mst_courses_id OR esa.sub_2 = esd.mst_courses_id OR esa.sub_3 = esd.mst_courses_id OR esa.sub_4 = esd.mst_courses_id OR esa.sub_5 = esd.mst_courses_id OR esa.sub_6 = esd.mst_courses_id OR esa.sub_7 = esd.mst_courses_id OR esa.sub_8 = esd.mst_courses_id OR esa.sub_9 = esd.mst_courses_id OR esa.sub_10 = esd.mst_courses_id OR esa.sub_11 = esd.mst_courses_id OR esa.sub_12 = esd.mst_courses_id OR esa.sub_13 = esd.mst_courses_id OR esa.sub_14 = esd.mst_courses_id OR esa.sub_15 = esd.mst_courses_id OR esa.sub_16 = esd.mst_courses_id OR esa.sub_17 = esd.mst_courses_id OR esa.sub_18 = esd.mst_courses_id OR esa.sub_19 = esd.mst_courses_id OR esa.sub_20 = esd.mst_courses_id
                            )
                            JOIN adm_mst_venue_selection AS vs
                            ON
                            vs.examination_schedule_details_id = esd.examination_schedule_details_id AND vs.registration_no = esa.registration_no
                            WHERE
                            esd.examination_schedule_id = var_examination_schedule_id) AS t1
                            JOIN adm_tran_exam_schedule_foil AS esf
                            ON
                            esf.examination_schedule_details_id = t1.examination_schedule_details_id AND esf.venue_id = t1.venue_id AND t1.sl_no BETWEEN esf.range_from AND esf.range_to
                            LEFT JOIN adm_tran_foil_registration_question_papper AS frqp
                            ON
                            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id AND frqp.registration_no = t1.registration_no AND frqp.examination_schedule_details_id = t1.examination_schedule_details_id
                            WHERE
                            frqp.foil_registration_question_papper_id IS NULL;

                            INSERT INTO `adm_tran_top_sheet_details`( `exam_schedule_foil_id`, `number_of_student`, `absent_student`,`created_by`)

                            SELECT
                            rqp.exam_schedule_foil_id,
                            COUNT(rqp.exam_schedule_foil_id) as num_student,
                            0 as absent_student,
                            rqp.created_by as created_by
                            FROM
                            `adm_tran_foil_registration_question_papper` as rqp
                            LEFT JOIN adm_tran_top_sheet_details as tsd on tsd.exam_schedule_foil_id =rqp.exam_schedule_foil_id
                            WHERE tsd.top_sheet_details_id is null
                            GROUP BY rqp.exam_schedule_foil_id;    


                        UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'c', pre_exam_automation_failure_reason = NULL WHERE examination_schedule_id = var_examination_schedule_id;
                    ELSE
                        UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'f', pre_exam_automation_failure_reason = 'No Default Venue' WHERE examination_schedule_id = var_examination_schedule_id;
                    END IF;
                ELSE
                    UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'f', pre_exam_automation_failure_reason = 'No Payment' WHERE examination_schedule_id = var_examination_schedule_id;
            END IF;
    END IF;
END