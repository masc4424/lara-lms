TRUNCATE TABLE `au_20250804_1`.`activity_log`;

TRUNCATE TABLE adm_mst_system_dowload_gn_file;
TRUNCATE adm_tran_api_import_details;
TRUNCATE adm_tran_assign_exam_student_activity;
TRUNCATE adm_tran_bulk_import_details;
TRUNCATE adm_tran_exam_schedule_foil;

TRUNCATE `adm_tran_exam_schedule_migration_student`;
TRUNCATE `adm_tran_exam_schedule_student`;
TRUNCATE `adm_tran_exam_schedule_venue`;

TRUNCATE adm_tran_external_api_calllog;

TRUNCATE adm_tran_question_btl_tagging;
TRUNCATE adm_tran_result_details;
TRUNCATE adm_tran_scorm_items;
TRUNCATE adm_tran_scorm_tracking_data;





update adm_trn_notification_users SET `client_id` = '77' WHERE `client_id` = 76;

update adm_trn_student_attendence SET `client_id` = '77' WHERE `client_id` = 76;

update adm_trn_term SET `client_id` = '77' WHERE `client_id` = 76;

update courses SET `client_id` = '77' WHERE `client_id` = 76;

update roles SET `client_id` = '77' WHERE `client_id` = 76;
UPDATE users SET `client_id` = '77' WHERE `client_id` = 76;




UPDATE  `adm_client_settings_value`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_forum_pin_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_forum_post`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_forum_post_comment`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_forum_post_comment_like_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_forum_post_follow_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_gc_marking_scheme_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_gc_marking_scheme_mst_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_award`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_blooms_taxonomy_level`  SET `client_id` = '77' WHERE `client_id` = 76;


UPDATE  `adm_mst_camera`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_certificate_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_certificate_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_certificate_parameter`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_co`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_courses`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_course_categories`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_course_type`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_co_blooms_taxonomy`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_co_po`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_co_po_delete_modify`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_degree_type`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_department`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_examination_configuration`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_examination_configuration_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_examination_lesson_plan`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_examination_name`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_gc_marking_scheme_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_gender`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_holy_day_type`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_ind_student_certification`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_ind_student_custom_marking_scheme_val`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_lesson_plan_reason`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_library`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_module`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_paper_structure`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_partial_mark_rules`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_partial_mark_rules_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_po`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_poll_content`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_poll_settings`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_poll_user_response`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_po_account`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_po_program`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_program`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_question_categories`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_question_difficulty`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_question_type_label`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_rapa_exam_type`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_remark_search_key`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_result_formate_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_result_formate_marks_divition`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_rfid`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_routine_categories`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_routine_lesson_plan_session`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_section`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_semester_nature`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_semester_type`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_session`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_specialization`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_survey_exam`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_university_program`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_university_program_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_university_program_course_semester`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_upcomming_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_mst_venue_selection`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_result_template`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_schedule_result_template`  SET `client_id` = '77' WHERE `client_id` = 76;


UPDATE  `adm_test_gurd_exam_center`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_academic_group`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_academic_struct`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_active_course_student_grade`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_announcements`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_api_import_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_assign_exam_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_assign_exam_teacher`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_assign_exam_teacher_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_assign_exam_teacher_student_feedback`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_assign_exam_teacher_student_marks`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_bulk_import_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_chat_block_user`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_coursetype_degreetype_mapping`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_criteria`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_student_temp`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_survey`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_survey_answer`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_survey_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_survey_question`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_survey_question_cos`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_survey_settings`  SET `client_id` = '77' WHERE `client_id` = 76;



UPDATE  `adm_tran_course_template_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_course_term`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_ecom_users`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_email_sms_service`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_es_student_enrolement`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_es_student_enrolement_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_lesson_plan_schedule`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_panel`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_panel_member`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_panel_schedule`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_panel_schedule_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_question`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_result`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_application`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_applicnt_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_award`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_details_total_result_marks`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_program_or_semester`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_review_application`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_review_applicnt_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_slot`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_examination_schedule_university_program`  SET `client_id` = '77' WHERE `client_id` = 76;


UPDATE  `adm_tran_exam_slot`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_exam_slot_invigilator`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_exam_slot_invigilator_student`  SET `client_id` = '77' WHERE `client_id` = 76;



UPDATE  `adm_tran_external_api_details`  SET `client_id` = '77' WHERE `client_id` = 76;


UPDATE  `adm_tran_faq`  SET `client_id` = '77' WHERE `client_id` = 76;



UPDATE  `adm_tran_forum_head`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_gc_indi_marking_scheme_custom_marks_indicator`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_gc_marking_scheme`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_gc_marking_scheme_custom_marks_indicators`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_gc_marking_scheme_custom_marks_score_mapping`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_gc_marking_scheme_ind_total_custom_marks`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_highest_education_values`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_holy_day_calendar`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_holy_day_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_ind_grade_book`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_lesson_plan`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_lesson_plan_blooms_taxonomy`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_lesson_plan_cos`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_lesson_plan_exam_content`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_lesson_plan_units`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_library_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_marking_scheme_co`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_marksheet_course_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_marksheet_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_marksheet_ind_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_omp_attendances`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_omp_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_omp_transactions`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_others_type_marks`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_paragraph_contain`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_profession`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_program_student`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_question`  SET `client_id` = '77' WHERE `client_id` = 76;


UPDATE  `adm_tran_rapa_schedule`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_rapa_schedule_details`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_rapa_schedule_details_exam_time`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_rapa_schedule_details_student`  SET `client_id` = '77' WHERE `client_id` = 76;


UPDATE  `adm_tran_routine`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_routine_header`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_rubric`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_schedule_admit_card`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_student_exam_answer_sheet`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_student_exam_answer_sheet_individual_upload`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_student_semester_subject_application`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_tab2`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_teacher`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_teacher_address`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_teacher_bank`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_teacher_lesson_plan_course`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_teacher_lesson_plan_course_session`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_temp_ai_face_attendances`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_temp_routine`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_term_sell_program`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_tran_venue`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_academic_structure_user_role`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_announcements_users`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_bulk_import_validation`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_client_package`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_client_role`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_course_page`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_course_section_unprogram`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_course_user`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_library_integrate_question`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_notification_attachments`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_notification_headers`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_notification_ind_entities`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_notification_messages`  SET `client_id` = '77' WHERE `client_id` = 76;

UPDATE  `adm_trn_notification_selective_mails`  SET `client_id` = '77' WHERE `client_id` = 76;
