SELECT
    t4.*,
    t5.issue_certificate,
    t6.total_routine_student,
    t6.num_prasent_student,
   if(t6.num_student, t6.num_prasent_student * 100/t6.num_student,0) as attendence_percentage
    
FROM
    (
    SELECT
        bid.*,
        adm_incr.id AS incr_id
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_incr ON adm_incr.id < 6
    WHERE
        bid.rand_upload_lock = var_rand_upload_lock AND(
            (
                adm_incr.id = 1 AND bid.c5 IS NOT NULL
            ) OR(
                adm_incr.id = 2 AND bid.c7 IS NOT NULL
            ) OR(
                adm_incr.id = 3 AND bid.c9 IS NOT NULL
            ) OR(
                adm_incr.id = 4 AND bid.c11 IS NOT NULL
            ) OR(
                adm_incr.id = 5 AND bid.c13 IS NOT NULL
            )
        )
) AS bid_
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid_.bulk_import_header_id
JOIN adm_mst_courses AS mc
ON
    mc.course_code = bid_.c15
JOIN adm_tran_examination_schedule AS es
ON
    es.schedule_title = bid_.c1
JOIN adm_trn_term AS t
ON
    t.term_id = es.term_id AND t.term_name = bid_.c16 AND t.is_active = 'y'
JOIN adm_tran_examination_schedule_details AS sed
ON
    sed.examination_schedule_id = es.examination_schedule_id AND sed.mst_courses_id = mc.mst_courses_id AND sed.is_active = 'y'
JOIN adm_tran_venue AS v
ON
    v.is_active = 'y' AND(
        (
            v.name = bid_.c5 AND bid_.incr_id = 1
        ) OR(
            v.name = bid_.c7 AND bid_.incr_id = 2
        ) OR(
            v.name = bid_.c9 AND bid_.incr_id = 3
        ) OR(
            v.name = bid_.c11 AND bid_.incr_id = 4
        ) OR(
            v.name = bid_.c13 AND bid_.incr_id = 5
        )
    )
LEFT JOIN adm_tran_exam_schedule_room_allocation AS esra
ON
    esra.examination_schedule_details_id = sed.`examination_schedule_details_id` AND esra.venue_id = v.venue_id
WHERE
    bid_.rand_upload_lock = var_rand_upload_lock AND bid_.is_active = 'y' AND bid_.record_status = 'y' AND esra.exam_schedule_room_allocation_id IS NULL
GROUP BY
    sed.`examination_schedule_details_id`,
    v.venue_id
ORDER BY
    bid_.bulk_import_details_id;

update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock and bid.is_active='y' 
    and bid.record_status='y';


SELECT
    es.examination_schedule_id
INTO @var_examination_schedule_id
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_examination_schedule AS es
ON
    es.schedule_title = bid.c1
WHERE
    bid.rand_upload_lock = var_rand_upload_lock
LIMIT 1;


CALL `student_waise_room_allotment`(@var_examination_schedule_id);    



WHEN 'exam_routine' THEN


DELETE
ess.*
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN adm_mst_courses AS mc
ON
    mc.course_code = bid.c8
join adm_tran_examination_schedule as es on es.schedule_title = bid.c1
join adm_trn_term as t on t.term_id = es.term_id and t.term_name=bid.c9 AND t.is_active='y'
JOIN adm_tran_examination_schedule_details as sed on sed.examination_schedule_id=es.examination_schedule_id and sed.mst_courses_id = mc.mst_courses_id and sed.is_active='y'
JOIN adm_tran_examination_schedule_slot as ess on ess.examination_schedule_details_id=sed.examination_schedule_details_id
WHERE
    bid.rand_upload_lock = var_rand_upload_lock AND bid.is_active = 'y' AND bid.record_status = 'y' and ess.examination_schedule_slot_id is NOT null;




INSERT INTO `adm_tran_examination_schedule_slot`(
    `examination_schedule_details_id`,
    `date`,
    `start_time`,
    `duration`,
    `client_id`,
    `created_by`
)
SELECT
    sed.`examination_schedule_details_id`,
    bid.c5 as `date`,
    bid.c6 as `start_time`,
    bid.c7 as `duration`,
    bih.`client_id` as client_id,
    bih.`created_by` as created_by
FROM
    `adm_tran_bulk_import_details` AS bid
JOIN adm_tran_bulk_import_header AS bih
ON
    bih.bulk_import_header_id = bid.bulk_import_header_id
JOIN adm_mst_courses AS mc
ON
    mc.course_code = bid.c8
join adm_tran_examination_schedule as es on es.schedule_title = bid.c1
join adm_trn_term as t on t.term_id = es.term_id and t.term_name=bid.c9 AND t.is_active='y'
JOIN adm_tran_examination_schedule_details as sed on sed.examination_schedule_id=es.examination_schedule_id and sed.mst_courses_id = mc.mst_courses_id and sed.is_active='y'
left JOIN adm_tran_examination_schedule_slot as ess on ess.examination_schedule_details_id=sed.examination_schedule_details_id
WHERE
    -- bid.`bulk_import_header_id`=83
    bid.rand_upload_lock = var_rand_upload_lock AND bid.is_active = 'y' AND bid.record_status = 'y' and ess.examination_schedule_slot_id is null;


