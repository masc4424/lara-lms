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

  public static function updateTermTypeByErpId($update_data,$update_by) 
  {
    SemesterTypeModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'                => $update_data['name'],
      'semester_nature_id'  => $update_data['semester_nature_id'],
      'updated_by'          => $update_data['updated_by']
    ]
    );
  }

  public static function insertTermTypeByErpId($insert_data) 
  {
    SemesterTypeModel::insert($insert_data);
  }
   
}