<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseSurveyAnswer extends Model
{
    protected $table = 'adm_tran_course_survey_answer';
    protected $primaryKey = 'course_survey_answer_id';

    protected $fillable = [
        'course_survey_id',
        'answer',
        'weightage',
        'ordering',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}

