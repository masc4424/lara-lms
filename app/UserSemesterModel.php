<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class UserSemesterModel extends Model
{

    protected $table = 'adm_user_semester';
    protected $primaryKey = 'user_semester_id';
    protected $fillable = ['user_semester_id','user_id', 'client_id', 'created_at', 'updated_at', 'created_by', 'updated_by', 'is_active', 'is_deleted']; 
}


