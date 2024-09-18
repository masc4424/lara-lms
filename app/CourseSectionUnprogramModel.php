<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseSectionUnprogramModel extends Model
{

    protected $table = 'adm_trn_course_section_unprogram';
    protected $primaryKey = 'course_section_unprogram_id';
    protected $fillable = ['client_id','course_id', 'section_id', 'term_id', 'university_program_id', 'is_active', 'created_by', 'updated_by']; 
}


