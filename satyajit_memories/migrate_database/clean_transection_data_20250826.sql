delete from `activity_log`;
delete from `adm_mst_examination_configuration` where client_id != 1;
delete from `adm_mst_examination_configuration_details` where client_id != 1;
delete from `adm_mst_examination_lesson_plan` where client_id != 1;

delete from `adm_mst_ind_student_certification` where client_id != 1;
delete from `adm_mst_ind_student_custom_marking_scheme_val` where client_id != 1;
delete from `adm_mst_lesson_plan_reason` where client_id != 1;
delete from `adm_mst_partial_mark_rules` where client_id != 1;
delete from `adm_mst_partial_mark_rules_details` where client_id != 1;
delete from `adm_mst_po` where client_id != 1;
delete from `adm_mst_poll_content` where client_id != 1;
delete from `adm_mst_poll_settings` where client_id != 1;
delete from `adm_mst_poll_user_response` where client_id != 1;
delete from `adm_mst_po_account` where client_id != 1;
delete from `adm_mst_po_program` where client_id != 1;
delete from `adm_mst_rapa_exam_type` where client_id != 1;
delete from `adm_mst_remark_search_key` where client_id != 1;
delete from `adm_mst_result_formate_header` where client_id != 1;
delete from `adm_mst_result_formate_marks_divition` where client_id != 1;
delete from `adm_mst_rfid` where client_id != 1;
delete from `adm_mst_routine_lesson_plan_session` where client_id != 1;
delete from `adm_mst_survey_exam` where client_id != 1;
delete from `adm_mst_system_dowload_gn_file`;

