<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseSurveySettings extends Model
{
    protected $table = 'adm_tran_course_survey_settings';
    protected $primaryKey = 'course_survey_settings_id';

    protected $fillable = [
        'course_survey_header_id',
        'start_time',
        'end_time',
        'is_downloaded',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}

