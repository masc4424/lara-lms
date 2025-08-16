<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use DB;
use Exception;

class MasterSetupTableCheck extends Model
{
    use HasFactory;

    // Central list of all tables
    protected $table_list = [
        'activity_log', 'adm_client_settings_value', 'adm_file_format', 'adm_forum_pin_details',
        'adm_forum_post', 'adm_forum_post_comment', 'adm_forum_post_comment_like_details',
        'adm_forum_post_follow_details', 'adm_gc_marking_scheme_course', 'adm_gc_marking_scheme_mst_course',
        'adm_incr', 'adm_mst_academic_type', 'adm_mst_award', 'adm_mst_blooms_taxonomy_level',
        'adm_mst_bulk_import_validation_rule', 'adm_mst_camera', 'adm_mst_certificate_details',
        'adm_mst_certificate_header', 'adm_mst_certificate_parameter', 'adm_mst_client', 'adm_mst_co',
        'adm_mst_co_blooms_taxonomy', 'adm_mst_co_po', 'adm_mst_co_po_delete_modify',
        'adm_mst_course_categories', 'adm_mst_course_type', 'adm_mst_courses', 'adm_mst_custom_link',
        'adm_mst_degree_type', 'adm_mst_department', 'adm_mst_examination_configuration',
        'adm_mst_examination_configuration_details', 'adm_mst_examination_lesson_plan',
        'adm_mst_examination_name', 'adm_mst_external_api_header', 'adm_mst_faq_categories',
        'adm_mst_gc_marking_scheme_header', 'adm_mst_gender', 'adm_mst_holy_day_type',
        'adm_mst_ind_student_certification', 'adm_mst_ind_student_custom_marking_scheme_val',
        'adm_mst_lesson_plan_reason', 'adm_mst_library', 'adm_mst_media_type', 'adm_mst_module',
        'adm_mst_omp', 'adm_mst_package', 'adm_mst_package_module', 'adm_mst_paper_structure',
        'adm_mst_partial_mark_rules', 'adm_mst_partial_mark_rules_details', 'adm_mst_po',
        'adm_mst_po_account', 'adm_mst_po_program', 'adm_mst_poll_content', 'adm_mst_poll_settings',
        'adm_mst_poll_user_response', 'adm_mst_program', 'adm_mst_question_categories',
        'adm_mst_question_difficulty', 'adm_mst_question_paper_set', 'adm_mst_question_type',
        'adm_mst_question_type_label', 'adm_mst_rapa_exam_type', 'adm_mst_remark_search_key',
        'adm_mst_result_formate_header', 'adm_mst_result_formate_marks_divition', 'adm_mst_rfid',
        'adm_mst_routine_categories', 'adm_mst_routine_lesson_plan_session', 'adm_mst_section',
        'adm_mst_semester_nature', 'adm_mst_semester_type', 'adm_mst_session', 'adm_mst_shedule_nature',
        'adm_mst_specialization', 'adm_mst_survey_exam', 'adm_mst_system_dowload_gn_file',
        'adm_mst_term_type', 'adm_mst_university_program', 'adm_mst_university_program_course',
        'adm_mst_university_program_course_semester', 'adm_mst_university_program_details',
        'adm_mst_upcomming_course', 'adm_mst_venue_selection', 'adm_off_line_question_lebel',
        'adm_off_line_question_sl', 'adm_result_template', 'adm_schedule_result_template',
        'adm_student', 'adm_sync_student_profile_data', 'adm_test_gurd_exam_center',
        'adm_tran_academic_group', 'adm_tran_academic_struct', 'adm_tran_active_course_student_grade',
        'adm_tran_announcements', 'adm_tran_api_import_details', 'adm_tran_api_import_header',
        'adm_tran_assign_exam_student', 'adm_tran_assign_exam_student_activity',
        'adm_tran_assign_exam_teacher', 'adm_tran_assign_exam_teacher_student',
        'adm_tran_assign_exam_teacher_student_feedback', 'adm_tran_assign_exam_teacher_student_marks',
        'adm_tran_bulk_export_template', 'adm_tran_bulk_import_details', 'adm_tran_bulk_import_header',
        'adm_tran_bulk_question_tagging', 'adm_tran_chat_block_user', 'adm_tran_course_content',
        'adm_tran_course_criteria', 'adm_tran_course_structure', 'adm_tran_course_structure_content_session',
        'adm_tran_course_student', 'adm_tran_course_student_performance', 'adm_tran_course_student_temp',
        'adm_tran_course_survey', 'adm_tran_course_survey_answer', 'adm_tran_course_survey_header',
        'adm_tran_course_survey_question', 'adm_tran_course_survey_question_cos',
        'adm_tran_course_survey_settings', 'adm_tran_course_template', 'adm_tran_course_template_header',
        'adm_tran_course_term', 'adm_tran_coursetype_degreetype_mapping', 'adm_tran_ecom_users',
        'adm_tran_email_sms_service', 'adm_tran_es_student_enrolement', 'adm_tran_es_student_enrolement_course',
        'adm_tran_exam_schedule_foil', 'adm_tran_exam_schedule_migration_student',
        'adm_tran_exam_schedule_student', 'adm_tran_exam_schedule_venue', 'adm_tran_exam_slot',
        'adm_tran_exam_slot_invigilator', 'adm_tran_exam_slot_invigilator_student', 'adm_tran_examination',
        'adm_tran_examination_lesson_plan_schedule', 'adm_tran_examination_panel',
        'adm_tran_examination_panel_member', 'adm_tran_examination_panel_schedule',
        'adm_tran_examination_panel_schedule_student', 'adm_tran_examination_question',
        'adm_tran_examination_result', 'adm_tran_examination_schedule',
        'adm_tran_examination_schedule_application', 'adm_tran_examination_schedule_applicnt_course',
        'adm_tran_examination_schedule_award', 'adm_tran_examination_schedule_details',
        'adm_tran_examination_schedule_details_total_result_marks',
        'adm_tran_examination_schedule_program_or_semester', 'adm_tran_examination_schedule_review_application',
        'adm_tran_examination_schedule_review_applicnt_course', 'adm_tran_examination_schedule_slot',
        'adm_tran_examination_schedule_university_program', 'adm_tran_external_api_calllog',
        'adm_tran_external_api_details', 'adm_tran_external_api_parameters', 'adm_tran_faq',
        'adm_tran_foil_registration_question_papper', 'adm_tran_forum_head',
        'adm_tran_gc_indi_marking_scheme_custom_marks_indicator', 'adm_tran_gc_marking_scheme',
        'adm_tran_gc_marking_scheme_custom_marks_indicators', 'adm_tran_gc_marking_scheme_custom_marks_score_mapping',
        'adm_tran_gc_marking_scheme_ind_total_custom_marks', 'adm_tran_highest_education_values',
        'adm_tran_holy_day_calendar', 'adm_tran_holy_day_course', 'adm_tran_ind_grade_book',
        'adm_tran_lesson_plan', 'adm_tran_lesson_plan_blooms_taxonomy', 'adm_tran_lesson_plan_cos',
        'adm_tran_lesson_plan_exam_content', 'adm_tran_lesson_plan_units', 'adm_tran_library_course',
        'adm_tran_marking_scheme_co', 'adm_tran_marksheet_course_student', 'adm_tran_marksheet_header',
        'adm_tran_marksheet_ind_student', 'adm_tran_matching_option', 'adm_tran_off_line_question_saffal',
        'adm_tran_off_safal_question_set', 'adm_tran_omp_attendances', 'adm_tran_omp_details',
        'adm_tran_omp_examination', 'adm_tran_omp_routine', 'adm_tran_omp_transactions',
        'adm_tran_others_type_marks', 'adm_tran_paragraph_contain', 'adm_tran_profession',
        'adm_tran_program_student', 'adm_tran_program_student_back', 'adm_tran_question',
        'adm_tran_question_btl_tagging', 'adm_tran_question_co_tagging', 'adm_tran_question_option',
        'adm_tran_question_tagging', 'adm_tran_rapa_schedule', 'adm_tran_rapa_schedule_details',
        'adm_tran_rapa_schedule_details_exam_time', 'adm_tran_rapa_schedule_details_student',
        'adm_tran_result_details', 'adm_tran_routine', 'adm_tran_routine_header',
        'adm_tran_routine_header_section', 'adm_tran_rubric', 'adm_tran_schedule_admit_card',
        'adm_tran_scorm_items', 'adm_tran_scorm_tracking_data', 'adm_tran_send_application_alert',
        'adm_tran_student_exam_answer_sheet', 'adm_tran_student_exam_answer_sheet_individual_upload',
        'adm_tran_student_examination', 'adm_tran_student_examination_ai_respone',
        'adm_tran_student_examination_final', 'adm_tran_student_examination_matching_option',
        'adm_tran_student_examination_matching_option_final', 'adm_tran_student_examination_option',
        'adm_tran_student_examination_option_final', 'adm_tran_student_program_course_application',
        'adm_tran_student_semester_subject_application', 'adm_tran_tab2', 'adm_tran_teacher',
        'adm_tran_teacher_address', 'adm_tran_teacher_bank', 'adm_tran_teacher_lesson_plan_course',
        'adm_tran_teacher_lesson_plan_course_session', 'adm_tran_temp_ai_face_attendances',
        'adm_tran_temp_routine', 'adm_tran_term_sell_program', 'adm_tran_venu_selection_temp',
        'adm_tran_venue', 'adm_trn_academic_structure_user_role', 'adm_trn_announcements_users',
        'adm_trn_api_import_validation_ind_status', 'adm_trn_bulk_import_validation',
        'adm_trn_bulk_import_validation_ind_status', 'adm_trn_client_package', 'adm_trn_client_role',
        'adm_trn_course_page', 'adm_trn_course_section_unprogram', 'adm_trn_course_user',
        'adm_trn_employee_details', 'adm_trn_library_integrate_question', 'adm_trn_notification_attachments',
        'adm_trn_notification_headers', 'adm_trn_notification_ind_entities', 'adm_trn_notification_messages',
        'adm_trn_notification_selective_mails', 'adm_trn_notification_users', 'adm_trn_program_user',
        'adm_trn_student_attendence', 'adm_trn_temp_copy_content', 'adm_trn_temp_student_program_swap',
        'adm_trn_temp_student_registrations', 'adm_trn_term', 'adm_trn_term_program', 'adm_user_generate_id',
        'adm_user_semester', 'aiauth_clients', 'allcities', 'allcountry', 'allstates', 'batch',
        'ch_favorites', 'ch_messages', 'cities', 'color_options', 'countries', 'courses', 'currencies',
        'languages', 'load_testing', 'master_setup_header', 'master_setup_header__backup_25_03_2025',
        'master_setup_header_group', 'migrations', 'model_has_permissions', 'model_has_roles',
        'oauth_access_tokens', 'oauth_auth_codes', 'oauth_clients', 'oauth_personal_access_clients',
        'oauth_refresh_tokens', 'password_resets', 'permissions', 'permissions_old', 'proc_mst_action',
        'proc_mst_respone_value', 'proc_tran_api_response', 'proc_tran_compare',
        'proc_tran_lms_response_process_value', 'role_has_permissions', 'roles', 'settings',
        'shedule_paper_allot_hod', 'states', 'temp_adm_tran_term_up_program_semester', 'users'
    ];

