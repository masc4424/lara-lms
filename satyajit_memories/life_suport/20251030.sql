/*Update section as mismach course section upon onboding*/

UPDATE
    `adm_tran_bulk_import_header` AS bih
JOIN adm_tran_bulk_import_details AS bid
ON
    bid.bulk_import_header_id = bih.bulk_import_header_id
JOIN users AS u
ON
    u.bulk_data_transfer_lock = bid.rand_upload_lock AND u.client_id = bih.client_id AND u.email = bid.c5
JOIN adm_mst_section AS s
ON
    bid.c11 = s.name AND s.client_id = bih.client_id
JOIN adm_tran_program_student as ps on ps.user_id = u.id and ps.section_id = s.section_id and ps.is_active='y' and ps.is_delete='n'    
JOIN adm_tran_course_student as cs on cs.user_id=u.id 
and s.section_id!=cs.section_id

set cs.section_id=s.section_id

WHERE
    bih.`client_id` = 2 AND bih.module_name = 'student' AND bid.c11 IS NOT NULL AND bid.record_status = 'y' AND bid.is_active = 'n' AND bid.rand_upload_lock IS NOT NULL