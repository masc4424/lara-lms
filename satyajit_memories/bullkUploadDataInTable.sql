BEGIN
 
SELECT bih.module_name into @module_name from adm_tran_bulk_import_details as bid 
JOIN adm_tran_bulk_import_header as bih 
on bih.bulk_import_header_id = bid.bulk_import_header_id
WHERE bid.rand_upload_lock = var_rand_upload_lock
GROUP by bid.bulk_import_header_id LIMIT 1;

 

CASE(@module_name)
WHEN 'staff' THEN
    
  INSERT INTO `users`(`fname`, `mname`, `lname`, `full_name`,username, `dob`, `mobile`
    , `email`, `password`, `role`,`user_type`,`client_id`,`last_login_role`
    ,academic_struct_id,last_login_auth_struct,`verified`
    ,`braintree_id`,`bulk_data_transfer_lock`,gender_id,gender,employee_id)

SELECT
    bid.c1 as fname
    ,bid.c2 as mname
    ,bid.c3 as lname
    ,concat(bid.c1,' ',if(bid.c2 is NOT null,bid.c2,' '),' ',if(bid.c3 is NOT null,bid.c3,' ')) as full_name
    ,concat(bid.c1,' ',if(bid.c2 is NOT null,bid.c2,' '),' ',if(bid.c3 is NOT null,bid.c3,' ')) as username
    ,bid.c7 as dob
    ,bid.c6 as mobile
    ,bid.c5 as email
    ,'$2y$10$PHd1TXxmuMJXOQHh5.zzdODe/oilJNEkSKJMs2W.j2XQpyesBkcY6' as password
    ,roles.id as role
    ,'op' as user_type
    ,bih.client_id as client_id
    ,roles.name as last_login_role
    ,acs.academic_struct_id
    ,acs.academic_struct_id
    
    ,0 as verified
    ,1 as braintree_id
    ,var_rand_upload_lock as bulk_data_transfer_lock
     ,g.gender_id as gender_id
    ,g.name as gender_name
    ,bid.c9
 
  
FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN users on users.id = bih.created_by

    left JOIN adm_tran_academic_struct as acs on acs.name = bid.c10 and acs.client_id = bih.client_id

    left JOIN adm_mst_gender as g on g.name = bid.c4 and g.client_id = users.client_id

    JOIN adm_trn_client_role as cr on cr.role_name = bid.c8
    JOIN roles on roles.client_role_id = cr.client_role_id
    and roles.client_id = bih.client_id 
 WHERE
     bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
SELECT  role,'App\\User' as model_type,u.id
FROM users as u 
WHERE u.bulk_data_transfer_lock = var_rand_upload_lock; 
    
  


INSERT INTO `adm_trn_academic_structure_user_role`(
    `academic_group_id`,
    `academic_struct_id`,
    `user_id`,
    `role_id`,
    `client_id`,
    `created_by`
)

SELECT  academic_group_id,academic_struct_id,id,role,client_id,client_id
FROM users
WHERE bulk_data_transfer_lock = var_rand_upload_lock; 
    
update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;     








WHEN 'teacher' THEN
    
    INSERT INTO `users`(`fname`, `mname`, `lname`, `full_name`,username, `dob`
        , `mobile`, `email`, `password`, `role`,`user_type`,`client_id`
        ,`last_login_role`,academic_struct_id,last_login_auth_struct
        ,`verified`,`braintree_id`,`bulk_data_transfer_lock`,gender_id,gender
        ,employee_id)

 

SELECT
    bid.c1 as fname
    ,bid.c2 as mname
    ,bid.c3 as lname
    ,concat(bid.c1,' ',if(bid.c2 is NOT null,bid.c2,' '),' ',if(bid.c3 is NOT null,bid.c3,' ')) as full_name
    ,concat(bid.c1,' ',if(bid.c2 is NOT null,bid.c2,' '),' ',if(bid.c3 is NOT null,bid.c3,' ')) as username
    ,bid.c7 as dob
    ,bid.c6 as mobile
    ,bid.c5 as email


    ,'$2y$10$PHd1TXxmuMJXOQHh5.zzdODe/oilJNEkSKJMs2W.j2XQpyesBkcY6' as password
    ,roles.id as role
    ,'t' as user_type
    ,bih.client_id as client_id
    ,roles.name as last_login_role
    ,acs.academic_struct_id
    ,acs.academic_struct_id
  
    ,0 as verified
    ,1 as braintree_id
    ,var_rand_upload_lock as bulk_data_transfer_lock

    ,g.gender_id as gender_id
    ,g.name as gender_name
    ,bid.c8

  
FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN users on users.id = bih.created_by

    left JOIN adm_tran_academic_struct as acs on acs.name = bid.c10 and acs.client_id = bih.client_id


    left JOIN adm_mst_gender as g on g.name = bid.c4 and g.client_id = users.client_id

    JOIN adm_trn_client_role as cr on cr.role_name = bid.c9
    JOIN roles on roles.client_role_id = cr.client_role_id
    and roles.client_id = bih.client_id
WHERE
    bid.rand_upload_lock = var_rand_upload_lock;


    INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
    SELECT  role,'App\\User' as model_type,u.id
    FROM users as u 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock; 






INSERT INTO `adm_trn_academic_structure_user_role`(
    `academic_group_id`,
    `academic_struct_id`,
    `user_id`,
    `role_id`,
    `client_id`,
    `created_by`
)

SELECT  academic_group_id,academic_struct_id,id,role,client_id,client_id
FROM users
WHERE bulk_data_transfer_lock = var_rand_upload_lock; 


    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 






WHEN 'student' THEN
    
    INSERT INTO `users`(`identification_number`,`fname`, `mname`, `lname`, `full_name`,username, `dob`, `mobile`, `email`, `password`, `role`,`user_type`,`client_id`,`last_login_role`,academic_struct_id,last_login_auth_struct,academic_group_id,`verified`,`braintree_id`,`bulk_data_transfer_lock`,gender_id,gender)

 

SELECT
    bid.c12
    ,bid.c1 as fname
    ,bid.c2 as mname
    ,bid.c3 as lname
    ,concat(bid.c1,' ',if(bid.c2 is NOT null,bid.c2,' '),' ',if(bid.c3 is NOT null,bid.c3,' ')) as full_name
    ,concat(bid.c1,' ',if(bid.c2 is NOT null,bid.c2,' '),' ',if(bid.c3 is NOT null,bid.c3,' ')) as username
    ,bid.c7 as dob
    ,bid.c6 as mobile
    ,bid.c5 as email
    ,'$2y$10$PHd1TXxmuMJXOQHh5.zzdODe/oilJNEkSKJMs2W.j2XQpyesBkcY6' as password
    ,roles.id as role
    ,'s' as user_type
    ,bih.client_id as client_id
    ,roles.name as last_login_role
   ,if(ast.academic_struct_id,ast.academic_struct_id,up.academic_struct_id)
    as academic_struct_id
    ,if(ast.academic_struct_id,ast.academic_struct_id,up.academic_struct_id) as last_login_auth_struct
    ,bih.academic_group_id

    ,0 as verified
    ,1 as braintree_id

    ,var_rand_upload_lock as bulk_data_transfer_lock
    ,g.gender_id as gender_id
    ,g.name as gender_name

  
FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN users on users.id = bih.created_by
    JOIN adm_mst_university_program as up on up.name = bid.c8 and up.client_id = bih.client_id
    left JOIN adm_mst_gender as g on g.name = bid.c4 and g.client_id = users.client_id

    JOIN roles on  roles.client_id = bih.client_id and roles.is_dafult_student_role = 'y'

    left JOIN adm_tran_academic_struct as ast on  ast.client_id = bih.client_id and ast.name = bid.c13

WHERE
    bid.rand_upload_lock = var_rand_upload_lock;


    INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
    SELECT  role,'App\\User' as model_type,u.id
    FROM users as u 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock;


INSERT INTO `adm_trn_academic_structure_user_role`(
    `academic_group_id`,
    `academic_struct_id`,
    `user_id`,
    `role_id`,
    `client_id`,
    `created_by`
)

SELECT  academic_group_id,academic_struct_id,id,role,client_id,client_id
FROM users
WHERE bulk_data_transfer_lock = var_rand_upload_lock;


    
update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 





SELECT

   @var_total_student := COUNT(u.id) as total_student 
