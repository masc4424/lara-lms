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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

WHERE
    `bulk_import_header_id` = @bulk_import_header_id AND cr.name IS NOT NULL AND ivis.status IS NOT NULL;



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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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

left join adm_trn_bulk_import_validation as iv on iv.fieldvalidation_id = ivis.fieldvalidation_id and iv.rule_id=6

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
 
END