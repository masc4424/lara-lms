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


	public static function getCourseWithSameTemplateUnvProgramTerm($university_program_id,$term_id,$cur_course_id=null)
	{

		$result = UniversityProgramCourseModel::join('courses as c','c.mst_courses_id','adm_mst_university_program_course.mst_courses_id');



		if($cur_course_id)
		{
			$template_header_id = Course::find($cur_course_id)->course_template_header_id; 
			$result = $result->where('c.course_template_header_id', $template_header_id);
			$result = $result->where('c.id','!=',$cur_course_id);
		}
		if($university_program_id)
		{
			$result = $result->where('adm_mst_university_program_course.university_program_id',$university_program_id);
		}
		
		
		
		$result = $result->where('c.term_id',$term_id)
		->select('c.*')
		->get();

		return $result;

	}


	

	

	
}