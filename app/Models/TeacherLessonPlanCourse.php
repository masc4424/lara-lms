<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TeacherLessonPlanCourse extends Model
{
  protected $table = 'adm_tran_teacher_lesson_plan_course';
  protected $primaryKey = 'teacher_lesson_plan_course_id';

  protected $fillable = [
    'user_id',
    'mst_courses_id',
    'client_id',
    'erp_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
