<?php

namespace App\Http\Controllers\Student;

use Illuminate\Support\Facades\Storage;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Response;
use Carbon;
use Session;
use DB;
use Auth;
use App\Course;
use App\CourseTemplateModel;
use App\CourseStructureModel;
use App\CourseStructureContentSessionModel;
use App\QuestionPaperQuestionModel;
use App\ExaminationModel;
use App\ExaminationConfigurationDetailsModel;
use App\AssignExamStudentModel;
use App\StudentExaminationModel;
use App\ExaminationResultModel;
use App\ExaminationResultDetailsModel;
use App\ExaminationQuestionModel;
Use App\StudentExaminationOptionModel;
Use App\StudentExaminationMatchingOptionModel;
use DataTables;
use App\ProgramModel;
use App\UniversityProgramModel;
use App\StudentExaminationFinalModel;
use App\ClientSettingsValueModel;

use App\Helpers\ImageHelper;

use App\Terms;

class AssignmentExamController extends Controller
{
  /**
   * List of all types of assigned exams
   * 
   * @return array                                                                                        
   */
  public function index(Request $request)
  {
      $userId = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
      $exams = ExaminationModel::from('adm_tran_examination as e')
      ->join('adm_mst_examination_configuration_details as ed','ed.examination_configuration_id','e.exam_configuration_id')
      ->join('adm_tran_assign_exam_student as aes','aes.examination_id','e.examination_id')
      ->join('users as u','aes.student_id','u.id')
      //->where('ed.course_id', $id)
      ->where('e.client_id', Auth::User()->client_id)
      ->where('e.is_active', 'y');
      if(Auth::User()->user_type == 's')
      {
          $exams = $exams->where('aes.student_id', $userId);
      } 
      $data['exams'] =  $exams->pluck('e.name','e.examination_id')->all();
      if ($request->ajax()) 
      {            
          $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;
          $current_datetime = strtotime(date('Y-m-d H:i:s')); $search_param = array();
          if(isset($request->examination_id) && !empty($request->examination_id)) {
              $search_param['examination_id'] = $request->examination_id;
          } 
          if(isset($request->exam_type) && !empty($request->exam_type)) {
              $search_param['exam_type'] = $request->exam_type;
          } 
          if(isset($request->exam_status) && !empty($request->exam_status)) {
              $search_param['exam_status'] = $request->exam_status;
          }
          if(isset($request->university_program_id) && !empty($request->university_program_id)) {
              $search_param['university_program_id'] = $request->university_program_id;
          }
          if(isset($request->program_id) && !empty($request->program_id)) {
              $search_param['program_id'] = $request->program_id;
          }
          if(isset($request->course_id) && !empty($request->course_id)) {
              $search_param['course_id'] = $request->course_id;
          }   
        $clientSettings = ClientSettingsValueModel::where('client_id', Auth::user()->client_id)
            ->first();

        $isDueDateEnabledForAssignment = ($clientSettings && $clientSettings->due_date_enable_for_assignment === 'y');
        $isDueDateEnabledForQuiz = ($clientSettings && $clientSettings->due_date_enable_for_quiz === 'y');
          $student_exams = StudentExaminationModel::get_student_examination($student_id,$search_param,'a');
          return DataTables::of($student_exams)
              ->addIndexColumn()
              ->addColumn('exam_name', function($row){
                return '<div class="d-flex flex-column">
                          <span class="fw-medium">'.$row->exam_name.'</span>
                          <small class="text-muted">'.$row->course_name.'</small>
                        </div>';
              })
              ->addColumn('exam_type', function($row){
                  $exam_type = 'N/A';
                  if($row->exam_type == 'e'){
                      $exam_type = 'Examination';
                  } else if($row->exam_type == 'q'){
                      $exam_type = 'Quiz';
                  } else if($row->exam_type == 'a'){
                      $exam_type = 'Assignment';
                  }
                  return $exam_type;
              })
              ->addColumn('schedule', function($row){
                  $schedule = '<div>'.date("d-M-Y",strtotime($row->start_time)).' at '.date("h:i A",strtotime($row->start_time)).'</div><small class="text-muted">Ends on '. ((date("Y-m-d",strtotime($row->start_time)) == date("Y-m-d",strtotime($row->end_at))) ? 'same day' : date("d-M-Y",strtotime($row->end_at))).' at '.date("h:i A",strtotime($row->end_at)).'</small>';
                  return $schedule;
              })

            
            //   ->addColumn('duration', function($row){               
            //       $duration = formatTimeDifference(date('Y-m-d H:i:s'), date("Y-m-d",strtotime($row->end_at)));
            //       return $duration;
            //   })

                // ->addColumn('duration', function($row) {
                //     $current_date = date('Y-m-d H:i:s');
                //     $end_date = date('Y-m-d H:i:s', strtotime($row->end_at));
                    
                //     if (strtotime($current_date) > strtotime($end_date)) {
                //         // If end date has passed, just return the end date
                //         return '<small class="text-muted">Expired on <br>' . date('d-m-Y', strtotime($row->end_at)) . '</small>';
                //     } else {
                //         // If end date hasn't passed yet, show the duration
                //         return formatTimeDifference($current_date, $end_date);
                //     }
                // })

                // ->addColumn('duration', function($row) use ($isDueDateEnabledForAssignment, $isDueDateEnabledForQuiz) {
                //     $current_date = date('Y-m-d H:i:s');
                    
                //     // Determine which date to use for duration calculation
                //     $compareDate = $row->end_at;
                //     $showDueDate = false;
                    
                //     if ($row->exam_type == 'a' && $isDueDateEnabledForAssignment && !empty($row->due_date)) {
                //         $compareDate = $row->due_date;
                //         $showDueDate = true;
                //     } else if ($row->exam_type == 'q' && $isDueDateEnabledForQuiz && !empty($row->due_date)) {
                //         $compareDate = $row->due_date;
                //         $showDueDate = true;
                //     }
                    
                //     $end_date = date('Y-m-d H:i:s', strtotime($compareDate));
                    
                //     if (strtotime($current_date) > strtotime($end_date)) {
                //         $label = $showDueDate ? 'Due date passed on' : 'Expired on';
                //         return '<small class="text-muted">'.$label.' <br>' . date('d-m-Y', strtotime($compareDate)) . '</small>';
                //     } else {
                //         return formatTimeDifference($current_date, $end_date);
                //     }
                // })

                ->addColumn('due_date', function ($row) use ($isDueDateEnabledForAssignment, $isDueDateEnabledForQuiz) {

                        $dueDate = $row->end_at;

                        if (
                            $row->exam_type == 'a' &&
                            $isDueDateEnabledForAssignment &&
                            !empty($row->due_date)
                        ) {
                            $dueDate = $row->due_date;
                        }

                        if (
                            $row->exam_type == 'q' &&
                            $isDueDateEnabledForQuiz &&
                            !empty($row->due_date)
                        ) {
                            $dueDate = $row->due_date;
                        }

                        if (!$dueDate) {
                            return '-';
                        }

                        $due = \Carbon\Carbon::parse($dueDate);
                        $today = now()->startOfDay();
                        $dueDay = $due->copy()->startOfDay();

                        if ($today->gt($dueDay)) {

                            $daysPast = $dueDay->diffInDays($today);

                            return '<span class="fw-medium">'
                                . $daysPast . ' day' . ($daysPast > 1 ? 's' : '') . ' past due'
                                . '</span>';
                        }

                        return $due->format('d-M-Y') . ' at ' . $due->format('h:i A');
                    })


              ->addColumn('total_marks', function($row){               
                  $total_marks = number_format($row->total_marks);
                  return $total_marks;
              })
              ->addColumn('action', function($row){
                  $action = 'N/A';
                  if($row->exam_scheduled_status == 'yet_to_start'){
                      $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->exam_name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start Assignment</button></div></form>';
                  }
                  else if($row->exam_scheduled_status == 'resume_exam'){
                      $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="'.Route("myexams.resume_exam",["slug" => str_slug($row->exam_name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Resume Assignment</button></div></form>';
                  }
                  else if($row->exam_scheduled_status == 'expired'){
                      $action = '--';
                  }
                  else if($row->exam_scheduled_status == 'upcoming'){
                      $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-info waves-effect waves-light btn-sm">Upcoming</button></div></form>';
                  }
                  else if($row->exam_scheduled_status == 'completed'){
                      if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                          if($row->exam_review_by_student=='y')
                          {
                            $action = '<div class="text-right mt-0 d-flex gap-2">
                              <a href="'.route("myassignment.result", $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                              <a id="view-exam-paper" href="'.route('myexams.view_exam_paper', $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="View Assignment Paper">View Assignment Paper</a>
                            </div>';
                          }
                          else
                          {
                              $action = '<div class="text-right mt-0 ">
                              <a href="'.route("myassignment.result",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                            </div>';
                          }
                      } else {
                          $action = '<div class="text-right mt-0 ">
                            <button type="button" class="btn btn-secondary waves-effect waves-light btn-sm">Show Result</button>
                          </div>';
                      }
                  } else {
                    $action = '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->exam_name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start Assignment</button></div></form>';
                  }
                  return $action;
              })
              ->rawColumns(['exam_name','action','exam_type','schedule', 'due_date'])
              ->make(true);
      } else {
          $program_id = isset($request->program_id) ? $request->program_id : NULL;
          $programs = ProgramModel::getStudentPrograms();
          $university_program = UniversityProgramModel::getClientProgram();
          return view(theme_student.'.assignments.index',compact('programs','program_id','university_program'));
      }
  }

  public function assignment_result(Request $request, $assign_exam_student_id)
    {
        
        $chartData = array();

        $student_id = Auth::User()->is_student_view == 'y' ? Auth::User()->student_view_id : Auth::User()->id;

        $this->data['exam_per_info'] = AssignExamStudentModel::join('adm_tran_examination as e','e.examination_id','adm_tran_assign_exam_student.examination_id')
        ->join('adm_mst_examination_configuration as ec','ec.examination_configuration_id','e.exam_configuration_id')
        ->join('adm_mst_examination_name as c','c.examination_name_id','e.examination_name_id')
        ->join('adm_tran_examination_lesson_plan_schedule as elps', function ($join) {

            $join->on('elps.examination_id', '=', 'adm_tran_assign_exam_student.examination_id')
    
                 ->orOn('elps.course_structure_content_session_id', '=', 'adm_tran_assign_exam_student.course_structure_content_session_id')
    
                 ->orOn('elps.routine_lesson_plan_session_id', '=', 'adm_tran_assign_exam_student.routine_lesson_plan_session_id')
    
                 ->orOn('elps.course_survey_header_id', '=', 'adm_tran_assign_exam_student.course_survey_header_id');
    
        })
     
        ->join('users as u','u.id','adm_tran_assign_exam_student.student_id')
         ->where('adm_tran_assign_exam_student.assign_exam_student_id',$assign_exam_student_id)->select('adm_tran_assign_exam_student.assign_exam_student_id','e.name','elps.start_time','c.name','u.fname','u.lname','u.email','adm_tran_assign_exam_student.is_result_publish','e.result_publish_type','e.result_process_status','elps.end_time','e.examination_id','ec.exam_review_by_student')->first();
       
            $this->data['id'] = $assign_exam_student_id;
            $this->data['result_summary_details'] = ExaminationModel::getResultSummaryDetails($assign_exam_student_id);
        
            if($this->data['exam_per_info']->examination_id)
            {
                $exam_info = DB::select("

                      SELECT
                    c.examination_id,
                    IF(
                        c.exam_type = 'e',
                        'Examination',
                        IF(
                            c.exam_type = 'q',
                            'Quizze',
                            'Assessment'
                        )
                    ) AS exam_type,
                 
                    c.name,
                    if(ec.schedule_type='nt','No timer',if(ec.schedule_type='npt' ,'No Pause Time','Pause Time')) as schedule_type,
                    if(ec.exam_template_type='ns','Non-Sectional',if(ec.exam_template_type='st' ,'Sectional With Time','Sectional with out time')) as exam_template_type,
                    ec.duration,
                    sum(cd.pass_marks) as pass_marks,
                    
                    sum(cd.max_attempt_question) as max_attempt_question,
                    sum(cd.total_number_question) as total_number_question 
                    FROM
                    adm_tran_examination AS c
                    JOIN adm_mst_examination_configuration as ec on ec.examination_configuration_id = c.exam_configuration_id
                    JOIN adm_mst_examination_configuration_details as cd on cd.examination_configuration_id = ec.examination_configuration_id

                    left JOIN courses as c1 on c1.id = cd.course_id
                    LEFT JOIN adm_mst_program as p on p.program_id = c1.program_id



                    WHERE
                    c.examination_id = ".$this->data['exam_per_info']->examination_id."  group by c.examination_id having c.examination_id is not null Limit 1"
                          
                );

                if(count($exam_info)){

                  $this->data['exam_info'] = $exam_info[0];

                /*Total marks*/
                $total_marks = DB::select(

                    "select t1.examination_id,sum(t1.total_marks) as total_marks from adm_tran_examination AS e
                    join(
                    SELECT
                    e.examination_id
                    ,if(ecd.max_attempt_question,ecd.max_attempt_question*ecd.question_marks,sum(eq.weightage)) as total_marks
                    ,ecd.max_attempt_question
                    FROM
                    adm_tran_examination AS e
                    JOIN adm_mst_examination_configuration as ec on e.exam_configuration_id = ec.examination_configuration_id
                    JOIN adm_mst_examination_configuration_details as ecd on ecd.examination_configuration_id = ec.examination_configuration_id
                    JOIN adm_tran_examination_question as eq on eq.examination_configuration_details_id = ecd.examination_configuration_details_id
                    WHERE
                    e.examination_id = ".$this->data['exam_per_info']->examination_id." 
                    GROUP by ecd.examination_configuration_details_id,e.examination_id) as t1 on t1.examination_id = e.examination_id 
                    GROUP by e.examination_id"

                );


                if(empty($total_marks))
                {
                    return back();
                }

                $this->data['total_marks'] =$total_marks= $total_marks[0]->total_marks;
                /*Rank List*/

                $this->data['Rank_list'] = DB::Select("
                    select t1.*,
                     ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.full_name,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
       
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                    FROM
                        `adm_tran_result_details` AS rd
                    JOIN adm_mst_examination_configuration_details AS ecd
                    ON
                        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                    JOIN adm_mst_examination_configuration ec ON
                        ec.examination_configuration_id = ecd.examination_configuration_id
                    JOIN adm_tran_examination_question AS eq
                    ON
                        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                    JOIN adm_tran_student_examination_final AS se
                    ON
                        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                    JOIN users as u on u.id=rd.student_id    
                    WHERE
                        rd.examination_id = ".$this->data['exam_per_info']->examination_id."
                    GROUP BY
                        rd.student_id

                    ORDER BY get_marks DESC) as t1 

                ");
        
             
                if(count($this->data['Rank_list'])){

                  $my_rank_sql = DB::Select("
                  select t2.* from(
                  select t1.*,
                  ROW_NUMBER() OVER(ORDER BY t1.get_marks desc) student_rank
                   from(



                    SELECT
                    u.id ,u.fname ,u.mname ,u.lname ,u.email ,
                    ecd.group_name,
                    ec.configuration_name,

                    sum(COALESCE(rd.weightage)) as get_marks_,
                    sum(COALESCE(rd.negative_marks)) as negative_marks,

                    sum(COALESCE(rd.weightage)) - sum(COALESCE(rd.negative_marks)) as get_marks,

                    if(ecd.question_marks,ecd.question_marks * ecd.max_attempt_question ,sum(COALESCE(eq.weightage))) as total_marks,
                    sum(if(rd.answer_status='c',1,0)) as get_correct,
                    sum(if(rd.answer_status='p',1,0)) as get_pertial_correct,
                    sum(if(rd.answer_status in('c','p','i'),1,0)) as attempted,
                    ecd.max_attempt_question as total_question,

                    sum(if(rd.answer_status='i',1,0))  as get_incorrect,
                    ecd.pass_marks,
                    rd.examination_configuration_details_id
                    ,rd.examination_id

                    FROM
                        `adm_tran_result_details` AS rd
                    JOIN adm_mst_examination_configuration_details AS ecd
                    ON
                        ecd.examination_configuration_details_id = rd.examination_configuration_details_id
                    JOIN adm_mst_examination_configuration ec ON
                        ec.examination_configuration_id = ecd.examination_configuration_id
                    JOIN adm_tran_examination_question AS eq
                    ON
                        eq.examination_id = rd.examination_id AND eq.question_id = rd.question_id
                    JOIN adm_tran_student_examination_final AS se
                    ON
                        se.examination_configuration_details_id = rd.examination_configuration_details_id AND se.assign_exam_student_id = rd.assign_exam_student_id AND se.question_id = rd.question_id
                    JOIN users as u on u.id=rd.student_id    
                    WHERE
                        rd.examination_id = ".$this->data['exam_per_info']->examination_id."
                    GROUP BY
                        rd.student_id

                    ORDER BY get_marks DESC) as t1) as t2 where t2.id =".$student_id

                    );

                    $this->data['my_rank'] = $my_rank = !empty($my_rank_sql) ? $my_rank_sql[0] : (object) ['total_marks' => 0, 'get_marks' => 0, 'attempted' => 0, 'get_correct' => 0, 'get_incorrect' => 0, 'student_rank' => 0];


                $get_persentage = $my_rank->total_marks ? ($my_rank->get_marks /  $my_rank->total_marks * 100) : 0;

                $get_persentage = round($get_persentage);

                /*Get Accuracy*/
                $get_accuracy =  $my_rank->attempted ?  $my_rank->get_correct * 100 / $my_rank->attempted : 0 ;

                $get_accuracy = round($get_accuracy); 

                /*Correct Persentage*/
                $correct_persentage = round($my_rank->get_correct*100/$exam_info[0]->max_attempt_question);

                $correct_persentage = round($correct_persentage); 

                /*In correct Persentage*/
                $incorrect_persentage = $my_rank->get_incorrect*100/$exam_info[0]->max_attempt_question;

                $incorrect_persentage = round($incorrect_persentage); 

                /*Not Attemp*/

                $not_atm_persentage = ($exam_info[0]->max_attempt_question - $my_rank->attempted)*100/$exam_info[0]->max_attempt_question;

                $not_atm_persentage = round($not_atm_persentage);

                /*percentile cal*/
                $percentile_cal = round((((count($this->data['Rank_list'])-$my_rank->student_rank)+1)/count($this->data['Rank_list']))*100,2);

                $chartData = array(
                  'analysisChart' => array(
                    'labels' => ['Correct '.$correct_persentage.'%', 'Incorrect '.$incorrect_persentage.'%', 'Not Attempted '.$not_atm_persentage.'%'],
                    'series' => [$correct_persentage, $incorrect_persentage, $not_atm_persentage],
                    'correctValue' => $correct_persentage
                  ),
                  'accuracyChart' => array(
                    'series' => [$get_accuracy],
                  ),

                  'percentileChart' => array(
                    'series' => [$percentile_cal],
                  )
                );

                } 
                else
                {
                  $this->data['exam_id'] = null;
                }


               /*My rank*/

                }
                else
                {
                  $this->data['exam_id'] = NULL;
                }
            }
            $this->data['chartData'] = json_encode($chartData);

            $questions = StudentExaminationFinalModel::from('adm_tran_student_examination_final as ase')
            ->join('adm_tran_examination_question as eq', 'ase.examination_configuration_details_id', '=', 'eq.examination_configuration_details_id')
            ->join('adm_tran_question as q', 'eq.question_id', '=', 'q.question_id')
            ->leftJoin('adm_tran_result_details as rd', function ($join) use ($assign_exam_student_id) {
                $join->on('rd.question_id', '=', 'eq.question_id')
                    ->on('rd.examination_configuration_details_id', '=', 'ase.examination_configuration_details_id')
                    ->where('rd.assign_exam_student_id', $assign_exam_student_id);
            })
            ->where('ase.assign_exam_student_id', $assign_exam_student_id)
            ->select(
                'eq.question_id',
                'q.question_txt',
                'eq.weightage as total_marks',
                'rd.weightage as marks_obtained'
            )
            ->distinct()
            ->get();

            $exam = AssignExamStudentModel::where('assign_exam_student_id', $assign_exam_student_id)
                ->select('all_question_one_file_upload', 'annoted_file')
                ->first();

            $this->data['exam'] = $exam;

        $this->data['questions'] = $questions;


        $this->data['title'] = __('adminstaticword.Result');
       
        return view(view_student.'.examination.assignment_result',$this->data);

    }

    public function download(Request $request)
    {
        $fileName = $request->get('file');
        
        $relativeFilePath = 'student_ans_files/' . $fileName;
        if(ImageHelper::file_exists_check($relativeFilePath)){ 
        $filePath = ImageHelper::file_get_path($relativeFilePath);

            return Storage::download($filePath);
        }
        // If the file doesn't exist, return an error response
        return redirect()->back()->with('error', 'File not found.');
    }
}