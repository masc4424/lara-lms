<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseSurveyQuestionCos extends Model
{
    protected $table = 'adm_tran_course_survey_question_cos';
    protected $primaryKey = 'course_survey_question_cos_id';

    protected $fillable = [
        'course_survey_question_id',
        'co_id',
        'ordering',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}

