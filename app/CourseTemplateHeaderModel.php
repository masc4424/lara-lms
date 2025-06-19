<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseTemplateHeaderModel extends Model
{
    const CREATED_AT = NULL;
    const UPDATED_AT = NULL;

    protected $table = 'adm_tran_course_template_header';
    protected $primaryKey = 'course_template_header_id';
    protected $fillable = ['name', 'is_active'];

    public static function getCourseTemplateByErpId($erp_id = null,$client_id)
    {
      if(!empty($client_id)) {
        return CourseTemplateHeaderModel::where('client_id',$client_id)->first('course_template_header_id')->course_template_header_id;
      }
      return NULL;
    }
}


