<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;

class UserController extends BaseController
{
	protected $data;
  protected $lms_client_id;

	public function __construct()
	{
		$this->data = [];
    $apiKey = $request->header('x-api-key');
    $client = Client::where('secret', $apiKey)->first();
    $this->lms_client_id = $client->lms_client_id;
	} 

  public function syncUserDataToCentralDomain(Request $request)
  {
    try {
			$validator = Validator::make($request->all(), [
				'fname' => 'required',
				'lname' => 'required',
        'email' => 'required|email',
        'mobile' => 'required|regex:/[0-9]{9}/',
        'dob'=>'required',
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		}
  }
}