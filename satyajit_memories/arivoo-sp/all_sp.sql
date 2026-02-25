DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `bulkUploadFromValidation`(IN `var_bulk_import_details_id` INT, IN `var_bulk_import_header_id` INT)
BEGIN
 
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
 
    -- SELECT * from temp_op_table;
    select module_name,bulk_import_header_id INTO @staff,@bulk_import_header_id from temp_op_table LIMIT 1;
    -- select @staff;
    -- delete exiting data
 
DELETE t1.* FROM adm_trn_bulk_import_validation_ind_status as t1
 
      JOIN temp_op_table on temp_op_table.bulk_import_details_id = t1.bulk_import_details_id;


 
    DROP TEMPORARY TABLE IF EXISTS temp_validation;
 
    CREATE TEMPORARY TABLE temp_validation
 
    SELECT t1.field_name, t2.validation_query
 
    FROM `adm_trn_bulk_import_validation` AS t1
 
    JOIN `adm_mst_bulk_import_validation_rule` AS t2
 
    ON t1.rule_id = t2.rule_id WHERE t1.module_name = @staff;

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


     
        -- SELECT @sub_sql;
     
     
        -- end prepersta=etement
     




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
     
    JOIN `adm_mst_bulk_import_validation_rule` AS t2
     
    ON t1.rule_id = t2.rule_id WHERE t1.module_name = '",@staff,"'
     
      ) as t3
    JOIN  adm_tran_bulk_import_details  as bid on 1=1
     
    JOIN temp_op_table on bid.bulk_import_details_id = temp_op_table.bulk_import_details_id) as t5");
    -- select @tst;
     
    UPDATE `adm_tran_bulk_import_header` SET `process_status` = 'vf' WHERE bulk_import_header_id = @bulk_import_header_id;
     
    PREPARE stmt FROM @tst;
     
    EXECUTE stmt;
    -- SELECT  * from temp_validation_result;

    INSERT INTO adm_trn_bulk_import_validation_ind_status (`field_name`, `status`, `bulk_import_details_id`, `fieldvalidation_id`)
     
    SELECT
     
    -- *
     
    vr.field_name as field_name
     
    ,'y' as status
     
    ,vr.bulk_import_details_id as bulk_import_details_id
     
    ,vr.  fieldvalidation_id as fieldvalidation_id
    from  temp_validation_result as vr
     
    where vr.result_status = 'Invalid';

END IF;

update adm_tran_bulk_import_details as bid
 
LEFT JOIN(
 
SELECT
 
    ivis.*
 
FROM
 
    `adm_trn_bulk_import_validation_ind_status` AS ivis
 
JOIN adm_trn_bulk_import_validation AS biv
 
ON
 
    biv.fieldvalidation_id = ivis.fieldvalidation_id AND biv.status = 'y') as t1 on t1.bulk_import_details_id = bid.bulk_import_details_id
 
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
 
END$$
DELIMITER ;































DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `cour_exam_examascontain`(IN `examination_id` INT, IN `course_id` INT, IN `lib_id` INT, IN `created_by` INT)
BEGIN
declare var_end_date date;
declare var_term_id int;
declare var_client_id int;
declare var_assign_teacher_id int;
-- insert in adm_tran_course_content
INSERT into adm_tran_course_content(media_type_id,
media_title,
media_path,
created_by)
SELECT if(ex.exam_type='q',8,9) as media_type_id,
ex.name as media_path,
ex.examination_id as media_path,
created_by as created_by
FROM adm_tran_examination as ex WHERE ex.examination_id = examination_id;
 
-- select course_content_id into adm_tran_course_content 
set @course_content_id = (select course_content_id from adm_tran_course_content order BY course_content_id DESC limit 1);
 
insert into adm_tran_course_structure_content_session(
 
    course_structure_id,
    course_content_id,
    term_id,
    created_by
)
select lib_id as course_structure_id,
@course_content_id as course_content_id,
c.term_id as term_id,
created_by as created_by
from courses as c WHERE c.id = course_id;
 
-- update adm_tran_examination
 
 
select end_date into var_end_date from courses as c  join adm_trn_term as tt on tt.term_id = c.term_id where c.id= course_id limit 1;
 
update adm_tran_examination
 
