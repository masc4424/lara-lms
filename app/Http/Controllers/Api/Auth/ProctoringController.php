<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;  
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Laravel\Passport\Client;
use Laravel\Passport\Token;
use App\User;
use Validator;

class ProctoringController extends BaseController
{
	private $client;

	public function __construct(){
		$this->client = Client::find(2);
	}
    
	public function proctoringResponse(Request $request)
	{ 
		$validator = Validator::make($request->all(), [
			'app_client_id' 		=> 'required',
			'app_client_secret' => 'required',
			'user_id' 					=> 'required',
			'exam_id'						=> 'required'
		]);
		if($validator->fails()) 
		{
			return $this->sendError('Invalid Input', 403);
		}
		else 
		{
			if($this->client->id == $request->app_client_id && $this->client->secret == $request->app_client_secret)
			{
				$user = User::whereId($request->user_id)->first();
				if($user)
				{           
					try{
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
    
}
