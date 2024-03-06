<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseStructureContentSessionModel extends Model
{

    protected $table = 'adm_tran_course_structure_content_session';
    protected $primaryKey = 'course_structure_content_session_id';
    protected $fillable = ['course_structure_id', 'course_content_id', 'term_id', 'is_active', 'created_by', 'updated_by']; 
}


