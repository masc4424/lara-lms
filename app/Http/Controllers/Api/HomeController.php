<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Passport\Client;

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
		if(!$this->validateAccessToken($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}

		try {
	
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