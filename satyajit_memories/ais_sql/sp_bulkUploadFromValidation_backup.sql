BEGIN
    DROP TEMPORARY TABLE IF EXISTS temp_validation;
    CREATE TEMPORARY TABLE temp_validation
    SELECT t1.field_name, t2.validation_query
    FROM `adm_trn_bulk_import_validation` AS t1
    JOIN `adm_mst_bulk_import_validation_rule` AS t2
    ON t1.rule_id = t2.rule_id WHERE t1.module_name = 'staff';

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
    bid.*,t3.*",@sub_sql,"
    from( 
      select t1.field_name,t2.validation_query
FROM `adm_trn_bulk_import_validation` AS t1
JOIN `adm_mst_bulk_import_validation_rule` AS t2
ON t1.rule_id = t2.rule_id WHERE t1.module_name = 'staff'
  ) as t3
JOIN  adm_tran_bulk_import_details  as bid on 1=1 and bid.bulk_import_header_id = 1) as t5");
   
   
   
PREPARE stmt FROM @tst;
EXECUTE stmt; 

SELECT bid.*,vr.result_status   
from adm_tran_bulk_import_details as bid
JOIN temp_validation_result as vr on 
 vr.bulk_import_details_id = bid.bulk_import_details_id
 and vr.result_status = 'Invalid';
   
END