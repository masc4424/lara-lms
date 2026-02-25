ALTER TABLE `adm_mst_question_categories` CHANGE `menual_order` 
`menual_order` INT NULL DEFAULT NULL;


ALTER TABLE `adm_tran_rapa_schedule` CHANGE `updated_at` `updated_at` TIMESTAMP NULL DEFAULT NULL;


ALTER TABLE `adm_tran_rapa_schedule_details_exam_time` CHANGE `start_on` `start_on` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP;

ALTER TABLE adm_client_settings_value ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_file_format ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_forum_pin_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_forum_post ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_forum_post_comment ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_forum_post_comment_like_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_forum_post_follow_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_gc_marking_scheme_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_award ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_blooms_taxonomy_level ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_camera ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_certificate_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_certificate_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_certificate_parameter ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_client ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_co ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_co_blooms_taxonomy ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_co_po ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_course_categories ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_course_type ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_courses ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_custom_link ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_degree_type ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_department ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_examination_configuration ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_examination_configuration_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_examination_lesson_plan ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_examination_name ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_faq_categories ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_gc_marking_scheme_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_gender ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_holy_day_type ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_ind_student_certification ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_ind_student_custom_marking_scheme_val ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_lesson_plan_reason ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_library ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_module ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_paper_structure ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_partial_mark_rules ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_partial_mark_rules_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_po ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_po_account ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_po_program ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_poll_content ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_poll_settings ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_poll_user_response ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_program ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_question_categories ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_question_difficulty ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_question_type ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_question_type_label ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_rapa_exam_type ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_remark_search_key ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_result_formate_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_result_formate_marks_divition ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_rfid ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_routine_categories ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_routine_lesson_plan_session ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_section ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_semester_nature ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_semester_type ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_session ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_specialization ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_survey_exam ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_university_program ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_university_program_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_university_program_course_semester ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_upcomming_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_mst_venue_selection ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_result_template ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_schedule_result_template ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_test_gurd_exam_center ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_academic_group ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_academic_struct ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_active_course_student_grade ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_announcements ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_api_import_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_assign_exam_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_assign_exam_teacher ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_assign_exam_teacher_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_assign_exam_teacher_student_feedback ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_assign_exam_teacher_student_marks ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_bulk_import_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_chat_block_user ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_criteria ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_student_temp ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_survey ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_survey_answer ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_survey_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_survey_question ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_survey_question_cos ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_survey_settings ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_template_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_course_term ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_coursetype_degreetype_mapping ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_email_sms_service ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_es_student_enrolement ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_es_student_enrolement_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;




ALTER TABLE adm_tran_examination_lesson_plan_schedule ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_panel ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_panel_member ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_panel_schedule ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_panel_schedule_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_question ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_result ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_application ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_applicnt_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_award ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_details_total_result_marks ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_program_or_semester ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_slot ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_examination_schedule_university_program ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_faq ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_forum_head ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_gc_marking_scheme ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_holy_day_calendar ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_holy_day_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_ind_grade_book ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_lesson_plan ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_lesson_plan_blooms_taxonomy ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_lesson_plan_cos ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_lesson_plan_exam_content ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_lesson_plan_units ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_library_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_marksheet_course_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_marksheet_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_marksheet_ind_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_omp_attendances ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_omp_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_omp_transactions ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_others_type_marks ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_paragraph_contain ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_program_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_question ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_rapa_schedule ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_rapa_schedule_details ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_rapa_schedule_details_exam_time ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_rapa_schedule_details_student ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_routine ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_routine_header ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_rubric ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_schedule_admit_card ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_tab2 ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_teacher ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_teacher_address ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_teacher_bank ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_teacher_lesson_plan_course ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_teacher_lesson_plan_course_session ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_temp_ai_face_attendances ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_temp_routine ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_tran_venue ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_academic_structure_user_role ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_announcements_users ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_bulk_import_validation ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_client_package ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_client_role ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_course_page ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_course_section_unprogram ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_course_user ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_library_integrate_question ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_notification_attachments ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_notification_headers ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_notification_ind_entities ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_notification_messages ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_notification_selective_mails ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_notification_users ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_student_attendence ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_trn_term ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE adm_user_semester ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE aiauth_clients ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE batch ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE ch_messages ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE courses ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE oauth_access_tokens ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE oauth_auth_codes ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE oauth_personal_access_clients ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE proc_mst_action ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE proc_mst_respone_value ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE proc_tran_api_response ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE proc_tran_lms_response_process_value ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE roles ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE shedule_paper_allot_hod ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;


ALTER TABLE temp_adm_tran_term_up_program_semester ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;

 
ALTER TABLE users ADD `erp_id` VARCHAR(150) NULL DEFAULT NULL AFTER `client_id`;



ALTER TABLE `adm_client_settings_value`
ADD `sync_central_domain_enable` enum('y','n') COLLATE 'utf8mb4_general_ci' NOT NULL DEFAULT 'n' AFTER `activity_log_enable`;








ALTER TABLE `adm_tran_course_survey` ADD `name` VARCHAR(255) NULL DEFAULT NULL AFTER `course_survey_id`;

ALTER TABLE `adm_tran_course_survey_header` CHANGE `course_id` `course_id` INT NULL DEFAULT NULL;

ALTER TABLE `adm_tran_course_survey_header` ADD `course_structure_id` INT NULL DEFAULT NULL AFTER `course_id`;

ALTER TABLE `adm_tran_examination` CHANGE `exam_type` `exam_type` ENUM('e','q','a','s') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'e' COMMENT 'e->exam;q->quizzes;a->assignment';

ALTER TABLE adm_tran_examination
DROP COLUMN start_time,
DROP COLUMN end_at;

ALTER TABLE adm_tran_examination_lesson_plan_schedule
ADD COLUMN course_structure_content_session_id INT NULL AFTER examination_id,
ADD COLUMN result_process_status ENUM('p', 'c', 'i') DEFAULT 'i' AFTER end_time;

INSERT INTO adm_mst_media_type (
  media_type_id, code, name, icon, is_active, ordering, special_case
) VALUES (
  10, 'survey', 'Survey', 'ti ti-clipboard-data', 'y', 9, 'y'
);

ALTER TABLE adm_tran_assign_exam_student
ADD COLUMN course_structure_content_session_id INT NULL
AFTER routine_lesson_plan_session_id;

ALTER TABLE adm_tran_assign_exam_teacher
ADD COLUMN course_structure_content_session_id INT NULL
AFTER routine_lesson_plan_session_id;


ALTER TABLE `adm_tran_student_examination` CHANGE `desc_ans1` `desc_ans1` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL, CHANGE `desc_ans2` `desc_ans2` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL, CHANGE `doc_ans1` `doc_ans1` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL, CHANGE `doc_ans2` `doc_ans2` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL, CHANGE `student_remark` `student_remark` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL, CHANGE `teacher_remark` `teacher_remark` TEXT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NULL DEFAULT NULL;



ALTER TABLE `adm_tran_examination_schedule_details` CHANGE `courses_id` `mst_courses_id` INT(11) NOT NULL;

ALTER TABLE `adm_tran_examination_schedule_applicnt_course` CHANGE `courses_id` `mst_courses_id` INT(11) NOT NULL;

ALTER TABLE `adm_tran_examination_schedule_applicnt_course` ADD `university_program_id` INT(11 ) NOT NULL AFTER `mst_courses_id`, ADD `program_id` INT(11) NOT NULL AFTER `university_program_id`;

