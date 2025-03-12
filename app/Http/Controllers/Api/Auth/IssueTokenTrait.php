<?php 

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

trait IssueTokenTrait{

	public function issueToken(Request $request, $grantType, $scope = "*")
	{
		$params = [
			'grant_type' => $grantType,
			'client_id' => $this->client->id,
			'client_secret' => $this->client->secret, 
			'username' => $request->emailId, 		
			'scope' => $scope
		];
		$request->request->add($params);
		$proxy = Request::create('oauth/token', 'POST');
		$response =  Route::dispatch($proxy);
		$data = (array)json_decode($response->getContent());
		if(array_key_exists('error', $data))
		{
			return $this->sendError('Invalid Password', 401);
		}
		else
		{
			$response = $data;
      $response['lmsClientId'] = $request->clientId;
      $response['domain'] = $request->domain;
      $response['ums_domain'] = $request->ums_domain;
      $response['webSecretKey'] = $request->web_secret_key;
      $response['userType'] = USER_TYPE[$request->user_type_mobile];
      $response['passwordHash'] = $request->passwordHash;
      $response['role'] = $request->role;
      $response['AIFaceAttendance'] = $request->AIFaceAttendance;

			return $this->sendResponse($response,'');
		}
	}

}