<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseTypeModel extends Model
{

  protected $table = 'adm_mst_course_type';
  protected $primaryKey = 'course_type_id';
  protected $fillable = ['name','slag','description', 'client_id', 'is_active', 'is_elective', 'created_by', 'updated_by']; 

  public static function getCourseTypeByErpId($erp_id,$client_id)
  {
    if(!empty($erp_id)) 
    {
      if(CourseTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->exists()) {
        return CourseTypeModel::where('client_id',$client_id)->where('erp_id',$erp_id)->first('course_type_id')->course_type_id;
      }
    }
    return NULL;
  }

  public static function updateCourseTypeByErpId($update_data,$update_by) 
  {
    CourseTypeModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'        => $update_data['name'],
      'is_elective' => $update_data['is_elective'],
      'updated_by'  => $update_data['updated_by']
    ]
    );
  }

  public static function insertCourseTypeByErpId($insert_data) 
  {
    CourseTypeModel::insert($insert_data);
  }
}