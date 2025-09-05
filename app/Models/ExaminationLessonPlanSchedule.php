<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ExaminationLessonPlanSchedule extends Model
{
  protected $table = 'adm_tran_examination_lesson_plan_schedule';
  protected $primaryKey = 'examination_lesson_plan_schedule_id';

  protected $fillable = [
        'examination_id',
        'course_structure_content_session_id',
        'examination_lesson_plan_id',
        'routine_lesson_plan_session_id',
        'course_survey_header_id',
        'examination_schedule_id',
        'start_time',
        'duration',
        'max_instruction_page_time',
        'max_answer_sheet_upload_time',
        'end_time',
        'result_process_status',
        'created_by',
        'updated_by',
        'is_active',
        'client_id',
        'erp_id',
    ];
}