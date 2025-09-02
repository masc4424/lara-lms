<?php

namespace App\Http\Controllers;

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
use App\ClientModel;

class MarksheetController extends Controller
{
	public function index(Request $request)
	{
		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

		$term_id = $request->term_id;
    $university_program_id = $request->university_program_id;
    $program_id = $request->program_id;

    $query = DB::table('adm_tran_marksheet_course_student as mis')
    ->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mis.program_student_id')
    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
    ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
    ->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
    ->select(
        'ps.term_id', 
        'ps.university_program_id', 
        'ps.program_id', 
        'up.name as program_name',
        't.term_name',
        'p.name as semester_name'
    )
    ->groupBy('ps.term_id', 'ps.program_id', 'ps.university_program_id');

		if ($request->term_id) {
			$query->where('ps.term_id', $request->term_id);
		}

		if ($request->university_program_id) {
			$query->where('ps.university_program_id', $request->university_program_id);
		}

		if ($request->program_id) {
			$query->where('ps.program_id', $request->program_id);
		}

		if ($request->ajax()) {
			return DataTables::of($query)
				->addIndexColumn()
				->addColumn('term_id', function ($row) {
						return $row->term_name;
				})
				->addColumn('university_program_id', function ($row) {
						return $row->program_name;
				})
				->addColumn('program_id', function ($row) {
						return $row->semester_name;
				})
				->addColumn('action', function ($row) {
					return '<a href="' . route('grading-certificate.marksheet.student_list_for_marksheet', [
							'term_id' => $row->term_id,
							'university_program_id' => $row->university_program_id,
							'program_id' => $row->program_id
					]) . '" class="btn btn-sm btn-icon"><i class="text-primary ti ti-eye"></i></a>';
				})			
				->rawColumns(['action', 'term_name', 'program_name', 'semester_name'])
				->make(true);
		} else {
				$this->data['terms'] = Terms::getActiveCourseRelatedTerms();
				$this->data['marksheets'] = MarksheetCourseStudent::where(['client_id' => Auth::User()->client_id])->get();
				return view(theme_admin.'.marksheet.index', $this->data);
		}
	}

