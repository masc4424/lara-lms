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
use App\RoutineHeaderModel;
use App\MentorDiractoryRatingModel;
use App\Models\ActivityLog;

use Illuminate\Support\Facades\Log;

class MentorshipLogsController extends Controller
{
  public function index(Request $request)
  { 
    $this->data['mentor'] = User::join('adm_tran_mentor_assign as ma', 'ma.teacher__id','users.id')
                                      ->where('ma.student_id',Auth::user()->id)
                                      ->where('ma.is_active','y')
                                      ->where('ma.client_id',Auth::user()->client_id)
                                      ->select([
                                        'users.*',
                                    ])
                                    ->first();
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
    
    $completed_sessions = RoutineHeaderModel::join('adm_tran_mentor_assign as ma','ma.teacher__id','adm_tran_routine_header.user_id')
    ->join('adm_tran_routine as r','r.routine_header_id','adm_tran_routine_header.routine_header_id')
    ->where('ma.student_id', Auth::id())
    ->where('ma.client_id', Auth::user()->client_id)
    ->where('adm_tran_routine_header.routine_categories', 'Mentor Session')
    ->select([
        'adm_tran_routine_header.routine_header_id',
        'adm_tran_routine_header.start_date as header_start_date',
        'adm_tran_routine_header.user_id',
        'r.routine_id',
        'r.date as date',
        'r.end_time'
    ])
    ->groupBy('r.routine_id')
    
    ->get();

    $this->data['mentorship_sessions'] = $completed_sessions->map(function ($row) {
    $dir = DB::table('adm_tran_mentor_diractory')
        ->where('routine_id', $row->routine_id)
        ->where('student_id', Auth::id())
        ->where('teacher_id', $row->user_id)
        ->where('client_id', Auth::user()->client_id)
        ->first();
    if (!$dir) {
        return null;
    }

    $rating = DB::table('adm_tran_mentor_diractory_rating')
        ->where('mentor_diractory_id', $dir->mentor_diractory_id)
        ->where('student_id', Auth::id())
        ->where('client_id', Auth::user()->client_id)
        ->value('number_of_rating'); 

    return [
      'mentor_diractory_id' => $dir->mentor_diractory_id,
      'routine_id' => $row->routine_id,
      'teacher_id' => $row->user_id,
      'title'    => 'Mentorship Session on ' . Carbon::parse($row->date)->format('d-M-Y'),
      'date'     => Carbon::parse($row->date)->format('d-M-Y'),
      'agenda'   => $dir->agenda_desc ?? 'No agenda recorded',
      'solution' => $dir->notes ?? 'No notes recorded',
      'rating'   => $rating, // ✅ added rating
  ];
})


->filter() 
->values();
    
    return view(theme_student.'.mentormetorship_logs.index', $this->data);
  }

  public function rating(Request $request) 
{
    $mentor_diractory_id = $request->get('mentor_diractory_id'); // 👈 capture from AJAX call

    $returnHTML = view(theme_student.'.mentormetorship_logs.rating', [
        'mentor_diractory_id' => $mentor_diractory_id
    ])->render();

    return response()->json(['success' => true, 'html' => $returnHTML]);
}


  public function storeRating(Request $request)
  {
      $request->validate([
          'number_of_rating' => 'required',
      ]);

      MentorDiractoryRatingModel::create([
          'mentor_diractory_id' => $request->mentor_diractory_id,
          'reason_esc'          => $request->reason_esc,
          'number_of_rating'    => $request->number_of_rating,
          'student_id'          => Auth::id(),
          'client_id'           => Auth::user()->client_id,
          'is_active'           => 'y',
          'created_by'          => Auth::id(),
      ]);

      return redirect()->back()->with('success', 'Session rated successfully.');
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