    public static function checkForeignKeysWithDescribe($possibleForeignKeys, $primaryKeyValue, $currentTable)
    {
        $foreignKeyReferences = [];
        
        try {
            // Use cached table list for better performance with 324 tables
            $tableNames = self::getCachedTableNames($currentTable);
            
            // Check each table for our foreign key columns (with performance optimization)
            foreach ($tableNames as $tableName) {
                try {
                    // Performance optimization: Check if table likely has foreign keys first
                    if (!self::tableLikelyHasForeignKeys($tableName, $possibleForeignKeys)) {
                        continue;
                    }
                    
                    // Get columns for this table
                    $columns = DB::select("DESCRIBE `{$tableName}`");
                    $columnNames = array_column($columns, 'Field');
                    
                    // Check if any of our possible foreign keys exist in this table
                    foreach ($possibleForeignKeys as $fkColumn) {
                        if (in_array($fkColumn, $columnNames)) {
                            // Check if there are records using this foreign key
                            $count = DB::table($tableName)->where($fkColumn, $primaryKeyValue)->count();
                            
                            if ($count > 0) {
                                $foreignKeyReferences[] = [
                                    'table' => $tableName,
                                    'column' => $fkColumn,
                                    'count' => $count
                                ];
                            }
                        }
                    }
                } catch (Exception $e) {
                    // Skip tables we can't access
                    continue;
                }
            }
            
        } catch (Exception $e) {
            // If SHOW TABLES fails, fall back to method 2
            return self::checkForeignKeysWithTableList($possibleForeignKeys, $primaryKeyValue, $currentTable);
        }
        
        return $foreignKeyReferences;
    }

