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

class AttendanceController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

  public function getAttendaceByFace(Request $request)
	{
		if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
      $validator = Validator::make($request->all(), [
				'class_id' => 'required',
        'face'  => 'required',
			]);
      if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
      else
      {
        $routine_id = $request->class_id;
        if($request->file('face')) {
          $files = $request->file('face');
          //Call AI API to Sync with AI
          $response = AiAttendanceModel::detectUserImageFromAI($files);
          return $this->sendResponse($response, '', 'array');
        }
      }
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		} 
	}

}