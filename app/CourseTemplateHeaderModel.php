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

    



}


