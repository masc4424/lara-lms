<?php

namespace App\Http\Controllers;

use App\Quiz;
use Illuminate\Http\Request;
use App\User;
use File;
use Image;
use Illuminate\Support\Facades\DB as FacadesDB;
use Illuminate\Support\Facades\Validator;
use App\ClientSettingsValueModel;
use App\Models\NotificationHeader;
use App\Models\NotificationMessages;
use App\Models\NotificationUser;
use Mail;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Setting;
use App\common\Utils;
use Carbon\Carbon;
use Session;
use DB;

class CronController extends Controller
{
  public function onBoardStudentEmail()
  {   
      $user_type = 'student';
      try{
       $bcc_recipients = User::where('has_onboarding_mail_sent','n')->where('user_type','s')->limit(200)->pluck('email')->toArray();
       //dd($bcc_recipients);

        $mail_status = User::sendBulkOnboardEmailByCron($bcc_recipients,$user_type);
        User::whereIn('email',$bcc_recipients)->update(['has_onboarding_mail_sent' => 'y']);
        return 1;       
      }
      catch(\Swift_TransportException $e){
        return redirect()->back()->withErrors('Email has not sent due to wrong configuration. Please contact to the Administrator');
      }
  }

  // public function remainder_notification(Request $request)
  // {
  //   try {
  //     $client_id = Setting::value('active_client');


  //     $header = NotificationHeader::where('client_id', $client_id)->where('notification_type', 'r')->where('is_sent', 'n')->first();

  //     if (!$header) {
  //       $nextFriday = \Carbon\Carbon::now()->next(\Carbon\Carbon::FRIDAY)->setTime(17, 0, 0);

  //       $header_id = NotificationHeader::insertGetId([
  //         'user_type'         => 's',           //s = Specified User 
  //         'send_date_time'    => $nextFriday,
  //         'platform'          => 'e',          // e = Email
  //         'notification_type' => 'r',          // r = Remainder
  //         'client_id'         => $client_id,
  //         'is_sent'           => 'n',
  //         'is_active'         => 'y',
  //         'created_by'        => $client_id
  //       ]);

  //       NotificationMessages::insertGetId([
  //         'notification_header_id' => $header_id,
  //         'msg_title'              => 'Remainder',
  //         'msg_body'               => 'This is a remainder mail',
  //         'client_id'              => $client_id,
  //         'is_active'              => 'y',
  //         'created_by'             => $client_id
  //       ]);
  //     } else {
  //         $header_id = $header->notification_header_id;
  //     }

  //     $limitCount = ClientSettingsValueModel::where('client_id', $client_id)->value('remainder_notification');

  //     $user_insert = DB::statement("
  //       INSERT INTO adm_trn_notification_users (
  //         notification_header_id,
  //         user_id,
  //         total_seen,
  //         is_seen,
  //         is_sent,
  //         client_id,
  //         is_active,
  //         created_by
  //       )
  //       SELECT 
  //         nh.notification_header_id, 
  //         u.id, 
  //         0, 
  //         'n', 
  //         'y', 
  //         $client_id, 
  //         'y', 
  //         $client_id
  //       FROM users u
  //       INNER JOIN adm_trn_notification_headers nh 
  //         ON nh.notification_header_id = $header_id
  //       WHERE u.user_type = 's'
  //         AND u.client_id = $client_id
  //         AND u.id NOT IN (
  //             SELECT nu.user_id
  //             FROM adm_trn_notification_users nu
  //             WHERE nu.notification_header_id = nh.notification_header_id
  //         )
  //       LIMIT $limitCount
  //     ");

  //     $total_students = DB::table('users')->where('user_type', 's')->where('client_id', $client_id)->count();
  //     $mail_received_students = DB::table('adm_trn_notification_users')->where('notification_header_id', $header_id)->where('client_id', $client_id)->count();

  //     if ($mail_received_students >= $total_students) {
  //       NotificationHeader::where('notification_header_id', $header_id)->update(['is_sent' => 'y']);
  //     }

  //     return response()->json(['status' => 'success', 'mail_received_students_count'  => $mail_received_students]);

  //   } catch (\Exception $e) {
  //       dd($e);
  //       return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
  //   }
  // }

