<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CoursePageModel extends Model
{
    protected $table = 'adm_trn_course_page';
    protected $primaryKey = 'course_page_id';
    protected $fillable = ['course_page_id','client_id', 'course_id', 'term_id', 'title', 'content', 'publish_on', 'is_active', 'created_by', 'updated_by']; 
}

