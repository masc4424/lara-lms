<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;
use Carbon\Carbon;
use App\User;
use Hash;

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
	            'dob' => Carbon::createFromFormat('d-m-Y', $request->dob)->format('Y-m-d'),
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
	            'status' => $request->has('status') ? 1 : 0,
	            'verified' => $request->has('verified') ? 1 : 0,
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

}