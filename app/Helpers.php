<?php

    use Spatie\Permission\Models\Role;
    use App\RoleModel;
    use App\ExaminationModel;
    use App\Models\NotificationUser;
    use App\Terms;
    use App\CommonModel;
    use App\User;

    use App\ClientSettingsValueModel;
    use Illuminate\Support\Facades\Auth;
    use Illuminate\Support\Facades\DB;
    use Carbon\Carbon;



    function permissionCheck_satyajit($array_value=[])
    {
    
        $role = Role::findByName(Auth::User()->last_login_role);

        //dd(Auth::User()->last_login_role);

        if($role->hasAnyPermission($array_value))
        {
            return true;
        }
        else
        {

            return false;

        }


    }

    function permissionCheck($permissionsToCheck = [])
    {
      static $rolePermissions = null; // cache permissions per request

      $user = Auth::user();

      if (!$user || !$user->last_login_role) {
          return false;
      }

      // 🔒 Force permissions to be an array
      if (!is_array($permissionsToCheck)) {
        $permissionsToCheck = [$permissionsToCheck];
      }

      // Load role permissions only once
      if ($rolePermissions === null) {
          $role = Role::where('name', $user->last_login_role)
              ->with('permissions:name') // only load permission names
              ->first();

          $rolePermissions = $role ? $role->permissions->pluck('name')->toArray() : [];
      }

      // Check if any permission matches
      return count(array_intersect($permissionsToCheck, $rolePermissions)) > 0;
    }



    function getUserRolll($lastLoginRole = NULL){

        $user_id = Auth::User()->id;        

        $programs = RoleModel::join('model_has_roles',function($join) use($user_id){
            $join->on('model_has_roles.role_id','roles.id')
            ->where('model_has_roles.model_id',$user_id);
        })
        ->join('adm_trn_client_role as cr','cr.spatie_unique_name','roles.name')
        ->leftJoin('adm_trn_academic_structure_user_role as sur',function($join){
            $join->on('sur.user_id','model_has_roles.model_id')
            ->on('model_has_roles.role_id','sur.role_id');
        })
        ->leftJoin('adm_tran_academic_struct as ac','ac.academic_struct_id','sur.academic_struct_id')
        ->whereNotNull('sur.academic_structure_user_role_id')
        ->select('roles.*','ac.name as ac_name','sur.academic_structure_user_role_id','cr.role_name','sur.academic_struct_id');
        

        // dd($programs->get());
        // dd($lastLoginRole);
        if($lastLoginRole == NULL){
            return $programs->count()  > 1 ? $programs->get() : [] ;
        }
        else{
            return $programs->where('roles.name',$lastLoginRole)->count() ?  $programs->where('roles.name',$lastLoginRole)->first()->role_name : 'Client';
        }
    }

    function getexaminationState($examination_id,$user_id=NULL,$custom_param = null) // $custom_param = exam_lesson_plan_sesson_id or course_structure_content_session_id
    {
    //   $current_datetime = date('Y-m-d H:i:s');
    $current_datetime = \Carbon\Carbon::now('Asia/Kolkata')->format('Y-m-d H:i:s');
      $sql_obj = 	ExaminationModel::leftJoin("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id")
                                  ->leftJoin("users as u",function($join){
                                    $join->on("u.id", "=", "asgn_exm.student_id")
                                    ->where('u.user_type','s');
                                  })

                                ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) use($custom_param, $examination_id) {
									$join->on(function($on) {
									$on->whereRaw('elps.routine_lesson_plan_session_id = asgn_exm.routine_lesson_plan_session_id')
                                    ->orWhereRaw('elps.course_structure_content_session_id = asgn_exm.course_structure_content_session_id')
									->orWhereRaw('elps.examination_id = adm_tran_examination.examination_id');
								})
									
                                ->where(function($where) use($custom_param, $examination_id) {
                                    $where->where('elps.examination_lesson_plan_id', $custom_param)
                                    ->orWhere('elps.course_structure_content_session_id', $custom_param)
                                    ->orWhere('elps.examination_id', $examination_id);
                                    });
                                })

                                ->where('elps.course_structure_content_session_id', $custom_param) 
                                //->Orwhere('adm_tran_examination.examination_id', $examination_id) 
                                ->Orwhere('elps.examination_lesson_plan_id', $custom_param) 
                                ->Orwhere('elps.examination_id', $examination_id) 

                                  //->where('adm_tran_examination.examination_id', '=', $examination_id)
                                  ->selectRaw("
                                    adm_tran_examination.examination_id,
                                    elps.course_structure_content_session_id,
                                    adm_tran_examination.exam_type,
                                    adm_tran_examination.result_publish_type,
                                    elps.result_process_status,
                                    CASE WHEN (elps.start_time > '".$current_datetime."') THEN 'upcoming'
                                    WHEN('".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'
                                    WHEN(elps.start_time < '".$current_datetime."' AND COUNT(asgn_exm.assign_exam_student_id) > 0) THEN 'completed'
                                    WHEN adm_tran_examination.grace_time IS NULL AND elps.end_time < '".$current_datetime."' AND COUNT(asgn_exm.assign_exam_student_id) = 0 THEN 'expired'
                                    WHEN(adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') AND COUNT(asgn_exm.assign_exam_student_id) = 0 THEN 'expired'
                                    END AS exam_scheduled_status");
      $sql_obj = $sql_obj->orderBy('elps.start_time', 'ASC');
    //   dd($sql_obj);
      return  $sql_obj->first();
    }

    function getexaminationStateForStudent($examination_id,$rand_student_id=null, $custom_param = null)
	{
        // dd([
        //     'examination_id' => $examination_id,
        //     'custom_param' => $custom_param,
        //     'rand_student_id' => $rand_student_id
        // ]);
        //echo $custom_param."|".$examination_id."<br>";
        $custom_param = $custom_param;
        //dd($custom_param);
        $rand_student_id = $rand_student_id ? $rand_student_id : Auth::User()->id;


       

		$current_datetime = date('Y-m-d H:i:s');
        // dd($current_datetime);

		$sql_obj = 	ExaminationModel::join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id")
								->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "adm_tran_examination.examination_name_id")
								->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "adm_tran_examination.exam_configuration_id")

                                ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) use($custom_param, $examination_id) {
									$join->on(function($on) {
									$on->whereRaw('elps.routine_lesson_plan_session_id = asgn_exm.routine_lesson_plan_session_id')
                                    ->orWhereRaw('elps.course_structure_content_session_id = asgn_exm.course_structure_content_session_id')
									->orWhereRaw('elps.examination_id = adm_tran_examination.examination_id');
								})
									
                                ->where(function($where) use($custom_param, $examination_id) {
                                    //dd($custom_param);
                                    $where->where('elps.examination_lesson_plan_id', $custom_param)
                                    ->orWhere('elps.course_structure_content_session_id', $custom_param)
                                    ->orWhere('elps.examination_id', $examination_id);
                                    });
                                })

                               

                                
                                ->where('asgn_exm.student_id', $rand_student_id)
                                ->where(function($query) use($custom_param, $examination_id) {
                                    $query->where('elps.course_structure_content_session_id', $custom_param)
                                        //->orWhere('adm_tran_examination.examination_id', $examination_id)
                                        ->orWhere('elps.examination_lesson_plan_id', $custom_param)
                                        ->orWhere('elps.examination_id', $examination_id);
                                });

                                

								//->where('adm_tran_examination.examination_id', '=', $examination_id);
                                 

        // dd($sql_obj);
		$sql_obj = $sql_obj->selectRaw("adm_tran_examination.examination_id, adm_tran_examination.exam_configuration_id, adm_tran_examination.name as exam_name, elps.start_time, adm_tran_examination.have_grace_time, adm_tran_examination.grace_time, elps.end_time, adm_tran_examination.is_fixed_end_time, adm_tran_examination.instruction, adm_tran_examination.result_publish_type, adm_tran_examination.publish_time, asgn_exm.assign_exam_student_id,asgn_exm.start_time as exam_start_time, asgn_exm.is_paused, COALESCE(asgn_exm.time_elapsed,0), asgn_exm.end_at as exam_end_at,
		IFNULL(adm_tran_examination.duration,TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) as duration,
		IF(adm_tran_examination.duration, least((adm_tran_examination.duration-COALESCE(asgn_exm.total_time_elapsed,0)), TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.total_time_elapsed,0))) as duration_pending,
		adm_mst_examination_name.name,adm_tran_examination.exam_type,exm_config.total_marks,elps.result_process_status,exm_config.exam_review_by_student");

		$sql_obj = $sql_obj->selectRaw(
        "CASE 

        WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'

		WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'

		WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)) THEN 'yet_to_start' 

		WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 

		WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 

		WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 

		WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
        
		END AS exam_scheduled_status");
		
		//$sql_obj->where('exam_scheduled_status',1);

		$sql_obj = $sql_obj->orderBy('elps.start_time', 'ASC');

        // Print the query and bindings
        // dd($sql_obj->toSql(), $sql_obj->getBindings());

        // $result = $sql_obj->first();

        // dd([
        //     'start_time' => $result->start_time ?? 'NULL',
        //     'end_time' => $result->end_time ?? 'NULL',
        //     'current_time' => $current_datetime,
        //     'exam_status' => $result->exam_scheduled_status ?? 'NULL'
        // ]);
		
		return  $sql_obj->first();
	}


    function getexaminationStateForTeacher($examination_id, $custom_param = null)
    {
        $examinations = DB::select("
        SELECT
        ec.examination_configuration_id,
        adm_tran_examination.examination_id,
        `adm_tran_examination`.`name`,
        elps.start_time AS schedule,
        CASE 
        when t_s_status._status='n' THEN 'n'
        when t_s_status._status='c' THEN 'c'
        ELSE 'p' END AS is_active,
        SUM(ec.total_marks) AS marks,
        SUM(ec.duration) AS duration
        FROM
            `adm_tran_examination`
        JOIN adm_mst_examination_configuration AS ec
        ON
            ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
        JOIN adm_mst_examination_configuration_details AS ecd
        ON
            ecd.examination_configuration_id = ec.examination_configuration_id
        JOIN adm_tran_assign_exam_teacher AS et
        ON
            et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id."
        JOIN(SELECT
                tc_al.examination_id,
                GROUP_CONCAT(
                    DISTINCT `paper_checking_status` SEPARATOR ', '
                ) AS _status
        FROM
            `adm_tran_assign_exam_teacher_student` AS tc_al
        GROUP BY
            tc_al.examination_id
            ) AS t_s_status
        ON
            t_s_status.examination_id = adm_tran_examination.examination_id


            
            LEFT JOIN adm_tran_examination_lesson_plan_schedule AS elps
            ON (
                elps.routine_lesson_plan_session_id = et.routine_lesson_plan_session_id
                OR elps.course_structure_content_session_id = et.course_structure_content_session_id
                OR elps.examination_id = adm_tran_examination.examination_id
            )
            AND (
                elps.examination_lesson_plan_id = ".$custom_param."
                OR elps.course_structure_content_session_id = ".$custom_param."
                OR elps.examination_id = ".$examination_id."
            )

           WHERE 
           elps.course_structure_content_session_id = ".$custom_param." OR 
           -- adm_tran_examination.examination_id = ".$examination_id."  OR 
           elps.examination_lesson_plan_id = ".$custom_param." OR 
           elps.examination_id = ".$examination_id." 

        GROUP BY
            adm_tran_examination.examination_id;
                
        "); // WHERE adm_tran_examination.examination_id = ".$examination_id." (remove this line above groupby)

        

        return $examinations;

    }

    function default_user_profile_image($short_name,$external_class = 'w-px-100 h-px-100 rounded', $id="showAvatar")
    {
        try
        {
            $html = '';
            $settings = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first();
            if(!empty($settings) && !empty($settings->user_profile_default_image) && App\Helpers\ImageHelper::file_exists_check( 'user_profile_default_image/' . $settings->user_profile_default_image))
            {
                $img = App\Helpers\ImageHelper::file_get_path( 'user_profile_default_image/' . $settings->user_profile_default_image);
                $html .= '<img src="'.$img.'" alt="user-avatar" class="d-block '.$external_class.' rounded" id="'.$id.'">';
            }
            else
            {
                 $img = Avatar::create($short_name)->toBase64();
                 $html .= '<img src="'.$img.'" alt="user-avatar" class="d-block '.$external_class.' rounded" id="uploadedAvatar">';
               
            }
            return $html;
        }catch(\Exception $e){

        }
    }

    function default_user_profile_image_api()
    {
      try
      {
        $url = '';
        $settings = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first();
        if(!empty($settings) && !empty($settings->user_profile_default_image) && App\Helpers\ImageHelper::file_exists_check( 'user_profile_default_image/' . $settings->user_profile_default_image))
        {
          $url = AWS_PATH_SHOW . '/user_profile_default_image/' . $settings->user_profile_default_image;
        }
        return $url;
      } catch(\Exception $e){

      }
    }


    function default_course_image($external_class = 'w-px-100 h-px-100 rounded', $id="uploadedAvatar2")
    {
        try
        {
            $html = '';
            $settings = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first();
            if(!empty($settings) && !empty($settings->course_default_image) && App\Helpers\ImageHelper::file_exists_check( 'course_default_image/' . $settings->course_default_image))
            {
                $img = App\Helpers\ImageHelper::file_get_path('course_default_image/'. $settings->course_default_image);
                $html .= '<img src="'.$img.'" alt="course-avatar" class="'.$external_class.' rounded" id="'.$id.'">';
            }
            else
            {
                //$img = AWS_PATH_SHOW . '/default_image/default_cover_image.png';
                $img = url('images/default/default_cover_image.png');
                $html .= '<img src="'.$img.'" alt="user-avatar" class="'.$external_class.' rounded" id="'.$id.'">';
            }
            return $html;
        }catch(\Exception $e){

        }
    }

    function default_course_image_api()
    {
      try
      {
          $url = NULL;
          $settings = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first();
          if(!empty($settings) && !empty($settings->course_default_image) && App\Helpers\ImageHelper::file_exists_check( 'course_default_image/' . $settings->course_default_image))
          {
            $url = AWS_PATH_SHOW . '/course_default_image/' . $settings->course_default_image;
          }
          return $url;
      }catch(\Exception $e){

      }
    }

    function examStatusForUpdate($examination_id = null)
    {
        $current_datetime = date('Y-m-d H:i:s'); //'2025-11-11 12:00:00';
        $sql = DB::table('adm_tran_examination')->where('adm_tran_examination.examination_id', $examination_id);
        $sql = $sql->join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id");
        $sql = $sql->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

            $join->on('elps.examination_id', '=', 'asgn_exm.examination_id')
    
                 ->orOn('elps.course_structure_content_session_id', '=', 'asgn_exm.course_structure_content_session_id')
    
                 ->orOn('elps.routine_lesson_plan_session_id', '=', 'asgn_exm.routine_lesson_plan_session_id')
    
                 ->orOn('elps.course_survey_header_id', '=', 'asgn_exm.course_survey_header_id');
    
        });
        $sql = $sql->selectRaw("asgn_exm.assign_exam_student_id,adm_tran_examination.exam_type,
            CASE 
            WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
            WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 
            WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NULL AND adm_tran_examination.end_time < '".$current_datetime."') THEN 'expired' 
            WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
        END AS exam_scheduled_status");
        return  $sql->first();
    }

    function buildConcatPart($maximumDepth)
    {
      $concatParts = [];
      for ($i = $maximumDepth; $i > 1; $i--) {
          $concatParts[] = "IF(as{$i}.name IS NOT NULL, CONCAT(as{$i}.name, ' / '), '')";
      }
      return ($concatParts) ? implode(', ', $concatParts) : "' '";
    }

    function checkMailConfiguration($key,$client_id=NULL)
    {
      $response = "n";
      if(!$client_id) {
        $client_id = Auth::user()->client_id;
      }
      $settingsVariable = DB::table('adm_client_settings_value')->where('client_id', $client_id);
      if($settingsVariable->exists()) {
        $response = (string)$settingsVariable->first()->{$key};
      }
      return $response;
    }


    function notificationTray(){
        $notification = NotificationUser::join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_users.notification_header_id')
        ->join('adm_trn_notification_messages as nm', 'nm.notification_header_id', '=', 'nh.notification_header_id')
        ->join('users as u', 'u.id', '=', 'adm_trn_notification_users.user_id')
        ->where('adm_trn_notification_users.is_seen', 'n')
        ->where('adm_trn_notification_users.is_sent', 'y')
        ->where('nh.platform', 's')
        ->where('adm_trn_notification_users.client_id', Auth::user()->client_id)
        ->where('adm_trn_notification_users.user_id', Auth::user()->id)
        ->select('adm_trn_notification_users.is_seen', 'nm.msg_title', 'nm.msg_body', 'adm_trn_notification_users.notification_user_id', 'nm.notification_message_id','u.user_img', 'u.full_name', 'adm_trn_notification_users.created_at')
        ->orderBy('nh.created_at', 'desc');

        
        $data['total_new_notification'] = $notification->count();
        $data['new_notification'] = $notification->take(5)->get();
        
        return $data;
    }

    function termTray(){
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $clientId = $client_id ?? Auth::User()->client_id;
        
        $terms = Terms::select('adm_trn_term.term_id', 'adm_trn_term.term_name')
            ->join('courses', 'courses.term_id', '=', 'adm_trn_term.term_id')
            ->where('adm_trn_term.client_id', $clientId);
        
        if (!empty($parentChildAccount)) {
            $terms->whereIn('adm_trn_term.academic_struct_id', $parentChildAccount);
        }
        
        return $terms->distinct()->get();
    }

    function formatMinutes($totalMinutes) {
      $seconds = $totalMinutes * 60;
      
      $days = floor($seconds / 86400); // 86400 seconds in a day
      $seconds %= 86400;
  
      $hours = floor($seconds / 3600); // 3600 seconds in an hour
      $seconds %= 3600;
  
      $minutes = floor($seconds / 60); // 60 seconds in a minute
      $seconds %= 60;
  
      $formattedTime = '';
  
      if ($days > 0) {
          $formattedTime .= $days . ' days';
          if ($hours > 0) {
              $formattedTime .= ', ' . $hours . ' hours';
          }
      } elseif ($hours > 0) {
          $formattedTime .= $hours . ' hours';
      }
  
      if ($minutes > 0 || (!$formattedTime && $seconds > 0)) {
          $formattedTime .= ($formattedTime ? ', ' : '') . $minutes . ' minutes';
      }
  
      if ($seconds > 0) {
          $formattedTime .= ($formattedTime ? ', ' : '') . $seconds . ' seconds';
      }
  
      return $formattedTime;
  }

