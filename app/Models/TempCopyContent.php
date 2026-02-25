<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Auth;

class TempCopyContent extends Model
{
    protected $table = 'adm_trn_temp_copy_content';
    protected $primaryKey = 'temp_copy_content_id';

    protected $fillable = [
        'course_structure_content_session_id',
        'user_id',
        'action',
        'client_id',
        'created_by',
        'updated_by'

    ];

   
}