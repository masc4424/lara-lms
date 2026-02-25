<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use DB;
use Auth;

class ScheduleResultTemplate extends Model
{
  protected $table = 'adm_schedule_result_template';

  protected $primaryKey = 'schedule_result_template_id';
  protected $fillable = [
        'examination_schedule_id',
        'university_program_id',
        'program_id',
        'result_template_id',
        'client_id',
        'erp_id',
        'is_active',
        'created_by',
        'updated_by'
    ];




}