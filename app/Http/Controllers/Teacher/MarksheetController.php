<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\UniversityProgramModel;
use App\CommonModel;
use Auth;
use App\ProgramModel;
use App\Terms;
use App\User;
use App\ProgramStudentModel;
use App\Models\MarksheetCourseStudent;
use DataTables;
use DB;
use App\Helpers\ImageHelper;
use App\Models\MarksheetHeader;
use App\Models\MarksheetStudent;
use App\Models\ActiveCourseStudentGrade;

class MarksheetController extends Controller
{
	
	public function index(Request $request)
	// {
  //   $university_program_id = $request->input('university_program_id');
  //   $program_id = $request->input('program_id');
  //   $students = DB::table('adm_tran_program_student as ats')
	// 							->select([
	// 											'ats.university_program_id',
	// 											'ats.program_id',
	// 											'ats.user_id',
	// 											'ats.client_id',
	// 											'u.full_name',
	// 											'u.identification_number',
	// 											'u.user_img',
	// 											DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"),
	// 											DB::raw("CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name"),
	// 											'ap.name AS program_name',
	// 											'ams.program_student_id'
	// 							])
	// 							->leftJoin('adm_tran_marksheet_ind_student as ams', 'ats.program_student_id', '=', 'ams.program_student_id')
	// 							->leftJoin('users as u', 'ats.user_id', '=', 'u.id')
	// 							->leftJoin('adm_mst_program as ap', 'ats.program_id', '=', 'ap.program_id')
	// 							->where('ats.university_program_id', $university_program_id)
	// 							->where('ats.program_id', $program_id)
	// 							->get();

	// 	if ($request->ajax()) 
	// 	{
	// 		return DataTables::of($students)
	// 			->addIndexColumn()
	// 			->addColumn('full_name', function($row) {
	// 					$shortname = strtoupper(substr($row->student_short_name, 0, 2));
	// 					$image_path = default_user_profile_image($shortname, "rounded-circle");

	// 					if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
	// 									$image_path = '<img src="'.AWS_PATH_SHOW.'/profile_img/'.$row->user_img.'" alt="Avatar" class="rounded-circle">';
	// 					} else {
	// 									$image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
	// 					}

	// 					return '<div class="d-flex align-items-center gap-2">
	// 									<div class="avatar-wrapper">
	// 													<div class="avatar me-2">'.$image_path.'</div>
	// 									</div>
	// 									<div class="d-flex flex-column">
	// 													<div class="fw-semibold text-decoration-none">'.$row->student_name.'</div>
	// 													<small class="text-muted">'.$row->identification_number.'</small>
	// 									</div>
	// 					</div>';
	// 			})
	// 			->addColumn('semester', function($row) {
	// 					return $row->program_name;
	// 			})
	// 			->addColumn('action', function($row) {
	// 				$btn_class = empty($row->program_student_id) ? 'btn-label-secondary' : 'btn-label-primary';
	// 				$btn = '';
			
	// 				if (!empty($row->program_student_id)) {
	// 						$btn .= '<a href="'.route('teacher.grading-certificate.marksheet.student_marksheet_profile', ['program_student_id' => $row->program_student_id]).'" class="btn '.$btn_class.' me-2 waves-effect" data-action="" data-title="View">
	// 												<i class="ti ti-eye me-1"></i>View
	// 											</a>';
	// 					} else {
	// 							$btn .= '<a href="javascript:void(0);" class="btn '.$btn_class.' me-2 waves-effect" data-action="" data-title="View" title="The marksheet for this student hasn’t been generated yet. Please contact admin.">
	// 													<i class="ti ti-eye me-1"></i>View
	// 											</a>';
	// 					}
				
	// 					$btn .= '<a href="javascript:void(0);" class="btn '.$btn_class.' waves-effect" data-action="" data-title="Print">
	// 											<i class="ti ti-printer me-1"></i>Print
	// 									</a>';
					
	// 					return $btn;
	// 				})
			
	// 			->rawColumns(['action', 'full_name', 'semester'])
	// 			->make(true);
	// 	}

  //   $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
  //   $this->data['terms'] = Terms::getClientTerms();

  //   return view(view_teacher.'.marksheet.index', $this->data);
	// }  
	{
		$university_program_id = $request->input('university_program_id');
		$program_id = $request->input('program_id');
		$status = $request->input('status');

		$this->data['segment'] = request()->segment(3);

		$students = DB::table('adm_tran_course_student_grade as csg')
			->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'csg.university_program_id')
			->join('adm_mst_program as p', 'p.program_id', '=', 'csg.program_id')
			->join('users as u', 'u.id', '=', 'csg.student_id')
			->leftJoin('adm_tran_marksheet_course_student as mcs', function($join) {
					$join->on('mcs.university_program_id', '=', 'csg.university_program_id')
								->on('mcs.program_id', '=', 'csg.program_id')
								->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								->where('csg.is_publish', 'y')
								->where('csg.process_status', 'f');
			})
			->where('csg.university_program_id', $university_program_id)
			->where('csg.program_id', $program_id)
			->select('csg.*','u.full_name','p.name AS program_name','mcs.marksheet_course_student_id','u.identification_number')
			->groupBy('csg.student_id');


