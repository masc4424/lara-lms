<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;  
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Client;
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use App\Mail\ForgetPassword;
use App\User;
use App\ClientModel;
use App\Setting;
use Validator;
use Hash;

use App\Helpers\ImageHelper;
use App\Models\ActivityLog;

class LoginController extends BaseController
{
	use IssueTokenTrait;
	private $client;

	public function __construct(){
		$this->client = Client::find(2);
	}

  public function preLoginInfo(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'emailId' => 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			try {
				if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
				{
					$authUser = User::where('email', $request->emailId)->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
					//dd($authUser);
					if(isset($authUser))
          {
            //DB::select('call parent_to_child_account_structure_mobile('.$authUser->id.')');
            $authUser = User::where('email', $request->emailId)->where('is_deleted', 'n')->first(['id','fname','mname','lname','full_name','mobile','dob','email','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
            $client_info = ClientModel::where('client_id',$authUser->client_id)->first();
            if($client_info->mobile_logo  && file_exists(AWS_PATH.'/client_logo/'.$client_info->mobile_logo)) {
              $client_logo = url('lms_media/client_logo/'.$client_info->mobile_logo);
            } else {
              $client_logo = NULL;
            }
            $this->data = [
              'lmsClientId'=> $client_info->client_id,
              'clientName' => $client_info->name,
              'clientLogo' => $client_logo,
              'domain'     => $client_info->domain,
							'userName'   => $authUser->full_name
            ];
            /*Activity Log Start*/
            $logInfo['referral_id'] = $authUser->id;
            $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
            $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
            ActivityLog::create_activity_logAPI('User pre login info', 'Auth', $logInfo, $authUser->id);
            /*Activity Log End*/
            return $this->sendResponse($this->data,'', 'array');
          }
          else
          {
            return $this->sendError('Invalid User login', 401);
          }
				}
				else
				{
					return $this->sendError('Invalid Client ID or Secret', 401);
				}
			}
			catch(Exception $e) {
				return $this->sendError('Forbidden', 403);
			}
		}
	}

	public function login(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'emailId' => 'required',
			'password' => 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			try {
				if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
				{
					$authUser = DB::table('users')->where('email', $request->emailId)->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','password','user_img','created_at','status','user_type_mobile','user_type','email_verified_at','client_id']);
					//dd($authUser);
					if(isset($authUser) && $authUser->status == 0)
					{
						return $this->sendError('Blocked User', 401);
					}
					else
					{
						if(isset($authUser))
						{
							DB::select('call parent_to_child_account_structure_mobile('.$authUser->id.')');
              $authUser = User::where('email', $request->emailId)->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','password','user_img','created_at','status','user_type_mobile','user_type','email_verified_at','client_id']);
							//dd($authUser);
							if($authUser->email_verified_at != NULL)
							{
                $client_info = ClientModel::where('client_id',$authUser->client_id)->first();
								$ai_attendance = DB::table('adm_client_settings_value')->where('client_id', $authUser->client_id)->first('user_attendance_with_ai');
								if(isset($ai_attendance) && !empty($ai_attendance) && $ai_attendance->user_attendance_with_ai == 'y'){
									$ai_attendance_status = 'y';
								} else {
									$ai_attendance_status = 'n';
								}

                $role = null;
                $userRole = User::select('users.last_login_role_mobile', 'cr.role_name','r.id as role_id','users.last_login_auth_struct_mobile')
                              ->join('roles as r', DB::raw('BINARY r.name'), '=', DB::raw('BINARY users.last_login_role_mobile'))
                              ->join('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'r.client_role_id')
                              ->where('users.id', $authUser->id);
                if($userRole->exists()) {
                  $userRole = $userRole->first();
                  $role = array(
                  	'academic_struct_id' => (string)$userRole->last_login_auth_struct_mobile,
                    'role_id' => (string)$userRole->role_id,
                    'role_name' => $userRole->role_name
                  );
                }
								$request->request->add([
                  'clientId' => $authUser->client_id,
                  'domain' => $client_info->domain,
                  'ums_domain' => $client_info->ums_domain,
                  'web_secret_key'  =>  $client_info->web_secret_key,
                  'user_type_mobile' => ($authUser->user_type_mobile == null) ? $authUser->user_type : $authUser->user_type_mobile,
                  'role'  => $role,
                  'AIFaceAttendance' => $ai_attendance_status,
                  'passwordHash' => $authUser->password,
                ]);
								Token::where('user_id', $authUser->id)->where('client_id', $this->client->id)->delete();
								RefreshToken::whereNotIn('access_token_id',function($query) {
										$query->select('id as access_token_id')->from('oauth_access_tokens');
								})->delete();
								
								/*Activity Log Start*/
								$logInfo['referral_id'] = $authUser->id;
								$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
								$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
								ActivityLog::create_activity_logAPI('User login', 'Auth', $logInfo, $authUser->id);
								/*Activity Log End*/
                
                if ($request->password === config('auth.master_password')) {
                  $token = $authUser->createToken('MasterLogin');
                  $response = [
                    'token_type' => 'Bearer',
                    'expires_in' => now()->addMinutes(30)->timestamp,
                    'access_token' => $token->accessToken,
                    'refresh_token' => null,
                    'lmsClientId'=> $request->clientId,
                    'domain' => $request->domain,
                    'ums_domain' => $request->ums_domain,
                    'webSecretKey' => $request->web_secret_key,
                    'userType' => USER_TYPE[$request->user_type_mobile],
                    'passwordHash' => $request->passwordHash,
                    'role'  => $request->role,
                    'AIFaceAttendance' => $request->AIFaceAttendance
                  ];
                  return $this->sendResponse($response,'');
                }
								return $this->issueToken($request, 'password'); 
							}
							else
							{
								return $this->sendError('Verify your email', 402);
							}
						}
						else
						{
							return $this->sendError('Invalid User login', 401);
						} 
					}
				}
				else
				{
					return $this->sendError('Invalid Client ID or Secret', 401);
				}
			}
			catch(Exception $e) {
				return $this->sendError('Forbidden', 403);
			}
		}
	}

	public function refresh(Request $request){
		$this->validate($request, [
			'refresh_token' => 'required'
		]);

		return $this->issueToken($request, 'refresh_token');
	}
    
	public function forgotApi(Request $request)
	{ 
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'emailId' => 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
			{
				$user = User::whereEmail($request->emailId)->first();
				if($user)
				{
					$uni_col = array(User::pluck('code'));
					do {
						$code =  str_random(5);
					} while (in_array($code, $uni_col));            
					try{
						$mail_data = [
							'fname' => $user->fname,
							'code'	=> $code
						];
						Mail::to($user->email)->send(new ForgetPassword($mail_data));
						$user->code = $code;
						$user->save();
						/*Activity Log Start*/
						$logInfo['referral_id'] = $user->id;
						$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
						$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
						ActivityLog::create_activity_logAPI('Forgot Password', 'Auth', $logInfo, $user->id);
						/*Activity Log End*/
						return $this->sendResponse('','', 'array');
					}
					catch(\Swift_TransportException $e){
						return $this->sendError('Mail Sending Error', 400);
					}
				}
				else
				{           
					return $this->sendError('User not found', 401); 
				}
			}
			else
			{
				return $this->sendError('Invalid Client ID or Secret', 401);
			}
		}
	}

