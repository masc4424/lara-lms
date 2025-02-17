BEGIN



INSERT INTO `adm_tran_exam_schedule_student`(`examination_schedule_id`, 
`registration_no`, 
`is_lms_student`, `migration_name`, `full_name`, 
`father_name`, `mother_name`, 
`phone_no`, `pincode`, `state_id`, `district_id`, `city_id`, 
`sub_1`, `sub_2`, `sub_3`, `sub_4`, `sub_5`, `sub_6`, `sub_7`, `sub_8`, 
`sub_9`, `sub_10`,`sub_11`, `sub_12`, `sub_13`, `sub_14`, `sub_15`, `sub_16`, `sub_17`, `sub_18`, 
`sub_19`, `sub_20`,`student_dob`,`university_program_name`,`semester_name`
,`gender`,`address`,`student_img`, `is_active`, `created_by`)



SELECT 



t5.examination_schedule_id
,t5.registration_no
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

,t5.sub_1
,t5.sub_2
,t5.sub_3
,t5.sub_4
,t5.sub_5
,t5.sub_6
,t5.sub_7
,t5.sub_8
,t5.sub_9
,t5.sub_10
,t5.sub_11
,t5.sub_12
,t5.sub_13
,t5.sub_14
,t5.sub_15
,t5.sub_16
,t5.sub_17
,t5.sub_18
,t5.sub_19
,t5.sub_20

,u.dob
,up.name as university_program_name
,p.name as semester_name
,g.name as gender_name
,u.address
,u.user_img

,'y'
,u.client_id





FROM(



SELECT 
 u.id

,t3.term_id
,t3.examination_schedule_id
,s.system_generte_id as registration_no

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

,MAX( IF(t3.sequence_number = 11, t3.courses_id, NULL ) ) AS 'sub_11'
,MAX( IF(t3.sequence_number = 12, t3.courses_id, NULL ) ) AS 'sub_12'
,MAX( IF(t3.sequence_number = 13, t3.courses_id, NULL ) ) AS 'sub_13'
,MAX( IF(t3.sequence_number = 14, t3.courses_id, NULL ) ) AS 'sub_14'
,MAX( IF(t3.sequence_number = 15, t3.courses_id, NULL ) ) AS 'sub_15'
,MAX( IF(t3.sequence_number = 16, t3.courses_id, NULL ) ) AS 'sub_16'
,MAX( IF(t3.sequence_number = 17, t3.courses_id, NULL ) ) AS 'sub_17'
,MAX( IF(t3.sequence_number = 18, t3.courses_id, NULL ) ) AS 'sub_18'
,MAX( IF(t3.sequence_number = 19, t3.courses_id, NULL ) ) AS 'sub_19'
,MAX( IF(t3.sequence_number = 20, t3.courses_id, NULL ) ) AS 'sub_20'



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
                  LEFT JOIN adm_tran_exam_schedule_student as ess on ess.examination_schedule_id = t3.examination_schedule_id 
                  and s.system_generte_id = ess.registration_no 
                  and (ess.sub_1=t3.courses_id OR ess.sub_2=t3.courses_id OR ess.sub_3=t3.courses_id OR ess.sub_4=t3.courses_id)
                  WHERE ess.examination_schedule_id is null
                GROUP by t3.user_id

    ) as t5
    JOIN users as u on u.id = t5.id
    join adm_tran_program_student as ps on ps.user_id = t5.id 
    and ps.term_id = t5.term_id and ps.is_active='y'
    join adm_mst_university_program as up on ps.university_program_id = up.university_program_id
    join adm_mst_program as p on p.program_id = ps.program_id
    join adm_mst_gender as g on g.gender_id = u.gender_id
    group by t5.id;
    


END