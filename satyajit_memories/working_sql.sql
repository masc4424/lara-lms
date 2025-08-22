BEGIN



    INSERT INTO `courses`(
    `mst_courses_id`,
    `is_elective_course`,
    `course_type_id`,
    `award_id`,
    `term_id`,
    `program_id`,
    `client_id`,
    `academic_group_id`,
    `academic_struct_id`,
    `course_template_header_id`,
    `language_id`,
    `course_code`,
    `title`,
    `short_detail`,
    `detail`,
    `course_credits`,
    `featured`,
    `slug`,
    `type`,
    `duration`,
    `created_by`,
    `duration_type`,


    `l`,
    `p`,
    `t`,
    `is_active`
)
SELECT
    c.`mst_courses_id`,
    c.`is_elective_course`,
    c.`course_type_id`,
    c.`award_id`,
    t.`term_id`,
    p.`program_id`,
    c.`client_id`,
    c.`academic_group_id`,
    c.`academic_struct_id`,
    c.`course_template_header_id`,
    c.`language_id`,
    c.`course_code`,
    c.`name`,
    c.`short_detail`,
    c.`detail`,
    c.`course_credits`,
    c.`featured`,
    c.`slug`,
    c.`type`,
    c.`duration`,
    c.client_id as created_by,
    
    c.`duration_type`,
   
    c.`l`,
    c.`p`,
    c.`t`,
    c.`is_active`
FROM
    `adm_trn_term` AS t
JOIN adm_mst_program AS p
ON
    t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id

join adm_mst_university_program_course_semester as upcs
ON
    upcs.program_id = p.program_id AND upcs.is_active = 'y'

JOIN adm_mst_university_program_course AS upc
ON
    upc.university_program_course_id = upcs.university_program_course_id 
    AND upc.is_active = 'y'
JOIN adm_mst_courses AS c
ON
    c.mst_courses_id = upc.mst_courses_id
JOIN temp_adm_tran_term_up_program_semester as temp_ps  
 ON if(var_rean_number,temp_ps.university_program_id = upc.university_program_id 
 AND temp_ps.program_id = upcs.program_id 
 AND temp_ps.term_id = t.term_id and temp_ps.rand_number=var_rean_number,1=1)   
    left JOIN courses as cc on cc.mst_courses_id = c.mst_courses_id and  t.term_id = cc.term_id
WHERE
    t.`term_id` = var_term_id and cc.id is  null
GROUP BY
    upc.mst_courses_id;




SELECT client_id into @client_id from adm_trn_term 
WHERE term_id=var_term_id LIMIT 1;    





INSERT INTO `adm_mst_section`(`client_id`,`academic_struct_id`, `name`, `description`,`created_by`,`is_program_section`)
SELECT
t5.client_id,t5.academic_struct_id,t5.name, t5.name as decription,t5.client_id ascreated_by,'y' as is_program_section
FROM
(
SELECT * FROM
(
SELECT t1.client_id,t2.name,t2.academic_struct_id,t1.client_id as created_by
FROM
(
    
    SELECT
    c.id
    ,c.mst_courses_id
    ,c.title
    ,up.name
    ,up.academic_struct_id
    ,mc.section_create_methode
    ,up.client_id
    ,csv.section_create_method
    ,COUNT(c.mst_courses_id) as num_attach_program
    FROM
    `courses` as c
    JOIN adm_mst_courses as mc on c.mst_courses_id = mc.mst_courses_id
    JOIN adm_trn_term as t on t.term_id = c.term_id

    JOIN adm_mst_program AS p
    ON
    t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id

    join adm_mst_university_program_course_semester as upcs
    ON
    upcs.program_id = p.program_id AND upcs.is_active = 'y'

    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.university_program_course_id = upcs.university_program_course_id AND upc.is_active = 'y'
    JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id
    JOIN adm_client_settings_value as csv on csv.client_id = up.client_id
    WHERE
    c.`term_id` = var_term_id and c.client_id = @client_id
    GROUP by c.mst_courses_id HAVING num_attach_program >1
    
) as t1
    
JOIN(
        
    SELECT
    c.id
    ,c.mst_courses_id
    ,c.title
    ,up.name
    ,up.academic_struct_id
    
    ,mc.section_create_methode
    ,up.client_id
   
    FROM
    `courses` as c
    JOIN adm_mst_courses as mc on c.mst_courses_id = mc.mst_courses_id
    JOIN adm_trn_term as t on t.term_id = c.term_id

    JOIN adm_mst_program AS p
    ON
    t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id

    join adm_mst_university_program_course_semester as upcs
    ON
    upcs.program_id = p.program_id AND upcs.is_active = 'y'

    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    and upc.university_program_course_id = upcs.university_program_course_id 
    AND upc.is_active = 'y'

    JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id
    
    WHERE
    c.`term_id` = var_term_id and c.client_id = @client_id
    ) as t2 on t2.mst_courses_id = t1.mst_courses_id 
    and t2.section_create_methode = 's' and t1.section_create_method = 'by_program_name'
 ) as t4 GROUP BY t4.name) as t5
    LEFT JOIN adm_mst_section as sss on sss.name = t5.name
   where sss.section_id is null;





 

