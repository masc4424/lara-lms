BEGIN

SELECT
    @var_user_type := nh.user_type
FROM
    `adm_trn_notification_headers` AS nh
WHERE
    nh.`notification_header_id` = var_notification_header_id;

CASE(@var_user_type)



/*WHEN  'a' THEN

INSERT INTO `adm_trn_notification_users`(`notification_header_id`,
    `user_id`,
   `client_id`,`created_by`) 


  SELECT 

  t1.notification_header_id
  ,t1.id
  ,t1.client_id
  ,t1.created_by 


  FROM
 (
    SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by

FROM
    `users` as u 
    JOIN model_has_roles as mhr on mhr.model_id = u.id
    JOIN roles as r on r.id = mhr.role_id
    JOIN adm_trn_notification_headers as nh on nh.client_id = u.client_id 
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id and r.student_specific = 'n' and r.is_teacher_spacific = 'n' and nh.client_id = nie.client_id
WHERE 
nh.notification_header_id =var_notification_header_id and nie.is_staff = 'y' GROUP by u.id


UNION

SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `users` as u 
    JOIN model_has_roles as mhr on mhr.model_id = u.id
    JOIN roles as r on r.id = mhr.role_id
    JOIN adm_trn_notification_headers as nh on nh.client_id = u.client_id 
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id  and r.is_teacher_spacific = 'y' and nh.client_id = nie.client_id
WHERE 
nh.notification_header_id =var_notification_header_id and nie.is_teacher = 'y' GROUP by u.id


UNION

SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `users` as u 
    JOIN model_has_roles as mhr on mhr.model_id = u.id
    JOIN roles as r on r.id = mhr.role_id
    JOIN adm_trn_notification_headers as nh on nh.client_id = u.client_id 
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id  and r.student_specific = 'y' and nh.client_id = nie.client_id
WHERE 
nh.notification_header_id =var_notification_header_id and nie.is_student = 'y' GROUP by u.id

) as t1 
left JOIN adm_trn_notification_users as nu 
on nu.notification_header_id= t1.notification_header_id 
 and nu.user_id=t1.id
 where nu.notification_header_id is null;

*/

SELECT 'amit' as amit;
 ELSE 
  


    SELECT
    @var_model_type := nie.module
    FROM
    `adm_trn_notification_headers` AS nh
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id
    WHERE
    nh.`notification_header_id` = var_notification_header_id limit 1;

    case(@var_model_type)
        when 'account' then

        drop table if exists temp_child_relation;
        CREATE TEMPORARY TABLE temp_child_relation

        WITH RECURSIVE ParentHierarchy AS (
        SELECT ac.academic_struct_id,ac.parent_academic_struct_id,nie.notification_ind_entity_id
        FROM adm_tran_academic_struct as ac
        INNER JOIN adm_trn_notification_ind_entities as nie on nie.account_structure_id = ac.academic_struct_id 
        and nie.notification_header_id = var_notification_header_id

        UNION ALL
        SELECT t.academic_struct_id,t.parent_academic_struct_id,ph.notification_ind_entity_id
        FROM adm_tran_academic_struct as t



        INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
        )
        SELECT * FROM ParentHierarchy;


           drop table if exists temp_child_relation_teacher;
        CREATE TEMPORARY TABLE temp_child_relation_teacher

        WITH RECURSIVE ParentHierarchy AS (
        SELECT ac.academic_struct_id,ac.parent_academic_struct_id,nie.notification_ind_entity_id
        FROM adm_tran_academic_struct as ac
        INNER JOIN adm_trn_notification_ind_entities as nie on nie.account_structure_id = ac.academic_struct_id 
        and nie.notification_header_id = var_notification_header_id

        UNION ALL
        SELECT t.academic_struct_id,t.parent_academic_struct_id,ph.notification_ind_entity_id
        FROM adm_tran_academic_struct as t



        INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
        )
        SELECT * FROM ParentHierarchy;


   drop table if exists temp_child_relation_student;
        CREATE TEMPORARY TABLE temp_child_relation_student

        WITH RECURSIVE ParentHierarchy AS (
        SELECT ac.academic_struct_id,ac.parent_academic_struct_id,nie.notification_ind_entity_id
        FROM adm_tran_academic_struct as ac
        INNER JOIN adm_trn_notification_ind_entities as nie on nie.account_structure_id = ac.academic_struct_id 
        and nie.notification_header_id = var_notification_header_id

        UNION ALL
        SELECT t.academic_struct_id,t.parent_academic_struct_id,ph.notification_ind_entity_id
        FROM adm_tran_academic_struct as t



        INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
        )
        SELECT * FROM ParentHierarchy;





    INSERT INTO `adm_trn_notification_users`(`notification_header_id`,
    `user_id`,
    `client_id`,`created_by`) 


  SELECT 

  t1.notification_header_id
  ,t1.id
  ,t1.client_id
  ,t1.created_by 


  FROM
 (
    SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by

FROM
    `users` as u 
    JOIN model_has_roles as mhr on mhr.model_id = u.id
    JOIN roles as r on r.id = mhr.role_id

    JOIN adm_trn_notification_headers as nh on nh.client_id = u.client_id 
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id 
     and r.student_specific = 'n' 
     and r.is_teacher_spacific = 'n' 
     and nh.client_id = nie.client_id
    JOIN temp_child_relation  on temp_child_relation.notification_ind_entity_id = nie.notification_ind_entity_id
    JOIN adm_trn_academic_structure_user_role as asur  on asur.user_id = mhr.model_id 
        and asur.role_id = mhr.role_id and asur.academic_struct_id = temp_child_relation.academic_struct_id

WHERE 
nh.notification_header_id =var_notification_header_id and nie.is_staff = 'y' GROUP by u.id


UNION

SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `users` as u 
    JOIN model_has_roles as mhr on mhr.model_id = u.id
    JOIN roles as r on r.id = mhr.role_id
    JOIN adm_trn_notification_headers as nh on nh.client_id = u.client_id 
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id  and r.is_teacher_spacific = 'y' and nh.client_id = nie.client_id
    
    JOIN temp_child_relation_teacher  on temp_child_relation_teacher.notification_ind_entity_id = nie.notification_ind_entity_id
    JOIN adm_trn_academic_structure_user_role as asur  on asur.user_id = mhr.model_id 
    and asur.role_id = mhr.role_id and asur.academic_struct_id = temp_child_relation_teacher.academic_struct_id

   

WHERE 
nh.notification_header_id =var_notification_header_id and nie.is_teacher = 'y' GROUP by u.id


UNION

SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `users` as u 
    JOIN model_has_roles as mhr on mhr.model_id = u.id
    JOIN roles as r on r.id = mhr.role_id
    JOIN adm_trn_notification_headers as nh on nh.client_id = u.client_id 
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id  and r.student_specific = 'y' and nh.client_id = nie.client_id

    JOIN temp_child_relation_student  on temp_child_relation_student.notification_ind_entity_id = nie.notification_ind_entity_id
    JOIN adm_trn_academic_structure_user_role as asur  on asur.user_id = mhr.model_id 
    and asur.role_id = mhr.role_id and asur.academic_struct_id = temp_child_relation_student.academic_struct_id

    
WHERE 
nh.notification_header_id =var_notification_header_id 
and nie.is_student = 'y' GROUP by u.id

) as t1

