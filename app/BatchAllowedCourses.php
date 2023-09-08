<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class BatchAllowedCourses extends Model
{
    protected $table = 'adm_tran_batch_allowed_courses';
    protected $primaryKey = 'adm_tran_batch_allowed_courses_id'; 
    protected $fillable = ['batch_id', 'course_id', 'client_id','created_by','updated_by'];  
}