FROM
    `adm_user_generate_id` as ug
    JOIN users as u
 on 1=1 and 
u.bulk_data_transfer_lock=var_rand_upload_lock
    WHERE `is_active` = 'y';

 



update adm_user_generate_id  as t1

    set t1.last_student_id = t1.last_student_id+@var_total_student 
    where t1.is_active ='y';

 















    INSERT INTO `adm_student`(`user_id`, `system_generte_id`) 

    SELECT  u.id as user_id,concat('STU-up-',LPAD(u.id, 8, '0')) as system_genated_id
    FROM users as u 

    LEFT JOIN adm_student on adm_student.user_id = u.id 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock 
    and adm_student.student_id is null;


    /*having single section*/
    INSERT INTO `adm_tran_program_student`( `university_program_id`
        , `user_id`, `term_id`,`academic_struct_id`, `client_id`
        , `is_active`, `created_by`,`program_id`,`section_id`,section_id_2,section_id_3)
    select t1.university_program_id 
    ,t1.user_id
    ,t1.term_id
    ,t1.academic_struct_id
    ,t1.client_id
    ,t1.is_active
    ,t1.created_by
    ,t1.program_id
    ,t1.section_id
    ,t1.section_id_2
    ,t1.section_id_3

    FROM
    (
    SELECT 
    p.university_program_id as university_program_id 
    ,u.`id` as user_id
    ,t.term_id as term_id
    ,bih.client_id as client_id
    ,p.academic_struct_id as academic_struct_id
    ,'y' as is_active
    ,bih.client_id as created_by
    ,mp.program_id
    ,ms.section_id
    ,ms1.section_id as section_id_2
    ,ms2.section_id as section_id_3
    ,count(bid.bulk_import_details_id) as num_bulk_import_details_id

    FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    join users as u on u.bulk_data_transfer_lock = bid.rand_upload_lock and u.email = bid.c5
    JOIN adm_mst_university_program as p on p.client_id = bih.client_id AND p.name = bid.c8
    JOIN adm_trn_term t on t.client_id = bih.client_id and t.term_name = bid.c9
    JOIN adm_mst_program as mp on mp.name = bid.c10 and mp.client_id = bih.client_id
    Left JOIN adm_mst_section as ms on ms.name=bid.c11 and ms.client_id = bih.client_id
    Left JOIN adm_mst_section as ms1 on ms1.name=bid.c15 and ms.client_id = bih.client_id
    Left JOIN adm_mst_section as ms2 on ms2.name=bid.c16 and ms.client_id = bih.client_id
    
    WHERE bid.rand_upload_lock = var_rand_upload_lock 
    group by bid.bulk_import_details_id   
    having num_bulk_import_details_id=1
    ) as t1
    LEFT JOIN adm_tran_program_student as ps on ps.university_program_id=t1.university_program_id 
    and ps.user_id = t1.user_id and ps.term_id = t1.term_id
    where ps.program_student_id is null; 


/*Having same account structure section*/
INSERT INTO `adm_tran_program_student`( `university_program_id`
    , `user_id`, `term_id`,`academic_struct_id`, `client_id`
    , `is_active`, `created_by`,`program_id`,`section_id`,section_id_2,section_id_3)
select t1.university_program_id 
,t1.user_id
,t1.term_id
,t1.academic_struct_id
,t1.client_id
,t1.is_active
,t1.created_by
,t1.program_id
,t1.section_id
,t1.section_id_2
,t1.section_id_3

FROM
(
SELECT 
p.university_program_id as university_program_id 
,u.`id` as user_id
,t.term_id as term_id
,bih.client_id as client_id
,p.academic_struct_id as academic_struct_id
,'y' as is_active
,bih.client_id as created_by
,mp.program_id
,ms.section_id
,ms1.section_id as section_id_2
,ms2.section_id as section_id_3
,count(bid.bulk_import_details_id) as num_bulk_import_details_id

FROM
`adm_tran_bulk_import_details` as bid
JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
join users as u on u.bulk_data_transfer_lock = bid.rand_upload_lock and u.email = bid.c5
JOIN adm_mst_university_program as p on p.client_id = bih.client_id AND p.name = bid.c8
JOIN adm_trn_term t on t.client_id = bih.client_id and t.term_name = bid.c9
JOIN adm_mst_program as mp on mp.name = bid.c10 and mp.client_id = bih.client_id

JOIN 
adm_tran_academic_struct AS acs 
ON acs.name = bid.c13
JOIN 
adm_mst_section AS ms 
ON ms.academic_struct_id = acs.academic_struct_id 
AND ms.name = bid.c11

Left JOIN adm_mst_section as ms1 on ms1.name=bid.c15 and ms.client_id = bih.client_id
Left JOIN adm_mst_section as ms2 on ms2.name=bid.c16 and ms.client_id = bih.client_id

WHERE bid.rand_upload_lock = var_rand_upload_lock 
group by bid.bulk_import_details_id   
having num_bulk_import_details_id=1
) as t1
LEFT JOIN adm_tran_program_student as ps on ps.university_program_id=t1.university_program_id 
and ps.user_id = t1.user_id and ps.term_id = t1.term_id
where ps.program_student_id is null; 









/*Having single account*/

select t1.academic_struct_id into @unique_account_struct_id from
(
SELECT 
p.university_program_id as university_program_id 
,u.`id` as user_id
,t.term_id as term_id
,bih.client_id as client_id
,mp.program_id
,acs.academic_struct_id 



FROM
`adm_tran_bulk_import_details` as bid
JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
join users as u on u.bulk_data_transfer_lock = bid.rand_upload_lock and u.email = bid.c5
JOIN adm_mst_university_program as p on p.client_id = bih.client_id AND p.name = bid.c8
JOIN adm_trn_term t on t.client_id = bih.client_id and t.term_name = bid.c9
JOIN adm_mst_program as mp on mp.name = bid.c10 and mp.client_id = bih.client_id
JOIN 
adm_tran_academic_struct AS acs 
ON acs.name = bid.c13
LEFT JOIN adm_tran_program_student as ps on ps.university_program_id=p.university_program_id 
and ps.user_id = u.id and ps.term_id = t.term_id
WHERE bid.rand_upload_lock = var_rand_upload_lock and ps.program_student_id is null
group by acs.academic_struct_id
LIMIT 1
) as t1;


drop table if exists temp_child_relation ;
CREATE TEMPORARY TABLE temp_child_relation
 
WITH RECURSIVE ParentHierarchy AS (
    SELECT academic_struct_id,parent_academic_struct_id
    FROM adm_tran_academic_struct
    WHERE academic_struct_id = @unique_account_struct_id
    UNION ALL
    SELECT t.academic_struct_id,t.parent_academic_struct_id
    FROM adm_tran_academic_struct as t
    INNER JOIN ParentHierarchy ph ON ph.parent_academic_struct_id = t.academic_struct_id
)
SELECT * FROM ParentHierarchy; 


  




INSERT INTO `adm_tran_program_student`( `university_program_id`
    , `user_id`, `term_id`,`academic_struct_id`, `client_id`
    , `is_active`, `created_by`,`program_id`,`section_id`,section_id_2,section_id_3)
select t1.university_program_id 
,t1.user_id
,t1.term_id
,t1.academic_struct_id
,t1.client_id
,t1.is_active
,t1.created_by
,t1.program_id
,t1.section_id
,t1.section_id_2
,t1.section_id_3

FROM
(
SELECT 
p.university_program_id as university_program_id 
,u.`id` as user_id
,t.term_id as term_id
,bih.client_id as client_id
,p.academic_struct_id as academic_struct_id
,'y' as is_active
,bih.client_id as created_by
,mp.program_id
,ms.section_id
,ms1.section_id as section_id_2
,ms2.section_id as section_id_3

FROM
`adm_tran_bulk_import_details` as bid
JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
join users as u on u.bulk_data_transfer_lock = bid.rand_upload_lock and u.email = bid.c5
JOIN adm_mst_university_program as p on p.client_id = bih.client_id AND p.name = bid.c8
JOIN adm_trn_term t on t.client_id = bih.client_id and t.term_name = bid.c9
JOIN adm_mst_program as mp on mp.name = bid.c10 and mp.client_id = bih.client_id
JOIN adm_mst_section as ms on ms.name=bid.c11 and ms.client_id = bih.client_id

JOIN ParentHierarchy on ParentHierarchy.academic_struct_id = ms.academic_struct_id

    

Left JOIN adm_mst_section as ms1 on ms1.name=bid.c15 and ms.client_id = bih.client_id
Left JOIN adm_mst_section as ms2 on ms2.name=bid.c16 and ms.client_id = bih.client_id

LEFT JOIN adm_tran_program_student as ps on ps.university_program_id=p.university_program_id 
and ps.user_id = u.id and ps.term_id = t.term_id
WHERE bid.rand_upload_lock = var_rand_upload_lock and ps.program_student_id is null

) as t1
LEFT JOIN adm_tran_program_student as ps on ps.university_program_id=t1.university_program_id 
and ps.user_id = t1.user_id and ps.term_id = t1.term_id
where ps.program_student_id is null; 






