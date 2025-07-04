<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CameraModel extends Model
{

  protected $table = 'adm_mst_camera';
  protected $primaryKey = 'camera_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by'];
  
  public static function updateCameraByErpId($update_data,$update_by) 
  {
    CameraModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'            => $update_data['name'],
      'updated_by'      => $update_data['updated_by']
    ]
    );
  }

  public static function insertCameraByErpId($insert_data) 
  {
    CameraModel::insert($insert_data);
  }

  public static function getCameraIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      return CameraModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('camera_id')->camera_id;
    }
    return NULL;
  }
}