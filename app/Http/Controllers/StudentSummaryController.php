<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\common\Utils;

use DataTables;
use Validator;
use DB;
use Auth;
use Redirect;
use Session;
use QuestionModel;
use App\ExaminationResultDetailsModel;
use App\AssignExamTeacherStudentModel;
use App\Models\ActivityLog;
use App\AssignExamStudentModel;
use App\AssignExamTeacherModel;
use App\StudentExaminationModel;
use App\Models\Tab2;
use App\Models\ExaminationResultTabModel;
use App\ExaminationModel;
use App\ExaminationQuestionModel;
use App\CourseUser;
use App\ExaminationConfigurationDetailsModel;
use Carbon\Carbon;
use App\RoleModel;
use App\StudentExaminationFinalModel;
use App\Helpers\ImageHelper;

class StudentSummaryController extends Controller
{
  public function checkIndividualPaper(Request $request, $exam_type, $id, $elps_id = null)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        if ($exam_type == 'a') {
            sleep(1);
            
            $client_id = Auth::user()->client_id;
            $user_id = Auth::user()->id;
            
            $examinations = DB::select("
                SELECT 
                    t1.*,
                    COALESCE(t2.total_weightage, 0) AS student_marks,
                    CONCAT(COALESCE(t2.total_weightage, 0), '/', t1.total_marks) AS marks,
                    t1.evaluation_time
                FROM 
                (
                    SELECT DISTINCT
                        tc_al.assign_exam_teacher_student_id,
                        tc_al.assign_exam_student_id,
                        CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) AS name,
                        u.email,
                        u.verified,
                        u.identification_number AS student_id,
                        up.name AS program_name,
                        tc_al.paper_checking_status AS is_active,
                        '-' AS ranking,
                        t_s_status.marks AS total_marks,
                        aes.end_at,
                        aes.start_time,
                        aes.all_question_one_file_upload,
                        t_s_status.result_process_status,
                        tc_al.updated_at AS evaluation_time,
                        cs.section_id,
                        sec.name AS section_name,
                        cs.course_id,
                        c.title AS course_name
                    FROM adm_tran_assign_exam_teacher_student AS tc_al
                    
                    -- Join exam assignment
                    JOIN adm_tran_assign_exam_student AS aes 
                        ON aes.assign_exam_student_id = tc_al.assign_exam_student_id
                    
                    -- Join user/student
                    JOIN users AS u 
                        ON u.id = aes.student_id
                        AND u.user_type = 's'
                    
                    -- Program information  
                    LEFT JOIN adm_tran_program_student AS ps 
                        ON ps.user_id = aes.student_id 
                        AND ps.is_active = 'y'
                    LEFT JOIN adm_mst_university_program AS up 
                        ON up.university_program_id = ps.university_program_id
                    
                    -- Student's course and section
                    INNER JOIN adm_tran_course_student AS cs 
                        ON cs.user_id = aes.student_id 
                        AND cs.client_id = {$client_id}
                        AND cs.is_active = 'y'
                    
                    -- Join course
                    INNER JOIN courses AS c 
                        ON c.id = cs.course_id
                        AND c.is_active = 'y'
                    
                    -- Teacher's section access
                    -- INNER JOIN adm_trn_course_user AS cu 
                      --  ON cu.section_id = cs.section_id
                       -- AND cu.course_id = cs.course_id
                       -- AND cu.user_id = {$user_id}
                       -- AND cu.client_id = {$client_id}
                       -- AND cu.is_active = 'y'
                    
                    -- Section information
                    LEFT JOIN adm_mst_section AS sec 
                        ON sec.section_id = cs.section_id
                    
                    -- Examination details subquery
                    JOIN (
                        SELECT
                            ec.examination_configuration_id,
                            adm_tran_examination.examination_id,
                            adm_tran_examination.name,
                            elps.start_time AS SCHEDULE,
                            adm_tran_examination.result_process_status,
                            ec.total_marks AS marks,
                            SUM(ec.duration) AS duration
                        FROM adm_tran_examination
                        JOIN adm_mst_examination_configuration AS ec
                            ON ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
                        JOIN adm_mst_examination_configuration_details AS ecd
                            ON ecd.examination_configuration_id = ec.examination_configuration_id
                        JOIN adm_tran_examination_lesson_plan_schedule AS elps 
                            ON elps.examination_id = adm_tran_examination.examination_id
                        WHERE adm_tran_examination.examination_id = {$id}
                        GROUP BY adm_tran_examination.examination_id
                    ) AS t_s_status
                        ON t_s_status.examination_id = tc_al.examination_id
                    
                    WHERE tc_al.examination_id = {$id}
                        " . ($search && isset($search['value']) && $search['value'] ? " AND (u.fname LIKE '%{$search['value']}%' OR u.lname LIKE '%{$search['value']}%')" : "") . "
                        " . ($section ? " AND cs.section_id = {$section}" : "") . "
                        " . ($status == 'um' ? " AND tc_al.paper_checking_status = 'n' AND aes.end_at IS NOT NULL" : "") . "
                        " . ($status == 'ns' ? " AND tc_al.paper_checking_status = 'n' AND aes.end_at IS NULL" : "") . "
                        " . ($status == 'im' ? " AND tc_al.paper_checking_status = 'p'" : "") . "
                        " . ($status == 'c' ? " AND tc_al.paper_checking_status = 'c'" : "") . "
                ) AS t1 
                
                -- Student marks from result details
                LEFT JOIN (
                    SELECT 
                        assign_exam_student_id,
                        SUM(weightage) AS total_weightage
                    FROM adm_tran_result_details_tab_entry
                    GROUP BY assign_exam_student_id
                ) AS t2 
                    ON t2.assign_exam_student_id = t1.assign_exam_student_id
                GROUP BY t1.assign_exam_student_id
                ORDER BY 
                    " . ($sort_by == 'name_asc' ? "t1.name ASC" : "") . "
                    " . ($sort_by == 'name_desc' ? "t1.name DESC" : "") . "
                    " . ($sort_by == 'score_asc' ? "t2.total_weightage ASC" : "") . "
                    " . ($sort_by == 'score_desc' ? "t2.total_weightage DESC" : "") . "
                    " . (!$sort_by ? "t1.is_active DESC, t1.name ASC" : "") . "
            ");
            
            // dd($examinations); 
        } else {
          
          $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
          ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
          ->join('adm_tran_assign_exam_teacher as et', function ($join) {
              $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                  ->where('et.teacher_id', Auth::User()->id);
          })
          ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
            $join->on('elps.examination_id', '=', 'et.examination_id')
                ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
                ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id');
          })
          ->select(
              'ec.examination_configuration_id',
              'adm_tran_examination.examination_id',
              'adm_tran_examination.name',
              'elps.start_time as SCHEDULE',
              'adm_tran_examination.result_process_status',
              DB::raw('ec.total_marks as marks'),
              DB::raw('SUM(ec.duration) as duration')
          )
          ->groupBy('adm_tran_examination.examination_id')
          ->having('adm_tran_examination.examination_id', $id);

          $assign_exam_teacher_id = AssignExamTeacherModel::where('examination_id', $id)
            ->where('teacher_id', Auth::User()->id)
            ->value('assign_exam_teacher_id');

          $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
            ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
            ->join('users as u', 'u.id', '=', 'aes.student_id')
            ->where('u.user_type', '=', 's')
            ->leftJoin('adm_tran_program_student as ps', function($join) {
                $join->on('ps.user_id', '=', 'aes.student_id')
                    ->where('ps.is_active', '=', 'y');
            })
            ->leftJoin('adm_mst_university_program as up', 'up.university_program_id', '=', 'ps.university_program_id')
            ->joinSub($t_s_status, 't_s_status', function ($join) {
                $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
            })
            ->leftJoin('adm_tran_result_details_tab_entry as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
            ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
              $join->on('cs.user_id', '=', 'aes.student_id')
                ->where('cs.course_id', $id);
            })
            ->select(
                'tc_al.assign_exam_teacher_student_id',
                'tc_al.assign_exam_student_id',
                DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
                'u.email',
                'u.identification_number as student_id',
                'up.name as program_name',
                'tc_al.paper_checking_status as is_active',
                DB::raw("'-' as ranking"),
                't_s_status.marks as total_marks',
                'aes.end_at',
                'aes.start_time', 
                'aes.all_question_one_file_upload',
                't_s_status.result_process_status',
                DB::raw("SUM(rd.weightage) as student_marks"),
                DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks"),
                'tc_al.updated_at as evaluation_time'
            )
            ->where('tc_al.examination_id', $id)
            ->where('tc_al.assign_exam_teacher__id', $assign_exam_teacher_id);

            if(isset($search['value']) && $search['value']) {
              $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
            }
            if($section) {
              $examinations = $examinations->where('cs.section_id',$section);
            }
            if($status) {
              if($status == 'um') {
                $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
              } else if($status == 'ns') {
                $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
              } else if($status == 'im') {
                $examinations = $examinations->where('tc_al.paper_checking_status','p');
              } else {
                $examinations = $examinations->where('tc_al.paper_checking_status','c');
              }
            }
            $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
            if($sort_by) {
              if($sort_by == 'name_asc') {
                $examinations = $examinations->orderBy('u.fname', 'ASC');
              } else if($sort_by == 'name_desc') {
                $examinations = $examinations->orderBy('u.fname', 'DESC');
              } else if($sort_by == 'score_asc') {
                $examinations = $examinations->orderBy('student_marks', 'ASC');
              } else if($sort_by == 'score_desc') {
                $examinations = $examinations->orderBy('student_marks', 'DESC');
              }
            } else {
              $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
            }
            $examinations = $examinations->get();
        }

        return DataTables::of($examinations)
            ->addIndexColumn()
            ->addColumn('student_id', function($row) {
                  return $row->student_id ? $row->student_id : 'N/A';
              })
            ->addColumn('name', function($row) {
              return '<div class="d-flex flex-column">
                        <span class="emp_name text-truncate">'.$row->name.'</span>
                        <small class="emp_post text-truncate text-muted">'.$row->email.'</small>
                      </div>';
            })
            ->addColumn('email', function($row) {
                return $row->email;
            })
            ->addColumn('program_name', function($row) {
                return $row->program_name ? $row->program_name : 'N/A';
            })
            ->addColumn('marks', function($row) {
                return empty($row->marks) ? '-' : formatNumber($row->marks);
            })
            ->addColumn('evaluation_time', function($row) {
                return $row->evaluation_time 
                    ? \Carbon\Carbon::parse($row->evaluation_time)->format('M d, Y h:i A') 
                    : '-';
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
                  $btn = '<a href="'.route('admin.examination.evaluation_marking',$row->assign_exam_student_id).'">
                  <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                  </a>';
                }
                elseif($row->start_time && $row->all_question_one_file_upload)
                {
                  $btn = '<a href="'.route('admin.examination.evaluation_marking',$row->assign_exam_student_id).'">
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
                $btn = ' <a href="'.route('admin.examination.evaluation_marking',$row->assign_exam_student_id).'">
                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">Mark Now</button>
                </a>';
              }
              elseif($row->result_process_status == 'c')
              {
                $btn = ' <a href="'.route('admin.examination.evaluation_marking',$row->assign_exam_student_id).'">
                <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
              </a>';
              }
              else
              {
                $btn = ' <a href="'.route('admin.examination.evaluation_marking',$row->assign_exam_student_id).'">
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
      $this->data['id'] = $id;
      $this->data['exam_details'] = ExaminationModel::from('adm_tran_examination as e')
          ->selectRaw("
            e.examination_id,
            e.name,
            e.exam_type,
            elps.start_time,
            elps.end_time as end_at,
            e.status,
            e.result_publish_type,
            e.result_process_status,
            ec.total_marks,
            c.title,
            COUNT(DISTINCT u1.id) AS total_student,
            COUNT(DISTINCT u2.id) AS total_student_give_exam
          ")
          ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
          ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
          ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
          ->join('users', 'users.id', '=', 'aet.teacher_id')
          ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
          ->leftJoin('adm_tran_assign_exam_teacher_student as aets1', function ($join) {
              $join->on('aets1.examination_id', '=', 'e.examination_id')
                  ->on('aets1.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id');
          })
          ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets1.assign_exam_student_id')
          ->leftJoin('users as u1', function ($join) {
              $join->on('u1.id', '=', 'aes.student_id')
                  ->where('u1.user_type', 's');
          })
          ->leftJoin('adm_tran_assign_exam_teacher_student as aets2', function ($join) {
              $join->on('aets2.examination_id', '=', 'e.examination_id')
                  ->on('aets2.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id');
          })
          ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
              $join->on('aes1.assign_exam_student_id', '=', 'aets2.assign_exam_student_id')
                  ->whereNotNull('aes1.start_time');
          })
          ->leftJoin('users as u2', function ($join) {
              $join->on('u2.id', '=', 'aes1.student_id')
                  ->where('u2.user_type', 's');
          })
   
          ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function($join) {
                $join->on(function($on) {
                $on->whereRaw('elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id')
                ->orWhereRaw('elps.course_structure_content_session_id = aes.course_structure_content_session_id')
                ->orWhereRaw('elps.examination_id = e.examination_id');
              });								
            
          })
        //   ->where('aet.teacher_id', Auth::user()->id)
          ->where('e.client_id', Auth::user()->client_id)
          ->where('e.examination_id', $id)
          ->groupBy('e.examination_id')
          ->first();
          // dd($this->data['exam_details']);

      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();

      if ($exam_type == 'a') {

        // $total_student = DB::table('adm_tran_assign_exam_teacher_student as tc_al')
        //     ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
        //     ->join('users as u', 'u.id', '=', 'aes.student_id')
        //     ->join('adm_tran_course_student as cs', function ($join) {
        //         $join->on('cs.user_id', '=', 'aes.student_id')
        //             ->where('cs.client_id', Auth::user()->client_id)
        //             ->where('cs.is_active', 'y');
        //     })
        //     ->join('adm_trn_course_user as cu', function ($join) {
        //         $join->on('cu.section_id', '=', 'cs.section_id')
        //             ->on('cu.course_id', '=', 'cs.course_id')
        //             ->where('cu.user_id', Auth::user()->id)
        //             ->where('cu.client_id', Auth::user()->client_id)
        //             ->where('cu.is_active', 'y');
        //     })
        //     ->where('tc_al.examination_id', $id)
        //     ->where('tc_al.client_id', Auth::user()->client_id)
        //     ->where('u.user_type', 's')
        //     ->distinct('tc_al.assign_exam_student_id')
        //     ->count('tc_al.assign_exam_student_id');
        $total_student = DB::table('adm_tran_assign_exam_teacher_student as tc_al')
            ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
            ->join('users as u', 'u.id', '=', 'aes.student_id')
            ->join('adm_tran_course_student as cs', function ($join) {
                $join->on('cs.user_id', '=', 'aes.student_id')
                    ->where('cs.client_id', Auth::user()->client_id)
                    ->where('cs.is_active', 'y');
            })
            ->where('tc_al.examination_id', $id)
            ->where('tc_al.client_id', Auth::user()->client_id)
            ->where('u.user_type', 's')
            ->distinct('tc_al.assign_exam_student_id')
            ->count('tc_al.assign_exam_student_id');


        $this->data['exam_details']->total_student = $total_student;

          $this->data['result_details'] = (object)[
              'total_student_result_publish' => DB::table('adm_tran_assign_exam_teacher_student as aets')
                  ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                  ->join('users as u', 'u.id', '=', 'aes.student_id')
                  ->where('aets.examination_id', $id)
                  ->where('u.user_type', 's')
                  ->where('aets.client_id', Auth::user()->client_id)
                  ->where('aets.paper_checking_status', 'c')
                  ->count()
          ];
      } else {
          $this->data['result_details'] = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
              ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
              ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
              ->join('users as u', 'u.id', '=', 'aes.student_id')
              ->where('aets.examination_id', $id)
              ->where('aet.teacher_id', Auth::User()->id)
              ->where('u.user_type', 's')
              ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
              ->first();
      }
      return view(theme_admin.'.check_individual_paper.individual_paper',$this->data);
    }  
  }

   public function evaluation_marking(Request $request, $id)
  {
    // dd(123);
    if(!permissionCheck(['exam_management','All Permission'])){
      //return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    }
    $this->data['download_complete_answer_file'] = '';
    $teacherId = Auth::User()->id;
    $assignExamStudentId = $id;
    ExaminationModel::checkGrammer($assignExamStudentId);
    $exam_method = AssignExamStudentModel::join('adm_tran_examination as e', 'e.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')->where('adm_tran_assign_exam_student.assign_exam_student_id',$assignExamStudentId)->first('e.exam_method')->exam_method;
    // dd($exam_method);
    if($exam_method == 'on') {
      // dd(123);
      $exam_summary = AssignExamStudentModel::fromSub(function ($query) use ($assignExamStudentId) {
        $query->select(
            'us.full_name as student_name',
            'us.user_img as student_img',
            'c.name as course_title',
            'e.examination_id',
            'e.exam_configuration_id',
            'e.name as exam_name',
            'e.name as examination_name',
            'e.exam_type',
            'e.result_process_status',
            'ec.exam_template_type',
            'ec.total_marks',
            'ec.question_type',
            'ec.answer_sheet',
            'aes.assign_exam_student_id',
            'aes.is_upload_one_pdf',
            'aes.is_process_image_to_pdf',
            'e.question_paper_uploaded_file',
            'aes.all_question_one_file_upload',
            'aes.annoted_file',
            'aets.assign_exam_teacher_student_id',
            'aes.all_question_one_comment',
            DB::raw("'Assessment' AS schedule_title"),
            DB::raw("'0' AS examination_schedule_details_id"),
            DB::raw("'Set 1' AS question_paper_set"),
            DB::raw("'0' AS registration_no"),
            DB::raw('SUM(IF(rd.result_details_tab_entry_id, 1, 0)) AS total_checked'),
            DB::raw('COALESCE(SUM(rd.weightage), 0) AS student_score')
        )
        ->from('adm_tran_assign_exam_teacher_student AS aets')
        ->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','aets.assign_exam_student_id')
        ->join('adm_tran_assign_exam_teacher as aet','aet.assign_exam_teacher_id','aets.assign_exam_teacher__id')
        ->join('adm_tran_examination as e','e.examination_id','aets.examination_id')
        ->join('adm_mst_examination_name as en', 'en.examination_name_id', '=', 'e.examination_name_id')
        ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
        ->join('users as ut','ut.id','aet.teacher_id')
        ->join('users as us','us.id','aes.student_id')
        ->leftJoin('adm_tran_result_details_tab_entry AS rd', 'rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
        ->where('aes.assign_exam_student_id', '=', $assignExamStudentId);
    }, 't1')
    ->join('adm_mst_examination_configuration_details AS ecd', 'ecd.examination_configuration_id', '=', 't1.exam_configuration_id')
    ->leftJoin('courses AS c', 'c.id', '=', 'ecd.course_id')
    ->select(
        't1.*',
        DB::raw('SUM(ecd.max_attempt_question) AS total_question'),
        DB::raw('GROUP_CONCAT(DISTINCT c.title) AS course_name')
    )
    ->first();
    // dd($exam_summary);


      $question_groups =  ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
            ->join('adm_tran_examination_question as eq', 'eq.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
            ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
            ->join('adm_mst_examination_configuration', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'ecd.examination_configuration_id')
            ->join('adm_tran_examination', 'adm_tran_examination.exam_configuration_id', '=', 'adm_mst_examination_configuration.examination_configuration_id')
            ->whereIN('q.question_type_id', [6,12])
            ->where('adm_tran_examination.examination_id', $exam_summary->examination_id)
            ->groupBy('ecd.examination_configuration_details_id')
            ->select(
              'ecd.examination_configuration_details_id',
              'ecd.group_name',
              'ecd.max_attempt_question'
            )
            ->get();
            $student_exam_exists = StudentExaminationModel::where('assign_exam_student_id', $exam_summary->assign_exam_student_id)
          ->exists();
          // dd($question_groups);
          // dd($student_exam_exists);
      
    
      if ($student_exam_exists) {
        $questions = StudentExaminationModel::from('adm_tran_student_examination as se');
      } else {
        $questions = StudentExaminationFinalModel::from('adm_tran_student_examination_final as se');
      }

      
      
      $questions = $questions
        ->join('adm_tran_examination_question AS eq', function ($join) use($exam_summary) {
          $join->on('se.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
            ->on('se.question_id', '=', 'eq.question_id')
            ->where('se.assign_exam_student_id', $exam_summary->assign_exam_student_id);
        })
        ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
        ->leftJoin('adm_tran_result_details_tab_entry AS rd', function ($join) use($exam_summary) {
          $join->on('rd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
              ->on('rd.question_id', '=', 'eq.question_id')
              ->where('rd.assign_exam_student_id', $exam_summary->assign_exam_student_id);
        })
        ->leftjoin('adm_tran_student_examination_ai_respone as ai_re','se.student_examination_id','ai_re.student_examination_id')
        ->where('eq.examination_id', $exam_summary->examination_id)
        ->whereIN('q.question_type_id', [6,12])
        ->orderBy('se.sequence_number')
        ->select(
          'eq.examination_question_id',
          'eq.examination_configuration_details_id',
          'eq.question_id',
          'se.sequence_number as label_text',
          'q.question_txt',
          'q.question_img',
          'q.question_type_id',
          'eq.weightage',
          'se.desc_ans1',
          'se.desc_ans2',
          'ai_re.coloured_original_ans1',
          'ai_re.coloured_predicted_ans1',
          'eq.negative_marks',
          DB::raw('IF(rd.result_details_tab_entry_id, 1, 0) AS question_checked'),
          'rd.weightage as student_score'
        )
        ->get();
      // dd($questions);
    } else {





      $exam_summary = AssignExamStudentModel::fromSub(function ($query) use ($assignExamStudentId) {
        $query->select(
            'aes.assign_exam_student_id',
            'e.question_paper_uploaded_file',
            'aes.all_question_one_file_upload',
            'aes.annoted_file',
            'aes.examination_schedule_details_id',
            'frqp.registration_no',
            'e.examination_id',
            'e.exam_type',
            'e.result_process_status',
            'e.exam_configuration_id',
            'ec.exam_template_type',
            'qps.name AS question_paper_set',
            'ec.total_marks',
            DB::raw('SUM(IF(rd.result_details_tab_entry_id, 1, 0)) AS total_checked'),
            DB::raw('COALESCE(SUM(rd.weightage), 0) AS student_score')
        )
        ->from('adm_tran_assign_exam_student AS aes')
        ->join('adm_tran_examination AS e', 'e.examination_id', '=', 'aes.examination_id')
        ->join('adm_mst_examination_configuration AS ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->leftJoin('adm_tran_result_details_tab_entry AS rd', 'rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
        ->join('adm_mst_question_paper_set AS qps', 'qps.question_paper_set_id', '=', 'e.set_name_id')
        ->join('adm_tran_foil_registration_question_papper AS frqp', 'frqp.foil_registration_question_papper_id', '=', 'aes.foil_registration_question_papper_id')
        ->where('aes.assign_exam_student_id', '=', $assignExamStudentId)
        ->groupBy('e.examination_id');
      }, 't1')
     ->join('adm_mst_examination_configuration_details AS ecd', 'ecd.examination_configuration_id', '=', 't1.exam_configuration_id')
     ->leftJoin('courses AS c', 'c.id', '=', 'ecd.course_id')
     ->join('adm_tran_examination_schedule_details AS esd', 'esd.examination_schedule_details_id', '=', 't1.examination_schedule_details_id')
     ->join('adm_tran_examination_schedule AS es', 'es.examination_schedule_id', '=', 'esd.examination_schedule_id')
     ->join('adm_mst_examination_name AS en', 'en.examination_name_id', '=', 'es.examination_name_id')
     ->join('adm_tran_exam_schedule_student AS ess', function ($join) {
       $join->on('ess.examination_schedule_id', '=', 'es.examination_schedule_id')
         ->on('ess.registration_no', '=', 't1.registration_no');
     })
    ->select(
      't1.*',
       DB::raw('SUM(ecd.max_attempt_question) AS total_question'),
       DB::raw('GROUP_CONCAT(DISTINCT c.title) AS course_name'),
      'es.schedule_title',
      'en.name AS examination_name',
      'ess.full_name AS student_name',
       'ess.student_img AS student_img'
     )
    ->first();
        
    $question_groups = ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
      ->select(
        'ecd.examination_configuration_details_id',
        'ecd.group_name',
        'ecd.max_attempt_question'
      )
      ->join('adm_mst_examination_configuration', 'adm_mst_examination_configuration.examination_configuration_id', '=', 'ecd.examination_configuration_id')
      ->join('adm_tran_examination', 'adm_tran_examination.exam_configuration_id', '=', 'adm_mst_examination_configuration.examination_configuration_id')
      ->where('adm_tran_examination.examination_id', $exam_summary->examination_id)
      ->get();
      
      $questions = ExaminationQuestionModel::from('adm_tran_examination_question as eq')
      ->select(
        'eq.examination_question_id',
        'eq.examination_configuration_details_id',
        'eq.question_id',
        DB::raw("CONCAT(qsr.sl_no,'.',COALESCE(CONCAT(qlable.lebel_txt,'.'), ''),eq.off_line_question_sl) AS label_text"),
        'q.question_txt',
        'q.question_img',
        'q.question_type_id',
        'eq.weightage',
        DB::raw("'' AS desc_ans1, '' AS desc_ans2,'' as coloured_original_ans1,'' AS coloured_predicted_ans1"),
        'eq.negative_marks',
        DB::raw('IF(rd.result_details_tab_entry_id, 1, 0) AS question_checked'),
        'rd.weightage as student_score'
      )
      ->join('adm_off_line_question_lebel as qlable', 'qlable.off_line_question_lebel_id', '=', 'eq.off_line_question_lebel_id')
      ->join('adm_off_line_question_sl as qsr', 'qsr.off_line_question_sl_id', '=', 'qlable.off_line_question_sl_id')
      ->join('adm_tran_question as q', 'q.question_id', '=', 'eq.question_id')
      ->leftJoin('adm_tran_result_details_tab_entry AS rd', function ($join) use($exam_summary) {
        $join->on('rd.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
            ->on('rd.question_id', '=', 'eq.question_id')
            ->where('rd.assign_exam_student_id', $exam_summary->assign_exam_student_id);
      })
      ->where('eq.examination_id', $exam_summary->examination_id)
      ->get();     
    }

    $serial_questions = [];
    $question_groups_array = $question_groups->toArray();

    foreach ($question_groups_array as &$question_group) {
        $question_group['questions'] = []; 
        foreach ($questions as $question) {
            if ($question->examination_configuration_details_id == $question_group['examination_configuration_details_id']) {
                $question_group['questions'][] = $question;
                $serial_questions[] = $question;
            }
        }
    }


    $assign_exam_student_details = AssignExamStudentModel::where('assign_exam_student_id', $assignExamStudentId)->first();
        
    $examination_id = $assign_exam_student_details->examination_id;

    $examination_group = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', 'ec.examination_configuration_id')
        ->leftJoin('adm_tran_student_exam_answer_sheet as seas', function($join) use($assignExamStudentId) {
            $join->on('seas.examination_configuration_details_id', '=', 'ecd.examination_configuration_details_id')
                 ->where('seas.assign_exam_student_id', '=', $assignExamStudentId)
                 ->where('seas.is_active', '=', 'y');
        })
        ->where('adm_tran_examination.examination_id', $examination_id)
        ->select(
            'ecd.group_name', 
            'ecd.examination_configuration_details_id', 
            'ecd.examination_configuration_id',
            'seas.document_name',
            'seas.student_exam_answer_sheet_id'
        )
        ->get();
    
        $exam_and_userdetails = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
        ->join('adm_tran_examination as e', 'aes.examination_id', '=', 'e.examination_id')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->join('users as u', 'u.id', '=', 'aes.student_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
        ->where('aes.assign_exam_student_id', $assignExamStudentId)
        ->groupBy('e.examination_id', 'e.name', 'u.full_name', 'c.title', 'elps.start_time', 'e.duration')
        ->select(
            'e.name as exam_name',
            'u.full_name',
            'u.user_img',
            'c.title',
            'elps.start_time',
            'e.duration',
            'e.examination_id'
        )
        ->first();

        foreach($examination_group as $group) {
          $group->download_url = '';
          $group->file_type = '';
          $group->file_name = '';
          
          if (!empty($group->document_name)) {
              if (ImageHelper::file_exists_check('student_exam_answer_sheet/'.$group->document_name)) {
                  $filePath = $group->document_name;
                  $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                  
                  $group->download_url = ImageHelper::file_get_path('student_exam_answer_sheet/'.$filePath) ;
                  $group->file_type = $fileExtension;
                  
                  switch ($fileExtension) {
                      case 'pdf':
                          $group->file_name = $group->group_name . ' Answer Sheet (PDF)';
                          break;
                      case 'png':
                      case 'jpg':
                      case 'jpeg':
                      case 'svg':
                          $group->file_name = $group->group_name . ' Answer Sheet (Image)';
                          break;
                      case 'docx':
                          $group->file_name = $group->group_name . ' Answer Sheet (Word)';
                          break;
                      case 'xlsx':
                          $group->file_name = $group->group_name . ' Answer Sheet (Excel)';
                          break;
                      case 'ppt':
                          $group->file_name = $group->group_name . ' Answer Sheet (PowerPoint)';
                          break;
                      default:
                          $group->file_name = $group->group_name . ' Answer Sheet';
                          break;
                  }
              }
          }
      }
    
    $this->data['exam_and_userdetails'] = $exam_and_userdetails;
    $this->data['examination_group'] = $examination_group;
    $this->data['exam_summary'] = $exam_summary;
    $this->data['exam_method'] = $exam_method;
    $this->data['question_file'] = '';
    $this->data['pdf_file'] = '';
    $this->data['img_file'] = '';
    $this->data['docx_file'] = '';
    $this->data['xlsx_file'] = '';
    $this->data['ppt_file'] = '';

    if(!empty($exam_summary->question_paper_uploaded_file)){
      if(ImageHelper::file_exists_check($exam_summary->question_paper_uploaded_file)){
        $this->data['question_file'] = URL::to('/'). ImageHelper::file_get_path('/'.$exam_summary->question_paper_uploaded_file);
      }
    }
    if(!empty($exam_summary->annoted_file)){
      if(ImageHelper::file_exists_check('student_ans_files/'.$exam_summary->annoted_file)){

        $filePath =  $exam_summary->annoted_file;
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));

        $answerfilePath = $exam_summary->all_question_one_file_upload;

        $this->data['download_complete_answer_file'] =  ImageHelper::file_get_path('student_ans_files/'.$answerfilePath);

        switch ($fileExtension) {
          case 'pdf':
              $this->data['pdf_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'png':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpeg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'svg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'docx':
              $this->data['docx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'xlsx':
              $this->data['xlsx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'ppt':
              $this->data['ppt_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
        }
       
      }
    }
    
      else if (!empty($exam_summary->all_question_one_file_upload)) {
        if(ImageHelper::file_exists_check('student_ans_files/'.$exam_summary->all_question_one_file_upload)){

        $filePath =  $exam_summary->all_question_one_file_upload;
        $fileExtension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $this->data['download_complete_answer_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
        // dd($this->data['download_complete_answer_file']);
        switch ($fileExtension) {
          case 'pdf':
              $this->data['pdf_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'png':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'jpeg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'svg':
            $this->data['img_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
            break;
          case 'docx':
              $this->data['docx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'xlsx':
              $this->data['xlsx_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
          case 'ppt':
              $this->data['ppt_file'] = ImageHelper::file_get_path('student_ans_files/'.$filePath);
              break;
        }
        
        }
      }
   
    $this->data['question_groups'] = $question_groups_array;
    $this->data['questions'] = $serial_questions;
    $this->data['exam_template_type'] = $exam_summary->exam_template_type;

    $this->data['assignExamStudentId'] = $assignExamStudentId;
    if(url()->current() != url()->previous())
    {
      Session::put('exam_marking_back_url',url()->previous());
    }
    $exam_marking_back_url = Session::get('exam_marking_back_url');
    if(!empty($exam_marking_back_url)) {
      $this->data['back_route'] = $exam_marking_back_url;
    } else {
      $this->data['back_route'] = route('admin.index');
    }
    
    if($request->ajax()) 
    {
      $formHtml = view(theme_admin.'check_individual_paper.evaluation_marking_popup',$this->data)->render();
      return \Response::json(['html'=>$formHtml, 'action'=>route('admin.examination.save_evaluation')]);
    }
    else
    {
      //dd($this->data);
      return view(theme_admin.'.check_individual_paper.evaluation_marking',$this->data);
    }
  }

    public function save_evaluation(Request $request)
  {
    $teacherId = Auth::user()->id;
    $assign_exam_student_id = $request->assign_exam_student_id;
    $examination_id = $request->examination_id;
    $exam_configuration_id = $request->exam_configuration_id;
    $examination_schedule_details_id = $request->examination_schedule_details_id;
    $registration_no = $request->registration_no;

    $assign_exam_student = AssignExamStudentModel::find($assign_exam_student_id);
    $assign_exam_teacher_student = AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
        ->where('examination_id', $examination_id)
        ->first();

    $assign_exam_teacher_student_id = $assign_exam_teacher_student->assign_exam_teacher_student_id ?? 0;

    try {
      $questions = $request->questions;

      $examQuestions = ExaminationQuestionModel::where('examination_id', $examination_id)
        ->whereIn('question_id', array_column($questions, 'question_id'))
        ->orderBy('question_id')
        ->get(['question_id', 'examination_configuration_details_id', 'examination_question_id']);

      $examQuestionMap = [];
      foreach ($examQuestions as $eq) {
        $examQuestionMap[$eq->question_id][] = $eq->examination_question_id;
      }

      foreach ($questions as $k => $q) {
        $qid = $q['question_id'];

        if (empty($q['examination_question_id']) && !empty($examQuestionMap[$qid])) {
          $questions[$k]['examination_question_id'] = array_shift($examQuestionMap[$qid]);
        }

        $questions[$k]['question_marks'] = is_numeric($q['question_marks']) ? $q['question_marks'] : 0;
      }

      $questions = array_values($questions); // re-index

      $updated_count = 0;
      $inserted_count = 0;

      foreach ($questions as $question) {
        $marks = floatval($question['question_marks']);
        $weightage = floatval($question['weightage']);

        if ($marks <= 0) {
          $answer_status = 'i';
        } elseif ($marks < $weightage) {
          $answer_status = 'p';
        } else {
          $answer_status = 'c';
        }

        $update_inputs = [
          'weightage' => $marks,
          'answer_status' => $answer_status,
          'updated_by' => $teacherId
        ];

        $result_object = ExaminationResultTabModel::where('assign_exam_teacher_student_id', $assign_exam_teacher_student_id)
          ->where('assign_exam_student_id', $assign_exam_student_id)
          ->where('examination_id', $examination_id)
          ->where('exam_configuration_id', $exam_configuration_id)
          ->where('examination_configuration_details_id', $question['examination_configuration_details_id'])
          ->where('question_id', $question['question_id'])
          ->where('examination_question_id', $question['examination_question_id']);

          if ($result_object->exists()) {
            $existing_record = $result_object->first();
            $updateId = $existing_record->result_details_tab_entry_id;

            $result_object->update($update_inputs);
            ActivityLog::create_activity_log('update', 'Result Details', $updateId);
            $updated_count++;
          } else {
              $insert_inputs = [
                'assign_exam_teacher_student_id' => $assign_exam_teacher_student_id,
                'assign_exam_student_id' => $assign_exam_student_id,
                'examination_id' => $examination_id,
                'exam_configuration_id' => $exam_configuration_id,
                'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                'student_id' => $assign_exam_student->student_id,
                'question_id' => $question['question_id'],
                'examination_question_id' => $question['examination_question_id'],
                'question_type_id' => $question['question_type'],
                'answer_status' => $answer_status,
                'weightage' => $marks,
                'created_by' => $teacherId,
            ];

            $insertId = ExaminationResultTabModel::insertGetId($insert_inputs);
            ActivityLog::create_activity_log('create', 'Result Details', $insertId);
            $inserted_count++;
          }
      }

      AssignExamTeacherStudentModel::where('assign_exam_student_id', $assign_exam_student_id)->where('examination_id', $examination_id)->update(['paper_checking_status' => $request->action_type]);

      $exam_marking_back_url = Session::get('exam_marking_back_url');

      return $request->ajax()
        ? response()->json(['success' => 1, 'message' => "Marks Updated Successfully. Inserted: $inserted_count, Updated: $updated_count", 'redirect_url' => $exam_marking_back_url])
        : redirect($exam_marking_back_url ?? route('admin.examination.evaluation_marking', $assign_exam_student_id))
            ->with('success', "Marks Updated Successfully. Inserted: $inserted_count, Updated: $updated_count");

    } catch (Exception $e) {
        \Log::error('Save Evaluation Error: ' . $e->getMessage());
        return response()->json(['success' => 0, 'message' => 'Something went wrong']);
    }
  }

  public function upload_annotation(Request $request)
  {
    $teacherId = Auth::User()->id;
    $loginrole = RoleModel::where('name',Auth::user()->last_login_role)->first();
    $userRoleId = $loginrole->id;
    $assign_exam_student_id = $request->assign_exam_student_id;
    $annoted_file = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first(['annoted_file'])->annoted_file;
    $newFileName = 'annotation_S'.$teacherId.time();
    if($request->file('pdfFile')) {
      $file = $request->file('pdfFile');
      $filename = ImageHelper::file_upload($file,'student_ans_files',$annoted_file);

      
      //Update DB Data
      $update_data = array(
        'annoted_file' => $filename,
        'question_paper_checker_id' => $userRoleId,
        'updated_by' => $teacherId
      );
      //Update Query
      AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->update($update_data);
      echo 1;
      ActivityLog::create_activity_log('update', 'Assign Exam Student', $assign_exam_student_id);

    }
  }



  public function checkBulkPapers(Request $request, $exam_type, $id)
  {
      $this->data['id'] = $id;
      if(!ExaminationModel::where('examination_id',$id)->exists()) {
        return redirect()->route('admin.index')->withErrors('No examination found from this id');
      }
      $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
      if($exam_method == 'on')
      {
        $exam_details = ExaminationModel::from('adm_tran_examination as e')
            ->selectRaw("
                e.examination_id,
                e.name,
                e.exam_type,
                elps.start_time,
                elps.end_time,
                e.status,
                e.result_publish_type,
                e.result_process_status,
                ec.exam_template_type,
                ec.total_marks,
                c.title,
                COUNT(DISTINCT u1.id) AS total_student,
                COUNT(DISTINCT u2.id) AS total_student_give_exam
            ")
            ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
            ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
            ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
            ->join('users', 'users.id', '=', 'aet.teacher_id') // teacher

            ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')

            // Join to mapping table (teacher to student)
            ->leftJoin('adm_tran_assign_exam_teacher_student as aets1', function ($join) {
                $join->on('aets1.examination_id', '=', 'e.examination_id')
                    ->on('aets1.assign_exam_teacher__id', '=', 'aet.assign_exam_teacher_id');
            })

            // Join assign_exam_student (actual student assignment)
            ->leftJoin('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets1.assign_exam_student_id')
            ->leftJoin('users as u1', function ($join) {
                $join->on('u1.id', '=', 'aes.student_id')
                    ->where('u1.user_type', '=', 's');
            })

            // Filtered exam-started students
            ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
                $join->on('aes1.assign_exam_student_id', '=', 'aets1.assign_exam_student_id')
                    ->whereNotNull('aes1.start_time');
            })
            ->leftJoin('users as u2', function ($join) {
                $join->on('u2.id', '=', 'aes1.student_id')
                    ->where('u2.user_type', '=', 's');
            })

            // Schedule join
            ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
                $join->on('elps.examination_id', '=', 'aes.examination_id')
                    ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                    ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                    ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
            })

            ->where('e.exam_type', $exam_type)
            // ->where('aet.teacher_id', Auth::user()->id)
            ->where('e.client_id', Auth::user()->client_id)
            ->where('e.examination_id', $id)

            ->groupBy('e.examination_id')
            ->first();

        $question_groups = ExaminationConfigurationDetailsModel::from('adm_mst_examination_configuration_details as ecd')
                             ->join('adm_mst_examination_configuration as ec', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                             ->join('adm_tran_examination as e', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                             ->where('e.examination_id',$id)
                             ->get(['ecd.examination_configuration_details_id','ecd.group_name','ecd.max_attempt_question','ecd.total_number_question']);

        // $assign_exam_teacher_id = AssignExamTeacherModel::where('examination_id', $id)
        //                     ->where('teacher_id', Auth::id())
        //                     ->value('assign_exam_teacher_id');

        $students_given_exam_query = collect(DB::select("
          SELECT
            u.fname,
            u.lname,
            u.identification_number,
            u.user_img,
            aes.examination_id,
            e.exam_configuration_id,
            e.examination_id,
            ec.total_marks,
            aes.assign_exam_student_id,
            se.question_id,
            rd.result_details_tab_entry_id,
            rd.weightage AS marks_obtain,
            eq.weightage AS question_weightage
          FROM
            adm_tran_assign_exam_teacher_student AS aets
          JOIN adm_tran_assign_exam_student AS aes ON aes.assign_exam_student_id = aets.assign_exam_student_id
          JOIN adm_tran_examination AS e ON e.examination_id = aes.examination_id
          JOIN adm_mst_examination_configuration AS ec ON ec.examination_configuration_id = e.exam_configuration_id
          JOIN users AS u ON u.id = aes.student_id AND u.user_type = 's'
          JOIN adm_tran_student_examination AS se ON aes.assign_exam_student_id = se.assign_exam_student_id
          JOIN adm_tran_examination_question AS eq ON eq.question_id = se.question_id AND eq.examination_id = aes.examination_id
          LEFT JOIN adm_tran_result_details_tab_entry AS rd ON rd.assign_exam_student_id = se.assign_exam_student_id
              AND rd.examination_configuration_details_id = se.examination_configuration_details_id
              AND rd.question_id = se.question_id
          WHERE aets.examination_id = :exam_id
            -- AND aets.assign_exam_teacher__id = :assign_exam_teacher_id
            AND aes.end_at IS NOT NULL
        ", [
          'exam_id' => $id
        //   'assign_exam_teacher_id' => $assign_exam_teacher_id
        ]));
        // dd($students_given_exam_query);


        $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
          $first = $items->first();
          $data = [
            'assign_exam_student_id' => $first->assign_exam_student_id,
            'student_id' => $first->identification_number,
            'student_name' => $first->fname.' '.substr($first->lname,0,1),
            'student_image' => $first->user_img,
            'total_question_weightage' => $first->total_marks,
            'total_marks_obtain' => $items->sum('marks_obtain')
          ];
          foreach ($items->values() as $i => $item) {
            $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
            $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
          }
          return $data;
        })->values();

        $questions = ExaminationQuestionModel::where('examination_id', $id)->get();
      }
      //dd($students_given_exam);
      $this->data['exam_details'] = $exam_details;
      // dd($this->data['exam_details']);
      $this->data['question_groups'] = $question_groups;
      $this->data['questions'] = $questions;
      $this->data['students_given_exam'] = $students_given_exam;
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                // ->where('user_id', Auth::user()->id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();
      return view(theme_admin.'.check_individual_paper.check_bulk_paper',$this->data);
  }

  private function updateStudentEndTime($examination_id)
  {
    try {
      // Get current timestamp using Carbon
      $current_time = \Carbon\Carbon::now();
      
      // Update end_at for students where current time > scheduled end time and end_at is null
      AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
            $join->on('elps.examination_id', '=', 'aes.examination_id')
                ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
        })
        ->where('aes.examination_id', $examination_id)
        ->where('elps.end_time', '<', $current_time)
        ->whereNull('aes.end_at')
        ->whereNotNull('aes.start_time')
        ->update([
            'aes.end_at' => DB::raw('elps.end_time'),
            'aes.updated_at' => $current_time
        ]);
        
    } catch (Exception $e) {
      // Log the error but don't break the main functionality
      \Log::error('Error updating student end time: ' . $e->getMessage());
    }
  }

  public function checkEditBulkPapers(Request $request, $exam_type, $id)
  {
    $this->data['id'] = $id;
    $exam_method = ExaminationModel::where('examination_id',$id)->first('exam_method')->exam_method;
    if($exam_method == 'on')
    {
      $exam_details = ExaminationModel::from('adm_tran_examination as e')
                        ->selectRaw("
                          e.examination_id,
                          e.name,
                          e.exam_type,
                          elps.start_time,
                          elps.end_time,
                          e.status,
                          e.result_publish_type,
                          e.result_process_status,
                          ec.total_marks,
                          c.title,
                          COUNT(DISTINCT aes.student_id) AS total_student,
                          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
                      ")
                      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
                      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
                      ->join('users', 'users.id', '=', 'aet.teacher_id')
                      ->leftJoin('courses as c', 'c.id', '=', 'ecd.course_id')
                      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
                      ->leftJoin('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

                          $join->on('elps.examination_id', '=', 'aes.examination_id')
                  
                               ->orOn('elps.course_structure_content_session_id', '=', 'aes.course_structure_content_session_id')
                  
                               ->orOn('elps.routine_lesson_plan_session_id', '=', 'aes.routine_lesson_plan_session_id')
                  
                               ->orOn('elps.course_survey_header_id', '=', 'aes.course_survey_header_id');
                  
                        })
                        ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
                          $join->on('aes1.examination_id', '=', 'e.examination_id')
                              ->whereNotNull('aes1.start_time');
                        })
                        ->where('e.exam_type', '=', $exam_type)
                        // ->where('aet.teacher_id', '=', Auth::User()->id)
                        ->where('e.client_id', '=', Auth::User()->client_id)
                        ->where('e.examination_id', '=', $id)
                        ->groupBy('e.examination_id')
                        ->first();
      
      $students_given_exam_query = collect(DB::select("SELECT
        u.fname,
        u.lname,
        u.identification_number,
        u.user_img,
        aes.examination_id,
        aes.student_id,
        e.exam_configuration_id,
        ec.total_marks,
        aes.assign_exam_student_id,
        se.question_id,
        se.examination_configuration_details_id,
        rd.result_details_id,
        rd.weightage AS marks_obtain,
        eq.weightage AS question_weightage
      FROM `adm_tran_assign_exam_student` AS aes
      JOIN `adm_tran_examination` AS e ON e.examination_id = aes.examination_id
      JOIN `adm_mst_examination_configuration` as ec ON ec.examination_configuration_id = e.exam_configuration_id
      JOIN `users` AS u ON u.id = aes.student_id AND u.user_type = 's'
      JOIN `adm_tran_student_examination` AS se ON aes.assign_exam_student_id = se.assign_exam_student_id
      JOIN `adm_tran_examination_question` AS eq ON eq.question_id = se.question_id AND eq.examination_id = aes.examination_id
      LEFT JOIN `adm_tran_result_details` AS rd ON rd.assign_exam_student_id = se.assign_exam_student_id AND rd.examination_configuration_details_id = se.examination_configuration_details_id AND rd.question_id = se.question_id
      WHERE aes.`examination_id` = $id AND aes.`end_at` IS NOT NULL"));

      $students_given_exam = $students_given_exam_query->groupBy('assign_exam_student_id')->map(function ($items) {
        $first = $items->first();
        $data = [
          'examination_id' => $first->examination_id,
          'exam_configuration_id' => $first->exam_configuration_id,
          'assign_exam_student_id' => $first->assign_exam_student_id,
          'student_id' => $first->student_id,
          'student_unique_id' => $first->identification_number,
          'student_name' => $first->fname.' '.$first->lname,
          'student_image' => $first->user_img,
          'total_question_weightage' => $first->total_marks,
          'total_marks_obtain' => $items->sum('marks_obtain')
        ];
        foreach ($items->values() as $i => $item) {
          $data["examination_configuration_details_id_" . $item->question_id] = $item->examination_configuration_details_id;
          $data["question_weightage_" . $item->question_id] = $item->question_weightage ?? 0;
          $data["marks_obtain_" . $item->question_id] = $item->marks_obtain ?? 0;
        }
        return $data;
      })->values();

      $questions = ExaminationQuestionModel::from('adm_tran_examination_question as eq')
                     ->join('adm_tran_question as q', 'q.question_id','eq.question_id')
                     ->where('eq.examination_id', $id)->get(['eq.*','q.question_type_id']);
    }
    //dd($students_given_exam);
    $this->data['exam_details'] = $exam_details;
    $this->data['questions'] = $questions;
    $this->data['students_given_exam'] = $students_given_exam;
    $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                    ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                    ->join('users', 'users.id', '=', 'cu.user_id')
                    ->where('cu.client_id', Auth::user()->client_id)
                    ->whereIn('cu.course_id', function ($query) {
                        $query->select('course_id')
                              ->from('adm_trn_course_user')
                            //   ->where('user_id', Auth::user()->id)
                              ->where('client_id', Auth::user()->client_id);
                    })
                    ->whereNotNull('cu.section_id')
                    ->groupBy('cu.section_id', 'sec.name')
                    ->select('cu.section_id', 'sec.name')
                    ->get();
    $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                          ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                          ->first();
    return view(theme_admin.'.check_individual_paper.edit_bulk_papers',$this->data);
  }

  public function saveBulkPapers(Request $request, $exam_type, $id)
  {
    $exam_details = ExaminationModel::where('examination_id',$id)->first();
    if($request->isMethod('post')) {
      DB::beginTransaction();
      try {
        $teacherId = Auth::User()->id;
        if (!empty($request->student_marks)) {
          foreach($request->student_marks as $student_marks)
          {
            foreach($student_marks['questions'] as $question)
            {
              if((int)$question['question_marks']<=0) {
                $answer_status = 'i';
              } else if($question['question_marks']<$question['question_weightage']) {
                $answer_status = 'p';
              } else {
                $answer_status = 'c';
              }
              $insert_inputs = [
                'assign_exam_student_id' => $student_marks['assign_exam_student_id'],
                'examination_id' => $student_marks['examination_id'],
                'exam_configuration_id' => $student_marks['exam_configuration_id'],
                'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                'student_id' => $student_marks['student_id'],
                'question_id' => $question['question_id'],
                'question_type_id' => $question['question_type'],
                'answer_status' => $answer_status,
                'weightage' => $question['question_marks'],
                'created_by' => $teacherId
              ];
              $update_inputs = [
                'weightage' => $question['question_marks'],
                'answer_status' => $answer_status,
                'updated_by' => $teacherId
              ];
              $result_object = ExaminationResultDetailsModel::where('assign_exam_student_id',$student_marks['assign_exam_student_id'])->where('question_id',$question['question_id']);
              if($result_object->exists())
              {
                //dd($update_inputs);
                $updateId = $result_object->first()->result_details_id;
                $result_object->update($update_inputs);
                //ActivityLog::create_activity_log('update', 'Result Details', $updateId);
              }
              else
              {
                $insertId = ExaminationResultDetailsModel::create($insert_inputs)->result_details_id;

                //ActivityLog::create_activity_log('create', 'Result Details', $insertId); 
              }
            }
            /*update status :  p = Partial Complete, c = Complete*/
            AssignExamTeacherStudentModel::where('assign_exam_student_id',$student_marks['assign_exam_student_id'])->where('examination_id',$student_marks['examination_id'])->update(['paper_checking_status'=>'c']);
          }
        }
        DB::commit();
        Session::flash('success',trans('flash.Updated',['module'=>'Bulk Marks Entry']));
        Session::flash('success_details',trans('flash.UpdatedSuccessfully',['title'=> $exam_details->name]));
        return redirect()->route('admin.checkBulkPapers',[$exam_details->exam_type, $id]);
      }
      catch(Exception $e) {
        DB::rollback(); 
        return back();
      }
    }
  }

  public function marksEdit(Request $request, $student_id = null)
  {
      if ($request->ajax()) {
          $student_data = null;
          $questions = [];
          $exam_details = null;
          
          if ($student_id) {
              // Get student exam data
              $student_data = AssignExamStudentModel::from('adm_tran_assign_exam_student as aes')
                  ->join('users as u', 'u.id', '=', 'aes.student_id')
                  ->join('adm_tran_examination as e', 'e.examination_id', '=', 'aes.examination_id')
                  ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
                  ->where('aes.assign_exam_student_id', $student_id)
                  ->select(
                      'aes.*',
                      'u.fname', 'u.lname', 'u.identification_number',
                      'e.name as exam_name', 
                      'e.exam_configuration_id',
                      'e.exam_method',
                      'ec.total_marks'
                  )
                  ->first();
              
              if ($student_data) {
                  // Calculate total score for the student
                  $total_score = ExaminationResultTabModel::where('assign_exam_student_id', $student_id)
                      ->sum('weightage');
                  
                  // Add score to student data
                  $student_data->student_score = $total_score ?? 0;
                  
                  // Get questions and marks for this student - SIMPLIFIED QUERY
                  $questions = StudentExaminationModel::from('adm_tran_student_examination as se')
                      ->join('adm_tran_examination_question as eq', function($join) use ($student_data) {
                          $join->on('eq.question_id', '=', 'se.question_id')
                              ->where('eq.examination_id', $student_data->examination_id);
                      })
                      ->join('adm_tran_question as q', 'q.question_id', '=', 'se.question_id')
                      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_details_id', '=', 'se.examination_configuration_details_id')
                      ->leftJoin('adm_tran_result_details_tab_entry as rd', function($join) use ($student_id) {
                          $join->on('rd.question_id', '=', 'se.question_id')
                              ->on('rd.examination_configuration_details_id', '=', 'se.examination_configuration_details_id')
                              ->where('rd.assign_exam_student_id', $student_id);
                      })
                      ->where('se.assign_exam_student_id', $student_id)
                      ->select(
                          'se.question_id',
                          'se.examination_configuration_details_id',
                          'eq.weightage as question_weightage',
                          'ecd.group_name',
                          'q.question_type_id',
                          'rd.weightage as marks_obtain',
                          'rd.result_details_tab_entry_id'
                      )
                      ->orderBy('ecd.group_name')
                      ->orderBy('se.question_id')
                      ->get();
                  
                  // Group questions by section
                  $questions_by_section = $questions->groupBy('group_name')->map(function($group) {
                      return $group->map(function($question) {
                          return $question->toArray();
                      });
                  });
              }
          }
          
          $formHtml = view(theme_admin.'.check_individual_paper.marks_edit', compact('student_data', 'questions_by_section'))->render();
          return response()->json([
              'html' => $formHtml,
              'action' => route('admin.examination.save_marks_edit')
          ]);
      }
      
      return response()->json(['error' => 'Invalid request']);
  }

  public function save_marks_edit(Request $request)
  {
      $teacherId = Auth::User()->id;
      $assign_exam_student_id = $request->assign_exam_student_id;
      $examination_id = $request->examination_id;
      $exam_configuration_id = $request->exam_configuration_id;
      $examination_schedule_details_id = $request->examination_schedule_details_id;
      $registration_no = $request->registration_no;
      $assign_exam_student = AssignExamStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->first();
      
      try {
          foreach($request->questions as $question)
          {
              if((int)$question['question_marks']<=0) {
                  $answer_status = 'i';
              } else if($question['question_marks']<$question['weightage']) {
                  $answer_status = 'p';
              } else {
                  $answer_status = 'c';
              }
              
              $insert_inputs = [
                  'assign_exam_student_id' => $assign_exam_student_id,
                  'examination_id' => $examination_id,
                  'exam_configuration_id' => $exam_configuration_id,
                  'examination_configuration_details_id' => $question['examination_configuration_details_id'],
                  'student_id' => $assign_exam_student->student_id ? $assign_exam_student->student_id : 0,
                  'question_id' => $question['question_id'],
                  'question_type_id' => $question['question_type'],
                  'answer_status' => $answer_status,
                  'weightage' => $question['question_marks'],
                  'created_by' => $teacherId
              ];
              
              $update_inputs = [
                  'weightage' => $question['question_marks'],
                  'answer_status' => $answer_status,
                  'updated_by' => $teacherId
              ];
              
              $result_object = ExaminationResultTabModel::where('assign_exam_student_id',$assign_exam_student_id)->where('question_id',$question['question_id']);
              
              if($result_object->exists())
              {
                  $updateId = $result_object->first()->result_details_id;
                  $result_object->update($update_inputs);
                  ActivityLog::create_activity_log('update', 'Result Details', $updateId);
              }
              else
              {
                  $insertId = ExaminationResultTabModel::create($insert_inputs)->result_details_id;
                  ActivityLog::create_activity_log('create', 'Result Details', $insertId); 
              }
          }
          
          /*update status :  p = Partial Complete, c = Complete*/
          AssignExamTeacherStudentModel::where('assign_exam_student_id',$assign_exam_student_id)->where('examination_id',$examination_id)->update(['paper_checking_status'=>$request->action_type]);
          
          $total_marks = ExaminationResultTabModel::select(DB::raw('SUM(weightage) AS total_marks'))
                          ->where('assign_exam_student_id',$assign_exam_student_id)->first('total_marks')->total_marks;
          
          if($total_marks)
          {
              $result_final_object = Tab2::where('examination_schedule_details_id',$examination_schedule_details_id)
                                      ->where('registration_no',$registration_no);
              
              $insert_tab2_inputs = [
                  'examination_schedule_details_id' => $examination_schedule_details_id,
                  'registration_no' => $registration_no,
                  'marks_type' => 't',
                  'marks' => $total_marks,
                  'client_id' => Auth::User()->client_id,
                  'created_by' => $teacherId
              ];
              
              $update_tab2_inputs = [
                  'marks' => $total_marks,
                  'updated_by' => $teacherId
              ];
              
              if($result_final_object->exists())
              {
                  $result_final_object->update($update_tab2_inputs);
                  ActivityLog::create_activity_log('update', 'Tab2 Details', '-100');
              }
              else if($examination_schedule_details_id > 0)
              {
                  $insertId = Tab2::create($insert_tab2_inputs)->tab2_id;
                  ActivityLog::create_activity_log('create', 'Tab2 Details', $insertId); 
              }
              
          }        
          
          // Always return JSON response for modal
          if($request->ajax()) 
          {
              $data['success'] = 1;
              $data['message'] = 'Marks Updated Successfully';
              $data['reload'] = true; // Flag to reload the page or refresh data
              return Response::json($data);
          }
          else
          {
              Session::flash('success',trans('flash.Done',['module'=>'Marks Edit']));
              Session::flash('success_details',trans('flash.CompletedSuccessfully',['title'=> 'Marks Edit']));
              return redirect()->back();
          }
      }
      catch(Exception $e)
      {
          if($request->ajax()) 
          {
              return Response::json(['success' => 0, 'message' => 'Error occurred while saving marks']);
          }
          return redirect()->back()->with('error', 'Error occurred while saving marks');
      }
  }

  public function studentSummary(Request $request, $id)
{
    if ($request->ajax()) 
    {
        $sort_by = $request->sort_by;
        $section = $request->section;
        $status  = $request->status;
        $search  = $request->search;

        try {

            $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
                ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {
                    $join->on('elps.examination_id', '=', 'adm_tran_examination.examination_id');
                })
                ->select(
                    'ec.examination_configuration_id',
                    'adm_tran_examination.examination_id',
                    'adm_tran_examination.name',
                    'elps.start_time as schedule',
                    'adm_tran_examination.result_process_status',
                    DB::raw('ec.total_marks as marks'),
                    DB::raw('SUM(ec.duration) as duration')
                )
                ->groupBy('adm_tran_examination.examination_id')
                ->having('adm_tran_examination.examination_id', $id);

            $examinations = DB::table('adm_tran_assign_exam_student as aes')
                ->join('users as u', 'u.id', '=', 'aes.student_id')
                ->joinSub($t_s_status, 't_s_status', function ($join) {
                    $join->on('t_s_status.examination_id', '=', 'aes.examination_id');
                })
                ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'aes.assign_exam_student_id')
                ->leftJoin('adm_tran_course_student as cs', function ($join) {
                    $join->on('cs.user_id', '=', 'aes.student_id')
                         ->where('cs.client_id', Auth::user()->client_id)
                         ->where('cs.is_active', 'y');
                })
                ->select(
                    'aes.assign_exam_student_id',
                    DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
                    'u.email',
                    'aes.paper_checking_status as is_active',
                    DB::raw("'-' as ranking"),
                    't_s_status.marks as total_marks',
                    'aes.end_at',
                    't_s_status.result_process_status',
                    DB::raw("COALESCE(SUM(rd.weightage),0) as student_marks"),
                    DB::raw("CONCAT(COALESCE(SUM(rd.weightage),0), '/', t_s_status.marks) as marks")
                )
                ->where('aes.examination_id', $id)
                ->where('u.user_type', 's');

            if(isset($search['value']) && $search['value']) {
                $examinations->where(function($q) use ($search) {
                    $q->where('u.fname','like','%'.$search['value'].'%')
                      ->orWhere('u.lname','like','%'.$search['value'].'%')
                      ->orWhere('u.email','like','%'.$search['value'].'%');
                });
            }

            if($section) {
                $examinations->where('cs.section_id', $section);
            }

            if($status) {
                if($status == 'um') {
                    $examinations->where('aes.paper_checking_status','n')
                                 ->whereNotNull('aes.end_at');
                } 
                else if($status == 'ns') {
                    $examinations->where('aes.paper_checking_status','n')
                                 ->whereNull('aes.end_at');
                } 
                else if($status == 'im') {
                    $examinations->where('aes.paper_checking_status','p');
                } 
                else {
                    $examinations->where('aes.paper_checking_status','c');
                }
            }

            $examinations->groupBy('aes.assign_exam_student_id');

            if($sort_by) {
                if($sort_by == 'name_asc') {
                    $examinations->orderBy('u.fname', 'ASC');
                } 
                else if($sort_by == 'name_desc') {
                    $examinations->orderBy('u.fname', 'DESC');
                } 
                else if($sort_by == 'score_asc') {
                    $examinations->orderBy('student_marks', 'ASC');
                } 
                else if($sort_by == 'score_desc') {
                    $examinations->orderBy('student_marks', 'DESC');
                }
            } else {
                $examinations->orderBy('aes.paper_checking_status', 'DESC');
            }

            $examinations = $examinations->get();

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
                            return '<span class="badge bg-label-warning">Unmarked</span>';
                        }
                        else
                        {
                            return '<span class="badge bg-label-danger">Not Submitted</span>';
                        }
                    }
                    elseif($row->is_active == 'p')
                    {
                        return '<span class="badge bg-label-success">In Progress</span>';
                    }
                    else
                    {
                        return '<span class="badge bg-label-success">Marked</span>';
                    }
                })
                ->addColumn('action', function($row){
                    return '<a href="'.route("teacher.assessment",$row->assign_exam_student_id).'">
                                <button type="button" class="btn btn-primary btn-sm waves-effect waves-light">
                                    Mark Now
                                </button>
                            </a>';
                })
                ->rawColumns(['name','is_active','action'])
                ->make(true);

        } catch(Exception $e) {
            return response()->json(['error' => $e->getMessage()]);
        }
    }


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
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
        ")
        ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', 'elps.examination_id', '=', 'e.examination_id')
        ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
        ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
            $join->on('aes1.examination_id', '=', 'e.examination_id')
                 ->whereNotNull('aes1.start_time');
        })
        ->where('e.exam_type', 'a')
        ->where('e.client_id', Auth::user()->client_id)
        ->where('e.examination_id', $id)
        ->groupBy('e.examination_id')
        ->first();

    $this->data['sections'] = DB::table('adm_tran_course_student as cs')
        ->join('adm_mst_section as sec', 'sec.section_id', '=', 'cs.section_id')
        ->where('cs.client_id', Auth::user()->client_id)
        ->groupBy('cs.section_id', 'sec.name')
        ->select('cs.section_id', 'sec.name')
        ->get();

    $this->data['result_details'] = DB::table('adm_tran_assign_exam_student as aes')
        ->where('aes.examination_id', $id)
        ->selectRaw('SUM(IF(aes.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
        ->first();

    return view(theme_admin.'.check_individual_paper.student_exam_list', $this->data);
}

  public function assessment(Request $request,$assign_exam_teacher_student_id)
  {
    $assign_exam_student_id =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
                      ->join('adm_tran_assign_exam_student as aes','aes.assign_exam_student_id','aets.assign_exam_student_id')
                      ->where('aets.assign_exam_teacher_student_id',$assign_exam_teacher_student_id)
                      ->first('aes.assign_exam_student_id')->assign_exam_student_id;
    return redirect(Route('admin.examination.evaluation_marking',$assign_exam_student_id));
  }

  public function publishResult(Request $request)
  {
    DB::beginTransaction();
    try {
       $examination_id = $request->examination_id;
       $examination_details = ExaminationModel::where('examination_id',$examination_id)->first();
         /*$update_inputs = [
          'result_process_status' => 'c',
          'updated_by' => Auth::User()->id
        ];
        DB::table('adm_tran_examination')->where('examination_id',$examination_id)->update($update_inputs);*/
        // For result process //
        ExaminationResultDetailsModel::prepare_exam_result($examination_id);
        
        ActivityLog::create_activity_log('publish result', 'Examination Result Details', $examination_id);
        DB::commit();
        if($request->ajax()) 
        {
          return \Response::json(['status' => 'true', 'success'=> 'Result Published', 'success_details'=> 'Result Published for '.$examination_details->name]);
        }
        else
        {
          Session::flash('success','Result Published');
          Session::flash('success_details','Result Published for '.$examination_details->name);
          return back();
          //return redirect()->route('teacher.assignments');
        }
    }   
    catch(Exception $e) {   
        DB::rollback(); 
        return back();
    }
  }


    public function studentSummarylist(Request $request,$id)
  {
    if ($request->ajax()) 
    {
      $sort_by = $request->sort_by;
      $section = $request->section;
      $status = $request->status;
      $search = $request->search;
      try
      {
        // Step 1: Subquery for t_s_status
        $t_s_status = ExaminationModel::join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'adm_tran_examination.exam_configuration_id')
        ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
        ->join('adm_tran_assign_exam_teacher as et', function ($join) {
            $join->on('et.examination_id', '=', 'adm_tran_examination.examination_id')
                ->where('et.teacher_id', Auth::User()->id);
        })
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

          $join->on('elps.examination_id', '=', 'et.examination_id')
  
               ->orOn('elps.course_structure_content_session_id', '=', 'et.course_structure_content_session_id')
  
               ->orOn('elps.routine_lesson_plan_session_id', '=', 'et.routine_lesson_plan_session_id')
  
               ->orOn('elps.course_survey_header_id', '=', 'et.course_survey_header_id');
  
        })
        ->select(
            'ec.examination_configuration_id',
            'adm_tran_examination.examination_id',
            'adm_tran_examination.name',
            'elps.start_time as SCHEDULE',
            'adm_tran_examination.result_process_status',
            DB::raw('ec.total_marks as marks'),
            DB::raw('SUM(ec.duration) as duration')
        )
        ->groupBy('adm_tran_examination.examination_id')
        ->having('adm_tran_examination.examination_id', $id);

        // Step 2: Main Query
        $examinations = AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as tc_al')
          ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->join('users as u', 'u.id', '=', 'aes.student_id')
          ->joinSub($t_s_status, 't_s_status', function ($join) {
              $join->on('t_s_status.examination_id', '=', 'tc_al.examination_id');
          })
          ->leftJoin('adm_tran_result_details as rd', 'rd.assign_exam_student_id', '=', 'tc_al.assign_exam_student_id')
          ->leftJoin('adm_tran_course_student as cs', function ($join) use ($id) {
            $join->on('cs.user_id', '=', 'aes.student_id')
              ->where('cs.course_id', $id);
          })
          ->select(
              'tc_al.assign_exam_teacher_student_id',
              'tc_al.assign_exam_student_id',
              DB::raw("CONCAT(u.fname, ' ', IF(u.mname, CONCAT(u.mname, ' '), ''), u.lname) as name"),
              'u.email',
              'tc_al.paper_checking_status as is_active',
              DB::raw("'-' as ranking"),
              't_s_status.marks as total_marks',
              'aes.end_at',
              't_s_status.result_process_status',
              DB::raw("SUM(rd.weightage) as student_marks"),
              DB::raw("CONCAT(SUM(rd.weightage), '/', t_s_status.marks) as marks")
          )
          ->where('tc_al.examination_id', $id);
          if(isset($search['value']) && $search['value']) {
            $examinations = $examinations->where('u.fname','like','%'.$search['value'].'%');
          }
          if($section) {
            $examinations = $examinations->where('cs.section_id',$section);
          }
          if($status) {
            if($status == 'um') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNotNull('aes.end_at');
            } else if($status == 'ns') {
              $examinations = $examinations->where('tc_al.paper_checking_status','n')->whereNull('aes.end_at');
            } else if($status == 'im') {
              $examinations = $examinations->where('tc_al.paper_checking_status','p');
            } else {
              $examinations = $examinations->where('tc_al.paper_checking_status','c');
            }
          }
          $examinations = $examinations->groupBy('tc_al.assign_exam_student_id');
          if($sort_by) {
            if($sort_by == 'name_asc') {
              $examinations = $examinations->orderBy('u.fname', 'ASC');
            } else if($sort_by == 'name_desc') {
              $examinations = $examinations->orderBy('u.fname', 'DESC');
            } else if($sort_by == 'score_asc') {
              $examinations = $examinations->orderBy('student_marks', 'ASC');
            } else if($sort_by == 'score_desc') {
              $examinations = $examinations->orderBy('student_marks', 'DESC');
            }
          } else {
            $examinations = $examinations->orderBy('tc_al.paper_checking_status', 'DESC');
          }
          $examinations = $examinations->get();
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
                elseif($row->result_process_status == 'c')
                {
                  $btn = ' <a href="'.route("teacher.assessment",$row->assign_exam_teacher_student_id).'">
                  <button type="button" class="btn btn-label-primary btn-sm waves-effect waves-light">View Result</button>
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
          c.title,
          COUNT(DISTINCT aes.student_id) AS total_student,
          COUNT(DISTINCT aes1.student_id) AS total_student_give_exam
      ")
      ->join('adm_mst_examination_configuration as ec', 'ec.examination_configuration_id', '=', 'e.exam_configuration_id')
      ->join('adm_mst_examination_configuration_details as ecd', 'ecd.examination_configuration_id', '=', 'ec.examination_configuration_id')
      ->join('courses as c', 'c.id', '=', 'ecd.course_id')
      ->join('adm_tran_assign_exam_teacher as aet', 'aet.examination_id', '=', 'e.examination_id')
      ->join('users', 'users.id', '=', 'aet.teacher_id')
      ->leftJoin('adm_tran_assign_exam_student as aes','aes.examination_id', '=', 'e.examination_id')
      ->leftJoin('adm_tran_assign_exam_student as aes1', function ($join) {
        $join->on('aes1.examination_id', '=', 'e.examination_id')
            ->whereNotNull('aes1.start_time');
      })
      ->where('e.exam_type', '=', 'a')
      ->where('aet.teacher_id', '=', Auth::User()->id)
      ->where('e.client_id', '=', Auth::User()->client_id)
      ->where('e.examination_id', '=', $id)
      ->groupBy('e.examination_id')
      ->first();

      
      $this->data['sections'] = CourseUser::from('adm_trn_course_user as cu')
                      ->leftJoin('adm_mst_section as sec', 'sec.section_id', '=', 'cu.section_id')
                      ->join('users', 'users.id', '=', 'cu.user_id')
                      ->where('cu.client_id', Auth::user()->client_id)
                      ->whereIn('cu.course_id', function ($query) {
                          $query->select('course_id')
                                ->from('adm_trn_course_user')
                                ->where('user_id', Auth::user()->id)
                                ->where('client_id', Auth::user()->client_id);
                      })
                      ->whereNotNull('cu.section_id')
                      ->groupBy('cu.section_id', 'sec.name')
                      ->select('cu.section_id', 'sec.name')
                      ->get();
      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')->where('aets.examination_id',$id)
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      //dd($this->data['exam_details']);
      return view(theme_teacher.'.assignments.student_exam',$this->data);
    }  

  }

}