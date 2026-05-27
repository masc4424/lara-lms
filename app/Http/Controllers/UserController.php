<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use App\AcademicGroupModel;
use App\AvailabilityModel;
use Illuminate\Http\Request;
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
use App\Models\BulkImportHeader;
use App\BulkImportDetailsModel;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use DataTables;

use App\Helpers\ImageHelper;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StaffReportExport;
use App\Models\ActivityLog;
use App\ClientSettingsValueModel;
use GuzzleHttp;
use Laravel\Passport\Client;

use App\Models\StudentProfileModel;
use App\TeacherProfileData;
use App\Models\SyncTeacherProfileData;

class UserController extends Controller
{
  public function __construct()
  {
    return $this->middleware('auth');
  }

  /**
   * Display a listing of the resource.
   * @return \Illuminate\Http\Response
  */
  public function index(Request $request)
  {
    $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
    if ($request->ajax()) {
      try {
        sleep(1);
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
            ->join('roles as r', function($join) {
                $join->on('r.id','mhr.role_id')
                    ->where('is_teacher_spacific','!=','y')
                    ->where('student_specific','!=','y');
            })
            ->leftJoin('adm_trn_academic_structure_user_role as asur', function($join) {
                $join->on('asur.user_id','users.id');
            })
            ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
            ->where('users.is_deleted','n')
            ->where('users.client_id',Auth::User()->client_id)
            ->where('users.user_type','!=','c')
            ->where(function($con){
                $con->where('users.suppot_user_type','<>','c')
                    ->orWhereNull('users.suppot_user_type');
            });
                    
        //As instructed by Amit
        
        // if(!empty($parentChildAccount)){
        //   $users = $users->whereIn('asur.academic_struct_id',$parentChildAccount);
        // }
        if($request->account)
        {
          $users = $users->where('asur.academic_struct_id',$request->account);
        }
        else if(Auth::User()->last_login_auth_struct) {
          $users = $users->where('asur.academic_struct_id',Auth::User()->last_login_auth_struct);
        }
                 
        if($request->mobile_no)
        {
          $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
        }
        if($request->email)
        {
          $users =$users->where('users.email','like','%'.$request->email.'%');
        }
        if($request->full_name)
        {
          $users =$users->where('users.full_name','like','%'.$request->full_name.'%');
        }
        if($request->identification_number)
        {
          $users =$users->where('users.employee_id','like','%'.$request->identification_number.'%');
        }
        if($request->role)
        {
          $users =$users->where('r.id',$request->role);
        }
        if($request->status!='')
        {
          $users =$users->where('users.status',$request->status);
        } 
        if($request->verified!='')
        {
          $users =$users->where('users.verified',$request->verified);
        }
       // $users =$users->limit(7);         
        $users =$users->orderBy('users.fname');
        $users =$users->groupBy('users.id')
        ->select('users.*')
        ->selectRaw("ast.name as account_name")
        ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name");
        // ->selectRaw("GROUP_CONCAT(cr.role_name SEPARATOR ', ') as role_name");
        //->get();
        //dd($users);
        if(permissionCheck(['staff_update','All Permission'])) {
          $staff_update = true;
        } else{
          $staff_update = false;
        }

        if(permissionCheck(['send_onboarding_mail','All Permission'])) {
          $send_onboarding_mail = true;
        } else{
          $send_onboarding_mail = false;
        }

        if(permissionCheck(['staff_delete','All Permission'])) {
          $staff_delete = true;
        } else{
          $staff_delete = false;
        }



        return DataTables::of($users)
          ->addIndexColumn()
          ->addColumn('full_name', function($row){
            return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('user.profile',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'</small>
                      </div>
                    </div>';
          })
          ->addColumn('email', function($row){
            return '<a href="'.route('user.profile',$row->id).'">'.$row->email.'</a>';
          })
          ->addColumn('dob', function($row){
            return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
          })
          ->addColumn('role_name', function($row){
            return $row->role_name;
          })
          ->addColumn('action', function($row) use($staff_update, $send_onboarding_mail, $staff_delete){
            $btn = '';
            if($staff_update || $send_onboarding_mail || $staff_delete) {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                        if($staff_update) {
                          $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='1' ? "0" : "1").'">'.($row->status=='1' ? "Inactivate" : "Activate").'</a>';
                        }
                        if($staff_update) {
                          $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if($send_onboarding_mail) {
                        $btn.= '<form class="form-send-onboarding-mail" id="form_send_onboarding_mail_'.$row->id.'" data-title="'.$row->name.'" action="'.route("user.send_onboarding_mail").'" method="post">
                            '.csrf_field().'
                            <input type="hidden" name="email[]" value="'.$row->email.'"/>
                            <input type="hidden" name="user_type" value="staff"/>
                            <input type="hidden" name="action" value="single"/>
                            <button type="submit" class="dropdown-item">Send Activation Email</button>
                          </form>
                          <div class="dropdown-divider"></div>';
                        }
                        if($staff_delete) {
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("user.delete",$row->id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }
              $btn.=    '</div>
                      </div>';
              }
              if($staff_update) {
                $btn.= '<a href="'.route('user.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              return $btn;
          })
          ->rawColumns(['full_name','email','action'])
          ->make(true);
        }
        catch(Exception $e)
        {
          dd($e);
          return null;
        }     
    } else {

      if(!permissionCheck(['staff_list','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['title'] = __('adminstaticword.Staff');
      $this->data['user_type'] = 'staff';
      $this->data['route_group'] = 'user';
      $this->data['route_list'] = route('user.index');
    
      if(permissionCheck(['staff_create','All Permission'])){
        $this->data['route_create'] = route('user.create');
      } else {
        $this->data['route_create'] = null;
      }

      if(permissionCheck(['staff_delete','All Permission'])){
        $this->data['route_delete'] = route('user.delete_all');
      } else {
        $this->data['route_delete'] = null;
      }

      if(permissionCheck(['bulkimport','All Permission'])){
        $this->data['bulk_import'] = true;
      } else {
        $this->data['bulk_import'] = false;
      }

      if(permissionCheck(['staff_export','All Permission'])){
      $this->data['route_export'] = route('user.export_criteria');
      } else {
        $this->data['route_export'] = null;
      }
      
      if(permissionCheck(['staff_update','staff_delete','send_onboarding_mail','All Permission'])){
        $this->data['action_column'] = true;
      } else{
        $this->data['action_column'] = false;
      }

      $this->data['route_change_status'] = route('user.change_status');
      $this->data['is_student'] = false;
      $this->data['is_teacher'] = false;
      $this->data['is_staff'] = true;
      $this->data['required_role'] = true;
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);

      return view(theme_admin.'.user.index',$this->data);
    }
  }

  public function send_onboarding_mail(Request $request)
  {
    if($request->isMethod('post')) {
      $data = [
        'email'=>'required|array',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors('Please choose atleast one user')->withInput();
      }
      $bcc_recipients = $request->email;
      $user_type = $request->user_type;
      try{
        if($request->action == 'single') {
          $user = User::whereEmail($bcc_recipients[0])->first();
          $mail_data = [
            'fname'     => $user->fname,
            'email'     => $bcc_recipients[0],
            'user_type' => $user_type,
          ];
          $mail_status = User::sendSingleOnboardEmail($mail_data);
        } else {
          $mail_status = User::sendBulkOnboardEmail($bcc_recipients,$user_type);
        }
        if($mail_status==1) {
          Session::flash('success','Email sent successfully');
          if($request->action == 'single') {
            Session::flash('success_details','Email sent successfully to '.$user->full_name);
          } else {
            Session::flash('success_details','Email sent successfully to '.count($bcc_recipients).' user(s)');
          }
          return redirect()->back();
        } else {
          return redirect()->back()->withErrors('Email has not sent due to wrong configuration. Please contact to the Administrator');
        }
      }
      catch(\Swift_TransportException $e){
        return redirect()->back()->withErrors('Email has not sent due to wrong configuration. Please contact to the Administrator');
      }
    }
  }

  public function pending_request(Request $request, $user_type)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
          $query = User::leftJoin('adm_tran_program_student AS ps','ps.user_id', 'users.id')
          ->select('users.id', 'users.fname', 'users.lname', 'users.email', 'users.dob', 'users.mobile', 'users.user_type', 'users.suppot_user_type', 'users.verified', 'users.status', 'users.has_onboarding_mail_sent')
              ->selectRaw("CONCAT(users.fname, ' ', users.lname) as full_name")
              ->where('users.has_onboarding_mail_sent', 'n')
              ->where('users.verified', '0')
              ->where('users.is_deleted','n')
              ->where('users.client_id', Auth::User()->client_id);
          switch ($user_type) {
              case 'staff':
                  // Apply the custom query for staff
                  $query->where('users.user_type', 'op')
                        ->where(function ($subQuery) {
                            $subQuery->where('users.suppot_user_type', '<>', 'c')
                                      ->orWhereNull('users.suppot_user_type');
                        });
                  break;
              case 'employee':
                  // Apply the custom query for staff
                  $query->whereIn('users.user_type', ['op', 't']);
                  break;
              case 'teacher':
                  $query->where('users.user_type', 't');
                  break;
              case 'student':
                  $query->where('users.user_type', 's')
                  // Apply condition if 'Term' filter is provided
                    ->when($request->term_id, function($q) use ($request) {
                    $q->where('ps.term_id', $request->term_id);
                    })
                    ->when($request->program_id, function($q) use ($request) {
                      $q->where('ps.program_id', $request->program_id);
                    })
                    // Apply condition if 'Program' filter is provided
                    ->when($request->university_program_id, function($q) use ($request) {
                      $q->where('ps.university_program_id', $request->university_program_id);
                    });
                  break;
              default:
                  $query->where('users.user_type', $requestedUserType);
                  break;
          }
          $query->groupBy('users.id');
          // Log the SQL query and bindings
          Log::info("SQL Query: " . $query->toSql());
          Log::info("Bindings: " . implode(", ", $query->getBindings()));
          $users = $query->get();
          return datatables()->of($users)->make(true);
    }
    $this->data['title'] = Ucfirst($user_type).' Pending Requests';

      $this->data['terms'] = Terms::getClientTerms();
      $program_id = ProgramModel::getClientProgram();
      $this->data['program_id'] = $program_id;
      $this->data['user_type'] =  $user_type;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
    return view(theme_admin . '.user.user_pending_request', $this->data);
  }

  public function pending_sync_to_central_domain(Request $request, $user_type)
  {
    if(checkMailConfiguration('sync_central_domain_enable') == 'n') {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if(!permissionCheck(['sync_central_domain_enable','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
          $query = User::leftJoin('adm_tran_program_student AS ps','ps.user_id', 'users.id')
          ->select('users.id', 'users.fname', 'users.lname', 'users.email', 'users.dob', 'users.mobile', 'users.user_type', 'users.suppot_user_type', 'users.verified', 'users.status', 'users.has_onboarding_mail_sent')
              ->selectRaw("CONCAT(users.fname, ' ', users.lname) as full_name")
              ->where('users.sync_to_parent', 'n')
              ->where('users.is_deleted','n')
              ->where('users.client_id', Auth::User()->client_id);
          switch ($user_type) {
              case 'staff':
                  // Apply the custom query for staff
                  $query->where('users.user_type', 'op')
                        ->where(function ($subQuery) {
                            $subQuery->where('users.suppot_user_type', '<>', 'c')
                                      ->orWhereNull('users.suppot_user_type');
                        });
                  break;
              case 'employee':
                  // Apply the custom query for staff
                  $query->whereIn('users.user_type', ['op', 't']);
                  break;
              case 'teacher':
                  $query->where('users.user_type', 't');
                  break;
              case 'student':
                  $query->where('users.user_type', 's')
                  // Apply condition if 'Term' filter is provided
                    ->when($request->term_id, function($q) use ($request) {
                    $q->where('ps.term_id', $request->term_id);
                    })
                    ->when($request->program_id, function($q) use ($request) {
                      $q->where('ps.program_id', $request->program_id);
                    })
                    // Apply condition if 'Program' filter is provided
                    ->when($request->university_program_id, function($q) use ($request) {
                      $q->where('ps.university_program_id', $request->university_program_id);
                    });
                  break;
              default:
                  $query->where('users.user_type', 's');
                  break;
          }
          $query->groupBy('users.id');

          // Log the SQL query and bindings
          Log::info("SQL Query: " . $query->toSql());
          Log::info("Bindings: " . implode(", ", $query->getBindings()));
          $users = $query->get();
          return datatables()->of($users)->make(true);
    }
    $this->data['title'] = __('adminstaticword.' . Ucfirst($user_type)).' Pending for Sync';
    $this->data['user_type'] =  $user_type;
    return view(theme_admin . '.user.user_pending_sync_to_central', $this->data);
  }

  public function send_user_to_central_domain(Request $request)
  {
    if($request->isMethod('post')) {
      switch ($request->user_type) {
        case 'staff': 
          $user_type = 'op';
          break;
        case 'teacher':
          $user_type = 't';
          break;
        case 'student':
          $user_type = 's';
          break;
        default:
          $user_type = 's';
          break;
      }
      $response = User::syncBulkUser($user_type);
      if($response['status'] != '200') {
        return redirect()->back()->withErrors($response['message']);
      } else {
        if(isset($response['processed'])) {
          foreach($response['processed'] as $processed_data)
          {
            User::where('email',$processed_data['email'])->update(['sync_to_parent' => 'y']);
          }
        }
        Session::flash('success','Synced successfully');
        Session::flash('success_details', count($response['processed']) .' '.$request->user_type.'s Synced successfully');
        return redirect()->back();
      }
    }
  }
    

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function create(Request $request)
  {
    if(!permissionCheck(['staff_create','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    if($request->isMethod('post')) {
      $data = [
        'fname' => 'required',
        'lname' => 'required',
        'gender' => 'required',
        'email'=>'required|email|unique:users',
        'mobile' => 'required|regex:/[0-9]{9}/',
        'role'=>'required',
        'dob'=>'required',
        'employee_id' => 'required|unique:users',
        'academic_struct_id' => 'required',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
      DB::beginTransaction();
      try {
        $input = $request->all();
        //dd($input);
        $password = str_replace('-','',$request->dob);
        $insertData['fname'] = $request->fname;
        $insertData['mname'] = $request->mname;
        $insertData['lname'] = $request->lname;
        $insertData['full_name'] =  trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : ''));
        $insertData['email'] = $request->email;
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
        $insertData['password'] = Hash::make($password);
        //$insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
        $insertData['client_id'] = Auth::user()->client_id;
        $insertData['user_type'] = 'op'; 
        $insertData['role']=null;
        $insertData['last_login_auth_struct'] = $request->academic_struct_id;
        $insertData['last_login_auth_struct_mobile'] = $request->academic_struct_id;
        $insertData['user_type_mobile'] = 'op';
        $insertData['academic_struct_id'] = $request->academic_struct_id;
        $insertData['status'] = 1; 
        $insertData['verified'] = 0;
        $insertData['detail'] = $request->detail;
        $insertData['availability'] = $request->availability;
        // dd($insertData);
        $data = User::create($insertData);
        $data->save();
        $insertId = $data->id;
        //$role_array = $request->input('role');
        $mail_data = [
          'fname'     => $insertData['fname'],
          'email'     => $insertData['email'],
          'user_type' => 'staff',
        ];
        if($request->input('role'))
        {
          /*Assign role*/
          ModelHasRolesModel::insert(['role_id'=>$request->input('role'),'model_type'=>'App\User','model_id'=>$insertId]);
          ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
        }
        if($insertId)
        {
          ActivityLog::create_activity_log('create', 'User', $insertId);          
          DB::commit();
          $role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
          DB::select("update users set role=".$role_id." where id=".$data->id);
          DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$data->id);
          /*Insert into academic_structure_user_role*/
          $academic_stc_user_role_data['academic_struct_id'] = $request->academic_struct_id;
          $academic_stc_user_role_data['academic_group_id'] = !empty($request->academic_group_id) ? $request->academic_group_id : NULL;
          $academic_stc_user_role_data['user_id'] = $insertId;
          $academic_stc_user_role_data['role_id'] = $role_id;
          $academic_stc_user_role_data['client_id'] = Auth::user()->client_id;
          $academic_stc_user_role_data['created_by'] = Auth::user()->id;
          $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
          $academic_stc_user_role->save();
          $academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
          ActivityLog::create_activity_log('create', 'Academic Structure User Role', $academicStructureUserRoleId);          
          DB::select('call parent_to_child_account_structure('.$insertId.')');


          $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

          // API call to sync user data to central domain start
          if ($syncSetting) {
            $response = User::syncUser($insertId); 
            if ($response) {
              User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
            }
          }
          // API call to sync user data to central domain end
          

          User::sendSingleOnboardEmail($mail_data);
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Staff')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->full_name]));
          return redirect()->route('user.index');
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
      $this->data['cities'] = AllCity::getAll();
      $this->data['states'] = AllState::getAll();
      $this->data['countries'] = AllCountry::getAll();
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
      //dd($this->data['role']);
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Staff');
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('user.index');
      $this->data['is_student'] = false;
      $this->data['required_role'] = true;
      if(Auth::user()->academic_group_id)
      {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $this->data['availability'] = AvailabilityModel::all();
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['is_edit'] = "n";
      $this->data['gender_list'] = GenderModel::getClientGender();
      return view(view_admin.'.user.form',$this->data);
    }
    //return view('admin.user.adduser')->with(['cities' => $this->data['cities'], 'states' => $this->data['states'], 'countries' => $this->data['countries'],'role'=> $this->data['role']]);
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\User  $user
   * @return \Illuminate\Http\Response
   */
  public function edit(Request $request, $id)
  {
    if(!permissionCheck(['staff_update','All Permission'])) {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->isMethod('post')) {
      //dd($request->all());
      $user = User::where('id', $id)->first();
      $currentIdentificationNumber = $user->employee_id;

      $data = [
        'fname' => 'required',
        'lname' => 'required',
        'gender' => 'required',
        'mobile' => 'required|regex:/[0-9]{9}/',
        'dob'=>'required',
        // 'employee_id' => [
        //     'required',
        //     Rule::unique('users')
        //         ->ignore($id, 'id')
        //         ->where(function ($query) {
        //             return $query->where('client_id', Auth::user()->client_id);
        //         })
        // ],
      ];
      if ($request->employee_id !== $currentIdentificationNumber) {
        $data['employee_id'] = [
            'required',
            Rule::unique('users')
                ->where(function ($query) {
                    return $query->where('client_id', Auth::user()->client_id);
                })
        ];
      } else {
          $data['employee_id'] = 'required';
      }
      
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
        //$insertData['email'] = $request->email;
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
        
        /*$insertData['role']=null;
        $insertData['last_login_auth_struct'] = $request->academic_struct_id;
        $insertData['academic_struct_id'] = $request->academic_struct_id;
        $insertData['academic_group_id'] = $request->academic_group_id;*/

        $insertData['status'] = isset($request->status) ? 1 : 0;
        $insertData['verified'] = isset($request->verified) ? 1 : 0;
        $insertData['detail'] = $request->detail;
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $insertData['availability'] = $request->availability;

        // dd($insertData);

        $isUpdate = $user->where('id',$id)->update($insertData);
        $insertId = $id;
        //dd($user->toArray());
        $insertData['email'] = $user->email;
        /* Employee Details */
        // $employeeData['employee_id']=$request->employee_id;
        // $employeeData['availability']=$request->availability;
        // $employeeData['updated_by']= Auth::user()->id;
        // $employee_update = EmployeeDetailsModel::where('user_id',$insertId)->update($employeeData);

        //ModelHasRolesModel::where('model_id',$id)->delete();
        //$role_array = $request->input('role');
        /*Assign role*/
        if($request->input('role'))
        {
          ModelHasRolesModel::insert(['role_id'=>$request->input('role'),'model_type'=>'App\User','model_id'=>$insertId]);
          ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
        }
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

          $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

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
            return redirect()->route('user.edit', $id)->withErrors($file_upload['msg']);
          }
          return redirect()->route('user.index');
          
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
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('user.index');
      $this->data['is_student'] = false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::where('academic_group_id',$this->data['row']->academic_group_id)->where('is_active','y')->get();
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['is_edit'] = "y";
      $this->data['availability'] = AvailabilityModel::all();
      $this->data['gender_list'] = GenderModel::getClientGender();

      return view(view_admin.'.user.form',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

  public function check_unique_email(Request $request, $id=NULL)
  {
    $user = User::where('email', $request->email);
    if($id) {
      $user = $user->where('id', '!=', $id);
    }
    if($user->exists()) {
      echo "false";
    } else {
      echo "true";
    }
  }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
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
        $this->data['roles'] = implode(', ', array_unique($account_role->toArray()));
      }
      $this->data['course_details']=null;
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('user.index');
      $this->data['route_edit'] = route('user.edit', $id);
      $this->data['route_delete'] = route('user.delete', $id);
      $this->data['route_security'] = route('user.security', $id);
      $this->data['is_student'] = false;
      $this->data['is_teacher'] = true;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['ajaxUrlAccountRole'] = route('user.assignedRoleAjax', $id);
      $this->data['account_role_url'] = route('user.assignNewRole', $id);
      $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();
      return view(theme_admin.'.user.profile',$this->data);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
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
            $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

            if ($syncSetting) {
              $response = User::syncUser($id);
              if ($response) {
                User::where('id', $id)->update(['sync_to_parent' => 'y','is_default_password_update' => 'y']);
              }
            }
            // API call to sync user data to central domain end
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Password')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$user->full_name]));
            return redirect()->route('user.security', $id);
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
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('user.index');
      $this->data['route_edit'] = route('user.edit', $id);
      $this->data['route_profile'] = route('user.profile', $id);
      $this->data['is_student'] = false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();
      return view(theme_admin.'.user.security',$this->data);
      }
    }

    /**
     * Change Status : Active / Inactive
     * @param Request
     * @return JSON [success]
     */
    public function change_status(Request $request)
    {
      if(!permissionCheck(['staff_update','All Permission'])) {
        return response()->json(['error' => trans('flash.NoPermission')]);
      }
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
                $data = User::findOrFail($request->id);
                $data->status = $request->status;
                $data->save();
                ActivityLog::create_activity_log('change status', 'User', $request->id);          
                DB::commit();
                $status_change = ['module'=>__('adminstaticword.Staff'),'title'=>$data->full_name];
                return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
      }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function delete(Request $request, $id)
    {
      if(!permissionCheck(['staff_delete','All Permission'])) {
        if ($request->ajax()) {
          return response()->json(['error' => trans('flash.NoPermission')]);
        } else {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
      }
      DB::beginTransaction();
      try {
        $data = User::findOrFail($request->id);
        if ($data->user_img != null)
        { 
          if(ImageHelper::file_exists_check('profile_img/'.$data->user_img)){
            ImageHelper::file_remove('profile_img',$data->user_img);
          }
        }
        $data->user_img = NULL;
        $data->is_deleted = 'y';
        $data->save();
        ActivityLog::create_activity_log('delete', 'User', $request->id);
        DB::commit();
        if ($request->ajax()) {
          return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Staff')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=> $data->full_name])]);
        } else {
          Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Staff')]));
          Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>$data->full_name]));
          return redirect()->route('user.index');
        }
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    } 

    public function delete_all(Request $request)
    {
      if(!permissionCheck(['staff_delete','teacher_delete','student_delete','All Permission']))
      {
        return response()->json(['error' => trans('flash.NoPermission')]);
      }
      DB::beginTransaction();
      try {
        $users = $request->user_id;
        $user_type = $request->user_type;
        if($users) {
          foreach($users as $user)
          {
            $data = User::findOrFail($user);
            if ($data->user_img != null)
            { 
              if(ImageHelper::file_exists_check('profile_img/'.$data->user_img)){
                ImageHelper::file_remove('profile_img',$data->user_img);
              }
            }
            $data->user_img = NULL;
            $data->is_deleted = 'y';
            $data->save();
          }
        }
        ActivityLog::create_activity_log('bulk delete', 'Users', '-100');          
        DB::commit();
        return response()->json(['success' => trans('flash.Deleted',['module'=>$user_type]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=> 'selected '.$user_type])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\User  $user
   * @return \Illuminate\Http\Response
   */

  public function edit_profile(Request $request)
  {
    $id = Auth::user()->id;
    if($request->isMethod('post')) {
      //dd($request->all());
      $user = User::where('id', $id)->first();
      $data = [
        'fname' => 'required',
        'lname' => 'required',
        'mobile' => 'required|regex:/[0-9]{9}/',
        'dob'     =>'required'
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
        $insertData['mobile'] = $request->mobile;
        $insertData['dob'] = Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d');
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
        $insertData['detail'] = $request->detail;
        $isUpdate = $user->where('id',$id)->update($insertData);
        $insertId = $id;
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
          ActivityLog::create_activity_log('update', 'User', $insertId);          
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Profile')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>'Your Profile']));
          if(!$file_upload['status']) {
            return redirect()->route('user.edit_profile')->withErrors($file_upload['msg']);
          }
          return redirect()->route('admin.index');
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
      $this->data['countries'] = Allcountry::getAll();
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
      $this->data['row'] = User::findorfail($id);
      $this->data['states'] = Allstate::getAll($this->data['row']->country_id);
      $this->data['cities'] = Allcity::getAll($this->data['row']->state_id);
      $this->data['rstates'] = Allstate::getAll($this->data['row']->rcountry_id);
      $this->data['rcities'] = Allcity::getAll($this->data['row']->rstate_id);

      $this->data['programs'] = ProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
      $this->data['program_students'] = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->count() ? ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->first() : '';
      //dd($this->data['row']->toArray());
      $this->data['user_roles'] = array();
      $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
      if($user_role)
      {
        $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
      }        
      $this->data['employeeDetails'] = EmployeeDetailsModel::where('user_id',$id)->first();
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('user.index');
      $this->data['route_delete'] = route('user.delete', $id);
      $this->data['is_student'] = ($this->data['row']->user_type == 's') ? true : false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      if($this->data['row']->user_type=='s') {
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Student');
        return view(view_student.'.user.edit_profile',$this->data);
      } else if($this->data['row']->user_type=='t') {
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['ajaxUrlAccountRole'] = "";
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
        $this->data['availability'] = AvailabilityModel::all();
        return view(view_teacher.'.user.edit_profile',$this->data);
      } else {
        $this->data['availability'] = AvailabilityModel::all();
        $this->data['parent_title'] = __('adminstaticword.Admin');
        $this->data['route_list'] = route('user.my_profile');
        $this->data['ajaxUrlAccountRole'] = "";
        $this->data['availability'] = AvailabilityModel::all();
        return view(view_admin.'.user.edit_profile',$this->data);
      }
    }
  }


  public function my_profile(Request $request)
  {
    $id = Auth::user()->id;
    $this->data['user_type'] = Auth::User()->user_type;
    $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
                ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
                ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
                ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
                ->leftJoin('adm_mst_section as s','s.section_id','ps.section_id')
                ->leftJoin('adm_trn_term as t',function($join){
                    $join->on('t.term_id','=','ps.term_id')
                        ->where('t.is_active','y');
                  })
                ->where('users.id',$id);
    if(Auth::User()->user_type=='s' && Auth::User()->suppot_user_type!='c')
    {
      $user = $user->where('ps.is_active','y');
    }  
    $user = $user->select('users.*',DB::raw("CONCAT(up.name, ' (', up.code, ')') as program_name"),'p.name as semester_name','as.name as account_name','conloc.nicename as country_name','s.name as section_name')
                  ->first();

    $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                ->pluck('cr.role_name');
    $this->data['roles'] = 'N/A';
    if($account_role) {
      $this->data['roles'] = implode(', ', $account_role->toArray());
    }
    
    $this->data['row'] = $user;
    $this->data['title'] = $user->full_name;
    $this->data['is_student'] = ($this->data['row']->user_type == 's') ? true : false;
    $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
    if($this->data['row']->user_type=='s') {
      $this->data['route_list'] = route('user.my_profile');
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['profile_leftbar'] = view(view_student.'.user.profile_leftbar', $this->data)->render();
      return view(view_student.'.user.my_profile',$this->data);
    } else if($this->data['row']->user_type=='t') {
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('user.my_profile');
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['profile_leftbar'] = view(view_teacher.'.user.profile_leftbar', $this->data)->render();
      return view(view_teacher.'.user.my_profile',$this->data);
    } else {


      /////////////////////////////// Start Code for SWITCH ROLE ACCOUNT ///////////////////////////
          $id = Auth::user()->id;
          $user_type = Auth::user()->user_type;

          $suppot_user_type = Auth::user()->suppot_user_type;

          $client_id = Auth::user()->client_id;

          if($user_type == "c" || $suppot_user_type == "c"){
                 $sql = 'SELECT
                      t1.*,
                      `cr`.`role_name`,
                      roles.id as role_id,
                      `roles`.`name` AS `unique_role_name`
                  FROM
                      `roles`
                  JOIN `adm_trn_client_role` AS `cr`
                  ON
                      `cr`.`client_role_id` = `roles`.`client_role_id`
                      and cr.client_id = '.$client_id.'
                  JOIN
                  (
                  SELECT
                      as.academic_struct_id,
                      `as`.`name` AS `account_name`,
                      `at`.`type_name`,
                      as.academic_group_id
                      FROM
                  `adm_tran_academic_struct` AS `as`
                  
                  JOIN `adm_mst_academic_type` AS `at`
                  ON
                      `at`.`academic_type_id` = `as`.`academic_type_id` and as.client_id = '.$client_id.' ) as t1 on 1=1
                      ORDER BY `t1`.`type_name`';
              } else {
                $sql = 'SELECT
                `asur`.`academic_struct_id`,
                `asur`.`academic_group_id`,
                `asur`.`role_id`,
                `asur`.`user_id`,
                `cr`.`role_name`,
                `as`.`name` AS `account_name`,
                `at`.`type_name`,
                `roles`.`name` AS `unique_role_name`
                FROM
                    `adm_trn_academic_structure_user_role` AS `asur`
                JOIN `roles` ON `roles`.`id` = `asur`.`role_id`
                JOIN `adm_trn_client_role` AS `cr`
                ON
                    `cr`.`client_role_id` = `roles`.`client_role_id`
                JOIN `adm_tran_academic_struct` AS `as`
                ON
                    `asur`.`academic_struct_id` = `as`.`academic_struct_id`
                JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id`
                where `asur`.`user_id` = '.$id;
              }
              

          $result = DB::select($sql);
          
          $nestedArray = [];

          foreach ($result as $item) {
              $nestedArray[$item->academic_struct_id][] = [
                  'academic_group_id' => $item->academic_group_id,
                  'academic_struct_id' => $item->academic_struct_id,
                  'role_id' => $item->role_id,
                  'role_name' => $item->role_name,
                  'account_name' => $item->account_name,
                  'type_name' => $item->type_name,
                  'unique_role_name' => $item->unique_role_name
              ];
          }

          $this->data['account_role'] = $nestedArray;
          //dd($this->data['account_role']);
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
          $user = $user->select('users.*',DB::raw("CONCAT(up.name, ' (', up.code, ')') as program_name"),'p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                      ->first();
                      $this->data['row'] = $user;

          $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                      ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                      ->where('adm_trn_academic_structure_user_role.user_id', $id)
                      ->pluck('cr.role_name');
          $this->data['roles'] = 'N/A';
          // if($account_role) {
          //   $this->data['roles'] = implode(', ', $account_role->toArray());
          // }

          if($account_role) {
            $this->data['roles'] = implode(', ', array_unique($account_role->toArray()));
          }

          //$this->data['row'] = User::findorfail($id);
          $this->data['title'] = $this->data['row']->full_name;
          
          
          $this->data['is_student'] = false;
          $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;

          $this->data['switch_account_url'] = route('user.switchRoleAccount');
          $this->data['route_list'] = route('user.switchRoleAccount');
          $this->data['parent_title'] = __('adminstaticword.Admin');
          $this->data['ajaxUrlAccountRole'] = "";
          $this->data['account_change_url'] = route('user.switchRoleAccount');

      /////////////////////////////// End Code for SWITCH ROLE ACCOUNT ///////////////////////////


      $this->data['parent_title'] = __('adminstaticword.Admin');
      $this->data['route_list'] = route('user.my_profile');
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['profile_leftbar'] = view(theme_admin.'.user.profile_leftbar', $this->data)->render();
      return view(theme_admin.'.user.my_profile',$this->data);
    }
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  \App\User  $user
   * @return \Illuminate\Http\Response
   */
  public function my_security(Request $request)
  {
    $id = Auth::user()->id;
    if($request->isMethod('post')) 
    {
      $data = [
        'current_password' => 'required',
        'new_password' => 'required|min:8',
        'confirm_password'=>'required_with:new_password|same:new_password|min:8',
      ];
      $validator = Validator::make($request->all(),$data, []);
      if(!(Hash::check($request->current_password, Auth::user()->password))) {
        $validator->after(function ($validator){
          $validator->errors()->add('Password Mismatch', 'Your current password does not match');
        });
      }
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
          ActivityLog::create_activity_log('update password', 'User', $id);          
          DB::commit();
          // API call to sync user data to central domain start
          $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

          if ($syncSetting) {
            $response = User::syncUser($id);
            if ($response) {
              User::where('id', $id)->update(['sync_to_parent' => 'y','is_default_password_update' => 'y']);
            }
          }
          // API call to sync user data to central domain end
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Password')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$user->full_name]));
          return redirect()->route('user.security', $id);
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


      //$this->data['row'] = User::findorfail($id);
      $this->data['title'] = $this->data['row']->full_name;
      
      
      $this->data['is_student'] = false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      if($this->data['row']->user_type=='s') {
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['profile_leftbar'] = view(view_student.'.user.profile_leftbar', $this->data)->render();
        return view(view_student.'.user.my_security',$this->data);
      } else if($this->data['row']->user_type=='t') {
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['profile_leftbar'] = view(view_teacher.'.user.profile_leftbar', $this->data)->render();
        return view(view_teacher.'.user.my_security',$this->data);
      } else {
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Admin');
        $this->data['ajaxUrlAccountRole'] = "";
        $this->data['profile_leftbar'] = view(theme_admin.'.user.profile_leftbar', $this->data)->render();
        return view(theme_admin.'.user.my_security',$this->data);

      }
    }
  }

  /*
  public function assignNewRoleBackup(Request $request, $id)
  {
    
    if($request->isMethod('post')) { 
      $rule  =  array(
        'academic_struct_id' => 'required',
        'role_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $duplicateCheck = AcademicStructureUserRoleModel::where(['academic_struct_id' => $request->academic_struct_id,'role_id' => $request->role_id,'user_id' => $id])->count();
          if($duplicateCheck){
            return \Response::json(['status' => 'false', 'error'=> trans('flash.error'), 'success_details'=> "Selected user already assigned to this user."]);
          } else {
            $input = array(
              'academic_group_id'   => $request->academic_group_id,
              'academic_struct_id'  => $request->academic_struct_id,
              'user_id'             => $id,
              'role_id'             => $request->role_id,
              'client_id'           => Auth::User()->client_id,
              'created_by'          => Auth::User()->id 
            );
            $data = AcademicStructureUserRoleModel::create($input);
            $data->save();

            $input_role = array(
              'model_id'             => $id,
              'role_id'             => $request->role_id,
              'model_type'           => 'App\User'
            );

            $RoledataCount = ModelHasRolesModel::where('model_id', $id)->where('role_id', $request->role_id)->count();
            if($RoledataCount <= 0) {
              $Roledata = ModelHasRolesModel::create($input_role);
              $Roledata->save();
            }   

            DB::commit();
          }
          
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added'), 'success_details'=> trans('flash.AddedSuccessfully')]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['user_id'] = $id;
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,null,'y');
			$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
			$formHtml = view(view_admin.'.user.role_assign_form', $this->data)->render();
      $this->data['ajaxUrlAccountRole'] = "";
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.assignNewRole',$id)]);
    }
  }
  */

  // Modified by Amit
  public function assignNewRole(Request $request, $id)
  {
    
    if($request->isMethod('post')) { 
      $rule  =  array(
        'academic_struct_id' => 'required',
        'role_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $duplicateCheck = AcademicStructureUserRoleModel::where(['academic_struct_id' => $request->academic_struct_id,'role_id' => $request->role_id,'user_id' => $id])->count();
          if($duplicateCheck){
            return \Response::json(['status' => 'false', 'error'=> trans('flash.error'), 'success_details'=> "Selected user already assigned to this user."]);
          } else {
            $user = User::findOrFail($id);
            $academic_struct_id = $user->academic_struct_id;
            $input = array(
              'academic_group_id' 	=> $request->academic_group_id,
              'academic_struct_id' 	=> $request->academic_struct_id,
              'user_id' 	          => $id,
              'role_id' 	          => $request->role_id,
              'client_id'						=> Auth::User()->client_id,
              'created_by'					=> Auth::User()->id	
            );
            $data = AcademicStructureUserRoleModel::create($input);
            $data->save();
            $academicStructureUserRoleId = $data->academic_structure_user_role_id;
            ActivityLog::create_activity_log('create', 'Academic Structure User Role', $academicStructureUserRoleId);          

            $input_role = array(
              'model_id'             => $id,
              'role_id'             => $request->role_id,
              'model_type'           => 'App\User'
            );

            $RoledataCount = ModelHasRolesModel::where('model_id', $id)->where('role_id', $request->role_id)->count();
            if($RoledataCount <= 0) {
              $Roledata = ModelHasRolesModel::insert($input_role);
              ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
            } 
            $academic_struct_ids = AcademicStructureUserRoleModel::whereUserId($id)->pluck('academic_struct_id')->all();
            if(!in_array($academic_struct_id,$academic_struct_ids)) {
              $new_academic_struct_id = NULL;
              if($academic_struct_ids) {
                $new_academic_struct_id = $academic_struct_ids[0];
              }
              $update_data = [
                'academic_struct_id' => $new_academic_struct_id,
                'last_login_auth_struct' => NULL,
                'access_to_academic_struct_id' => NULL,
                'updated_by' => Auth::User()->id
              ];
              User::where('id',$id)->update($update_data);
            }
            DB::commit();
          }
          
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added'), 'success_details'=> trans('flash.RoleAssignedSuccess')]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['user_id'] = $id;
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $formHtml = view(theme_admin.'.user.role_assign_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('adminteacher.assignNewRole',$id)]);
    }
  }

  public function assignedRoleAjax(Request $request, $id){
    if ($request->ajax()) {
        try {
          sleep(1);
          $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id');
          $account_role = $account_role->join('adm_tran_academic_struct as as', 'as.academic_struct_id', 'adm_trn_academic_structure_user_role.academic_struct_id');
          $account_role = $account_role->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id');
          $account_role = $account_role->select('cr.role_name','as.name as account_name','adm_trn_academic_structure_user_role.academic_structure_user_role_id as id','adm_trn_academic_structure_user_role.user_id')->where('adm_trn_academic_structure_user_role.user_id', $id);

          //dd($account_role);
          if(permissionCheck(['delete_user_role','All Permission'])) {
            $delete_user_role = true;
          } else{
            $delete_user_role = false;
          }

          if(permissionCheck(['update_user_role','All Permission'])) {
            $update_user_role = true;
          } else{
            $update_user_role = false;
          }


          return DataTables::of($account_role)
            ->addColumn('action', function($row) use($delete_user_role, $update_user_role){
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';
                          if($delete_user_role) {

                            $btn .= '<form class="form-delete-role" id="form_delete_'.$row->id.'" data-title="Role" action="'.route("user.deleteRole",$row->id).'" method="post">'.csrf_field().'<button type="submit" class="dropdown-item text-danger">Delete</button>
                             </form>';
                          }
                            
                          $btn .= '</div>
                        </div>';
                        if($update_user_role) {

                          $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("user.assignedRoleUpdate",[$row->id, $row->user_id]).'" data-title="'.__('adminstaticword.Edit').' "><i class="text-primary ti ti-pencil"></i></a>';
                        }
                return $btn;
            })
            ->rawColumns(['full_name','email','action'])
            ->make(true);
          }
          catch(Exception $e)
          {
            return null;
          }     
      } 
  }

  // Modified by Amit
  public function assignedRoleUpdate(Request $request, $id, $user_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'academic_struct_id' => 'required',
        'role_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $duplicateCheck = AcademicStructureUserRoleModel::where(['academic_struct_id' => $request->academic_struct_id,'role_id' => $request->role_id,'user_id' => $user_id])->where('academic_structure_user_role_id','!=', $id)->count();

          if($duplicateCheck){
            return \Response::json(['status' => 'false', 'error'=> trans('flash.error'), 'success_details'=> "Selected role already assigned to this user."]);
          } else {
            $data = AcademicStructureUserRoleModel::findOrFail($id);

            $input = array(
              'academic_group_id' 	=> $request->academic_group_id,
              'academic_struct_id' 	=> $request->academic_struct_id,
              'role_id' 	          => $request->role_id,
              'updated_by'					=> Auth::User()->id	
            );
            $checkRoleOtherAccount = AcademicStructureUserRoleModel::where('academic_struct_id', '!=', $data->academic_struct_id)->where('role_id', $data->role_id)->where('user_id', $user_id)->count();
            if($checkRoleOtherAccount <= 0) {
              $RoledataDelete = ModelHasRolesModel::where('model_id', $user_id)->where('role_id', $data->role_id)->delete();
            }              
            $data->update($input);
            ActivityLog::create_activity_log('update', 'Academic Structure User Role', $id);          

            $input_role = array(
              'model_id' => $user_id,
              'role_id' => $request->role_id,
              'model_type' => 'App\User'
            );
            $RoledataCount = ModelHasRolesModel::where('model_id', $user_id)->where('role_id', $request->role_id)->count();
            if($RoledataCount <= 0) {
              $Roledata = ModelHasRolesModel::insert($input_role);
              ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
            }   


            DB::commit();
          }
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated'), 'success_details'=> trans('flash.RoleAssignedUpdate')]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['user_id'] = $user_id;
      $this->data['row'] = AcademicStructureUserRoleModel::findOrFail($id);
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::User()->client_id, $this->data['row']->academic_group_id);
      
      //dd($this->data['role']);
      $formHtml = view(theme_admin.'.user.role_assign_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('adminteacher.assignedRoleUpdate',[$id,$user_id])]);

    }
  }
  // Modified by Amit
  public function deleteRole(Request $request, $id)
  {
    DB::beginTransaction();
    try {

      $data = AcademicStructureUserRoleModel::findOrFail($id);
      $user = User::findOrFail($data->user_id);
      $user_type = $user->user_type;
      $academic_struct_id = $user->academic_struct_id;
      $checkRoleOtherAccount = AcademicStructureUserRoleModel::where('academic_struct_id', '!=', $data->academic_struct_id)->where('role_id', $data->role_id)->where('user_id', $data->user_id)->count();

      if($checkRoleOtherAccount <= 0) {
        $RoledataDelete = ModelHasRolesModel::where('model_id', $data->user_id)->where('role_id', $data->role_id)->delete();
      }
      
      $delete_data = AcademicStructureUserRoleModel::where('academic_structure_user_role_id', $request->id)->delete();
      ActivityLog::create_activity_log('delete', 'Academic Structure User Role', $request->id);          
      DB::commit();
      $academic_struct_ids = AcademicStructureUserRoleModel::whereUserId($data->user_id)->pluck('academic_struct_id')->all();
      if(!in_array($academic_struct_id,$academic_struct_ids)) {
        $new_academic_struct_id = NULL;
        if($academic_struct_ids) {
          $new_academic_struct_id = $academic_struct_ids[0];

          // Determine user_type based on the role in the new academic structure
          $roleData = AcademicStructureUserRoleModel::from('adm_trn_academic_structure_user_role as asur')
              ->join('roles as r', function($join) {
                  $join->on('r.id', '=', 'asur.role_id')
                        ->on('asur.client_id', '=', 'r.client_id');
              })
              ->where('asur.academic_struct_id', $new_academic_struct_id)
              ->where('asur.user_id', $data->user_id)
              ->select('r.is_teacher_spacific', 'r.student_specific')
              ->first();
            
          if($roleData) {
              if($roleData->is_teacher_spacific == 'y') {
                  $new_user_type = 't';
              } elseif($roleData->student_specific == 'y') {
                  $new_user_type = 's';
              } else {
                  $new_user_type = 'op';
              }
          }
        }
        $update_data = [
          'academic_struct_id' => $new_academic_struct_id,
          'last_login_auth_struct' => NULL,
          'access_to_academic_struct_id' => NULL,
          'updated_by' => Auth::User()->id
        ];
        User::where('id',$user->id)->update($update_data);
      }
      return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Teacher')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>"Role"])]);
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  }  


  /*public function assignedRoleUpdateBackup(Request $request, $id, $user_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'academic_struct_id' => 'required',
        'role_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $duplicateCheck = AcademicStructureUserRoleModel::where(['academic_struct_id' => $request->academic_struct_id,'role_id' => $request->role_id,'user_id' => $user_id])->where('academic_structure_user_role_id','!=', $id)->count();

          if($duplicateCheck){
            return \Response::json(['status' => 'false', 'error'=> trans('flash.error'), 'success_details'=> "Selected user already assigned to this user."]);
          } else {
            $data = AcademicStructureUserRoleModel::findOrFail($id);

            $input = array(
                'academic_group_id'   => $request->academic_group_id,
                'academic_struct_id'  => $request->academic_struct_id,
                'role_id'             => $request->role_id,
                'updated_by'          => Auth::User()->id 
              );
              
            $data->update($input);




            DB::commit();
          }
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated'), 'success_details'=> trans('flash.UpdatedSuccessfully')]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['user_id'] = $user_id;
      $this->data['row'] = AcademicStructureUserRoleModel::findOrFail($id);
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,null,'y');
			$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::User()->client_id, $this->data['row']->academic_group_id);
      
      //dd($this->data['role']);
      $formHtml = view(view_admin.'.user.role_assign_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.assignedRoleUpdate',[$id,$user_id])]);



    }
  }*/


  /*
  public function deleteRoleBackup(Request $request, $id)
  {
    DB::beginTransaction();
    try {
      $data = AcademicStructureUserRoleModel::where('academic_structure_user_role_id', $request->id)->delete();
      DB::commit();
      return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Teacher')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>"Role"])]);
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  }
  */

  public function switchRoleAccount(Request $request)
  {
    $id = Auth::user()->id;
    $user_type = Auth::user()->user_type;

    $suppot_user_type = Auth::user()->suppot_user_type;

    $client_id = Auth::user()->client_id;
    if($request->isMethod('post')) 
    {


      DB::beginTransaction();
      try {
        $user = User::where('id', $id)->first();
        $struct_id = $request->struct_id;
        $group_id = $request->group_id;
        
        
        if(($user_type == "c" || $suppot_user_type=="c") && $struct_id == null && $request->role_id == null){


          $role_id = Auth::user()->role;
          $role_name = RoleModel::select('name')->where('id', $role_id)->first();
          $input = array(
            'last_login_auth_struct' => null,
            'last_login_role' => $role_name->name,
            'user_type'=>'c',
            'suppot_user_type'=>null

          );
        } else {

          

          $role_id = $request->role_id;


          $role_name = RoleModel::select('name')->where('id', $role_id)->first();

          $input = array(
            'last_login_auth_struct' => $struct_id,
            'last_login_role' => $role_name ? $role_name->name : Auth::user()->client_id,
          );

          if($user_type == "c" || $suppot_user_type == "c")
          {


            $input['suppot_user_type']="c";
          }


          /*check role nature*/
          if(RoleModel::where('id',$request->role_id)->where('student_specific','y')->count())
          {
            $input['user_type'] = 's';
          }
          else if(RoleModel::where('id',$request->role_id)->where('is_teacher_spacific','y')->count())
          {
            $input['user_type'] = 't';
          }
          else
          {
            
            $input['user_type'] = 'op';           
          
          }

        }
        //print_r($input);
        //die;
        $isUpdate = $user->update($input);

        if($isUpdate)
        {
          ActivityLog::create_activity_log('update', 'User', $id);          
          DB::commit();
         

          DB::select('call parent_to_child_account_structure('.Auth::User()->id.')');

          if(Auth::User())
          {
            $result = User::select('users.last_login_role', 'cr.role_name','ats.name')
            //->join('roles as r', 'r.name', '=', 'users.last_login_role')
            ->join('roles as r', DB::raw('BINARY r.name'), '=', DB::raw('BINARY users.last_login_role')) // Modified by AMIT
            ->join('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'r.client_role_id')
            ->join('adm_tran_academic_struct as ats', 'ats.academic_struct_id', '=', 'users.last_login_auth_struct')
            ->where('users.id', Auth::User()->id);
            if($result->count() > 0)
            {
              $result = $result->first();
              Session::put('current_role', $result->role_name);
              Session::put('current_academic_struct', $result->name);                           
            }
            else
            {
              session(['current_role' => 'Client']); 
            }
          }

          return response()->json(['success' => trans('flash.Updated',['module'=> "Account & Role"]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>"Role"])]);
        }
        else
        {
          DB::rollback();
          return back();
        }
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    } else {
          if($user_type == "c" || $suppot_user_type == "c"){
             $sql = 'SELECT
                  t1.*,
                  `cr`.`role_name`,
                  roles.id as role_id,
                  `roles`.`name` AS `unique_role_name`
              FROM
                  `roles`
              JOIN `adm_trn_client_role` AS `cr`
              ON
                  `cr`.`client_role_id` = `roles`.`client_role_id`
                  and cr.client_id = '.$client_id.'
              JOIN
              (
              SELECT
                  as.academic_struct_id,
                  `as`.`name` AS `account_name`,
                  `at`.`type_name`,
                  as.academic_group_id
                  FROM
              `adm_tran_academic_struct` AS `as`
              
              JOIN `adm_mst_academic_type` AS `at`
              ON
                  `at`.`academic_type_id` = `as`.`academic_type_id` and as.client_id = '.$client_id.' ) as t1 on 1=1
                  ORDER BY `t1`.`type_name`';
          } else {
            $sql = 'SELECT
            `asur`.`academic_struct_id`,
            `asur`.`academic_group_id`,
            `asur`.`role_id`,
            `asur`.`user_id`,
            `cr`.`role_name`,
            `as`.`name` AS `account_name`,
            `at`.`type_name`,
            `roles`.`name` AS `unique_role_name`
            FROM
                `adm_trn_academic_structure_user_role` AS `asur`
            JOIN `roles` ON `roles`.`id` = `asur`.`role_id`
            JOIN `adm_trn_client_role` AS `cr`
            ON
                `cr`.`client_role_id` = `roles`.`client_role_id`
            JOIN `adm_tran_academic_struct` AS `as`
            ON
                `asur`.`academic_struct_id` = `as`.`academic_struct_id`
            JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id`
            where `asur`.`user_id` = '.$id;
          }
          

      $result = DB::select($sql);
      
      $nestedArray = [];

      foreach ($result as $item) {
          $nestedArray[$item->academic_struct_id][] = [
              'academic_group_id' => $item->academic_group_id,
              'academic_struct_id' => $item->academic_struct_id,
              'role_id' => $item->role_id,
              'role_name' => $item->role_name,
              'account_name' => $item->account_name,
              'type_name' => $item->type_name,
              'unique_role_name' => $item->unique_role_name
          ];
      }

      $this->data['account_role'] = $nestedArray;
      //dd($this->data['account_role']);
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

      //$this->data['row'] = User::findorfail($id);
      $this->data['title'] = $this->data['row']->full_name;
      
      
      $this->data['is_student'] = false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      if($this->data['row']->user_type=='s') {

        $this->data['route_list'] = route('user.switchRoleAccount');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['ajaxUrlAccountRole'] = "";
        $this->data['account_change_url'] = route('user.switchRoleAccount');
        $this->data['profile_leftbar'] = view(view_student.'.user.profile_leftbar', $this->data)->render();
        return view(view_student.'.user.switch_role_account',$this->data);

      } else if($this->data['row']->user_type=='t') {
        $this->data['route_list'] = route('user.switchRoleAccount');
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['ajaxUrlAccountRole'] = "";
        $this->data['account_change_url'] = route('user.switchRoleAccount');
        $this->data['profile_leftbar'] = view(view_teacher.'.user.profile_leftbar', $this->data)->render();
        return view(view_teacher.'.user.switch_role_account',$this->data);
      } else {
        $this->data['route_list'] = route('user.switchRoleAccount');
        $this->data['parent_title'] = __('adminstaticword.Admin');
        $this->data['ajaxUrlAccountRole'] = "";
        $this->data['account_change_url'] = route('user.switchRoleAccount');
        $this->data['profile_leftbar'] = view(theme_admin.'.user.profile_leftbar', $this->data)->render();
        return view(theme_admin.'.user.switch_role_account',$this->data);

      }
    }
  }

  public function viewAsStudent(Request $request){
    $userDetails = Auth::user();
    /* View as a student operation  */

    /* =========================== */
    return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    
  }

  public function student_program_details(Request $request)
  {
    if($request->ajax())
      {
        try
        {
          $program_details = ProgramStudentModel::Join('users as u','u.id','adm_tran_program_student.user_id')
          ->leftJoin('adm_mst_university_program as program','program.university_program_id','=','adm_tran_program_student.university_program_id')
          ->leftJoin('adm_mst_program as semester','semester.program_id', '=', 'adm_tran_program_student.program_id')

          ->leftJoin('adm_mst_section as school','school.section_id','=','adm_tran_program_student.section_id')

          ->leftJoin('adm_mst_section as section','section.section_id','=','adm_tran_program_student.section_id_2')

          ->leftJoin('adm_mst_section as stream','stream.section_id','=','adm_tran_program_student.section_id_3')

          ->select('adm_tran_program_student.program_student_id','adm_tran_program_student.roll_no',DB::raw("CONCAT(program.name, ' (', program.code, ')') AS program_name"),'school.name as school_type','section.name as section_name','stream.name as stream_name','semester.name as semester_name', DB::raw("DATE_FORMAT(adm_tran_program_student.created_at, '%d-%M-%Y') as enrolled_on"))
          ->where('adm_tran_program_student.user_id', '=' , Auth::user()->id)
          ->where('adm_tran_program_student.client_id', '=' , Auth::User()->client_id)
          ->get();

          return DataTables::of($program_details)
          ->addIndexColumn()
          ->addColumn('action', function($row){
            $btn = '';
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('student.program_details_update',$row->program_student_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Details').'"><i class="text-primary ti ti-pencil"></i></a>';
            return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);
          
        }
        catch(Exception $e)
        {
          return null;
        }
      }
      else
      {
      $id = Auth::user()->id;
      $this->data['user_type'] = Auth::User()->user_type;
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
      $user = $user->select('users.*',DB::raw("CONCAT(up.name, ' (', up.code, ')') AS program_name"),'p.name as semester_name','as.name as account_name','conloc.nicename as country_name')
                    ->first();

      $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                  ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                  ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                  ->pluck('cr.role_name');
      $this->data['roles'] = 'N/A';
      if($account_role) {
        $this->data['roles'] = implode(', ', $account_role->toArray());
      }
      
      $this->data['row'] = $user;
      $this->data['title'] = $user->full_name;
      $this->data['is_student'] = ($this->data['row']->user_type == 's') ? true : false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      if($this->data['row']->user_type=='s') {
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['profile_leftbar'] = view(view_student.'.user.profile_leftbar', $this->data)->render();
        return view(view_student.'.user.student_program_details',$this->data);
      }
    }
  }

  public function student_academic_details(Request $request)
  {
    if($request->ajax())
      {
        try
        {
          
          
        }
        catch(Exception $e)
        {
          return null;
        }
      }
      else
      {
      $id = Auth::user()->id;
      
      // if(Auth::User()->user_type=='s' && Auth::User()->suppot_user_type!='c')
      // {
      //   $user = $user->where('ps.is_active','y');
      // }  

      $this->data['user_type'] = Auth::User()->user_type;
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
      $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name')->first();

      $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                  ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                  ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                  ->pluck('cr.role_name');
      $this->data['roles'] = 'N/A';
      if($account_role) {
        $this->data['roles'] = implode(', ', $account_role->toArray());
      }
      
      $profileData = StudentProfileModel::join('users as u','u.identification_number','adm_sync_student_profile_data.enrollment_no')->where('u.id',$id)->select('adm_sync_student_profile_data.*')->first();
      $this->data['row'] = $user;
      $this->data['profileData'] = $profileData;
      $this->data['title'] = $user->full_name;
      $this->data['is_student'] = ($this->data['row']->user_type == 's') ? true : false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      if($this->data['row']->user_type=='s') {
        $this->data['route_list'] = route('user.my_profile');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['profile_leftbar'] = view(view_student.'.user.profile_leftbar', $this->data)->render();
        return view(view_student.'.user.student_academic_details',$this->data);
      }
    }
  }

  public function export_criteria(Request $request)
  {
    $this->data['columns'] = [
      'user_name'             => 'Name',
      'identification_number' => 'Employee ID',
      'email'                 => 'Email',
      'dob'                   => 'DOB',
      'mobile'                => 'Mobile',
      'account'               => 'Account',
      'roles'                 => 'Roles',
      'verification_status'   => 'Verification Status',
      'profile_status'        => 'Profile Status'
    ];
    $formHtml = view(theme_admin.'.user.export_criteria', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('user.export')]);
  }

  public function export(Request $request)
  {
    $file_name="staff_report_".time().".xls";
    ob_end_clean();
    ob_start();
    return Excel::download(new StaffReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
  }

  public function bulk_reset_password_student(Request $request)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
      try
      {
        sleep(1);
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                     ->join('roles as r','r.id','mhr.role_id')
                     ->join('adm_tran_program_student as ps',function($join) {
                        $join->on('ps.user_id','users.id')
                             ->where('ps.is_active','y');
                      })
                      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
                      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','ps.academic_struct_id')
                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.is_deleted','n')
                      ->where('users.is_default_password_update','n')
                      ->where('users.client_id',Auth::User()->client_id);
                      if($request->term_id)
                      {
                        $users = $users->where('ps.term_id',$request->term_id);
                      }

                      if($request->program_id)
                      {
                        $users = $users->where('ps.program_id',$request->program_id);
                      }
                      
                      if($request->university_program_id)
                      {
                        $users = $users->where('up.university_program_id',$request->university_program_id);
                      }
                      


                      if(!empty($parentChildAccount))
                      {
                        $users = $users->whereIn('up.academic_struct_id',$parentChildAccount);
                      }
                      if($request->mobile_no)
                      {
                        $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
                      }
                      if($request->email)
                      {
                        $users =$users->where('users.email','like','%'.$request->email.'%');
                      }
                      if($request->full_name)
                      {
                        //$users =$users->where('users.full_name','like','%'.$request->full_name.'%');
                        $searchTerm = preg_replace('/\s+/', ' ', trim($request->full_name));
                        $users =$users->whereRaw('REPLACE(REPLACE(full_name, "  ", " "), "  ", " ") LIKE ?', ['%' . $searchTerm . '%']);
                      }
                      if($request->identification_number)
                      {
                        $users =$users->where('users.identification_number','like','%'.$request->identification_number.'%');
                      }
                      if($request->role)
                      {
                        $users =$users->where('r.id',$request->role);
                      } 
                      if($request->status!='')
                      {
                        $users =$users->where('users.status',$request->status);
                      }
                      if($request->verified!='')
                      {
                        $users =$users->where('users.verified',$request->verified);
                      }
        $users = $users->select('users.*')
                       ->selectRaw("GROUP_CONCAT(DISTINCT up.name SEPARATOR ',') as account_name")
                       ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                      // ->limit(10)                       
                       ->groupBy('users.id');
        
        if(permissionCheck(['student_update','All Permission'])) {
          $student_update = true;
        } else{
          $student_update = false;
        } 

        if(permissionCheck(['student_enroll','All Permission'])) {
          $student_enroll = true;
        } else{
          $student_enroll = false;
        }

        if(permissionCheck(['send_onboarding_mail','All Permission'])) {
          $send_onboarding_mail = true;
        } else{
          $send_onboarding_mail = false;
        }

        if(permissionCheck(['student_delete','All Permission'])) {
          $student_delete = true;
        } else{
          $student_delete = false;
        }



        return DataTables::of($users)
          ->addIndexColumn()
          ->addColumn('full_name', function($row){
            return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('student.course_details',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
                      </div>
                    </div>';
          })
          ->addColumn('email', function($row){
            return '<a href="'.route('student.profile',$row->id).'">'.$row->email.'</a>';
          })
          // ->addColumn('dob', function($row){
          //   return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
          // })
          ->addColumn('action', function($row) use($student_update, $send_onboarding_mail, $student_enroll, $student_delete){
            $btn = '';
            if($student_update || $send_onboarding_mail || $student_enroll || $student_delete) {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($student_update) {
                          $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='1' ? "0" : "1").'">'.($row->status=='1' ? "Inactivate" : "Activate").'</a>';
                        }
                        if($student_update) {
                          $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if($send_onboarding_mail) {
                          $btn.= '<form class="form-send-onboarding-mail" id="form_send_onboarding_mail_'.$row->id.'" data-title="'.$row->name.'" action="'.route("user.send_onboarding_mail").'" method="post">
                                '.csrf_field().'
                                <input type="hidden" name="email[]" value="'.$row->email.'"/>
                                <input type="hidden" name="user_type" value="student"/>
                                <input type="hidden" name="action" value="single"/>
                                <button type="submit" class="dropdown-item">Send Activation Email</button>
                              </form>
                              <div class="dropdown-divider"></div>';
                        }
                        if($student_enroll) {
                          $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['student',$row->id]).'" class="dropdown-item change-status">Auto Assign Learner to Course </a>';
                          $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if($student_delete) {
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("student.delete",$row->id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }
              $btn.=    '</div>
                      </div>';
              }
              if($student_update) {
                $btn.= '<a href="'.route('student.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              return $btn;
            })
              ->rawColumns(['full_name','email','action'])
              ->make(true);



      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {

      if(!permissionCheck(['student_list','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      
      $this->data['title'] = __('adminstaticword.Student') . ' Bulk Reset ' . __('adminstaticword.Password');
      $this->data['user_type'] = 'student';
      $this->data['route_list'] = route('user.bulk_reset_password_student');

      if(permissionCheck(['student_create','All Permission'])){
        $this->data['route_create'] = route('student.create');
      } else {
        $this->data['route_create'] = null;
      }

      if(permissionCheck(['student_delete','All Permission'])){
        $this->data['route_delete'] = route('user.delete_all');
      } else {
        $this->data['route_delete'] = null;
      }
      
      if(permissionCheck(['bulkimport','All Permission'])){
        $this->data['bulk_import'] = true;
      } else {
        $this->data['bulk_import'] = false;
      }

      if(permissionCheck(['student_export','All Permission'])){
      $this->data['route_export'] = route('student.export_criteria');
      } else{
        $this->data['route_export'] = null;
      }

      if(permissionCheck(['student_update','student_delete','send_onboarding_mail','All Permission'])){
        $this->data['action_column'] = true;
      } else{
        $this->data['action_column'] = false;
      }

      $this->data['route_change_status'] = route('student.change_status');      
      $this->data['is_student'] = true;
      $this->data['is_teacher'] = false;
      $this->data['is_staff'] = false;
      $this->data['required_role'] = false;

      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
      //$this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
      $this->data['terms'] = Terms::getClientTerms();
      $program_id = ProgramModel::getClientProgram();
      $this->data['program_id'] = $program_id;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);



      return view(theme_admin.'.user.bulk_reset_password_student',$this->data);
    }
  }

  public function bulk_reset_verification_student(Request $request)
  {
    if(!permissionCheck(['student_verify','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
      try
      {
        sleep(1);
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                     ->join('roles as r','r.id','mhr.role_id')
                     ->join('adm_tran_program_student as ps',function($join) {
                        $join->on('ps.user_id','users.id')
                             ->where('ps.is_active','y');
                      })
                      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
                      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','ps.academic_struct_id')
                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.is_deleted','n')
                      ->where('users.verified','n')
                      ->where('users.client_id',Auth::User()->client_id);
        $users = $users->select('users.*')
                       ->selectRaw("GROUP_CONCAT(DISTINCT up.name SEPARATOR ',') as account_name")
                       ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                      // ->limit(10)                       
                       ->groupBy('users.id');
       
        if(permissionCheck(['student_update','All Permission'])) {
          $student_update = true;
        } else{
          $student_update = false;
        } 

        if(permissionCheck(['student_enroll','All Permission'])) {
          $student_enroll = true;
        } else{
          $student_enroll = false;
        }

        if(permissionCheck(['send_onboarding_mail','All Permission'])) {
          $send_onboarding_mail = true;
        } else{
          $send_onboarding_mail = false;
        }

        if(permissionCheck(['student_delete','All Permission'])) {
          $student_delete = true;
        } else{
          $student_delete = false;
        }

        return DataTables::of($users)
          ->addIndexColumn()
          ->addColumn('full_name', function($row) {
            return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('student.course_details',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->identification_number) ? $row->identification_number : 'N/A').'</small>
                      </div>
                    </div>';
          })
          ->addColumn('email', function($row){
            return '<a href="'.route('student.profile',$row->id).'">'.$row->email.'</a>';
          })
          // ->addColumn('dob', function($row){
          //   return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
          // })
          ->addColumn('action', function($row) use($student_update, $send_onboarding_mail, $student_enroll, $student_delete){
            $btn = '';
            if($student_update || $send_onboarding_mail || $student_enroll || $student_delete) {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($student_update) {
                          $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='1' ? "0" : "1").'">'.($row->status=='1' ? "Inactivate" : "Activate").'</a>';
                        }
                        if($student_update) {
                          $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if($send_onboarding_mail) {
                          $btn.= '<form class="form-send-onboarding-mail" id="form_send_onboarding_mail_'.$row->id.'" data-title="'.$row->name.'" action="'.route("user.send_onboarding_mail").'" method="post">
                                '.csrf_field().'
                                <input type="hidden" name="email[]" value="'.$row->email.'"/>
                                <input type="hidden" name="user_type" value="student"/>
                                <input type="hidden" name="action" value="single"/>
                                <button type="submit" class="dropdown-item">Send Activation Email</button>
                              </form>
                              <div class="dropdown-divider"></div>';
                        }
                        if($student_enroll) {
                          $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['student',$row->id]).'" class="dropdown-item change-status">Auto Assign Learner to Course </a>';
                          $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if($student_delete) {
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("student.delete",$row->id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }
              $btn.=    '</div>
                      </div>';
              }
              if($student_update) {
                $btn.= '<a href="'.route('student.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
              }
              return $btn;
            })
              ->rawColumns(['full_name','email','action'])
              ->make(true);



      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {

      if(!permissionCheck(['student_list','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      
      $this->data['title'] = __('adminstaticword.Student') . ' ' . __('adminstaticword.verify');
      $this->data['user_type'] = 'student';
      $this->data['route_list'] = route('user.bulk_reset_verification_student');

      if(permissionCheck(['student_create','All Permission'])){
        $this->data['route_create'] = route('student.create');
      } else {
        $this->data['route_create'] = null;
      }

      if(permissionCheck(['student_delete','All Permission'])){
        $this->data['route_delete'] = route('user.delete_all');
      } else {
        $this->data['route_delete'] = null;
      }
      
      if(permissionCheck(['bulkimport','All Permission'])){
        $this->data['bulk_import'] = true;
      } else {
        $this->data['bulk_import'] = false;
      }

      if(permissionCheck(['student_export','All Permission'])){
      $this->data['route_export'] = route('student.export_criteria');
      } else{
        $this->data['route_export'] = null;
      }

      if(permissionCheck(['student_update','student_delete','send_onboarding_mail','All Permission'])){
        $this->data['action_column'] = true;
      } else{
        $this->data['action_column'] = false;
      }

      $this->data['route_change_status'] = route('student.change_status');      
      $this->data['is_student'] = true;
      $this->data['is_teacher'] = false;
      $this->data['is_staff'] = false;
      $this->data['required_role'] = false;

      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
      //$this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);
      $this->data['terms'] = Terms::getClientTerms();
      $program_id = ProgramModel::getClientProgram();
      $this->data['program_id'] = $program_id;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);



      return view(theme_admin.'.user.bulk_reset_verification_student',$this->data);
    }
  }

  public function submit_bulk_reset_verification_student(Request $request)
  {
      if($request->isMethod('post')) {
      $rule  =  array(
        'user_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $term_id = 1;
          foreach($request->user_id as $user_id)
          {
            User::where('id',$user_id)->update(['verified' => 1,'email_verified_at'=> \Carbon\Carbon::now()->toDateTimeString()]);
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Student')]), 'success_details'=> 'Learner verified successfully.']);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
  }

  public function my_teacher_profile(Request $request)
  {
    $id = Auth::user()->id;
    $this->data['user_type'] = Auth::User()->user_type;
    $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
                ->leftJoin('allstates as state','state.id','users.state_id')
                ->leftJoin('allcities as city','city.id','users.city_id')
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
    $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name','state.name as state_name','city.name as city_name')
                  ->first();

    $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id')
                                                ->leftJoin('adm_trn_client_role as cr', 'cr.client_role_id', '=', 'roles.client_role_id')
                                                ->where('adm_trn_academic_structure_user_role.user_id', $id)
                                                ->pluck('cr.role_name');
    $this->data['roles'] = 'N/A';
    if($account_role) {
      $this->data['roles'] = implode(', ', $account_role->toArray());
    }
    
    $this->data['row'] = $user;
    $this->data['title'] = $user->full_name;
    $this->data['is_student'] = ($this->data['row']->user_type == 's') ? true : false;
    $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
    if($this->data['row']->user_type=='s') {
      $this->data['route_list'] = route('user.my_profile');
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['profile_leftbar'] = view(view_student.'.user.profile_leftbar', $this->data)->render();
      return view(view_student.'.user.my_profile',$this->data);
    } else if($this->data['row']->user_type=='t') {
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('user.my_profile');
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['ajaxUrlAccountRole'] = "";


      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      if(!empty($syncProfileData->employer_name) || !empty($syncProfileData->designation) || !empty($syncProfileData->professional_experience_from) || !empty($syncProfileData->professional_experience_to) || !empty($syncProfileData->location) || !empty($syncProfileData->professional_experience_type))
      {
        $this->data['professional_experience_data_exist'] = 'y';
      }
      else
      {
        $this->data['professional_experience_data_exist'] = 'n';
      }


      if(!empty($syncProfileData->university_name) || !empty($syncProfileData->degree) || !empty($syncProfileData->specialisation) || !empty($syncProfileData->academic_qualification_year) || !empty($syncProfileData->class) || !empty($syncProfileData->academic_qualification_location))
      {
        $this->data['academic_qualifications_data_exist'] = 'y';
      }
      else
      {
        $this->data['academic_qualifications_data_exist'] = 'n';
      }


      if(!empty($syncProfileData->php_details_university_name) || !empty($syncProfileData->php_details_specialisation) || !empty($syncProfileData->title_of_thesis) || !empty($syncProfileData->php_details_duration))
      {
        $this->data['phd_detials_data_exist'] = 'y';
      }
      else
      {
        $this->data['phd_detials_data_exist'] = 'n';
      }



      if(!empty($syncProfileData->postdoc_university_name) || !empty($syncProfileData->postdoc_position) || !empty($syncProfileData->postdoc_research_focus_advisor) || !empty($syncProfileData->postdoc_duration))
      {
        $this->data['postdoc_detials_data_exist'] = 'y';
      }
      else
      {
        $this->data['postdoc_detials_data_exist'] = 'n';
      }


      if(!empty($syncProfileData->publications_type) || !empty($syncProfileData->publications_title) || !empty($syncProfileData->publications_author) || !empty($syncProfileData->publications_name) || !empty($syncProfileData->publications_from) || !empty($syncProfileData->publications_to))
      {
        $this->data['publications_detials_data_exist'] = 'y';
      }
      else
      {
        $this->data['publications_detials_data_exist'] = 'n';
      }


      if(!empty($syncProfileData->awards_and_recognitions_award_type) || !empty($syncProfileData->awards_and_recognitions_year) || !empty($syncProfileData->awards_and_recognitions_award_name))
      {
        $this->data['awards_and_recognitions_data_exist'] = 'y';
      }
      else
      {
        $this->data['awards_and_recognitions_data_exist'] = 'n';
      }


      if(!empty($syncProfileData->administrative_responsibility_designation) 
        || !empty($syncProfileData->administrative_responsibility_department) 
        || !empty($syncProfileData->administrative_responsibility_from) 
        || !empty($syncProfileData->administrative_responsibility_to) 
        || !empty($syncProfileData->administrative_responsibility_postion)
      )
      {
        $this->data['administrative_responsibility_data_exist'] = 'y';
      }
      else
      {
        $this->data['administrative_responsibility_data_exist'] = 'n';
      }

      if(!empty($syncProfileData->skills_and_certification_name) 
        || !empty($syncProfileData->skills_and_certification_from) 
        || !empty($syncProfileData->skills_and_certification_to) 
        || !empty($syncProfileData->skills_and_certification_platform) 
        || !empty($syncProfileData->skills_and_certification_sponsored_by)
      )
      {
        $this->data['skills_and_certification_data_exist'] = 'y';
      }
      else
      {
        $this->data['skills_and_certification_data_exist'] = 'n';
      }

      $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                    ->join('users as u','cu.user_id','u.id')

                    ->join('adm_mst_program as p','p.program_id','courses.program_id')
                    ->join('adm_mst_section as se','se.section_id','cu.section_id')


                    ->where('cu.user_id',Auth::User()->id);
                    if($request->is_elective_course)
                    {
                      $courses =$courses->where('courses.is_elective_course',$request->is_elective_course);
                    }

                    if(!empty($parentChildAccount))
                    {
                      $courses = $courses->whereIn('courses.academic_struct_id',$parentChildAccount);
                    }
                    
                    
        $courses =  $courses->select(['courses.id', 'course_code', 'title', 'courses.is_active', 'p.name as program','se.name as section'])
                    ->selectRaw("'' as instructors")
                    ->groupBy('courses.id');

                    //if($request->input('search.value')){
                      $courses = $courses->get();
                   // }
                      // echo "<pre>";
                      // print_r($courses);
                      // echo "</pre>";dd();
        //dd($courses);

        $this->data['course_handeling'] = $courses;

      // if($syncProfileData==null) {
      //   return redirect(Route('admin.index'))->withErrors('Profile data not found.');
      // }
      $this->data['profile_leftbar'] = view(view_teacher.'.user.teacher_profile_information_leftbar', $this->data)->render();



      return view(view_teacher.'.user.teacher_profile_information',$this->data);
    } else {


      /////////////////////////////// Start Code for SWITCH ROLE ACCOUNT ///////////////////////////
          $id = Auth::user()->id;
          $user_type = Auth::user()->user_type;

          $suppot_user_type = Auth::user()->suppot_user_type;

          $client_id = Auth::user()->client_id;

          if($user_type == "c" || $suppot_user_type == "c"){
                 $sql = 'SELECT
                      t1.*,
                      `cr`.`role_name`,
                      roles.id as role_id,
                      `roles`.`name` AS `unique_role_name`
                  FROM
                      `roles`
                  JOIN `adm_trn_client_role` AS `cr`
                  ON
                      `cr`.`client_role_id` = `roles`.`client_role_id`
                      and cr.client_id = '.$client_id.'
                  JOIN
                  (
                  SELECT
                      as.academic_struct_id,
                      `as`.`name` AS `account_name`,
                      `at`.`type_name`,
                      as.academic_group_id
                      FROM
                  `adm_tran_academic_struct` AS `as`
                  
                  JOIN `adm_mst_academic_type` AS `at`
                  ON
                      `at`.`academic_type_id` = `as`.`academic_type_id` and as.client_id = '.$client_id.' ) as t1 on 1=1
                      ORDER BY `t1`.`type_name`';
              } else {
                $sql = 'SELECT
                `asur`.`academic_struct_id`,
                `asur`.`academic_group_id`,
                `asur`.`role_id`,
                `asur`.`user_id`,
                `cr`.`role_name`,
                `as`.`name` AS `account_name`,
                `at`.`type_name`,
                `roles`.`name` AS `unique_role_name`
                FROM
                    `adm_trn_academic_structure_user_role` AS `asur`
                JOIN `roles` ON `roles`.`id` = `asur`.`role_id`
                JOIN `adm_trn_client_role` AS `cr`
                ON
                    `cr`.`client_role_id` = `roles`.`client_role_id`
                JOIN `adm_tran_academic_struct` AS `as`
                ON
                    `asur`.`academic_struct_id` = `as`.`academic_struct_id`
                JOIN `adm_mst_academic_type` AS `at` ON `at`.`academic_type_id` = `as`.`academic_type_id`
                where `asur`.`user_id` = '.$id;
              }
              

          $result = DB::select($sql);
          
          $nestedArray = [];

          foreach ($result as $item) {
              $nestedArray[$item->academic_struct_id][] = [
                  'academic_group_id' => $item->academic_group_id,
                  'academic_struct_id' => $item->academic_struct_id,
                  'role_id' => $item->role_id,
                  'role_name' => $item->role_name,
                  'account_name' => $item->account_name,
                  'type_name' => $item->type_name,
                  'unique_role_name' => $item->unique_role_name
              ];
          }

          $this->data['account_role'] = $nestedArray;
          //dd($this->data['account_role']);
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
          // if($account_role) {
          //   $this->data['roles'] = implode(', ', $account_role->toArray());
          // }

          if($account_role) {
            $this->data['roles'] = implode(', ', array_unique($account_role->toArray()));
          }

          //$this->data['row'] = User::findorfail($id);
          $this->data['title'] = $this->data['row']->full_name;
          
          
          $this->data['is_student'] = false;
          $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;

          $this->data['switch_account_url'] = route('user.switchRoleAccount');
          $this->data['route_list'] = route('user.switchRoleAccount');
          $this->data['parent_title'] = __('adminstaticword.Admin');
          $this->data['ajaxUrlAccountRole'] = "";
          $this->data['account_change_url'] = route('user.switchRoleAccount');

      /////////////////////////////// End Code for SWITCH ROLE ACCOUNT ///////////////////////////


      $this->data['parent_title'] = __('adminstaticword.Admin');
      $this->data['route_list'] = route('user.my_profile');
      $this->data['ajaxUrlAccountRole'] = "";
      $this->data['profile_leftbar'] = view(theme_admin.'.user.profile_leftbar', $this->data)->render();
      return view(theme_admin.'.user.my_profile',$this->data);
    }
  }

  public function edit_teacher_profile(Request $request)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'term_name' => 'required',
        //'academic_group_id' => 'required',
        'academic_struct_id' => 'required',
        'start_date' => 'required',
        'end_date' => 'required',
        'semester_type_id'=>'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          // $data = Terms::findOrFail($id);
          // $input = array(
          //   'term_name'           => $request->term_name,
          //   'academic_group_id'   => AcademicStructModel::where('academic_struct_id',$request->academic_struct_id)->first()->academic_group_id,
          //   'academic_struct_id'  => $request->academic_struct_id,
          //   'semester_type_id'=>$request->semester_type_id,
          //   'start_date'          => date('Y-m-d',strtotime($request->start_date)),
          //   'end_date'            => date('Y-m-d',strtotime($request->end_date)),
          //   'is_department_specific' => $request->has('is_department_specific') ? 'y' : 'n',
          //   'updated_by'          => Auth::User()->id 
          // );
          //$data->update($input);
          //ActivityLog::create_activity_log('update', 'Terms', $id);
          DB::commit();


          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Term')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->term_name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
        $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $formHtml = view(view_teacher.'.teacher_profile.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.edit_teacher_profile')]);
    }
  }

  public function edit_teacher_professional_experience(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      $formHtml = view(view_teacher.'.teacher_profile.teacher_professional_experience', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_professional_experience')]);
    
  }
  public function update_teacher_professional_experience(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'employer_name' => 'required',
        //'academic_group_id' => 'required',
        'designation' => 'required',
        'professional_experience_from' => 'required',
        'professional_experience_to' => 'required',
        'location'=>'required',
        'professional_experience_type'=>'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();


            if(!$data)
            {
              $data = TeacherProfileData::create([
                'user_id' => $id,
                'client_id' => Auth::user()->client_id,
                'employer_name'           => $request->employer_name,
                'designation'           => $request->designation,
                'professional_experience_from'          => date('Y-m-d',strtotime($request->professional_experience_from)),
                'professional_experience_to'            => date('Y-m-d',strtotime($request->professional_experience_to)),
                'location'           => $request->location,
                'professional_experience_type'           => $request->professional_experience_type                 
              ]);
            }
            else
            {
              $input = array(
              'employer_name'           => $request->employer_name,
              'designation'           => $request->designation,
              'professional_experience_from'          => date('Y-m-d',strtotime($request->professional_experience_from)),
              'professional_experience_to'            => date('Y-m-d',strtotime($request->professional_experience_to)),
              'location'           => $request->location,
              'professional_experience_type'           => $request->professional_experience_type
              );
              $data->update($input);
            }

            
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }


          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Professional Experience']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Professional Experience'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }



  public function edit_teacher_academic_qualifications(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_academic_qualifications', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_academic_qualifications')]);
    
  }
  public function update_teacher_academic_qualifications(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'university_name' => 'required',
        'degree' => 'required',
        'specialisation' => 'required',
        'academic_qualification_year' => 'required',
        'class'=>'required',
        'academic_qualification_location'=>'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();


            if(!$data)
            {
              $data = TeacherProfileData::create([
                'user_id' => $id,
                'client_id' => Auth::user()->client_id,
                'university_name' => $request->university_name,
                'degree' => $request->degree,
                'specialisation' => $request->specialisation,
                'academic_qualification_year' => $request->academic_qualification_year,
                'class' => $request->class,
                'academic_qualification_location' => $request->academic_qualification_location                 
              ]);
            }
            else
            {
               $input = array(
                'university_name' => $request->university_name,
                'degree' => $request->degree,
                'specialisation' => $request->specialisation,
                'academic_qualification_year' => $request->academic_qualification_year,
                'class' => $request->class,
                'academic_qualification_location' => $request->academic_qualification_location
                );
                $data->update($input);
            }

           
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }


          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Academic Qualifications']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Academic Qualifications'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }

  public function edit_teacher_course_handeling(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_course_handeling', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_course_handeling')]);
    
  }
  public function update_teacher_course_handeling(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'course' => 'required',
        'course_code' => 'required',
        'programs' => 'required',
        'semester' => 'required',
        'session'=>'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {


          //dd($id);

            $data = TeacherProfileData::where('user_id',$id)->first();


            if(!$data)
            {
                $data1 = TeacherProfileData::create([
                  'user_id' => $id,
                  'client_id' => Auth::user()->client_id,
                  'course' => $request->course,
                  'course_code' => $request->course_code,
                  'programs' => $request->programs,
                  'semester' => $request->semester,
                  'session' => $request->session
                ]);
            }
            else
            {

              $input = array(
                'course' => $request->course,
                'course_code' => $request->course_code,
                'programs' => $request->programs,
                'semester' => $request->semester,
                'session' => $request->session
              );
              $data->update($input);

            }


            
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }


          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Course Handling']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Course Handling'])]);
        }
        catch(Exception $e) {dd($e);
          DB::rollback(); 
          return back();
        }
      }
   
  }


  public function edit_teacher_phd_detials(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_phd_detials', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_phd_detials')]);
    
  }
  public function update_teacher_phd_detials(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'php_details_university_name' => 'required',
        'php_details_specialisation' => 'required',
        'title_of_thesis' => 'required',
        'php_details_duration' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();


            if(!$data)
            {
              $data = TeacherProfileData::create([
                  'user_id' => $id,
                  'client_id' => Auth::user()->client_id,
                  'php_details_university_name' => $request->php_details_university_name,
                  'php_details_specialisation' => $request->php_details_specialisation,
                  'title_of_thesis' => $request->title_of_thesis,
                  'php_details_duration' => $request->php_details_duration
                ]);
            }
            else
            {
              $input = array(
              'php_details_university_name' => $request->php_details_university_name,
              'php_details_specialisation' => $request->php_details_specialisation,
              'title_of_thesis' => $request->title_of_thesis,
              'php_details_duration' => $request->php_details_duration
              );
              $data->update($input);
            }

            
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }


          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'PHD Detials']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'PHD Detials'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }


  public function edit_teacher_postdoc_detials(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_postdoc_detials', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_postdoc_detials')]);
    
  }
  public function update_teacher_postdoc_detials(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'postdoc_university_name' => 'required',
        'postdoc_position' => 'required',
        'postdoc_research_focus_advisor' => 'required',
        'postdoc_duration' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();

            if(!$data)
            {
              $data = TeacherProfileData::create([
                'user_id' => $id,
                'client_id' => Auth::user()->client_id,
                'postdoc_university_name' => $request->postdoc_university_name,
                'postdoc_position' => $request->postdoc_position,
                'postdoc_research_focus_advisor' => $request->postdoc_research_focus_advisor,
                'postdoc_duration' => $request->postdoc_duration
              ]);
            }
            else
            {
              $input = array(
                'postdoc_university_name' => $request->postdoc_university_name,
                'postdoc_position' => $request->postdoc_position,
                'postdoc_research_focus_advisor' => $request->postdoc_research_focus_advisor,
                'postdoc_duration' => $request->postdoc_duration
              );
              $data->update($input);
            }


            
          DB::commit();


          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }

          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Post doc']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Post doc'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }



  public function edit_teacher_publications_detials(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_publications_detials', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_publications_detials')]);
    
  }
  public function update_teacher_publications_detials(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'publications_type' => 'required',
        'publications_title' => 'required',
        'publications_author' => 'required',
        'publications_name' => 'required',
        'publications_from' => 'required',
        'publications_to' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();

            if(!$data)
            {
              $data = TeacherProfileData::create([
                      'user_id' => $id,
                      'client_id' => Auth::user()->client_id,
                      'publications_type' => $request->publications_type,
                      'publications_title' => $request->publications_title,
                      'publications_author' => $request->publications_author,
                      'publications_name' => $request->publications_name,
                      'publications_from' => $request->publications_from,
                      'publications_to' => $request->publications_to                
                      ]);
            }
            else
            {
              $input = array(
              'publications_type' => $request->publications_type,
              'publications_title' => $request->publications_title,
              'publications_author' => $request->publications_author,
              'publications_name' => $request->publications_name,
              'publications_from' => $request->publications_from,
              'publications_to' => $request->publications_to
              );
              $data->update($input);
            }


            
          DB::commit();


          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }

          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Publications']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Publications'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }


  public function edit_teacher_awards_and_recognitions_detials(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_awards_and_recognitions_detials', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_awards_and_recognitions_detials')]);
    
  }
  public function update_teacher_awards_and_recognitions_detials(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'awards_and_recognitions_award_type' => 'required',
        'awards_and_recognitions_year' => 'required',
        'awards_and_recognitions_award_name' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();

            if(!$data)
            {

              $data = TeacherProfileData::create([
              'user_id' => $id,
              'client_id' => Auth::user()->client_id,
              'awards_and_recognitions_award_type' => $request->awards_and_recognitions_award_type,
              'awards_and_recognitions_year' => $request->awards_and_recognitions_year,
              'awards_and_recognitions_award_name' => $request->awards_and_recognitions_award_name               
              ]);

            }
            else
            {
              $input = array(
              'awards_and_recognitions_award_type' => $request->awards_and_recognitions_award_type,
              'awards_and_recognitions_year' => $request->awards_and_recognitions_year,
              'awards_and_recognitions_award_name' => $request->awards_and_recognitions_award_name
              );
              $data->update($input);
            }


            
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }

          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Publications']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Publications'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }



  public function edit_teacher_administrative_responsibility_detials(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_administrative_responsibility_detials', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_administrative_responsibility_detials')]);
    
  }
  public function update_teacher_administrative_responsibility_detials(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'administrative_responsibility_designation' => 'required',
        'administrative_responsibility_department' => 'required',
        'administrative_responsibility_from' => 'required',
        'administrative_responsibility_to' => 'required',
        'administrative_responsibility_postion' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();

            if(!$data)
            {

              $data = TeacherProfileData::create([
              'user_id' => $id,
              'client_id' => Auth::user()->client_id,
              'administrative_responsibility_designation' => $request->administrative_responsibility_designation,
              'administrative_responsibility_department' => $request->administrative_responsibility_department,
              'administrative_responsibility_from' => $request->administrative_responsibility_from,
              'administrative_responsibility_to' => $request->administrative_responsibility_to,
              'administrative_responsibility_postion' => $request->administrative_responsibility_postion
              ]);

            }
            else
            {
              $input = array(
              'administrative_responsibility_designation' => $request->administrative_responsibility_designation,
              'administrative_responsibility_department' => $request->administrative_responsibility_department,
              'administrative_responsibility_from' => $request->administrative_responsibility_from,
              'administrative_responsibility_to' => $request->administrative_responsibility_to,
              'administrative_responsibility_postion' => $request->administrative_responsibility_postion
              );
              $data->update($input);
            }            
            
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }
          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Administrative Responsibility']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Administrative Responsibility'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }


  public function edit_teacher_skills_and_certification_detials(Request $request)
  {
    $id = Auth::user()->id;

      $syncProfileData = SyncTeacherProfileData::where('client_id', Auth::user()->client_id)
      ->where('user_id', $id)
      ->first();
      $this->data['profile_data'] = $syncProfileData;

      $this->data['reason'] = $request->reason;

      $formHtml = view(view_teacher.'.teacher_profile.teacher_skills_and_certification_detials', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('user.update_teacher_skills_and_certification_detials')]);
    
  }
  public function update_teacher_skills_and_certification_detials(Request $request)
  {
    $id = Auth::user()->id;
      $rule  =  array(
        'skills_and_certification_name' => 'required',
        'skills_and_certification_from' => 'required',
        'skills_and_certification_to' => 'required',
        'skills_and_certification_platform' => 'required',
        'skills_and_certification_sponsored_by' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
            $data = TeacherProfileData::where('user_id',$id)->first();

            if(!$data)
            {
              $data = TeacherProfileData::create([
              'user_id' => $id,
              'client_id' => Auth::user()->client_id,
              'skills_and_certification_name' => $request->skills_and_certification_name,
              'skills_and_certification_from' => $request->skills_and_certification_from,
              'skills_and_certification_to' => $request->skills_and_certification_to,
              'skills_and_certification_platform' => $request->skills_and_certification_platform,
              'skills_and_certification_sponsored_by' => $request->skills_and_certification_sponsored_by
              ]);
            }
            else
            {
              $input = array(
              'skills_and_certification_name' => $request->skills_and_certification_name,
              'skills_and_certification_from' => $request->skills_and_certification_from,
              'skills_and_certification_to' => $request->skills_and_certification_to,
              'skills_and_certification_platform' => $request->skills_and_certification_platform,
              'skills_and_certification_sponsored_by' => $request->skills_and_certification_sponsored_by
              );
              $data->update($input);
            }


            
          DB::commit();

          if($request->reason == 'add')
          {
            $flash_success_mesage = 'flash.Added';
            $flash_success_details_mesage = 'flash.AddedSuccessfully';
          }
          else
          {
            $flash_success_mesage = 'flash.Updated';
            $flash_success_details_mesage = 'flash.UpdatedSuccessfully';
          }
          return \Response::json(['status' => 'true', 'success'=> trans($flash_success_mesage,['module'=>'Skills & Certification']), 'redirect_url'=>route('user.my_teacher_profile') ,'success_details'=> trans($flash_success_details_mesage,['title'=>'Skills & Certification'])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
   
  }

  public function showimportdata(Request $request,$slug,$id)
  {
    if($request->ajax()) 
    { 
      try 
      {
        $rs = BulkImportDetailsModel::from('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          }) 
          ->leftjoin("adm_trn_bulk_import_validation as biv",'biv.fieldvalidation_id','=','t3.fieldvalidation_id')
          ->leftjoin("adm_mst_bulk_import_validation_rule as bivr",'bivr.rule_id','=','biv.rule_id')
          ->select('t1.bulk_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.bulk_import_details_id) as cntstatus"),'t1.c5','t1.c6','t2.module_name as slug','t1.c1',DB::raw("GROUP_CONCAT(bivr.err_msg, ' | ',biv.field_name) AS rule_name"))       
          ->where('t2.module_name',$slug)
          ->where('t1.bulk_import_header_id',$id)
          ->where('t1.is_active','y')
          ->groupBy('t1.bulk_import_details_id')
          ->get();

          return DataTables::of($rs)
            ->addColumn('errors', function($row){
            if($row->cntstatus < 1)
            {
              return '<span class="badge bg-success rounded-pill badge-notifications" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
            else
            {
              $field_name = $this->BulkImportConfigurationArray($row->slug);
              $error = '<ul class="bulk-errors-show">';
              if(isset($row->rule_name))
              {
                $rule = explode(',',$row->rule_name);
                $total_count = count($rule);
                $selected_field = null;
                foreach($rule as $key => $val)
                {
                  $key ++;
                  $new_val = explode('|',$val);
                  if(isset($field_name[trim($new_val[1])]))
                  {
                    $error .=  '<li>'. $key . ') ' . ucfirst(strtolower($field_name[trim($new_val[1])])) . ' ' . $new_val[0] .'.</li>';
                  }
                }
              }
              $error .= '</ul>';
              return '<span class="badge bg-danger rounded-pill badge-notifications"  style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;" id="dropdownLabelOne'.$row->bulk_import_details_id.'"
                                data-bs-toggle="dropdown"
                                aria-haspopup="true"
                                aria-expanded="false" title="Click on the button">'.$row->cntstatus.'</span>
                                <div  style="z-index: 10000;" class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownLabelOne'.$row->bulk_import_details_id.'">'.$error.'
                                </div>';
            }
         
          })
          ->addColumn('action', function($row){
            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    </div>';  
            $btn.= '<a href="'.route('user.bulkimport.bulkedit_staff', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    {
      $this->data['title'] = ucfirst($slug);
      $this->data['page'] = 'user';
      $this->data['route_list'] = route('user.bulkimport.showimportdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      $this->data['bulk_import_header_id'] = $id;
      return view(theme_admin.'.bulk_import.showuploadedData',$this->data);
    }
  }

  public function bulkEdit_staff(Request $request ,$id )
  {
    if($request->isMethod('post')) {
      //dd($request->all());
      $user = BulkImportDetailsModel::where('bulk_import_details_id', $id)->first();
      DB::beginTransaction();
      try {
        $input = $request->all();
        $insertData['c1'] = $request->c1;
        $insertData['c2'] = $request->c2;
        $insertData['c3'] = $request->c3;
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d');
        $insertData['c8'] = $request->c8;
        $insertData['c9'] = $request->c9;
        $insertData['c10'] = $request->c10;
        $insertData['c11'] = $request->c11;
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);
        $header_details = BulkImportDetailsModel::join('adm_tran_bulk_import_header','adm_tran_bulk_import_header.bulk_import_header_id','adm_tran_bulk_import_details.bulk_import_header_id')->where('bulk_import_details_id',$id)->first();
        $slug = $header_details->module_name;
        $bulk_import_header_id = $header_details->bulk_import_header_id;
        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          return redirect()->route('user.bulkimport.showimportdata', ['staff', $user->bulk_import_header_id]);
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
    } 
    else 
    {
      
      /*$this->data['cities'] = City::all();
      $this->data['states'] = State::all();
      $this->data['countries'] = Country::all(); */
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);

      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
      // dd($this->data['employeeDetails']);

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
      ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('user.bulkimport.showimportdata', ['type' => 'staff', 'id' => $this->data['row']->bulk_import_header_id]);        $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;

      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      return view(theme_admin.'.bulk_import.form_staff',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }



}
