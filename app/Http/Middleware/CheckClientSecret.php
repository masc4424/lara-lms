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

        if (!$apiKey) {
            return response()->json(['status' => '401', 'message' => 'API Key is missing'], 200);
        }

        $client = Client::where('secret', $apiKey)->first();

        if (!$client) {
            return response()->json(['status' => '401', 'message' => 'Invalid API Key'], 200);
        }

        return $next($request);
    }
}

?>
