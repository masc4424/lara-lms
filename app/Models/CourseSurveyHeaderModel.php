<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseSurveyHeaderModel extends Model
{
    protected $table = 'adm_tran_course_survey_header';
    protected $primaryKey = 'course_survey_header_id';

    protected $fillable = [
        'course_id',
        'course_survey_id',
        'is_contain_specific',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];

   
}