	public function new_marksheet(Request $request)
	{
		$term_id = $request->input('term_id');
		$university_program_id = $request->input('university_program_id');
		$program_id = $request->input('program_id');
		$status = $request->input('status');

		$students = DB::table('adm_tran_program_student as ats')
		    ->select([
		        'ats.university_program_id',
		        'ats.program_id',
		        'ats.user_id',
		        'ats.client_id',
		        'u.full_name',
		        'ams.marksheet_course_student_id',
		        'u.identification_number',
		        'u.user_img',
		        DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"),
		        DB::raw("CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name"),
		        'ap.name AS program_name',
		        DB::raw('IFNULL(ams.program_student_id, ats.program_student_id) AS program_student_id')
		    ])
		    ->leftJoin('adm_tran_marksheet_course_student as ams', 'ats.program_student_id', '=', 'ams.program_student_id')
		    ->leftJoin('users as u', 'ats.user_id', '=', 'u.id')
		    ->leftJoin('adm_mst_program as ap', 'ats.program_id', '=', 'ap.program_id')
		    ->where('ats.term_id', $term_id)
		    ->where('ats.university_program_id', $university_program_id)
		    ->where('ats.program_id', $program_id);

		if ($status === 'not_generated') {
			$students = $students->whereNull('ams.marksheet_course_student_id');
		} elseif ($status === 'generated') {
			$students = $students->whereNotNull('ams.marksheet_course_student_id');
		}

		$this->data['students'] = $students->get();

		if ($request->ajax()) {
		return DataTables::of($this->data['students'])
			->addIndexColumn()
			->addColumn('full_name', function ($row) {
					$shortname = strtoupper(substr($row->student_short_name, 0, 2));
					$image_path = default_user_profile_image($shortname, "rounded-circle");

					if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/' . $row->user_img)) {
							$image_path = '<img src="' . ImageHelper::file_get_path('profile_img/' . $row->user_img) . '" alt="Avatar" class="rounded-circle">';
					} else {
							$image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
					}

					return '<div class="d-flex align-items-center gap-2">
											<div class="avatar-wrapper">
													<div class="avatar me-2">' . $image_path . '</div>
											</div>
											<div class="d-flex flex-column">
													<div class="fw-semibold text-decoration-none">' . $row->student_name . '</div>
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
							$btn .= '<a href="' . route('grading-certificate.marksheet.student_marksheet_profile', ['program_student_id' => $row->program_student_id]) . '" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="View">
													<i class="ti ti-eye"></i>View
											</a>';
							$btn .= '<a href="'.route('student_marksheet_print.marksheet_print', $row->program_student_id).'" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="Print">
								<i class="ti ti-printer"></i>Print
							</a>';
					} else {
							$btn .= '<a href="javascript:void(0);" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="View">
													<i class="ti ti-eye"></i>View
											</a>';
											$btn .= '<a href="javascript:void(0);" class="btn ' . $btn_class . ' btn-sm me-2 waves-effect" data-action="" data-title="Print">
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

			return view(theme_admin . '.marksheet.new_marksheet', $this->data);
		}
	}

	public function generate_marksheet(Request $request)
	{
		if ($request->isMethod('post')) {	
			$validated = $request->validate([
				'students' => 'required',
			]);

			$students = $request->input('students');

			$marksheetHeaderData = [
				'client_id' => Auth::user()->client_id,
				'created_by' => Auth::user()->id,
				'is_active' => 'y',
			];

			$marksheetHeaderId = MarksheetHeader::insertGetId($marksheetHeaderData);
			
			foreach ($students as $program_student_id) {
				$marksheetStudent = [
					'marksheet_header_id' => $marksheetHeaderId,
					'program_student_id' => $program_student_id,
					'client_id' => Auth::user()->client_id,
					'created_by' => Auth::user()->id,
					'is_active' => 'y',
				];

				$marksheetId = MarksheetStudent::insertGetId($marksheetStudent);
			}
		
			$result = MarksheetCourseStudent::insertMarksheetCourseStudent($marksheetHeaderId);
			
			session()->flash('success', 'You have successfully generated the marksheets!');

			return response()->json([
					'redirect_url' => route('grading-certificate.marksheet.index')
			]);
			
		} else {
				return response()->json(['action' => route('grading-certificate.marksheet.student_list_for_marksheet')]);
		}
	}

	public function student_list_new_marksheet(Request $request)
	{
		if ($request->ajax()) {
			try {
				$data = DB::table('adm_tran_marksheet_course_student as mis')
					->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mis.program_student_id')
					->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
					->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
					->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
					->join('users as u', 'u.id', '=', 'ps.user_id')
					->select(
							'ps.program_student_id',
							'mis.marksheet_course_student_id',
							'u.full_name as student_name',
							'u.user_img',
							'u.identification_number as roll',
							'p.name as semester'
					)
					->where('ps.term_id', $request->term_id)
					->where('ps.university_program_id', $request->university_program_id)
					->where('ps.program_id', $request->program_id)
					->groupBy('ps.program_student_id', 'u.full_name', 'u.identification_number', 'p.name')
					->get();

					return DataTables::of($data)
						->addIndexColumn()
						->addColumn('student_name', function($row) {
							$students = explode(',', $row->student_name);
							$shortname = !empty($students[1])? strtoupper(substr($students[1], 0, 1)): strtoupper(substr($row->student_name, 0, 1)); 
							$image_path = default_user_profile_image($shortname, "rounded-circle");
							
							if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
								$image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
							} else {
								$image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
							}
							
							return '<div class="d-flex justify-content-start align-items-center customer-name">
												<div class="avatar me-2">'.$image_path.'</div>
												<div class="d-flex flex-column">
													<span class="fw-medium">' . $row->student_name . '</span>
													<small class="text-muted text-nowrap">' . $row->roll . '</small>
												</div>
											</div>';
							})
						->addColumn('semester', function ($row) {
								return '<div>' . $row->semester . '</div>';
						})
						->addColumn('marksheet', function ($row) {
								return '<a href="' . route('grading-certificate.marksheet.student_marksheet_profile', $row->program_student_id) . '" 
														class="btn btn-label-primary waves-effect">
														<i class="ti ti-eye me-1"></i>View
												</a>
												<a href="' . route('student_marksheet_print.marksheet_print', $row->program_student_id) . '" 
														class="btn btn-label-primary waves-effect">
														<i class="ti ti-printer me-1"></i>Print
												</a>';
						})
						->rawColumns(['marksheet', 'student_name', 'semester'])
						->make(true);
			} catch (Exception $e) {
					return response()->json(['error' => $e->getMessage()], 500);
			}
		} else {
			$this->data['term_id'] = $request->term_id;
	        $this->data['university_program_id'] = $request->university_program_id;
	        $this->data['program_id'] = $request->program_id;

			$this->data['term'] = DB::table('adm_trn_term')->where('term_id', $request->term_id)->first();
	        $this->data['university_program'] = DB::table('adm_mst_university_program')->where('university_program_id', $request->university_program_id)->first();
	        $this->data['program'] = DB::table('adm_mst_program')->where('program_id', $request->program_id)->first();

			return view(theme_admin . '.marksheet.student_list_new_marksheet', $this->data);
		}
	}