    public static function checkForeignKeysWithTableList($possibleForeignKeys, $primaryKeyValue, $currentTable)
    {
        $foreignKeyReferences = [];
        
        // Get instance to access table_list property
        $instance = new self();
        $tablesToCheck = $instance->table_list;
        
        foreach ($tablesToCheck as $tableName) {
            if ($tableName === $currentTable) continue; // Skip current table
            
            foreach ($possibleForeignKeys as $fkColumn) {
                try {
                    // Try to query - if column doesn't exist, it will throw exception
                    $count = DB::table($tableName)->where($fkColumn, $primaryKeyValue)->count();
                    
                    if ($count > 0) {
                        $foreignKeyReferences[] = [
                            'table' => $tableName,
                            'column' => $fkColumn,
                            'count' => $count
                        ];
                    }
                } catch (Exception $e) {
                    // Column doesn't exist in this table, skip
                    continue;
                }
            }
        }
        
        return $foreignKeyReferences;
    }

    public static function getCachedTableNames($excludeTable)
    {
        static $cachedTables = null;

        if ($cachedTables === null) {
            try {
                $tables = DB::select('SHOW TABLES');
                $cachedTables = array_map(function($table) {
                    return array_values((array)$table)[0];
                }, $tables);
            } catch (Exception $e) {
                // Fallback to predefined list if SHOW TABLES fails
                $instance = new self();
                $cachedTables = $instance->table_list;
            }
        }

        // Remove the current table
        return array_filter($cachedTables, function($table) use ($excludeTable) {
            return $table !== $excludeTable;
        });
    }

