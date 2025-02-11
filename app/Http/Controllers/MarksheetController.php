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
use DataTables;

class MarksheetController extends Controller
	{
    public function index(Request $request){

    	$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
	    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
	    $this->data['terms'] = Terms::getClientTerms();
	    $program_id = ProgramModel::getClientProgram();
	    $this->data['program_id'] = $program_id;
	    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      return view(theme_admin.'.marksheet.index', $this->data);
    }

    public function new_marksheet(Request $request){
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
																<img src="../../images/default/default_cover_image.png" alt="Avatar" class="rounded-circle">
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
					return view(theme_admin.'.marksheet.new_marksheet', $this->data);
			}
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
				                      <img src="../../images/default/default_cover_image.png" alt="Avatar" class="rounded-circle">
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
            			$btn .= '<a href="'.route('grading-certificate.marksheet.student_marksheet_profile').'" class="btn btn-label-primary waves-effect" data-action="" data-title="View">
				                  <i class="ti ti-eye me-1"></i>View
				                </a>

				                <a href="javascript:void(0);" class="btn btn-label-primary waves-effect" data-action="" data-title="Print">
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
	        return view(theme_admin.'.marksheet.student_list_new_marksheet', $this->data);
    	}
    }  

    public function student_marksheet_profile(Request $request, $program_student_id)
		{
    	if($request->ajax())
			{
				try
					{
						$programStudent = ProgramStudentModel::where('program_student_id', $program_student_id)->first();
						$user = User::where('id', $programStudent->user_id)
									->select('full_name', 'identification_number')->first();

						$data = User::get();
						return DataTables::of($data)
								->addIndexColumn()
								->addColumn('course', function($row) {
									$btn = '';
									$btn .= '<div class="d-flex justify-content-start align-items-center customer-name">
														<div class="d-flex flex-column">
																<span class="fw-medium">Media & Communication 2025-2029</span>
															<small class="text-muted text-nowrap">AU92393</small>
														</div>
													</div>';
									return $btn;
								})
								->addColumn('type', function($row) {
									$btn = '';
									$btn .= '<div>Core</div>';
									return $btn;
								})
								->addColumn('credit', function($row) {
									$btn = '';
									$btn .= '<div>6</div>';
									return $btn;
								})
								->addColumn('marks', function($row) {
									$btn = '';
									$btn .= '<div>92</div>';
									return $btn;
								})
								->addColumn('grade', function($row) {
									$btn = '';
									$btn .= '<div>0</div>';
									return $btn;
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
				$this->data['user'] = User::where('id', $programStudent->user_id)
										->select('full_name  as student_name', 'identification_number','user_img')
										->first();
				$this->data['university_program'] = UniversityProgramModel::where('university_program_id', $programStudent->university_program_id)
							->select('name')
							->first();
				$this->data['program'] = ProgramModel::where('program_id', $programStudent->program_id)
							->select('name')
							->first();
				$this->data['program_id'] = $program_id;
				$this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

				return view(theme_admin.'.marksheet.student_marksheet_profile', $this->data);
			}	    
    }

    public function grade_details(Request $request)
		{
			$returnHTML = view(theme_admin.'.marksheet.grade_details')->render();
    	return response()->json(['success' => true, 'html' => $returnHTML]);
		}
	}
