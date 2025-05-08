<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use Illuminate\Support\Str;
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
use App\Models\Api\APIImportDetails;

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

				foreach($request_data as $key => $value){

					$import_details[$key]['api_import_header_id'] = $headerID;
					$import_details[$key]['c1'] = $value['fname']; // First Name
					$import_details[$key]['c2'] = $value['mname'];
					$import_details[$key]['c3'] = $value['lname'];
					$import_details[$key]['c4'] = $value['email'];
					$import_details[$key]['c5'] = $value['personal_email'];
					$import_details[$key]['c6'] = $value['mobile'];
					$import_details[$key]['c7'] = $value['dob'];
					$import_details[$key]['c8'] = $value['identification_number'];
					$import_details[$key]['c9'] = $value['roll_no'];
					$import_details[$key]['c10'] = $value['gender']; // ERP ID

					$import_details[$key]['c11'] = $value['address'];
					$import_details[$key]['c12'] = $value['country'];
					$import_details[$key]['c13'] = $value['state'];
					$import_details[$key]['c14'] = $value['city'];
					$import_details[$key]['c15'] = $value['pin_code'];
					$import_details[$key]['c16'] = $value['password'];
					$import_details[$key]['c17'] = $value['detail'];
					$import_details[$key]['c18'] = $value['term']; // ERP ID
					$import_details[$key]['c19'] = $value['program']; // ERP ID
					$import_details[$key]['c20'] = $value['term_category']; // ERP ID

					$import_details[$key]['c21'] = $value['class_roll_no'];	
					$import_details[$key]['c22'] = $value['rank'];
					$import_details[$key]['c23'] = $value['entrance_exam'];
					$import_details[$key]['c24'] = $value['registration_no'];
					$import_details[$key]['c25'] = $value['university_roll'];
					$import_details[$key]['c26'] = $value['lateral_entry'];
					$import_details[$key]['c27'] = $value['caste_name'];
					$import_details[$key]['c28'] = $value['pwd'];
					$import_details[$key]['c29'] = $value['course_name'];

					$import_details[$key]['c30'] = $value['core_subject_name'];
					$import_details[$key]['c31'] = $value['class_roll_year'];
					$import_details[$key]['c32'] = $value['fathers_name'];
					$import_details[$key]['c33'] = $value['fathers_occupation'];
					$import_details[$key]['c34'] = $value['mothers_name'];
					$import_details[$key]['c35'] = $value['mothers_occupation'];
					$import_details[$key]['c36'] = $value['parents_name'];
					$import_details[$key]['c37'] = $value['parents_mobile'];
					$import_details[$key]['c38'] = $value['parents_email'];
					$import_details[$key]['c39'] = $value['family_income'];

					$import_details[$key]['c40'] = $value['gender_name'];
					$import_details[$key]['c41'] = $value['nationality_name'];
					$import_details[$key]['c42'] = $value['aadhar_card_no'];
					$import_details[$key]['c43'] = $value['religion_name'];
					$import_details[$key]['c44'] = $value['blood_group'];
					$import_details[$key]['c45'] = $value['domicle_state_name'];
					$import_details[$key]['c46'] = $value['perm_address'];
					$import_details[$key]['c47'] = $value['perm_country_name'];
					$import_details[$key]['c48'] = $value['perm_state'];
					$import_details[$key]['c49'] = $value['perm_district'];

					$import_details[$key]['c50'] = $value['perm_ps'];
					$import_details[$key]['c51'] = $value['perm_po'];
					$import_details[$key]['c52'] = $value['perm_pincode'];
					$import_details[$key]['c53'] = $value['mail_as_permanent'];
					$import_details[$key]['c54'] = $value['mail_address'];
					$import_details[$key]['c55'] = $value['mail_country_name'];
					$import_details[$key]['c56'] = $value['mail_state'];
					$import_details[$key]['c57'] = $value['mail_district'];
					$import_details[$key]['c58'] = $value['mail_po'];
					$import_details[$key]['c59'] = $value['mail_ps'];

					$import_details[$key]['c60'] = $value['mail_pincode'];
					$import_details[$key]['c61'] = $value['breakIn_studies'];
					$import_details[$key]['c62'] = $value['breakIn_studies_reason'];
					$import_details[$key]['c63'] = $value['makaut_registered'];
					$import_details[$key]['c64'] = $value['other_university_name'];
					$import_details[$key]['c65'] = $value['course_type'];
					$import_details[$key]['c66'] = $value['allotted_branch'];
					$import_details[$key]['c67'] = $value['allotted_category'];
					$import_details[$key]['c68'] = $value['is_approved'];
					$import_details[$key]['c69'] = $value['is_form_submitted'];

					$import_details[$key]['c70'] = $value['hs_regn_no'];
					$import_details[$key]['c71'] = $value['application_id_1'];
					$import_details[$key]['c72'] = $value['total_marks_ug'];
					$import_details[$key]['c73'] = $value['total_marks_class_10'];
					$import_details[$key]['c74'] = $value['total_marks_class_12'];
					$import_details[$key]['c75'] = $value['total_marks_diploma'];
					$import_details[$key]['c76'] = $value['marks_obtained_ug'];
					$import_details[$key]['c77'] = $value['marks_obtained_class_10'];
					$import_details[$key]['c78'] = $value['marks_obtained_class_12'];
					$import_details[$key]['c79'] = $value['marks_obtained_diploma'];

					$import_details[$key]['c80'] = $value['percentage_ug'];
					$import_details[$key]['c81'] = $value['percentage_class_10'];
					$import_details[$key]['c82'] = $value['percentage_class_12'];
					$import_details[$key]['c83'] = $value['percentage_diploma'];				

				}
				
				//dd($import_details);
				if(isset($import_details) && !empty($import_details)){
					$importDetailsBatchInsert = APIImportDetails::insert($import_details);
				}		
				
				//dd($importDetailsBatchInsert);
				// Validation //
				//$validation_exicution = DB::select('call 	ApiValidation(0,'.$headerID.')');
				$rand_number_is_unique = Str::uuid()->toString();

  			$update_id = APIImportDetails::where('api_import_header_id',$headerID)->update(['updated_by'=>$lms_client_id,'rand_upload_lock'=>$rand_number_is_unique]);

				$validData = APIImportDetails::where(['api_import_header_id' => $headerID, 'record_status' => 'y'])->get();
				$inValidData = APIImportDetails::where(['api_import_header_id' => $headerID, 'record_status' => 'n'])->get();
				

				$create_student = $this->createStudentAPI($validData);

				dd($create_student);

				



			}	

		}
		catch(Exception $e) {
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}




	}


	function createStudentAPI($data){
		dd($data);
		return $data;
	}



}