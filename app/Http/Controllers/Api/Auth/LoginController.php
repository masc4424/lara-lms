<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;  
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Client;
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;
use App\User;
use Mail;
use Validator;
use Hash;

class LoginController extends BaseController
{
	use IssueTokenTrait;
	private $client;

	public function __construct(){
		$this->client = Client::find(2);
	}

	public function login(Request $request)
	{
		$validator = Validator::make($request->all(), [
			'client_id' => 'required',
			'client_secret' => 'required',
			'email' => 'required',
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
					$authUser = User::where('email', $request->email)->where('is_deleted', 'n')->first(['id','full_name','mobile','dob','email','user_img','created_at','status','email_verified_at']);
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
		$user = User::whereEmail($request->email)->first();
		if($user)
		{
			$uni_col = array(User::pluck('code'));
			do {
				$code = str_random(5);
			} while (in_array($code, $uni_col));            
			try{
					$config = Setting::findOrFail(1);
					$logo = $config->logo;
					$email = $config->wel_email;
					$company = $config->project_title;
					Mail::send('forgotemail', ['code' => $code, 'logo' => $logo, 'company'=>$company], function($message) use ($user, $email) {
							$message->from($email)->to($user->email)->subject('Reset Password Code');
					});
					$user->code = $code;
					$user->save();
					return response()->json('ok', 200);
			}
			catch(\Swift_TransportException $e){
					return response()->json('Mail Sending Error', 400);
			}
		}
		else{          
				return response()->json('user not found', 401);  
		}
	}

	public function verifyApi(Request $request)
	{ 
		if( ! $request->code || ! $request->email)
		{
				return response()->json('email and code required', 449);
		}

		$user = User::whereEmail($request->email)->whereCode($request->code)->first();

		if( ! $user)
		{            
				return response()->json('not found', 401);
		}
		else
		{
			$user->code = null;
			$user->save();
			return response()->json('ok', 200);
		}
	}

	public function resetApi(Request $request)
	{ 

			$validator = Validator::make($request->all(), [
					'password' => 'required|confirmed|min:6',
			]);

			$user = User::whereEmail($request->email)->first();

			if($user){

					$user->update(['password' => bcrypt($request->password)]);

					$user->save(); 
					
					return response()->json('ok', 200);
			}
			else{          
					return response()->json('not found', 401);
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
