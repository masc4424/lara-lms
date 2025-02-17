BEGIN



INSERT INTO `adm_tran_exam_schedule_student`(`examination_schedule_id`, `registration_no`, `is_lms_student`, `migration_name`, `full_name`, `father_name`, `mother_name`, `phone_no`, `pincode`, `state_id`, `district_id`, `city_id`, `sub_1`, `sub_2`, `sub_3`, `sub_4`, `sub_5`, `sub_6`, `sub_7`, `sub_8`, `sub_9`, `sub_10`, `is_active`, `created_by`)

SELECT t3.examination_schedule_id
,s.system_generte_id as registration_no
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

,MAX( IF(t3.sequence_number = 1, t3.courses_id, NULL ) ) AS 'sub_1'
,MAX( IF(t3.sequence_number = 2, t3.courses_id, NULL ) ) AS 'sub_2'
,MAX( IF(t3.sequence_number = 3, t3.courses_id, NULL ) ) AS 'sub_3'
,MAX( IF(t3.sequence_number = 4, t3.courses_id, NULL ) ) AS 'sub_4'
,MAX( IF(t3.sequence_number = 5, t3.courses_id, NULL ) ) AS 'sub_5'

,MAX( IF(t3.sequence_number = 6, t3.courses_id, NULL ) ) AS 'sub_6'
,MAX( IF(t3.sequence_number = 7, t3.courses_id, NULL ) ) AS 'sub_7'
,MAX( IF(t3.sequence_number = 8, t3.courses_id, NULL ) ) AS 'sub_8'
,MAX( IF(t3.sequence_number = 9, t3.courses_id, NULL ) ) AS 'sub_9'
,MAX( IF(t3.sequence_number = 10, t3.courses_id, NULL ) ) AS 'sub_10'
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
    ,esd.courses_id
     ,es.client_id
   
  
FROM
    `adm_tran_examination_schedule` as es
    JOIN adm_tran_examination_schedule_details as esd on es.examination_schedule_id = esd.examination_schedule_id
    JOIN adm_tran_course_student as cs on cs.course_id = esd.courses_id 
   
WHERE
    es.examination_schedule_id =var_schedule_id 
     GROUP by esd.courses_id) as t1
    JOIN adm_tran_course_student as cs on cs.course_id=t1.courses_id
   
  
  
    order BY cs.user_id ASC) as t2
    JOIN(
                SELECT
                        @sl := 0,
                        @st := 0
                ) AS v)as t3
                  JOIN users as u ON u.id = t3.user_id
                  JOIN adm_student as s on s.user_id = u.id
                  LEFT JOIN adm_tran_exam_schedule_student as ess on ess.examination_schedule_id = t3.examination_schedule_id and s.system_generte_id = ess.registration_no 
                  and (ess.sub_1=t3.courses_id OR ess.sub_2=t3.courses_id OR ess.sub_3=t3.courses_id OR ess.sub_4=t3.courses_id)
                  WHERE ess.examination_schedule_id is null
                GROUP by t3.user_id;



END