-- SELECT
    -- u.email
    -- ,u.id
    delete aes.*
FROM
    `users` as u
    JOIN adm_tran_assign_exam_student as aes on u.id= aes.student_id
WHERE
    u.`email`  in(
    '16-0003@adamasinternationalschool.org','17-0071@adamasinternationalschool.org','19-0293@adamasinternationalschool.org','19-0283@adamasinternationalschool.org','16-0134@adamasinternationalschool.org','18-0052@adamasinternationalschool.org','20-0203@adamasinternationalschool.org','17-0282@adamasinternationalschool.org','17-0043@adamasinternationalschool.org','17-0208@adamasinternationalschool.org','19-0287@adamasinternationalschool.org','18-0027@adamasinternationalschool.org','17-0118@adamasinternationalschool.org','19-0181@adamasinternationalschool.org','18-0253@adamasinternationalschool.org','18-0300@adamasinternationalschool.org','18-0367@adamasinternationalschool.org','18-0127@adamasinternationalschool.org','24-0323@adamasinternationalschool.org'
    ) and aes.examination_id = 233;


   -- SELECT
    -- u.email
    -- ,u.id
    delete aes.*
FROM
    `users` as u
    JOIN adm_tran_assign_exam_student as aes on u.id= aes.student_id
WHERE
    u.`email`  in(
    '18-0088@adamasinternationalschool.org','21-0214@adamasinternationalschool.org','19-0166@adamasinternationalschool.org','17-0193@adamasinternationalschool.org','17-0017@adamasinternationalschool.org','16-0012@adamasinternationalschool.org','18-0261@adamasinternationalschool.org','16-0026@adamasinternationalschool.org','18-0372@adamasinternationalschool.org','19-0498@adamasinternationalschool.org','20-0314@adamasinternationalschool.org','18-0316@adamasinternationalschool.org','16-0005@adamasinternationalschool.org','24-0349@adamasinternationalschool.org'
    ) and aes.examination_id = 236;
    




    -- SELECT
    -- u.email
    -- ,u.id
    delete aes.*
FROM
    `users` as u
    JOIN adm_tran_assign_exam_student as aes on u.id= aes.student_id
WHERE
    u.`email`  in(
    '19-0361@adamasinternationalschool.org'
,'20-0310@adamasinternationalschool.org'
,'17-0196@adamasinternationalschool.org' ) and aes.examination_id = 236;







-- SELECT
     -- u.email
    -- ,u.id
   delete aes.*
FROM
    `users` as u
    JOIN adm_tran_assign_exam_student as aes on u.id= aes.student_id
WHERE
    u.`email`  in(
  '16-0177@adamasinternationalschool.org
' ) and aes.examination_id = 233; 



DELETE FROM `adm_tran_result_details` WHERE `examination_id` = 236;
DELETE FROM `adm_tran_result_details` WHERE `examination_id` = 233;

UPDATE `adm_tran_examination` SET `result_process_status` = 'i' WHERE `adm_tran_examination`.`examination_id` = 236;

UPDATE `adm_tran_examination` SET `result_process_status` = 'i' WHERE `adm_tran_examination`.`examination_id` = 233;