//   function formatTimeDifference($startDateTime, $endDateTime) {
//     // Parse the start and end datetime strings into DateTime objects
//     $start = new DateTime($startDateTime);
//     $end = new DateTime($endDateTime);

//     // Calculate the difference
//     $interval = $start->diff($end);

//     // Extract the difference into days, hours, minutes, and seconds
//     $days = $interval->d;
//     $hours = $interval->h;
//     $minutes = $interval->i;
//     $seconds = $interval->s;

//     // Build the formatted time difference
//     $formattedTime = '';

//     if ($days > 0) {
//         $formattedTime .= $days . ' days';
//         if ($hours > 0) {
//             $formattedTime .= ' ' . $hours . ' hrs';
//         }
//     } elseif ($hours > 0) {
//         $formattedTime .= $hours . ' hrs';
//     }

//     if ($minutes > 0 || (!$formattedTime && $seconds > 0)) {
//         $formattedTime .= ($formattedTime ? ' ' : '') . $minutes . ' mins';
//     }

//     // if ($seconds > 0) {
//     //     $formattedTime .= ($formattedTime ? ', ' : '') . $seconds . ' seconds';
//     // }

//     return $formattedTime;
// }

function formatTimeDifference($startDateTime, $endDateTime) {
    // Parse the start and end datetime strings into DateTime objects
    $start = new DateTime($startDateTime);
    $end = new DateTime($endDateTime);
    
    // Calculate the difference
    $interval = $start->diff($end);
    
    // Extract the difference into days, hours, minutes, and seconds
    $days = $interval->d;
    $hours = $interval->h;
    $minutes = $interval->i;
    $seconds = $interval->s;
    
    // Build the formatted time difference
    if ($interval->days >= 1) {
        return $days . ' day' . ($days > 1 ? 's' : '');
    } else {
        $formattedTime = [];
        if ($hours > 0) {
            $formattedTime[] = $hours . ' hr' . ($hours > 1 ? 's' : '');
        }
        if ($minutes > 0) {
            $formattedTime[] = $minutes . ' min' . ($minutes > 1 ? 's' : '');
        }
        return implode(' ', $formattedTime);
    }
  }

  if (!function_exists('formatNumber')) {
    function formatNumber($number)
    {
        // Check if the string contains a "/" (fraction)
        if (strpos($number, '/') !== false) {
            // Split the numerator and denominator
            $parts = explode('/', $number);
            $formatted = [];

            foreach ($parts as $part) {
                $formatted[] = strpos($part, '.') !== false
                    ? rtrim(rtrim($part, '0'), '.')
                    : $part;
            }

            return implode('/', $formatted);
        }

        // Normal number formatting
        return strpos($number, '.') !== false ? rtrim(rtrim($number, '0'), '.') : $number;
    }
  }




