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

class UniversityProgramController extends Controller
{
  /**
   * Program Listing 
   * @param Request
   * return array
   */
  public function index(Request $request)
  {


    if(!permissionCheck(['course.program.index', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      try
      {
        $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
                                ->where('adm_mst_university_program.client_id', '=' , Auth::User()->client_id);
                                if($request->name)
                                {
                                  $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
                                }
                                if($request->status!='')
                                {
                                  $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
                                }
                                $programs = $programs->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'as.name as department', 'adm_mst_university_program.is_active','a.name as award_name']);

                  //dd($programs->get());
        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('courseprogram.assign_course_list',$row->university_program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
                return $name;
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                            <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                            <div class="dropdown-menu dropdown-menu-end m-0">';
                              
                              if(permissionCheck(['course.program.update','All Permission'])){
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->university_program_id.'" data-action="'.route('universityprogram.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Active" : "Inactive").'</a>
                              <div class="dropdown-divider"></div>';
                              }

                              $btn.= '<a href="'.route('universityprogram.assignStudent',$row->university_program_id).'" class="dropdown-item change-status"  data-action="'.route('universityprogram.assignStudent',$row->university_program_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'">Assign Student</a>
                              <div class="dropdown-divider"></div>';

                              $btn.= '<a href="'.route('universityprogram.courseList',$row->university_program_id).'" class="dropdown-item change-status"  data-action="'.route('universityprogram.courseList',$row->university_program_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Course').'">View Course</a>
                              <div class="dropdown-divider"></div>';
                              
                              if(permissionCheck(['course.program.delete','All Permission'])){
                                $btn.= '<form class="form-delete" id="form_delete_'.$row->university_program_id.'" data-title="'.$row->name.'" action="'.route("universityprogram.delete",$row->university_program_id).'" method="post">
                                '.csrf_field().'
                                <button type="submit" class="dropdown-item text-danger">Delete</button>
                                </form>';
                              }


                            $btn.= '</div>
                          </div>';
                if(permissionCheck(['course.program.update','All Permission'])){
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('universityprogram.update',$row->university_program_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'"><i class="text-primary ti ti-pencil"></i></a>';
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
      
      return view(view_admin.'.university_program.index');
    }
  }

  public function programList(Request $request,  $department_id = null)
  {


    if(!permissionCheck(['course.program.index', 'All Permission'])){
      return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    if ($request->ajax()) {
      try
      {
        $programs = UniversityProgramModel::leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','adm_mst_university_program.academic_struct_id')
        ->join('adm_mst_award as a', 'a.award_id', 'adm_mst_university_program.award_id')
        ->where(['adm_mst_university_program.client_id' => Auth::User()->client_id, 'adm_mst_university_program.academic_struct_id' => $department_id]);
        if($request->name)
        {
          $programs = $programs->where('adm_mst_university_program.name','like','%'.$request->name.'%');
        }
        if($request->status!='')
        {
          $programs = $programs->where('adm_mst_university_program.is_active',$request->status);
        }
        $programs = $programs->select(['adm_mst_university_program.university_program_id','adm_mst_university_program.name', 'as.name as department', 'adm_mst_university_program.is_active','a.name as award_name']);
        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('department.courseList',$row->university_program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
                return $name;
              })
              ->addColumn('action', function($row){
                  
                if(permissionCheck(['course.program.update','All Permission'])){
                  $btn = '<a href="'.route('department.courseList',$row->university_program_id).'" class="btn btn-sm btn-icon " data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'"><i class="text-primary ti ti-eye"></i></a>';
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
      return view(view_admin.'.department.program_list', $this->data);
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
        'academic_struct_id' => 'required',
        'award_id' => 'required',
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
            'award_id' => $request->award_id,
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
          $data = UniversityProgramModel::create($input);
          $data->save();
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.UniversityProgram')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->name])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['title'] = __('adminstaticword.Add').' '.__('adminstaticword.UniversityProgram');
      if(Auth::user()->academic_group_id)
      {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {

        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

        
      }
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

  public function update(Request $request, $id) {
 
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'academic_group_id' => 'required',
        'academic_struct_id' => 'required',
        'award_id' => 'required',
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
            'description' => ($request->description ? $request->description : NULL),
            'academic_group_id' => $request->academic_group_id,
            'academic_struct_id' => $request->academic_struct_id,
            'award_id' => $request->award_id,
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
      $this->data['row'] = UniversityProgramModel::where('client_id',Auth::user()->client_id)->where('university_program_id',$id)->first();
      if(Auth::user()->academic_group_id)
      {
          $this->data['academic_structure_group'] = AcademicGroupModel::where('academic_group_id',Auth::user()->academic_group_id)->where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      else
      {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      }
      $this->data['setting'] = Setting::first();
      $this->data['award'] = AwardModel::getAwardList(Auth::user()->client_id);
      $this->data['degree_types'] = DegreeTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
      $formHtml = view(view_admin.'.university_program.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('universityprogram.update',$id)]);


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
                ,mc.mst_courses_id
                ,mc.title
                ,mc.name as course_name
                ,upc.university_program_course_id
            FROM
                `adm_mst_university_program` as up
                JOIN adm_mst_university_program_course as upc on upc.university_program_id = up.university_program_id
                JOIN adm_mst_courses as mc on upc.mst_courses_id = mc.mst_courses_id
            WHERE
                up.university_program_id ='.$program_id.';';

        $result = DB::select($sql);

        //dd($result);

        $this->data['course_list'] = $result;
        $this->data['program_id'] = $program_id;
      }
      catch(Exception $e)
      {
        return null;
      } 
      return view(view_admin.'.university_program.course_list', $this->data);

  }








}
