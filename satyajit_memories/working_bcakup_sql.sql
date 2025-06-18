BEGIN
<<<<<<< HEAD
 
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
=======



 
DROP TEMPORARY TABLE IF EXISTS temp_op_table;
 
CREATE TEMPORARY TABLE temp_op_table
 
SELECT
 
    bid.bulk_import_details_id,bih.bulk_import_header_id,bih.module_name
 
FROM
 
    `adm_tran_bulk_import_details` as bid
 
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
 
WHERE
 
   CASE
 
    WHEN var_bulk_import_header_id = 0 THEN bid.bulk_import_details_id = var_bulk_import_details_id
 
    WHEN var_bulk_import_details_id = 0 THEN bid.bulk_import_header_id = var_bulk_import_header_id
 
    ELSE
 
    bid.bulk_import_header_id = var_bulk_import_header_id
 
    AND bid.bulk_import_details_id = var_bulk_import_details_id
 
    END
 
    ;
 
    
    select module_name,bulk_import_header_id INTO @staff,@bulk_import_header_id from temp_op_table LIMIT 1;
    
    
    
    
    UPDATE
    adm_tran_bulk_import_details
SET
 c1 = IF(c1 = '', NULL, c1),
c2 = IF(c2 = '', NULL, c2),
c3 = IF(c3 = '', NULL, c3),
c4 = IF(c4 = '', NULL, c4),
c5 = IF(c5 = '', NULL, c5),
c6 = IF(c6 = '', NULL, c6),
c7 = IF(c7 = '', NULL, c7),
c8 = IF(c8 = '', NULL, c8),
c9 = IF(c9 = '', NULL, c9),
c10 = IF(c10 = '', NULL, c10),
c11 = IF(c11 = '', NULL, c11),
c12 = IF(c12 = '', NULL, c12),
c13 = IF(c13 = '', NULL, c13),
c14 = IF(c14 = '', NULL, c14),
c15 = IF(c15 = '', NULL, c15),
c16 = IF(c16 = '', NULL, c16),
c17 = IF(c17 = '', NULL, c17),
c18 = IF(c18 = '', NULL, c18),
c19 = IF(c19 = '', NULL, c19),
c20 = IF(c20 = '', NULL, c20),
c21 = IF(c21 = '', NULL, c21),
c22 = IF(c22 = '', NULL, c22),
c23 = IF(c23 = '', NULL, c23),
c24 = IF(c24 = '', NULL, c24),
c25 = IF(c25 = '', NULL, c25),
c26 = IF(c26 = '', NULL, c26),
c27 = IF(c27 = '', NULL, c27),
c28 = IF(c28 = '', NULL, c28),
c29 = IF(c29 = '', NULL, c29),
c30 = IF(c30 = '', NULL, c30),
c31 = IF(c31 = '', NULL, c31),
c32 = IF(c32 = '', NULL, c32),
c33 = IF(c33 = '', NULL, c33),
c34 = IF(c34 = '', NULL, c34),
c35 = IF(c35 = '', NULL, c35),
c36 = IF(c36 = '', NULL, c36),
c37 = IF(c37 = '', NULL, c37),
c38 = IF(c38 = '', NULL, c38),
c39 = IF(c39 = '', NULL, c39),
c40 = IF(c40 = '', NULL, c40),
c41 = IF(c41 = '', NULL, c41),
c42 = IF(c42 = '', NULL, c42),
c43 = IF(c43 = '', NULL, c43),
c44 = IF(c44 = '', NULL, c44),
c45 = IF(c45 = '', NULL, c45),
c46 = IF(c46 = '', NULL, c46),
c47 = IF(c47 = '', NULL, c47),
c48 = IF(c48 = '', NULL, c48),
c49 = IF(c49 = '', NULL, c49),
c50 = IF(c50 = '', NULL, c50),
c51 = IF(c51 = '', NULL, c51),
c52 = IF(c52 = '', NULL, c52),
c53 = IF(c53 = '', NULL, c53),
c54 = IF(c54 = '', NULL, c54),
c55 = IF(c55 = '', NULL, c55),
c56 = IF(c56 = '', NULL, c56),
c57 = IF(c57 = '', NULL, c57),
c58 = IF(c58 = '', NULL, c58),
c59 = IF(c59 = '', NULL, c59),
c60 = IF(c60 = '', NULL, c60),
c61 = IF(c61 = '', NULL, c61),
c62 = IF(c62 = '', NULL, c62),
c63 = IF(c63 = '', NULL, c63),
c64 = IF(c64 = '', NULL, c64),
c65 = IF(c65 = '', NULL, c65),
c66 = IF(c66 = '', NULL, c66),
c67 = IF(c67 = '', NULL, c67),
c68 = IF(c68 = '', NULL, c68),
c69 = IF(c69 = '', NULL, c69),
c70 = IF(c70 = '', NULL, c70)
    
    
WHERE
    `bulk_import_header_id` = @bulk_import_header_id;
 
