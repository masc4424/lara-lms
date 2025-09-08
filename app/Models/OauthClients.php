<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OauthClients extends Model
{
  protected $table = 'oauth_clients';
  protected $primaryKey = 'id';

  protected $fillable = [
        'user_id',
        'name',
        'secret',
        'reciver_secret',
        'reciever',
        'receiver_code',
        'provider',
        'redirect',
        'personal_access_client',
        'password_client',
        'revoked',
        'type',
        'user_type',
        'app_type',
        'android_version_name',
        'android_version_code',
        'android_force_update',
        'android_force_logout',
        'ios_version_name',
        'ios_version_code',
        'ios_force_update',
        'ios_force_logout',
        'lms_client_id',
        'lms_client_code',
  ];
}
