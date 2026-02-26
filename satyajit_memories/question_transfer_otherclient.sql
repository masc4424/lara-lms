INSERT INTO `adm_tran_question`( `question_type_id`, `question_type_label_id`, `is_group_question`, `question_txt`, `question_img`, `question_hint_txt`, `question_hint_img`, `paragraph_contain_id`, `marks`, `is_active`, `is_deleted`, `client_id`, `created_at`, `created_by`, `updated_at`, `updated_by`,`marge_by_db_question_id`) select `question_type_id`, `question_type_label_id`, `is_group_question`, `question_txt`, `question_img`, `question_hint_txt`, `question_hint_img`, `paragraph_contain_id`, `marks`, `is_active`, `is_deleted`, 35 as client_id, `created_at`, `created_by`, `updated_at`, `updated_by`,`question_id`  FROM adm_tran_question WHERE client_id =29;


INSERT INTO `adm_tran_question_option`(`option_sequence`, `question_id`, `option_value`, `is_correct`, `created_at`, `created_by`, `updated_at`, `update_by`, `status`) SELECT op.`option_sequence`, q.`question_id`, op.`option_value`, op.`is_correct`, op.`created_at`, op.`created_by`, op.`updated_at`, op.`update_by`, op.`status` FROM `adm_tran_question` as q JOIN adm_tran_question_option as op on op.question_id = q.marge_by_db_question_id WHERE q.`client_id` = 35;



INSERT INTO `adm_tran_question_tagging`(`courses_id`, `examination_name_id`, `label-0`, `label-1`, `label-2`, `label-3`, `label-4`, `label-5`, `label-6`, `label-7`, `question_difficulty_id`, `question_categories_id`, `marks`, `question_id`, `status`, `created_at`, `created_by`, `updated_at`, `updated_by`) SELECT qt.`courses_id`, qt.`examination_name_id`, qt.`label-0`, qt.`label-1`, qt.`label-2`, qt.`label-3`, qt.`label-4`, qt.`label-5`, qt.`label-6`, qt.`label-7`, qt.`question_difficulty_id`, qt.`question_categories_id`, qt.`marks`, q.`question_id`, qt.`status`, qt.`created_at`, qt.`created_by`, qt.`updated_at`, qt.`updated_by` FROM `adm_tran_question` as q JOIN adm_tran_question_tagging as qt on qt.question_id = q.marge_by_db_question_id WHERE q.`client_id` = 35;



SELECT qt.* FROM `adm_tran_question_tagging` as qt JOIN adm_tran_question as q on q.question_id = qt.question_id where q.client_id=35;



DELETE
 	qt.*,qo.*,q.*
FROM
    `adm_tran_question_tagging` as qt
    JOIN adm_tran_question_option as qo on qo.question_id = qt.question_id
    JOIN adm_tran_question as q on q.question_id = qt.question_id
    JOIN courses as c on c.id = qt.courses_id

    where q.client_id=35
    and qt.`courses_id` NOT in (86,89,90);




    select q.* FROM `adm_tran_question_tagging` as qt JOIN adm_tran_question_option as qo on qo.question_id = qt.question_id JOIN adm_tran_question as q on q.question_id = qt.question_id JOIN courses as c on c.id = qt.courses_id where q.client_id=35 and qt.`courses_id` GROUP by q.question_id;


    UPDATE `adm_tran_question_tagging` SET `courses_id`=141 WHERE `courses_id` = 90 and `question_tagging_id` > 11668;


    UPDATE `adm_tran_question_tagging` SET `label-0` = null WHERE `courses_id` IN (139,140,141);