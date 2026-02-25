<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentAttendanceModel extends Model
{
  protected $table = 'adm_trn_student_attendence';
  protected $primaryKey = 'student_attendence_id';

  protected $fillable = [
    'student_id',
    'routine_id',
    'attendence_type',
    'teacher_id',
    'client_id',
    'erp_id',
    'is_active',
    'created_by',
    'updated_by',
  ];
}