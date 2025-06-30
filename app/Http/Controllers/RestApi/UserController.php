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
use App\AcademicStructModel;
use App\Models\Api\UniversityProgramModel;
use App\Terms;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\Models\APIImportHeader;
use App\Models\APIImportDetails;
use Illuminate\Support\Str;
use Session;

class UserController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	// public function __construct()
	// {
	// 	$this->data = [];
  //   $apiKey = $request->header('x-api-key');
  //   $client = Client::where('secret', $apiKey)->first();
  //   $this->lms_client_id = $client->lms_client_id;
	// } 

  public function syncUserDataToCentralDomain(Request $request)
	{
	    $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));

	    try {
	        $validator = Validator::make($request->all(), [
	            'fname' => 'required',
	            'lname' => 'required',
	            'dob' => 'required',
	            'email' => 'required|email',
	            'mobile' => 'required|regex:/^[0-9]{10}$/',
	            'user_type' => 'required|in:s,t,op'
	        ]);

	        if ($validator->fails()) {
	            return $this->sendError('Invalid Input', 403);
	        }

	        $password = str_replace('-','',$request->dob);

	        $userData = [
	            'fname' => $request->fname,
	            'mname' => $request->mname,
	            'lname' => $request->lname,
	            'full_name' => trim($request->fname . ($request->mname ? ' ' . $request->mname : '') . ($request->lname ? ' ' . $request->lname : '')),
	            'mobile' => $request->mobile,
	            'dob' => $request->dob,
	            'gender_id' => $request->gender_id,
	            'address' => $request->address,
	            'country_id' => $request->country_id,
	            'state_id' => $request->state_id,
	            'city_id' => $request->city_id,
	            'pin_code' => $request->pin_code,
	            'raddress' => $request->raddress,
	            'rcountry_id' => $request->rcountry_id,
	            'rstate_id' => $request->rstate_id,
	            'rcity_id' => $request->rcity_id,
	            'rpin_code' => $request->rpin_code,
	            'client_id' => $lmsClientId,
	            'status' => $request->status,
	            'verified' => $request->verified,
	            'detail' => $request->detail,
	            'user_type' => $request->user_type,
	        ];

	        if ($request->user_type == 's') {
	            $userData['identification_number'] = $request->identification_number;
	            $userData['employee_id'] = null;
	        } else {
	            $userData['employee_id'] = $request->employee_id;
	            $userData['identification_number'] = null;
	        }

	        $user = User::where('email', $request->email)->first();
	    
	        if ($user) {
	            // Email exists, update user data
	            $userData['updated_at'] = now();
	            $userData['updated_by'] = auth()->id();
	            
	            $user->update($userData);
	            
	            return response()->json([
	                'success' => true,
	                'message' => 'User data updated successfully'
	            ], 200);
	        } else {
	            // Email doesn't exist, create new user
	            $userData['email'] = $request->email;
	            $userData['password'] = Hash::make($password);
	            $userData['created_at'] = now();
	            $userData['created_by'] = auth()->id();
	            
	            User::create($userData);
	            
	            return response()->json([
	                'success' => true,
	                'message' => 'User created successfully'
	            ], 200);
	        }

	    } catch (Exception $e) {
	        return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
	    }
	}






	public function createTeachers(Request $request){
		
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		$lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
		
		try {


					
			if(isset($request_data) && !empty($request_data)){

				$header_data['module_name'] = 'teacher_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_by'] = $lmsClientUserId;

				$headerID = APIImportHeader::createHeader($header_data);

				foreach($request_data as $key => $value){
					//dd($value);

					$import_details[$key]['api_import_header_id'] = $headerID;
					$import_details[$key]['c1'] = $value['fname']; // First Name
					$import_details[$key]['c2'] = $value['mname'];
					$import_details[$key]['c3'] = $value['lname'];
					$import_details[$key]['c4'] = $value['email'];
					$import_details[$key]['c5'] = $value['personal_email'];
					$import_details[$key]['c6'] = $value['mobile'];
					$import_details[$key]['c7'] = $value['dob'];
					$import_details[$key]['c8'] = $value['employee_id']; // identificatin_no (Teacher/Staff)
					$import_details[$key]['c9'] = $value['user_type'];
					$import_details[$key]['c10'] = $value['gender']; // ERP ID

					$import_details[$key]['c11'] = $value['address'];
					$import_details[$key]['c12'] = $value['country'];
					$import_details[$key]['c13'] = $value['state'];
					$import_details[$key]['c14'] = $value['city'];
					$import_details[$key]['c15'] = $value['pin_code'];
					$import_details[$key]['c16'] = $value['password'];
					$import_details[$key]['c17'] = $value['detail'];

					$import_details[$key]['c17'] = $value['departmentErpID']; // Account Structure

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

						// Email & Personal Email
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

						// $getUniversityProgram = UniversityProgramModel::where(['erp_id' => $val->c19, 'client_id' => $lms_client_id])->first();
						// $getTerm = Terms::where(['erp_id' => $val->c18, 'client_id' => $lms_client_id])->first();
						// $semester = ProgramModel::where(['erp_id' => $val->c20, 'client_id' => $lms_client_id])->first();

						$getGender = GenderModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->c10])->first();
						$country = DB::table('countries')->where('name', trim($val->c12))->first();
						$state = DB::table('allstates')->where('name', trim($val->c13))->first();
						$city = DB::table('cities')->where('name', trim($val->c14))->first();

						$rcountry = DB::table('countries')->where('name', trim($val->c86))->first();
						$rstate = DB::table('allstates')->where('name', trim($val->c87))->first();
						$rcity = DB::table('cities')->where('name', trim($val->c88))->first();

						$dob = isset($val->c7) && $val->c7 != null ? Carbon::createFromFormat('d-m-Y',$val->c7)->format('Y-m-d') : null;
						
						if($value['user_type'] == 't'){
							$role = DB::table('roles')->where('client_id',$lms_client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;
						} else {
							$role = DB::table('roles')->where('client_id',$lms_client_id)->where('is_teacher_spacific', '!=' ,'y')->where('student_specific', '!=' ,'y')->orderBy('id','asc')->first()->id;
						}

						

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
						$insertData['employee_id'] = $val->c8;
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
						$insertData['user_type'] = $val->c9; 
						$insertData['user_type_mobile'] = $val->c9;
						$insertData['role']=  $role;
						$insertData['status'] = 1;
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;
					

						// Account data set //

						if($val->departmentErpID != null){
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->departmentErpID])->first();
						}else{
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'parent_academic_struct_id' => 0])->first();
						}

						
						$academic_stc_user_role_data['academic_struct_id'] = isset($account_data->academic_struct_id) && !empty($account_data->academic_struct_id) ? $account_data->academic_struct_id : null;
						$academic_stc_user_role_data['academic_group_id'] = isset($account_data->academic_group_id) && !empty($account_data->academic_group_id) ? $account_data->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = null;
						$academic_stc_user_role_data['role_id'] = null;
						$academic_stc_user_role_data['client_id'] = $lms_client_id;
						$academic_stc_user_role_data['created_by'] = $lmsClientUserId;

						$all_data_set['insertData'] = $insertData;

						$all_data_set['academic_stc_user_role_data'] = $academic_stc_user_role_data;


						//dd($isExist);
						if(isset($indentificationNo) && $indentificationNo != null){
							if($isExist){
								// Update //
								$update_student = $this->updateValidTeachers($all_data_set);
								if($update_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$create_student = $this->createValidTeachers($all_data_set);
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


	function updateValidTeachers($data_set){
		if(!empty($data_set)){
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				
				DB::beginTransaction();

				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$checkIdentificationNo = User::where('identification_number', $insertData['identification_number'])->first();
				//dd($checkIdentificationNo);
				$user_data = User::where('identification_number', $insertData['identification_number'])->update($insertData);	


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

				$response = User::syncUser($insertData, $client_id); 
				if ($response) {
					User::where('id', $checkIdentificationNo->id)->update(['sync_to_parent' => 'y']);
				}				
				return true;

			
			} else {
				DB::rollback();
				return false;
			}
		} else {
			DB::rollback();
			return false;
		}
	}

	function createValidTeachers($data_set){
		if(!empty($data_set)){
			//dd($data_set);
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				
				DB::beginTransaction();

				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$result = User::create($insertData);			
				$result->save();

				//$lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();
				//$system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
				//DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
				//DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$result->id]);
				$insertId = $result->id;

				/*Assign role*/
				ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);				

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

				DB::commit();
				DB::select('call parent_to_child_account_structure('.$insertId.')');

				//API call to sync user data to central domain start
				$response = User::syncUser($insertData, $client_id); 
				if ($response) {
					User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
				}
				//API call to sync user data to central domain end
				return true;
								
			} else {
				return false;
				DB::rollback();
			}
		} else {
			return false;
			DB::rollback();
		}
	}



	public function APIImportIndividualDataTeacher(Request $request)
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
						$insertData['employee_id'] = $val->c8;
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
						$insertData['user_type'] = 't'; 
						$insertData['user_type_mobile'] = 't';
						$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;
						$insertData['status'] = 1; 
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;


						
						// Account data set //

						if($val->departmentErpID != null){
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->departmentErpID])->first();
						}else{
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'parent_academic_struct_id' => 0])->first();
						}

						$academic_stc_user_role_data['academic_struct_id'] = isset($account_data->academic_struct_id) && !empty($account_data->academic_struct_id) ? $account_data->academic_struct_id : null;
						$academic_stc_user_role_data['academic_group_id'] = isset($account_data->academic_group_id) && !empty($account_data->academic_group_id) ? $account_data->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = null;
						$academic_stc_user_role_data['role_id'] = null;
						$academic_stc_user_role_data['client_id'] = $lms_client_id;
						$academic_stc_user_role_data['created_by'] = Auth::user()->id;

						$all_data_set['insertData'] = $insertData;
						$all_data_set['academic_stc_user_role_data'] = $academic_stc_user_role_data;

						if(isset($indentificationNo) && $indentificationNo != null){
							if(isset($isExist) && !empty($isExist)){
								// Update //
								$update_student = $this->updateValidTeachers($all_data_set);
								if($update_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$create_student = $this->createValidTeachers($all_data_set);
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
				//dd($e);  
        //DB::rollback(); 
        return back();
      }
    }



  }


	// ============ Staff ===========================//
	public function createStaff(Request $request){
		
		$request_data = $request->all();
		$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));
		$lmsClientUserId = $this->getLmsUserId($request->header('x-api-key'));
		
		try {


					
			if(isset($request_data) && !empty($request_data)){

				$header_data['module_name'] = 'staff_api';
				$header_data['status'] = 1;
				$header_data['client_id'] = $lms_client_id;
				$header_data['created_by'] = $lmsClientUserId;

				$headerID = APIImportHeader::createHeader($header_data);

				foreach($request_data as $key => $value){
					//dd($value);

					$import_details[$key]['api_import_header_id'] = $headerID;
					$import_details[$key]['c1'] = $value['fname']; // First Name
					$import_details[$key]['c2'] = $value['mname'];
					$import_details[$key]['c3'] = $value['lname'];
					$import_details[$key]['c4'] = $value['email'];
					$import_details[$key]['c5'] = $value['personal_email'];
					$import_details[$key]['c6'] = $value['mobile'];
					$import_details[$key]['c7'] = $value['dob'];
					$import_details[$key]['c8'] = $value['employee_id']; // identificatin_no (Staff)
					$import_details[$key]['c9'] = $value['user_type'];
					$import_details[$key]['c10'] = $value['gender']; // ERP ID

					$import_details[$key]['c11'] = $value['address'];
					$import_details[$key]['c12'] = $value['country'];
					$import_details[$key]['c13'] = $value['state'];
					$import_details[$key]['c14'] = $value['city'];
					$import_details[$key]['c15'] = $value['pin_code'];
					$import_details[$key]['c16'] = $value['password'];
					$import_details[$key]['c17'] = $value['detail'];

					$import_details[$key]['c17'] = $value['departmentErpID']; // Account Structure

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

						// Email & Personal Email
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

						// $getUniversityProgram = UniversityProgramModel::where(['erp_id' => $val->c19, 'client_id' => $lms_client_id])->first();
						// $getTerm = Terms::where(['erp_id' => $val->c18, 'client_id' => $lms_client_id])->first();
						// $semester = ProgramModel::where(['erp_id' => $val->c20, 'client_id' => $lms_client_id])->first();

						$getGender = GenderModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->c10])->first();
						$country = DB::table('countries')->where('name', trim($val->c12))->first();
						$state = DB::table('allstates')->where('name', trim($val->c13))->first();
						$city = DB::table('cities')->where('name', trim($val->c14))->first();

						$rcountry = DB::table('countries')->where('name', trim($val->c86))->first();
						$rstate = DB::table('allstates')->where('name', trim($val->c87))->first();
						$rcity = DB::table('cities')->where('name', trim($val->c88))->first();

						$dob = isset($val->c7) && $val->c7 != null ? Carbon::createFromFormat('d-m-Y',$val->c7)->format('Y-m-d') : null;
						
						if($value['user_type'] == 't'){
							$role = DB::table('roles')->where('client_id',$lms_client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;
						} else {
							$role = DB::table('roles')->where('client_id',$lms_client_id)->where('is_teacher_spacific', '!=' ,'y')->where('student_specific', '!=' ,'y')->orderBy('id','asc')->first()->id;
						}

						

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
						$insertData['employee_id'] = $val->c8;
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
						$insertData['user_type'] = $val->c9; 
						$insertData['user_type_mobile'] = $val->c9;
						$insertData['role']=  $role;
						$insertData['status'] = 1;
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;
					

						// Account data set //

						if($val->departmentErpID != null){
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->departmentErpID])->first();
						}else{
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'parent_academic_struct_id' => 0])->first();
						}

						
						$academic_stc_user_role_data['academic_struct_id'] = isset($account_data->academic_struct_id) && !empty($account_data->academic_struct_id) ? $account_data->academic_struct_id : null;
						$academic_stc_user_role_data['academic_group_id'] = isset($account_data->academic_group_id) && !empty($account_data->academic_group_id) ? $account_data->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = null;
						$academic_stc_user_role_data['role_id'] = null;
						$academic_stc_user_role_data['client_id'] = $lms_client_id;
						$academic_stc_user_role_data['created_by'] = $lmsClientUserId;

						$all_data_set['insertData'] = $insertData;

						$all_data_set['academic_stc_user_role_data'] = $academic_stc_user_role_data;


						//dd($isExist);
						if(isset($indentificationNo) && $indentificationNo != null){
							if($isExist){
								// Update //
								$update_student = $this->updateValidStaff($all_data_set);
								if($update_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>$lmsClientUserId,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$create_student = $this->createValidStaff($all_data_set);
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


	function updateValidStaff($data_set){
		if(!empty($data_set)){
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				
				DB::beginTransaction();

				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$checkIdentificationNo = User::where('identification_number', $insertData['identification_number'])->first();
				//dd($checkIdentificationNo);
				$user_data = User::where('identification_number', $insertData['identification_number'])->update($insertData);	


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

				$response = User::syncUser($insertData, $client_id); 
				if ($response) {
					User::where('id', $checkIdentificationNo->id)->update(['sync_to_parent' => 'y']);
				}				
				return true;

			
			} else {
				DB::rollback();
				return false;
			}
		} else {
			DB::rollback();
			return false;
		}
	}

	function createValidStaff($data_set){
		if(!empty($data_set)){
			//dd($data_set);
			if(isset($data_set['insertData']) && !empty($data_set['insertData'])){
				
				DB::beginTransaction();

				$insertData = $data_set['insertData'];
				$client_id = $insertData['client_id'];
				$result = User::create($insertData);			
				$result->save();

				//$lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();
				//$system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
				//DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
				//DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$result->id]);
				$insertId = $result->id;

				/*Assign role*/
				ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);				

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

				DB::commit();
				DB::select('call parent_to_child_account_structure('.$insertId.')');

				//API call to sync user data to central domain start
				$response = User::syncUser($insertData, $client_id); 
				if ($response) {
					User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
				}
				//API call to sync user data to central domain end
				return true;
								
			} else {
				return false;
				DB::rollback();
			}
		} else {
			return false;
			DB::rollback();
		}
	}



	public function APIImportIndividualDataStaff(Request $request)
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
						$insertData['employee_id'] = $val->c8;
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
						$insertData['user_type'] = 'op'; 
						$insertData['user_type_mobile'] = 'op';
						$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('is_teacher_spacific', '!=' ,'y')->where('student_specific', '!=' ,'y')->orderBy('id','asc')->first()->id;
						$insertData['status'] = 1; 
						$insertData['verified'] = 0;
						$insertData['detail'] = $val->c17;


						
						// Account data set //

						if($val->departmentErpID != null){
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'erp_id' => $val->departmentErpID])->first();
						}else{
							$account_data = AcademicStructModel::where(['client_id' => $lms_client_id, 'parent_academic_struct_id' => 0])->first();
						}

						$academic_stc_user_role_data['academic_struct_id'] = isset($account_data->academic_struct_id) && !empty($account_data->academic_struct_id) ? $account_data->academic_struct_id : null;
						$academic_stc_user_role_data['academic_group_id'] = isset($account_data->academic_group_id) && !empty($account_data->academic_group_id) ? $account_data->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = null;
						$academic_stc_user_role_data['role_id'] = null;
						$academic_stc_user_role_data['client_id'] = $lms_client_id;
						$academic_stc_user_role_data['created_by'] = Auth::user()->id;

						$all_data_set['insertData'] = $insertData;
						$all_data_set['academic_stc_user_role_data'] = $academic_stc_user_role_data;

						if(isset($indentificationNo) && $indentificationNo != null){
							if(isset($isExist) && !empty($isExist)){
								// Update //
								$update_student = $this->updateValidStaff($all_data_set);
								if($update_student){
									$update_id = APIImportDetails::where('rand_upload_lock',$rand_number_is_unique)->where('record_status','y')->update(['updated_by'=>Auth::User()->id,'is_active' => 'n']);
								}
							} else {
								// Insert //
								$create_student = $this->createValidStaff($all_data_set);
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
				//dd($e);  
        //DB::rollback(); 
        return back();
      }
    }



  }





}