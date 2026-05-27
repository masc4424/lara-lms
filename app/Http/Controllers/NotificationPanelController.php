<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\Terms;
use App\Models\NotificationHeader;
use App\Models\NotificationEntities;
use App\Models\NotificationMessages;
use App\Models\NotificationAttachment;
use App\Models\NotificationSelectiveMail;
use App\AcademicStructModel;
use App\RoleModel;
use App\Models\NotificationUser;
use App\common\Utils;
use DateTime;
use DataTables;
use Mail;
use App\CommonModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

class NotificationPanelController extends Controller
{
    public function inbox(Request $request)
    {
        $client_id = Auth::user()->client_id;
        $user_id = Auth::user()->id;
        if ($request->ajax()) 
        {
            try 
            {
                
               $notification = NotificationUser::join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_users.notification_header_id')
                ->join('adm_trn_notification_messages as nm', 'nm.notification_header_id', '=', 'nh.notification_header_id')
                ->leftJoin('adm_trn_notification_attachments as na', 'na.notification_message_id', '=', 'nm.notification_message_id')
                ->where('adm_trn_notification_users.client_id', $client_id)
                ->where('adm_trn_notification_users.is_sent', 'y')
                ->where('nh.platform', 's')                
                ->where('adm_trn_notification_users.user_id', $user_id);

                if($request->is_sent){
                    $notification = $notification->where('nh.is_sent','like','%'.$request->is_sent.'%');
                }
                if(($request->start_date) && ($request->end_date)){

                    $startDate = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d H:i:s') : null;
                    $endDate = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d H:i:s') : null;
                    $notification =$notification->whereBetween('nh.send_date_time', [$startDate, $endDate]);
                }                


                $notification = $notification->select('adm_trn_notification_users.is_seen', 'nm.msg_title', 'nm.msg_body', 'adm_trn_notification_users.notification_user_id', 'na.attachment','nm.notification_message_id', 'adm_trn_notification_users.user_id')
                ->orderBy('nh.created_at', 'desc');//->get();

                
                
                if($request->input('search.value')){
                    $notification = $notification->get();
                }
                                
                if(permissionCheck(['admin_notification_inbox_status_button', 'All Permission'])){    
                    $admin_notification_inbox_status_button = true;                    
                } else{
                    $admin_notification_inbox_status_button = false;
                }
                if(permissionCheck(['admin_notification_inbox_delete_button', 'All Permission'])){ 
                    $admin_notification_inbox_delete_button = true;                       
                } else{
                    $admin_notification_inbox_delete_button = false;
                }
                if(permissionCheck(['admin_notification_inbox_attachment_download_button', 'All Permission'])){   
                    $admin_notification_inbox_attachment_download_button = true;                     
                } else{
                    $admin_notification_inbox_attachment_download_button = false;
                }
                return DataTables::of($notification)
                ->addIndexColumn()

                ->addColumn('msg_title', function($row){
                    $msg_title = '<a href="'.route('notification.inbox_view', $row->notification_message_id).'">'.$row->msg_title.'</a>';
                    return $msg_title;
                })  

                ->addColumn('msg_body', function($row){
                    $msg_body = strip_tags($row->msg_body);
                    $truncated = $this->truncateText($msg_body, 50);

                    return '<span title="'.e($msg_body).'">'.$truncated.'</span>';

                })

                ->addColumn('action', function($row) use($admin_notification_inbox_status_button, $admin_notification_inbox_delete_button, $admin_notification_inbox_attachment_download_button){
                $btn = '';               
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($admin_notification_inbox_status_button){                        
                            $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->notification_user_id.'" data-inverse-status="'.($row->is_seen=='n' ? "y" : "n").'">'.($row->is_seen=='n' ? "Read" : "Unread").'</a>
                            <div class="dropdown-divider"></div>';
                        }
                        if($admin_notification_inbox_delete_button){                        
                            $btn.= '<a href="javascript:;" class="dropdown-item text-danger form-delete"  data-userid="'.$row->user_id.'" data-msgtitle="'.$row->msg_title.'" data-action="'.route('notification.notification_delete',$row->notification_user_id).'">Delete</a>';
                        }

                        
                            
                    $btn.= '</div>
                        </div>';
                    $file_path = '#';
                    if($row->attachment != null){
                        $file_path = ImageHelper::file_get_path('notification_file/'.$row->attachment);
                    }
                    // if(permissionCheck(['admin_notification_inbox_attachment_download_button', 'All Permission'])){                        
                    //     $btn.= '<a href="'.$file_path.'" target="_blank" class="btn btn-sm btn-icon" data-title="'. __("adminstaticword.Download") .' '. __('adminstaticword.Attachment').'">
                    //     <i class="text-primary fa-solid fa-paperclip"></i></a>';
                    // }
                    if($admin_notification_inbox_attachment_download_button){                        
                        $btn.= '<a href="'.route('notification.inbox_view', $row->notification_message_id).'" target="_blank" class="btn btn-sm btn-icon" data-title="'. __("adminstaticword.Download") .' '. __('adminstaticword.Attachment').'">
                        <i class="text-primary fa-solid fa-paperclip"></i></a>';
                    }
                    
                    return $btn;
                })
                ->rawColumns(['action','msg_body','msg_title'])
                ->make(true);
            }
            catch(Exception $e)
            {
                return null;
            }     
        } 
        else 
        {
            $this->data['notification_count'] = NotificationUser::where(['client_id' => Auth::user()->client_id, 'user_id' => Auth::user()->id])->count();
            return view(theme_admin.'.notification.inbox', $this->data);
        }   
    }

