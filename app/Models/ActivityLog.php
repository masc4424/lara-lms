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
        'updated_by',
        'referral_id'
    ];

    public $timestamps = true;



    public static function create_activity_log($action, $category,$referral_id=null)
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
            'referral_id'=>$referral_id
        ]);
    }


    public static function create_activity_logAPI($action, $category,$log_info)
    {       

        /*


        ********* this is log_info sample data *********
        $log_info=[

            'action_taken' => 'create',
            'category' => 'Contain create',
            'ip_address' => '49.37.10.146',
            'location' => 'Kolkata, India',
            'user_agent' => 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/132.0.0.0 Safari/537.36',
            'created_by' => 5052,
            'updated_by' => 5052,
            'referral_id'=>2

        ]

        */
        
        ActivityLog::create($log_info);
    }
}
