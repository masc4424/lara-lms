<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScormTrackingData extends Model
{
    protected $table = 'adm_tran_scorm_tracking_data';
    protected $primaryKey = 'scorm_tracking_data_id';
    
    protected $fillable = [
        'course_structure_content_session_id',
        'user_id',
        'data',
        'item_id',
        'status',
        'score',
        'progress',
        'suspend_data',
        'location',
        'last_accessed',
        'created_by',
        'updated_by',
    ];
    
}