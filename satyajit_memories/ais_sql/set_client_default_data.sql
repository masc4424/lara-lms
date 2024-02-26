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
    WHEN inc.id = 1 THEN concat(var_client_id,'_','Admin')
    WHEN inc.id =2 THEN concat(var_client_id,'_','Teacher')
    ELSE
    concat(var_client_id,'_','Student')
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
    'n',
    'n',
    var_client_id,
    'y'
FROM
    adm_trn_client_role AS cr
    LEFT JOIN roles on roles.client_role_id = cr.client_role_id
WHERE
    cr.client_id = var_client_id
    and roles.client_role_id is null;
    

END