BEGIN

SELECT IF (var_from_course_section_id,var_from_course_section_id,null)
INTO var_from_course_section_id;

SELECT IF (var_to_course_section_id,var_to_course_section_id,null)
INTO var_to_course_section_id;

INSERT INTO `adm_tran_course_structure`(
 `course_template_id`, 
 `course_id`,
 `section_id`,
 `copy_from_course_id`, 
 `parent_course_structure_id`, 
 `title`, 
 `description`, 
 `is_active`, 
 `created_by`,

  `copy_from_course_structure_id`, 
  `is_deleted`)

SELECT
    cs.course_template_id, 
    var_to_course_id as course_id,
    var_to_course_section_id as section_id,


    cs.course_id as copy_from_course_id,
    cs.parent_course_structure_id, 
    cs.title, 
    cs.description, 
    cs.is_active, 
    cs.created_by, 
    cs.course_structure_id as copy_from_course_structure_id, 
    'y' as is_deleted
FROM
    `adm_tran_course_structure` AS cs
LEFT JOIN adm_tran_course_structure AS cs_to
ON
    cs.course_template_id = cs_to.course_template_id 
    AND cs.title = cs_to.title 
    AND cs_to.course_id = var_to_course_id
    AND if(var_to_course_section_id,cs_to.section_id=var_to_course_section_id,1=1)
WHERE
    cs.course_id = var_from_course_id 
    and if(var_from_course_section_id,cs.section_id=var_from_course_section_id,1=1)
    AND cs_to.course_structure_id IS NULL;


update
    `adm_tran_course_structure` AS cs
JOIN adm_tran_course_structure AS cs_
ON
    cs_.copy_from_course_structure_id = cs.parent_course_structure_id 
        and cs_.course_id=var_to_course_id AND if(var_to_course_section_id,cs_.section_id = var_to_course_section_id,1=1)
    set cs.parent_course_structure_id =cs_.course_structure_id
WHERE
    cs.course_id = var_to_course_id
    AND cs.section_id = var_to_course_section_id
    AND cs.is_deleted = 'y' 
    AND cs.copy_from_course_id = var_from_course_id;




INSERT INTO `adm_tran_course_structure_content_session`(
    `course_structure_id`,
    `copy_course_structure_content_session_id`,
    `course_content_id`,
    `session_id`,
    `term_id`,
    `is_recent`,
    `created_by`
 
)

SELECT

    cs.`course_structure_id`,
    cscs.`course_structure_content_session_id` as copy_course_structure_content_session_id,
    cscs.`course_content_id`,
    cscs.`session_id`,
    c.`term_id`,
    cscs.`is_recent`,
    cscs.`created_by`
FROM
    `adm_tran_course_structure` AS cs
JOIN courses AS c
ON
    c.id = cs.course_id
JOIN adm_tran_course_structure_content_session AS cscs 
ON
    cscs.course_structure_id = cs.copy_from_course_structure_id
JOIN adm_tran_course_content as cc on cc.course_content_id = cscs.course_content_id    
 and if(var_copy_quize_assesment ='n',cc.media_type_id not in(6,7),1=1)
LEFT JOIN adm_tran_course_structure_content_session AS cscs_
ON
    cscs.course_structure_content_session_id = cscs_.copy_course_structure_content_session_id 
    AND cscs_.course_structure_id = cs.course_structure_id
WHERE
    cs.`course_id` = var_to_course_id 
    -- and if(var_to_course_id,cs.section_id=var_to_course_id,1=1) 
    AND cs.`copy_from_course_id` = var_from_course_id 
    -- and if(var_from_course_section_id,cs.section_id=var_from_course_section_id,1=1)
    AND cscs_.course_structure_content_session_id IS NULL;

END