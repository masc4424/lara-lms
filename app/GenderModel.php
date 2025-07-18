<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class GenderModel extends Model
{

  protected $table = 'adm_mst_gender';
  protected $primaryKey = 'gender_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by', 'erp_id']; 

  public static function getClientGender()
  {
    $list = GenderModel::where('client_id',Auth::User()->client_id)->get();
    return $list;
  }

  public static function insertGenderByErpId($insert_data) 
  {
    GenderModel::insert($insert_data);
  }
  
  public static function updateGenderByErpId($update_data,$update_by) 
  {
    GenderModel::where([
        'client_id' => $update_by['client_id'],
        'erp_id' => $update_by['erp_id']
      ])->update(
      [
        'name'        => $update_data['name'],
        'updated_by'  => $update_data['updated_by']
      ]
    );
  }
}