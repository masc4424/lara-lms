<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Avatar;



use App\CourseInclude;
use App\WhatLearn;
use App\CourseChapter;
use App\RelatedCourse;
use App\CourseClass;
use App\Categories;
use App\User;
use App\Wishlist;
use App\ReviewRating;
use App\Question;
use App\Announcement;
use App\Order;
use App\Answer;
use App\Cart;
use App\ReportReview;
use App\SubCategory;
use App\QuizTopic;
use App\Quiz;
use App\BundleCourse;
use App\CourseProgress;
use App\Adsense;
use App\Assignment;
use App\Appointment;
use App\BBL;
use App\Meeting;
use App\Currency;
use App\PlanSubscribe;
use App\Setting;
use App\Googlemeet;
use App\JitsiMeeting;
use App\RefundPolicy;
use App\AcademicGroupModel;
use App\AcademicStructModel;
use App\CourseTemplateHeaderModel;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseContentModel;
use App\CourseStructureContentSessionModel;
use App\SectionModel;
use App\CourseUser;
use App\CoursePageModel;
use App\MediaTypeModel;
use App\CourseStudentModel;
use App\Course;
use App\MstCourse;
use App\UniversityProgramModel;
use App\ProgramModel;
use App\Terms;
use App\CourseCategoryModel;
use App\CourseTypeModel;
use App\ProgramStudentModel;
use App\AwardModel;
use App\CommonModel;
use App\Models\UniversityProgramCourseModel;
use App\Models\ActivityLog;
use App\Helpers\ImageHelper;

use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CourseReportExport;
use App\GroupModel;
use App\Models\CertificateHeader;

class CourseController extends Controller
{
    
  /**
   * Display a listing of the resource.
   *
   * @return \Illuminate\Http\Response
   */

  public function index(Request $request, $param = null)
  { 
    $this->data['academic_structure'] = AcademicStructModel::get_acccount_structure();

    $this->data['segment'] = request()->segment(2);

    $this->data['lest_term_id']=$lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->count() ? Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id : -1;

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);

  


