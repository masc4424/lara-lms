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
use App\ProgramModel;
use App\Terms;


class CourseController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


 

    public function index(Request $request)
    { 



      if ($request->ajax()) {

        try
        {
          sleep(1);

       

        $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->leftJoin('adm_trn_course_user as cu','cu.course_id','courses.id')
                    ->leftJoin('adm_mst_program as p','p.program_id','courses.program_id')
                    ->leftJoin('users as u','cu.user_id','u.id');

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

          if($request->program_id)
          {
            $courses =$courses->where('courses.program_id',$request->program_id);
          }
          if($request->course_type)
          {
            if($request->course_type != 'A')
            {
              $courses =$courses->where('courses.is_elective_course',$request->course_type);
            }
            
          }




                    $courses = $courses->select(['courses.id', 'p.name as p_name','course_code', 'title', 'courses.is_active', DB::raw('group_concat(DISTINCT u.user_img) as instructor_images')])
                    ->groupBy('courses.id')
                    ->get();
        return DataTables::of($courses)
              ->addIndexColumn()
              ->addColumn('instructors', function($row){
                if($row->instructor_images) {
                  $instructor_images = explode(',',$row->instructor_images);
                  $btn = '<div class="d-flex align-items-center avatar-group gap-1">';
                  foreach($instructor_images as $instructor_image)
                  {
                    $btn .= '<div class="avatar avatar-sm"><img src="'.AWS_PATH_SHOW.'/profile_img/'.$instructor_image.'" alt="Avatar" class="rounded-circle pull-up"></div>';
                  }
                  $btn .= '</div>';
                } else {
                  $btn = '<a href="'.route('course.section',$row->id).'" class="btn btn-primary btn-sm waves-effect waves-light">Assign</a>';
                }
                return $btn;
              })
              ->addColumn('action', function($row){
                  $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">
                              <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Published" : "Unpublished").'</a>';
                              
                              $btn.= '<div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->title.'" action="'.route("course.destroy",$row->id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';

                          $btn.= '</div>
                          </div>';
                  $btn.= '<a href="'.route("course.edit",$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
                  return $btn;
              })
              ->rawColumns(['instructors','action','programs'])
              ->make(true);


       }
      catch(Exception $e)
      {
        return null;
      }        
      } else {
          if(!(Gate::check('All Permission') || Gate::check('course.index')))
          {
              return redirect()->back()->withErrors(trans('flash.NoPermission'));
          }
       
          $this->data['programs'] = ProgramModel::getClientProgram();
          $this->data['terms'] = Terms::getUserTerms(Auth::User()->user_type);  
      
          return view(view_admin.'.course.index',$this->data);
      }
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */

    public function create(Request $request)
    {
      // if(!(Gate::check('All Permission') || Gate::check('course.create')))
      // {
      //   return response()->json(['error' => trans('flash.NoPermission')]);
      // }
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
        $formHtml = view(view_admin.'.course.form_popup', $this->data)->render();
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
        
        $this->data['term_list'] = Terms::where('client_id',Auth::User()->client_id)->get();
        $formHtml = view(view_admin.'.course.choose_term', $this->data)->render();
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
        //dd($this->data['term_info']);
        return view(view_admin.'.course.create_active_course',$this->data);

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




              );
            }


            if(!empty($saveData))
            {

              $is_save_data = Course::insert($saveData);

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

       
        $formHtml = view(view_admin.'.course.assign_active_course', $this->data)->render();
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

                );
              }


            }


            if(!empty($saveData))
            {

              $is_save_data = Course::insert($saveData);

              
              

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
       
        $formHtml = view(view_admin.'.course.assign_active_course', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.edit_assign_active_course',[$term_id,$program_id])]);
      }


    }

    public function discurdActiveCourse(Request $request,$term_id,$program_id)
    {

      $course = Course::where('term_id',$term_id)->where('program_id',$program_id)->get();

      foreach($course as $key=>$value)
      {

        $is_delete = Course::where('id',$value->id)->delete();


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

      if($request->isMethod('post')) {
        $rule  =  array(
          'title' => 'required',
          //'slug' => 'required|unique:courses,slug',
          'academic_group_id' => 'required',
          'academic_struct_id' => 'required',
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
            
            $data = Course::findOrFail($id);
            // Start Preview limages//
            if($request->file('preview_image')) {
            $file = $request->file('preview_image');
            // File extension
            $extension = $file->getClientOriginalExtension();
            // File Name
            $filename = time().'.'.$extension;
            // File upload location
            $location = AWS_PATH.'/course/';
            // Upload file
            $file->move($location,$filename);
            // Remove if file exist
            if(!empty($data->preview_image)){
              if(file_exists(AWS_PATH.'/course/'.$data->preview_image)){
                  unlink(AWS_PATH.'/course/'.$data->preview_image);
              }
            }
            $input['preview_image'] = $filename;
          }
          // End Preview images //


            //dd($input);
            //$data = Course::findOrFail($id);
            $data->update($input);
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Settings')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->title]));
            return redirect()->route('course.edit', $id);
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
        }
      } else {
        $cor = Course::find($id);

     
        $this->data['row'] = $cor;

        //dd($this->data['row']);

        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$cor->academic_group_id);
        $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
        $this->data['title'] = __('adminstaticword.Settings');
        $this->data['custom_js'] = 'course_settings.js';
        $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_admin.'.course.form', $this->data);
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
		// if(!(Gate::check('All Permission') || Gate::check('course.edit')))
		// {
		// 	return response()->json(['error' => trans('flash.NoPermission')]);
		// }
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
  public function destroy($id)
  {



    $order = Order::where('course_id', $id)->get();

    

    if(!$order->isEmpty())
    {
      return back()->with('delete',trans('flash.CannotDelete') );
    }
    else{


      
      $course = Course::find($id);

      
      $value = Course::where('id',$id)->delete();


      //Wishlist::where('course_id', $id)->delete();
      //Cart::where('course_id', $id)->delete();
     // ReviewRating::where('course_id', $id)->delete();
      
    //dd("123");
      
      return back()->with('delete',trans('flash.DeletedSuccessfully'));
    }

    
    

    return back()->with('delete','You cannot delete course');

  }

/**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function content(Request $request, $id)
  {
    if ($request->ajax()) {
      $course = Course::find($id);
      $course_template_id = $request->input('template_id');
      $course_structure_id = $request->input('struct_id');

      $template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                     ->where('course_template_id', '=' ,$course_template_id)->first();

      $parent_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                            ->where('parent_course_template_id', '=' ,$course_template_id)->first();

      if($template && $template->is_leaf_node == 'y')
      {
        $contents = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                      ->where('course_structure_id', '=' ,$course_structure_id)
                                                      ->where('term_id', '=', 1)->get(
                                                        [
                                                          'adm_tran_course_structure_content_session.*',
                                                          'adm_tran_course_content.media_type_id',
                                                          'adm_tran_course_content.media_title',
                                                          'adm_tran_course_content.media_content',
                                                          'adm_tran_course_content.media_path',
                                                          'adm_mst_media_type.code'
                                                        ]);
        $html  = '';
        foreach ($contents as $key => $content) 
        {
          $media_type = MediaTypeModel::where('media_type_id', '=', $content->media_type_id)->first();
          $content_route = (in_array($content->code,['link'])) ? $content->media_content : route('course.view_content',[$id,$content->course_structure_content_session_id]);
          $html .= '<div class="card accordion-item border">
                        <h2 class="accordion-header d-flex align-items-center">
                          <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                          <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'" target="_blank">
                          <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                          '.$content->media_title.'
                          </a>';
            if($content->is_active=='y')
            {
              $html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$content->course_structure_content_session_id.'" data-action="'.route('course.content_change_status').'" data-inverse-status="n" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'"><i class="ti ti-check"></i></button>';
            }
            else
            {
              $html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$content->course_structure_content_session_id.'" data-action="'.route('course.content_change_status').'" data-inverse-status="y" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'"><i class="ti ti-ban"></i></button>';
            }
            $html .= '<div class="d-inline-block me-3">
                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                          <a href="javascript:void(0);" 
                            class="form-open dropdown-item" 
                            data-action="'.route('course.content_data',[$id,$course_structure_id,$content->course_structure_content_session_id]).'"
                            data-template-id="'.$template->course_template_id.'" 
                            data-parent-structure="'.$course_structure_id.'" 
                            data-parent-template-id="'.$template->course_template_id.'"
                            data-course-structure="'.$course_structure_id.'"
                            data-type="'.$content->code.'"
                            data-title="'.__('adminstaticword.Edit').' '.$media_type->name.'">
                            Edit
                          </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>
                        </div>
                      </div>';
            $html .= '</h2>
            </div>';
          }
      }
      else
      {
        $child_template = CourseTemplateModel::where('course_template_header_id', '=' ,$course->course_template_header_id)
                                             ->where('parent_course_template_id', '=' ,$parent_template->course_template_id)->first();
        $html = '';
        $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')->where('course_id', '=' ,$course->id)->where('parent_course_structure_id', '=' , $course_structure_id)->get('adm_tran_course_structure.*');
        foreach ($structures as $key => $structure) {
          $html .= '<div class="card accordion-item border">
                      <h2 class="accordion-header d-flex align-items-center">
                        <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                        <button
                          type="button"
                          class="accordion-button px-2 radio-course-structure collapsed"
                          data-bs-toggle="collapse"
                          data-bs-target="#collapse'.$structure->course_structure_id.'"
                          aria-expanded="true" 
                          data-id="courseStructure'.$structure->course_structure_id.'"
                          data-course-id="'.$id.'"
                          data-template-id="'.$structure->course_template_id.'" 
                          data-struct-id="'.$structure->course_structure_id.'" 
                          data-structure-name="'.$structure->title.'">
                          '.$structure->title.'
                        </button>';
          if(!empty($child_template->course_template_id))
          {
            $html .= '<button
                            type="button"
                            class="btn btn-label-primary btn-sm me-1 form-open w-20"
                            data-action="'.route('course.content_structure',$id).'"
                            data-template-id="'.$child_template->course_template_id.'" 
                            data-parent-structure="'.$structure->course_structure_id.'" 
                            data-parent-template-id="'.$parent_template->course_template_id.'"
                            data-course-structure=""
                            data-type=""
                            data-title="'.__('adminstaticword.New').' '.$child_template->name.'">
                            <i class="ti ti-plus me-1"></i>
                            '.$child_template->name.'
                          </button>';
          }
          else
          {
            $html .= '<button type="button"
                        class="btn btn-label-primary btn-sm me-1 form-open"
                        data-action="'.route('course.content_data',[$id,$structure->course_structure_id]).'"
                        data-template-id="'.$parent_template->course_template_id.'" 
                        data-parent-structure="'.$structure->course_structure_id.'" 
                        data-parent-template-id="'.$parent_template->course_template_id.'"
                        data-course-structure="'.$structure->course_structure_id.'"
                        data-type="all"
                        data-title="'.__('adminstaticword.New').' '.__('adminstaticword.Content').'">
                        <i class="ti ti-plus me-1"></i>
                        '.__('adminstaticword.Content').'
                      </button>';
          }

          if($structure->is_active=='y')
          {
            $html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$structure->course_structure_id.'" data-action="'.route('course.structure_change_status').'" data-inverse-status="n" data-parent-structure="'.$structure->course_structure_id.'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-check"></i></button>';
          }
          else
          {
            $html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$structure->course_structure_id.'" data-action="'.route('course.structure_change_status').'" data-inverse-status="y" data-parent-structure="'.$structure->course_structure_id.'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-ban"></i></button>';
          }
          $html .= '<div class="d-inline-block me-3">
                      <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:void(0);" 
                          class="form-open dropdown-item" 
                          data-action="'.route('course.content_structure',[$id,$structure->course_structure_id]).'"
                          data-template-id="'.$parent_template->course_template_id.'" 
                          data-parent-structure="'.$course_structure_id.'" 
                          data-parent-template-id="'.$course_template_id.'"
                          data-course-structure="'.$structure->course_structure_id.'"
                          data-type=""
                          data-title="'.__('adminstaticword.Edit').' '.$parent_template->name.'">
                          Edit
                        </a>
                        <div class="dropdown-divider"></div>
                        <form class="form-delete" id="form_delete_'.$structure->course_structure_id.'" data-title="'.$structure->title.'" data-template-id="'.$parent_template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$course_template_id.'" data-course-structure="'.$structure->course_structure_id.'" action="'.route("course.delete_structure",[$id,$structure->course_structure_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>
                      </div>
                    </div>';
          
          $html .= '</h2>
            <div id="collapse'.$structure->course_structure_id.'" class="accordion-collapse collapse">
              <div class="accordion-body">
                <div class="accordion mt-3 '.(empty($child_template->course_template_id) ? 'accordion-without-arrow' : '') .'" id="courseStructure'.$structure->course_structure_id.'"></div>
              </div>
            </div>
          </div>';
        }
      }
      return \Response::json(['html'=>$html]);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Contents');
      $templates = CourseTemplateModel::where('course_template_header_id',$this->data['row']->course_template_header_id)->orderBy("parent_course_template_id");
      $this->data['template_names'] = '';
      if($templates->count()>0)
      {
        $template_names = $templates->pluck('name')->toArray();
        $this->data['template_names'] = implode(', ',$template_names);
      }
      $this->data['templates'] = $templates->get();
      $this->data['custom_js'] = 'course_contents.js';
      $this->data['tab_content'] = view(view_admin.'.course.tabs.contents', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
    }
  }

  public function content_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
    }
    $formHtml = view(view_admin.'.course.tabs.form_structure', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store')]);
  }

  public function content_data(Request $request, $id, $sid, $cid=NULL)
  {

    $this->data['id'] = $id;
    $this->data['type'] = $request->type;
    if($cid){
      $this->data['row'] = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                            ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                            ->where('course_structure_content_session_id', '=' ,$cid)
                                                            ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);
      $this->data['type'] = $this->data['row']->code;
    }
    $structure = CourseStructureModel::find($sid);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }
    $structure_hierarchy = array_reverse($structure_hierarchy);
    $this->data['breadcrumb'] = implode(' > ',$structure_hierarchy);
    $this->data['course'] = Course::find($id);
    $this->data['structure'] = $structure;
    //dd($structure->toArray());
    if($request->type=='all') {
      $this->data['media_types'] = MediaTypeModel::where('is_active', '=', 'y')->get();
    } else {


      $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();

      
    }
    $formHtml = view(view_admin.'.course.tabs.form_content', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store_content',$id)]);
  }

  public function view_content(Request $request, $id, $cid)
  {
    if(!(Gate::check('All Permission') || Gate::check('course.structure')))
    {
      return redirect()->back()->withErrors(trans('flash.NoPermission'));
    }

    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->where('course_structure_content_session_id', '=' ,$cid)
                          ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->title;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->title;
    }    
    $this->data['row'] = Course::find($id);
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = Course::find($structure->course_id);
    $this->data['breadcrumbs'] = array_reverse($structure_hierarchy);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['custom_js'] = 'course_contents1.js';
    $this->data['tab_content'] = view(view_admin.'.course.tabs.view_content', $this->data)->render();
    return view(view_admin.'.course.form', $this->data);
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_structure_status(Request $request)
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
              $data = CourseStructureModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              $template = CourseTemplateModel::where('course_template_id', '=' ,$data->course_template_id)->first();
              DB::commit();
              $status_change = ['module'=> $template->name,'title'=>$data->title];
              return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function change_content_status(Request $request)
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
              $data = CourseStructureContentSessionModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              $content = CourseContentModel::where('course_content_id', '=' ,$data->course_content_id)->first();
              DB::commit();
              $status_change = ['module'=> 'Content','title'=> $content->media_title];
              return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
          }   
          catch(Exception $e) {   
              DB::rollback(); 
              return back();
          }
      }
    }
  }

  public function delete_structure(Request $request, $id, $sid)
  {
    $structure = CourseStructureModel::find($sid);
    $template = CourseTemplateModel::where('course_template_id', '=' ,$structure->course_template_id)->first();
    if($template->is_leaf_node=='y')
    {
      $countContent = CourseStructureContentSessionModel::where('course_structure_id', '=' ,$sid)->count();
      if($countContent>0) {
        return \Response::json(['error'=> 'Remove all content first']);
      } else {
        $old_data = $structure;
        $structure->delete();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> $template->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->title])]);
      }
    }
    else
    {
      $old_data = $structure;
      $countChildStructure = CourseStructureModel::where('parent_course_structure_id', '=' ,$sid)->count();
      if($countChildStructure>0) {
        return \Response::json(['error'=> 'Remove all items from '.$old_data->title.' first']);
      } else {
        $structure->delete();
        return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> $template->name]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->title])]);
      }
    }


    return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> 'Chapter'])]);
  }

  public function delete_content(Request $request, $id, $cid)
  {
    if($request->ajax()) 
    {
      DB::beginTransaction();
			try {
					$data = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                                                    ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                                                    ->where('course_structure_content_session_id', '=' ,$cid)
                                                    ->first(['course_structure_content_session_id','adm_tran_course_content.course_content_id','media_title','media_path']);
          $content_data = DB::table('adm_tran_course_content')->where('course_content_id', $data->course_content_id);
          // Remove if file exist
          $media_path = $data->media_path;
          if(!empty($media_path)){
            if(file_exists(AWS_PATH.'/'.$media_path)){
                unlink(AWS_PATH.'/'.$media_path);
            }
          }
					$old_data = $data;
					$data->delete();
          $content_data->delete();
					DB::commit();
					return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=> 'Content']), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=> $old_data->media_title])]);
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
    $this->data['row'] = Course::find($id);
    $course_sections = DB::table('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->join('users','users.id','cu.user_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$id)
                                    ->groupBy('cu.section_id')
                                    ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                    ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");
    $section_count = $course_sections->count();
    $this->data['course_sections'] = $course_sections->get();
    $this->data['active_section'] = [];
    if($section_count) {
      $this->data['active_section'] = $course_sections->first();
    }
    $this->data['title'] = __('adminstaticword.Students');
    $this->data['custom_js'] = 'course_students.js';
    $this->data['tab_content'] = view(view_admin.'.course.tabs.students', $this->data)->render();
    return view(view_admin.'.course.form', $this->data);
  }

  public function assign_students_by_section(Request $request, $id, $sid)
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
          $term_id = 1;
          foreach($request->course_student_id as $user_id)
          {
            $input = array(
              'course_id' => $id,
              'section_id' => $sid,
              'user_id' => $user_id,
              'term_id' => $term_id,
              'client_id' => Auth::User()->client_id,
              'created_by' => Auth::User()->id
            );
            $data = CourseStudentModel::create($input);
            $data->save();
          }
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Assigned',['module'=>__('adminstaticword.Student')]), 'success_details'=> trans('flash.AssignedSuccessfully',['nos'=>count($request->course_student_id)])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['row'] = Course::find($id);
        $course_sections = DB::table('adm_trn_course_user as cu')
                                      ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                      ->join('users','users.id','cu.user_id')
                                      ->where('cu.client_id',Auth::user()->client_id)
                                      ->where('cu.course_id',$id)
                                      ->groupBy('cu.section_id')
                                      ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                      ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");
        $this->data['course_sections'] = $course_sections->get();
        $this->data['active_section'] = $course_sections->where('cu.section_id',$sid)->first();
        $this->data['sid'] = $sid;
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        $this->data['custom_js'] = 'course_assign_students.js';
        $this->data['tab_content'] = view(view_admin.'.course.tabs.form_student', $this->data)->render();
        return view(view_admin.'.course.form', $this->data);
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
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> count($request->course_student_id). ' students has been removed.']);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    }
  }

  public function section_student(Request $request, $id, $sid)
  {


    if ($request->ajax()) {
      if($request->assigned=='true')
      {
        $students = DB::table('adm_tran_course_student as cs')
                      ->join('users as u','u.id','cs.user_id')
                      ->Join('adm_mst_section as s','s.section_id','cs.section_id')
                      ->Join('adm_tran_program_student as ps','ps.user_id','cs.user_id')
                      ->where('cs.client_id', Auth::User()->client_id)
                      ->where('cs.course_id', $id)
                      ->where('cs.section_id', $sid)
                      ->select(['course_student_id','email','roll_no'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS student_name")->get();
          return DataTables::of($students)
          ->addIndexColumn()
          ->addColumn('action', function($row){
            $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                        <form class="form-delete" id="form_delete_'.$row->course_student_id.'" data-title="'.$row->student_name.'" action="'.route("course.destroy",$row->course_student_id).'" method="post">
                        '.csrf_field().'
                        <button type="submit" class="dropdown-item text-danger">Delete</button>
                        </form>
                    </div>
                    </div>';
            return $btn;
          })
          ->rawColumns(['action'])
          ->make(true);
      } else {
        $students = User::Join('adm_tran_program_student as ps','ps.user_id','users.id')
                      ->where('users.client_id', Auth::User()->client_id)
                      ->whereNotIn('users.id',function($query) use($id, $sid) {
                        $query->select('cs.user_id')
                              ->from('adm_tran_course_student as cs')
                              ->where('cs.course_id',$id);
                      })
                      ->select(['users.id as student_id','email','roll_no'])
                      ->selectRaw("CONCAT(users.fname, ' ', users.lname) AS student_name")->get();
        return DataTables::of($students)
              ->addIndexColumn()
              ->make(true);
      }
    } else {
      $this->data['row'] = Course::find($id);
      $course_sections = DB::table('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->join('users','users.id','cu.user_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$id)
                                    ->groupBy('cu.section_id')
                                    ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                    ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");
      $this->data['course_sections'] = $course_sections->get();
      $this->data['active_section'] = $course_sections->where('cu.section_id',$sid)->first();
      $this->data['sid'] = $sid;
      $this->data['title'] = __('adminstaticword.Students');
      $this->data['custom_js'] = 'course_students.js';

      
      $this->data['tab_content'] = view(view_admin.'.course.tabs.students', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
    }
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function section(Request $request, $id)
  {


    if($request->isMethod('post')) {
      $rule  =  array(
        'section_id' => 'required',
        'teacher_id' => 'required|array',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      } else {
        DB::beginTransaction();
        try {
          $data = SectionModel::findOrFail($request->section_id);
          if(isset($request->mode) && $request->mode=='edit')
          {
            $course_users = CourseUser::where('client_id',Auth::user()->client_id)
                              ->where('course_id',$id)->get(['section_id','user_id']);
            foreach($course_users as $course_user)
            {
              if(!in_array($course_user->user_id, $request->teacher_id)) {
                if(CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->where('user_id',$course_user->user_id)->exists())
                {
                  CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->where('user_id',$course_user->user_id)->delete();
                }
              }
            }
            $input = [];
            foreach($request->teacher_id as $teacher_id)
            {
              if(!CourseUser::where('client_id',Auth::user()->client_id)->where('section_id',$request->section_id)->where('user_id',$teacher_id)->exists())
              {
                $input[] = array(
                  'course_id'   => $id,
                  'section_id'  => $request->section_id,
                  'term_id'     => 1,
                  'user_id'     => $teacher_id,
                  'created_by'  => Auth::User()->id,
                  'client_id'   => Auth::User()->client_id
                );
              }
            }
            if($input) CourseUser::insert($input);
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Section')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->name]));
          } else {
            foreach($request->teacher_id as $teacher_id)
            {
              $input[] = array(
                'course_id'   => $id,
                'section_id'  => $request->section_id,
                'term_id'     => 1,
                'user_id'     => $teacher_id,
                'created_by'  => Auth::User()->id,
                'client_id'   => Auth::User()->client_id
              );
            }
            CourseUser::insert($input);
            Session::flash('success',trans('flash.Added',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Section')]));
            Session::flash('success_details',trans('flash.AddedSuccessfully',['title'=>$data->name]));
          }
          DB::commit();
          return redirect()->route('course.section', $id);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
      $this->data['sections'] = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['course_users'] = DB::table('adm_trn_course_user as cu')
                                      ->join('users','users.id','cu.user_id')
                                      ->where('cu.client_id',Auth::user()->client_id)
                                      ->where('cu.course_id',$id)
                                      ->groupBy('cu.section_id')
                                      ->select(['cu.course_user_id','cu.section_id'])
                                      ->selectRaw("GROUP_CONCAT(cu.user_id SEPARATOR ',') as teacher_id")->get();
      $this->data['title'] = __('adminstaticword.Sections');
      $this->data['custom_js'] = 'course_sections.js';
      $this->data['tab_content'] = view(view_admin.'.course.tabs.sections', $this->data)->render();
      return view(view_admin.'.course.form', $this->data);
    }
  }
 
  public function create_section(Request $request, $id)
  {
    $this->data['id'] = $id;
    $this->data['row'] = $request->row;
    $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    $this->data['sections'] = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $formHtml = view(view_admin.'.course.tabs.form_section', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('course.create')]);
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
                        ->pluck('title','mst_courses_id')->all();
      return response()->json($courses);
    }  

    public function getSectionsByCourse(Request $request)
    {
      $courseId = $request['courseId'];
      $course_sections = DB::table('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$courseId)
                                    ->pluck('sec.name','cu.section_id')->all();
      return response()->json($course_sections);
    }
}