WHEN 'student_profile_bulk_data_modify' THEN

    UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_sync_student_profile_data as p on p.student_profile_data_id = bid.c71
    SET
      --  g.name = bid.c1,
       -- g.erp_id = bid.c2,

            p.class_roll_no = bid.c1,
            p.name = bid.c2,
            p.enrollment_no = bid.c3,
            p.rank = bid.c4,
            p.entrance_exam = bid.c5,
            p.registration_no = bid.c6,
            p.university_roll = bid.c7,
            p.lateral_entry = bid.c8,
            p.caste_name = bid.c9,
            p.pwd = bid.c10,
            p.course_name = bid.c11,
            p.core_subject_name = bid.c12,
            p.semester = bid.c13,
            p.mobile = bid.c14,
            p.email = bid.c15,
            p.class_roll_year = bid.c16,
            p.dob = bid.c17,
            p.fathers_name = bid.c18,
            p.fathers_occupation = bid.c19,
            p.mothers_name = bid.c20,
            p.mothers_occupation = bid.c21,
            p.parents_name = bid.c22,
            p.parents_mobile = bid.c23,
            p.parents_email = bid.c24,
            p.family_income = bid.c25,
            p.gender = bid.c26,
            p.gender_name = bid.c27,
            p.nationality_name = bid.c28,
            p.aadhar_card_no = bid.c29,
            p.religion_name = bid.c30,
            p.blood_group = bid.c31,
            p.domicle_state_name = bid.c32,
            p.perm_address = bid.c33,
            p.perm_country_name = bid.c34,
            p.perm_state = bid.c35,
            p.perm_district = bid.c36,
            p.perm_ps = bid.c37,
            p.perm_po = bid.c38,
            p.perm_pincode = bid.c39,
            p.mail_as_permanent = bid.c40,
            p.mail_address = bid.c41,
            p.mail_country_name = bid.c42,
            p.mail_state = bid.c43,
            p.mail_district = bid.c44,
            p.mail_po = bid.c45,
            p.mail_ps = bid.c46,
            p.mail_pincode = bid.c47,
            p.breakIn_studies = bid.c48,
            p.breakIn_studies_reason = bid.c49,
            p.makaut_registered = bid.c50,
            p.other_university_name = bid.c51,
            p.course_type = bid.c52,
            p.allotted_branch = bid.c53,
            p.allotted_category = bid.c54,
            p.is_approved = bid.c55,
            p.is_form_submitted = bid.c56,
            p.hs_regn_no = bid.c57,
            p.application_id_1 = bid.c58,
            p.total_marks_ug = bid.c59,
            p.total_marks_class_10 = bid.c60,
            p.total_marks_class_12 = bid.c61,
            p.total_marks_diploma = bid.c62,
            p.marks_obtained_ug = bid.c63,
            p.marks_obtained_class_10 = bid.c64,
            p.marks_obtained_class_12 = bid.c65,
            p.marks_obtained_diploma = bid.c66,
            p.percentage_ug = bid.c67,
            p.percentage_class_10 = bid.c68,
            p.percentage_class_12 = bid.c69,
            p.percentage_diploma = bid.c70,
          --  p.updated_by = bid.client_id,

        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


  /*      UPDATE adm_sync_student_profile_data AS p
        JOIN (
            SELECT
                bih.client_id,
                bid.c1,  bid.c2,  bid.c3,  bid.c4,  bid.c5,  bid.c6,  bid.c7,  bid.c8,  bid.c9,
                bid.c10, bid.c11, bid.c12, bid.c13, bid.c14, bid.c15, bid.c16, bid.c17, bid.c18, bid.c19,
                bid.c20, bid.c21, bid.c22, bid.c23, bid.c24, bid.c25, bid.c26, bid.c27, bid.c28, bid.c29,
                bid.c30, bid.c31, bid.c32, bid.c33, bid.c34, bid.c35, bid.c36, bid.c37, bid.c38, bid.c39,
                bid.c40, bid.c41, bid.c42, bid.c43, bid.c44, bid.c45, bid.c46, bid.c47, bid.c48, bid.c49,
                bid.c50, bid.c51, bid.c52, bid.c53, bid.c54, bid.c55, bid.c56, bid.c57, bid.c58, bid.c59,
                bid.c60, bid.c61, bid.c62, bid.c63, bid.c64, bid.c65, bid.c66, bid.c67, bid.c68, bid.c69,
                bid.c70, bid.c71
            FROM `adm_tran_bulk_import_details` AS bid
            JOIN `adm_tran_bulk_import_header` AS bih
                ON bih.bulk_import_header_id = bid.bulk_import_header_id
            WHERE bid.rand_upload_lock = var_rand_upload_lock
              AND bid.is_active = 'y'
        ) AS t1
        ON p.student_profile_data_id = t1.c71
        SET
            p.class_roll_no = t1.c1,
            p.name = t1.c2,
            p.enrollment_no = t1.c3,
            p.rank = t1.c4,
            p.entrance_exam = t1.c5,
            p.registration_no = t1.c6,
            p.university_roll = t1.c7,
            p.lateral_entry = t1.c8,
            p.caste_name = t1.c9,
            p.pwd = t1.c10,
            p.course_name = t1.c11,
            p.core_subject_name = t1.c12,
            p.semester = t1.c13,
            p.mobile = t1.c14,
            p.email = t1.c15,
            p.class_roll_year = t1.c16,
            p.dob = t1.c17,
            p.fathers_name = t1.c18,
            p.fathers_occupation = t1.c19,
            p.mothers_name = t1.c20,
            p.mothers_occupation = t1.c21,
            p.parents_name = t1.c22,
            p.parents_mobile = t1.c23,
            p.parents_email = t1.c24,
            p.family_income = t1.c25,
            p.gender = t1.c26,
            p.gender_name = t1.c27,
            p.nationality_name = t1.c28,
            p.aadhar_card_no = t1.c29,
            p.religion_name = t1.c30,
            p.blood_group = t1.c31,
            p.domicle_state_name = t1.c32,
            p.perm_address = t1.c33,
            p.perm_country_name = t1.c34,
            p.perm_state = t1.c35,
            p.perm_district = t1.c36,
            p.perm_ps = t1.c37,
            p.perm_po = t1.c38,
            p.perm_pincode = t1.c39,
            p.mail_as_permanent = t1.c40,
            p.mail_address = t1.c41,
            p.mail_country_name = t1.c42,
            p.mail_state = t1.c43,
            p.mail_district = t1.c44,
            p.mail_po = t1.c45,
            p.mail_ps = t1.c46,
            p.mail_pincode = t1.c47,
            p.breakIn_studies = t1.c48,
            p.breakIn_studies_reason = t1.c49,
            p.makaut_registered = t1.c50,
            p.other_university_name = t1.c51,
            p.course_type = t1.c52,
            p.allotted_branch = t1.c53,
            p.allotted_category = t1.c54,
            p.is_approved = t1.c55,
            p.is_form_submitted = t1.c56,
            p.hs_regn_no = t1.c57,
            p.application_id_1 = t1.c58,
            p.total_marks_ug = t1.c59,
            p.total_marks_class_10 = t1.c60,
            p.total_marks_class_12 = t1.c61,
            p.total_marks_diploma = t1.c62,
            p.marks_obtained_ug = t1.c63,
            p.marks_obtained_class_10 = t1.c64,
            p.marks_obtained_class_12 = t1.c65,
            p.marks_obtained_diploma = t1.c66,
            p.percentage_ug = t1.c67,
            p.percentage_class_10 = t1.c68,
            p.percentage_class_12 = t1.c69,
            p.percentage_diploma = t1.c70,
            p.updated_by = t1.client_id;

            */


        -- DELETE gender records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_sync_student_profile_data as g on g.student_profile_data_id = bid.c71
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c72 = 'yes';



