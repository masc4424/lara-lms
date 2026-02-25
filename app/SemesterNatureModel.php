<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SemesterNatureModel extends Model
{
  protected $table = 'adm_mst_semester_nature';
  protected $primaryKey = 'semester_nature_id';
  protected $fillable = ['name','description', 'client_id', 'duration_unit_in_months', 'is_active', 'created_by', 'updated_by'];
  
  public static function getSemesterNatureByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      if(SemesterNatureModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return SemesterNatureModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('semester_nature_id')->semester_nature_id;
      }
    }
    return NULL;
  }

  public static function updateTermNatureByErpId($update_data,$update_by) 
  {
    SemesterNatureModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'        => $update_data['name'],
      'updated_by'  => $update_data['updated_by']
    ]
    );
  }

  public static function insertTermNatureByErpId($insert_data) 
  {
    SemesterNatureModel::insert($insert_data);
  }
}