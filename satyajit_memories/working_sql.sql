BEGIN

DROP TEMPORARY TABLE IF EXISTS temp_child_relation;
CREATE TEMPORARY TABLE temp_child_relation

WITH RECURSIVE ParentHierarchy AS (
    SELECT course_structure_id, parent_course_structure_id,course_id
    FROM adm_tran_course_structure
    WHERE course_structure_id = parent_id 
    UNION ALL
    SELECT t.course_structure_id, t.parent_course_structure_id,t.course_id
    FROM adm_tran_course_structure t
    INNER JOIN ParentHierarchy ph ON t.parent_course_structure_id = ph.course_structure_id
)
SELECT * FROM ParentHierarchy;



select cr.*,
scs.course_structure_content_session_id,
sp.course_student_performance_id,
sp.student_id,
COUNT(scs.course_structure_content_session_id) AS total_conten,
COUNT(scs.course_structure_content_session_id) * 100 AS total_percentage,
COUNT(sp.course_student_performance_id) AS contain_read_count,
SUM(sp.performance_percentage) AS total_red_performance,
SUM(sp.performance_percentage) / COUNT(scs.course_structure_content_session_id) AS total_red_performance_percentage


from temp_child_relation as cr 
JOIN courses as c on c.id = cr.course_id
JOIN adm_tran_course_structure_content_session as scs on scs.course_structure_id = cr.course_structure_id and scs.is_active='y' 
left JOIN adm_tran_course_student_performance as sp on sp.course_structure_content_session_id = scs.course_structure_content_session_id
and c.id= sp.course_id and sp.student_id = student_id
where 1=1

;



END