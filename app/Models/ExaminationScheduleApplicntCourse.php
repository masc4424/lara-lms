<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ExaminationScheduleApplicntCourse extends Model
{
    protected $table = 'adm_tran_examination_schedule_applicnt_course';
    protected $primaryKey = 'examination_schedule_applicnt_course_id';

    protected $fillable = [
        'examination_schedule_application_id',
        'mst_courses_id',
        'university_program_id',
        'program_id',
        'client_id',
        'erp_id',
        'is_active',
        'reviewer_lebel_id',
        'reviewer_id',
        'ready_for_exam_enrolement',
        'created_by',
        'updated_by',
    ];
}

