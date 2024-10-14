<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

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

use App\Helpers\ImageHelper;

class AdmissionProgramController extends Controller
{

  public function index(Request $request)
  { 

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    
    return view(view_student.'.admission_program.index');

  }
  public function create(Request $request)
    {
      //dd($request->all());
      // if(!permissionCheck(['student_create','All Permission'])) {
      //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      // }
      if($request->isMethod('post')) {
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'gender'=> 'required',
          'email'=> 'required|email|unique:users',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required',
          'identification_number' => 'required',
          'academic_struct_id' => 'required',
          'university_program_id' => 'required',
          'program_id'=>'required',
          'term_id'=>'required'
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
          $password = str_replace('-','',$request->dob);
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
          $insertData['password'] = Hash::make($password);
          //$insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
          $insertData['client_id'] = Auth::user()->client_id;
          $insertData['user_type'] = 's'; 
          $insertData['user_type_mobile'] = 's';
          $insertData['role']=$request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
          $insertData['status'] = 1; 
          $insertData['verified'] = 0;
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
          $term_id = Terms::where('is_active','y')->where('client_id',Auth::User()->client_id)->where('is_admission','y')->first()->term_id;
          /*insert data to student program*/
          $subinput = array(
            'university_program_id' =>  $request->university_program_id,
            'user_id'               =>  $data->id,
            'term_id'               =>  $term_id,
            'program_id'            =>  $request->program_id,
            'roll_no'               =>  $request->roll_no,
            'academic_struct_id'    =>  $request->academic_struct_id,
            'client_id'             =>  Auth::User()->client_id,
            'is_active'             =>  'y',
            'created_by'            =>  Auth::User()->id
          );
          ProgramStudentModel::insert($subinput);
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
            $academic_stc_user_role_data['academic_group_id'] = !empty($request->academic_group_id) ? $request->academic_group_id : NULL;
            $academic_stc_user_role_data['user_id'] = $insertId;
            $academic_stc_user_role_data['role_id'] = $role_id;
            $academic_stc_user_role_data['client_id'] = 0;
            $academic_stc_user_role_data['created_by'] = Auth::user()->id;

            $academic_stc_user_role = AcademicStructureUserRoleModel::create($academic_stc_user_role_data);
            $academic_stc_user_role->save();

            DB::select('call parent_to_child_account_structure('.$insertId.')');
            $mail_data = [
              'fname'     => $insertData['fname'],
              'email'     => $insertData['email'],
              'user_type' => 'student',
            ];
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
        $this->data['cities'] = City::all();
        $this->data['states'] = State::all();
        $this->data['countries'] = Country::all();
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id,null,'y');
        //dd($this->data['role']->toArray());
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
        $this->data['term_list'] = Terms::where('client_id',Auth::User()->client_id)->where('is_active','y')->where('is_admission','y')->get();
        if(Auth::user()->user_type == "c"){
          $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        } else {
          $academic_struct_id = explode(',', Auth::user()->access_to_academic_struct_id);
          $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
        }
        return view(view_admin.'.user.form',$this->data);
        //return view('admin.student.adduser',$this->data);
      }
  }

  public function edit(Request $request, $id)
    {
      // if(!permissionCheck(['student_update','All Permission'])) {
      //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      // }
      if($request->isMethod('post')) {
        $user = User::where('id', $id)->first();
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'gender'=> 'required',
          'mobile' => 'required|regex:/[0-9]{9}/',
          'dob'=>'required',
          'identification_number' => 'required',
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
          //$insertData['role']= $request->role ? $request->role : DB::table('roles')->where('client_id',Auth::User()->client_id)->where('student_specific','y')->orderBy('id','asc')->first()->id;
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;
          if($request->file('user_img')) {
            $file = $request->file('user_img');
            
            //Sync with AI
            $response = AiAttendanceModel::syncProfileImageToAI($id,$request->file('user_img'));

            $filename = ImageHelper::file_upload($file,'profile_img',$user->user_img);

            //Update DB Data
            $update_data = array(
              'user_img' => $filename,
              'user_img_sync_with_ai' => (isset($response['success']) && $response['success']) ? 'y' : 'n',
              'updated_by' => Auth::user()->id
            );
            //Update Query
            $user->where('id',$id)->update($update_data);
          }
          if($isUpdate)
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
        return view(view_admin.'.user.form',$this->data);
        //return view('admin.student.edit',$this->data);
      }

  }
}