DELETE t1.* FROM adm_trn_bulk_import_validation_ind_status as t1
 
      JOIN temp_op_table on temp_op_table.bulk_import_details_id = t1.bulk_import_details_id;


 
    DROP TEMPORARY TABLE IF EXISTS temp_validation;
 
    CREATE TEMPORARY TABLE temp_validation
 
    SELECT t1.field_name, t2.validation_query
 
    FROM `adm_trn_bulk_import_validation` AS t1
 
    JOIN `adm_mst_bulk_import_validation_rule` AS t2

    
    ON t1.rule_id = t2.rule_id 

    JOIN `adm_tran_bulk_import_header` as bih 
    ON bih.client_id = t1.client_id 
    AND bih.`bulk_import_header_id` = @bulk_import_header_id

    WHERE t1.module_name = @staff
    ;





    SELECT COUNT(*) into @have_check_validation FROM temp_validation;

    IF @have_check_validation != 0 THEN


        set @case_state := ' ,case ';
     
        set @sub_sql := '';
        while (SELECT COUNT(*) FROM temp_validation) do
     
        begin
     
       SELECT field_name,validation_query INTO @field_name,@validation_query FROM temp_validation LIMIT 1;
     
     
        set @sub_sql := CONCAT(@sub_sql,@case_state,"WHEN t3.field_name = '",@field_name,"' then bid.",@field_name);
     
        set @case_state := ' ';
     
        DELETE FROM temp_validation WHERE field_name = @field_name
     
        and validation_query = @validation_query;
     
        end;
     
        end while;

     
     
        set @sub_sql := CONCAT(@sub_sql,' ELSE null end as col_val');


     
        
     
     
        
     




    DROP TEMPORARY TABLE IF EXISTS temp_validation_result;  
     
    set @tst = CONCAT("
     
    CREATE TEMPORARY TABLE temp_validation_result
     
    select
     
    t5.*
    ,CASE
     
        WHEN  (t5.validation_query = 'IS NULL' AND t5.col_val is not null)   THEN 'Valid'
     
           WHEN  t5.col_val  REGEXP t5.validation_query THEN 'Valid'
     
          ELSE 'Invalid'
     
        END AS result_status
     
        FROM(
     
    SELECT
     
        bid.bulk_import_details_id ,bid.bulk_import_header_id,record_status,t3.*",@sub_sql,"
     
        from(
     
          select t1.field_name,t1.rule_id,t1.fieldvalidation_id,t2.validation_query
     
    FROM `adm_trn_bulk_import_validation` AS t1
    JOIN adm_tran_bulk_import_header as bih on bih.client_id = t1.client_id and bih.`bulk_import_header_id` = '",@bulk_import_header_id,"'

     
    JOIN `adm_mst_bulk_import_validation_rule` AS t2
     
    ON t1.rule_id = t2.rule_id WHERE t1.module_name = '",@staff,"'
     
      ) as t3
    JOIN  adm_tran_bulk_import_details  as bid on 1=1
     
    JOIN temp_op_table on bid.bulk_import_details_id = temp_op_table.bulk_import_details_id) as t5");
    
     
    UPDATE `adm_tran_bulk_import_header` SET `process_status` = 'vf' WHERE bulk_import_header_id = @bulk_import_header_id;
     
    PREPARE stmt FROM @tst;
     
    EXECUTE stmt;
    

    INSERT INTO adm_trn_bulk_import_validation_ind_status (`field_name`, `status`, `bulk_import_details_id`, `fieldvalidation_id`)
     
    SELECT
     
    
     
    vr.field_name as field_name
     
    ,'y' as status
     
    ,vr.bulk_import_details_id as bulk_import_details_id
     
    ,vr.  fieldvalidation_id as fieldvalidation_id
    from  temp_validation_result as vr
     
    where vr.result_status = 'Invalid';

END IF;






/*List value  validation*/

CASE(@staff)
WHEN 'staff' THEN

/*Gender Check*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_gender AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c4'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.gender_id IS NOT NULL AND ivis.status IS NOT NULL;
>>>>>>> dc15e6abbfa022618780ca0e6870f6f5fd86ff26

/*Role Check*/

<<<<<<< HEAD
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
   ,up.academic_struct_id as academic_struct_id
    ,up.academic_struct_id as last_login_auth_struct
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


    INSERT INTO `adm_tran_program_student`( `university_program_id`
        , `user_id`, `term_id`,`academic_struct_id`, `client_id`
        , `is_active`, `created_by`,`program_id`,`section_id`)
    select t1.university_program_id 
    ,t1.user_id
    ,t1.term_id
    ,t1.academic_struct_id
    ,t1.client_id
    ,t1.is_active
    ,t1.created_by
    ,t1.program_id
    ,t1.section_id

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

    FROM
    `adm_tran_bulk_import_details` as bid
    JOIN adm_tran_bulk_import_header as bih on bih.bulk_import_header_id = bid.bulk_import_header_id
    join users as u on u.bulk_data_transfer_lock = bid.rand_upload_lock and u.email = bid.c5
    JOIN adm_mst_university_program as p on p.client_id = bih.client_id AND p.name = bid.c8
    JOIN adm_trn_term t on t.client_id = bih.client_id and t.term_name = bid.c9
    JOIN adm_mst_program as mp on mp.name = bid.c10 and mp.client_id = bih.client_id
    Left JOIN adm_mst_section as ms on ms.name=bid.c11 and ms.client_id = bih.client_id
    WHERE bid.rand_upload_lock = var_rand_upload_lock    
    ) as t1
    LEFT JOIN adm_tran_program_student as ps on ps.university_program_id=t1.university_program_id and ps.user_id = t1.user_id and ps.term_id = t1.term_id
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
left JOIN adm_tran_academic_struct as acs on acs.name = bid.c15 and acs.client_id = bih.client_id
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
    JOIN adm_mst_examination_name as g on g.examination_name_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_examination_name`(`client_id`, `name`, `erp_id`, `created_by`)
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
    left JOIN adm_mst_examination_name as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.examination_name_id is null;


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
    JOIN adm_mst_question_difficulty as g on g.question_difficulty_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_question_difficulty`(`client_id`, `name`, `erp_id`, `created_by`)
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
    left JOIN adm_mst_question_difficulty as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.question_difficulty_id is null;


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
    JOIN adm_mst_question_categories as g on g.question_categories_id = bid.c1 and bih.client_id = g.client_id
    SET
        g.name = bid.c2,
        g.erp_id = bid.c3,
        bid.is_active = 'n'

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock;


