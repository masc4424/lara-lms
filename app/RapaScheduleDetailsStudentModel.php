<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaScheduleDetailsStudentModel extends Model
{
  protected $table = 'adm_tran_rapa_schedule_details_student';

  protected $primaryKey = 'rapa_schedule_details_student_id';

  protected $fillable = [
      'ra_pa_schedule_details_id',
      'student_id',
      'client_id',
      'is_active',
      'created_by',
      'updated_by',
  ];


  public static function getTotalStudent($rapa_scdtls_id){
    $client_id = Auth::user()->client_id;
    return $result = RapaScheduleDetailsStudentModel::where(['ra_pa_schedule_details_id' => $rapa_scdtls_id, 'client_id' => $client_id])->count();
  }


}
