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
use App\ClientSettingsValueModel;
use App\Models\ResultFormateMarksDivision;
use App\Models\ActiveCourseStudentGrade;

class MarksheetController extends Controller
{
	public function index(Request $request)
	{
		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

		$term_id = $request->term_id;
    $university_program_id = $request->university_program_id;
    $program_id = $request->program_id;

    $query = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
    ->join('adm_tran_course_student_grade as acsg', 'acsg.student_id', '=', 'mcs.student_id')
    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'acsg.university_program_id')
    ->join('adm_trn_term as t', 't.term_id', '=', 'acsg.term_id')
    ->join('adm_mst_program as p', 'p.program_id', '=', 'acsg.program_id')
    ->select(
        'acsg.term_id', 
        'acsg.university_program_id', 
        'acsg.program_id', 
				DB::raw("CONCAT(up.name, ' (', up.code, ')') as program_name"),
        't.term_name',
        'p.name as semester_name'
    )
    ->groupBy('acsg.term_id', 'acsg.program_id', 'acsg.university_program_id');

		if ($request->term_id) {
			$query->where('acsg.term_id', $request->term_id);
		}

		if ($request->university_program_id) {
			$query->where('acsg.university_program_id', $request->university_program_id);
		}

		if ($request->program_id) {
			$query->where('acsg.program_id', $request->program_id);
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
						$btn = '<div class="d-inline-block">
													<a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
													<div class="dropdown-menu dropdown-menu-end m-0">';

						$btn .= '<a href="'.route('grading-certificate.marksheet.student_list_for_marksheet', [
												'term_id' => $row->term_id,
												'university_program_id' => $row->university_program_id,
												'program_id' => $row->program_id
										]).'" class="dropdown-item">
												'.__('adminstaticword.Print').' '.__('adminstaticword.Marksheet').'
										</a>
										<div class="dropdown-divider"></div>';

						$btn .= '<a href="'.route('grading-certificate.marksheet.finalize_student_list_for_marksheet', [
												'term_id' => $row->term_id,
												'university_program_id' => $row->university_program_id,
												'program_id' => $row->program_id
										]).'" class="dropdown-item">
												'.__('adminstaticword.Finalize').' '.__('adminstaticword.Marksheet').'
										</a>';

						$btn .= '</div></div>';

						return $btn;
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

		// dd($term_id, $university_program_id, $program_id);

		$this->data['segment'] = request()->segment(3);

		$clientSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
			->value('course_certificate_publish_for');

		$failMarksTo = ResultFormateMarksDivision::where('client_id', Auth::user()->client_id)
			->whereNull('course_id')
			->where('is_fail', 'y')
			->value('marks_to');


		$students = DB::table('adm_tran_course_student_grade as csg')
			->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'csg.university_program_id')
			->join('adm_mst_program as p', 'p.program_id', '=', 'csg.program_id')
			->join('users as u', 'u.id', '=', 'csg.student_id')
			->leftJoin('adm_tran_marksheet_course_student as mcs', function ($join) {
				$join->on('mcs.university_program_id', '=', 'csg.university_program_id')
					->on('mcs.program_id', '=', 'csg.program_id')
					->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
					->on('mcs.student_id', '=', 'csg.student_id')
					->where('csg.is_publish', 'y')
					->where('csg.process_status', 'f');
			})
			->where('csg.term_id', $term_id)
			->where('csg.university_program_id', $university_program_id)
			->where('csg.program_id', $program_id)
			->where('csg.is_publish', 'y')
			->where('csg.process_status', 'f')

			->when(
				$clientSetting === 'op' && !is_null($failMarksTo),
				function ($query) use ($failMarksTo) {
					$query->where('csg.actual_get_score', '>', $failMarksTo);
				}
			)

			->select(
				'csg.*',
				'u.full_name',
				'p.name AS program_name',
				'mcs.marksheet_course_student_id',
				'u.identification_number'
			)
			->groupBy('csg.student_id');

			if ($status === 'not_generated') {
					$students->whereNull('mcs.marksheet_course_student_id');
			} elseif ($status === 'generated') {
					$students->whereNotNull('mcs.marksheet_course_student_id');
			}

