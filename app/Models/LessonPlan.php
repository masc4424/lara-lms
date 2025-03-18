<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LessonPlan extends Model
{
  protected $table = 'adm_tran_lesson_plan';
  protected $primaryKey = 'lesson_plan_id';

  protected $fillable = [
    'module_title',
    'learning_outcome',
    'resource',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
