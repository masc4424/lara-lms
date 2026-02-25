<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Api\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;

use DB;

class LoadTestController extends BaseController
{

	protected $data;
	private 	$client;

	public function __construct()
	{
		$this->data = [];
		$this->client = Client::find(2);
	}

  public function index(Request $request)
  {
    try {
      $this->data = [
        'created_at' => date('Y-m-d H:i:s'),
        'created_by' => rand(1,999)
      ];
      DB::beginTransaction();
      DB::table('load_testing')->insert($this->data);
      DB::commit();
      return $this->sendResponse($this->data,'Data Inserted Successfully', 'array');
    }
		catch(Exception $e) {   
			return $this->sendError('Forbidden', 403);
		}
  }

}