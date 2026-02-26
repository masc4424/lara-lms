<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ExamScheduleAwardModel extends Model
{
  protected $table = 'adm_tran_examination_schedule_award';

  protected $primaryKey = 'examination_schedule_award_id';

	protected $fillable = ['examination_schedule_id','award_id','client_id','is_active','created_by','created_at', 'updated_at', 'updated_by'];
  
}