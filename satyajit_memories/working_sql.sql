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
 
 
    /*indexing exam time*/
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
 
 
    /*Student timing indexing*/
 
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
 
END