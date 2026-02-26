<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class CourseCategoryModel extends Model
{
  protected $table = 'adm_mst_course_categories';
  protected $primaryKey = 'course_category_id';
  protected $fillable = [ 'client_id', 'name', 'is_active' ];

  public static function updateCourseCategoriesByErpId($update_data,$update_by) 
  {
    CourseCategoryModel::where([
      'client_id' => $update_by['client_id'],
      'erp_id' => $update_by['erp_id']
    ])->update(
    [
      'name'        => $update_data['name'],
      'updated_by'  => $update_data['updated_by']
    ]
    );
  }

  public static function insertCourseCategoriesByErpId($insert_data) 
  {
    CourseCategoryModel::insert($insert_data);
  }

}