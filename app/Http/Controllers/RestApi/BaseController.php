<?php

namespace App\Http\Controllers\RestApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Laravel\Passport\Client;

class BaseController extends Controller
{
    /**
     * success response method.
     *
     * @param $result
     * @param $message
     *
     * @return JsonResponse
     */
    public function sendResponse($result, $message, $return_type='object')
    {
        $return_type = ($return_type=='array') ? [] : (object)[];
        $response = [
            'status'  => (string)200,
            'message' => $message ? $message : 'successful',
            'data'    => ($result) ? $result : $return_type
        ];
        return response()->json($response, 200);
    }

    /**
     * return error response.
     *
     * @param $error
     * @param  array  $errorMessages
     * @param  string  $code
     *
     * @return JsonResponse
     */
    public function sendError($error, $status=200, $code = 200)
    {
        $response = [
            'status'  => (string)$status,
            'message' => $error,
            'data'    => (object)[]
        ];
        return response()->json($response, $code);
    }

    /**
     * return API configuration status.
     * @param  array  $request
     * @return JsonResponse
     */
    public function checkAppConfiguration(Request $request)
    {
      return response()->json([
        'status' => 200, 
        'message' => 'API Key configured successfully'
      ], 200);
    }

    /**
     * return LMS Client ID.
     * @param  array  $request
     * @return int
     */
    public function getLmsClientId($apiKey)
    {
      $client = Client::where('secret', $apiKey)->first();
      return $client->lms_client_id;
    }

    /**
     * return LMS User ID By Client ID.
     * @param  array  $request
     * @return int
     */
    public function getLmsUserId($apiKey)
    {
      $client = Client::join('users as u',function($join){
        $join->on('u.client_id','oauth_clients.lms_client_id')
        ->where('u.user_type','op')
        ->orWhere('u.user_type','c');
      })
      ->where('oauth_clients.secret', $apiKey)->first(['u.id']);
      return $client->id;
    }
}
