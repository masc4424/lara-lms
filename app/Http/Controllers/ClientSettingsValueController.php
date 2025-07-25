<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ClientSettingsValueModel;
use Auth;
use Validator;
use DB;
use Session;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

class ClientSettingsValueController extends Controller
{
  public function index(Request $request)
  {
    $settings = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first();

    if($request->isMethod('post'))
    {
      $rules = [
        'course_default_image' => 'image|mimes:jpeg,jpg,png,gif|max:2000',
        'user_profile_default_image' => 'image|mimes:jpeg,jpg,png,gif|max:2000'
      ];

      $validator = Validator::make($request->all(), $rules);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }

      DB::beginTransaction();
      try
      {
        $filename1 = '';
        $filename2 = '';
        if($request->file('course_default_image')){
            $file1 = $request->file('course_default_image');
            
            //Upload image
            $filename1 = ImageHelper::file_upload($file1,'course_default_image',$settings->course_default_image);
        }
        if($request->file('user_profile_default_image')){
            $file2 = $request->file('user_profile_default_image');
            
            // File Name
            $filename2 = ImageHelper::file_upload($file2,'user_profile_default_image',$settings->user_profile_default_image);
            
        }

        $saveData = [
          'back_log_routine_enabled' => isset($request->back_log_routine_enabled) ? 'y' : 'n',
          'single_user_onboarding_mail' => isset($request->single_user_onboarding_mail) ? 'y' : 'n',
          'bulk_user_onboarding_mail' => isset($request->bulk_user_onboarding_mail) ? 'y' : 'n',
          'course_activation_mail' => isset($request->course_activation_mail) ? 'y' : 'n',
          'notification_mail' => isset($request->notification_mail) ? 'y' : 'n',
          //'user_img_sync_with_ai' => isset($request->user_img_sync_with_ai) ? 'y' : 'n',
          //'user_attendance_with_ai' => isset($request->user_attendance_with_ai) ? 'y' : 'n',
          // 'ai_image_proctoring' => isset($request->ai_image_proctoring) ? 'y' : 'n',
          // 'ckeditor_image_upload_as_base64' => isset($request->ckeditor_image_upload_as_base64) ? 'y' : 'n',
          // 'enable_s3_configuration' => isset($request->enable_s3_configuration) ? 'y' : 'n',
          // 'activity_log_enable' => isset($request->activity_log_enable) ? 'y' : 'n',
          // 'activity_log_enable_with_third_party_api_enable' => isset($request->activity_log_enable_with_third_party_api_enable) ? 'y' : 'n',
          'lesson_plan_assesment_quiz_assign_student_manually' => isset($request->lesson_plan_assesment_quiz_assign_student_manually) ? 'y' : 'n',
          //'is_slot_specific_schedule' => isset($request->is_slot_specific_schedule) ? 'y' : 'n',
          //'enable_gps_for_attendance' => isset($request->enable_gps_for_attendance) ? 'y' : 'n',
          // 'exam_screen_name' => $request->exam_screen_name,
          //'section_create_method' => $request->section_create_method,
          //'student_assign_course_section' => $request->student_assign_course_section,
          //'is_program_tagging' => isset($request->is_program_tagging) ? 'y' : 'n',
          //'has_course_mentor' => isset($request->has_course_mentor) ? 'y' : 'n',
          //'sync_central_domain_enable' => isset($request->sync_central_domain_enable) ? 'y' : 'n',
          'client_id'=>Auth::User()->client_id,
          'is_active'=>'y',
          'created_by'=>Auth::User()->id          
        ];
        if($filename1!=''){
          $saveData['course_default_image']=$filename1;
        }
        if($filename2!=''){
          $saveData['user_profile_default_image']=$filename2;
        }
        $checkolddata = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->count();
        if(isset($checkolddata) && $checkolddata > 0)
        {
          $insertId = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->update($saveData);
          $updateId = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->pluck('settings_value_id')->first();
          ActivityLog::create_activity_log('update', 'Client Settings Value', $updateId);
        }
        else
        {
          $insertId = ClientSettingsValueModel::insertGetId($saveData);
          ActivityLog::create_activity_log('create', 'Client Settings Value', $insertId);
        }
        
        if($insertId)
        {
          DB::commit();
          if($request->ajax())
          {
            return true;
          }
          else
          {
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Settings')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>__('adminstaticword.Settings').' '.__('adminstaticword.Variable')]));
            return redirect(Route('client_settings.index'));            
          }
        }
        else
        {
          Session::flash('error',trans('flash.AddError'));
          return redirect(Route('client.created'));
        }

      }
      catch(\Throwable $e)
      {
        DB::rollback();
        Session::flash('error',trans('flash.AddError'));
        return redirect()->back();
      }


    }
    else
    {
      $this->data['settings'] = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first();
      $this->data['route_list'] = route('admin.index');
      $this->data['title'] = __('adminstaticword.Settings');
      return view(theme_admin.'.client_settings_value.index',$this->data);
    }      
  }
}