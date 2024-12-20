<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\UniversityProgramModel;
use App\CommonModel;
use Auth;
use App\ProgramModel;
use App\Terms;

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
    	$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
	    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
	    $this->data['terms'] = Terms::getClientTerms();
	    $program_id = ProgramModel::getClientProgram();
	    $this->data['program_id'] = $program_id;
	    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        return view(theme_admin.'.marksheet.new_marksheet', $this->data);
    }
    public function student_list_new_marksheet(Request $request){
    	$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
	    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
	    $this->data['terms'] = Terms::getClientTerms();
	    $program_id = ProgramModel::getClientProgram();
	    $this->data['program_id'] = $program_id;
	    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        return view(theme_admin.'.marksheet.student_list_new_marksheet', $this->data);
    }    
    public function student_marksheet_profile(Request $request){
    	$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
	    $this->data['title'] = __('adminstaticword.ApplicationCourseForStudent');
	    $this->data['terms'] = Terms::getClientTerms();
	    $program_id = ProgramModel::getClientProgram();
	    $this->data['program_id'] = $program_id;
	    $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
        return view(theme_admin.'.marksheet.student_marksheet_profile', $this->data);
    }
}
