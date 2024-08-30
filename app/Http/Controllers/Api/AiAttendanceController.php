<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;
use Validator;
use App\Models\Api\AiAttendanceModel;
use App\Models\Api\RoutineModel;

class AiAttendanceController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

  public function updateUserAttendance(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $routine_id = 65;
			if($request->file('class_images')) {
        $files = $request->file('class_images');
				//Sync with AI
        $response = AiAttendanceModel::detectUserImageFromAI($files);
        //$class_students = RoutineModel::getClassStudents($routine_id);
        return $this->sendResponse($response, '', 'array');
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

}