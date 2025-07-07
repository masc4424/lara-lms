<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class UniversityProgramCourseSemesterModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_university_program_course_semester';
	protected $primaryKey = 'university_program_course_semester_id';

	protected $fillable = [
		'university_program_course_semester_id', 'university_program_course_id', 'program_id', 'client_id', 'erp_id','created_by', 'updated_by'
	];

	
}