		if ($status === 'not_generated') {
			$students = $students->whereNull('mcs.marksheet_course_student_id');
		} elseif ($status === 'generated') {
			$students = $students->whereNotNull('mcs.marksheet_course_student_id');
		}

		$this->data['students'] = $students->get();

		if ($request->ajax()) {
		return DataTables::of($this->data['students'])
			->addIndexColumn()
			->addColumn('full_name', function ($row) {
					// $shortname = strtoupper(substr($row->student_short_name, 0, 2));
					// $image_path = default_user_profile_image($shortname, "rounded-circle");

					// if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/' . $row->user_img)) {
					// 		$image_path = '<img src="' . ImageHelper::file_get_path('profile_img/' . $row->user_img).'" alt="Avatar" class="rounded-circle">';
					// } else {
					// 		$image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
					// }

					// return '<div class="d-flex align-items-center gap-2">
					// 						<div class="avatar-wrapper">
					// 								<div class="avatar me-2">' . $image_path . '</div>
					// 						</div>
					// 						<div class="d-flex flex-column">
					// 								<div class="fw-semibold text-decoration-none">' . $row->student_name . '</div>
					// 								<small class="text-muted">' . $row->identification_number . '</small>
					// 						</div>
					// 				</div>';
					return '<div class="d-flex align-items-center gap-2">
										<div class="d-flex flex-column">
											<div class="fw-semibold text-decoration-none">' . $row->full_name . '</div>
											<small class="text-muted">' . $row->identification_number . '</small>
										</div>
									</div>';
			})
			->addColumn('semester', function ($row) {
					return $row->program_name;
			})
			->addColumn('status', function($row) {
				return $row->marksheet_course_student_id ? '<span class="badge bg-label-success">Generated</span>' : '<span class="badge bg-label-danger">Not Generated</span>';
			})
			->addColumn('action', function ($row) {
					$btn_class = !empty($row->marksheet_course_student_id) ? 'btn-label-primary' : 'btn-label-secondary';
					$btn = '';

					if (!empty($row->marksheet_course_student_id)) {
							$btn .= '<a href="' . route('teacher.grading-certificate.marksheet.student_marksheet_profile', ['student_id' => $row->student_id]) . '" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="View">
												<i class="ti ti-eye"></i>View
											</a>';
							$btn .= '<a href="'.route('teacher.student_marksheet_print.marksheet_print', $row->student_id).'" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="Print">
												<i class="ti ti-printer"></i>Print
											</a>';
					} else {
							$btn .= '<a href="javascript:void(0);" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="View" title="The marksheet for this student hasn\' t been generated yet. Please contact admin.">
												<i class="ti ti-eye"></i>View
											</a>';
							$btn .= '<a href="javascript:void(0);" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="Print" title="The marksheet for this student hasn\' t been generated yet. Please contact admin.">
												<i class="ti ti-printer"></i>Print
											</a>';
					}

					

					return $btn;
			})
			->rawColumns(['action', 'full_name', 'semester', 'status'])
			->make(true);
		} else {

			$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
			$this->data['terms'] = Terms::getClientTerms();

			return view(view_teacher.'.marksheet.index', $this->data);
		}
	}
		
	public function student_marksheet_profile(Request $request, $student_id)
	{
		$marksheets = MarksheetCourseStudent::join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'adm_tran_marksheet_course_student.mst_course_id')
			->join('adm_tran_course_student_grade as csg', function($join) {
            $join->on('adm_tran_marksheet_course_student.university_program_id', '=', 'csg.university_program_id')
                 ->on('adm_tran_marksheet_course_student.program_id', '=', 'csg.program_id')
                 ->on('adm_tran_marksheet_course_student.mst_course_id', '=', 'csg.mst_course_id')
								 ->on('adm_tran_marksheet_course_student.student_id', '=', 'csg.student_id')
								 ->where('csg.is_publish', 'y')
        					->where('csg.process_status', 'f');
        })
      ->where('csg.student_id', $student_id)
			->select(
					'mc.name as course_name',
					'mc.is_elective_course as type',
					'adm_tran_marksheet_course_student.actual_get_score as marks',
					'adm_tran_marksheet_course_student.course_credits as credit',
					'adm_tran_marksheet_course_student.name as grade',
					'adm_tran_marksheet_course_student.grade_point'
			)
			->get();

		if ($request->ajax()) {
			try {									
				return DataTables::of($marksheets)
					->addIndexColumn()
					->addColumn('course', function ($row) {
							return '<div class="d-flex justify-content-start align-items-center customer-name">
													<div class="d-flex flex-column">
															<span class="fw-medium">' . $row->course_name . '</span>
													</div>
											</div>';
					})
					->addColumn('type', function($row) {
							return '<div>' . ($row->type == 'n' ? 'Core' : 'Elective') . '</div>';
					})
					->addColumn('credit', function($row) {
							return '<div>' . $row->credit . '</div>';
					})
					->addColumn('marks', function ($row) {
							return '<div>' . $row->marks . '</div>';
					})
					->addColumn('grade', function ($row) {
							return '<div>' . $row->grade . '</div>';
					})
					->rawColumns(['course','type','credit','marks','grade'])
					->make(true);

			} catch (Exception $e) {
					return response()->json(['error' => 'Something went wrong'], 500);
			} 
		} else {
				$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::user()->last_login_auth_struct);
				$course_student_grade = ActiveCourseStudentGrade::where('student_id', $student_id)->first();

				$total_credits = $marksheets->sum('credit');
				$sgp = $marksheets->sum(function ($mark) {
					return $mark->credit * $mark->grade_point;
				});
				$sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;
		
				$this->data['gradecardprint'] = [
					'total_credits' => $total_credits,
					'sgp' => number_format($sgp, 2),
					'sgpa' => number_format($sgpa, 2),
					'cgpa' => 'N/A'
				];

				$this->data['student_id'] = $student_id;
				$this->data['student'] = User::where('id', $course_student_grade->student_id)
					->select(
						'full_name', 
						'identification_number',
						'user_img', 
						DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"), 
						DB::raw("CONCAT(SUBSTRING(fname, 1, 1), SUBSTRING(lname, 1, 1)) AS student_short_name")
					)->first();

				$selectedStudent = ActiveCourseStudentGrade::select('university_program_id', 'term_id', 'program_id')->where('student_id', $student_id)->first();

				$this->data['course_students'] = ActiveCourseStudentGrade::join('users as u', 'u.id', '=', 'adm_tran_course_student_grade.student_id')
					->where('adm_tran_course_student_grade.university_program_id', $selectedStudent->university_program_id)
					->where('adm_tran_course_student_grade.term_id', $selectedStudent->term_id)
					->where('adm_tran_course_student_grade.program_id', $selectedStudent->program_id)
					->select(
							'adm_tran_course_student_grade.student_id',
							DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name")
					)
					->groupby('adm_tran_course_student_grade.student_id')
					->get();
				
				$this->data['term'] = Terms::where('term_id', $course_student_grade->term_id)->select('term_name')->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $course_student_grade->university_program_id)->select('name')->first();
				$this->data['program'] = ProgramModel::where('program_id', $course_student_grade->program_id)->select('name')->first();	

				return view(view_teacher.'.marksheet.student_marksheet_profile', $this->data);
			}	    
	}

	public function marksheet_print(Request $request, $student_id)
	{
		$student = ActiveCourseStudentGrade::where('student_id', $student_id)->first();

		$this->data['marksheets'] = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'mcs.mst_course_id')
			->join('adm_tran_course_student_grade as csg', function($join) {
					$join->on('mcs.university_program_id', '=', 'csg.university_program_id')
								->on('mcs.program_id', '=', 'csg.program_id')
								->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								->on('mcs.student_id', '=', 'csg.student_id')
								->where('csg.is_publish', 'y')
								->where('csg.process_status', 'f');
        })
			->join('users as u', 'u.id', '=', 'csg.student_id')
			->join('adm_trn_term as t', 't.term_id', '=', 'csg.term_id')
			->where('mcs.student_id', $student_id)
			->select(
					't.term_name as name',
					'u.identification_number as roll_no',
					'u.full_name as user_name',
					'mc.course_code as course_code',
					'mc.name as course_name',
					'mcs.course_credits as credit',
					'mcs.grade_point as grade_point',
					'mcs.name as grade'
				)
			->get();

			// Calculate Total Credits, SGP, and SGPA
			$total_credits = $this->data['marksheets']->sum('credit');
			$sgp = $this->data['marksheets']->sum(function ($mark) {
					return $mark->credit * $mark->grade_point;
			});
			$sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;
	
			$this->data['gradecardprint'] = [
		        'total_credits' => $total_credits,
		        'sgp' => number_format($sgp, 2),
		        'sgpa' => number_format($sgpa, 2),
		       	'cgpa' => 'N/A'
		    ];

			$this->data['semester'] = ProgramModel::where('program_id', $student->program_id)->first();
			$this->data['program'] = UniversityProgramModel::where('university_program_id', $student->university_program_id)->first();

			return view(view_teacher . '.marksheet.marksheet_print', $this->data);
	}

	public function grade_details(Request $request)
	{
		$formHtml = view(view_teacher.'.marksheet.grade_details')->render();
		return \Response::json(['html'=>$formHtml]);
	}
}
