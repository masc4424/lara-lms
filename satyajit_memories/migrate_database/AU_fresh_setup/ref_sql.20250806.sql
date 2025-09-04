1.ums to lms update erp_id for school 
====================================  


    UPDATE `adm_tran_academic_struct` AS acs
JOIN 
    (
    SELECT
        iusd.erp_school_id,
        iusd.school_code,
        iusd.school_name
    FROM
        `intregated_ums_student_details` AS iusd
    GROUP BY
        iusd.`erp_school_id`,
        iusd.`school_code`,
        iusd.`school_name`
) AS t1

ON
    t1.school_code = acs.code
    SET acs.erp_id = t1.erp_school_id
WHERE
    acs.`academic_type_id` = 1 AND acs.client_id = 76;


2.new school add from ums to lms
================================
INSERT INTO `adm_tran_academic_struct`( `academic_type_id`, `academic_group_id`, `parent_academic_struct_id`, `depth`, `client_id`, `code`, `name`, `created_by`,`erp_id`)
SELECT
   1 as `academic_type_id`, 1 as `academic_group_id`, 2 as`parent_academic_struct_id`,3 as `depth`,76 as `client_id`, t1.school_code as `code`, t1.school_code as `name`,76 as `created_by`,t1.erp_school_id as `erp_id`
  FROM
    (
    SELECT
        iusd.erp_school_id,
        iusd.school_code,
        iusd.school_name
    FROM
        `intregated_ums_student_details` AS iusd
    GROUP BY
        iusd.`erp_school_id`,
        iusd.`school_code`,
        iusd.`school_name`
) AS t1
 left JOIN `adm_tran_academic_struct` AS acs

ON
    t1.school_code = acs.code
  
WHERE
    acs.`academic_type_id` = 1 AND acs.client_id = 76 and acs.academic_struct_id is null;



department insert
==================
INSERT INTO `adm_tran_academic_struct`( `academic_type_id`, `academic_group_id`, `parent_academic_struct_id`, `depth`, `client_id`, `code`, `name`, `created_by`,`erp_id`)
SELECT
    2 AS `academic_type_id`,
    1 AS `academic_group_id`,
    acs1.academic_struct_id AS `parent_academic_struct_id`,
    4 AS `depth`,
    76 AS `client_id`,
    'NA' AS `code`,
    t1.department_name AS `name`,
    76 AS `created_by`,
    t1.erp_department_id AS `erp_id`
    
 from (
    SELECT
        iusd.`erp_school_id`,
        iusd.`erp_department_id`,
        iusd.department_name,
        iusd.school_name
    FROM
        `intregated_ums_student_details` AS iusd
    GROUP BY
        iusd.`erp_department_id`,
        iusd.department_name
) AS t1
JOIN adm_tran_academic_struct AS acs1
ON
    acs1.erp_id = t1.`erp_school_id` AND acs1.academic_type_id = 1
LEFT JOIN adm_tran_academic_struct AS acs
ON
    acs.erp_id = t1.erp_department_id AND acs.academic_type_id = 2 AND acs.client_id = 76
where
    acs.academic_struct_id is null and acs.client_id =76 and acs.academic_type_id = 2;






UMS to lms program transfer
============================

INSERT INTO `adm_mst_university_program`(

    `name`,
    `code`,
    `duration`,
    `client_id`,
    `academic_group_id`,
    `academic_struct_id`,
    `degree_type_id`,
    `award_id`,
    `description`,
    `created_by`,
    `erp_id`
)

SELECT
    iupl.program_name as `name`,
    iupl.program_code as `code`,
    iupl.total_semester as duration,
  	76 as client_id,
    1 as academic_group_id, 
    acs.academic_struct_id,
    dt.degree_type_id,
    null as `award_id`,
    null as `description`,
    76 `created_by`,
    iupl.ERP_program_id as erp_id
