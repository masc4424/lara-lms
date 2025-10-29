<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseCriteriaModel extends Model
{

    protected $table = 'adm_tran_course_criteria';
    protected $primaryKey = 'course_criteria_id';
    protected $fillable = ['university_program_id', 'program_id', 'number_of_core_course', 'number_of_elective_course', 'client_id', 'erp_id', 'created_by', 'created_at', 'updated_by', 'updated_at']; 
}


