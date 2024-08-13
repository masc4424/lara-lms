BEGIN


select section_id into @section_id from adm_tran_course_student where course_id = var_course_id and user_id = var_student_id limit 1; 
select cr.*,
scs.course_structure_content_session_id,
sp.course_student_performance_id,
sp.student_id,
COUNT(scs.course_structure_content_session_id) AS total_conten,
COUNT(scs.course_structure_content_session_id) * 100 AS total_percentage,
COUNT(sp.course_student_performance_id) AS contain_read_count,
SUM(sp.performance_percentage) AS total_red_performance,
SUM(sp.performance_percentage) / COUNT(scs.course_structure_content_session_id) AS total_red_performance_percentage


from adm_tran_course_structure as cr 
JOIN courses as c on c.id = cr.course_id
JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = cr.course_structure_id and scs.is_active='y' 
left JOIN adm_tran_course_student_performance as sp on sp.course_structure_content_session_id = scs.course_structure_content_session_id
and c.id= sp.course_id and sp.student_id = var_student_id
where cr.course_id = var_course_id
and if(c.contain_seperation = 'n',cr.section_id=@section_id,1=1)

;



END