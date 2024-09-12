<?php

namespace App\Http\Controllers\TestGuardApi;

use App\Http\Controllers\TestGuardApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;
use Hash;
use App\Models\Api\ExaminationModel;

class ExaminationController extends BaseController
{
	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(3);
	}

  public function getSchedule(Request $request)
  {
    if(!$this->validateClient($this->client))
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
		try {
			$validator = Validator::make($request->all(), [
				'exam_id' => 'required'
			]);
			if($validator->fails()) 
			{
				return $this->sendError('Invalid Input', 403);
			}
			else
			{
				$exam_id = $request->get('exam_id');
        $result = ExaminationModel::getTestGuardSchedule(Auth::User(), $exam_id);
        $this->data = array(
          'exam_id'             => $result->examination_id,
          'exam_name'           => $result->name,
          'exam_type'           => $result->exam_type,
          'start_datetime'      => $result->start_time,
          'end_datetime'        => $result->end_at,
          'duration'            => $result->duration,
          'allocated_students'  => $result->allocated_students
        );
        return $this->sendResponse($this->data,'', 'array');
			}
		}   
		catch(Exception $e) {
			return $this->sendError('Forbidden', 403);
		}
  }

}