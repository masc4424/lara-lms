<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;
use App\User;
use App\GenderModel;
use Hash;
use Carbon\Carbon;
use App\ModelHasRolesModel;
use App\Country;
use App\State;
use App\City;
use App\Models\ActivityLog;
use App\AcademicStructureUserRoleModel;
use App\Models\Api\UniversityProgramModel;
use App\Terms;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\Models\Api\APIImportHeader;

class StudentController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	public function createStudent(Request $request){
				
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		
		try {				
			if(isset($request_data) && !empty($request_data)){
				$header_data['module_name'] = 'student_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_at'] = $lms_client_id;

				$headerID = APIImportHeader::insertGetId($header_data);

				foreach($request_data as $value){
					
				}

			}	

		}
		catch(Exception $e) {
			DB::rollback();
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}




	}



}