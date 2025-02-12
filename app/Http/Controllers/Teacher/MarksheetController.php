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

class MarksheetController extends Controller
{

	// public function index(Request $request)
	// {
	// 	$university_program_id = $request->input('university_program_id');
  //   $program_id = $request->input('program_id');
	// 	$students = DB::table('adm_tran_program_student as ats')
	// 			->select([
	// 					'ats.university_program_id',
	// 					'ats.program_id',
	// 					'ats.user_id',
	// 					'ats.client_id',
	// 					'u.full_name',
	// 					'u.identification_number',
	// 					'u.user_img',
	// 					DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"),
	// 					DB::raw("CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name"),
	// 					'ap.name AS program_name'
	// 			])
	// 			->leftJoin('adm_tran_marksheet_ind_student as ams', 'ats.program_student_id', '=', 'ams.program_student_id')
	// 			->leftJoin('users as u', 'ats.user_id', '=', 'u.id')
	// 			->leftJoin('adm_mst_program as ap', 'ats.program_id', '=', 'ap.program_id')
	// 			->where('ats.university_program_id', $university_program_id)
	// 			->where('ats.program_id', $program_id)
	// 			->get();
	
	// 		if ($request->ajax()) {

	// 				return DataTables::of($students)
	// 						->addIndexColumn()
	// 						->addColumn('full_name', function($row) {
	// 								$shortname = strtoupper(substr($row->student_short_name, 0, 2));
	// 								$image_path = default_user_profile_image($shortname, "rounded-circle");
	
	// 								if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
	// 										$image_path = '<img src="'.AWS_PATH_SHOW.'/profile_img/'.$row->user_img.'" alt="Avatar" class="rounded-circle">';
	// 								} else {
	// 										$image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
	// 								}
	
	// 								return '<div class="d-flex align-items-center gap-2">
	// 										<div class="avatar-wrapper">
	// 												<div class="avatar me-2">'.$image_path.'</div>
	// 										</div>
	// 										<div class="d-flex flex-column">
	// 												<div class="fw-semibold text-decoration-none">'.$row->student_name.'</div>
	// 												<small class="text-muted">'.$row->identification_number.'</small>
	// 										</div>
	// 								</div>';
	// 						})
	// 						->addColumn('semester', function($row) {
	// 								return $row->program_name;
	// 						})
	// 						->addColumn('action', function($row) {
	// 							$btn = '';
	// 							$btn .= '<a href="javascript:void(0);" class="btn btn-label-secondary waves-effect" data-action="" data-title="View">
	// 											<i class="ti ti-eye me-1"></i>View
	// 										</a>
	
	// 										<a href="javascript:void(0);" class="btn btn-label-secondary waves-effect" data-action="" data-title="Print">
	// 											<i class="ti ti-printer me-1"></i>Print
	// 										</a>';
	// 							return $btn;
	// 						})
	// 						->rawColumns(['action', 'full_name', 'semester'])
	// 						->make(true);
	// 		}
	
	// 		// Return the view for non-AJAX requests
	// 		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
	// 		$this->data['terms'] = Terms::getActiveCourseRelatedTerms();
	
	// 		return view(view_teacher.'.marksheet.index', $this->data);
	// }
	
	public function index(Request $request)
{
    $university_program_id = $request->input('university_program_id');
    $program_id = $request->input('program_id');
    $students = DB::table('adm_tran_program_student as ats')
            ->select([
                    'ats.university_program_id',
                    'ats.program_id',
                    'ats.user_id',
                    'ats.client_id',
                    'u.full_name',
                    'u.identification_number',
                    'u.user_img',
                    DB::raw("CONCAT(u.fname, ' ', IFNULL(u.mname, ''), ' ', u.lname) AS student_name"),
                    DB::raw("CONCAT(SUBSTRING(u.fname, 1, 1), SUBSTRING(u.lname, 1, 1)) AS student_short_name"),
                    'ap.name AS program_name',
                    'ams.program_student_id' // Include the program_student_id from ams table
            ])
            ->leftJoin('adm_tran_marksheet_ind_student as ams', 'ats.program_student_id', '=', 'ams.program_student_id')
            ->leftJoin('users as u', 'ats.user_id', '=', 'u.id')
            ->leftJoin('adm_mst_program as ap', 'ats.program_id', '=', 'ap.program_id')
            ->where('ats.university_program_id', $university_program_id)
            ->where('ats.program_id', $program_id)
            ->get();

    if ($request->ajax()) {
        return DataTables::of($students)
                ->addIndexColumn()
                ->addColumn('full_name', function($row) {
                    $shortname = strtoupper(substr($row->student_short_name, 0, 2));
                    $image_path = default_user_profile_image($shortname, "rounded-circle");

                    if (!empty($row->user_img) && ImageHelper::file_exists_check('profile_img/'.$row->user_img)) {
                            $image_path = '<img src="'.AWS_PATH_SHOW.'/profile_img/'.$row->user_img.'" alt="Avatar" class="rounded-circle">';
                    } else {
                            $image_path = '<span class="avatar-initial rounded-circle">'.$shortname.'</span>';
                    }

                    return '<div class="d-flex align-items-center gap-2">
                            <div class="avatar-wrapper">
                                    <div class="avatar me-2">'.$image_path.'</div>
                            </div>
                            <div class="d-flex flex-column">
                                    <div class="fw-semibold text-decoration-none">'.$row->student_name.'</div>
                                    <small class="text-muted">'.$row->identification_number.'</small>
                            </div>
                    </div>';
                })
                ->addColumn('semester', function($row) {
                    return $row->program_name;
                })
                ->addColumn('action', function($row) {
									$btn_class = empty($row->program_student_id) ? 'btn-label-secondary' : 'btn-label-primary';
									$btn = '';
							
									if (!empty($row->program_student_id)) {
											$btn .= '<a href="'.route('teacher.grading-certificate.marksheet.student_marksheet_profile', ['program_student_id' => $row->program_student_id]).'" class="btn '.$btn_class.' me-2 waves-effect" data-action="" data-title="View">
																	<i class="ti ti-eye me-1"></i>View
															 </a>';
										} else {
												$btn .= '<a href="javascript:void(0);" class="btn '.$btn_class.' me-2 waves-effect" data-action="" data-title="View">
																		<i class="ti ti-eye me-1"></i>View
																</a>';
										}
								
										$btn .= '<a href="javascript:void(0);" class="btn '.$btn_class.' waves-effect" data-action="" data-title="Print">
																<i class="ti ti-printer me-1"></i>Print
														</a>';
									
										return $btn;
									})
							
                ->rawColumns(['action', 'full_name', 'semester'])
                ->make(true);
    }

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $this->data['terms'] = Terms::getActiveCourseRelatedTerms();

    return view(view_teacher.'.marksheet.index', $this->data);
}



