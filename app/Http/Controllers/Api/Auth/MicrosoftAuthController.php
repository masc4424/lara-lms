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
use App\Setting;
use Validator;
use Hash;

class MicrosoftAuthController extends BaseController
{
	use IssueTokenTrait;
	private $client;

	public function __construct(){
		$this->client = Client::find(2);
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
					if ($response->failed()) {
						return $this->sendError('Invalid access token', 401);
					}
					//return $this->sendResponse($microsoftUser,'', 'array');
					//$authUser = User::where('email', $request->emailId)->where('is_deleted', 'n')->first(['id','fname','mname','lname','mobile','dob','email','user_img','created_at','status','email_verified_at']);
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
