<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;


use DB;

class SyncTeacherProfileData extends Model
{


	protected $table = 'adm_sync_teacher_profile_data';
  protected $primaryKey = 'teacher_profile_data_id';

  protected $fillable = [
        'user_id',
        'employer_name',
        'designation',
        'professional_experience_from',
        'professional_experience_to',
        'location',
        'professional_experience_type',
        'university_name',
        'degree',
        'specialisation',
        'academic_qualification_year',
        'class',
        'academic_qualification_location',
        'course',
        'course_code',
        'programs',
        'semester',
        'session',
        'php_details_university_name',
        'php_details_specialisation',
        'title_of_thesis',
        'php_details_duration',
        'postdoc_university_name',
        'postdoc_position',
        'postdoc_research_focus_advisor',
        'postdoc_duration',
        'publications_type',
        'publications_title',
        'publications_author',
        'publications_name',
        'publications_from',
        'publications_to',
        'awards_and_recognitions_award_type',
        'awards_and_recognitions_year',
        'awards_and_recognitions_award_name',
        'administrative_responsibility_designation',
        'administrative_responsibility_department',
        'administrative_responsibility_from',
        'administrative_responsibility_to',
        'administrative_responsibility_postion',
        'skills_and_certification_name',
        'skills_and_certification_from',
        'skills_and_certification_to',
        'skills_and_certification_platform',
        'skills_and_certification_sponsored_by',
        'client_id',
        'created_by',
    ];

}
	