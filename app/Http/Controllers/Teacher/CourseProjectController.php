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
use App\Course;
use App\Terms;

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

  public function index(Request $request, $id)
  {
    dd(2324234);
    if ($request->ajax()) {
      
    } else {
      
      
    }
  }

  public function evaluation(Request $request, $id)
  {
    $this->data['pdf_file'] = '/images/lms_media/course_project/v1.pdf';
    $this->data['exam_method'] = 'on';
    $this->data['question_groups'] = []; 
    $this->data['questions'] = []; 
    return view('evaluation_project.marking',$this->data);
  }
  

}
