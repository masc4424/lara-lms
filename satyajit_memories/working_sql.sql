SELECT 
    ROW_NUMBER() OVER (PARTITION BY uc.course_id ORDER BY u.id) AS sl_no,
    u.id,
    u.email,
    u.fname,
    u.mname,
    u.lname,
    mhr.role_id,
    uc.course_id
FROM users AS u
JOIN model_has_roles AS mhr
    ON u.id = mhr.model_id 
   AND mhr.role_id = 69
JOIN adm_trn_user_course AS uc 
    ON uc.user_id = u.id  
   AND uc.status = 'y'
WHERE u.status = 1
ORDER BY uc.course_id, sl_no;