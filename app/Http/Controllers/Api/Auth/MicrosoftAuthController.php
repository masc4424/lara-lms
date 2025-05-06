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
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use App\Mail\ForgetPassword;
use App\User;
use App\ClientModel;
use App\Setting;
use Validator;
use Hash;
use App\Models\ActivityLog;

class MicrosoftAuthController extends BaseController
{
	use IssueTokenTrait;
	private $client;

	public function __construct(){
		$this->client = Client::find(2);
	}

  public function preMSLoginInfo(Request $request)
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
          $response = Http::withToken($request->access_token)->get('https://graph.microsoft.com/v1.0/me');
					$microsoftUser = $response->json();
          if ($response->failed()) {
						return $this->sendError('Invalid access token', 401);
					}
          else {
            $authUser = User::where('email', $microsoftUser['mail'])->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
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
                $authUser = User::where('email', $microsoftUser['mail'])->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','user_type_mobile','email_verified_at','client_id']);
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

	public function mslogin(Request $request)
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
					$response = Http::withToken($request->access_token)->get('https://graph.microsoft.com/v1.0/me');
					$microsoftUser = $response->json();
					//dd($microsoftUser);
					if ($response->failed()) {
						return $this->sendError('Invalid access token', 401);
					} else {
						$authUser = User::where('email', $microsoftUser['mail'])->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','email_verified_at']);
						//dd($authUser);
						if(isset($authUser) && $authUser->status == 0)
						{
							return $this->sendError('Blocked User', 401);
						}
						else
						{
							if(isset($authUser))
							{
								if($authUser->email_verified_at != NULL)
								{
									$request->request->add(['user' => $authUser->toArray()]);
									Token::where('user_id', $authUser->id)->delete();
									RefreshToken::whereNotIn('access_token_id',function($query) {
											$query->select('id as access_token_id')->from('oauth_access_tokens');
									})->delete();
									$access_token = $authUser->createToken('API Token')->accessToken;
									$this->data = [
										'token_type' => 'Bearer',
										'expires_in' => null,
										'access_token' => $access_token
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