left JOIN adm_trn_notification_users as nu 
on nu.notification_header_id= t1.notification_header_id 
 and nu.user_id=t1.id
 where nu.notification_header_id is null;





WHEN 'course' THEN

INSERT INTO `adm_trn_notification_users`(`notification_header_id`,
    `user_id`,
    `client_id`,`created_by`)

SELECT 

t1.notification_header_id
,t1.id
,t1.client_id
,t1.created_by 


FROM
(     

SELECT
    nh.notification_header_id
    ,cs.user_id as id
   
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `adm_trn_notification_headers` as nh
    JOIN adm_trn_notification_ind_entities as nie on nh.notification_header_id = nie.notification_header_id
    JOIN adm_tran_course_student as cs on cs.course_id = nie.courses_id
    and if(nie.section_id is NOT null,cs.section_id = nie.section_id,1=1)
    and if(nie.is_teacher ='n' and nie.is_student = 'n',1=1,nie.is_student = 'y') 
    where nh.notification_header_id = var_notification_header_id GROUP by cs.user_id
    
    UNION
    
SELECT
    nh.notification_header_id
    ,cs.user_id as id
   
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `adm_trn_notification_headers` as nh
    JOIN adm_trn_notification_ind_entities as nie on nh.notification_header_id = nie.notification_header_id
    JOIN adm_trn_course_user as cs on cs.course_id = nie.courses_id
    and if(nie.section_id is NOT null,cs.section_id = nie.section_id,1=1)
    and if(nie.is_teacher ='n' and nie.is_student = 'n',1=1,nie.is_teacher = 'y') 
    where nh.notification_header_id = var_notification_header_id GROUP by cs.user_id

    ) as t1

left JOIN adm_trn_notification_users as nu 
on nu.notification_header_id= t1.notification_header_id 
 and nu.user_id=t1.id
 where nu.notification_header_id is null; 


 WHEN 'program' THEN

 INSERT INTO `adm_trn_notification_users`(`notification_header_id`,
    `user_id`,
    `client_id`,`created_by`)

SELECT 

t1.notification_header_id
,t1.id
,t1.client_id
,t1.created_by 


FROM
( 

 SELECT
    nh.notification_header_id
    ,ps.user_id as id
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `adm_trn_notification_headers` AS nh
    JOIN adm_trn_notification_ind_entities as nie on nie.notification_header_id = nh.notification_header_id
    JOIN adm_tran_program_student as ps on ps.university_program_id = nie.university_program_id and ps.term_id = nie.term_id and if(nie.program_id is not null, nie.program_id = ps.program_id,1=1)
WHERE
    nh.notification_header_id = var_notification_header_id GROUP BY ps.user_id

    ) as t1

left JOIN adm_trn_notification_users as nu 
on nu.notification_header_id= t1.notification_header_id 
 and nu.user_id=t1.id
 where nu.notification_header_id is null; 




        


else


 INSERT INTO `adm_trn_notification_users`(`notification_header_id`,
    `user_id`,
    `client_id`,`created_by`)

SELECT 

t1.notification_header_id
,t1.id
,t1.client_id
,t1.created_by 


FROM
( 
    


    SELECT
    nh.notification_header_id
    ,u.id
    ,nh.client_id
    ,nh.client_id as created_by
FROM
    `adm_trn_notification_headers` AS nh
   JOIN adm_trn_notification_selective_mails as nsm on nsm.notification_header_id = nh.notification_header_id
   JOIN users as u on u.email = nsm.email
WHERE
    nh.notification_header_id = var_notification_header_id GROUP BY u.id

) as t1

left JOIN adm_trn_notification_users as nu 
on nu.notification_header_id= t1.notification_header_id 
 and nu.user_id=t1.id
 where nu.notification_header_id is null;     



END CASE;





END CASE;




END