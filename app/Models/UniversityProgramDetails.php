<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class UniversityProgramDetails extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_university_program_details';
	protected $primaryKey = 'university_program_details_id';
	protected $fillable = [
        'term_sell_program_id',
        'description',
        'image',
        'display_name',
        'languages',
        'teacher_number',
        'lession_plan',
        'total_video',
        'number_content',
        'content',
        'main_exam',
        'number_quizze',
        'number_assement',
        'number_livd_class',
        'syllabus_details',
        'syllabus_documnet',
        'actual_amount',
        'discount_percentage',
        'discount_amount',
        'is_active',
        'created_by',
        'updated_by',
        'erp_id'
    ];
}