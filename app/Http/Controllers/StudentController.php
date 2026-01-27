<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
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
use App\UniversityProgramModel;
use App\ProgramCourseModel;
use App\ProgramStudentModel;
use App\CourseStudentModel;
use App\RoleModel;
use App\ModelHasRolesModel;
use App\Batch;
use App\BatchAllowedUsers;
use App\StudentSessionModel;
use App\AcademicStructModel;
use App\AcademicGroupModel;
use App\SessionModel;
use Carbon\Carbon;
use App\AcademicStructureUserRoleModel;
use App\GenderModel;
use App\ProgramModel;
use App\Terms;
use DataTables;
use App\CommonModel;
use App\SectionModel;
use App\Models\Api\AiAttendanceModel;
use App\Models\BulkImportHeader;
use App\BulkImportDetailsModel;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentReportExport;

use App\Models\StudentProfileModel;

use App\Helpers\ImageHelper;
use App\Models\ActivityLog;
use GuzzleHttp;
use Laravel\Passport\Client;

use App\Models\ChangeAcadmicInfoModel;
use App\ClientSettingsValueModel;
use App\Models\UniversityProgramCourseModel;
use App\Models\UserGenerateId;
use App\Models\AdmStudent;

class StudentController extends Controller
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
    /* referance code to moupriya
    
    if($request->font_chooese_ac_tru)
    {

    $ac_tru = $request->font_chooese_ac_tru;
    }
    else
    {
      $ac_tru = Auth::User()->last_login_auth_struct;
    }
    */
    if($request->academic_struct_id) {
        $academic_struct_id = $request->academic_struct_id;
    } else {
        $academic_struct_id = Auth::User()->last_login_auth_struct;
    }


    // $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


    $student_academic_structure_method = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first(); //as instructed by amit shee

    if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') //as instructed by Satyajit jana then Amit Shee
    {
      $parentChildAccount = CommonModel::childAccountStructure($academic_struct_id);

    }
    else
    {
      $parentChildAccount = CommonModel::parentChildAccountStructure($academic_struct_id);
    }


    if ($request->ajax()) {
      try
      {
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                     //->join('roles as r','r.id','mhr.role_id')
                      
                     ->join('roles as r',function($join){
                          $join->on('r.id','mhr.role_id')
                          ->where('student_specific','y');
                      })

                      ->join('adm_trn_academic_structure_user_role as asur',function($join){
                        $join->on('asur.user_id','users.id')
                        ->on('r.id','asur.role_id');
                      })
                     ->join('adm_tran_program_student as ps',function($join) {
                        $join->on('ps.user_id','users.id')
                             ->where('ps.is_active','y');
                      })
                      ->join('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
                      ->leftJoin('adm_mst_program as p','ps.program_id','p.program_id')
                      ->leftJoin('adm_tran_academic_struct as ast','ast.academic_struct_id','ps.academic_struct_id')
                      // ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'ps.section_id')

                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.is_deleted','n')
                      ->where('users.client_id',Auth::User()->client_id);



                      // ->orderBy('users.id','DESC');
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
                        if(isset($student_academic_structure_method->student_academic_structure_method) && $student_academic_structure_method->student_academic_structure_method == 'sos') //as instructed by Satyajit jana then Amit Shee
                        {
                          $users = $users->whereIn('asur.academic_struct_id',$parentChildAccount);
                        }
                        else
                        {
                          $users = $users->whereIn('up.academic_struct_id',$parentChildAccount);
                        }
                        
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

                      if ($request->has('order')) {
                          $orderColumn = $request->order[0]['column'];
                          $orderDir = $request->order[0]['dir'];
                          
                          // Define column mapping for sorting (adjust indexes based on your DataTable columns)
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
                              
                              // Special handling for columns that need to be sorted after groupBy
                              if ($columnName == 'role_name' || $columnName == 'account_name') {
                                  // These will be handled after the query execution since they're GROUP_CONCAT results
                                  $sortAfterQuery = true;
                                  $sortColumn = $columnName;
                                  $sortDirection = $orderDir;
                              } else {
                                  $users = $users->orderBy($columnName, $orderDir);
                              }
                          }
                      } else {
                          // Default sorting
                          $users = $users->orderBy('users.id', 'DESC');
                      }

        $users = $users->select('users.*')
                       ->selectRaw("GROUP_CONCAT(DISTINCT up.name SEPARATOR ',') as account_name")
                      //  ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                      ->selectRaw("GROUP_CONCAT(DISTINCT IF(r.system_create='y', r.name, cr.role_name) SEPARATOR ',') as role_name")
                      // ->selectRaw("GROUP_CONCAT(DISTINCT sec.name SEPARATOR ',') as section_name")
                      ->groupBy('users.id');
                      
        if(permissionCheck(['student_update','All Permission'])) {
          $student_update = true;
        } else{
          $student_update = false;
        }
        if(permissionCheck(['send_onboarding_mail','All Permission'])) {
          $send_onboarding_mail = true;
        } else{
          $send_onboarding_mail = false;
        }
        if(permissionCheck(['student_enroll','All Permission'])) {
          $student_enroll = true;
        } else{
          $student_enroll = false;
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
          ->addColumn('dob', function($row){
            return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
          })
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
                          $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['student',$row->id]).'" class="dropdown-item change-status">Auto Assign Student to Course </a>';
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
      
      $this->data['title'] = __('adminstaticword.Student');
      $this->data['user_type'] = 'student';
      $this->data['route_group'] = 'student';
      $this->data['route_list'] = route('student.index');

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
      $accounts_ids = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $this->data['accounts'] = AcademicStructModel::whereIn('academic_struct_id', $accounts_ids)->get();


      $updatePasswordSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
      $this->data['update_password_settings'] = $updatePasswordSetting->password_format;



      return view(theme_admin.'.user.index',$this->data);
  
      // $users = User::getStudent(Auth::User()->client_id);
      // return view('admin.student.index', compact('users'));
    }
  }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request)
    {
      //dd($request->all());
      if(!permissionCheck(['student_create','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      if($request->isMethod('post')) {
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'gender'=> 'required',
          'email'=> 'required|email|unique:users',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required',
          'identification_number' => 'required|unique:users,identification_number',
          'academic_struct_id' => 'required',
          'university_program_id' => 'required',
          'program_id'=>'required',
          'term_id'=>'required',
          'section_id'=>'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if(Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->count() == 0)
        {
          $validator->after(function ($validator){
            $validator->errors()->add('Terms not exist', "Please create a terms..");
          });
        }
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();


          $updatePasswordSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
          $update_password_settings = $updatePasswordSetting->password_format;


          if($update_password_settings == 'dob')
          {
            $formattedDob = Carbon::parse($request->dob)->format('d-m-Y');
            $password = $this->ChangePassword(str_replace('-','',$formattedDob));           
          }
          elseif($update_password_settings == 'id')
          {
            $password = $this->ChangePassword($request->identification_number);
          }
          else
          {
            $password = $this->ChangePassword();
          }


          $insertData['fname'] = $request->fname;
          $insertData['mname'] = $request->mname;
          $insertData['lname'] = $request->lname;
          $insertData['full_name'] =  trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : ''));
          $insertData['email'] = $request->email;
          $insertData['mobile'] = $request->mobile;
          $insertData['dob'] = Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d');
          $insertData['identification_number'] = $request->identification_number;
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
          $insertData['password'] = $password;
          //$insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
          $insertData['client_id'] = Auth::user()->client_id;
          $insertData['user_type'] = 's'; 
          $insertData['user_type_mobile'] = 's';
          $insertData['role']=$request->role ? $request->role : RoleModel::where('client_id',Auth::User()->client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
          $insertData['status'] = 1; 
          $insertData['verified'] = 0;
          $insertData['detail'] = $request->detail;
          $insertData['father_email'] = $request->father_email;
          $insertData['father_mobile'] = $request->father_mobile;
          $insertData['mother_email'] = $request->mother_email;
          $insertData['mother_mobile'] = $request->mother_mobile;
          $data = User::create($insertData);
          $data->save();
          /*Generate student Id*/
          $lastStudentId = UserGenerateId::where('is_active','y')->first();
          $system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
          UserGenerateId::where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
          AdmStudent::create(['system_generte_id'=>$system_generte_id,'user_id'=>$data->id]);
          $insertId = $data->id;
          //$role_array = $request->input('role');            
          /*Assign role*/
          ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
          ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
          /*Get Active term*/
          //dd(Auth::User()->client_id);
          // $term_id = Terms::where('is_active','y')->where('client_id',Auth::User()->client_id)->where('is_admission','y')->first()->term_id;
          /*insert data to student program*/
          // dd($request->input());
          $subinput = array(
            'university_program_id' =>  $request->university_program_id,
            'user_id'               =>  $data->id,
            'term_id'               =>  $request->input('term_id'),
            'section_id'            =>  $request->section_id,
            'program_id'            =>  $request->program_id,
            'roll_no'               =>  $request->roll_no,
            'academic_struct_id'    =>  $request->academic_struct_id,
            'client_id'             =>  Auth::User()->client_id,
            'is_active'             =>  'y',
            'created_by'            =>  Auth::User()->id
          );
          $insertProgramId = ProgramStudentModel::insertGetId($subinput);
          ActivityLog::create_activity_log('create', 'Program Student', $insertProgramId);          
          /* Assign course to student */
          //CourseStudentModel::insertStudentCourse($data->id,$request->university_program_id,$trans_id);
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
            $academic_stc_user_role_data['client_id'] = 0;
            $academic_stc_user_role_data['created_by'] = Auth::user()->id;

            $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
            $academic_stc_user_role->save();
            $academicStructureUserRoleId = $academic_stc_user_role->academic_structure_user_role_id;
            ActivityLog::create_activity_log('create', 'Academic Structure User Role', $academicStructureUserRoleId);          
            DB::select('call parent_to_child_account_structure('.$insertId.')');
            $mail_data = [
              'fname'     => $insertData['fname'],
              'email'     => $insertData['email'],
              'user_type' => 'student',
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
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Student')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->full_name]));
            return redirect()->route('student.index');
            //return redirect()->route('student.assigned_program',$data->id);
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
        $this->data['countries'] = Allcountry::getAll();
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,'y');
        //dd($this->data['role']->toArray());
        $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses','courses.mst_courses_id','upc.mst_courses_id')
        ->Join('adm_trn_term as t','courses.term_id','t.term_id')
        ->where('t.is_admission','y')
        ->where('t.is_active','y')
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_university_program.is_active','y')
        ->select('adm_mst_university_program.*')
        ->groupBy('adm_mst_university_program.university_program_id')
        ->orderBy("adm_mst_university_program.name")
        ->get();

        $this->data['sections'] = SectionModel::where('client_id', Auth::User()->client_id)
          ->where('is_active', 'y')
          ->orderBy('name')
          ->get();
        $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Student');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        $this->data['is_edit'] = "n";
        $this->data['gender_list'] = GenderModel::getClientGender();
        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['term_list'] = Terms::where('client_id',Auth::User()->client_id)->where('is_active','y')->where('is_admission','y')->get();
        $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
        // As per Amit da Group concept is removed.
        // if(Auth::user()->user_type == "c"){
        //   $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        // } else {
        //   $academic_struct_id = explode(',', Auth::user()->access_to_academic_struct_id);
        //   $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
        // }
        return view(view_admin.'.user.form',$this->data);
        //return view('admin.student.adduser',$this->data);
      }
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    public function store(Request $request)
    {


      $data = [
        'fname' => 'required',
        'lname' => 'required',
        'email'=>['required',Rule::unique('users')->where('client_id',Auth::User()->client_id)],
        'mobile' => 'required|regex:/[0-9]{9}/',
       
        'dob'=>'required'
      ];

      $validator = Validator::make($request->all(),$data, []);




      /* Check unique account */
      if($request->dob)
      {

     

        //if(User::where('email',$request->email)->where('dob',Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d'))->count())


        if($request->isMethod('post')) {

          $data = [
            'fname' => 'required',
            'lname' => 'required',
            'email'=>['required',Rule::unique('users')->where('client_id',Auth::User()->client_id)],
            'mobile' => 'required|regex:/[0-9]{9}/',
            'dob'=>'required',
            'university_program_id'=>'required'
          ];
          $validator = Validator::make($request->all(),$data, []);
            /* Check unique account */
            if($request->dob)
            {
              if(User::where('email',$request->email)->where('dob',Carbon::createFromFormat('d-m-Y',$request->dob)->format('Y-m-d'))->count())
              {
                $validator->after(function ($validator){
                  $validator->errors()->add('Dubplicate Account', trans('adminstaticword.AllReadyHaveAccount'));
                });
              }
            }
            if($validator->fails()) {
              return back()->withErrors($validator)->withInput();
            }

            //dd(1234);
            DB::beginTransaction();
            try {
              $input = $request->all();
              $password = str_replace('-','',$request->dob);
              $insertData['fname'] = $request->fname;
              $insertData['mname'] = $request->mname;
              $insertData['lname'] = $request->lname;

              $insertData['full_name'] =  trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : ''));

              $insertData['email'] = $request->email;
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
              $insertData['password'] = Hash::make($password);
              $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
              $insertData['client_id'] = Auth::user()->client_id;
              $insertData['user_type'] = 's'; 
              //$insertData['role']=2;
              $insertData['role']= $request->role;
              $insertData['status'] = isset($request->status) ? 1 : 0; 
              $insertData['verified'] = isset($request->verified) ? 1 : 0;
              $insertData['detail'] = $request->detail;
              $data = User::create($insertData);
              $data->save();
              $insertId = $data->id;

              //$role_array = $request->input('role');
              //$isRoleInitialize = ModelHasRolesModel::insertGetId(['role_id'=>2,'model_type'=>'App\User','model_id'=>$insertId]);
              if($request->input('role'))
              {
                /*Assign role*/
                ModelHasRolesModel::insert(['role_id'=>$request->input('role'),'model_type'=>'App\User','model_id'=>$insertId]);
                ActivityLog::create_activity_log('create', 'Model Has Roles', '-100');          
              }
              /*Get Active term*/
              //dd(Auth::User()->client_id);
              $trans_id = Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)
              ->first()->term_id;
      
              
              /*insert data to student program*/
              $subinput = array(
                'university_program_id'  => $request->university_program_id,
                'user_id'     => $data->id,
                'term_id'=>$request->input('term_id'),
                'roll_no'=>$request->roll_no,
                'client_id'   => Auth::User()->client_id,
                'is_active'   => 'y',
                'created_by'  => Auth::User()->id
              );
              $insertProgramId = ProgramStudentModel::insertGetId($subinput);
              ActivityLog::create_activity_log('create', 'Program Student', $insertProgramId);                
            
      
              /* Assign course to student */
              //CourseStudentModel::insertStudentCourse($data->id,$request->university_program_id,$trans_id);
              if($insertId)
              {
                ActivityLog::create_activity_log('create', 'User', $insertId);          
                DB::commit();
                Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Student')]));
                Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->full_name]));
                return redirect()->route('student.index');
                //return redirect()->route('student.assigned_program',$data->id);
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
          $this->data['cities'] = AllCity::all();
          $this->data['states'] = AllState::all();
          $this->data['countries'] = Country::all();
          $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,'y');
          $this->data['programs'] = UniversityProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
          $this->data['batch'] = Batch::getClientBatch(Auth::User()->client_id);
          $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Student');
          $this->data['parent_title'] = __('adminstaticword.Student');
          $this->data['route_list'] = route('student.index');
          $this->data['is_student'] = true;
          $this->data['required_role'] = false;
          $this->data['gender_list'] = GenderModel::getClientGender();
          return view(theme_admin.'.user.form',$this->data);
          //return view('admin.student.adduser',$this->data);
        }
      }
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
      if(!permissionCheck(['student_update','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      if($request->isMethod('post')) {
        $user = User::where('id', $id)->first();
        $currentIdentificationNumber = $user->identification_number;

        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'gender'=> 'required',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required',
          //'identification_number' => 'required|unique:users',
        ];
        if ($request->identification_number !== $currentIdentificationNumber) {
          $data['identification_number'] = [
              'required',
              Rule::unique('users')
                  ->where(function ($query) {
                      return $query->where('client_id', Auth::user()->client_id);
                  })
          ];
        } else {
            $data['identification_number'] = 'required';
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
          $insertData['identification_number'] = $request->identification_number;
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
          $insertData['father_email'] = $request->father_email;
          $insertData['father_mobile'] = $request->father_mobile;
          $insertData['mother_email'] = $request->mother_email;
          $insertData['mother_mobile'] = $request->mother_mobile;
          //$insertData['role']= $request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;
          
          $insertData['email'] = $user->email;


          
          $file_upload = ['status' => 1, 'msg'=> ''];
          if($request->file('user_img')) {
            $file = $request->file('user_img');
            //Sync with AI
            $response = AiAttendanceModel::syncProfileImageToAI($request->identification_number,$file);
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

          if ($request->hasFile('signature_img')) {
            $file = $request->file('signature_img');
            $filename = ImageHelper::file_upload($file, 'signature_img', $user->signature ?? null);

            $user->update([
              'signature_img' => $filename,
              'updated_by' => Auth::user()->id
            ]);
          }

          if($isUpdate)
          {
            
            // API call to sync user data to central domain start
            $insertData['user_type'] = 's';

            $syncSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->where('sync_central_domain_enable', 'y')->first();

            if ($syncSetting) {

              $response = User::syncUser($id);

              if ($response) {
                User::where('id', $insertId)->update(['sync_to_parent' => 'y']);
              }
            }
            // API call to sync user data to central domain end

            ActivityLog::create_activity_log('update', 'User', $insertId);          
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
            if(!$file_upload['status']) {
              return redirect()->route('student.edit', $id)->withErrors($file_upload['msg']);
            }
            return redirect()->route('student.index');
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
        $this->data['row'] = $this->data['user'] = User::findorfail($id); 
        $this->data['states'] = Allstate::getAll($this->data['row']->country_id);
        $this->data['cities'] = Allcity::getAll($this->data['row']->state_id);
        $this->data['rstates'] = Allstate::getAll($this->data['row']->rcountry_id);
        $this->data['rcities'] = Allcity::getAll($this->data['row']->rstate_id);
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        $this->data['is_edit'] = "y";
        $this->data['gender_list'] = GenderModel::getClientGender();
        $this->data['program_students'] = ProgramStudentModel::from('adm_tran_program_student as ps')
          ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
          ->join('adm_trn_term as t', 't.term_id', '=', 'ps.term_id')
          ->join('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
          ->leftJoin('adm_mst_section as s', 's.section_id', '=', 'ps.section_id')
          ->where('ps.user_id', $id)
          ->where('ps.is_active', 'y')
          ->select(
              'ps.program_student_id',
              'ps.section_id',
              'up.name as program_name',
              't.term_name',
              'p.name as semester_name',
              's.name as section_name'
          )
          ->get();

      $this->data['sections'] = SectionModel::where('client_id', Auth::User()->client_id)
          ->where('is_active', 'y')
          ->orderBy('name')
          ->get();
        return view(view_admin.'.user.form',$this->data);
        //return view('admin.student.edit',$this->data);
      }

    }

    public function updateProgramSection(Request $request)
  {
      if ($request->ajax()) {
          try {
              $programStudentId = $request->program_student_id;
              $sectionId = $request->section_id;

              ProgramStudentModel::where('program_student_id', $programStudentId)
                  ->update([
                      'section_id' => $sectionId,
                      'updated_at' => now(),
                      'updated_by' => Auth::id()
                  ]);

              return response()->json(['success' => true, 'msg' => 'Section updated successfully']);
          } catch (\Exception $e) {
              return response()->json(['success' => false, 'msg' => $e->getMessage()], 500);
          }
      }

      return response()->json(['success' => false, 'msg' => 'Invalid request'], 400);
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
            ->where('users.id',$id)
            ->where('ps.is_active','y'); 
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
      $this->data['is_student'] = true;
      $this->data['title'] = $this->data['row']->full_name;
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['route_list'] = route('student.index');
      $this->data['route_edit'] = route('student.edit', $id);
      $this->data['route_delete'] = route('student.delete', $id);
      $this->data['route_security'] = route('student.security', $id);
      $this->data['course_details'] = route('student.course_details', $id);

      $this->data['route_basic_information'] = route('student.basic_information', $id);
      $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

      $this->data['is_student'] = true;
      $this->data['required_role'] = false;
      $this->data['is_teacher'] = true;
      $this->data['ajaxUrlAccountRole'] = route('user.assignedRoleAjax', $id);
      $this->data['account_role_url'] = route('user.assignNewRole', $id);
      $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();


      $this->data['program_details'] = route('student.program_details', $id);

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
            return redirect()->route('student.security', $id);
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
            ->where('users.id',$id)
            ->where('ps.is_active','y');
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
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_edit'] = route('student.edit', $id);
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);

        $this->data['route_basic_information'] = route('student.basic_information', $id);
        $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

        
        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();
        $this->data['program_details'] = route('student.program_details', $id);
        return view(theme_admin.'.user.security',$this->data);
      }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request,$id)
    {

      

    }

    /**
     * Change Status : Active / Inactive
     * @param Request
     * @return JSON [success]
     */
    public function change_status(Request $request)
    {
      if(!permissionCheck(['student_update','All Permission'])) {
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
                $status_change = ['module'=>__('adminstaticword.Student'),'title'=>$data->full_name];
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
      if(!permissionCheck(['student_delete','All Permission'])) {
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
            ImageHelper::file_remove('profile_img',$data->user_img);          }
        }
        $data->user_img = NULL;
        $data->is_deleted = 'y';
        $data->save();
        ActivityLog::create_activity_log('delete', 'User', $request->id);
        DB::commit();
        if ($request->ajax()) {
          return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Student')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=> $data->full_name])]);
        } else {
          Session::flash('success',trans('flash.Deleted',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.DeletedSuccessfully',['title'=>$data->full_name]));
          return redirect()->route('student.index');
        }
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    } 



    // public function delete($id)
    // {

    //     $user = User::find($id);

    //     if(config('app.demolock') == 0){

    //         if ($user->user_img != null)
    //         {
                    
    //             $image_file = @file_get_contents(public_path().'/images/user_img/'.$user->user_img);

    //             if($image_file)
    //             {
    //                 unlink(public_path().'/images/user_img/'.$user->user_img);
    //             }
    //         }

    //         $value = $user->delete();
    //         Course::where('user_id', $id)->delete();
    //         Wishlist::where('user_id', $id)->delete();
    //         Cart::where('user_id', $id)->delete();
    //         Order::where('user_id', $id)->delete();
    //         ReviewRating::where('user_id', $id)->delete();
    //         Question::where('user_id', $id)->delete();
    //         Answer::where('ans_user_id', $id)->delete();
    //         Meeting::where('user_id', $id)->delete();
    //         BundleCourse::where('user_id', $id)->delete();
    //         BBL::where('instructor_id', $id)->delete();
    //         Instructor::where('user_id', $id)->delete();
    //         CourseProgress::where('user_id', $id)->delete();

    //         if($value)
    //         {
    //             session()->flash('delete',trans('flash.DeletedSuccessfully'));
    //             return redirect('user');
    //         }
    //     }
    //     else
    //     {
    //         return back()->with('delete',trans('flash.DemoCannotupdate'));
    //     }
    // }

    /**
     * Program and Courses for the User.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */

    public function assignedProgram($id)
    {
      $users = User::findorfail($id);
      $student_programs = ProgramStudentModel::join('adm_mst_university_program','adm_mst_university_program.university_program_id','=','adm_mst_university_program_student.university_program_id')
                          ->where('adm_mst_university_program_student.client_id', '=' , Auth::User()->client_id)
                          ->where('adm_mst_university_program_student.user_id', '=' , $id)
                          ->get(['adm_mst_university_program_student.university_program_id','adm_mst_university_program.name']);
      $program_array = [];
      foreach($student_programs as $ps) {
        $program_array[] = $ps->university_program_id;
      }
      $program_courses = Course::join('adm_mst_university_program_course','courses.id','=','adm_mst_university_program_course.course_id')
                         ->whereIn('adm_mst_university_program_course.university_program_id', $program_array)
                         ->get(['adm_mst_university_program_course.university_program_id','adm_mst_university_program_course.course_id','courses.title']);

      $student_courses = CourseStudentModel::where('client_id', '=' , Auth::User()->client_id)
                         ->where('user_id', '=' , $id)
                         ->get();
      $course_array = [];
      foreach($student_courses as $sc) {
        $course_array[] = $sc->course_id;
      }
      return view('admin.student.assigncourse',compact('users','student_programs','program_courses', 'course_array'));
    }

    public function assignCourse(Request $request,$id)
    {

      $course_student = CourseStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
      $user_courses = [];
      foreach($course_student as $cs) {
        if(isset($request->course_id) && $request->course_id && !in_array($cs->course_id,$request->course_id)) {
          CourseStudentModel::where('course_student_id', '=' , $cs->course_student_id)->delete();
        } else {
          $user_courses[] = $cs->course_id;
        }
      }

      if(isset($request->course_id) && count($request->course_id)>0)
      {
        $course_ids = array_unique($request->course_id);
        foreach($course_ids as $course_id)
        {
          if(!in_array($course_id,$user_courses)) {
            $subinput = array(
              'course_id'   => $course_id,
              'user_id'     => $id,
              'client_id'   => Auth::User()->client_id,
              'is_active'   => 'y',
              'created_by'  => Auth::User()->id
            );
            $insertCourseStudentId = CourseStudentModel::insertGetId($subinput);
            ActivityLog::create_activity_log('create', 'Course Student', $insertCourseStudentId);
          }
        }
      }
      Session::flash('success', trans('flash.UpdatedSuccessfully'));
      return redirect()->route('student.assigned_program',$id);
    }


    /**
     * Course Details Page.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function courseDetails(Request $request, $id)
    {
        $result = User::from('users AS u')
                    ->join('adm_tran_program_student AS ps', 'ps.user_id', '=', 'u.id')
                    ->join('adm_trn_term AS t',function($join){
                        $join->on('t.term_id','=','ps.term_id')
                            ->where('t.is_active','y');
                      })
                    ->join('adm_mst_program AS p', 'p.program_id', '=', 'ps.program_id')
                    ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'ps.university_program_id')
                    ->leftjoin('adm_tran_course_student AS cs', function ($join) use ($id) {
                        $join->on('cs.term_id', '=', 'ps.term_id')
                             ->where('cs.user_id', '=', $id);
                    })
                    ->leftjoin('courses AS c', function ($join) {
                        $join->on('c.id', '=', 'cs.course_id')
                             ->on('c.program_id', '=', 'ps.program_id')
                             ->on('c.term_id', '=', 'ps.term_id');
                    })
                    ->select(
                        'ps.program_student_id',
                        'cs.course_student_id',
                        'cs.is_active as course_is_active',
                        't.term_id',
                        'up.university_program_id',
                        'p.program_id',
                        't.term_name',
                        'up.name AS program_name',
                        'p.name AS semester_name',
                        'c.id',
                        DB::raw("CONCAT(c.title, ' (', c.course_code, ')') AS course_title")
                    )
                    ->where('u.id', '=', $id)
                    ->where('ps.is_active', '=', 'y')
                    ->where('ps.is_delete', '=', 'n')
                    ->where('cs.is_active', '=', 'y')
                    ->whereNotNull('c.id')
                    ->get();


                    //dd($result);
 
                    $this->data['result'] = array();


        foreach($result as $key=>$value)
        {

          $this->data['result'][$value->program_student_id][]=$value;


        }


                    // echo "<pre>";
                    // print_r($this->data['result']);
                    // echo "</pre>";dd();


        $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
                        
                          ->Join('adm_trn_term as term','term.term_id','=','courses.term_id')
                          
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')

                           ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')




                          ->Join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')

                          ->join('adm_tran_program_student as ps',function($join){
                            $join->on('ps.user_id','atcs.user_id')
                            ->on('atcs.term_id','atcs.term_id')
                            ->on('program.university_program_id','ps.university_program_id')
                            ->on('ps.program_id','upcs.program_id');

                          })

                         ->select('courses.id as courses_id','courses.title as course','term.term_id','term.term_name as term','program.university_program_id','program.name as program')
                         ->where('atcs.user_id', '=' , $id)
                         ->where('atcs.client_id', '=' , Auth::User()->client_id)
                         ->where('term.is_active', 'y')
                         //->groupBy('courses.id')
                         ->get();
                         //->toSql();
        $data = $program_courses;


        $this->data['data'] = array();


        foreach($data as $key=>$value)
        {

          $this->data['data'][$value->term][$value->program][]=$value->course;


        }

        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
            ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
            ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
            ->leftJoin('adm_trn_term as t',function($join){
              $join->on('t.term_id','=','ps.term_id')
                    ->where('t.is_active','y');
              })
            ->where('users.id',$id)
            ->where('ps.is_active','y');  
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
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_edit'] = route('student.edit', $id);
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['route_security'] = route('student.security', $id);

        $this->data['route_basic_information'] = route('student.basic_information', $id);
        $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();

        $this->data['program_details'] = route('student.program_details', $id);

        $this->data['id'] = $id;
        // dd($this->data['result']);

        return view(theme_admin.'.user.course_details',$this->data);
      
    }

    public function basic_information(Request $request, $id)
    {
        $result = User::from('users AS u')
                    ->join('adm_tran_program_student AS ps', 'ps.user_id', '=', 'u.id')
                    ->join('adm_trn_term AS t',function($join){
                        $join->on('t.term_id','=','ps.term_id')
                            ->where('t.is_active','y');
                      })
                    ->join('adm_mst_program AS p', 'p.program_id', '=', 'ps.program_id')
                    ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'ps.university_program_id')
                    ->leftjoin('adm_tran_course_student AS cs', function ($join) use ($id) {
                        $join->on('cs.term_id', '=', 'ps.term_id')
                             ->where('cs.user_id', '=', $id);
                    })
                    ->leftjoin('courses AS c', function ($join) {
                        $join->on('c.id', '=', 'cs.course_id')
                             ->on('c.program_id', '=', 'ps.program_id')
                             ->on('c.term_id', '=', 'ps.term_id');
                    })
                    ->select(
                        'ps.program_student_id',
                        'cs.course_student_id',
                        't.term_id',
                        'up.university_program_id',
                        'p.program_id',
                        't.term_name',
                        'up.name AS program_name',
                        'p.name AS semester_name',
                        'c.id',
                        'c.title'
                    )
                    ->where('u.id', '=', $id)
                    ->get();


                    //dd($result);
 
                    $this->data['result'] = array();


        foreach($result as $key=>$value)
        {

          $this->data['result'][$value->program_student_id][]=$value;


        }


                    // echo "<pre>";
                    // print_r($this->data['result']);
                    // echo "</pre>";dd();


        $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
                        
                          ->Join('adm_trn_term as term','term.term_id','=','courses.term_id')
                          
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')

                           ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')




                          ->Join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')

                          ->join('adm_tran_program_student as ps',function($join){
                            $join->on('ps.user_id','atcs.user_id')
                            ->on('atcs.term_id','atcs.term_id')
                            ->on('program.university_program_id','ps.university_program_id')
                            ->on('ps.program_id','upcs.program_id');

                          })

                         ->select('courses.id as courses_id','courses.title as course','term.term_id','term.term_name as term','program.university_program_id','program.name as program')
                         ->where('atcs.user_id', '=' , $id)
                         ->where('atcs.client_id', '=' , Auth::User()->client_id)
                         ->where('term.is_active', 'y')
                         //->groupBy('courses.id')
                         ->get();
                         //->toSql();
        $data = $program_courses;


        $this->data['data'] = array();


        foreach($data as $key=>$value)
        {

          $this->data['data'][$value->term][$value->program][]=$value->course;


        }

        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
            ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
            ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
            ->leftJoin('adm_trn_term as t',function($join){
              $join->on('t.term_id','=','ps.term_id')
                    ->where('t.is_active','y');
              })
            ->where('users.id',$id)
            ->where('ps.is_active','y');  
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
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_edit'] = route('student.edit', $id);
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['route_security'] = route('student.security', $id);

        $this->data['route_basic_information'] = route('student.basic_information', $id);
        $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();

        $this->data['program_details'] = route('student.program_details', $id);


        $profileData = StudentProfileModel::join('users as u', function($join) {
          $join->on(
              DB::raw("u.identification_number COLLATE utf8mb4_general_ci"),
              '=',
              'adm_sync_student_profile_data.enrollment_no'
          );
        })
        ->where('u.id',$id)
        ->select('adm_sync_student_profile_data.*')
        ->first();
        $this->data['profileData'] = $profileData;

        $this->data['id'] = $id;

        return view(theme_admin.'.user.student_basic_information',$this->data);
      
    }


    public function procedurePasswordChange(Request $request,$lock_id=null)
    {
      $updatePasswordSetting = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)->first();
      $update_password_settings = $updatePasswordSetting->password_format;

      $limit = 100;
      $list_data = User::query();
      if($lock_id)
      {
        $list_data = $list_data->where('bulk_data_transfer_lock',$lock_id);
      }
      $list_data = $list_data->where('is_default_password_update','n');
      $list_data = $list_data->where('user_type','s');
      if($update_password_settings == 'dob')
      {
        $list_data = $list_data->whereNotNull('dob');
      }      
      $list_data = $list_data->limit($limit);
      $list_data = $list_data->get();



      DB::beginTransaction();
      try {
        foreach($list_data as $key=>$value)
        {          
          if($update_password_settings == 'dob')
          {           
            // Format the DOB to ddmmyyyy (e.g., 14072005)
            $formattedDob = Carbon::parse($value->dob)->format('d-m-Y');
            $password = $this->ChangePassword(str_replace('-', '', $formattedDob));
          }
          elseif($update_password_settings == 'id')
          {
            $password = $this->ChangePassword($value->identification_number);
          }
          else
          {
            $password = $this->ChangePassword();
          }        
          User::where('id',$value->id)->update(['password'=>$password,'is_default_password_update'=>'y', 'sync_to_parent' => 'n']);
        }

        DB::commit();
        return redirect()->route('user.bulk_reset_password_student')->with('success','Password updated successfully.');
      }
      catch(Exception $e) {
        dd($e);
        DB::rollback(); 
        return redirect()->route('user.bulk_reset_password_student');
      }

    
    }

    /**
     * Program Details Page.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function program_details(Request $request, $id)
    {
      if($request->ajax())
      {
        try
        {
          $program_details = ProgramStudentModel::Join('users as u','u.id','adm_tran_program_student.user_id')
          ->leftJoin('adm_mst_university_program as program','program.university_program_id','=','adm_tran_program_student.university_program_id')
          ->leftJoin('adm_mst_program as semester','semester.program_id', '=', 'adm_tran_program_student.program_id')

          ->leftJoin('adm_mst_section as school','school.section_id','=','adm_tran_program_student.section_id_3')

          ->leftJoin('adm_mst_section as section','section.section_id','=','adm_tran_program_student.section_id')

          ->leftJoin('adm_mst_section as stream','stream.section_id','=','adm_tran_program_student.section_id_2')

          ->select('adm_tran_program_student.program_student_id','adm_tran_program_student.roll_no',DB::raw("CONCAT(program.name, ' (', program.code, ')') AS program_name"),'school.name as school_type','section.name as section_name','stream.name as stream_name','semester.name as semester_name', DB::raw("DATE_FORMAT(adm_tran_program_student.created_at, '%d-%M-%Y') as enrolled_on"))
          ->where('adm_tran_program_student.user_id', '=' , $id)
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

        $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
                        
                          ->Join('adm_trn_term as term','term.term_id','=','courses.term_id')
                          
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')


                          ->Join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')

                         ->select('courses.id as courses_id','courses.title as course','term.term_id','term.term_name as term','program.university_program_id','program.name as program')
                         ->where('atcs.user_id', '=' , $id)
                         ->where('atcs.client_id', '=' , Auth::User()->client_id)
                         ->where('term.is_active', 'y')
                         //->groupBy('courses.id')
                         ->get();
                         //->toSql();
        $data = $program_courses;


        $this->data['data'] = array();


        foreach($data as $key=>$value)
        {

          $this->data['data'][$value->term][$value->program][]=$value->course;


        }

        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
            ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
            ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
            ->leftJoin('adm_trn_term as t',function($join){
                $join->on('t.term_id','=','ps.term_id')
                    ->where('t.is_active','y');
              })
            ->where('users.id',$id)
            ->where('ps.is_active','y');  
            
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
        $this->data['title'] = __('adminstaticword.Program').' '.__('adminstaticword.Detail');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['parent_url'] = route('student.index');
        $this->data['route_list'] = route('student.program_details', $id);
        $this->data['route_edit'] = route('student.edit', $id);
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['route_security'] = route('student.security', $id);

        $this->data['route_basic_information'] = route('student.basic_information', $id);
        $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();

        $this->data['program_details'] = route('student.program_details', $id);


        return view(theme_admin.'.user.program_details',$this->data);
      }
    }

    /**
   * Program Update
   *
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function program_details_update(Request $request, $id) 
  {
    // if(!permissionCheck(['semester_update','All Permission'])) {
    //   return response()->json(['error' => trans('flash.NoPermission')]);
    // }
    if($request->isMethod('post')) {
      $rule  =  array(
        //'name' => 'required',
        //'semester_type_id' => 'required',
        'program_name' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else { 
        DB::beginTransaction();
        try {


          
          $data = ProgramStudentModel::where('program_student_id',$id)->first();
          $input = array(
            'roll_no'  => ($request->roll_no ? $request->roll_no : NULL),
            'section_id'=> ($request->section_id ? $request->section_id : NULL),
            'section_id_2' => ($request->section_id_2 ? $request->section_id_2 : NULL),
            'section_id_3' => ($request->section_id_3 ? $request->section_id_3 : NULL),
            'updated_by'  => Auth::User()->id
          );
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Program Student', $id);
          
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Program'). ' ' .__('adminstaticword.Details')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->program_name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      } 
    } else {
      $this->data['title'] = __('adminstaticword.Update').' '.__('adminstaticword.Program').' '.__('adminstaticword.Details');
      $this->data['row'] = ProgramStudentModel::Join('users as u','u.id','adm_tran_program_student.user_id')
          ->leftJoin('adm_mst_university_program as program','program.university_program_id','=','adm_tran_program_student.university_program_id')

          ->select('adm_tran_program_student.program_student_id','adm_tran_program_student.roll_no','program.name as program_name','adm_tran_program_student.section_id','adm_tran_program_student.section_id_2','adm_tran_program_student.section_id_3')
          ->where('adm_tran_program_student.program_student_id', '=' , $id)
          ->where('adm_tran_program_student.client_id', '=' , Auth::User()->client_id)
          ->first();


      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;


      
      $formHtml = view(theme_admin.'.user.program_details_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('student.program_details_update',$id)]);
    }
  }


  public function student_course_allocation(Request $request)
  {

    $results = ProgramStudentModel::from('adm_tran_program_student AS tps')
    ->join('adm_mst_university_program AS mup', 'mup.university_program_id', '=', 'tps.university_program_id')
    ->join('users as u','u.id','tps.user_id')
    ->leftJoin('adm_mst_program as p','p.program_id','tps.program_id')
    ->leftJoin('adm_trn_term as t','t.term_id','tps.term_id')
    ->where('tps.is_active','y')
    ->where('t.is_active', 'y')
    ->select(
        'u.full_name AS student_name',
        'u.email AS email',
        'u.identification_number AS identification_number',
        DB::raw("CONCAT(mup.name, ' (', mup.code, ')') AS program_name"),
        'p.name as semester_name',
        't.term_name as term_name'
        

    )
    ->get();

    $this->data['student_course'] = $results;
    return view(view_admin.'.student_report.student_course_allocation_view',$this->data);
  }


  public function student_list(Request $request)
  {
    $results = User::from('users as u')
    ->join('adm_tran_program_student as ps', function ($join) {
        $join->on('ps.user_id', '=', 'u.id')
             ->where('ps.is_active', '=', 'y');
    })
    ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
    ->join('adm_mst_section as sch', 'sch.section_id', '=', 'ps.section_id')
    ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'ps.section_id_2')
    ->leftJoin('adm_mst_section as str', 'str.section_id', '=', 'ps.section_id_3')
    ->where('u.status', '=', 1)
    ->where('u.verified', '=', 1);
    if($request->identification_number)
    {
      $results = $results->where('u.identification_number',$request->identification_number);
    }
    if($request->full_name)
    {
      $searchTerm = preg_replace('/\s+/', ' ', trim($request->full_name));
      $results = $results->whereRaw('REPLACE(REPLACE(u.full_name, "  ", " "), "  ", " ") LIKE ?', ['%' . $searchTerm . '%']);
    }
    if($request->email)
    {
      $results = $results->where('u.email', $request->email);
    }
    if($request->class)
    {
      $results = $results->where('up.university_program_id', $request->class);
    }
    if($request->school_type)
    {
      $results = $results->where('sch.section_id', $request->school_type);
    }
    if($request->section)
    {
      $results = $results->where('sec.section_id', $request->section);
    }
    if($request->stream)
    {
      $results = $results->where('str.section_id', $request->stream);
    }



    $results = $results->groupBy('u.id')
    ->select('u.*','sch.name as school_type','sec.name as section','str.name as stream','up.name as class')
    ->get();


     $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;

    $this->data['student_list'] = $results;

    $this->data['search_request'] = $request;

    $this->data['university_program'] = UniversityProgramModel::getClientProgram();

    return view(view_admin.'.student_report.student_list_view',$this->data);
  }


  public function assign_student_courses(Request $request,$id,$program_student_id)
  {

    if($request->isMethod('post')) {
      $course_id = $request->input('course_id');
      $section_id = $request->input('section_id');
      $term_id = $request->input('term_id');
      $data_set = []; $term_data = [];
      $counter = 0;
      DB::beginTransaction();
      try {
            if(isset($course_id))
            {
              foreach($course_id as $key => $course_id)
              {
                  
                if (($section_id[$course_id][0] !="") && ($course_id != ""))
                {
                  $data_set = [
                    'course_id' => $course_id,
                    'section_id' => $section_id[$course_id][0],
                    'user_id' => $id,
                    'term_id' => $term_id,          
                    'client_id' => Auth::user()->client_id,
                    'created_by' => Auth::user()->id
                  ];
                  
                  $insertCourseStudentId = CourseStudentModel::insertGetId($data_set);
                  ActivityLog::create_activity_log('create', 'Course Student', $insertCourseStudentId);
                  $counter++;
                }

              }
              if($counter > 0)
              {
                DB::commit();
                Session::flash('success', trans('flash.UpdatedSuccessfully',['title'=>'Course']));
                return redirect()->route('student.course_details',$id);
              }
              
            }
            else
            {
              Session::flash('error','Please select course');
              return redirect()->route('student.assign_student_courses',$id);
            }
          }
          catch(Exception $e) {
            DB::rollback(); 
            Session::flash('error', 'An error occurred: ' . $e->getMessage());
            //return back();
            return redirect()->back();
        }
    }


    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);


    $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('created_by',Auth::user()->id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;

        /*
        $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
                        
                          ->Join('adm_trn_term as term','term.term_id','=','courses.term_id')
                          
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')

                           ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','upc.university_program_course_id')




                          ->Join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')

                          ->join('adm_tran_program_student as ps',function($join){
                            $join->on('ps.user_id','atcs.user_id')
                            ->on('atcs.term_id','atcs.term_id')
                            ->on('program.university_program_id','ps.university_program_id')
                            ->on('ps.program_id','upcs.program_id');

                          })

                         ->select('courses.id as courses_id','courses.title as course','term.term_id','term.term_name as term','program.university_program_id','program.name as program')
                         ->where('atcs.user_id', '=' , $id)
                         ->where('atcs.client_id', '=' , Auth::User()->client_id)
                         ->get();
        $data = $program_courses;


        $this->data['data'] = array();


        foreach($data as $key=>$value)
        {

          $this->data['data'][$value->term][$value->program][]=$value->course;


        }
        */


        $course_list = ProgramStudentModel::from('adm_tran_program_student as ps')
        ->join('adm_mst_university_program_course as upc', 'ps.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_mst_university_program_course_semester as upcs', function($join) {
            $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                 ->on('upcs.program_id', '=', 'ps.program_id');
        })
        ->join('courses as c', function($join) {
            $join->on('c.term_id', '=', 'ps.term_id')
                 ->on('c.program_id', '=', 'ps.program_id')
                 ->on('upc.mst_courses_id', '=', 'c.mst_courses_id')
                 ->on('upcs.program_id', '=', 'c.program_id');
        })
        ->leftJoin('adm_tran_course_student as cs', function($join) {
            $join->on('cs.course_id', '=', 'c.id')
                 ->on('cs.term_id', '=', 'ps.term_id')
                 ->on('ps.user_id', '=', 'cs.user_id');
        })
        ->where('ps.program_student_id', $program_student_id)
        ->whereNull('cs.course_student_id')
        ->select(
            'c.id as course_id',
            DB::raw("CONCAT(c.title, ' (', c.course_code, ')') as course_name"),
            'c.term_id'
        )
        ->get();
                  $section_set = array();
                    $section_list_new = ProgramStudentModel::from('adm_tran_program_student as ps')
                    ->join('adm_mst_university_program_course as upc', 'ps.university_program_id', '=', 'upc.university_program_id')
                    ->join('courses as c', function ($join) {
                        $join->on('c.term_id', '=', 'ps.term_id')
                             ->on('upc.mst_courses_id', '=', 'c.mst_courses_id');
                    })
                    ->leftJoin('adm_trn_course_user as cu', 'cu.course_id', '=', 'c.id')
                    ->leftJoin('adm_mst_section as s', 's.section_id', '=', 'cu.section_id')
                    ->where('ps.program_student_id', $program_student_id);

                    //->where('s.academic_struct_id', $parentChildAccount)

                      if(!empty($parentChildAccount))
                      {
                        $section_list_new = $section_list_new->where(function($con) use($parentChildAccount){
                        $con->whereIn('s.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('s.academic_struct_id');
                        });
                      }

                    $section_list_new = $section_list_new->whereNotNull('s.section_id')
                    ->groupBy('cu.course_id', 's.section_id')
                    ->orderBy('course_id', 'asc')
                    ->select([
                        'c.id as course_id',
                        'c.title as course_name',
                        'c.term_id',
                        'cu.section_id',
                        's.name as section_name',
                    ])
                    ->get();


                     foreach($section_list_new as $key => $value)
                     {
                       $section_set[$value->course_id][$value->section_id] = $value->section_name;
                     }


                     

                   
        //dd($course_list);

        $user = User::leftJoin('allcountry as conloc','conloc.id','users.country_id')
            ->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','users.academic_struct_id')
            ->leftJoin('adm_tran_program_student as ps','ps.user_id','users.id')
            ->leftJoin('adm_mst_university_program as up','up.university_program_id','ps.university_program_id')
            ->leftJoin('adm_mst_program as p','p.program_id','ps.program_id')
            ->leftJoin('adm_trn_term as t',function($join){
                $join->on('t.term_id','=','ps.term_id')
                    ->where('t.is_active','y');
              })
            ->where('users.id',$id)
            ->where('ps.is_active','y');  
            $user = $user->select('users.*','up.name as program_name','p.name as semester_name','as.name as account_name','conloc.nicename as country_name','up.university_program_id','t.term_id','p.program_id')
                          ->first();

//dd($user->university_program_id);


        $university_program_id = $user->university_program_id;

        
        
        $this->data['course_list'] = $course_list;
        $this->data['section_set'] = $section_set;
        $this->data['university_program_id'] = $university_program_id;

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
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_edit'] = route('student.edit', $id);
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['route_security'] = route('student.security', $id);
        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['profile_leftbar'] = view(theme_admin.'.user.user_profile_leftbar', $this->data)->render();

        $this->data['route_basic_information'] = route('student.basic_information', $id);
        $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

        $this->data['id'] = $id;

        $this->data['for_action_url'] = route('student.assign_student_courses', [$id,$program_student_id]);

        $this->data['program_details'] = route('student.program_details', $id);
        return view(theme_admin.'.user.assign_student_courses',$this->data);
      
    }

    public function export_criteria(Request $request)
    {
      $this->data['columns'] = [
        'user_name'             => 'Name',
        'identification_number' => 'Student ID',
        'email'                 => 'Email',
        'dob'                   => 'DOB',
        'mobile'                => 'Mobile',
        'department'            => 'Department',
        'program'               => 'Program',
        'term'                  => 'Term',
        'semester'              => 'Semester',
        'verification_status'   => 'Verification Status',
        'profile_status'        => 'Profile Status'
      ];
      $formHtml = view(theme_admin.'.user.export_criteria', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('student.export')]);
    }

    public function export(Request $request)
    {
      $file_name="student_report_".time().".xls";
      ob_end_clean();
      ob_start();
      return Excel::download(new StudentReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
    }

    public function delete_course(Request $request, $id)
    {
      if($request->ajax()) {
        DB::beginTransaction();
        try {
            $data = CourseStudentModel::findOrFail($id);
            $data->delete();
            ActivityLog::create_activity_log('delete', 'Course Student', $id);
            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'Course'])]);
        }   
        catch(Exception $e) {   
            DB::rollback(); 
            return back();
        }
      }
    }

    public function ChangePassword($password_string = null)
    {      
      if($password_string)
      {
        return $password = Hash::make($password_string);
      }
      else
      {
        return $password = Hash::make('Test@123');
      }
    } 

