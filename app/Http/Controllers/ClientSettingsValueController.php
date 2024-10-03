<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\ClientSettingsValueModel;
use Auth;
use Validator;
use DB;
use Session;

class ClientSettingsValueController extends Controller
{
  public function index(Request $request)
  {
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
            // File extension
            $extension1 = $file1->getClientOriginalExtension();
            // File Name
            $filename1 = time().rand(1,99).'.'.$extension1;
            // File upload location
            $location1 = AWS_PATH.'/course_default_image/';
            // Upload file

            $file1->move($location1,$filename1);
        }
        if($request->file('user_profile_default_image')){
            $file2 = $request->file('user_profile_default_image');
            // File extension
            $extension2 = $file2->getClientOriginalExtension();
            // File Name
            $filename2 = time().rand(1,99).'.'.$extension2;
            // File upload location
            $location2 = AWS_PATH.'/user_profile_default_image/';
            // Upload file
            $file2->move($location2,$filename2);
        }

        $saveData = [
          'single_user_onboarding_mail' => isset($request->single_user_onboarding_mail) ? 'y' : 'n',
          'bulk_user_onboarding_mail' => isset($request->bulk_user_onboarding_mail) ? 'y' : 'n',
          'course_activation_mail' => isset($request->course_activation_mail) ? 'y' : 'n',
          'notification_mail' => isset($request->notification_mail) ? 'y' : 'n',
          'user_img_sync_with_ai' => isset($request->user_img_sync_with_ai) ? 'y' : 'n',
          'user_attendance_with_ai' => isset($request->user_attendance_with_ai) ? 'y' : 'n',
          'ckeditor_image_upload_as_base64' => isset($request->ckeditor_image_upload_as_base64) ? 'y' : 'n',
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
        }
        else
        {
          $insertId = ClientSettingsValueModel::insert($saveData);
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
      return view(view_admin.'.client_settings_value.index',$this->data);
    }      
  }
}
