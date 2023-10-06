<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use DB;
use Auth;

use App\Course;
use App\SectionModel;


class AjaxController extends Controller
{
	public function getCourseByTerm(Request $request)
	{
		$term_id = $request['id'];
		$course = Course::join('adm_trn_course_user as cs','cs.course_id','courses.id')
											->where('cs.term_id', $term_id)
											->where('courses.client_id', Auth::User()->client_id)
											//->where('courses.is_active', 'y')
											->where('cs.user_id', Auth::User()->id)
											->pluck('courses.title','courses.id')->all();
		return response()->json($course);
	}

	public function getSectionByCourse(Request $request)
	{
		$course_id = $request['id'];
		$course = SectionModel::join('adm_trn_course_user as cs','cs.section_id','adm_mst_section.section_id')
											->where('cs.course_id', $course_id)
											->where('cs.client_id', Auth::User()->client_id)
											->where('adm_mst_section.client_id', Auth::User()->client_id)
											->where('adm_mst_section.is_active', 'y')
											->where('cs.user_id', Auth::User()->id)
											->pluck('adm_mst_section.name','adm_mst_section.section_id')->all();
		return response()->json($course);
	}
} 

 