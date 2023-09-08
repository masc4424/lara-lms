<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseTemplateModel extends Model
{
    //const CREATED_AT = NULL;
    //const UPDATED_AT = NULL;

    public $timestamps = false;
    protected $table = 'adm_tran_course_template';
    protected $primaryKey = 'course_template_id';
    protected $fillable = ['course_template_header_id','name', 'is_leaf_node']; 
}


