1.ALTER TABLE `adm_tran_examination`
  DROP `start_time`,
  DROP `end_at`,
  DROP `result_process_status`;






======================= Amit Shee ====================

ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `examination_id` INT NULL DEFAULT NULL AFTER `routine_lesson_plan_session_id`;
 
ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `result_process_status` ENUM('p', 'c', 'i') NOT NULL DEFAULT 'i' AFTER `end_time`;
 
ALTER TABLE `adm_tran_assign_exam_student` ADD `course_structure_content_session_id` INT NULL DEFAULT NULL AFTER `routine_lesson_plan_session_id`;
 
-- Note: Satyajit need to put routine_lesson_plan_session_id from SP (cour_exam_examascontain)
 
ALTER TABLE `adm_tran_examination_lesson_plan_schedule` ADD `course_structure_content_session_id` INT NULL DEFAULT NULL AFTER `examination_id`;
 
-- Note: Satyajit need to put routine_lesson_plan_session_id from SP (cour_exam_examascontain)
 
ALTER TABLE `adm_tran_assign_exam_teacher` ADD `course_structure_content_session_id` INT NULL DEFAULT NULL AFTER `routine_lesson_plan_session_id`;
 
-- Note: Satyajit need to put routine_lesson_plan_session_id from SP (cour_exam_examascontain)
 
 
-- start_time and end_time also need to put table(adm_tran_examination_lesson_plan_schedule) from SP ()
 
 
Note: Exam old need to be migrated.

