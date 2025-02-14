<?php

namespace App\Models;
use Auth;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Http;

class ActivityLog extends Model
{
    protected $table = 'activity_log';
    protected $primaryKey = 'id';
    protected $fillable = [
        'action_taken',
        'category',
        'ip_address',
        'location',
        'user_agent',
        'created_by',
        'updated_by'
    ];

    public $timestamps = true;



    public static function create_activity_log($action, $category)
    {
        $request = request();
        
       
       
        $ip = $request->ip();
        $userAgent = $request->header('User-Agent');

        
        $location = 'Unknown';
        try {
            $response = Http::get("http://ip-api.com/json/{$ip}");
            if ($response->successful()) {
                $data = $response->json();
                if ($data['status'] === 'success') {
                    $location = $data['city'] . ', ' . $data['country'];
                }
            }
        } catch (\Exception $e) {
            \Log::error('Location detection failed: ' . $e->getMessage());
        }

        ActivityLog::create([
            'action_taken' => $action,
            'category' => $category,
            'ip_address' => $ip,
            'location' => $location,
            'user_agent' => $userAgent,
            'created_by' => Auth::user()->id,
            'updated_by' => Auth::user()->id,
        ]);
    }
}
