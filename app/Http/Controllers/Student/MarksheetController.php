<?php


namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\UniversityProgramModel;
use App\CommonModel;
use Auth;
use App\ProgramModel;
use App\Terms;
use App\User;
use DataTables;
use App\SemesterNatureModel;

class MarksheetController extends Controller
{
	public function index(Request $request){

		$parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
		$this->data['semester'] = SemesterNatureModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
		return view(view_student.'.marksheet.index', $this->data);
	}
}
