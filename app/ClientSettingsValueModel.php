<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ClientSettingsValueModel extends Model
{
    protected $table = 'adm_client_settings_value';
    protected $primaryKey = 'settings_value_id';
    
    // protected $fillable = [
    //   'course_default_image', 'user_profile_default_image', 'is_active', 'client_id', 'created_by', 'updated_by'
    // ];
}
