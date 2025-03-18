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
use App\CommonModel;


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

      $parentChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);

      try
      {
        $school = AcademicStructModel::where(['academic_type_id' => 1, 'client_id' => Auth::user()->client_id, 'is_active' => 'y']);
        if(!empty($parentChildAccount))
        {
          $school = $school->whereIn('academic_struct_id',$parentChildAccount);
        }
        $school = $school->select(['academic_type_id','name as school_name', 'code','academic_struct_id as school_id']);
        
        if($request->input('search.value')){
          $school = $school->get();
        }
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
      if(!permissionCheck(['center_list', 'All Permission'])){
        return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
      }
      return view(theme_admin.'.school.index');
    }
  }
  
  public function DepartmentList(Request $request,$school_id)
  {
    if ($request->ajax()) {
      try
      {
        $department = AcademicStructModel::where(['academic_type_id' => 2,'parent_academic_struct_id' => $school_id, 'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->select(['academic_type_id','name as department_name', 'code','academic_struct_id as department_id']);
        
        if($request->input('search.value')){
          $department = $department->get();
        }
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
      $this->data['school'] = AcademicStructModel::where(['academic_type_id' => 1, 'academic_struct_id' => $school_id ,'client_id' => Auth::user()->client_id, 'is_active' => 'y'])->first();
      $centre_name = $this->data['school']->name;
      $this->data['centre_name'] = $centre_name;
      $this->data['parent_title'] = __('adminstaticword.School');
      $this->data['route_list'] = route('school.index');
      return view(theme_admin.'.school.department_list',$this->data);
    }
  }




}