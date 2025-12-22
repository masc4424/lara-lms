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
use App\AcademicStructModel;
use App\DegreeTypeModel;
use App\SpecializationModel;
use App\Setting;
use App\Models\UniversityProgramCourseModel;
use App\CommonModel;
use App\Models\ActivityLog;
use App\ClientSettingsValueModel;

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
        $school = AcademicStructModel::join('adm_tran_academic_struct as asc', 'asc.academic_struct_id','adm_tran_academic_struct.parent_academic_struct_id')
        ->join('adm_tran_academic_struct as asc1', 'asc1.academic_struct_id','asc.parent_academic_struct_id')
        ->where(['adm_tran_academic_struct.academic_type_id' => 1, 'adm_tran_academic_struct.client_id' => Auth::user()->client_id, 'adm_tran_academic_struct.is_active' => 'y'])
        
        ->selectRaw('asc.name as city_name , asc1.name as state_name');

        if(!empty($parentChildAccount))
        {
          $school = $school->whereIn('adm_tran_academic_struct.academic_struct_id',$parentChildAccount);
        }
        $school = $school->orderBy('adm_tran_academic_struct.academic_struct_id', 'desc');

        $school = $school->select(['adm_tran_academic_struct.academic_type_id','adm_tran_academic_struct.name as school_name', 'adm_tran_academic_struct.code','adm_tran_academic_struct.academic_struct_id as school_id', 'asc.name as city_name',
                    'asc1.name as state_name']);
        
        if($request->input('search.value')){
          $school = $school->get();
        }

        $enableGps = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
          ->value('enable_gps_for_attendance');

        //dd($school);
        if(permissionCheck(['department_list','All Permission'])){
          $department_list = true;
        } else{
          $department_list = false;
        }
        return DataTables::of($school)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('school.DepartmentList',$row->school_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->school_name.'</a>';
                return $name;
              })
              ->addColumn('state', function($row){
                    return $row->state_name ?? '-';
                })
                ->addColumn('city', function($row){
                    return $row->city_name ?? '-';
                })

              ->addColumn('action', function($row) use ($enableGps, $department_list){
                $btn = '';
                if($department_list){
                  $btn.= '<a href="'.route('school.DepartmentList',$row->school_id).'" class="btn btn-primary btn-sm"  data-title=" '. __('adminstaticword.School').'">'. __('adminstaticword.View').' '. __('adminstaticword.Department').'</a>';
                }
                if ($enableGps === 'y' && $department_list) {
                  $btn.= '<a href="javascript:void(0);" class="form-open ms-1"  data-title="'.$row->school_name.'" data-action="'.route('school.latlong',$row->school_id).'"><i class="text-primary ti ti-current-location"></i></a>';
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
        if(permissionCheck(['program_list','All Permission'])){
          $program_list = true;
        } else{
          $program_list = false;
        }
        // dd($program_list);
        return DataTables::of($department)
              ->addIndexColumn()
              ->addColumn('name', function($row) use($program_list){
                $name = '<a href="'.route('department.programList',$row->department_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->department_name.'</a>';
                return $name;
              })
              ->addColumn('action', function($row) use($program_list){
                $btn = '';
                if($program_list){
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

  public function updateLatitudeLongitudeDistance(Request $request,$school_id)
  {
    if(!permissionCheck(['terms_update','All Permission'])) {
      //return response()->json(['error' => trans('flash.NoPermission')]);
    }
		if($request->isMethod('post')) {
			$rule  =  array(
				'latitude' => 'required',
				'longitude' => 'required',
				'distance' => 'required',
			);
			$validator = Validator::make($request->all(),$rule);
			if($validator->fails()) {
				return \Response::json(['errors'=>$validator->errors()]);
			} else {
				DB::beginTransaction();
				try {
					$data = AcademicStructModel::findOrFail($school_id);
					$input = array(
						'latitude'        		=> $request->latitude,
						'longitude'        		=> $request->longitude,
            'distance'        		=> $request->distance,
						'updated_by'					=> Auth::User()->id	
					);
					$data->update($input);
          ActivityLog::create_activity_log('update', 'Centers', $school_id);
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Center')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->name])]);
				}
				catch(Exception $e) {
					DB::rollback(); 
					return back();
				}
			}
		} else {
			$this->data['row'] = AcademicStructModel::findOrFail($school_id);
			$formHtml = view(theme_admin.'.academic_structure.form_latlong', $this->data)->render();
			return \Response::json(['html'=>$formHtml, 'action'=>route('school.latlong', $school_id)]);
		}
  }




}