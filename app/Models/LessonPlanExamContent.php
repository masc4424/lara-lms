<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlanExamContent extends Model
{
  protected $table = 'adm_tran_lesson_plan_exam_content';
  protected $primaryKey = 'lesson_plan_exam_content_id';

  protected $fillable = [
    'lesson_plan_id',
    'examination_id',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
