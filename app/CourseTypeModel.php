<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseTypeModel extends Model
{

  protected $table = 'adm_mst_course_type';
  protected $primaryKey = 'course_type_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'is_elective', 'created_by', 'updated_by']; 

  public static function getCourseTypeByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) {
      return CourseTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('course_type_id')->course_type_id;
    }
    return NULL;
  }
}