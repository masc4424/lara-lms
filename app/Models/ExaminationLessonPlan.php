<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class ExaminationLessonPlan extends Model
{
    protected $table = 'adm_mst_examination_lesson_plan';
    protected $primaryKey = 'examination_lesson_plan_id';

    protected $fillable = [
        'lesson_plan_id',
        'examination_id',
        'pop_quiz_order_number',
        'exam_type',
        'validity_type',
        'validity',
        'status',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by'
    ];
}