update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;



       


    WHEN 'program' THEN


    INSERT INTO `adm_mst_university_program`( `name`,`award_id`,`degree_type_id`,`code`,`duration`,`description`, `academic_group_id`,`academic_struct_id`,`client_id`,  `is_active`,`created_by`,`erp_id`)

SELECT
        t1.c1,
        t1.award_id,
        t1.degree_type_id,
        
        t1.c4,
        t1.program_id,
        t1.c6,
        t1.academic_group_id,
        t1.academic_struct_id,
        
        t1.client_id,
        t1.is_active,
        t1.created_by,
        t1.c8
    FROM(    
        
    SELECT
        bid.c1,
        aw.award_id,
        dt.degree_type_id,
        
        bid.c4,
        ppp.program_id,
        bid.c6,
        bih.academic_group_id,
        if(tas.academic_struct_id,tas.academic_struct_id,bih.academic_struct_id) as academic_struct_id,
        bih.client_id,
        'y' as is_active,
        bih.created_by as created_by,
        bid.c8
        
     FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    JOIN users as u on bih.created_by = u.id
    JOIN adm_mst_program as ppp on ppp.name=bid.c5 and ppp.client_id =u.client_id   
        
    LEFT JOIN adm_mst_award as aw on aw.name = bid.c2 and u.client_id = aw.client_id
    LEFT JOIN adm_mst_degree_type as dt on dt.name = bid.c3 and u.client_id = dt.client_id
    LEFT JOIN adm_tran_academic_struct as tas on tas.name=bid.c7 and u.client_id=tas.client_id and tas.academic_type_id = 2
        
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock ) as t1
        left JOIN adm_mst_university_program as p on p.client_id = t1.client_id and p.name = t1.c1
        WHERE p.university_program_id is null;
        
        update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;






 WHEN 'student_register' THEN

 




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
        bid.rand_upload_lock = var_rand_upload_lock 
        ) as t1
        left JOIN adm_tran_program_student as sp on sp.client_id = t1.client_id and sp.user_id = t1.user_id and sp.term_id=t1.term_id and sp.university_program_id = t1.university_program_id
        WHERE sp.program_student_id is null;


    
    
    update
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN users as u on bih.created_by = u.id 
    JOIN users as u_stu on u_stu.email = bid.c2
    JOIN adm_mst_university_program as up on up.name = bid.c3
    JOIN adm_mst_program as p on p.name=bid.c4 and p.client_id = u.client_id
    JOIN adm_tran_program_student as sp on sp.user_id=u_stu.id and sp.university_program_id = up.university_program_id and p.program_id = sp.program_id
    
    set sp.is_active='n'
  
        
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;    










    update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;    



    

    

 WHEN 'student_register' THEN

 

 SELECT t.term_id into @var_term_id


    FROM
    `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
    bih.bulk_import_header_id = bid.bulk_import_header_id 
    JOIN users as u on bih.created_by = u.id
    JOIN adm_trn_term as t on t.client_id = u.client_id
    where
    bid.rand_upload_lock = var_rand_upload_lock order BY t.ordering_key desc LIMIT 1;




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
     
        bih.academic_struct_id,
        up.university_program_id,
        u_stu.id as user_id,
        @var_term_id as term_id,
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
    JOIN adm_mst_program as p on p.name=bid.c5 and p.client_id = u.client_id
  
        
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock 
        ) as t1
        left JOIN adm_tran_program_student as sp on sp.client_id = t1.client_id and sp.user_id = t1.user_id and sp.term_id=t1.term_id and sp.university_program_id = t1.university_program_id
        WHERE sp.program_student_id is null;


    
    
    update
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN users as u on bih.created_by = u.id 
    JOIN users as u_stu on u_stu.email = bid.c2
    JOIN adm_mst_university_program as up on up.name = bid.c3
    JOIN adm_mst_program as p on p.name=bid.c4 and p.client_id = u.client_id
    JOIN adm_tran_program_student as sp on sp.user_id=u_stu.id and sp.university_program_id = up.university_program_id and p.program_id = sp.program_id
    
    set sp.is_active='n'
  
        
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;    










    update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;    



    





    WHEN 'course_master' THEN

    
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
    
FROM(    
    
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
    if(bid.c7='Yes','y','n') as is_elective,

    aw.award_id,

    
   
    bid.c8,
    bid.c10,
    bid.c9,
   
    bid.c11,

    csd.academic_struct_id as dept_id,
    bid.c13,
    bid.c14
    

    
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
     bid.rand_upload_lock = var_rand_upload_lock
    
    ) as t1
    left JOIN adm_mst_courses as p on p.client_id = t1.client_id 
     and p.academic_group_id = t1.academic_group_id
     and p.academic_struct_id = t1.academic_struct_id
     and p.course_template_header_id = t1.course_template_header_id
     and p.title = t1.title 
    WHERE p.mst_courses_id is null; 

      
update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;















 

when 'active_course' then

INSERT INTO `courses`(`mst_courses_id`,  `term_id`, `program_id`, `client_id`, `academic_group_id`, `academic_struct_id`, `course_template_header_id`, `course_code`, `title`,`slug`,`course_credits`, `created_by`)
SELECT  
    t1.`mst_courses_id`,
    t1.term_id,
    t1.program_id,
    t1.client_id,
    t1.academic_group_id,
    t1.academic_struct_id,
    t1.course_template_header_id,
    t1.`course_code`,
    t1.`title`,
    t1.`slug`,
    t1.`course_credits`,
    t1.`created_by`
    
FROM(    
    
SELECT
    
    mc.`mst_courses_id`,
    t.term_id,
    p.program_id,
    bih.client_id,
    mc.academic_group_id,
    mc.academic_struct_id,
    mc.course_template_header_id,
    mc.`course_code`,
    mc.`title`,
    mc.`slug`,
    mc.`course_credits`,
    bih.client_id as `created_by`
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN adm_mst_courses AS mc
ON
    mc.course_code = bid.c3 AND mc.client_id = bih.client_id
JOIN adm_trn_term AS t
ON
    t.term_name = bid.c1 AND t.client_id = bih.client_id
JOIN adm_mst_program AS p
ON
    p.name = bid.c2 AND p.client_id = bih.client_id
WHERE
    bid.rand_upload_lock = var_rand_upload_lock
    ) as t1
    left JOIN courses as p on p.client_id = t1.client_id 
     and p.academic_group_id = t1.academic_group_id
     and p.academic_struct_id = t1.academic_struct_id
     and p.course_template_header_id = t1.course_template_header_id
     and p.title = t1.title
     and p.program_id = t1.program_id
     and p.term_id = t1.term_id
    WHERE p.mst_courses_id is null;


 update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;         

WHEN 'holiday' THEN

INSERT INTO `adm_tran_holy_day_calendar`(`client_id`, `name`, `holy_type_id`, `term_id`, `is_multiple_days`, `start_day`, `end_day`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.`holy_type_id`,
    t1.`term_id`,
    t1.`is_multiple_days`,
    t1.c3 as `start_day`,
    t1.c4 as `end_day`,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        hdy.holy_type_id,
        bid.c3,
        bid.c4,
        t.term_id,
        IF(bid.c6 = 'No', 'n', 'y') AS is_multiple_days
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_holy_day_type AS hdy
    ON
        hdy.name = bid.c2 AND hdy.client_id = bih.client_id
    JOIN adm_trn_term AS t
    ON
        t.term_name = bid.c5 AND t.client_id = bih.client_id
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
        ) as t1
    left JOIN adm_tran_holy_day_calendar as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.holy_day_calendar_id is null;
    
     update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 



WHEN 'course_student' THEN
   
   INSERT INTO `adm_tran_course_student`(
    `course_id`,
    `section_id`,
    `user_id`,
    `term_id`,
    `client_id`,
    `created_by`
)
SELECT t1.course_id,t1.section_id,t1.user_id,t1.term_id,t1.client_id,t1.client_id as created_by
FROM(
 
SELECT
   
   
    bih.client_id,
    bih.academic_group_id,
    bih.academic_struct_id,
    bih.course_id,
    bih.section_id,
   
    bid.c1 as title,
    bid.c1 as slug ,
    bid.c2,
    bid.c3,
   
 
    bid.c8,
    bid.c9,
    bid.c10,
    bid.c11,
    bid.c12,
    bid.c13,
    bid.c14,
    u.id as user_id,
    c.term_id
   
 
   
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
 
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN users as u on u.email = bid.c2
JOIN courses as c on c.id = bih.course_id
    where bid.rand_upload_lock = var_rand_upload_lock) as t1
    LEFT JOIN adm_tran_course_student as cs on cs.course_id = t1.course_id
    and cs.section_id = t1.section_id and cs.user_id = t1.user_id
    and cs.term_id = t1.term_id
    where cs.course_student_id is null;
     
update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;


WHEN 'question' THEN

INSERT INTO `adm_tran_question`(`question_type_id`, `question_type_label_id`,`question_txt`,`marks`, `client_id`, `created_by`, `bulk_import_details_id`)
SELECT
    t1.`question_type_id`,
    t1.question_type_label_id as `question_type_label_id`,
    t1.c1 as `question_txt`,
    t1.c11 as marks,
    t1.`client_id`,
    t1.client_id as `created_by`,
    t1.`bulk_import_details_id`
FROM
    (
    SELECT
        qtl.question_type_label_id,
        qtl.question_type_id,
        bid.c1,
        bid.c11,
        bih.client_id,
        bid.bulk_import_details_id
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_tran_bulk_question_tagging AS bqt
    ON
        bqt.bulk_import_header_id = bih.bulk_import_header_id
    JOIN adm_mst_question_type_label as qtl on qtl.question_type_label_id  = bqt.question_type_id     
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
         ) as t1
    left JOIN adm_tran_question as p on p.client_id = t1.client_id 
     and p.bulk_import_details_id = t1.bulk_import_details_id
     
    WHERE p.question_id is null; 



    INSERT INTO `adm_tran_question_option`(`option_sequence`, `question_id`, `option_value`, `is_correct`, `created_by`)
SELECT
    t1.sequence_number as `option_sequence`,
    t1.`question_id`,
    t1.`option_value`,
    t1.`is_correct`,
    t1.`created_by`
FROM
    (
    SELECT
        q.question_id,
        q.question_type_id,
        q.created_by,
        adm_incr.id AS sequence_number,
        CASE 
        WHEN adm_incr.id=1 THEN bid.c2
        WHEN adm_incr.id=2 THEN bid.c3
        WHEN adm_incr.id=3 THEN bid.c4
        WHEN adm_incr.id=4 THEN bid.c5
        else null END as option_value,
        bih.client_id,
        bid.bulk_import_details_id,
        
        CASE WHEN q.question_type_id = 1 THEN
        
            CASE WHEN adm_incr.id = 1 AND (bid.c6 = 'option 1' || bid.c7 = 'option 1' || bid.c8 = 'option 1'  || bid.c9 = 'option 1') then 'on'
                WHEN adm_incr.id = 2 AND (bid.c6 = 'option 2' || bid.c7 = 'option 2' || bid.c8 = 'option 2'  || bid.c9 = 'option 2') then 'on'
            
                WHEN adm_incr.id = 3 AND (bid.c6 = 'option 3' || bid.c7 = 'option 3' || bid.c8 = 'option 3'  || bid.c9 = 'option 3') then 'on'
            
                WHEN adm_incr.id = 4 AND (bid.c6 = 'option 4' || bid.c7 = 'option 4' || bid.c8 = 'option 4'  || bid.c9 = 'option 4') then 'on'
            ELSE
             'off'
            END    
        
          WHEN q.question_type_id = 2 THEN
            
            CASE WHEN adm_incr.id = 1 AND (bid.c6 = 'option 1' || bid.c7 = 'option 1' || bid.c8 = 'option 1'  || bid.c9 = 'option 1') then 'on'
                WHEN adm_incr.id = 2 AND (bid.c6 = 'option 2' || bid.c7 = 'option 2' || bid.c8 = 'option 2'  || bid.c9 = 'option 2') then 'on'
            
                WHEN adm_incr.id = 3 AND (bid.c6 = 'option 3' || bid.c7 = 'option 3' || bid.c8 = 'option 3'  || bid.c9 = 'option 3') then 'on'
            
                WHEN adm_incr.id = 4 AND (bid.c6 = 'option 4' || bid.c7 = 'option 4' || bid.c8 = 'option 4'  || bid.c9 = 'option 4') then 'on'
            ELSE
             'off'
            END 

        ELSE
        
            
            
            CASE WHEN adm_incr.id = 1 AND (bid.c2  is NOT NULL) then 'on'
            
                WHEN adm_incr.id = 2 AND (bid.c3  is NOT NULL) then 'on'
            
                WHEN adm_incr.id = 3 AND (bid.c4  is NOT NULL) then 'on'
            
                WHEN adm_incr.id = 4 AND (bid.c5  is NOT NULL) then 'on'
            ELSE
             'off'
            END 

        END AS is_correct
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN adm_tran_question AS q
ON
    q.bulk_import_details_id = bid.bulk_import_details_id
JOIN adm_incr ON 1 = 1 AND adm_incr.id < CASE WHEN(bid.c2 IS NOT NULL) THEN 5 WHEN(bid.c3 IS NOT NULL) THEN 4 WHEN(bid.c4 IS NOT NULL) THEN 3 WHEN(bid.c5 IS NOT NULL) THEN 2 ELSE 0
END
WHERE
    bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_tran_question_option as p ON p.question_id = t1.question_id
     
    WHERE p.question_id is null and t1.option_value is not null;



    INSERT INTO `adm_tran_question_tagging`(`courses_id`, `examination_name_id`, `label-0`, `label-1`, `label-2`, `label-3`, `label-4`, `label-5`, `label-6`, `label-7`,`marks`, `question_difficulty_id`, `question_categories_id`,`question_id`, `created_by`)
SELECT
    bqt1.`courses_id`,
    bqt1.`examination_name_id`,
    bqt1.`label-0`,
    bqt1.`label-1`,
    bqt1.`label-2`,
    bqt1.`label-3`,
    bqt1.`label-4`,
    bqt1.`label-5`,
    bqt1.`label-6`,
    bqt1.`label-7`,
    bqt1.`marks`,
    bqt1.`question_difficulty_id`,
    bqt1.`question_categories_id`,
    bqt1.`question_id`,
    bqt1.`created_by`
FROM
    (
SELECT
  
    bqt.`courses_id`,
    bqt.`examination_name_id`,
    bqt.`label-0`,
    bqt.`label-1`,
    bqt.`label-2`,
    bqt.`label-3`,
    bqt.`label-4`,
    bqt.`label-5`,
    bqt.`label-6`,
    bqt.`label-7`,
    bid.`c11` as marks,
    bqt.`question_difficulty_id`,
    bqt.`question_categories_id`,
    q.`question_id`,
    bih.`created_by`
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN adm_tran_bulk_question_tagging AS bqt
ON
    bqt.bulk_import_header_id = bih.bulk_import_header_id
JOIN adm_tran_question AS q
ON
    q.bulk_import_details_id = bid.bulk_import_details_id
WHERE
    bid.rand_upload_lock = var_rand_upload_lock
    ) as bqt1
    left JOIN adm_tran_question_tagging as p 
     on p.question_id = bqt1.question_id
     
    WHERE p.question_id is null;



    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;       


/*student_profile_data*/

WHEN 'student_profile_data' THEN

INSERT INTO `adm_sync_student_profile_data`(`class_roll_no`, `name`, `enrollment_no`,`rank`,`entrance_exam`,`registration_no`,`university_roll`,`lateral_entry`,`caste_name`,`pwd`,`course_name`,`core_subject_name`,`semester`,`mobile`,`email`,`class_roll_year`,`dob`,`fathers_name`,`fathers_occupation`,`mothers_name`,`mothers_occupation`,`parents_name`,`parents_mobile`,`parents_email`,`family_income`,`gender`,`gender_name`,`nationality_name`,`aadhar_card_no`,`religion_name`,`blood_group`,`domicle_state_name`,`perm_address`,`perm_country_name`,`perm_state`,`perm_district`,`perm_ps`,`perm_po`,`perm_pincode`,`mail_as_permanent`,`mail_address`,`mail_country_name`,`mail_state`,`mail_district`,`mail_po`,`mail_ps`,`mail_pincode`,`breakIn_studies`,`breakIn_studies_reason`,`makaut_registered`,`other_university_name`,`course_type`,`allotted_branch`,`allotted_category`,`is_approved`,`is_form_submitted`,`hs_regn_no`,`application_id_1`,`total_marks_ug`,`total_marks_class_10`,`total_marks_class_12`,`total_marks_diploma`,`marks_obtained_ug`,`marks_obtained_class_10`,`marks_obtained_class_12`,`marks_obtained_diploma`,`percentage_ug`,`percentage_class_10`,`percentage_class_12`,`percentage_diploma`)

SELECT     
    bid.c1 as `class_roll_no`,
    bid.c2 as `name`,
    bid.c3 as `enrollment_no`,
    bid.c4 as `rank`,
    bid.c5 as `entrance_exam`,
    bid.c6 as `registration_no`,
    bid.c7 as `university_roll`,
    bid.c8 as `lateral_entry`,
    bid.c9 as `caste_name`,
    bid.c10 as `pwd`,
    bid.c11 as `course_name`,
    bid.c12 as `core_subject_name`,
    bid.c13 as `semester`,
    bid.c14 as `mobile`,
    bid.c15 as `email`,
    bid.c16 as `class_roll_year`,
    bid.c17 as `dob`,
    bid.c18 as `fathers_name`,
    bid.c19 as `fathers_occupation`,
    bid.c20 as `mothers_name`,
    bid.c21 as `mothers_occupation`,
    bid.c22 as `parents_name`,
    bid.c23 as `parents_mobile`,
    bid.c24 as `parents_email`,
    bid.c25 as `family_income`,
    bid.c26 as `gender`,
    bid.c27 as `gender_name`,
    bid.c28 as `nationality_name`,
    bid.c29 as `aadhar_card_no`,
    bid.c30 as `religion_name`,
    bid.c31 as `blood_group`,
    bid.c32 as `domicle_state_name`,
    bid.c33 as `perm_address`,
    bid.c34 as `perm_country_name`,
    bid.c35 as `perm_state`,
    bid.c36 as `perm_district`,
    bid.c37 as `perm_ps`,
    bid.c38 as `perm_po`,
    bid.c39 as `perm_pincode`,
    bid.c40 as `mail_as_permanent`,
    bid.c41 as `mail_address`,
    bid.c42 as `mail_country_name`,
    bid.c43 as `mail_state`,
    bid.c44 as `mail_district`,
    bid.c45 as `mail_po`,
    bid.c46 as `mail_ps`,
    bid.c47 as `mail_pincode`,
    bid.c48 as `breakIn_studies`,
    bid.c49 as `breakIn_studies_reason`,
    bid.c50 as `makaut_registered`,
    bid.c51 as `other_university_name`,
    bid.c52 as `course_type`,
    bid.c53 as `allotted_branch`,
    bid.c54 as `allotted_category`,
    bid.c55 as `is_approved`,
    bid.c56 as `is_form_submitted`,
    bid.c57 as `hs_regn_no`,
    bid.c58 as `application_id_1`,
    bid.c59 as `total_marks_ug`,
    bid.c60 as `total_marks_class_10`,
    bid.c61 as `total_marks_class_12`,
    bid.c62 as `total_marks_diploma`,
    bid.c63 as `marks_obtained_ug`,
    bid.c64 as `marks_obtained_class_10`,
    bid.c65 as `marks_obtained_class_12`,
    bid.c66 as `marks_obtained_diploma`,
    bid.c67 as `percentage_ug`,
    bid.c68 as `percentage_class_10`,
    bid.c69 as `percentage_class_12`,
    bid.c70 as `percentage_diploma`
FROM `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
WHERE bid.rand_upload_lock = var_rand_upload_lock;