function getLessonPlanexaminationStateForStudent($examination_id, $examination_lesson_plan_id = null)
{

    $rand_student_id = Auth::User()->id;    

    $current_datetime = date('Y-m-d H:i:s');

    $sql_obj = 	ExaminationModel::join("adm_tran_assign_exam_student as asgn_exm", "asgn_exm.examination_id", "=", "adm_tran_examination.examination_id")
                            ->join("adm_mst_examination_name", "adm_mst_examination_name.examination_name_id", "=", "adm_tran_examination.examination_name_id")
                            ->join("adm_mst_examination_configuration as exm_config", "exm_config.examination_configuration_id", "=", "adm_tran_examination.exam_configuration_id")
                                ->where('adm_tran_examination.examination_id', '=', $examination_id)
                                ->where('asgn_exm.student_id', '=',$rand_student_id)


                            ->leftjoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) use($examination_lesson_plan_id){
                            $join->on('elps.routine_lesson_plan_session_id','asgn_exm.routine_lesson_plan_session_id')
                            ->where('elps.examination_lesson_plan_id',$examination_lesson_plan_id);
                            })


                            ->leftjoin('adm_mst_examination_lesson_plan as elp', function($join) use($examination_id) {
                            $join->on('elp.examination_lesson_plan_id','elps.examination_lesson_plan_id')
                            ->where('elp.examination_id', $examination_id);
                            });
     


    $sql_obj = $sql_obj->selectRaw("adm_tran_examination.examination_id, adm_tran_examination.exam_configuration_id, adm_tran_examination.name as exam_name, elps.start_time, adm_tran_examination.have_grace_time, adm_tran_examination.grace_time, elps.end_time, adm_tran_examination.is_fixed_end_time, adm_tran_examination.instruction, adm_tran_examination.result_publish_type, adm_tran_examination.publish_time, asgn_exm.assign_exam_student_id,asgn_exm.start_time as exam_start_time, asgn_exm.is_paused, COALESCE(asgn_exm.time_elapsed,0), asgn_exm.end_at as exam_end_at,
    IFNULL(adm_tran_examination.duration,TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) as duration,
    IF(adm_tran_examination.duration, least((adm_tran_examination.duration-COALESCE(asgn_exm.total_time_elapsed,0)), TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time)), (TIMESTAMPDIFF(minute, '".$current_datetime."', elps.end_time) - COALESCE(asgn_exm.total_time_elapsed,0))) as duration_pending,
    adm_mst_examination_name.name,adm_tran_examination.exam_type,exm_config.total_marks,elps.result_process_status,exm_config.exam_review_by_student");

    $sql_obj = $sql_obj->selectRaw("CASE WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'yet_to_start'
    WHEN(asgn_exm.start_time IS NOT NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NULL AND '".$current_datetime."' BETWEEN elps.start_time AND elps.end_time) THEN 'resume_exam'
            WHEN(asgn_exm.start_time IS NULL AND asgn_exm.end_at IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND '".$current_datetime."' BETWEEN elps.start_time AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE)) THEN 'yet_to_start' 
            WHEN(elps.start_time > '".$current_datetime."') THEN 'upcoming' 
            WHEN(elps.start_time < '".$current_datetime."' AND asgn_exm.end_at IS NOT NULL) THEN 'completed' 
            WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NULL AND elps.end_time < '".$current_datetime."') THEN 'expired' 
            WHEN(asgn_exm.start_time IS NULL AND adm_tran_examination.grace_time IS NOT NULL AND DATE_ADD(elps.start_time,INTERVAL adm_tran_examination.grace_time MINUTE) < '".$current_datetime."') THEN 'expired'
    END AS exam_scheduled_status");
    
    //$sql_obj->where('exam_scheduled_status',1);

    $sql_obj = $sql_obj->orderBy('elps.start_time', 'ASC');

    // Print the query and bindings
    // dd($sql_obj->toSql(), $sql_obj->getBindings());
    
    return  $sql_obj->first();
}

function formatSecondsToMinutesSeconds($seconds) {
    $minutes = floor($seconds / 60);
    $remainingSeconds = $seconds % 60;
    return sprintf("%d:%02d", $minutes, $remainingSeconds);
}

function encodeIdentificationNumber($id) {
  return str_replace('/','---',$id);
}

function decodeIdentificationNumber($id) {
  return str_replace('---','/',$id);
}

function getUserTypeByAPI($id)
{
  return User::find($id)->user_type_mobile;
}

function getMimeFromExtension($filename)
{
  $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

  $map = [
    'pdf' => 'application/pdf',
    'jpg' => 'image/jpeg',
    'jpeg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'doc' => 'application/msword',
    'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
  ];

  return $map[$ext] ?? 'application/octet-stream';
}
