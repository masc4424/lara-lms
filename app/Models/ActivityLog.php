<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
}
