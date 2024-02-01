<?php

namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
Use Auth;
use Redirect;
use DB;
use Validator;
use Session;

use App\User;
use App\ProgramModel;
use App\AcademicGroupModel;
use App\Course;
use App\SectionModel;
use Carbon\Carbon;
use App\RoutineHeaderModel;
use App\OMPRoutineModel;



class PollController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function showpoll_1(Request $request)
    {
      //$this->data['row'] = Course::find($id);
      $this->data['title'] = 'Show Poll';
     // $this->data['custom_js'] = 'course_announcements.js';
      //$this->data['tab_content'] = view(view_student.'.course.tabs.announcements', $this->data)->render();
      return view(view_student.'.poll.showpoll', $this->data);
    }
    public function showpoll_2(Request $request)
    {
      //$this->data['row'] = Course::find($id);
      $this->data['title'] = 'Show Poll';
     // $this->data['custom_js'] = 'course_announcements.js';
      //$this->data['tab_content'] = view(view_student.'.course.tabs.announcements', $this->data)->render();
      return view(view_student.'.poll.showpoll2', $this->data);
    }
    
    

}