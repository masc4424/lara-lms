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

END