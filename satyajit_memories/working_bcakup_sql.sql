BEGIN
<<<<<<< HEAD
 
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
c20 = IF(c20 = '', NULL, c20)
    
    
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
=======


drop table if exists temp_mc_info;
CREATE TEMPORARY TABLE temp_mc_info

SELECT
    
    msc.gc_marking_scheme_header_id,
    msc.course_id,
    mc.tran_gc_marking_scheme_id,
    mc.nevigate_type,
    mc.examination_name_id,
    mc.custom_name,
    mc.custom_nevigate_id,
    mc.weightage
    
FROM
    `adm_gc_marking_scheme_course` AS msc
    JOIN adm_tran_gc_marking_scheme as mc on mc.gc_marking_scheme_header_id = msc.gc_marking_scheme_header_id
    
WHERE
    msc.course_id = var_active_course_id
>>>>>>> bugfix_20250327

union

<<<<<<< HEAD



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

/*Role Check*/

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
    cr.name = bid.c15
LEFT JOIN adm_trn_bulk_import_validation_ind_status AS ivis
ON
    ivis.bulk_import_details_id = bid.bulk_import_details_id AND ivis.field_name = 'c15'
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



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
 
=======
select 
    '0' as gc_marking_scheme_header_id,
    t1. courses_id as course_id,
    -1*id as tran_gc_marking_scheme_id,
    case id 
    WHEN 1 THEN 'stu'
    WHEN 2 THEN 'tot'
    WHEN 3 THEN 'gre'
    END AS nevigate_type,
    null as examination_name_id,
    case id 
    WHEN 1 THEN 'Student'
    WHEN 2 THEN 'Total Marks'
    WHEN 3 THEN 'Grade'
    END AS custom_name,
    null as custom_nevigate_id,
    0 as weightage

    from adm_incr 
    join( select var_active_course_id as courses_id) as t1 on  1=1
    
    
    where adm_incr.id < 4;    

 
    





drop table if exists temp_exam_list;
CREATE TEMPORARY TABLE temp_exam_list

SELECT
    c.id,
    cc.media_title as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `courses` AS c
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c.id
JOIN adm_tran_course_structure_content_session AS cscs
ON
    cscs.course_structure_id = cs.course_structure_id
JOIN adm_tran_course_content AS cc
ON
    cc.course_content_id = cscs.course_content_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = cc.media_content and e.is_examination_paper_generate = 'on'
    and e.exam_type != 'e'
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id 
    AND ec.is_graded_exam ='y'
WHERE
    c.id = var_active_course_id




union

SELECT
    ec.integrated_course_id as id,
    e.name as exam_name, 
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `adm_tran_examination` as e
    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id =e.exam_configuration_id
 WHERE 
    ec.is_graded_exam = 'y' 
    and ec.integrated_course_id = var_active_course_id
    and e.exam_type = 'e'
    and e.is_examination_paper_generate = 'on'
    group by e.examination_id



union

SELECT
    esd.courses_id AS id,
    en.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `adm_tran_examination` AS e
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = ec.examination_schedule_details_id
JOIN adm_mst_examination_name AS en
ON
    en.examination_name_id = ec.examination_name_id
WHERE
    ec.is_graded_exam = 'y'
    and e.is_examination_paper_generate = 'on' 
    AND esd.courses_id = var_active_course_id;

  





select 
temp_mc_info.tran_gc_marking_scheme_id,
temp_mc_info.gc_marking_scheme_header_id,
temp_mc_info.course_id,
temp_mc_info.nevigate_type, 
temp_mc_info.examination_name_id,
temp_mc_info.custom_nevigate_id,
temp_mc_info.weightage, 
if(temp_mc_info.nevigate_type='c',temp_mc_info.custom_name,temp_exam_list.exam_name) as hader_name,
if(temp_mc_info.nevigate_type='c',temp_mc_info.custom_name,
    CASE temp_mc_info.nevigate_type
    WHEN 'q' THEN 'Quiz'
    WHEN 'a' THEN 'Assessment'
    WHEN 'e' THEN 'Examination'
    WHEN 'stu' THEN 'Student'
    WHEN 'tot' THEN 'Total Marks'
    WHEN 'gre' THEN 'Grade'
    else '' end ) as mc_hader_name,


temp_exam_list.examination_id,
temp_exam_list.total_marks

from temp_mc_info
left JOIN temp_exam_list on temp_exam_list.exam_type = temp_mc_info.nevigate_type
and
case 



 WHEN temp_exam_list.exam_type = 'e' THEN 
 temp_mc_info.examination_name_id = temp_exam_list.examination_name_id 
 else
  temp_mc_info.examination_name_id is null
  end

ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');


>>>>>>> bugfix_20250327
END