INSERT INTO `adm_mst_question_categories`(`client_id`, `name`, `erp_id`, `created_by`)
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
    left JOIN adm_mst_question_categories as p on p.client_id = t1.client_id 
     and p.name = t1.c2
     
    WHERE p.question_categories_id is null;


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
        bid.c3
  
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


INSERT INTO `adm_mst_university_program`( `name`,`award_id`,`degree_type_id`,`code`,`duration`,`description`, `academic_group_id`,`academic_struct_id`,`client_id`,  `is_active`,`created_by`,`erp_id`)
SELECT


        t1.c2,
        t1.award_id,
        t1.degree_type_id,
        
        t1.c5,
        t1.program_id,
        t1.c7,
        t1.academic_group_id,
        t1.academic_struct_id,
        
        t1.client_id,
        t1.is_active,
        t1.created_by,
        t1.c8
    
  
FROM
    (
    SELECT
     
        bid.c2,
        aw.award_id,
        dt.degree_type_id,
        
        bid.c5,
        ppp.program_id,
        bid.c7,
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
    JOIN adm_mst_program as ppp on ppp.name=bid.c6 and ppp.client_id =u.client_id   
        
    LEFT JOIN adm_mst_award as aw on aw.name = bid.c3 and u.client_id = aw.client_id
    LEFT JOIN adm_mst_degree_type as dt on dt.name = bid.c4 and u.client_id = dt.client_id
    LEFT JOIN adm_tran_academic_struct as tas on tas.name=bid.c1 and u.client_id=tas.client_id and tas.academic_type_id = 2

    WHERE
        bid.rand_upload_lock = var_rand_upload_lock and bid.is_active ='y' and bid.c9='0'  
     ) as t1
    left JOIN adm_mst_university_program as p on p.client_id = t1.client_id and p.name = t1.c2
        WHERE p.university_program_id is null;


    update adm_tran_bulk_import_details as bid
        set bid.is_active = 'n' WHERE bid.rand_upload_lock = var_rand_upload_lock;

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
=======
DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_trn_client_role AS cr
ON
    cr.role_name = bid.c8
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c8'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.client_role_id IS NOT NULL AND ivis.status IS NOT NULL;