    public function new_marksheet(Request $request){
    	$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
	    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
	    $this->data['terms'] = Terms::getClientTerms();
	    $program_id = ProgramModel::getClientProgram();
	    $this->data['program_id'] = $program_id;
	    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        return view(view_teacher.'.marksheet.new_marksheet', $this->data);
    }
    public function student_list_new_marksheet(Request $request){
    	if($request->ajax())
    	{
    		try
      		{
      			$data = User::get();
      			return DataTables::of($data)
            		->addIndexColumn()
            		->addColumn('student_name', function($row) {
            			$btn = '';
            			$btn .= '<div class="d-flex justify-content-start align-items-center customer-name">
				                  <div class="avatar-wrapper">
				                    <div class="avatar me-2">
				                      <img src="../../../images/default/default_cover_image.png" alt="Avatar" class="rounded-circle">
				                    </div>
				                  </div>
				                  <div class="d-flex flex-column">
				                      <span class="fw-medium">Kabir Sahani</span>
				                    <small class="text-muted text-nowrap">KHD7S6</small></div>
				                </div>';
            			return $btn;
            		})
            		->addColumn('semester', function($row) {
            			$btn = '';
            			$btn .= '<div>Semester I</div>';
            			return $btn;
            		})
            		->addColumn('marksheet', function($row) {
            			$btn = '';
            			$btn .= '<a href="javascript:void(0);" class="btn btn-label-secondary waves-effect" data-action="" data-title="View">
				                  <i class="ti ti-eye me-1"></i>View
				                </a>

				                <a href="javascript:void(0);" class="btn btn-label-secondary waves-effect" data-action="" data-title="Print">
				                  <i class="ti ti-printer me-1"></i>Print
				                </a>';
            			return $btn;
            		})
		            ->rawColumns(['marksheet','student_name','semester'])
		            ->make(true);
      		}
		    catch(Exception $e)
		    {
		      return null;
		    } 
		}
		else
		{
	    	$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
		    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
		    $this->data['terms'] = Terms::getClientTerms();
		    $program_id = ProgramModel::getClientProgram();
		    $this->data['program_id'] = $program_id;
		    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
	        return view(view_teacher.'.marksheet.student_list_new_marksheet', $this->data);
    	}
    }    
		
		public function student_marksheet_profile(Request $request, $program_student_id)
		{
    	if($request->ajax())
			{
				try
					{
						$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
						
						$marksheets = MarksheetCourseStudent::where('program_student_id', $program_student_id)
							->join('courses', 'courses.id', '=', 'adm_tran_marksheet_course_student.course_id')
							->select(
									'courses.title as course_name',
									'courses.is_elective_course as type',
									'adm_tran_marksheet_course_student.actual_get_score as marks',
									'adm_tran_marksheet_course_student.credit_score as credit',
									'adm_tran_marksheet_course_student.name as grade'
							)
							->get();
						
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
					}
				catch(Exception $e)
				{
					return null;
				} 
			}
			else
			{
				$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
				$this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
				$this->data['terms'] = Terms::getClientTerms();
				$program_id = ProgramModel::getClientProgram();
				$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
				$this->data['programStudentId'] = $programStudent->program_student_id;
				// $this->data['user'] = User::where('id', $programStudent->user_id)
				// 				->select('full_name  as student_name', 'identification_number','user_img')
				// 				->first();
				$this->data['user'] = User::where('id', $programStudent->user_id)
				->select(
						'full_name', 
						'user_img', 
						'identification_number',
						DB::raw("CONCAT(fname, ' ', IFNULL(mname, ''), ' ', lname) AS student_name"),
						DB::raw("CONCAT(SUBSTRING(IFNULL(fname, ''), 1, 1), SUBSTRING(IFNULL(lname, ''), 1, 1)) AS short_name")
				)
				->first();
				$this->data['term'] = Terms::where('term_id', $programStudent->term_id)
							->select('term_name')
							->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $programStudent->university_program_id)
							->select('name')
							->first();
				$this->data['program'] = ProgramModel::where('program_id', $programStudent->program_id)
							->select('name')
							->first();
				
				$this->data['program_id'] = $program_id;
				$this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

				return view(view_teacher.'.marksheet.student_marksheet_profile', $this->data);
			}	    
    }

		public function grade_details(Request $request){
			$formHtml = view(view_teacher.'.marksheet.grade_details')->render();
			return \Response::json(['html'=>$formHtml]);
		}
}
