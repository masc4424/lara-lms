BEGIN

INSERT INTO `adm_trn_client_role`(`role_name`, `spatie_unique_name`, `client_id`, `is_active`, `created_by`) 
SELECT
    CASE 
    WHEN inc.id = 1 THEN 'Admin'
    WHEN inc.id =2 THEN 'Teacher'
    ELSE
    'Student'
    END
    as `role_name`
    ,CASE 
    WHEN inc.id = 1 THEN concat('Admin','_',var_client_id)
    WHEN inc.id =2 THEN concat('Teacher','_',var_client_id)
    ELSE
    concat('Student','_',var_client_id)
    END
    as `spatie_unique_name`
   ,var_client_id AS `client_id`
    ,'y' as `is_active`
    ,'1' as `created_by`
FROM
    `adm_incr` as inc
    left JOIN adm_trn_client_role as cr on 1=1 and cr.client_id = var_client_id
WHERE
    inc.id < 4 and cr.client_role_id is null;
    
    
 -- inser role table
 INSERT INTO `roles`(
    `name`,
    `guard_name`,
    `detail`,
    `system_create`,
    `client_role_id`,
    `student_specific`,
    `is_dafult_student_role`,
     `is_teacher_spacific`,
    `is_hidden`,
    `client_id`,
    `is_active`
)
SELECT
    cr.spatie_unique_name,
    'web',
    NULL,
    'n',
    cr.client_role_id,
    if(cr.role_name ='Student','y','n'),
    if(cr.role_name ='Student','y','n'),
    if(cr.role_name ='Teacher','y','n'),
    'n',
    var_client_id,
    'y'
FROM
    adm_trn_client_role AS cr
    LEFT JOIN roles on roles.client_role_id = cr.client_role_id
WHERE
    cr.client_id = var_client_id
    and roles.client_role_id is null;


-- Insert master data

    INSERT INTO `adm_mst_examination_name`(
    `name`,
    `client_id`,
    `description`,
    `is_active`,
    `created_by`,
    `created_at`,
    `updated_by`,
    `updated_at`
)
SELECT
    en.`name`,
    var_client_id,
    en.`description`,
    en.`is_active`,
    en.`created_by`,
    en.`created_at`,
    en.`updated_by`,
    en.`updated_at`
FROM
    adm_mst_examination_name AS en
LEFT JOIN (SELECT * FROM adm_mst_examination_name where client_id = var_client_id) AS t1
ON
    t1.name = en.name 
WHERE
    en.client_id = 1 AND t1.examination_name_id IS NULL;


-- insert gender

INSERT INTO `adm_mst_gender`(
    `name`,
    `client_id`,
    `description`,
    `is_active`,
    `created_by`,
    `created_at`,
    `updated_by`,
    `updated_at`
)
SELECT
    en.`name`,
    var_client_id,
    en.`description`,
    en.`is_active`,
    en.`created_by`,
    en.`created_at`,
    en.`updated_by`,
    en.`updated_at`
FROM
    adm_mst_gender en
LEFT JOIN (SELECT * FROM adm_mst_gender where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.gender_id IS NULL;


-- Insert Holy day

INSERT INTO `adm_mst_holy_day_type`(
   
    `client_id`,
    `name`,
    `is_active`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    var_client_id,
    en.`name`,
    en.`is_active`,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
FROM
    adm_mst_holy_day_type en
LEFT JOIN (SELECT * FROM adm_mst_holy_day_type where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.holy_type_id IS NULL;


-- Insert Question Type

INSERT INTO `adm_mst_question_type_label`(
 
    `question_type_id`,
    `menual_order`,
    `name`,
    `description`,
    `hint_text`,
    `is_active`,
    `client_id`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    en.`question_type_id`,
    en.`menual_order`,
    en.`name`,
    en.`description`,
    en.`hint_text`,
    en.`is_active`,
    var_client_id,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
FROM
    adm_mst_question_type_label en
LEFT JOIN (SELECT * FROM adm_mst_question_type_label where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.question_type_label_id IS NULL;



-- Insert adm_mst_question_difficulty

INSERT INTO `adm_mst_question_difficulty`(
    
    `name`,
    `description`,
    `status`,
    `is_active`,
    `client_id`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
    en.`name`,
    en.`description`,
    en.`status`,
    en.`is_active`,
    var_client_id,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
FROM
    adm_mst_question_difficulty en
LEFT JOIN (SELECT * FROM adm_mst_question_difficulty where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.question_difficulty_id IS NULL;


-- Insert Section

INSERT INTO `adm_mst_section`(

    `client_id`,
    `name`,
    `description`,
    `created_at`,
    `created_by`,
    `is_active`,
    `updated_at`,
    `updated_by`
) 
SELECT

  
    var_client_id,
    en.`name`,
    en.`description`,
    en.`created_at`,
    en.`created_by`,
    en.`is_active`,
    en.`updated_at`,
    en.`updated_by`
   
FROM
    adm_mst_section en
LEFT JOIN (SELECT * FROM adm_mst_section where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.section_id IS NULL;   



-- INSERT adm_mst_question_categories


INSERT INTO `adm_mst_question_categories`(
 
    `menual_order`,
    `name`,
    `description`,
    `hint_text`,
    `status`,
    `is_active`,
    `client_id`,
    `created_at`,
    `created_by`,
    `updated_at`,
    `updated_by`
)
SELECT
 
    en.`menual_order`,
    en.`name`,
    en.`description`,
    en.`hint_text`,
    en.`status`,
    en.`is_active`,
    var_client_id,
    en.`created_at`,
    en.`created_by`,
    en.`updated_at`,
    en.`updated_by`
   
FROM
    adm_mst_question_categories en
LEFT JOIN (SELECT * FROM adm_mst_question_categories where client_id = var_client_id) t1
ON
    t1.name = en.name AND t1.client_id = var_client_id
WHERE
    en.client_id = 1 AND t1.question_categories_id IS NULL;      




    

END