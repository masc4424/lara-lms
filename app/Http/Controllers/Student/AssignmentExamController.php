<?php

namespace App\Http\Controllers\Student;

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
      $exams = DB::table('adm_tran_examination as e')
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
          $student_exams = StudentExaminationModel::get_student_examination($student_id,$search_param,'a');
          return DataTables::of($student_exams)
              ->addIndexColumn()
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
                  $schedule = '<span style="font-size: 13px;">'.date('d M Y h:iA', strtotime($row->start_time)) ."<br>". date('d M Y h:iA', strtotime($row->end_at)).'</span>';                    

                  return $schedule;
              })
              ->addColumn('duration', function($row){               
                  $duration = number_format($row->duration).' Min';
                  return $duration;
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
                      $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-danger waves-effect waves-light btn-sm">Expired</button></div></form>';
                  }
                  else if($row->exam_scheduled_status == 'upcoming'){
                      $action = '<form class="pre-process-examination" name="pre_process_examination" method="post" action="#")">'.csrf_field().'<div class="text-right mt-0 "><button type="button" name="processed_examination" class="btn btn-info waves-effect waves-light btn-sm">Upcoming</button></div></form>';
                  }
                  else if($row->exam_scheduled_status == 'completed'){
                      if($row->result_publish_type == 'i' || $row->result_process_status == 'c'){
                          if($row->exam_review_by_student=='y')
                          {
                            $action = '<div class="text-right mt-0 d-flex gap-2">
                              <a href="'.route("myexams.result", $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm me-auto" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                              <a id="view-exam-paper" href="'.route('myexams.view_exam_paper', $row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="View Assignment Paper">View Assignment Paper</a>
                            </div>';
                          }
                          else
                          {
                              $action = '<div class="text-right mt-0 ">
                              <a href="'.route("myexams.result",$row->assign_exam_student_id).'" class="btn btn-primary waves-effect waves-light btn-sm" title="Show Result"><i class="fa fa-id-card-o"></i> Show Result</a>
                            </div>';
                          }
                      } else {
                          $action = '<div class="text-right mt-0 ">
                            <button type="button" class="btn btn-warning waves-effect waves-light btn-sm">Not yet published</button>
                          </div>';
                      }
                  } else {
                    $action = '<form class="pre-process-examination" name="pre_process_examination" method="post"" action="'.Route("myexams.preprocessing",["slug" => str_slug($row->exam_name),"id" => $row->examination_id]).'")">'.csrf_field().'<div class="text-right mt-0 "><button type="submit" name="processed_examination" class="btn btn-primary waves-effect waves-light btn-sm">Start Assignment</button></div></form>';
                  }
                  return $action;
              })
              ->rawColumns(['action','exam_type','schedule'])
              ->make(true);
      } else {
          $program_id = isset($request->program_id) ? $request->program_id : NULL;
          $programs = ProgramModel::getStudentPrograms();
          $university_program = UniversityProgramModel::getClientProgram();
          return view(theme_student.'.assignments.index',compact('programs','program_id','university_program'));
      }
  }
}