  public function remainder_notification(Request $request)
{
    try {
        $client_id = Setting::value('active_client');

        // Check for existing remainder notification header
        $header = NotificationHeader::where('client_id', $client_id)
            ->where('notification_type', 'r')
            ->where('is_sent', 'n')
            ->first();

        if (!$header) {
            $nextFriday = \Carbon\Carbon::now()->next(\Carbon\Carbon::FRIDAY)->setTime(17, 0, 0);

            $header_id = NotificationHeader::insertGetId([
                'user_type'         => 's',
                'send_date_time'    => $nextFriday,
                'platform'          => 'e',
                'notification_type' => 'r',
                'client_id'         => $client_id,
                'is_sent'           => 'n',
                'is_active'         => 'y',
                'created_by'        => $client_id
            ]);

            DB::statement("
                INSERT INTO adm_trn_notification_messages (
                    notification_header_id,
                    msg_title,
                    msg_body,
                    client_id,
                    is_active,
                    created_by
                ) VALUES (
                    ?, ?, ?, ?, ?, ?
                )
            ", [
                $header_id,
                'Remainder',
                'This is a remainder mail',
                $client_id,
                'y',
                $client_id
            ]);
        } else {
            $header_id = $header->notification_header_id;
        }

        $limitCount = ClientSettingsValueModel::where('client_id', $client_id)
            ->value('remainder_notification');

        // Insert into adm_trn_notification_users - CHANGED 'y' to 'n' for is_sent
        DB::statement("
            INSERT INTO adm_trn_notification_users (
                notification_header_id,
                user_id,
                total_seen,
                is_seen,
                is_sent,
                client_id,
                is_active,
                created_by
            )
            SELECT 
                nh.notification_header_id, 
                u.id, 
                0, 
                'n', 
                'n',  -- CHANGED: This was 'y', now it's 'n'
                ?, 
                'y', 
                ?
            FROM users u
            INNER JOIN adm_trn_notification_headers nh 
                ON nh.notification_header_id = ?
            WHERE u.user_type = 's'
                AND u.client_id = ?
                AND u.email IS NOT NULL  -- Added this condition to ensure users have emails
                AND u.id NOT IN (
                    SELECT nu.user_id
                    FROM adm_trn_notification_users nu
                    WHERE nu.notification_header_id = nh.notification_header_id
                )
            LIMIT ?
        ", [$client_id, $client_id, $header_id, $client_id, $limitCount]);

        // Insert into adm_trn_notification_ind_entities
        DB::statement("
            INSERT INTO adm_trn_notification_ind_entities (
                notification_header_id,
                is_student,
                client_id,
                is_active,
                created_by
            ) VALUES (?, 'y', ?, 'y', ?)
        ", [$header_id, $client_id, $client_id]);

        // Call stored procedure
        $result = DB::select("CALL userSetForNotification(?)", [$header_id]);

        // Insert into adm_trn_notification_selective_mails
        DB::statement("
            INSERT INTO adm_trn_notification_selective_mails (
                notification_header_id,
                email,
                client_id,
                is_active,
                created_by
            )
            SELECT ?, u.email, ?, 'y', ?
            FROM users u
            WHERE u.user_type = 's'
                AND u.client_id = ?
                AND u.email IS NOT NULL
        ", [$header_id, $client_id, $client_id, $client_id]);

        // Update header if all students received mail
        $total_students = DB::table('users')
            ->where('user_type', 's')
            ->where('client_id', $client_id)
            ->count();

        $mail_received_students = DB::table('adm_trn_notification_users')
            ->where('notification_header_id', $header_id)
            ->where('client_id', $client_id)
            ->count();

        // ============================
        // EMAIL NOTIFICATION PART
        // ============================
        $header_data = NotificationHeader::find($header_id);

        if ($header_data->platform == "e") {
            $email_list = NotificationUser::getNotificationUserList($header_id);
            
            // Add debugging
            \Log::info('Email list retrieved:', ['count' => count($email_list), 'emails' => $email_list]);
            
            if (empty($email_list)) {
                \Log::warning('No emails found for notification header ID: ' . $header_id);
                return response()->json([
                    'status' => 'warning',
                    'message' => 'No email recipients found for notification',
                    'mail_received_students_count' => $mail_received_students,
                    'sp_result' => $result
                ]);
            }

            $msg_data = NotificationMessages::where('notification_header_id', $header_id)->first();

            $email_data = [
                'msg_title' => $msg_data->msg_title,
                'msg_body'  => $msg_data->msg_body,
                'email_list'=> $email_list
            ];

            Utils::sendRemainderNotificationEmail($email_data);
            
            // Update notification sent status AFTER sending emails
            if (($header_data->is_scheduled ?? 'n') == 'n') {
                NotificationUser::updateNotificationSentStatus($header_id);
            }
        }

        // Update header status if all students received notification
        if ($mail_received_students >= $total_students) {
            NotificationHeader::where('notification_header_id', $header_id)
                ->update(['is_sent' => 'y']);
        }

        return response()->json([
            'status' => 'success',
            'mail_received_students_count' => $mail_received_students,
            'sp_result' => $result
        ]);

    } catch (\Exception $e) {
        \Log::error('Remainder notification error:', ['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]);
        return response()->json([
            'status' => 'error',
            'message' => $e->getMessage()
        ]);
    }
}




}
