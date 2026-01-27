<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
use App\AvailabilityModel;
use App\AcademicGroupModel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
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
use App\AcademicStructureUserRoleModel;
use App\AcademicStructModel;
use App\GenderModel;
use App\Terms;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\Models\Api\AiAttendanceModel;
use App\Models\BulkImportHeader;
use App\BulkImportDetailsModel;
use Carbon\Carbon;
use DataTables;
use App\CommonModel;
use App\ClientSettingsValueModel;
use App\Models\ActivityLog;

use App\Helpers\ImageHelper;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TeacherReportExport;
use GuzzleHttp;
use Laravel\Passport\Client;

class AdminTeacherController extends Controller
{
  public function __construct()
  {
    return $this->middleware('auth');
  }
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request)
  {
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    if ($request->ajax()) {

      try
      {
        sleep(1);


      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);  

      $users =  User::join('model_has_roles as mhr','mhr.model_id','users.id')
                    ->join('roles as r',function($join){
                    $join->on('r.id','mhr.role_id')
                    ->where('is_teacher_spacific','y');
                    })
                    ->join('adm_trn_academic_structure_user_role as asur',function($join){
                    $join->on('asur.user_id','users.id')
                    ->on('r.id','asur.role_id')

                    ->where('asur.status','y');
                    })
                    ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                    // ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','users.academic_struct_id')
                    ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','asur.academic_struct_id')
                    ->where('users.client_id',Auth::User()->client_id)
                    ->where('users.is_deleted','n');
                    // ->orderBy('users.id', 'desc');
                    if(!empty($parentChildAccount))
                    { 
                      $users = $users->whereIn('asur.academic_struct_id',$parentChildAccount);
                    } 
                    if($request->account)
                    {
                      $users = $users->where('asur.academic_struct_id',$request->account);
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
                    if ($request->has('order')) {
                        $orderColumn = $request->order[0]['column'];
                        $orderDir = $request->order[0]['dir'];
                        
                        // Define column mapping for sorting
                        $columns = [
                            0 => 'users.id',
                            1 => 'users.full_name',
                            2 => 'role_name',
                            3 => 'account_name', 
                            4 => 'users.email',
                            5 => 'users.dob',
                            6 => 'users.mobile',
                            7 => 'users.verified',
                            8 => 'users.status'
                        ];
                        
                        if (isset($columns[$orderColumn])) {
                            $columnName = $columns[$orderColumn];
                            
                            // Special handling for full_name column
                            if ($columnName == 'users.full_name') {
                                $users = $users->orderBy('users.full_name', $orderDir);
                            } else {
                                $users = $users->orderBy($columnName, $orderDir);
                            }
                        }
                    } else {
                        // Default sorting if no order specified
                        $users = $users->orderBy('users.id', 'desc');
                    }   
                    $users = $users->select('users.*')
                    //->selectRaw("r.name as role_name")
                    ->groupBy('users.id')
                    ->selectRaw("ast.name as account_name")
                    ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name");
                    //->get();


      if(permissionCheck(['teacher_update','All Permission'])) {
        $teacher_update = true;
      } else{
        $teacher_update = false;
      }

      if(permissionCheck(['teacher_delete','All Permission'])) {
        $teacher_delete = true;
      } else{
        $teacher_delete = false;
      }

      if(permissionCheck(['send_onboarding_mail','All Permission'])) {
        $send_onboarding_mail = true;
      } else{
        $send_onboarding_mail = false;
      }

      return DataTables::of($users)
              ->addIndexColumn()
              ->addColumn('full_name', function($row){
                return '<div class="d-flex justify-content-start align-items-center user-name">
                      <div class="d-flex flex-column">
                        <a href="'.route('adminteacher.profile',$row->id).'"><span class="emp_name text-truncate">'.$row->full_name.'</span></a>
                        <small class="emp_post text-truncate text-muted">ID: '.(($row->employee_id) ? $row->employee_id : 'N/A').'</small>
                      </div>
                    </div>';
              })
              ->addColumn('email', function($row){
                return '<a href="'.route('adminteacher.profile',$row->id).'">'.$row->email.'</a>';
              })

              ->addColumn('dob', function($row){

                return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
              
              })

              ->addColumn('action', function($row) use($teacher_update, $teacher_delete, $send_onboarding_mail){
                $btn = '';
                if ($teacher_update || $teacher_delete || $send_onboarding_mail) {
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                            if($teacher_update) {
                              $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='1' ? "0" : "1").'">'.($row->status=='1' ? "Inactivate" : "Activate").'</a>';
                            }
                            if($teacher_update) {
                              $btn.= '<div class="dropdown-divider"></div>';
                            }
                            if($send_onboarding_mail) {
                            $btn.= '<form class="form-send-onboarding-mail" id="form_send_onboarding_mail_'.$row->id.'" data-title="'.$row->name.'" action="'.route("user.send_onboarding_mail").'" method="post">
                              '.csrf_field().'
                              <input type="hidden" name="email[]" value="'.$row->email.'"/>
                              <input type="hidden" name="user_type" value="teacher"/>
                              <input type="hidden" name="action" value="single"/>
                              <button type="submit" class="dropdown-item">Send Activation Email</button>
                            </form>
                            <div class="dropdown-divider"></div>';
                            }
                            if($teacher_delete) {
                            $btn.= '<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("adminteacher.delete",$row->id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                            }
                  $btn.=    '</div>
                          </div>';
                  }
                  if($teacher_update) {
                    $btn.= '<a href="'.route('adminteacher.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
      if(!permissionCheck(['teacher_list','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
  
      $this->data['title'] = __('adminstaticword.Teacher');
      $this->data['user_type'] = 'teacher';
      $this->data['route_group'] = 'adminteacher';
      $this->data['route_list'] = route('adminteacher.index');

      if(permissionCheck(['teacher_create','All Permission'])){
        $this->data['route_create'] = route('adminteacher.create');
      } else {
        $this->data['route_create'] = null;
      }

      if(permissionCheck(['teacher_delete','All Permission'])){
        $this->data['route_delete'] = route('user.delete_all');
      } else {
        $this->data['route_delete'] = null;
      }
      
      if(permissionCheck(['bulkimport','All Permission'])){
        $this->data['bulk_import'] = true;
      } else {
        $this->data['bulk_import'] = false;
      }

      if(permissionCheck(['teacher_export','All Permission'])){
      $this->data['route_export'] = route('adminteacher.export_criteria');
      } else {
        $this->data['route_export'] = null;
      }

      if(permissionCheck(['teacher_update','teacher_delete','send_onboarding_mail','All Permission'])){
        $this->data['action_column'] = true;
      } else{
        $this->data['action_column'] = false;
      }

      $this->data['route_change_status'] = route('adminteacher.change_status');
      $this->data['is_student'] = false;
      $this->data['is_teacher'] = true;
      $this->data['is_staff'] = false;
      $this->data['required_role'] = false;
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $user_id=null,$student_spacific=null,$teacher_spacific='y', $teacher_and_staff_spe = null);
      $this->data['terms'] = Terms::getClientTerms();
      $program_id = ProgramModel::getClientProgram();
      $this->data['program_id'] = $program_id;
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['accounts'] = AcademicStructModel::get_structures(Auth::user()->client_id);


      return view(theme_admin.'.user.index',$this->data);
    }
  }

  /**
   * Show the form for creating a new resource.
   *
   * @return \Illuminate\Http\Response
   */

   public function create(Request $request)
   {
  
     if(!permissionCheck(['teacher_create','All Permission'])) {
       return redirect()->back()->withErrors(trans('flash.NoPermission'));
     }
     if($request->isMethod('post')) {
       $data = [
         'fname' => 'required',
         'lname' => 'required',
         'gender' => 'required',
         'email'=>'required|email|unique:users',
         'mobile' => 'required|regex:/[0-9]{9}/',
         'dob'=>'required',
         'employee_id' => 'required|unique:users',
         'academic_struct_id' => 'required',
         'role'=>'required',
       ];
     $validator = Validator::make($request->all(),$data, []);
     /* Check unique account */
     // if($request->dob)
     // {
     //   if(User::where('email',$request->email)->where('dob',Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d'))->count())
     //   {
     //     $validator->after(function ($validator){
     //       $validator->errors()->add('Dubplicate Account', trans('adminstaticword.AllReadyHaveAccount'));
     //     });
     //   }
     // }
     if($validator->fails()) {
       return back()->withErrors($validator)->withInput();
     }
     DB::beginTransaction();
     try {
 
       //dd($request->input());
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
       $insertData['user_type'] = 't'; 
       $insertData['role']=$request->role ? $request->role : RoleModel::where('client_id',Auth::User()->client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;
       $insertData['status'] = 1; 
       $insertData['verified'] = 0;
       $insertData['detail'] = $request->detail;
       $insertData['last_login_auth_struct'] = $request->academic_struct_id;
       $insertData['academic_group_id'] = $request->academic_group_id;
       $insertData['academic_struct_id'] = $request->academic_struct_id;
       $insertData['last_login_auth_struct_mobile'] = $request->academic_struct_id;
       $insertData['user_type_mobile'] = 't';
       $insertData['availability'] = $request->availability;
       $data = User::create($insertData);
       $data->save();
       $insertId = $data->id;

       ActivityLog::create_activity_log('create', 'Users', $insertId);

       if($request->input('role'))
       {
          ModelHasRolesModel::insertGetId(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
         ActivityLog::create_activity_log('create', 'Model Has Roles', $insertData['role']);

       }
       if($insertId)
       {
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
         DB::select('call parent_to_child_account_structure('.$insertId.')');
         $mail_data = [
          'fname'     => $insertData['fname'],
          'email'     => $insertData['email'],
          'user_type' => 'teacher',
        ];

        // API call to sync user data to central domain start
        $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

        if ($syncSetting) {
          $response = User::syncUser($insertId); 
          if ($response) {
            User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
          }
        }
        // API call to sync user data to central domain end

        User::sendSingleOnboardEmail($mail_data);
        Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Teacher')]));
        Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->full_name]));
        return redirect()->route('adminteacher.index');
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
       $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
       $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Teacher');
       $this->data['parent_title'] = __('adminstaticword.Teacher');
       $this->data['route_list'] = route('adminteacher.index');
       $this->data['is_student'] = false;
       $this->data['required_role'] = true;
       //$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
       $this->data['is_edit'] = "n";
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
     if(!permissionCheck(['teacher_update','All Permission'])) {
       return redirect()->back()->withErrors(trans('flash.NoPermission'));
     }
     if($request->isMethod('post')) {
       $user = User::where('id', $id)->first();
       $currentIdentificationNumber = $user->employee_id;

       $data = [
         'fname' => 'required',
         'lname' => 'required',
         'gender' => 'required',
         'mobile' => 'required|regex:/[0-9]{9}/',
         'dob'=>'required',
        //  'employee_id' => [
        //       'required',
        //       Rule::unique('users')
        //           ->ignore($id, 'id')
        //           ->where(function ($query) {
        //               return $query->where('client_id', Auth::user()->client_id);
        //           })
        //   ],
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
          $insertData['status'] = isset($request->status) ? 1 : 0;
          $insertData['verified'] = isset($request->verified) ? 1 : 0;
          $insertData['detail'] = $request->detail;
          $insertData['availability'] = $request->availability;
 
         /*$insertData['last_login_auth_struct'] = $request->academic_struct_id;
         $insertData['academic_group_id'] = $request->academic_group_id;
         $insertData['academic_struct_id'] = $request->academic_struct_id;
 
         $insertData['role']=$request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;*/
         
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;

          $insertData['email'] = $user->email;
 
          ActivityLog::create_activity_log('update', 'Users', $id);

         /* Employee Details */
         // $employeeData['employee_id']=$request->employee_id;
         // $employeeData['availability']=$request->availability;
         // $employeeData['updated_by']= Auth::user()->id;
         // $employee_update = EmployeeDetailsModel::where('user_id',$insertId)->update($employeeData);
 
         //$role_array = $request->input('role');
 
         /*ModelHasRolesModel::where('model_id',$insertId)->delete();
 
         $isRoleInitialize = ModelHasRolesModel::insertGetId(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);*/
 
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
            ActivityLog::create_activity_log('update image', 'Users', $id);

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
          $insertData['user_type'] = 't';
         
          $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

          if ($syncSetting) {
            $response = User::syncUser($insertId); 
            if ($response) {
              User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
            }
          }
          // API call to sync user data to central domain end
          
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Teacher')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
          if(!$file_upload['status']) {
            return redirect()->route('adminteacher.edit', $id)->withErrors($file_upload['msg']);
          }
          return redirect()->route('adminteacher.index');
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
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
      $this->data['row'] = User::findorfail($id);
      $this->data['states'] = Allstate::getAll($this->data['row']->country_id);
      $this->data['cities'] = Allcity::getAll($this->data['row']->state_id);
      $this->data['rstates'] = Allstate::getAll($this->data['row']->rcountry_id);
      $this->data['rcities'] = Allcity::getAll($this->data['row']->rstate_id);
      $this->data['user_roles'] = array();
      $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
      if($user_role)
      {
        $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
      }        
      $this->data['employeeDetails'] = EmployeeDetailsModel::where('user_id',$id)->first();
      $this->data['title'] = __('adminstaticword.Edit').' '.__('adminstaticword.Teacher');
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('adminteacher.index');
      $this->data['is_student'] = false;
      $this->data['required_role'] = false;
      $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::where('academic_group_id',$this->data['row']->academic_group_id)->where('is_active','y')->get();
      $this->data['availability'] = AvailabilityModel::all();
      //dd($this->data['availability']);
      $this->data['is_edit'] = "y";
      $this->data['gender_list'] = GenderModel::getClientGender();
      return view(view_admin.'.user.form',$this->data);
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
            ->leftJoin('adm_trn_term as t', function($join){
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
    $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
    $this->data['title'] = $this->data['row']->full_name;
    $this->data['parent_title'] = __('adminstaticword.Teacher');
    $this->data['route_list'] = route('adminteacher.index');
    $this->data['route_edit'] = route('adminteacher.edit', $id);
    $this->data['route_delete'] = route('adminteacher.delete', $id);
    $this->data['route_security'] = route('adminteacher.security', $id);
    $this->data['is_student'] = false;
    $this->data['required_role'] = false;
    $this->data['is_teacher'] = true;
    $this->data['ajaxUrlAccountRole'] = route('adminteacher.assignedRoleAjax', $id);
    $this->data['account_role_url'] = route('adminteacher.assignNewRole', $id);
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
        'new_password' => [
          'required',
          'min:8',
          'regex:/[a-z]/',      // At least one lowercase character
          'regex:/[\d\s\W]/'    // At least one number, symbol, or whitespace
        ],
        'confirm_password' => [
          'required_with:new_password',
          'same:new_password',
          'min:8'
        ],
      ];

      // Custom error messages for better user experience
      $messages = [
        'new_password.regex' => 'The password must contain at least one lowercase letter and at least one number, symbol, or space.',
        'new_password.min' => 'The password must be at least 8 characters long.',
        'confirm_password.same' => 'The password confirmation does not match.',
        'confirm_password.min' => 'The password confirmation must be at least 8 characters long.'
      ];

      $validator = Validator::make($request->all(), $data, $messages);
      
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
        ActivityLog::create_activity_log('update password', 'Users', $id);

        if($isUpdate)
        {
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
          return redirect()->route('adminteacher.security', $id);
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
      // GET request handling remains the same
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
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('adminteacher.index');
      $this->data['route_edit'] = route('adminteacher.edit', $id);
      $this->data['route_profile'] = route('adminteacher.profile', $id);
      $this->data['is_student'] = false;
      $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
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
    if(!permissionCheck(['teacher_update','All Permission'])) {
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
              ActivityLog::create_activity_log('change status', 'Users', $request->id);

              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Teacher'),'title'=>$data->full_name];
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
  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\User  $user
   * @return \Illuminate\Http\Response
   */
  public function delete(Request $request, $id)
  {
    if(!permissionCheck(['teacher_delete','All Permission'])) {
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
      ActivityLog::create_activity_log('delete', 'Users', $request->id);
      DB::commit();
      if ($request->ajax()) {
        return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Teacher')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=> $data->full_name])]);
      } else {
        Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Teacher')]));
        Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>$data->full_name]));
        return redirect()->route('adminteacher.index');
      }
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  } 
  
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
            $insertId = $data->academic_structure_user_role_id;
            ActivityLog::create_activity_log('assign role', 'Users', $insertId);

            $input_role = array(
              'model_id'             => $id,
              'role_id'             => $request->role_id,
              'model_type'           => 'App\User'
            );

            $RoledataCount = ModelHasRolesModel::where('model_id', $id)->where('role_id', $request->role_id)->count();
            if($RoledataCount <= 0) {
              $Roledata = ModelHasRolesModel::insert($input_role);
              ActivityLog::create_activity_log('create', 'Model Has Roles', $id);

            } 
            DB::commit();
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

  public function assignedRoleAjax(Request $request, $id)
  {
    if ($request->ajax()) {
        try {
          sleep(1);
          $account_role = AcademicStructureUserRoleModel::join('roles','roles.id','adm_trn_academic_structure_user_role.role_id');
          $account_role = $account_role ->join('adm_tran_academic_struct as as', 'as.academic_struct_id', 'adm_trn_academic_structure_user_role.academic_struct_id');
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
                          $btn .= '<form class="form-delete-role" id="form_delete_'.$row->id.'" data-title="Role" action="'.route("adminteacher.deleteRole",$row->id).'" method="post">'.csrf_field().'<button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                          }
                          $btn .= '</div>
                        </div>';
                if($update_user_role) {

                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("adminteacher.assignedRoleUpdate",[$row->id, $row->user_id]).'" data-title="'.__('adminstaticword.Edit').' "><i class="text-primary ti ti-pencil"></i></a>';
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
              ActivityLog::create_activity_log('delete', 'Model Has Roles', $user_id);

            }              
            $data->update($input);
            ActivityLog::create_activity_log('update role', 'Users', $id);


            $input_role = array(
              'model_id' => $user_id,
              'role_id' => $request->role_id,
              'model_type' => 'App\User'
            );
            $RoledataCount = ModelHasRolesModel::where('model_id', $user_id)->where('role_id', $request->role_id)->count();
            if($RoledataCount <= 0) {
              $Roledata = ModelHasRolesModel::insert($input_role);
              ActivityLog::create_activity_log('create', 'Model Has Roles', $user_id);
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
      $academic_struct_id = $user->academic_struct_id;
      $checkRoleOtherAccount = AcademicStructureUserRoleModel::where('academic_struct_id', '!=', $data->academic_struct_id)->where('role_id', $data->role_id)->where('user_id', $data->user_id)->count();
      if($checkRoleOtherAccount <= 0) {
        $RoledataDelete = ModelHasRolesModel::where('model_id', $data->user_id)->where('role_id', $data->role_id)->delete();
      }
      ActivityLog::create_activity_log('delete', 'Mode Has Roles', $data->role_id);
      $delete_data = AcademicStructureUserRoleModel::where('academic_structure_user_role_id', $request->id)->delete();
      ActivityLog::create_activity_log('delete role', 'Users', $request->id);
      DB::commit();
      $academic_struct_ids = AcademicStructureUserRoleModel::whereUserId($data->user_id)->pluck('academic_struct_id')->all();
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
        User::where('id',$user->id)->update($update_data);
      }
      return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Teacher')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>"Role"])]);
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  } 
  
  public function export_criteria(Request $request)
  {
    $this->data['columns'] = [
      'user_name'             => 'Name',
      'identification_number' => 'Teacher ID',
      'email'                 => 'Email',
      'dob'                   => 'DOB',
      'mobile'                => 'Mobile',
      'department'            => 'Department',
      'roles'                 => 'Roles',
      'verification_status'   => 'Verification Status',
      'profile_status'        => 'Profile Status'
    ];
    $formHtml = view(theme_admin.'.user.export_criteria', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('adminteacher.export')]);
  }

  public function export(Request $request)
  {
    $file_name="teacher_report_".time().".xls";
    ob_end_clean();
    ob_start();
    return Excel::download(new TeacherReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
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
            $btn.= '<a href="'.route('adminteacher.bulkimport.bulkedit_teacher', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
      $this->data['page'] = 'adminteacher';
      $this->data['route_list'] = route('adminteacher.bulkimport.showimportdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      $this->data['bulk_import_header_id'] = $id;
      return view(theme_admin.'.bulk_import.showuploadedData',$this->data);
    }
  }
  public function bulkEdit_teacher(Request $request ,$id )
  {



    if($request->isMethod('post')) {
      //dd($request->all());
      $user = BulkImportDetailsModel::where('bulk_import_details_id', $id)->first();
   
      $data = [
      //  'c1' => 'required',
      //  'c3' => 'required',
     //   'c5'=>'required',
      //  'c6' => 'required|regex:/[0-9]{9}/',          
     //   'c7'=>'required'
      ];
      $validator = Validator::make($request->all(),$data, []);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      }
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
        $insertData['c12'] = $request->c12;

      
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

    


        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.teacher')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data =BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);



          return redirect()->route('adminteacher.bulkimport.showimportdata', ['teacher', $user->bulk_import_header_id]);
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
     
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
      // dd($this->data['row']);

      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['page'] = 'adminteacher';
      $this->data['parent_title'] = __('adminstaticword.Teacher');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'teacher', 'id' => $this->data['row']->bulk_import_header_id]);      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;

      $this->data['account'] = AcademicStructModel::get_acccount_structure();

      return view(theme_admin.'.bulk_import.form_teacher',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }
}