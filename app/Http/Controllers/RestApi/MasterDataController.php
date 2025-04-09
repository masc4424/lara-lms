<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;

class MasterDataController extends BaseController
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
}