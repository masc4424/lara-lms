<?php

namespace App;

use DB;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class AssignExamStudentModel extends Model
{
	
	
    protected $table = 'adm_tran_assign_exam_student';
    protected $primaryKey = 'assign_exam_student_id';

     protected $fillable = [
        'examination_schedule_details_id',
        'attendence_status',
        'attendence_status_in_centre',
        'gurd_exam_center_id',
        'venue_id',
        'examination_id',
        'student_id',
        'foil_registration_question_papper_id',
        'start_time',
        'end_at',
        'duration',
        'all_question_one_file_upload',
        'annoted_file',
        'all_question_one_comment',
        'is_result_publish',
        'question_paper_checker_id',
        'client_id',
        'erp_id',
        'created_by',
        'updated_by',
        'is_paused',
        'is_sent_mail',
        'time_elapsed',
        'total_time_elapsed',
        'rapa_schedule_details_exam_time_id',
        'routine_lesson_plan_session_id',
        'course_structure_content_session_id',
        'examination_lesson_plan_schedule_id',
        'course_survey_header_id',
        'instruct_page_remaining_seconds',
        'answer_sheet_page_remaining_seconds',
        'is_answer_sheet_upload',
        'is_process_image_to_pdf',
        'is_live_streaming_required',
        'is_photo_verification_required',
        'locking_date',
        'is_apply_for_reupload_answersheet',
        'is_upload_one_pdf',
        'is_excalate',
    ];






}
