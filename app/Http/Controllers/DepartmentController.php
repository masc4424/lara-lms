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
use App\SemesterTypeModel;
use App\Models\UniversityProgramSemesterElectiveGroup;
use App\Models\UniversityProgramSemesterElectiveGroupCourse;
use App\Models\UniversityProgramCourseSemesterModel;
use App\Models\ActivityLog;
use App\Models\AlphaNumaric;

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

        $department = $department->select(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id', 'erp_id', 'is_active']);
        
        if($request->input('search.value')){
          $department = $department->get();
        }
        if(permissionCheck(['program_list','All Permission'])){
          $program_list = true;
        } else{
          $program_list = false;
        }
        //dd($department->get()->toArray());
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
              ->addColumn('action', function($row) use($program_list){
                $btn = '';
                if($program_list){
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

  public function courseList(Request $request, $program_id = null)
  {
    try{
      $term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
      if(empty($term)){
        $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->first('term_id');
      }
      $sql = 'SELECT
              up.university_program_id
              ,CONCAT(up.name, " (", up.code, ")") AS up_name
              ,up.academic_struct_id as department_id
              ,upc.university_program_course_id
              ,upc.mst_courses_id
              ,c.course_name as course_name
              ,c.*
              ,ct.name as course_type_name
              ,p.program_id as sem_id
              ,upcs.university_program_course_id
              ,p.name as sem_name
              ,cc.number_of_core_course
              ,cc.number_of_elective_course
              ,upcs.no_of_section
              ,upseg.university_program_semester_elective_group_id as elective_group_id
              ,upseg.group_name as elective_group_name
              ,upseg.number_of_selectrive_subject as no_selectrive_subject
              ,an.name as alpha_group_name
              ,if(upseg.university_program_semester_elective_group_id is null,"cc",upseg.university_program_semester_elective_group_id) as group_name

          FROM
              adm_mst_university_program AS up
              JOIN adm_mst_university_program_course as upc ON upc.university_program_id = up.university_program_id
              JOIN adm_mst_university_program_course_semester as upcs ON upcs.university_program_course_id = upc.university_program_course_id
              JOIN adm_mst_courses as c ON c.mst_courses_id = upc.mst_courses_id
              JOIN adm_mst_program as p ON p.program_id = upcs.program_id
              left join adm_mst_university_program_semester_elective_group_course as upsegc 
                on upsegc.university_program_course_semester_id = upcs.university_program_course_semester_id
              left join adm_mst_university_program_semester_elective_group as upseg on upseg.university_program_semester_elective_group_id = upsegc.university_program_semester_elective_group_id
              LEFT JOIN alpha_numaric as an ON an.id = upseg.group_name
              LEFT JOIN adm_mst_course_type as ct ON ct.course_type_id = c.course_type_id
              LEFT JOIN adm_tran_course_criteria as cc ON cc.university_program_id = up.university_program_id AND cc.program_id = p.program_id
          WHERE
              upc.is_active = "y" AND up.university_program_id = '.$program_id.'
          ORDER BY up.university_program_id,p.program_id,c.is_elective_course,group_name';


      $result = DB::select($sql);

      // dd($result);

      $electiveGroupsSql = 'SELECT 
              upseg.university_program_semester_elective_group_id as elective_group_id,
              upseg.group_name as elective_group_name,
              an.name as alpha_group_name,
              p.program_id as sem_id,
              p.name as sem_name
          FROM 
              adm_mst_university_program_semester_elective_group as upseg
              JOIN adm_mst_program as p ON p.program_id = upseg.program_id
              LEFT JOIN alpha_numaric as an ON an.id = upseg.group_name
          WHERE 
              upseg.university_program_id = '.$program_id.'
          ORDER BY p.program_id, upseg.university_program_semester_elective_group_id';
      
      $allElectiveGroups = DB::select($electiveGroupsSql);
      
      $result_set = [];
      if(!empty($result)){
        foreach($result as $key => $val){
          $group_key = ($val->is_elective_course === 'n') ? 'cc' : $val->group_name;
          $result_set[$val->sem_name][$val->is_elective_course][$group_key][] = $val;
        }
      }

      if(!empty($allElectiveGroups)){
        foreach($allElectiveGroups as $group){
          if(!isset($result_set[$group->sem_name]['y'][$group->elective_group_id])){
            $result_set[$group->sem_name]['y'][$group->elective_group_id] = [
              (object)[
                'elective_group_id' => $group->elective_group_id,
                'elective_group_name' => $group->elective_group_name,
                'alpha_group_name' => $group->alpha_group_name,
                'sem_id' => $group->sem_id,
                'is_empty_group' => true
              ]
            ];
          }
        }
      }

      // dd($result_set);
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
        $semesterNatureId = ProgramModel::from('adm_mst_program as p')
                              ->join('adm_mst_university_program as up', 'p.program_id', '=', 'up.duration')
                              ->join('adm_mst_semester_type as st', 'p.semester_type_id', '=', 'st.semester_type_id')
                              ->where('up.university_program_id', $program_id)
                              ->where('p.client_id', Auth::user()->client_id)
                              ->where('p.is_active', 'y')
                              ->value('st.semester_nature_id');

        //Get Semester Type IDs
        $semesterTypeIds =  SemesterTypeModel::where('semester_nature_id', $semesterNatureId)->pluck('semester_type_id')->toArray();

        //Get Semester Lists
        $programList = ProgramModel::whereIn('semester_type_id', $semesterTypeIds)
              ->where('client_id', Auth::user()->client_id)
              ->where('is_active', 'y')
              ->get();

        $assign_new_course  = MstCourse::from('adm_mst_courses as mc')
                                ->leftJoin('adm_mst_university_program_course as upc', function($join) use ($program_id) {
                                  $join->on('upc.mst_courses_id', '=', 'mc.mst_courses_id')
                                      ->where('upc.university_program_id', '=', $program_id);
                                })
                                ->leftJoin('adm_mst_course_type as ct', function($join) {
                                    $join->on('ct.course_type_id', '=', 'mc.course_type_id');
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
                                ->select('mc.mst_courses_id', 'mc.course_name as course_name', 'mc.course_code', 'ct.name as course_type_name', 'mc.is_elective_course as type');
                                // dd($assign_new_course);
        return DataTables::of($assign_new_course)
          ->addIndexColumn()
          ->addColumn('course_name', function($row) {
            return $row->course_name.' -<strong>('.$row->course_code.')</strong>';
          })
          ->addColumn('semester', function($row) use ($programList) {
            $html = '<select id="program_id_'.$row->mst_courses_id.'" name="program_id['.$row->mst_courses_id.'][]" class="form-select select2DT"  data-coursetitle="'.$row->course_name.'" data-allow-clear="true" data-placeholder="'.__('adminstaticword.Select').' '.__('adminstaticword.Semester').'" multiple>';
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
  // public function assignCourseToProgram(Request $request){
  //   $university_program_id = $request->input('university_program_id');
  //   $mst_courses_id = $request->input('mst_courses_id');
  //   //dd($mst_courses_id, $request->input('program_id'));
  //   $data_set = []; $sem_data = [];
  //   DB::beginTransaction();
  //   try {
       
  //       if(!empty($mst_courses_id)){
  //         foreach($mst_courses_id as $id){
  //           $data_set = [
  //             'mst_courses_id' => $id,
  //             'university_program_id' => $university_program_id,              
  //             'client_id' => Auth::user()->client_id,
  //             'created_by' => Auth::user()->id
  //           ];

  //           $upc_id = UniversityProgramCourseModel::insertGetId($data_set);
  //           ActivityLog::create_activity_log('create', 'University Program Course', $upc_id);

  //           // Semester  //
  //           if(!empty($request->input('program_id')[$id])){
  //             foreach($request->input('program_id')[$id] as $key => $value){
  //               $sem_data = [
  //                 'university_program_course_id' => $upc_id,
  //                 'program_id' => $value,
  //                 'client_id' => Auth::user()->client_id,
  //                 'created_by' => Auth::user()->id
  //               ];

  //               $upcs_id = UniversityProgramCourseSemesterModel::insertGetId($sem_data);
  //               ActivityLog::create_activity_log('create', 'University Program Course Semester', $upcs_id);
  //             }
  //           }


  //         }
  //       } else {
  //         Session::flash('error','Please select course');
  //       }
  //       //echo "<pre>";print_r($data_set);dd();
  //     if(!empty($data_set)){
  //       if($upc_id && $upcs_id){
  //         DB::commit();
  //         Session::flash('success','Course has been asssigned successfully');
  //         return redirect()->route('department.courseList', ['program_id' => $university_program_id]);
  //       } else {
  //         Session::flash('error','Some error occurred. Please try again');
  //         return redirect()->back();
  //       }
  //     } else {
  //       Session::flash('error','Some error occurred. Please try again');
  //       return redirect()->back();
  //     }

  //   }
  //   catch(Exception $e) {
  //     DB::rollback(); 
  //     Session::flash('error', 'An error occurred: ' . $e->getMessage());
  //     //return back();
  //     return redirect()->back();
  //   }
  // }

  public function assignCourseToProgram(Request $request)
  {
    $university_program_id = $request->input('university_program_id');
    $mst_courses_id = $request->input('mst_courses_id');

    $data_set = [];
    $sem_data = [];

    DB::beginTransaction();
    try {
      if (!empty($mst_courses_id)) {
        foreach ($mst_courses_id as $id) {
          $data_set = [
              'mst_courses_id' => $id,
              'university_program_id' => $university_program_id,
              'client_id' => Auth::user()->client_id,
              'created_by' => Auth::user()->id
          ];

          $upc_id = UniversityProgramCourseModel::insertGetId($data_set);
          if (!$upc_id) {
            throw new Exception('Failed to insert course');
          }
          ActivityLog::create_activity_log('create', 'University Program Course', $upc_id);

          // Semester insert
          if (!empty($request->input('program_id')[$id])) {
            foreach ($request->input('program_id')[$id] as $value) {
              $sem_data = [
                'university_program_course_id' => $upc_id,
                'program_id' => $value,
                'client_id' => Auth::user()->client_id,
                'created_by' => Auth::user()->id
              ];

              $upcs_id = UniversityProgramCourseSemesterModel::insertGetId($sem_data);
              if (!$upcs_id) {
                  throw new Exception('Failed to insert course semester');
              }
              ActivityLog::create_activity_log('create', 'University Program Course Semester', $upcs_id);
            }
          }
        }
      } else {
          Session::flash('error', 'Please select course');
          return redirect()->back();
      }

      $elective_courses = UniversityProgramModel::from('adm_mst_university_program AS up')
          ->join('adm_mst_university_program_course AS upc', 'upc.university_program_id', '=', 'up.university_program_id')
          ->join('adm_mst_university_program_course_semester AS upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
          ->join('adm_mst_courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
          ->where('up.university_program_id', $university_program_id)
          ->where('c.is_elective_course', 'y')
          ->groupBy('up.university_program_id', 'upcs.program_id')
          ->select(
              'up.university_program_id',
              'upcs.program_id',
              'c.course_name',
              'c.is_elective_course'
          )
          ->get();

        $alphaNames = AlphaNumaric::pluck('id')->toArray();
        
        $alphaIndex = 0;

      foreach ($elective_courses as $row) {
        $exists = UniversityProgramSemesterElectiveGroup::where('university_program_id', $row->university_program_id)
            ->where('program_id', $row->program_id)
            ->exists();

        if (!$exists) {
            $alphaId = $alphaNames[$alphaIndex] ?? null;

            UniversityProgramSemesterElectiveGroup::create([
                'university_program_id'        => $row->university_program_id,
                'program_id'                   => $row->program_id,
                'group_name'                   => $alphaId,
                'number_of_selectrive_subject' => 1,
                'client_id'                    => Auth::user()->client_id,
                'created_by'                   => Auth::user()->id,
            ]);
        }
      }

      $notallignCourses = DB::table('adm_mst_university_program_course_semester AS upcs')
        ->join('adm_mst_university_program_course AS upc', 'upc.university_program_course_id', '=', 'upcs.university_program_course_id')
        ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'upc.university_program_id')
        ->join('adm_mst_courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
        ->leftJoin('adm_mst_university_program_semester_elective_group_course AS upsegc', 'upsegc.university_program_course_semester_id', '=', 'upcs.university_program_course_semester_id')
        ->where('up.university_program_id', $university_program_id)
        ->where('c.is_elective_course', 'y')
        ->whereNull('upsegc.university_program_course_semester_id')
        ->select(
            'upcs.university_program_course_semester_id',
            'upcs.program_id',
            'up.university_program_id'
        )
        ->get();

      foreach ($notallignCourses as $course) {
        $data = UniversityProgramSemesterElectiveGroup::where('university_program_id', $course->university_program_id)
          ->where('program_id', $course->program_id)
          ->first();


        if ($data) {
            UniversityProgramSemesterElectiveGroupCourse::create([
                'university_program_semester_elective_group_id' => $data->university_program_semester_elective_group_id,
                'university_program_course_semester_id'         => $course->university_program_course_semester_id,
                'client_id'                                     => Auth::user()->client_id,
                'created_by'                                    => Auth::user()->id,
            ]);
        }
      }

      DB::commit();
      Session::flash('success', 'Course has been assigned successfully');
      return redirect()->route('department.courseList', ['program_id' => $university_program_id]);

    } catch (Exception $e) {
        DB::rollBack();
        Session::flash('error', 'An error occurred: ' . $e->getMessage());
        return redirect()->back();
    }
  }

  // public function assignCourseToProgram(Request $request)
  // {
  //   $university_program_id = $request->input('university_program_id');
  //   $mst_courses_id = $request->input('mst_courses_id');

  //   DB::beginTransaction();
  //   try {
  //     if (!empty($mst_courses_id)) {
  //       foreach ($mst_courses_id as $id) {
  //         $data_set = [
  //           'mst_courses_id' => $id,
  //           'university_program_id' => $university_program_id,
  //           'client_id' => Auth::user()->client_id,
  //           'created_by' => Auth::user()->id
  //         ];

  //         $upc_id = UniversityProgramCourseModel::insertGetId($data_set);
  //         if (!$upc_id) {
  //           throw new Exception('Failed to insert course');
  //         }
  //         ActivityLog::create_activity_log('create', 'University Program Course', $upc_id);

  //         if (!empty($request->input('program_id')[$id])) {
  //           foreach ($request->input('program_id')[$id] as $value) {
  //             $sem_data = [
  //               'university_program_course_id' => $upc_id,
  //               'program_id' => $value,
  //               'client_id' => Auth::user()->client_id,
  //               'created_by' => Auth::user()->id
  //             ];

  //             $upcs_id = UniversityProgramCourseSemesterModel::insertGetId($sem_data);
  //             if (!$upcs_id) {
  //               throw new Exception('Failed to insert course semester');
  //             }
  //             ActivityLog::create_activity_log('create', 'University Program Course Semester', $upcs_id);
  //           }
  //         }
  //       }
  //     } else {
  //         Session::flash('error', 'Please select course');
  //         return redirect()->back();
  //     }

  //     $alphaNames = DB::table('alpha_numaric')->pluck('id')->toArray();

  //     $elective_courses = DB::table('adm_mst_university_program AS up')
  //       ->join('adm_mst_university_program_course AS upc', 'upc.university_program_id', '=', 'up.university_program_id')
  //       ->join('adm_mst_university_program_course_semester AS upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
  //       ->join('adm_mst_courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
  //       ->where('up.university_program_id', $university_program_id)
  //       ->whereIn('upc.mst_courses_id', $mst_courses_id)
  //       ->where('c.is_elective_course', 'y')
  //       ->groupBy('up.university_program_id', 'upcs.program_id')
  //       ->select(
  //           'up.university_program_id',
  //           'upcs.program_id',
  //           'c.mst_courses_id',
  //           'c.course_name',
  //           'c.is_elective_course'
  //       )
  //       ->get();

  //       // dd($elective_courses);

  //       foreach ($elective_courses as $row) {
  //         if ($row->is_elective_course === 'y') {
  //           $existingCount = DB::table('adm_mst_university_program_semester_elective_group')->where('university_program_id', $row->university_program_id)->where('program_id', $row->program_id)->count();
  //           if ($existingCount == 0) {
  //             $alphaId = $alphaNames[0] ?? null;
  //           } else {
  //               $alphaId = $alphaNames[$existingCount] ?? null;
  //           }

  //           $exists = DB::table('adm_mst_university_program_semester_elective_group')
  //             ->where('university_program_id', $row->university_program_id)
  //             ->where('program_id', $row->program_id)
  //             ->where('group_name', $alphaId)
  //             ->exists();

  //           if (!$exists && $alphaId !== null) {
  //             DB::table('adm_mst_university_program_semester_elective_group')->insert([
  //               'university_program_id' => $row->university_program_id,
  //               'program_id' => $row->program_id,
  //               'group_name' => $alphaId,
  //               'number_of_selectrive_subject' => 1,
  //               'client_id' => Auth::user()->client_id,
  //               'created_by' => Auth::user()->id,
  //             ]);
  //           }
  //         }
  //       }

  //       // Assign courses to groups if not aligned
  //       $notallignCourses = DB::table('adm_mst_university_program_course_semester AS upcs')
  //           ->join('adm_mst_university_program_course AS upc', 'upc.university_program_course_id', '=', 'upcs.university_program_course_id')
  //           ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'upc.university_program_id')
  //           ->join('adm_mst_courses AS c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
  //           ->leftJoin('adm_mst_university_program_semester_elective_group_course AS upsegc', 'upsegc.university_program_course_semester_id', '=', 'upcs.university_program_course_semester_id')
  //           ->where('up.university_program_id', $university_program_id)
  //           ->where('c.is_elective_course', 'y')
  //           ->whereNull('upsegc.university_program_course_semester_id')
  //           ->select(
  //               'upcs.university_program_course_semester_id',
  //               'upcs.program_id',
  //               'up.university_program_id'
  //           )
  //           ->get();

  //       foreach ($notallignCourses as $course) {
  //         $data = DB::table('adm_mst_university_program_semester_elective_group')
  //             ->where('university_program_id', $course->university_program_id)
  //             ->where('program_id', $course->program_id)
  //             ->orderBy('university_program_semester_elective_group_id', 'desc')
  //             ->first();

  //         if ($data) {
  //           DB::table('adm_mst_university_program_semester_elective_group_course')->insert([
  //               'university_program_semester_elective_group_id' => $data->university_program_semester_elective_group_id,
  //               'university_program_course_semester_id' => $course->university_program_course_semester_id,
  //               'client_id' => Auth::user()->client_id,
  //               'created_by' => Auth::user()->id,
  //           ]);
  //         }
  //       }

  //     DB::commit();
  //     Session::flash('success', 'Course has been assigned successfully');
  //     return redirect()->route('department.courseList', ['program_id' => $university_program_id]);
  //   } catch (Exception $e) {
  //       DB::rollBack();
  //       Session::flash('error', 'An error occurred: ' . $e->getMessage());
  //       return redirect()->back();
  //   }
  // }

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
        $elective_count = UniversityProgramSemesterElectiveGroup::where('client_id', Auth::user()->client_id)
          ->where('university_program_id', $program_id)
          ->where('program_id', $semester_id)
          ->first();

        if ($elective_count && $request->number_of_elective_course > $elective_count->number_of_selectrive_subject) {
          return back()->withErrors([
            'number_of_elective_course' => "You cannot update more than {$elective_count->number_of_selectrive_subject} elective course(s) for this semester."
          ])->withInput();
        }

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

      if (!is_null($manual_order)) {
        $validator->after(function ($validator) use ($request, $manual_order) {
          if ($request->no_of_section > $manual_order) {
            $validator->errors()->add('no_of_section', "You cannot assign more than {$manual_order} sections.");
          }
        });
      }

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

      if (!is_null($manual_order)) {
        $validator->after(function ($validator) use ($request, $manual_order) {
          if ($request->no_of_section > $manual_order) {
            $validator->errors()->add('no_of_section', "You cannot assign more than {$manual_order} sections.");
          }
        });
      }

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

  public function updateElectiveGroup(Request $request, $program_id, $sem_id, $elective_group_id=NULL)
  {
    if ($request->isMethod('post')) {
      $validator = Validator::make($request->all(), [
        'number_of_selectrive_subject' => 'required',
      ]);

      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator)->withInput();
      }

      try {
        DB::beginTransaction();

        $update = UniversityProgramSemesterElectiveGroup::where('university_program_id', $program_id)
            ->where('program_id', $sem_id)
            ->where('university_program_semester_elective_group_id', $elective_group_id)
            ->update([
                'number_of_selectrive_subject' => $request->number_of_selectrive_subject,
                'updated_by' => Auth::user()->id
            ]);

        DB::commit();

        Session::flash('success', trans('flash.Updated', ['module' => 'Elective Course Count']));
        return redirect()->back();

      } catch (\Exception $e) {
          DB::rollBack();
          return back()->withErrors($e->getMessage());
      }

    } else {
        $this->data['program_id'] = $program_id;
        $this->data['sem_id'] = $sem_id;
        $electiveGroup = UniversityProgramSemesterElectiveGroup::where('university_program_id', $program_id)->where('program_id', $sem_id)->where('university_program_semester_elective_group_id', $elective_group_id)->first();
        $this->data['number_of_selectrive_subject'] = $electiveGroup->number_of_selectrive_subject ?? null;
        $formHtml = view(theme_admin .'.department.update_elective_group_form', $this->data)->render();
        return response()->json(['html' => $formHtml,'action' => route('universityprogram.elective_group_update', [$program_id, $sem_id, $elective_group_id])]);
      }
  }

  public function print(Request $request, $university_program_course_id)
  {
    $this->data['client_name'] = DB::table('adm_mst_client')->where('client_id', Auth::user()->client_id)->value('name');

    $term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->select('term_id', 'term_name', 'start_date', 'end_date')->first();

    if(empty($term)){
      $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->select('term_id', 'term_name', 'start_date', 'end_date')->first();
    }

    $courseDetails = DB::table('adm_mst_university_program_course_semester as upcs')
      ->join('adm_mst_university_program_course as upc', 'upc.university_program_course_id', '=', 'upcs.university_program_course_id')
      ->join('adm_mst_courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
      ->join('adm_mst_program as p', 'p.program_id', '=', 'upcs.program_id')
      ->join('adm_mst_university_program as up', 'up.university_program_id', '=', 'upc.university_program_id')
      ->where('upcs.university_program_course_id', $university_program_course_id)
      ->select(
          'c.course_name',
          'c.course_code',
          'c.l',
          'c.t',
          'c.p',
          'c.course_credits',
          'c.duration',
          'c.duration_type',
          'p.name as semester_name',
          'up.name as program_name',
          'upc.mst_courses_id'
      )
      ->first();

    $courseCOs = DB::table('adm_mst_co as co')
      ->leftJoin('adm_mst_co_blooms_taxonomy as cobt', 'cobt.co_id', '=', 'co.co_id')
      ->leftJoin('adm_mst_blooms_taxonomy_level as btl', 'btl.blooms_taxonomy_level_id', '=', 'cobt.blooms_taxonomy_level_id')
      ->where('co.mst_courses_id', $courseDetails->mst_courses_id)
      ->where('co.is_active', 'y')
      ->select(
          'co.co_id',
          'co.description as co_description',
          'btl.name as blooms_level',
          DB::raw("CONCAT('{$courseDetails->course_code}', '.CO', co.co_order) as co_order")
      )
      ->get();


    $this->data['courseCOs'] = $courseCOs;
    $this->data['course'] = $courseDetails;
    $this->data['terms']    = $term;
    $this->data['categories'] = DB::table('adm_mst_course_categories')->where('client_id', Auth::user()->client_id)->value('name');
    return view(theme_admin.'.department.print', $this->data);
  }

  public function electiveCourseMove(Request $request, $university_program_course_id)
  {
    if ($request->isMethod('post')) {
      DB::beginTransaction();
      try {
        $groupId = $request->input('university_program_semester_elective_group_id');

        $courseSemester = DB::table('adm_mst_university_program_course_semester')
            ->where('university_program_course_id', $university_program_course_id)
            ->first();

        if (!$courseSemester) {
          return response()->json(['status' => false, 'message' => 'Course semester not found']);
        }

        $upcsId = $courseSemester->university_program_course_semester_id;

        UniversityProgramSemesterElectiveGroupCourse::where('university_program_course_semester_id', $upcsId)
            ->update([
                'university_program_semester_elective_group_id' => $groupId,
                'updated_by' => Auth::id(),
                'updated_at' => now()
            ]);

        DB::commit();
        return redirect()->back()->with('success', 'Elective group updated successfully');

      } catch (\Exception $e) {
          DB::rollBack();
          return response()->json(['status' => false, 'message' => $e->getMessage()]);
      }
    }

    $course = DB::table('adm_mst_university_program_course as upc')
        ->join('adm_mst_courses as c', 'c.mst_courses_id', '=', 'upc.mst_courses_id')
        ->leftJoin('adm_mst_university_program_course_semester as upcs', 'upcs.university_program_course_id', '=', 'upc.university_program_course_id')
        ->leftJoin('adm_mst_university_program_semester_elective_group_course as egc', 'egc.university_program_course_semester_id', '=', 'upcs.university_program_course_semester_id')
        ->leftJoin('adm_mst_university_program_semester_elective_group as eg', 'eg.university_program_semester_elective_group_id', '=', 'egc.university_program_semester_elective_group_id')
        ->leftJoin('alpha_numaric as an', 'an.id', '=', 'eg.group_name')
        ->where('upc.university_program_course_id', $university_program_course_id)
        ->select(
            'upc.*',
            'c.course_name',
            'c.course_code',
            'eg.university_program_semester_elective_group_id as from_group_id'
        )
        ->first();

    if ($course) {
      $courseSemesterData = DB::table('adm_mst_university_program_course_semester')->where('university_program_course_id', $course->university_program_course_id)->first();

      $groups = UniversityProgramSemesterElectiveGroup::from('adm_mst_university_program_semester_elective_group as upseg')
          ->join('alpha_numaric as an', 'an.id', '=', 'upseg.group_name')
          ->where('upseg.program_id', $courseSemesterData->program_id)
          ->where('upseg.university_program_id', $course->university_program_id)
          ->where('upseg.client_id', Auth::user()->client_id)
          ->pluck('an.name', 'upseg.university_program_semester_elective_group_id')
          ->toArray();
    }

    $this->data['course']    = $course;
    $this->data['groups']    = $groups;
    $this->data['fromGroup'] = $groups[$course->from_group_id] ?? '-';
    
    $formHtml = view(theme_admin . '.department.move_elective_group_form', $this->data)->render();
    return response()->json(['html'   => $formHtml,'action' => route('universityprogram.move', [$university_program_course_id])]);
  }

  // public function deleteElectiveGroup(Request $request, $program_id, $sem_id)
  // {
  //   if ($request->isMethod('post')) {
  //     DB::beginTransaction();
  //     try {
  //       $groupIds = DB::table('adm_mst_university_program_semester_elective_group')
  //         ->where('university_program_id', $program_id)
  //         ->where('program_id', $sem_id)
  //         ->pluck('university_program_semester_elective_group_id')
  //         ->toArray();

  //       $courseSemesterIds = DB::table('adm_mst_university_program_semester_elective_group_course')
  //         ->whereIn('university_program_semester_elective_group_id', $groupIds)
  //         ->pluck('university_program_course_semester_id')
  //         ->toArray();

  //       // Delete from adm_mst_university_program_semester_elective_group_course
  //       DB::table('adm_mst_university_program_semester_elective_group_course')->whereIn('university_program_semester_elective_group_id', $groupIds)->delete();

  //       // Delete from adm_mst_university_program_course_semester
  //       if (!empty($courseSemesterIds)) {
  //         DB::table('adm_mst_university_program_course_semester')->whereIn('university_program_course_semester_id', $courseSemesterIds)->delete();
  //       }

  //       // Delete from adm_mst_university_program_semester_elective_group
  //       DB::table('adm_mst_university_program_semester_elective_group')->whereIn('university_program_semester_elective_group_id', $groupIds)->delete();

  //       DB::commit();
  //       return response()->json(['status' => true, 'message' => 'Elective group and related data deleted successfully.']);

  //     } catch (\Exception $e) {
  //         DB::rollBack();
  //         return response()->json(['status' => false, 'message' => $e->getMessage()]);
  //     }
  //   }
  // }

  // public function deleteElectiveGroup(Request $request, $program_id, $sem_id, $group_id)
  // {
  //   if ($request->isMethod('post')) {
  //     DB::beginTransaction();
  //     try {
  //       $courseSemesterIds = DB::table('adm_mst_university_program_semester_elective_group_course')
  //         ->where('university_program_semester_elective_group_id', $group_id)
  //         ->pluck('university_program_course_semester_id')
  //         ->toArray();

  //         DB::table('adm_mst_university_program_semester_elective_group_course')->where('university_program_semester_elective_group_id', $group_id)->delete();

  //         if (!empty($courseSemesterIds)) {
  //           DB::table('adm_mst_university_program_course_semester')->whereIn('university_program_course_semester_id', $courseSemesterIds)->delete();
  //         }

  //         DB::table('adm_mst_university_program_semester_elective_group')->where('university_program_semester_elective_group_id', $group_id)->delete();

  //         DB::commit();
  //         return response()->json(['status' => true, 'message' => 'Elective group deleted successfully.']);

  //     } catch (\Exception $e) {
  //         DB::rollBack();
  //         return response()->json(['status' => false, 'message' => $e->getMessage()]);
  //     }
  //   }
  // }

  public function deleteElectiveGroup(Request $request, $program_id, $sem_id, $group_id)
  {
    if ($request->isMethod('post')) {
        DB::beginTransaction();
        try {
            $courseSemesterIds = UniversityProgramSemesterElectiveGroupCourse::where('university_program_semester_elective_group_id', $group_id)
              ->pluck('university_program_course_semester_id')
              ->toArray();

            $courseIds = [];
            if (!empty($courseSemesterIds)) {
                $courseIds = DB::table('adm_mst_university_program_course_semester')
                    ->whereIn('university_program_course_semester_id', $courseSemesterIds)
                    ->pluck('university_program_course_id')
                    ->toArray();
            }

            UniversityProgramSemesterElectiveGroupCourse::where('university_program_semester_elective_group_id', $group_id)
                ->delete();

            if (!empty($courseSemesterIds)) {
                DB::table('adm_mst_university_program_course_semester')
                    ->whereIn('university_program_course_semester_id', $courseSemesterIds)
                    ->delete();
            }

            if (!empty($courseIds)) {
                DB::table('adm_mst_university_program_course')
                    ->whereIn('university_program_course_id', $courseIds)
                    ->delete();
            }

            UniversityProgramSemesterElectiveGroup::where('university_program_semester_elective_group_id', $group_id)
                ->delete();

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Elective group deleted successfully.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => $e->getMessage()]);
        }
    }
  }

  public function addElectiveGroups(Request $request, $program_id, $sem_id)
  {
    try {
      $lastGroup = UniversityProgramSemesterElectiveGroup::where('university_program_id', $program_id)->where('program_id', $sem_id)->max('group_name');

      // dd($lastGroup);
      $nextGroup = $lastGroup ? ((int)$lastGroup + 1) : 1;

      $id = UniversityProgramSemesterElectiveGroup::create([
        'university_program_id'       => $program_id,
        'program_id'                  => $sem_id,
        'group_name'                  => $nextGroup,
        'number_of_selectrive_subject'=> 1,
        'client_id'                   => Auth::user()->client_id,
        'created_by'                  => Auth::user()->id,
    ])->university_program_semester_elective_group_id;

      DB::commit();
      return response()->json(['status' => true, 'message' => 'Elective group added successfully.']);
    } catch (\Exception $e) {
        return response()->json(['success' => false, 'message' => $e->getMessage()]);
    }
  }
}