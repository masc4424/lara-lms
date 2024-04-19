<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class AwardModel extends Model
{

  protected $table = 'adm_mst_award';
  protected $primaryKey = 'award_id';


  public static function getAwardList($client_id){
    $result = AwardModel::where(['client_id' => $client_id, 'is_active' => 'y'])->get();
    return $result;
  }
   
}