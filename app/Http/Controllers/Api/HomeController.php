<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Client;
use Laravel\Passport\HasApiTokens;
use Laravel\Passport\Token;
use Laravel\Passport\RefreshToken;

//Model
use App\Models\Event;

class HomeController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

	public function getHomeDetails(Request $request)
	{
		try {
			// if(empty($request->user()->id) && $this->client->id != $request->client_id && $this->client->secret != $request->client_secret)
			// {
			// 	return $this->sendError('Invalid Client ID or Secret', 401);
			// }
			$courseDetails = [
				'semester'	=> 'III',
				'course'		=> 'M.Com',
				'year'			=> '2023-24'
			];

			$this->data = [
				'courseDetails' => $courseDetails
			];

			return $this->sendResponse($this->data,'', 'array');
		}   
		catch(Exception $e) {   
				return response()->json('Forbidden', 403);
		}  
	}
}