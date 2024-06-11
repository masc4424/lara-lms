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
						$input_data = [
							'user_id'								=>	$request->user_id,
							'exam_id'								=>	$request->exam_id,
							'profile_image'					=>	$request->profile_image,
							'verification_details'	=>	$request->verification_details,
							'frame_count'						=>	$request->frame_count,
							'time_stamp'						=>	$request->timestamp,
							'human_count'						=>	$request->human_count,
							'head_position'					=>	$request->head_position,
							'iris_position'					=>	$request->iris_position,
							'fps'										=>	$request->fps,
							'conclusion'						=>	$request->conclusion,
							'created_by'						=>	$request->user_id,
							'client_id'							=>	$user->client_id
						];
						$api_response_id = DB::table('proc_tran_api_response')->insertGetId($input_data);
						DB::select("call proctoring_response_opt($request->user_id,$request->exam_id)");
						return $this->sendResponse('','', 'array');
					}
					catch(\Swift_TransportException $e){
						return $this->sendError('Procedure call failed', 400);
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
