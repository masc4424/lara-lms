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
use DateTime;
use DataTables;

class NotificationPanelController extends Controller
{
    public function inbox()
    {
        $inbox_list = 0; // Set the value of inbox_list as required
        return view(view_admin.'.notification.inbox', compact('inbox_list'));
    }

    public function inbox_view()
    {
        return view(view_admin.'.notification.inbox_view');
    }

    public function create_notification(Request $request)
    {
        if($request->isMethod('post')) 
        {  
            try {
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
                                $filename = Str::uuid().time().'.'.$extension;
                                
                                // File upload location
                                $location = AWS_PATH.'/notification_file/';
                                // Upload file
                                $value->move($location,$filename);
                                // Remove if file exist
                                if(!empty($request->attachment)){
                                    if(file_exists(AWS_PATH.'/notification_file/'.$value)){
                                        unlink(AWS_PATH.'/notification_file/'.$value);
                                    }
                                }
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
                        DB::commit();  

                        // Email notification code here //
                        if($header_data['platform'] == "e"){ // e = email notification                    

                        // Send email notification here //

                
                        // redirect after mail sent // 
                        return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);

                        } else {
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

                            if(isset($request->is_specific_role) && !empty($request->is_specific_role)){
                                $email_data = [];
                                if(isset($request->specific_role_user_email) && !empty($request->specific_role_user_email)){
                                    
                                    foreach($request->specific_role_user_email as $key => $value){
                                        $email_data[] = array(
                                            'notification_ind_entity_id' => $entityInsert,
                                            'client_id' => Auth::User()->client_id,
                                            'created_by' => Auth::User()->id,
                                            'email' => $value
                                        );
                                    }
                                    $emailInsert = NotificationSelectiveMail::insert($email_data);                                    
                                }
                            }
                            DB::commit();

                            // Email notification code here //
                            if($header_data['platform'] == "e"){ // e = email notification                    

                            // Send email notification here //

                    
                            // redirect after mail sent // 
                            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);

                            } else {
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

                                // Email notification code here //
                                if($header_data['platform'] == "e"){ // e = email notification                    

                                // Send email notification here //

                        
                                // redirect after mail sent // 
                                return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Notification')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->msg_title])]);

                                } else {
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

        $academic_structure = AcademicStructModel::get_acccount_structure();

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
                                <label class="form-check-label" for="'.$chkAccTeacherId.'"> Teacher </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="y" name="select_data['.$accountId.'][is_student]" id="'.$chkAccStudentId.'" checked>
                                <label class="form-check-label" for="'.$chkAccStudentId.'"> Student </label>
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
        $send_list = 1;
        if ($request->ajax()) 
        {
            try 
            {
                
               $notification = NotificationHeader::join('adm_trn_notification_messages as nm', 'nm.notification_header_id', '=', 'adm_trn_notification_headers.notification_header_id')
                ->leftJoin('adm_trn_notification_attachments as na', 'na.notification_message_id', '=', 'nm.notification_message_id')
                ->where('adm_trn_notification_headers.client_id', Auth::user()->client_id)
                ->where('adm_trn_notification_headers.created_by', Auth::user()->id)
                ->where('adm_trn_notification_headers.is_active', 1)
                ->select('adm_trn_notification_headers.is_sent', 'nm.msg_title', 'nm.msg_body', 'nm.notification_message_id', 'nm.notification_header_id')
                ->orderBy('adm_trn_notification_headers.created_at', 'desc'); //->get();
                                
                           
                return DataTables::of($notification)
                ->addIndexColumn()               
               
                ->addColumn('action', function($row){
                $btn = '';
               
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';                            
                            
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->notification_message_id.'" data-title="'.$row->title.'" action="'.route("course-mst.destroy",$row->notification_message_id).'" method="post">
                        '.csrf_field().'
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>';
                            
                    $btn.= '</div>
                        </div>';
                   
                    $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("course-mst.edit",$row->notification_message_id).'" data-title="'. __("adminstaticword.edit") .' '. __('adminstaticword.Course').'">
                    <i class="text-primary fa-solid fa-paperclip"></i></a>';
                return $btn;
                })
                ->rawColumns(['action','title'])
                ->make(true);
            }
            catch(Exception $e)
            {
                return null;
            }     
        } 
        else 
        {
            return view(view_admin.'.notification.sent', compact('send_list'));
        }        
    }

    public function default()
    {
        return view(view_admin.'.notification.default');
    }

    public function sendNotification(Request $request)
    {
        $validatedData = $request->validate([
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'file' => 'nullable|file|mimes:jpg,jpeg,png,gif|max:2048',
        ], [
            'subject.required' => 'The subject field is required.',
            'message.required' => 'The message field is required.',
        ]);
    
        $filePath = null;
        // Handle file upload if a file is attached
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filePath = $file->store('uploads', 'public');
            // Save the file path or process it as needed
        }
    
        // Process the rest of the form data
        $subject = $validatedData['subject'];
        $message = $validatedData['message'];
    
        // Store the notification data in the database or perform other actions
    
        // Return a JSON response with the subject, message, and uploaded file path
        return response()->json([
            'success' => true,
            'message' => 'Notification sent successfully!',
            'data' => [
                'subject' => $subject,
                'message' => $message,
                'file_path' => $filePath
            ]
        ]);
    }    
    
}
