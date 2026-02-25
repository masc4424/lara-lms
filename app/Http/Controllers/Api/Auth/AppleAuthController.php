<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Mail;
use Laravel\Passport\Client;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use App\User;
use App\ClientModel;
use Validator;
use Hash;
use App\Models\ActivityLog;

use Firebase\JWT\JWT;
use Firebase\JWT\JWK;

class AppleAuthController extends BaseController
{
	use IssueTokenTrait;
	private $client;

	public function __construct(){
		$this->client = Client::find(2);
	}

  public function preAppleLoginInfo(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'access_token' => 'required'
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
          $appleToken = $request->access_token;
          // Fetch Apple's public keys (cached or use once)
          $appleKeys = Http::get('https://appleid.apple.com/auth/keys')->json();

          // Step 2: Convert to JWK format
          $jwkKeys = JWK::parseKeySet($appleKeys);
          
          // Decode token
          $decoded = JWT::decode($appleToken, $jwkKeys);

          // $decoded now contains email, sub (user ID), etc.
          $appleUser = (array) $decoded;

          if (!isset($appleUser['email'])) {
						return $this->sendError('Invalid access token', 401);
					}
          else if(isset($appleUser['is_private_email']) && $appleUser['is_private_email'] == true) {
            return $this->sendError("Access Denied. You're signed in with a private Apple email", 403);
          }
          else {
            $authUser = User::where('email', $appleUser['email'])->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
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
                $authUser = User::where('email', $appleUser['email'])->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
                if($authUser->email_verified_at != NULL)
                {
                  $client_info = ClientModel::where('client_id',$authUser->client_id)->first();
                  if($client_info->logo_2  && file_exists(AWS_PATH.'/client_logo/'.$client_info->logo_2)) {
                    $client_logo = url('lms_media/client_logo/'.$client_info->logo_2);
                  } else {
                    $client_logo = NULL;
                  }
                  $this->data = [
                    'lmsClientId'=> $client_info->client_id,
                    'clientName' => $client_info->name,
                    'clientLogo' => $client_logo,
                    'domain'     => $client_info->domain
                  ];
                  /*Activity Log Start*/
                  $logInfo['referral_id'] = $authUser->id;
                  $logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
                  $logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
                  ActivityLog::create_activity_logAPI('User pre microsoft login info', 'Auth', $logInfo, $authUser->id);
                  /*Activity Log End*/
                  
                  return $this->sendResponse($this->data,'', 'array');								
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

	public function applelogin(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'access_token' => 'required'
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
					$appleToken = $request->access_token;
          // Fetch Apple's public keys (cached or use once)
          $appleKeys = Http::get('https://appleid.apple.com/auth/keys')->json();

          // Step 2: Convert to JWK format
          $jwkKeys = JWK::parseKeySet($appleKeys);
          
          // Decode token
          $decoded = JWT::decode($appleToken, $jwkKeys);

          // $decoded now contains email, sub (user ID), etc.
          $appleUser = (array) $decoded;

					if (!isset($appleUser['email'])) {
						return $this->sendError('Invalid access token', 401);
					} 
          else if(isset($appleUser['is_private_email']) && $appleUser['is_private_email'] == true) {
            return $this->sendError("Access Denied. You're signed in with a private Apple email", 403);
          } 
          else {
						$authUser = User::where('email', $appleUser['email'])->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','password','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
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
									Token::where('user_id', $authUser->id)->delete();
									RefreshToken::whereNotIn('access_token_id',function($query) {
											$query->select('id as access_token_id')->from('oauth_access_tokens');
									})->delete();
									$access_token = $authUser->createToken('API Token')->accessToken;
                  $user_type_mobile = $authUser->user_type_mobile != NULL ? $authUser->user_type_mobile : 's';
									$this->data = [
										'token_type' => 'Bearer',
										'expires_in' => null,
										'access_token' => $access_token,
                    'lmsClientId' => $authUser->client_id,
                    'domain' => $client_info->domain,
                    'ums_domain' => $client_info->ums_domain,
                    'webSecretKey' => $client_info->web_secret_key,
                    'userType' => USER_TYPE[$user_type_mobile],
                    'passwordHash' => $authUser->password,
                    'role' => $role,
                    'AIFaceAttendance' => $ai_attendance_status
									];
									/*Activity Log Start*/
									$logInfo['referral_id'] = $authUser->id;
									$logInfo['ip'] = $request->has('ip') ? $request->ip : NULL;
									$logInfo['user_agent'] = $request->has('user_agent') ? $request->user_agent : NULL;
									ActivityLog::create_activity_logAPI('User microsoft login', 'Auth', $logInfo, $authUser->id);
									/*Activity Log End*/
									return $this->sendResponse($this->data,'', 'array'); 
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

}