update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end student_profile_data*/ 


/*start adm_mst_gender*/ 
WHEN 'gender' THEN

INSERT INTO `adm_mst_gender`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_gender as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.gender_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_gender*/


/*start adm_mst_examination_name*/ 
WHEN 'examination' THEN

INSERT INTO `adm_mst_examination_name`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_examination_name as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.examination_name_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_examination_name*/

/*start adm_mst_question_difficulty*/ 
WHEN 'question_difficulty' THEN

INSERT INTO `adm_mst_question_difficulty`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_question_difficulty as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.question_difficulty_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_question_difficulty*/

/*start adm_mst_question_categories*/ 
WHEN 'question_categories' THEN

INSERT INTO `adm_mst_question_categories`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_question_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.question_categories_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_question_categories*/

/*start adm_mst_result_formate_header*/ 
WHEN 'grading_scheme' THEN

INSERT INTO `adm_mst_result_formate_header`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_result_formate_header as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.result_formate_header_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_result_formate_header*/


/*start adm_mst_course_type*/ 
WHEN 'course_type' THEN

INSERT INTO `adm_mst_course_type`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_course_type as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.course_type_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_course_type*/

/*start adm_mst_degree_type*/ 
WHEN 'degree_type' THEN

INSERT INTO `adm_mst_degree_type`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_degree_type as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.degree_type_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_degree_type*/

