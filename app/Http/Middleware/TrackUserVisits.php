<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use App\Models\ActivityLog;
use Carbon\Carbon;

class TrackUserVisits
{
    public function handle(Request $request, Closure $next)
    {
        if (auth()->check()) {
            $userId = auth()->id();
            $date = Carbon::today()->toDateString();
            $cacheKey = "user_visit_{$userId}_{$date}";
            // Check if visit is already recorded today
            if (!Cache::has($cacheKey)) {
                // Store in cache until the end of the day
                Cache::put($cacheKey, true, now()->endOfDay());
                if(!ActivityLog::whereDate('created_at',NOW())->where('created_by',$userId)->exists())
                {
                  // Insert into database
                  ActivityLog::create_activity_log('site_visit', 'Web', NULL);
                }
            }
        }

        return $next($request);
    }
}

