<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScormItems extends Model
{
    protected $table = 'adm_tran_scorm_items';
    protected $primaryKey = 'scorm_items_id';
    
    protected $fillable = [
        'course_content_id',
        'item_id', 
        'title',
        'prerequisites',
        'objectives',
        'resource_id',
        'launch_url',
        'parent_id',
        'created_by',
        'updated_by'
    ];
    
}