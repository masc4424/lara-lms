<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;

use App\Helpers\CourseStructureHelper;

use App\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Image;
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
use Session;
use App\QuizTopic;
use App\Quiz;
use Auth;
use Redirect;
use App\BundleCourse;
use App\CourseProgress;
use App\Adsense;
use App\Assignment;
use App\Appointment;
use App\BBL;
use App\Meeting;
use App\Currency;
use Cookie;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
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
use App\Models\PollSettingsModel;
use App\Models\PollContentModel;
use App\Models\CourseSurveyHeaderModel;
use DataTables;
use Validator;
use App\UniversityProgramModel;
use App\Terms;
use App\Models\UniversityProgramCourseModel;
use App\CommonModel;
use App\Models\ActivityLog;
use App\AnnouncementModel;

use App\Helpers\ImageHelper;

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

        $parentChildAccount = NULL;


        $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                    ->join('users as u','cu.user_id','u.id')
                    ->where('cu.user_id',Auth::User()->id);
                    if($request->is_elective_course)
                    {
                      $courses =$courses->where('courses.is_elective_course',$request->is_elective_course);
                    }

                    if(!empty($parentChildAccount))
                    {
                      $courses = $courses->whereIn('courses.academic_struct_id',$parentChildAccount);
                    }
                    
                    
        $courses =  $courses->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                    ->selectRaw("'' as instructors")
                    ->groupBy('courses.id');

                    if($request->input('search.value')){
                      $courses = $courses->get();
                    }
             
        if(permissionCheck(['teacher_course_list_studentview_button','All Permission'])) {
          $teacher_course_list_studentview_button = true;
        } else{
          $teacher_course_list_studentview_button = false;
        }

        if(permissionCheck(['teacher_create_exit_survey','All Permission'])) {
          $teacher_create_exit_survey = true;
        } else{
          $teacher_create_exit_survey = false;
        }

        if(permissionCheck(['teacher_course_list_view_button','All Permission'])) {
          $teacher_course_list_view_button = true;
        } else{
          $teacher_course_list_view_button = false;
        }
        
        return DataTables::of($courses)
              ->addIndexColumn()
              ->addColumn('title', function($row){
              return '<a href="'.route('teacher.course.content',$row->id).'">'.$row->title.'</a>';
            })
              ->addColumn('action', function($row) use($teacher_course_list_studentview_button, $teacher_create_exit_survey, $teacher_course_list_view_button){
                  $btn = '<div class="d-inline-block">
                          <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                          <div class="dropdown-menu dropdown-menu-end m-0">';

                            if($teacher_course_list_studentview_button) {
                              $btn .= '<a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Publish" : "Unpublish").'</a>';
                            }
                            if($teacher_course_list_studentview_button) {
                              $btn.= '<div class="dropdown-divider"></div><a href="'.route('teacher_student_view.course.content',$row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">Learner View</a>';
                            }

                            //   if(permissionCheck(['view_co_po','All Permission'])) {
                              $btn.= '<div class="dropdown-divider"></div><a href="'.route('teacher.course.copo', $row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">View CO-PO</a>';
                            //   }
                           
                            if($teacher_create_exit_survey) {
                                $surveyHeader = CourseSurveyHeaderModel::where('course_id', $row->id)
                                    ->where('client_id', Auth::User()->client_id)
                                    ->where('is_active', 'y')
                                    ->first();
                                
                                if ($surveyHeader) {
                                    $btn .= '<div class="dropdown-divider"></div><a href="'.route('teacher.course.exit_survey_view_response', $surveyHeader->course_survey_header_id).'" class="dropdown-item change-status" data-id="'.$row->id.'">Exit Survey</a>';
                                } else {
                                    $btn .= '<div class="dropdown-divider"></div><a href="'.route('teacher.course.exit_survey_create', $row->id).'" class="dropdown-item change-status" data-id="'.$row->id.'">Exit Survey</a>';
                                }
                            }

                              $btn.= '<div class="dropdown-divider"></div>
                              <form class="form-delete" id="form_delete_'.$row->id.'" data-title="'.$row->title.'" action="'.route("teacher.course.destroy",$row->id).'" method="post">
                              '.csrf_field().'
                              <button type="submit" class="dropdown-item text-danger">Delete</button>
                              </form>';
                     
                          $btn.= '</div>
                          </div>';
                if($teacher_course_list_view_button) {
                  $btn.= '<a href="'.route("teacher.course.content",$row->id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-eye"></i></a>';
                }
                  return $btn;
              })
              ->rawColumns(['title','action'])
              ->make(true);
      } else {
          //$this->data['courses'] = Course::all();
          //$this->data['gsettings'] = Setting::first();
          //$this->data['create_btn'] = '<div class="create-btn pull-right"><a href="'.route('course.create').'" class="btn btn-primary" title="'.__('adminstaticword.Add').' '.__('adminstaticword.Course').'"><i class="fa fa-plus"></i> '. __('adminstaticword.Add').' '. __('adminstaticword.Course').'</a></div>';
          //return view('admin.course.index', $this->data);
          return view(view_teacher.'.course.index');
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
        $formHtml = view(view_teacher.'.course.form_popup', $this->data)->render();
        return \Response::json(['html'=>$formHtml, 'action'=>route('course.create')]);
      }
      // $academic_structure_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      // $templates = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();       
      // return view('admin.course.create',compact("academic_structure_group","templates")); 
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
            $data->update($input);
            ActivityLog::create_activity_log('update', 'Active Course', $id);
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
        // $academic_structure_group = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        // $academic_structure = AcademicStructModel::get_structures(Auth::user()->client_id,$cor->academic_group_id);
        // $templates = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
        // return view('admin.course.edit',compact('cor','academic_structure_group','academic_structure','templates'));
        $this->data['row'] = $cor;
        $this->data['academic_structure_group'] = AcademicGroupModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
        $this->data['academic_structure'] = AcademicStructModel::get_structures(Auth::user()->client_id,$cor->academic_group_id);
        $this->data['templates'] = CourseTemplateHeaderModel::where('client_id', '=' ,Auth::User()->client_id)->get();
        $this->data['title'] = __('adminstaticword.Settings');
        $this->data['custom_js'] = 'course_settings.js';
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.settings', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data);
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
      ActivityLog::create_activity_log('delete', 'Active Course', $id);


      Wishlist::where('course_id', $id)->delete();
      Cart::where('course_id', $id)->delete();
      ReviewRating::where('course_id', $id)->delete();
      
    
      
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
                                                      ->get([
                                                          'adm_tran_course_structure_content_session.*',
                                                          'adm_tran_course_content.media_type_id',
                                                          'adm_tran_course_content.media_title',
                                                          'adm_tran_course_content.media_content',
                                                          'adm_tran_course_content.media_path',
                                                          'adm_mst_media_type.code',
                                                          'adm_mst_media_type.icon'
                                                        ]);
        //dd($contents);
        $html  = '';
        foreach ($contents as $key => $content) 
        {
          $media_type = MediaTypeModel::where('media_type_id', '=', $content->media_type_id)->first();

          if($content->code =='quiz' || $content->code =='assignment')
          {
            //$content_route =route("myexams.preprocessing",["slug" => str_slug($content->media_title),"id" => $content->media_content]);
            $content_route = "#";
            $target = '';
          }
          else
          {
            $content_route = (in_array($content->code,['link'])) ? $content->media_content : route('teacher.course.view_content',[$id,$content->course_structure_content_session_id]);
          }          


          $html .= '<div class="card accordion-item border">
                        <h2 class="accordion-header d-flex align-items-center">
                          <i class="ti ti-grip-vertical ti-sm ms-3"></i>
                          <a class="accordion-button px-2 collapsed text-primary" href="'.$content_route.'">
                          <i class="ti ti-'.$content->icon.' ti-sm me-1"></i>
                          '.$content->media_title.'
                          </a>';            

            if($content->code =='quiz' || $content->code =='assignment') //$content->code =='quiz' || 
            {
              

              $exam_status = getexaminationStateForTeacher($content->media_content);
              
                if($exam_status && !empty($exam_status)){
                  if($exam_status[0]->is_active == 'n'){
                      $html .= ' <a href="'.route("teacher.examination.student_summary",$exam_status[0]->examination_id).'">
                    <button type="button" class="btn-sm me-1 btn btn-warning waves-effect waves-light">Resume</button></a>';
                  }
                  else if($exam_status[0]->is_active == 'p'){
                      $html .= ' <a href="'.route("teacher.examination.student_summary",$exam_status[0]->examination_id).'"><button type="button" class="btn-sm me-1 btn btn-primary  waves-effect waves-light">Check Now</button></a>';
                  }
                  else{ 
                      $html .= ' <a href="'.route("teacher.examination.student_summary",$exam_status[0]->examination_id).'">
                      <button type="button" class="btn-sm me-1 btn btn-info waves-effect waves-light">View Result</button></a>';
                  }
                }
              }





            if($content->is_active=='y')
            {
              //$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1"><i class="ti ti-check"></i></button>';
              $html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$content->course_structure_content_session_id.'" data-action="'.route('teacher.course.content_change_status').'" data-inverse-status="n" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'"><i class="ti ti-check"></i></button>';
            }
            else
            {
              //$html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1"><i class="ti ti-ban"></i></button>';
              $html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$content->course_structure_content_session_id.'" data-action="'.route('teacher.course.content_change_status').'" data-inverse-status="y" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'"><i class="ti ti-ban"></i></button>';
            }
            $html .= '<div class="d-inline-block me-3">
                        <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">';

                        if($content->code =='quiz' || $content->code =='assignment'){
                          $edit_url = route("teacher.course_contain_exam_setup.edit",[$content->media_content, $id, $course_structure_id]);
                        
                          $html .=  '<a href="'.$edit_url.'" 
                            class="dropdown-item" 
                            >
                            Edit
                          </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        } 
                        else
                        {

                          $html .= '<a href="javascript:void(0);" 
                            class="form-open dropdown-item" 
                            data-action="'.route('teacher.course.content_data',[$id,$course_structure_id,$content->course_structure_content_session_id]).'"
                            data-template-id="'.$template->course_template_id.'" 
                            data-parent-structure="'.$course_structure_id.'" 
                            data-parent-template-id="'.$template->course_template_id.'"
                            data-course-structure="'.$course_structure_id.'"
                            data-type="'.$content->code.'"
                            data-title="'.__('adminstaticword.Edit').' '.$media_type->name.'">
                            Edit
                          </a>
                          <div class="dropdown-divider"></div>
                          <form class="form-delete" id="form_delete_'.$content->course_structure_content_session_id.'" data-title="'.$media_type->name.'" data-template-id="'.$template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$template->course_template_id.'" data-course-structure="'.$course_structure_id.'" data-type="'.$content->code.'" action="'.route("teacher.course.delete_content",[$id,$content->course_structure_content_session_id]).'" method="post">
                          '.csrf_field().'
                          <button type="submit" class="dropdown-item text-danger">Delete</button>
                          </form>';
                        }


                        $html .= '</div>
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
                            data-action="'.route('teacher.course.content_structure',$id).'"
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
                        data-action="'.route('teacher.course.content_data',[$id,$structure->course_structure_id]).'"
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
            //$html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1"><i class="ti ti-check"></i></button>';
            $html .= '<button type="button" class="btn btn-label-success waves-effect btn-sm me-1 change-status" data-id="'.$structure->course_structure_id.'" data-action="'.route('teacher.course.structure_change_status').'" data-inverse-status="n" data-parent-structure="'.$structure->course_structure_id.'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-check"></i></button>';
          }
          else
          {
            //$html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1"><i class="ti ti-ban"></i></button>';
            $html .= '<button type="button" class="btn btn-label-danger waves-effect btn-sm me-1 change-status" data-id="'.$structure->course_structure_id.'" data-action="'.route('teacher.course.structure_change_status').'" data-inverse-status="y" data-parent-structure="'.$structure->course_structure_id.'" data-parent-template-id="'.$parent_template->course_template_id.'"><i class="ti ti-ban"></i></button>';
          }
          $html .= '<div class="d-inline-block me-3">
                      <a href="javascript:void(0);" class="dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots"></i></a>
                      <div class="dropdown-menu dropdown-menu-end m-0">
                        <a href="javascript:void(0);" 
                          class="form-open dropdown-item" 
                          data-action="'.route('teacher.course.content_structure',[$id,$structure->course_structure_id]).'"
                          data-template-id="'.$parent_template->course_template_id.'" 
                          data-parent-structure="'.$course_structure_id.'" 
                          data-parent-template-id="'.$course_template_id.'"
                          data-course-structure="'.$structure->course_structure_id.'"
                          data-type=""
                          data-title="'.__('adminstaticword.Edit').' '.$parent_template->name.'">
                          Edit
                        </a>
                        <div class="dropdown-divider"></div>
                        <form class="form-delete" id="form_delete_'.$structure->course_structure_id.'" data-title="'.$structure->title.'" data-template-id="'.$parent_template->course_template_id.'" data-parent-structure="'.$course_structure_id.'" data-parent-template-id="'.$course_template_id.'" data-course-structure="'.$structure->course_structure_id.'" action="'.route("teacher.course.delete_structure",[$id,$structure->course_structure_id]).'" method="post">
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
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.contents', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function content_structure(Request $request, $id, $sid=NULL)
  {
    $this->data['id'] = $id;
    if($sid){
      $this->data['row'] = CourseStructureModel::findOrFail($sid);
    }
    $formHtml = view(view_teacher.'.course.tabs.form_structure', $this->data)->render();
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
      $this->data['media_types'] = MediaTypeModel::where('is_active', '=', 'y')->where('special_case', '=', 'n')->get();
    } else {
      $this->data['media_types'] = MediaTypeModel::where('code', '=', $request->type)->first();
    }
    $formHtml = view(view_teacher.'.course.tabs.form_content', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('coursestructure.store_content',$id)]);
  }

  public function view_content(Request $request, $id, $cid)
  {
    $userId = Auth::user()->id;
    $clientId = Auth::user()->client_id;
    $course_structure_content_session = CourseStructureContentSessionModel::join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
                          ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
                          ->where('course_structure_content_session_id', '=' ,$cid)
                          ->first(['course_structure_content_session_id','course_structure_id','media_title','media_content','media_path','code']);

    $structure = CourseStructureModel::find($course_structure_content_session->course_structure_id);
    $parent_course_structure_id = $structure->parent_course_structure_id;
    $structure_hierarchy[] = $structure->course_structure_id;
    while($parent_course_structure_id>0) {
      $temp_structure = CourseStructureModel::find($parent_course_structure_id);
      $parent_course_structure_id = $temp_structure->parent_course_structure_id;
      $structure_hierarchy[] = $temp_structure->course_structure_id;
    }   
    $this->data['row'] = Course::find($id);
    $this->data['title'] = __('adminstaticword.Contents');
    $this->data['course'] = Course::find($structure->course_id);
    $this->data['breadcrumbs'] = array_reverse($structure_hierarchy);
    $this->data['course_structure_content_session'] = $course_structure_content_session;
    $this->data['custom_js'] = 'course_contents1.js';
    $structures = CourseStructureModel::join('adm_tran_course_template', 'adm_tran_course_structure.course_template_id', '=', 'adm_tran_course_template.course_template_id')
    ->where('course_id', '=' ,$id)
    ->get(
          [
            'adm_tran_course_structure.course_structure_id',
            'adm_tran_course_structure.course_template_id',
            'adm_tran_course_template.parent_course_template_id',
            'adm_tran_course_structure.course_id',
            'adm_tran_course_structure.parent_course_structure_id',
            'adm_tran_course_structure.title',
            'adm_tran_course_structure.is_active',
            'adm_tran_course_template.is_leaf_node',
          ]
        );
    $contents = CourseStructureContentSessionModel::join('adm_tran_course_structure', 'adm_tran_course_structure_content_session.course_structure_id', '=', 'adm_tran_course_structure.course_structure_id')
              ->join('adm_tran_course_content', 'adm_tran_course_structure_content_session.course_content_id', '=', 'adm_tran_course_content.course_content_id')
              ->join('adm_mst_media_type', 'adm_tran_course_content.media_type_id', '=', 'adm_mst_media_type.media_type_id')
              ->where('adm_tran_course_structure.course_id', '=' ,$id)
              ->where('term_id', '=', $this->data['row']->term_id)->get(
                [
                  'adm_tran_course_structure_content_session.course_structure_content_session_id',
                  'adm_tran_course_structure_content_session.course_structure_id',
                  'adm_tran_course_content.media_type_id',
                  'adm_tran_course_content.media_title',
                  'adm_mst_media_type.icon'
                ]);
    $this->data['structure_hierarchy'] = CourseStructureHelper::get_structure_tree($this->data['row']->course_template_header_id, $structures->toArray(), array(), $contents->toArray(), $structure_hierarchy, $cid, 't');
    if($course_structure_content_session->code == 'poll')
    {
      $this->data['total_students_by_course'] = CourseStudentModel::where('client_id',$clientId)->where('course_id',$id)->count();
      $pollSettings = PollSettingsModel::where('poll_settings_id',$course_structure_content_session->media_content)->first();
      $this->data['pollQuestions'] = PollContentModel::getPollVoting($course_structure_content_session->media_content,$userId);
      //dd($this->data['pollQuestions']);
      $this->data['pollTotalQuestions'] = count($this->data['pollQuestions']);
      $this->data['custom_js'] = 'poll_response.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.view_poll', $this->data)->render();
    }
    else
    {
      $this->data['custom_js'] = 'course_contents1.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.view_content', $this->data)->render();
    }
    return view(view_teacher.'.course.form', $this->data);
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
          $content_data = CourseContentModel::where('course_content_id', $data->course_content_id);
          // Remove if file exist
          $media_path = $data->media_path;
          if(!empty($media_path)){
            if(ImageHelper::file_exists_check($media_path)){
              ImageHelper::file_remove('course_content',$media_path);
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
    /*$course_sections = DB::table('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->join('users','users.id','cu.user_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.course_id',$id)
                                    ->where('cu.user_id',Auth::user()->id)
                                    ->groupBy('cu.section_id')
                                    ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                    ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student")->get();*/

    $course_sections = SectionModel::programSection($id);
    //dd($course_sections);
    $section_count = $course_sections->count();
    $this->data['course_sections'] = $course_sections;
    $this->data['active_section'] = [];
    if($section_count) {
      $this->data['active_section'] = $course_sections->first();
    }
    $this->data['title'] = __('adminstaticword.Students');
    $this->data['custom_js'] = 'course_students.js';
    $this->data['tab_content'] = view(view_teacher.'.course.tabs.students', $this->data)->render();
    return view(view_teacher.'.course.form', $this->data);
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
            $insertId = $data->course_student_id;
            ActivityLog::create_activity_log('create', 'Active Course Student', $insertId);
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
        /*$course_sections = DB::table('adm_trn_course_user as cu')
                                      ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                      ->join('users','users.id','cu.user_id')
                                      ->where('cu.client_id',Auth::user()->client_id)
                                      ->where('cu.course_id',$id)
                                      ->groupBy('cu.section_id')
                                      ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                      ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");*/
        $course_sections = SectionModel::programSection($id);

        //dd($course_sections);
        $this->data['course_sections'] = $course_sections;
        $this->data['active_section'] = $course_sections->where('section_id',$sid)->first();
        $this->data['sid'] = $sid;
        $this->data['title'] = __('adminstaticword.Assign').' '.__('adminstaticword.Students');
        $this->data['custom_js'] = 'course_assign_students.js';
        $this->data['tab_content'] = view(view_teacher.'.course.tabs.form_student', $this->data)->render();
        return view(view_teacher.'.course.form', $this->data);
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

  public function section_student(Request $request, $id, $sid, $up_id = null)
  {

    if ($request->ajax()) {
      if($request->assigned=='true')
      {
        $students = CourseStudentModel::from('adm_tran_course_student as cs')
                      ->join('courses as c', 'c.id', 'cs.course_id')
                      ->join('users as u', 'u.id', 'cs.user_id')

                      ->join('adm_trn_course_user as cu',function($join) use($sid){

                        $join->on('cu.course_id','cs.course_id')
                        ->where('cu.section_id',$sid);
                      })
                   
                      ->Join('adm_mst_section as s','s.section_id','cs.section_id')

                      ->Join('adm_tran_program_student as ps', function($join) {
                      $join->on('ps.user_id', 'cs.user_id')
                      ->on('c.term_id', 'ps.term_id');
                      })
                      ->leftJoin('adm_mst_groups as g', 'g.group_id', 'cs.group_id')

                      ->where('cs.client_id', Auth::User()->client_id)
                      ->where('cu.user_id',Auth::User()->id)
                      ->where('cs.course_id', $id)
                      ->where('cs.section_id', $sid);

                      if($up_id){
                        $students->where('cs.university_program_id', $up_id);
                      }

                      $students->groupBy('cs.user_id')
                      ->select(['course_student_id','email','identification_number as roll_no','u.id as student_id','cu.course_id', 'cs.section_id','g.name as group_name','g.group_id'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS student_name")->get();
                      //dd($students);
          if(permissionCheck(['teacher_view_student_progress','All Permission'])){ 
            $teacher_view_student_progress = true;
          } else{
            $teacher_view_student_progress = false;
          }
          return DataTables::of($students)
          ->addIndexColumn()
          ->addColumn('action', function($row) use($teacher_view_student_progress){
            $btn = '';
            if($teacher_view_student_progress){ 
              $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                      <form action="'.route('teacher.course.student_progress', ['cid' => $row->course_id, 'student_id'=>$row->student_id, 'section_id'=>$row->section_id]).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-primary">View Progress</button>
                      </form>
                    </div>
                    </div>';
            }
            return $btn;
          })
          ->addColumn('group_name', function($row) { 
            return $group_name = $row->group_id != null ? $row->group_name : 'N/A';            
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
      /*$course_sections = DB::table('adm_trn_course_user as cu')
                                    ->join('adm_mst_section as sec','sec.section_id','cu.section_id')
                                    ->join('users','users.id','cu.user_id')
                                    ->where('cu.client_id',Auth::user()->client_id)
                                    ->where('cu.user_id',Auth::user()->id)
                                    ->where('cu.course_id',$id)
                                    ->groupBy('cu.section_id')
                                    ->select(['cu.course_user_id','cu.section_id','sec.name'])
                                    ->selectRaw("GROUP_CONCAT(CONCAT(users.fname, ' ',users.lname) SEPARATOR ', ') as teachers, (SELECT COUNT(cs.user_id) FROM adm_tran_course_student as cs WHERE cs.course_id=cu.course_id AND cs.section_id=cu.section_id GROUP BY cs.section_id) as total_student");*/
      $course_sections = SectionModel::programSection($id);
      //dd($course_sections);
      $this->data['course_sections'] = $course_sections;
      $this->data['active_section'] = $course_sections->where('section_id',$sid)->where('university_program_id', $up_id)->first();
      $this->data['sid'] = $sid;
      $this->data['up_id'] = $up_id;
      $this->data['title'] = __('adminstaticword.Students');
      $this->data['custom_js'] = 'course_students.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.students', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }


  public function announcement(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = AnnouncementModel::from('adm_tran_announcements as ca')
                      ->join('users as u','u.id','ca.created_by')
                      ->leftJoin('adm_mst_section as s','s.section_id','ca.section_id')
                      ->where('ca.client_id', Auth::User()->client_id)
                      ->where('ca.course_id', $id)
                      ->select(['announcements_id', 'ca.course_id', 'ca.name as title', 'ca.description', 'ca.is_active', 's.name as section_name'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }
      $pages = $pages->get();
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->announcements_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->announcements_id.'" data-title="'.$row->title.'" action="'.route("teacher.course.destroy",$row->announcements_id).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('teacher.course.update_page', [$row->course_id,$row->announcements_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Announcement').'"><i class="text-primary ti ti-pencil"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Announcements');
      $this->data['custom_js'] = 'course_announcements.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.announcements', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function page(Request $request, $id)
  {
    if ($request->ajax()) {
      $pages = CoursePageModel::from('adm_trn_course_page as cp')
                      ->join('users as u','u.id','cp.created_by')
                      ->where('cp.client_id', Auth::User()->client_id)
                      ->where('cp.course_id', $id)
                      ->where(function ($query) {
                          $query->where('cp.created_by', Auth::user()->id)
                                ->orWhere(function ($subQuery) {
                                    $subQuery->where('cp.created_by', '!=', Auth::user()->id)
                                            ->where('u.user_type', 'op');
                                });
                      })
                      ->select(['course_page_id', 'course_id', 'title', 'content', 'is_active'])
                      ->selectRaw("CONCAT(u.fname, ' ', u.lname) AS created_by");
      if(isset($request->sortby) && $request->sortby) {
        if($request->sortby == 'id_desc') {
          $pages = $pages->orderBy('cp.course_page_id', 'desc');
        } else if($request->sortby == 'date_asc') {
          $pages = $pages->orderBy('cp.publish_on', 'asc');
        } else {
          $pages = $pages->orderBy('cp.publish_on', 'desc');
        }
      }
      $pages = $pages->get();
      return DataTables::of($pages)
            ->addIndexColumn()
            ->addColumn('action', function($row){
                $btn = '<div class="d-inline-block">
                        <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                        <div class="dropdown-menu dropdown-menu-end m-0">
                            <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->course_page_id.'" data-action="'.route('course.page_change_status').'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                            <div class="dropdown-divider"></div>
                            <form class="form-delete" id="form_delete_'.$row->course_page_id.'" data-title="'.$row->title.'" action="'.route("teacher.course.delete_page", [$row->course_id,$row->course_page_id]).'" method="post">
                            '.csrf_field().'
                            <button type="submit" class="dropdown-item text-danger">Delete</button>
                            </form>
                        </div>
                        </div>';
                $btn.= '<a href="javascript:void(0);" class="btn btn-sm btn-icon item-edit form-open" data-action="'.route('teacher.course.update_page', [$row->course_id,$row->course_page_id]).'" data-title="'.__('adminstaticword.Edit').' '.__('adminstaticword.Page').'"><i class="text-primary ti ti-pencil"></i></a>';
                return $btn;
            })
            ->rawColumns(['action'])
            ->make(true);
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Pages');
      $this->data['custom_js'] = 'course_pages.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.pages', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }
  
  public function create_page(Request $request, $id)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'title' => 'required',
        'publish_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = 1;
          $input['created_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $data = CoursePageModel::create($input);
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
      $this->data['id'] = $id;
      $formHtml = view(view_teacher.'.course.tabs.form_page', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.create_page', $id)]);
    }
    
  }

  public function update_page(Request $request, $id, $pid)
  {
    if($request->isMethod('post')) {
      $rule  =  array(
        'title' => 'required',
        'publish_on' => 'required',
      );
      $validator = Validator::make($request->all(),$rule);
      if($validator->fails()) {
        return \Response::json(['errors'=>$validator->errors()]);
      } else {
        DB::beginTransaction();
        try {
          $data = CoursePageModel::findOrFail($pid);
          $input = $request->all();
          $input['client_id'] = Auth::User()->client_id;
          $input['term_id'] = 1;
          $input['updated_by'] = Auth::User()->id;
          $input['course_id'] = $id;
          $data->update($input);
          ActivityLog::create_activity_log('update', 'Course Page', $pid);
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Updated',['module'=>__('adminstaticword.Page')]), 'success_details'=> trans('flash.UpdatedSuccessfully',['title'=>$data->title])]);
        }
        catch(Exception $e) {
          DB::rollback(); 
          return back();
        }
      }
    } else {
      $this->data['id'] = $id;
      $this->data['row'] = CoursePageModel::findOrFail($pid);
      $formHtml = view(view_teacher.'.course.tabs.form_page', $this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('course.update_page', [$id, $pid])]);
    }
  }

  public function delete_page(Request $request, $id, $pid)
  {

    if($request->ajax()) 
    {
      DB::beginTransaction();
      try {
          $data = CoursePageModel::findOrFail($pid);
         
          $old_data = $data;
          $data->delete();
          DB::commit();
          return \Response::json(['status' => 'true', 'success'=> trans('flash.Deleted',['module'=>__('adminstaticword.Page')]), 'success_details'=> trans('flash.DeletedSuccessfully',['title'=>$old_data->name])]);
      }   
      catch(Exception $e) {   
          DB::rollback(); 
          return back();
      }
    }

  }

  /**
   * Change Status : Active / Inactive
   * @param Request
   * @return JSON [success]
   */
  public function page_change_status(Request $request)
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
              $data = CoursePageModel::findOrFail($request->id);
              $data->is_active = $request->status;
              $data->save();
              DB::commit();
							$status_change = ['module'=>__('adminstaticword.Page'),'title'=>$data->title];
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
      $this->data['course_users'] = CourseUser::from('adm_trn_course_user as cu')
                                      ->join('users','users.id','cu.user_id')
                                      ->where('cu.client_id',Auth::user()->client_id)
                                      ->where('cu.course_id',$id)
                                      ->groupBy('cu.section_id')
                                      ->select(['cu.course_user_id','cu.section_id'])
                                      ->selectRaw("GROUP_CONCAT(cu.user_id SEPARATOR ',') as teacher_id")->get();
      $this->data['title'] = __('adminstaticword.Sections');
      $this->data['custom_js'] = 'course_sections.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.sections', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }
 
  public function create_section(Request $request, $id)
  {
    $this->data['id'] = $id;
    $this->data['row'] = $request->row;
    $this->data['teachers'] = User::getTeacher(Auth::User()->client_id);
    $this->data['sections'] = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
    $formHtml = view(view_teacher.'.course.tabs.form_section', $this->data)->render();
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
                $return_saved = $data->save();
                $template = CourseTemplateModel::where('course_template_id', '=' ,$data->course_template_id)->first();
                DB::commit();
                $status_change = ['module'=> $template->name,'title'=>$data->title];
                //return response()->json(['success' => ($data->status == '1') ? trans('flash.StatusActive', $status_change) : trans('flash.StatusInactive', $status_change)]);
                if($data->is_active == 'y')
                {
                  return response()->json(['success' => trans('flash.StatusActive', $status_change)]);
                }
                else
                {
                  return response()->json(['success' => trans('flash.StatusInactive', $status_change)]);
                }
            }   
            catch(Exception $e) {   
                DB::rollback(); 
                return back();
            }
        }
      }
    }

    public function settings_course_import_export(Request $request, $id)
    {
      $this->data['id'] = $id;
      $cor = Course::find($id);     
      $this->data['row'] = $cor;

      $this->data['sections_list'] = SectionModel::courseSection($id,Auth::user()->id);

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

                //dd($request->input('course_id').', '.$this->data['id'].', "'.$is_copy_quize_assessment.'", '.$copy_to.', '.$copy_from);

                $result = DB::select('call course_contain_import_export('.$request->input('course_id').', '.$this->data['id'].', "'.$is_copy_quize_assessment.'", '.$copy_to.', '.$copy_from.')');
              }
              else
              {

              //dd($request->input('course_id').', '.$this->data['id'].', "'.$is_copy_quize_assessment.'", '.$copy_from.', '.$copy_to);

                $result = DB::select('call course_contain_import_export('.$this->data['id'].','.$request->input('course_id').',  "'.$is_copy_quize_assessment.'", '.$copy_from.', '.$copy_to.')');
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
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.course_import_export', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }

    public function settings_get_term_by_program(Request $request)
  {
      $result = '';
      $result = Terms::getUniversityProgramTerms($request['university_program_id']);
      return $result;
  }

  public function settings_get_course_by_terms_id(Request $request)
  {
      $result = '';
      $result = UniversityProgramCourseModel::getCourseWithSameTemplateUnvProgramTerm($request['university_program_id'],$request['terms_id'],$request['cur_course_id'],Auth::User()->id);
      return $result;
  }

  public function get_section_course_id_with_separation(Request $request)
  {
    $result = '';
    $row=Course::find($request->course_id);    
      $result = SectionModel::courseSection($request['course_id']);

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

  public function image_upload(Request $request)
  {
    $this->data['course_id'] = $request->course_id;
    //return $request->course_id;
    $formHtml = view(view_teacher.'.course.tabs.form_course_image', $this->data)->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('teacher.course.image_upload_save',$request->course_id)]);
  }

  public function image_upload_save(Request $request,$course_id)
  {
        DB::beginTransaction();
          try {
            $input = $request->all();
           // $input['client_id'] = Auth::User()->client_id;
           
            //dd($input);
            
            $data = Course::findOrFail($course_id);
            // Start Preview limages//
            if($request->file('preview_image')) {
            $file = $request->file('preview_image');
            $filename = ImageHelper::file_upload($file,'course',$data->preview_image);

            $input['preview_image'] = $filename;
          }
          // End Preview images //


            //dd($input);
            //$data = Course::findOrFail($id);
            $data->update($input);
            ActivityLog::create_activity_log('update', 'Active Course', $course_id);
            DB::commit();
            Session::flash('success',trans('flash.Updated',['module'=>__('adminstaticword.Course').' '.__('adminstaticword.Image')]));
            Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=>$data->title. ' ' . __('adminstaticword.Course').' '.__('adminstaticword.Image')]));
            //return redirect()->route('course.index', $id);
            return redirect()->route('teacher.course.edit', $course_id);
          }
          catch(Exception $e) {
            DB::rollback(); 
            return back();
          }
  }

  public function get_all_course_teacher(Request $request)
  {
    
    $courses = Course::where('courses.client_id', '=' , Auth::User()->client_id)
                    ->Join('adm_trn_course_user as cu','cu.course_id','courses.id')
                    ->join('users as u','cu.user_id','u.id')
                    ->where('cu.user_id',Auth::User()->id);
        $courses =  $courses->select(['courses.id', 'course_code', 'title', 'courses.is_active'])
                    ->selectRaw("'' as instructors")
                    ->groupBy('courses.id')
                    ->get();

      return $courses;
  }
       
}
