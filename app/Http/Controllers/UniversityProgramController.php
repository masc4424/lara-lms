<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;


use App\Course;
use App\UniversityProgramModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Setting;
use App\AwardModel;
use App\Models\UniversityProgramCourseModel;
use App\ProgramModel;
use App\ClientSettingsValueModel;
use App\CommonModel;
use Exception;
use Illuminate\Support\Facades\Log;

use App\PoModel;
use App\PoProgramModel;
use App\PoAccountModel;
use App\Models\MasterSetupTableCheck;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\ProgramReportExport;
use App\Models\ActivityLog;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\UniversityProgramSemesterElectiveGroup;
use App\Models\UniversityProgramSemesterElectiveGroupCourse;

class UniversityProgramController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {

    if(!permissionCheck(['program_list', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $client_id = Auth::User()->client_id;
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();
    $this->data['awards'] = AwardModel::getAwardList($client_id);

    if ($request->ajax()) {
      try
      {
        $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->leftJoin('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
          ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
          if(!empty($parentChildAccount))
          {
            $programs = $programs->whereIn('adm_mst_university_program.academic_struct_id',$parentChildAccount);
          }
          if($request->name)
          {
            $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
          }
          if($request->academic_struct_id)
          {
            $programs = $programs->where('adm_mst_university_program.academic_struct_id',$request->academic_struct_id);
          }
          if($request->award_id)
          {
            $programs = $programs->where('adm_mst_university_program.award_id',$request->award_id);
          }
          if($request->status!='')
          {
            $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
          }
          $programs = $programs->orderBy('adm_mst_university_program.university_program_id', 'desc');

          $programs = $programs->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'adm_mst_university_program.code', 'as.name as department', 'adm_mst_university_program.is_active','a.name as award_name','amp.name as duration']);

          if ($request->input('search.value')) {              
            $programs = $programs->get();
          }

        if(permissionCheck(['po_view','All Permission'])) {
          $po_view = true;
        } else{
          $po_view = false;
        }

        if(permissionCheck(['program_update','All Permission'])){
          $program_update = true;
        } else{
          $program_update = false;
        }

        if(permissionCheck(['delete_from_system','All Permission'])) {
          $delete_from_system = true;
        } else{
          $delete_from_system = false;
        }

        if(permissionCheck(['student_enroll_program','All Permission'])) {
          $student_enroll_program = true;
        } else{
          $student_enroll_program = false;
        }

        if(permissionCheck(['courseList_view','All Permission'])){
          $courseList_view = true;
        } else{
          $courseList_view = false;
        }

        if(permissionCheck(['program_delete','All Permission'])){
          $program_delete = true;
        } else{
          $program_delete = false;
        }

  
        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = $row->name;
                return $name;
              })
              ->addColumn('action', function($row) use($po_view, $program_update, $delete_from_system, $student_enroll_program, $courseList_view, $program_delete){
                $btn = '';
                if($po_view || $program_update || $delete_from_system || $student_enroll_program || $courseList_view || $program_delete) {
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                              
                              if($po_view) {
                              $btn.= '<a href="'.route('program.po',$row->university_program_id).'" class="dropdown-item" data-id="'.$row->id.'">Program Outcomes</a>
                              <div class="dropdown-divider"></div>';
                              }
                              if($program_update){
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->university_program_id.'" data-action="'.route('universityprogram.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                              <div class="dropdown-divider"></div>';
                              }

                              if($delete_from_system) {
                                if($student_enroll_program) {
                                  $btn.= '<a href="'.route('course.autoStudentCourseAssign', ['program',$row->university_program_id]).'" class="dropdown-item change-status">Auto Assign Student to Course </a>';
                                }

                                if($student_enroll_program) {
                                  $btn.= '<div class="dropdown-divider"></div>';
                                }
                              }

                              if($courseList_view){
                              $btn.= '<a href="'.route('department.courseList',$row->university_program_id).'" class="dropdown-item change-status"  data-action="'.route('department.courseList',$row->university_program_id).'" data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Course').'">View Course</a>
                              <div class="dropdown-divider"></div>';
                              }

                              if($program_delete){
                                $btn.= '<form class="form-delete" id="form_delete_'.$row->university_program_id.'" data-title="'.$row->name.'" action="'.route("universityprogram.delete",$row->university_program_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                              }


                            $btn.= '</div>
                          </div>';
                if($program_update){
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('universityprogram.update',$row->university_program_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.university_program').'"><i class="text-primary ti ti-pencil"></i></a>';
                }

              }
                  return $btn;
              })
              ->rawColumns(['action','name'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(permissionCheck(['bulkimport','All Permission'])){
        $this->data['bulk_import'] = true;
      } else {
        $this->data['bulk_import'] = false;
      }
      return view(view_admin.'.university_program.index',$this->data);
    }
  }

  public function programList(Request $request,  $department_id = null)
  {


    if(!permissionCheck(['program_list', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      try
      {
        $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->leftJoin('adm_mst_program as amp', 'amp.program_id', 'adm_mst_university_program.duration')
        ->leftJoin('adm_mst_university_program_course as upc', 'upc.university_program_id', 'adm_mst_university_program.university_program_id') // Added line
        ->leftJoin('adm_mst_courses as c', 'c.mst_courses_id', 'upc.mst_courses_id') // Added line
        ->where(['adm_mst_university_program.client_id' => Auth::User()->client_id, 'adm_mst_university_program.academic_struct_id' => $department_id]);
        if($request->name)
        {
          $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
        }
        if($request->status!='')
        {
          $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
        }
        $programs = $programs->select([
            'adm_mst_university_program.university_program_id',
            'c.name',
            'adm_mst_university_program.is_active',
            'a.name as award_name',
            'amp.name as duration'
        ]);
        if(permissionCheck(['courseList_view','All Permission'])){
          $courseList_view = true;
        } else{
          $courseList_view = false;
        }

        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('award_name', function($row){
                return $row->award_name;
              }) 
              ->addColumn('name', function($row){
                $name = '<a href="'.route('department.courseList',$row->university_program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
                return $name;
              })
              ->addColumn('duration', function ($row) {
                return $row->duration;
              })
              ->addColumn('action', function($row) use($courseList_view){  
                // if(permissionCheck(['program_update','All Permission'])){
                //   $btn = '<a href="'.route('department.courseList',$row->university_program_id).'" class="btn btn-sm btn-icon " data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'"><i class="text-primary ti ti-eye"></i></a>';
                // }
                $btn = '';
                if($courseList_view){
                  $btn = '<a href="'.route('department.courseList',$row->university_program_id).'" class="btn btn-primary btn-sm" data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Courses').'">'. __("View courses") .'</a>';
                }
                return $btn;
              })
              ->rawColumns(['action','name'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      $this->data['department_id'] = $department_id;
      $this->data['department_name'] = NULL;
      if(AcademicStructModel::where(['academic_type_id' => 2, 'academic_struct_id' => $department_id, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->exists())
      {
        $this->data['department_name'] = AcademicStructModel::where(['academic_type_id' => 2, 'academic_struct_id' => $department_id, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->first(['name as department_name'])->department_name;
      }
      return view(theme_admin.'.department.program_list', $this->data);
    }
  }

  /**
   * Program Create
   * 
   * @param  \Illuminate\Http\Request  $request
   * @return json response
   */

  public function create(Request $request)
  {
    if(!permissionCheck(['program_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'department_id' => 'required',
        'code' => 'required',
        'award_id' => 'required',
        'degree_type_id' => 'required',
        'program_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return back()->withErrors($validator)->withInput();
      } else {
        DB::beginTransaction();
        try {
          $setting = Setting::first();
          $input = array(
            'name'        => $request->name,
            'code'  => $request->code,
            'description' => ($request->description ? $request->description : NULL),
            'academic_struct_id' => $request->department_id,                        
            'award_id' => $request->award_id,
            'degree_type_id' => ($request->degree_type_id ? $request->degree_type_id : NULL),
            'duration' => $request->program_id,
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'created_by'  => Auth::User()->id
          );
          if($setting->number_of_specialization_course)
          {
            for($i=1; $i<=$setting->number_of_specialization_course;$i++)
            {
              $specialization_id = 'specialization_id_'.$i;
              $input[$specialization_id] = ($request->$specialization_id ? $request->$specialization_id : NULL);
            }
          }
          $data = UniversityProgramModel::create($input);
          $data->save();
          $insertId = $data->university_program_id;
          ActivityLog::create_activity_log('create', 'University Program', $insertId);          
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.university_program')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.UniversityProgram');
      if(Auth::user()->academic_group_id) {


        $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();


      } else {


        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        
      }


      $department_id_depandency = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->count() ? ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first()->program_dependency_id : 'd';

      $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);


      if($department_id_depandency == 'd')
      {
        $this->data['department'] = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->whereIn('academic_struct_id',$childAccount)->get(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
      }
      else
      {
        $this->data['department'] = AcademicStructModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->whereIn('academic_struct_id',$childAccount)->get(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
      }
      

      $this->data['duration'] = ProgramModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get();

        //dd($department);

      $this->data['setting'] = Setting::first();
      $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $formHtml = view(view_admin.'.university_program.form', $this->data)->render();;
      return \Response::json(['html'=>$formHtml, 'action'=>route('universityprogram.create')]);
    }
  }

  /**
   * Program Update
   *
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function update(Request $request, $id) 
  {
    if(!permissionCheck(['program_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
         'name' => 'required',
        'department_id' => 'required',
        'code' => 'required',
        'award_id' => 'required',
        'degree_type_id' => 'required',
        'program_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return response()->json(['status'=>0, 'message'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $setting = Setting::first();
          $data = UniversityProgramModel::where('university_program_id',$id)->first();
          $input = array(
            'name'        => $request->name,
            'code'  => $request->code,
            'description' => ($request->description ? $request->description : NULL),
            'academic_struct_id' => $request->department_id,                        
            'award_id' => $request->award_id,
            'degree_type_id' => ($request->degree_type_id ? $request->degree_type_id : NULL),
            'duration' => $request->program_id,
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'created_by'  => Auth::User()->id
          );
          if($setting->number_of_specialization_course)
          {
            for($i=1; $i<=$setting->number_of_specialization_course;$i++)
            {
              $specialization_id = 'specialization_id_'.$i;
              $input[$specialization_id] = ($request->$specialization_id ? $request->$specialization_id : NULL);
            }
          }
          $data->update($input);
          ActivityLog::create_activity_log('update', 'University Program', $id);          

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.university_program')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Update').' '.__('adminstaticword.Semester');
      $this->data['row'] = UniversityProgramModel::where('client_id',Auth::user()->client_id)->where('university_program_id',$id)->first();
      if(Auth::user()->academic_group_id)
      {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }

      $department_id_depandency = ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->count() ? ClientSettingsValueModel::where('client_id',Auth::user()->client_id)->first()->program_dependency_id : 'd';

      $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
      
      
      if($department_id_depandency == 'd')
      {
        $this->data['department'] = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->whereIn('academic_struct_id',$childAccount)->get(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
      }
      else
      {
        $this->data['department'] = AcademicStructModel::where(['client_id' => Auth::user()->client_id, 'is_active' => 'y'])->whereIn('academic_struct_id',$childAccount)->get(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
      }

       $this->data['duration'] = ProgramModel::where('client_id',Auth::user()->client_id)->get();


      $this->data['setting'] = Setting::first();
      $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
      $formHtml = view(view_admin.'.university_program.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('universityprogram.update',$id)]);


    }
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!permissionCheck(['program_update','All Permission'])) {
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
              $data = UniversityProgramModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'University Program', $request->id);          
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Program'),'title'=>$data->name];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  /**
   * Delete
   * @param Request
   * @return JSON [success]
   */
  public function delete(Request $request, $id)
  {
    if(!permissionCheck(['program_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					$data = UniversityProgramModel::findOrFail($id);
					$old_data = $data;
					$data->delete();
          ActivityLog::create_activity_log('delete', 'University Program', $id);          
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Program')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }
 
  public function courseList(Request $request, $program_id = null){

    try{
        $term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
        if(empty($term)){
          $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->first('term_id');
        }
        $sql = 'SELECT
                up.*
                ,up.name as university_program_name
                ,mc.mst_courses_id
                ,mc.title
               ,CONCAT(mc.course_name, " (", mc.course_code, ")") as course_name
                ,upc.university_program_course_id
                ,upc.alternative_course_id
                ,p.name as p_name
            FROM
                `adm_mst_university_program` as up
                JOIN adm_mst_university_program_course as upc on upc.university_program_id = up.university_program_id
                JOIN adm_mst_university_program_course_semester as upcs on upcs.university_program_course_id = upc.university_program_course_id
                JOIN adm_mst_courses as mc on upc.mst_courses_id = mc.mst_courses_id
                JOIN adm_mst_program as p on p.program_id = upcs.program_id
            WHERE
                up.university_program_id ='.$program_id.' order By p.program_id;';

        $result = DB::select($sql);

       

        $this->data['course_list'] = $result;
        $this->data['program_id'] = $program_id;
        $this->data['university_program_name'] = UniversityProgramModel::where('university_program_id', $program_id)->value('name'); // Added line to get the program name
      }
      catch(Exception $e)
      {

        return null;
      } 



      return view(theme_admin.'.university_program.course_list', $this->data);

  }

  public function addAltCourse(Request $request,$program_id=null)
  {


    if ($request->ajax()) {
      try {

        $university_program_course_id = $request->input('university_program_course_id');
        $alternative_course_id = $request->input('alt_course_id');

        UniversityProgramCourseModel::where('university_program_course_id',$university_program_course_id)->update(['alternative_course_id'=>$alternative_course_id]);
        return true;
        ActivityLog::create_activity_log('update', 'University Program Course', $university_program_course_id);          
      }
       catch(Exception $e)
      {
        return null;
      } 
    }

  }

  public function assignStudent(Request $request, $id = null){
    $this->data['id'] = $id;

    if ($request->ajax()) {
      try
      {
        //dd($request->exam_type);
        $students = UniversityProgramModel::
        join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses as ps','ps.mst_courses_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_program','adm_mst_program.program_id','ps.program_id');


     
        
 
        if($request->exam_type == "e"){ // Assigned


          $students->LeftJoin('adm_tran_course_student as cs','cs.course_id', '=', 'ps.id');       
          $students->join('users','cs.user_id', '=', 'users.id');        
          $students->join('adm_trn_term','ps.term_id', '=', 'adm_trn_term.term_id');


          $students = $students->where('adm_mst_university_program.university_program_id','=', $id);

          if($request->active_term_id){
            $students = $students->where('adm_trn_term.term_id','=', $request->active_term_id);
          } else {
            $active_term_id = UniversityProgramModel::
        join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses as ps','ps.mst_courses_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_program','adm_mst_program.program_id','ps.program_id')->where('upc.university_program_id', $id)->count() ?

         UniversityProgramModel::
        join('adm_mst_university_program_course as upc','upc.university_program_id','adm_mst_university_program.university_program_id')
        ->join('courses as ps','ps.mst_courses_id', '=', 'upc.mst_courses_id')
        ->join('adm_mst_program','adm_mst_program.program_id','ps.program_id')->join('adm_trn_term','adm_trn_term.term_id','=', 'ps.term_id')->
            where(['upc.university_program_id' => $id, 'adm_trn_term.is_active' => 'y'])->orderBy('ps.id', 'DESC')->first()->term_id : "amit";
            $students = $students->where('adm_trn_term.term_id','=', $active_term_id);
          }
        }
        if($request->exam_type == "q"){  // to be assigned

             $students->Join('adm_tran_program_student as cs','cs.university_program_id', '=', 'adm_mst_university_program.university_program_id');       
        $students->join('users','cs.user_id', '=', 'users.id');        
        $students->join('adm_trn_term','ps.term_id', '=', 'adm_trn_term.term_id');


                  
          if($request->term_id){
            $students = $students->where('adm_trn_term.term_id','=', $request->term_id);
          }
          else{
            $students = $students->where('adm_trn_term.term_id','=', 'testss1111');
          }
          if($request->university_program_id){
            $students = $students->where('adm_mst_university_program.university_program_id','=', $request->university_program_id);
          }
          else{
            $students = $students->where('adm_mst_program.program_id','=', 'testss1111');
          }
        }  

        $students = $students->select( 'users.id as user_id','users.full_name','users.email')->groupBy('users.id');

        if($request->search['value'])
        {
            $students = $students->get();
        }
        return DataTables::of($students)
              ->addIndexColumn()
              
              ->addColumn('action', function($row){
                  $btn = '';
                  return $btn;
              })
              ->rawColumns(['action'])
              ->make(true);
        

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
   
      $this->data['active_term'] = Terms::getClientTerms(Auth::User()->client_id);
      $this->data['program_term'] = Terms::getUniversityProgramTerms($id);
      //dd($this->data['program_term']);
      $this->data['programs'] = UniversityProgramModel::getClientProgram();

      $this->data['term_list'] = Terms::where(['client_id'=> Auth::User()->client_id])->get();

      return view(view_admin.'.university_program.assign-student', $this->data);
    }
  }

  public function assignStudentIntoTerm(Request $request){
    $input = array();
    if($request->isMethod('post')) {
      $rule  =  array(
        'program_term_id' => 'required',
        'course_id' => 'required',
        'section_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          foreach($request->user_id as $u_id)
          {
            $input[] = array(
              'course_id' => $request->course_id,
              'section_id' => $request->section_id,
              'user_id' => $u_id,
              'term_id' => $request->program_term_id,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );            
          }
          //dd($input);
          $deleteData = courseStudentTempModel::where('created_by', Auth::User()->id)->delete();
          ActivityLog::create_activity_log('delete', 'Course Student Temp', '-100');          
          $result = courseStudentTempModel::insert($input);
          ActivityLog::create_activity_log('create', 'Course Student', '-100');          
          DB::statement("
              INSERT INTO adm_tran_course_student(
                `course_id`,
                `section_id`,
                `user_id`,
                `term_id`,
                `client_id`,
                `is_active`,
                `created_by`,
                `created_at`,
                `updated_by`,
                `updated_at`
            )
            SELECT
              cst.`course_id`,
              cst.`section_id`,
              cst.`user_id`,
              cst.`term_id`,
              cst.`client_id`,
              cst.`is_active`,
              cst.`created_by`,
              cst.`created_at`,
              cst.`updated_by`,
              cst.`updated_at`
          FROM
              adm_tran_course_student_temp AS cst
          LEFT JOIN adm_tran_course_student AS cs
          ON
          cst.course_id = cs.course_id AND cst.term_id = cs.term_id AND cst.user_id = cs.user_id
          WHERE
          cst.created_by = ".Auth::User()->id."
          AND cs.course_student_id IS NULL;");
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Assigned',['module'=>__('adminstaticword.Student')]), 'success_details'=> trans('flash.AssignedSuccessfully',['nos'=>count($request->user_id)])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }

  }


  public function AssignCourseDelete(Request $request, $university_program_course_id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {
        $data = UniversityProgramCourseModel::where('university_program_course_id',$university_program_course_id)->firstOrFail();

        //echo $data->mst_courses_id;dd();
        $course_data = MstCourse::where('mst_courses_id',$data->mst_courses_id)->first();

        /* ========== We need in feature ============*/
        /*
          // Check if the course is active in the courses table
          $activeCourse = Course::where('mst_courses_id', $course_data->mst_courses_id)->exists();

          if ($activeCourse) {
              throw new Exception(trans('flash.ActiveCourseCannotDelete', ['title' => $course_data->name]));
          }
        */
          $upcs_id = UniversityProgramCourseSemesterModel::where('university_program_course_id', $university_program_course_id)->pluck('university_program_course_semester_id');

          if ($upcs_id->isNotEmpty()) {
            // Delete from adm_mst_university_program_semester_elective_group_course first
            UniversityProgramSemesterElectiveGroupCourse::whereIn('university_program_course_semester_id', $upcs_id)->delete();

            // Then delete from course semesters
            UniversityProgramCourseSemesterModel::whereIn('university_program_course_semester_id', $upcs_id)->delete();
          }
          $data->delete();
          ActivityLog::create_activity_log('delete', 'University Program Course', $university_program_course_id);          
          DB::commit();

          return \Response::json([
              'status' => 'true',
              'success' => trans('flash.Deleted', ['module' => __('adminstaticword.Course')]),
              'success_details' => trans('flash.DeletedSuccessfully', ['title' => $course_data->name])
          ]);
      } catch (Exception $e) {
          DB::rollback();
          return \Response::json(['error' => $e->getMessage()]);
      }
    }
  }

  public function po(Request $request,$university_program_id)
  {
    //$this->data['is_new'] = 'new';
    $this->data['is_new'] = PoProgramModel::where('university_program_id',$university_program_id)->count() ? 'assing' : 'new';

    $this->data['dt_ajax_url'] = route('program.pso.getPSOExamAjax',$university_program_id);
    $this->data['dt_ajax_url_new'] = route('program.pso.newPOExamAjax',$university_program_id);

      $this->data['university_program_name'] = UniversityProgramModel::where('university_program_id',$university_program_id)->first('name');
      $this->data['university_program_id'] = $university_program_id;
      return view(view_admin.'.university_program.program_outcomes', $this->data);


  }

  public function pso_create(Request $request,$university_program_id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      }
      else
      {
        DB::beginTransaction();
        try {

          //dd($request->academic_struct_id);

          $input = array(
           // 'name'                => $request->name,
           // 'po_order'            => $request->po_order,
            'description'         => $request->description,
            'is_pso'              => 'y',
            'client_id'           => Auth::User()->client_id,
            'created_by'          => Auth::User()->id 
          );
          $data = PoModel::create($input);
          $insertId = $data->po_id;
          ActivityLog::create_activity_log('create', 'PO', $insertId);          

         // $data->save();
          DB::commit();

          if(isset($data))
          {
            $university_program = UniversityProgramModel::where('university_program_id',$university_program_id)->first();

      //$university_program_id = $request->university_program_id;

      $academic_struct_id = $university_program->academic_struct_id;

              $input_acc = array(
              'po_id'                => $data->po_id,
              'academic_struct_id' => $academic_struct_id,
              'client_id'           => Auth::User()->client_id,
              'created_by'          => Auth::User()->id,
              'updated_by'          => Auth::User()->id
              );
              $data_acc = PoAccountModel::create($input_acc);
              $insertId_acc = $data_acc->po_account_id;
              ActivityLog::create_activity_log('create', 'PO Account', $insertId_acc);


              $results = PoProgramModel::where('university_program_id',$university_program_id)->where('client_id', '=' , Auth::User()->client_id)
                                ->orderBy('po_program_id','desc')->limit(1)->first();


                            if((isset($results->po_order)) && ($results->po_order > 0))
                            {
                            $ore = $results->po_order;
                            }
                            else
                            {
                            $ore = 0;
                            }
                            $po_new_order = ($ore + 1);
                            //$new_name = 'CO' . $po_new_order;

              $input = array(
              'po_id'                => $data->po_id,
              'po_order'             => $po_new_order,
              'university_program_id' => $university_program_id,
              'client_id'           => Auth::User()->client_id,
              'created_by'          => Auth::User()->id,
              'updated_by'          => Auth::User()->id
              );
              $data_pro = PoProgramModel::create($input);
              $insertId_pro = $data_pro->po_program_id;
              ActivityLog::create_activity_log('create', 'PO Program', $insertId_pro);
          }

          return \Response::json(
            [
              'status' => 'true', 
              'success'=> trans('flash.Added',['module'=>'PSO']), 
              'success_details'=> trans('flash.AddedSuccessfully',['title'=>$request->name]),
              'redirect_url' => route('program.po',$university_program_id)
            ]
          );
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
    else
    {

      $results = PoModel::from('adm_mst_po AS ampo')
        ->join('adm_mst_po_program as  pop','pop.po_id','ampo.po_id')       
        ->where('ampo.client_id', '=' , Auth::User()->client_id)
        ->where('pop.university_program_id', '=' , $university_program_id)
        ->where('ampo.is_pso', 'y')
        ->orderBy('pop.po_order','desc')->limit(1)->first();


      if((isset($results->po_order)) && ($results->po_order > 0))
      {
        $ore = $results->po_order;
      }
      else
      {
        $ore = 0;
      }
      $po_new_order = ($ore + 1);

      //$po_new_order = ($results->po_order + 1);
      //$new_name = 'PSO' . $po_new_order;
      $new_name = 'PSO';
      $this->data['name'] = $new_name;
      $this->data['po_order'] = $po_new_order;


      $this->data['university_program_name'] = UniversityProgramModel::where('university_program_id')->value('name');
      $formHtml = view(view_admin . '.university_program.program_outcomes_form',$this->data)->render();
      return response()->json(['html' => $formHtml, 'action' => route('program.pso.pso_create',$university_program_id)]);
    }
  }

  public function newPOExamAjax(Request $request,$university_program_id)
  {


    if($request->ajax()) {

    /*  SELECT po.* FROM adm_mst_po as po
JOIN adm_mst_po_account as poa 
ON po.po_id = poa.po_id AND poa.academic_struct_id = 181
LEFT JOIN adm_mst_po_program as pop
ON pop.po_id = po.po_id AND pop.university_program_id = 11
WHERE po.is_active = 'y' AND ((po.is_pso = 'n' AND  pop.po_program_id IS null) OR (po.is_pso = 'y' AND pop.university_program_id = 11 AND pop.is_deleted = 'y')); */


    $university_program = UniversityProgramModel::where('university_program_id',$request->university_program_id)->first();//dd($university_program->academic_struct_id);

    $university_program_id = $request->university_program_id;

    $academic_struct_id = $university_program->academic_struct_id;


    $parent_academic_structure_id = CommonModel::parentAccountStructure($academic_struct_id);

      $results = PoModel::from('adm_mst_po as po')
    // ->join('adm_mst_po_account as poa', function ($join) use ($parent_academic_structure_id) {
    //     $join->on('po.po_id', '=', 'poa.po_id');
    //     if(!empty($parent_academic_structure_id))
    //     {
    //       $join = $join->whereIn('poa.academic_struct_id',$parent_academic_structure_id);
    //     }
    // })
    ->leftJoin('adm_mst_po_program as pop', function ($join) use ($university_program_id) {
        $join->on('pop.po_id', '=', 'po.po_id')
             ->where('pop.university_program_id', '=', $university_program_id);
    })
    ->where('po.is_active', '=', 'y')
    ->where('po.degree_type_id', $university_program->degree_type_id)
    ->where(function ($query) use ($university_program_id) {
        $query->where(function ($q) {
            $q->where('po.is_pso', '=', 'n')
              ->whereNull('pop.po_program_id');
        })
        ->orWhere(function ($q) use ($university_program_id) {
            $q->where('po.is_pso', '=', 'y')
              ->where('pop.university_program_id', '=', $university_program_id)
              ->where('pop.is_deleted', '=', 'y');
        });
    })
    ->select('po.*')
    ->get();

      return DataTables::of($results)
              ->addIndexColumn()
              ->addColumn('description', function($row){
                    $btn = '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="'.$row->description.'">'.$row->description.'</span>';
                    return $btn;
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">
                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->po_id.'" </a>
                              <div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->po_id.'" data-title="'.$row->description.'" action="'.route("courseprogram.delete",$row->po_id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>
                            </div>
                          </div>';
                  
                  return $btn;
              })
              ->rawColumns(['description'])
              ->make(true);

      

      

     return response()->json($records);
    }
  }

  public function getPSOExamAjax(Request $request,$university_program_id)
  {
    if($request->ajax()) {

      $university_program = UniversityProgramModel::where('university_program_id',$request->university_program_id)->first();

      $university_program_id = $request->university_program_id;

      $academic_struct_id = $university_program->academic_struct_id;

      $parent_academic_structure_id = CommonModel::parentAccountStructure($academic_struct_id);

      $results = PoModel::from('adm_mst_po AS po')
    // ->join('adm_mst_po_account AS poa', function ($join) use ($parent_academic_structure_id) {

    //     $join->on('po.po_id', '=', 'poa.po_id');
    //     if(!empty($parent_academic_structure_id))
    //     {
    //       $join = $join->whereIn('poa.academic_struct_id',$parent_academic_structure_id);
    //     }
    // })
    ->join('adm_mst_po_program AS pop', function ($join) use ($university_program_id) {
        $join->on('pop.po_id', '=', 'po.po_id')
             ->where('pop.university_program_id', $university_program_id);
    })
    ->where('po.is_active', '=', 'y')
    ->where('pop.is_deleted', '=', 'n')
    ->select('po.*','pop.po_order','pop.po_program_id','pop.is_active As pos_is_active')
    //->orderBy('po.is_pso', 'asc')
    ->orderBy('pop.po_order', 'asc')
    ->get();


      

      return DataTables::of($results)
              ->addIndexColumn()
              ->addColumn('description', function($row){
                    $btn = '<span data-bs-toggle="tooltip" data-bs-placement="top" data-bs-original-title="'.$row->description.'">'.$row->description.'</span>';
                    return $btn;
              })
              ->addColumn('sl_no', function($row){
                if($row->is_pso == 'y')
                {
                  $btn = '<span>PSO'.$row->po_order.'</span>';
                }
                else
                {
                  $btn = '<span>PO'.$row->po_order.'</span>';
                }
                    
                    return $btn;
              })
              ->addColumn('action', function($row) use ($university_program_id){

                      $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';

                            $btn .= '<a href="javascript:;" class="dropdown-item change_status_po" data-id="'.$row->po_program_id.'" data-action="'.route('program.change_status_program_outcomes').'" data-inverse-status="'.($row->pos_is_active=='n' ? "y" : "n").'">'.($row->pos_is_active=='n' ? "Activate" : "Inactivate").'</a>';

                            $btn .= '<div class="dropdown-divider"></div>
                                  
                                  <a href="javascript:;" data-university_program_id="'.$university_program_id.'" class="dropdown-item form_delete_po_program" data-id="'.$row->po_program_id.'" data-title="PO'.$row->po_order.'" data-action="'.route("program.delete_po_program",$row->po_program_id).'">Delete</a>
                                  '; 


                        $btn .= '</div>
                          </div>';
                  
                  return $btn;
              })
              ->rawColumns(['action','description','sl_no'])
              ->make(true);

      

      

     return response()->json($records);
    }
  }

  public function assignProgramOutcomes(Request $request,$university_program_id)
  {


    if($request->isMethod('post')) {

      if($request->input('is_submit') == 'delete')
      {
        $validator = Validator::make($request->all(), [
    
        'po_id'=>'required'
      ]);
      }
      else
      {
        $validator = Validator::make($request->all(), [
        'po_id' => 'required',
        
      ]);

      }

      if ($validator->fails()) {

        if($request->ajax())
        {
          return response()->json([

            'error' => $validator->errors()->all()

          ]);
        }
        else
        {
      
          return redirect()
          ->back()
          ->withErrors($validator)
          ->withInput();
        }
      }

      
     
      try {


        $saveData = array();
        $insertId = 0;
        $is_delete = 0;
        $is_insert = 0;
        $is_update = 0;

        $po_id_array = $request->input('po_id');
        $university_program_id = $university_program_id;
        DB::beginTransaction();
        $saveData = array();


        if($request->input('is_submit') == 'delete')
        {
            foreach ($po_id_array as $key => $value)
            {
              
              $data = PoProgramModel::where('university_program_id',$university_program_id)
              ->where('po_program_id',$value)->first();
              $input = array(
                'is_deleted' => 'y'
              );
              if(isset($data))
              {
                $data->update($input);
                ActivityLog::create_activity_log('delete', 'PO Program', '-100');          
              }

              $data_po = PoModel::where('po_program_id',$value)->first();

              if(isset($data_po))
              {
                if($data_po->is_pso == 'n')
                {//dd('123');
                  $data_po_program_for_delete = PoProgramModel::where('university_program_id',$university_program_id)->where('po_id',$value)->first();
                  if($data_po_program_for_delete) {
                      $data_po_program_for_delete->delete(); // Soft delete
                      ActivityLog::create_activity_log('delete', 'PO Program', '-100');          
                  }
                }
              }


              // $data_po = PoModel::where('po_id',$value)->first();
              // $input_po = array(
              //   'is_pso' => 'y'
              // );
              // $data_po->update($input_po);

              $is_delete = 1;
            }
        }
        else
        {

          foreach ($po_id_array as $key => $value) {
            
            $data = PoProgramModel::where('university_program_id',$university_program_id)
              ->where('po_id',$value)->first();
            if((isset($data)))
            {
              $input = array(
                'is_deleted' => 'n'
              );
              $data->update($input);
              ActivityLog::create_activity_log('update', 'PO Program', '-100');          
              $is_update = 1;
            }
            else
            {

              $results = PoProgramModel::where('university_program_id',$university_program_id)->where('client_id', '=' , Auth::User()->client_id)
                                ->orderBy('po_program_id','desc')->limit(1)->first();


                            if((isset($results->po_order)) && ($results->po_order > 0))
                            {
                            $ore = $results->po_order;
                            }
                            else
                            {
                            $ore = 0;
                            }
                            $po_new_order = ($ore + 1);
                            //$new_name = 'CO' . $po_new_order;


              $input = array(
              'po_id'                => $value,
              'university_program_id' => $university_program_id,
              'client_id'           => Auth::User()->client_id,
              'created_by'          => Auth::User()->id,
              'updated_by'          => Auth::User()->id,
              'po_order'            => $po_new_order
              );
              $data_pro = PoProgramModel::create($input);
              $poProgramId = $data_pro->po_program_id;
              ActivityLog::create_activity_log('create', 'PO Program', $poProgramId);
              $is_update = 1;
            }

DB::commit();
          }    

        }

        
 


        if($insertId||$is_delete||$is_update)
        {


         
         

          if($request->ajax())
          {
          return true;
          }
          else
          {
            if($is_delete==1)
            {
              Session::flash('success',trans('flash.DeletedSuccessfully',['title'=>'Data form POs']));
              return redirect(Route('program.po',$university_program_id));
            }
            // else
            // {
            //   //dd('not deleted');
            //   Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.ShowFilesstudent')]));
            //   Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.ShowFilesstudent').' in '.$this->data['per_info']->name]));
            //   return redirect(Route('program.po',$university_program_id));
            // }

            if($is_update==1)
            {//dd('not deleted');
              Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.POs')]));
              Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>__('adminstaticword.POs')]));
              return redirect(Route('program.po',$university_program_id));
            }
            
          }
        }
     
        else
        {
          Session::flash('error',trans('flash.AddErorr'));
          return redirect(Route('program.po',$university_program_id));
        }

      }
      catch(\Throwable  $e){ 

        DB::rollback(); 

        Session::flash('error',trans('flash.AddErorr'));
        return redirect(Route('program.po',$university_program_id));
      }
    }

    
  }

  public function export_criteria(Request $request)
  {
    $this->data['columns'] = [
      'program_id'      => 'Program ID',
      'program_title'   => 'Program Title',
      'level_of_study'  => 'Level of Study',
      'degree_type'     => 'Degree Type',
      'duration'        => 'Duration',
      'department'      => 'Department',
      'department_code' => 'Department Code',
      'school'          => 'School',
      'school_code'     => 'School Code',
      'status'          => 'Status'
    ];
    $formHtml = view(view_admin.'.university_program.export_criteria', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('universityprogram.export')]);
  }

  public function export(Request $request)
  {
    $file_name="program_report_".time().".xls";
    ob_end_clean();
    ob_start();
    return Excel::download(new ProgramReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
  }

  public function change_status_program_outcomes(Request $request)
  {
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
              $data = PoProgramModel::where('po_program_id',$request->id)->first();
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'PO Program', $request->id);          
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.POs'),'title'=>'PO'.$data->po_order];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }
  public function delete_po_program(Request $request, $id)
  {
    if($request->ajax()) {
      DB::beginTransaction();
      try {

          $data = PoProgramModel::where('po_program_id',$request->id)->first();
          $old_data = $data;

          // Check foreign key references before deletion
          $tableName = 'adm_mst_po_program';
          $primaryKeyValue = $data->po_program_id;
          
          $possibleForeignKeys = [
              'po_program_id',
              'po_id',
          ];
          
          $foreignKeyReferences = MasterSetupTableCheck::checkForeignKeysWithDescribe(
              $possibleForeignKeys, 
              $primaryKeyValue, 
              $tableName
          );

          if(!empty($foreignKeyReferences)) {
              DB::rollback();
              $errorMessage = "This parameter cannot be deleted because it is already being used elsewhere in the system. Please remove or update its usage first before trying again.";
              
              return \Response::json([
                  'status' => 'false', 
                  'error' => $errorMessage,
                  'foreign_key_references' => $foreignKeyReferences
              ]);
          }

          $data->delete();
          ActivityLog::create_activity_log('delete', 'PO Program', $request->id);          
          DB::commit();

          DB::beginTransaction();
          $result = PoProgramModel::from('adm_mst_po_program as pop')          
          ->join('adm_mst_university_program as up','up.university_program_id','pop.university_program_id')
          ->where('pop.university_program_id',$request->university_program_id)
          ->select('pop.po_program_id','pop.po_id','pop.po_order','pop.university_program_id')
          ->orderBy('pop.po_program_id','asc')
          ->get();
          if(isset($result) && (count($result)>0))
          {
            foreach($result as $ind => $po_val)
            {
                if(isset($po_val->po_program_id))
                {
                    $newind = $ind + 1;
                    $re = PoProgramModel::from('adm_mst_po_program as po')
                      ->where('po.po_id', $po_val->po_id)
                      ->where('po.client_id', Auth::User()->client_id)
                      ->where('po.university_program_id', $request->university_program_id)
                      ->where('po.po_program_id', $po_val->po_program_id)
                      ->update(['po_order' => $newind]);
                }
            }
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Po')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>'PO'.$data->po_order])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }


}