/*start adm_mst_course_categories*/ 
WHEN 'course_category' THEN

INSERT INTO `adm_mst_course_categories`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_course_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.course_category_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_course_categories*/

/*start adm_mst_award*/ 
WHEN 'award' THEN

INSERT INTO `adm_mst_award`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_award as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.award_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_award*/

/*start adm_mst_semester_nature*/ 
WHEN 'semester_nature' THEN

INSERT INTO `adm_mst_semester_nature`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_semester_nature as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.semester_nature_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_semester_nature*/


/*start adm_mst_holy_day_type*/ 
WHEN 'holiday_type' THEN

INSERT INTO `adm_mst_holy_day_type`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_holy_day_type as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.holy_type_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_holy_day_type*/

/*start adm_mst_routine_categories*/ 
WHEN 'routine_categories' THEN

INSERT INTO `adm_mst_routine_categories`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_routine_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.category_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_routine_categories*/


/*start adm_mst_camera*/
WHEN 'camera' THEN

INSERT INTO `adm_mst_camera`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_camera as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.camera_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_camera*/

/*start adm_mst_rfid*/

WHEN 'rfid' THEN

INSERT INTO `adm_mst_rfid`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_rfid as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.rfid_id is null;
    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_rfid*/

/*start gender_bulk_data_modify*/
WHEN 'gender_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_gender as g on g.gender_id = bid.c3 and bih.client_id = g.client_id
    SET
        g.name = bid.c1,
        g.erp_id = bid.c2,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


    INSERT INTO `adm_mst_gender`(`client_id`, `name`, `erp_id`, `created_by`)
    SELECT


        t1.`client_id`,
        t1.c1 as `name`,
        t1.c2 as erp_id,
       t1.client_id as `created_by`
        
      
    FROM
        (
        SELECT
         
            bih.client_id,
            bid.c1,
            bid.c2
      
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
        ON
            bih.bulk_import_header_id = bid.bulk_import_header_id

        WHERE
            bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c3='0'  
         ) as t1
        left JOIN adm_mst_gender as p on p.client_id = t1.client_id 
         and p.name = t1.c1
         
        WHERE p.gender_id is null;


/*    UPDATE adm_mst_gender AS p
    JOIN (
        SELECT
            bih.client_id,
            bid.c1 AS name,
            bid.c2 AS erp_id,
            bid.c3 AS gender_id,
            bih.client_id AS created_by
        FROM adm_tran_bulk_import_details AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        WHERE bid.rand_upload_lock = var_rand_upload_lock
          AND bid.is_active = 'y'
    ) AS t1
    ON p.client_id = t1.client_id AND p.gender_id = t1.gender_id
    SET
        p.name = t1.name,
        p.erp_id = t1.erp_id;*/


        -- DELETE gender records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_gender AS g
            ON g.gender_id = bid.c3 AND bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'yes';


    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end gender_bulk_data_modify */