delete from `adm_mst_upcomming_course` where client_id != 1;
delete from `adm_mst_venue_selection` where client_id != 1;
delete from `adm_off_line_question_lebel`;
delete from `adm_off_line_question_sl`;
delete from `adm_result_template` where client_id != 1;
delete from `adm_schedule_result_template` where client_id != 1;
delete from `adm_test_gurd_exam_center` where client_id != 1;
delete from `adm_tran_active_course_student_grade` where client_id != 1;
delete from `adm_tran_announcements` where client_id != 1;
delete from `adm_tran_api_import_details`;
delete from `adm_tran_api_import_header` where client_id != 1;
delete from `adm_tran_assign_exam_student` where client_id != 1;
delete from `adm_tran_assign_exam_student_activity`;
delete from `adm_tran_assign_exam_teacher` where client_id != 1;
delete from `adm_tran_assign_exam_teacher_student` where client_id != 1;
delete from `adm_tran_assign_exam_teacher_student_feedback` where client_id != 1;
delete from `adm_tran_assign_exam_teacher_student_marks` where client_id != 1;
delete from `adm_tran_bulk_import_details`;
delete from `adm_tran_bulk_import_header` where client_id != 1;
delete from `adm_tran_bulk_question_tagging`;
delete from `adm_tran_chat_block_user` where client_id != 1;
delete from `adm_tran_coursetype_degreetype_mapping` where client_id != 1;
delete from `adm_tran_course_content`;
delete from `adm_tran_course_criteria` where client_id != 1;
delete from `adm_tran_course_structure`;
delete from `adm_tran_course_structure_content_session`;
delete from `adm_tran_course_structure_co_mapping` where client_id != 1;
delete from `adm_tran_course_student` where client_id != 1;
delete from `adm_tran_course_student_performance`;
delete from `adm_tran_course_student_temp` where client_id != 1;
delete from `adm_tran_course_survey` where client_id != 1;
delete from `adm_tran_course_survey_answer` where client_id != 1;
delete from `adm_tran_course_survey_header` where client_id != 1;
delete from `adm_tran_course_survey_question` where client_id != 1;
delete from `adm_tran_course_survey_question_cos` where client_id != 1;
delete from `adm_tran_course_survey_settings` where client_id != 1;
delete from `adm_tran_course_template`;
delete from `adm_tran_course_template_header` where client_id != 1;
delete from `adm_tran_course_term` where client_id != 1;
delete from `adm_tran_ecom_users` where client_id != 1;
delete from `adm_tran_email_sms_service` where client_id != 1;
delete from `adm_tran_es_student_enrolement` where client_id != 1;
delete from `adm_tran_es_student_enrolement_course` where client_id != 1;
delete from `adm_tran_examination` where client_id != 1;
delete from `adm_tran_examination_lesson_plan_schedule` where client_id != 1;
delete from `adm_tran_examination_panel` where client_id != 1;
delete from `adm_tran_examination_panel_member` where client_id != 1;
delete from `adm_tran_examination_panel_schedule` where client_id != 1;
delete from `adm_tran_examination_panel_schedule_student` where client_id != 1;
delete from `adm_tran_examination_question` where client_id != 1;
delete from `adm_tran_examination_result` where client_id != 1;
delete from `adm_tran_examination_schedule` where client_id != 1;
delete from `adm_tran_examination_schedule_application` where client_id != 1;
delete from `adm_tran_examination_schedule_applicnt_course` where client_id != 1;
delete from `adm_tran_examination_schedule_award` where client_id != 1;
delete from `adm_tran_examination_schedule_details` where client_id != 1;
delete from `adm_tran_examination_schedule_details_total_result_marks` where client_id != 1;
delete from `adm_tran_examination_schedule_program_or_semester` where client_id != 1;
delete from `adm_tran_examination_schedule_review_application` where client_id != 1;
delete from `adm_tran_examination_schedule_review_applicnt_course` where client_id != 1;
delete from `adm_tran_examination_schedule_slot` where client_id != 1;
delete from `adm_tran_examination_schedule_university_program` where client_id != 1;
delete from `adm_tran_exam_schedule_foil` ;
delete from `adm_tran_exam_schedule_migration_student`;
delete from `adm_tran_exam_schedule_student`;
delete from `adm_tran_exam_schedule_venue` ;
delete from `adm_tran_exam_slot` where client_id != 1;
delete from `adm_tran_exam_slot_invigilator` where client_id != 1;
delete from `adm_tran_exam_slot_invigilator_student` where client_id != 1;
delete from `adm_tran_external_api_calllog`;
delete from `adm_tran_external_api_details` where client_id != 1;
delete from `adm_tran_external_api_parameters`;
delete from `adm_tran_faq` where client_id != 1;
delete from `adm_tran_foil_registration_question_papper`;
delete from `adm_tran_forum_head` where client_id != 1;
delete from `adm_tran_gc_indi_marking_scheme_custom_marks_indicator` where client_id != 1;
delete from `adm_tran_gc_marking_scheme` where client_id != 1;
delete from `adm_tran_gc_marking_scheme_custom_marks_indicators` where client_id != 1;
delete from `adm_tran_gc_marking_scheme_custom_marks_score_mapping` where client_id != 1;
delete from `adm_tran_gc_marking_scheme_ind_total_custom_marks` where client_id != 1;
delete from `adm_tran_holy_day_calendar` where client_id != 1;
delete from `adm_tran_holy_day_course` where client_id != 1;
delete from `adm_tran_ind_grade_book` where client_id != 1;
delete from `adm_tran_lesson_plan` where client_id != 1;
delete from `adm_tran_lesson_plan_blooms_taxonomy` where client_id != 1;
delete from `adm_tran_lesson_plan_cos` where client_id != 1;
delete from `adm_tran_lesson_plan_exam_content` where client_id != 1;
delete from `adm_tran_lesson_plan_units` where client_id != 1;
delete from `adm_tran_library_course` where client_id != 1;
delete from `adm_tran_marking_scheme_co` where client_id != 1;
delete from `adm_tran_marksheet_course_student` where client_id != 1;
delete from `adm_tran_marksheet_header` where client_id != 1;
delete from `adm_tran_marksheet_ind_student` where client_id != 1;
delete from `adm_tran_matching_option` ;
delete from `adm_tran_off_line_question_saffal` ;
delete from `adm_tran_off_safal_question_set`;
delete from `adm_tran_omp_attendances` where client_id != 1;
delete from `adm_tran_omp_details` where client_id != 1;
delete from `adm_tran_omp_examination`;
delete from `adm_tran_omp_routine`;
delete from `adm_tran_omp_transactions` where client_id != 1;
delete from `adm_tran_others_type_marks` where client_id != 1;
delete from `adm_tran_paragraph_contain` where client_id != 1;
delete from `adm_tran_profession` where client_id != 1;
delete from `adm_tran_program_student` where client_id != 1;
delete from `adm_tran_question` where client_id != 1;
delete from `adm_tran_question_btl_tagging` ;
delete from `adm_tran_question_co_tagging`;
delete from `adm_tran_question_option` ;
delete from `adm_tran_question_tagging`;
delete from `adm_tran_rapa_schedule` where client_id != 1;
delete from `adm_tran_rapa_schedule_details` where client_id != 1;
delete from `adm_tran_rapa_schedule_details_exam_time` where client_id != 1;
delete from `adm_tran_rapa_schedule_details_student` where client_id != 1;
delete from `adm_tran_result_details`;
delete from `adm_tran_routine` where client_id != 1;
delete from `adm_tran_routine_header` where client_id != 1;
delete from `adm_tran_routine_header_section` ;
delete from `adm_tran_rubric` where client_id != 1;
delete from `adm_tran_schedule_admit_card` where client_id != 1;
delete from `adm_tran_scorm_items` ;
delete from `adm_tran_scorm_tracking_data` ;
delete from `adm_tran_send_application_alert` ;
delete from `adm_tran_student_examination` ;
delete from `adm_tran_student_examination_ai_respone` ;
delete from `adm_tran_student_examination_final` ;
delete from `adm_tran_student_examination_matching_option` ;
delete from `adm_tran_student_examination_matching_option_final` ;
delete from `adm_tran_student_examination_option` ;
delete from `adm_tran_student_examination_option_final` ;
delete from `adm_tran_student_exam_answer_sheet` ;
delete from `adm_tran_student_exam_answer_sheet_individual_upload` ;
delete from `adm_tran_student_program_course_application` ;
delete from `adm_tran_student_semester_subject_application` where client_id != 1;
delete from `adm_tran_tab2` where client_id != 1;
delete from `adm_tran_teacher` where client_id != 1;
delete from `adm_tran_teacher_address` where client_id != 1;
delete from `adm_tran_teacher_bank` where client_id != 1;
delete from `adm_tran_teacher_lesson_plan_course` where client_id != 1;
delete from `adm_tran_teacher_lesson_plan_course_session` where client_id != 1;
delete from `adm_tran_temp_ai_face_attendances` where client_id != 1;
delete from `adm_tran_temp_routine` where client_id != 1;
delete from `adm_tran_term_sell_program` where client_id != 1;
delete from `adm_tran_venue` where client_id != 1;
delete from `adm_tran_venu_selection_temp` ;
delete from `adm_trn_academic_structure_user_role` where client_id != 1;
delete from `adm_trn_announcements_users` where client_id != 1;
delete from `adm_trn_api_import_validation_ind_status` ;
delete from `adm_trn_bulk_import_validation` where client_id != 1;
delete from `adm_trn_bulk_import_validation_ind_status` ;

