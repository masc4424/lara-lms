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
use Session;

class StudentController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	public function createStudentAPI(Request $request){
		
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		$lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
		
		try {

			// $validator = Validator::make($request->all(), [
      //   '*.fname'          				=> 'required',
      //   '*.lname'           			=> 'required',
			// 	'*.mobile'           			=> 'required',
			// 	'*.dob'           				=> 'required',
			// 	'*.identification_number' => 'required',
      //   '*.gender'       					=> 'required|exists:adm_mst_gender,erp_id',
      //   '*.term'           				=> 'required|exists:adm_trn_term,erp_id',
      //   '*.program'     					=> 'required|exists:adm_mst_university_program,erp_id',
      //   '*.term_category' 				=> 'required|exists:adm_mst_program,erp_id',
      // ]);
      // if ($validator->fails()) {
      //   return $this->sendError($validator->errors(), 403);
      // }
					
			if(isset($request_data) && !empty($request_data)){
				$header_data['module_name'] = 'student_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_by'] = $lmsClientUserId;

				$headerID = APIImportHeader::createHeader($header_data);

				foreach($request_data as $key => $value){
					//dd($value);

					$import_details[$key]['api_import_header_id'] = $headerID;
					$import_details[$key]['c1'] = isset($value['fname']) && !empty($value['fname']) ? $value['fname'] : null; // First Name
					$import_details[$key]['c2'] = isset($value['mname']) && !empty($value['mname']) ? $value['mname'] : null;
					$import_details[$key]['c3'] = isset($value['lname']) && !empty($value['lname']) ? $value['lname'] : null;
					$import_details[$key]['c4'] = isset($value['email']) && !empty($value['email']) ? $value['email'] : null;
					$import_details[$key]['c5'] = isset($value['personal_email']) && !empty($value['personal_email']) ? $value['personal_email'] : null;
					$import_details[$key]['c6'] = isset($value['mobile']) && !empty($value['mobile']) ? $value['mobile'] : null;
					$import_details[$key]['c7'] = isset($value['dob']) && !empty($value['dob']) ? $value['dob'] : null;
					$import_details[$key]['c8'] = isset($value['identification_number']) && !empty($value['identification_number']) ? $value['identification_number'] : null;
					$import_details[$key]['c9'] = isset($value['enrolment_no']) && !empty($value['enrolment_no']) ? $value['enrolment_no'] : null;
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

					// Profile //

					$import_details[$key]['c46'] = $value['raddress'];
					$import_details[$key]['c47'] = $value['rcountry'];
					$import_details[$key]['c48'] = $value['rstate'];
					$import_details[$key]['c49'] = $value['perm_district'];

					$import_details[$key]['c50'] = $value['perm_ps'];
					$import_details[$key]['c51'] = $value['perm_po'];
					
					$import_details[$key]['c52'] = $value['rpin_code'];

					$import_details[$key]['c53'] = $value['mail_as_permanent'];
					$import_details[$key]['c54'] = $value['address'];
					$import_details[$key]['c55'] = $value['country'];
					$import_details[$key]['c56'] = $value['state'];

					$import_details[$key]['c57'] = $value['mail_district'];
					$import_details[$key]['c58'] = $value['mail_po'];
					$import_details[$key]['c59'] = $value['mail_ps'];

					$import_details[$key]['c60'] = $value['pin_code'];

					// Profile //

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
					$import_details[$key]['c84'] = $value['detail'];

					$import_details[$key]['c85'] = $value['raddress'];
					$import_details[$key]['c86'] = $value['rcountry'];
					$import_details[$key]['c87'] = $value['rstate'];
					$import_details[$key]['c88'] = $value['rcity'];
					$import_details[$key]['c89'] = $value['rpin_code'];


					//$import_details[$key]['is_active'] = 'n';
					//$import_details[$key]['record_status'] = 'y'; // This will be removed after SP issue resolved

				}

				//dd($import_details);
				if(isset($import_details) && !empty($import_details)){
					$importDetailsBatchInsert = APIImportDetails::createAPIHeaderDetails($import_details);
				}			
				
				// Validation //
				$validation_exicution = DB::select('call 	ApiValidation(0,'.$headerID.')');

				$rand_number_is_unique = Str::uuid()->toString();

				$update_id = APIImportDetails::updateTransactionId(['headerID' => $headerID, 'updated_by'=>$lmsClientUserId, 'rand_no'=>$rand_number_is_unique]);
				
				$getActiveDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $rand_number_is_unique]);	

				if(isset($getActiveDataSet) && $getActiveDataSet->isNotEmpty()){
					
					foreach($getActiveDataSet as $val){

						$isExist = User::where('identification_number', $val->c8)->first();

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

						$rcountry = DB::table('countries')->where('name', trim($val->c86))->first();
						$rstate = DB::table('allstates')->where('name', trim($val->c87))->first();
						$rcity = DB::table('cities')->where('name', trim($val->c88))->first();

						$dob = isset($val->c7) && $val->c7 != null ? Carbon::createFromFormat('d-m-Y',$val->c7)->format('Y-m-d') : null;

						$insertData['fname'] = $val->c1;
						$insertData['mname'] = $val->c2;
						$insertData['lname'] = $val->c3;
						$insertData['full_name'] =  trim( $val->c1.( $val->c2 ? ' '. $val->c2 : '').( $val->c3 ? ' '. $val->c3 : ''));
						$insertData['email'] =  $email;
						$insertData['personal_email'] = $personal_email;
						$insertData['mobile'] = $val->c6;
						$insertData['dob'] = $dob;
						$insertData['gender_id'] = isset($getGender) && !empty($getGender) ? $getGender->gender_id : null;
						$insertData['identification_number'] = $val->c8;
						$insertData['address'] = $val->c11;
						$insertData['country_id'] = isset($country) && !empty($country) ? $country->country_id : null;
						$insertData['state_id'] = isset($state) && !empty($state) ? $state->id : null;
						$insertData['city_id'] = isset($city) && !empty($city) ? $city->id : null;
						$insertData['pin_code'] = $val->c15;
						$insertData['raddress'] = $val->c11;
						$insertData['rcountry_id'] = isset($rcountry) && !empty($rcountry) ? $rcountry->country_id : null;
						$insertData['rstate_id'] = isset($rstate) && !empty($rstate) ? $rstate->id : null;
						$insertData['rcity_id'] = isset($rcity) && !empty($rcity) ? $rcity->id : null;
						$insertData['rpin_code'] =  $val->c89;
						$insertData['password'] = Hash::make($val->c16);
						$insertData['client_id'] = $lms_client_id;
						$insertData['user_type'] = 's'; 
						$insertData['user_type_mobile'] = 's';
						$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
						$insertData['status'] = 1;
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;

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
						$profile_data["semester"] = isset($semester->name) && !empty($semester->name) ? $semester->name : null;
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
						$profile_data["gender_name"] = isset($getGender->name) && !empty($getGender->name) ? $getGender->name : null;
						$profile_data["nationality_name"] = $val->c41;
						$profile_data["aadhar_card_no"] = $val->c42;
						$profile_data["religion_name"] = $val->c43;
						$profile_data["blood_group"] = $val->c44;
						$profile_data["domicle_state_name"] = $val->c45;

						$profile_data["perm_address"] = $val->c11;
						$profile_data["perm_country_name"] = isset($country) && !empty($country) ? $country->name : null;
						$profile_data["perm_state"] = isset($state) && !empty($state) ? $state->name : null;
						$profile_data["perm_district"] = $val->c49;
						$profile_data["perm_ps"] = $val->c50;
						$profile_data["perm_po"] = $val->c51;
						$profile_data["perm_pincode"] = $val->c15;

						$profile_data["mail_as_permanent"] = $val->c53;
						$profile_data["mail_address"] = $val->c85;
						$profile_data["mail_country_name"] = isset($rcountry) && !empty($rcountry) ? $rcountry->name : null;
						$profile_data["mail_state"] = isset($rstate) && !empty($rstate) ? $rstate->name : null;
						$profile_data["mail_district"] = $val->c57;
						$profile_data["mail_po"] = $val->c58;
						$profile_data["mail_ps"] = $val->c59;
						$profile_data["mail_pincode"] = $val->c89;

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

						// Program data set //

						$program_student = array(
							'university_program_id' =>  isset($getUniversityProgram->university_program_id) && !empty($getUniversityProgram->university_program_id) ? $getUniversityProgram->university_program_id : null,
							'user_id'               =>  null,
							'term_id'               =>  isset($getTerm->term_id) && !empty($getTerm->term_id) ? $getTerm->term_id : null,
							'program_id'            =>  isset($semester->program_id) && !empty($semester->program_id) ? $semester->program_id : null,
							'roll_no'               =>  $val->c9,
							'academic_struct_id'    =>  isset($getUniversityProgram->academic_struct_id) && !empty($getUniversityProgram->academic_struct_id) ? $getUniversityProgram->academic_struct_id : null,
							'client_id'             =>  $lms_client_id,
							'created_by'            =>  $lmsClientUserId
						);

						$academic_stc_user_role_data['academic_struct_id'] = isset($getUniversityProgram->academic_struct_id) && !empty($getUniversityProgram->academic_struct_id) ? $getUniversityProgram->academic_struct_id : null;
						$academic_stc_user_role_data['academic_group_id'] = isset($getUniversityProgram->academic_group_id) && !empty($getUniversityProgram->academic_group_id) ? $getUniversityProgram->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = null;
						$academic_stc_user_role_data['role_id'] = null;
						$academic_stc_user_role_data['client_id'] = $lms_client_id;
						$academic_stc_user_role_data['created_by'] = $lmsClientUserId;

						$all_data_set['insertData'] = $insertData;
						$all_data_set['program_student'] = $program_student;
						$all_data_set['academic_stc_user_role_data'] = $academic_stc_user_role_data;
						$all_data_set['profile_data'] = $profile_data;

						if(isset($indentificationNo) && $indentificationNo != null){
							//dd($isExist);
							if($isExist){
								// Update //
								$update_student = $this->updateValidStudent($all_data_set);
								if($update_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$create_student = $this->createValidStudent($all_data_set);
								if($create_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							}
						}

					}
					
					$response = APIImportDetails::responseSuccessFailure($rand_number_is_unique);
					return $this->sendResponse($response,'', 'object');
				}else{
					$response = APIImportDetails::responseSuccessFailure($rand_number_is_unique);
					return $this->sendResponse($response,'', 'object');
					//return $this->sendError('Something went wrong: ' . '', 403);
				}
								
			}	

		}
		catch(Exception $e) {
			//dd($e);
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}




	}


	function updateValidStudent($data_set){
		if(!empty($data_set)){
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				
				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$checkIdentificationNo = User::where('identification_number', $insertData['identification_number'])->first();
				//dd($checkIdentificationNo);
				$user_data = User::where('identification_number', $insertData['identification_number'])->update($insertData);	

			if(isset($data_set['program_student']) && !empty($data_set['program_student']) && !empty($data_set['program_student']['term_id']) && !empty($data_set['program_student']['program_id']) && !empty($data_set['program_student']['academic_struct_id']) )
			{
				//dd(333);
				if(isset($data_set['profile_data']) && !empty($data_set['profile_data'])){
					$profile_data = $data_set['profile_data'];
					$updateProfile = DB::table('adm_sync_student_profile_data')->where('enrollment_no', $insertData['identification_number'])->update($profile_data);
				}	

				if(isset($data_set['program_student']) && !empty($data_set['program_student'])){
					$program_student = $data_set['program_student'];
					$program_student['user_id'] = $checkIdentificationNo->id;
					ProgramStudentModel::where('user_id', $checkIdentificationNo->id)->update($program_student);
				}

				$role_id = ModelHasRolesModel::where('model_id', $checkIdentificationNo->id)->first()->role_id;
				//dd($role_id);
				if(isset($data_set['academic_stc_user_role_data']) && !empty($data_set['academic_stc_user_role_data'])){
					$academic_stc_user_role_data = $data_set['academic_stc_user_role_data'];
					$academic_stc_user_role_data['role_id'] = $role_id;
					$academic_stc_user_role_data['user_id'] = $checkIdentificationNo->id;		

					$academic_stc_user_role = AcademicStructureUserRoleModel::where('user_id', $checkIdentificationNo->id)->update($academic_stc_user_role_data);
				}				
				

				DB::commit();
				DB::select('call parent_to_child_account_structure('.$checkIdentificationNo->id.')');

				$response = User::syncUser($checkIdentificationNo->id, $client_id); 
				if ($response) {
					User::where('id', $checkIdentificationNo->id)->update(['sync_to_parent' => 'y']);
				}				
				return true;

			} else {
				DB::rollback();
				return false;
			}

			} else {
				return false;
			}
		} else {
			return false;
		}
	}

	function createValidStudent($data_set){
		if(!empty($data_set)){
			//dd($data_set);
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				
				DB::beginTransaction();

				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$result = User::create($insertData);			
				$result->save();

				$lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();
				$system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
				DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
				DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$result->id]);
				$insertId = $result->id;

				if(isset($data_set['program_student']) && !empty($data_set['program_student']) && !empty($data_set['program_student']['term_id']) && !empty($data_set['program_student']['program_id']) && !empty($data_set['program_student']['academic_struct_id']) )
				{
					
					

					/*Assign role*/
					ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);

					if(isset($data_set['program_student']) && !empty($data_set['program_student'])){
						$program_student = $data_set['program_student'];
						$program_student['user_id'] = $insertId;
						$insertProgramId = ProgramStudentModel::insertGetId($program_student);
					}

					$role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
					DB::select("update users set role=".$role_id." where id=".$result->id);

					DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$result->id);

					/*Insert into academic_structure_user_role*/

					if(isset($data_set['academic_stc_user_role_data']) && !empty($data_set['academic_stc_user_role_data'])){
						$academic_stc_user_role_data = $data_set['academic_stc_user_role_data'];
						$academic_stc_user_role_data['user_id'] = $insertId;
						$academic_stc_user_role_data['role_id'] = $role_id;					

						$academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
						$academic_stc_user_role->save();
						$academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
					}

					if(isset($data_set['profile_data']) && !empty($data_set['profile_data'])){
						$profile_data = $data_set['profile_data'];
						$insProfile = DB::table('adm_sync_student_profile_data')->insertGetId($profile_data);
					}	

					DB::commit();
					DB::select('call parent_to_child_account_structure('.$insertId.')');

					//API call to sync user data to central domain start
					$response = User::syncUser($insertId, $client_id); 
					if ($response) {
						User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
					}
					//API call to sync user data to central domain end
					return true;
				} else {
					DB::rollback();
					return false;
				}					
			} else {
				return false;
			}
		} else {
			return false;
		}
	}



	public function APIImportIndividualData(Request $request)
  {

    if($request->post()) 
    {
			// dd($request->all());

			

      //DB::beginTransaction();
      try {
				$lms_client_id = Auth::user()->client_id;
        $rand_number_is_unique = Str::uuid()->toString();
        $slug = $request->input('slug');
        $student_slug = strtolower(str_replace(' ', '_', $request->input('slug')));
        $headerID = $request->input('api_import_header_id');
				// ===================================================// 

				$rand_number_is_unique = Str::uuid()->toString();

				$update_id = APIImportDetails::updateTransactionIdWithOutAPI(['headerID' => $headerID, 'updated_by'=>$lms_client_id, 'rand_no'=>$rand_number_is_unique]);

				
				
				$getActiveDataSet = APIImportDetails::getSuccessDataSet(['rand_no' => $rand_number_is_unique]);	
				//dd($getActiveDataSet);		

				if(isset($getActiveDataSet) && !empty($getActiveDataSet)){

					foreach($getActiveDataSet as $val){

						$isExist = User::where('identification_number', $val->c8)->first();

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

						$rcountry = DB::table('countries')->where('name', trim($val->c86))->first();
						$rstate = DB::table('allstates')->where('name', trim($val->c87))->first();
						$rcity = DB::table('cities')->where('name', trim($val->c88))->first();

						$insertData['fname'] = $val->c1;
						$insertData['mname'] = $val->c2;
						$insertData['lname'] = $val->c3;
						$insertData['full_name'] =  trim( $val->c1.( $val->c2 ? ' '. $val->c2 : '').( $val->c3 ? ' '. $val->c3 : ''));
						$insertData['email'] =  $email;
						$insertData['personal_email'] = $personal_email;
						$insertData['mobile'] = $val->c6;
						$insertData['dob'] = date('Y-m-d', strtotime($val->c7));
						$insertData['gender_id'] = isset($getGender) && !empty($getGender) ? $getGender->gender_id : null;
						$insertData['identification_number'] = $val->c8;
						$insertData['address'] = $val->c11;
						$insertData['country_id'] = isset($country) && !empty($country) ? $country->country_id : null;
						$insertData['state_id'] = isset($state) && !empty($state) ? $state->id : null;
						$insertData['city_id'] = isset($city) && !empty($city) ? $city->id : null;
						$insertData['pin_code'] = $val->c15;
						$insertData['raddress'] = $val->c11;
						$insertData['rcountry_id'] = isset($rcountry) && !empty($rcountry) ? $rcountry->country_id : null;
						$insertData['rstate_id'] = isset($rstate) && !empty($rstate) ? $rstate->id : null;
						$insertData['rcity_id'] = isset($rcity) && !empty($rcity) ? $rcity->id : null;
						$insertData['rpin_code'] =  $val->c15;
						$insertData['password'] = Hash::make($val->c16);
						$insertData['client_id'] = $lms_client_id;
						$insertData['user_type'] = 's'; 
						$insertData['user_type_mobile'] = 's';
						$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
						$insertData['status'] = 1; 
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;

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
						
						$profile_data["perm_address"] = $val->c11;
						$profile_data["perm_country_name"] = isset($country) && !empty($country) ? $country->name : null;
						$profile_data["perm_state"] = isset($state) && !empty($state) ? $state->name : null;
						$profile_data["perm_district"] = $val->c49;
						$profile_data["perm_ps"] = $val->c50;
						$profile_data["perm_po"] = $val->c51;
						$profile_data["perm_pincode"] = $val->c15;

						$profile_data["mail_as_permanent"] = $val->c53;

						$profile_data["mail_address"] = $val->c85;
						$profile_data["mail_country_name"] = isset($rcountry) && !empty($rcountry) ? $rcountry->name : null;
						$profile_data["mail_state"] = isset($rstate) && !empty($rstate) ? $rstate->name : null;
						$profile_data["mail_district"] = $val->c57;
						$profile_data["mail_po"] = $val->c58;
						$profile_data["mail_ps"] = $val->c59;
						$profile_data["mail_pincode"] = $val->c89;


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

						// Program data set //

						$program_student = array(
							'university_program_id' =>  $getUniversityProgram->university_program_id,
							'user_id'               =>  null,
							'term_id'               =>  $getTerm->term_id,
							'program_id'            =>  $semester->program_id,
							'roll_no'               =>  $val->c9,
							'academic_struct_id'    =>  $getUniversityProgram->academic_struct_id,
							'client_id'             =>  $lms_client_id,
							'is_active'             =>  'y',
							'created_by'            =>  Auth::user()->id
						);

						$academic_stc_user_role_data['academic_struct_id'] = $getUniversityProgram->academic_struct_id;
						$academic_stc_user_role_data['academic_group_id'] = !empty($getUniversityProgram->academic_group_id) ? $getUniversityProgram->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = null;
						$academic_stc_user_role_data['role_id'] = null;
						$academic_stc_user_role_data['client_id'] = $lms_client_id;
						$academic_stc_user_role_data['created_by'] = Auth::user()->id;

						$all_data_set['insertData'] = $insertData;
						$all_data_set['program_student'] = $program_student;
						$all_data_set['academic_stc_user_role_data'] = $academic_stc_user_role_data;
						$all_data_set['profile_data'] = $profile_data;

						if(isset($indentificationNo) && $indentificationNo != null){
							if(isset($isExist) && !empty($isExist)){
								// Update //
								$update_student = $this->updateValidStudent($all_data_set);
								if($update_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$create_student = $this->createValidStudent($all_data_set);
								if($create_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
								}

							}
						}

					}

					//$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'y']);

					//DB::commit();
					Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> 'all '.ucfirst($slug).' List']));
          return redirect()->route('development_mode.api_import');
				}
				else
				{
					return back();
				}

        //=====================================================//

        
      }
      catch(Exception $e) { 
				dd($e);  
        //DB::rollback(); 
        return back();
      }
    }



  }



}