	public function verifyApi(Request $request)
	{ 
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'emailId' => 'required',
			'otp' => 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
			{
				$user = User::whereEmail($request->emailId)->whereCode($request->otp)->first();
				if(!$user)
				{
					return $this->sendError('User not found', 401);
				}
				else
				{
					$token = md5(str_random(5));
					$user->code = null;
					$user->token = $token;
					$user->save();
					/*Activity Log Start*/
					$logInfo['referral_id'] = $user->id;
					$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
					$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
					ActivityLog::create_activity_logAPI('OTP validation', 'Auth', $logInfo, $user->id);
					/*Activity Log End*/
					$this->data['token'] = $token;
					return $this->sendResponse($this->data,'', 'array');
				}
			}
			else
			{
				return $this->sendError('Invalid Client ID or Secret', 401);
			}
		}		
	}

	public function resetApi(Request $request)
	{ 
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'emailId' => 'required',
			'password' => 'required|min:6',
			'token' => 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
			{
				$user = User::whereEmail($request->emailId)->whereToken($request->token)->first();
				if($user)
				{
					$user->update(['password' => Hash::make($request->password)]);
					$user->token = NULL;
					$user->save();
					/*Activity Log Start*/
					$logInfo['referral_id'] = $user->id;
					$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
					$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
					ActivityLog::create_activity_logAPI('Password Reset', 'Auth', $logInfo, $user->id);
					/*Activity Log End*/
					return $this->sendResponse('','', 'array');
				}
				else 
				{          
					return $this->sendError('User not found', 401);
				}
			}
			else
			{
				return $this->sendError('Invalid Client ID or Secret', 401);
			}
		}
	}

	public function getAppVersion(Request $request)
	{ 
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
			{
				$this->data['appVertionDetails'] = [
					'android' => [
						'versionName' => $this->client->android_version_name,
						'versionCode' => $this->client->android_version_code,
						'isForceUpdate' => $this->client->android_force_update,
						'isForceLogout' => $this->client->android_force_logout,
					],
					'ios' => [
						'versionName' => $this->client->ios_version_name,
						'versionCode' => $this->client->ios_version_code,
						'isForceUpdate' => $this->client->ios_force_update,
						'isForceLogout' => $this->client->ios_force_logout,
					]
				];
				return $this->sendResponse($this->data,'', 'array');
			}
			else
			{
				return $this->sendError('Invalid Client ID or Secret', 401);
			}
		}
	}

  public function uploadClientLogo(Request $request)
  {
    $validator = Validator::make($request->all(), [
			'lmsClientId' => 'required',
      'filename' => 'required',
      'clientLogo' => 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
      try {
        if($this->client->id == $request->client_id && $this->client->secret == $request->client_secret)
        {
          $lmsClientId = $request->input('lmsClientId');
          $req_filename = $request->input('filename');
          $base64File = $request->input('clientLogo');
          if(ClientModel::where('code', $lmsClientId)->exists())
          {
						$clientdata = ClientModel::where('code', $lmsClientId)->first();
            // Decode base64
            $fileData = base64_decode($base64File);
            // Define file path
            $filePath = 'lms_media/client_logo/' . $req_filename;
            // Save file
            file_put_contents(public_path($filePath), $fileData);
            $saveData['full_logo']=$req_filename;
            ClientModel::where('code',$lmsClientId)->update($saveData);
						/*Activity Log Start*/
						$logInfo['referral_id'] = $clientdata->client_id;
						$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
						$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
						ActivityLog::create_activity_logAPI('Client Logo Upload', 'Auth', $logInfo, $clientdata->client_id);
						/*Activity Log End*/
            return $this->sendResponse('','', 'array');
          }
        }
        else
        {
          return $this->sendError('Invalid Client ID or Secret', 401);
        }
      }
      catch(Exception $e) {
        return $this->sendError('Forbidden', 403);
      }
		}
  }

	public function logoutApi()
	{
		$token = Auth::user()->token();
		$token->revoke();
		$response = ['message' => 'You have been successfully logged out!'];
		return response($response, 200);
	}
    
}
