<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseUser extends Model
{

    protected $table = 'adm_trn_course_user';
    protected $primaryKey = 'course_user_id';
    protected $fillable = ['client_id','course_id', 'section_id', 'term_id', 'user_id', 'is_active', 'created_by', 'updated_by']; 
}


