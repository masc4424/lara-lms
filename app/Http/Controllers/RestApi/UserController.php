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


	public function createStaff(Request $request){
    
		// Get all data
    $Reuestdata = $request->all();
    // Access "user" data
    $userData = $Reuestdata['user'];

    // Access "model_has_roles" data
    $modelHasRolesData = $Reuestdata['model_has_roles'];

    // Access "academic_structure_user_role" data
    $academicStructureUserRoleData = $Reuestdata['academic_structure_user_role'];  
    
		try {
			
			$user = [
					'fname' => $userData['fname'],
					'mname' => $userData['mname'],
					'lname' => $userData['lname'],
					'full_name' => trim($userData['fname'].($userData['mname'] ? ' '.$userData['mname'] : '').($userData['lname'] ? ' '.$userData['lname'] : '')),
					'email' => $userData['email'],
					'mobile' => $userData['mobile'],
					'dob' => Carbon::createFromFormat('d-m-Y', $userData['dob'])->format('Y-m-d'),
					'employee_id' => $userData['employee_id'],
					'gender_id' => $userData['gender_id'],
					'address' => $userData['address'],
					'country_id' => $userData['country_id'],
					'state_id' => $userData['state_id'],
					'city_id' => $userData['city_id'],
					'pin_code' => $userData['pin_code'],
					'raddress' => $userData['raddress'],
					'rcountry_id' => $userData['rcountry_id'],
					'rstate_id' => $userData['rstate_id'],
					'rcity_id' => $userData['rcity_id'],
					'rpin_code' => $userData['rpin_code'],
					'password' => Hash::make($userData['password']),
					'client_id' => $userData['client_id'],
					'user_type' => $userData['user_type'],
					'user_type_mobile' => $userData['user_type_mobile'],
					'academic_struct_id' => $userData['academic_struct_id'],
					'last_login_auth_struct' => $userData['last_login_auth_struct'],
					'last_login_auth_struct_mobile' => $userData['last_login_auth_struct_mobile'],
					'status' => $userData['status'],
					'verified' => $userData['verified'],
					'detail' => $userData['detail'],
					'availability' => $userData['availability'],
			];

			$data = User::create($user);
			$data->save();
			$insertId = $data->id;

			$mail_data = [
				'fname'     => $userData['fname'],
				'email'     => $userData['email'],
				'user_type' => 'staff',
			];



			// Save role in model_has_roles

			if($modelHasRolesData['role_id'])
			{
				/*Assign role*/
				ModelHasRolesModel::insert(['role_id'=>$modelHasRolesData['role_id'],'model_type'=>'App\User','model_id'=>$insertId]);
				ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
			}
			

			// Save in adm_trn_academic_structure_user_role
			if($insertId)
      {
				
				//ActivityLog::create_activity_log('create', 'User', $insertId);          
				DB::commit();
				$role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
				DB::select("update users set role=".$role_id." where id=".$data->id);
				DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$data->id);

				$academicStructureUserData = [
					'academic_struct_id' => $academicStructureUserRoleData['academic_struct_id'],
					'academic_group_id' => !empty($academicStructureUserRoleData['academic_group_id']) ? $academicStructureUserRoleData['academic_group_id'] : null,
					'user_id' => $insertId,
					'role_id' => $role_id,
					'client_id' => $academicStructureUserRoleData['client_id'],
					'created_by' => $insertId // for testing data
				];

				//dd($academicStructureUserData);
				$academic_stc_user_role = AcademicStructureUserRoleModel::create($academicStructureUserData);
        $academic_stc_user_role->save();
				$academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;

				//ActivityLog::create_activity_log('create', 'Academic Structure User Role', $academicStructureUserRoleId);          
        DB::select('call parent_to_child_account_structure('.$insertId.')');

				 // API call to sync user data to central domain start
				 /*$response = User::syncUser($insertData); 
				 if ($response) {
					 User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
				 }*/
				 // API call to sync user data to central domain end


				 //User::sendSingleOnboardEmail($mail_data);

				 return response()->json([
					'success' => true,
					'message' => 'User created successfully'
				], 200);
			} else {
				DB::rollback(); 
				return $this->sendError('Something went wrong: ', 403);
			}

			

		}
		catch(Exception $e) {
			DB::rollback(); 
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
			
		}

    


	}


	public function createStudent(Request $request){
				
		$request_data = $request->all();
		try {

				$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));

				$getGender = GenderModel::where(['client_id' => $lms_client_id, 'erp_id' => $request_data['gender']])->first();
				$country = DB::table('countries')->where('name', trim($request_data['country']))->first();
				$state = DB::table('allstates')->where('name', trim($request_data['state']))->first();
				$city = DB::table('cities')->where('name', trim($request_data['city']))->first();


				if(is_null($getGender)){
					return response()->json([
						'status' => true,
						'message' => 'Gender Not Found'
					], 200);
				}
				

				$getUniversityProgram = UniversityProgramModel::where(['erp_id' => $request_data['program'], 'client_id' => $lms_client_id])->first();
				$getTerm = Terms::where(['erp_id' => $request_data['term'], 'client_id' => $lms_client_id])->first();
				$semester = ProgramModel::where(['erp_id' => $request_data['term_category'], 'client_id' => $lms_client_id])->first();

				if(is_null($getUniversityProgram)){
					return response()->json([
						'status' => false,
						'message' => 'Program Not Found'
					], 200);
				} elseif(is_null($getTerm)){
					return response()->json([
						'status' => false,
						'message' => 'Term Not Found'
					], 200);
				} elseif(is_null($semester)){
					return response()->json([
						'status' => false,
						'message' => 'Semester Not Found'
					], 200);
				}

				$checkIdentificationNo = User::where('identification_number', $request_data['identification_number'])->first();

				if($request_data['email'] != null && $request_data['personal_email']  != null){
					$email = $request_data['email'];
					$personal_email = $request_data['personal_email'];
				} else if($request_data['email'] != null && $request_data['personal_email']  == null){
					$email = $request_data['email'];
					$personal_email = $request_data['email'];
				}
				else if($request_data['email'] == null && $request_data['personal_email']  != null){
					$email = $request_data['personal_email'];
					$personal_email = $request_data['personal_email'];
				}
				

			DB::beginTransaction();

			if(isset($checkIdentificationNo) && !empty($checkIdentificationNo))
			{
			
			

						$rules = [
						'fname' => 'required',
						'lname' => 'required',
						'gender'=> 'required',
						'mobile' => 'required|regex:/[0-9]{9}/',
						'dob'=>'required',
						'identification_number' => 'required',
						'program' => 'required',
						'term_category'=>'required',
						'term'=>'required'
						];

					$validator = Validator::make($request->all(),$rules, []);

					if($request_data['email'] == null && $request_data['personal_email']  == null){
						$validator->after(function ($validator){
							$validator->errors()->add('Email or Personal Email', "Email or Personal Email is required");
						});
					}

					if ($validator->fails()) {
						return response()->json([
								'status' => false,
								'message' => 'Validation failed',
								'errors' => $validator->errors()
						], 422);
					}



					//dd($request_data);
					$insertData['fname'] = $request_data['fname'];
					$insertData['mname'] = $request_data['mname'];
					$insertData['lname'] = $request_data['lname'];
					$insertData['full_name'] =  trim($request_data['fname'].($request_data['mname'] ? ' '.$request_data['mname'] : '').($request_data['lname'] ? ' '.$request_data['lname'] : ''));
					$insertData['email'] = $email;
					$insertData['personal_email'] = $personal_email;
					$insertData['mobile'] = $request_data['mobile'];
					$insertData['dob'] = Carbon::createFromFormat('d-m-Y',$request_data['dob'])->format('Y-m-d');
					$insertData['gender_id'] = isset($getGender) && !empty($getGender) ? $getGender->gender_id : null;
					$insertData['address'] = $request_data['address'];
					$insertData['country_id'] = isset($country) && !empty($country) ? $country->country_id : null;
					$insertData['state_id'] = isset($state) && !empty($state) ? $state->id : null;
					$insertData['city_id'] = isset($city) && !empty($city) ? $city->id : null;
					$insertData['pin_code'] = $request_data['pin_code'];
					$insertData['raddress'] = $request_data['raddress'];
					$insertData['rcountry_id'] = isset($country) && !empty($country) ? $country->country_id : null;
					$insertData['rstate_id'] = isset($state) && !empty($state) ? $state->id : null;
					$insertData['rcity_id'] = isset($city) && !empty($city) ? $city->id : null;
					$insertData['rpin_code'] = $request_data['rpin_code'];
					$insertData['password'] = Hash::make($request_data['password']);
					$insertData['client_id'] = $lms_client_id;
					$insertData['user_type'] = 's'; 
					$insertData['user_type_mobile'] = 's';
					$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
					$insertData['status'] = 1; 
					$insertData['verified'] = 0;
					$insertData['detail'] = $request_data['detail'];

					$data = User::where('identification_number', $request_data['identification_number'])->update($insertData);			
					


					$profile_data["class_roll_no"] = $request_data['class_roll_no'];
					$profile_data["name"] = trim($request_data['fname'].($request_data['mname'] ? ' '.$request_data['mname'] : '').($request_data['lname'] ? ' '.$request_data['lname'] : ''));
					//$profile_data["enrollment_no"] = $request_data['identification_number'];
					$profile_data["rank"] = $request_data['rank'];
					$profile_data["entrance_exam"] = $request_data['entrance_exam'];
					$profile_data["registration_no"] = $request_data['registration_no'];
					$profile_data["university_roll"] = $request_data['university_roll'];
					$profile_data["lateral_entry"] = $request_data['lateral_entry'];
					$profile_data["caste_name"] = $request_data['caste_name'];
					$profile_data["pwd"] = $request_data['pwd'];
					$profile_data["course_name"] = $request_data['course_name'];
					$profile_data["core_subject_name"] = $request_data['core_subject_name'];
					$profile_data["semester"] = $semester->name;
					$profile_data["mobile"] = $request_data['mobile'];
					$profile_data["email"] = $request_data['email'];
					$profile_data["class_roll_year"] = $request_data['class_roll_year'];
					$profile_data["dob"] = Carbon::createFromFormat('d-m-Y',$request_data['dob'])->format('Y-m-d');
					$profile_data["fathers_name"] = $request_data['fathers_name'];
					$profile_data["fathers_occupation"] = $request_data['fathers_occupation'];
					$profile_data["mothers_name"] = $request_data['mothers_name'];
					$profile_data["mothers_occupation"] = $request_data['mothers_occupation'];
					$profile_data["parents_name"] = $request_data['parents_name'];
					$profile_data["parents_mobile"] = $request_data['parents_mobile'];
					$profile_data["parents_email"] = $request_data['parents_email'];
					$profile_data["family_income"] = $request_data['family_income'];
					$profile_data["gender"] = $getGender->name;
					$profile_data["gender_name"] = $getGender->name;
					$profile_data["nationality_name"] = $request_data['nationality_name'];
					$profile_data["aadhar_card_no"] = $request_data['aadhar_card_no'];
					$profile_data["religion_name"] = $request_data['religion_name'];
					$profile_data["blood_group"] = $request_data['blood_group'];
					$profile_data["domicle_state_name"] = $request_data['domicle_state_name'];
					$profile_data["perm_address"] = $request_data['perm_address'];
					$profile_data["perm_country_name"] = $request_data['perm_country_name'];
					$profile_data["perm_state"] = $request_data['perm_state'];
					$profile_data["perm_district"] = $request_data['perm_district'];
					$profile_data["perm_ps"] = $request_data['perm_ps'];
					$profile_data["perm_po"] = $request_data['perm_po'];
					$profile_data["perm_pincode"] = $request_data['perm_pincode'];
					$profile_data["mail_as_permanent"] = $request_data['mail_as_permanent'];
					$profile_data["mail_address"] = $request_data['mail_address'];
					$profile_data["mail_country_name"] = $request_data['mail_country_name'];
					$profile_data["mail_state"] = $request_data['mail_state'];
					$profile_data["mail_district"] = $request_data['mail_district'];
					$profile_data["mail_po"] = $request_data['mail_po'];
					$profile_data["mail_ps"] = $request_data['mail_ps'];
					$profile_data["mail_pincode"] = $request_data['mail_pincode'];
					$profile_data["breakIn_studies"] = $request_data['breakIn_studies'];
					$profile_data["breakIn_studies_reason"] = $request_data['breakIn_studies_reason'];
					$profile_data["makaut_registered"] = $request_data['makaut_registered'];
					$profile_data["other_university_name"] = $request_data['other_university_name'];
					$profile_data["course_type"] = $request_data['course_type'];
					$profile_data["allotted_branch"] = $request_data['allotted_branch'];
					$profile_data["allotted_category"] = $request_data['allotted_category'];
					$profile_data["is_approved"] = $request_data['is_approved'];
					$profile_data["is_form_submitted"] = $request_data['is_form_submitted'];
					$profile_data["hs_regn_no"] = $request_data['hs_regn_no'];
					$profile_data["application_id_1"] = $request_data['application_id_1'];
					$profile_data["total_marks_ug"] = $request_data['total_marks_ug'];
					$profile_data["total_marks_class_10"] = $request_data['total_marks_class_10'];
					$profile_data["total_marks_class_12"] = $request_data['total_marks_class_12'];
					$profile_data["total_marks_diploma"] = $request_data['total_marks_diploma'];
					$profile_data["marks_obtained_ug"] = $request_data['marks_obtained_ug'];
					$profile_data["marks_obtained_class_10"] = $request_data['marks_obtained_class_10'];
					$profile_data["marks_obtained_class_12"] = $request_data['marks_obtained_class_12'];
					$profile_data["marks_obtained_diploma"] = $request_data['marks_obtained_diploma'];
					$profile_data["percentage_ug"] = $request_data['percentage_ug'];
					$profile_data["percentage_class_10"] = $request_data['percentage_class_10'];
					$profile_data["percentage_class_12"] = $request_data['percentage_class_12'];
					$profile_data["percentage_diploma"] = $request_data['percentage_diploma'];
					


					$updateProfile = DB::table('adm_sync_student_profile_data')->where('enrollment_no', $request_data['identification_number'])->update($profile_data);			

					//==========Role=======================//

					/*$lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();
					$system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
					DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
					DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$data->id]);
					$insertId = $data->id;

					
					ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);*/
					$insertId = $checkIdentificationNo->id;

					
					$subinput = array(
						'university_program_id' =>  $getUniversityProgram->university_program_id,
						//'user_id'               =>  $checkIdentificationNo->id,
						'term_id'               =>  $getTerm->term_id,
						'program_id'            =>  $semester->program_id,
						'roll_no'               =>  $request_data['roll_no'],
						'academic_struct_id'    =>  $getUniversityProgram->academic_struct_id,
						'client_id'             =>  $lms_client_id,
						'is_active'             =>  'y',
						'created_by'            =>  $lms_client_id
					);
					$insertProgramId = ProgramStudentModel::where('user_id', $checkIdentificationNo->id)->update($subinput);
					//ActivityLog::create_activity_log('create', 'Program Student', $insertProgramId); 
					
					if($insertId)
					{
						//ActivityLog::create_activity_log('create', 'User', $insertId);          
						DB::commit();
						
						$role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
						

						/*Insert into academic_structure_user_role*/
				
						$academic_stc_user_role_data['academic_struct_id'] = $getUniversityProgram->academic_struct_id;
						$academic_stc_user_role_data['academic_group_id'] = !empty($getUniversityProgram->academic_group_id) ? $getUniversityProgram->academic_group_id : NULL;
						$academic_stc_user_role_data['user_id'] = $insertId;
						$academic_stc_user_role_data['role_id'] = $role_id;
						$academic_stc_user_role_data['client_id'] = 0;
						$academic_stc_user_role_data['created_by'] = $lms_client_id;

						$academic_stc_user_role = AcademicStructureUserRoleModel::where('user_id', $insertId)->update($academic_stc_user_role_data);
						//$academic_stc_user_role->save();
						//$academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
						//ActivityLog::create_activity_logAPI('create', 'Academic Structure User Role', $academicStructureUserRoleId);          
						DB::select('call parent_to_child_account_structure('.$insertId.')');
						$mail_data = [
							'fname'     => $insertData['fname'],
							'email'     => $insertData['email'],
							'user_type' => 'student',
						];

						// API call to sync user data to central domain start
						// $response = User::syncUser($insertData); 
						// if ($response) {
						// 	User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
						// }
						// API call to sync user data to central domain end

						// User::sendSingleOnboardEmail($mail_data);

						return response()->json([
							'false' => true,
							'message' => 'User Updated successfully'
						], 200);
						
					}
					else
					{
						DB::rollback();
						return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
					}


			} 
			else 
			{ // Insert

				$rules = [
					'fname' => 'required',
					'lname' => 'required',
					'gender'=> 'required',
					//'email'=> 'required|email|unique:users',
					'mobile' => 'required|regex:/[0-9]{9}/',
					'dob'=>'required',
					'identification_number' => 'required',
					'program' => 'required',
					'term_category'=>'required',
					'term'=>'required'
				];

				$validator = Validator::make($request->all(),$rules, []);

				if($request_data['email'] == null && $request_data['personal_email']  == null){
					$validator->after(function ($validator){
						$validator->errors()->add('Email or Personal Email', "Email or Personal Email is required");
					});
				}

				if ($validator->fails()) {
					return response()->json([
							'status' => false,
							'message' => 'Validation failed',
							'errors' => $validator->errors()
					], 422);
				}
			
				
				//dd($request_data);
				



				//dd($request_data);
				$insertData['fname'] = $request_data['fname'];
				$insertData['mname'] = $request_data['mname'];
				$insertData['lname'] = $request_data['lname'];
				$insertData['full_name'] =  trim($request_data['fname'].($request_data['mname'] ? ' '.$request_data['mname'] : '').($request_data['lname'] ? ' '.$request_data['lname'] : ''));
				$insertData['email'] = $email;
				$insertData['personal_email'] = $personal_email;
				$insertData['mobile'] = $request_data['mobile'];
				$insertData['dob'] = Carbon::createFromFormat('d-m-Y',$request_data['dob'])->format('Y-m-d');
				$insertData['identification_number'] = $request_data['identification_number'];
				$insertData['gender_id'] = isset($getGender) && !empty($getGender) ? $getGender->gender_id : null;
				$insertData['address'] = $request_data['address'];
				$insertData['country_id'] = isset($country) && !empty($country) ? $country->country_id : null;
				$insertData['state_id'] = isset($state) && !empty($state) ? $state->id : null;
				$insertData['city_id'] = isset($city) && !empty($city) ? $city->id : null;
				$insertData['pin_code'] = $request_data['pin_code'];
				$insertData['raddress'] = $request_data['raddress'];
				$insertData['rcountry_id'] = isset($country) && !empty($country) ? $country->country_id : null;
				$insertData['rstate_id'] = isset($state) && !empty($state) ? $state->id : null;
				$insertData['rcity_id'] = isset($city) && !empty($city) ? $city->id : null;
				$insertData['rpin_code'] = $request_data['rpin_code'];
				$insertData['password'] = Hash::make($request_data['password']);
				$insertData['client_id'] = $lms_client_id;
				$insertData['user_type'] = 's'; 
				$insertData['user_type_mobile'] = 's';
				$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
				$insertData['status'] = 1; 
				$insertData['verified'] = 0;
				$insertData['detail'] = $request_data['detail'];
				$data = User::create($insertData);			
				$data->save();


				$profile_data["class_roll_no"] = $request_data['class_roll_no'];
				$profile_data["name"] = trim($request_data['fname'].($request_data['mname'] ? ' '.$request_data['mname'] : '').($request_data['lname'] ? ' '.$request_data['lname'] : ''));
				$profile_data["enrollment_no"] = $request_data['identification_number'];
				$profile_data["rank"] = $request_data['rank'];
				$profile_data["entrance_exam"] = $request_data['entrance_exam'];
				$profile_data["registration_no"] = $request_data['registration_no'];
				$profile_data["university_roll"] = $request_data['university_roll'];
				$profile_data["lateral_entry"] = $request_data['lateral_entry'];
				$profile_data["caste_name"] = $request_data['caste_name'];
				$profile_data["pwd"] = $request_data['pwd'];
				$profile_data["course_name"] = $request_data['course_name'];
				$profile_data["core_subject_name"] = $request_data['core_subject_name'];
				$profile_data["semester"] = $semester->name;
				$profile_data["mobile"] = $request_data['mobile'];
				$profile_data["email"] = $request_data['email'];
				$profile_data["class_roll_year"] = $request_data['class_roll_year'];
				$profile_data["dob"] = Carbon::createFromFormat('d-m-Y',$request_data['dob'])->format('Y-m-d');
				$profile_data["fathers_name"] = $request_data['fathers_name'];
				$profile_data["fathers_occupation"] = $request_data['fathers_occupation'];
				$profile_data["mothers_name"] = $request_data['mothers_name'];
				$profile_data["mothers_occupation"] = $request_data['mothers_occupation'];
				$profile_data["parents_name"] = $request_data['parents_name'];
				$profile_data["parents_mobile"] = $request_data['parents_mobile'];
				$profile_data["parents_email"] = $request_data['parents_email'];
				$profile_data["family_income"] = $request_data['family_income'];
				$profile_data["gender"] = $getGender->name;
				$profile_data["gender_name"] = $getGender->name;
				$profile_data["nationality_name"] = $request_data['nationality_name'];
				$profile_data["aadhar_card_no"] = $request_data['aadhar_card_no'];
				$profile_data["religion_name"] = $request_data['religion_name'];
				$profile_data["blood_group"] = $request_data['blood_group'];
				$profile_data["domicle_state_name"] = $request_data['domicle_state_name'];
				$profile_data["perm_address"] = $request_data['perm_address'];
				$profile_data["perm_country_name"] = $request_data['perm_country_name'];
				$profile_data["perm_state"] = $request_data['perm_state'];
				$profile_data["perm_district"] = $request_data['perm_district'];
				$profile_data["perm_ps"] = $request_data['perm_ps'];
				$profile_data["perm_po"] = $request_data['perm_po'];
				$profile_data["perm_pincode"] = $request_data['perm_pincode'];
				$profile_data["mail_as_permanent"] = $request_data['mail_as_permanent'];
				$profile_data["mail_address"] = $request_data['mail_address'];
				$profile_data["mail_country_name"] = $request_data['mail_country_name'];
				$profile_data["mail_state"] = $request_data['mail_state'];
				$profile_data["mail_district"] = $request_data['mail_district'];
				$profile_data["mail_po"] = $request_data['mail_po'];
				$profile_data["mail_ps"] = $request_data['mail_ps'];
				$profile_data["mail_pincode"] = $request_data['mail_pincode'];
				$profile_data["breakIn_studies"] = $request_data['breakIn_studies'];
				$profile_data["breakIn_studies_reason"] = $request_data['breakIn_studies_reason'];
				$profile_data["makaut_registered"] = $request_data['makaut_registered'];
				$profile_data["other_university_name"] = $request_data['other_university_name'];
				$profile_data["course_type"] = $request_data['course_type'];
				$profile_data["allotted_branch"] = $request_data['allotted_branch'];
				$profile_data["allotted_category"] = $request_data['allotted_category'];
				$profile_data["is_approved"] = $request_data['is_approved'];
				$profile_data["is_form_submitted"] = $request_data['is_form_submitted'];
				$profile_data["hs_regn_no"] = $request_data['hs_regn_no'];
				$profile_data["application_id_1"] = $request_data['application_id_1'];
				$profile_data["total_marks_ug"] = $request_data['total_marks_ug'];
				$profile_data["total_marks_class_10"] = $request_data['total_marks_class_10'];
				$profile_data["total_marks_class_12"] = $request_data['total_marks_class_12'];
				$profile_data["total_marks_diploma"] = $request_data['total_marks_diploma'];
				$profile_data["marks_obtained_ug"] = $request_data['marks_obtained_ug'];
				$profile_data["marks_obtained_class_10"] = $request_data['marks_obtained_class_10'];
				$profile_data["marks_obtained_class_12"] = $request_data['marks_obtained_class_12'];
				$profile_data["marks_obtained_diploma"] = $request_data['marks_obtained_diploma'];
				$profile_data["percentage_ug"] = $request_data['percentage_ug'];
				$profile_data["percentage_class_10"] = $request_data['percentage_class_10'];
				$profile_data["percentage_class_12"] = $request_data['percentage_class_12'];
				$profile_data["percentage_diploma"] = $request_data['percentage_diploma'];
				


				$insProfile = DB::table('adm_sync_student_profile_data')->insertGetId($profile_data);			

				//==========Role=======================//

				$lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();
				$system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
				DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
				DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$data->id]);
				$insertId = $data->id;

				/*Assign role*/
				ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
				//ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');


				
				$subinput = array(
					'university_program_id' =>  $getUniversityProgram->university_program_id,
					'user_id'               =>  $data->id,
					'term_id'               =>  $getTerm->term_id,
					'program_id'            =>  $semester->program_id,
					'roll_no'               =>  $request_data['roll_no'],
					'academic_struct_id'    =>  $getUniversityProgram->academic_struct_id,
					'client_id'             =>  $lms_client_id,
					'is_active'             =>  'y',
					'created_by'            =>  $lms_client_id
				);
				$insertProgramId = ProgramStudentModel::insertGetId($subinput);
				//ActivityLog::create_activity_log('create', 'Program Student', $insertProgramId); 
				
				if($insertId)
				{
					//ActivityLog::create_activity_log('create', 'User', $insertId);          
					DB::commit();
					

					$role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
					DB::select("update users set role=".$role_id." where id=".$data->id);

					DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$data->id);

					/*Insert into academic_structure_user_role*/
			
					$academic_stc_user_role_data['academic_struct_id'] = $getUniversityProgram->academic_struct_id;
					$academic_stc_user_role_data['academic_group_id'] = !empty($getUniversityProgram->academic_group_id) ? $getUniversityProgram->academic_group_id : NULL;
					$academic_stc_user_role_data['user_id'] = $insertId;
					$academic_stc_user_role_data['role_id'] = $role_id;
					$academic_stc_user_role_data['client_id'] = 0;
					$academic_stc_user_role_data['created_by'] = $lms_client_id;

					$academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
					$academic_stc_user_role->save();
					$academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
					//ActivityLog::create_activity_logAPI('create', 'Academic Structure User Role', $academicStructureUserRoleId);          
					DB::select('call parent_to_child_account_structure('.$insertId.')');
					$mail_data = [
						'fname'     => $insertData['fname'],
						'email'     => $insertData['email'],
						'user_type' => 'student',
					];

					// API call to sync user data to central domain start
					// $response = User::syncUser($insertData); 
					// if ($response) {
					// 	User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
					// }
					// API call to sync user data to central domain end

					// User::sendSingleOnboardEmail($mail_data);

					return response()->json([
						'false' => true,
						'message' => 'User created successfully'
					], 200);
					
				}
				else
				{
					DB::rollback();
					return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
				}


			}

		}
		catch(Exception $e) {
		
			DB::rollback(); 
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
		}





	}




	public function updateStudent(Request $request){
		
		$rules = [
			'fname' => 'required',
			'lname' => 'required',
			'gender'=> 'required',
			'mobile' => 'required|regex:/[0-9]{9}/',
			'dob'=>'required',
			'identification_number' => 'required',
			'program' => 'required',
			'term_category'=>'required',
			'term'=>'required'
		];
		$validator = Validator::make($request->all(), $rules);
		if ($validator->fails()) {
			return response()->json([
					'status' => false,
					'message' => 'Validation failed',
					'errors' => $validator->errors()
			], 422);
		}



		DB::beginTransaction();
    try {
			$request_data = $request->all();
			//dd($request_data);
			$lms_client_id = $this->getLmsClientId($request->header('x-api-key'));

			$getGender = GenderModel::where(['client_id' => $lms_client_id, 'erp_id' => $request_data['gender']])->first();
			$country = DB::table('countries')->where('name', trim($request_data['country']))->first();
			$state = DB::table('allstates')->where('name', trim($request_data['state']))->first();
			$city = DB::table('cities')->where('name', trim($request_data['city']))->first();

			$getUserDetails = User::where('email',  $request_data['email'])->first();


			if(is_null($getGender)){
				return response()->json([
					'status' => true,
					'message' => 'Gender Not Found'
				], 200);
			}

			$checkDuplicateIdentificationNo = User::where('identification_number', $request_data['identification_number'])->count();
			if($checkDuplicateIdentificationNo > 0){
				return response()->json([
					'status' => false,
					'message' => 'Identification No. Already exist!'
				], 200);
			}

			$getUniversityProgram = UniversityProgramModel::where(['erp_id' => $request_data['program'], 'client_id' => $lms_client_id])->first();
			$getTerm = Terms::where(['erp_id' => $request_data['term'], 'client_id' => $lms_client_id])->first();
			$semester = ProgramModel::where(['erp_id' => $request_data['term_category'], 'client_id' => $lms_client_id])->first();

			if(is_null($getUniversityProgram)){
				return response()->json([
					'status' => false,
					'message' => 'Program Not Found'
				], 200);
			} elseif(is_null($getTerm)){
				return response()->json([
					'status' => false,
					'message' => 'Term Not Found'
				], 200);
			} elseif(is_null($semester)){
				return response()->json([
					'status' => false,
					'message' => 'Semester Not Found'
				], 200);
			}



			//dd($request_data);
			$insertData['fname'] = $request_data['fname'];
			$insertData['mname'] = $request_data['mname'];
			$insertData['lname'] = $request_data['lname'];
			$insertData['full_name'] =  trim($request_data['fname'].($request_data['mname'] ? ' '.$request_data['mname'] : '').($request_data['lname'] ? ' '.$request_data['lname'] : ''));
			$insertData['email'] = $request_data['email'];
			$insertData['mobile'] = $request_data['mobile'];
			$insertData['dob'] = Carbon::createFromFormat('d-m-Y',$request_data['dob'])->format('Y-m-d');
			$insertData['identification_number'] = $request_data['identification_number'];
			$insertData['gender_id'] = isset($getGender) && !empty($getGender) ? $getGender->gender_id : null;
			$insertData['address'] = $request_data['address'];
			$insertData['country_id'] = isset($country) && !empty($country) ? $country->country_id : null;
			$insertData['state_id'] = isset($state) && !empty($state) ? $state->id : null;
			$insertData['city_id'] = isset($city) && !empty($city) ? $city->id : null;
			$insertData['pin_code'] = $request_data['pin_code'];
			$insertData['raddress'] = $request_data['raddress'];
			$insertData['rcountry_id'] = isset($country) && !empty($country) ? $country->country_id : null;
			$insertData['rstate_id'] = isset($state) && !empty($state) ? $state->id : null;
			$insertData['rcity_id'] = isset($city) && !empty($city) ? $city->id : null;
			$insertData['rpin_code'] = $request_data['rpin_code'];
			$insertData['password'] = Hash::make($request_data['password']);
			$insertData['client_id'] = $lms_client_id;
			$insertData['user_type'] = 's'; 
			$insertData['user_type_mobile'] = 's';
			$insertData['role']= DB::table('roles')->where('client_id',$lms_client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
			$insertData['status'] = 1; 
			$insertData['verified'] = 0;
			$insertData['detail'] = $request_data['detail'];
			$data = User::create($insertData);			
			$data->save();


			$profile_data["class_roll_no"] = $request_data['class_roll_no'];
			$profile_data["name"] = trim($request_data['fname'].($request_data['mname'] ? ' '.$request_data['mname'] : '').($request_data['lname'] ? ' '.$request_data['lname'] : ''));
			$profile_data["enrollment_no"] = $request_data['identification_number'];
			$profile_data["rank"] = $request_data['rank'];
			$profile_data["entrance_exam"] = $request_data['entrance_exam'];
			$profile_data["registration_no"] = $request_data['registration_no'];
			$profile_data["university_roll"] = $request_data['university_roll'];
			$profile_data["lateral_entry"] = $request_data['lateral_entry'];
			$profile_data["caste_name"] = $request_data['caste_name'];
			$profile_data["pwd"] = $request_data['pwd'];
			$profile_data["course_name"] = $request_data['course_name'];
			$profile_data["core_subject_name"] = $request_data['core_subject_name'];
			$profile_data["semester"] = $semester->name;
			$profile_data["mobile"] = $request_data['mobile'];
			$profile_data["email"] = $request_data['email'];
			$profile_data["class_roll_year"] = $request_data['class_roll_year'];
			$profile_data["dob"] = Carbon::createFromFormat('d-m-Y',$request_data['dob'])->format('Y-m-d');
			$profile_data["fathers_name"] = $request_data['fathers_name'];
			$profile_data["fathers_occupation"] = $request_data['fathers_occupation'];
			$profile_data["mothers_name"] = $request_data['mothers_name'];
			$profile_data["mothers_occupation"] = $request_data['mothers_occupation'];
			$profile_data["parents_name"] = $request_data['parents_name'];
			$profile_data["parents_mobile"] = $request_data['parents_mobile'];
			$profile_data["parents_email"] = $request_data['parents_email'];
			$profile_data["family_income"] = $request_data['family_income'];
			$profile_data["gender"] = $getGender->name;
			$profile_data["gender_name"] = $getGender->name;
			$profile_data["nationality_name"] = $request_data['nationality_name'];
			$profile_data["aadhar_card_no"] = $request_data['aadhar_card_no'];
			$profile_data["religion_name"] = $request_data['religion_name'];
			$profile_data["blood_group"] = $request_data['blood_group'];
			$profile_data["domicle_state_name"] = $request_data['domicle_state_name'];
			$profile_data["perm_address"] = $request_data['perm_address'];
			$profile_data["perm_country_name"] = $request_data['perm_country_name'];
			$profile_data["perm_state"] = $request_data['perm_state'];
			$profile_data["perm_district"] = $request_data['perm_district'];
			$profile_data["perm_ps"] = $request_data['perm_ps'];
			$profile_data["perm_po"] = $request_data['perm_po'];
			$profile_data["perm_pincode"] = $request_data['perm_pincode'];
			$profile_data["mail_as_permanent"] = $request_data['mail_as_permanent'];
			$profile_data["mail_address"] = $request_data['mail_address'];
			$profile_data["mail_country_name"] = $request_data['mail_country_name'];
			$profile_data["mail_state"] = $request_data['mail_state'];
			$profile_data["mail_district"] = $request_data['mail_district'];
			$profile_data["mail_po"] = $request_data['mail_po'];
			$profile_data["mail_ps"] = $request_data['mail_ps'];
			$profile_data["mail_pincode"] = $request_data['mail_pincode'];
			$profile_data["breakIn_studies"] = $request_data['breakIn_studies'];
			$profile_data["breakIn_studies_reason"] = $request_data['breakIn_studies_reason'];
			$profile_data["makaut_registered"] = $request_data['makaut_registered'];
			$profile_data["other_university_name"] = $request_data['other_university_name'];
			$profile_data["course_type"] = $request_data['course_type'];
			$profile_data["allotted_branch"] = $request_data['allotted_branch'];
			$profile_data["allotted_category"] = $request_data['allotted_category'];
			$profile_data["is_approved"] = $request_data['is_approved'];
			$profile_data["is_form_submitted"] = $request_data['is_form_submitted'];
			$profile_data["hs_regn_no"] = $request_data['hs_regn_no'];
			$profile_data["application_id_1"] = $request_data['application_id_1'];
			$profile_data["total_marks_ug"] = $request_data['total_marks_ug'];
			$profile_data["total_marks_class_10"] = $request_data['total_marks_class_10'];
			$profile_data["total_marks_class_12"] = $request_data['total_marks_class_12'];
			$profile_data["total_marks_diploma"] = $request_data['total_marks_diploma'];
			$profile_data["marks_obtained_ug"] = $request_data['marks_obtained_ug'];
			$profile_data["marks_obtained_class_10"] = $request_data['marks_obtained_class_10'];
			$profile_data["marks_obtained_class_12"] = $request_data['marks_obtained_class_12'];
			$profile_data["marks_obtained_diploma"] = $request_data['marks_obtained_diploma'];
			$profile_data["percentage_ug"] = $request_data['percentage_ug'];
			$profile_data["percentage_class_10"] = $request_data['percentage_class_10'];
			$profile_data["percentage_class_12"] = $request_data['percentage_class_12'];
			$profile_data["percentage_diploma"] = $request_data['percentage_diploma'];
			


			$insProfile = DB::table('adm_sync_student_profile_data')->insertGetId($profile_data);			

			//==========Role=======================//

			$lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();
			$system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
			DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
			DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$data->id]);
			$insertId = $data->id;

			/*Assign role*/
			ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
			//ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');


			
			$subinput = array(
				'university_program_id' =>  $getUniversityProgram->university_program_id,
				'user_id'               =>  $data->id,
				'term_id'               =>  $getTerm->term_id,
				'program_id'            =>  $semester->program_id,
				'roll_no'               =>  $request_data['roll_no'],
				'academic_struct_id'    =>  $getUniversityProgram->academic_struct_id,
				'client_id'             =>  $lms_client_id,
				'is_active'             =>  'y',
				'created_by'            =>  $lms_client_id
			);
			$insertProgramId = ProgramStudentModel::insertGetId($subinput);
			//ActivityLog::create_activity_log('create', 'Program Student', $insertProgramId); 
			
			if($insertId)
			{
				//ActivityLog::create_activity_log('create', 'User', $insertId);          
				DB::commit();
				

				$role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
				DB::select("update users set role=".$role_id." where id=".$data->id);

				DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$data->id);

				/*Insert into academic_structure_user_role*/
		
				$academic_stc_user_role_data['academic_struct_id'] = $getUniversityProgram->academic_struct_id;
				$academic_stc_user_role_data['academic_group_id'] = !empty($getUniversityProgram->academic_group_id) ? $getUniversityProgram->academic_group_id : NULL;
				$academic_stc_user_role_data['user_id'] = $insertId;
				$academic_stc_user_role_data['role_id'] = $role_id;
				$academic_stc_user_role_data['client_id'] = 0;
				$academic_stc_user_role_data['created_by'] = $lms_client_id;

				$academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
				$academic_stc_user_role->save();
				$academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
				//ActivityLog::create_activity_logAPI('create', 'Academic Structure User Role', $academicStructureUserRoleId);          
				DB::select('call parent_to_child_account_structure('.$insertId.')');
				$mail_data = [
					'fname'     => $insertData['fname'],
					'email'     => $insertData['email'],
					'user_type' => 'student',
				];

				// API call to sync user data to central domain start
				// $response = User::syncUser($insertData); 
				// if ($response) {
				// 	User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
				// }
				// API call to sync user data to central domain end

				// User::sendSingleOnboardEmail($mail_data);

				return response()->json([
					'false' => true,
					'message' => 'User created successfully'
				], 200);
				
			}
			else
			{
				DB::rollback();
				return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
			}

		}
		catch(Exception $e) {
		
			DB::rollback(); 
			return back();
		}




	}



}