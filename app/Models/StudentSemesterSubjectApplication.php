<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentSemesterSubjectApplication extends Model
{
  protected $table = 'adm_tran_student_semester_subject_application';
  protected $primaryKey = 'student_semester_subject_application_id';
  protected $fillable = [
    'program_student_id',
    'course_id',
    'section_id',
    'user_id',
    'term_id',
    'client_id',
    'university_program_id',
    'erp_id',
    'is_active',
    'status',
    'created_by',
    'updated_by',
  ];
}
