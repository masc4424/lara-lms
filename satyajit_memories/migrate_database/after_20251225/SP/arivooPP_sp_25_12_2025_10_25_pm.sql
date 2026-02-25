-- Adminer 4.8.1 MySQL 8.0.44-0ubuntu0.22.04.1 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DELIMITER ;;

DROP PROCEDURE IF EXISTS `active_course_grade_book_info`;;
CREATE PROCEDURE `active_course_grade_book_info`(IN `var_active_course_id` INT, IN `var_section_id` INT)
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
    c.id as course_id,
    mc.tran_gc_marking_scheme_id,
    mc.nevigate_type,
    mc.examination_name_id,
    mc.custom_name,
    mc.custom_nevigate_id,
    mc.weightage
    
FROM
    `adm_gc_marking_scheme_mst_course` AS msc
 
    JOIN adm_tran_gc_marking_scheme as mc on mc.gc_marking_scheme_header_id = msc.gc_marking_scheme_header_id
    join courses as c on c.mst_courses_id = msc.mst_course_id
WHERE
    c.id = var_active_course_id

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
CREATE PROCEDURE `active_course_indi_grade_book_info`(IN `var_active_course_id` INT, IN `var_student_id` INT, IN `var_section_id` INT)
BEGIN



SET @var_gc_marking_scheme_header_id = (
    SELECT mc.gc_marking_scheme_header_id
    FROM adm_gc_marking_scheme_mst_course as mc
    join courses as c on c.mst_courses_id = mc.mst_course_id

    WHERE c.id = var_active_course_id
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
    
    smc.gc_marking_scheme_header_id,
    c.id as course_id,
    mc.tran_gc_marking_scheme_id,
    mc.nevigate_type,
    mc.examination_name_id,
    mc.custom_name,
    mc.custom_nevigate_id,
    mc.weightage
    
FROM
    `adm_gc_marking_scheme_mst_course` AS smc
    join courses as c on c.mst_courses_id = smc.mst_course_id
    JOIN adm_tran_gc_marking_scheme as mc 
    on mc.gc_marking_scheme_header_id = smc.gc_marking_scheme_header_id
    
WHERE
    c.id = var_active_course_id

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
CREATE PROCEDURE `AdmitNoGererate`(IN `var_examination_schedule_id` int)
BEGIN

    /*For RCCIIT*/

    IF EXISTS (
        SELECT 1
        FROM adm_tran_examination_schedule AS es
        JOIN adm_client_settings_value AS sv ON sv.client_id = es.client_id
        WHERE es.examination_schedule_id = var_examination_schedule_id
          AND sv.admit_card_number_generate_methode = 'rcc'
    ) THEN

    INSERT INTO `adm_tran_schedule_admit_card`(
    `exam_schedule_student_id`,
    `examination_schedule_id`,
    `registration_no`,
    `admit_card_number`,
    `admit_card_no`,
    `asst_controller_examinations`,
    `controller_examination`,
    `client_id`,
    `created_by`
    )

    SELECT
        ess.exam_schedule_student_id
        ,ess.`examination_schedule_id`
        ,ess.`registration_no`
        -- ,ess.identification_number_of
        -- ,ess.university_program_id
        -- ,ess.program_id
        -- ,sv.organization_code
       -- , up.code
       -- ,es.start_date
       -- ,if(ess.is_reguler='y','R','B') as is_reguler
       -- ,if(p.naick_name is not null,p.naick_name,CONCAT('S',p.program_id)) as semester_name
       ,CONCAT(
           sv.organization_code,
           RIGHT(CONCAT('000', up.code), 3),
           RIGHT(YEAR(es.start_date), 2),
           RIGHT(CONCAT('000', ess.registration_no), 3)
           
       ) AS generated_identification_number
      
       ,CONCAT('RCCIIT/',
               if(p.naick_name is not null,p.naick_name,CONCAT('S',p.program_id)),'/',
               if(ess.is_reguler='y','R','B'),'/',CONCAT(
           sv.organization_code,
           RIGHT(CONCAT('000', up.code), 3),
           RIGHT(YEAR(es.start_date), 2),
           RIGHT(CONCAT('000', ess.registration_no), 3)
           
       )) as admit_card_no
       ,au_ace.authority_id as asst_controller_examinations
       ,au_ce.authority_id as controller_examination
       ,sv.client_id as client_id
       ,sv.client_id as created_by
               
               
       
       
       
       
        
    FROM
        `adm_tran_exam_schedule_student` as ess
        JOIN adm_client_settings_value as sv on sv.client_id=ess.client_id
        JOIN adm_mst_university_program as up on up.university_program_id=ess.university_program_id
        JOIN adm_tran_examination_schedule as es on es.examination_schedule_id=ess.examination_schedule_id
        JOIN adm_mst_program as p on ess.program_id=p.program_id
        left JOIN adm_mst_authority as au_ace on au_ace.client_id = sv.client_id and au_ace.code='ACE' and au_ace.is_active='y'
        left JOIN adm_mst_authority as au_ce on au_ce.client_id = sv.client_id and au_ce.code='CE' and au_ce.is_active='y'
        LEFT JOIN adm_tran_schedule_admit_card as sac on sac.exam_schedule_student_id = ess.exam_schedule_student_id and sac.is_active='y'
    WHERE
        ess.examination_schedule_id=var_examination_schedule_id and sac.schedule_admit_card_id is null;


    /*For City college*/
    ELSEIF EXISTS (
        SELECT 1
        FROM adm_tran_examination_schedule AS es
        JOIN adm_client_settings_value AS sv ON sv.client_id = es.client_id
        WHERE es.examination_schedule_id = var_examination_schedule_id
          AND sv.admit_card_number_generate_methode = 'city'
    ) THEN

    select "city college not given logic" as t1;



    /*Default condition*/
    ELSE

        INSERT INTO `adm_tran_schedule_admit_card`(`examination_schedule_application_id`,`examination_schedule_id`, `registration_no`, `admit_card_number`, `admit_card_no`, `client_id`, `created_by`)

        SELECT 
        t2.examination_schedule_application_id,
        t2.examination_schedule_id,
        t2.registration_no,
        t2.admit_card_number,
        t2.admit_card_number,
        t2.client_id as client_id,
        t2.client_id as created_by 
        FROM(


        SELECT
            esa.examination_schedule_application_id,
            esa.examination_schedule_id,
            esa.registration_no,
            es.client_id,
            @sl+@previous_admit_no as admit_card_number,
            @sl:=@sl+1
            
        FROM
            `adm_tran_exam_schedule_student` AS esa
            join adm_tran_examination_schedule as es on es.examination_schedule_id=esa.examination_schedule_id
            LEFT JOIN adm_tran_schedule_admit_card as sac 
            on esa.examination_schedule_id = sac.examination_schedule_id 
            and sac.registration_no = esa.registration_no
            JOIN (
                SELECT
            @previous_admit_no := coalesce(max(`admit_card_number`),0) as previous_admit_no,
            @sl:=1    
        FROM
            `adm_tran_schedule_admit_card` as sac

            where sac.examination_schedule_id = var_examination_schedule_id
                
                ) as t1
        WHERE
            esa.is_active = 'y' 
            AND esa.examination_schedule_id = var_examination_schedule_id 
            and sac.schedule_admit_card_id is null) as t2;

    END IF;

END;;

DROP PROCEDURE IF EXISTS `ApiValidation`;;
CREATE PROCEDURE `ApiValidation`(IN `var_api_import_details_api` INT, IN `var_api_import_header_id` INT)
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
    
    and t2.user_id =cs.user_id and t2.term_id = cs.term_id
where cs.course_student_id is null;
    END;;

DROP PROCEDURE IF EXISTS `auto_course_student_grade`;;
CREATE PROCEDURE `auto_course_student_grade`(IN `var_active_course_id` int)
BEGIN




SET @var_gc_marking_scheme_header_id = (
    SELECT msmc.gc_marking_scheme_header_id
    FROM adm_gc_marking_scheme_mst_course as msmc
    join courses as c on c.mst_courses_id = msmc.mst_course_id
    WHERE c.id = var_active_course_id
    LIMIT 1
);




drop table if exists temp_mc_info;
CREATE TEMPORARY TABLE temp_mc_info

SELECT
    
    msc.gc_marking_scheme_header_id,
    c.id as course_id,
    mc.tran_gc_marking_scheme_id,
    mc.nevigate_type,
    mc.examination_name_id,
    mc.custom_name,
    mc.custom_nevigate_id,
    mc.weightage
    
FROM
    `adm_gc_marking_scheme_mst_course` AS msc
    join courses as c on c.mst_courses_id = msc.mst_course_id
    JOIN adm_tran_gc_marking_scheme as mc on mc.gc_marking_scheme_header_id = msc.gc_marking_scheme_header_id
    
WHERE
    c.id = var_active_course_id;    

 
    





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

WHEN 'student_signature' THEN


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
    cr.identification_number = bid.c1 and cr.signature_img is null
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


WHEN 'seat_matrix' THEN


DELETE esra.* FROM
    (
    SELECT
        bid.*,
        adm_incr.id AS incr_id
    FROM
        `adm_tran_bulk_import_details` AS bid
    JOIN adm_incr ON adm_incr.id < 21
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

            ) OR(
                adm_incr.id = 6 AND bid.c17 IS NOT NULL
            ) OR(
                adm_incr.id = 7 AND bid.c19 IS NOT NULL
            ) OR(
                adm_incr.id = 8 AND bid.c21 IS NOT NULL
            ) OR(
                adm_incr.id = 9 AND bid.c23 IS NOT NULL
            ) OR(
                adm_incr.id = 10 AND bid.c25 IS NOT NULL
            ) OR(
                adm_incr.id = 11 AND bid.c27 IS NOT NULL
            ) OR(
                adm_incr.id = 12 AND bid.c29 IS NOT NULL
            ) OR(
                adm_incr.id = 13 AND bid.c31 IS NOT NULL
            ) OR(
                adm_incr.id = 14 AND bid.c33 IS NOT NULL
            ) OR(
                adm_incr.id = 15 AND bid.c35 IS NOT NULL
            ) OR(
                adm_incr.id = 16 AND bid.c37 IS NOT NULL
            ) OR(
                adm_incr.id = 17 AND bid.c39 IS NOT NULL
            ) OR(
                adm_incr.id = 18 AND bid.c41 IS NOT NULL
            ) OR(
                adm_incr.id = 19 AND bid.c43 IS NOT NULL
            ) OR(
                adm_incr.id = 20 AND bid.c45 IS NOT NULL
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

        OR(
            v.name = bid_.c17 AND bid_.incr_id = 6
        ) OR(
            v.name = bid_.c19 AND bid_.incr_id = 7
        ) OR(
            v.name = bid_.c21 AND bid_.incr_id = 8
        ) OR(
            v.name = bid_.c23 AND bid_.incr_id = 9
        ) OR(
            v.name = bid_.c25 AND bid_.incr_id = 10
        )

        OR(
            v.name = bid_.c27 AND bid_.incr_id = 11
        ) OR(
            v.name = bid_.c29 AND bid_.incr_id = 12
        ) OR(
            v.name = bid_.c31 AND bid_.incr_id = 13
        ) OR(
            v.name = bid_.c33 AND bid_.incr_id = 14
        ) OR(
            v.name = bid_.c35 AND bid_.incr_id = 15
        )

        OR(
            v.name = bid_.c37 AND bid_.incr_id = 16
        ) OR(
            v.name = bid_.c39 AND bid_.incr_id = 17
        ) OR(
            v.name = bid_.c41 AND bid_.incr_id = 18
        ) OR(
            v.name = bid_.c43 AND bid_.incr_id = 19
        ) OR(
            v.name = bid_.c45 AND bid_.incr_id = 20
        )
    )
JOIN adm_tran_exam_schedule_room_allocation AS esra
ON
    esra.examination_schedule_details_id = sed.`examination_schedule_details_id` AND esra.venue_id = v.venue_id
WHERE
    bid_.rand_upload_lock = var_rand_upload_lock AND bid_.is_active = 'y' AND bid_.record_status = 'y' AND esra.exam_schedule_room_allocation_id IS NOT NULL;


INSERT INTO `adm_tran_exam_schedule_room_allocation`(
    `examination_schedule_details_id`,
    `venue_id`,
    `total_students`,
    `client_id`,
    `created_by`
)
SELECT
    sed.`examination_schedule_details_id`,
    v.venue_id,
    CASE 
    WHEN bid_.incr_id = 1 THEN bid_.c6 
    WHEN bid_.incr_id = 2 THEN bid_.c8 
    WHEN bid_.incr_id = 3 THEN bid_.c10 
    WHEN bid_.incr_id = 4 THEN bid_.c12 
    WHEN bid_.incr_id = 5 THEN bid_.c14 

    WHEN bid_.incr_id = 6 THEN bid_.c18 
    WHEN bid_.incr_id = 7 THEN bid_.c20 
    WHEN bid_.incr_id = 8 THEN bid_.c22 
    WHEN bid_.incr_id = 9 THEN bid_.c24 
    WHEN bid_.incr_id = 10 THEN bid_.c26

    WHEN bid_.incr_id = 11 THEN bid_.c28
    WHEN bid_.incr_id = 12 THEN bid_.c30 
    WHEN bid_.incr_id = 13 THEN bid_.c32
    WHEN bid_.incr_id = 14 THEN bid_.c34
    WHEN bid_.incr_id = 15 THEN bid_.c36 

    WHEN bid_.incr_id = 16 THEN bid_.c38
    WHEN bid_.incr_id = 17 THEN bid_.c40
    WHEN bid_.incr_id = 18 THEN bid_.c42
    WHEN bid_.incr_id = 19 THEN bid_.c44 
    WHEN bid_.incr_id = 20 THEN bid_.c46
    
    ELSE NULL
END AS total_students,
bih.`client_id` AS client_id,
bih.`created_by` AS created_by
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

            ) OR(
                adm_incr.id = 6 AND bid.c17 IS NOT NULL
            ) OR(
                adm_incr.id = 7 AND bid.c19 IS NOT NULL
            ) OR(
                adm_incr.id = 8 AND bid.c21 IS NOT NULL
            ) OR(
                adm_incr.id = 9 AND bid.c23 IS NOT NULL
            ) OR(
                adm_incr.id = 10 AND bid.c25 IS NOT NULL
            ) OR(
                adm_incr.id = 11 AND bid.c27 IS NOT NULL
            ) OR(
                adm_incr.id = 12 AND bid.c29 IS NOT NULL
            ) OR(
                adm_incr.id = 13 AND bid.c31 IS NOT NULL
            ) OR(
                adm_incr.id = 14 AND bid.c33 IS NOT NULL
            ) OR(
                adm_incr.id = 15 AND bid.c35 IS NOT NULL
            ) OR(
                adm_incr.id = 16 AND bid.c37 IS NOT NULL
            ) OR(
                adm_incr.id = 17 AND bid.c39 IS NOT NULL
            ) OR(
                adm_incr.id = 18 AND bid.c41 IS NOT NULL
            ) OR(
                adm_incr.id = 19 AND bid.c43 IS NOT NULL
            ) OR(
                adm_incr.id = 20 AND bid.c45 IS NOT NULL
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

        OR(
            v.name = bid_.c17 AND bid_.incr_id = 6
        ) OR(
            v.name = bid_.c19 AND bid_.incr_id = 7
        ) OR(
            v.name = bid_.c21 AND bid_.incr_id = 8
        ) OR(
            v.name = bid_.c23 AND bid_.incr_id = 9
        ) OR(
            v.name = bid_.c25 AND bid_.incr_id = 10
        )

        OR(
            v.name = bid_.c27 AND bid_.incr_id = 11
        ) OR(
            v.name = bid_.c29 AND bid_.incr_id = 12
        ) OR(
            v.name = bid_.c31 AND bid_.incr_id = 13
        ) OR(
            v.name = bid_.c33 AND bid_.incr_id = 14
        ) OR(
            v.name = bid_.c35 AND bid_.incr_id = 15
        )

        OR(
            v.name = bid_.c37 AND bid_.incr_id = 16
        ) OR(
            v.name = bid_.c39 AND bid_.incr_id = 17
        ) OR(
            v.name = bid_.c41 AND bid_.incr_id = 18
        ) OR(
            v.name = bid_.c43 AND bid_.incr_id = 19
        ) OR(
            v.name = bid_.c45 AND bid_.incr_id = 20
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
    
/*student_signature*/

WHEN 'student_signature' THEN

UPDATE
    `users` as u
    JOIN adm_tran_bulk_import_details as bid on bid.c1=u.identification_number  
SET
    `signature_img` = bid.c2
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

DROP PROCEDURE IF EXISTS `course_wise_result_process`;;
CREATE PROCEDURE `course_wise_result_process`(IN `var_rand_number` INT)
BEGIN








INSERT INTO `adm_tran_raw_data_collection_result_process`(
    `process_type`,
    `student_id`,
    `term_id`,
    `university_program_id`,
    `program_id`,
    `mst_course_id`,
    `result_process_type`,
    `gc_marking_scheme_header_id`,
    `tran_gc_marking_scheme_id`,
    `nevigate_type`,
    `examination_name_id`,
    `custom_name`,
    `weightage`,
    `examination_id`,
    `total_marks`,
    `get_score`,
    `client_id`,
    `created_by`
)




SELECT

t1.process_type,
t1.student_id,
t1.term_id,
t1.university_program_id,
t1.program_id,
t1.mst_course_id,
t1.result_process_type,
t1.gc_marking_scheme_header_id,
t1.tran_gc_marking_scheme_id,
t1.nevigate_type,
t1.examination_name_id,
t1.custom_name,
t1.weightage,
t1.examination_id,
t1.total_marks,
t1.get_score,
t1.client_id,
t1.client_id as created_by
from
( 
SELECT
    surp.process_type,
    surp.student_id,
    surp.term_id,
    surp.university_program_id,
    surp.program_id,
    surp.mst_course_id,
    surp.result_process_type,
    msmc.gc_marking_scheme_header_id,
    ms.tran_gc_marking_scheme_id,
    ms.nevigate_type,
    ms.examination_name_id,
    ms.custom_name,
    ms.weightage,
    ms.client_id,
    null as examination_id,
    null as total_marks,
    iscmsv.get_score
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
    JOIN adm_mst_gc_marking_scheme_header as msh on msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
    JOIN adm_tran_gc_marking_scheme as ms on ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
    JOIN adm_mst_ind_student_custom_marking_scheme_val as iscmsv on iscmsv.student_id = surp.student_id and iscmsv.tran_gc_marking_scheme_id = ms.tran_gc_marking_scheme_id
    JOIN adm_mst_courses as c on c.mst_courses_id = iscmsv.mst_courses_id and c.mst_courses_id = surp.mst_course_id
WHERE
    surp.rand_number =var_rand_number and ms.nevigate_type = 'c'
    


UNION ALL


SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    sum(sub.get_marks) as get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        es.examination_schedule_id,
        esd.examination_schedule_details_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        
        rdte.examination_configuration_details_id,
        ecd.max_attempt_question,
        rdte.question_id,
        rdte.examination_question_id,
        rdte.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rdte.student_id,
        rdte.examination_configuration_details_id,
        rdte.examination_id
    ORDER BY
        rdte.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
JOIN `adm_tran_examination_schedule` AS es
ON
    es.examination_name_id = ms.examination_name_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    es.examination_schedule_id = esd.examination_schedule_id AND esd.mst_courses_id = surp.mst_course_id AND esd.is_active = 'y'
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_id = esd.examination_schedule_id AND ec.examination_schedule_details_id = esd.examination_schedule_details_id AND ec.is_active = 'y'
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.examination_name_id = es.examination_name_id
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details_tab_entry AS rdte
ON
    rdte.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rdte.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rdte.examination_configuration_details_id
JOIN adm_tran_assign_exam_teacher_student AS aets
ON
    aets.assign_exam_teacher_student_id = rdte.assign_exam_teacher_student_id
JOIN adm_tran_assign_exam_teacher AS aet
ON
    aet.assign_exam_teacher_id = aets.assign_exam_teacher__id AND aet.role_id = 3
WHERE
    surp.rand_number =var_rand_number AND ms.nevigate_type = 'e' AND es.`is_graded_exam` = 'y' AND es.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
        GROUP BY sub.student_id,sub.examination_id,sub.examination_schedule_details_id

UNION ALL




SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    SUM(sub.get_marks) AS get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        rd.examination_configuration_details_id,
        ecd.max_attempt_question,
        rd.question_id,
        rd.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rd.student_id,
        rd.examination_configuration_details_id,
        rd.examination_id
    ORDER BY
        rd.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_name_id = ms.examination_name_id AND ec.is_graded_exam = 'y' AND ec.is_active = 'y'
JOIN courses AS c
ON
    c.id = ec.integrated_course_id AND c.mst_courses_id = surp.mst_course_id AND c.term_id = surp.term_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.examination_name_id = ec.examination_name_id
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details AS rd
ON
    rd.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rd.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
WHERE
    surp.rand_number = var_rand_number AND ms.nevigate_type = 'e' AND ec.is_graded_exam = 'y' AND ec.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
    GROUP BY
        sub.student_id,
        sub.examination_id 







UNION ALL

SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    SUM(sub.get_marks) AS get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        rd.examination_configuration_details_id,
        ecd.max_attempt_question,
        rd.question_id,
        rd.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rd.student_id,
        rd.examination_configuration_details_id,
        rd.examination_id
    ORDER BY
        rd.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
        
JOIN courses AS c
ON
    c.mst_courses_id = surp.mst_course_id AND c.term_id = surp.term_id
        
JOIN adm_mst_examination_configuration AS ec
ON
    c.id = ec.integrated_course_id  AND ec.is_graded_exam = 'y' AND ec.is_active = 'y'

JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.exam_type = 'q'
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details AS rd
ON
    rd.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rd.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
WHERE
    surp.rand_number = var_rand_number AND ms.nevigate_type = 'q' AND ec.is_graded_exam = 'y' AND ec.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
    GROUP BY
        sub.student_id,
        sub.examination_id




UNION ALL

SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    SUM(sub.get_marks) AS get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        rd.examination_configuration_details_id,
        ecd.max_attempt_question,
        rd.question_id,
        rd.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rd.student_id,
        rd.examination_configuration_details_id,
        rd.examination_id
    ORDER BY
        rd.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
        
JOIN courses AS c
ON
    c.mst_courses_id = surp.mst_course_id AND c.term_id = surp.term_id
        
JOIN adm_mst_examination_configuration AS ec
ON
    c.id = ec.integrated_course_id  AND ec.is_graded_exam = 'y' AND ec.is_active = 'y'

JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.exam_type = 'a'
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details AS rd
ON
    rd.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rd.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
WHERE
    surp.rand_number = var_rand_number AND ms.nevigate_type = 'a' AND ec.is_graded_exam = 'y' AND ec.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
    GROUP BY
        sub.student_id,
        sub.examination_id
        ) as t1

left JOIN adm_tran_raw_data_collection_result_process as rdcrp
    on t1.process_type= rdcrp.process_type and 
    t1.student_id= rdcrp.student_id and 
    t1.term_id= rdcrp.term_id and 
    t1.mst_course_id= rdcrp.mst_course_id and 
    t1.result_process_type= rdcrp.result_process_type and 
    t1.gc_marking_scheme_header_id= rdcrp.gc_marking_scheme_header_id and 
    t1.tran_gc_marking_scheme_id= rdcrp.tran_gc_marking_scheme_id and 
    t1.nevigate_type= rdcrp.nevigate_type and 
    if(t1.examination_name_id,t1.examination_name_id= rdcrp.examination_name_id,1=1) and 
    if(t1.examination_id,t1.examination_id=rdcrp.examination_id,1=1)

 where rdcrp.raw_data_collection_result_process_id is null; 







UPDATE
adm_tran_raw_data_collection_result_process as rdcrp
JOIN 
( 
SELECT
    surp.process_type,
    surp.student_id,
    surp.term_id,
    surp.university_program_id,
    surp.program_id,
    surp.mst_course_id,
    surp.result_process_type,
    msmc.gc_marking_scheme_header_id,
    ms.tran_gc_marking_scheme_id,
    ms.nevigate_type,
    ms.examination_name_id,
    ms.custom_name,
    ms.weightage,
    ms.client_id,
    null as examination_id,
    null as total_marks,
    iscmsv.get_score
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
    JOIN adm_mst_gc_marking_scheme_header as msh on msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
    JOIN adm_tran_gc_marking_scheme as ms on ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
    JOIN adm_mst_ind_student_custom_marking_scheme_val as iscmsv on iscmsv.student_id = surp.student_id and iscmsv.tran_gc_marking_scheme_id = ms.tran_gc_marking_scheme_id
    JOIN adm_mst_courses as c on c.mst_courses_id = iscmsv.mst_courses_id and c.mst_courses_id = surp.mst_course_id
WHERE
    surp.rand_number =var_rand_number and ms.nevigate_type = 'c'
    


UNION ALL


SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    sum(sub.get_marks) as get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        es.examination_schedule_id,
        esd.examination_schedule_details_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        
        rdte.examination_configuration_details_id,
        ecd.max_attempt_question,
        rdte.question_id,
        rdte.examination_question_id,
        rdte.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rdte.student_id,
        rdte.examination_configuration_details_id,
        rdte.examination_id
    ORDER BY
        rdte.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
JOIN `adm_tran_examination_schedule` AS es
ON
    es.examination_name_id = ms.examination_name_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    es.examination_schedule_id = esd.examination_schedule_id AND esd.mst_courses_id = surp.mst_course_id AND esd.is_active = 'y'
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_id = esd.examination_schedule_id AND ec.examination_schedule_details_id = esd.examination_schedule_details_id AND ec.is_active = 'y'
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.examination_name_id = es.examination_name_id
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details_tab_entry AS rdte
ON
    rdte.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rdte.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rdte.examination_configuration_details_id
JOIN adm_tran_assign_exam_teacher_student AS aets
ON
    aets.assign_exam_teacher_student_id = rdte.assign_exam_teacher_student_id
JOIN adm_tran_assign_exam_teacher AS aet
ON
    aet.assign_exam_teacher_id = aets.assign_exam_teacher__id AND aet.role_id = 3
WHERE
    surp.rand_number =var_rand_number AND ms.nevigate_type = 'e' AND es.`is_graded_exam` = 'y' AND es.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
        GROUP BY sub.student_id,sub.examination_id,sub.examination_schedule_details_id

UNION ALL




SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    SUM(sub.get_marks) AS get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        rd.examination_configuration_details_id,
        ecd.max_attempt_question,
        rd.question_id,
        rd.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rd.student_id,
        rd.examination_configuration_details_id,
        rd.examination_id
    ORDER BY
        rd.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_name_id = ms.examination_name_id AND ec.is_graded_exam = 'y' AND ec.is_active = 'y'
JOIN courses AS c
ON
    c.id = ec.integrated_course_id AND c.mst_courses_id = surp.mst_course_id AND c.term_id = surp.term_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.examination_name_id = ec.examination_name_id
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details AS rd
ON
    rd.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rd.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
WHERE
    surp.rand_number = var_rand_number AND ms.nevigate_type = 'e' AND ec.is_graded_exam = 'y' AND ec.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
    GROUP BY
        sub.student_id,
        sub.examination_id 







UNION ALL

SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    SUM(sub.get_marks) AS get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        rd.examination_configuration_details_id,
        ecd.max_attempt_question,
        rd.question_id,
        rd.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rd.student_id,
        rd.examination_configuration_details_id,
        rd.examination_id
    ORDER BY
        rd.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
        
JOIN courses AS c
ON
    c.mst_courses_id = surp.mst_course_id AND c.term_id = surp.term_id
        
JOIN adm_mst_examination_configuration AS ec
ON
    c.id = ec.integrated_course_id  AND ec.is_graded_exam = 'y' AND ec.is_active = 'y'

JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.exam_type = 'q'
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details AS rd
ON
    rd.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rd.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
WHERE
    surp.rand_number = var_rand_number AND ms.nevigate_type = 'q' AND ec.is_graded_exam = 'y' AND ec.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
    GROUP BY
        sub.student_id,
        sub.examination_id




UNION ALL

SELECT
    sub.process_type,
    sub.student_id,
    sub.term_id,
    sub.university_program_id,
    sub.program_id,
    sub.mst_course_id,
    sub.result_process_type,
    sub.gc_marking_scheme_header_id,
    sub.tran_gc_marking_scheme_id,
    sub.nevigate_type,
    sub.examination_name_id,
    sub.custom_name,
    sub.weightage,
    sub.client_id,
    sub.examination_id,
    sub.total_marks,
    SUM(sub.get_marks) AS get_score
FROM
    (
    SELECT
        surp.process_type,
        surp.student_id,
        surp.term_id,
        surp.university_program_id,
        surp.program_id,
        surp.mst_course_id,
        surp.result_process_type,
        msmc.gc_marking_scheme_header_id,
        ms.tran_gc_marking_scheme_id,
        ms.nevigate_type,
        ms.examination_name_id,
        ms.custom_name,
        ms.weightage,
        ms.client_id,
        ec.examination_configuration_id,
        e.examination_id,
        ec.total_marks,
        rd.examination_configuration_details_id,
        ecd.max_attempt_question,
        rd.question_id,
        rd.weightage AS get_marks,
        ROW_NUMBER() OVER(
        PARTITION BY rd.student_id,
        rd.examination_configuration_details_id,
        rd.examination_id
    ORDER BY
        rd.weightage
    DESC
    ) AS rn
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_gc_marking_scheme_mst_course AS msmc
ON
    msmc.mst_course_id = surp.mst_course_id
JOIN adm_mst_gc_marking_scheme_header AS msh
ON
    msh.gc_marking_scheme_header_id = msmc.gc_marking_scheme_header_id
JOIN adm_tran_gc_marking_scheme AS ms
ON
    ms.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id
        
JOIN courses AS c
ON
    c.mst_courses_id = surp.mst_course_id AND c.term_id = surp.term_id
        
JOIN adm_mst_examination_configuration AS ec
ON
    c.id = ec.integrated_course_id  AND ec.is_graded_exam = 'y' AND ec.is_active = 'y'

JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id AND e.exam_type = 'a'
JOIN adm_tran_assign_exam_student AS aes
ON
    aes.student_id = surp.student_id AND aes.examination_id = e.examination_id
JOIN adm_tran_result_details AS rd
ON
    rd.assign_exam_student_id = aes.assign_exam_student_id AND aes.examination_id = rd.examination_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_details_id = rd.examination_configuration_details_id
WHERE
    surp.rand_number = var_rand_number AND ms.nevigate_type = 'a' AND ec.is_graded_exam = 'y' AND ec.is_active = 'y') AS sub
    WHERE
        sub.rn <= sub.max_attempt_question
    GROUP BY
        sub.student_id,
        sub.examination_id
        ) as t1
    on t1.process_type= rdcrp.process_type and 
    t1.student_id= rdcrp.student_id and 
    t1.term_id= rdcrp.term_id and 
    t1.mst_course_id= rdcrp.mst_course_id and 
    t1.result_process_type= rdcrp.result_process_type and 
    t1.gc_marking_scheme_header_id= rdcrp.gc_marking_scheme_header_id and 
    t1.tran_gc_marking_scheme_id= rdcrp.tran_gc_marking_scheme_id and 
    t1.nevigate_type= rdcrp.nevigate_type and 
    if(t1.examination_name_id,t1.examination_name_id= rdcrp.examination_name_id,1=1) and 
    if(t1.examination_id,t1.examination_id=rdcrp.examination_id,1=1)
    set

    rdcrp.weightage = t1.weightage,
    rdcrp.total_marks = t1.total_marks,
    rdcrp.get_score=t1.get_score
    ; 







drop table if exists temp_raw_data;
CREATE TEMPORARY TABLE temp_raw_data
SELECT
    surp.process_type,
    surp.examination_schedule_id,
    surp.student_id,
    surp.term_id,
    surp.university_program_id,
    surp.program_id,
    surp.mst_course_id,
    surp.result_process_type,
    surp.client_id,
    IF(
        mc.full_marks,
        mc.full_marks,
        100
    ) AS full_marks,
    csv.marking_scheme_value,
    rdcrp.gc_marking_scheme_header_id,
    rdcrp.tran_gc_marking_scheme_id,
    rdcrp.nevigate_type,
    rdcrp.weightage,
    IF(
        csv.marking_scheme_value = 'with_flat_value',
        rdcrp.weightage,
        rdcrp.weightage / 100 * IF(
            mc.full_marks,
            mc.full_marks,
            100
        )
    ) AS calulated_weightage,
    
    SUM(rdcrp.total_marks) AS sum_total_marks,
    SUM(rdcrp.get_score) AS sum_get_score,
    IF(
        rdcrp.total_marks,
        
        SUM(rdcrp.get_score) / SUM(rdcrp.total_marks) * IF(
            csv.marking_scheme_value = 'with_flat_value',
            rdcrp.weightage,
            rdcrp.weightage / 100 * IF(
                mc.full_marks,
                mc.full_marks,
                100
            )
        ),
        rdcrp.get_score
    ) AS calulated_get_score
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_tran_raw_data_collection_result_process AS rdcrp
ON
    surp.process_type = rdcrp.process_type AND surp.student_id = rdcrp.student_id AND surp.term_id = rdcrp.term_id AND surp.mst_course_id = rdcrp.mst_course_id AND surp.result_process_type = rdcrp.result_process_type
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = surp.mst_course_id
JOIN adm_client_settings_value AS csv
ON
    csv.client_id = mc.client_id
WHERE
    surp.rand_number = var_rand_number
GROUP BY
    surp.student_id,
    surp.term_id,
    surp.mst_course_id,
    rdcrp.tran_gc_marking_scheme_id;



    SELECT
    @over_all_result_process_method := csv.over_all_result_process_method
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_client_settings_value AS csv
ON
    csv.client_id = surp.client_id
WHERE
    surp.rand_number = var_rand_number
LIMIT 1;


CASE(@over_all_result_process_method)
WHEN 'rcc' THEN


INSERT INTO `adm_tran_final_data_collection_result_process`(
    `process_type`,
    `examination_schedule_id`,
    `student_id`,
    `term_id`,
    `university_program_id`,
    `program_id`,
    `mst_course_id`,
    `result_process_type`,
    `full_marks`,
    `gc_marking_scheme_header_id`,
    `client_id`,
    `created_by`,
    `get_score`,
    `get_marks_out_off_100`
    
)

SELECT
temp2.process_type,
temp2.examination_schedule_id,
temp2.student_id,
temp2.term_id,
temp2.university_program_id,
temp2.program_id,
temp2.mst_course_id,
temp2.result_process_type,
temp2.full_marks,
temp2.gc_marking_scheme_header_id,
temp2.client_id,
temp2.client_id as created_by,






sum(
CASE
    WHEN temp2.nevigate_type = 'c'
         AND temp2.is_rcc_top_concept = 'y'
         AND temp2.ordering_no > 2 
        THEN temp2.calulated_get_score * 0.4

    WHEN temp2.nevigate_type = 'c'
         AND temp2.is_rcc_top_concept = 'y'
         AND temp2.ordering_no < 3 
        THEN temp2.calulated_get_score * 0.8

    ELSE temp2.calulated_get_score
END
) as actual_get_score,

sum(
CASE
    WHEN temp2.nevigate_type = 'c'
         AND temp2.is_rcc_top_concept = 'y'
         AND temp2.ordering_no > 2 
        THEN temp2.calulated_get_score * 0.4

    WHEN temp2.nevigate_type = 'c'
         AND temp2.is_rcc_top_concept = 'y'
         AND temp2.ordering_no < 3 
        THEN temp2.calulated_get_score * 0.8

    ELSE temp2.calulated_get_score
END
) * 100 / temp2.full_marks  as get_marks_out_off_100





FROM
(
SELECT 
    temp1.process_type,
    temp1.examination_schedule_id,
    temp1.student_id,
    temp1.term_id,
    temp1.university_program_id,
    temp1.program_id,
    temp1.mst_course_id,
    temp1.result_process_type,
    temp1.full_marks,
    temp1.marking_scheme_value,
    temp1.gc_marking_scheme_header_id,
    temp1.tran_gc_marking_scheme_id,
    temp1.nevigate_type,
    temp1.weightage,
    temp1.calulated_weightage,
    temp1.sum_total_marks,
    temp1.sum_get_score,
    temp1.client_id,
    temp1.calulated_get_score,
    msh.is_rcc_top_concept,
    ROW_NUMBER() OVER (
        PARTITION BY temp1.student_id, temp1.term_id, temp1.mst_course_id,temp1.nevigate_type
        ORDER BY temp1.calulated_get_score DESC
    ) AS ordering_no

FROM 
    temp_raw_data AS temp1
    join adm_mst_gc_marking_scheme_header as msh on msh.gc_marking_scheme_header_id = temp1.gc_marking_scheme_header_id
ORDER BY 
    temp1.student_id,
    temp1.term_id,
    temp1.mst_course_id,
    temp1.nevigate_type

    ) as temp2

    left JOIN adm_tran_final_data_collection_result_process as fdcrp

    on fdcrp.student_id=temp2.student_id 
    and fdcrp.term_id=temp2.term_id 
    and fdcrp.mst_course_id=temp2.mst_course_id

    where fdcrp.final_data_collection_result_process_id is null

    

    group by  temp2.student_id,
    temp2.term_id,
    temp2.mst_course_id; 






ELSE

INSERT INTO `adm_tran_final_data_collection_result_process`(
    `process_type`,
    `examination_schedule_id`,
    `student_id`,
    `term_id`,
    `university_program_id`,
    `program_id`,
    `mst_course_id`,
    `result_process_type`,
    `full_marks`,
    `gc_marking_scheme_header_id`,
    `client_id`,
    `created_by`,
    `get_score`,
    `get_marks_out_off_100`
    
)

select 

    temp1.process_type,
    temp1.examination_schedule_id,
    temp1.student_id,
    temp1.term_id,
    temp1.university_program_id,
    temp1.program_id,
    temp1.mst_course_id,
    temp1.result_process_type,
    temp1.full_marks,
    temp1.gc_marking_scheme_header_id,
    
    

    temp1.client_id,
    temp1.client_id as created_by,
    sum(temp1.calulated_get_score)/ sum(temp1.calulated_weightage) * temp1.full_marks as actual_get_score,
    sum(temp1.calulated_get_score)/ sum(temp1.calulated_weightage) * 100 as get_marks_out_off_100

    from 
    temp_raw_data as temp1

    left JOIN adm_tran_final_data_collection_result_process as fdcrp

        on fdcrp.student_id=temp1.student_id 
        and fdcrp.term_id=temp1.term_id 
        and fdcrp.mst_course_id=temp1.mst_course_id
    
    where fdcrp.final_data_collection_result_process_id is null

    group by  temp1.student_id,
    temp1.term_id,
    temp1.mst_course_id;

END CASE;





INSERT INTO `adm_tran_course_student_grade`(
    `gc_marking_scheme_header_id`,
    `mst_course_id`,
    `term_id`,
    `university_program_id`,
    `program_id`,
    `student_id`,
    `actual_get_score`,
    `name`,
    `grade_point`,
    `course_credits`,
    `client_id`,
    `created_by`
)
SELECT
    fdcrp.gc_marking_scheme_header_id,
    surp.mst_course_id,
    surp.term_id,
    surp.university_program_id,
    surp.program_id,
    surp.student_id,
    fdcrp.get_score,
    rfmd.name AS grade_name,
    rfmd.credit,
    mc.course_credits,
    surp.client_id,
    surp.client_id AS created_by
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_tran_final_data_collection_result_process AS fdcrp
ON
    surp.process_type = fdcrp.process_type AND surp.student_id = fdcrp.student_id AND surp.term_id = fdcrp.term_id AND surp.mst_course_id = fdcrp.mst_course_id AND surp.result_process_type = fdcrp.result_process_type
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = surp.mst_course_id
JOIN adm_client_settings_value AS csv
ON
    csv.client_id = mc.client_id
JOIN adm_mst_result_formate_header AS rfh
ON
    rfh.result_formate_header_id = mc.result_formate_header_id
JOIN adm_mst_result_formate_marks_divition AS rfmd
ON
    rfmd.result_formate_header_id = rfh.result_formate_header_id AND fdcrp.get_marks_out_off_100 BETWEEN rfmd.marks_from AND(rfmd.marks_to +.99)
LEFT JOIN adm_tran_course_student_grade AS csg
ON
    surp.mst_course_id = csg.mst_course_id AND surp.term_id = csg.term_id AND surp.student_id = csg.student_id
WHERE
    surp.rand_number = var_rand_number AND csg.course_student_grade_id IS NULL;





       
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
  
  
/*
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


  */  

END;;

DROP PROCEDURE IF EXISTS `cour_exam_examascontain_part2`;;
CREATE PROCEDURE `cour_exam_examascontain_part2`(IN `var_examination_id` int, IN `var_course_id` int, IN `var_lib_id` int, IN `var_created_by` int)
BEGIN
declare var_end_date date;
declare var_term_id int;
declare var_client_id int;
declare var_assign_teacher_id int;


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



 

END;;

DROP PROCEDURE IF EXISTS `createExamSheduleDetails`;;
CREATE PROCEDURE `createExamSheduleDetails`(IN `var_examination_schedule_id` int)
BEGIN

INSERT INTO `adm_tran_examination_schedule_details`(
 
    `examination_schedule_id`,
 
    `mst_courses_id`,
 
    `is_modified_schedule_details`,
 
    `examination_schedule_details_dec`,
 
    `client_id`,
 
    `is_active`,
 
    `created_by`
 
)

SELECT
    es.examination_schedule_id AS `examination_schedule_id`,
    t1.mst_courses_id AS `mst_courses_id`,
    'n' AS `is_modified_schedule_details`,
    NULL AS `examination_schedule_details_dec`,
    t1.client_id AS `client_id`,
    'y' AS `is_active`,
    t1.client_id AS created_by
FROM
    (
    SELECT
        es_.*,
        esup.examination_schedule_university_program_id,
        esup.university_program_id
        
    FROM
        adm_tran_examination_schedule AS es_
    LEFT JOIN adm_tran_examination_schedule_university_program AS esup
    ON
        es_.examination_schedule_id = esup.examination_schedule_id
    WHERE
        es_.examination_schedule_id = var_examination_schedule_id
) AS es

JOIN adm_mst_university_program_course AS upc
ON
    IF(
        es.examination_schedule_university_program_id IS NOT NULL,
        es.university_program_id = upc.university_program_id,
        1 = 1
    )
JOIN adm_mst_courses as t1 on t1.mst_courses_id = upc.mst_courses_id and t1.is_active='y' and t1.is_deleted='n' and t1.is_exam_paper='y'   
JOIN adm_mst_university_program_course_semester AS upcs
ON
    upcs.university_program_course_id = upc.university_program_course_id
JOIN(
    SELECT
        es_.*,
        esps.examination_schedule_program_or_semester_id,
        esps.program_id
    FROM
        adm_tran_examination_schedule AS es_
    LEFT JOIN adm_tran_examination_schedule_program_or_semester AS esps
    ON
        es_.examination_schedule_id = esps.examination_schedule_id
    WHERE
        es_.examination_schedule_id = var_examination_schedule_id
) AS t2
ON
    t2.examination_schedule_id = es.examination_schedule_id AND IF(
        t2.program_id IS NOT NULL,
        t2.program_id = upcs.program_id,
        1 = 1
    )
    
LEFT JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id AND t1.mst_courses_id = esd.mst_courses_id
WHERE
    es.examination_schedule_id = var_examination_schedule_id AND esd.examination_schedule_details_id IS NULL
GROUP BY
    t1.mst_courses_id;





INSERT INTO `adm_mst_examination_configuration`(
    `map_template_id`,
    
    `examination_name_id`,
    
    `examination_schedule_id`,
    
    `examination_schedule_details_id`,
    
    `course_survey_id`,
    
    `rapa_schedule_id`,
    
    `rapa_schedule_details_id`,
    
    `break_between_pls_gd`,
    
    `exam_method`,
    
    `is_graded_exam`,
    
    `is_live_streaming_required`,
    
    `is_photo_verification_required`,
    
    `question_type`,
    
    `answer_sheet`,
    
    `integrated_course_id`,
    
    `attachment_allow_for_subjective_exam`,
    
    `proctoring_type`,
    
    `no_student_per_invigilator`,
    
    `no_student_in_gd`,
    
    `exam_template_type`,
    
    `exam_paper_format`,
    
    `configuration_name`,
    
    `schedule_type`,
    
    `description`,
    
    `question_navigation`,
    
    `is_course_specific_question`,
    
    `shuffle_question`,
    
    `shuffle_question_option`,
    
    `exam_review_by_student`,
    
    `total_marks`,
    
    `pass_marks`,
    
    `have_grace_time`,
    
    `grace_time`,
    
    `is_fixed_end_time`,
    
    `duration`,
    
    `is_end_time_alert`,
    
    `endtimealert_duration`,
    
    `all_question_one_file_upload`,
    
    `individual_question_file_upload`,
    
    `client_id`,
    
    `erp_id`,
    
    `is_default`,
    
    `is_active`,
    
    `is_testgurad`,
    
    `is_pop_quiz`,
    
    `publish_date`,
    
    `end_date`,
    
    `submission_type`,
    
    `is_nat_exam_format`,
    
    `nat_number_of_q_p_set`,
    
    `number_of_set`,
    
    `number_of_suffle_set`,
    
    `number_of_selective_exam_paper`,
    
    `created_by`
)

SELECT
    
    ec.`map_template_id`,

    es.examination_name_id as `examination_name_id`,

    es.`examination_schedule_id`,

    esd.`examination_schedule_details_id`,

    ec.`course_survey_id`,

    ec.`rapa_schedule_id`,

    ec.`rapa_schedule_details_id`,

    ec.`break_between_pls_gd`,

    ec.`exam_method`,

    ec.`is_graded_exam`,

    ec.`is_live_streaming_required`,

    ec.`is_photo_verification_required`,

    ec.`question_type`,

    ec.`answer_sheet`,

    ec.`integrated_course_id`,

    ec.`attachment_allow_for_subjective_exam`,

    ec.`proctoring_type`,

    ec.`no_student_per_invigilator`,

    ec.`no_student_in_gd`,

    ec.`exam_template_type`,

    ec.`exam_paper_format`,

    mc.course_code as `configuration_name`,

    ec.`schedule_type`,

    ec.`description`,

    ec.`question_navigation`,

    ec.`is_course_specific_question`,

    ec.`shuffle_question`,

    ec.`shuffle_question_option`,

    ec.`exam_review_by_student`,

    ec.`total_marks`,

    ec.`pass_marks`,

    ec.`have_grace_time`,

    ec.`grace_time`,

    ec.`is_fixed_end_time`,

    ec.`duration`,

    ec.`is_end_time_alert`,

    ec.`endtimealert_duration`,

    ec.`all_question_one_file_upload`,

    ec.`individual_question_file_upload`,

    ec.`client_id`,

    ec.`erp_id`,

    ec.`is_default`,

    ec.`is_active`,

    ec.`is_testgurad`,

    ec.`is_pop_quiz`,

    ec.`publish_date`,

    ec.`end_date`,

    ec.`submission_type`,

    ec.`is_nat_exam_format`,

    ec.`nat_number_of_q_p_set`,

    ec.`number_of_set`,

    ec.`number_of_suffle_set`,

    ec.`number_of_selective_exam_paper`,

    ec.`created_by`

FROM
    `adm_tran_examination_schedule` as es
    JOIN adm_mst_examination_configuration as ec 
    on ec.examination_configuration_id = es.examination_configuration_id 
    and ec.exam_paper_format='ff' AND ec.is_template ='y'

    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
    JOIN adm_mst_courses as mc on mc.mst_courses_id = esd.mst_courses_id
  LEFT JOIN adm_mst_examination_configuration as ec_null on ec_null.examination_schedule_id=esd.examination_schedule_id and ec_null.examination_schedule_details_id=esd.examination_schedule_details_id
 
    
 WHERE es.examination_schedule_id = var_examination_schedule_id 
  and ec_null.examination_configuration_id is null
 ORDER BY esd.examination_schedule_details_id ASC;



 

 INSERT INTO `adm_mst_examination_configuration_details`(
    `examination_configuration_id`,
    `group_name`,
    `course_id`,
    `pass_marks`,
    `question_marks`,
    `negative_marks`,
    `partial_marks`,
    `total_marks`,
    `max_attempt_question`,
    `total_number_question`,
    `duration_in_minutes`,
    `note`,
    `publish_date`,
    `end_date`,
    `no_of_attempt`,
    `submission_type`,
    `client_id`,
    `erp_id`,
    `status`,
    `created_by`
)
SELECT
    ec.examination_configuration_id,
    ecd.`group_name`,

ecd.`course_id`,

ecd.`pass_marks`,

ecd.`question_marks`,

ecd.`negative_marks`,

ecd.`partial_marks`,

ecd.`total_marks`,

ecd.`max_attempt_question`,

ecd.`total_number_question`,

ecd.`duration_in_minutes`,

ecd.`note`,

ecd.`publish_date`,

ecd.`end_date`,

ecd.`no_of_attempt`,

ecd.`submission_type`,

ecd.`client_id`,

ecd.`erp_id`,

ecd.`status`,

ecd.`created_by`
FROM
    `adm_tran_examination_schedule` AS es

JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_mst_examination_configuration AS ec
ON
   ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration as ec_ 
    on ec_.examination_configuration_id = es.examination_configuration_id 
    and ec_.exam_paper_format='ff' AND ec_.is_template ='y'
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec_.examination_configuration_id    
    
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = esd.mst_courses_id
LEFT JOIN adm_mst_examination_configuration_details as ecd_ on ecd_.examination_configuration_id=ec.examination_configuration_id   
WHERE
    es.examination_schedule_id = var_examination_schedule_id and ecd_.examination_configuration_id is null
ORDER BY
    ec.examination_configuration_id,esd.examination_schedule_details_id ASC,ecd.examination_configuration_details_id ASC;




INSERT INTO `adm_tran_examination`(
     `examination_name_id`,
    `exam_configuration_id`,
    `exam_method`,
    `name`,
    `set_name_id`,
    `duration`,
    `client_id`,
    `created_by`
)
SELECT
     35 as `examination_name_id`,
    ec.examination_configuration_id,
     'off' as `exam_method`,
     mc.name,
     1 as `set_name_id`,
     ec.duration,
     es.client_id,
     ec.created_by
FROM
    `adm_tran_examination_schedule` AS es
    
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_mst_examination_configuration AS ec
ON
   ec.examination_schedule_details_id = esd.examination_schedule_details_id
       
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = esd.mst_courses_id
LEFT JOIN adm_tran_examination as e on e.exam_configuration_id=ec.examination_configuration_id   
  
WHERE
    es.examination_schedule_id = var_examination_schedule_id and e.examination_id is null 
ORDER BY
    esd.examination_schedule_details_id ASC;





INSERT INTO `adm_off_line_question_sl`(
    `examination_id`,
    `examination_configuration_details_id`,
    `created_by`
)
SELECT
    e.examination_id,
    ecd.examination_configuration_details_id,
    e.created_by
FROM adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
    ON esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
    ON ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
    ON ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination as e on e.exam_configuration_id=ec.examination_configuration_id
LEFT JOIN adm_off_line_question_sl as olq_sl on olq_sl.examination_id=e.examination_id and olq_sl.examination_configuration_details_id=ecd.examination_configuration_details_id
WHERE es.examination_schedule_id = var_examination_schedule_id 
and olq_sl.off_line_question_sl_id is null
ORDER BY esd.examination_schedule_details_id ASC;



INSERT INTO `adm_off_line_question_lebel`(
    `off_line_question_sl_id`,
    `created_by`
)
SELECT
    olq_sl.off_line_question_sl_id,
    e.created_by
FROM
    adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN adm_off_line_question_sl AS olq_sl
ON
    olq_sl.examination_id = e.examination_id AND olq_sl.examination_configuration_details_id = ecd.examination_configuration_details_id
LEFT JOIN adm_off_line_question_lebel AS olql
ON
    olql.off_line_question_sl_id = olq_sl.off_line_question_sl_id
WHERE
    es.examination_schedule_id = var_examination_schedule_id AND olql.off_line_question_lebel_id IS NULL
ORDER BY
    esd.examination_schedule_details_id ASC;





INSERT INTO `adm_tran_examination_question`(
    `examination_configuration_details_id`,
    `examination_id`,
    `off_line_question_lebel_id`,
    `off_line_question_sl`,
    `question_id`,
    `weightage`,
    `client_id`,
    `created_by`
)
SELECT
    t1.`examination_configuration_details_id`,
    t1.`examination_id`,
    t1.`off_line_question_lebel_id`,
    t1.`off_line_question_sl`,
    t1.`question_id`,
    t1.`weightage`,
    t1.`client_id`,
    t1.`created_by`
FROM
    (
    SELECT
        ecd.examination_configuration_details_id,
        e.examination_id,
        olql.off_line_question_lebel_id,
    ROW_NUMBER() OVER(
        PARTITION BY e.examination_id
        ORDER BY 
        esd.examination_schedule_details_id ASC,
        ecd.examination_configuration_details_id ASC,
        olq_sl.off_line_question_sl_id ASC,
        olql.off_line_question_lebel_id ASC,
        ic.id ASC
    ) AS off_line_question_sl,
    1 AS question_id,
    ecd.question_marks AS weightage,
    e.client_id,
    e.created_by
FROM
    adm_tran_examination_schedule AS es
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN adm_off_line_question_sl AS olq_sl
ON
    olq_sl.examination_id = e.examination_id AND olq_sl.examination_configuration_details_id = ecd.examination_configuration_details_id
JOIN adm_off_line_question_lebel AS olql
ON
    olql.off_line_question_sl_id = olq_sl.off_line_question_sl_id
JOIN adm_incr AS ic
ON
    ic.id <= ecd.total_number_question
WHERE
    es.examination_schedule_id = var_examination_schedule_id
ORDER BY
    esd.examination_schedule_details_id ASC) AS t1
    LEFT JOIN adm_tran_examination_question AS eq
    ON
        eq.examination_configuration_details_id = t1.examination_configuration_details_id AND eq.examination_id = t1.examination_id AND eq.off_line_question_lebel_id = t1.off_line_question_lebel_id AND eq.off_line_question_sl = t1.off_line_question_sl
    WHERE
        eq.examination_question_id IS NULL;
        

end;;

DROP PROCEDURE IF EXISTS `createExamSheduleDetails_review`;;
CREATE PROCEDURE `createExamSheduleDetails_review`(IN `var_examination_schedule_review_id` int)
BEGIN

INSERT INTO `adm_tran_examination_schedule_details_review`(
    `examination_schedule_review_id`,
    `mst_courses_id`,
    `client_id`,
    `is_active`,
    `created_by`
)

SELECT
    main_es.examination_schedule_review_id AS `examination_schedule_review_id`,
    t1.mst_courses_id AS `mst_courses_id`,
    t1.client_id AS `client_id`,
    'y' AS `is_active`,
    t1.client_id AS created_by
FROM
    (
    SELECT
        es_.*,
        esup.examination_schedule_university_program_review_id,
        esup.university_program_id
    FROM
        adm_tran_examination_schedule_review AS es_
    LEFT JOIN adm_tran_examination_schedule_university_program_review AS esup
    ON
        es_.examination_schedule_review_id = esup.examination_schedule_review_id
    WHERE
        es_.examination_schedule_review_id = var_examination_schedule_review_id
) AS main_es

JOIN adm_mst_university_program_course AS upc
ON
    IF(
        main_es.examination_schedule_university_program_review_id IS NOT NULL,
        main_es.university_program_id = upc.university_program_id,
        1 = 1
    )
JOIN adm_mst_courses as t1 
ON t1.mst_courses_id = upc.mst_courses_id 
   AND t1.is_active='y' 
   AND t1.is_deleted='n' 
   AND t1.is_exam_paper='y'   
JOIN adm_mst_university_program_course_semester AS upcs
ON
    upcs.university_program_course_id = upc.university_program_course_id
JOIN(
    SELECT
        es_.*,
        esps.examination_schedule_program_or_semester_review_id,
        esps.program_id
    FROM
        adm_tran_examination_schedule_review AS es_
    LEFT JOIN adm_tran_examination_schedule_program_or_semester_review AS esps
    ON
        es_.examination_schedule_review_id = esps.examination_schedule_review_id
    WHERE
        es_.examination_schedule_review_id = var_examination_schedule_review_id
) AS t2
ON
    t2.examination_schedule_review_id = main_es.examination_schedule_review_id 
    AND IF(
        t2.program_id IS NOT NULL,
        t2.program_id = upcs.program_id,
        1 = 1
    )
    
LEFT JOIN adm_tran_examination_schedule_details_review AS esd
ON
    esd.examination_schedule_review_id = main_es.examination_schedule_review_id 
    AND t1.mst_courses_id = esd.mst_courses_id
WHERE
    main_es.examination_schedule_review_id = var_examination_schedule_review_id 
    AND esd.examination_schedule_details_review_id IS NULL
GROUP BY
    t1.mst_courses_id;

INSERT INTO `adm_mst_examination_configuration`(
    `map_template_id`,
    
    `examination_name_id`,
    
    `examination_schedule_id`,
    
    `examination_schedule_details_id`,
    
    `course_survey_id`,
    
    `rapa_schedule_id`,
    
    `rapa_schedule_details_id`,
    
    `break_between_pls_gd`,
    
    `exam_method`,
    
    `is_graded_exam`,
    
    `is_live_streaming_required`,
    
    `is_photo_verification_required`,
    
    `question_type`,
    
    `answer_sheet`,
    
    `integrated_course_id`,
    
    `attachment_allow_for_subjective_exam`,
    
    `proctoring_type`,
    
    `no_student_per_invigilator`,
    
    `no_student_in_gd`,
    
    `exam_template_type`,
    
    `exam_paper_format`,
    
    `configuration_name`,
    
    `schedule_type`,
    
    `description`,
    
    `question_navigation`,
    
    `is_course_specific_question`,
    
    `shuffle_question`,
    
    `shuffle_question_option`,
    
    `exam_review_by_student`,
    
    `total_marks`,
    
    `pass_marks`,
    
    `have_grace_time`,
    
    `grace_time`,
    
    `is_fixed_end_time`,
    
    `duration`,
    
    `is_end_time_alert`,
    
    `endtimealert_duration`,
    
    `all_question_one_file_upload`,
    
    `individual_question_file_upload`,
    
    `client_id`,
    
    `erp_id`,
    
    `is_default`,
    
    `is_active`,
    
    `is_testgurad`,
    
    `is_pop_quiz`,
    
    `publish_date`,
    
    `end_date`,
    
    `submission_type`,
    
    `is_nat_exam_format`,
    
    `nat_number_of_q_p_set`,
    
    `number_of_set`,
    
    `number_of_suffle_set`,
    
    `number_of_selective_exam_paper`,
    
    `created_by`
)

SELECT
    
    ec.`map_template_id`,

    es.examination_name_id as `examination_name_id`,

    es.`examination_schedule_id`,

    esd.`examination_schedule_details_id`,

    ec.`course_survey_id`,

    ec.`rapa_schedule_id`,

    ec.`rapa_schedule_details_id`,

    ec.`break_between_pls_gd`,

    ec.`exam_method`,

    ec.`is_graded_exam`,

    ec.`is_live_streaming_required`,

    ec.`is_photo_verification_required`,

    ec.`question_type`,

    ec.`answer_sheet`,

    ec.`integrated_course_id`,

    ec.`attachment_allow_for_subjective_exam`,

    ec.`proctoring_type`,

    ec.`no_student_per_invigilator`,

    ec.`no_student_in_gd`,

    ec.`exam_template_type`,

    ec.`exam_paper_format`,

    mc.course_code as `configuration_name`,

    ec.`schedule_type`,

    ec.`description`,

    ec.`question_navigation`,

    ec.`is_course_specific_question`,

    ec.`shuffle_question`,

    ec.`shuffle_question_option`,

    ec.`exam_review_by_student`,

    ec.`total_marks`,

    ec.`pass_marks`,

    ec.`have_grace_time`,

    ec.`grace_time`,

    ec.`is_fixed_end_time`,

    ec.`duration`,

    ec.`is_end_time_alert`,

    ec.`endtimealert_duration`,

    ec.`all_question_one_file_upload`,

    ec.`individual_question_file_upload`,

    ec.`client_id`,

    ec.`erp_id`,

    ec.`is_default`,

    ec.`is_active`,

    ec.`is_testgurad`,

    ec.`is_pop_quiz`,

    ec.`publish_date`,

    ec.`end_date`,

    ec.`submission_type`,

    ec.`is_nat_exam_format`,

    ec.`nat_number_of_q_p_set`,

    ec.`number_of_set`,

    ec.`number_of_suffle_set`,

    ec.`number_of_selective_exam_paper`,

    ec.`created_by`

FROM
    `adm_tran_examination_schedule_review` as esr
    JOIN adm_tran_examination_schedule as es
    on esr.examination_schedule_id = es.examination_schedule_id
    JOIN adm_mst_examination_configuration as ec 
    on ec.examination_configuration_id = es.examination_configuration_id 
    and ec.exam_paper_format='ff' AND ec.is_template ='y'

    JOIN adm_tran_examination_schedule_details as esd on esd.examination_schedule_id = es.examination_schedule_id
    JOIN adm_mst_courses as mc on mc.mst_courses_id = esd.mst_courses_id
  LEFT JOIN adm_mst_examination_configuration as ec_null on ec_null.examination_schedule_id=esd.examination_schedule_id and ec_null.examination_schedule_details_id=esd.examination_schedule_details_id
 
    
 WHERE esr.examination_schedule_id = var_examination_schedule_review_id 
  and ec_null.examination_configuration_id is null
 ORDER BY esd.examination_schedule_details_id ASC;



 

 INSERT INTO `adm_mst_examination_configuration_details`(
    `examination_configuration_id`,
    `group_name`,
    `course_id`,
    `pass_marks`,
    `question_marks`,
    `negative_marks`,
    `partial_marks`,
    `total_marks`,
    `max_attempt_question`,
    `total_number_question`,
    `duration_in_minutes`,
    `note`,
    `publish_date`,
    `end_date`,
    `no_of_attempt`,
    `submission_type`,
    `client_id`,
    `erp_id`,
    `status`,
    `created_by`
)
SELECT
    ec.examination_configuration_id,
    ecd.`group_name`,

ecd.`course_id`,

ecd.`pass_marks`,

ecd.`question_marks`,

ecd.`negative_marks`,

ecd.`partial_marks`,

ecd.`total_marks`,

ecd.`max_attempt_question`,

ecd.`total_number_question`,

ecd.`duration_in_minutes`,

ecd.`note`,

ecd.`publish_date`,

ecd.`end_date`,

ecd.`no_of_attempt`,

ecd.`submission_type`,

ecd.`client_id`,

ecd.`erp_id`,

ecd.`status`,

ecd.`created_by`
FROM
    `adm_tran_examination_schedule_review` as esr
JOIN adm_tran_examination_schedule as es
ON
    esr.examination_schedule_id = es.examination_schedule_id

JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_mst_examination_configuration AS ec
ON
   ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration as ec_ 
    on ec_.examination_configuration_id = es.examination_configuration_id 
    and ec_.exam_paper_format='ff' AND ec_.is_template ='y'
JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec_.examination_configuration_id    
    
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = esd.mst_courses_id
LEFT JOIN adm_mst_examination_configuration_details as ecd_ on ecd_.examination_configuration_id=ec.examination_configuration_id   
WHERE
    esr.examination_schedule_review_id = var_examination_schedule_review_id and ecd_.examination_configuration_id is null
ORDER BY
    ec.examination_configuration_id,esd.examination_schedule_details_id ASC,ecd.examination_configuration_details_id ASC;




INSERT INTO `adm_tran_examination`(
     `examination_name_id`,
    `exam_configuration_id`,
    `exam_method`,
    `name`,
    `set_name_id`,
    `duration`,
    `client_id`,
    `created_by`
)
SELECT
     35 as `examination_name_id`,
    ec.examination_configuration_id,
     'off' as `exam_method`,
     mc.name,
     1 as `set_name_id`,
     ec.duration,
     es.client_id,
     ec.created_by
FROM
    `adm_tran_examination_schedule_review` as esr
JOIN adm_tran_examination_schedule as es
ON
    esr.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
    
JOIN adm_mst_examination_configuration AS ec
ON
   ec.examination_schedule_details_id = esd.examination_schedule_details_id
       
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = esd.mst_courses_id
LEFT JOIN adm_tran_examination as e on e.exam_configuration_id=ec.examination_configuration_id   
  
WHERE
    esr.examination_schedule_review_id = var_examination_schedule_review_id and e.examination_id is null 
ORDER BY
    esd.examination_schedule_details_id ASC;





INSERT INTO `adm_off_line_question_sl`(
    `examination_id`,
    `examination_configuration_details_id`,
    `created_by`
)
SELECT
    e.examination_id,
    ecd.examination_configuration_details_id,
    e.created_by
FROM 
    adm_tran_examination_schedule_review as esr
    JOIN adm_tran_examination_schedule as es
    on esr.examination_schedule_id = es.examination_schedule_id 
    JOIN adm_tran_examination_schedule_details AS esd
    ON esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
    ON ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
    ON ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination as e on e.exam_configuration_id=ec.examination_configuration_id
LEFT JOIN adm_off_line_question_sl as olq_sl on olq_sl.examination_id=e.examination_id and olq_sl.examination_configuration_details_id=ecd.examination_configuration_details_id
WHERE esr.examination_schedule_review_id = var_examination_schedule_review_id 
and olq_sl.off_line_question_sl_id is null
ORDER BY esd.examination_schedule_details_id ASC;



INSERT INTO `adm_off_line_question_lebel`(
    `off_line_question_sl_id`,
    `created_by`
)
SELECT
    olq_sl.off_line_question_sl_id,
    e.created_by
FROM
    adm_tran_examination_schedule_review as esr
    JOIN adm_tran_examination_schedule as es
    on esr.examination_schedule_id = es.examination_schedule_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN adm_off_line_question_sl AS olq_sl
ON
    olq_sl.examination_id = e.examination_id AND olq_sl.examination_configuration_details_id = ecd.examination_configuration_details_id
LEFT JOIN adm_off_line_question_lebel AS olql
ON
    olql.off_line_question_sl_id = olq_sl.off_line_question_sl_id
WHERE
    esr.examination_schedule_review_id = var_examination_schedule_review_id AND olql.off_line_question_lebel_id IS NULL
ORDER BY
    esd.examination_schedule_details_id ASC;





INSERT INTO `adm_tran_examination_question`(
    `examination_configuration_details_id`,
    `examination_id`,
    `off_line_question_lebel_id`,
    `off_line_question_sl`,
    `question_id`,
    `weightage`,
    `client_id`,
    `created_by`
)
SELECT
    t1.`examination_configuration_details_id`,
    t1.`examination_id`,
    t1.`off_line_question_lebel_id`,
    t1.`off_line_question_sl`,
    t1.`question_id`,
    t1.`weightage`,
    t1.`client_id`,
    t1.`created_by`
FROM
    (
    SELECT
        ecd.examination_configuration_details_id,
        e.examination_id,
        olql.off_line_question_lebel_id,
    ROW_NUMBER() OVER(
        PARTITION BY e.examination_id
        ORDER BY 
        esd.examination_schedule_details_id ASC,
        ecd.examination_configuration_details_id ASC,
        olq_sl.off_line_question_sl_id ASC,
        olql.off_line_question_lebel_id ASC,
        ic.id ASC
    ) AS off_line_question_sl,
    1 AS question_id,
    ecd.question_marks AS weightage,
    e.client_id,
    e.created_by
FROM
    adm_tran_examination_schedule_review as esr
JOIN adm_tran_examination_schedule as es
ON esr.examination_schedule_id = es.examination_schedule_id
JOIN adm_tran_examination_schedule_details AS esd
ON
    esd.examination_schedule_id = es.examination_schedule_id
JOIN adm_mst_examination_configuration AS ec
ON
    ec.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN adm_mst_examination_configuration_details AS ecd
ON
    ecd.examination_configuration_id = ec.examination_configuration_id
JOIN adm_tran_examination AS e
ON
    e.exam_configuration_id = ec.examination_configuration_id
JOIN adm_off_line_question_sl AS olq_sl
ON
    olq_sl.examination_id = e.examination_id AND olq_sl.examination_configuration_details_id = ecd.examination_configuration_details_id
JOIN adm_off_line_question_lebel AS olql
ON
    olql.off_line_question_sl_id = olq_sl.off_line_question_sl_id
JOIN adm_incr AS ic
ON
    ic.id <= ecd.total_number_question
WHERE
    esr.examination_schedule_review_id = var_examination_schedule_review_id
ORDER BY
    esd.examination_schedule_details_id ASC) AS t1
    LEFT JOIN adm_tran_examination_question AS eq
    ON
        eq.examination_configuration_details_id = t1.examination_configuration_details_id AND eq.examination_id = t1.examination_id AND eq.off_line_question_lebel_id = t1.off_line_question_lebel_id AND eq.off_line_question_sl = t1.off_line_question_sl
    WHERE
        eq.examination_question_id IS NULL;
        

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

DROP PROCEDURE IF EXISTS `marksheet_generate`;;
CREATE PROCEDURE `marksheet_generate`(IN `var_marksheet_header_id` INT)
BEGIN


DELETE
    mcs.*
FROM
    `adm_tran_marksheet_ind_student` AS mis
JOIN adm_tran_course_student_grade AS csg
ON
    csg.student_id = mis.student_id AND csg.university_program_id = mis.university_program_id AND csg.program_id = mis.program_id AND csg.is_publish = 'y' AND csg.is_cencle_result = 'n' AND csg.process_status = 'f' AND csg.is_active = 'y'
JOIN adm_tran_marksheet_course_student AS mcs
ON
    mcs.student_id = csg.student_id AND mcs.university_program_id = csg.university_program_id AND mcs.program_id = csg.program_id AND mcs.mst_course_id = csg.mst_course_id AND mcs.is_deleted = 'n'
WHERE
    mis.marksheet_header_id = var_marksheet_header_id AND mcs.marksheet_type = 'p';







UPDATE
    `adm_tran_marksheet_ind_student` AS mis
JOIN adm_tran_course_student_grade AS csg
ON
    csg.student_id = mis.student_id AND csg.university_program_id = mis.university_program_id AND csg.program_id = mis.program_id AND csg.is_publish = 'y' AND csg.is_cencle_result = 'n' AND csg.process_status = 'f' AND csg.is_active = 'y'
JOIN adm_tran_marksheet_course_student AS mcs
ON
    mcs.student_id = csg.student_id AND mcs.university_program_id = csg.university_program_id AND mcs.program_id = csg.program_id AND mcs.mst_course_id = csg.mst_course_id AND mcs.is_deleted = 'n'
    set mcs.is_deleted='y'
WHERE
    mis.marksheet_header_id = var_marksheet_header_id AND mcs.marksheet_type = 'f';




INSERT INTO `adm_tran_marksheet_course_student`(
    `student_id`,
    `mst_course_id`,
    `university_program_id`,
    `program_id`,
    `actual_get_score`,
    `course_credits`,
    `grade_point`,
    `name`,
    `client_id`,
    `created_by`
)

SELECT 
    csg.`student_id`,
    csg.`mst_course_id`,
    csg.`university_program_id`,
    csg.`program_id`,
    csg.`actual_get_score`,
    csg.`course_credits`,
    csg.`grade_point`,
    csg.`name`,
    csg.`client_id`,
    csg.`created_by`
FROM
    `adm_tran_marksheet_ind_student` AS mis
JOIN adm_tran_course_student_grade AS csg
ON
    csg.student_id = mis.student_id AND csg.university_program_id = mis.university_program_id AND csg.program_id = mis.program_id AND csg.is_publish = 'y' AND csg.is_cencle_result = 'n' AND csg.process_status = 'f' AND csg.is_active = 'y'
left JOIN adm_tran_marksheet_course_student AS mcs
ON
    mcs.student_id = csg.student_id AND mcs.university_program_id = csg.university_program_id AND mcs.program_id = csg.program_id AND mcs.mst_course_id = csg.mst_course_id AND mcs.is_deleted = 'n' AND mcs.marksheet_type = 'f'
   
WHERE
    mis.marksheet_header_id = var_marksheet_header_id and mcs.marksheet_course_student_id is null;        


end;;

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
    JOIN roles AS r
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

DROP PROCEDURE IF EXISTS `pre_exam_automation`;;
CREATE PROCEDURE `pre_exam_automation`(IN `var_examination_schedule_id` INT)
BEGIN

    DECLARE var_client_id INT;
    DECLARE var_default_venue INT;
    DECLARE var_number_of_student INT DEFAULT 100;

    SELECT client_id into var_client_id FROM `adm_tran_examination_schedule` WHERE examination_schedule_id = var_examination_schedule_id;
    
    
    IF EXISTS (
        SELECT
            1
        FROM
            adm_tran_examination_schedule_application
        WHERE
            examination_schedule_id = var_examination_schedule_id AND client_id = var_client_id AND application_status IN('sa', 'wp')
    ) THEN
        UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'f', pre_exam_automation_failure_reason = 'Application Status Pending' WHERE examination_schedule_id = var_examination_schedule_id;
    ELSE
            IF EXISTS (
        SELECT
                    1
                FROM
                    adm_tran_examination_schedule_application
                WHERE
                    examination_schedule_id = var_examination_schedule_id AND client_id = var_client_id AND application_status = 'c'
                ) THEN
        
                    IF EXISTS (
                        SELECT
                            COUNT(v.venue_id) AS number_venue
                        FROM
                            adm_tran_venue as v
                        JOIN adm_client_settings_value as csv ON csv.client_id = v.client_id
                        WHERE
                            v.is_default_venue = 'y' AND v.is_exam_venue = 'y' AND csv.pre_exam_automation = 'y'
                        HAVING
                            number_venue = 1
                    ) THEN
                            SELECT
                                v.venue_id
                            INTO var_default_venue
                            FROM
                                adm_tran_venue as v
                            JOIN adm_client_settings_value as csv ON csv.client_id = v.client_id
                            WHERE
                                v.is_default_venue = 'y' AND v.is_exam_venue = 'y' AND csv.pre_exam_automation = 'y';

                            
                            INSERT INTO `adm_tran_exam_schedule_venue`(
                                `examination_schedule_details_id`,
                                `venue_id`,
                                `created_by`
                            )
                            SELECT
                                esd.examination_schedule_details_id,
                                var_default_venue as venue_id,
                                es.created_by
                            FROM
                                `adm_tran_examination_schedule_details` as esd
                            JOIN `adm_tran_examination_schedule` as es ON es.examination_schedule_id = esd.examination_schedule_id
                            LEFT JOIN `adm_tran_exam_schedule_venue` as esv ON esv.examination_schedule_details_id = esd.examination_schedule_details_id
                            WHERE
                                es.examination_schedule_id = var_examination_schedule_id AND esv.examination_schedule_details_id IS NULL;
                
                            
                            INSERT INTO `adm_mst_venue_selection`(
                                `examination_schedule_id`,
                                `examination_schedule_details_id`,
                                `venue_id`,
                                `registration_no`,
                                `client_id`, 
                                `created_by`
                            )
                            SELECT
                                es.examination_schedule_id,
                                esd.examination_schedule_details_id,
                                var_default_venue as venue_id,
                                esa.registration_no,
                                var_client_id as client_id,
                                es.created_by
                            FROM
                                adm_tran_examination_schedule AS es
                            JOIN adm_tran_examination_schedule_details AS esd
                            ON
                                esd.examination_schedule_id = es.examination_schedule_id
                            JOIN adm_tran_exam_schedule_student AS esa
                            ON
                                esa.examination_schedule_id = es.examination_schedule_id
                                and (
                                    esa.sub_1 = esd.mst_courses_id
                                    or esa.sub_2 = esd.mst_courses_id
                                    or esa.sub_3 = esd.mst_courses_id
                                    or esa.sub_4 = esd.mst_courses_id
                                    or esa.sub_5 = esd.mst_courses_id
                                    or esa.sub_6 = esd.mst_courses_id
                                    or esa.sub_7 = esd.mst_courses_id
                                    or esa.sub_8 = esd.mst_courses_id
                                    or esa.sub_9 = esd.mst_courses_id
                                    or esa.sub_10 = esd.mst_courses_id
                                    or esa.sub_11 = esd.mst_courses_id
                                    or esa.sub_12 = esd.mst_courses_id
                                    or esa.sub_13 = esd.mst_courses_id
                                    or esa.sub_14 = esd.mst_courses_id
                                    or esa.sub_15 = esd.mst_courses_id
                                    or esa.sub_16 = esd.mst_courses_id
                                    or esa.sub_17 = esd.mst_courses_id
                                    or esa.sub_18 = esd.mst_courses_id
                                    or esa.sub_19 = esd.mst_courses_id
                                    or esa.sub_20 = esd.mst_courses_id)


                            LEFT JOIN adm_mst_venue_selection as vs
                            ON 
                                vs.examination_schedule_details_id = esd.examination_schedule_details_id
                            WHERE es.examination_schedule_id = var_examination_schedule_id AND esa.is_active = 'y' AND vs.examination_schedule_details_id IS NULL
                            ORDER BY
                                esd.examination_schedule_details_id ASC;
                    
                            
                            DROP TABLE IF EXISTS temp_foil_raw_data;
                            CREATE TEMPORARY TABLE IF NOT EXISTS temp_foil_raw_data AS 
                            SELECT 
                                t3.examination_schedule_id, 
                                t3.examination_schedule_details_id, 
                                t3.exam_schedule_venue_id, 
                                t3.registration_no, 
                                t3.sequence_number AS gen_tem_foil_no, 
                                pre_foil.pre_foil_number, 
                                pre_foil_.pre_foil_no 
                            FROM (
                                    SELECT 
                                        t2.*, 
                                        IF(
                                            @st = t2.exam_schedule_venue_id, 
                                            IF(@foil < var_number_of_student, @sl, @sl := @sl + 1), 
                                            @sl := 1
                                        ) AS sequence_number, 
                                        IF(
                                            @st = t2.exam_schedule_venue_id, 
                                            IF(@foil < var_number_of_student, @foil := @foil + 1, @foil := 1), 
                                            @foil := 1
                                        ) AS sequence_number_, 
                                        @st := t2.exam_schedule_venue_id 
                                    FROM (
                                            SELECT 
                                                es.examination_schedule_id, 
                                                esd.examination_schedule_details_id, 
                                                esv.exam_schedule_venue_id, 
                                                vs.registration_no, 
                                                t1.foil_no 
                                            FROM adm_tran_examination_schedule AS es 
                                            JOIN adm_tran_examination_schedule_details AS esd 
                                                ON esd.examination_schedule_id = es.examination_schedule_id 
                                            JOIN adm_tran_exam_schedule_venue AS esv 
                                                ON esv.examination_schedule_details_id = esd.examination_schedule_details_id 
                                            JOIN adm_mst_venue_selection AS vs 
                                                ON vs.examination_schedule_details_id = esv.examination_schedule_details_id 
                                            AND vs.venue_id = esv.venue_id 
                                            LEFT JOIN (
                                                    SELECT 
                                                        esf.exam_schedule_foil_id, 
                                                        esf.examination_schedule_details_id, 
                                                        esf.venue_id, 
                                                        esf.foil_no, 
                                                        frqp.registration_no 
                                                    FROM adm_tran_exam_schedule_foil AS esf 
                                                    JOIN adm_tran_foil_registration_question_papper AS frqp 
                                                        ON frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id
                                            ) AS t1 
                                                ON t1.examination_schedule_details_id = vs.examination_schedule_details_id 
                                            AND t1.venue_id = esv.venue_id 
                                            AND t1.registration_no = vs.registration_no 
                                            WHERE es.examination_schedule_id = var_examination_schedule_id 
                                                AND t1.exam_schedule_foil_id IS NULL
                                    ) AS t2 
                                    JOIN (
                                            SELECT 
                                                @sl := 0, 
                                                @st := 0, 
                                                @foil := 0
                                    ) AS v 
                                    ORDER BY t2.exam_schedule_venue_id
                            ) AS t3 
                            LEFT JOIN (
                                    SELECT 
                                        esv.exam_schedule_venue_id, 
                                        MAX(esf.foil_number) AS pre_foil_number 
                                    FROM adm_tran_exam_schedule_foil AS esf 
                                    JOIN adm_tran_examination_schedule_details AS esd 
                                        ON esd.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    JOIN adm_tran_examination_schedule AS es 
                                        ON es.examination_schedule_id = esd.examination_schedule_id 
                                    JOIN adm_tran_exam_schedule_venue AS esv 
                                        ON esv.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    AND esv.venue_id = esf.venue_id 
                                    WHERE es.client_id = var_client_id
                            ) AS pre_foil 
                                ON pre_foil.exam_schedule_venue_id = t3.exam_schedule_venue_id 
                            LEFT JOIN (
                                    SELECT 
                                        esv.exam_schedule_venue_id, 
                                        MAX(esf.foil_no) AS pre_foil_no 
                                    FROM adm_tran_exam_schedule_foil AS esf 
                                    JOIN adm_tran_examination_schedule_details AS esd 
                                        ON esd.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    JOIN adm_tran_examination_schedule AS es 
                                        ON es.examination_schedule_id = esd.examination_schedule_id 
                                    JOIN adm_tran_exam_schedule_venue AS esv 
                                        ON esv.examination_schedule_details_id = esf.examination_schedule_details_id 
                                    AND esv.venue_id = esf.venue_id 
                                    WHERE es.examination_schedule_id = var_examination_schedule_id 
                                    GROUP BY esv.exam_schedule_venue_id
                            ) AS pre_foil_ 
                                ON pre_foil_.exam_schedule_venue_id = t3.exam_schedule_venue_id;

                            DROP TABLE IF EXISTS temp_foil_final_data;
                            CREATE TEMPORARY TABLE IF NOT EXISTS temp_foil_final_data AS 
                            SELECT 
                                t1.examination_schedule_id, 
                                t1.examination_schedule_details_id, 
                                t1.exam_schedule_venue_id, 
                                t1.registration_no, 
                                t1.gen_tem_foil_no, 
                                t1.final_foil_number, 
                                t1.final_foil_no 
                            FROM (
                                    SELECT 
                                        t1.*, 
                                        (t1.pre_foilnumber + @fn_sl) AS final_foil_number, 
                                        @fn_sl := @fn_sl + 1, 
                                        (t1.gen_tem_foil_no + pre_foil_no) AS final_foil_no 
                                    FROM (
                                            SELECT 
                                                examination_schedule_id, 
                                                examination_schedule_details_id, 
                                                exam_schedule_venue_id, 
                                                registration_no, 
                                                gen_tem_foil_no, 
                                                COALESCE(tus.pre_foil_number, 0) AS pre_foilnumber, 
                                                COALESCE(tus.pre_foil_no, 0) AS pre_foil_no 
                                            FROM temp_foil_raw_data AS tus 
                                            GROUP BY tus.exam_schedule_venue_id, tus.gen_tem_foil_no
                                    ) AS t1 
                                    JOIN (
                                            SELECT @fn_sl := 1
                                    ) AS v
                            ) AS t1;

                            INSERT INTO adm_tran_exam_schedule_foil (
                                examination_schedule_details_id, 
                                venue_id, 
                                foil_number, 
                                foil_no,
                                range_from, 
                                range_to,
                                foil_code, 
                                created_by
                            ) 
                            SELECT 
                                ffd.examination_schedule_details_id, 
                                esv.venue_id, 
                                ffd.final_foil_number, 
                                ffd.final_foil_no,
                                1000 * (ffd.final_foil_no-1) +1 as range_from,
                                1000 * ffd.final_foil_no as range_to,
                                'xxx' AS foil_code, 
                                var_client_id AS created_by 
                            FROM temp_foil_final_data AS ffd 
                            JOIN adm_tran_exam_schedule_venue AS esv 
                                ON esv.exam_schedule_venue_id = ffd.exam_schedule_venue_id;


                            INSERT INTO adm_tran_foil_registration_question_papper(
                            examination_schedule_details_id,
                            exam_schedule_foil_id,
                            registration_no,
                            examination_id,
                            created_by
                            )
                            SELECT
                            t1.examination_schedule_details_id,
                            esf.exam_schedule_foil_id,
                            t1.registration_no,
                            t1.examination_id,
                            t1.created_by
                            FROM
                            (
                            SELECT
                            esd.examination_schedule_details_id,
                            esa.registration_no,
                            vs.venue_id,
                            esd.created_by,
                            e.examination_id,
                            ROW_NUMBER() OVER(
                            PARTITION BY esd.examination_schedule_details_id,
                            esd.examination_schedule_details_id
                            ORDER BY
                            esd.examination_schedule_details_id
                            ) AS sl_no
                            FROM
                            adm_tran_examination_schedule_details AS esd
                            JOIN adm_tran_exam_schedule_student AS esa
                            ON
                            esa.examination_schedule_id = esd.examination_schedule_id AND(
                            esa.sub_1 = esd.mst_courses_id OR esa.sub_2 = esd.mst_courses_id OR esa.sub_3 = esd.mst_courses_id OR esa.sub_4 = esd.mst_courses_id OR esa.sub_5 = esd.mst_courses_id OR esa.sub_6 = esd.mst_courses_id OR esa.sub_7 = esd.mst_courses_id OR esa.sub_8 = esd.mst_courses_id OR esa.sub_9 = esd.mst_courses_id OR esa.sub_10 = esd.mst_courses_id OR esa.sub_11 = esd.mst_courses_id OR esa.sub_12 = esd.mst_courses_id OR esa.sub_13 = esd.mst_courses_id OR esa.sub_14 = esd.mst_courses_id OR esa.sub_15 = esd.mst_courses_id OR esa.sub_16 = esd.mst_courses_id OR esa.sub_17 = esd.mst_courses_id OR esa.sub_18 = esd.mst_courses_id OR esa.sub_19 = esd.mst_courses_id OR esa.sub_20 = esd.mst_courses_id
                            )
                            JOIN adm_mst_venue_selection AS vs
                            ON
                            vs.examination_schedule_details_id = esd.examination_schedule_details_id AND vs.registration_no = esa.registration_no
                            JOIN adm_mst_examination_configuration as ec on ec.examination_schedule_id=esd.examination_schedule_id
                            and ec.examination_schedule_details_id=esd.examination_schedule_details_id
                            JOIN adm_tran_examination as e on e.exam_configuration_id =ec.examination_configuration_id
                            WHERE
                            esd.examination_schedule_id = var_examination_schedule_id) AS t1
                            JOIN adm_tran_exam_schedule_foil AS esf
                            ON
                            esf.examination_schedule_details_id = t1.examination_schedule_details_id AND esf.venue_id = t1.venue_id AND t1.sl_no BETWEEN esf.range_from AND esf.range_to
                            LEFT JOIN adm_tran_foil_registration_question_papper AS frqp
                            ON
                            frqp.exam_schedule_foil_id = esf.exam_schedule_foil_id AND frqp.registration_no = t1.registration_no AND frqp.examination_schedule_details_id = t1.examination_schedule_details_id
                            WHERE
                            frqp.foil_registration_question_papper_id IS NULL;

                            INSERT INTO `adm_tran_top_sheet_details`( `exam_schedule_foil_id`, `number_of_student`, `absent_student`,`created_by`)

                            SELECT
                            rqp.exam_schedule_foil_id,
                            COUNT(rqp.exam_schedule_foil_id) as num_student,
                            0 as absent_student,
                            rqp.created_by as created_by
                            FROM
                            `adm_tran_foil_registration_question_papper` as rqp
                            LEFT JOIN adm_tran_top_sheet_details as tsd on tsd.exam_schedule_foil_id =rqp.exam_schedule_foil_id
                            WHERE tsd.top_sheet_details_id is null
                            GROUP BY rqp.exam_schedule_foil_id;    


                        UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'c', pre_exam_automation_failure_reason = NULL WHERE examination_schedule_id = var_examination_schedule_id;
                    ELSE
                        UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'f', pre_exam_automation_failure_reason = 'No Default Venue' WHERE examination_schedule_id = var_examination_schedule_id;
                    END IF;
                ELSE
                    UPDATE `adm_tran_examination_schedule` SET pre_exam_automation_status = 'f', pre_exam_automation_failure_reason = 'No Payment' WHERE examination_schedule_id = var_examination_schedule_id;
            END IF;
    END IF;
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
CREATE PROCEDURE `rubric_indicator_value_to_real_value`(IN `var_course_id` int, IN `var_gc_header_id` int, IN `var_marking_scheme_id` int)
BEGIN
INSERT INTO `adm_mst_ind_student_custom_marking_scheme_val`(
    `tran_gc_marking_scheme_id`,
    `student_id`,
    `mst_courses_id`,
    `get_score`,
    `client_id`,
    `created_by`
)
SELECT
        t1.tran_gc_marking_scheme_id,
        t1.`student_id`,
        t1.`mst_courses_id`,
        t1.points as get_score,
        t1.`client_id`,
        t1.`created_by`
FROM
    (
    SELECT
        ms.tran_gc_marking_scheme_id,
        imscmi.`student_id`,
        c.`mst_courses_id`,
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
    JOIN adm_gc_marking_scheme_mst_course AS msc
    ON
        msc.gc_marking_scheme_header_id = msh.gc_marking_scheme_header_id  AND msh.gc_marking_scheme_header_id = var_gc_header_id
        and msc.mst_course_id = imscmi.mst_courses_id
    JOIN courses as c on c.mst_courses_id = msc.mst_course_id    
        AND c.id = var_course_id

    GROUP BY
        ms.tran_gc_marking_scheme_id,
        imscmi.student_id,
        c.id
) AS t1
LEFT JOIN adm_mst_ind_student_custom_marking_scheme_val AS scmsv
ON
    scmsv.tran_gc_marking_scheme_id = t1.tran_gc_marking_scheme_id AND scmsv.student_id = t1.student_id AND scmsv.mst_courses_id = t1.mst_courses_id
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
INSERT INTO `adm_tran_exam_schedule_student`(
    `examination_schedule_application_id`,
    `examination_schedule_id`,
    `registration_no`,
    `identification_number_of`,
    `is_lms_student`,
    `migration_name`,
    `full_name`,
    `father_name`,
    `mother_name`,
    `phone_no`,
    `pincode`,
    `state_id`,
    `district_id`,
    `city_id`,
    `university_program_id`,
    `program_id`,
    `sub_1`,
    `sub_2`,
    `sub_3`,
    `sub_4`,
    `sub_5`,
    `sub_6`,
    `sub_7`,
    `sub_8`,
    `sub_9`,
    `sub_10`,
    `sub_11`,
    `sub_12`,
    `sub_13`,
    `sub_14`,
    `sub_15`,
    `sub_16`,
    `university_program_name`,
    `semester_name`,
    `is_active`,
    `client_id`,
    `created_by`
)
SELECT
    t3.examination_schedule_application_id,
    t3.examination_schedule_id,
    t3.identification_number AS registration_no,
    t3.identification_number_of,
    'y',
    'arivoo-lms',
    t3.full_name,
    'NA',
    'NA',
    t3.mobile,
    t3.pin_code,
    t3.state_id,
    NULL AS district_id,
    t3.city_id,
    t3.university_program_id,
    t3.program_id,
    MAX(
        IF(
            t3.sequence_number = 1,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_1',
    MAX(
        IF(
            t3.sequence_number = 2,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_2',
    MAX(
        IF(
            t3.sequence_number = 3,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_3',
    MAX(
        IF(
            t3.sequence_number = 4,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_4',
    MAX(
        IF(
            t3.sequence_number = 5,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_5',
    MAX(
        IF(
            t3.sequence_number = 6,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_6',
    MAX(
        IF(
            t3.sequence_number = 7,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_7',
    MAX(
        IF(
            t3.sequence_number = 8,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_8',
    MAX(
        IF(
            t3.sequence_number = 9,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_9',
    MAX(
        IF(
            t3.sequence_number = 10,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_10',
    MAX(
        IF(
            t3.sequence_number = 11,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_11',
    MAX(
        IF(
            t3.sequence_number = 12,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_12',
    MAX(
        IF(
            t3.sequence_number = 13,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_13',
    MAX(
        IF(
            t3.sequence_number = 14,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_14',
    MAX(
        IF(
            t3.sequence_number = 15,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_15',
    MAX(
        IF(
            t3.sequence_number = 16,
            t3.mst_courses_id,
            NULL
        )
    ) AS 'sub_16',
    t3.university_program_name,
    t3.semester_name,
    'y' as is_active,
    t3.client_id,
    t3.client_id as created_by
FROM
    (
    SELECT
        esa.examination_schedule_application_id,
        esa.examination_schedule_id,
        esac.examination_schedule_applicnt_course_id,
        esac.mst_courses_id,
        u.id,
        u.identification_number,
        u.identification_number_of,
        u.full_name,
        u.mobile,
        u.pin_code,
        u.state_id,
        u.city_id,
        esa.university_program_id,
        esa.program_id,
        u.client_id,
        IF(@st = u.id, @sl := @sl +1, @sl := 1) AS sequence_number,
        @st := u.id,
        u.dob,
        up.name AS university_program_name,
        p.name AS semester_name
    FROM
        `adm_tran_examination_schedule_application` AS esa
    JOIN `adm_tran_examination_schedule_applicnt_course` AS esac
    ON
        esa.examination_schedule_application_id = esac.examination_schedule_application_id
    JOIN `adm_mst_university_program` AS up
    ON
        esa.university_program_id = up.university_program_id
    JOIN `adm_mst_program` AS p
    ON
        esa.program_id = p.program_id
    JOIN users AS u
    ON
        u.identification_number = esa.registration_no
    JOIN(
    SELECT
        @sl := 0,
        @st := 0
    ) AS v
WHERE
    esa.`ready_for_exam_enrolement` = 'y' AND esa.examination_schedule_id = var_schedule_id
) AS t3
LEFT JOIN adm_tran_exam_schedule_student AS ess
ON
    ess.examination_schedule_application_id = t3.examination_schedule_application_id
WHERE
    ess.exam_schedule_student_id IS NULL
GROUP BY
    t3.id;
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
CREATE PROCEDURE `sp_process_grade_card_genarate`(IN `var_course_id` INT, IN `var_schedule_id` INT, IN `var_schedule_details_id` INT, IN `var_term_id` INT, IN `var_course_user_id` INT, IN `var_tran_gc_marking_scheme_id` INT, IN `var_gc_marking_scheme_header_id` INT)
BEGIN


 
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





    

    WHILE EXISTS (SELECT 1 FROM process_course_list) DO

        SELECT 
            id
        INTO 
            var_course_id
        FROM process_course_list
        LIMIT 1;

        
        DELETE FROM process_course_list WHERE id = var_course_id;

          
        


        SET @var_gc_marking_scheme_header_id = (
            SELECT smc.gc_marking_scheme_header_id
            FROM adm_gc_marking_scheme_mst_course as smc
            JOIN courses as c on c.mst_courses_id = smc.mst_course_id
            WHERE c.id = var_course_id
            LIMIT 1
        );




        drop table if exists temp_mc_info;
        CREATE TEMPORARY TABLE temp_mc_info

        SELECT
            
            msc.gc_marking_scheme_header_id,
            c.id as course_id,
            mc.tran_gc_marking_scheme_id,
            mc.nevigate_type,
            mc.examination_name_id,
            mc.custom_name,
            mc.custom_nevigate_id,
            mc.weightage
            
        FROM
            `adm_gc_marking_scheme_mst_course` AS msc
            JOIN courses as c on c.mst_courses_id = msc.mst_course_id
            JOIN adm_tran_gc_marking_scheme as mc on mc.gc_marking_scheme_header_id = msc.gc_marking_scheme_header_id
            
        WHERE
            c.id = var_course_id;    

         
            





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

DROP PROCEDURE IF EXISTS `student_waise_room_allotment`;;
CREATE PROCEDURE `student_waise_room_allotment`(IN `var_examination_schedule_id` int)
BEGIN

drop table if exists temp_room;
CREATE TEMPORARY TABLE temp_room

SELECT
    esra.examination_schedule_details_id,
    esd.mst_courses_id,
    esra.venue_id,
    esra.total_students,
    esd.client_id as created_by,
    esd.client_id as client_id,
    IF(
        @st = esra.examination_schedule_details_id,
        @sl := @sl_to +1,
        @sl := 1
    ) AS from_range,
    IF(
        @st = esra.examination_schedule_details_id,
        @sl_to := @sl + esra.total_students -1,
        @sl_to := @sl + esra.total_students -1
    ) AS to_range,
    @st := esra.examination_schedule_details_id AS sl_no
FROM
    adm_tran_exam_schedule_room_allocation AS esra
JOIN adm_tran_examination_schedule_details AS esd
ON
    esra.examination_schedule_details_id = esd.examination_schedule_details_id
JOIN(
    SELECT @sl := 0,
        @sl_to := 0,
        @st := 0
) AS vars
WHERE
    esd.examination_schedule_id = var_examination_schedule_id
ORDER BY
    esra.examination_schedule_details_id;




drop table if exists temp_subject_student;
CREATE TEMPORARY TABLE temp_subject_student

SELECT t1.*
,    IF(
        @st = t1.subject_id,
        @sl := @sl +1,
        @sl := 1
    ) AS index_id,
     @st := t1.subject_id as recode_subject_id
FROM(
SELECT
    est.exam_schedule_student_id,
    sac.registration_no,
    sac.admit_card_number,
    sac.admit_card_no,
    
    CASE
    WHEN adm_incr.id=1 THEN
    est.sub_1
    WHEN adm_incr.id=2 THEN
    est.sub_2
    WHEN adm_incr.id=3 THEN
    est.sub_3
    WHEN adm_incr.id=4 THEN
    est.sub_4
    WHEN adm_incr.id=5 THEN
    est.sub_5
    
    WHEN adm_incr.id=6 THEN
    est.sub_6
    WHEN adm_incr.id=7 THEN
    est.sub_7
    WHEN adm_incr.id=8 THEN
    est.sub_8
    WHEN adm_incr.id=9 THEN
    est.sub_9
    WHEN adm_incr.id=10 THEN
    est.sub_10
    
    WHEN adm_incr.id=11 THEN
    est.sub_11
    WHEN adm_incr.id=12 THEN
    est.sub_12
    WHEN adm_incr.id=13 THEN
    est.sub_13
    WHEN adm_incr.id=14 THEN
    est.sub_14
    WHEN adm_incr.id=15 THEN
    est.sub_15
    
    WHEN adm_incr.id=16 THEN
    est.sub_16
    WHEN adm_incr.id=17 THEN
    est.sub_17
    WHEN adm_incr.id=18 THEN
    est.sub_18
    WHEN adm_incr.id=19 THEN
    est.sub_19
    WHEN adm_incr.id=20 THEN
    est.sub_20
    ELSE
    null 
    END AS subject_id,
    
    adm_incr.id AS incr_id,
    
    sac.schedule_admit_card_id
FROM
    adm_tran_schedule_admit_card AS sac
JOIN adm_tran_exam_schedule_student AS est
    ON est.exam_schedule_student_id = sac.exam_schedule_student_id
JOIN adm_incr
    ON adm_incr.id < 20
JOIN(
    SELECT @sl := 0,
        @st := 0
) AS vars    
WHERE
    sac.examination_schedule_id = var_examination_schedule_id
    AND (
        (adm_incr.id = 1 AND est.sub_1 IS NOT NULL) OR
        (adm_incr.id = 2 AND est.sub_2 IS NOT NULL) OR
        (adm_incr.id = 3 AND est.sub_3 IS NOT NULL) OR
        (adm_incr.id = 4 AND est.sub_4 IS NOT NULL) OR
        (adm_incr.id = 5 AND est.sub_5 IS NOT NULL) OR
        
        (adm_incr.id = 6 AND est.sub_6 IS NOT NULL) OR
        (adm_incr.id = 7 AND est.sub_7 IS NOT NULL) OR
        (adm_incr.id = 8 AND est.sub_8 IS NOT NULL) OR
        (adm_incr.id = 9 AND est.sub_9 IS NOT NULL) OR
        (adm_incr.id = 10 AND est.sub_10 IS NOT NULL) OR
        
        (adm_incr.id = 11 AND est.sub_11 IS NOT NULL) OR
        (adm_incr.id = 12 AND est.sub_12 IS NOT NULL) OR
        (adm_incr.id = 13 AND est.sub_13 IS NOT NULL) OR
        (adm_incr.id = 14 AND est.sub_14 IS NOT NULL) OR
        (adm_incr.id = 15 AND est.sub_15 IS NOT NULL) OR
        
        (adm_incr.id = 16 AND est.sub_16 IS NOT NULL) OR
        (adm_incr.id = 17 AND est.sub_17 IS NOT NULL) OR
        (adm_incr.id = 18 AND est.sub_18 IS NOT NULL) OR
        (adm_incr.id = 19 AND est.sub_19 IS NOT NULL) OR
        (adm_incr.id = 20 AND est.sub_20 IS NOT NULL)   
    )
 
    ORDER BY sac.admit_card_number ASC
    ) as t1
    JOIN(
    SELECT @sl := 0,
        @sl_to := 0,
        @st := 0
) AS vars
ORDER BY t1.subject_id,t1.admit_card_number ASC; 




INSERT INTO `adm_tran_exam_schedule_room_alloted_student`(
    `admit_card_number`,
    `venue_id`,
    `examination_schedule_details_id`,
    `client_id`,
    `created_by`
)


SELECT temp_subject_student.admit_card_number,
temp_room.venue_id,
temp_room.examination_schedule_details_id,
temp_room.created_by,
temp_room.client_id   
from temp_room
join temp_subject_student 
    on temp_subject_student.subject_id=temp_room.mst_courses_id
    and temp_subject_student.index_id between temp_room.from_range and temp_room.to_range
Left JOIN adm_tran_exam_schedule_room_alloted_student as esras 
on esras.admit_card_number=temp_subject_student.admit_card_number
and esras.venue_id=temp_room.venue_id
and esras.examination_schedule_details_id = temp_room.examination_schedule_details_id
where esras.exam_schedule_room_alloted_student_id is null;

    
    
END;;

DROP PROCEDURE IF EXISTS `termCreateActiveCourse`;;
CREATE PROCEDURE `termCreateActiveCourse`(IN `var_term_id` int, IN `var_rean_number` int)
BEGIN



    INSERT INTO `courses`(
    `mst_courses_id`,
    `is_elective_course`,
    `course_type_id`,
    `course_category_id`,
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
    c.`course_category_id`,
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
    t.`term_id` = var_term_id and c.is_academic_course = 'y' and cc.id is  null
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




INSERT INTO `adm_tran_course_structure`( `course_template_id`, `course_id`, `is_share_is_unique`, `section_id`, `copy_from_course_id`, `parent_course_structure_id`, `title`, `description`, `estimated_hour`, `is_active`, `ordering`,  `created_by`, `copy_from_course_structure_id`)

SELECT
    
    
   
    cs.`course_template_id`,

     c.id as course_id,
    cs.`is_share_is_unique`,
    cs.`section_id`,
    cs.`copy_from_course_id`,
    cs.`parent_course_structure_id`,
    cs.`title`,
    cs.`description`,
    cs.`estimated_hour`,
    cs.`is_active`,
    cs.`ordering`,
    cs.`created_by`,

    cs.`course_structure_id` as copy_from_course_structure_id
   
FROM
    courses AS c
JOIN adm_trn_term AS t
ON
    t.term_id = c.term_id
JOIN adm_trn_term AS t1
ON
    t1.term_id = t.referral_term_id
JOIN courses AS c1
ON
    c1.mst_courses_id = c.mst_courses_id
    
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c1.id  
LEFT JOIN adm_tran_course_structure as cs1 on cs1.course_id =c.id    
    
WHERE
    t.term_id = var_term_id and cs1.course_structure_id is null;



UPDATE 

    courses AS c
JOIN adm_trn_term AS t
ON
    t.term_id = c.term_id
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c.id 
JOIN adm_tran_course_structure as cs_p on cs_p.copy_from_course_structure_id = cs.parent_course_structure_id  
 set cs.parent_course_structure_id = cs_p.course_structure_id 
WHERE
    t.term_id = var_term_id;
    
    
INSERT INTO `adm_tran_course_structure_content_session`(
    `course_structure_id`,
    `copy_course_structure_content_session_id`,
    `course_content_id`,
    `session_id`,
    `term_id`,
    `is_share_is_unique`,
    `section_id`,
    `ordering`,
    `is_recent`,
    `is_first_content`,
    `created_by`
)
SELECT
    cs.`course_structure_id`,
    cscs.`copy_course_structure_content_session_id`,
    cscs.`course_content_id`,
    cscs.`session_id`,
    c.`term_id`,
    cscs.`is_share_is_unique`,
    cscs.`section_id`,
    cscs.`ordering`,
    cscs.`is_recent`,
    cscs.`is_first_content`,
    cscs.`created_by`
FROM
    courses AS c
JOIN adm_trn_term AS t
ON
    t.term_id = c.term_id
JOIN adm_tran_course_structure AS cs
ON
    cs.course_id = c.id
JOIN adm_tran_course_structure_content_session AS cscs
ON
    cscs.course_structure_id = cs.copy_from_course_structure_id AND cscs.is_first_content = 'y'
LEFT JOIN adm_tran_course_structure_content_session AS cscs_h
ON
    cscs_h.course_structure_id = cs.course_structure_id
WHERE
    t.term_id = var_term_id AND cscs_h.course_structure_id IS NULL;
    
    
    
    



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
where cr.course_id = var_course_id
and if(c.contain_seperation = 'n',cr.section_id=@section_id,1=1)

;



END;;

DROP PROCEDURE IF EXISTS `test_test`;;
CREATE PROCEDURE `test_test`(IN `var_rand_number` INT)
BEGIN
drop table if exists temp_raw_data;
CREATE TEMPORARY TABLE temp_raw_data
SELECT
    surp.process_type,
    surp.examination_schedule_id,
    surp.student_id,
    surp.term_id,
    surp.mst_course_id,
    surp.result_process_type,
    surp.client_id,
    IF(
        mc.full_marks,
        mc.full_marks,
        100
    ) AS full_marks,
    csv.marking_scheme_value,
    rdcrp.gc_marking_scheme_header_id,
    rdcrp.tran_gc_marking_scheme_id,
    rdcrp.nevigate_type,
    rdcrp.weightage,
    IF(
        csv.marking_scheme_value = 'with_flat_value',
        rdcrp.weightage,
        rdcrp.weightage / 100 * IF(
            mc.full_marks,
            mc.full_marks,
            100
        )
    ) AS calulated_weightage,
    
    SUM(rdcrp.total_marks) AS sum_total_marks,
    SUM(rdcrp.get_score) AS sum_get_score,
    IF(
        rdcrp.total_marks,
        
        SUM(rdcrp.get_score) / SUM(rdcrp.total_marks) * IF(
            csv.marking_scheme_value = 'with_flat_value',
            rdcrp.weightage,
            rdcrp.weightage / 100 * IF(
                mc.full_marks,
                mc.full_marks,
                100
            )
        ),
        rdcrp.get_score
    ) AS calulated_get_score
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_tran_raw_data_collection_result_process AS rdcrp
ON
    surp.process_type = rdcrp.process_type AND surp.student_id = rdcrp.student_id AND surp.term_id = rdcrp.term_id AND surp.mst_course_id = rdcrp.mst_course_id AND surp.result_process_type = rdcrp.result_process_type
JOIN adm_mst_courses AS mc
ON
    mc.mst_courses_id = surp.mst_course_id
JOIN adm_client_settings_value AS csv
ON
    csv.client_id = mc.client_id
WHERE
    surp.rand_number = var_rand_number
GROUP BY
    surp.student_id,
    surp.term_id,
    surp.mst_course_id,
    rdcrp.tran_gc_marking_scheme_id;



    SELECT
    @over_all_result_process_method := csv.over_all_result_process_method
FROM
    `adm_tran_selected_user_result_process` AS surp
JOIN adm_client_settings_value AS csv
ON
    csv.client_id = surp.client_id
WHERE
    surp.rand_number = var_rand_number
LIMIT 1;


CASE(@over_all_result_process_method)
WHEN 'rcc' THEN


INSERT INTO `adm_tran_final_data_collection_result_process`(
    `process_type`,
    `examination_schedule_id`,
    `student_id`,
    `term_id`,
    `mst_course_id`,
    `result_process_type`,
    `full_marks`,
    `gc_marking_scheme_header_id`,
    `client_id`,
    `created_by`,
    `get_score`
    
)

SELECT
temp2.process_type,
temp2.examination_schedule_id,
temp2.student_id,
temp2.term_id,
temp2.mst_course_id,
temp2.result_process_type,
temp2.full_marks,
temp2.gc_marking_scheme_header_id,
temp2.client_id,
temp2.client_id as created_by,






sum(
CASE
    WHEN temp2.nevigate_type = 'c'
         AND temp2.is_rcc_top_concept = 'y'
         AND temp2.ordering_no > 2 
        THEN temp2.calulated_get_score * 0.4

    WHEN temp2.nevigate_type = 'c'
         AND temp2.is_rcc_top_concept = 'y'
         AND temp2.ordering_no < 3 
        THEN temp2.calulated_get_score * 0.8

    ELSE temp2.calulated_get_score
END
) as actual_get_score





FROM
(
SELECT 
    temp1.process_type,
    temp1.examination_schedule_id,
    temp1.student_id,
    temp1.term_id,
    temp1.mst_course_id,
    temp1.result_process_type,
    temp1.full_marks,
    temp1.marking_scheme_value,
    temp1.gc_marking_scheme_header_id,
    temp1.tran_gc_marking_scheme_id,
    temp1.nevigate_type,
    temp1.weightage,
    temp1.calulated_weightage,
    temp1.sum_total_marks,
    temp1.sum_get_score,
    temp1.client_id,
    temp1.calulated_get_score,
    msh.is_rcc_top_concept,
    ROW_NUMBER() OVER (
        PARTITION BY temp1.student_id, temp1.term_id, temp1.mst_course_id,temp1.nevigate_type
        ORDER BY temp1.calulated_get_score DESC
    ) AS ordering_no

FROM 
    temp_raw_data AS temp1
    join adm_mst_gc_marking_scheme_header as msh on msh.gc_marking_scheme_header_id = temp1.gc_marking_scheme_header_id
ORDER BY 
    temp1.student_id,
    temp1.term_id,
    temp1.mst_course_id,
    temp1.nevigate_type

    ) as temp2

    left JOIN adm_tran_final_data_collection_result_process as fdcrp

    on fdcrp.student_id=temp2.student_id 
    and fdcrp.term_id=temp2.term_id 
    and fdcrp.mst_course_id=temp2.mst_course_id

    where fdcrp.final_data_collection_result_process_id is null

    

    group by  temp2.student_id,
    temp2.term_id,
    temp2.mst_course_id; 






ELSE

INSERT INTO `adm_tran_final_data_collection_result_process`(
    `process_type`,
    `examination_schedule_id`,
    `student_id`,
    `term_id`,
    `mst_course_id`,
    `result_process_type`,
    `full_marks`,
    `gc_marking_scheme_header_id`,
    `client_id`,
    `created_by`,
    `get_score`
    
)

select 

    temp1.process_type,
    temp1.examination_schedule_id,
    temp1.student_id,
    temp1.term_id,
    temp1.mst_course_id,
    temp1.result_process_type,
    temp1.full_marks,
    temp1.gc_marking_scheme_header_id,
    
    

    temp1.client_id,
    temp1.client_id as created_by,
    sum(temp1.calulated_get_score)/ sum(temp1.calulated_weightage) * temp1.full_marks as actual_get_score

    from 
    temp_raw_data as temp1

    left JOIN adm_tran_final_data_collection_result_process as fdcrp

        on fdcrp.student_id=temp1.student_id 
        and fdcrp.term_id=temp1.term_id 
        and fdcrp.mst_course_id=temp1.mst_course_id
    
    where fdcrp.final_data_collection_result_process_id is null

    group by  temp1.student_id,
    temp1.term_id,
    temp1.mst_course_id;

END CASE;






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

DROP PROCEDURE IF EXISTS `user_selection_result_process`;;
CREATE PROCEDURE `user_selection_result_process`(IN `var_term_id` INT, IN `var_process_type` VARCHAR(10), IN `var_result_process_type` VARCHAR(10), IN `var_examination_schedule_id` INT, IN `var_university_program_id` INT, IN `var_program_id` INT, IN `var_step1_rand_number` INT)
BEGIN

    

    IF var_result_process_type = 'ac' THEN

        IF var_process_type = 't' THEN

            

            INSERT INTO `adm_tran_selected_user_result_process`(
                `process_type`,
                `student_id`,
                `university_program_id`,
                `program_id`,
                `term_id`,
                `mst_course_id`,
                `result_process_type`,
                `client_id`,
                `is_active`,
                `created_by`,
                `step_1_randnumber`
            )
            SELECT
                var_process_type AS process_type,
                ps.user_id AS student_id,
                upc.university_program_id,
                p.program_id,
                t.term_id,
                upc.mst_courses_id,
                var_result_process_type AS result_process_type,
                t.client_id,
                'y' AS is_active,
                t.client_id AS created_by,
                var_step1_rand_number as step_1_randnumber
            FROM `adm_trn_term` AS t
            JOIN adm_mst_program AS p
                ON p.semester_type_id = t.semester_type_id
                AND t.client_id = p.client_id
            JOIN adm_mst_university_program_course_semester AS upcs
                ON upcs.program_id = p.program_id
                AND p.client_id = upcs.client_id
            JOIN adm_mst_university_program_course AS upc
                ON upc.university_program_course_id = upcs.university_program_course_id
            JOIN adm_tran_program_student AS ps
                ON ps.university_program_id = upc.university_program_id
                AND p.program_id = ps.program_id
                AND ps.is_delete = 'n'
            JOIN adm_tran_course_student AS cs
                ON cs.user_id = ps.user_id
                AND cs.term_id = ps.term_id
            JOIN courses AS c
                ON c.id = cs.course_id
                AND c.mst_courses_id = upc.mst_courses_id
            LEFT JOIN adm_tran_course_student_grade AS acsg
                ON acsg.student_id = cs.user_id
                AND acsg.mst_course_id = c.mst_courses_id
                AND acsg.is_active = 'y'
                AND acsg.is_cencle_result = 'n'
                AND acsg.name = 'f'
            LEFT JOIN adm_tran_selected_user_result_process AS surp
                ON surp.student_id = ps.user_id
                AND surp.term_id = t.term_id
                AND surp.mst_course_id = upc.mst_courses_id
                AND surp.result_process_type = 'ac'
                AND surp.is_active = 'y'
            WHERE
                t.term_id = var_term_id
                AND acsg.course_student_grade_id IS NULL
                AND surp.selected_user_result_process_id IS NULL
            ORDER BY
                cs.user_id,
                upc.mst_courses_id;

        ELSEIF var_process_type = 'er' THEN
            
            SELECT 'Process type ER - working' AS message;
        END IF;


    ELSEIF var_result_process_type = 'rv' THEN

        IF var_process_type = 't' THEN
            
            SELECT 'Result process RV-T - working' AS message;

        ELSEIF var_process_type = 'er' THEN
            
            SELECT 'Result process RV-ER - working' AS message;
        END IF;

    END IF;

END;;

DELIMITER ;

-- 2025-12-25 04:55:48
