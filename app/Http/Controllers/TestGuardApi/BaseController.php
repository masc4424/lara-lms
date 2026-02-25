<?php

namespace App\Http\Controllers\TestGuardApi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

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
     * Validate Client ID and Client Secret
     *
     * 
     */
    protected function validateClient($client)
    {
        if(empty(Auth::user()->id) && $client->id != Auth::user()->token()->client->id && $client->secret != Auth::user()->token()->client->secret)
        {
            return false;
        }
        return true;
    }
}
