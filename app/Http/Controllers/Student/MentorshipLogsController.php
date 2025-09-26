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
use App\Models\MentorDiractory;
use App\Models\MentorDiractoryRating;
use App\Models\MentorAssign;
use App\Models\MentorChangeApplication;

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
        
        $this->data['mentor'] = User::join('adm_tran_mentor_assign as ma', 'ma.teacher__id','users.id')
                                ->join('roles as r','r.id','=','users.role')
                                ->join('adm_trn_client_role as cr','cr.spatie_unique_name','=','r.name')
                                ->where('ma.student_id', Auth::user()->id)
                                ->where('ma.is_active', 'y')
                                ->where('ma.client_id', Auth::user()->client_id)
                                ->select(['users.*',
                                        'cr.role_name'])
                                ->first();
                                    
        if ($this->data['mentor']) {
            $this->data['mentor_data'] = [
                'name'       => $this->data['mentor']->full_name,
                'short_name' => collect(explode(' ', $this->data['mentor']->full_name))
                                    ->filter()
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join(''),
                'dob'        => $this->data['mentor']->dob,
                'phone'      => $this->data['mentor']->mobile,
                'email'      => $this->data['mentor']->email,
                'department' => $this->data['mentor']->program_name ?? '',
                'semester'   => $this->data['mentor']->semester_name ?? '',
                'user_img'   => $this->data['mentor']->user_img,
                'role'       => $this->data['mentor']->role_name,
            ];
        } else {
            $this->data['mentor_data'] = null; 
        }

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
            ->orderBy('r.date')
            ->get();

        $this->data['mentorship_sessions'] = $completed_sessions->map(function ($row, $index) {
            $dir = MentorDiractory::where('routine_id', $row->routine_id)
                ->where('student_id', Auth::id())
                ->where('teacher_id', $row->user_id)
                ->where('client_id', Auth::user()->client_id)
                ->first();
            if (!$dir) {
                return null;
            }

            $rating = MentorDiractoryRating::where('mentor_diractory_id', $dir->mentor_diractory_id)
                ->where('student_id', Auth::id())
                ->where('client_id', Auth::user()->client_id)
                ->value('number_of_rating'); 

            return [
                'mentor_diractory_id' => $dir->mentor_diractory_id,
                'routine_id' => $row->routine_id,
                'teacher_id' => $row->user_id,
                'title' => 'Meeting ' . ($index + 1),
                'date'     => Carbon::parse($row->date)->format('d-M-Y'),
                'agenda'   => $dir->agenda_desc ?? 'No agenda recorded',
                'solution' => $dir->notes ?? 'No notes recorded',
                'rating'   => $rating, 
            ];
        })
        ->filter() 
        ->values();

        $mentorship_sessions_timeline = $completed_sessions->map(function ($row, $index) {
            $dir = MentorDiractory::where('routine_id', $row->routine_id)
                ->where('student_id', Auth::id())
                ->where('teacher_id', $row->user_id)
                ->where('client_id', Auth::user()->client_id)
                ->first();
            
            if (!$dir) {
                return null;
            }

            $rating = MentorDiractoryRating::where('mentor_diractory_id', $dir->mentor_diractory_id)
                ->where('student_id', Auth::id())
                ->where('client_id', Auth::user()->client_id)
                ->value('number_of_rating');

            $sessionDate = Carbon::parse($row->date);
            
            return [
                'type' => 'session',
                'mentor_diractory_id' => $dir->mentor_diractory_id,
                'routine_id' => $row->routine_id,
                'teacher_id' => $row->user_id,
                'title' => 'Meeting ' . ($index + 1),
                'date' => $sessionDate->format('d-M-Y'),
                'datetime' => $sessionDate,
                'sort_timestamp' => $sessionDate->timestamp,
                'agenda' => $dir->agenda_desc ?? 'No agenda recorded',
                'solution' => $dir->notes ?? 'No notes recorded',
                'rating' => $rating,
            ];
        })
        ->filter()
        ->values();

        $all_mentor_assignments = MentorAssign::from('adm_tran_mentor_assign as ma')
            ->join('users as u', 'u.id', 'ma.teacher__id')
            ->where('ma.student_id', Auth::id())
            ->where('ma.client_id', Auth::user()->client_id)
            ->select([
                'ma.start_date',
                'ma.end_date',
                'ma.is_active',
                'ma.change_mentor_request',
                'u.full_name as mentor_name',
                'u.user_img as user_img',
                'ma.teacher__id as mentor_id',
                'ma.created_at'
            ])
            ->orderBy('ma.start_date')
            ->get();

        $mentor_change_items = collect();

        for ($i = 0; $i < count($all_mentor_assignments) - 1; $i++) {
            $current = $all_mentor_assignments[$i];
            $next = $all_mentor_assignments[$i + 1];
            
            if ($current->end_date && $current->change_mentor_request === 'c') {
                $changeDate = Carbon::parse($current->end_date);
                
                $mentor_change_items->push([
                    'type' => 'mentor_change',
                    'title' => 'Mentor Changed',
                    'date' => $changeDate->format('d-M-Y'),
                    'datetime' => $changeDate,
                    'sort_timestamp' => $changeDate->timestamp,
                    'old_mentor_name' => $current->mentor_name,
                    'new_mentor_name' => $next->mentor_name,
                    'short_old_name' => collect(explode(' ', $current->mentor_name))
                                    ->filter() 
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join(''),
                    'short_new_name' => collect(explode(' ', $next->mentor_name))
                                    ->filter() 
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join(''),
                    'old_mentor_img' => $current->user_img,
                    'new_mentor_img' => $next->user_img,
                    'old_mentor_id' => $current->mentor_id,
                    'new_mentor_id' => $next->mentor_id,
                ]);
            }
        }

        if ($mentor_change_items->isEmpty()) {
            $mentor_changes_direct = MentorAssign::from('adm_tran_mentor_assign as ma1')
                ->join('users as old_mentor', 'old_mentor.id', 'ma1.teacher__id')
                ->where('ma1.student_id', Auth::id())
                ->where('ma1.client_id', Auth::user()->client_id)
                ->where('ma1.is_active', 'n')
                ->where('ma1.change_mentor_request', 'c')
                ->select([
                    'ma1.end_date as change_date',
                    'ma1.start_date as old_mentor_start_date',
                    'old_mentor.full_name as old_mentor_name',
                    'old_mentor.user_img as old_mentor_img',
                    'ma1.teacher__id as old_mentor_id',
                ])
                ->orderBy('ma1.end_date')
                ->get();

            $mentor_change_items = $mentor_changes_direct->map(function($change) {
                $new_mentor = MentorAssign::from('adm_tran_mentor_assign as ma')
                    ->join('users as u', 'u.id', 'ma.teacher__id')
                    ->where('ma.student_id', Auth::id())
                    ->where('ma.client_id', Auth::user()->client_id)
                    ->where('ma.start_date', '>=', $change->change_date)
                    ->whereNotIn('ma.teacher__id', [$change->old_mentor_id])
                    ->orderBy('ma.start_date')
                    ->select([
                        'u.full_name as new_mentor_name',
                        'u.user_img as new_mentor_img',
                        'ma.teacher__id as new_mentor_id'
                    ])
                    ->first();

                if (!$new_mentor) {
                    $new_mentor = MentorAssign::from('adm_tran_mentor_assign as ma')
                        ->join('users as u', 'u.id', 'ma.teacher__id')
                        ->where('ma.student_id', Auth::id())
                        ->where('ma.client_id', Auth::user()->client_id)
                        ->where('ma.is_active', 'y')
                        ->whereNotIn('ma.teacher__id', [$change->old_mentor_id])
                        ->select([
                            'u.full_name as new_mentor_name',
                            'u.user_img as new_mentor_img',
                            'ma.teacher__id as new_mentor_id'
                        ])
                        ->first();
                }

                $changeDate = Carbon::parse($change->change_date);
                
                return [
                    'type' => 'mentor_change',
                    'title' => 'Mentor Changed',
                    'date' => $changeDate->format('d-M-Y'),
                    'datetime' => $changeDate,
                    'sort_timestamp' => $changeDate->timestamp,
                    'old_mentor_name' => $change->old_mentor_name,
                    'new_mentor_name' => $new_mentor ? $new_mentor->new_mentor_name : 'Not Assigned',
                    'short_old_name' => collect(explode(' ', $change->old_mentor_name))
                                    ->filter() 
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join(''),
                    'short_new_name' => $new_mentor ? collect(explode(' ', $new_mentor->new_mentor_name))
                                    ->filter() 
                                    ->map(fn($part) => strtoupper(mb_substr($part, 0, 1)))
                                    ->join('') : 'NA',
                    'old_mentor_img' => $change->old_mentor_img,
                    'new_mentor_img' => $new_mentor ? $new_mentor->new_mentor_img : null,
                    'old_mentor_id' => $change->old_mentor_id,
                    'new_mentor_id' => $new_mentor ? $new_mentor->new_mentor_id : null,
                ];
            });
        }

        $timeline_items = $mentorship_sessions_timeline->concat($mentor_change_items)
            ->sortByDesc('sort_timestamp')
            ->values();

        $hasPendingRequest = MentorChangeApplication::where('created_by', Auth::user()->id)
            ->where('is_active', 'y')
            ->where('change_mentor_request', 'a') 
            ->exists();

        $this->data['mentorship_timeline'] = $timeline_items;
        $this->data['hasPendingRequest'] = $hasPendingRequest;
        
        return view(theme_student.'.mentormetorship_logs.index', $this->data);
    }

    public function rating(Request $request) 
    {
        $mentor_diractory_id = $request->get('mentor_diractory_id'); 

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
            $mentor_assign = MentorAssign::from('adm_tran_mentor_assign')
                ->where('student_id', Auth::user()->id)
                ->where('is_active', 'y')
                ->select('mentor_assign_id')->first();

            $mentor_assign_id = $mentor_assign ? $mentor_assign->mentor_assign_id : null;

                MentorChangeApplication::where('student_id', Auth::user()->id)
                ->where('is_active', 'y')
                ->insert([
                    'mentor_assign_id' => $mentor_assign_id,
                    'change_mentor_reason' => $reason,
                    'change_mentor_request' => 'a',
                    'created_by' => Auth::user()->id,
                ]);

            MentorAssign::from('adm_tran_mentor_assign')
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

    public function mentor_request(Request $request) 
    {
      DB::beginTransaction();
      try {
            MentorChangeApplication::where('student_id', Auth::user()->id)
              ->where('is_active', 'y')
              ->insert([
                  'change_mentor_request' => 'a',
                  'created_by' => Auth::user()->id,
              ]);
          

          ActivityLog::create_activity_log(
              'update',
              'Request Mentor',
              "Student mentor request sent"
          );

          DB::commit();
          return redirect()->back()->with('success', 'Mentor requested successfully');
     
        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 500);
        }
      
    
    }
}