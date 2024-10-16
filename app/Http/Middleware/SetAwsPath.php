<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\URL;

class SetAwsPath
{
  /**
   * Handle an incoming request.
   *
   * @param  \Illuminate\Http\Request  $request
   * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
   * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
   */
  public function handle(Request $request, Closure $next)
  {
    // Check if the constant is not already set
    if (!defined('AWS_PATH_SHOW')) {
        // Assuming $gsetting is available here; adjust as needed
        $gsetting = DB::table('settings')->first();

        // Check if the request is for an API route (assuming 'api' guard for token-based auth)
        if ($request->is('api/*')) {
            // Check if the user is authenticated via API guard
            if (auth()->guard('api')->check()) {
                $client_settings = DB::table('adm_client_settings_value')
                    ->where('client_id', auth()->guard('api')->user()->client_id)
                    ->first();
                    $USE_S3 = isset($client_settings->enable_s3_configuration) ? $client_settings->enable_s3_configuration : 'n';
                define('AWS_PATH_SHOW', ($USE_S3 == 'y') ? $gsetting->aws_url.'/'.$client_settings->s3_sub_bucket : URL::to('lms_media'));
            } else {
                define('AWS_PATH_SHOW', URL::to('lms_media'));
            }
        } else {
            // For non-API routes, use the default 'web' guard (session-based authentication)
            if (Auth::check()) {
                $client_settings = DB::table('adm_client_settings_value')
                    ->where('client_id', Auth::user()->client_id)
                    ->first();
                    $USE_S3 = isset($client_settings->enable_s3_configuration) ? $client_settings->enable_s3_configuration : 'n';
                define('AWS_PATH_SHOW', ($USE_S3 == 'y') ? $gsetting->aws_url.'/'.$client_settings->s3_sub_bucket : URL::to('lms_media'));
            } else {
                define('AWS_PATH_SHOW', URL::to('lms_media'));
            }
        }
    }

    return $next($request);
  }
}
