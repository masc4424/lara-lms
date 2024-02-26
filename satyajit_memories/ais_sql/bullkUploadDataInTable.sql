BEGIN
 
SELECT bih.module_name into @module_name from adm_tran_bulk_import_details as bid 
JOIN adm_tran_bulk_import_header as bih 
on bih.bulk_import_header_id = bid.bulk_import_header_id
WHERE bid.rand_upload_lock = var_rand_upload_lock
GROUP by bid.bulk_import_header_id LIMIT 1;

 

CASE(@module_name)
WHEN 'staff' THEN
    
  INSERT INTO `users`(`fname`, `mname`, `lname`, `full_name`,username, `dob`, `mobile`, `email`, `password`, `role`,`user_type`,`client_id`,`last_login_role`,`verified`,`braintree_id`,`bulk_data_transfer_lock`)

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
    ,1 as verified
    ,1 as braintree_id
    ,var_rand_upload_lock as bulk_data_transfer_lock
 
  
FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN adm_trn_client_role as cr on cr.role_name = bid.c8
    JOIN roles on roles.client_role_id = cr.client_role_id
    and roles.client_id = bih.client_id 
 WHERE
     bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
SELECT  role,'App\\User' as model_type,u.id
FROM users as u 
WHERE u.bulk_data_transfer_lock = var_rand_upload_lock; 
    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 



WHEN 'teacher' THEN
    
    INSERT INTO `users`(`fname`, `mname`, `lname`, `full_name`,username, `dob`, `mobile`, `email`, `password`, `role`,`user_type`,`client_id`,`last_login_role`,`verified`,`braintree_id`,`bulk_data_transfer_lock`)

 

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
    ,1 as verified
    ,1 as braintree_id
    ,var_rand_upload_lock as bulk_data_transfer_lock

  
FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN roles on  roles.client_id = bih.client_id and roles.is_teacher_spacific = 'y'
WHERE
    bid.rand_upload_lock = var_rand_upload_lock;


    INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
    SELECT  role,'App\\User' as model_type,u.id
    FROM users as u 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock; 
    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock; 





 
WHEN 'student' THEN
    
    INSERT INTO `users`(`fname`, `mname`, `lname`, `full_name`,username, `dob`, `mobile`, `email`, `password`, `role`,`user_type`,`client_id`,`last_login_role`,`verified`,`braintree_id`,`bulk_data_transfer_lock`)

 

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
    ,'s' as user_type
    ,bih.client_id as client_id
    ,roles.name as last_login_role
    ,1 as verified
    ,1 as braintree_id

    ,var_rand_upload_lock as bulk_data_transfer_lock

  
FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    JOIN roles on  roles.client_id = bih.client_id and roles.is_dafult_student_role = 'y'

WHERE
    bid.rand_upload_lock = var_rand_upload_lock;


    INSERT INTO `model_has_roles`(`role_id`, `model_type`, `model_id`)
    SELECT  role,'App\\User' as model_type,u.id
    FROM users as u 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock; 


update adm_user_generate_id  as t1
JOIN(
SELECT
    ug.`id`,
    ug.`last_student_id`,
  
    COUNT(u.id) as total_student
FROM
    `adm_user_generate_id` as ug
    JOIN users as u on 1=1 and u.bulk_data_transfer_lock=var_rand_upload_lock
    WHERE `is_active` = 'y') as t2
    on t1.id = t2.id
    set t1.last_student_id = t1.last_student_id+t2.total_student
    where t1.is_active ='y';



    INSERT INTO `adm_student`(`user_id`, `system_generte_id`) 

    SELECT  u.id as user_id,concat('STU-up-',LPAD(u.id, 8, '0')) as system_genated_id
    FROM users as u 

    LEFT JOIN adm_student on adm_student.user_id = u.id 
    WHERE u.bulk_data_transfer_lock = var_rand_upload_lock 
    and adm_student.student_id is null;


    INSERT INTO `adm_tran_program_student`( `program_id`, `user_id`, `term_id`, `client_id`, `is_active`, `created_by`)
    select t1.program_id 
    ,t1.user_id
    ,t1.term_id
    ,t1.client_id
    ,t1.is_active
    ,t1.created_by 
    FROM
    (
    SELECT 
    p.program_id as program_id 
    ,u.`id` as user_id
    ,t.term_id as term_id
    ,bih.client_id as client_id
    ,'y' as is_active
    ,bih.client_id as created_by

    FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    join users as u on u.bulk_data_transfer_lock = bid.rand_upload_lock and u.email = bid.c5
    JOIN adm_mst_program as p on p.client_id = bih.client_id AND p.name = bid.c8
    JOIN adm_trn_term t on t.client_id = bih.client_id and t.term_name = bid.c9
    WHERE bid.rand_upload_lock = var_rand_upload_lock    
    ) as t1
    LEFT JOIN adm_tran_program_student as ps on ps.program_id=t1.program_id and ps.user_id = t1.user_id and ps.term_id = t1.term_id
    where ps.program_student_id is null;



    
    update adm_tran_bulk_import_details as bid
    set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;        


    WHEN 'program' THEN


    INSERT INTO `adm_mst_program`(`name`, `client_id`, `description`, `is_active`,`created_by`)
    SELECT
        t1.c1,
        t1.client_id,
        t1.c2,
        t1.is_active,
        t1.created_by
    FROM(    
        
    SELECT
        bid.c1,
        bih.client_id,
        bid.c2,
        'y' as is_active,
        1 as created_by
        
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header AS bih
    ON
        bih.bulk_import_header_id = bid.bulk_import_header_id
        
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock) as t1
        left JOIN adm_mst_program as p on p.client_id = t1.client_id and p.name = t1.c1
        WHERE p.program_id is null;
        
        update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

    WHEN 'course_master' THEN
    
INSERT INTO `adm_mst_courses`(`client_id`, `academic_group_id`, `academic_struct_id`, `course_template_header_id`, `course_code`, `title`,  `slug`, `course_credits`)
SELECT
       
    t1.client_id,
    t1.academic_group_id,
    t1.academic_struct_id,
    t1.course_template_header_id,
    t1.c2,
    concat('{"en":"',t1.title,'"}') as title,
    t1.slug,
    t1.c3
    
FROM(    
    
SELECT
    
    
    bih.client_id,
    ag.academic_group_id,
    acs.academic_struct_id,
    th.course_template_header_id,
    bid.c2,
    bid.c1 as title,
    bid.c1 as slug ,
    bid.c3
    

    
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN adm_tran_course_template_header as th on th.name =bid.c6 and bih.client_id = th.client_id 
JOIN adm_tran_academic_group as ag on ag.name = bid.c4 and bih.client_id = ag.client_id
JOIN adm_tran_academic_struct as acs on acs.name = bid.c5 and bih.client_id = acs.client_id 
    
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

    
    
    
ELSE
    SELECT 0;

 

end CASE; 
END