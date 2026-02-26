TRUNCATE `adm_tran_course_student`;
TRUNCATE `adm_trn_course_user`;


TRUNCATE `adm_mst_ind_student_custom_marking_scheme_val`;
TRUNCATE `adm_tran_assign_exam_teacher_student_marks`;
TRUNCATE `adm_tran_examination_schedule_details_total_result_marks`;
TRUNCATE `adm_tran_gc_indi_marking_scheme_custom_marks_indicator`;
TRUNCATE `adm_tran_gc_marking_scheme_custom_marks_indicators`;
TRUNCATE `adm_tran_gc_marking_scheme_custom_marks_score_mapping`;
TRUNCATE `adm_tran_gc_marking_scheme_ind_total_custom_marks`;
TRUNCATE `adm_tran_marksheet_course_student`;
TRUNCATE `adm_tran_marksheet_header`;
TRUNCATE `adm_tran_marksheet_ind_student`;



TRUNCATE `adm_tran_active_course_student_grade`;
TRUNCATE `adm_tran_ind_grade_book`;



TRUNCATE `adm_schedule_result_template`;
TRUNCATE `adm_tran_examination_lesson_plan_schedule`;
TRUNCATE `adm_tran_examination_panel_schedule`;
TRUNCATE `adm_tran_examination_panel_schedule_student`;
TRUNCATE `adm_tran_examination_schedule`;
TRUNCATE `adm_tran_examination_schedule_application`;
TRUNCATE `adm_tran_examination_schedule_applicnt_course`;
TRUNCATE `adm_tran_examination_schedule_award`;
TRUNCATE `adm_tran_examination_schedule_details`;
TRUNCATE `adm_tran_examination_schedule_details_total_result_marks`;
TRUNCATE `adm_tran_examination_schedule_program_or_semester`;
TRUNCATE `adm_tran_examination_schedule_slot`;
TRUNCATE `adm_tran_examination_schedule_university_program`;
TRUNCATE `adm_tran_exam_schedule_foil`;
TRUNCATE `adm_tran_exam_schedule_migration_student`;
TRUNCATE `adm_tran_exam_schedule_student`;
TRUNCATE `adm_tran_exam_schedule_venue`;
TRUNCATE `adm_tran_rapa_schedule`;
TRUNCATE `adm_tran_rapa_schedule_details`;
TRUNCATE `adm_tran_rapa_schedule_details_exam_time`;
TRUNCATE `adm_tran_rapa_schedule_details_student`;
TRUNCATE `adm_tran_schedule_admit_card`;


TRUNCATE `adm_mst_examination_configuration`;
TRUNCATE `adm_mst_examination_configuration_details`;
TRUNCATE `adm_mst_examination_lesson_plan`;
TRUNCATE `adm_mst_rapa_exam_type`;
TRUNCATE `adm_mst_survey_exam`;
TRUNCATE `adm_test_gurd_exam_center`;
TRUNCATE `adm_tran_assign_exam_student`;
TRUNCATE `adm_tran_assign_exam_student_activity`;
TRUNCATE `adm_tran_assign_exam_teacher`;
TRUNCATE `adm_tran_assign_exam_teacher_student`;
TRUNCATE `adm_tran_assign_exam_teacher_student_feedback`;
TRUNCATE `adm_tran_assign_exam_teacher_student_marks`;
TRUNCATE `adm_tran_examination`;
TRUNCATE `adm_tran_examination_lesson_plan_schedule`;
TRUNCATE `adm_tran_examination_panel`;
TRUNCATE `adm_tran_examination_panel_member`;
TRUNCATE `adm_tran_examination_panel_schedule`;
TRUNCATE `adm_tran_examination_panel_schedule_student`;
TRUNCATE `adm_tran_examination_question`;
TRUNCATE `adm_tran_examination_result`;
TRUNCATE `adm_tran_examination_schedule`;
TRUNCATE `adm_tran_examination_schedule_application`;
TRUNCATE `adm_tran_examination_schedule_applicnt_course`;
TRUNCATE `adm_tran_examination_schedule_award`;
TRUNCATE `adm_tran_examination_schedule_details`;
TRUNCATE `adm_tran_examination_schedule_details_total_result_marks`;
TRUNCATE `adm_tran_examination_schedule_program_or_semester`;
TRUNCATE `adm_tran_examination_schedule_slot`;
TRUNCATE `adm_tran_examination_schedule_university_program`;
TRUNCATE `adm_tran_exam_schedule_foil`;
TRUNCATE `adm_tran_exam_schedule_migration_student`;
TRUNCATE `adm_tran_exam_schedule_student`;
TRUNCATE `adm_tran_exam_schedule_venue`;
TRUNCATE `adm_tran_exam_slot`;
TRUNCATE `adm_tran_exam_slot_invigilator`;
TRUNCATE `adm_tran_exam_slot_invigilator_student`;
TRUNCATE `adm_tran_lesson_plan_exam_content`;
TRUNCATE `adm_tran_omp_examination`;
TRUNCATE `adm_tran_rapa_schedule_details_exam_time`;
TRUNCATE `adm_tran_student_examination`;
TRUNCATE `adm_tran_student_examination_ai_respone`;
TRUNCATE `adm_tran_student_examination_final`;
TRUNCATE `adm_tran_student_examination_matching_option`;
TRUNCATE `adm_tran_student_examination_matching_option_final`;
TRUNCATE `adm_tran_student_examination_option`;
TRUNCATE `adm_tran_student_examination_option_final`;
TRUNCATE `adm_tran_student_exam_answer_sheet`;
TRUNCATE `adm_tran_student_exam_answer_sheet_individual_upload`;



TRUNCATE `adm_student`;
TRUNCATE `adm_tran_course_student`;
TRUNCATE `adm_tran_program_student`;
TRUNCATE `adm_tran_program_student_back`;
TRUNCATE `adm_trn_student_attendence`;

TRUNCATE `courses`;
TRUNCATE `adm_trn_term`;
TRUNCATE `adm_tran_foil_registration_question_papper`

TRUNCATE `adm_tran_tab2`
TRUNCATE `adm_mst_venue_selection`;
DELETE FROM `users` WHERE `user_type` = 's';