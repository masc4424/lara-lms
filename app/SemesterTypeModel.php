<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SemesterTypeModel extends Model
{

  protected $table = 'adm_mst_semester_type';
  protected $primaryKey = 'semester_type_id';
  protected $fillable = ['semester_nature_id','name','description', 'client_id', 'is_active', 'created_by', 'updated_by']; 


  public static function getAwardList($client_id){
    $result = SemesterTypeModel::where(['client_id' => $client_id, 'is_active' => 'y'])->get();
    return $result;
  }
   
}