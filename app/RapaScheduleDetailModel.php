<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaScheduleDetailModel extends Model
{

  protected $table = 'adm_tran_rapa_schedule_details';

  protected $primaryKey = 'ra_pa_schedule_details_id';

  protected $fillable = [
    'rapa_schedule_id',
    'rapa_exam_type_id',
    'rpa_ra_type',
    'client_id',
    'is_active',
    'created_by',
    'updated_by',
  ];
}
