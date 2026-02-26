<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaScheduleDetailsExamTime extends Model
{
  protected $table = 'adm_tran_rapa_schedule_details_exam_time';
  protected $primaryKey = 'rapa_schedule_details_exam_time_id';
  protected $fillable = [
      'examination_id',
      'client_id',
      'erp_id',
      'is_active',
      'created_by',
      'updated_by',
  ];


  

}
