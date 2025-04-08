<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;

class HomeController extends BaseController
{
	protected $data;
	private $client;

	public function __construct()
	{
		$this->data = [];
	}

  public function checkAppConfiguration(Request $request)
  {
    return response()->json(['status' => 200, 'message' => 'API Key configured successfully'], 200);
    //return $this->sendResponse($this->data,'API Key configured successfully', 'array');
  }
}