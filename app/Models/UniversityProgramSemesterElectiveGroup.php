<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class UniversityProgramSemesterElectiveGroup extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_university_program_semester_elective_group';
	protected $primaryKey = 'university_program_semester_elective_group_id';

	protected $fillable = [
        'university_program_id',
        'program_id',
        'group_name',
        'number_of_selectrive_subject',
        'client_id',
        'is_active',
        'created_by',
        'updated_by',
        'erp_id',
    ];

	
}