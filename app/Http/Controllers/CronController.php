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
use App\Models\ExternalApiDetails;
use App\Models\ExternalApiParameters;
use App\StudentAttendenceModel;
use Mail;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Setting;
use App\ClientModel;
use App\common\Utils;
use Carbon\Carbon;
use Session;
use DB;
use App\RoutineModel;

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
  //       $today = now();

  //       $header_id = NotificationHeader::insertGetId([
  //         'user_type'         => 's',
  //         'send_date_time'    => $today,
  //         'platform'          => 'e',
  //         'notification_type' => 'r',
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

  //     $limitCount = ClientSettingsValueModel::where('client_id', $client_id)->value('remainder_notification_max_user');

  //     // Insert into adm_trn_notification_users
  //     DB::statement("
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
  //         'n',
  //         $client_id, 
  //         'y', 
  //         $client_id
  //       FROM users u
  //       INNER JOIN adm_trn_notification_headers nh 
  //         ON nh.notification_header_id = $header_id
  //       WHERE u.user_type = 's'
  //         AND u.client_id = $client_id
  //         AND u.email IS NOT NULL
  //         AND u.id NOT IN (
  //             SELECT nu.user_id
  //             FROM adm_trn_notification_users nu
  //             WHERE nu.notification_header_id = nh.notification_header_id
  //         )
  //       LIMIT $limitCount
  //     ");

  //     // Insert into adm_trn_notification_ind_entities
  //     DB::statement("
  //       INSERT INTO adm_trn_notification_ind_entities (
  //         notification_header_id,
  //         is_student,
  //         client_id,
  //         is_active,
  //         created_by
  //       ) VALUES ($header_id, 'y', $client_id, 'y', $client_id)
  //     ");

  //     // Call stored procedure
  //     $result = DB::select('call userSetForNotification('.$header_id.')');

  //     // ============================
  //     // EMAIL NOTIFICATION PART
  //     // ============================
  //     $header_data = NotificationHeader::find($header_id);

  //     if ($header_data->platform == "e") 
  //     {
  //       $email_list = NotificationUser::getNotificationUserList($header_id);

  //       if (!empty($email_list)) 
  //       {
  //         $msg_data = NotificationMessages::where('notification_header_id', $header_id)->first();

  //         $email_data = [
  //           'msg_title' => $msg_data->msg_title,
  //           'msg_body'  => $msg_data->msg_body,
  //           'email_list'=> $email_list
  //         ];

  //         Utils::sendRemainderNotificationEmail($email_data);

  //         NotificationUser::where('notification_header_id', $header_id)
  //           ->whereIn('user_id', function($query) use ($email_list) {
  //             $query->select('id')
  //                   ->from('users')
  //                   ->whereIn('email', $email_list);
  //           })->update(['is_sent' => 'y']);
  //       }
  //     }

  //     $mail_received_students = DB::table('adm_trn_notification_users')->where('notification_header_id', $header_id)->where('client_id', $client_id)->count();

  //     return response()->json([
  //       'status' => 'success',
  //       'mail_received_students_count' => $mail_received_students
  //     ]);

  //   } catch (\Exception $e) {
  //       return response()->json(['status' => 'error', 'message' => $e->getMessage()]);
  //   }
  // }

  public function set_remainder_notification(Request $request, $client_id)
  {
    $today = now()->format('Y-m-d');
    $startOfWeek = now()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
    $endOfWeek   = now()->endOfWeek(Carbon::SATURDAY)->format('Y-m-d');

    // dd($today, $startOfWeek, $endOfWeek);

    $count = User::join('adm_trn_academic_structure_user_role as asur', 'asur.user_id', '=', 'users.id')
      ->join('roles as r', 'r.id', '=', 'asur.role_id')
      ->leftJoin('adm_trn_notification_users as nu', 'nu.user_id', '=', 'users.id')
      ->leftJoin('adm_trn_notification_headers as nh', function ($join) use ($startOfWeek, $endOfWeek) {
          $join->on('nh.notification_header_id', '=', 'nu.notification_header_id')
                ->where('nh.platform', 'e')
                ->where('nh.notification_type', 'r')
                ->whereBetween('nh.action_date', [$startOfWeek, $endOfWeek]);
      })
      ->where('r.client_id', $client_id)
      ->where('r.student_specific', 'y')
      ->where('users.status', 1)
      ->where('users.is_deleted', 'n')
      ->whereNull('nh.notification_header_id')
      ->select('users.id as user_id')
      ->count('users.id');

    // dd($count);

    if($count != 0)
    { 
      $header_id = NotificationHeader::insertGetId([
        'user_type'         => 's',
        'send_date_time'    => now(),
        'action_date'       => $today,
        'platform'          => 'e',
        'notification_type' => 'r',
        'client_id'         => $client_id,
        'is_sent'           => 'n',
        'created_by'        => $client_id
      ]);

      NotificationMessages::insertGetId([
        'notification_header_id' => $header_id,
        'msg_title'              => 'Reminder: Don’t Forget to Log In to the LMS Portal',
        'msg_body'               => 'This is a Reminder mail',
        'client_id'              => $client_id,
        'is_active'              => 'y',
        'created_by'             => $client_id
      ]);

      // Insert into adm_trn_notification_users
      DB::statement("
          INSERT INTO adm_trn_notification_users (
            notification_header_id,
            user_id,
            client_id,
            created_by
          )
          SELECT 
            ".$header_id." AS notification_header_id,
            u.id as user_id, 
            $client_id,
            $client_id
          FROM `roles` as r
          JOIN adm_trn_academic_structure_user_role as asur 
              ON asur.role_id = r.id
          JOIN users as u 
              ON u.id = asur.user_id
          LEFT JOIN adm_trn_notification_users as nu 
              ON nu.user_id = u.id
          LEFT JOIN adm_trn_notification_headers nh 
              ON nh.notification_header_id = nu.notification_header_id 
              AND nh.platform ='e' 
              AND nh.notification_type = 'r' 
              AND nh.action_date BETWEEN DATE('{$startOfWeek}') AND DATE('{$endOfWeek}')
          WHERE r.client_id = $client_id 
            AND r.student_specific ='y' 
            AND u.status=1 
            AND u.is_deleted ='n' 
            AND nh.notification_header_id IS NULL;
      ");

      return true;
      
    }
  }

  public function send_remainder_notification(Request $request, $client_id)
  {
    $today = now()->format('Y-m-d');
    $max_no_of_remainder = checkMailConfiguration('remainder_notification_max_user', $client_id);

    $settings = Setting::first();
    $logo_url = $settings->logo;

    $client = ClientModel::where('client_id', $client_id)->first();
    $institution_name = $client->name ?? '';
    $help_email = $client->help_email ?? '';

    $students = NotificationHeader::join('adm_trn_notification_users as nu', function ($join) {
            $join->on('nu.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
                 ->where('nu.is_sent', '=', 'n');
      })
      ->join('users as u', 'u.id', '=', 'nu.user_id')
      ->where('adm_trn_notification_headers.is_sent', '=', 'n')
      ->where('adm_trn_notification_headers.action_date', '=', $today)
      ->where('adm_trn_notification_headers.platform', '=', 'e')
      ->where('adm_trn_notification_headers.notification_type', '=', 'r')
      ->where('adm_trn_notification_headers.client_id', '=', $client_id)
      ->select(
          'nu.notification_user_id', 
          'nu.notification_header_id',
          'nu.updated_at',
          'u.full_name',
          'u.id as user_id'
      )
      ->groupBy('nu.user_id')
      ->orderByDesc('nu.updated_at')
      // ->limit((int) $max_no_of_remainder)
      ->get();

    $studentUserIds = $students->pluck('user_id')->toArray();

    $course_names = DB::table('adm_tran_course_student as cs')
      ->join('courses as c', 'c.id', '=', 'cs.course_id')
      ->whereIn('cs.user_id', $studentUserIds)
      ->where('cs.client_id', $client_id)
      ->pluck('c.title')
      ->unique();

    $notificationUserIds = $students->pluck('notification_user_id')->toArray();

    if (!empty($notificationUserIds)) {
      NotificationUser::whereIn('notification_user_id', $notificationUserIds)->update(['updated_at' => now()]);
      $header_id = $students->first()->notification_header_id;
      $header_data = NotificationHeader::find($header_id);

      if ($header_data->platform == "e") 
      {
        $email_list = DB::table('adm_trn_notification_users as ns')
          ->join('users', 'users.id', '=', 'ns.user_id')
          ->whereIn('ns.notification_user_id', $notificationUserIds)
          ->pluck('users.email')
          ->toArray();

        if (!empty($email_list)) 
        {
          $msg_data = NotificationMessages::where('notification_header_id', $header_id)->first();
          $batch_size = (int) ($max_no_of_remainder);

          $chunks = array_chunk($email_list, $batch_size);
          $total_chunks = count($chunks);

          foreach ($chunks as $index => $chunked_emails) {
            $email_data = [
              'msg_title'         => $msg_data->msg_title,
              'msg_body'          => $msg_data->msg_body,
              'email_list'        => $email_list,
              'logo_url'          => $logo_url,
              'institution_name' 	=> $institution_name,
              'help_email'   			=> $help_email,
              'course_names'      => $course_names,
      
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
      }

      NotificationUser::whereIn('notification_user_id', $notificationUserIds)->update(['is_sent' => 'y']);

      NotificationHeader::join('adm_trn_notification_users as nu', 'nu.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
        ->leftJoin('adm_trn_notification_users as nu2', function ($join) {
            $join->on('nu2.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
                ->where('nu2.is_sent', '=', 'n');
        })
        ->whereIn('nu.notification_user_id', $notificationUserIds)
        ->whereNull('nu2.notification_user_id')
        ->update(['adm_trn_notification_headers.is_sent' => 'y']);

      return true;
    }
    return true;
  }

  public function set_whatsapp_msg_for_absent_students(Request $request, $client_id){
    $today = now()->format('Y-m-d');

    $count = StudentAttendenceModel::join('adm_tran_routine as r', function ($join) use ($today) {
        $join->on('adm_trn_student_attendence.routine_id', '=', 'r.routine_id')
             ->where('r.date', '=', $today);
    })
    ->leftJoin('adm_trn_notification_users as nu', 'nu.user_id', '=', 'adm_trn_student_attendence.student_id')
    ->leftJoin('adm_trn_notification_headers as nh', function ($join) use ($today) {
        $join->on('nh.notification_header_id', '=', 'nu.notification_header_id')
             ->where('nh.action_date', '=', $today);
    })
    ->where('adm_trn_student_attendence.client_id', $client_id)
    ->where('adm_trn_student_attendence.attendence_type', '0')
    ->whereNull('nh.notification_header_id')
    ->select('adm_trn_student_attendence.student_id')
    ->count();
    
    if($count != 0)
    {
      $studentRow = StudentAttendenceModel::join('adm_tran_routine as r', function ($join) use ($today) {
        $join->on('adm_trn_student_attendence.routine_id', '=', 'r.routine_id')
             ->where('r.date', '=', $today);
      })
      ->where('adm_trn_student_attendence.client_id', $client_id)
      ->select('adm_trn_student_attendence.client_id', 'adm_trn_student_attendence.created_by')
      ->first();

      if ($studentRow) {
        $notificationHeaderId = NotificationHeader::insertGetId([
            'user_type'      => 's',
            'send_date_time' => now(),
            'action_date'    => $today,
            'platform'       => 'w',
            'client_id'      => $studentRow->client_id,
            'created_by'     => $studentRow->created_by,
        ]);

        DB::statement("INSERT INTO `adm_trn_notification_users`(
            `notification_header_id`,
            `user_id`,
            `client_id`,
            `created_by`
          )
          SELECT
              ".$notificationHeaderId." AS notification_header_id,
              sat.student_id AS user_id,
              sat.client_id AS client_id,
              sat.created_by
          FROM
              `adm_trn_student_attendence` AS sat
          JOIN adm_tran_routine AS r
          ON
              sat.routine_id = r.routine_id AND r.date = DATE_FORMAT(CURDATE(), '%Y-%m-%d')
          LEFT JOIN adm_trn_notification_users AS nu
          ON
              nu.user_id = sat.student_id
          LEFT JOIN adm_trn_notification_headers AS nh
          ON
              nh.notification_header_id = nu.notification_header_id AND nh.action_date = DATE_FORMAT(CURDATE(), '%Y-%m-%d') AND nh.platform = 'w'
          WHERE
              sat.client_id = ".$client_id." AND nh.notification_header_id IS NULL 
          AND 
            sat.attendence_type = '0'
          GROUP BY sat.student_id;
          "
        );
      }
    } 
    return true;
  }

  public function sendWhatsappAlert(Request $request, $client_id)
  {
    $today = now()->format('Y-m-d');
    $max_no_of_alerts = checkMailConfiguration('at_a_time_no_of_whatsapp_msg', $client_id);

    $students = NotificationHeader::join('adm_trn_notification_users as nu', function ($join) {
            $join->on('nu.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
                 ->where('nu.is_sent', '=', 'n');
      })
      ->join('adm_trn_student_attendence as sat', function ($join) {
          $join->on('sat.student_id', '=', 'nu.user_id')
                ->where('sat.attendence_type', '=', '0');
      })
      ->join('adm_tran_routine as r', function ($join) use ($today) {
          $join->on('r.routine_id', '=', 'sat.routine_id')
                ->where('r.date', '=', $today);
      })
      ->join('users as u', 'u.id', '=', 'sat.student_id')
      ->where('adm_trn_notification_headers.is_sent', '=', 'n')
      ->where('adm_trn_notification_headers.action_date', '=', $today)
      ->where('adm_trn_notification_headers.platform', '=', 'w')
      ->where('adm_trn_notification_headers.client_id', '=', $client_id)
      ->select(
          'nu.notification_user_id', 
          'nu.notification_header_id',
          'nu.updated_at',
          DB::raw('COUNT(u.id) as num_absent_class'),
          'u.mobile',
          'u.full_name'
      )
      ->groupBy('sat.student_id')
      ->orderByDesc('nu.updated_at')
      ->limit((int) $max_no_of_alerts)
      ->get();

    $notificationUserIds = $students->pluck('notification_user_id')->toArray();

    if (!empty($notificationUserIds)) {
      $external_api_query = ExternalApiDetails::where('external_api_code','R-ATTN-WHATSAPP')
        ->where('client_id',$client_id);

      if($external_api_query->exists()) {
        $external_api_details = $external_api_query->first();
        $api_domain_name = $external_api_details->api_domain_name;
        $apiEndpoint = $external_api_details->api_endpoint;

        $params = ExternalApiParameters::where('external_api_details_id', $external_api_details->external_api_details_id)
        ->pluck('param_value', 'param_key')
        ->toArray();

        NotificationUser::whereIn('notification_user_id', $notificationUserIds)
            ->update(['updated_at' => now()]);

        $toAndComponents = [];
        foreach ($students as $student) {
          $mobile = preg_replace('/\D/', '', $student->mobile); 

          if (strlen($mobile) === 10) {
              $mobile = '91' . $mobile;
          }
          $toAndComponents[] = [
            "to" => [$mobile],
            "components" => [
              "header_1" => [
                  "type" => "text",
                  "value" => "$student->full_name"
              ],
              "body_1" => [
                  "type" => "text",
                  "value" => $student->full_name ?? "Student"
              ],
              "body_2" => [
                  "type" => "text",
                  "value" => (string)$student->num_absent_class
              ],
              "body_3" => [
                  "type" => "text",
                  "value" => now()->format('d M Y')
              ],
            ]
          ];
        }

        $payload = [
          "integrated_number" => $params['integrated_number'],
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
              "to_and_components" => $toAndComponents 
            ]
          ]
        ];
    
        $curl = curl_init();
        curl_setopt_array($curl, [
            CURLOPT_URL => $api_domain_name . '/' . $apiEndpoint,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS => json_encode($payload),
            CURLOPT_HTTPHEADER => [
                'Content-Type: ' . $params['content_type'],
                'authkey: ' . $params['authkey'], 
            ],
        ]);
    
        $response = curl_exec($curl);
        curl_close($curl);

        NotificationUser::whereIn('notification_user_id', $notificationUserIds)
            ->update(['is_sent' => 'y']);

        NotificationHeader::join('adm_trn_notification_users as nu', 'nu.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
            ->leftJoin('adm_trn_notification_users as nu2', function ($join) {
                $join->on('nu2.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
                    ->where('nu2.is_sent', '=', 'n');
            })
            ->whereIn('nu.notification_user_id', $notificationUserIds)
            ->whereNull('nu2.notification_user_id')
            ->update(['adm_trn_notification_headers.is_sent' => 'y']);

        return response()->json(json_decode($response, true));
      }
    }
    return true;
  }

  public function set_routine_notification_for_students(Request $request, $client_id)
  {
    $today = now()->format('Y-m-d');
    $startOfWeek = now()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
    $endOfWeek   = now()->endOfWeek(Carbon::SATURDAY)->format('Y-m-d');

    $count = DB::table('adm_tran_course_student as cs')
      ->join('adm_tran_routine as r', function ($join) use ($startOfWeek, $endOfWeek) {
          $join->on('r.course_id', '=', 'cs.course_id')
              ->whereBetween('r.date', [$startOfWeek, $endOfWeek]);

      })
      ->join('users', 'users.id', '=', 'cs.user_id')
      ->join('adm_trn_academic_structure_user_role as asur', 'asur.user_id', '=', 'users.id')
      ->join('roles as rl', 'rl.id', '=', 'asur.role_id')
      ->leftJoin('adm_trn_notification_users as nu', 'nu.user_id', '=', 'cs.user_id')
      ->leftJoin('adm_trn_notification_headers as nh', function ($join) use ($startOfWeek, $endOfWeek) {
          $join->on('nh.notification_header_id', '=', 'nu.notification_header_id')
              ->where('nh.platform', 'e')
              ->where('nh.notification_type', 'rn')
              ->whereBetween('nh.action_date', [$startOfWeek, $endOfWeek]);
      })
      ->where('rl.client_id', $client_id)
      ->where('rl.student_specific', 'y')
      ->where('users.status', 1)
      ->where('users.is_deleted', 'n')
      ->whereNull('nh.notification_header_id')
      ->select('cs.user_id')
      ->count();

      if ($count != 0) {
        $studentRow = DB::table('adm_tran_course_student')->where('client_id', $client_id)->select('client_id', 'created_by')->first();

        if ($studentRow) {
          $header_id = NotificationHeader::insertGetId([
            'user_type'         => 's',
            'send_date_time'    => now(),
            'action_date'       => $today,
            'platform'          => 'e',
            'notification_type' => 'rn',
            'client_id'         => $studentRow->client_id,
            'is_sent'           => 'n',
            'created_by'        => $studentRow->created_by,
          ]);

          NotificationMessages::insertGetId([
            'notification_header_id' => $header_id,
            'msg_title'              => "Routine Notification: Here is your class routine",
            'msg_body'               => "This is your routine notification mail.",
            'client_id'              => $client_id,
            'is_active'              => 'y',
            'created_by'             => $client_id,
          ]);

          DB::statement("
            INSERT INTO adm_trn_notification_users (
              notification_header_id,
              user_id,
              client_id,
              created_by
            )
            SELECT 
              {$header_id} AS notification_header_id,
              cs.user_id AS user_id,
              cs.client_id AS client_id,
              cs.created_by
            FROM adm_tran_course_student AS cs
            JOIN users AS u ON u.id = cs.user_id
            JOIN adm_tran_routine AS r
              ON r.course_id = cs.course_id
              AND r.date BETWEEN DATE('{$startOfWeek}') AND DATE('{$endOfWeek}')
            LEFT JOIN adm_trn_notification_users AS nu
              ON nu.user_id = cs.user_id
            LEFT JOIN adm_trn_notification_headers AS nh
              ON nh.notification_header_id = nu.notification_header_id
              AND nh.platform = 'e'
              AND nh.notification_type = 'rn'
              AND nh.action_date BETWEEN DATE('{$startOfWeek}') AND DATE('{$endOfWeek}')
            WHERE cs.client_id = {$client_id}
              AND u.status = 1
              AND u.is_deleted = 'n'
              AND u.user_type = 's'
              AND nh.notification_header_id IS NULL
            GROUP BY cs.user_id;
          ");
        }
      }

    return true;
  }

  public function send_routine_notification(Request $request, $client_id)
  {
    $today = now()->format('Y-m-d');
    $max_no_of_routine_notification = checkMailConfiguration('max_no_of_routine_notification', $client_id);
    $startOfWeek = Carbon::now()->copy()->startOfWeek(Carbon::SUNDAY)->format('Y-m-d');
    $endOfWeek   = Carbon::now()->copy()->endOfWeek(Carbon::SATURDAY)->format('Y-m-d');

    $settings = Setting::first();
    $logo_url = $settings->logo ?? '';

    $client = ClientModel::where('client_id', $client_id)->first();
    $institution_name = $client->name ?? '';
    $help_email = $client->help_email ?? '';

    $students = DB::table('adm_trn_notification_headers as nh')
      ->join('adm_trn_notification_users as nu', 'nu.notification_header_id', '=', 'nh.notification_header_id')
      ->join('users as u', 'u.id', '=', 'nu.user_id')
      ->join('adm_tran_course_student as cs', function ($join) use ($client_id) {
          $join->on('cs.user_id', '=', 'u.id')
              ->where('cs.client_id', '=', $client_id);
      })
      ->join('courses as c', 'c.id', '=', 'cs.course_id')
      ->join('adm_tran_routine_header as rh', 'rh.course_id', '=', 'cs.course_id')
      ->join('adm_tran_routine as r', function ($join) use ($startOfWeek, $endOfWeek) {
          $join->on('r.routine_header_id', '=', 'rh.routine_header_id')
            ->whereBetween('r.date', [$startOfWeek, $endOfWeek]);
      })
      ->join('adm_tran_routine_header_section as rhs', function ($join) {
        $join->on('rhs.routine_header_id', '=', 'rh.routine_header_id')
            ->where('rhs.is_active', '=', 'y');
      })
      ->leftJoin('adm_tran_routine_header_group as rhg', function ($join) {
        $join->on('rhg.routine_header_id', '=', 'rh.routine_header_id')
            ->where('rhg.is_active', '=', 'y');
      })
      ->join('users as faculty', 'faculty.id', '=', 'rh.user_id')
      ->leftJoin('adm_tran_venue as v', 'v.venue_id', '=', 'rh.location')
      ->where('nh.is_sent', '=', 'n')
      ->where('nu.is_sent', '=', 'n')
      ->where('nh.platform', '=', 'e')
      ->where('nh.notification_type', '=', 'rn')
      ->where('nh.client_id', '=', $client_id)
      ->whereColumn('rhs.section_id', 'cs.section_id')
      ->where(function ($q) {
          $q->whereColumn('rhg.group_id', 'cs.group_id')
            ->orWhereNull('rhg.group_id');
      })
      ->select(
          'nu.notification_user_id',
          'u.id as user_id',
          'u.full_name as student_name',
          'u.email',
          'c.title as course_name',
          'faculty.full_name as instructor_name',
          'rh.class_joining_link',
          'rh.duration',
          'r.date',
          'rh.start_time',
          'v.name as venue_name',
          'nh.notification_header_id',
          'nu.updated_at',
          'rh.routine_type',
          'r.routine_header_id',
          'r.routine_id',
          'rh.routine_type',
          'cs.course_id',
          'cs.section_id',
          'cs.group_id'
      )
      ->orderBy('r.date', 'asc')
      ->orderBy('rh.start_time', 'asc')
      ->orderByDesc('nu.updated_at')
      // ->limit((int)$max_no_of_routine_notification)
      ->get();

    // dd($students);

    $notificationUserIds = $students->pluck('notification_user_id')->toArray();
    $header_id = $students->first()->notification_header_id;
    $header_data = NotificationHeader::find($header_id);

    NotificationUser::whereIn('notification_user_id', $notificationUserIds)
        ->update(['updated_at' => now()]);

    if ($header_data->platform == "e") {
      $email_list = DB::table('adm_trn_notification_users as ns')
        ->join('users', 'users.id', '=', 'ns.user_id')
        ->whereIn('ns.notification_user_id', $notificationUserIds)
        ->pluck('users.email')
        ->toArray();

      if (!empty($email_list)) 
      {
        $msg_data = NotificationMessages::where('notification_header_id', $header_id)->first();
        $batch_size = (int) ($max_no_of_routine_notification);

        $chunks = array_chunk($email_list, $batch_size);
        $total_chunks = count($chunks);

        // dd($batch_size);

        foreach ($chunks as $index => $chunked_emails) {
          $email_data = [
            'msg_title'        => $msg_data->msg_title ?? '',
            'msg_body'         => $msg_data->msg_body ?? '',
            'email_list'       => $email_list,
            'logo_url'         => $logo_url,
            'institution_name' => $institution_name,
            'help_email'       => $help_email,
            'students'         => $students,
          ];
        }

        Utils::sendRoutineNotificationEmail($email_data);

        NotificationUser::where('notification_header_id', $header_id)->whereIn('user_id', $students->pluck('user_id'))->update(['is_sent' => 'y']);
      }
    }

    NotificationHeader::join('adm_trn_notification_users as nu', 'nu.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
      ->leftJoin('adm_trn_notification_users as nu2', function ($join) {
          $join->on('nu2.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
              ->where('nu2.is_sent', '=', 'n');
      })
      ->whereIn('nu.notification_user_id', $notificationUserIds)
      ->whereNull('nu2.notification_user_id')
      ->update(['adm_trn_notification_headers.is_sent' => 'y']);

    return true;
  }
}