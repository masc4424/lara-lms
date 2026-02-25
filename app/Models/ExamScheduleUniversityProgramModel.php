<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleUniversityProgramModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_university_program';

  protected $primaryKey = 'examination_schedule_university_program_id';

	protected $fillable = ['examination_schedule_id','university_program_id','client_id','is_active','created_by','created_at', 'updated_at', 'updated_by'];
  
}