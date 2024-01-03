<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;
use DataTables;
use App\RoleModel;
use App\City;
use App\State;
use App\Country;
use App\User;
use App\ModelHasRolesModel;
use App\EmployeeDetailsModel;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\ProgramModel;
use App\ProgramStudentModel;
use App\Terms;
use App\SessionModel;
use App\CourseStudentModel;

use App\Imports\Bulkimport;
use App\Bulkimportdetail;
use Maatwebsite\Excel\Facades\Excel;
 
class BulkImportContoller extends Controller
{
  public function index(Request $request) {
    return view(view_admin.'.bulk_import.index');
  }

  public function blukImportForm(Request $request, $slug) {
    if($slug == 'staff') {
      $this->data['required_role'] = true;
      $this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
			$formHtml = view(view_admin.'.bulk_import.import-form', $this->data)->render();
			return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','staff')]);
    }
    elseif($slug == 'teacher')
    {
      $this->data['required_role'] = true;
      $this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      $formHtml = view(view_admin.'.bulk_import.import-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','teacher')]);
    }
    elseif($slug == 'student')
    {
      $this->data['required_role'] = true;
      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      $this->data['programs'] = ProgramModel::join('courses','courses.program_id','adm_mst_program.program_id')
        ->Join('adm_trn_term as t','courses.term_id','t.term_id')
        ->where('t.is_admission','y')
        ->where('adm_mst_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_program.is_active','y')
        ->select('adm_mst_program.*')
        ->groupBy('adm_mst_program.program_id')
        ->orderBy("adm_mst_program.name")
        ->get();
      $formHtml = view(view_admin.'.bulk_import.import-form-student', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student')]);
    }
  }

  public function showimportfiles(Request $request, $slug)
  {
    if(!(Gate::check('All Permission') || Gate::check('user.index')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    /*if($slug == 'staff') 
    {*/
      
      
      $title=__('adminstaticword.ShowFiles'.$slug);

      if($request->ajax()) 
      {
        //dd(11);
        try 
        {
          sleep(1);

         
          $staff_results=$this->get_showfiles_record($slug);
          //dd($staff_results);
          return DataTables::of($staff_results)
                  ->addIndexColumn()

                  ->addColumn('created_at', function($row){
                    return date('d-M-Y',strtotime($row->created_at));
                  })

                  ->addColumn('action', function($row){

                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>
                                  <div class="dropdown-divider"></div>
                                  <form class="form-delete" id="form_delete_'.$row->bulk_import_header_id.'" data-title="aa" action="#" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>
                                </div>
                              </div>';
                              
                      return $btn;
                  })
                  ->rawColumns(['action','created_at'])
                  ->make(true);          
        }
        catch(Exception $e)
        {
          return null;
        }   
      }
      else
      { 
        if(!(Gate::check('All Permission') || Gate::check('user.index')))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        $this->data['title'] = $title;
        $this->data['route_list'] = route('bulkimport.showimportfiles',[$slug]);
       // dd($this->data);
        return view(view_admin.'.bulk_import.showFiles',$this->data);
      }
   // }
  }

  public function get_showfiles_record($module_name)
  {
    $rs=array();
    /*if($module_name == 'staff') 
    {*/
      $rs = DB::table('adm_tran_bulk_import_header as t1')
      ->join('users as t2','t1.created_by','=','t2.id')
      ->select('t1.bulk_import_header_id','t1.file_name','t2.full_name as created_by','t1.created_at','t1.status')
      ->where('t1.module_name',$module_name)
      ->get();
    //}

     return $rs;
  }

  public function showimportdata(Request $request,$slug)
  {
    if(!(Gate::check('All Permission') || Gate::check('user.index')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    if($request->ajax()) 
    {
        
        try 
        {
          //sleep(1);
          
          $rs = DB::table('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->join("adm_trn_bulk_import_validation_ind_status as t3","t3.bulk_import_details_id","=","t1.bulk_import_details_id")
          ->select('t1.bulk_import_details_id',DB::raw("CONCAT(t1.c1,' ',t1.c2,' ',t1.c3) as userName"),'t1.c5','t1.c6')
          ->selectRaw('t2.module_name as slug')
          
          ->where('t2.module_name',$slug)
          ->get();

          
          return DataTables::of($rs)
                  ->addIndexColumn()
                  ->addColumn('action', function($row){

                      $btn = '<div class="d-inline-block">
                                <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                                <div class="dropdown-menu dropdown-menu-end m-0">
                                  <form class="form-delete" id="form_delete_'.$row->bulk_import_details_id.'" data-title="aa" action="#" method="post">
                                  '.csrf_field().'
                                  <button type="submit" class="dropdown-item text-danger">Delete</button>
                                  </form>
                                </div>
                              </div>';
                           //   $btn.= '<a href="#" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    if($row->slug == 'staff')
                    {
                      $btn.= '<a href="'.route('bulkimport.bulkedit_staff', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                    elseif($row->slug == 'teacher')
                    {
                      $btn.= '<a href="#" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                    elseif($row->slug == 'student')
                    {
                      $btn.= '<a href="#" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                    }
                    
                      return $btn;
                  })
                  ->rawColumns(['action','created_at'])
                  ->make(true);          
        }
        catch(Exception $e)
        {
          return null;
        }   
      }
      else
      { 
        if(!(Gate::check('All Permission') || Gate::check('user.index')))
        {
          return redirect()->back()->withErrors(trans('flash.NoPermission'));
        }

        $this->data['title'] = "Staff";
        $this->data['route_list'] = route('bulkimport.showimportdata',[$slug]); 
        return view(view_admin.'.bulk_import.showuploadedData',$this->data);
      }


    // Receive header ID //
    
  }

 

  public function blukImporStaff(Request $request,$slug) 
  {
    $uploaded_file_name=$request->file('formFile')->getClientOriginalName();
    $module_name=$slug;
    $status=3; //it will decide from sp;
    $created_by=Auth::User()->id;
    $updated_by=Auth::User()->id;

    $header_data=array("module_name"=>$module_name,
    "file_name"=>$uploaded_file_name,
    "status"=>$status,
    "created_by"=>$created_by,
    "updated_by"=>$updated_by);

    $header_id=DB::table('adm_tran_bulk_import_header')->insertGetId($header_data);    


    Excel::import(new Bulkimport, request()->file('formFile'));


    if($slug == 'staff')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Staff Data'])]);
    }
    elseif($slug == 'teacher')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Teacher Data'])]);
    }

        
  }

  public function bulkEdit_staff(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        //dd($request->all());
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     // $user = DB::table('adm_tran_bulk_import_details as atbid')
     // ->select('*')
     // ->where('atbid.bulk_import_details_id',$id)
    //  ->first();
        $data = [
          'c1' => 'required',
          'c3' => 'required',
          'c5'=>'required',
          'c6' => 'required|regex:/[0-9]{9}/',          
          'c7'=>'required'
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

         // $insertData['full_name'] =  trim($request->fname.($request->mname ? ' '.$request->mname : '').($request->lname ? ' '.$request->lname : ''));

          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d');
          $insertData['c4'] = $request->c4;
          $insertData['c9'] = $request->c9;
          $insertData['c11'] = $request->c11;
          $insertData['c12'] = $request->c12;
          $insertData['c13'] = $request->c13;
          $insertData['c14'] = $request->c14;
          $insertData['c15'] = $request->c15;
          $insertData['c16'] = $request->c16;
          $insertData['c17'] = $request->c17;
          $insertData['c18'] = $request->c18;
          $insertData['c19'] = $request->c19;
          $insertData['c20'] = $request->c20;
          $insertData['c21'] = $request->c21;
          $insertData['c22'] = $request->c22;
          $insertData['c23'] = $request->c23;
          $insertData['c24'] = $request->c24;
        //  $insertData['email_verified_at'] = \Carbon\Carbon::now()->toDateTimeString();
       //   $insertData['client_id'] = Auth::user()->client_id;
        //  $insertData['role']=null;
       //   $insertData['status'] = isset($request->status) ? 1 : 0;
       //   $insertData['verified'] = isset($request->verified) ? 1 : 0;
       //   $insertData['detail'] = $request->detail;
          $insertData['updated_at'] = date('Y-m-d H:i:s');

          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

        //  $isUpdate = DB::table('adm_tran_bulk_import_details')->where('bulk_import_details_id',$id)->update($insertData);

          //dd('123');


          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
            return redirect()->route('bulkimport.showimportdata', 'staff');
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
       // $this->data['row'] = User::findorfail($id);

        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
      ->select('*')
      ->where('atbid.bulk_import_details_id',$id)
      ->first();
      // echo "<pre>";
      // print_r($this->data['row']->c1);
      // dd();

       // dd($this->data['row']->toArray());
        $this->data['user_roles'] = array();
        $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
        if($user_role)
        {
          $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
        }        
        //$this->data['employeeDetails'] = EmployeeDetailsModel::where('user_id',$id)->first();

        // dd($this->data['employeeDetails']);

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Staff');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_staff',$this->data);
        //return view('admin.user.edit',$this->data);
      }
  }
  public function bulkEdit_teacher(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = User::where('id', $id)->first();
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'employee_id'=> [ 
            'required',
            Rule::unique('adm_trn_employee_details')->ignore($id, 'user_id')
          ],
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
          $isUpdate = $user->where('id',$id)->update($insertData);
          $insertId = $id;

          /* Employee Details */
          $employeeData['employee_id']=$request->employee_id;
          $employeeData['availability']=$request->availability;
          $employeeData['updated_by']= Auth::user()->id;
          $employee_update = EmployeeDetailsModel::where('user_id',$insertId)->update($employeeData);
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
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
            return redirect()->route('bulkimport.index');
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
        $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
        if($user_role)
        {
          $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
        }        
        $this->data['employeeDetails'] = EmployeeDetailsModel::where('user_id',$id)->first();
        $this->data['title'] =$this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Teacher');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_teacher',$this->data);
      }
  }
  public function bulkEdit_student(Request $request ,$id )
  {
    if($request->isMethod('post')) {

   
        $user = User::where('id', $id)->first();
        $data = [
          'fname' => 'required',
          'lname' => 'required',
          'email'=>'required',
          'roll_no'=> [ 
            'required',
            Rule::unique('adm_tran_program_student')->ignore($id, 'user_id')
          ],
          'program_id'=>'required',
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

          $term_id = Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)
              ->first()->term_id;

          $program_students = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->get();
          if($request->program_id != $request->hidden_program_id)
          {
            ProgramStudentModel::where('program_id',$request->hidden_program_id)->where('user_id',$id)->delete();
            $subinput = array(
            'program_id'  => $request->program_id,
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
            if($request->hidden_program_id)
            {
              CourseStudentModel::deleteStudentCourse($id,$request->hidden_program_id,$activeSessionid);
            }
            CourseStudentModel::insertStudentCourse($id,$request->program_id,$activeSessionid);
          }

          else
          {
            ProgramStudentModel::where('program_id',$request->hidden_program_id)->where('user_id',$id)->update(['roll_no'=>$request->roll_no]);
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
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->fname.' '.$request->lname]));
            return redirect()->route('bulkimport.index');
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
        $this->data['programs'] = ProgramModel::join('courses','courses.program_id','adm_mst_program.program_id')
          ->Join('adm_trn_term as t','courses.term_id','t.term_id')
          ->where('t.is_admission','y')
          ->where('adm_mst_program.client_id', '=' , Auth::User()->client_id)
          ->where('adm_mst_program.is_active','y')
          ->select('adm_mst_program.*')
          ->groupBy('adm_mst_program.program_id')
          ->orderBy("adm_mst_program.name")
          ->get();
        $this->data['program_students'] = ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->count() ? ProgramStudentModel::where('client_id', '=' , Auth::User()->client_id)->where('user_id', '=' , $id)->first() : '';




        $this->data['term_id'] = Terms::where('is_admission','y')->where('client_id',Auth::User()->client_id)
        ->first()->term_id;
        $this->data['row'] = $this->data['user'] = User::findorfail($id);
        $this->data['user_roles'] = array();
        $user_role = ModelHasRolesModel::where('model_type','App\User')->where('model_id',$id)->get();
        if($user_role)
        {
          $this->data['user_roles'] = $user_role->pluck('role_id')->toArray();
        }        
        $this->data['title'] = $this->data['row']->full_name;
        $this->data['parent_title'] = __('adminstaticword.Student');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_student',$this->data);
        //return view('admin.student.edit',$this->data);
      }
  }
  public function blukImportConfiguration(Request $request, $slug)
  {

      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c4' => 'Gender',
        'c5' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c9' => 'Employee Id',
        'c24' => 'Availability',
        'c10' => 'Role',
        'c11' => 'Detail',
        'c12' => 'Status',
        'c13' => 'Verified',
        'c14' => 'Address',
        'c15' => 'Country Id',
        'c16' => 'State Id',
        'c17' => 'City Id',
        'c18' => 'Pin Code',
        'c19' => 'Residential Address',
        'c20' => 'Residential Country Id',
        'c21' => 'Residential State Id',
        'c22' => 'Residential City Id',
        'c23' => 'Residential Pin Code'
      );
      $this->data['field_name'] = $field_name;

      $select_type = DB::table('adm_mst_bulk_import_validation_rule as ambivr')
            ->select('ambivr.*')
            ->get();


      $select_validation = DB::table('adm_trn_bulk_import_validation as atbiv')
            ->Join('adm_mst_bulk_import_validation_rule as ambivr','ambivr.rule_id','=','atbiv.rule_id')
            ->select('atbiv.*','ambivr.rule_name','ambivr.rule_id as rid')
            ->where('atbiv.module_name', '=' , $slug)
            ->get();

       $this->data['select_type'] = $select_type;
       $this->data['slug'] = $slug;
       $this->data['select_validation'] = $select_validation;

        $this->data['title'] = 'Bulk Import Configuration';
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.bulk_import_configuration',$this->data);
  }

  public function getBulkImportRow(Request $request)
    {
      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c4' => 'Gender',
        'c5' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c9' => 'Employee Id',
        'c24' => 'Availability',
        'c10' => 'Role',
        'c11' => 'Detail',
        'c12' => 'Status',
        'c13' => 'Verified',
        'c14' => 'Address',
        'c15' => 'Country Id',
        'c16' => 'State Id',
        'c17' => 'City Id',
        'c18' => 'Pin Code',
        'c19' => 'Residential Address',
        'c20' => 'Residential Country Id',
        'c21' => 'Residential State Id',
        'c22' => 'Residential City Id',
        'c23' => 'Residential Pin Code'
      );

      $select_type = DB::table('adm_mst_bulk_import_validation_rule as ambivr')
            ->select('ambivr.*')
            ->get();

        $i = $request->input('i');
        $new_qua = '';
        

        $new_qua .='<tr>';
                $new_qua .='<td>'.$i.'.<input type="text" id="validation_id" name="validation_id[]" value="new" hidden></td>';
             //   $new_qua .='<td><textarea required name="option[]" id="editor'.($i+2).'" class="form-control text-editor clear_txt height-34" placeholder="Enter option '.$i.'"/></textarea></td>';
             //   $new_qua .='<td><input class="form-check-input" type="radio" name="is_correct" id="inlineRadio1" value="'.$i.'"/></td>';

                $new_qua .='<td>
                                <select id="field_name_'.($i).'" name="field_name[]" class="form-select select2 copy-same country-state-city field_name"  data-placeholder="Select">
                                <option value="">Select</option>';
                foreach($field_name as $key => $val)
                {
                  $new_qua .='<option value='.$key.'>'.$val.'</option>';
                }
                $new_qua .='</select>
                            </td>';

                $new_qua .='<td><select id="field_type_'.($i).'" name="field_type[]" class="form-select select2 copy-same country-state-city"  data-placeholder="Select">';

                $new_qua .='<option value="">Select</option>';
                foreach($select_type as $type_key => $type_val)
                {
                  $new_qua .='<option value='.$type_val->rule_id.'>'.$type_val->rule_name.'</option>';
                }
                $new_qua .='</select></td>';

                $new_qua .='<td class="text-center"><select id="decidetorecord_1" name="decidetorecord[]" class="form-select"  data-placeholder="Select">                  
                  <option value="y">Yes</option>
                  <option value="n">No</option>
              </select></td> <td class="text-center">
                <button type="button" name="btn_rem" id="rem_qua" class="btn btn-error waves-effect waves-light mt-2" data-repeater-create=""><i class="ti ti-x ti-xs"></i></button>
            </td>';


                $new_qua .='</tr>';

        echo $new_qua;

    }

    public function getBulkImportSubmit(Request $request)
    {
      if($request->isMethod('post'))
      {      
        $request_data = $request->All();
        $slug = $request->slug;
        if(isset($request_data))
        {
          foreach($request_data['validation_id'] as $key => $val)
          {
            if($val == 'new')
            {
              $field_name = $request_data['field_name'][$key];
              $field_type = $request_data['field_type'][$key];
              $decidetorecord = $request_data['decidetorecord'][$key];

              $input = array(           
                              'rule_id'      => $field_type,
                              'module_name'  => $slug,
                              'field_name'   => $field_name,
                              'status'       => $decidetorecord
                            );
              DB::table('adm_trn_bulk_import_validation')->insert($input);
            }
            else
            {
              $field_name = $request_data['field_name'][$key];
              $field_type = $request_data['field_type'][$key];
              $decidetorecord = $request_data['decidetorecord'][$key];
              $validation_id = $request_data['validation_id'][$key];

              $input = array(           
                              'rule_id'      => $field_type,
                              'module_name'  => $slug,
                              'field_name'   => $field_name,
                              'status'       => $decidetorecord
                            );
              DB::table('adm_trn_bulk_import_validation')
            ->where('fieldvalidation_id', $validation_id)
            ->update($input);
            }
          }
          return back()->with('success', 'Bulk Import Configuration update successfully..');
        }
      }
    }

    public function getBulkImportDeleteRow(Request $request,$slug,$fieldvalidation_id)
    {
            if(empty($fieldvalidation_id))
            {
                return back()->with('delete','Bulk Import Configuration update successfully..');
            }
            else{
                DB::table('adm_trn_bulk_import_validation')->where('fieldvalidation_id',$fieldvalidation_id)->delete();
                return back()->with('delete',trans('flash.DeletedSuccessfully'));
            }
    }

    public function blukImportConfiguration_ONE(Request $request, $slug)
  {

      $field_name = array(
        'c1' => 'First Name',
        'c2' => 'Middle Name',
        'c3' => 'Last Name',
        'c4' => 'Gender',
        'c5' => 'Email',
        'c6' => 'Mobile No',
        'c7' => 'Date of Birth',
        'c9' => 'Employee Id',
        'c24' => 'Availability',
        'c10' => 'Role',
        'c11' => 'Detail',
        'c12' => 'Status',
        'c13' => 'Verified',
        'c14' => 'Address',
        'c15' => 'Country Id',
        'c16' => 'State Id',
        'c17' => 'City Id',
        'c18' => 'Pin Code',
        'c19' => 'Residential Address',
        'c20' => 'Residential Country Id',
        'c21' => 'Residential State Id',
        'c22' => 'Residential City Id',
        'c23' => 'Residential Pin Code'
      );
      $this->data['field_name'] = $field_name;

      $select_type = DB::table('adm_mst_bulk_import_validation_rule as ambivr')
            ->select('ambivr.*')
            ->get();


      $select_validation = DB::table('adm_trn_bulk_import_validation as atbiv')
            ->Join('adm_mst_bulk_import_validation_rule as ambivr','ambivr.rule_id','=','atbiv.rule_id')
            ->select('atbiv.*','ambivr.rule_name','ambivr.rule_key','ambivr.rule_id as rid')
            ->where('atbiv.module_name', '=' , $slug)
            ->get();

       $this->data['select_type'] = $select_type;
       $this->data['slug'] = $slug;
       $this->data['select_validation'] = $select_validation;

        $this->data['title'] = 'Bulk Import Configuration';
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = true;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.bulk_import_configuration_ONE',$this->data);
  }
  public function getBulkImportSubmit_ONE(Request $request)
    {
      if($request->isMethod('post'))
      {      
        $request_data = $request->All();
        $slug = $request->slug;
        if(isset($request_data))
        {
          echo "<pre>";
          print_r($request_data);
          echo "</pre>";dd(); 
          //return back()->with('success', 'Bulk Import Configuration update successfully..');
        }
      }
    }

}