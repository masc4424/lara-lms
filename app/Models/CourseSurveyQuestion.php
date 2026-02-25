<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseSurveyQuestion extends Model
{
    protected $table = 'adm_tran_course_survey_question';
    protected $primaryKey = 'course_survey_question_id';

    protected $fillable = [
        'course_survey_id',
        'question',
        'ordering',
        'is_option',  
        'is_comment',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}

