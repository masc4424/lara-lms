BEGIN
<<<<<<< HEAD
 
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

    JOIN adm_trn_client_role as cr on cr.role_name = bid.c9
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
=======

INSERT INTO `adm_trn_client_role`(`role_name`, `spatie_unique_name`, `client_id`, `is_active`, `created_by`) 
SELECT
    CASE 
    WHEN inc.id = 1 THEN 'Admin'
    WHEN inc.id =2 THEN 'Teacher'
    ELSE
    'Student'
    END
    as `role_name`
    ,CASE 
    WHEN inc.id = 1 THEN concat('Admin','_',var_client_id)
    WHEN inc.id =2 THEN concat('Teacher','_',var_client_id)
    ELSE
    concat('Student','_',var_client_id)
    END
    as `spatie_unique_name`
   ,var_client_id AS `client_id`
    ,'y' as `is_active`
    ,'1' as `created_by`
FROM
    `adm_incr` as inc
    left JOIN adm_trn_client_role as cr on 1=1 and cr.client_id = var_client_id
WHERE
    inc.id < 4 and cr.client_role_id is null;
    
    
 -- inser role table
 INSERT INTO `roles`(
    `name`,
    `guard_name`,
    `detail`,
    `system_create`,
    `client_role_id`,
    `student_specific`,
    `is_dafult_student_role`,
     `is_teacher_spacific`,
    `is_hidden`,
    `client_id`,
    `is_active`
)
SELECT
    cr.spatie_unique_name,
    'web',
    NULL,
    'n',
    cr.client_role_id,
    if(cr.role_name ='Student','y','n'),
    if(cr.role_name ='Student','y','n'),
    if(cr.role_name ='Teacher','y','n'),
    'n',
    var_client_id,
    'y'
FROM
    adm_trn_client_role AS cr
    LEFT JOIN roles on roles.client_role_id = cr.client_role_id
WHERE
    cr.client_id = var_client_id
    and roles.client_role_id is null;


-- Insert master data

    INSERT INTO `adm_mst_examination_name`(
    `name`,
    `client_id`,
    `description`,
    `is_active`,
    `created_by`,
    `created_at`,
    `updated_by`,
    `updated_at`
)
SELECT
    en.`name`,
    var_client_id,
    en.`description`,
    en.`is_active`,
    en.`created_by`,
    en.`created_at`,
    en.`updated_by`,
    en.`updated_at`
FROM
    adm_mst_examination_name AS en
LEFT JOIN (SELECT * FROM adm_mst_examination_name where client_id = var_client_id) AS t1
ON
    t1.name = en.name 
WHERE
    en.client_id = 1 AND t1.examination_name_id IS NULL;


-- insert gender

INSERT INTO `adm_mst_gender`(
    `name`,
    `client_id`,
    `description`,
    `is_active`,
    `created_by`,
    `created_at`,
    `updated_by`,
    `updated_at`
)
SELECT
    en.`name`,
    var_client_id,
    en.`description`,
    en.`is_active`,
    en.`created_by`,
    en.`created_at`,
    en.`updated_by`,
    en.`updated_at`
FROM
    adm_mst_gender en
