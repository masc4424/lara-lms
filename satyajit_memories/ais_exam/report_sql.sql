1.  ===========   Select program->course->chapter->sub-chapter =============================    

SELECT
 	 t.term_id as term_id
    ,t.term_name
    ,p.program_id
    ,p.name AS program_name
    ,c.id as course_id
    ,c.title as course_name
    ,cs.course_structure_id as cs_lavel_1_id
    ,cs.title as cs_lavel_1_name
    ,cs_.course_structure_id as cs_lavel_2_id
    ,cs_.title as cs_lavel_2_name
    
    
FROM
    `adm_mst_program` AS p
    left JOIN courses as c on p.program_id = c.program_id
    left JOIN adm_trn_term as t on t.term_id = c.term_id
    LEFT JOIN adm_tran_course_structure as cs on cs.course_id = c.id AND cs.parent_course_structure_id =0
    LEFT JOIN adm_tran_course_structure as cs_ on cs_.course_id = c.id AND cs_.parent_course_structure_id =cs.course_structure_id
	ORDER BY p.name,c.title,cs.title,cs_.title asc;













2. ================================= Course Question Type ===========================================  

SELECT
     t.term_id as term_id
    ,t.term_name
    ,p.program_id
    ,p.name AS program_name
    ,c.id as course_id
    ,c.title as course_name
    ,q.question_type_id
    ,q.question_type_label_id
    ,q_type.name
    ,q_type_l.name as question_type_label_name
    ,COUNT(q.question_id) as number_of_question
    /*,cs.course_structure_id as cs_lavel_1_id
    ,cs.title as cs_lavel_1_name
    ,cs_.course_structure_id as cs_lavel_2_id
    ,cs_.title as cs_lavel_2_name*/
    
    
    
FROM
    `adm_mst_program` AS p
    JOIN courses as c on p.program_id = c.program_id
    JOIN adm_trn_term as t on t.term_id = c.term_id
    JOIN adm_tran_question_tagging as qt on c.id = qt.courses_id
    JOIN adm_tran_question as q on q.question_id = qt.question_id
    JOIN adm_mst_question_type as q_type on q_type.question_type_id=q.question_type_id
    JOIN adm_mst_question_type_label as q_type_l on q_type_l.question_type_label_id = q.question_type_label_id
    
    
    /*JOIN adm_tran_course_structure as cs on cs.course_id = c.id AND cs.parent_course_structure_id =0
    LEFT JOIN adm_tran_course_structure as cs_ on cs_.course_id = c.id AND cs_.parent_course_structure_id =cs.course_structure_id
    LEFT JOIN adm_tran_question_tagging as qt on cs.course_id = qt.courses_id AND qt.`label-0` = cs.course_structure_id and cs.parent_course_structure_id = 0
    LEFT JOIN adm_tran_question_tagging as qt_ on cs.course_id = qt_.courses_id AND qt_.`label-0` = cs.course_structure_id and cs.parent_course_structure_id != 0*/ 
    
    GROUP BY c.id,q_type_l.question_type_label_id
    HAVING p.program_id in(1,2,3,4,5)
    
    ORDER BY p.name
    ,c.title
    ,q_type_l.name
    -- ,cs.title
    -- ,cs_.title 
    asc; 
