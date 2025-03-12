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
}
