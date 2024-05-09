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
use App\Models\UniversityProgramCourseModel;


class SchoolController extends Controller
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
        $school = AcademicStructModel::where(['academic_type_id' => 1, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get(['academic_type_id','name as school_name', 'code','academic_struct_id as school_id']);
        //dd($school);
        return DataTables::of($school)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('school.DepartmentList',$row->school_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->school_name.'</a>';
                return $name;
              })
              ->addColumn('action', function($row){
                $btn = '';
                if(permissionCheck(['department_list','All Permission'])){
                  $btn = '<a href="'.route('school.DepartmentList',$row->school_id).'" class="btn btn-primary btn-sm"  data-title=" '. __('adminstaticword.School').'">'. __('adminstaticword.View').' '. __('adminstaticword.Department').'</a>';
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
      // if(!permissionCheck(['school_list', 'All Permission'])){
      //   return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      // }
      return view(view_admin.'.school.index');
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
                ,upc.university_program_course_id
                ,upc.mst_courses_id
                ,c.title as course_name
                ,p.name as sem_name
            FROM
                adm_mst_university_program AS up
                JOIN adm_mst_university_program_course as upc on upc.university_program_id = up.university_program_id
                JOIN courses as c ON c.mst_courses_id = upc.mst_courses_id AND c.term_id = '.$term->term_id.'
                JOIN adm_mst_program as p ON p.program_id = c.program_id
                
            WHERE
                upc.is_active = "y" AND up.university_program_id = '.$program_id.'
            ORDER BY up.university_program_id,c.program_id;';

        $result = DB::select($sql);
        $result_set = [];
        if(!empty($result)){
          foreach($result as $key => $val){
            $result_set[$val->sem_name][] = $val->course_name;
          }
        } 

        $this->data['course_list'] = $result_set;
        $this->data['program_id'] = $program_id;
      }
      catch(Exception $e)
      {
        return null;
      } 
      return view(view_admin.'.school.course_list', $this->data);

  }


  public function AssignNewCourse(Request $request, $program_id = null){
    try{
        $term = Terms::where(['is_active' => 'y', 'is_admission' => 'y', 'client_id' => Auth::user()->client_id])->first('term_id');
        if(empty($term)){
          $term = Terms::where(['client_id' => Auth::user()->client_id])->orderBy('term_id','desc')->first('term_id');
        }
        $sql = 'SELECT
          mc.*
          ,mc.mst_courses_id
          ,mc.title
          ,mc.name as course_name
          
      
      FROM
          `adm_mst_courses` as mc
          LEFT JOIN  adm_mst_university_program_course as upc on upc.mst_courses_id = mc.mst_courses_id and upc.university_program_id ='.$program_id.'
          LEFT JOIN adm_mst_university_program as up on up.university_program_id = upc.university_program_id and up.university_program_id ='.$program_id.'
      WHERE
          upc.mst_courses_id is null AND mc.client_id = '.Auth::user()->client_id.'';

        $result = DB::select($sql);
        
        //dd($result);
        $this->data['course_list'] = $result;
        $this->data['program_id'] = $program_id;
      }
      catch(Exception $e)
      {
        return null;
      } 
      return view(view_admin.'.school.assign_new_course', $this->data);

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
      $formHtml = view(view_admin.'.course_program.form', $this->data)->render();;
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
      $formHtml = view(view_admin.'.course_program.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('courseprogram.update',$id)]);


    }
  }


  public function assignCourseToProgram(Request $request){
    $university_program_id = $request->input('university_program_id');
    $mst_courses_id = $request->input('mst_courses_id');
    $data_set = [];
    DB::beginTransaction();
    try {
        if(!empty($mst_courses_id)){
          foreach($mst_courses_id as $id){
            $data_set[] = [
              'mst_courses_id' => $id,
              'university_program_id' => $university_program_id,
              'client_id' => Auth::user()->client_id
            ];
          }
        } else {
          Session::flash('error','Please select course');
        }

      if(!empty($data_set)){
        $result = UniversityProgramCourseModel::insert($data_set);
        if($result){
          DB::commit();
          Session::flash('success','Course has been asssigned successfully');
        } else {
          Session::flash('error','Some error occurred. Please try again');
        }
      } else {
        Session::flash('error','Some error occurred. Please try again');
      }

    }
    catch(Exception $e) {
      DB::rollback(); 
      return back();
    }

    return redirect()->back();
  }



  public function DepartmentList(Request $request,$school_id)
  {
    if ($request->ajax()) {
      try
      {
        $department = AcademicStructModel::where(['academic_type_id' => 2,'parent_academic_struct_id' => $school_id, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->get(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
        // dd($department);
        return DataTables::of($department)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('department.programList',$row->department_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->department_name.'</a>';
                return $name;
              })
              ->addColumn('action', function($row){
                $btn = '';
                if(permissionCheck(['program_list','All Permission'])){
                  $btn = '<a href="'.route('department.programList',$row->department_id).'" class="btn btn-primary btn-sm"  data-title=" '. __('adminstaticword.Department').'">'. __('adminstaticword.View').' '. __('adminstaticword.Program').'</a>';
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
      if(!permissionCheck(['department_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      $this->data['school_id'] = $school_id;
      $this->data['parent_title'] = __('adminstaticword.School');
      $this->data['route_list'] = route('school.index');
      return view(view_admin.'.school.department_list',$this->data);
    }
  }




}
