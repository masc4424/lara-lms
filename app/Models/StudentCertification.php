<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class IndStudentCertification extends Model
{
  protected $table = 'adm_mst_ind_student_certification';
  protected $primaryKey = 'ind_student_certification_id';

  protected $fillable = [
    'program_student_id',
    'course_user_id',
    'is_publish',
    'publish_date',
    'client_id',
    'is_active',
    'created_by',
    'updated_by',
  ];
}