FROM
    `intregated_ums_program_list` as iupl
    JOIN adm_tran_academic_struct as acs on acs.erp_id=iupl.ERP_department_id
    LEFT JOIN adm_mst_degree_type as dt on dt.name = iupl.degree_type
    LEFT JOIN adm_mst_university_program as up on up.erp_id = iupl.ERP_program_id
    where up.university_program_id is null;



    =====================
    INSERT INTO `adm_mst_university_program`(

    `name`,
    `code`,
    `duration`,
    `client_id`,
    `academic_group_id`,
    `academic_struct_id`,
    `degree_type_id`,
    `award_id`,
    `created_by`,
    `erp_id`
)
SELECT

    t1.programme_name as `name`,
    t1.programme_code as `code`,
    0 `duration`,
    76 as `client_id`,
    1 as `academic_group_id`,
    acs.academic_struct_id as `academic_struct_id`,
    0 as `degree_type_id`,
    0 as `award_id`,
    76 as `created_by`,
    t1.erp_program_id as `erp_id`
    
FROM
(
SELECT
        iusd.`erp_school_id`,
        iusd.school_name,
        iusd.`erp_department_id`,
        iusd.department_name,
        iusd.erp_program_id,
        iusd.programme_code,
        iusd.programme_name
       
    FROM
        `intregated_ums_student_details` AS iusd
    GROUP BY
        iusd.erp_program_id,
        iusd.programme_code,
        iusd.programme_name
    ) as t1
    JOIN adm_tran_academic_struct as acs on acs.erp_id = t1.erp_department_id and acs.academic_type_id=2
    left JOIN adm_mst_university_program as up on up.erp_id = t1.erp_program_id and up.code = t1.programme_code and acs.academic_struct_id = up.academic_struct_id AND up.client_id = 76
    WHERE
    up.university_program_id is null;



/*====== student details ============*/

INSERT INTO `adm_mst_course_type`(
    `name`,
    `slag`,
    `client_id`,
    `created_by`,
    `erp_id`
)
SELECT
    sd.`category_abbrevation` AS name,
    sd.`course category` AS slag,
    76 as client_id,
    76 as created_by,
    sd.`erp_course_type_id` as erp_id
FROM
    `intregated_ums_student_details` AS sd
GROUP BY
    sd.`category_abbrevation`,
    sd.`erp_course_type_id`;




/*========== ums to course transfer =================*/
INSERT INTO`adm_mst_courses`(
   `client_id`,
   `academic_struct_id`,
   `department_id`,
   `course_template_header_id`,
   `language_id`,
   `course_code`,
   `title`,
   `course_name`,
   `name`,
   `short_detail`,
   `detail`,
   `course_credits`,
   `is_elective_course`,
   `course_type_id`,
   `course_category_id`,
    award_id,
   `result_formate_header_id`,
   `erp_id`,
   `batch_year`
)

SELECT
    76 AS`client_id`,
    2 AS`academic_struct_id`,
    acs.academic_struct_id AS`department_id`,
    1 AS`course_template_header_id`,
    1 AS`language_id`,
    iusd.course_code AS`course_code`,
    iusd.course_name AS`title`,
    iusd.course_name AS`course_name`,
    iusd.course_name AS`NAME`,
    iusd.course_name AS`short_detail`,
    iusd.course_name AS`detail`,
    0 AS`course_credits`,
    iusd.is_electrive AS`is_elective_course`,
    ct.`course_type_id`,
    cc.`course_category_id`,
    aw.`award_id`AS award_id,
    1 AS`result_formate_header_id`,
    iusd.erp_paper_id AS`erp_id`,
    iusd.batch_year AS`batch_year`
FROM
   `intregated_ums_student_details`AS iusd
JOIN adm_mst_course_type AS ct
ON
    ct.erp_id = iusd.erp_course_type_id
JOIN adm_mst_course_categories AS cc
ON
    cc.erp_id = iusd.course_type
JOIN adm_mst_award AS aw
ON
    aw.award_id = iusd.program_level_lms_id
JOIN adm_tran_academic_struct AS acs
ON
    acs.erp_id = iusd.erp_department_id