INSERT INTO `adm_trn_course_user`(`client_id`, `course_id`, `section_id`, `term_id`,`created_by`)
SELECT
t4.*
FROM(
 SELECT @client_id as client_id,t3.id,t3.section_id_defult as section_id,var_term_id as term_id,@client_id as created_by

from
(
select c.id
,t1.mst_courses_id as t1_mst_courses_id
,s.section_id as section_id_defult
,up.name
,sss.section_id
FROM courses as c
JOIN adm_mst_courses as mc on c.mst_courses_id = mc.mst_courses_id
JOIN adm_trn_term as t on t.term_id = c.term_id

JOIN adm_mst_program AS p
ON
t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id

join adm_mst_university_program_course_semester as upcs
ON
upcs.program_id = p.program_id AND upcs.is_active = 'y'

JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
and upc.university_program_course_id = upcs.university_program_course_id 
AND upc.is_active = 'y'


JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id
JOIN adm_client_settings_value as csv on csv.client_id = up.client_id
JOIN adm_mst_section as s on s.is_default = 'y' and s.client_id =@client_id and 1=1
LEFT JOIN
(
SELECT
    c.id
    ,c.mst_courses_id
    ,c.title
    ,up.name
   
    ,mc.section_create_methode

    ,up.client_id
    ,COUNT(c.mst_courses_id) as num_attach_program
FROM
    `courses` as c
    JOIN adm_mst_courses as mc on c.mst_courses_id = mc.mst_courses_id
    JOIN adm_trn_term as t on t.term_id = c.term_id
    
    JOIN adm_mst_program AS p
    ON
    t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id

    join adm_mst_university_program_course_semester as upcs
    ON
    upcs.program_id = p.program_id AND upcs.is_active = 'y'

    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.university_program_course_id = upcs.university_program_course_id AND upc.is_active = 'y'

    JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id
 
    JOIN adm_client_settings_value as csv on csv.client_id = up.client_id
    
WHERE
    c.`term_id` = var_term_id and c.client_id = @client_id
     and csv.section_create_method ='by_program_name'
    GROUP by c.mst_courses_id  HAVING num_attach_program > 1 
    and section_create_methode='s' ) as t1 on t1.mst_courses_id = c.mst_courses_id
LEFT JOIN adm_mst_section as sss on sss.name = up.name
where c.client_id = @client_id and c.term_id = var_term_id 
and csv.section_create_method != 'by_program_with_section'
    ) as t3) as t4
    left JOIN adm_trn_course_user as cu on cu.client_id = t4.client_id 
    and cu.section_id = t4.section_id 
    and cu.term_id = t4.term_id 
    AND cu.course_id = t4.id
    where cu.course_user_id is null;





/*program with section course*/

INSERT INTO `adm_trn_course_user`(`client_id`, `course_id`,`university_program_id`, `section_id`, `term_id`,`created_by`)

SELECT
t4.*
FROM(
 SELECT @client_id as client_id,t3.id,t3.university_program_id,t3.section_id_defult as section_id,var_term_id as term_id,@client_id as created_by

from
(

select c.id
,s.section_id as section_id_defult
,up.university_program_id    
,up.name

FROM courses as c
JOIN adm_mst_courses as mc on c.mst_courses_id = mc.mst_courses_id
JOIN adm_trn_term as t on t.term_id = c.term_id

JOIN adm_mst_program AS p
ON
t.semester_type_id = p.semester_type_id AND t.client_id = p.client_id

join adm_mst_university_program_course_semester as upcs
ON
upcs.program_id = p.program_id AND upcs.is_active = 'y'

JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
and upc.university_program_course_id = upcs.university_program_course_id 
AND upc.is_active = 'y'


JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id
JOIN adm_client_settings_value as csv on csv.client_id = up.client_id

JOIN adm_mst_section as s on  s.manual_order <= upcs.no_of_section AND s.client_id =@client_id and 1=1

where c.client_id = @client_id and c.term_id = var_term_id
and csv.section_create_method = 'by_program_with_section'
ORDER by c.id,s.section_id
) as t3) as t4
    left JOIN adm_trn_course_user as cu on cu.client_id = t4.client_id 
    and cu.section_id = t4.section_id 
    and cu.university_program_id = t4.university_program_id
    and cu.term_id = t4.term_id 
    AND cu.course_id = t4.id
    where cu.course_user_id is null;






