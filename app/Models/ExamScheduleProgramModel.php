<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleProgramModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_program_or_semester';

  protected $primaryKey = 'examination_schedule_program_or_semester_id';

	protected $fillable = ['examination_schedule_id','program_id','client_id','is_active','created_by','created_at', 'updated_at', 'updated_by'];
  
}