/*Account Check*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c10
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c10'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'teacher' THEN


/*Gender Check*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_gender AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c4'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.gender_id IS NOT NULL AND ivis.status IS NOT NULL;

/*Role Check*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_trn_client_role AS cr
ON
    cr.role_name = bid.c9
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c9'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.client_role_id IS NOT NULL AND ivis.status IS NOT NULL;


/*Account Check*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c10
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c10'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'student' THEN



/*Gender Check*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_gender AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c4'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.gender_id IS NOT NULL AND ivis.status IS NOT NULL;


/*Un Program*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_university_program AS cr
ON
    cr.name = bid.c8
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c8'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



/*Admission Term*/


DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_trn_term AS cr
ON
    cr.term_name = bid.c9
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c9'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.term_name IS NOT NULL AND ivis.status IS NOT NULL;



/*Semester*/


DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_program AS cr
ON
    cr.name = bid.c10
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c10'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;




/*Section*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_section AS cr
ON
    cr.name = bid.c11
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c11'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'program' THEN



/*Department*/


DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c7
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c7'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



/*Level Of Study*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_award AS cr
ON
    cr.name = bid.c2
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c2'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


/*Degree Type*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_degree_type AS cr
ON
    cr.name = bid.c3
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c3'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/*Duration*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_program AS cr
ON
    cr.name = bid.c5
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c5'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


/* program End */

/* start programs_bulk_data_modify */
WHEN 'programs_bulk_data_modify' THEN



/*Department*/


DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c1
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c1'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



/*Level Of Study*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_award AS cr
ON
    cr.name = bid.c3
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c3'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


/*Degree Type*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_degree_type AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c4'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/*Duration*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_program AS cr
ON
    cr.name = bid.c6
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c6'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


/* programs_bulk_data_modify End */

WHEN 'course_master' THEN


/* Template */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_course_template_header AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c4'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/* Level Of Study */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_award AS cr
ON
    cr.name = bid.c5
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c5'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/* Course Type */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_course_type AS cr
ON
    cr.name = bid.c6
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c6'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


