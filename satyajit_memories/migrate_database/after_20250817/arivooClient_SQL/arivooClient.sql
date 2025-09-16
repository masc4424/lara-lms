-- Adminer 4.8.1 MySQL 8.0.43-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DELIMITER ;;

DROP PROCEDURE IF EXISTS `active_course_grade_book_info`;;
CREATE PROCEDURE `active_course_grade_book_info`(IN `var_active_course_id` int, IN `var_section_id` int)
BEGIN





drop table if exists secective_exam;
CREATE TEMPORARY TABLE secective_exam

SELECT
    cs.course_id as id,
    e.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id,
    ec.examination_schedule_details_id
FROM
    `adm_tran_course_student` AS cs
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = cs.user_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = aes.examination_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id AND ec.is_graded_exam = 'y' AND ec.integrated_course_id = var_active_course_id
WHERE
    cs.`course_id` = var_active_course_id AND cs.`section_id` = var_section_id
GROUP BY
    e.examination_id;


drop table if exists secective_exam_repleca;
CREATE TEMPORARY TABLE secective_exam_repleca

select * from secective_exam; 
    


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

union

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
    se.id,
    se.exam_name,
    se.total_marks,
    se.exam_type,
    se.examination_id,
    se.examination_name_id
FROM
    adm_tran_examination as e
    join secective_exam as se on e.examination_id=se.examination_id

    where e.exam_type !='e' or (
    e.exam_type ='e'
    and e.is_examination_paper_generate = 'on'
    and se.examination_schedule_details_id is null

    )




union

SELECT
    c.id AS id,
    en.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `adm_tran_examination` AS e
    join secective_exam_repleca as se on e.examination_id=se.examination_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = ec.examination_schedule_details_id
JOIN adm_tran_examination_schedule as es 
  on es.examination_schedule_id = esd.examination_schedule_id
join courses as c on c.mst_courses_id = esd.mst_courses_id and es.term_id = c.term_id     
JOIN adm_mst_examination_name AS en
ON
    en.examination_name_id = ec.examination_name_id
WHERE
    ec.is_graded_exam = 'y'
    and e.is_examination_paper_generate = 'on' 
    AND c.id = var_active_course_id;

  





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


END;;

DROP PROCEDURE IF EXISTS `active_course_indi_grade_book_info`;;
CREATE PROCEDURE `active_course_indi_grade_book_info`(IN `var_active_course_id` int, IN `var_student_id` int, IN `var_section_id` int)
BEGIN



SET @var_gc_marking_scheme_header_id = (
    SELECT gc_marking_scheme_header_id
    FROM adm_gc_marking_scheme_course
    WHERE course_id = var_active_course_id
    LIMIT 1
);
set @course_id_ = var_active_course_id;






drop table if exists secective_exam;
CREATE TEMPORARY TABLE secective_exam

SELECT
    cs.course_id as id,
    e.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id,
    ec.examination_schedule_details_id
FROM
    `adm_tran_course_student` AS cs
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = cs.user_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = aes.examination_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id 
    AND ec.is_graded_exam = 'y' 
     AND ec.integrated_course_id = var_active_course_id
WHERE
    cs.`course_id` = var_active_course_id 
  
    and if(var_section_id =0,1=1,cs.section_id = var_section_id) 
GROUP BY
    e.examination_id;


drop table if exists secective_exam_repleca;
CREATE TEMPORARY TABLE secective_exam_repleca

select * from secective_exam;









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
    JOIN adm_tran_gc_marking_scheme as mc 
    on mc.gc_marking_scheme_header_id = msc.gc_marking_scheme_header_id
    
WHERE
    msc.course_id = var_active_course_id

union

select 
    @var_gc_marking_scheme_header_id as gc_marking_scheme_header_id,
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

    from 


    adm_incr
    join( select var_active_course_id as courses_id) as t1 on  1=1
  

    where adm_incr.id < 4;    

 
    






drop table if exists temp_exam_list;
CREATE TEMPORARY TABLE temp_exam_list

SELECT
    se.id,
    se.exam_name,
    se.total_marks,
    se.exam_type,
    se.examination_id,
    se.examination_name_id
FROM
    adm_tran_examination as e
    join secective_exam as se on e.examination_id=se.examination_id

    where e.exam_type !='e' or (
    e.exam_type ='e'
    and e.is_examination_paper_generate = 'on'
    and se.examination_schedule_details_id is null

    )




union

SELECT
    c.id AS id,
    en.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id,
    e.examination_name_id
FROM
    `adm_tran_examination` AS e
    join secective_exam_repleca as se on e.examination_id=se.examination_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = ec.examination_schedule_details_id

JOIN adm_tran_examination_schedule as es 
  on es.examination_schedule_id = esd.examination_schedule_id
join courses as c on c.mst_courses_id = esd.mst_courses_id and es.term_id = c.term_id 

JOIN adm_mst_examination_name AS en
ON
    en.examination_name_id = ec.examination_name_id
WHERE
    ec.is_graded_exam = 'y'
    and e.is_examination_paper_generate = 'on' 
    AND c.id = var_active_course_id;






drop table if exists temp_header_info;
CREATE TEMPORARY TABLE temp_header_info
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






select cs.user_id,igd.total_marks as igd_total_marks,

case temp_header_info.nevigate_type 
when 'gre' then acsg.name
when 'tot' then acsg.actual_get_score
when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
else
igd.get_score

end as igd_get_score,
temp_header_info.* 

from temp_header_info

JOIN courses as c ON c.id = temp_header_info.course_id

JOIN adm_tran_course_student as cs on cs.course_id = c.id 
and  cs.course_id=var_active_course_id 
and if(var_section_id =0,1=1,cs.section_id = var_section_id) 
and if(var_student_id =0,1=1,cs.user_id = var_student_id)

JOIN users as u on u.id = cs.user_id
left JOIN adm_tran_ind_grade_book as igd on 
CASE temp_header_info.nevigate_type
when 'c'  then temp_header_info.tran_gc_marking_scheme_id = igd.tran_gc_marking_scheme_id

else igd.examination_id = temp_header_info.examination_id
end
and igd.course_id = temp_header_info.course_id and igd.student_id = cs.user_id 

left JOIN adm_tran_active_course_student_grade as acsg on 
acsg.gc_marking_scheme_header_id = temp_header_info.gc_marking_scheme_header_id
and acsg.mst_course_id = c.mst_courses_id AND acsg.is_active = 'y'
and acsg.student_id=cs.user_id and (temp_header_info.nevigate_type = 'gre' or temp_header_info.nevigate_type = 'tot') 





ORDER BY cs.user_id,FIELD(temp_header_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre')
;





END;;

DROP PROCEDURE IF EXISTS `AdmitNoGererate`;;
CREATE PROCEDURE `AdmitNoGererate`(IN `var_examination_schedule_id` INT)
BEGIN


INSERT INTO `adm_tran_schedule_admit_card`(`examination_schedule_id`, `registration_no`, `admit_card_number`, `admit_card_no`, `client_id`, `created_by`)

SELECT 
t2.examination_schedule_id,
t2.registration_no,
t2.admit_card_number,
t2.admit_card_number,
t2.client_id as client_id,
t2.client_id as created_by 
FROM(


SELECT
    esa.examination_schedule_id,
    esa.registration_no,
    esa.client_id,
    @sl+@previous_admit_no as admit_card_number,
    @sl:=@sl+1
    
FROM
    `adm_tran_examination_schedule_application` AS esa
    LEFT JOIN adm_tran_schedule_admit_card as sac on esa.examination_schedule_id = sac.examination_schedule_id and sac.registration_no = esa.registration_no
    JOIN (
        SELECT
    @previous_admit_no := coalesce(max(`admit_card_number`),0) as previous_admit_no,
    @sl:=1    
FROM
    `adm_tran_schedule_admit_card` as sac

    where sac.examination_schedule_id = var_examination_schedule_id
        
        ) as t1
WHERE
    esa.ready_for_exam_enrolement = 'y' AND esa.examination_schedule_id = var_examination_schedule_id and sac.schedule_admit_card_id is null) as t2;


END;;

DROP PROCEDURE IF EXISTS `ApiValidation`;;
CREATE DEFINER=`root`@`localhost` PROCEDURE `ApiValidation`(IN `var_api_import_details_api` INT, IN `var_api_import_header_id` INT)
BEGIN
 
DROP TEMPORARY TABLE IF EXISTS temp_op_table;
 
CREATE TEMPORARY TABLE temp_op_table
 
SELECT
 
    bid.api_import_details_id,bih.api_import_header_id,bih.module_name
 
FROM
 
    `adm_tran_api_import_details` as bid
 
    JOIN adm_tran_api_import_header as bih on bih.api_import_header_id = bid.api_import_header_id
 
WHERE
 
   CASE
 
    WHEN var_api_import_header_id = 0 THEN bid.api_import_details_id = var_api_import_details_api
 
    WHEN var_api_import_details_api = 0 THEN bid.api_import_header_id = var_api_import_header_id
 
    ELSE
 
    bid.api_import_header_id = var_api_import_header_id
 
    AND bid.api_import_details_id = var_api_import_details_api
 
    END
 
    ;
 
    
    select module_name,api_import_header_id INTO @staff,@api_import_header_id from temp_op_table LIMIT 1;
    
    
    
    
    UPDATE
    adm_tran_api_import_details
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
    `api_import_header_id` = @api_import_header_id;
 
DELETE t1.* FROM adm_trn_api_import_validation_ind_status as t1
 
      JOIN temp_op_table on temp_op_table.api_import_details_id = t1.api_import_details_id;


 
    DROP TEMPORARY TABLE IF EXISTS temp_validation;
 
    CREATE TEMPORARY TABLE temp_validation
 
    SELECT t1.field_name, t2.validation_query
 
    FROM `adm_trn_bulk_import_validation` AS t1
 
    JOIN `adm_mst_bulk_import_validation_rule` AS t2

    
    ON t1.rule_id = t2.rule_id 

    JOIN `adm_tran_api_import_header` as bih 
    ON bih.client_id = t1.client_id 
    AND bih.`api_import_header_id` = @api_import_header_id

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
     
        bid.api_import_details_id ,bid.api_import_header_id,record_status,t3.*",@sub_sql,"
     
        from(
     
          select t1.field_name,t1.rule_id,t1.fieldvalidation_id,t2.validation_query
     
    FROM `adm_trn_bulk_import_validation` AS t1
    JOIN adm_tran_api_import_header as bih on bih.client_id = t1.client_id and bih.`api_import_header_id` = '",@api_import_header_id,"'

     
    JOIN `adm_mst_bulk_import_validation_rule` AS t2
     
    ON t1.rule_id = t2.rule_id WHERE t1.module_name = '",@staff,"'
     
      ) as t3
    JOIN  adm_tran_api_import_details  as bid on 1=1
     
    JOIN temp_op_table on bid.api_import_details_id = temp_op_table.api_import_details_id) as t5");
    
     
    UPDATE `adm_tran_api_import_header` SET `process_status` = 'vf' WHERE api_import_header_id = @api_import_header_id;
     
    PREPARE stmt FROM @tst;
     
    EXECUTE stmt;
    

    INSERT INTO adm_trn_api_import_validation_ind_status (`field_name`, `status`, `api_import_details_id`, `fieldvalidation_id`)
     
    SELECT
     
    
     
    vr.field_name as field_name
     
    ,'y' as status
     
    ,vr.api_import_details_id as api_import_details_id
     
    ,vr.  fieldvalidation_id as fieldvalidation_id
    from  temp_validation_result as vr
     
    where vr.result_status = 'Invalid';

END IF;








CASE(@staff)
WHEN 'staff' THEN



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_gender AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c4'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.gender_id IS NOT NULL AND ivis.status IS NOT NULL;



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_trn_client_role AS cr
ON
    cr.role_name = bid.c8
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c8'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.client_role_id IS NOT NULL AND ivis.status IS NOT NULL;




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c10
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c10'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'teacher' THEN




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_gender AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c4'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.gender_id IS NOT NULL AND ivis.status IS NOT NULL;



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_trn_client_role AS cr
ON
    cr.role_name = bid.c9
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c9'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.client_role_id IS NOT NULL AND ivis.status IS NOT NULL;




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c10
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c10'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'student' THEN





DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_gender AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c4'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.gender_id IS NOT NULL AND ivis.status IS NOT NULL;




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_university_program AS cr
ON
    cr.name = bid.c8
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c8'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;






DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_trn_term AS cr
ON
    cr.term_name = bid.c9
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c9'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.term_name IS NOT NULL AND ivis.status IS NOT NULL;






DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_program AS cr
ON
    cr.name = bid.c10
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c10'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;






DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_section AS cr
ON
    cr.name = bid.c11
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c11'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'program' THEN






DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c7
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c7'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;





DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_award AS cr
ON
    cr.name = bid.c2
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c2'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_degree_type AS cr
ON
    cr.name = bid.c3
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c3'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_program AS cr
ON
    cr.name = bid.c5
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c5'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;




WHEN 'course_master' THEN




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_tran_course_template_header AS cr
ON
    cr.name = bid.c4
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c4'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_award AS cr
ON
    cr.name = bid.c5
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c5'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_course_type AS cr
ON
    cr.name = bid.c6
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c6'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;




DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_tran_academic_struct AS cr
ON
    cr.name = bid.c15
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c15'
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;


WHEN 'question' THEN



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
LEFT JOIN adm_mst_question_type AS qt
ON
    qt.name = bid.c10
LEFT JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c10'
WHERE
    `api_import_header_id` = @api_import_header_id AND qt.name IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'student_profile_image' THEN


DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid

JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c1'
JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 8  
LEFT JOIN users AS cr
ON
    cr.identification_number = bid.c1
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.identification_number IS NOT NULL AND ivis.status IS NOT NULL;



DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid

JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c1'
JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 9  
left JOIN users AS cr
ON
    cr.identification_number = bid.c1
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.identification_number IS NOT NULL AND ivis.status IS NOT NULL;


DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid

JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c1'
JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 9  
JOIN users AS cr
ON
    cr.identification_number = bid.c1 and cr.user_img is null
WHERE
    `api_import_header_id` = @api_import_header_id AND cr.identification_number IS NOT NULL AND ivis.status IS NOT NULL;



 
DELETE
    ivis.*
FROM
    `adm_tran_api_import_details` AS bid
 
JOIN adm_trn_api_import_validation_ind_status AS ivis
ON
    ivis.api_import_details_id = bid.api_import_details_id AND ivis.field_name = 'c2' and 
     bid.c2 LIKE CONCAT('%', bid.c1, '%')
    JOIN adm_trn_bulk_import_validation as biv 
   on 
   biv.fieldvalidation_id = ivis.fieldvalidation_id and biv.rule_id = 10  

WHERE
    `api_import_header_id` = @api_import_header_id;






else
select 'satyajit' as name;
end CASE;







update adm_tran_api_import_details

    set record_status = 'n'
    where api_import_details_id = var_api_import_details_api;

update adm_tran_api_import_details as bid
 
LEFT JOIN(
 
SELECT
 
    ivis.*
 
FROM
 
    `adm_trn_api_import_validation_ind_status` AS ivis
 
JOIN adm_trn_bulk_import_validation AS biv
 
ON
 
    biv.fieldvalidation_id = ivis.fieldvalidation_id AND biv.status = 'y'

    JOIN adm_tran_api_import_header as bih on bih.client_id = biv.client_id and bih.`api_import_header_id` = @api_import_header_id


    ) as t1 on t1.api_import_details_id = bid.api_import_details_id
 
    set bid.record_status = 'y'
 
    WHERE bid.api_import_header_id = @api_import_header_id and t1.api_import_details_id is null;

update adm_tran_api_import_header as bih
 
left JOIN(
 
SELECT
 
    *
 
FROM
 
    `adm_tran_api_import_details`
 
WHERE
 
    `api_import_header_id` = @api_import_header_id and `record_status` = 'n') as t1 on t1.`api_import_header_id` = bih.api_import_header_id
 
    set bih.process_status = 'vs'
 
    WHERE t1.api_import_header_id is null and bih.api_import_header_id = @api_import_header_id;    
 
END;;

DROP PROCEDURE IF EXISTS `assignStudentQuizAssignment`;;
CREATE PROCEDURE `assignStudentQuizAssignment`(IN `course_id` INT, IN `section_id` INT)
BEGIN


end;;

DROP PROCEDURE IF EXISTS `AutoApplicationScheduleExam`;;
CREATE PROCEDURE `AutoApplicationScheduleExam`(IN `var_examination_schedule_id` int)
BEGIN

 INSERT INTO `adm_tran_examination_schedule_application`( `examination_schedule_id`, `registration_no`, `is_mig_student`, `client_id`,  `created_by`) 

SELECT
    ess.`examination_schedule_id`, ess.`registration_no`, 'y' as `is_mig_student`, ess.created_by as `client_id`,  ess.`created_by`
FROM
    `adm_tran_exam_schedule_student` as ess
    LEFT JOIN adm_tran_examination_schedule_application as esa on esa.examination_schedule_id =ess.examination_schedule_id AND esa.registration_no = ess.registration_no
WHERE
    ess.examination_schedule_id=var_examination_schedule_id
    and esa.examination_schedule_application_id is null;
    
   
    
    INSERT INTO `adm_tran_examination_schedule_applicnt_course`( `examination_schedule_application_id`, `mst_courses_id`, `client_id`, `created_by`)

SELECT
t1.*
FROM
(
    
SELECT
    esa.examination_schedule_application_id
    ,CASE 
        WHEN ess.sub_1 is not null and adm_incr.id =1 then  ess.sub_1 
        WHEN ess.sub_2 is not null and adm_incr.id =2 then  ess.sub_2 
        WHEN ess.sub_3 is not null and adm_incr.id =3 then  ess.sub_3 
        WHEN ess.sub_4 is not null and adm_incr.id =4 then  ess.sub_4 
        WHEN ess.sub_5 is not null and adm_incr.id =5 then  ess.sub_5 
        
        WHEN ess.sub_6 is not null and adm_incr.id =6 then  ess.sub_6 
        WHEN ess.sub_7 is not null and adm_incr.id =7 then  ess.sub_5 
        WHEN ess.sub_8 is not null and adm_incr.id =8 then  ess.sub_8 
        WHEN ess.sub_9 is not null and adm_incr.id =9 then  ess.sub_9 
        WHEN ess.sub_10 is not null and adm_incr.id =10 then  ess.sub_10 
        
    else null end as mst_courses_id 
    ,esa.client_id as client_id
    ,esa.client_id as created_by
    

FROM
    `adm_tran_examination_schedule_application` as esa
    JOIN adm_tran_exam_schedule_student as ess on esa.examination_schedule_id = ess.examination_schedule_id and ess.registration_no = esa.registration_no
    JOIN adm_incr on 1=1 and adm_incr.id <= 10
   
    
WHERE
    esa.examination_schedule_id = var_examination_schedule_id 
    HAVING mst_courses_id is NOT null
    
    ) as t1
    left JOIN adm_tran_examination_schedule_applicnt_course as esac on t1.examination_schedule_application_id = esac.examination_schedule_application_id and t1.mst_courses_id = esac.mst_courses_id 
    WHERE esac.examination_schedule_applicnt_course_id is null;
    
    
    
    UPDATE
    `adm_tran_examination_schedule_application`

    set `ready_for_exam_enrolement` ='y'
    WHERE
    `examination_schedule_id` = var_examination_schedule_id;
    
    
    
    UPDATE
    `adm_tran_examination_schedule_applicnt_course` as esac
    JOIN adm_tran_examination_schedule_application as esa on esac.examination_schedule_application_id = esa.examination_schedule_application_id
SET
    esac.`ready_for_exam_enrolement` = 'y'
    
WHERE
    esa.examination_schedule_id = var_examination_schedule_id;
    
    


END;;

DROP PROCEDURE IF EXISTS `AutoPaperChakerAllocation`;;
CREATE PROCEDURE `AutoPaperChakerAllocation`(IN `var_examination_id` INT)
BEGIN

DELETE FROM `adm_tran_assign_exam_teacher_student` WHERE examination_id = var_examination_id;
INSERT INTO `adm_tran_assign_exam_teacher_student`(
    `examination_id`,
    `assign_exam_teacher__id`,
    `assign_exam_student_id`,
    `client_id`,
    `created_by`
)

SELECT t5.examination_id,t6.assign_exam_teacher_id,t5.assign_exam_student_id,t5.client_id,t5.client_id as created_by FROM
(
SELECT t4.*,if(@un=t4.role_id && @sn<t4.users_number,@sn:=@sn+1,@sn:=1) as users_div_sequence,@un:=t4.role_id FROM
(
select t3.*,
@st,
@sl
FROM
(
SELECT t2.*,
if(MOD(t2.total_number_student*@nxt_per,1) < .49,ROUND(t2.total_number_student*@nxt_per,0)+1,ROUND(t2.total_number_student*@nxt_per,0)) as max_student,
IF(
            @st = t2.role_id,
            @sl := @sl +1,
            @sl := 1
        ) AS sequence_number,
        @st := t2.role_id
        FROM
(

SELECT
    t1.*,
    aes.assign_exam_student_id,
    aes_total_.total_number_student,
    LPAD(
        FLOOR(RAND() * 99999999.99),
        8,
        '0') AS rand_number
        
        
    FROM
        (
        SELECT
            COUNT(aet.`teacher_id`) AS users_number,
            aet.`role_id`,
            aet.examination_id,
            aet.client_id
        FROM
            `adm_tran_assign_exam_teacher` AS aet
        WHERE
            aet.`examination_id` = var_examination_id AND aet.`schedule_user_type` = 'apc'
        GROUP BY
            aet.role_id
    ) AS t1
JOIN adm_tran_assign_exam_student AS aes
ON
    t1.examination_id = aes.examination_id
JOIN   (
    SELECT COUNT(aes_total.assign_exam_student_id) as total_number_student,aes_total.examination_id FROM
    adm_tran_assign_exam_student as aes_total WHERE  aes_total.examination_id=var_examination_id) as aes_total_ on aes_total_.examination_id=t1.examination_id
    

ORDER BY
    t1.role_id,
    rand_number) as t2
    JOIN(
SELECT
    @sl := 0,
    @st := 0,
    @nxt_per := .20 
) AS v on 1=1
    ) as t3 
    JOIN 
    (
        SELECT
  
    aet.`role_id`
    ,r.dependent_role_id
FROM
    `adm_tran_assign_exam_teacher` AS aet
    JOIN roles as r on r.id = aet.role_id
WHERE
    `examination_id` = var_examination_id 
    AND `schedule_user_type` = 'apc'
GROUP BY
    role_id) as t4 on t4.role_id = t3.role_id
   
    and CASE WHEN t4.dependent_role_id is not null THEN t3.max_student >= t3.sequence_number else 1=1 end
 ) as t4
JOIN(
SELECT
    @sn := 0,
    @un := 0   
) AS v on 1=1
 )as t5
 JOIN
 (
     
     SELECT t1.*,if(@un=t1.role_id,@sn:=@sn+1,@sn:=1) as user_di_sequence,@un:=t1.role_id FROM
(
SELECT
    aet.*
FROM
    `adm_tran_assign_exam_teacher` AS aet
WHERE
    aet.`examination_id` = var_examination_id AND aet.`schedule_user_type` = 'apc'
ORDER BY
    aet.role_id
    ) as t1
    JOIN(
SELECT
    @sn := 0,
    @un := 0   
) AS v on 1=1
     
     
     ) as t6 on t6.role_id=t5.role_id and t6.user_di_sequence = t5.users_div_sequence;

END;;

DROP PROCEDURE IF EXISTS `AutoStudentCourseAssign`;;
CREATE PROCEDURE `AutoStudentCourseAssign`(IN `var_term_id` int, IN `var_program_id` int, IN `var_course_id` int, IN `var_student_id` int, IN `var_semester_id` int)
BEGIN
INSERT INTO `adm_tran_course_student`
(`course_id`
    ,`section_id`
    ,`user_id`
    ,`university_program_id`
    ,`term_id`
    ,`client_id`
    ,`created_by`
)
SELECT t2.id,t2.section_id,t2.user_id,t2.university_program_id
    ,t2.term_id,t2.client_id,t2.client_id as created_by
