INSERT INTO `adm_tran_program_student`(

 `academic_struct_id`,
  `university_program_id`,
   `user_id`,
    `term_id`,
    `program_id`,
    `client_id`,
    `is_active`,
    `created_by`
)
SELECT
 
    t1.`academic_struct_id`,
    t1.`university_program_id`,
    t1.`user_id`,
    t1.`term_id`,
    t1.`program_id`,
    t1.`client_id`,
    t1.`is_active`,
    t1.`created_by`
    FROM(  
       
        
    SELECT
      -- bid.*
        bih.academic_struct_id,
        up.university_program_id,
        u_stu.id as user_id,
        term.term_id as term_id,
        p.program_id,
        bih.client_id,
        'y' as is_active,
        bih.created_by as created_by
        
        
        
     FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN users as u on bih.created_by = u.id 
    JOIN users as u_stu on u_stu.email = bid.c2
    JOIN adm_mst_university_program as up on up.name = bid.c3
     JOIN adm_mst_university_program_course as upc on upc.university_program_id = up.university_program_id
     JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id

     JOIN adm_mst_program as p on p.name=bid.c5 and p.client_id = u.client_id and p.program_id = upcs.program_id

    JOIN(

        SELECT
        MAX(t.term_id) AS term_id,
        t.semester_type_id,
        t.client_id
        FROM
        adm_trn_term AS t
        JOIN adm_mst_semester_type AS st
        ON
        t.semester_type_id = st.semester_type_id
        JOIN adm_mst_semester_nature AS sn
        ON
        sn.semester_nature_id = st.semester_nature_id
        WHERE
        t.is_admission = 'y'
        GROUP BY
        sn.semester_nature_id,t.term_id


        ) as term on p.semester_type_id = term.semester_type_id and p.client_id = term.client_id
        
        
    WHERE
        bid.rand_upload_lock = 1764840750 
    GROUP BY 
    up.university_program_id,
        u_stu.id,
        term.term_id,
        p.program_id,
        bih.client_id
        
    ) as t1
        left JOIN adm_tran_program_student as sp on sp.client_id = t1.client_id and sp.user_id = t1.user_id and sp.term_id=t1.term_id and sp.university_program_id = t1.university_program_id
        WHERE sp.program_student_id is null;



UPDATE 

    `adm_tran_bulk_import_details` AS bid
  JOIN adm_tran_bulk_import_header AS bih
  ON bih.bulk_import_header_id = bid.bulk_import_header_id

  JOIN users as u_stu on u_stu.email = bid.c2

  JOIN adm_mst_program as p on p.name=bid.c4 and p.client_id = bih.client_id

  JOIN adm_mst_program as p1 on p1.name=bid.c5 and p1.client_id = bih.client_id

    JOIN adm_tran_program_student AS ps1 ON ps1.user_id = u_stu.id AND ps1.program_id = p1.program_id AND ps1.is_deleted = 'n'

    JOIN adm_tran_program_student as ps2 ON ps2.user_id = ps1.user_id AND ps2.section_id is NOT null AND ps2.program_id = p.program_id

    
    
    SET ps1.section_id = ps2.section_id
    
WHERE
    ps1.section_id IS NULL AND bid.rand_upload_lock = 1764840750;