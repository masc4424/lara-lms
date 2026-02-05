<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientSettingsValueModel extends Model
{
    protected $table = 'adm_client_settings_value';
    protected $primaryKey = 'settings_value_id';
    
    protected $fillable = [
        'course_default_image',
        'user_profile_default_image',
        'single_user_onboarding_mail',
        'bulk_user_onboarding_mail',
        'course_activation_mail',
        'notification_mail',
        'user_img_sync_with_ai',
        'user_attendance_with_ai',
        'ai_image_proctoring',
        'ckeditor_image_upload_as_base64',
        'enable_s3_configuration',
        'activity_log_enable',
        'sync_central_domain_enable',
        'is_custom_marks_schedule_exam',
        'max_sync_users_onetime',
        'examination_max_time',
        'remainder_notification_max_user',
        'max_no_of_routine_notification',
        'at_a_time_no_of_whatsapp_msg',
        'activity_log_enable_with_third_party_api_enable',
        'lesson_plan_assesment_quiz_assign_student_manually',
        'is_slot_specific_schedule',
        'is_exam_schedule_date_remove',
        'enable_gps_for_attendance',
        'is_required_exam_manual_submit',
        's3_sub_bucket',
        'is_active',
        'is_program_tagging',
        'has_course_mentor',
        'enable_survey_feedback',
        'back_log_routine_enabled',
        'minimise_exam_implementation',
        'is_marking_scheme_publish_by_teacher',
        'is_copy_prev_yr_course_structure',
        'is_blooms_required',
        'pre_exam_automation',
        'exam_paper_format',
        'exam_enrolment_student_method',
        'client_id',
        'erp_id',
        'program_dependency_id',
        'exam_screen_name',
        'section_create_method',
        'marking_scheme_value',
        'student_assign_course_section',
        'due_date_enable_for_quiz',
        'due_date_enable_for_assignment',
        'password_format',
        'is_section_order',
        'answersheet_upload_without_attendance',
        'calendar_display_type',
        'attendance_grace_period_for_teacher',
        'routine_start_time',
        'routine_end_time',
        'over_all_result_process_method',
        'student_academic_structure_method',
        'course_certificate_publish_for',
        'admit_card_number_generate_methode',
        'organization_code',
        'created_at',
        'created_by',
        'updated_at',
        'updated_by',
    ];

}
