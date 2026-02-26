<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CourseContentModel extends Model
{

    protected $table = 'adm_tran_course_content';
    protected $primaryKey = 'course_content_id';
    protected $fillable = [
        'media_type_id',
        'media_title',
        'media_content',
        'media_path',
        'scorm_version',
        'organization_id',
        'launch_url',
        'is_active',
        'created_by',
        'updated_by',
    ];
}


