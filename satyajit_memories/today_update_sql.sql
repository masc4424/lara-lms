01082024
===================
update
    `adm_mst_section` AS s
JOIN adm_mst_university_program AS p
ON
    s.name = p.name
     and s.client_id = p.client_id
    set s.academic_struct_id = p.academic_struct_id
    where s.is_program_section = 'y' and s.academic_struct_id is null;