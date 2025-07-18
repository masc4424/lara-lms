<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SessionModel extends Model
{

    protected $table = 'adm_mst_session';
    protected $primaryKey = 'session_id';
    protected $fillable = ['client_id','name', 'description', 'start_from', 'end_at', 'is_active', 'created_by', 'updated_by']; 
}


