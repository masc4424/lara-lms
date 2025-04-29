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
use Hash;
use Carbon\Carbon;
use App\ModelHasRolesModel;
use App\Models\ActivityLog;
use App\AcademicStructureUserRoleModel;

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
			// Example: Create User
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



			// Save role in model_has_roles

			if($request->input('role'))
			{
				/*Assign role*/
				ModelHasRolesModel::insert(['role_id'=>$userData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
				ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
			}
			

			// Save in adm_trn_academic_structure_user_role
			if($insertId)
      {

				ActivityLog::create_activity_log('create', 'User', $insertId);          
				DB::commit();
				$role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
				DB::select("update users set role=".$role_id." where id=".$data->id);
				DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$data->id);

				AcademicStructureUserRoleModel::insert([
						'academic_struct_id' => $academicStructureUserRoleData['academic_struct_id'],
						'academic_group_id' => !empty($academicStructureUserRoleData['academic_group_id']) ? $academicStructureUserRoleData['academic_group_id'] : null,
						'user_id' => $user->id,
						'role_id' => $academicStructureUserRoleData['role_id'],
						'client_id' => $academicStructureUserRoleData['client_id'],
						'created_by' => $academicStructureUserRoleData['created_by'],
				]);
			}

			return response()->json([
				'success' => true,
				'message' => 'User created successfully'
		], 200);

		}
		catch(Exception $e) {
			DB::rollback(); 
			return $this->sendError('Something went wrong: ' . $e->getMessage(), 403);
			
		}

    


	}
}