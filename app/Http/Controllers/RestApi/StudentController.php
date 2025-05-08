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
use App\Models\APIImportHeader;
use App\Models\APIImportDetails;

class StudentController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	public function createStudent(Request $request){
				
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		$lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
		
		try {
					
			if(isset($request_data) && !empty($request_data)){
				$header_data['module_name'] = 'student_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_by'] = $lmsClientUserId;

				$headerID = APIImportHeader::createHeader($header_data);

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
					$import_details[$key]['c84'] = $value['details'];	
					$import_details[$key]['c84'] = $value['details'];			

				}

				//dd($import_details);
				if(isset($import_details) && !empty($import_details)){
					$importDetailsBatchInsert = APIImportDetails::createAPIHeaderDetails($import_details);
				}			
				
				// Validation //
				//$validation_exicution = DB::select('call 	ApiValidation(0,'.$headerID.')');

				$rand_number_is_unique = Str::uuid()->toString();

				$update_id = APIImportDetails::updateRandNuberImportDetails(['headerID' => $headerID, 'updated_by'=>$lms_client_id, 'rand_no'=>$rand_number_is_unique]);
				
				$getActiveDataSet = APIImportDetails::getActiveDataSet(['rand_no' => $rand_number_is_unique]);				

				if(isset($getActiveDataSet) && !empty($getActiveDataSet)){

					foreach($getActiveDataSet as $val){

						$isExist = User::where('identification_number', $indentificationNo)->first();

						$indentificationNo = $val->c8; // c8 = Indentification.						

						if($val->c4 != null && $val->c5  != null){
							$email = $val->c4;
							$personal_email = $val->c5;
						} else if($val->c4 != null && $val->c5  == null){
							$email = $val->c4;
							$personal_email = $val->c4;
						}
						else if($val->c4 == null && $val->c5  != null){
							$email = $val->c5;
							$personal_email = $val->c5;
						}

						$getUniversityProgram = UniversityProgramModel::where(['erp_id' => $val->c19, 'client_id' => $lms_client_id])->first();
						$getTerm = Terms::where(['erp_id' => $val->c18, 'client_id' => $lms_client_id])->first();
						$semester = ProgramModel::where(['erp_id' => $val->c20, 'client_id' => $lms_client_id])->first();

						$getGender = GenderModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->c10])->first();
						$country = DB::table('countries')->where('name', trim($val->c12))->first();
						$state = DB::table('allstates')->where('name', trim($val->c13))->first();
						$city = DB::table('cities')->where('name', trim($val->c14))->first();

						$insertData['fname'] = $val->c1;
						$insertData['mname'] = $val->c2;
						$insertData['lname'] = $val->c3;
						$insertData['full_name'] =  trim( $val->c1.( $val->c2 ? ' '. $val->c2 : '').( $val->c3 ? ' '. $val->c3 : ''));
						$insertData['email'] =  $email;
						$insertData['personal_email'] = $personal_email;
						$insertData['mobile'] = $val->c6;
						$insertData['dob'] = Carbon::createFromFormat('d-m-Y',$val->c7)->format('Y-m-d');
						$insertData['gender_id'] = isset($getGender) && !empty($getGender) ? $getGender->gender_id : null;
						$insertData['identification_number'] = $val->c8;
						$insertData['address'] = $val->c11;
						$insertData['country_id'] = isset($country) && !empty($country) ? $country->country_id : null;
						$insertData['state_id'] = isset($state) && !empty($state) ? $state->id : null;
						$insertData['city_id'] = isset($city) && !empty($city) ? $city->id : null;
						$insertData['pin_code'] = $val->c15;
						$insertData['raddress'] = $val->c11;
						$insertData['rcountry_id'] = isset($country) && !empty($country) ? $country->country_id : null;
						$insertData['rstate_id'] = isset($state) && !empty($state) ? $state->id : null;
						$insertData['rcity_id'] = isset($city) && !empty($city) ? $city->id : null;
						$insertData['rpin_code'] =  $val->c15;
						$insertData['password'] = Hash::make($val->c16);
						$insertData['client_id'] = $lms_client_id;
						$insertData['user_type'] = 's'; 
						$insertData['user_type_mobile'] = 's';
						$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
						$insertData['status'] = 1; 
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;
						$insertData['roll_no'] = $val->c9;

