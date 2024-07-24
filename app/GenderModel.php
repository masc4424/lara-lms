<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class GenderModel extends Model
{

  protected $table = 'adm_mst_gender';
  protected $primaryKey = 'gender_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 

  public static function getClientGender()
  {
    $list = GenderModel::where('client_id',Auth::User()->client_id)->get();
    return $list;
  } 
}