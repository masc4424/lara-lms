<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherLessonPlanCourseSession extends Model
{
  protected $table = 'adm_tran_teacher_lesson_plan_course_session';
  protected $primaryKey = 'teacher_lesson_plan_course_session_id';

  protected $fillable = [
    'teacher_lesson_plan_course_id',
    'lesson_plan_id',
    'client_id',
    'erp_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
	