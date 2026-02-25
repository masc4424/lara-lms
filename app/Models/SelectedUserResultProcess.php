<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class SelectedUserResultProcess extends Model
{
  protected $table = 'adm_tran_selected_user_result_process';
  protected $primaryKey = 'selected_user_result_process_id';

  protected $fillable = [
    'student_id',
    'term_id',
    'mst_course_id',
    'rand_number',
    'result_process_type',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];
}
