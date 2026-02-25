<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlanUnits extends Model
{
  protected $table = 'adm_tran_lesson_plan_units';
  protected $primaryKey = 'lesson_plan_units_id';

  protected $fillable = [
    'lesson_plan_id',
    'order_of_units',
    'unit_title',
    'learning_outcome',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
