<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\RestApi\BaseController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Laravel\Passport\Client;
use DB;
use Validator;
use Carbon\Carbon;

class SsoLoginRestController extends BaseController
{
    protected $data;
    protected $lms_client_id;

    public function lmsssoTokenValidation(Request $request)
    {
        $lmsClientId = $this->getLmsClientId($request->header('x-api-key'));
        
        $userDetails = $request->input('user_details');
    
        // Step 2: Extract auth details
        $authKey = $userDetails['authkey'] ?? null;
        $authKeyCreated = $userDetails['authkey_created'] ?? null;
    
        if (!$authKey || !$authKeyCreated) {
            return $this->sendError('Missing authkey or authkey_created.', 400);
        }
    
        // Step 3: Check if authKeyCreated is within 10 seconds
        $authTime = Carbon::parse($authKeyCreated);
        $currentTime = Carbon::now();
    
        if ($currentTime->lessThanOrEqualTo($authTime->addSeconds(30))) {
            return $this->sendResponse('','Authentication successful.', 'array');
        } else {
            return $this->sendError('Authentication expired.', 403);
        }
    }
}
