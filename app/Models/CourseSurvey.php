<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class CourseSurvey extends Model
{
    protected $table = 'adm_tran_course_survey';
    protected $primaryKey = 'course_survey_id';

    protected $fillable = [
        'course_id',
        'description',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'

    ];
}

