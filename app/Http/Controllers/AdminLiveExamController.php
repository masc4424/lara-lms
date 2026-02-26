<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Gate;

use Auth;
use Session;
use DB;
use DataTables;

use App\User;

use App\ProgramModel;
use App\Course;
use App\ProgramCourseModel;
use App\Terms;

use App\ExaminationModel;
use App\QuestionModel;
use App\AssignExamTeacherStudentModel;
use App\AssignExamTeacherStudentMarksModel;
use App\StudentExaminationModel;
use App\ExaminationResultDetailsModel;

use App\Models\ActivityLog;
use App\OMPExaminationModel;
use App\OMPDetailsModel;

use Carbon\Carbon;


class AdminLiveExamController extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


    // public function indexLiveExam(Request $request)
    // {
    //     $rawSlots = DB::select("
    //       SELECT 
    //       es.exam_slot_id,
    //       es.name AS slot_name,
    //       es.instruction_page_duration,
    //       es.ans_sheet_upload_duration,
    //       es.exam_start_at,
    //       es.exam_end_at,
    //       esi.exam_slot_invigilator_id,
    //       esi.user_id AS invigilator_user_id,
    //       u.full_name AS invigilator_full_name,
    //       u.fname AS invigilator_first_name,
    //       u.lname AS invigilator_last_name,
    //       COUNT(esis.assign_exam_student_id) AS total_students
    //       FROM 
    //           adm_tran_exam_slot AS es
    //       JOIN 
    //           adm_tran_exam_slot_invigilator AS esi 
    //           ON esi.exam_slot_id = es.exam_slot_id 
    //           AND esi.is_active = 'y'
              
    //       JOIN 
    //           users AS u 
    //           ON u.id = esi.user_id 
    //       JOIN 
    //           adm_tran_exam_slot_invigilator_student AS esis 
    //           ON esis.exam_slot_invigilator_id = esi.exam_slot_invigilator_id 
    //           AND esis.is_active = 'y'
    //       WHERE 
    //           es.is_active = 'y'
             
              
    //       GROUP BY 
    //           esi.exam_slot_invigilator_id
    //   ",
    //           );

    //   $slots = collect($rawSlots);
    //   // dd($slots);
    //   if ($request->ajax()) {
    //     $invigilatorId = $request->invigilator_id;

    //     $rawExaminations = DB::select("
    //       SELECT
    //           ec.examination_configuration_id,
    //           adm_tran_examination.examination_id,
    //           adm_tran_examination.name,
    //           adm_tran_examination.exam_slot_id,
    //           elps.start_time AS schedule,
    //           CASE 
    //               WHEN t_s_status._status = 'n' THEN 'n'
    //               WHEN t_s_status._status = 'c' THEN 'c'
    //               ELSE 'p'
    //           END AS is_active,
    //           elps.examination_lesson_plan_schedule_id,
    //           elps.end_time AS schedule_end,
    //           ec.total_marks AS marks,
    //           COUNT(sis.exam_slot_invigilator_student_id) AS no_of_students,
    //           slot_invili.exam_slot_invigilator_id,
    //           IFNULL(ec.duration, TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) AS duration,
    //           IFNULL(escalation_count.count, 0) AS escalationRuploadcount
    //       FROM adm_tran_examination
    //       JOIN adm_mst_examination_configuration AS ec
    //           ON ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
    //       JOIN adm_tran_exam_slot AS slot
    //           ON slot.exam_slot_id = adm_tran_examination.exam_slot_id
    //       JOIN adm_tran_exam_slot_invigilator AS slot_invili
    //           ON slot_invili.exam_slot_id = slot.exam_slot_id
    //       JOIN adm_tran_exam_slot_invigilator_student AS sis
    //           ON sis.exam_slot_invigilator_id = slot_invili.exam_slot_invigilator_id
    //       JOIN adm_tran_assign_exam_student AS aes
    //         ON
    //             aes.assign_exam_student_id = sis.assign_exam_student_id
    //             AND adm_tran_examination.examination_id = aes.examination_id
    //       LEFT JOIN (
    //           SELECT
    //               tc_al.examination_id,
    //               GROUP_CONCAT(DISTINCT paper_checking_status SEPARATOR ', ') AS _status
    //           FROM adm_tran_assign_exam_teacher_student AS tc_al
    //           GROUP BY tc_al.examination_id
    //       ) AS t_s_status
    //           ON t_s_status.examination_id = adm_tran_examination.examination_id
    //       JOIN adm_tran_examination_lesson_plan_schedule AS elps
    //           ON elps.examination_id = adm_tran_examination.examination_id
    //       LEFT JOIN (
    //           SELECT 
    //               examination_id,
    //               SUM(
    //                   CASE 
    //                       WHEN is_excalate = 'y' OR is_apply_for_reupload_answersheet = 'y' 
    //                       THEN 1 ELSE 0 
    //                   END
    //               ) AS count
    //           FROM adm_tran_assign_exam_student 
    //           GROUP BY examination_id
    //       ) AS escalation_count
    //           ON escalation_count.examination_id = adm_tran_examination.examination_id
    //       WHERE adm_tran_examination.exam_type = 'e'
    //         AND slot_invili.exam_slot_invigilator_id = ?
    //       GROUP BY adm_tran_examination.examination_id, slot_invili.exam_slot_invigilator_id
    //   ", [$invigilatorId]);

    //     $examinations = collect($rawExaminations);
        


    //     if($request->exam_name) {
    //         $search = strtolower($request->exam_name);
    //         $examinations = $examinations->filter(function($item) use ($search) {
    //             return str_contains(strtolower($item->name), $search);
    //         });
    //     }

    //     if($request->status) {
    //         $examinations = $examinations->filter(function($item) use ($request) {
    //             return $item->is_active === $request->status;
    //         });
    //     }

    //     if ($request->sort_by) {
    //     if ($request->sort_by == 'date_asc') {
    //         $examinations = $examinations->sortBy('schedule'); 
    //     } elseif ($request->sort_by == 'date_dsc') {
    //         $examinations = $examinations->sortByDesc('schedule'); 
    //     } else {
    //         $examinations = $examinations->sortByDesc('schedule'); 
    //     }
    //     } else {
    //     $examinations = $examinations->sortByDesc('schedule') 
    //         ->sortByDesc('examination_id'); 
    //     }
        
    //     return DataTables::of($examinations)
    //     ->addIndexColumn()
    //     ->addColumn('schedule', function($row){
    //         $startTime = \Carbon\Carbon::parse($row->schedule)->format('M d, Y H:i');
    //         $endTime = \Carbon\Carbon::parse($row->schedule_end)->format('M d, Y H:i');
            
    //         return '<div class=""><strong>Start:</strong> ' . $startTime . '</div><div class=""><strong>End:</strong> ' . $endTime . '</div>';
    //     })

    //     ->addColumn('action', function($row){
    //         $btn = '';
            
    //         $currentTime = now();
            
    //         $startTime = \Carbon\Carbon::parse($row->schedule);
    //         $endTime = \Carbon\Carbon::parse($row->schedule_end);
            
    //         $isExamActive = $currentTime->between($startTime, $endTime);
    //         if (permissionCheck(['teacher_examinaton_list_checknow_button','All Permission'])) {
    //                 $btn .= '<a href="'.route('checkIndividualPaper.live',[ 'exam_type' => 'e',
    //                       'id' => $row->examination_id,
    //                       'slot_invigilator_id' => $row->exam_slot_invigilator_id]).'" class="avatar-initial bg-label-primary rounded right-button p-2">
    //                     <i class="ti ti-arrow-narrow-right ti-md"></i>
    //                 </a>';
                    
                    
    //             }
    //         return $btn;
    //     })
    //     ->rawColumns(['duration','marks','action','schedule'])
    //     ->make(true);
    //     } 
    //     else 
    //     { 
    //     $this->data['slots'] = $slots;
    //     $this->data['courses'] = Course::all();
    //     return view(theme_admin.'.live_exam_admin.index_live_exam',$this->data);
    //     }  
    // }

    public function indexLiveExam(Request $request)
    {
        // Handle tab filtering for slots
        if ($request->has('tab_filter') && $request->ajax() && !$request->has('invigilator_id')) {
            $tabFilter = $request->tab_filter;
            $currentDate = now()->format('Y-m-d');
            
            $rawSlots = DB::select("
            SELECT 
            es.exam_slot_id,
            es.name AS slot_name,
            es.instruction_page_duration,
            es.ans_sheet_upload_duration,
            es.exam_start_at,
            es.exam_end_at,
            esi.exam_slot_invigilator_id,
            esi.user_id AS invigilator_user_id,
            u.full_name AS invigilator_full_name,
            u.fname AS invigilator_first_name,
            u.lname AS invigilator_last_name,
            u.email AS invigilator_email,
            COUNT(esis.assign_exam_student_id) AS total_students
            FROM 
                adm_tran_exam_slot AS es
            JOIN 
                adm_tran_exam_slot_invigilator AS esi 
                ON esi.exam_slot_id = es.exam_slot_id 
                AND esi.is_active = 'y'
                
            JOIN 
                users AS u 
                ON u.id = esi.user_id 
            JOIN 
                adm_tran_exam_slot_invigilator_student AS esis 
                ON esis.exam_slot_invigilator_id = esi.exam_slot_invigilator_id 
                AND esis.is_active = 'y'
            WHERE 
                es.is_active = 'y'
                " . $this->getTabFilterCondition($tabFilter) . "
                
            GROUP BY 
                esi.exam_slot_invigilator_id
            ORDER BY es.exam_start_at ASC
            ");

            $slots = collect($rawSlots);
            
            // Check if there are no slots
            if ($slots->isEmpty()) {
                return response()->json([
                    'html' => '',
                    'hasData' => false,
                    'message' => $this->getNoDataMessage($tabFilter)
                ]);
            }
            
            $html = '';
            foreach($slots as $key => $slot) {
                try {
                    $html .= view(theme_admin.'.live_exam_admin.exam_slot_list', [
                        'slot' => $slot,
                        'key' => $key,
                        'tabFilter' => $tabFilter
                    ])->render();
                } catch (\Throwable $e) {
                    \Log::error("Blade rendering error for slot {$key}: " . $e->getMessage());
                    $html .= "<div class='alert alert-danger'>Error loading slot: {$e->getMessage()}</div>";
                }
            }
            
            return response()->json([
                'html' => $html,
                'hasData' => true
            ]);
        }

        // Original slot query for initial load
        $rawSlots = DB::select("
        SELECT 
        es.exam_slot_id,
        es.name AS slot_name,
        es.instruction_page_duration,
        es.ans_sheet_upload_duration,
        es.exam_start_at,
        es.exam_end_at,
        esi.exam_slot_invigilator_id,
        esi.user_id AS invigilator_user_id,
        u.full_name AS invigilator_full_name,
        u.fname AS invigilator_first_name,
        u.lname AS invigilator_last_name,
        u.email AS invigilator_email,
        COUNT(esis.assign_exam_student_id) AS total_students
        FROM 
            adm_tran_exam_slot AS es
        JOIN 
            adm_tran_exam_slot_invigilator AS esi 
            ON esi.exam_slot_id = es.exam_slot_id 
            AND esi.is_active = 'y'
            
        JOIN 
            users AS u 
            ON u.id = esi.user_id 
        JOIN 
            adm_tran_exam_slot_invigilator_student AS esis 
            ON esis.exam_slot_invigilator_id = esi.exam_slot_invigilator_id 
            AND esis.is_active = 'y'
        WHERE 
            es.is_active = 'y'
            AND DATE(es.exam_start_at) = CURDATE()
            
        GROUP BY 
            esi.exam_slot_invigilator_id
        ORDER BY es.exam_start_at ASC
        ");

        $slots = collect($rawSlots);

        // Handle DataTable AJAX for examinations
        if ($request->ajax() && $request->has('invigilator_id')) {
            $invigilatorId = $request->invigilator_id;

            $rawExaminations = DB::select("
            SELECT
                ec.examination_configuration_id,
                adm_tran_examination.examination_id,
                adm_tran_examination.name,
                adm_tran_examination.exam_slot_id,
                elps.start_time AS schedule,
                CASE 
                    WHEN t_s_status._status = 'n' THEN 'n'
                    WHEN t_s_status._status = 'c' THEN 'c'
                    ELSE 'p'
                END AS is_active,
                elps.examination_lesson_plan_schedule_id,
                elps.end_time AS schedule_end,
                ec.total_marks AS marks,
                COUNT(sis.exam_slot_invigilator_student_id) AS no_of_students,
                slot_invili.exam_slot_invigilator_id,
                IFNULL(ec.duration, TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) AS duration,
                IFNULL(escalation_count.count, 0) AS escalationRuploadcount
            FROM adm_tran_examination
            JOIN adm_mst_examination_configuration AS ec
                ON ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
            JOIN adm_tran_exam_slot AS slot
                ON slot.exam_slot_id = adm_tran_examination.exam_slot_id
            JOIN adm_tran_exam_slot_invigilator AS slot_invili
                ON slot_invili.exam_slot_id = slot.exam_slot_id
            JOIN adm_tran_exam_slot_invigilator_student AS sis
                ON sis.exam_slot_invigilator_id = slot_invili.exam_slot_invigilator_id
            JOIN adm_tran_assign_exam_student AS aes
                ON
                    aes.assign_exam_student_id = sis.assign_exam_student_id
                    AND adm_tran_examination.examination_id = aes.examination_id
            LEFT JOIN (
                SELECT
                    tc_al.examination_id,
                    GROUP_CONCAT(DISTINCT paper_checking_status SEPARATOR ', ') AS _status
                FROM adm_tran_assign_exam_teacher_student AS tc_al
                GROUP BY tc_al.examination_id
            ) AS t_s_status
                ON t_s_status.examination_id = adm_tran_examination.examination_id
            JOIN adm_tran_examination_lesson_plan_schedule AS elps
                ON elps.examination_id = adm_tran_examination.examination_id
            LEFT JOIN (
                SELECT 
                    examination_id,
                    SUM(
                        CASE 
                            WHEN is_excalate = 'y' OR is_apply_for_reupload_answersheet = 'y' 
                            THEN 1 ELSE 0 
                        END
                    ) AS count
                FROM adm_tran_assign_exam_student 
                GROUP BY examination_id
            ) AS escalation_count
                ON escalation_count.examination_id = adm_tran_examination.examination_id
            WHERE adm_tran_examination.exam_type = 'e'
                AND slot_invili.exam_slot_invigilator_id = ?
            GROUP BY adm_tran_examination.examination_id, slot_invili.exam_slot_invigilator_id
        ", [$invigilatorId]);

            $examinations = collect($rawExaminations);

            // Add exam timing status using Carbon
            $currentTime = \Carbon\Carbon::now();
            $examinations = $examinations->map(function ($exam) use ($currentTime) {
                $startTime = \Carbon\Carbon::parse($exam->schedule);
                $endTime = \Carbon\Carbon::parse($exam->schedule_end);
                
                if ($currentTime->lt($startTime)) {
                    $exam->exam_timing_status = 'upcoming';
                } elseif ($currentTime->between($startTime, $endTime)) {
                    $exam->exam_timing_status = 'running';
                } elseif ($currentTime->gt($endTime)) {
                    $exam->exam_timing_status = 'ended';
                } else {
                    $exam->exam_timing_status = 'unknown';
                }
                
                return $exam;
            });

            if($request->exam_name) {
                $search = strtolower($request->exam_name);
                $examinations = $examinations->filter(function($item) use ($search) {
                    return str_contains(strtolower($item->name), $search);
                });
            }

            if($request->status) {
                $examinations = $examinations->filter(function($item) use ($request) {
                    return $item->is_active === $request->status;
                });
            }

            if ($request->sort_by) {
                if ($request->sort_by == 'date_asc') {
                    $examinations = $examinations->sortBy('schedule'); 
                } elseif ($request->sort_by == 'date_dsc') {
                    $examinations = $examinations->sortByDesc('schedule'); 
                } else {
                    $examinations = $examinations->sortByDesc('schedule'); 
                }
            } else {
                $examinations = $examinations->sortByDesc('schedule') 
                    ->sortByDesc('examination_id'); 
            }
            
            return DataTables::of($examinations)
            ->addIndexColumn()
            ->addColumn('schedule', function($row){
                $startTime = \Carbon\Carbon::parse($row->schedule)->format('M d, Y H:i');
                $endTime = \Carbon\Carbon::parse($row->schedule_end)->format('M d, Y H:i');
                
                return '<div class=""><strong>Start:</strong> ' . $startTime . '</div><div class=""><strong>End:</strong> ' . $endTime . '</div>';
            })
            ->addColumn('action', function($row){
                $btn = '';
                
                $currentTime = now();
                
                $startTime = \Carbon\Carbon::parse($row->schedule);
                $endTime = \Carbon\Carbon::parse($row->schedule_end);
                
                $isExamActive = $currentTime->between($startTime, $endTime);
                if (permissionCheck(['teacher_examinaton_list_checknow_button','All Permission'])) {
                        $btn .= '<a href="'.route('checkIndividualPaper.live',[ 'exam_type' => 'e',
                            'id' => $row->examination_id,
                            'slot_invigilator_id' => $row->exam_slot_invigilator_id]).'" class="avatar-initial bg-label-primary rounded right-button p-2">
                            <i class="ti ti-arrow-narrow-right ti-md"></i>
                        </a>';
                }
                return $btn;
            })
            ->rawColumns(['duration','marks','action','schedule'])
            ->make(true);
        } 
        else 
        { 
            $this->data['slots'] = $slots;
            $this->data['courses'] = Course::all();
            return view(theme_admin.'.live_exam_admin.index_live_exam',$this->data);
        }  
    }

    private function getTabFilterCondition($tabFilter)
    {
        $now = now();
        $startOfDay = $now->copy()->startOfDay()->format('Y-m-d H:i:s');
        $endOfDay = $now->copy()->endOfDay()->format('Y-m-d H:i:s');

        switch($tabFilter) {
            case 'today':
                return " AND (
                    (es.exam_start_at BETWEEN '{$startOfDay}' AND '{$endOfDay}')
                    OR (es.exam_end_at BETWEEN '{$startOfDay}' AND '{$endOfDay}')
                    OR (es.exam_start_at < '{$startOfDay}' AND es.exam_end_at > '{$endOfDay}')
                )";

            case 'upcoming':
                // Exams starting after now
                return " AND es.exam_start_at > '{$now->format('Y-m-d H:i:s')}'";

            case 'completed':
                // Exams that already ended
                return " AND es.exam_end_at < '{$now->format('Y-m-d H:i:s')}'";

            default:
                return " AND es.exam_start_at BETWEEN '{$startOfDay}' AND '{$endOfDay}'";
        }
    }

    private function getNoDataMessage($tabFilter)
    {
        $messages = [
            'today' => 'No exam slots scheduled for today.',
            'upcoming' => 'No upcoming exam slots found.',
            'completed' => 'No completed exam slots found.',
            'all' => 'No exam slots found.'
        ];
        
        return $messages[$tabFilter] ?? 'No exam slots found.';
    }

    public function studentSummary(Request $request,$id)
  {


    if ($request->ajax()) {
      try
      {
        sleep(1);
    $examinations = DB::select("
        SELECT 
        t1.*,
        CONCAT(SUM(rd.weightage),'/',t1.total_marks) as marks
        FROM 
        (
          SELECT
        tc_al.assign_exam_teacher_student_id
        ,tc_al.assign_exam_student_id
        ,CONCAT(u.fname,' ',if(u.mname,CONCAT(u.mname,' '),''),u.lname) as name
          ,u.email
          ,tc_al.paper_checking_status as is_active
          ,'-' as ranking
          ,t_s_status.marks as total_marks
          ,aes.end_at    
      FROM
          adm_tran_assign_exam_teacher_student AS tc_al
          JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = tc_al.assign_exam_student_id
          JOIN users as u on u.id = aes.student_id
      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              adm_tran_examination.start_time AS SCHEDULE,
              -- ec.total_marks AS marks,
              SUM(ec.total_marks) AS marks,
              SUM(ec.duration) AS duration
          FROM
              `adm_tran_examination`
          JOIN adm_mst_examination_configuration AS ec
          ON
              ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
          JOIN adm_mst_examination_configuration_details AS ecd
          ON
              ecd.examination_configuration_id = ec.examination_configuration_id
          JOIN adm_tran_assign_exam_teacher AS et
          ON
              et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id." 
          GROUP BY
              adm_tran_examination.examination_id
          HAVING
              adm_tran_examination.examination_id = ".$id." 
      ) AS t_s_status
      ON
          t_s_status.examination_id = tc_al.examination_id
      WHERE
          tc_al.examination_id = ".$id.") as t1 
        LEFT JOIN adm_tran_result_details as rd ON rd.assign_exam_student_id = t1.assign_exam_student_id
        GROUP BY t1.assign_exam_student_id
        ORDER BY t1.is_active DESC
      ;"         
    );
    // dd($examinations);
    return DataTables::of($examinations)
      ->addIndexColumn()
      ->addColumn('name', function($row) {
        return '<div class="d-flex flex-column">
                  <span class="emp_name text-truncate">'.$row->name.'</span>
                  <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                </div>';
      })
      ->addColumn('is_active', function($row){
        if($row->is_active == 'n')
        {
          if($row->end_at)
          {
            $btn = '<span class="badge bg-label-warning">Unmarked</span>';
          }
          else
          {
            $btn = '<span class="badge bg-label-danger">Not Submitted</span>';
          }
        }
        elseif($row->is_active == 'p')
        {
          $btn = '<span class="badge bg-label-success">In Progress</span>';
        }
        else
        {
          $btn = '<span class="badge bg-label-success">Marked</span>';
        } 
        return $btn;
      })
      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {
          if($row->end_at)
          {
            $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
            <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
            </a>';
          }
          else
          {
            $btn = '<button type="button" class="btn btn-secondary btn-sm waves-effect waves-light">Mark Now</button>';
          }
        }
        elseif($row->is_active == 'p')
        {
          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
          <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
          </a>';
        }
        else
        {
          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
            <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">Check Again</button>
          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['name','is_active','action'])
      ->make(true);
    }
    catch(Exception $e)
    {
      return null;
    }
    } 
    else 
    {


      //$this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
          ->selectRaw("
              e.examination_id,
              e.name,
              elps.start_time,
              elps.end_time,
              e.status,
              e.result_publish_type,
              e.result_process_status,
              ec.total_marks,
              'English' as title, 
              COUNT(DISTINCT aets.assign_exam_student_id) AS total_student
          ")
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
          ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
          ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
          ->join('users', 'users.id', '=', 'aet.teacher_id')
          ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.examination_id', '=', 'e.examination_id')
          ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

            $join->on('elps.examination_id', '=', 'aes.examination_id')
    
                 ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
    
                 ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
    
                 ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
    
         })
          ->leftJoin('adm_tran_assign_exam_teacher_student as aets', 'aets.assign_exam_student_id', '=', 'aes.assign_exam_student_id') 
          ->where('aet.teacher_id', '=', Auth::User()->id)
          ->where('e.client_id', '=', Auth::User()->client_id)
          ->where('e.examination_id', '=', $id)
          ->groupBy('e.examination_id')
          ->first();      
      //dd($this->data['exam_details']);

      $this->data['result_details'] =  AssignExamTeacherStudentModel::where('adm_tran_assign_exam_teacher_student.examination_id',$id)
                            ->selectRaw('SUM(IF(adm_tran_assign_exam_teacher_student.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();
      return view(view_teacher.'.live_exam_admin.student_exam_live',$this->data);
    }  

  }



  public function studentSummary_from_mytask(Request $request,$id)
  {



    if ($request->ajax()) {
     
      try
      {
        sleep(1);
      

    $examinations = DB::select("

          SELECT
        tc_al.assign_exam_teacher_student_id
        ,CONCAT(u.fname,' ',if(u.mname,CONCAT(u.mname,' '),''),u.lname) as name
          ,u.email
          ,tc_al.paper_checking_status as is_active
          ,'-' as ranking
          ,'-' as marks
          ,aes.end_at
          
      FROM
          adm_tran_assign_exam_teacher_student AS tc_al
          JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = tc_al.assign_exam_student_id
          JOIN users as u on u.id = aes.student_id
      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              adm_tran_examination.start_time AS SCHEDULE,
              SUM(ec.total_marks) AS marks,
              SUM(ec.duration) AS duration
          FROM
              `adm_tran_examination`
          JOIN adm_mst_examination_configuration AS ec
          ON
              ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
          JOIN adm_mst_examination_configuration_details AS ecd
          ON
              ecd.examination_configuration_id = ec.examination_configuration_id
          JOIN adm_tran_assign_exam_teacher AS et
          ON
              et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id." 
          GROUP BY
              adm_tran_examination.examination_id
          HAVING
              adm_tran_examination.examination_id = '".$id."' 
      ) AS t_s_status
      ON
          t_s_status.examination_id = tc_al.examination_id
      WHERE
          tc_al.examination_id = '".$id."';"
   

            
    );



    //dd($examinations);

    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {

          if($row->end_at)
          {

            $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

            <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">View</button>

            </a>';


          }
          else
          {
            $btn = '<span class="badge  bg-label-danger">Not submitted</span>';

          }

         
        }
        elseif($row->is_active == 'p')
        {


          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

          <button type="button" class="btn rounded-pill btn-primary  waves-effect waves-light">Check Now</button>

          </a>';


        }
        else
        {

          $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">

          <button type="button" class="btn btn-primary waves-effect waves-light">View Result</button>

          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['action'])
      ->make(true);
    }
    catch(Exception $e)
    {
      return null;
    }
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      //$this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      //$this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      //$this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      //$this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      //$this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      $this->data['id'] = $id;
      $this->data['mytask_url'] = route('teacher.mytask.index');
      return view(theme_admin.'.live_exam_admin.student_exam_from_mytask_live',$this->data);
    }  

  }

  public function confirm_paper_checked(Request $request, $examination_id)
  {
    $countExaminationPaperCheck =  ExaminationModel::countExaminationPaperCheck($examination_id);
    $countStudentExamGiven =  ExaminationModel::countStudentExamGiven($examination_id);
    return \Response::json(['countExaminationPaperCheck'=>$countExaminationPaperCheck, 'countStudentExamGiven' => $countStudentExamGiven]);
  }

  public function result_process(Request $request,$examination_id,$examination_lesson_plan_schedule_id = null)
  {
    if($request->ajax()) {
      DB::beginTransaction();
			try {
        ExaminationResultDetailsModel::prepare_exam_result($examination_id,$examination_lesson_plan_schedule_id);
        return \Response::json(['status' => 'true', 'success'=> 'Examination Result', 'success_details'=> 'Result has been published successfully']);
			}   
			catch(Exception $e) {   
					DB::rollback(); 
					return back();
			}
    }
    
  }

  public function createZoomMeeting(Request $request)
  {
      if ($request->post()) {
          $invigilatorId = $request->exam_slot_invigilator_id;
          $clientId = Auth::user()->client_id;

          $validator = Validator::make($request->all(), [
              'exam_slot_invigilator_id' => 'required|integer',
          ]);

          if ($validator->fails()) {
              return response()->json(['errors' => $validator->errors()]);
          }

          DB::beginTransaction();
          try {
              // Get exam slot invigilator details with exam information
              $invigilatorDetails = DB::select("
                  SELECT 
                      esi.exam_slot_invigilator_id,
                      esi.exam_slot_id,
                      esi.user_id,
                      es.name AS slot_name,
                      es.exam_start_at,
                      es.exam_end_at,
                      e.examination_id,
                      e.name AS exam_name,
                      u.full_name AS invigilator_name
                  FROM adm_tran_exam_slot_invigilator AS esi
                  JOIN adm_tran_exam_slot AS es ON es.exam_slot_id = esi.exam_slot_id
                  JOIN adm_tran_examination AS e ON e.exam_slot_id = es.exam_slot_id
                  JOIN users AS u ON u.id = esi.user_id
                  WHERE esi.exam_slot_invigilator_id = ?
                  AND esi.is_active = 'y'
                  AND es.is_active = 'y'
                  LIMIT 1
              ", [$invigilatorId]);

              if (empty($invigilatorDetails)) {
                  return response()->json(['success' => false, 'message' => 'Invigilator details not found']);
              }

              $examDetails = $invigilatorDetails[0];

              // Check if meeting already exists for this invigilator
              $existingMeeting = OMPExaminationModel::where('exam_slot_invigilator_id', $invigilatorId)->first();
              
              if ($existingMeeting) {
                  // Get OMP details for existing meeting
                  $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
                      ->where('adm_tran_omp_details.client_id', $clientId)
                      ->where('adm_tran_omp_details.is_active', 'y')
                      ->where('adm_tran_omp_details.omp_details_id', $existingMeeting->omp_details_id)
                      ->select(
                          'adm_tran_omp_details.omp_details_id',
                          'adm_tran_omp_details.zoom_account_id',
                          'adm_tran_omp_details.zoom_client_id',
                          'adm_tran_omp_details.zoom_client_secret',
                          'adm_tran_omp_details.sdk_key',
                          'adm_tran_omp_details.sdk_secret_key'
                      )->first();

                  if ($ompDetails) {
                      $meetingDetails = [
                          'success' => true,
                          'sdkKey' => $ompDetails->sdk_key,
                          'sdkSecret' => $ompDetails->sdk_secret_key,
                          'message' => "Meeting already exists",
                          'meetingId' => $existingMeeting->zoom_id,
                          'passWord' => $existingMeeting->zoom_password ?? null,
                          'joinUrl' => $existingMeeting->zoom_join_url,
                          'startUrl' => $existingMeeting->zoom_start_url,
                          'userId' => Auth::user()->id,
                          'userName' => Auth::user()->full_name . '|' . Auth::user()->id,
                          'role' => 1,
                      ];
                      
                      return response()->json($meetingDetails);
                  }
              }

              // Get available OMP details
              $startTime = Carbon::parse($examDetails->exam_start_at);
              $endTime = Carbon::parse($examDetails->exam_end_at);

              $availableOmpSlots = DB::select("
                  SELECT od.omp_details_id
                  FROM adm_tran_omp_details AS od
                  LEFT JOIN adm_tran_omp_examination AS oe
                      ON od.omp_details_id = oe.omp_details_id
                      AND DATE_ADD(
                          STR_TO_DATE(
                              SUBSTRING_INDEX(oe.zoom_created_at, 'Z', 1),
                              '%Y-%m-%dT%H:%i:%s'
                          ),
                          INTERVAL oe.zoom_duration MINUTE
                      ) BETWEEN STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
                          AND STR_TO_DATE(?, '%Y-%m-%d %H:%i:%s')
                  WHERE oe.omp_examination_id IS NULL
                  AND od.client_id = ?
                  AND od.is_active = 'y'
                  LIMIT 1
              ", [$startTime->format('Y-m-d H:i:s'), $endTime->format('Y-m-d H:i:s'), $clientId]);

              if (empty($availableOmpSlots)) {
                  return response()->json(['success' => false, 'message' => 'No available Zoom slots for this time period']);
              }

              // Get OMP details
              $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
                  ->where('adm_tran_omp_details.client_id', $clientId)
                  ->where('adm_tran_omp_details.is_active', 'y')
                  ->where('adm_tran_omp_details.omp_details_id', $availableOmpSlots[0]->omp_details_id)
                  ->select(
                      'adm_tran_omp_details.omp_details_id',
                      'adm_tran_omp_details.zoom_account_id',
                      'adm_tran_omp_details.zoom_client_id',
                      'adm_tran_omp_details.zoom_client_secret',
                      'adm_tran_omp_details.sdk_key',
                      'adm_tran_omp_details.sdk_secret_key'
                  )->first();

              if (!$ompDetails) {
                  return response()->json(['success' => false, 'message' => 'OMP details not found']);
              }

              // Get Zoom access token
              $userSec = $ompDetails->zoom_client_id . ':' . $ompDetails->zoom_client_secret;
              $client_id_client_secret = base64_encode($userSec);

              $curl = curl_init();
              curl_setopt_array($curl, array(
                  CURLOPT_URL => 'https://zoom.us/oauth/token?grant_type=account_credentials&account_id=' . $ompDetails->zoom_account_id,
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_HTTPHEADER => array(
                      'Authorization: Basic ' . $client_id_client_secret,
                  ),
              ));

              $response = curl_exec($curl);
              if (curl_error($curl)) {
                  curl_close($curl);
                  return response()->json(['success' => false, 'message' => 'Failed to get Zoom access token']);
              }
              curl_close($curl);

              $tokenResponse = json_decode($response);
              if (!isset($tokenResponse->access_token)) {
                  return response()->json(['success' => false, 'message' => 'Invalid Zoom token response']);
              }

              // Create Zoom meeting
              $exam_start_time = $startTime->format('Y-m-d\TH:i:s\Z');
              $exam_duration = $startTime->diffInMinutes($endTime);

              $curl = curl_init();
              curl_setopt_array($curl, array(
                  CURLOPT_URL => 'https://api.zoom.us/v2/users/me/meetings',
                  CURLOPT_RETURNTRANSFER => true,
                  CURLOPT_ENCODING => '',
                  CURLOPT_MAXREDIRS => 10,
                  CURLOPT_TIMEOUT => 0,
                  CURLOPT_FOLLOWLOCATION => true,
                  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                  CURLOPT_CUSTOMREQUEST => 'POST',
                  CURLOPT_POSTFIELDS => json_encode([
                      "topic" => $examDetails->exam_name . ' - ' . $examDetails->slot_name,
                      "type" => 2,
                      "start_time" => $exam_start_time,
                      "duration" => $exam_duration,
                      "timezone" => "Asia/Calcutta",
                      "settings" => [
                          "host_video" => true,
                          "participant_video" => true,
                          "cn_meeting" => false,
                          "in_meeting" => false,
                          "join_before_host" => false,
                          "jbh_time" => 0,
                          "mute_upon_entry" => false,
                          "watermark" => false,
                          "use_pmi" => false,
                          "approval_type" => 2,
                          "audio" => "both",
                          "auto_recording" => "none",
                          "enforce_login" => false,
                          "enforce_login_domains" => "",
                          "alternative_hosts" => "",
                          "close_registration" => false,
                          "show_share_button" => false,
                          "allow_multiple_devices" => false,
                          "registrants_confirmation_email" => false,
                          "waiting_room" => false,
                          "request_permission_to_unmute_participants" => false,
                          "registrants_email_notification" => false,
                          "meeting_authentication" => false,
                          "encryption_type" => "enhanced_encryption",
                          "approved_or_denied_countries_or_regions" => [
                              "enable" => false
                          ],
                          "breakout_room" => [
                              "enable" => false
                          ],
                          "internal_meeting" => false,
                          "continuous_meeting_chat" => [
                              "enable" => false,
                              "auto_add_invited_external_users" => false
                          ],
                          "participant_focused_meeting" => false,
                          "push_change_to_calendar" => false,
                          "resources" => [],
                          "auto_start_meeting_summary" => false,
                          "auto_start_ai_companion_questions" => false
                      ]
                  ]),
                  CURLOPT_HTTPHEADER => array(
                      'Content-Type: application/json',
                      'Authorization: Bearer ' . $tokenResponse->access_token,
                  ),
              ));

              $meetingResponse = curl_exec($curl);
              if (curl_error($curl)) {
                  curl_close($curl);
                  return response()->json(['success' => false, 'message' => 'Failed to create Zoom meeting']);
              }
              curl_close($curl);

              $meetingData = json_decode($meetingResponse);
              if (!isset($meetingData->id)) {
                  return response()->json(['success' => false, 'message' => 'Invalid meeting creation response', 'response' => $meetingData]);
              }

              // Save meeting details to database
              $ompExamination = [
                  'omp_details_id' => $ompDetails->omp_details_id,
                  'exam_slot_invigilator_id' => $invigilatorId,
                  'access_token' => $tokenResponse->access_token,
                  'token_type' => $tokenResponse->token_type,
                  'expires_in' => $tokenResponse->expires_in,
                  'zoom_uuid' => $meetingData->uuid ?? null,
                  'zoom_id' => (string)$meetingData->id,
                  'zoom_host_id' => $meetingData->host_id ?? null,
                  'zoom_host_email' => $meetingData->host_email ?? null,
                  'zoom_topic' => $meetingData->topic ?? null,
                  'zoom_type' => $meetingData->type ?? null,
                  'zoom_status' => $meetingData->status ?? null,
                  'zoom_start_time' => isset($meetingData->start_time) ? strtotime($meetingData->start_time) : $startTime->timestamp,
                  'zoom_duration' => $meetingData->duration ?? $exam_duration,
                  'zoom_timezone' => $meetingData->timezone ?? 'Asia/Calcutta',
                  'zoom_created_at' => $meetingData->created_at ?? null,
                  'zoom_start_url' => $meetingData->start_url ?? null,
                  'zoom_join_url' => $meetingData->join_url ?? '',
                  'zoom_password' => $meetingData->password ?? null,
                  'zoom_h323_password' => $meetingData->h323_password ?? null,
                  'zoom_pstn_password' => $meetingData->pstn_password ?? null,
                  'zoom_encrypted_password' => $meetingData->encrypted_password ?? null,
                  'encode_client_idsecret' => $client_id_client_secret,
                  'created_by' => Auth::user()->id,
                  'is_active' => 'y'
              ];

              $insertId = OMPExaminationModel::insertGetId($ompExamination);

              if ($insertId) {
                  ActivityLog::create_activity_log('create', 'OMP Examination Model', $insertId);
                  DB::commit();

                  $meetingDetails = [
                      'success' => true,
                      'sdkKey' => $ompDetails->sdk_key,
                      'sdkSecret' => $ompDetails->sdk_secret_key,
                      'meetingId' => $meetingData->id,
                      'passWord' => $meetingData->password ?? null,
                      'joinUrl' => $meetingData->join_url,
                      'startUrl' => $meetingData->start_url,
                      'userId' => Auth::user()->id,
                      'userName' => Auth::user()->full_name . '|' . Auth::user()->id,
                      'role' => 1,
                  ];

                  return response()->json($meetingDetails);
              } else {
                  DB::rollback();
                  return response()->json(['success' => false, 'message' => "Failed to save meeting details"]);
              }

          } catch (\Throwable $e) {
              DB::rollback();
              return response()->json(['success' => false, 'message' => 'An error occurred: ' . $e->getMessage()]);
          }
      } else {
          return response()->json(['success' => false, 'message' => 'Invalid request method']);
      }
  }

  public function checkZoomMeeting(Request $request)
  {
      $invigilatorId = $request->exam_slot_invigilator_id;
      $clientId = Auth::user()->client_id;

      $validator = Validator::make($request->all(), [
          'exam_slot_invigilator_id' => 'required|integer',
      ]);

      if ($validator->fails()) {
          return response()->json(['success' => false, 'errors' => $validator->errors()]);
      }

      try {
          // Check if meeting already exists for this invigilator
          $existingMeeting = OMPExaminationModel::where('exam_slot_invigilator_id', $invigilatorId)
              ->where('is_active', 'y')
              ->first();
          
          if (!$existingMeeting) {
              return response()->json([
                  'success' => true, 
                  'meeting_exists' => false,
                  'message' => 'No meeting found for this invigilator'
              ]);
          }

          // Get OMP details for existing meeting
          $ompDetails = OMPDetailsModel::join('adm_mst_omp as omp', 'omp.omp_id', '=', 'adm_tran_omp_details.omp_id')
              ->where('adm_tran_omp_details.client_id', $clientId)
              ->where('adm_tran_omp_details.is_active', 'y')
              ->where('adm_tran_omp_details.omp_details_id', $existingMeeting->omp_details_id)
              ->select(
                  'adm_tran_omp_details.omp_details_id',
                  'adm_tran_omp_details.zoom_account_id',
                  'adm_tran_omp_details.zoom_client_id',
                  'adm_tran_omp_details.zoom_client_secret',
                  'adm_tran_omp_details.sdk_key',
                  'adm_tran_omp_details.sdk_secret_key'
              )->first();

          if (!$ompDetails) {
              return response()->json([
                  'success' => false, 
                  'meeting_exists' => false,
                  'message' => 'OMP details not found for existing meeting'
              ]);
          }

          // Prepare meeting details response
          $meetingDetails = [
              'success' => true,
              'sdkKey' => $ompDetails->sdk_key,
              'sdkSecret' => $ompDetails->sdk_secret_key,
              'message' => "Meeting already exists",
              'meetingId' => $existingMeeting->zoom_id,
              'passWord' => $existingMeeting->zoom_password ?? null,
              'joinUrl' => $existingMeeting->zoom_join_url,
              'startUrl' => $existingMeeting->zoom_start_url,
              'userId' => Auth::user()->id,
              'userName' => Auth::user()->full_name . '|' . Auth::user()->id,
              'role' => 1,
          ];

          return response()->json([
              'success' => true,
              'meeting_exists' => true,
              'meeting_details' => $meetingDetails,
              'message' => 'Meeting found successfully'
          ]);

      } catch (\Exception $e) {
          return response()->json([
              'success' => false, 
              'meeting_exists' => false,
              'message' => 'Error checking meeting: ' . $e->getMessage()
          ]);
      }
  }

  public function getExamMeetingDetailsByInvigilator(Request $request)
  {
      $examSlotInvigilatorId = $request->input('exam_slot_invigilator_id');
      $user_id = Auth::user()->id;
      
      if (!$examSlotInvigilatorId) {
          return response()->json(['success' => false, 'message' => "Exam slot invigilator ID is required."]);
      }
      
      DB::beginTransaction();
      try {
          // Your existing query logic...
          $existing_meeting = OMPExaminationModel::leftJoin('adm_tran_omp_details as od', 'od.omp_details_id', '=', 'adm_tran_omp_examination.omp_details_id')
              ->leftJoin('adm_tran_exam_slot_invigilator as esi', function($join) use ($examSlotInvigilatorId, $user_id) {
                  $join->on('esi.exam_slot_invigilator_id', '=', 'adm_tran_omp_examination.exam_slot_invigilator_id')
                      ->where('esi.exam_slot_invigilator_id', '=', $examSlotInvigilatorId);
              })
              ->whereNotNull('esi.exam_slot_invigilator_id')
              ->select('adm_tran_omp_examination.*', 'od.sdk_key', 'od.sdk_secret_key', 'od.omp_id', 'od.zoom_account_id', 'od.zoom_client_id', 'od.zoom_client_secret', 'od.zoom_user_id', 'od.omp_details_id')
              ->first();
                              
          if (!$existing_meeting) {
              DB::rollback();
              return response()->json(['success' => false, 'message' => "Meeting not found or you are not authorized as an invigilator for this exam slot."]);
          }
                  
          if ($existing_meeting->omp_id != 1) {
              DB::rollback();
              return response()->json(['success' => false, 'message' => "Only Zoom meetings are supported for proctoring."]);
          }
                  
          $meetingDetails = [
              'success' => true,
              'sdkKey' => $existing_meeting->sdk_key,
              'sdkSecret' => $existing_meeting->sdk_secret_key,
              'message' => "Joining existing meeting",
              'meetingId' => $existing_meeting->zoom_id,
              'passWord' => $existing_meeting->zoom_password ?? null,
              'userId' => Auth::user()->id,
              'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
              'role' => 1,
              'examination_id' => $existing_meeting->slot_examination_id,
              'zoom_start_url' => $existing_meeting->zoom_start_url,
              'zoom_join_url' => $existing_meeting->zoom_join_url,
              'exam_slot_invigilator_id' => $examSlotInvigilatorId,
          ];
          
          DB::commit();
          
          // Create URL with encrypted parameters
          $encryptedData = encrypt($meetingDetails);
          $meetingUrl = route('admin.myclass.showMeeting') . '?data=' . urlencode($encryptedData);
          // $meetingUrl = route('admin.myclass.showMeeting', [
          //   'sdkKey' => $existing_meeting->sdk_key,
          //   'sdkSecret' => $existing_meeting->sdk_secret_key,
          //   'meetingId' => $existing_meeting->zoom_id,
          //   'passWord' => $existing_meeting->zoom_password,
          //   'userId' => Auth::user()->id,
          //   'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
          //   'role' => 1,
          //   'examination_id' => $existing_meeting->slot_examination_id,
          //   'zoom_start_url' => $existing_meeting->zoom_start_url,
          //   'zoom_join_url' => $existing_meeting->zoom_join_url,
          //   'exam_slot_invigilator_id' => $examSlotInvigilatorId,
          // ]);
          
          return response()->json([
              'success' => true,
              'message' => 'Meeting session prepared successfully',
              'redirect' => true,
              'meeting_url' => $meetingUrl
          ]);
      }
      catch (Exception $e) {
          DB::rollback();
          return response()->json(['success' => false, 'message' => "Transaction failed: " . $e->getMessage()]);
      }
  }

  public function showMeeting(Request $request)
  {
      $meetingDetails = null;
      
      // Your existing logic...
      if ($request->has('data')) {
          try {
              $meetingDetails = decrypt($request->get('data'));
              
              if (!isset($meetingDetails['sdkKey']) || !isset($meetingDetails['meetingId'])) {
                  throw new Exception('Invalid meeting data structure');
              }
              
          } catch (Exception $e) {
              \Log::error('Failed to decrypt meeting data: ' . $e->getMessage());
              return redirect()->back()->with('error', 'Invalid or expired meeting data');
          }
      }
      
      if (!$meetingDetails) {
          return redirect()->back()->with('error', 'Meeting details not found');
      }
      
      // Pre-encode the JSON safely
      $meetingDetailsJson = json_encode($meetingDetails, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
      
      // Set headers for Zoom SDK
      $response = response()->view(theme_admin.'.live_exam_admin.zoom_admin_exam', [
          'meetingDetailsJson' => $meetingDetailsJson
      ]);
      $response->headers->set('Cross-Origin-Embedder-Policy', 'require-corp');
      $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
      
      return $response;
  }

  public function clearZoomSession()
  {
      // Clear all zoom-related session keys
      $keysToForget = ['success', 'sdkKey', 'sdkSecret', 'meetingId', 'passWord', 'userId', 'userName', 'role', 'examination_id', 'zoom_start_url', 'zoom_join_url', 'exam_slot_invigilator_id'];
      
      foreach ($keysToForget as $key) {
          session()->forget($key);
          session()->forget("zoom_{$key}");
      }
      
      session()->forget('zoom_meeting_details');
      session()->save();
      
      return response()->json(['success' => true]);
  }

  // Helper method to retrieve meeting details from database
  private function getMeetingDetailsFromDB($examSlotInvigilatorId) 
  {
      try {
          $meeting = OMPExaminationModel::leftJoin('adm_tran_omp_details as od', 'od.omp_details_id', '=', 'adm_tran_omp_examination.omp_details_id')
              ->leftJoin('adm_tran_exam_slot_invigilator as esi', function($join) use ($examSlotInvigilatorId) {
                  $join->on('esi.exam_slot_invigilator_id', '=', 'adm_tran_omp_examination.exam_slot_invigilator_id')
                      ->where('esi.exam_slot_invigilator_id', '=', $examSlotInvigilatorId);
              })
              ->whereNotNull('esi.exam_slot_invigilator_id')
              ->select('adm_tran_omp_examination.*', 'od.sdk_key', 'od.sdk_secret_key')
              ->first();
              
          if ($meeting) {
              return [
                  'success' => true,
                  'sdkKey' => $meeting->sdk_key,
                  'sdkSecret' => $meeting->sdk_secret_key,
                  'meetingId' => $meeting->zoom_id,
                  'passWord' => $meeting->zoom_password ?? null,
                  'userId' => Auth::user()->id,
                  'userName' => Auth::user()->fullname.'|'.Auth::user()->id,
                  'role' => 1,
                  'examination_id' => $meeting->slot_examination_id,
                  'zoom_start_url' => $meeting->zoom_start_url,
                  'zoom_join_url' => $meeting->zoom_join_url,
                  'exam_slot_invigilator_id' => $examSlotInvigilatorId,
              ];
          }
      } catch (Exception $e) {
          \Log::error('Error retrieving meeting details: ' . $e->getMessage());
      }
      
      return null;
  }

    public function exam_information(Request $request)
    {
        $slot = null;
        
        if ($request->has('invigilator_id')) {
            $invigilatorId = $request->invigilator_id;
            
            $rawSlot = DB::select("
                SELECT 
                    es.exam_slot_id,
                    es.name AS slot_name,
                    es.instruction_page_duration,
                    es.ans_sheet_upload_duration,
                    es.exam_start_at,
                    es.exam_end_at,
                    TIMESTAMPDIFF(MINUTE, es.exam_start_at, es.exam_end_at) AS total_exam_duration,
                    esi.exam_slot_invigilator_id,
                    esi.user_id AS invigilator_user_id,
                    u.full_name AS invigilator_full_name,
                    u.fname AS invigilator_first_name,
                    u.lname AS invigilator_last_name,
                    u.email AS user_email,
                    COUNT(esis.assign_exam_student_id) AS total_students,
                    COUNT(DISTINCT e.examination_id) AS total_examinations,
                    ec.duration AS exam_configuration_duration
                FROM 
                    adm_tran_exam_slot AS es
                JOIN 
                    adm_tran_exam_slot_invigilator AS esi 
                    ON esi.exam_slot_id = es.exam_slot_id 
                    AND esi.is_active = 'y'
                    
                JOIN 
                    users AS u 
                    ON u.id = esi.user_id 
                JOIN 
                    adm_tran_exam_slot_invigilator_student AS esis 
                    ON esis.exam_slot_invigilator_id = esi.exam_slot_invigilator_id 
                    AND esis.is_active = 'y'
                LEFT JOIN
                    adm_tran_examination AS e
                    ON e.exam_slot_id = es.exam_slot_id
                LEFT JOIN
                    adm_mst_examination_configuration AS ec
                    ON ec.examination_configuration_id = e.exam_configuration_id
                WHERE 
                    es.is_active = 'y'
                    AND esi.exam_slot_invigilator_id = ?
                    
                GROUP BY 
                    esi.exam_slot_invigilator_id
                ORDER BY es.exam_start_at ASC
            ", [$invigilatorId]);
            // dd($rawSlot);
            
            $slot = !empty($rawSlot) ? $rawSlot[0] : null;
        }
        
        $returnHTML = view(theme_admin.'.live_exam_admin.exam_information_side', compact('slot'))->render();
        return response()->json(['success' => true, 'html' => $returnHTML]);
    }
}