INSERT INTO `adm_mst_result_formate_marks_divition`(`result_formate_header_id`, `course_id`, `marks_from`, `marks_to`, `name`, `credit`, `description`, `client_id`, `created_by`) 

SELECT
    rfmd_1.result_formate_header_id,
    c.id,
    rfmd_1.marks_from,
    rfmd_1.marks_to,
    rfmd_1.name,
    rfmd_1.credit,
    rfmd_1.description,
    rfmd_1.client_id,
    c.created_by
FROM
    `courses` AS c
LEFT JOIN adm_mst_result_formate_marks_divition AS rfmd
ON
    c.id = rfmd.course_id
LEFT JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = c.mst_courses_id AND mc.result_formate_header_id IS NOT NULL
LEFT JOIN adm_mst_result_formate_marks_divition AS rfmd_1
ON
    rfmd_1.result_formate_header_id = mc.result_formate_header_id AND rfmd_1.course_id IS NULL
WHERE
    c.`term_id` = var_term_id AND rfmd.course_id IS NULL AND mc.mst_courses_id IS NOT NULL
  ORDER by c.id,rfmd_1.marks_from,rfmd_1.marks_to;    




INSERT INTO `adm_tran_course_structure`( `course_template_id`, `course_id`, `is_share_is_unique`, `section_id`, `copy_from_course_id`, `parent_course_structure_id`, `title`, `description`, `estimated_hour`, `is_active`, `ordering`,  `created_by`, `copy_from_course_structure_id`)

SELECT
    -- c.id,c.mst_courses_id,t.term_id,t.referral_term_id
    -- ,t1.term_id as pre_term_id,c1.id as pre_id
   
    cs.`course_template_id`,

     c.id as course_id,
    cs.`is_share_is_unique`,
    cs.`section_id`,
    cs.`copy_from_course_id`,
    cs.`parent_course_structure_id`,
    cs.`title`,
    cs.`description`,
    cs.`estimated_hour`,
    cs.`is_active`,
    cs.`ordering`,
    cs.`created_by`,

    cs.`course_structure_id` as copy_from_course_structure_id
   
FROM
    courses AS c
JOIN adm_trn_term AS t
ON
    t.term_id = c.term_id
JOIN adm_trn_term AS t1
ON
    t1.term_id = t.referral_term_id
JOIN courses AS c1
ON
    c1.mst_courses_id = c.mst_courses_id
    -- AND t1.term_id = c1.term_id
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c1.id  
LEFT JOIN adm_tran_course_structure as cs1 on cs1.course_id =c.id    
    
WHERE
    t.term_id = var_term_id and cs1.course_structure_id is null;



UPDATE 

    courses AS c
JOIN adm_trn_term AS t
ON
    t.term_id = c.term_id
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c.id 
JOIN adm_tran_course_structure as cs_p on cs_p.copy_from_course_structure_id = cs.parent_course_structure_id  
 set cs.parent_course_structure_id = cs_p.course_structure_id 
WHERE
    t.term_id = var_term_id;





INSERT INTO `adm_tran_course_structure_content_session`(
    `course_structure_id`,
    `copy_course_structure_content_session_id`,
    `course_content_id`,
    `session_id`,
    `term_id`,
    `is_share_is_unique`,
    `section_id`,
    `ordering`,
    `is_recent`,
    `is_first_content`,
    `created_by`
)
SELECT
    cs.`course_structure_id`,
    cscs.`copy_course_structure_content_session_id`,
    cscs.`course_content_id`,
    cscs.`session_id`,
    c.`term_id`,
    cscs.`is_share_is_unique`,
    cscs.`section_id`,
    cscs.`ordering`,
    cscs.`is_recent`,
    cscs.`is_first_content`,
    cscs.`created_by`
FROM
    courses AS c
JOIN adm_trn_term AS t
ON
    t.term_id = c.term_id
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c.id
JOIN adm_tran_course_structure_content_session AS cscs
ON
    cscs.course_structure_id = cs.copy_from_course_structure_id AND cscs.is_first_content = 'y'
LEFT JOIN adm_tran_course_structure_content_session AS cscs_h
ON
    cscs_h.course_structure_id = cs.course_structure_id
WHERE
    t.term_id = var_term_id AND cscs_h.course_structure_id IS NULL 


END