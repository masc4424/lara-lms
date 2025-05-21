<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class AwardModel extends Model
{

  protected $table = 'adm_mst_award';
  protected $primaryKey = 'award_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 


  public static function getAwardList($client_id){
    $result = AwardModel::where(['client_id' => $client_id, 'is_active' => 'y'])->get();
    return $result;
  }

  public static function getAwardIdByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      return AwardModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('award_id')->award_id;
    }
    return NULL;
  }
   
}