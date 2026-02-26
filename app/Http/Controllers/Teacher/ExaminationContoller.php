<?php

namespace App\Http\Controllers\Teacher;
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
use App\SectionModel;



class ExaminationContoller extends Controller
{
    
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */


  public function indexBack(Request $request)
  {

    if ($request->ajax()) {
    $programs = ProgramModel::where('client_id', '=' , Auth::User()->client_id)
                      ->selectRaw("program_id, name, is_active, 'Semister II +5 more' AS terms")
                      ->get();
    return DataTables::of($programs)
      ->addIndexColumn()

       ->addColumn('duration', function($row){
                  $btn1 = '<p>satyajit</p>';
                  return $btn1;
              })
              ->addColumn('marks', function($row){
                  $btn1 = '<p>satyajit2</p>';
                 
                  return $btn1;
              })

      ->addColumn('action', function($row){
          $btn = '<div class="d-inline-block">
                    <a href="javascript:void(0);" class="btn btn-sm btn-icon dropdown-toggle hide-arrow" data-bs-toggle="dropdown" aria-expanded="false"><i class="text-primary ti ti-dots-vertical"></i></a>
                    <div class="dropdown-menu dropdown-menu-end m-0">
                      <a href="javascript:;" class="dropdown-item change-status" data-id="'.$row->program_id.'" data-inverse-status="'.($row->is_active=='n' ? "y" : "n").'">'.($row->is_active=='n' ? "Activate" : "Inactivate").'</a>
                      <div class="dropdown-divider"></div>
                      <form class="form-delete" id="form_delete_'.$row->program_id.'" data-title="'.$row->name.'" action="'.route("courseprogram.delete",$row->program_id).'" method="post">
                      '.csrf_field().'
                      <button type="submit" class="dropdown-item text-danger">Delete</button>
                      </form>
                    </div>
                  </div>';
          $btn.= '<a href="'.route('courseprogram.update',$row->program_id).'" class="btn btn-sm btn-icon item-edit"><i class="text-primary ti ti-pencil"></i></a>';
          return $btn;
      })
       ->rawColumns(['duration','marks','action'])
      ->make(true);
    } 
    else 
    {
      /*
      if(!(Gate::check('All Permission') || Gate::check('course.program.index')))
      {
        return redirect()->back()->withErrors(trans('flash.NoPermission'));
      }
      */

      $this->data['alloted_papers']=User::getAllotedPapers(Auth::User()->id);

      $this->data['complete_papers']=User::getCompletePapers(Auth::User()->id);

      $this->data['not_complete_papers']=User::getNotCompletePapers(Auth::User()->id);


      $this->data['course_list'] = Course::getTeacherAssignCourse(Auth::User()->id);

      $this->data['examination_list'] = ExaminationModel::getUserExamination(Auth::User()->id);

      $this->data['courses'] = Course::all();
      return view(view_teacher.'.examination.index',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  
  }


  public function index(Request $request)
  {


    // if(!permissionCheck(['exam_management','All Permission'])){
    //   return redirect(Route('admin.index'))->withErrors(trans('flash.NoPermission'));
    // }
    if ($request->ajax()) {



      $rawExaminations = DB::select("

      SELECT
      ec.examination_configuration_id,
      adm_tran_examination.examination_id,
      `adm_tran_examination`.`name`,
      elps.start_time AS schedule,
      elps.examination_lesson_plan_schedule_id,
      elps.end_time AS schedule_end,
      CASE 
      when t_s_status._status='n' THEN 'n'
      when t_s_status._status='c' THEN 'c'
      ELSE 'p' END AS is_active,
      ec.total_marks AS marks,
      IFNULL(ec.duration,TIMESTAMPDIFF(minute, elps.start_time, elps.end_time)) as duration,
      ec.is_live_streaming_required,
      ec.is_photo_verification_required,
      omp.zoom_start_url,
      et.assign_exam_teacher_id,
      IFNULL(escalation_count.count, 0) as escalationRuploadcount
      FROM
          `adm_tran_examination`
      JOIN adm_mst_examination_configuration AS ec
      ON
          ec.examination_configuration_id = adm_tran_examination.exam_configuration_id
      
      JOIN adm_tran_assign_exam_teacher AS et
      ON
          et.examination_id = adm_tran_examination.examination_id AND et.teacher_id = ".Auth::User()->id."
      JOIN(SELECT
              tc_al.examination_id,
              GROUP_CONCAT(
                  DISTINCT `paper_checking_status` SEPARATOR ', '
              ) AS _status
      FROM
          `adm_tran_assign_exam_teacher_student` AS tc_al
      GROUP BY
          tc_al.examination_id
          ) AS t_s_status
      ON
          t_s_status.examination_id = adm_tran_examination.examination_id

      JOIN adm_tran_examination_lesson_plan_schedule AS elps
            ON (
                elps.routine_lesson_plan_session_id = et.routine_lesson_plan_session_id
                OR elps.course_structure_content_session_id = et.course_structure_content_session_id
                OR elps.examination_id = adm_tran_examination.examination_id
            )
      LEFT JOIN adm_tran_omp_examination AS omp
        ON omp.examination_id = adm_tran_examination.examination_id
        AND omp.assign_exam_teacher_id = et.assign_exam_teacher_id
        AND omp.is_active = 'y'

         LEFT JOIN (
        SELECT 
            examination_id,
            SUM(CASE WHEN is_excalate = 'y' OR is_apply_for_reupload_answersheet = 'y' THEN 1 ELSE 0 END) as count
        FROM 
            adm_tran_assign_exam_student 
        GROUP BY 
            examination_id
    ) AS escalation_count
        ON escalation_count.examination_id = adm_tran_examination.examination_id


      WHERE adm_tran_examination.exam_type = 'e'
      group by adm_tran_examination.examination_id
     
              
      ");
          
         
      $examinations = collect($rawExaminations);

   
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
          
          // Get current time
          $currentTime = now();
          
          // Parse the schedule start and end times from lesson plan schedule
          $startTime = \Carbon\Carbon::parse($row->schedule);
          $endTime = \Carbon\Carbon::parse($row->schedule_end);
          
          // Check if current time is within the exam window
          $isExamActive = $currentTime->between($startTime, $endTime);

          if($row->is_active == 'n')
          {
              if (permissionCheck(['teacher_examinaton_list_resume_button','All Permission'])) {
                  $btn = '<a href="'.route('teacher.checkIndividualPaper',['e',$row->examination_id, $row->examination_lesson_plan_schedule_id]).'" class="avatar-initial bg-label-primary rounded right-button">
                      <i class="ti ti-arrow-narrow-right ti-md"></i>
                  </a>';
                  
                  // if($row->is_live_streaming_required == 'y') {
                  //     if($isExamActive) {
                  //         // Enable button during exam time
                  //         $btn .= '<button type="button" class="btn btn-sm waves-effect waves-light proctoring_exam" id="zoom_exam_proc" data-examination_id="'.$row->examination_id.'" data-assign_teacher_id="'.$row->assign_exam_teacher_id.'" data-url="'.$row->zoom_start_url.'">
                  //             <i class="fas fa-video text-primary"></i>
                  //         </button>';
                  //     } else {
                  //         // Disable button before start time or after end time
                  //         if($currentTime->lt($startTime)) {
                  //             $btn .= '<button type="button" class="border-0 btn btn-sm" disabled title="Exam starts at '.$startTime->format('M d, Y H:i').'">
                  //                 <i class="fas fa-video text-muted"></i>
                  //             </button>';
                  //         } else {
                  //             $btn .= '<button type="button" class="border-0 btn btn-sm" disabled title="Exam ended at '.$endTime->format('M d, Y H:i').'">
                  //                 <i class="fas fa-video text-muted"></i>
                  //             </button>';
                  //         }
                  //     }
                  // }
              }
          }
          elseif($row->is_active == 'p')
          {
              if (permissionCheck(['teacher_examinaton_list_checknow_button','All Permission'])) {
                  $btn .= '<a href="'.route('teacher.checkIndividualPaper',['e',$row->examination_id,$row->examination_lesson_plan_schedule_id]).'" class="avatar-initial bg-label-primary rounded right-button">
                      <i class="ti ti-arrow-narrow-right ti-md"></i>
                  </a>';
                  
                  if($row->is_live_streaming_required == 'y') {
                      if($isExamActive) {
                          // Enable button during exam time
                          $btn .= '<button type="button" class="btn btn-sm waves-effect waves-light proctoring_exam" data-examination_id="'.$row->examination_id.'" data-assign_teacher_id="'.$row->assign_exam_teacher_id.'" data-url="'.$row->zoom_start_url.'">
                              <i class="fas fa-video text-primary"></i>
                          </button>';
                      } else {
                          // Disable button before start time or after end time
                          if($currentTime->lt($startTime)) {
                              $btn .= '<button type="button" class="btn btn-sm" disabled title="Exam starts at '.$startTime->format('M d, Y H:i').'">
                                  <i class="fas fa-video text-warning"></i>
                              </button>';
                          } else {
                              $btn .= '<button type="button" class="border-0 btn btn-sm" disabled title="Exam ended at '.$endTime->format('M d, Y H:i').'">
                                  <i class="fas fa-video text-muted"></i>
                              </button>';
                          }
                      }
                  }
              }
          }
          else
          {
              if (permissionCheck(['teacher_examinaton_list_viewresult_button','All Permission'])) {
                  $btn .= '<a href="'.route('teacher.checkIndividualPaper',['e',$row->examination_id,$row->examination_lesson_plan_schedule_id]).'">
                      <button type="button" class="btn btn-info btn-sm waves-effect waves-light">View Result</button>
                  </a>';
              }
          }
          
          return $btn;
      })
       ->rawColumns(['duration','marks','action','schedule'])
      ->make(true);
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
      return view(view_teacher.'.examination.index',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  
  }

  public function studentSummary_back(Request $request,$id)
  {





    if ($request->ajax()) {



      $examinations = DB::select("

    SELECT
    ec.examination_configuration_id,
    adm_tran_examination.examination_id,
    `adm_tran_examination`.`name`,
    adm_tran_examination.start_time AS schedule,
    CASE 
    when t_s_status._status='n' THEN 'n'
    when t_s_status._status='c' THEN 'c'
    ELSE 'p' END AS is_active,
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
    JOIN(SELECT
            tc_al.examination_id,
            GROUP_CONCAT(
                DISTINCT `paper_checking_status` SEPARATOR ', '
            ) AS _status
    FROM
        `adm_tran_assign_exam_teacher_student` AS tc_al
    GROUP BY
        tc_al.examination_id
        ) AS t_s_status
    ON
        t_s_status.examination_id = adm_tran_examination.examination_id
    GROUP BY
        adm_tran_examination.examination_id;

            
    ");
                





    return DataTables::of($examinations)
      ->addIndexColumn()

 

      ->addColumn('action', function($row){
        if($row->is_active == 'n')
        {

          $btn = ' <a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

          <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">Check Paper</button>

          </a>';

        }
        elseif($row->is_active == 'p')
        {


          $btn = ' <a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

          <button type="button" class="btn rounded-pill btn-primary  waves-effect waves-light">Check Now</button>

          </a>';


        }
        else
        {

          $btn = ' <a href="'.route("teacher.examination.student_summary",$row->examination_id).'">

          <button type="button" class="btn rounded-pill btn-info waves-effect waves-light">View Result</button>

          </a>';
        }
          
          return $btn;
      })
       ->rawColumns(['duration','marks','action'])
      ->make(true);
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
      return view(view_teacher.'.examination.student_exam',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
    }  
  }
  
  public function studentSummary(Request $request,$id, $course_id = null)
  {

    $client_id = Auth::user()->client_id;
    if ($request->ajax()) {

      $section_id = isset($request->section_id) ? $request->section_id : NULL;
      $course_id = isset($request->course_id) ? $request->course_id : NULL;
      //dd($section_id, $course_id);

      $joinCourseStudent = '';
        if (!empty($course_id) && !empty($section_id)) {
            $joinCourseStudent = "
                JOIN adm_tran_course_student AS cs 
                    ON cs.user_id   = aes.student_id
                  AND cs.course_id = {$course_id}
                  AND cs.section_id = {$section_id}
            ";
        }


      try
      {
        sleep(1);
        $totalStudentQuery = "
            SELECT COUNT(DISTINCT aes.assign_exam_student_id) as total
            FROM adm_tran_assign_exam_teacher_student AS tc_al
            JOIN adm_tran_assign_exam_student as aes on aes.assign_exam_student_id = tc_al.assign_exam_student_id
            $joinCourseStudent
            WHERE tc_al.examination_id = $id
        ";
        $totalStudent = DB::selectOne($totalStudentQuery)->total;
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
            
          /*if send course_id & section_id*/  
          -- JOIN adm_tran_course_student as cs on cs.user_id = aes.student_id and cs.course_id =1 and cs.section_id = 90  

          $joinCourseStudent
            

      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              elps.start_time AS SCHEDULE,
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
          JOIN adm_tran_examination_lesson_plan_schedule as elps 
          ON 
            elps.examination_id = adm_tran_examination.examination_id
          JOIN adm_tran_assign_exam_teacher AS et
          ON
              et.examination_id = adm_tran_examination.examination_id 
          -- AND et.teacher_id = 8 
          GROUP BY
              adm_tran_examination.examination_id
          HAVING
              adm_tran_examination.examination_id = $id 
      ) AS t_s_status
      ON
          t_s_status.examination_id = tc_al.examination_id
      WHERE
          tc_al.examination_id = $id) as t1 
        LEFT JOIN adm_tran_result_details as rd ON rd.assign_exam_student_id = t1.assign_exam_student_id
        GROUP BY t1.assign_exam_student_id
        ORDER BY t1.is_active DESC;
 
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
      ->with('totalStudent', $totalStudent)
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
      $this->data['course_id'] = $course_id;     
      $section = SectionModel::getCourseWiseSection($course_id);
      $section_id = $section[0]->section_id ?? null;

      $this->data['section'] = $section;
      $this->data['section_id'] = $section_id;


      $joinCourseStudent = '';

      // default (when course & section NOT coming)
      $countStudent = "COUNT(DISTINCT aets.assign_exam_student_id) AS total_student";

      if (!empty($course_id) && !empty($section_id)) {
          $joinCourseStudent = "
              LEFT JOIN adm_tran_course_student AS cs 
                  ON cs.user_id   = aes.student_id
                AND cs.course_id = {$course_id}
                AND cs.section_id = {$section_id}
          ";

          $countStudent = "COUNT(DISTINCT cs.course_student_id) AS total_student";
      }
        

      $exam_details = DB::selectOne(
                        "SELECT
                        e.examination_id,
                        e.name,
                        elps.start_time,
                        elps.end_time,
                        e.status,
                        e.result_publish_type,
                        e.result_process_status,
                        ec.total_marks,
                        'English' AS title,
                        e.exam_type,
                        
                        $countStudent

                    FROM
                        `adm_tran_examination` AS `e`
                    INNER JOIN `adm_mst_examination_configuration` AS `ec`
                    ON
                        `ec`.`examination_configuration_id` = `e`.`exam_configuration_id`
                    INNER JOIN `adm_mst_examination_configuration_details` AS `ecd`
                    ON
                        `ecd`.`examination_configuration_id` = `ec`.`examination_configuration_id`
                    INNER JOIN `adm_tran_assign_exam_teacher` AS `aet`
                    ON
                        `aet`.`examination_id` = `e`.`examination_id`
                    INNER JOIN `users` ON `users`.`id` = `aet`.`teacher_id`
                    LEFT JOIN `adm_tran_assign_exam_student` AS `aes`
                    ON
                        `aes`.`examination_id` = `e`.`examination_id`
                    /*If course_id & section_id comming*/    
                    -- left JOIN adm_tran_course_student as cs on cs.user_id = aes.student_id and cs.course_id =1 and cs.section_id = 90 
                    $joinCourseStudent

                    LEFT JOIN `adm_tran_examination_lesson_plan_schedule` AS `elps`
                    ON
                        `elps`.`examination_id` = `aes`.`examination_id` OR `elps`.`course_structure_content_session_id` = `aes`.`course_structure_content_session_id` OR `elps`.`routine_lesson_plan_session_id` = `aes`.`routine_lesson_plan_session_id` OR `elps`.`course_survey_header_id` = `aes`.`course_survey_header_id`
                    LEFT JOIN `adm_tran_assign_exam_teacher_student` AS `aets`
                    ON
                        `aets`.`assign_exam_student_id` = `aes`.`assign_exam_student_id`
                    WHERE
                        -- `aet`.`teacher_id` = 8 AND 
                        `e`.`client_id` = $client_id AND `e`.`examination_id` = $id
                    GROUP BY
                        `e`.`examination_id`
                    LIMIT 1;");


      $this->data['exam_details'] = $exam_details;
      
          
      //dd($this->data['exam_details']);
      if(empty($this->data['exam_details'])){
        return redirect()->back()->withInput()->with('error', trans('flash.teacheNotAlloted'));
      }

      // $this->data['result_details'] = AssignExamTeacherStudentModel::where('examination_id', $id)
      //   ->where('paper_checking_status', 'c')
      //   ->count();

      $this->data['result_details'] =  AssignExamTeacherStudentModel::from('adm_tran_assign_exam_teacher_student as aets')
                            ->join('adm_tran_assign_exam_student as aes', 'aes.assign_exam_student_id', '=', 'aets.assign_exam_student_id')
                            ->join('adm_tran_assign_exam_teacher as aet', 'aet.assign_exam_teacher_id', '=', 'aets.assign_exam_teacher__id')
                            ->join('users as u', 'u.id', '=', 'aes.student_id')
                            ->where('aets.examination_id',$id)
                            ->where('aet.teacher_id', Auth::User()->id)
                            ->where('u.user_type', 's')
                            ->selectRaw('SUM(IF(aets.paper_checking_status = "c", 1, 0)) as total_student_result_publish')
                            ->first();

      
      if($this->data['exam_details']->exam_type != "e"){
        
        $this->data['ajaxUrl'] = route('teacher.examination.student_summary',[$id, $course_id]);
        
      } else {
        $this->data['ajaxUrl'] = route('teacher.examination.student_summary', $id);
      }
      

      return view(view_teacher.'.examination.student_exam',$this->data);
    }  

  }

  public function studentSummary1(Request $request,$id)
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
          INNER JOIN adm_tran_examination_lesson_plan_schedule as elps on (elps.examination_id = aes.examination_id or elps.course_structure_content_session_id = aes.course_structure_content_session_id or  elps.routine_lesson_plan_session_id = aes.routine_lesson_plan_session_id
          or elps.course_survey_header_id = aes.course_survey_header_id)  

          JOIN users as u on u.id = aes.student_id
      JOIN(
          SELECT
              ec.examination_configuration_id,
              adm_tran_examination.examination_id,
              `adm_tran_examination`.`name`,
              elps.start_time AS SCHEDULE,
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
          tc_al.examination_id = ".$id." ;"
   

            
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

            <button type="button" class="btn rounded-pill btn-warning waves-effect waves-light">Check Paper</button>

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

          <button type="button" class="btn rounded-pill btn-info waves-effect waves-light">View Result</button>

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
      return view(view_teacher.'.examination.student_exam',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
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
              elps.start_time AS SCHEDULE,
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
          JOIN adm_tran_examination_lesson_plan_schedule as elps 
            ON (elps.examination_id = et.examination_id
                OR elps.course_structure_content_session_id = et.course_structure_content_session_id
                OR elps.routine_lesson_plan_session_id = et.routine_lesson_plan_session_id
                )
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
      return view(view_teacher.'.examination.student_exam_from_mytask',$this->data);
      //return view(view_admin.'.course_program.index', $this->data);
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

}