	public function student_marksheet_profile(Request $request, $program_student_id)
	{
		$marksheets = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('courses as c', 'c.id', '=', 'mcs.course_id')
			->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mcs.program_student_id')
			->where('ps.program_student_id', $program_student_id)
			->select(
					'c.title as course_name',
					'c.is_elective_course as type',
					'mcs.actual_get_score as marks',
					'mcs.credit_score as credit',
					'mcs.name as grade',
					'mcs.grade_point'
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
				$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();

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
				
				$this->data['program_student_id'] = $program_student_id;
				$this->data['student'] = User::where('id', $programStudent->user_id)
					->select(
						'full_name', 
						'identification_number',
						'user_img', 
						DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"), 
						DB::raw("CONCAT(SUBSTRING(fname, 1, 1), SUBSTRING(lname, 1, 1)) AS student_short_name")
					)->first();

				$selectedStudent = DB::table('adm_tran_program_student')->select('university_program_id', 'term_id', 'program_id')->where('program_student_id', $program_student_id)->first();

				$this->data['program_students'] = DB::table('adm_tran_program_student as ps')
				    ->join('users as u', 'u.id', '=', 'ps.user_id')
				    ->where('ps.university_program_id', $selectedStudent->university_program_id)
				    ->where('ps.term_id', $selectedStudent->term_id)
				    ->where('ps.program_id', $selectedStudent->program_id)
				    ->select(
				        'ps.program_student_id',
				        DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name")
				    )
				    ->get();

				$this->data['term'] = Terms::where('term_id', $programStudent->term_id)->select('term_name')->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $programStudent->university_program_id)->select('name')->first();
				$this->data['program'] = ProgramModel::where('program_id', $programStudent->program_id)->select('name')->first();	

				return view(theme_admin.'.marksheet.student_marksheet_profile', $this->data);
			}	    
	}

	public function grade_details(Request $request)
	{
		$returnHTML = view(theme_admin.'.marksheet.grade_details')->render();
		return response()->json(['success' => true, 'html' => $returnHTML]);
	}

	public function marksheet_print(Request $request, $program_student_id)
	{
		$student = ProgramStudentModel::where('program_student_id', $program_student_id)->first();

		$this->data['marksheets'] = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
			->join('courses as c', 'c.id', '=', 'mcs.course_id')
			->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mcs.program_student_id')
			->join('users as u', 'u.id', '=', 'ps.user_id')
			->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
			->where('mcs.program_student_id', $program_student_id)
			->select(
					't.term_name as name',
					'u.identification_number as roll_no',
					'u.full_name as user_name',
					'c.course_code as course_code',
					'c.title as course_name',
					'mcs.credit_score as credit',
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

			return view(theme_admin . '.marksheet.marksheet_print', $this->data);
	}


	// public function bulk_marksheet_print(Request $request, $term_id, $university_program_id, $program_id)
  	// {
  	// 	$students = ProgramStudentModel::where('term_id', $term_id)
	// 	    ->where('university_program_id', $university_program_id)
	// 	    ->where('program_id', $program_id)
	// 	    ->select('program_student_id')->get();

	// 	$final_result = array();
	// 	foreach($students as $key=>$value)
	// 	{
	// 		$marksheets_result= MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
	// 			->join('courses as c', 'c.id', '=', 'mcs.course_id')
	// 			->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mcs.program_student_id')
	// 			->join('users as u', 'u.id', '=', 'ps.user_id')
	// 			->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
	// 			->where('mcs.program_student_id', $value->program_student_id)
	// 			->select(
	// 					't.term_name as name',
	// 					'u.identification_number as roll_no',
	// 					'u.full_name as user_name',
	// 					'c.course_code as course_code',
	// 					'c.title as course_name',
	// 					'mcs.credit_score as credit',
	// 					'mcs.grade_point as grade_point',
	// 					'mcs.name as grade'
	// 				)
	// 			->get();

	// 			// Calculate Total Credits, SGP, and SGPA
	// 			$total_credits = $marksheets_result->sum('credit');
	// 			$sgp = $marksheets_result->sum(function ($mark) {
	// 					return $mark->credit * $mark->grade_point;
	// 			});
	// 			$sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;
		
	// 		$gradecardprint = [
	// 	        'total_credits' => $total_credits,
	// 	        'sgp' => number_format($sgp, 2),
	// 	        'sgpa' => number_format($sgpa, 2),
	// 	        'cgpa' => 'N/A'
	// 	    ];

	// 	    $final_result[$value->program_student_id]['marksheets']=$marksheets_result;
	// 	    $final_result[$value->program_student_id]['gradecardprint']=$gradecardprint;
	// 	}

	// 	$this->data['final_result']=$final_result;
	// 	$this->data['semester'] = ProgramModel::where('program_id', $program_id)->first();
	// 	$this->data['program'] = UniversityProgramModel::where('university_program_id', $university_program_id)->first();

	//     $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');
	//     $this->data['sl_no'] = 1234; //"It should be make dynamic"
	    
	//     return view(theme_admin.'.marksheet.bulk_marksheet_print', $this->data);
  	// }

  	public function bulk_marksheet_print(Request $request, $term_id, $university_program_id, $program_id)
	{
	    $selectedStudents = $request->get('selected_students');
	    
	    if ($selectedStudents) {
	        $studentIds = explode(',', $selectedStudents);
	        
	        $students = ProgramStudentModel::where('term_id', $term_id)
	            ->where('university_program_id', $university_program_id)
	            ->where('program_id', $program_id)
	            ->whereIn('program_student_id', $studentIds)
	            ->select('program_student_id')
	            ->get();
	    } else {
	        $students = ProgramStudentModel::where('term_id', $term_id)
	            ->where('university_program_id', $university_program_id)
	            ->where('program_id', $program_id)
	            ->select('program_student_id')
	            ->get();
	    }
	    
	    $final_result = array();
	    foreach($students as $key=>$value)
	    {
	        $marksheets_result = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
	            ->join('courses as c', 'c.id', '=', 'mcs.course_id')
	            ->join('adm_tran_program_student as ps', 'ps.program_student_id', '=', 'mcs.program_student_id')
	            ->join('users as u', 'u.id', '=', 'ps.user_id')
	            ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
	            ->where('mcs.program_student_id', $value->program_student_id)
	            ->select(
	                't.term_name as name',
	                'u.identification_number as roll_no',
	                'u.full_name as user_name',
	                'c.course_code as course_code',
	                'c.title as course_name',
	                'mcs.credit_score as credit',
	                'mcs.grade_point as grade_point',
	                'mcs.name as grade'
	            )
	            ->get();
	            
	        // Calculate Total Credits, SGP, and SGPA
	        $total_credits = $marksheets_result->sum('credit');
	        $sgp = $marksheets_result->sum(function ($mark) {
	            return $mark->credit * $mark->grade_point;
	        });
	        $sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;

	        $gradecardprint = [
	            'total_credits' => $total_credits,
	            'sgp' => number_format($sgp, 2),
	            'sgpa' => number_format($sgpa, 2),
	            'cgpa' => 'N/A'
	        ];
	        
	        $final_result[$value->program_student_id]['marksheets'] = $marksheets_result;
	        $final_result[$value->program_student_id]['gradecardprint'] = $gradecardprint;
	    }
	    
	    $this->data['final_result'] = $final_result;
	    $this->data['semester'] = ProgramModel::where('program_id', $program_id)->first();
	    $this->data['program'] = UniversityProgramModel::where('university_program_id', $university_program_id)->first();
	    $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');
	    $this->data['sl_no'] = 1234; //"It should be make dynamic"
	    
	    return view(theme_admin.'.marksheet.bulk_marksheet_print', $this->data);
	}
}
