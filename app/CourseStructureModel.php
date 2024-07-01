<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseStructureModel extends Model
{

    protected $table = 'adm_tran_course_structure';
    protected $primaryKey = 'course_structure_id';
    protected $fillable = ['course_template_id','course_id', 'parent_course_structure_id', 'section_id', 'title', 'description', 'is_active', 'created_by', 'updated_by']; 
}