set start_time = NOW(),
end_at = var_end_date,
is_publish='on',
is_examination_paper_generate='on',
examination_step_complete = 'on'

 

 
  where examination_id = examination_id;
  
  select u.client_id into var_client_id from users as u   where u.id= created_by limit 1;
 INSERT into adm_tran_assign_exam_student(examination_id,
student_id,
client_id,
created_by
)
SELECT
examination_id as examination_id,
`user_id` as student_id,
var_client_id as client_id,
created_by as created_by 

 

FROM
`adm_tran_course_student` AS cs
LEFT JOIN adm_tran_assign_exam_student as aes on aes.student_id =cs.user_id
WHERE cs.course_id = course_id
and aes.student_id is null;

 


INSERT into adm_tran_assign_exam_teacher(
examination_id,
teacher_id,
client_id,
created_by
)

 

SELECT
examination_id as examination_id,
cu.user_id,
var_client_id as client_id,
created_by as created_by 
FROM
`adm_trn_course_user` AS cu
join adm_tran_examination as e on 1=1
LEFT JOIN adm_tran_assign_exam_teacher as aet on aet.teacher_id = cu.user_id

 

WHERE
cu.course_id = course_id
and e.exam_type = 'a'
and e.examination_id  = examination_id
and aet.teacher_id is null;

 


-- tempurary solution

 

select cu.user_id into var_assign_teacher_id from adm_trn_course_user as cu   where cu.course_id = course_id limit 1;
 

 

INSERT into adm_tran_assign_exam_teacher_student(
    examination_id,
    assign_exam_teacher__id,
    assign_exam_student_id
    )
SELECT
    examination_id as examination_id,
    var_assign_teacher_id as assign_exam_teacher__id,
    aes.student_id
    
FROM
    adm_tran_assign_exam_student AS aes
    JOIN adm_tran_examination as e on aes.examination_id = e.examination_id AND e.exam_type = 'a'
    LEFT JOIN adm_tran_assign_exam_teacher_student as ets on ets.examination_id = aes.examination_id and  ets.assign_exam_student_id = aes.student_id
WHERE
    aes.examination_id = examination_id
    and ets.assign_exam_teacher_student_id is null;
 
 
END$$
DELIMITER ;
















DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_DefaultDataSetClient`(IN `var_client_id` INT)
BEGIN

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
    WHEN inc.id = 1 THEN concat(var_client_id,'_','Admin')
    WHEN inc.id =2 THEN concat(var_client_id,'_','Teacher')
    ELSE
    concat(var_client_id,'_','Student')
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
    'n',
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




    

END$$
DELIMITER ;

















DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `sp_getAllexamResultByStudentID`(IN `var_student_id` INT, IN `var_course_id` INT)
BEGIN
declare varsubsql longtext;
declare varcolname longtext;


SELECT
   group_concat(distinct concat(' max(if(t.examination_configuration_id=',ec.examination_configuration_id,',round(((t.get_marks/t.total_marks)*100),2),NULL)) as \'',ec.examination_configuration_id,'-get_percentage\''))  
  , group_concat(distinct concat(' max(if(t.examination_configuration_id=',ec.examination_configuration_id,',t.configuration_name,NULL)) as \'',ec.examination_configuration_id,'-get_percentage\''))
 into varsubsql,varcolname


FROM
    `adm_tran_result_details` as rd
    
    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
    JOIN adm_tran_student_examination as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
 JOIN (select examination_configuration_id,count(distinct examination_configuration_details_id) as total_group 
        from  adm_mst_examination_configuration_details 
        group by examination_configuration_id having total_group=1) as grp 
        on grp.examination_configuration_id = ec.examination_configuration_id
 where if(',var_student_id,'!=0,rd.`student_id`=',var_student_id,',1=1)
 and if(',var_course_id,'!=0,ecd.`course_id`=',var_course_id,',1=1)
 ;



SET @sql = concat('
 select \'Student ID\' as student_id,
\'Student Name\' as full_name,
 \'System Generate ID\' as system_generte_id,
 ', varcolname,'                
 
 FROM
(
SELECT
    rd.`student_id`,
    ec.examination_configuration_id,
    ec.configuration_name,
    sum(COALESCE(rd.weightage,0)) as get_marks,
    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks
FROM
    `adm_tran_result_details` as rd
    
    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
    JOIN adm_tran_student_examination as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
JOIN (select examination_configuration_id,count(distinct examination_configuration_details_id) as total_group 
        from  adm_mst_examination_configuration_details 
        group by examination_configuration_id having total_group=1) as grp 
        on grp.examination_configuration_id = ec.examination_configuration_id
 
    where if(',var_student_id,'!=0,rd.`student_id`=',var_student_id,',1=1)
and if(',var_course_id,'!=0,ecd.`course_id`=',var_course_id,',1=1)
    GROUP BY rd.`student_id`,
    ec.examination_configuration_id
    ) as t   
   
   union 
 select t1.* from 
    (
SELECT
    t.`student_id`,
   t.full_name,
    t.system_generte_id,
   ',varsubsql,'
FROM
(
SELECT
    rd.`student_id`,
    u.full_name,
    std.system_generte_id,
    ec.examination_configuration_id,
    ec.configuration_name,
    sum(COALESCE(rd.weightage,0)) as get_marks,
    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks
FROM
    `adm_tran_result_details` as rd
    
    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_details_id =rd.examination_configuration_details_id
    JOIN adm_mst_examination_configuration ec on ec.examination_configuration_id = ecd.examination_configuration_id
    JOIN adm_tran_examination_question as eq on eq.examination_id = rd.examination_id and eq.question_id = rd.question_id
    JOIN adm_tran_student_examination as se on se.examination_configuration_details_id = rd.examination_configuration_details_id and se.assign_exam_student_id = rd.assign_exam_student_id and se.question_id = rd.question_id
JOIN (select examination_configuration_id,count(distinct examination_configuration_details_id) as total_group 
        from  adm_mst_examination_configuration_details 
        group by examination_configuration_id having total_group=1) as grp 
        on grp.examination_configuration_id = ec.examination_configuration_id
 
    join users as u on u.id=rd.`student_id`
join adm_student as std on std.user_id = u.id
    where if(',var_student_id,'!=0,rd.`student_id`=',var_student_id,',1=1)
and if(',var_course_id,'!=0,ecd.`course_id`=',var_course_id,',1=1)
    GROUP BY rd.`student_id`,
    ec.examination_configuration_id
    ) as t group by t.student_id
    ) as t1
    ');
    PREPARE stpmt from @sql;
    EXECUTE stpmt;
    DEALLOCATE PREPARE stpmt;
    
    END$$
DELIMITER ;



















DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `test_student_course_performance`(IN `parent_id` INT, IN `student_id` INT)
BEGIN

DROP TEMPORARY TABLE IF EXISTS temp_child_relation;
CREATE TEMPORARY TABLE temp_child_relation

WITH RECURSIVE ParentHierarchy AS (
    SELECT course_structure_id, parent_course_structure_id,course_id
    FROM adm_tran_course_structure
    WHERE course_structure_id = parent_id -- Starting point
    UNION ALL
    SELECT t.course_structure_id, t.parent_course_structure_id,t.course_id
    FROM adm_tran_course_structure t
    INNER JOIN ParentHierarchy ph ON t.parent_course_structure_id = ph.course_structure_id
)
SELECT * FROM ParentHierarchy;
-- WHERE course_structure_id != parent_id;


select cr.*,
scs.course_structure_content_session_id,
sp.course_student_performance_id,
sp.student_id,
COUNT(scs.course_structure_content_session_id) AS total_conten,
COUNT(scs.course_structure_content_session_id) * 100 AS total_percentage,
COUNT(sp.course_student_performance_id) AS contain_read_count,
SUM(sp.performance_percentage) AS total_red_performance,
SUM(sp.performance_percentage) / COUNT(scs.course_structure_content_session_id) AS total_red_performance_percentage


from temp_child_relation as cr 
JOIN courses as c on c.id = cr.course_id
JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = cr.course_structure_id 
left JOIN adm_tran_course_student_performance as sp on sp.course_structure_content_session_id = scs.course_structure_content_session_id
and c.id= sp.course_id 
and sp.student_id = student_id

;

END$$
DELIMITER ;

























DELIMITER $$
CREATE DEFINER=`root`@`localhost` PROCEDURE `bullkUploadDataInTable`(IN `var_rand_upload_lock` INT)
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
    t1.title,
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

    
    
    
    
ELSE
    SELECT 0;

 

end CASE; 
END$$
DELIMITER ;