LEFT JOIN  adm_mst_courses as mc on mc.erp_id = iusd.erp_paper_id
WHERE mc.mst_courses_id is null
GROUP BY
    iusd.course_code,
   iusd.`erp_paper_id`;




/*=================== university program course =================*/

INSERT INTO `adm_mst_university_program_course`( `university_program_id`, `mst_courses_id`,  `client_id`, `is_mandatory`,  `created_by`)



SELECT
    up.university_program_id,
    mc.mst_courses_id,
    76 as client_id,
    mc.is_elective_course,
    76 as created_by
    
    
FROM
    `intregated_ums_student_details` AS iusd
    JOIN adm_mst_courses as mc on mc.erp_id = iusd.erp_paper_id
    JOIN adm_mst_university_program as up on up.erp_id = iusd.erp_program_id
    LEFT JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.university_program_id = up.university_program_id
    WHERE upc.university_program_course_id is null
GROUP BY
    iusd.program_level_lms_id,
    iusd.erp_program_id,
    iusd.erp_paper_id;

/*university course semester*/    



/*Section create*/
INSERT INTO `adm_mst_section`( `client_id`, `academic_struct_id`, `name`, `manual_order`,  `created_by`, `erp_id`,description)

SELECT 
    76 as client_id,
    2 as academic_struct_id,
    iusd.section,
    ROW_NUMBER() OVER (ORDER BY iusd.section) AS order_no,  
    76 as  created_by,
    iusd.erp_section_id,
    iusd.section as description
    
FROM  
    intregated_ums_student_details AS iusd
    LEFT JOIN adm_mst_section as s on s.erp_id = iusd.erp_section_id
WHERE  
    iusd.erp_section_id IS NOT NULL  
    AND iusd.erp_section_id > 0
    and s.section_id is null
GROUP BY  
    iusd.erp_section_id, iusd.section  
ORDER BY  
    order_no;



/*Update number of section in university course semester*/

-- SELECT upcs.*  
-- FROM adm_mst_university_program_course_semester as upcs
UPDATE adm_mst_university_program_course_semester as upcs

JOIN(

SELECT
    upcs.university_program_course_semester_id,
    up.name,
    up.university_program_id,
    COUNT(t1.erp_section_id) AS num_section
FROM
    (
    SELECT
        program_level_lms_id,
        `programme_name`,
        `semester`,
        `erp_section_id`,
        `section`,
        batch_year,
        erp_program_id,
        
        erp_paper_id
    FROM
        `intregated_ums_student_details`
    WHERE
        erp_section_id IS NOT NULL AND erp_section_id > 0
    GROUP BY
        program_level_lms_id,
        `erp_program_id`,
        `semester`,
        batch_year,
        erp_paper_id,
        `erp_section_id`
    ORDER BY
        erp_program_id,
        semester,
        program_level_lms_id,
        batch_year,
        erp_paper_id,
        erp_section_id

) AS t1
JOIN adm_mst_program as p on p.erp_id=t1.semester
JOIN adm_mst_courses as mc on mc.erp_id = t1.erp_paper_id
JOIN adm_mst_university_program as up on up.erp_id = t1.erp_program_id
JOIN adm_mst_university_program_course as upc on upc.university_program_id=up.university_program_id and upc.mst_courses_id=mc.mst_courses_id
JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id =upc.university_program_course_id and upcs.program_id = p.program_id
GROUP BY
    t1.erp_program_id,
    t1.semester,

        t1.batch_year,
        t1.erp_paper_id  
-- ORDER BY `num_section` DESC,up.university_program_id DESC;
    ) as t2 ON t2.university_program_course_semester_id = upcs.university_program_course_semester_id
   set upcs.no_of_section =t2.num_section;




/*Insert student program*/
INSERT INTO `adm_tran_program_student`(
    `academic_struct_id`,
    `university_program_id`,
    `user_id`,
    `term_id`,
    `program_id`,
    `section_id`,
    `client_id`,
    `created_by`
)

