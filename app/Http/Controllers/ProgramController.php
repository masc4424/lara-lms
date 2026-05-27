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
use App\SemesterTypeModel;
use App\Models\ActivityLog;
use App\CommonModel;
use App\UniversityProgramModel;
use App\ProgramStudentModel;
use App\SectionModel;

class ProgramController extends Controller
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
        $programs = ProgramModel::from('adm_mst_program as p1')->leftJoin('adm_mst_semester_type as em','em.semester_type_id','p1.semester_type_id')
                                //->leftJoin('adm_tran_academic_struct as as','as.academic_struct_id','p1.academic_struct_id')
                                ->leftJoin('adm_mst_program as p2','p2.program_id','p1.promote_from_id')
                                ->where('p1.client_id', '=' , Auth::User()->client_id);
                                if($request->name)
                                {
                                  $programs = $programs->where('p1.name','like','%'.$request->name.'%');
                                }
                                if($request->status!='')
                                {
                                  $programs = $programs->where('p1.is_active',$request->status);
                                }
                                $programs = $programs->select(
                                  [
                                    'p1.program_id',
                                    'p1.name',
                                    //'as.name as account_name',
                                    'p1.is_active',
                                    'em.name as semester_type',
                                    'p2.name as promote_from'
                                  ])
                                ->groupBy('p1.program_id');
                                if ($request->input('search.value')) {
                                $programs = $programs->get();
                                }
        if(permissionCheck(['admin_semester_inactivate','All Permission'])){
          $admin_semester_inactivate = true;
        } else{
          $admin_semester_inactivate = false;
        }
        if(permissionCheck(['semester_assign_students','All Permission'])){
          $semester_assign_students = true;
        } else{
          $semester_assign_students = false;
        }
        if(permissionCheck(['semester_promote_students','All Permission'])){
          $semester_promote_students = true;
        } else{
          $semester_promote_students = false;
        }
        if(permissionCheck(['semester_delete','All Permission'])){
          $semester_delete = true;
        } else{
          $semester_delete = false;
        }
        if(permissionCheck(['semester_update','All Permission'])){
          $semester_update = true;
        } else{
          $semester_update = false;
        }
        return DataTables::of($programs)
              ->addIndexColumn()
              ->addColumn('name', function($row){
                $name = '<a href="'.route('courseprogram.assign_course_list',$row->program_id).'" class=""  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$row->name.'</a>';
                return $name;
              })
              ->addColumn('promote_from', function ($row) {
                return !empty($row->promote_from) ? $row->promote_from : '-';
              })
              ->addColumn('action', function($row) use($admin_semester_inactivate, $semester_assign_students, $semester_promote_students, $semester_delete, $semester_update){
                $btn = '';
                if($semester_update || $semester_delete || $semester_assign_students || $admin_semester_inactivate || $semester_promote_students) {
                $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';
                            
                            if($admin_semester_inactivate){
                            $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->program_id.'" data-action="'.route('courseprogram.change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>';
                            }
                            if($semester_assign_students){
                            $btn.= '<a href="'.route('courseprogram.assignStudent',$row->program_id).'" class="dropdown-item change-status"  data-action="'.route('courseprogram.assignStudent',$row->program_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'">Assign Learner</a>
                            <div class="dropdown-divider"></div>';
                            }

                            if($semester_promote_students){
                            $btn.= '<a href="'.route('courseprogram.promoteStudent',$row->program_id).'" class="dropdown-item change-status"  data-action="'.route('courseprogram.promoteStudent',$row->program_id).'" data-title="Promote Learner">Promote Learner</a>
                            <div class="dropdown-divider"></div>';
                            }
                          
                            
                            if($semester_delete){
                              $btn.= '<form class="form-delete" id="form_delete_'.$row->program_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->program_id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                            }


                          $btn.= '</div>
                        </div>';
                        if($semester_update){
                          $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('courseprogram.update',$row->program_id).'" data-title="'. __("adminstaticword.Update") .' '. __('adminstaticword.Semester').'"><i class="text-primary ti ti-pencil"></i></a>';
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
      if(!permissionCheck(['semester_list','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      return view(theme_admin.'.course_program.index');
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
    if(!permissionCheck(['semester_create','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'semester_type_id' => 'required',
        //'academic_struct_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        // Check for duplicate record
        $duplicateCheck = ProgramModel::where('client_id', Auth::User()->client_id)
                                    ->where('name', $request->name)
                                    ->where('semester_type_id', $request->semester_type_id)
                                    ->where('promote_from_id', $request->promote_from_id)
                                    ->where('is_active', 'y')
                                    ->first();
        
        if($duplicateCheck) {
          return \Response::json(['errors' => ['duplicate' => 'A semester with this name, type, and promotion details already exists.']]);
        }
        DB::beginTransaction();
        try {
          $setting = Setting::first();
          $input = array(
            'name'        => $request->name,
            'semester_type_id'=>$request->semester_type_id,
            'description' => ($request->description ? $request->description : NULL),
            //'academic_group_id' => $request->account_id,
            //'academic_struct_id' => $request->academic_struct_id,
            'naick_name'  => $request->naick_name,
            'promote_from_id' => $request->promote_from_id,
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
          return response()->json(['status' => 'false', 'error' => 'Something went wrong! Please try again.'], 500);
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

      $this->data['examination_name_list'] = SemesterTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

      $this->data['semester'] = ProgramModel::getClientProgram();

      //$this->data['account'] = AcademicStructModel::get_acccount_structure();

      // dd($this->data['academic_structure']);

      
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

  public function update(Request $request, $id) 
  {
    if(!permissionCheck(['semester_update','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->isMethod('post')) {
      $rule  =  array(
        'name' => 'required',
        'semester_type_id' => 'required',
        //'academic_struct_id' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {


          $setting = Setting::first();
          $data = ProgramModel::where('program_id',$id)->first();
          $input = array(
            'name'        => $request->name,
            'semester_type_id'=>$request->semester_type_id,
            'description' => ($request->description ? $request->description : NULL),
            //'academic_group_id' => $request->account_id,
            //'academic_struct_id' => $request->academic_struct_id,
            'naick_name'  => $request->naick_name,
            'promote_from_id' => $request->promote_from_id,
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

      $this->data['examination_name_list'] = SemesterTypeModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();

       $this->data['semester'] = ProgramModel::where('client_id',Auth::User()->client_id)->where('is_active','y')->whereNotIn('program_id',[$this->data['row']->program_id])->get();

      //$this->data['account'] = AcademicStructModel::get_acccount_structure();


      $this->data['specializations'] = SpecializationModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$this->data['row']->academic_group_id);
      $formHtml = view(theme_admin.'.course_program.form', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('courseprogram.update',$id)]);
    }
  }

  /*Create Active Course Index Page*/

  public function assignCourseList(Request $request,$program_id)
  {



    if ($request->ajax()) {

      $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                

                  ->leftJoin('adm_trn_term as t','courses.term_id','t.term_id')

                  ->where('courses.program_id',$program_id)
                  ->whereIn('courses.academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id))
                  ->where('t.is_active', 'y');
              




              
      $courseSubject  =  $courses->select(['courses.is_active','courses.program_id','courses.term_id'])
                  ->selectRaw('GROUP_CONCAT( DISTINCT concat( `courses`.`id`,"~~~",courses.title) SEPARATOR "###") AS assign_course,courses.id as sl_no,t.term_name as term')
                  ->groupBy('courses.term_id')
                  ->orderBy('t.term_id')
                  ->get();
      return DataTables::of($courses)
            ->addIndexColumn()


            ->addColumn('assign_course', function($row){

              $name = '';

              $assign_course_array = explode("###",$row->assign_course); 
              foreach($assign_course_array as $key=>$value)
              {
                $assign_course_val = explode("~~~",$value);
                  $name .= '<a href="'.route('course.edit',$assign_course_val[0]).'" class="me-2"  data-title="'. __("adminstaticword.View") .' '. __('adminstaticword.Details').'">'.$assign_course_val[1].'</a>';
              }

              

              return $name;
            })

          

          
            // ->addColumn('action', function($row){
            //     $btn = '<div class="d-inline-block">
            //             <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
            //             <div class="dropdown-menu dropdown-menu-end m-0">
                            
            //                 <form class="form-delete" id="form_delete_'.$row->term_id.'" data-title="'.$row->term.'" action="'.route("course.discurd_active_course",[$row->term_id,$row->program_id]).'" method="post">
            //                 '.csrf_field().'
            //                 <button type="submit" class="dropdown-item text-danger">Delete</button>
            //                 </form>
            //             </div>
            //             </div>';
      
            //     $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("courseprogram.assign_course_update",[$row->term_id,$row->program_id]).'" data-title="'. __("adminstaticword.edit") .' '. __('adminstaticword.Assign').' '. __('adminstaticword.Course').'"><i class="text-primary ti ti-pencil"></i></a>';

            //     return $btn;
            // })
            ->rawColumns(['action','assign_course'])
            ->make(true);
    } 
    else
    {


      $this->data['programs_details'] = ProgramModel::where('client_id',Auth::User()->client_id)->find($program_id);
      //dd($this->data['term_info']);
      return view(theme_admin.'.course_program.assign_course_list',$this->data);

    }

  }

  /*Assign Tear ->program->course in popup*/

  public function assignCourse(Request $request,$program_id)
  {

    if($request->isMethod('post')) {


      $rule  =  array(
        'term_id' => 'required',
        //'slug' => 'required|unique:courses,slug',
        'course_id' => 'required',

      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $course_id_array = $request->input('course_id');
          $programs_details = ProgramModel::find($program_id);

          foreach($course_id_array as $key=>$value)
          {
            $course_mst_info  = MstCourse::find($value);

            $saveData[] = array(

              'mst_courses_id'=>$value,

              'is_elective_course'=>$course_mst_info->is_elective_course,

              'term_id'=>$request->input('term_id'),

              'program_id'=>$program_id,

              'client_id'=>Auth::user()->client_id,

              'academic_group_id'=>$course_mst_info->academic_group_id,

              'academic_struct_id'=>$course_mst_info->academic_struct_id,


              'course_template_header_id'=>$course_mst_info->course_template_header_id,

              'language_id'=>$course_mst_info->language_id,

              'course_code'=>$course_mst_info->course_code,

              'title'=>$course_mst_info->title,

              'short_detail'=>$course_mst_info->short_detail,

              'detail'=>$course_mst_info->detail,

              'course_credits'=>$course_mst_info->course_credits,


              'featured'=>$course_mst_info->featured,

              'slug'=>$course_mst_info->slug,

              'preview_image'=>$course_mst_info->preview_image,

              'type'=>$course_mst_info->type,

              'duration'=>$course_mst_info->duration,

              'duration_type'=>$course_mst_info->duration_type,

              'created_by'=>Auth::User()->id,




            );
          }


          if(!empty($saveData))
          {

            $is_save_data = Course::insert($saveData);
            ActivityLog::create_activity_log('create', 'Course', '-100');         

            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$programs_details->name])]);


          }
          else
          {

            return \Response::json(['status' => 'false', 'errors'=> trans('flash.Error',['module'=>__('adminstaticword.Course').' '. __('adminstaticword.Course')]), 'success_details'=> trans('flash.Error',['title'=>$programs_details->name])]);
          }

          
        }
        catch(Exception $e) {

          DB::rollback(); 
          return back();
        }
      }
    } else {

      $this->data['disable']=0;

      $terms= Terms::
      leftJoin('courses as c',function($join) use($program_id){
        $join->on('c.term_id','adm_trn_term.term_id')
        ->where('c.program_id',$program_id);
      })
      ->select('adm_trn_term.*')
      ->where('adm_trn_term.client_id',Auth::User()->client_id);
        if(Auth::User()->access_to_academic_struct_id)
        {
          $terms = $terms->whereIn('adm_trn_term.academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id));
        }

        $this->data['term_list'] = $terms->whereNull('c.term_id')
      ->get();

      // dd($this->data['term_list']);

      
      $terms= MstCourse::where('adm_mst_courses.client_id',Auth::User()->client_id);
    
      if(Auth::User()->access_to_academic_struct_id)
        {
          $terms = $terms->whereIn('adm_mst_courses.academic_struct_id',explode(',',Auth::User()->access_to_academic_struct_id));
        }


        $this->data['course_list'] = $terms->get();
      //dd($this->data['course_list']);

      
      $formHtml = view(theme_admin.'.course_program.assign_course', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('courseprogram.assign_course',$program_id)]);
    }


  }


  public function assignCourseupdate(Request $request,$term_id,$program_id)
  {

    if($request->isMethod('post')) {


      //dd($request->input());


      $rule  =  array(
        'term_id' => 'required',
        //'slug' => 'required|unique:courses,slug',
        'course_id' => 'required',

      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $course_id_array = $request->input('course_id');
          $programs_details = ProgramModel::find($program_id);

          /*field delete data*/
          $pre_data = Course::where('program_id',$program_id)->where('term_id',$term_id)->get();
          $is_delete = false;
          $is_save_data = false;
          foreach($pre_data as $key=>$value)
          {
            if(!in_array($value->mst_courses_id,$course_id_array))
            {
              $is_delete = Course::where('id',$value->id)->delete();
              ActivityLog::create_activity_log('delete', 'Course', $value->id);         
            }

          }

          $saveData = array();
          foreach($course_id_array as $key=>$value)
          {
            $course_mst_info  = MstCourse::find($value);
            if(Course::where('program_id',$program_id)->where('term_id',$term_id)->where('mst_courses_id',$value)->count() == 0)
            {

        

              $saveData[] = array(

                'mst_courses_id'=>$value,

                'is_elective_course'=>$course_mst_info->is_elective_course,

                'term_id'=>$term_id,

                'program_id'=>$program_id,

                'client_id'=>Auth::user()->client_id,

                'academic_group_id'=>$course_mst_info->academic_group_id,

                'academic_struct_id'=>$course_mst_info->academic_struct_id,


                'course_template_header_id'=>$course_mst_info->course_template_header_id,

                'language_id'=>$course_mst_info->language_id,

                'course_code'=>$course_mst_info->course_code,

                'title'=>$course_mst_info->title,

                'short_detail'=>$course_mst_info->short_detail,

                'detail'=>$course_mst_info->detail,

                'course_credits'=>$course_mst_info->course_credits,


                'featured'=>$course_mst_info->featured,

                'slug'=>$course_mst_info->slug,

                'preview_image'=>$course_mst_info->preview_image,

                'type'=>$course_mst_info->type,

                'duration'=>$course_mst_info->duration,

                'duration_type'=>$course_mst_info->duration_type,

                'created_by'=>Auth::User()->id,

              );
            }


          }


          if(!empty($saveData))
          {

            $is_save_data = Course::insert($saveData);
            ActivityLog::create_activity_log('create', 'Course', '-100');         
            
            

          }

          if($is_save_data||$is_delete)
          {
            DB::commit();

            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$programs_details->name])]);


          }

          else
          {

            return \Response::json(['status' => 'false', 'errors'=> trans('flash.Error',['module'=>__('adminstaticword.Course').' '. __('adminstaticword.Course')]), 'success_details'=> trans('flash.Error',['title'=>$programs_details->name])]);
          }

          
        }
        catch(Exception $e) {

          DB::rollback(); 
          return back();
        }
      }
    } else {

      $this->data['disable']=1;

      $this->data['term_list'] =   Terms::
      leftJoin('courses as c',function($join) use($program_id){
        $join->on('c.term_id','adm_trn_term.term_id')
        ->where('c.program_id',$program_id);
      })
      ->select('adm_trn_term.*')
      ->where('adm_trn_term.client_id',Auth::User()->client_id)
      ->where(function($con) use($term_id){
        $con->whereNull('c.term_id')
        ->orWhere('c.term_id',$term_id);
      })
      ->groupBy('adm_trn_term.term_id')
      ->get();






      $this->data['course_list'] = MstCourse::where('adm_mst_courses.client_id',Auth::User()->client_id)->get();

      $this->data['select_term_id'] = $term_id;
      $select_course_list=Course::where('program_id',$program_id)->where('term_id',$term_id)->select('mst_courses_id')->get();
      $select_course_array = array();
      foreach($select_course_list as $key=>$value)
      {
        $select_course_array[] = $value->mst_courses_id;

      }

      $this->data['select_course_array']=$select_course_array;
      
      $formHtml = view(theme_admin.'.course_program.assign_course', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('courseprogram.assign_course_update',[$term_id,$program_id])]);
    }


  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
  {
    if(!permissionCheck(['semester_update','All Permission'])) {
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
              $data = ProgramModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Program', $request->id);         
              DB::commit();
              $status_change = ['module'=>__('adminstaticword.Semester'),'title'=>$data->name];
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
    if(!permissionCheck(['semester_delete','All Permission'])) {
      return response()->json(['error' => trans('flash.NoPermission')]);
    }
    if($request->ajax()) {
      DB::beginTransaction();
			try {
					$data = ProgramModel::findOrFail($id);
					$old_data = $data;
					$data->delete();
          ActivityLog::create_activity_log('delete', 'Program', $id);         
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Semester')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
  }

  public function assignStudent(Request $request, $id = null){
    $this->data['id'] = $id;
    if ($request->ajax()) {
      try
      {
        //dd($request->exam_type);
        $students = ProgramModel::join('courses as ps','ps.program_id', '=', 'adm_mst_program.program_id'); 
        if($request->exam_type == "e"){ // Assigned
          $students->LeftJoin('adm_tran_course_student as cs','cs.course_id', '=', 'ps.id');       
          $students->join('users','cs.user_id', '=', 'users.id');        
          $students->join('adm_trn_term','ps.term_id', '=', 'adm_trn_term.term_id');
          $students = $students->where('adm_mst_program.program_id','=', $id);
          if($request->active_term_id){
            $students = $students->where('adm_trn_term.term_id','=', $request->active_term_id);
          } else {
            $active_term_id = "amit";
            if(Course::where('program_id', $id)->count() > 0){
              $act_trm_data = Course::join('adm_trn_term','adm_trn_term.term_id','=', 'courses.term_id')->where(['courses.program_id' => $id, 'adm_trn_term.is_active' => 'y'])->orderBy('id', 'DESC')->first('adm_trn_term.term_id');
              if(isset($act_trm_data) && !empty($act_trm_data)){
                $active_term_id = $act_trm_data->term_id;
              }
            }

            $students = $students->where('adm_trn_term.term_id','=', $active_term_id);
          }
        }
        if($request->exam_type == "q"){  // to be assigned
          $students->Join('adm_tran_program_student as cs','cs.program_id', '=', 'adm_mst_program.program_id');       
          $students->join('users','cs.user_id', '=', 'users.id');        
          $students->join('adm_trn_term','ps.term_id', '=', 'adm_trn_term.term_id');      
          if($request->term_id){
            $students = $students->where('adm_trn_term.term_id','=', $request->term_id);
          }
          else{
            $students = $students->where('adm_trn_term.term_id','=', 'testss1111');
          }
          if($request->program_id){
            $students = $students->where('adm_mst_program.program_id','=', $request->program_id);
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
      if(!permissionCheck(['semester_assign_students','All Permission'])) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['active_term'] = Terms::getClientTerms(Auth::User()->client_id);
      $this->data['program_term'] = Terms::getProgramTerms($id);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['term_list'] = Terms::where(['client_id'=> Auth::User()->client_id])->get();
      return view(view_admin.'.course_program.assign-student', $this->data);
      //return view(theme_admin.'.course_program.assign-student', $this->data);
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
          ActivityLog::create_activity_log('delete', 'Course Student Temp', '-100');         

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
          ActivityLog::create_activity_log('create', 'Course Student', '-100');         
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

  public function promoteStudent(Request $request, $id = null){
    if(!permissionCheck(['semester_promote_students','All Permission']))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }
    $this->data['id'] = $id;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

    if ($request->ajax()) {
      try
      {
        //dd($request->exam_type);
        $students = ProgramStudentModel::join('users','adm_tran_program_student.user_id', '=', 'users.id');

          if($request->term_id){
            $students = $students->where('adm_tran_program_student.term_id','=', $request->term_id);
          }
          if($request->program_id){
            $students = $students->where('adm_tran_program_student.program_id','=', $request->program_id);
          }
          if($request->university_program_id){
            $students = $students->where('adm_tran_program_student.university_program_id','=', $request->university_program_id);
          }

          $students = $students->where('adm_tran_program_student.is_active','y');
          $students = $students->where('adm_tran_program_student.client_id',Auth::User()->client_id);

        $students = $students->select( 'users.id as user_id','users.full_name','users.email','adm_tran_program_student.program_student_id')->groupBy('users.id');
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
      // if(!permissionCheck(['semester_assign_students','All Permission'])) {
      //   return redirect()->back()->withErrors(trans('flash.NoPermission'));
      // }

      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);

      $this->data['active_term'] = Terms::getClientTerms(Auth::User()->client_id);
      $this->data['program_term'] = Terms::getProgramTerms($id);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['term_list'] = Terms::where(['client_id'=> Auth::User()->client_id])->get();


      $section_list = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y');
      if(!empty($parentChildAccount))
      {
        $section_list = $section_list->where(function($con) use($parentChildAccount){
        $con->whereIn('academic_struct_id',$parentChildAccount)
        ->orWhereNull('academic_struct_id');
        });
      }
      $section_list = $section_list->get();
      $this->data['sections'] = $section_list;

      return view(view_admin.'.course_program.promote-student', $this->data);
      //return view(theme_admin.'.course_program.assign-student', $this->data);
    }
  }

  public function updatePromoteStudent(Request $request){
    $input = array();
    if($request->isMethod('post')) {      
      $rule  =  array(
        'program_term_id' => 'required',
        //'course_id' => 'required',
        'section_id' => 'required',
        'u_program_id' => 'required'
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          //dd($request);
          foreach($request->program_student_id as $program_student_id)
          {

            $selectData = ProgramStudentModel::where('program_student_id',$program_student_id)
            ->first();

            if(isset($selectData))
            {
              $subinput = array(
                'academic_struct_id'    =>  $selectData->academic_struct_id,                
                'user_id'               =>  $selectData->user_id,
                'program_id'            =>  $selectData->program_id,                
                'roll_no'               =>  $selectData->roll_no,
                'promote_from'          =>  $selectData->promote_from,
                'client_id'             =>  Auth::User()->client_id,
                'is_active'             =>  'y',
                'created_by'            =>  Auth::User()->id,                
                'erp_id'                =>  $selectData->erp_id,
                
                'university_program_id' =>  $request->u_program_id,
                'term_id'               =>  $request->program_term_id,
                'section_id'            =>  $request->section_id,
                'section_id_2'          =>  $request->section_id_2,
                'section_id_3'          =>  $request->section_id_3,
              );
              //dd($subinput);
              $insertProgramId = ProgramStudentModel::insertGetId($subinput);

              $uodateRecord = ProgramStudentModel::where('program_student_id',$program_student_id)->update(['is_active' => 'n']);
            }         
          }     
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Promote',['module'=>__('adminstaticword.Student')]), 'success_details'=> trans('flash.PromoteSuccessfully',['nos'=>count($request->program_student_id)])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }

  }



}
