<?php

namespace App\Models\Api;

use Illuminate\Database\Eloquent\Model;

class LessonPlanReason extends Model
{
  protected $table = 'adm_mst_lesson_plan_reason';
  protected $primaryKey = 'lesson_plan_reason_id';

  protected $fillable = [
    'routine_lesson_plan_session_id',
    'reason',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}