<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SemesterCourseModel extends Model
{

    protected $table = 'adm_mst_semester_course';
    protected $primaryKey = 'semester_course_id';
    protected $fillable = ['semester_id','course_id', 'client_id', 'is_active', 'created_by', 'updated_by']; 
}


