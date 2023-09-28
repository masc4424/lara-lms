<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use DB;
use Auth;

use App\Course;


class AjaxController extends Controller
{
	public function getCourseByProgramTerm(Request $request)
	{
		$program_id = $request['program_id'];
		$term_id = $request['term_id'];
		if($program_id || $term_id)
		{
			$course = Course::join('adm_tran_course_student as cs','cs.course_id','courses.id')
											->join('users as u','cs.user_id','u.id');
			if($program_id && $term_id) {
				$course = $course->where('courses.program_id', $program_id);
				$course = $course->where('courses.term_id', $term_id);
			}
			else if($program_id && !$term_id) {
				$course = $course->where('courses.program_id', $program_id);
			}
			else {
				$course = $course->where('courses.term_id', $term_id);
			}
			$course = $course->where('courses.client_id', Auth::User()->client_id)
											->where('courses.is_active', 'y')
											->where('cs.user_id', Auth::User()->id)
											->pluck('courses.title','courses.id')->all();
		}
		return response()->json($course);
	}

		public function getExamByCourse(Request $request)
    {
			$id = $request['id'];
			$exams = DB::table('adm_tran_examination as e')
									->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
									->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
									->join('users as u','aes.student_id','u.id')
									->where('ed.course_id', $id)
									->where('e.client_id', Auth::User()->client_id)
									->where('e.is_active', 'y')
									->where('aes.student_id', Auth::User()->id)
									->pluck('e.name','e.examination_id')->all();
			return response()->json($exams);
    }

} 

 