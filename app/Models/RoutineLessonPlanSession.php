<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RoutineLessonPlanSession extends Model
{
  protected $table = 'adm_mst_routine_lesson_plan_session';
  protected $primaryKey = 'routine_lesson_plan_session_id';

  protected $fillable = [
    'teacher_lesson_plan_course_session_id',
    'routine_id',
    'client_id',
    'erp_id',
    'is_active',
    'is_leaderboard_publish',
    'partial_status',
    'created_by',
    'updated_by'
  ];
}
