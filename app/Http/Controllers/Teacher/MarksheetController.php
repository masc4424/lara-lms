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
use Illuminate\Support\Facades\Log;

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
                    $btn .= '<a href="javascript:void(0);" class="btn '.$btn_class.' waves-effect" data-action="" data-title="View">
                                <i class="ti ti-eye me-1"></i>View
                            </a>

                            <a href="javascript:void(0);" class="btn '.$btn_class.' waves-effect" data-action="" data-title="Print">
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
    public function student_marksheet_profile(Request $request){
    	if($request->ajax())
    	{
    		try
      		{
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
