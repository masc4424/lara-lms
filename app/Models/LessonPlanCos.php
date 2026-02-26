<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlanCos extends Model
{
  protected $table = 'adm_tran_lesson_plan_cos';
  protected $primaryKey = 'lesson_plan_cos_id';

  protected $fillable = [
    'lesson_plan_id',
    'lesson_plan_units_id',
    'co_id',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