update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock and bid.is_active='y' 
    and bid.record_status='y';    

    



WHEN 'student_class_attendance' THEN
    
DELETE
sa.*
FROM
    `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id=bid.bulk_import_header_id
    JOIN adm_tran_routine as r on r.date = DATE(STR_TO_DATE(bid.`c3`, '%Y-%m-%dT%H:%i:%s')) and r.start_time =TIME(STR_TO_DATE(bid.`c3`, '%Y-%m-%dT%H:%i:%s')) and r.client_id=bih.client_id
    JOIN adm_tran_routine_header as rh on rh.routine_header_id = r.routine_header_id and rh.is_deleted='n'
    JOIN adm_tran_routine_header_section AS rhs
ON
    rhs.routine_header_id = r.routine_header_id
JOIN adm_tran_course_student as cs on cs.course_id = r.course_id and rhs.section_id=cs.section_id AND (if( cs.university_program_id, cs.university_program_id=rhs.university_program_id,1=1)) 
JOIN users as u on u.id = cs.user_id and u.email = bid.c2
JOIN adm_trn_student_attendence as sa on sa.student_id=cs.user_id and sa.routine_id=r.routine_id
left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id = r.routine_header_id AND (IF(cs.group_id,cs.group_id= rhg.group_id,1=1))
    
WHERE
    bid.rand_upload_lock = var_rand_upload_lock and bid.is_active='y' and bid.record_status='y';


INSERT INTO `adm_trn_student_attendence`(
    `student_id`,
    `routine_id`,
    `attendence_type`,
    `teacher_id`,
    `client_id`,
    `created_by`
)
SELECT
    cs.user_id as student_id,
    r.routine_id as routine_id,
    if(bid.c4='Present','1','0') as attendence_type,
    r.user_id as teacher_id,
    bih.client_id as client_id,
    bih.created_by as created_by
FROM
    `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id=bid.bulk_import_header_id
    JOIN adm_tran_routine as r on r.date = DATE(STR_TO_DATE(bid.`c3`, '%Y-%m-%dT%H:%i:%s')) and r.start_time =TIME(STR_TO_DATE(bid.`c3`, '%Y-%m-%dT%H:%i:%s')) and r.client_id=bih.client_id
    JOIN adm_tran_routine_header as rh on rh.routine_header_id = r.routine_header_id and rh.is_deleted='n'
    JOIN adm_tran_routine_header_section AS rhs
ON
    rhs.routine_header_id = r.routine_header_id
JOIN adm_tran_course_student as cs on cs.course_id = r.course_id and rhs.section_id=cs.section_id AND (if( cs.university_program_id, cs.university_program_id=rhs.university_program_id,1=1)) 
JOIN users as u on u.id = cs.user_id and u.email = bid.c2
LEFT JOIN adm_trn_student_attendence as sa on sa.student_id=cs.user_id and sa.routine_id=r.routine_id
left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id = r.routine_header_id AND (IF(cs.group_id,cs.group_id= rhg.group_id,1=1))
    
WHERE
    bid.rand_upload_lock = var_rand_upload_lock 
    and bid.is_active='y' 
    and bid.record_status='y'
    and sa.student_attendence_id is null 
    and bid.c4 is not null;



update

    `adm_tran_bulk_import_details` AS bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id=bid.bulk_import_header_id
    JOIN adm_tran_routine as r on r.date = DATE(STR_TO_DATE(bid.`c3`, '%Y-%m-%dT%H:%i:%s')) and r.start_time =TIME(STR_TO_DATE(bid.`c3`, '%Y-%m-%dT%H:%i:%s')) and r.client_id=bih.client_id
    JOIN adm_tran_routine_header as rh on rh.routine_header_id = r.routine_header_id and rh.is_deleted='n'
    JOIN adm_tran_routine_header_section AS rhs
ON
    rhs.routine_header_id = r.routine_header_id
JOIN adm_tran_course_student as cs on cs.course_id = r.course_id and rhs.section_id=cs.section_id AND (if( cs.university_program_id, cs.university_program_id=rhs.university_program_id,1=1)) 
JOIN users as u on u.id = cs.user_id and u.email = bid.c2
JOIN adm_trn_student_attendence as sa on sa.student_id=cs.user_id and sa.routine_id=r.routine_id
left JOIN adm_tran_routine_header_group as rhg on rhg.routine_header_id = r.routine_header_id AND (IF(cs.group_id,cs.group_id= rhg.group_id,1=1))
 set r.is_conducted = 'y'   
WHERE
    bid.rand_upload_lock = var_rand_upload_lock   and bid.is_active='y' 
    and bid.record_status='y';    




update adm_tran_bulk_import_details as bid
set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock and bid.is_active='y' 
    and bid.record_status='y';            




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
    `c`.`term_id` = 1 AND `r`.`date` <= CURDATE()
GROUP BY
        asur.academic_struct_id,cs.section_id

) as t6
 on t6.academic_struct_id = t4.academic_struct_id and t6.section_id = t4.section_id;