from
(

SELECT
    t.term_id
    ,t.client_id
    
    
    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    ,ps.university_program_id
    
    
FROM
   `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    left JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs on 
    upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_trn_course_user as cu on cu.course_id = c.id
    JOIN adm_mst_section as s on s.section_id = cu.section_id
    JOIN(
        SELECT cu1.section_id,cu1.course_id,count(DISTINCT cu1.section_id) as number_section 
        from adm_trn_course_user as cu1 where cu1.term_id = var_term_id 
        GROUP by cu1.course_id HAVING number_section = 1
        )as t1 on t1.section_id = cu.section_id and t1.course_id = c.id
        
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
     and ps.term_id = t.term_id and ps.program_id = upcs.program_id
    where t.term_id =var_term_id 
    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    and if(var_student_id > 0 , ps.user_id = var_student_id,1=1)
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   
    union
    
    SELECT
    t.term_id
    ,t.client_id

    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    ,ps.university_program_id
    
    
FROM
    `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    left JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs 
        on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_mst_university_program as up 
        on up.university_program_id = upc.university_program_id 
   
        JOIN(
        SELECT
        cu_in.course_user_id,
        cu_in.course_id,
        cu_in.section_id,
        cu_in.term_id
        FROM
        adm_trn_course_user AS cu_in
        GROUP BY
        cu_in.section_id,
        cu_in.course_id,
        cu_in.term_id
        ) AS cu
        ON
        cu.course_id = c.id
    JOIN adm_mst_section as s on s.section_id = cu.section_id
    and s.name = up.name
    and s.is_program_section = 'y' 

     
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
    and ps.term_id = t.term_id and upcs.program_id = ps.program_id

    LEFT JOIN adm_trn_course_section_unprogram as csp on cu.course_id = csp.course_id
    and cu.term_id = csp.term_id and cu.section_id = csp.section_id
    
    where csp.course_section_unprogram_id is  null and t.term_id =var_term_id 

    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   
    union

    
    SELECT
    t.term_id
    ,t.client_id

    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    ,ps.university_program_id
    
    
FROM
    `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    left JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs 
        on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_mst_university_program as up 
        on up.university_program_id = upc.university_program_id 
   
    JOIN(
        SELECT
        cu_in.course_user_id,
        cu_in.course_id,
        cu_in.section_id,
        cu_in.term_id
        FROM
        adm_trn_course_user AS cu_in
        GROUP BY
        cu_in.section_id,
        cu_in.course_id,
        cu_in.term_id
        ) AS cu
        ON
        cu.course_id = c.id

    JOIN adm_trn_course_section_unprogram as csp on cu.course_id = csp.course_id
    and cu.term_id = csp.term_id and cu.section_id = csp.section_id 
    and upc.university_program_id =csp.university_program_id


    JOIN adm_mst_section as s on s.section_id = csp.section_id
 

     
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
    and ps.term_id = t.term_id and upcs.program_id = ps.program_id


    
    where csp.course_section_unprogram_id is not null and t.term_id =var_term_id 

    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   


    union
    
SELECT
    t.term_id
    ,t.client_id
    
    
    ,upc.university_program_course_id
    
    
    ,ps.program_id
    ,c.mst_courses_id
    ,mc.mst_courses_id as mst_mst_courses_id
    ,c.id
    ,c.is_elective_course
    ,c.title
    ,cu.section_id
    ,s.is_default
    ,s.is_program_section
    ,ps.program_student_id
    ,ps.user_id
    ,ps.university_program_id
    
    
FROM
    `adm_trn_term` AS t
    JOIN courses as c on t.term_id=c.term_id and c.is_elective_course = 'n'
    JOIN adm_mst_courses as mc on mc.mst_courses_id = c.mst_courses_id
    JOIN adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id 
    JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id
    
    JOIN adm_mst_university_program as up on up.university_program_id =           upc.university_program_id 
   
    JOIN(
        SELECT
        cu_in.course_user_id,
        cu_in.course_id,
        cu_in.section_id,
        cu_in.term_id,
        cu_in.university_program_id
        FROM
        adm_trn_course_user AS cu_in
        GROUP BY
        cu_in.section_id,
        cu_in.course_id,
        cu_in.term_id,
        cu_in.university_program_id
        ) AS cu
        ON
        cu.course_id = c.id
    JOIN adm_mst_section as s on s.section_id = cu.section_id
   
     
    JOIN adm_tran_program_student as ps 
        on ps.university_program_id=upc.university_program_id 
        and ps.term_id = t.term_id 
        and ps.program_id = upcs.program_id  and ps.section_id = s.section_id
        and (cu.university_program_id=ps.university_program_id or cu.university_program_id is null)
    where t.term_id =var_term_id 
    and if(var_program_id > 0 , upc.university_program_id = var_program_id,1=1)
    and if(var_course_id > 0 , c.id = var_course_id,1=1)
    
    and if(var_semester_id > 0 , ps.program_id = var_semester_id,1=1)
   
) as t2
left join adm_tran_course_student as cs on t2.id = cs.course_id 
    and t2.section_id= cs.section_id
    and t2.user_id =cs.user_id and t2.term_id = cs.term_id
where cs.course_student_id is null;
    END;;

DROP PROCEDURE IF EXISTS `auto_course_student_grade`;;
CREATE PROCEDURE `auto_course_student_grade`(IN `var_active_course_id` int)
BEGIN




SET @var_gc_marking_scheme_header_id = (
    SELECT gc_marking_scheme_header_id
    FROM adm_gc_marking_scheme_course
    WHERE course_id = var_active_course_id
    LIMIT 1
);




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
    msc.course_id = var_active_course_id;    

 
    





drop table if exists temp_exam_list;
CREATE TEMPORARY TABLE temp_exam_list

SELECT
    c.id,
    cc.media_title as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id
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
    e.examination_id = cc.media_content AND (e.result_process_status = 'c' or e.exam_type='q')
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id AND ec.is_graded_exam ='y'
WHERE
    c.id = var_active_course_id




union

SELECT
    ec.integrated_course_id as id,
    e.name as exam_name, 
    ec.total_marks,
    e.exam_type,
    e.examination_id
FROM
    `adm_tran_examination` as e
    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id =e.exam_configuration_id
 WHERE 
    ec.is_graded_exam = 'y'  and ec.examination_schedule_id is null and ec.examination_schedule_details_id is null
    and ec.integrated_course_id = var_active_course_id



union

SELECT
    c.id AS id,
    en.name as exam_name,
    ec.total_marks,
    e.exam_type,
    e.examination_id
FROM
    `adm_tran_examination` AS e
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = ec.examination_schedule_details_id

JOIN adm_tran_examination_schedule as es ON es.examination_schedule_id = esd.examination_schedule_id    

JOIN courses as c on c.mst_courses_id = esd.mst_courses_id AND es.term_id = c.term_id

JOIN adm_mst_examination_name AS en
ON
    en.examination_name_id = ec.examination_name_id
WHERE
    ec.is_graded_exam = 'y' 
    AND c.id = var_active_course_id;


  




drop table if exists temp_header_info;
CREATE TEMPORARY TABLE temp_header_info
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
ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');





drop table if exists temp_basic_cal_data;
CREATE TEMPORARY TABLE temp_basic_cal_data
select cs.user_id,if(temp_header_info.nevigate_type = 'c',temp_header_info.weightage,temp_header_info.total_marks) as igd_total_marks,

case temp_header_info.nevigate_type 
when 'gre' then acsg.name
when 'tot' then acsg.actual_get_score
when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
else
igd.get_score

end as igd_get_score,
temp_header_info.* from temp_header_info

JOIN courses as c ON c.id = temp_header_info.course_id


JOIN adm_tran_course_student as cs on cs.course_id=var_active_course_id and 1=1
JOIN users as u on u.id = cs.user_id
left JOIN adm_tran_ind_grade_book as igd on CASE temp_header_info.nevigate_type
when 'c'  then temp_header_info.tran_gc_marking_scheme_id = igd.tran_gc_marking_scheme_id
else igd.examination_id = temp_header_info.examination_id
end
and igd.course_id = temp_header_info.course_id and igd.student_id = cs.user_id 

left JOIN adm_tran_active_course_student_grade as acsg on 
acsg.gc_marking_scheme_header_id = temp_header_info.gc_marking_scheme_header_id


-- and acsg.course_id=temp_header_info.course_id
and acsg.mst_course_id = c.mst_courses_id AND acsg.is_active = 'y'



and acsg.student_id=cs.user_id and (temp_header_info.nevigate_type = 'gre' or temp_header_info.nevigate_type = 'tot') 

ORDER BY cs.user_id,FIELD(temp_header_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre')
;








delete acsg.* from

courses as c

join(    
select t1.*,fmd.name,fmd.client_id from( 
select gc_marking_scheme_header_id,course_id,user_id,
sum(coalesce(mc_actual_get_score,0)) as actual_get_score
from(
select user_id,sum(igd_total_marks) as total_marks,
sum(igd_get_score) as get_score,tran_gc_marking_scheme_id,gc_marking_scheme_header_id,course_id,
weightage, sum(igd_get_score)/sum(igd_total_marks)*weightage as mc_actual_get_score
from temp_basic_cal_data 
GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
) as t1 
JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
and t1.actual_get_score between fmd.marks_from and fmd.marks_to
) as t2 on t2.course_id = c.id


JOIN adm_tran_active_course_student_grade as acsg


on c.mst_courses_id = acsg.mst_course_id 
and t2.user_id = acsg.student_id 
and acsg.is_active = 'y' and c.id = var_active_course_id;

-- select * from temp_basic_cal_data;


INSERT INTO `adm_tran_active_course_student_grade`(
    `gc_marking_scheme_header_id`,
    `mst_course_id`,
    `student_id`,
    `actual_get_score`,
    `name`,
    `client_id`,
    `created_by`
)
select t1.gc_marking_scheme_header_id
,t1.mst_courses_id
,t1.user_id
,t1.actual_get_score
,fmd.name,fmd.client_id,fmd.client_id as created_by  from( 
select gc_marking_scheme_header_id
,mst_courses_id
,course_id
,user_id
,sum(coalesce(mc_actual_get_score,0)) as actual_get_score
from(
select temp_basic_cal_data.user_id
,sum(temp_basic_cal_data.igd_total_marks) as total_marks
,sum(temp_basic_cal_data.igd_get_score) as get_score
,temp_basic_cal_data.tran_gc_marking_scheme_id
,temp_basic_cal_data.gc_marking_scheme_header_id
,c.mst_courses_id
,temp_basic_cal_data.course_id
,temp_basic_cal_data.weightage
, sum(temp_basic_cal_data.igd_get_score)/sum(temp_basic_cal_data.igd_total_marks)*temp_basic_cal_data.weightage as mc_actual_get_score
from temp_basic_cal_data 
JOIN courses as c on c.id = temp_basic_cal_data.course_id
GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
) as t1 
JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
and t1.actual_get_score between fmd.marks_from and fmd.marks_to;


END;;

DROP PROCEDURE IF EXISTS `bulkUploadFromValidation`;;
CREATE PROCEDURE `bulkUploadFromValidation`(IN `var_bulk_import_details_id` int, IN `var_bulk_import_header_id` int)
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








CASE(@staff)
WHEN 'staff' THEN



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





WHEN 'programs_bulk_data_modify' THEN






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




WHEN 'course_master' THEN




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




WHEN 'course_master_bulk_data_modify' THEN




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





WHEN 'question' THEN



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
WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND mg.gender_id IS NOT NULL AND ivis.status IS NOT NULL;



WHEN 'student_profile_image' THEN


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
 
END;;

DROP PROCEDURE IF EXISTS `bullkUploadDataInTable`;;
CREATE PROCEDURE `bullkUploadDataInTable`(IN `var_rand_upload_lock` int)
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
END;;

DROP PROCEDURE IF EXISTS `Child_to_parent_account_structure_by_id`;;
CREATE PROCEDURE `Child_to_parent_account_structure_by_id`(IN `var_academic_struct_id` int)
BEGIN
 
drop table if exists temp_child_relation ;
CREATE TEMPORARY TABLE temp_child_relation
 
WITH RECURSIVE ParentHierarchy AS (
    SELECT academic_struct_id,parent_academic_struct_id
    FROM adm_tran_academic_struct
    WHERE academic_struct_id = var_academic_struct_id
    UNION ALL
    SELECT t.academic_struct_id,t.parent_academic_struct_id
    FROM adm_tran_academic_struct as t
    INNER JOIN ParentHierarchy ph ON ph.parent_academic_struct_id = t.academic_struct_id
)
SELECT * FROM ParentHierarchy;
 
SELECT  GROUP_CONCAT(academic_struct_id)  as parent_child 
from temp_child_relation order BY academic_struct_id ASC;
 

 
END;;

DROP PROCEDURE IF EXISTS `Child_to_parent_course_structure`;;
CREATE PROCEDURE `Child_to_parent_course_structure`(IN `var_course_structure_id` INT)
BEGIN

CREATE TEMPORARY TABLE temp_child_relation

WITH RECURSIVE ParentHierarchy AS (
    SELECT course_structure_id, parent_course_structure_id,course_id
    FROM adm_tran_course_structure
    WHERE course_structure_id = var_course_structure_id
    UNION ALL
    SELECT t.course_structure_id, t.parent_course_structure_id,t.course_id
    FROM adm_tran_course_structure t
    INNER JOIN ParentHierarchy ph ON ph.parent_course_structure_id = t.course_structure_id
)
SELECT * FROM ParentHierarchy;

SELECT * from temp_child_relation order BY course_structure_id ASC;


END;;

DROP PROCEDURE IF EXISTS `course_contain_import_export`;;
CREATE PROCEDURE `course_contain_import_export`(IN `var_from_course_id` INT, IN `var_to_course_id` INT, IN `var_copy_quize_assesment` ENUM('y','n'), IN `var_from_course_section_id` INT, IN `var_to_course_section_id` INT)
BEGIN


INSERT INTO `adm_tran_course_structure`(
 `course_template_id`, 
 `course_id`,
 `section_id`,
 `copy_from_course_id`, 
 `parent_course_structure_id`, 
 `title`, 
 `description`, 
 `is_active`, 
 `created_by`,

  `copy_from_course_structure_id`, 
  `is_deleted`)

SELECT
    cs.course_template_id, 
    var_to_course_id as course_id,
    var_to_course_section_id as section_id,


    cs.course_id as copy_from_course_id,
    cs.parent_course_structure_id, 
    cs.title, 
    cs.description, 
    cs.is_active, 
    cs.created_by, 
    cs.course_structure_id as copy_from_course_structure_id, 
    'y' as is_deleted
FROM
    `adm_tran_course_structure` AS cs
LEFT JOIN adm_tran_course_structure AS cs_to
ON
    cs.course_template_id = cs_to.course_template_id 
    AND cs.title = cs_to.title 
    AND cs_to.course_id = var_to_course_id
    AND if(var_to_course_section_id,cs_to.section_id=var_to_course_section_id,1=1)
WHERE
    cs.course_id = var_from_course_id 
    and if(var_from_course_section_id,cs.section_id=var_from_course_section_id,1=1)
    AND cs_to.course_structure_id IS NULL;


update
    `adm_tran_course_structure` AS cs
JOIN adm_tran_course_structure AS cs_
ON
    cs_.copy_from_course_structure_id = cs.parent_course_structure_id 
        and cs_.course_id=var_to_course_id AND cs_.section_id = var_to_course_section_id
    set cs.parent_course_structure_id =cs_.course_structure_id
WHERE
    cs.course_id = var_to_course_id
    AND cs.section_id = var_to_course_section_id
    AND cs.is_deleted = 'y' 
    AND cs.copy_from_course_id = var_from_course_id;




INSERT INTO `adm_tran_course_structure_content_session`(
    `course_structure_id`,
    `copy_course_structure_content_session_id`,
    `course_content_id`,
    `session_id`,
    `term_id`,
    `is_recent`,
    `created_by`
 
)

SELECT

    cs.`course_structure_id`,
    cscs.`course_structure_content_session_id` as copy_course_structure_content_session_id,
    cscs.`course_content_id`,
    cscs.`session_id`,
    c.`term_id`,
    cscs.`is_recent`,
    cscs.`created_by`
FROM
    `adm_tran_course_structure` AS cs
JOIN courses AS c
ON
    c.id = cs.course_id
JOIN adm_tran_course_structure_content_session AS cscs 
ON
    cscs.course_structure_id = cs.copy_from_course_structure_id
JOIN adm_tran_course_content as cc on cc.course_content_id = cscs.course_content_id    
 and if(var_copy_quize_assesment ='n',cc.media_type_id not in(6,7),1=1)
LEFT JOIN adm_tran_course_structure_content_session AS cscs_
ON
    cscs.course_structure_content_session_id = cscs_.copy_course_structure_content_session_id 
    AND cscs_.course_structure_id = cs.course_structure_id
WHERE
    cs.`course_id` = var_to_course_id 
    
    AND cs.`copy_from_course_id` = var_from_course_id 
    
    AND cscs_.course_structure_content_session_id IS NULL;

END;;

DROP PROCEDURE IF EXISTS `cour_exam_examascontain`;;
CREATE PROCEDURE `cour_exam_examascontain`(IN `var_examination_id` int, IN `var_course_id` int, IN `var_lib_id` int, IN `var_created_by` int)
BEGIN
declare var_end_date date;
declare var_term_id int;
declare var_client_id int;
declare var_assign_teacher_id int;

INSERT into adm_tran_course_content(media_type_id,
media_title,
media_content,
created_by)

select
tn.media_type_id,
tn.media_title,
tn.media_content,
tn.created_by

from(
select 
t2.media_type_id,
t1.media_title,
t1.media_content,
t1.created_by
FROM
(
SELECT if(ex.exam_type='q','quiz','assignment') as media_code,
ex.name as media_title,
ex.examination_id as media_content,
var_created_by as created_by
FROM adm_tran_examination as ex WHERE ex.examination_id = var_examination_id
) as t1 
JOIN adm_mst_media_type as t2 ON t2.code = t1.media_code) as tn
left join  adm_tran_course_content as cc on cc.media_content = tn.media_content
where cc.media_content is null; 



set @course_content_id = (select course_content_id from adm_tran_course_content order BY course_content_id DESC limit 1);


insert into adm_tran_course_structure_content_session(
    course_structure_id,
    course_content_id,
    term_id,
    created_by
)
select

tn.course_structure_id,
tn.course_content_id,
tn.term_id,
tn.created_by

from
(
select 
var_lib_id as course_structure_id,
@course_content_id as course_content_id,
c.term_id as term_id,
var_created_by as created_by
from courses as c WHERE c.id = var_course_id) as tn
left join adm_tran_course_structure_content_session as cscs on cscs.course_content_id = tn.course_content_id and tn.course_structure_id = cscs.course_structure_id and tn.term_id = cscs.term_id
where cscs.course_structure_content_session_id is null;


select 
course_structure_content_session_id 
into 
@var_course_structure_content_session_id 
from adm_tran_course_structure_content_session 
where course_structure_id=var_lib_id
    and course_content_id=@course_content_id;








select end_date into var_end_date from courses as c  join adm_trn_term as tt on tt.term_id = c.term_id where c.id= var_course_id limit 1;


update adm_tran_examination
set 
is_publish='on',
is_examination_paper_generate='on',
examination_step_complete = 'on'

  where examination_id = var_examination_id;
  
  

  select u.client_id into var_client_id from users as u   where u.id= var_created_by limit 1;



INSERT into adm_tran_assign_exam_student(examination_id,
student_id,
client_id,
course_structure_content_session_id,
created_by
)

select

tn.examination_id,
tn.student_id,
tn.client_id,
@var_course_structure_content_session_id as course_structure_content_session_id,
tn.created_by

from(
SELECT
var_examination_id as examination_id,
cs.`user_id` as student_id,
var_client_id as client_id,
var_created_by as created_by

FROM
`adm_tran_course_student` AS cs
join adm_tran_course_structure as cst on cs.course_id = cst.course_id and cst.course_structure_id = var_lib_id and if(cst.section_id,cst.section_id = cs.section_id,1=1)
WHERE cs.course_id = var_course_id) as tn 
LEFT JOIN adm_tran_assign_exam_student as aes on aes.student_id =tn.student_id and aes.examination_id = tn.examination_id
where aes.assign_exam_student_id is null;







INSERT into adm_tran_assign_exam_teacher(
examination_id,
teacher_id,
client_id,
course_structure_content_session_id,
created_by
)

select

tn.examination_id,
tn.user_id,
tn.client_id,
@var_course_structure_content_session_id as course_structure_content_session_id,
tn.created_by 

from
(

SELECT
var_examination_id as examination_id,
cu.user_id,
var_client_id as client_id,
var_created_by as created_by 
FROM
`adm_trn_course_user` AS cu
join adm_tran_examination as e on 1=1


WHERE
cu.course_id = var_course_id
and e.exam_type = 'a'
and e.examination_id  = var_examination_id AND cu.user_id IS NOT NULL) as tn 
LEFT JOIN adm_tran_assign_exam_teacher as aet on aet.teacher_id = tn.user_id and aet.examination_id = tn.examination_id
where aet.assign_exam_teacher_id is null
;



select cu.assign_exam_teacher_id into var_assign_teacher_id from adm_tran_assign_exam_teacher as cu   where cu.examination_id = var_examination_id limit 1;


INSERT into adm_tran_assign_exam_teacher_student(
    examination_id,
    assign_exam_teacher__id,
    assign_exam_student_id,
    client_id,
    created_by

    )

select 

    tn.examination_id,
    tn.assign_exam_teacher__id,
    tn.assign_exam_student_id,
    tn.client_id,
    tn.assign_exam_teacher__id as created_by

from(    
SELECT
    var_examination_id as examination_id,
    var_assign_teacher_id as assign_exam_teacher__id,
    aes.assign_exam_student_id,
    var_client_id as client_id

    
FROM
    adm_tran_assign_exam_student AS aes
    JOIN adm_tran_examination as e on aes.examination_id = e.examination_id AND e.exam_type = 'a'
    
WHERE
    aes.examination_id =var_examination_id) as tn

    LEFT JOIN adm_tran_assign_exam_teacher_student as ets on ets.examination_id = tn.examination_id 
     and  ets.assign_exam_student_id = tn.assign_exam_student_id

    where ets.assign_exam_teacher_student_id is null
    ;



INSERT INTO `adm_tran_examination_lesson_plan_schedule`(
    `examination_id`,
    `course_structure_content_session_id`,
    `start_time`,
    `duration`,
    `end_time`,
    `created_by`,
    `client_id`
)
select 
e.examination_id,
@var_course_structure_content_session_id as course_structure_content_session_id,
NOW() as start_time,
e.duration,
if(ec.end_date is not null,ec.end_date,var_end_date) as end_date,
var_created_by as created_by,
var_client_id as client_id
from
adm_tran_examination as e
join adm_mst_examination_configuration as ec on ec.examination_configuration_id = e.exam_configuration_id
left join adm_tran_examination_lesson_plan_schedule as elps
on elps.examination_id = e.examination_id
and elps.course_structure_content_session_id = @var_course_structure_content_session_id
where e.examination_id = var_examination_id and elps.examination_lesson_plan_schedule_id is null;


    

END;;

DROP PROCEDURE IF EXISTS `createExamSheduleDetails`;;
CREATE PROCEDURE `createExamSheduleDetails`(IN `var_examination_schedule_id` int)
BEGIN

INSERT INTO `adm_tran_examination_schedule_details`(
 
    `examination_schedule_id`,
 
    `mst_courses_id`,
 
    `shedule_nature_id`,
 
    `is_modified_schedule_details`,
 
    `examination_schedule_details_dec`,
 
    `client_id`,
 
    `is_active`,
 
    `created_by`
 
)

SELECT
 
    es.examination_schedule_id AS `examination_schedule_id`,
 
    t1.mst_courses_id AS `mst_courses_id`,
 
    t1.shedule_nature_id,
 
    'n' AS `is_modified_schedule_details`,
 
    null AS `examination_schedule_details_dec`,
 
    t1.client_id AS `client_id`,
 
    'y' AS `is_active`,
 
    t1.client_id  AS created_by
 
FROM
 
(
SELECT
    c.*,sn_t.shedule_nature_id,es.examination_schedule_id
 
FROM
 
    `courses` as c
 
    JOIN adm_mst_shedule_nature as sn_t on 1=1
 
    JOIN adm_tran_examination_schedule as es on es.term_id = c.term_id
 
WHERE
 
    sn_t.shedule_nature_id=1
 
   ) as t1
 
    JOIN
 
    (
 
    SELECT
 
    es_.*,esup.examination_schedule_university_program_id,esup.university_program_id
 
    FROM
    adm_tran_examination_schedule as es_
    LEFT JOIN adm_tran_examination_schedule_university_program  as esup on es_.examination_schedule_id = esup.examination_schedule_id
    where es_.examination_schedule_id = var_examination_schedule_id
 

    ) as es on es.examination_schedule_id = t1.examination_schedule_id
 
    JOIN adm_mst_university_program_course  as upc on upc.mst_courses_id = t1.mst_courses_id
 
    and if(es.examination_schedule_university_program_id is not null,es.university_program_id = upc.university_program_id,1=1)
 
    JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id
 
    JOIN(
    SELECT
 
    es_.*,esps.examination_schedule_program_or_semester_id,esps.program_id
 
    FROM
    adm_tran_examination_schedule as es_
    LEFT JOIN  adm_tran_examination_schedule_program_or_semester  as esps on es_.examination_schedule_id = esps.examination_schedule_id
    where es_.examination_schedule_id = var_examination_schedule_id
 
    ) as t2 on t2.examination_schedule_id = es.examination_schedule_id
 
    and if(t2.program_id is not null,t2.program_id = upcs.program_id,1=1)

    LEFT JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
 
    and t1.mst_courses_id = esd.mst_courses_id and t1.shedule_nature_id = esd.shedule_nature_id
 
WHERE es.examination_schedule_id = var_examination_schedule_id
 
and esd.examination_schedule_details_id is null  GROUP by t1.id;

end;;

DROP PROCEDURE IF EXISTS `exam_paper_alocation_exam_id`;;
CREATE PROCEDURE `exam_paper_alocation_exam_id`(IN `var_examination_id` int)
BEGIN



INSERT INTO adm_tran_student_examination(
            assign_exam_student_id,
            student_id,
            sequence_number,
            examination_configuration_details_id,
            question_id,
            created_by
        )
        SELECT
            t1.assign_exam_student_id AS assign_exam_id,
            t1.student_id,
            t1.sequence_number,
            t1.examination_configuration_details_id,
            t1.question_id,
            '1' AS created_by
        FROM
            (
            SELECT
                assign_exam_student_id,
                student_id,
                IF(@st = student_id, @sl := @sl +1, @sl := 1) AS sequence_number,
                examination_configuration_details_id,
                question_id,
                @st := student_id
            FROM
                (
                SELECT
                        t1.assign_exam_student_id,
                        t1.student_id,
                        t3.examination_configuration_details_id,
                        t3.question_id,
                        FLOOR(15 + RAND() *(100 -15)) AS rnd
                FROM
                        `adm_tran_assign_exam_student` AS t1
                JOIN adm_tran_examination AS t2
                ON
                        t1.examination_id = t2.examination_id
                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = t2.exam_configuration_id      
                JOIN adm_tran_examination_question AS t3
                ON
                        t3.examination_id = t2.examination_id
                JOIN(
                SELECT
                        @sl := 0,
                        @st := 0
                ) AS v
            WHERE
                t1.examination_id = var_examination_id
                   
            ORDER BY
                    t1.student_id, t3.examination_configuration_details_id,
                    case when ec.shuffle_question = 'y' then 
                    rnd else t3.question_id end) AS t1
            ) AS t1
        LEFT JOIN adm_tran_student_examination AS t2
        ON
            t1.assign_exam_student_id = t2.assign_exam_student_id AND t1.student_id = t2.student_id
        WHERE
            t2.student_examination_id IS NULL;

    

        
        INSERT INTO adm_tran_student_examination_option(
            assign_exam_student_id,
            student_id,
            sequence_number,
            question_id,
            question_option_id,
            created_by
        )
        SELECT
            r.assign_exam_student_id,
            r.student_id,
            r.sequence_number,
            r.question_id,
            r.question_option_id,
            r.created_by
        FROM
        (
            SELECT
            v.assign_exam_student_id,
            v.student_id,
            
            v.rnd as sequence_number,
            v.question_id,
            v.question_option_id,
            1 AS created_by,
            @st := v.question_id
            FROM
            (
                SELECT
                    se.question_id,
                    se.assign_exam_student_id,
                    se.student_id,
                    qp.question_option_id,
                    
                    qp.option_sequence as rnd
                FROM
                    adm_tran_question_option AS qp
                JOIN adm_tran_student_examination AS se
                ON
                    se.question_id = qp.question_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.assign_exam_student_id = se.assign_exam_student_id
                JOIN adm_tran_examination AS exa 
                    ON exa.examination_id  =  aes.examination_id

                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = exa.exam_configuration_id

                JOIN(
                SELECT
                    @sl := 0,
                    @st := 0
            ) AS t
            WHERE

            aes.examination_id = var_examination_id

            
            
        
            
                    
                     

                    ) AS v
            LEFT JOIN adm_tran_student_examination_option AS seo
            ON
                seo.assign_exam_student_id = v.assign_exam_student_id AND seo.student_id = v.student_id AND seo.question_id = v.question_id AND seo.question_option_id = v.question_option_id
            WHERE
                seo.assign_exam_student_id IS NULL
        ) AS r ORDER BY r.question_option_id;


        

        INSERT INTO adm_tran_student_examination_matching_option(
            assign_exam_student_id,
            student_id,
            sequence_number,
            question_id,
            question_option_id,
            created_by
        )
        SELECT
            r.assign_exam_student_id,
            r.student_id,
            r.sequence_number,
            r.question_id,
            r.matching_option_id,
            r.created_by
        FROM
        (
            SELECT
            v.assign_exam_student_id,
            v.student_id,
            IF(
                @st = v.question_id,
                @sl := @sl +1,
                @sl := 1
            ) AS sequence_number,
            v.question_id,
            v.matching_option_id,
            1 AS created_by,
            @st := v.question_id
            FROM
            (
                SELECT
                    se.question_id,
                    se.assign_exam_student_id,
                    se.student_id,
                    qp.matching_option_id,
                    FLOOR(15 + RAND() *(100 -15)) AS rnd
                FROM
                    adm_tran_matching_option AS qp
                JOIN adm_tran_student_examination AS se
                ON
                    se.question_id = qp.question_id
                JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.assign_exam_student_id = se.assign_exam_student_id
                JOIN adm_tran_examination AS exa
                ON 
                     exa.examination_id  =  aes.examination_id

                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = exa.exam_configuration_id
                            
                JOIN(
                SELECT
                    @sl := 0,
                    @st := 0
            ) AS t
            WHERE
            aes.examination_id = var_examination_id 
             ORDER BY
            se.question_id,
             qp.matching_option_id) AS v
            LEFT JOIN adm_tran_student_examination_matching_option AS seo
            ON
                seo.assign_exam_student_id = v.assign_exam_student_id 
                AND seo.student_id = v.student_id 
                AND seo.question_id = v.question_id 
                AND seo.question_option_id = v.matching_option_id
            WHERE
                seo.assign_exam_student_id IS NULL
        ) AS r;



END;;

DROP PROCEDURE IF EXISTS `file_validation_bulk_upload`;;
CREATE PROCEDURE `file_validation_bulk_upload`(IN `var_header_id` INT)
BEGIN

SELECT bih.module_name into @module_name from adm_tran_bulk_import_header as bih 

WHERE bih.bulk_import_header_id  = var_header_id
 LIMIT 1;

 

CASE(@module_name)
WHEN 'student' THEN


SELECT 
    IF(COUNT(DISTINCT t2.c13) > 1, 
       'problem is on choose of section & account', 
       1) 
INTO @is_problem
FROM (
    SELECT 
        t1.bulk_import_details_id, 
        t1.c11, 
        t1.c13,
        COUNT(s.section_id) AS num_
    FROM (
        SELECT
            bid.bulk_import_details_id, 
            bid.c11, 
            bid.c13, 
            bih.client_id
        FROM
            adm_tran_bulk_import_details AS bid
        JOIN 
            adm_tran_bulk_import_header AS bih 
            ON bid.bulk_import_header_id = bih.bulk_import_header_id
        JOIN 
            adm_tran_academic_struct AS acs 
            ON acs.name = bid.c13
        LEFT JOIN 
            adm_mst_section AS s 
            ON s.academic_struct_id = acs.academic_struct_id 
               AND s.name = bid.c11
        WHERE
            bid.bulk_import_header_id = var_header_id 
            AND s.section_id IS NULL
    ) AS t1
    JOIN 
        adm_mst_section AS s 
        ON s.name = t1.c11 
           AND s.client_id = t1.client_id
    GROUP BY 
        t1.bulk_import_details_id
    HAVING 
        num_ > 1
) AS t2;
SELECT @is_problem as is_problem;

else 
select 1 as is_problem;

end CASE; 
END;;

DROP PROCEDURE IF EXISTS `FoilNoGenerate`;;
CREATE PROCEDURE `FoilNoGenerate`(IN `var_schedule_id` int, IN `var_number_of_student` int)
BEGIN

SELECT client_id into @var_client_id  FROM `adm_tran_examination_schedule` WHERE examination_schedule_id =var_schedule_id;
  
  drop table if exists temp_foil_raw_data ;

    create temporary table if not exists temp_foil_raw_data 

    as
SELECT t3.examination_schedule_id,t3.examination_schedule_details_id,t3.exam_schedule_venue_id,t3.registration_no,t3.sequence_number as gen_tem_foil_no,pre_foil.pre_foil_number,pre_foil_.pre_foil_no
FROM
(
SELECT t2.* 
, IF(@st = t2.exam_schedule_venue_id,IF(@foil < var_number_of_student ,@sl,@sl := @sl +1),@sl:=1) AS sequence_number

, IF(@st = t2.exam_schedule_venue_id,IF(@foil < var_number_of_student ,@foil := @foil +1,@foil :=1),@foil :=1) AS sequence_number_

,@st := t2.exam_schedule_venue_id
FROM
(
SELECT
    es.examination_schedule_id
    ,esd.examination_schedule_details_id
    ,esv.exam_schedule_venue_id

    ,vs.registration_no
    ,t1.foil_no
FROM
    `adm_tran_examination_schedule` as es
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
    JOIN adm_tran_exam_schedule_venue as esv on esv.examination_schedule_details_id = esd.examination_schedule_details_id
    JOIN adm_mst_venue_selection as vs on vs.examination_schedule_details_id = esv.examination_schedule_details_id and vs.venue_id = esv.venue_id
    LEFT JOIN  
    (
        select esf.exam_schedule_foil_id,esf.examination_schedule_details_id
        ,esf.venue_id,esf.foil_no,frqp.registration_no
        from adm_tran_exam_schedule_foil as esf
        JOIN adm_tran_foil_registration_question_papper as frqp on frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
        ) as t1 on t1.examination_schedule_details_id =vs.examination_schedule_details_id 
         and t1.venue_id = esv.venue_id and t1.registration_no =vs.registration_no 
        
WHERE
    es.examination_schedule_id =var_schedule_id and t1.exam_schedule_foil_id is null
    ) as t2
    JOIN(
                SELECT
                        @sl := 0,
                        @st := 0,
                        @foil := 0
                ) AS v
    order by   t2.exam_schedule_venue_id
    ) as t3
    LEFT JOIN(
        
        SELECT
    esv.exam_schedule_venue_id
    ,max(esf.`foil_number`) as pre_foil_number
    
FROM
    `adm_tran_exam_schedule_foil` AS esf
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = esf.examination_schedule_details_id
    JOIN adm_tran_examination_schedule as es on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_tran_exam_schedule_venue as esv on esv.examination_schedule_details_id = esf.examination_schedule_details_id and esv.venue_id = esf.venue_id
    where es.client_id = @var_client_id
        
        ) as pre_foil on pre_foil.exam_schedule_venue_id = t3.exam_schedule_venue_id
    
    
    LEFT JOIN(
         SELECT
    esv.exam_schedule_venue_id
    ,max(esf.foil_no) as pre_foil_no
    
FROM
    `adm_tran_exam_schedule_foil` AS esf
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = esf.examination_schedule_details_id
    JOIN adm_tran_examination_schedule as es on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_tran_exam_schedule_venue as esv on esv.examination_schedule_details_id = esf.examination_schedule_details_id and esv.venue_id = esf.venue_id
    where es.examination_schedule_id = var_schedule_id
    GROUP by esv.exam_schedule_venue_id
        ) AS pre_foil_ on pre_foil_.exam_schedule_venue_id = t3.exam_schedule_venue_id;




















drop table if exists temp_foil_final_data ;

create temporary table if not exists temp_foil_final_data 

as

select

t1.examination_schedule_id,t1.examination_schedule_details_id,t1.exam_schedule_venue_id,t1.registration_no,t1.gen_tem_foil_no,t1.final_foil_number,t1.final_foil_no

from
(   
        
select
t1.*
,(t1.pre_foilnumber+@fn_sl) as final_foil_number
,@fn_sl:=@fn_sl+1
,(t1.gen_tem_foil_no+pre_foil_no) as final_foil_no
from
(   
SELECT examination_schedule_id,examination_schedule_details_id,exam_schedule_venue_id,registration_no,gen_tem_foil_no,coalesce(tus.pre_foil_number,0) as pre_foilnumber,coalesce(tus.pre_foil_no,0) as pre_foil_no from temp_foil_raw_data as tus group by tus.exam_schedule_venue_id,tus.gen_tem_foil_no) as t1 
JOIN(
SELECT
    @fn_sl := 1
        
) AS v) as t1;






INSERT INTO `adm_tran_exam_schedule_foil`(`examination_schedule_details_id`, `venue_id`, `foil_number`, `foil_no`, `foil_code`, `created_by`)

select ffd.`examination_schedule_details_id` 
,esv.`venue_id`
,ffd.`final_foil_number`
,ffd.`final_foil_no`
,'xxx' as `foil_code`
,@var_client_id as `created_by` 
from temp_foil_final_data as ffd 
join adm_tran_exam_schedule_venue as esv on esv.exam_schedule_venue_id = ffd.exam_schedule_venue_id;






INSERT INTO `adm_tran_foil_registration_question_papper`(`exam_schedule_foil_id`, `registration_no`, `created_by`) 

select esf.exam_schedule_foil_id,tfrd.registration_no ,@var_client_id as created_by from adm_tran_exam_schedule_foil as esf
join temp_foil_final_data as ffd on ffd.final_foil_number = esf.foil_number
join  temp_foil_raw_data as tfrd on tfrd.gen_tem_foil_no = ffd.gen_tem_foil_no and tfrd.exam_schedule_venue_id=ffd.exam_schedule_venue_id;


END;;

DROP PROCEDURE IF EXISTS `lessonplan_routine_assign_teacher_student`;;
CREATE PROCEDURE `lessonplan_routine_assign_teacher_student`(IN `var_routine_lesson_plan_session_id` int, IN `var_exam_type` varchar(25), IN `var_exam_id` int)
BEGIN

drop table if exists temp_mc_info;
CREATE TEMPORARY TABLE temp_mc_info

select 

t1.*,
t2.course_id,
t2.teacher_id,
t2.routine_header_section_id,
t2.section_id,
t2.id as student_user_id

from
(

 
 
 
 SELECT
    rlps.routine_lesson_plan_session_id,
    rlps.teacher_lesson_plan_course_session_id,
    elp.examination_lesson_plan_id,
    rlps.routine_id,
    rlps.client_id,
    rlps.created_by,
    rlps.partial_status,
    tlpcs.teacher_lesson_plan_course_id,
    tlpcs.lesson_plan_id,
    elp.examination_id,
    elp.pop_quiz_order_number,
    elp.exam_type,
    elp.validity_type,
    elp.validity as duration, 
    NOW() AS start_time,
    CASE 
        WHEN elp.validity_type = 'd' THEN NOW() + INTERVAL elp.validity DAY
        WHEN elp.validity_type = 'h' THEN NOW() + INTERVAL elp.validity HOUR
        WHEN elp.validity_type = 'm' THEN NOW() + INTERVAL elp.validity MINUTE
        ELSE NOW() + INTERVAL elp.validity SECOND
    END AS end_time

FROM
    `adm_mst_routine_lesson_plan_session` AS rlps
JOIN adm_tran_teacher_lesson_plan_course_session AS tlpcs
ON
    tlpcs.teacher_lesson_plan_course_session_id = rlps.teacher_lesson_plan_course_session_id AND tlpcs.is_active = 'y'
JOIN adm_mst_examination_lesson_plan AS elp
ON
    elp.lesson_plan_id = tlpcs.lesson_plan_id
JOIN adm_tran_examination as e on e.examination_id = elp.examination_id 
JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = e.exam_configuration_id
WHERE
    rlps.is_active = 'y' AND rlps.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id and if(var_exam_type ='q',elp.exam_type = 'q',elp.exam_type = 'a')
    and if(var_exam_id > 0 ,e.examination_id=var_exam_id,1=1)
) as t1

join(





SELECT
    rlps.routine_lesson_plan_session_id,
    rlps.teacher_lesson_plan_course_session_id,
    rlps.routine_id,
    rlps.partial_status,
    r.course_id,
    r.user_id as teacher_id,
    rhs.routine_header_section_id,
    rhs.section_id,
   u.id
 
FROM
    `adm_mst_routine_lesson_plan_session` AS rlps
    JOIN adm_tran_routine as r on r.routine_id = rlps.routine_id
    JOIN adm_tran_routine_header as rh on rh.routine_header_id = r.routine_header_id
    JOIN adm_tran_routine_header_section as rhs ON rhs.routine_header_id= rh.routine_header_id
   JOIN adm_tran_course_student as cs on cs.course_id = r.course_id and cs.section_id = rhs.section_id
    JOIN users as u on u.id = cs.user_id and u.status = 1
     and u.is_deleted = 'n'
WHERE
    rlps.is_active = 'y' AND rlps.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id



) as t2 on 1=1;



INSERT INTO `adm_tran_examination_lesson_plan_schedule`
( `examination_lesson_plan_id`,
    `routine_lesson_plan_session_id`,
    `start_time`,
    `duration`,
    `end_time`,
    `created_by`,
    `client_id`)
SELECT
    ti.`examination_lesson_plan_id`,
    ti.`routine_lesson_plan_session_id`,
    ti.`start_time`,
    ti.`duration`,
    ti.`end_time`,
    ti.`created_by`,
    ti.`client_id`
FROM
    temp_mc_info as ti
    left JOIN adm_tran_examination_lesson_plan_schedule as elps
     on ti.examination_lesson_plan_id = elps.examination_lesson_plan_id
     and  elps.routine_lesson_plan_session_id = ti.routine_lesson_plan_session_id 
    where elps.examination_lesson_plan_schedule_id is null
    GROUP BY
    ti.routine_lesson_plan_session_id,ti.examination_lesson_plan_id;




INSERT INTO `adm_tran_assign_exam_student`
(examination_id,student_id,routine_lesson_plan_session_id
,client_id,created_by)
select 
    ti.`examination_id`,
    ti.student_user_id as student_id,
    ti.`routine_lesson_plan_session_id`,
    ti.client_id,
    ti.created_by
from temp_mc_info as ti
left JOIN adm_tran_assign_exam_student as aes 
 on ti.examination_id = aes.examination_id
 and ti.student_user_id = aes.student_id
 and ti.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id
 where aes.assign_exam_student_id is null;



 
 INSERT into adm_tran_assign_exam_teacher(
examination_id,
teacher_id,
routine_lesson_plan_session_id,
client_id,
created_by
)
select 
    ti.`examination_id`,
    ti.teacher_id as teacher_id,
    ti.`routine_lesson_plan_session_id`,
    ti.client_id,
    ti.created_by
from temp_mc_info as ti
left JOIN adm_tran_assign_exam_teacher as aet 
 on ti.examination_id = aet.examination_id
 and ti.teacher_id = aet.teacher_id
 and ti.routine_lesson_plan_session_id = aet.routine_lesson_plan_session_id
 where aet.assign_exam_teacher_id is null
 group by ti.routine_lesson_plan_session_id,ti.examination_id,ti.teacher_id;
    

 

INSERT into adm_tran_assign_exam_teacher_student(
    examination_id,
    assign_exam_teacher__id,
    assign_exam_student_id,
    client_id,
    created_by

    )
select 
    ti.`examination_id`,
    aet.assign_exam_teacher_id as teacher_id,
    aes.`assign_exam_student_id` as assign_exam_student_id,
    ti.client_id,
    ti.created_by
from temp_mc_info as ti
join adm_tran_assign_exam_student as aes on aes.examination_id = ti.examination_id and ti.student_user_id = aes.student_id and aes.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id

join adm_tran_assign_exam_teacher as aet on aet.examination_id = ti.examination_id and ti.teacher_id = aet.teacher_id and aet.routine_lesson_plan_session_id = var_routine_lesson_plan_session_id

left JOIN adm_tran_assign_exam_teacher_student as aets 
 on ti.examination_id = aets.examination_id
 and aet.assign_exam_teacher_id = aets.assign_exam_teacher__id
 and aes.assign_exam_student_id = aets.assign_exam_student_id
 where aets.assign_exam_teacher_student_id is null;
 
 
END;;

DROP PROCEDURE IF EXISTS `off_line_saffal_question`;;
CREATE PROCEDURE `off_line_saffal_question`(IN `var_examination_id` INT)
BEGIN

INSERT INTO `adm_tran_off_line_question_saffal`(`off_safal_question_set_id`, `set_name`, `examination_configuration_details_id`, `question_id`, `sequence_number`)

SELECT

    result_.off_safal_question_set_id,
                result_.set_name,
                result_.examination_configuration_details_id,
                result_.question_id,
                result_.sequence_number
 FROM
 (

SELECT
                off_safal_question_set_id,
                set_name,
                examination_configuration_details_id,
                question_id,
                IF(@st = off_safal_question_set_id, @sl := @sl +1, @sl := 1) AS sequence_number,
                
            
                @st := off_safal_question_set_id
            FROM
                (
                
                SELECT
                        t1.off_safal_question_set_id,
                        t1.set_name,
                        t3.examination_configuration_details_id,
                        t3.question_id,
                        FLOOR(15 + RAND() *(100 -15)) AS rnd
                FROM
                        `adm_tran_off_safal_question_set` AS t1
                JOIN adm_tran_examination AS t2
                ON
                        t1.examination_id = t2.examination_id
                JOIN adm_mst_examination_configuration as ec
                ON 
                        ec.examination_configuration_id = t2.exam_configuration_id      
                JOIN adm_tran_examination_question AS t3
                ON
                        t3.examination_id = t2.examination_id 
                JOIN(
                SELECT
                        @sl := 0,
                        @st := 0
                ) AS v
            WHERE
                t1.examination_id = 204
                
            ORDER BY
                    t1.off_safal_question_set_id, t3.examination_configuration_details_id,
                    rnd 
                    ) AS t1
                    ) as result_ 
                    LEFT JOIN adm_tran_off_line_question_saffal as tt on tt.off_safal_question_set_id=result_.off_safal_question_set_id and tt.examination_configuration_details_id = result_.examination_configuration_details_id 
                    where tt.off_line_question_saffal_id is null;
end;;

DROP PROCEDURE IF EXISTS `OtherTypeMarksToTab2`;;
CREATE PROCEDURE `OtherTypeMarksToTab2`(IN `var_examination_schedule_details_id` INT, IN `var_type` ENUM('t','p','i','v'))
BEGIN


DELETE
    tab2.*
FROM
    `adm_tran_others_type_marks` AS otm
LEFT JOIN adm_tran_tab2 AS tab2
ON
    tab2.registration_no = otm.registration_no AND otm.examination_schedule_details_id = tab2.examination_schedule_details_id AND otm.marks_type = tab2.marks_type AND tab2.ready_for_result = 'n'
WHERE
    otm.examination_schedule_details_id = var_examination_schedule_details_id AND otm.marks_type = var_type COLLATE utf8mb4_general_ci AND tab2.tab2_id IS NOT NULL;





INSERT INTO `adm_tran_tab2`(
    `examination_schedule_details_id`,
    `registration_no`,
    `marks_type`,
    `marks`,
    `client_id`,
    `is_active`,
    `created_by`
)
SELECT
    otm.`examination_schedule_details_id`,
    otm.`registration_no`,
    otm.`marks_type`,
    otm.`marks`,
    otm.`client_id`,
    otm.`is_active`,
    otm.`created_by`
FROM
    `adm_tran_others_type_marks` AS otm
LEFT JOIN adm_tran_tab2 AS tab2
ON
    tab2.registration_no = otm.registration_no AND otm.examination_schedule_details_id = tab2.examination_schedule_details_id AND otm.marks_type = tab2.marks_type
WHERE
    otm.examination_schedule_details_id = var_examination_schedule_details_id AND otm.marks_type = var_type COLLATE utf8mb4_general_ci AND tab2.tab2_id IS NULL;



END;;

DROP PROCEDURE IF EXISTS `parent_to_child_account_structure`;;
CREATE PROCEDURE `parent_to_child_account_structure`(IN `var_user_id` int)
BEGIN
 
SELECT @var_academic_struct_id := last_login_auth_struct 
 FROM users WHERE id = var_user_id;
CREATE TEMPORARY TABLE temp_child_relation
 
WITH RECURSIVE ParentHierarchy AS (
    SELECT academic_struct_id,parent_academic_struct_id
    FROM adm_tran_academic_struct
    WHERE academic_struct_id = @var_academic_struct_id
    UNION ALL
    SELECT t.academic_struct_id,t.parent_academic_struct_id
    FROM adm_tran_academic_struct as t
    INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
)
SELECT * FROM ParentHierarchy;
 
SELECT @varacademic_struct_id := GROUP_CONCAT(academic_struct_id)  
from temp_child_relation order BY academic_struct_id ASC;
 
UPDATE users set access_to_academic_struct_id= @varacademic_struct_id 
where id=var_user_id;
 
END;;

DROP PROCEDURE IF EXISTS `parent_to_child_account_structure_by_id`;;
CREATE PROCEDURE `parent_to_child_account_structure_by_id`(IN `var_academic_struct_id` int)
BEGIN
 
drop table if exists temp_child_relation ;
CREATE TEMPORARY TABLE temp_child_relation
 
WITH RECURSIVE ParentHierarchy AS (
    SELECT academic_struct_id,parent_academic_struct_id
    FROM adm_tran_academic_struct
    WHERE academic_struct_id = var_academic_struct_id
    UNION ALL
    SELECT t.academic_struct_id,t.parent_academic_struct_id
    FROM adm_tran_academic_struct as t
    INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
)
SELECT * FROM ParentHierarchy;
 
SELECT  GROUP_CONCAT(academic_struct_id)  as parent_child 
from temp_child_relation order BY academic_struct_id ASC;
 

 
END;;

DROP PROCEDURE IF EXISTS `parent_to_child_account_structure_mobile`;;
CREATE PROCEDURE `parent_to_child_account_structure_mobile`(IN `var_user_id` int)
BEGIN
SELECT @var_academic_struct_id := last_login_auth_struct_mobile 
FROM users WHERE id = var_user_id;
CREATE TEMPORARY TABLE temp_child_relation
WITH RECURSIVE ParentHierarchy AS (
    SELECT academic_struct_id,parent_academic_struct_id
    FROM adm_tran_academic_struct
    WHERE academic_struct_id = @var_academic_struct_id
    UNION ALL
    SELECT t.academic_struct_id,t.parent_academic_struct_id
    FROM adm_tran_academic_struct as t
    INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
)
SELECT * FROM ParentHierarchy;
SELECT @varacademic_struct_id := GROUP_CONCAT(academic_struct_id)  
from temp_child_relation order BY academic_struct_id ASC;
UPDATE users set access_to_academic_struct_id_mobile= @varacademic_struct_id 
where id=var_user_id;

UPDATE
    users
JOIN(
    SELECT
        u.id,
        IF(r.is_teacher_spacific = 'y', 't', if(r.student_specific ='y','s','op')) AS user_type
    FROM
        users AS u
    JOIN model_has_roles AS hr
    ON
        u.id = hr.model_id
    LEFT JOIN roles AS r
    ON
        hr.role_id = r.id AND(
        IF(
            u.last_login_role_mobile IS NULL,
            r.is_teacher_spacific = 'y' OR r.student_specific = 'y'
        ,
        r.name = u.last_login_role_mobile
       )
    )
    WHERE
        u.id = var_user_id
    LIMIT 1
) AS t1
ON
    t1.id = users.id
SET
    users.user_type_mobile = t1.user_type;

END;;

DROP PROCEDURE IF EXISTS `parent_to_child_account_structure_name_by_id`;;
CREATE PROCEDURE `parent_to_child_account_structure_name_by_id`(IN `var_academic_struct_id` INT)
BEGIN
 
drop table if exists temp_child_relation ;
CREATE TEMPORARY TABLE temp_child_relation
 
WITH RECURSIVE ParentHierarchy AS (
    SELECT academic_struct_id,parent_academic_struct_id,name
    FROM adm_tran_academic_struct
    WHERE academic_struct_id = var_academic_struct_id
    UNION ALL
    SELECT t.academic_struct_id,t.parent_academic_struct_id,t.name
    FROM adm_tran_academic_struct as t
    INNER JOIN ParentHierarchy ph ON t.parent_academic_struct_id = ph.academic_struct_id
)
SELECT * FROM ParentHierarchy;
 
SELECT * 
from temp_child_relation GROUP BY academic_struct_id  order BY academic_struct_id ASC;
 

 
END;;

DROP PROCEDURE IF EXISTS `parent_to_child_course_structure`;;
CREATE PROCEDURE `parent_to_child_course_structure`(IN `var_course_structure_id` INT)
BEGIN

CREATE TEMPORARY TABLE temp_child_relation

WITH RECURSIVE ParentHierarchy AS (
    SELECT course_structure_id, parent_course_structure_id,course_id
    FROM adm_tran_course_structure
    WHERE course_structure_id = var_course_structure_id
    UNION ALL
    SELECT t.course_structure_id, t.parent_course_structure_id,t.course_id
    FROM adm_tran_course_structure t
    INNER JOIN ParentHierarchy ph ON t.parent_course_structure_id = ph.course_structure_id
)
SELECT * FROM ParentHierarchy;

SELECT * from temp_child_relation order BY course_structure_id ASC;


END;;

DROP PROCEDURE IF EXISTS `preExamAutomationTask`;;
CREATE PROCEDURE `preExamAutomationTask`(IN `var_examination_schedule_id` INT)
BEGIN
select @schedule_exam_in_singale_venue := schedule_exam_in_singale_venue  from adm_mst_client as client
JOIN adm_tran_examination_schedule AS es on es.client_id =client.client_id 
WHERE  es.examination_schedule_id = var_examination_schedule_id; 

SELECT @schedule_exam_in_singale_venue;

CASE(@schedule_exam_in_singale_venue)
    WHEN 'y' THEN
    SELECT * from adm_tran_venue;
    ELSE
    SELECT * FROM adm_tran_exam_schedule_venue;
    
end CASE;

END;;

DROP PROCEDURE IF EXISTS `prepare_exam_through_course_survey`;;
CREATE PROCEDURE `prepare_exam_through_course_survey`(IN `var_course_survey_header_id` int, IN `var_lib_id` int)
BEGIN
 
 



DELETE q.*
    
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    join adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
     
WHERE
   csh.course_survey_header_id = var_course_survey_header_id;



INSERT INTO `adm_tran_question`(
    `question_type_id`,
    `question_type_label_id`,
    `question_txt`,
    `client_id`,
    `created_by`,
    `course_survey_question_id`
)
SELECT
    13 as question_type_id
    ,0 as question_type_label_id
    ,csq.question
    ,cs.client_id
    ,cs.created_by
    ,csq.course_survey_question_id
    
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    left join adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
     
WHERE
    q.question_id is null and csh.course_survey_header_id = var_course_survey_header_id;





delete qo.*

FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    JOIN adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
    JOIN adm_tran_course_survey_answer as csa on csa.course_survey_id = csq.course_survey_id
    JOIN adm_tran_question_option qo on qo.question_id = q.question_id and qo.course_survey_answer_id = csa.course_survey_answer_id
     
WHERE
    csh.course_survey_header_id = var_course_survey_header_id;



INSERT INTO `adm_tran_question_option`(
    `option_sequence`,
    `question_id`,
    `course_survey_answer_id`,
    `option_value`,
    `is_correct`,
    `created_by`
)

SELECT
    csa.ordering as option_sequence 
    ,q.question_id
    ,csa.course_survey_answer_id
    ,csa.answer as option_value
    ,'on' as is_correct
    ,cs.created_by     
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
    JOIN adm_tran_question as q on q.course_survey_question_id = csq.course_survey_question_id
    JOIN adm_tran_course_survey_answer as csa on csa.course_survey_id = csq.course_survey_id
    left JOIN adm_tran_question_option qo on qo.question_id = q.question_id and qo.course_survey_answer_id = csa.course_survey_answer_id
     
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and qo.question_option_id is null ORDER BY q.question_id,csa.ordering ASC;    





delete qt.*
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_course_survey_question AS csq
ON
    csq.course_survey_id = cs.course_survey_id
JOIN adm_tran_question AS q
ON
    q.course_survey_question_id = csq.course_survey_question_id
JOIN adm_tran_question_tagging as qt on qt.question_id = q.question_id    
WHERE
    csh.course_survey_header_id = var_course_survey_header_id
     ;



INSERT INTO `adm_tran_question_tagging`(
    `courses_id`,
    `question_difficulty_id`,
    `question_id`,
    `created_by`
)
SELECT
    if(csh.course_id,csh.course_id,cstru.course_id) as courses_id,
    1 AS question_difficulty_id,
    q.question_id,
    cs.created_by
FROM
    adm_tran_course_survey_header as csh
left join adm_tran_course_structure as cstru on csh.course_structure_id = cstru.course_structure_id   
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_course_survey_question AS csq
ON
    csq.course_survey_id = cs.course_survey_id
JOIN adm_tran_question AS q
ON
    q.course_survey_question_id = csq.course_survey_question_id
LEFT JOIN adm_tran_question_tagging as qt on qt.question_id = q.question_id    
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and qt.question_tagging_id is null;







delete e.*
,se.* 

FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    join adm_tran_examination as e on e.course_survey_id = cs.course_survey_id
    join adm_mst_survey_exam as se on e.examination_id = se.examination_id
 
WHERE
    csh.course_survey_header_id = var_course_survey_header_id;




 INSERT INTO `adm_tran_examination`(
    `examination_name_id`,
    `exam_configuration_id`,
    `exam_type`,
    `exam_method`,
    `set_name_id`,
    `name`,
    `course_survey_id`,
    `client_id`,
    `created_by`
)

select t1.* FROM(
SELECT
    1 as examination_name_id,
    ec.examination_configuration_id as exam_configuration_id,
    's' as 'exam_type',
    'on' as exam_method,
    0 as set_name_id,
    CONCAT(
        'survey-',
        (COUNT(cs.`course_survey_id`) +1)
    ) AS exam_name,
    cs.course_survey_id,
     cs.client_id,
     cs.created_by
FROM
    adm_tran_course_survey_header as csh
    join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
    JOIN adm_mst_examination_configuration as ec on 1=1 and ec.is_default = 'y' AND ec.client_id = 1
WHERE
    csh.course_survey_header_id = var_course_survey_header_id
having cs.`course_survey_id` is not null
    ) as t1
     LEFT JOIN adm_tran_examination as e on e.course_survey_id = t1.course_survey_id
     WHERE e.course_survey_id is null; 



delete eq.*
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_examination AS e
ON
    e.course_survey_id = cs.course_survey_id
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id

JOIN adm_tran_examination_question as eq on eq.examination_id= e.examination_id 
    and csh.course_survey_header_id = var_course_survey_header_id 
    ; 


INSERT INTO `adm_tran_examination_question`(
    `examination_configuration_details_id`,
    `examination_id`,
    `question_id`,
    weightage,
    `client_id`,
    `created_by`
)
SELECT
    ecd.examination_configuration_details_id
    ,e.examination_id
    ,q.question_id
    ,0 as weightage
    ,e.client_id
    ,e.created_by
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_examination AS e
ON
    e.course_survey_id = cs.course_survey_id
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = e.exam_configuration_id
JOIN adm_tran_course_survey_question as csq on csq.course_survey_id = cs.course_survey_id
JOIN adm_tran_question as q on q.course_survey_question_id= csq.course_survey_question_id

LEFT JOIN adm_tran_examination_question as eq on eq.examination_id= e.examination_id and eq.question_id=q.question_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id 
    and eq.examination_question_id is null;     




INSERT INTO `adm_mst_survey_exam`(
    `examination_id`,
    `course_survey_id`,
    `client_id`,
    `created_by`
)
SELECT
    e.examination_id,
    cs.course_survey_id,
    cs.client_id,
    cs.created_by
FROM
    adm_tran_course_survey_header as csh
join `adm_tran_course_survey` AS cs on cs.course_survey_id = csh.course_survey_id
JOIN adm_tran_examination AS e
ON
    cs.course_survey_id = e.course_survey_id
LEFT JOIN adm_mst_survey_exam AS se
ON
    se.course_survey_id = cs.course_survey_id AND se.examination_id = e.examination_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id AND se.survey_exam_id IS NULL;




INSERT INTO `adm_tran_examination_lesson_plan_schedule`(
    `course_survey_header_id`,
    `start_time`,
    `end_time`,
    `created_by`,
    `client_id`
)

SELECT
    csh.course_survey_header_id
    ,css.start_time
    ,css.end_time
    ,csh.created_by
    ,csh.client_id
    
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_tran_course_survey_settings as css on csh.course_survey_header_id = css.course_survey_header_id
    LEFT JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.course_survey_header_id =csh.course_survey_header_id
   where csh.course_survey_header_id = var_course_survey_header_id and elps.examination_lesson_plan_schedule_id is null;



delete aes.*
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_mst_survey_exam as se on se.course_survey_id =csh.course_survey_id
    JOIN adm_tran_course_student as cs on cs.course_id = csh.course_id
    JOIN adm_tran_assign_exam_student as aes on aes.course_survey_header_id = csh.course_survey_header_id and aes.student_id = cs.user_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id;




INSERT INTO `adm_tran_assign_exam_student`(
  
    `examination_id`,
    `student_id`,
    `client_id`,
    `created_by`,
    `course_survey_header_id`
)

SELECT
    se.examination_id
    ,cs.user_id
    ,csh.client_id
    ,csh.created_by
    ,csh.course_survey_header_id
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_mst_survey_exam as se on se.course_survey_id =csh.course_survey_id

    JOIN adm_tran_course_student as cs on cs.course_id = csh.course_id 
    and csh.course_id is not null and csh.course_structure_id is null
    LEFT JOIN adm_tran_assign_exam_student as aes on aes.course_survey_header_id = csh.course_survey_header_id and aes.student_id = cs.user_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and aes.assign_exam_student_id is null;





INSERT INTO `adm_tran_assign_exam_student`(
  
    `examination_id`,
    `student_id`,
    `client_id`,
    `created_by`,
    `course_survey_header_id`
)

SELECT
    se.examination_id
    ,cs.user_id
    ,csh.client_id
    ,csh.created_by
    ,csh.course_survey_header_id
FROM
    `adm_tran_course_survey_header` as csh
    JOIN adm_mst_survey_exam as se on se.course_survey_id =csh.course_survey_id
    JOIN adm_tran_course_structure as cstru on cstru.course_structure_id = csh.course_structure_id 
     and csh.course_structure_id is not null and csh.course_id is null

    JOIN adm_tran_course_student as cs on cs.course_id = cstru.course_id
    and if(cstru.section_id,cs.section_id = cstru.section_id,1=1) 

    LEFT JOIN adm_tran_assign_exam_student as aes on aes.course_survey_header_id = csh.course_survey_header_id and aes.student_id = cs.user_id
WHERE
    csh.course_survey_header_id = var_course_survey_header_id and aes.assign_exam_student_id is null;




END;;

DROP PROCEDURE IF EXISTS `proctoring_feedback`;;
CREATE PROCEDURE `proctoring_feedback`(IN `var_user_id` INT, IN `var_exam_id` INT)
BEGIN

SELECT client_id into @var_client_id  FROM `adm_tran_examination` WHERE examination_id =var_exam_id;




DROP TEMPORARY TABLE IF EXISTS temp_op_table;
 
CREATE TEMPORARY TABLE temp_op_table

SELECT
    rpv.lms_response_process_value_id,rpv.value
FROM
    `proc_tran_lms_response_process_value` as rpv
    JOIN proc_tran_api_response as air 
    on air.api_response_id = rpv.api_response_id 
    and air.user_id=var_user_id 
    and air.exam_id =var_exam_id
WHERE
    rpv.already_row_has_used = 'n';
    

UPDATE `proc_tran_lms_response_process_value` as rpv 
JOIN temp_op_table as t 
on rpv.lms_response_process_value_id = t.lms_response_process_value_id
set rpv.already_row_has_used='y';


select 
 
value as respone_value 
from temp_op_table order by lms_response_process_value_id DESC;



END;;

DROP PROCEDURE IF EXISTS `proctoring_response_opt`;;
CREATE PROCEDURE `proctoring_response_opt`(IN `var_user_id` INT, IN `var_exam_id` INT)
BEGIN



SELECT @var_client_id := client_id FROM `adm_tran_examination` WHERE examination_id =var_exam_id;



INSERT INTO `proc_tran_lms_response_process_value`(
    `respone_value_id`,
    `api_response_id`,
    `value`,
    `client_id`,
    `created_by`
)
SELECT
    23,
    air.api_response_id,
    "Missing orignal candidate",
    @var_client_id,
    @var_client_id
FROM
    `proc_tran_api_response` AS air
    left JOIN proc_tran_lms_response_process_value as rpv on rpv.api_response_id = air.api_response_id and rpv.respone_value_id =23
WHERE
    verification_details = 'False' and air.user_id=var_user_id and air.exam_id=var_exam_id and rpv.lms_response_process_value_id is null;




INSERT INTO `proc_tran_lms_response_process_value`(
    `respone_value_id`,
    `api_response_id`,
    `value`,
    `client_id`,
    `created_by`
)
SELECT
    rv.respone_value_id,
    air.api_response_id,
    air.conclusion,
    @var_client_id,
    @var_client_id
FROM
    `proc_tran_api_response` AS air
JOIN proc_mst_respone_value AS rv
ON
    air.conclusion = rv.value AND rv.is_need_to_process = 'y' AND air.user_id = var_user_id AND air.exam_id = var_exam_id
LEFT JOIN proc_tran_lms_response_process_value AS rpv
ON
    rpv.respone_value_id = rv.respone_value_id AND air.api_response_id = rpv.api_response_id
WHERE
    rpv.lms_response_process_value_id IS NULL;


END;;

DROP PROCEDURE IF EXISTS `rapa_exam_student_assign`;;
CREATE PROCEDURE `rapa_exam_student_assign`(IN `var_ra_pa_schedule_details_id` INT)
BEGIN
SELECT
    @total_exam := count(sd.ra_pa_schedule_details_id) 
FROM
    adm_tran_rapa_schedule_details as sd
    JOIN  adm_mst_examination_configuration as ec on ec.rapa_schedule_details_id = sd.ra_pa_schedule_details_id
    JOIN  adm_tran_examination as e on e.exam_configuration_id = ec.examination_configuration_id
WHERE
    sd.ra_pa_schedule_details_id = var_ra_pa_schedule_details_id;
 
drop table if exists temp_assign_exam_student;
create temporary table if not exists temp_assign_exam_student
as   
SELECT t1.examination_id
,t2.student_id 
,t1.client_id
,t1.created_by
from
(
SELECT
    s.`rapa_schedule_id`
    ,sd.ra_pa_schedule_details_id
    ,sd.rpa_ra_type
    ,sd.rapa_exam_type_id
    ,ret.name
    ,ec.examination_configuration_id
    ,e.examination_id
    ,if(@sl_=0,@sl_:=1,@sl_:=@sl_+1) as sl
    ,e.client_id
    ,e.created_by
FROM
    `adm_tran_rapa_schedule` AS s
    JOIN  adm_tran_rapa_schedule_details as sd on sd.rapa_schedule_id = s.rapa_schedule_id
    JOIN adm_mst_rapa_exam_type as ret on ret.rapa_exam_type_id = sd.rapa_exam_type_id
    JOIN  adm_mst_examination_configuration as ec on ec.rapa_schedule_details_id = sd.ra_pa_schedule_details_id
    JOIN  adm_tran_examination as e on e.exam_configuration_id = ec.examination_configuration_id
    join (SELECT @sl_ :=0) as v
WHERE
    sd.ra_pa_schedule_details_id = var_ra_pa_schedule_details_id
    ) as t1 
    JOIN 
    (
        SELECT
        s.`rapa_schedule_id`
        ,sd.ra_pa_schedule_details_id
        ,sds.student_id
        ,if(@sl=0 || @sl> @total_exam-1,@sl:=1,@sl:=@sl+1) as sl
        FROM
        `adm_tran_rapa_schedule` AS s
        JOIN  adm_tran_rapa_schedule_details as sd on sd.rapa_schedule_id = s.rapa_schedule_id
        JOIN adm_tran_rapa_schedule_details_student as sds on sds.ra_pa_schedule_details_id = sd.ra_pa_schedule_details_id
        JOIN (SELECT @sl:=0) as v
        WHERE
        sd.ra_pa_schedule_details_id = var_ra_pa_schedule_details_id
    ) as t2 on t2.ra_pa_schedule_details_id = t1.ra_pa_schedule_details_id and t1.sl=t2.sl
    ORDER by t1.examination_id;

    
    drop table if exists temp_exam_time;
    create temporary table if not exists temp_exam_time
    as
    SELECT
    sd.ra_pa_schedule_details_id
    ,e.examination_id
    ,sdet.rapa_schedule_details_exam_time_id
    ,if(@exam_id = e.examination_id,@sl:=@sl+1,@sl:=1) as sl
    ,@exam_id := e.examination_id as _examination_id
    FROM
    adm_tran_rapa_schedule_details as sd
    JOIN  adm_mst_examination_configuration as ec on ec.rapa_schedule_details_id = sd.ra_pa_schedule_details_id
    JOIN  adm_tran_examination as e on e.exam_configuration_id = ec.examination_configuration_id
    JOIN adm_tran_rapa_schedule_details_exam_time as sdet ON sdet.examination_id = e.examination_id
    JOIN (SELECT @sl:=0,@exam_id:=0) as v 
    WHERE
    sd.ra_pa_schedule_details_id = var_ra_pa_schedule_details_id;

    
    drop table if exists temp_sti;
    create temporary table if not exists temp_sti
    as

    select t.examination_id,t.student_id,t.client_id
    ,t.created_by
    ,if(@exam_id = t.examination_id && @sl<mt.max_st,@sl:=@sl+1,@sl:=1) as sl
    ,@exam_id := t.examination_id  as _examination_id
    from temp_assign_exam_student as t
    JOIN (select @sl:=0,@exam_id:=0) as v
    left JOIN(
    SELECT t1.examination_id,max(t1.sl) as max_st
    from temp_exam_time as t1 
    GROUP by t1.examination_id
    ) as mt on mt.examination_id = t.examination_id;





    INSERT INTO `adm_tran_assign_exam_student`
    ( `examination_id`, `student_id`, `client_id`, `created_by`,rapa_schedule_details_exam_time_id)
 
    select t.examination_id,t.student_id,t.client_id
    ,t.created_by,et.rapa_schedule_details_exam_time_id 
    from temp_sti as t
    left JOIN temp_exam_time as et on et.examination_id=t.examination_id 
        and et.sl = t.sl
    left JOIN adm_tran_assign_exam_student as es 
     on t.examination_id = es.examination_id
     and t.student_id = es.student_id
     where es.assign_exam_student_id is null;

     
     update adm_tran_assign_exam_student as m_aes 
join(
SELECT
    sd.ra_pa_schedule_details_id
    ,e.examination_id
    ,aes.assign_exam_student_id
    ,aes.student_id
    ,aes.rapa_schedule_details_exam_time_id
    ,sdet.start_on
    ,sdet.end_at
    ,if(@sdet = aes.rapa_schedule_details_exam_time_id, @start_time,sdet.start_on) as start_time
    ,if(@sdet = aes.rapa_schedule_details_exam_time_id, DATE_ADD(@start_time, INTERVAL 20 MINUTE),DATE_ADD(sdet.start_on, INTERVAL 20 MINUTE)) as end_time
 
    ,if(@sdet = aes.rapa_schedule_details_exam_time_id, @start_time :=DATE_ADD(@start_time, INTERVAL 22 MINUTE),@start_time :=DATE_ADD(sdet.start_on, INTERVAL 22 MINUTE)) as start_time_inc
 
    ,@sdet := aes.rapa_schedule_details_exam_time_id as _sdet
    FROM
    adm_tran_rapa_schedule_details as sd
    JOIN  adm_mst_examination_configuration as ec on ec.rapa_schedule_details_id = sd.ra_pa_schedule_details_id
    JOIN  adm_tran_examination as e on e.exam_configuration_id = ec.examination_configuration_id
    JOIN adm_tran_assign_exam_student as aes on aes.examination_id =e.examination_id
    JOIN adm_tran_rapa_schedule_details_exam_time as sdet ON sdet.rapa_schedule_details_exam_time_id = aes.rapa_schedule_details_exam_time_id
    JOIN (SELECT @sl:=0,@sdet:=0,@start_time:=0) as v 
    WHERE
    sd.ra_pa_schedule_details_id = var_ra_pa_schedule_details_id and sd.rapa_exam_type_id = 2) as t1 on t1.assign_exam_student_id = m_aes.assign_exam_student_id
    SET m_aes.start_time =t1.start_time,m_aes.end_at = t1.end_time,m_aes.duration=20;
END;;

DROP PROCEDURE IF EXISTS `rubric_indicator_value_to_real_value`;;
CREATE PROCEDURE `rubric_indicator_value_to_real_value`(IN `var_course_id` INT, IN `var_gc_header_id` INT, IN `var_marking_scheme_id` INT)
BEGIN
INSERT INTO `adm_mst_ind_student_custom_marking_scheme_val`(
    `tran_gc_marking_scheme_id`,
    `student_id`,
    `course_id`,
    `get_score`,
    `client_id`,
    `created_by`
)
SELECT
        t1.tran_gc_marking_scheme_id,
        t1.`student_id`,
        t1.`course_id`,
        t1.points as get_score,
        t1.`client_id`,
        t1.`created_by`
FROM
    (
    SELECT
        ms.tran_gc_marking_scheme_id,
        imscmi.`student_id`,
        msc.`course_id`,
        SUM(mscmsm.points) AS points,
        ms.`client_id`,
        ms.client_id AS `created_by`
    FROM
        `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` AS imscmi
    JOIN adm_tran_gc_marking_scheme_custom_marks_score_mapping AS mscmsm
    ON
        mscmsm.rubric_id = imscmi.rubric_id AND mscmsm.gc_marking_scheme_custom_marks_indicators_id = imscmi.gc_marking_scheme_custom_marks_indicators_id
    JOIN adm_tran_gc_marking_scheme_custom_marks_indicators AS mscmi
    ON
        mscmsm.gc_marking_scheme_custom_marks_indicators_id = mscmi.gc_marking_scheme_custom_marks_indicators_id
    JOIN adm_tran_rubric AS r
    ON
        r.rubric_id = mscmsm.rubric_id
    JOIN adm_tran_gc_marking_scheme_ind_total_custom_marks AS msitcm
    ON
        msitcm.gc_marking_scheme_ind_total_custom_marks_id = r.gc_marking_scheme_ind_total_custom_marks_id AND msitcm.gc_marking_scheme_ind_total_custom_marks_id = mscmi.gc_marking_scheme_ind_total_custom_marks_id
    JOIN adm_tran_gc_marking_scheme AS ms
    ON
        ms.tran_gc_marking_scheme_id = msitcm.tran_gc_marking_scheme_id AND ms.tran_gc_marking_scheme_id = var_marking_scheme_id
    JOIN adm_mst_gc_marking_scheme_header AS msh
    ON
        msh.gc_marking_scheme_header_id = ms.gc_marking_scheme_header_id
    JOIN adm_gc_marking_scheme_course AS msc
    ON
        msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id AND msc.course_id = var_course_id AND msh.gc_marking_scheme_header_id = var_gc_header_id
    GROUP BY
        ms.tran_gc_marking_scheme_id,
        imscmi.student_id
) AS t1
LEFT JOIN adm_mst_ind_student_custom_marking_scheme_val AS scmsv
ON
    scmsv.tran_gc_marking_scheme_id = t1.tran_gc_marking_scheme_id AND scmsv.student_id = t1.student_id
WHERE
    scmsv.ind_student_custom_marking_scheme_val_id IS NULL;

END;;

DROP PROCEDURE IF EXISTS `schedulTotalMarksCal`;;
CREATE PROCEDURE `schedulTotalMarksCal`(IN `var_examination_schedule_id` int)
BEGIN


INSERT INTO `adm_tran_examination_schedule_details_total_result_marks`( `registration_no`, `examination_schedule_details_id`, `marks`, `client_id`)

SELECT t1.* FROM
(
SELECT
    tab2.registration_no,tab2.examination_schedule_details_id,sum(tab2.marks) as marks,es.client_id
FROM
    `adm_tran_tab2` as tab2
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = tab2.examination_schedule_details_id
    JOIN adm_tran_examination_schedule as es on es.examination_schedule_id =esd.examination_schedule_id 
    
WHERE
   es.examination_schedule_id =var_examination_schedule_id and tab2.ready_for_result = 'y'
   GROUP by tab2.examination_schedule_details_id,tab2.registration_no) as t1
   LEFT JOIN adm_tran_examination_schedule_details_total_result_marks as esdtrm on t1.examination_schedule_details_id = esdtrm.examination_schedule_details_id and t1.registration_no = esdtrm.registration_no
   WHERE esdtrm.examination_schedule_details_total_result_marks_id is null;
   
   





DELETE
igb.*
FROM
adm_tran_ind_grade_book AS igb
JOIN(

SELECT


aes.`examination_id`,
u.id as student_id,
esd.mst_courses_id integrated_course_id,
ec.total_marks,
tab2.marks AS get_score,
ec.client_id,
ec.client_id AS created_by
FROM
`adm_tran_examination_schedule_details_total_result_marks` as tab2
JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = tab2.examination_schedule_details_id
JOIN adm_tran_examination_schedule as es on es.examination_schedule_id =esd.examination_schedule_id
JOIN adm_tran_assign_exam_student as aes on aes.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_tran_foil_registration_question_papper as rqp on rqp.foil_registration_question_papper_id = aes.foil_registration_question_papper_id and  rqp.registration_no = tab2.registration_no
JOIN adm_student as s on s.system_generte_id = tab2.registration_no
JOIN users as u on u.id = s.user_id
JOIN adm_tran_examination as e on e.examination_id = aes.examination_id
JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = e.exam_configuration_id


WHERE
es.examination_schedule_id =var_examination_schedule_id
) AS t1
ON
t1.examination_id = igb.examination_id AND t1.student_id = igb.student_id AND t1.integrated_course_id = igb.course_id;


INSERT INTO `adm_tran_ind_grade_book`(
`examination_id`,
`student_id`,
`course_id`,
`total_marks`,
`get_score`,
`client_id`,
`created_by`
)

SELECT


aes.`examination_id`,
u.id as student_id,
esd.mst_courses_id integrated_course_id,
ec.total_marks,
tab2.marks AS get_score,
ec.client_id,
ec.client_id AS created_by
FROM
`adm_tran_examination_schedule_details_total_result_marks` as tab2
JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id = tab2.examination_schedule_details_id
JOIN adm_tran_examination_schedule as es on es.examination_schedule_id =esd.examination_schedule_id
JOIN adm_tran_assign_exam_student as aes on aes.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_tran_foil_registration_question_papper as rqp on rqp.foil_registration_question_papper_id = aes.foil_registration_question_papper_id and  rqp.registration_no = tab2.registration_no
JOIN adm_student as s on s.system_generte_id = tab2.registration_no
JOIN users as u on u.id = s.user_id
JOIN adm_tran_examination as e on e.examination_id = aes.examination_id
JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = e.exam_configuration_id


WHERE
es.examination_schedule_id =var_examination_schedule_id;   


END;;

DROP PROCEDURE IF EXISTS `sheduleStudentIntrigration`;;
CREATE PROCEDURE `sheduleStudentIntrigration`(IN `var_schedule_id` int)
BEGIN



INSERT INTO `adm_tran_exam_schedule_student`(`examination_schedule_id`, `registration_no`, `is_lms_student`, `migration_name`, `full_name`, `father_name`, `mother_name`, `phone_no`, `pincode`, `state_id`, `district_id`, `city_id`, `sub_1`, `sub_2`, `sub_3`, `sub_4`, `sub_5`, `sub_6`, `sub_7`, `sub_8`, `sub_9`, `sub_10`, `is_active`, `created_by`)

SELECT t3.examination_schedule_id
,u.identification_number as registration_no
,'y'
,'arivoo-lms'
,u.full_name
,'NA'
,'NA'
,u.mobile
,u.pin_code
,u.state_id
,null as district_id
,u.city_id

,MAX( IF(t3.sequence_number = 1, t3.mst_courses_id, NULL ) ) AS 'sub_1'
,MAX( IF(t3.sequence_number = 2, t3.mst_courses_id, NULL ) ) AS 'sub_2'
,MAX( IF(t3.sequence_number = 3, t3.mst_courses_id, NULL ) ) AS 'sub_3'
,MAX( IF(t3.sequence_number = 4, t3.mst_courses_id, NULL ) ) AS 'sub_4'
,MAX( IF(t3.sequence_number = 5, t3.mst_courses_id, NULL ) ) AS 'sub_5'

,MAX( IF(t3.sequence_number = 6, t3.mst_courses_id, NULL ) ) AS 'sub_6'
,MAX( IF(t3.sequence_number = 7, t3.mst_courses_id, NULL ) ) AS 'sub_7'
,MAX( IF(t3.sequence_number = 8, t3.mst_courses_id, NULL ) ) AS 'sub_8'
,MAX( IF(t3.sequence_number = 9, t3.mst_courses_id, NULL ) ) AS 'sub_9'
,MAX( IF(t3.sequence_number = 10, t3.mst_courses_id, NULL ) ) AS 'sub_10'
,'y'
,t3.client_id

FROM
(
SELECT t2.*
,IF(@st = t2.user_id, @sl := @sl +1, @sl := 1) AS sequence_number
,@st := t2.user_id
FROM(
SELECT t1.*

,cs.user_id
 from (

SELECT
    es.examination_schedule_id
    ,es.term_id
    ,esd.mst_courses_id,
     c.id
     ,es.client_id
   
  
FROM
    `adm_tran_examination_schedule` as es
    JOIN adm_tran_examination_schedule_details as esd on es.examination_schedule_id = esd.examination_schedule_id
    JOIN courses as c ON c.mst_courses_id = esd.mst_courses_id
    JOIN adm_tran_course_student as cs on cs.course_id = c.id
   
WHERE
    es.examination_schedule_id =var_schedule_id
     GROUP by esd.mst_courses_id) as t1
    JOIN courses as c ON c.mst_courses_id = t1.mst_courses_id
    JOIN adm_tran_course_student as cs on cs.course_id=t1.id
   
  
  
    order BY cs.user_id ASC) as t2
    JOIN(
                SELECT
                        @sl := 0,
                        @st := 0
                ) AS v)as t3
                  JOIN users as u ON u.id = t3.user_id
                  JOIN adm_student as s on s.user_id = u.id
                  LEFT JOIN adm_tran_exam_schedule_student as ess on ess.examination_schedule_id = t3.examination_schedule_id and s.system_generte_id = ess.registration_no 
                  and (ess.sub_1=t3.mst_courses_id OR ess.sub_2=t3.mst_courses_id OR ess.sub_3=t3.mst_courses_id OR ess.sub_4=t3.mst_courses_id)
                  WHERE ess.examination_schedule_id is null
                GROUP by t3.user_id;



END;;

DROP PROCEDURE IF EXISTS `sp_DefaultDataSetClient`;;
CREATE PROCEDURE `sp_DefaultDataSetClient`(IN `var_client_id` int)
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




INSERT INTO `adm_mst_section`(

    `client_id`,
    `name`,
    `description`,
    `created_at`,
    `created_by`,
    `is_default`,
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
    'y',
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





  

INSERT INTO `adm_mst_result_formate_header`(
    `name`,
    `client_id`,
    `is_active`,
    `description`,
    `created_by`,
    `created_at`
)
SELECT

    t1.`name`,
    t1.client_id,
    t1.`is_active`,
    t1.`description`,
    t1.created_by,
    t1.`created_at`
FROM
(

SELECT
    
        `name`,
        var_client_id as client_id,
        `is_active`,
        `description`,
        var_client_id as created_by,
        `created_at`
        from adm_mst_result_formate_header
WHERE
    `client_id` = 1
) as t1 
left JOIN adm_mst_result_formate_header as rfh on rfh.client_id = t1.client_id
where rfh.client_id is null;


INSERT INTO `adm_mst_result_formate_marks_divition`(
    `result_formate_header_id`,
    `course_id`,
    `marks_from`,
    `marks_to`,
    `name`,
    `credit`,
    `description`,
    `client_id`,
    `is_active`,
    `created_at`,
    `created_by`
  
)
select

    t1.`result_formate_header_id`,
    t1.`course_id`,
    t1.`marks_from`,
    t1.`marks_to`,
    t1.`name`,
    t1.`credit`,
    t1.`description`,
    t1.client_id,
    t1.`is_active`,
    t1.`created_at`,
    t1.`created_by`
FROM 
(   

SELECT
    rfh.`result_formate_header_id`,
    rfmd.`course_id`,
    rfmd.`marks_from`,
    rfmd.`marks_to`,
    rfmd.`name`,
    rfmd.`credit`,
    rfmd.`description`,
    var_client_id as client_id,
    rfmd.`is_active`,
    rfmd.`created_at`,
    rfmd.`created_by`
    
FROM
    adm_mst_result_formate_marks_divition as rfmd 
join adm_mst_result_formate_header as rfh on 1=1 and rfh.client_id =var_client_id
where rfmd.client_id = 1
) as t1 
left JOIN adm_mst_result_formate_marks_divition as rfmd on rfmd.client_id = t1.client_id
where rfmd.client_id is null;





INSERT INTO `adm_mst_degree_type`(
     `name`
    , `client_id`
    , `description`
    , `is_active`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    dt.`name`
    , var_client_id
    , dt.`description`
    , dt.`is_active`
    , dt.`created_by`
    , dt.`created_at`
    , dt.`updated_by`
    , dt.`updated_at`
    
    FROM `adm_mst_degree_type` as dt 
    LEFT JOIN (SELECT * FROM `adm_mst_degree_type` WHERE client_id = var_client_id) as t1
    ON t1.name = dt.name AND t1.client_id = var_client_id
    WHERE dt.client_id = 1 AND t1.degree_type_id IS NULL;




INSERT INTO `adm_mst_course_type`(
     `name`
    , `client_id`
    , `description`
    , `is_active`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    ct.`name`
    , var_client_id
    , ct.`description`
    , ct.`is_active`
    , ct.`created_by`
    , ct.`created_at`
    , ct.`updated_by`
    , ct.`updated_at`
    
    FROM `adm_mst_course_type` as ct 
    LEFT JOIN (SELECT * FROM `adm_mst_course_type` WHERE client_id = var_client_id) as t1
    ON t1.name = ct.name AND t1.client_id = var_client_id
    WHERE ct.client_id = 1 AND t1.course_type_id  IS NULL;


    
    INSERT INTO `adm_mst_award`(
     `name`
    , `client_id`
    , `is_active`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    awd.`name`
    , var_client_id
    , awd.`is_active`
    , awd.`created_by`
    , awd.`created_at`
    , awd.`updated_by`
    , awd.`updated_at`
    
    FROM `adm_mst_award` as awd 
    LEFT JOIN (SELECT * FROM `adm_mst_award` WHERE client_id = var_client_id) as t1
    ON t1.name = awd.name AND t1.client_id = var_client_id
    WHERE awd.client_id = 1 AND t1.award_id  IS NULL;

  

  INSERT INTO `adm_mst_semester_nature`(
     `name`
    , `client_id`
    , `is_active`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    sn.`name`
    , var_client_id
    , sn.`is_active`
    , sn.`created_by`
    , sn.`created_at`
    , sn.`updated_by`
    , sn.`updated_at`
    
    FROM `adm_mst_semester_nature` as sn 
    LEFT JOIN (SELECT * FROM `adm_mst_semester_nature` WHERE client_id = var_client_id) as t1
    ON t1.name = sn.name AND t1.client_id = var_client_id
    WHERE sn.client_id = 1 AND t1.semester_nature_id  IS NULL;

  
  INSERT INTO `adm_mst_semester_type`(
     `name`
    , `client_id`
    , `is_active`
    ,`semester_nature_id`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    st.`name`
    , var_client_id
    , st.`is_active`
    , st.`semester_nature_id`
    , st.`created_by`
    , st.`created_at`
    , st.`updated_by`
    , st.`updated_at`
    
    FROM `adm_mst_semester_type` as st 
    LEFT JOIN (SELECT * FROM `adm_mst_semester_type` WHERE client_id = var_client_id) as t1
    ON t1.name = st.name AND t1.client_id = var_client_id
    WHERE st.client_id = 1 AND t1.semester_type_id  IS NULL;



  INSERT INTO `adm_mst_routine_categories`(
     `name`
    , `client_id`
    , `is_active`
    ,`description`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    rc.`name`
    , var_client_id
    , rc.`is_active`
    , rc.`description`
    , rc.`created_by`
    , rc.`created_at`
    , rc.`updated_by`
    , rc.`updated_at`
    
    FROM `adm_mst_routine_categories` as rc 
    LEFT JOIN (SELECT * FROM `adm_mst_routine_categories` WHERE client_id = var_client_id) as t1
    ON t1.name = rc.name AND t1.client_id = var_client_id
    WHERE rc.client_id = 1 AND t1.category_id  IS NULL;


  INSERT INTO `adm_mst_camera`(
     `name`
    , `client_id`
    , `is_active`
    ,`description`
    , `created_by`
    , `created_at`
    , `updated_by`
    , `updated_at`
    ) 
    SELECT 
    c.`name`
    , var_client_id
    , c.`is_active`
    , c.`description`
    , c.`created_by`
    , c.`created_at`
    , c.`updated_by`
    , c.`updated_at`
    
    FROM `adm_mst_camera` as c 
    LEFT JOIN (SELECT * FROM `adm_mst_camera` WHERE client_id = var_client_id) as t1
    ON t1.name = c.name AND t1.client_id = var_client_id
    WHERE c.client_id = 1 AND t1.camera_id  IS NULL;


INSERT INTO `adm_mst_rfid`(
    `name`
, `client_id`
, `is_active`
,`description`
, `created_by`
, `created_at`
, `updated_by`
, `updated_at`
) 
SELECT 
rf.`name`
, var_client_id
, rf.`is_active`
, rf.`description`
, rf.`created_by`
, rf.`created_at`
, rf.`updated_by`
, rf.`updated_at`

FROM `adm_mst_rfid` as rf 
LEFT JOIN (SELECT * FROM `adm_mst_rfid` WHERE client_id = var_client_id) as t1
ON t1.name = rf.name AND t1.client_id = var_client_id
WHERE rf.client_id = 1 AND t1.rfid_id  IS NULL;


INSERT INTO `adm_tran_faq`(
`ordering`
,`question`
,`answer`
,`faq_categories_id`
,`platforms_website`
,`platforms_mobile`
,`users_support_staff`
,`users_support_teacher`
,`users_support_students`
, `client_id`
, `is_active`
, `created_by`
, `created_at`
, `updated_by`
, `updated_at`
) 
SELECT 
rf.`ordering`
, rf.`question`
, rf.`answer`
, rf.`faq_categories_id`
, rf.`platforms_website`
, rf.`platforms_mobile`
, rf.`users_support_staff`
, rf.`users_support_teacher`
, rf.`users_support_students`
, var_client_id
, rf.`is_active`
, rf.`created_by`
, rf.`created_at`
, rf.`updated_by`
, rf.`updated_at`

FROM `adm_tran_faq` as rf 
LEFT JOIN (SELECT * FROM `adm_tran_faq` WHERE client_id = var_client_id) as t1
ON t1.question = rf.question AND t1.client_id = var_client_id
WHERE rf.client_id = 1 AND t1.faq_id  IS NULL;

 

    




    

END;;

DROP PROCEDURE IF EXISTS `sp_getAllexamResultByStudentID`;;
CREATE PROCEDURE `sp_getAllexamResultByStudentID`(IN `var_student_id` INT, IN `var_course_id` INT)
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
    
    END;;

DROP PROCEDURE IF EXISTS `sp_process_grade_card_genarate`;;
CREATE PROCEDURE `sp_process_grade_card_genarate`(IN `var_course_id` int, IN `var_schedule_id` int, IN `var_schedule_details_id` int, IN `var_term_id` int, IN `var_course_user_id` int, IN `var_tran_gc_marking_scheme_id` int, IN `var_gc_marking_scheme_header_id` int)
BEGIN


/*send course id custom marks convert*/ 
INSERT INTO `adm_tran_ind_grade_book`(`tran_gc_marking_scheme_id`, `student_id`, `course_id`, `total_marks`, `get_score`, `data_origin`,`created_by`, `client_id`)
SELECT
    scms.`tran_gc_marking_scheme_id`,
    scms.`student_id`,
    scms.`course_id`,
    ms.weightage,
    scms.`get_score`,
    's' AS data_origin,
    scms.`client_id` AS created_by,
    scms.`client_id` AS client_id
FROM
    `adm_mst_ind_student_custom_marking_scheme_val` AS scms
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id
LEFT JOIN adm_tran_ind_grade_book as igk on igk.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id 
and igk.course_id = scms.course_id 
and scms.student_id = igk.student_id    
WHERE
    scms.`course_id` = var_course_id and igk.ind_grade_book_id is null;



/*send schedule or sechedule details id for custom marks convert*/

INSERT INTO `adm_tran_ind_grade_book`(
    `tran_gc_marking_scheme_id`,
    `student_id`,
    `course_id`,
    `total_marks`,
    `get_score`,
    `data_origin`,
    `created_by`,
    `client_id`
)
SELECT
    scms.`tran_gc_marking_scheme_id`,
    scms.`student_id`,
    scms.`course_id`,
    ms.weightage,
    scms.`get_score`,
    's' AS data_origin,
    scms.`client_id` AS created_by,
    scms.`client_id` AS client_id
FROM
    adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN courses AS c
ON
    c.mst_courses_id = esd.mst_courses_id AND es.term_id = c.term_id
JOIN `adm_mst_ind_student_custom_marking_scheme_val` AS scms
ON
    c.id = scms.course_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id
LEFT JOIN adm_tran_ind_grade_book AS igk
ON
    igk.tran_gc_marking_scheme_id = scms.tran_gc_marking_scheme_id AND igk.course_id = scms.course_id AND scms.student_id = igk.student_id

WHERE
    igk.ind_grade_book_id IS NULL
    AND (
        (var_schedule_id > 0 AND es.examination_schedule_id = var_schedule_id)
        OR
        (var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id)
      );



/*schedule or schedule details id convert  tab2*/

INSERT INTO `adm_tran_ind_grade_book`(
    `examination_id`,
    `course_id`,
    `student_id`,
    `total_marks`,
    `get_score`,
    `data_origin`,
    `client_id`,
    `created_by`
)
SELECT
    e.examination_id,
    c.id as course_id,
    u.id,
    ec.total_marks,
    t2.marks,
    's' AS data_origin,
    u.client_id AS client_id,
    u.client_id AS created_by
FROM
    `adm_tran_tab2` AS t2
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_details_id = t2.examination_schedule_details_id

JOIN  adm_tran_examination_schedule  as es on es.examination_schedule_id = esd.examination_schedule_id    

JOIN courses as  c on c.mst_courses_id = esd.mst_courses_id and c.term_id = es.term_id

JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id AND ec.examination_schedule_id = esd.examination_schedule_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN users AS u
ON
    u.identification_number = t2.registration_no
LEFT JOIN adm_tran_ind_grade_book AS igb
ON
    igb.examination_id = e.examination_id AND igb.student_id = u.id
WHERE
    igb.ind_grade_book_id IS NULL
    AND (
        (var_schedule_id > 0 AND esd.examination_schedule_id = var_schedule_id)
        OR
        (var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id)
      );


update
    `adm_tran_examination_schedule` as es
    JOIN adm_tran_examination_schedule_details as esd on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_mst_examination_configuration as ec on ec.examination_schedule_id = es.examination_schedule_id and ec.examination_schedule_details_id = esd.examination_schedule_details_id
    JOIN courses as c on c.mst_courses_id =  esd.mst_courses_id and c.term_id = es.term_id
    JOIN adm_tran_examination as e on e.exam_configuration_id = ec.examination_configuration_id
    JOIN  adm_tran_assign_exam_student as aes on aes.examination_id = e.examination_id
    JOIN adm_tran_foil_registration_question_papper as frqp on frqp.foil_registration_question_papper_id = aes.foil_registration_question_papper_id
    JOIN users as u on u.identification_number =frqp.registration_no
    
    set ec.is_graded_exam=es.is_graded_exam , ec.integrated_course_id =c.id,e.is_examination_paper_generate ='on',aes.student_id=u.id
  
where 
(var_schedule_id > 0 AND esd.examination_schedule_id = var_schedule_id)
        OR
        (var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id)

    ; 


/* list course list */


drop table if exists process_course_list;
CREATE TEMPORARY TABLE process_course_list

SELECT
    es.`examination_schedule_id`,
    esd.examination_schedule_details_id,
    c.id
FROM
    `adm_tran_examination_schedule` AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    es.examination_schedule_id = esd.examination_schedule_id
JOIN courses AS c
ON
    c.mst_courses_id = esd.mst_courses_id AND c.term_id = es.term_id
WHERE
    (
        var_schedule_id > 0 AND es.examination_schedule_id = var_schedule_id
    ) OR(
        var_schedule_details_id > 0 AND esd.examination_schedule_details_id = var_schedule_details_id
    ) OR(var_course_id > 0 AND c.id = var_course_id);       





    /*result process*/

    WHILE EXISTS (SELECT 1 FROM process_course_list) DO

        SELECT 
            id
        INTO 
            var_course_id
        FROM process_course_list
        LIMIT 1;

        
        DELETE FROM process_course_list WHERE id = var_course_id;

          
        /*pocess one by one course result*/


        SET @var_gc_marking_scheme_header_id = (
            SELECT gc_marking_scheme_header_id
            FROM adm_gc_marking_scheme_course
            WHERE course_id = var_course_id
            LIMIT 1
        );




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
            msc.course_id = var_course_id;    

         
            





        drop table if exists temp_exam_list;
        CREATE TEMPORARY TABLE temp_exam_list

        SELECT
            c.id,
            cc.media_title as exam_name,
            ec.total_marks,
            e.exam_type,
            e.examination_id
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
            e.examination_id = cc.media_content AND (e.result_process_status = 'c' or e.exam_type='q')
        JOIN adm_mst_examination_configuration AS ec
        ON
            ec.examination_configuration_id = e.exam_configuration_id AND ec.is_graded_exam ='y'
        WHERE
            c.id = var_course_id




        union

        SELECT
            ec.integrated_course_id as id,
            e.name as exam_name, 
            ec.total_marks,
            e.exam_type,
            e.examination_id
        FROM
            `adm_tran_examination` as e
            JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id =e.exam_configuration_id
         WHERE 
            ec.is_graded_exam = 'y'  and ec.examination_schedule_id is null and ec.examination_schedule_details_id is null
            and ec.integrated_course_id = var_course_id



        union

        SELECT
            c.id AS id,
            en.name as exam_name,
            ec.total_marks,
            e.exam_type,
            e.examination_id
        FROM
            `adm_tran_examination` AS e
        JOIN adm_mst_examination_configuration AS ec
        ON
            ec.examination_configuration_id = e.exam_configuration_id
        JOIN adm_tran_examination_schedule_details AS esd
        ON
            esd.examination_schedule_details_id = ec.examination_schedule_details_id

        JOIN adm_tran_examination_schedule as es ON es.examination_schedule_id = esd.examination_schedule_id    

        JOIN courses as c on c.mst_courses_id = esd.mst_courses_id AND es.term_id = c.term_id

        JOIN adm_mst_examination_name AS en
        ON
            en.examination_name_id = ec.examination_name_id
        WHERE
            ec.is_graded_exam = 'y' 
            AND c.id = var_course_id;


          




        drop table if exists temp_header_info;
        CREATE TEMPORARY TABLE temp_header_info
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
        ORDER BY FIELD(temp_mc_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre');





        drop table if exists temp_basic_cal_data;
        CREATE TEMPORARY TABLE temp_basic_cal_data
        select cs.user_id,if(temp_header_info.nevigate_type = 'c',temp_header_info.weightage,temp_header_info.total_marks) as igd_total_marks,

        case temp_header_info.nevigate_type 
        when 'gre' then acsg.name
        when 'tot' then acsg.actual_get_score
        when 'stu' THEN CONCAT(u.full_name,' | ',u.identification_number)
        else
        igd.get_score

        end as igd_get_score,
        temp_header_info.* from temp_header_info

        JOIN courses as c ON c.id = temp_header_info.course_id


        JOIN adm_tran_course_student as cs on cs.course_id=var_course_id and 1=1
        JOIN users as u on u.id = cs.user_id
        left JOIN adm_tran_ind_grade_book as igd on CASE temp_header_info.nevigate_type
        when 'c'  then temp_header_info.tran_gc_marking_scheme_id = igd.tran_gc_marking_scheme_id
        else igd.examination_id = temp_header_info.examination_id
        end
        and igd.course_id = temp_header_info.course_id and igd.student_id = cs.user_id 

        left JOIN adm_tran_active_course_student_grade as acsg on 
        acsg.gc_marking_scheme_header_id = temp_header_info.gc_marking_scheme_header_id


        -- and acsg.course_id=temp_header_info.course_id
        and acsg.mst_course_id = c.mst_courses_id AND acsg.is_active = 'y'



        and acsg.student_id=cs.user_id and (temp_header_info.nevigate_type = 'gre' or temp_header_info.nevigate_type = 'tot') 

        ORDER BY cs.user_id,FIELD(temp_header_info.nevigate_type, 'stu','q', 'a', 'e', 'c','tot','gre')
        ;








        delete acsg.* from

        courses as c

        join(    
        select t1.*,fmd.name,fmd.client_id from( 
        select gc_marking_scheme_header_id,course_id,user_id,
        sum(coalesce(mc_actual_get_score,0)) as actual_get_score
        from(
        select user_id,sum(igd_total_marks) as total_marks,
        sum(igd_get_score) as get_score,tran_gc_marking_scheme_id,gc_marking_scheme_header_id,course_id,
        weightage, sum(igd_get_score)/sum(igd_total_marks)*weightage as mc_actual_get_score
        from temp_basic_cal_data 
        GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
        ) as t1 
        JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
        and t1.actual_get_score between fmd.marks_from and fmd.marks_to
        ) as t2 on t2.course_id = c.id


        JOIN adm_tran_active_course_student_grade as acsg


        on c.mst_courses_id = acsg.mst_course_id 
        and t2.user_id = acsg.student_id 
        and acsg.is_active = 'y' and c.id = var_course_id;

        -- select * from temp_basic_cal_data;


        INSERT INTO `adm_tran_active_course_student_grade`(
            `gc_marking_scheme_header_id`,
            `mst_course_id`,
            `student_id`,
            `actual_get_score`,
            `name`,
            `client_id`,
            `created_by`
        )
        select t1.gc_marking_scheme_header_id
        ,t1.mst_courses_id
        ,t1.user_id
        ,t1.actual_get_score
        ,fmd.name,fmd.client_id,fmd.client_id as created_by  from( 
        select gc_marking_scheme_header_id
        ,mst_courses_id
        ,course_id
        ,user_id
        ,sum(coalesce(mc_actual_get_score,0)) as actual_get_score
        from(
        select temp_basic_cal_data.user_id
        ,sum(temp_basic_cal_data.igd_total_marks) as total_marks
        ,sum(temp_basic_cal_data.igd_get_score) as get_score
        ,temp_basic_cal_data.tran_gc_marking_scheme_id
        ,temp_basic_cal_data.gc_marking_scheme_header_id
        ,c.mst_courses_id
        ,temp_basic_cal_data.course_id
        ,temp_basic_cal_data.weightage
        , sum(temp_basic_cal_data.igd_get_score)/sum(temp_basic_cal_data.igd_total_marks)*temp_basic_cal_data.weightage as mc_actual_get_score
        from temp_basic_cal_data 
        JOIN courses as c on c.id = temp_basic_cal_data.course_id
        GROUP by tran_gc_marking_scheme_id,user_id) as t1 GROUP by user_id 
        ) as t1 
        JOIN adm_mst_result_formate_marks_divition as fmd on fmd.course_id=t1.course_id
        and t1.actual_get_score between fmd.marks_from and fmd.marks_to;



    END WHILE;


END;;

DROP PROCEDURE IF EXISTS `sp_venu_selection`;;
CREATE PROCEDURE `sp_venu_selection`(IN `var_transaction_id` int)
BEGIN
select @var_is_auto_add_other_unallocated_paper:=is_auto_add_other_unallocated_paper,@var_oparation_value := oparation_value from adm_tran_venu_selection_temp WHERE transaction_id = var_transaction_id LIMIT 1;



CASE(@var_is_auto_add_other_unallocated_paper)

WHEN 'y' THEN
CASE(@var_oparation_value)

WHEN 'a' THEN

INSERT INTO `adm_mst_venue_selection`(`examination_schedule_id`, `examination_schedule_details_id`, `venue_id`, `registration_no`, `client_id`,`created_by`)

SELECT
t4.`examination_schedule_id`
,t4.`examination_schedule_details_id`
,t4.`venue_id`
,t4.`registration_no`
,t4.`client_id`
,t4.`created_by`
from
(
SELECT t2.* 
,t3.exam_schedule_venue_id
,t3.venue_id    

FROM
(
SELECT t1.*
,esac_1.examination_schedule_applicnt_course_id
,esac_1.mst_courses_id
,esd.examination_schedule_details_id 

FROM
(
SELECT
        esa.examination_schedule_application_id
        ,esa.examination_schedule_id
        ,esa.registration_no
        ,esa.client_id
        ,esa.client_id as created_by
FROM
    `adm_tran_venu_selection_temp` as vst
    JOIN adm_tran_examination_schedule_applicnt_course as esac on esac.examination_schedule_applicnt_course_id = vst.examination_schedule_applicnt_course_id
    JOIN adm_tran_examination_schedule_application as esa on esa.examination_schedule_application_id = esac.examination_schedule_application_id 
WHERE
    vst.`transaction_id` = var_transaction_id) as t1
    JOIN  adm_tran_examination_schedule_applicnt_course as esac_1 on t1.examination_schedule_application_id = esac_1.examination_schedule_application_id
    JOIN adm_tran_examination_schedule_details as esd on esd.mst_courses_id = esac_1.mst_courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
    
    ORDER by t1.examination_schedule_application_id ) as t2 
    JOIN
    (
        SELECT
    esv_.exam_schedule_venue_id
    ,esv_.examination_schedule_details_id
    ,esv_.venue_id
   
    
FROM
    `adm_tran_venu_selection_temp` as vst
    JOIN adm_tran_exam_schedule_venue as esv on esv.exam_schedule_venue_id = vst.exam_schedule_venue_id
    JOIN adm_tran_exam_schedule_venue as esv_ on esv.venue_id = esv_.venue_id 
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id =esv_.examination_schedule_details_id 
    
WHERE
    vst.`transaction_id` = var_transaction_id GROUP by esv_.exam_schedule_venue_id) as t3 on t3.examination_schedule_details_id =t2.examination_schedule_details_id) as t4
    LEFT JOIN adm_mst_venue_selection as vs on vs.registration_no = t4.registration_no and vs.examination_schedule_details_id = t4.examination_schedule_details_id
    where vs.venue_selection_id is null;


    
else  


        DELETE
        vs.*
        from
        (
        SELECT t2.* 
        ,t3.exam_schedule_venue_id
        ,t3.venue_id    

        FROM
        (
        SELECT t1.*
        ,esac_1.examination_schedule_applicnt_course_id
        ,esac_1.mst_courses_id
        ,esd.examination_schedule_details_id 

        FROM
        (
        SELECT
                esa.examination_schedule_application_id
                ,esa.examination_schedule_id
                ,esa.registration_no
                ,esa.client_id
                ,esa.client_id as created_by
        FROM
            `adm_tran_venu_selection_temp` as vst
            JOIN adm_tran_examination_schedule_applicnt_course as esac on esac.examination_schedule_applicnt_course_id = vst.examination_schedule_applicnt_course_id
            JOIN adm_tran_examination_schedule_application as esa on esa.examination_schedule_application_id = esac.examination_schedule_application_id 
        WHERE
            vst.`transaction_id` = var_transaction_id) as t1
            JOIN  adm_tran_examination_schedule_applicnt_course as esac_1 on t1.examination_schedule_application_id = esac_1.examination_schedule_application_id
            JOIN adm_tran_examination_schedule_details as esd on esd.mst_courses_id = esac_1.mst_courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
            
            ORDER by t1.examination_schedule_application_id ) as t2 
            JOIN
            (
                SELECT
            esv_.exam_schedule_venue_id
            ,esv_.examination_schedule_details_id
            ,esv_.venue_id
           
            
        FROM
            `adm_tran_venu_selection_temp` as vst
            JOIN adm_tran_exam_schedule_venue as esv on esv.exam_schedule_venue_id = vst.exam_schedule_venue_id
            JOIN adm_tran_exam_schedule_venue as esv_ on esv.venue_id = esv_.venue_id 
            JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id =esv_.examination_schedule_details_id 
            
        WHERE
            vst.`transaction_id` = var_transaction_id GROUP by esv_.exam_schedule_venue_id) as t3 on t3.examination_schedule_details_id =t2.examination_schedule_details_id) as t4
            JOIN adm_mst_venue_selection as vs on vs.registration_no = t4.registration_no and vs.examination_schedule_details_id = t4.examination_schedule_details_id
            ;
end CASE;
ELSE
CASE(@var_oparation_value)
WHEN 'a' THEN



INSERT INTO `adm_mst_venue_selection`(`examination_schedule_id`, `examination_schedule_details_id`, `venue_id`, `registration_no`, `client_id`,`created_by`)

SELECT
t4.`examination_schedule_id`
,t4.`examination_schedule_details_id`
,t4.`venue_id`
,t4.`registration_no`
,t4.`client_id`
,t4.`created_by`
from
(
SELECT t2.* 
,t3.exam_schedule_venue_id
,t3.venue_id    

FROM
(

    
    SELECT t1.*

,esd.examination_schedule_details_id 

FROM
(
SELECT
        esa.examination_schedule_application_id
        ,esac.examination_schedule_applicnt_course_id
        ,esac.mst_courses_id
        ,esa.examination_schedule_id
        ,esa.registration_no
        ,esa.client_id
        ,esa.client_id as created_by
FROM
    `adm_tran_venu_selection_temp` as vst
    JOIN adm_tran_examination_schedule_applicnt_course as esac on esac.examination_schedule_applicnt_course_id = vst.examination_schedule_applicnt_course_id
    JOIN adm_tran_examination_schedule_application as esa on esa.examination_schedule_application_id = esac.examination_schedule_application_id 
WHERE
    vst.`transaction_id` = var_transaction_id) as t1
    
    JOIN adm_tran_examination_schedule_details as esd on esd.mst_courses_id = t1.mst_courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
    
    ORDER by t1.examination_schedule_application_id
    
    

) as t2 
    JOIN
    (
        SELECT
    esv_.exam_schedule_venue_id
    ,esv_.examination_schedule_details_id
    ,esv_.venue_id
   
    
FROM
    `adm_tran_venu_selection_temp` as vst
    JOIN adm_tran_exam_schedule_venue as esv on esv.exam_schedule_venue_id = vst.exam_schedule_venue_id
    JOIN adm_tran_exam_schedule_venue as esv_ on esv.venue_id = esv_.venue_id 
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id =esv_.examination_schedule_details_id 
    
WHERE
    vst.`transaction_id` = var_transaction_id
        
        
    GROUP by esv_.exam_schedule_venue_id) as t3 on t3.examination_schedule_details_id =t2.examination_schedule_details_id) as t4
    LEFT JOIN adm_mst_venue_selection as vs on vs.registration_no = t4.registration_no and vs.examination_schedule_details_id = t4.examination_schedule_details_id
    where vs.venue_selection_id is null;
    
ELSE




DELETE 
vs.*

from
(
SELECT t2.* 
,t3.exam_schedule_venue_id
,t3.venue_id    

FROM
(

    
    SELECT t1.*

,esd.examination_schedule_details_id 

FROM
(
SELECT
        esa.examination_schedule_application_id
        ,esac.examination_schedule_applicnt_course_id
        ,esac.mst_courses_id
        ,esa.examination_schedule_id
        ,esa.registration_no
        ,esa.client_id
        ,esa.client_id as created_by
FROM
    `adm_tran_venu_selection_temp` as vst
    JOIN adm_tran_examination_schedule_applicnt_course as esac on esac.examination_schedule_applicnt_course_id = vst.examination_schedule_applicnt_course_id
    JOIN adm_tran_examination_schedule_application as esa on esa.examination_schedule_application_id = esac.examination_schedule_application_id 
WHERE
    vst.`transaction_id` = var_transaction_id) as t1
    
    JOIN adm_tran_examination_schedule_details as esd on esd.mst_courses_id = t1.mst_courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
    
    ORDER by t1.examination_schedule_application_id
    
    

) as t2 
    JOIN
    (
        SELECT
    esv_.exam_schedule_venue_id
    ,esv_.examination_schedule_details_id
    ,esv_.venue_id
   
    
FROM
    `adm_tran_venu_selection_temp` as vst
    JOIN adm_tran_exam_schedule_venue as esv on esv.exam_schedule_venue_id = vst.exam_schedule_venue_id
    JOIN adm_tran_exam_schedule_venue as esv_ on esv.venue_id = esv_.venue_id 
    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_details_id =esv_.examination_schedule_details_id 
    
WHERE
    vst.`transaction_id` = var_transaction_id
        
        
    GROUP by esv_.exam_schedule_venue_id) as t3 on t3.examination_schedule_details_id =t2.examination_schedule_details_id) as t4
    JOIN adm_mst_venue_selection as vs on vs.registration_no = t4.registration_no and vs.examination_schedule_details_id = t4.examination_schedule_details_id;




end CASE;
end CASE;

    
    
    
END;;

DROP PROCEDURE IF EXISTS `termCreateActiveCourse`;;
CREATE PROCEDURE `termCreateActiveCourse`(IN `var_term_id` int, IN `var_rean_number` int)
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






END;;

DROP PROCEDURE IF EXISTS `testGuardAutoStudentExamAssign`;;
CREATE PROCEDURE `testGuardAutoStudentExamAssign`(IN `exam_configuration_id` INT)
BEGIN
 
END;;

DROP PROCEDURE IF EXISTS `test_student_course_performance`;;
CREATE PROCEDURE `test_student_course_performance`(IN `parent_id` int, IN `student_id` int)
BEGIN

DROP TEMPORARY TABLE IF EXISTS temp_child_relation;
CREATE TEMPORARY TABLE temp_child_relation

WITH RECURSIVE ParentHierarchy AS (
    SELECT course_structure_id, parent_course_structure_id,course_id
    FROM adm_tran_course_structure
    WHERE course_structure_id = parent_id 
    UNION ALL
    SELECT t.course_structure_id, t.parent_course_structure_id,t.course_id
    FROM adm_tran_course_structure t
    INNER JOIN ParentHierarchy ph ON t.parent_course_structure_id = ph.course_structure_id
)
SELECT * FROM ParentHierarchy;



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
JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = cr.course_structure_id and scs.is_active='y' 
JOIN adm_tran_course_content as cc on cc.course_content_id = scs.course_content_id
left JOIN adm_tran_course_student_performance as sp on sp.course_structure_content_session_id = scs.course_structure_content_session_id
and c.id= sp.course_id and sp.student_id = student_id 


;



END;;

DROP PROCEDURE IF EXISTS `test_student_course_performance_course_id`;;
CREATE PROCEDURE `test_student_course_performance_course_id`(IN `var_course_id` int, IN `var_student_id` int)
BEGIN


select section_id into @section_id from adm_tran_course_student where course_id = var_course_id and user_id = var_student_id limit 1; 
select cr.*,
scs.course_structure_content_session_id,
sp.course_student_performance_id,
sp.student_id,
COUNT(scs.course_structure_content_session_id) AS total_conten,
COUNT(scs.course_structure_content_session_id) * 100 AS total_percentage,
COUNT(sp.course_student_performance_id) AS contain_read_count,
SUM(sp.performance_percentage) AS total_red_performance,
SUM(sp.performance_percentage) / COUNT(scs.course_structure_content_session_id) AS total_red_performance_percentage


from adm_tran_course_structure as cr 
JOIN courses as c on c.id = cr.course_id
JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = cr.course_structure_id and scs.is_active='y' 
JOIN adm_tran_course_content as cc on cc.course_content_id = scs.course_content_id
left JOIN adm_tran_course_student_performance as sp on sp.course_structure_content_session_id = scs.course_structure_content_session_id
and c.id= sp.course_id and sp.student_id = var_student_id
where cr.course_id = var_course_id  and cc.media_type_id not in(6,7,8)
and if(c.contain_seperation = 'n',cr.section_id=@section_id,1=1)

;



END;;

DROP PROCEDURE IF EXISTS `userSetForNotification`;;
CREATE PROCEDURE `userSetForNotification`(IN `var_notification_header_id` INT)
BEGIN

SELECT
    @var_user_type := nh.user_type
FROM
    `adm_trn_notification_headers` AS nh
WHERE
    nh.`notification_header_id` = var_notification_header_id;

CASE(@var_user_type)



WHEN  'a' THEN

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




END;;

DELIMITER ;

DROP TABLE IF EXISTS `activity_log`;
CREATE TABLE `activity_log` (
  `id` int NOT NULL AUTO_INCREMENT,
  `action_taken` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `referral_id` int DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16022 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `adm_client_settings_value`;
CREATE TABLE `adm_client_settings_value` (
  `settings_value_id` int NOT NULL AUTO_INCREMENT,
  `course_default_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_profile_default_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `single_user_onboarding_mail` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `bulk_user_onboarding_mail` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `course_activation_mail` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `notification_mail` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `user_img_sync_with_ai` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `user_attendance_with_ai` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ai_image_proctoring` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ckeditor_image_upload_as_base64` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `enable_s3_configuration` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `activity_log_enable` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `sync_central_domain_enable` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `max_sync_users_onetime` int NOT NULL DEFAULT '50',
  `examination_max_time` int NOT NULL DEFAULT '50',
  `activity_log_enable_with_third_party_api_enable` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `lesson_plan_assesment_quiz_assign_student_manually` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `enable_gps_for_attendance` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_slot_specific_schedule` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `s3_sub_bucket` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_program_tagging` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `has_course_mentor` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `enable_survey_feedback` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `back_log_routine_enabled` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `minimise_exam_implementation` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_marking_scheme_publish_by_teacher` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `program_dependency_id` enum('d','c','a') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'd' COMMENT '''d''->department,''c''->center;''a''->account',
  `exam_screen_name` enum('soe','soa','zoom_livestream_exam') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'soe',
  `section_create_method` enum('by_program_name','by_account_name','custom','by_program_with_section') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'by_program_name',
  `student_assign_course_section` enum('program_name_section','student_onboarding_section','manual') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'student_onboarding_section',
  `password_format` enum('dob','id') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT '''dob''->by date of birth, ''id''->by identification no',
  `is_section_order` enum('section_without_order','section_with_order') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'section_without_order',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`settings_value_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_file_format`;
CREATE TABLE `adm_file_format` (
  `file_format_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`file_format_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_forum_pin_details`;
CREATE TABLE `adm_forum_pin_details` (
  `forum_pin_details_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_comment_id` int DEFAULT NULL,
  `forum_post_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`forum_pin_details_id`) USING BTREE,
  KEY `client_id` (`client_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_forum_post`;
CREATE TABLE `adm_forum_post` (
  `forum_post_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `slug` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `total_like` int NOT NULL,
  `total_dislike` int NOT NULL,
  `total_command` int NOT NULL,
  `created_by` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`forum_post_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_forum_post_comment`;
CREATE TABLE `adm_forum_post_comment` (
  `forum_post_comment_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_id` int NOT NULL,
  `comment` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `parent_forum_post_comment` int NOT NULL,
  `number_like` int NOT NULL,
  `number_dis_like` int NOT NULL,
  `created_by` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `audio_blob` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`forum_post_comment_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=49 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_forum_post_comment_like_details`;
CREATE TABLE `adm_forum_post_comment_like_details` (
  `forum_post_comment_like_details_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_comment_id` int DEFAULT NULL,
  `forum_post_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `is_like` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_dislike` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`forum_post_comment_like_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=70 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_forum_post_follow_details`;
CREATE TABLE `adm_forum_post_follow_details` (
  `forum_post_follow_details_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_comment_id` int DEFAULT NULL,
  `forum_post_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `is_follow` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_unfollow` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`forum_post_follow_details_id`) USING BTREE,
  KEY `client_id` (`client_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_gc_marking_scheme_course`;
CREATE TABLE `adm_gc_marking_scheme_course` (
  `gc_marking_scheme_course_id` int NOT NULL AUTO_INCREMENT,
  `gc_marking_scheme_header_id` int NOT NULL,
  `course_id` int NOT NULL COMMENT 'this is active course id',
  `grading_process` enum('i','m','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT 'i=initial,m=manual,s=autumatic',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`gc_marking_scheme_course_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=79 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_gc_marking_scheme_mst_course`;
CREATE TABLE `adm_gc_marking_scheme_mst_course` (
  `gc_marking_scheme_mst_course_id` int NOT NULL AUTO_INCREMENT,
  `gc_marking_scheme_header_id` int NOT NULL,
  `mst_course_id` int NOT NULL COMMENT 'this is active course id',
  `grading_process` enum('i','m','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT 'i=initial,m=manual,s=autumatic',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`gc_marking_scheme_mst_course_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_incr`;
CREATE TABLE `adm_incr` (
  `id` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_mst_academic_type`;
CREATE TABLE `adm_mst_academic_type` (
  `academic_type_id` int NOT NULL AUTO_INCREMENT,
  `type_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`academic_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_availability`;
CREATE TABLE `adm_mst_availability` (
  `availability_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`availability_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_award`;
CREATE TABLE `adm_mst_award` (
  `award_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`award_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_blooms_taxonomy_level`;
CREATE TABLE `adm_mst_blooms_taxonomy_level` (
  `blooms_taxonomy_level_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`blooms_taxonomy_level_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_bulk_import_validation_rule`;
CREATE TABLE `adm_mst_bulk_import_validation_rule` (
  `rule_id` int NOT NULL AUTO_INCREMENT,
  `rule_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `validation_query` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `err_msg` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`rule_id`),
  KEY `rule_id` (`rule_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_camera`;
CREATE TABLE `adm_mst_camera` (
  `camera_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`camera_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_certificate_details`;
CREATE TABLE `adm_mst_certificate_details` (
  `certificate_details_id` int NOT NULL AUTO_INCREMENT,
  `certificate_header_id` int NOT NULL,
  `certificate_parameter_id` int DEFAULT NULL,
  `sty_1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `sty_2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `sty_3` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`certificate_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_certificate_header`;
CREATE TABLE `adm_mst_certificate_header` (
  `certificate_header_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `type` enum('p','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'c' COMMENT 'p->program;c->course',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`certificate_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_certificate_parameter`;
CREATE TABLE `adm_mst_certificate_parameter` (
  `certificate_parameter_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('p','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `default_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_default` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `spacial_case_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`certificate_parameter_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_client`;
CREATE TABLE `adm_mst_client` (
  `client_id` int NOT NULL AUTO_INCREMENT,
  `erp_id` varchar(150) DEFAULT NULL,
  `parent_client_id` int DEFAULT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(255) NOT NULL,
  `domain` text,
  `parent_domain` text,
  `ums_domain` text,
  `web_secret_key` text,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `width_demo_data` enum('y','n') NOT NULL DEFAULT 'y',
  `release_status` enum('y','n') NOT NULL DEFAULT 'y',
  `active_from` datetime DEFAULT NULL,
  `active_to` datetime DEFAULT NULL,
  `completed_step` int NOT NULL,
  `details` text,
  `logomark` text,
  `logo_2` text,
  `full_logo` text,
  `fav_icon` text,
  `is_schedule_exam_internal` enum('y','n') NOT NULL DEFAULT 'y',
  `schedule_exam_in_singale_venue` enum('y','n') NOT NULL DEFAULT 'y',
  `copyright` varchar(255) DEFAULT NULL,
  `support_email` varchar(255) DEFAULT NULL,
  `support_phone` varchar(20) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fav_icon_dimension` varchar(255) DEFAULT NULL,
  `full_logo_dimension` varchar(255) DEFAULT NULL,
  `logo_2_dimension` varchar(255) DEFAULT NULL,
  `logomark_dimension` varchar(255) DEFAULT NULL,
  `mobile_logo` varchar(255) DEFAULT NULL,
  `mobile_logo_dimension` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=88 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_mst_co`;
CREATE TABLE `adm_mst_co` (
  `co_id` int NOT NULL AUTO_INCREMENT,
  `mst_courses_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `co_order` int NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`co_id`),
  KEY `mst_courses_id` (`mst_courses_id`),
  KEY `co_order` (`co_order`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=93 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_co_blooms_taxonomy`;
CREATE TABLE `adm_mst_co_blooms_taxonomy` (
  `co_blooms_taxonomy_id` int NOT NULL AUTO_INCREMENT,
  `co_id` int NOT NULL,
  `blooms_taxonomy_level_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`co_blooms_taxonomy_id`),
  UNIQUE KEY `client_id` (`client_id`,`co_id`,`blooms_taxonomy_level_id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `adm_mst_co_po`;
CREATE TABLE `adm_mst_co_po` (
  `co_po_id` int NOT NULL AUTO_INCREMENT,
  `co_id` int NOT NULL,
  `po_program_id` int NOT NULL,
  `points` float(10,2) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`co_po_id`),
  KEY `co_id` (`co_id`),
  KEY `po_program_id` (`po_program_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=84 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_co_po_delete_modify`;
CREATE TABLE `adm_mst_co_po_delete_modify` (
  `co_po_delete_modify_id` int NOT NULL AUTO_INCREMENT,
  `co_po_id` int NOT NULL,
  `co_id` int NOT NULL,
  `po_program_id` int NOT NULL,
  `course_id` int NOT NULL,
  `points` float(10,2) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`co_po_delete_modify_id`),
  KEY `co_id` (`co_id`),
  KEY `po_program_id` (`po_program_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_course_categories`;
CREATE TABLE `adm_mst_course_categories` (
  `course_category_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_category_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_course_type`;
CREATE TABLE `adm_mst_course_type` (
  `course_type_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_elective` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_type_id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_courses`;
CREATE TABLE `adm_mst_courses` (
  `mst_courses_id` int unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int NOT NULL,
  `department_id` int DEFAULT NULL,
  `course_template_header_id` int NOT NULL,
  `language_id` int NOT NULL DEFAULT '1',
  `course_code` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `course_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `short_detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `featured` enum('0','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `preview_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` enum('1','0') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `course_credits` float(10,2) DEFAULT NULL,
  `is_elective_course` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_student_assign_semester_split` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `course_type_id` int DEFAULT NULL,
  `award_id` int DEFAULT NULL,
  `result_formate_header_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `duration_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'm',
  `section_create_methode` enum('s','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT 's=>system generated;c=>custom',
  `internal_marks` int DEFAULT NULL,
  `l` float(10,2) DEFAULT NULL,
  `p` float(10,2) DEFAULT NULL,
  `t` float(10,2) DEFAULT NULL,
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'n',
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`mst_courses_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_template_header_id` (`course_template_header_id`),
  KEY `is_elective_course` (`is_elective_course`),
  KEY `course_type_id` (`course_type_id`),
  KEY `award_id` (`award_id`),
  KEY `is_deleted` (`is_deleted`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_custom_link`;
CREATE TABLE `adm_mst_custom_link` (
  `custom_link_id` int NOT NULL AUTO_INCREMENT,
  `display_text` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `custom_link` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_admin` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_teacher` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `set_color` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`custom_link_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_degree_type`;
CREATE TABLE `adm_mst_degree_type` (
  `degree_type_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`degree_type_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_department`;
CREATE TABLE `adm_mst_department` (
  `department_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `academic_group_id` int NOT NULL,
  `academic_struct_id` int NOT NULL,
  `degree_type_id` int DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`department_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `degree_type_id` (`degree_type_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_examination_configuration`;
CREATE TABLE `adm_mst_examination_configuration` (
  `examination_configuration_id` int NOT NULL AUTO_INCREMENT,
  `is_template` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `map_template_id` int DEFAULT NULL,
  `examination_name_id` int DEFAULT NULL,
  `examination_schedule_id` int DEFAULT NULL,
  `examination_schedule_details_id` int DEFAULT NULL,
  `course_survey_id` int DEFAULT NULL,
  `rapa_schedule_id` int DEFAULT NULL,
  `rapa_schedule_details_id` int DEFAULT NULL,
  `break_between_pls_gd` int DEFAULT NULL,
  `exam_method` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'on',
  `is_graded_exam` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_live_streaming_required` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_photo_verification_required` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `question_type` enum('at','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'at' COMMENT 'at=All Type, s=Subjective',
  `answer_sheet` enum('onf','ue','bo') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'onf' COMMENT 'onf=Only Upload File, ue=Use Editor, bo=Both',
  `integrated_course_id` int DEFAULT NULL COMMENT 'when grading exam create for a course in out side',
  `attachment_allow_for_subjective_exam` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `proctoring_type` enum('auo','cen') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'cen' COMMENT '''auo''->auto proctor,''cen''->center proctor',
  `no_student_per_invigilator` int DEFAULT NULL,
  `no_student_in_gd` int DEFAULT NULL,
  `exam_template_type` enum('ns','st','snt') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'ns->not section,st->section with time,snt->section with not time',
  `configuration_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `schedule_type` enum('nt','npt','pt') CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL DEFAULT 'npt' COMMENT 'nt=No Timer,npt=No Pause Timer,pt= Pause Timer',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `question_navigation` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `shuffle_question` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `shuffle_question_option` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `exam_review_by_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `total_marks` decimal(10,2) DEFAULT NULL,
  `pass_marks` decimal(10,2) DEFAULT NULL,
  `have_grace_time` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `grace_time` int DEFAULT NULL,
  `is_fixed_end_time` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `duration` int DEFAULT NULL,
  `is_end_time_alert` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `endtimealert_duration` int DEFAULT NULL,
  `all_question_one_file_upload` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `individual_question_file_upload` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_default` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_testgurad` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_pop_quiz` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `publish_date` datetime DEFAULT NULL,
  `end_date` timestamp NULL DEFAULT NULL,
  `submission_type` int DEFAULT NULL,
  `is_nat_exam_format` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `nat_number_of_q_p_set` int DEFAULT NULL,
  `number_of_set` int DEFAULT NULL,
  `number_of_suffle_set` int DEFAULT NULL,
  `number_of_selective_exam_paper` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_configuration_id`),
  KEY `is_template` (`is_template`),
  KEY `map_template_id` (`map_template_id`),
  KEY `examination_name_id` (`examination_name_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `exam_template_type` (`exam_template_type`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_examination_configuration_details`;
CREATE TABLE `adm_mst_examination_configuration_details` (
  `examination_configuration_details_id` int NOT NULL AUTO_INCREMENT,
  `examination_configuration_id` int NOT NULL,
  `group_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `pass_marks` int DEFAULT NULL,
  `question_marks` int DEFAULT NULL,
  `negative_marks` int DEFAULT NULL,
  `partial_marks` int DEFAULT NULL,
  `total_marks` int DEFAULT NULL,
  `max_attempt_question` int DEFAULT NULL,
  `total_number_question` int DEFAULT NULL,
  `duration_in_minutes` int DEFAULT NULL,
  `note` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `publish_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `no_of_attempt` int DEFAULT NULL,
  `submission_type` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_configuration_details_id`),
  KEY `examination_configuration_id` (`examination_configuration_id`),
  KEY `course_id` (`course_id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_examination_lesson_plan`;
CREATE TABLE `adm_mst_examination_lesson_plan` (
  `examination_lesson_plan_id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `examination_id` int NOT NULL,
  `pop_quiz_order_number` int DEFAULT NULL,
  `exam_type` enum('q','a') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'q' COMMENT 'q=quiz,a=assessment',
  `validity_type` enum('d','h','m') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'd=day,h=hour,m=minute',
  `validity` int DEFAULT NULL,
  `status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'y => create complete, n=> create incomplete',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`examination_lesson_plan_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_examination_name`;
CREATE TABLE `adm_mst_examination_name` (
  `examination_name_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_name_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=43 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_external_api_header`;
CREATE TABLE `adm_mst_external_api_header` (
  `external_api_header_id` int NOT NULL AUTO_INCREMENT,
  `external_api_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `external_api_code` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`external_api_header_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_faq_categories`;
CREATE TABLE `adm_mst_faq_categories` (
  `faq_categories_id` int NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'y',
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `adm_mst_gc_marking_scheme_header`;
CREATE TABLE `adm_mst_gc_marking_scheme_header` (
  `gc_marking_scheme_header_id` int NOT NULL AUTO_INCREMENT,
  `is_show_in_details` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`gc_marking_scheme_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_gender`;
CREATE TABLE `adm_mst_gender` (
  `gender_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`gender_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_holy_day_type`;
CREATE TABLE `adm_mst_holy_day_type` (
  `holy_type_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`holy_type_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=81 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_mst_ind_student_certification`;
CREATE TABLE `adm_mst_ind_student_certification` (
  `ind_student_certification_id` int NOT NULL AUTO_INCREMENT,
  `certificate_header_id` int NOT NULL,
  `program_student_id` int DEFAULT NULL,
  `course_student_id` int DEFAULT NULL,
  `is_publish` set('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `publish_date` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`ind_student_certification_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_ind_student_custom_marking_scheme_val`;
CREATE TABLE `adm_mst_ind_student_custom_marking_scheme_val` (
  `ind_student_custom_marking_scheme_val_id` int NOT NULL AUTO_INCREMENT,
  `tran_gc_marking_scheme_id` int NOT NULL,
  `student_id` int NOT NULL,
  `course_id` int NOT NULL COMMENT 'active course',
  `get_score` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`ind_student_custom_marking_scheme_val_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=265 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_lesson_plan_reason`;
CREATE TABLE `adm_mst_lesson_plan_reason` (
  `lesson_plan_reason_id` int NOT NULL AUTO_INCREMENT,
  `routine_lesson_plan_session_id` int NOT NULL,
  `reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_reason_id`),
  KEY `client_id` (`client_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=40 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_library`;
CREATE TABLE `adm_mst_library` (
  `library_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `type` enum('e','q','a') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'e' COMMENT 'e->exam;q->quizzes;a->assignment',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `paper_structure_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`library_id`),
  KEY `paper_structure_id` (`paper_structure_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_media_type`;
CREATE TABLE `adm_mst_media_type` (
  `media_type_id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `icon` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `ordering` tinyint(1) NOT NULL,
  `special_case` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  PRIMARY KEY (`media_type_id`),
  KEY `special_case` (`special_case`),
  KEY `ordering` (`ordering`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_module`;
CREATE TABLE `adm_mst_module` (
  `module_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`module_id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_omp`;
CREATE TABLE `adm_mst_omp` (
  `omp_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`omp_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_package`;
CREATE TABLE `adm_mst_package` (
  `package_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` tinytext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`package_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_mst_package_module`;
CREATE TABLE `adm_mst_package_module` (
  `package_module_id` int NOT NULL AUTO_INCREMENT,
  `package_id` int NOT NULL,
  `module_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`package_module_id`),
  KEY `package_id` (`package_id`),
  KEY `module_id` (`module_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_paper_structure`;
CREATE TABLE `adm_mst_paper_structure` (
  `paper_structure_id` int NOT NULL AUTO_INCREMENT,
  `have_group` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`paper_structure_id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_partial_mark_rules`;
CREATE TABLE `adm_mst_partial_mark_rules` (
  `partial_mark_rules_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`partial_mark_rules_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_partial_mark_rules_details`;
CREATE TABLE `adm_mst_partial_mark_rules_details` (
  `partial_mark_rules_details_id` int NOT NULL AUTO_INCREMENT,
  `partial_mark_rules_id` int NOT NULL,
  `num_correct_op` int NOT NULL,
  `indi_current_given_ans` int NOT NULL,
  `indi_incurrent_given_ans` int NOT NULL,
  `weightage` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`partial_mark_rules_details_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_po`;
CREATE TABLE `adm_mst_po` (
  `po_id` int NOT NULL AUTO_INCREMENT,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_pso` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `degree_type_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`po_id`),
  KEY `is_pso` (`is_pso`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_po_account`;
CREATE TABLE `adm_mst_po_account` (
  `po_account_id` int NOT NULL AUTO_INCREMENT,
  `po_id` int NOT NULL,
  `academic_struct_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`po_account_id`),
  KEY `po_id` (`po_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_po_program`;
CREATE TABLE `adm_mst_po_program` (
  `po_program_id` int NOT NULL AUTO_INCREMENT,
  `po_id` int NOT NULL,
  `po_order` int NOT NULL,
  `university_program_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_deleted` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`po_program_id`),
  KEY `po_id` (`po_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `is_active` (`is_active`),
  KEY `is_deleted` (`is_deleted`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=87 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_poll_content`;
CREATE TABLE `adm_mst_poll_content` (
  `poll_content_id` int NOT NULL AUTO_INCREMENT,
  `content_ref` enum('q') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'q' COMMENT 'q=>adm_tran_question',
  `content_ref_id` int NOT NULL,
  `ref_nature` enum('mcq','msq') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'mcq',
  `parent_id` int NOT NULL,
  `sequence_number` int NOT NULL,
  `poll_settings_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`poll_content_id`),
  KEY `content_ref_id` (`content_ref_id`),
  KEY `ref_nature` (`ref_nature`),
  KEY `parent_id` (`parent_id`),
  KEY `sequence_number` (`sequence_number`),
  KEY `poll_settings_id` (`poll_settings_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_poll_settings`;
CREATE TABLE `adm_mst_poll_settings` (
  `poll_settings_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `publish_on` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `peer_response` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`poll_settings_id`),
  KEY `peer_response` (`peer_response`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_poll_user_response`;
CREATE TABLE `adm_mst_poll_user_response` (
  `poll_user_response_id` int NOT NULL AUTO_INCREMENT,
  `poll_content_id` int NOT NULL,
  `user_id` int NOT NULL,
  `question_option_id` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`poll_user_response_id`),
  KEY `poll_content_id` (`poll_content_id`),
  KEY `user_id` (`user_id`),
  KEY `question_option_id` (`question_option_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_program`;
CREATE TABLE `adm_mst_program` (
  `program_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `semester_type_id` int NOT NULL,
  `client_id` int NOT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `degree_type_id` int DEFAULT NULL,
  `promote_from_id` int DEFAULT NULL,
  `specialization_id_1` int DEFAULT NULL,
  `specialization_id_2` int DEFAULT NULL,
  `specialization_id_3` int DEFAULT NULL,
  `specialization_id_4` int DEFAULT NULL,
  `specialization_id_5` int DEFAULT NULL,
  `specialization_id_6` int DEFAULT NULL,
  `specialization_id_7` int DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`program_id`),
  KEY `semester_type_id` (`semester_type_id`),
  KEY `client_id` (`client_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `degree_type_id` (`degree_type_id`),
  KEY `promote_from_id` (`promote_from_id`),
  KEY `specialization_id_1` (`specialization_id_1`),
  KEY `specialization_id_2` (`specialization_id_2`),
  KEY `specialization_id_3` (`specialization_id_3`),
  KEY `specialization_id_4` (`specialization_id_4`),
  KEY `specialization_id_5` (`specialization_id_5`),
  KEY `specialization_id_6` (`specialization_id_6`),
  KEY `specialization_id_7` (`specialization_id_7`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_question_categories`;
CREATE TABLE `adm_mst_question_categories` (
  `question_categories_id` int NOT NULL AUTO_INCREMENT,
  `menual_order` int DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `hint_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_categories_id`),
  KEY `menual_order` (`menual_order`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_question_difficulty`;
CREATE TABLE `adm_mst_question_difficulty` (
  `question_difficulty_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_difficulty_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=144 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_question_paper_set`;
CREATE TABLE `adm_mst_question_paper_set` (
  `question_paper_set_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`question_paper_set_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_question_type`;
CREATE TABLE `adm_mst_question_type` (
  `question_type_id` int NOT NULL AUTO_INCREMENT,
  `menual_order` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `hint_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_type_id`),
  KEY `menual_order` (`menual_order`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_question_type_label`;
CREATE TABLE `adm_mst_question_type_label` (
  `question_type_label_id` int NOT NULL AUTO_INCREMENT,
  `question_type_id` int NOT NULL,
  `menual_order` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `hint_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_numeric_or_single_word` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'y=numeric, n=single word',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_type_label_id`),
  KEY `question_type_id` (`question_type_id`),
  KEY `menual_order` (`menual_order`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=924 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_rapa_exam_type`;
CREATE TABLE `adm_mst_rapa_exam_type` (
  `rapa_exam_type_id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rapa_exam_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_remark_search_key`;
CREATE TABLE `adm_mst_remark_search_key` (
  `remark_search_key_id` int NOT NULL AUTO_INCREMENT,
  `key_word` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`remark_search_key_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_result_formate_header`;
CREATE TABLE `adm_mst_result_formate_header` (
  `result_formate_header_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`result_formate_header_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_result_formate_marks_divition`;
CREATE TABLE `adm_mst_result_formate_marks_divition` (
  `result_formate_marks_divition_id` int NOT NULL AUTO_INCREMENT,
  `result_formate_header_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL COMMENT 'this is an active course',
  `marks_from` decimal(10,2) NOT NULL,
  `marks_to` decimal(10,2) NOT NULL,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `credit` decimal(10,2) DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`result_formate_marks_divition_id`),
  KEY `result_formate_header_id` (`result_formate_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=569 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_rfid`;
CREATE TABLE `adm_mst_rfid` (
  `rfid_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`rfid_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_routine_categories`;
CREATE TABLE `adm_mst_routine_categories` (
  `category_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`category_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=130 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_routine_lesson_plan_session`;
CREATE TABLE `adm_mst_routine_lesson_plan_session` (
  `routine_lesson_plan_session_id` int NOT NULL AUTO_INCREMENT,
  `teacher_lesson_plan_course_session_id` int NOT NULL,
  `routine_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_leaderboard_publish` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `partial_status` enum('i','p','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT '''i''=incomplete, ''p''=partial, ''c''=complete',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`routine_lesson_plan_session_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_section`;
CREATE TABLE `adm_mst_section` (
  `section_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `is_program_section` enum('y','n') NOT NULL DEFAULT 'n',
  `is_default` enum('y','n') NOT NULL DEFAULT 'n',
  `description` tinytext NOT NULL,
  `manual_order` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`section_id`),
  KEY `client_id` (`client_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `created_by` (`created_by`),
  KEY `is_active` (`is_active`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=196 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_mst_semester_nature`;
CREATE TABLE `adm_mst_semester_nature` (
  `semester_nature_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `duration_unit_in_months` float DEFAULT NULL,
  PRIMARY KEY (`semester_nature_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_semester_type`;
CREATE TABLE `adm_mst_semester_type` (
  `semester_type_id` int NOT NULL AUTO_INCREMENT,
  `semester_nature_id` int DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`semester_type_id`),
  KEY `semester_nature_id` (`semester_nature_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_session`;
CREATE TABLE `adm_mst_session` (
  `session_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `start_from` date DEFAULT NULL,
  `end_at` date DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_active_admission_session` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`session_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_shedule_nature`;
CREATE TABLE `adm_mst_shedule_nature` (
  `shedule_nature_id` int NOT NULL AUTO_INCREMENT,
  `type` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`shedule_nature_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_specialization`;
CREATE TABLE `adm_mst_specialization` (
  `specialization_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`specialization_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_survey_exam`;
CREATE TABLE `adm_mst_survey_exam` (
  `survey_exam_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `course_survey_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`survey_exam_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_system_dowload_gn_file`;
CREATE TABLE `adm_mst_system_dowload_gn_file` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `create_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `parm_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parm_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parm_3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parm_4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parm_5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_term_type`;
CREATE TABLE `adm_mst_term_type` (
  `term_type_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  PRIMARY KEY (`term_type_id`),
  KEY `created_by` (`created_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_mst_university_program`;
CREATE TABLE `adm_mst_university_program` (
  `university_program_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `duration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int NOT NULL,
  `degree_type_id` int DEFAULT NULL,
  `award_id` int NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`university_program_id`),
  KEY `client_id` (`client_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `degree_type_id` (`degree_type_id`),
  KEY `award_id` (`award_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_university_program_course`;
CREATE TABLE `adm_mst_university_program_course` (
  `university_program_course_id` int NOT NULL AUTO_INCREMENT,
  `university_program_id` int NOT NULL,
  `mst_courses_id` int NOT NULL,
  `alternative_course_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_mandatory` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`university_program_course_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `mst_courses_id` (`mst_courses_id`),
  KEY `alternative_course_id` (`alternative_course_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_university_program_course_semester`;
CREATE TABLE `adm_mst_university_program_course_semester` (
  `university_program_course_semester_id` int NOT NULL AUTO_INCREMENT,
  `university_program_course_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `no_of_section` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`university_program_course_semester_id`),
  KEY `university_program_course_id` (`university_program_course_id`),
  KEY `program_id` (`program_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_university_program_details`;
CREATE TABLE `adm_mst_university_program_details` (
  `university_program_details_id` int NOT NULL AUTO_INCREMENT,
  `term_sell_program_id` int NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `display_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `languages` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `teacher_number` int NOT NULL,
  `lession_plan` int NOT NULL,
  `total_video` int NOT NULL,
  `number_content` int NOT NULL,
  `content` int NOT NULL,
  `main_exam` int NOT NULL,
  `number_quizze` int NOT NULL,
  `number_assement` int NOT NULL,
  `number_livd_class` int NOT NULL,
  `syllabus_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `syllabus_documnet` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `actual_amount` int NOT NULL,
  `discount_percentage` decimal(10,0) NOT NULL,
  `discount_amount` decimal(10,2) DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`university_program_details_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_upcomming_course`;
CREATE TABLE `adm_mst_upcomming_course` (
  `upcomming_course` int NOT NULL AUTO_INCREMENT,
  `program_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`upcomming_course`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_mst_venue_selection`;
CREATE TABLE `adm_mst_venue_selection` (
  `venue_selection_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `examination_schedule_details_id` int DEFAULT NULL,
  `venue_id` int NOT NULL,
  `registration_no` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `transaction_id` int DEFAULT NULL,
  PRIMARY KEY (`venue_selection_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `venue_id` (`venue_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `transaction_id` (`transaction_id`)
) ENGINE=InnoDB AUTO_INCREMENT=332 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_off_line_question_lebel`;
CREATE TABLE `adm_off_line_question_lebel` (
  `off_line_question_lebel_id` int NOT NULL AUTO_INCREMENT,
  `add_on_opt` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `off_line_question_sl_id` int NOT NULL,
  `lebel_order_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lebel_txt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `marks_division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_marks` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`off_line_question_lebel_id`),
  KEY `off_line_question_sl_id` (`off_line_question_sl_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_off_line_question_sl`;
CREATE TABLE `adm_off_line_question_sl` (
  `off_line_question_sl_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `examination_configuration_details_id` int NOT NULL,
  `sl_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `question_sl_txt` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `marks_division` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_marks` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`off_line_question_sl_id`),
  KEY `examination_id` (`examination_id`),
  KEY `examination_configuration_details_id` (`examination_configuration_details_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_result_template`;
CREATE TABLE `adm_result_template` (
  `result_template_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `result_formate_header_id` int NOT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`result_template_id`),
  KEY `result_formate_header_id` (`result_formate_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_schedule_result_template`;
CREATE TABLE `adm_schedule_result_template` (
  `schedule_result_template_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `university_program_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `result_template_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`schedule_result_template_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `program_id` (`program_id`),
  KEY `result_template_id` (`result_template_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_student`;
CREATE TABLE `adm_student` (
  `student_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `system_generte_id` varchar(20) NOT NULL,
  PRIMARY KEY (`student_id`),
  KEY `user_id` (`user_id`),
  KEY `system_generte_id` (`system_generte_id`)
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_sync_student_profile_data`;
CREATE TABLE `adm_sync_student_profile_data` (
  `student_profile_data_id` int NOT NULL AUTO_INCREMENT,
  `class_roll_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `enrollment_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `rank` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `entrance_exam` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `university_roll` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `lateral_entry` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `caste_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pwd` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `core_subject_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `semester` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `class_roll_year` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dob` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fathers_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fathers_occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mothers_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mothers_occupation` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parents_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parents_mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parents_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `family_income` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nationality_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `aadhar_card_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `religion_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `blood_group` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `domicle_state_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_country_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_ps` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_po` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `perm_pincode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_as_permanent` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_country_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_state` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_district` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_po` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_ps` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mail_pincode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `breakIn_studies` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `breakIn_studies_reason` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `makaut_registered` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `other_university_name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_type` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `allotted_branch` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `allotted_category` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_approved` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_form_submitted` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `hs_regn_no` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `application_id_1` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_marks_ug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_marks_class_10` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_marks_class_12` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_marks_diploma` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `marks_obtained_ug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `marks_obtained_class_10` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `marks_obtained_class_12` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `marks_obtained_diploma` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `percentage_ug` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `percentage_class_10` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `percentage_class_12` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `percentage_diploma` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_profile_data_id`)
) ENGINE=InnoDB AUTO_INCREMENT=839 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `adm_test_gurd_exam_center`;
CREATE TABLE `adm_test_gurd_exam_center` (
  `gurd_exam_center_id` int NOT NULL AUTO_INCREMENT,
  `academic_struct_id` int NOT NULL,
  `examination_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`gurd_exam_center_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `examination_id` (`examination_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_academic_group`;
CREATE TABLE `adm_tran_academic_group` (
  `academic_group_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `name` varchar(100) NOT NULL,
  `description` text,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  PRIMARY KEY (`academic_group_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_academic_struct`;
CREATE TABLE `adm_tran_academic_struct` (
  `academic_struct_id` int NOT NULL AUTO_INCREMENT,
  `academic_type_id` int NOT NULL,
  `academic_group_id` int NOT NULL,
  `parent_academic_struct_id` int NOT NULL DEFAULT '0',
  `depth` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `code` varchar(30) NOT NULL,
  `name` varchar(100) NOT NULL,
  `details` varchar(255) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `latitude` varchar(255) DEFAULT NULL,
  `longitude` varchar(255) DEFAULT NULL,
  `distance` decimal(10,2) DEFAULT NULL COMMENT 'in meters',
  PRIMARY KEY (`academic_struct_id`),
  KEY `academic_type_id` (`academic_type_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `parent_academic_struct_id` (`parent_academic_struct_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_active_course_student_grade`;
CREATE TABLE `adm_tran_active_course_student_grade` (
  `active_course_student_grade_id` int NOT NULL AUTO_INCREMENT,
  `gc_marking_scheme_header_id` int NOT NULL,
  `mst_course_id` int NOT NULL,
  `student_id` int NOT NULL,
  `actual_get_score` decimal(10,2) DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `data_origin` enum('s','m') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT '''s''->system genarated;''m''->menual',
  `is_cencle_result` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`active_course_student_grade_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_announcements`;
CREATE TABLE `adm_tran_announcements` (
  `announcements_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `term_id` int NOT NULL,
  `university_program_id` int DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `description` longtext,
  `announcement_file` varchar(255) DEFAULT NULL,
  `publish_on` date DEFAULT NULL,
  `expires_on` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`announcements_id`),
  KEY `client_id` (`client_id`),
  KEY `program_id` (`program_id`),
  KEY `term_id` (`term_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `created_by` (`created_by`),
  KEY `is_active` (`is_active`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_api_import_details`;
CREATE TABLE `adm_tran_api_import_details` (
  `api_import_details_id` int NOT NULL AUTO_INCREMENT,
  `api_import_header_id` int NOT NULL,
  `c1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c6` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c7` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c8` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c9` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c10` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c11` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c12` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c13` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c14` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c15` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c16` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c17` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c18` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c19` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c20` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c21` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c22` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c23` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c24` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c25` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c26` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c27` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c28` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c29` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c30` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c31` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c32` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c33` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c34` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c35` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c36` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c37` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c38` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c39` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c40` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c41` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c42` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c43` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c44` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c45` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c46` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c47` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c48` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c49` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c50` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c51` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c52` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c53` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c54` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c55` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c56` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c57` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c58` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c59` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c60` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c61` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c62` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c63` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c64` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c65` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c66` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c67` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c68` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c69` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c70` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c71` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c72` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c73` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c74` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c75` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c76` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c77` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c78` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c79` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c80` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c81` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c82` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c83` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c84` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c85` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c86` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c87` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c88` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c89` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `record_status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=fail,y=sucess',
  `rand_upload_lock` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_rand_upload_lock` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`api_import_details_id`),
  KEY `bulk_import_header_id` (`api_import_header_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_api_import_header`;
CREATE TABLE `adm_tran_api_import_header` (
  `api_import_header_id` int NOT NULL AUTO_INCREMENT,
  `module_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint DEFAULT NULL COMMENT '1=Pending,2=Partially Uploaded,3=Uploaded',
  `process_status` enum('n','vs','vf','tc') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  PRIMARY KEY (`api_import_header_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_assign_exam_student`;
CREATE TABLE `adm_tran_assign_exam_student` (
  `assign_exam_student_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int DEFAULT NULL,
  `attendence_status` enum('i','a','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i',
  `attendence_status_in_centre` enum('i','a','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i',
  `gurd_exam_center_id` int DEFAULT NULL,
  `venue_id` int DEFAULT NULL,
  `examination_id` int DEFAULT NULL,
  `student_id` int DEFAULT NULL,
  `foil_registration_question_papper_id` int DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `duration` decimal(10,2) DEFAULT NULL,
  `all_question_one_file_upload` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `annoted_file` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `all_question_one_comment` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_result_publish` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `question_paper_checker_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_paused` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_sent_mail` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `time_elapsed` decimal(10,2) DEFAULT NULL,
  `total_time_elapsed` decimal(10,2) DEFAULT NULL,
  `rapa_schedule_details_exam_time_id` int DEFAULT NULL,
  `routine_lesson_plan_session_id` int DEFAULT NULL,
  `course_structure_content_session_id` int DEFAULT NULL,
  `examination_lesson_plan_schedule_id` int DEFAULT NULL,
  `course_survey_header_id` int DEFAULT NULL,
  `instruct_page_remaining_seconds` int DEFAULT NULL,
  `answer_sheet_page_remaining_seconds` int DEFAULT NULL,
  `is_answer_sheet_upload` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_process_image_to_pdf` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_live_streaming_required` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_photo_verification_required` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `locking_date` timestamp NULL DEFAULT NULL,
  `is_apply_for_reupload_answersheet` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_upload_one_pdf` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_excalate` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  PRIMARY KEY (`assign_exam_student_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `examination_id` (`examination_id`),
  KEY `student_id` (`student_id`),
  KEY `foil_registration_question_papper_id` (`foil_registration_question_papper_id`),
  KEY `question_paper_checker_id` (`question_paper_checker_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `gurd_exam_center_id` (`gurd_exam_center_id`),
  KEY `venue_id` (`venue_id`)
) ENGINE=InnoDB AUTO_INCREMENT=205 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_assign_exam_student_activity`;
CREATE TABLE `adm_tran_assign_exam_student_activity` (
  `assign_exam_student_activity_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`assign_exam_student_activity_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_assign_exam_teacher`;
CREATE TABLE `adm_tran_assign_exam_teacher` (
  `assign_exam_teacher_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `teacher_id` int NOT NULL COMMENT 'teacher id come from user table''s id',
  `role_id` int DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `schedule_user_type` enum('qpc','apc','u') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'u' COMMENT 'qpc=>''question paper checker'',apc=>ans paper checker, u=>unidentified user',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `routine_lesson_plan_session_id` int DEFAULT NULL,
  `course_structure_content_session_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`assign_exam_teacher_id`),
  KEY `examination_id` (`examination_id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `role_id` (`role_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_assign_exam_teacher_student`;
CREATE TABLE `adm_tran_assign_exam_teacher_student` (
  `assign_exam_teacher_student_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `assign_exam_teacher__id` int NOT NULL COMMENT 'teacher id come from user table''s id',
  `assign_exam_student_id` int DEFAULT NULL,
  `paper_checking_status` enum('n','p','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n->not checking,p->pertial,c->complete',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`assign_exam_teacher_student_id`),
  KEY `examination_id` (`examination_id`),
  KEY `assign_exam_teacher__id` (`assign_exam_teacher__id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=184 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_assign_exam_teacher_student_feedback`;
CREATE TABLE `adm_tran_assign_exam_teacher_student_feedback` (
  `assign_exam_teacher_student_feedback_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_teacher_student_id` int NOT NULL,
  `question_id` int DEFAULT NULL COMMENT 'teacher id come from user table''s id',
  `feedback` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`assign_exam_teacher_student_feedback_id`),
  KEY `assign_exam_teacher_student_id` (`assign_exam_teacher_student_id`),
  KEY `question_id` (`question_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_assign_exam_teacher_student_marks`;
CREATE TABLE `adm_tran_assign_exam_teacher_student_marks` (
  `assign_exam_teacher_student_marks_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_teacher_student_id` int NOT NULL,
  `question_id` int DEFAULT NULL COMMENT 'teacher id come from user table''s id',
  `marks` float(10,2) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`assign_exam_teacher_student_marks_id`),
  KEY `assign_exam_teacher_student_id` (`assign_exam_teacher_student_id`),
  KEY `question_id` (`question_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_bulk_export_template`;
CREATE TABLE `adm_tran_bulk_export_template` (
  `bulk_export_template_id` int NOT NULL AUTO_INCREMENT,
  `file_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `module_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`bulk_export_template_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_bulk_import_details`;
CREATE TABLE `adm_tran_bulk_import_details` (
  `bulk_import_details_id` int NOT NULL AUTO_INCREMENT,
  `bulk_import_header_id` int NOT NULL,
  `c1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c6` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c7` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c8` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c9` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c10` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c11` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c12` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c13` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c14` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c15` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c16` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c17` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c18` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c19` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c20` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c21` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c22` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c23` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c24` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c25` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c26` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c27` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c28` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c29` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c30` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c31` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c32` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c33` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c34` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c35` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c36` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c37` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c38` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c39` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c40` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c41` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c42` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c43` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c44` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c45` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c46` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c47` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c48` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c49` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c50` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c51` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c52` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c53` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c54` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c55` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c56` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c57` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c58` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c59` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c60` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c61` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c62` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c63` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c64` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c65` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c66` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c67` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c68` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c69` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c70` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c71` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `c72` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `record_status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=fail,y=sucess',
  `rand_upload_lock` int DEFAULT NULL,
  PRIMARY KEY (`bulk_import_details_id`),
  KEY `bulk_import_header_id` (`bulk_import_header_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8295 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_bulk_import_header`;
CREATE TABLE `adm_tran_bulk_import_header` (
  `bulk_import_header_id` int NOT NULL AUTO_INCREMENT,
  `module_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `file_name` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` tinyint DEFAULT NULL COMMENT '1=Pending,2=Partially Uploaded,3=Uploaded',
  `process_status` enum('n','vs','vf','tc') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`bulk_import_header_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_bulk_question_tagging`;
CREATE TABLE `adm_tran_bulk_question_tagging` (
  `bulk_question_tagging_id` int NOT NULL AUTO_INCREMENT,
  `courses_id` int NOT NULL,
  `examination_name_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `label-0` int DEFAULT NULL,
  `label-1` int DEFAULT NULL,
  `label-2` int DEFAULT NULL,
  `label-3` int DEFAULT NULL,
  `label-4` int DEFAULT NULL,
  `label-5` int DEFAULT NULL,
  `label-6` int DEFAULT NULL,
  `label-7` int DEFAULT NULL,
  `question_difficulty_id` int NOT NULL,
  `question_categories_id` int DEFAULT NULL,
  `marks` int DEFAULT NULL,
  `bulk_import_header_id` int NOT NULL,
  `question_type_id` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`bulk_question_tagging_id`),
  KEY `courses_id` (`courses_id`),
  KEY `examination_name_id` (`examination_name_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `question_difficulty_id` (`question_difficulty_id`),
  KEY `question_categories_id` (`question_categories_id`),
  KEY `bulk_import_header_id` (`bulk_import_header_id`),
  KEY `question_type_id` (`question_type_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_chat_block_user`;
CREATE TABLE `adm_tran_chat_block_user` (
  `chat_block_user_id` int NOT NULL AUTO_INCREMENT,
  `block_type` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT 'n',
  `blocker_id` int NOT NULL,
  `blocked_id` int NOT NULL,
  `reason_for_block` text,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`chat_block_user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `adm_tran_course_content`;
CREATE TABLE `adm_tran_course_content` (
  `course_content_id` int NOT NULL AUTO_INCREMENT,
  `media_type_id` int DEFAULT NULL,
  `media_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `media_content` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `media_path` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `scorm_version` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `organization_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `launch_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`course_content_id`),
  KEY `media_type_id` (`media_type_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_criteria`;
CREATE TABLE `adm_tran_course_criteria` (
  `course_criteria_id` int NOT NULL AUTO_INCREMENT,
  `university_program_id` int NOT NULL,
  `program_id` int NOT NULL,
  `number_of_core_course` int DEFAULT NULL,
  `number_of_elective_course` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_criteria_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `program_id` (`program_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_structure`;
CREATE TABLE `adm_tran_course_structure` (
  `course_structure_id` int NOT NULL AUTO_INCREMENT,
  `course_template_id` int NOT NULL,
  `course_id` int NOT NULL,
  `is_share_is_unique` enum('c','u') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'u',
  `section_id` int DEFAULT NULL,
  `copy_from_course_id` int DEFAULT NULL,
  `parent_course_structure_id` int NOT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ordering` int NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `copy_from_course_structure_id` int DEFAULT NULL,
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  PRIMARY KEY (`course_structure_id`),
  KEY `course_template_id` (`course_template_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `copy_from_course_id` (`copy_from_course_id`),
  KEY `parent_course_structure_id` (`parent_course_structure_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `copy_from_course_structure_id` (`copy_from_course_structure_id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_structure_content_session`;
CREATE TABLE `adm_tran_course_structure_content_session` (
  `course_structure_content_session_id` int NOT NULL AUTO_INCREMENT,
  `course_structure_id` int NOT NULL,
  `copy_course_structure_content_session_id` int DEFAULT NULL,
  `course_content_id` int NOT NULL,
  `session_id` int DEFAULT NULL,
  `term_id` int NOT NULL,
  `is_share_is_unique` enum('c','u') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'c',
  `section_id` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ordering` int NOT NULL DEFAULT '0',
  `is_recent` tinyint(1) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`course_structure_content_session_id`),
  KEY `course_structure_id` (`course_structure_id`),
  KEY `copy_course_structure_content_session_id` (`copy_course_structure_content_session_id`),
  KEY `course_content_id` (`course_content_id`),
  KEY `session_id` (`session_id`),
  KEY `term_id` (`term_id`),
  KEY `section_id` (`section_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=36 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_student`;
CREATE TABLE `adm_tran_course_student` (
  `course_student_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `section_id` int NOT NULL,
  `user_id` int NOT NULL COMMENT 'The user who is belong to 2 role',
  `term_id` int NOT NULL,
  `client_id` int NOT NULL,
  `university_program_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_student_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `user_id` (`user_id`),
  KEY `term_id` (`term_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=153 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_student_performance`;
CREATE TABLE `adm_tran_course_student_performance` (
  `course_student_performance_id` int NOT NULL AUTO_INCREMENT,
  `course_structure_content_session_id` int NOT NULL,
  `course_id` int NOT NULL,
  `section_id` int NOT NULL,
  `student_id` int NOT NULL COMMENT 'The user who is belong to 2 role',
  `performance_percentage` float(10,2) DEFAULT NULL,
  `remaining_time` decimal(10,2) DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_student_performance_id`),
  KEY `course_structure_content_session_id` (`course_structure_content_session_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `student_id` (`student_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_student_temp`;
CREATE TABLE `adm_tran_course_student_temp` (
  `course_student_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `section_id` int NOT NULL,
  `user_id` int NOT NULL COMMENT 'The user who is belong to 2 role',
  `term_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_student_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `user_id` (`user_id`),
  KEY `term_id` (`term_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_survey`;
CREATE TABLE `adm_tran_course_survey` (
  `course_survey_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_survey_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_survey_answer`;
CREATE TABLE `adm_tran_course_survey_answer` (
  `course_survey_answer_id` int NOT NULL AUTO_INCREMENT,
  `course_survey_id` int NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `weightage` int DEFAULT NULL,
  `ordering` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_survey_answer_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=122 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_survey_header`;
CREATE TABLE `adm_tran_course_survey_header` (
  `course_survey_header_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int DEFAULT NULL,
  `course_structure_id` int DEFAULT NULL,
  `course_survey_id` int NOT NULL,
  `is_contain_specific` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_survey_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_survey_question`;
CREATE TABLE `adm_tran_course_survey_question` (
  `course_survey_question_id` int NOT NULL AUTO_INCREMENT,
  `course_survey_id` int NOT NULL,
  `question` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ordering` int NOT NULL,
  `is_option` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_comment` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_survey_question_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_survey_question_cos`;
CREATE TABLE `adm_tran_course_survey_question_cos` (
  `course_survey_question_cos_id` int NOT NULL AUTO_INCREMENT,
  `course_survey_question_id` int NOT NULL,
  `co_id` int NOT NULL,
  `ordering` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_survey_question_cos_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=132 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_survey_settings`;
CREATE TABLE `adm_tran_course_survey_settings` (
  `course_survey_settings_id` int NOT NULL AUTO_INCREMENT,
  `course_survey_header_id` int NOT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_downloaded` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'y',
  PRIMARY KEY (`course_survey_settings_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_template`;
CREATE TABLE `adm_tran_course_template` (
  `course_template_id` int NOT NULL AUTO_INCREMENT,
  `course_template_header_id` int NOT NULL,
  `parent_course_template_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `require_content` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_leaf_node` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  PRIMARY KEY (`course_template_id`),
  KEY `course_template_header_id` (`course_template_header_id`),
  KEY `parent_course_template_id` (`parent_course_template_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_template_header`;
CREATE TABLE `adm_tran_course_template_header` (
  `course_template_header_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_default` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`course_template_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_course_term`;
CREATE TABLE `adm_tran_course_term` (
  `course_term_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `term_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_term_id`),
  KEY `course_id` (`course_id`),
  KEY `term_id` (`term_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_coursetype_degreetype_mapping`;
CREATE TABLE `adm_tran_coursetype_degreetype_mapping` (
  `coursetype_degreetype_mapping_id` int NOT NULL AUTO_INCREMENT,
  `course_type_id` int NOT NULL,
  `degree_type_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`coursetype_degreetype_mapping_id`),
  UNIQUE KEY `client_id` (`client_id`,`degree_type_id`,`course_type_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_ecom_users`;
CREATE TABLE `adm_tran_ecom_users` (
  `ecom_users_id` int unsigned NOT NULL AUTO_INCREMENT,
  `identification_number` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fname` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mname` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `doa` date DEFAULT NULL,
  `mobile` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `address` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `state_id` int unsigned DEFAULT NULL,
  `city_id` int unsigned DEFAULT NULL,
  `pin_code` int DEFAULT NULL,
  `raddress` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rcountry_id` int DEFAULT NULL,
  `rstate_id` int DEFAULT NULL,
  `rcity_id` int DEFAULT NULL,
  `rpin_code` int DEFAULT NULL,
  `gender_id` int DEFAULT NULL,
  `highest_education_values_id` int DEFAULT NULL,
  `profession_id` int DEFAULT NULL,
  `term_sell_program_id` int DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `verified` tinyint(1) NOT NULL,
  `user_img` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sync_to_parent` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `email_verified_at` datetime DEFAULT NULL,
  `fb_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefer_pay_method` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paypal_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_acc_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_acc_no` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc_code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amazon_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `linkedin_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google2fa_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `google2fa_enable` tinyint(1) NOT NULL DEFAULT '0',
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `client_id` int DEFAULT NULL,
  `availability` int DEFAULT NULL,
  `secret_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`ecom_users_id`),
  KEY `client_id` (`client_id`),
  KEY `country_id` (`country_id`),
  KEY `state_id` (`state_id`),
  KEY `city_id` (`city_id`),
  KEY `rcountry_id` (`rcountry_id`),
  KEY `rstate_id` (`rstate_id`),
  KEY `rcity_id` (`rcity_id`),
  KEY `gender_id` (`gender_id`),
  KEY `facebook_id` (`facebook_id`),
  KEY `google_id` (`google_id`),
  KEY `amazon_id` (`amazon_id`),
  KEY `updated_by` (`updated_by`),
  KEY `linkedin_id` (`linkedin_id`),
  KEY `twitter_id` (`twitter_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `adm_tran_email_sms_service`;
CREATE TABLE `adm_tran_email_sms_service` (
  `email_sms_service_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email_sms_service_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_es_student_enrolement`;
CREATE TABLE `adm_tran_es_student_enrolement` (
  `es_student_enrolement_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `registration_no` int NOT NULL,
  `admit_card_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`es_student_enrolement_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_es_student_enrolement_course`;
CREATE TABLE `adm_tran_es_student_enrolement_course` (
  `es_student_enrolement_course_id` int NOT NULL AUTO_INCREMENT,
  `es_student_enrolement_id` int NOT NULL,
  `examination_schedule_details_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`es_student_enrolement_course_id`),
  KEY `es_student_enrolement_id` (`es_student_enrolement_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_schedule_foil`;
CREATE TABLE `adm_tran_exam_schedule_foil` (
  `exam_schedule_foil_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int NOT NULL,
  `venue_id` int NOT NULL,
  `foil_number` int NOT NULL,
  `foil_no` int NOT NULL,
  `foil_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`exam_schedule_foil_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `venue_id` (`venue_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_schedule_migration_student`;
CREATE TABLE `adm_tran_exam_schedule_migration_student` (
  `exam_schedule_migration_student_id` int NOT NULL AUTO_INCREMENT,
  `registration_no` int NOT NULL,
  `is_lms_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `migration_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `father_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone_no` int DEFAULT NULL,
  `pincode` int DEFAULT NULL,
  `state_id` int DEFAULT NULL,
  `district_id` int DEFAULT NULL,
  `city_id` int DEFAULT NULL,
  `sub_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_6` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_7` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_8` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_9` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_10` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  PRIMARY KEY (`exam_schedule_migration_student_id`),
  KEY `state_id` (`state_id`),
  KEY `district_id` (`district_id`),
  KEY `city_id` (`city_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_schedule_student`;
CREATE TABLE `adm_tran_exam_schedule_student` (
  `exam_schedule_student_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `registration_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_lms_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `migration_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `father_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `mother_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `phone_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `pincode` int DEFAULT NULL,
  `state_id` int DEFAULT NULL,
  `district_id` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `city_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `sub_1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_6` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_7` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_8` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_9` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sub_10` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `student_dob` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `university_program_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `semester_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `gender` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `address` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `student_img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `sub_11` int DEFAULT NULL,
  `sub_12` int DEFAULT NULL,
  `sub_13` int DEFAULT NULL,
  `sub_14` int DEFAULT NULL,
  `sub_15` int DEFAULT NULL,
  `sub_16` int DEFAULT NULL,
  `sub_17` int DEFAULT NULL,
  `sub_18` int DEFAULT NULL,
  `sub_19` int DEFAULT NULL,
  `sub_20` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  PRIMARY KEY (`exam_schedule_student_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `state_id` (`state_id`),
  KEY `district_id` (`district_id`),
  KEY `city_id` (`city_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `program_id` (`program_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_schedule_venue`;
CREATE TABLE `adm_tran_exam_schedule_venue` (
  `exam_schedule_venue_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int NOT NULL,
  `venue_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`exam_schedule_venue_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `venue_id` (`venue_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_slot`;
CREATE TABLE `adm_tran_exam_slot` (
  `exam_slot_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `instruction_page_duration` int DEFAULT NULL,
  `ans_sheet_upload_duration` int DEFAULT NULL,
  `exam_start_at` timestamp NULL DEFAULT NULL,
  `exam_end_at` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`exam_slot_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_slot_invigilator`;
CREATE TABLE `adm_tran_exam_slot_invigilator` (
  `exam_slot_invigilator_id` int NOT NULL AUTO_INCREMENT,
  `exam_slot_id` int NOT NULL,
  `user_id` int DEFAULT NULL COMMENT 'non student user',
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`exam_slot_invigilator_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_exam_slot_invigilator_student`;
CREATE TABLE `adm_tran_exam_slot_invigilator_student` (
  `exam_slot_invigilator_student_id` int NOT NULL AUTO_INCREMENT,
  `exam_slot_invigilator_id` int DEFAULT NULL,
  `assign_exam_student_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`exam_slot_invigilator_student_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination`;
CREATE TABLE `adm_tran_examination` (
  `examination_id` int NOT NULL AUTO_INCREMENT,
  `examination_name_id` int NOT NULL,
  `exam_configuration_id` int NOT NULL,
  `exam_type` enum('e','q','a','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'e' COMMENT 'e->exam;q->quizzes;a->assignment',
  `exam_method` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `require_attendance_in_centre` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `set_name_id` int NOT NULL,
  `have_grace_time` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `grace_time` int DEFAULT NULL,
  `is_fixed_end_time` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `duration` decimal(10,2) DEFAULT NULL,
  `pop_quiz_duration` int DEFAULT NULL,
  `is_end_time_alert` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `endtimealert_duration` int DEFAULT NULL,
  `is_publish` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `is_examination_paper_generate` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `examination_step_complete` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `schedule_id` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `remark` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `instruction` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `question_paper_uploaded_file` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `result_publish_type` enum('i','ba','pd') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT 'i->instance;ba->by admin;pd->purtiquler_date',
  `result_process_status` enum('p','c','i') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'p',
  `publish_time` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `off_line_examination_paper_status` enum('i','c','rp','wp','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i',
  `approver_id` int DEFAULT NULL,
  `approver_status` enum('i','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT 'i=initial,y=approve,n=reject',
  `sms_gate_data_approve_status` enum('i','gd','pd','pr') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'i' COMMENT 'i->initial;\r\ngd->SMS Gate Data;\r\npd->SMS Process Data;\r\npr->SMS Publish result;\r\n',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_scheduled_selective_exam_paper` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_proctoring_exam` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `has_manual_submit` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_lesson_plan` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `course_survey_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `mercy_misbehaviour` int DEFAULT NULL,
  `exam_slot_id` int DEFAULT NULL,
  PRIMARY KEY (`examination_id`),
  KEY `examination_name_id` (`examination_name_id`),
  KEY `exam_configuration_id` (`exam_configuration_id`),
  KEY `set_name_id` (`set_name_id`),
  KEY `schedule_id` (`schedule_id`),
  KEY `client_id` (`client_id`),
  KEY `approver_id` (`approver_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_lesson_plan_schedule`;
CREATE TABLE `adm_tran_examination_lesson_plan_schedule` (
  `examination_lesson_plan_schedule_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int DEFAULT NULL,
  `course_structure_content_session_id` int DEFAULT NULL,
  `examination_lesson_plan_id` int DEFAULT NULL,
  `routine_lesson_plan_session_id` int DEFAULT NULL,
  `course_survey_header_id` int DEFAULT NULL,
  `examination_schedule_id` int DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `result_process_status` enum('p','c','i') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'i',
  `created_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `max_instruction_page_time` int DEFAULT NULL,
  `max_answer_sheet_upload_time` int DEFAULT NULL,
  PRIMARY KEY (`examination_lesson_plan_schedule_id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_panel`;
CREATE TABLE `adm_tran_examination_panel` (
  `examination_panel_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `weightage` decimal(10,2) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_panel_id`),
  KEY `examination_id` (`examination_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_panel_member`;
CREATE TABLE `adm_tran_examination_panel_member` (
  `examination_panel_member_id` int NOT NULL AUTO_INCREMENT,
  `examination_panel_id` int NOT NULL,
  `user_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_panel_member_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_panel_schedule`;
CREATE TABLE `adm_tran_examination_panel_schedule` (
  `examination_panel_schedule_id` int NOT NULL AUTO_INCREMENT,
  `examination_panel_id` int NOT NULL,
  `start_on` timestamp NOT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_panel_schedule_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_panel_schedule_student`;
CREATE TABLE `adm_tran_examination_panel_schedule_student` (
  `examination_panel_schedule_student_id` int NOT NULL AUTO_INCREMENT,
  `examination_panel_schedule_id` int NOT NULL,
  `user_id` int NOT NULL,
  `weightage` decimal(10,2) DEFAULT NULL,
  `start_on` timestamp NOT NULL,
  `end_at` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_panel_schedule_student_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_question`;
CREATE TABLE `adm_tran_examination_question` (
  `examination_question_id` int NOT NULL AUTO_INCREMENT,
  `examination_configuration_details_id` int NOT NULL,
  `examination_id` int DEFAULT NULL,
  `off_line_question_lebel_id` int DEFAULT NULL,
  `off_line_question_sl` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `option_columns_no` tinyint(1) NOT NULL DEFAULT '1',
  `position_order` int DEFAULT NULL,
  `question_id` int NOT NULL,
  `weightage` decimal(10,2) NOT NULL,
  `negative_marks` decimal(10,2) DEFAULT NULL,
  `partial_marks` decimal(10,2) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_question_id`),
  KEY `examination_configuration_details_id` (`examination_configuration_details_id`),
  KEY `examination_id` (`examination_id`),
  KEY `off_line_question_lebel_id` (`off_line_question_lebel_id`),
  KEY `position_order` (`position_order`),
  KEY `question_id` (`question_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_result`;
CREATE TABLE `adm_tran_examination_result` (
  `examination_result_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `student_id` int NOT NULL,
  `total_question` int NOT NULL,
  `total_correct_ans` decimal(10,2) NOT NULL,
  `total_weightage` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_result_id`),
  KEY `examination_id` (`examination_id`),
  KEY `student_id` (`student_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule`;
CREATE TABLE `adm_tran_examination_schedule` (
  `examination_schedule_id` int NOT NULL AUTO_INCREMENT,
  `examination_name_id` int NOT NULL,
  `is_graded_exam` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `schedule_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  `application_end_date` datetime DEFAULT NULL,
  `publish_date` datetime DEFAULT NULL,
  `term_id` int NOT NULL,
  `degree_type_id` int DEFAULT NULL,
  `is_modified_schedule` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_rejected_application_completion_allow` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `modified_schedule_id` int DEFAULT NULL,
  `schedule_dec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `schedule_pdf` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `is_result_process` enum('y','n','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_enrollment_finalise` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_id`),
  KEY `examination_name_id` (`examination_name_id`),
  KEY `term_id` (`term_id`),
  KEY `degree_type_id` (`degree_type_id`),
  KEY `modified_schedule_id` (`modified_schedule_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_application`;
CREATE TABLE `adm_tran_examination_schedule_application` (
  `examination_schedule_application_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `registration_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `rejection_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_mig_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_approved` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `application_status` enum('p','sa','wp','pv','c','r') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'p',
  `reviewer_lebel_id` int DEFAULT NULL,
  `reviewer_id` int DEFAULT NULL,
  `approved_by` int DEFAULT NULL,
  `ready_for_exam_enrolement` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_application_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `student_id` (`student_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `reviewer_lebel_id` (`reviewer_lebel_id`),
  KEY `reviewer_id` (`reviewer_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_applicnt_course`;
CREATE TABLE `adm_tran_examination_schedule_applicnt_course` (
  `examination_schedule_applicnt_course_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_application_id` int NOT NULL,
  `mst_courses_id` int NOT NULL,
  `university_program_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `reviewer_lebel_id` int DEFAULT NULL,
  `reviewer_id` int DEFAULT NULL,
  `ready_for_exam_enrolement` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_applicnt_course_id`),
  KEY `examination_schedule_application_id` (`examination_schedule_application_id`),
  KEY `courses_id` (`mst_courses_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `reviewer_lebel_id` (`reviewer_lebel_id`),
  KEY `reviewer_id` (`reviewer_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=101 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_award`;
CREATE TABLE `adm_tran_examination_schedule_award` (
  `examination_schedule_award_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `award_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_award_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_details`;
CREATE TABLE `adm_tran_examination_schedule_details` (
  `examination_schedule_details_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `mst_courses_id` int NOT NULL,
  `shedule_nature_id` int NOT NULL,
  `is_modified_schedule_details` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `modified_schedule_details_id` int DEFAULT NULL,
  `examination_schedule_details_dec` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `examination_schedule_details_pdf` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_result_process` enum('y','n','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_details_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `courses_id` (`mst_courses_id`),
  KEY `shedule_nature_id` (`shedule_nature_id`),
  KEY `modified_schedule_details_id` (`modified_schedule_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_details_total_result_marks`;
CREATE TABLE `adm_tran_examination_schedule_details_total_result_marks` (
  `examination_schedule_details_total_result_marks_id` int NOT NULL AUTO_INCREMENT,
  `registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `examination_schedule_details_id` int NOT NULL,
  `marks` float(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`examination_schedule_details_total_result_marks_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_program_or_semester`;
CREATE TABLE `adm_tran_examination_schedule_program_or_semester` (
  `examination_schedule_program_or_semester_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `program_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_program_or_semester_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_review_application`;
CREATE TABLE `adm_tran_examination_schedule_review_application` (
  `examination_schedule_review_application_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `registration_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `rejection_reason` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_mig_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_approved` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `application_status` enum('p','sa','wp','pv','c','r') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'p',
  `reviewer_lebel_id` int DEFAULT NULL,
  `reviewer_id` int DEFAULT NULL,
  `approved_by` int DEFAULT NULL,
  `ready_for_exam_enrolement` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_review_application_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `student_id` (`student_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `reviewer_lebel_id` (`reviewer_lebel_id`),
  KEY `reviewer_id` (`reviewer_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=183 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_review_applicnt_course`;
CREATE TABLE `adm_tran_examination_schedule_review_applicnt_course` (
  `examination_schedule_review_applicnt_course_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_review_application_id` int NOT NULL,
  `mst_courses_id` int NOT NULL,
  `university_program_id` int NOT NULL,
  `program_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `reviewer_lebel_id` int DEFAULT NULL,
  `reviewer_id` int DEFAULT NULL,
  `ready_for_exam_enrolement` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_review_applicnt_course_id`),
  KEY `examination_schedule_review_application_id` (`examination_schedule_review_application_id`),
  KEY `courses_id` (`mst_courses_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `reviewer_lebel_id` (`reviewer_lebel_id`),
  KEY `reviewer_id` (`reviewer_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=475 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_slot`;
CREATE TABLE `adm_tran_examination_schedule_slot` (
  `examination_schedule_slot_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `duration` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_slot_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_examination_schedule_university_program`;
CREATE TABLE `adm_tran_examination_schedule_university_program` (
  `examination_schedule_university_program_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `university_program_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`examination_schedule_university_program_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_external_api_calllog`;
CREATE TABLE `adm_tran_external_api_calllog` (
  `external_api_calllog_id` int NOT NULL AUTO_INCREMENT,
  `external_api_details_id` int NOT NULL,
  `request_set` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `response_set` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `status` enum('s','f') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'f',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`external_api_calllog_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_external_api_details`;
CREATE TABLE `adm_tran_external_api_details` (
  `external_api_details_id` int NOT NULL AUTO_INCREMENT,
  `external_api_code` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `api_domain_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `api_endpoint` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`external_api_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_external_api_parameters`;
CREATE TABLE `adm_tran_external_api_parameters` (
  `external_api_parameters_id` int NOT NULL AUTO_INCREMENT,
  `external_api_details_id` int NOT NULL,
  `param_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `param_value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`external_api_parameters_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_faq`;
CREATE TABLE `adm_tran_faq` (
  `faq_id` int NOT NULL AUTO_INCREMENT,
  `ordering` int NOT NULL DEFAULT '0',
  `question` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL,
  `answer` text CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci,
  `faq_categories_id` int NOT NULL COMMENT 'faq_categories_id from adm_mst_faq_categories',
  `platforms_website` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `platforms_mobile` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `users_support_staff` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `users_support_teacher` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `users_support_students` enum('n','y') CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int NOT NULL,
  PRIMARY KEY (`faq_id`),
  KEY `ordering` (`ordering`),
  KEY `faq_categories_id` (`faq_categories_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `adm_tran_foil_registration_question_papper`;
CREATE TABLE `adm_tran_foil_registration_question_papper` (
  `foil_registration_question_papper_id` int NOT NULL AUTO_INCREMENT,
  `exam_schedule_foil_id` int NOT NULL,
  `registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `examination_id` int DEFAULT NULL,
  `off_safal_question_set_id` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`foil_registration_question_papper_id`),
  KEY `exam_schedule_foil_id` (`exam_schedule_foil_id`),
  KEY `examination_id` (`examination_id`),
  KEY `off_safal_question_set_id` (`off_safal_question_set_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=96 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_forum_head`;
CREATE TABLE `adm_tran_forum_head` (
  `forum_head_id` int NOT NULL AUTO_INCREMENT,
  `forum_post_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `term_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `publish_on` date DEFAULT NULL,
  `expires_on` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`forum_head_id`),
  KEY `client_id` (`client_id`),
  KEY `program_id` (`program_id`),
  KEY `term_id` (`term_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `created_by` (`created_by`),
  KEY `is_active` (`is_active`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_gc_indi_marking_scheme_custom_marks_indicator`;
CREATE TABLE `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` (
  `indi_marking_scheme_custom_marks_indicator_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `rubric_id` int NOT NULL,
  `gc_marking_scheme_custom_marks_indicators_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`indi_marking_scheme_custom_marks_indicator_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_gc_marking_scheme`;
CREATE TABLE `adm_tran_gc_marking_scheme` (
  `tran_gc_marking_scheme_id` int NOT NULL AUTO_INCREMENT,
  `gc_marking_scheme_header_id` int NOT NULL,
  `nevigate_type` enum('e','q','a','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'c' COMMENT 'e->exam;q->quize;a->assessment;c->custom',
  `examination_name_id` int DEFAULT NULL,
  `custom_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `custom_nevigate_id` int DEFAULT NULL,
  `weightage` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`tran_gc_marking_scheme_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=201 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_gc_marking_scheme_custom_marks_indicators`;
CREATE TABLE `adm_tran_gc_marking_scheme_custom_marks_indicators` (
  `gc_marking_scheme_custom_marks_indicators_id` int NOT NULL AUTO_INCREMENT,
  `clone_by_id` int DEFAULT NULL,
  `orders` int DEFAULT NULL,
  `gc_marking_scheme_ind_total_custom_marks_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `description` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`gc_marking_scheme_custom_marks_indicators_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_gc_marking_scheme_custom_marks_score_mapping`;
CREATE TABLE `adm_tran_gc_marking_scheme_custom_marks_score_mapping` (
  `marking_scheme_custom_marks_score_mapping_id` int NOT NULL AUTO_INCREMENT,
  `rubric_id` int NOT NULL,
  `gc_marking_scheme_custom_marks_indicators_id` int NOT NULL,
  `points` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`marking_scheme_custom_marks_score_mapping_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_gc_marking_scheme_ind_total_custom_marks`;
CREATE TABLE `adm_tran_gc_marking_scheme_ind_total_custom_marks` (
  `gc_marking_scheme_ind_total_custom_marks_id` int NOT NULL AUTO_INCREMENT,
  `tran_gc_marking_scheme_id` int DEFAULT NULL,
  `gc_marking_scheme_course_id` int DEFAULT NULL,
  `points` decimal(10,2) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_complete` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'n',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`gc_marking_scheme_ind_total_custom_marks_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_highest_education_values`;
CREATE TABLE `adm_tran_highest_education_values` (
  `highest_education_values_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`highest_education_values_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_holy_day_calendar`;
CREATE TABLE `adm_tran_holy_day_calendar` (
  `holy_day_calendar_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `holy_type_id` int NOT NULL,
  `term_id` int NOT NULL,
  `is_multiple_days` enum('y','n') NOT NULL DEFAULT 'n',
  `start_day` date NOT NULL,
  `end_day` date DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`holy_day_calendar_id`),
  KEY `client_id` (`client_id`),
  KEY `holy_type_id` (`holy_type_id`),
  KEY `term_id` (`term_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_holy_day_course`;
CREATE TABLE `adm_tran_holy_day_course` (
  `holy_day_course_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int DEFAULT NULL,
  `holy_day_calendar_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `status` enum('y','n') NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`holy_day_course_id`),
  KEY `course_id` (`course_id`),
  KEY `holy_day_calendar_id` (`holy_day_calendar_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_ind_grade_book`;
CREATE TABLE `adm_tran_ind_grade_book` (
  `ind_grade_book_id` int NOT NULL AUTO_INCREMENT,
  `tran_gc_marking_scheme_id` int DEFAULT NULL,
  `examination_id` int DEFAULT NULL,
  `student_id` int NOT NULL,
  `course_id` int DEFAULT NULL COMMENT 'active course',
  `total_marks` int DEFAULT NULL,
  `get_score` decimal(10,2) NOT NULL,
  `data_origin` enum('s','m') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT '''s''->system genarated;''m''->menual',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`ind_grade_book_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_lesson_plan`;
CREATE TABLE `adm_tran_lesson_plan` (
  `lesson_plan_id` int NOT NULL AUTO_INCREMENT,
  `module_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `learning_outcome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `resource` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_lesson_plan_blooms_taxonomy`;
CREATE TABLE `adm_tran_lesson_plan_blooms_taxonomy` (
  `lesson_plan_blooms_taxonomy_id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `lesson_plan_units_id` int DEFAULT NULL,
  `blooms_taxonomy_level_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_blooms_taxonomy_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_lesson_plan_cos`;
CREATE TABLE `adm_tran_lesson_plan_cos` (
  `lesson_plan_cos_id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `lesson_plan_units_id` int DEFAULT NULL,
  `co_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_cos_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_lesson_plan_exam_content`;
CREATE TABLE `adm_tran_lesson_plan_exam_content` (
  `lesson_plan_exam_content_id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `examination_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_exam_content_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_lesson_plan_units`;
CREATE TABLE `adm_tran_lesson_plan_units` (
  `lesson_plan_units_id` int NOT NULL AUTO_INCREMENT,
  `lesson_plan_id` int NOT NULL,
  `order_of_units` int NOT NULL,
  `unit_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `learning_outcome` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lesson_plan_units_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_library_course`;
CREATE TABLE `adm_tran_library_course` (
  `library_course_id` int NOT NULL AUTO_INCREMENT,
  `library_id` int NOT NULL,
  `courses_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`library_course_id`),
  KEY `library_id` (`library_id`),
  KEY `courses_id` (`courses_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_marking_scheme_co`;
CREATE TABLE `adm_tran_marking_scheme_co` (
  `marking_scheme_co_id` int NOT NULL AUTO_INCREMENT,
  `co_id` int NOT NULL,
  `tran_gc_marking_scheme_id` int NOT NULL,
  `gc_marking_scheme_course_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`marking_scheme_co_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_marksheet_course_student`;
CREATE TABLE `adm_tran_marksheet_course_student` (
  `marksheet_course_student_id` int NOT NULL AUTO_INCREMENT,
  `active_course_student_grade_id` int NOT NULL,
  `course_id` int NOT NULL,
  `program_student_id` int NOT NULL,
  `actual_get_score` decimal(10,2) DEFAULT NULL,
  `credit_score` decimal(10,2) NOT NULL,
  `grade_point` decimal(10,2) NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `data_origin` enum('s','m') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT '''s''->system genarated;''m''->menual',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`marksheet_course_student_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_marksheet_header`;
CREATE TABLE `adm_tran_marksheet_header` (
  `marksheet_header_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`marksheet_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_marksheet_ind_student`;
CREATE TABLE `adm_tran_marksheet_ind_student` (
  `marksheet_ind_student_id` int NOT NULL AUTO_INCREMENT,
  `marksheet_header_id` int NOT NULL,
  `program_student_id` int DEFAULT NULL,
  `course_student_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`marksheet_ind_student_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_matching_option`;
CREATE TABLE `adm_tran_matching_option` (
  `matching_option_id` int NOT NULL AUTO_INCREMENT,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `left_option` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `right_option` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  PRIMARY KEY (`matching_option_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_off_line_question_saffal`;
CREATE TABLE `adm_tran_off_line_question_saffal` (
  `off_line_question_saffal_id` int NOT NULL AUTO_INCREMENT,
  `off_safal_question_set_id` int NOT NULL,
  `set_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `examination_configuration_details_id` int NOT NULL,
  `question_id` int NOT NULL,
  `sequence_number` int NOT NULL,
  PRIMARY KEY (`off_line_question_saffal_id`),
  KEY `off_safal_question_set_id` (`off_safal_question_set_id`),
  KEY `examination_configuration_details_id` (`examination_configuration_details_id`),
  KEY `question_id` (`question_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_off_safal_question_set`;
CREATE TABLE `adm_tran_off_safal_question_set` (
  `off_safal_question_set_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `set_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`off_safal_question_set_id`),
  KEY `examination_id` (`examination_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_omp_attendances`;
CREATE TABLE `adm_tran_omp_attendances` (
  `omp_attendance_id` int NOT NULL AUTO_INCREMENT,
  `omp_routine_id` int NOT NULL,
  `zoom_attendance_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `join_time` datetime DEFAULT NULL,
  `leave_time` datetime DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `attentiveness_score` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `failover` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `groupId` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `customer_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `participant_user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `attendance_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`omp_attendance_id`),
  KEY `omp_details_id` (`omp_routine_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_omp_details`;
CREATE TABLE `adm_tran_omp_details` (
  `omp_details_id` int NOT NULL AUTO_INCREMENT,
  `omp_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_account_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_client_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_client_secret` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_user_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sdk_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `sdk_secret_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`omp_details_id`),
  KEY `omp_id` (`omp_id`),
  KEY `client_id` (`client_id`),
  KEY `zoom_account_id` (`zoom_account_id`),
  KEY `zoom_client_id` (`zoom_client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_omp_examination`;
CREATE TABLE `adm_tran_omp_examination` (
  `omp_examination_id` int NOT NULL AUTO_INCREMENT,
  `omp_details_id` int NOT NULL,
  `assign_exam_teacher_id` int NOT NULL,
  `examination_id` int DEFAULT NULL,
  `access_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `token_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `expires_in` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_host_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_host_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_topic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_start_time` int NOT NULL,
  `zoom_duration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_timezone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_created_at` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_start_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `zoom_join_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `zoom_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_h323_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_pstn_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_encrypted_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `encode_client_idsecret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `exam_slot_invigilator_id` int DEFAULT NULL,
  PRIMARY KEY (`omp_examination_id`) USING BTREE,
  KEY `omp_details_id` (`omp_details_id`) USING BTREE,
  KEY `examination_id` (`examination_id`) USING BTREE,
  KEY `zoom_id` (`zoom_id`) USING BTREE,
  KEY `zoom_host_id` (`zoom_host_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE,
  KEY `created_by` (`created_by`) USING BTREE,
  KEY `updated_by` (`updated_by`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_omp_routine`;
CREATE TABLE `adm_tran_omp_routine` (
  `omp_routine_id` int NOT NULL AUTO_INCREMENT,
  `omp_details_id` int NOT NULL,
  `routine_id` int DEFAULT NULL,
  `access_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `token_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `expires_in` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_host_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_host_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_topic` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_start_time` int NOT NULL,
  `zoom_duration` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_timezone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_created_at` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_start_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `zoom_join_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `zoom_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_h323_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_pstn_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `zoom_encrypted_password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `encode_client_idsecret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`omp_routine_id`),
  KEY `omp_details_id` (`omp_details_id`),
  KEY `routine_id` (`routine_id`),
  KEY `zoom_id` (`zoom_id`),
  KEY `zoom_host_id` (`zoom_host_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_omp_transactions`;
CREATE TABLE `adm_tran_omp_transactions` (
  `omp_transaction_id` int NOT NULL AUTO_INCREMENT,
  `omp_routine_id` int NOT NULL,
  `recording_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `uuid` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `recording_file` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `recording_file_json` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `recording_start` datetime DEFAULT NULL,
  `recording_end` datetime DEFAULT NULL,
  `video_file_extension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `video_file_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `play_url` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `download_url` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `file_size` int DEFAULT NULL,
  `recording_play_passcode` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`omp_transaction_id`),
  KEY `omp_details_id` (`omp_routine_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_others_type_marks`;
CREATE TABLE `adm_tran_others_type_marks` (
  `others_type_marks_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int NOT NULL,
  `registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `marks_type` enum('t','p','v','i') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 't->theory;p->pactical;v->viva;i->interview',
  `marks` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`others_type_marks_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_paragraph_contain`;
CREATE TABLE `adm_tran_paragraph_contain` (
  `paragraph_contain_id` int NOT NULL AUTO_INCREMENT,
  `contain` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  PRIMARY KEY (`paragraph_contain_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_profession`;
CREATE TABLE `adm_tran_profession` (
  `profession_id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`profession_id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_program_student`;
CREATE TABLE `adm_tran_program_student` (
  `program_student_id` int NOT NULL AUTO_INCREMENT,
  `academic_struct_id` int NOT NULL,
  `university_program_id` int NOT NULL,
  `user_id` int NOT NULL COMMENT 'user id which belongs to 2 role',
  `term_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `roll_no` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `promote_from` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `section_id_2` int DEFAULT NULL,
  `section_id_3` int DEFAULT NULL,
  PRIMARY KEY (`program_student_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `term_id` (`term_id`),
  KEY `program_id` (`program_id`),
  KEY `section_id` (`section_id`),
  KEY `user_id` (`user_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `section_id_2` (`section_id_2`),
  KEY `section_id_3` (`section_id_3`)
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_program_student_back`;
CREATE TABLE `adm_tran_program_student_back` (
  `program_student_id` int NOT NULL AUTO_INCREMENT,
  `academic_struct_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `user_id` int NOT NULL COMMENT 'user id which belongs to 2 role',
  `term_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `roll_no` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`program_student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_question`;
CREATE TABLE `adm_tran_question` (
  `question_id` int NOT NULL AUTO_INCREMENT,
  `question_type_id` int DEFAULT NULL,
  `question_type_label_id` int NOT NULL,
  `is_group_question` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `question_txt` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `question_img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `question_hint_txt` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `question_hint_img` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `paragraph_contain_id` int DEFAULT NULL COMMENT 'when paragraph question parent id introduce main description of question ',
  `marks` float(10,2) DEFAULT NULL,
  `remark_search_key_id` int DEFAULT NULL,
  `is_active` enum('on','off','y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `marge_by_db_question_id` int DEFAULT NULL,
  `course_survey_question_id` int DEFAULT NULL,
  `bulk_import_details_id` int DEFAULT NULL,
  PRIMARY KEY (`question_id`),
  KEY `question_type_id` (`question_type_id`),
  KEY `question_type_label_id` (`question_type_label_id`),
  KEY `paragraph_contain_id` (`paragraph_contain_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `marge_by_db_question_id` (`marge_by_db_question_id`),
  KEY `bulk_import_details_id` (`bulk_import_details_id`)
) ENGINE=InnoDB AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_question_btl_tagging`;
CREATE TABLE `adm_tran_question_btl_tagging` (
  `question_btl_tagging_id` int NOT NULL AUTO_INCREMENT,
  `blooms_taxonomy_level_id` int NOT NULL,
  `courses_id` int NOT NULL,
  `question_id` int NOT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_btl_tagging_id`),
  KEY `blooms_taxonomy_level_id` (`blooms_taxonomy_level_id`),
  KEY `courses_id` (`courses_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=810 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_question_co_tagging`;
CREATE TABLE `adm_tran_question_co_tagging` (
  `question_co_tagging_id` int NOT NULL AUTO_INCREMENT,
  `co_id` int NOT NULL,
  `courses_id` int NOT NULL,
  `question_id` int NOT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_co_tagging_id`),
  KEY `co_id` (`co_id`),
  KEY `courses_id` (`courses_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=553 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_question_option`;
CREATE TABLE `adm_tran_question_option` (
  `question_option_id` int NOT NULL AUTO_INCREMENT,
  `option_sequence` int NOT NULL,
  `question_id` int NOT NULL,
  `course_survey_answer_id` int DEFAULT NULL,
  `option_value` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `is_correct` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'off',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `update_by` int DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  PRIMARY KEY (`question_option_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB AUTO_INCREMENT=121 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_question_tagging`;
CREATE TABLE `adm_tran_question_tagging` (
  `question_tagging_id` int NOT NULL AUTO_INCREMENT,
  `courses_id` int NOT NULL,
  `examination_name_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `label-0` int DEFAULT NULL,
  `label-1` int DEFAULT NULL,
  `label-2` int DEFAULT NULL,
  `label-3` int DEFAULT NULL,
  `label-4` int DEFAULT NULL,
  `label-5` int DEFAULT NULL,
  `label-6` int DEFAULT NULL,
  `label-7` int DEFAULT NULL,
  `question_difficulty_id` int NOT NULL,
  `question_categories_id` int DEFAULT NULL,
  `marks` decimal(10,2) DEFAULT NULL,
  `question_id` int NOT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`question_tagging_id`),
  KEY `courses_id` (`courses_id`),
  KEY `examination_name_id` (`examination_name_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `question_difficulty_id` (`question_difficulty_id`),
  KEY `question_categories_id` (`question_categories_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_rapa_schedule`;
CREATE TABLE `adm_tran_rapa_schedule` (
  `rapa_schedule_id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `application_start_on` timestamp NULL DEFAULT NULL,
  `application_end_at` timestamp NULL DEFAULT NULL,
  `exam_start_date` timestamp NULL DEFAULT NULL,
  `exam_end_date` timestamp NULL DEFAULT NULL,
  `portfolia_up_date_on` timestamp NULL DEFAULT NULL,
  `portfolia_cl_date_on` timestamp NULL DEFAULT NULL,
  `sop_up_date_on` timestamp NULL DEFAULT NULL,
  `sop_cl_date_on` timestamp NULL DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`rapa_schedule_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_rapa_schedule_details`;
CREATE TABLE `adm_tran_rapa_schedule_details` (
  `ra_pa_schedule_details_id` int NOT NULL AUTO_INCREMENT,
  `rapa_schedule_id` int NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `rapa_exam_type_id` int NOT NULL,
  `rpa_ra_type` enum('rpa','ra') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'rpa',
  `status` enum('p','g','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'p' COMMENT 'p=pending, g=generated, c=cancel',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`ra_pa_schedule_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_rapa_schedule_details_exam_time`;
CREATE TABLE `adm_tran_rapa_schedule_details_exam_time` (
  `rapa_schedule_details_exam_time_id` int NOT NULL AUTO_INCREMENT,
  `examination_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `start_on` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `end_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`rapa_schedule_details_exam_time_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_rapa_schedule_details_student`;
CREATE TABLE `adm_tran_rapa_schedule_details_student` (
  `rapa_schedule_details_student_id` int NOT NULL AUTO_INCREMENT,
  `ra_pa_schedule_details_id` int NOT NULL,
  `student_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`rapa_schedule_details_student_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_result_details`;
CREATE TABLE `adm_tran_result_details` (
  `result_details_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `examination_id` int NOT NULL,
  `exam_configuration_id` int NOT NULL,
  `examination_configuration_details_id` int NOT NULL,
  `student_id` int NOT NULL,
  `question_id` int NOT NULL,
  `question_type_id` int NOT NULL,
  `answer_status` enum('c','i','p') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `weightage` decimal(10,2) DEFAULT NULL,
  `negative_marks` decimal(10,2) NOT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`result_details_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `examination_id` (`examination_id`),
  KEY `exam_configuration_id` (`exam_configuration_id`),
  KEY `examination_configuration_details_id` (`examination_configuration_details_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `question_type_id` (`question_type_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=152 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_routine`;
CREATE TABLE `adm_tran_routine` (
  `routine_id` int NOT NULL AUTO_INCREMENT,
  `routine_header_id` int DEFAULT NULL,
  `date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `routine_type` enum('on','off') NOT NULL DEFAULT 'off',
  `online_platform` tinyint(1) DEFAULT NULL COMMENT '1=Zoom,2=Teams,3=Custom',
  `routine_categories` enum('Classes','Exams') NOT NULL DEFAULT 'Classes',
  `program_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `user_id` int NOT NULL,
  `class_joining_link` text,
  `location` text NOT NULL,
  `description` varchar(255) NOT NULL,
  `is_conducted` enum('y','n') NOT NULL DEFAULT 'n',
  `category_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  PRIMARY KEY (`routine_id`),
  KEY `routine_header_id` (`routine_header_id`),
  KEY `program_id` (`program_id`),
  KEY `course_id` (`course_id`),
  KEY `user_id` (`user_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_routine_header`;
CREATE TABLE `adm_tran_routine_header` (
  `routine_header_id` int NOT NULL AUTO_INCREMENT,
  `routine_type` enum('on','off') NOT NULL DEFAULT 'on' COMMENT '''on''->online;''of''->''offline''',
  `online_platform` tinyint(1) DEFAULT NULL COMMENT '1=Zoom,2=Teams,3=Custom',
  `routine_categories` enum('Classes','Exams') NOT NULL DEFAULT 'Classes',
  `omp_details_id` int DEFAULT NULL,
  `term_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `course_id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `class_joining_link` text,
  `is_repeat` enum('y','n') NOT NULL DEFAULT 'n',
  `start_date` date NOT NULL,
  `end_date` date DEFAULT NULL,
  `sun` enum('y','n') NOT NULL DEFAULT 'n',
  `mon` enum('y','n') NOT NULL DEFAULT 'n',
  `tue` enum('y','n') NOT NULL DEFAULT 'n',
  `wed` enum('y','n') NOT NULL DEFAULT 'n',
  `thu` enum('y','n') NOT NULL DEFAULT 'n',
  `fri` enum('y','n') NOT NULL DEFAULT 'n',
  `sat` enum('y','n') NOT NULL DEFAULT 'n',
  `start_time` time DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `location` text,
  `description` varchar(255) DEFAULT NULL,
  `param1` varchar(255) DEFAULT NULL,
  `param2` varchar(255) DEFAULT NULL,
  `param3` varchar(255) DEFAULT NULL,
  `param4` varchar(255) DEFAULT NULL,
  `param5` varchar(255) DEFAULT NULL,
  `param6` varchar(255) DEFAULT NULL,
  `param7` varchar(255) DEFAULT NULL,
  `param8` varchar(255) DEFAULT NULL,
  `param9` varchar(255) DEFAULT NULL,
  `param10` varchar(255) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `is_deleted` enum('y','n') NOT NULL DEFAULT 'n',
  `category_id` int DEFAULT NULL,
  PRIMARY KEY (`routine_header_id`),
  KEY `omp_details_id` (`omp_details_id`),
  KEY `term_id` (`term_id`),
  KEY `program_id` (`program_id`),
  KEY `course_id` (`course_id`),
  KEY `user_id` (`user_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_routine_header_section`;
CREATE TABLE `adm_tran_routine_header_section` (
  `routine_header_section_id` int NOT NULL AUTO_INCREMENT,
  `routine_header_id` int NOT NULL,
  `section_id` int NOT NULL,
  `university_program_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  PRIMARY KEY (`routine_header_section_id`)
) ENGINE=InnoDB AUTO_INCREMENT=65 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


DROP TABLE IF EXISTS `adm_tran_rubric`;
CREATE TABLE `adm_tran_rubric` (
  `rubric_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `term_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `tran_gc_marking_scheme_id` int DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `points` decimal(10,2) DEFAULT NULL,
  `description` longtext,
  `announcement_file` varchar(255) DEFAULT NULL,
  `is_rapa` enum('y','n') NOT NULL DEFAULT 'n',
  `rapa_schedule_details_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `gc_marking_scheme_ind_total_custom_marks_id` int DEFAULT NULL,
  `orders` int DEFAULT NULL,
  PRIMARY KEY (`rubric_id`),
  KEY `client_id` (`client_id`),
  KEY `program_id` (`program_id`),
  KEY `term_id` (`term_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `created_by` (`created_by`),
  KEY `is_active` (`is_active`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_schedule_admit_card`;
CREATE TABLE `adm_tran_schedule_admit_card` (
  `schedule_admit_card_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_id` int NOT NULL,
  `registration_no` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `admit_card_number` int NOT NULL,
  `admit_card_no` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_print` enum('1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_dispatch` enum('1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`schedule_admit_card_id`),
  KEY `examination_schedule_id` (`examination_schedule_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_scorm_items`;
CREATE TABLE `adm_tran_scorm_items` (
  `scorm_items_id` int NOT NULL AUTO_INCREMENT,
  `course_content_id` int NOT NULL,
  `item_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `prerequisites` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `objectives` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `resource_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `launch_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `parent_id` int DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`scorm_items_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_scorm_tracking_data`;
CREATE TABLE `adm_tran_scorm_tracking_data` (
  `scorm_tracking_data_id` int NOT NULL AUTO_INCREMENT,
  `course_structure_content_session_id` int NOT NULL,
  `user_id` int NOT NULL,
  `data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `item_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `score` float DEFAULT NULL,
  `progress` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `suspend_data` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `location` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `last_accessed` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`scorm_tracking_data_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_send_application_alert`;
CREATE TABLE `adm_tran_send_application_alert` (
  `send_application_alert_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_application_id` int NOT NULL,
  `send_alert` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `start_date` datetime DEFAULT NULL,
  `end_date` datetime DEFAULT NULL,
  PRIMARY KEY (`send_application_alert_id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_exam_answer_sheet`;
CREATE TABLE `adm_tran_student_exam_answer_sheet` (
  `student_exam_answer_sheet_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `examination_configuration_details_id` int NOT NULL,
  `document_name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`student_exam_answer_sheet_id`) USING BTREE,
  KEY `client_id` (`client_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_exam_answer_sheet_individual_upload`;
CREATE TABLE `adm_tran_student_exam_answer_sheet_individual_upload` (
  `student_exam_answer_sheet_individual_upload_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `examination_configuration_details_id` int NOT NULL,
  `document_name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `document_order` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`student_exam_answer_sheet_individual_upload_id`) USING BTREE,
  KEY `client_id` (`client_id`) USING BTREE,
  KEY `is_active` (`is_active`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination`;
CREATE TABLE `adm_tran_student_examination` (
  `student_examination_id` int NOT NULL AUTO_INCREMENT,
  `examination_configuration_details_id` int DEFAULT NULL,
  `assign_exam_student_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `is_student_answered` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ans1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `desc_ans1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `desc_ans2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `doc_ans1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `doc_ans2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `student_remark` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `teacher_remark` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_examination_id`),
  KEY `examination_configuration_details_id` (`examination_configuration_details_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=310 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination_ai_respone`;
CREATE TABLE `adm_tran_student_examination_ai_respone` (
  `student_examination_ai_respone_id` int NOT NULL AUTO_INCREMENT,
  `student_examination_id` int DEFAULT NULL,
  `coloured_original_ans1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `coloured_predicted_ans1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_examination_ai_respone_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination_final`;
CREATE TABLE `adm_tran_student_examination_final` (
  `student_examination_id` int NOT NULL AUTO_INCREMENT,
  `examination_configuration_details_id` int DEFAULT NULL,
  `assign_exam_student_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `is_student_answered` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ans1` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans2` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans3` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans4` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `ans5` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `desc_ans1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `desc_ans2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `doc_ans1` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `doc_ans2` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `student_remark` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `teacher_remark` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_examination_id`),
  KEY `examination_configuration_details_id` (`examination_configuration_details_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination_matching_option`;
CREATE TABLE `adm_tran_student_examination_matching_option` (
  `student_examination_matching_option_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `question_option_id` int NOT NULL,
  `left_ans_option_id` int DEFAULT NULL,
  `right_ans_option_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_examination_matching_option_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `question_option_id` (`question_option_id`),
  KEY `left_ans_option_id` (`left_ans_option_id`),
  KEY `right_ans_option_id` (`right_ans_option_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination_matching_option_final`;
CREATE TABLE `adm_tran_student_examination_matching_option_final` (
  `student_examination_matching_option_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `question_option_id` int NOT NULL,
  `left_ans_option_id` int DEFAULT NULL,
  `right_ans_option_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`student_examination_matching_option_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `question_option_id` (`question_option_id`),
  KEY `left_ans_option_id` (`left_ans_option_id`),
  KEY `right_ans_option_id` (`right_ans_option_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination_option`;
CREATE TABLE `adm_tran_student_examination_option` (
  `adm_tran_student_examination_option_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `question_option_id` int NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`adm_tran_student_examination_option_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=411 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_examination_option_final`;
CREATE TABLE `adm_tran_student_examination_option_final` (
  `adm_tran_student_examination_option_id` int NOT NULL AUTO_INCREMENT,
  `assign_exam_student_id` int NOT NULL,
  `student_id` int DEFAULT NULL,
  `sequence_number` int NOT NULL,
  `question_id` int NOT NULL,
  `question_option_id` int NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`adm_tran_student_examination_option_id`),
  KEY `assign_exam_student_id` (`assign_exam_student_id`),
  KEY `student_id` (`student_id`),
  KEY `question_id` (`question_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_program_course_application`;
CREATE TABLE `adm_tran_student_program_course_application` (
  `student_program_course_application_id` int NOT NULL AUTO_INCREMENT,
  `program_student_id` int NOT NULL,
  `course_id` int NOT NULL,
  `approved_by` int DEFAULT NULL,
  `status` enum('sa','ra','ac') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'sa' COMMENT 'sa->student application;ra->ready to assing course;ac->assign complete',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_program_course_application_id`),
  KEY `program_student_id` (`program_student_id`),
  KEY `course_id` (`course_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_student_semester_subject_application`;
CREATE TABLE `adm_tran_student_semester_subject_application` (
  `student_semester_subject_application_id` int NOT NULL AUTO_INCREMENT,
  `course_id` int NOT NULL,
  `section_id` int DEFAULT NULL,
  `user_id` int NOT NULL COMMENT 'The user who is belong to 2 role',
  `term_id` int NOT NULL,
  `client_id` int NOT NULL,
  `university_program_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `status` enum('a','r','ap') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'a' COMMENT 'a = Apply, r = Reject, ap = Approved',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_semester_subject_application_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `user_id` (`user_id`),
  KEY `term_id` (`term_id`),
  KEY `is_active` (`is_active`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_tab2`;
CREATE TABLE `adm_tran_tab2` (
  `tab2_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int NOT NULL,
  `registration_no` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `marks_type` enum('t','p','v','i') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 't->theory;p->pactical;v->viva;i->interview',
  `marks` decimal(10,2) NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `ready_for_result` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`tab2_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=75 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_teacher`;
CREATE TABLE `adm_tran_teacher` (
  `teacher_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `name` varchar(50) NOT NULL,
  `code` varchar(20) DEFAULT NULL,
  `email` varchar(30) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `digital_signature` varchar(150) DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `is_same_address` enum('0','1') NOT NULL DEFAULT '0',
  `teacher_type` enum('E','I') NOT NULL DEFAULT 'I' COMMENT 'E-External, I-Internal',
  `institute_name` varchar(50) DEFAULT NULL,
  `subject_id` int DEFAULT NULL,
  `status` enum('n','p','a','r') NOT NULL DEFAULT 'n',
  `remarks` varchar(100) DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`teacher_id`),
  KEY `client_id` (`client_id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `user_id` (`user_id`),
  KEY `subject_id` (`subject_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_teacher_address`;
CREATE TABLE `adm_tran_teacher_address` (
  `teacher_address_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `teacher_id` int NOT NULL,
  `type` enum('P','C') NOT NULL DEFAULT 'P',
  `address1` varchar(255) NOT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `district` varchar(30) DEFAULT NULL,
  `country_id` int DEFAULT NULL,
  `state_id` int DEFAULT NULL,
  `pincode` varchar(10) NOT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`teacher_address_id`),
  KEY `client_id` (`client_id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `country_id` (`country_id`),
  KEY `state_id` (`state_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_teacher_bank`;
CREATE TABLE `adm_tran_teacher_bank` (
  `teacher_bank_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `teacher_id` int NOT NULL,
  `account_no` varchar(30) NOT NULL,
  `account_holder_name` varchar(100) NOT NULL,
  `ifsc_code` varchar(20) NOT NULL,
  `t_mst_bank_id` int NOT NULL,
  `branch_name` varchar(50) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `state_id` int DEFAULT NULL,
  `country_id` int DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`teacher_bank_id`),
  KEY `client_id` (`client_id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `t_mst_bank_id` (`t_mst_bank_id`),
  KEY `state_id` (`state_id`),
  KEY `country_id` (`country_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_teacher_lesson_plan_course`;
CREATE TABLE `adm_tran_teacher_lesson_plan_course` (
  `teacher_lesson_plan_course_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL COMMENT 'only teacher id from user table',
  `mst_courses_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`teacher_lesson_plan_course_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_teacher_lesson_plan_course_session`;
CREATE TABLE `adm_tran_teacher_lesson_plan_course_session` (
  `teacher_lesson_plan_course_session_id` int NOT NULL AUTO_INCREMENT,
  `teacher_lesson_plan_course_id` int NOT NULL,
  `lesson_plan_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`teacher_lesson_plan_course_session_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_temp_ai_face_attendances`;
CREATE TABLE `adm_tran_temp_ai_face_attendances` (
  `temp_ai_face_attendance_id` int NOT NULL AUTO_INCREMENT,
  `class_id` int NOT NULL,
  `box_area` decimal(11,2) DEFAULT NULL,
  `conf_score` decimal(11,2) DEFAULT NULL COMMENT 'The user who is belong to 2 role',
  `ext_img_id` int DEFAULT NULL COMMENT 'user id',
  `ext_img_unique_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL COMMENT 'identification_number',
  `transaction_id` int DEFAULT NULL,
  `is_present` enum('true','false') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'false',
  `recognized` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `unrecognized` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`temp_ai_face_attendance_id`),
  KEY `class_id` (`class_id`),
  KEY `ext_img_id` (`ext_img_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_temp_routine`;
CREATE TABLE `adm_tran_temp_routine` (
  `routine_id` int NOT NULL AUTO_INCREMENT,
  `routine_header_id` int DEFAULT NULL,
  `date` date NOT NULL,
  `start_time` time DEFAULT NULL,
  `end_time` time DEFAULT NULL,
  `routine_type` enum('on','off') NOT NULL DEFAULT 'off',
  `online_platform` tinyint(1) DEFAULT NULL COMMENT '1=Zoom,2=Teams,3=Custom',
  `routine_categories` enum('Classes','Exams') NOT NULL DEFAULT 'Classes',
  `program_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `user_id` int NOT NULL,
  `class_joining_link` text,
  `location` text NOT NULL,
  `description` varchar(255) NOT NULL,
  `is_conducted` enum('y','n') NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  PRIMARY KEY (`routine_id`),
  KEY `routine_header_id` (`routine_header_id`),
  KEY `program_id` (`program_id`),
  KEY `course_id` (`course_id`),
  KEY `user_id` (`user_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=245 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_tran_term_sell_program`;
CREATE TABLE `adm_tran_term_sell_program` (
  `term_sell_program_id` int NOT NULL AUTO_INCREMENT,
  `term_id` int NOT NULL,
  `university_program_id` int NOT NULL,
  `client_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`term_sell_program_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=104 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_venu_selection_temp`;
CREATE TABLE `adm_tran_venu_selection_temp` (
  `venu_selection_temp_id` int NOT NULL AUTO_INCREMENT,
  `examination_schedule_details_id` int NOT NULL,
  `exam_schedule_venue_id` int NOT NULL,
  `examination_schedule_applicnt_course_id` int NOT NULL,
  `transaction_id` int NOT NULL,
  `is_auto_add_other_unallocated_paper` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `oparation_value` enum('a','r') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'a',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`venu_selection_temp_id`),
  KEY `examination_schedule_details_id` (`examination_schedule_details_id`),
  KEY `exam_schedule_venue_id` (`exam_schedule_venue_id`),
  KEY `examination_schedule_applicnt_course_id` (`examination_schedule_applicnt_course_id`),
  KEY `transaction_id` (`transaction_id`)
) ENGINE=InnoDB AUTO_INCREMENT=332 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_tran_venue`;
CREATE TABLE `adm_tran_venue` (
  `venue_id` int unsigned NOT NULL AUTO_INCREMENT,
  `account_struct_id` int DEFAULT NULL,
  `code` varchar(30) NOT NULL,
  `code_numeric` varchar(20) DEFAULT NULL,
  `name` varchar(100) DEFAULT NULL,
  `is_default_venue` enum('y','n') NOT NULL DEFAULT 'n',
  `total_capacity` varchar(50) NOT NULL,
  `actual_capacity` varchar(50) DEFAULT NULL,
  `contact_person` varchar(50) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `altenative_phone` varchar(20) DEFAULT NULL,
  `email` varchar(50) DEFAULT NULL,
  `alternative_email` varchar(50) DEFAULT NULL,
  `camera_id` int DEFAULT NULL,
  `rfid_id` int DEFAULT NULL,
  `country` varchar(4) DEFAULT NULL,
  `state_id` int DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `district_id` int DEFAULT NULL,
  `address_1` varchar(100) DEFAULT NULL,
  `address_2` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `is_active` enum('y','n') DEFAULT 'y',
  `created_by` int unsigned DEFAULT NULL,
  `updated_by` int unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`venue_id`),
  KEY `account_struct_id` (`account_struct_id`),
  KEY `camera_id` (`camera_id`),
  KEY `rfid_id` (`rfid_id`),
  KEY `state_id` (`state_id`),
  KEY `district_id` (`district_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb3;


DROP TABLE IF EXISTS `adm_trn_academic_structure_user_role`;
CREATE TABLE `adm_trn_academic_structure_user_role` (
  `academic_structure_user_role_id` int NOT NULL AUTO_INCREMENT,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int NOT NULL,
  `user_id` int NOT NULL,
  `role_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`academic_structure_user_role_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `user_id` (`user_id`),
  KEY `role_id` (`role_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=253 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_announcements_users`;
CREATE TABLE `adm_trn_announcements_users` (
  `announcements_users_id` int NOT NULL AUTO_INCREMENT,
  `announcements_id` int NOT NULL,
  `user_id` int NOT NULL,
  `total_seen` int DEFAULT NULL,
  `is_seen` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=>not seen,y=>seen',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`announcements_users_id`),
  KEY `notification_header_id` (`announcements_id`),
  KEY `client_id` (`client_id`),
  KEY `user_id` (`user_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_api_import_validation_ind_status`;
CREATE TABLE `adm_trn_api_import_validation_ind_status` (
  `api_import_validation_ind_status_id` int NOT NULL AUTO_INCREMENT,
  `field_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=success,y=fail',
  `api_import_details_id` int DEFAULT NULL,
  `fieldvalidation_id` int DEFAULT NULL,
  PRIMARY KEY (`api_import_validation_ind_status_id`),
  KEY `fieldvalidation_id` (`api_import_validation_ind_status_id`),
  KEY `fieldvalidation_id_2` (`api_import_validation_ind_status_id`),
  KEY `bulk_import_details_id` (`api_import_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_bulk_import_validation`;
CREATE TABLE `adm_trn_bulk_import_validation` (
  `fieldvalidation_id` int NOT NULL AUTO_INCREMENT,
  `rule_id` int NOT NULL,
  `module_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `field_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=ignore,y=apply',
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`fieldvalidation_id`),
  KEY `fieldvalidation_id` (`fieldvalidation_id`),
  KEY `fieldvalidation_id_2` (`fieldvalidation_id`),
  KEY `rule_id` (`rule_id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_bulk_import_validation_ind_status`;
CREATE TABLE `adm_trn_bulk_import_validation_ind_status` (
  `bulk_import_validation_ind_status_id` int NOT NULL AUTO_INCREMENT,
  `field_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `status` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=success,y=fail',
  `bulk_import_details_id` int DEFAULT NULL,
  `fieldvalidation_id` int DEFAULT NULL,
  PRIMARY KEY (`bulk_import_validation_ind_status_id`),
  KEY `fieldvalidation_id` (`bulk_import_validation_ind_status_id`),
  KEY `fieldvalidation_id_2` (`bulk_import_validation_ind_status_id`),
  KEY `bulk_import_details_id` (`bulk_import_details_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_client_package`;
CREATE TABLE `adm_trn_client_package` (
  `client_package_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) DEFAULT NULL,
  `package_id` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int NOT NULL,
  PRIMARY KEY (`client_package_id`),
  KEY `client_id` (`client_id`),
  KEY `package_id` (`package_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=MyISAM AUTO_INCREMENT=112 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_trn_client_role`;
CREATE TABLE `adm_trn_client_role` (
  `client_role_id` int NOT NULL AUTO_INCREMENT,
  `role_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `spatie_unique_name` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`client_role_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_course_page`;
CREATE TABLE `adm_trn_course_page` (
  `course_page_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_id` int NOT NULL,
  `term_id` int DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `content` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `publish_on` date DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_page_id`),
  KEY `client_id` (`client_id`),
  KEY `course_id` (`course_id`),
  KEY `term_id` (`term_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_course_section_unprogram`;
CREATE TABLE `adm_trn_course_section_unprogram` (
  `course_section_unprogram_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_id` int NOT NULL,
  `section_id` int NOT NULL,
  `term_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_section_unprogram_id`),
  KEY `client_id` (`client_id`),
  KEY `course_id` (`course_id`),
  KEY `section_id` (`section_id`),
  KEY `term_id` (`term_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_course_user`;
CREATE TABLE `adm_trn_course_user` (
  `course_user_id` int NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `course_id` int NOT NULL,
  `section_id` int NOT NULL,
  `term_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `is_marking_scheme_final_submit` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_marking_scheme_approve_by_admin` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`course_user_id`),
  KEY `client_id` (`client_id`),
  KEY `course_id` (`course_id`),
  KEY `user_id` (`user_id`),
  KEY `section_id` (`section_id`),
  KEY `term_id` (`term_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=92 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_employee_details`;
CREATE TABLE `adm_trn_employee_details` (
  `employee_details_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `employee_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `availability` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`employee_details_id`),
  KEY `user_id` (`user_id`),
  KEY `employee_id` (`employee_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_library_integrate_question`;
CREATE TABLE `adm_trn_library_integrate_question` (
  `library_integrate_question_id` int NOT NULL AUTO_INCREMENT,
  `library_id` int NOT NULL,
  `question_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('on','off') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'on',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`library_integrate_question_id`),
  KEY `library_id` (`library_id`),
  KEY `question_id` (`question_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_notification_attachments`;
CREATE TABLE `adm_trn_notification_attachments` (
  `notification_attachment_id` int NOT NULL AUTO_INCREMENT,
  `notification_message_id` int NOT NULL,
  `attachemnt_type` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`notification_attachment_id`),
  KEY `notification_message_id` (`notification_message_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_notification_headers`;
CREATE TABLE `adm_trn_notification_headers` (
  `notification_header_id` int NOT NULL AUTO_INCREMENT,
  `user_type` enum('a','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'a' COMMENT 'a=>all,s=>specific',
  `is_sent` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `send_date_time` timestamp NULL DEFAULT NULL,
  `time_zone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `platform` enum('e','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 's' COMMENT 'e=>Email,s=>Inside Application (System)',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`notification_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_notification_ind_entities`;
CREATE TABLE `adm_trn_notification_ind_entities` (
  `notification_ind_entity_id` int NOT NULL AUTO_INCREMENT,
  `notification_header_id` int NOT NULL,
  `module` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_staff` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_teacher` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_student` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `role_id` int DEFAULT NULL,
  `term_id` int DEFAULT NULL,
  `courses_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `account_structure_id` int DEFAULT NULL,
  `is_specific_role` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`notification_ind_entity_id`),
  KEY `notification_header_id` (`notification_header_id`),
  KEY `role_id` (`role_id`),
  KEY `term_id` (`term_id`),
  KEY `courses_id` (`courses_id`),
  KEY `section_id` (`section_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `program_id` (`program_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_notification_messages`;
CREATE TABLE `adm_trn_notification_messages` (
  `notification_message_id` int NOT NULL AUTO_INCREMENT,
  `notification_header_id` int NOT NULL,
  `msg_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `msg_body` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`notification_message_id`),
  KEY `notification_header_id` (`notification_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_notification_selective_mails`;
CREATE TABLE `adm_trn_notification_selective_mails` (
  `notification_selective_mail_id` int NOT NULL AUTO_INCREMENT,
  `notification_header_id` int NOT NULL,
  `email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`notification_selective_mail_id`),
  KEY `notification_header_id` (`notification_header_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_notification_users`;
CREATE TABLE `adm_trn_notification_users` (
  `notification_user_id` int NOT NULL AUTO_INCREMENT,
  `notification_header_id` int NOT NULL,
  `user_id` int NOT NULL,
  `total_seen` int DEFAULT NULL,
  `is_seen` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n' COMMENT 'n=>not seen,y=>seen',
  `is_sent` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`notification_user_id`),
  KEY `notification_header_id` (`notification_header_id`),
  KEY `client_id` (`client_id`),
  KEY `user_id` (`user_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=25686 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_program_user`;
CREATE TABLE `adm_trn_program_user` (
  `program_user_id` int NOT NULL AUTO_INCREMENT,
  `program_id` int NOT NULL,
  `term_id` int DEFAULT NULL,
  `user_id` int NOT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`program_user_id`),
  KEY `program_id` (`program_id`),
  KEY `term_id` (`term_id`),
  KEY `user_id` (`user_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_student_attendence`;
CREATE TABLE `adm_trn_student_attendence` (
  `student_attendence_id` int NOT NULL AUTO_INCREMENT,
  `student_id` int NOT NULL,
  `routine_id` int NOT NULL,
  `attendence_type` enum('0','1') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0' COMMENT '''1''->''prasent'',''0''-''absent''',
  `teacher_id` int NOT NULL,
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`student_attendence_id`),
  KEY `student_id` (`student_id`),
  KEY `routine_id` (`routine_id`),
  KEY `teacher_id` (`teacher_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_temp_copy_content`;
CREATE TABLE `adm_trn_temp_copy_content` (
  `temp_copy_content_id` int NOT NULL AUTO_INCREMENT,
  `course_structure_content_session_id` int NOT NULL,
  `user_id` int NOT NULL,
  `action` enum('c','m') NOT NULL DEFAULT 'c' COMMENT 'c=Copy,m=Move',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`temp_copy_content_id`),
  KEY `course_structure_content_session_id` (`course_structure_content_session_id`),
  KEY `user_id` (`user_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_trn_temp_student_program_swap`;
CREATE TABLE `adm_trn_temp_student_program_swap` (
  `temp_student_program_swap_id` int NOT NULL AUTO_INCREMENT,
  `term_id` int DEFAULT NULL,
  `university_program_id` int DEFAULT NULL,
  `program_student_id` int DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `section_id` int DEFAULT NULL,
  `client_id` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`temp_student_program_swap_id`),
  KEY `term_id` (`temp_student_program_swap_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_temp_student_registrations`;
CREATE TABLE `adm_trn_temp_student_registrations` (
  `temp_student_registration_id` int NOT NULL AUTO_INCREMENT,
  `university_program_id` int NOT NULL COMMENT 'program_id',
  `program_student_id` int NOT NULL COMMENT 'student id',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`temp_student_registration_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `program_student_id` (`program_student_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_trn_term`;
CREATE TABLE `adm_trn_term` (
  `term_id` int NOT NULL AUTO_INCREMENT,
  `ordering_key` int DEFAULT NULL,
  `academic_group_id` int NOT NULL,
  `academic_struct_id` int NOT NULL,
  `term_serial_id` int NOT NULL,
  `term_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `semester_type_id` int NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `client_id` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `term_type` enum('a','ac') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'a' COMMENT '''a''->admission;''ac''->academic',
  `is_admission` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `erp_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`term_id`),
  KEY `term_id` (`term_id`),
  KEY `ordering_key` (`ordering_key`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `term_serial_id` (`term_serial_id`),
  KEY `semester_type_id` (`semester_type_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_trn_term_program`;
CREATE TABLE `adm_trn_term_program` (
  `erm_program_id` int NOT NULL AUTO_INCREMENT,
  `program_id` int NOT NULL,
  `academic_group_id` int NOT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`erm_program_id`),
  KEY `program_id` (`program_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `adm_user_generate_id`;
CREATE TABLE `adm_user_generate_id` (
  `id` int NOT NULL AUTO_INCREMENT,
  `last_student_id` int NOT NULL,
  `student_id_prefix` varchar(10) NOT NULL,
  `last_user_id` int NOT NULL,
  `is_active` enum('y','n') NOT NULL DEFAULT 'y',
  PRIMARY KEY (`id`),
  KEY `last_student_id` (`last_student_id`),
  KEY `last_user_id` (`last_user_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=latin1;


DROP TABLE IF EXISTS `adm_user_semester`;
CREATE TABLE `adm_user_semester` (
  `user_semester_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `program_id` int DEFAULT NULL,
  `term_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  PRIMARY KEY (`user_semester_id`),
  KEY `client_id` (`client_id`),
  KEY `user_id` (`user_id`),
  KEY `term_id` (`term_id`),
  KEY `program_id` (`program_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `aiauth_clients`;
CREATE TABLE `aiauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `domain` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `client_id` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `api_key` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facerecog_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `allcities`;
CREATE TABLE `allcities` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `state_id` int NOT NULL,
  `pincode` int DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `state_id` (`state_id`)
) ENGINE=InnoDB AUTO_INCREMENT=48357 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `allcountry`;
CREATE TABLE `allcountry` (
  `id` int NOT NULL AUTO_INCREMENT,
  `iso` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nicename` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `iso3` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numcode` smallint DEFAULT NULL,
  `phonecode` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=248 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `allstates`;
CREATE TABLE `allstates` (
  `id` int NOT NULL,
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_id` int NOT NULL DEFAULT '1',
  KEY `country_id` (`country_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `batch`;
CREATE TABLE `batch` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `detail` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `academic_group_id` int NOT NULL,
  `academic_struct_id` int NOT NULL,
  `start_datetime` timestamp NULL DEFAULT NULL,
  `end_datetime` timestamp NULL DEFAULT NULL,
  `term_type_id` int NOT NULL,
  `duration` int NOT NULL,
  `price` double DEFAULT NULL,
  `type` tinyint(1) NOT NULL DEFAULT '0',
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '0',
  `featured` tinyint(1) NOT NULL DEFAULT '1',
  `preview_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `allowed_users` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `allowed_courses` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `allowed_bundles` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `created_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `term_type_id` (`term_type_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `ch_favorites`;
CREATE TABLE `ch_favorites` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint NOT NULL,
  `favorite_id` bigint NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `favorite_id` (`favorite_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `ch_messages`;
CREATE TABLE `ch_messages` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `from_id` bigint NOT NULL,
  `to_id` bigint NOT NULL,
  `body` varchar(5000) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `attachment` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seen` tinyint(1) NOT NULL DEFAULT '0',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `from_id` (`from_id`),
  KEY `to_id` (`to_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `cities`;
CREATE TABLE `cities` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_id` int NOT NULL,
  `state_id` int NOT NULL,
  `pincode` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `country_id` (`country_id`),
  KEY `state_id` (`state_id`)
) ENGINE=InnoDB AUTO_INCREMENT=431 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `color_options`;
CREATE TABLE `color_options` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `blue_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `red_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `grey_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `light_grey_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `black_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `white_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dark_red_bg` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `black_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `light_grey_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dark_grey_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `red_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `blue_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dark_blue_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `white_text` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_bg_one` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_bg_two` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_reverse_bg_one` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_reverse_bg_two` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_about_bg_one` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_about_bg_two` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_about_bluebg_one` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_about_bluebg_two` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_career_bg_one` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linear_career_bg_two` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `countries`;
CREATE TABLE `countries` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `country_id` int DEFAULT NULL,
  `iso` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nicename` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `iso3` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numcode` smallint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `country_id` (`country_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `mst_courses_id` int NOT NULL,
  `is_elective_course` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_student_assign_semester_split` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `course_type_id` int DEFAULT NULL,
  `award_id` int DEFAULT NULL,
  `term_id` int NOT NULL,
  `program_id` int NOT NULL,
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `academic_struct_id` int NOT NULL,
  `course_template_header_id` int NOT NULL,
  `subcategory_id` int DEFAULT NULL,
  `childcategory_id` int DEFAULT NULL,
  `language_id` int NOT NULL DEFAULT '1',
  `course_code` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `short_detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `course_credits` int DEFAULT NULL,
  `requirement` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `price` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `discount_price` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `day` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `video` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `featured` enum('1','0') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slug` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `status` enum('1','0') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `preview_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `video_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `preview_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `type` enum('1','0') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `duration_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'm',
  `l` float(10,2) DEFAULT NULL,
  `p` float(10,2) DEFAULT NULL,
  `t` float(10,2) DEFAULT NULL,
  `instructor_revenue` int DEFAULT NULL,
  `involvement_request` tinyint(1) NOT NULL DEFAULT '0',
  `refund_policy_id` int DEFAULT NULL,
  `level_tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `assignment_enable` tinyint(1) NOT NULL DEFAULT '1',
  `appointment_enable` tinyint(1) NOT NULL DEFAULT '1',
  `certificate_enable` tinyint(1) NOT NULL DEFAULT '1',
  `course_tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `reject_txt` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `contain_seperation` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  PRIMARY KEY (`id`),
  KEY `mst_courses_id` (`mst_courses_id`),
  KEY `course_type_id` (`course_type_id`),
  KEY `award_id` (`award_id`),
  KEY `term_id` (`term_id`),
  KEY `program_id` (`program_id`),
  KEY `client_id` (`client_id`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `course_template_header_id` (`course_template_header_id`),
  KEY `subcategory_id` (`subcategory_id`),
  KEY `childcategory_id` (`childcategory_id`),
  KEY `language_id` (`language_id`),
  KEY `refund_policy_id` (`refund_policy_id`),
  KEY `is_active` (`is_active`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `currencies`;
CREATE TABLE `currencies` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `icon` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `currency` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `default` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `languages`;
CREATE TABLE `languages` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `local` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `def` tinyint DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `load_testing`;
CREATE TABLE `load_testing` (
  `load_testing_id` int NOT NULL AUTO_INCREMENT,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int DEFAULT '1',
  PRIMARY KEY (`load_testing_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `master_setup_header`;
CREATE TABLE `master_setup_header` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `empty_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `empty_subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `empty_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `master_setup_group_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `has_details` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ordering` int DEFAULT '0',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `master_setup_header__backup_25_03_2025`;
CREATE TABLE `master_setup_header__backup_25_03_2025` (
  `id` int NOT NULL AUTO_INCREMENT,
  `code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `empty_title` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `empty_subtitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `empty_image` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `master_setup_group_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `model_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `has_details` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `ordering` int DEFAULT '0',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `master_setup_header_group`;
CREATE TABLE `master_setup_header_group` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `group_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `ordering` int NOT NULL DEFAULT '0',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=114 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  KEY `model_id` (`model_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_access_tokens`;
CREATE TABLE `oauth_access_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `client_id` bigint unsigned NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime DEFAULT NULL,
  KEY `client_id` (`client_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_auth_codes`;
CREATE TABLE `oauth_auth_codes` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `client_id` bigint unsigned NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `scopes` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  KEY `user_id` (`user_id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_clients`;
CREATE TABLE `oauth_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `secret` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reciver_secret` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reciever` enum('central','others') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Domain Type',
  `receiver_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `redirect` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `personal_access_client` tinyint(1) NOT NULL,
  `password_client` tinyint(1) NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `type` enum('d','s','r') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'd' COMMENT 'd = default, s = sender, r = receiver',
  `user_type` enum('s','t','e','a','d') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'd' COMMENT 's=student, t=teacher, e=employee, a=admin, d=default',
  `app_type` enum('sso','rest_api') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Type of application',
  `android_version_name` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `android_version_code` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `android_force_update` enum('true','false') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'false',
  `android_force_logout` enum('true','false') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'false',
  `ios_version_name` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ios_version_code` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ios_force_update` enum('true','false') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'false',
  `ios_force_logout` enum('true','false') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'false',
  `lms_client_id` int DEFAULT NULL,
  `lms_client_code` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `oauth_clients_user_id_index` (`user_id`),
  KEY `user_id` (`user_id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_personal_access_clients`;
CREATE TABLE `oauth_personal_access_clients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `client_id` bigint unsigned NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `oauth_refresh_tokens`;
CREATE TABLE `oauth_refresh_tokens` (
  `id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `access_token_id` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `revoked` tinyint(1) NOT NULL,
  `expires_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `email` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `token` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00' ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `guard_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_id` int DEFAULT NULL,
  `parents_id` int NOT NULL,
  `spacial_case` enum('y','n') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `is_last_node` enum('y','n') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `ordering` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=754 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `permissions_old`;
CREATE TABLE `permissions_old` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `label_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `module_id` int DEFAULT NULL,
  `parents_id` int NOT NULL,
  `spacial_case` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `is_last_node` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `ordering` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`) USING BTREE,
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`) USING BTREE
) ENGINE=InnoDB AUTO_INCREMENT=608 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `proc_mst_action`;
CREATE TABLE `proc_mst_action` (
  `action_id` int NOT NULL AUTO_INCREMENT,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_need_to_process` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`action_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `proc_mst_respone_value`;
CREATE TABLE `proc_mst_respone_value` (
  `respone_value_id` int NOT NULL AUTO_INCREMENT,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_need_to_process` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`respone_value_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `proc_tran_api_response`;
CREATE TABLE `proc_tran_api_response` (
  `api_response_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `exam_id` int NOT NULL,
  `profile_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `verification_details` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `frame_count` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `time_stamp` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `human_count` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `head_position` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `iris_position` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `fps` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `conclusion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `is_convert_in_lms` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`api_response_id`),
  KEY `user_id` (`user_id`),
  KEY `exam_id` (`exam_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `proc_tran_compare`;
CREATE TABLE `proc_tran_compare` (
  `proc_tran_compare_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `source_img` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `target_img` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`proc_tran_compare_id`) USING BTREE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `proc_tran_lms_response_process_value`;
CREATE TABLE `proc_tran_lms_response_process_value` (
  `lms_response_process_value_id` int NOT NULL AUTO_INCREMENT,
  `respone_value_id` int NOT NULL,
  `api_response_id` int NOT NULL,
  `value` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `already_row_has_used` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`lms_response_process_value_id`),
  KEY `respone_value_id` (`respone_value_id`),
  KEY `api_response_id` (`api_response_id`),
  KEY `client_id` (`client_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`),
  CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `dependent_role_id` int DEFAULT NULL,
  `show_partial_data` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `detail` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `system_create` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_role_id` int DEFAULT NULL,
  `is_dafult_student_role` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `student_specific` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_teacher_spacific` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `is_hidden` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'n',
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`),
  KEY `dependent_role_id` (`dependent_role_id`),
  KEY `client_role_id` (`client_role_id`),
  KEY `client_id` (`client_id`),
  KEY `is_active` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=300 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `settings`;
CREATE TABLE `settings` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `project_title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_dimension` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bg_banner` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bg_banner_dimension` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `favicon_dimension` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_logomark_dimension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_logo_2_dimension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_full_logo_dimension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_fav_icon_dimension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_mobile_logo_dimension` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cpy_txt` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `logo_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rightclick` tinyint(1) NOT NULL DEFAULT '1',
  `inspect` tinyint(1) NOT NULL DEFAULT '1',
  `meta_data_desc` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_data_keyword` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_ana` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fb_pixel` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fb_login_enable` tinyint(1) DEFAULT NULL,
  `google_login_enable` tinyint(1) DEFAULT NULL,
  `microsoft_login` int DEFAULT NULL COMMENT '1=enable',
  `gitlab_login_enable` tinyint(1) DEFAULT NULL,
  `stripe_enable` tinyint(1) DEFAULT NULL,
  `instamojo_enable` tinyint(1) DEFAULT NULL,
  `paypal_enable` tinyint(1) DEFAULT NULL,
  `paytm_enable` tinyint(1) DEFAULT NULL,
  `braintree_enable` tinyint(1) DEFAULT NULL,
  `razorpay_enable` tinyint(1) DEFAULT NULL,
  `paystack_enable` tinyint(1) DEFAULT NULL,
  `w_email_enable` tinyint(1) DEFAULT NULL,
  `verify_enable` tinyint(1) NOT NULL DEFAULT '0',
  `wel_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `default_address` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `default_phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instructor_enable` tinyint(1) DEFAULT NULL,
  `debug_enable` tinyint(1) NOT NULL DEFAULT '1',
  `cat_enable` int NOT NULL DEFAULT '0',
  `feature_amount` int DEFAULT NULL,
  `preloader_enable` tinyint(1) DEFAULT '1',
  `zoom_enable` int DEFAULT '0',
  `amazon_enable` tinyint(1) DEFAULT '0',
  `captcha_enable` tinyint(1) DEFAULT '0',
  `bbl_enable` tinyint(1) NOT NULL DEFAULT '0',
  `map_lat` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_long` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `map_enable` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'map',
  `contact_image` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile_enable` tinyint(1) NOT NULL DEFAULT '0',
  `promo_enable` tinyint(1) NOT NULL DEFAULT '0',
  `promo_text` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `promo_link` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_enable` tinyint(1) NOT NULL DEFAULT '0',
  `map_api` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_enable` tinyint(1) NOT NULL DEFAULT '0',
  `aws_enable` tinyint(1) DEFAULT '0',
  `certificate_enable` tinyint(1) NOT NULL DEFAULT '1',
  `device_control` tinyint(1) NOT NULL DEFAULT '0',
  `ipblock_enable` tinyint(1) NOT NULL DEFAULT '0',
  `ipblock` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `assignment_enable` tinyint(1) DEFAULT '0',
  `appointment_enable` tinyint(1) DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `hide_identity` tinyint(1) NOT NULL DEFAULT '0',
  `footer_logo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_logo_dimension` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_logo_inside_login` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `footer_logo_inside_login_dimension` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_footer_logo_inside` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'y',
  `enable_omise` int NOT NULL DEFAULT '0',
  `enable_payu` int NOT NULL DEFAULT '0',
  `enable_moli` int NOT NULL DEFAULT '0',
  `enable_cashfree` int NOT NULL DEFAULT '0',
  `enable_skrill` int NOT NULL DEFAULT '0',
  `enable_rave` int NOT NULL DEFAULT '0',
  `preloader_logo` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `chat_bubble` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `wapp_phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wapp_popup_msg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `wapp_title` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `wapp_position` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wapp_color` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `wapp_enable` tinyint(1) NOT NULL DEFAULT '0',
  `enable_payhere` tinyint(1) NOT NULL DEFAULT '0',
  `app_download` tinyint(1) NOT NULL DEFAULT '0',
  `app_link` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `play_download` tinyint(1) NOT NULL DEFAULT '0',
  `play_link` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `iyzico_enable` tinyint(1) NOT NULL DEFAULT '0',
  `course_hover` tinyint(1) NOT NULL DEFAULT '1',
  `ssl_enable` tinyint(1) NOT NULL DEFAULT '0',
  `currency_swipe` tinyint(1) NOT NULL DEFAULT '1',
  `attandance_enable` tinyint(1) NOT NULL DEFAULT '0',
  `youtube_enable` tinyint(1) NOT NULL DEFAULT '0',
  `vimeo_enable` tinyint(1) NOT NULL DEFAULT '0',
  `aamarpay_enable` tinyint(1) NOT NULL DEFAULT '0',
  `activity_enable` tinyint(1) NOT NULL DEFAULT '0',
  `twilio_enable` tinyint(1) NOT NULL DEFAULT '0',
  `plan_enable` tinyint(1) NOT NULL DEFAULT '0',
  `googlemeet_enable` tinyint(1) NOT NULL DEFAULT '0',
  `cookie_enable` tinyint(1) NOT NULL DEFAULT '1',
  `jitsimeet_enable` tinyint(1) NOT NULL DEFAULT '1',
  `payflexi_enable` tinyint(1) NOT NULL DEFAULT '0',
  `restrickted_delete` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `number_of_specialization_course` int DEFAULT NULL,
  `maintenance_mode` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'n',
  `start_time` datetime DEFAULT NULL,
  `end_at` datetime DEFAULT NULL,
  `support_email` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `support_phone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aws_bucket` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `aws_url` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `aws_ai_bucket` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aws_ai_url` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aws_sub_bucket` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `shedule_paper_allot_hod`;
CREATE TABLE `shedule_paper_allot_hod` (
  `shedule_paper_allot_hod_id` int NOT NULL AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `examination_schedule_details_id` int NOT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `is_active` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'y',
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  PRIMARY KEY (`shedule_paper_allot_hod_id`)
) ENGINE=InnoDB AUTO_INCREMENT=22 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `states`;
CREATE TABLE `states` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `state_id` int DEFAULT NULL,
  `name` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `country_id` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `state_id` (`state_id`),
  KEY `country_id` (`country_id`)
) ENGINE=InnoDB AUTO_INCREMENT=42 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `temp_adm_tran_term_up_program_semester`;
CREATE TABLE `temp_adm_tran_term_up_program_semester` (
  `term_up_program_semester_id` int NOT NULL AUTO_INCREMENT,
  `term_id` int NOT NULL,
  `rand_number` int NOT NULL,
  `university_program_id` int NOT NULL,
  `program_id` int DEFAULT NULL,
  `client_id` int NOT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_by` int NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_by` int DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`term_up_program_semester_id`),
  KEY `client_id` (`client_id`),
  KEY `university_program_id` (`university_program_id`),
  KEY `program_id` (`program_id`),
  KEY `created_by` (`created_by`),
  KEY `updated_by` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `identification_number` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `fname` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mname` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lname` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `full_name` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `doa` date DEFAULT NULL,
  `mobile` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `personal_email` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `married_status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country_id` int unsigned DEFAULT NULL,
  `state_id` int unsigned DEFAULT NULL,
  `city_id` int unsigned DEFAULT NULL,
  `pin_code` int DEFAULT NULL,
  `raddress` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rcountry_id` int DEFAULT NULL,
  `rstate_id` int DEFAULT NULL,
  `rcity_id` int DEFAULT NULL,
  `rpin_code` int DEFAULT NULL,
  `gender_id` int DEFAULT NULL,
  `gender` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `first_login` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'y',
  `is_default_password_update` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `verified` tinyint(1) NOT NULL,
  `user_img` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_img_sync_with_ai` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `sync_to_parent` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `role` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_type` enum('op','t','s','c') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'op' COMMENT 'op->ops,t->teacher,s->student,c->client',
  `suppot_user_type` enum('c') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `my_cto` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'CTO assigned to this user',
  `email_verified_at` datetime DEFAULT NULL,
  `detail` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `braintree_id` int NOT NULL,
  `fb_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_url` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `prefer_pay_method` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paypal_email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `paytm_mobile` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_acc_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_acc_no` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ifsc_code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bank_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `amazon_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `updated_by` int DEFAULT NULL,
  `zoom_email` varchar(200) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `jwt_token` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `gitlab_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google2fa_secret` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `google2fa_enable` tinyint(1) NOT NULL DEFAULT '0',
  `is_deleted` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `client_id` int DEFAULT NULL,
  `erp_id` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_role` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `academic_struct_id` int DEFAULT NULL,
  `last_login_auth_struct` int DEFAULT NULL,
  `academic_group_id` int DEFAULT NULL,
  `access_to_academic_struct_id` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_login_auth_group` int DEFAULT NULL,
  `bulk_data_transfer_lock` int DEFAULT NULL,
  `availability` int DEFAULT NULL,
  `messenger_color` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_status` tinyint(1) NOT NULL DEFAULT '0',
  `is_student_view` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `student_view_id` int DEFAULT NULL,
  `employee_id` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `has_onboarding_mail_sent` enum('y','n') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'n',
  `last_login_role_mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `last_login_auth_struct_mobile` int DEFAULT NULL,
  `access_to_academic_struct_id_mobile` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_type_mobile` enum('op','t','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secret_key` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `lms_sso_authkey` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lms_sso_authkey_created` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `client_id` (`client_id`),
  KEY `country_id` (`country_id`),
  KEY `state_id` (`state_id`),
  KEY `city_id` (`city_id`),
  KEY `rcountry_id` (`rcountry_id`),
  KEY `rstate_id` (`rstate_id`),
  KEY `rcity_id` (`rcity_id`),
  KEY `gender_id` (`gender_id`),
  KEY `braintree_id` (`braintree_id`),
  KEY `facebook_id` (`facebook_id`),
  KEY `google_id` (`google_id`),
  KEY `amazon_id` (`amazon_id`),
  KEY `updated_by` (`updated_by`),
  KEY `gitlab_id` (`gitlab_id`),
  KEY `linkedin_id` (`linkedin_id`),
  KEY `twitter_id` (`twitter_id`),
  KEY `academic_struct_id` (`academic_struct_id`),
  KEY `last_login_auth_struct` (`last_login_auth_struct`),
  KEY `academic_group_id` (`academic_group_id`),
  KEY `last_login_auth_group` (`last_login_auth_group`),
  KEY `active_status` (`active_status`),
  KEY `student_view_id` (`student_view_id`),
  KEY `last_login_auth_struct_mobile` (`last_login_auth_struct_mobile`)
) ENGINE=InnoDB AUTO_INCREMENT=5761 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2025-08-17 05:48:23
