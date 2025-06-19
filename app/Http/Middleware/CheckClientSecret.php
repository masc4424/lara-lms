<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Laravel\Passport\Client;

class CheckClientSecret
{
    public function handle(Request $request, Closure $next)
    {
      $apiKey = $request->header('x-api-key');
      $receiverCode = $request->header('receiver-code');

      if (!$apiKey) {
        return response()->json(['status' => '401', 'message' => 'API Key is missing'], 200);
      }

      if (!$receiverCode) {
        return response()->json(['status' => '401', 'message' => 'Receiver Code is missing'], 200);
      }

      $client = Client::where('secret', $apiKey);
      if($request->getSchemeAndHttpHost() != CENTRAL_DOMAIN) {
        $client = $client->where('lms_client_code', $receiverCode);
      }
      $client = $client->first();

      if (!$client) {
        return response()->json(['status' => '401', 'message' => 'Authorization Failed'], 200);
      } else if($request->getSchemeAndHttpHost() == CENTRAL_DOMAIN && $receiverCode != CENTRAL_DOMAIN_CODE) {
        return response()->json(['status' => '401', 'message' => 'Authorization Failed'], 200);
      }

      return $next($request);
    }
}

?>
