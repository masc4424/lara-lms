<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class BatchAllowedUsers extends Model
{
    protected $table = 'adm_tran_batch_allowed_users';
    protected $primaryKey = 'adm_tran_batch_allowed_users_id'; 
    protected $fillable = ['batch_id', 'user_id', 'client_id','created_by','updated_by'];  
}
