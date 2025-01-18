<?php

namespace App\Http\Controllers\Teacher;
use App\Http\Controllers\Controller;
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

use App\CoursePageModel;
use App\Course;
use App\Terms;
use App\SectionModel;


class CourseProgressController extends Controller
{
  /**
   * Show the form for editing the specified resource.
   *
   * @param  $id
   * @return \Illuminate\Http\Response
  */

  public function index(Request $request, $id)
  {
    $this->data['row'] = Course::find($id);
    $this->data['title'] = __('adminstaticword.teacher');
    $this->data['custom_js'] = 'progress.js';
    $this->data['sections'] = SectionModel::getClientSection();
    $this->data['tab_content'] = view(view_teacher.'.course.tabs.progress', $this->data)->render();
    return view(view_teacher.'.course.form', $this->data);
  }

  public function view_question(Request $request, $id)
  {
    $formHtml = view(view_teacher.'.course.tabs.view_question')->render();
    return \Response::json(['html'=>$formHtml, 'action'=>route('student.course.view_question', ['id', $id])]);
  }
  
       
}