// ========== Student Change Acadmic Information =================

  public function ChangeAcadmicInfo(Request $request, $id)
  {
      $user = User::find($id);
      if (!$user) {
          return redirect()->back()->with('error', 'User not found.');
      }

    if ($request->ajax()) {
        $termId = $request->get('term_id') ?? $request->input('term_id');
        $universityProgramId = $request->get('university_program_id') ?? $request->input('university_program_id');
        $programId = $request->get('program_id') ?? $request->input('program_id');
        $sectionId = $request->get('section_id') ?? null;
        $userId = $request->get('user_id') ?? $id;

        // ✅ Check required params
        $missingParams = [];
        if (empty($termId)) $missingParams[] = 'term_id';
        if (empty($universityProgramId)) $missingParams[] = 'university_program_id';
        if (empty($programId)) $missingParams[] = 'program_id';

        if (!empty($missingParams)) {
            return response()->json([
                'success' => false,
                'message' => 'Missing required parameters: ' . implode(', ', $missingParams),
                'data'    => []
            ], 422);
        }

      try {
          // ✅ Check if section_id is available
          $sectionId = $request->get('section_id') ?? $request->input('section_id');

          if (!empty($sectionId)) {
              // Fetch courses for a specific section
              $filteredCourses = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc')
                  ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
                  ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'upc.mst_courses_id')
                  ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
                  ->join('adm_tran_course_student as cs', function($join) use ($userId) {
                      $join->on('cs.course_id', '=', 'c.id')
                          ->where('cs.user_id', '=', $userId);
                  })
                  ->leftJoin('adm_mst_section as section', 'section.section_id', '=', 'cs.section_id')
                  ->select(
                      'c.id as course_id',
                      'c.title as course_name',
                      'c.course_code',
                      'mc.course_name as mst_course_name',
                      'up.name as university_program_name',
                      'section.name as section_name'
                  )
                  ->where('up.university_program_id', $universityProgramId)
                  ->where('c.term_id', $termId)
                  ->where('cs.section_id', $sectionId)
                  ->where('upc.is_active', 'y')
                  ->where('mc.is_active', 'y')
                  ->where('c.is_active', 'y')
                  ->where('up.is_active', 'y')
                  ->where('cs.is_active', 'y')
                  ->distinct()
                  ->orderBy('c.title')
                  ->get();

              $courses = $filteredCourses;
          } else {
              // Fetch courses without section
              $availableCourses = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc')
                  ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
                  ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'upc.mst_courses_id')
                  ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
                  ->leftJoin('adm_tran_course_student as cs', function($join) use ($userId, $termId) {
                      $join->on('cs.course_id', '=', 'c.id')
                          ->where('cs.user_id', '=', $userId)
                          ->where('cs.term_id', '=', $termId);
                  })
                  ->select(
                      'c.id as course_id',
                      'c.title as course_name',
                      'c.course_code',
                      'mc.mst_courses_id',
                      'mc.course_name as mst_course_name',
                      'up.name as university_program_name',
                      'upc.is_mandatory',
                      'upc.is_active as course_active',
                      DB::raw('CASE WHEN cs.course_id IS NOT NULL THEN 1 ELSE 0 END as is_enrolled')
                  )
                  ->where('up.university_program_id', $universityProgramId)
                  ->where('c.term_id', $termId)
                  ->where('upc.is_active', 'y')
                  ->where('mc.is_active', 'y')
                  ->where('c.is_active', 'y')
                  ->where('up.is_active', 'y')
                  ->distinct()
                  ->orderBy('c.title')
                  ->get();

              $courses = $availableCourses;
          }

          // ✅ Handle empty courses
          if ($courses->isEmpty()) {
              return response()->json([
                  'success' => false,
                  'message' => 'No courses found for the given parameters.',
                  'data'    => []
              ]);
          }

          // ✅ Prepare response
          $data = [];
          $serial = 1;
          foreach ($courses as $course) {
              $data[] = [
                  'serial'                 => $serial++,
                  'course_name'            => $course->course_name,
                  'course_code'            => $course->course_code ?? '',
                  'mst_course_name'        => $course->mst_course_name ?? '',
                  'is_enrolled'            => isset($course->is_enrolled) ? (bool) $course->is_enrolled : true,
                  'course_id'              => $course->course_id,
                  'is_mandatory'           => $course->is_mandatory ?? null,
                  'university_program_name'=> $course->university_program_name,
                  'section_name'           => $course->section_name ?? null,
              ];
          }

          return response()->json([
              'success' => true,
              'message' => count($data) . ' course(s) found.',
              'data'    => $data
          ]);

      } catch (\Exception $e) {
          return response()->json([
              'success' => false,
              'message' => 'Database query failed: ' . $e->getMessage(),
              'data'    => []
          ], 500);
      }
    }


      $this->data['row'] = $user;

      $program_students = ProgramStudentModel::where('user_id', $id)
          ->where('adm_tran_program_student.is_active', 'y')
          ->leftJoin('adm_mst_section as section', 'section.section_id', '=', 'adm_tran_program_student.section_id')
          ->select('adm_tran_program_student.*', 'section.name as section_name')
          ->get();

      $this->data['program_students'] = $program_students;

      if ($program_students->isEmpty()) {
          $this->data['course_data'] = [];
          $this->data['result'] = [];
      } else {
          $course_students = CourseStudentModel::join('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', '=', 'adm_tran_course_student.user_id')
                      ->on('ps.term_id', '=', 'adm_tran_course_student.term_id');
              })
              ->where('adm_tran_course_student.user_id', $id)
              ->select('adm_tran_course_student.*', 'ps.program_student_id')
              ->get();

          $course_ids = $course_students->pluck('course_id')->toArray();
          $courses = Course::whereIn('id', $course_ids)->get()->keyBy('id');

          $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
              ->join('adm_trn_term as term','term.term_id','=','courses.term_id')
              ->join('adm_mst_courses as mc','mc.mst_courses_id','=','courses.mst_courses_id')
              ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','=','mc.mst_courses_id')
              ->join('adm_mst_university_program_course_semester as upcs','upcs.university_program_course_id','=','upc.university_program_course_id')
              ->join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')
              ->join('adm_tran_program_student as ps', function($join){
                  $join->on('ps.user_id','atcs.user_id')
                      ->on('atcs.term_id','atcs.term_id')
                      ->on('program.university_program_id','ps.university_program_id')
                      ->on('ps.program_id','upcs.program_id');
              })
              ->select(
                  'courses.id as courses_id',
                  'courses.mst_courses_id',
                  'courses.title as course',
                  'term.term_id',
                  'term.term_name as term',
                  'program.university_program_id',
                  'program.name as program'
              )
              ->where('atcs.user_id', $id)
              ->where('atcs.client_id', Auth::user()->client_id)
              ->where('term.is_active', 'y')
              ->get()
              ->keyBy('courses_id');

          $this->data['course_data'] = [];
          $this->data['result'] = [];

        foreach ($program_students as $program_student) {
            $filteredCourses = UniversityProgramCourseModel::from('adm_mst_university_program_course as upc')
                ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
                ->join('adm_mst_courses as mc', 'mc.mst_courses_id', '=', 'upc.mst_courses_id')
                ->join('courses as c', 'c.mst_courses_id', '=', 'mc.mst_courses_id')
                ->join('adm_tran_course_student as cs', function($join) use ($id) {
                    $join->on('cs.course_id', '=', 'c.id')
                        ->where('cs.user_id', '=', $id);
                })
                ->leftJoin('adm_mst_section as section', 'section.section_id', '=', 'cs.section_id')
                ->select(
                    'c.id as course_id',
                    'c.title as course_name',
                    'c.course_code',
                    'mc.course_name as mst_course_name',
                    'up.name as university_program_name',
                    'section.name as section_name'
                )
                ->where('up.university_program_id', $program_student->university_program_id)
                ->where('c.term_id', $program_student->term_id)
                ->where('cs.section_id', $program_student->section_id)
                ->where('upc.is_active', 'y')
                ->where('mc.is_active', 'y')
                ->where('c.is_active', 'y')
                ->where('up.is_active', 'y')
                ->where('cs.is_active', 'y')
                ->where('cs.user_id', $id)
                ->distinct()
                ->orderBy('c.title')
                ->get();

            $ps_id = $program_student->program_student_id;

            foreach ($filteredCourses as $course) {
                $this->data['course_data'][$ps_id][] = [
                    'title' => $course->course_name,
                    'course_code'    => $course->course_code ?? '',
                    'section_name' => $course->section_name ?? 'N/A',
                    'program_name' => $course->university_program_name ?? 'N/A',
                    'is_enrolled' => true
                ];

                $this->data['result'][$ps_id][] = (object)[
                    'title' => $course->course_name,
                    'course_code'    => $course->course_code ?? '',
                    'section_name' => $course->section_name ?? 'N/A',
                    'program_name' => $course->university_program_name ?? 'N/A',
                    'is_enrolled' => true
                ];
            }
        }
      }

      $this->data['programs'] = UniversityProgramModel::where('client_id', Auth::user()->client_id)
          ->where('is_active','y')
          ->orderBy('name')
          ->get();

      $this->data['sections'] = SectionModel::where('client_id', Auth::user()->client_id)
          ->where('is_active','y')
          ->orderBy('name')
          ->get();

      $this->data['term_list'] = Terms::where('client_id', Auth::user()->client_id)
          ->where('is_active','y')
          ->get();

      $this->data['semester'] = ProgramModel::getClientProgram();
      $this->data['title'] = $user->full_name;
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['route_list'] = route('student.index');
      $this->data['route_change_academic_info'] = route('student.ChangeAcadmicInfo', $id);

      return view(theme_admin.'.user.student_change_info', $this->data);
  }

  // public function UpdateAcadmicInfo(Request $request)
  // {
  //     $programStudentId = $request->input('program_student_id'); 
  //     $termId = $request->input('term_id');
  //     $universityProgramId = $request->input('university_program_id');
  //     $programId = $request->input('program_id');
  //     $sectionId = $request->input('section_id');
  //     $courseIds = $request->input('courses', []);

  //     // Ensure $courseIds is always an array
  //     if (is_string($courseIds)) {
  //         $courseIds = explode(',', $courseIds);
  //     }
  //     $courseIds = is_array($courseIds) ? $courseIds : [];

  //     // Validation
  //     $validator = Validator::make($request->all(), [
  //         'program_student_id' => 'required|integer',
  //         'term_id' => 'required|integer',
  //         'university_program_id' => 'required|integer',
  //         'program_id' => 'required|integer',
  //         'section_id' => 'required|integer',
  //     ]);

  //     if ($validator->fails()) {
  //         return response()->json([
  //             'success' => false,
  //             'message' => 'Validation failed.',
  //             'errors'  => $validator->errors()
  //         ], 422);
  //     }

  //     $currentUserId = Auth::id(); // for created_by / updated_by

  //     DB::beginTransaction();
  //     try {
  //         // Fetch program student
  //         $programStudent = DB::table('adm_tran_program_student as ps')
  //             ->where('ps.program_student_id', $programStudentId)
  //             ->first();

  //         if (!$programStudent) {
  //             DB::rollBack();
  //             return response()->json([
  //                 'success' => false,
  //                 'message' => 'Program student record not found.'
  //             ], 404);
  //         }

  //         // Get the user's full name and ID
  //         $user = DB::table('users')->where('id', $programStudent->user_id)->first();
  //         $userFullName = $user ? $user->full_name : 'N/A';
  //         $userId = $programStudent->user_id;

  //         $messages = [];
  //         $allDataExist = true;

  //         // 🔹 Fetch academic_struct_id(s) based on user role
  //         $academicStructs = DB::table('adm_trn_academic_structure_user_role as ur')
  //             ->join('adm_tran_academic_struct as ac', 'ur.academic_struct_id', '=', 'ac.academic_struct_id')
  //             ->where('ur.user_id', $userId)
  //             ->where('ur.status', 'y')
  //             ->select('ur.academic_struct_id', 'ur.role_id', 'ac.name as academic_name')
  //             ->get();

  //         $academicStructIds = $academicStructs->pluck('academic_struct_id')->toArray();
  //         $primaryAcademicStructId = $academicStructIds[0] ?? null; // pick first if multiple

  //         if ($academicStructs->isEmpty()) {
  //             $messages[] = "No academic structure found for user {$userFullName}.";
  //         } else {
  //             $structNames = $academicStructs->pluck('academic_name')->join(', ');
  //             $messages[] = "Academic structure(s) for user {$userFullName}: {$structNames}.";
  //         }

  //         // 🔹 Check ProgramStudentModel
  //         $existingProgramStudent = DB::table('adm_tran_program_student')
  //             ->where('user_id', $userId)
  //             ->where('term_id', $termId)
  //             ->where('university_program_id', $universityProgramId)
  //             ->where('program_id', $programId)
  //             ->where('section_id', $sectionId)
  //             ->first();

  //         if ($existingProgramStudent) {
  //             $messages[] = "Program data already exists for student {$userFullName} in program ID {$programId}.";
  //         } else {
  //             $allDataExist = false;

  //             $existingProgramStudentPartial = DB::table('adm_tran_program_student')
  //                 ->where('user_id', $userId)
  //                 ->where('term_id', $termId)
  //                 ->where('university_program_id', $universityProgramId)
  //                 ->where('program_id', $programId)
  //                 ->first();

  //             if ($existingProgramStudentPartial) {
  //                 DB::table('adm_tran_program_student')
  //                     ->where('id', $existingProgramStudentPartial->id)
  //                     ->update([
  //                         'section_id' => $sectionId,
  //                         'academic_struct_id' => $primaryAcademicStructId,
  //                         'is_active' => 'y',
  //                         'updated_at' => now(),
  //                         'updated_by' => $currentUserId
  //                     ]);
  //                 $messages[] = "Program info updated successfully for student {$userFullName}.";
  //             } else {
  //                 DB::table('adm_tran_program_student')->insert([
  //                     'user_id' => $userId,
  //                     'term_id' => $termId,
  //                     'university_program_id' => $universityProgramId,
  //                     'program_id' => $programId,
  //                     'section_id' => $sectionId,
  //                     'academic_struct_id' => $primaryAcademicStructId,
  //                     'client_id' => Auth::user()->client_id,
  //                     'is_active' => 'y',
  //                     'created_at' => now(),
  //                     'updated_at' => now(),
  //                     'created_by' => $currentUserId,
  //                     'updated_by' => $currentUserId
  //                 ]);
  //                 $messages[] = "New program enrollment created for student {$userFullName}.";
  //             }
  //         }

  //         // 🔹 Check CourseStudentModel - FIXED: Added section_id
  //         $courseMessages = [];
  //         if (!empty($courseIds)) {
  //             foreach ($courseIds as $courseId) {
  //                 $existingCourse = DB::table('adm_tran_course_student')
  //                     ->where('user_id', $userId)
  //                     ->where('term_id', $termId)
  //                     ->where('course_id', $courseId)
  //                     ->first();

  //                 if ($existingCourse && $existingCourse->is_active === 'y') {
  //                     $courseMessages[] = "Course ID {$courseId} already assigned to student {$userFullName}.";
  //                 } else {
  //                     $allDataExist = false;
  //                     if ($existingCourse) {
  //                         // FIXED: Added section_id to update
  //                         DB::table('adm_tran_course_student')
  //                             ->where('id', $existingCourse->id)
  //                             ->update([
  //                                 'section_id' => $sectionId, // 🔹 ADDED
  //                                 'is_active' => 'y',
  //                                 'updated_at' => now(),
  //                                 'updated_by' => $currentUserId
  //                             ]);
  //                         $courseMessages[] = "Course ID {$courseId} reactivated for student {$userFullName}.";
  //                     } else {
  //                         // FIXED: Added section_id to insert
  //                         DB::table('adm_tran_course_student')->insert([
  //                             'user_id' => $userId,
  //                             'course_id' => $courseId,
  //                             'term_id' => $termId,
  //                             'section_id' => $sectionId, // 🔹 ADDED
  //                             'client_id' => Auth::user()->client_id,
  //                             'is_active' => 'y',
  //                             'university_program_id' => $universityProgramId,
  //                             'created_at' => now(),
  //                             'updated_at' => now(),
  //                             'created_by' => $currentUserId,
  //                             'updated_by' => $currentUserId
  //                         ]);
  //                         $courseMessages[] = "Course ID {$courseId} assigned to student {$userFullName}.";
  //                     }
  //                 }
  //             }
  //         } else {
  //             // No courses selected → deactivate all
  //             $deactivatedCount = DB::table('adm_tran_course_student')
  //                 ->where('user_id', $userId)
  //                 ->where('term_id', $termId)
  //                 ->where('is_active', 'y')
  //                 ->update([
  //                     'is_active' => 'n',
  //                     'updated_at' => now(),
  //                     'updated_by' => $currentUserId
  //                 ]);
  //             if ($deactivatedCount > 0) {
  //                 $allDataExist = false;
  //                 $courseMessages[] = "{$deactivatedCount} course(s) deactivated for student {$userFullName}.";
  //             }
  //         }

  //         if (!empty($courseMessages)) {
  //             $messages[] = 'Course enrollments: ' . implode(', ', $courseMessages);
  //         }

  //         DB::commit();

  //         return response()->json([
  //             'success' => true,
  //             'message' => $allDataExist ? "All program and course data already exist for student {$userFullName}." : 'Academic information updated successfully.',
  //             'details' => $messages,
  //             'academic_struct_ids' => $academicStructIds
  //         ]);

  //     } catch (\Exception $e) {
  //         DB::rollBack();
  //         return response()->json([
  //             'success' => false,
  //             'message' => 'Update failed: ' . $e->getMessage()
  //         ], 500);
  //     }
  // }

  public function UpdateAcadmicInfo(Request $request)
  {
      // Cast inputs to integers only if they have values, otherwise keep as null
      $programStudentId = $request->filled('program_student_id') ? (int)$request->input('program_student_id') : null;
      $userId = $request->filled('user_id') ? (int)$request->input('user_id') : null;
      $termId = $request->filled('term_id') ? (int)$request->input('term_id') : null;
      $universityProgramId = $request->filled('university_program_id') ? (int)$request->input('university_program_id') : null;
      $programId = $request->filled('program_id') ? (int)$request->input('program_id') : null;
      $sectionId = $request->filled('section_id') ? (int)$request->input('section_id') : null;
      $courseIds = $request->input('courses', []);

      // Ensure $courseIds is always an array
      if (is_string($courseIds)) {
          $courseIds = explode(',', $courseIds);
      }
      $courseIds = is_array($courseIds) ? $courseIds : [];

      // Validation rules
      $validationRules = [
          'term_id' => 'required|integer',
          'university_program_id' => 'required|integer', 
          'program_id' => 'required|integer',
      ];

      // Check if at least one ID is provided
      if (!$userId && !$programStudentId) {
          return response()->json([
              'success' => false,
              'message' => 'Either user_id or program_student_id must be provided.'
          ], 422);
      }

      $validator = Validator::make($request->all(), $validationRules);

      if ($validator->fails()) {
          return response()->json([
              'success' => false,
              'message' => 'Validation failed.',
              'errors' => $validator->errors()
          ], 422);
      }

      try {
          // Get authenticated user information
          $currentUser = Auth::user();
          $currentUserId = $currentUser->id;
          $clientId = $currentUser->client_id;

          // Prepare data for model
          $data = [
              'term_id' => $termId,
              'university_program_id' => $universityProgramId,
              'program_id' => $programId,
              'section_id' => $sectionId,
              'courses' => $courseIds
          ];

          // Add the available ID
          if ($userId !== null) {
              $data['user_id'] = $userId;
          }
          if ($programStudentId !== null) {
              $data['program_student_id'] = $programStudentId;
          }

          // Call model method with authenticated user info
          $result = ChangeAcadmicInfoModel::updateAcademicInfo($data, $currentUserId, $clientId);

          // Return response based on result
          if ($result['success']) {
              return response()->json($result);
          } else {
              return response()->json($result, 500);
          }

      } catch (\Exception $e) {
          return response()->json([
              'success' => false,
              'message' => 'Update failed: ' . $e->getMessage()
          ], 500);
      }
  }

  public function DeleteAcademicInfo(Request $request)
  {
      try {
          // Get authenticated user information
          $currentUserId = Auth::id();

          // Pass all raw request data to model - let model handle everything
          $result = ChangeAcadmicInfoModel::deleteAcademicInfo($request->all(), $currentUserId);

          // Always return model response with appropriate HTTP status
          $httpStatus = $result['success'] ? 200 : ($result['http_status'] ?? 500);
          
          return response()->json($result, $httpStatus);

      } catch (\Exception $e) {
          // Even exceptions should go through model for consistent response format
          return response()->json([
              'success' => false,
              'error' => 'System error: ' . $e->getMessage()
          ], 500);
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
            $btn.= '<a href="'.route('student.bulkimport.bulkedit_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
      $this->data['page'] = 'student';
      $this->data['route_list'] = route('student.bulkimport.showimportdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      $this->data['bulk_import_header_id'] = $id;
      return view(theme_admin.'.bulk_import.showuploadedData',$this->data);
    }
  }

  public function bulkEdit_student(Request $request ,$id )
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
        $insertData['c12'] = $request->c12;
        $insertData['c13'] = $request->c13;
        $insertData['c14'] = $request->c14;
        $insertData['c15'] = $request->c15;
        $insertData['c16'] = $request->c16;
      

      
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');

        //dd($insertData);

        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        


        if($isUpdate)
        {
          DB::commit();          
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');



          $import_header_data = BulkImportHeader::where('bulk_import_header_id',$user->bulk_import_header_id)->first();
          $slug = $import_header_data->module_name;
          $rand_number_is_unique = rand();
          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$id)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number_is_unique]);
          $is_unique_check = BulkImportDetailsModel::isUniqueCheck($slug,$rand_number_is_unique);
          $relevent_data_check = BulkImportDetailsModel::releventDataCheck($slug,$rand_number_is_unique);
          


          return redirect()->route('student.bulkimport.showimportdata', ['student', $user->bulk_import_header_id]);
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
      $client_id = Auth::User()->client_id;

      /*Select Program*/
      $this->data['program'] = UniversityProgramModel::from('adm_mst_university_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',$client_id)
       // ->where('t1.program_id',$program_id)
        ->get();

     /*Select Tearm*/

      $this->data['term'] = Terms::from('adm_trn_term as t1')
      ->select('t1.term_name')
      ->where('t1.client_id',$client_id)
      ->where('t1.is_active','y')
      ->get();

      $this->data['row'] = BulkImportDetailsModel::where('bulk_import_details_id',$id)
      ->first();
     //dd($this->data['term']);


      $this->data['semesters'] = ProgramModel::getClientProgram();
      $this->data['sections'] = SectionModel::getClientSection();


      $this->data['breadcrumbs'] = BulkImportHeader::where('bulk_import_header_id',$this->data['row']->bulk_import_header_id)
        ->first();

      $this->data['title'] = $this->data['row']->c1;
      $this->data['page'] = 'student';
      $this->data['parent_title'] = __('adminstaticword.Student');
      $this->data['route_list'] = route('bulkimport.showimportdata', ['type' => 'student', 'id' => $this->data['row']->bulk_import_header_id]);      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
      return view(theme_admin.'.bulk_import.form_student',$this->data);
      //return view('admin.user.edit',$this->data);
    }
  }

}