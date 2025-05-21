<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SemesterTypeModel extends Model
{

  protected $table = 'adm_mst_semester_type';
  protected $primaryKey = 'semester_type_id';
  protected $fillable = ['semester_nature_id','name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 


  public static function getAwardList($client_id){
    $result = SemesterTypeModel::where(['client_id' => $client_id, 'is_active' => 'y'])->get();
    return $result;
  }

  public static function getSemesterTypeByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      if(SemesterTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return SemesterTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('semester_type_id')->semester_type_id;
      }
    }
    return NULL;
  }
   
}