						// Profile Data //
						$profile_data["class_roll_no"] = $val->c21;
						$profile_data["name"] = $insertData['full_name'];
						$profile_data["enrollment_no"] = $insertData['identification_number'];
						$profile_data["rank"] = $val->c22;
						$profile_data["entrance_exam"] = $val->c23;
						$profile_data["registration_no"] = $val->c24;
						$profile_data["university_roll"] = $val->c25;
						$profile_data["lateral_entry"] = $val->c26;;
						$profile_data["caste_name"] = $val->c27;
						$profile_data["pwd"] = $val->c28;
						$profile_data["course_name"] = $val->c29;
						$profile_data["core_subject_name"] = $val->c30;
						$profile_data["semester"] = $semester->name;
						$profile_data["mobile"] = $val->c6;
						$profile_data["email"] = $email;
						$profile_data["class_roll_year"] = $val->c31;
						$profile_data["dob"] = $insertData['dob'];
						$profile_data["fathers_name"] = $val->c32;
						$profile_data["fathers_occupation"] = $val->c33;
						$profile_data["mothers_name"] = $val->c34;
						$profile_data["mothers_occupation"] = $val->c35;
						$profile_data["parents_name"] = $val->c36;
						$profile_data["parents_mobile"] = $val->c37;
						$profile_data["parents_email"] = $val->c38;
						$profile_data["family_income"] = $val->c39;
						$profile_data["gender"] = $val->c40;
						$profile_data["gender_name"] = $getGender->name;
						$profile_data["nationality_name"] = $val->c41;
						$profile_data["aadhar_card_no"] = $val->c42;
						$profile_data["religion_name"] = $val->c43;
						$profile_data["blood_group"] = $val->c44;
						$profile_data["domicle_state_name"] = $val->c45;
						$profile_data["perm_address"] = $val->c46;
						$profile_data["perm_country_name"] = $val->c47;
						$profile_data["perm_state"] = $val->c48;
						$profile_data["perm_district"] = $val->c49;
						$profile_data["perm_ps"] = $val->c50;
						$profile_data["perm_po"] = $val->c51;
						$profile_data["perm_pincode"] = $val->c52;
						$profile_data["mail_as_permanent"] = $val->c53;
						$profile_data["mail_address"] = $val->c54;
						$profile_data["mail_country_name"] = $val->c55;
						$profile_data["mail_state"] = $val->c56;
						$profile_data["mail_district"] = $val->c57;
						$profile_data["mail_po"] = $val->c58;
						$profile_data["mail_ps"] = $val->c59;
						$profile_data["mail_pincode"] = $val->c60;
						$profile_data["breakIn_studies"] = $val->c61;
						$profile_data["breakIn_studies_reason"] = $val->c62;
						$profile_data["makaut_registered"] = $val->c63;
						$profile_data["other_university_name"] = $val->c64;
						$profile_data["course_type"] = $val->c65;
						$profile_data["allotted_branch"] = $val->c66;
						$profile_data["allotted_category"] = $val->c67;
						$profile_data["is_approved"] = $val->c68;
						$profile_data["is_form_submitted"] = $val->c69;
						$profile_data["hs_regn_no"] = $val->c70;
						$profile_data["application_id_1"] = $val->c71;
						$profile_data["total_marks_ug"] = $val->c72;
						$profile_data["total_marks_class_10"] = $val->c73;
						$profile_data["total_marks_class_12"] = $val->c74;
						$profile_data["total_marks_diploma"] = $val->c75;
						$profile_data["marks_obtained_ug"] = $val->c76;
						$profile_data["marks_obtained_class_10"] = $val->c77;
						$profile_data["marks_obtained_class_12"] = $val->c78;
						$profile_data["marks_obtained_diploma"] = $val->c79;
						$profile_data["percentage_ug"] = $val->c80;
						$profile_data["percentage_class_10"] = $val->c81;
						$profile_data["percentage_class_12"] = $val->c82;
						$profile_data["percentage_diploma"] = $val->c83;

						if(isset($isExist) && !empty($isExist)){
							// Update //
							$create_student = $this->updateValidStudent($insertData, $profile_data);

						} else {
							// Insert //
							$create_student = $this->createValidStudent($insertData, $profile_data);

						}
					}
				}
				

				//$create_student = $this->createStudentAPI($validData);

				//dd($create_student);

				



			}	

		}
		catch(Exception $e) {
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}




	}


	function updateValidStudent($data){
		dd($data);
		return $data;
	}

	function createValidStudent($data){
		dd($data);
		return $data;
	}



}