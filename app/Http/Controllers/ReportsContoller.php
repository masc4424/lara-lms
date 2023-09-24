<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

use DB;
use Auth;
use Session;
use Validator;

class ReportsContoller extends Controller
{
  public function running_exam()
  {
    $this->data['title'] = 'Running Exam';
    return view(view_admin.'.reports.running_exam', $this->data);
  }

  public function todays_exam()
  {
    $this->data['title'] = "Today's Exam";
    return view(view_admin.'.reports.todays_exam', $this->data);
  }

  public function upcoming_exam()
  {
    $this->data['title'] = "Upcoming Exam";
    return view(view_admin.'.reports.upcoming_exam', $this->data);
  }

  public function running_exam_attendance()
  {
    $this->data['title'] = 'Running Exam Attendance';
    return view(view_admin.'.reports.running_exam', $this->data);
  }
}