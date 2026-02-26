<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;

use Illuminate\Support\Facades\Gate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Artesaos\SEOTools\Facades\SEOTools;
use Artesaos\SEOTools\Facades\SEOMeta;
use Artesaos\SEOTools\Facades\OpenGraph;
use Illuminate\Support\Facades\File;

use DataTables;
use Validator;
use DB;
use Image;
use Auth;
use Redirect;
use Session;
use Cookie;
use Carbon\Carbon;

use App\AnnouncementModel;
use App\SectionModel;
use App\Course;
use App\Terms;
use App\CommonModel;

use App\Helpers\ImageHelper;

class CourseProjectController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */
  public function __construct()
  {
   
  }

  // public function index(Request $request, $id)
  // {
  //   dd(2324234);
  //   if ($request->ajax()) {
      
  //   } else {
      
      
  //   }
  // }

  public function index(Request $request, $id)
  {
    if ($request->ajax()) {
      $user_id = Auth::user()->id;
      $parentChildAccount = CommonModel::parentChildAccountStructure(Auth::User()->last_login_auth_struct);          
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['title'] = __('adminstaticword.Projects');
      $this->data['custom_js'] = 'course_project.js';
      $this->data['tab_content'] = view(view_teacher.'.course.tabs.project', $this->data)->render();
      return view(view_teacher.'.course.form', $this->data);
    }
  }

  public function create(Request $request, $id)
  {
    if ($request->ajax()) {
      $user_id = Auth::user()->id;
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['custom_js'] = 'course_project.js';
      return view(view_teacher.'.course.tabs.project_create', $this->data);
    }
  }

  public function student_group_create(Request $request, $id)
  {
    if ($request->ajax()) {
      $user_id = Auth::user()->id;
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['sections'] = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['custom_js'] = 'course_project.js';
      return view(view_teacher.'.course.tabs.student_group_create', $this->data);
    }
  }

  public function student_group_list(Request $request, $id)
  {
    if ($request->ajax()) {
      $user_id = Auth::user()->id;
    } else {
      $this->data['row'] = Course::find($id);
      $this->data['sections'] = SectionModel::where('client_id',Auth::user()->client_id)->where('is_active','y')->get();
      $this->data['custom_js'] = 'course_project.js';
      return view(view_teacher.'.course.tabs.student_group_list', $this->data);
    }
  }

  public function project_submissions(Request $request, $id)
  {
    $this->data['segment'] = $segment = request()->segment(5); 
    $this->data['row'] = Course::find($id);
    $this->data['route_list'] = '';

    if ($segment === 'project_submissions_mentor') {
      return view(view_teacher.'.project.project_ubmissions_mentor',$this->data);
    } else {
      return view(view_teacher.'.project.project_ubmissions',$this->data);
    }
  }
  
  public function evaluation(Request $request, $id, $v = '')
  {
    $this->data['row'] = Course::find($id);
    $this->data['ve'] = $v;
    if(($v == 'v1'))
    {
      $this->data['pdf_file'] = '/images/course_project/v1.pdf';
    }
    elseif ($v == 'v2') {
      $this->data['pdf_file'] = '/images/course_project/v2.pdf';
    }
    else
    {
      $this->data['ve'] = 'v0';
      $this->data['pdf_file'] = '/images/course_project/v.pdf';
    }
    
    $this->data['exam_method'] = 'on';
    $this->data['question_groups'] = []; 
    $this->data['questions'] = [];

    $this->data['route_list'] = route('teacher.course.projects.evaluation_submit');

    return view('evaluation_project.marking',$this->data);
  }

  public function evaluation_submit(Request $request)
  {
    return response()->json(['success' => 'Submission Approved', 'success_details' => 'You have approved the submission for Section A -  Group 1']);
  }
  

}
