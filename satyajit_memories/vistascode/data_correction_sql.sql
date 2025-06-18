1. Duplication check sql

	SELECT
	    aes.assign_exam_student_id,
	    aes.examination_id,
	    aes.student_id,
	    COUNT(aes.assign_exam_student_id) AS num_student
	FROM
	    `adm_tran_assign_exam_student` AS aes
	GROUP BY
	    aes.student_id,
	    aes.examination_id
	HAVING
	    num_student > 1;

2.update end time

UPDATE 
    `adm_tran_assign_exam_student` as aes
    JOIN adm_tran_examination_lesson_plan_schedule as elps on elps.examination_id = aes.examination_id
    set aes.end_at = elps.end_time
WHERE
    aes.`end_at` IS NULL AND aes.start_time is not null
    and aes.examination_id > 7;



3.student upload ans paper

SELECT
    aes.start_time AS `Student Start`,
    e.name AS `Exam Name`,
    elps.start_time AS `Start Time`,
    elps.end_time AS `End Time`,
    e.duration AS `Duration`,
    aes.start_time AS `Student Start`,
    aes.end_at AS `Student End Time`,
    u.full_name AS `Student Name`,
    u.email AS `Email`,
    up.name AS program,
    p.name AS semester
FROM
    `adm_tran_assign_exam_student` AS aes
JOIN users AS u
ON
    u.id = aes.student_id
JOIN adm_tran_examination AS e
ON
    e.examination_id = aes.examination_id
JOIN adm_tran_program_student AS ps
ON
    ps.user_id = aes.student_id AND ps.is_active = 'y'
JOIN adm_mst_university_program AS up
ON
    up.university_program_id = ps.university_program_id
JOIN adm_mst_program AS p
ON
    p.program_id = ps.program_id
JOIN adm_tran_examination_lesson_plan_schedule AS elps
ON
    elps.examination_id = aes.examination_id
WHERE
    aes.all_question_one_file_upload IS NOT NULL AND e.examination_id > 7
ORDER BY
    e.examination_id
DESC; 


3.Assign exam but not upload answer sheet

SELECT
    aes.start_time AS `Student Start`,
    e.name AS `Exam Name`,
   --  e.`examination_id`,
   	-- aes.student_id,
    elps.start_time AS `Start Time`,
    elps.end_time AS `End Time`,
    e.duration AS `Duration`,
    aes.start_time AS `Student Start`,
    aes.end_at AS `Student End Time`,
    u.full_name AS `Student Name`,
    u.email AS `Email`,
    up.name AS program,
    p.name AS semester
FROM
    `adm_tran_assign_exam_student` AS aes
    
JOIN adm_tran_examination AS e
ON
    e.examination_id = aes.examination_id
   
JOIN users AS u
ON
    u.id = aes.student_id and u.user_type ='s'

JOIN adm_tran_program_student AS ps
ON
    ps.user_id = aes.student_id AND ps.is_active = 'y'
JOIN adm_mst_university_program AS up
ON
    up.university_program_id = ps.university_program_id
JOIN adm_mst_program AS p
ON
    p.program_id = ps.program_id
JOIN adm_tran_examination_lesson_plan_schedule AS elps
ON
    elps.examination_id = aes.examination_id
WHERE
    aes.all_question_one_file_upload IS NULL AND aes.examination_id > 7 
    -- AND u.id is null
    -- AND ps.program_student_id is null
ORDER BY
    aes.examination_id
DESC;   	    



3.Over All teacher


SELECT
    e.name AS `Exam Name`,
    up.name AS program,
    p.name AS semester,
    u.full_name AS `Student Name`,
    u.email AS `Email`,
    if(aes.all_question_one_file_upload,'Yes','No') as `Upload Answer Sheet`,
    if(aes.start_time,'Present','Absent') as `Attemp Exam`,
    aes.start_time AS `Student Start`,
    aes.end_at AS `Student End Time`,
   	u_.full_name AS `Invigilator Name`,
    u_.email AS `Invigilator Email`,
    e.duration AS `Duration`,
    elps.start_time AS `Exam Shedule From`,
    elps.end_time AS `Exam Shedule End At`
    
FROM
    `adm_tran_assign_exam_student` AS aes
    
JOIN adm_tran_examination AS e
ON
    e.examination_id = aes.examination_id
   
JOIN users AS u
ON
    u.id = aes.student_id and u.user_type ='s'

JOIN adm_tran_program_student AS ps
ON
    ps.user_id = aes.student_id AND ps.is_active = 'y'
JOIN adm_mst_university_program AS up
ON
    up.university_program_id = ps.university_program_id
JOIN adm_mst_program AS p
ON
    p.program_id = ps.program_id
JOIN adm_tran_examination_lesson_plan_schedule AS elps
ON
    elps.examination_id = aes.examination_id
JOIN adm_tran_assign_exam_teacher as aet on aet.examination_id = aes.examination_id 
JOIN users as u_ on u_.id = aet.teacher_id
WHERE
    aes.examination_id > 7 

ORDER BY
    aes.examination_id
DESC;

