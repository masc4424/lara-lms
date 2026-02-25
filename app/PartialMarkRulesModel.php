<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;
class PartialMarkRulesModel extends Model
{
  protected $table = 'adm_mst_partial_mark_rules';
  protected $primaryKey = 'partial_mark_rules_id';

  protected $fillable = [
    'name',
    'client_id',
    'is_active',
    'created_by',
    'updated_by'
  ];

  public static function getpartialmarksrulesList(){
    $result = PartialMarkRulesModel::where('client_id',Auth::User()->client_id)->get();;
    return $result;
  }

  public static function updatePartialMarkRulesByErpId($update_data,$update_by) 
  {
    PartialMarkRulesModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'        => $update_data['name'],
      'updated_by'  => $update_data['updated_by']
    ]
    );
  }

  public static function insertPartialMarkRulesByErpId($insert_data) 
  {
    PartialMarkRulesModel::insert($insert_data);
  }
}
