<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Auth;
use App\User;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Meeting;
use DateTime;
use DateTimeZone;
use App\Categories;
use App\Course;
use Illuminate\Support\Facades\Log;
use File;
use Image;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Helpers\ImageHelper;
use App\RoutineModel;
use App\OMPDetailsModel;
use App\OMPRoutineModel;
use App\OmpTransactionModel;
use App\OmpAttendanceModel;

class ZoomController extends Controller
{
    public function dashboard(Request $request){
      if(Auth::user()->role == 'admin' || Auth::user()->role == 'instructor'){
        if(Auth::user()->jwt_token != '' && Auth::user()->zoom_email != ''){
          $token = Auth::user()->jwt_token;
          $email = Auth::user()->zoom_email;
          $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.zoom.us/v2/users/$email",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_HTTPHEADER => array(
            "authorization: Bearer $token"
          ),
        ));

        $profile = curl_exec($curl);
        $profile = json_decode($profile,true);

        $err = curl_error($curl);

        curl_close($curl);

        if(isset($profile['code']) && $profile['code'] != 200){
          return $profile['message'];
        }
        

          $curl = curl_init();
          
        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.zoom.us/v2/users/".Auth::user()->zoom_email."/meetings?page_number=1&page_size=30&type=scheduled",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_HTTPHEADER => array(
            "authorization: Bearer $token"
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);



        $response = json_decode($response,true);

        if(isset($response['code']) && $response['code'] != 200){
          return $response['message'];
        }

        curl_close($curl);

        $currentPage = LengthAwarePaginator::resolveCurrentPage();

            $itemCollection = collect($response['meetings']);

             $itemCollection = $itemCollection->sortByDesc('created_at');

            // Define how many items we want to be visible in each page
            $perPage = 30;

            // Slice the collection to get the items to display in current page
            $currentPageItems = $itemCollection->slice(($currentPage * $perPage) - $perPage, $perPage)->all();

            // Create our paginator and pass it to the view
            $paginatedItems = new LengthAwarePaginator($currentPageItems, count($itemCollection) , $perPage);

            // set url path for generted links
            $paginatedItems->setPath($request->url());

            
          
              
        if ($err) {
          return view('zoom.index')->with('deleted',$err);
        } else {
           $meetings =  $paginatedItems;
          return view('zoom.index',compact('meetings','profile'));
        }
          
        }else{
          return redirect()->route('zoom.setting')->with('delete','Zoom Token or email not found !');
        }
      }else{
        return abort(403, 'Unauthorized action.');
      }
      
    }

    public function updateToken(Request $request){
      $query = User::where('id','=',Auth::user()->id)->update(['jwt_token' => $request->jwt_token, 'zoom_email' => $request->zoom_email]);

      if($query){
        return redirect()->route('zoom.index')->with('success','Token details updated successfully !');
      }else{
        return back()->with('deleted','Error updating details !');
      }
    }

    public function setting(){
      return view('zoom.setting');
    }

    public function create(){
      if(Auth::User()->role == "admin"){
        $course = Course::where('status', '1')->get();
      }
      else{
        $course = Course::where('status', '1')->where('user_id', Auth::User()->id)->get();
      }
      
      return view('zoom.create', compact('course'));
    }

    public function delete($id){
      $curl = curl_init();
      $token = Auth::user()->jwt_token;
      curl_setopt_array($curl, array(
      CURLOPT_URL => "https://api.zoom.us/v2/meetings/$id",
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => "",
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 30,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => "DELETE",
      CURLOPT_HTTPHEADER => array(
        "authorization: Bearer $token"
      ),
    ));

    $response = curl_exec($curl);
    $err = curl_error($curl);

    curl_close($curl);

    if($response == ''){
      Meeting::where('meeting_id', $id)->delete();
      return redirect()->route('zoom.index')->with('success','Meeting Deleted successfully !');
    }else{
      return back()->with('deleted',$response);
    }



    }

    public function store(Request $request){
      
      // return $request;

      $request->validate([
        'topic' => 'required',
      ]);




        if($file = $request->file('image')) 
        { 
          
          $path = 'images/zoom/';

          if(!file_exists(public_path().'/'.$path)) {
            
            $path = 'images/zoom/';
            File::makeDirectory(public_path().'/'.$path,0777,true);
          }    
          $optimizeImage = Image::make($file);
          $optimizePath = public_path().'/images/zoom/';
          $image = time().$file->getClientOriginalName();
          $optimizeImage->save($optimizePath.$image, 72);

          $input['image'] = $image;

          $zoom_image = $image;
          
        }
        else
        {
          $zoom_image = NULL;
        }


        $email = Auth::user()->zoom_email;
        $token = Auth::user()->jwt_token;
         // $start_time = date('Y-m-d\TH:i:s', strtotime($request->start_time));

         if($request->timezone == 'None'){
          $timezone = '';
         }else{
          $timezone = $request->timezone;
         }

         if(isset($request->host_video)){
            $host_video = "true";
         }else{
            $host_video = "false";
         }
         
         if(isset($request->host_video)){
            $participant_video = "true";
         }else{
            $participant_video = "false";
         }

         if(isset($request->join_before_host)){
            $join_before_host = "true";
         }else{
            $join_before_host = "false";
         }
         
         if(isset($request->mute_upon_entry)){
            $mute_upon_entry  = "true";
         }else{
           $mute_upon_entry  = "false";
         }
         
         if(isset($request->registrants_email_notification)){
           $registrants_email_notification = "true";
         }else{
            $registrants_email_notification = "false";
         }

         if(isset($request->recurring)){
          $start_time = '';
          $duration = '';
          $type  = "3";
         }else{
          $start_time = date('Y-m-d\TH:i:s', strtotime($request->start_time));
          $duration = $request->duration;
          $type  = "2";
         }


         
         $curl = curl_init();

          curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.zoom.us/v2/users/$email/meetings",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "POST",
            CURLOPT_POSTFIELDS => "{\"topic\":\"$request->topic\",\"type\":\"$type\",\"start_time\":\"$start_time\",\"duration\":\"$duration\",\"timezone\":\"$timezone\",\"password\":\"$request->password\",\"agenda\":\"$request->agenda\",\"settings\":{\"host_video\":\"$host_video\",\"participant_video\":\"$participant_video\",\"cn_meeting\":\"false\",\"in_meeting\":\"false\",\"join_before_host\":\"$join_before_host\",\"mute_upon_entry\":\"$mute_upon_entry\",\"watermark\":\"false\",\"use_pmi\":\"false\",\"approval_type\":\"1\",\"registration_type\":\"2\",\"audio\":\"both\",\"auto_recording\":\"none\",\"enforce_login\":\"false\",\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"global_dial_in_countries\":[\"\"],\"registrants_email_notification\":\"$registrants_email_notification\"}}",
            CURLOPT_HTTPHEADER => array(
              "authorization: Bearer $token",
              "content-type: application/json",
              "accept: application/json" // fsms adding to get error in json
            ),
          ));
         
          $response = curl_exec($curl);
          $err = curl_error($curl);
         
          $response = json_decode($response,true);
          
          curl_close($curl);
 
          if(isset($response['code'])){
            if($response['code'] != 200){
                 Log::debug('==ZOOM ERROR==: '.print_r($response, TRUE));
                 return redirect()->route('zoom.index')->with('delete',$response['message'].'Error: '.array_values($response['errors'])[0]['message']);
              }
          }

          

          $utc = isset($response['start_time']) ? $response['start_time'] : NULL;
          $dt = new DateTime($utc);
          
          //fsms adding log
          Log::debug('timezone coming from Zoom  Meeting is: '. $response['timezone']);
         
          
          
          $tz = new DateTimeZone($response['timezone']); // or whatever zone you're after
          
          
          $dt->setTimezone($tz);
          
          $meeting_time = $dt->format('Y-m-d H:i:s');


          if(isset($request->link_by))
          {
            $link_by = 'course';
            $course_id = $request['course_id'];
          }
          else
          {
            $link_by = NULL;
            $course_id = NULL;
          }

          if(isset($response['settings']['contact_email']))
          {
            $owner_id = $response['settings']['contact_email'];
          }
          else
          {
            $owner_id = $response['host_email'];
          }


          $created_meeting = Meeting::create([
              'meeting_id' => $response['id'],
              'user_id' => Auth::User()->id,
              'owner_id' => $owner_id,
              'meeting_title' => $response['topic'],
              'start_time' => $meeting_time,
              'zoom_url' => $response['start_url'],
              'link_by' => $link_by,
              'course_id' => $course_id,
              'type' => $response['type'],
              'agenda' => $response['agenda'],
              'image' => $zoom_image,
              'created_at'  => \Carbon\Carbon::now()->toDateTimeString(),
              'updated_at'  => \Carbon\Carbon::now()->toDateTimeString(),
              ]
          );
          

          return redirect()->route('zoom.show',$response['id'])->with('success',"Meeting Created successfully !");
    }

    public function edit($mettingid){

        $curl = curl_init();
        $token = Auth::user()->jwt_token;
        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.zoom.us/v2/meetings/$mettingid",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_HTTPHEADER => array(
            "authorization: Bearer $token"
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        $response = json_decode($response,true);

        if(isset($response['code']) && $response['code'] != 200){
            return redirect()->route('zoom.index')->with('delete',$response['message']);
        }

        $meeting = Meeting::where('meeting_id', $mettingid)->first();


       
        if(Auth::User()->role == "admin"){
          $course = Course::where('status', '1')->get();
        }
        else{
          $course = Course::where('status', '1')->where('user_id', Auth::User()->id)->get();
        }

        // return $response;

        return view('zoom.edit',compact('response', 'meeting', 'course'));


    }

    public function updatemeeting(Request $request,$meetingid){




        $request->validate([
            'topic' => 'required',
        ]);

 
         $start_time = date('Y-m-d\TH:i:s', strtotime($request->start_time));

         $timezone = $request->timezone;

          

          if($file = $request->file('image'))
          {
            // return $request;

              $path = 'images/zoom/';

              if(!file_exists(public_path().'/'.$path)) {
                
                $path = 'images/zoom/';
                File::makeDirectory(public_path().'/'.$path,0777,true);
              }   

              if($request->image != null) {
                  $content = @file_get_contents(public_path().'/images/zoom/'.$request->image);
                  if ($content) {
                    unlink(public_path().'/images/zoom/'.$request->image);
                  }
              }

              $optimizeImage = Image::make($file);
              $optimizePath = public_path().'/images/zoom/';
              $image = time().$file->getClientOriginalName();
              $optimizeImage->save($optimizePath.$image, 72);

              $input['image'] = $image;
          }



         

         if(isset($request->host_video)){
            $host_video = "true";
         }else{
            $host_video = "false";
         }
         
         if(isset($request->host_video)){
            $participant_video = "true";
         }else{
            $participant_video = "false";
         }

         if(isset($request->join_before_host)){
            $join_before_host = "true";
         }else{
            $join_before_host = "false";
         }
         
         if(isset($request->mute_upon_entry)){
            $mute_upon_entry  = "true";
         }else{
           $mute_upon_entry  = "false";
         }
         
         if(isset($request->registrants_email_notification)){
           $registrants_email_notification = "true";
         }else{
            $registrants_email_notification = "false";
         }

         if(isset($request->recurring)){
          $start_time = '';
          $duration = '';
          $type  = "3";
         }else{
          $start_time = date('Y-m-d\TH:i:s', strtotime($request->start_time));
          $duration = $request->duration;
          $type  = "2";
         }
         
         $token = Auth::user()->jwt_token;
         $curl = curl_init();

          curl_setopt_array($curl, array(
            CURLOPT_URL => "https://api.zoom.us/v2/meetings/$meetingid",
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => "",
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 30,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => "PATCH",
            CURLOPT_POSTFIELDS => "{\"topic\":\"$request->topic\",\"type\":\"$type\",\"start_time\":\"$start_time\",\"duration\":\"$request->duration\",\"timezone\":\"$timezone\",\"password\":\"$request->password\",\"agenda\":\"$request->agenda\",\"settings\":{\"host_video\":\"$host_video\",\"participant_video\":\"$participant_video\",\"cn_meeting\":\"false\",\"in_meeting\":\"false\",\"join_before_host\":\"$join_before_host\",\"mute_upon_entry\":\"$mute_upon_entry\",\"watermark\":\"false\",\"use_pmi\":\"false\",\"approval_type\":\"1\",\"registration_type\":\"2\",\"audio\":\"both\",\"auto_recording\":\"none\",\"enforce_login\":\"false\",\"enforce_login_domains\":\"\",\"alternative_hosts\":\"\",\"global_dial_in_countries\":[\"\"],\"registrants_email_notification\":\"$registrants_email_notification\"}}",
            CURLOPT_HTTPHEADER => array(
              "authorization: Bearer $token",
              "content-type: application/json"
            ),
          ));


         

          $response = curl_exec($curl);
          $err = curl_error($curl);

          curl_close($curl);

          $response = json_decode($response,true);

          if(isset($response['code']) && $response['code'] != 200){
                return redirect()->route('zoom.index')->with('delete',$response['message']);
          }

          

          $utc = $request['start_time'];
          $dt = new DateTime($utc);
          $tz = new DateTimeZone($request['timezone']); // or whatever zone you're after
          $dt->setTimezone($tz);
          $meeting_time = $dt->format('Y-m-d H:i:s');


          if(isset($request->link_by))
          {
            $link_by = 'course';
            $course_id = $request['course_id'];
          }
          else
          {
            $link_by = NULL;
            $course_id = NULL;
          }




          Meeting::where('meeting_id', $meetingid)->update(
            array(
                
                'start_time'=> $meeting_time,
                'meeting_title'=> $request['topic'],
                'link_by'=> $link_by,
                'course_id'=> $course_id,
                'agenda' => isset($response['agenda']),
                'image' => isset($input['image']),
                'updated_at'  => \Carbon\Carbon::now()->toDateTimeString(),
            )
          );


          return redirect()->route('zoom.index')->with('success','Meeting Updated successfully !');
    }

    public function show($meetingid){
       $token = Auth::user()->jwt_token;
       $curl = curl_init();

        curl_setopt_array($curl, array(
          CURLOPT_URL => "https://api.zoom.us/v2/meetings/$meetingid",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_ENCODING => "",
          CURLOPT_MAXREDIRS => 10,
          CURLOPT_TIMEOUT => 30,
          CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
          CURLOPT_CUSTOMREQUEST => "GET",
          CURLOPT_HTTPHEADER => array(
            "authorization: Bearer $token"
          ),
        ));

        $response = curl_exec($curl);
        $err = curl_error($curl);

        curl_close($curl);

        $response = json_decode($response,true);

        if(isset($response['code']) && $response['code'] != 200){
            return redirect()->route('zoom.index')->with('delete',$response['message']);
        }

        return view('zoom.show',compact('response'));
    }



    public function detailpage(Request $request, $id)
    {
        $zoom = Meeting::where('id', $id)->first();
        if(!$zoom){
            return redirect('/')->with('delete','Meeting is ended !');
        }
        return view('front.zoom_detail', compact('zoom'));
    }



    public function fetchZoomMeetingDetails(Request $request, $routine_id = null)
    {

      //$routine_id = 1;  

      $routine_details = OMPDetailsModel::leftJoin('adm_tran_omp_routine as or','adm_tran_omp_details.omp_details_id','or.omp_details_id')      
      ->where('or.routine_id',$routine_id)->where('adm_tran_omp_details.is_active', 'y')
      ->select('adm_tran_omp_details.zoom_account_id','adm_tran_omp_details.zoom_client_id','adm_tran_omp_details.zoom_client_secret','adm_tran_omp_details.zoom_user_id','adm_tran_omp_details.omp_id','adm_tran_omp_details.omp_details_id','adm_tran_omp_details.client_id','or.zoom_id','or.omp_routine_id')->first();

      //dd($routine_details);

      $meeting_id = $routine_details->zoom_id;
      $userSec = $routine_details->zoom_client_id.':'.$routine_details->zoom_client_secret;
      $client_id_client_secret = base64_encode($userSec);

      // Auth Token Generate //
      $curl = curl_init();
      curl_setopt_array($curl, array(
        CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id='.$routine_details->zoom_account_id,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_HTTPHEADER => array(
          'Authorization: Basic '.$client_id_client_secret,
        ),
      ));
      $response = curl_exec($curl);
      curl_close($curl);
      $response=$response_temp = json_decode($response);
      if(isset($response->error))
      {
        return response()->json(['error' => 'Authentication Failed',]);
      }


      // Step 1: Get all UUIDs for this meeting 
      $Meeting_ins_curl = curl_init();
      curl_setopt_array($Meeting_ins_curl, [
          CURLOPT_URL => "https://api.zoom.us/v2/past_meetings/{$meeting_id}/instances",
          CURLOPT_RETURNTRANSFER => true,
          CURLOPT_HTTPHEADER => [
              'Authorization: Bearer '.$response->access_token,
          ],
      ]);

      $ins_response = curl_exec($Meeting_ins_curl);
      curl_close($Meeting_ins_curl);

      $instances = json_decode($ins_response, true);
      //dd($instances);
      if (isset($instances['meetings']) && count($instances['meetings']) > 0) {
          $allRecordings = []; $attendance = [];
          foreach ($instances['meetings'] as $instance) 
          {
              $uuid = $instance['uuid'];

              // Get recordings for each UUID
              $recording_curl = curl_init();
              curl_setopt_array($recording_curl, [
                  CURLOPT_URL => "https://api.zoom.us/v2/meetings/" . urlencode($uuid) . "/recordings",
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_HTTPHEADER => [
                      'Authorization: Bearer '.$response->access_token,
                  ],
              ]);

              $recordingResponse = curl_exec($recording_curl);
              curl_close($recording_curl);

              $recordingDetails = json_decode($recordingResponse, true);
              //dd($recordingDetails);
              if (isset($recordingDetails['recording_files'])) {
                  $allRecordings = array_merge($allRecordings, $recordingDetails['recording_files']);
              }


              // // Step 2: Get attendance for each instance
              $attendance_curl = curl_init();
              curl_setopt_array($attendance_curl, [
                  CURLOPT_URL => "https://api.zoom.us/v2/report/meetings/". urlencode($uuid) ."/participants?page_size=100", // Adjust page size as needed
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_HTTPHEADER => [
                      'Authorization: Bearer '.$response->access_token,
                  ],
              ]);

              $attendanceResponse = curl_exec($attendance_curl);
              curl_close($attendance_curl);

              $attendanceDetails = json_decode($attendanceResponse, true);

              // dd($attendanceDetails);
              if (isset($attendanceDetails['participants'])) {
                  $attendance[] = [
                      'uuid' => $uuid,
                      'participants' => $attendanceDetails['participants']
                  ];
              }
          }
          
          //dd($attendance);
          if(!empty($allRecordings)){
            $this->saveZoomRecording($allRecordings, $response->access_token, $routine_details);
          } 
          
          if(!empty($attendance)){
            $this->saveOMPAttendance($attendance, $response->access_token, $routine_details);
          }

          return response()->json(['success' => 'Recording downloaded successfully.',]);


      } else {
          return response()->json(['error' => 'No instances found for the meeting ID.',]);
          //dd("");
      }

    }

    function saveZoomRecording($allRecordings, $accessToken, $routine_details)
    {
      foreach($allRecordings as $key => $value)
      {
        // Step 1: Extract the recording file details
        $downloadUrl = $value['download_url'];
        $fileType = strtolower($value['file_extension']); // e.g., "MP4"
        $fileName = $routine_details->omp_routine_id.'_'.$value['id'] . '.' . $fileType; // Unique filename
        // Step 2: Download the file content
        $fileContent = Http::withHeaders([
            'Authorization' => 'Bearer ' . $accessToken,
        ])->get($downloadUrl);

        //dd($fileContent);   

        if ($fileContent->successful()) 
        {

          $duplicateCheck = OmpTransactionModel::where(['omp_routine_id' => $routine_details->omp_routine_id, 'recording_id' => $value['id']])->count();
          if($duplicateCheck < 1)
          {

            if($value['file_type'] == "MP4"){ // Video format commig from ZOOM and Audio format is MP4A(skipped)
              $filename = ImageHelper::video_file_upload($fileContent->body(), 'zoom_recordings',$fileName);
              
              $trn_data = array(
                'omp_routine_id'          => $routine_details->omp_routine_id,
                'recording_id'            => $value['id'],
                'uuid'                    => $value['meeting_id'],
                'recording_file'          => $filename,
                'recording_file_json'     => json_encode($value),
                'recording_start'         => $value['recording_start'],
                'recording_end'           => $value['recording_end'],
                'video_file_extension'    => $value['file_extension'],
                'video_file_type'         => $value['file_type'],
                'play_url'                => $value['play_url'],
                'download_url'            => $value['download_url'],
                'file_size'               => $value['file_size'],
                'recording_play_passcode' => isset($value['recording_play_passcode']) ? $value['recording_play_passcode'] : null,
                'client_id'               => $routine_details->client_id
              );

              $insert = OmpTransactionModel::insert($trn_data);

            }         

            // Delete recording from Zoom account after moving to s3 
            $recording_id = $value['id'];
            $meetingUUID = urlencode($value['meeting_id']);

            
            $delete_url = "https://api.zoom.us/v2/meetings/{$meetingUUID}/recordings/{$recording_id}";

            $delete_recording_curl = curl_init();
            curl_setopt_array($delete_recording_curl, [
                CURLOPT_URL => $delete_url,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => "",
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 30,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => "DELETE",
                CURLOPT_HTTPHEADER => [
                    "Authorization: Bearer {$accessToken}",
                ],
            ]);

            $delete_response = curl_exec($delete_recording_curl);
            $err = curl_error($delete_recording_curl);

            curl_close($delete_recording_curl);
            if ($err) {
              return "delete cURL Error #:" . $err;
            } 
            
          }
        } 
      }

      return true;

    }


    function saveOMPAttendance($attendance, $accessToken, $routine_details){
      $trn_data = [];
      foreach($attendance as $key => $value)
      {
        // Step 1: Extract the attendance data
        foreach($value['participants'] as $pkey => $participant){
          $userId = explode('|', $participant['name']);
          $trn_data[] = array(
            'uuid'                => $value['uuid'],
            'zoom_attendance_id'  => $participant['id'],
            'zoom_user_id'        => $participant['user_id'],
            'name'                => $participant['name'],
            'user_email'          => $participant['user_email'],
            'join_time'           => $participant['join_time'],
            'leave_time'          => $participant['leave_time'],
            'duration'            => $participant['duration'],
            'attentiveness_score' => $participant['attentiveness_score'],
            'failover'            => $participant['failover'],
            'status'              => $participant['status'],
            'groupId'             => $participant['groupId'],
            'customer_key'        => $participant['customer_key'],
            'participant_user_id' => isset($participant['participant_user_id']) ? $participant['participant_user_id'] : null,
            'omp_routine_id'      => $routine_details->omp_routine_id,
            'client_id'           => $routine_details->client_id,
            'user_id'             => $userId[1],
          );
        }      

      }      
      $insert = OmpAttendanceModel::insert($trn_data);
      return true;
    }





}
