<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseTypeModel extends Model
{

  protected $table = 'adm_mst_course_type';
  protected $primaryKey = 'course_type_id';
  protected $fillable = ['name','description', 'client_id', 'is_active', 'is_elective', 'created_by', 'updated_by']; 
}