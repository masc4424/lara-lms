SELECT table_name, table_rows FROM INFORMATION_SCHEMA.TABLES WHERE table_schema = 'mig_ais' HAVING table_rows=0;

DROP TABLE 
	`adm_mst_examination_configuration_details_20240306`, 
	`adm_mst_examination_configuration_details_back`, 
	`adm_mst_examination_configuration_details_mig`, 
	`adm_tran_program_student_back04032024`;


DROP TABLE `adm_mst_question_type_back`, 
`adm_off_line_question_lebel_20240326`, 
`adm_off_line_question_sl_20240326`,
 `adm_tran_assign_exam_student_20240306`,
 `adm_tran_examination_question_20240326`, 
 `permissions_20240215`, 
 `users_back20240304`;


DROP TABLE `adm_tran_bulk_export_template`, 
`adm_tran_bulk_import_details`, 
`adm_tran_bulk_import_header`; 


DROP TABLE `adm_tran_omp_routine`,
 `adm_tran_routine`,
  `adm_tran_routine_header`;

DROP TABLE `adm_trn_term_back`;


DROP TABLE `activity_log`, 
`adm_incr`, 
`adm_mst_holy_day_type`, 
`adm_mst_library`, 
`adm_mst_omp`, 
`adm_mst_paper_structure`, 
`adm_mst_program_course`, 
`adm_mst_upcomming_course`,
 `adm_tran_announcements`, 
 `adm_tran_assign_exam_teacher`, 
 `adm_tran_assign_exam_teacher_student`, 
 `adm_tran_assign_exam_teacher_student_feedback`, 
 `adm_tran_assign_exam_teacher_student_marks`, 
 `adm_tran_course_student_performance`, 
 `adm_tran_course_term`, 
 `adm_tran_examination_result`, 
 `adm_tran_holy_day_calendar`, 
 `adm_tran_holy_day_course`, 
 `adm_tran_library_course`, 
 `adm_tran_omp_details`, 
 `adm_tran_student_examination_matching_option`, 
 `adm_tran_teacher`, 
 `adm_tran_teacher_address`, 
 `adm_tran_teacher_bank`, 
 `adm_trn_academic_structure_user_role`;



 DROP TABLE `adm_trn_course_page`, `adm_trn_library_integrate_question`, `adm_trn_program_user`, `adm_trn_student_attendence`, `adm_trn_term_program`, `googlemeets`, `instructor_settings`, `oauth_access_tokens`, `oauth_auth_codes`, `oauth_refresh_tokens`, `orders`, `sessions`;






========================================New Table =================
adm_tran_routine
adm_mst_university_program
adm_mst_university_program_course



