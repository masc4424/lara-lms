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

use App\AcademicGroupModel;
use App\CourseTemplateHeaderModel;

use App\Imports\Bulkimport;
use App\Bulkimportdetail;
use App\Exports\UserExport;
use App\Exports\TeacherExport;
use App\Exports\StudentExport;
use App\Exports\ProgramExport;
use App\Exports\courseMasterExport;
use App\Exports\activeCourseExport;

use App\Exports\HolidayExport;
use App\Exports\QuestionyExport;

use Maatwebsite\Excel\Facades\Excel;

use App\BulkImportDetailsModel;

use App\QuestionDifficultyModel;
use App\ExaminationNameModel;
use App\QuestionCategoriesModel;
use App\QuestionTypeModel;
use App\Course;

 
class BulkImportContoller extends Controller
{
  public function index(Request $request) {
    return view(view_admin.'.bulk_import.index');
  }

  public function blukImportForm(Request $request, $slug) 
  {
    if($slug == 'staff') {
      $this->data['required_role'] = true;
      $this->data['slug'] = 'staff';

      /*ROLE DROP DOWN*/
      $client_id = Auth::User()->client_id;      
      $roles = RoleModel::leftJoin('adm_trn_client_role as cr','cr.client_role_id','roles.client_role_id')
      ->where(function($join) use($client_id){
      $join->where('roles.client_id', '=' , Auth::User()->client_id);
      
      })
      ->where('roles.name','!=',$client_id)
      ->select('roles.id','roles.is_active','roles.system_create')
      ->selectRaw("cr.role_name as role_name")
      ->orderBy('roles.system_create','asc')->orderBy('cr.client_role_id','desc')
      ->get();      
      /*End Role DROPDOWN*/

      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      
      $this->data['roles'] = $roles;

			$formHtml = view(view_admin.'.bulk_import.import-form', $this->data)->render();
			return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','staff')]);
    }
    elseif($slug == 'teacher')
    {
      $client_id = Auth::User()->client_id; 
      $this->data['required_role'] = false;
      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      $this->data['slug'] = 'teacher';
      $formHtml = view(view_admin.'.bulk_import.import-form', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','teacher')]);
    }
    elseif($slug == 'student')
    {
      $this->data['required_role'] = true;
      //$this->data['roles'] = RoleModel::getClientRole(Auth::User()->client_id);
      $this->data['programs'] = ProgramModel::where('adm_mst_program.client_id', '=' , Auth::User()->client_id)
        ->where('adm_mst_program.is_active','y')
        ->select('adm_mst_program.*')
        ->groupBy('adm_mst_program.program_id')
        ->orderBy("adm_mst_program.name")
        ->get();
      $formHtml = view(view_admin.'.bulk_import.import-form-student', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','student')]);
    }

    elseif($slug == 'program')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'program';
      $formHtml = view(view_admin.'.bulk_import.import-program', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','program')]);
    }

    elseif($slug == 'course_master')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'course_master';

      $formHtml = view(view_admin.'.bulk_import.import-course_master', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_master')]);
    }



    elseif($slug == 'active_course')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'active_course';

      $formHtml = view(view_admin.'.bulk_import.import-active_course', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','active_course')]);
    }

    elseif($slug == 'holiday')
    {
      $client_id = Auth::User()->client_id; 
      
      $this->data['slug'] = 'holiday';

      $formHtml = view(view_admin.'.bulk_import.import-holiday', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','holiday')]);
    }
    elseif($slug == 'question')
    {
      $client_id = Auth::User()->client_id; 

      $this->data['question_difficulty_option'] = QuestionDifficultyModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['examination_name_list'] = ExaminationNameModel::getClientExaminationName();
      $this->data['question_categories_list'] = QuestionCategoriesModel::getCategoriesName();
      $this->data['question_type_option'] = DB::table('adm_mst_question_type')->where('is_active','y')->whereNotIn('question_type_id',[3,4,8])->get();

      $this->data['course_list'] = Course::getInfo();
      //dd($this->data['course_list']);
      $this->data['program_list'] = ProgramModel::getClientProgram();

      
      $this->data['slug'] = 'question';

      $formHtml = view(view_admin.'.bulk_import.import-question', $this->data)->render();
      return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','question')]);
    }
  }

  public function showimportfiles(Request $request, $slug)
  {
  

    /*if($slug == 'staff') 
    {*/
      
      
    $title=__('adminstaticword.ShowFiles'.$slug);

    if($request->ajax()) 
    {
      //dd(11);
      try 
      {
        sleep(1);

       
        //$staff_results=$this->get_showfiles_record($slug);
        //dd($staff_results);

        $staff_results = DB::table('adm_tran_bulk_import_header as t1')
        ->join('users as t2','t1.created_by','=','t2.id')

        ->join('adm_tran_bulk_import_details as bid','bid.bulk_import_header_id','t1.bulk_import_header_id')
        ->select('t1.bulk_import_header_id','t1.file_name','t2.full_name as created_by','t1.created_at','t1.status')
        ->selectRaw("count(bid.bulk_import_details_id) as total_recode, sum(IF(bid.record_status='n',1,0)) as total_error, sum(if((bid.is_active='n' and bid.record_status='y'),1,0)) as total_upload")
        ->where('t1.module_name',$slug)
        ->groupBy('t1.bulk_import_header_id')
        ->get();

        return DataTables::of($staff_results)
                ->addIndexColumn()

                ->addColumn('total_counter', function($row){

                  $btn_counter = '<span>'.$row->total_recode.'</span>';
                  $btn_counter .= '/<span>'.$row->total_error.'</span>';
                  $btn_counter .= '/<span>'.$row->total_upload.'</span>';
                  return $btn_counter;

                })

                ->addColumn('status', function($row){
                  $btn_record_counter = 0;
                  if(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_upload == $row->total_recode))
                  {
                    $btn_record_counter = 3; // Uploaded
                  }
                  elseif(($row->total_recode > 0) && ($row->total_upload == 0))
                  {
                    $btn_record_counter = 1; // Pending
                  }
                  elseif(($row->total_recode > 0) && ($row->total_upload > 0) && ($row->total_error > 0) && ($row->total_recode > $row->total_upload))
                  {
                    $btn_record_counter = 2; // Partially
                  }

                  
                  return $btn_record_counter;

                })

                ->addColumn('created_at', function($row){
                  return date('d-M-Y H:m:s',strtotime($row->created_at));
                })

                ->addColumn('action', function($row) use ($slug) {

                    $btn = '<div class="d-inline-block">
                              <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                              <div class="dropdown-menu dropdown-menu-end m-0">
                                <a href="'.route('bulkimport.showimportdata',[$slug,$row->bulk_import_header_id]).'" class="dropdown-item change-status" data-id="'.$row->bulk_import_header_id.'">View logs</a>
                                <div class="dropdown-divider"></div>
                                <form class="form-delete" id="form_delete_'.$row->bulk_import_header_id.'" data-title="aa" action="#" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete File</button>
                                </form>
                              </div>
                            </div>';
                            
                    return $btn;
                })
                ->rawColumns(['status','total_counter','action','created_at'])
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
      $this->data['bulk_action_url'] = route('bulkimport.index');
      return view(view_admin.'.bulk_import.showFiles',$this->data);
    }
  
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

  public function showimportdata(Request $request,$slug, $id)
  {
  
    if($request->ajax()) 
    {
        
      try 
      {
      

        if($slug== 'course_master' || $slug == 'active_course' || $slug=='holiday' || $slug=='question' || $slug=='program')
        {
          $rs = DB::table('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          }) 

          ->select('t1.bulk_import_details_id','t1.c1','t1.c2','t1.c3','t1.c4','t1.c5','t1.c6','t1.c10',DB::raw("count(t3.bulk_import_details_id) as cntstatus"),'t2.module_name as slug')       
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
              return '<span class="badge bg-danger rounded-pill badge-notifications" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" data-bs-original-title="ERRORS '.$row->cntstatus.'" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
         
          })

          ->addColumn('action', function($row){

            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
                    </div>';
                  
            
            if($row->slug == 'program')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_program', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'course_master')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }

            else if($row->slug == 'active_course')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_active_course', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'question')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_question', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else if($row->slug == 'holiday')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_holiday', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            else
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_course_master', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 


        }

        else
        {


          $rs = DB::table('adm_tran_bulk_import_details as t1')
          ->join("adm_tran_bulk_import_header as t2",'t2.bulk_import_header_id','=','t1.bulk_import_header_id')
          ->leftJoin('adm_trn_bulk_import_validation_ind_status as t3',function($join ) use ($slug) {
            $join->on('t1.bulk_import_details_id','t3.bulk_import_details_id')
            ->where('t3.status','y');
          }) 

          ->select('t1.bulk_import_details_id',DB::raw("CONCAT(COALESCE(t1.c1,' '),' ',COALESCE(t1.c2,' '),' ',COALESCE(t1.c3,'')) as userName,count(t3.bulk_import_details_id) as cntstatus"),'t1.c5','t1.c6','t2.module_name as slug')       
          ->where('t2.module_name',$slug)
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
              return '<span class="badge bg-danger rounded-pill badge-notifications"  data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" data-bs-original-title="ERRORS '.$row->cntstatus.'" style="display: inline-block;width: 20px;height: 20px;
              line-height: 18px;">'.$row->cntstatus.'</span>';
            }
         
          })

          ->addColumn('action', function($row){

            $btn = '<div class="d-inline-block">
                      <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                   
                    </div>';
                  
            if($row->slug == 'staff')
            {
              $btn.= '<a href="'.route('bulkimport.bulkedit_staff', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'teacher')
            {
              $btn.= '<a href="'.route('bulkimport.bulkedit_teacher', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'student')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_student', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            elseif($row->slug == 'program')
            {
              $btn.= '<a href="'.route('bulkimport.bulkEdit_program', $row->bulk_import_details_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
            }
            
              return $btn;
          })
          ->rawColumns(['errors','action'])
          ->make(true); 

        }
          
          


      }
      catch(Exception $e)
      {
        return null;
      }   
    }
    else
    {

      
      $this->data['title'] = $slug;
      $this->data['route_list'] = route('bulkimport.showimportdata',[$slug,$id]);
      $this->data['bulk_action_url'] = route('bulkimport.index');
      if($slug=='program')
      {
        return view(view_admin.'.bulk_import.showuploadedData_program',$this->data);
      }
      else if($slug== 'course_master')
      {
        return view(view_admin.'.bulk_import.showuploadedData_course_master',$this->data);
      }
      else if($slug== 'active_course')
      {
        return view(view_admin.'.bulk_import.showuploadedData_active_course',$this->data);
      } 
      else if($slug== 'holiday')
      {
        return view(view_admin.'.bulk_import.showuploadedData_holiday',$this->data);
      } 
      else if($slug== 'question')
      {
        return view(view_admin.'.bulk_import.showuploadedData_question',$this->data);
      } 
      else
      {
        return view(view_admin.'.bulk_import.showuploadedData',$this->data);
      } 
      
    }
    
  }

  public function blukImportIndividualData(Request $request)
  {

    if($request->post()) 
    {
      DB::beginTransaction();
      try {
        $rand_number = rand();
        $is_update = 0;
        foreach($request->input('bulk_import_details_id') as $key=>$value)
        {

          $update_id = BulkImportDetailsModel::where('bulk_import_details_id',$value)->update(['updated_by'=>Auth::User()->id,'rand_upload_lock'=>$rand_number]);
            if($update_id)
            {
              $is_update = 1;
            }
            
        }
        if($is_update)
        {
          DB::commit();

          $validation_exicution = DB::select('call bullkUploadDataInTable('.$rand_number.')');

          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully'));
         
          return back();

        }
        else
        {
          return back();
        }
        
      }
      catch(Exception $e) {
        dd($e);
        
        DB::rollback(); 
        return back();
      }
    }



  }

 

  public function blukImporStaff(Request $request,$slug) 
  {
    $uploaded_file_name=$request->file('formFile')->getClientOriginalName();
    $module_name=$slug;
    $status=3; //it will decide from sp;
    $created_by=Auth::User()->id;
    $updated_by=Auth::User()->id;
    $client_id=Auth::User()->client_id;
    
    $header_data=array("module_name"=>$module_name,
    "file_name"=>$uploaded_file_name,
    "status"=>$status,
    "created_by"=>$created_by,
    "updated_by"=>$updated_by,
    'client_id'=>$client_id);




    $header_id=DB::table('adm_tran_bulk_import_header')->insertGetId($header_data);

    if($slug == 'question')
    {
      $label_array = isset($request->input('label')[1]) ? $request->input('label')[1] : [];
      $bqt=[
        'bulk_import_header_id'=>$header_id,
        'question_type_id'=>$request->question_type_id,
        'examination_name_id'=>$request->examination_name_id,

        'label-0'=>isset($label_array[0]) ? $label_array[0] :null,
        'label-1'=>isset($label_array[1]) ? $label_array[1] :null,
        'label-2'=>isset($label_array[2]) ? $label_array[2] :null,
        'label-3'=>isset($label_array[3]) ? $label_array[3] :null,
        'label-4'=>isset($label_array[4]) ? $label_array[4] :null,
        'label-5'=>isset($label_array[5]) ? $label_array[5] :null,
        
        'question_categories_id'=>$request->question_categories_id,
        'question_difficulty_id'=>$request->question_difficulty_id,
        'courses_id'=>$request->course_id,
        'created_by'=>Auth::User()->id,

      ];

      $bqt_id=DB::table('adm_tran_bulk_question_tagging')->insertGetId($bqt);
   

    }    
    

    Excel::import(new Bulkimport, request()->file('formFile'));
    $validation_exicution = DB::select('call bulkUploadFromValidation(0,'.$header_id.')');
    
    if($slug == 'staff')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Staff Data']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }
    elseif($slug == 'teacher')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Teacher Data']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }
    elseif($slug == 'student')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Student Data']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }

    elseif($slug == 'program')
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Student Data']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }
    elseif($slug == 'course_master' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Student Data']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }

    elseif($slug == 'active_course' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Student Data']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }

    elseif($slug == 'holiday' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Holiday']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }
    elseif($slug == 'question' )
    {
      return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.BulkActionFilesUploaded')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>'Question']),'redirect'=>route('bulkimport.showimportfiles',$slug)]);
    }
        
  }

  public function bulkEdit_staff(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        //dd($request->all());
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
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
          $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d');
          //$insertData['c8'] = $request->c9;
          $insertData['c9'] = $request->c9;

          /*$insertData['c11'] = $request->c11;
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
          $insertData['c24'] = $request->c24;*/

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
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['staff', $user->bulk_import_header_id]);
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
        $this->data['countries'] = Country::all();
        $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);*/

        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();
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
      //dd($request->all());
      $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
   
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
        $insertData['c4'] = $request->c4;
        $insertData['c5'] = $request->c5;
        $insertData['c6'] = $request->c6;
        $insertData['c7'] = Carbon::createFromFormat('d-m-Y',$request->c7)->format('Y-m-d');
        //$insertData['c8'] = $request->c9;
        $insertData['c9'] = $request->c9;

      
     
        $insertData['updated_at'] = date('Y-m-d H:i:s');
        $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

    


        if($isUpdate)
        {
          DB::commit();
          Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Staff')]));
          Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1.' '.$request->c3]));
          $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
          return redirect()->route('bulkimport.showimportdata', ['teacher', $user->bulk_import_header_id]);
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
      $this->data['countries'] = Country::all();
      $this->data['role'] = RoleModel::getClientRole(Auth::User()->client_id, $id);*/

      $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
      ->select('*')
      ->where('atbid.bulk_import_details_id',$id)
      ->first();
      // dd($this->data['employeeDetails']);

      $this->data['title'] = $this->data['row']->c1;
      $this->data['parent_title'] = __('adminstaticword.Staff');
      $this->data['route_list'] = route('bulkimport.index');
      $this->data['is_student'] = false;
      //$this->data['required_role'] = ($this->data['row']->user_type == 'op') ? true : false;
      $this->data['required_role'] = false;
      return view(view_admin.'.bulk_import.form_teacher',$this->data);
      //return view('admin.user.edit',$this->data);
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

      /*Start Filed defifination for users also create field name*/

      if(($slug == 'staff') || ($slug == 'teacher') || ($slug == 'student'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Role',
            'c9' => 'Employee id'
          );
          /*
           'c10' => 'Availability',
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
              'c23' => 'Residential Pin Code'*/
      }
      elseif($slug == 'program')
      {
          $field_name = array(
            'c1' => 'Program Name',
            'c2' => 'Program Description'                
          );
      }
      elseif($slug == 'active_course')
      {
          $field_name = array(
            'c1' => 'Terms',
          /*  'c2' => 'Course Title',
            'c3' => 'Course Code',
            'c4' => 'Course Credits',
            'c5' => 'Account Acadamic Structure',
            'c6' => 'Account Acadamic Structure Level',
            'c7' => 'Template',
            'c8' => 'Course Description'*/
            
            'c2' => 'Program',
            'c3' => 'Course Name'
          );
      }
      elseif($slug == 'course_master')
      {
          $field_name = array(
            'c1' => 'Course Title',
            'c2' => 'Course Code',
            'c3' => 'Course Credits',
            'c4' => 'Account Acadamic Structure',
            'c5' => 'Account Acadamic Structure Level',
            'c6' => 'Template',
            'c7' => 'Course Description'
          );
      }
      elseif($slug == 'question')
      {
          $field_name = array(
            'c1' => 'Question Type',
            'c2' => 'Question',
            'c3' => 'Option one',
            'c4' => 'Option two',
            'c5' => 'Option three',
            'c6' => 'Option four',
            'c7' => 'Course',
            'c8' => 'Marks'
          );
      }
      elseif($slug == 'holiday')
      {
          $field_name = array(
            'c1' => 'Holiday Title',
            'c2' => 'Holiday Type',
            'c3' => 'Starts Date',
            'c4' => 'End Date'
          );
      }
      

      

     

      $this->data['field_name'] = $field_name;
      /*End Filed defifination for users*/


     
      /*Start Fetch validation rule */
      $select_type = DB::table('adm_mst_bulk_import_validation_rule as ambivr')
            ->select('ambivr.*')
            ->get();
      /*End Fetch validation rule */

      /*Start Fetch validation rule selected for particular field */
      $select_validation = DB::table('adm_trn_bulk_import_validation as atbiv')
            ->Join('adm_mst_bulk_import_validation_rule as ambivr','ambivr.rule_id','=','atbiv.rule_id')
            ->select('atbiv.*','ambivr.rule_name','ambivr.rule_id as rid')
            ->where('atbiv.module_name', '=' , $slug)
            ->get();

      /*End Fetch validation rule selected for particular field */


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
    $slug = $request->input('slug');
      if(($slug == 'staff') || ($slug == 'teacher') || ($slug == 'student'))
      {
          $field_name = array(
            'c1' => 'First Name',
            'c2' => 'Middle Name',
            'c3' => 'Last Name',
            'c4' => 'Gender',
            'c5' => 'Email',
            'c6' => 'Mobile No',
            'c7' => 'Date of Birth',
            'c8' => 'Role',
            'c9' => 'Employee id'
          );
          /*
           'c10' => 'Availability',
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
              'c23' => 'Residential Pin Code'*/
      }
      elseif($slug == 'program')
      {
          $field_name = array(
            'c1' => 'Program Name',
            'c2' => 'Program Description'                
          );
      }
      elseif($slug == 'active_course')
      {
           $field_name = array(
            'c1' => 'Terms',
          /*  'c2' => 'Course Title',
            'c3' => 'Course Code',
            'c4' => 'Course Credits',
            'c5' => 'Account Acadamic Structure',
            'c6' => 'Account Acadamic Structure Level',
            'c7' => 'Template',
            'c8' => 'Course Description'*/
            
            'c2' => 'Program',
            'c3' => 'Course Name'
          );
      }
      elseif($slug == 'course_master')
      {
          $field_name = array(
            'c1' => 'Course Title',
            'c2' => 'Course Code',
            'c3' => 'Course Credits',
            'c4' => 'Account Acadamic Structure',
            'c5' => 'Account Acadamic Structure Level',
            'c6' => 'Template',
            'c7' => 'Course Description'
          );
      }
      elseif($slug == 'question')
      {
          $field_name = array(
            'c1' => 'Question Type',
            'c2' => 'Question',
            'c3' => 'Option one',
            'c4' => 'Option two',
            'c5' => 'Option three',
            'c6' => 'Option four',
            'c7' => 'Course',
            'c8' => 'Marks',
          );
      }
      elseif($slug == 'holiday')
      {
          $field_name = array(
            'c1' => 'Holiday Title',
            'c2' => 'Holiday Type',
            'c3' => 'Starts Date',
            'c4' => 'End Date'
          );
      }
      

      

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
                                <select id="field_name_'.($i).'" name="field_name[]" class="form-select select2 field_name validate-same" data-row="'.($i).'"  data-placeholder="Select" required>
                                <option value="">Select</option>';
                foreach($field_name as $key => $val)
                {
                  $new_qua .='<option value='.$key.'>'.$val.'</option>';
                }
                $new_qua .='</select>
                            </td>';

                $new_qua .='<td><select id="field_type_'.($i).'" name="field_type[]" class="form-select select2 field_type validate-same" data-row="'.($i).'" data-placeholder="Select" required>';

                $new_qua .='<option value="">Select</option>';
                foreach($select_type as $type_key => $type_val)
                {
                  $new_qua .='<option value='.$type_val->rule_id.'>'.$type_val->rule_name.'</option>';
                }
                $new_qua .='</select></td>';

                $new_qua .='<td class="text-center"><select id="decidetorecord_1" name="decidetorecord[]" class="form-select"  data-placeholder="Select">
                  <option value="n">No</option>                  
                  <option value="y">Yes</option>                  
              </select></td> <td class="text-center">
                <button type="button" name="btn_rem" id="rem_qua" class="btn btn-error waves-effect waves-light mt-2 btn_rem_del" data-repeater-create=""><i class="ti ti-x ti-xs"></i></button>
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

  public function getexporturl()
  {

    
    $slug=$_REQUEST['slug'];

    if($slug == 'staff')
    {
      $role=$_REQUEST['role'];
      $blukexport=route('blukexport.export',[$slug,$role]);
    }
    else if($slug== 'student')
    {
      $program_id=$_REQUEST['program_id'];
      $blukexport=route('blukexport.export',[$slug,$program_id]);

    }
    else if($slug== 'question')
    {
      $question_type_id=$_REQUEST['question_type_id'];
      $blukexport=route('blukexport.export',[$slug,$question_type_id]);

    }

    
    echo $blukexport;
    die;
  }

  public function export($slug,$role)
  {
   
      ob_end_clean(); 
      ob_start();
  
      
      if($slug=='staff')
      {
        $role=array($role);
        $file_name="staff.xlsx";
        return Excel::download(new UserExport($role), $file_name);
      }
      else if($slug=='teacher')
      {
        $file_name="teacher.xlsx";
        return Excel::download(new TeacherExport(), $file_name);
      }
      else if($slug=='student')
      {
        $file_name="student_".rand()."--.xlsx";
        DB::table('adm_mst_system_dowload_gn_file')->insert(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new StudentExport($role), $file_name);
      }

      else if($slug=='program')
      {
        $file_name="program_".rand()."--.xlsx";
        DB::table('adm_mst_system_dowload_gn_file')->insert(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new ProgramExport($role), $file_name);
      }

      else if($slug=='course_master')
      {
        $file_name="course_master_".rand()."--.xlsx";
        DB::table('adm_mst_system_dowload_gn_file')->insert(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new courseMasterExport($role), $file_name);
      }

      else if($slug=='active_course')
      {
        $file_name="active_course_".rand()."--.xlsx";
        DB::table('adm_mst_system_dowload_gn_file')->insert(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new activeCourseExport($role), $file_name);
      }
      else if($slug=='holiday')
      {
        $file_name="active_holiday_".rand()."--.xlsx";
        DB::table('adm_mst_system_dowload_gn_file')->insert(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new HolidayExport($role), $file_name);
      }
      else if($slug=='question')
      {
        $file_name="question_".rand()."--.xlsx";
        DB::table('adm_mst_system_dowload_gn_file')->insert(['name'=>$file_name,'parm_1'=>$role]);
        return Excel::download(new QuestionyExport($role), $file_name);
      }
  }

  public function bulkEdit_program(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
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

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Program')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['program', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Program');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_program',$this->data);
      }
  }


  public function bulkEdit_question(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
        ];
        $validator = Validator::make($request->all(),$data, []);
        if($validator->fails()) {
          return back()->withErrors($validator)->withInput();
        }
        DB::beginTransaction();
        try {
          $input = $request->all();
          $insertData['c1'] = $request->c1;
          $insertData['c2'] = $request->option[0];
          $insertData['c3'] = $request->option[1];
          $insertData['c4'] = $request->option[2];
          $insertData['c5'] = $request->option[3];
          $insertData['c6'] = $request->is_correct[0];
          $insertData['c7'] = $request->is_correct[1];
          $insertData['c8'] = isset($request->is_correct[2])?$request->is_correct[2]:'';
          $insertData['c9'] = isset($request->is_correct[3])?$request->is_correct[3]:'';

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Question')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata',['question', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();//dd($this->data['row']);
        // dd($this->data['employeeDetails']);

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Program');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        $this->data['question_type_option'] = \App\QuestionTypeModel::getSelectOption();
        return view(view_admin.'.bulk_import.form_question',$this->data);
      }
  }


  public function bulkEdit_course_master(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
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
          $insertData['c7'] = $request->c7;

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course') . ' ' . __('adminstaticword.Master')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['course_master', $user->bulk_import_header_id]);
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
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

       // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        /*Acadamic Structure*/

        $academic_structure_group = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['academic_structure_group'] = $academic_structure_group;


        //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

        /*Template*/

        $this->data['templates'] = DB::table('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        /*Level*/

        $academic_structure_g = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.name',$this->data['row']->c4)
        ->where('t1.is_active','y')
        ->first();

     

        $academic_structure = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
        ->where('t1.is_active','y')
        ->get();



        $this->data['academic_structure'] = $academic_structure;

        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Program');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_course_master',$this->data);
      }
  }

  public function bulkEdit_active_course(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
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
        /*  $insertData['c4'] = $request->c4;
          $insertData['c5'] = $request->c5;
          $insertData['c6'] = $request->c6;
          $insertData['c7'] = $request->c7;
          $insertData['c8'] = $request->c8;*/

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Active') . ' ' . __('adminstaticword.Course')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['active_course', $user->bulk_import_header_id]);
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
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();
        // dd($this->data['employeeDetails']);

       // $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        /*Acadamic Structure*/
/*
        $academic_structure_group = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['academic_structure_group'] = $academic_structure_group; */


        //$this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();

        /*Template*/

    /*    $this->data['templates'] = DB::table('adm_tran_course_template_header as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();*/

        /*Level*/

    /*    $academic_structure_g = DB::table('adm_tran_academic_group as t1')
        ->select('t1.name','t1.academic_group_id')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.name',$this->data['row']->c5)
        ->where('t1.is_active','y')
        ->first();

     

        $academic_structure = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.academic_group_id',$academic_structure_g->academic_group_id)
        ->where('t1.is_active','y')
        ->get();



        $this->data['academic_structure'] = $academic_structure;

        */

         $course_code = DB::table('adm_mst_courses as t1')
        ->select('t1.course_code')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['course_code'] = $course_code;

        $term_name = DB::table('adm_trn_term as t1')
        ->select('t1.term_name')
        ->where('t1.client_id',Auth::User()->client_id)
       
        ->where('t1.is_active','y')
        ->get();

        $this->data['term_name'] = $term_name;


        $program_name = DB::table('adm_mst_program as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        
        ->where('t1.is_active','y')
        ->get();

        $this->data['program_name'] = $program_name;


        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Active') . ' ' . __('adminstaticword.Course');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_active_course',$this->data);
      }
  }

  public function bulk_level_list(Request $request ,$id)
  {
    $academic_structure = DB::table('adm_tran_academic_struct as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.academic_group_id',$id)
        ->where('t1.is_active','y')
        ->get();

    return $academic_structure;
  }

  public function bulkEdit_holiday(Request $request ,$id )
  {
    if($request->isMethod('post')) {
        $user = Bulkimportdetail::where('bulk_import_details_id', $id)->first();
     
        $data = [
         // 'c1' => 'required'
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
         /* $insertData['c7'] = $request->c7;
          $insertData['c8'] = $request->c8;*/

       
          $insertData['updated_at'] = date('Y-m-d H:i:s');
          $isUpdate = $user->where('bulk_import_details_id',$id)->update($insertData);

          if($isUpdate)
          {
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Holiday')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$request->c1]));
            $validation_exicution = DB::select('call bulkUploadFromValidation('.$id.','.'0)');
            return redirect()->route('bulkimport.showimportdata', ['holiday', $user->bulk_import_header_id]);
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
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
       
        $this->data['row'] = DB::table('adm_tran_bulk_import_details as atbid')
        ->select('*')
        ->where('atbid.bulk_import_details_id',$id)
        ->first();
       

         $holy_day_type = DB::table('adm_mst_holy_day_type as t1')
        ->select('t1.name')
        ->where('t1.client_id',Auth::User()->client_id)
        ->where('t1.is_active','y')
        ->get();

        $this->data['holy_day_type'] = $holy_day_type;


        $this->data['title'] = $this->data['row']->c1;
        $this->data['parent_title'] = __('adminstaticword.Holiday');
        $this->data['route_list'] = route('bulkimport.index');
        $this->data['is_student'] = false;
        $this->data['required_role'] = false;
        return view(view_admin.'.bulk_import.form_holiday',$this->data);
      }
  }

}

