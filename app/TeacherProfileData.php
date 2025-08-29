<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

use Auth;
use DB;
use App\CommonModel;

class TeacherProfileData extends Model
{
  protected $table = 'adm_sync_teacher_profile_data';
  protected $primaryKey = 'teacher_profile_data_id';
  protected $fillable = [ 'employer_name', 'designation','professional_experience_from', 'professional_experience_to', 'location', 'professional_experience_type', 'university_name', 'degree', 'specialisation', 'academic_qualification_year', 'class', 'academic_qualification_location', 'course', 'course_code', 'programs', 'semester', 'session', 'php_details_university_name', 'php_details_specialisation', 'title_of_thesis', 'php_details_duration','client_id' ];
}
