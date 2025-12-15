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


) as t6
 on t6.academic_struct_id = t4.academic_struct_id;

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
                    rnd else t3.question_id end) AS t1
            ) AS t1
        LEFT JOIN adm_tran_student_examination AS t2
        ON
            t1.assign_exam_student_id = t2.assign_exam_student_id AND t1.student_id = t2.student_id
        WHERE
            t2.student_examination_id IS NULL;

    

        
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

            
            
        
            
                    
                     

                    ) AS v
            LEFT JOIN adm_tran_student_examination_option AS seo
            ON
                seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.question_option_id
            WHERE
                seo.assign_exam_student_id IS NULL
        ) AS r ORDER BY r.question_option_id;


        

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



<<<<<<< HEAD
END
=======
/*end programs_bulk_data_modify */

/*start course_master_bulk_data_modify*/
WHEN 'course_master_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN `adm_mst_courses` as g on mst_courses_id = bid.c14 and bih.client_id = g.client_id
    JOIN adm_tran_course_template_header AS th
        ON th.name = bid.c4 AND bih.client_id = th.client_id
    LEFT JOIN adm_tran_academic_struct AS acs
        ON acs.name = bid.c11 AND bih.client_id = acs.client_id
    LEFT JOIN adm_mst_award as aw 
        ON aw.name = bid.c5 AND aw.client_id = bih.client_id
    LEFT JOIN adm_mst_course_type as ct 
        ON ct.name = bid.c6 AND ct.client_id = bih.client_id
    LEFT JOIN adm_tran_academic_struct as csd
        ON csd.name = bid.c12 AND csd.client_id = bih.client_id
    SET
        g.name = bid.c1,
        g.course_code = bid.c1,
        g.academic_struct_id = acs.academic_struct_id,
        g.department_id = csd.academic_struct_id,
        g.course_template_header_id = th.course_template_header_id,
        g.course_type_id = ct.course_type_id,
        g.award_id = aw.award_id,
        g.is_elective_course = IF(bid.c8 = 'y', 'y', 'n'),
        g.l = bid.c8,
        g.p = bid.c9,
        g.t = bid.c10,
        g.erp_id = bid.c13,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_courses`(`client_id`, `academic_group_id`, `academic_struct_id`, `course_template_header_id`, `course_code`,  `title`, `course_name`, `short_detail`, `detail`,`course_type_id`,  `course_credits`, `is_elective_course`, `name`, `award_id`,  `l`, `p`, `t`,`department_id`,`erp_id`)
SELECT

    t1.client_id,
    t1.academic_group_id,
    t1.academic_struct_id,
    t1.course_template_header_id,
    t1.c2,
    concat('{"en":"',t1.title,'"}') as title,
    t1.slug as slug_1,
    t1.slug as slug_2,
    t1.slug as slug_3,
  
    t1.course_type_id,
    t1.c3,
    t1.is_elective,
    t1.slug,
    t1.award_id,
    t1.c8,
    t1.c10,
    t1.c9,
    t1.dept_id,
    t1.c13
    
  
FROM
    (
    SELECT
     
    bih.client_id,
    bih.academic_group_id,
    if(acs.academic_struct_id,acs.academic_struct_id,bih.academic_struct_id) as academic_struct_id,
    th.course_template_header_id,
    bid.c2,
    bid.c1 as title,
    bid.c1 as slug ,
    
    ct.course_type_id,
    bid.c3,
    if(bid.c8='y','y','n') as is_elective,

    aw.award_id,    
   
    bid.c8,
    bid.c10,
    bid.c9,
    csd.academic_struct_id as dept_id,
    bid.c13
    
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    JOIN adm_tran_course_template_header as th on th.name =bid.c4 and bih.client_id = th.client_id 
    left JOIN adm_tran_academic_struct as acs on acs.name = bid.c11 and acs.client_id = bih.client_id
    LEFT JOIN adm_mst_award as aw on aw.name = bid.c5 and aw.client_id = bih.client_id
    LEFT JOIN adm_mst_course_type as ct on ct.name = bid.c6 and ct.client_id = bih.client_id

    LEFT JOIN adm_tran_academic_struct as csd on csd.name = bid.c12 and csd.client_id = bih.client_id 

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c14='0'  
     ) as t1
        left JOIN adm_mst_courses as p on p.client_id = t1.client_id 
        and p.academic_group_id = t1.academic_group_id
        and p.academic_struct_id = t1.academic_struct_id
        and p.course_template_header_id = t1.course_template_header_id
        and p.title = t1.title 
        WHERE p.mst_courses_id is null;


    update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end course_master_bulk_data_modify */

 /*student_profile_image*/

WHEN 'student_profile_image' THEN

UPDATE
    `users` as u
    JOIN adm_tran_bulk_import_details as bid on bid.c1=u.identification_number  
SET
    `user_img` = bid.c2
, bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;   
    
ELSE
    SELECT 0;

 

end CASE; 
END
>>>>>>> ashee_bugfix_20250917
>>>>>>> 57d8176006f9e3d1dd391858c3de80631722b357