    if ($request->ajax()) {
      try
      {


        sleep(1);
        $courses =  Course::join('adm_trn_term','adm_trn_term.term_id','courses.term_id')
                          ->join('adm_mst_university_program_course as upc','upc.mst_courses_id','courses.mst_courses_id')
                          ->join('adm_mst_university_program as up','up.university_program_id','upc.university_program_id')
                          ->join('adm_mst_courses as mc','mc.mst_courses_id','courses.mst_courses_id')
                          ->leftJoin('adm_gc_marking_scheme_mst_course as msmc', 'msmc.mst_course_id', '=', 'mc.mst_courses_id')
                          ->leftJoin('adm_mst_gc_marking_scheme_header as gmsh', 'gmsh.gc_marking_scheme_header_id', '=', 'msmc.gc_marking_scheme_header_id')
                          ->leftJoin('adm_mst_result_formate_header as rfh', 'rfh.result_formate_header_id', '=', 'mc.result_formate_header_id')
                          ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                          ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                          ->leftJoin('users as u','cu.user_id','u.id')
                          
                          ->where('courses.client_id', '=' , Auth::User()->client_id)
                          ->where('adm_trn_term.is_active','y');

        if(!empty($parentChildAccount))
        {
          $courses = $courses->whereIn('up.academic_struct_id',$parentChildAccount);
        }                  
        if($request->name)
        {
          $courses =$courses->where('courses.title','like','%'.$request->name.'%');
        }

        if($request->code)
        {
          $courses =$courses->where('courses.course_code','like','%'.$request->code.'%');
        }

        if($request->term_id)
        {
          $courses =$courses->where('courses.term_id',$request->term_id);
        }
        else
        {


          
          $courses =$courses->where('courses.term_id',$lest_term_id);

        }

        if($request->university_program_id)
        {
          $courses =$courses->where('up.university_program_id',$request->university_program_id);
        }

        if($request->program_id)
        {
          $courses =$courses->where('courses.program_id',$request->program_id);
        }

        if ($request->academic_struct_id) {
          $courses = $courses->where('mc.academic_struct_id', $request->academic_struct_id);
        }

        if($request->course_category_id)
        {
          $courses =$courses->where('courses.course_category_id',$request->course_category_id);
        }

        if($this->data['segment'] == "elective")
        {
          $courses =$courses->where('courses.is_elective_course','like','%y%');
        } else {
          $courses =$courses->where('courses.is_elective_course','like','%n%');
        }
        $courses = $courses->select(['courses.id','courses.academic_struct_id' ,'p.name','courses.course_code', 'courses.title', 'term_name', 'courses.is_active', 'gmsh.name as marking_scheme','rfh.name as grading_scheme','rfh.result_formate_header_id','gmsh.gc_marking_scheme_header_id', DB::raw("group_concat(DISTINCT CONCAT(u.id,'-',u.full_name,'-',if(u.user_img,u.user_img,'df.png'))) as instructors")])
        ->orWhere('courses.term_id','DESC')
        ->groupBy('courses.id');

        if($request->input('search.value')){
        
          $courses = $courses->get();
        }
       

       $ChildAccount = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
        $ParentAccount = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);

        if(permissionCheck(['course_section_view','All Permission'])){
          $course_section_view = true;
        } else{
          $course_section_view = false;
        }
        if(permissionCheck(['active_course_update','All Permission'])) {
          $active_course_update = true;
        } else{
          $active_course_update = false;
        }
        if(permissionCheck(['course_student_view','All Permission'])) {
          $course_student_view = true;
        } else{
          $course_student_view = false;
        }
        if(permissionCheck(['course_student_assign','All Permission'])) {
          $course_student_assign = true;
        } else{
          $course_student_assign = false;
        }
        if(permissionCheck(['active_course_delete','All Permission'])) {
          $active_course_delete = true;
        } else{
          $active_course_delete = false;
        }
        if(permissionCheck(['active_course_view','All Permission'])) {
          $active_course_view = true;
        } else{
          $active_course_view = false;
        }

        return DataTables::of($courses)
            ->addIndexColumn()
            ->addColumn('marking_scheme', function($row){
                return $row->marking_scheme != null ? '<a href="'.route('grading-certificate.marking-scheme.view', $row->gc_marking_scheme_header_id).'">'.$row->marking_scheme.'</a>' : '--';
              })
              ->addColumn('grading_scheme', function($row){
                return $row->grading_scheme != null ? '<a href="'.route('master_setup.details', [11, $row->result_formate_header_id]).'">'.$row->grading_scheme.'</a>' : '--';
              })
            ->addColumn('instructors', function($row) use($course_section_view) {
              if($row->instructors) {
                $instructors = explode(',',$row->instructors);
                $btn = '<div class="d-flex align-items-center avatar-group gap-1">';
                foreach($instructors as $value)
                {
                  $instructor = explode('-',$value);

                  // if(!empty($instructor[2]) && ImageHelper::file_exists_check('profile_img/'.$instructor[2]))
                  // {
                  //   $image_path = ImageHelper::file_get_path('profile_img/'.$instructor[2]);
                  //   $btn .= '<div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="'.$instructor[1].'" data-bs-original-title="'.$instructor[1].'"><img src="'.$image_path.'" alt="Avatar" class="rounded-circle pull-up"></div>';
                  // }
                  // else
                  // {
                    $shortname = strtoupper(substr($instructor[1], 0, 1));
                    //$image_path = Avatar::create($shortname)->toBase64();
                    $image_path = default_user_profile_image($shortname,"rounded-circle pull-up");
                    $btn .= '<div class="avatar avatar-sm" data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top" class="avatar pull-up" aria-label="'.$instructor[1].'" data-bs-original-title="'.$instructor[1].'">'.$image_path.'</div>';
                  //}
                  
                }
                $btn .= '</div>';
              } else {
                $btn = '';
                if($course_section_view){
                $btn = '<a href="'.route('course.section',$row->id).'" class="btn btn-primary btn-sm waves-effect waves-light">Assign</a>';
                }
              }
              return $btn;
            })
            ->addColumn('action', function($row) use($ChildAccount,$ParentAccount, $active_course_update, $course_student_view, $course_student_assign, $active_course_delete){
              $btn = '';
              if($active_course_update || $course_student_view || $course_student_assign || $active_course_delete) {
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';
                          if($active_course_update) {
                            
                            if(in_array($row->academic_struct_id,$ChildAccount) || empty($ParentAccount))
                            {
                              $btn.= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Publish" : "Unpublish").'</a>';
                            }
                          }

                          if($course_student_view) {
                            $btn.= '<div class="dropdown-divider"></div><a href="'.route('teacher_student_view.course.content',$row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">Learner View</a>';
                          }
                          // Assign Students//
                          if($course_student_assign) {
                            $btn.= '<div class="dropdown-divider"></div><a href="'.route('course.student', $row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">Assign Learners</a>';
                          }

                       //   if(permissionCheck(['view_co_po','All Permission'])) {
                          $btn.= '<div class="dropdown-divider"></div><a href="'.route('course.copo', $row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">View CO-PO</a>';
                       //   }

                          if($active_course_delete) {

                            if(in_array($row->academic_struct_id,$ChildAccount) || empty($ParentAccount))
                            {
                              $btn.= '<div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                            }
                          }
                        $btn.= '</div>
                        </div>';
                if($active_course_update) {
                  $btn.= '<a href="'.route("course.edit",$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                }
              }
              return $btn;
            })

            ->addColumn('title_link', function($row) use($active_course_view){
              $btn = '';
              if($active_course_view) {
                $btn= '<a href="'.route("course.content",$row->id).'"> '.$row->title.' </a>';
              }
                return $btn;
            })
            ->rawColumns(['instructors','marking_scheme','grading_scheme','action','programs','title_link'])
            ->make(true);


      }
    catch(Exception $e)
    {
      return null;
    }        
    } else {
      if(!permissionCheck(['active_course_list','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram($parentChildAccount);
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::getActiveCourseRelatedTerms();
      $this->data['course_category_list'] = CourseCategoryModel::where('client_id', '=' ,Auth::User()->client_id)->where('is_active', 'y')->get();
      return view(theme_admin.'.course.index',$this->data);
    }
  }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request)
    {
     
      if($request->isMethod('post')) {
        $rule  =  array(
          'title' => 'required',
          //'slug' => 'required|unique:courses,slug',
          'academic_group_id' => 'required',
          'academic_struct_id' => 'required',
          'course_template_header_id' => 'required',
        );
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          DB::beginTransaction();
          try {
            $input = $request->all();
            $input['client_id'] = Auth::User()->client_id;
            if(!isset($request->featured)) {
              $input['featured'] = 0;
            }
            $data = Course::create($input);
            $data->save();
            $insertId = $data->id;
            ActivityLog::create_activity_log('create', 'Course', $insertId);

            DB::commit();
            return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$data->title])]);
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
      } else {
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
        $formHtml = view(theme_admin.'.course.form_popup', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.create')]);
      }
      // $academic_structure_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      // $templates = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();       
      // return view('admin.course.create',compact("academic_structure_group","templates")); 
    }


    public function chooseTerm(Request $request)
    {
      if($request->isMethod('post')) {
        $rule  =  array(
          'term' => 'required',
     
        );
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
     
            $this->data['term']= $term_id = $request->input('term');

            return redirect()->route('course.create_active_course', $term_id);
        
          
        }
      } else {
        
        $this->data['term_list'] = Terms::getClientTerms('client_id',Auth::User()->client_id);
        $formHtml = view(theme_admin.'.course.choose_term', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.choose_term')]);
      }
      
    }


    /*Create Active Course Index Page*/

    public function createActiveCourse(Request $request,$term_id,$program_id=null)
    {
   
     if ($request->ajax()) {

        $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->leftJoin('adm_mst_program as p','courses.program_id','p.program_id')

                    ->where('courses.term_id',$term_id);




               
        $courseSubject  =  $courses->select(['p.program_id','courses.term_id'])
                    ->selectRaw('GROUP_CONCAT( DISTINCT concat( `courses`.`id`,"~~~",courses.title) SEPARATOR "###") AS assign_course,courses.id as sl_no,p.name as programs')
                    ->groupBy('courses.program_id')
                    ->orderBy('p.program_id')
                    ->get();


         
        return DataTables::of($courseSubject)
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

           

           
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                             
                              <form class="form-delete" id="form_delete_'.$row->program_id.'" data-title="'.$row->programs.'" action="'.route("course.discurd_active_course",[$row->term_id,$row->program_id]).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>
                          </div>
                          </div>';
       
                  $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route("course.edit_assign_active_course",[$row->term_id,$row->program_id]).'" data-title="'. __("adminstaticword.edit") .' '. __('adminstaticword.Assign').' '. __('adminstaticword.Course').'"><i class="text-primary ti ti-pencil"></i></a>';

                  return $btn;
              })
              ->rawColumns(['action','assign_course'])
              ->make(true);
      } 
      else
      {


        $this->data['term_info'] = Terms::where('client_id',Auth::User()->client_id)->find($term_id);
        if($this->data['term_info']) 
        {
          return view(theme_admin.'.course.create_active_course',$this->data);
        }
        else
        {
          return back()->withErrors(['No active term found.']);
        }
        

      }




    }

    /*Assign Tear ->program->course in popup*/

    public function assignActiveCourse(Request $request,$term_id)
    {

      if($request->isMethod('post')) {


        $rule  =  array(
          'program_id' => 'required',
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
            $programs_details = ProgramModel::find($request->input('program_id'));

            foreach($course_id_array as $key=>$value)
            {
              $course_mst_info  = MstCourse::find($value);

              $saveData[] = array(

                'mst_courses_id'=>$value,

                'is_elective_course'=>$course_mst_info->is_elective_course,

                'term_id'=>$term_id,

                'program_id'=>$request->input('program_id'),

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

                'is_student_assign_semester_split' => $course_mst_info->is_student_assign_semester_split,

                'course_type_id' =>$course_mst_info->course_type_id,

                'award_id' =>$course_mst_info->award_id,

                'l' =>$course_mst_info->l,
                't' =>$course_mst_info->t,
                'p' =>$course_mst_info->p,




              );
            }




            if(!empty($saveData))
            {

              $is_save_data = Course::insert($saveData);
              ActivityLog::create_activity_log('create', 'Course', '-100');         

              DB::commit();
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Added',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.AddedSuccessfully',['title'=>$programs_details->name]),'redirect'=>route('course.index')]);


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

        $this->data['program_list'] = ProgramModel::
        leftJoin('courses as c',function($join) use($term_id){
          $join->on('c.program_id','adm_mst_program.program_id')
          ->where('c.term_id',$term_id);
        })
        ->select('adm_mst_program.*')
        ->whereNull('c.program_id')
        ->where('adm_mst_program.client_id',Auth::User()->client_id)
        ->get();

        $this->data['course_list'] = MstCourse::
        leftJoin('courses as c',function($join) use($term_id){
          $join->on('adm_mst_courses.mst_courses_id','c.mst_courses_id')
          ->where('c.term_id',$term_id);
        })
        ->where(function($con){
          $con->whereNull('c.id')->orWhere('adm_mst_courses.is_elective_course','y');
        })
        ->where('adm_mst_courses.client_id',Auth::User()->client_id)
        ->select('adm_mst_courses.*')
        ->groupBy('adm_mst_courses.mst_courses_id')
        ->get();
        //dd($this->data['course_list']);

       
        $formHtml = view(theme_admin.'.course.assign_active_course', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.assign_active_course',$term_id)]);
      }


    }


    public function editAssignActiveCourse(Request $request,$term_id,$program_id)
    {

      if($request->isMethod('post')) {


        //dd($request->input());


        $rule  =  array(
          'program_id' => 'required',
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
            $programs_details = ProgramModel::find($request->input('program_id'));

            /*field delete data*/
            $pre_data = Course::where('program_id',$request->input('program_id'))->where('term_id',$term_id)->get();
            $is_delete = false;
            $is_save_data = false;
            foreach($pre_data as $key=>$value)
            {
              if(!in_array($value->mst_courses_id,$course_id_array))
              {
                $is_delete = Course::where('id',$value->id)->delete();
                ActivityLog::create_activity_log('delete', 'Active Course', $value->id);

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

                  'program_id'=>$request->input('program_id'),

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


                  'course_type_id' =>$course_mst_info->course_type_id,

                  'award_id' =>$course_mst_info->award_id,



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

        $this->data['program_list'] = ProgramModel::
        leftJoin('courses as c',function($join) use($term_id){
          $join->on('c.program_id','adm_mst_program.program_id')
          ->where('c.term_id',$term_id);
        })
        ->select('adm_mst_program.*')
        ->where(function($con) use($program_id){
          $con->whereNull('c.program_id')
          ->orWhere('c.program_id',$program_id);
        })
        ->where('adm_mst_program.client_id',Auth::User()->client_id)
        ->groupBy('adm_mst_program.program_id')
        ->get();

        $this->data['course_list'] = MstCourse::
        leftJoin('courses as c',function($join) use($term_id){
          $join->on('adm_mst_courses.mst_courses_id','c.mst_courses_id')
          ->where('c.term_id',$term_id);
        })
        ->where(function($con) use($program_id){
          $con->whereNull('c.id')->orWhere('adm_mst_courses.is_elective_course','y')->orWhere('c.program_id',$program_id);
        })
        ->where('adm_mst_courses.client_id',Auth::User()->client_id)
        ->select('adm_mst_courses.*')
        ->groupBy('adm_mst_courses.mst_courses_id')
        ->get();

        $this->data['select_program_id'] = $program_id;
        $select_course_list=Course::where('program_id',$program_id)->where('term_id',$term_id)->select('mst_courses_id')->get();
        $select_course_array = array();
        foreach($select_course_list as $key=>$value)
        {
          $select_course_array[] = $value->mst_courses_id;

        }

        $this->data['select_course_array']=$select_course_array;
       
        $formHtml = view(theme_admin.'.course.assign_active_course', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.edit_assign_active_course',[$term_id,$program_id])]);
      }


    }

    public function discurdActiveCourse(Request $request,$term_id,$program_id)
    {

      $course = Course::where('term_id',$term_id)->where('program_id',$program_id)->get();

      foreach($course as $key=>$value)
      {

        $is_delete = Course::where('id',$value->id)->delete();
        ActivityLog::create_activity_log('delete', 'Active Course', $value->id);

        //Wishlist::where('course_id', $value->id)->delete();
        //Cart::where('course_id', $value->id)->delete();
        //ReviewRating::where('course_id', $value->id)->delete();

      }

      

      
    
      
      return back()->with('delete',trans('flash.DeletedSuccessfully'));
      
    }


    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */

    // public function store(Request $request)
    // {
    //     $this->validate($request,[
    //       'title' => 'required',
    //       'slug' => 'required|unique:courses,slug',
    //       'academic_group_id' => 'required',
    //       'academic_struct_id' => 'required',
    //       'course_template_header_id' => 'required',
    //     ]);

    //     $input = $request->all();
    //     $input['client_id'] = Auth::User()->client_id;
    //     if(!isset($request->featured)) {
    //       $input['featured'] = 0;
    //     }
    //     if(!isset($request->status)) {
    //       $input['status'] = 0;
    //     }
    //     $data = Course::create($input);
    //     if($file = $request->file('preview_image')) 
    //     {        
    //       $optimizeImage = Image::make($file);
    //       $optimizePath = public_path().'/images/course/';
    //       $image = time().$file->getClientOriginalName();
    //       $optimizeImage->save($optimizePath.$image, 72);
    //       $data->preview_image = $image;
    //     }
    //     $data->save();
    //     return redirect('course-mgt');
    // }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  $id
     * @return \Illuminate\Http\Response
     */

    public function edit(Request $request, $id)
    {

      // Add the line to fetch academic structure data
      $this->data['academic_structure'] = AcademicStructModel::get_course_acccount_structure();

      $this->data['ChildAccount'] = CommonModel::childAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['ParentAccount'] = CommonModel::parentAccountStructure(Auth::User()->last_login_auth_struct);

      if($request->isMethod('post')) {
        $rule  =  array(
          'title' => 'required',
          //'slug' => 'required|unique:courses,slug',
          //'academic_group_id' => 'required',
          'academic_struct_id' => 'required',
        );
        $validator = Validator::make($request->all(),$rule);
        if($validator->fails()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          DB::beginTransaction();
          try {
            $input = $request->all();
            $mstCourseInput = [
                'course_duration'              => $request->input('course_duration') ?: null,
                'reactivate_course_yr'         => $request->input('reactivate_course_yr') ?: null,
                'course_due_date_reset_month'  => $request->input('course_due_date_reset_month') ?: 0,
                'updated_by'                   => Auth::User()->id,
                'updated_at'                   => now(),
            ];

            unset(
                $input['course_due_date'],
                $input['course_duration'],
                $input['reactivate_course_yr'],
                $input['course_due_date_reset_month']
            );
            $input['client_id'] = Auth::User()->client_id;
            if(!isset($request->featured)) {
              $input['featured'] = 0;
            }
           
            $input['is_student_assign_semester_split'] = (!empty($request->input('is_student_assign_semester_split')) && $request->input('is_student_assign_semester_split')=='on') ?'y':'n';

            $input['course_type_id'] = $request->input('course_type_id');

            $input['award_id'] = $request->input('award_id');
            $input['contain_seperation'] = $request->input('contain_seperation');

            $input['l'] = $request->input('Periods_per_week_L');
            $input['t'] = $request->input('Periods_per_week_T');
            $input['p'] = $request->input('Periods_per_week_P');

            //dd($input);
            
            $data = Course::findOrFail($id);
            //$data->title = $data->title . ' ('.$data->course_code . ')';

            // Start Preview limages//
            if($request->hasFile('preview_image')) {
            $file = $request->file('preview_image');

            $filename = ImageHelper::file_upload($file,'course',$data->preview_image);

            $input['preview_image'] = $filename;
          }
          // End Preview images //


            //dd($input);
            //$data = Course::findOrFail($id);
            $data->update($input);

            $mstCourseId = $data->mst_courses_id ?? $id;

            MstCourse::where('mst_courses_id', $mstCourseId)->update($mstCourseInput);

            $courseDueDate = $request->input('course_due_date') ?: null;

            $courseStudents = DB::table('adm_tran_course_student')
                ->where('course_id', $data->id)
                ->get();

            foreach ($courseStudents as $courseStudent) {

                DB::table('adm_tran_course_user_due_date')->updateOrInsert(
                    [
                        'student_id' => $courseStudent->user_id,
                        'course_id'  => $data->id,
                        'client_id'  => Auth::User()->client_id,
                    ],
                    [
                        'course_student_id' => $courseStudent->course_student_id,
                        'mst_course_id'     => $mstCourseId,
                        'course_due_date'   => $courseDueDate,
                        'is_active'         => 'y',
                        'updated_by'        => Auth::User()->id,
                        'updated_at'        => now(),
                        'created_by'        => Auth::User()->id,
                        'created_at'        => now(),
                    ]
                );

                /*
                * Create/update reactivation record for every enrolled student.
                * This is required even if the student has not completed the course.
                */
                if (!empty($courseDueDate) && !empty($request->input('reactivate_course_yr'))) {

                    $calculatedReactivateDate = \Carbon\Carbon::parse($courseDueDate)
                        ->addMonths((int) ($request->input('reactivate_course_yr') * 12))
                        ->toDateString();

                    DB::table('adm_tran_course_student_reactive')->updateOrInsert(
                        [
                            'course_student_id' => $courseStudent->course_student_id,
                            'mst_course_id'     => $mstCourseId,
                            'student_id'        => $courseStudent->user_id,
                            'client_id'         => Auth::User()->client_id,
                        ],
                        [
                            'calculated_reactivate_date' => $calculatedReactivateDate,
                            'completion_date'            => null,
                            'reactivate_course_yr'       => $request->input('reactivate_course_yr'),
                            'is_reactivated'             => 'n',
                            'reactivated_at'             => null,
                            'created_by'                 => Auth::User()->id,
                            'created_at'                 => now(),
                            'updated_at'                 => now(),
                        ]
                    );
                }
            }

            ActivityLog::create_activity_log('update', 'Active Course', $id);

            // ✅ Certificate mapping update/insert
            if ($request->filled('certificate_header_id')) {

                $existingMap = DB::table('adm_mst_certificate_course_map')
                    ->where('course_id', $id)
                    ->where('client_id', Auth::user()->client_id)
                    ->first();

                if ($existingMap) {

                    DB::table('adm_mst_certificate_course_map')
                        ->where('course_id', $id)
                        ->where('client_id', Auth::user()->client_id)
                        ->update([
                            'certificate_header_id' => $request->certificate_header_id,
                            'updated_by'            => Auth::user()->id,
                            'updated_at'            => now(),
                        ]);

                } else {

                    DB::table('adm_mst_certificate_course_map')->insert([
                        'certificate_header_id' => $request->certificate_header_id,
                        'course_id'             => $id,
                        'client_id'             => Auth::user()->client_id,
                        'created_by'            => Auth::user()->id,
                        'created_at'            => now(),
                        'is_active'             => 'y',
                    ]);
                }
            }

            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Settings')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->title]));
            //return redirect()->route('course.index', $id);
            return redirect()->route('course.index');
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
      } else {

        $this->data['id'] = $id;
        $cor = Course::find($id);
        if ($cor) {
            $mstCourseId = $cor->mst_courses_id ?? $id;

            $mstCourse = MstCourse::where('mst_courses_id', $mstCourseId)->first();

            if ($mstCourse) {
                $courseUserDueDate = DB::table('adm_tran_course_user_due_date')
                    ->where('course_id', $cor->id)
                    ->where('client_id', Auth::User()->client_id)
                    ->where('is_active', 'y')
                    ->orderBy('course_user_due_date_id', 'desc')
                    ->first();

                $cor->course_due_date = $courseUserDueDate->course_due_date ?? null;
                $cor->course_duration = $mstCourse->course_duration;
                $cor->reactivate_course_yr = $mstCourse->reactivate_course_yr;
                $cor->course_due_date_reset_month = $mstCourse->course_due_date_reset_month;
            }
        }

     
        $this->data['row'] = $cor;
        $this->data['course_title'] = $this->data['row']->title;
        $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';
        
        //dd($this->data['row']);

        $this->data['course_type_list'] = CourseTypeModel::where('client_id', '=' ,Auth::User()->client_id)->get();

        $this->data['award_list'] = AwardModel::where('client_id', '=' ,Auth::User()->client_id)->get();


        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        // $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$cor->academic_group_id);
        $this->data['certificates'] = CertificateHeader::where('client_id', Auth::User()->client_id)
                                ->where('is_active', 'y')
                                ->where('type', 'c')
                                ->get();

        $this->data['certificateMap'] = DB::table('adm_mst_certificate_course_map')
                                        ->where('course_id', $id)
                                        ->where('client_id', Auth::User()->client_id)
                                        ->first();
        $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
        $this->data['title'] = __('adminstaticword.Settings');
        $this->data['custom_js'] = 'course_settings.js';
        $this->data['tab_content'] = view(theme_admin.'.course.tabs.settings', $this->data)->render();
        return view(theme_admin.'.course.form', $this->data);
      }
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\course  $course
     * @return \Illuminate\Http\Response
     */

    public function update(Request $request, $id)
    {
      $this->validate($request,[
        'title' => 'required',
        'slug' => 'required|unique:courses,slug,'.$id,
        'academic_group_id' => 'required',
        'academic_struct_id' => 'required',
        'course_template_header_id' => 'required',
      ]);

      $course = Course::findOrFail($id);
      $input = $request->all();
           
      if ($file = $request->file('image')) {
        if($course->preview_image != null) {
          $content = @file_get_contents(public_path().'/images/course/'.$course->preview_image);
          if ($content) {
            unlink(public_path().'/images/course/'.$course->preview_image);
          }
        }
        $optimizeImage = Image::make($file);
        $optimizePath = public_path().'/images/course/';
        $image = time().$file->getClientOriginalName();
        $optimizeImage->save($optimizePath.$image, 72);
        $input['preview_image'] = $image;
      }

      $course->update($input);
      ActivityLog::create_activity_log('update', 'Active Course', $id);

      Session::flash('success',trans('flash.UpdatedSuccessfully'));
      return redirect('course-mgt');
    }

    /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_status(Request $request)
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
              $data = Course::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              ActivityLog::create_activity_log('change status', 'Active Course', $request->id);

              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Course'),'title'=>$data->title];
              return response()->json(['success' => ($data->is_active == 'y') ? trans('flash.StatusPublished', $status_change) : trans('flash.StatusUnpublished', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  /**
   * Remove the specified resource from storage.
   *
   * @param  \App\course  $course
   * @return \Illuminate\Http\Response
   */

  public function delete_student(Request $request, $id, $sid)
  {
      if ($request->isMethod('post')) {
          $rule = array(
              'course_student_id' => 'required|array',
          );

          $validator = Validator::make($request->all(), $rule);

          if ($validator->fails()) {
              return response()->json(['errors' => $validator->errors()]);
          } else {
              DB::beginTransaction();

              try {

                  /*
                  * Get students before deleting from adm_tran_course_student.
                  * We need user_id and course_student_id for cleanup.
                  */
                  $courseStudents = CourseStudentModel::where('course_id', $id)
                      ->where('section_id', $sid)
                      ->where('client_id', Auth::User()->client_id)
                      ->whereIn('course_student_id', $request->course_student_id)
                      ->get();

                  $courseStudentIds = $courseStudents->pluck('course_student_id')->toArray();
                  $studentIds = $courseStudents->pluck('user_id')->toArray();

                  /*
                  * Delete user-wise due date records.
                  */
                  DB::table('adm_tran_course_user_due_date')
                      ->where('course_id', $id)
                      ->where('client_id', Auth::User()->client_id)
                      ->whereIn('course_student_id', $courseStudentIds)
                      ->whereIn('student_id', $studentIds)
                      ->delete();

                  /*
                  * Delete reactivation records.
                  */
                  DB::table('adm_tran_course_student_reactive')
                      ->where('client_id', Auth::User()->client_id)
                      ->whereIn('course_student_id', $courseStudentIds)
                      ->whereIn('student_id', $studentIds)
                      ->delete();

                  /*
                  * Now delete course students.
                  */
                  CourseStudentModel::where('course_id', $id)
                      ->where('section_id', $sid)
                      ->where('client_id', Auth::User()->client_id)
                      ->whereIn('course_student_id', $request->course_student_id)
                      ->delete();

                  ActivityLog::create_activity_log('delete', 'Course Student', '-100');

                  DB::commit();

                  $remaining_students = CourseStudentModel::where('course_id', $id)
                      ->where('section_id', $sid)
                      ->where('client_id', Auth::User()->client_id)
                      ->count();

                  return response()->json([
                      'status'        => 'true',
                      'success'       => count($request->course_student_id) . ' students have been removed.',
                      'section_id'    => $sid,
                      'total_student' => $remaining_students
                  ]);

              } catch (Exception $e) {
                  DB::rollback();

                  return response()->json([
                      'status' => 'false',
                      'error'  => 'Failed to delete students.'
                  ]);
              }
          }
      }
  }
   
  public function destroy(Request $request, $id)
  {

    if($request->ajax()) {
      DB::beginTransaction();
      try {
                 
              $course = Course::find($id);
              $value = Course::where('id',$id)->delete();
              ActivityLog::create_activity_log('delete', 'Active Course', $id);

              DB::commit();
              return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Course')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$course->title])]);

            
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }
  }



  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function student(Request $request, $id)
  {

  
    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    $this->data['row'] = Course::find($id);
    $this->data['row']->title = $this->data['row']->title . ' (' . $this->data['row']->course_code . ')';


    $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as section_name',
            'users.role',
            DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')

        ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');

              if(!empty($parentChildAccount))
              {

                $join->whereIn('up.academic_struct_id',$parentChildAccount);
              } 
        })


        //->leftJoin('adm_mst_university_program as up2', 'up2.university_program_id', '=', 'cu.university_program_id')

        
        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('cu.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where('cu.course_id', $id)

        //->WhereNull('cu.university_program_id')
        ->where(function($con){

          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        })
        ->where(function($q) {
            $q->where('users.status', 1)
              ->orWhereNull('cu.user_id');
        })
        ->groupBy('cu.section_id', 'cu.university_program_id');
        //->get();

      //dd($course_sections);

    $section_count = $course_sections->count();

    //dd($section_count);
    $this->data['course_sections'] = $course_sections->get();
    $this->data['active_section'] = [];
    if($section_count) {
      $this->data['active_section'] = $course_sections->first();
    }
    //dd($this->data['active_section']);

    $this->data['program_list'] = UniversityProgramModel::getClientProgram();
    $this->data['section_list'] = SectionModel::getClientSection();

    $this->data['title'] = __('adminstaticword.Students');
    $this->data['custom_js'] = 'course_students.js';
    $this->data['tab_content'] = view(theme_admin.'.course.tabs.students', $this->data)->render();
    return view(theme_admin.'.course.form', $this->data);
  }

  public function assign_students_by_section(Request $request, $id, $sid, $up_id = null)
  {

    $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
    if($request->isMethod('post')) {
      
      $rule  =  array(
        'course_student_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          //$term_id = 1;
          foreach($request->course_student_id as $user_id)
          {
              $term_id = ProgramStudentModel::where([
                      'user_id'   => $user_id,
                      'is_active' => 'y',
                      'client_id' => Auth::user()->client_id
                  ])
                  ->select('term_id')
                  ->first();

              $input = array(
                  'course_id'             => $id,
                  'section_id'            => $sid,
                  'university_program_id' => $up_id ? $up_id : null,
                  'user_id'               => $user_id,
                  'term_id'               => $term_id->term_id,
                  'client_id'             => Auth::User()->client_id,
                  'created_by'            => Auth::User()->id
              );

              $data = CourseStudentModel::create($input);
              $data->save();

              $insertId = $data->course_student_id;

              ActivityLog::create_activity_log('create', 'Active Course Student', $insertId);

              /*
              * Create due-date and reactivation records
              * when a new student is assigned to this course.
              */
              $course = Course::find($id);

              if ($course) {
                  $mstCourseId = $course->mst_courses_id ?? null;

                  $mstCourse = DB::table('adm_mst_courses')
                      ->where('mst_courses_id', $mstCourseId)
                      ->select(
                          'mst_courses_id',
                          'reactivate_course_yr',
                          'course_due_date_reset_month'
                      )
                      ->first();

                  /*
                  * Get course due date from any existing course-user due date
                  * for same course/client. This is the admin-set due date.
                  */
                  $existingDueDate = DB::table('adm_tran_course_user_due_date')
                      ->where('course_id', $id)
                      ->where('client_id', Auth::User()->client_id)
                      ->where('is_active', 'y')
                      ->orderBy('course_user_due_date_id', 'desc')
                      ->value('course_due_date');

                  if (!empty($mstCourseId) && !empty($existingDueDate)) {

                      DB::table('adm_tran_course_user_due_date')->updateOrInsert(
                          [
                              'student_id' => $user_id,
                              'course_id'  => $id,
                              'client_id'  => Auth::User()->client_id,
                          ],
                          [
                              'course_student_id' => $insertId,
                              'mst_course_id'     => $mstCourseId,
                              'course_due_date'   => $existingDueDate,
                              'is_active'         => 'y',
                              'updated_by'        => Auth::User()->id,
                              'updated_at'        => now(),
                              'created_by'        => Auth::User()->id,
                              'created_at'        => now(),
                          ]
                      );

                      if (!empty($mstCourse) && !empty($mstCourse->reactivate_course_yr)) {

                          $calculatedReactivateDate = \Carbon\Carbon::parse($existingDueDate)
                              ->addMonths((int) ($mstCourse->reactivate_course_yr * 12))
                              ->toDateString();

                          DB::table('adm_tran_course_student_reactive')->updateOrInsert(
                              [
                                  'course_student_id' => $insertId,
                                  'mst_course_id'     => $mstCourseId,
                                  'student_id'        => $user_id,
                                  'client_id'         => Auth::User()->client_id,
                              ],
                              [
                                  'calculated_reactivate_date' => $calculatedReactivateDate,
                                  'completion_date'            => null,
                                  'reactivate_course_yr'       => $mstCourse->reactivate_course_yr,
                                  'is_reactivated'             => 'n',
                                  'reactivated_at'             => null,
                                  'created_by'                 => Auth::User()->id,
                                  'created_at'                 => now(),
                                  'updated_at'                 => now(),
                              ]
                          );
                      }
                  }
              }
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Assigned',['module'=>__('adminstaticword.Learners')]), 'success_details'=> trans('flash.AssignedSuccessfully',['nos'=>count($request->course_student_id)])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {

        
      $this->data['row'] = Course::find($id);


      /*$course_sections = DB::table('adm_trn_course_user as cu')
        ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
        ->leftJoin('users','users.id','cu.user_id')
        ->where('cu.client_id',Auth::user()->client_id)
        ->where('cu.course_id',$id)

        ->groupBy('cu.section_id')
        ->select(['cu.course_user_id','cu.section_id','sec.name'])
        ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");


        $this->data['course_sections'] = $course_sections->get();
        $this->data['active_section'] = $course_sections->where('cu.section_id',$sid)->first();*/

        $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as section_name',
            'users.role',
            DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        //->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')

       ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');

              if(!empty($parentChildAccount))
              {

                $join->whereIn('up.academic_struct_id',$parentChildAccount);
              } 
        })

        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('cu.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)        
        ->where('cu.course_id', $id)
        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        })
        ->where(function($q) {
            $q->where('users.status', 1)
              ->orWhereNull('cu.user_id');
        })
        ->groupBy('cu.section_id', 'cu.university_program_id');
      
      
      
      
      $this->data['course_sections'] = $course_sections->get();
      
      if($up_id){ 
        $active_section = $course_sections->where(['cu.section_id' => $sid, 'cu.university_program_id' => $up_id]); 
      } else {
        $active_section = $course_sections->where(['cu.section_id' => $sid]); 
      }
      $active_section = $active_section->first();

     
      $this->data['active_section'] = $active_section;



     

        $this->data['program_list'] = UniversityProgramModel::getClientProgram();
        $this->data['section_list'] = SectionModel::getClientSection();
        $this->data['programs'] = ProgramModel::getClientProgram();
        $this->data['sid'] = $sid;
        $this->data['up_id'] = $up_id;
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        $this->data['custom_js'] = 'course_assign_students.js';
        $this->data['tab_content'] = view(theme_admin.'.course.tabs.form_student', $this->data)->render();
        return view(theme_admin.'.course.form', $this->data);
    }
  }

  public function remove_students_by_section(Request $request, $id, $sid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'course_student_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = CourseStudentModel::where('course_id', $id)->where('section_id', $sid)->where('client_id', Auth::User()->client_id)
                                    ->whereIn('course_student_id', $request->course_student_id);
          $data->delete();
          ActivityLog::create_activity_log('delete', 'Course Student', '-100');         
          DB::commit();
          $remaining_students = CourseStudentModel::where('course_id', $id)->where('section_id', $sid)->where('client_id', Auth::User()->client_id)->count();
          return \Response::json(['status' => 'true', 'success'=> count($request->course_student_id). ' students has been removed.','section_id'=> $sid, 'total_student' => $remaining_students]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
  }

  public function section_student(Request $request, $id, $sid, $up_id = null)
  {

    if ($request->ajax()) {
      if($request->assigned=='true')
      {

        //dd($sid);
        $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
        $students = CourseStudentModel::from('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', 'cs.user_id')
                       ->on('c.term_id', 'ps.term_id');
              })
              ->leftJoin('adm_mst_groups as g', 'g.group_id', 'cs.group_id')
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $id)
              ->where('cs.section_id',$sid);
              if($up_id){
                $students->where('cs.university_program_id',$up_id);
              }
              $students->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number','g.name as group_name','g.group_id'])
              ->selectRaw("u.full_name AS student_name");

              if(permissionCheck(['course_student_remove','All Permission'])) {
                $course_student_remove = true;
              } else{
                $course_student_remove = false;
              }
              if(permissionCheck(['course_student_change_group','All Permission'])) {
                $course_student_change_group = true;
              } else{
                $course_student_change_group = false;
              }
              if(permissionCheck(['course_student_assign_group','All Permission'])) {
                $course_student_assign_group = true;
              } else{
                $course_student_assign_group = false;
              }
        return DataTables::of($students)
        ->addIndexColumn()
        ->addColumn('action', function($row) use($course_student_remove, $course_student_change_group, $course_student_assign_group) {          

            $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="text-primary ti ti-dots-vertical"></i>
                        </a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($course_student_remove) {

                          $btn .= '<form class="form-delete delete-form" id="form_delete_' . $row->course_student_id . '" data-title="' . $row->student_name . '" action="' . route("course.delete_student", ['id' => $row->course_id, 'sid' => $row->section_id]) . '" method="post">
                              ' . csrf_field() . '
                              <input type="hidden" name="course_student_id[]" value="' . $row->course_student_id . '">
                              <button type="button" class="dropdown-item text-danger delete-btn">Delete</button>
                          </form>';
                        }

                        if($row->group_id){
                          if($course_student_change_group){
                            $btn .='<a href="javascript:void(0);" data-action="'.route("course.change_student_group",['id' => $row->course_id,$row->course_student_id, $row->group_id ]).'" class="dropdown-item text-primary form-open">
                              Change Group
                            </a> '; 
                          }
                        } else {
                          if($course_student_assign_group){
                            $btn .='<a href="javascript:void(0);" data-action="'.route("course.change_student_group",['id' => $row->course_id,$row->course_student_id, $row->group_id ]).'" class="dropdown-item text-primary form-open">
                              Assign Group
                            </a> '; 
                          }
                        }

                $btn .='</div>
                </div>';
          return $btn;
          
        })
        ->addColumn('group_name', function($row) { 
          return $group_name = $row->group_id != null ? $row->group_name : 'N/A';            
         })
        ->rawColumns(['action','group_name'])
        ->make(true); 
      } else {
   
          $students =  User::select('users.*')
          ->join('adm_student', 'adm_student.user_id', '=', 'users.id')
          ->join('adm_tran_program_student AS ps', function ($join) {
              $join->on('ps.user_id', '=', 'adm_student.user_id')
                  ->where('ps.is_active', '=', 'y');
          })
          ->join('adm_mst_university_program AS up', 'up.university_program_id', '=', 'ps.university_program_id')
          ->join('adm_mst_university_program_course AS upc', 'upc.university_program_id', '=', 'up.university_program_id')
          ->join('adm_mst_university_program_course_semester as upcs', function ($join) {
            $join->on('upcs.university_program_course_id', '=', 'upc.university_program_course_id')
                ->on('ps.program_id', '=', 'upcs.program_id');
          })
          ->join('courses AS c', function ($join) {
              $join->on('c.mst_courses_id', '=', 'upc.mst_courses_id')
                  ->on('ps.term_id', '=', 'c.term_id');
          })
          ->leftJoin('adm_trn_course_user AS cu', function ($join) use($sid) {
              $join->on('cu.course_id', '=', 'c.id')
                  ->where('cu.section_id', '=', $sid);
          })
          ->leftJoin('adm_trn_course_section_unprogram AS csu', function ($join) {
              $join->on('csu.course_id', '=', 'cu.course_id')
                  ->on('csu.section_id', '=', 'cu.section_id')
                  ->on('csu.term_id', '=', 'cu.term_id');
          })
          ->leftJoin('adm_tran_course_student AS cs', function ($join) use($id) {
              $join->on('adm_student.user_id', '=', 'cs.user_id')
                  ->where('cs.course_id', '=', $id);
          })
          ->leftJoin('adm_mst_section AS s', 's.section_id', '=', 'ps.section_id')
          ->leftJoin('adm_mst_program as p', 'p.program_id', '=', 'ps.program_id')
          

          ->whereNull('cs.user_id')
          ->where('c.id', '=', $id)
          ->where('users.client_id', '=', Auth::user()->client_id)
          ->where('users.status', '=', 1)
          ->where('users.is_deleted', '=', 'n')
          ->where(function ($query) {
            $query->where('csu.course_section_unprogram_id', null)
              ->orWhere('ps.university_program_id', '=', DB::raw('csu.university_program_id'));
          });

          if($request->input('section_id'))
          {
            $students = $students->where('ps.section_id',$request->input('section_id'));
          }


          $uni_var = $request->input('university_program_id') ? $request->input('university_program_id') : $up_id;   
          
          if($uni_var){
            $students = $students->where('ps.university_program_id',$uni_var);
          }
          
          if($request->input('program_id'))
          {
            $students = $students->where('p.program_id', $request->input('program_id'));
          }
        
          if($request->input('section_id2'))
          {
              $students =  $students->where('ps.section_id_2',$request->input('section_id2'));
          }
          if($request->input('section_id3'))
          {
              $students =  $students->where('ps.section_id_3',$request->input('section_id3'));
          }
          $students = $students->select(['users.id as student_id','email','adm_student.system_generte_id as roll_no','up.name as program_name','s.name as section'])
          ->selectRaw("CONCAT(users.fname, ' ', users.lname) AS student_name");
          $students = $students->groupBy('student_id');
          if($request->input('search.value'))
          {
            $students = $students->get();
          }
          return DataTables::of($students)
            ->addIndexColumn()
            ->make(true);
      }
    } else {
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
      $this->data['row'] = Course::find($id);
      $course_sections = CourseUser::from('adm_trn_course_user as cu')
        ->select([
            'up.university_program_id',
            'up.name',
            'cu.course_user_id',
            'cu.section_id',
            'sec.name as section_name',
            'users.role',
            DB::raw("GROUP_CONCAT(CONCAT(users.fname, ' ', users.lname) SEPARATOR ', ') AS teachers"),
            't1.total_student',
        ])
        ->join('adm_mst_section as sec', function($join) use($parentChildAccount) {
            $join->on('cu.section_id', '=', 'sec.section_id');

              if(!empty($parentChildAccount))
              {
                $join->where(function($con) use($parentChildAccount){
                  $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                      ->orWhereNull('sec.academic_struct_id');
                });
              } 
        })
        ->leftJoin('users', 'users.id', '=', 'cu.user_id')
        //->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'cu.university_program_id')
        ->leftjoin('adm_mst_university_program as up', function($join) use($parentChildAccount) {
            $join->on('up.university_program_id', '=', 'cu.university_program_id');
              if(!empty($parentChildAccount)){
                $join->whereIn('up.academic_struct_id',$parentChildAccount);
              } 
        })
        ->leftJoin(DB::raw("(
            SELECT
                cs.course_id,
                cs.section_id,
                cs.university_program_id,
                COUNT(cs.course_student_id) AS total_student
            FROM adm_tran_course_student AS cs
            JOIN users ON users.id = cs.user_id
            GROUP BY cs.section_id, cs.university_program_id, cs.course_id
        ) AS t1"), function($join) {
            $join->on('t1.section_id', '=', 'cu.section_id')
                ->on('t1.course_id', '=', 'cu.course_id')
                ->where(function($q) {
                    $q->on('t1.university_program_id', '=', 'cu.university_program_id')
                      ->orWhereNull('t1.university_program_id');
                });
        })
        ->where('cu.client_id', Auth::user()->client_id)
        ->where('cu.course_id', $id)
        ->where(function($con){
          $con->WhereNotNull('up.university_program_id');
          $con->orWhereNull('cu.university_program_id');
        })
        ->where(function($q) {
            $q->where('users.status', 1)
              ->orWhereNull('cu.user_id');
        })
        ->groupBy('cu.section_id', 'cu.university_program_id');
      
      
      
      
      $this->data['course_sections'] = $course_sections->get();

      //dd($this->data['course_sections']);
      
      if($up_id){ 
        $active_section = $course_sections->where(['cu.section_id' => $sid, 'cu.university_program_id' => $up_id]); 
      } else {
        $active_section = $course_sections->where(['cu.section_id' => $sid]); 
      }
      $active_section = $active_section->first();

     
      $this->data['active_section'] = $active_section;
      //dd($this->data['course_sections'], $this->data['active_section']);
      $this->data['sid'] = $sid;
      $this->data['up_id'] = $up_id;
      $this->data['title'] = __('adminstaticword.Students');
      $this->data['custom_js'] = 'course_students.js';

      
      $this->data['tab_content'] = view(theme_admin.'.course.tabs.students', $this->data)->render();
      return view(theme_admin.'.course.form', $this->data);
    }
  }


    public function upload_info(Request $request) 
    {

        $id = $request['catId'];
        $category = Categories::findOrFail($id);
        $upload = $category->subcategory->where('category_id',$id)->pluck('title','id')->all();

        return response()->json($upload);
    }


    public function gcato(Request $request) 
    {

      $id = $request['catId'];

      $subcategory = SubCategory::findOrFail($id);
      $upload = $subcategory->childcategory->where('subcategory_id',$id)->pluck('title','id')->all();

      return response()->json($upload);
    }

    public function showCourse($id)
    { 

  
        $course = Course::all();
        
        $cor = Course::findOrFail($id);
       
        $courseinclude = CourseInclude::where('course_id','=',$id)->get();
        $coursechapter = CourseChapter::where('course_id','=',$id)->orderBy('id','ASC')->get();
        $whatlearns = WhatLearn::where('course_id','=',$id)->get();
        $coursechapters = CourseChapter::where('course_id','=',$id)->orderBy('id','ASC')->get();
        $relatedcourse = RelatedCourse::where('main_course_id','=',$id)->get();
        $courseclass = CourseClass::where('course_id','=',$id)->orderBy('position','ASC')->get();
        $announsments = Announcement::where('course_id','=',$id)->get();
        $reports = ReportReview::where('course_id','=',$id)->get();
        $questions = Question::where('course_id','=',$id)->get();
        $answers = Answer::where('course_id','=',$id)->get();
        $quizes = Quiz::where('course_id','=',$id)->get();
        $topics = QuizTopic::where('course_id','=',$id)->get();
        $appointment = Appointment::where('course_id','=',$id)->get();
        return view('admin.course.show',compact('cor','course','courseinclude','whatlearns','coursechapters','coursechapter','relatedcourse','courseclass', 'announsments', 'answers', 'reports', 'questions', 'quizes', 'topics', 'appointment' ));
    }



    public function CourseDetailPage($id, $slug)
    {
        
      $course = Course::findOrFail($id);

      session()->push('courses.recently_viewed', $id);

       
      $courseinclude = CourseInclude::where('course_id','=',$id)->get();
      $whatlearns = WhatLearn::where('course_id','=',$id)->get();
      $coursechapters = CourseChapter::where('course_id','=',$id)->orderBy('position','ASC')->get();
      $relatedcourse = RelatedCourse::where('main_course_id','=',$id)->get();
      $coursereviews = ReviewRating::where('course_id','=',$id)->get();
      $courseclass = CourseClass::orderBy('position','ASC')->get();
      $reviews = ReviewRating::where('course_id','=',$id)->get();
      $bundle_check = BundleCourse::first();

      $currency = Currency::first();

      $bigblue = BBL::where('course_id','=',$id)->get();

      $meetings = Meeting::where('course_id','=',$id)->get();
      $googlemeetmeetings = Googlemeet::where('course_id','=',$id)->get();
      $jitsimeetings = JitsiMeeting::where('course_id','=',$id)->get();

      $ad = Adsense::first();


      
      

      if(Auth::check())
      {
        $order = Order::where('refunded', '0')->where('status', '1')->where('user_id', Auth::User()->id)->where('course_id', $id)->first();
        $wish = Wishlist::where('user_id', Auth::User()->id)->where('course_id', $id)->first();
        $cart = Cart::where('user_id', Auth::User()->id)->where('course_id', $id)->first();
        $instruct_course = Course::where('id','=',$id)->where('user_id','=',Auth::user()->id)->first();

        if(!empty($bundle_check))
        {

          if(Auth::user()->role == 'user')
          {
            $bundle = Order::where('user_id', Auth::User()->id)->where('bundle_id', '!=', NULL)->get();

            $course_id = array();
            

            foreach($bundle as $b)
            {
               $bundle = BundleCourse::where('id', $b->bundle_id)->first();
                array_push($course_id, $bundle->course_id);
            }

            $course_id = array_values(array_filter($course_id));

            $course_id = array_flatten($course_id);

            return view('front.course_detail',compact('course','courseinclude','whatlearns','coursechapters','courseclass', 'coursereviews', 'reviews', 'relatedcourse', 'course_id', 'ad', 'bigblue', 'meetings', 'googlemeetmeetings', 'jitsimeetings', 'order', 'wish', 'currency', 'cart', 'instruct_course'));
          }
          else
          {
            return view('front.course_detail',compact('course','courseinclude','whatlearns','coursechapters','courseclass', 'coursereviews', 'reviews', 'relatedcourse', 'ad', 'bigblue', 'meetings', 'googlemeetmeetings', 'jitsimeetings', 'order', 'wish', 'currency', 'cart', 'instruct_course'));
          }
        }
        else{

          return view('front.course_detail',compact('course','courseinclude','whatlearns','coursechapters','courseclass', 'coursereviews', 'reviews', 'relatedcourse', 'ad', 'bigblue', 'meetings', 'googlemeetmeetings', 'jitsimeetings', 'order', 'wish', 'currency', 'cart', 'instruct_course'));

        }
      }
      else
      {
        return view('front.course_detail',compact('course','courseinclude','whatlearns','coursechapters','courseclass', 'coursereviews', 'reviews', 'relatedcourse', 'ad', 'bigblue', 'meetings', 'googlemeetmeetings', 'jitsimeetings', 'currency'));
      }
      

    }

    public function CourseContentPage($id, $slug)
    { 
      $course = Course::where('id', $id)->first();
       
      $courseinclude = CourseInclude::where('course_id','=',$id)->get();
      $whatlearns = WhatLearn::where('course_id','=',$id)->get();
      $coursechapters = CourseChapter::where('course_id','=',$id)->orderBy('position','ASC')->get();
      $coursequestions = Question::where('course_id','=',$id)->get();
      $courseclass= CourseClass::get();
      $announsments = Announcement::where('course_id','=',$id)->get();

      $bigblue = BBL::where('course_id','=',$id)->get();

      $meetings = Meeting::where('course_id','=',$id)->get();
      $googlemeetmeetings = Googlemeet::where('course_id','=',$id)->get();
      $jitsimeetings = JitsiMeeting::where('course_id','=',$id)->get();


      if(Auth::check())
      {

        $progress = CourseProgress::where('course_id','=',$id)->where('user_id', Auth::User()->id)->first();

        $assignment = Assignment::where('course_id','=',$id)->where('user_id', Auth::User()->id)->get();

        $appointment = Appointment::where('course_id','=',$id)->where('user_id', Auth::User()->id)->get();
      
        return view('front.course_content',compact('course','courseinclude','whatlearns','coursechapters','courseclass', 'coursequestions', 'announsments', 'progress', 'assignment', 'appointment', 'bigblue', 'meetings', 'googlemeetmeetings', 'jitsimeetings'));
      }
     
      return Redirect::route('login')->withInput()->with('delete', trans('flash.PleaseLogin')); 
     

    }

    public function mycoursepage()
    {
      if(Auth::check())
      {
        $course = Course::all();
        $enroll = Order::where('refunded', '0')->where('status', '1')->where('user_id', Auth::user()->id)->get();
      
        return view('front.my_course',compact('course', 'enroll'));
      }
     
      return Redirect::route('login')->withInput()->with('delete', trans('flash.PleaseLogin'));
    }

    public function getcoursesbyterm(Request $request, $term_id)
    {
        $courses = Course::where('status', 1)->selectRaw('id, title as text')->get();
        return response()->json($courses);
    }


    public function getCoursesByAcademicStructure(Request $request)
    {
      $academic_struct_id = $request['structId'];
      $courses =  Course::where('courses.client_id', '=' , Auth::User()->client_id)
                        ->where('is_active', 'y')
                        ->where('academic_struct_id', $academic_struct_id)
                        ->pluck('title','id')->all();
      return response()->json($courses);
    }  

    public function getSectionsByCourse(Request $request)
    {
      $courseId = $request['courseId'];
      $course_sections = CourseUser::from('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$courseId)
                                    ->pluck('sec.name','cu.section_id')->all();
      return response()->json($course_sections);
    }



  public function assignStudentNewCourse(Request $request,$id)
  { 

    $this->data['university_programs'] = UniversityProgramModel::getClientProgram();
    $this->data['programs'] = ProgramModel::getClientProgram();

    $this->data['is_new'] =  'new';
    $this->data['dt_ajax_url'] = "";
    $this->data['dt_ajax_url_new'] = "";
   
    return view(theme_admin.'.course.assign_student.assign-student-list',$this->data);
  }

  public function assignStudentCourse(Request $request){
    if ($request->ajax()) {
      try
      {
        sleep(1);
        $students =  ProgramStudentModel::join('adm_mst_program','adm_mst_program.program_id','adm_tran_program_student.program_id')                          
                ->join('adm_mst_university_program as up','up.university_program_id','adm_tran_program_student.university_program_id')
                ->join('adm_trn_term as t','t.term_id','adm_tran_program_student.term_id')                          
                ->Join('users as u','adm_tran_program_student.user_id','u.id')
                ->where('adm_tran_program_student.client_id', '=' , Auth::User()->client_id)
                ->where('adm_tran_program_student.is_active','y');
        

        if($request->term_id)
        {
          $students =$students->where('adm_tran_program_student.term_id',$request->term_id);
        }

        if($request->university_program_id)
        {
          $students =$students->where('adm_tran_program_student.university_program_id',$request->university_program_id);
        }

        if($request->program_id)
        {
          $students =$students->where('adm_tran_program_student.program_id',$request->program_id);
        }
        
        $students = $students->select(['u.id as user_id','adm_tran_program_student.program_student_id', 'up.name as program_name','adm_mst_program.name as semester_name', 't.term_name', 'u.full_name','u.email']);

        //dd($students);

        if($request->input('search.value')){
          $students = $students->get();
        }
        if(permissionCheck(['student_registration','All Permission'])) {
          $student_registration = true;
        } else{
          $student_registration = false;
        }

        return DataTables::of($students)
            ->addIndexColumn()
            
            ->addColumn('action', function($row) use($student_registration){
              $btn = '';
                
                if($student_registration) {
                  $btn.= '<button data-id="'.$row->user_id.'" class="btn btn-primary waves-effect waves-light st_register">Register</button>';
                }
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
      if(!permissionCheck(['student_registration','All Permission']))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      $this->data['university_programs'] = UniversityProgramModel::getClientProgram();
      $this->data['programs'] = ProgramModel::getClientProgram();
      $this->data['terms'] = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->get(['term_id','term_name','is_admission']);  
      return view(theme_admin.'.course.assign_student.assign_student',$this->data);
    }
  }

  public function bulk_upload_by_section(Request $request, $c_id =null, $s_id =null) 
  {
    $this->data['c_id'] = $c_id;
    $this->data['s_id'] = $s_id;
    $formHtml = view(view_admin.'.bulk_import.bulk-assign-student-new-course-form', $this->data)->render();
		return \Response::json(['html'=>$formHtml,'action' => route('bulkimport.blukImporStaff','course_student')]);
  }

  public function settings_course_import_export(Request $request, $id)
  {
    $this->data['id'] = $id;
    $cor = Course::find($id);     
    $this->data['row'] = $cor;

    $this->data['sections_list'] = SectionModel::courseSection($id);


    $this->data['program_id'] = isset($request->program_id) ? $request->program_id : NULL;
    //$this->data['programs'] = ProgramModel::getClientProgram();

    $this->data['university_programs'] = UniversityProgramModel::getClientProgram();
    

    if($request->isMethod('post')) 
    {
      if($request->input('import_type')=='Import a course')
      { 
          $rule  =  array(
            'import_type' => 'required',
            'university_program_id' => 'required',
            'course_id' => 'required',
          );           
      }
      else
      {
         $rule  =  array(
            'import_type' => 'required',
           // 'university_program_id' => 'required',
            'course_id' => 'required',
          );
      }

      //dd($request->input());
     

      $is_copy_quize_assessment = $request->input('formValidationCheckbox')=='no' ? 'y':'n';
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        if($request->ajax()) {
          return \Response::json(['errors'=>$validator->errors()]);
        } else {
          return back()->withErrors($validator)->withInput();
        }
      } 
      else {
        DB::beginTransaction();
        try {

          $copy_from=$request->course_section_id ? $request->course_section_id : '0';
          $copy_to=$request->section_id ? $request->section_id : '0';


          if($request->input('import_type')=='Import a course')
          {



            $result = DB::select('call course_contain_import_export('.$request->input('course_id').', '.$this->data['id'].', "'.$is_copy_quize_assessment.'", '.$copy_to.', '.$copy_from.')');
          }
          else
          {

          

            $result = DB::select('call course_contain_import_export('.$request->input('course_id').', '.$this->data['id'].', "'.$is_copy_quize_assessment.'", '.$copy_from.', '.$copy_to.')');
          }
        
         

          DB::commit();
          
          Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Import & Export')]));
          Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>'Import & Export']));
          return back();
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }


    $this->data['title'] = __('adminstaticword.Settings');
    $this->data['custom_js'] = 'settings_course_import_export.js';
    $this->data['tab_content'] = view(theme_admin.'.course.tabs.course_import_export', $this->data)->render();
    return view(theme_admin.'.course.course_import_export', $this->data);
  }


  public function settings_get_term_by_program(Request $request)
  {
      $result = '';
      $result = Terms::getUniversityProgramTerms($request['university_program_id']);
      return $result;
  }

  public function settings_get_course_by_terms_id(Request $request)
  {

    // echo $request['university_program_id'].'---';
    // echo $request['terms_id'].'---';
    // echo $request['cur_course_id'];

      $result = '';

      $lest_term_id = Terms::where('client_id',Auth::user()->client_id)->where('is_active','y')->orderBy('ordering_key','DESC')->first()->term_id;

      $terms_id = $request->terms_id ? $request->terms_id : $lest_term_id;

      if(Auth::user()->user_type == 't')
      {
        $select_teacher_id = Auth::user()->id; 
      }
      else
      {
        $select_teacher_id = null;
      }


      $result = UniversityProgramCourseModel::getCourseWithSameTemplateUnvProgramTerm($request['university_program_id'],$terms_id,$request['cur_course_id'],$select_teacher_id);


     // dd($result);

   /*   $sql = DB::table('adm_mst_university_program_course1 as upc');
      $sql = $sql->Join('adm_mst_courses as mc', 'mc.mst_courses_id', 'upc.mst_courses_id');
      $sql = $sql->Join('courses as c', 'c.mst_courses_id', 'upc.mst_courses_id');

      $sql = $sql->Join('adm_tran_course_template_header as atcth', 'atcth.course_template_header_id', 'c.course_template_header_id');


      $sql = $sql->where('upc.university_program_id', $request['university_program_id']);
      $sql = $sql->select('mc.mst_courses_id', 'mc.course_name','c.id as course_id');
      $result = $sql->get(); */

     // $request['terms_id']

      return $result;
  }

  public function get_section_course_id_with_separation(Request $request)
  {
    $result = '';
    $row=Course::find($request->course_id);


    if(Auth::user()->user_type == 't')
    {
      $select_teacher_id = Auth::user()->id; 
    }
    else
    {
      $select_teacher_id = null;
    }

    
    $result = SectionModel::courseSection($request['course_id'],$select_teacher_id);
   

    if(!empty($result))
    {
      if($row->contain_seperation == 'n')
      {
        return \Response::json(
          [
            'status' => 'true',
            'result'=>$result,
            'contain_seperation'=> 'n'
          ]
        );
      }
      else
      {
        return \Response::json(
          [
            'status' => 'true',
            'result'=>$result,
            'contain_seperation'=> 'y'
          ]
        );
      }
    }
    else
    {
        return \Response::json(
          [
            'status' => 'error',
            'result'=>$result,
            'contain_seperation'=> 'y'
          ]
        );
    }
  }

  public function get_all_course(Request $request)
  {
    $result = '';
    return $row=Course::getClientCourse();
  }

  public function export_criteria(Request $request)
  {
    $this->data['columns_1'] = [
      'course_code'                         => 'Course Code',
      'course_title'                        => 'Course Title',
      'course_credits'                      => 'Course Credits',
      'account'                             => 'Account',
      'level_of_study'                      => 'Level of Study',
      'course_type'                         => 'Course Type',
      'template_type'                       => 'Template Type',
      'content_seperation_type'             => 'Content Seperation Type',
      'elective_status'                     => 'Elective(Status)',
      'term'                                => 'Term',
    ];
    $this->data['columns_2'] = [
      'program'                             => 'Program',
      'semester'                            => 'Semester',
      'l'                                   => 'L',
      't'                                   => 'T',
      'p'                                   => 'P',
      'content_present'                     => 'Content Present',
      'number_of_section'                   => 'Number of Section',
      'number_of_teacher'                   => 'Number of Teacher',
      'number_of_student'                   => 'Number of Student',
      'number_of_section_without_teachers'  => 'Number of Section without Teachers',
      'number_of_section_without_students'  => 'Number of Section without Students'
    ];
    $formHtml = view(theme_admin.'.course.export_criteria', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('course.export')]);
  }

  public function export(Request $request)
  {
    $file_name="active_course_report_".time().".xls";
    ob_end_clean();
    ob_start();
    return Excel::download(new CourseReportExport($request), $file_name, \Maatwebsite\Excel\Excel::XLS);
  }

  public function group_assign_student(Request $request, $id, $sid, $up_id = null){
    try {
      if ($request->ajax()) { 
        if($request->isMethod('post')) {
          // Submit 
          $course_student_id = $request->course_student_id;
          $section_id = $request->section_id;
          $course_id = $request->course_id;
          $up_id = $request->up_id;
          $group_id = $request->group_id;


          if(!empty($course_student_id)){
            // Get group name
            $group = GroupModel::where('group_id', $group_id)
                               ->where('client_id', Auth::user()->client_id)
                               ->first();
            
            $group_name = $group ? $group->name : 'the selected group';

            foreach($course_student_id as $val){
              $update = CourseStudentModel::where(['course_id' => $course_id, 'section_id' => $section_id, 'course_student_id' => $val, 'university_program_id' =>  $up_id, 'client_id' => Auth::user()->client_id])->update(['group_id' => $group_id]);
            }

            return response()->json(['status' => 'true', 'success' => 'Learners have been added to ' . $group_name . ' .','redirect' => null]);
          } else {
            return response()->json(['status' => 'false', 'error' => 'There is no new learner to assign into the group']);
          }
          
        } 
        else 
        {
          $this->data['section_id'] = $sid;
          $this->data['course_id'] = $id;
          $this->data['up_id'] = $up_id;
          $this->data['groups'] = GroupModel::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->get();
          $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);
          $students = CourseStudentModel::from('adm_tran_course_student as cs')
              ->join('courses as c', 'c.id', 'cs.course_id')
              ->join('users as u', 'u.id', 'cs.user_id')
              ->join('adm_mst_section as sec',function($join) use($parentChildAccount){
                $join->on('cs.section_id','sec.section_id');
                if(!empty($parentChildAccount))
                {
                  $join->where(function($con) use($parentChildAccount){
                    $con->whereIn('sec.academic_struct_id',$parentChildAccount)
                        ->orWhereNull('sec.academic_struct_id');
                  });
                }  
              })
              ->leftJoin('adm_tran_program_student as ps', function($join) {
                  $join->on('ps.user_id', 'cs.user_id')
                        ->on('c.term_id', 'ps.term_id');
              })
              ->leftJoin('adm_mst_groups as g', 'g.group_id', 'cs.group_id')
              ->whereNull('cs.group_id')
              ->where('cs.client_id', Auth::User()->client_id)
              ->where('cs.course_id', $id)
              ->where('cs.section_id',$sid);
              if($up_id){
                $students->where('cs.university_program_id',$up_id);
              }
              $this->data['students'] = $students->groupBy('cs.user_id')
              ->select(['cs.course_student_id', 'cs.course_id', 'cs.section_id', 'u.email', 'u.identification_number'])
              ->selectRaw("u.full_name AS student_name")->get();

              
              $formHtml = view(theme_admin.'.course.assign_student.student_group_assign', $this->data)->render();
              return \Response::json(['html'=>$formHtml,'action' => route('course.group_assign_student',[$id, $sid, $up_id ]) ]);

        
        }
      }
    }   
      catch(Exception $e) {
      return response()->json(['status' => 'false', 'error' => 'Some error occurred!']);
    }
  }



  public function remove_group_assign_student(Request $request, $id, $sid, $up_id = null){
    try {
      if ($request->ajax()) { 
      
      $this->data['section_id'] = $sid;
      $this->data['course_id'] = $id;
      $this->data['up_id'] = $up_id;
      $this->data['groups'] = GroupModel::join('adm_tran_course_student as cs', 'cs.group_id', 'adm_mst_groups.group_id')
      ->where(
        [
          'adm_mst_groups.client_id' => Auth::User()->client_id, 
          'adm_mst_groups.is_active' => 'y',
          'cs.section_id' => $sid,
          'cs.course_id' => $id,
          'cs.university_program_id' => $up_id
        ])
      ->select('adm_mst_groups.name as group_name','adm_mst_groups.group_id')
      ->groupBy('adm_mst_groups.group_id')
      ->get();

      //dd($this->data['groups']);
        
        $formHtml = view(theme_admin.'.course.assign_student.student_group_remove', $this->data)->render();
        return \Response::json(['html'=>$formHtml ]);    
        
      }
    }   
      catch(Exception $e) {
      return response()->json(['status' => 'false', 'error' => 'Some error occurred!']);
    }
  }


  public function remove_group_from_student(Request $request, $id, $sid, $group_id, $up_id = null){
    try {
      if ($request->ajax()) { 

        // Get group name before removing
        $group = GroupModel::where('group_id', $group_id)
                           ->where('client_id', Auth::user()->client_id)
                           ->first();
        
        $group_name = $group ? $group->name : 'the selected group';

        $removeGroup = CourseStudentModel::where(['course_id' => $id, 'section_id' => $sid, 'group_id' => $group_id, 'university_program_id' =>  $up_id, 'client_id' => Auth::user()->client_id])->update(['group_id' => null]);

        return response()->json(['status' => 'true', 'success' => 'Students has been removed from '.$group_name ]);
                
      }
    }   
      catch(Exception $e) {
      return response()->json(['status' => 'false', 'error' => 'Some error occurred!']);
    }
  }



  public function change_student_group(Request $request, $id, $csid, $group_id = null)
  {
    try {
      if ($request->ajax()) { 
        if($request->isMethod('post')) {
          // Submit 
          $course_student_id = $request->course_student_id;          
          $group_id = $request->group_id;
          
          // Get the new group name
          $group = GroupModel::where('group_id', $group_id)
                             ->where('client_id', Auth::user()->client_id)
                             ->first();
          
          $group_name = $group ? $group->name : 'the selected group';
            
          $update = CourseStudentModel::where(['course_student_id' => $course_student_id, 'client_id' => Auth::user()->client_id])->update(['group_id' => $group_id]);

          return response()->json(['status' => 'true', 'success' => 'Learner group has been changed to ' . $group_name . '.','redirect' => null]);
          
        } 
        else 
        {
          $this->data['course_student_id'] = $csid;
          $this->data['groups'] = GroupModel::where(['client_id' => Auth::User()->client_id, 'is_active' => 'y'])->where('group_id', '!=', $group_id)->get();
              
          $formHtml = view(theme_admin.'.course.assign_student.change_student_group', $this->data)->render();
          return \Response::json(['html'=>$formHtml,'action' => route('course.change_student_group',[$id, $csid, $group_id ]) ]);

        
        }
      }
    }   
      catch(Exception $e) {
      return response()->json(['status' => 'false', 'error' => 'Some error occurred!']);
    }
  }
  



}
