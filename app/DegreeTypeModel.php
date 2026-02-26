<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class DegreeTypeModel extends Model
{

  protected $table = 'adm_mst_degree_type';
  protected $primaryKey = 'degree_type_id';
  protected $fillable = ['name','description', 'client_id', 'erp_id','is_active', 'created_by', 'updated_by'];
  

  public static function getDegreeTypeIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      if(DegreeTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return DegreeTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('degree_type_id')->degree_type_id;
      }
    }
    return NULL;
  }

  public static function updateDegreeTypeByErpId($update_data,$update_by) 
  {
    DegreeTypeModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'        => $update_data['name'],
      'updated_by'  => $update_data['updated_by']
    ]
    );
  }

  public static function insertDegreeTypeByErpId($insert_data) 
  {
    DegreeTypeModel::insert($insert_data);
  }
}