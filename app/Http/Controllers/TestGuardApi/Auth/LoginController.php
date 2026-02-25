<?php

namespace App\Http\Controllers\TestGuardApi\Auth;

use App\Http\Controllers\TestGuardApi\BaseController;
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
use App\Setting;
use Validator;
use Hash;

class LoginController extends BaseController
{
	use IssueTokenTrait;
	private $client;

	public function __construct(){
		$this->client = Client::find(3);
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
					$authUser = DB::table('users')->where('email', $request->emailId)->where('is_deleted', 'n')->first(['id','client_id','fname','mname','lname','full_name','gender_id','mobile','dob','email','password','user_img','user_type','last_login_auth_struct','role','status','created_at']);
					//dd($authUser);
					if(isset($authUser) && $authUser->status == 0)
					{
						return $this->sendError('Blocked User', 401);
					}
					else
					{
						if(isset($authUser))
						{
							DB::select('call parent_to_child_account_structure('.$authUser->id.')');
              $request->request->add([
                'user_details' => $authUser,
              ]);
              Token::where('user_id', $authUser->id)->where('client_id', $this->client->id)->delete();
              RefreshToken::whereNotIn('access_token_id',function($query) {
                  $query->select('id as access_token_id')->from('oauth_access_tokens');
              })->delete();
              return $this->issueToken($request, 'password'); 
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

	public function logoutApi()
	{
		$token = Auth::user()->token();
		$token->revoke();
		$response = ['message' => 'You have been successfully logged out!'];
		return response($response, 200);
	}
    
}