			$this->data['students'] = $students->get();

		if ($request->ajax()) {
				return DataTables::of($this->data['students'])
					->addIndexColumn()
					->addColumn('full_name', function ($row) {
					// $shortname = strtoupper(substr($row->student_short_name, 0, 2));
					// $image_path = default_user_profile_image($shortname, "rounded-circle");

					// if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/' . $row->user_img)) {
					// 	$image_path = '<img src="' . ImageHelper::file_get_path('profile_img/' . $row->user_img) . '" alt="Avatar" class="rounded-circle">';
					// } else {
					// 	$image_path = '<span class="avatar-initial rounded-circle">' . $shortname . '</span>';
					// }

					// return '<div class="d-flex align-items-center gap-2">
					// 					<div class="avatar-wrapper">
					// 						<div class="avatar me-2">' . $image_path . '</div>
					// 					</div>
					// 					<div class="d-flex flex-column">
					// 						<div class="fw-semibold text-decoration-none">' . $row->student_name . '</div>
					// 						<small class="text-muted">' . $row->identification_number . '</small>
					// 					</div>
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
					$btn .= '
					<div class="d-flex justify-content-start gap-2">
							<a href="' . route('grading-certificate.marksheet.student_marksheet_profile', [
													'student_id' => $row->student_id,
													'term_id' => $row->term_id,
													'university_program_id' => $row->university_program_id,
													'program_id' => $row->program_id
							]) . '" 
								class="btn ' . $btn_class . ' btn-sm waves-effect" 
								data-action="" data-title="View">
									<i class="ti ti-eye me-1"></i>View
							</a>
							<a href="' . route('student_marksheet_print.marksheet_print', ['student_id' => $row->student_id, 'term_id' => $row->term_id,
													'university_program_id' => $row->university_program_id,
													'program_id' => $row->program_id]) . '" 
								class="btn ' . $btn_class . ' btn-sm waves-effect" 
								data-action="" data-title="Print">
									<i class="ti ti-printer me-1"></i>Print
							</a>
					</div>';
				} else {
						$btn .= '
						<div class="d-flex justify-content-start gap-2">
								<a href="javascript:void(0);" 
									class="btn ' . $btn_class . ' btn-sm disabled waves-effect" 
									data-action="" data-title="View">
										<i class="ti ti-eye me-1"></i>View
								</a>
								<a href="javascript:void(0);" 
									class="btn ' . $btn_class . ' btn-sm disabled waves-effect" 
									data-action="" data-title="Print">
										<i class="ti ti-printer me-1"></i>Print
								</a>
						</div>';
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
			
			foreach ($students as $course_student_grade_id) {
				$course_student_grade = DB::table('adm_tran_course_student_grade')->where('course_student_grade_id', $course_student_grade_id)->select('student_id', 'term_id', 'university_program_id', 'program_id')->first();

				// dd($course_student_grade);
				$marksheet_ind_student = [
					'marksheet_header_id' => $marksheetHeaderId,
					'student_id' => $course_student_grade->student_id,
					'term_id' => $course_student_grade->term_id,
					'university_program_id' => $course_student_grade->university_program_id,
					'program_id' => $course_student_grade->program_id,
					'client_id' => Auth::user()->client_id,
					'created_by' => Auth::user()->id,
					'is_active' => 'y',
				];

				

				MarksheetStudent::insertGetId($marksheet_ind_student);
      }
		
			// $result = MarksheetCourseStudent::insertMarksheetCourseStudent($marksheetHeaderId);
			DB::select('CALL marksheet_generate(?)', [$marksheetHeaderId]);
			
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
				$data = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
					->join('adm_tran_course_student_grade as csg', function($join) {
            	$join->on('mcs.university_program_id', '=', 'csg.university_program_id')
                 ->on('mcs.program_id', '=', 'csg.program_id')
                 ->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								 ->on('mcs.student_id', '=', 'csg.student_id')
								 ->where('csg.is_publish', 'y')
        					->where('csg.process_status', 'f');
        	})
					->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'csg.university_program_id')
					->join('adm_trn_term as t', 't.term_id', '=', 'csg.term_id')
					->join('adm_mst_program as p', 'p.program_id', '=', 'csg.program_id')
					->join('users as u', 'u.id', '=', 'mcs.student_id')
					->select(
							'mcs.student_id',
							'csg.course_student_grade_id',
							'mcs.marksheet_course_student_id',
							'u.full_name as student_name',
							'u.user_img',
							'u.identification_number as roll',
							'p.name as semester',
							'csg.term_id',
							'mcs.university_program_id',
							'mcs.program_id'
					)
					// ->where('csg.term_id', $request->term_id)
					->where('mcs.university_program_id', $request->university_program_id)
					->where('mcs.program_id', $request->program_id)
					->where('mcs.is_deleted', 'n')
					->where('marksheet_type', 'f')
					->groupBy('mcs.student_id', 'u.full_name', 'u.identification_number', 'p.name')
					->get();

					// dd($data);

					return DataTables::of($data)
						->addIndexColumn()
						->addColumn('student_name', function($row) {
							// $students = explode(',', $row->student_name);
							// $shortname = !empty($students[1])? strtoupper(substr($students[1], 0, 1)): strtoupper(substr($row->student_name, 0, 1)); 
							// $image_path = default_user_profile_image($shortname, "rounded-circle");
							
							// if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
							// 	$image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
							// } else {
							// 	$image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
							// }
							
							// return '<div class="d-flex justify-content-start align-items-center customer-name">
							// 					<div class="avatar me-2">'.$image_path.'</div>
							// 					<div class="d-flex flex-column">
							// 						<span class="fw-medium">' . $row->student_name . '</span>
							// 						<small class="text-muted text-nowrap">' . $row->roll . '</small>
							// 					</div>
							// 				</div>';
							// })

							return '<div class="d-flex justify-content-start align-items-center customer-name">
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
								return '<a href="' . route('grading-certificate.marksheet.student_marksheet_profile', [
													'student_id' => $row->student_id,
													'term_id' => $row->term_id,
													'university_program_id' => $row->university_program_id,
													'program_id' => $row->program_id
											]) . '" 
														class="btn btn-label-primary waves-effect">
														<i class="ti ti-eye me-1"></i>View
												</a>
												<a href="' . route('student_marksheet_print.marksheet_print', ['student_id' => $row->student_id, 'term_id' => $row->term_id, 'university_program_id' => $row->university_program_id, 'program_id' => $row->program_id]) . '" 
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

			$this->data['term'] = Terms::where('term_id', $request->term_id)->first();
	        $this->data['university_program'] = UniversityProgramModel::where('university_program_id', $request->university_program_id)->first();
	        $this->data['program'] = ProgramModel::where('program_id', $request->program_id)->first();

			return view(theme_admin . '.marksheet.student_list_new_marksheet', $this->data);
		}
	}

	public function finalize_student_list_new_marksheet(Request $request)
	{
		if ($request->ajax()) {
			try {
				$data = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
					->join('adm_tran_course_student_grade as csg', function($join) {
            	$join->on('mcs.university_program_id', '=', 'csg.university_program_id')
                 ->on('mcs.program_id', '=', 'csg.program_id')
                 ->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								 ->on('mcs.student_id', '=', 'csg.student_id')
								 ->where('csg.is_publish', 'y')
        					->where('csg.process_status', 'f');
        	})
					->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'csg.university_program_id')
					->join('adm_trn_term as t', 't.term_id', '=', 'csg.term_id')
					->join('adm_mst_program as p', 'p.program_id', '=', 'csg.program_id')
					->join('users as u', 'u.id', '=', 'mcs.student_id')
					->select(
							'mcs.student_id',
							'csg.program_id',
							'csg.university_program_id',
							'csg.term_id',
							'csg.course_student_grade_id',
							'mcs.marksheet_course_student_id',
							'u.full_name as student_name',
							'u.user_img',
							'u.identification_number as roll',
							'p.name as semester'
					)
					// ->where('csg.term_id', $request->term_id)
					->where('mcs.university_program_id', $request->university_program_id)
					->where('mcs.program_id', $request->program_id)
					->where('mcs.is_deleted', 'n')
					->where('marksheet_type', 'p')
					->groupBy('mcs.student_id', 'u.full_name', 'u.identification_number', 'p.name')
					->get();

					// dd($data);

					return DataTables::of($data)
						->addIndexColumn()
						->addColumn('student_name', function($row) {
							// $students = explode(',', $row->student_name);
							// $shortname = !empty($students[1])? strtoupper(substr($students[1], 0, 1)): strtoupper(substr($row->student_name, 0, 1)); 
							// $image_path = default_user_profile_image($shortname, "rounded-circle");
							
							// if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
							// 	$image_path = '<img src="'.ImageHelper::file_get_path('profile_img/'.$row->user_img).'" alt="Avatar" class="rounded-circle">';
							// } else {
							// 	$image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
							// }
							
							// return '<div class="d-flex justify-content-start align-items-center customer-name">
							// 					<div class="avatar me-2">'.$image_path.'</div>
							// 					<div class="d-flex flex-column">
							// 						<span class="fw-medium">' . $row->student_name . '</span>
							// 						<small class="text-muted text-nowrap">' . $row->roll . '</small>
							// 					</div>
							// 				</div>';
							// })

							return '<div class="d-flex justify-content-start align-items-center customer-name">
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
								return '<a href="' . route('grading-certificate.marksheet.finalize_student_marksheet_profile', ['student_id' => $row->student_id, 'term_id' => $row->term_id,
													'university_program_id' => $row->university_program_id,
													'program_id' => $row->program_id]) . '" 
														class="btn btn-label-primary waves-effect">
														<i class="ti ti-eye me-1"></i>View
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

				$this->data['term'] = Terms::where('term_id', $request->term_id)->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $request->university_program_id)->first();
				$this->data['program'] = ProgramModel::where('program_id', $request->program_id)->first();

			return view(theme_admin . '.marksheet.finalize_student_list_new_marksheet', $this->data);
		}
	}

	public function finalize_selected_students($university_program_id, $program_id, Request $request)
	{
		$selectedStudents = $request->input('selected_students', []);

		MarksheetCourseStudent::whereIn('student_id', $selectedStudents)->where('university_program_id', $university_program_id)->where('program_id', $program_id)->update(['marksheet_type' => 'f']);

		return response()->json([
			'success' => true,
			'message' => 'Selected students finalized successfully.'
		]);
	}

	public function student_marksheet_profile(Request $request, $student_id, $term_id, $university_program_id, $program_id)
	{
		$this->data['back_url'] = url()->previous();
		$marksheets = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'mcs.mst_course_id')
        ->join('adm_tran_course_student_grade as csg', function($join) {
            $join->on('mcs.university_program_id', '=', 'csg.university_program_id')
                 ->on('mcs.program_id', '=', 'csg.program_id')
                 ->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								 ->on('mcs.student_id', '=', 'csg.student_id')
								 ->where('csg.is_publish', 'y')
        					->where('csg.process_status', 'f');
        })
        ->where('csg.student_id', $student_id)
				->where('csg.program_id', $program_id)
				->where('csg.university_program_id', $university_program_id)
				->where('csg.term_id', $term_id)
        ->select(
						DB::raw("CONCAT(mc.name, ' (', mc.course_code, ')') as course_name"),
            'mc.is_elective_course as type',
            'mcs.actual_get_score as marks',
            'mcs.course_credits as credit',
            'mcs.name as grade',
            'mcs.grade_point as grade_point',
						'mcs.marksheet_type',
        )
        ->get();

		$this->data['marksheets'] = $marksheets;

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
				$course_student_grade = ActiveCourseStudentGrade::where('student_id', $student_id)->where('university_program_id', $university_program_id)->where('program_id', $program_id)->first();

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
				$this->data['term_id'] = $term_id;
				$this->data['university_program_id'] = $university_program_id;
				$this->data['program_id'] = $program_id;
				$this->data['student'] = User::where('id', $course_student_grade->student_id)
					->select(
						'full_name', 
						'identification_number',
						'user_img', 
						DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"), 
						DB::raw("CONCAT(SUBSTRING(fname, 1, 1), SUBSTRING(lname, 1, 1)) AS student_short_name")
					)->first();

				$selectedStudent = MarksheetCourseStudent::select('university_program_id', 'program_id')->where('student_id', $student_id)->first();

				$this->data['course_students'] = MarksheetCourseStudent::join('users as u', 'u.id', 'adm_tran_marksheet_course_student.student_id')
				    ->where('adm_tran_marksheet_course_student.university_program_id', $selectedStudent->university_program_id)
				    // ->where('adm_tran_marksheet_course_student.term_id', $selectedStudent->term_id)
				    ->where('adm_tran_marksheet_course_student.program_id', $selectedStudent->program_id)
						->where('adm_tran_marksheet_course_student.marksheet_type', 'f')
				    ->select(
				        'adm_tran_marksheet_course_student.student_id',
				        DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name")
				    )
						->groupby('adm_tran_marksheet_course_student.student_id')
				    ->get();

				$this->data['term'] = Terms::where('term_id', $course_student_grade->term_id)->select('term_name')->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $course_student_grade->university_program_id)->select('name','code')->first();
				$this->data['program'] = ProgramModel::where('program_id', $course_student_grade->program_id)->select('name')->first();	

				return view(theme_admin.'.marksheet.student_marksheet_profile', $this->data);
			}	    
	}

	public function finalize_student_marksheet_profile(Request $request, $student_id, $term_id, $university_program_id, $program_id)
	{
		$this->data['back_url'] = url()->previous();
		$marksheets = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
        ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'mcs.mst_course_id')
        ->join('adm_tran_course_student_grade as csg', function($join) {
            $join->on('mcs.university_program_id', '=', 'csg.university_program_id')
                 ->on('mcs.program_id', '=', 'csg.program_id')
                 ->on('mcs.mst_course_id', '=', 'csg.mst_course_id')
								 ->on('mcs.student_id', '=', 'csg.student_id')
								 ->where('csg.is_publish', 'y')
        					->where('csg.process_status', 'f');
        })
        ->where('csg.student_id', $student_id)
				->where('csg.program_id', $program_id)
				->where('csg.university_program_id', $university_program_id)
				->where('csg.term_id', $term_id)
        ->select(
            'mc.name as course_name',
            'mc.is_elective_course as type',
            'mcs.actual_get_score as marks',
            'mcs.course_credits as credit',
            'mcs.name as grade',
            'mcs.grade_point as grade_point',
						'mcs.marksheet_type',
        )
        ->get();

		$this->data['marksheets'] = $marksheets;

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
				$course_student_grade = ActiveCourseStudentGrade::where('student_id', $student_id)->where('university_program_id', $university_program_id)->where('program_id', $program_id)->first();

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
				$this->data['term_id'] = $term_id;
				$this->data['university_program_id'] = $university_program_id;
				$this->data['program_id'] = $program_id;
				$this->data['student'] = User::where('id', $course_student_grade->student_id)
					->select(
						'full_name', 
						'identification_number',
						'user_img', 
						DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"), 
						DB::raw("CONCAT(SUBSTRING(fname, 1, 1), SUBSTRING(lname, 1, 1)) AS student_short_name")
					)->first();

				$selectedStudent = MarksheetCourseStudent::select('university_program_id', 'program_id')->where('student_id', $student_id)->first();

				$this->data['course_students'] = MarksheetCourseStudent::join('users as u', 'u.id', 'adm_tran_marksheet_course_student.student_id')
				    ->where('adm_tran_marksheet_course_student.university_program_id', $selectedStudent->university_program_id)
				    // ->where('adm_tran_marksheet_course_student.term_id', $selectedStudent->term_id)
				    ->where('adm_tran_marksheet_course_student.program_id', $selectedStudent->program_id)
						->where('adm_tran_marksheet_course_student.marksheet_type', 'p')
				    ->select(
				        'adm_tran_marksheet_course_student.student_id',
				        DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name")
				    )
						->groupby('adm_tran_marksheet_course_student.student_id')
				    ->get();

				$this->data['term'] = Terms::where('term_id', $course_student_grade->term_id)->select('term_name')->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $course_student_grade->university_program_id)->select('name', 'code')->first();
				$this->data['program'] = ProgramModel::where('program_id', $course_student_grade->program_id)->select('name')->first();	

				return view(theme_admin.'.marksheet.student_marksheet_profile', $this->data);
			}	    
	}

	public function grade_details(Request $request)
	{
		$returnHTML = view(theme_admin.'.marksheet.grade_details')->render();
		return response()->json(['success' => true, 'html' => $returnHTML]);
	}

	public function marksheet_print(Request $request, $student_id, $term_id, $university_program_id, $program_id)
	{
		$student = MarksheetCourseStudent::where('student_id', $student_id)->first();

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
			->where('csg.program_id', $program_id)
			->where('csg.university_program_id', $university_program_id)
			->where('csg.term_id', $term_id)
			->select(
					't.term_name as name',
					'u.identification_number as roll_no',
					'u.full_name as user_name',
					'mc.course_code as course_code',
					'mc.name as course_name',
					'mcs.course_credits as credit',
					'mcs.grade_point as grade_point',
					'mcs.name as grade',
					'mcs.created_at',
					't.term_name as exam_held_in'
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

	public function bulk_marksheet_print(Request $request, $term_id, $university_program_id, $program_id)
	{
    $selectedStudents = $request->get('selected_students');

    if ($selectedStudents) {
			$studentIds = explode(',', $selectedStudents);

			$students = MarksheetCourseStudent::where('university_program_id', $university_program_id)
				->where('program_id', $program_id)
				->whereIn('student_id', $studentIds)
				->select('student_id', 'program_id', 'university_program_id')
				->groupBy('student_id')
				->get();
    } else {
        $students = MarksheetCourseStudent::where('university_program_id', $university_program_id)
					->where('program_id', $program_id)
					->select('student_id', 'program_id', 'university_program_id')
					->groupBy('student_id')
					->get();
    }

    $final_result = [];

    foreach ($students as $student) {
			$marksheets_result = MarksheetCourseStudent::from('adm_tran_marksheet_course_student as mcs')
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
				->where('mcs.student_id', $student->student_id)
				->where('csg.program_id', $program_id)
				->where('csg.university_program_id', $university_program_id)
				->where('csg.term_id', $term_id)
				->select(
						't.term_name as term_name',
						'u.identification_number as roll_no',
						'u.full_name as user_name',
						'mc.course_code as course_code',
						'mc.name as course_name',
						'mcs.course_credits as credit',
						'mcs.grade_point as grade_point',
						'mcs.name as grade',
						'mcs.created_at',
						't.term_name as exam_held_in'
				)
				->get();

				// dd($marksheets_result);

			$student_info = $marksheets_result->first();

			$total_credits = $marksheets_result->sum('credit');
			$sgp = $marksheets_result->sum(function ($mark) {
				return $mark->credit * $mark->grade_point;
			});
			$sgpa = ($total_credits > 0) ? ($sgp / $total_credits) : 0;

			$gradecardprint = [
				'total_credits' => $total_credits,
				'sgp' => number_format($sgp, 2),
				'sgpa' => number_format($sgpa, 2),
				'cgpa' => 'N/A',
			];

			$final_result[$student->student_id] = [
				'student_info'   => $student_info,
				'marksheets'     => $marksheets_result,
				'gradecardprint' => $gradecardprint,
			];
    }

    $this->data['final_result'] = $final_result;
    $this->data['semester'] = ProgramModel::where('program_id', $program_id)->first();
    $this->data['program'] = UniversityProgramModel::where('university_program_id', $university_program_id)->first();
    $this->data['title'] = __('adminstaticword.Student').' '.__('adminstaticword.Marksheet').' '.__('adminstaticword.Print');
    $this->data['sl_no'] = 1234;

    return view(theme_admin . '.marksheet.bulk_marksheet_print', $this->data);
	}
}
