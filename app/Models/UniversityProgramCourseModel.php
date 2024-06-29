<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

use DB;

class UniversityProgramCourseModel extends Model
{

	//use HasTranslations;

	protected $table = 'adm_mst_university_program_course';
	protected $primaryKey = 'university_program_course_id';


	public static function getCourseWithSameTemplateUnvProgramTerm($university_program_id,$term_id,$cur_course_id=null)
	{
		$result = UniversityProgramCourseModel::join('courses123 as c','c.mst_courses_id','adm_mst_university_program_course.mst_courses_id');
		if($cur_course_id)
		{
			$result = $result->join('courses as c_tem', function($join) use ($cur_course_id) {
			$join->on('c.id', 'c_tem.id')
			->on('c.course_template_header_id', 'c_tem.course_template_header_id')
			->where('c_tem.id', $cur_course_id);
			});
		}
		
		//$result = $result->where('adm_mst_university_program_course.university_program_id',$university_program_id)
		$result = $result->where('c.term_id',$term_id)
		->select('c.*')
		->get();

		return $result;

	}


	

	

	
}