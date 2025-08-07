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

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;
use App\MstCourse;
use App\courseStudentTempModel;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Setting;
use App\UniversityProgramModel;
use App\Models\UniversityProgramCourseModel;
use App\CommonModel;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\ActivityLog;

class DepartmentController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {
    
    if ($request->ajax()) {
      try
      {
        $childAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
        
        $department = AcademicStructModel::where(['academic_type_id' => 2, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);

        if(!empty($childAccount))
        {
          $department = $department->whereIn('academic_struct_id',$childAccount);
        }

        if($request->name) {
          $department = $department->where('name', 'like', '%' . $request->name . '%');
        }
        if($request->status != '') {
            $department = $department->where('is_active', $request->status);
        }
        
        $department = $department->orderBy('adm_tran_academic_struct.academic_struct_id', 'desc');

        $department = $department->select(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id', 'is_active']);
        
        if($request->input('search.value')){
          $department = $department->get();
        }
        //dd($department);
        return DataTables::of($department)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('department.programList',$row->department_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->department_name.'</a>';
                return $name;
              })
              ->addColumn('erp_id', function($row){
                $name = $row->erp_id ?? '<span class="badge bg-label-danger">N/A</span>';                
                return $name;
              })
              ->addColumn('action', function($row){
                $btn = '';
                if(permissionCheck(['program_list','All Permission'])){
                  $btn = '<a href="'.route('department.programList',$row->department_id).'" class="btn btn-primary btn-sm"  data-title=" '. __('adminstaticword.Department').'">'. __('adminstaticword.View').' '. __('adminstaticword.Programs').'</a>';
                }
                return $btn;
              })
              ->rawColumns(['action','name','erp_id'])
              ->make(true);

      }
      catch(Exception $e)
      {
        return null;
      }        
    } else {
      if(!permissionCheck(['department_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      return view(theme_admin.'.department.index');
    }
  }

  public function courseList(Request $request, $program_id = null){

    try{
        $term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
        if(empty($term)){
          $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->first('term_id');
        }
        $sql = 'SELECT
                up.university_program_id
                ,up.name as up_name
                ,up.academic_struct_id as department_id
                ,upc.university_program_course_id
                ,upc.mst_courses_id
                ,c.course_name as course_name
                ,c.*
                ,ct.name as course_type_name
                ,p.program_id as sem_id
                ,p.name as sem_name
                ,cc.number_of_core_course
                ,cc.number_of_elective_course
                ,upcs.no_of_section
            FROM
                adm_mst_university_program AS up
                JOIN adm_mst_university_program_course as upc ON upc.university_program_id = up.university_program_id
                JOIN adm_mst_university_program_course_semester as upcs ON upcs.university_program_course_id = upc.university_program_course_id
                JOIN adm_mst_courses as c ON c.mst_courses_id = upc.mst_courses_id
                JOIN adm_mst_program as p ON p.program_id = upcs.program_id
                LEFT JOIN adm_mst_course_type as ct ON ct.course_type_id = c.course_type_id
                LEFT JOIN adm_tran_course_criteria as cc ON cc.university_program_id = up.university_program_id AND cc.program_id = p.program_id
            WHERE
                upc.is_active = "y" AND up.university_program_id = '.$program_id.'
            ORDER BY up.university_program_id,p.program_id';


        $result = DB::select($sql);
        //dd($result);
        $result_set = [];
        if(!empty($result)){
          foreach($result as $key => $val){
            $result_set[$val->sem_name][] = $val;
          }
        }
        $department_id = !empty($result) ? $result[0]->department_id : null;

        $this->data['course_list'] = $result_set;
        $this->data['program_id'] = $program_id;
        $this->data['department_id'] = $department_id; 

        if(isset($result[0]->up_name) && $result[0]->up_name!="")
        {
          $this->data['program_name'] = $result[0]->up_name;
        }
        else
        {
          $this->data['program_name'] = '';
        }
        
      }
      catch(Exception $e)
      {
        return null;
      } 



      return view(theme_admin.'.department.course_list', $this->data);

  }


  // Modified By Amit on 06-08-2024
  public function AssignNewCourse(Request $request, $program_id = null)
  {
    if ($request->ajax()) {
      try {
        //Account Structure
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

        //Get Semester Nature ID
        $semesterNatureId = DB::table('adm_mst_program as p')
                              ->join('adm_mst_university_program as up', 'p.program_id', '=', 'up.duration')
                              ->join('adm_mst_semester_type as st', 'p.semester_type_id', '=', 'st.semester_type_id')
                              ->where('up.university_program_id', $program_id)
                              ->where('p.client_id', Auth::user()->client_id)
                              ->where('p.is_active', 'y')
                              ->value('st.semester_nature_id');

        //Get Semester Type IDs
        $semesterTypeIds =  DB::table('adm_mst_semester_type')->where('semester_nature_id', $semesterNatureId)->pluck('semester_type_id')->toArray();

        //Get Semester Lists
        $programList = DB::table('adm_mst_program')
              ->whereIn('semester_type_id', $semesterTypeIds)
              ->where('client_id', Auth::user()->client_id)
              ->where('is_active', 'y')
              ->get();

        $assign_new_course  = DB::table('adm_mst_courses as mc')
                                ->leftJoin('adm_mst_university_program_course as upc', function($join) use ($program_id) {
                                  $join->on('upc.mst_courses_id', '=', 'mc.mst_courses_id')
                                      ->where('upc.university_program_id', '=', $program_id);
                                })
                                ->whereNull('upc.mst_courses_id')
                                ->where('mc.client_id', '=', Auth::user()->client_id)
                                ->where('mc.is_deleted', '!=', 'y')
                                ->when(isset($parentChildAccount) && !empty($parentChildAccount), function($query) use ($parentChildAccount) {
                                  $query->whereIn('mc.academic_struct_id', $parentChildAccount);
                                })
                                // Apply condition if 'Course Name' filter is provided
                                ->when($request->course_name, function($q) use ($request) {
                                  $q->where('mc.course_name','like','%'.$request->course_name.'%');
                                })
                                // Apply condition if 'Course Code' filter is provided
                                ->when($request->code, function($q) use ($request) {
                                  $q->where('mc.course_code','like','%'.$request->code.'%');
                                })
                                ->groupBy('mc.mst_courses_id')
                                ->select('mc.mst_courses_id', 'mc.course_name as course_name', 'mc.course_code');
        return DataTables::of($assign_new_course)
          ->addIndexColumn()
          ->addColumn('course_name', function($row) {
            return $row->course_name.' -<strong>('.$row->course_code.')</strong>';
          })
          ->addColumn('semester', function($row) use ($programList) {
            $html = '<select id="program_id_'.$row->mst_courses_id.'" name="program_id['.$row->mst_courses_id.'][]" class="form-select select2"  data-coursetitle="'.$row->course_name.'" data-allow-clear="true" data-placeholder="'.__('adminstaticword.Select').' '.__('adminstaticword.Semester').'" multiple>';
            $html .= "<option value=''>Select Semester</option>";
            foreach($programList as $key=>$value)
            {
              $html .= "<option value=".$value->program_id.">".$value->name."</option>";
            }
            $html .= "</select>";
            return $html;
          })
          ->rawColumns(['course_name','semester'])
          ->make(true);
      }
      catch(Exception $e)
      {
        return null;
      }
    }
    else {
      $this->data['program_id'] = $program_id;
      return view(theme_admin.'.department.assign_new_course', $this->data);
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
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'academic_group_id' => 'required',
        'academic_struct_id' => 'required'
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
            'description' => ($request->description ? $request->description : NULL),
            'academic_group_id' => $request->academic_group_id,
            'academic_struct_id' => $request->academic_struct_id,
            'degree_type_id' => ($request->degree_type_id ? $request->degree_type_id : NULL),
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
          $data = ProgramModel::create($input);
          $data->save();
          $insertId = $data->program_id;
          ActivityLog::create_activity_log('create', 'Program', $insertId);

          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Semester')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.Semester');
      if(Auth::user()->academic_group_id)
      {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {

        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        
      }
      $this->data['setting'] = Setting::first();
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $formHtml = view(theme_admin.'.course_program.form', $this->data)->render();;
      return \Response::json(['html'=>$formHtml, 'action'=>route('courseprogram.create')]);
    }
  }

  /**
   * Program Update
   *
   * @param  \Illuminate\Http\Request  $request
   * @return json response
  */

  public function update(Request $request, $id) {
 
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'academic_group_id' => 'required',
        'academic_struct_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return response()->json(['status'=>0, 'message'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $setting = Setting::first();
          $data = ProgramModel::where('program_id',$id)->first();
          $input = array(
            'name'        => $request->name,
            'description' => ($request->description ? $request->description : NULL),
            'academic_group_id' => $request->academic_group_id,
            'academic_struct_id' => $request->academic_struct_id,
            'degree_type_id' => ($request->degree_type_id ? $request->degree_type_id : NULL),
            'client_id'   => Auth::User()->client_id,
            'is_active'   => 'y',
            'updated_by'  => Auth::User()->id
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
          ActivityLog::create_activity_log('update', 'Program', $id);
          
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Semester')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$request->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Update').' '.__('adminstaticword.Semester');
      $this->data['row'] = ProgramModel::where('client_id',Auth::user()->client_id)->where('program_id',$id)->first();
      if(Auth::user()->academic_group_id)
      {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      $this->data['setting'] = Setting::first();
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
      $formHtml = view(theme_admin.'.course_program.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('courseprogram.update',$id)]);


    }
  }

   // Modified By Amit on 06-08-2024
  public function assignCourseToProgram(Request $request){
    $university_program_id = $request->input('university_program_id');
    $mst_courses_id = $request->input('mst_courses_id');
    //dd($mst_courses_id, $request->input('program_id'));
    $data_set = []; $sem_data = [];
    DB::beginTransaction();
    try {
       
        if(!empty($mst_courses_id)){
          foreach($mst_courses_id as $id){
            $data_set = [
              'mst_courses_id' => $id,
              'university_program_id' => $university_program_id,              
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id
            ];

            $upc_id = UniversityProgramCourseModel::insertGetId($data_set);
            ActivityLog::create_activity_log('create', 'University Program Course', $upc_id);

            // Semester  //
            if(!empty($request->input('program_id')[$id])){
              foreach($request->input('program_id')[$id] as $key => $value){
                $sem_data = [
                  'university_program_course_id' => $upc_id,
                  'program_id' => $value,
                  'client_id' => Auth::user()->client_id,
                  'created_by' => Auth::user()->id
                ];

                $upcs_id = UniversityProgramCourseSemesterModel::insertGetId($sem_data);
                ActivityLog::create_activity_log('create', 'University Program Course Semester', $upcs_id);
              }
            }


          }
        } else {
          Session::flash('error','Please select course');
        }
        //echo "<pre>";print_r($data_set);dd();
      if(!empty($data_set)){
        if($upc_id && $upcs_id){
          DB::commit();
          Session::flash('success','Course has been asssigned successfully');
          return redirect()->route('department.courseList', ['program_id' => $university_program_id]);
        } else {
          Session::flash('error','Some error occurred. Please try again');
          return redirect()->back();
        }
      } else {
        Session::flash('error','Some error occurred. Please try again');
        return redirect()->back();
      }

    }
    catch(Exception $e) {
      DB::rollback(); 
      Session::flash('error', 'An error occurred: ' . $e->getMessage());
      //return back();
      return redirect()->back();
    }
  }

  //Update Course Criteria
  public function updateCourseCriteria(Request $request, $program_id, $semester_id)
  {
    $course_criteria = DB::table('adm_tran_course_criteria')->where('client_id',Auth::User()->client_id)->where('university_program_id',$program_id)->where('program_id',$semester_id);
    $program = UniversityProgramModel::where('university_program_id', $program_id)->first();
    $semester = ProgramModel::where('program_id', $semester_id)->first();
    if($request->isMethod('post')) {
      $request->validate([
        'number_of_core_course' => 'required',
        'number_of_elective_course' => 'required'
      ]);
    
      try {
        DB::beginTransaction();
        $input = array(
          'number_of_core_course'     => $request->number_of_core_course,
          'number_of_elective_course' => $request->number_of_elective_course,
          'client_id'						      => Auth::User()->client_id
        );
        if($course_criteria->exists()) {
          $criteria_id = $course_criteria->first()->course_criteria_id;
          $input['updated_by'] = Auth::User()->id;
          $course_criteria->update($input);
          ActivityLog::create_activity_log('update', 'Course Criteria', $criteria_id); 
        } else {
          $input['university_program_id'] = $program_id;
          $input['program_id'] = $semester_id;
          $input['created_by'] = Auth::User()->id;
          $insertId=DB::table('adm_tran_course_criteria')->insertGetId($input);
          ActivityLog::create_activity_log('create', 'Course Criteria', $insertId); 

        } 
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>'Course Criteria']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$semester->name]));
        return redirect()->route('department.courseList',$program_id);
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
      
    } else {
      $this->data['row'] = $course_criteria->first();
      $this->data['program'] = $program;
      $this->data['semester'] = $semester;
      $formHtml = view(theme_admin.'.department.update_course_criteria_form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('department.updateCourseCriteria',[$program_id,$semester_id])]);
    }
  }

  public function updateSectionNumber(Request $request, $upc_id)
  {
    $course = DB::table('adm_mst_university_program_course')->where('university_program_course_id', $upc_id)->first();

    $university_program_id = $course->university_program_id;

    if ($request->isMethod('post')) {
      $manual_order = DB::table('adm_mst_section')->where('client_id', Auth::user()->client_id)->max('manual_order');

      $validator = Validator::make($request->all(), [
        'no_of_section' => 'required',
      ]);

      $validator->after(function ($validator) use ($request, $manual_order) {
        if ($request->no_of_section > $manual_order) {
          $validator->errors()->add('no_of_section', "You cannot assign more than {$manual_order} sections.");
        }
      });

      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }


      try {
        DB::beginTransaction();
        $input = [
          'no_of_section' => $request->no_of_section,
          'client_id'     => Auth::user()->client_id,
        ];

        $existing = DB::table('adm_mst_university_program_course_semester')->where('client_id', Auth::user()->client_id)->where('university_program_course_id', $upc_id)->first();

        if ($existing) {
          $input['updated_by'] = Auth::user()->id;
          DB::table('adm_mst_university_program_course_semester')->where('university_program_course_semester_id', $existing->university_program_course_semester_id)->update($input);
          ActivityLog::create_activity_log('update', 'Course Section', $existing->university_program_course_semester_id);
        } else {
            $input['university_program_course_id'] = $upc_id;
            $input['program_id'] = $university_program_id;
            $input['created_by'] = Auth::user()->id;

            $insertId = DB::table('adm_mst_university_program_course_semester')->insertGetId($input);

            ActivityLog::create_activity_log('create', 'Course Section', $insertId);
        }
        DB::commit();
        Session::flash('success', trans('flash.Updated', ['module' => 'Section Number']));
        return redirect()->route('department.courseList', $university_program_id);
      } catch (Exception $e) {
          DB::rollBack();
          return back()->withErrors($e->getMessage());
      }
    } else {
        $this->data['row'] = DB::table('adm_mst_university_program_course_semester')->where('client_id', Auth::user()->client_id)->where('university_program_course_id', $upc_id)->select('no_of_section')->first();
        $this->data['program'] = $university_program_id;
        $this->data['upc_id'] = $upc_id;
        $formHtml = view(theme_admin .'.department.upsert_section', $this->data)->render();

        return \Response::json(['html' => $formHtml, 'action' => route('department.updateSectionNumber', [$upc_id])]);
    }
  }

  public function addSectionNumber(Request $request, $program_id, $sem_id)
  {
    $section = DB::table('adm_mst_university_program_course_semester AS upcs')
      ->join('adm_mst_university_program_course AS upc', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
      ->where('upc.university_program_id', $program_id)
      ->where('upcs.program_id', $sem_id)
      ->where('upcs.client_id', Auth::user()->client_id)
      ->select('upcs.*')
      ->get();

    if ($request->isMethod('post')) {
      $manual_order = DB::table('adm_mst_section')->where('client_id', Auth::user()->client_id)->max('manual_order');

      $validator = Validator::make($request->all(), [
        'no_of_section' => 'required',
      ]);

      $validator->after(function ($validator) use ($request, $manual_order) {
        if ($request->no_of_section > $manual_order) {
          $validator->errors()->add('no_of_section', "You cannot assign more than {$manual_order} sections.");
        }
      });

      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }

      try {
        DB::beginTransaction();

        foreach ($section as $value) {
          $upc_id = $value->university_program_course_id;
          $input = [
            'no_of_section' => $request->no_of_section
          ];

          $existing = DB::table('adm_mst_university_program_course_semester')->where('client_id', Auth::user()->client_id)->where('university_program_course_id', $upc_id)->first();

          if ($existing) {
            $input['updated_by'] = Auth::user()->id;
            DB::table('adm_mst_university_program_course_semester')->where('university_program_course_semester_id', $existing->university_program_course_semester_id)->update($input);
            ActivityLog::create_activity_log('update', 'Course Section', $existing->university_program_course_semester_id);
          }
        }

        DB::commit();
        Session::flash('success', trans('flash.Updated', ['module' => 'Section Number']));
        return redirect()->back();
      } catch (Exception $e) {
          DB::rollBack();
          return back()->withErrors($e->getMessage());
      }
    } else {
      $this->data['sem_id'] = $sem_id;
      $this->data['program_id'] = $program_id;
      $this->data['row'] = $section->first();
      $formHtml = view(theme_admin .'.department.upsert_section', $this->data)->render();
      return response()->json(['html' => $formHtml,'action' => route('department.addSectionNumber', [$program_id, $sem_id])]);
    }
  }
}