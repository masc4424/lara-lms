<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class RfidModel extends Model
{

  protected $table = 'adm_mst_rfid';
  protected $primaryKey = 'rfid_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by'];

  public static function updateRFIDByErpId($update_data,$update_by) 
  {
    RfidModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'            => $update_data['name'],
      'updated_by'      => $update_data['updated_by']
    ]
    );
  }

  public static function insertRFIDByErpId($insert_data) 
  {
    RfidModel::insert($insert_data);
  }

  public static function getRfidIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      return RfidModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('rfid_id')->rfid_id;
    }
    return NULL;
  }
}