BEGIN
INSERT INTO `adm_tran_course_student`
(`course_id`
    ,`section_id`
    ,`user_id`
    ,`term_id`
    ,`client_id`
    ,`created_by`
)
SELECT t2.id,t2.section_id,t2.user_id
    ,t2.term_id,t2.client_id,t2.client_id as created_by
from
(

SELECT
    t.term_id
    ,t.client_id
    
    ,upc.university_program_id
    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    
    
FROM
   `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    left JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs on 
    upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_trn_course_user as cu on cu.course_id = c.id
    JOIN adm_mst_section as s on s.section_id = cu.section_id
    JOIN(
        SELECT cu1.section_id,cu1.course_id,count(DISTINCT cu1.section_id) as number_section 
        from adm_trn_course_user as cu1 where cu1.term_id = var_term_id 
        GROUP by cu1.course_id HAVING number_section = 1
        )as t1 on t1.section_id = cu.section_id and t1.course_id = c.id
        
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
     and ps.term_id = t.term_id and ps.program_id = upcs.program_id
    where t.term_id =var_term_id 
    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    and if(var_student_id > 0 , ps.user_id = var_student_id,1=1)
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   
    union
    
    SELECT
    t.term_id
    ,t.client_id
    
    ,upc.university_program_id
    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    
    
FROM
    `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    left JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs 
        on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_mst_university_program as up 
        on up.university_program_id = upc.university_program_id 
   
        JOIN(
        SELECT
        cu_in.course_user_id,
        cu_in.course_id,
        cu_in.section_id,
        cu_in.term_id
        FROM
        adm_trn_course_user AS cu_in
        GROUP BY
        cu_in.section_id,
        cu_in.course_id,
        cu_in.term_id
        ) AS cu
        ON
        cu.course_id = c.id
    JOIN adm_mst_section as s on s.section_id = cu.section_id
    and s.name = up.name
    and s.is_program_section = 'y' 

     
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
    and ps.term_id = t.term_id and upcs.program_id = ps.program_id

    LEFT JOIN adm_trn_course_section_unprogram as csp on cu.course_id = csp.course_id
    and cu.term_id = csp.term_id and cu.section_id = csp.section_id
    
    where csp.course_section_unprogram_id is  null and t.term_id =var_term_id 

    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   
    union

    
    SELECT
    t.term_id
    ,t.client_id
    
    ,upc.university_program_id
    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    
    
FROM
    `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    left JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs 
        on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_mst_university_program as up 
        on up.university_program_id = upc.university_program_id 
   
    JOIN(
        SELECT
        cu_in.course_user_id,
        cu_in.course_id,
        cu_in.section_id,
        cu_in.term_id
        FROM
        adm_trn_course_user AS cu_in
        GROUP BY
        cu_in.section_id,
        cu_in.course_id,
        cu_in.term_id
        ) AS cu
        ON
        cu.course_id = c.id

    JOIN adm_trn_course_section_unprogram as csp on cu.course_id = csp.course_id
    and cu.term_id = csp.term_id and cu.section_id = csp.section_id 
    and upc.university_program_id =csp.university_program_id


    JOIN adm_mst_section as s on s.section_id = csp.section_id
 

     
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
    and ps.term_id = t.term_id and upcs.program_id = ps.program_id


    
    where csp.course_section_unprogram_id is not null and t.term_id =var_term_id 

    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   


    union
    
SELECT
    t.term_id
    ,t.client_id
    
    ,upc.university_program_id
    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    
    
FROM
    `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_mst_university_program as up on up.university_program_id =           upc.university_program_id 
   /*
    JOIN(
        SELECT cu1.course_id,count(DISTINCT cu1.section_id) as number_section 
        from adm_trn_course_user as cu1 where cu1.term_id = var_term_id 
        GROUP by cu1.course_id HAVING number_section > 1
        )as t1 on t1.course_id = c.id

    */
    JOIN(
        SELECT
        cu_in.course_user_id,
        cu_in.course_id,
        cu_in.section_id,
        cu_in.term_id
        FROM
        adm_trn_course_user AS cu_in
        GROUP BY
        cu_in.section_id,
        cu_in.course_id,
        cu_in.term_id
        ) AS cu
        ON
        cu.course_id = c.id
    JOIN adm_mst_section as s on s.section_id = cu.section_id
   
     
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
        and ps.term_id = t.term_id 
        and ps.program_id = upcs.program_id  and ps.section_id = s.section_id
    where t.term_id =var_term_id 
    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   
) as t2
left join adm_tran_course_student as cs on t2.id = cs.course_id 
    and t2.section_id= cs.section_id
    and t2.user_id =cs.user_id and t2.term_id = cs.term_id
where cs.course_student_id is null;
    END