delete from `adm_trn_course_page` where client_id != 1;
delete from `adm_trn_course_section_unprogram` where client_id != 1;
delete from `adm_trn_course_user` where client_id != 1;
delete from `adm_trn_employee_details` ;
delete from `adm_trn_library_integrate_question` where client_id != 1;
delete from `adm_trn_notification_attachments` where client_id != 1;


delete from  `adm_trn_notification_headers` where client_id != 1;
delete from  `adm_trn_notification_ind_entities` where client_id != 1;
delete from  `adm_trn_notification_messages` where client_id != 1;
delete from  `adm_trn_notification_selective_mails` where client_id != 1;
delete from  `adm_trn_notification_users` where client_id != 1;
delete from  `adm_trn_program_user` ;
delete from  `adm_trn_student_attendence` where client_id != 1;
delete from  `adm_trn_temp_copy_content` ;
delete from  `adm_trn_temp_student_program_swap` where client_id != 1;
delete from  `adm_trn_temp_student_registrations`; 
delete from  `adm_trn_term` where client_id != 1;
delete from  `adm_trn_term_program` ;
delete from  `adm_user_generate_id` ;
delete from  `adm_user_semester` where client_id != 1;
delete from  `courses` where client_id != 1;





DELETE
    u.*
FROM
    `users` AS u
WHERE
    user_type != 'c' and (suppot_user_type != 'c' or suppot_user_type is null);



DELETE

    mhr.*
FROM
    `model_has_roles` as mhr 
    LEFT JOIN users as u on mhr.model_id = u.id
    where u.id is null;   
    

DELETE

    mhr.*
FROM
    `adm_trn_academic_structure_user_role` as mhr 
    LEFT JOIN users as u on mhr.user_id = u.id
    where u.id is null;     