LEFT JOIN (SELECT * FROM adm_mst_gender where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.gender_id IS NULL;


-- Insert Holy day

INSERT INTO `adm_mst_holy_day_type`(
   
    `client_id`,
    `name`,
    `is_active`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    var_client_id,
    en.`name`,
    en.`is_active`,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
FROM
    adm_mst_holy_day_type en
LEFT JOIN (SELECT * FROM adm_mst_holy_day_type where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.holy_type_id IS NULL;


-- Insert Question Type

INSERT INTO `adm_mst_question_type_label`(
 
    `question_type_id`,
    `menual_order`,
    `name`,
    `description`,
    `hint_text`,
    `is_active`,
    `client_id`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    en.`question_type_id`,
    en.`menual_order`,
    en.`name`,
    en.`description`,
    en.`hint_text`,
    en.`is_active`,
    var_client_id,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
FROM
    adm_mst_question_type_label en
LEFT JOIN (SELECT * FROM adm_mst_question_type_label where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.question_type_label_id IS NULL;



-- Insert adm_mst_question_difficulty

INSERT INTO `adm_mst_question_difficulty`(
    
    `name`,
    `description`,
    `status`,
    `is_active`,
    `client_id`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    en.`name`,
    en.`description`,
    en.`status`,
    en.`is_active`,
    var_client_id,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
FROM
    adm_mst_question_difficulty en
LEFT JOIN (SELECT * FROM adm_mst_question_difficulty where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.question_difficulty_id IS NULL;


-- Insert Section

INSERT INTO `adm_mst_section`(

    `client_id`,
    `name`,
    `description`,
    `created_at`,
    `created_by`,
    `is_active`,
    `updated_at`,
    `updated_by`
) 
SELECT

  
    var_client_id,
    en.`name`,
    en.`description`,
    en.`created_at`,
    en.`created_by`,
    en.`is_active`,
    en.`updated_at`,
    en.`updated_by`
   
FROM
    adm_mst_section en
LEFT JOIN (SELECT * FROM adm_mst_section where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.section_id IS NULL;   



-- INSERT adm_mst_question_categories


INSERT INTO `adm_mst_question_categories`(
 
    `menual_order`,
    `name`,
    `description`,
    `hint_text`,
    `status`,
    `is_active`,
    `client_id`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
 
    en.`menual_order`,
    en.`name`,
    en.`description`,
    en.`hint_text`,
    en.`status`,
    en.`is_active`,
    var_client_id,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
   
FROM
    adm_mst_question_categories en
LEFT JOIN (SELECT * FROM adm_mst_question_categories where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.question_categories_id IS NULL;      
>>>>>>> arivoo-satyajit




<<<<<<< HEAD
WHEN 'question' THEN

INSERT INTO `adm_tran_question`(`question_type_id`, `question_type_label_id`,`question_txt`, `client_id`, `created_by`, `bulk_import_details_id`)
SELECT
    t1.`question_type_id`,
    t1.question_type_label_id as `question_type_label_id`,
    t1.c1 as `question_txt`,
    t1.`client_id`,
    t1.client_id as `created_by`,
    t1.`bulk_import_details_id`
FROM
    (
    SELECT
        qtl.question_type_label_id,
        qtl.question_type_id,
        bid.c1,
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
        CASE WHEN q.question_type_id = 1 THEN CASE WHEN adm_incr.id = 1 AND bid.c6 = 'option1' THEN 'on' WHEN adm_incr.id = 2 AND bid.c6 = 'option2' THEN 'on' WHEN adm_incr.id = 3 AND bid.c6 = 'option3' THEN 'on' WHEN adm_incr.id = 4 AND bid.c6 = 'option4' THEN 'on' ELSE 'off'
END WHEN q.question_type_id = 2 THEN CASE WHEN adm_incr.id = 1 AND bid.c6 = 'option1' THEN 'on' WHEN adm_incr.id = 2 AND bid.c6 = 'option2' THEN 'on' WHEN adm_incr.id = 3 AND bid.c6 = 'option3' THEN 'on' WHEN adm_incr.id = 4 AND bid.c6 = 'option4' THEN 'on' ELSE 'off'
END WHEN q.question_type_id = 5 THEN 'on' WHEN q.question_type_id = 7 THEN 'on' ELSE 'on'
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
     
    WHERE p.question_id is null;



    INSERT INTO `adm_tran_question_tagging`(`courses_id`, `examination_name_id`, `label-0`, `label-1`, `label-2`, `label-3`, `label-4`, `label-5`, `label-6`, `label-7`, `question_difficulty_id`, `question_categories_id`,`question_id`, `created_by`)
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

    
    
    
ELSE
    SELECT 0;

 

end CASE; 
=======
    

>>>>>>> arivoo-satyajit
END