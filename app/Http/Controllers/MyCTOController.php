<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use App\AcademicGroupModel;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use App\Setting;
use Hash;
use Session;
use Image;
use Auth;
use DB;
use Validator;
use App\Wishlist;
use App\Cart;
use App\Order;
use App\ReviewRating;
use App\Question;
use App\Answer;
use App\State;
use App\City;
use App\Country;
use App\Course;
use App\Meeting;
use App\BundleCourse;
use App\BBL;
use App\Instructor;
use App\CourseProgress;
use App\RoleModel;
use App\ModelHasRolesModel;
use App\EmployeeDetailsModel;
use App\CommonModel;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\AcademicStructureUserRoleModel;
use App\AcademicStructModel;
use App\GenderModel;
use App\Terms;
use App\UniversityProgramModel;
use App\Models\Api\AiAttendanceModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use DataTables;

use App\Helpers\ImageHelper;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StaffReportExport;
use App\Models\ActivityLog;
use GuzzleHttp;
use Laravel\Passport\Client;

use App\Models\StudentProfileModel;

class MyCTOController extends Controller
{
  public function index(Request $request)
  {
      if ($request->ajax()) {
          try {
              sleep(1);
              
              // Query to get CTO users for the logged-in user
              $ctos = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                      ->join('roles as r', function($join){
                          $join->on('r.id','mhr.role_id')
                              ->where('student_specific','!=','y');
                      })
                      ->join('adm_trn_academic_structure_user_role as asur', function($join){
                          $join->on('asur.user_id','users.id')
                              ->on('r.id','asur.role_id');
                      })
                        ->leftJoin('adm_tran_academic_struct as ast', 'ast.academic_struct_id', '=', 
                            DB::raw('(SELECT asur.academic_struct_id FROM adm_trn_academic_structure_user_role asur WHERE asur.user_id = users.id LIMIT 1)')
                        )
                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.is_deleted','n')
                      ->where('users.client_id', Auth::User()->client_id)
                      ->whereIn('users.user_type',['op','t'])
                      ->where('users.status', 1) // Only active CTOs
                      ->where(function($con){
                          $con->where('users.suppot_user_type','<>','c')
                              ->orWhereNull('users.suppot_user_type');
                      })
                      // Filter to show only users who are CTOs for the logged-in user
                      ->where('users.my_cto', Auth::User()->id)
                      ->orderBy('users.id', 'desc');
              
              // Apply filters based on request parameters
              if($request->account) {
                  $ctos = $ctos->where('asur.academic_struct_id', $request->account);
              }
              
              if($request->mobile_no) {
                  $ctos = $ctos->where('users.mobile','like','%'.$request->mobile_no.'%');
              }
              
              if($request->email) {
                  $ctos = $ctos->where('users.email','like','%'.$request->email.'%');
              }
              
              if($request->full_name) {
                  $ctos = $ctos->where('users.full_name','like','%'.$request->full_name.'%');
              }
              
              if($request->identification_number) {
                  $ctos = $ctos->where('users.employee_id','like','%'.$request->identification_number.'%');
              }
              
              if($request->role) {
                  $ctos = $ctos->where('r.id', $request->role);
              }
              
              if($request->status != '') {
                  $ctos = $ctos->where('users.status', $request->status);
              }
              
              if($request->verified != '') {
                  $ctos = $ctos->where('users.verified', $request->verified);
              }
              
              // Final query preparation
              $ctos = $ctos->orderBy('users.fname')
                          ->groupBy('users.id')
                          ->select('users.*')
                          ->selectRaw("ast.name as account_name")
                          ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name");
              
              return DataTables::of($ctos)
                  ->addIndexColumn()
                  ->addColumn('full_name', function($row){
                      return '<div class="d-flex justify-content-start align-items-center user-name">
                                  <div class="d-flex flex-column">
                                      <a href="'.route('cto.profile',$row->id).'">
                                          <span class="emp_name text-truncate">'.$row->full_name.'</span>
                                      </a>
                                      <small class="emp_post text-truncate text-muted">
                                          ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'
                                      </small>
                                  </div>
                              </div>';
                  })
                  ->addColumn('email', function($row){
                      return '<a href="'.route('cto.profile',$row->id).'">'.$row->email.'</a>';
                  })
                  ->addColumn('dob', function($row){
                      return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
                  })
                  ->addColumn('role_name', function($row){
                      return $row->role_name;
                  })
                  ->addColumn('availability', function($row){
                      return $row->availability ?? 'N/A';
                  })
                  ->addColumn('action', function($row){
                      $btn = '';
                      if(permissionCheck(['cto_update','cto_delete','send_onboarding_mail','All Permission'])) {
                          $btn = '<div class="d-inline-block">
                                  <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                    <i class="text-primary ti ti-dots-vertical"></i>
                                  </a>
                                  <div class="dropdown-menu dropdown-menu-end m-0">';
                          
                          if(permissionCheck(['cto_update','All Permission'])) {
                              $btn.= '<a href="javascript:;" class="dropdown-item change-status" 
                                        data-id="'.$row->id.'" 
                                        data-inverse-status="'.($row->status=='1' ? "0" : "1").'">
                                        '.($row->status=='1' ? "Inactivate" : "Activate").'
                                    </a>';
                          }
                          
                          if(permissionCheck(['cto_update','All Permission']) && permissionCheck(['cto_delete','All Permission'])) {
                              $btn.= '<div class="dropdown-divider"></div>';
                          }
                          
                          if(permissionCheck(['send_onboarding_mail','All Permission'])) {
                              $btn.= '<form class="form-send-onboarding-mail" 
                                            id="form_send_onboarding_mail_'.$row->id.'" 
                                            data-title="'.$row->name.'" 
                                            action="'.route("user.send_onboarding_mail").'" 
                                            method="post">
                                          '.csrf_field().'
                                          <input type="hidden" name="email[]" value="'.$row->email.'"/>
                                          <input type="hidden" name="user_type" value="staff"/>
                                          <input type="hidden" name="action" value="single"/>
                                          <button type="submit" class="dropdown-item">Send Activation Email</button>
                                      </form>
                                      <div class="dropdown-divider"></div>';
                          }
                          
                          if(permissionCheck(['cto_delete','All Permission'])) {
                              $btn.= '<form class="form-delete" 
                                            id="form_delete_'.$row->id.'" 
                                            data-title="'.$row->name.'" 
                                            action="'.route("cto.delete",$row->id).'" 
                                            method="post">
                                          '.csrf_field().'
                                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                                      </form>';
                          }
                          
                          $btn.= '</div></div>';
                      }
                      
                      if(permissionCheck(['cto_update','All Permission'])) {
                          $btn.= '<a href="'.route('cto.edit',$row->id).'" 
                                    class="btn btn-sm btn-icon item-edit">
                                    <i class="text-primary ti ti-pencil"></i>
                                </a>';
                      }
                      
                      return $btn;
                  })
                  ->rawColumns(['full_name','email','action'])
                  ->make(true);
                  
          } catch(Exception $e) {
              dd($e);
              return null;
          }
          
      } else {
          // Non-AJAX request - show the view
          if(!permissionCheck(['cto_list','All Permission'])) {
              return redirect()->back()->withErrors(trans('flash.NoPermission'));
          }
          
          $this->data['title'] = 'My CTOs';
          $this->data['user_type'] = 'cto';
          $this->data['route_list'] = route('cto.index'); // You'll need to define this route
          
          if(permissionCheck(['cto_delete','All Permission'])){
              $this->data['route_delete'] = route('cto.delete_all');
          } else {
              $this->data['route_delete'] = null;
          }
          
          if(permissionCheck(['bulkimport','All Permission'])){
              $this->data['bulk_import'] = true;
          } else {
              $this->data['bulk_import'] = false;
          }
          
          if(permissionCheck(['cto_export','All Permission'])){
              $this->data['route_export'] = route('user.export_criteria');
          } else {
              $this->data['route_export'] = null;
          }
          
          if(permissionCheck(['cto_update','cto_delete','send_onboarding_mail','All Permission'])){
              $this->data['action_column'] = true;
          } else{
              $this->data['action_column'] = false;
          }
          
          $this->data['route_change_status'] = route('user.change_status');
          $this->data['is_student'] = false;
          $this->data['is_teacher'] = false;
          $this->data['is_staff'] = false;
          $this->data['is_cto'] = true; // New flag for CTO view
          $this->data['required_role'] = true;
          $this->data['role'] = RoleModel::getNonStudentRoles(Auth::User()->client_id);
          $this->data['ajaxUrlAccountRole'] = "";
          $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);
          
          return view(theme_admin.'.my_cto.index', $this->data); // You'll need to create this view
      }
  }

  public function edit(Request $request, $id)
  {
      if(!permissionCheck(['cto_update','All Permission'])) {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      
      if($request->isMethod('post')) {
          //dd($request->all());
          $user = User::where('id', $id)->first();
          $data = [
              'fname' => 'required',
              'lname' => 'required',
              'gender' => 'required',
              'mobile' => 'required|regex:/[0-9]{9}/',
              'dob'=>'required',
              'employee_id' => 'required',
              'academic_struct_id' => 'required', // Add this validation
              'role' => 'required', // Add this validation
          ];
          $validator = Validator::make($request->all(),$data, []);
          if($validator->fails()) { 
              return back()->withErrors($validator)->withInput();
          }
          DB::beginTransaction();
          try {
              $input = $request->all();
              $insertData['fname'] = $request->fname;
              $insertData['mname'] = $request->mname;
              $insertData['lname'] = $request->lname;
              $insertData['full_name'] =  trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : ''));
              //$insertData['email'] = $request->email; // Email is disabled in edit mode
              $insertData['mobile'] = $request->mobile;
              $insertData['dob'] = Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d');
              $insertData['employee_id'] = $request->employee_id;
              $insertData['gender_id'] = $request->gender;
              $insertData['address'] = $request->address;
              $insertData['country_id'] = $request->country_id;
              $insertData['state_id'] = $request->state_id;
              $insertData['city_id'] = $request->city_id;
              $insertData['pin_code'] = $request->pin_code;
              $insertData['raddress'] = $request->raddress;
              $insertData['rcountry_id'] = $request->rcountry_id;
              $insertData['rstate_id'] = $request->rstate_id;
              $insertData['rcity_id'] = $request->rcity_id;
              $insertData['rpin_code'] = $request->rpin_code;
              $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
              $insertData['client_id'] = Auth::user()->client_id;
              
              // ADD THESE FIELDS FOR ROLE AND ACADEMIC STRUCTURE
              $insertData['role'] = $request->role;
              $insertData['last_login_auth_struct'] = $request->academic_struct_id;
              $insertData['academic_struct_id'] = $request->academic_struct_id;
              // $insertData['academic_group_id'] = $request->academic_group_id; // Only if you have this field

              $insertData['status'] = isset($request->status) ? 1 : 0;
              $insertData['verified'] = isset($request->verified) ? 1 : 0;
              $insertData['detail'] = $request->detail;
              $insertData['updated_at'] = date('Y-m-d H:i:s');
              $insertData['availability'] = $request->availability;
              
              // Handle my_cto field
              $insertData['my_cto'] = $request->my_cto;

              // dd($insertData);

              $isUpdate = $user->where('id',$id)->update($insertData);
              $insertId = $id;
              $insertData['email'] = $user->email;
              
              // UPDATE ROLE ASSIGNMENT - Delete old role first, then insert new one
              ModelHasRolesModel::where('model_id',$id)->delete();
              
              if($request->input('role'))
              {
                  ModelHasRolesModel::insert(['role_id'=>$request->input('role'),'model_type'=>'App\User','model_id'=>$insertId]);
                  ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
              }

              // UPDATE ACADEMIC STRUCTURE USER ROLE
              if($request->input('role') && $request->input('academic_struct_id'))
              {
                  // Delete existing academic structure user role
                  AcademicStructureUserRoleModel::where('user_id', $insertId)->delete();
                  
                  // Insert new academic structure user role
                  $academic_stc_user_role_data = [
                      'academic_struct_id' => $request->academic_struct_id,
                      'academic_group_id' => !empty($request->academic_group_id) ? $request->academic_group_id : NULL,
                      'user_id' => $insertId,
                      'role_id' => $request->role,
                      'client_id' => Auth::user()->client_id,
                      'updated_by' => Auth::user()->id,
                      'updated_at' => date('Y-m-d H:i:s')
                  ];
                  
                  $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
                  $academic_stc_user_role->save();
                  $academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
                  ActivityLog::create_activity_log('update', 'Academic Structure User Role', $academicStructureUserRoleId);          
              }

              // UPDATE USER'S LAST LOGIN ROLE NAME
              DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$insertId);

              $file_upload = ['status' => 1, 'msg'=> ''];
              if($request->file('user_img')) {
                  $file = $request->file('user_img');
                  //Sync with AI
                  $response = AiAttendanceModel::syncProfileImageToAI($id,$file);
                  if($response['success'])
                  {
                      //Upload image
                      $filename = ImageHelper::file_upload($file,'profile_img',$user->user_img);

                      //Update DB Data
                      $update_data = array(
                          'user_img' => $filename,
                          'user_img_sync_with_ai' => (isset($response['success']) && $response['success']==1) ? 'y' : 'n',
                          'updated_by' => Auth::user()->id,
                      );
                      //Update Query
                      $user->where('id',$id)->update($update_data);
                  }
                  else
                  {
                      $file_upload['status'] = 0;
                      $file_upload['msg'] = $response['msg'];
                  }
              }
              
              if($isUpdate)
              {
                  // API call to sync user data to central domain start
                  $insertData['user_type'] = 'op';

                  $syncSetting = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

                  if ($syncSetting) {
                      $response = User::syncUser($insertId);

                      if ($response) {
                          User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
                      }
                  }
                  // API call to sync user data to central domain end
                  
                  ActivityLog::create_activity_log('update', 'User', $insertId);          
                  DB::commit(); 
                  Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
                  Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
                  if(!$file_upload['status']) {
                      return redirect()->route('cto.edit', $id)->withErrors($file_upload['msg']);
                  }
                  return redirect()->route('cto.index');
                  
              }
              else
              {
                  Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
                  DB::rollback();
                  return back()->withInput();
              }

          }
          catch(Exception $e) {
              
              DB::rollback(); 
              return back();
          }
      } else {
          // GET request - Show the form
          $this->data['countries'] = Allcountry::getAll();
          $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
          $this->data['row'] = User::findorfail($id);
          $this->data['states'] = Allstate::getAll($this->data['row']->country_id);
          $this->data['cities'] = Allcity::getAll($this->data['row']->state_id);
          $this->data['rstates'] = Allstate::getAll($this->data['row']->rcountry_id);
          $this->data['rcities'] = Allcity::getAll($this->data['row']->rstate_id);

          //dd($this->data['row']->toArray());
          $this->data['user_roles'] = array();
          $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();

          if($user_role)
          {
              $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
          }        
          $this->data['employeeDetails'] = EmployeeDetailsModel::where('user_id',$id)->first();
          
          // Add CTO list for the dropdown - this was missing in your original function
          $ctoQuery = User::join('model_has_roles as mhr', 'mhr.model_id', 'users.id')
              ->join('roles as r', function($join){
                  $join->on('r.id', 'mhr.role_id')
                      ->where('student_specific', '!=', 'y');
              })
              ->leftjoin('adm_trn_academic_structure_user_role as asur', function($join){
                  $join->on('asur.user_id', 'users.id')
                      ->on('r.id', 'asur.role_id');
              })
              ->where('users.is_deleted', 'n')
              ->where('users.client_id', Auth::User()->client_id)
              ->whereIn('users.user_type', ['op', 't'])
              // removed support_user_type condition here
              ->where('users.status', 1)
              ->groupBy('users.id')
              ->selectRaw('
                  users.id, 
                  users.full_name as raw_full_name,
                  users.fname,
                  users.lname,
                  users.employee_id,
                  CASE 
                      WHEN TRIM(users.full_name) != "" AND users.full_name IS NOT NULL THEN users.full_name
                      WHEN TRIM(CONCAT(COALESCE(users.fname,""), " ", COALESCE(users.lname,""))) != "" THEN TRIM(CONCAT(COALESCE(users.fname,""), " ", COALESCE(users.lname,"")))
                      ELSE CONCAT("Employee ", users.employee_id)
                  END as display_name
              ')
              ->orderBy('display_name');

          $this->data['cto_list'] = $ctoQuery->get();
          
          $this->data['title'] = $this->data['row']->full_name;
          $this->data['parent_title'] = 'My CTO';
          $this->data['route_list'] = route('cto.index');
          $this->data['is_student'] = false;
          $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
          // $this->data['academic_structure'] = AcademicStructModel::where('academic_group_id',$this->data['row']->academic_group_id)->where('is_active','y')->get();
          $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
          $this->data['ajaxUrlAccountRole'] = "";
          $this->data['is_edit'] = "y";
          $this->data['availability'] = ['Permanent','Contractual','Remuneration'];
          $this->data['gender_list'] = GenderModel::getClientGender();

          return view(theme_admin.'.my_cto.form',$this->data);
          //return view('admin.user.edit',$this->data);
      }
  }

  public function delete(Request $request, $id)
  {
      if(!permissionCheck(['cto_delete','All Permission'])) {
          if ($request->ajax()) {
              return response()->json(['error' => trans('flash.NoPermission')]);
          } else {
              return redirect()->back()->withErrors(trans('flash.NoPermission'));
          }
      }
      DB::beginTransaction();
      try {
          $data = User::findOrFail($id);
          
          // Debug: Check the user's my_cto value before clearing
          // dd('User ID: ' . $id, 'Current my_cto value: ' . $data->my_cto);
          
          // Clear the my_cto column for this specific user
          $data->my_cto = null;
          
          if ($data->user_img != null) { 
              if(ImageHelper::file_exists_check('profile_img/'.$data->user_img)){
                  ImageHelper::file_remove('profile_img',$data->user_img);
              }
          }
          $data->user_img = NULL;
          $data->save();
          
          ActivityLog::create_activity_log('delete', 'User', $id);
          DB::commit();
          
          if ($request->ajax()) {
              return response()->json([
                  'success' => trans('flash.Deleted',['module'=>__('adminstaticword.Staff')]), 
                  'success_details' => trans('flash.DeletedSuccessfully',['title'=> $data->full_name])
              ]);
          } else {
              Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Staff')]));
              Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>$data->full_name]));
              return redirect()->route('cto.index');
          }
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
  }

  public function delete_all(Request $request)
  {
      if(!permissionCheck(['cto_delete','All Permission']))
      {
          return response()->json(['error' => trans('flash.NoPermission')]);
      }
      DB::beginTransaction();
      try {
          $users = $request->user_id;
          $user_type = $request->user_type;
          
          if($users) {
              // Debug: Check which users are being deleted and their current my_cto values
              $usersToDelete = User::whereIn('id', $users)->get();
              // dd('Users to delete:', $usersToDelete->pluck('id', 'my_cto')->toArray());
              
              foreach($users as $user)
              {
                  $data = User::findOrFail($user);
                  
                  // Clear the my_cto column for this user
                  $data->my_cto = null;
                  
                  if ($data->user_img != null) { 
                      if(ImageHelper::file_exists_check('profile_img/'.$data->user_img)){
                          ImageHelper::file_remove('profile_img',$data->user_img);
                      }
                  }
                  $data->user_img = NULL;
                  $data->save();
              }
          }
          
          ActivityLog::create_activity_log('bulk delete', 'Users', '-100');          
          DB::commit();
          
          return response()->json([
              'success' => trans('flash.Deleted',['module'=>$user_type]), 
              'success_details' => trans('flash.DeletedSuccessfully',['title'=> 'selected '.$user_type])
          ]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
  }

      public function profile(Request $request, $id)
    {
      $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
              ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
              ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
              ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
              ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
              ->leftJoin('adm_trn_term as t',function($join){
                  $join->on('t.term_id','=','ps.term_id')
                        ->where('t.is_active','y');
                })
              ->where('users.id',$id);
      if(Auth::User()->user_type=='s' && Auth::User()->suppot_user_type!='c')
      {
        $user = $user->where('ps.is_active','y');
      }  
      $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                    ->first();
      $this->data['row'] = $user;

      $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                  ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                  ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                  ->pluck('cr.role_name');
      $this->data['roles'] = 'N/A';
      if($account_role) {
        $this->data['roles'] = implode(', ', $account_role->toArray());
      }
      $this->data['course_details']=null;
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.CTO');
      $this->data['route_list'] = route('cto.index');
      $this->data['route_edit'] = route('cto.edit', $id);
      $this->data['route_delete'] = route('cto.delete', $id);
      $this->data['route_security'] = route('cto.security', $id);
      $this->data['is_student'] = false;
      $this->data['is_teacher'] = true;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['ajaxUrlAccountRole'] = route('user.assignedRoleAjax', $id);
      $this->data['account_role_url'] = route('user.assignNewRole', $id);
      $this->data['profile_leftbar'] = view(theme_admin.'.my_cto.user_profile_leftbar', $this->data)->render();
      return view(theme_admin.'.my_cto.profile',$this->data);
    }

    public function security(Request $request, $id)
    {
      if($request->isMethod('post')) 
      {
        $data = [
          'new_password' => 'required|min:8',
          'confirm_password'=>'required_with:new_password|same:new_password|min:8',
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) { 
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $user = User::where('id', $id)->first();
          $input = array(
            'password' => Hash::make($request->confirm_password),
            'updated_by' => Auth::user()->id
          );
          $isUpdate = $user->update($input);
          if($isUpdate)
          {
            ActivityLog::create_activity_log('password update', 'User', $id);          
            DB::commit();
            // API call to sync user data to central domain start
            $syncSetting = DB::table('adm_client_settings_value')->where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

            if ($syncSetting) {
              $response = User::syncUser($id);
              if ($response) {
                User::where('id', $id)->update(['sync_to_parent' => 'y','is_default_password_update' => 'y']);
              }
            }
            // API call to sync user data to central domain end
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Password')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$user->full_name]));
            return redirect()->route('my_cto.security', $id);
          }
          else
          {
            Session::flash('delete', trans('flash.NotCreatedSuccessfully'));
            DB::rollback();
            return back()->withInput();
          }
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      } else {
        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
              ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
              ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
              ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
              ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
              ->leftJoin('adm_trn_term as t',function($join){
                $join->on('t.term_id','=','ps.term_id')
                      ->where('t.is_active','y');
                })
              ->where('users.id',$id);
      if(Auth::User()->user_type=='s' && Auth::User()->suppot_user_type!='c')
      {
        $user = $user->where('ps.is_active','y');
      }  
      $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                    ->first();
      $this->data['row'] = $user;

      $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                  ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                  ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                  ->pluck('cr.role_name');
      $this->data['roles'] = 'N/A';
      if($account_role) {
        $this->data['roles'] = implode(', ', $account_role->toArray());
      }
      $this->data['course_details']=null;
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.CTO');
      $this->data['route_list'] = route('cto.index');
      $this->data['route_edit'] = route('cto.edit', $id);
      $this->data['route_profile'] = route('cto.profile', $id);
      $this->data['is_student'] = false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['profile_leftbar'] = view(theme_admin.'.my_cto.user_profile_leftbar', $this->data)->render();
      return view(theme_admin.'.my_cto.security',$this->data);
      }
    }
}
