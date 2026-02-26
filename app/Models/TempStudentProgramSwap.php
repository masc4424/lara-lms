<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class TempStudentProgramSwap extends Model
{


	protected $table = 'adm_trn_temp_student_program_swap';
	protected $primaryKey = 'temp_student_program_swap_id';
	protected $fillable = [
        'term_id',
        'university_program_id',
        'program_student_id',
        'program_id',
        'section_id',
        'client_id',
        'is_active',
        'created_by',
        'updated_by'
  ];
}
	