    public function inbox_view(Request $request, $id)
    {
        $this->data['message_detail'] = NotificationMessages::join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_messages.notification_header_id')
        ->join('adm_trn_notification_users as nu', function($join) {
            $join->on('nu.notification_header_id', '=', 'nh.notification_header_id')
            ->where('nu.user_id', Auth::user()->id);
        })

        ->leftJoin('adm_trn_notification_attachments as na', 'na.notification_message_id', '=', 'adm_trn_notification_messages.notification_message_id')
        
        ->where(['adm_trn_notification_messages.client_id' => Auth::user()->client_id, 'adm_trn_notification_messages.notification_message_id' => $id])
        ->select('adm_trn_notification_messages.*', 'na.attachment','nu.user_id','nh.notification_header_id')
        ->first();
        if(isset($this->data['message_detail']) && !empty($this->data['message_detail'])){
            $update = NotificationUser::where(['user_id' => $this->data['message_detail']->user_id, 'notification_header_id' => $this->data['message_detail']->notification_header_id])->update(['is_seen' => 'y']);
        }
        
        return view(theme_admin.'.notification.inbox_view', $this->data);
    }

    public function create_notification(Request $request)
    {
        if($request->isMethod('post')) 
        {  
            $rule  =  array(
				'msg_title' => 'required',
                'msg_body' => 'required'
			);
            $validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			}

            $filename = '';
            try {
                $is_scheduled = $request->input('is_scheduled');
                DB::beginTransaction();

                if($request->is_scheduled == 'l'){
                    $inputDatetime = $request->input('send_date_time');
                    $header_data['send_date_time'] = $inputDatetime;
                } else {
                    $header_data['send_date_time'] = date('Y-m-d H:i:s');
                    $header_data['is_sent'] = 'y';
                }
                $header_data['user_type'] = $request->user_type;
                $header_data['created_by'] = Auth::User()->id;
                $header_data['client_id'] = Auth::User()->client_id;
                $header_data['platform'] = $request->platform;
                $header_id = NotificationHeader::insertGetId($header_data);
                ActivityLog::create_activity_log('create', 'Notification Header', $header_id);


                if($header_id)
                {
                    $msg_data['notification_header_id'] = $header_id;
                    $msg_data['msg_title'] = $request->msg_title;
                    $msg_data['msg_body'] = $request->msg_body;
                    $msg_data['created_by'] = Auth::User()->id;
                    $msg_data['client_id'] = Auth::User()->client_id;

                    $msg_id = NotificationMessages::insertGetId($msg_data);

                    if($msg_id)
                    {
                        if($request->file('attachment')) 
                        {
                            $attachment_data = [];
                            $file = $request->file('attachment');
                            foreach ($file as $key => $value) 
                            {
                                $extension = $value->getClientOriginalExtension();
                                
                                // File Name
                                $filename = ImageHelper::file_upload($value,'notification_file');
                                
                               
                                $attachment_data[] = array(
                                    'notification_message_id' => $msg_id,
                                    'attachemnt_type' => $extension,
                                    'attachment' => $filename,
                                    'created_by' => Auth::User()->id,
                                    'client_id' => Auth::User()->client_id
                                    
                                );
                                
                            }
                            $notification_attchment = NotificationAttachment::insert($attachment_data);
                        }
                        ActivityLog::create_activity_log('create', 'Notification Messages', $msg_id);

                    }
                }

                if($request->user_type == "a") // a = all users, s = specific users 
                { 
                    
                    if($header_id){
                        $entity_data['notification_header_id'] = $header_id;
                        $entity_data['client_id'] = Auth::User()->client_id;
                        $entity_data['created_by'] = Auth::User()->id;
                        $entity_data['is_staff'] = $request->is_staff ? 'y' : 'n';
                        $entity_data['is_teacher'] = $request->is_teacher ? 'y' : 'n';
                        $entity_data['is_student'] = $request->is_student ? 'y' : 'n';

                        $entity_id = NotificationEntities::insertGetId($entity_data);  
                        ActivityLog::create_activity_log('create', 'Notification Entities', $entity_id);

                        $result = DB::select('call 	userSetForNotification('.$header_id.')');     
                        ActivityLog::create_activity_log('create', 'Notification Users', '-100');                   

                        DB::commit();
                        
                        // Email notification code here //

                       
                        if($header_data['platform'] == "e"){ // e = email notification    

                        $email_list =  NotificationUser::getNotificationUserList($header_id);
                        if($is_scheduled == 'n'){
                            $updateStatus = NotificationUser::updateNotificationSentStatus($header_id);
                            ActivityLog::create_activity_log('change notification sent status', 'Notification Users', '-100');
                        }

                        // Send email notification here //

                        $email_data['msg_title'] = $request->msg_title;
                        $email_data['msg_body'] = $request->msg_body;
                        $email_data['filename'] = $filename != '' ? ImageHelper::file_get_path('notification_file/'.$filename) : '';
                        $email_data['email_list'] = $email_list;

                        $notify_email = Utils::sendNotificationEmail($email_data);
                
                        // redirect after mail sent // 
                        return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);

                        } else {                           
                            if($is_scheduled == 'n'){
                                $updateStatus = NotificationUser::updateNotificationSentStatus($header_id);
                                ActivityLog::create_activity_log('change notification sent status', 'Notification Users', '-100');
                            }

                            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);
                        }  

                    } else {
                        DB::rollBack();
                        return \Response::json(['status' => 'false', 'errors'=> trans('flash.NotCreatedSuccessfully',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.NotCreatedSuccessfully',['title'=>$request->msg_title])]);
                    }                    

                } 
                else  // s = specific users
                {                    
                    if($header_id)
                    {
                        $entity_data = [];

                        if(isset($request->module) && !empty($request->module) && $request->module == "email")
                        {
                            $entity_data = array(
                                'notification_header_id' => $header_id,
                                'client_id' => Auth::User()->client_id,
                                'created_by' => Auth::User()->id,
                                'module' => isset($request->module) && !empty($request->module) ? $request->module : null,
                                'role_id' => isset($request->role_id) && !empty($request->role_id) ? $request->role_id : null,
                                'is_specific_role' => isset($request->is_specific_role) && !empty($request->is_specific_role) ? 'y' : 'n'
                            );

                            $entityInsert = NotificationEntities::insertGetId($entity_data);
                            ActivityLog::create_activity_log('create', 'Notification Entities', $entityInsert);
                            
                            $email_data = [];
                            if(isset($request->specific_role_user_email) && !empty($request->specific_role_user_email)){
                                
                                foreach($request->specific_role_user_email as $key => $value){
                                    $email_data[] = array(
                                        'notification_header_id' => $header_id,
                                        'client_id' => Auth::User()->client_id,
                                        'created_by' => Auth::User()->id,
                                        'email' => $value
                                    );
                                }
                                $emailInsert = NotificationSelectiveMail::insert($email_data);
                                ActivityLog::create_activity_log('create', 'Notification Selective Mail', '-100');
                                    
                            }
                            DB::commit();

                            $result = DB::select('call 	userSetForNotification('.$header_id.')');   
                            ActivityLog::create_activity_log('create', 'Notification Users', '-100');                                            

                            // Email notification code here //
                            
                            if($header_data['platform'] == "e"){ // e = email notification      

                            $email_list =  NotificationUser::getNotificationUserList($header_id);
                            if($is_scheduled == 'n'){
                                $updateStatus = NotificationUser::updateNotificationSentStatus($header_id); 
                                ActivityLog::create_activity_log('change notification sent status', 'Notification Users', '-100');  
                            }           

                            // Send email notification here //
                            $email_data['msg_title'] = $request->msg_title;
                            $email_data['msg_body'] = $request->msg_body;
                            //$email_data['filename'] = $filename != '' ? 'notification_file/'.$filename : '';
                            $email_data['filename'] = $filename != '' ? ImageHelper::file_get_path('notification_file/'.$filename) : '';
                            $email_data['email_list'] = $email_list;

                            $notify_email = Utils::sendNotificationEmail($email_data);

                    
                            // redirect after mail sent // 
                            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);

                            } else {
                                if($is_scheduled == 'n'){
                                    $updateStatus = NotificationUser::updateNotificationSentStatus($header_id); 
                                    ActivityLog::create_activity_log('change notification sent status', 'Notification Users', '-100');
                                }
                                return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);
                            }
                        } 
                        else 
                        {

                            if(isset($request->select_data) && !empty($request->select_data)){
                                $select_data = $request->select_data;
                                //dd($select_data);
                                foreach ($select_data as $key => $value) {
                                    
                                    $entity_data[] = array(
                                        'notification_header_id' => $header_id,
                                        'client_id' => Auth::User()->client_id,
                                        'created_by' => Auth::User()->id,

                                        'is_staff' => (isset($request->is_staff) && !empty($request->is_staff)) || (isset($select_data[$key]['is_staff']) && !empty($select_data[$key]['is_staff'])) ? 'y' : 'n',

                                        'is_teacher' => (isset($request->is_teacher) && !empty($request->is_teacher)) || (isset($select_data[$key]['is_teacher']) && !empty($select_data[$key]['is_teacher'])) ? 'y' : 'n',

                                        'is_student' => (isset($request->is_student) && !empty($request->is_student)) || (isset($select_data[$key]['is_student']) && !empty($select_data[$key]['is_student'])) ? 'y' : 'n',

                                        'module' => isset($request->module) && !empty($request->module) ? $request->module : null,
                                        'term_id' => isset($select_data[$key]['term_id']) && !empty($select_data[$key]['term_id']) ? $select_data[$key]['term_id'] : null,
                                        'courses_id' => isset($select_data[$key]['course_id']) && !empty($select_data[$key]['course_id']) ? $select_data[$key]['course_id'] : null,
                                        'section_id' => isset($select_data[$key]['section_id']) && !empty($select_data[$key]['section_id']) ? $select_data[$key]['section_id'] : null,
                                        'university_program_id' => isset($select_data[$key]['university_program_id']) && !empty($select_data[$key]['university_program_id']) ? $select_data[$key]['university_program_id'] : null,
                                        'program_id' => isset($select_data[$key]['program_id']) && !empty($select_data[$key]['program_id']) ? $select_data[$key]['program_id'] : null,

                                        'account_structure_id' => isset($select_data[$key]['account_structure_id']) && !empty($select_data[$key]['account_structure_id']) ? $select_data[$key]['account_structure_id'] : null,

                                    );
                                }

                                $entityInsert = NotificationEntities::insert($entity_data);
                                DB::commit();
                                
                                $result = DB::select('call 	userSetForNotification('.$header_id.')');
                                ActivityLog::create_activity_log('create', 'Notification Users', '-100');                                            
                               
                                // Email notification code here //
                                
                                if($header_data['platform'] == "e"){ // e = email notification     

                                $email_list =  NotificationUser::getNotificationUserList($header_id);
                                if($is_scheduled == 'n'){
                                    $updateStatus = NotificationUser::updateNotificationSentStatus($header_id);  
                                    ActivityLog::create_activity_log('change notification sent status', 'Notification Users', '-100');
                                }             

                                // Send email notification here //
                                $email_data['msg_title'] = $request->msg_title;
                                $email_data['msg_body'] = $request->msg_body;
                                //$email_data['filename'] = $filename != '' ? 'notification_file/'.$filename : '';
                                $email_data['filename'] = $filename != '' ? ImageHelper::file_get_path('notification_file/'.$filename) : '';
                                $email_data['email_list'] = $email_list;

                                $notify_email = Utils::sendNotificationEmail($email_data);
                        
                                // redirect after mail sent // 
                                return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);

                                } else {
                                    if($is_scheduled == 'n'){
                                        $updateStatus = NotificationUser::updateNotificationSentStatus($header_id);
                                        ActivityLog::create_activity_log('change notification sent status', 'Notification Users', '-100');
                                    }
                                    return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);
                                }  

                            }  else {
                                DB::rollback();
                                return \Response::json(['status' => 'false', 'errors'=> trans('flash.NotCreatedSuccessfully',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.NotCreatedSuccessfully',['title'=>$request->msg_title])]);
                            }

                        }
                                              
                    } 
                    else 
                    {
                        DB::rollBack();
                        return \Response::json(['status' => 'false', 'errors'=> trans('flash.NotCreatedSuccessfully',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.NotCreatedSuccessfully',['title'=>$request->msg_title])]);
                    }  
                }
            }
            catch(Exception $e) {
                DB::rollback(); 
                return back();
            }

        } else {
            $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);           
            $this->data['user_mails'] = User::join('adm_trn_academic_structure_user_role as sur', 'sur.user_id', '=', 'users.id')
            ->where('users.client_id', Auth::user()->client_id)
            ->pluck('users.email', 'users.email as email1')->all();
            return view(view_admin.'.notification.create_notification', $this->data);
        }
        
    }

    public function getCourseForm(Request $request)
    {
        $terms = Terms::getUserTerms(Auth::User()->user_type);

        $terms_html = '<option value="">Select Term</option>';
        foreach($terms as $key=> $value){
            $terms_html .= '<option value="'.$value->term_id.'" >'.$value->term_name.'</option>';
        }
        // Get the current counter from the request, or default to 1
        $counter = $request->input('counter');
    
        // Generate unique IDs using the counter
        $courseTermId = 'course_term_' . $counter;
        $courseSelectId = 'course_select_id_' . $counter;
        $select2SectionId = 'select2Section_' . $counter;

        $addCourse = '<li class="list-group-item d-flex justify-content-between flex-column border-top mt-2">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <i class="ti ti-x me-1 remove-course" style="cursor: pointer;"></i>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="emailBackdrop" class="form-label">Term<span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="'.$courseTermId.'" data-id="term_id" name="select_data['.$courseTermId.'][term_id]" class="form-select select2 filter_data" data-next-id="'.$courseSelectId.'" data-next-url="'.route('ajax.course_by_programterm_user').'" data-next-value=""  data-allow-clear="true" data-placeholder="Select Term" required>
                                        '.$terms_html.'
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="dobBackdrop" class="form-label">Course <span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="'.$courseSelectId.'" data-id="course_id" name="select_data['.$courseTermId.'][course_id]]" data-next-url="'.route('teacher.section_by_course').'" data-next-id="'.$select2SectionId.'"  class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select a course" required>
                                        <option value="">Select a Course</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="select2course" class="form-label">Section</label>
                                <div class="select2-secondary">
                                    <select id="'.$select2SectionId.'" name="select_data['.$courseTermId.'][section_id]" class="select2 form-select">
                                        <option value="all" selected>All</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </li>';
    
        return response()->json([
            'html' => $addCourse,
            'counter' => $counter + 1 // Increment the counter
        ]);
    }

    public function getProgramForm(Request $request)
    {
        $terms = Terms::getUserTerms(Auth::User()->user_type);

        $terms_html = '<option value="">Select Term</option>';
        foreach($terms as $key=> $value){
            $terms_html .= '<option value="'.$value->term_id.'" >'.$value->term_name.'</option>';
        }
        // Get the current counter from the request, or default to 1
        $counter = $request->input('counter');

        //getSemesterByTerm
        
        // Generate unique IDs using the counter
        $programTermId = 'program_term_' . $counter;
        $programSelectId = 'program_select_id_' . $counter;
        $semesterId = 'semesterId' . $counter;

        $addCourse = '<li class="list-group-item d-flex justify-content-between flex-column border-top mt-2">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <i class="ti ti-x me-1 remove-course" style="cursor: pointer;"></i>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="emailBackdrop" class="form-label">Term<span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="'.$programTermId.'" data-id="term_id" name="select_data['.$programTermId.'][term_id]" class="form-select select2 filter_multi" data-next-id="'.$programSelectId.'" data-next-url="'.route('ajax.getUniversityProgramByTerm').'" data-success-next-id="'.$semesterId.'" data-success-next-url="'.route('ajax.getProgramListByTerm').'" data-next-value="" data-allow-clear="true" data-placeholder="Select Term" required>
                                        '.$terms_html.'
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="dobBackdrop" class="form-label">Program <span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="'.$programSelectId.'" data-id="university_program_id" name="select_data['.$programTermId.'][university_program_id]]"  class="form-select select2 filter_data" data-allow-clear="true" data-placeholder="Select a course" required>
                                        <option value="">Select a Program</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label for="select2course" class="form-label">Semester</label>
                                <div class="select2-secondary">
                                    <select id="'.$semesterId.'" name="select_data['.$programTermId.'][program_id]" class="select2 form-select">
                                        <option value="all" selected>All</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </li>';
    
        return response()->json([
            'html' => $addCourse,
            'counter' => $counter + 1 // Increment the counter
        ]);
    }

    public function getAccountForm(Request $request)
    {
        // Get the current counter from the request, or default to 1
        $counter = $request->input('counter');
    
        // Generate unique IDs using the counter
        $accountId = 'account_select_id_' . $counter;
        $chkAccStaffId = 'chk_acc_staff_' . $counter;
        $chkAccTeacherId = 'chk_acc_teacher_' . $counter;
        $chkAccStudentId = 'chk_acc_student_' . $counter;

        $academic_structure = CommonModel::childAccountStructureWithName(Auth::user()->last_login_auth_struct);

        $account_html = '<option value="">Select Account</option>';
        foreach($academic_structure as $key=> $value){
            $account_html .= '<option value="'.$value->academic_struct_id.'" >'.$value->name.'</option>';
        }

    
        $addAccount = '<li class="list-group-item d-flex justify-content-between flex-column border-top mt-2">
                        <div class="row">
                            <div class="col-md-12 text-end">
                                <i class="ti ti-x me-1 remove-course" style="cursor: pointer;"></i>
                            </div>
                            <div class="col-md-12 mb-2">
                                <label for="$accountId" class="form-label">Account<span class="text-danger">*</span></label>
                                <div class="form-group">
                                    <select id="'.$accountId.'" name="select_data['.$accountId.'][account_structure_id]" class="form-select select2" data-allow-clear="true" data-placeholder="Select Account">
                                        '.$account_html.'
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="y" name="select_data['.$accountId.'][is_staff]" id="'.$chkAccStaffId.'" checked>
                                <label class="form-check-label" for="'.$chkAccStaffId.'"> Staff </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="y" name="select_data['.$accountId.'][is_teacher]" id="'.$chkAccTeacherId.'" checked>
                                <label class="form-check-label" for="'.$chkAccTeacherId.'"> Instructor </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="y" name="select_data['.$accountId.'][is_student]" id="'.$chkAccStudentId.'" checked>
                                <label class="form-check-label" for="'.$chkAccStudentId.'"> Learner </label>
                            </div>
                        </div>
                    </li>';
    
        return response()->json([
            'html' => $addAccount,
            'counter' => $counter + 1 // Increment the counter
        ]);
    }    
    

    public function sent(Request $request)
    {
        
        if ($request->ajax()) 
        {
            try 
            {
                
               $notification = NotificationHeader::join('adm_trn_notification_messages as nm', 'nm.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
                ->leftJoin('adm_trn_notification_attachments as na', 'na.notification_message_id', '=', 'nm.notification_message_id')
                ->where('adm_trn_notification_headers.client_id', Auth::user()->client_id)
                ->where('adm_trn_notification_headers.created_by', Auth::user()->id);

                if($request->is_sent){
                    $notification =$notification->where('adm_trn_notification_headers.is_sent','like','%'.$request->is_sent.'%');
                }
                if(($request->start_date) && ($request->end_date)){

                    $startDate = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d H:i:s') : null;
                    $endDate = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d H:i:s') : null;
                    $notification =$notification->whereBetween('adm_trn_notification_headers.send_date_time', [$startDate, $endDate]);
                }                


                $notification = $notification->select('adm_trn_notification_headers.is_sent', 'nm.msg_title', 'nm.msg_body', 'nm.notification_message_id', 'nm.notification_header_id','na.attachment')
                ->orderBy('adm_trn_notification_headers.created_at', 'desc');//->get();

                
                
                if($request->input('search.value')){
                    $notification = $notification->get();
                }
                      
                if(permissionCheck(['admin_notification_delete_button', 'All Permission'])){ 
                    $admin_notification_delete_button = true;                       
                } else{
                    $admin_notification_delete_button = false;
                }

                if(permissionCheck(['admin_notification_attachment_button','All Permission'])) {
                    $admin_notification_attachment_button = true;
                } else{
                    $admin_notification_attachment_button = false;
                }
                           
                return DataTables::of($notification)
                ->addIndexColumn()

                          
                ->addColumn('msg_body', function($row){
                    $msg_body = strip_tags($row->msg_body);
                    $truncated = $this->truncateText($msg_body, 50);

                    return '<span title="'.e($msg_body).'">'.$truncated.'</span>';

                })
                ->addColumn('action', function($row) use($admin_notification_delete_button, $admin_notification_attachment_button){
                $btn = '';               
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';                            
                        if ($admin_notification_delete_button) {
                            $btn.= '<form class="form-delete" id="form_delete_'.$row->notification_message_id.'" data-title="'.$row->title.'" action="'.route('notification.notification_sent_delete',$row->notification_message_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>';
                        }
                            
                    $btn.= '</div>
                        </div>';
                    $file_path = '#';
                    if($row->attachment != null){
                        $file_path = ImageHelper::file_get_path('notification_file/'.$row->attachment);
                    }
                    if ($admin_notification_attachment_button) {
                        if ($row->attachment != null) {
                            $btn.= '<a href="'.$file_path.'" target="_blank" class="btn btn-sm btn-icon" data-title="'. __("adminstaticword.Download") .' '. __('adminstaticword.Attachment').'">
                            <i class="text-primary fa-solid fa-paperclip"></i></a>';
                        } else {
                            $btn .= '<a href="javascript:void(0);" class="btn btn-sm btn-icon text-muted" style="cursor: not-allowed;" title="No Attachment">
                                <i class="fa-solid fa-paperclip"></i></a>';
                        }
                    }
                    return $btn;
                })
                ->rawColumns(['action','msg_body'])
                ->make(true);
            }
            catch(Exception $e)
            {
                return null;
            }     
        } 
        else 
        {
            $this->data['notification_count'] = NotificationHeader::where(['client_id' => Auth::user()->client_id, 'created_by' => Auth::user()->id])->count();
            return view(theme_admin.'.notification.sent', $this->data);
        }        
    }

    private function truncateText($text, $limit = 100)
    {
        if (strlen($text) > $limit) {
            return substr($text, 0, $limit) . '...';
        }
        return $text;
    }

    public function default()
    {
        return view(theme_admin.'.notification.default');
    }


    public function change_status(Request $request)
    {
    // if(!permissionCheck(['course_master_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->ajax()) {
      $validator = Validator::make($request->all(), [
          'id' => 'required',
          'status' => 'required',
      ]);
      if($validator->fails()) {
          return response()->json(['error' => trans('flash.UpdateError')]);
      } else {
          DB::beginTransaction();
          try {
              $data = NotificationUser::findOrFail($request->id);
              $data->is_seen = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Notification Users', $request->id);                                            
              DB::commit();
			
            $status_change = ['module'=>__('adminstaticword.Notification'),'title'=>"Notification"];
            return response()->json(['success' => ($data->is_seen == 'y') ? trans('flash.read', $status_change) : trans('flash.unread', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function notification_delete(Request $request, $notification_user_id)
  {
    if($request->ajax())
    {
        DB::beginTransaction();
        try{
            $data = NotificationUser::where('notification_user_id',$notification_user_id)
            ->where('user_id',$request->user_id)
            ->where('client_id', Auth::user()->client_id)->first();
            ActivityLog::create_activity_log('delete', 'Notification Users', $notification_user_id);                                            
            $data->delete();
            DB::commit();

            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('Notification')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$request->msgtitle])]);
        }
        catch(Exception $e) {
            DB::rollback();
            return back();
        }
    }
  }
  public function notification_sent_delete(Request $request, $notification_message_id)
  {
    if($request->ajax())
    {
        DB::beginTransaction();
        try{


            $data_check_sentornot = NotificationMessages::where('notification_message_id',$notification_message_id)
            ->join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_messages.notification_header_id')
            ->where('adm_trn_notification_messages.client_id', Auth::user()->client_id)
            ->select('nh.is_sent as is_sent')
            ->first();


            if(isset($data_check_sentornot->is_sent) && ($data_check_sentornot->is_sent == 'y')){
                return response()->json(['status' => 'false', 'error' => 'You cannot delete sent messages.']);
            }



            $data = NotificationMessages::where('notification_message_id',$notification_message_id)
            ->join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_messages.notification_header_id')
            ->where('adm_trn_notification_messages.client_id', Auth::user()->client_id)
            ->where('nh.is_sent', 'n')
            ->first();
            $data->delete();
            ActivityLog::create_activity_log('delete', 'Notification Messages', $notification_message_id);                                            
            DB::commit();

            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('Notification')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$request->msgtitle])]);
        }
        catch(Exception $e) {
            DB::rollback();
            return back();
        }
    }
  }


}
