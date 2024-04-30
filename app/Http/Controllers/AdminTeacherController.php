<?php

namespace App\Http\Controllers;

use App\User;
use App\Allstate;
use App\Allcity;
use App\Allcountry;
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
use Carbon\Carbon;
use DataTables;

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
  

      if(!permissionCheck(['adminteacher.index','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }



      if ($request->ajax()) {

        try
        {
          sleep(1);



        $users = User::join('model_has_roles as mhr','mhr.model_id','users.id')
                      ->join('roles as r','r.id','mhr.role_id')

                      ->join('adm_trn_academic_structure_user_role as asur','asur.user_id','users.id')

                      ->leftJoin('adm_trn_client_role as cr','cr.client_role_id','r.client_role_id')
                      ->where('users.user_type','t')->where('users.client_id',Auth::User()->client_id)
                      ->where('users.is_deleted','n');

                      if(Auth::User()->access_to_academic_struct_id)
                      {
                        $users = $users->whereIn('asur.academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id));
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
                      //->selectRaw("r.name as role_name")
                      ->groupBy('users.id')
                        ->selectRaw("GROUP_CONCAT(if(r.system_create='y',r.name,cr.role_name) SEPARATOR ',') as role_name")
                      ->get();



        return DataTables::of($users)
                ->addIndexColumn()
                ->addColumn('full_name', function($row){
                  return '<a href="'.route('adminteacher.profile',$row->id).'">'.$row->full_name.'</a>';
                })
                ->addColumn('email', function($row){
                  return '<a href="'.route('adminteacher.profile',$row->id).'">'.$row->email.'</a>';
                })

                ->addColumn('dob', function($row){

                  return Carbon::createFromFormat('Y-m-d',$row->dob)->format('d-m-Y');
                
                })

                ->addColumn('action', function($row){
                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->status=='1' ? "0" : "1").'">'.($row->status=='1' ? "Inactive" : "Active").'</a>
                                <div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->name.'" action="'.route("adminteacher.delete",$row->id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>
                              </div>
                            </div>';
                    $btn.= '<a href="'.route('adminteacher.edit',$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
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
     
        if(!permissionCheck(['adminteacher.index','All Permission']))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }
        $this->data['title'] = __('adminstaticword.Teacher');
        $this->data['route_list'] = route('adminteacher.index');

        if(permissionCheck(['adminteacher.create','All Permission'])){
          $this->data['route_create'] = route('adminteacher.create');
        } else {
          $this->data['route_create'] = null;
        }
        
        if(permissionCheck(['bulkimport','All Permission'])){
          $this->data['bulk_import'] = true;
        } else {
          $this->data['bulk_import'] = false;
        }

        $this->data['route_change_status'] = route('adminteacher.change_status');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id);
        return view(view_admin.'.user.index',$this->data);
      }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

     public function create(Request $request)
     {
       if($request->isMethod('post')) {
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'gender' => 'required',
          //'employee_id'=>'required|unique:adm_trn_employee_details',
          'email'=>'required|email|unique:users',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required'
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
          $insertData['user_type'] = 't'; 
          $insertData['role']=$request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;
          $insertData['status'] = isset($request->status) ? 1 : 0; 
          $insertData['verified'] = isset($request->verified) ? 1 : 0;
          $insertData['detail'] = $request->detail;

          $insertData['last_login_auth_struct'] = $request->academic_struct_id;
          $insertData['academic_group_id'] = $request->academic_group_id;
          $insertData['academic_struct_id'] = $request->academic_struct_id;
          $insertData['availability'] = $request->availability;

          $data = User::create($insertData);
          $data->save();
          $insertId = $data->id;
          //$role_array = $request->input('role');
          /* Employee Details */
          // if($request->employee_id)
          // {
          //   $employeeData['employee_id']=$request->employee_id;
          //   $employeeData['availability']=$request->availability;
          //   $employeeData['user_id']=$insertId;
          //   $employeeData['created_by']= Auth::user()->id;
          //   $employee_insert = EmployeeDetailsModel::insertGetId($employeeData);
          // }
          $isRoleInitialize = ModelHasRolesModel::insertGetId(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]); 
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
            $academic_stc_user_role_data['client_id'] = Auth::user()->client_id;
            $academic_stc_user_role_data['created_by'] = Auth::user()->id;

            $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
            $academic_stc_user_role->save();

            DB::select('call parent_to_child_account_structure('.$insertId.')');
              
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
         $this->data['cities'] = City::all();
         $this->data['states'] = State::all();
         $this->data['countries'] = Country::all();
         $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
         $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Teacher');
         $this->data['parent_title'] = __('adminstaticword.Teacher');
         $this->data['route_list'] = route('adminteacher.index');
         $this->data['is_student'] = false;
         $this->data['required_role'] = false;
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
       

        $this->data['availability'] = ['Permanent','Contractual','Remuneration'];
         return view(view_admin.'.user.form',$this->data);
       }
       //return view('admin.user.adduser')->with(['cities' => $this->data['cities'], 'states' => $this->data['states'], 'countries' => $this->data['countries'],'role'=> $this->data['role']]);
     }

    /**
     * Display the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */


    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\User  $user
     * @return \Illuminate\Http\Response
     */
    public function edit(Request $request, $id)
    {
      
      if(!permissionCheck(['adminteacher.edit','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      if($request->isMethod('post')) {
        $user = User::where('id', $id)->first();
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          // 'employee_id'=> [ 
          //   'required',
          //   Rule::unique('adm_trn_employee_details')->ignore($id, 'user_id')
          // ],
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
          $insertData['availability'] = $request->availability;

          /*$insertData['last_login_auth_struct'] = $request->academic_struct_id;
          $insertData['academic_group_id'] = $request->academic_group_id;
          $insertData['academic_struct_id'] = $request->academic_struct_id;

          $insertData['role']=$request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('is_teacher_spacific','y')->orderBy('id','asc')->first()->id;*/
          
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;

          /* Employee Details */
          // $employeeData['employee_id']=$request->employee_id;
          // $employeeData['availability']=$request->availability;
          // $employeeData['updated_by']= Auth::user()->id;
          // $employee_update = EmployeeDetailsModel::where('user_id',$insertId)->update($employeeData);

          //$role_array = $request->input('role');

          /*ModelHasRolesModel::where('model_id',$insertId)->delete();

          $isRoleInitialize = ModelHasRolesModel::insertGetId(['role_id'=>$insertData['role'],'model_type'=>'App\User','model_id'=>$insertId]);*/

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
          if($isUpdate)
          {
            
            /*Insert into academic_structure_user_role*/
            /*$deleteData = AcademicStructureUserRoleModel::where(['academic_struct_id' => $request->academic_struct_id, 'user_id' => $insertId, 'role_id' => $request->input('role')])->delete();
            $academic_stc_user_role_data['academic_struct_id'] = $request->academic_struct_id;
            $academic_stc_user_role_data['academic_group_id'] = $request->academic_group_id;
            $academic_stc_user_role_data['user_id'] = $insertId;
            $academic_stc_user_role_data['role_id'] = $request->input('role');
            $academic_stc_user_role_data['client_id'] = Auth::user()->client_id;
            $academic_stc_user_role_data['updated_by'] = Auth::user()->id;

            $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
            $academic_stc_user_role->save();*/


            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Teacher')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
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
        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
        $this->data['row'] = User::findorfail($id);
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
        $this->data['availability'] = ['Permanent','Contractual','Remuneration'];
        $this->data['is_edit'] = "y";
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
    

      if($request->isMethod('post')) {
        $user = User::where('id', $id)->first();
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          //'employee_id'=>'required',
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
          $insertData['detail'] = $request->detail;
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;

          /* Employee Details */
          $employeeData['employee_id']=$request->employee_id;
          $employeeData['availability']=$request->availability;
          $employeeData['updated_by']= Auth::user()->id;
          //$employee_update = EmployeeDetailsModel::where('user_id',$insertId)->update($employeeData);
          ModelHasRolesModel::where('model_id',$insertId)->where('role_id','!=',$user->role)->delete();
          $role_array = $request->input('role');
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
          if($isUpdate||$employee_update)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Teacher')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$user->full_name]));
            return redirect()->route('adminteacher.profile', $id);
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
        $this->data['row'] = User::findorfail($id);
        $this->data['user_roles'] = array();
        $this->data['course_details']=null;
        $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
        if($user_role)
        {
          $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
        }        
        $this->data['employeeDetails'] = EmployeeDetailsModel::where('user_id',$id)->first();
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['route_list'] = route('adminteacher.index');
        $this->data['route_delete'] = route('adminteacher.delete', $id);
        $this->data['route_security'] = route('adminteacher.security', $id);
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        $this->data['ajaxUrlAccountRole'] = route('adminteacher.assignedRoleAjax', $id);
        $this->data['account_role_url'] = route('adminteacher.assignNewRole', $id);
        return view(view_admin.'.user.profile',$this->data);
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
        $this->data['row'] = User::findorfail($id);
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['route_list'] = route('adminteacher.index');
        $this->data['route_profile'] = route('adminteacher.profile', $id);
        $this->data['is_student'] = false;
        $this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        return view(view_admin.'.user.security',$this->data);
      }
    }

    /**
     * Change Status : Active / Inactive
     * @param Request
     * @return JSON [success]
     */
    public function change_status(Request $request)
    {
     
      if(!permissionCheck(['adminteacher.edit','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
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
      
      if(!permissionCheck(['adminteacher.delete','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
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
        return response()->json(['success' => trans('flash.Deleted',['module'=>__('adminstaticword.Teacher')]), 'success_details' => trans('flash.DeletedSuccessfully',['title'=>$data->full_name])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    } 
    // public function delete($id)
    // {

    //   if(!(Gate::check('All Permission') || Gate::check('adminteacher.delete')))
    //   {

    //     return redirect()->back()->withErrors(trans('flash.NoPermission'));
        
    //   }

    //   $user = User::find($id);

    //   if(config('app.demolock') == 0){

    //       if ($user->user_img != null)
    //       {
                  
    //           $image_file = @file_get_contents(public_path().'/images/user_img/'.$user->user_img);

    //           if($image_file)
    //           {
    //               unlink(public_path().'/images/user_img/'.$user->user_img);
    //           }
    //       }

    //       $value = $user->delete();
    //       Course::where('user_id', $id)->delete();
    //       Wishlist::where('user_id', $id)->delete();
    //       Cart::where('user_id', $id)->delete();
    //       Order::where('user_id', $id)->delete();
    //       ReviewRating::where('user_id', $id)->delete();
    //       Question::where('user_id', $id)->delete();
    //       Answer::where('ans_user_id', $id)->delete();
    //       Meeting::where('user_id', $id)->delete();
    //       BundleCourse::where('user_id', $id)->delete();
    //       BBL::where('instructor_id', $id)->delete();
    //       Instructor::where('user_id', $id)->delete();
    //       CourseProgress::where('user_id', $id)->delete();

    //       if($value)
    //       {
    //           session()->flash('delete',trans('flash.DeletedSuccessfully'));
    //           return redirect('user');
    //       }
    //   }
    //   else
    //   {
    //       return back()->with('delete',trans('flash.DemoCannotupdate'));
    //   }
    // }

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
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
			$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
			$formHtml = view(view_admin.'.user.role_assign_form', $this->data)->render();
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
          return DataTables::of($account_role)
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';
                            
                           $btn .= '<form class="form-delete-role" id="form_delete_'.$row->id.'" data-title="Role" action="'.route("adminteacher.deleteRole",$row->id).'" method="post">'.csrf_field().'<button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                            
                          $btn .= '</div>
                        </div>';

                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("adminteacher.assignedRoleUpdate",[$row->id, $row->user_id]).'" data-title="'.__('adminstaticword.Edit').' "><i class="text-primary ti ti-pencil"></i></a>';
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
            return \Response::json(['status' => 'false', 'error'=> trans('flash.error'), 'success_details'=> "Selected user already assigned to this user."]);
          } else {
            $data = AcademicStructureUserRoleModel::findOrFail($id);
            $input = array(
                'academic_group_id' 	=> $request->academic_group_id,
                'academic_struct_id' 	=> $request->academic_struct_id,
                'role_id' 	          => $request->role_id,
                'updated_by'					=> Auth::User()->id	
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
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,null,'y');
			$this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::User()->client_id, $this->data['row']->academic_group_id);
      
      //dd($this->data['role']);
			$formHtml = view(view_admin.'.user.role_assign_form', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('adminteacher.assignedRoleUpdate',[$id,$user_id])]);

		}
	}


  public function deleteRole(Request $request, $id)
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

    
}
