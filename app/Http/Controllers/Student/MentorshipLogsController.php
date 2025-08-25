<?php
namespace App\Http\Controllers\Student;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Validator;
use Session;
use Redirect;
use Auth;
use DB;
use Carbon\Carbon;
use App\User;
use App\common\Utils;
use DateTime;
use DataTables;
use App\Models\ActivityLog;

use Illuminate\Support\Facades\Log;

class MentorshipLogsController extends Controller
{
  public function index(Request $request)
  { 
    $this->data['student_profile_data'] = 
    [
      'full_name' => 'John Doe',
      'short_name' => 'JD',
      'dob' => '05-Dec-2005',
      'phone' => '9007263541',
      'email' => 'johndoe@stuarivoo.com',
      'department' => 'Electronics & Communication',
      'semester' => 'Semester II',
      'user_img' => null,
    ];

    $this->data['mentor_data'] = [
      'name' => 'Will Smith',
      'short_name' => 'WS',
      'phone' => '9078655432',
      'email' => 'willsmith@gmail.com',
      'role' => 'Asst. Professor',
      'image' => null,
    ];

    $this->data['mentorship_sessions'] = 
    [
      [
        'title' => 'Session 2',
        'date' => '15/07/2025',
        'agenda' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
        'solution' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. It has survived...'
      ],
      [
        'title' => 'Session 1',
        'date' => '25/10/2024',
        'agenda' => 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.',
        'solution' => 'Lorem Ipsum is simply dummy text. It has survived...',
        'rating' => '4'
      ]
    ];
    return view(theme_student.'.mentormetorship_logs.index', $this->data);
  }

  public function rating(Request $request) 
  {
    $returnHTML = view(theme_student.'.mentormetorship_logs.rating')->render();
    return response()->json(['success' => true, 'html' => $returnHTML]);
  }

  public function reason(Request $request) 
  {
    $returnHTML = view(theme_student.'.mentormetorship_logs.reason')->render();
    return response()->json(['success' => true, 'html' => $returnHTML]);
  }
}