/*start examination_bulk_data_modify*/
WHEN 'examination_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_examination_name as g on g.examination_name_id = bid.c3 and bih.client_id = g.client_id
    SET
        g.name = bid.c1,
        g.erp_id = bid.c2,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_examination_name`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c3='0'  
     ) as t1
    left JOIN adm_mst_examination_name as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.examination_name_id is null;



        -- DELETE examination records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_examination_name as g on g.examination_name_id = bid.c3 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end examination_bulk_data_modify */





/*start question_difficulty_bulk_data_modify*/
WHEN 'question_difficulty_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_question_difficulty as g on g.question_difficulty_id = bid.c3 and bih.client_id = g.client_id
    SET
        g.name = bid.c1,
        g.erp_id = bid.c2,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_question_difficulty`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c3='0'  
     ) as t1
    left JOIN adm_mst_question_difficulty as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.question_difficulty_id is null;


     -- DELETE question difficulty records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_question_difficulty as g on g.question_difficulty_id = bid.c3 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';


update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end question_difficulty_bulk_data_modify */




/*start question_categories_bulk_data_modify*/
WHEN 'question_categories_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_question_categories as g on g.question_categories_id = bid.c3 and bih.client_id = g.client_id
    SET
        g.name = bid.c1,
        g.erp_id = bid.c2,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_question_categories`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.c2 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        bid.c2
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c3='0'  
     ) as t1
    left JOIN adm_mst_question_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c1
     
    WHERE p.question_categories_id is null;


    -- DELETE question categories records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_question_categories as g on g.question_categories_id = bid.c3 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';


update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end question_categories_bulk_data_modify */






/*start grading_scheme_bulk_data_modify*/
WHEN 'grading_scheme_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_result_formate_header as g on g.result_formate_header_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_result_formate_header`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3,
        bid.c1
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_result_formate_header as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.result_formate_header_id is null;


    -- DELETE question categories records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_result_formate_header as g on g.result_formate_header_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';



update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end grading_scheme_bulk_data_modify */




/*start course_type_bulk_data_modify*/
WHEN 'course_type_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_course_type as g on g.course_type_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_course_type`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_course_type as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.course_type_id is null;



    -- DELETE course type records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_course_type as g on g.course_type_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end course_type_bulk_data_modify */




/*start degree_type_bulk_data_modify*/
WHEN 'degree_type_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_degree_type as g on g.degree_type_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_degree_type`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_degree_type as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.degree_type_id is null;




     -- DELETE degree type records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_degree_type as g on g.degree_type_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';





update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end degree_type_bulk_data_modify */





/*start course_category_bulk_data_modify*/
WHEN 'course_category_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_course_categories as g on g.course_category_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_course_categories`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_course_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.course_category_id is null;



    -- DELETE course category records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_course_categories as g on g.course_category_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end course_category_bulk_data_modify */




/*start award_bulk_data_modify*/
WHEN 'award_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_award as g on g.award_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_award`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_award as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.award_id is null;



    -- DELETE award records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_award as g on g.award_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end award_bulk_data_modify */





/*start semester_nature_bulk_data_modify*/
WHEN 'semester_nature_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_semester_nature as g on g.semester_nature_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_semester_nature`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_semester_nature as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.semester_nature_id is null;



     -- DELETE semester nature records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_semester_nature as g on g.semester_nature_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';





update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end semester_nature_bulk_data_modify */





/*start holiday_type_bulk_data_modify*/
WHEN 'holiday_type_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_holy_day_type as g on g.holy_type_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_holy_day_type`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_holy_day_type as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.holy_type_id is null;



    -- DELETE holyday type records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_holy_day_type as g on g.holy_type_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';





update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end holiday_type_bulk_data_modify */




/*start routine_categories_bulk_data_modify*/
WHEN 'routine_categories_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_routine_categories as g on g.category_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_routine_categories`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_routine_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.category_id is null;




     -- DELETE routine categories records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_routine_categories as g on g.category_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end routine_categories_bulk_data_modify */



/*start camera_bulk_data_modify*/
WHEN 'camera_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_camera as g on g.camera_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_camera`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_camera as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.camera_id is null;



     -- DELETE camera records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_camera as g on g.camera_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end camera_bulk_data_modify */

/*start rfid_bulk_data_modify*/
WHEN 'rfid_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_rfid as g on g.rfid_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_rfid`(`client_id`, `name`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c2 as `name`,
    t1.c3 as erp_id,
   t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c2,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0'  
     ) as t1
    left JOIN adm_mst_rfid as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.rfid_id is null;



     -- DELETE rfid records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_rfid as g on g.rfid_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c4 = 'Yes';



update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end rfid_bulk_data_modify */


/*start programs_bulk_data_modify*/
WHEN 'programs_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN `adm_mst_university_program` as g on g.university_program_id = bid.c9 and bih.client_id = g.client_id
    JOIN users AS u
    JOIN adm_mst_program AS ppp 
        ON ppp.name = bid.c6 AND ppp.client_id = u.client_id
    LEFT JOIN adm_mst_degree_type AS dt 
        ON dt.name = bid.c4 AND u.client_id = dt.client_id
    LEFT JOIN adm_tran_academic_struct AS tas 
        ON tas.name = bid.c1 AND u.client_id = tas.client_id AND tas.academic_type_id = 2
    SET
        g.name = bid.c2,
        g.degree_type_id = dt.degree_type_id,
        g.code = c5,
        g.duration = ppp.program_id,
        g.academic_struct_id = tas.academic_struct_id,
        g.description = c7,
        g.erp_id = bid.c8,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;





        -- DELETE programs records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN `adm_mst_university_program` as g on g.university_program_id = bid.c9 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c10 = 'Yes';



    update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end programs_bulk_data_modify */




/*Start staff_bulk_data_modify */
WHEN 'staff_bulk_data_modify' THEN

    UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN `users` as u on u.id = bid.c1 and bih.client_id = u.client_id
    left JOIN adm_tran_academic_struct as acs on acs.name = bid.c11 and acs.client_id = bih.client_id
    left JOIN adm_mst_gender as g on g.name = bid.c5 and g.client_id = u.client_id
    JOIN adm_trn_client_role as cr on cr.role_name = bid.c9
    JOIN roles on roles.client_role_id = cr.client_role_id and roles.client_id = bih.client_id
    SET
        u.fname = bid.c2, 
        u.mname = bid.c3, 
        u.lname = bid.c4, 
        u.full_name = concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')),
        u.username = concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')), 
        u.dob = bid.c8, 
        u.mobile = bid.c7, 
        u.email = bid.c6,
        u.role = roles.id,
        u.client_id = bih.client_id,
        u.academic_struct_id = acs.academic_struct_id,
        u.last_login_auth_struct = acs.academic_struct_id,
        u.gender_id = g.gender_id,
        u.gender = g.name,
        u.employee_id = bid.c10

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock AND bid.is_active = 'y' and u.id = bid.c1;
    

    /*
    INSERT INTO `users`(`fname`, `mname`, `lname`, `full_name`,username, `dob`, `mobile`
    , `email`, `password`, `role`,`user_type`,`client_id`,`last_login_role`
    ,academic_struct_id,last_login_auth_struct,`verified`
    ,`braintree_id`,`bulk_data_transfer_lock`,gender_id,gender,employee_id)

    SELECT
        bid.c2 as fname
        ,bid.c3 as mname
        ,bid.c4 as lname
        ,concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')) as full_name
        ,concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')) as username
        ,bid.c8 as dob
        ,bid.c7 as mobile
        ,bid.c6 as email
        ,'$2y$10$PHd1TXxmuMJXOQHh5.zzdODe/oilJNEkSKJMs2W.j2XQpyesBkcY6' as password
        ,roles.id as role
        ,'op' as user_type
        ,bih.client_id as client_id
        ,roles.name as last_login_role
        ,acs.academic_struct_id
        ,acs.academic_struct_id
        
        ,0 as verified
        ,1 as braintree_id
        ,var_rand_upload_lock as bulk_data_transfer_lock
         ,g.gender_id as gender_id
        ,g.name as gender_name
        ,bid.c10
     
      
    FROM
        `adm_tran_bulk_import_details` as bid
        JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN users on users.id = bih.created_by

        left JOIN adm_tran_academic_struct as acs on acs.name = bid.c11 and acs.client_id = bih.client_id

        left JOIN adm_mst_gender as g on g.name = bid.c5 and g.client_id = users.client_id

        JOIN adm_trn_client_role as cr on cr.role_name = bid.c9
        JOIN roles on roles.client_role_id = cr.client_role_id
        and roles.client_id = bih.client_id 
    WHERE
         bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c1='0';

    
    INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
    SELECT  role,'App\\User' as model_type,u.id
    FROM users as u 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock; 


    INSERT INTO `adm_trn_academic_structure_user_role`(
        `academic_group_id`,
        `academic_struct_id`,
        `user_id`,
        `role_id`,
        `client_id`,
        `created_by`
    )

    SELECT  academic_group_id,academic_struct_id,id,role,client_id,client_id
    FROM users
    WHERE bulk_data_transfer_lock = var_rand_upload_lock; 
    */


    -- UPDATE user records is_deleted where delete_flag 'yes'
        UPDATE
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN `users` as u on u.id = bid.c1 and bih.client_id = u.client_id
        SET
        u.is_deleted = 'y',
        u.status = 0 
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c13 = 'Yes';
 
    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 

