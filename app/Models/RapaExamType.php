<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class RapaExamType extends Model
{
  protected $table = 'adm_mst_rapa_exam_type';
  protected $primaryKey = 'rapa_exam_type_id';

  public static function getRapaExamType()
  {
    $result = DB::table('adm_mst_rapa_exam_type')->where('client_id',Auth::user()->client_id)->get();
    return $result;
  }

  

}
