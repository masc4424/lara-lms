BEGIN
select @var_is_auto_add_other_unallocated_paper:=is_auto_add_other_unallocated_paper,@var_oparation_value := oparation_value from adm_tran_venu_selection_temp WHERE transaction_id = var_transaction_id LIMIT 1;

-- SELECT @var_is_auto_add_other_unallocated_paper,@var_oparation_value; 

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
,esac_1.courses_id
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
    JOIN adm_tran_examination_schedule_details as esd on esd.courses_id = esac_1.courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
    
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
        ,esac_1.courses_id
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
            JOIN adm_tran_examination_schedule_details as esd on esd.courses_id = esac_1.courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
            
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

/*Insert individual data*/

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
        ,esac.courses_id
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
    
    JOIN adm_tran_examination_schedule_details as esd on esd.courses_id = t1.courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
    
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



/*Remove data*/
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
        ,esac.courses_id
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
    
    JOIN adm_tran_examination_schedule_details as esd on esd.courses_id = t1.courses_id and esd.examination_schedule_id=t1.examination_schedule_id and esd.examination_schedule_id = t1.examination_schedule_id and esd.shedule_nature_id = 1
    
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

    
    
    
END