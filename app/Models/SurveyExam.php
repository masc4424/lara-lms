<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class SurveyExam extends Model
{
    protected $table = 'adm_mst_survey_exam';
    protected $primaryKey = 'survey_exam_id';

    protected $fillable = [
        'examination_id',
        'course_survey_id',
        'client_id',
        'description',
        'is_active',
        'created_by',
        'updated_by'

    ];
}

