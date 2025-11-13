<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MentorDiractory extends Model
{
  protected $table = 'adm_tran_mentor_diractory';
  protected $primaryKey = 'mentor_diractory_id';

  protected $fillable = [
      'routine_id',
      'student_id',
      'teacher_id',
      'client_id',
      'is_active',
      'start_date',
      'end_date',
      'erp_id',
      'created_by',
      'updated_by',
      'agenda_desc',
      'notes',
  ];


}