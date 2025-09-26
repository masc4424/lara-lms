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

  public function remainder_notification(Request $request)
  {
    try {
      $client_id = Setting::value('active_client');

      $header = NotificationHeader::where('client_id', $client_id)->where('notification_type', 'r')->where('is_sent', 'n')->first();

      if (!$header) {
        $today = \Carbon\Carbon::now();
        if ($today->isFriday()) {
          $sendDateTime = $today->copy()->setTime(17, 30, 0);
        } else {
            $sendDateTime = $today->next(\Carbon\Carbon::FRIDAY)->setTime(17, 30, 0);
        }

        $header_id = NotificationHeader::insertGetId([
          'user_type'         => 's',
          'send_date_time'    => $sendDateTime,
          'platform'          => 'e',
          'notification_type' => 'r',
          'client_id'         => $client_id,
          'is_sent'           => 'n',
          'is_active'         => 'y',
          'created_by'        => $client_id
        ]);

        NotificationMessages::insertGetId([
          'notification_header_id' => $header_id,
          'msg_title'              => 'Remainder',
          'msg_body'               => 'This is a remainder mail',
          'client_id'              => $client_id,
          'is_active'              => 'y',
          'created_by'             => $client_id
        ]);
      } else {
          $header_id = $header->notification_header_id;
      }

      $limitCount = ClientSettingsValueModel::where('client_id', $client_id)->value('remainder_notification_max_user');

      // Insert into adm_trn_notification_users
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
          'n',
          $client_id, 
          'y', 
          $client_id
        FROM users u
        INNER JOIN adm_trn_notification_headers nh 
          ON nh.notification_header_id = $header_id
        WHERE u.user_type = 's'
          AND u.client_id = $client_id
          AND u.email IS NOT NULL
          AND u.id NOT IN (
              SELECT nu.user_id
              FROM adm_trn_notification_users nu
              WHERE nu.notification_header_id = nh.notification_header_id
          )
        LIMIT $limitCount
      ");

      // Insert into adm_trn_notification_ind_entities
      DB::statement("
        INSERT INTO adm_trn_notification_ind_entities (
          notification_header_id,
          is_student,
          client_id,
          is_active,
          created_by
        ) VALUES ($header_id, 'y', $client_id, 'y', $client_id)
      ");

      // Call stored procedure
      $result = DB::select('call userSetForNotification('.$header_id.')');

      // ============================
      // EMAIL NOTIFICATION PART
      // ============================
      $header_data = NotificationHeader::find($header_id);

      if ($header_data->platform == "e") 
      {
        $email_list = NotificationUser::getNotificationUserList($header_id);

        if (!empty($email_list)) 
        {
          $msg_data = NotificationMessages::where('notification_header_id', $header_id)->first();

          $email_data = [
            'msg_title' => $msg_data->msg_title,
            'msg_body'  => $msg_data->msg_body,
            'email_list'=> $email_list
          ];

          Utils::sendRemainderNotificationEmail($email_data);

          NotificationUser::where('notification_header_id', $header_id)
            ->whereIn('user_id', function($query) use ($email_list) {
              $query->select('id')
                    ->from('users')
                    ->whereIn('email', $email_list);
            })->update(['is_sent' => 'y']);
        }
      }

      $mail_received_students = DB::table('adm_trn_notification_users')->where('notification_header_id', $header_id)->where('client_id', $client_id)->count();

      return response()->json([
        'status' => 'success',
        'mail_received_students_count' => $mail_received_students
      ]);

    } catch (\Exception $e) {
        return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
    }
  }

  public function sendWhatsappAlert()
  {
    $numbers = ["919874478444", "917761801553", "916302847899", "917892254072"]; 
    $studentNames = ["Sampurna Ghosh", "Prashant Kumar", "Manas Pati", "Chirag S Shetty"]; 

    $toAndComponents = [];

    foreach ($numbers as $index => $num) {
        $toAndComponents[] = [
            "to" => [$num], 
            "components" => [
                "header_1" => [
                    "type" => "text",
                    "value" => "Attendance Alert"
                ],
                "body_1" => [
                    "type" => "text",
                    "value" => $studentNames[$index] ?? "Student"
                ],
                "body_2" => [
                    "type" => "text",
                    "value" => "Absent"
                ],
                "body_3" => [
                    "type" => "text",
                    "value" => now()->format('d M Y')
                ],
            ]
        ];
    }

    $payload = [
        "integrated_number" => "919880411364",
        "content_type" => "template",
        "payload" => [
            "messaging_product" => "whatsapp",
            "type" => "template",
            "template" => [
                "name" => "absent_testing",
                "language" => [
                    "code" => "en",
                    "policy" => "deterministic"
                ],
                "namespace" => "738d2ae6_71d8_4441_98c3_3eb9534e4297",
                // "to_and_components" => $toAndComponents //if you want to use loop use this
                "to_and_components" => [ //direct json
                  [
                      "to" => ["919874478444"], // Sampurna
                      "components" => [
                          "header_1" => ["type" => "text", "value" => "Attendance Alert"],
                          "body_1"  => ["type" => "text", "value" => "Sampurna Ghosh"],
                          "body_2"  => ["type" => "text", "value" => "Absent"],
                          "body_3"  => ["type" => "text", "value" => now()->format('d M Y')],
                      ]
                  ],
                  [
                      "to" => ["917761801553"], // Prashant
                      "components" => [
                          "header_1" => ["type" => "text", "value" => "Attendance Alert"],
                          "body_1"  => ["type" => "text", "value" => "Prashant Kumar"],
                          "body_2"  => ["type" => "text", "value" => "Absent"],
                          "body_3"  => ["type" => "text", "value" => now()->format('d M Y')],
                      ]
                  ],
                  [
                      "to" => ["916302847899"], // Manas
                      "components" => [
                          "header_1" => ["type" => "text", "value" => "Attendance Alert"],
                          "body_1"  => ["type" => "text", "value" => "Manas Pati"],
                          "body_2"  => ["type" => "text", "value" => "Absent"],
                          "body_3"  => ["type" => "text", "value" => now()->format('d M Y')],
                      ]
                  ],
                  [
                      "to" => ["917892254072"], // Chirag
                      "components" => [
                          "header_1" => ["type" => "text", "value" => "Attendance Alert"],
                          "body_1"  => ["type" => "text", "value" => "Chirag S Shetty"],
                          "body_2"  => ["type" => "text", "value" => "Absent"],
                          "body_3"  => ["type" => "text", "value" => now()->format('d M Y')],
                      ]
                  ]
              ]

            ]
        ]
    ];
  
      $curl = curl_init();
      curl_setopt_array($curl, [
          CURLOPT_URL => 'https://api.msg91.com/api/v5/whatsapp/whatsapp-outbound-message/bulk/',
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_CUSTOMREQUEST => 'POST',
          CURLOPT_POSTFIELDS => json_encode($payload),
          CURLOPT_HTTPHEADER => [
              'Content-Type: application/json',
              'authkey: 464392AxFysxxNtM68c9428cP1', 
          ],
      ]);
  
      $response = curl_exec($curl);
      curl_close($curl);
  
      return response()->json(json_decode($response, true));
  }
}