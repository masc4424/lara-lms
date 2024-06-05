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
use App\UserSemesterModel;

use App\Terms;
use DataTables;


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

    if ($request->ajax()) {
      try
      {
        sleep(1);
        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
        ->join('adm_tran_program_student as ps','ps.user_id','users.id')


        ->join('roles as r','r.id','mhr.role_id')
        ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')

        ->where('users.user_type','s')->where('users.client_id',Auth::User()->client_id)
        ->where('users.is_deleted','n');
        if(Auth::User()->access_to_academic_struct_id)
        {
          $users = $users->whereIn('ps.academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id));
        }

        if($request->mobile_no)
        {
        $users =$users->where('users.mobile','like','%'.$request->mobile_no.'%');
        }
        if($request->email)
        {
        $users =$users->where('users.email','like','%'.$request->email.'%');
        }
        if($request->role)
        {
        $users =$users->where('r.id',$request->role);
        } 
        if($request->status!='')
        {
          $users =$users->where('users.status',$request->status);
        }
        $users = $users->select('users.*')
        ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
        ->groupBy('users.id');
       
        return DataTables::of($users)
          ->addIndexColumn()
          ->addColumn('full_name', function($row){
            return '<a href="'.route('student.profile',$row->id).'">'.$row->full_name.'</a>';
          })
          ->addColumn('email', function($row){
            return '<a href="'.route('student.profile',$row->id).'">'.$row->email.'</a>';
          })
          ->addColumn('dob', function($row){
            return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
          })
          ->addColumn('action', function($row){
            $btn = '';
            if(permissionCheck(['student_update','student_delete','All Permission'])) {
              $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                        if(permissionCheck(['student_update','All Permission'])) {
                          $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='1' ? "0" : "1").'">'.($row->status=='1' ? "Inactive" : "Active").'</a>';
                        }
                        if(permissionCheck(['student_update','All Permission']) && permissionCheck(['student_delete','All Permission'])) {
                          $btn.= '<div class="dropdown-divider"></div>';
                        }
                        if(permissionCheck(['student_delete','All Permission'])) {
                        $btn.= '<form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("student.delete",$row->id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }
              $btn.=    '</div>
                      </div>';
              }
              if(permissionCheck(['student_update','All Permission'])) {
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

      $this->data['route_change_status'] = route('adminteacher.change_status');
      $this->data['is_student'] = true;
      $this->data['required_role'] = false;

      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);


      return view(view_admin.'.user.index',$this->data);
  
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
      if(!permissionCheck(['student_create','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      if($request->isMethod('post')) {
        //dd($request);
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'email'=> 'required|email|unique:users',
          //'email'=> ['required',Rule::unique('users')->where('client_id',Auth::User()->client_id)],
          //'roll_no'=>'required|unique:adm_tran_program_student',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required',
          'program_id'=>'required',
          'term_id'=>'required'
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


          /*Check have any term*/




        
          if(Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->count() == 0)
          {
            $validator->after(function ($validator){
              $validator->errors()->add('Terms not exist', "Please create a terms..");
            });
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
            $insertData['role']=$request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
            $insertData['status'] = isset($request->status) ? 1 : 0; 
            $insertData['verified'] = isset($request->verified) ? 1 : 0;
            $insertData['detail'] = $request->detail;

            $insertData['detail'] = $request->detail;


            $data = User::create($insertData);
            $data->save();

            /*Generate student Id*/

            $lastStudentId = DB::table('adm_user_generate_id')->where('is_active','y')->first();

            $system_generte_id = $lastStudentId->student_id_prefix.''.str_pad($lastStudentId->last_student_id, 4, '0', STR_PAD_LEFT);
            DB::table('adm_user_generate_id')->where('is_active','y')->update(['last_student_id'=>$lastStudentId->last_student_id+1]);
            DB::table('adm_student')->insert(['system_generte_id'=>$system_generte_id,'user_id'=>$data->id]);

            $insertId = $data->id;
            //$role_array = $request->input('role');            
            /*Assign role*/
            ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
            /*Get Active term*/
            //dd(Auth::User()->client_id);
            $trans_id = Terms::where('is_active','y')->where('client_id',Auth::User()->client_id)
            ->where('is_admission','y')->first()->term_id;
    
            //dd($trans_id);
            /*insert data to student program*/
            $subinput = array(
              'university_program_id'  => $request->university_program_id,
              'user_id'     => $data->id,
              'term_id'=>$trans_id,
              'roll_no'=>$request->roll_no,
              'academic_struct_id'=> $request->academic_struct_id,
              'client_id'   => Auth::User()->client_id,
              'is_active'   => 'y',
              'created_by'  => Auth::User()->id
            );
            ProgramStudentModel::insert($subinput);
    
          
            $semester_term = array(
                'user_id'     => $data->id,
                'program_id'=>$request->program_id,
                'term_id'=>$request->term_id,
                'client_id'   => Auth::User()->client_id,
                'is_active'   => 'y',
                'created_by'  => Auth::User()->id
              );
              UserSemesterModel::insert($semester_term);
           
            /* Assign course to student */
            //CourseStudentModel::insertStudentCourse($data->id,$request->university_program_id,$trans_id);

            if($insertId)
            {
              DB::commit();

              $role_id = ModelHasRolesModel::where('model_id',$insertId)->first()->role_id;
              DB::select("update users set role=".$role_id." where id=".$data->id);

              DB::select("update `users` JOIN roles on users.role = roles.id set users.last_login_role = roles.name where users.id = ".$data->id);

              /*Insert into academic_structure_user_role*/
          
              $academic_stc_user_role_data['academic_struct_id'] = $request->academic_struct_id;
              $academic_stc_user_role_data['academic_group_id'] = $request->academic_group_id;
              $academic_stc_user_role_data['user_id'] = $insertId;
              $academic_stc_user_role_data['role_id'] = $role_id;
              $academic_stc_user_role_data['client_id'] = 0;
              $academic_stc_user_role_data['created_by'] = Auth::user()->id;

              $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
              $academic_stc_user_role->save();

              DB::select('call parent_to_child_account_structure('.$insertId.')');
         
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
        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,'y');
        $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses','courses.mst_courses_id','upc.mst_courses_id')
        ->Join('adm_trn_term as t','courses.term_id','t.term_id')
        ->where('t.is_admission','y')
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_university_program.is_active','y')
        ->select('adm_mst_university_program.*')
        ->groupBy('adm_mst_university_program.university_program_id')
        ->orderBy("adm_mst_university_program.name")
        ->get();


        $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Student');
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        $this->data['is_edit'] = "n";
        $this->data['gender_list'] = GenderModel::getClientGender();


        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['term_list'] = Terms::where(['client_id'=> Auth::User()->client_id])->where('is_active','y')->get();

        if(Auth::user()->user_type == "c"){
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        } else {
          $academic_struct_id = explode(',', Auth::user()->access_to_academic_struct_id);
          $this->data['academic_structure'] = AcademicStructModel::whereIn('academic_struct_id', $academic_struct_id)->where('is_active','y')->get();
        }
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
              }
              /*Get Active term*/
              //dd(Auth::User()->client_id);
              $trans_id = Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)
              ->first()->term_id;
      
              
              /*insert data to student program*/
              $subinput = array(
                'university_program_id'  => $request->university_program_id,
                'user_id'     => $data->id,
                'term_id'=>$trans_id,
                'roll_no'=>$request->roll_no,
                'client_id'   => Auth::User()->client_id,
                'is_active'   => 'y',
                'created_by'  => Auth::User()->id
              );
              ProgramStudentModel::insert($subinput);
      
            
      
              /* Assign course to student */
              //CourseStudentModel::insertStudentCourse($data->id,$request->university_program_id,$trans_id);
              if($insertId)
              {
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
          $this->data['cities'] = City::all();
          $this->data['states'] = State::all();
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
          return view(view_admin.'.user.form',$this->data);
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
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'email'=>'required',
          // 'roll_no'=> [ 
          //   'required',
          //   Rule::unique('adm_tran_program_student')->ignore($id, 'user_id')
          // ],
          'university_program_id'=>'required',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required',
          'program_id'=>'required',
          'term_id'=>'required'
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
          $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
          $insertData['client_id'] = Auth::user()->client_id;
          $insertData['status'] = isset($request->status) ? 1 : 0;
          $insertData['verified'] = isset($request->verified) ? 1 : 0;
          $insertData['detail'] = $request->detail;
          //$insertData['role']= $request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;
          //$role_array = $request->input('role');
          /*Assign role*/
          /*
          ModelHasRolesModel::where('model_id',$insertId)->delete();
          if($request->input('role'))
          {
            ModelHasRolesModel::insert(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);
          }
          */

          if($request->file('user_img')) {
            $file = $request->file('user_img');
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename = time().'.'.$extension;
            // File upload location
            $location = AWS_PATH.'/profile_img/';
            // Upload file
            $file->move($location,$filename);
            // Remove if file exist
            if(!empty($user->user_img)){
              if(file_exists(AWS_PATH.'/profile_img/'.$user->user_img)){
                  unlink(AWS_PATH.'/profile_img/'.$user->user_img);
              }
            }
            //Update DB Data
            $update_data = array(
              'user_img' => $filename,
              'updated_by' => Auth::user()->id
            );
            //Update Query
            $user->where('id',$id)->update($update_data);
          }

          $term_id = Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)
              ->first()->term_id;

          $program_students = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
          if($request->university_program_id != $request->hidden_university_program_id)
          {
            ProgramStudentModel::where('university_program_id',$request->hidden_university_program_id)->where('user_id',$id)->delete();
            $subinput = array(
            'university_program_id'  => $request->university_program_id,
            'term_id'=>  $term_id,
            'user_id'     => $id,
            'roll_no'=> $request->roll_no,
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'created_by'  => Auth::User()->id
            );
            ProgramStudentModel::insert($subinput);
            $activeSessionid = SessionModel::where('is_active_admission_session','y')->first()->session_id;
            //CourseStudentModel::where()->where()->delete();
           /* if($request->hidden_university_program_id)
            {
              CourseStudentModel::deleteStudentCourse($id,$request->hidden_university_program_id,$activeSessionid);
            }
            CourseStudentModel::insertStudentCourse($id,$request->university_program_id,$activeSessionid);*/
          }

          else
          {
            ProgramStudentModel::where('university_program_id',$request->hidden_university_program_id)->where('user_id',$id)->update(['roll_no'=>$request->roll_no]);
          }

              
              
              $count_user_semester = UserSemesterModel::where(['user_id'=> $id])->where(['client_id'=> Auth::User()->client_id])->count();

            if(isset($count_user_semester) && $count_user_semester > 0)
            {
              $semester_term = array(
                'program_id'=>$request->program_id,
                'term_id'=>$request->term_id,
                'updated_by'  => Auth::User()->id
              );
              UserSemesterModel::where('user_id',$id)->update($semester_term);
            }
            else
            {
              $semester_term = array(
                'user_id'     => $id,
                'program_id'=>$request->program_id,
                'term_id'=>$request->term_id,
                'client_id'   => Auth::User()->client_id,
                'is_active'   => 'y',
                'created_by'  => Auth::User()->id
              );
              UserSemesterModel::insert($semester_term);
            }


          if($isUpdate||$employee_update)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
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
        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();
        //$this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,'y');
        $this->data['programs'] = UniversityProgramModel::join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses','courses.mst_courses_id','upc.mst_courses_id')
        ->Join('adm_trn_term as t','courses.term_id','t.term_id')
        ->where('t.is_admission','y')
        ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_university_program.is_active','y')
        ->select('adm_mst_university_program.*')
        ->groupBy('adm_mst_university_program.university_program_id')
        ->orderBy("adm_mst_university_program.name")
        ->get();

        $this->data['program_students'] = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->count() ? ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->first() : '';
        //dd($this->data['program_students']);
        $this->data['term_id'] = Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)->count() ? Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)
        ->first()->term_id : null;
        $this->data['row'] = $this->data['user'] = User::findorfail($id);
        $this->data['user_roles'] = array();

        $this->data['semester'] = ProgramModel::getClientProgram();
        $this->data['term_list'] = Terms::where(['client_id'=> Auth::User()->client_id])->where('is_active','y')->get();


         $this->data['user_semester_term'] = UserSemesterModel::where(['user_id'=> $id])->first();




        $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
        if($user_role)
        {
          $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
        }        
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        $this->data['is_edit'] = "y";
        $this->data['gender_list'] = GenderModel::getClientGender();
        return view(view_admin.'.user.form',$this->data);
        //return view('admin.student.edit',$this->data);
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
      if($request->isMethod('post')) {
        $user = User::where('id', $id)->first();
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'email'=>'required',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required'
        ];
        $validator = Validator::make($request->all(),$data, []);

        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['fname'] = $request->fname;
          $insertData['mname'] = $request->middle_name;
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
          $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
          $insertData['client_id'] = Auth::user()->client_id;
          //$insertData['status'] = isset($request->status) ? 1 : 0;
          //$insertData['verified'] = isset($request->verified) ? 1 : 0;
          $insertData['detail'] = $request->detail;
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;
          $role_array = $request->input('role');
          ModelHasRolesModel::where('model_id',$insertId)->where('role_id','!=',$user->role)->delete();
          if($request->input('role'))
          {
            foreach ($role_array as $key => $value) {
              /*Assign role*/
              ModelHasRolesModel::insert(['role_id'=>$value,'model_type'=>'App\User','model_id'=>$insertId]);
            }
          }

          if($request->file('user_img')) {
            $file = $request->file('user_img');
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename = time().'.'.$extension;
            // File upload location
            $location = AWS_PATH.'/profile_img/';
            // Upload file
            $file->move($location,$filename);
            // Remove if file exist
            if(!empty($user->user_img)){
              if(file_exists(AWS_PATH.'/profile_img/'.$user->user_img)){
                  unlink(AWS_PATH.'/profile_img/'.$user->user_img);
              }
            }
            //Update DB Data
            $update_data = array(
              'user_img' => $filename,
              'updated_by' => Auth::user()->id
            );
            //Update Query
            $user->where('id',$id)->update($update_data);
          }
          $program_students = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
          if($request->university_program_id != $request->hidden_university_program_id)
          {
            ProgramStudentModel::where('university_program_id',$request->hidden_university_program_id)->where('user_id',$id)->delete();
            $subinput = array(
            'university_program_id'  => $request->university_program_id,
            'user_id'     => $id,
            'roll_no'=>$request->roll_no,
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'created_by'  => Auth::User()->id
            );
            ProgramStudentModel::insert($subinput);
            $activeSessionid = SessionModel::where('is_active_admission_session','y')->first()->session_id;
            //CourseStudentModel::where()->where()->delete();
            if($request->hidden_university_program_id)
            {
              CourseStudentModel::deleteStudentCourse($id,$request->hidden_university_program_id,$activeSessionid);
            }
            CourseStudentModel::insertStudentCourse($id,$request->university_program_id,$activeSessionid);
          }

          else
          {
            ProgramStudentModel::where('university_program_id',$request->hidden_university_program_id)->where('user_id',$id)->update(['roll_no'=>$request->roll_no]);
          }


          // if($request->batch_id != $request->hidden_batch_id)
          // {

          //   BatchAllowedUsers::where('batch_id',$request->batch_id)->where('user_id',$id)->delete();

          //   $subinput = array(
          //   'batch_id'  => $request->batch_id,
          //   'user_id'     => $id,
          //   'client_id'   => Auth::User()->client_id,
          //   'is_active'   => 'y',
          //   'created_by'  => Auth::User()->id
          //   );
          //   BatchAllowedUsers::insert($subinput);
          // }

          if($isUpdate||$employee_update)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Student')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$user->full_name]));
            return redirect()->route('student.profile', $id);
            // Session::flash('success', trans('flash.AddedSuccessfully'));
            // return redirect()->route('student.assigned_program',$id);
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
        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);
        $this->data['programs'] = UniversityProgramModel::where('client_id', '=' , Auth::User()->client_id)->orderBy("name")->get();
        $this->data['program_students'] = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->count() ? ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->first() : '';
        $this->data['row'] = $this->data['user'] = User::findorfail($id);
        $this->data['user_roles'] = array();
        $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
        if($user_role)
        {
          $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
        }        
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_delete'] = route('student.delete', $id);
        $this->data['route_security'] = route('student.security', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        $this->data['is_teacher'] = true;
        $this->data['ajaxUrlAccountRole'] = route('user.assignedRoleAjax', $id);
        $this->data['account_role_url'] = route('user.assignNewRole', $id);
        $this->data['gender_list'] = GenderModel::getClientGender();
        return view(view_admin.'.user.profile',$this->data);
        //return view('admin.student.edit',$this->data);
      }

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
            DB::commit();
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
        $this->data['row'] = User::findorfail($id);
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        return view(view_admin.'.user.security',$this->data);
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
        return response()->json(['error' => trans('flash.NoPermission')]);
      }
      DB::beginTransaction();
      try {
        $data = User::findOrFail($request->id);
        if ($data->user_img != null)
        { 
          if(file_exists(AWS_PATH.'/profile_img/'.$data->user_img)){
            unlink(AWS_PATH.'/profile_img/'.$data->user_img);
          }
        }
        $data->user_img = NULL;
        $data->is_deleted = 'y';
        $data->save();
        DB::commit();
        return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Student')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>$data->full_name])]);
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
            CourseStudentModel::insert($subinput);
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



        $program_courses = Course::join('adm_tran_course_student as atcs','courses.id','=','atcs.course_id')
                        
                          ->Join('adm_trn_term as term','term.term_id','=','courses.term_id')
                          
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','mc.mst_courses_id')


                          ->Join('adm_mst_university_program as program','program.university_program_id','=','upc.university_program_id')

                         ->select('courses.id as courses_id','courses.title as course','term.term_id','term.term_name as term','program.university_program_id','program.name as program')
                         ->where('atcs.user_id', '=' , $id)
                         ->where('atcs.client_id', '=' , Auth::User()->client_id)
                         //->groupBy('courses.id')
                         ->get();
                         //->toSql();
        $data = $program_courses;


        $this->data['data'] = array();


        foreach($data as $key=>$value)
        {

          $this->data['data'][$value->term][$value->program][]=$value->course;


        }




        $this->data['row'] = User::findorfail($id);
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('student.index');
        $this->data['route_profile'] = route('student.profile', $id);
        $this->data['course_details'] = route('student.course_details', $id);
        $this->data['route_security'] = route('student.security', $id);
        $this->data['is_student'] = true;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        return view(view_admin.'.user.course_details',$this->data);
      
    }


    public function procedurePasswordChange(Request $request,$lock_id=null)
    {

      $list_data = DB::table('users')->where('bulk_data_transfer_lock',$lock_id)->get();

      DB::beginTransaction();
      try {

        foreach($list_data as $key=>$value)
        {

          //$password = str_replace('-','',$request->dob);


          $password =  Hash::make(str_replace('-','',Carbon::createFromFormat('Y-m-d',$value->dob)->format('d-m-Y')));

          //print_r(Carbon::createFromFormat('Y-m-d',$value->dob)->format('d-m-Y'));

          //print_r($password);

          DB::commit();


          User::where('id',$value->id)->update(['password'=>$password]);
          //dd($value->email);
        }

        DB::commit();

        //dd(123);
        return back();
      }
      catch(Exception $e) {
        dd($e);
        DB::rollback(); 
        return back();
      }

    
    }

}
