<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class UniversityProgramSemesterElectiveGroupCourse extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_university_program_semester_elective_group_course';
	protected $primaryKey = 'university_program_semester_elective_group_course_id';

	protected $fillable = [
        'university_program_semester_elective_group_id',
        'university_program_course_semester_id',
        'client_id',
        'is_active',
        'created_by',
        'updated_by',
        'erp_id'
    ];


}