/*end staff_bulk_data_modify */

/*start teacher_bulk_data_modify */
WHEN 'teacher_bulk_data_modify' THEN

    UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN `users` as u on u.id = bid.c1 and bih.client_id = u.client_id
    left JOIN adm_tran_academic_struct as acs on acs.name = bid.c11 and acs.client_id = bih.client_id
    left JOIN adm_mst_gender as g on g.name = bid.c5 and g.client_id = u.client_id
    JOIN adm_trn_client_role as cr on cr.role_name = bid.c10
    JOIN roles on roles.client_role_id = cr.client_role_id and roles.client_id = bih.client_id
    SET
        u.fname = bid.c2, 
        u.mname = bid.c3, 
        u.lname = bid.c4, 
        u.full_name = concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')),
        u.username = concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')), 
        u.dob = bid.c8, 
        u.mobile = bid.c7, 
        u.email = bid.c6,
        u.role = roles.id,
        u.client_id = bih.client_id,
        u.academic_struct_id = acs.academic_struct_id,
        u.last_login_auth_struct = acs.academic_struct_id,
        u.gender_id = g.gender_id,
        u.gender = g.name,
        u.employee_id = bid.c10,
        u.erp_id = bid.c12

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock AND bid.is_active = 'y' and u.id = bid.c1;



        -- UPDATE teacher records is_deleted where delete_flag 'yes'
        UPDATE
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN `users` as u on u.id = bid.c1 and bih.client_id = u.client_id
        SET
        u.is_deleted = 'y',
        u.status = 0 
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c13 = 'Yes';
    
    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end teacher_bulk_data_modify */

/*start student_bulk_data_modify */
WHEN 'student_bulk_data_modify' THEN

    UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN `users` as u on u.id = bid.c1 and bih.client_id = u.client_id
    left JOIN adm_tran_academic_struct as acs on acs.name = bid.c11 and acs.client_id = bih.client_id
    left JOIN adm_mst_gender as g on g.name = bid.c5 and g.client_id = u.client_id
  /*  JOIN adm_trn_client_role as cr on cr.role_name = bid.c9
    JOIN roles on roles.client_role_id = cr.client_role_id and roles.client_id = bih.client_id */
    SET
        u.fname = bid.c2, 
        u.mname = bid.c3, 
        u.lname = bid.c4, 
        u.full_name = concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')),
        u.username = concat(bid.c2,' ',if(bid.c3 is NOT null,bid.c3,' '),' ',if(bid.c4 is NOT null,bid.c4,' ')), 
        u.dob = bid.c8, 
        u.mobile = bid.c7, 
        u.email = bid.c6,
    /*    u.role = roles.id, */
        u.client_id = bih.client_id,
        u.academic_struct_id = acs.academic_struct_id,
        u.last_login_auth_struct = acs.academic_struct_id,
        u.gender_id = g.gender_id,
        u.gender = g.name,
        u.employee_id = bid.c9,
        u.erp_id = bid.c10

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock AND bid.is_active = 'y' and u.id = bid.c1;
    

    
        -- UPDATE teacher records is_deleted where delete_flag 'yes'
        UPDATE
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN `users` as u on u.id = bid.c1 and bih.client_id = u.client_id
        SET
        u.is_deleted = 'y',
        u.status = 0 
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c11 = 'Yes';



 
    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 

/*end student_bulk_data_modify */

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
        g.course_code = bid.c2,
        g.course_credits = bid.c3,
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


    -- DELETE courses_master records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN `adm_mst_courses` as g on mst_courses_id = bid.c14 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c15 = 'Yes';


    update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end course_master_bulk_data_modify */


/*start adm_mst_question_type_label*/ 
WHEN 'question_type' THEN

INSERT INTO `adm_mst_question_type_label`(`client_id`, `name`, `question_type_id`, `menual_order`, `is_numeric_or_single_word`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.question_type_id as `question_type_id`,
    0,
    t1.c3 as `is_numeric_or_single_word`,
    t1.c4 as `erp_id`,
    t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        qt.question_type_id,
        bid.c3,
        bid.c4
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    left JOIN adm_mst_question_type as qt 
    ON 
        qt.name = bid.c2 
        -- and qt.client_id = bih.client_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_question_type_label as qtl on qtl.client_id = t1.client_id 
     and qtl.name = t1.c1
     
    WHERE qtl.question_type_label_id is null;

    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_question_type_label*/


/*start question_type_bulk_data_modify*/
WHEN 'question_type_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_question_type_label as g on g.question_type_label_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


     -- DELETE adm_mst_question_type_label records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_question_type_label as g on g.question_type_label_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c8 = 'Yes';



update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end question_type_bulk_data_modify */


/*start adm_mst_section*/ 
WHEN 'section' THEN

INSERT INTO `adm_mst_section`(`client_id`, `name`, `academic_struct_id`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.academic_struct_id as `academic_struct_id`,
    t1.c3 as `erp_id`,
    t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        tas.academic_struct_id,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    left JOIN adm_tran_academic_struct as tas 
    ON 
        tas.name = bid.c2 
         and tas.client_id = bih.client_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_section as ms on ms.client_id = t1.client_id 
     and ms.name = t1.c1
     
    WHERE ms.section_id is null;

    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_section*/

/*start section_bulk_data_modify*/
WHEN 'section_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_section as g on g.section_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c4,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


     -- DELETE adm_mst_question_type_label records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_section as g on g.section_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c5 = 'Yes';



update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end section_bulk_data_modify */


/*start adm_mst_semester_type*/ 
WHEN 'term_type' THEN

INSERT INTO `adm_mst_semester_type`(`client_id`, `name`, `semester_nature_id`, `erp_id`, `created_by`)
SELECT


    t1.`client_id`,
    t1.c1 as `name`,
    t1.semester_nature_id as `semester_nature_id`,
    t1.c3 as `erp_id`,
    t1.client_id as `created_by`
    
  
FROM
    (
    SELECT
     
        bih.client_id,
        bid.c1,
        sn.semester_nature_id,
        bid.c3
  
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    left JOIN adm_mst_semester_nature as sn 
    ON 
        sn.name = bid.c2 
         and sn.client_id = bih.client_id

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock
     ) as t1
    left JOIN adm_mst_semester_type as mst on mst.client_id = t1.client_id 
     and mst.name = t1.c1
     
    WHERE mst.semester_type_id is null;

    
    update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;
 
/*end adm_mst_section*/


/*start term_type_bulk_data_modify*/
WHEN 'term_type_bulk_data_modify' THEN

UPDATE

        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_mst_semester_type as g on g.semester_type_id = bid.c1 and bih.client_id = g.client_id
    left JOIN adm_mst_semester_nature as sn ON sn.name = bid.c3 and sn.client_id = bih.client_id
    SET
        g.name = bid.c2,
        g.semester_nature_id = sn.semester_nature_id,
        g.erp_id = bid.c4,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


     -- DELETE adm_mst_question_type_label records where delete_flag 'yes'
        DELETE g
        FROM
            `adm_tran_bulk_import_details` AS bid
        JOIN adm_tran_bulk_import_header AS bih
            ON bih.bulk_import_header_id = bid.bulk_import_header_id
        JOIN adm_mst_semester_type as g on g.semester_type_id = bid.c1 and bih.client_id = g.client_id
        WHERE
            bid.rand_upload_lock = var_rand_upload_lock
            AND bid.c5 = 'Yes';



update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

/*end term_type_bulk_data_modify */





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