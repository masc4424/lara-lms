<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Course;

class PollController extends Controller
{

  public function create(Request $request)
  {
    if($request->isMethod('post')) {
      dd($request->all());
    }
    else
    {
      $slug = $request->segments();
      $this->data['cid'] = isset($slug[2]) && !empty($slug[2]) ? $slug[2] : NULL;
      $this->data['lid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL;
      if($this->data['cid']) {
        $this->data['course_title'] = Course::find($this->data['cid'])->title;
      }
      $this->data['title'] = 'Poll';
      return view(view_admin.'.poll.create', $this->data);
    }
  }

    public function settings(Request $request)
    {
      $slug = $request->segments();
      $this->data['cid'] = isset($slug[2]) && !empty($slug[2]) ? $slug[2] : NULL;
      $this->data['lid'] = isset($slug[3]) && !empty($slug[3]) ? $slug[3] : NULL;
      if($this->data['cid']) {
        $this->data['course_title'] = Course::find($this->data['cid'])->title;
      }
      $this->data['title'] = 'Poll Settings';
      return view(view_admin.'.poll.pollsettings', $this->data);
    }

    public function pollquestion()
    {
        $this->data['title'] = 'Poll Question';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_admin.'.poll.pollquestion', $this->data);
    }

    public function pollquestionDetails()
    {
        $this->data['title'] = 'Poll Question';
       // $this->data['custom_js'] = 'course_settings.js';
       // $this->data['tab_content'] = view(view_admin.'.course.tabs.settings', $this->data)->render();
        return view(view_admin.'.poll.pollquestiondetails', $this->data);
    }
}