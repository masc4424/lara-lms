<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaScheduleDetails extends Model
{
  protected $table = 'adm_tran_rapa_schedule_details';
  protected $primaryKey = 'ra_pa_schedule_details_id';
  protected $fillable = [
      'rapa_schedule_id',
      'name',
      'rapa_exam_type_id',
      'rpa_ra_type',
      'status',
      'client_id',
      'erp_id',
      'is_active',
      'created_by',
      'updated_by',
  ];

  public static function getScheduleDtls($id){
    $result = RapaScheduleDetails::join('adm_mst_rapa_exam_type as et', 'adm_tran_rapa_schedule_details.rapa_exam_type_id', '=', 'et.rapa_exam_type_id')->join('adm_tran_rapa_schedule as rs', 'rs.rapa_schedule_id', '=', 'adm_tran_rapa_schedule_details.rapa_schedule_id')
    ->select('adm_tran_rapa_schedule_details.rpa_ra_type', 'et.name as type_name', 'rs.name as schedule_name','adm_tran_rapa_schedule_details.ra_pa_schedule_details_id','adm_tran_rapa_schedule_details.rapa_schedule_id')
    ->find($id);
    return $result;
  }

  

}
