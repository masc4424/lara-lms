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

class HomeController extends BaseController
{
	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(3);
	}

  public function getSchedules(Request $request)
  {
    if(!$this->validateClient($this->client)) 
		{
			return $this->sendError('Invalid Client ID or Secret', 401);
		}
    try {
      $page = $request->has('pageNo') ? $request->get('pageNo') : 1;
      $limit = $request->has('limit') ? $request->get('limit') : 20;
      $results = ExaminationModel::getTestGuardSchedules(Auth::User(), $page, $limit);
      $this->data = array();
      foreach($results['schedules'] as $result)
      {
        $this->data['schedules'][] = array(
          'exam_id'             => $result->examination_id,
          'exam_name'           => $result->name,
          'exam_type'           => $result->exam_type,
          'start_datetime'      => $result->start_time,
          'end_datetime'        => $result->end_at,
          'duration'            => $result->duration,
          'allocated_students'  => $result->allocated_students
        );
      }
      return $this->sendResponse($this->data,'', 'array');
		}
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
  }

}