<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProgramCourseModel extends Model
{

    protected $table = 'adm_mst_program_course';
    protected $primaryKey = 'program_course_id';
    protected $fillable = ['program_id','course_id', 'client_id', 'is_active', 'created_by', 'updated_by']; 
}


