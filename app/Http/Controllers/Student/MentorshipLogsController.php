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
    // $this->data['student_profile_data'] = 
    // [
    //   'full_name' => 'John Doe',
    //   'short_name' => 'JD',
    //   'dob' => '05-Dec-2005',
    //   'phone' => '9007263541',
    //   'email' => 'johndoe@stuarivoo.com',
    //   'department' => 'Electronics & Communication',
    //   'semester' => 'Semester II',
    //   'user_img' => null,
    // ];

    $this->data['mentor'] = User::join('adm_tran_mentor_assign as ma', 'ma.teacher__id','users.id')
                                      ->where('ma.student_id',Auth::user()->id)
                                      ->where('ma.is_active','y')
                                      ->where('ma.client_id',Auth::user()->client_id)
                                      ->select([
                                        'users.*',
                                    ])
                                    ->firstOrFail();
    $this->data['mentor_data'] =
    [
      'name' => $this->data['mentor']->full_name,
      'short_name' => collect(explode(' ', $this->data['mentor']->full_name))
                      ->filter() 
                      ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                      ->join(''),
      'dob' => $this->data['mentor']->dob,
      'phone' => $this->data['mentor']->mobile,
      'email' => $this->data['mentor']->email,
      'department' => $this->data['mentor']->program_name,
      'semester' => $this->data['mentor']->semester_name,
      'user_img' => $this->data['mentor']->user_img,
      'role' => 'Teacher',
    ];

    $this->data['student'] = User::join('adm_tran_program_student as ps', function($join) {
      $join->on('ps.user_id', '=', 'users.id')
           ->where('ps.is_active', 'y');
    })
    ->join('adm_mst_university_program as up','up.university_program_id','=','ps.university_program_id')
    ->leftJoin('adm_mst_program as p','ps.program_id','=','p.program_id')
    ->where('users.id', Auth::user()->id)
    ->where('users.client_id', Auth::user()->client_id) 
    ->select([
        'users.*',
        'up.name as program_name',
        'p.name as semester_name'
    ])
    ->firstOrFail();

    $this->data['student_profile_data'] =
    [
      'full_name' => $this->data['student']->full_name,
      'short_name' => collect(explode(' ', $this->data['student']->full_name))
      ->filter() 
      ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
      ->join(''),
      'dob' => $this->data['student']->dob,
      'phone' => $this->data['student']->mobile,
      'email' => $this->data['student']->email,
      'department' => $this->data['student']->program_name,
      'semester' => $this->data['student']->semester_name,
      'user_img' => $this->data['student']->user_img,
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
    if ($request->isMethod('post')) {
      $request->validate([
        'change_mentor_reason' => 'required'
    ]);

      DB::beginTransaction();
      try {
          $reason = $request->change_mentor_reason;
          $mentor_assign = DB::table('adm_tran_mentor_assign')
            ->where('student_id', Auth::user()->id)
            ->where('is_active', 'y')
            ->select('mentor_assign_id')->first();

          $mentor_assign_id = $mentor_assign ? $mentor_assign->mentor_assign_id : null;

            DB::table('adm_tran_mentor_change_application')
              ->where('student_id', Auth::user()->id)
              ->where('is_active', 'y')
              ->insert([
                  'mentor_assign_id' => $mentor_assign_id,
                  'change_mentor_reason' => $reason,
                  'change_mentor_request' => 'a',
                  'created_by' => Auth::user()->id,
              ]);

          DB::table('adm_tran_mentor_assign')
              ->where('student_id', Auth::user()->id)
              ->where('is_active', 'y')
              ->update([
                  'end_date'  => now(),
                  'change_mentor_reason' => $reason,
                  'change_mentor_request' => 'a',
                  'updated_at'=> now(),
                  'updated_by'=> Auth::id()
              ]);
          

          ActivityLog::create_activity_log(
              'update',
              'Change Mentor',
              "Student mentor change request sent"
          );

          DB::commit();
          return \Response::json([
            'status'       => 'true',
            'redirect_url' => route('student.mentorship.index'),
            'success'      => trans('Mentor change request submitted successfully', [
                'module'          => 'Mentor',
                'success_details' => trans('flash.CreatedSuccessfully', [
                    'title' => 'Mentor Change Request'
                ])
            ])
        ]);      
        } catch (\Exception $e) {
            //dd($e);
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
      
    }else{
      $returnHTML = view(theme_student.'.mentormetorship_logs.reason')->render();
      return response()->json([
        'html' => $returnHTML,
        'action' => route('student.mentorship.reason')
      ]);
    }
  }
}