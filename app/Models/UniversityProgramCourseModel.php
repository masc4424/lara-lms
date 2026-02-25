<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;
use App\Course;

use DB;

class UniversityProgramCourseModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_university_program_course';
	protected $primaryKey = 'university_program_course_id';
	protected $fillable = [
        'university_program_id',
        'mst_courses_id',
        'alternative_course_id',
        'client_id',
        'erp_id',
        'is_mandatory',
        'is_active',
        'created_by',
        'updated_by',
  ];

	public static function getCourseWithSameTemplateUnvProgramTerm($university_program_id,$term_id,$cur_course_id=null,$select_teacher_id=null)
	{

		$result = UniversityProgramCourseModel::join('courses as c','c.mst_courses_id','adm_mst_university_program_course.mst_courses_id');
		if($select_teacher_id)
		{
			$result = $result->join('adm_trn_course_user as cu',function($join) use ($select_teacher_id){
				$join->on('c.id','cu.course_id')
				->where('cu.user_id',$select_teacher_id);
			});
		}
		



		if($cur_course_id)
		{
			$template_header_id = Course::find($cur_course_id)->course_template_header_id; 
			$result = $result->where('c.course_template_header_id', $template_header_id);
			//$result = $result->where('c.id','!=',$cur_course_id);
		}
		if($university_program_id)
		{
			$result = $result->where('adm_mst_university_program_course.university_program_id',$university_program_id);
		}
		
		
		
		$result = $result->where('c.term_id',$term_id)
		->select('c.*')
		->groupBy('c.id')
		->get();

		return $result;

	}


	

	

	
}