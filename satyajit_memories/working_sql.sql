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
    


END