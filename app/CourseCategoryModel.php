<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;

class CourseCategoryModel extends Model
{
  protected $table = 'adm_mst_course_categories';
  protected $primaryKey = 'course_category_id';
  protected $fillable = [ 'client_id', 'name', 'is_active' ];

  

}