/* Account */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c11
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c11'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/*Department*/

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c12
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c12'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

WHEN 'question' THEN

/* Question Type */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_question_type AS qt
ON
    qt.name = bid.c10
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c10'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND qt.name IS NOT NULL AND ivis.status IS NOT NULL;


/* start course_master_bulk_data_modify */

WHEN 'course_master_bulk_data_modify' THEN

/*Department*/


DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c12
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c12'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/* Template */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_course_template_header AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c4'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/* Level Of Study */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_award AS cr
ON
    cr.name = bid.c5
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c5'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/* Course Type */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_course_type AS cr
ON
    cr.name = bid.c6
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c6'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


/* Account */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c11
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c11'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;

/* end course_master_bulk_data_modify */



WHEN 'question' THEN

/* Question Type */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_question_type AS qt
ON
    qt.name = bid.c10
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c10'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND qt.name IS NOT NULL AND ivis.status IS NOT NULL;

WHEN 'gender' THEN

/* Gender Type */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
LEFT JOIN adm_mst_gender AS mg
ON
    mg.name = bid.c1
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c1'

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6      

WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND mg.gender_id IS NOT NULL AND ivis.status IS NOT NULL and iv.fieldvalidation_id is not null;



WHEN 'student_profile_image' THEN
/* student_profile_image */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid

JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c1'
JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 8  
LEFT JOIN users AS cr
ON
    cr.identification_number = bid.c1
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.identification_number IS NOT NULL AND ivis.status IS NOT NULL;

/* profile image Exist */

DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid

JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c1'
JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 9  
left JOIN users AS cr
ON
    cr.identification_number = bid.c1
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.identification_number IS NOT NULL AND ivis.status IS NOT NULL;


DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid

JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c1'
JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 9  
JOIN users AS cr
ON
    cr.identification_number = bid.c1 and cr.user_img is null
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.identification_number IS NOT NULL AND ivis.status IS NOT NULL;


/*is image name equality identification number*/
 
DELETE
    ivis.*
FROM
    `adm_tran_bulk_import_details` AS bid
 
JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c2' and 
     bid.c2 LIKE CONCAT('%', bid.c1, '%')
    JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 10  

WHERE
    `bulk_import_header_id` = @bulk_import_header_id;






else
select 'satyajit' as name;
end CASE;




/*List value  validation End*/


update adm_tran_bulk_import_details

    set record_status = 'n'
    where bulk_import_details_id = var_bulk_import_details_id;

update adm_tran_bulk_import_details as bid
 
LEFT JOIN(
 
SELECT
 
    ivis.*
 
FROM
 
    `adm_trn_bulk_import_validation_ind_status` AS ivis
 
JOIN adm_trn_bulk_import_validation AS biv
 
ON
 
    biv.fieldvalidation_id = ivis.fieldvalidation_id AND biv.status = 'y'

    JOIN adm_tran_bulk_import_header as bih on bih.client_id = biv.client_id and bih.`bulk_import_header_id` = @bulk_import_header_id


    ) as t1 on t1.bulk_import_details_id = bid.bulk_import_details_id
 
    set bid.record_status = 'y'
 
    WHERE bid.bulk_import_header_id = @bulk_import_header_id and t1.bulk_import_details_id is null;

update adm_tran_bulk_import_header as bih
 
left JOIN(
 
SELECT
 
    *
 
FROM
 
    `adm_tran_bulk_import_details`
 
WHERE
 
    `bulk_import_header_id` = @bulk_import_header_id and `record_status` = 'n') as t1 on t1.`bulk_import_header_id` = bih.bulk_import_header_id
 
    set bih.process_status = 'vs'
 
    WHERE t1.bulk_import_header_id is null and bih.bulk_import_header_id = @bulk_import_header_id;    
 
>>>>>>> dc15e6abbfa022618780ca0e6870f6f5fd86ff26
END