SELECT
   up.academic_struct_id as `academic_struct_id`,
    up.university_program_id as `university_program_id`,
   u.id as `user_id`,
    8 as `term_id`,
   p.program_id as `program_id`,
    s.section_id as `section_id`,
    76 as `client_id`,
    76 as `created_by`
    -- iusd.erp_section_id
    -- COUNT(DISTINCT iusd.email)
FROM
    users AS u
JOIN `intregated_ums_student_details` AS iusd
ON
    u.email = iusd.email AND u.identification_number = iusd.registration_no AND client_id = 76
JOIN adm_mst_program as p on p.erp_id = iusd.semester 
JOIN adm_mst_section as s on s.erp_id = iusd.erp_section_id
JOIN adm_mst_university_program as up on up.erp_id =iusd.erp_program_id

GROUP BY
    iusd.semester,
    u.email;



/*export student import data*/
SELECT
DISTINCT iusd.email,  
iusd.student_first_name as `First name`,
iusd.student_middle_name as `Middle name`,
iusd.student_last_name as `Last name`,
if(iusd.`Gender`='f','Female','Male') as Gender, 
 
iusd.mobile as `Mobile`,
iusd.date_of_birth as `dob`,
iusd.programme_name as `Program`,
'2025 Odd Semester' as 
 `Admission Term`,
p.name as `Semester`,
iusd.section as `Section`,
iusd.registration_no as `Identification Number`,
'AKC Campus (Barasat)' as `Account`


FROM
    `intregated_ums_student_details` as iusd
     JOIN adm_mst_program as p on p.erp_id = iusd.semester
    LEFT JOIN users as u on u.email = iusd.email 
    where u.id is null and iusd.email != '';


/*export teacher data formate*/
        SELECT iufa.employee_name, if(iufa.gender='f','Female','Male') as gender, iufa.`office_email`, iufa.mobile, iufa.Date_of_birth, 'Teacher' as role, iufa.employee_id, 'AKC Campus (Barasat)' as account FROM `intregated_ums_faculty_alocation` AS iufa LEFT JOIN users AS u ON u.email = iufa.office_email WHERE u.id IS NULL GROUP BY iufa.office_email;    



/*Insert course user*/
INSERT INTO `adm_trn_course_user`( `client_id`, `course_id`, `section_id`, `term_id`, `user_id`, `university_program_id`, `created_by`)

select
t.`client_id`, t.`course_id`, t.`section_id`, t.`term_id`, t3.`id` as user_id, t.`university_program_id`, t.`created_by`
FROM
(
SELECT
    cu.client_id,
    cu.term_id,
    cu.university_program_id,
    cu.created_by,
    cu.course_user_id,
    
    cu.course_id,
    cu.user_id,
    cu.section_id,
    mc.erp_id,
    u.email
FROM
    `adm_trn_course_user` AS cu
JOIN courses AS c
ON
    c.id = cu.course_id
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = c.mst_courses_id
JOIN users AS u
ON
    u.id = cu.user_id
WHERE
    cu.client_id = 76 and cu.term_id=8 AND cu.user_id IS NOT NULL) as t
    
    
    JOIN(
    
SELECT iufa.office_email,u.id,iufa.ERP_paper_id FROM intregated_ums_faculty_alocation as iufa
left JOIN(
SELECT
    cu.course_user_id,
    cu.course_id,
    cu.user_id,
    u.email,
    cu.section_id,
    mc.erp_id
FROM
    `adm_trn_course_user` AS cu
JOIN courses AS c
ON
    c.id = cu.course_id
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = c.mst_courses_id
JOIN users AS u
ON
    u.id = cu.user_id
WHERE
    cu.client_id = 76 AND cu.user_id IS NOT NULL
    ) as t1 on t1.email= iufa.office_email and t1.erp_id = iufa.ERP_paper_id
    JOIN users as u on u.email = iufa.office_email    
    where t1.email is null
    GROUP BY iufa.office_email,iufa.ERP_paper_id
    
    ) as t3 on t3.ERP_paper_id = t.erp_id;
    