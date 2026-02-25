<?php

namespace App;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClientSetting extends Model
{
    //use HasFactory;
    protected $table = 'adm_client_settings_value'; 
    protected $primaryKey = 'settings_value_id';
    //protected $fillable = ['prop_key','prop_label','prop_value','is_active', 'client_id', 'created_by', 'updated_by'];
}
