<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MarksheetStudent extends Model
{

  protected $table = 'adm_tran_marksheet_ind_student';
  protected $primaryKey = 'marksheet_ind_student_id';

  protected $fillable = [
    'marksheet_header_id',
    'program_student_id',
    'course_student_id',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}