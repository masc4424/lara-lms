<?php

// app/Http/Middleware/CheckForMaintenanceMode.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Foundation\Http\Middleware\CheckForMaintenanceMode as Middleware;
use Illuminate\Support\Facades\DB;

class CheckForMaintenanceMode
{
    public function handle($request, Closure $next)
    {
        $setting = DB::table('settings')->first();

        if ($setting && $setting->maintenance_mode === 'y') {
            // Maintenance mode is enabled
            $maintenanceStart = $setting->start_time;
            $maintenanceEnd = $setting->end_at;

            // Pass maintenance start and end times to the view
            view()->share('maintenanceStart', $maintenanceStart);
            view()->share('maintenanceEnd', $maintenanceEnd);

            // Allow admin users to access the site
            if ($request->user() && $request->user()->isAdmin()) {
                return $next($request);
            }

            // Show maintenance mode page
            return response()->view('errors.503', [], 503);
        }

        return $next($request);
    }
}
