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


  public static function perSheduleDetailsInfo($ra_pa_schedule_details_id)
  {

    $data = DB::table('adm_tran_rapa_schedule as s')
    ->join('adm_tran_rapa_schedule_details as sd', 'sd.rapa_schedule_id', '=', 's.rapa_schedule_id')
    ->join('adm_mst_rapa_exam_type as ret', 'ret.rapa_exam_type_id', '=', 'sd.rapa_exam_type_id')
    ->leftJoin('adm_tran_rapa_schedule_details_student as sds', 'sds.ra_pa_schedule_details_id', '=', 'sd.ra_pa_schedule_details_id')
    
    ->select([
        's.rapa_schedule_id',
        's.name as s_name',
        'sd.ra_pa_schedule_details_id',
        'sd.rpa_ra_type',
        'sd.rapa_exam_type_id',
        'sd.name as sd_name',
        'ret.name',
        DB::raw('count(sds.rapa_schedule_details_student_id) as num_student')
    ])
    ->where('sd.ra_pa_schedule_details_id', $ra_pa_schedule_details_id)
    ->groupBy('sd.ra_pa_schedule_details_id')
    ->first();
    return $data;

  }
}
