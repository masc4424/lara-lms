<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Auth;
use DB;

class NotificationUser extends Model
{
  protected $table = 'adm_trn_notification_users';
  protected $primaryKey = 'notification_user_id';

  public static function getNotificationUserList($header_id = null)
  {
    $notification_users = DB::table('adm_trn_notification_users as ns')
    ->join('users', 'users.id', 'ns.user_id')
    ->where('ns.is_sent', 'n')
    ->where('ns.notification_header_id', $header_id)
    ->pluck('users.email')    
    ->toArray();
    //dd($notification_users);
    return $notification_users;
  }

  public static function updateNotificationSentStatus($header_id = null){
    return NotificationUser::where('notification_header_id', $header_id)->update(['is_sent' => 'y']);
  }

}