    public static function tableLikelyHasForeignKeys($tableName, $possibleForeignKeys)
    {
        // Skip certain table types that typically don't have foreign keys
        $skipPatterns = [
            'migrations', 'oauth_', 'password_resets', 'sessions', 'failed_jobs',
            '_backup', '_temp', '_cache'
        ];
        
        foreach ($skipPatterns as $pattern) {
            if (strpos($tableName, $pattern) !== false) {
                return false;
            }
        }
        
        return true;
    }

    public static function checkTransactionData($columnName, $columnValue, $excludeTable = null)
    {
        $transactionTables = [];
        
        try {
            // Get instance to access table_list property
            $instance = new self();
            $tablesToCheck = $instance->table_list;
            
            foreach ($tablesToCheck as $tableName) {
                // Skip the excluded table (the table we're deleting from)
                if ($excludeTable && $tableName === $excludeTable) {
                    continue;
                }
                
                try {
                    // Check if the column exists and has data with the given value
                    $count = DB::table($tableName)->where($columnName, $columnValue)->count();
                    
                    if ($count > 0) {
                        $transactionTables[$tableName] = $count;
                    }
                } catch (Exception $e) {
                    // Column doesn't exist in this table or table doesn't exist, skip
                    continue;
                }
            }
            
            return empty($transactionTables) ? null : $transactionTables;
            
        } catch (Exception $e) {
            // Return null on any error
            return null;
        }
    }
}

