<?php

namespace App\Http\Middleware;

use Closure;
use App\ClientModel;

class IdentifyTenant
{
    public function handle($request, Closure $next)
    {
        $host = $request->getHost();

        /*
        |--------------------------------------------------------------------------
        | Detect MAIN DOMAIN from APP_URL
        |--------------------------------------------------------------------------
        */
        $mainDomain = parse_url(config('app.url'), PHP_URL_HOST);
  
        /*
        |--------------------------------------------------------------------------
        | DEFAULT INSTANCE
        |--------------------------------------------------------------------------
        */
        if ($host === $mainDomain) {

            // default tenant → domain NULL
            $client = ClientModel::whereNull('domain')->first();

            if (!$client) {
                abort(500, 'Default tenant not configured');
            }

            app()->instance('client_id', $client->client_id);

            return $next($request);
        }

        /*
        |--------------------------------------------------------------------------
        | CLIENT DOMAIN
        |--------------------------------------------------------------------------
        */
        $client = ClientModel::where('domain', $host)->first();

        if (!$client) {
            abort(404, 'Client not found');
        }

        app()->instance('client_id', $client->client_id);

        return $next($request);
    }
}