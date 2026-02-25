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
GROUP BY rd.`student_id`,
    ec.examination_configuration_id
    ) as t group by t.student_id
    ) as t1
    ');
    PREPARE stpmt from @sql;
    EXECUTE stpmt;
    DEALLOCATE PREPARE stpmt;
    
    END