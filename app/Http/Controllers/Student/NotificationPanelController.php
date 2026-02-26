<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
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
use App\Course;
use App\Models\NotificationUser;
use App\Models\ActivityLog;
use App\common\Utils;
use DateTime;
use DataTables;
use Mail;
use App\Helpers\ImageHelper;

class NotificationPanelController extends Controller
{
    public function inbox(Request $request)
    {
        if ($request->ajax()) 
        {
            try 
            {
                
               $notification = NotificationUser::join('adm_trn_notification_headers as nh', 'nh.notification_header_id', '=', 'adm_trn_notification_users.notification_header_id')
                ->join('adm_trn_notification_messages as nm', 'nm.notification_header_id', '=', 'nh.notification_header_id')
                ->leftJoin('adm_trn_notification_attachments as na', 'na.notification_message_id', '=', 'nm.notification_message_id')
                ->where('adm_trn_notification_users.client_id', Auth::user()->client_id)
                ->where('nh.platform', 's')
                ->where('adm_trn_notification_users.user_id', Auth::user()->id);

                if($request->is_seen){
                    $notification = $notification->where('adm_trn_notification_users.is_seen', $request->is_seen);
                }
                if(($request->start_date) && ($request->end_date)){

                    $startDate = $request->start_date ? Carbon::parse($request->start_date)->format('Y-m-d H:i:s') : null;
                    $endDate = $request->end_date ? Carbon::parse($request->end_date)->format('Y-m-d H:i:s') : null;
                    $notification =$notification->whereBetween('nh.send_date_time', [$startDate, $endDate]);
                }                


                $notification = $notification->select('adm_trn_notification_users.is_seen', 'nm.msg_title', 'nm.msg_body', 'adm_trn_notification_users.notification_user_id', 'na.attachment','nm.notification_message_id')
                ->orderBy('nh.created_at', 'desc');//->get();

                
                
                if($request->input('search.value')){
                    $notification = $notification->get();
                }
                                
                if(permissionCheck(['student_notification_inbox_status_button', 'All Permission'])){   
                    $student_notification_inbox_status_button = true;
                } else{
                    $student_notification_inbox_status_button = false;
                }     
                                        
                if(permissionCheck(['student_notification_inbox_delete_button', 'All Permission'])){ 
                    $student_notification_inbox_delete_button = true;                       
                } else{
                    $student_notification_inbox_delete_button = false;
                }

                if(permissionCheck(['student_notification_inbox_attachment_download_button', 'All Permission'])){
                    $student_notification_inbox_attachment_download_button = true;                        
                } else{
                    $student_notification_inbox_attachment_download_button = false;
                }
                
                return DataTables::of($notification)
                ->addIndexColumn()

                ->addColumn('msg_title', function($row){
                    $msg_title = '<a href="'.route('student.notification.inbox_view', $row->notification_message_id).'">'.$row->msg_title.'</a>';
                    return $msg_title;
                })  

                ->addColumn('msg_body', function($row){
                    $msg_body = strip_tags($row->msg_body);
                    $truncated = $this->truncateText($msg_body, 50);

                    return '<span title="'.e($msg_body).'">'.$truncated.'</span>';

                })            
               
                ->addColumn('action', function($row) use($student_notification_inbox_status_button, $student_notification_inbox_delete_button, $student_notification_inbox_attachment_download_button){
                $btn = '';               
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($student_notification_inbox_status_button){                        
                            $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->notification_user_id.'" data-inverse-status="'.($row->is_seen=='n' ? "y" : "n").'">'.($row->is_seen=='n' ? "Read" : "Unread").'</a>
                            <div class="dropdown-divider"></div>';
                        }
                        if($student_notification_inbox_delete_button){                        
                            $btn.= '<form class="form-delete" id="form_delete_'.$row->notification_user_id.'" data-title="'.$row->title.'" action="" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>';
                        }
                        
                            
                    $btn.= '</div>
                        </div>';
                        
                    if($row->attachment != null){
                        $file_path = ImageHelper::file_get_path('notification_file/'.$row->attachment);
                        if($student_notification_inbox_attachment_download_button){                        
                            $btn.= '<a href="'.$file_path.'" target="_blank" class="btn btn-sm btn-icon" data-title="'. __("adminstaticword.Download") .' '. __('adminstaticword.Attachment').'"><i class="text-primary fa-solid fa-paperclip"></i></a>';
                        }
                    } else {
                        if($student_notification_inbox_attachment_download_button){
                            $btn.= '<a href="#" class="btn btn-sm btn-icon" data-title="'. __("adminstaticword.Download") .' '. __('adminstaticword.Attachment').'"></a>';
                        }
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
            return view(view_student.'.notification.inbox', $this->data);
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
        
        return view(view_student.'.notification.inbox_view', $this->data);
    }

    private function truncateText($text, $limit = 100)
    {
        if (strlen($text) > $limit) {
            return substr($text, 0, $limit) . '...';
        }
        return $text;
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

                ActivityLog::create_activity_log(
                    'change status',
                    'Notification User',
                    $request->id
                );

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


}

