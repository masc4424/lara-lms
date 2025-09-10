<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorAssign extends Model
{
  protected $table = 'adm_tran_mentor_assign';
  protected $primaryKey = 'mentor_assign_id';

  protected $fillable = [
      'teacher__id',
      'student_id',
      'client_id',
      'is_active',
      'start_date',
      'end_date',
      'erp_id',
      'created_by',
      'updated_by',
      'change_mentor_request',
      'change_mentor_reason',
  ];


}